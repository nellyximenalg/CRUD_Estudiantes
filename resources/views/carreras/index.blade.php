@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold">Carreras</h2>

    <a href="{{ route('carreras.create') }}"
       class="btn-main text-white px-5 py-3 rounded-full">
        + Nueva
    </a>
</div>

@if(session('success'))
<div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
    {{ session('success') }}
</div>
@endif

<div class="card p-6 overflow-x-auto">

    <table class="w-full text-sm md:text-base">

        <!-- HEADER -->
        <thead>
            <tr class="text-gray-500 border-b">
                <th class="py-3 text-left flex items-center gap-2">
                    <i></i> Carrera
                </th>
                <th class="text-left">Estudiantes</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>

        <tbody>

        @foreach($carreras as $carrera)
            <tr class="border-b align-top hover:bg-gray-50 transition">

                
                <td class="py-4">
                    <a href="{{ route('carreras.show', $carrera) }}"
                       class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 hover:opacity-80 transition font-semibold">
                        {{ $carrera->nombre }}
                    </a>
                </td>

                
                <td class="py-4">

                    @if($carrera->students->isEmpty())
                        <span class="text-gray-400 italic">Sin estudiantes</span>
                    @else

                        <div class="space-y-2 max-h-40 overflow-y-auto pr-2">

                            @foreach($carrera->students as $student)
                                <div class="flex justify-between items-center bg-gray-50 px-3 py-2 rounded-lg">

                                    <div>
                                        <p class="font-semibold text-gray-700 text-sm">
                                            <i class="fas fa-user text-blue-400 mr-1"></i>
                                            {{ $student->nombre }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            {{ $student->correo }}
                                        </p>
                                    </div>

                                    <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">
                                        {{ $student->semestre }}°
                                    </span>

                                </div>
                            @endforeach

                        </div>

                    @endif

                </td>

               
                <td class="text-center py-4">
                    <div class="flex justify-center gap-4">

                        <a href="{{ route('carreras.edit', $carrera) }}"
   class="text-purple-700 icon-btn"
   title="Editar">
    <i class="fas fa-pen"></i>
</a>

<form action="{{ route('carreras.destroy', $carrera) }}" method="POST">
    @csrf
    @method('DELETE')

    <button class="text-green-700 icon-btn"
        title="Eliminar"
        onclick="return confirm('¿Eliminar carrera?')">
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