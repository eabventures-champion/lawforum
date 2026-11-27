<div id="blogPostsContainer">
    <div class="blog-loading-spinner">
        <i class="fa-solid fa-circle-notch fa-spin"></i> Loading articles...
    </div>

    @if(request('tag'))
        <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <span style="color: #475569; font-size: 13.5px; font-weight: 600;">Filtering by tag:</span>
            <span style="background: #e6f4f1; color: #0f766e; border: 1px solid #cceae4; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700;">
                #{{ request('tag') }}
            </span>
            <a href="{{ route('blog.index', array_filter(['category' => request('category'), 'q' => request('q'), 'sort' => request('sort')])) }}" class="blog-ajax-link" style="color: #0f766e; font-size: 13px; font-weight: 600; text-decoration: underline;">
                Clear tag
            </a>
        </div>
    @endif

    <!-- Posts Grid -->
    <div class="blog-grid">
        @forelse($posts as $post)
            <article class="blog-card">
                <a href="{{ route('blog.show', $post->slug) }}" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; flex: 1;">
                    @if($post->cover_url)
                        <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" class="blog-card-cover" loading="lazy">
                    @else
                        <div class="blog-card-cover-placeholder">
                            <i class="fa-solid fa-newspaper"></i>
                        </div>
                    @endif

                    <div class="blog-card-body">
                        <div class="blog-meta-top">
                            @if($post->category)
                                <span class="blog-category-tag">
                                    {{ $post->category->name }}
                                </span>
                            @else
                                <span class="blog-category-tag">General Legal</span>
                            @endif
                            <span>&bull;</span>
                            <span>{{ $post->reading_time }} min read</span>
                        </div>

                        <h3 class="blog-card-title">{{ $post->title }}</h3>

                        <p class="blog-card-excerpt">
                            {{ $post->excerpt ?: \Illuminate\Support\Str::limit(\App\BlogPost::plainText($post->content), 120) }}
                        </p>

                        <div class="blog-card-footer">
                            <div class="blog-author-info">
                                <div class="blog-author-avatar">
                                    {{ strtoupper(substr($post->author_name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="blog-author-name">{{ $post->author_name }}</div>
                                    <span class="author-role-badge">{{ $post->author_role }}</span>
                                </div>
                            </div>

                            <span title="{{ $post->published_at ? $post->published_at->format('M j, Y') : '' }}">
                                {{ $post->published_at ? $post->published_at->diffForHumans() : '' }}
                            </span>
                        </div>
                    </div>
                </a>
            </article>
        @empty
            <div class="blog-empty-card">
                <div class="blog-empty-icon">
                    <i class="fa-solid fa-feather-pointed"></i>
                </div>
                <h3 style="color: #0f172a; font-size: 20px; font-weight: 800; margin-bottom: 8px;">No Blog Articles Found</h3>
                <p style="color: #64748b; font-size: 14px; max-width: 460px; margin: 0 auto 20px; line-height: 1.6;">
                    We couldn't find any published articles matching your criteria. Try adjusting your search keywords or topic category.
                </p>
                @if(request()->hasAny(['q', 'category', 'tag']))
                    <a href="{{ route('blog.index') }}" class="blog-ajax-link" style="display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px; border-radius: 9px; background: #161925; color: #ffffff; font-size: 13.5px; font-weight: 700; text-decoration: none;">
                        <i class="fa-solid fa-rotate-left"></i> View All Articles
                    </a>
                @endif
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="blog-pagination-wrap" style="display: flex; justify-content: center; margin-top: 20px;">
        {{ $posts->links() }}
    </div>
</div>
