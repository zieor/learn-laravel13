<?php

namespace App\Http\Controllers;

use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    //
    public function index()
    {
        // Подгрузка связи сразу для всех студентов
        $students = Student::with('group')->get();
        //return response()->json( StudentResource::collection($students) , 200);
        return StudentResource::collection($students);
    }

    public function show(Student $student)
    {
        //return response()->json(new StudentResource($student), 200);
        //return response()->json( StudentResource::make($student), 200);

        // Для уже найденных через Route Model Binding модели используем load()
        $student->load('group');

        // Оборачивать в response()->json() не обязательно - ресурс сам вернет JSON со статусом 200
        return new StudentResource($student);

    }
}
