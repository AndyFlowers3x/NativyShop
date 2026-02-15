<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

// Crear una instancia de PHPMailer
$mail = new PHPMailer(true);

// Verificar si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener datos del formulario
    $nombre = $_POST['Nombre'];
    $apellido = $_POST['Apellido'];
    $correo = $_POST['Correo'];
    $direccion = $_POST['Direccion'];
    $ciudad = $_POST['Ciudad'];
    $metodos_pago = isset($_POST['metodo_pago']) ? implode(', ', $_POST['metodo_pago']) : 'No especificado';
    $productos = $_POST['Productos'];
    $total = $_POST['Total'];

    // Contenido del correo
    $contenido = "
        <h1>Detalles de la Compra</h1>
        <p><strong>Nombre:</strong> $nombre $apellido</p>
        <p><strong>Correo:</strong> $correo</p>
        <p><strong>Dirección:</strong> $direccion</p>
        <p><strong>Ciudad:</strong> $ciudad</p>
        <p><strong>Métodos de Pago:</strong> $metodos_pago</p>
        <p><strong>Productos:</strong> $productos</p>
        <p><strong>Total:</strong> $$total</p>
    ";

    try {
        // Configuración del servidor SMTP
        $mail->SMTPDebug = 0; // Cambiar a 2 para depuración detallada
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'elpuntoshop.gx@gmail.com'; // Tu correo         //
        $mail->Password   = 'krka wcfh isnj fvra';   // Contraseña de la aplicación de Gmail
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Agregar los correos de los qu estan en la base de datos
        $mail->setFrom('   gandy3707@gmail.com   ', 'Andres           ');
        $mail->setFrom('   gandy3707@gmail.com   ', 'Andres           ');
        $mail->setFrom('   gandy3707@gmail.com   ', 'Andres           ');
        $mail->setFrom('   gandy3707@gmail.com   ', 'Andres           ');
        $mail->setFrom('   gandy3707@gmail.com   ', 'Andres           ');
        $mail->setFrom('   gandy3707@gmail.com   ', 'Andres           ');
        $mail->setFrom('   gandy3707@gmail.com   ', 'Andres           ');


       
        $mail->addAddress($correo, "$nombre $apellido"); // Enviar al correo proporcionado
        $mail->addReplyTo('elpuntoshop.gx@gmail.com', 'Pago de Producto'); //CORREO DE TIENDA

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = 'Recibo de pago';
        $mail->Body    = $contenido;
        $mail->AltBody = strip_tags($contenido); // Texto alternativo (sin HTML)

        // Enviar correo
        $mail->send();
        echo 'El mensaje ha sido enviado con éxito.';
    } catch (Exception $e) {
        echo "HAY UN ERROR: {$mail->ErrorInfo}";
    }
} else {
    echo "Método no permitido.";
}
