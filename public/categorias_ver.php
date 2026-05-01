<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo_usuario'] !== 'administrador') {
    header("Location: login_error.php"); exit();
}

include_once '../resources/db/CategoriaDB.php';
include_once '../resources/lib/sanitizacion.php';

$errores = [];
$modoEditar = false;
$categoriaEditar = null;

if (isset($_POST['guardar'])) {
    if (empty($_POST['categoria'])) {
        $errores['categoria'] = "El nombre de la categoría es requerido";
    } else {
        $nombre = sanitizacion($_POST['categoria']);
        CategoriaDB::insertaCategoria($nombre);
        header("Location: categorias_ver.php?creada=1");
        exit();
    }
}

if (isset($_POST['modificar'])) {
    if (empty($_POST['categoria'])) {
        $errores['categoria'] = "El nombre es requerido";
    } else {
        $nombre = sanitizacion($_POST['categoria']);
        CategoriaDB::actualizaCategoria((int)$_POST['id'], $nombre);
        header("Location: categorias_ver.php?actualizada=1");
        exit();
    }
}

if (isset($_POST['eliminar'])) {
    CategoriaDB::eliminaCategoria((int)$_POST['id']);
    header("Location: categorias_ver.php?eliminada=1");
    exit();
}

if (isset($_GET['editar'])) {
    $modoEditar = true;
    $categoriaEditar = CategoriaDB::getCategoriaById((int)$_GET['editar']);
}

$categorias = CategoriaDB::getCategorias();

$PageTitle = "Gestión de Categorías";
include '../resources/templates/head.html';
include '../resources/templates/header_simple.html';
include '../resources/templates/administrador_navegacion.html';
?>

    <main class="container my-5">
        <h2 class="text-center mb-4">Gestión de Categorías</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <strong><?= $modoEditar ? 'Editar categoría' : 'Nueva categoría' ?></strong>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
                            <?php if ($modoEditar): ?>
                                <input type="hidden" name="id" value="<?= $categoriaEditar['id'] ?>">
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" class="form-control" name="categoria"
                                       value="<?= $modoEditar ? htmlspecialchars($categoriaEditar['categoria']) : '' ?>">
                                <span class="text-danger"><?= $errores['categoria'] ?? '' ?></span>
                            </div>
                            <?php if ($modoEditar): ?>
                                <button type="submit" name="modificar" class="btn btn-warning w-100">Guardar cambios</button>
                                <a href="categorias_ver.php" class="btn btn-outline-secondary w-100 mt-2">Cancelar</a>
                            <?php else: ?>
                                <button type="submit" name="guardar" class="btn btn-primary w-100">Agregar categoría</button>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <table class="table table-hover shadow-sm">
                    <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Categoría</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($categorias as $cat): ?>
                        <tr>
                            <td><?= $cat['id'] ?></td>
                            <td><?= htmlspecialchars($cat['categoria']) ?></td>
                            <td class="text-center">
                                <a href="categorias_ver.php?editar=<?= $cat['id'] ?>" class="btn btn-warning btn-sm me-1">Editar</a>
                                <button class="btn btn-danger btn-sm"
                                        onclick="eliminarCategoria(<?= $cat['id'] ?>, '<?= htmlspecialchars($cat['categoria'], ENT_QUOTES) ?>')">
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <form id="formEliminar" method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" style="display:none">
        <input type="hidden" name="id" id="eliminarId">
        <input type="hidden" name="eliminar" value="1">
    </form>

    <script>
        function eliminarCategoria(id, nombre) {
            Swal.fire({
                title: '¿Eliminar "' + nombre + '"?',
                text: 'Los artículos de esta categoría quedarán sin categoría.',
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

        <?php if (isset($_GET['creada'])): ?>
        Swal.fire({ title: 'Categoría creada', icon: 'success', timer: 1500, showConfirmButton: false });
        <?php elseif (isset($_GET['actualizada'])): ?>
        Swal.fire({ title: 'Categoría actualizada', icon: 'success', timer: 1500, showConfirmButton: false });
        <?php elseif (isset($_GET['eliminada'])): ?>
        Swal.fire({ title: 'Categoría eliminada', icon: 'success', timer: 1500, showConfirmButton: false });
        <?php endif; ?>
    </script>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>