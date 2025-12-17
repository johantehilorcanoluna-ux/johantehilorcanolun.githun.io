<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertar</title>
    <style>
        /* Fondo general */
        body {
            background-color: #B8D6F4; /* Azul pastel claro */
            color: #FFFFFF; /* Blanco */
            font-family: 'Arial', sans-serif;
            margin: 40px;
            text-align: center;
        }

        /* Título principal */
        h1 {
            font-size: 48px;
            color: #5A9FC8; /* Azul Cinnamoroll */
            font-weight: bold;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1); /* Sombra suave para darle un toque tierno */
        }

        /* Subtítulo */
        .subtitle {
            font-size: 28px;
            color: #336B87; /* Azul más oscuro */
            margin-top: 10px;
        }

        /* Caja del formulario */
        .form-container {
            background-color: #F2E1C1; /* Beige claro */
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-top: 40px;
            width: 60%;
            margin-left: auto;
            margin-right: auto;
        }

        /* Campos de entrada */
        input[type="text"], input[type="number"], select {
            background-color: #F8D0C1; /* Rosa pastel */
            border: 1px solid #5A9FC8; /* Borde azul Cinnamoroll */
            border-radius: 10px;
            padding: 12px;
            font-size: 16px;
            color: #333;
            margin: 10px 0;
            width: 80%;
            max-width: 400px;
            transition: 0.3s ease-in-out;
        }

        /* Hover en campos de entrada */
        input[type="text"]:hover, input[type="number"]:hover, select:hover {
            border-color: #336B87; /* Azul más oscuro */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Estilo del botón de envío */
        input[type="submit"] {
            background-color: #5A9FC8; /* Azul Cinnamoroll */
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            transition: 0.3s ease-in-out;
            margin-top: 20px;
        }

        /* Hover del botón de envío */
        input[type="submit"]:hover {
            background-color: #336B87; /* Azul oscuro */
            transform: scale(1.05); /* Agranda el botón al pasar el ratón */
        }

        /* Pie de página */
        .footer {
            font-size: 14px;
            color: #336B87; /* Azul oscuro */
            margin-top: 30px;
        }

        /* Fondo animado */
        .background {
            background: linear-gradient(135deg, #B8D6F4 20%, #F8D0C1 80%);
            padding: 40px 0;
            border-radius: 25px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<!-- Fondo con gradiente suave -->
<div class="background">
    <center><img src="cina.png" ALIGN="center" width="300" height="300"></center>
    <p class="subtitle">¡Bienvenido al panel de inserción de productos!</p>

    <!-- Contenedor para el formulario -->
    <div class="form-container">

        <?php 
        $server = "localhost"; 
        $usuario = "root"; 
        $contraseña = ""; 
        $bd = "cinamo"; 

        $conexion = mysqli_connect($server, $usuario, $contraseña, $bd) or die("Error de conexión");

        $CLAVE_PROD = $_POST['CLAVE_PROD']; 
        $NOMBRE = $_POST['NOMBRE']; 
        $CANTIDAD = $_POST['CANTIDAD']; 
        $PRESENT = $_POST['PRESENT']; 
        $ALMACEN = $_POST['ALMACEN']; 

        $insertar = "INSERT INTO cina VALUES ('$CLAVE_PROD', '$NOMBRE', '$CANTIDAD', '$PRESENT', '$ALMACEN')"; 

        $resultado = mysqli_query($conexion, $insertar) or die("Error al insertar el registro"); 

        mysqli_close($conexion); 

        echo "<div class='footer'>______________________________________________________________<br><br>"; 
        echo "Datos insertados correctamente <br><br>"; 
        echo "________________________________________________________________<br><br>"; 
        echo "</div>";
        ?>

        <!-- Botón para regresar -->
        <form action="index.php">
            <input type="submit" value="REGRESAR">
        </form>

    </div>
</div>

</body>
</html>
