<?php
session_start();

// Define la contraseña
define('PASSWORD', 'Andt4xy');

// Verifica si se ha enviado el formulario de inicio de sesión
if (isset($_POST['submit'])) {
    if ($_POST['password'] === PASSWORD) {
        $_SESSION['loggedin'] = true;
    } else {
        echo "<script>alert('Contraseña incorrecta. Acceso denegado.');</script>";
        exit;
    }
}

// Si el usuario no está autenticado, muestra el formulario de inicio de sesión
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo '<form method="POST">
            <label for="password">Contraseña:</label>
            <input type="password" name="password" required>
            <input type="submit" name="submit" value="Ingresar">
          </form>';
    exit;
}

// Aquí va tu código que quieres proteger
echo "Este es el contenido protegido de tu código PHP.";
?>
