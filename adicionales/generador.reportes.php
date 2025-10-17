<div id='my_custom_dialog' class='my-dialog'></div>
<?php
//$GLOBALS['divTarget_generadorreporte']="contenedor_generador_reportes";
$GLOBALS['divDialog']="my_custom_dialog";

$GLOBALS['funcionDestino']="xajax_getGeneratorTableGRAL";
$GLOBALS['functionOfChange']="xajax_changeContenidoGeneradorReportes";
$GLOBALS['divOnChange']="componentes_generadorreporte";
getpage("generator",1);

$xajax->registerFunction ( "getGeneratorTableReport" );

function getGeneratorTableReport() {
	$objResponse = new xajaxResponse ( );
	
	$datosProcesar=array(
			"cre_cod"=>array("NOMBRECOLUMNA"=>"cre_cod","TIPO"=>"normal","TITULO"=>"Codigo","ANCHO"=>"4%"),
			"cre_lor_cod"=>array("NOMBRECOLUMNA"=>"cre_lor_cod","TIPO"=>"normal","TITULO"=>"Logo","ANCHO"=>"7%"),
			"cre_ord"=>array("NOMBRECOLUMNA"=>"cre_ord","TIPO"=>"normal","TITULO"=>"Nro.Orden en lista de reportes","ANCHO"=>"8%"),
			"cre_tit"=>array("NOMBRECOLUMNA"=>"cre_tit","TIPO"=>"normal","TITULO"=>"T&iacute;tulo","ANCHO"=>"20%"),
			"cre_reg"=>array("NOMBRECOLUMNA"=>"cre_reg","TIPO"=>"normal","TITULO"=>"Registro","ANCHO"=>"10%"),
			"cre_ver"=>array("NOMBRECOLUMNA"=>"cre_ver","TIPO"=>"normal","TITULO"=>"Versiones","ANCHO"=>"4%"),
			"cre_sql"=>array("NOMBRECOLUMNA"=>"cre_sql","TIPO"=>"normal","TITULO"=>"SQL","ANCHO"=>"32%"),
			"cre_sta"=>array("NOMBRECOLUMNA"=>"cre_sta","TIPO"=>"normal","TITULO"=>"Estado","ANCHO"=>"7%","MASCARA"=>array("0"=>"No disponible","1"=>"Disponible")),
			"grupos"=>array("NOMBRECOLUMNA"=>"cre_cod","TIPO"=>"normal","TITULO"=>"Grupos<br>asignados","ANCHO"=>"10%","SUB_CONSULTA"=>"SELECT sg.gru_nom FROM seg_grupos sg,reporte_grupo rg WHERE rg.rgg_gru_cod=sg.gru_cod AND rg.rgg_cre_cod=token ORDER BY sg.gru_nom")
			);
	$_SESSION["query"] = 'SELECT cr.cre_cod as cre_cod , cr.cre_lor_cod as cre_lor_cod , cr.cre_ord as cre_ord , 
	cr.cre_tit as cre_tit , cr.cre_reg as cre_reg , cr.cre_ver as cre_ver , cr.cre_sql as cre_sql , 
	cr.cre_sta as cre_sta FROM cabecera_reportes cr';
	$_SESSION["datosProcesar"] = $datosProcesar;
	
	
	/*$_SESSION["titulos"] = array("Codig&oacute;","Logo","Referencia","T&iacute;tulo","Registro","Versi&oacute;n","Query","Estado");
	$_SESSION["filtros"]=array("normal","normal","normal","normal","normal","normal","normal","normal");
	$_SESSION["anchos"]=array("4%","7%","8%","20%","10%","4%","40%","7%");*/
	$_SESSION["nombreCampoPrincipal"]="cre_cod";
	$_SESSION["pressTR"] = TRUE;
	$_SESSION["divTarget"]="contenedor_generador_reportes";
	$_SESSION["funcionDestino"]=$GLOBALS['funcionDestino'];
	$_SESSION["functionOfChange"]=$GLOBALS['functionOfChange'];
	$_SESSION["divOnChange"]=$GLOBALS["divOnChange"];
	$_SESSION["divDialog"]=$GLOBALS["divDialog"];
	
	$_SESSION["boton_agregar_grupo"]="xajax_edit_contenidoAgregarGrupoReporte(token);";
	$_SESSION["boton_agregar"]="xajax_edit_contenidoGeneradorReportes();";
	$_SESSION["boton_editar"]="xajax_edit_contenidoGeneradorReportes( token );";
	$_SESSION["boton_eliminar"]="xajax_conf_del_contenidoGeneradorReportes( token );";
	
	$objResponse->call("xajax_getGeneratorTableGRAL()");
	
	return $objResponse;
}
$xajax->registerFunction ( "edit_contenidoGeneradorReportes" );

