{{-- =========================================================
     Plantilla propia del paginador.
     Laravel trae vistas de paginación hechas para Bootstrap o Tailwind;
     este proyecto usa CSS puro, así que se reutiliza la clase .paginacion
     que ya existía en public/css/style.css.
     Se invoca con: {{ $products->links('vendor.pagination.techzone') }}
     ========================================================= --}}

@if ($paginator->hasPages())
    <nav class="paginacion" role="navigation" aria-label="Paginación del catálogo">

        {{-- Anterior --}}
        @if ($paginator->onFirstPage())
            <span class="deshabilitado" aria-disabled="true">&laquo;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Página anterior">&laquo;</a>
        @endif

        {{-- Números de página --}}
        @foreach ($elements as $element)
            {{-- Los puntos suspensivos que Laravel inserta cuando hay muchas páginas --}}
            @if (is_string($element))
                <span class="deshabilitado">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="actual" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Siguiente --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Página siguiente">&raquo;</a>
        @else
            <span class="deshabilitado" aria-disabled="true">&raquo;</span>
        @endif

    </nav>
@endif
