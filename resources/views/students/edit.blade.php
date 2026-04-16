@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">

    <div class="mb-8 flex items-center gap-3">
        <i class="fas fa-user-edit text-blue-600 text-2xl"></i>
        <h2 class="text-3xl font-bold">Editar Estudiante</h2>
    </div>

    <div class="card p-8">

        <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            
            <div>
                <label class="text-sm text-gray-600">Nombre</label>
                <div class="relative mt-1">
                    <i class="fas fa-user absolute left-3 top-3 text-gray-400"></i>
                    <input type="text" name="nombre"
                        value="{{ old('nombre', $student->nombre) }}"
                        class="input-modern w-full pl-10">
                </div>
            </div>

            
            <div>
                <label class="text-sm text-gray-600">Correo</label>
                <div class="relative mt-1">
                    <i class="fas fa-envelope absolute left-3 top-3 text-gray-400"></i>
                    <input type="email" name="correo"
                        value="{{ old('correo', $student->correo) }}"
                        class="input-modern w-full pl-10">
                </div>
            </div>

          
            <div>
                <label class="text-sm text-gray-600">Carrera</label>
                <div class="relative mt-1">
                    <i class="fas fa-book absolute left-3 top-3 text-gray-400"></i>
                    <select name="carrera_id" class="input-modern w-full pl-10">

                        @foreach($carreras as $carrera)
                            <option value="{{ $carrera->id }}"
                                {{ $student->carrera_id == $carrera->id ? 'selected' : '' }}>
                                {{ $carrera->nombre }}
                            </option>
                        @endforeach

                    </select>
                </div>
            </div>

            
            <div>
                <label class="text-sm text-gray-600">Semestre</label>
                <div class="relative mt-1">
                    <i class="fas fa-layer-group absolute left-3 top-3 text-gray-400"></i>
                    <select name="semestre" class="input-modern w-full pl-10">

                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}"
                                {{ $student->semestre == $i ? 'selected' : '' }}>
                                {{ $i }}° Semestre
                            </option>
                        @endfor

                    </select>
                </div>
            </div>

            
            <div class="flex gap-4 pt-4">

                <button class="btn-main text-white flex-1 py-3 rounded-xl flex items-center justify-center gap-2">
                    <i class="fas fa-rotate"></i> Actualizar
                </button>

                <a href="{{ route('students.index') }}"
                   class="flex-1 py-3 rounded-xl text-center border hover:bg-gray-100 transition">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</div>

@endsection