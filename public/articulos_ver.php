<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login_error.php"); exit(); }

include_once '../resources/db/ArticuloDB.php';
$articulos = ArticuloDB::getArticulos();

$PageTitle = "Gestión de Artículos";
include '../resources/templates/head.html';
include '../resources/templates/header_simple.html';
if ($_SESSION['tipo_usuario'] === 'administrador') {
    include '../resources/templates/administrador_navegacion.html';
}
?>

<main class="container mt-5">
  <h2 class="text-center mb-4">Artículos</h2>
  <table class="table table-hover shadow-sm">
    <thead class="table-dark">
      <tr>
        <th></th>
        <th>Título</th>
        <th>Categoría</th>
        <th>Estado</th>
        <th>Creado</th>
        <?php if ($_SESSION['tipo_usuario'] === 'administrador'): ?>
        <th>Acciones</th>
        <?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($articulos as $art): ?>
      <tr>
        <td><img src="../resources/uploads/<?= htmlspecialchars($art['imagen']) ?>" width="60"></td>
        <td><a href="articulo_detalle.php?id=<?= $art['id'] ?>"><?= htmlspecialchars($art['titulo']) ?></a></td>
        <td><?= htmlspecialchars($art['categoria']) ?></td>
        <td><?= $art['estado'] ? '<span class="badge bg-success">Publicado</span>' : '<span class="badge bg-secondary">Borrador</span>' ?></td>
        <td><?= $art['creado'] ?></td>
        <?php if ($_SESSION['tipo_usuario'] === 'administrador'): ?>
        <td>
          <form action="articulo_modificar.php" method="POST" class="d-inline me-1">
            <input type="hidden" name="id" value="<?= $art['id'] ?>">
            <button class="btn btn-success btn-sm">Modificar</button>
          </form>
          <button class="btn btn-danger btn-sm"
            onclick="confirmarEliminar(<?= $art['id'] ?>, '<?= htmlspecialchars($art['titulo'], ENT_QUOTES) ?>')">
            Eliminar
          </button>
        </td>
        <?php endif; ?>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>

<script>
function confirmarEliminar(id, titulo) {
  Swal.fire({
    title: '¿Eliminar "' + titulo + '"?',
    text: "Esta acción no se puede deshacer.",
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
      form.action = 'articulo_eliminar.php';
      let input = document.createElement('input');
      input.type = 'hidden'; input.name = 'id'; input.value = id;
      form.appendChild(input);
      document.body.appendChild(form);
      form.submit();
    }
  });
}

<?php if (isset($_GET['eliminado'])): ?>
Swal.fire({ title: '¡Eliminado!', text: 'El artículo fue borrado.', icon: 'success', timer: 2000, showConfirmButton: false });
<?php endif; ?>
</script>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>
