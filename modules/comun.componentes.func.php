<?php



function transmisionDatos(
$objResponse,$range,$page,$order,$typeOrder,
$tituloSector=NULL,$query,$datosProcesar,$nombreCampoPrincipal=NULL,$pressTR=NULL,
$divTarget=NULL,$divOnChange=NULL,
$funcionDestino=NULL,$functionOfChange=NULL,$divDialog=NULL,
$botonAgregar=NULL,$botonEditar=NULL,$botonEliminar=NULL,
$codPermisoMostrar=-1,$codPermisoAgregar=-1,$codPermisoEditar=-1,$codPermisoEliminar=-1,
$colorR1=NULL,$colorG1=NULL,$colorB1=NULL,$colorR2=NULL,$colorG2=NULL,$colorB2=NULL) 
{
	
	if (check_access_opc ( $codPermisoMostrar ) == TRUE) {
	
		$filtros=array();
		$titulos=array();
		$nameColumns=array();
		$anchos=array();
		$mascara=array();
		$visibilidad=array();
	
		foreach ($datosProcesar as $index=>$valor)
		{
			$filtros[]=$valor["TIPO"];
			$titulos[]=$valor["TITULO"];
			$nameColumns[]=$valor["NOMBRECOLUMNA"];
			$anchos[]=$valor["ANCHO"];
			$mascara[]=identificarMascaraComun($valor["MASCARA"]);
			$tipo[]=$valor["FORMATO"];
			$visibilidad[]=$valor["VISIBLE"];
			
		}
	
		$matrixExport=array();
	
		$dbx = new MySQL ( );
		
		if ($range > 0) {
			$dbx->paginate = TRUE;
			$dbx->page_size = $range;
		} else {
			$page = 1;
		}
		$dbx->page = $page;
		
		$imgArrow="";
		
		$newType = "ASC";
		
		
		if ($typeOrder == 1 ) {
			$newType = "DESC";
			$imgArrow = "<img border=0 src='images/arrow_up.gif' />";
		}
		if(!isset($order) || $order=="")
			$order = $nameColumns[0]; 
		$query .= " ORDER BY $order $newType";
		$n = (($dbx->page - 1) * $dbx->page_size) + 1;
		
		$my_return="";
		
		if(isset($tituloSector))
			$my_return.="<label class='titulo-tabla'>$tituloSector</label>";
		$my_return.="<div style='width:100%'>";
		if ($dbx->query (  $query )) {
	
	//		$my_return .= getInputsSearchCollapsibleGRAL($funcionDestino,$nameColumns,$titulos,$filtros);
			
			//$my_return .= getPaginateComun($funcionDestino, $dbx, $n+$range, $page, $range );
			$my_return .= "<table class='table' width='100%' border='1' cellspacing='1' cellpadding='1'>\n";
			$my_return .= "<tr>\n";
			$my_return .= "<th width='3%'>N&deg;</th>\n";
			$rowMatrixExport=array();
			
			foreach ( $nameColumns as $index => $value ) {
				if(isset($visibilidad[$index])&& $visibilidad[$index])
				{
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
			}
			
			
			if (check_access_opc ( $codPermisoAgregar) == TRUE && isset($botonAgregar)) 
				$my_return .= "<th colspan='2' width='5%'><input onClick=\"$botonAgregar\" align='right' class='my_button' type='button' value='(+)Agregar' /></th>\n";
			else $my_return .= "<th colspan='2' width='5%'>&nbsp;</th>\n";
			
			$matrixExport[]=$rowMatrixExport;
			$my_return .= "</tr>\n";
			$colores=" onmouseover=\"mOver(this)\" onmouseout=\"mOut(this)\" onClick=\"mOverSelect(this); ";
			if(coloresActivados($colorR1,$colorG1,$colorB1,$colorR2,$colorG2,$colorB2))
			{
				$colores=" onmouseover=\"mOverColor(this,$colorR1,$colorG1,$colorB1,$colorR2,$colorG2,$colorB2)\" 
				onmouseout=\"mOutColor(this,$colorR1,$colorG1,$colorB1,$colorR2,$colorG2,$colorB2)\" 
				onClick=\"mOverSelectColor(this,$colorR1,$colorG1,$colorB1,$colorR2,$colorG2,$colorB2); ";		
			}
			
			while ( $dbx->get () ) {
				$linkChangeTemp = reemplazarTokenComun($functionOfChange , $dbx->field ( "$nombreCampoPrincipal" ));
				
				$my_return .= "<tr $colores \">\n";
				$my_return .= "<td >" . $n ++ . "</td>";
				foreach ( $nameColumns as $index => $value ) {
					if(isset($visibilidad[$index])&& $visibilidad[$index])
					{
						
						if($mascara[$index]!=""){
							$valTemp=($dbx->field ( "$value" )==""?"&nbsp;":getValorMascaraComun($mascara[$index],$dbx->field ( "$value" )));
							$my_return .= "<td width='".$anchos[$index]."' onClick=\"".($pressTR?" $linkChangeTemp":"")."\">" .getFormatoColumna($valTemp,$tipo[$index])  . "</td>\n";
						}
						else {
							$valTemp=($dbx->field ( "$value" )==""?"&nbsp;":$dbx->field ( "$value" ));
							$my_return .= "<td width='".$anchos[$index]."' onClick=\"".($pressTR?" $linkChangeTemp":"")."\">" . getFormatoColumna($valTemp,$tipo[$index])  . "</td>\n";
						}
						$rowMatrixExport["$index"]="$value";
					}
					/*if(isset($visibilidad[$index])&& $visibilidad[$index])
					{
						if($mascara[$index]!="")
							$my_return .= "<td width='".$anchos[$index]."'>" . ($dbx->field ( "$value" )==""?"&nbsp;":$mascara[$index][$dbx->field ( "$value" )]) . "</td>\n";
						else $my_return .= "<td width='".$anchos[$index]."'>" . ($dbx->field ( "$value" )==""?"&nbsp;":$dbx->field ( "$value" )) . "</td>\n";
						$rowMatrixExport["$index"]="$value";
					}*/
				}
				$codPrincipalTemp = $dbx->field ( $nombreCampoPrincipal );
				if (check_access_opc ( $codPermisoEditar) == TRUE && isset($botonEditar)) {
					$botonEditarTemp = reemplazarTokenComun($botonEditar , $codPrincipalTemp);
					$my_return .= "<td class='tdCenter'><a href='#' onclick=\"$botonEditarTemp\" ><img src='images/editar.gif' border='0' /></a></td>";
				}
				if (check_access_opc ( $codPermisoEliminar ) == TRUE && isset($botonEliminar)) {
					$botonEliminarTemp = reemplazarTokenComun($botonEliminar,$codPrincipalTemp);
					$my_return .= "<td class='tdCenter'><a href='#' onclick=\"$botonEliminarTemp\"><img src='images/eliminar.gif' border='0' /></a></td>";
				}
				
				$my_return .= "</tr>\n";
				
				$matrixExport[]=$rowMatrixExport;
			}
			$my_return .= "</table>\n";
			$my_return .= getPaginateComun ($funcionDestino, $dbx, $n, $page, $range );
		
		} else {
			if (isNotEmpty ( $dbx->str_error ))
				$my_return = 'ERROR DE CONSULTA<br>' . $dbx->str_error."<br>".$dbx->sql;
			else
			{
				$my_return .= "<table class='table' width='100%' border='1' cellspacing='1' cellpadding='1'>\n";
				$my_return .= "<tr>\n";
				$my_return .= "<th width='3%'>N&deg;</th>\n";
				$contColumnas=1;
				foreach ( $nameColumns as $index => $value ) {
					if(isset($visibilidad[$index])&& $visibilidad[$index])
					{
						$my_return .= "<th>";
						
						$my_return .= "<strong>".$titulos[$index]."</strong>";
					
						$my_return .= "</th>\n";
					}
				}
				if (check_access_opc ( $codPermisoAgregar) == TRUE && isset($botonAgregar)) 
					$my_return .= "<th width='5%'><input onClick=\"$botonAgregar\" align='right' class='my_button' type='button' value='(+)Agregar' /></th>\n";
				$my_return .= "</tr>\n";
				$my_return .= "<tr><td colspan='".(count($nameColumns)+1)."'>Sin registros encontrados<td></tr>\n";
				$my_return .= "</table>\n";
				
				//$my_return = 'CONSULTA VACIA';
			}
		}
		$my_return.="</div>";
		$my_return.="<br/>";
		
		if(isset($divOnChange))
			$my_return.="<div id='$divOnChange' style='width:100%'></div>";
//		$my_return.="<div id='$divDialog' class='my-dialog'></div>";
		$my_return.="<div id='msg_dialog'></div>";
	
		$objResponse->clear ( $divTarget ,"innerHTML" );
		$objResponse->assign ( $divTarget, "innerHTML", $my_return );
		
		
		$objResponse->script("var CollapsiblePanel1 = new Spry.Widget.CollapsiblePanel('divInputsSearchReport');");
		//$objResponse->call("new Spry.Widget.CollapsiblePanel(\"divInputsSearchReport\")");
		
		
	}
	else
	{
		$objResponse->clear ( $divTarget ,"innerHTML" );
		$objResponse->assign ( $divTarget, "innerHTML", "No tiene permisos para visulizar esta secci&oacute;n" );
	}
	
}
function coloresActivados($colorR1,$colorG1,$colorB1,$colorR2,$colorG2,$colorB2)
{
	if(isset($colorR1) && isset($colorG1) && isset($colorB1) && isset($colorR2) && isset($colorG2) && isset($colorB2) )
		return TRUE;
	else return FALSE;
}
function reemplazarTokenComun($funcion,$valor)
{
	if(isset($funcion))
		return str_replace("token",$valor,$funcion);
	else return "";
}

function getTableBoxContentComun($varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,$nombreSaveForm,$divDialog,$objResponse=NULL,$myReturnExtra="")
{
	$my_return = "";
	$my_return .= "<form name=\"$nombreFormulario\" id=\"$nombreFormulario\" onSubmit=\"return false;\">";
	//$my_return .= "<input name='funcion_of_change' type='hidden' value='$funcionOfChange'>";
	$my_return .= "<input name='nombre_formulario' type='hidden' value='$nombreFormulario'>";
	$my_return .= "<input name='div_dialog' type='hidden' value='$divDialog'>";
	/*if(isset($pro_cod))
	{
		$my_return .= "<input name='campo_pro_cod' type='hidden' value='$campo_pro_cod'>";
		$my_return .= "<input name='pro_cod' type='hidden' value='$pro_cod'>";
	}*/
	foreach ($campos as $index=>$valor)
		if($valor["CONTROLAR"])
			$my_return .= "<input name='controlar_$index' type='hidden' value='".$valor["TITULO"]."'>";
	$my_return .= getHiddensComun($campos["$varCampoPrincipal"]["VALOR"],"$varCampoPrincipal","$nombreTabla");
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
		
		switch ($valor["TIPO"])
		{
			case "hidden":
				$my_return .= "<tr>";
				$my_return .= "<td colspan='2'><input name='$index' id='$index' type='hidden' value='".$valor["VALOR"]."'></td>\n";
				$my_return .= "</tr>\n";
			break;
			case "textfield":
							$my_return .= "<tr>";
							$my_return .= "<td width='20%' class='rotulo'>".$valor["TITULO"].":</td>";
							$my_return .= "<td width='80%'><input class='inputbox' name='$index' id='$index' type='text' value='".$valor["VALOR"]."'/></td>";
							$my_return .= "</tr>\n";
			break;
			case "textfield_numerico":
							$my_return .= "<tr>";
							$my_return .= "<td width='20%' class='rotulo'>".$valor["TITULO"].":</td>";
							$my_return .= "<td width='80%'><input class='inputbox' name='$index' id='$index' type='text' value='".$valor["VALOR"]."' onKeyPress='return vDecimal(event);'/></td>";
							$my_return .= "</tr>\n";
			break;
			case "textfield_disabled":
							$my_return .= "<tr>";
							$my_return .= "<td width='20%' class='rotulo' >".$valor["TITULO"].":</td>";
							$my_return .= "<td width='80%'><input class='inputbox' disabled type='text' value='".$valor["VALOR"]."' onKeyPress='return vDecimal(event);'/>
							<input  name='$index' id='$index' type='hidden' value='".$valor["VALOR"]."' /></td>";
							$my_return .= "</tr>\n";
			break;
			case "propuesta":
							$my_return .= "<tr>";
							$my_return .= "<td width='20%' class='rotulo'>".$valor["TITULO"].":</td>";
							$my_return .= "<td width='80%'><input class='inputbox'  type='text' disabled value='".$valor["VALOR"]."'/></td>";
							$my_return .= "</tr>\n";
			break;
			case "select":
						$my_return .= "<tr>";
						$my_return .= "<td width='20%' class='rotulo'>".$valor["TITULO"].":</td>";
						$my_return .= "<td width='80%'>";
						$my_return .= "<select name='$index' id='$index' class='selectbox'>";
						$my_return .= "<option value=''></option>\n";
						foreach($valor["OPCIONES"] as $index_s=>$valor_s)
						{
							$checked = "";
							if ($index_s == $valor["VALOR"])
								$checked = " selected='selected' ";
							$my_return .= "<option value='$index_s' $checked>$valor_s</option>\n";
						}
						$my_return .= "</select>";
						$my_return .= "</td>";
						$my_return .= "</tr>\n";
			break;
			case "textarea":
							$my_return .= "<tr>";
							$my_return .= "<td width='20%' class='rotulo'>".$valor["TITULO"].":</td>";
							$my_return .= "<td width='80%'><textarea class='textareabox' rows='3' cols='30' name='$index'  id='$index'/>".$valor["VALOR"]."</textarea></td>";
							$my_return .= "</tr>\n";
			break;
			case "textarea_disabled":
							$my_return .= "<tr>";
							$my_return .= "<td width='20%' class='rotulo'>".$valor["TITULO"].":</td>";
							$my_return .= "<td width='80%'><textarea class='textareabox' rows='3' cols='30' name='dis_$index' id='dis_$index' disabled/>".$valor["VALOR"]."</textarea>
							<input  name='$index' id='$index' type='hidden' value='".$valor["VALOR"]."' />
							</td>";
							$my_return .= "</tr>\n";
			break;
			case "fecha":
						$my_return .= "<tr>";
						$my_return .= "<td width='20%' class='rotulo'>".$valor["TITULO"].":</td>";
						$my_return .= "<td width='80%'><input name='$index' id='$index' type='text' value='".$valor["VALOR"]."' size='20' maxlength='30'  onKeyPress='return vFechaQuery(event);'/>
							<script language='javascript'>							
								iniDatePicker('$index');	
							</script>
						</td>";
						$my_return .= "</tr>\n";
			break;
		
			case "zona":
				$nombre_campos=explode(";",$index);
				$datos=explode(";",$valor["VALOR"]);
				$my_return .= getZonasGeograficasCombo($objResponse,$datos[0],$datos[1],$datos[2],$datos[3],$nombre_campos[0],$nombre_campos[1],$nombre_campos[2],$nombre_campos[3]);
				break;
		}
	}
	
	
	$my_return .= "</table>";
	$my_return .= "</form>";
	
	$my_return .= $myReturnExtra;
	
	return $my_return;
}
function getDialogShowGRALComun($objResponse,$divTarget,$my_return,$titulo,$ancho=400,$muestraX=FALSE,$es_modal=TRUE)
{
	$objResponse->assign ( $divTarget, "innerHTML", ($my_return) );
	$modal="true";
	if(!$es_modal)
		$modal="false";
	$script="$('#".$divTarget."').dialog({ modal: $modal, closeText: 'hide', stack: false , cache: false ,minWidth: $ancho, title: '$titulo' });$('.ui-icon-closethick').hide();";
	if($muestraX)
		$script="$('#".$divTarget."').dialog({ modal: $modal, closeText: 'hide', stack: false , cache: false ,minWidth: $ancho, title: '$titulo' });";
	$objResponse->script($script);
	
}
function getHiddensComun($codigo,$nombreCampo,$tabla)
{
	$my_return="";
	$my_return .= "<input name='$nombreCampo' type='hidden' value='" . $codigo . "'>";
	$my_return .= "<input name='nombre_c' type='hidden' value='$nombreCampo'>";
	$my_return .= "<input name='nombre_t' type='hidden' value='".encode64Level("$tabla",8)."'>";
	return $my_return;
}
/*
$xajax->registerFunction ( "save_columnas_GRAL" );

function save_columnas_GRAL($data) {
	
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	$funcionOfChange=$data["funcion_of_change"];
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
					$msg = "- No se pudo insertar los datos introducidos.\n".$dbx->sql."\n".$dbx->str_error;
				break;
			case "edit" :
				$dbx->update( "$nombreTabla" , "$nombreCampoPrincipal=$codigo");
				foreach ( $data as $index => $valor ) {
					$dbx->edit ( $index, htmlentities(utf8_decode($valor)) );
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
		$objResponse->call("$funcionOfChange(".$data['cor_cre_cod'].")");
	}
	
	return $objResponse;
}*/
function verificarDataComun($data)
{
	$msg="";
	foreach ($data as $index=>$valor)
	{
		//$objResponse->alert("$index=>$valor");
		if (preg_match ( "/controlar_/i", $index ))
		{
			
			
			if($valor=="X_ZonasGEO_X")
			{
				$zonasgeo=explode(";",str_replace("controlar_","",$index));
				if(!isset($data[$zonasgeo[0]]) || $data[$zonasgeo[0]]=="")
					$msg .= "- No se selecciono un departamento\n";
				if(!isset($data[$zonasgeo[1]]) || $data[$zonasgeo[1]]=="")
					$msg .= "- No se selecciono una provincia\n";
				if(!isset($data[$zonasgeo[2]]) || $data[$zonasgeo[2]]=="")
					$msg .= "- No se selecciono un municipio\n";
				if(!isset($data[$zonasgeo[3]]) || $data[$zonasgeo[3]]=="")
					$msg .= "- No se selecciono una comunidad\n";
					
			}
			else
			{
				$valorTemp=$data[str_replace("controlar_","",$index)];
				if(!isset($valorTemp) || $valorTemp=="")
				{
					$msg .= "- No se lleno el campo \"$valor\"\n";
				} 
				
			}
		}
		else if($data[$index]=="")
			unset($data[$index]);
	}
	return $msg;
}
function setNullValArraSaveComun($data)
{
	foreach ($data as $index=>$valor)
	{
		if($valor=="")
			$data[$index]="NULL";
	}
	return $data;
}
function verificarNuevoRegistroNoRepetidoProyecto($dbx,$codigo_primario,$pro_cod,$xxx_cod,$campo_principal,$campo_pro_cod,$campo_xxx_cod,$tabla,$custom_msg)
{
	
	$msg="";
	if(!(isset($codigo_primario) && $codigo_primario!=""))
	{
		if(isset($xxx_cod) && $xxx_cod!="" && isset($pro_cod) && $pro_cod!="" )
		{
			if($dbx->getval("$campo_principal",
			"SELECT $campo_principal FROM $tabla WHERE $campo_pro_cod=".$pro_cod." AND $campo_xxx_cod=".$xxx_cod." LIMIT 1"))
				$msg.=" - $custom_msg\n";
		}
	}
	return $msg;
}


