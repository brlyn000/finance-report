<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Laporan Laba Rugi']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Laporan Laba Rugi']); ?>
<div style="padding: 2rem; background: #f8f9fa; min-height: 100vh;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1 style="color: var(--blue-dark); margin-bottom: 2rem; text-align: center;">LAPORAN LABA RUGI</h1>
        <p style="text-align: center; margin-bottom: 2rem;">
            Periode <?php echo e(\Carbon\Carbon::parse($periodStart)->format('d F Y')); ?> - <?php echo e(\Carbon\Carbon::parse($periodEnd)->format('d F Y')); ?>

        </p>
        
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); padding: 2rem;">
            
            <!-- PENDAPATAN -->
            <h3 style="color: var(--blue-dark); margin-bottom: 1rem; border-bottom: 2px solid var(--blue-dark); padding-bottom: 0.5rem;">PENDAPATAN</h3>
            
            <?php $__currentLoopData = $incomeStatement['revenues']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display: flex; justify-content: space-between; padding: 0.25rem 0; margin-left: 1rem;">
                <span><?php echo e($account->name); ?></span>
                <span><?php echo e(number_format($account->current_balance, 0, ',', '.')); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
            <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-top: 1px solid #ddd; margin-top: 1rem; font-weight: bold;">
                <span>TOTAL PENDAPATAN</span>
                <span><?php echo e(number_format($incomeStatement['total_revenue'], 0, ',', '.')); ?></span>
            </div>
            
            <!-- BEBAN -->
            <h3 style="color: var(--blue-dark); margin: 2rem 0 1rem 0; border-bottom: 2px solid var(--blue-dark); padding-bottom: 0.5rem;">BEBAN</h3>
            
            <?php $__currentLoopData = $incomeStatement['expenses']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subtype => $accounts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <h4 style="margin: 1rem 0 0.5rem 0; color: #666;">
                <?php switch($subtype):
                    case ('cost_of_service'): ?> Beban Pokok Jasa <?php break; ?>
                    <?php case ('operating_expense'): ?> Beban Operasional <?php break; ?>
                    <?php case ('other_expense'): ?> Beban Lain-lain <?php break; ?>
                    <?php default: ?> <?php echo e($subtype); ?>

                <?php endswitch; ?>
            </h4>
            <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display: flex; justify-content: space-between; padding: 0.25rem 0; margin-left: 1rem;">
                <span><?php echo e($account->name); ?></span>
                <span><?php echo e(number_format($account->current_balance, 0, ',', '.')); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
            <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-top: 1px solid #ddd; margin-top: 1rem; font-weight: bold;">
                <span>TOTAL BEBAN</span>
                <span><?php echo e(number_format($incomeStatement['total_expenses'], 0, ',', '.')); ?></span>
            </div>
            
            <!-- LABA BERSIH -->
            <div style="display: flex; justify-content: space-between; padding: 1rem 0; border-top: 2px solid var(--blue-dark); margin-top: 2rem; font-weight: bold; font-size: 1.2rem; color: <?php echo e($incomeStatement['net_income'] >= 0 ? '#28a745' : '#dc3545'); ?>;">
                <span><?php echo e($incomeStatement['net_income'] >= 0 ? 'LABA BERSIH' : 'RUGI BERSIH'); ?></span>
                <span><?php echo e(number_format(abs($incomeStatement['net_income']), 0, ',', '.')); ?></span>
            </div>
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
<?php endif; ?><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/financial-statements/income-statement.blade.php ENDPATH**/ ?>