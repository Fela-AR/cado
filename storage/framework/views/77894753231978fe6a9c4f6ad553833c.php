<?php $__env->startSection('content'); ?>
    <section class="py-4 bg-gray-100">
        <div class="container mx-auto p-4">
            <h1 class="text-2xl font-bold mb-4">Blogs</h1>
            
            <!-- Search and Category Filters -->
            <form id="search-form" action="" method="GET" class="mb-4">
                <div class="flex mb-4">
                    <input type="text" name="search" value="<?php echo e($search ?? ''); ?>" class="border rounded-l px-4 py-2 flex-grow" placeholder="Rechercher..." autocomplete="off">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-r hover:bg-blue-600">Rechercher</button>
                </div>
                <div class="flex overflow-x-auto space-x-2">
                    <a href="?search=<?php echo e($search ?? ''); ?>" class="bg-gray-200 px-4 py-2 rounded whitespace-nowrap <?php echo e(empty($selected_categories) ? 'bg-blue-500 text-white' : ''); ?>">Tous</a>
                    <?php $__currentLoopData = get_all_blog_categories(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label for="cat-<?php echo e($category->id); ?>" class="bg-gray-200 px-4 py-2 rounded whitespace-nowrap cursor-pointer <?php echo e(in_array($category->slug, $selected_categories ?? []) ? 'bg-blue-500 text-white' : ''); ?>">
                            <?php echo e($category->category_name); ?>

                        </label>
                        <input type="checkbox" id="cat-<?php echo e($category->id); ?>" name="selected_categories[]" value="<?php echo e($category->slug); ?>" <?php if(in_array($category->slug, $selected_categories ?? [])): ?> checked <?php endif; ?> class="hidden" onchange="filter()">
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </form>
            
            <!-- Blogs Grid -->
            <div class="flex flex-wrap -mx-2">
                <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="w-full md:w-1/2 lg:w-1/3 p-2">
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <a href="<?php echo e(url('blog/' . $blog->slug)); ?>" class="block">
                                <img src="<?php echo e(static_asset('assets/img/placeholder-rect.jpg')); ?>"
                                     data-src="<?php echo e(uploaded_asset($blog->banner)); ?>"
                                     alt="<?php echo e($blog->title); ?>"
                                     class="w-full h-48 object-cover lazyload">
                            </a>
                            <div class="p-4">
                                <h2 class="text-lg font-semibold mb-2 line-clamp-2">
                                    <a href="<?php echo e(url('blog/' . $blog->slug)); ?>" class="text-gray-800 hover:text-blue-600" title="<?php echo e($blog->title); ?>">
                                        <?php echo e($blog->title); ?>

                                    </a>
                                </h2>
                                <p class="text-gray-600 mb-3 line-clamp-3" title="<?php echo e($blog->short_description); ?>">
                                    <?php echo e($blog->short_description); ?>

                                </p>
                                <p class="text-gray-600 text-sm mb-3"><?php echo e(date('d M Y', strtotime($blog->created_at))); ?></p>
                                <?php if($blog->category != null): ?>
                                    <p class="text-blue-500 text-sm mb-3"><?php echo e($blog->category->category_name); ?></p>
                                <?php endif; ?>
                                <a href="<?php echo e(url('blog/' . $blog->slug)); ?>" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 inline-block">Lire l'article complet</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <!-- Pagination -->
            <div class="mt-4 text-center">
                <?php echo e($blogs->appends(request()->input())->links()); ?>

            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script type="text/javascript">
        function filter(){
            $('#search-form').submit();
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/blog/listing.blade.php ENDPATH**/ ?>