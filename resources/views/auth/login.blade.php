<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Soporte TI ISSSTE</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-md border-t-4 border-[#B38E5D]">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-[#621132]">Soporte Técnico TI</h2>
            <p class="text-gray-500 text-sm mt-1">Ingrese sus credenciales institucionales.</p>
        </div>

        @if (session('status'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm font-semibold text-center border-l-4 border-green-500">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm font-semibold text-center border-l-4 border-red-500">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-gray-700 font-semibold mb-1 text-sm">ID de Sistema o No. de Empleado</label>
                <input type="text" name="codigo_sistema" required class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#621132]">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1 text-sm">Contraseña</label>
                <input type="password" name="contrasena" required class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#621132]">
            </div>

            <button type="submit" class="w-full bg-[#621132] hover:bg-[#4a0d26] text-white font-bold py-2 rounded-lg transition duration-200 mt-2">
                Iniciar Sesión
            </button>
        </form>

        <div class="text-center mt-6 space-y-2">
            <p class="text-sm text-gray-600">¿No tienes una cuenta registrada?</p>
            <a href="{{ route('registro') }}" class="inline-block text-[#B38E5D] hover:underline text-sm font-semibold">
                Solicitar Registro Institucional
            </a>
        </div>
    </div>

</body>
</html>