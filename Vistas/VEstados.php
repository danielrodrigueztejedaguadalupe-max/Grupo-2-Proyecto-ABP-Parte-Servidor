<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estados</title>
</head>
<body>
    <h1>Estados</h1>

    <?php if($controlador->mensaje != ''){ ?>
        <p><?php echo $controlador->mensaje; ?></p>
    <?php } else { ?>
        <table border="1">
            <tr>
                <th>Id</th>
                <th>Código</th>
                <th>Categoría</th>
            </tr>
            <?php foreach($datos as $estado){ ?>
                <tr>
                    <td><?php echo $estado['id']; ?></td>
                    <td><?php echo $estado['codigo']; ?></td>
                    <td><?php echo $estado['categoria']; ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>

    <p><a href="index.php">Volver</a></p>
</body>
</html>
