<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>General Journal - <?php echo e(date('F Y', mktime(0, 0, 0, $month, 1, $year))); ?></title>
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
        <div class="report-period">Period: <?php echo e(date('F Y', mktime(0, 0, 0, $month, 1, $year))); ?></div>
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
            <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($transaction->transaction_date->format('d-M-Y')); ?></td>
                <td><?php echo e($transaction->bukti_no ?: '-'); ?></td>
                <td>
                    <?php if($transaction->account): ?>
                        <?php echo e($transaction->account->code); ?>

                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($transaction->account): ?>
                        <?php echo e($transaction->account->name); ?>

                    <?php else: ?>
                        <?php echo e($transaction->description); ?>

                    <?php endif; ?>
                </td>
                <td class="text-right debit-amount">
                    <?php echo e($transaction->debit > 0 ? number_format($transaction->debit, 0, '.', ',') : ''); ?>

                </td>
                <td class="text-right credit-amount">
                    <?php echo e($transaction->credit > 0 ? number_format($transaction->credit, 0, '.', ',') : ''); ?>

                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" class="text-center">No transactions found for this period</td>
            </tr>
            <?php endif; ?>
            
            <?php if($transactions->count() > 0): ?>
            <tr class="total-row">
                <td colspan="4" class="text-right"><strong>TOTAL:</strong></td>
                <td class="text-right debit-amount"><strong>$<?php echo e(number_format($totalDebit, 0, '.', ',')); ?></strong></td>
                <td class="text-right credit-amount"><strong>$<?php echo e(number_format($totalCredit, 0, '.', ',')); ?></strong></td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Generated on <?php echo e(now()->format('d F Y H:i:s')); ?> | Financial Reporting System</p>
        <p>This is a computer-generated report and does not require a signature.</p>
    </div>
</body>
</html><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/laporan/journal-pdf.blade.php ENDPATH**/ ?>