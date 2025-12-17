<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mostrar</title>
    <style>
        body {
            background-color: #D4E9F7; /* Azul muy suave, similar al color de Cinnamoroll */
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 40px;
        }

        h1 {
            color: #5A9FC8; /* Azul Cinnamoroll */
            font-size: 48px;
            font-weight: 700;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.1);
        }

        .container {
            text-align: center;
            padding: 20px;
            border-radius: 15px;
            background-color: #ffffff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .title {
            font-size: 36px;
            color: #5A9FC8;
            margin-top: 20px;
            text-align: center;
        }

        .sub-title {
            font-size: 28px;
            color: #336B87;
            margin-top: 10px;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: center;
            font-size: 16px;
        }

        th {
            background-color: #5A9FC8;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #E4F1FB;
        }

        tr:nth-child(odd) {
            background-color: #D0E5F1;
        }

        tr:hover {
            background-color: #A6D0E5;
        }

        input[type="submit"] {
            background-color: #5A9FC8;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 18px;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #336B87;
            transform: scale(1.05);
        }

        img {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        footer {
            margin-top: 40px;
            font-size: 14px;
            color: #336B87;
        }

        footer a {
            color: #336B87;
            text-decoration: none;
            font-weight: bold;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <center><img src="cina.png" ALIGN="center" width="300" height="300"></center>

    <h1 class="title">CINNAMOROLL</h1>

    <?php
    $server = "localhost";
    $usuario = "root";
    $contraseña = "";
    $bd = "cinamo";

    $conexion = mysqli_connect($server, $usuario, $contraseña, $bd)
    or die ("Error de conexión");

    $consulta = mysqli_query($conexion, "select * from cina")
    or die ("Error al mostrar los datos");

    echo "<table>";
    echo "<tr>";
    echo "<th>Clave del Producto</th>";
    echo "<th>Nombre</th>";
    echo "<th>Cantidad</th>";
    echo "<th>Presentación</th>";
    echo "<th>Almacén</th>";
    echo "</tr>";

    while ($extraido = mysqli_fetch_array($consulta)) {
        echo "<tr>";
        echo "<td>".$extraido['CLAVE_PROD']."</td>";
        echo "<td>".$extraido['NOMBRE']."</td>";
        echo "<td>".$extraido['CANTIDAD']."</td>";
        echo "<td>".$extraido['PRESENT']."</td>";
        echo "<td>".$extraido['ALMACEN']."</td>";
        echo "</tr>";
    }

    mysqli_close($conexion);
    echo "</table>";
    ?>

    <br><br>
    <form action="index.php">
        <input type="submit" value="Regresar">
    </form>
</div>

</body>
</html>
