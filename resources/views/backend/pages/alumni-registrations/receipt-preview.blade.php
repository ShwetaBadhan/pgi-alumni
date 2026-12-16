<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Payment Receipt - PCAAS{{ $payment->id }}</title>

    <style>
        @page {
            size: A4;
            margin: 14mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 20px;
        }

        .receipt {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #000;
            padding: 25px;
        }

        /* Header */
        .header {
            width: 100%;
            text-align: center;
            padding-bottom: 15px;
            margin-bottom: 15px;
            border-bottom: 2px solid #000;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: middle;
        }

        .header-table img {
            width: 75px;
            height: auto;
        }

        .header h1 {
            margin: 0 0 5px;
            font-size: 24px;
            letter-spacing: 1px;
            font-weight: 500;
        }

        .header .event-name {
            font-size: 13px;
            font-weight: bold;
            margin: 0;
            line-height: 1.4;
        }

        .header .cme-text {
            font-size: 12px;
            font-weight: bold;
            margin: 5px 0 0;
        }

        /* Details */
        .details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .details td {
            width: 50%;
            vertical-align: top;
            padding: 10px;
            border: 1px solid #ccc;
            font-size: 13px;
        }

        .details .block {
            margin-bottom: 14px;
        }

        .details .block:last-child {
            margin-bottom: 0;
        }

        .details strong {
            font-weight: 700;
        }

        .details table {
            width: 100%;
            border-collapse: collapse;
        }

        .details table td {
            border: none;
            padding: 2px 3px 8px;
            vertical-align: top;
            width: 50%;
        }

        .tag {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #555;
            margin-bottom: 2px;
        }

        /* Items */
        .items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .items th,
        .items td {
            border: 1px solid #ccc;
            padding: 9px 8px;
            text-align: left;
            font-size: 13px;
        }

        .items th {
            background: #f5f5f5;
            font-size: 12px;
            font-weight: 500;
        }

        .items .num {
            text-align: right;
            white-space: nowrap;
        }

        .items .total td {
            font-weight: 700;
            font-size: 14px;
        }

        /* Amount and Signature */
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
            height: 155px;
            border: 1px solid #ccc;
            padding: 12px;
        }

        .amount-words strong {
            display: block;
            margin-bottom: 8px;
        }

        .signature-box {
            text-align: right;
        }

        .signature-inner {
            width: 100%;
            height: 100%;
            border-collapse: collapse;
        }

        .signature-inner td {
            text-align: right;
            vertical-align: bottom;
        }

        .signature-box img {
            width: 80px;
            height: auto;
            display: block;
            margin: 0 0 8px auto;
        }

        .signature-label {
            display: inline-block;
            width: 180px;
            border-top: 1px solid #ccc;
            padding-top: 6px;
            text-align: center;
            font-size: 13px;
        }

        .note {
            margin-top: 22px;
            font-size: 11px;
            color: #555;
            text-align: center;
            border-top: 1px dashed #ccc;
            padding-top: 10px;
        }

        @media print {
            body {
                padding: 0;
            }

            .toolbar {
                display: none;
            }

            .receipt {
                border: 1px solid #000;
            }
        }
        .toolbar {
    text-align: center;
    margin-bottom: 20px;
}

.download-btn {
    display: inline-block;
    background: #17365d;
    color: #fff;
    padding: 10px 22px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
    border: none;
    cursor: pointer;
}

@media print {
    .toolbar {
        display: none !important;
    }
}
    </style>
</head>

<body>

    @php
        $amountWords = null;

        if (class_exists('NumberFormatter')) {
            $fmt = new NumberFormatter('en_IN', NumberFormatter::SPELLOUT);

            $rupees = (int) floor($payment->amount);
            $paise = (int) round(($payment->amount - $rupees) * 100);

            $amountWords = ucfirst($fmt->format($rupees)) . ' rupees';

            if ($paise > 0) {
                $amountWords .= ' and ' . $fmt->format($paise) . ' paise';
            }
        }

        $conferenceName = '2nd PGI Global Alumni Medical Conclave, Reunion & Scientific Assembly';

        $paymentMode = $payment->mode ?? 'Online';

        $paymentVia = $payment->payment_via
            ?? $payment->payment_method
            ?? 'Unified Payments';

        $referenceNumber = $payment->utr_number ?? 'N/A';

        $category = $userCategory ?? 'N/A';

    @endphp
<div class="toolbar">
    <button class="download-btn" onclick="window.print()">
        Download Receipt
    </button>
