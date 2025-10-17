<?php
/*

$xajax->registerFunction ( "load_indicadores_proyecto" );

function load_indicadores_proyecto($newRange='',$newPage='',$order='',$typeOrder="2",$pro_cod) {
	$objResponse = new xajaxResponse ( );
	
	if(isset($pro_cod) && $pro_cod!="")
		$_SESSION["pro_cod"]=$pro_cod;
	else $pro_cod=$_SESSION["pro_cod"];
	
	$datosProcesar=array(
			"ipr_cod"=>array("NOMBRECOLUMNA"=>"ipr_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Codigo ProyInd","ANCHO"=>"0%","MASCARA"=>""),
			"igl_nom"=>array("NOMBRECOLUMNA"=>"igl_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Indicador","ANCHO"=>"25%","MASCARA"=>""),
			"igl_des"=>array("NOMBRECOLUMNA"=>"igl_des","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Descripcion Indicador","ANCHO"=>"25%","MASCARA"=>"")
			);
	$query = "SELECT ip.ipr_cod,ig.igl_nom,ig.igl_des FROM indicador_componente ic,indicador_global ig,indicadorproyecto ip 
	WHERE ip.ipr_pro_cod=$pro_cod AND ip.ipr_ico_cod=ic.ico_cod AND ic.ico_igl_cod=ig.igl_cod";
	
	$nombreCampoPrincipal="ipr_cod";
	$pressTR = TRUE;
	$funcionDestino="xajax_load_indicadores_proyecto";
	$functionOfChange="xajax_change_periodos_indicador_proyecto($pro_cod,token)";
	$divTarget="div_indicadores_proy";
	$divOnChange=NULL;
	$divDialog="div_dialog";
	
	$botonAgregar="xajax_edit_indicador_proyecto('',$pro_cod);";
	$botonEditar="xajax_edit_indicador_proyecto( token,$pro_cod );";
	$botonEliminar="xajax_conf_del_indicador_proyecto( token );";
	
	$codPermisoMostrar=100;
	$codPermisoAgregar=100;
	$codPermisoEditar=100;
	$codPermisoEliminar=100;
	
	$tituloSector="<label class='titulo-tabla'>INDICADORES GLOBALES</label>";
	
	
	$range = getRangeComun($newRange);
	$page = getPageComun($newPage);
	
	transmisionDatos($objResponse,$range,$page,$order,$typeOrder,$tituloSector,$query,$datosProcesar,$nombreCampoPrincipal,$pressTR,$divTarget,
	$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,
	$codPermisoMostrar,$codPermisoAgregar,$codPermisoEditar,$codPermisoEliminar);
	
	
	return $objResponse;
}


$xajax->registerFunction ( "edit_indicador_proyecto" );

function edit_indicador_proyecto($ipr_cod,$pro_cod) {
	
	
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	$query= "SELECT ip.ipr_cod,ip.ipr_ico_cod FROM indicadorproyecto ip,indicador_componente ic, proyecto p
	WHERE ip.ipr_pro_cod=$pro_cod AND ip.ipr_cod=$ipr_cod AND p.pro_cmp_cod=ic.ico_cmp_cod AND ic.ico_cod=ip.ipr_ico_cod";
	$msgError="";
	$dbx=new MySQL();
	$ipr_ico_cod = "";
	
	
	$titulo = "Nuevo indicador para el proyecto";
	if (isset ( $ipr_cod ) && $ipr_cod != "")
	{
		if($dbx->get($query))
		{
			$ipr_cod = $dbx->field ( "ipr_cod" );
			$ipr_ico_cod = $dbx->field ( "ipr_ico_cod" );

			$titulo = "Editando indicadores del proyecto";
		}
		else{if($dbx->str_error!="")$msgError="La consulta SQL realizada tiene errores.";}
	}
	
	if($msgError=="")
	{
		$varCampoPrincipal="ipr_cod";
		$nombreTabla="indicadorproyecto";
		$nombreFormulario="frm_indicadorproyecto";
		$nombreSaveForm="save_indicador_proyecto";
		$divDialog="div_dialog";
		
		$campos=array(
			"ipr_cod"=>array("VALOR"=>"$ipr_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Codigo"),
			"ipr_pro_cod"=>array("VALOR"=>"$pro_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Codigo"),
			"ipr_ico_cod"=>array("VALOR"=>"$ipr_ico_cod","TIPO"=>"select","CONTROLAR"=>TRUE,"TITULO"=>"Indicador","OPCIONES"=>identificarMascaraDialogComun("SELECT ic.ico_cod,ig.`igl_nom`
FROM componente c,proyecto p, indicador_componente ic,`indicador_global` ig
WHERE p.pro_cmp_cod=c.cmp_cod AND p.pro_cod=$pro_cod AND ic.`ico_cmp_cod`=c.`cmp_cod`
AND ic.`ico_igl_cod`=ig.`igl_cod`"))
			);
		$my_return.=getTableBoxContentComun($varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,
		$nombreSaveForm,$divDialog);
		getDialogShowGRALComun($objResponse,$divDialog,$my_return,$titulo,600);
	}
	else myAlertMSGComun($objResponse,$msgError);
	
	return $objResponse;
}
$xajax->registerFunction ( "save_indicador_proyecto" );

function save_indicador_proyecto($data) {
	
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
		$objResponse->call("xajax_load_indicadores_proyecto()");
	}
	
	return $objResponse;
}
$xajax->registerFunction ( "conf_del_indicador_proyecto" );

function conf_del_indicador_proyecto($ipr_cod) {
	$objResponse = new xajaxResponse ( );
	$accion="xajax_del_indicador_proyecto($ipr_cod);";
	myAlertMSGComunOption($objResponse,"Desea borrar el indicador seleccionado??",$accion,"dialog_msg");
	return $objResponse;
}
$xajax->registerFunction ( "del_indicador_proyecto" );

function del_indicador_proyecto($ipr_cod) {
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	if(!$dbx->delete("indicadorproyecto","ipr_cod=$ipr_cod"))
		$objResponse->alert("No se pudo borrar el indicador seleccionado.");
	else $objResponse->call("xajax_load_indicadores_proyecto()");
	return $objResponse;
}

//---------------------------------------------------------------------------

$xajax->registerFunction ( "change_periodos_indicador_proyecto" );
function change_periodos_indicador_proyecto($pro_cod,$ipr_cod)
{
	$objResponse = new xajaxResponse ( );
	$objResponse->call("xajax_load_periodos_indicador_proyecto('','','',1,$pro_cod,$ipr_cod)");
	return $objResponse;
}
$xajax->registerFunction ( "load_periodos_indicador_proyecto" );

function load_periodos_indicador_proyecto($newRange='',$newPage='',$order='',$typeOrder="2",$pro_cod=NULL,$ipr_cod=NULL) {
	$objResponse = new xajaxResponse ( );
	
	if(isset($ipr_cod) && $ipr_cod!="")
		$_SESSION["ipr_cod"]=$ipr_cod;
	else $ipr_cod=$_SESSION["ipr_cod"];
	
	if(isset($pro_cod) && $pro_cod!="")
		$_SESSION["pro_cod"]=$pro_cod;
	else $pro_cod=$_SESSION["pro_cod"];
	
	
	$datosProcesar=array(
			"ipp_cod"=>array("NOMBRECOLUMNA"=>"ipp_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Codigo ProyInd","ANCHO"=>"0%","MASCARA"=>""),
			"ipp_val"=>array("NOMBRECOLUMNA"=>"ipp_val","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Valor","ANCHO"=>"30%","MASCARA"=>""),
			"ipp_fec"=>array("NOMBRECOLUMNA"=>"ipp_fec","TIPO"=>"normal","FORMATO"=>"fecha","VISIBLE"=>TRUE,"TITULO"=>"Fecha","ANCHO"=>"30%","MASCARA"=>""),
			"ipp_obs"=>array("NOMBRECOLUMNA"=>"ipp_obs","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Observaci&oacute;n","ANCHO"=>"30%","MASCARA"=>""),
			"ipp_vsu"=>array("NOMBRECOLUMNA"=>"ipp_vsu","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Valor Sugerido","ANCHO"=>"30%","MASCARA"=>""),
			"ipp_fsu"=>array("NOMBRECOLUMNA"=>"ipp_fsu","TIPO"=>"normal","FORMATO"=>"fecha","VISIBLE"=>TRUE,"TITULO"=>"Fecha Sugerida","ANCHO"=>"30%","MASCARA"=>"")
					
	);
	$query = "SELECT i.ipp_cod,i.ipp_val,i.ipp_fec,i.ipp_obs,i.ipp_vsu,i.ipp_fsu FROM indicadorproyecto_periodo i 
	WHERE i.ipp_ipr_cod=$ipr_cod";
	
	$nombreCampoPrincipal="ipp_cod";
	$pressTR = FALSE;
	$divTarget="div_indicadores_periodos_proy";
	$funcionDestino="xajax_load_periodos_indicador_proyecto";
	$functionOfChange=NULL;
	$divOnChange=NULL;
	$divDialog=NULL;
	
	$botonAgregar=NULL;
	$botonEditar="xajax_edit_periodos_indicador_proyecto( token,$ipr_cod);";
	$botonEliminar=NULL;
	
	$codPermisoMostrar=100;
	$codPermisoAgregar=100;
	$codPermisoEditar=100;
	$codPermisoEliminar=100;
	
	$tituloSector="Periodos";
	
	$range = getRangeComun($newRange);
	$page = getPageComun($newPage);
	transmisionDatos($objResponse,$range,$page,$order,$typeOrder,$tituloSector,$query,$datosProcesar,$nombreCampoPrincipal,$pressTR,$divTarget,
	$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,
	$codPermisoMostrar,$codPermisoAgregar,$codPermisoEditar,$codPermisoEliminar,
	65,212,54,201,210,220);
	
	return $objResponse;
}

$xajax->registerFunction ( "edit_periodos_indicador_proyecto" );

function edit_periodos_indicador_proyecto($ipp_cod,$ipr_cod) {
	
	
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	
	$query= "SELECT ipp_cod,ipp_ipr_cod,ipp_ita_cod,ipp_val,ipp_fec,ipp_obs,ipp_vsu,ipp_fsu FROM indicadorproyecto_periodo
	WHERE ipp_cod=$ipp_cod AND ipp_ipr_cod=$ipr_cod";
	$msgError="";
	$dbx=new MySQL();
	
	
	//$ipr_cod = "";
	//$cpe_cmp_cod = "";
	$ipp_ita_cod = "";
	$ipp_val = "";
	$ipp_fec = "";
	$ipp_obs = "";
	$ipp_vsu = "";
	$ipp_fsu = "";
	
	
	$titulo = "Nuevo Periodo de Indicador";
	if (isset ( $ipp_cod ) && $ipp_cod != "")
	{
		if($dbx->get($query))
		{
			//$cpe_cmp_cod = $dbx->field ( "cpe_cmp_cod" );
			$ipp_ita_cod = $dbx->field ( "ipp_ita_cod" );
			$ipp_val = $dbx->field ( "ipp_val" );
			$ipp_fec = $dbx->field ( "ipp_fec" );
			$ipp_obs = $dbx->field ( "ipp_obs" );
			$ipp_vsu = $dbx->field ( "ipp_vsu" );
			$ipp_fsu = $dbx->field ( "ipp_fsu" );

			$titulo = "Editando Periodo de Indicador";
		}
		else{if($dbx->str_error!="")$msgError="La consulta SQL realizada tiene errores.";}
	}
	
	if($msgError=="")
	{
		$varCampoPrincipal="ipp_cod";
		$nombreTabla="indicadorproyecto_periodo";
		$nombreFormulario="frm_indicador_periodo";
		$nombreSaveForm="save_periodos_indicador_proyecto";
		$divDialog="div_dialog";
		
		$ipp_vsu=50;
		
		
		$campos=array(
			"ipp_cod"=>array("VALOR"=>"$ipp_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Codigo","OPCIONES"=>""),
			"ipp_ipr_cod"=>array("VALOR"=>"$ipr_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"indicador","OPCIONES"=>""),
			"ipp_ita_cod"=>array("VALOR"=>"$ipp_ita_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"periodo","OPCIONES"=>""),
			"ipp_val"=>array("VALOR"=>"$ipp_val","TIPO"=>"textfield","CONTROLAR"=>FALSE,"TITULO"=>"Valor","OPCIONES"=>""),
			"ipp_fec"=>array("VALOR"=>"$ipp_fec","TIPO"=>"fecha","CONTROLAR"=>FALSE,"TITULO"=>"Fecha","OPCIONES"=>""),
			"ipp_obs"=>array("VALOR"=>"$ipp_obs","TIPO"=>"textarea","CONTROLAR"=>FALSE,"TITULO"=>"Observaci&oacute;n","OPCIONES"=>""),
			"ipp_vsu"=>array("VALOR"=>"$ipp_vsu","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Valor Sugerido","OPCIONES"=>""),
			"ipp_fsu"=>array("VALOR"=>"$ipp_fsu","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Fecha Sugerida","OPCIONES"=>""),
			"valor_sugerido"=>array("VALOR"=>"$ipp_vsu","TIPO"=>"propuesta","CONTROLAR"=>FALSE,"TITULO"=>"Valor Sugerido","OPCIONES"=>""),
			"fecha_sugerido"=>array("VALOR"=>"$ipp_fsu","TIPO"=>"propuesta","CONTROLAR"=>FALSE,"TITULO"=>"Fecha Sugerida","OPCIONES"=>"")
			);
		$my_return.=getTableBoxContentComun($varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,
		$nombreSaveForm,$divDialog);
		getDialogShowGRALComun($objResponse,$divDialog,$my_return,$titulo,600);
	}
	else myAlertMSGComun($objResponse,$msgError);
	
	return $objResponse;
}


$xajax->registerFunction ( "save_periodos_indicador_proyecto" );

function save_periodos_indicador_proyecto($data) {
	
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
		$objResponse->call("$('#".$divDialog."').dialog('destroy')");
		$objResponse->call("$('#".$nombreFormulario."').attr('id','')");
		$objResponse->call("xajax_load_periodos_indicador_proyecto('','','',1)");
	}
	
	return $objResponse;
}
$xajax->registerFunction ( "conf_del_periodos_indicador_proyecto" );

function conf_del_periodos_indicador_proyecto($ipp_cod) {
	$objResponse = new xajaxResponse ( );
	$accion="xajax_del_periodos_indicador_proyecto($ipp_cod);";
	myAlertMSGComunOption($objResponse,"Desea borrar el periodo del indicador seleccionado??",$accion,"dialog_msg");
	return $objResponse;
}

$xajax->registerFunction ( "del_periodos_indicador_proyecto" );

function del_periodos_indicador_proyecto($ipp_cod) {
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	if(!$dbx->delete("indicadorproyecto_periodo","ipp_cod=$ipp_cod"))
		$objResponse->alert("No se pudo borrar el periodo del indicador seleccionado.");
	else $objResponse->call("xajax_load_periodos_indicador_proyecto()");
	return $objResponse;
}

*/


?>