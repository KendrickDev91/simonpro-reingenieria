<?php
	
$xajax->registerFunction ( "splash" );

function splash($numGrafico=1) 
{
	
	$objResponse = new xajaxResponse ( );
	$my_return="";
	
	$id_div_splash="container_splash";
	
	switch ($numGrafico)
	{
		case 1:
			$my_return.=getControlesChart($id_div_splash,$numGrafico)."\n";
			$my_return.="<div id='$id_div_splash'></div>\n";
			getDialogShowGRALComun($objResponse,"box",$my_return,"GRAFICA DE PORCENTAJES",1000,TRUE);
			$objResponse->call("xajax_splash_grafico_porcentajes()");
		break;
		case 2:
			$my_return.=getControlesChart($id_div_splash,$numGrafico)."\n";
			$my_return.="<div id='".$id_div_splash."_tabla'></div>\n";
			$my_return.="<div id='$id_div_splash'></div>\n";
			getDialogShowGRALComun($objResponse,"box",$my_return,"EJECUCION FINANCIERA POR FINANCIADOR",1000,TRUE);
			$objResponse->call("xajax_splash_grafico_ejecucion_financiera_financiador()");
		break;
		case 3:
			$my_return.=getControlesChart($id_div_splash,$numGrafico)."\n";
			$my_return.="<div id='$id_div_splash'></div>\n";
			getDialogShowGRALComun($objResponse,"box",$my_return,"PARTICIPACION DE FINANCIADORES",1000,TRUE);
			$objResponse->call("xajax_splash_financiadores()");
		break;
		case 4:
			$my_return.=getControlesChart($id_div_splash,$numGrafico)."\n";
			$my_return.="<div id='$id_div_splash'></div>\n";
			getDialogShowGRALComun($objResponse,"box",$my_return,"PROGRAMAS POR MUNICIPIO",1000,TRUE);
			$objResponse->call("xajax_splash_cobertura_geografica()");
		break;
		case 5:
			$my_return.=getControlesChart($id_div_splash,$numGrafico)."\n";
			$my_return.="<div id='$id_div_splash'></div>\n";
			getDialogShowGRALComun($objResponse,"box",$my_return,"PROGRAMAS POR COMUNIDAD",1000,TRUE);
			$objResponse->call("xajax_splash_cobertura_geografica_comunidades()");
		break;
		default:
			$my_return.=getControlesChart($id_div_splash,0)."\n";
			$my_return.="<div id='$id_div_splash'></div>\n";
			getDialogShowGRALComun($objResponse,"box",$my_return,"GRAFICAS",1000,TRUE);
			$objResponse->call("xajax_splash_grafico_porcentajes()");
		break;
	}
	$objResponse->assign ( "$id_div_splash", "innerHTML","PROCESANDO..." );
	
	return $objResponse;

}
$xajax->registerFunction ( "splash_grafico_porcentajes" );

function splash_grafico_porcentajes($cmp_cod=NULL,$pro_sta=NULL,$pro_cod=NULL,$fec_desde_ini=NULL,$fec_hasta_ini=NULL,$fec_desde_fin=NULL,$fec_hasta_fin=NULL)
{
	if($cmp_cod=="")
		$cmp_cod=NULL;
	if($pro_sta=="")
		$pro_sta=NULL;
	if($pro_cod=="")
		$pro_cod=NULL;
	
	if($fec_desde_ini=="")
		$fec_desde_ini=NULL;
	if($fec_hasta_ini=="")
		$fec_hasta_ini=NULL;
	if($fec_desde_fin=="")
		$fec_desde_fin=NULL;
	if($fec_hasta_fin=="")
		$fec_hasta_fin=NULL;	
	
	
	$objResponse = new xajaxResponse ( );
	$id_div_splash="container_splash";
	$objResponse->assign ( "$id_div_splash", "innerHTML","PROCESANDO..." );
	$objResponse->script(generarChartSplash($id_div_splash,$cmp_cod,$pro_sta,$pro_cod,$fec_hasta_ini,$fec_hasta_ini,$fec_desde_fin,$fec_hasta_fin));
	return $objResponse;
}

$xajax->registerFunction ( "splash_grafico_ejecucion_financiera_financiador" );

function splash_grafico_ejecucion_financiera_financiador($cmp_cod=NULL,$pro_sta=NULL,$pro_cod=NULL)
{
	if($cmp_cod=="")
		$cmp_cod=NULL;
	if($pro_sta=="")
		$pro_sta=NULL;
	if($pro_cod=="")
		$pro_cod=NULL;
	
	$objResponse = new xajaxResponse ( );
	$id_div_splash="container_splash";
	$objResponse->assign ( "$id_div_splash", "innerHTML","PROCESANDOOOO..." );
	$objResponse->assign ( $id_div_splash."_tabla","innerHTML",generarChart2Tabla($id_div_splash,$cmp_cod,$pro_sta) );
	$objResponse->script(generarChartSplash_2($id_div_splash,$cmp_cod,$pro_sta,$pro_cod));
	return $objResponse;
}
$xajax->registerFunction ( "splash_financiadores" );

