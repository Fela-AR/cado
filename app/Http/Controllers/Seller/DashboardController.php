<?php

namespace App\Http\Controllers\Seller;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Auth;
use Carbon\Carbon;
use DB;

class DashboardController extends Controller
{
    public function index()
{
    $authUser = auth()->user(); // Get the full User object
    $data['this_month_pending_orders'] = OrderDetail::whereSellerId($authUser->id)
        ->whereDeliveryStatus('pending')
        ->whereYear('created_at', Carbon::now()->year)
        ->whereMonth('created_at', Carbon::now()->month)
        ->count();
    $data['this_month_cancelled_orders'] = OrderDetail::whereSellerId($authUser->id)
        ->whereDeliveryStatus('cancelled')
        ->whereYear('created_at', Carbon::now()->year)
        ->whereMonth('created_at', Carbon::now()->month)
        ->count();
    $data['this_month_on_the_way_orders'] = OrderDetail::whereSellerId($authUser->id)
        ->whereDeliveryStatus('on_the_way')
        ->whereYear('created_at', Carbon::now()->year)
        ->whereMonth('created_at', Carbon::now()->month)
        ->count();
    $data['this_month_delivered_orders'] = OrderDetail::whereSellerId($authUser->id)
        ->whereDeliveryStatus('delivered')
        ->whereYear('created_at', Carbon::now()->year)
        ->whereMonth('created_at', Carbon::now()->month)
        ->count();
    
    $data['this_month_sold_amount'] = Order::where('seller_id', $authUser->id)
        ->wherePaymentStatus('paid')
        ->whereYear('created_at', Carbon::now()->year)
        ->whereMonth('created_at', Carbon::now()->month)
        ->sum('grand_total');
    $data['previous_month_sold_amount'] = Order::where('seller_id', $authUser->id)
        ->wherePaymentStatus('paid')
        ->whereYear('created_at', Carbon::now()->year)
        ->whereMonth('created_at', (Carbon::now()->month - 1))
        ->sum('grand_total');
    
    $data['products'] = filter_products(Product::where('user_id', $authUser->id)->orderBy('num_of_sale', 'desc'))->limit(12)->get();
    $data['last_7_days_sales'] = Order::where('created_at', '>=', Carbon::now()->subDays(7))
        ->where('seller_id', '=', $authUser->id)
        ->where('delivery_status', '=', 'delivered')
        ->select(DB::raw("sum(grand_total) as total, DATE_FORMAT(created_at, '%d %b') as date"))
        ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
        ->get()->pluck('total', 'date');

    return view('seller.dashboard', $data, compact('authUser'));
}
}
