@extends('backend.layouts.app')

@section('content')

@php
    $route = Route::currentRouteName() == 'sellers.index' ? 'all_seller_route' : 'seller_rating_followers';
@endphp

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3 ml-2">{{translate('Set Seller Based Commission')}}</h1>
        </div>
    </div>

    @if(get_setting('seller_commission_type') != 'seller_based' || get_setting('vendor_commission_activation') != 1)
        <div class="alert alert-info mt-2 text-center">
            @if(get_setting('seller_commission_type') != 'seller_based')
              <p class="font-weight-bold text-danger">{{ translate('Commission Type is not Seller Based, set commission type ') }} <a href="{{ route('business_settings.vendor_commission') }}">{{ translate('Here') }}</a></p>
            @endif
            @if (get_setting('vendor_commission_activation') != 1)
              <p class="font-weight-bold text-danger">{{ translate(' Seller Commission is not Activated, Active ') }} <a href="{{ route('business_settings.vendor_commission') }}">{{ translate('Here') }}</a></p>
           @endif
        </div>
    @endif

</div>

<div class="card">
       

        <div class="card-header row gutters-5">
            <div class="col">
                <h5 class="mb-md-0 h6">{{ translate('Sellers') }}</h5>
            </div>
           
              
            <div class="col-md-3">
            <form class="" id="sort_sellers" action="" method="GET">
                <div class="form-group mb-0">
                  <input type="text" class="form-control" id="search" name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Type name or email or mobile number & Enter') }}">
                </div>
            </form>
            </div>
        </div>

        <div class="card-body">
            <table class="table aiz-table mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th>{{translate('Name')}}</th>
                    <th data-breakpoints="lg">{{translate('Phone')}}</th>
                    <th data-breakpoints="lg">{{translate('Email Address')}}</th>
                    <th data-breakpoints="lg">{{ translate('Num. of Products') }}</th>
                    <th data-breakpoints="lg">{{translate('Email Verification')}}</th>
                    <th data-breakpoints="lg">{{ translate('Status') }}</th>
                    <th data-breakpoints="lg">{{ translate_text('Duration') }}</th>
                    <th width="10%">{{translate('Options')}}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($shops as $key => $shop)
                    <tr>
                        <td>{{ ($key+1) + ($shops->currentPage() - 1)*$shops->perPage() }}</td>
                        <td>
                            <div class="row gutters-5  mw-100 align-items-center">
                                <div class="col-auto">
                                    <img src="{{ uploaded_asset($shop->logo) }}" class="size-40px img-fit" alt="Image" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                </div>
                                <div class="col">
                                    <span class="text-truncate-2">{{ $shop->name }}</span>
                                </div>
                            </div>
                        </td>
                        <td>{{$shop->user->phone}}</td>
                        <td>{{$shop->user->email}}</td>
                       
                            
                         <td>{{ $shop->user->products->count() }}</td>
                           
                       
                        <td>
                             @if($shop->user->email_verified_at != null)
                                 <span class="badge badge-inline badge-success">{{translate('Verified')}}</span>
                             @else
                                 <span class="badge badge-inline badge-warning">{{translate('Unverified')}}</span>
                             @endif
                        </td>
                        <td>
                            @if($shop->user->banned)
                                <span class="badge badge-inline badge-danger">{{ translate('Ban') }}</span>
                            @else
                                <span class="badge badge-inline badge-success">{{ translate('Regular') }}</span>
                            @endif
                        </td>
                        
                        
                     <td>
    <div class="input-group">
        @php
            $today = \Carbon\Carbon::now();
            $packageDate = $shop->package_invalid_at ? \Carbon\Carbon::parse($shop->package_invalid_at) : null;
            $remainingDays = $packageDate && $packageDate->greaterThan($today) ? $today->diffInDays($packageDate) : 0;
        @endphp

        <input type="number"
               class="form-control"
               id="gift_input_{{ $shop->id }}"
               value=""
               min="0"
               placeholder="{{ translate('duration') }}"
               style="border-radius: 8px 0 0 8px;" >

        <div class="input-group-prepend">
            <span class="input-group-text border-left-0"
                  id="inputGroupPrepend"
                  style="border-radius: 0 8px 8px 0;">
                {{ $remainingDays > 0 ? $remainingDays.' Days left' : 'Expired' }}
            </span>
        </div>
    </div>
</td>


                        <td class="text-right">
                            <div class="form-group mb-0 text-right">
                                <button type="button" onclick="trigger_alert({{ $shop->id }})" class="btn btn-primary btn-sm rounded-2 w-120px">{{translate('Set')}}</button>
                            </div>
                        </td>
                        
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="aiz-pagination">
              {{ $shops->appends(request()->input())->links() }}
            </div>
        </div>
</div>

@endsection



@section('script')
<script>
function trigger_alert(shop_id) {
    let giftInput = document.getElementById('gift_input_' + shop_id);
    let giftValue = parseInt(giftInput.value);

    if (isNaN(giftValue) || giftValue < 0) {
        alert('Please enter a valid number of days.');
        return;
    }

   $.ajax({
    url: '{{ route("set.gift") }}', // This will generate /set-gift
    type: 'POST',
    data: {
        _token: '{{ csrf_token() }}',
        shop_id: shop_id,
        gift: giftValue
    },
    success: function(response) {
        alert(response.message);
        location.reload();
    },
    error: function(xhr) {
        alert('Error: ' + xhr.responseJSON.message);
    }
});

}
</script>

@endsection