function splash_financiadores($cmp_cod=NULL,$pro_sta=NULL,$pro_cod=NULL)
{
	if($cmp_cod=="")
		$cmp_cod=NULL;
	if($pro_sta=="")
		$pro_sta=NULL;
	if($pro_cod=="")
		$pro_cod=NULL;
	
	$objResponse = new xajaxResponse ( );
	$id_div_splash="container_splash";
	$objResponse->assign ( "$id_div_splash", "innerHTML","PROCESANDO..." );
	$objResponse->script(generarChartSplash_3($id_div_splash,$cmp_cod,$pro_sta,$pro_cod));
	return $objResponse;
}
$xajax->registerFunction ( "splash_cobertura_geografica" );
function splash_cobertura_geografica($cmp_cod=NULL,$pro_sta=NULL,$pro_cod=NULL)
{
	if($cmp_cod=="")
		$cmp_cod=NULL;
	if($pro_sta=="")
		$pro_sta=NULL;
	if($pro_cod=="")
		$pro_cod=NULL;
	
	$objResponse = new xajaxResponse ( );
	$id_div_splash="container_splash";
	$objResponse->assign ( "$id_div_splash", "innerHTML","PROCESANDO..." );
	$objResponse->script(generarChartSplash_4($id_div_splash,$cmp_cod,$pro_sta,$pro_cod));
	return $objResponse;
}
$xajax->registerFunction ( "splash_cobertura_geografica_comunidades" );
function splash_cobertura_geografica_comunidades($cmp_cod=NULL,$pro_sta=NULL,$pro_cod=NULL)
{
	if($cmp_cod=="")
		$cmp_cod=NULL;
	if($pro_sta=="")
		$pro_sta=NULL;
	if($pro_cod=="")
		$pro_cod=NULL;
	
	$objResponse = new xajaxResponse ( );
	$id_div_splash="container_splash";
	$objResponse->assign ( "$id_div_splash", "innerHTML","PROCESANDO..." );
	$objResponse->script(generarChartSplash_5($id_div_splash,$cmp_cod,$pro_sta,$pro_cod));
	return $objResponse;
}




/*******************************************************/
/**************FUNCIONES EXTRAS*************************/
/*******************************************************/
function getDias($pro_fei,$pro_fef)
{
	$calculador = new clsWorkDays ( );
	
	$inicioreal = $pro_fei;
					
	$fechafin = $pro_fef;
	
	$fecha_actual = date ( "Y-m-d" );
	
	$diasdif = $calculador->days_diff ( $fecha_actual, $fechafin );
	
	//$objResponse->alert("diasDif: $diasdif");
	

	if ($diasdif > 0) {
		$diasrestantes = $calculador->days_diff ( $fecha_actual, $fechafin );
	} else {
		$diasrestantes = intval ( $calculador->days_diff ( $fechafin, $fecha_actual ) ) * (- 1);
	
	}
	
	$diastotal = $calculador->days_diff ( $inicioreal, $fechafin );
	$diastotal=getDiaVacio($diastotal);
	$diasrestantes=($diasrestantes<0)?0:getDiaVacio($diasrestantes);
	$diasrestantes=$diastotal-$diasrestantes;
	return array("diastotal"=>intval($diastotal),"diasrestantes"=>intval($diasrestantes));
}
/**
 * Metodo que generar COMPONENTES y ESTADO DE PROYECTOS los controles visuales para los charts de reportes
 *
 * @param unknown_type id del div que contenera al grafico
 * @param unknown_type Numero del grafico que se desea retornar
 * @return Codigo html de los controladores
 */
