<?php

require "conexion.php";
require __DIR__ . "/vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;

header("Content-Type: application/json; charset=utf-8");

/* =========================
   OBTENER REGISTRO
   ========================= */

$id = (int)($_POST["id"] ?? 0);

if ($id <= 0) {
    http_response_code(400);
    echo json_encode([
        "ok" => false,
        "mensaje" => "ID de registro inválido."
    ]);
    exit;
}

$sql = $conn->prepare("
    SELECT nombre, correo, telefono, ciudad, fecha_registro
    FROM registros
    WHERE id = ?
");

$sql->bind_param("i", $id);
$sql->execute();

$resultado = $sql->get_result();
$registro = $resultado->fetch_assoc();

$sql->close();

if (!$registro) {
    http_response_code(404);
    echo json_encode([
        "ok" => false,
        "mensaje" => "Registro no encontrado."
    ]);
    exit;
}

/* =========================
   CONFIGURACIÓN SMTP
   ========================= */

$smtpHost = "smtp.gmail.com";
$smtpPort = 587;

$smtpUser = "omarescalantemendez5@gmail.com";
$smtpPass = "dtzjlnzpvcocfcuy";

$smtpFrom = "omarescalantemendez5@gmail.com";
$smtpFromName = "Registro";

/* =========================
   ENVÍO DEL CORREO
   ========================= */

try {

    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPAuth = true;
   // $mail->SMTPDebug = 2;
    $mail->Username = $smtpUser;
    $mail->Password = $smtpPass;

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $smtpPort;

    $mail->CharSet = "UTF-8";

    $mail->setFrom($smtpFrom, $smtpFromName);

    $mail->addAddress(
        $registro["correo"],
        $registro["nombre"]
    );

    $mail->isHTML(true);

    $mail->Subject = "Tu registro - RegistroPro";

    $nombre = htmlspecialchars($registro["nombre"] ?? "");
    $correo = htmlspecialchars($registro["correo"] ?? "");
    $telefono = htmlspecialchars($registro["telefono"] ?? "No indicado");
    $ciudad = htmlspecialchars($registro["ciudad"] ?? "No indicada");
    $fecha = htmlspecialchars($registro["fecha_registro"] ?? "");

    $mail->Body = "
        <div style='font-family:Arial,sans-serif;max-width:650px;margin:auto;'>

            <h2 style='color:#3949ab;'>
                RegistroPro
            </h2>

            <p>Datos registrados:</p>

            <table
                border='1'
                cellpadding='10'
                cellspacing='0'
                style='border-collapse:collapse;width:100%;'
            >

                <tr>
                    <td><strong>Nombre</strong></td>
                    <td>$nombre</td>
                </tr>

                <tr>
                    <td><strong>Correo</strong></td>
                    <td>$correo</td>
                </tr>

                <tr>
                    <td><strong>Teléfono</strong></td>
                    <td>$telefono</td>
                </tr>

                <tr>
                    <td><strong>Ciudad</strong></td>
                    <td>$ciudad</td>
                </tr>

                <tr>
                    <td><strong>Fecha</strong></td>
                    <td>$fecha</td>
                </tr>

            </table>

            <p style='margin-top:20px;'>
                Gracias por registrarte.
            </p>

        </div>
    ";

    $mail->AltBody =
        "RegistroPro\n\n" .
        "Nombre: " . ($registro["nombre"] ?? "") . "\n" .
        "Correo: " . ($registro["correo"] ?? "") . "\n" .
        "Teléfono: " . ($registro["telefono"] ?? "No indicado") . "\n" .
        "Ciudad: " . ($registro["ciudad"] ?? "No indicada") . "\n" .
        "Fecha: " . ($registro["fecha_registro"] ?? "");

    $mail->send();

    echo json_encode([
        "ok" => true,
        "mensaje" => "Registro enviado por correo correctamente."
    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "ok" => false,
        "mensaje" => "Error SMTP: " . $mail->ErrorInfo
    ]);
}
