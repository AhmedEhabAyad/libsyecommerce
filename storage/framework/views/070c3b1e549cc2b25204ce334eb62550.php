<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="description" content=<?php echo e($setting->description); ?>>
  <link rel="stylesheet" href=<?php echo e(asset("css/user/layout.css")); ?>>
  <?php echo $__env->yieldPushContent("css"); ?>
  <title><?php echo e($setting->name); ?></title>
  <link rel="icon" href=<?php echo e(asset($setting->logo)); ?>>
</head>
<body>
  <div class="top">
    <h1><a href=<?php echo e(route("user.home")); ?>>Libsy</a></h1>
    <ul class="links">
      <li><a href=<?php echo e(url("cart")); ?>><img src="https://img.icons8.com/ios-glyphs/50/FFFFFF/shopping-cart.png" alt="shopping cart"/></a></li>
      <li><a href=<?php echo e(url("user")); ?>><img src="https://img.icons8.com/forma-regular-filled/24/FFFFFF/guest-male.png" alt="account"/></a></li>
      <li><a href=<?php echo e(url("order")); ?>>My Orders</a></li>
    </ul>
  </div>
  <section>
    <?php echo $__env->yieldContent('body'); ?>
  </section>
</body>
</html><?php /**PATH C:\xampp\htdocs\first-project\resources\views/userSite/layout.blade.php ENDPATH**/ ?>