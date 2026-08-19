<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Credenciales de Acceso</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-top: 4px solid #621132;">
        <h2 style="color: #621132;">Soporte Técnico TI - C.H. Xalapa</h2>
        <p>Estimado/a <strong>{{ $user->nombre_completo }}</strong>,</p>
        <p>Su cuenta ha sido registrada de manera exitosa en el sistema institucional.</p>
        
        <div style="background-color: #f9f9f9; padding: 15px; margin: 20px 0; border-radius: 5px;">
            <p><strong>ID Único de Sistema:</strong> {{ $user->codigo_sistema }}</p>
            <p><strong>Número de Empleado:</strong> {{ $user->numero_empleado }}</p>
            <p><strong>Correo Electrónico:</strong> {{ $user->correo_electronico }}</p>
            <p><strong>Estatus:</strong> {{ $user->estado_cuenta }}</p>
        </div>

        <p>Conserve este ID de sistema para cualquier aclaración con el área técnica.</p>
        <p style="font-size: 12px; color: #777; margin-top: 30px;">Este es un mensaje automático del sistema del ISSSTE.</p>
    </div>
</body>
</html>