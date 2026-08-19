<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Completar Cédula - {{ $usuario->nombre_completo }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-xl border-t-4 border-[#621132]">
        <h2 class="text-2xl font-bold text-[#621132] mb-2">Completar Datos Técnicos para la Cédula</h2>
        <p class="text-gray-600 text-sm mb-6">El nombre de <strong>{{ $usuario->nombre_completo }}</strong> y su número de empleado ya están registrados. Rellene los campos técnicos y el apartado de autorización.</p>

        <form action="{{ route('admin.usuario.cedula.generar', $usuario->id) }}" method="POST" target="_blank" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700">Red</label>
                    <input type="text" name="red" value="31072" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700">Domicilio</label>
                    <input type="text" name="domicilio" placeholder="Fraternidad Esq. José Hernández..." class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700">Localidad</label>
                    <input type="text" name="localidad" value="Xalapa" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700">Código Postal</label>
                    <input type="text" name="codigo_postal" value="91020" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700">Tipo de Unidad</label>
                    <input type="text" name="tipo_unidad" value="Unidad Medica" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700">Clue</label>
                    <input type="text" name="clue" value="VZIST000120" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700">Oficina</label>
                    <input type="text" name="oficina" value="Subdireccion Medica CH" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700">Clave Presupuestal</label>
                    <input type="text" name="clave_presupuestal" value="030-204-00" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700">Área de Adscripción</label>
                    <input type="text" name="area_adscripcion" value="Representacion Estatal Veracruz" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700">Dirección IP</label>
                    <input type="text" name="direccion_ip" placeholder="192.160.197.54" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-bold text-gray-700">Hostname</label>
                    <input type="text" name="hostname" placeholder="03020400-23DMYN" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                
                <!-- NUEVOS CAMPOS EDITABLES DE QUIEN AUTORIZA -->
                <div>
                    <label class="block text-xs font-bold text-gray-700">Nombre de Quien Autoriza</label>
                    <input type="text" name="autoriza_nombre" value="Dr. Samuel Ferrer Palacios" class="w-full border rounded px-3 py-2 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700">Cargo de Quien Autoriza</label>
                    <input type="text" name="autoriza_cargo" value="Director" class="w-full border rounded px-3 py-2 text-sm" required>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                <a href="{{ route('dashboard') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded text-sm font-semibold">Cancelar</a>
                <button type="submit" class="bg-[#621132] hover:bg-[#4a0d26] text-white px-6 py-2 rounded text-sm font-semibold">Generar Cédula en PDF</button>
            </div>
        </form>
    </div>
</body>
</html>