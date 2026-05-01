<?php
session_start();
include_once '../resources/db/ArticuloDB.php';
include_once '../resources/db/CategoriaDB.php';

$PageTitle = "Inicio";
$articulos = ArticuloDB::getArticulos();
$categorias = CategoriaDB::getCategorias();
$destacados = array_slice($articulos, 0, 4);

include '../resources/templates/head.html';
include '../resources/templates/header.html';
?>

<main class="main">

  <section id="slider" class="slider section dark-background">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="swiper init-swiper">
        <script type="application/json" class="swiper-config">
          {"loop":true,"speed":600,"autoplay":{"delay":5000},"slidesPerView":"auto","centeredSlides":true,"pagination":{"el":".swiper-pagination","type":"bullets","clickable":true},"navigation":{"nextEl":".swiper-button-next","prevEl":".swiper-button-prev"}}
        </script>
        <div class="swiper-wrapper">
          <?php foreach ($destacados as $art): ?>
          <div class="swiper-slide" style="background-image: url('../resources/uploads/<?= htmlspecialchars($art['imagen']) ?>');">
            <div class="content">
              <h2><a href="articulo_detalle.php?id=<?= $art['id'] ?>"><?= htmlspecialchars($art['titulo']) ?></a></h2>
              <p><?= htmlspecialchars(substr($art['resumen'], 0, 200)) ?>...</p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </section>

  <section id="trending-category" class="trending-category section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="container section-title">
        <div class="section-title-container d-flex align-items-center justify-content-between">
          <h2>Artículos Recientes</h2>
          <p><a href="articulos_ver.php">Ver todos</a></p>
        </div>
      </div>
      <div class="row g-4">
        <?php foreach (array_slice($articulos, 0, 6) as $art): ?>
        <div class="col-md-4">
          <div class="post-entry">
            <a href="articulo_detalle.php?id=<?= $art['id'] ?>">
              <img src="../resources/uploads/<?= htmlspecialchars($art['imagen']) ?>" alt="" class="img-fluid">
            </a>
            <div class="post-meta">
              <span class="date"><?= htmlspecialchars($art['categoria']) ?></span>
              <span class="mx-1">•</span>
              <span><?= date('M j, Y', strtotime($art['creado'])) ?></span>
            </div>
            <h2><a href="articulo_detalle.php?id=<?= $art['id'] ?>"><?= htmlspecialchars($art['titulo']) ?></a></h2>
            <p class="mb-4 d-block"><?= htmlspecialchars(substr($art['resumen'], 0, 150)) ?>...</p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>
