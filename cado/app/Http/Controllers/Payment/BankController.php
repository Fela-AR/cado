<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerPackageController;
use App\Http\Controllers\SellerPackageController;
use App\Http\Controllers\WalletController;
use Illuminate\Http\Request;
use App\Models\CombinedOrder;
use App\Models\CustomerPackage;
use App\Models\Order;
use App\Models\SellerPackage;
use App\Models\Cart;
use Session;

class BankController extends Controller
{
    public function pay(Request $request)
    {
        if (!Session::has('payment_type')) {
            flash(translate('Session expired'))->error();
            return redirect()->route('home');
        }
        

        $paymentType = Session::get('payment_type');
        $paymentData = Session::get('payment_data');
        $combinedOrderId = Session::get('combined_order_id');
        // Reinforce session to persist across external redirect
// Session::put('payment_type', $paymentType);
// Session::put('payment_data', $paymentData);
// Session::put('combined_order_id', $combinedOrderId);
        $amount = 0;
        $order_id = uniqid();
        // Determine amount based on payment type
        if ($paymentType == 'cart_payment') {
            $combined_order = CombinedOrder::findOrFail(Session::get('combined_order_id'));
            $amount = $combined_order->grand_total;
        } elseif ($paymentType == 'order_re_payment') {
            $order = Order::findOrFail($paymentData['order_id']);
            $amount = $order->grand_total;
        } elseif ($paymentType == 'wallet_payment') {
            $amount = $paymentData['amount'];
        } elseif ($paymentType == 'customer_package_payment') {
            $customer_package = CustomerPackage::findOrFail($paymentData['customer_package_id']);
            $amount = $customer_package->amount;
        } elseif ($paymentType == 'seller_package_payment') {
            $seller_package = SellerPackage::findOrFail($paymentData['seller_package_id']);
            $amount = $seller_package->amount;
        }

        // Setup cart (for cart_payment only)
        $cart = new \Mypos\IPC\Cart;
        
        // if ($paymentType == 'cart_payment') {
        //     $cart_items = Cart::where('user_id', auth()?->user()?->id)->get();
        //     foreach ($cart_items as $item) {
        //         $name = $item?->product?->name ?? 'Product';
        //         $cart->add($name, (int)$item->quantity, (float)$item->price);
        //     }
        // } else {
        //     $cart->add($paymentType, 1, $amount);
        // }
        $cart->add($paymentType, 1, (float)$amount);


        // Configure MyPOS
        $cnf = new \Mypos\IPC\Config();
        $cnf->setIpcURL('https://mypos.com/vmp/checkout-test/');
        $cnf->setLang('en');
        $cnf->setVersion('1.4');
        $cnf->setPrivateKeyPath(public_path("keys/store_private_key.pem"));
        $cnf->setAPIPublicKeyPath(public_path("keys/api_public_key.pem"));
        $cnf->setKeyIndex(1);
        $cnf->setSid('000000000000010');
        $cnf->setWallet('61938166610');

        $customer = new \Mypos\IPC\Customer();
        $customer->setFirstName(auth()->user()->name);
        $customer->setLastName(auth()->user()->name);
        $customer->setEmail(auth()->user()->email);
        $customer->setPhone(auth()->user()->phone);

        // Create purchase request
        $purchase = new \Mypos\IPC\Purchase($cnf);
        $purchase->setUrlCancel(route('mypos.cancel'));
        $purchase->setUrlOk(route('mypos.done', ['order_id' => $order_id, 'combined_order_id' => Session::get('combined_order_id')]));
        $purchase->setUrlNotify('https://tgnshop.com/ipc_notify');
        $purchase->setOrderID($order_id);
        $purchase->setCurrency(session()->get('currency')['id'] ?? 'EUR');
        $purchase->setNote('Payment by ' . auth()->user()->name);
        $purchase->setCustomer($customer);
        $purchase->setCart($cart);
        $purchase->setCardTokenRequest(\Mypos\IPC\Purchase::CARD_TOKEN_REQUEST_NONE);
        $purchase->setPaymentParametersRequired(\Mypos\IPC\Purchase::PURCHASE_TYPE_FULL);
        $purchase->setPaymentMethod(\Mypos\IPC\Purchase::PAYMENT_METHOD_BOTH);
        

        try {
            
            $purchase->process();

        } catch (\Mypos\IPC\IPC_Exception $ex) {
            // dd($ex->getMessage());
            flash($ex->getMessage());
            return redirect()->route('home');
        }
    }

    public function cancel(Request $request)
    {
        Session::forget('payment_type');
        Session::forget('payment_data');
        flash(translate('Payment cancelled'))->warning();
        return redirect()->route('home');
    }

    public function done(Request $request)
    {
        // if (Session::has('payment_type')) {
            // $paymentType = Session::get('payment_type');
            // $paymentData = Session::get('payment_data');
            $paymentType = "cart_payment";
            $paymentData = $request->all();

            $fakeResponse = json_encode([
                'mypos_order_id' => $request->order_id,
                'status' => 'success'
            ]);

            if ($paymentType == 'cart_payment') {
                return (new CheckoutController)->checkout_done($request->combined_order_id, $fakeResponse);
            } elseif ($paymentType == 'order_re_payment') {
                return (new CheckoutController)->orderRePaymentDone($paymentData, $fakeResponse);
            } elseif ($paymentType == 'wallet_payment') {
                return (new WalletController)->wallet_payment_done($paymentData, $fakeResponse);
            } elseif ($paymentType == 'customer_package_payment') {
                return (new CustomerPackageController)->purchase_payment_done($paymentData, $fakeResponse);
            } elseif ($paymentType == 'seller_package_payment') {
                return (new SellerPackageController)->purchase_payment_done($paymentData, $fakeResponse);
            }
        // }

        flash(translate('Payment session expired'))->error();
        return redirect()->route('home');
    }
}
