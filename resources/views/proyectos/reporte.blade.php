<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Proyectos</title>
    <style>
        body {
        font-family: sans-serif;
        font-size: 10px; /* Tamaño de fuente más pequeño para todo el cuerpo */
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 5px; /* Reducción del espaciado interno */
        text-align: left;
    }
    th {
        background-color: #f2f2f2;
        font-size: 11px; /* Tamaño de fuente ligeramente más grande para encabezados */
    }
    h1, h2 {
        text-align: center;
    }
    .fecha {
        text-align: right;
    }
    </style>
</head>
<body>
    <h1>Gobierno de El Salvador</h1>
    <h2>Técnico Superior Universitario en Desarrollo de Software en Código Abierto, ESIT 2025</h2>
    <p class="fecha">Fecha: {{ date('d/m/Y') }}</p>
    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>NombreProyecto</th>
                <th>fuenteFondos</th>
                <th>MontoPlanificado</th>
                <th>MontoPatrocinado</th>
                <th>MontoFondosPropios</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proyectos as $proyecto)
            <tr>
                <td>{{ $proyecto->id }}</td>
                <td>{{ $proyecto->NombreProyecto }}</td>
                <td>{{ $proyecto->fuenteFondos }}</td>
                <td>${{ number_format($proyecto->MontoPlanificado, 2) }}</td>
                <td>${{ number_format($proyecto->MontoPatrocinado, 2) }}</td>
                <td>${{ number_format($proyecto->MontoFondosPropios, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
