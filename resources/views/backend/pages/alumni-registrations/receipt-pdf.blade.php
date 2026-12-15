
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt - PCAAS{{ $payment->id }}</title>

    <style>
        @page {
            margin: 14mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            line-height: 1.4;
            color: #111;
            margin: 0;
            padding: 10px;
        }

        .receipt {
            width: 100%;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
        }

        table {
            border-collapse: collapse;
        }

        /* Header */
        .receipt-header {
            width: 100%;
            margin-bottom: 20px;
        }

        .receipt-header td {
            vertical-align: middle;
        }

        .receipt-header img {
            width: 85px;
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

        .event-name {
            font-size: 14px;
            font-weight: bold;
            line-height: 1.5;
            margin: 0;
        }

        .cme-text {
            font-size: 13px;
            font-weight: bold;
            margin: 6px 0 0;
        }

        /* Receipt Information */
        .receipt-info {
            width: 100%;
            margin-bottom: 0;
        }

        .receipt-info td {
            border: 1px solid #ccc;
            padding: 10px;
            vertical-align: top;
            font-size: 12px;
            line-height: 1.6;
        }

        .receipt-info strong {
            font-weight: bold;
        }

        /* Payment Items */
        .receipt-items {
            width: 100%;
            margin: 0;
        }

        .receipt-items th,
        .receipt-items td {
            border: 1px solid #ccc;
            padding: 10px 8px;
            font-size: 13px;
            vertical-align: top;
        }

        .receipt-items th {
            font-weight: 500;
            text-align: left;
            background: #fafafa;
        }

        .text-right {
            text-align: right !important;
        }

        .total-row td {
            font-weight: bold;
            font-size: 14px;
        }

        /* Amount & Signature */
        .amount-signature-table {
            width: 100%;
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
            border: 1px solid #ccc;
            padding: 12px;
            box-sizing: border-box;
        }

        .amount-words {
            font-size: 13px;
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
            vertical-align: bottom;
            text-align: right;
        }

        .signature-box img {
            width: 85px;
            height: auto;
            display: block;
            margin: 0 0 8px auto;
        }

        .signature-label {
            border-top: 1px solid #ccc;
            padding-top: 8px;
            display: inline-block;
            width: 180px;
            text-align: center;
            font-size: 13px;
        }

    </style>
</head>

<body>

    <div class="receipt">

        <!-- Receipt Header -->
        <table class="receipt-header">
            <tr>

                <td style="width:15%; text-align:left;">
                    <img src="{{ public_path('images/top1.png') }}"
                         alt="PGI Alumni">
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
                    <img src="{{ public_path('images/top2.png') }}"
                         alt="PGI Conclave">
                </td>

            </tr>
        </table>


        <!-- Association & Receipt Information -->
        <table class="receipt-info">

            <tr>

                <td colspan="2" style="width:55%;">

                    <strong>
                        PGI CHANDIGARH ALUMNI ASSOCIATION (PCAAS)
                    </strong>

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
                    {{ ucfirst($payment->mode ?? 'Online') }}

                    <br><br>

                    <strong>CCAvenue Ref. #</strong>
                    <br>
                    {{ $payment->utr_number ?? 'N/A' }}

                </td>

                <td style="width:20%;">

                    <strong>Date of Transaction</strong>
                    <br>
                    {{ $payment->created_at->setTimezone('Asia/Kolkata')->format('d M Y') }}

                    <br><br>

                    <strong>Payment Via</strong>
                    <br>
                    {{ $payment->payment_via ?? $payment->payment_method ?? 'Unified Payments' }}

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

                    <th style="width:8%;">
                        S.No.
                    </th>

                    <th style="width:38%;">
                        Particulars
                    </th>

                    <th style="width:14%;">
                        HSN/SAC
                    </th>

                    <th style="width:10%;">
                        Quantity
                    </th>

                    <th style="width:15%;" class="text-right">
                        Rate
                    </th>

                    <th style="width:15%;" class="text-right">
                        Amount
                    </th>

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


        <!-- Amount in Words & Signature -->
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

                                    <img src="{{ public_path('images/sign.png') }}"
                                         alt="Authorised Signature">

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

    </div>

</body>
</html>
