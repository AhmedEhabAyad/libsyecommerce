<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content=<?php echo e($setting->description); ?>>
    <link rel="stylesheet" href=<?php echo e(asset('css/layout.css')); ?>>
    <?php echo $__env->yieldPushContent('css'); ?>
    <title><?php echo e($setting->name); ?></title>
    <link rel="icon" href=<?php echo e(asset($setting->logo)); ?>>
</head>

<body>
    <div class="parent">
        <aside>
            <div class="bars"></div>
            <ul>
                <li><a href=<?php echo e(url('dashboard')); ?>>home</a></li>
                <li><a href=<?php echo e(url('dashboard/settings')); ?>>Settings</a></li>
                <li><a href=<?php echo e(url('dashboard/category')); ?>>Category</a></li>
                <li><a href=<?php echo e(url('dashboard/products')); ?>>Products</a></li>
                <li><a href=<?php echo e(url('dashboard/colors')); ?>>Colors</a></li>
                <li><a href=<?php echo e(url('dashboard/sizes')); ?>>Sizes</a></li>
                <li><a href=<?php echo e(url('dashboard/orders')); ?>>Orders</a></li>
            </ul>
        </aside>
        <section>
            <?php echo $__env->yieldContent('body'); ?>
        </section>
        <script>
            document.querySelector(".bars").onclick = () => {
                document.querySelector("aside ul").classList.toggle("active")
            }
        </script>
    </div>
</body>

</html>
<?php /**PATH C:\xampp\htdocs\first-project\resources\views/dashboard/layout.blade.php ENDPATH**/ ?>