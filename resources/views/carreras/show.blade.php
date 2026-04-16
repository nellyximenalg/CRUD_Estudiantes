@extends('layouts.app')

@section('content')

<div class="mb-8">
    <h2 class="text-3xl font-bold flex items-center gap-3">

        <span class="px-4 py-2 rounded-full {{ $carrera->color }}">
            {{ $carrera->nombre }}
        </span>

        <span class="text-gray-500 text-lg">
            {{ $carrera->students->count() }} estudiantes
        </span>
    </h2>
</div>


<div class="grid md:grid-cols-3 gap-6 mb-8">

    <div class="card p-6 text-center">
        <p class="text-gray-500">Total estudiantes</p>
        <h3 class="text-3xl font-bold">
            {{ $carrera->students->count() }}
        </h3>
    </div>

   

    <div class="card p-6 text-center">
        <p class="text-gray-500">Último registro</p>
        <h3 class="text-xl font-bold">
            {{ optional($carrera->students->last())->nombre ?? 'N/A' }}
        </h3>
    </div>

</div>

<!-- 👨‍🎓 LISTA -->
<div class="card p-6">

    <h3 class="text-xl font-bold mb-4">Estudiantes</h3>

    @if($carrera->students->isEmpty())
        <p class="text-gray-400">No hay estudiantes en esta carrera.</p>
    @else

        <div class="grid md:grid-cols-2 gap-4">

            @foreach($carrera->students as $student)

                <div class="border rounded-xl p-4 hover:shadow-md transition">

                    <div class="flex justify-between items-center">

                        <div>
                            <p class="font-bold text-lg">
                                {{ $student->nombre }}
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ $student->correo }}
                            </p>
                        </div>

                        <span class="px-3 py-1 rounded-full text-sm bg-green-100 text-green-700">
                            {{ $student->semestre }}°
                        </span>

                    </div>

                </div>

            @endforeach

        </div>

    @endif

</div>

<!-- 🔙 BOTÓN -->
<div class="mt-6">
    <a href="{{ route('carreras.index') }}"
       class="text-purple-600 hover:underline">
        ← Volver a carreras
    </a>
</div>

@endsection