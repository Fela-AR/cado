@extends('backend.layouts.app')

@section('content')
    @if (auth()->user()->can('smtp_settings') &&
            env('MAIL_USERNAME') == null &&
            env('MAIL_PASSWORD') == null)
        <div class="mb-4">
            <div class="alert alert-info d-flex align-items-center p-4 rounded-lg">
                <i class="fas fa-info-circle mr-2"></i>
                {{ translate('Please Configure SMTP Setting to work all email sending functionality') }},
                <a class="alert-link ml-2" href="{{ route('smtp_settings.index') }}">{{ translate('Configure Now') }}</a>
            </div>
        </div>
    @endif
    
    @can('admin_dashboard')
        <!-- Existing Cards (Total Customers, Products, Categories, Brands) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Total Customer Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ translate('Total Customer') }}</p>
                        <h3 class="text-2xl font-semibold">{{ $total_customers }}</h3>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-sm text-gray-600 mb-2">{{ translate('Top Customers') }}</p>
                    <div class="flex -space-x-2">
                        @foreach ($top_customers as $top_customer)
                            <div class="w-8 h-8 rounded-full overflow-hidden border-2 border-white" title="{{ $top_customer->name }}">
                                <img src="{{ uploaded_asset($top_customer->avatar_original) }}" 
                                     class="w-full h-full object-cover"
                                     onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Total Products Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                        <i class="fas fa-box text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ translate('Total Products') }}</p>
                        <h3 class="text-2xl font-semibold">{{ $total_products }}</h3>
                    </div>
                </div>
                <div class="mt-4 space-y-2">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <span class="w-3 h-3 rounded-full bg-green-500 mr-2"></span>
                            <span class="text-sm">{{ translate('In-house Products') }}</span>
                        </div>
                        <span class="text-sm font-semibold">{{ $total_inhouse_products }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <span class="w-3 h-3 rounded-full bg-blue-500 mr-2"></span>
                            <span class="text-sm">{{ translate('Sellers Products') }}</span>
                        </div>
                        <span class="text-sm font-semibold">{{ $total_sellers_products }}</span>
                    </div>
                </div>
            </div>

            <!-- Total Category Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                        <i class="fas fa-layer-group text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ translate('Total Category') }}</p>
                        <h3 class="text-2xl font-semibold">{{ $total_categories }}</h3>
                    </div>
                </div>
                <div class="mt-4 space-y-2">
                    <p class="text-sm text-gray-600 mb-2">{{ translate('Top Categories') }}</p>
                    @foreach ($top_categories as $key => $top_category)
                        @php
                            $lang = App::getLocale();
                            $category = App\Models\CategoryTranslation::where('category_id', $top_category->id)
                                ->where('lang', $lang)
                                ->first();
                        @endphp
                        <div class="flex justify-between items-center">
                            <span class="text-sm truncate" title="{{ $category ? $category->name : translate('Not Found') }}">
                                {{ $category ? $category->name : translate('Not Found') }}
                            </span>
                            <span class="text-sm font-semibold">{{ single_price($top_category->total) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Total Brands Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                        <i class="fas fa-tags text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ translate('Total Brands') }}</p>
                        <h3 class="text-2xl font-semibold">{{ $total_brands }}</h3>
                    </div>
                </div>
                <div class="mt-4 space-y-2">
                    <p class="text-sm text-gray-600 mb-2">{{ translate('Top Brands') }}</p>
                    @foreach ($top_brands as $key => $top_brand)
                        @php
                            $lang = App::getLocale();
                            $brand = App\Models\BrandTranslation::where('brand_id', $top_brand->id)
                                ->where('lang', $lang)
                                ->first();
                        @endphp
                        <div class="flex justify-between items-center">
                            <span class="text-sm truncate" title="{{ $brand ? $brand->name : translate('Not Found') }}">
                                {{ $brand ? $brand->name : translate('Not Found') }}
                            </span>
                            <span class="text-sm font-semibold">{{ single_price($top_brand->total) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sales Statistics and Sellers Statistics -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Sales Statistics -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-blue-600">{{ translate('Sales Statistics') }}</h3>
                        <p class="text-sm text-gray-500">{{ translate('Total Sales') }}: {{ single_price($total_sale) }}</p>
                    </div>
                </div>
                
                <div class="bg-blue-50 rounded-lg p-4 mb-4">
                    <div class="flex justify-between items-center">
                        <span class="text-blue-600 font-semibold">{{ translate('Sales this month') }}</span>
                        <span class="text-blue-600 font-semibold">{{ single_price($sale_this_month) }}</span>
                    </div>
                </div>
                
                <canvas id="graph-3" height="200"></canvas>
                
                <div class="mt-4 grid grid-cols-1 gap-2">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <span class="w-3 h-3 rounded-full bg-blue-500 mr-2"></span>
                            <span class="text-sm">{{ translate('In-house Sales') }}</span>
                        </div>
                        <span class="text-sm font-semibold">{{ single_price($admin_sale_this_month->total_sale) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <span class="w-3 h-3 rounded-full bg-green-500 mr-2"></span>
                            <span class="text-sm">{{ translate('Sellers Sales') }}</span>
                        </div>
                        <span class="text-sm font-semibold">{{ single_price($seller_sale_this_month->total_sale) }}</span>
                    </div>
                </div>
            </div>

            <!-- Sellers Statistics -->
            <div class="bg-white rounded-lg shadow p-6">
                @if (get_setting('vendor_system_activation') == 1)
                    <div>
                        <h3 class="text-lg font-semibold text-blue-600 mb-4">{{ translate('Sellers Statistics') }}</h3>
                        
                        <div class="flex items-center mb-4">
                            <div class="p-3 rounded-full bg-indigo-100 text-indigo-600 mr-4">
                                <i class="fas fa-store text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-500">{{ translate('Total Sellers') }}</p>
                                <h3 class="text-2xl font-semibold">{{ $total_sellers }}</h3>
                            </div>
                        </div>
                        
                        <div class="space-y-3 mb-4">
                            @foreach ($status_wise_sellers as $key => $status_wise_seller)
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center">
                                        <span class="w-3 h-3 rounded-full {{ $status_wise_seller->verification_status == 1 ? 'bg-green-500' : 'bg-red-500' }} mr-2"></span>
                                        <span class="text-sm">
                                            {{ $status_wise_seller->verification_status == 1 ? translate('Approved Sellers') : translate('Pending Seller') }}
                                        </span>
                                    </div>
                                    <span class="text-sm font-semibold">{{ $status_wise_seller->total }}</span>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-2">{{ translate('Top Sellers') }}</p>
                            <div class="flex -space-x-2">
                                @foreach ($top_sellers as $top_seller)
                                    <div class="w-8 h-8 rounded-full overflow-hidden border-2 border-white" title="{{ $top_seller->name }}">
                                        <img src="{{ uploaded_asset($top_seller->avatar_original) }}" 
                                             class="w-full h-full object-cover"
                                             onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <a href="{{ route('sellers.index') }}" class="bg-green-500 text-white text-center py-2 rounded-lg text-sm font-semibold">
                                {{ translate('All Sellers') }}
                            </a>
                            <a href="{{ route('sellers.index') }}?approved_status=0" class="bg-red-500 text-white text-center py-2 rounded-lg text-sm font-semibold">
                                {{ translate('Pending Sellers') }}
                            </a>
                        </div>
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="mb-4">
                            <i class="fas fa-store fa-3x text-gray-400"></i>
                        </div>
                        <p class="text-gray-600 mb-4">{{ translate('Vendor system is not activated') }}</p>
                        <a href="{{ route('activation.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                            {{ translate('Activate Vendor System') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Orders Statistics and In-house Store -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Orders Statistics -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-blue-600 mb-4">{{ translate('Orders Statistics') }}</h3>
                
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-blue-50 rounded-lg p-4 text-center">
                        <div class="p-2 rounded-full bg-blue-100 text-blue-600 inline-block mb-2">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <p class="text-sm text-gray-600">{{ translate('Total Order') }}</p>
                        <h3 class="text-xl font-semibold">{{ $total_order }}</h3>
                    </div>
                    
                    <div class="bg-green-50 rounded-lg p-4 text-center">
                        <div class="p-2 rounded-full bg-green-100 text-green-600 inline-block mb-2">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <p class="text-sm text-gray-600">{{ translate('Order Placed') }}</p>
                        <h3 class="text-xl font-semibold">{{ $total_placed_order }}</h3>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="p-2 rounded-full bg-red-100 text-red-600 mr-3">
                                <i class="fas fa-clock"></i>
                            </div>
                            <span class="text-sm">{{ translate('Pending order') }}</span>
                        </div>
                        <span class="font-semibold">{{ $total_pending_order }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="p-2 rounded-full bg-blue-100 text-blue-600 mr-3">
                                <i class="fas fa-check"></i>
                            </div>
                            <span class="text-sm">{{ translate('Confirmed Order') }}</span>
                        </div>
                        <span class="font-semibold">{{ $total_confirmed_order }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="p-2 rounded-full bg-yellow-100 text-yellow-600 mr-3">
                                <i class="fas fa-box"></i>
                            </div>
                            <span class="text-sm">{{ translate('Processed Order') }}</span>
                        </div>
                        <span class="font-semibold">{{ $total_picked_up_order }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="p-2 rounded-full bg-purple-100 text-purple-600 mr-3">
                                <i class="fas fa-shipping-fast"></i>
                            </div>
                            <span class="text-sm">{{ translate('Order Shipped') }}</span>
                        </div>
                        <span class="font-semibold">{{ $total_shipped_order }}</span>
                    </div>
                </div>
                
                <div class="mt-6">
                    <a href="{{ route('all_orders.index') }}" class="bg-blue-600 text-white text-center py-2 rounded-lg block font-semibold">
                        {{ translate('All Orders') }}
                    </a>
                </div>
            </div>

            <!-- In-house Store -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-blue-600 mb-4">{{ translate('In-house Store') }}</h3>
                
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-lg p-4 text-center">
                        <div class="p-2 rounded-full bg-gray-100 text-gray-600 inline-block mb-2">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <p class="text-sm text-gray-600">{{ translate('Products') }}</p>
                        <h3 class="text-xl font-semibold">{{ $total_inhouse_products }}</h3>
                    </div>
                    
                    <div class="bg-green-50 rounded-lg p-4 text-center">
                        <div class="p-2 rounded-full bg-green-100 text-green-600 inline-block mb-2">
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="text-sm text-gray-600">{{ translate('Ratings') }}</p>
                        <h3 class="text-xl font-semibold">{{ number_format($inhouse_product_rating, 2) }}</h3>
                    </div>
                    
                    <div class="bg-blue-50 rounded-lg p-4 text-center">
                        <div class="p-2 rounded-full bg-blue-100 text-blue-600 inline-block mb-2">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <p class="text-sm text-gray-600">{{ translate('Total Orders') }}</p>
                        <h3 class="text-xl font-semibold">{{ $total_inhouse_order }}</h3>
                    </div>
                </div>
                
                <div class="mb-4">
                    <p class="text-sm text-gray-600 mb-2">{{ translate('Total Sales') }}</p>
                    <h3 class="text-2xl font-semibold text-blue-600">{{ single_price($total_inhouse_sale) }}</h3>
                </div>
                
                <canvas id="graph-2" height="150"></canvas>
                
                <div class="mt-4">
                    <a href="{{ route('inhouse_orders.index') }}" class="bg-blue-600 text-white text-center py-2 rounded-lg block font-semibold">
                        {{ translate('All In-house Orders') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- In-house Top Categories -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="mb-4">
                    <h2 class="text-lg font-semibold text-blue-600 mb-1">{{ translate('In-house Top Categories') }}</h2>
                    <h4 class="text-sm text-gray-600">{{ translate('By Sales') }}</h4>
                </div>
                
                <!-- Navigation Tabs -->
                <div class="flex space-x-2 mb-4">
                    <button class="inhouse_top_categories px-3 py-1 rounded-lg bg-blue-100 text-blue-600 text-sm font-medium" data-target="all">
                        {{ translate('All') }}
                    </button>
                    <button class="inhouse_top_categories px-3 py-1 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium" data-target="DAY">
                        {{ translate('Today') }}
                    </button>
                    <button class="inhouse_top_categories px-3 py-1 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium" data-target="WEEK">
                        {{ translate('Week') }}
                    </button>
                    <button class="inhouse_top_categories px-3 py-1 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium" data-target="MONTH">
                        {{ translate('Month') }}
                    </button>
                </div>
                
                <!-- Categories Content -->
                <div class="h-72 overflow-y-auto px-1">
                    @foreach (['all', 'DAY', 'WEEK', 'MONTH'] as $filter)
                        <div id="inhouse-top-categories-{{ $filter }}" class="inhouse-top-categories-content {{ $filter == 'all' ? '' : 'hidden' }}">
                            {!! $inhouse_top_categories[$filter] !!}
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- In-house Top Brands -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="mb-4">
                    <h2 class="text-lg font-semibold text-blue-600 mb-1">{{ translate('In-house Top Brands') }}</h2>
                    <h4 class="text-sm text-gray-600">{{ translate('By Sales') }}</h4>
                </div>
                
                <!-- Navigation Tabs -->
                <div class="flex space-x-2 mb-4">
                    <button class="inhouse_top_brands px-3 py-1 rounded-lg bg-blue-100 text-blue-600 text-sm font-medium" data-target="all">
                        {{ translate('All') }}
                    </button>
                    <button class="inhouse_top_brands px-3 py-1 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium" data-target="DAY">
                        {{ translate('Today') }}
                    </button>
                    <button class="inhouse_top_brands px-3 py-1 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium" data-target="WEEK">
                        {{ translate('Week') }}
                    </button>
                    <button class="inhouse_top_brands px-3 py-1 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium" data-target="MONTH">
                        {{ translate('Month') }}
                    </button>
                </div>
                
                <!-- Brands Content -->
                <div class="h-72 overflow-y-auto px-1">
                    @foreach (['all', 'DAY', 'WEEK', 'MONTH'] as $filter)
                        <div id="inhouse-top-brands-{{ $filter }}" class="inhouse-top-brands-content {{ $filter == 'all' ? '' : 'hidden' }}">
                            {!! $inhouse_top_brands[$filter] !!}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        @if (get_setting('vendor_system_activation') == 1)
            <!-- Top Seller & Products -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <!-- Header -->
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                    <div class="mb-3 md:mb-0">
                        <h2 class="text-lg font-semibold text-blue-600 mb-1">{{ translate('Top Seller & Products') }}</h2>
                        <h4 class="text-sm text-gray-600">{{ translate('By Sales') }}</h4>
                    </div>
                    
                    <!-- Navigation Tabs -->
                    <div class="flex space-x-2">
                        <button class="top_sellers_products_tab px-3 py-1 rounded-lg bg-blue-100 text-blue-600 text-sm font-medium" data-target="all">
                            {{ translate('All') }}
                        </button>
                        <button class="top_sellers_products_tab px-3 py-1 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium" data-target="DAY">
                            {{ translate('Today') }}
                        </button>
                        <button class="top_sellers_products_tab px-3 py-1 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium" data-target="WEEK">
                            {{ translate('Week') }}
                        </button>
                        <button class="top_sellers_products_tab px-3 py-1 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium" data-target="MONTH">
                            {{ translate('Month') }}
                        </button>
                    </div>
                </div>
                
                <!-- Sellers & Products Content -->
                <div id="top-sellers-products-section">
                    @foreach (['all', 'DAY', 'WEEK', 'MONTH'] as $filter)
                        <div id="top-sellers-products-{{ $filter }}" class="top-sellers-products-content {{ $filter == 'all' ? '' : 'hidden' }}">
                            {!! $top_sellers_products[$filter] !!}
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endcan
@endsection

@section('script')
    <!-- dashboard script -->
    @include('backend.dashboard.dashboard_js')

    <script type="text/javascript">
        AIZ.plugins.chart('#graph-3', {
            type: 'line',
            data: {
                labels: [
                    @foreach ($sales_stat as $month => $row)
                        "{{ $month }}",
                    @endforeach
                ],
                datasets: [{
                        fill: false,
                        borderColor: '#009ef7',
                        label: "{{ translate('Yearly Sales') }}",
                        data: [
                            @foreach ($sales_stat as $row)
                                {{ $row[0]->total }},
                            @endforeach
                        ],
                    }]
            },
            options: {
                legend: {
                    labels: {
                        fontFamily: 'sans-serif',
                        fontColor: "#000",
                        boxWidth: 10,
                        usePointStyle: true
                    },
                    onClick: function() {
                        return '';
                    },
                    position: 'bottom'
                },
                scales: {
                    x: {
                        display: false,
                        drawBorder: false,
                    },
                    y: {
                        display: false,
                        drawBorder: false,
                    },
                }
            }
        });

        AIZ.plugins.chart('#graph-2', {
            type: 'doughnut',
            data: {
                labels: [
                    @foreach ($payment_type_wise_inhouse_sale as $row)
                        "{{ ucwords(str_replace('_', ' ', $row->payment_type)) }}",
                    @endforeach
                ],
                datasets: [{
                    label: 'Total Sales',
                    data: [
                        @foreach ($payment_type_wise_inhouse_sale as $row)
                            {{ $row->total_amount }},
                        @endforeach
                    ],
                    backgroundColor: [
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)',
                        'rgb(255, 205, 86)'
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        align: 'center',
                        labels: {
                            usePointStyle: true,
                            fontSize: 11,
                            boxWidth: 30
                        },
                    },
                }
            }
        });

        // Tab click handlers for client-side filtering
        $(document).ready(function() {
            // Category tabs
            $('.inhouse_top_categories').on('click', function() {
                $('.inhouse_top_categories').removeClass('bg-blue-100 text-blue-600').addClass('bg-gray-100 text-gray-600');
                $(this).removeClass('bg-gray-100 text-gray-600').addClass('bg-blue-100 text-blue-600');
                
                var target = $(this).data('target');
                $('.inhouse-top-categories-content').addClass('hidden');
                $('#inhouse-top-categories-' + target).removeClass('hidden');
            });

            // Brand tabs
            $('.inhouse_top_brands').on('click', function() {
                $('.inhouse_top_brands').removeClass('bg-blue-100 text-blue-600').addClass('bg-gray-100 text-gray-600');
                $(this).removeClass('bg-gray-100 text-gray-600').addClass('bg-blue-100 text-blue-600');
                
                var target = $(this).data('target');
                $('.inhouse-top-brands-content').addClass('hidden');
                $('#inhouse-top-brands-' + target).removeClass('hidden');
            });

            // Seller & Product tabs
            $('.top_sellers_products_tab').on('click', function() {
                $('.top_sellers_products_tab').removeClass('bg-blue-100 text-blue-600').addClass('bg-gray-100 text-gray-600');
                $(this).removeClass('bg-gray-100 text-gray-600').addClass('bg-blue-100 text-blue-600');
                
                var target = $(this).data('target');
                $('.top-sellers-products-content').addClass('hidden');
                $('#top-sellers-products-' + target).removeClass('hidden');
            });
        });

        function top_category_products(category_id, e) {
            $(".top_category_products").removeClass("bg-blue-100 text-blue-600").addClass("bg-gray-100 text-gray-600");
            $(e).removeClass("bg-gray-100 text-gray-600").addClass("bg-blue-100 text-blue-600");
            $(".top_category_product_table").addClass("hidden");
            $("#top_category_product_table_" + category_id).removeClass("hidden");
        }

        function top_sellers_products(seller_id, e) {
            $(".top_sellers_products").removeClass("bg-blue-100 text-blue-600").addClass("bg-gray-100 text-gray-600");
            $(e).removeClass("bg-gray-100 text-gray-600").addClass("bg-blue-100 text-blue-600");
            $(".top_sellers_product_table").addClass("hidden");
            $("#top_sellers_product_table_" + seller_id).removeClass("hidden");
        }

        function top_brands_products(brand_id, e) {
            $(".top_brands_products").removeClass("bg-blue-100 text-blue-600").addClass("bg-gray-100 text-gray-600");
            $(e).removeClass("bg-gray-100 text-gray-600").addClass("bg-blue-100 text-blue-600");
            $(".top_brands_product_table").addClass("hidden");
            $("#top_brands_product_table_" + brand_id).removeClass("hidden");
        }
    </script>
@endsection