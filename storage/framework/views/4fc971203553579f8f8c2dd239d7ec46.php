
<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href=<?php echo e(asset("css/user/adress.css")); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('body'); ?>
  <div class="adress">
    <?php if($errors->any()): ?>
    <div class="error">
    <ul>
      <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <li><?php echo e($error); ?></li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
    </div>
  <?php endif; ?>
    <button>add adress</button>
    <form action=<?php echo e(route("user.adress.add")); ?> method="post" class="add">
    <?php echo csrf_field(); ?>
    <input type="text" name="city" placeholder="city" required>
    <input type="text" name="full_adress" placeholder="full adress" required>
    <input type="text" name="unit_number" placeholder="unit number">
    <input type="submit" value="add">
    </form>
    <div class="list">
    <?php $__currentLoopData = $adresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $adress): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <form action=<?php echo e(url("order/confirm/" . $adress->id)); ?> class="box">
        <p><?php echo e($adress->full_adress); ?></p>
        <p><?php echo e($adress->unit_number); ?></p>
        <input type="submit" value="select">
      </form>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
  <script>
    document.querySelector("button").onclick = () => {
      document.querySelector(".add").style.display = "flex"
    }
  </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("userSite.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/userSite/adress.blade.php ENDPATH**/ ?>