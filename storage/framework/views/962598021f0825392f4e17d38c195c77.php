
<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href=<?php echo e(asset('css/add&EditProduct.css')); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('body'); ?>
    <div class="editProduct">
        <form action=<?php echo e(route('admin.products.edit.put')); ?> method="post" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('put'); ?>
            <input type="number" required name="id" hidden value=<?php echo e($product->id); ?>>
            <label>category <span>*</span></label>
            <select name="category" required>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($category->id === $product->category_id): ?>
                        <option selected value=<?php echo e($category->id); ?>><?php echo e($category->name); ?></option>
                    <?php else: ?>
                        <option value=<?php echo e($category->id); ?>><?php echo e($category->name); ?></option>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <label>name <span>*</span></label>
            <input type="text" required value=<?php echo e($product->name); ?> name="name" placeholder="name">
            <label>description <span>*</span></label>
            <input type="text" required value=<?php echo e($product->description); ?> name="description" placeholder="description">
            <div class="inputImg">
                <p class="imageP">image <span>*</span></p>
                <div class="images">
                    <div>
                        <label for="image">select</label>
                        <input id="image" type="file" name="images[]" placeholder="image"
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
            <input type="number" step="0.01" min="0.01" required value="<?php echo e($product->price); ?>"" name="price" placeholder="price">
            <label>discount</label>
            <input type="number" step="0.01" min="0.01" value="<?php echo e($product->discount_price); ?>" name="discount" placeholder="discount price">
            <input type="submit" value="Save">
            <a href=<?php echo e(url("dashboard/products/colorsize/$product->id")); ?> class="colorsize">add color</a>
        </form>
    </div>
    <script src=<?php echo e(asset('js/addManyImages.js')); ?>></script>
    <script src=<?php echo e(asset('js/sessionStorage.js')); ?>></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('dashboard.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/dashboard/products/edit.blade.php ENDPATH**/ ?>