<?php
session_start();

if (isset($_SESSION['usuario'])) {
    header("Location: index.php"); exit();
}

include '../resources/lib/sanitizacion.php';
include '../resources/db/UsuarioDB.php';

$errores = [];

if (isset($_POST['login'])) {
    $usuario  = sanitizacion($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($usuario)) $errores['usuario'] = "Ingresa tu usuario.";
    if (empty($password)) $errores['password'] = "Ingresa tu contraseña.";

    if (count($errores) == 0) {
        $usuarioData = UsuarioDB::getUsuarioPorUsuario($usuario);

        if ($usuarioData && password_verify($password, $usuarioData['password'])) {
            if ($usuarioData['activo'] == 0) {
                $errores['general'] = "Tu cuenta no ha sido activada. Revisa tu correo.";
            } else {
                $_SESSION['usuario']      = $usuarioData['usuario'];
                $_SESSION['id_usuario']   = $usuarioData['id'];
                $_SESSION['tipo_usuario'] = $usuarioData['tipo_usuario'];

                if ($usuarioData['tipo_usuario'] === 'administrador') {
                    header("Location: administrador_vista.php"); exit();
                } else {
                    header("Location: index.php"); exit();
                }
            }
        } else {
            $errores['general'] = "Usuario o contraseña incorrectos.";
        }
    }
}

$PageTitle = "Iniciar sesión";
include '../resources/templates/head.html';
include '../resources/templates/header_simple.html';
?>

<main class="main">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm p-4">
                    <h2 class="text-center mb-4">Iniciar sesión</h2>

                    <?php if (isset($errores['general'])): ?>
                        <div class="alert alert-danger"><?= $errores['general'] ?></div>
                    <?php endif; ?>

                    <form method="POST" novalidate action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
                        <div class="mb-3">
                            <label class="form-label">Usuario</label>
                            <input type="text" class="form-control" name="usuario"
                                   value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>">
                            <span class="text-danger"><?= $errores['usuario'] ?? '' ?></span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" class="form-control" name="password">
                            <span class="text-danger"><?= $errores['password'] ?? '' ?></span>
                        </div>
                        <div class="d-grid">
                            <button type="submit" name="login" class="btn btn-primary">Entrar</button>
                        </div>
                    </form>

                    <p class="text-center mt-3 mb-0">
                        ¿No tienes cuenta? <a href="registro.php">Regístrate</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>
