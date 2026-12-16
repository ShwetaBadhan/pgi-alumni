@extends('frontend.layout.master')
@section('title', 'Alumni Registration | PGI Alumni')
@section('content')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap');

        :root {
            --ink: #14263a;
            --teal: #1b1973;
            --teal-light: #2d2b8a;
            --gold: #c8963e;
            --gold-soft: #fbf3e2;
            --paper: #f8fafc;
            --line: #e2e8f0;
            --muted: #64748b;
            --danger: #b3261e;
        }

        .unified-reg-page {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
            padding: 60px 0 80px;
            color: var(--ink);
            min-height: 80vh;
        }

        .reg-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(20, 38, 58, 0.08);
            overflow: hidden;
            max-width: 850px;
            margin: 0 auto;
            border: 1px solid var(--line);
        }

        .reg-tabs {
            display: flex;
            background: var(--paper);
            border-bottom: 1px solid var(--line);
        }

        .reg-tab {
            flex: 1;
            padding: 22px;
            text-align: center;
            font-family: 'Fraunces', serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--muted);
            cursor: pointer;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: transparent;
            border-top: 0;
            border-left: 0;
            border-right: 0;
        }

        .reg-tab:hover {
            background: #edf2f7;
            color: var(--teal);
        }

        .reg-tab.active {
            color: var(--teal);
            background: #fff;
            border-bottom-color: var(--gold);
        }

        .tab-content {
            display: none;
            padding: 40px;
            animation: fadeIn 0.4s ease;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: var(--ink);
            margin-bottom: 6px;
            display: block;
        }

        .form-input {
            width: 100%;
            height: 50px;
            padding: 0 16px;
            font-size: 15px;
            color: var(--ink);
            border: 1.5px solid var(--line);
            border-radius: 10px;
            background: #fff;
            transition: all 0.2s;
            outline: none;
        }

        .form-input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 4px rgba(27, 25, 115, 0.1);
        }

        .form-input::placeholder {
            color: #9aa7b6;
        }

       
        .field-error {
            display: block;
            margin-top: 5px;
            font-size: 13px;
            color: var(--danger);
            font-weight: 500;
        }

        .btn-primary {
            width: 100%;
            padding: 16px;
            background: var(--teal);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 10px;
            font-family: 'DM Sans', sans-serif;
        }

        .btn-primary:hover {
            background: var(--teal-light);
            transform: translateY(-1px);
        }

        .info-box {
            background: var(--gold-soft);
            border: 1px solid #ecd9ab;
            border-left: 4px solid var(--gold);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
        }

        .info-box h5 {
            margin: 0 0 6px;
            font-family: 'Fraunces', serif;
            color: var(--ink);
        }

        .info-box p {
            margin: 0;
            font-size: 14px;
            color: #5b4a22;
        }

        .alert-box {
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .alert-box.danger {
            background: #fdf0ef;
            border: 1px solid #f0c9c6;
            color: #7a1c16;
        }

        .alert-box.danger ul {
            margin: 0;
            padding-left: 18px;
        }

        .chk-row {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 14px 16px;
            margin-top: 10px;
        }

        .chk-row input {
            flex: none;
            width: 20px;
            height: 20px;
            margin-top: 2px;
            accent-color: var(--teal);
            cursor: pointer;
        }

        .chk-row label {
            font-size: 14px;
            color: var(--muted);
            margin: 0;
            cursor: pointer;
            line-height: 1.5;
        }

        .chk-row a {
            color: var(--teal);
            font-weight: 600;
        }

        @media(max-width: 768px) {
            .reg-tabs {
                flex-direction: column;
            }

            .tab-content {
                padding: 24px;
            }
        }
    </style>

    <div class="unified-reg-page">
        <div class="container">
            <div class="text-center mb-5">
                <h2 style="font-family: 'Fraunces', serif; font-size: 36px; color: var(--teal); margin-bottom: 10px;">Alumni
                    Registration Portal</h2>
                <p style="color: var(--muted); font-size: 16px;">Choose your path below to register or reactivate your
                    membership.</p>
            </div>

            <div class="reg-card">
                <div class="reg-tabs">
                    <button type="button" class="reg-tab {{ $errors->any() && !session('error') ? '' : 'active' }}"
                        onclick="switchTab('search')">
                        <i class="feather-search"></i> Existing Member
                    </button>
                    <button type="button" class="reg-tab {{ $errors->any() && !session('error') ? 'active' : '' }}"
                        onclick="switchTab('register')">
                        <i class="feather-user-plus"></i> New Member
                    </button>
                </div>

                <!-- ✅ ERROR DISPLAY (yeh missing tha — isliye page same lag raha tha) -->
                @if (session('error'))
                    <div class="alert-box danger" style="margin: 24px 24px 0;">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert-box danger" style="margin: 24px 24px 0;">
                        <strong>Please fix the following:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- TAB 1: Search Existing Member -->
                <div id="tab-search" class="tab-content {{ $errors->any() && !session('error') ? '' : 'active' }}">
                    <div class="info-box">
                        <h5>Already Registered?</h5>
                        <p>Enter your Membership ID, Name, Email, or Phone Number. If found, you will be logged in instantly
                            and directed to pay only the Alumni Meet fee. No new membership fee will be charged if already
                            paid.</p>
                    </div>
                    <form method="POST" action="{{ route('unified.register.search') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label">Search your record</label>
                            <input class="form-input" type="text" name="search_term" value="{{ old('search_term') }}"
                                placeholder="e.g. PCAAS1234 / Dr. Sharma / email@example.com / 9876543210" required
                                minlength="3">
                            @error('search_term')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="btn-primary">
                            <i class="feather-search me-2"></i> Find My Record & Proceed
                        </button>
                    </form>
                    <p class="text-center mt-4" style="color: var(--muted); font-size: 14px;">
                        Can't find your record? <a href="#" onclick="switchTab('register'); return false;"
                            style="color: var(--teal); font-weight: 600;">Register as a New Member</a>
                    </p>
                </div>

                <!-- TAB 2: New Member Registration -->
                <div id="tab-register" class="tab-content {{ $errors->any() && !session('error') ? 'active' : '' }}">
                    <div class="info-box"
                        style="background: #eef2ff; border-color: #c7d2fe; border-left-color: var(--teal);">
                        <h5>New to the Portal?</h5>
                        <p>Fill in your basic details. A unique <strong>PCAAS Membership ID</strong> will be generated for
                            you. You will be charged a membership fee + ₹{{ number_format($summitFee) }} Alumni Meet fee.</p>
                    </div>

                    <form method="POST" action="{{ route('unified.register.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">First Name <span style="color:var(--danger)">*</span></label>
                                <input class="form-input" type="text" name="firstname" value="{{ old('firstname') }}"
                                    required>
                                @error('firstname')<span class="field-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name <span style="color:var(--danger)">*</span></label>
                                <input class="form-input" type="text" name="lastname" value="{{ old('lastname') }}"
                                    required>
                                @error('lastname')<span class="field-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address <span style="color:var(--danger)">*</span></label>
                                <input class="form-input" type="email" name="email" value="{{ old('email') }}" required>
                                @error('email')<span class="field-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number <span style="color:var(--danger)">*</span></label>
                                <input class="form-input" type="tel" name="contact_number"
                                    value="{{ old('contact_number') }}" placeholder="10 digit number" required>
                                @error('contact_number')<span class="field-error">{{ $message }}</span>@enderror
                            </div>
                              <div class="col-md-6">
    <label class="fl">Department at PGIMER <span class="req">*</span></label>
    <div class="rbt-modern-select bg-transparent height-45">
        <select class="w-100 selectpicker" name="department" data-live-search="true" required>
            <option value="">Select department you were related to at PGIMER *</option>
            {{-- ✅ Use $departments variable (Same list for both) --}}
            @foreach ($departments as $dept)
                <option value="{{ $dept }}" {{ old('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
            @endforeach
        </select>
    </div>
</div>
                            <div class="col-md-6">
                                <label class="form-label">Registration Category <span
                                        style="color:var(--danger)">*</span></label>
                                <div class="rbt-modern-select bg-transparent height-45">
                                    <select name="registration_type_id" id="registration_type_id" class="w-100 reg-type-select" required>
                                        <option value="">Select registration type *</option>
                                        @foreach ($registrationTypes as $type)
                                            <option value="{{ $type->id }}" data-amount="{{ $type->amount }}"
                                                {{ old('registration_type_id') == $type->id ? 'selected' : '' }}>
                                                {{ $type->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @error('registration_type_id')<span class="field-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Create Password <span style="color:var(--danger)">*</span></label>
                                <input class="form-input" type="password" name="password" required>
                                <span style="font-size:12px; color:var(--muted);">Min 8 characters</span>
                                @error('password')<span class="field-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm Password <span
                                        style="color:var(--danger)">*</span></label>
                                <input class="form-input" type="password" name="password_confirmation" required>
                            </div>
                            <div class="col-12">
                                <div class="chk-row">
                                    <input id="agreed_rules" name="agreed_to_rules" value="1" required type="checkbox" {{ old('agreed_to_rules') ? 'checked' : '' }}>
                                    <label for="agreed_rules">
                                        I agree that all the above information is correct and I agree to the
                                        <a href="{{ route('terms-and-condition') }}" target="_blank">Terms & Conditions</a>.
                                    </label>
                                </div>
                                @error('agreed_to_rules')<span class="field-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-primary">
                                    <i class="feather-check-circle me-2"></i> Register & Proceed to Payment
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.reg-tab').forEach(el => el.classList.remove('active'));

            document.getElementById('tab-' + tabName).classList.add('active');

            const tabs = document.querySelectorAll('.reg-tab');
            if (tabName === 'search') tabs[0].classList.add('active');
            else tabs[1].classList.add('active');
        }

        // ✅ Agar koi field error hai toh automatically New Member tab khul jaye
        document.addEventListener('DOMContentLoaded', function () {
            const hasFieldErrors = {{ $errors->any() && !session('error') ? 'true' : 'false' }};
            if (hasFieldErrors) switchTab('register');
        });
    </script>
@endsection