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
            font-size: 14px;
            line-height: 1.5;
            color: #000;
            margin: 0;
            padding: 32px 16px;
        }

        .receipt {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #000;
            padding: 32px;
        }

        /* Header Table for Logos */
        .header-table {
            width: 100%;
            padding-bottom: 18px;
            margin-bottom: 22px;
            border-bottom: 2px solid #000;
        }

        .header-table td {
            vertical-align: middle;
        }

        .header-table .logo-left {
            width: 20%;
            text-align: left;
        }

        .header-table .logo-left img {
            width: 70px;
            height: auto;
        }

        .header-table .center-text {
            width: 60%;
            text-align: center;
        }

        .header-table .center-text h1 {
            margin: 0 0 4px;
            font-size: 24px;
            letter-spacing: 2px;
        }

        .header-table .center-text p {
            margin: 0;
            font-size: 14px;
        }

        .header-table .logo-right {
            width: 20%;
            text-align: right;
        }

        .header-table .logo-right img {
            width: 70px;
            height: auto;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }

        .details td {
            width: 50%;
            vertical-align: top;
            padding: 0 0 16px;
        }

        .details td:last-child {
            padding-left: 24px;
        }

        .tag {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #555;
            margin-bottom: 2px;
        }

        .details .block {
            margin-bottom: 12px;
        }

        .details .block:last-child {
            margin-bottom: 0;
        }

        .details strong {
            font-weight: 700;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .items th,
        .items td {
            border: 1px solid #000;
            padding: 9px 10px;
            text-align: left;
        }

        .items th {
            background: #eee;
            font-size: 13px;
        }

        .items .num {
            text-align: right;
            white-space: nowrap;
        }

        .items .total td {
            font-weight: 700;
            font-size: 15px;
        }

        .words {
            margin-bottom: 8px;
        }

        .words .tag {
            margin-bottom: 4px;
        }

        .footer {
            margin-top: 56px;
            text-align: right;
        }

        .signature {
            display: inline-block;
            min-width: 200px;
            border-top: 1px solid #000;
            padding-top: 6px;
            text-align: center;
        }

        .note {
            margin-top: 28px;
            font-size: 12px;
            color: #555;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="receipt">
        
        <!-- Header with Logos -->
        <table class="header-table">
            <tr>
                <td class="logo-left">
                    <img src="{{ public_path('images/top1.png') }}" alt="PGI Alumni">
                </td>
                <td class="center-text">
                    <h1>PROVISIONAL RECEIPT</h1>
                    <p style="font-weight: bold;">PGI CHANDIGARH ALUMNI ASSOCIATION (PCAAS)</p>
                    <p style="margin: 5px 0 0; font-size: 13px; color: #666;">Global PGI Alumni Summit 2026</p>
                </td>
                <td class="logo-right">
                    <img src="{{ public_path('images/top2.png') }}" alt="Summit Logo">
                </td>
            </tr>
        </table>

        <table class="details">
            <tr>
                <td>
                    <div class="block">
                        <span class="tag">Issued by</span>
                        <strong>PGI CHANDIGARH ALUMNI ASSOCIATION (PCAAS)</strong><br>
                        Madhya Marg, Sector 12,<br>
                        Chandigarh, 160012<br>
                        PAN: AAHAP4593R
                    </div>
                    <div class="block">
                        <span class="tag">Received from</span>
                        <strong>{{ $alumni->profile->title ?? '' }} {{ $alumni->profile->firstname }}
                            {{ $alumni->profile->lastname }}</strong><br>
                        Email: {{ $alumni->email }}<br>
                        Contact No: {{ $alumni->profile->contact_number ?? 'N/A' }}
                    </div>
                </td>
                <td>
                    <div class="block">
                        <span class="tag">Receipt number</span>
                        <strong>PCAAS{{ $payment->id }}</strong>
                    </div>
                    <div class="block">
                        <span class="tag">Date of transaction</span>
                        {{ $payment->created_at->setTimezone('Asia/Kolkata')->format('d M Y') }}
                    </div>
                    <div class="block">
                        <span class="tag">Order #</span>
                        {{ $payment->id }}
                    </div>
                    <div class="block">
                        <span class="tag">Delegate ID</span>
                        {{ $membershipId }}
                    </div>
                </td>
            </tr>
        </table>

        @php
            // GST Calculation (18% total: 9% CGST + 9% SGST)
            $gstRate = 0.18;
            $totalAmount = $payment->amount;
            $taxableAmount = $totalAmount / (1 + $gstRate);
            $gstAmount = $totalAmount - $taxableAmount;
            $cgstAmount = $gstAmount / 2;
            $sgstAmount = $gstAmount / 2;
        @endphp

        <table class="items">
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Particulars</th>
                    <th>HSN/SAC</th>
                    <th class="num">Qty</th>
                    <th class="num">Rate</th>
                    <th class="num">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1.</td>
                    <td>
                        @if ($payment->type == 'donation')
                            Donation Contribution
                        @elseif($payment->type == 'accompanying')
                            Accompanying Person Charge
                        @else
                            Membership Fees - Global PGI Alumni Summit 2026
                        @endif
                    </td>
                    <td>998596</td>
                    <td class="num">1</td>
                    <td class="num">INR {{ number_format($taxableAmount, 2) }}</td>
                    <td class="num">INR {{ number_format($taxableAmount, 2) }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>CGST @ 9%</td>
                    <td></td>
                    <td class="num"></td>
                    <td class="num"></td>
                    <td class="num">INR {{ number_format($cgstAmount, 2) }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>SGST @ 9%</td>
                    <td></td>
                    <td class="num"></td>
                    <td class="num"></td>
                    <td class="num">INR {{ number_format($sgstAmount, 2) }}</td>
                </tr>
                <tr class="total">
                    <td colspan="5" class="num">Total (Inclusive of GST)</td>
                    <td class="num">INR {{ number_format($totalAmount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="words">
            <span class="tag">Amount chargeable (in words)</span>
            <strong>{{ $amountWords ? $amountWords . ' only' : ucfirst($payment->amount) . ' INR only' }}</strong>
        </div>

        <div class="footer">
            <div class="signature">
                <img src="{{ public_path('images/sign.png') }}" style="width: 80px; margin-bottom: 5px;">
                <div>Authorised Signatory</div>
            </div>
        </div>

        <div class="note">This is a provisional receipt for Global PGI Alumni Summit 2026.</div>
    </div>
</body>

</html>