<?php

namespace App\Http\Controllers;

use App\Models\{AlumniRegistration, RegistrationType, SeniorCitizenAlumni, AccompanyingPersonRate};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash, Log};

class UnifiedRegistrationController extends Controller
{
      /**
     * ✅ Membership fee = standalone "Membership" type (summit/meet/+ nahi)
     */
    private function getMembershipFee(): float
    {
        $m = RegistrationType::where('status', 'active')
            ->where('name', 'NOT LIKE', '%Summit%')
            ->where('name', 'NOT LIKE', '%Meet%')
            ->where('name', 'NOT LIKE', '%+%')
            ->orderBy('amount')
            ->first();

        return $m ? (float) $m->amount : 0;   // → 500
    }

    /**
     * ✅ Summit fee = "Summit"/"Meet" wala type ka amount (combo bhi chalega)
     */
    private function getSummitFee(): float
    {
        $s = RegistrationType::where('status', 'active')
            ->where(function ($q) {
                $q->where('name', 'LIKE', '%Summit%')
                  ->orWhere('name', 'LIKE', '%Meet%');
            })
            ->orderBy('amount')
            ->first();

        return $s ? (float) $s->amount : 0;   // → 12000
    }
    /**
     * ✅ Accompanying base fee = DB se
     */
    private function getAccompanyingBaseFee(): float
    {
        $rate = AccompanyingPersonRate::where('status', true)->first();
        return $rate ? (float) $rate->base_rate : 0;
    }

    /**
     * Show the unified registration page
     */
    public function showForm()
    {
        return view('frontend.pages.unified-registration', [
            'departments' => config('alumni_options.departments'),
            'registrationTypes' => RegistrationType::where('status', 'active')->get(),
            'membershipFee' => $this->getMembershipFee(),
            'summitFee' => $this->getSummitFee(),
        ]);
    }

    /**
     * ✅ HELPER: Check if senior citizen has paid membership fee
     */
    private function hasPaidMembershipFee(?string $email): bool
    {
        if (!$email) return false;

        $senior = SeniorCitizenAlumni::where('email', $email)->first();
        if (!$senior) return false;

        return $senior->payments()
            ->where('status', 'Success')
            ->where('membership_fee', '>=', $this->getMembershipFee())
            ->exists();
    }

