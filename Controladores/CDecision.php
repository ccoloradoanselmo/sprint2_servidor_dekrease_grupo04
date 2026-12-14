<?php
require_once __DIR__.'/../Modelos/MDecision.php';

class CDecision
{
    public $vista;
    public $mensaje = "";

    public function listar()
    {
        $modelo = new MDecision();
        $this->vista = 'listarDecisiones.php';
        return $modelo->listarDecisiones();
    }

    public function formulario()
    {
        $modelo = new MDecision();
        $this->vista = 'formularioDecision.php';
        $decision = null;

        if (isset($_GET['id'])) {
            $decision = $modelo->obtenerDecision($_GET['id']);
            if (!$decision) {
                $this->mensaje = 'La decisión no existe.';
                return $this->listar();
            }
        }

        return [
            'decision' => $decision,
            'problemas' => $modelo->listarProblemas()
        ];
    }

    public function guardar()
    {
        $id = (int) ($_POST['id'] ?? 0);
        $problema = (int) ($_POST['idProblema'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $puntos = (int) ($_POST['puntos'] ?? 0);
        $descripcion = trim($_POST['descripcion'] ?? '');

        if (!$problema || $nombre === '' || $descripcion === '' || !is_numeric($_POST['puntos'] ?? '')) {
            $this->mensaje = 'No se guardó la decisión. Revisa los campos del formulario.';
            return $this->listar();
        }

        $modelo = new MDecision();
        try {
            $resultado = $modelo->guardar($id, $problema, $nombre, $puntos, $descripcion);
            if ($resultado === 'insertado') {
                $this->mensaje = 'Decisión añadida.';
            } elseif ($resultado === 'modificado') {
                $this->mensaje = 'Decisión modificada.';
            } else {
                $this->mensaje = 'No se pudo guardar la decisión.';
            }
        } catch (mysqli_sql_exception $e) {
            $this->mensaje = 'No se pudo guardar la decisión.';
        }
        return $this->listar();
    }

    public function confirmarBorrado()
    {
        $modelo = new MDecision();
        $this->vista = 'eliminarDecision.php';
        $decision = $modelo->obtenerDecision($_GET['id'] ?? 0);
        if (!$decision) {
            $this->mensaje = 'La decisión no existe.';
            return $this->listar();
        }
        return $decision;
    }

    public function eliminar()
    {
        $modelo = new MDecision();
        try {
            $eliminada = $modelo->eliminar($_POST['id'] ?? 0);
            $this->mensaje = $eliminada ? 'Decisión eliminada.' : 'La decisión no existe.';
        } catch (mysqli_sql_exception $e) {
            $this->mensaje = 'No se pudo eliminar la decisión.';
            if ($e->getCode() == 1451) {
                $this->mensaje = 'No se puede eliminar la decisión porque tiene registros asociados.';
            }
        }
        return $this->listar();
    }
}