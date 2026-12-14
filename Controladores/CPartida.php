<?php

require_once __DIR__ . '/../Modelos/MPartida.php';
require_once __DIR__ . '/../Modelos/MProblemas.php';
require_once __DIR__ . '/../Modelos/MDecision.php';

class CPartida
{
    public $vista;

    public function crearPartida($idUsuario)
    {
        $modeloPartida = new MPartida();

        return $modeloPartida->crearPartida($idUsuario);
    }

    public function listarPartidas($idUsuario)
    {
        $modeloPartida = new MPartida();

        return $modeloPartida->listarPartidas($idUsuario);
    }

    public function cargarPartida($idUsuario)
    {
        $modeloPartida = new MPartida();

        return $modeloPartida->cargarPartida($idUsuario);
    }

    public function actualizarJornadaActual($idPartida)
    {
        $modeloPartida = new MPartida();

        return $modeloPartida->actualizarJornadaActual($idPartida);
    }

    public function actualizarPuntos($idPartida, $puntos)
    {
        $modeloPartida = new MPartida();

        return $modeloPartida->actualizarPuntos($idPartida, $puntos);
    }

    public function obtenerPartida($idPartida, $idUsuario)
    {
        $modeloPartida = new MPartida();

        return $modeloPartida->obtenerPartida($idPartida, $idUsuario);
    }

    public function probarJornada()
    {
        $this->vista = 'probarJornada.php';
        $idUsuario = (int) ($_GET['idUsuario'] ?? 0);
        if ($idUsuario <= 0) {
            return ['error' => 'Indica un ID de usuario válido.'];
        }

        return $this->cargarJornada($idUsuario);
    }

    public function cargarJornada($idUsuario)
    {
        $modeloPartida = new MPartida();
        $partida = $modeloPartida->cargarPartida($idUsuario);

        if (!$partida) {
            return ["error" => "No hay una partida en curso"];
        }

        $idPartida = $partida["idPartida"];
        $modeloProblemas = new problemas();
        $modeloDecision = new MDecision();

        // Obtener los problemas disponibles
        $problemas = $modeloPartida->obtenerProblemasDisponibles($idPartida);

        // Desordenar los problemas aleatoriamente
        // shuffle($problemas);

        // Seleccionar los primeros 4
        // $problemas = array_slice($problemas, 0, 4);

        // Añadir las imágenes y decisiones de cada problema
        foreach ($problemas as $i => $problema) {

            $idProblema = $problema["idProblema"];

            $problemas[$i]["imagenes"] = $modeloProblemas->obtenerImagenes($idProblema);

            $problemas[$i]["decisiones"] = $modeloDecision->obtenerDecisionesProblema($idProblema);
        }

        return [
            "partida" => $partida,
            "problemas" => $problemas
        ];
    }
}
