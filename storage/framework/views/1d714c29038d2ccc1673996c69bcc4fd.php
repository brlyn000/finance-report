<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Neraca Saldo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Neraca Saldo']); ?>
<div style="padding: 2rem; background: #f8f9fa; min-height: 100vh;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <h1 style="color: var(--blue-dark); margin-bottom: 2rem;">Neraca Saldo</h1>
        
        <form method="GET" style="margin-bottom: 2rem;">
            <div style="background: white; padding: 1rem; border-radius: 8px; display: flex; gap: 1rem; align-items: end;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem;">Tanggal:</label>
                    <input type="date" name="date" value="<?php echo e($date); ?>" style="padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <button type="submit" style="background: var(--blue-dark); color: white; padding: 0.5rem 1rem; border: none; border-radius: 4px;">Filter</button>
            </div>
        </form>
        
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="padding: 1rem; text-align: left;">Kode</th>
                        <th style="padding: 1rem; text-align: left;">Nama Akun</th>
                        <th style="padding: 1rem; text-align: right;">Debit</th>
                        <th style="padding: 1rem; text-align: right;">Kredit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $trialBalance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $balance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr style="border-bottom: 1px solid #f1f3f4;">
                        <td style="padding: 1rem;"><?php echo e($balance['account']->code); ?></td>
                        <td style="padding: 1rem;"><?php echo e($balance['account']->name); ?></td>
                        <td style="padding: 1rem; text-align: right;">
                            <?php echo e($balance['debit_balance'] > 0 ? number_format($balance['debit_balance'], 0, ',', '.') : ''); ?>

                        </td>
                        <td style="padding: 1rem; text-align: right;">
                            <?php echo e($balance['credit_balance'] > 0 ? number_format($balance['credit_balance'], 0, ',', '.') : ''); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot style="background: #f8f9fa; font-weight: bold;">
                    <tr>
                        <td colspan="2" style="padding: 1rem;">TOTAL</td>
                        <td style="padding: 1rem; text-align: right;"><?php echo e(number_format($totalDebits, 0, ',', '.')); ?></td>
                        <td style="padding: 1rem; text-align: right;"><?php echo e(number_format($totalCredits, 0, ',', '.')); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <?php if($totalDebits != $totalCredits): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; margin-top: 1rem;">
            <strong>Peringatan:</strong> Total Debit dan Kredit tidak seimbang!
        </div>
        <?php endif; ?>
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
<?php endif; ?><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/journal/trial-balance.blade.php ENDPATH**/ ?>