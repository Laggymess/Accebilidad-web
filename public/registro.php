<?php
session_start();

if (isset($_SESSION['usuario'])) {
    header("Location: index.php"); exit();
}

require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include '../resources/lib/sanitizacion.php';
include '../resources/db/PersonaDB.php';
include '../resources/db/UsuarioDB.php';

$errores = [];

if (isset($_POST['registrar'])) {

    if (empty($_POST['nombre']))
        $errores['nombre'] = "Se requiere el nombre.";
    else
        $nombre = sanitizacion($_POST['nombre']);

    if (empty($_POST['aPaterno']))
        $errores['aPaterno'] = "Se requiere el apellido paterno.";
    else
        $aPaterno = sanitizacion($_POST['aPaterno']);

    if (empty($_POST['aMaterno']))
        $errores['aMaterno'] = "Se requiere el apellido materno.";
    else
        $aMaterno = sanitizacion($_POST['aMaterno']);

    if (empty($_POST['correo']) || !filter_var($_POST['correo'], FILTER_VALIDATE_EMAIL))
        $errores['correo'] = "Ingresa un correo electrónico válido.";
    else
        $correo = sanitizacion($_POST['correo']);

    if (empty($_POST['usuario']))
        $errores['usuario'] = "Se requiere un nombre de usuario.";
    else {
        $usuarioNombre = sanitizacion($_POST['usuario']);
        if (UsuarioDB::existeUsuario($usuarioNombre))
            $errores['usuario'] = "Ese nombre de usuario ya está en uso.";
    }

    if (empty($_POST['password']))
        $errores['password'] = "Se requiere una contraseña.";
    elseif (strlen($_POST['password']) < 6)
        $errores['password'] = "La contraseña debe tener al menos 6 caracteres.";
    else
        $password = $_POST['password'];

    $calle  = sanitizacion($_POST['calle']  ?? 'N/A');
    $numero = (int) ($_POST['numero'] ?? 0);

    if (count($errores) == 0) {

        $datosPersona = [
            'nombre'   => $nombre,
            'aPaterno' => $aPaterno,
            'aMaterno' => $aMaterno,
            'calle'    => $calle,
            'numero'   => $numero,
            'correo'   => $correo,
        ];
        PersonaDB::insertaPersona($datosPersona);
        $idPersona = PersonaDB::getMaxId();

        $token = bin2hex(random_bytes(32));


        $datosUsuario = [
            'usuario'      => $usuarioNombre,
            'contrasenia'  => $password,
            'tipo_usuario' => 'cliente',
            'token'        => $token,
        ];
        $resultado = UsuarioDB::insertaUsuario($idPersona, $datosUsuario);

        if ($resultado) {
            $enlace = "http://" . $_SERVER['HTTP_HOST'] . "/public/activar.php?token=" . $token;

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = $_ENV['MAIL_HOST']     ?? 'sandbox.smtp.mailtrap.io';
                $mail->SMTPAuth   = true;
                $mail->Username   = $_ENV['MAIL_USER']     ?? '76912193061f24';
                $mail->Password   = $_ENV['MAIL_PASSWORD'] ?? 'c95c9bee78ac09';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = $_ENV['MAIL_PORT']     ?? 2525;

                $mail->setFrom($_ENV['MAIL_USER'] ?? 'no-reply@accesibilidadmx.com', 'AccesibilidadMX');
                $mail->addAddress($correo, $nombre . ' ' . $aPaterno);
                $mail->isHTML(true);
                $mail->Subject = 'Activa tu cuenta en AccesibilidadMX';
                $mail->Body    = "
                    <h2>¡Bienvenido a AccesibilidadMX!</h2>
                    <p>Hola <strong>{$nombre}</strong>, gracias por registrarte.</p>
                    <p>Haz clic en el siguiente enlace para activar tu cuenta:</p>
                    <p><a href='{$enlace}'>{$enlace}</a></p>
                    <p>Si no creaste una cuenta, ignora este mensaje.</p>
                ";
                $mail->send();
                $correoEnviado = true;
            } catch (Exception $e) {
                $correoEnviado = false;
            }
        }
    }
}

$PageTitle = "Registro";
include '../resources/templates/head.html';
include '../resources/templates/header_simple.html';
?>

    <main class="main">
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-7">
                    <div class="card shadow-sm p-4">
                        <h2 class="text-center mb-4">Crear cuenta</h2>

                        <form method="POST" novalidate action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
                            <div class="row g-3">

                                <div class="col-md-4">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" class="form-control" name="nombre"
                                           value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                                    <span class="text-danger small"><?= $errores['nombre'] ?? '' ?></span>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Apellido paterno</label>
                                    <input type="text" class="form-control" name="aPaterno"
                                           value="<?= htmlspecialchars($_POST['aPaterno'] ?? '') ?>">
                                    <span class="text-danger small"><?= $errores['aPaterno'] ?? '' ?></span>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Apellido materno</label>
                                    <input type="text" class="form-control" name="aMaterno"
                                           value="<?= htmlspecialchars($_POST['aMaterno'] ?? '') ?>">
                                    <span class="text-danger small"><?= $errores['aMaterno'] ?? '' ?></span>
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label">Correo electrónico</label>
                                    <input type="email" class="form-control" name="correo"
                                           value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>">
                                    <span class="text-danger small"><?= $errores['correo'] ?? '' ?></span>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Usuario</label>
                                    <input type="text" class="form-control" name="usuario"
                                           value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>">
                                    <span class="text-danger small"><?= $errores['usuario'] ?? '' ?></span>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Calle</label>
                                    <input type="text" class="form-control" name="calle"
                                           value="<?= htmlspecialchars($_POST['calle'] ?? '') ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Número</label>
                                    <input type="number" class="form-control" name="numero"
                                           value="<?= htmlspecialchars($_POST['numero'] ?? '') ?>">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Contraseña</label>
                                    <input type="password" class="form-control" name="password">
                                    <span class="text-danger small"><?= $errores['password'] ?? '' ?></span>
                                </div>

                                <div class="col-12 d-grid">
                                    <button type="submit" name="registrar" class="btn btn-primary">Registrarse</button>
                                </div>

                            </div>
                        </form>

                        <p class="text-center mt-3 mb-0">
                            ¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php if (isset($resultado) && $resultado): ?>
    <script>
        Swal.fire({
            title: "¡Registro exitoso!",
            text: "<?= isset($correoEnviado) && $correoEnviado
                ? 'Revisa tu correo para activar tu cuenta.'
                : 'Cuenta creada. Contacta al administrador para activarla.' ?>",
            icon: "success",
            timer: 3000,
            showConfirmButton: false
        }).then(() => window.location = "login.php");
    </script>
<?php endif; ?>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>