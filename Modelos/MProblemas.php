<?php

require_once __DIR__ . '/conexion.php';

class problemas extends conexion
{
    public function listar()
    {
        $mostrar = "SELECT p.idProblema, p.descripcion, pi.imagen FROM problemas p LEFT JOIN problemas_imagenes pi ON p.idProblema=pi.idProblema
                ORDER BY p.idProblema, pi.imagen";
        //p es la tabla problemas y pi la de problemas iamgenes
        //esta funcion es para que en listar traenos tambien las imagenes

        return $this->conx->query($mostrar);
    }

    public function insertar($descripcion, $nombres)
    {
        $this->conx->begin_transaction(); //empezamos la transacion

        try {
            //Insertamos la descripcion del problema (lo hacemos con una consulta preparada) ya  que la tabla problemas solo tiene descripcion
            $consulta = $this->conx->prepare("INSERT INTO problemas (descripcion) VALUES (?)");
            $consulta->bind_param("s", $descripcion); //como la consulta preparada espera un string ponemos s y la variable que vamos a insertar 
            $consulta->execute();

            //Una vez insertada como necesitamos el id para la tabla imagenes para asociar el problema con las imagens de el mismo utilizamos la funcion de insert id
            $idProblema = $this->conx->insert_id;

            if (count($nombres) > 0) //Esto cuenta los nombres del array, en el caso de no haber se va directamente al commit 
            {
                //Simplemente preparamos una vez la consulta de la imagen
                $consultaImagen = $this->conx->prepare("INSERT INTO problemas_imagenes (idProblema,imagen) VALUES (?,?)");

                //Y aqui en cada vuelta se se coge el id per ocon el nombre de la iamgen correspondiente a la vuelta
                foreach ($nombres as $nombre) {
                    $consultaImagen->bind_param("is", $idProblema, $nombre); //Aqui ponemos is porque espera un int y un string
                    $consultaImagen->execute();
                }
            }

            //Si todo salio correctamente, se ejecuta (y se devuelve ture para utilizarlo en la vista)
            $this->conx->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            // Si falla alguna consulta, deshago todas las inserciones de este alta.
            $this->conx->rollback();
            return false;
        }
    }

    public function eliminar($id)
    {
        $id = (int) $id;
        $borrar = "DELETE FROM problemas WHERE idProblema=$id";

        try {
            if ($this->conx->query($borrar)) {
                return $this->conx->affected_rows === 1 ? true : "El problema no existe.";
            }
            $codigo = $this->conx->errno;
        } catch (mysqli_sql_exception $e) {
            $codigo = $e->getCode();
        }

        if ($codigo == 1451) {
            return "No se puede eliminar el problema porque él o alguna de sus decisiones tiene registros asociados.";
        }

        return "Error al eliminar el problema.";
    }

    /*A el modificar le tenemos que pasar tanto las que queremos quitar
        como las que queremos añadir */

    public function modificar($id, $descripcion, $quitar, $nuevas)
    {
        $this->conx->begin_transaction(); //empezamos la transaccion

        try {
            //hacemos el select para saber si existe el problema que quiero modificar
            $buscar = $this->conx->prepare("SELECT idProblema FROM problemas WHERE idProblema=?");
            $buscar->bind_param("i", $id); //es i porque id es un int
            $buscar->execute();

            if ($buscar->get_result()->num_rows === 0) /*Si cuando ejecutamos la consulta esta nos devuelve 0, cerramos la tranascion con roolbac y devuelvo false */ {
                $this->conx->rollback();
                return false;
            }

            //este troz es para actualizar el problema (la descripcion ) en la tabla problemas
            $modificar = $this->conx->prepare("UPDATE problemas SET descripcion=? WHERE idProblema=?");
            $modificar->bind_param("si", $descripcion, $id);
            $modificar->execute();

            //comprobamos que hay filas es el array de quitar (esto es para saber si hemos seleccioando imagenes en el form)
            if (count($quitar) > 0) {
                $borrar = $this->conx->prepare("DELETE FROM problemas_imagenes WHERE idProblema=? AND imagen=?"); //preparamos la consulta

                foreach ($quitar as $nombre) //recorremos el array de las que queremos quitar
                {
                    $borrar->bind_param("is", $id, $nombre);
                    $borrar->execute();

                    //esto es para saber si el delete de antes ha borrado filas (esperamos 1) si nos devuelve 0
                    //esa iamgen no estaba asociada a ese problema con ese nombre por lo que hacemos rollback y deshacemos el cambio de la descripcion
                    //asi solo quitamos la fila de problemas imagenes
                    if ($borrar->affected_rows !== 1) {
                        $this->conx->rollback();
                        return false;
                    }
                }
            }

            // esto ya es lo mismo que el insertar, ya que el modificar añades o quitas imagenes
            if (count($nuevas) > 0) {
                $insertar = $this->conx->prepare("INSERT INTO problemas_imagenes (idProblema,imagen) VALUES (?,?)");

                foreach ($nuevas as $nombre) {
                    $insertar->bind_param("is", $id, $nombre);
                    $insertar->execute();
                }
            }

            //si llegamos aqui, comfirmamos los cambios en la bd y el controlador recibe true
            $this->conx->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            $this->conx->rollback();
            return false;
        }
    }

    public function cogerId($id)
    {
        $mostrar = "SELECT * FROM problemas WHERE idProblema=$id";
        $resultado = $this->conx->query($mostrar);
        return $resultado->fetch_array();
    }

    /*Funcion par acoger las imagenes de un prpblema (si tiene dos filas en la tabla probelams_imagenes se cogen ahi) */
    public function obtenerImagenes($id)
    {
        $consulta = $this->conx->prepare("SELECT imagen FROM problemas_imagenes WHERE idProblema=?");
        $consulta->bind_param("i", $id);
        $consulta->execute();

        $resultado = $consulta->get_result();//Con get result delvuelvo las filas que ha dado el select (pq esa consulta puede devolver varias)
        $nombres = [];

        while ($fila = $resultado->fetch_assoc()) //leemos uan fila en cada vuelta
        {
            $nombres[] = $fila["imagen"]; //y aqui cogemos el valor de la columna imagne y lo metemos en el array
        }

        return $nombres;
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

?>