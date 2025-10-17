<?php

/******************************************/
/************COMPONENTES*********/
/******************************************/

$xajax->registerFunction ( "load_Componentes_Global" );

function load_Componentes_Global($newRange='',$newPage='',$order='',$typeOrder="2") {
	$objResponse = new xajaxResponse ( );
	
	
	$datosProcesar=array(
			"cmp_cod"=>array("NOMBRECOLUMNA"=>"cmp_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Codigo CMP","ANCHO"=>"0%","MASCARA"=>""),
			"cmp_nom"=>array("NOMBRECOLUMNA"=>"cmp_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Componente","ANCHO"=>"20%","MASCARA"=>""),
			"cmp_obs"=>array("NOMBRECOLUMNA"=>"cmp_obs","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Observaci&oacute;n","ANCHO"=>"20%","MASCARA"=>""),
			"cmp_fin"=>array("NOMBRECOLUMNA"=>"cmp_fin","TIPO"=>"normal","FORMATO"=>"fecha","VISIBLE"=>TRUE,"TITULO"=>"Fec.Ini","ANCHO"=>"20%","MASCARA"=>""),
			"cmp_ffi"=>array("NOMBRECOLUMNA"=>"cmp_ffi","TIPO"=>"normal","FORMATO"=>"fecha","VISIBLE"=>TRUE,"TITULO"=>"Fec.Fin.","ANCHO"=>"20%","MASCARA"=>"")
			);
	$query = "SELECT c.cmp_cod,c.cmp_nom,c.cmp_obs,c.cmp_fin,c.cmp_ffi  
	FROM componente c";
	
	$nombreCampoPrincipal="cmp_cod";
	$pressTR = TRUE;
	$divTarget="gral_componentes_div";
	$funcionDestino="xajax_load_Componentes_Global";
	$functionOfChange="xajax_changeComponentePeriodo(token)";
	$divOnChange=NULL;
	$divDialog=NULL;
	
	$botonAgregar="xajax_edit_Componentes_Global('');";
	$botonEditar="xajax_edit_Componentes_Global( token);";
	$botonEliminar="xajax_conf_del_Componentes_Global( token );";
	
	$codPermisoMostrar=178;
	$codPermisoAgregar=179;
	$codPermisoEditar=180;
	$codPermisoEliminar=181;
	
	$tituloSector="Contratos/Convenios";
	
	$range = getRangeComun($newRange,"load_Componentes_Global");
 	if(isset($newPage) && $newPage!="")
		$page = $newPage;
	else $page=1;
	
	
	transmisionDatos($objResponse,$range,$page,$order,$typeOrder,$tituloSector,$query,$datosProcesar,$nombreCampoPrincipal,$pressTR,$divTarget,
	$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,
	$codPermisoMostrar,$codPermisoAgregar,$codPermisoEditar,$codPermisoEliminar);
	
	return $objResponse;
}


$xajax->registerFunction ( "edit_Componentes_Global" );