function getPaginateComun($funcionDestino,$dbx, $n, $keyPaginate, $range, $extra="") {
	
	
	$my_paginate = "<span class=\"txt_link\">";
	
	$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
	
	$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	if($extra!="")
		$extra=",$extra";
	
	if ($keyPaginate > 1)
		$my_paginate .= "<a  href='#' onclick=\"$funcionDestino($range," . ($keyPaginate - 1) . "$extra)\"><span style='font-size:16px'>&laquo;</span></a> ";
	
	$my_paginate .= "P&aacute;gina " . $keyPaginate . " de " . (($keyPaginate>0 && $range==0)?"1":$dbx->num_pages);
	
	if ($keyPaginate < $dbx->num_pages)
		$my_paginate .= " <a  href='#' onclick=\"$funcionDestino($range," . ($keyPaginate + 1) . "$extra)\"><span style='font-size:16px'>&raquo;</span></a>";
	
	$my_paginate .= getRangesComboBoxComun($funcionDestino,$range);
	
	//$my_paginate .= getButtonsExport($numSQL,$titleDocument,$queryPartes);
	
	$my_paginate .= "</span>";
	
	$my_return = "";
	
	//$my_return .= "<fieldset class=\"field_view_report\">";
	
	$my_return .= "<div id=\"div_pag\">" . $my_paginate . "</div>";
	
	//$my_return .= "</fieldset>";
	
	return $my_return;
}
function getRangesComboBoxComun($funcionDestino,$range)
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
function getInputsSearchCollapsibleComun($funcionDestino,$nameColumns,$titles,$filtros,$mascaras,$formato,$query)
{
	
	$contenido = getContentSearchComun($funcionDestino,$nameColumns,$titles,$filtros,$mascaras,$formato,$query);
	$my_return = "";

	$my_return .= "<div id='divInputsSearchReport' class='CollapsiblePanel'>\n";
	$my_return .= "<div class='CollapsiblePanelTab' tabindex='0'>Búsqueda Avanzada</div>\n";
	$my_return .= "<div class='CollapsiblePanelContent'>$contenido</div>\n";
	$my_return .= "</div>\n";
	return $my_return;
	
}
function getContentSearchComun($funcionDestino,$nameColumns,$titles,$filtros,$mascaras,$formato,$query)
{
	$my_return="";
	$my_return .= "<form  name=\"frm_search\" id=\"frm_search\" onSubmit=\"return false;\">";
	$query=encode64Level("$query",5);
	$my_return .= "<input name='q' type='hidden' value='$query'>\n";
	$my_return .= "<table width='100%' border='1' cellspacing='1' cellpadding='1' class='table'>\n";
	$my_return .= "<tr>";
	
	$countColumns=1;
	foreach($nameColumns AS $index=>$valor)
	{
		
		$inputType="";
		
		
		$inputType .= "<input name='base_$valor' type='hidden' value='$valor'>\n";
		$inputType .= "<input name='filtro_$valor' type='hidden' value='".$formato[$index]."'>\n";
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
			case "hidden":
			$inputType .= "";
			break;
			case "select":
			$mascarasTemp=mascaraToArrayComun($mascaras[$index]);
			$inputType .= "<div style='display:inline-block; width:100px;'> <strong style='width:30px;'>".$titles[$index].":</strong></div>";
			$inputType .= "<div style='display:inline-block;'>";
			$inputType .= "<select name='$valor' id='$valor'>";
			$inputType .= "<option selected='selected' value=''></option>\n";
			foreach ($mascarasTemp as $index=>$valor)
				$inputType .= "<option value='$index'>$valor</option>\n";
			$inputType .= "</select>";
			$inputType .= "</div>";
			break;
			default: $inputType="";break;
		}
		if($filtros[$index]!="hidden")
		{
			$my_return .= "<td>";
			$my_return.=$inputType;
			$my_return .= "</td>";
			if($countColumns%3==0 )
			{
				$my_return .= "</tr>";
				$my_return .= "<tr>";		
			}
			$countColumns++;
		}
		
	}
	$my_return .= "</tr>";
	$my_return .= "</table>";
	$my_return .= "<input name='funcion_destino_search' type='hidden' value='$funcionDestino'>";
	$my_return .= "<a href='#' onClick=\"my_submit('search_comun','frm_search');\" >Buscar<img border=0 style='margin-top: 5px;' src='images/buscar.png' /></a>";
		
	$my_return .= "</form>";
	
	return $my_return;	
}
function mascaraToArrayComun($mascaras)
{
	$respuesta=array();
	if($mascaras!="")
	{
		$mascaras=explode(";",$mascaras);
		foreach($mascaras as $index=>$valor)
		{
			$mask=explode(":",$valor);
			if(isset($mask[0])&&isset($mask[1]))
			{
				$respuesta[trim($mask[0])]=trim($mask[1]);
			}
						
		}
	}
	return $respuesta;
}
function matchMascaraComun($valorCampo,$mascaras)
{
	$respuesta=$valorCampo;
	if($mascaras!="")
	{
		$mascaras=explode(";",$mascaras);
		foreach($mascaras as $index=>$valor)
		{
			$mask=explode(":",$valor);
			if(isset($mask[0])&&isset($mask[1]))
			{
				if(trim($mask[0])==$valorCampo)
				{
					$respuesta=trim($mask[1]);
					break;
				}
			}
						
		}
	}
	return $respuesta;
}
function getIncludesReportComun($objResponse)
{
	
	$objResponse->includeScript("js/busqueda/SpryAssets/SpryCollapsiblePanel.js");
	$objResponse->includeCSS("js/busqueda/SpryAssets/SpryCollapsiblePanel.css");
	
}

