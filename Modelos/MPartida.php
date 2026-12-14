<?php

require_once __DIR__.'/conexion.php';

class MPartida extends conexion
{
    // Crear una partida
    public function crearPartida($idUsuario)
    {
        $idUsuario = (int) $idUsuario;

        $sql = "INSERT INTO partidas (idUsuario)
                VALUES ($idUsuario)";

        $this->conx->query($sql);

        return $this->conx->insert_id;
    }

    // Listar las partidas del usuario
    public function listarPartidas($idUsuario)
    {
        $idUsuario = (int) $idUsuario;

        $sql = "SELECT * FROM partidas
                WHERE idUsuario = $idUsuario
                ORDER BY idPartida DESC";

        $resultado = $this->conx->query($sql);

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Cargar la partida en curso
    public function cargarPartida($idUsuario)
    {
        $idUsuario = (int) $idUsuario;

        $sql = "SELECT * FROM partidas
                WHERE idUsuario = $idUsuario
                AND jornadaActual <= 5
                ORDER BY idPartida DESC
                LIMIT 1";

        $resultado = $this->conx->query($sql);

        return $resultado->fetch_assoc();
    }

    // Incrementar la jornada actual
    public function actualizarJornadaActual($idPartida) {
        $idPartida = (int) $idPartida;

        $sql = "UPDATE partidas
                SET jornadaActual = jornadaActual + 1
                WHERE idPartida = $idPartida
                AND jornadaActual <= 5";

        return $this->conx->query($sql);
    }

    // Actualizar los puntos
    public function actualizarPuntos($idPartida, $puntos) {
        $idPartida = (int) $idPartida;
        $puntos = (int) $puntos;

        $sql = "UPDATE partidas
                SET puntos = puntos + $puntos
                WHERE idPartida = $idPartida
                AND jornadaActual < 6";

        return $this->conx->query($sql);
    }

    // Obtener una partida concreta
    public function obtenerPartida($idPartida, $idUsuario)
    {
        $idPartida = (int) $idPartida;
        $idUsuario = (int) $idUsuario;

        $sql = "SELECT * FROM partidas
                WHERE idPartida = $idPartida
                AND idUsuario = $idUsuario";

        $resultado = $this->conx->query($sql);

        return $resultado->fetch_assoc();
    }
    public function obtenerProblemasDisponibles($idPartida)
    {
        $idPartida = (int) $idPartida;
        /*
            Con esta consulta sacamos 4 problemas aleatorios disponibles para la partida.

            - Con DISTINCT evitamos que se repitan problemas, ya que varias
              decisiones pueden desencadenar el mismo problema.

            - Con el primer LEFT JOIN miramos qué decisiones desencadenan cada
              problema y con el segundo si ya las hemos tomado en esta partida.

            - En el WHERE nos quedamos con los problemas que no necesitan una
              decisión previa o cuya decisión ya hemos tomado.

            - Con la subconsulta sacamos los IDs de los problemas que ya hemos
              resuelto en esta partida y con NOT IN los descartamos para que
              no vuelvan a salir.

            - Por último, con RAND() los ordenamos aleatoriamente y con
              LIMIT 4 nos quedamos con los 4 primeros.
        */
        $sql = "SELECT DISTINCT p.*
            FROM problemas p
            LEFT JOIN desencadena des
                ON p.idProblema = des.idProblema
            LEFT JOIN decisiones_partida dp
                ON des.idDecision = dp.idDecision
                AND dp.idPartida = $idPartida
            WHERE (des.idDecision IS NULL OR dp.idDecision IS NOT NULL)
            AND p.idProblema NOT IN (
                SELECT d.idProblema
                FROM decisiones d
                JOIN decisiones_partida dp
                    ON d.idDecision = dp.idDecision
                WHERE dp.idPartida = $idPartida
            )
            ORDER BY RAND()
            LIMIT 4";

        return $this->conx->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
}
