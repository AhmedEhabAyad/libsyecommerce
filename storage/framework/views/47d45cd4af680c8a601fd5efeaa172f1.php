<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href=<?php echo e(asset('css/auth.css')); ?>>
    <title>register | ecommerce</title>
</head>

<body>
    <div class="auth">
        <form action="/postregister" method="POST">
            <input type="email" required name="email" placeholder="email">
            <input type="text" required name="name" placeholder="name">
            <input type="text" required name="phone" placeholder="phone">
            <input type="password" required name="password" placeholder="password">
            <?php echo csrf_field(); ?>
            <?php if($errors->any()): ?>
                <div class="alert alert-danger error">
                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>
            <div class="buttons">
                <input type="submit" value="sign up" class="submit" placeholder="register">
                <a href="/">have account?</a>
            </div>
        </form>
    </div>
</body>

</html>
<?php /**PATH C:\xampp\htdocs\first-project\resources\views/dashboard/auth/register.blade.php ENDPATH**/ ?>