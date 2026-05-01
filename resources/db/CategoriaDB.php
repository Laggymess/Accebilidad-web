<?php

include_once 'Conexion.php';

class CategoriaDB {

    public static function getCategorias() {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT * FROM categoria ORDER BY categoria ASC';
            $stmt = $dbh->prepare($consulta);
            $stmt->setFetchMode(PDO::FETCH_ASSOC);
            $stmt->execute();
            $resultado = $stmt->fetchAll();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        return $resultado;
    }

    public static function getCategoriaById($id) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT * FROM categoria WHERE id = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->setFetchMode(PDO::FETCH_ASSOC);
            $stmt->bindValue(1, $id);
            $stmt->execute();
            $resultado = $stmt->fetch();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        return $resultado;
    }

    public static function insertaCategoria($nombre) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'INSERT INTO categoria (categoria) VALUES (?)';
            $stmt = $dbh->prepare($consulta);
            $stmt->execute([$nombre]);
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    public static function actualizaCategoria($id, $nombre) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'UPDATE categoria SET categoria = ? WHERE id = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->execute([$nombre, $id]);
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    public static function eliminaCategoria($id) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'DELETE FROM categoria WHERE id = ?';
            $stmt = $dbh->prepare($consulta);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}