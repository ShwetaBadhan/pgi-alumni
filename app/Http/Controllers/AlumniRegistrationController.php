<?php

namespace App\Http\Controllers;

use App\Models\{AlumniRegistration, AlumniProfile, AlumniDocument, RegistrationType, AccompanyingPersonRate, Payment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash, Http, Log, Storage};
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\AlumniRegistrationsExport;
use App\Mail\AlumniWelcomeMail;
use Illuminate\Support\Facades\Mail;
use App\Models\SeniorCitizenAlumni;
use Illuminate\Validation\Rule;

class AlumniRegistrationController extends Controller
{
    // ==========================================
    // 1. ADMIN / BACKEND METHODS
    // ==========================================

    public function index(Request $request)
    {
        $query = AlumniRegistration::with(['registrationType', 'profile', 'payments']);

       
        // ✅ Member Type Filter (PG / Senior / Unified)
        if ($request->filled('member_type')) {
            if ($request->member_type === 'senior') {
                $query->where('is_senior_citizen', true);
            } elseif ($request->member_type === 'pg') {
                $query->where('is_senior_citizen', false);
            } elseif ($request->member_type === 'unified') {
                // ✅ Unified = PCAOS prefix wale YA jinhone summit/membership_summit pay kiya
                $query->where(function ($q) {
                    $q->where('membership_id', 'LIKE', 'PCAOS%')
                      ->orWhereHas('payments', function ($p) {
                          $p->whereIn('type', ['summit', 'membership_summit']);
                      });
                });
            }
        }

        // ✅ Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhereHas('profile', function ($p) use ($search) {
                        $p->where('firstname', 'like', "%{$search}%")
                            ->orWhere('lastname', 'like', "%{$search}%")
                            ->orWhere('contact_number', 'like', "%{$search}%");
                    })
                    ->orWhere('membership_id', 'like', "%{$search}%");
            });
        }

        // ✅ Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // ✅ Sorting Logic
        $allowedSorts = ['full_name', 'email', 'created_at', 'status', 'amount'];
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');

        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'desc';
        }

        if ($sortBy === 'full_name') {
            $query->orderByRaw("
            (SELECT CONCAT(firstname, ' ', lastname) FROM alumni_profiles WHERE alumni_profiles.alumni_registration_id = alumni_registrations.id) {$sortDir}
        ");
        } elseif ($sortBy === 'amount') {
            $query->orderByRaw("
            (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.alumni_registration_id = alumni_registrations.id) {$sortDir}
        ");
        } else {
            $query->orderBy($sortBy, $sortDir);
        }

        return view('backend.pages.alumni-registrations.index', [
            'registrations' => $query->paginate(10),
            'sort_by' => $sortBy,
            'sort_dir' => $sortDir,
        ]);
    }

    public function create()
    {
        return view('backend.pages.alumni-registrations.create', [
            'titles' => config('alumni_options.titles'),
            'degrees' => config('alumni_options.degrees'),
            'departments' => config('alumni_options.departments'),
            'allCountries' => config('alumni_options.all_countries'),
            'saarcCountries' => config('alumni_options.saarc_countries'),
            'registrationTypes' => RegistrationType::where('status', 'active')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:alumni_registrations,email',
            'password' => 'required|min:8|confirmed',
            'registration_type_id' => 'required|exists:registration_types,id',
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'contact_number' => 'required|string',
            'degree_completed' => 'required|string',
            'department' => 'required|string',
            'title' => 'required|string',
            'date_of_birth' => 'required|date',
            'residence_country' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            // 1. Core Record
            $registration = AlumniRegistration::create([
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'last_password' => $validated['password'],
                'registration_type_id' => $validated['registration_type_id'],
                'status' => 'approved',
            ]);

            // 2. Profile Record
            $registration->profile()->create([
                'title' => $request->title,
                'firstname' => $validated['firstname'],
                'middlename' => $request->middlename,
                'lastname' => $validated['lastname'],
                'date_of_birth' => $validated['date_of_birth'],
                'contact_number' => $validated['contact_number'],
                'whatsapp_number' => $request->whatsapp_number,
                'degree_completed' => $validated['degree_completed'],
                'department' => $validated['department'],
                'year_of_passing' => $request->year_of_passing,
                'residence_country' => $validated['residence_country'],
            ]);

            // 3. Document Record
            $photoPath = $request->hasFile('profile_photo_path') ? $request->file('profile_photo_path')->store('alumni-photos', 'public') : null;
            $registration->documents()->create([
                'profile_photo_path' => $photoPath,
                'agreed_to_rules' => true,
            ]);

            DB::commit();
            return redirect()->route('alumni-registrations.index')->with('success', 'Alumni added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to add alumni: ' . $e->getMessage())->withInput();
        }
    }

    public function show(AlumniRegistration $alumniRegistration)
    {
        $alumniRegistration->load(['registrationType', 'profile', 'documents', 'payments', 'accompanyingPersons']);
        return view('backend.pages.alumni-registrations.show', compact('alumniRegistration'));
    }

    public function edit(AlumniRegistration $alumniRegistration)
    {
        // ✅ Load 'profile', 'documents', and 'payments' relationships
        $alumniRegistration->load(['profile', 'documents', 'payments']);

        return view('backend.pages.alumni-registrations.edit', [
            'alumniRegistration' => $alumniRegistration,
            'titles' => config('alumni_options.titles'),
            'degrees' => config('alumni_options.degrees'),
            'departments' => config('alumni_options.departments'),
            'allCountries' => config('alumni_options.all_countries'),
            'saarcCountries' => config('alumni_options.saarc_countries'),
            'registrationTypes' => RegistrationType::all()
        ]);
    }

    public function update(Request $request, AlumniRegistration $alumniRegistration)
{
    $validated = $request->validate([
        'email' => 'required|email|unique:alumni_registrations,email,' . $alumniRegistration->id,
        'password' => 'nullable|min:8|confirmed',
        'registration_type_id' => 'required|exists:registration_types,id',
        'status' => 'required|in:pending,payment_pending,approved,rejected,payment_failed,refunded',
        'title' => 'required|string',
        'firstname' => 'required|string',
        'middlename' => 'nullable|string',
        'lastname' => 'required|string',
        'date_of_birth' => 'required|date',
        'contact_number' => 'required|string',
        'whatsapp_number' => 'nullable|string',
        'degree_completed' => 'required|string',
        'department' => 'required|string',
        'year_of_passing' => 'nullable|integer',
        'residence_country' => 'required|string',
        'payment_transaction_date' => 'nullable|date',
        'payment_transaction_id' => 'nullable|string|max:50',
        'amount_paid' => 'nullable|numeric|min:0', // ✅ nullable (required nahi)
    ]);

    DB::beginTransaction();
    try {
        $updateData = [
            'email' => $validated['email'],
            'registration_type_id' => $validated['registration_type_id'],
            'status' => $validated['status'],
        ];

        if (isset($validated['payment_transaction_date'])) {
            $updateData['payment_transaction_date'] = $validated['payment_transaction_date'];
        }
        if (isset($validated['payment_transaction_id'])) {
            $updateData['payment_transaction_id'] = $validated['payment_transaction_id'];
        }
        if (!empty($validated['password'])) {
            $updateData['password']      = Hash::make($validated['password']);
            $updateData['last_password'] = $validated['password'];
        }

        $alumniRegistration->update($updateData);

        $alumniRegistration->profile()->update([
            'title' => $validated['title'],
            'firstname' => $validated['firstname'],
            'middlename' => $validated['middlename'],
            'lastname' => $validated['lastname'],
            'date_of_birth' => $validated['date_of_birth'],
            'contact_number' => $validated['contact_number'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'degree_completed' => $validated['degree_completed'],
            'department' => $validated['department'],
            'year_of_passing' => $validated['year_of_passing'],
            'residence_country' => $validated['residence_country'],
        ]);

        // Profile Photo
        if ($request->hasFile('profile_photo_path')) {
            if ($alumniRegistration->documents && $alumniRegistration->documents->profile_photo_path) {
                Storage::disk('public')->delete($alumniRegistration->documents->profile_photo_path);
            }
            $alumniRegistration->documents()->updateOrCreate(
                ['alumni_registration_id' => $alumniRegistration->id],
                ['profile_photo_path' => $request->file('profile_photo_path')->store('alumni-photos', 'public')]
            );
        }

        // Documentary Proof
        if ($request->hasFile('documentary_proof')) {
            if ($alumniRegistration->documents && $alumniRegistration->documents->documentary_proof_path) {
                Storage::disk('public')->delete($alumniRegistration->documents->documentary_proof_path);
            }
            $alumniRegistration->documents()->updateOrCreate(
                ['alumni_registration_id' => $alumniRegistration->id],
                ['documentary_proof_path' => $request->file('documentary_proof')->store('alumni-documents', 'public')]
            );
        }

        // ✅ Payment Amount Update (payments table me)
        if (isset($validated['amount_paid'])) {
            $payment = $alumniRegistration->payments()->where('type', 'registration')->first()
                     ?? $alumniRegistration->payments()->first();

            if ($payment) {
                $payment->update(['amount' => $validated['amount_paid']]);
            } else {
                $alumniRegistration->payments()->create([
                    'registration_type_id' => $validated['registration_type_id'],
                    'type'    => 'registration',
                    'amount'  => $validated['amount_paid'],
                    'currency'=> 'INR',
                    'gateway' => 'manual_upi',
                    'status'  => 'pending',
                ]);
            }
        }

        DB::commit();
        return redirect()->route('alumni-registrations.index')->with('success', 'Alumni updated successfully!');
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Alumni Update Failed: ' . $e->getMessage());
        return back()->with('error', 'Failed to update: ' . $e->getMessage())->withInput();
    }
}

    public function destroy(AlumniRegistration $alumniRegistration)
    {
        $alumniRegistration->delete();
        return back()->with('success', 'Registration deleted successfully!');
    }

    public function approve(AlumniRegistration $alumniRegistration)
    {
        DB::beginTransaction();
        try {
            // 1. Approve Registration Status 
            $alumniRegistration->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => auth()->id()
            ]);

            $alumniRegistration->payments()
                ->where('type', 'registration')
                ->where('status', 'pending')
                ->update(['status' => 'success']);

            DB::commit();
            return back()->with('success', 'Registration and Membership payment approved successfully! Other payments remain under verification.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to approve: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, AlumniRegistration $alumniRegistration)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);
        $alumniRegistration->update([
            'status' => 'rejected',
            'comment' => ($alumniRegistration->comment ? $alumniRegistration->comment . "\n\n" : '') . 'Admin Rejection: ' . $request->rejection_reason
        ]);
        return back()->with('success', 'Registration rejected successfully.');
    }

    // ==========================================
    // 2. FRONTEND REGISTRATION METHODS
    // ==========================================

    public function showRegistrationForm()
{
    // Check if user is coming from Senior Citizen flow
    $isSenior = request('senior');

    // Select degrees based on user type, but keep departments same
    $degrees = $isSenior
        ? config('alumni_options.senior_degrees')
        : config('alumni_options.degrees');

    // ✅ Sirf standalone "Membership" type fetch karo — Summit/Meet/+ wale exclude karo
    $registrationTypes = RegistrationType::where('status', 'active')
        ->where('name', 'NOT LIKE', '%Summit%')
        ->where('name', 'NOT LIKE', '%Meet%')
        ->where('name', 'NOT LIKE', '%+%')
        ->get();

    return view('frontend.pages.registration-new', [
        'degrees' => $degrees,
        'departments' => config('alumni_options.departments'),
        'countries' => config('alumni_options.all_countries'),
        'saarcCountries' => config('alumni_options.saarc_countries'),
        'registrationTypes' => $registrationTypes, // ✅ Filtered list
    ]);
}

    public function storeFrontendRegistration(Request $request)
    {
        // 1. Verify Cloudflare Captcha
        $captchaVerification = $this->verifyCloudflareCaptcha($request->input('cf-turnstile-response'));

        if (!$captchaVerification['success']) {
            Log::warning('REGISTRATION: Captcha Failed', $captchaVerification);
            return back()->withErrors(['cf-turnstile-response' => 'CAPTCHA verification failed.'])->withInput();
        }

        Log::info('REGISTRATION: Captcha Passed. Running Main Validation...');

        // 2. Determine allowed degrees based on user type (Senior vs Student)
        $isSenior = $request->boolean('is_senior_citizen');
        $allowedDegrees = $isSenior
            ? config('alumni_options.senior_degrees')
            : config('alumni_options.degrees');

        // 3. Main Validation
        $validated = $request->validate([
            'title' => 'required|in:Dr.,Prof.,Mr.,Mrs.,Ms.',
            'firstname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'lastname' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'contact_number' => 'required|string|max:20',
            'whatsapp_number' => 'nullable|string|max:20',
            'year_of_passing' => 'nullable|integer|min:1950|max:' . date('Y'),
            'year_of_joining_faculty' => 'nullable|integer|min:1950|max:' . date('Y'),

            // ✅ Dynamic validation for Degree (Changes based on Senior/Student)
            'degree_completed' => ['required', 'string', Rule::in($allowedDegrees)],

            // ✅ Same merged department list for both Senior and Student
            'department' => ['required', 'string', Rule::in(config('alumni_options.departments'))],

            'email' => 'required|email|unique:alumni_registrations,email',
            'password' => 'required|min:8|confirmed',
            'residence_country' => 'required|string',
            'registration_type_id' => 'required|exists:registration_types,id',
            'donation_amount' => 'nullable|numeric|min:0',
            'agreed_to_rules' => 'accepted',
            'cf-turnstile-response' => 'required',
            'is_senior_citizen' => 'nullable|boolean',
            'documentary_proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        Log::info('REGISTRATION: Main Validation Passed. Starting DB Transaction...');

        DB::beginTransaction();
        try {
            $regType = RegistrationType::findOrFail($validated['registration_type_id']);
            Log::info('REGISTRATION: Registration Type Found', ['type_id' => $regType->id, 'name' => $regType->name]);

            // 4. Create Core Record
            $registration = AlumniRegistration::create([
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'registration_type_id' => $validated['registration_type_id'],
                'status' => 'payment_pending',
                'is_senior_citizen' => $isSenior, // ✅ Flag saved to trigger PCAASS ID generation
            ]);
            Log::info('REGISTRATION: Core Record Created', ['user_id' => $registration->id]);

            // 5. Create Profile Record
            $registration->profile()->create([
                'title' => $validated['title'],
                'firstname' => $validated['firstname'],
                'middlename' => $validated['middlename'],
                'lastname' => $validated['lastname'],
                'date_of_birth' => $validated['date_of_birth'],
                'contact_number' => $validated['contact_number'],
                'whatsapp_number' => $validated['whatsapp_number'],
                'year_of_passing' => $validated['year_of_passing'] ?? null,
                'year_of_joining_faculty' => $validated['year_of_joining_faculty'] ?? null,
                'degree_completed' => $validated['degree_completed'],
                'department' => $validated['department'],
                'residence_country' => $validated['residence_country'],
            ]);
            Log::info('REGISTRATION: Profile Record Created');

            // 6. Create Document Record
            $photoPath = null;
            if ($request->hasFile('profile_photo_path')) {
                $photoPath = $request->file('profile_photo_path')->store('alumni-photos', 'public');
                Log::info('REGISTRATION: Photo Uploaded', ['path' => $photoPath]);
            }

            $proofPath = null;
            if ($request->hasFile('documentary_proof')) {
                $proofPath = $request->file('documentary_proof')->store('alumni-documents', 'public');
                Log::info('REGISTRATION: Documentary Proof Uploaded', ['path' => $proofPath]);
            }

            $registration->documents()->create([
                'profile_photo_path'     => $photoPath,
                'documentary_proof_path' => $proofPath,
                'agreed_to_rules'        => true,
            ]);
            Log::info('REGISTRATION: Document Record Created');
            DB::commit();
            Log::info('REGISTRATION: DB Committed Successfully!');

            // 7. Auto Login
            Auth::guard('alumni')->login($registration);
            Log::info('REGISTRATION: User Logged In');

            // 8. Handle Donation Session
            if (isset($validated['donation_amount']) && $validated['donation_amount'] > 0) {
                session(['pending_donation' => $validated['donation_amount']]);
                Log::info('REGISTRATION: Donation added to session', ['amount' => $validated['donation_amount']]);
            }

            Log::info('=== REGISTRATION COMPLETED SUCCESSFULLY ===');
            return redirect()->route('alumni.payment')->with('success', 'Registration successful! Please complete your payment.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('=== REGISTRATION FAILED ===', [
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Registration failed: ' . $e->getMessage())->withInput();
        }
    }

    // ==========================================
    // 3. PAYMENT & ACCOMPANYING PERSONS METHODS
    // ==========================================

public function paymentPage()
{
    $user = Auth::guard('alumni')->user();
    $user->load(['accompanyingPersons', 'payments', 'registrationType']);

    $regType = RegistrationType::find($user->registration_type_id);
    $baseRegistrationCharge = $regType ? $regType->amount : 0;

    // ✅ NEW LOGIC: Agar existing member hai (search karke aaya hai), toh membership fee 0 kar do
    $isExistingMember = session('is_existing_member', false);
    $registrationCharge = $isExistingMember ? 0 : $baseRegistrationCharge;

    $actualAccompanyingCharge = $user->accompanyingPersons()->sum('charge');
    $totalPaidEver = $user->payments()->sum('amount');

    $pendingDonation = session('pending_donation', 0);
    $pendingAccCharge = session('pending_accompanying_charge', 0);

    if ($totalPaidEver >= ($baseRegistrationCharge + $actualAccompanyingCharge)) {
        $pendingAccCharge = 0;
        session()->forget('pending_accompanying_charge');
    }

    $totalAmount = $registrationCharge + $actualAccompanyingCharge + $pendingDonation;

    if ($totalPaidEver == 0) {
        $balanceDue = $registrationCharge + $pendingAccCharge + $pendingDonation;
    } else {
        $balanceDue = $pendingAccCharge + $pendingDonation;
    }

    // ✅ FIX: Blade file expects $accompanyingCharge, so we map it here
    $accompanyingCharge = $actualAccompanyingCharge;

    return view('frontend.pages.payment', compact(
        'user', 
        'registrationCharge', 
        'accompanyingCharge', // ✅ Yeh variable blade file ke liye zaroori hai
        'pendingAccCharge',
        'pendingDonation', 
        'balanceDue', 
        'totalAmount', 
        'totalPaidEver', 
        'isExistingMember'
    ));
}

    public function submitUtr(Request $request)
    {
        $user = Auth::guard('alumni')->user();

        $pendingAccCharge = session('pending_accompanying_charge', 0);
        $pendingDonation = session('pending_donation', 0);

        $regType = RegistrationType::find($user->registration_type_id);
        $registrationCharge = $regType ? $regType->amount : 0;

        $totalPaidEver = $user->payments()->sum('amount');

        if ($totalPaidEver == 0) {
            $thisPaymentAmount = $registrationCharge + $pendingAccCharge + $pendingDonation;
        } else {
            $thisPaymentAmount = $pendingAccCharge + $pendingDonation;
        }

        if ($thisPaymentAmount <= 0) {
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
            // ✅ FIX: If it's the first payment and includes a donation, create separate records for proper accounting
            if ($totalPaidEver == 0 && $pendingDonation > 0) {

                // 1. Payment record for Registration (and Accompanying if applicable)
                $user->payments()->create([
                    'registration_type_id' => $user->registration_type_id,
                    'type' => 'registration',
                    'amount' => $registrationCharge + $pendingAccCharge,
                    'currency' => 'INR',
                    'gateway' => 'manual_upi',
                    'utr_number' => $validated['payment_transaction_id'],
                    'screenshot_path' => $screenshotPath,
                    'status' => 'pending',
                ]);

                // 2. Separate payment record for Donation (with the same UTR)
                $user->payments()->create([
                    'registration_type_id' => $user->registration_type_id,
                    'type' => 'donation',
                    'amount' => $pendingDonation,
                    'currency' => 'INR',
                    'gateway' => 'manual_upi',
                    'utr_number' => $validated['payment_transaction_id'],
                    'screenshot_path' => $screenshotPath,
                    'status' => 'pending',
                ]);
            } else {
                // Normal single payment record (when only one item is being paid)
                $paymentType = 'registration'; // Default

                if ($pendingDonation > 0 && $pendingAccCharge == 0 && $totalPaidEver >= $registrationCharge) {
                    $paymentType = 'donation';
                } elseif ($pendingAccCharge > 0) {
                    $paymentType = 'accompanying';
                }

                $user->payments()->create([
                    'registration_type_id' => $user->registration_type_id,
                    'type' => $paymentType,
                    'amount' => $thisPaymentAmount,
                    'currency' => 'INR',
                    'gateway' => 'manual_upi',
                    'utr_number' => $validated['payment_transaction_id'],
                    'screenshot_path' => $screenshotPath,
                    'status' => 'pending',
                ]);
            }

            // ✅ Clear session since payment was successfully submitted
            session()->forget('pending_accompanying_charge');
            session()->forget('pending_donation');

            $user->update(['status' => 'payment_pending']);

            DB::commit();
            return redirect()->route('alumni.profile')->with('success', 'Payment of INR ' . number_format($thisPaymentAmount, 2) . ' submitted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment Submission Failed: ' . $e->getMessage());
            return back()->with('error', 'Payment submission failed. Please try again.');
        }
    }

    public function addAccompanyingFromPayment(Request $request)
    {
        $user = Auth::guard('alumni')->user();
        $validated = $request->validate([
            'belongs_to_pgi' => 'required|boolean',
            'title' => 'required|string|max:10',
            'full_name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:150',
            'gender' => 'required|in:Male,Female,Other',
            'requires_membership' => 'nullable|boolean',
            'member_id' => 'nullable|string|max:255',
        ]);

        $rateConfig = AccompanyingPersonRate::where('status', true)->first();
        $baseCharge = $rateConfig ? $rateConfig->base_rate : 5000;
        $finalCharge = $baseCharge;

        if ($request->belongs_to_pgi == 1 && $rateConfig && $rateConfig->is_discount_enabled) {
            $finalCharge = $baseCharge - (($baseCharge * $rateConfig->discount_percentage) / 100);
        }

        $user->accompanyingPersons()->create([
            'name' => $request->full_name,
            'relation' => 'Accompanying Person',
            'is_alumni' => $request->belongs_to_pgi == 1,
            'alumni_membership_id' => $request->member_id,
            'wants_membership' => $request->requires_membership == 1,
            'charge' => round($finalCharge, 2),
            'title' => $request->title,
            'age' => $request->age,
            'gender' => $request->gender,
        ]);

        // ✅ Add this new charge to the "Pending Payment" session bucket
        $currentPending = session('pending_accompanying_charge', 0);
        session(['pending_accompanying_charge' => $currentPending + $finalCharge]);

        return redirect()->route('alumni.payment')->with('success', 'Accompanying person added! Please pay the new charge of INR ' . number_format($finalCharge, 2));
    }

    public function submitDonation(Request $request)
    {
        $validated = $request->validate([
            'donation_amount' => 'required|numeric|min:100'
        ]);

        session(['pending_donation' => $validated['donation_amount']]);

        return redirect()->route('alumni.payment')->with('success', 'Donation added! Please complete this new payment via UPI.');
    }

    public function deleteAccompanyingFromPayment($id)
    {
        $user = Auth::guard('alumni')->user();
        $person = $user->accompanyingPersons()->findOrFail($id);

        // ✅ Deduct the person's charge from the session
        $personCharge = $person->charge;
        $currentPending = session('pending_accompanying_charge', 0);
        $newPending = max(0, $currentPending - $personCharge);

        session(['pending_accompanying_charge' => $newPending]);

        // ✅ Now delete the person
        $person->delete();

        return back()->with('success', 'Accompanying person removed! Charge of INR ' . number_format($personCharge, 2) . ' deducted from payment.');
    }

    public function updatePreference(Request $request)
    {
        $user = Auth::guard('alumni')->user();
        $validated = $request->validate(['registration_type_id' => 'required|exists:registration_types,id']);

        $newRegType = RegistrationType::findOrFail($validated['registration_type_id']);
        $user->update([
            'registration_type_id' => $validated['registration_type_id'],
        ]);

        return back()->with('success', 'Registration type updated successfully!');
    }

    // ==========================================
    // 4. HELPER METHODS
    // ==========================================

    private function verifyCloudflareCaptcha($token)
    {
        if (empty($token)) return ['success' => false, 'error' => 'CAPTCHA token is missing.'];

        $response = Http::asForm()->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
            'secret' => env('CLOUDFLARE_TURNSTILE_SECRET_KEY'),
            'response' => $token,
            'remoteip' => request()->ip(),
        ]);

        $result = $response->json();
        if (empty($result['success'])) {
            Log::error('Cloudflare Turnstile Verification Failed: ', $result);
        }
        return $result;
    }

    public function export(Request $request)
    {
        $filename = 'alumni_registrations_' . date('Y-m-d') . '.xlsx';
        return Excel::download(new AlumniRegistrationsExport($request), $filename);
    }

    public function approvePayment($id)
    {
        $payment = Payment::findOrFail($id);

        $payment->update(['status' => 'success']);

        $user = $payment->alumniRegistration;

        // 3. ✅ AUTO-APPROVE LOGIC
        if ($user && $user->status !== 'approved') {
            $regType = RegistrationType::find($user->registration_type_id);
            $requiredAmount = $regType ? $regType->amount : 0;
            $totalPaid = $user->payments()->where('status', 'success')->sum('amount');

            if ($totalPaid >= $requiredAmount) {
                $user->update([
                    'status' => 'approved',
                    'approved_at' => now(),
                    'approved_by' => auth()->id()
                ]);
            }
        }

        return back()->with('success', 'Payment approved successfully!');
    }

    // Preview dikhane ke liye
    // Preview dikhane ke liye
    public function showReceipt(Payment $payment)
    {
        $payment->load([
            'alumniRegistration.profile',
            'alumniRegistration.registrationType'
        ]);
        if (!$payment->alumniRegistration) {
            abort(404, 'Alumni registration not found for this payment');
        }

        $alumni = $payment->alumniRegistration;
        $membershipId = $alumni->membership_id ?? 'N/A';

        // ✅ SAFE AMOUNT TO WORDS CONVERSION
        $amountWords = number_format($payment->amount, 2) . ' INR only'; // Default fallback

        // Check if global \NumberFormatter class exists (requires 'intl' extension)
        if (class_exists('\NumberFormatter')) {
            try {
                // ✅ Notice the backslash (\) before NumberFormatter
                $fmt = new \NumberFormatter('en_IN', \NumberFormatter::SPELLOUT);
                $rupees = (int) floor($payment->amount);
                $paise = (int) round(($payment->amount - $rupees) * 100);

                $words = ucfirst($fmt->format($rupees)) . ' rupees';
                if ($paise > 0) {
                    $words .= ' and ' . $fmt->format($paise) . ' paise';
                }
                $amountWords = $words . ' only';
            } catch (\Exception $e) {
                // Agar koi bhi error aaye, toh default fallback use karein
                $amountWords = number_format($payment->amount, 2) . ' INR only';
            }
        }

        $data = compact('payment', 'alumni', 'membershipId', 'amountWords');

        return view('backend.pages.alumni-registrations.receipt-preview', $data);
    }


    // PDF download karne ke liye
    public function downloadReceipt(Payment $payment)
    {
        $payment->load([
            'alumniRegistration.profile',
            'alumniRegistration.registrationType'
        ]);
        if (!$payment->alumniRegistration) {
            abort(404, 'Alumni registration not found for this payment');
        }

        $alumni = $payment->alumniRegistration;
        $membershipId = $alumni->membership_id ?? 'N/A';

        // ✅ SAFE AMOUNT TO WORDS CONVERSION (Same logic)
        $amountWords = number_format($payment->amount, 2) . ' INR only';

        if (class_exists('\NumberFormatter')) {
            try {
                $fmt = new \NumberFormatter('en_IN', \NumberFormatter::SPELLOUT);
                $rupees = (int) floor($payment->amount);
                $paise = (int) round(($payment->amount - $rupees) * 100);

                $words = ucfirst($fmt->format($rupees)) . ' rupees';
                if ($paise > 0) {
                    $words .= ' and ' . $fmt->format($paise) . ' paise';
                }
                $amountWords = $words . ' only';
            } catch (\Exception $e) {
                $amountWords = number_format($payment->amount, 2) . ' INR only';
            }
        }

        $data = compact('payment', 'alumni', 'membershipId', 'amountWords');

        // PDF generate karein
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('backend.pages.alumni-registrations.receipt-pdf', $data);

        // PDF download karwayein
        $filename = 'Receipt_PCAAS' . $payment->id . '_' . date('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }
    public function changePassword(Request $request, AlumniRegistration $alumniRegistration)
    {
        $validated = $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $alumniRegistration->update([
            'password'      => Hash::make($validated['password']),
            'last_password' => $validated['password'],
        ]);

        return back()->with('success', 'Password changed successfully!');
    }
    public function impersonate(AlumniRegistration $alumniRegistration)
    {

        Auth::guard('alumni')->login($alumniRegistration);

        return redirect()->route('alumni.profile')->with('success', 'You are now logged in as ' . $alumniRegistration->full_name);
    }
    // ==========================================
    // 5. SEND WELCOME EMAIL
    // ==========================================

    public function sendWelcomeEmail(AlumniRegistration $alumniRegistration)
    {
        // ✅ Sirf approved users ko email bhej sakte hain
        if ($alumniRegistration->status !== 'approved') {
            return back()->with('error', 'Email can only be sent to APPROVED registrations.');
        }

        $alumniRegistration->load(['profile', 'registrationType', 'payments']);

        try {
            Mail::to($alumniRegistration->email)->send(new AlumniWelcomeMail($alumniRegistration));

            // ✅ Track karo ki email kab bheja gaya
            $alumniRegistration->update(['welcome_email_sent_at' => now()]);

            return back()->with('success', 'Welcome email sent successfully to ' . $alumniRegistration->email . '!');
        } catch (\Exception $e) {
            Log::error('Welcome Email Failed for ID ' . $alumniRegistration->id . ': ' . $e->getMessage());
            return back()->with('error', 'Failed to send email: ' . $e->getMessage());
        }
    }
    // ==========================================
    // 6. SENIOR CITIZEN FLOW
    // ==========================================

    public function membershipSearchForm()
    {

        return view('frontend.pages.membership-search', [
            'results' => null,
            'searchTerm' => null,
        ]);
    }

    public function membershipSearch(Request $request)
    {
        // ✅ GET request (page refresh) par empty search page return karo
        if ($request->isMethod('get') && !$request->filled('search_term')) {
            return view('frontend.pages.membership-search', [
                'results' => null,
                'searchTerm' => null,
            ]);
        }
        $request->validate(['search_term' => 'required|string|min:3|max:100']);
        $term = trim($request->search_term);
        $digits = preg_replace('/\D+/', '', $term);

        $results = SeniorCitizenAlumni::where(function ($q) use ($term, $digits) {
            $q->where('old_member_id', 'LIKE', "%{$term}%")
                ->orWhere('email', 'LIKE', "%{$term}%")
                ->orWhere('first_name', 'LIKE', "%{$term}%")
                ->orWhere('last_name', 'LIKE', "%{$term}%")
                ->orWhereRaw("CONCAT(first_name, ' ', middle_name, ' ', last_name) LIKE ?", ["%{$term}%"]);

            if (strlen($digits) >= 6) {
                $q->orWhere(function ($q2) use ($digits) {
                    $q2->where('phone', 'LIKE', "%{$digits}%")
                        ->orWhere('whatsapp', 'LIKE', "%{$digits}%");
                });
            }
        })
            // ✅ REMOVED the filters that excluded unpaid users
            // ->whereNotNull('old_member_id')
            // ->where('old_member_id', '!=', '')
            ->orderBy('old_member_id')
            ->limit(20)
            ->get();

        return view('frontend.pages.membership-search', [
            'results' => $results,
            'searchTerm' => $term,
        ]);
    }

    public function claimForm($id)
    {
        // ✅ Removed the old_member_id filters
        $senior = SeniorCitizenAlumni::findOrFail($id);

        // If an account with this email already exists, redirect to login
        if ($senior->email && AlumniRegistration::where('email', $senior->email)->exists()) {
            return redirect()->route('alumni-login')->with('error', 'This email is already registered. Please login.');
        }

        return view('frontend.pages.membership-claim', compact('senior'));
    }

    public function claimMembership(Request $request)
    {
        $validated = $request->validate([
            'senior_citizen_id' => 'required|exists:senior_citizen_alumni,id',
            'verify_field' => 'required|string',
            'password' => 'required|min:8|confirmed',
            'agreed_to_rules' => 'accepted',
        ]);

        $senior = SeniorCitizenAlumni::findOrFail($validated['senior_citizen_id']);

        // Verify ownership
        $entered = strtolower(trim($validated['verify_field']));
        $recordEmail = strtolower(trim($senior->email ?? ''));
        $recordPhone = preg_replace('/\D+/', '', $senior->phone ?? '');
        $enteredDigits = preg_replace('/\D+/', '', $entered);

        $isMatch = ($recordEmail && $entered === $recordEmail)
            || ($recordPhone && strlen($enteredDigits) >= 8 && str_contains($recordPhone, $enteredDigits));

        if (!$isMatch) {
            return back()->withErrors(['verify_field' => 'Email/Phone does not match our records.'])->withInput();
        }

        if (!$senior->email) {
            return back()->withErrors(['verify_field' => 'No email on record. Please contact support at 9056958409.'])->withInput();
        }

        // Duplicate checks
        if (AlumniRegistration::withTrashed()->where('email', $senior->email)->exists()) {
            return back()->withErrors(['verify_field' => 'This email is already registered. Please login.'])->withInput();
        }

        // ✅ Only check membership_id if it exists
        if ($senior->old_member_id && AlumniRegistration::withTrashed()->where('membership_id', $senior->old_member_id)->exists()) {
            return back()->withErrors(['verify_field' => 'This Member ID is already claimed. Please login.'])->withInput();
        }

        $regType = RegistrationType::where('status', 'active')->orderBy('id')->first();

        DB::beginTransaction();
        try {
            // ✅ Generate new PCAASS ID if old_member_id is blank
            $membershipId = $senior->old_member_id;
            if (empty($membershipId)) {
                $lastNumber = AlumniRegistration::withTrashed()
                    ->where('membership_id', 'LIKE', 'PCAASS%')
                    ->selectRaw("MAX(CAST(SUBSTRING(membership_id, 7) AS UNSIGNED)) as max_number")
                    ->value('max_number');
                $nextNumber = ((int) $lastNumber) + 1;
                $membershipId = 'PCAASS' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            }

            $registration = AlumniRegistration::create([
                'email' => $senior->email,
                'password' => Hash::make($validated['password']),
                'last_password' => $validated['password'],
                'registration_type_id' => $regType->id ?? null,
                'status' => 'approved',
                'approved_at' => now(),
                'is_senior_citizen' => true,
                'membership_id' => $membershipId,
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
                'year_of_joining_faculty' => $senior->year_of_joining,
                'residence_country' => $senior->residence_country,
            ]);

            $registration->documents()->create(['agreed_to_rules' => true]);

            // Copy successful payments if any
            $oldPayments = $senior->payments()->where('status', 'Success')->get();
            foreach ($oldPayments as $old) {
                $coreAmount = ($old->membership_fee ?? 0) + ($old->summit_fee ?? 0) + ($old->accommodation_paid ?? 0);
                if ($coreAmount > 0) {
                    $registration->payments()->create([
                        'registration_type_id' => $regType->id ?? null,
                        'type' => 'registration',
                        'amount' => $coreAmount,
                        'currency' => $old->currency ?: 'INR',
                        'gateway' => $old->mode_of_payment ?: 'manual',
                        'utr_number' => $old->order_id,
                        'status' => 'success',
                    ]);
                }
                if (($old->donation_paid ?? 0) > 0) {
                    $registration->payments()->create([
                        'registration_type_id' => $regType->id ?? null,
                        'type' => 'donation',
                        'amount' => $old->donation_paid,
                        'currency' => $old->currency ?: 'INR',
                        'gateway' => $old->mode_of_payment ?: 'manual',
                        'utr_number' => $old->order_id,
                        'status' => 'success',
                    ]);
                }
            }

            DB::commit();
            Auth::guard('alumni')->login($registration);

            return redirect()->route('alumni.profile')
                ->with('success', 'Welcome back! Your Membership ID is ' . $registration->membership_id);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Senior Claim Failed: ' . $e->getMessage());
            return back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }
}
