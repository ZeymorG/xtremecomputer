<?php
// ============================================
//  registrar.php — Guardar contacto en la BD
//  Xtreme Computer | 
// ============================================

// Solo aceptar peticiones POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    mostrarMensaje('error', 'Método no permitido');
    exit;
}

// Incluir conexión
require_once 'conn.php';

// Recoger y sanear los datos
$nombre   = trim($_POST['nombre']   ?? '');
$correo   = trim($_POST['correo']   ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$servicio = trim($_POST['servicio'] ?? '');
$mensaje  = trim($_POST['mensaje']  ?? '');

// Validaciones
$errores = [];

if (empty($nombre)) {
    $errores[] = 'El nombre es obligatorio.';
}

if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores[] = 'El correo electrónico no es válido.';
}

if (empty($mensaje)) {
    $errores[] = 'El mensaje no puede estar vacío.';
}

// Si hay errores, mostrar mensaje
if (!empty($errores)) {
    mostrarMensaje('error', implode(' ', $errores));
    exit;
}

// Insertar en la base de datos
$sql = "INSERT INTO clientes (cli_nombre, cli_correo, cli_telefono, cli_servicio, cli_mensaje) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    mostrarMensaje('error', 'Error interno al preparar la consulta');
    exit;
}
$stmt->bind_param('sssss', $nombre, $correo, $telefono, $servicio, $mensaje);

if ($stmt->execute()) {
    mostrarMensaje('success', '¡Mensaje enviado! Nos pondremos en contacto contigo pronto.');
} else {
    mostrarMensaje('error', 'No se pudo guardar el mensaje. Inténtalo de nuevo.');
}

$stmt->close();
$conn->close();







// Función para mostrar mensaje en página propia
function mostrarMensaje($status, $mensaje) {
    $color = ($status === 'success') ? '#00ff88' : '#ff4466';
    $bgColor = ($status === 'success') ? '#0d1a20' : '#1a0d10';
    $titulo = ($status === 'success') ? '✓ MENSAJE ENVIADO' : '⚠ ERROR';
    
    echo '<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="refresh" content="3; url=index.html">
        <title>' . $titulo . ' - Xtreme Computer</title>
        <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;600;700&display=swap" rel="stylesheet">
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                background: #050a0e;
                font-family: "Rajdhani", sans-serif;
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }
            .message-container {
                background: ' . $bgColor . ';
                border: 2px solid ' . $color . ';
                border-radius: 8px;
                padding: 40px;
                max-width: 500px;
                text-align: center;
                animation: fadeIn 0.5s ease-out;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .icon { font-size: 64px; margin-bottom: 20px; }
            h2 {
                color: ' . $color . ';
                font-family: "Orbitron", monospace;
                font-size: 24px;
                margin-bottom: 16px;
                letter-spacing: 2px;
            }
            p {
                color: #e8f4f0;
                font-size: 16px;
                line-height: 1.6;
                margin-bottom: 24px;
            }
            .redirect-info {
                color: #8aa8a0;
                font-size: 14px;
                margin-top: 20px;
                padding-top: 20px;
                border-top: 1px solid rgba(0,255,136,0.2);
            }
            .btn {
                display: inline-block;
                padding: 12px 24px;
                background: transparent;
                border: 1px solid ' . $color . ';
                color: ' . $color . ';
                text-decoration: none;
                font-family: "Orbitron", monospace;
                font-size: 12px;
                letter-spacing: 2px;
                margin-top: 20px;
                transition: all 0.3s;
            }
            .btn:hover {
                background: ' . $color . ';
                color: #050a0e;
            }
        </style>
    </head>
    <body>
        <div class="message-container">
            <div class="icon">' . ($status === 'success' ? '✅' : '❌') . '</div>
            <h2>' . $titulo . '</h2>
            <p>' . htmlspecialchars($mensaje) . '</p>
            <a href="index.html" class="btn">VOLVER AL INICIO</a>
            <div class="redirect-info">Serás redirigido automáticamente en 3 segundos...</div>
        </div>
    </body>
    </html>';
    exit;
}
?>