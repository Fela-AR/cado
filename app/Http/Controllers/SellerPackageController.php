<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SellerPackage;
use App\Models\SellerPackageTranslation;
use App\Models\SellerPackagePayment;
use App\Models\Seller;
use App\Models\Order;
use App\Utility\PayfastUtility;
use Auth;
use Session;
use Carbon\Carbon;
use App\Http\Controllers\Payment\StripeController;
use App\Http\Controllers\Payment\PaypalController;
class SellerPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $seller_packages = SellerPackage::all();
        return view('seller_packages.index',compact('seller_packages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('seller_packages.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $seller_package = new SellerPackage;
        $seller_package->name = $request->name;
        $seller_package->amount = $request->amount;
        $seller_package->product_upload_limit = $request->product_upload_limit;
        $seller_package->duration = $request->duration;
        $seller_package->commission=$request->commission;
        $seller_package->logo = $request->logo;
        if($seller_package->save()){

            $seller_package_translation = SellerPackageTranslation::firstOrNew(['lang' => env('DEFAULT_LANGUAGE'), 'seller_package_id' => $seller_package->id]);
            $seller_package_translation->name = $request->name;
            $seller_package_translation->save();

            flash(translate('Package has been inserted successfully'))->success();
            return redirect()->route('seller_packages.index');
        }
        else{
            flash(translate('Something went wrong'))->error();
            return back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $lang   = $request->lang;
        $seller_package = SellerPackage::findOrFail($id);
        return view('seller_packages.edit', compact('seller_package','lang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $seller_package = SellerPackage::findOrFail($id);
        if($request->lang == env("DEFAULT_LANGUAGE")){
            $seller_package->name = $request->name;
        }
        $seller_package->amount = $request->amount;
        $seller_package->product_upload_limit = $request->product_upload_limit;
        $seller_package->duration = $request->duration;
         $seller_package->commission=$request->commission;
        $seller_package->logo = $request->logo;
        if($seller_package->save()){

            $seller_package_translation = SellerPackageTranslation::firstOrNew(['lang' => $request->lang, 'seller_package_id' => $seller_package->id]);
            $seller_package_translation->name = $request->name;
            $seller_package_translation->save();
            flash(translate('Package has been inserted successfully'))->success();
            return redirect()->route('seller_packages.index');
        }
        else{
            flash(translate('Something went wrong'))->error();
            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $seller_package = SellerPackage::findOrFail($id);
        foreach ($seller_package->seller_package_translations as $key => $seller_package_translation) {
            $seller_package_translation->delete();
        }
        SellerPackage::destroy($id);
        flash(translate('Package has been deleted successfully'))->success();
        return redirect()->route('seller_packages.index');
    }


    //FrontEnd
    //@index
    public function seller_packages_list()
    {
        $seller_packages = SellerPackage::all();
        return view('seller_packages.frontend.seller_packages_list',compact('seller_packages'));
    }

    public function purchase_package(Request $request)
    {
        $data['seller_package_id'] = $request->seller_package_id;
        $data['payment_method'] = $request->payment_option;


        $request->session()->put('payment_type', 'seller_package_payment');
        $request->session()->put('payment_data', $data);

        $seller_package = SellerPackage::findOrFail(Session::get('payment_data')['seller_package_id']);

        if($seller_package->amount == 0){
                // dd($seller_package);
            return $this->purchase_payment_done(Session::get('payment_data'), null);
        }
       elseif (Auth::user()->seller && Auth::user()->seller->seller_package != null && $seller_package->product_upload_limit < Auth::user()->seller->seller_package->product_upload_limit) {
    flash(translate('You have more uploaded products than this package limit. You need to remove excessive products to downgrade.'))->warning();
    return back();
}


        if($request->payment_option == 'paypal'){
            $paypal = new PaypalController;
            return $paypal->pay();
        }
        elseif ($request->payment_option == 'stripe') {
            $stripe = new StripeController;
          return $stripe->pay();
        }
        elseif ($request->payment_option == 'sslcommerz') {
            $sslcommerz = new PublicSslCommerzPaymentController;
            return $sslcommerz->index($request);
        }
        elseif ($request->payment_option == 'instamojo') {
            $instamojo = new InstamojoController;
            return $instamojo->pay($request);
        }
        elseif ($request->payment_option == 'razorpay') {
            $razorpay = new RazorpayController;
            return $razorpay->payWithRazorpay($request);
        }
        elseif ($request->payment_option == 'paystack') {
            $paystack = new PaystackController;
            return $paystack->redirectToGateway($request);
        }
		
		elseif ($request->payment_option == 'flutterwave') {
            $flutterwave = new FlutterwaveController();
            return $flutterwave->pay();
        }
        elseif ($request->payment_option == 'mpesa') {
            $mpesa = new MpesaController();
            return $mpesa->pay();
        }
        elseif ($request->payment_option == 'payfast') {
            $order = Order::findOrFail($request->session()->get('order_id'));
            $order_id = $order->id;
            $amount = $order->grand_total;
            return PayfastUtility::create_checkout_form($order_id, $amount);
        }
    }

    // public function purchase_payment_done($payment_data, $payment){
    //     $seller = Auth::user()->seller;
    //     $seller->seller_package_id = Session::get('payment_data')['seller_package_id'];
    //     $seller_package = SellerPackage::findOrFail(Session::get('payment_data')['seller_package_id']);
    //     $seller->invalid_at = date('Y-m-d', strtotime( $seller->invalid_at. ' +'. $seller_package->duration .'days'));
    //     $seller->save();

    //     flash(translate('Package purchasing successful'))->success();
    //     return redirect()->route('dashboard');
    // }

public function purchase_payment_done($payment_data, $payment)
{
    $user = Auth::user();


    $seller = $user->seller;
    if (!$seller) {
        $seller = new \App\Models\Seller();
        $seller->user_id = $user->id;
    }


    $seller_package_id = Session::get('payment_data')['seller_package_id'];
    $seller->seller_package_id = $seller_package_id;


    $seller_package = \App\Models\SellerPackage::findOrFail($seller_package_id);

    $now = Carbon::now();


    if ($seller->invalid_at && Carbon::parse($seller->invalid_at)->isFuture()) {

        $seller->invalid_at = Carbon::parse($seller->invalid_at)->addDays($seller_package->duration);
    } else {
      
        $seller->invalid_at = $now->copy()->addDays($seller_package->duration);
    }

    $seller->save();


    $shop = \App\Models\Shop::where('user_id', $user->id)->first();
   if ($seller_package->amount == 0) {
    // Free package logic
    if ($shop) {
        // Check if already used free trial
        if ($shop->free_trial == 1) {
            flash(translate('Aapka free trial use ho chuka hai. Kripya package kharidein.'))->warning();
            return redirect()->route('dashboard');
        }

        $shop->seller_package_id = $seller_package_id;
        $shop->product_upload_limit += $seller_package->product_upload_limit;
        $shop->package_invalid_at = $seller->invalid_at;
        $shop->verification_status = 1;
        $shop->free_trial = 1; // ✅ Corrected assignment
        $shop->commission_percentage = $seller_package->commission;
        $shop->save();
    }
} elseif ($shop) {
    // Paid package logic
    $shop->seller_package_id = $seller_package_id;
    $shop->product_upload_limit += $seller_package->product_upload_limit;
    $shop->package_invalid_at = $seller->invalid_at;
    $shop->verification_status = 1;
    $shop->commission_percentage = $seller_package->commission;
    $shop->save();
}

    

    // 👇 Add product upload limit to user account
    $user->remaining_uploads += $seller_package->product_upload_limit;
    $user->save();

    flash(translate('Package purchasing successful'))->success();
    return redirect()->route('dashboard');
}
    public function unpublish_products(Request $request){
        foreach (Seller::all() as $seller) {
            if($seller->invalid_at != null && Carbon::now()->diffInDays(Carbon::parse($seller->invalid_at), false) <= 0){
                foreach ($seller->user->products as $product) {
                    $product->published = 0;
                    $product->save();
                }
                $seller->seller_package_id = null;
                $seller->save();
            }
        }
    }

    public function purchase_package_offline(Request $request){
        $seller_package = SellerPackage::findOrFail($request->package_id);

        if (Auth::user()->seller->seller_package != null && $seller_package->product_upload_limit < Auth::user()->seller->seller_package->product_upload_limit){
            flash(translate('You have more uploaded products than this package limit. You need to remove excessive products to downgrade.'))->warning();
            return redirect()->route('seller_packages_list');
        }
        $seller_package = new SellerPackagePayment;
        $seller_package->user_id = Auth::user()->id;
        $seller_package->seller_package_id = $request->package_id;
        $seller_package->payment_method = $request->payment_option;
        $seller_package->payment_details = $request->trx_id;
        $seller_package->approval = 0;
        $seller_package->offline_payment = 1;
        $seller_package->reciept = $request->photo;
        $seller_package->save();
        flash(translate('Offline payment has been done. Please wait for response.'))->success();
        return redirect()->route('seller.products');
    }
}
