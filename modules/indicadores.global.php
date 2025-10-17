<?php



$xajax->registerFunction ( "load_indicadores_global" );

function load_indicadores_global($newRange='',$newPage='',$order='',$typeOrder="2",$cmp_cod=NULL,$objResp=NULL) {
	if(isset($objResp))
		$objResponse=$objResp;
	else $objResponse = new xajaxResponse ( );
	
	
	if(isset($cmp_cod) && $cmp_cod!="")
		$_SESSION["cmp_cod"]=$cmp_cod;
	else $cmp_cod=$_SESSION["cmp_cod"];
	
	$datosProcesar=array(
			"ico_cod"=>array("NOMBRECOLUMNA"=>"ico_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Codigo ProyInd","ANCHO"=>"0%","MASCARA"=>""),
			"cmp_nom"=>array("NOMBRECOLUMNA"=>"cmp_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Componente","ANCHO"=>"20%","MASCARA"=>""),
			"igl_ord"=>array("NOMBRECOLUMNA"=>"igl_ord","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Orden Indicador","ANCHO"=>"15%","MASCARA"=>""),
			"igl_nom"=>array("NOMBRECOLUMNA"=>"igl_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Indicador","ANCHO"=>"20%","MASCARA"=>""),
			"igl_des"=>array("NOMBRECOLUMNA"=>"igl_des","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Descripcion de Indicador","ANCHO"=>"20%","MASCARA"=>""),
			"ipe_nom"=>array("NOMBRECOLUMNA"=>"ipe_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Periodicidad","ANCHO"=>"20%","MASCARA"=>"")
	);
	$query = "SELECT ic.ico_cod,c.cmp_nom,ig.igl_nom,ig.igl_ord,ig.igl_des,p.ipe_nom FROM indicador_componente ic,indicador_global ig,componente c, periodicidad p 
	WHERE  ic.ico_igl_cod=ig.igl_cod AND c.cmp_cod=ic.ico_cmp_cod AND ic.ico_ipe_cod=p.ipe_cod AND c.cmp_cod=$cmp_cod";
	
	$nombreCampoPrincipal="ico_cod";
	$pressTR = TRUE;
	$divTarget="gral_indicadores_div";
	$funcionDestino="xajax_load_indicadores_global";
	$functionOfChange="xajax_change_periodos_indicadores(token)";
	$divOnChange="componentes_generadorreporte";
	$divDialog=NULL;
	
	$botonAgregar="xajax_edit_indicador_global('',$cmp_cod);";
	$botonEditar="xajax_edit_indicador_global( token ,$cmp_cod);";
	$botonEliminar="xajax_conf_del_indicador_global( token ,$cmp_cod);";
	
	$codPermisoMostrar=182;
	$codPermisoAgregar=183;
	$codPermisoEditar=184;
	$codPermisoEliminar=185;
	
	$tituloSector="Lista de indicadores";
	
	$range = getRangeComun($newRange,"load_indicadores_global");
 	if(isset($newPage) && $newPage!="")
		$page = $newPage;
	else $page=1;
	
	$order="igl_ord";
	
	transmisionDatos($objResponse,$range,$page,$order,$typeOrder,$tituloSector,$query,$datosProcesar,$nombreCampoPrincipal,$pressTR,$divTarget,
	$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,
	$codPermisoMostrar,$codPermisoAgregar,$codPermisoEditar,$codPermisoEliminar);
	
	return $objResponse;
}


$xajax->registerFunction ( "edit_indicador_global" );

function edit_indicador_global($ico_cod ,$cmp_cod) {
	
	
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	$query= "SELECT ic.ico_cod,ic.ico_igl_cod,ic.ico_cmp_cod,ic.ico_ipe_cod FROM indicador_componente ic
	WHERE ic.ico_cod=$ico_cod";
	$msgError="";
	$dbx=new MySQL();
	//$ipr_cod = "";
	$ico_igl_cod = "";
	$ico_cmp_cod = "";
	$ico_ipe_cod = "";
	
	
	$titulo = "Nuevo Indicador";
	if (isset ( $ico_cod ) && $ico_cod != "")
	{
		if($dbx->get($query))
		{
			$ico_igl_cod = $dbx->field ( "ico_igl_cod" );
			$ico_cmp_cod = $dbx->field ( "ico_cmp_cod" );
			$ico_ipe_cod = $dbx->field ( "ico_ipe_cod" );

			$titulo = "Editando Indicadores";
		}
		else{if($dbx->str_error!="")$msgError="La consulta SQL realizada tiene errores.";}
	}
	
	if($msgError=="")
	{
		$varCampoPrincipal="ico_cod";
		$nombreTabla="indicador_componente";
		$nombreFormulario="frm_indicadorcomponente";
		$nombreSaveForm="save_Indicador_Global";
		$divDialog="dialog_msg";
		//$funcionQueActualizaLista="xajax_generarIndicadoresGlobalPeriodo";
		
		$campos=array(
			"ico_cod"=>array("VALOR"=>"$ico_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Codigo"),
			"ico_igl_cod"=>array("VALOR"=>"$ico_igl_cod","TIPO"=>"select","CONTROLAR"=>FALSE,"TITULO"=>"Indicador","OPCIONES"=>identificarMascaraDialogComun("SELECT igl_cod,igl_nom FROM indicador_global ORDER BY igl_ord")),
			"ico_cmp_cod"=>array("VALOR"=>"$cmp_cod","TIPO"=>"hidden","CONTROLAR"=>TRUE,"TITULO"=>"Componente"),
			"ico_ipe_cod"=>array("VALOR"=>"$ico_ipe_cod","TIPO"=>"select","CONTROLAR"=>TRUE,"TITULO"=>"Periodicidad","OPCIONES"=>identificarMascaraDialogComun("SELECT ipe_cod,ipe_nom FROM periodicidad ORDER BY ipe_nom"))
			);
		$mensajeAdvertencia="El hecho de realizar cambios en esta seccion eliminara los periodos y 
		datos anteriormente establecidos y se generaran nuevos periodos sin datos para este indicador.";
		$my_return.=getTableBoxContentComun($varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,
		$nombreSaveForm,$divDialog,NULL,$mensajeAdvertencia);
		getDialogShowGRALComun($objResponse,$divDialog,$my_return,$titulo,600);
	}
	else myAlertMSGComun($objResponse,$msgError);
	
	return $objResponse;
}


