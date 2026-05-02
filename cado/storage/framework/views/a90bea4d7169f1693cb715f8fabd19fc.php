    <!-- Top Bar Banner -->
    <?php
        $topbar_banner = get_setting('topbar_banner');
        $topbar_banner_medium = get_setting('topbar_banner_medium');
        $topbar_banner_small = get_setting('topbar_banner_small');
        $topbar_banner_asset = uploaded_asset($topbar_banner);
    ?>
    <?php if($topbar_banner != null): ?>
        <div class="position-relative top-banner removable-session z-1035 d-none" data-key="top-banner"
            data-value="removed">
            <a href="<?php echo e(get_setting('topbar_banner_link')); ?>" class="d-block text-reset h-40px h-lg-60px">
                <!-- For Large device -->
                <img src="<?php echo e($topbar_banner_asset); ?>" class="d-none d-xl-block img-fit h-100" alt="<?php echo e(translate('topbar_banner')); ?>">
                <!-- For Medium device -->
                <img src="<?php echo e($topbar_banner_medium != null ? uploaded_asset($topbar_banner_medium) : $topbar_banner_asset); ?>"
                    class="d-none d-md-block d-xl-none img-fit h-100" alt="<?php echo e(translate('topbar_banner')); ?>">
                <!-- For Small device -->
                <img src="<?php echo e($topbar_banner_small != null ? uploaded_asset($topbar_banner_small) : $topbar_banner_asset); ?>"
                    class="d-md-none img-fit h-100" alt="<?php echo e(translate('topbar_banner')); ?>">
            </a>
            <button class="btn text-white h-100 absolute-top-right set-session" data-key="top-banner"
                data-value="removed" data-toggle="remove-parent" data-parent=".top-banner">
                <i class="la la-close la-2x"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- Top Bar -->
    <div class="top-navbar bg-white z-1035 h-35px h-sm-auto">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col">
                    <ul class="list-inline d-flex justify-content-between justify-content-lg-start mb-0">
                        <!-- Language switcher -->
                        <!--<?php if(get_setting('show_language_switcher') == 'on'): ?>-->
                        <!--    <li class="list-inline-item dropdown mr-4" id="lang-change">-->

                        <!--        <a href="javascript:void(0)" class="dropdown-toggle text-secondary fs-12 py-2"-->
                        <!--            data-toggle="dropdown" data-display="static">-->
                        <!--            <span class=""><?php echo e($system_language->name); ?></span>-->
                        <!--        </a>-->
                        <!--        <ul class="dropdown-menu dropdown-menu-left">-->
                        
                        <!--            <?php $__currentLoopData = get_all_active_language(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>-->
                        <!--                <li>-->
                        <!--                    <a href="javascript:void(0)" data-flag="<?php echo e($language->code); ?>"-->
                        <!--                        class="dropdown-item <?php if($system_language->code == $language->code): ?> active <?php endif; ?>">-->
                        <!--                        <img src="<?php echo e(static_asset('assets/img/placeholder.jpg')); ?>"-->
                        <!--                            data-src="<?php echo e(static_asset('assets/img/flags/' . $language->code . '.png')); ?>"-->
                        <!--                            class="mr-1 lazyload" alt="<?php echo e($language->name); ?>" height="11">-->
                        <!--                        <span class="language"><?php echo e($language->name); ?></span>-->
                        <!--                    </a>-->
                        <!--                </li>-->
                        <!--            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>-->
                        <!--        </ul>-->
                        <!--    </li>-->
                        <!--<?php endif; ?>-->
                       <?php
    $locale = session('locale', env('DEFAULT_LANGUAGE', config('app.locale')));
    $languages = \App\Models\Language::where('status', 1)->get();
?>

<!-- Google Translate Container -->
<div id="google_translate_element" style="display: none;"></div>

<!-- Language Select Dropdown -->
<style>
    .lang-select {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .lang-select label {
        font-weight: 500;
        font-size: 14px;
        margin-bottom: 0;
    }

    .lang-select select {
        padding: 6px 12px;
        border-radius: 6px;
        border: none;
        font-size: 14px;
        /*background-color: #f8f9fa;*/
        color: #495057;
        transition: border-color 0.3s;
    }

    .lang-select select:focus {
        border-color: #80bdff;
        outline: none;
    }
    :root{
  --cm-blue:#0E5CD8;
  --cm-red:#D61F26;
  --cm-gold:#F2C300;
  --cm-dark:#475569;
  --cm-bg:#F3F4F6;
  --cm-white:#FFFFFF;
  --cm-border:#E2E8F0;
  --cm-text:#0f172a;
  --cm-muted:#64748b;
}

*{box-sizing:border-box}
html,body{height:100%}
.cm-body{margin:0;background:linear-gradient(to bottom,var(--cm-bg),#F8FAFC);color:var(--cm-text);font-family:Inter,system-ui,Segoe UI,Helvetica,Arial,sans-serif}

/* Containers & headings */
.cm-container{max-width:1200px;margin:0 auto;padding:0 16px}
.cm-section{margin-top:16px}
.cm-section-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px}
.cm-section-head h3{margin:0;font-size:18px}
.cm-link-blue{color:var(--cm-blue);text-decoration:none;font-size:14px}
.cm-dot{opacity:.5;margin:0 6px}

/* Header */
.cm-header-top{background:var(--cm-red);color:#fff}
.cm-header-row{display:flex;align-items:center;gap:12px;padding:12px 16px}
.cm-logo{display:flex;align-items:center;justify-content:center;width:45px;height:34px;border-radius:12px;background:var(--cm-blue)}
.cm-search{margin-left:auto;position:relative;display:none;max-width:520px;width:100%}
.cm-search--mobile{display:block}
.cm-input{width:100%;padding:10px 14px 10px 40px;border:1px solid rgba(255,255,255,.2);border-radius:16px;background:#fff;color:#0f172a;box-shadow:0 1px 2px rgba(0,0,0,.06)}
.cm-search-icon{width:20px;height:20px;color:#94a3b8;position:absolute;left:12px;top:50%;transform:translateY(-50%)}
.cm-actions{margin-left:auto;display:flex;align-items:center;gap:8px}
.cm-actions-label{display:none;font-size:14px;color:#fff}
.cm-icon-btn{border:0;background:rgba(255,255,255,.12);color:#fff;border-radius:999px;padding:8px;display:flex;align-items:center;justify-content:center}
.cm-icon-btn svg{width:20px;height:20px}
.cm-wave{display:block;width:100%}
.cm-wave path{fill:var(--cm-blue)}

.cm-subnav{background:var(--cm-blue);color:#fff}
.cm-subnav-row{display:flex;align-items:center;gap:8px;padding:8px 0}
.cm-pill,.cm-link{display:flex;align-items:center;gap:8px;color:#fff;background:transparent;border:0;padding:6px 12px;border-radius:999px;opacity:.96;text-decoration:none}
.cm-pill{border:1px solid rgba(255,255,255,.25);background:rgba(255,255,255,.1)}
.cm-pill--active{background:#fff;color:var(--cm-blue);border-color:#fff}

/* Mobile search bar */
.cm-search-mobile{display:block;background:#fff;border-bottom:1px solid var(--cm-border);padding:12px 0}

/* Benefits */
.cm-benefits{display:grid;grid-template-columns:1fr;gap:8px;margin-top:12px}
.cm-benefit{
  text-align:center;font-size:14px;border-radius:12px;padding:10px 12px;
  background:#FFF6F6;border:1px solid #FFD7D7;color:#7a0f12
}

/* Horizontal rails & stories */
.cm-hscroll{display:flex;gap:12px;overflow-x:auto;padding-bottom:8px;scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch}
.cm-hscroll>*{scroll-snap-align:start}
.cm-story{background:transparent;border:0;padding:0;display:flex;flex-direction:column;align-items:center;gap:6px;cursor:pointer}
.cm-story-avatar{width:64px;height:64px;border-radius:999px;border:2px solid #e5e7eb;background:#f3f4f6;display:flex;align-items:center;justify-content:center;font-size:18px;box-shadow:0 1px 2px rgba(0,0,0,.06)}
.cm-active{background:#EAF1FF;border-color:var(--cm-blue);color:var(--cm-blue)}
.cm-story-name{max-width:80px;text-align:center;font-size:12px;color:#334155;display:block}
.cm-suggest{border:1px dashed var(--cm-border);background:#fff;border-radius:10px;padding:8px 10px;font-size:12px;color:#334155}

/* Chips + sort */
.cm-chipsbar{margin-top:10px;display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.cm-chip{border:1px solid var(--cm-border);background:#fff;color:#334155;border-radius:999px;padding:8px 12px;font-size:14px}
.cm-chip--blue{background:#EAF1FF;border-color:#D5E3FF;color:var(--cm-blue)}
.cm-sort{margin-left:auto;display:flex;align-items:center;gap:8px}
.cm-select{padding:8px 10px;border:1px solid var(--cm-border);border-radius:10px;background:#fff}

/* Tiles livraison */
.cm-tiles{display:grid;grid-template-columns:1fr;gap:12px;margin-top:14px}
.cm-tile{position:relative;border-radius:16px;overflow:hidden;color:#fff;padding:14px;border:1px solid #D6E2FF;box-shadow:0 1px 2px rgba(0,0,0,.06)}
.cm-tile--blue{background:var(--cm-blue)}
.cm-tile--red{background:var(--cm-red)}
.cm-tile-head{display:flex;align-items:center;gap:10px}
.cm-tile-ico{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center}
.cm-tile-title{font-size:20px;font-weight:700;line-height:1.1}
.cm-tile-sub{font-size:13px;opacity:.9}
.cm-tile-wave{display:block;width:100%;margin-top:8px}
.cm-tile--blue .cm-tile-wave path{fill:var(--cm-red)}
.cm-tile--red .cm-tile-wave path{fill:var(--cm-blue)}
.cm-btn--white{background:#fff;color:#0f172a;border:1px solid rgba(255,255,255,.35);border-radius:999px;padding:8px 12px;font-size:14px;text-decoration:none;display:inline-block;margin-top:10px}

/* Promos du jour (mini-cards) */
.cm-promoday{margin-top:16px}
.cm-rail{display:flex;gap:12px;overflow-x:auto;padding-bottom:8px;scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch}
.cm-rail>*{scroll-snap-align:start}
.cm-rail--promo { margin-top: 8px }
.cm-mini {
  min-width: 220px;
  background:#fff;
  border:1px solid var(--cm-border);
  border-radius:14px;
  box-shadow:0 1px 2px rgba(0,0,0,.06);
  overflow:hidden;
  display:flex;
  gap:10px;
  padding:10px;
  align-items:center;
}
.cm-mini-media {
  width:64px;height:64px;flex:0 0 64px;
  background:#e2e8f0;border-radius:10px;
  display:flex;align-items:center;justify-content:center;
  font-size:30px;
}
.cm-mini-body { min-width:0; position:relative; padding-right:54px }
.cm-mini-title { margin:0 0 4px; font-size:14px; line-height:1.25; white-space:nowrap; overflow:hidden; text-overflow:ellipsis }
.cm-mini-row { display:flex; align-items:center; gap:6px }
.cm-price{font-weight:700}
.cm-price-old{color:#94a3b8;text-decoration:line-through;margin-left:6px}
.cm-discount {
  position:absolute; right:8px; top:6px;
  background:#D61F26; color:#fff; font-size:11px;
  border-radius:999px; padding:3px 8px
}

/* Cards (actus / produits) */
.cm-card{background:#fff;border:1px solid var(--cm-border);border-radius:16px;box-shadow:0 1px 2px rgba(0,0,0,.06);overflow:hidden}
.cm-news{min-width:256px}
.cm-news .cm-news-media{position:relative;height:128px;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-size:42px}
.cm-tag{position:absolute;left:8px;top:8px;font-size:12px;padding:4px 8px;border-radius:999px;color:#fff}
.cm-tag--red{background:var(--cm-red)}
.cm-tag--blue{background:var(--cm-blue)}
.cm-card-body{padding:12px}
.cm-card-title{margin:8px 0 4px;font-size:16px}
.cm-card-excerpt{margin:0;color:var(--cm-muted);font-size:14px}
.cm-reactions{display:flex;gap:8px;margin-top:10px}
.cm-chip{border:1px solid var(--cm-border);background:#fff;border-radius:10px;padding:6px 8px;font-size:12px;color:#334155}

/* Products */
.cm-grid-products{display:grid;grid-template-columns:repeat(2,1fr);gap:12px}
.cm-product{position:relative}
.cm-badges{position:absolute;left:8px;top:8px;display:flex;gap:6px;z-index:1}
.cm-badge{font-size:11px;color:#fff;border-radius:999px;padding:4px 8px}
.cm-badge--blue{background:var(--cm-blue)}
.cm-badge--red{background:var(--cm-red)}
.cm-badge--gold{background:var(--cm-gold)}
.cm-media-square{aspect-ratio:1/1;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-size:42px}
.cm-body{padding:12px}
.cm-title{margin:6px 0 4px;font-size:15px}
.cm-row{display:flex;align-items:center;justify-content:space-between;margin-top:6px}
.cm-btn{display:inline-block;border-radius:999px;padding:8px 12px;font-size:14px;text-decoration:none;border:1px solid var(--cm-border);background:#fff;color:#0f172a}
.cm-btn--red{background:var(--cm-red);border-color:var(--cm-red);color:#fff}

/* Marques partenaires */
.cm-brands{margin-top:16px}
.cm-brands-rail{
  display:flex;gap:12px;overflow-x:auto;padding:8px 0;
  scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch
}
.cm-brands-rail > *{scroll-snap-align:start}
.cm-brand{
  min-width:160px;height:72px;border:1px solid var(--cm-border);border-radius:12px;
  background:#fff;display:flex;align-items:center;justify-content:center;
  color:#334155;font-weight:600;box-shadow:0 1px 2px rgba(0,0,0,.04)
}

/* FAB (panier flottant desktop) */
.cm-fab{
  display:none;position:fixed;right:20px;bottom:20px;width:52px;height:52px;border-radius:999px;
  background:var(--cm-red);color:#fff;border:0;box-shadow:0 8px 20px rgba(214,31,38,.3);font-size:22px;cursor:pointer
}

/* Bottom nav mobile */
.cm-bottomnav{position:fixed;left:0;right:0;bottom:0;background:#fff;border-top:1px solid var(--cm-border);z-index:30}
.cm-bottomnav-grid{max-width:420px;margin:0 auto;display:grid;grid-template-columns:repeat(5,1fr);font-size:11px;color:#334155}
.cm-bottomnav-item{display:flex;flex-direction:column;align-items:center;gap:4px;padding:8px 0;background:transparent;border:0}
.search-input-box{
    border-radius: 20px;
}
/* Responsive */
@media (min-width:768px){
  .cm-search{display:block}
  .cm-actions-label{display:inline}
  .cm-benefits{grid-template-columns:repeat(3,1fr)}
  .cm-tiles{grid-template-columns:repeat(2,1fr)}
  .cm-fab{display:flex;align-items:center;justify-content:center}
  .cm-search-mobile{display:none}
}
@media (min-width:1024px){
  .cm-grid-products{grid-template-columns:repeat(3,1fr);gap:16px}
}

</style>
<?php
    $locale = session('locale', env('DEFAULT_LANGUAGE', config('app.locale')));
    $languages = \App\Models\Language::where('status', 1)->get();
?>
<div class="lang-select my-3 flex items-center space-x-2" style="margin-top:0 !important;">
    <span class="flex items-center text-gray-700 font-medium">
        <i class="fas fa-globe mr-1"></i> <?php echo e(translate('Translate')); ?>

    </span>
    <label for="language" class="sr-only"><?php echo e(translate('Language')); ?>:</label>
    <select id="language" onchange="changeLanguage(this.value)" class="border rounded px-2 py-1">
        <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($language->app_lang_code); ?>"
                    <?php if($locale == $language->app_lang_code): ?> selected <?php endif; ?>>
                <?php echo e($language->name); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<div id="google_translate_element" style="display: none;"></div>

<!-- Google Translate Script -->
<script type="text/javascript">
    function googleTranslateElementInit() {
        try {
            new google.translate.TranslateElement({
                pageLanguage: 'fr', // Default to French
                includedLanguages: '<?php echo e($languages->pluck('app_lang_code')->implode(',')); ?>', // e.g., 'fr,en'
                autoDisplay: false
            }, 'google_translate_element');
            console.log('Google Translate initialized successfully');
        } catch (error) {
            console.error('Failed to initialize Google Translate:', error);
        }
    }

    function changeGoogleLanguage(lang) {
        console.log('Attempting to change language to:', lang);
        const maxAttempts = 10; // Limit polling attempts
        let attempts = 0;
        const tryChange = setInterval(() => {
            const select = document.querySelector(".goog-te-combo");
            if (select) {
                console.log('Found .goog-te-combo, setting to:', lang);
                select.value = lang;
                select.dispatchEvent(new Event("change"));
                clearInterval(tryChange);
            } else if (attempts >= maxAttempts) {
                console.error('Google Translate dropdown not found after', maxAttempts, 'attempts');
                clearInterval(tryChange);
                // Fallback: Notify user
                alert('Translation failed. Please try again or check your network.');
            } else {
                console.log('.goog-te-combo not found yet, attempt', attempts + 1);
                attempts++;
            }
        }, 300);
    }

    function changeLanguage(lang) {
        // Apply Google Translate
        changeGoogleLanguage(lang);

        // Update session locale via AJAX
        fetch('<?php echo e(route('language.change')); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
            },
            body: JSON.stringify({ locale: lang })
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            console.log('Locale updated:', data);
            location.reload(); // Reload to apply server-side changes
        })
        .catch(error => {
            console.error('Error updating locale:', error);
            alert('Failed to update language. Please try again.');
        });
    }

    // Auto apply language on page load
    window.addEventListener("load", function () {
        const defaultLang = "<?php echo e($locale); ?>";
        console.log('Applying default language:', defaultLang);
        setTimeout(() => {
            changeGoogleLanguage(defaultLang);
        }, 1000);
    });
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" onerror="console.error('Failed to load Google Translate script')"></script>

<!-- Font Awesome for icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<!-- Hide Google UI -->
<style>
    .goog-te-banner-frame.skiptranslate,
    .skiptranslate,
    #goog-gt-tt,
    .goog-te-balloon-frame {
        display: none !important;
    }

    body {
        top: 0px !important;
    }

    .goog-logo-link,
    .goog-te-gadget span {
        display: none !important;
    }
    /* Hamburger Menu and Mobile Sub-Navigation Menu */
/* Hamburger Menu and Mobile Sub-Navigation Menu */
.cm-hamburger {
    display: none;
    cursor: pointer;
}

.cm-subnav-menu {
    transition: transform 0.3s ease-in-out;
}

.cm-subnav-menu .collapse-sidebar {
    background: #fff;
    width: 280px;
    height: 100%;
    position: fixed;
    top: 0;
    right: 0;
    transform: translateX(100%);
    overflow-y: auto;
    z-index: 1036; /* Higher than aiz-top-menu-sidebar */
}

.cm-subnav-menu.active .collapse-sidebar {
    transform: translateX(0);
}

.cm-subnav-menu .overlay {
    background: rgba(0, 0, 0, 0.5);
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 1035;
}

.cm-subnav-menu ul li a.active {
    color: var(--cm-blue);
    background: rgba(14, 92, 216, 0.1);
}

/* Responsive Adjustments */
@media (max-width: 767px) {
    .cm-hamburger {
        display: flex;
    }
    .cm-subnav {
        display: none !important;
    }
    .cm-actions {
        margin-left: 0;
    }
}
</style>


                        <!-- Currency Switcher -->
                        <?php if(get_setting('show_currency_switcher') == 'on'): ?>
                            <li class="list-inline-item dropdown ml-auto ml-lg-0 mr-0" id="currency-change">
                                <?php
                                    $system_currency = get_system_currency();
                                 
                                ?>

                                <a href="javascript:void(0)" class="dropdown-toggle text-secondary fs-12 py-2"
                                    data-toggle="dropdown" data-display="static">
                                    <?php echo e($system_currency->name); ?>

                                </a>
                                <ul class="dropdown-menu dropdown-menu-right dropdown-menu-lg-left">
                                    <?php $__currentLoopData = get_all_active_currency(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li>
                                            <a class="dropdown-item <?php if($system_currency->code == $currency->code): ?> active <?php endif; ?>"
                                                href="javascript:void(0)"
                                                data-currency="<?php echo e($currency->code); ?>"><?php echo e($currency->name); ?>

                                                (<?php echo e($currency->symbol); ?>)</a>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </li>
                        <?php endif; ?>

                    </ul>
                </div>

                <div class="col-6 text-right d-none d-lg-block">
                    <ul class="list-inline mb-0 h-100 d-flex justify-content-end align-items-center">
                        <?php if(get_setting('vendor_system_activation') == 1): ?>
                            <!-- Become a Seller -->
                            <li class="list-inline-item mr-0 pl-0 py-2">
                                <a href="<?php echo e(route(get_setting('seller_registration_verify') === '1' ? 'shop-reg.verification' : 'shops.create')); ?>"
                                    class="text-secondary fs-12 pr-3 d-inline-block border-width-2 border-right"><?php echo e(translate('Become a Seller !')); ?></a>
                            </li>
                            
                            <!-- Seller Login -->
                            <li class="list-inline-item mr-0 pl-0 py-2">
                                <a href="<?php echo e(route('seller.login')); ?>"
                                    class="text-secondary fs-12 pl-3 d-inline-block"><?php echo e(translate('Login to Seller')); ?></a>
                            </li>
                        <?php endif; ?>
                        <?php if(get_setting('helpline_number')): ?>
                            <!-- Helpline -->
                            <li class="list-inline-item ml-3 pl-3 mr-0 pr-0">
                                <a href="tel:<?php echo e(get_setting('helpline_number')); ?>"
                                    class="text-secondary fs-12 d-inline-block py-2">
                                    <span><?php echo e(translate('Helpline')); ?></span>
                                    <span><?php echo e(get_setting('helpline_number')); ?></span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
<header class="cm-header <?php if(get_setting('header_stikcy') == 'on'): ?> sticky-top <?php endif; ?> z-1020 bg-white">
    <div class="cm-header-top">
        <div class="cm-container cm-header-row">
            <!-- Logo -->
            <div class="cm-logo" aria-label="<?php echo e(env('APP_NAME')); ?>" title="<?php echo e(env('APP_NAME')); ?>">
                <?php
                    $header_logo = get_setting('header_logo');
                ?>
                <?php if($header_logo != null): ?>
                    <img src="<?php echo e(uploaded_asset($header_logo)); ?>" alt="<?php echo e(env('APP_NAME')); ?>"
                         class="mw-100 h-30px h-md-40px" height="40">
                <?php else: ?>
                    <svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true">
                        <path d="M6 8h12l-1 12H7L6 8Z" fill="#F2C300"></path>
                        <path d="M9 8a3 3 0 1 1 6 0" fill="none" stroke="#fff" stroke-width="1.6"></path>
                        <circle cx="12" cy="6" r="1.6" fill="#D61F26"></circle>
                    </svg>
                <?php endif; ?>
            </div>

            <!-- Search Bar -->
            <div class="cm-search flex-grow-1 front-header-search d-flex align-items-center bg-white mx-xl-5">
                <div class="position-relative flex-grow-1 px-3 px-lg-0">
                    <form action="<?php echo e(route('search')); ?>" method="GET" class="stop-propagation">
                        <div class="d-flex position-relative align-items-center">
                            <div class="d-lg-none" data-toggle="class-toggle" data-target=".front-header-search">
                                <button class="btn px-2" type="button">
                                    <i class="la la-2x la-long-arrow-left"></i>
                                </button>
                            </div>
                            <div class="search-input-box " style="border-radius:21px">
                                <input type="text" class="cm-input border border-soft-light form-control fs-14 hov-animate-outline"
                                       id="search" name="keyword" <?php if(isset($query)): ?> value="<?php echo e($query); ?>" <?php endif; ?>
                                       placeholder="<?php echo e(translate('Search for products...')); ?>" autocomplete="off">
                                <svg class="cm-search-icon flex item-center" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m20 20-3.5-3.5"></path>
                                </svg>
                            </div>
                        </div>
                    </form>
                    <div class="typed-search-box stop-propagation document-click-d-none d-none bg-white rounded shadow-lg position-absolute left-0 top-100 w-100"
                         style="min-height: 200px">
                        <div class="search-preloader absolute-top-center">
                            <div class="dot-loader">
                                <div></div>
                                <div></div>
                                <div></div>
                            </div>
                        </div>
                        <div class="search-nothing d-none p-3 text-center fs-16"></div>
                        <div id="search-content" class="text-left"></div>
                    </div>
                </div>
            </div>

            <!-- Actions (Account, Cart, etc.) -->
            <div class="cm-actions">
                <!-- Hamburger Menu Toggle for Sub-Navigation (Visible on Mobile) -->
                <button class="cm-icon-btn cm-hamburger d-lg-none" aria-label="Menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 12h18M3 6h18M3 18h18"/>
                    </svg>
                </button>
                <!-- Actions for Desktop -->
                <div class="cm-actions-desktop d-flex align-items-center">
                    <?php if(auth()->guard()->check()): ?>
                        <span class="cm-actions-label"><?php echo e(translate('Account')); ?></span>
                        <button class="cm-icon-btn" aria-label="Profile" data-toggle="dropdown">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M20 21a8 8 0 1 0-16 0"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </button>
                        <!-- User Dropdown -->
                        <div class="dropdown-menu dropdown-menu-right rounded-0">
                            <div class="p-3 bg-light border-bottom">
                                <h6 class="mb-0"><?php echo e(auth()->user()->name); ?></h6>
                            </div>
                            <ul class="list-unstyled no-scrollbar mb-0 text-left">
                                <?php if(isAdmin()): ?>
                                    <li class="border border-top-0">
                                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-dark px-4 fs-14 d-block py-2">
                                            <?php echo e(translate('Dashboard')); ?>

                                        </a>
                                    </li>
                                <?php else: ?>
                                    <li class="border border-top-0">
                                        <a href="<?php echo e(route('dashboard')); ?>" class="text-dark px-4 fs-14 d-block py-2">
                                            <?php echo e(translate('Dashboard')); ?>

                                        </a>
                                    </li>
                                <?php endif; ?>
                                <?php if(isCustomer()): ?>
                                    <li class="border border-top-0">
                                        <a href="<?php echo e(route('purchase_history.index')); ?>" class="text-dark px-4 fs-14 d-block py-2">
                                            <?php echo e(translate('Purchase History')); ?>

                                        </a>
                                    </li>
                                    <?php if(addon_is_activated('preorder')): ?>
                                        <li class="border border-top-0">
                                            <a href="<?php echo e(route('preorder.order_list')); ?>" class="text-dark px-4 fs-14 d-block py-2">
                                                <?php echo e(translate('Preorder List')); ?>

                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <li class="border border-top-0">
                                        <a href="<?php echo e(route('digital_purchase_history.index')); ?>" class="text-dark px-4 fs-14 d-block py-2">
                                            <?php echo e(translate('Downloads')); ?>

                                        </a>
                                    </li>
                                    <?php if(get_setting('conversation_system') == 1): ?>
                                        <li class="border border-top-0">
                                            <a href="<?php echo e(route('conversations.index')); ?>" class="text-dark px-4 fs-14 d-block py-2">
                                                <?php echo e(translate('Conversations')); ?>

                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if(get_setting('wallet_system') == 1): ?>
                                        <li class="border border-top-0">
                                            <a href="<?php echo e(route('wallet.index')); ?>" class="text-dark px-4 fs-14 d-block py-2">
                                                <?php echo e(translate('My Wallet')); ?>

                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <li class="border border-top-0">
                                        <a href="<?php echo e(route('support_ticket.index')); ?>" class="text-dark px-4 fs-14 d-block py-2">
                                            <?php echo e(translate('Support Ticket')); ?>

                                        </a>
                                    </li>
                                <?php endif; ?>
                                <li class="border border-top-0">
                                    <a href="<?php echo e(route('logout')); ?>" class="text-primary px-4 fs-14 d-block py-2">
                                        <?php echo e(translate('Logout')); ?>

                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <span class="cm-actions-label"><?php echo e(translate('Account')); ?></span>
                        <a href="<?php echo e(route('user.login')); ?>" class="cm-icon-btn" aria-label="Login">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M20 21a8 8 0 1 0-16 0"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </a>
                    <?php endif; ?>
                    <a class="cm-icon-btn" href="<?php echo e(route('cart')); ?>" aria-label="Cart" data-hover="dropdown">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="10" cy="20" r="1.8"/>
                            <circle cx="18" cy="20" r="1.8"/>
                            <path d="M2 4h3l2.2 10.4a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 2-1.6L21 8H6"/>
                        </svg>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right rounded-0" id="cart_items">
                        <?php echo $__env->make('frontend.partials.cart.cart', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- Wave Design -->
        <svg class="cm-wave" viewBox="0 0 1200 72" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0,0 C 200,70 400,-30 600,20 C 800,70 1000,-30 1200,20 L1200,72 L0,72 Z" fill="#f8f9fa"/>
        </svg>
    </div>

    <!-- Mobile Sub-Navigation Menu (Sidebar) -->
    <div class="cm-subnav-menu collapse-sidebar-wrap sidebar-xl sidebar-right d-lg-none z-1035">
        <div class="overlay overlay-fixed dark c-pointer" data-toggle="class-toggle" data-target=".cm-subnav-menu"></div>
        <div class="collapse-sidebar c-scrollbar-light text-left">
            <button type="button" class="btn btn-sm p-4" data-toggle="class-toggle" data-target=".cm-subnav-menu">
                <i class="las la-times la-2x text-primary"></i>
            </button>
            <ul class="list-unstyled mb-0 pl-3 pb-3">
                <!--<li class="mr-0">-->
                <!--    <a class="fs-13 px-3 py-3 w-100 d-inline-block fw-700 text-dark <?php if(url()->current() == route('home')): ?> active <?php endif; ?>"-->
                <!--       href="<?php echo e(route('home')); ?>">-->
                <!--        <?php echo e(translate('Home')); ?>-->
                <!--    </a>-->
                <!--</li>-->
                <!--<li class="mr-0">-->
                <!--    <a class="fs-13 px-3 py-3 w-100 d-inline-block fw-700 text-dark <?php if(url()->current() == route('categories.all')): ?> active <?php endif; ?>"-->
                <!--       href="<?php echo e(route('categories.all')); ?>">-->
                <!--        <?php echo e(translate('Categories')); ?>-->
                <!--    </a>-->
                <!--</li>-->
                <?php if(get_setting('header_menu_labels') != null): ?>
                    <?php $__currentLoopData = json_decode(get_setting('header_menu_labels'), true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="mr-0">
                            <a class="fs-13 px-3 py-3 w-100 d-inline-block fw-700 text-dark <?php if(url()->current() == json_decode(get_setting('header_menu_links'), true)[$key]): ?> active <?php endif; ?>"
                               href="<?php echo e(json_decode(get_setting('header_menu_links'), true)[$key]); ?>">
                                <?php echo e(translate($value)); ?>

                            </a>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <!-- Sub-Navigation (Desktop) -->
  <nav class="cm-subnav d-none d-lg-block">
    <div class="cm-container cm-subnav-row">

        <!--<a class="cm-pill <?php echo e(request()->routeIs('home') ? 'cm-pill--active' : ''); ?>"-->
        <!--   href="<?php echo e(route('home')); ?>">-->
        <!--    <span><?php echo e(translate('Home')); ?></span>-->
        <!--</a>-->

        <!--<a class="cm-pill <?php echo e(request()->routeIs('categories.all') ? 'cm-pill--active' : ''); ?>"-->
        <!--   href="<?php echo e(route('categories.all')); ?>">-->
        <!--    <span><?php echo e(translate('Categories')); ?></span>-->
        <!--</a>-->

      <?php if(get_setting('header_menu_labels') != null): ?>
    <?php $__currentLoopData = json_decode(get_setting('header_menu_labels'), true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $menuLink = json_decode(get_setting('header_menu_links'), true)[$key];

            // Agar current URL match kare → active
            if(url()->current() == $menuLink) {
                $isActive = true;
            } 
            // Agar first item ho aur koi URL match na kare → default active
            elseif($loop->first && !collect(json_decode(get_setting('header_menu_links'), true))
                                   ->contains(url()->current())) {
                $isActive = true;
            } 
            else {
                $isActive = false;
            }
        ?>

        <a class="cm-pill <?php echo e($isActive ? 'cm-pill--active' : ''); ?>"
           href="<?php echo e($menuLink); ?>">
            <span><?php echo e(translate($value)); ?></span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>



    </div>
</nav>
<style>
    .cm-pill--active {
    color: #007bff; 
    font-weight: 600;
}
.cm-subnav-row {
    display: flex;
    justify-content: center; 
    align-items: center;     
    gap: 20px;  
}

.cm-pill {
    padding: 10px 15px;
    text-decoration: none;
    color: #000;
    font-weight: 500;
    border-radius: 15px;
    transition: color 0.3s;
    border: 2px solid #D3D3D3;
    transition: all 0.3s;  
}

.cm-pill--active {
    color: #FFFFFF; 
    font-weight: 600;
    background:#007bff;
    border: 2px solid #007bff;
}
.cm-pill:hover {
    color: #fff;
    background: #007bff;
    border: 2px solid #007bff;
}
.cm-subnav {
    background:none;
}
</style>

    <!-- Mobile Search -->
    <div class="cm-search-mobile d-lg-none">
        <div class="cm-container">
            <div class="cm-search cm-search--mobile">
                <form action="<?php echo e(route('search')); ?>" method="GET" class="stop-propagation">
                    <input class="cm-input border border-soft-light form-control fs-14"
                           name="keyword" placeholder="<?php echo e(translate('Search for a product, shop...')); ?>" autocomplete="off">
                    <svg class="cm-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.5-3.5"></path>
                    </svg>
                </form>
            </div>
        </div>
    </div>
</header>
   <!-- Top Menu Sidebar (Mobile) -->
<div class="aiz-top-menu-sidebar collapse-sidebar-wrap sidebar-xl sidebar-left d-lg-none z-1035">
    <div class="overlay overlay-fixed dark c-pointer" data-toggle="class-toggle"
         data-target=".aiz-top-menu-sidebar" data-same=".hide-top-menu-bar"></div>
    <div class="collapse-sidebar c-scrollbar-light text-left">
        <button type="button" class="btn btn-sm p-4 hide-top-menu-bar" data-toggle="class-toggle"
                data-target=".aiz-top-menu-sidebar">
            <i class="las la-times la-2x text-primary"></i>
        </button>
        <?php if(auth()->guard()->check()): ?>
            <span class="d-flex align-items-center nav-user-info pl-4">
                <span class="size-40px rounded-circle overflow-hidden border border-transparent nav-user-img">
                    <?php if($user->avatar_original != null): ?>
                        <img src="<?php echo e($user_avatar); ?>" class="img-fit h-100" alt="<?php echo e(translate('avatar')); ?>"
                             onerror="this.onerror=null;this.src='<?php echo e(static_asset('assets/img/avatar-place.png')); ?>';">
                    <?php else: ?>
                        <img src="<?php echo e(static_asset('assets/img/avatar-place.png')); ?>" class="image" alt="<?php echo e(translate('avatar')); ?>"
                             onerror="this.onerror=null;this.src='<?php echo e(static_asset('assets/img/avatar-place.png')); ?>';">
                    <?php endif; ?>
                </span>
                <h4 class="h5 fs-14 fw-700 text-dark ml-2 mb-0"><?php echo e($user->name); ?></h4>
            </span>
        <?php else: ?>
            <span class="d-flex align-items-center nav-user-info pl-4">
                <span class="size-40px rounded-circle overflow-hidden border d-flex align-items-center justify-content-center nav-user-img">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M20 21a8 8 0 1 0-16 0"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </span>
                <a href="<?php echo e(route('user.login')); ?>" class="text-reset opacity-60 hov-opacity-100 hov-text-primary fs-12 d-inline-block border-right border-soft-light border-width-2 pr-2 ml-3">
                    <?php echo e(translate('Login')); ?>

                </a>
                <a href="<?php echo e(route(get_setting('customer_registration_verify') === '1' ? 'registration.verification' : 'user.registration')); ?>"
                   class="text-reset opacity-60 hov-opacity-100 hov-text-primary fs-12 d-inline-block py-2 pl-2">
                    <?php echo e(translate('Registration')); ?>

                </a>
            </span>
        <?php endif; ?>
        <hr>
        <ul class="mb-0 pl-3 pb-3 h-100">
            <li class="mr-0">
                <a href="<?php echo e(route('home')); ?>"
                   class="fs-13 px-3 py-3 w-100 d-inline-block fw-700 text-dark header_menu_links
                   <?php if(url()->current() == route('home')): ?> active <?php endif; ?>">
                    <?php echo e(translate('Home')); ?>

                </a>
            </li>
            <li class="mr-0">
                <a href="<?php echo e(route('categories.all')); ?>"
                   class="fs-13 px-3 py-3 w-100 d-inline-block fw-700 text-dark header_menu_links
                   <?php if(url()->current() == route('categories.all')): ?> active <?php endif; ?>">
                    <?php echo e(translate('Categories')); ?>

                </a>
            </li>
            <?php if(get_setting('header_menu_labels') != null): ?>
                <?php $__currentLoopData = json_decode(get_setting('header_menu_labels'), true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="mr-0">
                        <a href="<?php echo e(json_decode(get_setting('header_menu_links'), true)[$key]); ?>"
                           class="fs-13 px-3 py-3 w-100 d-inline-block fw-700 text-dark header_menu_links
                           <?php if(url()->current() == json_decode(get_setting('header_menu_links'), true)[$key]): ?> active <?php endif; ?>">
                            <?php echo e(translate($value)); ?>

                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
            <?php if(auth()->guard()->check()): ?>
                <?php if(isAdmin()): ?>
                    <hr>
                    <li class="mr-0">
                        <a href="<?php echo e(route('admin.dashboard')); ?>"
                           class="fs-13 px-3 py-3 w-100 d-inline-block fw-700 text-dark header_menu_links">
                            <?php echo e(translate('My Account')); ?>

                        </a>
                    </li>
                <?php else: ?>
                    <hr>
                    <li class="mr-0">
                        <a href="<?php echo e(route('dashboard')); ?>"
                           class="fs-13 px-3 py-3 w-100 d-inline-block fw-700 text-dark header_menu_links
                           <?php echo e(areActiveRoutes(['dashboard'], ' active')); ?>">
                            <?php echo e(translate('My Account')); ?>

                        </a>
                    </li>
                <?php endif; ?>
                <?php if(isCustomer()): ?>
                    <li class="mr-0">
                        <a href="<?php echo e(route('customer.all-notifications')); ?>"
                           class="fs-13 px-3 py-3 w-100 d-inline-block fw-700 text-dark header_menu_links
                           <?php echo e(areActiveRoutes(['customer.all-notifications'], ' active')); ?>">
                            <?php echo e(translate('Notifications')); ?>

                        </a>
                    </li>
                    <li class="mr-0">
                        <a href="<?php echo e(route('wishlists.index')); ?>"
                           class="fs-13 px-3 py-3 w-100 d-inline-block fw-700 text-dark header_menu_links
                           <?php echo e(areActiveRoutes(['wishlists.index'], ' active')); ?>">
                            <?php echo e(translate('Wishlist')); ?>

                        </a>
                    </li>
                    <li class="mr-0">
                        <a href="<?php echo e(route('compare')); ?>"
                           class="fs-13 px-3 py-3 w-100 d-inline-block fw-700 text-dark header_menu_links
                           <?php echo e(areActiveRoutes(['compare'], ' active')); ?>">
                            <?php echo e(translate('Compare')); ?>

                        </a>
                    </li>
                <?php endif; ?>
                <hr>
                <li class="mr-0">
                    <a href="<?php echo e(route('logout')); ?>"
                       class="fs-13 px-3 py-3 w-100 d-inline-block fw-700 text-primary header_menu_links">
                        <?php echo e(translate('Logout')); ?>

                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>

    <!-- Modal -->
   <div class="modal fade" id="order_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div id="order-details-modal-body"></div>
        </div>
    </div>
</div>


   <?php $__env->startSection('script'); ?>
    <script type="text/javascript">
        function show_order_details(order_id) {
            $('#order-details-modal-body').html(null);
            if (!$('#modal-size').hasClass('modal-lg')) {
                $('#modal-size').addClass('modal-lg');
            }
            $.post('<?php echo e(route('orders.details')); ?>', {
                _token: AIZ.data.csrf,
                order_id: order_id
            }, function(data) {
                $('#order-details-modal-body').html(data);
                $('#order_details').modal();
                $('.c-preloader').hide();
                AIZ.plugins.bootstrapSelect('refresh');
            });
        }

        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: '<?php echo e($languages->pluck('app_lang_code')->implode(',')); ?>',
                autoDisplay: false
            }, 'google_translate_element');
        }

        function changeGoogleLanguage(lang) {
            const tryChange = setInterval(() => {
                const select = document.querySelector(".goog-te-combo");
                if (select) {
                    select.value = lang;
                    select.dispatchEvent(new Event("change"));
                    clearInterval(tryChange);
                }
            }, 300);
        }

        window.addEventListener("load", function () {
            const defaultLang = "<?php echo e($locale); ?>";
            setTimeout(() => {
                changeGoogleLanguage(defaultLang);
            }, 1500);
        });

        // // Hamburger menu toggle
        // document.querySelectorAll('.cm-hamburger').forEach(function (element) {
        //     element.addEventListener('click', function (e) {
        //         e.preventDefault();
        //         const menu = document.querySelector('.cm-subnav-menu');
        //         const isActive = menu.classList.contains('active');
        //         // Close aiz-top-menu-sidebar if open
        //         document.querySelector('.aiz-top-menu-sidebar').classList.remove('active');
        //         // Toggle cm-subnav-menu
        //         menu.classList.toggle('active', !isActive);
        //     });
        // });

        // // Close subnav menu when clicking a link
        // document.querySelectorAll('.cm-subnav-menu a').forEach(function (link) {
        //     link.addEventListener('click', function () {
        //         document.querySelector('.cm-subnav-menu').classList.remove('active');
        //     });
        // });

        // // Ensure only one sidebar is open at a time
        // document.querySelectorAll('.hide-top-menu-bar').forEach(function (element) {
        //     element.addEventListener('click', function () {
        //         document.querySelector('.cm-subnav-menu').classList.remove('active');
        //     });
        // });
    </script>
    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<?php $__env->stopSection(); ?>

<?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/inc/nav.blade.php ENDPATH**/ ?>