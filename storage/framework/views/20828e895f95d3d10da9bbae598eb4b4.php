
<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href=<?php echo e(asset('css/products.css')); ?>>
    <link rel="stylesheet" href=<?php echo e(asset('css/paginate.css')); ?>>
    <link rel="stylesheet" href=<?php echo e(asset('css/succesMessage.css')); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('body'); ?>
    <div class="products">
        <?php if(session('success')): ?>
            <div class="successDiv">
                <div class="success"><?php echo e(session('success')); ?></div>
                <div class="opacity"></div>
            </div>
        <?php endif; ?>
        <header>
            <h2>Products</h2>
            <a href=<?php echo e(url('dashboard/products/add')); ?>>add +</a>
        </header>
        <div class="content">
            <div class="productsHead">
                <h3>category</h3>
                <h3>name</h3>
                <h3>description</h3>
                <h3 class="img">image</h3>
                <h3>price</h3>
                <h3 class="discount">discount price</h3>
                <h3></h3>
            </div>
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="box">
                    <h3><?php echo e($product->category->name); ?></h3>
                    <h4><?php echo e($product->name); ?></h4>
                    <p class="description"><?php echo e($product->description); ?></p>
                    <img src=<?php echo e(asset('storage/images/' . $product->images[0]->image)); ?> alt="">
                    <p><?php echo e($product->price); ?></p>
                    <p><?php echo e($product->discount_price); ?></p>
                    <div class="buttons">
                        <button class="deleteButton">delete</button>
                        <div class="deleteDiv">
                            <p>are you sure for delete this product</p>
                            <button>No</button>
                            <form action=<?php echo e(Route('admin.products.delete', ['id' => $product->id])); ?> method="post">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field("delete"); ?>
                                <input type="submit" value="delete" class="delete">
                            </form>
                        </div>
                        <a class="edit" href=<?php echo e(Route('admin.products.edit.get', ['id' => $product->id])); ?>>edit</a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php if($products->lastPage() !== 1): ?>
        <div class="paginate">
            <?php if(!$products->onFirstPage()): ?>
                <a href=<?php echo e($products->previousPageUrl()); ?> class="previous">Previous</a>
            <?php endif; ?>
            <div class="pages">
                <?php $__currentLoopData = $products->getUrlRange(1, $products->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($url); ?>" class="<?php echo e($page == $products->currentPage() ? 'active' : ''); ?>">
                        <?php echo e($page); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php if($products->hasMorePages()): ?>
                <a href=<?php echo e($products->nextPageUrl()); ?> class="previous">next</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
    <script src=<?php echo e(asset('js/products.js')); ?>></script>
    <script src=<?php echo e(asset('js/succesMessage.js')); ?>></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('dashboard.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/dashboard/products/products.blade.php ENDPATH**/ ?>