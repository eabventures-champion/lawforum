@if ($paginator->hasPages())
    <style>
        .custom-pagination-nav {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            margin: 32px 0 20px 0;
            width: 100%;
            box-sizing: border-box;
        }
        .custom-pagination-info {
            font-size: 13px;
            color: var(--text-secondary, #94a3b8);
        }
        .custom-pagination-info span {
            font-weight: 700;
            color: #fff;
        }
        .custom-pagination-list {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
            padding: 0;
            margin: 0;
            flex-wrap: wrap;
            justify-content: center;
        }
        .custom-pagination-list .page-item {
            display: inline-flex;
        }
        .custom-pagination-list .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-width: 38px;
            height: 38px;
            padding: 0 13px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #cbd5e1;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-color, rgba(255, 255, 255, 0.1));
            text-decoration: none;
            transition: all 0.2s ease;
            user-select: none;
        }
        .custom-pagination-list .page-link:hover:not(.dots) {
            color: #fff;
            background: rgba(59, 130, 246, 0.18);
            border-color: #3b82f6;
            transform: translateY(-1px);
        }
        .custom-pagination-list .page-item.active .page-link {
            color: #fff;
            background: #3b82f6;
            border-color: #3b82f6;
            box-shadow: 0 4px 14px rgba(59, 130, 246, 0.4);
            font-weight: 700;
        }
        .custom-pagination-list .page-item.disabled .page-link {
            color: #64748b;
            background: rgba(255, 255, 255, 0.02);
            border-color: rgba(255, 255, 255, 0.05);
            cursor: not-allowed;
            pointer-events: none;
        }
        .custom-pagination-list .page-link.dots {
            border: none;
            background: transparent;
            cursor: default;
            color: #64748b;
        }
    </style>

    <nav class="custom-pagination-nav" role="navigation" aria-label="Pagination Navigation">
        <div class="custom-pagination-info">
            Showing <span>{{ $paginator->firstItem() }}</span> to <span>{{ $paginator->lastItem() }}</span> of <span>{{ number_format($paginator->total()) }}</span> documents
        </div>

        <ul class="custom-pagination-list">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link"><i class="fa-solid fa-chevron-left" style="font-size: 11px;"></i> Prev</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"><i class="fa-solid fa-chevron-left" style="font-size: 11px;"></i> Prev</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link dots">{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Next <i class="fa-solid fa-chevron-right" style="font-size: 11px;"></i></a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link">Next <i class="fa-solid fa-chevron-right" style="font-size: 11px;"></i></span>
                </li>
            @endif
        </ul>
    </nav>
@endif
