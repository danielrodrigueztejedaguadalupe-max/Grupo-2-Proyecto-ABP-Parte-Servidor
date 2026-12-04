<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Juego del Dado</title>
</head>
<body>
    <h1>Juego del Dado</h1>

    <h2>F1.1 Traer estados</h2>
    <a href="index.php?accion=traerEstados">Ver estados</a>

    <h2>F1.2 Preguntas y respuestas</h2>
    <form action="index.php" method="get">
        <input type="hidden" name="accion" value="preguntasRespuestas">
        <label for="idEtapa">Etapa:</label>
        <select name="idEtapa" id="idEtapa">
            <?php foreach($datos as $etapa){ ?>
                <option value="<?php echo $etapa['id']; ?>"><?php echo $etapa['texto_es']; ?></option>
            <?php } ?>
        </select>
        <input type="submit" value="Ver preguntas">
    </form>
</body>
</html>
