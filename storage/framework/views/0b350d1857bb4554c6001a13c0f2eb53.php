<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <title><?php echo e($title ?? 'Auth'); ?> - Pelaporan Keuangan</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Scripts -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/auth.css', 'resources/js/app.js']); ?>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <div class="auth-logo">₹</div>
            <h1 class="auth-title"><?php echo e($title ?? 'Pelaporan Keuangan'); ?></h1>
            <p class="auth-subtitle"><?php echo e($subtitle ?? 'Kelola keuangan dengan mudah'); ?></p>
        </div>
        
        <div class="auth-form">
            <?php echo e($slot); ?>

        </div>
    </div>
</body>
</html><?php /**PATH /home/brillian/Documents/Finance-Report-Kroniva/resources/views/components/layouts/auth.blade.php ENDPATH**/ ?>