function edit_contenidoGeneradorReportes($cre_cod) {
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	$query= "SELECT cre_lor_cod,cre_ord,cre_tit,cre_reg,cre_ver,cre_sql,cre_sta FROM cabecera_reportes WHERE cre_cod=$cre_cod ORDER BY cre_ord";
	$msgError="";
	$dbx=new MySQL();
	$cre_lor_cod = "";
	$cre_ord = "";
	$cre_tit = "";
	$cre_reg = "";
	$cre_ver = "";
	$cre_sta = "0";
	$cre_sql = "";
	$titulo = "NUEVO REPORTE";
	if (isset ( $cre_cod ) && $cre_cod != "")
	{
		if($dbx->get($query))
		{
			$cre_lor_cod = $dbx->field ( "cre_lor_cod" );
			$cre_ord = $dbx->field ( "cre_ord" );
			$cre_tit = $dbx->field ( "cre_tit" );
			$cre_reg = $dbx->field ( "cre_reg" );
			$cre_ver = $dbx->field ( "cre_ver" );
			$cre_sta = $dbx->field ( "cre_sta" );
			$cre_sql = $dbx->field ( "cre_sql" );
			$titulo = "EDITAR REPORTE";
		}
		else{if($dbx->str_error!="")$msgError="La consulta SQL realizada tiene errores.";}
	}
	
	if($msgError=="")
	{
		$varCampoPrincipal="cre_cod";
		$nombreTabla="cabecera_reportes";
		$nombreFormulario="frm_reportes";
		$nombreSaveForm="save_columnas_GRAL";
		$divDialog=$GLOBALS['divDialog'];
		$funcionQueActualizaLista="xajax_getGeneratorTableReport";
		$campos=array(
			"cre_cod"=>array("VALOR"=>"$cre_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Codigo"),
			"cre_lor_cod"=>array("VALOR"=>"1","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Logo"),
			"cre_ord"=>array("VALOR"=>"$cre_ord","TIPO"=>"textfield","CONTROLAR"=>TRUE,"TITULO"=>"Nro.Orden en lista de reportes"),
			"cre_tit"=>array("VALOR"=>"$cre_tit","TIPO"=>"textfield","CONTROLAR"=>TRUE,"TITULO"=>"T&iacute;tulo"),
			"cre_reg"=>array("VALOR"=>"$cre_reg","TIPO"=>"textfield","CONTROLAR"=>TRUE,"TITULO"=>"Registro"),
			"cre_ver"=>array("VALOR"=>"$cre_ver","TIPO"=>"textfield","CONTROLAR"=>TRUE,"TITULO"=>"Versiones"),
			"cre_sql"=>array("VALOR"=>"$cre_sql","TIPO"=>"textarea","CONTROLAR"=>TRUE,"TITULO"=>"SQL"),
			"cre_sta"=>array("VALOR"=>"$cre_sta","TIPO"=>"select","CONTROLAR"=>TRUE,"TITULO"=>"Estado","OPCIONES"=>array("0"=>"No disponible","1"=>"Disponible"))
			);
		$my_return.=getTableBoxContentGRAL($funcionQueActualizaLista,$varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,$nombreSaveForm,$divDialog);
		getDialogShowGRAL($objResponse,$divDialog,$my_return,$titulo);
	}
	else myAlertMSG($objResponse,$msgError);
	
	return $objResponse;
}


$xajax->registerFunction ( "conf_del_contenidoGeneradorReportes" );

function conf_del_contenidoGeneradorReportes($cre_cod) {
	$objResponse = new xajaxResponse ( );
	$accion="xajax_del_contenidoGeneradorReportes($cre_cod);";
	myAlertMSGOption($objResponse,"Desea borrar el reporte??",$accion);
	return $objResponse;
}
$xajax->registerFunction ( "del_contenidoGeneradorReportes" );

function del_contenidoGeneradorReportes($cre_cod) {
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	if(!$dbx->delete("cabecera_reportes","cre_cod=$cre_cod"))
	{
		$objResponse->alert("No se pudo borrar el reporte");
		logError("del_contenidoGeneradorReportes","ERROR:GENERADORRERPORTES004","No se pudo borrar el reporte",NULL,NULL,$dbx->str_error,$dbx->sql);
	}
	else $objResponse->call("xajax_getGeneratorTableReport()");
	return $objResponse;
}