function edit_Componentes_Global($cmp_cod) {
	
	
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	$query= "SELECT c.cmp_cod,c.cmp_nom,c.cmp_obs,c.cmp_fin,c.cmp_ffi FROM componente c
	WHERE c.cmp_cod=$cmp_cod";
	$msgError="";
	$dbx=new MySQL();
	//$ipr_cod = "";
	$cmp_nom = "";
	$cmp_obs = "";
	$cmp_fin = "";
	$cmp_ffi = "";
	
	
	$titulo = "Nuevo Componente";
	if (isset ( $cmp_cod ) && $cmp_cod != "")
	{
		if($dbx->get($query))
		{
			$cmp_nom = $dbx->field ( "cmp_nom" );
			$cmp_obs = $dbx->field ( "cmp_obs" );
			$cmp_fin = $dbx->field ( "cmp_fin" );
			$cmp_ffi = $dbx->field ( "cmp_ffi" );

			$titulo = "Editando Componente";
		}
		else{if($dbx->str_error!="")$msgError="La consulta SQL realizada tiene errores.";}
	}
	
	if($msgError=="")
	{
		$varCampoPrincipal="cmp_cod";
		$nombreTabla="componente";
		$nombreFormulario="frm_componente";
		$nombreSaveForm="save_Componentes_Global";
		$divDialog="dialog_msg";
		//$funcionQueActualizaLista="xajax_generarComponenteGlobalPeriodo";
		
		$campos=array(
			"cmp_cod"=>array("VALOR"=>"$cmp_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Codigo","OPCIONES"=>""),
			"cmp_nom"=>array("VALOR"=>"$cmp_nom","TIPO"=>"textfield","CONTROLAR"=>TRUE,"TITULO"=>"Componente","OPCIONES"=>""),
			"cmp_obs"=>array("VALOR"=>"$cmp_obs","TIPO"=>"textarea","CONTROLAR"=>FALSE,"TITULO"=>"Observaciones","OPCIONES"=>""),
			"cmp_fin"=>array("VALOR"=>"$cmp_fin","TIPO"=>"fecha","CONTROLAR"=>TRUE,"TITULO"=>"fec.Ini.","OPCIONES"=>""),
			"cmp_ffi"=>array("VALOR"=>"$cmp_ffi","TIPO"=>"fecha","CONTROLAR"=>TRUE,"TITULO"=>"fec.Fin.","OPCIONES"=>"")
			);
		$my_return.=getTableBoxContentComun($varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,
		$nombreSaveForm,$divDialog);
		getDialogShowGRALComun($objResponse,$divDialog,$my_return,$titulo,600);
	}
	else myAlertMSGComun($objResponse,$msgError);
	
	return $objResponse;
}

$xajax->registerFunction ( "save_Componentes_Global" );

function save_Componentes_Global($data) {
	
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	//$funcionOfChange=$data["funcion_of_change"];
	$nombreFormulario=$data["nombre_formulario"];
	$divDialog=$data["div_dialog"];
	$nombreCampoPrincipal=$data['nombre_c'];
	$nombreTabla=decode64Level($data['nombre_t'],8);
	$codigo=$data["$nombreCampoPrincipal"];
	$msg="";
	$type="new";
	
	$msg=verificarDataComun($data);
	if($msg=="")
	{
		if(isset($codigo) && $codigo!="")
			$type="edit";
		switch ($type)
		{
			case "new" :
				unset($data["$nombreCampoPrincipal"]);
				$dbx->insert ( "$nombreTabla" );
				
				foreach ( $data as $index => $valor ) {
					$dbx->add ( $index, htmlentities(utf8_decode($valor)) );
				}
				if (! $dbx->insert ())
					$msg = "- No se pudo insertar los datos introducidos.";
				
				break;
			case "edit" :
				$dbx->update( "$nombreTabla" , "$nombreCampoPrincipal=$codigo");
				foreach ( $data as $index => $valor ) {
					$dbx->edit ( $index, htmlentities(utf8_decode($valor)));
				}
				if (! $dbx->update())
					$msg = "- No se pudo actualizar los datos introducidos.\n";
				break;
		}
	}
	if($msg!="")
	{
		$objResponse->alert("Se presentaron los sgtes errores:\n".$msg);
		
	}
	else
	{
		$objResponse->call("$('#".$divDialog."').dialog('destroy')");
		$objResponse->call("$('#".$nombreFormulario."').attr('id','')");
		$objResponse->call("xajax_load_Componentes_Global('','','',1)");
	}
	
	return $objResponse;
}
$xajax->registerFunction ( "conf_del_Componentes_Global" );

function conf_del_Componentes_Global($cmp_cod) {
	$objResponse = new xajaxResponse ( );
	$accion="xajax_del_Componentes_Global($cmp_cod);";
	myAlertMSGComunOption($objResponse,"Desea borrar el componente seleccionado??",$accion,"dialog_msg");
	return $objResponse;
}

$xajax->registerFunction ( "del_Componentes_Global" );

function del_Componentes_Global($cmp_cod) {
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	if(!$dbx->delete("componente","cmp_cod=$cmp_cod"))
		$objResponse->alert("No se pudo borrar el componente seleccionado, \nposibles motivos:\nproyectos relacionados.\nTipo de proyectos relacionados.");
	else $objResponse->call("xajax_load_Componentes_Global()");
	return $objResponse;
}

/*******************************************************************/
/**********************CHANGE COMPONENTE PERIODO********************/
/*******************************************************************/