    /**
     * ✅ HELPER: Purane senior record se account create karo
     */
    private function createAccountFromSenior(SeniorCitizenAlumni $senior): ?AlumniRegistration
    {
        if (!$senior->email) return null;

        $existing = AlumniRegistration::where('email', $senior->email)->first();
        if ($existing) return $existing;

        $membershipId = $senior->old_member_id;
        if (empty($membershipId)) {
            $lastNumber = AlumniRegistration::withTrashed()
                ->where('membership_id', 'LIKE', 'PCAAS%')
                ->selectRaw("MAX(CAST(SUBSTRING(membership_id, 6) AS UNSIGNED)) as max_number")
                ->value('max_number');
            $membershipId = 'PCAAS' . str_pad(((int) $lastNumber) + 1, 4, '0', STR_PAD_LEFT);
        }

        $regType = RegistrationType::where('status', 'active')->orderBy('id')->first();

        DB::beginTransaction();
        try {
            $registration = AlumniRegistration::create([
                'email' => $senior->email,
                'password' => Hash::make('PGI@' . substr(preg_replace('/\D+/', '', $senior->phone ?? ''), -4, 4) . '123'),
                'registration_type_id' => $regType->id ?? null,
                'membership_id' => $membershipId,
                'status' => 'payment_pending',
                'is_senior_citizen' => true,
                'senior_citizen_alumni_id' => $senior->id,
            ]);

            $registration->profile()->create([
                'title' => $senior->title,
                'firstname' => $senior->first_name,
                'middlename' => $senior->middle_name,
                'lastname' => $senior->last_name,
                'date_of_birth' => $senior->dob,
                'contact_number' => $senior->phone,
                'whatsapp_number' => $senior->whatsapp,
                'degree_completed' => $senior->degree_completed,
                'department' => $senior->department,
                'year_of_passing' => $senior->year_of_passing,
                'residence_country' => $senior->residence_country,
            ]);

            $registration->documents()->create(['agreed_to_rules' => true]);
            DB::commit();
            return $registration;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Auto account creation failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Search for an existing member
     */
    public function searchExisting(Request $request)
    {
        $request->validate(['search_term' => 'required|string|min:3']);
        $term = trim($request->search_term);
        $digits = preg_replace('/\D+/', '', $term);

        $senior = SeniorCitizenAlumni::where(function ($q) use ($term, $digits) {
            $q->where('old_member_id', 'LIKE', "%{$term}%")
                ->orWhere('email', 'LIKE', "%{$term}%")
                ->orWhere('first_name', 'LIKE', "%{$term}%")
                ->orWhere('last_name', 'LIKE', "%{$term}%")
                ->orWhereRaw("CONCAT(first_name, ' ', middle_name, ' ', last_name) LIKE ?", ["%{$term}%"]);

            if (strlen($digits) >= 6) {
                $q->orWhere('phone', 'LIKE', "%{$digits}%")
                    ->orWhere('whatsapp', 'LIKE', "%{$digits}%");
            }
        })->first();

        if ($senior) {
            $registration = $this->createAccountFromSenior($senior);

            if (!$registration) {
                return back()->with('error', 'We found your old record but no email is on file. Please contact support at 9056958409.')->withInput();
            }

            Auth::guard('alumni')->login($registration);
            $paid = $this->hasPaidMembershipFee($senior->email);

               session([
        'is_existing_member' => true,
        'has_paid_membership' => $paid,
        'wants_summit' => true,
    ]);

    // ✅ FIX: Payment page ki jagah set-password page par bhejo
    return redirect()->route('unified.set-password')
        ->with('success', 'Welcome back, ' . $senior->first_name . '! Please set your password to continue.');
        }
        return back()->with('error', 'No record found in our alumni database. Please register as a New Member.')->withInput();
    }

    /**
     * Store a new unified registration
     */
    public function storeNew(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:alumni_registrations,email',
            'contact_number' => 'required|string|max:20',
            'department' => 'required|string',
            'registration_type_id' => 'required|exists:registration_types,id',
            'password' => 'required|min:8|confirmed',
            'agreed_to_rules' => 'accepted',
        ]);

        DB::beginTransaction();
        try {
            // ✅ Auto Generate PCAOS ID (e.g., PCAOS0001)
            $lastNumber = AlumniRegistration::withTrashed()
                ->where('membership_id', 'LIKE', 'PCAOS%')
                ->selectRaw("MAX(CAST(SUBSTRING(membership_id, 6) AS UNSIGNED)) as max_number")
                ->value('max_number');
            $newMembershipId = 'PCAOS' . str_pad(((int) $lastNumber) + 1, 4, '0', STR_PAD_LEFT);

            $registration = AlumniRegistration::create([
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'registration_type_id' => $validated['registration_type_id'],
                'membership_id' => $newMembershipId,
                'status' => 'payment_pending',
                'is_senior_citizen' => false,
            ]);

            $registration->profile()->create([
                'firstname' => $validated['firstname'],
                'lastname' => $validated['lastname'],
                'contact_number' => $validated['contact_number'],
                'department' => $validated['department'],
            ]);

            $registration->documents()->create(['agreed_to_rules' => true]);
            DB::commit();

            Auth::guard('alumni')->login($registration);

            // ✅ Selected category ke naam se decide karo summit default ON hai ya nahi
            $typeName = strtolower($registration->registrationType->name ?? '');
            $defaultWantsSummit = str_contains($typeName, '+')
                               || str_contains($typeName, 'summit')
                               || str_contains($typeName, 'meet');

            session([
                'is_existing_member' => false,
                'has_paid_membership' => false,
                'wants_summit' => $defaultWantsSummit,
            ]);

            return redirect()->route('unified.payment')
                ->with('success', 'Registration successful! Your Member ID is: ' . $newMembershipId . '. Please complete payment.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Unified Registration Failed: ' . $e->getMessage());
            return back()->with('error', 'Registration failed. Please try again.')->withInput();
        }
    }

       public function unifiedPayment()
    {
        $user = Auth::guard('alumni')->user();
        $isExistingMember = session('is_existing_member', false);
        $hasPaidMembership = session('has_paid_membership', false);
        $wantsSummit = session('wants_summit', true);

        // ✅ DB se fees
        $membershipFee = $this->getMembershipFee();
        $summitFee = $this->getSummitFee();

        $chargeableMembership = ($isExistingMember && $hasPaidMembership) ? 0 : $membershipFee;
        $chargeableSummit = $wantsSummit ? $summitFee : 0;

        $accompanyingCharge = $user->accompanyingPersons()->sum('charge');
        $totalPaidEver = $user->payments()->sum('amount');

        $totalAmount = $chargeableMembership + $chargeableSummit + $accompanyingCharge;
        $balanceDue = max(0, $totalAmount - $totalPaidEver);

        // ✅ PAID CHECK — core payment ho gaya ya nahi
        $corePaid = $user->payments()
            ->whereIn('type', ['registration', 'summit', 'membership_summit'])
            ->exists();

        $summitPaid = $user->payments()
            ->whereIn('type', ['summit', 'membership_summit'])
            ->exists();

        return view('frontend.pages.unified-payment', compact(
            'user',
            'isExistingMember',
            'hasPaidMembership',
            'wantsSummit',
            'membershipFee',
            'summitFee',
            'chargeableMembership',
            'chargeableSummit',
            'accompanyingCharge',
            'totalAmount',
            'totalPaidEver',
            'balanceDue',
            'corePaid',
            'summitPaid'
        ));
    }

    /**
     * ✅ Summit selection via modal
     */
    public function updatePaymentOptions(Request $request)
    {
        $request->validate(['wants_summit' => 'required|boolean']);
        session(['wants_summit' => (bool) $request->wants_summit]);

        return back()->with('success', 'Alumni Meet option updated successfully.');
    }

