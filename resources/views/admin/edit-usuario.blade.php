<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - Soporte TI ISSSTE</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-[#621132] text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold">Control de Soporte TI - Panel de Administración</h1>
            <a href="{{ route('dashboard') }}" class="bg-[#B38E5D] hover:bg-[#9a784d] text-white px-3 py-1 rounded text-sm font-semibold transition">
                Volver al Panel
            </a>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-xl border-t-4 border-[#B38E5D] p-8">
            <h2 class="text-2xl font-bold text-[#621132] mb-6">Asignar Credenciales y Editar: {{ $usuario->nombre_completo }}</h2>

            <form action="{{ route('admin.usuario.actualizar', $usuario->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Nombre Completo</label>
                    <input type="text" name="nombre_completo" value="{{ old('nombre_completo', $usuario->nombre_completo) }}" required class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Número de Empleado</label>
                    <input type="text" name="numero_empleado" value="{{ old('numero_empleado', $usuario->numero_empleado) }}" required class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Correo Electrónico</label>
                    <input type="email" name="correo_electronico" value="{{ old('correo_electronico', $usuario->correo_electronico) }}" required class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Puesto Institucional</label>
                    <select name="puesto_id" required class="w-full border rounded-lg px-3 py-2">
                        @foreach($puestos as $puesto)
                            <option value="{{ $puesto->id }}" {{ $usuario->puesto_id == $puesto->id ? 'selected' : '' }}>
                                {{ $puesto->nombre_puesto }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 space-y-4">
                    <h3 class="font-bold text-[#621132]">Datos Oficiales Asignados por Sistemas</h3>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1 text-sm">ID de Sistema Oficial</label>
                        <input type="text" name="codigo_sistema" value="{{ old('codigo_sistema', $usuario->codigo_sistema) }}" placeholder="Ej. TI-12345" class="w-full border rounded-lg px-3 py-2 bg-white">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-1 text-sm">Contraseña de Acceso (Dejar en blanco si no se desea cambiar)</label>
                        <input type="text" name="nueva_contrasena" placeholder="Escribir nueva contraseña" class="w-full border rounded-lg px-3 py-2 bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Rol en el Sistema</label>
                        <select name="rol" required class="w-full border rounded-lg px-3 py-2">
                            <option value="Usuario" {{ $usuario->rol === 'Usuario' ? 'selected' : '' }}>Usuario</option>
                            <option value="Admin" {{ $usuario->rol === 'Admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Estatus de Cuenta</label>
                        <select name="estado_cuenta" required class="w-full border rounded-lg px-3 py-2">
                            <option value="Activo" {{ $usuario->estado_cuenta === 'Activo' ? 'selected' : '' }}>Activo</option>
                            <option value="Pendiente" {{ $usuario->estado_cuenta === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <a href="{{ route('dashboard') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg font-semibold transition">
                        Cancelar
                    </a>
                    <button type="submit" class="bg-[#621132] hover:bg-[#4a0d26] text-white px-6 py-2 rounded-lg font-semibold transition">
                        Guardar y Notificar
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>