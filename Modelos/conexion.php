<?php

    require_once __DIR__.'/../configdb.php';
    class conexion
    {

        protected $conx;

        public function __construct()
        {
            $this->conx=new mysqli(servidor,usuario,contrasenia,bd);
        }
    }
?>