$xajax->registerFunction ( "edit_contenidoAgregarGrupoReporte" );

function edit_contenidoAgregarGrupoReporte($cre_cod) {
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	$query= "SELECT rgg_cod,rgg_gru_cod,rgg_cre_cod FROM reporte_grupo WHERE rgg_cre_cod=$cre_cod ORDER BY rgg_gru_cod";
	$msgError="";
	$dbx=new MySQL();
	$rgg_gru_cod = "";
	$rgg_cre_cod = $cre_cod;
	$titulo = "ASIGNANDO GRUPO NUEVO";
	if (isset ( $cre_cod ) && $cre_cod != "")
	{
		if($dbx->get($query))
		{
			$rgg_gru_cod = $dbx->field ( "rgg_gru_cod" );
			//$rgg_cre_cod = $dbx->field ( "rgg_cre_cod" );
			$titulo = "SELECCIONADO GRUPO";
		}
		else{if($dbx->str_error!="")$msgError="La consulta SQL realizada tiene errores.";}
	}
	
	if($msgError=="")
	{
		$varCampoPrincipal="rgg_cod";
		$nombreTabla="reporte_grupo";
		$nombreFormulario="frm_reportes_grupo";
		$nombreSaveForm="save_columnas_GRAL";
		$divDialog=$GLOBALS['divDialog'];
		$funcionQueActualizaLista="xajax_getGeneratorTableReport";
		$campos=array(
			"rgg_gru_cod"=>array("VALOR"=>"$rgg_gru_cod","TIPO"=>"select","CONTROLAR"=>TRUE,"TITULO"=>"Grupo","OPCIONES"=>identificarMascaraDialogGRAL("SELECT gru_cod,gru_nom FROM seg_grupos ORDER BY gru_nom")),
			"rgg_cre_cod"=>array("VALOR"=>"$rgg_cre_cod","TIPO"=>"hidden","CONTROLAR"=>TRUE,"TITULO"=>"Reporte")
			);
		$my_return.=getTableBoxContentGRAL($funcionQueActualizaLista,$varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,$nombreSaveForm,$divDialog);
		getDialogShowGRAL($objResponse,$divDialog,$my_return,$titulo);
	}
	else myAlertMSG($objResponse,$msgError);
	
	return $objResponse;
}

$xajax->registerFunction ( "changeContenidoGeneradorReportes" );

