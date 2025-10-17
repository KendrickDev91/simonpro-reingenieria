<?php
$xajax->registerFunction ( "getGeneratorTableGRAL" );

function getGeneratorTableGRAL($newRange=NULL,$newPage=NULL,$order=NULL,$typeOrder="2") {

	$query=$_SESSION["query"];
	$datosProcesar=$_SESSION["datosProcesar"];
	
	
	$filtros=array();
	$titulos=array();
	$nameColumns=array();
	$anchos=array();
	$mascara=array();
	$visibilidad=array();
	$subConsulta=array();
	foreach ($datosProcesar as $index=>$valor)
	{
		$filtros[]=$valor["TIPO"];
		$titulos[]=$valor["TITULO"];
		$nameColumns[]=$valor["NOMBRECOLUMNA"];
		$anchos[]=$valor["ANCHO"];
		if(isset($valor["MASCARA"]))
			$mascara[]=$valor["MASCARA"];
		else $mascara[]="";
		if(isset($valor["VISIBLE"]))
			$visibilidad[]=$valor["VISIBLE"];
		if(isset($valor["SUB_CONSULTA"]))
			$subConsulta[]=$valor["SUB_CONSULTA"];
		else $subConsulta[]="";
	}
	
	$nombreCampoPrincipal=$_SESSION["nombreCampoPrincipal"];
	$pressTR=$_SESSION["pressTR"];
	$divTarget=$_SESSION["divTarget"];
	$divOnChange=$_SESSION["divOnChange"];
	$funcionDestino=$_SESSION["funcionDestino"];
	$functionOfChange=$_SESSION["functionOfChange"];
	$GLOBALS["divDialog"]=$_SESSION["divDialog"];
	$divDialog=$GLOBALS["divDialog"];
	
	
	$botonAgregarGrupo=$_SESSION["boton_agregar_grupo"];
	$botonAgregar=$_SESSION["boton_agregar"];
	$botonEditar=$_SESSION["boton_editar"];
	$botonEliminar=$_SESSION["boton_eliminar"];
	$matrixExport=array();
	
	$objResponse = new xajaxResponse ( );
	/*if(!isset($newRange))
		$newRange=5;*/
	$range = getRange("generator",$newRange);
	$page = getpage("generator",$newPage);
	
	$dbx = new MySQL ( );
	
	if ($range > 0) {
		$dbx->paginate = TRUE;
		$dbx->page_size = $range;
	} else {
		$page = 1;
	}
	$dbx->page = $page;
	
	//$nameColumns = getTitleColumnsQuery ( $query );
	$imgArrow="";
	
	$newType = "ASC";
	
	
	if ($typeOrder == 1) {
		$newType = "DESC";
		$imgArrow = "<img border=0 src='images/arrow_up.gif' />";
	}
	if(!isset($order))
		$order = $nameColumns[0]; 
	$query .= " ORDER BY $order $newType";
	
	
	
	$n = (($dbx->page - 1) * $dbx->page_size) + 1;
	
	$my_return="";
	$my_return.="<div style='width:95%'>";
	if ($dbx->query (  $query )) {

//		$my_return .= getInputsSearchCollapsibleGRAL($funcionDestino,$nameColumns,$titulos,$filtros);
		
		$my_return .= getPaginateGRAL($funcionDestino, $dbx, $n+$range, $page, $range );
		$my_return .= "<table class='table' width='100%' border='1' cellspacing='1' cellpadding='1'>\n";
		$my_return .= "<tr>\n";
		$my_return .= "<th>N&deg;</th>\n";
		$rowMatrixExport=array();
		
		foreach ( $nameColumns as $index => $value ) {
			if( isset($order) && $order==$value)
			{
				if($typeOrder==2)
					$imgArrow = "<img border=0 src='images/arrow_down.gif' />";
				else $imgArrow = "<img border=0 src='images/arrow_up.gif' />";
			}
			else $imgArrow="";
			$my_return .= "<th>";
			if ($newType == "ASC") {
				$my_return .= "<span class='my_href' onClick=\"$funcionDestino($range,$page,'$value',1);\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>".$titulos[$index]."</strong></td><td>$imgArrow</td></tr></table>";
				$my_return .= "</span>";
			} else {
				$my_return .= "<span class='my_href' onClick=\"$funcionDestino($range,$page,'$value',2);\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>".$titulos[$index]."</strong></td><td>$imgArrow</td></tr></table>";
				$my_return .= "</span>";
			}
			$my_return .= "</th>\n";
			$rowMatrixExport["$index"]="$value";
		}
		
		$my_return .= "<th colspan='2'><input onClick=\"$botonAgregar\" align='right' class='my_button' type='button' value='(+)Agregar' /></th>\n";
	
		
		$matrixExport[]=$rowMatrixExport;
		$my_return .= "</tr>\n";
		
		while ( $dbx->get () ) {
			
			$my_return .= "<tr onmouseover=\"mOver(this)\" onmouseout=\"mOut(this)\" onClick=\"mOverSelect(this);".($pressTR?" $functionOfChange(".$dbx->field ( "$nombreCampoPrincipal" ).")":"")."\">\n";
			$my_return .= "<td >" . $n ++ . "</td>";
			foreach ( $nameColumns as $index => $value ) {
				
				
					if(isset($mascara[$index]) && $mascara[$index]!="")
						$my_return .= "<td width='".$anchos[$index]."'>" . ($dbx->field ( "$value" )==""?"&nbsp;":$mascara[$index][$dbx->field ( "$value" )]) . "</td>\n";
					else{
						if(isset($subConsulta[$index]) && $subConsulta[$index]!="")
						{
							$sql=$subConsulta[$index];
							$campoPrincipal=$dbx->field ( "$nombreCampoPrincipal" );
							$my_return.="<td width='".$anchos[$index]."'>" .getTableSubConsulta($sql,$campoPrincipal) . "</td>\n";;
						}
						else $my_return .= "<td width='".$anchos[$index]."'>" . ($dbx->field ( "$value" )==""?"&nbsp;":$dbx->field ( "$value" )) . "</td>\n";
					}
				
				$rowMatrixExport["$index"]="$value";
			}
			$codPrincipalTemp = $dbx->field ( $nombreCampoPrincipal );
			if (TRUE) {
//				$objResponse->alert($codPrincipalTemp);
				$botonAgregarGrupoTemp = reemplazarToken($botonAgregarGrupo , $codPrincipalTemp);
				$my_return .= "<td class='tdCenter'><a href='#' onclick=\"$botonAgregarGrupoTemp\" ><img src='images/seg_usuarios.gif' border='0' width='20' /></a></td>";
			}
			if (TRUE) {
//				$objResponse->alert($codPrincipalTemp);
				$botonEditarTemp = reemplazarToken($botonEditar , $codPrincipalTemp);
				$my_return .= "<td class='tdCenter'><a href='#' onclick=\"$botonEditarTemp\" ><img src='images/editar.gif' border='0' /></a></td>";
			}
			if (TRUE) {
				$botonEliminarTemp = reemplazarToken($botonEliminar,$codPrincipalTemp);
				$my_return .= "<td class='tdCenter'><a href='#' onclick=\"$botonEliminarTemp\"><img src='images/eliminar.gif' border='0' /></a></td>";
			}
			
			$my_return .= "</tr>\n";
			
			$matrixExport[]=$rowMatrixExport;
		}
		$my_return .= "</table>\n";
		$my_return .= getPaginateGRAL ($funcionDestino, $dbx, $n, $page, $range );
	
	} else {
		if (isNotEmpty ( $dbx->str_error ))
			$my_return = 'ERROR DE CONSULTA<br>' . $dbx->str_error;
		else
		{
			$my_return .= "<table class='table' width='100%' border='1' cellspacing='1' cellpadding='1'>\n";
			$my_return .= "<tr>\n";
			$my_return .= "<th>N&deg;</th>\n";
			$contColumnas=1;
			foreach ( $nameColumns as $index => $value ) {
				if(isset($visibilidad[$index])&& $visibilidad[$index])
				{
					$my_return .= "<th>";
					
					$my_return .= "<strong>".$titulos[$index]."</strong>";
				
					$my_return .= "</th>\n";
				}
			}
			$my_return .= "</tr>\n";
			$my_return .= "<tr><td colspan='".(count($nameColumns)+1)."'>Sin registros encontrados<td></tr>\n";
			$my_return .= "</table>\n";
			
			//$my_return = 'CONSULTA VACIA';
		}
	}
	$my_return.="</div>";
	$my_return.="<br/>";
	$my_return.="<div id='$divOnChange' style='width:95%'></div>";
	//$my_return.="<div id='$divDialog' class='my-dialog'></div>";
	$my_return.="<div id='msg_dialog'></div>";

	$objResponse->clear ( $divTarget ,"innerHTML" );
	$objResponse->assign ( $divTarget, "innerHTML", $my_return );
	$objResponse->script("var CollapsiblePanel1 = new Spry.Widget.CollapsiblePanel('divInputsSearchReport');");
	//$objResponse->call("new Spry.Widget.CollapsiblePanel(\"divInputsSearchReport\")");
	
	
	return $objResponse;
}
function reemplazarToken($funcion,$valor)
{
	return str_replace("token",$valor,$funcion);
}
function getTableSubConsulta($sql,$campoPrincipal)
{
	$dbu=new MySQL();
	$my_return="";
	
	
	$sql=reemplazarToken($sql,$campoPrincipal);
	
	if($dbu->query($sql))
	{
		while($dbu->get())
		{
			$esPrimero=TRUE;
			foreach ($dbu->fields as $index=>$valor)
			{
				if (! is_integer ( $index )) 
				{
					if($esPrimero)
					{
						$my_return.="<br>*$valor";
						$esPrimero=FALSE;
					}
					else $my_return.=",$valor";
				
				}
				
			}
		}
	}
	else if($dbu->str_error!="")
		logError("getTableSubConsulta","ERROR:GENERADORRERPORTES003","Sub consula mal construida =>($sql => $campoPrincipal)",NULL,NULL,$dbu->str_error,$dbu->sql);
	return $my_return;
}
function getTableBoxContentGRAL($funcionOfChange,$varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,$nombreSaveForm,$divDialog)
{
	$my_return = "";
	$my_return .= "<form name=\"$nombreFormulario\" id=\"$nombreFormulario\" onSubmit=\"return false;\">";
	$my_return .= "<input name='funcion_of_change' type='hidden' value='$funcionOfChange'>";
	$my_return .= "<input name='nombre_formulario' type='hidden' value='$nombreFormulario'>";
	foreach ($campos as $index=>$valor)
		if($valor["CONTROLAR"])
		$my_return .= "<input name='controlar_$index' type='hidden' value='".$valor["TITULO"]."'>";
	$my_return .= getHiddensGRAL($campos["$varCampoPrincipal"]["VALOR"],"$varCampoPrincipal","$nombreTabla");
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	$my_return .= "<th colspan='2' align='right'>";
	$my_return .= "<a href='#' onClick=\"my_submit('$nombreSaveForm','$nombreFormulario');\" ><img border=0 width='25px' src='images/btnGuardar.gif' /></a>";
	$my_return .= "&nbsp;&nbsp;";
	$my_return .= "<a href='#' onclick=\" $('#".$divDialog."').dialog('destroy'); \" ><img border=0 width='25px' src='images/btnCerrar.gif' /></a>";
	$my_return .= "</th>";
	$my_return .= "</tr>";
	foreach ($campos as $index=>$valor)
	{
		$my_return .= "<tr>";
		switch ($valor["TIPO"])
		{
			case "hidden":$my_return .= "<input name='$index' type='hidden' value='".$valor["VALOR"]."'>\n";
			break;
			case "textfield":$my_return .= "<td width='30%' class='rotulo'>".$valor["TITULO"].":</td>";
							$my_return .= "<td width='70%'><input class='inputbox' name='$index' id='$index' type='text' value='".$valor["VALOR"]."'/></td>";
			break;
			case "select":$my_return .= "<td width='30%' class='rotulo'>".$valor["TITULO"].":</td>";
						$my_return .= "<td width='70%'>";
						$my_return .= "<select name='$index' id='$index' class='selectbox'>";
						foreach($valor["OPCIONES"] as $index_s=>$valor_s)
						{
							$checked = "";
							if ($index_s == $valor["VALOR"])
								$checked = " selected='selected' ";
							$my_return .= "<option value='$index_s' $checked>$valor_s</option>\n";
						}
						$my_return .= "</select>";
						$my_return .= "</td>";
			break;
			case "textarea":$my_return .= "<td width='30%' class='rotulo'>".$valor["TITULO"].":</td>";
							$my_return .= "<td width='70%'><textarea class='textareabox' rows='8' cols='30' name='$index'  id='$index'/>".$valor["VALOR"]."</textarea></td>";
			break;
			case "date":$my_return .= "<td width='30%' class='rotulo'>".$valor["TITULO"].":</td>";
							$my_return .= "<td width='70%'><textarea class='textareabox' rows='8' cols='30' name='$index'  id='$index'/>".$valor["VALOR"]."</textarea></td>";
			break;
		}
		$my_return .= "</tr>\n";
	}
	
	
	$my_return .= "</table>";
	$my_return .= "</form>";
	
	return $my_return;
}
function getDialogShowGRAL($objResponse,$divTarget,$my_return,$titulo)
{
	$objResponse->assign ( $divTarget, "innerHTML", utf8_encode($my_return) );
	$objResponse->script("$('#".$divTarget."').dialog({ modal: true, closeText: 'hide' ,minWidth: 400 ,title: '$titulo' });$('.ui-icon-closethick').hide();");
	
}
function getHiddensGRAL($codigo,$nombreCampo,$tabla)
{
	$my_return="";
	$my_return .= "<input name='$nombreCampo' type='hidden' value='" . $codigo . "'>";
	$my_return .= "<input name='nombre_c' type='hidden' value='$nombreCampo'>";
	$my_return .= "<input name='nombre_t' type='hidden' value='".encode64Level("$tabla",8)."'>";
	return $my_return;
}

