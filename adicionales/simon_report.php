<?php
$GLOBALS['divTarget'] = "divReportesMenu";
$_SESSION['idr']=date('Ymdhis');
$GLOBALS['title']="";

function getIncludesReport($objResponse)
{
	
	$objResponse->includeScript("js/busqueda/SpryAssets/SpryCollapsiblePanel.js");
	$objResponse->includeCSS("js/busqueda/SpryAssets/SpryCollapsiblePanel.css");
	
}

$xajax->registerFunction ( "selectReport" );

function selectReport($cre_cod)
{
	$objResponse = new xajaxResponse ( );
	getIncludesReport ($objResponse);
	$objResponse->call("xajax_getTableReport($cre_cod)");
	return $objResponse;
}



$xajax->registerFunction ( "getTableReport" );

function getTableReport($numSQL,$newRange=NULL,$newPage=NULL,$order=NULL,$typeOrder="2",$especiales="") {
	
	
	$objResponse = new xajaxResponse ( );
	$dbx = new MySQL ( TRUE );
	$dby = new MySQL ( TRUE );
	
	$queryGral=" SELECT c.cre_tit,c.cre_sql,col.cor_tip,col.cor_tit,col.cor_nom,col.cor_vis,
	col.cor_vib,col.cor_sql,col.cor_sco,col.cor_fun,col.cor_gru  
	FROM cabecera_reportes c,columnas_reporte col 
	WHERE c.cre_cod=$numSQL AND c.cre_cod=col.cor_cre_cod ORDER BY col.cor_ord";
	
	
	
	$titleDocument="";
	$query="";
	$filtros=array();
	$titulos=array();
	$nameColumns=array();
	$visibilidad=array();
	$subConsultas=array();
	$mascaras=array();
	$funciones=array();
	$agrupaciones=array();
	
	if($dbx->query($queryGral))
	{
		while ($dbx->get())
		{
			if($query=="")
			{
				$titleDocument=$dbx->field("cre_tit");
				$query=$dbx->field("cre_sql");
				$query=isset($query)?strtolower($query):"";
			}
			$filtros[]=$dbx->field("cor_tip");
			$titulos[]=$dbx->field("cor_tit");
			$nameColumns[]=$dbx->field("cor_nom");
			$visibilidad[]=$dbx->field("cor_vis");
			$visibilidad_busqueda[]=$dbx->field("cor_vib");
			$subConsultas[]=$dbx->field("cor_sql");
			$mascaras[]=identificarMascara($dbx->field("cor_sco"));
			$funciones[]=$dbx->field("cor_fun");
			$agrupaciones[]=$dbx->field("cor_gru");
		}
	}
	
	$agrupaciones=getMatrizAgrupacionesEncontradas($agrupaciones,$nameColumns);
	$range = getRangeComun($newRange,"getTableReport");
 	if(isset($newPage) && $newPage!="")
		$page = $newPage;
	else $page=1;
	
	
	if ($range > 0) {
		$dbx->paginate = TRUE;
		$dbx->page_size = $range;
	} 
 	if(isset($newPage) && $newPage!="")
		$page = $newPage;
	else $page=1;
	$dbx->page=$page;
	
	
	$newType = "ASC";
	$imgArrow = "<img border=0 src='images/arrow_down.gif' />";
	
	if ($typeOrder == 1) {
		$newType = "DESC";
		$imgArrow = "<img border=0 src='images/arrow_up.gif' />";
	}
	if(!isset($order))
		$order = $nameColumns[0]; 
		
	
	$queryPartes = getFiltroSQL($query,$order,$newType,$agrupaciones);
		
	
	$query=$queryPartes["QUERY"].$queryPartes["WHERE"].$queryPartes["GROUPBY"].$queryPartes["ORDER"];
	
	
	
//	$objResponse->alert($query);
//	$objResponse->alert("****".$queryPartes["WHERE"]."\n***".$queryPartes["GROUPBY"]."\n***".$queryPartes["ORDER"]);
	
	$n = (($dbx->page - 1) * $dbx->page_size) + 1;
	
	$my_return = "";
	$my_return .="<div class='titulo-lobby-reporte'>$titleDocument</div><div class='volver-lista-reportes'><input type='button' onClick='location.href=\"reportes.php\"' value='Volver a la lista de reportes'/></div>\n";
	$my_return .= "<div style='width:90%'>\n";
	$_SESSION['qr'] = encode64Level($query,9);
	$my_return .= getInputsSearchCollapsible($nameColumns,$titulos,$filtros,$visibilidad_busqueda,$mascaras,$numSQL,$objResponse);
	
	
	$query=VerificarEspecialesEnSQL($query);
	$query=cambiarTokensANulls($query);
	
	
	
	//$objResponse->alert($query);
	
	
	
	
	
	if ($dbx->query (  $query )) {

		
		
		$my_return .= getPaginate ( $dbx, $n+$range, $page, $range ,$numSQL );
		$my_return .= "<table class='table' width='100%' border='1' cellspacing='1' cellpadding='1'>\n";
		$my_return .= "<tr>\n";
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		//$visibilidad=getVisibilidad($numSQL);
		foreach ( $nameColumns as $index => $value ) {
			if($visibilidad[$index])
			{
				$my_return .= "<th>";
				if ($newType == "ASC") {
					
					$my_return .= "<span class='my_href' onClick=\"xajax_getTableReport($numSQL,$range,$page,'$value',1);\">";
					$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>".$titulos[ $index]."</strong></td><td>$imgArrow</td></tr></table>";
					$my_return .= "</span>";
				} else {
					$my_return .= "<span class='my_href' onClick=\"xajax_getTableReport($numSQL,$range,$page,'$value',2);\">";
					$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>".$titulos[ $index]."</strong></td></tr></table>";
					$my_return .= "</span>";
				}
				$my_return .= "</th>\n";
			}
		}
		$my_return .= "</tr>\n";
		
		
		$totales=array();
		$totales=construirTotales($funciones,$visibilidad,$nameColumns);
		
		while ( $dbx->get () ) {
			$my_return .= "<tr>\n";
			$my_return .= "<td>" . $n ++ . "</td>";
			foreach ( $nameColumns as $index => $value ) {
				$value=isset($value)?strtolower($value):"";
				if($visibilidad[$index])
				{
					$respuesta=isSubConsulta($dby,$subConsultas,$index,$dbx->field ( "$value" ));
					if($respuesta["ISSUBCONSULTA"])	
						$my_return.="<td>" .$respuesta["RESPUESTA"]. "</td>\n";
					else 
					{
						$typeTotalTableReport=$totales[$index];
						
						$valorTemporal=getFormatoColumna(matchMascara($dbx->field ( "$value" ),$mascaras[$index]),$filtros[$index] );
						$valorTemporalTotal=aplicarFuncionesColumnas($typeTotalTableReport->getValor(),$valorTemporal,$typeTotalTableReport->getTipo());
						$typeTotalTableReport->setValor($valorTemporalTotal);
						if($valorTemporal=="")
							$valorTemporal="&nbsp;";
						$my_return .= "<td>".$valorTemporal. "</td>\n";
					}
					
				}
			}
			$my_return .= "</tr>\n";
		}
		if(permitirTableFoot($funciones))
			$my_return.=getFootTable($nameColumns,$visibilidad,$totales,$funciones);
		
		
		$my_return .= "</table>\n";
		$my_return .= getPaginate ( $dbx, $n, $page, $range ,$numSQL );
	} else {
		if ($dbx->str_error!="")
		{
			$my_return .= 'ERROR DE CONSULTA';
			logError("getTableReport","ERROR:INFORME001","ERROR DE CONSULTA",NULL,NULL,$dbx->str_error,$dbx->sql."($query)");
		}
		else
			$my_return .= 'SIN RESULTADOS ENCONTRADOS';
	}
	
	$my_return.="</div>";
	
	$objResponse->clear ( $GLOBALS['divTarget'], "innerHTML" );
	$objResponse->assign ( $GLOBALS['divTarget'], "innerHTML", $my_return );
	$objResponse->script("var CollapsiblePanel1 = new Spry.Widget.CollapsiblePanel('divInputsSearchReport',{contentIsOpen:false});");
	
	//$objResponse->call("new Spry.Widget.CollapsiblePanel(\"divInputsSearchReport\")");
	return $objResponse;
}


function getEstados($codEstado=NULL,$num_SQL)
{
	if(!isset($codEstado))
		$codEstado=-1;
	$my_estados="";
	for($i=-1;$i<=1;$i++)
	{
		$checked="";
		if($i==$codEstado)
			$checked=" checked ";
		$my_estados.="<label>".getMyEstadoProyecto($i)."<input name='estados' type='radio' onClick=\"xajax_changeEstadoReporte(this.value,$num_SQL)\" value='$i' $checked /></label>&nbsp;&nbsp;&nbsp;";
	}
	return $my_estados;
}
$xajax->registerFunction ( "changeEstadoReporte" );
function changeEstadoReporte($codEstado,$num_SQL)
{
	$objResponse = new xajaxResponse ( );
	$_SESSION['reporte_estado']=$codEstado;
	$objResponse->call("xajax_getTableReport($num_SQL)");
	return $objResponse;
}