function changeContenidoGeneradorReportes($codigo_principal) {
	$objResponse = new xajaxResponse ( );
	
	$dbx=new MySQL();
	$my_return ="";
	
	$my_return .= "<table class='table' width='100%' border='1' cellspacing='1' cellpadding='1'>\n";
	$my_return .= "<tr >\n";
	$my_return .= "<th width='5%'>N&deg;</th>\n";
	$my_return .= "<th width='15%'>Campo SQL</th>\n";
	$my_return .= "<th width='15%'>T&iacute;tulo</th>\n";
	$my_return .= "<th width='5%'>Formato</th>\n";
	$my_return .= "<th width='5%'>Columna Visible</th>\n";
	$my_return .= "<th width='8%'>Busqueda Visible</th>\n";
	$my_return .= "<th width='25%'>Sub Consulta</th>\n";
	$my_return .= "<th width='10%'>Mascara</th>\n";
	$my_return .= "<th width='5%'>Funciones</th>\n";
	$my_return .= "<th width='5%'>Orden</th>\n";
	$my_return .= "<th width='5%'>Agrupado</th>\n";
	
	$my_return .= "<th colspan='2'><input onClick=\"xajax_edit_columnas_generadorreportes($codigo_principal);\" align='right' class='my_button' type='button' value='(+)Columnas' /></th>\n";
	
	$my_return .= "</tr>\n";
	
	$query= "SELECT cc.cor_cod,cc.cor_nom,cc.cor_tit,cc.cor_tip,cc.cor_sql,cc.cor_vis,cc.cor_vib,cc.cor_ord,
	cc.cor_sco,cc.cor_fun,cc.cor_gru  
	FROM columnas_reporte cc 
	WHERE cc.cor_cre_cod=$codigo_principal ORDER BY cc.cor_ord";
	
	$contador=0;
	if($dbx->query($query))
	{
		while ( $dbx->get () ) {
			$contador ++;
			$cor_cod = $dbx->field ( "cor_cod" );
			$cor_nom = $dbx->field ( "cor_nom" );
			$cor_tit = $dbx->field ( "cor_tit" );
			$cor_tip = $dbx->field ( "cor_tip" );
			$cor_sql = $dbx->field ( "cor_sql" );
			$cor_vis = $dbx->field ( "cor_vis" );
			$cor_vib = $dbx->field ( "cor_vib" );
			$cor_ord = $dbx->field ( "cor_ord" );
			$cor_fun = $dbx->field ( "cor_fun" );
			$cor_sco = $dbx->field ( "cor_sco" );
			$cor_gru = $dbx->field ( "cor_gru" );
			
			$my_return .= "<tr>";
			$my_return .= "<td width='35px'>$contador</td>";
			$my_return .= "<td>".blankToNbsp($cor_nom)."</td>";
			$my_return .= "<td>".blankToNbsp($cor_tit)."</td>";
			$my_return .= "<td>".blankToNbsp($cor_tip)."</td>";
			$my_return .= "<td>".interpretarSiNo($cor_vis)."</td>";
			$my_return .= "<td>".interpretarSiNo($cor_vib)."</td>";
			$my_return .= "<td>".blankToNbsp($cor_sql)."</td>";
			$my_return .= "<td>".explotarCOR_SCO($cor_sco)."</td>";
			$my_return .= "<td>".blankToNbsp($cor_fun)."</td>";
			$my_return .= "<td>".blankToNbsp($cor_ord)."</td>";
			$my_return .= "<td>". interpretarSiNo($cor_gru)."</td>";
			if (TRUE) 
			{
				$my_return .= "<td class='tdCenter'><a href='#' onclick='xajax_edit_columnas_generadorreportes($codigo_principal, $cor_cod )'><img src='images/editar.gif' border='0' /></a></td>";
			}
			if (TRUE) 
			{
				$my_return .= "<td class='tdCenter'><a href='#' onclick='xajax_conf_del_columnas_generadorreportes($codigo_principal, $cor_cod )'><img src='images/eliminar.gif' border='0' /></a></td>";
			}
			$my_return .= "</tr>\n";
		}
	}
	else $my_return.="<tr><td colspan='10'>No se disponen de columnas para este reporte.</td><tr>\n";
	
	$objResponse->clear ( $GLOBALS['divOnChange'], "innerHTML" );
	$objResponse->assign ( $GLOBALS['divOnChange'], "innerHTML", $my_return );
	return $objResponse;
}

function explotarCOR_SCO($cor_sco)
{
	if($cor_sco!="")
	{
		$respuesta="";
		$cor_sco=explode(";",$cor_sco);
		foreach ($cor_sco as $index=>$valor)
			$respuesta.="$valor<br/>";
		return $respuesta;
	}
	else return blankToNbsp($cor_sco);
}

$xajax->registerFunction ( "conf_del_columnas_generadorreportes" );

function conf_del_columnas_generadorreportes($cor_cre_cod,$cor_cod=NULL) {
	$objResponse = new xajaxResponse ( );
	$accion="xajax_del_columnas_generadorreportes($cor_cre_cod,$cor_cod);";
	myAlertMSGOption($objResponse,"Desea borrar el archivo??",$accion);
	return $objResponse;
}
$xajax->registerFunction ( "del_columnas_generadorreportes" );

function del_columnas_generadorreportes($cor_cre_cod,$cor_cod=NULL) {
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	if(!$dbx->delete("columnas_reporte","cor_cod=$cor_cod"))
		$objResponse->alert("No se pudo borrar el archivo");
	else $objResponse->call($GLOBALS['functionOfChange']."(".$cor_cre_cod.")");
	return $objResponse;
}

$xajax->registerFunction ( "edit_columnas_generadorreportes" );

