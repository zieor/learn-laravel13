<!doctype html>
<html lang=ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        .blue{
            color: blueviolet;
        }
    </style>
    <title>Hi</title>
</head>
<body>

<p>Привет, {{$surname}} {{$name}}</p>

<ul class="{{$class1}}"> Список двоечников:
    @foreach($users as $user)
        @if ($user == "Чатджипитун")
            @continue
        @endif
        <li>{{ $user }} {{ $user == "Чатджипитун" ? " - Идиот (Ваня)" : "" }}</li>
    @endforeach

</ul>

<ul class="{{$class1}}"> Список двоечников:
    @foreach($users as $key => $user)
        {{$loop->index}}
        {{$loop->count}}

        <li>{{$key}} - {{ $user }} {{ $user == "Чатджипитун" ? " - Идиот (Ваня)" : "" }}</li>
        @if ($loop->first)
            - Лошара я
        @endif
        @if ($loop->last)
            - Ну вот ну реальный
        @endif
    @endforeach

</ul>

<p> Текущее время (timestamp): {{ time() }}</p>
<p> Текущая дата: {{ date('d.m.y') }}</p>
<p> Текущая дата и время: {{ date('d.m.Y H:i:s') }}</p>
<p> 2<sup>3</sup> =  {{ 2**3 }}</p>
<p> Кол-во элементов в массиве:  {{ count($users) }}</p>

{{ $html }}

{!! $html !!}

{{-- Комментарий --}}

@if ($id == 9)
    Код если истинно
@else
    Код если ложно
@endif


@for ($i=1; $i<=10; $i++)
    {{ $i }}
@endfor
</body>
</html>