function getControlesChart($id_div_splash,$numChart)
{
	$my_return="";
	$id_select="cmp_cod";
	$id_select_proyecto="pro_cod";
	$id_estado="estadoradio";
	$dbx=new MySQL();
	if($dbx->query("SELECT c.cmp_cod,c.cmp_nom FROM componente c ORDER BY c.cmp_nom"))
	{
		$my_return .= "<select id='$id_select' onChange='actualizarComponenteChart(this.value,\"$id_estado\",\"$id_select_proyecto\",\"$id_div_splash\",$numChart)' style='display:inline-block;'>";
		$my_return .= "<option value=''>TODOS</option>";
		while($dbx->get())
		{
			$cmp_cod=$dbx->field("cmp_cod");
			$cmp_nom=$dbx->field("cmp_nom");
			$my_return .= "<option value='$cmp_cod'>$cmp_nom</option>";
		}
		$my_return .= "</select>";
	}
	
	$my_return.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	$my_return.="<div id='div_chart_proy' style='display:inline-block;'>";
	if($dbx->query("SELECT p.pro_id,p.pro_nom,p.pro_cod FROM proyecto p WHERE p.pro_sta=1 ORDER BY p.pro_id"))
	{
		$my_return .= "<select id='$id_select_proyecto' onChange='actualizarProyectoChart(this.value,\"$id_select\",\"$id_estado\",\"$id_div_splash\",$numChart)' >";
		$my_return .= "<option value=''>TODOS</option>";
		while($dbx->get())
		{
			$pro_id=$dbx->field("pro_id");
			$pro_nom=$dbx->field("pro_nom");
			$pro_cod=$dbx->field("pro_cod");
			$my_return .= "<option value='$pro_cod'>".(char_normalize_inversa(truncarTexto("($pro_id)$pro_nom",40)))."</option>";
		}
		$my_return .= "</select>";
	}
	else $my_return.="No existen Proyectos";
	$my_return.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	$my_return.="</div>";
	
	$my_return.="<div style='display:inline-block;'>";
	$my_return .= "<label>Activos<input onclick=\"actualizarEstadoChart(1,'$id_select','$id_select_proyecto','$id_div_splash',$numChart);
				xajax_change_div_proyects_list('$id_div_splash','$id_select','$id_estado','$id_select_proyecto',$numChart,1);\" style=\"border:0px;\" type='radio' name='$id_estado' value='1' checked /></label>&nbsp; | &nbsp;";
	$my_return .= "<label>En Proceso<input onclick=\"actualizarEstadoChart(-1,'$id_select','$id_select_proyecto','$id_div_splash',$numChart);
				xajax_change_div_proyects_list('$id_div_splash','$id_select','$id_estado','$id_select_proyecto',$numChart,-1);\" style=\"border:0px;\" type='radio' name='$id_estado' value='-1' /></label>&nbsp; | &nbsp;";
	$my_return .= "<label>Concluidos<input onclick=\"actualizarEstadoChart(0,'$id_select','$id_select_proyecto','$id_div_splash',$numChart);
				xajax_change_div_proyects_list('$id_div_splash','$id_select','$id_estado','$id_select_proyecto',$numChart,0);\" style=\"border:0px;\" type='radio' name='$id_estado' value='0' /></label>&nbsp; | &nbsp;";
	$my_return .= "<label>Todos<input onclick=\"actualizarEstadoChart(-100,'$id_select','$id_select_proyecto','$id_div_splash',$numChart);
				xajax_change_div_proyects_list('$id_div_splash','$id_select','$id_estado','$id_select_proyecto',$numChart,-100);\" style=\"border:0px;\" type='radio' name='$id_estado' value='' /></label>";
	
	$my_return.="</div>";
	
	
	
	
	
	
	
	
	$my_return.="<br>";
	
	$fechasArray=array("fec_desde_ini"=>"Fecha Inicio Desde:","fec_hasta_ini"=>"Fecha Inicio Hasta:","fec_desde_fin"=>"Fecha Final Desde:","fec_hasta_fin"=>"Fecha Final Hasta:");
	$datePickers="";
	foreach ($fechasArray as $index=>$valor)
	{
		$my_return .= "$valor<input name='$index' id='$index' type='text' value='' size='15' maxlength='15'  />&nbsp;&nbsp;";
		$datePickers.="iniDatePicker('$index');";
	}
	$my_return.="<script language='javascript'>							
								$datePickers	
							</script>";		
	return $my_return;
}
$xajax->registerFunction ( "change_div_proyects_list" );

function change_div_proyects_list($id_div_splash,$id_select,$id_estado,$id_select_proyecto,$numChart,$pro_sta=1)
{

	$objResponse = new xajaxResponse ( );
	$my_return="";
	$dbx=new MySQL();
	if($pro_sta==-100)
		$cod_pro_sta="";
	else $cod_pro_sta=" WHERE p.pro_sta=$pro_sta";
	if($dbx->query("SELECT p.pro_id,p.pro_nom,p.pro_cod FROM proyecto p $cod_pro_sta ORDER BY p.pro_id"))
	{
		$my_return .= "<select id='$id_select_proyecto' onChange='actualizarProyectoChart(this.value,\"$id_select\",\"$id_estado\",\"$id_div_splash\",$numChart)'>";
		$my_return .= "<option value=''>TODOS</option>";
		while($dbx->get())
		{
			$pro_id=$dbx->field("pro_id");
			$pro_nom=$dbx->field("pro_nom");
			$pro_cod=$dbx->field("pro_cod");
			$my_return .= "<option value='$pro_cod'>".((truncarTexto("($pro_id)$pro_nom",40)))."</option>";
		}
		$my_return .= "</select>";
	}
	else $my_return.="No existen Proyectos";
	$my_return.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$objResponse->assign ( "div_chart_proy", "innerHTML",  utf8_decode( $my_return ) );	
	return $objResponse;	
}

?>