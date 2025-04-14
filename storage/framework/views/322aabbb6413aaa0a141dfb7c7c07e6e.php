
<?php $__env->startPush("css"); ?>
  <link rel="stylesheet" href=<?php echo e(asset("css/user/products.css")); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection("body"); ?>
<main>
  <aside>
    <?php if(isset($data->categories[0])): ?>
      <h3>sub categories</h3>
      <ul>
        <?php $__currentLoopData = $data->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><a href=<?php echo e(url("products/" . $category->id)); ?>><?php echo e($category->name); ?></a></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
    <?php endif; ?>
  </aside>
  <div class="products">
    <?php $__currentLoopData = $data->products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a class="box" href=<?php echo e(url("product/" . $product->id)); ?>>
      <img src=<?php echo e(asset('storage/images/' . $product->images[0]->image)); ?> alt="product image">
      <div class="content">
      <h3><?php echo e($product->name); ?></h3>
      <p class="description"><?php echo e($product->description); ?></p>
      <div class="price">
        <p style="text-decoration: <?php echo e($product->discount_price !== null ? "line-through" : ""); ?>;"><?php echo e($product->price); ?>$</p>
        <p><?php echo e($product->discount_price); ?></p>
      </div>
      </div>
    </a>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</main>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("userSite.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/userSite/products.blade.php ENDPATH**/ ?>