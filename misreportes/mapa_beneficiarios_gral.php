<?php

$str_path_inc = "../";
include '../lib/mysql/mysql.php';
$dbx = new MySQL ( );
$dby = new MySQL ( );

$msg_error="";

if (isset ( $_GET ['pc'] ))
	$pro_cod = $_GET ['pc'];
else
	$msg_error .= "<br>Codigo de proyecto no valido.";

if ($dbx->get ( "SELECT * FROM proyecto WHERE pro_cod=$pro_cod" ))
	$nombre = $dbx->field ( 'pro_nom' );
else
	$msg_error .= "<br>No se pudo obtener el nombre del proyecto.";



?>
<HTML>
<HEAD>
<TITLE>.::Mapa de Beneficiarios - FDTA-Valles::.</TITLE>
	<?php
	//You need to include the following JS file, if you intend to embed the chart using JavaScript.
	//Embedding using JavaScripts avoids the "Click to Activate..." issue in Internet Explorer
	//When you make your own charts, make sure that the path to this JS file is correct. Else, you would get JavaScript errors.
	?>	
	
	<script type='text/javascript' src='http://maps.google.com/maps/api/js?sensor=true'></script>
	<SCRIPT LANGUAGE="Javascript" SRC="../lib/cesar/js/funciones_js.js"></SCRIPT>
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
<h2>Posici&oacute;n Gegr&aacute;fica de todos los Beneficiarios</h2>

<font size="+1"  color="blue">
	<?php
echo "<b>Proyecto:</b>&nbsp;".$nombre;
?></font> 


<div id='map_canvas' style='width:450; height:400'></div>

<?php

if ($msg_error != "") {
	echo $msg_error;
} else {

	
	$consulta="SELECT CONCAT(b.ben_nom,' ',validarTexto(b.ben_app),' ',validarTexto(b.ben_apm ) ) as nombre,b.ben_lat,b.ben_lon 
	FROM proyecto_beneficiario pb,beneficiario b WHERE pb.pbe_pro_cod=$pro_cod AND pb.pbe_ben_cod=b.ben_cod ";
	
	/*$lats=array("-17.611011","-17.6112","-17.612181","-17.612786","-17.612611");
	$longs=array("-66.023278","-66.022122","-66.021511","-66.023256","-66.024556");
	$nombres=array("nombre01","nombre02","nombre03","nombre04","nombre05");*/
		$lats=array();
		$longs=array();
		$nombres=array();
	
	if($dbx->query($consulta))
	{
		while($dbx->get())
		{
			$lat=$lon=$nom="";
			$nom=$dbx->field('nombre');
			$lon=$dbx->field('ben_lon');
			$lat=$dbx->field('ben_lat');
			if(!isset($nom) || $nom=="")
				$nom=".";
			if(isset($lat) && $lat!="" && isset($lon) && $lon!="")
			{
				$lats[]=$lat;
				$longs[]=$lon;
				$nombres[]=$nom;
			}
		}
	}

	if(count($nombres)>0)
	{
	
		if (isset ( $lats ) && isset ( $longs )) {
			if (count($lats)>0 && count($longs)>0) {
				/*$objResponse->alert("Ingreso:$ben_lat   $ben_lon");*/
				
				
				?>
				<script language="javascript">
				var lats_Array = [];
				var longs_Array = [];
				var nombres_Array = [];
				<?php 
				for($i=0;$i<count($lats);$i++)
				{
					
					print("lats_Array.push ( '".$lats[$i]."');");
					print("longs_Array.push ( '".$longs[$i]."');");
					print("nombres_Array.push ( '".$nombres[$i]."');");
				}
				?>
				
				
				
				
				iniciarMapaTodos(lats_Array,longs_Array,nombres_Array);
				</script>;
				<?php 
			}
			else echo "<br>No existen beneficiarios para este proyecto";
		
		}
	}
	else echo "No existen datos georeferenciados asignados a ningun beneficiario.";
}
?>
<BR>
<BR>
<input value="Cerrar" type="button" onclick="javascript:window.close();"
	align="right" /></CENTER>
</BODY>
</HTML>