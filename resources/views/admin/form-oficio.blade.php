<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Completar Oficio - {{ $usuario->nombre_completo }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-xl border-t-4 border-[#621132]">
        <h2 class="text-2xl font-bold text-[#621132] mb-2">Completar Datos del Oficio</h2>
        <p class="text-gray-600 text-sm mb-6">Personaliza el destinatario u otros datos del oficio institucional.</p>

        <form action="{{ route('admin.usuario.oficio.generar', $usuario->id) }}" method="POST" target="_blank" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nombre del Destinatario (AT'N)</label>
                <input type="text" name="destinatario_nombre" value="MTRO. HUGO LÓPEZ LANDERO" class="w-full border rounded px-3 py-2 text-sm font-semibold" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Cargo del Destinatario</label>
                <input type="text" name="destinatario_cargo" value="JEFE DEL DEPARTAMENTO DE SISTEMAS." class="w-full border rounded px-3 py-2 text-sm" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Dependencia / Delegación</label>
                <input type="text" name="destinatario_lugar" value="DELEGACIÓN ESTATAL VERACRUZ." class="w-full border rounded px-3 py-2 text-sm" required>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                <a href="{{ route('dashboard') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded text-sm font-semibold">Cancelar</a>
                <button type="submit" class="bg-[#621132] hover:bg-[#4a0d26] text-white px-6 py-2 rounded text-sm font-semibold">Generar Oficio en PDF</button>
            </div>
        </form>
    </div>
</body>
</html>