<?php

include_once 'Conexion.php';

class ArchivoDocDB {

    public static function insertaArchivo($archivos) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();

        $targetDir = "../resources/documentos/";
        $fileName = basename($archivos['documento']['name']);
        $targetFilePath = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $mimeType = $archivos['documento']['type'];

        if (empty($archivos['documento']['name'])) {
            return 'Por favor seleccione un documento.';
        }

        $tiposPermitidos = array('pdf', 'docx', 'xlsx', 'pptx', 'txt', 'doc');
        if (!in_array($fileType, $tiposPermitidos)) {
            return 'Solo se permiten archivos PDF, DOCX, XLSX, PPTX o TXT.';
        }

        if (!move_uploaded_file($archivos['documento']['tmp_name'], $targetFilePath)) {
            return 'Error al subir el documento.';
        }

        try {
            $consulta = "INSERT INTO archivo (nombre_archivo, tipo_mime) VALUES (?, ?)";
            $stmt = $dbh->prepare($consulta);
            $stmt->execute([$fileName, $mimeType]);
            $dbh = null;
        } catch (PDOException $e) {
            return 'El documento se subió pero hubo un error al registrarlo: ' . $e->getMessage();
        }
        return null;
    }

    public static function getMaxId() {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT MAX(id) FROM archivo';
            $stmt = $dbh->prepare($consulta);
            $stmt->setFetchMode(PDO::FETCH_BOTH);
            $stmt->execute();
            $resultado = $stmt->fetch();
            $idArchivo = $resultado[0] ?? null;
            $dbh = null;
        } catch (PDOException $e) {
            return null;
        }
        return $idArchivo;
    }

    public static function getArchivoById($id) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT * FROM archivo WHERE id = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->setFetchMode(PDO::FETCH_ASSOC);
            $stmt->bindValue(1, $id);
            $stmt->execute();
            $resultado = $stmt->fetch();
            $dbh = null;
        } catch (PDOException $e) {
            return null;
        }
        return $resultado;
    }
}