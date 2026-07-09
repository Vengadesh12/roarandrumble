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
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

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

        DB::beginTransaction();
        try {
            $customer = Customer::where('contact', $validated['contact'])->first();
            $message  = 'Customer created successfully.';

            // Pull each age-group's people out of the validated payload
            $children = $validated['children'] ?? [];
            $above2   = $validated['above_2_years_children'] ?? [];
            $below2   = $validated['below_2_years_children'] ?? [];
            $adults   = $validated['adults'] ?? [];

            unset(
                $validated['children'],
                $validated['above_2_years_children'],
                $validated['below_2_years_children'],
                $validated['adults']
            );

            $isNewCustomer = false;
            if ($customer) {
                $customer->update($validated);
                $message = 'Returning customer updated successfully.';
            } else {
                $validated['created_by'] = $this->currentStaffId();
                $customer                = Customer::create($validated);

                $isNewCustomer = true;
            }

            // Package selected per age-group section on the billing side of the form
            $packageBelow2 = $request->input('package_id_below_2');
            $packageAbove2 = $request->input('package_id_above_2');
            $packageAdult  = $request->input('package_id_adult');

            $hasAnyChildPayload = $request->has('children')
                || $request->has('above_2_years_children')
                || $request->has('below_2_years_children')
                || $request->has('adults');

            if ($hasAnyChildPayload) {

                // Rebuild the full set of child/adult rows from scratch
                $customer->children()->delete();

                // ✅ Below 2 years section
                foreach ($below2 as $personData) {
                    $child = $customer->children()->create([
                        'name'          => $personData['name'],
                        'date_of_birth' => $personData['date_of_birth'],
                        'age'           => $personData['age'],
                        'type'          => 'below_2',
                        'package_id'    => $packageBelow2,
                    ]);

                    $child->generateQrCode();
                }

                // ✅ Above 2 years section
                foreach ($above2 as $personData) {
                    $child = $customer->children()->create([
                        'name'          => $personData['name'],
                        'date_of_birth' => $personData['date_of_birth'],
                        'age'           => $personData['age'],
                        'type'          => 'above_2',
                        'package_id'    => $packageAbove2,
                    ]);

                    $child->generateQrCode();
                }

                // ✅ Adults section
                foreach ($adults as $personData) {
                    $child = $customer->children()->create([
                        'name'          => $personData['name'],
                        'date_of_birth' => $personData['date_of_birth'],
                        'age'           => $personData['age'],
                        'type'          => 'adult',
                        'package_id'    => $packageAdult,
                    ]);

                    $child->generateQrCode();
                }

                // ✅ Legacy "Children Details" section — bucket + package decided by age
                foreach ($children as $childData) {

                    if ($childData['age'] < 2) {
                        $type      = 'below_2';
                        $packageId = $packageBelow2;
                    } elseif ($childData['age'] >= 2 && $childData['age'] <= 12) {
                        $type      = 'above_2';
                        $packageId = $packageAbove2;
                    } else {
                        $type      = 'adult';
                        $packageId = $packageAdult;
                    }

                    $child = $customer->children()->create([
                        'name'          => $childData['name'],
                        'date_of_birth' => $childData['date_of_birth'],
                        'age'           => $childData['age'],
                        'type'          => $type,
                        'package_id'    => $packageId,
                    ]);

                    $child->generateQrCode();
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
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $customer  = Customer::findOrFail($id);
        $validated = $this->validatedCustomerData($request, $customer->id);

        DB::transaction(function () use ($customer, $validated, $request) {
            $customer->update($validated);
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

        $customer = Customer::with(['children', 'visits' => fn($query) => $query->latest('visited_at')])
            ->where('contact', $mobile)
            ->first();

        if (! $customer) {
            return response()->json(['found' => false]);
        }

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
                    'name'          => $child->name,
                    'date_of_birth' => optional($child->date_of_birth)->format('Y-m-d'),
                    'age'           => $child->age,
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

        $rules = [
            'name'    => ['required', 'string', 'max:255'],
            'contact' => ['required', 'digits_between:10,15'],
            'email'   => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
        ];

        if ($request->has('children')) {
            $rules += [
                'children_count'           => ['required', 'integer', 'min:1', 'max:20'],
                'children'                 => ['required', 'array', 'min:1'],
                'children.*.name'          => ['required', 'string', 'max:255'],
                'children.*.date_of_birth' => ['required', 'date', 'before_or_equal:today'],
                'children.*.age'           => ['required', 'integer', 'min:0', 'max:120'],
            ];
        } else {
            $rules += [
                'child_name' => ['required', 'string', 'max:255'],
                'age'        => ['nullable', 'integer', 'min:0', 'max:120'],
            ];
        }

        // Above 2 Years section
        if ((int) $request->input('above_2_years', 0) > 0) {
            $rules += [
                'above_2_years_children'                 => ['required', 'array', 'min:1'],
                'above_2_years_children.*.name'          => ['required', 'string', 'max:255'],
                'above_2_years_children.*.date_of_birth' => ['required', 'date', 'before_or_equal:today'],
                'above_2_years_children.*.age'           => ['required', 'integer', 'min:0', 'max:120'],
            ];
        }

        // Below 2 Years section
        if ((int) $request->input('below_2_years', 0) > 0) {
            $rules += [
                'below_2_years_children'                 => ['required', 'array', 'min:1'],
                'below_2_years_children.*.name'          => ['required', 'string', 'max:255'],
                'below_2_years_children.*.date_of_birth' => ['required', 'date', 'before_or_equal:today'],
                'below_2_years_children.*.age'           => ['required', 'integer', 'min:0', 'max:120'],
            ];
        }

        // Adults section
        if ((int) $request->input('adults_count', 0) > 0) {
            $rules += [
                'adults'                 => ['required', 'array', 'min:1'],
                'adults.*.name'          => ['required', 'string', 'max:255'],
                'adults.*.date_of_birth' => ['required', 'date', 'before_or_equal:today'],
                'adults.*.age'           => ['required', 'integer', 'min:0', 'max:120'],
            ];
        }

        $validated = $request->validate($rules);

        if (! $request->has('children')) {
            return [
                'name'           => $validated['name'],
                'contact'        => $validated['contact'],
                'email'          => $validated['email'] ?? null,
                'address'        => $validated['address'] ?? null,
                'children_count' => 1,
                'child_name'     => $validated['child_name'],
                'age'            => $validated['age'] ?? null,

                'above_2_years_children' => $validated['above_2_years_children'] ?? [],
                'below_2_years_children' => $validated['below_2_years_children'] ?? [],
                'adults'                 => $validated['adults'] ?? [],
            ];
        }

        if (count($validated['children']) !== (int) $validated['children_count']) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'children_count' => 'Children details count must match the number of children.',
            ]);
        }

        $children   = array_slice($validated['children'], 0, (int) $validated['children_count']);
        $firstChild = $children[0] ?? ['name' => null, 'age' => null];

        return [
            'name'           => $validated['name'],
            'contact'        => $validated['contact'],
            'email'          => $validated['email'] ?? null,
            'address'        => $validated['address'] ?? null,
            'children_count' => (int) $validated['children_count'],
            'child_name'     => $firstChild['name'],
            'age'            => $firstChild['age'] ?? null,
            'children'       => collect($children)->map(fn($child) => [
                'name'          => $child['name'],
                'date_of_birth' => $child['date_of_birth'],
                'age'           => $child['age'],
            ])->all(),

            'above_2_years_children' => $validated['above_2_years_children'] ?? [],
            'below_2_years_children' => $validated['below_2_years_children'] ?? [],
            'adults'                 => $validated['adults'] ?? [],
        ];
    }

    private function validatedBillingData(Request $request): ?array
    {
        if (! $request->filled('package_id')) {
            return null;
        }

        return $request->validate([
            'package_id'            => ['required'],
            'discount_percent'      => ['nullable', 'numeric', 'min:0', 'max:100'],
            'gst_percentage'        => ['nullable', 'numeric', 'min:0'],
            'redeemed_points'       => ['nullable', 'integer', 'min:0'],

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

            $childrenCount = max(1, (int) $customer->children_count);
            $sessionPrice  = (float) $package->price;
            $sessionTotal  = $sessionPrice * $childrenCount;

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

            'package_id'             => $isSocksOnly ? null : $package->id,
            'is_remaining_package'   => $isRemainingPackage,
            'remaining_minutes_used' => $isRemainingPackage ? $duration : 0,

            'start_time'             => null,
            'end_time'               => null,
            'actual_end_time'        => null,

            'is_active'              => 0,
            'used_seconds'           => 0,
            'extra_seconds'          => 0,
            'extra_amount'           => 0,
            'created_by'             => $this->currentStaffId(),
        ]);

        $session->ensureQrToken();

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
            'notes'                 => $billing['billing_notes'] ?? null,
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

        InvoiceItem::create([
            'invoice_id'  => $invoice->id,
            'description' => $description,

            'qty'         => 1,
            'rate'        => $totalAmount,
            'total'       => $totalAmount,
            'cgst'        => 0,
            'sgst'        => 0,
            'igst'        => 0,
        ]);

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
        return auth('staff')->id();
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
