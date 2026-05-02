<section class="cm-container cm-section">
    <div class="cm-section-head">
        <h3>Actus & évènements</h3>
        <div class="cm-section-links">
            <a class="cm-link-blue" href="<?php echo e(route('blog')); ?>">Voir le blog</a>
        </div>
    </div>

    <div class="cm-hscroll">
        <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="cm-card cm-news">
                <div class="cm-news-media">
                    
                    <img src="<?php echo e($blog->logo != null ? uploaded_asset($blog->logo) : static_asset('assets/img/placeholder.jpg')); ?>" alt="image" class="w-16 h-16 object-cover rounded">
                    <span class="cm-tag <?php echo e($blog->type === 'event' ? 'cm-tag--red' : 'cm-tag--blue'); ?>">
                        <?php echo e(ucfirst($blog->type)); ?>

                    </span>
                </div>
                <div class="cm-card-body">
                    <h4 class="cm-card-title"><?php echo e($blog->title); ?></h4>
                    <p class="cm-card-excerpt"><?php echo e(Str::limit($blog->excerpt, 80)); ?></p>
                    <div class="cm-reactions">
                        <span class="cm-chip">❤️ <?php echo e($blog->likes ?? 0); ?></span>
                        <span class="cm-chip">💬 <?php echo e($blog->comments_count ?? 0); ?></span>
                        <span class="cm-chip">🔗 <?php echo e($blog->shares ?? 0); ?></span>
                    </div>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/partials/random-blogs.blade.php ENDPATH**/ ?>