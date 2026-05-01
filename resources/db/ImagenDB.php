<?php

include_once 'Conexion.php';

class ImagenDB {

    public static function insertaImagen($archivos) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();

        $targetDir = "../resources/uploads/";
        $fileName = basename($archivos['imagen']['name']);
        $targetFilePath = $targetDir . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        try {
            if (!empty($archivos['imagen']['name'])) {
                $tiposPermitidos = array('jpg', 'png', 'jpeg', 'gif');
                if (in_array(strtolower($fileType), $tiposPermitidos)) {
                    if (move_uploaded_file($archivos['imagen']['tmp_name'], $targetFilePath)) {
                        $consulta = "INSERT INTO imagen (nombre_archivo) VALUES(?)";
                        $stmt = $dbh->prepare($consulta);
                        $stmt->execute([$fileName]);
                        $dbh = null;
                    } else {
                        $statusMsg = "Error al subir el archivo.";
                    }
                } else {
                    $statusMsg = 'Solo se permiten JPG, JPEG, PNG y GIF.';
                }
            } else {
                $statusMsg = 'Por favor seleccione una imagen.';
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        if (isset($statusMsg)) return $statusMsg;
    }

    public static function getMaxId() {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT MAX(id) FROM imagen';
            $stmt = $dbh->prepare($consulta);
            $stmt->setFetchMode(PDO::FETCH_BOTH);
            $stmt->execute();
            $resultado = $stmt->fetch();
            $idImagen = $resultado[0] ?? 0;
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        return $idImagen;
    }
}
