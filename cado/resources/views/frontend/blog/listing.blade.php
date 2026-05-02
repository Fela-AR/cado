@extends('frontend.layouts.app')

@section('content')
    <section class="py-4 bg-gray-100">
        <div class="container mx-auto p-4">
            <h1 class="text-2xl font-bold mb-4">Blogs</h1>
            
            <!-- Search and Category Filters -->
            <form id="search-form" action="" method="GET" class="mb-4">
                <div class="flex mb-4">
                    <input type="text" name="search" value="{{ $search ?? '' }}" class="border rounded-l px-4 py-2 flex-grow" placeholder="Rechercher..." autocomplete="off">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-r hover:bg-blue-600">Rechercher</button>
                </div>
                <div class="flex overflow-x-auto space-x-2">
                    <a href="?search={{ $search ?? '' }}" class="bg-gray-200 px-4 py-2 rounded whitespace-nowrap {{ empty($selected_categories) ? 'bg-blue-500 text-white' : '' }}">Tous</a>
                    @foreach (get_all_blog_categories() as $category)
                        <label for="cat-{{ $category->id }}" class="bg-gray-200 px-4 py-2 rounded whitespace-nowrap cursor-pointer {{ in_array($category->slug, $selected_categories ?? []) ? 'bg-blue-500 text-white' : '' }}">
                            {{ $category->category_name }}
                        </label>
                        <input type="checkbox" id="cat-{{ $category->id }}" name="selected_categories[]" value="{{ $category->slug }}" @if (in_array($category->slug, $selected_categories ?? [])) checked @endif class="hidden" onchange="filter()">
                    @endforeach
                </div>
            </form>
            
            <!-- Blogs Grid -->
            <div class="flex flex-wrap -mx-2">
                @foreach($blogs as $blog)
                    <div class="w-full md:w-1/2 lg:w-1/3 p-2">
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <a href="{{ url('blog/' . $blog->slug) }}" class="block">
                                <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                     data-src="{{ uploaded_asset($blog->banner) }}"
                                     alt="{{ $blog->title }}"
                                     class="w-full h-48 object-cover lazyload">
                            </a>
                            <div class="p-4">
                                <h2 class="text-lg font-semibold mb-2 line-clamp-2">
                                    <a href="{{ url('blog/' . $blog->slug) }}" class="text-gray-800 hover:text-blue-600" title="{{ $blog->title }}">
                                        {{ $blog->title }}
                                    </a>
                                </h2>
                                <p class="text-gray-600 mb-3 line-clamp-3" title="{{ $blog->short_description }}">
                                    {{ $blog->short_description }}
                                </p>
                                <p class="text-gray-600 text-sm mb-3">{{ date('d M Y', strtotime($blog->created_at)) }}</p>
                                @if($blog->category != null)
                                    <p class="text-blue-500 text-sm mb-3">{{ $blog->category->category_name }}</p>
                                @endif
                                <a href="{{ url('blog/' . $blog->slug) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 inline-block">Lire l'article complet</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-4 text-center">
                {{ $blogs->appends(request()->input())->links() }}
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script type="text/javascript">
        function filter(){
            $('#search-form').submit();
        }
    </script>
@endsection