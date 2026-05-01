<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo_usuario'] !== 'administrador') {
    header("Location: login_error.php"); exit();
}

include '../resources/db/ArticuloDB.php';
include '../resources/db/ImagenDB.php';
include '../resources/db/CategoriaDB.php';
include '../resources/lib/sanitizacion.php';

if (!isset($_POST['modificar'])) {
    $articulo = ArticuloDB::getArticuloPorId($_POST['id']);
    $id = $_POST['id'];
    $titulo = $articulo['titulo'];
    $resumen = $articulo['resumen'];
    $contenido = $articulo['contenido'];
    $idCategoria = $articulo['fk_categoria'];
    $imagenOriginal = $articulo['imagen'];
    $estado = $articulo['estado'];
}

$errores = [];
if (isset($_POST['modificar'])) {
    $id = $_POST['id'];

    if (empty($_POST['titulo'])) $errores['titulo'] = "Se requiere el título";
    else $titulo = sanitizacion($_POST['titulo']);

    if (empty($_POST['resumen'])) $errores['resumen'] = "Se requiere un resumen";
    else $resumen = sanitizacion($_POST['resumen']);

    if (empty($_POST['contenido'])) $errores['contenido'] = "Se requiere el contenido";
    else $contenido = sanitizacion($_POST['contenido']);

    $idCategoria = $_POST['categoria'];
    $imagenOriginal = $_POST['imagenOriginal'];
    $estado = isset($_POST['checkActivo']) ? 1 : 0;
    $_POST['checkActivo'] = $estado;

    if (count($errores) == 0) {
        if (!empty($_FILES['imagen']['name'])) {
            $errorImg = ImagenDB::insertaImagen($_FILES);
            if (!isset($errorImg)) {
                $idImagen = ImagenDB::getMaxId();
                $resultado = ArticuloDB::modificaArticuloConImagen($_POST, $idImagen);
            }
        } else {
            $resultado = ArticuloDB::modificaArticuloSinImagen($_POST);
        }
    }
}

$PageTitle = "Modificar Artículo";
include '../resources/templates/head.html';
include '../resources/templates/header_simple.html';
include '../resources/templates/administrador_navegacion.html';
?>

<main>
  <div class="container my-5">
    <h2 class="text-center mb-4">Modificar Artículo</h2>

    <form method="POST" enctype="multipart/form-data" novalidate action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
      <input type="hidden" name="id" value="<?= $id ?>">
      <input type="hidden" name="imagenOriginal" value="<?= $imagenOriginal ?>">

      <div class="row g-4">
        <div class="col-md-8">
          <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" class="form-control" name="titulo" value="<?= htmlspecialchars($titulo ?? '') ?>">
            <span class="text-danger"><?= $errores['titulo'] ?? '' ?></span>
          </div>
          <div class="mb-3">
            <label class="form-label">Resumen</label>
            <textarea class="form-control" name="resumen" rows="3"><?= htmlspecialchars($resumen ?? '') ?></textarea>
            <span class="text-danger"><?= $errores['resumen'] ?? '' ?></span>
          </div>
          <div class="mb-3">
            <label class="form-label">Contenido</label>
            <textarea class="form-control" name="contenido" rows="8"><?= htmlspecialchars($contenido ?? '') ?></textarea>
            <span class="text-danger"><?= $errores['contenido'] ?? '' ?></span>
          </div>
        </div>
        <div class="col-md-4">
          <div class="mb-3 text-center">
            <img src="../resources/uploads/<?= $imagenOriginal ?>" class="img-fluid mb-2" style="max-height:200px">
          </div>
          <div class="mb-3">
            <label class="form-label">Categoría</label>
            <select class="form-select" name="categoria">
              <?php foreach (CategoriaDB::getCategorias() as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $idCategoria ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['categoria']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Nueva imagen (opcional)</label>
            <input type="file" class="form-control" name="imagen" accept="image/*">
          </div>
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" name="checkActivo" id="checkActivo"
              <?= (isset($estado) && $estado == 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="checkActivo">Publicado</label>
          </div>
          <div class="d-grid">
            <button type="submit" name="modificar" class="btn btn-primary">Guardar cambios</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</main>

<?php if (isset($resultado)): ?>
<script>
  Swal.fire({ title: "Artículo actualizado", icon: "success", timer: 1200 })
    .then(() => window.location = "articulos_ver.php");
</script>
<?php endif; ?>

<?php if (isset($errorImg) && !empty($errorImg)): ?>
<script>
  Swal.fire({ title: "Error al subir imagen", text: "<?= $errorImg ?>", icon: "error" });
</script>
<?php endif; ?>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>
