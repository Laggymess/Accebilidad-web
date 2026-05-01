<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo_usuario'] !== 'administrador') {
    header("Location: login_error.php"); exit();
}
include '../resources/db/ComentarioDB.php';
if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];
    ComentarioDB::eliminarComentario($id);
    header("Location: administrador_vista.php?eliminado=1");
    exit();
}
header("Location: administrador_vista.php");
exit();
