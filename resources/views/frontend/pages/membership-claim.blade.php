@extends('frontend.layout.master')
@section('title', 'Reactivate Membership | PGI Alumni')
@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap');
    .pgi-claim { --ink:#14263a; --teal:#1b1973; --gold:#c8963e; --paper:#f4f6f8; --line:#dde3ea; --muted:#64748b;
        font-family:'DM Sans',sans-serif; background:var(--paper); padding:48px 0 64px; color:var(--ink); }
    .pgi-claim .shell { max-width:680px; margin:0 auto; }
    .pgi-claim h4 { font-family:'Fraunces',serif; font-size:28px; font-weight:700; }
    .member-card { background:#fff; border:1px solid var(--line); border-left:5px solid var(--gold); border-radius:14px; padding:24px; margin-bottom:20px; }
    .member-card .mid { font-weight:700; color:var(--teal); font-size:18px; }
    .member-card .nm { font-family:'Fraunces',serif; font-size:22px; font-weight:700; margin:4px 0 10px; }
    .member-card table td { padding:4px 14px 4px 0; font-size:15px; color:var(--muted); }
    .member-card table td:last-child { color:var(--ink); font-weight:600; }
    .claim-form { background:#fff; border:1px solid var(--line); border-radius:14px; padding:26px; }
    .claim-form .fl { font-size:15px; font-weight:600; margin-bottom:7px; display:block; }
    .claim-form .fc { width:100%; height:48px; padding:0 14px; font-size:16px; border:1.5px solid var(--line); border-radius:10px; outline:0; }
    .claim-form .fc:focus { border-color:var(--teal); box-shadow:0 0 0 4px rgba(27,25,115,.12); }
    .btn-claim-submit { width:100%; padding:15px; background:var(--teal); color:#fff; border:0; border-radius:10px; font-size:17px; font-weight:700; cursor:pointer; margin-top:8px; }
    .btn-claim-submit:hover { background:#4a478f; }
</style>

<div class="pgi-claim">
    <div class="container">
        <div class="shell">
            <div class="text-center mb-4">
                <h4>Confirm You Are {{ trim($senior->title.' '.$senior->first_name.' '.$senior->last_name) }}</h4>
                <p style="color:var(--muted);">We found your old PCAAS record. Set a new password to reactivate your account.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            <!-- Member Card -->
            <div class="member-card">
                <div class="mid">{{ $senior->old_member_id ?: 'PCAAS Member' }}</div>
                <div class="nm">{{ trim($senior->title.' '.$senior->first_name.' '.$senior->middle_name.' '.$senior->last_name) }}</div>
                <table>
                    <tr><td>Email</td><td>{{ $senior->email ?: '—' }}</td></tr>
                    <tr><td>Phone</td><td>{{ $senior->phone ?: '—' }}</td></tr>
                    <tr><td>Department</td><td>{{ $senior->department ?: '—' }}</td></tr>
                    <tr><td>Degree</td><td>{{ $senior->degree_completed ?: '—' }}</td></tr>
                </table>
            </div>

            <!-- Claim Form -->
            <form method="POST" action="{{ route('alumni.membership.claim') }}" class="claim-form">
                @csrf
                <input type="hidden" name="senior_citizen_id" value="{{ $senior->id }}">

                <div class="mb-3">
                    <label class="fl">Verify yourself — enter your registered Email or Phone <span style="color:#b3261e">*</span></label>
                    <input class="fc" type="text" name="verify_field" 
                        value="{{ old('verify_field', $senior->email) }}" 
                        required
                        placeholder="{{ $senior->email ?: 'Email / Phone used earlier' }}">
                </div>

                @if (!$senior->email)
                <div class="mb-3">
                    <label class="fl">Your Email (new login) <span style="color:#b3261e">*</span></label>
                    <input class="fc" type="email" name="email" value="{{ old('email') }}" required>
                </div>
                @endif

                <div class="mb-3">
                    <label class="fl">Create Password <span style="color:#b3261e">*</span></label>
                    <input class="fc" type="password" name="password" required>
                </div>
                <div class="mb-3">
                    <label class="fl">Confirm Password <span style="color:#b3261e">*</span></label>
                    <input class="fc" type="password" name="password_confirmation" required>
                </div>

                <div class="mb-3">
                    <label style="display:flex; align-items:flex-start; gap:10px; cursor:pointer; font-size:14.5px; line-height:1.5; color:var(--ink, #14263a);">
                        <input type="checkbox" name="agreed_to_rules" value="1" required
                            {{ old('agreed_to_rules') ? 'checked' : '' }}
                            style="flex:none; width:18px; height:18px; margin-top:2px; cursor:pointer;
                                   appearance:auto !important; -webkit-appearance:auto !important;
                                   -moz-appearance:auto !important;
                                   background:#fff !important; border:1.5px solid #dde3ea !important;
                                   border-radius:4px !important; padding:0 !important;
                                   box-shadow:none !important; opacity:1 !important; visibility:visible !important;
                                   display:inline-block !important;">
                       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span>I confirm these details are mine and I agree to the alumni membership rules.</span>
                    </label>
                    @error('agreed_to_rules')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-claim-submit">Reactivate My Membership</button>
            </form>

            <p class="text-center mt-3">
                <a href="{{ route('alumni.membership') }}" style="color:var(--teal); font-weight:600;">← Back to search</a>
                &nbsp;|&nbsp;
                <a href="{{ route('alumni.register.create') }}" style="color:var(--teal); font-weight:600;">New member? Register here</a>
            </p>
        </div>
    </div>
</div>
@endsection