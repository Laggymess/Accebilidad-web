<?php

include_once 'Conexion.php';

class ArticuloDB {

    public static function insertaArticulo($arreglo, $idImagen, $idArchivo = null) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'INSERT INTO articulo (titulo, fk_categoria, contenido, resumen, fk_imagen, fk_archivo, estado, creado) VALUES (?,?,?,?,?,?,?,now())';
            $stmt = $dbh->prepare($consulta);
            $stmt->bindParam(1, $arreglo['titulo']);
            $stmt->bindParam(2, $arreglo['categoria']);
            $stmt->bindParam(3, $arreglo['contenido']);
            $stmt->bindParam(4, $arreglo['resumen']);
            $stmt->bindParam(5, $idImagen);
            $stmt->bindParam(6, $idArchivo);
            $stmt->bindParam(7, $arreglo['checkActivo']);
            $renglones = $stmt->execute();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        if (isset($renglones)) return $renglones;
    }

    public static function getArticulos() {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT a.id, a.titulo, c.categoria, a.resumen, i.nombre_archivo AS imagen,
                         a.estado, a.creado, a.modificado
                         FROM articulo a
                         JOIN categoria c ON c.id = a.fk_categoria
                         JOIN imagen i ON i.id = a.fk_imagen
                         ORDER BY a.creado DESC';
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

    public static function getArticuloPorId($id) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT a.id, a.titulo, a.fk_categoria, a.contenido, a.resumen,
                         i.nombre_archivo AS imagen, a.fk_imagen, a.fk_archivo,
                         a.estado, a.creado, a.modificado
                         FROM articulo a
                         JOIN categoria c ON c.id = a.fk_categoria
                         JOIN imagen i ON i.id = a.fk_imagen
                         WHERE a.id = ?';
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

    public static function getArticulosPorCategoria($idCategoria) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT a.id, a.titulo, c.categoria, a.resumen, i.nombre_archivo AS imagen,
                         a.estado, a.creado
                         FROM articulo a
                         JOIN categoria c ON c.id = a.fk_categoria
                         JOIN imagen i ON i.id = a.fk_imagen
                         WHERE a.fk_categoria = ? AND a.estado = 1
                         ORDER BY a.creado DESC';
            $stmt = $dbh->prepare($consulta);
            $stmt->setFetchMode(PDO::FETCH_ASSOC);
            $stmt->bindParam(1, $idCategoria);
            $stmt->execute();
            $resultado = $stmt->fetchAll();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        return $resultado;
    }

    public static function modificaArticuloSinImagen($arreglo) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'UPDATE articulo SET titulo=?, fk_categoria=?, contenido=?, resumen=?, estado=?, modificado=now() WHERE id=?';
            $stmt = $dbh->prepare($consulta);
            $stmt->bindParam(1, $arreglo['titulo']);
            $stmt->bindParam(2, $arreglo['categoria']);
            $stmt->bindParam(3, $arreglo['contenido']);
            $stmt->bindParam(4, $arreglo['resumen']);
            $stmt->bindParam(5, $arreglo['checkActivo']);
            $stmt->bindParam(6, $arreglo['id']);
            $renglones = $stmt->execute();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        if (isset($renglones)) return $renglones;
    }

    public static function modificaArticuloConImagen($arreglo, $idImagen) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'UPDATE articulo SET titulo=?, fk_categoria=?, contenido=?, resumen=?, fk_imagen=?, estado=?, modificado=now() WHERE id=?';
            $stmt = $dbh->prepare($consulta);
            $stmt->bindParam(1, $arreglo['titulo']);
            $stmt->bindParam(2, $arreglo['categoria']);
            $stmt->bindParam(3, $arreglo['contenido']);
            $stmt->bindParam(4, $arreglo['resumen']);
            $stmt->bindParam(5, $idImagen);
            $stmt->bindParam(6, $arreglo['checkActivo']);
            $stmt->bindParam(7, $arreglo['id']);
            $renglones = $stmt->execute();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        if (isset($renglones)) return $renglones;
    }

    public static function eliminarArticulo($id) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'DELETE FROM articulo WHERE id = ?';
            $stmt = $dbh->prepare($consulta);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function getArticulosConComentarios() {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT a.id, a.titulo, c.categoria, i.nombre_archivo AS imagen,
                         COUNT(co.id) AS total_comentarios
                         FROM articulo a
                         JOIN categoria c ON c.id = a.fk_categoria
                         JOIN imagen i ON i.id = a.fk_imagen
                         LEFT JOIN comentario co ON co.fk_articulo = a.id
                         GROUP BY a.id, a.titulo, c.categoria, i.nombre_archivo
                         ORDER BY a.creado DESC';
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
