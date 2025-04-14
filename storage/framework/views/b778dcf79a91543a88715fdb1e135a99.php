<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href=<?php echo e(asset('css/categories.css')); ?>>
    <link rel="stylesheet" href=<?php echo e(asset('css/paginate.css')); ?>>
    <link rel="stylesheet" href=<?php echo e(asset('css/succesMessage.css')); ?>>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('body'); ?>
    <div class="categories">
        <?php if(session('success')): ?>
            <div class="successDiv">
                <div class="success"><?php echo e(session('success')); ?></div>
                <div class="opacity"></div>
            </div>
        <?php endif; ?>
        <header>
            <h2>Categories</h2>
            <button class="add">add new category <span>+</span></button>
            <div class="addCategory">
                <button class="close">X</button>
                <form action=<?php echo e(url('dashboard/category/add')); ?> method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <label for="name">choose name *</label>
                    <input type="text" required name="name" placeholder="name">
                    <p>choose image *</p>
                    <label for="image">add +</label>
                    <input type="file" required id="image" name="image" accept=".jpeg, .png, .jpg, .gif, .svg">
                    <img src="" alt="choosen img" class="imgView">
                    <label for="parent_id">choose section</label>
                    <select name="parent_id">
                        <option value="" class="main">- main section</option>
                        <?php $__currentLoopData = $parents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value=<?php echo e($parent->id); ?>>- <?php echo e($parent->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <input type="submit" value="Save" class="save">
                </form>
            </div>
        </header>
        <?php if($errors->any()): ?>
            <div class="error">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
        <div class="content">
            <div class="categoryHead">
                <h3>name</h3>
                <h3>image</h3>
                <h3></h3>
            </div>
            <?php $__currentLoopData = $all; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="category">
                    <h3><?php echo e($category->name); ?></h3>
                    <img src=<?php echo e(asset('storage/images/' . $category->image)); ?> />
                    <div class="buttons">
                        <button class="delete" id=<?php echo e($category->id); ?>>Delete</button>
                        <div class="deleteForm">
                            <form method="post" action=<?php echo e(Route('admin.category.delete')); ?>>
                                <?php echo method_field('delete'); ?>
                                <?php echo csrf_field(); ?>
                                <input type="hidden" required name="id" value=<?php echo e($category->id); ?>>
                                <p class="deletePara">are you sure for delete <span><?php echo e($category->name); ?></span> this will delete all related categories and products</p>
                                <button class="cancel" id=<?php echo e($category->id); ?>>Cancel</button>
                                <input type="submit" value="Yes">
                            </form>
                        </div>
                        <a class="edit" href=<?php echo e(Route('admin.category.edit.index', ['id' => $category->id])); ?>>Edit</a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php if($all->lastPage() !== 1): ?>
        <div class="paginate">
            <?php if(!$all->onFirstPage()): ?>
                <a href=<?php echo e($all->previousPageUrl()); ?> class="previous">Previous</a>
            <?php endif; ?>
            <div class="pages">
                <?php $__currentLoopData = $all->getUrlRange(1, $all->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($url); ?>" class="<?php echo e($page == $all->currentPage() ? 'active' : ''); ?>">
                        <?php echo e($page); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php if($all->hasMorePages()): ?>
                <a href=<?php echo e($all->nextPageUrl()); ?> class="previous">next</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
    <script src=<?php echo e(asset('js/category.js')); ?>></script>
    <script src=<?php echo e(asset('js/image.js')); ?>></script>
    <script src=<?php echo e(asset('js/sessionStorage.js')); ?>></script>
    <script src=<?php echo e(asset('js/succesMessage.js')); ?>></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('dashboard.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\first-project\resources\views/dashboard/category.blade.php ENDPATH**/ ?>