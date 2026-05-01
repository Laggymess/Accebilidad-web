<?php
session_start();

$PageTitle = "Acceso rechazado";
include '../resources/templates/head.html';
include '../resources/templates/header_simple.html';
?>

<main class="main">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <i class="bi bi-shield-lock-fill text-danger" style="font-size: 4rem;"></i>
                <h2 class="mt-3">Acceso denegado</h2>
                <p class="text-muted">No tienes permiso para acceder a esta página.<br>
                    Inicia sesión con una cuenta válida para continuar.</p>
                <div class="d-flex gap-3 justify-content-center mt-3">
                    <a href="login.php" class="btn btn-primary">Iniciar sesión</a>
                    <a href="index.php" class="btn btn-outline-secondary">Volver al inicio</a>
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
