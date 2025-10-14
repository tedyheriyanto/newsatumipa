@if ($paginator->hasPages())

<div id="paginationIcons" class="col-xl-12 col-sm-12 layout-spacing">
    <div class="widget-content text-center">

        <div class="paginating-container">
            <ul class="pagination">
                @if ($paginator->onFirstPage())
                <li class="prev">
                    <a class="" href="#" tabindex="-1">
                        <svg xmlns="http://www.w3.org/2000/svg" 
                        width="24"
                        height="24"
                        viewBox="0 0 24 24" 
                        fill="none" 
                        stroke="currentColor" 
                        stroke-width="2" 
                        stroke-linecap="round" 
                        stroke-linejoin="round" 
                        class="feather feather-chevron-left">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </a>
                </li>
                @else
                <li class="prev">
                    <a class="" href="{{ $paginator->previousPageUrl() }}">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                    width="24" 
                    height="24" 
                    viewBox="0 0 24 24" 
                    fill="none" 
                    stroke="currentColor" stroke-
                    width="2" stroke-
                    linecap="round" stroke-
                    linejoin="round" 
                    class="feather feather-chevron-left">
                            <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                    </a>
                </li>
                @endif
                @foreach ($elements as $element)
                @if (is_string($element))
                <li class="page-item disabled">{{ $element }}</li>
                @endif

                @if (is_array($element))
                @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                <li class="active">
                    <a class="">{{ $page }}</a>
                </li>
                @else
                <li class="">
                    <a class="" href="{{ $url }}">{{ $page }}</a>
                </li>
                @endif
                &nbsp;
                &nbsp;
                &nbsp;
                @endforeach
                @endif

                @endforeach
                @if ($paginator->hasMorePages())
                <li class="next">
                    <a class="" 
                    href="{{ $paginator->nextPageUrl() }}" 
                    rel="next"><svg 
                    xmlns="http://www.w3.org/2000/svg" 
                    width="24" 
                    height="24" 
                    viewBox="0 0 24 24" 
                    fill="none" 
                    stroke="currentColor" stroke-
                    width="2" stroke-
                    linecap="round" stroke-
                    linejoin="round" 
                    class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg></a>
                </li>
                @else
                <li class="next disabled">
                    <a class="" href="#"><svg 
                    xmlns="http://www.w3.org/2000/svg" 
                    width="24" 
                    height="24" 
                    viewBox="0 0 24 24" 
                    fill="none" 
                    stroke="currentColor" stroke-
                    width="2" stroke-
                    linecap="round" stroke-
                    linejoin="round" 
                    class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg></a>
                </li>
                @endif
            </ul>

        </div>
    </div>
</div>
@endif