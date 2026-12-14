<form action="/employees/{{ $employee->id }}" method="POST">
    @csrf
    @method('PUT')
    <input name="name" value="{{ $employee->name }}">
    <input name="surname" value="{{ $employee->surname }}">
    <input name="age" value="{{ $employee->age }}">
    <input name="salary" value="{{ $employee->salary }}">
    <input type="submit">
</form>
