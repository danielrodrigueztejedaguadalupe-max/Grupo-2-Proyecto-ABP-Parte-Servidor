<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Preguntas y respuestas</title>
</head>
<body>
    <h1>Preguntas y respuestas</h1>

    <?php if(!empty($datos['etapa'])){ ?>
        <h2>Etapa <?php echo $datos['etapa']['id']; ?>: <?php echo $datos['etapa']['texto_es']; ?></h2>
    <?php } ?>

    <?php if($controlador->mensaje != ''){ ?>
        <p><?php echo $controlador->mensaje; ?></p>
    <?php } else { ?>
        <?php foreach($datos['preguntas'] as $pregunta){ ?>
            <h3><?php echo $pregunta['posicion']; ?>. <?php echo $pregunta['texto_es']; ?></h3>
            <ol>
                <?php foreach($pregunta['respuestas'] as $respuesta){ ?>
                    <li><?php echo $respuesta['texto_es']; ?></li>
                <?php } ?>
            </ol>
        <?php } ?>
    <?php } ?>

    <p><a href="index.php">Volver</a></p>
</body>
</html>
