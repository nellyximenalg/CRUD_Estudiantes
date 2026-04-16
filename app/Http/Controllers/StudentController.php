<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Carrera;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $carreras = Carrera::all();

        $query = Student::with('carrera');

        // FILTRO
        if ($request->carrera_id) {
            $query->where('carrera_id', $request->carrera_id);
        }

        $students = $query->get();

        return view('students.index', compact('students', 'carreras'));
    }

    public function create()
    {
        $carreras = Carrera::all();
        return view('students.create', compact('carreras'));
    }

   public function store(Request $request)
{
    $request->validate([
        'nombre'     => 'required|string|max:255',
        'correo'     => 'required|email|unique:students,correo',
        'carrera_id' => 'required|exists:carreras,id',
        'semestre'   => 'required|integer|min:1|max:12',
    ], [
        'nombre.required' => 'El nombre es obligatorio.',
        'correo.required' => 'El correo es obligatorio.',
        'correo.email'    => 'El correo no es válido.',
        'correo.unique'   => 'Este correo ya está registrado.',
        'carrera_id.required' => 'Debes seleccionar una carrera.',
        'semestre.required'   => 'Debes seleccionar un semestre.',
    ]);

    Student::create($request->all());

    return redirect()->route('students.index')
        ->with('success', '¡Estudiante registrado correctamente!');
}

    public function edit(Student $student)
    {
        $carreras = Carrera::all();
        return view('students.edit', compact('student', 'carreras'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nombre'     => 'required|string|max:255',
            'correo'     => 'required|email|unique:students,correo,' . $student->id,
            'carrera_id' => 'required|exists:carreras,id',
            'semestre'   => 'required|string|max:50',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
                         ->with('success', '¡Estudiante actualizado correctamente!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', '¡Estudiante eliminado correctamente!');
    }
}