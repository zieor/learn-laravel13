@extends('layouts.layout')

@section('title', 'Добавить запись')

@section('content')
<section>
    <h2>Форма добавления записи</h2>

    <form action="{{ route('prods.store') }}" method="post" enctype="application/x-www-form-urlencoded">
        @csrf
        <div>

            @error('name')
            <p class="red">{{ $message }}</p>
            @enderror

            <label for="prod_name">Наименование: </label>
            <input id="prod_name" type="text" name="name" value="{{old('name')}}">
        </div>

        <div>
            @error('description')
            <p class="red">{{ $message }}</p>
            @enderror
            <label for="prod_description">Описание: </label>
            <textarea id="prod_description" name="description">{{old('description')}}</textarea>
        </div>

        <div>
            @error('quantity')
            <p class="red">{{ $message }}</p>
            @enderror
            <label for="prod_quantity">Кол-во: </label>
            <input id="prod_description" type="number" step="1" min="0" name="quantity" value="{{old('quantity')}}">
        </div>

        <div>
            @error('price')
            <p class="red">{{ $message }}</p>
            @enderror
            <label for="prod_price">Цена: </label>
            <input id="prod_price" type="number" step="0.01" min="0" name="price" value="{{old('price')}}">
        </div>

        <div>
            @error('email')
            <p class="red">{{ $message }}</p>
            @enderror
            <label for="prod_email">Эл. Почта: </label>
            <input id="prod_email" type="text" name="email" value="{{old('email', 'name@name.ed')}}">
        </div>

        <div>
            <label for="prod_cat_id">Категория: </label>
            <select name="cat_id">
                @foreach($cats as $cat)
                    <option value="{{$cat->id}}" {{old('cat_id') == $cat->id? "selected":""}}>{{$cat->name}}</option>
                @endforeach
            </select>
        </div>

        <div>
            <button type="submit">Добавить</button>
        </div>

    </form>

</section>
@endsection
