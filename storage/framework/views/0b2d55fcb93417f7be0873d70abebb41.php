
<?php $__env->startPush('css'); ?>
  <link rel="stylesheet" href=<?php echo e(asset("css/user/confirm.css")); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection("body"); ?>
    <div class="payment">
    <p>total price: <span><?php echo e($checkAccess["price"]); ?></span></p>
    <p>number of items: <span><?php echo e($checkAccess["quantity"]); ?></span></p>
    <a href=<?php echo e(url("order/add")); ?>>confirm payment</a>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('userSite.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/userSite/confirmPage.blade.php ENDPATH**/ ?>