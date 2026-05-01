<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo_usuario'] !== 'administrador') {
    header("Location: login_error.php"); exit();
}

include_once '../resources/db/ArticuloDB.php';
include_once '../resources/db/ComentarioDB.php';

$articulos   = ArticuloDB::getArticulos();
$comentarios = ComentarioDB::getTodosLosComentarios();

$PageTitle = "Panel de Administrador";
include '../resources/templates/head.html';
include '../resources/templates/header_simple.html';
include '../resources/templates/administrador_navegacion.html';
?>

<main class="container my-4">
  <h2 class="mb-4">Panel de Administración</h2>

  <div class="row g-4 mb-5">
    <div class="col-md-3">
      <div class="card text-white bg-primary text-center p-3 shadow">
        <h3><?= count($articulos) ?></h3>
        <p class="mb-0">Artículos</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-success text-center p-3 shadow">
        <h3><?= count($comentarios) ?></h3>
        <p class="mb-0">Comentarios</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-warning text-center p-3 shadow">
        <a href="articulo_guardar.php" class="text-white text-decoration-none">
          <h3><i class="bi bi-plus-circle"></i></h3>
          <p class="mb-0">Nuevo artículo</p>
        </a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-danger text-center p-3 shadow">
        <a href="reporte_pdf.php" class="text-white text-decoration-none" target="_blank">
          <h3><i class="bi bi-file-pdf"></i></h3>
          <p class="mb-0">Descargar reporte PDF</p>
        </a>
      </div>
    </div>
  </div>

  <h4>Comentarios recientes</h4>
  <table class="table table-hover shadow-sm">
    <thead class="table-dark">
      <tr>
        <th>Artículo</th>
        <th>Usuario</th>
        <th>Comentario</th>
        <th>Fecha</th>
        <th>Acción</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach (array_slice($comentarios, 0, 10) as $com): ?>
      <tr>
        <td><?= htmlspecialchars(substr($com['articulo'], 0, 30)) ?>...</td>
        <td><?= htmlspecialchars($com['usuario']) ?></td>
        <td><?= htmlspecialchars(substr($com['comentario'], 0, 60)) ?>...</td>
        <td><?= date('d/m/Y', strtotime($com['creado'])) ?></td>
        <td>
          <button class="btn btn-danger btn-sm"
            onclick="eliminarComentario(<?= $com['id'] ?>)">
            Eliminar
          </button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>

<script>
function eliminarComentario(id) {
  Swal.fire({
    title: '¿Eliminar comentario?',
    text: 'Esta acción no se puede deshacer.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      let form = document.createElement('form');
      form.method = 'POST';
      form.action = 'comentario_eliminar.php';
      let input = document.createElement('input');
      input.type = 'hidden'; input.name = 'id'; input.value = id;
      form.appendChild(input);
      document.body.appendChild(form);
      form.submit();
    }
  });
}
</script>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>
