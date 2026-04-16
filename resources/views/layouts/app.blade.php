<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolApp</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #f8fafc;
        }

        .sidebar {
            background: linear-gradient(180deg, #c4b5fd, #a7f3d0);
        }

        .card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px) scale(1.02);
        }

        .input-modern {
            background: #f1f5f9;
            border-radius: 12px;
            padding: 12px;
            transition: all 0.2s ease;
        }

        .input-modern:focus {
            outline: none;
            background: #e0f2fe;
            transform: scale(1.02);
        }

        .btn-main {
            background: #a78bfa;
            transition: all 0.2s ease;
        }

        .btn-main:hover {
            background: #8b5cf6;
            transform: scale(1.05);
        }

        .btn-main:active {
            transform: scale(0.95);
        }

        .icon-btn {
            transition: all 0.2s ease;
        }

        .icon-btn:hover {
            transform: scale(1.2);
        }
    </style>
</head>
<body>

<div class="flex min-h-screen">

    
    <div class="w-64 sidebar text-white p-6 flex flex-col justify-between">

        <div>
    <h1 class="text-2xl font-bold mb-10 flex items-center">
        <i class="fas fa-graduation-cap mr-2"></i> SchoolApp
    </h1>

    <a href="{{ route('students.index') }}"
       class="block mb-3 p-3 rounded-lg bg-white/20 hover:bg-white/30 transition flex items-center">
        <i class="fas fa-users mr-2"></i> Estudiantes
    </a>

   
    <a href="{{ route('carreras.index') }}"
       class="block mb-3 p-3 rounded-lg bg-white/20 hover:bg-white/30 transition flex items-center">
       <i class="fas fa-book mr-2"></i> Carreras
    </a>
</div>

        <p class="text-sm opacity-70">Panel académico</p>
    </div>

    <!-- CONTENIDO -->
    <div class="flex-1 p-10">
        @yield('content')
    </div>

</div>

</body>
</html>