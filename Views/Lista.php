<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista - SAWHO</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="logo-container">
        <img src="img/SAWHO.png" alt="Logo SAWHO" class="main-logo">
    </div>

    <h1>Artículos Científicos</h1>
    <h2>Einllel Homez, Samuel Cerquera</h2>
    
    <div style="text-align: left; margin-bottom: 20px;">
        <a href="index.php?accion=nuevo" class="btn">Nuevo Artículo</a>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 12%;">Título</th>
                    <th style="width: 10%;">Autores</th>
                    <th style="width: 5%;">Año</th>
                    <th style="width: 8%;">Lugar</th>
                    <th style="width: 35%;">Resumen</th> <th style="width: 8%;">Fuente</th>
                    <th style="width: 8%;">Palabras Clave</th>
                    <th style="width: 8%;">Cadena</th>
                    <th style="width: 6%;">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($datos as $fila): ?>
                <tr>
                    <td><?php echo $fila->titulo; ?></td>
                    <td><?php echo $fila->autores; ?></td>
                    <td><?php echo $fila->anio; ?></td>
                    <td><?php echo $fila->lugar; ?></td>
                    <td><?php echo $fila->resumen; ?></td>
                    <td><?php echo $fila->fuente; ?></td>
                    <td><?php echo $fila->palabras_clave; ?></td>
                    <td><?php echo $fila->cadena_busqueda; ?></td>
                    <td>
                        <a href="index.php?accion=eliminar&id=<?php echo $fila->id; ?>" class="btn btn-rojo">Borrar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>