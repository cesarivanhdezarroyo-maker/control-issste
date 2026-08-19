<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Portal de Usuario - TI ISSSTE</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-[#621132] text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold">Soporte Técnico TI - ISSSTE</h1>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs bg-red-700 hover:bg-red-800 px-3 py-1 rounded text-white font-semibold">Cerrar Sesión</button>
            </form>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-12">
        <div class="bg-white p-8 rounded-lg shadow-xl border-t-4 border-[#B38E5D] text-center">
            <h2 class="text-2xl font-bold text-[#621132] mb-2">¡Bienvenido, {{ Auth::user()->nombre_completo }}!</h2>
            <p class="text-gray-600 mb-6">Portal oficial de soporte técnico institucional.</p>
            
            @if (session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-6 text-sm border-l-4 border-green-500 max-w-md mx-auto">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-gray-50 p-4 rounded-md border inline-block text-left text-sm text-gray-700 mb-8">
                <p><strong>ID de Sistema:</strong> {{ Auth::user()->codigo_sistema }}</p>
                <p><strong>Número de Empleado:</strong> {{ Auth::user()->numero_empleado }}</p>
                <p><strong>Correo:</strong> {{ Auth::user()->correo_electronico }}</p>
                <p><strong>Estatus:</strong> <span class="text-green-600 font-semibold">{{ Auth::user()->estado_cuenta }}</span></p>
            </div>

            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#" class="bg-[#621132] hover:bg-[#4a0d26] text-white font-bold py-3 px-6 rounded-md shadow transition duration-300 text-center">
                    Ir a Reportes y Equipos
                </a>
                
                <a href="{{ route('usuario.enviar.correo') }}" 
                   class="bg-[#B38E5D] hover:bg-[#9a784d] text-white font-bold py-3 px-6 rounded-md shadow transition duration-300 text-center">
                    Enviar ID y Credenciales al Correo
                </a>
            </div>
        </div>
    </main>
</body>
</html>