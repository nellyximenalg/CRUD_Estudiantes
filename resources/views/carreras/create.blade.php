@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">

    
    <div class="mb-8 flex items-center gap-3">
        <i class="fas fa-book-medical text-blue-600 text-2xl"></i>
        <h2 class="text-3xl font-bold">Nueva Carrera</h2>
    </div>

    
    <div class="card p-8">

        <form action="{{ route('carreras.store') }}" method="POST" class="space-y-6">
            @csrf

           
            <div>
                <label class="text-sm text-gray-600">Nombre de la carrera</label>

                <div class="relative mt-1">
                    <i class="fas fa-graduation-cap absolute left-3 top-3 text-gray-400"></i>

                    <input type="text" name="nombre"
                        value="{{ old('nombre') }}"
                        placeholder="Ej: Ingeniería en Sistemas"
                        class="input-modern w-full pl-10 @error('nombre') border border-red-500 @enderror">
                </div>

                @error('nombre')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            
            <div class="flex gap-4 pt-4">

                <button class="btn-main text-white flex-1 py-3 rounded-xl flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> Guardar
                </button>

                <a href="{{ route('carreras.index') }}"
                   class="flex-1 py-3 rounded-xl text-center border hover:bg-gray-100 transition">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</div>

@endsection