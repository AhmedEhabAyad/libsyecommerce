
<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href=<?php echo e(asset("css/user/product.css")); ?>>
    <link rel="stylesheet" href=<?php echo e(asset('css/succesMessage.css')); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection("body"); ?>
<?php if($errors->any()): ?>
  <div>
    <ul>
      <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li><?php echo e($error); ?></li>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
  </div>
<?php endif; ?>
<?php if(session("failed")): ?>
  <ul>
    <li><?php echo e(session("failed")); ?></li>
    </ul>
<?php endif; ?>
<?php if(session('success')): ?>
  <div class="successDiv">
    <div class="success"><?php echo e(session('success')); ?></div>
    <div class="opacity"></div>
  </div>
<?php endif; ?>
<div class="product">
  <ul class="img">
    <?php $__currentLoopData = $data["product"]->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <li><img src=<?php echo e(asset("storage/images/" . $image->image)); ?> alt="image of product"></li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <button class="prev">Previous</button>
    <button class="next">Next</button>
  </ul>
  <div class="content">
    <div class="info">
      <h2><?php echo e($data["product"]->name); ?></h2>
      <p class="desc"><?php echo e($data["product"]->description); ?></p>
      <div class="price">
        <p style="text-decoration: <?php echo e($data["product"]->discount_price !== null ? "line-through" : ""); ?>;"><?php echo e($data["product"]->price); ?>$</p>
        <p><?php echo e($data["product"]->discount_price); ?></p>
      </div>
    </div>
    <ul class="colors">
      <?php $__currentLoopData = $data["colorsSizes"]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <li>
      <span class="color" style="background-color: <?php echo e($color[0]->products_colors->color); ?>"></span>
      <div class="sizes">
      <?php $__currentLoopData = $color; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="size">
      <form action=<?php echo e(route("user.cart.add")); ?> method="post">
      <?php echo csrf_field(); ?>
      <div class="sizeValue">
      <label for=<?php echo e($size->products_size_id); ?>><?php echo e($size->products_sizes->size); ?></label>
      <input type="checkbox" id=<?php echo e($size->products_size_id); ?>>
      </div>
      <input type="number" name="products_id" required hidden value=<?php echo e($data["product"]->id); ?>>
      <input type="number" name="product_color_sizes_id" required hidden value=<?php echo e($size->id); ?>>
      <input type="number"  name="price" required hidden value=<?php echo e($data["product"]->discount_price !== null ? $data["product"]->discount_price : $data["product"]->price); ?>>
      <input class="quantity" placeholder="quantity" type="number" required name="quantity" min="1" max=<?php echo e($size->quantity - $size->reserved_quantity); ?>>
      <input type="submit" class="add" value="add to cart">
      </form>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
  </div>
</div>
<script src=<?php echo e(asset("js/user/product.js")); ?>></script>
<script src=<?php echo e(asset("js/sessionStorage.js")); ?>></script>
<script src=<?php echo e(asset('js/succesMessage.js')); ?>></script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('userSite.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/userSite/product.blade.php ENDPATH**/ ?>