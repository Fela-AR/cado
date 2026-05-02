


<?php $__env->startSection('content'); ?>
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Events</h1>
            </div>
        </div>
        
        <!-- Featured Events -->
        <?php if($featured_events->count() > 0): ?>
        <div class="row mb-5">
            <div class="col-12">
                <h3 class="mb-3">Featured Events</h3>
            </div>
            <?php $__currentLoopData = $featured_events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <?php if($event->image): ?>
                    <img src="<?php echo e(asset('public/uploads/events/' . $event->image)); ?>" class="card-img-top" alt="<?php echo e($event->title); ?>" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                    <img src="<?php echo e(asset('assets/img/placeholder.jpg')); ?>" class="card-img-top" alt="No Image" style="height: 200px; object-fit: cover;">
                    <?php endif; ?>
                    <div class="card-body">
                        <span class="badge bg-primary mb-2"><?php echo e(ucfirst($event->event_type)); ?></span>
                        <h5 class="card-title"><?php echo e($event->title); ?></h5>
                        <p class="card-text text-muted"><?php echo e($event->short_description); ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fa fa-calendar"></i> 
                                <?php echo e(date('M d', strtotime($event->start_date))); ?> - <?php echo e(date('M d, Y', strtotime($event->end_date))); ?>

                            </small>
                            <?php if($event->location): ?>
                            <small class="text-muted">
                                <i class="fa fa-map-marker"></i> <?php echo e($event->location); ?>

                            </small>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="<?php echo e(route('events.show', $event->slug)); ?>" class="btn btn-primary btn-sm">View Details</a>
                        <span class="badge bg-success float-end mt-1"><?php echo e($event->status); ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
        
        <!-- All Events -->
        <div class="row">
            <div class="col-12 mb-4">
                <h3>All Events</h3>
            </div>
            
            <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <?php if($event->image): ?>
                    <img src="<?php echo e(asset('uploads/events/' . $event->image)); ?>" class="card-img-top" alt="<?php echo e($event->title); ?>" style="height: 180px; object-fit: cover;">
                    <?php else: ?>
                    <img src="<?php echo e(asset('assets/img/placeholder.jpg')); ?>" class="card-img-top" alt="No Image" style="height: 180px; object-fit: cover;">
                    <?php endif; ?>
                    <div class="card-body">
                        <span class="badge bg-info mb-2"><?php echo e(ucfirst($event->event_type)); ?></span>
                        <h6 class="card-title"><?php echo e(Str::limit($event->title, 40)); ?></h6>
                        <p class="card-text small text-muted"><?php echo e(Str::limit($event->short_description, 60)); ?></p>
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fa fa-calendar"></i> <?php echo e(date('d M, Y', strtotime($event->start_date))); ?>

                            </small>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="<?php echo e(route('events.show', $event->slug)); ?>" class="btn btn-outline-primary btn-sm">View Event</a>
                        <?php if($event->featured): ?>
                        <span class="badge bg-warning float-end mt-1">Featured</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <!-- Pagination -->
        <?php if($events->hasPages()): ?>
        <div class="row">
            <div class="col-12">
                <nav>
                    <?php echo e($events->links()); ?>

                </nav>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if($events->count() == 0): ?>
        <div class="row">
            <div class="col-12 text-center py-5">
                <img src="<?php echo e(asset('assets/img/nothing.svg')); ?>" alt="No events" class="img-fluid" style="max-height: 200px;">
                <h4 class="mt-4">No Events Found</h4>
                <p class="text-muted">Check back later for upcoming events.</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/events/index.blade.php ENDPATH**/ ?>