<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar</title>
    <style>
        body {
            background-color: #B8D6F4; /* Azul suave, como el color de Cinnamoroll */
            color: #333;
            font-family: 'Arial', sans-serif;
            margin: 40px;
        }

        h1 {
            color: #5A9FC8; /* Azul Cinnamoroll */
            font-size: 48px;
            font-weight: 700;
            text-align: center;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.1);
        }

        .content {
            text-align: center;
            padding: 30px;
            border-radius: 15px;
            background-color: #FFFFFF;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 20px auto;
        }

        .title {
            color: #5A9FC8;
            font-size: 36px;
            margin-bottom: 20px;
        }

        .message {
            font-size: 20px;
            color: #336B87; /* Color suave pero contrastante */
            margin: 20px 0;
        }

        .button {
            background-color: #5A9FC8;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .button:hover {
            background-color: #336B87;
            transform: scale(1.05);
        }

        footer {
            margin-top: 30px;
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

<div class="content">
    <h1>CINNAMOROLL</h1>
            <center><img src="cina.png" ALIGN="center" width="300" height="300"></center>


    
    <?php
    $server = "localhost"; 
    $usuario = "root"; 
    $contraseña = ""; 
    $bd="cinamo"; 
    $conexion = mysqli_connect($server, $usuario, $contraseña, $bd) or die ("Error de conexión"); 
    
    $CLAVE_PROD = $_POST['CLAVE_PROD']; 
    $NOMBRE = $_POST['NOMBRE']; 
    $CANTIDAD = $_POST['CANTIDAD']; 
    $PRESENT = $_POST['PRESENT']; 
    $ALMACEN = $_POST['ALMACEN']; 
    
    mysqli_query($conexion, "UPDATE cina SET NOMBRE='$NOMBRE', CANTIDAD='$CANTIDAD', PRESENT='$PRESENT', ALMACEN='$ALMACEN' WHERE CLAVE_PROD='$CLAVE_PROD'") or die ("Error al actualizar"); 
    
    mysqli_close($conexion); 

    echo "<div class='message'>________________________________________________________</div>";
    echo "<div class='message'>Datos actualizados correctamente</div>";
    echo "<div class='message'>______________________________________________________</div>";
    ?>

    <form action="index.php">
        <input type="submit" value="REGRESAR" class="button">
    </form>
</div>


</body>
</html>
