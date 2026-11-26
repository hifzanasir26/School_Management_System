<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Fee Voucher</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            margin: 0px;
            color: #000;
        }

        .voucher {
            border: 1px solid #000;
            padding: 15px;
            width: 100%;
        }

        /* Header */
        .header {
            width: 100%;
            margin-bottom: 10px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: middle;
        }

        .header-title {
            background: #0E84CA;
            color: #fff;
            text-align: center;
            font-weight: bold;
            font-size: 28px;
            padding: 12px;
            border: none;
        }

        .header-title span {
            display: block;
            font-size: 20px;
            font-weight: normal;
            margin-top: 3px;
        }

        .logo {
            text-align: right;
            padding-right: 10px;
            width: 180px;
        }

        .logo img {
            width: 160px;
            height: auto;
            display: inline-block;
            vertical-align: middle;
        }

        /* Voucher fields */
        table.voucher-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px;
            margin-top: 30px;
        }

        /* .voucher-table{
            margin-top: 40px;
        } */

        .label {
            font-weight: bold;
            border: none;
            width: 30%;
            white-space: nowrap;
            font-size: 14px
        }

        .field {
            border: 1px solid #000;
            min-width: 150px;
            text-align: center;
            padding: 4px 12px;
            font-size: 14px;
        }

        .signatures {
            margin-top: 30px;
            font-size: 15px;
            font-weight: bold;
        }

        .signatures .line {
            display: inline-block;
            border-bottom: 1px solid #000;
            width: 180px;
            margin-left: 10px;
            vertical-align: end;
        }

        .date-style {
            /* text-align: start; */
            /* padding: 4px 0; */
            border: none;
            width: 100%;
        }

        .date-label {
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 3px;
            letter-spacing: 1px;
        }

        .date-boxes {
            /* display: flex; */
            /* justify-content: center; */
            /* align-items: center; */
            gap: 5px;
        }

        .date-boxes .box {
            border: 1px solid #000;
            width: 28px;
            /* slightly bigger */
            height: 28px;
            /* text-align: center; */
            line-height: 26px;
            font-size: 14px;
            font-weight: bold;
            padding: 3px 7px;
            /* small inner padding */
        }

        .date-boxes .divider {
            width: 10px;
        }
    </style>
</head>

<body>

    <div class="voucher">

        <!-- Header -->
        <div class="header">
            <table class="header-table">
                <tr>
                    <td class="header-title">
                        FEE VOUCHER
                        <span>PROMOTEZZ INTERNATIONAL</span>
                    </td>
                    <td class="logo">
                        <img src="{{ public_path('images/10001.png') }}" alt="Logo">
                    </td>
                </tr>
            </table>
        </div>

        <!-- Voucher Details -->
        <table class="voucher-table">

            <tr class="mb-5">
                <td class="field date-style" style="width: 45%;" colspan="2">
                    <div class="label">DATE</div>

                    <div class="date-boxes"
                        style="display: flex; flex-direction: column; align-items: start; gap: 3px;">
                        @php
                            $dateString = \Carbon\Carbon::parse($p->payment_date ?? now())->format('dmY');
                            $labels = ['D', 'D', 'M', 'M', 'Y', 'Y', 'Y', 'Y'];
                        @endphp

                        <!-- Top row: boxes -->
                        <div style="display: flex; align-items: center; justify-content: start; gap: 5px;">
                            @foreach (str_split($dateString) as $i => $char)
                                <span class="box">{{ $char }}</span>
                                @if ($i == 1 || $i == 3)
                                    <span class="divider" style="width: 10px;"></span>
                                @endif
                            @endforeach
                        </div>

                        <!-- Bottom row: labels under each box -->
                        <div
                            style="display: flex; align-items: center; justify-content: start; gap: 5px; font-size: 10px; font-weight: bold; margin-left: 2px;">
                            @foreach ($labels as $i => $label)
                                <span
                                    style="display: inline-block; width: 28px; text-align: center;">{{ $label }}</span>
                                @if ($i == 1 || $i == 3)
                                    <span style="width: 10px;"></span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </td>
                <td class="label" style="width: 20%;">Course:</td>
                <td class="field" style="width: 35%; height:35px; display: flex; align-items: center; text-align:center; justify-content: center; margin-top:15px;">{{ $p->feeStructure->class->name ?? 'N/A' }}</td>
            </tr>

            <tr>
                <td class="label">Student Name:</td>
                <td class="field">{{ $p->student->name }}</td>
                <td class="label">Father Name:</td>
                <td class="field">{{ $p->student->father_name ?? 'N/A' }}</td>
            </tr>

            <tr>
                <td class="label">Phone Number:</td>
                <td class="field">{{ $p->student->mobno ?? 'N/A' }}</td>
                <td class="label">Pending Fee Due Date:</td>
                <td class="field">{{ \Carbon\Carbon::parse($p->next_fee_date)->format('d-m-Y') }}</td>

            </tr>

            <tr>
                <td class="label">Fee Submitted:</td>
                <td class="field"> {{ number_format($p->paid_amount, 0) }}</td>
                <td class="label">Pending Fee:</td>
                <td class="field"> {{ number_format($p->remaining_amount, 0) }}</td>
            </tr>
        </table>

        <div class="signatures">
            Signature of Authority <span class="line"></span>
        </div>

    </div>

</body>

</html>
