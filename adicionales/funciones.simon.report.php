<?php

function getMatrixReport($queryShow, $filtros,$nameColumns,$visibilidad,$subConsultas,$mascaras,$funciones)//$numSQL,$query,$filtros) 
{
	$matrixExport = array ();
	$dbx = new MySQL ( TRUE );
	$dby = new MySQL ( TRUE );

	$totales=array();
	$totales=construirTotales($funciones,$visibilidad,$nameColumns);
	$n = (($dbx->page - 1) * $dbx->page_size) + 1;
	
	if ($dbx->query ( $queryShow )) {
		
		$rowMatrixExport = array ();
		/*$rowMatrixExport ["number"]="Nro.";
		foreach ( $nameColumns as $index => $value ) {
			$rowMatrixExport ["$index"] = "$value";
		}
		$matrixExport [] = $rowMatrixExport;*/
		
		while ( $dbx->get () ) {
			$rowMatrixExport ["number"]=$n++;
			foreach ( $nameColumns as $index => $value ) {
				if($visibilidad[$index])
				{
					$respuesta=isSubConsulta($dby,$subConsultas,$index,$dbx->field ( "$value" ));
					if($respuesta["ISSUBCONSULTA"])	
						$rowMatrixExport ["$index"]=$respuesta["RESPUESTA"];
					else 
					{
						$typeTotalTableReport=$totales[$index];
						$valorTemporal=matchMascara($dbx->field(strtolower($value)),$mascaras[$index]);
						$rowMatrixExport ["$index"] = getFormatoColumna ( char_normalize_inversa($valorTemporal), $filtros [$index] );
					
						
						$valorTenporalTotal=aplicarFuncionesColumnas($typeTotalTableReport->getValor(),$rowMatrixExport ["$index"] ,$typeTotalTableReport->getTipo());
						$typeTotalTableReport->setValor($valorTenporalTotal);
						
					}
				}
			}
			$matrixExport [] = $rowMatrixExport;
			
			
		}
		if(permitirTableFoot($funciones))
				$matrixExport["foot"]=$totales;
	}
	return $matrixExport;
}
function permitirTableFoot($funciones)
{
	$sePermite=FALSE;
	foreach ($funciones as $index=>$valor)
	{
		if($funciones[$index]!="NONE" && $funciones[$index]!="")
		{
			$sePermite=TRUE;
			break;
		}
	}
	return $sePermite;
}

function identificarMascara($mascara)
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
function mascaraToArray($mascaras)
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
function matchMascara($valorCampo,$mascaras)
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
function aplicarFuncionesColumnas($valorAcumulado,$valorCampo,$funcion)
{
	$respuesta="";
	switch ($funcion)
	{
		case "NONE":$respuesta=$valorAcumulado;
		break;
		case "MAX":
			if($valorCampo>=$valorAcumulado)
				$respuesta=$valorCampo;
			else $respuesta=$valorAcumulado;
		break;
		case "MIN":$valorAcumulado;
			if($valorCampo<=$valorAcumulado)
				$respuesta=$valorCampo;
			else $respuesta=$valorAcumulado;
		break;
		case "AVG":
			if($valorCampo=="")
				$valorCampo=0;
			$valorAcumulado[]=$valorCampo;
			$respuesta=$valorAcumulado;
		break;
		case "COUNT":$respuesta=$valorAcumulado+1;
		break;
		case "SUM":$respuesta=$valorAcumulado+$valorCampo;
		break;
		default:$respuesta="";
	}
	return $respuesta;
}
function reemplazarTipo($tipo)
{
	$traduce = array ('NONE'=>'NONE', 'AVG'=>'PROM' , 'MAX'=>'MAX', 'MIN'=>'MIN', 'COUNT'=>'CONT');
	return strtr ( $tipo, $traduce );
}
function construirTotales($funciones,$visibilidad,$nameColumns)
{
	$totales=array();
	foreach ( $nameColumns as $index => $value ) {
		if($visibilidad[$index])
		{
			switch ($funciones[$index])
			{
				case "NONE":$totales[$index]=new TypeTotalTableReport("","NONE");
				break;
				case "MAX":$totales[$index]=new TypeTotalTableReport(0,"MAX");
				break;
				case "MIN":$totales[$index]=new TypeTotalTableReport(0,"MIN");
				break;
				case "AVG":$totales[$index]=new TypeTotalTableReport(array(),"AVG");
				break;
				case "COUNT":$totales[$index]=new TypeTotalTableReport(0,"COUNT");
				break;
				case "SUM":$totales[$index]=new TypeTotalTableReport(0,"SUM");
				break;
				default:$totales[$index]=new TypeTotalTableReport("","NONE");
			}
			
			
		}
	}
	return $totales;
}
function getFootTable($nameColumns,$visibilidad,$totales,$funciones)
{
	$my_return="";
	$my_return.="<tfoot><tr>";
		$my_return.="<td class='tfoot-total'>TOTAL</td>";
		foreach($nameColumns as $index=>$valor)
		{
			$my_return.="<td>";
			if($visibilidad[$index])
			{
				$typeTotalTableReport=$totales[$index];
				if($funciones[$index]=="AVG")
				{
					
					$my_return.=number_format(getPromedioArray($typeTotalTableReport->getValor()),2);
				}
				else $my_return.=$typeTotalTableReport->getValor();
				if($typeTotalTableReport->getTipo()!="NONE")
				{
					$my_return.="(".reemplazarTipo($typeTotalTableReport->getTipo()).")";
				}
				
			}
			$my_return.="</td>";
		}
		$my_return.="</tr></tfoot>";
	return $my_return;
}
function getPromedioArray($arreglo)
{
	$suma = 0.0;
	foreach ( $arreglo as $index_col => $valor_col ) {
		$suma = $suma + $valor_col;
		//$my_return.="*+".$valor_col;
	}
	$dividendo=count ( $arreglo );
	if($dividendo==0)
		$suma=0;
	else $suma=$suma / count ( $arreglo );
	return  $suma;
}
function getNameUser() {
	if (isset ( $_SESSION ["usuario"] ["usu_cod"] )) {
		$usu_cod = $_SESSION ["usuario"] ["usu_cod"];
		$nameUser = getNombreUsuarioActual ( $usu_cod );
		if (isNotEmpty ( $nameUser ))
			return $nameUser;
		else
			return "Problemas al obtener el usuario";
	} else
		return "Problemas al obtener el usuario";
}

