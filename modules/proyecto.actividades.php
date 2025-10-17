<?php



$xajax->registerFunction ( "load_indicador_proyecto" );

function load_indicador_proyecto($newRange='',$newPage='',$order='',$typeOrder="2",$pro_cod) {
	$objResponse = new xajaxResponse ( );
	
	if(isset($pro_cod) && $pro_cod!="")
		$_SESSION["pro_cod"]=$pro_cod;
	else $pro_cod=$_SESSION["pro_cod"];
	
	$indicadoresProyecto=array();
	$indicadoresProyecto=getComboBoxNivel3($pro_cod);
	$indicadorPoryectoString="";
	$primero=TRUE;
	foreach ($indicadoresProyecto as $index=>$valor)
	{
		if($primero)
		{
			$indicadorPoryectoString.="$index:$valor";
			$primero=FALSE;
		}
		else $indicadorPoryectoString.=";$index:$valor";
	}
	
	$datosProcesar=array(
			"ipr_cod"=>array("NOMBRECOLUMNA"=>"ipr_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Codigo ProyAct","ANCHO"=>"0%","MASCARA"=>""),
			"igl_ord"=>array("NOMBRECOLUMNA"=>"igl_ord","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Orden de Indicador","ANCHO"=>"5%","MASCARA"=>""),
			"igl_nom"=>array("NOMBRECOLUMNA"=>"igl_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Indicador","ANCHO"=>"10%","MASCARA"=>""),
			"ipr_ni3_cod"=>array("NOMBRECOLUMNA"=>"ipr_ni3_cod","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Indicador<br>Proyecto","ANCHO"=>"10%","MASCARA"=>"$indicadorPoryectoString"),
			"actividad"=>array("NOMBRECOLUMNA"=>"actividad","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Actividad","ANCHO"=>"10%","MASCARA"=>""),
			"ipr_pro_cod"=>array("NOMBRECOLUMNA"=>"ipr_pro_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Proyecto","ANCHO"=>"10%","MASCARA"=>""),
			"hitos"=>array("NOMBRECOLUMNA"=>"ipr_cod","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Hitos","ANCHO"=>"300px","MASCARA"=>"")
	
	);
	/*$query = "SELECT pa.pac_cod,
		( SELECT ig.`igl_nom` FROM `indicadorproyecto` ip,indicador_componente ic,indicador_global ig
		WHERE ip.`ipr_cod`=pa.`pac_ipr_cod` AND ip.`ipr_ico_cod`=ic.`ico_cod` AND ic.`ico_igl_cod`=ig.`igl_cod` AND ip.`ipr_pro_cod`=$pro_cod)
		AS indicador
		,( SELECT n.`ni3_ind` FROM `nivel3` n
		WHERE pa.`pac_ni3_cod`=n.`ni3_cod` AND n.`ni3_pro_cod`=$pro_cod )
		AS dato_nivel3
		,li.lac_nom,p.pro_id,pa.pac_tem,pa.pac_fec,pa.pac_obs,pa.pac_res,pa.pac_lug
		,pac_cod AS pac_cod_procesar,pa.pac_pro_cod AS pro_cod
		FROM proyectoactividad pa,listaactividad li,proyecto p
		WHERE p.pro_cod=pa.pac_pro_cod AND li.`lac_cod`=pa.`pac_lac_cod` AND pa.`pac_pro_cod`=$pro_cod";*/
	$query="SELECT ip.`ipr_cod`,ig.`igl_nom`,ig.`igl_ord`,ip.`ipr_ni3_cod`,ip.`ipr_pac_cod`,
	( SELECT la.lac_nom FROM proyectoactividad pa,listaactividad la
		WHERE pa.pac_lac_cod=la.lac_cod AND pa.pac_cod=ip.ipr_pac_cod AND pa.pac_pro_cod=$pro_cod)
		AS actividad  FROM indicadorproyecto ip,indicador_componente  ic,indicador_global ig
			WHERE ip.`ipr_ico_cod`=ic.`ico_cod` AND ip.`ipr_pro_cod`=$pro_cod AND ic.`ico_igl_cod`=ig.`igl_cod`";
	
	
	$nombreCampoPrincipal="ipr_cod";
	$pressTR = FALSE;
	$divTarget="div_indicadores_proy";
	$funcionDestino="xajax_load_indicador_proyecto";
	$functionOfChange="xajax_change_periodos_actividad_proyecto(token,$pro_cod)";
	$divOnChange=NULL;
	$divDialog="div_dialog";
	
	$botonAgregar="xajax_edit_indicador_proyecto( '',$pro_cod );";;
	$botonEditar="xajax_edit_indicador_proyecto( token,$pro_cod );";
	$botonEliminar="xajax_conf_del_indicador_proyecto( token,$pro_cod );";
	
	$codPermisoMostrar=175;
	$codPermisoAgregar=118;
	$codPermisoEditar=119;
	$codPermisoEliminar=120;
	$codPermisoEditarHito=176;
	
	$tituloSector="Indicadores";
	
	$range = getRangeComun($newRange," load_actividadesvalores");
 	if(isset($newPage) && $newPage!="")
		$page = $newPage;
	else $page=1;
	
	$order="igl_ord";
	
	transmisionDatos_actividadesvalores_proyecto($objResponse,$range,$page,$order,$typeOrder,$tituloSector,$query,$datosProcesar,$nombreCampoPrincipal,$pressTR,$divTarget,
	$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,
	$codPermisoMostrar,$codPermisoAgregar,$codPermisoEditar,$codPermisoEliminar,$codPermisoEditarHito,$pro_cod);
	
	return $objResponse;
}

