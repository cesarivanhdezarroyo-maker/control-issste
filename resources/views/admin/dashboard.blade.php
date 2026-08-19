<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Soporte TI ISSSTE</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-[#621132] text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold">Control de Soporte TI - Panel de Administración</h1>
            <div class="flex items-center gap-4">
                <span class="bg-[#B38E5D] text-white px-3 py-1 rounded text-sm font-semibold">
                    {{ auth()->user()->nombre_completo }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-700 hover:bg-red-800 text-white px-3 py-1 rounded text-sm font-semibold transition">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 shadow border-l-4 border-green-500">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6 shadow border-l-4 border-red-500">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-xl border-t-4 border-[#B38E5D] overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-[#621132]">Gestión de Usuarios y Trámites</h2>
                <p class="text-gray-500 text-sm">Personal registrado en espera de validación o con acceso activo.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-700 uppercase text-xs tracking-wider border-b">
                            <th class="py-3 px-6">ID Sistema</th>
                            <th class="py-3 px-6">No. Empleado</th>
                            <th class="py-3 px-6">Nombre Completo</th>
                            <th class="py-3 px-6">Correo</th>
                            <th class="py-3 px-6">Estatus/Rol</th>
                            <th class="py-3 px-6 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm text-gray-600">
                        @foreach($usuarios as $usuario)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-6 font-semibold text-[#621132]">{{ $usuario->codigo_sistema ?? 'Pendiente' }}</td>
                                <td class="py-4 px-6">{{ $usuario->numero_empleado }}</td>
                                <td class="py-4 px-6 font-medium text-gray-900">{{ $usuario->nombre_completo }}</td>
                                <td class="py-4 px-6">{{ $usuario->correo_electronico }}</td>
                                <td class="py-4 px-6">
                                    @if($usuario->estado_cuenta === 'Pendiente')
                                        <span class="px-2 py-1 rounded text-xs font-semibold bg-orange-100 text-orange-700">En Espera / Pendiente</span>
                                    @else
                                        <span class="px-2 py-1 rounded text-xs font-semibold {{ $usuario->rol === 'Admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700' }}">
                                            {{ $usuario->rol }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-center">
                                    
                                    @if(auth()->user()->numero_empleado === 'ADMIN001')
                                        @if($usuario->numero_empleado !== 'ADMIN001')
                                            <div class="flex justify-center items-center gap-1.5 flex-wrap">
                                                
                                                <!-- Botón Cédula PDF (Abre formulario previo) -->
                                                <a href="{{ route('admin.usuario.cedula.form', $usuario->id) }}" class="bg-gray-700 hover:bg-gray-800 text-white px-2.5 py-1 rounded text-xs font-semibold shadow transition">
                                                    Cédula PDF
                                                </a>

                                                <!-- Botón Oficio PDF (Abre formulario previo) -->
                                                <a href="{{ route('admin.usuario.oficio.form', $usuario->id) }}" class="bg-slate-600 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-semibold shadow transition">
                                                    Oficio PDF
                                                </a>

                                                <!-- Asignar / Editar -->
                                                <a href="{{ route('admin.usuario.editar', $usuario->id) }}" class="bg-green-600 hover:bg-green-700 text-white px-2.5 py-1 rounded text-xs font-semibold shadow transition">
                                                    Asignar / Editar
                                                </a>

                                                @if($usuario->rol !== 'Admin')
                                                    <form action="{{ route('admin.usuario.hacerAdmin', $usuario->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-2.5 py-1 rounded text-xs font-semibold shadow transition">
                                                            Hacer Admin
                                                        </button>
                                                    </form>
                                                @endif

                                                <form action="{{ route('admin.usuario.restablecerPassword', $usuario->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Restablecer contraseña?');">
                                                    @csrf
                                                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-2.5 py-1 rounded text-xs font-semibold shadow transition">
                                                        Restablecer
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.usuario.eliminar', $usuario->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar usuario?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-2.5 py-1 rounded text-xs font-semibold shadow transition">
                                                        Eliminar
                                                    </button>
                                                </form>

                                            </div>
                                        @else
                                            <span class="text-xs bg-gray-200 text-gray-500 px-2 py-1 rounded font-medium">Protegido</span>
                                        @endif
                                    @else
                                        <span class="text-xs text-gray-400 italic">Solo lectura</span>
                                    @endif

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</body>
</html>