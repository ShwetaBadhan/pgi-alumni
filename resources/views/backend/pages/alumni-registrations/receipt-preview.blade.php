
@extends('backend.layouts.master')

@section('content')

<style>
    .receipt-preview {
        padding: 30px;
        background: #f5f5f5;
    }

    .receipt {
        max-width: 850px;
        margin: auto;
        background: #fff;
        padding: 30px;
        border: 1px solid #ddd;
        color: #111;
        font-family: Arial, sans-serif;
    }

    .receipt-header {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .receipt-header td {
        vertical-align: middle;
    }

    .receipt-header img {
        max-width: 85px;
        height: auto;
    }

    .receipt-title {
        text-align: center;
    }

    .receipt-title h2 {
        font-size: 27px;
        font-weight: 500;
        margin: 0 0 8px;
        line-height: 1.2;
    }

    .receipt-title .event-name {
        font-size: 14px;
        font-weight: bold;
        line-height: 1.5;
        margin: 0;
    }

    .receipt-title .cme-text {
        font-size: 13px;
        font-weight: bold;
        margin: 6px 0 0;
    }

    .receipt-info,
    .receipt-items {
        width: 100%;
        border-collapse: collapse;
    }

    .receipt-info {
        margin-bottom: 0;
    }

    .receipt-info td {
        border: 1px solid #ccc;
        padding: 10px;
        vertical-align: top;
        font-size: 14px;
        line-height: 1.6;
    }

    .receipt-info strong {
        font-weight: 700;
    }

    .receipt-items {
        margin-top: 0;
        margin-bottom: 0;
    }

    .receipt-items th,
    .receipt-items td {
        border: 1px solid #ccc;
        padding: 10px 8px;
        font-size: 14px;
        vertical-align: top;
    }

    .receipt-items th {
        font-weight: 500;
        text-align: left;
        background: #fafafa;
    }

    .receipt-items .text-right {
        text-align: right;
    }

    .receipt-items .total-row td {
        font-weight: bold;
        font-size: 15px;
    }

    .amount-words {
        border: 1px solid #ccc;
        border-top: 0;
        padding: 12px;
        min-height: 130px;
        font-size: 14px;
    }

    .amount-words strong {
        display: block;
        margin-bottom: 8px;
    }

    .signature-box {
        border: 1px solid #ccc;
        border-top: 0;
        padding: 12px;
        min-height: 130px;
        text-align: right;
    }

    .signature-box img {
        width: 85px;
        height: auto;
        display: block;
        margin: 0 0 8px auto;
    }

    .signature-box .signature-label {
        border-top: 1px solid #ccc;
        padding-top: 8px;
        display: inline-block;
        min-width: 180px;
        text-align: center;
        font-size: 14px;
    }

    @media print {
        .receipt-preview {
            padding: 0;
            background: #fff;
        }

        .receipt {
            border: none;
            box-shadow: none;
            max-width: 100%;
            padding: 15px;
        }
    }

    @media(max-width: 767px) {
        .receipt-preview {
            padding: 10px;
        }

        .receipt {
            padding: 15px;
            overflow-x: auto;
        }

        .receipt-title h2 {
            font-size: 19px;
        }

        .receipt-title .event-name {
            font-size: 11px;
        }

        .receipt-header img {
            max-width: 55px;
        }
    }
    .amount-signature-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.amount-signature-table td {
    width: 50%;
    padding: 0;
    vertical-align: top;
}

.amount-words,
.signature-box {
    height: 180px;
    min-height: 180px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    padding: 12px;
}

.signature-box {
    text-align: right;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    align-items: flex-end;
}

.signature-box img {
    width: 85px;
    height: auto;
    margin-bottom: 8px;
}

.signature-box .signature-label {
    border-top: 1px solid #ccc;
    padding-top: 8px;
    width: 180px;
    text-align: center;
    font-size: 14px;
}
</style>

<div class="dashboard-main-body">

    <!-- Page Header -->
    <div class="breadcrumb d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Receipt Preview</h6>
            <p class="text-neutral-600 mt-4 mb-0">
                Payment Receipt for {{ $alumni->profile->firstname ?? 'Alumni' }}
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('alumni-registrations.show', $alumni->id) }}"
                class="btn btn-light">
                <i class="ri-arrow-left-line"></i> Back
            </a>

            <a href="{{ route('alumni-payments.receipt.download', $payment->id) }}"
                class="btn btn-primary">
                <i class="ri-download-line"></i> Download PDF
            </a>
        </div>
    </div>

    <!-- Receipt -->
    <div class="card">
        <div class="card-body p-0">

            <div class="receipt-preview">

                <div class="receipt">

                    <!-- Receipt Header -->
                    <table class="receipt-header">
                        <tr>
                            <td style="width:15%; text-align:left;">
                                <img src="{{ url('images/top1.png') }}" alt="PGI Alumni">
                            </td>

                            <td style="width:70%;" class="receipt-title">

                                <h2>PROVISIONAL RECEIPT</h2>

                                <p class="event-name">
                                    2nd PGI Global Alumni Medical Conclave
                                    <br>
                                    Reunion & Scientific Assembly
                                </p>

                                <p class="cme-text">
                                    12 CME Credit Hours Accredited by PMC
                                </p>

                            </td>

                            <td style="width:15%; text-align:right;">
                                <img src="{{ url('images/top2.png') }}" alt="PGI Conclave">
                            </td>
                        </tr>
                    </table>

                    <!-- Association & Receipt Information -->
                    <table class="receipt-info">

                        <tr>
    <td colspan="2" style="width:55%;">
        <strong>PGI CHANDIGARH ALUMNI ASSOCIATION (PCAAS)</strong>
        <br>
        Madhya Marg, Sector 12,
        <br>
        Chandigarh, 160012
        <br><br>
        <strong>PAN:</strong> AAHAP4593R
    </td>

    <td style="width:25%;">
        <strong>Receipt Number</strong>
        <br>
        PCAAS{{ $payment->id }}

        <br><br>

        <strong>Mode of Payment</strong>
        <br>
        {{ $payment->payment_mode ?? 'Online' }}

        <br><br>

        <strong>Reference No.</strong>
        <br>
        {{ $payment->ccavenue_tracking_id
            ?? $payment->razorpay_payment_id
            ?? $payment->utr_number
            ?? 'N/A' }}
    </td>

    <td style="width:20%;">
        <strong>Date of Transaction</strong>
        <br>
        {{ $payment->created_at->setTimezone('Asia/Kolkata')->format('d M Y') }}

        <br><br>

    </td>
