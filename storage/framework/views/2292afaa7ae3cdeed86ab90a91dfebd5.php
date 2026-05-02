


<?php $__env->startSection('content'); ?>
<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo e(route('events.index')); ?>">Events</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo e($event->title); ?></li>
            </ol>
        </nav>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <?php if($event->image): ?>
                    <img src="<?php echo e(asset('public/uploads/events/' . $event->image)); ?>" class="card-img-top" alt="<?php echo e($event->title); ?>" style="max-height: 400px; object-fit: cover;">
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge bg-primary"><?php echo e(ucfirst($event->event_type)); ?></span>
                                <?php if($event->featured): ?>
                                <span class="badge bg-warning">Featured</span>
                                <?php endif; ?>
                                <span class="badge bg-<?php echo e($event->status == 'Upcoming' ? 'info' : ($event->status == 'Ongoing' ? 'success' : 'secondary')); ?>">
                                    <?php echo e($event->status); ?>

                                </span>
                            </div>
                            <div class="text-muted">
                                <small><i class="fa fa-calendar"></i> <?php echo e($event->created_at->format('M d, Y')); ?></small>
                            </div>
                        </div>
                        
                        <h1 class="h3 mb-3"><?php echo e($event->title); ?></h1>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fa fa-calendar text-primary me-2"></i>
                                    <div>
                                        <small class="text-muted">Start Date</small>
                                        <p class="mb-0"><?php echo e(date('F d, Y', strtotime($event->start_date))); ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fa fa-calendar-check text-primary me-2"></i>
                                    <div>
                                        <small class="text-muted">End Date</small>
                                        <p class="mb-0"><?php echo e(date('F d, Y', strtotime($event->end_date))); ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php if($event->location): ?>
                            <div class="col-md-12">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fa fa-map-marker text-primary me-2"></i>
                                    <div>
                                        <small class="text-muted">Location</small>
                                        <p class="mb-0"><?php echo e($event->location); ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if($event->short_description): ?>
                        <div class="mb-4">
                            <h5 class="mb-2">Overview</h5>
                            <p class="text-muted"><?php echo e($event->short_description); ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($event->description): ?>
                        <div class="mb-4">
                            <h5 class="mb-2">Description</h5>
                            <div class="text-muted">
                                <?php echo nl2br(e($event->description)); ?>

                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Sidebar Information -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Event Details</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Status
                                <span class="badge bg-<?php echo e($event->status == 'Upcoming' ? 'info' : ($event->status == 'Ongoing' ? 'success' : 'secondary')); ?>">
                                    <?php echo e($event->status); ?>

                                </span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Type
                                <span class="badge bg-primary"><?php echo e(ucfirst($event->event_type)); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Duration
                                <span><?php echo e($event->start_date->diffInDays($event->end_date) + 1); ?> days</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Days Left
                                <span><?php echo e(max(0, now()->diffInDays($event->start_date, false))); ?> days</span>
                            </li>
                            <?php if($event->location): ?>
                            <li class="list-group-item">
                                <small class="text-muted d-block">Location</small>
                                <?php echo e($event->location); ?>

                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                
                <!-- Share Event -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h6 class="mb-3">Share this event</h6>
                        <div class="d-flex gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(url()->current()); ?>" 
                               target="_blank" class="btn btn-sm btn-facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo e(url()->current()); ?>&text=<?php echo e($event->title); ?>" 
                               target="_blank" class="btn btn-sm btn-twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://wa.me/?text=<?php echo e($event->title); ?> <?php echo e(url()->current()); ?>" 
                               target="_blank" class="btn btn-sm btn-success">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Related Events -->
                <?php if($related_events->count() > 0): ?>
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Related Events</h5>
                    </div>
                    <div class="card-body">
                        <?php $__currentLoopData = $related_events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="mb-1">
                                <a href="<?php echo e(route('events.show', $related->slug)); ?>" class="text-dark">
                                    <?php echo e(Str::limit($related->title, 40)); ?>

                                </a>
                            </h6>
                            <small class="text-muted d-block mb-1">
                                <i class="fa fa-calendar"></i> <?php echo e(date('d M, Y', strtotime($related->start_date))); ?>

                            </small>
                            <a href="<?php echo e(route('events.show', $related->slug)); ?>" class="btn btn-sm btn-outline-primary">View</a>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/events/show.blade.php ENDPATH**/ ?>