function myAlertMSGComun($objResponse,$msg,$divTarget="msg_dialog"){
	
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
function myAlertMSGComunOption($objResponse,$msg,$accion="",$divTarget="msg_dialog"){
	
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
function getPageComun($newPage) {
	$page = 1;
	if($_SESSION ["page_comun"]=="")
		unset($_SESSION ["page_comun"]);
		
	if (isset($newPage) && $newPage!="") {
		$_SESSION ["page_comun"] = $newPage;
		$page = $_SESSION ["page_comun"];
	} else {
		if (isset ( $_SESSION ["page_comun"] ))
			$page = $_SESSION ["page_comun"];
	}
	return $page;
}
function getRangeComun($newRange,$extra="") {
	$range = 10;
	if($_SESSION ["range_comun".$extra]=="")
		unset($_SESSION ["range_comun".$extra]);
	
	if (isset( $newRange ) && $newRange!="") {
		$_SESSION ["range_comun".$extra] = $newRange;
		$range = $_SESSION ["range_comun".$extra];
	} else {
		if (isset ( $_SESSION ["range_comun".$extra] )) {
			$range = $_SESSION ["range_comun".$extra];
		}
	}
	return $range;
}
function identificarMascaraDialogComun($mascara)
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


function identificarMascaraComun($mascara)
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
							$mascarasResultado.=$valorCod.":".$valorView.";";				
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
function getValorMascaraComun($mascara,$valor)
{
	$respuesta="";
	$opcMascaras=explode(";",$mascara);
	foreach ($opcMascaras as $indexMask=>$valorMask)
	{
		$valorTemporal=explode(':',$valorMask);
		if(isset($valorTemporal[0]) && isset($valorTemporal[1]))
		{
			
			if($valor==$valorTemporal[0])
			{
				$respuesta=$valorTemporal[1];
				break;
			}
		}
				
	}
	return $respuesta;
}


/**********************LOAD PROVINCIA MUNICIPIO COMUNIDAD ---EDIT**************************/

function getZonasGeograficasCombo($objResponse,$dep_cod,$prv_cod,$mun_cod,$com_cod,$campo_dep,$campo_prv,$campo_mun,$campo_com)
{
	$_dep="";
	$dbx=new MySQL();
	if ($dbx->query ( "SELECT dep_cod,dep_nom FROM departamento" )) {
		$_dep .= "\n<select title='box' class='zona_geo_combobox' name='$campo_dep' onChange=\"javascript:xajax_load_provincia_comun(this.value,'','$campo_prv','$campo_mun','$campo_com');\">\n";
		
		$_dep .= "<option value=''>Seleccione uno</option>";
		
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $dep_cod ) && $dep_cod == $dbx->field ( 'dep_cod' ))
				$selected = "selected='selected'";
			
			$_dep .= "<option $selected value='" . $dbx->field ( 'dep_cod' ) . "'>" . $dbx->field ( 'dep_nom' ) . "</option>";
		}
		
		$_dep .= "</select>\n";
	
	}
	if (isset ( $prv_cod ))
		$objResponse->call ( "xajax_load_provincia_comun('$dep_cod','$prv_cod','$campo_prv','$campo_mun','$campo_com')" );
	if (isset ( $mun_cod ))
		$objResponse->call ( "xajax_load_municipio_comun('$prv_cod','$mun_cod','$campo_mun','$campo_com')" );
	if (isset ( $com_cod ))
		$objResponse->call ( "xajax_load_comunidad_comun('$mun_cod','$com_cod','$campo_com')" );
	
	$my_return="";
	
	$my_return .= "<td align='left'><strong>Departamento:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "$_dep";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Provincia:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<div id=\"divprovincia_proy\"></div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Municipio:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<div id=\"divmunicipio_proy\"></div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Comunidad:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<div id=\"divcomunidad_proy\"></div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	return $my_return;

}
$xajax->registerFunction ( "load_provincia_comun" );

