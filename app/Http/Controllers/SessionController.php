<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Loyalty_trans;
use App\Models\Package;
use App\Models\Session;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SessionController extends Controller
{
    public function index()
    {
        // $sessions = Session::with(['customer', 'package', 'children', 'creator'])->latest()->get();
        // $sessions = Session::with(['customer.children','package','creator'])->latest()->get();
        
        $sessions = Session::with(['customer.children', 'package', 'creator'])->whereDate('created_at', today())->latest()->get();

        $stats = [
            'active'         => $sessions->where('is_active', true)->count(),
            'pending'        => $sessions->filter(fn($session) => $session->isQrPending())->count(),
            'overtime'       => $sessions->filter(fn($session) => $session->is_active && now()->gt($session->end_time))->count(),
            // 'credit_mins' => floor(Customer::sum('credit_seconds') / 60),
            'remaining_mins' => Customer::sum('remaining_minutes'),
        ];

        return view('sessions.index', compact('sessions', 'stats'));
    }

    public function create()
    {
        $customers = Customer::latest()->get();
        $packages  = Package::where('is_active', true)->get();

        return view('sessions.create', compact('customers', 'packages'));
    }

    public function customerDetails($id)
    {
        $customer = Customer::findOrFail($id);

        return response()->json([
            'remaining_minutes' =>
            $customer->remaining_minutes,
        ]);
    }

    // public function store(Request $request)
    // {
    //     $data = $request->validate([
    //         'customer_id' => 'required',
    //         'package_id'  => 'required',
    //     ]);

    //     $customer = Customer::findOrFail($data['customer_id']);
    //     $package  = Package::findOrFail($data['package_id']);

    //     $openSession = Session::where('customer_id', $customer->id)
    //         ->whereNull('actual_end_time')
    //         ->where(function ($query) {
    //             $query->where('is_active', true)
    //                 ->orWhere(function ($query) {
    //                     $query->whereNotNull('qr_token')
    //                         ->whereNull('qr_checked_out_at');
    //                 });
    //         })->first();

    //     if ($openSession) {
    //         return back()->withInput()->with('error', 'This customer already has an active or pending QR session.');
    //     }

    //     $session = Session::create([
    //         'customer_id' => $customer->id,
    //         'package_id'  => $package->id,
    //         'start_time'  => now(),
    //         'end_time'    => now(),
    //         'is_active'   => 0,
    //     ]);

    //     // $session->ensureQrToken();
    //     return redirect()->route('session.index')->with('success', 'Single-use QR pass generated. Scan it to start the timer.');
    // }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required',
            'package_id'  => 'required',
        ]);

        $customer = Customer::findOrFail($data['customer_id']);
        // $package  = Package::findOrFail($data['package_id']);
        $isRemainingPackage = $data['package_id'] === 'remaining_package';
        if ($isRemainingPackage) {
            if ($customer->remaining_minutes <= 0) {
                return back()->with(
                    'error',
                    'No remaining minutes available.'
                );
            }
        } else {
            $package = Package::findOrFail(
                $data['package_id']
            );
        }

        // Prevent duplicate active session
        $existingSession = Session::where('customer_id', $customer->id)->where('is_active', 1)->first();
        if ($existingSession) {
            return back()->with('error', 'Customer already has active session.');
        }

        // CREATE PENDING SESSION
        Session::create([
            'customer_id'            => $customer->id,
            // 'package_id'                => $package->id,
            'package_id'             => $isRemainingPackage ? null : $package->id,

            'is_remaining_package'   => $isRemainingPackage,
            'remaining_minutes_used' => $isRemainingPackage ? $customer->remaining_minutes : 0,

            'is_active'              => 0,
            'created_by'             => $this->currentStaffId(),
        ]);
        return redirect()->route(auth('staff')->check() ? 'staff.session.index' : 'session.index')->with('success', 'Session created. Scan customer QR to start gameplay.');
    }

    public function extraTime()
    {
        $sessions = Session::with(['customer', 'package', 'creator'])
            ->whereNotNull('actual_end_time')
            ->latest()
            ->get();

        return view('sessions.extra', compact('sessions'));
    }

    public function qrCode(Session $session)
    {
        if ($session->isQrClosed()) {
            abort(404);
        }

        $scanUrl  = route('session.qr.scan', ['token' => $session->ensureQrToken()]);

        $renderer = new ImageRenderer(
            new RendererStyle(320),
            new SvgImageBackEnd()
        );

        // $svg = (new Writer($renderer))->writeString($scanUrl);
        $svg = (new Writer($renderer))->writeString($scanUrl);
        $svg = (new Writer($renderer))->writeString($session->ensureQrToken());
        return response($svg, 200, [
            'Content-Type'           => 'image/svg+xml',
            'Cache-Control'          => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    // public function scanQr(string $token)
    // {
    //     $session = Session::with('customer', 'package')
    //         ->where('qr_token', $token)
    //         ->firstOrFail();

    //     if ($session->qr_checked_out_at || $session->actual_end_time) {
    //         return redirect()->route('session.index')
    //             ->with('error', 'This QR code has already been used for checkout and cannot be used again.');
    //     }

    //     if (! $session->qr_checked_in_at) {
    //         $this->checkInQrPass($session);

    //         return redirect()->route('session.index')
    //             ->with('success', 'QR check-in completed. Timer started.');
    //     }

    //     if (! $session->is_active) {
    //         return redirect()->route('session.index')
    //             ->with('error', 'This QR code is no longer active.');
    //     }

    //     $summary = $this->completeSession($session, true);

    //     return redirect()->route('session.index')
    //         ->with('success', 'QR checkout completed. ' . $summary);
    // }

    public function scanQr(Request $request)
    {
        $request->validate([
            'token' => 'required'
        ]);

        $raw = trim($request->token);

        Log::info('QR RAW', ['value' => $raw]);

        $decoded = json_decode($raw, true);

        // CHILD QR JSON
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {

            $customerId = $decoded['customer_id'] ?? null;

            if (!$customerId) {

                return response()->json([
                    'success' => false,
                    'message' => 'Customer ID missing in QR.'
                ]);
            }

            $customer = Customer::find($customerId);

            if (!$customer) {

                return response()->json([
                    'success' => false,
                    'message' => 'Customer not found.'
                ]);
            }

            return $this->handleCustomerScan($customer);
        }

        // NORMAL TOKEN QR

        $customer = Customer::where('qr_token', $raw)->first();

        if ($customer) {
            return $this->handleCustomerScan($customer);
        }

        $session = Session::where('qr_token', $raw)
            ->whereNull('actual_end_time')
            ->first();

        if ($session) {

            $customer = Customer::find($session->customer_id);

            if ($customer) {
                return $this->handleCustomerScan($customer);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid QR code.'
        ]);
    }

    private function handleCustomerScan(Customer $customer): \Illuminate\Http\JsonResponse
    {

        $activeSession = Session::with('package')
            ->where('customer_id', $customer->id)
            ->where('is_active', 1)
            ->whereNull('actual_end_time')
            ->first();

        if ($activeSession) {

            $summary = $this->completeSession($activeSession, true);

            return response()->json([
                'success'  => true,
                'type'     => 'CHECK-OUT',
                'customer' => $customer->name,
                'message'  => $summary,
            ]);
        }

        // FIND PENDING SESSION

        $pendingSession = Session::with('package')
            ->where('customer_id', $customer->id)
            ->where('is_active', 0)
            ->whereNull('actual_end_time')
            ->latest('id')
            ->first();

        if (! $pendingSession) {

            return response()->json([
                'success' => false,
                'message' => 'No pending session found for this customer.',
            ]);
        }

        // START SESSION

        $this->startCustomerSession($pendingSession);

        $pendingSession->refresh();

        return response()->json([
            'success'           => true,
            'type'              => 'CHECK-IN',
            'customer'          => $customer->name,
            'message'           => 'Gameplay session started successfully.',
            'remaining_minutes' => $pendingSession->end_time
                ? now()->diffInMinutes($pendingSession->end_time, false)
                : 0,
        ]);
    }

    private function startCustomerSession(Session $session): void
    {
        // $session->loadMissing('customer', 'package');
        // // $customer = $session->customer;

        // $customer = Customer::find($session->customer_id);

        $session->loadMissing('customer', 'package');
        $customer = Customer::find($session->customer_id);

        // if ($session->is_remaining_package) {
        //     $customer->decrement(
        //         'remaining_minutes',
        //         $session->remaining_minutes_used
        //     );
        //     $customer->refresh();
        // }
        if ($session->is_remaining_package) {
            $customer->update([
                'remaining_minutes' => 0,
                'remaining_package_claimed' => 1,
            ]);
        }

        $package  = $session->package;

        if (! $session->is_remaining_package && ! $package) {
            throw new \Exception(
                'Package not found for session ID: ' . $session->id .
                    ' package_id: ' . $session->package_id
            );
        }

        if (! $customer) {
            Log::error('Customer not found while starting session', [
                'session_id'  => $session->id,
                'customer_id' => $session->customer_id,
            ]);
            throw new \RuntimeException(
                'Customer not found for session ID: ' . $session->id .
                    ' customer_id: ' . $session->customer_id
            );
        }

        $package = $session->package;
        $start   = now();

        // $duration = ((int) $package->duration + (int) ($package->grace_time ?? 0)) * 60;

        if ($session->is_remaining_package) {
            $duration = $session->remaining_minutes_used * 60;
        } else {
            $duration = ((int) $package->duration + (int) ($package->grace_time ?? 0)) * 60;
        }

        // ADD CREDIT SECONDS
        if ($customer && ($customer->credit_seconds ?? 0) > 0) {
            $duration += $customer->credit_seconds;
            $customer->update([
                'credit_seconds' => 0,
            ]);
        }

        $updates = [
            'start_time'       => $start,
            'end_time'         => $start->copy()->addSeconds($duration),
            'is_active'        => 1,
            'qr_checked_in_at' => $start,
        ];

        if ($this->currentStaffId()) {
            $updates['created_by'] = $this->currentStaffId();
        }

        $session->update($updates);

        if ($customer) {
            $customer->visits()->create([
                'visited_at' => $start,
                'notes'      => '',
            ]);
        }
    }

    public function end($id)
    {
        $session = Session::with('customer', 'package')->findOrFail($id);
        if (! $session->is_active) {
            return back()->with('error', 'Already ended');
        }

        $summary = $this->completeSession($session, true);
        return back()->with('success', 'Session completed. ' . $summary);

        $now = now();

        $session->update([
            'is_active'       => 0,
            'actual_end_time' => $now,
        ]);

        $times = $session->calculateTimes();

        $customer = $session->customer;
        $package  = $session->package;

        $session->update([
            'used_seconds'  => $times['used'],
            'extra_seconds' => $times['extra'],
        ]);

        // ============================
        // 🔴 EXTRA BILLING
        // ============================
        $extraAmount = 0;

        if ($times['extra'] > 0) {

            $ratePerMinute = $package->price / $package->duration;
            $extraMinutes  = ceil($times['extra'] / 60);

            $extraAmount = $extraMinutes * $ratePerMinute;

            $session->update([
                'extra_amount' => $extraAmount,
            ]);
        }

        // ============================
        // 🟢 CREDIT FOR EARLY EXIT
        // ============================
        if ($times['remaining'] > 0) {
            $customer->increment('credit_seconds', $times['remaining']);
        }

        $visit = $customer->visits()
            ->whereNull('checked_out_at')
            ->latest('visited_at')
            ->first();

        if ($visit) {
            $visit->update(['checked_out_at' => $now]);
        }

        // ============================
        // 🟡 LOYALTY EARNING
        // ============================
        $visitPoints = 10;
        $spendPoints = floor($extraAmount / 100);

        $earnedPoints = $visitPoints + $spendPoints;

        if ($earnedPoints > 0) {

            $customer->increment('loyalty_points', $earnedPoints);
            $customer->increment('total_earned_points', $earnedPoints);

            Loyalty_trans::create([
                'customer_id' => $customer->id,
                'points'      => $earnedPoints,
                'type'        => 'earn',
                'source'      => 'session',
                'description' => 'Earned from session',
            ]);
        }

        // ============================
        // 💰 LOYALTY DISCOUNT (ONLY HERE)
        // ============================
        $discountPerPoint = 1;
        if ($extraAmount > 0 && $customer->loyalty_points > 0) {
            $maxDiscount = $customer->loyalty_points * $discountPerPoint;
            $discount    = min($maxDiscount, $extraAmount);

            $pointsUsed = ceil($discount / $discountPerPoint);

            $session->update([
                'extra_amount' => $extraAmount - $discount,
            ]);

            $customer->decrement('loyalty_points', $pointsUsed);
            $customer->increment('total_redeemed_points', $pointsUsed);

            Loyalty_trans::create([
                'customer_id' => $customer->id,
                'points'      => $pointsUsed,
                'type'        => 'redeem',
                'source'      => 'discount',
                'description' => 'Used for discount',
            ]);
        }
        return back()->with('success', 'Session completed');
    }

    private function checkInQrPass(Session $session): void
    {
        $session->loadMissing('customer', 'package');

        $customer = $session->customer;
        $package  = $session->package;
        $start    = now();
        $duration = ((int) $package->duration + (int) ($package->grace_time ?? 0)) * 60;

        if ($customer->credit_seconds > 0) {
            $duration += $customer->credit_seconds;
            $customer->update(['credit_seconds' => 0]);
        }

        $updates = [
            'start_time'       => $start,
            'end_time'         => $start->copy()->addSeconds($duration),
            'is_active'        => 1,
            'qr_checked_in_at' => $start,
        ];

        if ($this->currentStaffId()) {
            $updates['created_by'] = $this->currentStaffId();
        }

        $session->update($updates);

        $customer->visits()->create([
            'visited_at' => $start,
            'notes'      => 'QR session started with ' . $package->name,
        ]);
    }

    private function completeSession(Session $session, bool $closeQr = false): string
    {
        $session->loadMissing('customer', 'package');

        $now = now();
        $session->update([
            'is_active'         => 0,
            'actual_end_time'   => $now,
            'qr_checked_out_at' => $closeQr && $session->qr_token ? $now : $session->qr_checked_out_at,
        ]);

        $session = $session->fresh(['customer', 'package']);
        $times   = $session->calculateTimes();
        // $customer    = $session->customer;
        // $package     = $session->package;

        $customer = Customer::find($session->customer_id);
        $package  = $session->package;

        if (! $customer) {
            throw new \Exception(
                'Customer not found for Session ID: '
                    . $session->id .
                    ' Customer ID: '
                    . $session->customer_id
            );
        }

        $extraAmount = 0;

        $session->update([
            'used_seconds'  => $times['used'],
            'extra_seconds' => $times['extra'],
        ]);

        if ($times['extra'] > 0 && $package?->duration > 0) {
            $ratePerMinute = $package->price / $package->duration;
            $extraMinutes  = ceil($times['extra'] / 60);
            $extraAmount   = $extraMinutes * $ratePerMinute;
            $session->update(['extra_amount' => $extraAmount]);
        }

        // if ($times['remaining'] > 0) {
        //     $customer->increment('credit_seconds', $times['remaining']);
        // }

        // if (! $session->is_remaining_package && $times['remaining'] > 0) {
        //     $remainingMinutes = floor($times['remaining'] / 60);
        //     if ($remainingMinutes > 0) {
        //         $customer->increment('remaining_minutes', $remainingMinutes);
        //     }
        // }

        // $remainingMinutes = floor(($times['remaining'] ?? 0) / 60);

        // if ($remainingMinutes > 0) {

        //     $currentRemaining = (int) ($customer->remaining_minutes ?? 0);

        //     $customer->update([
        //         'remaining_minutes' => $currentRemaining + $remainingMinutes,
        //     ]);

        //     $customer->refresh();
        // }

        $remainingMinutes = floor(($times['remaining'] ?? 0) / 60);
        if (!$session->is_remaining_package && !$customer->remaining_package_earned && $remainingMinutes > 0) {
            $customer->update([
                'remaining_minutes'          => $remainingMinutes,
                'remaining_package_earned'   => 1,
                'remaining_package_claimed'  => 0,
                'remaining_package_expiry'   => now()->addDays(25),
            ]);
        }


        // $visit = $customer->visits()
        //     ->whereNull('checked_out_at')
        //     ->latest('visited_at')
        //     ->first();
        $visit = null;

        if (method_exists($customer, 'visits')) {
            $visit = $customer->visits()
                ->whereNull('checked_out_at')
                ->latest('visited_at')
                ->first();
        }

        if ($visit) {
            $visit->update(['checked_out_at' => $now]);
        }

        // $customer->update([
        //     'qr_is_expired' => true,
        //     'qr_expired_at' => now(),
        // ]);

        // if ($customer) {
        //     $customer->update([
        //         'qr_is_expired' => true,
        //         'qr_expired_at' => now(),
        //     ]);
        // }

        $visitPoints  = 10;
        $spendPoints  = floor($extraAmount / 100);
        $earnedPoints = $visitPoints + $spendPoints;

        if ($earnedPoints > 0) {
            $customer->increment('loyalty_points', $earnedPoints);
            $customer->increment('total_earned_points', $earnedPoints);

            Loyalty_trans::create([
                'customer_id' => $customer->id,
                'points'      => $earnedPoints,
                'type'        => 'earn',
                'source'      => 'session',
                'description' => 'Earned from session',
            ]);
        }

        $customer->refresh();

        if ($extraAmount > 0 && $customer->loyalty_points > 0) {
            $discount   = min($customer->loyalty_points, $extraAmount);
            $pointsUsed = ceil($discount);

            $session->update(['extra_amount' => $extraAmount - $discount]);
            $customer->decrement('loyalty_points', $pointsUsed);
            $customer->increment('total_redeemed_points', $pointsUsed);

            Loyalty_trans::create([
                'customer_id' => $customer->id,
                'points'      => $pointsUsed,
                'type'        => 'redeem',
                'source'      => 'discount',
                'description' => 'Used for discount',
            ]);
        }

        // if ($times['remaining'] > 0) {
        //     return floor($times['remaining'] / 60) . ' minute(s) added to customer credit.';
        // }

        // if (! $session->is_remaining_package && $times['remaining'] > 0) {
        //     return floor($times['remaining'] / 60) . ' minute(s) saved as Remaining Package.';
        // }

        if ($remainingMinutes > 0) {
            return $remainingMinutes . ' minute(s) saved as Remaining Package.';
        }

        if ($times['extra'] > 0) {
            return ceil($times['extra'] / 60) . ' extra minute(s) recorded.';
        }

        return 'Session ended on time.';
    }

    public function timeEngine()
    {
        $sessions = Session::with(['customer', 'package'])
            ->orderBy('id', 'desc')
            ->get();

        $stats = [
            'running'   => $sessions->where('is_active', true)->where('is_paused', false)->count(),
            'paused'    => $sessions->where('is_active', true)->where('is_paused', true)->count(),
            'overtime'  => $sessions->filter(fn($session) => $session->is_active && now()->gt($session->end_time))->count(),
            'completed' => $sessions->whereNotNull('actual_end_time')->count(),
        ];

        return view('sessions.engine', compact('sessions', 'stats'));
    }

    public function pause($id)
    {
        $session = Session::findOrFail($id);

        if ($session->is_paused) {
            return back();
        }

        $session->update([
            'is_paused' => true,
            'paused_at' => now(),
        ]);

        return back()->with('success', 'Paused');
    }

    public function resume($id)
    {
        $session = Session::findOrFail($id);

        if (! $session->is_paused) {
            return back();
        }

        $pausedSeconds = now()->diffInSeconds($session->paused_at);

        $session->update([
            'is_paused'            => false,
            'paused_at'            => null,
            'total_paused_seconds' => $session->total_paused_seconds + $pausedSeconds,
            'end_time'             => Carbon::parse($session->end_time)->addSeconds($pausedSeconds),
        ]);

        return back()->with('success', 'Resumed');
    }

    private function getOvertime($session)
    {
        if (! $session->actual_end_time) {
            return 0;
        }

        $end    = Carbon::parse($session->end_time);
        $actual = Carbon::parse($session->actual_end_time);

        if ($actual <= $end) {
            return 0;
        }

        return $actual->diffInMinutes($end);
    }

    public function scanner()
    {
        return view('sessions.qr-scanner');
    }

    public function Start($id)
    {
        $session = Session::with('customer', 'package')->findOrFail($id);
        if ($session->is_active) {
            return back()->with('error', 'Session already started.');
        }

        if ($session->actual_end_time) {
            return back()->with('error', 'Completed session cannot be restarted.');
        }

        $this->startCustomerSession($session);
        return back()->with('success', 'Session start.');
    }

    private function currentStaffId(): ?int
    {
        return auth('staff')->id() ?? auth()->id();
    }
    
    public function staffScanner()
    {
        return view('staff.qr-scanner');
    }
}
