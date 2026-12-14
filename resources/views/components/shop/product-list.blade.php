<div>
    {{ $title }}
    <p>{{ $promo }}</p>
    <ul>
        @foreach($products as $product)
            <li>{{ $product->name }}</li>
        @endforeach
    </ul>
</div>
