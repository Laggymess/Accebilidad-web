<?php
session_start();
include_once '../resources/db/ArticuloDB.php';
include_once '../resources/db/ComentarioDB.php';
include_once '../resources/db/ArchivoDocDB.php';

if (empty($_GET['id'])) { header("Location: index.php"); exit(); }

$id = (int) $_GET['id'];
$articulo = ArticuloDB::getArticuloPorId($id);
if (!$articulo) { header("Location: index.php"); exit(); }

$comentarios = ComentarioDB::getComentariosPorArticulo($id);

$errorComentario = '';
if (isset($_POST['enviarComentario'])) {
    if (!isset($_SESSION['usuario'])) {
        header("Location: login.php"); exit();
    }
    $texto = trim($_POST['comentario'] ?? '');
    if (empty($texto)) {
        $errorComentario = "El comentario no puede estar vacío.";
    } else {
        ComentarioDB::insertaComentario($id, $_SESSION['id_usuario'], htmlspecialchars($texto));
        header("Location: articulo_detalle.php?id=$id&comentado=1");
        exit();
    }
}

$PageTitle = htmlspecialchars($articulo['titulo']);
include '../resources/templates/head.html';
include '../resources/templates/header_simple.html';
?>

<main class="main">
  <div class="container my-5">
    <div class="row">
      <div class="col-lg-8">

        <!-- Artículo -->
        <div class="mb-4">
          <span class="badge bg-primary mb-2"><?= htmlspecialchars($articulo['categoria'] ?? '') ?></span>
          <h1><?= htmlspecialchars($articulo['titulo']) ?></h1>
          <p class="text-muted"><?= date('d/m/Y', strtotime($articulo['creado'])) ?></p>
          <img src="../resources/uploads/<?= htmlspecialchars($articulo['imagen']) ?>" class="img-fluid rounded mb-4" alt="">
          <div class="article-content">
            <?= nl2br(htmlspecialchars($articulo['contenido'])) ?>
          </div>
        </div>

        <?php if (!empty($articulo['fk_archivo'])): ?>
          <?php $archivo = ArchivoDocDB::getArchivoById($articulo['fk_archivo']); ?>
          <?php if ($archivo): ?>
          <div class="alert alert-info d-flex align-items-center gap-3 my-4">
            <i class="bi bi-file-earmark-arrow-down fs-4"></i>
            <div>
              <strong>Documento adjunto:</strong> <?= htmlspecialchars($archivo['nombre_archivo']) ?>
              <a href="../resources/documentos/<?= htmlspecialchars($archivo['nombre_archivo']) ?>"
                 class="btn btn-sm btn-outline-primary ms-3" download>
                <i class="bi bi-download"></i> Descargar
              </a>
            </div>
          </div>
          <?php endif; ?>
        <?php endif; ?>

        <div class="mt-5">
          <h4>Comentarios (<?= count($comentarios) ?>)</h4>
          <hr>

          <?php if (isset($_GET['comentado'])): ?>
          <div class="alert alert-success">¡Comentario publicado!</div>
          <?php endif; ?>

          <?php foreach ($comentarios as $com): ?>
          <div class="d-flex mb-4">
            <div class="flex-shrink-0">
              <i class="bi bi-person-circle fs-3 text-secondary me-3"></i>
            </div>
            <div>
              <strong><?= htmlspecialchars($com['nombre'] . ' ' . $com['a_paterno']) ?></strong>
              <span class="text-muted ms-2 small">@<?= htmlspecialchars($com['usuario']) ?></span>
              <p class="text-muted small mb-1"><?= date('d/m/Y H:i', strtotime($com['creado'])) ?></p>
              <p class="mb-0"><?= nl2br(htmlspecialchars($com['comentario'])) ?></p>
            </div>
          </div>
          <?php endforeach; ?>

          <?php if (isset($_SESSION['usuario'])): ?>
          <div class="mt-4">
            <h5>Deja un comentario</h5>
            <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>?id=<?= $id ?>">
              <div class="mb-3">
                <textarea class="form-control" name="comentario" rows="4"
                  placeholder="Escribe tu comentario..."></textarea>
                <?php if ($errorComentario): ?>
                  <span class="text-danger"><?= $errorComentario ?></span>
                <?php endif; ?>
              </div>
              <button type="submit" name="enviarComentario" class="btn btn-primary">Publicar comentario</button>
            </form>
          </div>
          <?php else: ?>
          <div class="alert alert-light mt-4">
            <a href="login.php">Inicia sesión</a> para dejar un comentario.
          </div>
          <?php endif; ?>
        </div>

      </div>

      <div class="col-lg-4">
        <div class="card mb-4">
          <div class="card-header"><strong>Sobre este proyecto</strong></div>
          <div class="card-body">
            <p class="small">Blog académico sobre accesibilidad digital para adultos mayores en México. Basado en estándares WCAG 2.0 y Diseño Universal.</p>
          </div>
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