</div>
    <div class="receipt">

        <!-- HEADER WITH LOGOS -->
        <div class="header">

            <table class="header-table">
                <tr>

                    <td style="width:15%; text-align:left;">
                        <img src="{{ url('images/top1.png') }}" alt="PGI Alumni">
                    </td>

                    <td style="width:70%;">

                        <h1>PAYMENT RECEIPT</h1>

                        <p class="event-name">
                            {{ $conferenceName }}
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

        </div>


        <!-- ASSOCIATION AND RECEIPT DETAILS -->
        <table class="details">

            <tr>

                <!-- Association Details -->
                <td>

                    <div class="block">

                        <strong>PGI CHANDIGARH ALUMNI ASSOCIATION (PCAAS)</strong>
                        <br>

                        Madhya Marg, Sector 12,
                        <br>

                        Chandigarh, 160012

                        <br><br>

                        <strong>PAN:</strong> AAHAP4593R

                    </div>

                </td>


                <!-- Payment Information -->
                <td>

                    <table>

                        <tr>

                            <td>
                                <strong>Receipt Number</strong>
                                <br>
                                PCAAS{{ $payment->id }}
                            </td>

                            <td>
                                <strong>Date of Transaction</strong>
                                <br>
                                {{ $payment->created_at->setTimezone('Asia/Kolkata')->format('d M Y') }}
                            </td>

                        </tr>

                        <tr>

                            <td>
                                <strong>Mode of Payment</strong>
                                <br>
                                {{ ucfirst($paymentMode) }}
                            </td>

                            <td>
                                <strong>Payment via</strong>
                                <br>
                                {{ $paymentVia }}
                            </td>

                        </tr>

                        <tr>

                            <td colspan="2">
                                <strong>CCAvenue Ref. #</strong>
                                <br>
                                {{ $referenceNumber }}
                            </td>

                        </tr>

                    </table>

                </td>

            </tr>


            <tr>

                <!-- Alumni Information -->
                <td>

                    <div class="block">

                        {{ $alumni->profile->title ?? '' }}
                        {{ $alumni->profile->firstname ?? '' }}
                        {{ $alumni->profile->lastname ?? '' }}

                        <br>

                        <strong>Email:</strong>
                        {{ $alumni->email }}

                        <br>

                        <strong>Contact No:</strong>
                        {{ $alumni->profile->contact_number ?? 'N/A' }}

                    </div>

                </td>


                <!-- Conference and Delegate Information -->
                <td>

                    <table>

                        <tr>

                            <td>
                                <strong>Conference Name</strong>
                                <br>
                                2nd PGI Global Alumni Medical Conclave
                                <br>
                                Reunion & Scientific Assembly
                            </td>

                            <td>
                                <strong>Delegate ID</strong>
                                <br>
                                {{ $membershipId }}

                                <br><br>
                                <strong>User Category</strong>
                                <br>

                                @if($payment->alumniRegistration?->registrationType?->name == 'Memberships')
                                    Memberships + Global PGI Alumni Summit
                                @else
                                    {{ $payment->alumniRegistration?->registrationType?->name ?? 'N/A' }}
                                @endif
                            </td>

                        </tr>

                        <tr>

                            <td>
                                <strong>Order #</strong>
                                <br>
                                {{ $payment->id }}
                            </td>

                            <td></td>

                        </tr>

                    </table>

                </td>

            </tr>

        </table>


        <!-- PAYMENT ITEMS -->
        <table class="items">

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
                            @elseif($payment->type == 'accompanying')
                                Accompanying Person Charge
                            @else
                                Membership Fees
                            @endif
                        </strong>
                    </td>

                    <td>998596</td>

                    <td class="num">1</td>

                    <td class="num">
                        INR {{ number_format($payment->amount, 2) }}
                    </td>

                    <td class="num">
                        INR {{ number_format($payment->amount, 2) }}
                    </td>

                </tr>

                <tr class="total">

                    <td colspan="5" class="num">
                        Total:
                    </td>

                    <td class="num">
                        INR {{ number_format($payment->amount, 2) }}
                    </td>

                </tr>

            </tbody>

        </table>


        <!-- AMOUNT IN WORDS AND SIGNATURE -->
        <table class="amount-signature-table">

            <tr>

                <td>

                    <div class="amount-words">

                        <strong>
                            Amount Chargeable (in words)
                        </strong>

                        {{ $amountWords
    ? $amountWords . ' only'
    : number_format($payment->amount, 2) . ' INR only'
                        }}

                    </div>

                </td>

                <td>

                    <div class="signature-box">

                        <table class="signature-inner">

                            <tr>
                                <td>

                                    <img src="{{ url('images/sign.png') }}" alt="Authorised Signature">

                                    <div class="signature-label">
                                        Authorised Signatory
                                    </div>

                                </td>
                            </tr>

                        </table>

                    </div>

                </td>

            </tr>

        </table>


        <!-- FOOTER NOTE -->
        <div class="note">

            This is a provisional receipt for the 2nd PGI Global Alumni
            Medical Conclave, Reunion & Scientific Assembly.

            <br>

            <strong>12 CME Credit Hours Accredited by PMC.</strong>

        </div>

    </div>

</body>

</html>