function load_provincia_comun($dep_cod, $prv_cod,  $prv_txt, $mun_txt, $com_txt) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT prv_cod,prv_nom FROM provincia WHERE prv_dep_cod='$dep_cod'" )) {
		$my_return .= "\n<select title='box' class='zona_geo_combobox' name='$prv_txt' onChange=\"javascript:xajax_load_municipio_comun(this.value,'','$mun_txt','$com_txt');\" >\n";
		$my_return .= "<option value='' >Seleccione uno</option>";
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $prv_cod ) && $prv_cod == $dbx->field ( 'prv_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'prv_cod' ) . "'>" . $dbx->field ( 'prv_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else {
		
		$my_return .= "No se encontraron Provincias";
	
	}
	
	$objResponse->assign ( "divprovincia_proy", "innerHTML", $my_return );
	
	return $objResponse;

}
$xajax->registerFunction ( "load_municipio_comun" );

function load_municipio_comun($prv_cod, $mun_cod, $mun_txt, $com_txt) 
{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT mun_cod,mun_nom FROM municipio WHERE mun_prv_cod='$prv_cod'" )) {
		$my_return .= "\n<select title='box' class='zona_geo_combobox' name='$mun_txt' onChange=\"javascript:xajax_load_comunidad_comun(this.value,'','$com_txt');\">\n";
		$my_return .= "<option value=''>Seleccione uno</option>";
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $mun_cod ) && $mun_cod == $dbx->field ( 'mun_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'mun_cod' ) . "'>" . $dbx->field ( 'mun_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else {
		
		$my_return .= "No se encontraron Municipios";
	
	}
	
	$objResponse->assign ( "divmunicipio_proy", "innerHTML", $my_return );
	
	return $objResponse;

}


