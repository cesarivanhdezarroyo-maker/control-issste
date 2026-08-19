<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer Contraseña - Soporte TI ISSSTE</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-sm border-t-4 border-[#B38E5D]">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-[#621132]">Nueva Contraseña</h1>
            <p class="text-gray-500 text-sm">Ingresa tu nueva credencial de acceso</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm border-l-4 border-red-500">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            
            <div>
                <label class="block text-sm font-semibold text-[#1e293b] mb-1">Correo Electrónico</label>
                <input type="email" name="correo_electronico" value="{{ request('correo_electronico') }}" class="w-full border rounded-md p-2 bg-gray-50" readonly required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#1e293b] mb-1">Nueva Contraseña</label>
                <input type="password" name="password" class="w-full border rounded-md p-2 focus:outline-none focus:border-[#621132]" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#1e293b] mb-1">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" class="w-full border rounded-md p-2 focus:outline-none focus:border-[#621132]" required>
            </div>

            <button type="submit" class="w-full bg-[#621132] text-white font-bold py-2 rounded-md hover:bg-[#4a0d26]">Actualizar Contraseña</button>
        </form>
    </div>
</body>
</html>