function edit_columnas_generadorreportes($cor_cre_cod,$cor_cod=NULL) {
	
	//$nameDivDialog="custom_dialog";
	$my_return = "";
	$query= "SELECT cc.cor_cod,cc.cor_nom,cc.cor_tit,cc.cor_tip,cc.cor_sql,cc.cor_vis,cc.cor_vib,
	cc.cor_ord,cc.cor_sco,cc.cor_fun,cc.cor_gru 
	FROM columnas_reporte cc 
	WHERE cc.cor_cod=$cor_cod";
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	$cor_nom = "";
	$cor_tit = "";
	$cor_tip = "";
	$cor_sql = "";
	$cor_vis = "";
	$cor_vib = "";
	$cor_ord = "";
	$cor_sco = "";
	$cor_fun = "";
	$cor_gru = "0";
	$titulo = "NUEVA COLUMNA";
	if (isset ( $cor_cod ) && $cor_cod != "")
	{
		if($dbx->get($query))
		{
			$cor_nom = $dbx->field ( "cor_nom" );
			$cor_tit = $dbx->field ( "cor_tit" );
			$cor_tip = $dbx->field ( "cor_tip" );
			$cor_sql = $dbx->field ( "cor_sql" );
			$cor_vis = $dbx->field ( "cor_vis" );
			$cor_vib = $dbx->field ( "cor_vib" );
			$cor_ord = $dbx->field ( "cor_ord" );
			$cor_sco = $dbx->field ( "cor_sco" );
			$cor_fun = $dbx->field ( "cor_fun" );
			$cor_gru = $dbx->field ( "cor_gru" );
			$titulo = "EDITAR COLUMNA";
		}
	}
	
	
	$varCampoPrincipal="cor_cod";
	$nombreTabla="columnas_reporte";
	$nombreFormulario="frm_generador";
	$nombreSaveForm="save_columnas_GRAL";
	$divDialog=$GLOBALS['divDialog'];
	$formatos=array();
	foreach (getArrayFiltros() as $index=>$valor)
		$formatos[$valor]=$valor;
	$campos=array(
		"cor_cre_cod"=>array("VALOR"=>"$cor_cre_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Codcrecod"),
		"cor_cod"=>array("VALOR"=>"$cor_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Codigo"),
		"cor_nom"=>array("VALOR"=>"$cor_nom","TIPO"=>"textfield","CONTROLAR"=>TRUE,"TITULO"=>"Campo SQL"),
		"cor_tit"=>array("VALOR"=>"$cor_tit","TIPO"=>"textfield","CONTROLAR"=>TRUE,"TITULO"=>"Titulo"),
		"cor_tip"=>array("VALOR"=>"$cor_tip","TIPO"=>"select","CONTROLAR"=>TRUE,"TITULO"=>"Formato","OPCIONES"=>$formatos),
		"cor_vis"=>array("VALOR"=>"$cor_vis","TIPO"=>"select","CONTROLAR"=>TRUE,"TITULO"=>"Columna Visible","OPCIONES"=>array("1"=>"Visible","0"=>"No visible")),
		"cor_vib"=>array("VALOR"=>"$cor_vib","TIPO"=>"select","CONTROLAR"=>TRUE,"TITULO"=>"Busqueda Visible","OPCIONES"=>array("1"=>"Visible","0"=>"No visible")),
		"cor_sql"=>array("VALOR"=>"$cor_sql","TIPO"=>"textarea","CONTROLAR"=>FALSE,"TITULO"=>"SubConsulta"),
		"cor_ord"=>array("VALOR"=>"$cor_ord","TIPO"=>"textfield","CONTROLAR"=>TRUE,"TITULO"=>"Orden"),
		"cor_sco"=>array("VALOR"=>"$cor_sco","TIPO"=>"textarea","CONTROLAR"=>FALSE,"TITULO"=>"Mascara"),
		"cor_fun"=>array("VALOR"=>"$cor_fun","TIPO"=>"select","CONTROLAR"=>FALSE,"TITULO"=>"Funciones","OPCIONES"=>array("NONE"=>"NINGUNO","MAX"=>"MAXIMO","MIN"=>"MINIMO","AVG"=>"PROMEDIO","COUNT"=>"CONTADOR","SUM"=>"SUMA")),
		"cor_gru"=>array("VALOR"=>"$cor_gru","TIPO"=>"select","CONTROLAR"=>TRUE,"TITULO"=>"Agrupaci&oacute;n","OPCIONES"=>array("1"=>"Agrupar","0"=>"No agrupar"))	
	);
	
	
	$my_return.=getTableBoxContentGRAL($GLOBALS['functionOfChange'],$varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,$nombreSaveForm,$divDialog);
	getDialogShowGRAL($objResponse,$divDialog,$my_return,$titulo);
//	$objResponse->assign ( $divDialog, "innerHTML", utf8_encode($my_return) );
//	$objResponse->script("$('#".$divDialog."').dialog({ modal: true, closeText: 'hide' ,minWidth: 400 ,title: '$titulo' });$('.ui-icon-closethick').hide();");
	
	return $objResponse;
	
}







?>