<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo_usuario'] !== 'administrador') {
    header("Location: login_error.php"); exit();
}

include_once '../resources/db/UsuarioDB.php';

if (isset($_POST['toggleActivo'])) {
    $id = (int) $_POST['id'];
    $activo = (int) $_POST['activo'];
    UsuarioDB::setActivoById($id, $activo ? 0 : 1);
    header("Location: usuarios_ver.php?actualizado=1");
    exit();
}

if (isset($_POST['eliminar'])) {
    $id = (int) $_POST['id'];
    UsuarioDB::eliminaUsuario($id);
    header("Location: usuarios_ver.php?eliminado=1");
    exit();
}

$usuarios = UsuarioDB::getTodosLosUsuarios();

$PageTitle = "Gestión de Usuarios";
include '../resources/templates/head.html';
include '../resources/templates/header_simple.html';
include '../resources/templates/administrador_navegacion.html';
?>

    <main class="container my-5">
        <h2 class="text-center mb-4">Gestión de Usuarios</h2>

        <table class="table table-hover shadow-sm">
            <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Usuario</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Tipo</th>
                <th class="text-center">Activo</th>
                <th>Registrado</th>
                <th class="text-center">Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['usuario']) ?></td>
                    <td><?= htmlspecialchars($u['nombre'] . ' ' . $u['a_paterno']) ?></td>
                    <td><?= htmlspecialchars($u['correo_electronico']) ?></td>
                    <td>
          <span class="badge <?= $u['tipo_usuario'] === 'administrador' ? 'bg-danger' : 'bg-secondary' ?>">
            <?= $u['tipo_usuario'] ?>
          </span>
                    </td>
                    <td class="text-center">
                        <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" class="d-inline">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <input type="hidden" name="activo" value="<?= $u['activo'] ?>">
                            <button type="submit" name="toggleActivo"
                                    class="btn btn-sm <?= $u['activo'] ? 'btn-success' : 'btn-outline-secondary' ?>">
                                <?= $u['activo'] ? 'Sí' : 'No' ?>
                            </button>
                        </form>
                    </td>
                    <td><?= date('d/m/Y', strtotime($u['creado'])) ?></td>
                    <td class="text-center">
                        <?php if ($u['usuario'] !== $_SESSION['usuario']): // no eliminar tu propia cuenta ?>
                            <button class="btn btn-danger btn-sm"
                                    onclick="eliminarUsuario(<?= $u['id'] ?>, '<?= htmlspecialchars($u['usuario'], ENT_QUOTES) ?>')">
                                Eliminar
                            </button>
                        <?php else: ?>
                            <span class="text-muted small">— (tú)</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <form id="formEliminar" method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" style="display:none">
        <input type="hidden" name="id" id="eliminarId">
        <input type="hidden" name="eliminar" value="1">
    </form>

    <script>
        function eliminarUsuario(id, usuario) {
            Swal.fire({
                title: '¿Eliminar a "' + usuario + '"?',
                text: 'Se eliminará el usuario y su información personal.',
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

        <?php if (isset($_GET['actualizado'])): ?>
        Swal.fire({ title: 'Usuario actualizado', icon: 'success', timer: 1500, showConfirmButton: false });
        <?php elseif (isset($_GET['eliminado'])): ?>
        Swal.fire({ title: 'Usuario eliminado', icon: 'success', timer: 1500, showConfirmButton: false });
        <?php endif; ?>
    </script>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>