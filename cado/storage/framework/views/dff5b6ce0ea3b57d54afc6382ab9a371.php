<?php $__env->startSection('meta_title'); ?><?php echo e($detailedProduct->meta_title); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_description'); ?><?php echo e($detailedProduct->meta_description); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_keywords'); ?><?php echo e($detailedProduct->tags); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('meta'); ?>
    
    <?php
        $availability = "out of stock";
        $qty = 0;
        if($detailedProduct->variant_product) {
            foreach ($detailedProduct->stocks as $stock) {
                $qty += $stock->qty;
            }
        } else {
            $qty = optional($detailedProduct->stocks->first())->qty;
        }
        if($qty > 0){
            $availability = "in stock";
        }
    ?>
    <meta itemprop="name" content="<?php echo e($detailedProduct->meta_title); ?>">
    <meta itemprop="description" content="<?php echo e($detailedProduct->meta_description); ?>">
    <meta itemprop="image" content="<?php echo e(uploaded_asset($detailedProduct->meta_img)); ?>">
    <meta property="og:title" content="<?php echo e($detailedProduct->meta_title); ?>" />
    <meta property="og:image" content="<?php echo e(uploaded_asset($detailedProduct->meta_img)); ?>" />
    <meta property="og:description" content="<?php echo e($detailedProduct->meta_description); ?>" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-50">

    <!-- Container -->
    <div class="max-w-6xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-2 gap-10">

        <!-- Left: Product Images -->
        <div>
            <?php echo $__env->make('frontend.product_details.image_gallery', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> 
            
        </div>

        <!-- Right: Product Info -->
        <div>
            <h1 class="text-2xl font-bold mb-2"><?php echo e($detailedProduct->getTranslation('name')); ?></h1>
            
            <div class="flex items-center gap-2 mb-4">
                <span class="text-yellow-500">⭐ <?php echo e(number_format($detailedProduct->rating, 1)); ?></span>
                <span class="text-gray-500 text-sm">(<?php echo e($detailedProduct->reviews->count()); ?> avis)</span>
            </div>

            <p class="text-3xl font-semibold text-gray-900 mb-4">
                <?php echo e(single_price($detailedProduct->unit_price)); ?>

            </p>

            <!-- Variants -->
            <?php if($detailedProduct->variant_product): ?>
                <div class="mb-4">
                    <h3 class="font-medium mb-2">Choisir une variante</h3>
                    <div class="flex flex-wrap gap-2">
                        <?php $__currentLoopData = $detailedProduct->stocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button" 
                                    onclick="getVariantPrice()" 
                                    class="px-4 py-2 border rounded-lg hover:bg-blue-50"
                                    data-variant="<?php echo e($stock->variant); ?>">
                                <?php echo e($stock->variant); ?>

                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Quantity -->
            <div class="mb-6">
                <label class="block mb-2 font-medium">Quantité</label>
                <input type="number" name="quantity" value="1" min="1"
                       class="w-24 border rounded-lg px-3 py-2"
                       onchange="getVariantPrice()">
            </div>

            <!-- Add to cart -->
          <form id="add-to-cart-form" method="POST" action="<?php echo e(route('cart.addToCart')); ?>">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="id" value="<?php echo e($detailedProduct->id); ?>">
    <input type="hidden" name="quantity" value="<?php echo e($detailedProduct->min_qty); ?>">
    <!-- Add hidden fields for default options if required (e.g., first color or attribute) -->
    <?php if($detailedProduct->colors && count(json_decode($detailedProduct->colors)) > 0): ?>
        <input type="hidden" name="color" value="<?php echo e(get_single_color_name(json_decode($detailedProduct->colors)[0])); ?>">
    <?php endif; ?>
    <?php if($detailedProduct->choice_options): ?>
        <?php $__currentLoopData = json_decode($detailedProduct->choice_options); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $choice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <input type="hidden" name="attribute_id_<?php echo e($choice->attribute_id); ?>" value="<?php echo e($choice->values[0]); ?>">
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
    <div class="flex gap-3 mb-6">
        <button type="button" onclick="showAddToCartModal(<?php echo e($detailedProduct->id); ?>)" class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700">
            Ajouter au panier
        </button>
        <button type="button" onclick="buyNow()" class="flex-1 border border-gray-300 py-3 rounded-lg font-medium hover:bg-gray-100">
            Acheter maintenant
        </button>
    </div>
</form>

            <!-- Reviews summary -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                <p class="text-green-700 font-semibold">
                    <?php echo e(number_format($detailedProduct->rating, 1)); ?> ★ — Satisfaction des acheteurs
                </p>
                <div class="mt-2 space-y-1">
                    <?php 
                        $total = max($detailedProduct->reviews->count(), 1);
                        $stars = [5,4,3,2,1];
                    ?>
                    <?php $__currentLoopData = $stars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $star): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php 
                            $count = $detailedProduct->reviews->where('rating', $star)->count();
                            $percent = round(($count / $total) * 100);
                        ?>
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-600 w-8"><?php echo e($star); ?>★</span>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: <?php echo e($percent); ?>%"></div>
                            </div>
                            <span class="text-sm text-gray-600"><?php echo e($percent); ?>%</span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Description -->
            <p class="text-gray-700 leading-relaxed">
                <?php echo $detailedProduct->getTranslation('description'); ?>

            </p>
        </div>
    </div>

    <!-- Similar Products -->
    <div class="max-w-6xl mx-auto px-4 py-10">
        <h2 class="text-xl font-bold mb-4">Produits similaires</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
            <?php $__currentLoopData = filter_products(\App\Models\Product::where('category_id', $detailedProduct->category_id))->limit(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $similar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition">
                    <a href="<?php echo e(route('product', $similar->slug)); ?>">
                        <img src="<?php echo e(uploaded_asset($similar->thumbnail_img)); ?>" 
                             class="rounded-t-lg w-full h-32 object-cover">
                        <div class="p-3">
                            <h3 class="text-sm font-medium"><?php echo e($similar->getTranslation('name')); ?></h3>
                            <p class="text-blue-600 font-semibold"><?php echo e(single_price($similar->unit_price)); ?></p>
                        </div>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
  function buyNow() {
    let formData = $('#add-to-cart-form').serialize() + '&buy_now=1';
    $.post('<?php echo e(route('cart.addToCart')); ?>', formData, function(data) {
        if (data.status === 1) {
            window.location.href = '<?php echo e(route('checkout')); ?>';
        } else {
            console.error('Error adding to cart:', data);
            $('#addToCart-modal-body').html(data.modal_view);
            $('#addToCart').modal('show');
        }
    }).fail(function(xhr, status, error) {
        console.error('AJAX Error:', status, error, xhr.responseText);
        alert('Error communicating with server. Please try again.');
    });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/product_details.blade.php ENDPATH**/ ?>