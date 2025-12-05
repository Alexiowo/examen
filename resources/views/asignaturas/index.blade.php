<!DOCTYPE html>
<html>
<head>
    <title>Listado de Asignaturas</title>
</head>
<body>
    <h1>Asignaturas Registradas</h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Nivel</th>
        </tr>

        @foreach($asignaturas as $a)
        <tr>
            <td>{{ $a->id }}</td>
            <td>{{ $a->nombre }}</td>
            <td>{{ $a->nivel }}</td>
        </tr>
        @endforeach
    </table>

</body>
</html>
