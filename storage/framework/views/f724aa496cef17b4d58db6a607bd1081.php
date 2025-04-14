<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href=<?php echo e(asset('css/setting.css')); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('body'); ?>
    <div class="settings">
        <?php if($errors->any()): ?>
            <div class="messagecd">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php if(session('success')): ?>
            <div class="message">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <h2>website Setting</h2>
        <form action=<?php echo e(Route('admin.settings.Post')); ?> method="POST" enctype="multipart/form-data">
            <?php echo method_field('put'); ?>
            <?php echo csrf_field(); ?>
            <input type="text" required name="name" placeholder="name of website" value=<?php echo e($setting->name); ?>>
            <textarea name="description" required placeholder="description" cols="30" rows="10"><?php echo e($setting->description); ?></textarea>
            <label for="logo">choose logo +</label>
            <input type="file" id="logo" name="logo" placeholder="logo" value=<?php echo e($setting->logo); ?>

                accept=".jpeg, .png, .jpg, .gif, .svg">
            <img src=<?php echo e((asset($setting->logo))); ?> alt="choosen logo" class="imgView">
            <input type="number" required name="id" hidden value=<?php echo e($setting->id); ?>>
            <input type="submit" value="save">
        </form>
    </div>
    <script src=<?php echo e(asset('js/image.js')); ?>></script>
    <script src=<?php echo e(asset('js/sessionStorage.js')); ?>></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('dashboard.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/dashboard/setting.blade.php ENDPATH**/ ?>