$xajax->registerFunction ( "save_columnas_GRAL" );

function save_columnas_GRAL($data) {
	
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	$funcionOfChange=$data["funcion_of_change"];
	$nombreFormulario=$data["nombre_formulario"];
	$nombreCampoPrincipal=$data['nombre_c'];
	$nombreTabla=decode64Level($data['nombre_t'],8);
	$codigo=$data["$nombreCampoPrincipal"];
	$msg="";
	$type="new";
	//$dd="";
	foreach ($data as $index=>$valor)
	{
		//$dd.="$index=>$valor\n";
		//$objResponse->alert("$index=>$valor");
		if (preg_match ( "/controlar_/i", $index ))
		{
			
			$valorTemp=$data[str_replace("controlar_","",$index)];
			if(!isset($valorTemp) || $valorTemp=="")
			{
				$msg .= "- No se lleno el campo \"$valor\"\n";
			} 
		}
	}
	//$objResponse->alert($dd);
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
					$msg = "- No se pudo insertar los datos introducidos.\n";
					logError("save_columnas_GRAL","ERROR:GENERADORRERPORTES001","No se pudo insertar los datos introducidos",$data,NULL,$dbx->str_error,$dbx->sql);
				break;
			case "edit" :
				$dbx->update( "$nombreTabla" , "$nombreCampoPrincipal=$codigo");
				foreach ( $data as $index => $valor ) {
					$dbx->edit ( $index, htmlentities(utf8_decode($valor)) );
					
				}
				if (! $dbx->update())
					$msg = "- No se pudo actualizar los datos introducidos.\n";
					logError("save_columnas_GRAL","ERROR:GENERADORRERPORTES002","No se pudo actualizar los datos introducidos",$data,NULL,$dbx->str_error,$dbx->sql);
				break;
		}
	}
	if($msg!="")
	{
		$objResponse->alert("Se presentaron los sgtes errores:\n".$msg);
		//$objResponse->call("$('#".$GLOBALS["divDialog"]."').dialog('close')");
		//@todo Esta seccion es personalizable para el retorno y actualizacion de lo ingresado
		
	}
	else
	{
		$objResponse->call("$('#".$GLOBALS["divDialog"]."').dialog('destroy')");
		//$objResponse->call("$('#".$GLOBALS["divDialog"]."').attr('id','')");
		$objResponse->call("$('#".$nombreFormulario."').attr('id','')");
		$objResponse->call("$funcionOfChange(".$data['cor_cre_cod'].")");
	}
	
	
	
	return $objResponse;
}


