<?php
if(isset($xajax))
	$xajax->registerFunction ( "search" );
function search($data)
{
	$objResponse = new xajaxResponse ( );
	$arreglo=array();
	//$dd="";
	
	foreach ($data as $index=>$valor){
		if (preg_match ( "/(base_)/i", $index )) {
			$filtro = isset($data["filtro_$valor"])?$data["filtro_$valor"]:"";
			$input = isset($data["$valor"])?$data["$valor"]:"";
			$input_select = isset($data["select_$valor"])?$data["select_$valor"]:"";
			$arreglo[$valor]=array("filtro"=>"$filtro","input"=>"$input","input_select"=>"$input_select","index"=>"$valor");
			//$dd.="$index=>$valor($input)\n";
		}
		
	}
	
	//$objResponse->alert($dd);
	
	
	
	$cre_cod=$data['cre_cod'];
	$queryGral=" SELECT c.cre_tit,c.cre_sql,col.cor_tip,col.cor_tit,col.cor_nom,col.cor_vis,
	col.cor_vib,col.cor_sql,col.cor_sco,col.cor_fun,col.cor_gru  
	FROM cabecera_reportes c,columnas_reporte col 
	WHERE c.cre_cod=$cre_cod AND c.cre_cod=col.cor_cre_cod ORDER BY col.cor_ord";
	
	
	$query="";
	$filtros=array();
	$nameColumns=array();
	$agrupaciones=array();
	$dbx=new MySQL();
	if($dbx->query($queryGral))
	{
		while ($dbx->get())
		{
			if($query=="")
			{
				$query=$dbx->field("cre_sql");
				$query=isset($query)?strtolower($query):"";
			}
			$filtros[]=$dbx->field("cor_tip");
			$nameColumns[]=$dbx->field("cor_nom");
			$agrupaciones[]=$dbx->field("cor_gru");
			
		}
	}
	
	$agrupaciones=getMatrizAgrupacionesEncontradas($agrupaciones,$nameColumns);
	
	
	$queryPartes = getFiltroSQL($query,$order,$newType,$agrupaciones);
	
	
	$queryWhere=$queryPartes["WHERE"];
	
	
	
	$addQuery="";
	$especiales=array();
	foreach ($arreglo as $index=>$valor)
	{
		if(isset($valor['input']) && $valor['input']!="")
		{
			$_SESSION["modreporte_$cre_cod".$valor['index']]=$valor['input'];
			switch ($valor['filtro'])
			{
				case "normal":$addQuery.=/*getWHERE($addQuery).*/" AND $index like '%".$valor['input']."%' ";
				break;
				case "dinero":$addQuery.=/*getWHERE($addQuery).*/" AND $index ". (isMayor($valor['input_select'])?" >= ":" <= ").$valor['input']." ";
				break;
				case "porcentaje":$addQuery.=/*getWHERE($addQuery).*/" AND $index ". (isMayor($valor['input_select'])?" >= ":" <= ").$valor['input']." ";
				break;
				case "entero":$addQuery.=/*getWHERE($addQuery).*/" AND $index ". (isMayor($valor['input_select'])?" >= ":" <= ").$valor['input']." ";
				break;
				case "fecha":$addQuery.=/*getWHERE($addQuery).*/" AND $index ". (isMayor($valor['input_select'])?" >= ":" <= ")."'".$valor['input']."' ";
				break;
				case "mascara":$addQuery.=/*getWHERE($addQuery).*/" AND $index ='". $valor['input']."' ";
				break;
				
				case "especial_fecha":$especiales[$valor['index']]="\"".$valor['input']."\"";
				break;
				
				default:$addQuery.="";
				break;
			}
		}
		else unset($_SESSION["modreporte_$cre_cod".$valor['index']]);
		
	}
	
	$_SESSION["especiales"]=$especiales;
	if($addQuery!="")
	{
		$_SESSION["current_search"]=$addQuery;
	}
	else unset($_SESSION["current_search"]);
	
	$objResponse->call($data['funcion_destino_search']."($cre_cod)");
	return $objResponse;
}
function getArrayFiltros()
{
	return array("normal","dinero","porcentaje","entero","fecha","especial_fecha");
}
function getWHERE($addquery)
{
	if($addquery=="" && $_SESSION["current_search"]=="")
		return "  ";
	else return " AND ";
}
function isMayor($input)
{
	if($input=="mayor" )
		return TRUE;
	else return FALSE;
}

?>