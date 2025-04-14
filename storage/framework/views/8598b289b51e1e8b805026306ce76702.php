
<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href=<?php echo e(asset("css/user/home.css")); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection("body"); ?>
<div class="categories">
  <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="box">
    <a href=<?php echo e(url("products/" . $category->id)); ?>>
      <img src=<?php echo e(asset('storage/images/' . $category->image)); ?> alt="category image">
      <h4><?php echo e($category->name); ?></h4>
    </a>
  </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('userSite.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/userSite/home.blade.php ENDPATH**/ ?>