<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cédula de Control - {{ $usuario->nombre_completo }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 9px; color: #000; margin: 0; background: #525659; display: flex; justify-content: center; align-items: flex-start; min-height: 100vh; padding: 20px 0; }
        .sheet { background: #fff; width: 215mm; min-height: 279mm; padding: 12mm 15mm; box-sizing: border-box; box-shadow: 0 0 10px rgba(0,0,0,0.5); position: relative; }
        
        /* Tablas y bordes */
        .table-cedula { width: 100%; border-collapse: collapse; border: 1.5px solid #000; margin-bottom: 5px; }
        .table-cedula td, .table-cedula th { border: 1px solid #000; padding: 3px 5px; vertical-align: middle; }
        
        /* Textos del encabezado */
        .header-title { text-align: center; line-height: 1.3; padding: 5px; }
        .instrucciones { font-style: italic; font-size: 8px; margin-bottom: 5px; line-height: 1.2; }
        .lateral-box { background: #bfbfbf; text-align: center; font-weight: bold; font-size: 8px; letter-spacing: 1px; writing-mode: vertical-rl; transform: rotate(180deg); padding: 4px 0; border: 1px solid #000; vertical-align: middle; }
        
        .val { font-weight: normal; border-bottom: 1px solid #000; padding-left: 3px; display: inline-block; min-width: 50px; }
        
        .tabla-firmas { width: 100%; border-collapse: collapse; margin-top: 10px; border: 1.5px solid #000; text-align: center; }
        .tabla-firmas td { border: 1px solid #000; padding: 4px; height: 35px; vertical-align: bottom; font-size: 9px; }
        .tabla-firmas th { background: #bfbfbf; border: 1px solid #000; font-size: 8px; padding: 3px; }
        
        .footer-texto { font-size: 8px; font-style: italic; text-align: justify; margin-top: 15px; }
        
        /* Botón de impresión */
        .no-print { position: fixed; top: 10px; right: 10px; background: #621132; color: #fff; border: none; padding: 10px 15px; font-weight: bold; cursor: pointer; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.3); z-index: 1000; }
        .no-print:hover { background: #4a0d26; }
        
        /* REGLAS PARA UNA IMPRESIÓN LIMPIA SIN HOJAS EXTRAS NI URLS */
        @page { size: letter; margin: 0; }
        @media print { 
            body { background: #fff; padding: 0; margin: 0; } 
            .sheet { box-shadow: none; width: 100%; min-height: auto; margin: 0; padding: 12mm 15mm; page-break-after: avoid; } 
            .no-print { display: none; } 
        }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()">Imprimir / Guardar PDF</button>

    <div class="sheet">
        <table class="table-cedula" style="margin-bottom: 4px;">
            <tr>
                <td rowspan="4" style="width: 35%; text-align: center; padding: 5px; white-space: nowrap;">
                    <img src="{{ asset('img/logo-gob.png') }}" style="height: 35px; display: inline-block; vertical-align: middle;" alt="Gobierno de México">
                    <span style="display: inline-block; height: 30px; border-left: 1px solid #666; margin: 0 8px; vertical-align: middle;"></span>
                    <img src="{{ asset('img/logo-issste.png') }}" style="height: 35px; display: inline-block; vertical-align: middle;" alt="ISSSTE">
                </td>
                <td rowspan="2" class="header-title" style="width: 50%; font-weight: bold; font-size: 10.5px;">
                    SUBDIRECCIÓN DE TECNOLOGÍA DE LA INFORMACIÓN<br>SUBCOORDINACIÓN DE GOBERNANZA TECNOLÓGICA
                </td>
                <td style="width: 7.5%; padding: 3px 4px;">Hoja:</td>
                <td style="width: 7.5%; text-align: center; padding: 3px 4px;">1 de 1</td>
            </tr>
            <tr>
                <td style="padding: 3px 4px;">Código:</td>
                <td style="text-align: center; padding: 3px 4px;">NA</td>
            </tr>
            <tr>
                <td class="header-title" style="font-weight: normal; font-size: 9px;">
                    JEFATURA DE SERVICIOS DE MESA CENTRAL DE SERVICIOS<br>DEPARTAMENTO DE SERVICIOS DE INTERNET
                </td>
                <td style="padding: 3px 4px;">Versión:</td>
                <td style="text-align: center; padding: 3px 4px;">8.0</td>
            </tr>
            <tr>
                <td class="header-title" style="font-weight: bold; font-size: 10px;">
                    CÉDULA DE CONTROL DE USUARIOS DE SERVICIOS DE COMUNICACIÓN<br>
                    <span style="font-size: 9px;">SERVICIOS DE INTERNET</span>
                </td>
                <td style="padding: 3px 4px;">Fecha:</td>
                <td style="text-align: center; padding: 3px 4px;">19/06/2025</td>
            </tr>
        </table>

        <table style="width: 100%; margin-bottom: 5px; font-size: 9px;">
            <tr><td><strong>FECHA:</strong> <span class="val" style="width: 150px; text-align: center;">{{ date('d/m/Y') }}</span></td></tr>
        </table>

        <div class="instrucciones">
            EN ESTE APARTADO FAVOR DE COLOCAR LA INFORMACIÓN QUE CUMPLA CON LOS SIGUIENTES CRITERIOS:<br>
            MAYÚSCULAS Y MINÚSCULAS | SIN ACENTOS | SIN CARACTERES ESPECIALES | CAMBIAR LA LETRA "Ñ" POR "N"
        </div>

        <table class="table-cedula">
            <tr>
                <td class="lateral-box" rowspan="7" style="width: 20px;">DATOS DEL USUARIO</td>
                <td colspan="4"><strong>NOMBRE(S):</strong> <span class="val" style="width: 80%;">{{ $usuario->nombre_completo }}</span></td>
            </tr>
            <tr>
                <td colspan="4"><strong>No. EMPLEADO:</strong> <span class="val" style="width: 20%;">{{ $usuario->numero_empleado }}</span> &nbsp;&nbsp; <strong>PUESTO:</strong> <span class="val" style="width: 35%;">{{ $puesto->nombre_puesto ?? 'Personal Adscrito' }}</span> &nbsp;&nbsp; <strong>RED:</strong> <span class="val" style="width: 15%;">{{ $datos['red'] ?? '31072' }}</span></td>
            </tr>
            <tr>
                <td colspan="2"><strong>ENTIDAD FEDERATIVA:</strong> <span class="val" style="width: 50%;">Veracruz</span></td>
                <td colspan="2"><strong>CENTRO DE TRABAJO:</strong> <span class="val" style="width: 50%;">CH Xalapa</span></td>
            </tr>
            <tr>
                <td colspan="2"><strong>DOMICILIO:</strong> <span class="val" style="width: 70%;">{{ $datos['domicilio'] ?? '' }}</span></td>
                <td colspan="2"><strong>LOCALIDAD:</strong> <span class="val" style="width: 60%;">{{ $datos['localidad'] ?? 'Xalapa' }}</span></td>
            </tr>
            <tr>
                <td colspan="2"><strong>CODIGO POSTAL:</strong> <span class="val" style="width: 50%;">{{ $datos['codigo_postal'] ?? '91020' }}</span></td>
                <td colspan="2"><strong>TIPO DE UNIDAD:</strong> <span class="val" style="width: 45%;">{{ $datos['tipo_unidad'] ?? 'Unidad Medica' }}</span> &nbsp; <strong>CLUE:</strong> <span class="val" style="width: 20%;">{{ $datos['clue'] ?? '' }}</span></td>
            </tr>
            <tr>
                <td colspan="2"><strong>OFICINA:</strong> <span class="val" style="width: 75%;">{{ $datos['oficina'] ?? 'Subdireccion Medica CH' }}</span></td>
                <td colspan="2"><strong>CLAVE PRESUPUESTAL:</strong> <span class="val" style="width: 45%;">{{ $datos['clave_presupuestal'] ?? '030-204-00' }}</span></td>
            </tr>
            <tr>
                <td colspan="2"><strong>AREA DE ADSCRIPCION:</strong> <span class="val" style="width: 55%;">{{ $datos['area_adscripcion'] ?? 'Representacion Estatal Veracruz' }}</span></td>
                <td colspan="2"><strong>DIRECCION IP:</strong> <span class="val" style="width: 30%;">{{ $datos['direccion_ip'] ?? '' }}</span><br><strong>HOSTNAME:</strong> <span class="val" style="width: 30%;">{{ $datos['hostname'] ?? '' }}</span></td>
            </tr>

            <tr>
                <td class="lateral-box" rowspan="2">CONFIGURACION</td>
                <td colspan="2"><strong>TIPO DE SOLICITUD:</strong> <span class="val" style="width: 50%;">ALTA</span></td>
                <td colspan="2"><strong>TIPO DE CONTRATACION:</strong> <span class="val" style="width: 50%;">Estructura</span></td>
            </tr>
            <tr>
                <td colspan="2"><strong>SERVICIO:</strong> <span class="val" style="width: 65%;">ABC / Cómputo y Correo</span></td>
                <td colspan="2"><strong>CATEGORIA:</strong> <span class="val" style="width: 60%;">AD-EX USUARIO Y CUENTA DE CORREO</span></td>
            </tr>

            <tr>
                <td class="lateral-box">TIPO DE SOLICITUD</td>
                <td colspan="4" style="font-size: 7.5px; font-style: italic;">Si el tipo de solicitud es una alta de usuario y/o de cuenta de correo electrónico de nuevo ingreso, previamente debe levantar el ticket de la baja del servidor público que deja el cargo e indicar el usuario y No. de ticket.</td>
            </tr>

            <tr>
                <td class="lateral-box" rowspan="2">DESCRIPCION Y JUSTIFICACION</td>
                <td colspan="4" style="font-size: 7.5px;">En caso de solicitar un alta de usuario y/o de cuenta de correo electrónico para personal operativo, favor de indicar el detalle de las funciones del usuario que lo justifique.</td>
            </tr>
            <tr>
                <td colspan="4" style="font-size: 9px; padding: 5px;">Se solicita alta de cuenta de usuario de equipo de cómputo y correo electrónico institucional para el desarrollo de funciones en la Clínica Hospital ISSSTE Xalapa.</td>
            </tr>

            <tr>
                <td class="lateral-box">VO. BO.</td>
                <td colspan="4">
                    <strong>NOMBRE DE QUIEN AUTORIZA:</strong> <span class="val" style="width: 40%;">{{ $datos['autoriza_nombre'] ?? 'Dr. Samuel Ferrer Palacios' }}</span><br>
                    <strong>CARGO:</strong> <span class="val" style="width: 40%;">{{ $datos['autoriza_cargo'] ?? 'Director' }}</span>
                </td>
            </tr>
        </table>

        <table class="tabla-firmas">
            <tr><th>USUARIO</th><th>ENLACE INFORMATICO</th><th>JEFE DE SERVICIOS O SUPERIOR</th></tr>
            <tr><td><br><strong>{{ $usuario->nombre_completo }}</strong></td><td><br><strong>Ing. / Enlace</strong></td><td><br><strong>{{ $datos['autoriza_nombre'] ?? 'Dr. Samuel Ferrer Palacios' }}</strong></td></tr>
        </table>

        <div class="footer-texto">
            El presente documento es una responsiva mediante la cual el usuario acepta las Políticas de uso del servicio solicitado, publicadas en la Intranet del Instituto en el siguiente link: https://www.issste.gob.mx/intranet/direccionnormativa/adminitracionyfinanzas/sudireccion/masinfo/acuerdotic.html
        </div>
    </div>
</body>
</html>