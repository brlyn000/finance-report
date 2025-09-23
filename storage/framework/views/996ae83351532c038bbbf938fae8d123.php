<section>
    <header style="margin-bottom: 1.5rem;">
        <h3 style="color: var(--blue-dark); font-weight: 600; margin-bottom: 0.5rem;">
            <i class="fas fa-lock" style="margin-right: 0.5rem;"></i>
            Update Password
        </h3>
        <p style="color: #6c757d; font-size: 0.9rem;">
            Ensure your account is using a long, random password to stay secure.
        </p>
    </header>

    <form method="post" action="<?php echo e(route('password.update')); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('put'); ?>

        <div style="margin-bottom: 1rem;">
            <label for="update_password_current_password" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--blue-dark);">Current Password</label>
            <input 
                id="update_password_current_password" 
                name="current_password" 
                type="password" 
                required 
                style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;"
            />
            <?php $__errorArgs = ['current_password', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p style="color: #dc3545; font-size: 0.8rem; margin-top: 0.25rem;"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div style="margin-bottom: 1rem;">
            <label for="update_password_password" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--blue-dark);">New Password</label>
            <input 
                id="update_password_password" 
                name="password" 
                type="password" 
                required 
                style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;"
            />
            <?php $__errorArgs = ['password', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p style="color: #dc3545; font-size: 0.8rem; margin-top: 0.25rem;"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="update_password_password_confirmation" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--blue-dark);">Confirm Password</label>
            <input 
                id="update_password_password_confirmation" 
                name="password_confirmation" 
                type="password" 
                required 
                style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;"
            />
            <?php $__errorArgs = ['password_confirmation', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p style="color: #dc3545; font-size: 0.8rem; margin-top: 0.25rem;"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div style="display: flex; align-items: center; gap: 1rem;">
            <button 
                type="submit" 
                style="background: var(--blue-dark); color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s ease;"
            >
                <i class="fas fa-key" style="margin-right: 0.5rem;"></i>
                Update Password
            </button>

            <?php if(session('status') === 'password-updated'): ?>
                <p style="color: #28a745; font-size: 0.9rem;">
                    <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>
                    Password updated successfully!
                </p>
            <?php endif; ?>
        </div>
    </form>
</section><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/profile/partials/update-password-form.blade.php ENDPATH**/ ?>