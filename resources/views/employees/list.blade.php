<table>
    @foreach ($employees as $employee)
        <tr>
            <td>{{ $employee->name }}</td>
            <td>{{ $employee->surname }}</td>
            <td>{{ $employee->age }}</td>
            <td>{{ $employee->salary }}</td>
            <td><a href="/employees/{{ $employee->id }}/delete">delete</a></td>
        </tr>

    @endforeach

</table>
