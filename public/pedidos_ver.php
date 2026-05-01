<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo_usuario'] !== 'administrador') {
    header("Location: login_error.php"); exit();
}

include_once '../resources/db/ComentarioDB.php';

if (isset($_POST['eliminar'])) {
    $id = (int) $_POST['id'];
    ComentarioDB::eliminarComentario($id);
    header("Location: pedidos_ver.php?eliminado=1");
    exit();
}

$comentarios = ComentarioDB::getTodosLosComentarios();

$PageTitle = "Gestión de Comentarios";
include '../resources/templates/head.html';
include '../resources/templates/header_simple.html';
include '../resources/templates/administrador_navegacion.html';
?>

    <main class="container my-5">
        <h2 class="text-center mb-4">Gestión de Comentarios</h2>

        <?php if (empty($comentarios)): ?>
            <div class="alert alert-info">No hay comentarios todavía.</div>
        <?php else: ?>
            <table class="table table-hover shadow-sm">
                <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Artículo</th>
                    <th>Usuario</th>
                    <th>Comentario</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th class="text-center">Acción</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($comentarios as $com): ?>
                    <tr>
                        <td><?= $com['id'] ?></td>
                        <td>
                            <a href="articulo_detalle.php?id=<?= $com['fk_articulo'] ?? '' ?>" class="text-decoration-none">
                                <?= htmlspecialchars(substr($com['articulo'], 0, 35)) ?>...
                            </a>
                        </td>
                        <td><?= htmlspecialchars($com['usuario']) ?></td>
                        <td><?= htmlspecialchars(substr($com['comentario'], 0, 80)) ?>...</td>
                        <td>
          <span class="badge <?= $com['estado'] ? 'bg-success' : 'bg-secondary' ?>">
            <?= $com['estado'] ? 'Visible' : 'Oculto' ?>
          </span>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($com['creado'])) ?></td>
                        <td class="text-center">
                            <button class="btn btn-danger btn-sm"
                                    onclick="eliminarComentario(<?= $com['id'] ?>)">
                                Eliminar
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>

    <form id="formEliminar" method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" style="display:none">
        <input type="hidden" name="id" id="eliminarId">
        <input type="hidden" name="eliminar" value="1">
    </form>

    <script>
        function eliminarComentario(id) {
            Swal.fire({
                title: '¿Eliminar este comentario?',
                text: 'Esta acción no se puede deshacer.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('eliminarId').value = id;
                    document.getElementById('formEliminar').submit();
                }
            });
        }

        <?php if (isset($_GET['eliminado'])): ?>
        Swal.fire({ title: 'Comentario eliminado', icon: 'success', timer: 1500, showConfirmButton: false });
        <?php endif; ?>
    </script>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>