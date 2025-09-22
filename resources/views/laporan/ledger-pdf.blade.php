<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>General Ledger - {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</title>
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
        .account-header {
            background-color: #ff821c;
            color: white;
            padding: 10px;
            font-weight: bold;
            font-size: 14px;
            margin-top: 20px;
            margin-bottom: 10px;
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
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">Financial Reporting System</div>
        <div class="report-title">GENERAL LEDGER</div>
        <div class="report-period">Period: {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</div>
        @if(isset($account))
            <div style="margin-top: 10px; font-size: 14px;">Account: {{ $account->code }} - {{ $account->name }}</div>
        @endif
    </div>

    @if(isset($allAccountsData))
        {{-- View All Accounts --}}
        @foreach($allAccountsData as $index => $accountData)
            @if($index > 0)
                <div class="page-break"></div>
            @endif
            
            <div class="account-header">
                {{ $accountData['account']->code }} - {{ $accountData['account']->name }}
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th width="15%">Date</th>
                        <th width="40%">Description</th>
                        <th width="15%" class="text-right">Debit ($)</th>
                        <th width="15%" class="text-right">Credit ($)</th>
                        <th width="15%" class="text-right">Balance ($)</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $saldo = 0; 
                        $totalDebit = 0; 
                        $totalCredit = 0;
                    @endphp
                    @foreach($accountData['transactions'] as $transaction)
                    @php
                        $debitAmount = $transaction->debit;
                        $creditAmount = $transaction->credit;
                        
                        if($debitAmount > 0) {
                            $totalDebit += $debitAmount;
                            if(in_array($accountData['account']->type, ['asset', 'expense'])) {
                                $saldo += $debitAmount;
                            } else {
                                $saldo -= $debitAmount;
                            }
                        }
                        
                        if($creditAmount > 0) {
                            $totalCredit += $creditAmount;
                            if(in_array($accountData['account']->type, ['asset', 'expense'])) {
                                $saldo -= $creditAmount;
                            } else {
                                $saldo += $creditAmount;
                            }
                        }
                    @endphp
                    <tr>
                        <td>{{ $transaction->transaction_date->format('d-M-Y') }}</td>
                        <td>{{ $transaction->description }}</td>
                        <td class="text-right debit-amount">
                            {{ $debitAmount > 0 ? number_format($debitAmount, 0, '.', ',') : '' }}
                        </td>
                        <td class="text-right credit-amount">
                            {{ $creditAmount > 0 ? number_format($creditAmount, 0, '.', ',') : '' }}
                        </td>
                        <td class="text-right">
                            {{ number_format(abs($saldo), 0, '.', ',') }}
                        </td>
                    </tr>
                    @endforeach
                    
                    <tr class="total-row">
                        <td colspan="2" class="text-right"><strong>TOTAL:</strong></td>
                        <td class="text-right debit-amount"><strong>${{ number_format($totalDebit, 0, '.', ',') }}</strong></td>
                        <td class="text-right credit-amount"><strong>${{ number_format($totalCredit, 0, '.', ',') }}</strong></td>
                        <td class="text-right">
                            <strong>
                                @php $netBalance = $totalDebit - $totalCredit; @endphp
                                @if($netBalance > 0)
                                    <span class="debit-amount">${{ number_format($netBalance, 0, '.', ',') }}</span>
                                @elseif($netBalance < 0)
                                    <span class="credit-amount">${{ number_format(abs($netBalance), 0, '.', ',') }}</span>
                                @else
                                    ${{ number_format(0, 0, '.', ',') }}
                                @endif
                            </strong>
                        </td>
                    </tr>
                </tbody>
            </table>
        @endforeach
    @else
        {{-- Single Account --}}
        <table>
            <thead>
                <tr>
                    <th width="15%">Date</th>
                    <th width="40%">Description</th>
                    <th width="15%" class="text-right">Debit ($)</th>
                    <th width="15%" class="text-right">Credit ($)</th>
                    <th width="15%" class="text-right">Balance ($)</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $saldo = 0; 
                    $totalDebit = 0; 
                    $totalCredit = 0;
                @endphp
                @forelse($transactions as $transaction)
                @php
                    $debitAmount = $transaction->debit;
                    $creditAmount = $transaction->credit;
                    
                    if($debitAmount > 0) {
                        $totalDebit += $debitAmount;
                        if(in_array($account->type, ['asset', 'expense'])) {
                            $saldo += $debitAmount;
                        } else {
                            $saldo -= $debitAmount;
                        }
                    }
                    
                    if($creditAmount > 0) {
                        $totalCredit += $creditAmount;
                        if(in_array($account->type, ['asset', 'expense'])) {
                            $saldo -= $creditAmount;
                        } else {
                            $saldo += $creditAmount;
                        }
                    }
                @endphp
                <tr>
                    <td>{{ $transaction->transaction_date->format('d-M-Y') }}</td>
                    <td>{{ $transaction->description }}</td>
                    <td class="text-right debit-amount">
                        {{ $debitAmount > 0 ? number_format($debitAmount, 0, '.', ',') : '' }}
                    </td>
                    <td class="text-right credit-amount">
                        {{ $creditAmount > 0 ? number_format($creditAmount, 0, '.', ',') : '' }}
                    </td>
                    <td class="text-right">
                        {{ number_format(abs($saldo), 0, '.', ',') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No transactions found for this account in the selected period</td>
                </tr>
                @endforelse
                
                @if($transactions->count() > 0)
                <tr class="total-row">
                    <td colspan="2" class="text-right"><strong>TOTAL:</strong></td>
                    <td class="text-right debit-amount"><strong>${{ number_format($totalDebit, 0, '.', ',') }}</strong></td>
                    <td class="text-right credit-amount"><strong>${{ number_format($totalCredit, 0, '.', ',') }}</strong></td>
                    <td class="text-right">
                        <strong>
                            @php $netBalance = $totalDebit - $totalCredit; @endphp
                            @if($netBalance > 0)
                                <span class="debit-amount">${{ number_format($netBalance, 0, '.', ',') }}</span>
                            @elseif($netBalance < 0)
                                <span class="credit-amount">${{ number_format(abs($netBalance), 0, '.', ',') }}</span>
                            @else
                                ${{ number_format(0, 0, '.', ',') }}
                            @endif
                        </strong>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    @endif

    <div class="footer">
        <p>Generated on {{ now()->format('d F Y H:i:s') }} | Financial Reporting System</p>
        <p>This is a computer-generated report and does not require a signature.</p>
    </div>
</body>
</html>