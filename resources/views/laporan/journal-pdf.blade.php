<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>General Journal - {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</title>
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
        <div class="report-title">GENERAL JOURNAL</div>
        <div class="report-period">Period: {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">Date</th>
                <th width="15%">Reference No.</th>
                <th width="15%">Account Code</th>
                <th width="35%">Account Name</th>
                <th width="12.5%" class="text-right">Debit ($)</th>
                <th width="12.5%" class="text-right">Credit ($)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
            <tr>
                <td>{{ $transaction->transaction_date->format('d-M-Y') }}</td>
                <td>{{ $transaction->bukti_no ?: '-' }}</td>
                <td>
                    @if($transaction->account)
                        {{ $transaction->account ? $transaction->account->code : 'N/A' }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($transaction->account)
                        {{ $transaction->account ? $transaction->account->name : 'No Account' }}
                    @else
                        {{ $transaction->description }}
                    @endif
                </td>
                <td class="text-right debit-amount">
                    {{ $transaction->debit > 0 ? number_format($transaction->debit, 0, '.', ',') : '' }}
                </td>
                <td class="text-right credit-amount">
                    {{ $transaction->credit > 0 ? number_format($transaction->credit, 0, '.', ',') : '' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No transactions found for this period</td>
            </tr>
            @endforelse
            
            @if($transactions->count() > 0)
            <tr class="total-row">
                <td colspan="4" class="text-right"><strong>TOTAL:</strong></td>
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