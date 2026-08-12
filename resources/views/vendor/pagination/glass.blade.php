@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between">
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-gray-600">
                    {!! __('Menunjukkan') !!}
                    @if ($paginator->firstItem())
                        <span class="font-semibold text-gray-900">{{ $paginator->firstItem() }}</span>
                        {!! __('hingga') !!}
                        <span class="font-semibold text-gray-900">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    {!! __('daripada') !!}
                    <span class="font-semibold text-gray-900">{{ $paginator->total() }}</span>
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex items-center gap-2">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span class="glass-soft inline-flex items-center rounded-xl px-3 py-2 text-sm text-gray-400 cursor-not-allowed">
                            {!! __('Sebelum') !!}
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="glass-soft inline-flex items-center rounded-xl px-3 py-2 text-sm font-semibold text-gray-700 hover:text-indigo-700 transition focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            {!! __('Sebelum') !!}
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span class="inline-flex items-center rounded-xl px-3 py-2 text-sm text-gray-500">{{ $element }}</span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page" class="glass inline-flex items-center rounded-xl px-3 py-2 text-sm font-bold text-indigo-800 ring-2 ring-indigo-400">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="glass-soft inline-flex items-center rounded-xl px-3 py-2 text-sm font-semibold text-gray-700 hover:text-indigo-700 transition focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="glass-soft inline-flex items-center rounded-xl px-3 py-2 text-sm font-semibold text-gray-700 hover:text-indigo-700 transition focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            {!! __('Seterusnya') !!}
                        </a>
                    @else
                        <span class="glass-soft inline-flex items-center rounded-xl px-3 py-2 text-sm text-gray-400 cursor-not-allowed">
                            {!! __('Seterusnya') !!}
                        </span>
                    @endif
                </span>
            </div>
        </div>

        {{-- Mobile pagination --}}
        <div class="flex justify-between flex-1 sm:hidden gap-2">
            @if ($paginator->onFirstPage())
                <span class="glass-soft inline-flex items-center rounded-xl px-4 py-2 text-sm text-gray-400 cursor-not-allowed">
                    {!! __('Sebelum') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="glass-soft inline-flex items-center rounded-xl px-4 py-2 text-sm font-semibold text-gray-700 hover:text-indigo-700 transition">
                    {!! __('Sebelum') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="glass-soft inline-flex items-center rounded-xl px-4 py-2 text-sm font-semibold text-gray-700 hover:text-indigo-700 transition">
                    {!! __('Seterusnya') !!}
                </a>
            @else
                <span class="glass-soft inline-flex items-center rounded-xl px-4 py-2 text-sm text-gray-400 cursor-not-allowed">
                    {!! __('Seterusnya') !!}
                </span>
            @endif
        </div>
    </nav>
@endif
