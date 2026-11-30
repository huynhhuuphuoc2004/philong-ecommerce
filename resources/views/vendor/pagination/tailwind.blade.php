@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Phân trang" class="flex items-center justify-center my-8">
        <div class="inline-flex items-center gap-2 sm:gap-3 px-6 py-3 bg-white rounded-3xl shadow-md">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-1 sm:gap-1.5 px-2 py-1 text-sm font-semibold text-gray-300 cursor-not-allowed select-none" aria-disabled="true">
                    <svg class="w-4 h-4 stroke-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
                    <span>Trước</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-1 sm:gap-1.5 px-2 py-1 text-sm font-bold text-emerald-600 hover:text-emerald-700 transition-colors select-none">
                    <svg class="w-4 h-4 stroke-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
                    <span>Trước</span>
                </a>
            @endif

            {{-- Pagination Elements --}}
            <div class="flex items-center gap-1 sm:gap-2">
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span aria-disabled="true" class="inline-flex items-center justify-center px-2 py-1 text-sm font-bold text-emerald-400 select-none">
                            {{ $element }}
                        </span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex items-center justify-center min-w-[2.5rem] h-10 px-3 py-2 text-sm font-bold text-white bg-emerald-600 rounded-xl shadow-md shadow-emerald-600/30 select-none">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="inline-flex items-center justify-center min-w-[2.5rem] h-10 px-3 py-2 text-sm font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100/80 hover:text-emerald-800 rounded-xl transition-all select-none" aria-label="Đến trang {{ $page }}">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-1 sm:gap-1.5 px-2 py-1 text-sm font-bold text-emerald-600 hover:text-emerald-700 transition-colors select-none">
                    <span>Tiếp</span>
                    <svg class="w-4 h-4 stroke-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                </a>
            @else
                <span class="inline-flex items-center gap-1 sm:gap-1.5 px-2 py-1 text-sm font-semibold text-gray-300 cursor-not-allowed select-none" aria-disabled="true">
                    <span>Tiếp</span>
                    <svg class="w-4 h-4 stroke-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
