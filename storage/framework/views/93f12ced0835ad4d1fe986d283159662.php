<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Buku Besar']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Buku Besar']); ?>
<div style="padding: 2rem; background: #f8f9fa; min-height: 100vh;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <h1 style="color: var(--blue-dark); margin-bottom: 2rem;">Buku Besar</h1>
        
        <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($account->ledgerEntries->count() > 0): ?>
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 2rem; overflow: hidden;">
            <div style="background: var(--blue-dark); color: white; padding: 1rem;">
                <h3><?php echo e($account->code); ?> - <?php echo e($account->name); ?></h3>
                <p style="margin: 0; opacity: 0.8;">Current Balance: <?php echo e(number_format($account->current_balance, 0, ',', '.')); ?></p>
            </div>
            
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="padding: 1rem; text-align: left;">Tanggal</th>
                        <th style="padding: 1rem; text-align: left;">Keterangan</th>
                        <th style="padding: 1rem; text-align: right;">Debit</th>
                        <th style="padding: 1rem; text-align: right;">Kredit</th>
                        <th style="padding: 1rem; text-align: right;">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $account->ledgerEntries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr style="border-bottom: 1px solid #f1f3f4;">
                        <td style="padding: 1rem;"><?php echo e($entry->posting_date->format('d/m/Y')); ?></td>
                        <td style="padding: 1rem;"><?php echo e($entry->description); ?></td>
                        <td style="padding: 1rem; text-align: right;">
                            <?php echo e($entry->debit_amount > 0 ? number_format($entry->debit_amount, 0, ',', '.') : ''); ?>

                        </td>
                        <td style="padding: 1rem; text-align: right;">
                            <?php echo e($entry->credit_amount > 0 ? number_format($entry->credit_amount, 0, ',', '.') : ''); ?>

                        </td>
                        <td style="padding: 1rem; text-align: right; font-weight: 600;">
                            <?php echo e(number_format($entry->balance, 0, ',', '.')); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/journal/general-ledger.blade.php ENDPATH**/ ?>