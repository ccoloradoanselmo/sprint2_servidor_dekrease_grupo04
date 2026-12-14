<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar problema</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

    <h1>Modificar problema</h1>

    <form method="post" action="index.php?c=CProblemas&m=modificar" enctype="multipart/form-data">

        <?php

            echo '<input type="hidden" name="id" value="'.$resultado["idProblema"].'">';

            echo '<label>Descripción:</label>';

            echo '<textarea name="descp" required>'.$resultado["descripcion"].'</textarea>';

            echo '<p>Marca las imágenes que quieras quitar:</p>';

            foreach($resultado["imagenes"] as $imagen)
            {
                echo '<p>';
                echo '<label>';
                echo '<input type="checkbox" name="quitar[]" value="'.$imagen.'"> ';
                echo '<img src="imagenes/'.$imagen.'" alt="'.$imagen.'" width="100"> ';
                echo $imagen;
                echo '</label>';
                echo '</p>';
            }

            echo '<label for="imagenes">Añadir imágenes nuevas:</label>';
            echo '<input type="file" id="imagenes" name="imagenes[]" multiple accept=".png,.jpg,.jpeg">';

        ?>

        <br>

        <input type="submit" value="Modificar">

    </form>

    <a class="boton" href="index.php?c=CProblemas&m=listar">Volver al listado</a>

</body>
</html>