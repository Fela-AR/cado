<?php

/*
|--------------------------------------------------------------------------
| Affiliate Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\SellerPackageController;

//Admin
Route::group(['prefix' =>'admin', 'middleware' => ['auth', 'admin']], function(){
    Route::resource('seller_packages', SellerPackageController::class);
    Route::get('/seller_packages/edit/{id}', [SellerPackageController::class, 'edit'])->name('seller_packages.edit');
    Route::get('/seller_packages/destroy/{id}', [SellerPackageController::class, 'destroy'])->name('seller_packages.destroy');
});

//FrontEnd
Route::group(['middleware' => ['seller']], function(){
    Route::get('/seller-packages', [SellerPackageController::class, 'seller_packages_list'])->name('seller.seller_packages_list');
    Route::post('/seller_packages/purchase', [SellerPackageController::class, 'purchase_package'])->name('seller_packages.purchase');

     Route::get('/seller/packages/payment-list', [SellerPackageController::class, 'packages_payment_list'])->name('seller.packages_payment_list');
     Route::post('/seller-packages/offline-purchase', [SellerPackageController::class, 'purchase_package_offline'])->name('offline_seller_package_purchase_modal');
     
      Route::post('/seller-packages/trail-purchase', [SellerPackageController::class, 'purchase_payment_done'])->name('trail.purchase_payment_done');

});

Route::get('/seller_packages/check_for_invalid', [SellerPackageController::class, 'unpublish_products'])->name('seller.seller_packages.unpublish_products');
