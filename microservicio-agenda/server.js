const express = require('express');
const mysql = require('mysql2/promise');
const cors = require('cors');
const QRCode = require('qrcode'); // Generador nativo de imágenes QR

// Importamos el simulador de Redis en JavaScript puro
const redisMock = require('redis-mock');
const redisClient = redisMock.createClient();

console.log('⚡ Simulador Redis (redis-mock) cargado con éxito en memoria de Node.');
console.log('✓ Conectado a Redis Cache (Virtual)');

const app = express();
app.use(express.json());
app.use(cors());

// Conexión a tu base de datos de XAMPP
const dbConfig = {
    host: 'localhost',
    user: 'root',
    password: '',
    database: 'consultorio'
};

const locksExpirations = {};

// Endpoint para agendar citas (Concurrencia)
app.post('/api/citas/agendar', async (req, res) => {
    const { id_paciente, id_usuario_medico, fecha_cita, hora_cita, motivo } = req.body;
    const lockKey = `lock:medico:${id_usuario_medico}:${fecha_cita}:${hora_cita}`;
    const ahora = Date.now();

    if (locksExpirations[lockKey] && locksExpirations[lockKey] > ahora) {
        return res.status(409).json({ 
            status: 'error', 
            message: 'El horario ya está siendo procesado o reservado por otro usuario.' 
        });
    }

    locksExpirations[lockKey] = ahora + 300000;

    try {
        const connection = await mysql.createConnection(dbConfig);
        const [rows] = await connection.execute(
            'SELECT id_cita FROM citas WHERE id_usuario_medico = ? AND fecha_cita = ? AND hora_cita = ? AND estado != "Cancelada"',
            [id_usuario_medico, fecha_cita, hora_cita]
        );

        if (rows.length > 0) {
            await connection.end();
            delete locksExpirations[lockKey];
            return res.status(400).json({ status: 'error', message: 'Este horario ya está ocupado en la base de datos.' });
        }

        const [result] = await connection.execute(
            'INSERT INTO citas (id_paciente, id_usuario_medico, fecha_cita, hora_cita, motivo, estado) VALUES (?, ?, ?, ?, ?, "Pendiente")',
            [id_paciente, id_usuario_medico, fecha_cita, hora_cita, motivo]
        );

        await connection.end();
        delete locksExpirations[lockKey];

        return res.status(201).json({ 
            status: 'success', 
            message: 'Cita agendada de forma exitosa y segura.', 
            id_cita: result.insertId 
        });

    } catch (error) {
        console.error(error);
        delete locksExpirations[lockKey];
        return res.status(500).json({ status: 'error', message: 'Error interno en el servidor de agenda.' });
    }
});

// Endpoint para procesar pagos (Tarjeta y QR)
app.post('/api/pagos/procesar', async (req, res) => {
    const { id_cita, monto, metodo_pago, tarjeta_numero } = req.body;

    try {
        console.log(`💳 Procesando pago para la cita #${id_cita} por Bs. ${monto} vía [${metodo_pago.toUpperCase()}]`);
        const connection = await mysql.createConnection(dbConfig);

        if (metodo_pago === 'qr') {
            // Generamos la IMAGEN del QR localmente como un DataURL (Base64)
            const datosQrSimulado = `ConsultorioDental-Cita:${id_cita}-Monto:${monto}`;
            const qr_imagen_base64 = await QRCode.toDataURL(datosQrSimulado);

            await connection.execute(
                'UPDATE citas SET estado = "Pendiente de Pago" WHERE id_cita = ?',
                [id_cita]
            );
            await connection.end();

            return res.status(200).json({
                status: 'success',
                metodo: 'qr',
                message: 'Código QR generado con éxito.',
                qr_url: qr_imagen_base64
            });

        } else {
            // Lógica para tarjetas
            const pagoExitoso = tarjeta_numero && (tarjeta_numero.startsWith('4') || tarjeta_numero.startsWith('5'));

            if (!pagoExitoso) {
                await connection.end();
                return res.status(402).json({ 
                    status: 'error', 
                    message: 'El pago fue rechazado. Verifique los datos de la tarjeta.' 
                });
            }

            const id_transaccion_pasarela = 'TX-' + Math.random().toString(36).substr(2, 9).toUpperCase();
            
            await connection.execute(
                'UPDATE citas SET estado = "Confirmada" WHERE id_cita = ?',
                [id_cita]
            );
            await connection.end();

            return res.status(200).json({
                status: 'success',
                metodo: 'tarjeta',
                message: 'Pago procesado y cita confirmada correctamente.',
                transaccion: id_transaccion_pasarela
            });
        }

    } catch (error) {
        console.error('Error en el microservicio de pagos:', error);
        return res.status(500).json({ status: 'error', message: 'Error interno al procesar el pago.' });
    }
});

app.listen(3000, () => {
    console.log('🚀 Microservicio de agenda corriendo en http://localhost:3000');
});