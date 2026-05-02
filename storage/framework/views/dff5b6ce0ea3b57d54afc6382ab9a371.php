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
   <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-10" style="padding-top:40px;">
        <!-- Left: Product Images -->
        <div>
            <?php echo $__env->make('frontend.product_details.image_gallery', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> 
        </div>

        <!-- Right: Product Info -->
       <div class="mx-auto px-4 gap-10"  style="box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;padding-bottom:20px;padding-top:20px;">

            <h1 class="text-2xl font-bold mb-2"><?php echo e($detailedProduct->getTranslation('name')); ?></h1>
            
            <div class="flex items-center gap-2 mb-4">
                <span class="text-yellow-500">⭐ <?php echo e(number_format($detailedProduct->rating, 1)); ?></span>
                <span class="text-gray-500 text-sm">(<?php echo e($detailedProduct->reviews->count()); ?> avis)</span>
            </div>

          <?php
    $price = $detailedProduct->unit_price;
    $discount = $detailedProduct->discount;
    $type = $detailedProduct->discount_type;
    $start = $detailedProduct->discount_start_date;
    $end = $detailedProduct->discount_end_date;

    $discountAmount = $type == 'percent'
        ? ($price * $discount) / 100
        : $discount;

    $finalPrice = $price - $discountAmount;
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:gap-3 text-gray-800">

    <?php if($discount > 0 && $start <= time() && $end >= time()): ?>

        <!-- Final Price -->
        <p class="text-lg font-bold text-red-600">
            <?php echo e(single_price($finalPrice)); ?>

        </p>

        <!-- Original Price -->
        <p class="text-sm line-through text-gray-500">
            <?php echo e(single_price($price)); ?>

        </p>

        <!-- Discount Info -->
        <p class="text-xs text-green-600">
            <?php if($type == 'percent'): ?>
                <?php echo e($discount); ?>% OFF — You Save <?php echo e(single_price($discountAmount)); ?>

            <?php else: ?>
                Save <?php echo e(single_price($discountAmount)); ?>

            <?php endif; ?>
        </p>

    <?php else: ?>

        <!-- No Discount -->
        <p class="text-lg font-semibold text-gray-900">
            <?php echo e(single_price($price)); ?>   
        </p>

    <?php endif; ?>
</div>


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
           <?php
    $unit_price = $detailedProduct->unit_price;
    $discount = $detailedProduct->discount ?? 0;
    $discount_type = $detailedProduct->discount_type ?? 'amount'; // 'amount' or 'percent'
?>

<div class="mb-6">
    <label class="block mb-2 font-medium">Quantité</label>
    <input type="number" id="quantity" name="quantity" value="1" min="1"
           class="w-24 border rounded-lg px-3 py-2"
           onchange="updatePrice()">
</div>

<!-- Price Display -->
<p class="text-3xl font-semibold text-gray-900 mb-4">
    <span id="product-price">
        <?php echo e(single_price($detailedProduct->unit_price)); ?>

    </span>
</p>

<script>
    const unitPrice = <?php echo e($unit_price); ?>;
    const discount = <?php echo e($discount); ?>;
    const discountType = "<?php echo e($discount_type); ?>";

    function updatePrice() {
        let qty = parseInt(document.getElementById('quantity').value);
        if(qty < 1) qty = 1;

        let price = unitPrice;

        // Apply discount if any
        if(discount > 0) {
            if(discountType === 'percent') {
                price = price - (price * discount / 100);
            } else { // amount
                price = price - discount;
            }
        }

        // Multiply by quantity
        let totalPrice = price * qty;

        // Format as currency (example in PHP style)
        document.getElementById('product-price').innerText = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(totalPrice);
    }

    // Initialize price on page load
    document.addEventListener('DOMContentLoaded', updatePrice);
</script>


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

       <?php
    $description = $detailedProduct->getTranslation('description');
    $details = $detailedProduct->details ?? 'No details available';
    $reviews = $detailedProduct->reviews->where('status', 1); // only active reviews
?>
   
<div class="mt-6">
    <!-- Tabs -->
    <div class="relative border-b border-gray-300">
        <div class="flex relative z-10">
            <button class="tab-btn px-4 py-2 text-gray-700 font-medium" onclick="showTab('description', this)">Description</button>
            <button class="tab-btn px-4 py-2 text-gray-700 font-medium" onclick="showTab('details', this)">Details</button>
            <button class="tab-btn px-4 py-2 text-gray-700 font-medium" onclick="showTab('review', this)">Review</button>
        </div>
        <!-- Active underline -->
        <span id="tab-underline" class="absolute bottom-0 h-1 bg-blue-500 transition-all duration-300 rounded"></span>
    </div>

    <!-- Tab contents -->
    <div class="mt-4 border rounded p-4 h-80 overflow-y-auto bg-white">
        <div id="description" class="tab-content"><?php echo $description; ?></div>
        <div id="details" class="tab-content hidden"><?php echo $details; ?></div>
        <div id="review" class="tab-content hidden space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="border p-4 rounded-lg shadow-sm">
                    <div class="flex items-center gap-3 mb-2">
                        <?php if($review->custom_reviewer_image): ?>
                            <img src="<?php echo e(asset($review->custom_reviewer_image)); ?>" alt="<?php echo e($review->custom_reviewer_name); ?>" class="w-10 h-10 rounded-full object-cover">
                        <?php else: ?>
                            <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600">
                                <?php echo e(strtoupper(substr($review->custom_reviewer_name ?? 'U',0,1))); ?>

                            </div>
                        <?php endif; ?>
                        <div>
                            <p class="font-semibold text-gray-700"><?php echo e($review->custom_reviewer_name ?? 'Anonymous'); ?></p>
                            <div class="flex text-yellow-400">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <?php if($i <= $review->rating): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.49 6.91l6.562-.955L10 0l2.948 5.955 6.562.955-4.755 4.635 1.123 6.545z"/></svg>
                                    <?php else: ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-gray-300" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.49 6.91l6.562-.955L10 0l2.948 5.955 6.562.955-4.755 4.635 1.123 6.545z"/></svg>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700"><?php echo e($review->comment); ?></p>
                    <?php if($review->photos): ?>
                        <div class="mt-2 flex gap-2 overflow-x-auto">
                            <?php $__currentLoopData = explode(',', $review->photos); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <img src="<?php echo e(asset($photo)); ?>" class="w-20 h-20 object-cover rounded" alt="Review photo">
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-gray-500">No reviews yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    const tabs = document.querySelectorAll('.tab-btn');
    const underline = document.getElementById('tab-underline');

    function showTab(tabId, btn) {
        document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
        document.getElementById(tabId).classList.remove('hidden');


        underline.style.width = btn.offsetWidth + 'px';
        underline.style.transform = 'translateX(' + btn.offsetLeft + 'px)';


        tabs.forEach(t => t.classList.remove('text-blue-500'));
        btn.classList.add('text-blue-500');
    }

    document.addEventListener('DOMContentLoaded', () => {
        showTab('description', tabs[0]);
    });
</script>

        </div>
    </div>
   <?php
    $endTime = $detailedProduct->discount_end_date * 1000;
?>

<div class="container my-3">

    <div class="p-3 bg-white rounded d-flex justify-content-between align-items-center"
         style="box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;">

        <!-- LEFT TEXT -->
        <span class="fw-semibold text-secondary">
            <?php echo e(translate('Discount end')); ?>

        </span>

        <!-- RIGHT TIMER -->
        <div id="countdown" class="d-flex gap-2"></div>
    </div>

</div>
<div class="row mt-4">
    
    <!-- Seller Info (4 Columns) -->
    <div class="col-lg-4 col-md-4 col-sm-12">
        <?php echo $__env->make('frontend.product_details.seller_info', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    <!-- Review Section (8 Columns) -->
    <div class="col-lg-8 col-md-8 col-sm-12">
        <?php echo $__env->make('frontend.product_details.review_section', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

</div>

<script>
    let endDate = <?php echo e($endTime); ?>;

    function updateCountdown() {
        let now = new Date().getTime();
        let distance = endDate - now;

        if (distance < 0) {
            document.getElementById("countdown").innerHTML =
                "<span class='text-danger fw-bold small'>Discount Ended</span>";
            return;
        }

        let days = Math.floor(distance / (1000 * 60 * 60 * 24));
        let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        let seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("countdown").innerHTML = `
            <div class="border rounded text-center p-2" style="width: 55px;">
                <div class="fw-bold">${String(days).padStart(2, '0')}</div>
                <small class="text-secondary">Days</small>
            </div>

            <div class="border rounded text-center p-2" style="width: 55px;">
                <div class="fw-bold">${String(hours).padStart(2, '0')}</div>
                <small class="text-secondary">Hours</small>
            </div>

            <div class="border rounded text-center p-2" style="width: 55px;">
                <div class="fw-bold">${String(minutes).padStart(2, '0')}</div>
                <small class="text-secondary">Minutes</small>
            </div>

            <div class="border rounded text-center p-2" style="width: 55px;">
                <div class="fw-bold">${String(seconds).padStart(2, '0')}</div>
                <small class="text-secondary">Seconds</small>
            </div>
        `;
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
</script>


    <!-- Similar Products -->
  <div class="max-w-6xl mx-auto px-4 " style="padding-bottom:20px;">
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