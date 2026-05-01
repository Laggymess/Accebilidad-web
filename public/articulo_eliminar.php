<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo_usuario'] !== 'administrador') {
    header("Location: login_error.php"); exit();
}
include '../resources/db/ArticuloDB.php';
if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];
    $resultado = ArticuloDB::eliminarArticulo($id);
    header($resultado ? "Location: articulos_ver.php?eliminado=1" : "Location: articulos_ver.php?error=1");
    exit();
}
header("Location: articulos_ver.php");
exit();