function getPaginateGRAL($funcionDestino,$dbx, $n, $keyPaginate, $range) {
	
	
	$my_paginate = "<span class=\"txt_link\">";
	
	$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
	
	$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	if ($keyPaginate > 1)
		$my_paginate .= "<a  href='#' onclick=\"$funcionDestino($range," . ($keyPaginate - 1) . ")\"><span style='font-size:16px'>&laquo;</span></a> ";
	
	$my_paginate .= "P&aacute;gina " . $keyPaginate . " de " . (($keyPaginate>0 && $range==0)?"1":$dbx->num_pages);
	
	if ($keyPaginate < $dbx->num_pages)
		$my_paginate .= " <a  href='#' onclick=\"$funcionDestino($range," . ($keyPaginate + 1) . ")\"><span style='font-size:16px'>&raquo;</span></a>";
	
	$my_paginate .= getRangesComboBoxGRAL($funcionDestino,$range);
	
	//$my_paginate .= getButtonsExport($numSQL,$titleDocument,$queryPartes);
	
	$my_paginate .= "</span>";
	
	$my_return = "";
	
	$my_return .= "<fieldset class=\"field_view_report\">";
	
	$my_return .= "<div id=\"div_pag\">" . $my_paginate . "</div>";
	
	$my_return .= "</fieldset>";
	
	return $my_return;
}
function getRangesComboBoxGRAL($funcionDestino,$range)
{
	$ranges = array ( "5" => "5","10" => "10", "20" => "20", "0" => "TODO" );
	$my_return = "";
	$my_return .= "<label>Nro.registros\n";
	$my_return .= "<select name='rangeComboBox' onChange=\"$funcionDestino(this.value)\">\n";
	foreach ( $ranges as $index => $valor ) {
		$selected = "";
		if ($range == $index)
			$selected = " selected='selected' ";
		$my_return .= "<option $selected value='$index'>$valor</option>\n";
	}
	$my_return .= "</select>\n";
	$my_return .= "</label>";
	return $my_return;
}
function getInputsSearchCollapsibleGRAL($funcionDestino,$nameColumns,$titles,$filtros)
{
	
	$contenido = getContentSearchGRAL($funcionDestino,$nameColumns,$titles,$filtros);
	$my_return = "";
	$my_return .= "<div id='divInputsSearchReport' class='CollapsiblePanel'>\n";
	$my_return .= "<div class='CollapsiblePanelTab' tabindex='0'>Búsqueda Avanzada</div>\n";
	$my_return .= "<div class='CollapsiblePanelContent'>$contenido</div>\n";
	$my_return .= "</div>\n";
	return $my_return;
	
}
function getContentSearchGRAL($funcionDestino,$nameColumns,$titles,$filtros)
{
	$my_return="";
	$my_return .= "<form  name=\"frm_search\" id=\"frm_search\" onSubmit=\"return false;\">";
	$my_return .= "<table width='100%' border='1' cellspacing='1' cellpadding='1' class='table'>\n";
	$my_return .= "<tr>";
	
	$countColumns=1;
	foreach($nameColumns AS $index=>$valor)
	{
		$my_return .= "<td>";
		$inputType="";
		
		$inputType .= "<input name='base_$valor' type='hidden' value='$valor'>\n";
		$inputType .= "<input name='filtro_$valor' type='hidden' value='".$filtros[$index]."'>\n";
		switch ($filtros[$index])
		{
			case "normal":
			$inputType .= "<div style='display:inline-block; width:100px;'> <strong>".$titles[$index].":</strong></div><div style='display:inline-block;'><input name='$valor' type='text' value='' size='20' maxlength='30' /></div>";
			break;
			case "porcentaje":
			$inputType .= "<div style='display:inline-block; width:100px;'> <strong style='width:30px;'>".$titles[$index].":</strong></div>";
			$inputType .= "<div style='display:inline-block;'><input name='$valor' type='text' value='' size='20' maxlength='30' onKeyPress='return vDecimal(event);'/>";
			$inputType .= "<select name='select_$valor'>";
			$inputType .= "<option selected='selected' value='mayor'>&#62;=</option>\n";
			$inputType .= "<option value='menor'>&#60;=</option>\n";
			$inputType .= "</select>";
			$inputType .= "</div>";
			break;
			
			case "dinero":
			$inputType .= "<div style='display:inline-block; width:100px;'> <strong style='width:30px;'>".$titles[$index].":</strong></div>";
			$inputType .= "<div style='display:inline-block;'><input name='$valor' type='text' value='' size='20' maxlength='30' onKeyPress='return vDecimal(event);'/>";
			$inputType .= "<select name='select_$valor'>";
			$inputType .= "<option selected='selected' value='mayor'>&#62;=</option>\n";
			$inputType .= "<option value='menor'>&#60;=</option>\n";
			$inputType .= "</select>";
			$inputType .= "</div>";
			break;
			
			case "entero":
			$inputType .= "<div style='display:inline-block; width:100px;'> <strong style='width:30px;'>".$titles[$index].":</strong></div>";
			$inputType .= "<div style='display:inline-block;'><input name='$valor' type='text' value='' size='20' maxlength='30' onKeyPress='return vDecimal(event);'/>";
			$inputType .= "<select name='select_$valor'>";
			$inputType .= "<option selected='selected' value='mayor'>&#62;=</option>\n";
			$inputType .= "<option value='menor'>&#60;=</option>\n";
			$inputType .= "</select>";
			$inputType .= "</div>";
			break;
			
			case "fecha":
			$inputType .= "<div style='display:inline-block; width:100px;'> <strong style='width:30px;'>".$titles[$index].":</strong></div>";
			$inputType .= "<div style='display:inline-block;'><input name='$valor' id='$valor' type='text' value='' size='20' maxlength='30' onKeyPress='return vFechaQuery(event);'/>";
			$inputType .= "<select name='select_$valor'>";
			$inputType .= "<option selected='selected' value='mayor'>&#62;=</option>\n";
			$inputType .= "<option value='menor'>&#60;=</option>\n";
			$inputType .= "</select>";
			$inputType .= "<script>iniDatePicker('$valor');</script>";
			$inputType .= "</div>";
			break;
			default: $inputType="";break;
		}
		$my_return.=$inputType;
		$my_return .= "</td>";
		if($countColumns%3==0)
		{
			$my_return .= "</tr>";
			$my_return .= "<tr>";		
		}
		$countColumns++;
	}
	$my_return .= "</tr>";
	$my_return .= "</table>";
	$my_return .= "<input name='funcion_destino_search' type='hidden' value='$funcionDestino'>";
	$my_return .= "<a href='#' onClick=\"my_submit('search','frm_search');\" >Buscar<img border=0 style='margin-top: 5px;' src='images/buscar.png' /></a>";
		
	$my_return .= "</form>";
	return $my_return;	
}


