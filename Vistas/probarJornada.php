<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba de carga de jornada</title>
</head>
<body>
    <h1>Prueba de carga de jornada</h1>
    <?php if (isset($resultado['error'])): ?>
        <p><?= htmlspecialchars($resultado['error']) ?></p>
    <?php else: ?>
        <h2>Partida</h2>
        <?php foreach ($resultado['partida'] as $campo => $valor): ?>
            <p><?= htmlspecialchars($campo) ?>: <?= htmlspecialchars((string) $valor) ?></p>
        <?php endforeach; ?>

        <?php if (!$resultado['problemas']): ?>
            <p>No hay problemas disponibles.</p>
        <?php endif; ?>
        <?php foreach ($resultado['problemas'] as $problema): ?>
            <h2>Problema <?= (int) $problema['idProblema'] ?></h2>
            <p><?= htmlspecialchars($problema['descripcion']) ?></p>
            <?php foreach ($problema['imagenes'] as $imagen): ?>
                <img src="imagenes/<?= rawurlencode($imagen) ?>" alt="<?= htmlspecialchars($imagen) ?>">
            <?php endforeach; ?>
            <h3>Decisiones</h3>
            <?php if (!$problema['decisiones']): ?>
                <p>No hay decisiones para este problema.</p>
            <?php endif; ?>
            <?php foreach ($problema['decisiones'] as $decision): ?>
                <p><?= (int) $decision['idDecision'] ?>.
                    <?= htmlspecialchars($decision['nombre']) ?>:
                    <?= htmlspecialchars($decision['descripcion'] ?? '') ?></p>
            <?php endforeach; ?>
        <?php endforeach; ?>
    <?php endif; ?>
    <a href="index.php">Volver al inicio</a>
</body>
</html>
