<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Jurnal Umum']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Jurnal Umum']); ?>


<div style="padding: 2rem; background: #f8f9fa; min-height: 100vh;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <h1 style="color: var(--blue-dark); margin-bottom: 2rem;">Jurnal Umum</h1>
        
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="padding: 1rem; text-align: left;">Tanggal</th>
                        <th style="padding: 1rem; text-align: left;">No. Ref</th>
                        <th style="padding: 1rem; text-align: left;">Keterangan</th>
                        <th style="padding: 1rem; text-align: left;">Akun</th>
                        <th style="padding: 1rem; text-align: right;">Debit</th>
                        <th style="padding: 1rem; text-align: right;">Kredit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $journalEntries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $__currentLoopData = $entry->ledgerEntries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $ledger): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr style="border-bottom: 1px solid #f1f3f4;">
                            <?php if($index === 0): ?>
                            <td style="padding: 1rem;"><?php echo e($entry->entry_date->format('d/m/Y')); ?></td>
                            <td style="padding: 1rem;"><?php echo e($entry->reference_number); ?></td>
                            <td style="padding: 1rem;"><?php echo e($entry->description); ?></td>
                            <?php else: ?>
                            <td style="padding: 1rem;"></td>
                            <td style="padding: 1rem;"></td>
                            <td style="padding: 1rem;"></td>
                            <?php endif; ?>
                            <td style="padding: 1rem; <?php echo e($ledger->debit_amount > 0 ? '' : 'padding-left: 2rem;'); ?>">
                                <?php echo e($ledger->account->code); ?> - <?php echo e($ledger->account->name); ?>

                            </td>
                            <td style="padding: 1rem; text-align: right;">
                                <?php echo e($ledger->debit_amount > 0 ? number_format($ledger->debit_amount, 0, ',', '.') : ''); ?>

                            </td>
                            <td style="padding: 1rem; text-align: right;">
                                <?php echo e($ledger->credit_amount > 0 ? number_format($ledger->credit_amount, 0, ',', '.') : ''); ?>

                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr><td colspan="6" style="height: 10px;"></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 2rem;">
            <?php echo e($journalEntries->links()); ?>

        </div>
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
<?php endif; ?><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/journal/index.blade.php ENDPATH**/ ?>