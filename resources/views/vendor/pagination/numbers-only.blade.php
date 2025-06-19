@if ($paginator->hasPages())
  <nav>
    <ul class="pagination d-flex justify-content-center">
      {{-- Page numbers only --}}
      @foreach ($elements as $element)
        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <li class="page-item active">
                <span class="pagination-custom active">{{ $page }}</span>
              </li>
            @else
              <li class="page-item">
                <a href="{{ $url }}" class="pagination-custom">{{ $page }}</a>
              </li>
            @endif
          @endforeach
        @endif
      @endforeach
    </ul>
  </nav>
@endif
