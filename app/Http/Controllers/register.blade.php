<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta - TI ISSSTE</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen relative">

    <!-- Logo en la esquina superior derecha -->
    <div class="absolute top-6 right-6 hidden md:block">
        <img src="https://upload.wikimedia.org/wikipedia/commons/4/4b/Logo_ISSSTE.png" alt="Logo ISSSTE" class="h-16 object-contain">
    </div>

    <!-- Contenedor Central -->
    <div class="flex items-center justify-center min-h-screen p-4">
        
        <!-- Borde dorado institucional -->
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-lg border-t-4 border-[#B38E5D]">
            
            <div class="text-center mb-6">
                <!-- Color Vino Institucional -->
                <h1 class="text-2xl font-bold text-[#621132]">Soporte Técnico TI</h1>
                <p class="text-gray-500">Registro de Nuevo Personal</p>
            </div>

            <!-- Muestra errores de validación -->
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm border-l-4 border-red-500">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('registro.post') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="nombre_completo" class="block text-gray-700 font-semibold mb-1">Nombre Completo</label>
                    <input type="text" name="nombre_completo" id="nombre_completo" required 
                           class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#B38E5D]">
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="numero_empleado" class="block text-gray-700 font-semibold mb-1">No. Empleado</label>
                        <input type="text" name="numero_empleado" id="numero_empleado" required 
                               class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#B38E5D]"
                               placeholder="Ej. ENF005">
                    </div>
                    <div>
                        <label for="puesto_id" class="block text-gray-700 font-semibold mb-1">Puesto</label>
                        <select name="puesto_id" id="puesto_id" required class="w-full px-4 py-2 border rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-[#B38E5D]">
                            <option value="">Seleccione...</option>
                            @foreach($puestos as $puesto)
                                <option value="{{ $puesto->id }}">{{ $puesto->nombre_puesto }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="correo_electronico" class="block text-gray-700 font-semibold mb-1">Correo Electrónico</label>
                    <input type="email" name="correo_electronico" id="correo_electronico" required 
                           class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#B38E5D]"
                           placeholder="usuario@issste.gob.mx">
                </div>

                <div class="mb-6">
                    <label for="contrasena" class="block text-gray-700 font-semibold mb-1">Contraseña</label>
                    <input type="password" name="contrasena" id="contrasena" required minlength="6"
                           class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#B38E5D]">
                </div>

                <!-- Botón Color Vino Institucional -->
                <button type="submit" 
                        class="w-full bg-[#621132] text-white font-bold py-2 px-4 rounded-md hover:bg-[#4a0d26] transition duration-300">
                    Crear Cuenta
                </button>

                <div class="mt-4 text-center">
                    <a href="{{ route('login') }}" class="text-sm text-[#B38E5D] hover:underline font-semibold">
                        ¿Ya tienes cuenta? Inicia sesión
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>