    /**
     * ✅ Add Accompanying Person (Unified flow ke liye)
     */
    public function addAccompanying(Request $request)
    {
        $user = Auth::guard('alumni')->user();
        $validated = $request->validate([
            'belongs_to_pgi' => 'required|boolean',
            'title' => 'required|string|max:10',
            'full_name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:150',
            'gender' => 'required|in:Male,Female,Other',
        ]);

        $baseCharge = $this->getAccompanyingBaseFee();
        $finalCharge = $baseCharge;

        // PGI member ko discount
        if ($request->belongs_to_pgi == 1) {
            $rate = AccompanyingPersonRate::where('status', true)->first();
            if ($rate && $rate->is_discount_enabled) {
                $finalCharge = $baseCharge - (($baseCharge * $rate->discount_percentage) / 100);
            }
        }

        $user->accompanyingPersons()->create([
            'name' => $request->full_name,
            'relation' => 'Accompanying Person',
            'is_alumni' => $request->belongs_to_pgi == 1,
            'charge' => round($finalCharge, 2),
            'title' => $request->title,
            'age' => $request->age,
            'gender' => $request->gender,
        ]);

        return redirect()->route('unified.payment')
            ->with('success', 'Accompanying person added! Charge: INR ' . number_format($finalCharge, 2));
    }

    /**
     * ✅ Delete Accompanying Person (Unified flow ke liye)
     */
    public function deleteAccompanying($id)
    {
        $user = Auth::guard('alumni')->user();
        $person = $user->accompanyingPersons()->findOrFail($id);
        $charge = $person->charge;
        $person->delete();

        return back()->with('success', 'Accompanying person removed! Charge of INR ' . number_format($charge, 2) . ' deducted.');
    }

        /**
     * ✅ Unified flow ka payment submit — summit fee + membership fee dono handle kare
     */
    public function submitUtr(Request $request)
    {
        $user = Auth::guard('alumni')->user();

        // ✅ Session se values
        $isExistingMember = session('is_existing_member', false);
        $hasPaidMembership = session('has_paid_membership', false);
        $wantsSummit = session('wants_summit', true);

        // ✅ DB se fees
        $membershipFee = $this->getMembershipFee();
        $summitFee = $this->getSummitFee();

        // ✅ Chargeable amounts
        $chargeableMembership = ($isExistingMember && $hasPaidMembership) ? 0 : $membershipFee;
        $chargeableSummit = $wantsSummit ? $summitFee : 0;
        $accompanyingCharge = $user->accompanyingPersons()->sum('charge');

        // ✅ Total aur balance
        $totalAmount = $chargeableMembership + $chargeableSummit + $accompanyingCharge;
        $totalPaidEver = $user->payments()->sum('amount');
        $balanceDue = max(0, $totalAmount - $totalPaidEver);

        if ($balanceDue <= 0) {
            return back()->with('error', 'Payment amount cannot be zero. Please contact support.');
        }

        $validated = $request->validate([
            'confirm_payment' => 'required|accepted',
            'payment_transaction_id' => 'required|string|max:50',
            'payment_screenshot' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $screenshotPath = null;
        if ($request->hasFile('payment_screenshot')) {
            $screenshotPath = $request->file('payment_screenshot')->store('payment-screenshots', 'public');
        }

                DB::beginTransaction();
        try {
            // ✅ Ek hi consolidated payment record — total amount (12,500)
            $paymentType = 'registration'; // default

            if ($chargeableMembership > 0 && $chargeableSummit > 0) {
                $paymentType = 'membership_summit';  // Membership + Summit dono
            } elseif ($chargeableSummit > 0) {
                $paymentType = 'summit';
            } elseif ($chargeableMembership > 0) {
                $paymentType = 'registration';
            }

            $user->payments()->create([
                'registration_type_id' => $user->registration_type_id,
                'type' => $paymentType,
                'amount' => $balanceDue,   // ✅ Poora 12,500 ek hi record mein
                'currency' => 'INR',
                'gateway' => 'manual_upi',
                'utr_number' => $validated['payment_transaction_id'],
                'screenshot_path' => $screenshotPath,
                'status' => 'pending',
            ]);

            $user->update(['status' => 'payment_pending']);

            DB::commit();

            session()->forget('pending_accompanying_charge');
            session()->forget('pending_donation');

            return redirect()->route('alumni.profile')
                ->with('success', 'Payment of INR ' . number_format($balanceDue, 2) . ' submitted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Unified Payment Submit Failed: ' . $e->getMessage());
            return back()->with('error', 'Payment submission failed. Please try again.');
        }
    }
        /**
     * ✅ Show "Set Your Password" page (after search)
     */
    public function showSetPassword()
    {
        $user = Auth::guard('alumni')->user();
        
        // Agar user already logged in nahi hai toh login page par bhejo
        if (!$user) {
            return redirect()->route('alumni-login');
        }

        return view('frontend.pages.set-password', compact('user'));
    }

    /**
     * ✅ Store new password
     */
    public function storeSetPassword(Request $request)
    {
        $user = Auth::guard('alumni')->user();
        
        if (!$user) {
            return redirect()->route('alumni-login');
        }

        $validated = $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('unified.payment')
            ->with('success', 'Password set successfully! Please complete your payment.');
    }
}