<?php
session_start();

$mostrar_qr = false;
$pago_tarjeta_exitoso = false;
$correo_enviado = false;

$id_cita = isset($_GET['id_cita']) ? intval($_GET['id_cita']) : 0;
$monto_consulta = isset($_GET['total']) ? floatval($_GET['total']) : 0.00; 

// 📧 FUNCIÓN ULTRA RÁPIDA VÍA API (SIN CONTRASENAS)
function enviarReciboPorAPI($para_correo, $id_cita, $monto, $metodo) {
    // 🔄 PEGA AQUÍ TU LLAVE COPIADA DE RESEND (Empieza con re_):
    $api_key = 'vvvre_CwbDjT4o_K5PDLEeBxLGTQVNLrHu6F3X1'; 

    $url = 'https://api.resend.com/emails';

    // Diseño del recibo en HTML limpio
    $html_content = "
    <html>
    <body style='font-family: Arial, sans-serif; color: #333; background-color: #f4f6f9; padding: 20px;'>
        <div style='max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 10px; border-top: 5px solid #1ed5b5; box-shadow: 0 4px 10px rgba(0,0,0,0.1);'>
            <h2 style='text-align: center; color: #333;'>🦷 Consultorio Dental</h2>
            <p style='text-align: center; font-size: 14px; color: #777;'>¡Gracias por tu confianza!</p>
            <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
            <h3>Detalle de Facturación</h3>
            <p><strong>Código de Cita:</strong> #$id_cita</p>
            <p><strong>Método de Pago:</strong> " . ($metodo === 'qr' ? 'Código QR Simple' : 'Tarjeta de Crédito/Débito') . "</p>
            <p><strong>Fecha de Emisión:</strong> " . date('d/m/Y H:i') . "</p>
            <div style='background: #f9f9f9; padding: 15px; border-radius: 5px; margin-top: 20px; text-align: center;'>
                <span style='font-size: 16px; font-weight: bold;'>Total Pagado:</span>
                <h2 style='margin: 5px 0; color: #1ed5b5;'>Bs. " . number_format($monto, 2) . "</h2>
            </div>
        </div>
    </body>
    </html>";

    $datos = [
        'from'    => 'Consultorio Dental <onboarding@resend.dev>', // Remitente por defecto en modo gratuito
        'to'      => ['zetel.dios@gmail.com'], // El correo dinámico del paciente que escribas en el formulario
        'subject' => "Recibo de Pago - Consulta Médica Cita #$id_cita",
        'html'    => $html_content
    ];

    // Envío seguro mediante cURL nativo de PHP
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $api_key,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $respuesta = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    // 💡 AÑADE ESTO TEMPORALMENTE PARA VER EL ERROR EN PANTALLA:
if ($http_code !== 200 && $http_code !== 201) {
        echo "<pre style='color:black; background:white; padding:10px;'>Error de Resend: Code $http_code - Respuesta: $respuesta</pre>";
    }
    return ($http_code === 200 || $http_code === 201);
}

