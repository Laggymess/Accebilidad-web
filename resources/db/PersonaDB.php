<?php

include_once 'Conexion.php';

class PersonaDB {

    public static function insertaPersona($arreglo) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'INSERT INTO persona (nombre, a_paterno, a_materno, calle, numero, correo_electronico, creado)
                         VALUES (?,?,?,?,?,?,now())';
            $stmt = $dbh->prepare($consulta);
            $stmt->bindParam(1, $arreglo['nombre']);
            $stmt->bindParam(2, $arreglo['aPaterno']);
            $stmt->bindParam(3, $arreglo['aMaterno']);
            $stmt->bindParam(4, $arreglo['calle']);
            $stmt->bindParam(5, $arreglo['numero']);
            $stmt->bindParam(6, $arreglo['correo']);
            $resultado = $stmt->execute();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        return isset($resultado) ? $resultado : false;
    }

    public static function getMaxId() {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT MAX(id) as id FROM persona';
            $stmt = $dbh->prepare($consulta);
            $stmt->setFetchMode(PDO::FETCH_ASSOC);
            $stmt->execute();
            $resultado = $stmt->fetch();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        return $resultado['id'];
    }

    public static function getPersonaPorCorreo($correo) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT * FROM persona WHERE correo_electronico = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->setFetchMode(PDO::FETCH_ASSOC);
            $stmt->bindParam(1, $correo);
            $stmt->execute();
            $resultado = $stmt->fetch();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        return $resultado;
    }
}
