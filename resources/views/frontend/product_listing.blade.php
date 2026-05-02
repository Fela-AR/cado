@extends('frontend.layouts.app')

@section('content')
<div class="bg-gray-100 py-6">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            <!-- Sidebar Filters -->
            <aside class="lg:col-span-1 space-y-6">
                <!-- Categories -->
                <div class="bg-white rounded-xl shadow p-4">
                    <h3 class="text-lg font-semibold mb-3">{{ translate('Categories') }}</h3>
                    <ul class="space-y-2">
                        @foreach ($categories as $category)
                            <li>
                                <a href="{{ route('products.category', $category->slug) }}"
                                   class="block text-gray-600 hover:text-primary">
                                    {{ $category->getTranslation('name') }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Price Filter -->
                <div class="bg-white rounded-xl shadow p-4">
                    <h3 class="text-lg font-semibold mb-3">{{ translate('Filter by price') }}</h3>
                    <form action="{{ route('search') }}" method="GET" class="space-y-3">
                        <input type="number" name="min_price" placeholder="{{ translate('Min') }}"
                               class="w-full border rounded-lg px-3 py-2">
                        <input type="number" name="max_price" placeholder="{{ translate('Max') }}"
                               class="w-full border rounded-lg px-3 py-2">
                        <button type="submit"
                                class="w-full bg-primary text-white py-2 rounded-lg hover:bg-primary-dark">
                            {{ translate('Apply') }}
                        </button>
                    </form>
                </div>

                <!-- Condition Filter -->
                <div class="bg-white rounded-xl shadow p-4">
                    <h3 class="text-lg font-semibold mb-3">{{ translate('Condition') }}</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ request()->fullUrlWithQuery(['condition' => 'new']) }}"
                               class="text-gray-600 hover:text-primary">{{ translate('New') }}</a></li>
                        <li><a href="{{ request()->fullUrlWithQuery(['condition' => 'used']) }}"
                               class="text-gray-600 hover:text-primary">{{ translate('Used') }}</a></li>
                    </ul>
                </div>

                <!-- Attributes -->
                @foreach ($attributes as $attribute)
                    <div class="bg-white rounded-xl shadow p-4">
                        <h3 class="text-lg font-semibold mb-3">{{ $attribute->getTranslation('name') }}</h3>
                        <ul class="space-y-2">
                            @foreach ($attribute->attribute_values as $value)
                                <li>
                                    <a href="{{ request()->fullUrlWithQuery([$attribute->slug => $value->value]) }}"
                                       class="text-gray-600 hover:text-primary">
                                        {{ $value->value }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </aside>

            <!-- Product Grid -->
            <main class="lg:col-span-3">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">{{ translate('Products') }}</h2>
                    <form action="{{ route('search') }}" method="GET">
                        <select name="sort_by" class="border rounded-lg px-3 py-2"
                                onchange="this.form.submit()">
                            <option value="">{{ translate('Sort by') }}</option>
                            <option value="1" @if ($sort_by == '1') selected @endif>{{ translate('Newest') }}</option>
                            <option value="2" @if ($sort_by == '2') selected @endif>{{ translate('Oldest') }}</option>
                            <option value="3" @if ($sort_by == '3') selected @endif>{{ translate('Price low to high') }}</option>
                            <option value="4" @if ($sort_by == '4') selected @endif>{{ translate('Price high to low') }}</option>
                        </select>
                    </form>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                 @forelse ($products as $product)
    <div class="bg-white rounded-xl shadow hover:shadow-lg transition group relative">

        <!-- Product Image (click goes to details) -->
        <a href="{{ route('product', $product->slug) }}">
            <img src="{{ uploaded_asset($product->thumbnail_img) }}"
                 alt="{{ $product->getTranslation('name') }}"
                 class="w-full h-48 object-cover rounded-t-xl">
        </a>

        <div class="p-4">
            <!-- Product Name -->
            <h3 class="text-base font-semibold mb-2">
                <a href="{{ route('product', $product->slug) }}" 
                   class="hover:text-primary">
                    {{ $product->getTranslation('name') }}
                </a>
            </h3>

            <!-- Price -->
            <p class="text-primary font-bold mb-3">
                {{ home_discounted_base_price($product) }}
            </p>

            <!-- Buttons -->
            <div class="flex space-x-2">
                <!-- View Details -->
                <a href="{{ route('product', $product->slug) }}"
                   class="flex-1 text-center bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600">
                    {{ translate('Details') }}
                </a>

                <!-- Add to Cart (modal) -->
                <button type="button"
                        onclick="showAddToCartModal({{ $product->id }})"
                        class="flex items-center justify-center bg-primary text-white px-3 rounded-lg hover:bg-primary-dark">
                    <i class="la la-shopping-cart"></i>
                </button>
            </div>
        </div>
    </div>
@empty
    <div class="col-span-3 text-center text-gray-500">
        {{ translate('No products found') }}
    </div>
@endforelse


                </div>

                <!-- Pagination -->
               <div class="mt-4 text-center"> {{ $products->appends(request()->input())->links() }} </div>
            </main>

        </div>
    </div>
</div>
@endsection
