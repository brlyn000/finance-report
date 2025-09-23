<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Neraca']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Neraca']); ?>
<div style="padding: 2rem; background: #f8f9fa; min-height: 100vh;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1 style="color: var(--blue-dark); margin-bottom: 2rem; text-align: center;">NERACA</h1>
        <p style="text-align: center; margin-bottom: 2rem;">Per <?php echo e(\Carbon\Carbon::parse($date)->format('d F Y')); ?></p>
        
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); padding: 2rem;">
            
            <!-- ASET -->
            <h3 style="color: var(--blue-dark); margin-bottom: 1rem; border-bottom: 2px solid var(--blue-dark); padding-bottom: 0.5rem;">ASET</h3>
            
            <?php $__currentLoopData = $balanceSheet['assets']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subtype => $accounts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <h4 style="margin: 1rem 0 0.5rem 0; color: #666;">
                <?php echo e($subtype === 'current_asset' ? 'Aset Lancar' : 'Aset Tidak Lancar'); ?>

            </h4>
            <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display: flex; justify-content: space-between; padding: 0.25rem 0; margin-left: 1rem;">
                <span><?php echo e($account->name); ?></span>
                <span><?php echo e(number_format($account->current_balance, 0, ',', '.')); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
            <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-top: 1px solid #ddd; margin-top: 1rem; font-weight: bold;">
                <span>TOTAL ASET</span>
                <span><?php echo e(number_format($balanceSheet['total_assets'], 0, ',', '.')); ?></span>
            </div>
            
            <!-- LIABILITAS -->
            <h3 style="color: var(--blue-dark); margin: 2rem 0 1rem 0; border-bottom: 2px solid var(--blue-dark); padding-bottom: 0.5rem;">LIABILITAS</h3>
            
            <?php $__currentLoopData = $balanceSheet['liabilities']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subtype => $accounts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <h4 style="margin: 1rem 0 0.5rem 0; color: #666;">
                <?php echo e($subtype === 'current_liability' ? 'Liabilitas Jangka Pendek' : 'Liabilitas Jangka Panjang'); ?>

            </h4>
            <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display: flex; justify-content: space-between; padding: 0.25rem 0; margin-left: 1rem;">
                <span><?php echo e($account->name); ?></span>
                <span><?php echo e(number_format($account->current_balance, 0, ',', '.')); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
            <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-top: 1px solid #ddd; margin-top: 1rem; font-weight: bold;">
                <span>TOTAL LIABILITAS</span>
                <span><?php echo e(number_format($balanceSheet['total_liabilities'], 0, ',', '.')); ?></span>
            </div>
            
            <!-- EKUITAS -->
            <h3 style="color: var(--blue-dark); margin: 2rem 0 1rem 0; border-bottom: 2px solid var(--blue-dark); padding-bottom: 0.5rem;">EKUITAS</h3>
            
            <?php $__currentLoopData = $balanceSheet['equity']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display: flex; justify-content: space-between; padding: 0.25rem 0; margin-left: 1rem;">
                <span><?php echo e($account->name); ?></span>
                <span><?php echo e(number_format($account->current_balance, 0, ',', '.')); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
            <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-top: 1px solid #ddd; margin-top: 1rem; font-weight: bold;">
                <span>TOTAL EKUITAS</span>
                <span><?php echo e(number_format($balanceSheet['total_equity'], 0, ',', '.')); ?></span>
            </div>
            
            <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-top: 2px solid var(--blue-dark); margin-top: 1rem; font-weight: bold; font-size: 1.1rem;">
                <span>TOTAL LIABILITAS & EKUITAS</span>
                <span><?php echo e(number_format($balanceSheet['total_liabilities'] + $balanceSheet['total_equity'], 0, ',', '.')); ?></span>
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
<?php endif; ?><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/financial-statements/balance-sheet.blade.php ENDPATH**/ ?>