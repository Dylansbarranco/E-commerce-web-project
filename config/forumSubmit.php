<?php
// Procesa el formulario del foro y envía un correo al administrador
// Ajusta esta dirección al correo donde quieres recibir las preguntas
$DESTINATION_EMAIL = 'zorrostop@gmail.com'; // Destino final según solicitud del cliente

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/forum.php');
    exit;
}

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    header('Location: ../pages/forum.php?status=err');
    exit;
}

// Validaciones básicas
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../pages/forum.php?status=err');
    exit;
}

// Construir el correo
$full_subject = "[Foro Celuflah] " . $subject;
$body = "Has recibido un nuevo mensaje desde el foro de Celuflah:\n\n";
$body .= "Nombre: " . $name . "\n";
$body .= "Correo: " . $email . "\n";
$body .= "Asunto: " . $subject . "\n\n";
$body .= "Mensaje:\n" . $message . "\n";


// Cabeceras más completas y codificación
$headers = "From: " . $name . " <" . $email . ">\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/plain; charset=utf-8\r\n";

// Asegurar que el body tenga saltos de línea correctos
$body = wordwrap($body, 70, "\r\n");

<?php
/**
 * Procesa el formulario del foro y envía un correo al administrador.
 *
 * Comportamiento:
 * - Si existe Composer + PHPMailer (vendor/autoload.php) intentará usar SMTP si configuras credenciales.
 * - Si no hay PHPMailer o no configuras SMTP, caerá en la función mail() de PHP como fallback.
 *
 * Para usar PHPMailer con Gmail (recomendado):
 * 1) Instala composer en tu sistema si no lo tienes.
 * 2) En la raíz del proyecto ejecuta: composer require phpmailer/phpmailer
 * 3) Configura las constantes SMTP_* abajo con tus valores (usa App Password para Gmail).
 */

$DESTINATION_EMAIL = 'zorrostop@gmail.com'; // correo destino

// Opciones SMTP (si usas PHPMailer). Déjalas vacías para usar mail() en fallback.
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', ''); // tu usuario smtp (p.ej. cuenta@gmail.com)
define('SMTP_PASS', ''); // contraseña SMTP o App Password
define('SMTP_SECURE', 'tls'); // tls o ssl

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/forum.php');
    exit;
}

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    header('Location: ../pages/forum.php?status=err');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../pages/forum.php?status=err');
    exit;
}

$full_subject = "[Foro Celuflah] " . $subject;
$body = "Has recibido un nuevo mensaje desde el foro de Celuflah:\r\n\r\n";
$body .= "Nombre: " . $name . "\r\n";
$body .= "Correo: " . $email . "\r\n";
$body .= "Asunto: " . $subject . "\r\n\r\n";
$body .= "Mensaje:\r\n" . $message . "\r\n";

// Intentar usar PHPMailer si está disponible
$autoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoload)) {
    require $autoload;
    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        // Si se configuran credenciales SMTP, las usaremos
        if (defined('SMTP_USER') && SMTP_USER !== '') {
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USER;
            $mail->Password = SMTP_PASS;
            $mail->SMTPSecure = SMTP_SECURE;
            $mail->Port = SMTP_PORT;
        }

        $mail->setFrom($email, $name);
        $mail->addAddress($DESTINATION_EMAIL);
        $mail->addReplyTo($email, $name);
        $mail->Subject = $full_subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags($body);

        if ($mail->send()) {
            header('Location: ../pages/forum.php?status=ok');
            exit;
        } else {
            // si PHPMailer falla, intentamos fallback con mail()
            // continuar abajo
        }
    } catch (Exception $e) {
        // continúa a fallback
    }
}

// Fallback a mail()
$headers = "From: " . $name . " <" . $email . ">\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/plain; charset=utf-8\r\n";
$body_wrapped = wordwrap($body, 70, "\r\n");
$sent = mail($DESTINATION_EMAIL, $full_subject, $body_wrapped, $headers);

if ($sent) {
    header('Location: ../pages/forum.php?status=ok');
    exit;
} else {
    header('Location: ../pages/forum.php?status=err');
    exit;
}

?>