<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Financial Report <?php echo e($selectedYear); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #003e7f;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #003e7f;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
        }
        .summary {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .summary-item {
            text-align: center;
            flex: 1;
            padding: 15px;
            margin: 0 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .summary-item h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #666;
        }
        .summary-item .amount {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
        }
        .income { color: #28a745; }
        .expense { color: #dc3545; }
        .balance { color: #003e7f; }
        
        .section {
            margin-bottom: 30px;
        }
        .section h2 {
            color: #003e7f;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #003e7f;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        
        .category-item {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Financial Report <?php echo e($selectedYear); ?></h1>
        <p><?php echo e(Auth::user()->name); ?> - <?php echo e(now()->format('d M Y')); ?></p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <h3>Total Income</h3>
            <p class="amount income">$<?php echo e(number_format($totalIncome, 0, '.', ',')); ?></p>
        </div>
        <div class="summary-item">
            <h3>Total Expenses</h3>
            <p class="amount expense">$<?php echo e(number_format($totalExpense, 0, '.', ',')); ?></p>
        </div>
        <div class="summary-item">
            <h3>Net Balance</h3>
            <p class="amount balance">$<?php echo e(number_format($balance, 0, '.', ',')); ?></p>
        </div>
    </div>

    <div class="section">
        <h2>Top Expense Categories</h2>
        <?php $__empty_1 = true; $__currentLoopData = $expenseByCategory->sortByDesc('total')->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $percentage = $totalExpense > 0 ? ($categoryData->total / $totalExpense) * 100 : 0;
        ?>
        <div class="category-item">
            <span><?php echo e($categoryData->category->name); ?></span>
            <span>
                <strong>$<?php echo e(number_format($categoryData->total, 0, '.', ',')); ?></strong>
                (<?php echo e(number_format($percentage, 1)); ?>%)
            </span>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p>No expense data available</p>
        <?php endif; ?>
    </div>

    <div class="section">
        <h2>Transaction History</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $transactions->take(20); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($transaction->transaction_date->format('d M Y')); ?></td>
                    <td><?php echo e($transaction->description); ?></td>
                    <td><?php echo e($transaction->category->name); ?></td>
                    <td class="text-center">
                        <?php if($transaction->debit > 0): ?>
                            <span style="color: #28a745">Income</span>
                        <?php else: ?>
                            <span style="color: #dc3545">Expense</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-right">
                        <?php if($transaction->debit > 0): ?>
                            <span style="color: #28a745">$<?php echo e(number_format($transaction->debit, 0, '.', ',')); ?></span>
                        <?php else: ?>
                            <span style="color: #dc3545">$<?php echo e(number_format($transaction->credit, 0, '.', ',')); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center">No transactions available</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php if($transactions->count() > 20): ?>
        <p style="font-style: italic; color: #666;">* Showing latest 20 transactions out of <?php echo e($transactions->count()); ?> total transactions</p>
        <?php endif; ?>
    </div>

    <div class="footer">
        <p>This report was generated automatically by the Financial Reporting System</p>
        <p>Generated on: <?php echo e(now()->format('M d, Y H:i')); ?></p>
    </div>
</body>
</html><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/laporan-pdf.blade.php ENDPATH**/ ?>