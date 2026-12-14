<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$title}}</title>
</head>
<body>

{{ $type }}

<x-header type="error" message="Error 1487 = u GGG" :one="$one"/>
<x-header.menu/>
<x-header.main-menu/>

<main class="main-{{$error}}">
    Основаная информация
    {{ $slot }}
</main>





</body>
</html>
