<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar problema</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

    <h1>Confirmar eliminación</h1>

    <?php

        echo '<p>Problema:'.$resultado["idProblema"].'</p>';
        echo '<p>Descripción:'.$resultado["descripcion"].'</p>';
    ?>

    <p>¿Estás seguro de que quieres eliminar este problema?</p>

    <form method="post" action="index.php?c=CProblemas&m=eliminar">

        <?php
            echo '<input type="hidden" name="id" value="'.$resultado["idProblema"].'">';
        ?>

        <input class="boton btn-eliminar" type="submit" value="Sí, eliminar">

        <a class="boton" href="/DKREASE/index.php?c=CProblemas&m=listar">Volver al listado</a>

    </form>

</body>
</html>