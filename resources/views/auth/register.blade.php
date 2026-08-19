<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Soporte TI ISSSTE</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-md border-t-4 border-[#B38E5D]">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-[#621132]">Solicitud de Cuenta</h2>
            <p class="text-gray-500 text-sm mt-1">Ingrese sus datos para iniciar el trámite institucional.</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm font-semibold">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('registro.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-gray-700 font-semibold mb-1 text-sm">Nombre Completo</label>
                <input type="text" name="nombre_completo" required class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#621132]">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1 text-sm">Número de Empleado</label>
                <input type="text" name="numero_empleado" required class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#621132]">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1 text-sm">Correo Electrónico</label>
                <input type="email" name="correo_electronico" required class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#621132]">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1 text-sm">Puesto Institucional</label>
                <select name="puesto_id" required class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#621132]">
                    <option value="">Seleccione un puesto</option>
                    @foreach($puestos as $puesto)
                        <option value="{{ $puesto->id }}">{{ $puesto->nombre_puesto }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="w-full bg-[#621132] hover:bg-[#4a0d26] text-white font-bold py-2 rounded-lg transition duration-200 mt-4">
                Enviar Solicitud de Registro
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-[#B38E5D] hover:underline text-sm font-semibold">
                Volver al Login
            </a>
        </div>
    </div>

</body>
</html>