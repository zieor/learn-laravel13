<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();

        return view('employees.list', [
            'employees' => $employees,
        ]);
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $employee = new Employee;
        $employee->name = $request->input('name');
        $employee->surname = $request->input('surname');
        $employee->age = $request->input('age');
        $employee->salary = $request->input('salary');
        $employee->save();

        return redirect('/employees');
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect('/employees');
    }
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);

        return view('employees.edit', [
            'employee' => $employee,
        ]);
    }
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->name = $request->input('name');
        $employee->surname = $request->input('surname');
        $employee->age = $request->input('age');
        $employee->salary = $request->input('salary');
        $employee->save();

        return redirect('/employees');
    }
}