$xajax->registerFunction ( "save_Indicador_Global" );

function save_Indicador_Global($data) {
	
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
	$cmp_cod=$data["ico_cmp_cod"];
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
				else{
					$ico_cod=mysql_insert_id();
					//actualizarPeriodosIndicadores($dbx,$data["ico_cmp_cod"]);
					generarFechasPeriodoIndicador($ico_cod,$data["ico_cmp_cod"]);
				}
				
				break;
			case "edit" :
				$dbx->update( "$nombreTabla" , "$nombreCampoPrincipal=$codigo");
				foreach ( $data as $index => $valor ) {
					$dbx->edit ( $index, htmlentities(utf8_decode($valor)));
				}
				if (! $dbx->update())
					$msg = "- No se pudo actualizar los datos introducidos.\n";
					generarFechasPeriodoIndicador($data["ico_cod"],$data["ico_cmp_cod"]);
				break;
		}
	}
	if($msg!="")
	{
		$objResponse->alert("Se presentaron los sgtes errores:\n".$msg);
		
	}
	else
	{
		$objResponse->clear ( "periodos_indicadores_div", "innerHTML" );
		$objResponse->call("$('#".$divDialog."').dialog('destroy')");
		$objResponse->call("$('#".$nombreFormulario."').attr('id','')");
		$objResponse->call("xajax_load_indicadores_global('','','',2,$cmp_cod)");
	}
	
	return $objResponse;
}
function generarFechasPeriodoIndicador($ico_cod,$cmp_cod)
{
	$dbx=new MySQL();
	$dbx->delete("indicador_periodo","ita_ico_cod=$ico_cod");
	
	if($dbx->get("SELECT c.cmp_fin,c.cmp_ffi,p.ipe_nom  FROM indicador_componente ic,componente c,periodicidad p 
	WHERE ic.ico_cmp_cod=c.cmp_cod AND ic.ico_ipe_cod=p.ipe_cod AND ic.ico_cod=$ico_cod"))
	{
		$fec_ini=$dbx->field("cmp_fin");
		$fec_fin=$dbx->field("cmp_ffi");
		$lapso=$dbx->field("ipe_nom");
		
		
		$fechas=array();
		$lapso=strtolower($lapso);
		$fechas_ini = explode ( "-", $fec_ini );
		$fei_year = $fechas_ini [0];
		$fei_month = $fechas_ini [1];
		$fei_day = $fechas_ini [2];
		
		
		$contador=0;
		$contadorFechas=0;
		while(TRUE)
		{
			switch ($lapso)
			{
				
				case "anual":$fecAux=getAnioLapsos($lapso,$fei_year);
				if(getFechaLapso($fecAux[$contador],$fec_ini,$fec_fin,1))
					$fechas[$contadorFechas]=$fecAux[0];
				$fei_year++;
				break;
				case "semestral":$fecAux=getAnioLapsos($lapso,$fei_year);
				if(getFechaLapso($fecAux[$contador],$fec_ini,$fec_fin,1))
					$fechas[$contadorFechas]=$fecAux[$contador];
				$contador++;
				if($contador>=2)
				{
					$contador=0;
					$fei_year++;
				}
				break;
				case "semestral usaid":$fecAux=getAnioLapsos($lapso,$fei_year);
				if(getFechaLapso($fecAux[$contador],$fec_ini,$fec_fin,1))
					$fechas[$contadorFechas]=$fecAux[$contador];
				$contador++;
				if($contador>=2)
				{
					$contador=0;
					$fei_year++;
				}
				break;
				case "trimestral":$fecAux=getAnioLapsos($lapso,$fei_year);
				
				if(getFechaLapso($fecAux[$contador],$fec_ini,$fec_fin,1))
					$fechas[$contadorFechas]=$fecAux[$contador];
				$contador++;
				if($contador>=4)
				{
					$contador=0;
					$fei_year++;
				}
				break;
				
				default:break;
			}
			
			if(diferenciaFechas($fechas[$contadorFechas],$fec_fin) || count($fechas)==0)
				$contadorFechas++;
			else {
				$contadorFechas++;
				$fechas[$contadorFechas]=$fec_fin;
				break;
			}
		}
		
		foreach ($fechas as $index=>$valor)
		{
			
			$dbx->insert("indicador_periodo");
			$dbx->add("ita_ico_cod",$ico_cod);
			$dbx->add("ita_val",0);
			//$dbx->add("ita_fec",$ico_cod);
			$dbx->add("ita_obs","");
			$dbx->add("ita_vsu",0);
			$dbx->add("ita_ves",0);
			$dbx->add("ita_fsu",$valor);
			if(!$dbx->insert())
				logError("generarFechasPeriodoIndicador","ERROR:INDICADORGLOBALS001","No se pudo guardar algun periodo del indicador",NULL,NULL,$dbx->str_error,$dbx->sql);
			
		}
	}
	else logError("generarFechasPeriodoIndicador","ERROR:INDICADORGLOBALS002","No s pudo obtener datos del componenten para generar sus fechas programadas",NULL,NULL,$dbx->str_error,$dbx->sql);
	
}
function getAnioLapsos($lapso,$anio)
{
	$arrayDias=array();
	switch ($lapso)
	{
		case "anual":$arrayDias=array(0=>"$anio-12-30");
		break;
		case "semestral":$arrayDias=array(0=>"$anio-6-30",1=>"$anio-12-30");
		break;
		case "semestral usaid":$arrayDias=array(0=>"$anio-3-30",1=>"$anio-9-30");
		break;
		case "trimestral":$arrayDias=array(0=>"$anio-3-30",1=>"$anio-6-30",2=>"$anio-9-30",3=>"$anio-12-30");
		break;
		default:$arrayDias=array(0=>"$anio-6-30",1=>"$anio-12-30");
		break;
	}
	return $arrayDias;
}
function diferenciaFechas($fecact,$fecfin)
{
	if(isset($fecact) && $fecact!="" && isset($fecfin) && $fecfin!="")
	{
		$calculador = new clsWorkDays ( );
		$diasdif = $calculador->days_diff ( $fecact, $fecfin );
		
		if ($diasdif > 0) {
			return TRUE;
		} else return FALSE;
		
	}
	else return FALSE;
}
function getFechaLapso($fecact,$fecini,$fecfin,$dias)
{
	$valRetorno=FALSE;
	$calculador = new clsWorkDays ( );
	$diasdif1 = $calculador->days_diff ( $fecini, $fecact );
	$diasdif2 = $calculador->days_diff ( $fecact, $fecfin );
	
	if ($diasdif1 > 0) 
		$diasrestantes_diasdif1 = $diasdif1;
	else $diasrestantes_diasdif1 = intval ( $calculador->days_diff ( $fecact, $fecini ) ) * (- 1);	
	
	if ($diasdif2 > 0) 
		$diasrestantes_diasdif2 = $diasdif2;
	else $diasrestantes_diasdif2 = intval ( $calculador->days_diff ( $fecfin, $fecact ) ) * (- 1);	
	/*difFechas($fec_ini,$fecAux[$contador])
	,difFechas($fecAux[$contador],$fec_fin)*/
	if($diasrestantes_diasdif1>$dias && $diasrestantes_diasdif2>$dias)
		$valRetorno=TRUE;
	return $valRetorno;
}
$xajax->registerFunction ( "conf_del_indicador_global" );

function conf_del_indicador_global($ico_cod,$cmp_cod) {
	$objResponse = new xajaxResponse ( );
	$accion="xajax_del_indicador_global($ico_cod,$cmp_cod);";
	myAlertMSGComunOption($objResponse,"Desea borrar el indicador seleccionado??",$accion,"dialog_msg");
	return $objResponse;
}

$xajax->registerFunction ( "del_indicador_global" );

function del_indicador_global($ico_cod,$cmp_cod) {
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	if(!$dbx->delete("indicador_componente","ico_cod=$ico_cod"))
		$objResponse->alert("No se pudo borrar el indicador seleccionado.");
	else 
	{
		$objResponse->clear ( "periodos_indicadores_div", "innerHTML" );
		$objResponse->call("xajax_load_indicadores_global('','','',2,$cmp_cod)");
	}
	return $objResponse;
}

$xajax->registerFunction ( "generarIndicadoresGlobalPeriodo" );
function generarIndicadoresGlobalPeriodo()
{
	$objResponse = new xajaxResponse ( );
	$objResponse->call("xajax_load_indicadores_global()");
	return $objResponse;
}

/***************************************************************************/
/********************************CHART DE INDICADORES********************************/
/***************************************************************************/
function generarChartIndicador($ico_cod,$divtarget="",$esPrint=TRUE,$esClick=FALSE,$ita_fsu='')
{
	//$cmp_cod,$igl_cod
	$query="SELECT ic.ico_igl_cod,ic.ico_cmp_cod,ig.igl_nom,c.cmp_nom,u.uni_nom ,u.uni_abr
	FROM indicador_componente ic,indicador_global ig,componente c,unidad u 
	WHERE ic.ico_cmp_cod=c.cmp_cod AND ic.ico_igl_cod=ig.igl_cod AND ic.ico_cod=$ico_cod AND ig.igl_uni_cod=u.uni_cod";
	
	
	$dbx=new MySQL();
	

	$igl_nom="";
	$cmp_nom="";
	$unidad="";
	$unidad_abr="";
	$ico_cmp_cod="";
	$valores=array();
	if($dbx->get($query))
	{
		$ico_igl_cod=$dbx->field("ico_igl_cod");
		$ico_cmp_cod=$dbx->field("ico_cmp_cod");
		$cmp_nom=$dbx->field("cmp_nom");
		$igl_nom=$dbx->field("igl_nom");
		$unidad=$dbx->field("uni_nom");
		$unidad_abr=$dbx->field("uni_abr");
		$valores=getArregloDatosIndicadorProyecto($dbx,$ico_cmp_cod,$ico_igl_cod,$ita_fsu);
	}
	else if($dbx->str_error!="")
		logError("generarChartIndicador","ERROR:INDICADORGLOBALS004","No se pudo generar el chart",NULL,NULL,$dbx->str_error,$dbx->sql);
	
	$fechasCMP=array();
	if($dbx->query("SELECT ip.ita_cod,ip.ita_fsu ,ip.ita_val FROM indicador_periodo ip WHERE ip.ita_ico_cod=$ico_cod ORDER BY ip.ita_fsu"))
	{
		while ($dbx->get())
			$fechasCMP[$dbx->field("ita_cod")]=array("valor"=>$dbx->field("ita_val"),"fecha"=>$dbx->field("ita_fsu"));
	}
	else if($dbx->str_error!="")logError("generarChartIndicador","ERROR:INDICADORGLOBALS005","No se pudo obtener fechas del componente",NULL,NULL,$dbx->str_error,$dbx->sql);
	
	
	
	$seriesCMP="";
	if(count($fechasCMP)>0)
	{
		$seriesCMP .="{";
		$seriesCMP .= "name: 'Componente',";
		
		$seriesCMP .= "data: [";
		$primero=TRUE;
		foreach ($fechasCMP as $index_cmp=>$valor_cmp)
		{
			$valor=$valor_cmp["valor"];
			$fechaTemp=explode("-",$valor_cmp["fecha"]);
			$anio = $fechaTemp[0];
			$mes = $fechaTemp[1];
			$dia = $fechaTemp[2];
			if($primero)
			{
				$seriesCMP .= "[Date.UTC($anio,  $mes, $dia), $valor ]";
				$primero=FALSE;
			}
			else $seriesCMP .= ",[Date.UTC($anio,  $mes, $dia), $valor   ]";
		}
		$seriesCMP.="]";
		$seriesCMP .="}";
	
	}
	
	//$my_return2="";
	$my_return="";
	$esPrimerIndicador=TRUE;
	foreach ($valores as $index=>$valor)
	{
		if($esPrimerIndicador)
			$esPrimerIndicador=FALSE;	
		else $my_return.=",";
		$my_return .="{";
		
		$my_return .= "name: '$index',";
		$my_return .= "data: [";
		$primero=TRUE;
		foreach ($valor as $index_hit=>$valor_hit)
		{
			//$my_return2.="[".$valor_hit["ipp_val"]."-+".$valor_hit["hit_fec"]."]";
			//logError("",$valor_hit["ipp_val"],$valor_hit["hit_fec"]);
			$valor=$valor_hit["ipp_val"];
			$fechaTemp=explode("-",$valor_hit["hit_fec"]);
			$anio = $fechaTemp[0];
			$mes = $fechaTemp[1];
			$dia = $fechaTemp[2];
			if($primero)
			{
				$my_return .= "[Date.UTC($anio,  $mes, $dia), $valor   ]";
				$primero=FALSE;
			}
			else $my_return .= ",[Date.UTC($anio,  $mes, $dia), $valor   ]";
		}
		$my_return.="]";
		$my_return .="}";
		
	}
	
	if($divtarget=="")
		$divtarget="container_chart";
		
	$codeChart="var chart;
	$(document).ready(function() {
	   chart = new Highcharts.Chart({
	   
	   	 	
	      chart: {
	         renderTo: '$divtarget',
	         zoomType: 'x',
	         type: 'spline'
	      },
	      credits: {
        	text: 'http://www.fdta-valles.org',
        	href: 'http://www.fdta-valles.org'
    	  },
	      title: {
	         text: '$igl_nom'
	      },
	      subtitle: {
	         text: '$cmp_nom'   
	      },
	      xAxis: {
	         type: 'datetime',
	         maxZoom: 14 * 24 * 3600000,
	         dateTimeLabelFormats: { // don't display the dummy year
	            month: '%e. %b %Y'
	         }
	         
	         
	      },
	      yAxis: {
	         title: {
	            text: '$unidad ($unidad_abr)'
	         },
	         min: 0
	      },
	      tooltip: {
	         formatter: function() {
	                   return '<b>'+ this.series.name +'</b><br/>'+
	               Highcharts.dateFormat('%e-%b-%Y', this.x) +'<br> '+ this.y +' $unidad_abr';
	         }
	         
	      },
	      ".($esClick?"
	      plotOptions: {
	        series: {
	            cursor: 'pointer',
	            point: {
	                events: {
	                    click: function() {
	                    	recolectarDatosGrafico(this.series.name,this.category,this.y);
	                       // alert ('Category: '+ this.category +', value: '+ this.y);
	                    }
	                }
	            }
	        }
	    },
		":"")."
	      series: [
	      $seriesCMP ,
	      $my_return
	      ]
	      ".($esPrint?"
	      ,exporting: {
	      	enabled: true,
        	filename: 'custom-file-name',
        	type: 'image/jpeg',
        	width: 1000
    		}":"")."
	   });
	   
	   
	});";
	return $codeChart;
}
$xajax->registerFunction ( "load_ChartIndicador" );

function load_ChartIndicador($ico_cod,$objResp=NULL) {
	if(isset($objResp))
		$objResponse=$objResp;
	else $objResponse = new xajaxResponse ( );
	
	//$objResponse->assign ( "container_chart", "innerHTML", generarChartIndicador($ico_cod) );
	$objResponse->script(generarChartIndicador($ico_cod));
	
	return $objResponse;
}
/***************************************************************************/
/********************************INDICADORES PERIODOS********************************/
/***************************************************************************/


$xajax->registerFunction ( "change_periodos_indicadores" );
function change_periodos_indicadores($ico_cod)
{
	$objResponse = new xajaxResponse ( );
	load_periodos_indicadores('','','',2,$ico_cod,$objResponse);
	load_ChartIndicador($ico_cod,$objResponse);

	return $objResponse;
}
$xajax->registerFunction ( "load_periodos_indicadores" );

function load_periodos_indicadores($newRange='',$newPage='',$order='',$typeOrder="2",$ico_cod=NULL,$objResp=NULL) {
	if(isset($objResp))
		$objResponse=$objResp;
	else $objResponse = new xajaxResponse ( );
	
	if(isset($ico_cod) && $ico_cod!="")
		$_SESSION["ico_cod"]=$ico_cod;
	else $ico_cod=$_SESSION["ico_cod"];
	
	
	$datosProcesar=array(
			"ita_cod"=>array("NOMBRECOLUMNA"=>"ita_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Codigo ProyInd","ANCHO"=>"0px","MASCARA"=>""),
			"ita_ves"=>array("NOMBRECOLUMNA"=>"ita_ves","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Meta","ANCHO"=>"60px","MASCARA"=>""),
			"ita_val"=>array("NOMBRECOLUMNA"=>"ita_val","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Resultado","ANCHO"=>"60px","MASCARA"=>""),
			"ita_vsu"=>array("NOMBRECOLUMNA"=>"ita_vsu","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Res.Acumulado","ANCHO"=>"60px","MASCARA"=>""),
			"ita_fec"=>array("NOMBRECOLUMNA"=>"ita_fec","TIPO"=>"normal","FORMATO"=>"fecha","VISIBLE"=>TRUE,"TITULO"=>"Fecha de registro","ANCHO"=>"50px","MASCARA"=>""),
			"ita_obs"=>array("NOMBRECOLUMNA"=>"ita_obs","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Observaci&oacute;n","ANCHO"=>"150px","MASCARA"=>""),
			"ita_fsu"=>array("NOMBRECOLUMNA"=>"ita_fsu","TIPO"=>"normal","FORMATO"=>"fecha","VISIBLE"=>TRUE,"TITULO"=>"Periodo de reporte","ANCHO"=>"50px","MASCARA"=>""),
	"ita_mca"=>array("NOMBRECOLUMNA"=>"ita_mca","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Metodo de<br>calculo","ANCHO"=>"60px","MASCARA"=>""),
	"ita_mve"=>array("NOMBRECOLUMNA"=>"ita_mve","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Metodo de<br>verificaci&oacute;n","ANCHO"=>"60px","MASCARA"=>""),
	"ita_fve"=>array("NOMBRECOLUMNA"=>"ita_fve","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Fuente de<br>verificaci&oacute;n","ANCHO"=>"60px","MASCARA"=>"")
			
					
	);
	$query = "SELECT i.ita_cod,i.ita_val,i.ita_fec,i.ita_obs,i.ita_vsu,i.ita_fsu,i.ita_ves,i.ita_mca,i.ita_mve,i.ita_fve FROM indicador_periodo i 
	WHERE i.ita_ico_cod=$ico_cod";
	
	$nombreCampoPrincipal="ita_cod";
	$pressTR = FALSE;
	$divTarget="periodos_indicadores_div";
	$funcionDestino="xajax_load_periodos_indicadores";
	$functionOfChange=NULL;
	$divOnChange=NULL;
	$divDialog=NULL;
	
	$botonAgregar=NULL;
	$botonEditar="xajax_edit_periodos_indicadores( token,$ico_cod);";
	$botonEliminar=NULL;
	
	$codPermisoMostrar=186;
	$codPermisoAgregar=188;
	$codPermisoEditar=189;
	$codPermisoEliminar=190;
	
	$tituloSector="Periodos de reporte de indicadores";
	
	if(!isset($order) || $order!="")
		$order="ita_fsu";
	
	
	$range = getRangeComun($newRange,"change_periodos_indicadores");
 	if(isset($newPage) && $newPage!="")
		$page = $newPage;
	else $page=1;
	transmisionDatos($objResponse,$range,$page,$order,$typeOrder,$tituloSector,$query,$datosProcesar,$nombreCampoPrincipal,$pressTR,$divTarget,
	$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,
	$codPermisoMostrar,$codPermisoAgregar,$codPermisoEditar,$codPermisoEliminar,
	111,184,252,201,210,220);
	
	return $objResponse;
}

$xajax->registerFunction ( "edit_periodos_indicadores" );

function edit_periodos_indicadores($ita_cod,$ico_cod) {
	
	
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	$query= "SELECT ip.ita_cod,ip.ita_ico_cod,ip.ita_val,ip.ita_fec,ip.ita_obs,ip.ita_vsu,ip.ita_fsu,ip.ita_ves,ic.ico_cmp_cod,ic.ico_igl_cod ,ip.ita_mem,ip.ita_cal,ip.ita_vto
	FROM indicador_periodo ip,indicador_componente ic
	WHERE ip.ita_cod=$ita_cod AND ip.ita_ico_cod=$ico_cod AND ip.ita_ico_cod=ic.ico_cod";
	$msgError="";
	$dbx=new MySQL();
	
	
	$ita_val = "";
	$ita_fec = "";
	$ita_obs = "";
	$ita_vsu = "";
	$ita_fsu = "";
	$ita_ves = "";
	$ita_mem = "";
	$ita_cal = "";
	$ita_mve = "";
	$ita_mca = "";
	$ita_fve = "";
	$ita_vto = "";
	$ico_cmp_cod = "";
	$ico_igl_cod = "";
	
	$titulo = "Nuevo Periodo de Indicador";
	if (isset ( $ita_cod ) && $ita_cod != "")
	{
		if($dbx->get($query))
		{
			$ita_val = $dbx->field ( "ita_val" );
			$ita_fec = $dbx->field ( "ita_fec" );
			$ita_obs = $dbx->field ( "ita_obs" );
			$ita_vsu = $dbx->field ( "ita_vsu" );
			$ita_fsu = $dbx->field ( "ita_fsu" );
			$ita_ves = $dbx->field ( "ita_ves" );
			$ita_mem = $dbx->field ( "ita_mem" );
			$ita_cal = $dbx->field ( "ita_cal" );
			$ita_mve = $dbx->field ( "ita_mve" );
			$ita_mca = $dbx->field ( "ita_mca" );
			$ita_fve = $dbx->field ( "ita_fve" );
			
			$ita_vto = $dbx->field ( "ita_vto" );
			
			$ico_cmp_cod = $dbx->field ( "ico_cmp_cod" );
			$ico_igl_cod = $dbx->field ( "ico_igl_cod" );
			
			$titulo = "Editando Periodo de Indicador";
		}
		else{if($dbx->str_error!="")$msgError="La consulta SQL realizada tiene errores.";}
	}
	
	if($msgError=="")
	{
		$varCampoPrincipal="ita_cod";
		$nombreTabla="indicador_periodo";
		$nombreFormulario="frm_indicador_periodo";
		$nombreSaveForm="save_periodos_indicadores";
		$divDialog="dialog_msg";
		//$funcionQueActualizaLista="xajax_generarComponenteGlobalPeriodo";
		
		$ita_vsu=0;
		
		
		$campos=array(
			"ita_cod"=>array("VALOR"=>"$ita_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Codigo","OPCIONES"=>""),
			"ita_ico_cod"=>array("VALOR"=>"$ico_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"indicador","OPCIONES"=>""),
//			"ita_cpe_cod"=>array("VALOR"=>"$ita_cpe_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"periodo","OPCIONES"=>"SELECT cpe_cod,cpe_fec FROM componente_periodo WHERE"),
			"ita_ves"=>array("VALOR"=>"$ita_ves","TIPO"=>"textfield","CONTROLAR"=>FALSE,"TITULO"=>"Meta","OPCIONES"=>""),
			"ita_val"=>array("VALOR"=>"$ita_val","TIPO"=>"textfield","CONTROLAR"=>FALSE,"TITULO"=>"Resultado","OPCIONES"=>""),
			"ita_vsu"=>array("VALOR"=>"$ita_vsu","TIPO"=>"textfield_disabled","CONTROLAR"=>FALSE,"TITULO"=>"Res.Acumulado","OPCIONES"=>""),
//			"ita_fec"=>array("VALOR"=>"$ita_fec","TIPO"=>"fecha","CONTROLAR"=>FALSE,"TITULO"=>"Fecha","OPCIONES"=>""),
			"ita_obs"=>array("VALOR"=>"$ita_obs","TIPO"=>"textarea","CONTROLAR"=>FALSE,"TITULO"=>"Observaci&oacute;n","OPCIONES"=>""),
			
//			"valorsugerido"=>array("VALOR"=>"$ita_vsu","TIPO"=>"textfield_disabled","CONTROLAR"=>FALSE,"TITULO"=>"Valor Sugerido","OPCIONES"=>""),
			"ita_fsu"=>array("VALOR"=>"$ita_fsu","TIPO"=>"fecha","CONTROLAR"=>FALSE,"TITULO"=>"Periodo de reporte","OPCIONES"=>""),
			"ita_mem"=>array("VALOR"=>"$ita_mem","TIPO"=>"textarea_disabled","CONTROLAR"=>FALSE,"TITULO"=>"Memoria de seleccionados","OPCIONES"=>""),
		
			"ita_mca"=>array("VALOR"=>"$ita_mca","TIPO"=>"textarea","CONTROLAR"=>FALSE,"TITULO"=>"Metodo de<br>calculo","OPCIONES"=>""),
			"ita_mve"=>array("VALOR"=>"$ita_mve","TIPO"=>"textarea","CONTROLAR"=>FALSE,"TITULO"=>"Metodo de<br>verificaci&oacute;n","OPCIONES"=>""),
			"ita_fve"=>array("VALOR"=>"$ita_fve","TIPO"=>"textarea","CONTROLAR"=>FALSE,"TITULO"=>"Fuente de<br>verificaci&oacute;n","OPCIONES"=>""),
		
			"ita_vto"=>array("VALOR"=>"$ita_vto","TIPO"=>"textfield","CONTROLAR"=>FALSE,"TITULO"=>"Puntos","OPCIONES"=>""),
			
			"cmp_cod"=>array("VALOR"=>"$ico_cmp_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Componente","OPCIONES"=>""),
			"igl_cod"=>array("VALOR"=>"$ico_igl_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"IndicadorG","OPCIONES"=>""),
			"ita_cal"=>array("VALOR"=>"$ita_cal","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"calculo","OPCIONES"=>"")
			
			
//			"fecha_sugerido"=>array("VALOR"=>"$ita_fsu","TIPO"=>"propuesta","CONTROLAR"=>FALSE,"TITULO"=>"Fecha Sugerida","OPCIONES"=>"")
			);
			
			
		
		$propuestaIndicadores="";
		
		$propuestaIndicadores.="<label>Resultado:<input type='text' id='valorsugerido' disabled value='' size='8'  /></label>
		<input type='button' id='bot_calc_indicador' value='calcular' onClick='calcularValorIndicador($ico_cod)' />
		<input type='button' id='bot_clean_indicador' value='Borrar' onClick='borrarValorIndicador()' />
		<br>";
		//$propuestaIndicadores.=getPropuestaIndicadores($ico_cmp_cod,$ico_igl_cod);
		$propuestaIndicadores.="<div id='divBoxChart'></div>\n";
			
		$my_return.=getTableBoxContentComun($varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,
		$nombreSaveForm,$divDialog,NULL,$propuestaIndicadores);
		
		
		
		
		getDialogShowGRALComun($objResponse,$divDialog,$my_return,$titulo,600);
		$objResponse->script(generarChartIndicador($ico_cod,"divBoxChart",FALSE,TRUE,$ita_fsu));
		$objResponse->script("$('#ita_vto').val('$ita_cal');");
	}
	else myAlertMSGComun($objResponse,$msgError);
	
	return $objResponse;
}
$xajax->registerFunction ( "procesarCalculoIndicadores" );

function procesarCalculoIndicadores($ico_cod ,$valores) {
	$objResponse = new xajaxResponse ();
	
	$valoresArray=explode(";",$valores);
	$suma=0;
	$promedio=0;
	foreach ($valoresArray as $index=>$valor)
	{
		$suma+=$valor;
	}
	if(count($valoresArray)>0)
		$promedio=$suma/count($valoresArray);
	//$objResponse->alert("suma:$suma   priomedio:$promedio");
	
	
	$objResponse->script("$('#valorsugerido').val('$suma')");
	$objResponse->script("$('#ita_val').val('$suma')");
	
	
	
	//valorsugerido
	return $objResponse;
}
function getArregloDatosIndicadorProyecto($dbx,$cmp_cod,$igl_cod,$ita_fsu='')
{
	$query="SELECT ip.`ipr_pro_cod`,ig.`igl_cod`,h.`hit_cod`,ipp.`ipp_val`,p.pro_id,h.`hit_fec`
			FROM indicador_componente ic,indicador_global ig,indicadorproyecto ip,proyectoactividad pa,hito h,proyecto p,indicadorproyecto_periodo ipp
			WHERE ip.`ipr_ico_cod`=ic.`ico_cod` 
            AND ic.`ico_cmp_cod`=$cmp_cod AND ic.`ico_igl_cod`=ig.`igl_cod` AND ig.`igl_cod`=$igl_cod
            AND ip.`ipr_pro_cod`=p.`pro_cod` AND h.`hit_pro_cod`=p.`pro_cod`
            AND ipp.`ipp_hit_cod`=h.`hit_cod` AND ip.`ipr_cod`=ipp.`ipp_ipr_cod`
            ";
     if(isset($ita_fsu) && $ita_fsu!="")
     	$query.=" AND  h.`hit_fec`<'$ita_fsu' ";
     
     $query.="GROUP BY igl_cod,hit_cod
            ORDER BY h.`hit_fec`";
     
     
    $valorAcumulado=array();
    $contadorHito=array();
	$valores=array();
	
	if($dbx->query($query))
	{
		while($dbx->get())
		{
			$pro_id=$dbx->field("pro_id");
			$pro_cod=$dbx->field("ipr_pro_cod");
			$hit_cod=$dbx->field("hit_cod");
			$hit_fec=$dbx->field("hit_fec");
			$ipp_val=$dbx->field("ipp_val");
			/*if(isset($ipp_val) )
				$ipp_val=floatval("$ipp_val");*/
			
			if(!isset($valorAcumulado[$pro_id]))
			{
				$valorAcumulado[$pro_id]=0+floatval($ipp_val);
				$contadorHito[$pro_id]=1;
			}
			else{
				$valorAcumulado[$pro_id]+=floatval($ipp_val);
				$contadorHito[$pro_id]++;
			}
			
			$valores[$pro_id][]=array("ipp_val"=>$valorAcumulado[$pro_id],"hit_fec"=>$hit_fec,"numHito"=>"Hito:".$contadorHito[$pro_id]);
			
			
		}
	}
	//logError("","","$query");
	return $valores;
}
function getPropuestaIndicadores($cmp_cod,$igl_cod)
{

	$dbx=new MySQL();
	$valores=array();
	$valores=getArregloDatosIndicadorProyecto($dbx,$cmp_cod,$igl_cod);
	$my_return="";
	$my_return .= "<table class='table' width='100%' border='1' cellspacing='1' cellpadding='1'>\n";
	foreach ($valores as $index=>$valor)
	{
		$my_return.="<tr>";
		foreach ($valor as $index_hit=>$valor_hit)
		{
			$my_return .= "<td>".$valor_hit["ipp_val"]."<br>".$valor_hit["hit_fec"]."</td>";
		}
		$my_return.="</tr>";
	}
	$my_return .= "</table>";
	return $my_return;
}
function generarValoresAcumulativos($ita_cod,$ita_ico_cod)
{
	$dbx=new MySQL();
	$tipoAcumulacion=$dbx->getval("igl_tip","SELECT ig.`igl_tip` FROM indicador_periodo ip,indicador_componente ic,indicador_global ig  
		WHERE ip.ita_ico_cod=ic.ico_cod AND ic.ico_igl_cod=ig.igl_cod AND ip.ita_cod=$ita_cod");
	$ita_cods=array();
	if($dbx->query("SELECT ita_cod,ita_val FROM indicador_periodo WHERE ita_ico_cod=$ita_ico_cod ORDER BY ita_fsu"))
	{
		while ($dbx->get())
		{
			$ita_cods[$dbx->field("ita_cod")]=$dbx->field("ita_val");
		}
	}
	$acumulado="";
	foreach ($ita_cods as $index=>$valor)
	{
		$dbx->update("indicador_periodo","ita_cod=$index");
		if($tipoAcumulacion=="1")
		{
			$acumulado+=floatval($valor);
			$dbx->edit("ita_vsu",$acumulado);
		}
		else $dbx->edit("ita_vsu",$valor);
		if(!$dbx->update())
			logError("generarValoresAcumulativos","ERROR:INDICADORGLOBALS006",
			"No se pudo actualizar el valor acumulado o no acumulado del periodo del indicador",NULL,NULL,$dbx->str_error,$dbx->sql);
		
		
		
	}
}
$xajax->registerFunction ( "save_periodos_indicadores" );

function save_periodos_indicadores($data) {
	
	$data=setNullValArraSaveComun($data);
	
	$objResponse = new xajaxResponse ( );
	
	
	
	$dbx=new MySQL();
	//$funcionOfChange=$data["funcion_of_change"];
	$nombreFormulario=$data["nombre_formulario"];
	$divDialog=$data["div_dialog"];
	$nombreCampoPrincipal=$data['nombre_c'];
	$nombreTabla=decode64Level($data['nombre_t'],8);
	$codigo=$data["$nombreCampoPrincipal"];
	
	
	if(isset($data["ita_vto"]) && $data["ita_vto"]!="")
	{	
		$valsMems=array();
		$ita_mem=explode("]",$data["ita_mem"]);
		foreach ($ita_mem as $index=>$valor)
		{
			$tempos=explode(":",$valor);
			$valsMems[]=$tempos[1];
		}
		$valsActuales=explode(";",$data["ita_vto"]);
		foreach ($valsActuales as $index=>$valor)
		{
			$existe=FALSE;
			foreach ($valsMems as $ind=>$val)
			{
				if($val==$valor)
				{
					$existe=TRUE;
					break;
				}
			}
			if(!$existe)
				$data["ita_mem"].=" [usuario:$valor]";
		}
	}
	if($data["ita_vto"]=="")
	{
		$data["ita_vto"]="";
		$data["ita_mem"]="";
	}
		
	
	
	$msg="";
	$type="new";
	
	$data=setNullValArraSaveComun($data);
	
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
				else
				{
					/*$ita_cod=mysql_insert_id();
					$ita_fec=$data["ita_fec"];
					$ita_ico_cod=$data["ita_ico_cod"];*/
					//$msg.=actualizarPeriodosIndicadoresProyectos($dbx,$ita_cod,$ita_fec,$ita_ico_cod);
				}
				
				break;
			case "edit" :
				$data["ita_fec"]=date("Y-m-d");
				$dbx->update( "$nombreTabla" , "$nombreCampoPrincipal=$codigo");
				foreach ( $data as $index => $valor ) {
					$dbx->edit ( $index, htmlentities(utf8_decode($valor)));
				}
				if (! $dbx->update())
					$msg = "- No se pudo actualizar los datos introducidos.\n";
				else
				{
					$ita_cod=$data["ita_cod"];
					$ita_ico_cod=$data["ita_ico_cod"];
					/*$ita_fec=$data["ita_fec"];
					$ita_ico_cod=$data["ita_ico_cod"];*/
					//$msg.=actualizarPeriodosIndicadoresProyectos($dbx,$ita_cod,$ita_fec,$ita_ico_cod);
					
					generarValoresAcumulativos($ita_cod,$ita_ico_cod);
				}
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
		$objResponse->call("xajax_load_periodos_indicadores('','','',2)");
	}
	
	return $objResponse;
}
$xajax->registerFunction ( "conf_del_periodos_indicadores" );

function conf_del_periodos_indicadores($ita_cod) {
	$objResponse = new xajaxResponse ( );
	$accion="xajax_del_periodos_indicadores($ita_cod);";
	myAlertMSGComunOption($objResponse,"Desea borrar el periodo del indicador seleccionado??",$accion,"dialog_msg");
	return $objResponse;
}

$xajax->registerFunction ( "del_periodos_indicadores" );

function del_periodos_indicadores($ita_cod) {
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	if(!$dbx->delete("indicador_periodo","ita_cod=$ita_cod"))
		$objResponse->alert("No se pudo borrar el periodo del indicador seleccionado.");
	else $objResponse->call("xajax_load_periodos_indicadores()");
	return $objResponse;
}


?>