
<?php $__env->startPush('css'); ?>
  <link rel="stylesheet" href=<?php echo e(asset("css/user/orders.css")); ?>>
    <link rel="stylesheet" href=<?php echo e(asset("css/paginate.css")); ?> />
<?php $__env->stopPush(); ?>
<?php $__env->startSection("body"); ?>
    <div class="orders">
    <header>
    <ul>
    <li>status</li>
    <li>number of products</li>
    <li>price</li>
    <li>adress</li>
    <li>order at</li>
    </ul>
    </header>
    <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <ul class="box">
    <li><?php echo e($order->status); ?></li>
    <li><?php echo e($order->num_of_products); ?></li>
    <li><?php echo e($order->total_price); ?></li>
    <li><?php echo e($order->adress->full_adress); ?>, <?php echo e($order->adress->unit_number); ?></li>
    <li><?php echo e($order->created_at->toDateString()); ?></li>
    </ul>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if($orders->lastPage() !== 1): ?>
    <div class="paginate">
    <?php if(!$orders->onFirstPage()): ?>
    <a href=<?php echo e($orders->previousPageUrl()); ?> class="previous">Previous</a>
    <?php endif; ?>
    <div class="pages">
    <?php $__currentLoopData = $orders->getUrlRange(1, $orders->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e($url); ?>" class="<?php echo e($page == $orders->currentPage() ? 'active' : ''); ?>">
    <?php echo e($page); ?>

    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($orders->hasMorePages()): ?>
    <a href=<?php echo e($orders->nextPageUrl()); ?> class="previous">next</a>
    <?php endif; ?>
    </div>
    <?php endif; ?>
    </div>
    <a href=<?php echo e(route("user.order.notpaid")); ?>>orders not paid</a>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("userSite.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/userSite/orders.blade.php ENDPATH**/ ?>