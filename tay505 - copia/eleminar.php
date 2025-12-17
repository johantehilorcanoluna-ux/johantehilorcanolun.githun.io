<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar</title>

    <style>
        /* Fondo general */
        body {
            background-color: #B8D6F4; /* Azul pastel Cinnamoroll */
            color: #ffffff;
            font-family: 'Arial', sans-serif;
            margin: 40px;
            text-align: center;
        }

        /* Título principal */
        h1 {
            font-size: 40px;
            color: #5A9FC8;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.1);
        }

        /* Subtítulo */
        .subtitle {
            font-size: 28px;
            color: #336B87;
            margin-bottom: 20px;
        }

        /* Contenedor del mensaje */
        .box {
            background-color: #F2E1C1; /* Beige pastel */
            width: 60%;
            margin: auto;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0px 6px 15px rgba(0,0,0,0.15);
            font-size: 18px;
            color: #336B87;
        }

        /* Línea decorativa */
        .linea {
            color: #5A9FC8;
            margin: 15px 0;
            font-weight: bold;
        }

        /* Botón */
        input[type="submit"] {
            background-color: #5A9FC8; 
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            transition: 0.3s ease-in-out;
            margin-top: 25px;
        }

        /* Hover del botón */
        input[type="submit"]:hover {
            background-color: #336B87;
            transform: scale(1.05);
        }

        /* Fondo decorativo */
        .fondo {
            background: linear-gradient(135deg, #B8D6F4 20%, #F8D0C1 80%);
            padding: 40px 0;
            border-radius: 20px;
        }

    </style>
</head>
<body>

<div class="fondo">
	<center><img src="cina.png" ALIGN="center" width="300" height="300"></center>
    <h1>CINNAMOROLL</h1>

    <div class="box">

        <?php 
        $server = "localhost"; 
        $usuario = "root"; 
        $contraseña = ""; 
        $bd="cinamo"; 
        
        $conexion = mysqli_connect($server, $usuario, $contraseña, $bd) 
        or die ("Error de conexión"); 

        $CLAVE_PROD = $_POST['CLAVE_PROD']; 

        mysqli_query($conexion, "DELETE FROM cina WHERE CLAVE_PROD='$CLAVE_PROD'")
        or die("Error al eliminar los datos"); 
        
        mysqli_close($conexion); 

        echo "<p class='linea'>______________________________________________________________</p>"; 
        echo "<p>Datos eliminados correctamente</p>"; 
        echo "<p class='linea'>______________________________________________________________</p>";
        ?>

        <form action="index.php">
            <input type="submit" value="REGRESAR">
        </form>

    </div>
</div>

</body>
</html>
