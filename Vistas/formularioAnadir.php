<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Añadir problema</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

    <h1>Añadir problema</h1>

    <form method="post" action="../index.php?c=CProblemas&m=insertar" enctype="multipart/form-data">

    <label>Descripción del problema:</label>
    <textarea name="descp" required></textarea>
    <br>
    <br>
    <br>

    <label>Imágenes del problema:</label>
    <input type="file" name="imagenes[]" multiple accept="image/*">
    <br>
    <br>
    <br>

    <input class="boton btn-primario" type="submit" value="Añadir problema">

    </form>

    <!-- el multiple permite seleccionar varios a la vez y las enivas en un array-->
     <br>

    <a class="boton" href="../index.php?c=CProblemas&amp;m=listar">Volver al listado</a>

</body>
</html>
