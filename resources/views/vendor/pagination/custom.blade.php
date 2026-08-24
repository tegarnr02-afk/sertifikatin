@if ($paginator->hasPages())
  <nav class="pager" role="navigation" aria-label="Pagination">

    <div class="pager-info">
      Menampilkan <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
      dari <strong>{{ $paginator->total() }}</strong> data
    </div>

    <div class="pager-controls">
      {{-- Previous --}}
      @if ($paginator->onFirstPage())
        <span class="pager-btn pager-btn-disabled" aria-disabled="true"><i class="fas fa-chevron-left"></i></span>
      @else
        <a href="{{ $paginator->previousPageUrl() }}" class="pager-btn" rel="prev"><i class="fas fa-chevron-left"></i></a>
      @endif

      {{-- Page numbers --}}
      @foreach ($elements as $element)
        @if (is_string($element))
          <span class="pager-btn pager-ellipsis">{{ $element }}</span>
        @endif

        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <span class="pager-btn pager-btn-active">{{ $page }}</span>
            @else
              <a href="{{ $url }}" class="pager-btn">{{ $page }}</a>
            @endif
          @endforeach
        @endif
      @endforeach

      {{-- Next --}}
      @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="pager-btn" rel="next"><i class="fas fa-chevron-right"></i></a>
      @else
        <span class="pager-btn pager-btn-disabled" aria-disabled="true"><i class="fas fa-chevron-right"></i></span>
      @endif
    </div>

  </nav>
@endif