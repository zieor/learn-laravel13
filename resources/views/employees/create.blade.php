<form action="/employees" method="POST">
    @csrf
    <input name="name"> имя
    <input name="surname"> Фамилия
    <input name="age"> Возраст
    <input name="salary"> Зп
    <input type="submit">
</form>
