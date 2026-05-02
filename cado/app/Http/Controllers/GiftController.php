<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shop;
use App\Models\User;
use Carbon\Carbon;
class GiftController extends Controller
{
     public function sellerBasedGift(Request $request){
        $sort_search = $request->search ?? null;
        $approved = $request->approved_status ?? null;
        $verification_status =  $request->verification_status ?? null;

        $shops = Shop::whereIn('user_id', function ($query) {
                    $query->select('id')
                    ->from(with(new User)->getTable())
                    ->where('user_type', 'seller');
                })->latest();

        if ($sort_search != null || $verification_status != null) {
            $user_ids = User::where('user_type', 'seller');
            if($sort_search != null){
                $user_ids = $user_ids->where(function ($user) use ($sort_search) {
                    $user->where('name', 'like', '%' . $sort_search . '%')
                    ->orWhere('email', 'like', '%' . $sort_search . '%')
                    ->orWhere('phone', 'like', '%' . $sort_search . '%');
                });
            }
            if($verification_status != null){
                $user_ids = $verification_status == 'verified' ? $user_ids->where('email_verified_at', '!=', null) : $user_ids->where('email_verified_at', null);
            }
            $user_ids = $user_ids->pluck('id')->toArray();
            $shops = $shops->where(function ($shops) use ($user_ids) {
                $shops->whereIn('user_id', $user_ids);
            });
        }
        if ($approved != null) {
            $shops = $shops->where('verification_status', $approved);
        }
        $shops = $shops->paginate(15);
        return view('backend.gift.seller_gift', compact('shops', 'sort_search', 'approved', 'verification_status'));
    }
    
    
   public function setSellerGift(Request $request)
{
    // $request->validate([
    //     'shop_id' => 'required|integer|exists:shops,id',
    //     'gift' => 'required|integer|min:0',
    // ]);

    $shop = Shop::findOrFail($request->shop_id);
    $giftDays = (int) $request->gift;
    $today = Carbon::now();

    if ($shop->package_invalid_at === null || Carbon::parse($shop->package_invalid_at)->lt($today)) {
        // Package expired or not set
        $shop->package_invalid_at = $today->addDays($giftDays);
    } else {
        // Package still active
        $shop->package_invalid_at = Carbon::parse($shop->package_invalid_at)->addDays($giftDays);
    }

    $shop->save();

    return response()->json([
        'message' => 'Gift duration updated successfully.',
        'new_date' => $shop->package_invalid_at->toDateString()
    ]);
}

}
