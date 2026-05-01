<?php
session_start();
include_once '../resources/db/ArticuloDB.php';
include_once '../resources/db/CategoriaDB.php';

$idCategoria = (int) ($_GET['id'] ?? 0);
$categoria = CategoriaDB::getCategoriaById($idCategoria);
if (!$categoria) { header("Location: index.php"); exit(); }

$articulos = ArticuloDB::getArticulosPorCategoria($idCategoria);
$PageTitle = htmlspecialchars($categoria['categoria']);

include '../resources/templates/head.html';
include '../resources/templates/header_simple.html';
?>

<main class="container my-5">
  <h2 class="mb-4">Categoría: <?= htmlspecialchars($categoria['categoria']) ?></h2>

  <?php if (empty($articulos)): ?>
    <div class="alert alert-info">No hay artículos en esta categoría todavía.</div>
  <?php else: ?>
  <div class="row g-4">
    <?php foreach ($articulos as $art): ?>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="../resources/uploads/<?= htmlspecialchars($art['imagen']) ?>" class="card-img-top" style="height:200px;object-fit:cover">
        <div class="card-body">
          <span class="badge bg-primary mb-2"><?= htmlspecialchars($art['categoria']) ?></span>
          <h5 class="card-title">
            <a href="articulo_detalle.php?id=<?= $art['id'] ?>" class="text-decoration-none text-dark">
              <?= htmlspecialchars($art['titulo']) ?>
            </a>
          </h5>
          <p class="card-text text-muted small"><?= htmlspecialchars(substr($art['resumen'], 0, 120)) ?>...</p>
        </div>
        <div class="card-footer text-muted small">
          <?= date('d/m/Y', strtotime($art['creado'])) ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</main>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>
