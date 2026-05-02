

<?php $__env->startSection('content'); ?>
    <!-- Breadcrumb -->
    <section class="mb-4 pt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 text-lg-left text-center">
                    <h1 class="fw-700 fs-20 fs-md-24 text-dark"><?php echo e(translate('All Brands')); ?></h1>
                </div>
                <div class="col-lg-6">
                    <ul class="breadcrumb justify-content-center justify-content-lg-end bg-transparent p-0">
                        <li class="breadcrumb-item has-transition opacity-60 hov-opacity-100">
                            <a class="text-reset" href="<?php echo e(route('home')); ?>"><?php echo e(translate_text('Home')); ?></a>
                        </li>
                        <li class="text-dark fw-600 breadcrumb-item">
                            "<?php echo e(translate('All Brands')); ?>"
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- All Brands -->
    <section class="mb-4">
        <div class="container">
            <div class="bg-white px-3 pt-3">
                <div class="row row-cols-xxl-6 row-cols-xl-6 row-cols-lg-4 row-cols-md-4 row-cols-3 gutters-16 border-top border-left">
                    <?php $index = 0; ?>
                    <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col text-center border-right border-bottom hov-scale-img has-transition hov-shadow-out z-1 brand-item"
                             data-index="<?php echo e($index); ?>"
                             style="<?php echo e($index >= 12 ? 'display: none;' : ''); ?>">
                            <a href="<?php echo e(route('products.brand', $brand->slug)); ?>" class="d-block p-sm-3">
                                <img src="<?php echo e(uploaded_asset($brand->logo)); ?>" class="lazyload h-md-100px mx-auto has-transition p-2 p-sm-4 mw-100"
                                    alt="<?php echo e($brand->getTranslation('name')); ?>">
                                <p class="text-center text-dark fs-14 fw-700 mt-2 brand-name"
                                   data-text="<?php echo e($brand->getTranslation('name')); ?>">
                                   Loading...
                                </p>
                            </a>
                        </div>
                        <?php $index++; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <?php if(count($brands) > 12): ?>
                    <div class="text-center mt-4">
                        <button id="show-more-btn" class="btn btn-primary px-4 py-2">
                            <?php echo e(translate('Show More')); ?>

                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const showMoreBtn = document.getElementById('show-more-btn');
        const step = 10;
        let visibleCount = 12;
        const items = document.querySelectorAll('.brand-item');

        // Function to translate visible brand names
        function translateVisibleBrands(start, end) {
            const brandNames = [];
            const brandElements = [];

            items.forEach((item, index) => {
                if (index >= start && index < end) {
                    const p = item.querySelector('.brand-name');
                    if (p && p.dataset.text) {
                        brandNames.push(p.dataset.text);
                        brandElements.push(p);
                    }
                }
            });

            if (brandNames.length > 0) {
                fetch(`/translate-batch`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({ texts: brandNames })
                })
                .then(res => res.json())
                .then(data => {
                    data.translations.forEach((translatedText, i) => {
                        brandElements[i].innerText = translatedText;
                    });
                })
                .catch(() => {
                    brandElements.forEach((el, i) => el.innerText = brandNames[i]);
                });
            }
        }

        // Translate first 12 brands on load
        translateVisibleBrands(0, visibleCount);

        showMoreBtn?.addEventListener('click', function () {
            let nextVisible = visibleCount + step;

            items.forEach((item, index) => {
                if (index < nextVisible) {
                    item.style.display = 'block';
                }
            });

            // Translate new visible ones
            translateVisibleBrands(visibleCount, nextVisible);
            visibleCount = nextVisible;

            if (visibleCount >= items.length) {
                showMoreBtn.style.display = 'none';
            }
        });
    });
</script>


<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/all_brand.blade.php ENDPATH**/ ?>