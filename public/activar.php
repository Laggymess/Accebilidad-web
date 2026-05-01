<?php
session_start();

include '../resources/db/UsuarioDB.php';

$exito = false;
$error = '';

if (!empty($_GET['token'])) {
    $token   = $_GET['token'];
    $usuario = UsuarioDB::getUsuarioPorToken($token);

    if ($usuario) {
        $resultado = UsuarioDB::activaUsuario($token);
        if ($resultado) {
            $exito = true;
        } else {
            $error = "Ocurrió un error al activar tu cuenta. Intenta de nuevo.";
        }
    } else {
        $error = "El enlace de activación no es válido o ya fue usado.";
    }
} else {
    $error = "Enlace de activación inválido.";
}

$PageTitle = "Activar cuenta";
include '../resources/templates/head.html';
include '../resources/templates/header_simple.html';
?>

<main class="main">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <?php if ($exito): ?>
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    <h2 class="mt-3">¡Cuenta activada!</h2>
                    <p class="text-muted">Tu cuenta ha sido activada correctamente. Ya puedes iniciar sesión.</p>
                    <a href="login.php" class="btn btn-primary mt-2">Ir al login</a>
                <?php else: ?>
                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 4rem;"></i>
                    <h2 class="mt-3">Error de activación</h2>
                    <p class="text-muted"><?= htmlspecialchars($error) ?></p>
                    <a href="index.php" class="btn btn-secondary mt-2">Volver al inicio</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php if ($exito): ?>
    <script>
        Swal.fire({
            title: "¡Cuenta activada!",
            text: "Ya puedes iniciar sesión.",
            icon: "success",
            timer: 2000,
            showConfirmButton: false
        }).then(() => window.location = "login.php");
    </script>
<?php endif; ?>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>
