<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? 'Entrar'); ?> - <?php echo e(config('instituto.sigla', 'ITPZ')); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/login.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/app-tema.css')); ?>">
</head>
<body class="login-page">
    <?php echo e($slot); ?>

</body>
</html><?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/components/layouts/guest.blade.php ENDPATH**/ ?>