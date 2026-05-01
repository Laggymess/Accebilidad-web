<?php

include_once 'Conexion.php';

class ComentarioDB {

    public static function insertaComentario($idArticulo, $idUsuario, $texto) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'INSERT INTO comentario (fk_articulo, fk_usuario, comentario, estado, creado) VALUES (?,?,?,1,now())';
            $stmt = $dbh->prepare($consulta);
            $stmt->bindParam(1, $idArticulo);
            $stmt->bindParam(2, $idUsuario);
            $stmt->bindParam(3, $texto);
            $renglones = $stmt->execute();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        if (isset($renglones)) return $renglones;
    }

    public static function getComentariosPorArticulo($idArticulo) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT co.id, co.comentario, co.creado, u.usuario,
                         p.nombre, p.a_paterno
                         FROM comentario co
                         JOIN usuario u ON u.id = co.fk_usuario
                         JOIN persona p ON p.id = u.fk_persona
                         WHERE co.fk_articulo = ? AND co.estado = 1
                         ORDER BY co.creado ASC';
            $stmt = $dbh->prepare($consulta);
            $stmt->setFetchMode(PDO::FETCH_ASSOC);
            $stmt->bindParam(1, $idArticulo);
            $stmt->execute();
            $resultado = $stmt->fetchAll();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        return $resultado;
    }

    public static function eliminarComentario($id) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'DELETE FROM comentario WHERE id = ?';
            $stmt = $dbh->prepare($consulta);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function getTodosLosComentarios() {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT co.id, co.comentario, co.creado, co.estado,
                         u.usuario, a.titulo AS articulo
                         FROM comentario co
                         JOIN usuario u ON u.id = co.fk_usuario
                         JOIN articulo a ON a.id = co.fk_articulo
                         ORDER BY co.creado DESC';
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
}
