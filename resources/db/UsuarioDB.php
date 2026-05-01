<?php

include_once 'Conexion.php';

class UsuarioDB {

    public static function insertaUsuario($id, $usuario) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'INSERT INTO usuario (usuario, password, fk_persona, tipo_usuario, activo, token, creado) VALUES (?,?,?,?,0,?,now())';
            $stmt = $dbh->prepare($consulta);
            $stmt->bindParam(1, $usuario['usuario']);
            $stmt->bindValue(2, password_hash($usuario['contrasenia'], PASSWORD_DEFAULT));
            $stmt->bindParam(3, $id);
            $stmt->bindValue(4, 'cliente');
            $stmt->bindParam(5, $usuario['token']);
            $renglones = $stmt->execute();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        if (isset($renglones)) return $renglones;
    }

    public static function existeUsuario($usuario) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT id FROM usuario WHERE usuario = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->bindParam(1, $usuario);
            $stmt->execute();
            $resultado = $stmt->fetch();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        return isset($resultado['id']);
    }

    public static function getIdUltimoInsertado(): int {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT LAST_INSERT_ID()';
            $stmt = $dbh->prepare($consulta);
            $stmt->execute();
            $resultado = $stmt->fetch();
            $id = $resultado[0];
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        return $id;
    }

    public static function getUsuarioPorToken($token) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT id, usuario FROM usuario WHERE token = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->setFetchMode(PDO::FETCH_ASSOC);
            $stmt->bindParam(1, $token);
            $stmt->execute();
            $resultado = $stmt->fetch();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        return $resultado ?: null;
    }

    public static function activaUsuario($token) {
        return self::activaUsuarioByToken($token);
    }

    public static function activaUsuarioByToken($token) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'UPDATE usuario SET activo = 1, token = NULL WHERE token = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->bindParam(1, $token);
            $stmt->execute();
            $dbh = null;
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public static function activaUsuarioById($id) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'UPDATE usuario SET activo = 1 WHERE id = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->bindParam(1, $id);
            $stmt->execute();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    public static function getPasswordHashByUser($usuario) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT password FROM usuario WHERE usuario = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->bindParam(1, $usuario);
            $stmt->execute();
            $resultado = $stmt->fetch();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        return $resultado['password'] ?? 0;
    }

    public static function esActivo($usuario) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT activo FROM usuario WHERE usuario = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->bindParam(1, $usuario);
            $stmt->execute();
            $resultado = $stmt->fetch();
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        return ($resultado['activo'] ?? 0) == 1;
    }

    public static function getUsuarioPorUsuario($usuario) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT id, usuario, password, tipo_usuario, activo FROM usuario WHERE usuario = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->bindParam(1, $usuario);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            $dbh = null;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
        return $resultado;
    }

    public static function getTodosLosUsuarios() {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT u.id, u.usuario, u.tipo_usuario, u.activo, u.creado,
                         p.nombre, p.a_paterno, p.correo_electronico
                         FROM usuario u
                         JOIN persona p ON p.id = u.fk_persona
                         ORDER BY u.creado DESC';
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

    public static function setActivoById($id, $activo) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'UPDATE usuario SET activo = ? WHERE id = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->execute([$activo, $id]);
            $dbh = null;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    public static function eliminaUsuario($id) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'DELETE FROM usuario WHERE id = ?';
            $stmt = $dbh->prepare($consulta);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}