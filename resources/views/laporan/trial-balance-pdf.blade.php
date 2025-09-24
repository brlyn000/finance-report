<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Trial Balance - {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #003e7f;
            padding-bottom: 15px;
        }
        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #003e7f;
            margin-bottom: 5px;
        }
        .report-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .report-period {
            font-size: 12px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-row {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .debit-amount {
            color: #28a745;
        }
        .credit-amount {
            color: #dc3545;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">Financial Reporting System</div>
        <div class="report-title">NERACA SALDO (TRIAL BALANCE)</div>
        <div class="report-period">{{ date('d F Y', mktime(0, 0, 0, $month, 1, $year)) }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%">No. Akun</th>
                <th width="55%">Akun</th>
                <th width="15%" class="text-right">Debit ($)</th>
                <th width="15%" class="text-right">Credit ($)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($trialBalanceData as $data)
            <tr>
                <td>{{ $data['account']->code }}</td>
                <td>{{ $data['account']->name }}</td>
                <td class="text-right debit-amount">
                    {{ $data['debit'] > 0 ? number_format($data['debit'], 0, '.', ',') : '' }}
                </td>
                <td class="text-right credit-amount">
                    {{ $data['credit'] > 0 ? number_format($data['credit'], 0, '.', ',') : '' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No trial balance data found for this period</td>
            </tr>
            @endforelse
            
            @if(count($trialBalanceData) > 0)
            <tr class="total-row">
                <td colspan="2" class="text-right"><strong>TOTAL:</strong></td>
                <td class="text-right debit-amount"><strong>${{ number_format($totalDebit, 0, '.', ',') }}</strong></td>
                <td class="text-right credit-amount"><strong>${{ number_format($totalCredit, 0, '.', ',') }}</strong></td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <p>Generated on {{ now()->format('d F Y H:i:s') }} | Financial Reporting System</p>
        <p>This is a computer-generated report and does not require a signature.</p>
    </div>
</body>
</html>