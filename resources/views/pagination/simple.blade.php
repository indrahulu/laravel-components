@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between gap-2">
        @if ($paginator->onFirstPage())
            <span
                class="inline-flex h-8 items-center rounded-sm border border-border-default bg-bg-surface px-3 text-xs font-medium text-text-muted opacity-70">
                <x-icon name="lucide-chevron-left" class="h-4 w-4" />
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                class="inline-flex h-8 items-center rounded-sm border border-border-default bg-bg-surface px-3 text-xs font-medium text-text-secondary transition hover:bg-bg-surface-muted hover:text-text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring">
                <x-icon name="lucide-chevron-left" class="h-4 w-4" />
            </a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                class="inline-flex h-8 items-center rounded-sm border border-border-default bg-bg-surface px-3 text-xs font-medium text-text-secondary transition hover:bg-bg-surface-muted hover:text-text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring">
                <x-icon name="lucide-chevron-right" class="h-4 w-4" />
            </a>
        @else
            <span
                class="inline-flex h-8 items-center rounded-sm border border-border-default bg-bg-surface px-3 text-xs font-medium text-text-muted opacity-70">
                <x-icon name="lucide-chevron-right" class="h-4 w-4" />
            </span>
        @endif
    </nav>
@endif