function transmisionDatos_actividadesvalores_proyecto(
$objResponse,$range,$page,$order,$typeOrder,
$tituloSector=NULL,$query,$datosProcesar,$nombreCampoPrincipal=NULL,$pressTR=NULL,
$divTarget=NULL,$divOnChange=NULL,
$funcionDestino=NULL,$functionOfChange=NULL,$divDialog=NULL,
$botonAgregar=NULL,$botonEditar=NULL,$botonEliminar=NULL,
$codPermisoMostrar=-1,$codPermisoAgregar=-1,$codPermisoEditar=-1,$codPermisoEliminar=-1,$cod_EditarHito=-1,$pro_cod,
$colorR1=NULL,$colorG1=NULL,$colorB1=NULL,$colorR2=NULL,$colorG2=NULL,$colorB2=NULL) 
{
	$dby=new MySQL();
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
				
				$my_return .= "<tr $colores".($pressTR?" $linkChangeTemp":"")."\">\n";
				$my_return .= "<td >" . $n ++ . "</td>";
				foreach ( $nameColumns as $index => $value ) {
					if(isset($visibilidad[$index])&& $visibilidad[$index])
					{
						if($titulos[$index]!="Hitos")
						{
							if($mascara[$index]!=""){
								$valTemp=($dbx->field ( "$value" )==""?"&nbsp;":getValorMascaraComun($mascara[$index],$dbx->field ( "$value" )));
								$my_return .= "<td width='".$anchos[$index]."'>" .getFormatoColumna($valTemp,$tipo[$index])  . "</td>\n";
							}
							else {
								$valTemp=($dbx->field ( "$value" )==""?"&nbsp;":$dbx->field ( "$value" ));
								$my_return .= "<td width='".$anchos[$index]."'>". getFormatoColumna($valTemp,$tipo[$index])  . "</td>\n";
							}
						}
						else
						{
							$ipr_cod=$dbx->field ( $nameColumns[$index] );
							$my_return.="<td><div id='div_indicador_$ipr_cod'>".getTablaDeHitosActividadIndicadores($dby,$ipr_cod,$pro_cod,$cod_EditarHito)."</div></td>";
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
			{
				$my_return = 'Error al consultar los indicadores del proyecto';
				logError("transmisionDatos_actividadesvalores_proyecto","ERROR:PROYACT012","Error al consultar los indicadores del proyecto",NULL,NULL,$dbx->str_error,$dbx->sql);
			}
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

function getTablaDeHitosActividadIndicadores($dbx,$ipr_cod,$pro_cod,$codEditHito)
{
	
	//$dbx=new MySQL();
	$my_return="";
	
	if($dbx->query("SELECT i.`ipp_cod`,h.`hit_cod`,h.`hit_fec`,i.`ipp_val`,i.`ipp_fec`,i.`ipp_obs`,i.`ipp_ves`,i.`ipp_vsu` FROM hito h,indicadorproyecto_periodo i WHERE i.`ipp_hit_cod`=h.`hit_cod` AND h.`hit_pro_cod`=$pro_cod AND i.`ipp_ipr_cod`=$ipr_cod ORDER BY h.hit_fec"))
	{
		$hitact=array();
		while ($dbx->get())
		{
			
			$hitact[$dbx->field("ipp_cod")]=array("hit_cod"=>$dbx->field("hit_cod"),"hit_fec"=>$dbx->field("hit_fec"),"ipp_val"=>$dbx->field("ipp_val"),"ipp_ves"=>$dbx->field("ipp_ves"),"ipp_fec"=>$dbx->field("ipp_fec"),"ipp_vsu"=>$dbx->field("ipp_vsu"),"ipp_obs"=>$dbx->field("ipp_obs"));
		}
		$my_return.=getTablaHitosIndicador($hitact,$pro_cod,$ipr_cod,$codEditHito);	
	}
	else
	{
		if($dbx->str_error=="")
		{
			
			if(crearHitosEnIndicador($dbx,$ipr_cod,$pro_cod))
			{
				if($dbx->query("SELECT h.`hit_cod`,i.`ipp_cod`,i.`ipp_val`,i.`ipp_obs`,i.`ipp_ves`,i.`ipp_vsu` FROM hito h,indicadorproyecto_periodo i WHERE i.`ipp_hit_cod`=h.`hit_cod` AND h.`hit_pro_cod`=$pro_cod AND i.`ipp_ipr_cod`=$ipr_cod ORDER BY h.hit_fec"))
				{
					$hitact=array();
					while ($dbx->get())
						$hitact[$dbx->field("ipp_cod")]=array("hit_cod"=>$dbx->field("hit_cod"),"ipp_val"=>$dbx->field("ipp_val"),"ipp_vsu"=>$dbx->field("ipp_vsu"),
						"ipp_fec"=>$dbx->field("ipp_fec"),"ipp_ves"=>$dbx->field("ipp_ves"),"ipp_obs"=>$dbx->field("ipp_obs"));
					$my_return.=getTablaHitosIndicador($hitact,$pro_cod,$ipr_cod,$codEditHito);
				}
			}
			else $my_return.="VACIO";
			
		}
		else logError("getTablaDeHitosActividadIndicadores","ERROR:PROYACT005","La consulta tiene errores",NULL,NULL,$dbx->str_error,$dbx->sql);
	}
	return $my_return;
	
}
function getTablaHitosIndicador($hitact,$pro_cod,$ipr_cod,$codEditHito=-1)
{
	$my_return="";
	if(count($hitact)>0)
	{
		$dbx=new MySQL();
		$tipoAcumulacion=$dbx->getval("igl_tip","SELECT ig.`igl_tip` FROM indicadorproyecto ip,indicador_componente ic,indicador_global ig  
		WHERE ip.ipr_ico_cod=ic.ico_cod AND ic.ico_igl_cod=ig.igl_cod AND ip.ipr_cod=$ipr_cod ORDER BY ig.igl_ord");
		
		
		$my_return .= "<table class='table' width='100%' border='1' cellspacing='1' cellpadding='1'>\n";
		
		
		
		$my_return .= "<tr>";
		$my_return .= "<th width='10px'>Hito</td>\n";
		$my_return .= "<th width='40px'>Meta</td>\n";
		$my_return .= "<th width='40px'>Resultado</td>\n";
		$my_return .= "<th width='40px'>Res.Acumulado</td>\n";
		$my_return .= "<th width='100px'>Observaci&oacute;n</td>\n";
		$my_return .= "<th width='10px'>Editar Hito</td>\n";
		$my_return .= "</tr>";
		
		
		$valorSugerido=0;
		
		$contador=0;
		foreach ($hitact as $index=>$valor)
		{
			$contador++;
			$my_return .= "<tr>";
			$my_return .= "<td width='10px'>H:$contador<br>[".getFormatoColumna($valor["hit_fec"],"fecha")."]</td>\n";
			$my_return .= "<td width='40px'>".$valor["ipp_ves"]."</td>\n";
			$my_return .= "<td width='40px'>".$valor["ipp_val"]."</td>\n";
			if($tipoAcumulacion=="1")
				$valorSugerido=$valorSugerido+floatval($valor["ipp_val"]);
			else $valorSugerido=$valor["ipp_val"];
			
			$my_return .= "<td width='40px'>".$valorSugerido."</td>\n";
			$my_return .= "<td width='100px'>".$valor["ipp_obs"]."</td>\n";
			if (check_access_opc ( $codEditHito ) == TRUE) 
			{
				$ipp_cod=$index;
				$hit_cod=$valor["hit_cod"];
				$link_modificar = "<span class='my_href' onclick='xajax_edit_HitosIndicador($ipp_cod,$pro_cod,$ipr_cod,$hit_cod,$contador);'><img src='images/editar.gif' border='0' width: 60px; height: 60px;/></span>";
				$my_return .= "<td class='tdCenter' width='10px'>$link_modificar</td>";
			}
			$my_return .= "</tr>";
		}
		$my_return .= "</table>";
	}
	return $my_return;
}
$xajax->registerFunction ( "edit_HitosIndicador" );

function edit_HitosIndicador($ipp_cod,$pro_cod,$ipr_cod,$hit_cod,$numHito) {
	
	
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	$query= "SELECT  i.ipp_val,i.ipp_fec,i.ipp_obs,i.ipp_vsu,i.ipp_fsu,i.ipp_ves FROM indicadorproyecto_periodo i
	WHERE i.ipp_cod=$ipp_cod ";
	
	$msgError="";
	$dbx=new MySQL();
	$ipp_val = "0";
	$ipp_fec = "";
	$ipp_obs = "";
	$ipp_vsu = "0";
	$ipp_ves = "0";
	$ipp_fsu = "";
	
	$titulo = "Nuevo hito indicador para el proyecto";
	if (isset ( $ipp_cod ) && $ipp_cod != "")
	{
		if($dbx->get($query))
		{
			$ipp_val = $dbx->field ( "ipp_val" );
			$ipp_fec = $dbx->field ( "ipp_fec" );
			$ipp_obs = $dbx->field ( "ipp_obs" );
			$ipp_vsu = $dbx->field ( "ipp_vsu" );
			$ipp_ves = $dbx->field ( "ipp_ves" );
			$ipp_fsu = $dbx->field ( "ipp_fsu" );

			$titulo = "Editando el hito del indicador de proyecto";
		}
		else{if($dbx->str_error!="")$msgError="La consulta SQL realizada tiene errores.";}
	}
	
	if($msgError=="")
	{
		$varCampoPrincipal="ipp_cod";
		$nombreTabla="indicadorproyecto_periodo";
		$nombreFormulario="frm_HitosactividadIndicador";
		$nombreSaveForm="save_HitosIndicador";
		$divDialog="div_dialog";
		
		$campos=array(
			"ipp_cod"=>array("VALOR"=>"$ipp_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Codigo"),
			"ipp_hit_cod"=>array("VALOR"=>"$hit_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Hito"),
			"ipp_ipr_cod"=>array("VALOR"=>"$ipr_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"IProyecto"),
			"pro_cod"=>array("VALOR"=>"$pro_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Proyecto"),
			"ipp_ves"=>array("VALOR"=>"$ipp_ves","TIPO"=>"textfield_numerico","CONTROLAR"=>FALSE,"TITULO"=>"Meta"),
			"ipp_val"=>array("VALOR"=>"$ipp_val","TIPO"=>"textfield_numerico","CONTROLAR"=>FALSE,"TITULO"=>"Resultado"),
			"ipp_vsu"=>array("VALOR"=>"$ipp_vsu","TIPO"=>"textfield_disabled","CONTROLAR"=>FALSE,"TITULO"=>"Res.Acumulado"),
			//"ipp_fec"=>array("VALOR"=>"$ipp_fec","TIPO"=>"fecha","CONTROLAR"=>FALSE,"TITULO"=>"Fecha"),
			"ipp_obs"=>array("VALOR"=>"$ipp_obs","TIPO"=>"textarea","CONTROLAR"=>FALSE,"TITULO"=>"Observaci&oacute;n")	,
			"ipp_fsu"=>array("VALOR"=>"$ipp_fsu","TIPO"=>"textfield_disabled","CONTROLAR"=>FALSE,"TITULO"=>"Perido de reporte(HITO:$numHito)")
			
		);
		
		$valorSugerido="";
		$valorSugerido.=getValorSugeridoActividad($pro_cod,$ipr_cod,$hit_cod);
		$valorSugerido.=getValorSugeridoIndicadorProyecto($ipr_cod,$hit_cod);
		
		
		$my_return.=getTableBoxContentComun($varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,
		$nombreSaveForm,$divDialog,NULL,$valorSugerido);
		getDialogShowGRALComun($objResponse,$divDialog,$my_return,$titulo,700);
	}
	else myAlertMSGComun($objResponse,$msgError);
	
	return $objResponse;
}


function generarValoresAcumulativosActividad($ipr_cod)
{
	$dbx=new MySQL();
	$tipoAcumulacion=$dbx->getval("igl_tip","SELECT ig.`igl_tip` FROM indicadorproyecto ip,indicador_componente ic,indicador_global ig  
		WHERE ip.ipr_ico_cod=ic.ico_cod AND ic.ico_igl_cod=ig.igl_cod AND ip.ipr_cod=$ipr_cod");
	$ipp_cods=array();
	if($dbx->query("SELECT ipp_cod,ipp_val FROM indicadorproyecto_periodo WHERE ipp_ipr_cod=$ipr_cod ORDER BY ipp_fsu"))
	{
		while ($dbx->get())
		{
			$ipp_cods[$dbx->field("ipp_cod")]=$dbx->field("ipp_val");
		}
	}
	$acumulado="";
	foreach ($ipp_cods as $index=>$valor)
	{
		$dbx->update("indicadorproyecto_periodo","ipp_cod=$index");
		if($tipoAcumulacion=="1")
		{
			$acumulado+=floatval($valor);
			$dbx->edit("ipp_vsu",$acumulado);
		}
		else $dbx->edit("ipp_vsu",$valor);
		if(!$dbx->update())
			logError("generarValoresAcumulativosActividad","ERROR:PROYACT010",
			"No se pudo actualizar el valor acumulado o no acumulado del periodo de la actividad",NULL,NULL,$dbx->str_error,$dbx->sql);
		
		
		
	}
}
$xajax->registerFunction ( "save_HitosIndicador" );

function save_HitosIndicador($data) {
	
	
	$data=setNullValArraSaveComun($data);
	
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
	if(isset($data["pro_cod"]))
		$pro_cod=$data["pro_cod"];
	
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
				{
					$msg = "- No se pudo insertar los datos introducidos.";
					logError("save_HitosIndicador","ERROR:PROYACT006",$msg,$data,NULL,$dbx->str_error,$dbx->sql);
				}
				
				
				break;
			case "edit" :
				
				
				$data["ipp_fec"]=date("Y-m-d");
				$dbx->update( "$nombreTabla" , "$nombreCampoPrincipal=$codigo");
				foreach ( $data as $index => $valor ) {
					$dbx->edit ( $index, htmlentities(utf8_decode($valor)));
				}
				if (! $dbx->update())
				{
					$msg = "- No se pudo actualizar los datos introducidos.";
					logError("save_HitosIndicador","ERROR:PROYACT007",$msg,$data,NULL,$dbx->str_error,$dbx->sql);
				}
				else
				{
					
					generarValoresAcumulativosActividad($data["ipp_ipr_cod"]);
				}
				break;
		}
	}
	if($msg!="")
	{
		$objResponse->alert(utf8_decode( "Se presentaron los sgtes errores:\n".$msg));
		
	}
	else
	{
		$objResponse->call("$('#".$divDialog."').dialog('destroy')");
		$objResponse->call("$('#".$nombreFormulario."').attr('id','')");
		$objResponse->call("xajax_load_indicador_proyecto('','','',2,$pro_cod)");
	}
	
	return $objResponse;
}
function getValorSugeridoActividad($pro_cod,$ipr_cod,$hit_cod)
{
	$dbx=new MySQL();
	
	/*$queryActividad="SELECT bhi_cod,escogerValorBeneficiarioEsperado(bh.`bhi_ban`,bh.`bhi_hes`,bh.`bhi_mes`,bh.`bhi_hej`,bh.`bhi_mej`)AS valor,
bh.`bhi_ban`,bh.`bhi_hes`,bh.`bhi_mes`,bh.`bhi_hej`,bh.`bhi_mej`,bh.`bhi_ban`,
`getDepartamento`(be.`obj_dep_cod`)as dep,`getProvincia`(be.`obj_prv_cod`)as prv,`getMinicipio`(be.`obj_mun_cod`)as mun,`getComunidad`(be.`obj_com_cod`)as com
		FROM beneficiarios_esperados be,beneficiarios_esperados_hitos bh
		WHERE bh.`bhi_obj_cod`=be.`obj_cod` AND bh.`bhi_hit_cod`=$hit_cod  AND be.`obj_ipr_cod`=$ipr_cod AND be.`obj_pro_cod`=$pro_cod";*/
	
	$nombreActividad=$dbx->getval("lac_nom","SELECT l.lac_nom FROM proyectoactividad p,listaactividad l,indicadorproyecto ip 
	WHERE ip.ipr_pac_cod=p.pac_cod AND p.pac_lac_cod=l.lac_cod AND ip.ipr_cod=$ipr_cod");
	if(!isset($nombreActividad))
		$nombreActividad="";
		
	$queryActividad="SELECT bhi_cod,h.hit_cod,h.hit_fec,
		escogerValorBeneficiarioEsperado(bh.`bhi_ban`,bh.`bhi_hin`,bh.`bhi_min`,bh.`bhi_hej`,bh.`bhi_mej`)AS valor,
		bh.`bhi_ban`,bh.`bhi_hes`,bh.`bhi_mes`,bh.`bhi_hej`,bh.`bhi_mej`,bh.`bhi_ban`, `getDepartamento`(be.`obj_dep_cod`)as dep,
		`getProvincia`(be.`obj_prv_cod`)as prv,`getMinicipio`(be.`obj_mun_cod`)as mun,`getComunidad`(be.`obj_com_cod`)as com
		
		FROM beneficiarios_esperados be,beneficiarios_esperados_hitos bh,indicadorproyecto ip,proyectoactividad pa,hito h
		
		WHERE bh.`bhi_obj_cod`=be.`obj_cod` AND bh.`bhi_hit_cod`=h.hit_cod AND ip.ipr_cod=$ipr_cod
		AND be.obj_pro_cod=$pro_cod AND ip.ipr_pac_cod=pa.pac_cod AND be.obj_pac_cod=pa.pac_cod ORDER BY h.hit_fec";
	$my_return="";
	
//	$my_return.="$queryActividad";
	$sumaSugeridos=0;
	$promedioSugeridos=0;
	$maxSugeridos=0;
	$minSugeridos=900000;
	$contadorSugeridos=0;
	if($dbx->query($queryActividad))
	{
		$my_return .= "<h2>Beneficiario por actividad - $nombreActividad</h2>";
		$my_return .= "<table class='table' width='100%' border='1' cellspacing='1' cellpadding='1'>\n";
		$my_return .= "<tr><th>Hito</th><th>Departamento</th><th>Provincia</th><th>Municipio</th><th>Comunidad</th><th>Valor<br>acumulado</th><th>Dato<br>Reportado</th><th>Bandera</th></tr>";
		
		while ($dbx->get())
		{
			$hit_fec=getFormatoColumna($dbx->field("hit_fec"),"fecha");
			$dep=$dbx->field("dep");
			$prv=$dbx->field("prv");
			$mun=$dbx->field("mun");
			$com=$dbx->field("com");
			$valorSug=$dbx->field("valor");
			$sumaSugeridos+=$valorSug;
			$contadorSugeridos++;
			if($valorSug>=$maxSugeridos)
				$maxSugeridos=$valorSug;
			if($valorSug<$minSugeridos)
				$minSugeridos=$valorSug;	
			
			
			
			
			if($dbx->field("bhi_ban")==1)
				$banderaImg="<img src='images/flag_g.gif' border='0' width='10px'/>";
			else $banderaImg="<img src='images/flag_r.gif' border='0' width='10px'/>";
			
			
			$my_return .= "<tr><td align='center'>H:$contadorSugeridos<br>[$hit_fec]</td><td>$dep</td><td>$prv</td><td>$mun</td><td>$com</td><td align='center'>$sumaSugeridos</td><td align='center'>$valorSug</td><td width='10px' align='center'>$banderaImg</td></tr>";
			if($dbx->field("hit_cod")==$hit_cod)
				break;
		}
		if($contadorSugeridos>0)
			$promedioSugeridos=$sumaSugeridos/$contadorSugeridos;
		
		$my_return .= "<tr><td><strong>TOTAL:</strong></td><td colspan='4' align='center'><strong>Suma:</strong>$sumaSugeridos<strong>  |  Promedio:</strong>".round($promedioSugeridos,2)."<strong>  |  Maximo:</strong>$maxSugeridos<strong>  |  Minimo:</strong>$minSugeridos </td><td>&nbsp;</td></tr>";
		$my_return .= "</table>";
	}
	
	return $my_return;
}
function getValorSugeridoIndicadorProyecto($ipr_cod,$hit_cod)
{
	$dbx=new MySQL();
	
	$ni3_cod=$dbx->getval("ipr_ni3_cod","SELECT ipr_ni3_cod FROM indicadorproyecto WHERE ipr_cod=$ipr_cod");
	$ni3_ind=$dbx->getval("ni3_ind","SELECT n.ni3_ind FROM nivel3 n WHERE n.ni3_cod=$ni3_cod");
	
	
	$queryActividad="SELECT nh.n3h_hit_cod,h.hit_fec,nh.`n3h_lba`,nh.`n3h_met`,nh.`n3h_res`
		FROM nivel3_hito nh,hito h
		WHERE  nh.`n3h_ni3_cod`=$ni3_cod AND nh.n3h_hit_cod=h.hit_cod ORDER BY hit_fec";
	
	$my_return="";
	$hit_ni3_cods=array();
	if($dbx->query($queryActividad))
	{
		
		
		while ($dbx->get())
		{
			$n3h_lba=$dbx->field("n3h_lba");
			$n3h_met=$dbx->field("n3h_met");
			$n3h_res=$dbx->field("n3h_res");
			$hit_fec=$dbx->field("hit_fec");
			$hit_ni3_cods[$dbx->field("n3h_hit_cod")]=array("n3h_lba"=>$n3h_lba,"n3h_met"=>$n3h_met,"n3h_res"=>$n3h_res,"hit_fec"=>$hit_fec);
		}
		$sumaSugeridos=0;
		$my_return .= "<h2>Indicador de Proyecto</h2>";
		$my_return .= "<table class='table' width='100%' border='1' cellspacing='1' cellpadding='1'>\n";
		$my_return .= "<tr><td>&nbsp;</td><td colspan='3'>$ni3_ind</td></tr>";
		
		$my_return .= "<tr><th>NroHito</th><th>Linea<br>Base</th><th>Meta</th><th>Resultado</th><th>Valor sugerido<br>Acumulado</th></tr>";
		$contHito=0;
		foreach ($hit_ni3_cods as $index=>$valor)
		{
			$contHito++;
			$sumaSugeridos+=$valor["n3h_res"];
			
				$my_return .= "<tr><td align='center'>H:$contHito<br>[".getFormatoColumna($valor["hit_fec"],"fecha")."]</td><td>".round($valor["n3h_lba"],2)."</td><td>".round($valor["n3h_met"],2)."</td><td>".round($valor["n3h_res"],2)."</td><td>".round($sumaSugeridos,2)."</td></tr>";
			if($index==$hit_cod)
			{
				break;
			}
		}
		$my_return .= "</table>";
		
	}
	
	
	return $my_return;
}
function crearHitosEnIndicador($dbx,$ipr_cod,$pro_cod)
{
	$query="SELECT hit_cod,hit_fec FROM hito WHERE hit_pro_cod=$pro_cod ORDER BY hit_fec ASC";
	$hitcods=array();
	if($dbx->query($query))
	{
		while($dbx->get())
		{
			$hitcods[$dbx->field("hit_cod")]=$dbx->field("hit_fec");
		}
	}
	$crearonHitos=TRUE;
	foreach ($hitcods as $index=>$valor)
	{
		$dbx->insert("indicadorproyecto_periodo");
		$dbx->add("ipp_hit_cod",$index);
		$dbx->add("ipp_ipr_cod",$ipr_cod);
		$dbx->add("ipp_val",0);
		//$dbx->add("ipp_fec",0);
		$dbx->add("ipp_obs","");
		$dbx->add("ipp_vsu",0);
		$dbx->add("ipp_ves",0);
		$dbx->add("ipp_fsu",$valor);
		if(!$dbx->insert())
		{
			logError("crearHitosEnIndicador","ERROR:PROYACT004","No se pudo generar un hito  para este indicador",NULL,NULL,$dbx->str_error,$dbx->sql);
			$crearonHitos=FALSE;
		}
	}
	return $crearonHitos;
}
$xajax->registerFunction ( "edit_indicador_proyecto" );

function edit_indicador_proyecto($ipr_cod,$pro_cod) {
	
	
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	
	$query="SELECT ip.ipr_cod,ip.ipr_ico_cod,ip.ipr_ni3_cod,ip.ipr_pac_cod FROM indicadorproyecto ip
	WHERE ip.ipr_pro_cod=$pro_cod AND ip.ipr_cod=$ipr_cod ";
	
	/*$query= "SELECT pa.pac_cod,pa.pac_ipr_cod,pa.pac_lac_cod,pa.pac_ni3_cod,pa.pac_pro_cod,pa.pac_tem,pa.pac_fec,pa.pac_obs,pa.pac_res,pa.pac_lug FROM proyectoactividad pa 
	WHERE pa.pac_pro_cod=$pro_cod AND pa.pac_cod=$pac_cod";*/
	
	$msgError="";
	$dbx=new MySQL();
	$ipr_ico_cod = "";
	$ipr_ni3_cod = "";
	$ipr_pac_cod = "";
	
	$titulo = "Nuevo indicador para el proyecto";
	if (isset ( $ipr_cod ) && $ipr_cod != "")
	{
		if($dbx->get($query))
		{
			$ipr_cod = $dbx->field ( "ipr_cod" );
			$ipr_ico_cod = $dbx->field ( "ipr_ico_cod" );
			$ipr_ni3_cod = $dbx->field ( "ipr_ni3_cod" );
			$ipr_pac_cod = $dbx->field ( "ipr_pac_cod" );

			$titulo = "Editando indicadores del proyecto";
		}
		else{if($dbx->str_error!="")$msgError="La consulta SQL realizada tiene errores.";
			logError("$msgError","",$dbx->sql);
		}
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
								AND ic.`ico_igl_cod`=ig.`igl_cod` ORDER BY ig.igl_ord")),
			"ipr_ni3_cod"=>array("VALOR"=>"$ipr_ni3_cod","TIPO"=>"select","CONTROLAR"=>FALSE,"TITULO"=>"Indicador de<br>proyecto","OPCIONES"=>identificarMascaraDialogComun(getComboBoxNivel3($pro_cod))),
			"ipr_pac_cod"=>array("VALOR"=>"$ipr_pac_cod","TIPO"=>"select","CONTROLAR"=>FALSE,"TITULO"=>"Actividad","OPCIONES"=>identificarMascaraDialogComun("SELECT pa.pac_cod,la.lac_nom FROM proyectoactividad pa,listaactividad la WHERE pa.pac_lac_cod=la.lac_cod AND pa.pac_pro_cod=$pro_cod"))
			
						
			);
		$my_return.=getTableBoxContentComun($varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,
		$nombreSaveForm,$divDialog);
		getDialogShowGRALComun($objResponse,$divDialog,$my_return,$titulo,600);
	}
	else myAlertMSGComun($objResponse,$msgError);
	
	return $objResponse;
}
function getComboBoxNivel3($pro_cod)
{
	$dbx=new MySQL();
	$arrayNi2cods=array();
	$query1="SELECT n2.`ni2_cod`,n2.ni2_ord FROM nivel2 n2 WHERE n2.ni2_pro_cod=$pro_cod GROUP BY n2.`ni2_cod`,n2.ni2_ord ORDER BY n2.ni2_ord";
	if($dbx->query("$query1"))
	{
		while ($dbx->get())
		{
			$arrayNi2cods[]=$dbx->field("ni2_cod");
		}
	}
	$arrayNi3cods=array();
	$contadorN3=0;
	foreach ($arrayNi2cods as $index=>$valor)
	{
		$contadorN3=0;
		$query2="SELECT n3.`ni3_cod`,n3.ni3_ind,n3.ni3_ord FROM nivel3 n3,nivel2 n2 WHERE n3.`ni3_ni2_cod`=n2.`ni2_cod` AND n3.ni3_pro_cod=$pro_cod AND n3.ni3_ni2_cod=$valor
			GROUP BY n2.`ni2_cod`,n3.`ni3_cod`,n3.ni3_ord ORDER BY n3.ni3_ord ASC, n3.ni3_cod ASC";
		if($dbx->query($query2))
		{
			while($dbx->get())
			{
				$contadorN3++;
				$arrayNi3cods[$dbx->field("ni3_cod")]="(".($index+1)."-".$contadorN3.")".truncarTexto($dbx->field("ni3_ind"),80);
			}
		}
	}
	return  $arrayNi3cods;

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
	
	if(isset($data["ipr_pro_cod"]))
		$pro_cod=$data["ipr_pro_cod"];
	if($data["ipr_pac_cod"]=="")
		unset($data["ipr_pac_cod"]);
	if($data["ipr_ni3_cod"]=="")
		unset($data["ipr_ni3_cod"]);
	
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
				{
					$msg = "- No se pudo insertar el indicador.";
					logError("save_indicador_proyecto","ERROR:PROYACT008",$msg,$data,NULL,$dbx->str_error,$dbx->sql);
				}	
				break;
			case "edit" :
				$dbx->update( "$nombreTabla" , "$nombreCampoPrincipal=$codigo");
				foreach ( $data as $index => $valor ) {
					$dbx->edit ( $index, htmlentities(utf8_decode($valor)));
				}
				if (! $dbx->update())
				{
					$msg = "- No se pudo actualizar el indicador.\n";
					logError("save_indicador_proyecto","ERROR:PROYACT009",$msg,$data,NULL,$dbx->str_error,$dbx->sql);
				}
				break;
		}
	}
	
	/*if($msg=="")
	{
		$msg.=actualizar_PeriodosIndProy($dbx,$data["ipr_ico_cod"],$data["ipr_pro_cod"]);
	}*/
	if($msg!="")
	{
		$objResponse->alert("Se presentaron los sgtes errores:\n".$msg);
		
	}
	else
	{
		
		$objResponse->call("$('#".$divDialog."').dialog('destroy')");
		$objResponse->call("$('#".$nombreFormulario."').attr('id','')");
		$objResponse->call("xajax_load_indicador_proyecto('','','',2,$pro_cod)");
	}
	
	return $objResponse;
}
$xajax->registerFunction ( "conf_del_indicador_proyecto" );

function conf_del_indicador_proyecto($ipr_cod,$pro_cod) {
	$objResponse = new xajaxResponse ( );
	$accion="xajax_del_indicador_proyecto($ipr_cod,$pro_cod);";
	myAlertMSGComunOption($objResponse,"Desea borrar el indicador seleccionado??",$accion,"dialog_msg");
	return $objResponse;
}
$xajax->registerFunction ( "del_indicador_proyecto" );

function del_indicador_proyecto($ipr_cod,$pro_cod) {
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	if(!$dbx->delete("indicadorproyecto","ipr_cod=$ipr_cod"))
		$objResponse->alert("No se pudo borrar el indicador seleccionado.");
	else $objResponse->call("xajax_load_indicador_proyecto('','','',2,$pro_cod)");
	return $objResponse;
}

?>