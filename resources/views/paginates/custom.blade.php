@if ($paginator->hasPages())

    <div>
        @if ($paginator->onFirstPage())
            <span>Предыдущая</span>
        @else
        <a href="{{ $paginator->previousPageUrl() }}">Предыдущая</a>
        @endif


        @foreach($elements as $element)

            @if (is_string($element))
                <span>{{ $element }}</span>
                @endif


            @if (is_array($element))
                @foreach($element as $page => $url)
                    @if($page==$paginator->currentPage())
                        <span style="color:red">{{$page}}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif

                @endforeach
            @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}">Следующая</a>
            @else
                <span>Следующая</span>
            @endif
    </div>

@endif
