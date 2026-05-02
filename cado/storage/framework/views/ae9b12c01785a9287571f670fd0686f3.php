

<?php $__env->startSection('content'); ?>
    <style>
        #section_featured .slick-slider .slick-list{
            background: #fff;
        }
        #section_featured .slick-slider .slick-list .slick-slide,
        #section_best_selling .slick-slider .slick-list .slick-slide,
        #section_newest .slick-slider .slick-list .slick-slide {
            margin-bottom: -5px;
        }
        #section_newest_preorder_products .slick-slider .slick-list .slick-slide {
            margin-bottom: -5px;
        }
        #section_featured_preorder_products .slick-slider .slick-list .slick-slide {
            margin-bottom: -5px;
        }
        .hov-animate-outline:hover::before,
        .hov-animate-outline:hover::after {
            width: calc(100% - 2px);
        }
        .cm-container {
    max-width: 1200px;
}

.cm-section-head h3 {
    font-family: 'Arial', sans-serif;
}

.cm-link-blue {
    transition: color 0.3s ease;
}

.cm-card {
    position: relative;
    transition: transform 0.3s ease;
}

.cm-media-square img {
    transition: transform 0.3s ease;
}

.cm-card:hover .cm-media-square img {
    transform: scale(1.05);
}

.cm-badge {
    line-height: 1.5;
}

.cm-btn--red {
    font-size: 0.875rem;
    font-weight: 500;
}
.cm-container.cm-promoday {
    max-width: 1200px;
}

.cm-section-head h3 {
    font-family: 'Arial', sans-serif;
}

.cm-link-blue {
    transition: color 0.3s ease;
}

.cm-mini {
    position: relative;
    transition: transform 0.3s ease;
}

.cm-mini-media img {
    transition: transform 0.3s ease;
}

.cm-mini:hover .cm-mini-media img {
    transform: scale(1.05);
}

.cm-mini-title {
    line-height: 1.4;
}

.cm-price {
    font-size: 1rem;
    font-weight: 600;
}

.cm-price-old {
    font-size: 0.875rem;
}

.cm-discount {
    font-size: 0.75rem;
    line-height: 1.5;
}
.cm-container.cm-brands {
    max-width: 1200px;
}

.cm-section-head h3 {
    font-family: 'Arial', sans-serif;
}

.cm-link-blue {
    transition: color 0.3s ease;
}

.cm-brand {
    position: relative;
    transition: transform 0.3s ease;
}

.cm-brand span {
    font-size: 1rem;
    line-height: 1.5;
}

.cm-container.cm-brands {
    max-width: 1280px;
}

.cm-section-head h3 {
    font-family: 'Arial', sans-serif;
}

        @media (max-width: 575px){
            #section_featured .slick-slider .slick-list .slick-slide {
                margin-bottom: -4px;
            }
        }
        @media (max-width: 640px) {
    .cm-grid-products {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    }

    .cm-media-square {
        height: 150px;
    }

    .cm-title {
        font-size: 1rem;
    }

    .cm-price {
        font-size: 0.875rem;
    }

    .cm-btn--red {
        padding: 0.5rem 1rem;
        font-size: 0.75rem;
    }
      .cm-rail--promo {
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    }

    .cm-mini-media {
        height: 100px;
    }

    .cm-mini-title {
        font-size: 0.9rem;
    }

    .cm-price {
        font-size: 0.875rem;
    }

    .cm-price-old {
        font-size: 0.75rem;
    }

    .cm-discount {
        font-size: 0.7rem;
    }
    

    .cm-brand span {
        font-size: 0.875rem;
    }
      .cm-brands-rail {
       flex-direction: column;
    }
}
        @media (min-width: 992px) {
            .aiz-count-down-box-div{
                position: absolute;
                top: 70%;
                left: 50%;
                -webkit-transform: translate(-50%, -50%);
                transform: translate(-50%, -50%);
            }
        }
    </style>

    <?php $lang = get_system_language()->code;  ?>
     <section class="cm-container cm-benefits">
    <div class="cm-benefit">Livraison gratuite dès</div>
    <div class="cm-benefit">Retrait rapide</div>
    <div class="cm-benefit">Paiement sécurisé</div>
  </section>
