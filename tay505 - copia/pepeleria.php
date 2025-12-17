<HTML>
<HEAD>
<TITLE>PAPELERIA</TITLE>
</HEAD>

<BODY BACKGROUND="geo2.jpg" MARGINWIDTH="400" MARGINHEIGHT="100">
<CENTER>

<FONT COLOR="BLUE"> <H1>CALCULAR</H1></FONT>
<FONT COLOR="BLUE"> <H1>COMPRAS</H1></FONT>
<BR><BR>
</CENTER>

<font color="BLACK" size="5">
<?php

function GOMA ($precio, $cantidad)
{
$calcular=($precio*$cantidad);
return $calcular;
}
?>

</font>
<font color="red" size="5">
<?php
echo "<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<";
echo "<br> <br><br>";
?>
</font>

<font color="black" size="5">
<img src="P1.PNG" width="100" height="100" align="right"/>
<?php
echo "<b>GOMA</b><br><br>";
echo "La cantidad es: 5 <br>";
echo "La marca es: factis softer <br>";
echo "El precio es: 15 <br>";
echo "El costo total es:75";
echo"", GOMA(5,15), "<br>";
?>
</font>

<font color="BLACK" size="5">
<?php

echo "<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<";
echo "<br> <br><br>";
?>
</font>

<font color="BLACK" size="5">
<?php

function Lapiz ($precio, $cantidad)
{
$calcular=($precio*$cantidad);
return $calcular;
}
?>

</font>

<font color="red" size="5">
<?php
echo "<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<";
echo "<br> <br><br>";
?>
</font>

<font color="black" size="5">
<img src="P1.PNG" width="100" height="100" align="right"/>
<?php
echo "<b>Lapiz</b><br><br>";
echo "La cantidad es: 10 <br>";
echo "La marca es: mapita <br>";
echo "El precio es: 6 <br>";
echo "El costo total es:";
echo"", Lapiz(5,15), "<br>";
?>
</font>

<font color="BLACK" size="5">
<?php

function CUADERNO ($precio, $cantidad)
{
$calcular=($precio*$cantidad);
return $calcular;
}
?>

</font>
<font color="red" size="5">
<?php
echo "<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<";
echo "<br> <br><br>";
?>
</font>

<font color="black" size="5">
<img src="P1.PNG" width="100" height="100" align="right"/>
<?php
echo "<b>CUADERNO</b><br><br>";
echo "La cantidad es: 2 <br>";
echo "La marca es: scribe <br>";
echo "El precio es: $80 <br>";
echo "El costo total es:";
echo"", CUADERNO(2,80), "<br>";
?>
<font color="BLACK" size="5">
<?php

function FOLDER ($precio, $cantidad)
{
$calcular=($precio*$cantidad);
return $calcular;
}
?>

</font>
<font color="red" size="5">
<?php
echo "<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<";
echo "<br> <br><br>";
?>
</font>

<font color="black" size="5">
<img src="P1.PNG" width="100" height="100" align="right"/>
<?php
echo "<b>Folder</b><br><br>";
echo "La cantidad es: 9 <br>";
echo "La marca es: Made <br>";
echo "El precio es: 10 <br>";
echo "El costo total es:";
echo"", FOLDER(9,10), "<br>";
?>
</font>
</CENTER>
</BODY>
</HTML>

