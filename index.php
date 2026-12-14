<?php

    if (!isset($_GET['m'], $_GET['c']) || $_GET['m'] === '' || $_GET['c'] === '')
        {
            include __DIR__.'/Vistas/inicio.php';
        }
    else
        {
            $metodo=$_GET['m'];
            $controlador=$_GET['c'];

            require_once __DIR__.'/Controladores/'.$controlador.'.php';

            $c= new $controlador();

            $resultado=$c->$metodo();

            include __DIR__.'/Vistas/'.$c->vista;
        }







?>
