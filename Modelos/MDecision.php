<?php

require_once "conexion.php";

class MDecision extends conexion
{
    // Listar todas las decisiones
    public function listarDecisiones()
    {
        $sql = "SELECT * FROM decisiones";

        return $this->conx->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function listarProblemas()
    {
        return $this->conx->query("SELECT idProblema, descripcion FROM problemas ORDER BY idProblema")
                          ->fetch_all(MYSQLI_ASSOC);
    }

    public function guardar($id, $problema, $nombre, $puntos, $descripcion)
    {
        $id = (int) $id;
        $problema = (int) $problema;
        $puntos = (int) $puntos;
        $this->conx->set_charset('utf8mb4');
        $nombre = $this->conx->real_escape_string($nombre);
        $descripcion = $this->conx->real_escape_string($descripcion);

        if ($id && $this->obtenerDecision($id)) {
            $sql = "UPDATE decisiones SET idProblema=$problema, nombre='$nombre',
                    puntos=$puntos, descripcion='$descripcion' WHERE idDecision=$id";
            $operacion = 'modificado';
        } else {
            $sql = "INSERT INTO decisiones (idProblema, nombre, puntos, descripcion)
                    VALUES ($problema, '$nombre', $puntos, '$descripcion')";
            $operacion = 'insertado';
        }

        if (!$this->conx->query($sql)) {
            return false;
        }
        return $operacion;
    }

    public function eliminar($id)
    {
        $id = (int) $id;
        $this->conx->query("DELETE FROM decisiones WHERE idDecision=$id");
        return $this->conx->affected_rows === 1;
    }

    // Obtener una decisión concreta
    public function obtenerDecision($idDecision)
    {
        $idDecision = (int) $idDecision;

        $sql = "SELECT * FROM decisiones
                WHERE idDecision = $idDecision";

        return $this->conx->query($sql)->fetch_assoc();
    }

    // Obtener las decisiones de un problema
    public function obtenerDecisionesProblema($idProblema)
    {
        $idProblema = (int) $idProblema;

        $sql = "SELECT idDecision, nombre, descripcion
                FROM decisiones
                WHERE idProblema = $idProblema";

        return $this->conx->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Registrar una decisión tomada
    public function registrarDecision($idPartida, $idDecision)
    {
        $idPartida = (int) $idPartida;
        $idDecision = (int) $idDecision;

        $sql = "INSERT INTO decisiones_partida
                (idPartida, idDecision)
                VALUES ($idPartida, $idDecision)";

        return $this->conx->query($sql);
    }

    // Obtener las decisiones tomadas en una partida
    public function obtenerDecisionesPartida($idPartida)
    {
        $idPartida = (int) $idPartida;

        $sql = "SELECT d.*
                FROM decisiones d
                JOIN decisiones_partida dp
                    ON d.idDecision = dp.idDecision
                WHERE dp.idPartida = $idPartida";

        return $this->conx->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Comprobar si un problema ya ha sido resuelto
    public function problemaResuelto($idPartida, $idProblema)
    {
        $idPartida = (int) $idPartida;
        $idProblema = (int) $idProblema;

        $sql = "SELECT d.idDecision
                FROM decisiones d
                JOIN decisiones_partida dp
                    ON d.idDecision = dp.idDecision
                WHERE dp.idPartida = $idPartida
                AND d.idProblema = $idProblema";

        return $this->conx->query($sql)->num_rows > 0;
    }
}
