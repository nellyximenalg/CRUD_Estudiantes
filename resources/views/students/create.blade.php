@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">

    
    <div class="mb-8 flex items-center gap-3">
        <i class="fas fa-user-plus text-blue-600 text-2xl"></i>
        <h2 class="text-3xl font-bold">Nuevo Estudiante</h2>
    </div>

   
    <div class="card p-8">

        <form action="{{ route('students.store') }}" method="POST" class="space-y-6">
            @csrf

            
            <div>
                <label class="text-sm text-gray-600">Nombre</label>
                <div class="relative mt-1">
                    <i class="fas fa-user absolute left-3 top-3 text-gray-400"></i>
                    <input type="text" name="nombre"
                        value="{{ old('nombre') }}"
                        placeholder="Nombre completo"
                        class="input-modern w-full pl-10 @error('nombre') border border-red-500 @enderror">
                </div>

                @error('nombre')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            
            <div>
                <label class="text-sm text-gray-600">Correo</label>
                <div class="relative mt-1">
                    <i class="fas fa-envelope absolute left-3 top-3 text-gray-400"></i>
                    <input type="email" name="correo"
                        value="{{ old('correo') }}"
                        placeholder="correo@gmail.com"
                        class="input-modern w-full pl-10 @error('correo') border border-red-500 @enderror">
                </div>

                @error('correo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            
            <div>
                <label class="text-sm text-gray-600">Carrera</label>
                <div class="relative mt-1">
                    <i class="fas fa-book absolute left-3 top-3 text-gray-400"></i>
                    <select name="carrera_id"
                        class="input-modern w-full pl-10 @error('carrera_id') border border-red-500 @enderror">

                        <option value="">Selecciona una carrera</option>

                        @foreach($carreras as $carrera)
                            <option value="{{ $carrera->id }}"
                                {{ old('carrera_id') == $carrera->id ? 'selected' : '' }}>
                                {{ $carrera->nombre }}
                            </option>
                        @endforeach

                    </select>
                </div>

                @error('carrera_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            
            <div>
                <label class="text-sm text-gray-600">Semestre</label>
                <div class="relative mt-1">
                    <i class="fas fa-layer-group absolute left-3 top-3 text-gray-400"></i>
                    <select name="semestre"
                        class="input-modern w-full pl-10 @error('semestre') border border-red-500 @enderror">

                        <option value="">Selecciona el semestre</option>

                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}"
                                {{ old('semestre') == $i ? 'selected' : '' }}>
                                {{ $i }}° Semestre
                            </option>
                        @endfor

                    </select>
                </div>

                @error('semestre')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

           
            <div class="flex gap-4 pt-4">

                <button class="btn-main text-white flex-1 py-3 rounded-xl flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> Guardar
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