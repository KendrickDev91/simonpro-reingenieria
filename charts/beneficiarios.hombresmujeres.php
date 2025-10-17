<?php

$str_path_inc = "../";
include '../lib/mysql/mysql.php';
$dbx = new MySQL ( );
$dby = new MySQL ( );

if (isset ( $_GET ['pc'] ))
	$pro_cod = $_GET ['pc'];
else
	$msg_error .= "<br>Codigo de proyecto no valido.";

if ($dbx->get ( "SELECT * FROM proyecto WHERE pro_cod=$pro_cod" ))
	$nombre = $dbx->field ( 'pro_nom' );
else
	$msg_error .= "<br>No se pudo obtener el nombre del proyecto.";

if (isset ( $_GET ['ani'] ))
	$ani = $_GET ['ani'];
else
	$msg_error .= "<br>Animacion invalida.";

include ("includes/FusionCharts.php");
?>
<HTML>
<HEAD>
<TITLE>.::Numero de Beneficiarios - FDTA-Valles::.</TITLE>
	<?php
	//You need to include the following JS file, if you intend to embed the chart using JavaScript.
	//Embedding using JavaScripts avoids the "Click to Activate..." issue in Internet Explorer
	//When you make your own charts, make sure that the path to this JS file is correct. Else, you would get JavaScript errors.
	?>	
	<SCRIPT LANGUAGE="Javascript" SRC="js_charts/FusionCharts.js"></SCRIPT>
<style type="text/css">
<!--
body {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 12px;
}

.text {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 12px;
}
-->
</style>
</HEAD>
<BODY>

<CENTER>
<h2>Numero de beneficiarios HOMBRES-MUJERES</h2>
<h2><?php
echo $nombre;
?> </h2>

<?php

if ($msg_error != "") {
	echo $msg_error;
} else {
	if ($ani == 1) {
		$strDataURL = encodeDataURL ( "ben_hombresmujeres.php?animate=1&pc=$pro_cod" );
		
		echo renderChart ( "charts/MSBar2D.swf", $strDataURL, "", "FactorySum", 600, 300, false, false );
	}
	if ($ani == 2) {
		$strDataURL = encodeDataURL ( "ben_esperados.php?animate=1&pc=$pro_cod" );
		
		echo renderChart ( "charts/MSColumn3D.swf", $strDataURL, "", "FactorySum", 600, 300, false, false );
	}

}
?>
<BR>
<BR>
<input value="Cerrar" type="button" onclick="javascript:window.close();"
	align="right" /></CENTER>
</BODY>
</HTML>