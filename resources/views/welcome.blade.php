<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema - TI ISSSTE</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Soporte Técnico TI</h1>
            <p class="text-gray-500">C.H. Xalapa y Clínicas Periféricas</p>
        </div>

        <!-- Muestra errores si la contraseña está mal -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf <!-- Token de seguridad de Laravel -->
            
            <div class="mb-4">
                <label for="numero_empleado" class="block text-gray-700 font-semibold mb-2">Número de Empleado</label>
                <input type="text" name="numero_empleado" id="numero_empleado" required autofocus 
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       placeholder="Ej. ADMIN001">
            </div>

            <div class="mb-6">
                <label for="contrasena" class="block text-gray-700 font-semibold mb-2">Contraseña</label>
                <input type="password" name="contrasena" id="contrasena" required 
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="••••••••">
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300">
                Iniciar Sesión
            </button>
        </form>

    </div>

</body>
</html>