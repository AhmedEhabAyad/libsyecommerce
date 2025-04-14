
<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href=<?php echo e(asset('css/colorsSizes.css')); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('body'); ?>
<?php if($errors->any()): ?>
    <div class="error">
        <ul>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>
<?php if(session('success')): ?>
    <div class="successDiv">
        <div class="success"><?php echo e(session('success')); ?></div>
        <div class="opacity"></div>
    </div>
<?php endif; ?>
<div class="colorsSizesDiv">
    <form action=<?php echo e(url("dashboard/products/colorsize/add")); ?> method="POST" class="colorsAndSizes">
            <?php echo csrf_field(); ?>
            <input type="number" required name="id" value=<?php echo e($id); ?> hidden>
            <select name="color" required>
                <option value="null"></option>
                <?php $__currentLoopData = $colors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value=<?php echo e($color["id"]); ?> style="background-color: <?php echo e($color["color"]); ?>"><?php echo e($color["color"]); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__currentLoopData = $sizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="size">
                    <label for="sizes"><?php echo e($size["size"]); ?></label>
                    <input type="checkbox" name="sizes[]" value=<?php echo e($size["id"]); ?>>
                    <input type="number" min="1" name="quantity[]" class="quantity">
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="links">
                <input type="submit" value="save&next">
                <a href=<?php echo e(url("dashboard/products")); ?>>get out</a>
            </div>
    </form>
    <script src=<?php echo e(asset('js/sessionStorage.js')); ?>></script>
    <script src=<?php echo e(asset("js/colorSize.js")); ?>></script>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('dashboard.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/dashboard/products/colorsSizes.blade.php ENDPATH**/ ?>