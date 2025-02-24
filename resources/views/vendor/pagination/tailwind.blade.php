@if ($paginator->hasPages())
    <nav role="navigation" class="flex items-center space-x-1">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="px-3 py-2 rounded-full bg-yellow-300 text-gray-500">&laquo;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
                class="px-3 py-2 rounded-full bg-yellow-500 hover:bg-yellow-600 text-black font-bold">&laquo;</a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-3 py-2 rounded-full bg-yellow-300 text-gray-500">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="px-3 py-2 rounded-full bg-black text-white font-bold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                            class="px-3 py-2 rounded-full bg-yellow-500 hover:bg-yellow-600 text-black font-bold">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
                class="px-3 py-2 rounded-full bg-yellow-500 hover:bg-yellow-600 text-black font-bold">&raquo;</a>
        @else
            <span class="px-3 py-2 rounded-full bg-yellow-300 text-gray-500">&raquo;</span>
        @endif
    </nav>
@endif
