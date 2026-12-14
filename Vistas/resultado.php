<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de la operación</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

    <?php

        if($resultado===true)
        {
            echo '<h1>Operación realizada correctamente</h1>';
        }
        elseif(is_string($resultado))
        {
            echo '<h1>'.htmlspecialchars($resultado).'</h1>';
        }
        else
        {
            echo '<h1>Error al realizar la operación</h1>';
        }

    ?>

    <a class="boton" href="index.php?c=CProblemas&m=listar">Volver al listado</a>

</body>
</html>
