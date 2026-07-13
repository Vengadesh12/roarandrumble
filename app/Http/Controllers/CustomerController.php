<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerChild;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Loyalty_trans;
use App\Models\Package;
use App\Models\Payment;
use App\Models\PlayBill;
use App\Models\Session;
use App\Services\AccountingService;
use App\Services\WhatsappService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        // $customers = Customer::with(['children', 'creator', 'visits' => fn($query) => $query->latest('visited_at')])->latest()->get();
        // $children  = CustomerChild::with('customer')->latest()->get();
        
        $customers = Customer::with(['children', 'creator', 'visits' => fn($query) => $query->latest('visited_at')])->whereHas('children', function ($query) use ($today) {
            $query->whereDate('created_at', $today);
        })->latest()->get();

        $children = CustomerChild::with('customer')->whereDate('created_at', $today)->latest()->get();
        
        $stats     = [
            'total_customers' => $customers->count(),
            'total_children'  => $children->count(),
            'returning'       => $customers->filter(fn($customer) => $customer->visits->count() > 1)->count(),
            'credit_minutes'  => floor($customers->sum('credit_seconds') / 60),
            'loyalty_points'  => $customers->sum('loyalty_points'),
        ];

        return view('customer.index', compact('customers', 'children', 'stats'));
    }

    public function create()
    {
        $customers = Customer::latest()->get();
        $packages  = Package::where('is_active', true)->orWhereNull('is_active')->latest()->get();

        return view('customer.create', compact('customers', 'packages'));
    }

    public function store(Request $request, AccountingService $accounting)
    {
        $validated = $this->validatedCustomerData($request);
        $billing   = $this->validatedBillingData($request);

        // $sessionName     = $billing['name'] ?? '';
        // $sessionDuration = $billing['duration'] ?? '';

        DB::beginTransaction();
        try {
            $customer = Customer::where('contact', $validated['contact'])->first();
            $message  = 'Customer created successfully.';
            $children = $validated['children'] ?? [];
            $above2Children = $validated['above_2_years_children'] ?? [];
            $below2Children = $validated['below_2_years_children'] ?? [];
            $adultChildren = $validated['adults'] ?? [];
            unset($validated['children'], $validated['above_2_years_children'], $validated['below_2_years_children'], $validated['adults']);

            $isNewCustomer = false;
            if ($customer) {
                if (! $customer->created_by && $this->currentStaffId()) {
                    $validated['created_by'] = $this->currentStaffId();
                }

                $customer->update($validated);
                $message = 'Returning customer updated successfully.';
            } else {
                $validated['created_by'] = $this->currentStaffId();
                $customer                = Customer::create($validated);

                $isNewCustomer = true;
            }

            if (!empty($children) || !empty($above2Children) || !empty($below2Children) || !empty($adultChildren)) {
                $customer->children()->delete();

                $saveChild = function (array $childData, string $type) use ($customer, $billing): void {
                    $dob = $childData['date_of_birth'] ?? null;
                    try {
                        $dob = $dob ? Carbon::parse($dob)->toDateString() : null;
                    } catch (\Throwable $e) {
                        Log::warning('Unable to parse child date_of_birth', [
                            'value'     => $childData['date_of_birth'] ?? null,
                            'exception' => $e->getMessage(),
                        ]);
                        $dob = null;
                    }

                    // determine package id for the child based on type
                    $packageId = null;
                    if ($type === 'above_2') {
                        $packageId = $billing['package_id_above_2'] ?? null;
                    } elseif ($type === 'below_2') {
                        $packageId = $billing['package_id_below_2'] ?? null;
                    } else {
                        // adult or fallback
                        $packageId = $billing['package_id_adult'] ?? ($billing['package_id'] ?? null);
                    }

                    $child = $customer->children()->create([
                        'name'          => $childData['name'],
                        'date_of_birth' => $dob,
                        'age'           => $childData['age'],
                        'type'          => $type,
                        'package_id'    => $packageId,
                    ]);

                    $child->generateQrCode();
                };

                foreach ($children as $childData) {
                    $childAge = (int) ($childData['age'] ?? 0);
                    if ($childAge < 2) {
                        $type = 'below_2';
                    } elseif ($childAge >= 2 && $childAge <= 12) {
                        $type = 'above_2';
                    } else {
                        $type = 'adult';
                    }

                    $saveChild($childData, $type);
                }

                foreach ($above2Children as $childData) {
                    $saveChild($childData, 'above_2');
                }

                foreach ($below2Children as $childData) {
                    $saveChild($childData, 'below_2');
                }

                foreach ($adultChildren as $childData) {
                    $saveChild($childData, 'adult');
                }
            }

            $customer->generateSessionQr();

            if (! Storage::disk('public')->exists('customer-qrcodes')) {
                Storage::disk('public')->makeDirectory('customer-qrcodes');
            }

            $invoice = null;

            if ($billing) {
                $invoice       = $this->createBillingInvoice($customer, $billing, $accounting);
                $childrenNames = $customer->children->pluck('name')->implode(', ');
            }

            DB::commit();

            if (! $invoice) {
                $defaultPackage = Package::where('is_active', true)
                    ->orderBy('price')
                    ->first();

                if ($defaultPackage) {
                    $hasPending = Session::where('customer_id', $customer->id)
                        ->where('is_active', 0)
                        ->whereNull('actual_end_time')
                        ->whereNull('start_time')
                        ->exists();

                    if (! $hasPending) {
                        Session::create([
                            'customer_id'            => $customer->id,
                            'package_id'             => $defaultPackage->id,
                            'package_id_above_2'     => null,
                            'package_id_below_2'     => null,
                            'package_id_adult'       => null,
                            'is_active'              => 0,
                            'is_remaining_package'   => 0,
                            'remaining_minutes_used' => 0,
                            'start_time'             => null,
                            'end_time'               => null,
                            'actual_end_time'        => null,
                            'used_seconds'           => 0,
                            'extra_seconds'          => 0,
                            'extra_amount'           => 0,
                            'created_by'             => $this->currentStaffId(),
                        ]);
                    }
                }
            }

            if ($invoice) {
                $qrUrls = [];

                foreach ($customer->children as $child) {
                    if (! $child->qr_code_path) {
                        continue;
                    }
                    $qrUrls[] = asset('storage/' . $child->qr_code_path);
                }

                $qrUrlText = implode(', ', $qrUrls);

                WhatsappService::sendRegistrationMessage(
                    $customer->contact,
                    $customer->name,
                    $invoice->invoice_no,
                    Carbon::parse($invoice->invoice_date)->format('d-m-Y'),
                    $invoice->grand_total,
                    $childrenNames ?? '',
                    $qrUrlText
                );

                if ($isNewCustomer) {
                    WhatsappService::sendPlayRulesLink(
                        $customer->contact,
                        $customer->name,
                        $customer->id
                    );
                }

                foreach ($customer->children as $child) {
                    if (! $child->qr_code_path) {
                        continue;
                    }

                    WhatsappService::sendQrImage(
                        $customer->contact,
                        asset('storage/' . $child->qr_code_path),
                        $child->name
                    );
                }
            }

            if ($invoice) {
                $route      = auth('staff')->check() ? 'staff.customer.create' : 'invoice.show';
                $parameters = auth('staff')->check() ? [] : [$invoice->id];
                return redirect()->route($route, $parameters)->with('success', 'Customer, child QR codes, billing, and invoice created successfully.');
            }

            return redirect()->route(auth('staff')->check() ? 'staff.customer.create' : 'customer.index')->with('success', $message);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to store customer', ['exception' => $e]);
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $customer  = Customer::findOrFail($id);
        $validated = $this->validatedCustomerData($request, $customer->id);

        if (! $customer->created_by && $this->currentStaffId()) {
            $validated['created_by'] = $this->currentStaffId();
        }

        DB::transaction(function () use ($customer, $validated, $request) {
            $customer->update($validated);
            // $this->recordVisit($customer, $request->input('visit_notes'));
            $customer->generateSessionQr();
        });

        return redirect()->route('customer.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();
        return redirect()->route('customer.index')->with('success', 'Customer deleted successfully.');
    }

    public function outstanding()
    {
        $customers = Customer::all();
        return view('customer.outstanding', compact('customers'));
    }

    public function lookup(Request $request)
    {
        $mobile = preg_replace('/\D+/', '', (string) $request->query('mobile'));

        return $this->mobileLookupResponse($mobile);
    }

    public function find(string $mobile)
    {
        return $this->mobileLookupResponse(preg_replace('/\D+/', '', $mobile));
    }

    private function mobileLookupResponse(string $mobile)
    {
        if ($mobile === '') {
            return response()->json(['found' => false]);
        }

        // $customer = Customer::with(['children', 'visits' => fn($query) => $query->latest('visited_at')])
        //     ->where('contact', $mobile)
        //     ->first();

        $customer = Customer::with([
                'children.package',
                'visits' => fn($query) => $query->latest('visited_at')
            ])
            ->where('contact', $mobile)
            ->first();

        if ($customer->remaining_package_expiry && now()->gt($customer->remaining_package_expiry)) {
            $customer->update([
                'remaining_minutes'         => 0,
                'remaining_package_earned'  => 0,
                'remaining_package_claimed' => 0,
                'remaining_package_expiry'  => null,
            ]);
        }

        $latestNote = PlayBill::where('customer_id', $customer?->id)
            ->whereNotNull('notes')
            ->where('notes', '!=', '')
            ->latest('id')
            ->value('notes');

        if (! $customer) {
            return response()->json(['found' => false]);
        }

        // $latestBill = PlayBill::where('customer_id', $customer->id)
        //     ->latest()
        //     ->first();

        $latestBill = PlayBill::with('session.package')
            ->where('customer_id', $customer->id)
            ->latest()
            ->first();

        return response()->json([
            'found'    => true,
            'customer' => [
                'id'                        => $customer->id,
                'name'                      => $customer->name,
                'contact'                   => $customer->contact,
                'email'                     => $customer->email,
                'address'                   => $customer->address,
                'children_count'            => $customer->children_count ?: $customer->children->count(),
                'child_name'                => $customer->child_name,
                'age'                       => $customer->age,
                'children'                  => $customer->children->map(fn($child) => [
                    'name'              => $child->name,
                    'date_of_birth'     => optional($child->date_of_birth)->format('Y-m-d'),
                    'age'               => $child->age,
                    'package_name'      => $child->package?->name,
                    'package_duration'  => $child->package?->duration,
                    'package_price'     => $child->package?->price,
                ])->values(),
                'credit_minutes'            => floor(($customer->credit_seconds ?? 0) / 60),
                'loyalty_points'            => $customer->loyalty_points ?? 0,
                'visits_count'              => $customer->visits->count(),
                'last_visit'                => optional($customer->visits->first()?->visited_at)->format('d M Y, h:i A'),
                'latest_notes'              => $latestNote,
                'remaining_minutes'         => $customer->remaining_minutes,
                'last_package_name'         => $latestBill?->session?->package?->name,
                'last_package_price'        => $latestBill?->total_amount,
                'last_package_duration'     => $latestBill?->session?->package?->duration,
                'visits'                    => $customer->visits->map(fn($visit) => [
                    'visited_at' => optional($visit->visited_at)->format('d M Y, h:i A'),
                    'notes'      => $visit->notes,
                ])->values(),

                'can_use_remaining_package' =>
                $customer->remaining_minutes > 0 &&
                ! $customer->remaining_package_claimed &&
                (
                    ! $customer->remaining_package_expiry ||
                    now()->lte($customer->remaining_package_expiry)
                ),
            ],
        ]);
    }

    private function validatedCustomerData(Request $request, ?int $ignoreId = null): array
    {
        $request->merge([
            'contact'        => preg_replace('/\D+/', '', (string) $request->input('contact')),
            'children_count' => max(0, (int) $request->input('children_count', 0)),
            'above_2_years'  => max(0, (int) $request->input('above_2_years', 0)),
            'below_2_years'  => max(0, (int) $request->input('below_2_years', 0)),
            'adults_count'   => max(0, (int) $request->input('adults_count', 0)),
        ]);

        $hasRegularChildren = $request->has('children') || (int) $request->input('children_count', 0) > 0;
        $hasAbove2Children = $request->has('above_2_years_children') || (int) $request->input('above_2_years', 0) > 0;
        $hasBelow2Children = $request->has('below_2_years_children') || (int) $request->input('below_2_years', 0) > 0;
        $hasAdultChildren = $request->has('adults') || (int) $request->input('adults_count', 0) > 0;
        $hasAnyChildFormData = $hasRegularChildren || $hasAbove2Children || $hasBelow2Children || $hasAdultChildren;

        $rules = [
            'name'    => ['required', 'string', 'max:255'],
            'contact' => ['required', 'digits_between:10,15'],
            'email'   => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
        ];

        if ($hasRegularChildren) {
            $rules += [
                'children_count'           => ['required', 'integer', 'min:0', 'max:20'],
                'children'                 => ['required', 'array', 'min:1'],
                'children.*.name'          => ['required', 'string', 'max:255'],
                'children.*.date_of_birth' => ['required', 'date', 'before_or_equal:today'],
                'children.*.age'           => ['required', 'integer', 'min:0', 'max:120'],
            ];
        }

        if ($hasAbove2Children) {
            $rules += [
                'above_2_years_children'                 => ['required', 'array', 'min:1'],
                'above_2_years_children.*.name'          => ['required', 'string', 'max:255'],
                'above_2_years_children.*.date_of_birth' => ['required', 'date', 'before_or_equal:today'],
                'above_2_years_children.*.age'           => ['required', 'integer', 'min:0', 'max:120'],
            ];
        }

        if ($hasBelow2Children) {
            $rules += [
                'below_2_years_children'                 => ['required', 'array', 'min:1'],
                'below_2_years_children.*.name'          => ['required', 'string', 'max:255'],
                'below_2_years_children.*.date_of_birth' => ['required', 'date', 'before_or_equal:today'],
                'below_2_years_children.*.age'           => ['required', 'integer', 'min:0', 'max:120'],
            ];
        }

        if ($hasAdultChildren) {
            $rules += [
                'adults'                 => ['required', 'array', 'min:1'],
                'adults.*.name'          => ['required', 'string', 'max:255'],
                'adults.*.date_of_birth' => ['required', 'date', 'before_or_equal:today'],
                'adults.*.age'           => ['required', 'integer', 'min:0', 'max:120'],
            ];
        }

        $validated = $request->validate($rules);

        $children = collect($validated['children'] ?? [])->map(fn($child) => [
            'name'          => $child['name'],
            'date_of_birth' => $child['date_of_birth'],
            'age'           => $child['age'],
        ])->all();

        $above2Children = collect($validated['above_2_years_children'] ?? [])->map(fn($child) => [
            'name'          => $child['name'],
            'date_of_birth' => $child['date_of_birth'],
            'age'           => $child['age'],
        ])->all();

        $below2Children = collect($validated['below_2_years_children'] ?? [])->map(fn($child) => [
            'name'          => $child['name'],
            'date_of_birth' => $child['date_of_birth'],
            'age'           => $child['age'],
        ])->all();

        $adultChildren = collect($validated['adults'] ?? [])->map(fn($adult) => [
            'name'          => $adult['name'],
            'date_of_birth' => $adult['date_of_birth'],
            'age'           => $adult['age'],
        ])->all();

        $firstChild = $children[0] ?? $above2Children[0] ?? $below2Children[0] ?? $adultChildren[0] ?? ['name' => null, 'age' => null];

        return [
            'name'                   => $validated['name'],
            'contact'                => $validated['contact'],
            'email'                  => $validated['email'] ?? null,
            'address'                => $validated['address'] ?? null,
            'children_count'         => (int) ($validated['children_count'] ?? 0),
            'child_name'             => $firstChild['name'],
            'age'                    => $firstChild['age'] ?? null,
            'children'               => $children,
            'above_2_years_children' => $above2Children,
            'below_2_years_children' => $below2Children,
            'adults'                 => $adultChildren,
        ];
    }

    private function validatedBillingData(Request $request): ?array
    {
        if (! $request->filled('package_id') && ! $request->filled('package_id_above_2') && ! $request->filled('package_id_below_2') && ! $request->filled('package_id_adult')) {
            return null;
        }
        $request->merge([
            'above_2_years' => max(0, (int) $request->input('above_2_years', 0)),
            'below_2_years' => max(0, (int) $request->input('below_2_years', 0)),
            'adults_count'  => max(0, (int) $request->input('adults_count', 0)),
        ]);

        return $request->validate([
            // 'package_id'       => ['required', 'exists:packages,id'],
            'package_id'            => ['required'],
            'above_2_years'         => ['nullable', 'integer', 'min:0'],
            'below_2_years'         => ['nullable', 'integer', 'min:0'],
            'adults_count'          => ['nullable', 'integer', 'min:0'],
            'package_id_above_2'    => ['nullable'],
            'package_id_below_2'    => ['nullable'],
            'package_id_adult'      => ['nullable'],
            'discount_percent'      => ['nullable', 'numeric', 'min:0', 'max:100'],
            'gst_percentage'        => ['nullable', 'numeric', 'min:0'],
            'redeemed_points'       => ['nullable', 'integer', 'min:0'],
            // 'socks_price'      => ['nullable', 'numeric', 'min:0'],

            'adult_socks_price'     => ['nullable', 'numeric', 'min:0'],
            'adult_socks_qty'       => ['nullable', 'integer', 'min:0'],

            'kids_socks_price'      => ['nullable', 'numeric', 'min:0'],
            'kids_socks_qty'        => ['nullable', 'integer', 'min:0'],

            'extra_package_name_1'  => ['nullable', 'string', 'max:255'],
            'extra_package_price_1' => ['nullable', 'numeric', 'min:0'],
            'extra_package_qty_1'   => ['nullable', 'integer', 'min:0'],

            'extra_package_name_2'  => ['nullable', 'string', 'max:255'],
            'extra_package_price_2' => ['nullable', 'numeric', 'min:0'],
            'extra_package_qty_2'   => ['nullable', 'integer', 'min:0'],

            'payment_mode'          => ['required', 'in:cash,upi,card'],
            'billing_notes'         => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function createBillingInvoice(Customer $customer, array $billing, AccountingService $accounting): Invoice
    {
        $isRemainingPackage = $billing['package_id'] === 'remaining_package';
        $isSocksOnly        = $billing['package_id'] === 'socks_only';
        
        $adultSocksPrice = 0;
        $adultSocksQty   = 0;
        $adultSocksTotal = 0;

        $kidsSocksPrice  = 0;
        $kidsSocksQty    = 0;
        $kidsSocksTotal  = 0;

        $extraPackage1Total = 0;
        $extraPackage2Total = 0;
        $extraPackagesTotal = 0;

        $sessionTotal  = 0;
        $childrenCount = 0;

        $start = now();

        if ($isRemainingPackage) {
            $duration = $customer->remaining_minutes;
            if ($duration <= 0) {
                throw new \Exception('No remaining minutes available.');
            }

            if ($duration <= 0) {
                throw new \Exception(
                    'No remaining minutes available.'
                );
            }

            $end = (clone $start)->addMinutes($duration);

            $packageCost     = 0;
            $discountPercent = 0;
            $gstPercentage   = 0;
            $redeemedPoints  = 0;

            $package = (object) [
                'id'       => null,
                'name'     => 'Remaining Time Package',
                'duration' => $duration,
            ];
        } elseif ($isSocksOnly) {
            $adultSocksPrice = (float) ($billing['adult_socks_price'] ?? 0);
            $adultSocksQty   = (int) ($billing['adult_socks_qty'] ?? 0);

            $kidsSocksPrice = (float) ($billing['kids_socks_price'] ?? 0);
            $kidsSocksQty   = (int) ($billing['kids_socks_qty'] ?? 0);

            $adultSocksTotal = $adultSocksPrice * $adultSocksQty;
            $kidsSocksTotal  = $kidsSocksPrice * $kidsSocksQty;

            $socksTotal = $adultSocksTotal + $kidsSocksTotal;

            $extraPackage1Total = 0;
            $extraPackage2Total = 0;

            $packageCost = $socksTotal;

            $discountPercent = (float) ($billing['discount_percent'] ?? 0);
            $gstPercentage   = (float) ($billing['gst_percentage'] ?? 6);
            $redeemedPoints  = 0;

            $duration = 0;

            $package = (object) [
                'id'       => null,
                'name'     => 'Socks Only',
                'duration' => 0,
            ];

            $sessionTotal  = 0;
            $childrenCount = 0;
        } else {
            $package  = Package::findOrFail($billing['package_id']);
            $duration = max(1, (int) $package->duration);
            $end      = (clone $start)->addMinutes($duration);

            // main children count
            $childrenCount = max(1, (int) $customer->children_count);
            $childrenCount = max(1, (int) $customer->children_count);
            $sessionPrice  = (float) $package->price;
            $sessionTotal  = $sessionPrice * $childrenCount;

            // group packages (above2, below2, adults)
            $above2Count = (int) ($billing['above_2_years'] ?? 0);
            $below2Count = (int) ($billing['below_2_years'] ?? 0);
            $adultsCount = (int) ($billing['adults_count'] ?? 0);

            $above2Total = 0;
            $below2Total = 0;
            $adultsTotal = 0;

            if (! empty($billing['package_id_above_2'])) {
                $pkg = Package::find($billing['package_id_above_2']);
                if ($pkg) $above2Total = (float) $pkg->price * $above2Count;
            }

            if (! empty($billing['package_id_below_2'])) {
                $pkg = Package::find($billing['package_id_below_2']);
                if ($pkg) $below2Total = (float) $pkg->price * $below2Count;
            }

            if (! empty($billing['package_id_adult'])) {
                $pkg = Package::find($billing['package_id_adult']);
                if ($pkg) $adultsTotal = (float) $pkg->price * $adultsCount;
            }

            // include group totals into session total
            $sessionTotal = $sessionTotal + $above2Total + $below2Total + $adultsTotal;

            $adultSocksPrice = (float) ($billing['adult_socks_price'] ?? 0);
            $adultSocksQty   = (int) ($billing['adult_socks_qty'] ?? 0);

            $kidsSocksPrice = (float) ($billing['kids_socks_price'] ?? 0);
            $kidsSocksQty   = (int) ($billing['kids_socks_qty'] ?? 0);

            $adultSocksTotal = $adultSocksPrice * $adultSocksQty;
            $kidsSocksTotal  = $kidsSocksPrice * $kidsSocksQty;

            $socksTotal = $adultSocksTotal + $kidsSocksTotal;

            $extraPackage1Total = ((float) ($billing['extra_package_price_1'] ?? 0)) * ((int) ($billing['extra_package_qty_1'] ?? 0));
            $extraPackage2Total = ((float) ($billing['extra_package_price_2'] ?? 0)) * ((int) ($billing['extra_package_qty_2'] ?? 0));
            $extraPackagesTotal = $extraPackage1Total + $extraPackage2Total;

            // $packageCost = $sessionTotal + $socksTotal;
            $packageCost = $sessionTotal + $socksTotal + $extraPackagesTotal;

            $discountPercent = (float) ($billing['discount_percent'] ?? 0);
            $gstPercentage   = (float) ($billing['gst_percentage'] ?? 6);
            $redeemedPoints  = min(
                (int) ($billing['redeemed_points'] ?? 0),
                $customer->loyalty_points
            );
        }

        $discountAmount      = round($packageCost * ($discountPercent / 100), 2);
        $amountAfterDiscount = $packageCost - $discountAmount;
        $gstAmount           = round(($amountAfterDiscount * $gstPercentage) / 100, 2);
        $pointsAmount        = round($redeemedPoints * 0.10, 2);

        $totalAmount = max(0, round($amountAfterDiscount + $gstAmount - $pointsAmount, 2));

        $above2Package = null;
        $below2Package = null;
        $adultPackage = null;

        if (! empty($billing['package_id_above_2'])) {
            $above2Package = Package::find($billing['package_id_above_2']);
        }

        if (! empty($billing['package_id_below_2'])) {
            $below2Package = Package::find($billing['package_id_below_2']);
        }

        if (! empty($billing['package_id_adult'])) {
            $adultPackage = Package::find($billing['package_id_adult']);
        }

        $generalPackageName = null;
        $generalPackagePrice = 0;

        if ($isRemainingPackage) {
            $generalPackageName = 'Remaining Time Package';
        } elseif ($isSocksOnly) {
            $generalPackageName = 'Socks Only';
        } elseif ($package) {
            $generalPackageName = $package->name ?? null;
            $generalPackagePrice = (float) ($package->price ?? 0);
        }

        if (! $isRemainingPackage) {
            $earnedPoints = floor($totalAmount * 0.10);

            if ($earnedPoints > 0) {
                $customer->increment(
                    'loyalty_points',
                    $earnedPoints
                );

                $customer->increment(
                    'total_earned_points',
                    $earnedPoints
                );
                Loyalty_trans::create([
                    'customer_id' => $customer->id,
                    'points'      => $earnedPoints,
                    'type'        => 'earn',
                    'source'      => 'invoice',
                    'description' => '10% reward for package purchase',
                ]);
            }
        }

        $session = Session::create([
            'customer_id'            => $customer->id,
            'package_id'             => $isSocksOnly ? null : ($billing['package_id'] ?? $package->id),
            'package_id_above_2'     => $above2Package?->id ?? null,
            'package_id_below_2'     => $below2Package?->id ?? null,
            'package_id_adult'       => $adultPackage?->id ?? null,
            'start_time'             => null,
            'end_time'               => null,
            'actual_end_time'        => null,
            'is_paused'              => false,
            'paused_at'              => null,
            'total_paused_seconds'   => 0,
            'used_seconds'           => 0,
            'extra_seconds'          => 0,
            'extra_amount'           => round($above2Total + $below2Total + $adultsTotal, 2),
            'is_remaining_package'   => $isRemainingPackage ? 1 : 0,
            'remaining_minutes_used' => $isRemainingPackage ? $duration : 0,
            'is_active'              => 0,
            'qr_token'               => null,
            'qr_checked_in_at'       => null,
            'qr_checked_out_at'      => null,
            'created_by'             => $this->currentStaffId(),
        ]);

        $session->ensureQrToken();
        $childSessionMap = [];
        foreach ($customer->children as $child) {
            $childPkgId = $child->package_id ?? ($billing['package_id'] ?? null);
            $childSession = Session::create([
                'customer_id'            => $customer->id,
                'package_id'             => $childPkgId,
                'start_time'             => null,
                'end_time'               => null,
                'actual_end_time'        => null,
                'is_paused'              => false,
                'paused_at'              => null,
                'total_paused_seconds'   => 0,
                'used_seconds'           => 0,
                'extra_seconds'          => 0,
                'extra_amount'           => 0,
                'is_remaining_package'   => 0,
                'remaining_minutes_used' => 0,
                'is_active'              => 0,
                'qr_token'               => null,
                'qr_checked_in_at'       => null,
                'qr_checked_out_at'      => null,
                'created_by'             => $this->currentStaffId(),
            ]);

            $childSession->ensureQrToken();

            $childSessionMap[] = [
                'session_id' => $childSession->id,
                'child_id'   => $child->id,
                'package_id' => $childPkgId,
            ];
        }

        $childIds = $customer->children->pluck('id')->all();
        $mapping = [
            'billing_notes'  => $billing['billing_notes'] ?? null,
            'child_ids'      => $childIds,
            'child_sessions' => $childSessionMap,
            'packages'       => [
                'package_id'           => $isSocksOnly ? null : ($billing['package_id'] ?? $package->id ?? null),
                'package_id_above_2'   => $above2Package?->id ?? null,
                'package_id_below_2'   => $below2Package?->id ?? null,
                'package_id_adult'     => $adultPackage?->id ?? null,
            ],
        ];
        $notes = json_encode($mapping);

        $bill = PlayBill::create([
            'bill_no'               => $this->nextBillNumber(),
            'session_id'            => $session->id,
            'customer_id'           => $customer->id,
            'package_cost'          => $packageCost,
            'extra_minutes'         => 0,
            'extra_amount'          => 0,
            'discount_percent'      => $discountPercent,
            'discount_amount'       => $discountAmount,
            'total_amount'          => $totalAmount,
            'payment_mode'          => $billing['payment_mode'],
            'notes'                 => $notes,
            'paid_at'               => now(),
            'created_by'            => $this->currentStaffId(),

            'adult_socks_price'     => $adultSocksPrice,
            'adult_socks_qty'       => $adultSocksQty,
            'adult_socks_total'     => $adultSocksTotal,

            'kids_socks_price'      => $kidsSocksPrice,
            'kids_socks_qty'        => $kidsSocksQty,
            'kids_socks_total'      => $kidsSocksTotal,

            'extra_package_name_1'  => $billing['extra_package_name_1'] ?? null,
            'extra_package_price_1' => $billing['extra_package_price_1'] ?? 0,
            'extra_package_qty_1'   => $billing['extra_package_qty_1'] ?? 0,
            'extra_package_name_2'  => $billing['extra_package_name_2'] ?? null,
            'extra_package_price_2' => $billing['extra_package_price_2'] ?? 0,
            'extra_package_qty_2'   => $billing['extra_package_qty_2'] ?? 0,
            'above2_count'          => $above2Count,
            'below2_count'          => $below2Count,
            'adults_count'          => $adultsCount,
            'above2_total'          => round($above2Total, 2),
            'below2_total'          => round($below2Total, 2),
            'adults_total'          => round($adultsTotal, 2),
        ]);

        $invoice = Invoice::create([
            'invoice_no'       => Invoice::generateNextInvoiceNumber(),
            'invoice_date'     => Carbon::today(),
            'customer_id'      => $customer->id,
            'play_bill_id'     => $bill->id,
            'currency'         => 'INR',
            'exchange_rate'    => 1,

            'subtotal'         => $amountAfterDiscount,
            'discount_amount'  => $discountAmount,
            'discount_percent' => $discountPercent,
            'gst_percentage'   => $gstPercentage,
            'redeemed_points'  => $redeemedPoints,
            'points_amount'    => $pointsAmount,
            'total_tax'        => $gstAmount,
            'grand_total'      => $totalAmount,
            'status'           => 'paid',
        ]);

        if ($redeemedPoints > 0) {
            $customer->decrement(
                'loyalty_points',
                $redeemedPoints
            );

            $customer->increment(
                'total_redeemed_points',
                $redeemedPoints
            );

            Loyalty_trans::create([
                'customer_id' => $customer->id,
                'points'      => $redeemedPoints,
                'type'        => 'redeem',
                'source'      => 'invoice',
                'description' => 'Redeemed through Invoice ' . $invoice->invoice_no,
            ]);

            $customer->refresh();
        }

        if ($isSocksOnly) {
            $description = 'Socks Invoice' . ' | Adult Socks: ₹' . number_format($adultSocksTotal, 2) . ' | Kids Socks: ₹' . number_format($kidsSocksTotal, 2);
        } else {
            $description = $isRemainingPackage
                ? 'Remaining Time Package (' . $duration . ' min)'
                : 'Play Session - ' . $package->name .
            ' | Children: ' . $childrenCount .
            ' | Session: ₹' . number_format($sessionTotal, 2) .
            ' | Socks: ₹' . number_format($socksTotal, 2);
        }

        if (! empty($billing['extra_package_name_1'])) {
            $description .=
            ' | ' .
            $billing['extra_package_name_1'] .
            ': ₹' .
            number_format($extraPackage1Total, 2);
        }

        if (! empty($billing['extra_package_name_2'])) {
            $description .=
            ' | ' .
            $billing['extra_package_name_2'] .
            ': ₹' .
            number_format($extraPackage2Total, 2);
        }

        // Create itemised invoice lines for clarity
        $items = [];

        if (! $isSocksOnly) {
            // session line
            $items[] = [
                'description' => 'Play Session - ' . ($package->name ?? 'Session'),
                'qty'         => 1,
                'rate'        => round($sessionPrice, 2),
                'total'       => round($sessionPrice, 2),
            ];

            if ($above2Total > 0) {
                $items[] = [
                    'description' => 'Above 2 yrs Package - ' . ($pkgName = ($billing['package_id_above_2'] ? (Package::find($billing['package_id_above_2'])->name ?? '') : '')),
                    'qty'         => $above2Count,
                    'rate'        => $above2Count ? round($above2Total / max(1,$above2Count), 2) : 0,
                    'total'       => round($above2Total, 2),
                ];
            }

            if ($below2Total > 0) {
                $items[] = [
                    'description' => 'Below 2 yrs Package - ' . ($pkgName = ($billing['package_id_below_2'] ? (Package::find($billing['package_id_below_2'])->name ?? '') : '')),
                    'qty'         => $below2Count,
                    'rate'        => $below2Count ? round($below2Total / max(1,$below2Count), 2) : 0,
                    'total'       => round($below2Total, 2),
                ];
            }

            if ($adultsTotal > 0) {
                $items[] = [
                    'description' => 'Adults Package - ' . ($pkgName = ($billing['package_id_adult'] ? (Package::find($billing['package_id_adult'])->name ?? '') : '')),
                    'qty'         => $adultsCount,
                    'rate'        => $adultsCount ? round($adultsTotal / max(1,$adultsCount), 2) : 0,
                    'total'       => round($adultsTotal, 2),
                ];
            }
        }

        // Socks lines
        if ($adultSocksTotal > 0) {
            $items[] = [
                'description' => 'Adult Socks',
                'qty'         => $adultSocksQty,
                'rate'        => round($adultSocksPrice, 2),
                'total'       => round($adultSocksTotal, 2),
            ];
        }

        if ($kidsSocksTotal > 0) {
            $items[] = [
                'description' => 'Kids Socks',
                'qty'         => $kidsSocksQty,
                'rate'        => round($kidsSocksPrice, 2),
                'total'       => round($kidsSocksTotal, 2),
            ];
        }

        // Extra packages
        if ($extraPackage1Total > 0) {
            $items[] = [
                'description' => $billing['extra_package_name_1'] ?? 'Extra Package 1',
                'qty'         => $billing['extra_package_qty_1'] ?? 1,
                'rate'        => round($billing['extra_package_price_1'] ?? 0, 2),
                'total'       => round($extraPackage1Total, 2),
            ];
        }

        if ($extraPackage2Total > 0) {
            $items[] = [
                'description' => $billing['extra_package_name_2'] ?? 'Extra Package 2',
                'qty'         => $billing['extra_package_qty_2'] ?? 1,
                'rate'        => round($billing['extra_package_price_2'] ?? 0, 2),
                'total'       => round($extraPackage2Total, 2),
            ];
        }

        // Create items
        foreach ($items as $it) {
            InvoiceItem::create([
                'invoice_id'  => $invoice->id,
                'description' => $it['description'],
                'qty'         => $it['qty'],
                'rate'        => $it['rate'],
                'total'       => $it['total'],
                'cgst'        => 0,
                'sgst'        => 0,
                'igst'        => 0,
            ]);
        }

        // Add discount as negative line so item totals match invoice subtotal
        if ($discountAmount > 0) {
            InvoiceItem::create([
                'invoice_id'  => $invoice->id,
                'description' => 'Discount (' . $discountPercent . '%)',
                'qty'         => 1,
                'rate'        => -round($discountAmount, 2),
                'total'       => -round($discountAmount, 2),
                'cgst'        => 0,
                'sgst'        => 0,
                'igst'        => 0,
            ]);
        }

        // Redeemed points as negative line
        if ($redeemedPoints > 0) {
            InvoiceItem::create([
                'invoice_id'  => $invoice->id,
                'description' => 'Redeemed Points (' . $redeemedPoints . ')',
                'qty'         => 1,
                'rate'        => -round($pointsAmount, 2),
                'total'       => -round($pointsAmount, 2),
                'cgst'        => 0,
                'sgst'        => 0,
                'igst'        => 0,
            ]);
        }

        $bill->update(['invoice_id' => $invoice->id]);

        $payment = Payment::create([
            'invoice_id'   => $invoice->id,
            'amount'       => $totalAmount,
            'payment_date' => Carbon::today(),
            'mode'         => $billing['payment_mode'],
        ]);

        $invoice->load('customer');
        $accounting->recordInvoice($invoice);
        $accounting->recordPayment($invoice, $totalAmount, $billing['payment_mode'], $payment->id);

        return $invoice;
    }

    private function nextBillNumber(): string
    {
        $prefix = 'RR-BILL-' . now()->format('Y') . '-';
        $latest = PlayBill::where('bill_no', 'like', $prefix . '%')->latest('id')->first();
        $next   = $latest ? ((int) substr($latest->bill_no, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    private function currentStaffId(): ?int
    {
        return auth('staff')->id() ?? auth()->id();
    }

    private function recordVisit(Customer $customer, ?string $notes = null): void
    {
        $customer->visits()->create([
            'visited_at'     => now(),
            'checked_out_at' => now(),
            'notes'          => $notes,
        ]);
    }

    public function loyalty()
    {
        $customers = Customer::with('loyaltyTransactions')->get();
        return view('loyalty.index', compact('customers'));
    }

    public function redeem(Request $request, $id)
    {
        $request->validate([
            'points' => 'required|integer|min:1',
        ]);

        $customer = Customer::findOrFail($id);

        if ($customer->loyalty_points < $request->points) {
            return back()->with('error', 'Not enough points');
        }

        $customer->decrement('loyalty_points', $request->points);
        $customer->increment('total_redeemed_points', $request->points);

        Loyalty_trans::create([
            'customer_id' => $customer->id,
            'points'      => $request->points,
            'type'        => 'redeem',
            'source'      => 'manual',
            'description' => 'Points redeemed',
        ]);

        return back()->with('success', 'Points redeemed');
    }

    public function scanner()
    {
        return view('customer.qr-scanner');
    }

    public function scanQr(Request $request)
    {
        $request->validate([
            'token' => 'required',
        ]);
        $customer = Customer::where('qr_token', $request->token)->first();

        if (! $customer) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid QR',
            ]);
        }

        if ($customer->qr_is_expired) {
            return response()->json([
                'success' => false,
                'message' => 'QR already expired',
            ]);
        }

        $activeVisit = $customer->activeVisit;
        if ($activeVisit) {
            $checkoutTime     = now();
            $usedMinutes      = $activeVisit->visited_at->diffInMinutes($checkoutTime);
            $allocatedMinutes = $activeVisit->allocated_minutes ?? 60;
            $remainingMinutes = max(0, $allocatedMinutes - $usedMinutes);

            $activeVisit->update([
                'checked_out_at'    => $checkoutTime,
                'used_minutes'      => $usedMinutes,
                'remaining_minutes' => $remainingMinutes,
            ]);

            // Expire QR after checkout
            $customer->update([
                'qr_is_expired' => true,
                'qr_expired_at' => now(),
            ]);

            // Add remaining minutes to credits
            if ($remainingMinutes > 0) {
                $customer->increment(
                    'credit_seconds',
                    $remainingMinutes * 60
                );
            }

            return response()->json([
                'success'           => true,
                'type'              => 'CHECK-OUT',
                'customer'          => $customer->name,
                'remaining_minutes' => $remainingMinutes,
                'message'           => 'Customer checked out successfully',
            ]);
        }

        $customer->visits()->create([
            'visited_at' => now(),
            'notes'      => 'QR Check-In',
        ]);
        return response()->json(['success' => true, 'type' => 'CHECK-IN', 'customer' => $customer->name, 'message' => 'Customer checked in successfully']);
    }
}