<?php echo $__env->make('frontend.partials.random-blogs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<section class="cm-container cm-brands mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="cm-section-head  flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800">Marques partenaires</h3>
        <a href="<?php echo e(route('brands.all')); ?>" class="cm-link-blue text-blue-600 hover:text-blue-800 font-medium text-sm sm:text-base transition-colors duration-300">Toutes les marques</a>
    </div>
    <div class="cm-brands-rail grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 sm:gap-6" aria-label="Marques partenaires">
        <?php if($brands->isNotEmpty()): ?>
            <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="cm-brand bg-white rounded-lg shadow-sm p-4 text-center transition-transform duration-300 hover:scale-105 hover:shadow-md">
                    <?php if(!empty($brand->logo)): ?>
                        <div class="cm-brand-logo mb-3">
                            <img class="w-full h-12 sm:h-14 lg:h-16 object-contain"
                                 src="<?php echo e(asset('storage/' . $brand->logo)); ?>"
                                 alt=""
                                 onerror="this.onerror=null;this.src='<?php echo e(asset('assets/img/placeholder-rect.jpg')); ?>';">
                        </div>
                    <?php endif; ?>
                    <span class="text-gray-800 font-semibold text-sm sm:text-base truncate"><?php echo e($brand->name ?? 'Unnamed Brand'); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <p class="text-gray-600 col-span-full text-center text-sm sm:text-base">Aucune marque disponible pour le moment.</p>
        <?php endif; ?>
    </div>
</section>


    <!-- Featured Categories -->
   <section class="cm-container cm-promoday mx-auto px-4 py-6">
    <div class="cm-section-head flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Promos du jour</h3>
        <a href="<?php echo e(route('flash-deals')); ?>" class="cm-link-blue text-blue-600 hover:text-blue-800 font-medium">Tout voir</a>
    </div>
    <div class="cm-rail cm-rail--promo grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" aria-label="Promos du jour">
        <?php if(!empty($flash_deal_products) && !empty($flash_deal_products->products)): ?>
            <?php $__currentLoopData = $flash_deal_products->products->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flash_deal_product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($flash_deal_product->product && $flash_deal_product->product->published && $flash_deal_product->product->approved): ?>
                    <?php
                        $base_price = home_base_price($flash_deal_product->product);
                        $discounted_price = home_discounted_base_price($flash_deal_product->product);
                        $discount = $base_price != $discounted_price ? round((($base_price - $discounted_price) / $base_price) * 100) : 0;
                    ?>
                    <a href="<?php echo e(route('flash-deal-details', $flash_deal_products->slug)); ?>" class="cm-mini bg-white rounded-lg shadow-md overflow-hidden transition-transform hover:scale-105">
                        <div class="cm-mini-media relative w-full h-24 overflow-hidden">
                            <img class="w-full h-full object-cover"
                                 src="<?php echo e(!empty($flash_deal_product->product->thumbnail_img) ? asset('storage/' . $flash_deal_product->product->thumbnail_img) : asset('assets/img/placeholder-rect.jpg')); ?>"
                                 alt=""
                                 onerror="this.onerror=null;this.src='<?php echo e(asset('assets/img/placeholder-rect.jpg')); ?>';">
                        </div>
                        <div class="cm-mini-body p-4">
                            <h4 class="cm-mini-title text-base font-semibold text-gray-800 truncate"><?php echo e($flash_deal_product->product->getTranslation('name') ?? 'Unnamed Product'); ?></h4>
                            <div class="cm-mini-row flex justify-between items-center mt-2">
                                <span class="cm-price text-gray-900 font-medium"><?php echo e($discounted_price); ?> €</span>
                                <?php if($discount > 0): ?>
                                    <span class="cm-price-old text-gray-500 line-through"><?php echo e($base_price); ?> €</span>
                                <?php endif; ?>
                            </div>
                            <?php if($discount > 0): ?>
                                <span class="cm-discount text-red-500 font-semibold text-sm"><?php echo e($discount); ?>% OFF</span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <p class="text-gray-600">Aucune promotion disponible pour le moment.</p>
        <?php endif; ?>
    </div>
</section>



  <section class="cm-container mx-auto px-4 py-6">
    <div class="cm-section-head flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Sélection du moment</h3>
        <a href="<?php echo e(route('products.all')); ?>" class="cm-link-blue text-blue-600 hover:text-blue-800 font-medium">Tout voir</a>
    </div>
    <div class="cm-grid-products grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="cm-card cm-product bg-white rounded-lg shadow-md overflow-hidden transition-transform hover:scale-105">
                <?php if(!empty($product->badge)): ?>
                    <div class="cm-badges absolute top-2 left-2">
                        <span class="cm-badge inline-block text-white text-xs font-semibold px-2 py-1 rounded
                            <?php echo e($product->badge == 'local' ? 'bg-blue-500' : ''); ?>

                            <?php echo e($product->badge == 'artisanal' ? 'bg-blue-500' : ''); ?>

                            <?php echo e($product->badge == 'bio' ? 'bg-yellow-500' : ''); ?>

                            <?php echo e($product->badge == 'promo' ? 'bg-red-500' : ''); ?>">
                            <?php echo e(ucfirst($product->badge)); ?>

                        </span>
                    </div>
                <?php endif; ?>
                <div class="cm-media-square relative w-full h-48 overflow-hidden">
                    <img class="w-full h-full object-cover"
                         src="<?php echo e(!empty($product->thumbnail_img) ? asset('storage/' . $product->thumbnail_img) : asset('assets/img/placeholder-rect.jpg')); ?>"
                         alt=""
                         onerror="this.onerror=null;this.src='<?php echo e(asset('assets/img/placeholder-rect.jpg')); ?>';">
                </div>
                <div class="cm-body p-4">
                    <h3 class="cm-title text-lg font-semibold text-gray-800 truncate"><?php echo e($product->name ?? 'Unnamed Product'); ?></h3>
                    <div class="cm-row flex justify-between items-center mt-2">
                        <span class="cm-price text-gray-900 font-medium"><?php echo e(number_format($product->unit_price ?? 0, 2)); ?> €</span>
                        <a href="<?php echo e(route('cart.addToCart', $product->id ?? 0)); ?>" class="cm-btn cm-btn--red bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition-colors">Ajouter</a>
                    </div>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


  
<?php $__env->stopSection(); ?>


<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/megamart/index.blade.php ENDPATH**/ ?>