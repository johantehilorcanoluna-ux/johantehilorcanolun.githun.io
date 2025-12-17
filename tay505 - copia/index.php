<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAPELEIA CINNAMORLL</title>
    <style>
        body {
            background-color: #d7e8ff; /* Fondo pastel celeste, inspirado en Cinnamoroll */
            font-family: 'Arial', sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
        }
        
        h1 {
            color: #5299d1; /* Azul suave */
            font-size: 36px;
            text-align: center;
        }

        h2 {
            color: #f3c8d7; /* Rosa pastel suave */
        }

        .form-container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            border: 2px solid #f3c8d7;
        }

        .form-container table {
            width: 100%;
            border-collapse: collapse;
        }

        .form-container td, .form-container th {
            padding: 8px;
            text-align: left;
        }

        .form-container th {
            background-color: #5299d1;
            color: white;
        }

        .form-container td {
            background-color: #f7f7f7;
        }

        .input-field {
            padding: 8px;
            font-size: 16px;
            width: 100%;
            border: 1px solid #d1d1d1;
            border-radius: 5px;
        }

        .input-field:focus {
            border-color: #5299d1;
            outline: none;
        }

        .button {
            padding: 12px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            color: white;
            background-color: #5299d1;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .button:hover {
            background-color: #4177b0;
        }

        .button-delete {
            background-color: #f3c8d7;
        }

        .button-delete:hover {
            background-color: #ec9fb5;
        }

        .button-show, .button-update {
            background-color: #8e6fc7;
        }

        .button-show:hover, .button-update:hover {
            background-color: #7b5ba8;
        }

        label {
            font-size: 18px;
            margin-bottom: 6px;
        }

        .form-group {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <center><img src="cina.png" ALIGN="center" width="300" height="300"></center>
        <form action="insertar.php" method="post">
            <table>
                <tr>
                    <th colspan="2">Agregar Producto</th>
                </tr>
                <tr>
                    <td><label for="CLAVE_PROD">CLAVE DE PRODUCTO:</label></td>
                    <td><input type="text" name="CLAVE_PROD" size="6" class="input-field" required></td>
                </tr>
                <tr>
                    <td><label for="NOMBRE">NOMBRE DEL PRODUCTO:</label></td>
                    <td><input type="text" name="NOMBRE" size="15" class="input-field" required></td>
                </tr>
                <tr>
                    <td><label for="CANTIDAD">CANTIDAD:</label></td>
                    <td><input type="text" name="CANTIDAD" size="4" class="input-field" required></td>
                </tr>
                <tr>
                    <td><label>PRESENTACION:</label></td>
                    <td>
                        <input type="radio" name="PRESENT" value="Chico" required> Chico
                        <input type="radio" name="PRESENT" value="Mediano" required> Mediano
                        <input type="radio" name="PRESENT" value="Grande" required> Grande
                    </td>
                </tr>
                <tr>
                    <td><label for="ALMACEN">ALMACEN:</label></td>
                    <td>
                        <select name="ALMACEN" class="input-field">
                            <option value="Superior">Piso A</option>
                            <option value="Inferior">Piso B</option>
                        </select>
                    </td>
                </tr>


            </table>
            <div style="text-align:center; margin-top: 20px;">
                <input type="submit" value="AGREGAR AL CARRITO" class="button">
            </div>
        </form>

        <br>

        <form action="eleminar.php" method="post">
            <div class="form-group">
                <label for="CLAVE_PROD">Teclee la CLAVE DEL PRODUCTO para eliminar:</label><br>
                <input type="text" name="CLAVE_PROD" size="6" class="input-field" required>
            </div>
            <div style="text-align:center;">
                <input type="submit" value="ELIMINAR" class="button button-delete">
            </div>
        </form>

        <br>

        <form action="mostrar.php" method="get" style="text-align:center;">
            <input type="submit" value="MOSTRAR TUS PRODUCTOS" class="button button-show">
        </form>

        <br>

        <form action="actualizacion.php" method="get" style="text-align:center;">
            <input type="submit" value="ACTUALIZAR REGISTROS" class="button button-update">

             <form action="actualizacion.php" method="get" style="text-align:center;">


 
            </div>



        </form>
    </div>



</body>
</html>
