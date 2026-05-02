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
    <div class="max-w-6xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-2 gap-10">

        <!-- Left: Product Images -->
        <div>
            @include('frontend.product_details.image_gallery') 
            {{-- keep gallery logic, just ensure Tailwind classes --}}
        </div>

        <!-- Right: Product Info -->
        <div>
            <h1 class="text-2xl font-bold mb-2">{{ $detailedProduct->getTranslation('name') }}</h1>
            
            <div class="flex items-center gap-2 mb-4">
                <span class="text-yellow-500">⭐ {{ number_format($detailedProduct->rating, 1) }}</span>
                <span class="text-gray-500 text-sm">({{ $detailedProduct->reviews->count() }} avis)</span>
            </div>

            <p class="text-3xl font-semibold text-gray-900 mb-4">
                {{ single_price($detailedProduct->unit_price) }}
            </p>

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
            <div class="mb-6">
                <label class="block mb-2 font-medium">Quantité</label>
                <input type="number" name="quantity" value="1" min="1"
                       class="w-24 border rounded-lg px-3 py-2"
                       onchange="getVariantPrice()">
            </div>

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

            <!-- Description -->
            <p class="text-gray-700 leading-relaxed">
                {!! $detailedProduct->getTranslation('description') !!}
            </p>
        </div>
    </div>

    <!-- Similar Products -->
    <div class="max-w-6xl mx-auto px-4 py-10">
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
