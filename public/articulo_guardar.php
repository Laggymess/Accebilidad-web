<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo_usuario'] !== 'administrador') {
    header("Location: login_error.php"); exit();
}

include '../resources/db/ArticuloDB.php';
include '../resources/db/ImagenDB.php';
include '../resources/db/ArchivoDocDB.php';
include '../resources/db/CategoriaDB.php';
include '../resources/lib/sanitizacion.php';

$errores = [];

if (isset($_POST['guardar'])) {

    if (empty($_POST['titulo'])) {
        $errores['titulo'] = "Se requiere el título";
    } else {
        $titulo = sanitizacion($_POST['titulo']);
    }

    if (empty($_POST['resumen'])) {
        $errores['resumen'] = "Se requiere un resumen";
    } else {
        $resumen = sanitizacion($_POST['resumen']);
    }

    if (empty($_POST['contenido'])) {
        $errores['contenido'] = "Se requiere el contenido";
    } else {
        $contenido = sanitizacion($_POST['contenido']);
    }

    if (empty($_POST['categoria'])) {
        $errores['categoria'] = "Seleccione una categoría";
    } else {
        $categoria = (int) $_POST['categoria'];
    }

    if (empty($_FILES['imagen']['name'])) {
        $errores['imagen'] = "Se requiere una imagen de portada";
    }

    $checkActivo = isset($_POST['checkActivo']) ? 1 : 0;
    $_POST['checkActivo'] = $checkActivo;

    if (count($errores) == 0) {
        $errorImagen = ImagenDB::insertaImagen($_FILES);
        if (isset($errorImagen)) {
            $errores['imagen'] = $errorImagen;
        } else {
            $idImagen = ImagenDB::getMaxId();

            $idArchivo = null;
            if (!empty($_FILES['documento']['name'])) {
                $errorDoc = ArchivoDocDB::insertaArchivo($_FILES);
                if (!isset($errorDoc)) {
                    $idArchivo = ArchivoDocDB::getMaxId();
                }
            }

            $resultado = ArticuloDB::insertaArticulo($_POST, $idImagen, $idArchivo);
        }
    }
}

$PageTitle = "Nuevo Artículo";
include '../resources/templates/head.html';
include '../resources/templates/header_simple.html';
include '../resources/templates/administrador_navegacion.html';
?>

<main>
  <div class="container my-5">
    <h2 class="text-center mb-4">Nuevo Artículo</h2>

    <form method="POST" enctype="multipart/form-data" novalidate action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
      <div class="row g-4">
        <div class="col-md-8">
          <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" class="form-control" name="titulo" value="<?= isset($titulo) ? htmlspecialchars($titulo) : '' ?>">
            <span class="text-danger"><?= $errores['titulo'] ?? '' ?></span>
          </div>
          <div class="mb-3">
            <label class="form-label">Resumen</label>
            <textarea class="form-control" name="resumen" rows="3"><?= isset($resumen) ? htmlspecialchars($resumen) : '' ?></textarea>
            <span class="text-danger"><?= $errores['resumen'] ?? '' ?></span>
          </div>
          <div class="mb-3">
            <label class="form-label">Contenido</label>
            <textarea class="form-control" name="contenido" rows="8"><?= isset($contenido) ? htmlspecialchars($contenido) : '' ?></textarea>
            <span class="text-danger"><?= $errores['contenido'] ?? '' ?></span>
          </div>
        </div>
        <div class="col-md-4">
          <div class="mb-3">
            <label class="form-label">Categoría</label>
            <select class="form-select" name="categoria">
              <option value="">-- Seleccionar --</option>
              <?php foreach (CategoriaDB::getCategorias() as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= (isset($categoria) && $categoria == $cat['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['categoria']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <span class="text-danger"><?= $errores['categoria'] ?? '' ?></span>
          </div>
          <div class="mb-3">
            <label class="form-label">Imagen de portada</label>
            <input type="file" class="form-control" name="imagen" accept="image/*">
            <span class="text-danger"><?= $errores['imagen'] ?? '' ?></span>
          </div>
          <div class="mb-3">
            <label class="form-label">Documento adjunto <small class="text-muted">(PDF, DOCX, etc.)</small></label>
            <input type="file" class="form-control" name="documento" accept=".pdf,.docx,.xlsx,.pptx,.txt,.doc">
          </div>
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" name="checkActivo" id="checkActivo"
              <?= (isset($checkActivo) && $checkActivo == 1) ? 'checked' : 'checked' ?>>
            <label class="form-check-label" for="checkActivo">Publicado</label>
          </div>
          <div class="d-grid">
            <button type="submit" name="guardar" class="btn btn-primary">Guardar artículo</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</main>

<?php if (isset($resultado)): ?>
<script>
  Swal.fire({ title: "Artículo guardado", icon: "success", timer: 1500 })
    .then(() => window.location = "articulos_ver.php");
</script>
<?php endif; ?>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>
