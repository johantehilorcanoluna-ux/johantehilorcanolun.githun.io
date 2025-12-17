<html>
<head>
<title>local 70 </title>
</head>

<body text="white" bgcolor="#151b52" marginheight=40 marginwidth=300 >
<center>
<h1>centro comercial "quatro ziete"</h1><br>
<font color="blue"><h1> local 70 </h1></font><br>
</center>

<form action="insertar.php" method="post"><br>
<font size=4><label>clave del producto: </label>
<input type="text" name="clave_prod" size=6><br>

<font size=4><label>nombre del producto: </label>
<input type="text" name="nombre_prod" size=15><br><br>

<font size=4><label> cantidad: </label>
<input type="text" name="cantidad" size=4><br><br>

<font size=4><label>presentación: </label><br>
<input type="radio" name="present" value="chico"> chico
<input type="radio" name="present" value="grande"> grande <br><br>

<font size=4><label> almacen: </label>
<select name="almacen">
<option name="superior"> piso a
<option name="inferior"> piso b
</select><br><br><br>

<input type="submit" value="insertar" name="btninsertar" style="background-color:green;color:white;">
<input type="reset" value="limpiar formulario" name="btnborrar" style="background-color:green;color:white;">
</form><br><br>

</div>
<form action="eliminar.php" method="post">
<font size=4><label> teclea la clave del producto:</label>
<input type="text" name="clave_prod" size=6>
<input type="submit" value="eliminar" name="btneliminar" style="background-color:blue;color:white;">
</div><br>

<form action="mostrar.php">
<input type="submit" value="mostrar registros" name="btnmostrar" style="background-color:brown;color:white;">
</form><br>

<form action="actualizacion.php">
<input type="submit" value="actualizar registros" style="background-color:orange;color:white;">
</form>

</font>
</body>
</html>