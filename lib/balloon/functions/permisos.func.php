<?php

####################################################################

# Funciones para verificar los permisos de acceso

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//include "../lib/mysql/mysql.php";

$dbac = new MySql ( );

$dbac->paginate = FALSE;

if (! isset ( $_SESSION ["usuario"] ["usu_cod"] )) 

{
	
	header ( "Location: " . $str_path_inc . "login.php" );

}

//$_SESSION["usuario"]["usu_cod"]=24;

//------------------------------------------------------------

//Verifica con los nombres de: tipos, objetos y opciones

//------------------------------------------------------------	

function check_access_nom($tio_nom, $obj_nom, $opc_nom) 

{
	
	global $dbac;
	
	$usu_cod = $_SESSION ["usuario"] ["usu_cod"];
	
	$sql = "SELECT tio_cod, tio_nom, obj_cod, obj_nom, opc_cod, opc_nom ";
	
	$sql .= "FROM seg_usuarios_grupos, seg_grupos, seg_privilegios_grupo, seg_opciones, seg_objetos, seg_tipos_objetos ";
	
	$sql .= "WHERE obj_tio_cod=tio_cod AND opc_obj_cod=obj_cod AND opc_cod=plp_opc_cod AND plp_gru_cod=gru_cod AND usg_gru_cod=gru_cod ";
	
	$sql .= "AND usg_usu_cod=$usu_cod AND tio_nom='$tio_nom' AND obj_nom='$obj_nom' AND opc_nom='$opc_nom'";
	
	$sql .= " UNION ";
	
	$sql .= "SELECT tio_cod, tio_nom, obj_cod, obj_nom, opc_cod, opc_nom ";
	
	$sql .= "FROM seg_privilegios_individuales, seg_opciones, seg_objetos, seg_tipos_objetos ";
	
	$sql .= "WHERE obj_tio_cod=tio_cod AND opc_obj_cod=obj_cod AND pri_opc_cod=opc_cod ";
	
	$sql .= "AND pri_usu_cod=$usu_cod AND tio_nom='$tio_nom' AND obj_nom='$obj_nom' AND opc_nom='$opc_nom'";
	
	//echo $sql;	

	if ($dbac->get ( $sql ))
		
		return TRUE;
	
	else
		
		return FALSE;

}

//------------------------------------------------------------

//Verifica con los códigos de: tipos, objetos y opciones

//------------------------------------------------------------	

function check_access_cod($tio_cod, $obj_cod, $opc_cod) 

{
	
	global $dbac;
	
	$usu_cod = $_SESSION ["usuario"] ["usu_cod"];
	
	$sql = "SELECT tio_cod, tio_nom, obj_cod, obj_nom, opc_cod, opc_nom ";
	
	$sql .= "FROM seg_usuarios_grupos, seg_grupos, seg_privilegios_grupo, seg_opciones, seg_objetos, seg_tipos_objetos ";
	
	$sql .= "WHERE obj_tio_cod=tio_cod AND opc_obj_cod=obj_cod AND opc_cod=plp_opc_cod AND plp_gru_cod=gru_cod AND usg_gru_cod=gru_cod ";
	
	$sql .= "AND usg_usu_cod=$usu_cod AND tio_cod=$tio_cod AND obj_cod=$obj_cod AND opc_cod=$opc_cod";
	
	$sql .= " UNION ";
	
	$sql .= "SELECT tio_cod, tio_nom, obj_cod, obj_nom, opc_cod, opc_nom ";
	
	$sql .= "FROM seg_privilegios_individuales, seg_opciones, seg_objetos, seg_tipos_objetos ";
	
	$sql .= "WHERE obj_tio_cod=tio_cod AND opc_obj_cod=obj_cod AND pri_opc_cod=opc_cod ";
	
	$sql .= "AND pri_usu_cod=$usu_cod AND tio_cod=$tio_cod AND obj_cod=$obj_cod AND opc_cod=$opc_cod";
	
	//echo $sql;	

	if ($dbac->get ( $sql ))
		
		return TRUE;
	
	else
		
		return FALSE;

}

//------------------------------------------------------------

//Verifica con el código de la opción (código único)

//------------------------------------------------------------	

function check_access_opc($opc_cod) 

{
	
	global $dbac;
	
	$usu_cod = $_SESSION ["usuario"] ["usu_cod"];
	
	$sql = "SELECT plp_opc_cod AS opc_cod FROM seg_usuarios_grupos, seg_grupos, seg_privilegios_grupo ";
	
	$sql .= "WHERE plp_gru_cod=gru_cod AND usg_gru_cod=gru_cod AND plp_opc_cod=$opc_cod AND usg_usu_cod=$usu_cod";
	
	$sql .= " UNION ";
	
	$sql .= "SELECT pri_opc_cod AS opc_cod ";
	
	$sql .= "FROM seg_privilegios_individuales ";
	
	$sql .= "WHERE pri_opc_cod=$opc_cod AND pri_usu_cod=$usu_cod";
	
	//echo $sql;	

	if ($dbac->get ( $sql ))
		
		return TRUE;
	
	else
		
		return FALSE;

}
/*function check_access_opc_conUSU_COD($opc_cod,$usu_cod)	{		global $dbac;		$sql="SELECT plp_opc_cod AS opc_cod FROM seg_usuarios_grupos, seg_grupos, seg_privilegios_grupo ";		$sql.="WHERE plp_gru_cod=gru_cod AND usg_gru_cod=gru_cod AND plp_opc_cod=$opc_cod AND usg_usu_cod=$usu_cod";		$sql.=" UNION ";		$sql.="SELECT pri_opc_cod AS opc_cod ";		$sql.="FROM seg_privilegios_individuales ";		$sql.="WHERE pri_opc_cod=$opc_cod AND pri_usu_cod=$usu_cod";		//echo $sql;		if($dbac->get($sql))			return TRUE;		else			return FALSE;	}*/

/*
	
	//EJEMPLOS: COMO USAR LAS FUNCIONES
	$tipo_mod="Formulario";
	$name_mod="Form2";
	
	$tipo_cod="23";
	$name_cod="9";


	if(check_access_nom($tipo_mod,$name_mod,"imprimir"))
		echo "permitido imprimir";
	else
		echo "no permitido imprimir";

	if(check_access_cod($tipo_cod,$name_cod,55))
		echo "permitido imprimir";
	else
		echo "no permitido imprimir";
	
	echo "<br>";
	
	if(check_access_opc(50))
		echo "permitido imprimir";
	else
		echo "no permitido imprimir";
	*/

?>