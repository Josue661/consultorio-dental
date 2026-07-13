<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'doctor') {
    session_unset();
    session_destroy();
    header('Location: ../login.php?error=acceso_denegado');
    exit();
}

// Aseguramos que la variable id_cita tenga un valor por defecto si no viene en la URL
$id_cita = isset($_GET['id_cita']) ? intval($_GET['id_cita']) : 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Facturación y Mapa Dental</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('../fondo.jpg');
            background-size: cover;
            background-position: center;
            margin: 0;
            padding: 20px;
            color: #fff;
        }

        .contenedor {
            background: rgba(0, 0, 0, 0.7);
            padding: 30px;
            border-radius: 20px;
            max-width: 1000px;
            margin: auto;
        }

        h2, h3 {
            text-align: center;
        }

        .servicios {
            margin-top: 20px;
        }

        input[type="number"] {
            width: 80px;
            padding: 5px;
            margin: 5px;
        }

        .factura, .resultado {
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 10px;
        }

        .mapa-dental {
            position: relative;
            text-align: center;
            margin-top: 30px;
        }

        .mapa-dental img {
            max-width: 100%;
        }

        .diente {
            position: absolute;
            color: red;
            font-weight: bold;
            font-size: 20px;
            cursor: pointer;
            user-select: none;
            width: 20px;
            height: 20px;
            text-align: center;
        }

        .boton {
            background: #20d5ba;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .boton:hover {
            background: #00a2b8;
        }

        .mapa-dental img {
            width: 875px; /* Tamaño fijo para mantener alineación */
            height: auto;
        }
    
        .btn-pagar-img {
            background-color: #1ed5b5; /* El tono turquesa exacto de tu imagen */
            color: #ffffff;
            font-family: Arial, sans-serif;
            font-size: 14px; /* Subido ligeramente para que sea legible en tu diseño */
            font-weight: bold;
            padding: 12px 24px;
            border: none;
            border-radius: 14px; /* Esquinas bien redondeadas como la foto */
            cursor: pointer;
            transition: background-color 0.2s ease;
            width: 100%;
            max-width: 250px;
        }

        .btn-pagar-img:hover {
            background-color: #19bda1; /* Un tono ligeramente más oscuro al pasar el mouse */
        }
    </style>
</head>
<body>

<div class="contenedor">
    <h2>Bienvenido  <?php echo $_SESSION['usuario']; ?></h2>

    <div class="servicios">
        <h3>Cobro de servicios</h3>
        <form id="facturaForm">
            <label>Consulta: 
                Bs<input type="number" name="consulta" value="0" min="0">
            </label><br>

            <label>Tratamiento de conducto: 
                Bs<input type="number" name="tratamiento" value="0" min="0"> 
                x <input type="number" name="cant_tratamiento" value="1" min="1"> 
            </label><br>

            <label>Curación: 
                Bs<input type="number" name="curacion" value="0" min="0"> 
                x <input type="number" name="cant_curacion" value="1" min="1"> 
            </label>
            <br><br>

            <label>Descuento (%): 
                <input type="number" name="descuento" value="0" min="0" max="100">
            </label>
            <br><br>

            <button type="submit" class="boton">Calcular Total</button>
        </form>
        
        <div class="resultado" id="resultadoFactura"></div>
    </div>

    <!-- FORMULARIO DE PAGO ACTUALIZADO -->
    <form action="procesar_pago.php" method="GET" style="margin-top: 20px; text-align: center;">
        <input type="hidden" name="id_cita" value="<?php echo $id_cita; ?>">
        <!-- Input dinámico que guardará el total calculado por JS -->
        <input type="hidden" name="total" id="totalEnviar" value="0">
        <button type="submit" class="btn-pagar-img">Procesar Pago</button>
        
    </form>
  <form action="dashboard.php" method="GET" style="margin-top: 20px; text-align: center;">
        <input type="hidden" name="id_cita" value="<?php echo $id_cita; ?>">
        <!-- Input dinámico que guardará el total calculado por JS -->
        <input type="hidden" name="total" id="totalEnviar" value="0">
        <button type="submit" class="btn-pagar-img">Menu Principal</button>
        
    </form>
    <div class="mapa-dental">
        <h3>Mapa dental </h3>
        <div style="position: relative; display: inline-block;">
            <img src="boca.jpg" alt="Mapa dental">
            <?php
            $dientes = [
                [450, 120], [500, 137],[535, 180], [559, 220],[585, 260],[616, 310],[616, 370],[616, 430],
                [396, 120], [356, 137],[320, 170], [290, 220],[266, 260],[246, 310],[236, 370],[236, 430],
                [235, 560], [235, 619], [245, 699],[265, 759],[299, 800],[330, 837],[365, 860],[410, 860],
                [625, 560],[619, 620],[619, 680],[585, 750],[555, 790],[520, 830],[479, 849],[449, 860],
            ];

            foreach ($dientes as $i => $coord) {
                $x = $coord[0];
                $y = $coord[1];
                echo "<div class='diente' style='left: {$x}px; top: {$y}px;' onclick='marcarDiente(this)'>•</div>";
            }
            ?>
        </div>
    </div>
</div>
 
<script>
function marcarDiente(el) {
    el.textContent = el.textContent === 'X' ? '•' : 'X';
}

document.getElementById('facturaForm').addEventListener('submit', function (e) {
    e.preventDefault();
    
    const precioConsulta = parseFloat(this.consulta.value) || 0;

    const precioTratamiento = parseFloat(this.tratamiento.value) || 0;
    const cantTratamiento = parseInt(this.cant_tratamiento.value) || 0;

    const precioCuracion = parseFloat(this.curacion.value) || 0;
    const cantCuracion = parseInt(this.cant_curacion.value) || 0;

    const descuento = parseFloat(this.descuento.value) || 0;

    const totalConsulta = precioConsulta;
    const totalTratamiento = precioTratamiento * cantTratamiento;
    const totalCuracion = precioCuracion * cantCuracion;

    let subtotal = totalConsulta + totalTratamiento + totalCuracion;
    let descuentoValor = subtotal * (descuento / 100);
    let total = subtotal - descuentoValor;

    // 🔄 ESTA ES LA CLAVE: Asignamos el valor calculado al input del formulario de pago
    document.getElementById('totalEnviar').value = total.toFixed(2);

    let recibo = `
        <h4>Recibo</h4>
        <p>Consulta: Bs ${precioConsulta.toFixed(2)}</p>
        <p>Tratamiento: Bs ${precioTratamiento.toFixed(2)} x ${cantTratamiento} = Bs ${totalTratamiento.toFixed(2)}</p>
        <p>Curación: Bs ${precioCuracion.toFixed(2)} x ${cantCuracion} = Bs ${totalCuracion.toFixed(2)}</p>
        <p>Descuento: ${descuento}% (Bs ${descuentoValor.toFixed(2)})</p>
        <strong>Total a pagar: Bs ${total.toFixed(2)}</strong>
    `;

    document.getElementById('resultadoFactura').innerHTML = recibo;
});
</script>

</body>
</html>