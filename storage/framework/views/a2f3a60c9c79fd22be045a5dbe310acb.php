<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>General Ledger - <?php echo e(date('F Y', mktime(0, 0, 0, $month, 1, $year))); ?></title>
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
        <div class="report-period">Period: <?php echo e(date('F Y', mktime(0, 0, 0, $month, 1, $year))); ?></div>
        <?php if(isset($account)): ?>
            <div style="margin-top: 10px; font-size: 14px;">Account: <?php echo e($account->code); ?> - <?php echo e($account->name); ?></div>
        <?php endif; ?>
    </div>

    <?php if(isset($allAccountsData)): ?>
        
        <?php $__currentLoopData = $allAccountsData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $accountData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($index > 0): ?>
                <div class="page-break"></div>
            <?php endif; ?>
            
            <div class="account-header">
                <?php echo e($accountData['account']->code); ?> - <?php echo e($accountData['account']->name); ?>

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
                    <?php 
                        $saldo = 0; 
                        $totalDebit = 0; 
                        $totalCredit = 0;
                    ?>
                    <?php $__currentLoopData = $accountData['transactions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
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
                    ?>
                    <tr>
                        <td><?php echo e($transaction->transaction_date->format('d-M-Y')); ?></td>
                        <td><?php echo e($transaction->description); ?></td>
                        <td class="text-right debit-amount">
                            <?php echo e($debitAmount > 0 ? number_format($debitAmount, 0, '.', ',') : ''); ?>

                        </td>
                        <td class="text-right credit-amount">
                            <?php echo e($creditAmount > 0 ? number_format($creditAmount, 0, '.', ',') : ''); ?>

                        </td>
                        <td class="text-right">
                            <?php echo e(number_format(abs($saldo), 0, '.', ',')); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    
                    <tr class="total-row">
                        <td colspan="2" class="text-right"><strong>TOTAL:</strong></td>
                        <td class="text-right debit-amount"><strong>$<?php echo e(number_format($totalDebit, 0, '.', ',')); ?></strong></td>
                        <td class="text-right credit-amount"><strong>$<?php echo e(number_format($totalCredit, 0, '.', ',')); ?></strong></td>
                        <td class="text-right">
                            <strong>
                                <?php $netBalance = $totalDebit - $totalCredit; ?>
                                <?php if($netBalance > 0): ?>
                                    <span class="debit-amount">$<?php echo e(number_format($netBalance, 0, '.', ',')); ?></span>
                                <?php elseif($netBalance < 0): ?>
                                    <span class="credit-amount">$<?php echo e(number_format(abs($netBalance), 0, '.', ',')); ?></span>
                                <?php else: ?>
                                    $<?php echo e(number_format(0, 0, '.', ',')); ?>

                                <?php endif; ?>
                            </strong>
                        </td>
                    </tr>
                </tbody>
            </table>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
        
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
                <?php 
                    $saldo = 0; 
                    $totalDebit = 0; 
                    $totalCredit = 0;
                ?>
                <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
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
                ?>
                <tr>
                    <td><?php echo e($transaction->transaction_date->format('d-M-Y')); ?></td>
                    <td><?php echo e($transaction->description); ?></td>
                    <td class="text-right debit-amount">
                        <?php echo e($debitAmount > 0 ? number_format($debitAmount, 0, '.', ',') : ''); ?>

                    </td>
                    <td class="text-right credit-amount">
                        <?php echo e($creditAmount > 0 ? number_format($creditAmount, 0, '.', ',') : ''); ?>

                    </td>
                    <td class="text-right">
                        <?php echo e(number_format(abs($saldo), 0, '.', ',')); ?>

                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center">No transactions found for this account in the selected period</td>
                </tr>
                <?php endif; ?>
                
                <?php if($transactions->count() > 0): ?>
                <tr class="total-row">
                    <td colspan="2" class="text-right"><strong>TOTAL:</strong></td>
                    <td class="text-right debit-amount"><strong>$<?php echo e(number_format($totalDebit, 0, '.', ',')); ?></strong></td>
                    <td class="text-right credit-amount"><strong>$<?php echo e(number_format($totalCredit, 0, '.', ',')); ?></strong></td>
                    <td class="text-right">
                        <strong>
                            <?php $netBalance = $totalDebit - $totalCredit; ?>
                            <?php if($netBalance > 0): ?>
                                <span class="debit-amount">$<?php echo e(number_format($netBalance, 0, '.', ',')); ?></span>
                            <?php elseif($netBalance < 0): ?>
                                <span class="credit-amount">$<?php echo e(number_format(abs($netBalance), 0, '.', ',')); ?></span>
                            <?php else: ?>
                                $<?php echo e(number_format(0, 0, '.', ',')); ?>

                            <?php endif; ?>
                        </strong>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="footer">
        <p>Generated on <?php echo e(now()->format('d F Y H:i:s')); ?> | Financial Reporting System</p>
        <p>This is a computer-generated report and does not require a signature.</p>
    </div>
</body>
</html><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/laporan/ledger-pdf.blade.php ENDPATH**/ ?>