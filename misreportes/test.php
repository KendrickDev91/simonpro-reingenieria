<?php
error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('html_errors', false);
///error_reporting ( 0 );

//session_start ();


require_once 'CompletoGralExcel.php';



$completo=new CompletoGralExcel();
	//$header=array("t1","t2","t3","t4");
	/*$datos=array();
	$datos[]=array("1","2","3","4","5");
	$datos[]=array("1","2","3","4","5");
	$datos[]=array("1","2","3","4","5");*/
	
	
	$programas=$completo->getPrograma();
	$componentes=$completo->getComponente();
	
	$header=$completo->estadoactual_Titulos($componentes);
	$datos=$completo->estadoactual($programas,$componentes,"1");
	
	foreach ($header as $index=>$valor)
		echo $valor."--";
	echo "<br>";	
	foreach ($datos as $index=>$valor)
	{
		foreach ($valor as $index2=>$valor2)
			echo $valor2."--";
		echo "<br>";
	}	
?>