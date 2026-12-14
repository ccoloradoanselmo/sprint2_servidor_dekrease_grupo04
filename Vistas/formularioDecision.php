<?php
$decision = $resultado['decision'];
$titulo = $decision ? 'Modificar decisión' : 'Añadir decisión';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $titulo ?></title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <h1><?= $titulo ?></h1>
    <?php if (!$resultado['problemas']): ?>
        <p>Primero tienes que <a href="index.php?c=CProblemas&amp;m=listar">crear un problema</a>.</p>
    <?php else: ?>
        <form method="post" action="index.php?c=CDecision&amp;m=guardar">
            <input type="hidden" name="id" value="<?= (int) ($decision['idDecision'] ?? 0) ?>">
            <p>
                <label for="idProblema">Problema</label>
                <select id="idProblema" name="idProblema" required>
                    <option value="">Selecciona un problema</option>
                    <?php foreach ($resultado['problemas'] as $problema): ?>
                        <option value="<?= (int) $problema['idProblema'] ?>"
                            <?= ($decision['idProblema'] ?? '') == $problema['idProblema'] ? 'selected' : '' ?>>
                            <?= (int) $problema['idProblema'] ?> - <?= htmlspecialchars($problema['descripcion']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($decision['nombre'] ?? '') ?>" required>
            </p>
            <p>
                <label for="puntos">Puntos</label>
                <input type="number" id="puntos" name="puntos" value="<?= (int) ($decision['puntos'] ?? 0) ?>" required>
            </p>
            <p>
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" required><?= htmlspecialchars($decision['descripcion'] ?? '') ?></textarea>
            </p>
            <button type="submit">Guardar</button>
        </form>
    <?php endif; ?>
    <a href="index.php?c=CDecision&amp;m=listar">Volver al listado</a>
</body>
</html>
