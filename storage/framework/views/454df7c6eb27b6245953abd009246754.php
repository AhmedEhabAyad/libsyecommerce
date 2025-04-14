
<?php $__env->startPush('css'); ?>
  <link rel="stylesheet" href=<?php echo e(asset("css/user/cart.css")); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection("body"); ?>
  <div class="cart">
    <?php if($errors->any()): ?>
    <div class="error">
    <ul>
      <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <li><?php echo e($error); ?></li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
    </div>
  <?php endif; ?>
  <div class="products">
  <?php $__currentLoopData = $products->products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="product">
    <a href=<?php echo e(url("product/" . $product->products->id)); ?>>
    <img src=<?php echo e(asset("storage/images/" . $product->image)); ?> alt="image of product">
    </a>
    <div class="content">
    <h3 class="name"><?php echo e($product->products->name); ?></h3>
    <p class="description"><?php echo e($product->products->description); ?></p>
    <div class="colorSize">
    <div class="color" style="background-color: <?php echo e($product->colorSize->products_colors->color); ?>"></div>
    <p class="size">Size: <?php echo e($product->colorSize->products_sizes->size); ?></p>
    </div>
    <p class="price"><?php echo e($product->total_price); ?>$</p>
    <form action=<?php echo e(route("user.cart.edit")); ?> method="POST" class="edit">
    <?php echo csrf_field(); ?>
    <?php echo method_field("patch"); ?>
    <input type="number" required hidden name="id" value=<?php echo e($product->id); ?>>
    <div class="quantity">
    <button class="decrease">-</button>
    <input type="number" class="quantityInput" name="newQuantity" max=<?php echo e($product->colorSize->quantity); ?> readonly required value=<?php echo e($product->quantity); ?>>
    <button class="increase">+</button>
    <input type="submit" hidden>
    </div>
    </form>
    <form action=<?php echo e(route("user.cart.delete")); ?> method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field("delete"); ?>
    <input type="number" name="id" required hidden value=<?php echo e($product->id); ?>>
    <input type="submit" class="delete" value="remove">
    </form>
    </div>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
  <?php if(isset($products->products[0])): ?>
    <div class="purchase">
  <p class="total">Subtotal<span>(<?php echo e(count($products->products)); ?>item)</span>: <span class="totalPrice"><?php echo e($products->price); ?>$</span></p>
  <div class="buttons">
    <button class="deleteAll">Empty the cart</button>
    <form action=<?php echo e(route("user.cart.deleteAll")); ?> method="post" class="deleteAllForm">
    <?php echo csrf_field(); ?>
    <?php echo method_field("delete"); ?>
    <p>are you sure?</p>
    <button class="cancel">no</button>
    <input type="submit" value="yes">
    </form>
    <a href=<?php echo e(url("adress")); ?> class="confirm">Confirm purchase</a>
  </div>
  </div>
  <?php endif; ?>
  </div>
  <script src=<?php echo e(asset("js/user/cart.js")); ?>></script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('userSite.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/userSite/cart.blade.php ENDPATH**/ ?>