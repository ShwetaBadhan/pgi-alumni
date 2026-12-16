<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Payment Receipt - PCAAS{{ $payment->id }}</title>

    <style>
        @page {
            size: A4;
            margin: 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            line-height: 1.45;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .receipt {
            width: 100%;
            margin: 0 auto;
            background: #fff;
        }

        /* Header */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .header-table td {
            vertical-align: middle;
        }

        .header-table img {
            width: 85px;
            height: auto;
        }

        .header-title {
            text-align: center;
        }

        .header-title h1 {
            font-size: 27px;
            font-weight: 500;
            margin: 0 0 6px;
            letter-spacing: 1px;
        }

        .event-name {
            font-size: 14px;
            font-weight: bold;
            line-height: 1.5;
            margin: 0;
        }

        .cme-text {
            font-size: 12px;
            font-weight: bold;
            margin: 5px 0 0;
        }

        /* Information */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .info-table td {
            border: 1px solid #ccc;
            padding: 9px;
            vertical-align: top;
            font-size: 13px;
            line-height: 1.5;
        }

        .info-table strong {
            font-weight: bold;
        }

        .info-label {
            display: block;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .info-block {
            margin-bottom: 12px;
        }

        .info-block:last-child {
            margin-bottom: 0;
        }

        /* Payment Details */
        .items {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .items th,
        .items td {
            border: 1px solid #ccc;
            padding: 9px 8px;
            font-size: 13px;
            vertical-align: top;
        }

        .items th {
            background: #fafafa;
            font-weight: 500;
            text-align: left;
        }

        .num {
            text-align: right !important;
            white-space: nowrap;
        }

        .total td {
            font-weight: bold;
            font-size: 14px;
        }

        /* Amount and Signature */
        .bottom-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .bottom-table td {
            width: 50%;
            padding: 0;
            vertical-align: top;
        }

        .amount-box,
        .signature-box {
            height: 155px;
            border: 1px solid #ccc;
            padding: 12px;
        }

        .amount-box strong {
            display: block;
            margin-bottom: 8px;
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

        .signature-inner img {
            width: 85px;
            height: auto;
            display: block;
            margin-left: auto;
            margin-bottom: 8px;
        }

        .signature-label {
            display: inline-block;
            width: 180px;
            border-top: 1px solid #ccc;
            padding-top: 7px;
            text-align: center;
        }

        .note {
            text-align: center;
            font-size: 11px;
            color: #555;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    @php

        // Conference details
        $conferenceName = '2nd PGI Global Alumni Medical Conclave, Reunion & Scientific Assembly';

        // Payment information
        $paymentMode = $payment->mode ?? 'Online';

        $paymentVia = $payment->payment_via
            ?? $payment->payment_method
            ?? 'Unified Payments';

        $referenceNumber = $payment->utr_number
            ?? 'N/A';

        $orderNumber = $payment->order_id
            ?? $payment->id;

        // User category (pass from controller if available)
        $category = $userCategory ?? 'N/A';

        // Optional separate fee amounts
        $membershipAmount = $membershipFee ?? null;
        $conferenceAmount = $conferenceFee ?? null;

        // Generate amount in words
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

    @endphp

    <div class="receipt">

        <!-- HEADER WITH LOGOS -->
        <table class="header-table">
            <tr>

                <td style="width:15%; text-align:left;">
                    <img src="{{ public_path('images/top1.png') }}" alt="PGI Alumni">
                </td>

                <td style="width:70%;" class="header-title">

                    <h1>PAYMENT RECEIPT</h1>

                    <p class="event-name">
                        {{ $conferenceName }}
                    </p>

                    <p class="cme-text">
                        12 CME Credit Hours Accredited by PMC
                    </p>

                </td>

                <td style="width:15%; text-align:right;">
                    <img src="{{ public_path('images/top2.png') }}" alt="PGI Conclave">
                </td>

            </tr>
        </table>


        <!-- ASSOCIATION AND PAYMENT INFORMATION -->
        <table class="info-table">

            <tr>

                <!-- Association -->
                <td colspan="2" style="width:50%;">

                    <strong>PGI CHANDIGARH ALUMNI ASSOCIATION (PCAAS)</strong>
                    <br>
                    Madhya Marg, Sector 12,
                    <br>
                    Chandigarh, 160012

                    <br><br>

                    <strong>PAN:</strong> AAHAP4593R

                </td>

                <!-- Receipt and Payment Details -->
                <td colspan="2" style="width:50%;">

                    <table style="width:100%; border-collapse:collapse;">

                        <tr>
                            <td style="width:50%; border:0; padding:0 5px 12px 0;">
                                <strong>Receipt Number</strong>
                                <br>
                                PCAAS{{ $payment->id }}
                            </td>

                            <td style="width:50%; border:0; padding:0 0 12px 5px;">
                                <strong>Date of Transaction</strong>
                                <br>
                                {{ $payment->created_at->setTimezone('Asia/Kolkata')->format('d M Y') }}
                            </td>
                        </tr>

                        <tr>
                            <td style="border:0; padding:0 5px 12px 0;">
                                <strong>Mode of Payment</strong>
                                <br>
                                {{ ucfirst($paymentMode) }}
                            </td>

                            <td style="border:0; padding:0 0 12px 5px;">
                                <strong>Payment via</strong>
                                <br>
                                {{ $paymentVia }}
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" style="border:0; padding:0;">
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
                <td colspan="2" style="width:50%;">

                    {{ $alumni->profile->title ?? '' }}
                    {{ $alumni->profile->firstname ?? '' }}
                    {{ $alumni->profile->lastname ?? '' }}

                    <br>

                    <strong>Email:</strong>
                    {{ $alumni->email }}

                    <br>

                    <strong>Contact No:</strong>
                    {{ $alumni->profile->contact_number ?? 'N/A' }}

                </td>

                <!-- Conference and Delegate Information -->
                <td style="width:25%;">

                    <strong>Conference Name</strong>
                    <br>
                    2nd PGI Global Alumni Medical Conclave
                    <br>
                    Reunion & Scientific Assembly

                    <br><br>

                    <strong>Order #</strong>
                    <br>
                    {{ $orderNumber }}

                </td>

                <td style="width:25%;">

                    <strong>Delegate ID</strong>
                    <br>
                    {{ $membershipId }}

                    <br><br>

                    <strong>User Category</strong>
                    <br>
                    {{ $category }}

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

                @if($membershipAmount !== null && $conferenceAmount !== null)

                    <tr>
                        <td>1.</td>
                        <td><strong>Membership Fees</strong></td>
                        <td>998596</td>
                        <td>1</td>
                        <td class="num">INR {{ number_format($membershipAmount, 2) }}</td>
                        <td class="num">INR {{ number_format($membershipAmount, 2) }}</td>
                    </tr>

                    <tr>
                        <td>2.</td>
                        <td><strong>{{ $conferenceName }}</strong></td>
                        <td></td>
                        <td>1</td>
                        <td class="num">INR {{ number_format($conferenceAmount, 2) }}</td>
                        <td class="num">INR {{ number_format($conferenceAmount, 2) }}</td>
                    </tr>

                @else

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

                        <td class="num">
                            INR {{ number_format($payment->amount, 2) }}
                        </td>

                        <td class="num">
                            INR {{ number_format($payment->amount, 2) }}
                        </td>
                    </tr>

                @endif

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
        <table class="bottom-table">

            <tr>

                <td>

                    <div class="amount-box">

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

                                    <img src="{{ public_path('images/sign.png') }}" alt="Authorised Signature">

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


        <!-- FOOTER -->
        <div class="note">
            This is a provisional receipt for the 2nd PGI Global Alumni
            Medical Conclave, Reunion & Scientific Assembly.
            <br>
            <strong>12 CME Credit Hours Accredited by PMC.</strong>
        </div>

    </div>

</body>

</html>