<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo - SAWHO</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="logo-container">
        <img src="img/SAWHO.png" alt="Logo SAWHO" class="main-logo">
    </div>

    <h1>Registrar Nuevo Artículo</h1>
    
    <form action="index.php?accion=guardar" method="POST" style="max-width: 600px; margin: 0 auto;">
        
        <label>Título:</label>
        <input type="text" name="titulo" required>
        
        <label>Autores:</label>
        <input type="text" name="autores" required>

        <label>Año:</label>
        <input type="number" name="anio" required>

        <label>Lugar / Ciudad:</label>
        <input type="text" name="lugar" required>

        <label>Fuente / Base de Datos:</label>
        <input type="text" name="fuente" required >

        <label>Palabras Clave:</label>
        <input type="text" name="palabras_clave" required>

        <label>Cadena de Búsqueda:</label>
        <input type="text" name="cadena_busqueda" required>

        <label>Resumen:</label>
        <textarea name="resumen" rows="6"></textarea>

        <div class="form-actions">
            <button type="submit" class="btn">Guardar</button>
            <a href="index.php" class="btn btn-rojo">Cancelar</a>
        </div>
    </form>
</body>
</html>