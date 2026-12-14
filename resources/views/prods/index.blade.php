@extends('layouts.layout')

@section('title','Информация по всем объектам')

@section('content')
<section>
    <a href="{{ route('prods.create') }}">Добавить запись</a>
    <h2>Информация по всем объектам</h2>
    <div class="card">
        <div>Название </div>
        <div>Описание </div>
        <div>Кол-во </div>
        <div>Цена </div>
        <div>Эл. почта </div>
        <div>Имя категории </div>
    </div>
    @if (session('status'))
        <p class="alert">{{ session('status') }}</p>
    @endif
    @foreach($prods as $prod)
        <div class="card">
            <div>{{ $prod->name }}</div>
            <div>{{ $prod->description }}</div>
            <div>{{ $prod->quantity }}</div>
            <div>{{ $prod->price }}</div>
            <div>{{ $prod->email }}</div>
            <div>{{ $prod->cat->name }}</div>
        </div>
    @endforeach
</section>
@endsection
