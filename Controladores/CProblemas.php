<?php

require_once __DIR__.'/../Modelos/MProblemas.php';

class CProblemas extends conexion
{
    public $vista;


    public function listar()
    {   
        $problemas= new problemas();

        $resultado=$problemas->listar();

        $this->vista="listarProblemas.php";

        return $resultado;

    }

    private function validarImagenes($imagenes)
    {
        $pesoMaximo=5*1024*1024; /*Este peso son 5mib */
        $extensiones=["png","jpg","jpeg"]; /*Esto es un array que guarda lso tipos de extensiones que puedes enviar (son todas las relacionadas con imagenes) */

        foreach($imagenes["name"] as $posicion=>$nombre) /*Recorremoes el array imagens, como es bidimensional cogemso el campo name
                                                           y por cada nombre de la lista guardamos la posicion en $posicion y el valor en $nombre */
        {
            $error=$imagenes["error"][$posicion];/*Uso la misma posicion para comprobar como ha ido l asubida de esta imagen */

            /*Si el selector esta vacio no hay ninguna imagen que cargar */
            if($error!==UPLOAD_ERR_NO_FILE)
            {
                /*Si hubo un problema,termina la funcion */
                if($error!==UPLOAD_ERR_OK)
                {
                    return false;
                }

                /*Ahora obtnego el peso de la imagen de esta posicion */
                $peso=$imagenes["size"][$posicion];

                /*Si la imagen que recogemos es mayor al peso que pusimos al principio, termina la funcion */
                if($peso>$pesoMaximo)
                {
                    return false;
                }

                /*Con esto se saca la extension de lnombre por ejemplo, imagen.pngo se saca png */
                $extension=pathinfo($nombre,PATHINFO_EXTENSION);

                /*Al empezar con cada imagen, no sabemos si esta correcta o no */
                $permitida=false;

                /*Comparo la extension de esta imagen con cada extension permitida. */
                foreach($extensiones as $extensionPermitida)
                {
                    if($extension===$extensionPermitida)
                    {
                        $permitida=true;
                    }
                }

                /*Una vez probadas todas, rechazo el envio si ninguna coincidio */
                if(!$permitida)
                {
                    return false;
                }
            }
        }

        return true;
    }

    public function insertar()
    {
        $carpeta=__DIR__."/../imagenes/"; //guardamos la ruta donde se van a guarda, ahora en local por ahora
        $nombres=[];
        $resultado=false;

        try /*Primero lo envuelvo en un try para si me salta un error que retorne false y me rediriga a resultado.php  */
        {
            if(!isset($_POST["descp"])) /*Aunque lo de no dejar el campo vacio se pueda controlar en el modelo, esto es para controlar 
                                                    el peso total del envio php (que son 40mib pq es lo que tengo puesto en el xamp) ya que si se supera
                                                    esto el post de descirpcion se queda vacio */
            {
                return false;
            }

            $descripcion=$_POST["descp"];

            if(isset($_FILES["imagenes"])) /* Esto comprueba si php ha recibido el campo de archivos */
            {
                $imagenes=$_FILES["imagenes"]; /*Metes lso archivos en un array */

                $validas=$this->validarImagenes($imagenes);

                if(!$validas)
                {
                    return false;
                }

                $guardadas=$this->guardarImagenes($imagenes,$carpeta,$nombres);

                if(!$guardadas)
                {
                    return false;
                }
            }

            /*Ya cuando se hace todo se añadiria (todavia no tengo el insertar de las imagenes pero se pasaria el array y se haria un tranasicion) */

            $problemas=new problemas();
            $resultado=$problemas->insertar($descripcion,$nombres);

            return $resultado;
        }
        finally
        {
            if($resultado===false)
            {
                foreach($nombres as $nombre)
                {
                    unlink($carpeta.$nombre);
                }
            }

            $this->vista="resultado.php"; /*Si ha obtneido un flase durante la funcion se setea esta vista para ver los fallos */
        }
    }

    private function guardarImagenes($imagenes,$carpeta,&$nombres)
    {
        foreach($imagenes["name"] as $posicion=>$nombre)/*Recorremoes el array imagens, como es bidimensional cogemso el campo name
                                                           y por cada nombre de la lista guardamos la posicion en $posicion y el valor en $nombre, como hice en validar */
        {
            if($imagenes["error"][$posicion]===UPLOAD_ERR_OK) //Si esta imagen llega bien, la guardo
            {
                $nombre=basename($nombre); //Aqui me quedo solo con el nombre del archivo por ejemplo justicia.png
                $origen=$imagenes["tmp_name"][$posicion]; //Ahora con la posicion en la que estamos bsuco donde ha dejado php la imagen de manera temporal
                $destino=$carpeta.$nombre; //ahora uno la carptea con el nombre para saber donde esta el archivo (la carpeta se la pasamos por parametro)

                
                $archivo=@fopen($destino,"x"); //esto es como ficheros de c, con el modo x creo un archivo vacio y reservo ese nombre si el archivo no existe o 
                                                //o deja crearlo fopen devuelve false


                if($archivo===false)
                {
                    return false;
                }

                fclose($archivo); //cerramos el archivo
                $nombres[]=$nombre; //pongo el nombre en el array para que el controlador sepa que archivos he creado

                //Finalmente con el move upload muevo la imagen temporal al destino que he reservado y si falla devuelve false
                if(!move_uploaded_file($origen,$destino))
                {
                    return false;
                }
            }
        }

        return true;
    }

