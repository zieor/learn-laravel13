
<form action="/post/form" method="POST">
    @csrf
    <div>
        @error('title')
        <span>{{ $message }}</span>
        @enderror
        <input name="title" min="5" max="100" value="{{old('title')}}"> Титульник
    </div>
    <div>
        @error('name')
        <span>{{ $message }}</span>
        @enderror
        <input name="name" min="2" max="100" value="{{old('name')}}"> Имя
    </div>
    <div>
        @error('login')
        <span>{{ $message }}</span>
        @enderror
        <input name="login" min="2" max="100" value="{{old('name')}}"> Логин
    </div>
    <div>
        @error('password')
        <span>{{ $message }}</span>
        @enderror
        <input name="password" min="8" value="{{old('password')}}"> Пароль
    </div>
    <div>
        @error('email')
        <span>{{ $message }}</span>
        @enderror
        <input name="email" value="{{old('email')}}"> Почта
    </div>
    <div>
        @error('age')
        <span>{{ $message }}</span>
        @enderror
        <input name="age" type="number" step="1" min="18" max="100"  value="{{old('age')}}"> Возраст
    </div>
    <div>
        @error('price')
        <span>{{ $message }}</span>
        @enderror
        <input name="price" type="number" min="1" max="9999" step="1" value="{{old('price')}}"> Цена
    </div>
    <div>
        @error('code')
        <span>{{ $message }}</span>
        @enderror
        <input name="code" value="{{old('code')}}"> Код
    </div>
    <div>
        @error('pin')
        <span>{{ $message }}</span>
        @enderror
        <input name="pin" type="number" value="{{old('pin')}}"> Пин
    </div>
    <input type="submit">
</form>
