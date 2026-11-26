<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>All Pending Fee Receipts</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #000;
            margin: 30px;
        }

        .voucher-container {
            width: 650px;
            margin: 0 auto 40px auto;
            border: 1px solid #000;
            padding: 20px 25px;
            page-break-after: always;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #000;
            margin-bottom: 10px;
        }

        .header .logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .header .institute {
            text-align: center;
            flex: 1;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }

        .header h4 {
            margin: 0;
            font-size: 13px;
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 12px;
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        td,
        th {
            border: 1px solid #000;
            padding: 2px 6px;
        }

        .no-border td {
            border: none;
            padding: 3px 0;
        }

        .signatures {
            margin-top: 20px;
            font-size: 15px;
        }

        .signatures .line {
            display: inline-block;
            border-bottom: 1px solid #000;
            width: 180px;
            margin-left: 10px;
            vertical-align: middle;
        }

        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
        }

        .footer div {
            text-align: center;
            font-size: 12px;
            margin-top: 6px;
        }

        .footer span {
            display: block;
            border-top: 1px solid #000;
            margin-top: 40px;
            width: 130px;
        }

        @media print {
            body {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    @foreach($pendingFees as $p)
        <div class="voucher-container">

            <table style="width:100%; border-bottom:2px solid #000; margin-bottom:10px;">
                <tr>
                    <td style="width:80px;">
                        <img src="{{ public_path('images/logo.jpeg') }}" alt="Logo"
                            style="width:70px; height:70px; object-fit:contain;">
                    </td>
                    <td style="text-align:center;">
                        <h2 style="margin:0; font-size:18px; font-weight:bold;">Promotezz International</h2>
                        <hr>
                        <h4 style="margin:0; font-size:13px;">IT Company / IT Training Institute Rahim Yar Khan</h4>
                    </td>
                </tr>
            </table>

            <div class="title">Fee Receipt</div>

            <!-- Student + Date + Status -->
            <table class="no-border">
                <tr>
                    <td style="vertical-align:top; padding:6px 8px;">
                        <strong>Student Name:</strong>
                        <span
                            style="display:inline-block; border-bottom:1px solid #000; min-width:220px; vertical-align:middle;">
                            {{ $p->student->name }} {{ $p->student->father_name }}
({{ $p->feeStructure->class->name ?? '---' }})

                        </span>
                    </td>

                    <td>
                        <strong>Date:</strong> {{ now()->format('d-M-Y') }}<br>
                        <strong>Status:</strong>
                        <span
                            style="display:inline-block; border-bottom:1px solid #000; min-width:120px; vertical-align:middle; text-align:center;">
                            Last Reminder
                        </span>
                    </td>
                </tr>
            </table>

            <!-- Fee Details -->
            <table style="width:100%; border:none; margin-top:10px;">
                <tr>
                    <!-- Left Column -->
                    <td style="width:50%; vertical-align:top; border:none; padding-right:10px;">
                        <table style="width:100%; border-collapse:collapse;">
                            <tr>
                                <th>Particulars</th>
                                <th>Amount</th>
                            </tr>
                            <tr>
                                <td>{{ $p->feeStructure->feeHead->name ?? 'E-System Fee' }}</td>
                                <td>{{ number_format($p->feeStructure->total_amount, 0) }}</td>
                            </tr>

                            <!-- Empty rows for spacing -->
                            <tr>
                                <td style="height:25px;">&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td style="height:25px;">&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>

                            <tr>
                                <td><strong>Total Fee Amount</strong></td>
                                <td><strong>{{ number_format($p->discounted_total, 0) }}</strong></td>
                            </tr>
                        </table>

                        <div class="signatures">
                            <strong>Outstanding Fees:</strong>
                            <span
                                style="display:inline-block; border-bottom:1px solid #000; width:100px; text-align:center; margin-left:8px; vertical-align:middle;">
                                {{ number_format($p->remaining_amount, 0) }}
                            </span>
                        </div>

                        <div class="fs-4 mt-4" style="margin-top:5px; font-size:14px; text-align:center;">
                            By : Accounts Office
                            <div style="border-top:1px solid #000; width:300px; margin:5px auto 0;"></div>
                        </div>
                    </td>

                    <!-- Right Column -->
                    <td style="width:50%; vertical-align:top; border:none; padding-left:10px; margin-top:5px;">
                        <div
                            style="border:1px solid #000; padding:8px; font-size:10px; line-height:1.6; text-align:center;">
                            <p style="padding:35px 10px">
                                <strong>Note:</strong>
                                <span>Please pay your fee before the</span><br>
                                <strong>
                                    Last Date :
                                    {{ isset($p->last_date_to_submit)
                                        ? \Carbon\Carbon::parse($p->last_date_to_submit)->format('d-M-Y')
                                        : (isset($p->due_date)
                                            ? \Carbon\Carbon::parse($p->due_date)->format('d-M-Y')
                                            : '---') }}
                                </strong><br>
                                For more information: 0332-1567894<br>
                                Jazzcash / Easypaisa: 0304-7510106 (Umer Shafique)<br>
                                Bank Account (Allied Bank): 0335001004719990048<br>
                                Account Title: Promotezz International
                            </p>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    @endforeach

</body>
</html>
