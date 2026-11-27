<div id="blogPostsContainer">
    <div class="blog-loading-spinner">
        <i class="fa-solid fa-circle-notch fa-spin"></i> Loading articles...
    </div>
    @if(request('tag'))
        <div style="margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
            <span style="color: var(--text-secondary); font-size: 14px;">Filtering by tag:</span>
            <span style="background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); padding: 4px 12px; border-radius: 100px; font-size: 12px; font-weight: 700;">
                #{{ request('tag') }}
            </span>
            <a href="{{ route('blog.index', array_filter(['category' => request('category'), 'q' => request('q'), 'sort' => request('sort')])) }}" class="blog-ajax-link" style="color: var(--text-secondary); font-size: 13px; text-decoration: underline;">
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
                                <span class="blog-category-tag" style="background: {{ $post->category->color ? $post->category->color . '22' : 'rgba(59,130,246,0.15)' }}; color: {{ $post->category->color ?: '#60a5fa' }};">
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
                                    <div style="font-weight: 600; color: #fff;">{{ $post->author_name }}</div>
                                    <span class="author-role-badge" style="background: rgba(255,255,255,0.06); color: {{ \App\BlogPost::roleColorFor($post->author_role) }};">
                                        {{ $post->author_role }}
                                    </span>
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
            <div style="grid-column: 1 / -1; padding: 60px 20px; text-align: center; background: var(--card-bg, rgba(17, 24, 39, 0.7)); border-radius: 18px; border: 1px solid var(--border-color, rgba(255, 255, 255, 0.08));">
                <i class="fa-solid fa-feather-pointed" style="font-size: 42px; color: #3b82f6; margin-bottom: 16px; opacity: 0.8;"></i>
                <h3 style="color: #fff; font-size: 20px; font-weight: 700; margin-bottom: 8px;">No Blog Articles Found</h3>
                <p style="color: var(--text-secondary); font-size: 14px; max-width: 480px; margin: 0 auto 20px;">
                    We couldn't find any published articles matching your criteria. Try adjusting your search keywords or topic category.
                </p>
                @if(request()->hasAny(['q', 'category', 'tag']))
                    <a href="{{ route('blog.index') }}" class="btn btn-secondary blog-ajax-link" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 18px; border-radius: 8px; text-decoration: none;">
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