function myAlertMSG($objResponse,$msg,$divTarget="msg_dialog"){
	
	$objResponse->assign ( "$divTarget", "innerHTML", utf8_encode($msg) );
	$objResponse->script("$( '#$divTarget' ).dialog();");
	
	$objResponse->script("$( '#$divTarget' ).dialog( 'option', 'buttons', [
    {
        text: 'Aceptar',
        click: function() { $(this).dialog( 'destroy' ); }
    }
	] );");
	
	$objResponse->script("$( '#$divTarget' ).dialog( 'option', 'title', 'Alerta' );");
	$objResponse->script("$( '#$divTarget' ).dialog( 'option', 'modal', true );");
	$objResponse->script("$( '.ui-icon-closethick').hide();");
	
	$objResponse->script("$( '.ui-dialog-buttonpane').attr('class','ui-helper-clearfix');");
	$objResponse->script("$( '.ui-dialog-buttonset').attr('align','center');");
}
function myAlertMSGOption($objResponse,$msg,$accion="",$divTarget="msg_dialog"){
	
	$objResponse->assign ( "$divTarget", "innerHTML", utf8_encode($msg) );
	$objResponse->script("$( '#$divTarget' ).dialog();");
	
	$objResponse->script("$( '#$divTarget' ).dialog( 'option', 'buttons', [
    {
        text: 'Aceptar',
        click: function() { $(this).dialog( 'destroy' );$accion }
		
    },
    {
		text: 'Cancelar',
        click: function() { $(this).dialog( 'destroy' ); }
    }
	] );");
	
	$objResponse->script("$( '#$divTarget' ).dialog( 'option', 'title', 'Alerta' );");
	$objResponse->script("$( '#$divTarget' ).dialog( 'option', 'modal', true );");
	$objResponse->script("$( '.ui-icon-closethick').hide();");
	
	$objResponse->script("$( '.ui-dialog-buttonpane').attr('class','ui-helper-clearfix');");
	$objResponse->script("$( '.ui-dialog-buttonset').attr('align','center');");
}
function identificarMascaraDialogGRAL($mascara)
{
	$mascarasResultado="";
	$esSelect=FALSE;
	$esFROM=FALSE;
	if (preg_match ( "/select/i", strtolower($mascara)))
		$esSelect=TRUE;
	if (preg_match ( "/from/i", strtolower($mascara)))
		$esFROM=TRUE;
	if($esSelect && $esFROM)
	{
		
		$dbx=new MySQL();
		if($dbx->query($mascara))
		{
			while ($dbx->get())
			{
				$contador=0;
				$valorCod=$valorView="";
				
				foreach ( $dbx->fields as $index => $value ) {
					
					if (! is_integer ( $index )) 
					{
						if($contador==0)
							$valorCod=$dbx->field ( $index );
						if($contador==1)
							$valorView=$dbx->field ( $index );
						$contador++;
						if($contador==2)
						{
							$mascarasResultado[$valorCod]=$valorView;				
							break;
						}
					}
					
				}
			}
		}
		
	}
	else $mascarasResultado=$mascara;
	return $mascarasResultado;
}
/*function getPage($key, $newPage) {
	$page = 1;
	
	if (isNotEmpty ( $key )) {
		if (isNotEmpty ( $newPage )) {
			$_SESSION ["page_$key"] = $newPage;
			$page = $_SESSION ["page_$key"];
		} else {
			if (isset ( $_SESSION ["page_$key"] ))
				$page = $_SESSION ["page_$key"];
		}
	}
	return $page;
}
function getRange($key, $newRange) {
	$range = 10;
	if (isNotEmpty ( $key )) {
		if (isNotEmpty ( $newRange )) {
			$_SESSION ["range_$key"] = $newRange;
			$range = $_SESSION ["range_$key"];
		} else {
			if (isset ( $_SESSION ["range_$key"] )) {
				$range = $_SESSION ["range_$key"];
			}
		}
	}
	return $range;
}*/

?>