$xajax->registerFunction ( "changeComponentePeriodo" );
function changeComponentePeriodo($cmp_cod)
{
	$objResponse = new xajaxResponse ( );
	//$objResponse->call("xajax_load_periodos_componentes('','','',1,$cmp_cod)");
	
	load_indicadores_global('','','',2,$cmp_cod,$objResponse);
	return $objResponse;
}
$xajax->registerFunction ( "load_periodos_componentes" );
/*
function load_periodos_componentes($newRange='',$newPage='',$order='',$typeOrder="2",$cmp_cod=NULL) {
	$objResponse = new xajaxResponse ( );
	
	if(isset($cmp_cod) && $cmp_cod!="")
		$_SESSION["cmp_cod"]=$cmp_cod;
	else $cmp_cod=$_SESSION["cmp_cod"];
	
	$datosProcesar=array(
			"cpe_cod"=>array("NOMBRECOLUMNA"=>"cpe_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Codigo ProyInd","ANCHO"=>"0%","MASCARA"=>""),
			"cpe_fec"=>array("NOMBRECOLUMNA"=>"cpe_fec","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Fecha","ANCHO"=>"30%","MASCARA"=>""),
			"cpe_ver"=>array("NOMBRECOLUMNA"=>"cpe_ver","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Versi&oacute;n","ANCHO"=>"30%","MASCARA"=>"")
			);
	$query = "SELECT cpe_cod,cpe_fec,cpe_ver FROM componente_periodo WHERE cpe_cmp_cod=$cmp_cod";
	
	$nombreCampoPrincipal="cpe_cod";
	$pressTR = FALSE;
	$divTarget="peridodos_componentes_div";
	$funcionDestino="xajax_load_periodos_componentes";
	$functionOfChange=NULL;
	$divOnChange=NULL;
	$divDialog=NULL;
	
	$botonAgregar="xajax_edit_periodos_componentes('',$cmp_cod);";
	$botonEditar="xajax_edit_periodos_componentes( token,$cmp_cod);";
	$botonEliminar="xajax_conf_del_periodos_componentes( token );";
	
	$codPermisoMostrar=100;
	$codPermisoAgregar=100;
	$codPermisoEditar=100;
	$codPermisoEliminar=100;
	
	$tituloSector="Periodos de tiempo de componentes";
	
	$range = getRangeComun($newRange);
	$page = getPageComun($newPage);
	transmisionDatos($objResponse,$range,$page,$order,$typeOrder,$tituloSector,$query,$datosProcesar,$nombreCampoPrincipal,$pressTR,$divTarget,
	$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,
	$codPermisoMostrar,$codPermisoAgregar,$codPermisoEditar,$codPermisoEliminar,
	111,184,252,201,210,220);
	
	return $objResponse;
}

$xajax->registerFunction ( "edit_periodos_componentes" );

function edit_periodos_componentes($cpe_cod,$cmp_cod) {
	
	
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	
	$query= "SELECT cp.cpe_cod,cp.cpe_cmp_cod,cp.cpe_fec,cp.cpe_ver FROM componente_periodo cp
	WHERE cp.cpe_cod=$cpe_cod AND cp.cpe_cmp_cod=$cmp_cod";
	$msgError="";
	$dbx=new MySQL();
	$cmh_ver=$dbx->getval("cmh_ver","select MAX(cmh_ver)as cmh_ver from componente_historial  where cmh_cmp_cod=$cmp_cod");
	if(!isset($cmh_ver) || $cmh_ver=="")
	{
		$dbx->insert("componente_historial");
		$dbx->add("cmh_cmp_cod",$cmp_cod);
		$dbx->add("cmh_des",htmlentities("Primera versión"));
		$dbx->add("cmh_ver",1);
		if(!$dbx->insert())
		{
			$msg.="No se pudo crear el primer historial del componente.";
			$cmh_ver="";
		}
		else $cmh_ver=1;
	}
	
	//$ipr_cod = "";
	//$cpe_cmp_cod = "";
	$cpe_fec = "";
	$cpe_ver = "";
	
	
	$titulo = "Nuevo Periodo de Componente";
	if (isset ( $cpe_cod ) && $cpe_cod != "")
	{
		if($dbx->get($query))
		{
			//$cpe_cmp_cod = $dbx->field ( "cpe_cmp_cod" );
			$cpe_fec = $dbx->field ( "cpe_fec" );
			$cpe_ver = $dbx->field ( "cmh_ver" );

			$titulo = "Editando Periodo de Componente";
		}
		else{if($dbx->str_error!="")$msgError="La consulta SQL realizada tiene errores.";}
	}
	
	if($msgError=="")
	{
		$varCampoPrincipal="cpe_cod";
		$nombreTabla="componente_periodo";
		$nombreFormulario="frm_componente_periodo";
		$nombreSaveForm="save_Componente_Periodo";
		$divDialog="dialog_msg";
		//$funcionQueActualizaLista="xajax_generarComponenteGlobalPeriodo";
		
		$campos=array(
			"cpe_cod"=>array("VALOR"=>"$cpe_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Codigo","OPCIONES"=>""),
			"cpe_cmp_cod"=>array("VALOR"=>"$cmp_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"componente","OPCIONES"=>""),
			"cpe_fec"=>array("VALOR"=>"$cpe_fec","TIPO"=>"fecha","CONTROLAR"=>FALSE,"TITULO"=>"Fecha","OPCIONES"=>""),
			"cpe_ver"=>array("VALOR"=>"$cmh_ver","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Version","OPCIONES"=>"")
			);
		$my_return.=getTableBoxContentComun($varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,
		$nombreSaveForm,$divDialog);
		getDialogShowGRALComun($objResponse,$divDialog,$my_return,$titulo,600);
	}
	else myAlertMSGComun($objResponse,$msgError);
	
	return $objResponse;
}


$xajax->registerFunction ( "save_Componente_Periodo" );

function save_Componente_Periodo($data) {
	
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	//$funcionOfChange=$data["funcion_of_change"];
	$nombreFormulario=$data["nombre_formulario"];
	$divDialog=$data["div_dialog"];
	$nombreCampoPrincipal=$data['nombre_c'];
	$nombreTabla=decode64Level($data['nombre_t'],8);
	$codigo=$data["$nombreCampoPrincipal"];
	$msg="";
	$type="new";
	
	$msg=verificarDataComun($data);
	if($msg=="")
	{
		if(isset($codigo) && $codigo!="")
			$type="edit";
		switch ($type)
		{
			case "new" :
				unset($data["$nombreCampoPrincipal"]);
				$dbx->insert ( "$nombreTabla" );
				
				foreach ( $data as $index => $valor ) {
					$dbx->add ( $index, htmlentities(utf8_decode($valor)) );
				}
				if (! $dbx->insert ())
					$msg = "- No se pudo insertar los datos introducidos.".$dbx->sql;
				break;
			case "edit" :
				$dbx->update( "$nombreTabla" , "$nombreCampoPrincipal=$codigo");
				foreach ( $data as $index => $valor ) {
					$dbx->edit ( $index, htmlentities(utf8_decode($valor)));
				}
				if (! $dbx->update())
					$msg = "- No se pudo actualizar los datos introducidos.\n";
				break;
		}
		
	}
	if($msg!="")
	{
		$objResponse->alert("Se presentaron los sgtes errores:\n".$msg);
	}
	else
	{
		
		if($msg=="")
		{
			$objResponse->call("$('#".$divDialog."').dialog('destroy')");
			$objResponse->call("$('#".$nombreFormulario."').attr('id','')");
			$objResponse->call("xajax_load_periodos_componentes('','','',1)");
		}
		else $objResponse->alert("Se presentaron los sgtes errores:\n".$msg);
	}
	
	return $objResponse;
}
$xajax->registerFunction ( "conf_del_periodos_componentes" );

function conf_del_periodos_componentes($cpe_cod) {
	$objResponse = new xajaxResponse ( );
	$accion="xajax_del_periodos_componentes($cpe_cod);";
	myAlertMSGComunOption($objResponse,"Desea borrar el periodo del componente seleccionado??",$accion,"dialog_msg");
	return $objResponse;
}

$xajax->registerFunction ( "del_periodos_componentes" );

function del_periodos_componentes($cpe_cod) {
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	if(!$dbx->delete("componente_periodo","cpe_cod=$cpe_cod"))
		$objResponse->alert("No se pudo borrar el peridodo del componente seleccionado.");
	else $objResponse->call("xajax_load_periodos_componentes()");
	return $objResponse;
}
*/
?>