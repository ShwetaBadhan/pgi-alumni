@extends('frontend.layout.master')
@section('title', 'Set Your Password | PGI Alumni')
@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap');

    :root {
        --ink: #14263a; --teal: #1b1973; --teal-light: #2d2b8a;
        --gold: #c8963e; --gold-soft: #fbf3e2;
        --paper: #f8fafc; --line: #e2e8f0; --muted: #64748b; --danger: #b3261e;
    }

    .set-pwd-page {
        font-family: 'DM Sans', sans-serif;
        background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
        padding: 60px 0 80px; color: var(--ink); min-height: 80vh;
    }

    .pwd-card {
        background: #fff; border-radius: 20px;
        box-shadow: 0 20px 40px rgba(20, 38, 58, 0.08);
        overflow: hidden; max-width: 600px; margin: 0 auto; border: 1px solid var(--line);
    }

    .pwd-header {
        background: var(--teal); color: #fff; padding: 32px 40px; text-align: center;
    }
    .pwd-header h2 {
        font-family: 'Fraunces', serif; font-size: 28px; margin: 0 0 8px;
    }
    .pwd-header p { margin: 0; font-size: 15px; opacity: 0.9; }

    .pwd-body { padding: 40px; }

    .welcome-box {
        background: var(--gold-soft); border: 1px solid #ecd9ab; border-left: 4px solid var(--gold);
        border-radius: 12px; padding: 18px 20px; margin-bottom: 24px;
    }
    .welcome-box h5 { margin: 0 0 6px; font-family: 'Fraunces', serif; color: var(--ink); font-size: 18px; }
    .welcome-box p { margin: 0; font-size: 14px; color: #5b4a22; line-height: 1.5; }

    .form-label { font-weight: 600; font-size: 14px; color: var(--ink); margin-bottom: 6px; display: block; }
    .form-input {
        width: 100%; height: 50px; padding: 0 16px; font-size: 15px; color: var(--ink);
        border: 1.5px solid var(--line); border-radius: 10px; background: #fff;
        transition: all 0.2s; outline: none; font-family: 'DM Sans', sans-serif;
    }
    .form-input:focus { border-color: var(--teal); box-shadow: 0 0 0 4px rgba(27, 25, 115, 0.1); }
    .form-input::placeholder { color: #9aa7b6; }
    .form-input[readonly] { background: var(--paper); cursor: not-allowed; }

    .field-error { display: block; margin-top: 5px; font-size: 13px; color: var(--danger); font-weight: 500; }

    .pwd-hint {
        background: var(--paper); border: 1px solid var(--line); border-radius: 10px;
        padding: 14px 16px; margin: 16px 0 24px; font-size: 13px; color: var(--muted);
    }
    .pwd-hint ul { margin: 6px 0 0; padding-left: 18px; }
    .pwd-hint li { margin-bottom: 3px; }

    .btn-primary {
        width: 100%; padding: 16px; background: var(--teal); color: #fff;
        border: none; border-radius: 12px; font-size: 16px; font-weight: 700;
        cursor: pointer; transition: all 0.2s; font-family: 'DM Sans', sans-serif;
    }
    .btn-primary:hover { background: var(--teal-light); transform: translateY(-1px); }

    .alert-box { border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; font-size: 15px; }
    .alert-box.danger { background: #fdf0ef; border: 1px solid #f0c9c6; color: #7a1c16; }
    .alert-box.danger ul { margin: 0; padding-left: 18px; }
    .alert-box.success { background: #dcf3e6; border: 1px solid #a7d7c5; color: #17693a; }

    @media(max-width: 768px) {
        .pwd-body { padding: 24px; }
        .pwd-header { padding: 24px; }
    }
</style>

<div class="set-pwd-page">
    <div class="container">
        <div class="pwd-card">
            <div class="pwd-header">
                <h2>Set Your Password</h2>
                <p>Create a secure password for your alumni account</p>
            </div>

            <div class="pwd-body">
                @if (session('success'))
                    <div class="alert-box success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert-box danger">
                        <strong>Please fix the following:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="welcome-box">
                    <h5>Welcome back, {{ $user->profile->firstname ?? 'Member' }}!</h5>
                    <p>
                        Your account has been reactivated with Member ID: 
                        <strong>{{ $user->membership_id }}</strong>. 
                        Please set a secure password to access your account in the future.
                    </p>
                </div>

                <form method="POST" action="{{ route('unified.set-password.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input class="form-input" type="email" value="{{ $user->email }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Create Password <span style="color:var(--danger)">*</span></label>
                        <input class="form-input" type="password" name="password" required placeholder="Minimum 8 characters">
                        @error('password')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Confirm Password <span style="color:var(--danger)">*</span></label>
                        <input class="form-input" type="password" name="password_confirmation" required placeholder="Re-enter your password">
                    </div>

                    <div class="pwd-hint">
                        <strong>Password Requirements:</strong>
                        <ul>
                            <li>Minimum 8 characters</li>
                            <li>Use uppercase, lowercase, numbers and symbols</li>
                            <li>Avoid common words or patterns</li>
                        </ul>
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="feather-lock"></i> Set Password & Continue to Payment
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection