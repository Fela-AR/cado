@php
    // Add indentation spacing (NOT hyphens – safe for Hummingbird)
    $indent = str_repeat('&nbsp;&nbsp;&nbsp;', $child_category->level);

    // Define label for parent/child
    $label = $child_category->level == 0 ? 'Parent' : 'Child';
@endphp

<li id="{{ $child_category->id }}">
    {!! $indent !!} 
    <strong>{{ $child_category->getTranslation('name') }}</strong>
    <small class="text-muted">({{ $label }})</small>

    @if ($child_category->childrenCategories->count() > 0)
        <ul>
            @foreach ($child_category->childrenCategories as $child)
                @include('backend.product.products.child_category', ['child_category' => $child])
            @endforeach
        </ul>
    @endif
</li>
