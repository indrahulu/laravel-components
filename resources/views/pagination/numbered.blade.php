@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        <div class="flex items-center justify-between gap-2 sm:hidden">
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
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between sm:gap-3">
            <div>
                <p class="text-xs text-text-muted">
                    @if ($paginator->firstItem())
                        <span class="">{{ $paginator->firstItem() }}</span>
                        -
                        <span class="">{{ $paginator->lastItem() }}</span>
                    @else
                        <span class="">{{ $paginator->count() }}</span>
                    @endif
                    dari
                    <span class="">{{ $paginator->total() }}</span>
                </p>
            </div>

            <div>
                <span class="inline-flex items-center -space-x-px rounded-sm">
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                            <span
                                class="inline-flex h-8 w-8 items-center justify-center rounded-l-sm border border-border-default bg-bg-surface text-text-muted opacity-70"
                                aria-hidden="true">
                                <x-icon name="lucide-chevron-left" class="h-4 w-4" />
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-l-sm border border-border-default bg-bg-surface text-text-secondary transition hover:bg-bg-surface-muted hover:text-text-primary focus-visible:z-10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring"
                            aria-label="{{ __('pagination.previous') }}">
                            <x-icon name="lucide-chevron-left" class="h-4 w-4" />
                        </a>
                    @endif

                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span aria-disabled="true">
                                <span
                                    class="inline-flex h-8 min-w-8 items-center justify-center border border-border-default bg-bg-surface px-2 text-xs font-medium text-text-muted">
                                    {{ $element }}
                                </span>
                            </span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page === $paginator->currentPage())
                                    <span aria-current="page">
                                        <span
                                            class="inline-flex h-8 min-w-8 items-center justify-center border border-border-strong bg-bg-surface-muted px-2 text-xs font-semibold text-text-primary">
                                            {{ $page }}
                                        </span>
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                        class="inline-flex h-8 min-w-8 items-center justify-center border border-border-default bg-bg-surface px-2 text-xs font-medium text-text-secondary transition hover:bg-bg-surface-muted hover:text-text-primary focus-visible:z-10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring"
                                        aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-r-sm border border-border-default bg-bg-surface text-text-secondary transition hover:bg-bg-surface-muted hover:text-text-primary focus-visible:z-10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus-ring"
                            aria-label="{{ __('pagination.next') }}">
                            <x-icon name="lucide-chevron-right" class="h-4 w-4" />
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                            <span
                                class="inline-flex h-8 w-8 items-center justify-center rounded-r-sm border border-border-default bg-bg-surface text-text-muted opacity-70"
                                aria-hidden="true">
                                <x-icon name="lucide-chevron-right" class="h-4 w-4" />
                            </span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
