<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Nuevo Proyecto</title>
</head>
<body>
    <h1>Crear Nuevo Proyecto</h1>

    <form action="{{ route('proyectos.store') }}" method="POST">
        @csrf
        <div>
            <label for="NombreProyecto">Nombre del Proyecto:</label>
            <input type="text" name="NombreProyecto" required>
        </div>
        <div>
            <label for="fuenteFondos">Fuente de Fondos:</label>
            <input type="text" name="fuenteFondos" required>
        </div>
        <div>
            <label for="MontoPlanificado">Monto Planificado:</label>
            <input type="number" name="MontoPlanificado" step="0.01" required>
        </div>
        <div>
            <label for="MontoPatrocinado">Monto Patrocinado:</label>
            <input type="number" name="MontoPatrocinado" step="0.01" required>
        </div>
        <div>
            <label for="MontoFondosPropios">Monto Fondos Propios:</label>
            <input type="number" name="MontoFondosPropios" step="0.01" required>
        </div>
        <button type="submit">Guardar Proyecto</button>
        <a href="{{ route('proyectos.index') }}">Cancelar</a>
    </form>
</body>
</html>
