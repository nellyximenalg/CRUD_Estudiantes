@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold">Estudiantes</h2>

    <a href="{{ route('students.create') }}"
       class="btn-main text-white px-5 py-3 rounded-full shadow-lg">
        + Nuevo
    </a>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
@endif


<form method="GET" class="mb-6 flex gap-3 items-center">
    <select name="carrera_id" class="input-modern">
        <option value="">Todas las carreras</option>

        @foreach($carreras as $carrera)
            <option value="{{ $carrera->id }}"
                {{ request('carrera_id') == $carrera->id ? 'selected' : '' }}>
                {{ $carrera->nombre }}
            </option>
        @endforeach
    </select>

    <button class="btn-main text-white px-4 py-2 rounded">
        Filtrar
    </button>
</form>


<div class="card p-4 md:p-6 overflow-x-auto">

    <table class="w-full text-sm md:text-base">

        <thead>
            <tr class="text-gray-600 border-b">
                <th class="py-3">Nombre</th>
                <th>Correo</th>
                <th>Carrera</th>
                <th>Semestre</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>

        <tbody>

        @foreach ($students as $student)
            <tr class="border-b hover:bg-gray-50 transition">

                <td class="py-3 font-semibold">
                    {{ $student->nombre }}
                </td>

                <td class="text-gray-500">
                    {{ $student->correo }}
                </td>

                <td>
                    <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">
                        {{ $student->carrera->nombre ?? 'Sin carrera' }}
                    </span>
                </td>

                <td>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                        {{ $student->semestre }}
                    </span>
                </td>

                <td class="text-center">
                    <div class="flex justify-center gap-4">

                        <a href="{{ route('students.edit', $student) }}"
                           class="text-purple-700 icon-btn">
                            <i class="fas fa-pen"></i>
                        </a>

                        <form action="{{ route('students.destroy', $student) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar?')">
                            @csrf
                            @method('DELETE')

                            <button class="text-green-700 icon-btn">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>

                    </div>
                </td>

            </tr>
        @endforeach

        </tbody>

    </table>

</div>

@endsection