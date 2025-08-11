<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión Aeropuerto Puerto Ayacucho</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Estilos personalizados */
        .nav-gradient {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        }
        .card-hover {
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .flight-status-pending {
            background-color: #fbbf24;
        }
        .flight-status-departed {
            background-color: #3b82f6;
        }
        .flight-status-arrived {
            background-color: #10b981;
        }
        .flight-status-cancelled {
            background-color: #ef4444;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="nav-gradient text-white shadow-lg">
        <div class="container mx-auto px-4 py-6">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <img src="https://placehold.co/50x50" alt="Logo del Aeropuerto de Puerto Ayacucho" class="h-12 w-12 rounded-full">
                    <h1 class="text-2xl font-bold">Aeropuerto Internacional<br>Puerto Ayacucho</h1>
                </div>
                <nav>
                    <ul class="flex space-x-6">
                        <li><a href="#" class="hover:text-blue-200 font-medium">Inicio</a></li>
                        <li><a href="#vuelos" class="hover:text-blue-200 font-medium">Vuelos</a></li>
                        <li><a href="#estadisticas" class="hover:text-blue-200 font-medium">Estadísticas</a></li>
                        <li><a href="#reportes" class="hover:text-blue-200 font-medium">Reportes</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8">
        <!-- Sección de Resumen -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold mb-6 text-gray-800">Panel de Control</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Vuelos Programados</h3>
                    <p class="text-2xl font-bold text-blue-600">35</p>
                    <p class="text-sm text-gray-500 mt-2">Hoy</p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Vuelos en Progreso</h3>
                    <p class="text-2xl font-bold text-yellow-600">12</p>
                    <p class="text-sm text-gray-500 mt-2">En aire</p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Vuelos Nacionales</h3>
                    <p class="text-2xl font-bold text-green-600">28</p>
                    <p class="text-sm text-gray-500 mt-2">Este mes</p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Vuelos Internacionales</h3>
                    <p class="text-2xl font-bold text-purple-600">7</p>
                    <p class="text-sm text-gray-500 mt-2">Este mes</p>
                </div>
            </div>
        </section>

        <!-- Formulario de gestión de vuelos -->
        <section id="vuelos" class="mb-12">
            <h2 class="text-3xl font-bold mb-6 text-gr
