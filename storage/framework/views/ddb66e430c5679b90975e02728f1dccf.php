<?php $__env->startSection('meta_title'); ?><?php echo e($blog->meta_title); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('meta_description'); ?><?php echo e($blog->meta_description); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('meta_keywords'); ?><?php echo e($blog->meta_keywords); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('meta'); ?>
    <!-- Schema.org markup for Google+ -->
    <meta itemprop="name" content="<?php echo e($blog->meta_title); ?>">
    <meta itemprop="description" content="<?php echo e($blog->meta_description); ?>">
    <meta itemprop="image" content="<?php echo e(uploaded_asset($blog->meta_img)); ?>">

    <!-- Twitter Card data -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:site" content="@publisher_handle">
    <meta name="twitter:title" content="<?php echo e($blog->meta_title); ?>">
    <meta name="twitter:description" content="<?php echo e($blog->meta_description); ?>">
    <meta name="twitter:creator" content="@author_handle">
    <meta name="twitter:image" content="<?php echo e(uploaded_asset($blog->meta_img)); ?>">

    <!-- Open Graph data -->
    <meta property="og:title" content="<?php echo e($blog->meta_title); ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo e(route('blog.details', $blog->slug)); ?>" />
    <meta property="og:image" content="<?php echo e(uploaded_asset($blog->meta_img)); ?>" />
    <meta property="og:description" content="<?php echo e($blog->meta_description); ?>" />
    <meta property="og:site_name" content="<?php echo e(env('APP_NAME')); ?>" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <section class="py-4">
        <div class="container mx-auto p-4">
            <h1 class="text-2xl font-bold mb-4"><?php echo e($blog->title); ?></h1>
            
            <!-- Main Image and Title -->
            <div class="bg-white shadow-md overflow-hidden mb-4">
                <img src="<?php echo e(static_asset('assets/img/placeholder-rect.jpg')); ?>"
                     data-src="<?php echo e(uploaded_asset($blog->banner)); ?>"
                     alt="<?php echo e($blog->title); ?>"
                     class="w-full h-64 object-cover lazyload">
                <div class="p-4">
                    <h2 class="text-xl font-semibold">Résumé</h2>
                    <div class="text-gray-600"><?php echo e($blog->short_description); ?></div>
                </div>
            </div>

            <!-- Content Sections -->
            <div class="flex flex-col lg:flex-row gap-4">
                <!-- Left Sidebar -->
                <div class="w-full lg:w-1/4 bg-white shadow-md p-4 mb-4 lg:mb-0">
                    <h3 class="text-lg font-semibold mb-2">Navigation</h3>
                    <ul class="text-blue-500 list-disc list-inside space-y-2">
                        <li><a href="<?php echo e(route('home')); ?>" class="hover:underline">Accueil</a></li>
                        <li><a href="" class="hover:underline">Mode</a></li>
                    </ul>
                </div>

                <!-- Main Content -->
                <div class="w-full lg:w-2/4 bg-white shadow-md p-4">
                    <h2 class="text-xl font-semibold mb-2">Contenu</h2>
                    <div class="text-gray-600 mb-4 overflow-hidden">
                        <div class="flex justify-between mb-4">
                            <div>
                                <small class="text-gray-500 text-sm"><?php echo e(date('d M Y', strtotime($blog->created_at))); ?></small>
                                <?php if($blog->category != null): ?>
                                    <div>
                                        <small class="text-blue-500 text-sm"><?php echo e($blog->category->category_name); ?></small>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="aiz-share"></div>
                        </div>
                        <div class="mb-4">
                            <?php echo $blog->description; ?>

                        </div>
                    </div>
                    <?php if(get_setting('facebook_comment') == 1): ?>
                        <div class="mt-4">
                            <div class="fb-comments" data-href="<?php echo e(route('blog.details', $blog->slug)); ?>" data-width="" data-numposts="5"></div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Right Sidebar -->
                <div class="w-full lg:w-1/4 bg-white shadow-md p-4">
                    <h3 class="text-lg font-semibold mb-2">Contenu recommandé</h3>
                    <div class="text-gray-600 space-y-2">
                        <p><a href="#" class="text-blue-500 hover:underline">Précédemment publié : Comment choisir un t-shirt parfait</a></p>
                        <p><a href="#" class="text-blue-500 hover:underline">Prochainement : Les meilleures marques de t-shirts</a></p>
                    </div>
                    <h3 class="text-lg font-semibold mt-4 mb-2">Commentaires</h3>
                    <p class="text-gray-600">Aucun commentaire pour l'instant. Soyez le premier à commenter !</p>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-4 text-center text-gray-600 text-sm">
                <p>© 2025 Tous droits réservés | <a href="#" class="text-blue-500 hover:underline">Politique de confidentialité</a> | <a href="#" class="text-blue-500 hover:underline">Conditions d'utilisation</a></p>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <?php if(get_setting('facebook_comment') == 1): ?>
        <div id="fb-root"></div>
        <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v9.0&appId=<?php echo e(env('FACEBOOK_APP_ID')); ?>&autoLogAppEvents=1" nonce="ji6tXwgZ"></script>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/blog/details.blade.php ENDPATH**/ ?>