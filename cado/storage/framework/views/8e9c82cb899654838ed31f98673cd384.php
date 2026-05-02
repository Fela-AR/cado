<?php $__env->startSection('content'); ?>
<!-- Breadcrumb -->
<section class="pt-4 mb-4">
    <div class="container text-center">
        <div class="row">
            <div class="col-lg-6 text-center text-lg-left">
                <h1 class="fw-700 fs-20 fs-md-24 text-dark"><?php echo e(translate('All Categories')); ?></h1>
            </div>
            <div class="col-lg-6">
                <ul class="breadcrumb bg-transparent p-0 justify-content-center justify-content-lg-end">
                    <li class="breadcrumb-item has-transition opacity-60 hov-opacity-100">
                        <a class="text-reset hover:text-blue-700" href="<?php echo e(route('home')); ?>">
                            <?php echo e(translate('Home')); ?>

                        </a>
                    </li>
                    <li class="text-blue-700 fw-600 breadcrumb-item">
                        "<?php echo e(translate('All Categories')); ?>"
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- All Categories -->
<section class="mb-5 pb-3">
    <div class="container">
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="mb-4 bg-white rounded-0 border category-block"
                 style="<?php echo e($key >= 10 ? 'display: none;' : ''); ?>">
                 
                <!-- Category Header -->
                <a href="<?php echo e(route('products.category', $category->slug)); ?>" class="text-dark p-4 d-flex align-items-center hover:text-blue-700">
                    <div class="size-60px overflow-hidden p-1 border mr-3">
                        <img src="<?php echo e(uploaded_asset($category->banner)); ?>" alt="" class="img-fit h-100">
                    </div>
                    <div class="text-reset fs-16 fs-md-20 fw-700 hov-text-blue-700">
                        <?php echo e(translate($category->getTranslation('name'))); ?>

                    </div>
                </a>

                <!-- Subcategories -->
                <div class="px-4 py-2">
                    <div class="row row-cols-xl-5 row-cols-md-3 row-cols-sm-2 row-cols-1 gutters-16">
                        <?php $__currentLoopData = $category->childrenCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child_category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col text-left mb-3">
                                <h6 class="text-dark mb-3">
                                    <a class="text-reset fw-700 fs-14 hover:text-blue-700"
                                       href="<?php echo e(route('products.category', $child_category->slug)); ?>">
                                       <?php echo e(translate($child_category->getTranslation('name'))); ?>

                                    </a>
                                </h6>

                                <!-- Child Subcategories -->
                                <ul class="mb-2 list-unstyled has-transition mh-100 <?php if($child_category->childrenCategories->count() > 5): ?> less <?php endif; ?>">
                                    <?php $__currentLoopData = $child_category->childrenCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $second_level_category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="text-dark mb-2">
                                            <a class="text-reset fw-400 fs-14 hover:text-blue-700 animate-underline"
                                               href="<?php echo e(route('products.category', $second_level_category->slug)); ?>">
                                               <?php echo e(translate($second_level_category->getTranslation('name'))); ?>

                                            </a>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>

                                <?php if($child_category->childrenCategories->count() > 5): ?>
                                    <a href="javascript:void(0)"
                                       class="show-hide-cetegoty text-blue-700 hover:text-blue-700 fs-12 fw-700">
                                       <?php echo e(translate('More')); ?> <i class="las la-angle-down"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

     <?php if(count($categories) > 10): ?>
    <div class="text-center mt-4">
        <button id="load-more-btn"
            class="px-4 py-2 rounded-md bg-blue-700 text-white hover:bg-blue-800 transition">
            <?php echo e(translate('Show More Categories')); ?>

        </button>
        <div id="loading-spinner" class="mt-3" style="display: none;">
            <span class="spinner-border text-blue-700" role="status" style="width: 2rem; height: 2rem;"></span>
        </div>
    </div>
<?php endif; ?>
</div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let visible = 10;
        const step = 10;
        const blocks = document.querySelectorAll('.category-block');
        const button = document.getElementById('load-more-btn');
        const spinner = document.getElementById('loading-spinner');

        button?.addEventListener('click', function () {
            spinner.style.display = 'block';
            button.disabled = true;

            setTimeout(() => {
                let next = visible + step;
                blocks.forEach((block, index) => {
                    if (index < next) {
                        block.style.display = 'block';
                    }
                });
                visible = next;

                spinner.style.display = 'none';
                button.disabled = false;

                if (visible >= blocks.length) {
                    button.style.display = 'none';
                }
            }, 800);
        });

        // Show/hide subcategories
        $(document).on('click', '.show-hide-cetegoty', function () {
            const el = $(this).siblings('ul');
            if (el.hasClass('less')) {
                el.removeClass('less');
                $(this).html('<?php echo e(translate("Less")); ?> <i class="las la-angle-up"></i>');
            } else {
                el.addClass('less');
                $(this).html('<?php echo e(translate("More")); ?> <i class="las la-angle-down"></i>');
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/all_category.blade.php ENDPATH**/ ?>