<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

@foreach($posts as $post)
    <div>
        <h2> {{ $post->title }} </h2>
        <div> {{ $post->text }} </div>
        <div>Кол-во лаек {{ $post->likes }} </div>
    </div>
@endforeach

<hr>

@foreach($persons as $person)
    <div>
        <div>Имя: {{ $person->name }}</div>
        <div>Возраст: {{ $person->age }}</div>
        <div>Стоймость в час: {{ $person->salary }}</div>
        <br>
    </div>

@endforeach

<h2>Логи SQL-запрос</h2>
@foreach($logs as $log)
    <div>
        <div>Запрос: {{ $log['query'] }}</div>
        <div>Время выполнения запроса: {{ $log['time'] }} </div>
        <div>Тип выполняемого запроса: {{ $log['readWriteType'] }}</div>
        <br>
    </div>
@endforeach

<div>
    {{ $sql2->name }}
    {{ $sql2->age }}
    {{ $sql2->salary }}
    <br>
    {{ $sql3 }}
    <br>
    {{ $sql4 }}



</div>


</body>
</html>
