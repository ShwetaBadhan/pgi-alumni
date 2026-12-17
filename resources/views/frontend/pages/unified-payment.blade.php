@extends('frontend.layout.master')
@section('title', 'Payment | PGI Alumni')
@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap');

    /* ✅ NAYA (variables :root par — har jagah available) */
:root {
    --ink: #14263a; --teal: #1b1973; --teal-soft: #e4f1f0; --gold: #c8963e; --gold-soft: #fbf3e2;
    --paper: #f4f6f8; --line: #dde3ea; --muted: #64748b; --danger: #b3261e;
}
.pgi-pay {
    font-family: 'DM Sans', sans-serif; font-size: 16px; line-height: 1.55; color: var(--ink);
    background: var(--paper); padding: 48px 0 56px;
}

    .pgi-card { background: #fff; border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 1px 2px rgba(20,38,58,.04); margin-bottom: 24px; overflow: hidden; }
    .pgi-card-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 16px 24px; border-bottom: 1px solid var(--line); }
    .pgi-pay .pgi-card-head h5 { margin: 0; font-size: 18px; font-weight: 700; color: var(--ink); font-family: 'Fraunces', serif; }
    .pgi-card-head.teal { background: var(--teal); border: 0; }
    .pgi-pay .pgi-card-head.teal h5 { color: #fff; }
    .pgi-card-body { padding: 24px; }

    .fee-row { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 16px 24px; border-top: 1px solid var(--line); flex-wrap: wrap; }
    .fee-row:first-child { border-top: 0; }
    .fee-row .lbl { font-weight: 600; font-size: 16px; display: flex; align-items: center; gap: 8px; }
    .fee-row .lbl small { display: block; color: var(--muted); font-weight: 400; font-size: 14px; }
    .fee-row .val { font-weight: 700; font-size: 16px; white-space: nowrap; }
    .fee-total { background: var(--teal-soft); }
    .fee-total .lbl { font-size: 18px; }
    .fee-total .val { font-family: 'Fraunces', serif; font-size: 26px; color: var(--teal); }

    /* ✅ WORKING DROPDOWN (From PG Form) */
    .rbt-modern-select { width: 100% !important; }
    .rbt-modern-select select,
    .pgi-pay select.form-control {
        width: 100%; height: 48px; padding: 0 14px; font-size: 16px; color: var(--ink);
        background: #fff; border: 1.5px solid var(--line); border-radius: 10px;
        box-shadow: none; outline: 0; transition: border-color .15s, box-shadow .15s;
        appearance: auto;
    }
    .pgi-pay select.form-control:focus { border-color: var(--teal); box-shadow: 0 0 0 4px rgba(15,107,107,.12); }

    .chk { display: flex; gap: 12px; align-items: flex-start; }
    .chk input { flex: none; width: 20px; height: 20px; margin-top: 3px; accent-color: var(--teal); cursor: pointer; }
    .pgi-pay .chk label { font-size: 15px; font-weight: 500; margin: 0; cursor: pointer; }
    .chk-box { background: var(--paper); border: 1px solid var(--line); border-radius: 12px; padding: 14px 16px; margin-bottom: 12px; }

    .btn-pgi { background: var(--teal); color: #fff; border: 0; border-radius: 10px; padding: 14px 20px; font-weight: 600; font-size: 16px; cursor: pointer; transition: background .2s; }
    .btn-pgi:hover { background: #4a478f; color: #fff; }
    .btn-pgi-sm { width: auto; padding: 8px 16px; font-size: 14px; }
    .btn-gold { background: var(--gold); color: #fff; border: 0; border-radius: 10px; padding: 10px 18px; font-weight: 600; font-size: 15px; cursor: pointer; transition: background .2s; }
    .btn-gold:hover { background: #a87c2f; color: #fff; }
    .btn-outline-pgi { background: #fff; color: var(--teal); border: 1.5px solid var(--teal); border-radius: 10px; padding: 8px 16px; font-weight: 600; font-size: 14px; cursor: pointer; }
    .btn-outline-pgi:hover { background: var(--teal-soft); }

    .qr-box { display: inline-block; padding: 16px; background: #fff; border: 2px solid var(--line); border-radius: 14px; }
    .breakup { text-align: left; background: var(--gold-soft); border: 1px solid #ecd9ab; border-radius: 12px; padding: 16px 18px; margin-top: 18px; font-size: 15px; }
    .breakup .line { display: flex; justify-content: space-between; gap: 12px; padding: 4px 0; }
    .breakup .line.total { border-top: 1px solid #e3cf9e; margin-top: 6px; padding-top: 10px; font-weight: 700; font-size: 17px; }

    .form-control { border-radius: 10px; min-height: 46px; font-size: 16px; border: 1.5px solid var(--line); }
    .form-control:focus { border-color: var(--teal); box-shadow: 0 0 0 4px rgba(15,107,107,.12); }
    .form-label { font-weight: 600; font-size: 15px; margin-bottom: 6px; }

    /* Modal */
    .pgi-modal .modal-content { border: 0; border-radius: 16px; overflow: hidden; }
  .pgi-modal .modal-header { background: #14263a; border: 0; padding: 18px 24px; }
.pgi-modal .modal-title { font-family: 'Fraunces', serif; font-size: 22px; color: #fff; }
.pgi-modal .modal-body { background: #f4f6f8; padding: 24px; }
.pgi-modal .modal-footer { border-top: 1px solid #dde3ea; padding: 16px 24px; }
    .pgi-modal .btn-close { filter: invert(1); }
    .pgi-modal .modal-body { background: var(--paper); padding: 24px; }
    .pgi-modal .q-block { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 16px 18px; margin-bottom: 16px; }
    .pgi-modal .q-title { display: block; font-size: 17px; font-weight: 700; margin-bottom: 10px; }

    /* Summit Modal Options */
    .summit-option { display: flex; align-items: center; gap: 14px; padding: 16px 18px; border: 2px solid var(--line); border-radius: 12px; background: #fff; margin-bottom: 12px; cursor: pointer; transition: all .2s; }
    .summit-option:hover { border-color: var(--teal); background: var(--teal-soft); }
    .summit-option input { width: 22px; height: 22px; accent-color: var(--teal); cursor: pointer; }
    .summit-option .opt-text { flex: 1; }
    .summit-option .opt-title { font-weight: 700; font-size: 16px; color: var(--ink); }
    .summit-option .opt-desc { font-size: 13px; color: var(--muted); margin-top: 2px; }
    .summit-option .opt-price { font-family: 'Fraunces', serif; font-size: 20px; font-weight: 700; color: var(--teal); }
/* ✅ Selected option highlight */
.summit-option:has(input:checked),
.summit-option.selected {
    border-color: var(--teal);
    background: var(--teal-soft);
    box-shadow: 0 0 0 4px rgba(27, 25, 115, .12);
}
.summit-option:has(input:checked) .opt-title,
.summit-option.selected .opt-title {
    color: var(--teal);
}
.summit-option:has(input:checked) .opt-price,
.summit-option.selected .opt-price {
    color: var(--teal);
}
    /* Accompanying table */
    .acc-table { width: 100%; border-collapse: collapse; font-size: 14px; background: #fff; margin-top: 12px; }
    .acc-table th { background: var(--paper); color: var(--muted); font-size: 13px; font-weight: 600; text-align: left; padding: 10px 14px; }
    .acc-table td { padding: 12px 14px; border-top: 1px solid var(--line); }
    .btn-danger-soft { background: #fff; color: var(--danger); border: 1px solid #f0c9c6; border-radius: 8px; padding: 5px 10px; font-weight: 600; font-size: 13px; cursor: pointer; }
    .btn-danger-soft:hover { background: #fdf0ef; }
</style>

<div class="pgi-pay">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                @if (session('success'))
                    <div class="alert alert-success" style="border-radius: 12px;">{{ session('success') }}</div>
                @endif

                              <!-- Order Summary -->
                @php
                    $combinedFee = $chargeableMembership + $chargeableSummit;
                    if ($chargeableMembership > 0 && $chargeableSummit > 0) {
                        $feeLabel = 'Membership + Alumni Summit';
                        $feeNote  = 'Registration & 2nd PGI Global Alumni Summit 2026 (18th - 20th Dec 2026)';
                    } elseif ($chargeableSummit > 0) {
                        $feeLabel = 'Alumni Summit Fee';
                        $feeNote  = '2nd PGI Global Alumni Summit 2026 (18th - 20th Dec 2026)';
                    } elseif ($chargeableMembership > 0) {
                        $feeLabel = 'Membership Fee';
                        $feeNote  = 'Alumni Society membership';
                    } else {
                        $feeLabel = '';
                        $feeNote  = '';
                    }
                @endphp

                <div class="pgi-card">
                    <div class="pgi-card-head"><h5>Payment Summary</h5></div>

                    <div class="fee-row">
                        <span class="lbl">User Type</span>
                        <span class="val">
                            {{ $isExistingMember ? 'Existing Member' : 'New Member' }}
                            @if($isExistingMember && $hasPaidMembership)
                                <small style="display:inline; color:#17693a;">(Membership Already Paid ✓)</small>
                            @endif
                        </span>
                    </div>

                                        @if ($summitPaid)
                        {{-- ✅ PAID: read-only, koi button nahi --}}
                        <div class="fee-row">
                            <span class="lbl">
                                Membership + Alumni Summit
                                <small>2nd PGI Global Alumni Summit 2026 (18th - 20th Dec 2026)</small>
                            </span>
                            <span class="val" style="color:#17693a;">Paid ✓</span>
                        </div>
                    @elseif ($combinedFee > 0)
                        {{-- Paid nahi: editable with Change/Add --}}
                        <div class="fee-row">
                            <span class="lbl">
                                {{ $feeLabel }}
                                <small>{{ $feeNote }}</small>
                            </span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="val">INR {{ number_format($combinedFee, 2) }}</span>
                                <button type="button" class="btn-gold btn-pgi-sm" data-bs-toggle="modal" data-bs-target="#summitModal">
                                    <i class="feather-edit-3"></i> {{ $wantsSummit ? 'Change' : 'Add' }}
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="fee-row">
                            <span class="lbl">
                                Alumni Summit 2026
                                <small>18th - 20th December 2026</small>
                            </span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="val" style="color: var(--muted);">Not included</span>
                                <button type="button" class="btn-gold btn-pgi-sm" data-bs-toggle="modal" data-bs-target="#summitModal">
                                    <i class="feather-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    @endif

                    <!-- ✅ ACCOMPANYING PERSONS -->
                    <div class="fee-row">
                        <span class="lbl">
                            Accompanying Persons
                            <small>{{ $user->accompanyingPersons->count() }} added</small>
                        </span>
                        <div class="d-flex align-items-center gap-2">
                            @if($accompanyingCharge > 0)
                                <span class="val">INR {{ number_format($accompanyingCharge, 2) }}</span>
                            @endif
                            <button type="button" class="btn-pgi btn-pgi-sm" data-bs-toggle="modal" data-bs-target="#addAccompanyingModal">
                                <i class="feather-plus"></i> Add
                            </button>
                        </div>
                    </div>

                    @if($user->accompanyingPersons->isNotEmpty())
                        <div style="padding: 0 24px 16px;">
                            <table class="acc-table">
                                <thead>
                                    <tr><th>#</th><th>Name</th><th>Age</th><th>Gender</th><th>Amount</th><th></th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($user->accompanyingPersons as $index => $person)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td class="fw-semibold">{{ $person->title }} {{ $person->name }}</td>
                                            <td>{{ $person->age ?? 'N/A' }}</td>
                                            <td>{{ $person->gender ?? 'N/A' }}</td>
                                            <td style="font-weight:700; color: var(--teal);">INR {{ number_format($person->charge, 2) }}</td>
                                            <td>
                                                <form action="{{ route('unified.payment.delete-accompanying', $person->id) }}" method="POST" class="js-remove-form" data-name="{{ $person->title }} {{ $person->name }}">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn-danger-soft"><i class="feather-trash-2"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <div class="fee-row fee-total">
                        <span class="lbl">Total Amount</span>
                        <span class="val">INR {{ number_format($totalAmount, 2) }}</span>
                    </div>

                    {{-- ✅ "Already Paid" minus wala row HATA DIYA --}}
                </div>

                <!-- Payment Form -->
                @if ($balanceDue > 0)
                    <div class="pgi-card">
                        <div class="pgi-card-head teal">
                            <h5><i class="feather-credit-card"></i> Pay Remaining Balance via UPI</h5>
                        </div>
                        <div class="pgi-card-body">
                            @php
                                $upiId = 'SBIBHIM.INSTANT94457614306650492@sbipay';
                                $merchantName = 'PGI Alumni Society';
                                $cleanAmount = number_format($balanceDue, 2, '.', '');
                                $note = 'Payment - ' . ($user->membership_id ?? 'New');
                                $upiString = "upi://pay?pa={$upiId}&pn=" . urlencode($merchantName) . "&am={$cleanAmount}&cu=INR&tn=" . urlencode($note);
                            @endphp

                            <div class="row g-4">
                                <div class="col-md-5 text-center">
                                    <h6 style="font-family: 'Fraunces', serif; margin-bottom: 16px;">Step 1: Scan & Pay</h6>
                                    <div class="qr-box">{!! QrCode::size(200)->generate($upiString) !!}</div>
                                    <div class="breakup">
                                        <div class="line total"><span>Pay Now</span><span>INR {{ number_format($balanceDue, 2) }}</span></div>
                                    </div>
                                </div>

                                <div class="col-md-7">
                                    <h6 style="font-family: 'Fraunces', serif; margin-bottom: 16px;">Step 2: Confirm Payment</h6>
                                    <form action="{{ route('unified.payment.submit-utr') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label">UPI Transaction ID (UTR) *</label>
                                            <input type="text" name="payment_transaction_id" class="form-control" placeholder="e.g., 324567890123" required>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label">Upload Screenshot *</label>
                                            <input type="file" name="payment_screenshot" class="form-control" accept="image/*,.pdf" required>
                                        </div>

                                        <div class="chk-box">
                                            <div class="chk">
                                                <input id="confirmPayment" name="confirm_payment" value="1" required type="checkbox">
                                                <label for="confirmPayment">I confirm that I have transferred <strong>INR {{ number_format($balanceDue, 2) }}</strong> via UPI. Fake UTR will lead to rejection.</label>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn-pgi" style="width:100%;">
                                            <i class="feather-check-circle"></i> Submit Payment Details
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="pgi-card text-center" style="padding: 40px;">
                        <div style="width: 64px; height: 64px; border-radius: 50%; background: #dcf3e6; color: #17693a; display: grid; place-items: center; font-size: 30px; margin: 0 auto 14px;"><i class="feather-check"></i></div>
                        <h5 style="font-family: 'Fraunces', serif; font-size: 24px;">Payment Completed!</h5>
                        <p>Your total payment of <strong>INR {{ number_format($totalAmount, 2) }}</strong> has been submitted successfully.</p>
                        <a href="{{ route('alumni.profile') }}" class="btn-pgi" style="max-width: 250px; margin: 20px auto 0; display: block;">Go to Dashboard</a>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@if (!$summitPaid)
@php
    // ✅ Existing paid member → Yes default checked, lekin "No" bhi dikhega
    $forceSummit = $isExistingMember && $hasPaidMembership;
    $showYes = $wantsSummit || $forceSummit;
@endphp
<!-- ✅ SUMMIT SELECTION MODAL -->
<div class="modal fade pgi-modal" id="summitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('unified.payment.update-options') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Alumni Summit 2026</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p style="color: var(--muted); margin-bottom: 18px;">Do you want to attend the 2nd PGI Global Alumni Summit (18th - 20th December 2026)?</p>

                    <label class="summit-option" for="summitYes">
                        <input type="radio" name="wants_summit" id="summitYes" value="1" {{ $showYes ? 'checked' : '' }} required>
                        <div class="opt-text">
                            <div class="opt-title">Yes, include Alumni Summit</div>
                            <div class="opt-desc">Full access to all summit sessions, meals & networking</div>
                        </div>
                        <div class="opt-price">INR {{ number_format($chargeableMembership + $summitFee) }}</div>
                    </label>

                    <label class="summit-option" for="summitNo">
                        <input type="radio" name="wants_summit" id="summitNo" value="0" {{ !$showYes ? 'checked' : '' }}>
                        <div class="opt-text">
                            <div class="opt-title">No, skip the Summit</div>
                            <div class="opt-desc">
                                @if ($chargeableMembership > 0)
                                    Membership only — no summit access
                                @else
                                    Membership already paid — no summit access
                                @endif
                            </div>
                        </div>
                        <div class="opt-price">
                            @if ($chargeableMembership > 0)
                                INR {{ number_format($chargeableMembership) }}
                            @else
                                <span style="color: #17693a; font-size: 16px;">✓ Nothing to Pay</span>
                            @endif
                        </div>
                    </label>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-pgi" style="background:#fff; color:var(--ink); border:1px solid var(--line);" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-pgi"><i class="feather-check"></i> Update & Recalculate</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
 <!-- Add Accompanying Person Modal -->
    <div class="modal fade pgi-modal" id="addAccompanyingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form action="{{ route('unified.payment.add-accompanying') }}" method="POST" class="w-100">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add accompanying person</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <!-- Step 1 -->
                        <div class="q-block">
                            <span class="q-title">Does the accompanying person belong to PGI?</span>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="belongs_to_pgi" id="belongsYes" value="1" onchange="togglePGIFields()">
                                <label class="form-check-label" for="belongsYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="belongs_to_pgi" id="belongsNo" value="0" onchange="togglePGIFields()">
                                <label class="form-check-label" for="belongsNo">No</label>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div id="hasMembershipSection" class="q-block" style="display: none;">
                            <span class="q-title">Does the accompanying person have a membership?</span>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="has_membership" id="hasMembershipYes" value="1" onchange="toggleMembershipFields()">
                                <label class="form-check-label" for="hasMembershipYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="has_membership" id="hasMembershipNo" value="0" onchange="toggleMembershipFields()">
                                <label class="form-check-label" for="hasMembershipNo">No</label>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div id="requiresMembershipSection" class="q-block" style="display: none;">
                            <span class="q-title">Does the accompanying person require a membership?</span>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="requires_membership" id="requiresYes" value="1" onchange="toggleRequiresFields()">
                                <label class="form-check-label" for="requiresYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="requires_membership" id="requiresNo" value="0" onchange="toggleRequiresFields()">
                                <label class="form-check-label" for="requiresNo">No</label>
                            </div>
                        </div>

                        <!-- Membership lookup -->
                        <div id="membershipLookupSection" class="q-block" style="display: none;">
                            <span class="q-title">Enter one of the details below</span>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small">Member ID</label>
                                    <input type="text" name="member_id" id="memberIdInput" class="form-control" placeholder="PCAAS1300">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small">or Email</label>
                                    <input type="email" name="lookup_email" class="form-control" placeholder="email@example.com">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small">Contact number *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">🇮🇳 +91</span>
                                        <input type="tel" name="lookup_contact" class="form-control" placeholder="9876543210">
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="mt-3 text-end">
                                <button type="button" class="btn-pgi" onclick="checkMemberDetails()">
                                    <i class="feather-search"></i> Check member
                                </button>
                            </div> --}}
                            <div id="memberLookupResult" class="mt-2"></div>
                        </div>

                        <!-- Contact -->
                        <div id="requiresContactSection" class="q-block" style="display: none;">
                            <span class="q-title">Enter their contact details</span>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Contact number *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">🇮🇳 +91</span>
                                        <input type="tel" name="contact_number" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4 -->
                        <div class="q-block mb-0">
                            <span class="q-title">Accompanying person details</span>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Designation *</label>
                                    <div class="rbt-modern-select bg-transparent height-45">
                                        <select class="w-100" name="title" required>
                                            <option value="">Designation *</option>
                                            <option value="Dr.">Dr.</option>
                                            <option value="Prof.">Prof.</option>
                                            <option value="Mr.">Mr.</option>
                                            <option value="Mrs.">Mrs.</option>
                                            <option value="Ms.">Ms.</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Full name *</label>
                                    <input type="text" name="full_name" id="fullNameInput" class="form-control" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Age *</label>
                                    <input type="number" name="age" class="form-control" min="1" max="150" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Gender *</label>
                                    <div class="rbt-modern-select bg-transparent height-45">
                                        <select class="w-100" name="gender" required>
                                            <option value="">Gender</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden fields -->
                        <input type="hidden" name="is_alumni" id="isAlumniHidden" value="0">
                        <input type="hidden" name="wants_membership" id="wantsMembershipHidden" value="0">
                        <input type="hidden" name="alumni_membership_id" id="alumniMembershipIdHidden" value="">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-pgi"><i class="feather-check"></i> Add person</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // SweetAlert confirmation for removing accompanying person
    document.addEventListener('submit', function (e) {
        const form = e.target.closest('.js-remove-form');
        if (!form) return;
        e.preventDefault();

        Swal.fire({
            title: 'Remove this person?',
            text: (form.dataset.name || 'This person') + ' will be removed and the charge will be updated.',
            icon: 'warning',
            showCancelButton: true,
            reverseButtons: true,
            focusCancel: true,
            confirmButtonText: 'Yes, remove',
            cancelButtonText: 'Keep',
            confirmButtonColor: '#b3261e',
            cancelButtonColor: '#64748b'
        }).then(function (result) {
            if (result.isConfirmed) form.submit();
        });
    });
    // ✅ Summit modal - selected option highlight (JS fallback)
document.querySelectorAll('input[name="wants_summit"]').forEach(radio => {
    radio.addEventListener('change', function () {
        document.querySelectorAll('.summit-option').forEach(opt => opt.classList.remove('selected'));
        this.closest('.summit-option').classList.add('selected');
    });
});

// Initial state - agar pehle se koi checked hai
document.querySelectorAll('input[name="wants_summit"]:checked').forEach(radio => {
    radio.closest('.summit-option').classList.add('selected');
});
</script>
@endpush