function getRange( $newRange) {
	$range = 10;
		if (isNotEmpty ( $newRange )) {
			$_SESSION ["range_reporte"] = $newRange;
			$range = $_SESSION ["range_reporte"];
		} else {
			if (isset ( $_SESSION ["range_reporte"] )) {
				$range = $_SESSION ["range_reporte"];
			}
		}
	return $range;
}
function getPage( $newPage) {
	$page = 1;
	
		if (isNotEmpty ( $newPage )) {
			$_SESSION ["page_reporte"] = $newPage;
			$page = $_SESSION ["page_reporte"];
		} else {
			if (isset ( $_SESSION ["page_reporte"] ))
				$page = $_SESSION ["page_reporte"];
		}
	return $page;
}
function getRangesComboBox($numSQL,$range)
{
	$ranges = array ("10" => "10", "20" => "20", "50" => "50" , "100" => "100", "0" => "TODO" );
	$my_return = "";
	$my_return .= "<label>Nro.registros\n";
	$my_return .= "<select name='rangeComboBox' onChange=\"xajax_getTableReport($numSQL,this.value)\">\n";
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
function getButtonsExport($numSQL)
{
	$numSQL = encode64Level ( $numSQL, 3 );
	$nameUser = encode64Level(getNameUser(),2);
	$my_return="";
	$my_return.="<a href='adicionales/export.php?ti=html&n=$numSQL&u=$nameUser' target='_blank'>Imprimir HTML</a>";
	$my_return.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	$my_return.="<a href='adicionales/export.php?ti=pdf&n=$numSQL&u=$nameUser' target='_blank'>Imprimir PDF</a>";
	
	return $my_return;
}
function getContentSearch($nameColumns,$titles,$filtros,$visibilidad_busqueda,$mascaras,$cre_cod,$objResponse)
{
	$my_return="";
	$my_return .= "<form  name=\"frm_search\" id=\"frm_search\" onSubmit=\"return false;\">";
	$my_return .= "<input name='cre_cod' type='hidden' value='$cre_cod'>\n";
	$my_return .= "<table width='100%' border='1' cellspacing='1' cellpadding='1' class='table'>\n";
	$my_return .= "<tr>";
	
	$countColumns=1;
	foreach($nameColumns AS $index=>$valor)
	{
		if(isset($visibilidad_busqueda[$index]) && $visibilidad_busqueda[$index]=="1")
		{
			$esMascara=FALSE;
			if(trim($mascaras[$index])!="")
			{	$esMascara=TRUE;
				if($filtros[$index]!="mascarasql")
					$filtros[$index]="mascara";	
			}
				
			$my_return .= "<td>";
			$inputType="";
			
			$inputType .= "<input name='base_$valor' type='hidden' value='$valor'>\n";
			$inputType .= "<input name='filtro_$valor' type='hidden' value='".$filtros[$index]."'>\n";
			
			$valorSession="";
			if(isset($_SESSION["modreporte_".$cre_cod.$valor]))
				$valorSession=$_SESSION["modreporte_".$cre_cod.$valor];
			switch ($filtros[$index])
			{
				case "normal":
				$inputType .= "<div style='display:inline-block; width:100px;'> <strong>".$titles[$index].":</strong></div><div style='display:inline-block;'><input name='$valor' type='text' value='' size='20' maxlength='30' /></div>";
				break;
				case "porcentaje":
				$inputType .= "<div style='display:inline-block; width:100px;'> <strong style='width:30px;'>".$titles[$index].":</strong></div>";
				$inputType .= "<div style='display:inline-block;'><input name='$valor' type='text' value='$valorSession' size='20' maxlength='30' onKeyPress='return vDecimal(event);'/>";
				$inputType .= "<select name='select_$valor'>";
				$inputType .= "<option selected='selected' value='mayor'>&#62;=</option>\n";
				$inputType .= "<option value='menor'>&#60;=</option>\n";
				$inputType .= "</select>";
				$inputType .= "</div>";
				break;
				
				case "dinero":
				$inputType .= "<div style='display:inline-block; width:100px;'> <strong style='width:30px;'>".$titles[$index].":</strong></div>";
				$inputType .= "<div style='display:inline-block;'><input name='$valor' type='text' value='$valorSession' size='20' maxlength='30' onKeyPress='return vDecimal(event);'/>";
				$inputType .= "<select name='select_$valor'>";
				$inputType .= "<option selected='selected' value='mayor'>&#62;=</option>\n";
				$inputType .= "<option value='menor'>&#60;=</option>\n";
				$inputType .= "</select>";
				$inputType .= "</div>";
				break;
				
				case "entero":
				$inputType .= "<div style='display:inline-block; width:100px;'> <strong style='width:30px;'>".$titles[$index].":</strong></div>";
				$inputType .= "<div style='display:inline-block;'><input name='$valor' type='text' value='$valorSession' size='20' maxlength='30' onKeyPress='return vDecimal(event);'/>";
				$inputType .= "<select name='select_$valor'>";
				$inputType .= "<option selected='selected' value='mayor'>&#62;=</option>\n";
				$inputType .= "<option value='menor'>&#60;=</option>\n";
				$inputType .= "</select>";
				$inputType .= "</div>";
				break;
				case "fecha":
				$inputType .= "<div style='display:inline-block; width:100px;'> <strong style='width:30px;'>".$titles[$index].":</strong></div>";
				$inputType .= "<div style='display:inline-block;'><input name='$valor' id='$valor' type='text' class='iniciar-fecha' value='$valorSession' size='20' maxlength='30' onClick='iniDatePicker(\"$valor\")' onKeyPress='return vFechaQuery(event);'/>";
				$inputType .= "<select name='select_$valor'>";
				$inputType .= "<option selected='selected' value='mayor'>&#62;=</option>\n";
				$inputType .= "<option value='menor'>&#60;=</option>\n";
				$inputType .= "</select>";
				
				$inputType .= "	<script language='javascript'>
									iniDatePicker(\"$valor\");	
								</script>";
				$inputType .= "</div>";
				//$objResponse->script("iniDatePicker('$valor')");
				break;
				
				case "mascara":
				$mascarasTemp=mascaraToArray(identificarMascara($mascaras[$index]));
				$inputType .= "<div style='display:inline-block; width:100px;'> <strong style='width:30px;'>".$titles[$index].":</strong></div>";
				$inputType .= "<div style='display:inline-block;'>";
				$inputType .= "<select name='$valor' id='$valor'>";
				$inputType .= "<option selected='selected' ></option>\n";
				foreach ($mascarasTemp as $index=>$valor)
				{
					$selectField="";
					if($valorSession==$valor)
						$selectField=" selected='selected' ";
					$inputType .= "<option value='$index' $selectField>$valor</option>\n";
				}
				$inputType .= "</select>";
				$inputType .= "</div>";
				break;
				
				
				
				case "especial_fecha":
				$inputType .= "<div style='display:inline-block; width:100px;'> <strong style='width:30px;'>".$titles[$index].":</strong></div>";
				$inputType .= "<div style='display:inline-block;'><input name='$valor' id='$valor' type='text' class='iniciar-fecha' value='$valorSession' size='20' maxlength='30' onClick='iniDatePicker(\"$valor\")' onKeyPress='return vFechaQuery(event);'/>";
				
				$inputType .= "	<script language='javascript'>
									iniDatePicker(\"$valor\");	
								</script>";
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
		
		
		
			
		
		
	}
	$my_return .= "</tr>";
	$my_return .= "</table>";
	$my_return .= "<input name='funcion_destino_search' type='hidden' value='xajax_getTableReport'>";
	$my_return .= "<a href='#' onClick=\"my_submit('search','frm_search');\" >Buscar<img border=0 style='margin-top: 5px;' src='images/buscar.png' /></a>";
		
	$my_return .= "</form>";
	
	return $my_return;
	
}



function getInputsSearchCollapsible($nameColumns,$titles,$filtros,$visibilidad_busqueda,$mascaras,$cre_cod,$objResponse)
{
	
	$contenido = getContentSearch($nameColumns,$titles,$filtros,$visibilidad_busqueda,$mascaras,$cre_cod,$objResponse);
	$my_return = "";
	$my_return .= "<div id='divInputsSearchReport' class='CollapsiblePanel' >\n";
	$my_return .= "<div class='CollapsiblePanelTab' tabindex='0' onClick='iniDatePickerNoID()' >Búsqueda Avanzada</div>\n";
	$my_return .= "<div class='CollapsiblePanelContent'>$contenido</div>\n";
	$my_return .= "</div>\n";
	return $my_return;
	
}


function getPaginate($dbx, $n, $keyPaginate, $range,$numSQL) {
	
	
	$my_paginate = "<span class=\"txt_link\">";
	
	$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
	
	$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	if ($keyPaginate > 1)
		$my_paginate .= "<a  href='#' onclick=\"xajax_getTableReport($numSQL,$range," . ($keyPaginate - 1) . ")\"><span style='font-size:16px'>&laquo;</span></a> ";
	
	$my_paginate .= "P&aacute;gina " . $keyPaginate . " de " . (($keyPaginate>0 && $range==0)?"1":$dbx->num_pages);
	
	if ($keyPaginate < $dbx->num_pages)
		$my_paginate .= " <a  href='#' onclick=\"xajax_getTableReport($numSQL,$range," . ($keyPaginate + 1) . ")\"><span style='font-size:16px'>&raquo;</span></a>";
	
	$my_paginate .= getRangesComboBox($numSQL,$range);
	
	$my_paginate .= getButtonsExport($numSQL);
	
	$my_paginate .= "</span>";
	
	$my_return = "";
	
	$my_return .= "<fieldset class=\"field_view_report\">";
	
	$my_return .= "<div id=\"div_pag\">" . $my_paginate . "</div>";
	
	$my_return .= "</fieldset>";
	
	return $my_return;
}
function getMatrizAgrupacionesEncontradas($agrupaciones,$nameColumns)
{

	$agrupacionesOrdenadasTemp=array();
	foreach ($nameColumns as $index=>$valor)
	{
		if($agrupaciones[$index])	
			$agrupacionesOrdenadasTemp[]=$valor;
	}
	$agrupacionesOrdenadas=$agrupacionesOrdenadasTemp;
	return $agrupacionesOrdenadas;
}

function controlTitulosSeparadores($valorActual,$valorAnterior,$agrupaciones,$filaActual)
{
	$respuesta="";
	$esSalto=FALSE;
	$numeroDeColumnas=count($filaActual)-count($agrupaciones)+1;
	if(isset($valorAnterior))
	{
		if($valorAnterior!=$valorActual)
		{
			$respuesta.="<tr class='titulo-salto'><td colspan='$numeroDeColumnas'>$valorActual</td></tr>";
			$esSalto=TRUE;
		}
	}
	else 
	{$respuesta.="<tr class='titulo-salto'><td colspan='$numeroDeColumnas'>$valorActual</td></tr>";
	$esSalto=TRUE;
	}
	return array("DATOS"=>$respuesta,"ESSALTO"=>$esSalto);	
}
function getOrderExtra($agrupaciones)
{
	$orderExtra="";
//	$agrupacionesOrdenadas=getMatrizAgrupacionesEncontradas($agrupaciones);
	foreach ($agrupaciones as $index=>$valor)
		$orderExtra.=" ,".$valor." ASC ";
	$orderExtra=trim($orderExtra);
	if($orderExtra!="")
		$orderExtra=substr($orderExtra,1,strlen($orderExtra));
	
	return $orderExtra;
}
function getFiltroSQL($query, $order, $type,$agrupaciones) {
	$querySQL = $query;
	$whereSQL = "";
	$groupbySQL = "";
	
	if(isset($agrupaciones[strtolower($order)]))
		$order="";
	$orderExtra = getOrderExtra($agrupaciones);
	
	if(isset($orderExtra)&& $orderExtra!=""){
		if(isset ( $order ) && $order != "")
			$orderExtra.=", ";
		else $orderExtra=" ORDER BY ".$orderExtra;
	} 
	
	if (isset ( $order ) && $order != "")
		$orderSQL = " ORDER BY $orderExtra $order $type";
	else
		$orderSQL = " $orderExtra";
	
	$explodeSQL = explode ( "group by", $query );
	$lengthGroupBys = count ( $explodeSQL );
	if ($lengthGroupBys > 1) {
		$group_by_temp = $explodeSQL [$lengthGroupBys - 1];
		$querySQL = str_replace ( "group by" . $group_by_temp, "", $query );
		$groupbySQL = " group by" . $group_by_temp;
	}
	if (isset ( $_SESSION ["current_search"] )) {
		$whereSQL = $_SESSION ["current_search"];
	}
//	foreach ($agrupaciones as $index=>$valor)
//		$orderExtra.="$index=>$valor;";
	return array ("QUERY" => $querySQL, "WHERE" => $whereSQL, "GROUPBY" => $groupbySQL, "ORDER" => $orderSQL );
}
function getQueryNotGroupBy($query) {
	$querySQL = "";
	$explodeSQL = explode ( "group by", $query );
	$lengthGroupBys = count ( $explodeSQL );
	if ($lengthGroupBys > 1) {
		$group_by_temp = $explodeSQL [$lengthGroupBys - 1];
		$querySQL = str_replace ( "group by" . $group_by_temp, "", $query );
	} else
		$querySQL = $query;
	return $querySQL;
}
function isSubConsulta($dby,$subConsultas,$index, $key ) {
	
	$respuesta="";
	$isSubQuery=FALSE;
	if (($query = str_replace("token",$key,$subConsultas[$index])) != "") {
		$isSubQuery=TRUE;
		$subTable = "";
		
		if ($dby->query ( $query )) {
			
			$subTable .= "<table width='100%' class='sub-table' border='0' cellspacing='0' cellpadding='0'>";
			$subTable .= "<tbody>";
			while ( $dby->get () ) {
				$subTable .= "<tr class='sub-tr'>";
				foreach ( $dby->fields as $index => $value ) {
					if (! is_integer ( $index )) {
						$subTable .= "<td class='sub-td' style='border:0px solid;'>*";
						$subTable .= $value;
						$subTable .= "</td>";
					}
				}
				$subTable .= "</tr>";
			}
			$subTable .= "</tbody>";
			$subTable .= "</table>";
		}
		else{
			if($dby->str_error!="")
			{
				$subTable="Error de sintaxis en la consulta.";
				logError("isSubConsulta","ERROR:INFORME002",$subTable,NULL,NULL,$dby->str_error,$dby->sql);
			}
		}
		$respuesta = $subTable;
	}
	if($respuesta=="")
		$respuesta="&nbsp;";
	return array("RESPUESTA"=>$respuesta,"ISSUBCONSULTA"=>$isSubQuery);
}
function borrarSessionConsultas()
{
	foreach ($_SESSION as $index=>$valor)
	{
		if (preg_match ( "/modreporte/i", $index))
			unset($_SESSION[$index]);
	}
}

function cambiarTokensANulls($sql)
{
	$sql=strtolower($sql);
	$tokens=explode("token",$sql);
	
	
	for($i=0;$i<count($tokens)+5;$i++)
	{
		$sql=ereg_replace("token$i","null",$sql);
	}
	return $sql;
}
function VerificarEspecialesEnSQL($sql)
{
	if(isset($_SESSION["especiales"]))
	{
		$especiales=$_SESSION["especiales"];
		if(is_array($especiales))
		{
			if(count($especiales)>0)
			{
				foreach ($especiales as $index=>$valor)
				{
					$sql=ereg_replace("$index",$valor,$sql);
				}
			}
		}
	}
	return $sql;
}
?>