</tr>

                        <tr>
                            <td colspan="2">
                                <strong>
                                    {{ $alumni->profile->title ?? '' }}
                                    {{ $alumni->profile->firstname ?? '' }}
                                    {{ $alumni->profile->lastname ?? '' }}
                                </strong>

                                <br>

                                <strong>Email:</strong>
                                {{ $alumni->email }}

                                <br>

                                <strong>Contact No:</strong>
                                {{ $alumni->profile->contact_number ?? 'N/A' }}
                            </td>

                            <td>
                                <strong>Order #</strong>
                                <br>
                                {{ $payment->id }}
                            </td>

                            <td>
                                <strong>Delegate ID</strong>
                                <br>
                                {{ $membershipId }}
                            </td>
                        </tr>

                    </table>

                    <!-- Payment Details -->
                    <table class="receipt-items">

                        <thead>
                            <tr>
                                <th style="width:8%;">S.No.</th>
                                <th style="width:38%;">Particulars</th>
                                <th style="width:14%;">HSN/SAC</th>
                                <th style="width:10%;">Quantity</th>
                                <th style="width:15%;">Rate</th>
                                <th style="width:15%;">Amount</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>1.</td>

                                <td>
                                    <strong>
                                        @if ($payment->type == 'donation')
                                            Donation Contribution
                                        @elseif ($payment->type == 'accompanying')
                                            Accompanying Person Charge
                                        @else
                                            Membership Fees
                                        @endif
                                    </strong>
                                </td>

                                <td>998596</td>

                                <td>1</td>

                                <td class="text-right">
                                    INR {{ number_format($payment->amount, 2) }}
                                </td>

                                <td class="text-right">
                                    INR {{ number_format($payment->amount, 2) }}
                                </td>
                            </tr>

                            <tr class="total-row">
                                <td colspan="5" class="text-right">
                                    Total:
                                </td>

                                <td class="text-right">
                                    INR {{ number_format($payment->amount, 2) }}
                                </td>
                            </tr>

                        </tbody>

                    </table>

                  <table class="amount-signature-table">
    <tr>
        <td>
            <div class="amount-words">
                <strong>Amount Chargeable (in words)</strong>

                {{ $amountWords
                    ? $amountWords
                    : number_format($payment->amount, 2)
                }} INR only
            </div>
        </td>

        <td>
            <div class="signature-box">
                <img src="{{ url('images/sign.png') }}"
                    alt="Authorised Signature">

                <div class="signature-label">
                    Authorised Signatory
                </div>
            </div>
        </td>
    </tr>
</table>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection
