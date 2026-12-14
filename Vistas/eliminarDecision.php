<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar decisión</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <h1>Eliminar decisión</h1>
    <p>¿Quieres eliminar la decisión «<?= htmlspecialchars($resultado['nombre']) ?>»?</p>
    <form method="post" action="index.php?c=CDecision&amp;m=eliminar">
        <input type="hidden" name="id" value="<?= (int) $resultado['idDecision'] ?>">
        <button type="submit">Sí, eliminar</button>
        <a href="index.php?c=CDecision&amp;m=listar">Cancelar</a>
    </form>
</body>
</html>
