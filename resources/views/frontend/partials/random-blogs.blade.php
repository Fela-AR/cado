<section class="cm-container cm-section">
    <div class="cm-section-head">
        <h3>Actus & évènements</h3>
        <div class="cm-section-links">
            <a class="cm-link-blue" href="{{route('blog')}}">Voir le blog</a>
        </div>
    </div>

    <div class="cm-hscroll">
        @foreach($blogs as $blog)
            <article class="cm-card cm-news">
                <div class="cm-news-media">
                    {{-- Example: use emoji/icon or thumbnail --}}
                    <img src="{{ $blog->logo != null ? uploaded_asset($blog->logo) : static_asset('assets/img/placeholder.jpg') }}" alt="image" class="w-16 h-16 object-cover rounded">
                    <span class="cm-tag {{ $blog->type === 'event' ? 'cm-tag--red' : 'cm-tag--blue' }}">
                        {{ ucfirst($blog->type) }}
                    </span>
                </div>
                <div class="cm-card-body">
                    <h4 class="cm-card-title">{{ $blog->title }}</h4>
                    <p class="cm-card-excerpt">{{ Str::limit($blog->excerpt, 80) }}</p>
                    <div class="cm-reactions">
                        <span class="cm-chip">❤️ {{ $blog->likes ?? 0 }}</span>
                        <span class="cm-chip">💬 {{ $blog->comments_count ?? 0 }}</span>
                        <span class="cm-chip">🔗 {{ $blog->shares ?? 0 }}</span>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
