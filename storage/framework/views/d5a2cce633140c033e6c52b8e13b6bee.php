<section>
    <header style="margin-bottom: 1.5rem;">
        <h3 style="color: var(--blue-dark); font-weight: 600; margin-bottom: 0.5rem;">
            <i class="fas fa-user" style="margin-right: 0.5rem;"></i>
            Profile Information
        </h3>
        <p style="color: #6c757d; font-size: 0.9rem;">
            Update your account's profile information and email address.
        </p>
    </header>

    <form method="post" action="<?php echo e(route('profile.update')); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('patch'); ?>

        <div style="margin-bottom: 1rem;">
            <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--blue-dark);">Name</label>
            <input 
                id="name" 
                name="name" 
                type="text" 
                value="<?php echo e(old('name', $user->name)); ?>" 
                required 
                autofocus 
                style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;"
            />
            <?php $__errorArgs = ['name'];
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
            <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--blue-dark);">Email</label>
            <input 
                id="email" 
                name="email" 
                type="email" 
                value="<?php echo e(old('email', $user->email)); ?>" 
                required 
                style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;"
            />
            <?php $__errorArgs = ['email'];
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
                style="background: var(--orange); color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 500; cursor: pointer; transition: all 0.3s ease;"
            >
                <i class="fas fa-save" style="margin-right: 0.5rem;"></i>
                Save
            </button>

            <?php if(session('status') === 'profile-updated'): ?>
                <p style="color: #28a745; font-size: 0.9rem;">
                    <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>
                    Saved!
                </p>
            <?php endif; ?>
        </div>
    </form>
</section><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/profile/partials/update-profile-information-form.blade.php ENDPATH**/ ?>