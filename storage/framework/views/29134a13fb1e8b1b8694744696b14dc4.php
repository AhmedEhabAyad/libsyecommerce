
<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href=<?php echo e(asset('css/sizes.css')); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('body'); ?>
    <div class="sizes">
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
        <form action=<?php echo e(url('dashboard/sizes/add')); ?> method="POST" class="add">
            <?php echo csrf_field(); ?>
            <input type="text" required placeholder="size" name="size">
            <input type="submit" value="save">
        </form>
        <div class="content">
            <?php $__currentLoopData = $sizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="box">
                    <p><?php echo e($size['size']); ?></p>
                    <form action=<?php echo e(url('dashboard/sizes/delete')); ?> method="POST">
                        <?php echo method_field('delete'); ?>
                        <?php echo csrf_field(); ?>
                        <input type="number" required name="id" value=<?php echo e($size['id']); ?> hidden>
                        <input type="submit" value="delete">
                    </form>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <script>
        // success message
        let success = document.querySelector(".successDiv");
        if (success) {
            setTimeout(() => {
                success.remove();
            }, 1500);
        }
    </script>
    <script src=<?php echo e(asset('js/sessionStorage.js')); ?>></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('dashboard.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/dashboard/sizes.blade.php ENDPATH**/ ?>