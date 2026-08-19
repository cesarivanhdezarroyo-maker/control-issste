<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Oficio de Solicitud - {{ $usuario->nombre_completo }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; margin: 0; background: #525659; display: flex; justify-content: center; align-items: flex-start; min-height: 100vh; padding: 20px 0; }
        
        /* Ajustamos a "height: 279mm" para que la hoja NUNCA se encoja y el footer no choque con la firma */
        .sheet { background: #fff; width: 215mm; height: 279mm; padding: 20mm; box-sizing: border-box; box-shadow: 0 0 10px rgba(0,0,0,0.5); position: relative; }
        
        .oficio-top { text-align: right; font-weight: normal; font-size: 11px; line-height: 1.4; margin-bottom: 30px; }
        .oficio-destinatario { font-weight: bold; font-size: 11px; line-height: 1.4; margin-bottom: 30px; }
        .oficio-cuerpo { text-align: justify; font-size: 11px; line-height: 1.8; margin-bottom: 40px; }
        .oficio-firma-area { margin-top: 80px; font-size: 11px; }
        
        .footer-oficio { position: absolute; bottom: 20mm; left: 20mm; right: 20mm; display: flex; align-items: flex-end; }
        .linea-footer { flex-grow: 1; border-bottom: 3px solid #666; margin-left: 15px; margin-bottom: 5px; }
        
        .no-print { position: fixed; top: 10px; right: 10px; background: #621132; color: #fff; border: none; padding: 10px 15px; font-weight: bold; cursor: pointer; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.3); z-index: 1000; }
        .no-print:hover { background: #4a0d26; }
        
        /* REGLAS PARA IMPRESIÓN LIMPIA */
        @page { size: letter; margin: 0; }
        @media print { 
            body { background: #fff; padding: 0; margin: 0; } 
            /* Mantenemos la altura fija en impresión */
            .sheet { box-shadow: none; width: 100%; height: 279mm; margin: 0; padding: 20mm; page-break-after: avoid; position: relative; } 
            .no-print { display: none; } 
        }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()">Imprimir / Guardar PDF</button>

    <div class="sheet">
        <table style="width: 100%; margin-bottom: 30px; border-collapse: collapse;">
            <tr>
                <td style="width: 50%; vertical-align: top; white-space: nowrap; padding-top: 10px;">
                    <img src="{{ asset('img/logo-gob.png') }}" style="height: 45px; display: inline-block; vertical-align: middle;" alt="Gobierno">
                    <span style="display: inline-block; height: 40px; border-left: 1.5px solid #888; margin: 0 15px; vertical-align: middle;"></span>
                    <img src="{{ asset('img/logo-issste.png') }}" style="height: 45px; display: inline-block; vertical-align: middle;" alt="ISSSTE">
                </td>
                <td class="oficio-top" style="width: 50%; vertical-align: top; text-align: right;">
                    <img src="{{ asset('img/logo-mujer.png') }}" style="height: 65px; display: inline-block; margin-bottom: 10px;" alt="Logo Mujer"><br>
                    DELEGACIÓN VERACRUZ<br>
                    CLÍNICA HOSPITAL ISSSTE XALAPA<br>
                    Subdirección Administrativa<br>
                    Coordinación de Recursos Materiales<br>
                    @php
                        $meses = ['January'=>'Enero','February'=>'Febrero','March'=>'Marzo','April'=>'Abril','May'=>'Mayo','June'=>'Junio','July'=>'Julio','August'=>'Agosto','September'=>'Septiembre','October'=>'Octubre','November'=>'Noviembre','December'=>'Diciembre'];
                        $mesActual = $meses[date('F')];
                    @endphp
                    Xalapa de Enríquez, Ver., {{ date('d') }} de {{ $mesActual }} de {{ date('Y') }}<br>
                    <strong style="white-space: nowrap;">Asunto: Solicitud de cuenta de correo electrónico</strong>
                </td>
            </tr>
        </table>

        <div class="oficio-destinatario">
            AT'N {{ $datos['destinatario_nombre'] ?? 'MTRO. HUGO LÓPEZ LANDERO' }}<br>
            {{ $datos['destinatario_cargo'] ?? 'JEFE DEL DEPARTAMENTO DE SISTEMAS.' }}<br>
            {{ $datos['destinatario_lugar'] ?? 'DELEGACIÓN ESTATAL VERACRUZ.' }}<br>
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

        <div class="footer-oficio">
            <img src="{{ asset('img/logo-margarita.png') }}" style="width: 120px;" alt="2026 Año de Margarita Maza">
            <div class="linea-footer"></div>
        </div>
    </div>
</body>
</html>