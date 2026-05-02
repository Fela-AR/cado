

<?php $__env->startSection('content'); ?>
<style>
    /* Premium Visual Card Styling */
    .category-grid {
        display: flex;
        flex-wrap: wrap;
        margin: -10px; /* Adjusting for padding */
    }

    .category-item-wrapper {
        padding: 10px;
        width: 50%; /* 2x2 Grid on Desktop */
    }

    .visual-cat-card {
        position: relative;
        height: 250px; /* Specifications height */
        border-radius: 12px;
        overflow: hidden;
        display: block;
        text-decoration: none !important;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: all 0.4s ease;
    }

    /* Background Image Styling */
    .card-bg-img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        transition: transform 0.6s ease;
        z-index: 1;
    }

    /* Dark Overlay for Text Readability */
    .card-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        top: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.2) 50%, rgba(0,0,0,0) 100%);
        z-index: 2;
    }

    /* Category Title Overlay */
    .card-content {
        position: absolute;
        bottom: 25px;
        left: 25px;
        right: 25px;
        z-index: 3;
    }

    .card-title {
        color: #ffffff;
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 5px;
        text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
    }

    .card-subtitle {
        color: rgba(255,255,255,0.8);
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Hover Effects */
    .visual-cat-card:hover {
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        transform: translateY(-5px);
    }

    .visual-cat-card:hover .card-bg-img {
        transform: scale(1.1);
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .category-item-wrapper {
            width: 100%; /* Full width on Mobile */
        }
        .visual-cat-card {
            height: 200px;
        }
        .card-title {
            font-size: 20px;
        }
    }
</style>

<section class="py-5 bg-white">
    <div class="container">
        <div class="mb-5">
            <h1 class="fw-800 text-dark"><?php echo e(translate('Categories')); ?></h1>
            <div class="h-1px w-50px bg-primary"></div>
        </div>

        <div class="category-grid">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="category-item-wrapper">
                    <a href="<?php echo e(route('products.category', $category->slug)); ?>" class="visual-cat-card">
                        <div class="card-bg-img" style="background-image: url('<?php echo e(uploaded_asset($category->banner)); ?>');"></div>
                        
                        <div class="card-overlay"></div>
                        
                        <div class="card-content">
                            <span class="card-subtitle"><?php echo e(translate('Explore Department')); ?></span>
                            <h2 class="card-title"><?php echo e(translate($category->getTranslation('name'))); ?></h2>
                        </div>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if(count($categories) > 10): ?>
            <div class="text-center mt-5">
                <button class="btn btn-outline-dark px-5 py-3 fw-700 rounded-pill shadow-sm" id="load-more-btn">
                    <?php echo e(translate('LOAD MORE CATEGORIES')); ?>

                </button>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/all_category.blade.php ENDPATH**/ ?>