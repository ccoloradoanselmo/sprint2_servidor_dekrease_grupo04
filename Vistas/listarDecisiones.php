<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Decisiones</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <h1>Decisiones</h1>
    <a href="index.php?c=CDecision&m=formulario">Añadir decisión</a>
    <a href="index.php?c=CProblemas&m=listar">Ver problemas</a>
    <?php if ($c->mensaje): ?>
        <p><?= htmlspecialchars($c->mensaje) ?></p>
    <?php endif; ?>
    <?php if (!$resultado): ?>
        <p>No hay decisiones.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>ID del problema</th>
                <th>Nombre</th>
                <th>Puntos</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($resultado as $fila): ?>
                <tr>
                    <td><?= (int) $fila['idDecision'] ?></td>
                    <td><?= (int) $fila['idProblema'] ?></td>
                    <td><?= htmlspecialchars($fila['nombre']) ?></td>
                    <td><?= (int) $fila['puntos'] ?></td>
                    <td><?= htmlspecialchars($fila['descripcion'] ?? '') ?></td>
                    <td>
                        <form action="index.php" method="get">
                            <input type="hidden" name="c" value="CDecision">
                            <input type="hidden" name="id" value="<?= (int) $fila['idDecision'] ?>">
                            <button name="m" value="formulario">Modificar</button>
                            <button name="m" value="confirmarBorrado">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
