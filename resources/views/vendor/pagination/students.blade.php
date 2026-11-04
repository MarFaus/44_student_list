{{-- Постраничная навигация без Tailwind: проект отдаёт собственный CSS. --}}
@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Постраничная навигация">
        @if ($paginator->onFirstPage())
            <span class="pagination__link is-disabled" aria-disabled="true">← Назад</span>
        @else
            <a class="pagination__link" href="{{ $paginator->previousPageUrl() }}" rel="prev">← Назад</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pagination__ellipsis" aria-hidden="true">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page === $paginator->currentPage())
                        <span class="pagination__link is-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="pagination__link" href="{{ $url }}"
                           aria-label="Страница {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="pagination__link" href="{{ $paginator->nextPageUrl() }}" rel="next">Вперёд →</a>
        @else
            <span class="pagination__link is-disabled" aria-disabled="true">Вперёд →</span>
        @endif
    </nav>
@endif
