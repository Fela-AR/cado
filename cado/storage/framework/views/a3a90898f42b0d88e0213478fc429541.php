<?php $__env->startSection('panel_content'); ?>
<style>
    .h-180px { height: 180px; }
    .h-450px { height: 450px; }
    .w-64px { width: 64px; }
    .w-90px { width: 90px; }
    .w-130px { width: 130px; }
    .w-xl-130px { width: 130px; }
    .text-primary { color: #2E294E; }
    .bg-soft-primary { background-color: #f0f0ff; }
    .fs-12 { font-size: 12px; }
    .fs-13 { font-size: 13px; }
    .fs-14 { font-size: 14px; }
    .fs-15 { font-size: 15px; }
    .fs-16 { font-size: 16px; }
    .fs-30 { font-size: 30px; }
    .fw-600 { font-weight: 600; }
    .text-muted { color: #6c757d; }
    .text-light { color: #f8f9fa; }
    .aiz-carousel .carousel-box { padding: 0 5px; }
    .aiz-carousel .carousel-box img { height: 210px; object-fit: cover; }
</style>

<!-- Navbar -->
<header class="bg-white shadow-sm p-4 flex justify-between items-center">
    <h1 class="text-lg font-semibold text-primary"><?php echo e(translate('Dashboard')); ?></h1>
    <a href="#" class="text-sm text-gray-600"><?php echo e(translate('Déconnexion')); ?></a>
</header>

<main class="p-4 space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Total Products Card -->
        <div class="bg-white rounded-lg shadow p-6 text-blue-600">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-box text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-muted"><?php echo e(translate('Products')); ?></p>
                    <h3 class="text-2xl font-semibold">
                        <?php echo e(\App\Models\Product::where('user_id', $authUser->id)->count()); ?>

                    </h3>
                </div>
            </div>
        </div>

        <!-- Rating Card -->
        <div class="bg-white rounded-lg shadow p-6 text-blue">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-star text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-muted"><?php echo e(translate('Rating')); ?></p>
                    <h3 class="text-2xl font-semibold">
                        <?php echo e($authUser->shop?->rating ?? 0); ?>

                    </h3>
                </div>
            </div>
            <div class="mt-4 flex justify-between text-sm">
                <p class="flex items-center text-blue-500">
                    <i class="fas fa-users mr-1"></i> <?php echo e(translate('Followers')); ?> <?php echo e($authUser->shop?->followers()->count() ?? 0); ?>

                </p>
                <p class="flex items-center text-blue-500">
                    <i class="fas fa-user-check mr-1"></i> <?php echo e(translate('Custom Followers')); ?> <?php echo e($authUser->shop?->custom_followers ?? 0); ?>

                </p>
            </div>
        </div>

        <!-- Total Orders Card -->
        <div class="bg-white rounded-lg shadow p-6 text-blue-600">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-shopping-cart text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-muted"><?php echo e(translate('Total Order')); ?></p>
                    <h3 class="text-2xl font-semibold">
                        <?php echo e(\App\Models\Order::where('seller_id', $authUser->id)->where('delivery_status', 'delivered')->count()); ?>

                    </h3>
                </div>
            </div>
        </div>

        <!-- Total Sales Card -->
        <div class="bg-white rounded-lg shadow p-6 text-blue">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-dollar-sign text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-muted"><?php echo e(translate('Total Sales')); ?></p>
                    <h3 class="text-2xl font-semibold">
                        <?php echo e(single_price($total ?? 0)); ?>

                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Sales Stat Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-blue-500"><?php echo e(translate('Sales Stat')); ?></h3>
                <button class="bg-blue-500 text-white px-4 py-2 rounded"><?php echo e(translate('Exporter CSV')); ?></button>
            </div>
            <div class="relative">
                <canvas id="graph-1" height="200"></canvas>
            </div>
            <p class="text-sm text-blue-500 mt-2"><?php echo e(translate('Last 7 Days')); ?></p>
        </div>

        <!-- Sold Amount -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-blue-500"><?php echo e(translate('Sold Amount')); ?></h3>
            <p><?php echo e(translate('Your Sold Amount (Current month)')); ?></p>
            <h3 class="text-2xl font-semibold text-blue-500">
                <?php echo e(single_price($this_month_sold_amount ?? 0)); ?>

            </h3>
            <p class="mt-4 text-blue-500">
                <?php echo e(translate('Last Month')); ?>: <?php echo e(single_price($previous_month_sold_amount ?? 0)); ?>

            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Category Wise Product Count -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-blue-500"><?php echo e(translate('Category wise product count')); ?></h3>
            <hr class="my-2">
            <ul class="list-disc pl-5 space-y-2 text-sm text-blue-500">
                <?php $__currentLoopData = \App\Models\Category::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $cat_products = \App\Models\Product::where('user_id', $authUser->id)->where('category_id', $category->id)->count();
                    ?>
                    <?php if($cat_products > 0): ?>
                        <li class="flex justify-between">
                            <?php echo e($category->getTranslation('name')); ?>

                            <span><?php echo e($cat_products); ?></span>
                        </li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>

        <!-- Orders -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-blue-500"><?php echo e(translate('Orders')); ?></h3>
            <p class="text-sm text-muted"><?php echo e(translate('This Month')); ?></p>
            <div class="space-y-4 mt-4">
                <div class="flex items-center">
                    <div class="p-2 rounded-full bg-blue-100 text-blue-600 mr-3">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div>
                        <p class="font-medium"><?php echo e(translate('New Order')); ?></p>
                        <h3 class="text-2xl text-blue-500"><?php echo e($this_month_pending_orders); ?></h3>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="p-2 rounded-full bg-yellow-100 text-yellow-600 mr-3">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div>
                        <p class="font-medium"><?php echo e(translate('Cancelled')); ?></p>
                        <h3 class="text-2xl text-blue-500"><?php echo e($this_month_cancelled_orders); ?></h3>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="p-2 rounded-full bg-green-100 text-green-600 mr-3">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div>
                        <p class="font-medium"><?php echo e(translate('On Delivery')); ?></p>
                        <h3 class="text-2xl text-blue-500"><?php echo e($this_month_on_the_way_orders); ?></h3>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="p-2 rounded-full bg-purple-100 text-purple-600 mr-3">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="font-medium"><?php echo e(translate('Delivered')); ?></p>
                        <h3 class="text-2xl text-blue-500"><?php echo e($this_month_delivered_orders); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Purchased Package -->
        <?php if(addon_is_activated('seller_subscription')): ?>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-blue-500"><?php echo e(translate('Purchased Package')); ?></h3>
                <?php if($authUser->shop?->seller_package): ?>
                    <div class="flex items-center mt-4">
                        <div class="w-16">
                            <img src="<?php echo e(uploaded_asset($authUser->shop->seller_package->logo)); ?>" class="w-64px rounded">
                        </div>
                        <div class="ml-4">
                            <p class="font-medium text-blue-500"><?php echo e(translate('Current Package')); ?>: <?php echo e($authUser->shop->seller_package->name); ?></p>
                            <p class="text-sm text-gray-500"><?php echo e(translate('Product Upload Limit')); ?>: <?php echo e($authUser->shop->product_upload_limit); ?> <?php echo e(translate('Times')); ?></p>
                            <?php if(addon_is_activated('preorder')): ?>
                                <p class="text-sm text-gray-500"><?php echo e(translate('Preorder Product Upload Limit')); ?>: <?php echo e($authUser->shop->preorder_product_upload_limit); ?> <?php echo e(translate('Times')); ?></p>
                            <?php endif; ?>
                            <p class="text-sm text-gray-500"><?php echo e(translate('Package Expires at')); ?>: <?php echo e($authUser->shop->package_invalid_at); ?></p>
                            <a href="<?php echo e(route('seller.seller_packages_list')); ?>" class="mt-2 inline-block px-4 py-2 bg-blue-600 text-white rounded"><?php echo e(translate('Upgrade Package')); ?></a>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="font-medium text-blue-500"><?php echo e(translate('Package Not Found')); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Verification Status -->
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <?php if($authUser->shop?->verification_status == 0): ?>
                <div class="my-4">
                    <img src="<?php echo e(static_asset('assets/img/non_verified.png')); ?>" alt="" class="w-90px mx-auto">
                    <a href="<?php echo e(route('seller.shop.verify')); ?>" class="mt-2 inline-block px-4 py-2 bg-blue-500 text-white rounded"><?php echo e(translate('Verify Now')); ?></a>
                </div>
            <?php else: ?>
                <div class="my-4">
                    <img src="<?php echo e(static_asset('assets/img/verified.png')); ?>" alt="" class="w-90px mx-auto">
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-6">
        <!-- Money Withdraw -->
        <a href="<?php echo e(route('seller.money_withdraw_requests.index')); ?>" class="bg-blue-500 rounded-lg shadow p-4  text-center h-180px flex items-center justify-center">
            <div>
                <div class="fs-16 fw-600 text-white"><?php echo e(translate('Money Withdraw')); ?></div>
                <div class="m-3">
                    <svg width="48" height="48" viewBox="0 0 48 48">
                        <path d="M24,28.5A1.538,1.538,0,0,1,25.5,30v6a1.5,1.5,0,0,1-3,0V30A1.538,1.538,0,0,1,24,28.5" fill="#FFFFFF" />
                        <path d="M36,21H33V43.5A1.538,1.538,0,0,1,31.5,45h-15A1.538,1.538,0,0,1,15,43.5V21H12V43.5A4.481,4.481,0,0,0,16.5,48h15A4.481,4.481,0,0,0,36,43.5Z" fill="#FFFFFF" />
                        <path d="M43.5,0H4.5A4.481,4.481,0,0,0,0,4.5v9A4.481,4.481,0,0,0,4.5,18h39A4.481,4.481,0,0,0,48,13.5v-9A4.481,4.481,0,0,0,43.5,0M45,13.5A1.538,1.538,0,0,1,43.5,15H4.5A1.538,1.538,0,0,1,3,13.5v-9A1.538,1.538,0,0,1,4.5,3h39A1.538,1.538,0,0,1,45,4.5Z" fill="#FFFFFF" />
                        <path d="M28.5,21h-9a4.5,4.5,0,0,0,9,0" fill="#FFFFFF" />
                    </svg>
                </div>
            </div>
        </a>

        <!-- Add New Product -->
        <a href="<?php echo e(route('seller.products')); ?>" class="bg-blue-500 rounded-lg shadow p-4 text-center h-180px flex items-center justify-center">
            <div>
                <div class="fs-16 fw-600 text-white"><?php echo e(translate('Add New Product')); ?></div>
                <div class="m-3">
                    <svg width="48" height="48" viewBox="0 0 48 48">
                        <rect width="2" height="48" rx="1" transform="translate(1307 875)" fill="#FFFFFF" />
                        <rect width="2" height="48" rx="1" transform="translate(1332 898) rotate(90)" fill="#FFFFFF" />
                    </svg>
                </div>
            </div>
        </a>

        <!-- Shop Settings -->
        <div class="bg-blue-500 rounded-lg shadow p-4 text-center h-180px flex items-center justify-center">
            <div>
                <div class="fs-16 fw-600 text-white"><?php echo e(translate('Shop Settings')); ?></div>
                <div class="m-3">
                    <svg width="32" height="32" viewBox="0 0 32 32">
                        <path d="M2,25.723a1,1,0,0,0,.629.928L16,32l3.361-1.344a.5.5,0,0,0-.186-.965.491.491,0,0,0-.185.036L16,30.923l-13-5.2v-11.6a4.428,4.428,0,0,1-1-.2Z" fill="#FFFFFF" />
                        <path d="M19.681,24.189a.5.5,0,0,0-.5-.5.493.493,0,0,0-.186.036l-3,1.2L7.432,21.5a.5.5,0,0,0-.65.278.512.512,0,0,0-.035.186.5.5,0,0,0,.314.464L16,26l3.367-1.347a.5.5,0,0,0,.314-.464" fill="#FFFFFF" />
                        <path d="M31.5,25.126h-.087a1.368,1.368,0,0,1-.967-2.336l.061-.061a.5.5,0,0,0,0-.707l-.265-.265-.264-.264a.5.5,0,0,0-.707,0l-.061.06a1.368,1.368,0,0,1-2.336-.967V20.5a.5.5,0,0,0-.5-.5h-.748a.5.5,0,0,0-.5.5v.086a1.368,1.368,0,0,1-2.336.967l-.061-.06a.5.5,0,0,0-.707,0l-.265.264-.265.265a.5.5,0,0,0,0,.707l.061.061a1.368,1.368,0,0,1-.967,2.336H20.5a.5.5,0,0,0-.5.5v.748a.5.5,0,0,0,.5.5h.086a1.368,1.368,0,0,1,.967,2.336l-.061.061a.5.5,0,0,0,0,.707l.265.264.265.265a.5.5,0,0,0,.707,0l.061-.061a1.368,1.368,0,0,1,2.336.968V31.5a.5.5,0,0,0,.5.5h.748a.5.5,0,0,0,.5-.5v-.086a1.368,1.368,0,0,1,2.336-.968l.061.061a.5.5,0,0,0,.707,0l.264-.265.265-.264a.5.5,0,0,0,0-.707l-.061-.061a1.368,1.368,0,0,1,.967-2.336H31.5a.5.5,0,0,0,.5-.5v-.748a.5.5,0,0,0-.5-.5M29.171,29a2.373,2.373,0,0,0,.118.285,2.368,2.368,0,0,0-3.171,1.078,2.22,2.22,0,0,0-.118.285,2.369,2.369,0,0,0-3-1.481,2.516,2.516,0,0,0-.285.118A2.367,2.367,0,0,0,21.348,26a2.369,2.369,0,0,0,1.48-3,2.344,2.344,0,0,0-.118-.285,2.37,2.37,0,0,0,3.172-1.077A2.516,2.516,0,0,0,26,21.348a2.367,2.367,0,0,0,3,1.48,2.28,2.28,0,0,0,.285-.118,2.37,2.37,0,0,0,1.077,3.172,2.457,2.457,0,0,0,.286.118,2.367,2.367,0,0,0-1.481,3" fill="#FFFFFF" />
                        <path d="M27.5,26A1.5,1.5,0,1,0,26,27.5,1.5,1.5,0,0,0,27.5,26" fill="#FFFFFF" />
                        <path d="M16,0A46.43,46.43,0,0,1,0,8.4v2a3.451,3.451,0,0,0,5.333,2.133,3.452,3.452,0,0,0,5.333,2.134A3.453,3.453,0,0,0,16,16.8a3.451,3.451,0,0,0,5.333-2.133,3.451,3.451,0,0,0,5.333-2.134A3.454,3.454,0,0,0,32,10.4v-2A46.421,46.421,0,0,1,16,0M31.021,10.194a2.452,2.452,0,0,1-3.788,1.515,1,1,0,0,0-1.545.618A2.453,2.453,0,0,1,21.9,13.843a1,1,0,0,0-1.545.618A2.451,2.451,0,0,1,16,15.434a2.452,2.452,0,0,1-4.355-.973,1,1,0,0,0-1.545-.618,2.454,2.454,0,0,1-3.789-1.516,1,1,0,0,0-1.184-.772,1.015,1.015,0,0,0-.361.154A2.451,2.451,0,0,1,.978,10.194V9.148A47.458,47.458,0,0,0,16,1.277,47.442,47.442,0,0,0,31.021,9.148Z" fill="#FFFFFF" />
                    </svg>
                </div>
                <a href="<?php echo e(route('seller.shop.index')); ?>" class="btn bg-blue-600 text-white mt-2"><?php echo e(translate('Go to setting')); ?></a>
            </div>
        </div>

        <!-- Payment Settings -->
        <div class="bg-blue-500 rounded-lg shadow p-4 text-center h-180px flex items-center justify-center">
            <div>
                <div class="fs-16 fw-600 text-white"><?php echo e(translate('Payment Settings')); ?></div>
                <div class="m-3">
                    <svg width="32" height="32" viewBox="0 0 32 32">
                        <path d="M96.2,30.593a.5.5,0,0,1,.314-.464L103.6,27.3a.484.484,0,0,1,.185-.036.5.5,0,0,1,.185.965l-7.087,2.831a.5.5,0,0,1-.686-.464" fill="#FFFFFF" />
                        <path d="M96.2,33.537a.5.5,0,0,1,.314-.464l4.615-1.844a.493.493,0,0,1,.186-.036.5.5,0,0,1,.186.964L96.887,34a.5.5,0,0,1-.686-.464" fill="#FFFFFF" />
                        <path d="M117.171,10a2.017,2.017,0,0,0-.744.143L94.205,19.021a2,2,0,0,0-1.259,1.857V40a2,2,0,0,0,2.746,1.857l15.795-6.31a.5.5,0,1,0-.372-.929L95.32,40.928a.985.985,0,0,1-.372.072,1,1,0,0,1-1-1V28.7l24.225-9.679v8.306a.5.5,0,0,0,1,0V12a2,2,0,0,0-2-2m1,5.82L93.947,25.5v-4.62a1,1,0,0,1,.63-.928L116.8,11.071a1,1,0,0,1,1.373.929Z" fill="#FFFFFF" />
                        <path d="M123.686,32.181,115.1,28.752a4.007,4.007,0,0,0-7.193-1.8l2.671,1.067a1,1,0,1,1-.744,1.857l-2.671-1.067a4.005,4.005,0,0,0,6.449,3.654L122.2,35.9a2,2,0,1,0,1.487-3.714m.186,2.228a1,1,0,0,1-1.3.557L113.4,31.3a3.006,3.006,0,0,1-5.08-.952l1.149.459a2,2,0,1,0,1.488-3.714l-1.149-.459a3,3,0,0,1,4.336,2.809l9.173,3.665a1,1,0,0,1,.558,1.3" fill="#FFFFFF" />
                    </svg>
                </div>
                <a href="<?php echo e(route('seller.profile.index')); ?>" class="btn bg-blue-600 text-white mt-2"><?php echo e(translate('Configure Now')); ?></a>
            </div>
        </div>
    </div>

    <!-- Top 12 Products -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-blue-500"><?php echo e(translate('Top 12 Products')); ?></h3>
        <div class="aiz-carousel gutters-10 half-outside-arrow mt-4" data-items="6" data-xl-items="5" data-lg-items="4" data-md-items="3" data-sm-items="2" data-arrows="true">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="carousel-box">
                    <div class="border border-light rounded shadow-sm hover:shadow-md transition-all bg-white p-2">
                        <a href="<?php echo e(route('product', $product->slug)); ?>" class="block">
                            <img class="img-fit mx-auto h-210px lazyload" src="<?php echo e(static_asset('assets/img/placeholder.jpg')); ?>" data-src="<?php echo e(uploaded_asset($product->thumbnail_img)); ?>" alt="<?php echo e($product->getTranslation('name')); ?>" onerror="this.onerror=null;this.src='<?php echo e(static_asset('assets/img/placeholder.jpg')); ?>';">
                        </a>
                        <div class="p-2 text-left">
                            <div class="text-sm">
                                <?php if(home_base_price($product) != home_discounted_base_price($product)): ?>
                                    <del class="opacity-50 mr-1"><?php echo e(home_base_price($product)); ?></del>
                                <?php endif; ?>
                                <span class="font-bold text-blue-500"><?php echo e(home_discounted_base_price($product)); ?></span>
                            </div>
                            <div class="rating rating-sm mt-1">
                                <?php echo e(renderStarRating($product->rating)); ?>

                            </div>
                            <h3 class="font-semibold text-sm text-truncate-2 lh-1-4 mb-0">
                                <a href="<?php echo e(route('product', $product->slug)); ?>" class="text-reset"><?php echo e($product->getTranslation('name')); ?></a>
                            </h3>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</main>



<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AIZ.plugins.chart('#graph-1', {
            type: 'bar',
            data: {
                labels: [
                    <?php $__currentLoopData = $last_7_days_sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date => $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        '<?php echo e($date); ?>',
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                ],
                datasets: [{
                    label: 'Sales ($)',
                    data: [
                        <?php $__currentLoopData = $last_7_days_sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date => $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            '<?php echo e($sale); ?>',
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    ],
                    backgroundColor: ['#2E294E', '#2E294E', '#2E294E', '#2E294E', '#2E294E', '#2E294E', '#2E294E'],
                    borderColor: ['#2E294E', '#2E294E', '#2E294E', '#2E294E', '#2E294E', '#2E294E', '#2E294E'],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        gridLines: {
                            color: '#E0E0E0',
                            zeroLineColor: '#E0E0E0'
                        },
                        ticks: {
                            fontColor: "#AFAFAF",
                            fontFamily: 'Roboto',
                            fontSize: 10,
                            beginAtZero: true
                        },
                    }],
                    xAxes: [{
                        gridLines: {
                            display: false
                        },
                        ticks: {
                            fontColor: "#AFAFAF",
                            fontFamily: 'Roboto',
                            fontSize: 10
                        },
                        barThickness: 7,
                        barPercentage: .5,
                        categoryPercentage: .5,
                    }],
                },
                legend: {
                    display: false
                }
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('seller.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/seller/dashboard.blade.php ENDPATH**/ ?>