@if ($paginator->hasPages())

@php
    if ($paginator->currentPage()== 1){
        $show = 4;
    }elseif ($paginator->currentPage()== 2){
        $show = 3;
    }elseif ($paginator->currentPage()== 3){
        $show = 2;
    }elseif ($paginator->currentPage()== 4 && $paginator->lastPage() == 6){
        $show = 8;
    }

    else{
        $show =1;
    }


@endphp



    <ul class="pagination pagination ctm-pagination">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <li class="disabled pagination-prev pagination-arrow">
                <span class="">
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="16" viewBox="0 0 10 16" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.03033 0.46967C9.32322 0.762563 9.32322 1.23744 9.03033 1.53033L2.56066 8L9.03033 14.4697C9.32322 14.7626 9.32322 15.2374 9.03033 15.5303C8.73744 15.8232 8.26256 15.8232 7.96967 15.5303L0.96967 8.53033C0.676777 8.23744 0.676777 7.76256 0.96967 7.46967L7.96967 0.46967C8.26256 0.176777 8.73744 0.176777 9.03033 0.46967Z" fill="#FFAF36"/>
            </svg>
                </span>
            </li>
        @else
            <a class="pagination-prev pagination-arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                    <li class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="16" viewBox="0 0 10 16" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M9.03033 0.46967C9.32322 0.762563 9.32322 1.23744 9.03033 1.53033L2.56066 8L9.03033 14.4697C9.32322 14.7626 9.32322 15.2374 9.03033 15.5303C8.73744 15.8232 8.26256 15.8232 7.96967 15.5303L0.96967 8.53033C0.676777 8.23744 0.676777 7.76256 0.96967 7.46967L7.96967 0.46967C8.26256 0.176777 8.73744 0.176777 9.03033 0.46967Z" fill="#FFAF36"/>
                    </svg>
                    </li>
                </a>
        @endif

        @if($paginator->currentPage() > 3)
            <li class="hidden-xs"><a href="{{ $paginator->url(1) }}">1</a></li>
        @endif
        @if($paginator->currentPage() > 4)
            <li class="pagination_dottes">
                    <span></span>
                    <span></span>
                    <span></span>
                </li>
        @endif
       <div class="pagination-center-items">
           @foreach(range(1, $paginator->lastPage()) as $i)
               @if($i >= $paginator->currentPage() - 2 && $i <= $paginator->currentPage() + 2)
                   @if ($i == $paginator->currentPage())
                       <li class="active"><span>{{ $i }}</span></li>
                   @else
                       <li><a href="{{ $paginator->url($i) }}">{{ $i }}</a></li>
                   @endif
               @endif
           @endforeach
       </div>
        @if($paginator->currentPage() < $paginator->lastPage() - 3)
            <li class="pagination_dottes">
                <span></span>
                <span></span>
                <span></span>
            </li>
        @endif
        @if($paginator->currentPage() < $paginator->lastPage() - 2)
            <li class="hidden-xs"><a href="{{ $paginator->url($paginator->lastPage()) }}">{{ $paginator->lastPage() }}</a></li>
        @endif

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a class="pagination-arrow pagination-next" href="{{ $paginator->nextPageUrl() }}" rel="next">
                <li class="">
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="16" viewBox="0 0 10 16" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M0.96967 15.5303C0.676777 15.2374 0.676777 14.7626 0.96967 14.4697L7.43934 8L0.96967 1.53033C0.676777 1.23744 0.676777 0.762563 0.96967 0.46967C1.26256 0.176777 1.73744 0.176777 2.03033 0.46967L9.03033 7.46967C9.32322 7.76256 9.32322 8.23744 9.03033 8.53033L2.03033 15.5303C1.73744 15.8232 1.26256 15.8232 0.96967 15.5303Z" fill="#FFAF36"/>
                        </svg>
                </li>
            </a>
        @else
            <li class="disabled pagination-next pagination-arrow">
                <span class="">
                   <svg xmlns="http://www.w3.org/2000/svg" width="10" height="16" viewBox="0 0 10 16" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.96967 15.5303C0.676777 15.2374 0.676777 14.7626 0.96967 14.4697L7.43934 8L0.96967 1.53033C0.676777 1.23744 0.676777 0.762563 0.96967 0.46967C1.26256 0.176777 1.73744 0.176777 2.03033 0.46967L9.03033 7.46967C9.32322 7.76256 9.32322 8.23744 9.03033 8.53033L2.03033 15.5303C1.73744 15.8232 1.26256 15.8232 0.96967 15.5303Z" fill="#FFAF36"/>
                   </svg>
                </span>
            </li>
        @endif
    </ul>
@endif
