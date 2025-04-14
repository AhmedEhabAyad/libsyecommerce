<?php $__env->startPush("css"); ?>
<style>
    .home {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
    }
    a {
        text-decoration: none;
        background-color: black;
        color: white;
        padding: 4px 6px;
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('body'); ?>
    <div class="home">
        <h2>name: <?php echo e($user->name); ?></h2>
        <p>email: <?php echo e($user->email); ?></p>
        <p>phone: <?php echo e($user->phone); ?></p>
        <a href=<?php echo e(url("logout")); ?>>logout</a>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('dashboard.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/dashboard/home.blade.php ENDPATH**/ ?>