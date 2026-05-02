@extends('frontend.layouts.app')

@section('meta_title'){{ $detailedProduct->meta_title }}@stop
@section('meta_description'){{ $detailedProduct->meta_description }}@stop
@section('meta_keywords'){{ $detailedProduct->tags }}@stop

@section('meta')
    {{-- SEO + Open Graph (unchanged) --}}
    @php
        $availability = "out of stock";
        $qty = 0;
        if($detailedProduct->variant_product) {
            foreach ($detailedProduct->stocks as $stock) {
                $qty += $stock->qty;
            }
        } else {
            $qty = optional($detailedProduct->stocks->first())->qty;
        }
        if($qty > 0){
            $availability = "in stock";
        }
    @endphp
    <meta itemprop="name" content="{{ $detailedProduct->meta_title }}">
    <meta itemprop="description" content="{{ $detailedProduct->meta_description }}">
    <meta itemprop="image" content="{{ uploaded_asset($detailedProduct->meta_img) }}">
    <meta property="og:title" content="{{ $detailedProduct->meta_title }}" />
    <meta property="og:image" content="{{ uploaded_asset($detailedProduct->meta_img) }}" />
    <meta property="og:description" content="{{ $detailedProduct->meta_description }}" />
@endsection

@section('content')
<div class="bg-gray-50">

    <!-- Container -->
   <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-10" style="padding-top:40px;">
        <!-- Left: Product Images -->
        <div>
            @include('frontend.product_details.image_gallery') 
        </div>

        <!-- Right: Product Info -->
       <div class="mx-auto px-4 gap-10"  style="box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;padding-bottom:20px;padding-top:20px;">

            <h1 class="text-2xl font-bold mb-2">{{ $detailedProduct->getTranslation('name') }}</h1>
            
            <div class="flex items-center gap-2 mb-4">
                <span class="text-yellow-500">⭐ {{ number_format($detailedProduct->rating, 1) }}</span>
                <span class="text-gray-500 text-sm">({{ $detailedProduct->reviews->count() }} avis)</span>
            </div>

          @php
    $price = $detailedProduct->unit_price;
    $discount = $detailedProduct->discount;
    $type = $detailedProduct->discount_type;
    $start = $detailedProduct->discount_start_date;
    $end = $detailedProduct->discount_end_date;

    $discountAmount = $type == 'percent'
        ? ($price * $discount) / 100
        : $discount;

    $finalPrice = $price - $discountAmount;
@endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:gap-3 text-gray-800">

    @if($discount > 0 && $start <= time() && $end >= time())

        <!-- Final Price -->
        <p class="text-lg font-bold text-red-600">
            {{ single_price($finalPrice) }}
        </p>

        <!-- Original Price -->
        <p class="text-sm line-through text-gray-500">
            {{ single_price($price) }}
        </p>

        <!-- Discount Info -->
        <p class="text-xs text-green-600">
            @if($type == 'percent')
                {{ $discount }}% OFF — You Save {{ single_price($discountAmount) }}
            @else
                Save {{ single_price($discountAmount) }}
            @endif
        </p>

    @else

        <!-- No Discount -->
        <p class="text-lg font-semibold text-gray-900">
            {{ single_price($price) }}   
        </p>

    @endif