    public function formularioM()
    {
        $id=$_GET["id"];

        $problema=new problemas();

        $resultado=$problema->cogerId($id);
        $resultado["imagenes"]=$problema->obtenerImagenes($id); //Para modificar necesitamos tanto la descripcion como las imagenes
                                                                //por eso llamamos a la funcion de obtener imagens

        $this->vista="FModificar.php";

        return $resultado;
    }

    public function formularioB()
    {
        $id=$_GET["id"];

        $problema=new problemas();
        $resultado=$problema->cogerId($id);

        $this->vista="VistaB.php";

        return $resultado;
    }

   public function eliminar()
    {
        $id=$_POST["id"]; //cogemos el id del problema de la fila que hemos seleccionado en listar
        $problema=new problemas();

        //Aqui utilizo la funcion de obtnerimagenes para guardar el nombre antes de que el borrado en cascada borre la fila
        $nombres=$problema->obtenerImagenes($id);

        //Borro el problema en la base de datos
        $resultado=$problema->eliminar($id);

        //si se ha borrado en la bd, se borran en la carpeta. Esto nos permite controlar que si el borrado en la base de datos
        //sale mal no se borre el archivo 
        if($resultado===true)
        {
            $carpeta=__DIR__."/../imagenes/";

            foreach($nombres as $nombre)
            {
                $ruta=$carpeta.basename($nombre);//cogemos el nombre de la imagen

                if(file_exists($ruta)) //comprobamos que existe ese archivo en la carpeta
                {
                    if(!unlink($ruta)) //esto borra el archivo de la carpeta por eso necesitamos $ruta para dar la ruta completa
                    {
                        $resultado="El problema se ha borrado, pero ha quedado alguna imagen en la carpeta.";
                    }
                }
            }
        }

        $this->vista="resultado.php";
        return $resultado;
    }

    public function modificar()
    {
        $carpeta=__DIR__."/../imagenes/";
        $nuevas=[]; //array que guarda los archivos que subo nuevos en la modificacion
        $quitar=[]; //guarda los archivos que voy a quitar en la modificacion
        $guardado=false; //empieza en false pq la bd no ha confirmado el cambio

        try
        {
            if(!isset($_POST["id"]) && !isset($_POST["descp"]))
            {
                return false; //comprobamos que han llegado tanto el id como la desc
                                //si alguno de los dos no llego se retorna false
            }

            $id=$_POST["id"];
            $descripcion=$_POST["descp"];

           /*Ahora vamos a ver las iamgenes que queremos quitar ya que en el checbox de la vista 
                se lama quitar[] que contiene el nombre de la imagne que seleccionaste
                Si no seleccione ninguna, se salta el if y quitar se queda vacio */
            if(isset($_POST["quitar"]))
            {
                $quitar=$_POST["quitar"];

                if(!is_array($quitar)) //comprobamos que hemos recibido una lista (array)
                {
                    return false;
                }

                foreach($quitar as $nombre) //recorremos el array de quitar 
                {
                    if(!is_string($nombre) || basename($nombre)!==$nombre)
                    {
                        return false; //Aqui se comprueba que lo que este en el array sea un string
                                        // y que si al quedarme con el nombre cambia el valor de este
                                        // he recibido una ruta
                    }
                }
            }

            
            if(isset($_FILES["imagenes"])) //si se han enviado imagnes, entra
            {
                $imagenes=$_FILES["imagenes"]; //las guardamos

                if(!$this->validarImagenes($imagenes)) //llamamos a validar para lo de la extension y el tamanio
                {
                    return false;
                }

                if(!$this->guardarImagenes($imagenes,$carpeta,$nuevas)) //llamamos a guardar imagenes y le pasamos las nuevas
                {
                    return false;
                }

                //estas dos funciones retornararn false si algo ha pasado en las que hemos llamado
            }

            $problema=new problemas();
            $guardado=$problema->modificar($id,$descripcion,$quitar,$nuevas);

            //la variable guardado es para saber si la bd confirmo la transaccion
            if(!$guardado)
            {
                return false; //si ha pasado algo se retorna false
            }

    
            $resultado=true;

            // esto es para borrar las imagenes de la carpeta correspondiente
            foreach($quitar as $nombre)
            {
                $ruta=$carpeta.$nombre;

                if(file_exists($ruta) && !unlink($ruta)) //esto es si el archivo existe y falla el intento de borrarlo
                                                            //devolvemos u nmensaje
                {
                    $resultado="El problema se ha modificado, pero ha quedado una imagen en la carpeta.";
                }
            }

            return $resultado;
        }
        finally
        {
            //si la bd de datos no confirmo, se retiran los archivos nuevos de este intento para conservar los de antes
            if(!$guardado)
            {
                foreach($nuevas as $nombre)
                {
                    unlink($carpeta.$nombre);
                }
            }

            $this->vista="resultado.php";
        }
    }
}
?>