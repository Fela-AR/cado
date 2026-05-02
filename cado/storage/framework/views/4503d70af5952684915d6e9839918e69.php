

<?php $__env->startSection('content'); ?>

<section id="coupons" class="bg-white pb-5">
    <div class="container">
        <h1 class="d-block my-5 fs-20 fs-md-24 fw-700 text-dark"><?php echo e(translate('All coupons')); ?></h1>
        <div class="row gutters-16 row-cols-xl-3 row-cols-md-2 row-cols-1">
            <?php $__currentLoopData = $coupons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $coupon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($coupon->user->user_type == 'admin' || ($coupon->user->shop != null && $coupon->user->shop->verification_status)): ?>
                    <div class="col mb-4">
                        <?php echo $__env->make('frontend.partials.coupon_box',['coupon' => $coupon], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/coupons.blade.php ENDPATH**/ ?>