$xajax->registerFunction ( "load_comunidad_comun" );

function load_comunidad_comun($mun_cod, $com_cod, $com_txt) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT com_cod,com_cor,com_nom FROM comunidad WHERE com_mun_cod='$mun_cod' ORDER BY com_nom ASC" )) {
		$my_return .= "\n<select title='box' class='zona_geo_combobox' name='$com_txt' >\n";
		$my_return .= "<option value=''>Seleccione uno</option>";
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $com_cod ) && $com_cod == $dbx->field ( 'com_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'com_cod' ) . "'>".$dbx->field ( 'com_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else {
		
		$my_return .= "No se encontraron Comunidades";
	
	}
	
	$objResponse->assign ( "divcomunidad_proy", "innerHTML", $my_return );
	
	return $objResponse;

}


/*******************Busquedas**********************/
$xajax->registerFunction ( "search_comun" );

function search_comun($data)
{
	$objResponse = new xajaxResponse ( );
	$arreglo=array();
	$dd="";
	$query="";
	if(isset($data["q"]))//Consulta de la busqueda
	{
		$query=decode64Level($data["q"],5);
	}
	foreach ($data as $index=>$valor){
		if (preg_match ( "/(base_)/i", $index )) {
			$filtro = isset($data["filtro_$valor"])?$data["filtro_$valor"]:"";
			$input = isset($data["$valor"])?$data["$valor"]:"";
			$input_select = isset($data["select_$valor"])?$data["select_$valor"]:"";
			$arreglo[$valor]=array("filtro"=>"$filtro","input"=>"$input","input_select"=>"$input_select");
			$dd.="$index=>$valor($input)\n";
		}
	}
	
	$query=strtolower($query);
	$parte1=explode("where",$query);
	$seccionA=$seccionB=$seccionC="";
	if(isset($parte1[1]))
	{
		$seccionA=$parte1[0];
		$parte2=explode("group by",$parte1[1]);
		if(isset($parte2[1]))
		{
			$seccionB=" WHERE ".$parte2[0];
			$seccionC=" GROUP BY".$parte2[1];	
		}
		else
		{
			$parte3=explode("order by",$parte1[1]);
			if(isset($parte3[1]))
			{
				$seccionB=" WHERE ".$parte3[0];
				$seccionC="";	
			}
			else
			{
				$seccionB=" WHERE ".$parte1[1];
				$seccionC="";	
			}
			
		}
	}
	else
	{
		$seccionA=$query;
		$seccionB=" WHERE 1=1 ";
		$seccionC="";	
	}
	$addQueryPryIngresoBene="";
	foreach ($arreglo as $index=>$valor)
	{
		if(isset($valor['input']) && $valor['input']!="")
		{
			switch ($valor['filtro'])
			{
				case "normal":$seccionB_temp.=" AND $index like '%".$valor['input']."%' ";
				break;
				case "normal_numero":$seccionB_temp.=" AND $index =".$valor['input']." ";
				break;
				case "dinero":$seccionB_temp.=" AND $index ". (isMayorComun($valor['input_select'])?" >= ":" <= ").$valor['input']." ";
				break;
				case "porcentaje":$seccionB_temp.=" AND $index ". (isMayorComun($valor['input_select'])?" >= ":" <= ").$valor['input']." ";
				break;
				case "entero":$seccionB_temp.=" AND $index ". (isMayorComun($valor['input_select'])?" >= ":" <= ").$valor['input']." ";
				break;
				case "fecha":$seccionB_temp.=" AND $index ". (isMayorComun($valor['input_select'])?" >= ":" <= ")."'".$valor['input']."' ";
				break;
				case "mascara":$seccionB_temp.=" AND $index ='". $valor['input']."' ";
				break;
				
				default:$seccionB_temp.="";
				break;
			}
			
			
			if($index=="beh_fin1")
				$addQueryPryIngresoBene.=  " AND beh.beh_fin ".(isMayorComun($valor['input_select'])?" >= ":" <= ")."'".$valor['input']."' ";
			if($index=="beh_fin2")
				$addQueryPryIngresoBene.=  " AND beh.beh_fin ".(isMayorComun($valor['input_select'])?" >= ":" <= ")."'".$valor['input']."' ";
				
				
		}
		
	}
	if($addQueryPryIngresoBene=="")
	{
		unset($addQueryPryIngresoBene);
		$seccionB.= $seccionB_temp;
	}
	
	if(isset($addQueryPryIngresoBene))
	{
		$addQueryPryIngresoBene.=" AND beh.beh_pbe_cod=pb.pbe_cod ";
		$seccionA.=" ,beneficiario_historial beh ";
		$newQuery=$seccionA.$seccionB.$addQueryPryIngresoBene.$seccionC;
	}
	else $newQuery=$seccionA.$seccionB.$seccionC;
	
	$newQuery=encode64Level($newQuery,6);
	
	$objResponse->call($data['funcion_destino_search']."('','','',1,'','$newQuery')");
	return $objResponse;
}

function getArrayFiltrosComun()
{
	return array("normal","normal_numero","dinero","porcentaje","entero","fecha","mascara");
}
function getWHEREComun($addquery)
{
	if($addquery=="" && $_SESSION["current_search"]=="")
		return "  ";
	else return " AND ";
}
function isMayorComun($input)
{
	if($input=="mayor" )
		return TRUE;
	else return FALSE;
}

?>