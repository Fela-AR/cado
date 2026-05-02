

<?php $__env->startSection('content'); ?>
<section class="text-center py-6">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 mx-auto">
				<img src="<?php echo e(static_asset('assets/img/403.svg')); ?>" class="mw-100 mx-auto mb-5" height="350">
			    <h1 class="fw-700"><?php echo e(translate('Access Denined!')); ?></h1>
			    <p class="fs-16 opacity-60"><?php echo e(translate("You Do not Have The Right Permission To Access.")); ?></p>
			</div>
		</div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/errors/403.blade.php ENDPATH**/ ?>