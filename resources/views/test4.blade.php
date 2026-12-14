<!doctype html>
<html lang=ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <script src="{{ asset('assets/js/banan.js') }}"></script>
</head>
<body>

<form method="POST" action = "{{route ('test4', ['name' => $name])}}">
    <input type="text" name="login" value="2142">
    <button type="submit">Отправить</button>
</form>

<p>Тело: {{ print_r($request->all()) }}</p>
<p>Парметр: {{ $name }}</p>

@if ( $request->ismethod('GET'))
    <p>Этот метод GET</p>
@endif

@if ( $request->ismethod('PPOST'))
    <p>Этот метод POST</p>
@endif

<img src="{{asset('assets/images/fernando.jpg')}}" width="200px" height="200px">
<img src="{{asset('assets/images/volodya.jpg')}}" width="200px" height="200px">

</body>
</html>
