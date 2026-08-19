<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Oficio de Solicitud - {{ $usuario->nombre_completo }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; margin: 40px; background: #fff; }
        .oficio-top { text-align: right; font-weight: bold; font-size: 11px; line-height: 1.4; margin-bottom: 30px; }
        .oficio-destinatario { font-weight: bold; font-size: 11px; line-height: 1.4; margin-bottom: 30px; }
        .oficio-cuerpo { text-align: justify; font-size: 11px; line-height: 1.8; margin-bottom: 40px; }
        .oficio-firma-area { margin-top: 80px; font-size: 11px; }

        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <table style="width: 100%; margin-bottom: 30px;">
        <tr>
            <td>
                <strong style="font-size: 14px;">Gobierno de México</strong><br>
                <span style="font-size: 12px;">ISSSTE</span>
            </td>
            <td class="oficio-top">
                DELEGACIÓN VERACRUZ<br>
                CLÍNICA HOSPITAL ISSSTE XALAPA<br>
                Subdirección Administrativa<br>
                Coordinación de Recursos Materiales<br>
                Xalapa de Enríquez, Ver., a {{ date('d') }} de {{ date('F') }} de {{ date('Y') }}<br>
                <strong>Asunto: Solicitud de cuenta de correo electrónico</strong>
            </td>
        </tr>
    </table>

    <div class="oficio-destinatario">
        AT'N MTRO. HUGO LÓPEZ LANDERO<br>
        JEFE DEL DEPARTAMENTO DE SISTEMAS.<br>
        DELEGACIÓN ESTATAL VERACRUZ.<br>
        P R E S E N T E
    </div>

    <div class="oficio-cuerpo">
        Por medio de la presente le solicito de la manera más atenta se gestione el alta de la cuenta de <strong>usuario de equipo de cómputo</strong>, así como de <strong>correo electrónico institucional</strong> de <strong>{{ $usuario->nombre_completo }}</strong>, con el puesto de <strong>{{ $puesto->nombre_puesto ?? 'Personal adscrito' }}</strong> en la Clínica Hospital ISSSTE Xalapa, esto para que envíe y reciba información oficial derivada del manejo de esta Clínica Hospital ISSSTE Xalapa.
    </div>

    <div class="oficio-cuerpo">
        Sin otro particular por el momento, le envío un cordial saludo.
    </div>

    <div class="oficio-firma-area">
        <p><strong>Atentamente</strong></p>
        <br><br><br>
        <p><strong>Ing. Juan Carlos Carrillo</strong><br>
        Encargado de Sistemas de la C.H. Xalapa</p>
    </div>

</body>
</html>