</div>


            <!-- Variants -->
            @if($detailedProduct->variant_product)
                <div class="mb-4">
                    <h3 class="font-medium mb-2">Choisir une variante</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($detailedProduct->stocks as $stock)
                            <button type="button" 
                                    onclick="getVariantPrice()" 
                                    class="px-4 py-2 border rounded-lg hover:bg-blue-50"
                                    data-variant="{{ $stock->variant }}">
                                {{ $stock->variant }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Quantity -->
           @php
    $unit_price = $detailedProduct->unit_price;
    $discount = $detailedProduct->discount ?? 0;
    $discount_type = $detailedProduct->discount_type ?? 'amount'; // 'amount' or 'percent'
@endphp

<div class="mb-6">
    <label class="block mb-2 font-medium">Quantité</label>
    <input type="number" id="quantity" name="quantity" value="1" min="1"
           class="w-24 border rounded-lg px-3 py-2"
           onchange="updatePrice()">
</div>

<!-- Price Display -->
<p class="text-3xl font-semibold text-gray-900 mb-4">
    <span id="product-price">
        {{ single_price($detailedProduct->unit_price) }}
    </span>
</p>

<script>
    const unitPrice = {{ $unit_price }};
    const discount = {{ $discount }};
    const discountType = "{{ $discount_type }}";

    function updatePrice() {
        let qty = parseInt(document.getElementById('quantity').value);
        if(qty < 1) qty = 1;

        let price = unitPrice;

        // Apply discount if any
        if(discount > 0) {
            if(discountType === 'percent') {
                price = price - (price * discount / 100);
            } else { // amount
                price = price - discount;
            }
        }

        // Multiply by quantity
        let totalPrice = price * qty;

        // Format as currency (example in PHP style)
        document.getElementById('product-price').innerText = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(totalPrice);
    }

    // Initialize price on page load
    document.addEventListener('DOMContentLoaded', updatePrice);
</script>


            <!-- Add to cart -->
          <form id="add-to-cart-form" method="POST" action="{{ route('cart.addToCart') }}">
    @csrf
    <input type="hidden" name="id" value="{{ $detailedProduct->id }}">
    <input type="hidden" name="quantity" value="{{ $detailedProduct->min_qty }}">
    <!-- Add hidden fields for default options if required (e.g., first color or attribute) -->
    @if ($detailedProduct->colors && count(json_decode($detailedProduct->colors)) > 0)
        <input type="hidden" name="color" value="{{ get_single_color_name(json_decode($detailedProduct->colors)[0]) }}">
    @endif
    @if ($detailedProduct->choice_options)
        @foreach (json_decode($detailedProduct->choice_options) as $choice)
            <input type="hidden" name="attribute_id_{{ $choice->attribute_id }}" value="{{ $choice->values[0] }}">
        @endforeach
    @endif
    <div class="flex gap-3 mb-6">
        <button type="button" onclick="showAddToCartModal({{ $detailedProduct->id }})" class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700">
            Ajouter au panier
        </button>
        <button type="button" onclick="buyNow()" class="flex-1 border border-gray-300 py-3 rounded-lg font-medium hover:bg-gray-100">
            Acheter maintenant
        </button>
    </div>
</form>

            <!-- Reviews summary -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                <p class="text-green-700 font-semibold">
                    {{ number_format($detailedProduct->rating, 1) }} ★ — Satisfaction des acheteurs
                </p>
                <div class="mt-2 space-y-1">
                    @php 
                        $total = max($detailedProduct->reviews->count(), 1);
                        $stars = [5,4,3,2,1];
                    @endphp
                    @foreach($stars as $star)
                        @php 
                            $count = $detailedProduct->reviews->where('rating', $star)->count();
                            $percent = round(($count / $total) * 100);
                        @endphp
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-600 w-8">{{ $star }}★</span>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: {{ $percent }}%"></div>
                            </div>
                            <span class="text-sm text-gray-600">{{ $percent }}%</span>
                        </div>
                    @endforeach
                </div>
            </div>

       @php
    $description = $detailedProduct->getTranslation('description');
    $details = $detailedProduct->details ?? 'No details available';
    $reviews = $detailedProduct->reviews->where('status', 1); // only active reviews
@endphp
   
<div class="mt-6">
    <!-- Tabs -->
    <div class="relative border-b border-gray-300">
        <div class="flex relative z-10">
            <button class="tab-btn px-4 py-2 text-gray-700 font-medium" onclick="showTab('description', this)">Description</button>
            <button class="tab-btn px-4 py-2 text-gray-700 font-medium" onclick="showTab('details', this)">Details</button>
            <button class="tab-btn px-4 py-2 text-gray-700 font-medium" onclick="showTab('review', this)">Review</button>
        </div>
        <!-- Active underline -->
        <span id="tab-underline" class="absolute bottom-0 h-1 bg-blue-500 transition-all duration-300 rounded"></span>
    </div>

    <!-- Tab contents -->
    <div class="mt-4 border rounded p-4 h-80 overflow-y-auto bg-white">
        <div id="description" class="tab-content">{!! $description !!}</div>
        <div id="details" class="tab-content hidden">{!! $details !!}</div>
        <div id="review" class="tab-content hidden space-y-4">
            @forelse($reviews as $review)
                <div class="border p-4 rounded-lg shadow-sm">
                    <div class="flex items-center gap-3 mb-2">
                        @if($review->custom_reviewer_image)
                            <img src="{{ asset($review->custom_reviewer_image) }}" alt="{{ $review->custom_reviewer_name }}" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600">
                                {{ strtoupper(substr($review->custom_reviewer_name ?? 'U',0,1)) }}
                            </div>
                        @endif
                        <div>
                            <p class="font-semibold text-gray-700">{{ $review->custom_reviewer_name ?? 'Anonymous' }}</p>
                            <div class="flex text-yellow-400">
                                @for($i=1; $i<=5; $i++)
                                    @if($i <= $review->rating)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.49 6.91l6.562-.955L10 0l2.948 5.955 6.562.955-4.755 4.635 1.123 6.545z"/></svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-gray-300" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.49 6.91l6.562-.955L10 0l2.948 5.955 6.562.955-4.755 4.635 1.123 6.545z"/></svg>
                                    @endif
                                @endfor
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700">{{ $review->comment }}</p>
                    @if($review->photos)
                        <div class="mt-2 flex gap-2 overflow-x-auto">
                            @foreach(explode(',', $review->photos) as $photo)
                                <img src="{{ asset($photo) }}" class="w-20 h-20 object-cover rounded" alt="Review photo">
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-gray-500">No reviews yet.</p>
            @endforelse
        </div>
    </div>
</div>

<script>
    const tabs = document.querySelectorAll('.tab-btn');
    const underline = document.getElementById('tab-underline');

    function showTab(tabId, btn) {
        document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
        document.getElementById(tabId).classList.remove('hidden');


        underline.style.width = btn.offsetWidth + 'px';
        underline.style.transform = 'translateX(' + btn.offsetLeft + 'px)';


        tabs.forEach(t => t.classList.remove('text-blue-500'));
        btn.classList.add('text-blue-500');
    }

    document.addEventListener('DOMContentLoaded', () => {
        showTab('description', tabs[0]);
    });
</script>

        </div>
    </div>
   @php
    $endTime = $detailedProduct->discount_end_date * 1000;
@endphp

<div class="container my-3">

    <div class="p-3 bg-white rounded d-flex justify-content-between align-items-center"
         style="box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;">

        <!-- LEFT TEXT -->
        <span class="fw-semibold text-secondary">
            {{ translate('Discount end') }}
        </span>

        <!-- RIGHT TIMER -->
        <div id="countdown" class="d-flex gap-2"></div>
    </div>

</div>
<div class="row mt-4">
    
    <!-- Seller Info (4 Columns) -->
    <div class="col-lg-4 col-md-4 col-sm-12">
        @include('frontend.product_details.seller_info')
    </div>

    <!-- Review Section (8 Columns) -->
    <div class="col-lg-8 col-md-8 col-sm-12">
        @include('frontend.product_details.review_section')
    </div>

</div>

<script>
    let endDate = {{ $endTime }};

    function updateCountdown() {
        let now = new Date().getTime();
        let distance = endDate - now;

        if (distance < 0) {
            document.getElementById("countdown").innerHTML =
                "<span class='text-danger fw-bold small'>Discount Ended</span>";
            return;
        }

        let days = Math.floor(distance / (1000 * 60 * 60 * 24));
        let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        let seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("countdown").innerHTML = `
            <div class="border rounded text-center p-2" style="width: 55px;">
                <div class="fw-bold">${String(days).padStart(2, '0')}</div>
                <small class="text-secondary">Days</small>
            </div>

            <div class="border rounded text-center p-2" style="width: 55px;">
                <div class="fw-bold">${String(hours).padStart(2, '0')}</div>
                <small class="text-secondary">Hours</small>
            </div>

            <div class="border rounded text-center p-2" style="width: 55px;">
                <div class="fw-bold">${String(minutes).padStart(2, '0')}</div>
                <small class="text-secondary">Minutes</small>
            </div>

            <div class="border rounded text-center p-2" style="width: 55px;">
                <div class="fw-bold">${String(seconds).padStart(2, '0')}</div>
                <small class="text-secondary">Seconds</small>
            </div>
        `;
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
</script>


    <!-- Similar Products -->
  <div class="max-w-6xl mx-auto px-4 " style="padding-bottom:20px;">
        <h2 class="text-xl font-bold mb-4">Produits similaires</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach (filter_products(\App\Models\Product::where('category_id', $detailedProduct->category_id))->limit(5)->get() as $similar)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition">
                    <a href="{{ route('product', $similar->slug) }}">
                        <img src="{{ uploaded_asset($similar->thumbnail_img) }}" 
                             class="rounded-t-lg w-full h-32 object-cover">
                        <div class="p-3">
                            <h3 class="text-sm font-medium">{{ $similar->getTranslation('name') }}</h3>
                            <p class="text-blue-600 font-semibold">{{ single_price($similar->unit_price) }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection

@section('script')
<script>
  function buyNow() {
    let formData = $('#add-to-cart-form').serialize() + '&buy_now=1';
    $.post('{{ route('cart.addToCart') }}', formData, function(data) {
        if (data.status === 1) {
            window.location.href = '{{ route('checkout') }}';
        } else {
            console.error('Error adding to cart:', data);
            $('#addToCart-modal-body').html(data.modal_view);
            $('#addToCart').modal('show');
        }
    }).fail(function(xhr, status, error) {
        console.error('AJAX Error:', status, error, xhr.responseText);
        alert('Error communicating with server. Please try again.');
    });
}
</script>
@endsection

