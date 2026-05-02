
<style>
     .subscribe input {
      min-width: 200px; /* Reduced for mobile, adjustable with Tailwind */
    }
    .links{
        margin-left: 60px;
        margin-right: 60px;
    }
   .news input {
  min-width: 650px;
}

@media (max-width: 1000px) {
  .news input {
    min-width: auto; /* or you can remove min-width entirely */
    width: 100%;     /* better for responsiveness */
  }
    }
</style>
    <!-- Last Viewed Products -->
    <?php if(get_setting('last_viewed_product_activation') == 1 && Auth::check() && auth()->user()->user_type == 'customer'): ?>
    <div class="border-t bg-gray-50" id="section_last_viewed_products">
        <?php
        $lastViewedProducts = getLastViewedProducts();
        ?>
        <?php if(count($lastViewedProducts) > 0): ?>
            <section class="my-2 md:my-3">
                <div class="container">
                    <!-- Top Section -->
                    <div class="flex mb-2 md:mb-3 items-baseline justify-between">
                        <!-- Title -->
                        <h3 class="text-lg font-bold mb-2 md:mb-0">
                            <span><?php echo e(translate('Last Viewed Products')); ?></span>
                        </h3>
                        <!-- Links -->
                        <div class="flex">
                            <a type="button" class="arrow-prev slide-arrow text-gray-500 mr-2" onclick="clickToSlide('slick-prev','section_last_viewed_products')"><i class="las la-angle-left text-xl font-bold"></i></a>
                            <a type="button" class="arrow-next slide-arrow text-gray-500 ml-2" onclick="clickToSlide('slick-next','section_last_viewed_products')"><i class="las la-angle-right text-xl font-bold"></i></a>
                        </div>
                    </div>
                    <!-- Product Section -->
                    <div class="px-2 sm:px-3">
                        <div class="aiz-carousel slick-left sm:gap-4 arrow-none" data-items="6" data-xl-items="5" data-lg-items="4" data-md-items="3" data-sm-items="2" data-xs-items="2" data-arrows='true' data-infinite='false'>
                            <?php $__currentLoopData = $lastViewedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $lastViewedProduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="carousel-box px-2 sm:px-3 relative transition-all hover:outline outline-1 outline-gray-300 border-r border-t border-b <?php if($key == 0): ?> border-l <?php endif; ?>">
                                    <?php echo $__env->make('frontend.'.get_setting('homepage_select').'.partials.last_view_product_box_1',['product' => $lastViewedProduct->product], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Footer Start -->
    <footer class="text-white">
        
        <!-- Top Red Section -->
        <div class="bg-red-600 py-3">
            <div class="container mx-auto flex flex-col sm:flex-row justify-between items-center text-sm space-y-2 sm:space-y-0 px-4 sm:px-0">
                <div class="flex items-center space-x-2 flex-col sm:flex-row">
          <span class="font-bold">Besoin d'aide ?</span>
          <span class="text-pink-200">Lun-Sam : 9h–18h — <?php echo e(get_setting('contact_phone')); ?>

        </div>
        <div class="flex items-center space-x-2 flex-col sm:flex-row">
          <span class="font-bold">Écrivez-nous</span>
          <span class="text-pink-200"><?php echo e(get_setting('contact_email')); ?></span>
        </div>
        <div class="flex items-center space-x-2 flex-col sm:flex-row">
          <span class="font-bold">Normandie</span>
          <span class="text-pink-200">Caen · Rouen · Le Havre</span>
        </div>
            </div>
        </div>

        <!-- Blue Main Section -->
        <div class="bg-blue-700 py-3">
            <div class="container mx-auto px-4">
                
                <!-- Newsletter -->
               
                <div class="flex flex-col sm:flex-row justify-between  bg-blue-550 border border-gray-300 news border-opacity-50 rounded-lg p-4 mx-auto max-w-6xl mb-10">
                    <div class=" sm:text-left mb-4 sm:mb-0">
                        <h3 class="font-bold mb-2"><?php echo e(translate('Get the best market deals')); ?></h3>
                        <p class="text-blue-200 mb-2"><?php echo e(translate('Producer news, events, offers - 1 to 2 times a month.')); ?></p>
                        <form method="POST" action="<?php echo e(route('subscribers.store')); ?>" class="flex flex-col sm:flex-row mb-2">
                            <?php echo csrf_field(); ?>
                            <div class="flex gap-2 w-full sm:w-auto news">
                                <input type="email" name="email" placeholder="<?php echo e(translate('Your Email Address')); ?>" class="w-full sm:min-w-[200px] px-3 py-2 rounded-full focus:outline-none text-black" required>
                                <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-md font-semibold w-full sm:w-auto mt-2 sm:mt-0"><?php echo e(translate('Subscribe')); ?></button>
                            </div>
                        </form>
                        <p class="text-xs text-blue-200"><?php echo e(translate('By subscribing, you accept our')); ?> <a href="<?php echo e(route('privacypolicy')); ?>" class="underline"><?php echo e(translate('privacy policy')); ?></a>.</p>
                    </div>
                    <div class="flex flex-col space-y-2 mt-4 sm:mt-0">
                        <span class="bg-red-500 px-3 py-1 rounded-full w-max"><?php echo e(translate('Local Products')); ?></span>
                        <span class="bg-yellow-500 px-3 py-1 rounded-full w-max"><?php echo e(translate('Short Circuits')); ?></span>
                        <span class="bg-blue-300 px-3 py-1 rounded-full w-max"><?php echo e(translate('Local Know-how')); ?></span>
                    </div>
                </div>
                

                <!-- Links -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
                    <!-- Discover -->
                    <div>
                        <h3 class="font-bold mb-4"><?php echo e(get_setting('widget_one',null,App::getLocale())); ?></h3>
                        <ul class="space-y-2">
                            <?php if(get_setting('widget_one_labels',null,App::getLocale()) != null): ?>
                                <?php $__currentLoopData = json_decode(get_setting('widget_one_labels',null,App::getLocale()), true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $widget_one_links = '';
                                        if(isset(json_decode(get_setting('widget_one_links'), true)[$key])) {
                                            $widget_one_links = json_decode(get_setting('widget_one_links'), true)[$key];
                                        }
                                    ?>
                                    <li>
                                        <a href="<?php echo e($widget_one_links); ?>" class="hover:underline"><?php echo e($value); ?></a>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                    
                    <!-- Buy -->
                    <div class="text-white">
                        <h3 class="font-bold mb-4"><?php echo e(translate('Buy')); ?></h3>
                        <ul class="space-y-2">
                            <li><a href="<?php echo e(route('categories.all')); ?>" class="hover:underline text-white"><?php echo e(translate('Categories')); ?></a></li>
                            <li><a href="" class="hover:underline text-white"><?php echo e(translate('Offers & coupons')); ?></a></li>
                            <li><a href="" class="hover:underline text-white"><?php echo e(translate('Gift cards')); ?></a></li>
                            <li><a href="" class="hover:underline text-white"><?php echo e(translate('FAQ')); ?></a></li>
                        </ul>
                    </div>
                    
                    <!-- Seller Space -->
                    <?php if(get_setting('vendor_system_activation') == 1): ?>
                    <div>
                        <h3 class="font-bold mb-4"><?php echo e(translate('Seller Zone')); ?></h3>
                        <ul class="space-y-2">
                            <?php if(auth()->guard()->guest()): ?>
                                <li><a href="<?php echo e(route('seller.login')); ?>" class="hover:underline text-white"><?php echo e(translate('Seller Login')); ?></a></li>
                            <?php endif; ?>
                            <li><a href="<?php echo e(route(get_setting('seller_registration_verify') === '1' ? 'shop-reg.verification' : 'shops.create')); ?>" class="hover:underline text-white"><?php echo e(translate('Become a Seller')); ?></a></li>
                            <li><a href="" class="hover:underline text-white"><?php echo e(translate('Pricing & Commissions')); ?></a></li>
                            <li><a href="" class="hover:underline text-white"><?php echo e(translate('Seller Guide')); ?></a></li>
                        </ul>
                        <a href="<?php echo e(route(get_setting('seller_registration_verify') === '1' ? 'shop-reg.verification' : 'shops.create')); ?>" class="mt-4 inline-block bg-white text-blue-700 px-4 py-2 rounded-md font-semibold"><?php echo e(translate('Join the marketplace')); ?></a>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Contacts -->
                    <div>
            <h3 class="font-bold mb-2">Contacts</h3>
            <p>12 rue des Lilas, 14000 Caen</p>
            <p><?php echo e(get_setting('contact_phone')); ?></p>
            <p>support@cadomarket.fr</p>
          
  <?php if(get_setting('show_social_links')): ?>
    <div class="flex space-x-3 mt-2 justify-center sm:justify-start">

        <?php if(!empty(get_setting('facebook_link'))): ?>
            <a href="<?php echo e(get_setting('facebook_link')); ?>" target="_blank">
                <img src="https://img.icons8.com/ios-filled/24/ffffff/facebook--v1.png" class="w-6 h-6"/>
            </a>
        <?php endif; ?>

        <?php if(!empty(get_setting('instagram_link'))): ?>
            <a href="<?php echo e(get_setting('instagram_link')); ?>" target="_blank">
                <img src="https://img.icons8.com/ios-filled/24/ffffff/instagram-new.png" class="w-6 h-6"/>
            </a>
        <?php endif; ?>

        <?php if(!empty(get_setting('linkedin_link'))): ?>
            <a href="<?php echo e(get_setting('linkedin_link')); ?>" target="_blank">
                <img src="https://img.icons8.com/ios-filled/24/ffffff/linkedin.png" class="w-6 h-6"/>
            </a>
        <?php endif; ?>

        <?php if(!empty(get_setting('twitter_link'))): ?>
            <a href="<?php echo e(get_setting('twitter_link')); ?>" target="_blank">
                <img src="https://img.icons8.com/ios-filled/24/ffffff/twitterx.png" class="w-6 h-6"/>
            </a>
        <?php endif; ?>

        <?php if(!empty(get_setting('youtube_link'))): ?>
            <a href="<?php echo e(get_setting('youtube_link')); ?>" target="_blank">
                <img src="https://img.icons8.com/ios-filled/24/ffffff/youtube-play.png" class="w-6 h-6"/>
            </a>
        <?php endif; ?>

    </div>
<?php endif; ?>

          </div>
        </div>

               
                 <div class="container mx-auto mt-10 flex flex-wrap justify-center space-x-2 payment bg-blue-650 border-2 border-gray-300 border-opacity-50 rounded-lg p-4 max-w-6xl">
          <span class="bg-white text-black px-3 py-1 rounded-md">CB</span>
          <span class="bg-white text-black px-3 py-1 rounded-md">Visa</span>
          <span class="bg-white text-black px-3 py-1 rounded-md">Mastercard</span>
          <span class="bg-white text-black px-3 py-1 rounded-md">PayPal</span>
          <span class="bg-white text-black px-3 py-1 rounded-md">Mondial Relay</span>
          <span class="bg-white text-black px-3 py-1 rounded-md">Colissimo</span>
          <span class="bg-white text-black px-3 py-1 rounded-md">Retrait marché</span>
        </div>
                
            </div>
        </div>

        <!-- Bottom Dark Section -->
        <div class="bg-blue-900 py-4 text-xs">
            <div class="container mx-auto flex flex-col sm:flex-row justify-between items-center space-y-3 sm:space-y-0 px-4 sm:px-0">
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
                    <a href="<?php echo e(route('terms')); ?>" class="hover:underline text-white"><?php echo e(translate('Terms & conditions')); ?></a>
                    <a href="<?php echo e(route('returnpolicy')); ?>" class="hover:underline text-white"><?php echo e(translate('Return Policy')); ?></a>
                    <a href="" class="hover:underline text-white"><?php echo e(translate('Privacy Policy')); ?></a>
                    <a href="" class="hover:underline text-white"><?php echo e(translate('Cookies')); ?></a>
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
                    <span><?php echo e(App::getLocale() == 'fr' ? 'Français' : 'English'); ?></span>
                    <span><?php echo e(translate('€ EUR')); ?></span>
                </div>
                <div>
          © 2025 CadoMarket · Fabriqué en Normandie
        </div>
            </div>
        </div>
    </footer>
    <!-- Footer End -->

    <!-- Mobile Bottom Nav -->
    <!-- Keep the original mobile navigation as it was -->
    <div class="aiz-mobile-bottom-nav d-xl-none fixed-bottom border-t border-l border-r mx-auto mb-2 bg-white/90 backdrop-blur-sm">
        <div class="grid grid-cols-5 gap-1 items-center p-1">
            <!-- Home -->
            <div class="text-center">
                <a href="<?php echo e(route('home')); ?>" class="text-gray-500 hover:text-primary d-block py-2 <?php echo e(areActiveRoutes(['home'],'text-primary')); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" class="mx-auto <?php echo e(areActiveRoutes(['home'],'text-primary fill-current')); ?>">
                        <g id="Group_24768" data-name="Group 24768" transform="translate(3495.144 -602)">
                            <path id="Path_2916" data-name="Path 2916" d="M15.3,5.4,9.561.481A2,2,0,0,0,8.26,0H7.74a2,2,0,0,0-1.3.481L.7,5.4A2,2,0,0,0,0,6.92V14a2,2,0,0,0,2,2H14a2,2,0,0,0,2-2V6.92A2,2,0,0,0,15.3,5.4M10,15H6V9A1,1,0,0,1,7,8H9a1,1,0,0,1,1,1Zm5-1a1,1,0,0,1-1,1H11V9A2,2,0,0,0,9,7H7A2,2,0,0,0,5,9v6H2a1,1,0,0,1-1-1V6.92a1,1,0,0,1,.349-.76l5.74-4.92A1,1,0,0,1,7.74,1h.52a1,1,0,0,1,.651.24l5.74,4.92A1,1,0,0,1,15,6.92Z" transform="translate(-3495.144 602)" fill="currentColor"/>
                        </g>
                    </svg>
                    <span class="block mt-1 text-xs font-bold"><?php echo e(translate('Home')); ?></span>
                </a>
            </div>
            <!-- Categories -->
            <div class="text-center">
                <a href="<?php echo e(route('categories.all')); ?>" class="text-gray-500 hover:text-primary d-block py-2 <?php echo e(areActiveRoutes(['categories.all'],'text-primary')); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" class="mx-auto <?php echo e(areActiveRoutes(['categories.all'],'text-primary fill-current')); ?>">
                        <g id="Group_25497" data-name="Group 25497" transform="translate(3373.432 -602)">
                            <path id="Path_2917" data-name="Path 2917" d="M126.713,0h-5V5a2,2,0,0,0,2,2h3a2,2,0,0,0,2-2V2a2,2,0,0,0-2-2m1,5a1,1,0,0,1-1,1h-3a1,1,0,0,1-1-1V1h4a1,1,0,0,1,1,1Z" transform="translate(-3495.144 602)" fill="currentColor"/>
                            <path id="Path_2918" data-name="Path 2918" d="M144.713,18h-3a2,2,0,0,0-2,2v3a2,2,0,0,0,2,2h5V20a2,2,0,0,0-2-2m1,6h-4a1,1,0,0,1-1-1V20a1,1,0,0,1,1-1h3a1,1,0,0,1,1,1Z" transform="translate(-3504.144 593)" fill="currentColor"/>
                            <path id="Path_2919" data-name="Path 2919" d="M143.213,0a3.5,3.5,0,1,0,3.5,3.5,3.5,3.5,0,0,0-3.5-3.5m0,6a2.5,2.5,0,1,1,2.5-2.5,2.5,2.5,0,0,1-2.5,2.5" transform="translate(-3504.144 602)" fill="currentColor"/>
                            <path id="Path_2920" data-name="Path 2920" d="M125.213,18a3.5,3.5,0,1,0,3.5,3.5,3.5,3.5,0,0,0-3.5-3.5m0,6a2.5,2.5,0,1,1,2.5-2.5,2.5,2.5,0,0,1-2.5,2.5" transform="translate(-3495.144 593)" fill="currentColor"/>
                        </g>
                    </svg>
                    <span class="block mt-1 text-xs font-bold"><?php echo e(translate('Categories')); ?></span>
                </a>
            </div>
            <?php if(Auth::check() && auth()->user()->user_type == 'customer'): ?>
                <!-- Cart -->
                <?php
                    $count = count(get_user_cart());
                ?>
                <div class="text-center">
                    <a href="<?php echo e(route('cart')); ?>" class="text-gray-500 hover:text-primary d-block py-2 <?php echo e(areActiveRoutes(['cart'],'text-primary')); ?>">
                        <span class="relative inline-block">
                            <svg id="Group_25499" data-name="Group 25499" xmlns="http://www.w3.org/2000/svg" width="16.001" height="16" viewBox="0 0 16.001 16" class="mx-auto <?php echo e(areActiveRoutes(['cart'],'text-primary fill-current')); ?>">
                                <defs><clipPath id="clip-pathw"><rect id="Rectangle_1383" width="16" height="16" fill="#91919c"/></clipPath></defs>
                                <g id="Group_8095" transform="translate(0 0)" clip-path="url(#clip-pathw)">
                                    <path id="Path_2926" d="M8,24a2,2,0,1,0,2,2,2,2,0,0,0-2-2m0,3a1,1,0,1,1,1-1,1,1,0,0,1-1,1" transform="translate(-3 -11.999)" fill="currentColor"/>
                                    <path id="Path_2927" d="M24,24a2,2,0,1,0,2,2,2,2,0,0,0-2-2m0,3a1,1,0,1,1,1-1,1,1,0,0,1-1,1" transform="translate(-10.999 -11.999)" fill="currentColor"/>
                                    <path id="Path_2928" d="M15.923,3.975A1.5,1.5,0,0,0,14.5,2h-9a.5.5,0,1,0,0,1h9a.507.507,0,0,1,.129.017.5.5,0,0,1,.355.612l-1.581,6a.5.5,0,0,1-.483.372H5.456a.5.5,0,0,1-.489-.392L3.1,1.176A1.5,1.5,0,0,0,1.632,0H.5a.5.5,0,1,0,0,1H1.544a.5.5,0,0,1,.489.392L3.9,9.826A1.5,1.5,0,0,0,5.368,11h7.551a1.5,1.5,0,0,0,1.423-1.026Z" transform="translate(0 -0.001)" fill="currentColor"/>
                                </g>
                            </svg>
                            <?php if($count > 0): ?>
                                <span class="absolute -top-1 -right-1 inline-flex items-center justify-center w-2 h-2 bg-primary rounded-full"></span>
                            <?php endif; ?>
                        </span>
                        <span class="block mt-1 text-xs font-bold"><?php echo e(translate('Cart')); ?> (<span class="cart-count"><?php echo e($count); ?></span>)</span>
                    </a>
                </div>
                <!-- Notifications -->
                <div class="text-center">
                    <a href="<?php echo e(route('customer.all-notifications')); ?>" class="text-gray-500 hover:text-primary d-block py-2 <?php echo e(areActiveRoutes(['customer.all-notifications'],'text-primary')); ?>">
                        <span class="relative inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13.6" height="16" viewBox="0 0 13.6 16" class="mx-auto <?php echo e(areActiveRoutes(['customer.all-notifications'],'text-primary fill-current')); ?>">
                                <path id="ecf3cc267cd87627e58c1954dc6fbcc2" d="M5.488,14.056a.617.617,0,0,0-.8-.016.6.6,0,0,0-.082.855A2.847,2.847,0,0,0,6.835,16h0l.174-.007a2.846,2.846,0,0,0,2.048-1.1h0l.053-.073a.6.6,0,0,0-.134-.782.616.616,0,0,0-.862.081,1.647,1.647,0,0,1-.334.331,1.591,1.591,0,0,1-2.222-.331H5.55ZM6.828,0C4.372,0,1.618,1.732,1.306,4.512h0v1.45A3,3,0,0,1,.6,7.37a.535.535,0,0,0-.057.077A3.248,3.248,0,0,0,0,9.088H0l.021.148a3.312,3.312,0,0,0,.752,2.2,3.909,3.909,0,0,0,2.5,1.232,32.525,32.525,0,0,0,7.1,0,3.865,3.865,0,0,0,2.456-1.232A3.264,3.264,0,0,0,13.6,9.249h0v-.1a3.361,3.361,0,0,0-.582-1.682h0L12.96,7.4a3.067,3.067,0,0,1-.71-1.408h0V4.54l-.039-.081a.612.612,0,0,0-1.132.208h0v1.45a.363.363,0,0,0,0,.077,4.21,4.21,0,0,0,.979,1.957,2.022,2.022,0,0,1,.312,1h0v.155a2.059,2.059,0,0,1-.468,1.373,2.656,2.656,0,0,1-1.661.788,32.024,32.024,0,0,1-6.870,0,2.663,2.663,0,0,1-1.7-.824,2.037,2.037,0,0,1-.447-1.33h0V9.151a2.1,2.1,0,0,1,.305-1.007A4.212,4.212,0,0,0,2.569,6.187a.363.363,0,0,0,0-.077h0V4.653a4.157,4.157,0,0,1,4.2-3.442,4.608,4.608,0,0,1,2.257.584h0l.084.042A.615.615,0,0,0,9.649,1.8.6.6,0,0,0,9.624.739,5.8,5.8,0,0,0,6.828,0Z" fill="currentColor"/>
                            </svg>
                            <?php if(Auth::check() && count(Auth::user()->unreadNotifications) > 0): ?>
                                <span class="absolute -top-1 -right-1 inline-flex items-center justify-center w-2 h-2 bg-primary rounded-full"></span>
                            <?php endif; ?>
                        </span>
                        <span class="block mt-1 text-xs font-bold"><?php echo e(translate('Notifications')); ?></span>
                    </a>
                </div>
            <?php endif; ?>
            <!-- Account -->
            <div class="text-center">
                <?php if(Auth::check()): ?>
                    <?php if(isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-gray-500 hover:text-primary d-block py-2">
                            <span class="mx-auto block">
                                <?php if($user->avatar_original != null): ?>
                                    <img src="<?php echo e($user_avatar); ?>" alt="<?php echo e(translate('avatar')); ?>" class="rounded-full w-5 h-5">
                                <?php else: ?>
                                    <img src="<?php echo e(static_asset('assets/img/avatar-place.png')); ?>" alt="<?php echo e(translate('avatar')); ?>" class="rounded-full w-5 h-5">
                                <?php endif; ?>
                            </span>
                            <span class="block mt-1 text-xs font-bold"><?php echo e(translate('My Account')); ?></span>
                        </a>
                    <?php elseif(isSeller()): ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="text-gray-500 hover:text-primary d-block py-2">
                            <span class="mx-auto block">
                                <?php if($user->avatar_original != null): ?>
                                    <img src="<?php echo e($user_avatar); ?>" alt="<?php echo e(translate('avatar')); ?>" class="rounded-full w-5 h-5">
                                <?php else: ?>
                                    <img src="<?php echo e(static_asset('assets/img/avatar-place.png')); ?>" alt="<?php echo e(translate('avatar')); ?>" class="rounded-full w-5 h-5">
                                <?php endif; ?>
                            </span>
                            <span class="block mt-1 text-xs font-bold"><?php echo e(translate('My Account')); ?></span>
                        </a>
                    <?php else: ?>
                        <a href="javascript:void(0)" class="text-gray-500 hover:text-primary d-block py-2 mobile-side-nav-thumb" data-toggle="class-toggle" data-backdrop="static" data-target=".aiz-mobile-side-nav">
                            <span class="mx-auto block">
                                <?php if($user->avatar_original != null): ?>
                                    <img src="<?php echo e($user_avatar); ?>" alt="<?php echo e(translate('avatar')); ?>" class="rounded-full w-5 h-5">
                                <?php else: ?>
                                    <img src="<?php echo e(static_asset('assets/img/avatar-place.png')); ?>" alt="<?php echo e(translate('avatar')); ?>" class="rounded-full w-5 h-5">
                                <?php endif; ?>
                            </span>
                            <span class="block mt-1 text-xs font-bold"><?php echo e(translate('My Account')); ?></span>
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('user.login')); ?>" class="text-gray-500 hover:text-primary d-block py-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" class="mx-auto <?php echo e(areActiveRoutes(['user.login'],'text-primary fill-current')); ?>">
                            <g id="Group_8094" data-name="Group 8094" transform="translate(3176 -602)">
                                <path id="Path_2924" d="M331.144,0a4,4,0,1,0,4,4,4,4,0,0,0-4-4m0,7a3,3,0,1,1,3-3,3,3,0,0,1-3,3" transform="translate(-3499.144 602)" fill="currentColor"/>
                                <path id="Path_2925" d="M332.144,20h-10a3,3,0,0,0,0,6h10a3,3,0,0,0,0-6m0,5h-10a2,2,0,0,1,0-4h10a2,2,0,0,1,0,4" transform="translate(-3495.144 592)" fill="currentColor"/>
                            </g>
                        </svg>
                        <span class="block mt-1 text-xs font-bold"><?php echo e(translate('My Account')); ?></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if(Auth::check() && auth()->user()->user_type == 'customer'): ?>
        <!-- User Side Nav -->
        <div class="aiz-mobile-side-nav collapse-sidebar-wrap sidebar-xl d-xl-none z-1035">
            <div class="overlay dark c-pointer overlay-fixed" data-toggle="class-toggle" data-backdrop="static" data-target=".aiz-mobile-side-nav" data-same=".mobile-side-nav-thumb"></div>
            <div class="collapse-sidebar bg-white">
                <?php echo $__env->make('frontend.inc.user_side_nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    <?php endif; ?>

<?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/inc/footer.blade.php ENDPATH**/ ?>