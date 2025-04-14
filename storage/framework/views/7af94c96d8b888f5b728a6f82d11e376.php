
<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href=<?php echo e(asset('css/colors.css')); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('body'); ?>
    <div class="colors">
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
        <form action=<?php echo e(url('dashboard/colors/add')); ?> method="POST" class="add">
            <?php echo csrf_field(); ?>
            <input type="color" required name="color">
            <input type="submit" value="add">
        </form>
        <div class="colorsParent">
            <?php $__currentLoopData = $colors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="box">
                    <div style="background-color: <?php echo e($color['color']); ?>"></div>
                    <form action=<?php echo e(url('dashboard/colors/delete')); ?> method="POST">
                        <?php echo method_field('delete'); ?>
                        <?php echo csrf_field(); ?>
                        <input type="number" required name="id" value=<?php echo e($color['id']); ?> hidden>
                        <input type="submit" value="delete">
                    </form>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <script src=<?php echo e(asset('js/colors.js')); ?>></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('dashboard.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/dashboard/colors.blade.php ENDPATH**/ ?>