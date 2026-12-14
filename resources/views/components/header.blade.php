<header>
    {{ $type }}
    {{ $message }}
    Шапка сайта
    {{ $one }}
    <x-alert/>
    @foreach($users as $user)
        <li>{{$user}}</li>
    @endforeach
</header>
