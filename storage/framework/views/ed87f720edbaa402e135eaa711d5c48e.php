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
        <h2>name: <?php echo e(Auth::user()->name); ?></h2>
        <p>email: <?php echo e(Auth::user()->email); ?></p>
        <p>phone: <?php echo e(Auth::user()->phone); ?></p>
        <?php if(!Auth::user()->hasVerifiedEmail()): ?>
            <a href=<?php echo e(route("verification.notice")); ?>>verification email</a>
        <?php endif; ?>
        <a href=<?php echo e(url("logout")); ?>>logout</a>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(Route::currentRouteName() === "user.user" ? "userSite.layout" : "dashboard.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/user.blade.php ENDPATH**/ ?>