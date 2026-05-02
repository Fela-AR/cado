<?php $__env->startSection('content'); ?>
<div class="bg-gray-100 py-6">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            <!-- Sidebar Filters -->
            <aside class="lg:col-span-1 space-y-6">
                <!-- Categories -->
                <div class="bg-white rounded-xl shadow p-4">
                    <h3 class="text-lg font-semibold mb-3"><?php echo e(translate('Categories')); ?></h3>
                    <ul class="space-y-2">
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a href="<?php echo e(route('products.category', $category->slug)); ?>"
                                   class="block text-gray-600 hover:text-primary">
                                    <?php echo e($category->getTranslation('name')); ?>

                                </a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>

                <!-- Price Filter -->
                <div class="bg-white rounded-xl shadow p-4">
                    <h3 class="text-lg font-semibold mb-3"><?php echo e(translate('Filter by price')); ?></h3>
                    <form action="<?php echo e(route('search')); ?>" method="GET" class="space-y-3">
                        <input type="number" name="min_price" placeholder="<?php echo e(translate('Min')); ?>"
                               class="w-full border rounded-lg px-3 py-2">
                        <input type="number" name="max_price" placeholder="<?php echo e(translate('Max')); ?>"
                               class="w-full border rounded-lg px-3 py-2">
                        <button type="submit"
                                class="w-full bg-primary text-white py-2 rounded-lg hover:bg-primary-dark">
                            <?php echo e(translate('Apply')); ?>

                        </button>
                    </form>
                </div>

                <!-- Condition Filter -->
                <div class="bg-white rounded-xl shadow p-4">
                    <h3 class="text-lg font-semibold mb-3"><?php echo e(translate('Condition')); ?></h3>
                    <ul class="space-y-2">
                        <li><a href="<?php echo e(request()->fullUrlWithQuery(['condition' => 'new'])); ?>"
                               class="text-gray-600 hover:text-primary"><?php echo e(translate('New')); ?></a></li>
                        <li><a href="<?php echo e(request()->fullUrlWithQuery(['condition' => 'used'])); ?>"
                               class="text-gray-600 hover:text-primary"><?php echo e(translate('Used')); ?></a></li>
                    </ul>
                </div>

                <!-- Attributes -->
                <?php $__currentLoopData = $attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attribute): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white rounded-xl shadow p-4">
                        <h3 class="text-lg font-semibold mb-3"><?php echo e($attribute->getTranslation('name')); ?></h3>
                        <ul class="space-y-2">
                            <?php $__currentLoopData = $attribute->attribute_values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e(request()->fullUrlWithQuery([$attribute->slug => $value->value])); ?>"
                                       class="text-gray-600 hover:text-primary">
                                        <?php echo e($value->value); ?>

                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </aside>

            <!-- Product Grid -->
            <main class="lg:col-span-3">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold"><?php echo e(translate('Products')); ?></h2>
                    <form action="<?php echo e(route('search')); ?>" method="GET">
                        <select name="sort_by" class="border rounded-lg px-3 py-2"
                                onchange="this.form.submit()">
                            <option value=""><?php echo e(translate('Sort by')); ?></option>
                            <option value="1" <?php if($sort_by == '1'): ?> selected <?php endif; ?>><?php echo e(translate('Newest')); ?></option>
                            <option value="2" <?php if($sort_by == '2'): ?> selected <?php endif; ?>><?php echo e(translate('Oldest')); ?></option>
                            <option value="3" <?php if($sort_by == '3'): ?> selected <?php endif; ?>><?php echo e(translate('Price low to high')); ?></option>
                            <option value="4" <?php if($sort_by == '4'): ?> selected <?php endif; ?>><?php echo e(translate('Price high to low')); ?></option>
                        </select>
                    </form>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                 <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="bg-white rounded-xl shadow hover:shadow-lg transition group relative">

        <!-- Product Image (click goes to details) -->
        <a href="<?php echo e(route('product', $product->slug)); ?>">
            <img src="<?php echo e(uploaded_asset($product->thumbnail_img)); ?>"
                 alt="<?php echo e($product->getTranslation('name')); ?>"
                 class="w-full h-48 object-cover rounded-t-xl">
        </a>

        <div class="p-4">
            <!-- Product Name -->
            <h3 class="text-base font-semibold mb-2">
                <a href="<?php echo e(route('product', $product->slug)); ?>" 
                   class="hover:text-primary">
                    <?php echo e($product->getTranslation('name')); ?>

                </a>
            </h3>

            <!-- Price -->
            <p class="text-primary font-bold mb-3">
                <?php echo e(home_discounted_base_price($product)); ?>

            </p>

            <!-- Buttons -->
            <div class="flex space-x-2">
                <!-- View Details -->
                <a href="<?php echo e(route('product', $product->slug)); ?>"
                   class="flex-1 text-center bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600">
                    <?php echo e(translate('Details')); ?>

                </a>

                <!-- Add to Cart (modal) -->
                <button type="button"
                        onclick="showAddToCartModal(<?php echo e($product->id); ?>)"
                        class="flex items-center justify-center bg-primary text-white px-3 rounded-lg hover:bg-primary-dark">
                    <i class="la la-shopping-cart"></i>
                </button>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-span-3 text-center text-gray-500">
        <?php echo e(translate('No products found')); ?>

    </div>
<?php endif; ?>


                </div>

                <!-- Pagination -->
               <div class="mt-4 text-center"> <?php echo e($products->appends(request()->input())->links()); ?> </div>
            </main>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/product_listing.blade.php ENDPATH**/ ?>