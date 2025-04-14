
<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href=<?php echo e(asset('css/add&EditProduct.css')); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('body'); ?>
    <div class="addProduct">
        <?php if($errors->any()): ?>
            <div class="error">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
        <form action=<?php echo e(route('admin.products.add.post')); ?> method="post" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <label>category <span>*</span></label>
            <select name="category_id" required>
                <option value=""></option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value=<?php echo e($category->id); ?>><?php echo e($category->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <label>name <span>*</span></label>
            <input type="text" required name="name" placeholder="name">
            <label>description <span>*</span></label>
            <input type="text" required name="description" placeholder="description">
            <div class="inputImg">
                <p class="imageP">image <span>*</span></p>
                <div class="images">
                    <div>
                        <label for="image">select</label>
                        <input id="image" required type="file" name="images[]" placeholder="image"
                            accept=".jpeg, .png, .jpg, .gif, .svg">
                        <div class="previewPhoto">
                            <img class="imgView" src="" alt="selected image" />
                            <button class="deleteImg">delete</button>
                        </div>
                    </div>
                </div>
                <button class="addImg">+</button>
            </div>
            <label>price <span>*</span></label>
            <input type="number" step="0.01" min="0.01" required name="price" placeholder="price">
            <label>discount</label>
            <input type="number" step="0.01" min="0.01" name="discount_price" placeholder="discount price">
            <input type="submit" value="next">
        </form>
    </div>
    <script src=<?php echo e(asset('js/addManyImages.js')); ?>></script>
    <script src=<?php echo e(asset('js/sessionStorage.js')); ?>></script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('dashboard.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/dashboard/products/add.blade.php ENDPATH**/ ?>