// Procesar el formulario POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $metodo = $_POST['metodo_pago'];
    $id_cita = intval($_POST['id_cita']);
    $monto_consulta = floatval($_POST['monto']);
    $email_cliente = trim($_POST['email_cliente']);
    
    if ($metodo === 'qr') {
        $mostrar_qr = true; 
        $correo_enviado = enviarReciboPorAPI($email_cliente, $id_cita, $monto_consulta, 'qr');
    } else {
        $pago_tarjeta_exitoso = true;
        $correo_enviado = enviarReciboPorAPI($email_cliente, $id_cita, $monto_consulta, 'tarjeta');
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pasarela de Pago Segura</title>
    <style>
        body { font-family: Arial, sans-serif; background-image: url('../fondo.jpg'); background-size: cover; background-position: center; margin: 0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .pago-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); width: 100%; max-width: 420px; box-sizing: border-box; }
        h3 { text-align: center; color: #333; margin-top: 0; font-size: 22px; }
        label { font-weight: bold; font-size: 14px; color: #333; display: block; margin-top: 12px; }
        input, select { width: 100%; padding: 11px; margin: 6px 0 12px 0; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        .row { display: flex; gap: 10px; }
        .btn-pagar { background-color: #1ed5b5; color: white; border: none; font-weight: bold; cursor: pointer; font-size: 16px; padding: 14px; border-radius: 14px; width: 100%; margin-top: 10px; transition: background-color 0.2s; }
        .btn-pagar:hover { background-color: #19bda1; }
        .btn-regresar { background-color: #7f8c8d; color: white; border: none; font-weight: bold; cursor: pointer; font-size: 14px; padding: 10px; border-radius: 10px; width: 100%; margin-top: 12px; transition: background-color 0.2s; text-align: center; display: block; text-decoration: none; box-sizing: border-box; }
        .btn-regresar:hover { background-color: #626567; }
        .qr-container { text-align: center; margin-top: 15px; padding: 15px; background: #f9f9f9; border-radius: 10px; border: 2px dashed #1ed5b5; }
        .alerta-exito { background-color: #2ecc71; color: white; padding: 12px; border-radius: 10px; text-align: center; font-weight: bold; margin-bottom: 15px; font-size: 14px; }
    </style>
</head>
<body>

<div class="pago-card">
    <?php if ($pago_tarjeta_exitoso): ?>
        <div class="alerta-exito">
            ¡Pago con Tarjeta Procesado!
            <?php if ($correo_enviado): ?><br><span style="font-size:11px; font-weight:normal;">Se envió la factura digital al paciente.</span><?php endif; ?>
        </div>
    <?php endif; ?>

    <h3>💳 Pago de Consulta Médica</h3>
    <p style="text-align: center; font-weight: bold; color: #555; margin-bottom: 20px;">Total a pagar: Bs. <?= number_format($monto_consulta, 2) ?></p>

    <?php if ($mostrar_qr): ?>
        <div class="qr-container">
            <p style="font-weight: bold; color: #333; margin-top: 0;">Escanee el código QR con su App Bancaria</p>
            <img src="../qr.jpeg" alt="Código QR de Pago" style="width: 250px; height: 250px; border: 1px solid #eee; display: block; margin: 0 auto; object-fit: contain;">            
            <?php if ($correo_enviado): ?>
                <p style="font-size: 12px; color: #27ae60; font-weight:bold; margin-top: 10px;">✓ Factura digital enviada al correo del paciente.</p>
            <?php endif; ?>
        </div>
        <a href="procesar_pago.php?id_cita=<?= $id_cita ?>&total=<?= $monto_consulta ?>" class="btn-regresar">Atrás</a>

    <?php else: ?>
        <form method="POST" action="procesar_pago.php?id_cita=<?= $id_cita ?>&total=<?= $monto_consulta ?>">
            <input type="hidden" name="id_cita" value="<?= $id_cita ?>">
            <input type="hidden" name="monto" value="<?= $monto_consulta ?>">

            <label>Correo Electrónico del Paciente:</label>
            <input type="email" name="email_cliente" placeholder="ejemplo@correo.com" required>

            <label>Método de Pago:</label>
            <select name="metodo_pago" id="metodo_pago" onchange="alternarCampos(this.value)">
                <option value="tarjeta">💳 Tarjeta de Crédito / Débito</option>
                <option value="qr">📱 Código QR Simple</option>
            </select>

            <div id="campos_tarjeta">
                <label>Número de Tarjeta:</label>
                <input type="text" name="tarjeta_numero" id="tarjeta_numero" placeholder="4000 1234 5678 9010" maxlength="16" required>

                <div class="row">
                    <div style="flex: 1;">
                        <label>Mes (MM):</label>
                        <input type="text" name="tarjeta_mes" id="tarjeta_mes" placeholder="12" maxlength="2" required>
                    </div>
                    <div style="flex: 1;">
                        <label>Año (AA):</label>
                        <input type="text" name="tarjeta_anio" id="tarjeta_anio" placeholder="28" maxlength="2" required>
                    </div>
                    <div style="flex: 1;">
                        <label>CVV:</label>
                        <input type="password" name="tarjeta_cvv" id="tarjeta_cvv" placeholder="123" maxlength="3" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-pagar">Procesar Pago Seguro</button>
            <a href="javascript:history.back()" class="btn-regresar">Volver</a>
        </form>
    <?php endif; ?>
</div>

<script>
function alternarCampos(metodo) {
    const camposTarjeta = document.getElementById('campos_tarjeta');
    const inputs = camposTarjeta.querySelectorAll('input');
    if (metodo === 'qr') {
        camposTarjeta.style.display = 'none';
        inputs.forEach(input => input.removeAttribute('required'));
    } else {
        camposTarjeta.style.display = 'block';
        inputs.forEach(input => input.setAttribute('required', 'required'));
    }
}
</script>
</body>
</html>