<?php

####################################################################

# Funciones de apoyo para los MÓDULOS

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//------------------------------------------------------------

// Retorna el id máximo +1 de una tabla

//------------------------------------------------------------

function get_max_id($table, $key) 

{
	
	$dbx = new MySql ( );
	
	if ($dbx->get ( "SELEX MAX(" . $key . ")+1 AS max_id FROM " . $table )) 

	{
		
		return intval ( $dbx->field ( "max_id" ) );
	
	} 

	else 

	{
		
		return FALSE;
	
	}

}

//------------------------------------------------------------

// Retorna el nombre de una persona (concatenado)

//------------------------------------------------------------

function get_name($ap1 = "", $ap2 = "", $name = "") 

{
	
	/*
		$str=$ap1;
		if($ap2!="") $str.=" ".$ap2;
		$str.=" ".$name;
		*/
	
	$str = $name . " " . $ap1;
	
	if ($ap2 != "")
		$str .= " " . $ap2;
	
	return $str;

}

//RETORNA EL TELÉFONO DE UNA PERSONA

function get_fono($fono1 = "", $fono2) 

{
	
	$fono = "";
	
	if (intval ( $fono1 ) == 0)
		$fono1 = "";
	
	if (intval ( $fono2 ) == 0)
		$fono2 = "";
	
	if ($fono1 != "") 

	{
		
		$fono = $fono1;
		
		if ($fono2 != "")
			$fono .= " - " . $fono2;
	
	} 

	else 

	{
		
		if ($fono2 != "")
			$fono = $fono2;
	
	}
	
	return $fono;

}

?>