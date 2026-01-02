<div class="dt-layout-row">
    {{-- Showing X to Y of Z entries --}}
    <div class="dt-layout-cell dt-start">

        <div class="dt-info" aria-live="polite" role="status">
            {{ __('showing') }}
            {{ $locale === 'en' ? $paginator->firstItem() : toNepaliNumber($paginator->firstItem()) }}

            {{ __('to') }}
            {{ $locale === 'en' ? $paginator->lastItem() : toNepaliNumber($paginator->lastItem()) }}

            {{ __('of') }}
            {{ $locale === 'en' ? $paginator->total() : toNepaliNumber($paginator->total()) }}

            {{ __('entries') }}
        </div>
    </div>

    {{-- Pagination Buttons --}}
    @if ($paginator->hasPages())
        <div class="dt-layout-cell dt-end">
            <div class="dt-paging paging_full_numbers">

                {{-- First Page --}}
                <button class="dt-paging-button {{ $paginator->onFirstPage() ? 'disabled' : '' }} first" role="link"
                    type="button" aria-disabled="{{ $paginator->onFirstPage() ? 'true' : 'false' }}"
                    wire:click="gotoPage(1)">
                    «
                </button>

                {{-- Previous --}}
                <button class="dt-paging-button {{ $paginator->onFirstPage() ? 'disabled' : '' }} previous"
                    role="link" type="button" aria-disabled="{{ $paginator->onFirstPage() ? 'true' : 'false' }}"
                    wire:click="previousPage">
                    ‹
                </button>

                {{-- Page Numbers --}}
                @php
                    $total = $paginator->lastPage();
                    $current = $paginator->currentPage();
                    $maxVisible = 6;

                    // Calculate start and end page
                    $start = max($current - intval($maxVisible / 2), 1);
                    $end = $start + $maxVisible - 1;

                    if ($end > $total) {
                        $end = $total;
                        $start = max($end - $maxVisible + 1, 1);
                    }
                @endphp

                @for ($page = $start; $page <= $end; $page++)
                    <button class="dt-paging-button {{ $paginator->currentPage() == $page ? 'current' : '' }}"
                        role="link" type="button"
                        aria-current="{{ $paginator->currentPage() == $page ? 'page' : '' }}"
                        wire:click="gotoPage({{ $page }})">
                        {{ $locale === 'en' ? $page : toNepaliNumber($page) }}
                    </button>
                @endfor
                {{-- Next Page --}}
                <button class="dt-paging-button {{ $paginator->hasMorePages() ? '' : 'next disabled' }}" role="link"
                    type="button" wire:click="nextPage" {{ $paginator->hasMorePages() ? '' : 'disabled' }}>
                    ›
                </button>

                {{-- Last Page --}}
                <button class="dt-paging-button {{ $paginator->hasMorePages() ? '' : 'last disabled' }}" role="link"
                    type="button" wire:click="gotoPage({{ $paginator->lastPage() }})"
                    {{ $paginator->hasMorePages() ? '' : 'disabled' }}>
                    »
                </button>

            </div>
        </div>
    @endif
</div>
