<?php


$xajax->registerFunction ( "edit_beneficiarios" );

function edit_beneficiarios($pro_cod) 

{
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 69 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para EDITAR Beneficiarios!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		if ($dbx->get ( "SELECT pro_cod FROM proyecto WHERE pro_cod=" . $pro_cod )) 

		{
			
			$colspan = 4;
			
			$name = $dby->getval ( "pro_nom", "SELECT pro_nom FROM proyecto WHERE pro_cod=$pro_cod " );
			
			if (strlen ( $name ) > 40)
				$name = substr ( $name, 0, 40 ) . "...";
/*ggg*/			
			$my_title0 = "<table width='100%'  border='0' class='table'>";
			
			$my_title0 .= "<tr>";
			
			$my_title0 .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
			
			$my_title0 .= "<fieldset class=\"field_title\" style=\"width:100%\">";
			
			$my_title0 .= "<table width='100%' class='table_box' border=0><tr>";
			
			$my_title0 .= "<td align='left' width='100%'><span style=\"font-size:14px;\"><strong>&raquo; Eventos</strong></span></td>";
			
			$my_title0 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"document.getElementById('divProyectoEvento').innerHTML='';\" onMouseOver=\"" . get_my_tiptext ( "Ocultar Proyectos - Eventos" ) . "\"><img border=0 src='images/arrow_up.gif' /></span></td>";
			
			$my_title0 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"xajax_cargar_proyecto_evento('','','',2," . $pro_cod . ");\" onMouseOver=\"" . get_my_tiptext ( "Mostrar Datos de Proyectos - Eventos" ) . "\"><img border=0 src='images/arrow_down.gif' /></span></td>";
			
			$my_title0 .= "</tr></table>";
/*ggg*/
/*ggg evento beneficiario*/			
			$my_title00 = "<table width='100%'  border='0' class='table'>";
			
			$my_title00 .= "<tr>";
			
			$my_title00 .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
			
			$my_title00 .= "<fieldset class=\"field_title\" style=\"width:100%\">";
			
			$my_title00 .= "<table width='100%' class='table_box' border=0><tr>";
			
			$my_title00 .= "<td align='left' width='100%'><span style=\"font-size:14px;\"><strong>&raquo; Eventos-Beneficiarios</strong></span></td>";
			
			$my_title00 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"document.getElementById('divProyectoEvento1').innerHTML='';\" onMouseOver=\"" . get_my_tiptext ( "Ocultar Eventos - Beneficiarios" ) . "\"><img border=0 src='images/arrow_up.gif' /></span></td>";
			
			$my_title00 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"xajax_cargar_evento_beneficiario_head('','','',2," . $pro_cod . ");\" onMouseOver=\"" . get_my_tiptext ( "Mostrar Datos de Eventos - Beneficiarios" ) . "\"><img border=0 src='images/arrow_down.gif' /></span></td>";
			
			$my_title00 .= "</tr></table>";
/*ggg*/
			
			$my_title .= "</fieldset>";
			
			$my_title .= "</td>";
			
			$my_title .= "</tr>";
			
			$my_title .= "</table>";

			$my_title = "<table width='100%'  border='0' class='table'>";
			
			$my_title .= "<tr>";
			
			$my_title .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
			
			$my_title .= "<fieldset class=\"field_title\" style=\"width:100%\">";
			
			$my_title .= "<table width='100%' class='table_box' border=0><tr>";
			
			$my_title .= "<td align='left' width='100%'><span style=\"font-size:14px;\"><strong>&raquo; Proyecto - Comunidad</strong></span></td>";
			
			$my_title .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"document.getElementById('divProyectoComunidad').innerHTML='';\" onMouseOver=\"" . get_my_tiptext ( "Ocultar Proyectos - Comunidad" ) . "\"><img border=0 src='images/arrow_up.gif' /></span></td>";
			
			$my_title .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"xajax_cargar_proyecto_comunidad('','','',2," . $pro_cod . ");\" onMouseOver=\"" . get_my_tiptext ( "Mostrar Datos de Proyectos - Comunidad" ) . "\"><img border=0 src='images/arrow_down.gif' /></span></td>";
			
			$my_title .= "</tr></table>";
			
			$my_title .= "</fieldset>";
			
			$my_title .= "</td>";
			
			$my_title .= "</tr>";
			
			$my_title .= "</table>";
			
			
			$my_title3 = "<table width='100%'  border='0' class='table'>";
			
			$my_title3 .= "<tr>";
			
			$my_title3 .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
			
			$my_title3 .= "<fieldset class=\"field_title\" style=\"width:100%\">";
			
			$my_title3 .= "<table width='100%' class='table_box' border=0><tr>";
			
			$my_title3 .= "<td align='left' width='100%'><span style=\"font-size:14px;\"><strong>&raquo; Beneficiarios</strong></span></td>";
			
			$my_title3 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"document.getElementById('divBeneficiarios').innerHTML='';\" onMouseOver=\"" . get_my_tiptext ( "Ocultar Beneficiarios" ) . "\"><img border=0 src='images/arrow_up.gif' /></span></td>";
			
			$my_title3 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"xajax_lista_beneficiarios_gral('','','',2," . $pro_cod . ");\" onMouseOver=\"" . get_my_tiptext ( "Mostrar Beneficiarios" ) . "\"><img border=0 src='images/arrow_down.gif' /></span></td>";
			
			$my_title3 .= "</tr></table>";
			
			$my_title3 .= "</fieldset>";
			
			$my_title3 .= "</td>";
			
			$my_title3 .= "</tr>";
			
			$my_title3 .= "</table>";
			
			$my_title4 = "<table width='100%'  border='0' class='table'>";
			
			$my_title4 .= "<tr>";
			
			$my_title4 .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
			
			$my_title4 .= "<fieldset class=\"field_title\" style=\"width:100%\">";
			
			$my_title4 .= "<table width='100%' class='table_box' border=0><tr>";
			
			$my_title4 .= "<td align='left' width='100%'><span style=\"font-size:14px;\"><strong>&raquo; Beneficiarios por Actividad</strong></span></td>";
			
			if (check_access_opc ( 98 ) == TRUE) {
				$my_title4 .= "<td align='right'><input onClick=\"xajax_edit_actividades_proyecto('',$pro_cod);\" align='right' class='my_button' type='button' value='Agregar Actividad(+)' /></td>";
			}
			
			$my_title4 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"document.getElementById('divBeneficiariosEsperados').innerHTML='';\" onMouseOver=\"" . get_my_tiptext ( "Ocultar Beneficiarios Esperados" ) . "\"><img border=0 src='images/arrow_up.gif' /></span></td>";
			
			$my_title4 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"xajax_lista_actividades_proyecto(" . $pro_cod . ");\" onMouseOver=\"" . get_my_tiptext ( "Mostrar Actividades" ) . "\"><img border=0 src='images/arrow_down.gif' /></span></td>";
			
			$my_title4 .= "</tr></table>";
			
			$my_title4 .= "</fieldset>";
			
			$my_title4 .= "</td>";
			
			$my_title4 .= "</tr>";
			
			$my_title4 .= "</table>";
			
			$objResponse->assign ( "divProyectoEventotitle", "innerHTML", utf8_encode ( $my_title0 ) );

			$objResponse->assign ( "divProyectoEventotitle1", "innerHTML", utf8_encode ( $my_title00 ) );

			$objResponse->assign ( "divProyectoComunidadtitle", "innerHTML", utf8_encode ( $my_title ) );
			
			$objResponse->assign ( "divBeneficioProyectotitle", "innerHTML", utf8_encode ( $my_title2 ) );
			
			$objResponse->assign ( "divBeneficiariostitle", "innerHTML", utf8_encode ( $my_title3 ) );
			
			$objResponse->assign ( "divBeneficiariosEsperadostitle", "innerHTML", utf8_encode ( $my_title4 ) );
		
		} 

		else 

		{
			
			$objResponse->alert ( utf8_encode ( "NO SE PUDO CARGAR LOS BENFICIARIOS DEL PROYECTO: " ) . $pro_cod );
		
		}
	
	}
	
	return $objResponse;

}
/***********************************NUEVO PROYECTO COMUNIDAD**************************************************/
/*ggg*/
$xajax->registerFunction ( "cargar_proyecto_evento" );

function cargar_proyecto_evento($newRange='',$newPage='',$order='',$typeOrder="2",$pro_cod) {
	$objResponse = new xajaxResponse ( );
	
	if(isset($pro_cod) && $pro_cod!="")
		$_SESSION["pro_cod"]=$pro_cod;
	else $pro_cod=$_SESSION["pro_cod"];
	
	$datosProcesar=array(
			"eve_cod"=>array("NOMBRECOLUMNA"=>"eve_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Codigo Evento","ANCHO"=>"0%","MASCARA"=>""),
			"eve_nom"=>array("NOMBRECOLUMNA"=>"eve_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Evento","ANCHO"=>"70%","MASCARA"=>""),
			"evt_nom"=>array("NOMBRECOLUMNA"=>"evt_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Tipo de Evento","ANCHO"=>"10%","MASCARA"=>""),
			"eve_fei"=>array("NOMBRECOLUMNA"=>"eve_fei","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Fec. Inicio","ANCHO"=>"10%","MASCARA"=>""),
			"eve_fef"=>array("NOMBRECOLUMNA"=>"eve_fef","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Fec. Fin","ANCHO"=>"10%","MASCARA"=>"")
			);
	$query = "SELECT e.eve_cod,e.eve_nom,et.evt_nom,e.eve_fei,e.eve_fef
				FROM evento e,evento_tipo et
				WHERE e.eve_pro_cod=$pro_cod 
				AND e.eve_evt_cod=et.evt_cod";
	
	$nombreCampoPrincipal="eve_cod";
	$pressTR = TRUE;
	$divTarget="divProyectoEvento";
	$funcionDestino="xajax_cargar_proyecto_evento";
	$functionOfChange="xajax_listaBeneficiariosEvento";
	$divOnChange="div_dialog_beneficiarios_bengrupal";
	$divDialog="div_dialog_beneficiarios";
	
	$botonAgregar="xajax_edit_evento('',$pro_cod);";
	$botonEditar="xajax_edit_evento( token,$pro_cod );";
	$botonEliminar="xajax_conf_eliminar_proyecto_evento( $pro_cod,token );";
	$botonAgregarBen="xajax_agregar_beneficiario_v2($pro_cod,token );";
	
	$codPermisoAgregar=89;
	$codPermisoMostrar=69;
	$codPermisoAgregarBeneficiario=173;
	$codPermisoEditar=91;
	$codPermisoEliminar=90;
	
	$_SESSION["pro_cod_evento"]=$pro_cod;
	
	/*$range = getRangeComun($newRange);
	$page = getPageComun($newPage);*/
	$range = getRangeComun($newRange,"cargar_proyecto_evento");
	
 	if(isset($newPage) && $newPage!="")
		$page = $newPage;
	else $page=1;
	
	transmisionDatosAgregarBeneficiario($objResponse,$range,$page,$order,$typeOrder,$query,$datosProcesar,$nombreCampoPrincipal,$pressTR,
	$divTarget,$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,$botonAgregarBen,
	$codPermisoAgregar,$codPermisoMostrar,$codPermisoAgregarBeneficiario,$codPermisoEditar,$codPermisoEliminar);
	
	return $objResponse;
}

/*ggg*/
/*ggg*/
$xajax->registerFunction ( "cargar_evento_beneficiario_head" );
function cargar_evento_beneficiario_head($newRange='',$newPage='',$order='',$typeOrder="2",$pro_cod) {
	$objResponse = new xajaxResponse ( );
	$my_return="<table  width='100%' border='0' cellspacing='0' cellpadding='0' >";
	$my_return.="<tr>";
	$my_return.="<td style='font-size:10px;' align='center' ><strong>Búsqueda:</strong> <input type=text id=busqueda size=80 name=busqueda></td>";
	$my_return.="<td style='font-size:10px;' align='center' ><strong>Tipo Evento:</strong><select name=tipoevento id=tipoevento><option value=0>Todos</option>";
	$dbx=new MySQL();
	if ($dbx->query ( "SELECT evt_cod,evt_nom FROM evento_tipo" )) {
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'evt_cod' ) . "'>" . $dbx->field ( 'evt_nom' ) . "</option>";
		}
	}
	$my_return .= "</select>&nbsp;&nbsp;&nbsp;<strong>Ambito:</strong><select name=ambito id=ambito><option value='-2'>Todo el Sistema</option><option value='-1'>Proyecto</option>";
		
	if ($dbx->query ( "SELECT pc.`pco_cod`, d.`dep_nom`,p.`prv_nom`,m.`mun_nom`,c.`com_nom`
				FROM proyecto_comunidad pc,departamento d,provincia p, municipio m, comunidad c
				WHERE pco_pro_cod=$pro_cod  AND pc.`pco_dep_cod`=d.`dep_cod` AND pc.`pco_prv_cod`=p.`prv_cod`
				AND pc.`pco_mun_cod`=m.`mun_cod` AND pc.`pco_com_cod`=c.`com_cod` ORDER BY c.`com_nom`" )) {
		while ( $dbx->get () ) {
			$zonaEncontrada=$dbx->field ( 'com_nom' ) ;
			$my_return .= "<option  value='" . $dbx->field ( 'pco_cod' ) . "'>" .truncarTexto($zonaEncontrada,40)  . "</option>";
		}
		
		$my_return .= "</select><button type=button onclick=\"xajax_cargar_evento_beneficiario('','','',2,$pro_cod,document.getElementById('busqueda').value,document.getElementById('ambito').value,document.getElementById('tipoevento').value,0);\">Buscar</button> &nbsp;&nbsp;<a href='./misreportes/informe_evento_excel.php?pc=$pro_cod&uc=".$_SESSION["usuario"]["usu_cod"]."' target=_blank><img src='images/impresora.gif' border='0' /></a></td>\n";
	
	}
	$my_return.="</tr>";
	$my_return.="</table><div id='divProyectoEvento1_1'></div>";
	$objResponse->assign ( "divProyectoEvento1", "innerHTML", $my_return );
	cargar_evento_beneficiario('','','',2,$pro_cod,"","-1",0,0,$objResponse);
	return $objResponse;
}
/*ggg*/
$xajax->registerFunction ( "cargar_evento_beneficiario" );
function cargar_evento_beneficiario($newRange='',$newPage='',$order='',$typeOrder="2",$pro_cod,$filtro='',$ambito="-1",$tipoevento=0,$evento,$objResponse=null) {
	if ($objResponse==null)
		$objResponse = new xajaxResponse ( );
	
	if(isset($pro_cod) && $pro_cod!="")
		$_SESSION["pro_cod"]=$pro_cod;
	else $pro_cod=$_SESSION["pro_cod"];
	
	$datosProcesar=array(
			"ben_cod"=>array("NOMBRECOLUMNA"=>"ben_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Codigo Benef","ANCHO"=>"0%","MASCARA"=>""),
			"ben_doc"=>array("NOMBRECOLUMNA"=>"ben_doc","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"CI","ANCHO"=>"5%","MASCARA"=>""),
			"nombre"=>array("NOMBRECOLUMNA"=>"nombre","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Nombre","ANCHO"=>"55%","MASCARA"=>"")
			);
	$str_filtro="";
	if ($filtro!=""){
		$str_filtro ="and (b.ben_nom like '%".$filtro."%' ";
		$str_filtro.="or b.ben_apm like '%".$filtro."%' ";
		$str_filtro.="or b.ben_app like '%".$filtro."%' ";
		$str_filtro.="or b.ben_cod like '%".$filtro."%') ";
	}
	if ($ambito=='-1')
		$str_filtro.=" AND pb.pbe_pro_cod=$pro_cod ";
	else if ($ambito=='-2')
		$str_filtro.="";
	else 
		$str_filtro.=" AND pb.pbe_pco_cod='$ambito' ";
	if ($evento!=0){
		$str_filtro =" AND pb.pbe_eve_cod=".$evento;
	}
	$query = "SELECT b.ben_cod,b.ben_doc,  CONCAT_WS(' ',ben_app,ben_apm,ben_nom) as nombre,'' as eventos
				FROM beneficiario b,proyecto_beneficiario pb
				WHERE pb.pbe_ben_cod=b.ben_cod $str_filtro";
	echo $query;
	$nombreCampoPrincipal="ben_cod";
	$pressTR = TRUE;
	$divTarget="divProyectoEvento1_1";
	$funcionDestino="xajax_cargar_evento_beneficiario";
	$functionOfChange="";//"xajax_listaBeneficiarios";
	$divOnChange="div_dialog_beneficiarios_bengrupal";
	$divDialog="div_dialog_beneficiarios";
	
	$botonAgregar="xajax_edit_evento('',$pro_cod);";
	$botonEditar="xajax_edit_evento( token,$pro_cod );";
	$botonEliminar="xajax_conf_eliminar_proyecto_evento( $pro_cod,token );";
	$botonAgregarBen="xajax_agregar_beneficiario_v2($pro_cod,token );";
	
	$codPermisoAgregar=89;
	$codPermisoMostrar=69;
	$codPermisoAgregarBeneficiario=173;
	$codPermisoEditar=91;
	$codPermisoEliminar=90;
	
	$_SESSION["pro_cod_evento"]=$pro_cod;
	
	/*$range = getRangeComun($newRange);
	$page = getPageComun($newPage);*/
	$range = getRangeComun($newRange,"cargar_evento_beneficiario");
	
 	if(isset($newPage) && $newPage!="")
		$page = $newPage;
	else $page=1;
	
	/*transmisionDatosEventoBeneficiario($objResponse,$range,$page,$order,$typeOrder,$query,$datosProcesar,$nombreCampoPrincipal,$pressTR,
	$divTarget,$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,$botonAgregarBen,
	$codPermisoAgregar,$codPermisoMostrar,$codPermisoAgregarBeneficiario,$codPermisoEditar,$codPermisoEliminar,$prod_cod);*/
	
	transmisionDatosEventoBeneficiario($objResponse,$range,$page,$order,$typeOrder,$query,NULL,$datosProcesar,$nombreCampoPrincipal,$pressTR,
	$divTarget,$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,
	$codPermisoMostrar,$codPermisoAgregar,$codPermisoEditar,$codPermisoEliminar,$pro_cod,$esZona,$tipoevento,$evento);	
	return $objResponse;
}

/*ggg*/

$xajax->registerFunction ( "cargar_proyecto_comunidad" );

function cargar_proyecto_comunidad($newRange='',$newPage='',$order='',$typeOrder="2",$pro_cod) {
	$objResponse = new xajaxResponse ( );
	
	if(isset($pro_cod) && $pro_cod!="")
		$_SESSION["pro_cod"]=$pro_cod;
	else $pro_cod=$_SESSION["pro_cod"];
	
	$datosProcesar=array(
			"pco_cod"=>array("NOMBRECOLUMNA"=>"pco_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Codigo ProyInd","ANCHO"=>"0%","MASCARA"=>""),
			"dep_nom"=>array("NOMBRECOLUMNA"=>"dep_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Departamento","ANCHO"=>"25%","MASCARA"=>""),
			"prv_nom"=>array("NOMBRECOLUMNA"=>"prv_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Provincia","ANCHO"=>"25%","MASCARA"=>""),
			"mun_nom"=>array("NOMBRECOLUMNA"=>"mun_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Municipio","ANCHO"=>"25%","MASCARA"=>""),
			"com_nom"=>array("NOMBRECOLUMNA"=>"com_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Comunidad","ANCHO"=>"25%","MASCARA"=>"")
			);
	$query = "SELECT pc.`pco_cod`, d.`dep_nom`,p.`prv_nom`,m.`mun_nom`,c.com_nom
				FROM proyecto_comunidad pc,departamento d,provincia p, municipio m, comunidad c
				WHERE pc.pco_pro_cod=$pro_cod AND pc.`pco_dep_cod`=d.`dep_cod` AND pc.`pco_prv_cod`=p.`prv_cod`
				AND pc.`pco_mun_cod`=m.`mun_cod` AND pc.`pco_com_cod`=c.`com_cod`";
	
	$nombreCampoPrincipal="pco_cod";
	$pressTR = TRUE;
	$divTarget="divProyectoComunidad";
	$funcionDestino="xajax_cargar_proyecto_comunidad";
	$functionOfChange="xajax_listaBeneficiarios";
	$divOnChange="div_dialog_beneficiarios_bengrupal";
	$divDialog="div_dialog_beneficiarios";
	
	$botonAgregar="xajax_edit_proyecto_comunidad('',$pro_cod);";
	$botonEditar="xajax_edit_proyecto_comunidad( token,$pro_cod );";
	$botonEliminar="xajax_conf_eliminar_proyecto_comunidad( $pro_cod,token );";
	$botonAgregarBen="xajax_agregar_beneficiario_v2($pro_cod,token );";
	
	$codPermisoAgregar=89;
	$codPermisoMostrar=69;
	$codPermisoAgregarBeneficiario=173;
	$codPermisoEditar=91;
	$codPermisoEliminar=90;
	
	
	
	/*$range = getRangeComun($newRange);
	$page = getPageComun($newPage);*/
	$range = getRangeComun($newRange,"cargar_proyecto_comunidad");
	
 	if(isset($newPage) && $newPage!="")
		$page = $newPage;
	else $page=1;
	
	transmisionDatosAgregarBeneficiario($objResponse,$range,$page,$order,$typeOrder,$query,$datosProcesar,$nombreCampoPrincipal,$pressTR,
	$divTarget,$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,$botonAgregarBen,
	$codPermisoAgregar,$codPermisoMostrar,$codPermisoAgregarBeneficiario,$codPermisoEditar,$codPermisoEliminar);
	
	return $objResponse;
}


$xajax->registerFunction ( "edit_proyecto_comunidad" );

function edit_proyecto_comunidad($pco_cod,$pro_cod) {
	
	
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	$query= "SELECT pc.pco_cod,pc.pco_dep_cod,pc.pco_prv_cod,pc.pco_mun_cod,pc.pco_com_cod FROM proyecto_comunidad pc 
	WHERE pc.pco_pro_cod=$pro_cod AND pc.pco_cod=$pco_cod";
	$msgError="";
	$dbx=new MySQL();
	$pco_dep_cod = "";
	$pco_prv_cod = "";
	$pco_mun_cod = "";
	$pco_com_cod = "";
	
	$titulo = "Nuevo indicador para el proyecto";
	if (isset ( $pco_cod ) && $pco_cod != "")
	{
		if($dbx->get($query))
		{
			//$pco_cod = $dbx->field ( "pco_cod" );
			$pco_dep_cod = $dbx->field ( "pco_dep_cod" );
			$pco_prv_cod = $dbx->field ( "pco_prv_cod" );
			$pco_mun_cod = $dbx->field ( "pco_mun_cod" );
			$pco_com_cod = $dbx->field ( "pco_com_cod" );

			$titulo = "Editando indicadores del proyecto";
		}
		else{if($dbx->str_error!="")$msgError="La consulta SQL realizada tiene errores.";}
	}
	
	if($msgError=="")
	{
		$varCampoPrincipal="pco_cod";
		$nombreTabla="proyecto_comunidad";
		$nombreFormulario="frm_proyectocomunidad";
		$nombreSaveForm="save_proyecto_comunidad";
		$divDialog="div_dialog_msg";
		//$funcionQueActualizaLista="xajax_cargar_proyecto_comunidad";
		
		$campos=array(
			"pco_cod"=>array("VALOR"=>"$pco_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"Codigo"),
			"pco_pro_cod"=>array("VALOR"=>"$pro_cod","TIPO"=>"hidden","CONTROLAR"=>FALSE,"TITULO"=>"CodigoProy"),
			"pco_dep_cod;pco_prv_cod;pco_mun_cod;pco_com_cod"=>array("VALOR"=>"$pco_dep_cod;$pco_prv_cod;$pco_mun_cod;$pco_com_cod","TIPO"=>"zona","CONTROLAR"=>TRUE,"TITULO"=>"X_ZonasGEO_X")
			);
		$my_return.=getTableBoxContentComun($varCampoPrincipal,$campos,$nombreTabla,$nombreFormulario,
		$nombreSaveForm,$divDialog,$objResponse);
		
		
		getDialogShowGRALComun($objResponse,$divDialog,$my_return,$titulo,500);
	}
	else myAlertMSGComun($objResponse,$msgError);
	
	return $objResponse;
}

$xajax->registerFunction ( "save_proyecto_comunidad" );

function save_proyecto_comunidad($data) {
	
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

	$pro_cod=$data["pco_pro_cod"];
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
				}
				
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
		$objResponse->clear ( "divProyectoComunidad", "innerHTML" );
		$objResponse->call("$('#".$divDialog."').dialog('destroy')");
		$objResponse->call("$('#".$nombreFormulario."').attr('id','')");
		$objResponse->call("xajax_cargar_proyecto_comunidad('','','',2,$pro_cod)");
	}
	
	return $objResponse;
}
/*
 * Esta funcion es la misma que transmisionDatos con la diferencia que aqui se agrefga el boton de agregar beneficiario
*/
function transmisionDatosAgregarBeneficiario($objResponse,$range,$page,$order,$typeOrder,$query,$datosProcesar,$nombreCampoPrincipal=NULL,
$pressTR=NULL,$divTarget=NULL,$divOnChange=NULL,$funcionDestino=NULL,$functionOfChange=NULL,
$divDialog=NULL,$botonAgregar=NULL,$botonEditar=NULL,$botonEliminar=NULL,$botonAgregarBeneficiario=NULL,
$codPermisoAgregar=-1,$codPermisoMostrar=-1,$codPermisoAgregarBeneficiario=-1,$codPermisoEditarProyComunidad=-1,$codPermisoEliminarProyComunidad=-1) {
	
	$filtros=array();
	$titulos=array();
	$nameColumns=array();
	$anchos=array();
	$mascara=array();
	$visibilidad=array();

	if (check_access_opc ( $codPermisoMostrar ) == TRUE) {
		
	
	foreach ($datosProcesar as $index=>$valor)
	{
		$filtros[]=$valor["TIPO"];
		$titulos[]=$valor["TITULO"];
		$nameColumns[]=$valor["NOMBRECOLUMNA"];
		$anchos[]=$valor["ANCHO"];
		$mascara[]=identificarMascaraComun($valor["MASCARA"]);
		$formato[]=$valor["FORMATO"];
		//if(isset($valor["VISIBLE"]))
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
	$my_return.="<div style='width:95%'>";
	if ($dbx->query (  $query )) {

//		$my_return .= getInputsSearchCollapsibleGRAL($funcionDestino,$nameColumns,$titulos,$filtros);
		
//		$my_return .= getPaginateGRAL($funcionDestino, $dbx, $n+$range, $page, $range );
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
		
		$my_return .= "<th colspan='3' width='5%'><input onClick=\"$botonAgregar\" align='right' class='my_button' type='button' value='(+)Agregar' /></th>\n";
	
		
		$matrixExport[]=$rowMatrixExport;
		$my_return .= "</tr>\n";
		
		while ( $dbx->get () ) {
			
			$my_return .= "<tr 
				onmouseover=\"mOverColor(this,65,212,54,201,210,220)\" 
				onmouseout=\"mOutColor(this,65,212,54,201,210,220)\" 
				onClick=\"mOverSelectColor(this,65,212,54,201,210,220);\">\n";
			
			$codePress="onClick=\"".($pressTR?" $functionOfChange('','','',1,".$dbx->field ( "$nombreCampoPrincipal" ).");":"")."\"";
			$my_return .= "<td >" . $n ++ . "</td>";
			foreach ( $nameColumns as $index => $value ) {
					if(isset($visibilidad[$index])&& $visibilidad[$index])
					{
						
						if($mascara[$index]!=""){
							$valTemp=($dbx->field ( "$value" )==""?"&nbsp;":getValorMascaraComun($mascara[$index],$dbx->field ( "$value" )));
							$my_return .= "<td width='".$anchos[$index]."' $codePress>" .getFormatoColumna($valTemp,$formato[$index])  . "</td>\n";
						}
						else {
							$valTemp=($dbx->field ( "$value" )==""?"&nbsp;":$dbx->field ( "$value" ));
							$my_return .= "<td width='".$anchos[$index]."' $codePress>" . getFormatoColumna($valTemp,$formato[$index])  . "</td>\n";
						}
						$rowMatrixExport["$index"]="$value";
					}

			}
			$codPrincipalTemp = $dbx->field ( $nombreCampoPrincipal );
			
			if (check_access_opc ( $codPermisoAgregarBeneficiario ) == TRUE) {
				$botonAgregarBeneficiarioTemp = reemplazarTokenComun($botonAgregarBeneficiario , $codPrincipalTemp);
				$my_return .= "<td class='tdCenter'><a href='#' onclick=\"$botonAgregarBeneficiarioTemp\" ><img src='images/desplegar.jpg' width='12' height='12' border='0' /></a></td>";
			}
			if (check_access_opc ( $codPermisoEditarProyComunidad ) == TRUE) {
				$botonEditarTemp = reemplazarTokenComun($botonEditar , $codPrincipalTemp);
				$my_return .= "<td class='tdCenter'><a href='#' onclick=\"$botonEditarTemp\" ><img src='images/editar.gif' border='0' /></a></td>";
			}
			if (check_access_opc ( $codPermisoEditarProyComunidad ) == TRUE) {
				$my_return .= "<td class='tdCenter'><a href='#' onclick=\"xajax_conf_imprimir_proyecto_comunidad(".$dbx->field( $nombreCampoPrincipal).",".$_SESSION["pro_cod"].",".(strpos($botonEditarTemp,"edit_proyecto_comunidad")>1?"1":"2").")\" ><img src='images/impresora.gif' border='0' /></a></td>";
			}
			if (check_access_opc ( $codPermisoEliminarProyComunidad ) == TRUE) {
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
			$my_return .= "<th width='5%'><input onClick=\"$botonAgregar\" align='right' class='my_button' type='button' value='(+)Agregar' /></th>\n";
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
//	$my_return.="<div id='msg_dialog'></div>";

	}
	else $my_return="No tiene perimos para visualizar esta secci&oacute;n.";
	$objResponse->clear ( $divTarget ,"innerHTML" );
	$objResponse->assign ( $divTarget, "innerHTML", $my_return );
	$objResponse->script("var CollapsiblePanel1 = new Spry.Widget.CollapsiblePanel('divInputsSearchReport');");
	//$objResponse->call("new Spry.Widget.CollapsiblePanel(\"divInputsSearchReport\")");
	
	
	//return $objResponse;
}

$xajax->registerFunction ( "agregar_beneficiario_v2" );

function agregar_beneficiario_v2($pro_cod,$pco_cod, $pbe_cod,$esZona=0) 

{
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbu = new MySQL ( );
	
	$objResponse = new xajaxResponse ( );
	
	if (isset ( $pbe_cod ) && $dbx->get ( "SELECT pbe_cod,pbe_ben_cod,pbe_dem_cod,pbe_pco_cod,pbe_obs FROM proyecto_beneficiario WHERE pbe_cod=$pbe_cod" ) && $pbe_cod != 0) 

	{
		$pbe_ben_cod = $dbx->field ( 'pbe_ben_cod' );
		$pbe_dem_cod = $dbx->field ( 'pbe_dem_cod' );
		$pbe_pco_cod = $dbx->field ( 'pbe_pco_cod' );
		$pbe_obs = $dbx->field ( 'pbe_obs' );
		if (isset ( $pbe_ben_cod ) && $dby->get ( "SELECT * FROM beneficiario WHERE ben_cod=$pbe_ben_cod" ) && $pbe_ben_cod != 0) 

		{
			
			$ben_doc = $dby->field ( 'ben_doc' );
			$ben_nom = $dby->field ( 'ben_nom' );
			$ben_app = $dby->field ( 'ben_app' );
			$ben_apm = $dby->field ( 'ben_apm' );
			$ben_fen = $dby->field ( 'ben_fen' );
			$ben_sex = $dby->field ( 'ben_sex' );
			$ben_bet_cod = $dby->field ( 'ben_bet_cod' );
			$ben_jfe = $dby->field ( 'ben_jfe' );
			$ben_lat = $dby->field ( 'ben_lat' );
			$ben_lon = $dby->field ( 'ben_lon' );
			$ben_alt = $dby->field ( 'ben_alt' );
		
		}

		if ($dby->get ( "SELECT * FROM beneficiario_historial WHERE beh_pbe_cod=$pbe_cod ORDER BY beh_cod DESC LIMIT 1" )) {
			
			$beh_fin = $dby->field ( 'beh_fin' );
			$beh_feg = $dby->field ( 'beh_feg' );
			$beh_obs_ing = $dby->field ( 'beh_obs_ing' );
			$beh_obs_egr = $dby->field ( 'beh_obs_egr' );
			
			if (isset ( $beh_fin )) {
				$valoresPrimera = explode ( "-", $beh_fin );
				
				$fin_year_his = $valoresPrimera [0];
				
				$fin_month_his = $valoresPrimera [1];
				
				$fin_day_his = $valoresPrimera [2];
			} else {
				$fin_year_his = "";
				
				$fin_month_his = "";
				
				$fin_day_his = "";
			}
			if (isset ( $beh_feg )) {
				
				unset ( $valoresPrimera );
				$valoresPrimera = array ();
				$valoresPrimera = explode ( "-", $beh_feg );
				
				$feg_year_his = $valoresPrimera [0];
				
				$feg_month_his = $valoresPrimera [1];
				
				$feg_day_his = $valoresPrimera [2];
			} else {
				$feg_year_his = "";
				
				$feg_month_his = "";
				
				$feg_day_his = "";
			}
		
		}
	
	}
	
	if (isset ( $ben_fen )) {
		$valoresPrimera = explode ( "-", $ben_fen );
		
		$fei_year = $valoresPrimera [0];
		
		$fei_month = $valoresPrimera [1];
		
		$fei_day = $valoresPrimera [2];
	} else {
		$fei_year = "";
		
		$fei_month = "";
		
		$fei_day = "";
	}
	
	
	$my_return .= "<form name=\"frm_beneficiario_proyecto\" id=\"frm_beneficiario_proyecto\" onSubmit=\"return false;\">";
	
	$my_return .= "<input name='pbe_pro_cod' type='hidden' value='" . $pro_cod . "'>";
	$my_return .= "<input name='pco_cod' type='hidden' value='" . $pco_cod . "'>";
	
	$my_return .= "<input name='es_zona' type='hidden' value='" . $esZona . "'>";
	
	if (isset ( $pbe_ben_cod ))
		$my_return .= "<input name='pbe_cod' id='pbe_cod' type='hidden' value='" . $pbe_cod . "'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2'>BENEFICIARIOS</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2' align='right'>";
	
	$my_return .= "<a href='#' onClick=\"my_submit('save_beneficiario_proyecto_v2','frm_beneficiario_proyecto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
	$my_return .= "</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr><td><table  cellpadding='0' cellspacing='0' class='table_box'>";
	
	$my_return .= "<tr><td>";
	
	$my_return .= "<table  cellpadding='0' cellspacing='0' class='table_box'>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left' width='40px'> <strong>CI:</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<input type='text' name='ben_doc' id='ben_doc' style='width:250px;' value='$ben_doc'/></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Nombre:</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<input type='text' name='ben_nom' id='ben_nom' style='width:250px;' value='" . ereg_replace ( "'", "&#39;", $ben_nom ) . "'/></td>";
	
	$my_return .= "</tr>";
	
	if($esZona==0)
	{
		$my_return .= "<tr>";
		$my_return .= "<td align='left' ><strong>Comunarios:</strong></td>";
		$my_return .= "<td>";
		$my_return .= buscar_beneficiario_comunidad($pco_cod,$dbx);
		$my_return .= "</td>";
		$my_return .= "</tr>";
	}
	
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Ap.Paterno:</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<input type='text' name='ben_app' id='ben_app' style='width:250px;' value='" . ereg_replace ( "'", "&#39;", $ben_app ) . "'/></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Ap.Materno:</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<input type='text' name='ben_apm' id='ben_apm' style='width:250px;' value='$ben_apm'/></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Fec. Nacimiento:</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<select name=\"fei_day\" id=\"fei_day\" title='box'>";
	
	$my_return .= "<option  selected value=''>&nbsp;</option>";
	for($i = 1; $i <= 31; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fei_day ) && intval ( $fei_day ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= " - ";
	
	$my_return .= "<select name=\"fei_month\" id=\"fei_month\" title='box'>";
	$my_return .= "<option  selected value=''>&nbsp;</option>";
	for($i = 1; $i <= 12; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fei_month ) && intval ( $fei_month ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= " - ";
	
	$my_return .= "<select name=\"fei_year\" id=\"fei_year\" title='box'>";
	$my_return .= "<option  selected value=''>&nbsp;</option>";
	for($i = date ( "Y" ) - 80; $i <= date ( "Y" ); $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fei_year ) && intval ( $fei_year ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Sexo:</strong> </td>";
	
	$my_return .= "<td>";
	
	$m_sex = array ("0" => "Femenino", "1" => "Masculino" );
	$my_return .= "\n<select name='ben_sex' id='ben_sex' title='box' style='width:100px;'>\n";
	
	foreach ( $m_sex as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $ben_sex ) && intval ( $ben_sex ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Tipo de Beneficiario:</strong> </td>";
	
	$my_return .= "<td>";
	
	if ($dbx->query ( "SELECT bet_cod,bet_nom FROM beneficiario_tipo" )) {
		$my_return .= "\n<select title='box' name='ben_bet_cod' id='ben_bet_cod' >\n";
		
		$my_return .= "<option selected='selected' value='-1'>Seleccione uno</option>";
		
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $ben_bet_cod ) && intval ( $ben_bet_cod ) == $dbx->field ( 'bet_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'bet_cod' ) . "'>" . $dbx->field ( 'bet_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else
		$my_return .= "Sin registros de tipos de Beneficiarios.";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Jefe de familia:</strong> </td>";
	
	$my_return .= "<td>";
	$m_fam=array("0"=>"No","1"=>"Si");

	$my_return .= "\n<select title='box' name='ben_jfe' id='ben_jfe' >\n";
	foreach ($m_fam as $indexfam=>$valorfam) {
		$selected = "";
		if (isset ( $ben_jfe ) && $ben_jfe== $indexfam)
			$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $indexfam. "'>" . $valorfam . "</option>";
		}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Comunidad Beneficiada:</strong> </td>";
	
	$my_return .= "<td>";
	
	if ($dbx->query ( "SELECT pc.`pco_cod`, d.`dep_nom`,p.`prv_nom`,m.`mun_nom`,c.`com_nom`
				FROM proyecto_comunidad pc,departamento d,provincia p, municipio m, comunidad c
				WHERE pco_pro_cod=$pro_cod  AND pc.`pco_dep_cod`=d.`dep_cod` AND pc.`pco_prv_cod`=p.`prv_cod`
				AND pc.`pco_mun_cod`=m.`mun_cod` AND pc.`pco_com_cod`=c.`com_cod` ORDER BY c.`com_nom`" )) {
		$my_return .= "\n<select title='box' name='pbe_pco_cod' >\n";
		
		$my_return .= "<option selected='selected' value='-1'>Seleccione uno</option>";
		
		while ( $dbx->get () ) {
			$selected = "";
			
			if(isset($pco_cod) && $pco_cod!="")
				$pbe_pco_cod=$pco_cod;
			if (isset ( $pbe_pco_cod ) && intval ( $pbe_pco_cod ) == $dbx->field ( 'pco_cod' ))
				$selected = "selected='selected'";
			$zonaEncontrada=$dbx->field ( 'com_nom' ) ;
			$my_return .= "<option  $selected value='" . $dbx->field ( 'pco_cod' ) . "'>" .truncarTexto($zonaEncontrada,40)  . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else
		$my_return .= "Sin registros de comunidades para este proyecto.";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Demandante:</strong> </td>";
	
	$my_return .= "<td>";
	
	if ($dbx->query ( "SELECT con_cod,con_sig,con_nom FROM contacto WHERE con_dem=1" )) {
		$my_return .= "\n<select title='box' name='pbe_dem_cod' id='pbe_dem_cod' >\n";
		
		$my_return .= "<option selected='selected' value=''>Seleccione uno</option>";
		
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $pbe_dem_cod ) && intval ( $pbe_dem_cod ) == $dbx->field ( 'con_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'con_cod' ) . "'>(".$dbx->field ( 'con_sig' ).") " .truncarTexto( $dbx->field ( 'con_nom' ),25) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else
		$my_return .= "<input name='pbe_dem_cod' id='pbe_dem_cod' type='hidden' value=''>Sin registros de Demandantes.";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Observaciones generales:</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<textarea rows=\"2\"  cols=\"30\" style='width:250px;' name=\"pbe_obs\" id=\"pbe_obs\">$pbe_obs</textarea></td><br><br>";
	
	$my_return .= "</tr>";
	
	if (! isset ( $pbe_cod ) || ! $dbx->get ( "SELECT beh_cod,beh_feg FROM beneficiario_historial WHERE beh_pbe_cod=$pbe_cod ORDER BY beh_cod DESC LIMIT 1" ))
		$desactivar = "disabled";
	else {
		$beh_feg_base_aux = $dbx->field ( 'beh_feg' );
		
		if (isset ( $beh_feg_base_aux ) && $beh_feg_base_aux != "") {
			
			//habilitarInputFechas($objResponse,TRUE);
			$desactivar = "disabled";
			$desactivar2 = "";
		
		} else {
			$desactivar2 = "disabled";
			$desactivar = "";
			
		//habilitarInputFechas($objResponse,FALSE);
		}
	
	}
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left' style='border-top:dotted;' > <strong>Fecha ingreso al proyecto:</strong><br>(observación es opcional) </td>";
	
	$my_return .= "<td style='border-top:dotted;'><br>";
	
	$my_return .= "<input name='beh_pbe_cod' id='beh_pbe_cod' type='hidden' value='" . $pbe_cod . "'/>";
	$my_return .= "<input name='pro_cod' id='pro_cod' type='hidden' value='" . $pro_cod . "'/>";
	
	$my_return .= "<select name=\"fin_day_his\" id=\"fin_day_his\" title='box' $desactivar2>";
	
	$my_return .= "<option  selected value=''>&nbsp;</option>";
	for($i = 1; $i <= 31; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fin_day_his ) && intval ( $fin_day_his ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= " - ";
	
	$my_return .= "<select name=\"fin_month_his\" id=\"fin_month_his\" title='box' $desactivar2>";
	$my_return .= "<option  selected value=''>&nbsp;</option>";
	for($i = 1; $i <= 12; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fin_month_his ) && intval ( $fin_month_his ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= " - ";
	
	$my_return .= "<select name=\"fin_year_his\" id=\"fin_year_his\" title='box' $desactivar2>";
	$my_return .= "<option  selected value=''>&nbsp;</option>";
	for($i = date ( "Y" ) - 15; $i <= date ( "Y" ); $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fin_year_his ) && intval ( $fin_year_his ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= "<br><textarea rows=\"2\" name='beh_obs_ing'  id='beh_obs_ing' style='width:250px;' type='text' $desactivar2 >$beh_obs_ing</textarea><br>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left' > <strong>Fecha de salida del proyecto:</strong><br>(observación es opcional) </td>";
	
	$my_return .= "<td >";
	
	$my_return .= "<select  name=\"feg_day_his\" id=\"feg_day_his\" title='box' $desactivar>";
	
	$my_return .= "<option  selected value=''>&nbsp;</option>";
	
	for($i = 1; $i <= 31; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $feg_day_his ) && intval ( $feg_day_his ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= " - ";
	
	$my_return .= "<select name=\"feg_month_his\" id=\"feg_month_his\" title='box' $desactivar>";
	$my_return .= "<option  selected value=''>&nbsp;</option>";
	for($i = 1; $i <= 12; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $feg_month_his ) && intval ( $feg_month_his ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= " - ";
	
	$my_return .= "<select name=\"feg_year_his\" id=\"feg_year_his\" title='box' $desactivar>";
	$my_return .= "<option  selected value=''>&nbsp;</option>";
	for($i = date ( "Y" ) - 15; $i <= date ( "Y" ); $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $feg_year_his ) && intval ( $feg_year_his ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= "<br><textarea rows=\"2\" name='beh_obs_egr' id='beh_obs_egr' style='width:250px;' type='text' $desactivar>$beh_obs_egr</textarea>
				<br><input type='button' value='Guardar INGRESO o SALIDA' onClick=\"nuevosCiclos(0)\"/>
				<br><br>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr><td>&nbsp;</td><td><div id=\"mensaje_ciclo\"></div></td></tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "</table></td><td style='border-left:dotted;'>&nbsp;</td><td valign='top'>";
	
	$my_return .= "<table  cellpadding='0' cellspacing='0' border='1' class='table_box'>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Beneficios del Proyecto:</strong> </td>";
	
	$my_return .= "<td>";
	
	$arrayActiviades=getArrayActividades($dbu,$pro_cod);
	$arrayHitos=getArrayHitos($dbu,$pro_cod);
	$my_return.=getTablaActiviadesBeneficiario($dbu,$pro_cod,$pbe_cod,$arrayActiviades,$arrayHitos);
	
	
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Latitud:</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<input type='text' name='ben_lat' id='ben_lat' style='width:250px;' value='$ben_lat' 			
				onKeyPress=\"return actualizarMapa(event);\"
				/></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Longitud:</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<input type='text' name='ben_lon' id='ben_lon' style='width:250px;' value='$ben_lon' 
				onKeyPress=\"return actualizarMapa(event);\" 
				/><input type='button'  value='Actualizar' onClick='actualizarMapaClick()'/></td>";
	
	$my_return .= "</tr>";
	
	/*********************EN UTM*****************************/
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Coordenada Norte(UTM):</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<input type='text' name='ben_lat_utm' id='ben_lat_utm' style='width:250px;' value='' 			
				onKeyPress=\"return actualizarMapaUTM(event);\"
				/></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Coordenada Este(UTM):</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<input type='text' name='ben_lon_utm' id='ben_lon_utm' style='width:250px;' value='' 
				onKeyPress=\"return actualizarMapaUTM(event);\" 
				/><br/><input type='button'  value='Actualizar UTM' onClick='actualizarMapaClickUTM()'/>";
	$mzona=array(19,20,21);
	$my_return .= "<select  title='box' id='ben_lon_zona' >";//onChange=\"javascript:;\">";
		foreach ($mzona as $indexz=>$valorz) {
			
			$my_return .= "<option  value=\"" . $valorz. "\">Zona $valorz</option>";
		
		}
		$my_return .= "</select>";
	$my_return .="</td>";
	
	$my_return .= "</tr>";
	
	
	
	/******************************************************/
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Altura:</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<input type='text' name='ben_alt' style='width:250px;' value='$ben_alt'/></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "<div id='map_canvas' style='width:400; height:350'></div>";
	
	$my_return .= "</td></tr><table>";
	
	$my_return .= "</table>";
	
	
	$my_return .= "</form>";
	
	
		
	
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('box',850,760)" );
	if (isset ( $ben_lat ) && isset ( $ben_lon )) {
		if ($ben_lat != "" && $ben_lon != "") {
			/*$objResponse->alert("Ingreso:$ben_lat   $ben_lon");*/
			$objResponse->call ( "iniciarMapa('$ben_lat','$ben_lon','$ben_nom $ben_app $ben_apm')" );
		}
	
	}
	
	return $objResponse;
}

/*********************gggggggg Ventana imprimir proyecto x benef x comunidad ****************************/

$xajax->registerFunction ( "conf_imprimir_proyecto_comunidad" );

function conf_imprimir_proyecto_comunidad($com_eve_cod, $pro_cod,$com_eve=1) {
	$objResponse = new xajaxResponse ( );
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	$my_return .= "<tr><td><center>Opciones</center>";
	$my_return .= "<tr><td><center>Agrupar por:<select name=tiporeporte onchange='cambiar_tipo_reporte(this.value);'><option value=1>Comunidad</option><option value=2>Municipio</option><option value=3>Departamento</option></center></select>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	
	
	$my_return .= "</span></tr></td>";
	$my_return .= "<tr><td>&nbsp;";
	
	$my_return .= "<tr><td align='center'>";

	if ($com_eve==1)
	$my_return .= "<a class='btn_normal' id=opcpdf target=_blank href='./misreportes/informe_evento_beneficiario.php?d=3&pc=$pro_cod&formato=pdf&cc=$com_eve_cod&uc=".$_SESSION["usuario"]["usu_cod"]."&tt=1'>PDF</a> &nbsp;&nbsp;&nbsp;<a class='btn_normal'  id=opcexcel target=_blank href='./misreportes/informe_benef_excel.php?d=3&pc=$pro_cod&formato=excel&cc=$com_eve_cod&tt=1'>Excel</a>";
	else
	$my_return .= "<a class='btn_normal' id=opcpdf  target=_blank href='./misreportes/informe_evento_beneficiario.php?d=3&ev=1&pc=$pro_cod&formato=pdf&ec=$com_eve_cod&uc=".$_SESSION["usuario"]["usu_cod"]."&tt=1'>PDF</a> &nbsp;&nbsp;&nbsp;<a class='btn_normal'  id=opcexcel target=_blank href='./misreportes/informe_benef_excel.php?d=3&ev=1&pc=$pro_cod&formato=excel&ec=$com_eve_cod&tt=1'>Excel</a>";
	

	$my_return .= "&nbsp;&nbsp;&nbsp;<input class='btn_normal' type='button' value='Cerrar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para Cerrar ventana" ) . "\">";
	
	$my_return .= "</td></tr>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',380,160)" );
	
	return $objResponse;

}

/*********************gggggggg Ventana imprimir benef x plataforma ****************************/

$xajax->registerFunction ( "conf_imprimir_benef_plataforma" );

function conf_imprimir_benef_plataforma() {
	$objResponse = new xajaxResponse ( );
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	$my_return .= "<tr><td><center>Opciones</center>";
	
	$my_return.="<tr><td style='font-size:10px;' align='left' ><strong>Plataforma:</strong><select name=plataforma id=plataforma><option value=0>Todos</option>";
	$dbx=new MySQL();
	if ($dbx->query ( "SELECT pro_cod,pro_nom FROM proyecto where pro_cmp_cod=11" )) {
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'pro_cod' ) . "'>" . $dbx->field ( 'pro_nom' ) . "</option>";
		}
	}
	$my_return .= "</select>";
	
	
	$my_return.="<tr><td style='font-size:10px;' align='left' ><strong>Tipo Evento:</strong><select name=tipoevento id=tipoevento><option value=0>Todos</option>";
	$dbx=new MySQL();
	if ($dbx->query ( "SELECT evt_cod,evt_nom FROM evento_tipo" )) {
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'evt_cod' ) . "'>" . $dbx->field ( 'evt_nom' ) . "</option>";
		}
	}
	$my_return .= "</select>";

	$my_return .= "<tr><td style='font-size:10px;' align='left'><b>Agrupar por:</b><select name=tiporeporte onchange='cambiar_tipo_reporte(this.value);'><option value=1>Comunidad</option><option value=2>Municipio</option><option value=3>Departamento</option></select>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	$my_return .= "</span></tr></td>";
	$my_return .= "<tr><td>&nbsp;";
	
	$my_return .= "<tr><td align='center'>";

	$my_return .= "<a class='btn_normal' id=opcpdf  target=_blank href='./misreportes/informe_evento_beneficiario.php?d=3&ev=1&formato=pdf&uc=".$_SESSION["usuario"]["usu_cod"]."&tt=1'>PDF</a> &nbsp;&nbsp;&nbsp;<a class='btn_normal'  id=opcexcel target=_blank href='./misreportes/informe_benef_excel.php?d=3&ev=1&formato=excel&tt=1'>Excel</a>";
	

	$my_return .= "&nbsp;&nbsp;&nbsp;<input class='btn_normal' type='button' value='Cerrar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para Cerrar ventana" ) . "\">";
	
	$my_return .= "</td></tr>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',380,160)" );
	
	return $objResponse;

}

/*********************gggggggg Ventana imprimir benef x municipio ****************************/

$xajax->registerFunction ( "conf_imprimir_benef_municipio" );

function conf_imprimir_benef_municipio() {
	$objResponse = new xajaxResponse ( );
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	$my_return .= "<tr><td><center>Opciones</center>";
	
	$my_return.="<tr><td style='font-size:10px;' align='left' ><strong>Municipio:</strong><select name=plataforma id=plataforma><option value=0>Todos</option>";
	$dbx=new MySQL();
	if ($dbx->query ( "SELECT mun_cod,mun_nom FROM municipio" )) {
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'mun_cod' ) . "'>" . $dbx->field ( 'mun_nom' ) . "</option>";
		}
	}
	$my_return .= "</select>";
	
	
	$my_return.="<tr><td style='font-size:10px;' align='left' ><strong>Tipo Evento:</strong><select name=tipoevento id=tipoevento><option value=0>Todos</option>";
	$dbx=new MySQL();
	if ($dbx->query ( "SELECT evt_cod,evt_nom FROM evento_tipo" )) {
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'evt_cod' ) . "'>" . $dbx->field ( 'evt_nom' ) . "</option>";
		}
	}
	$my_return .= "</select>";

	$my_return .= "<tr><td style='font-size:10px;' align='left'><b>Agrupar por:</b><select name=tiporeporte onchange='cambiar_tipo_reporte(this.value);'><option value=1>Comunidad</option><option value=2>Municipio</option><option value=3>Departamento</option></select>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	$my_return .= "</span></tr></td>";
	$my_return .= "<tr><td>&nbsp;";
	
	$my_return .= "<tr><td align='center'>";

	$my_return .= "<a class='btn_normal' id=opcpdf  target=_blank href='./misreportes/informe_evento_beneficiario.php?d=3&ev=1&formato=pdf&uc=".$_SESSION["usuario"]["usu_cod"]."&tt=1'>PDF</a> &nbsp;&nbsp;&nbsp;<a class='btn_normal'  id=opcexcel target=_blank href='./misreportes/informe_benef_excel.php?d=3&ev=1&formato=excel&tt=1'>Excel</a>";
	

	$my_return .= "&nbsp;&nbsp;&nbsp;<input class='btn_normal' type='button' value='Cerrar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para Cerrar ventana" ) . "\">";
	
	$my_return .= "</td></tr>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',380,160)" );
	
	return $objResponse;


}

/*********************gggggggg Ventana imprimir benef x municipio ****************************/

$xajax->registerFunction ( "conf_imprimir_benef_comunidad" );

function conf_imprimir_benef_comunidad() {
	$objResponse = new xajaxResponse ( );
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	$my_return .= "<tr><td><center>Opciones</center>";
	
	$my_return.="<tr><td style='font-size:10px;' align='left' ><strong>Comunidad:</strong><select name=plataforma id=plataforma><option value=0>Todos</option>";
	$dbx=new MySQL();
	if ($dbx->query ( "SELECT com_cod,com_nom FROM comunidad" )) {
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'com_cod' ) . "'>" . $dbx->field ( 'com_nom' ) . "</option>";
		}
	}
	$my_return .= "</select>";
	
	
	$my_return.="<tr><td style='font-size:10px;' align='left' ><strong>Tipo Evento:</strong><select name=tipoevento id=tipoevento><option value=0>Todos</option>";
	$dbx=new MySQL();
	if ($dbx->query ( "SELECT evt_cod,evt_nom FROM evento_tipo" )) {
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'evt_cod' ) . "'>" . $dbx->field ( 'evt_nom' ) . "</option>";
		}
	}
	$my_return .= "</select>";

	$my_return .= "<tr><td style='font-size:10px;' align='left'><b>Agrupar por:</b><select name=tiporeporte onchange='cambiar_tipo_reporte(this.value);'><option value=1>Comunidad</option><option value=2>Municipio</option><option value=3>Departamento</option></select>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	$my_return .= "</span></tr></td>";
	$my_return .= "<tr><td>&nbsp;";
	
	$my_return .= "<tr><td align='center'>";

	$my_return .= "<a class='btn_normal' id=opcpdf  target=_blank href='./misreportes/informe_evento_beneficiario.php?d=3&ev=1&formato=pdf&uc=".$_SESSION["usuario"]["usu_cod"]."&tt=1'>PDF</a> &nbsp;&nbsp;&nbsp;<a class='btn_normal'  id=opcexcel target=_blank href='./misreportes/informe_benef_excel.php?d=3&ev=1&formato=excel&tt=1'>Excel</a>";
	

	$my_return .= "&nbsp;&nbsp;&nbsp;<input class='btn_normal' type='button' value='Cerrar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para Cerrar ventana" ) . "\">";
	
	$my_return .= "</td></tr>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',380,160)" );
	
	return $objResponse;

}


/*********************gggggggg Eliminar EVENTO****************************/

$xajax->registerFunction ( "conf_eliminar_proyecto_evento" );

function conf_eliminar_proyecto_evento($pro_cod, $pco_cod) {
	$objResponse = new xajaxResponse ( );
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Desea eliminar EL EVENTO seleccionado?<br>Tome en cuenta que tambien se desasignarán los beneficiarios al evento.<br><br>Si acepta borrar espere el mensaje de aceptaci&oacute;n o cancelaci&oacute;n que genere la operaci&oacute;n de borrado, no realize otra operaci&oacute;n hasta que aparesca el mensaje, gracias.";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');showLoading();xajax_del_eliminar_proyecto_evento($pro_cod,$pco_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</td></tr>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',380,160)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_proyecto_evento" );

function del_eliminar_proyecto_evento($pro_cod, $pco_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	$dbx = new MySql ( );
	
	
	$val_del_4=TRUE;
	
	$dbx->delete ( "proyecto_beneficiario", "pbe_eve_cod=$pco_cod" );

	if($val_del_4)
	{
		if($dbx->delete ( "evento", "eve_cod=$pco_cod" ))
		{
			$dbx->close();
			$objResponse->alert("Se logro borrar el evento y desasignar sus beneficiarios con exito.");
			$objResponse->call ( "xajax_cargar_proyecto_evento('','','',1,$pro_cod)" );
		}
		else $objResponse->alert("No se pudo borrar el evento");
	}
	else 
	{
		$objResponse->alert("No se pudo borrar el evento.");
	}
		
	
	return $objResponse;

}

/*********************Eliminar COMUNIDAD BENEFICIADA****************************/

$xajax->registerFunction ( "conf_eliminar_proyecto_comunidad" );

function conf_eliminar_proyecto_comunidad($pro_cod, $pco_cod) {
	$objResponse = new xajaxResponse ( );
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Desea eliminar LA COMUNIDAD seleccionada?<br>Tiene que tomar en cuenta que tambien borrara los beneficiarios de este proyecto relacionados con esta comunidad.<br><br>Si acepta borrar espere el mensaje de aceptaci&oacute;n o cancelaci&oacute;n que genere la operaci&oacute;n de borrado, no realize otra operaci&oacute;n hasta que aparesca el mensaje, gracias.";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');showLoading();xajax_del_eliminar_proyecto_comunidad($pro_cod,$pco_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</td></tr>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',380,160)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_proyecto_comunidad" );

function del_eliminar_proyecto_comunidad($pro_cod, $pco_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	$dbx = new MySql ( );
	$dby = new MySql ( );
	
	
	$val_del_4=TRUE;
	$queryDelete="SELECT pb.pbe_cod,pb.pbe_ben_cod,b.ben_nom,b.ben_app,b.ben_apm 
	FROM proyecto_beneficiario pb,beneficiario b WHERE pb.pbe_pro_cod=$pro_cod AND pb.pbe_pco_cod=$pco_cod AND pb.`pbe_ben_cod`=b.`ben_cod`";
	if($dbx->query($queryDelete))
	{
		while ($dbx->get())
		{
			$pbe_cod=$dbx->field("pbe_cod");
			$ben_cod=$dbx->field("pbe_ben_cod");
			$ben_nom=$dbx->field("ben_nom");
			$ben_app=$dbx->field("ben_app");
			$ben_apm=$dbx->field("ben_apm");
			$val_del_1=$val_del_2=FALSE;
			if(isset($pbe_cod) && $pbe_cod!="")
			{
				
				//$objResponse->alert("Ingresa pbe_cod=$pbe_cod    ben_cod=$ben_cod  pco_cod=$pco_cod");
				//$val_del_0 = $dby->delete("proyectobeneficiario_actividad","pab_pbe_cod=$pbe_cod");
				//$val_del_1 = $dby->delete("beneficiario_historial","beh_pbe_cod=$pbe_cod");
				$err1="";
				$err2="";
				
				$val_del_2 = $dby->delete("proyecto_beneficiario","pbe_cod=$pbe_cod");
				if(!$val_del_2)
					$err2=$dby->str_error;
				$val_del_1 = $dby->delete ( "beneficiario", "ben_cod=$ben_cod" );
				if(!$val_del_1)
					$err1=$dby->str_error;
				
				if (!($val_del_1 && $val_del_2)) 
				{
					$val_del_4=FALSE;
					$objResponse->alert(utf8_encode("No se pudo borrar al beneficiario '$ben_nom $ben_app $ben_apm'\n Comuniquese con el administrador del sistema."));
					break;
				}
			}
			else
			{
				$val_del_4=FALSE;
					$objResponse->alert(utf8_encode("No se pudo borrar al beneficiario '$ben_nom $ben_app $ben_apm'\n Comuniquese con el administrador del sistema."));
					break;
			}
		}
	}
	else
	{
		if($dbx->str_error!="")
			$val_del_4=FALSE;
	}
	$dby->close();
	if($val_del_4)
	{
		if($dbx->delete ( "proyecto_comunidad", "pco_cod=$pco_cod" ))
		{
			$dbx->close();
			$objResponse->alert("Se logro borrar la comunidad y sus beneficiarios con exito.");
			$objResponse->call ( "xajax_cargar_proyecto_comunidad('','','',1,$pro_cod)" );
		}
		else $objResponse->alert("No se pudo borrar la comunidad");
	}
	else 
	{
		$objResponse->alert("No se pudo borrar la comunidad.");
	}
		
	
	return $objResponse;

}
/***************************************/
/*************BUSCAR BENEFICIARIOS DE LA COMUNIDAD**************************/
/***************************************/
function buscar_beneficiario_comunidad($pco_cod,$dbx)
{
	$query="
	SELECT b.ben_cod,CONCAT(b.ben_nom,' ',validarTexto(b.ben_app),' ',validarTexto(b.ben_apm)) AS beneficiario,pc2.`pco_com_cod`
		FROM beneficiario b,proyecto_beneficiario pb,proyecto_comunidad pc,proyecto_comunidad pc2
		WHERE pb.`pbe_pco_cod`=pc.`pco_cod` AND pb.`pbe_ben_cod`=b.`ben_cod` AND pc.`pco_com_cod`=pc2.pco_com_cod AND pc2.`pco_cod`=$pco_cod
		ORDER BY b.`ben_nom` ASC,b.`ben_app` ASC,b.`ben_apm` ASC";
	
	$my_return="";
	$my_return="";
	if($dbx->query($query))
	{
		$my_return .= "\n<select title='box' name='con_dep_cod' onChange=\"xajax_llenar_campos_beneficiarios(this.value);\">\n";
		$my_return .= "<option value=''></option>";
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'ben_cod' ) . "'>" . $dbx->field ( 'beneficiario' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	}
	else $my_return="No existe beneficiarios en esta comunidad.";
	
	return $my_return;
}
$xajax->registerFunction ( "llenar_campos_beneficiarios" );
function llenar_campos_beneficiarios($ben_cod)
{
	$dbx=new MySQL();
	$objResponse = new xajaxResponse ( );
	if($dbx->get("  SELECT b.* FROM beneficiario b WHERE b.ben_cod=$ben_cod")) 
	{
		//$objResponse->script(" document.getElementById('relacionar').value='1';");
		
		foreach ( $dbx->fields as $index => $value ) 
		{
			if (! is_integer ( $index )) 
			{
				
				$value=html_entity_decode($value);
				$objResponse->script(" document.getElementById('$index').value='$value';");
				
				
				if($index=="ben_fen")
				{
					if($value!="")
					{
						$fecha = explode ( "-", $value );
						$fei_year = intval($fecha [0]);
						$fei_month = intval($fecha [1]);
						$fei_day = intval($fecha [2]);
						$objResponse->script(" document.getElementById('fei_day').value='$fei_day';");
						$objResponse->script(" document.getElementById('fei_month').value='$fei_month';");
						$objResponse->script(" document.getElementById('fei_year').value='$fei_year';");
					}else
					{
						$objResponse->script(" document.getElementById('fei_day').value='';");
						$objResponse->script(" document.getElementById('fei_month').value='';");
						$objResponse->script(" document.getElementById('fei_year').value='';");
					}
					
				}
			}
		
		}

	}
	return $objResponse;
	
}
/****************************************/

$xajax->registerFunction ( "save_beneficiario_proyecto_v2" );

function save_beneficiario_proyecto_v2($data) 

{
	$objResponse = new xajaxResponse ( );

$dbx = new MySql ( );
	$dby = new MySql ( );
	$dbz = new MySql ( );
	
	$msg_error = "";
	
	if ($data ['ben_bet_cod'] == '-1')
		$msg_error .= "No se seleccion el tipo de beneficiario.\n";
	
	if ($data ['pbe_pco_cod'] == '-1')
		$msg_error .= "No se seleccion la comunidad beneficiada.\n";
	else
		$pbe_pco_cod = $data ['pbe_pco_cod'];
	/*if ($data ['pbe_dem_cod'] == '-1')
		$msg_error .= "No se seleccion al demandante.\n";*/

	if (! isset ( $data ['ben_nom'] ) || $data ['ben_nom'] == "")
		$msg_error .= "No ingreso el nombre del beneficiario.\n";
	else {
		
		$ben_nom = trim ( $data ['ben_nom'] );
	}
	
	if (! isset ( $data ['ben_app'] ) || $data ['ben_app'] == "")
		$msg_error .= "No ingreso el apellido paterno del beneficiario.\n";
	else {
		
		$ben_app = trim ( $data ['ben_app'] );
	}
	
	if (! isset ( $data ['ben_apm'] ) || $data ['ben_apm'] == "")
		unset ( $data ['ben_apm'] );
	else {
		
		$ben_apm = " AND b.ben_apm ='" . trim ( $data ['ben_apm'] ) . "' ";
	}
	
	if (! isset ( $data ['ben_doc'] ) || $data ['ben_doc'] == "")
		unset ( $data ['ben_doc'] );
	else
		$ben_doc = " AND b.ben_doc ='" . trim ( $data ['ben_doc'] ) . "' ";
	
	if ($msg_error != "") {
		$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
		return $objResponse;
	}
	
	if (isset ( $data ['pbe_cod'] )) {
		$pbe_cod = $data ['pbe_cod'];
		if ($dbx->get ( "SELECT pbe_cod,pbe_ben_cod,pbe_dem_cod,pbe_pco_cod,pbe_obs FROM proyecto_beneficiario WHERE pbe_cod=$pbe_cod" ) && $pbe_cod != 0) 

		{
			$pbe_ben_cod = $dbx->field ( 'pbe_ben_cod' );
			$pbe_pco_cod = $dbx->field ( 'pbe_pco_cod' );
		
		}
		$type = "edit";
	} else
		$type = "new";
	
	if ($data ["fei_year"] != "" && $data ["fei_month"] != "" && $data ["fei_day"] != "")
		$data ["ben_fen"] = $data ["fei_year"] . "/" . $data ["fei_month"] . "/" . $data ["fei_day"];
	unset ( $data ["fei_year"] );
	unset ( $data ["fei_month"] );
	unset ( $data ["fei_day"] );
	
	if (! isset ( $data ['ben_lat'] ) || $data ['ben_lat'] == "")
		$data ['ben_lat'] = "";
	if (! isset ( $data ['ben_lon'] ) || $data ['ben_lon'] == "")
		$data ['ben_lon'] = "";
	if (! isset ( $data ['ben_alt'] ) || $data ['ben_alt'] == "")
		$data ['ben_alt'] = "";
	$desvanece = TRUE;
	switch ($type) 

	{
		
		case "new" :
			if ($dbx->query ( "SELECT b.ben_cod FROM beneficiario b WHERE b.ben_nom='$ben_nom' AND b.ben_app ='$ben_app' $ben_apm $ben_doc" )) {
				
				while ( $dbx->get () ) {
					$ben_cod = $dbx->field ( 'ben_cod' );
					if ($dby->get ( "SELECT pb.pbe_cod FROM proyecto_beneficiario pb WHERE pb.pbe_ben_cod=$ben_cod AND pb.pbe_pco_cod=$pbe_pco_cod" )) {
						
						$msg_error .= "El BENEFICIARIO ya fue registrado anteriormente \ny no se lo puede introducir nuevamente.";
						break;
					}
				
				}
			
			}
			
			if ($msg_error == "") {
				$dbx->insert ( "beneficiario" );
				
				foreach ( $data as $index => $value ) 

				{
					$dbx->add ( $index, utf8_decode ( $value ) );
				
				}
				
				if (! $dbx->insert ()) 

				{
					$msg_error .= " - No se pudo guardar al beneficiario(Nivel 1).\n" . $dbx->sql;
					logError("save_beneficiario_proyecto_v2","ERROR:BENEFICIARIOS013","No se pudo guardar al beneficiario(Nivel 1)",$data,NULL,$dby->str_error,$dby->sql);
				} else {
					$data_proy_ben ["pbe_fre"] = date("Y-m-d");
					$data_proy_ben ["pbe_pro_cod"] = $data ['pbe_pro_cod'];
					$data_proy_ben ["pbe_ben_cod"] = mysql_insert_id ();
					if($data["pbe_dem_cod"]=="")
					{
						unset($data["pbe_dem_cod"]);
						$data_proy_ben ["pbe_dem_cod"]="NULL";
					}
					else $data_proy_ben ["pbe_dem_cod"] = $data ['pbe_dem_cod'];
					$data_proy_ben ["pbe_pco_cod"] = $data ['pbe_pco_cod'];
					if (isset ( $data ['pbe_obs'] ) && $data ['pbe_obs'] != "")
						$data_proy_ben ["pbe_obs"] = $data ['pbe_obs'];
					
					$dby->insert ( "proyecto_beneficiario" );
					
					foreach ( $data_proy_ben as $index => $value ) 

					{
						
						$dby->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dby->insert ()) 

					{
						$msg_error .= " - No se pudo guardar al beneficiario(Nivel 2).";
						logError("save_beneficiario_proyecto_v2","ERROR:BENEFICIARIOS014","No se pudo guardar al beneficiario(Nivel 2)",$data,NULL,$dby->str_error,$dby->sql);
						$dby->delete ( "beneficiario", "ben_cod=" . $data_proy_ben ["pbe_ben_cod"] );
						
					} else {
						
						$pbe_cod = mysql_insert_id ();
						guardarActividadHitoBeneficiario($dby,$data,$pbe_cod);
						
						$fin_day_his = $data ['fin_day_his'];
						$fin_month_his = $data ['fin_month_his'];
						$fin_year_his = $data ['fin_year_his'];
						$beh_obs_ing = $data ['beh_obs_ing'];
						
						$feg_day_his = $data ['feg_day_his'];
						$feg_month_his = $data ['feg_month_his'];
						$feg_year_his = $data ['feg_year_his'];
						$beh_obs_egr = $data ['beh_obs_egr'];
						if ($fin_day_his != "" || $fin_month_his != "" || $fin_year_his != "") {
							$fecha1 = "$fin_year_his-$fin_month_his-$fin_day_his";
							$fecha2 = "$feg_year_his-$feg_month_his-$feg_day_his";
							validar_ciclo_beneficiario_njs ( $objResponse, $data ['pbe_pro_cod'], $pbe_cod, $fecha1, $beh_obs_ing, $fecha2, $beh_obs_egr, TRUE );
						
						}
					
					}
				}
			}
			
			break;
		
		case "edit" :
			
			$dbx->update ( "beneficiario", "ben_cod=$pbe_ben_cod" );
			
			foreach ( $data as $index => $value ) {
				$dbx->edit ( $index, utf8_decode ( $value ) );
			
			}
			
			if (! $dbx->update ()) 

			{
				
				$msg_error .= " - No se pudo Actualizar al beneficiario(Nivel 1).\n";
				logError("save_beneficiario_proyecto_v2","ERROR:BENEFICIARIOS015","No se pudo Actualizar al beneficiario(Nivel 1)",$data,NULL,$dby->str_error,$dby->sql);
				$dbx->get ( "COMMIT" );
			} else {
				
				//$data_proy_ben ["pbe_fre"] = date("Y-m-d");
				$data_proy_ben ["pbe_pro_cod"] = $data ['pbe_pro_cod'];
				$data_proy_ben ["pbe_ben_cod"] = $pbe_ben_cod;
				if($data["pbe_dem_cod"]=="")
				{
					unset($data["pbe_dem_cod"]);
					$data_proy_ben ["pbe_dem_cod"]="NULL";
				}
				else $data_proy_ben ["pbe_dem_cod"] = $data ['pbe_dem_cod'];
				$data_proy_ben ["pbe_pco_cod"] = $data ['pbe_pco_cod'];
				if (isset ( $data ["pbe_obs"] ) && $data ["pbe_obs"] != "")
					$data_proy_ben ["pbe_obs"] = $data ["pbe_obs"];
				
				$dby->update ( "proyecto_beneficiario", "pbe_cod=$pbe_cod" );
				
				foreach ( $data_proy_ben as $index => $value ) 

				{
					
					$dby->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dby->update ()) 

				{
					$msg_error .= " - No se pudo actualizar al beneficiario(Nivel 2).";
					logError("save_beneficiario_proyecto_v2","ERROR:BENEFICIARIOS016","No se pudo actualizar al beneficiario(Nivel 2)",$data,NULL,$dby->str_error,$dby->sql);
				
				} else {
					guardarActividadHitoBeneficiario($dby,$data,$pbe_cod);
				
				}
			
			}
			
			break;
	
	}
	
	if ($msg_error == "") 

	{
		$dbx->close ();
		$dby->close ();
		$dbz->close ();
		
		$objResponse->call ( "hm('mbox')" );
		$objResponse->clear ( "mbox", "innerHTML" );
		if(isset($data["es_zona"]) && $data["es_zona"]=="1")
			$objResponse->call ( "xajax_lista_beneficiarios_gral('','','',2)" );
		else $objResponse->call ( "xajax_listaBeneficiarios('','','',2," . $data ['pco_cod'] . ")" );
		
	
	} 

	else 

	{
		if ($desvanece)
			$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
	
	}
	
	return $objResponse;
}
function guardarActividadHitoBeneficiario($dbx,$data,$pbe_cod)
{
	$msg="Fallo";
	foreach ($data as $index=>$valor)
	{
		if (preg_match ( "/acthito_/i", $index ))
		{
			$valores=explode("_",$index);
			
			if(isset($valores[1]) && isset($valores[2]))
			{
				$hitCod=$valores[1];
				$pacCod=$valores[2];
				$queryHitoSimple="SELECT ba.pab_cod FROM proyectobeneficiario_actividad ba 
				WHERE ba.pab_pbe_cod=$pbe_cod AND ba.pab_hit_cod=$hitCod AND ba.pab_pac_cod=$pacCod";
				$pab_cod=$dbx->getval("pab_cod",$queryHitoSimple);
				if(isset($pab_cod) && $pab_cod!="")
				{
					$dbx->update("proyectobeneficiario_actividad","pab_cod=$pab_cod");
					$dbx->edit("pab_val",$valor);
					$dbx->edit("pab_est","1");
					if(!$dbx->update())
					{
						$msg="No se pudo actualizar la actividad con valor $valor";
						logError("guardarActividadHitoBeneficiario","ERROR:BENEFICIARIOS017",$msg,NUL,NULL,$dbx->str_error,$dbx->sql);
					}
					else $msg="OK";
				}
				else 
				{
					
					asignarActividadBeneficiario(1,$pbe_cod,$hitCod,$pacCod,NULL,$valor);
					$msg="OK";
					/*$dbx->insert("proyectobeneficiario_actividad");
					$dbx->add("pab_pac_cod",$pacCod);
					$dbx->add("pab_hit_cod",$hitCod);
					$dbx->add("pab_pbe_cod",$pbe_cod);
					$dbx->add("pab_val",$valor);
					if(!$dbx->insert())
					{
						$msg="No se pudo actualizar la actividad con valor $valor";
						logError("guardarActividadHitoBeneficiario","ERROR:BENEFICIARIOS018",$msg,NUL,NULL,$dbx->str_error,$dbx->sql);
					}
					else $msg="OK";*/
				}
			}
			else $msg="No se pued guardar la actividad con valor $valor";
			
		}
	}
	return $msg;
}
/****************************BENEFICIARIOS POR EVENTO ********************************/

$xajax->registerFunction ( "listaBeneficiariosEvento" );

function listaBeneficiariosEvento($newRange='',$newPage='',$order='',$typeOrder="2",$pco_cod) {
	$objResponse = new xajaxResponse ( );
	
	
	$pro_cod=$_SESSION["pro_cod"];
	if(isset($pco_cod) && $pco_cod!="")
		$_SESSION["pco_cod"]=$pco_cod;
	else $pco_cod=$_SESSION["pco_cod"];
	$_SESSION['eve_cod']=$pco_cod; //ggggg
	$datosProcesar=array(
			"pbe_cod"=>array("NOMBRECOLUMNA"=>"pbe_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Codigo PBE","ANCHO"=>"0%","MASCARA"=>""),
			"departamento"=>array("NOMBRECOLUMNA"=>"departamento","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Departamneto","ANCHO"=>"8%","MASCARA"=>""),
			"municipio"=>array("NOMBRECOLUMNA"=>"municipio","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Municipio","ANCHO"=>"8%","MASCARA"=>""),
			"comunidad"=>array("NOMBRECOLUMNA"=>"comunidad","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Comunidad","ANCHO"=>"8%","MASCARA"=>""),
			"ben_nom"=>array("NOMBRECOLUMNA"=>"ben_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Nombre","ANCHO"=>"8%","MASCARA"=>""),
			"ben_app"=>array("NOMBRECOLUMNA"=>"ben_app","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Ap.Paterno","ANCHO"=>"8%","MASCARA"=>""),
			"ben_apm"=>array("NOMBRECOLUMNA"=>"ben_apm","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Ap.Materno","ANCHO"=>"8%","MASCARA"=>""),
			"ben_doc"=>array("NOMBRECOLUMNA"=>"ben_doc","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"C.I.","ANCHO"=>"8%","MASCARA"=>""),
			"ben_tel"=>array("NOMBRECOLUMNA"=>"ben_tel","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Teléfono","ANCHO"=>"8%","MASCARA"=>""),
			"ben_cargo"=>array("NOMBRECOLUMNA"=>"ben_cargo","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Cargo","ANCHO"=>"8%","MASCARA"=>""),
			"ben_bet_cod"=>array("NOMBRECOLUMNA"=>"ben_bet_cod","TIPO"=>"select","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Tipo Beneficiario","ANCHO"=>"8%","MASCARA"=>"SELECT bet_cod,bet_nom FROM beneficiario_tipo order by bet_nom"),
			"ben_sex"=>array("NOMBRECOLUMNA"=>"ben_sex","TIPO"=>"select","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Sexo","ANCHO"=>"8%","MASCARA"=>"0:Femenino;1:Masculino")
			
		);

	$query = "SELECT 
	pb.pbe_cod,pb.pbe_ben_cod,
	b.ben_doc,b.ben_nom,b.ben_app,b.ben_apm,b.ben_fen,b.ben_bet_cod,b.ben_sex,b.ben_cargo,b.ben_tel
	, getDepartamento(pc.pco_dep_cod)as departamento, getMinicipio(pc.pco_mun_cod)as municipio, getComunidad(pc.pco_com_cod)as comunidad
	FROM `proyecto_beneficiario` pb ,beneficiario b, proyecto_comunidad pc
	WHERE pb.`pbe_pro_cod`=$pro_cod AND pb.pbe_ben_cod=b.ben_cod AND pb.pbe_eve_cod=$pco_cod AND pb.pbe_pco_cod=pc.pco_cod";
	
	$nombreCampoPrincipal="pbe_cod";
	$pressTR = FALSE;
	$divTarget="div_dialog_beneficiarios_bengrupal";
	$funcionDestino="xajax_listaBeneficiariosEvento";
	$functionOfChange="";
	$divOnChange="";
	$divDialog="div_dialog_msg";
	
	
	
	$botonEditar="xajax_edit_listaBeneficiarios( token,$pro_cod );";
	$botonEliminar="xajax_conf_eliminar_beneficiario( $pro_cod,token,$pco_cod,1 );";
	$botonAgregar="";//$botonAgregar="xajax_agregar_beneficiario_v2($pro_cod,token );";
	
	$codPermisoMostrar=69;
	$codPermisoAgregar=95;
	$codPermisoEditar=96;
	$codPermisoEliminar=97;
	
	
	$esZona=0;
	
	/*$range = getRangeComun($newRange);
	$page = getPageComun($newPage);*/
	$range = getRangeComun($newRange,"listabeneficiarios");
 	if(isset($newPage) && $newPage!="")
		$page = $newPage;
	else $page=1;
	
	
	
	
	transmisionDatosVerBeneficiarios($objResponse,$range,$page,$order,$typeOrder,$query,NULL,$datosProcesar,$nombreCampoPrincipal,$pressTR,
	$divTarget,$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,
	$codPermisoMostrar,$codPermisoAgregar,$codPermisoEditar,$codPermisoEliminar,$pro_cod,$esZona);
	
	return $objResponse;
}

/****************************BENEFICIARIOS POR COMUNIDAD********************************/

$xajax->registerFunction ( "listaBeneficiarios" );

function listaBeneficiarios($newRange='',$newPage='',$order='',$typeOrder="2",$pco_cod) {
	$objResponse = new xajaxResponse ( );
	
	
	$pro_cod=$_SESSION["pro_cod"];
	if(isset($pco_cod) && $pco_cod!="")
		$_SESSION["pco_cod"]=$pco_cod;
	else $pco_cod=$_SESSION["pco_cod"];
	
	$datosProcesar=array(
			"pbe_cod"=>array("NOMBRECOLUMNA"=>"pbe_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Codigo PBE","ANCHO"=>"0%","MASCARA"=>""),
			"departamento"=>array("NOMBRECOLUMNA"=>"departamento","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Departamneto","ANCHO"=>"8%","MASCARA"=>""),
			"municipio"=>array("NOMBRECOLUMNA"=>"municipio","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Municipio","ANCHO"=>"8%","MASCARA"=>""),
			"comunidad"=>array("NOMBRECOLUMNA"=>"comunidad","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Comunidad","ANCHO"=>"8%","MASCARA"=>""),
			"ben_nom"=>array("NOMBRECOLUMNA"=>"ben_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Nombre","ANCHO"=>"8%","MASCARA"=>""),
			"ben_app"=>array("NOMBRECOLUMNA"=>"ben_app","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Ap.Paterno","ANCHO"=>"8%","MASCARA"=>""),
			"ben_apm"=>array("NOMBRECOLUMNA"=>"ben_apm","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Ap.Materno","ANCHO"=>"8%","MASCARA"=>""),
			"ben_doc"=>array("NOMBRECOLUMNA"=>"ben_doc","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"C.I.","ANCHO"=>"8%","MASCARA"=>""),
			"ben_tel"=>array("NOMBRECOLUMNA"=>"ben_tel","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Teléfono","ANCHO"=>"5%","MASCARA"=>""),
			"ben_cargo"=>array("NOMBRECOLUMNA"=>"ben_cargo","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Cargo","ANCHO"=>"8%","MASCARA"=>""),
			"ben_bet_cod"=>array("NOMBRECOLUMNA"=>"ben_bet_cod","TIPO"=>"select","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Tipo Beneficiario","ANCHO"=>"5%","MASCARA"=>"SELECT bet_cod,bet_nom FROM beneficiario_tipo order by bet_nom"),
			"ben_sex"=>array("NOMBRECOLUMNA"=>"ben_sex","TIPO"=>"select","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Sexo","ANCHO"=>"5%","MASCARA"=>"0:Femenino;1:Masculino")
			
		);

	$query = "SELECT 
	pb.pbe_cod,pb.pbe_ben_cod,
	b.ben_doc,b.ben_nom,b.ben_app,b.ben_apm,b.ben_fen,b.ben_bet_cod,b.ben_sex,b.ben_cargo,b.ben_tel
	, getDepartamento(pc.pco_dep_cod)as departamento, getMinicipio(pc.pco_mun_cod)as municipio, getComunidad(pc.pco_com_cod)as comunidad
	FROM `proyecto_beneficiario` pb ,beneficiario b, proyecto_comunidad pc 
	WHERE pb.`pbe_pro_cod`=$pro_cod AND pb.pbe_ben_cod=b.ben_cod AND pb.pbe_pco_cod=$pco_cod AND pb.pbe_pco_cod=pc.pco_cod";
	
	$nombreCampoPrincipal="pbe_cod";
	$pressTR = FALSE;
	$divTarget="div_dialog_beneficiarios_bengrupal";
	$funcionDestino="xajax_listaBeneficiarios";
	$functionOfChange="";
	$divOnChange="";
	$divDialog="div_dialog_msg";
	
	
	
	$botonEditar="xajax_edit_listaBeneficiarios( token,$pro_cod );";
	$botonEliminar="xajax_conf_eliminar_beneficiario( $pro_cod,token,$pco_cod,1 );";
	$botonAgregar="";//$botonAgregar="xajax_agregar_beneficiario_v2($pro_cod,token );";
	
	$codPermisoMostrar=69;
	$codPermisoAgregar=95;
	$codPermisoEditar=96;
	$codPermisoEliminar=97;
	
	
	$esZona=0;
	
	/*$range = getRangeComun($newRange);
	$page = getPageComun($newPage);*/
	$range = getRangeComun($newRange,"listabeneficiarios");
 	if(isset($newPage) && $newPage!="")
		$page = $newPage;
	else $page=1;
	
	
	
	
	transmisionDatosVerBeneficiarios($objResponse,$range,$page,$order,$typeOrder,$query,NULL,$datosProcesar,$nombreCampoPrincipal,$pressTR,
	$divTarget,$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,
	$codPermisoMostrar,$codPermisoAgregar,$codPermisoEditar,$codPermisoEliminar,$pro_cod,$esZona);
	
	return $objResponse;
}

$xajax->registerFunction ( "edit_listaBeneficiarios" );

function edit_listaBeneficiarios($pbe_cod,$pro_cod,$esZona=0) {
	
	
	$objResponse = new xajaxResponse ( );
	$query= "SELECT pb.pbe_cod,pb.pbe_ben_cod,pb.pbe_dem_cod,pb.pbe_pco_cod,pb.pbe_pro_cod FROM proyecto_beneficiario pb 
	WHERE pb.pbe_pro_cod=$pro_cod AND pb.pbe_cod=$pbe_cod";
	$msgError="";
	$dbx=new MySQL();
	$pbe_ben_cod = "";
	$pbe_dem_cod = "";
	$pbe_pco_cod = "";
	
	$titulo = "Nuevo indicador para el proyecto";
	if (isset ( $pbe_cod ) && $pbe_cod != "")
	{
		if($dbx->get($query))
		{
			$pbe_cod = $dbx->field ( "pbe_cod" );
			$pbe_ben_cod = $dbx->field ( "pbe_ben_cod" );
			$pbe_dem_cod = $dbx->field ( "pbe_dem_cod" );
			$pbe_pco_cod = $dbx->field ( "pbe_pco_cod" );

			$titulo = "Editando indicadores del proyecto";
		}
		else{if($dbx->str_error!="")$msgError="La consulta SQL realizada tiene errores.";}
	}
	
	if($msgError=="")
	{
		$objResponse->call("xajax_agregar_beneficiario_v2($pro_cod,$pbe_pco_cod, $pbe_cod,$esZona) ");
	}
	else myAlertMSGComun($objResponse,$msgError);
	
	return $objResponse;
}

/*gggggggggggggggggg*/
function transmisionDatosEventoBeneficiario($objResponse,$range,$page,$order,$typeOrder,
$query,$newQuery,$datosProcesar,$nombreCampoPrincipal=NULL,$pressTR=NULL,
$divTarget=NULL,$divOnChange=NULL,
$funcionDestino=NULL,$functionOfChange=NULL,$divDialog=NULL,
$botonAgregar=NULL,$botonEditar=NULL,$botonEliminar=NULL,
$codPermisoMostrar=-1,$codPermisoAgregar=-1,$codPermisoEditar=-1,$codPermisoEliminar=-1,$pro_cod,$esZona=0,$tipoevento=0,$evento) 
{
	$my_return="";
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
			$formato[]=$valor["FORMATO"];
			$visibilidad[]=$valor["VISIBLE"];
			
		}
		$matrixExport=array();
		$dbx = new MySQL ( );
		$dby = new MySQL ( );
		$dbg = new MySQL ( );
		$actividades=array();
		$str_evento="";
		if ($tipoevento!=0) $str_evento=" and e.eve_evt_cod=".$tipoevento;
		else if ($evento!=0) $str_evento=" and e.eve_cod=".$evento;
		$queryActividad="SELECT e.eve_cod,e.eve_nom,eve_lug,eve_fei,eve_fef
						 FROM evento e
						 WHERE e.eve_pro_cod=$pro_cod $str_evento
						 ORDER BY e.eve_nom";
		$msg_actividades="";
		$listaeventos="";
		if($dby->query("$queryActividad"))
		{
			while($dby->get())
			{
				$actividades[]=array(
					"eve_cod"=>$dby->field("eve_cod"),
					"eve_nom"=>$dby->field("eve_nom")."(".$dby->field("eve_lug").") ".$dby->field("eve_fei")."/".$dby->field("eve_fef")
					);
			}
		}
		else{
			if($dby->str_error=="")
				$msg_actividades="No exiten eventos en el proyecto";
			else $msg_actividades="Error del sistema al tratar de obtener los eventos del proyecto";
		}
		
		$contActividad=0;
		$my_return.="<div style='text-align:left;'><div id=miventana style='height:100px;overflow-y:scroll;max-width:1000px'><table  width='100%' border='0' cellspacing='0' cellpadding='0' style='border:1px solid #d5d5d5;'>";
		$checklimpio='';
		foreach ($actividades as $index_act=>$valor_act)
		{
			$contActividad++;	
			$my_return.="<tr><td style='font-size:10px;padding-left:50px;' align='left' ><strong>E$contActividad:</strong> <a href='#' onclick=\"xajax_cargar_evento_beneficiario('','','',2,$pro_cod,'','-1',0,".$valor_act["eve_cod"].");\">".$valor_act["eve_nom"]."</a></td></tr>";
			$listaeventos.="<th onMouseOver=\"". get_my_tiptext(str_replace("'","`",$valor_act["eve_nom"]))."\">E$contActividad</th>";
			$checklimpio.="<td class='tdCenter'><input onclick='asignarevento(this,".$valor_act["eve_cod"].",(persona_id));' value='si' type='checkbox' id='chk".$valor_act["eve_cod"]."' ></td>";
		}
		$my_return.="</table></div></div>";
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
		
		///$query .= " ORDER BY $order $newType";
		$n = (($dbx->page - 1) * $dbx->page_size) + 1;
		
		
		$my_return.="<div style='width:95%'>";
		
		if($esZona=="1")
				$my_return .= getInputsSearchCollapsibleComun($funcionDestino,$nameColumns,$titulos,$filtros,$mascara,$formato,$query);
		if(isset($newQuery) && $newQuery!="")
		{
		///	$query=$newQuery." ORDER BY $order $newType";
		}
		//$my_return.=generarActividadesXbeneficiarios($dby,$pro_cod);
		
		$actividadesBeneficiario=getActividadesPorHito($pro_cod);
		
		
		if ($dbx->query (  $query )) {
		
			if(isset($newQuery) && $newQuery!="")
			{
				$newQuery=encode64Level($newQuery,6);
			}
			
			//$my_return .= getPaginateGRAL($funcionDestino, $dbx, $n+$range, $page, $range );
			$my_return .= "<form id=grabarlote action='' method=post>";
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
						$my_return .= "<span class='my_href' onClick=\"$funcionDestino($range,$page,'$value',1,'','$newQuery');\">";
						
						$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>".$titulos[$index]."</strong></td><td>$imgArrow</td></tr></table>";
						$my_return .= "</span>";
					} else {
						$my_return .= "<span class='my_href' onClick=\"$funcionDestino($range,$page,'$value',2,'','$newQuery');\">";
						
						$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>".$titulos[$index]."</strong></td><td>$imgArrow</td></tr></table>";
						$my_return .= "</span>";
					}
					$my_return .= "</th>\n";
					$rowMatrixExport["$index"]="$value";
				}
			}
			
			/*$respuesta=primeraparteHitosTabla($dby,$actividades,$pro_cod,$msg_actividades);
			$my_return.=$respuesta["MYRETURN"];*/
			$my_return.=$listaeventos;
			//$hitos=$respuesta["HITOS"];
//			$msg_hito_actividad=$listaeventos;
			
			
			
			
			if (check_access_opc ( $codPermisoAgregar) == TRUE && $botonAgregar!="") 
			{
				$botonAgregar = reemplazarTokenComun($botonAgregar , "''");
				$my_return .= "<th colspan='2' width='5%'>&nbsp;</th>\n";
			}
			
			$matrixExport[]=$rowMatrixExport;
			$my_return .= "</tr>\n";
			
			while ( $dbx->get () ) {
				
				$my_return .= "<tr onmouseover=\"mOver(this)\" onmouseout=\"mOut(this)\" onClick=\"mOverSelect(this);".($pressTR?" $functionOfChange(".$dbx->field ( "$nombreCampoPrincipal" ).")":"")."\">\n";
				$my_return .= "<td >" . $n ++ . "</td>";
				foreach ( $nameColumns as $index => $value ) {
					if(isset($visibilidad[$index])&& $visibilidad[$index])
					{
						
						if($mascara[$index]!=""){
							
							$valTemp=($dbx->field ( "$value" )==""?"&nbsp;":getValorMascaraComun($mascara[$index],$dbx->field ( "$value" )));
							
							$my_return .= "<td width='".$anchos[$index]."'>" .getFormatoColumna($valTemp,$formato[$index]) . "</td>\n";
						}
						else {
							$valTemp=($dbx->field ( "$value" )==""?"&nbsp;":$dbx->field ( "$value" ));
							$my_return .= "<td width='".$anchos[$index]."'>" . getFormatoColumna($valTemp,$formato[$index]) . "</td>\n";
						}
						$rowMatrixExport["$index"]="$value";
					}
				}
				
				
				
				//$my_return.=getTablaActividadesBeneficiario($dbx->field("pbe_cod"),$pro_cod,$actividadesBeneficiario,$objResponse);
				$chklimpioactual=$checklimpio;
				if ($dbg->query ("SELECT pbe_eve_cod FROM proyecto_beneficiario pb WHERE pbe_pro_cod=$pro_cod AND pbe_ben_cod=".$dbx->field("ben_cod"))) {
					while ( $dbg->get () ) {
						$algo="id='chk".$dbg->field ("pbe_eve_cod")."'";
						$chklimpioactual=str_replace($algo,$algo." checked",$chklimpioactual);
					}
					$chklimpioactual=str_replace("(persona_id)",$dbx->field("ben_cod"),$chklimpioactual);
				}
				$my_return.=$chklimpioactual;
				$codPrincipalTemp = $dbx->field ( $nombreCampoPrincipal );
				if (check_access_opc ( $codPermisoEditar) == TRUE) {
					$botonEditarTemp = reemplazarTokenComun($botonEditar , $codPrincipalTemp);
					$my_return .= "<td class='tdCenter'><a href='#' onclick=\"$botonEditarTemp\" ><img src='images/editar.gif' border='0' /></a></td>";
				}
				if (check_access_opc ( $codPermisoEliminar ) == TRUE) {
					$botonEliminarTemp = reemplazarTokenComun($botonEliminar,$codPrincipalTemp);
					$my_return .= "<td class='tdCenter'><a href='#' onclick=\"$botonEliminarTemp\"><img src='images/eliminar.gif' border='0' /></a></td>";
				}
				

				
				
				
				$my_return .= "</tr>\n";
				
				$matrixExport[]=$rowMatrixExport;
			}
			
			$my_return .= "</table></form>\n";
			$newQueryTemp=encode64Level($newQuery,6);
			$extra="'$order','$typeOrder',$pro_cod,'$newQuery'";
			$my_return .= getPaginateComun ($funcionDestino, $dbx, $n, $page, $range ,$extra);
		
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
			
				if (check_access_opc ( $codPermisoAgregar) == TRUE  && $botonAgregar!="") 
				{
					$botonAgregar = reemplazarTokenComun($botonAgregar , "''");
					$my_return .= "<th width='5%'><input onClick=\"$botonAgregar\" align='right' class='my_button' type='button' value='(+)Agregar' /></th>\n";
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
//		$my_return.="<div id='$divDialog' class='my-dialog'></div>";
		$my_return.="<div id='msg_dialog'></div>";
	
		$objResponse->clear ( $divTarget ,"innerHTML" );
		$objResponse->assign ( $divTarget, "innerHTML", $my_return );
		$objResponse->script("var CollapsiblePanel1 = new Spry.Widget.CollapsiblePanel('divInputsSearchReport', {contentIsOpen:false});");
		
		$objResponse->script("iniDatePicker('ben_fen')");
		$objResponse->script("iniDatePicker('beh_fin1')");
		$objResponse->script("iniDatePicker('beh_fin2')");
		//$objResponse->call("new Spry.Widget.CollapsiblePanel(\"divInputsSearchReport\")");
		
		
	}
	else
	{
		$objResponse->clear ( $divTarget ,"innerHTML" );
		$objResponse->assign ( $divTarget, "innerHTML", "No tiene permisos para visulizar esta secci&oacute;n" );
	}
	
}
/*gggggggggggggggggggggggg*/



function transmisionDatosVerBeneficiarios($objResponse,$range,$page,$order,$typeOrder,
$query,$newQuery,$datosProcesar,$nombreCampoPrincipal=NULL,$pressTR=NULL,
$divTarget=NULL,$divOnChange=NULL,
$funcionDestino=NULL,$functionOfChange=NULL,$divDialog=NULL,
$botonAgregar=NULL,$botonEditar=NULL,$botonEliminar=NULL,
$codPermisoMostrar=-1,$codPermisoAgregar=-1,$codPermisoEditar=-1,$codPermisoEliminar=-1,$pro_cod,$esZona=0) 
{
	$my_return="";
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
			$formato[]=$valor["FORMATO"];
			$visibilidad[]=$valor["VISIBLE"];
			
		}
		
	
	
	
		$matrixExport=array();
	
		$dbx = new MySQL ( );
		$dby = new MySQL ( );
		$dbg = new MySQL ( );
		
		
		$actividades=array();
		$queryActividad="SELECT p.pac_cod,l.lac_nom FROM proyectoactividad p,listaactividad l 
		WHERE p.pac_lac_cod=l.lac_cod AND p.pac_pro_cod=$pro_cod ORDER BY pac_cod";
		$msg_actividades="";
		if($dby->query("$queryActividad"))
		{
			while($dby->get())
			{
				$actividades[]=array("pac_cod"=>$dby->field("pac_cod"),"lac_nom"=>$dby->field("lac_nom"));
			}
		}
		else{
			if($dby->str_error=="")
				$msg_actividades="No se asignaron actividades al proyecto";
			else $msg_actividades="Error del sistema al tratar de obtener las acttividades del proyecto";
		}
		$contActividad=0;
		$my_return.="<table  width='100%' border='0' cellspacing='0' cellpadding='0' >";
		$my_return.="<tr>";
		foreach ($actividades as $index_act=>$valor_act)
		{
			$contActividad++;	
			$my_return.="<td style='font-size:10px;' align='center' ><strong>Act$contActividad:</strong> ".$valor_act["lac_nom"]."</td>";
		}
		$my_return.="</tr>";
		$my_return.="</table>";
		
		
		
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
		
		
		$my_return.="<div style='width:100%'>";
		
		if($esZona=="1")
				$my_return .= getInputsSearchCollapsibleComun($funcionDestino,$nameColumns,$titulos,$filtros,$mascara,$formato,$query);
		if(isset($newQuery) && $newQuery!="")
		{
			$query=$newQuery." ORDER BY $order $newType";
		}
		//$my_return.=generarActividadesXbeneficiarios($dby,$pro_cod);
		
		$actividadesBeneficiario=getActividadesPorHito($pro_cod);
		
		
		if ($dbx->query (  $query )) {
		
			if(isset($newQuery) && $newQuery!="")
			{
				$newQuery=encode64Level($newQuery,6);
			}
			
			//$my_return .= getPaginateGRAL($funcionDestino, $dbx, $n+$range, $page, $range );
			$my_return .= "<form id=grabarlote action='' method=post>";
			$my_return .= "<table id=tablaben class='table' width='100%' border='1' cellspacing='1' cellpadding='1'>\n";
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
						$my_return .= "<span class='my_href' onClick=\"$funcionDestino($range,$page,'$value',1,'','$newQuery');\">";
						
						$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>".$titulos[$index]."</strong></td><td>$imgArrow</td></tr></table>";
						$my_return .= "</span>";
					} else {
						$my_return .= "<span class='my_href' onClick=\"$funcionDestino($range,$page,'$value',2,'','$newQuery');\">";
						
						$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>".$titulos[$index]."</strong></td><td>$imgArrow</td></tr></table>";
						$my_return .= "</span>";
					}
					$my_return .= "</th>\n";
					$rowMatrixExport["$index"]="$value";
				}
			}
			
			$respuesta=primeraparteHitosTabla($dby,$actividades,$pro_cod,$msg_actividades);
			$my_return.=$respuesta["MYRETURN"];
			$hitos=$respuesta["HITOS"];
			$msg_hito_actividad=$respuesta["MSGHITOACTIVIDAD"];
			
			
			
			
			if (check_access_opc ( $codPermisoAgregar) == TRUE && $botonAgregar!="") 
			{
				$botonAgregar = reemplazarTokenComun($botonAgregar , "''");
				$my_return .= "<th colspan='2' width='5%'><input onClick=\"$botonAgregar\" align='right' class='my_button' type='button' value='(+)Agregar' /></th>\n";
			}
			
			$matrixExport[]=$rowMatrixExport;
			$my_return .= "</tr>\n";
			
			while ( $dbx->get () ) {
				
				$my_return .= "<tr onmouseover=\"mOver(this)\" onmouseout=\"mOut(this)\" onClick=\"mOverSelect(this);".($pressTR?" $functionOfChange(".$dbx->field ( "$nombreCampoPrincipal" ).")":"")."\">\n";
				$my_return .= "<td >" . $n ++ . "</td>";
				foreach ( $nameColumns as $index => $value ) {
					if(isset($visibilidad[$index])&& $visibilidad[$index])
					{
						
						if($mascara[$index]!=""){
							
							$valTemp=($dbx->field ( "$value" )==""?"&nbsp;":getValorMascaraComun($mascara[$index],$dbx->field ( "$value" )));
							
							$my_return .= "<td width='".$anchos[$index]."'>" .getFormatoColumna($valTemp,$formato[$index]) . "</td>\n";
						}
						else {
							$valTemp=($dbx->field ( "$value" )==""?"&nbsp;":$dbx->field ( "$value" ));
							$my_return .= "<td width='".$anchos[$index]."'>" . getFormatoColumna($valTemp,$formato[$index]) . "</td>\n";
						}
						$rowMatrixExport["$index"]="$value";
					}
				}
				
				
				
				$my_return.=getTablaActividadesBeneficiario($dbx->field("pbe_cod"),$pro_cod,$actividadesBeneficiario,$objResponse);
				
				$codPrincipalTemp = $dbx->field ( $nombreCampoPrincipal );
				if (check_access_opc ( $codPermisoEditar) == TRUE) {
					$botonEditarTemp = reemplazarTokenComun($botonEditar , $codPrincipalTemp);
					$my_return .= "<td class='tdCenter'><a href='#' onclick=\"$botonEditarTemp\" ><img src='images/editar.gif' border='0' /></a></td>";
				}
				if (check_access_opc ( $codPermisoEliminar ) == TRUE) {
					$botonEliminarTemp = reemplazarTokenComun($botonEliminar,$codPrincipalTemp);
					$my_return .= "<td class='tdCenter'><a href='#' onclick=\"$botonEliminarTemp\"><img src='images/eliminar.gif' border='0' /></a></td>";
				}
				

				
				
				
				$my_return .= "</tr>\n";
				
				$matrixExport[]=$rowMatrixExport;
			}


			/*ggggggggggggg*/
			if ($dbg->query ( "SELECT bet_cod,bet_nom FROM beneficiario_tipo" )) {
				$tipobeneficiario= "<select title='box' name='tipobeneficiario[]'>";
				$tipobeneficiario .= "<option selected='selected' value='-1'>Seleccione uno</option>";
				
				while ( $dbg->get () ) {
					$tipobeneficiario .= "<option $selected value='" . $dbg->field ( 'bet_cod' ) . "'>" . $dbg->field ( 'bet_nom' ) . "</option>";
				}
				
				$tipobeneficiario .= "</select>";
			
			} else
				$tipobeneficiario .= "<option selected='selected' value='-1'>...</option>";
				
			if ($dbg->query ( "SELECT pc.`pco_cod`, d.`dep_nom`,p.`prv_nom`,m.`mun_nom`,c.`com_nom`
						FROM proyecto_comunidad pc,departamento d,provincia p, municipio m, comunidad c
						WHERE pco_pro_cod=$pro_cod  AND pc.`pco_dep_cod`=d.`dep_cod` AND pc.`pco_prv_cod`=p.`prv_cod`
						AND pc.`pco_mun_cod`=m.`mun_cod` AND pc.`pco_com_cod`=c.`com_cod` ORDER BY c.`com_nom`" )) {
				$comunidad = "\n<select title='box' name='municipio[]' >\n";
				$comunidado = "<option selected='selected' value='-1'>Seleccione uno</option>";
				while ( $dbg->get () ) {
					$selected = "";
					$zonaEncontrada=strtoupper($dbg->field ('com_nom'));
					$comunidado .= "<option  value='" . $dbg->field ( 'pco_cod' ) . "'>" .truncarTexto($zonaEncontrada,40)  . "</option>";
				}
				
				$comunidad .= $comunidado."</select>\n";
			
			} else
				$comunidad .= "<option selected='selected' value='-1'>...</option>";
		
			for ($i=1;$i<=10;$i++){
				$my_return .= "<tr class='insertar'>";
				$my_return .= "<td>&nbsp;</td>";
				$my_return .= "<td>&nbsp;</td>";
				$my_return .= "<td>&nbsp;</td>";
				$my_return .= "<td>$comunidad</td>";
				$my_return .= "<td><input type=text name=nombre[]></td>";
				$my_return .= "<td><input type=text name=paterno[]></td>";
				$my_return .= "<td><input type=text name=materno[]></td>";
				$my_return .= "<td><input type=text name=ci[]></td>";
				$my_return .= "<td><input type=text name=telefono[]></td>";
				$my_return .= "<td><input type=text name=cargo[]></td>";
				$my_return .= "<td>$tipobeneficiario</td>";
				$my_return .= "<td><select name='sexo[]'><option value='0'>Femenino</option><option value='1'>Masculino</option></select></td>";
				$my_return .= "<td colspan=2>&nbsp;</td>";
				$my_return .= "<td><center><img onclick='borrarfila(this);' src='images/eliminar.gif' border='0'/></center></td>";
				$my_return .= "</tr>";
			}		
			/*ggggggggggggg*/
			$my_return .= "<tr class='insertar'><td colspan='".(count($nameColumns)+1)."'><center><button id=grabar type=button onclick='grabarlote();' name=grabar value=graber>Grabar Datos</button></center><td></tr>\n";
			$my_return .= "</table></form>\n";
			$my_return .= "Pegar los datos de excel y luego procesar <textarea  rows=1 cols=80  id=pegar name=pegar></textarea><button type=button onclick='pegar();'>Procesar</button><select id='str_comunidad' namde='str_comunidad' style='visibility:hidden;'>$comunidado</select>\n";
			$newQueryTemp=encode64Level($newQuery,6);
			$extra="'$order','$typeOrder',$pro_cod,'$newQuery'";
			$my_return .= getPaginateComun ($funcionDestino, $dbx, $n, $page, $range ,$extra);
		
		} else {
			if (isNotEmpty ( $dbx->str_error ))
				$my_return = 'ERROR DE CONSULTA<br>' . $dbx->str_error."<br>".$dbx->sql;
			else
			{
				$my_return .= "<form id=grabarlote action='' method=post>";
				$my_return .= "<table id=tablaben  class='table' width='100%' border='1' cellspacing='1' cellpadding='1'>\n";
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
			/*ggggggggggggg*/
				$my_return .= "<th>&nbsp;</th><th>&nbsp;</th><th>&nbsp;</th>\n";
			if ($dbg->query ( "SELECT bet_cod,bet_nom FROM beneficiario_tipo" )) {
				$tipobeneficiario= "<select title='box' name='tipobeneficiario[]'>";
				$tipobeneficiario .= "<option selected='selected' value='-1'>Seleccione uno</option>";
				
				while ( $dbg->get () ) {
					$tipobeneficiario .= "<option $selected value='" . $dbg->field ( 'bet_cod' ) . "'>" . $dbg->field ( 'bet_nom' ) . "</option>";
				}
				
				$tipobeneficiario .= "</select>";
			
			} else
				$tipobeneficiario .= "<option selected='selected' value='-1'>...</option>";
				
			if ($dbg->query ( "SELECT pc.`pco_cod`, d.`dep_nom`,p.`prv_nom`,m.`mun_nom`,c.`com_nom`
						FROM proyecto_comunidad pc,departamento d,provincia p, municipio m, comunidad c
						WHERE pco_pro_cod=$pro_cod  AND pc.`pco_dep_cod`=d.`dep_cod` AND pc.`pco_prv_cod`=p.`prv_cod`
						AND pc.`pco_mun_cod`=m.`mun_cod` AND pc.`pco_com_cod`=c.`com_cod` ORDER BY c.`com_nom`" )) {
				$comunidad = "\n<select title='box' name='municipio[]' >\n";
				$comunidado = "<option selected='selected' value='-1'>Seleccione uno</option>";
				while ( $dbg->get () ) {
					$selected = "";
					$zonaEncontrada=strtoupper($dbg->field ( 'com_nom' ) );
					$comunidado .= "<option  $selected value='" . $dbg->field ( 'pco_cod' ) . "'>" .truncarTexto($zonaEncontrada,40)  . "</option>";
				}
				
				$comunidad .= $comunidado."</select>\n";
			
			} else
				$comunidad .= "<option selected='selected' value='-1'>...</option>";
		
			for ($i=1;$i<=10;$i++){
				$my_return .= "<tr class='insertar'>";
				$my_return .= "<td>&nbsp;</td>";
				$my_return .= "<td>&nbsp;</td>";
				$my_return .= "<td>&nbsp;</td>";
				$my_return .= "<td>$comunidad</td>";
				$my_return .= "<td><input type=text name=nombre[]></td>";
				$my_return .= "<td><input type=text name=paterno[]></td>";
				$my_return .= "<td><input type=text name=materno[]></td>";
				$my_return .= "<td><input type=text name=ci[]></td>";
				$my_return .= "<td><input type=text name=telefono[]></td>";
				$my_return .= "<td><input type=text name=cargo[]></td>";
				$my_return .= "<td>$tipobeneficiario</td>";
				$my_return .= "<td><select name='sexo[]'><option value='0'>Femenino</option><option value='1'>Masculino</option></select></td>";
				$my_return .= "<td colspan=2>&nbsp;</td>";
				$my_return .= "<td><center><img onclick='borrarfila(this);' src='images/eliminar.gif' border='0'/></center></td>";
				$my_return .= "</tr>";
			}		
			/*ggggggggggggg*/
			
				if (check_access_opc ( $codPermisoAgregar) == TRUE  && $botonAgregar!="") 
				{
					$botonAgregar = reemplazarTokenComun($botonAgregar , "''");
					$my_return .= "<th width='5%'><input onClick=\"$botonAgregar\" align='right' class='my_button' type='button' value='(+)Agregar' /></th>\n";
				}
				$my_return .= "</tr>\n";
				$my_return .= "<tr class='insertar'><td colspan='".(count($nameColumns)+1)."'><center><button id=grabar type=button onclick='grabarlote();' name=grabar value=graber>Grabar Datos</button></center><td></tr>\n";
				$my_return .= "</table></form>\n";
				$my_return .= "Pegar los datos de excel y luego procesar <textarea  rows=1 cols=80  id=pegar name=pegar></textarea><button type=button onclick='pegar();'>Procesar</button><select id='str_comunidad' namde='str_comunidad' style='visibility:hidden;'>$comunidado</select>\n";
				
				//$my_return = 'CONSULTA VACIA';
			}
		}
		$my_return.="</div>";
		$my_return.="<br/>";
		$my_return.="<div id='$divOnChange' style='width:95%'></div>";
//		$my_return.="<div id='$divDialog' class='my-dialog'></div>";
		$my_return.="<div id='msg_dialog'></div>";
	
		$objResponse->clear ( $divTarget ,"innerHTML" );
		$objResponse->assign ( $divTarget, "innerHTML", $my_return );
		
		
		$objResponse->script("var CollapsiblePanel1 = new Spry.Widget.CollapsiblePanel('divInputsSearchReport', {contentIsOpen:false});");
		
		$objResponse->script("iniDatePicker('ben_fen')");
		$objResponse->script("iniDatePicker('beh_fin1')");
		$objResponse->script("iniDatePicker('beh_fin2')");
		//$objResponse->call("new Spry.Widget.CollapsiblePanel(\"divInputsSearchReport\")");
		
		
	}
	else
	{
		$objResponse->clear ( $divTarget ,"innerHTML" );
		$objResponse->assign ( $divTarget, "innerHTML", "No tiene permisos para visulizar esta secci&oacute;n" );
	}
	
}
function getTablaActividadesBeneficiario($pbe_cod,$pro_cod,$actividadesBen,$objResponse)
{
	$dbx=new MySQL();
	$hitos=array();
	$msg_error="";
	if($dbx->query("SELECT hit_cod FROM hito WHERE hit_pro_cod=$pro_cod ORDER BY hit_fec"))
	{
		while($dbx->get())
		{
			$hitos[]=$dbx->field("hit_cod");
		}
	}
	else if($dbx->str_error!="")
		$msg_error="Con errores";
	
	$es_editable_oferente="";
	
	
	$my_return="";
	if($msg_error=="")
	{
		if(count($actividadesBen)>0)
		{
			//foreach ($actividadesBen[$pbe_cod] as $pbe_cod=>$valor)
			//{
				
				foreach ($hitos as $index_hit=>$hit_cod)
				{
					$my_return.="<td>";
					$cont_act=0;
					foreach ($actividadesBen[$pbe_cod] as $pac_cod=>$valor_act)
					{
						$cont_act++;
						
					
						
					//	$my_return.="<td>$pac_cod  $hit_cod</td>";
						if(isset($actividadesBen[$pbe_cod][$pac_cod][$hit_cod]))
						{
							$indiceArreglo=$actividadesBen[$pbe_cod][$pac_cod][$hit_cod];
							$pab_cod=$indiceArreglo["pab_cod"];
							$pab_est=$indiceArreglo["pab_est"];
							$checked="";
							if($pab_est=="1")
								$checked=" checked ";
							
							$my_check="<label style='display:block;'><input name='hito' type='checkbox' id='".$pbe_cod."_".$hit_cod."_".$pac_cod."'  value='".$pab_cod."' 
							$checked  $es_editable_oferente class='check_beneficiario_actividad'
							onChange=\"checkBeneficiarioActividad($pbe_cod,$hit_cod,$pac_cod);\" />
							Act".$cont_act."</label>";
							$my_return.="$my_check <br>";
						}
						else $my_return.="NO";
					}
					$my_return.="</td>";
				}
			//}
			
			
			
		}
		else $my_return.="<td colspan='".count($hitos)."'>Sin actividades</td>";
	}
	else $my_return="Con errores";
	return $my_return;
}
function generarActividadesXbeneficiarios($dby,$pro_cod)
{

	$hitos=array();
	if($dby->query("SELECT hit_cod FROM hito WHERE hit_pro_cod=$pro_cod ORDER BY hit_fec"))
	{
		while($dby->get())
		{
			$hitos[]=$dby->field("hit_cod");
		}
	}
	$pacs=array();
	if($dby->query("SELECT pac_cod FROM proyectoactividad WHERE pac_pro_cod=$pro_cod "))
	{
		while($dby->get())
		{
			$pacs[]=$dby->field("pac_cod");
		}
	}
	
	$benes=array();
	if($dby->query("SELECT pbe_cod FROM proyecto_beneficiario WHERE pbe_pro_cod=$pro_cod "))
	{
		while($dby->get())
		{
			$benes[]=$dby->field("pbe_cod");
		}
	}

		foreach ($benes as $index_ben=>$pbe_cod)
		{
			foreach ($pacs as $index_pac=>$pac_cod)
			{
			
				foreach($hitos as $index_hit=>$hit_cod)
				{
					$queryHitoSimple="SELECT ba.pab_cod FROM proyectobeneficiario_actividad ba 
					WHERE ba.pab_pbe_cod=$pbe_cod AND ba.pab_hit_cod=$hit_cod AND ba.pab_pac_cod=$pac_cod";
			
						if(!$dby->get($queryHitoSimple))
						{
							$dby->insert("proyectobeneficiario_actividad");
							$dby->add("pab_pbe_cod",$pbe_cod);
							$dby->add("pab_hit_cod",$hit_cod);
							$dby->add("pab_pac_cod",$pac_cod);
							if(!$dby->insert())
								logError("","NOOOO",$dby->str_error);
							
						}
						
						
					
				}
			}

		
		}
	

	return "<td>ok</td>";
}
function generarActividadesXbeneficiarios_v2($dby,$pro_cod,$pac_cod)
{
	$respuesta=TRUE;
	if($dby->query("SELECT h.hit_cod,insertarProyectoActividades($pro_cod,h.hit_cod,$pac_cod)AS respuesta FROM hito h WHERE h.hit_pro_cod=$pro_cod ORDER BY h.hit_fec"))
	{
		while($dby->get())
		{
			$respuesta=$dby->field("respuesta");
			if($respuesta!="1")
			{
				logError("generarActividadesXbeneficiarios_v2","ERROR:BENEFICIARIOS020","No se pudo activar un hito en una actividad para los beneficiarios pro_cod=$pro_cod",NULL,NULL,$dby->str_error,$dby->sql);
				$respuesta=$respuesta&&FALSE;
			}
		}
	}
	return $respuesta;
}
function getActividadesPorHito($pro_cod)
{
	$dbx=new MySQL();
	$actividades=array();
	$query="SELECT ba.pab_cod,ba.`pab_pbe_cod`,ba.`pab_pac_cod`,ba.`pab_hit_cod`,ba.`pab_est` FROM proyectobeneficiario_actividad ba  	,hito h	
	WHERE h.hit_cod=ba.`pab_hit_cod` AND h.`hit_pro_cod`=$pro_cod ORDER BY pab_pbe_cod asc,pab_pac_cod ASC,pab_hit_cod ASC ";
	if($dbx->query("$query"))
	{
		while ($dbx->get())
		{
			if(!isset($actividades[$dbx->field("pab_pbe_cod")]))
				$actividades[$dbx->field("pab_pbe_cod")]=array();
			$actividades[$dbx->field("pab_pbe_cod")][$dbx->field("pab_pac_cod")][$dbx->field("pab_hit_cod")]=array("pab_cod"=>$dbx->field("pab_cod"),"pab_est"=>$dbx->field("pab_est"));
		}
	}
	return $actividades;
}

/*********************Eliminar beneficiario****************************/

$xajax->registerFunction ( "conf_eliminar_beneficiario" );

function conf_eliminar_beneficiario($pro_cod, $pbe_cod,$pco_cod,$esZona=0) {
	
	$objResponse = new xajaxResponse ( );
	
	
	$dbx = new MySql ( );
	$ben_cod=$dbx->getval("pbe_ben_cod","SELECT pbe_ben_cod FROM proyecto_beneficiario WHERE pbe_cod=$pbe_cod");
	
	if(isset($pro_cod) && isset($pbe_cod) && isset($ben_cod))
	{
	
		$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea Eliminar al contacto?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_eliminar_beneficiario($pro_cod,$pbe_cod,$ben_cod,$esZona".($pco_cod!=""?",$pco_cod":"").")\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	}
	else $objResponse->alert("no se puede borrar los datos debido a un problema interno,\n comuniquese con el administrador del sistema porfavor.");
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_beneficiario" );

function del_eliminar_beneficiario($pro_cod, $pbe_cod, $ben_cod,$esZona=0,$pco_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	//$val_del_0 = $dbx->delete ( "beneficiario_historial", "beh_pbe_cod=$pbe_cod" );
	//$val_del_1 = $dbx->delete ( "proyecto_beneficios_beneficiario", "pbb_pbe_cod=$pbe_cod" );
	$val_del_1 = $dbx->delete ( "proyecto_beneficiario", "pbe_cod=$pbe_cod" );
	$val_del_2 = $dbx->delete ( "beneficiario", "ben_cod=$ben_cod" );
	//$val_del_4 = $dbx->delete ( "proyectobeneficiario_actividad", "pab_pbe_cod=$pbe_cod" );
	
	if (! ($val_del_1 && $val_del_2 )) {
		
		$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR AL BENEFICIARIO:" ) );
	
	} else {
		/*OK Y EN ORDEN*/
		
		if(isset($esZona) && $esZona==1)
			$objResponse->call ( "xajax_listaBeneficiarios('','','',2," . $pco_cod . ")" );
		else $objResponse->call ( "xajax_lista_beneficiarios_gral('','','',2)" );
	
	}
	
	return $objResponse;

}

function getArrayActividades($dbx,$pro_cod)
{
	$actividades=array();
	$queryActividad="SELECT p.pac_cod,l.lac_nom FROM proyectoactividad p,listaactividad l 
	WHERE p.pac_lac_cod=l.lac_cod AND p.pac_pro_cod=$pro_cod";
	if($dbx->query("$queryActividad"))
	{
		while($dbx->get())
		{
			$actividades[]=array("pac_cod"=>$dbx->field("pac_cod"),"lac_nom"=>$dbx->field("lac_nom"));
		}
	}
	return $actividades;
	
}
function getArrayHitos($dbx,$pro_cod)
{
	$hitos=array();
	$hitosQuery="SELECT hit_cod,hit_fec FROM hito WHERE hit_pro_cod=$pro_cod ORDER BY hit_fec";
	if($dbx->query($hitosQuery))
	{
		while($dbx->get())
			$hitos[]=array("hit_cod"=>$dbx->field("hit_cod"),"hit_fec"=>$dbx->field("hit_fec"));
	}
	return $hitos;
	
}
function primeraparteHitosTabla($dby,$actividades,$pro_cod,$msg_actividades)
{
	$my_return="";
	$msg_hito="";
	$hitos=array();
	$hitosQuery="SELECT hit_cod,hit_fec FROM hito WHERE hit_pro_cod=$pro_cod ORDER BY hit_fec";
	if($dby->query($hitosQuery))
	{
		while($dby->get())
			$hitos[]=array("hit_cod"=>$dby->field("hit_cod"),"hit_fec"=>$dby->field("hit_fec"));
	}
	else{
		if($dby->str_error=="")
			$msg_hito.="SIN<br>HITOS";
		else $msg_hito.="ERRORES<br>de SISTEMA";
	}
	$contHitos=0;
	foreach($hitos as $index=>$valor)
	{
		$contHitos++;
		$my_return .= "<th>";
		$my_return .= "H$contHitos";
		$my_return .= "</th>\n";
	}
	$msg_hito_actividad="";
	if(count($hitos)==0)
		$msg_hito_actividad.="$msg_hito";
	if(count($actividades)==0)
		$msg_hito_actividad.="$msg_actividades $queryActividad";
	if($msg_hito_actividad!="")
		$my_return.="<th>$msg_hito_actividad</th>";
	return array("MYRETURN"=>$my_return,"HITOS"=>$hitos,"MSGHITOACTIVIDAD"=>$msg_hito_actividad);
			
}


function getBooleanPermiteGrupoHitosAct($dbx,$pro_cod,$nivel_hit_cod)
{
	$grupo_nom = getGrupoUsuario ();
		
	$uso_cod = $dbx->getval ( "uso_cod", "SELECT pr.uso_cod FROM proyecto_responsables pr 
								WHERE  pr.uso_pro_cod=$pro_cod" );
	$estado_oferente = $dbx->getval ( "pre_est", "SELECT prh.pre_est FROM proyecto_responsables_hitos prh
									WHERE prh.pre_hit_cod=$nivel_hit_cod AND prh.pre_uso_cod=$uso_cod" );
	
	
	$es_editable_oferente = "disabled";
	if ((($grupo_nom == 'Oferente' /*|| $grupo_nom == 'Coordinador'*/) && $estado_oferente == "0") || $grupo_nom == 'Configuración') {
		$es_editable_oferente = "";
	
	}
	return $es_editable_oferente;
}


/**
 * 
 * valor =0 => eliminar el valor asignado al pab_val, 1=asignar un valor pab_val
*/
$xajax->registerFunction ( "asignarActividadBeneficiario" );

function asignarActividadBeneficiario($valor,$pbeCod,$hitCod,$pacCod,$pab_cod=NULL,$pab_val=NULL,$pab_est="0")
{
	$id=$pbeCod."_".$hitCod."_".$pacCod;
	$objResponse = new xajaxResponse ( );
	if(isset($pbeCod) && isset($hitCod) && isset($pacCod))
	{
		$dbx=new MySQL();
		if($valor==3)
		{
			$dbx->update("proyectobeneficiario_actividad","pab_cod=$pab_cod");
			$dbx->edit("pab_est","1");
			$dbx->edit("pab_val","NULL");
			$dbx->edit("pab_obs","NULL");
			
			if(!$dbx->update())
			{
				$objResponse->call("activateDesactivateActividadBeneficiario(0,$pbeCod,$hitCod,$pacCod)");
				//$objResponse->script("$('#$id').val('')");
				$msg="No se pudo actualizar el estado de esta actividad.\nComuniquese con el administrador del sistema.\n";
				logError("asignarActividadBeneficiario","ERROR:BENEFICIARIOS011",$msg,NULL,$objResponse,$dbx->str_error,$dbx->sql);
				
			}
		}
		else
		{
		if($valor==1)
		{
			
			$dbx->insert("proyectobeneficiario_actividad");
			$dbx->add("pab_pbe_cod",$pbeCod);
			$dbx->add("pab_hit_cod",$hitCod);
			$dbx->add("pab_pac_cod",$pacCod);
			
			if(isset($pab_val) && $pab_val!="")
			{
				$dbx->add("pab_val",$pab_val);
				
			}
			$dbx->add("pab_est","0");
			
			if(!$dbx->insert())
			{
				/////$objResponse->call("activateDesactivateActividadBeneficiario(0,$pbeCod,$hitCod,$pacCod)");
				//$objResponse->script("$('#$id').val('')");
				$msg="No se pudo actualizar el estado de esta actividad.\nComuniquese con el administrador del sistema.\n";
				logError("asignarActividadBeneficiario","ERROR:BENEFICIARIOS011",$msg,NULL,$objResponse,$dbx->str_error,$dbx->sql);
				
			}
			else {
				//$pab_cod=mysql_insert_id();
				//$objResponse->script("$('#$id').val('$pab_cod')");
			}
		}
		else
		{
			
			$dbx->update("proyectobeneficiario_actividad","pab_cod=$pab_cod");
			$dbx->edit("pab_val","NULL");
			$dbx->edit("pab_obs","NULL");
			$dbx->edit("pab_est","0");
			if(!$dbx->update())
			{
				$objResponse->call("activateDesactivateActividadBeneficiario(1,$pbeCod,$hitCod,$pacCod)");
				$msg="No se pudo actualizar el estado de esta actividad.\nComuniquese con el administrador del sistema.\n";
				logError("asignarActividadBeneficiario","ERROR:BENEFICIARIOS011",$msg,NULL,$objResponse,$dbx->str_error,$dbx->sql);
			}
			//else $objResponse->script("$('#$id').val('')");
		}
		}
		
		
	}
	else $objResponse->alert("Ocurrieron errores internos\n por favor comuniquese con el administrador del sistema");
	return $objResponse;
}

function getTablaActiviadesBeneficiario($dbx,$pro_cod,$pbe_cod,$arrayActiviades,$arrayHitos)
{
	$my_actividades="";
	$my_actividades.="<table  border='0' cellspacing='0' cellpadding='0'>";
	$my_actividades.="<tr>";
	$contHito=0;
	foreach ($arrayHitos as $indexhito=>$valorhito)
	{
		$contHito++;
		$my_actividades.="<th  style='width:45px;'>H$contHito</th>";
	}
	$my_actividades.="</tr>";
	
	foreach ($arrayActiviades as $indexact=>$valoract)
	{
		$my_actividades.="<tr>";
		$my_actividades.="<td colspan='".count($arrayHitos)."'>".$valoract["lac_nom"]."</td>";
		$my_actividades.="</tr>";
		$my_actividades.="<tr>";
		$pacCod=$valoract["pac_cod"];
		foreach ($arrayHitos as $indexhito=>$valorhito)
		{
			$hitCod=$valorhito["hit_cod"];
			$queryHitoSimple="SELECT ba.pab_cod,ba.pab_val FROM proyectobeneficiario_actividad ba 
			WHERE ba.pab_pbe_cod=$pbe_cod AND ba.pab_hit_cod=$hitCod AND ba.pab_pac_cod=$pacCod";
			$pab_cod=$pab_val="";
			$es_editable_oferente=getBooleanPermiteGrupoHitosAct($dbx,$pro_cod,$hitCod);
			if($dbx->get($queryHitoSimple))
			{
				$pab_cod=$dbx->field("pab_cod");
				$pab_val=$dbx->field("pab_val");
				
			}
			$my_actividades.="<td><input type='text' name='acthito_".$hitCod."_".$pacCod."' $es_editable_oferente class='field_atividad_hito' 
			value='$pab_val'></td>";
			
		}
		$my_actividades.="</tr>";
	}
	
	$my_actividades.="</table>";
	return $my_actividades;
}




$xajax->registerFunction ( "lista_beneficiarios_gral" );


function lista_beneficiarios_gral($newRange='',$newPage='',$order='',$typeOrder="2",$pro_cod,$newQuery=NULL) {
	
	if(!isset($newQuery))
		$new_Query=NULL;
	else {
		$new_Query=$newQuery;
	}
	
	
	
	if(isset($pro_cod) && $pro_cod!="")
		$_SESSION["pro_cod"]=$pro_cod;
	else $pro_cod=$_SESSION["pro_cod"];
	$objResponse = new xajaxResponse ( );
	
	
	$datosProcesar=array(
			"pbe_cod"=>array("NOMBRECOLUMNA"=>"pbe_cod","TIPO"=>"hidden","FORMATO"=>"normal","VISIBLE"=>FALSE,"TITULO"=>"Codigo PBE","ANCHO"=>"0%","MASCARA"=>""),
			"pco_dep_cod"=>array("NOMBRECOLUMNA"=>"pco_dep_cod","TIPO"=>"select","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Departamento","ANCHO"=>"8%","MASCARA"=>"SELECT d.dep_cod,d.dep_nom FROM proyecto_comunidad pc,departamento d WHERE pc.pco_dep_cod=d.dep_cod AND pc.pco_pro_cod=$pro_cod GROUP BY d.`dep_cod`"),
			"pco_mun_cod"=>array("NOMBRECOLUMNA"=>"pco_mun_cod","TIPO"=>"select","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Municipio","ANCHO"=>"8%","MASCARA"=>"SELECT m.mun_cod,m.mun_nom FROM proyecto_comunidad pc,municipio m WHERE pc.pco_mun_cod=m.mun_cod AND pc.pco_pro_cod=$pro_cod GROUP BY m.`mun_cod`"),
			"pco_com_cod"=>array("NOMBRECOLUMNA"=>"pco_com_cod","TIPO"=>"select","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Comunidad","ANCHO"=>"8%","MASCARA"=>"SELECT c.com_cod,c.com_nom FROM proyecto_comunidad pc,comunidad c WHERE pc.pco_com_cod=c.com_cod AND pc.pco_pro_cod=$pro_cod GROUP BY c.`com_cod`"),
			"ben_nom"=>array("NOMBRECOLUMNA"=>"ben_nom","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Nombre","ANCHO"=>"8%","MASCARA"=>""),
			"ben_app"=>array("NOMBRECOLUMNA"=>"ben_app","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Ap.Paterno","ANCHO"=>"10%","MASCARA"=>""),
			"ben_apm"=>array("NOMBRECOLUMNA"=>"ben_apm","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"Ap.Materno","ANCHO"=>"8%","MASCARA"=>""),
			"ben_doc"=>array("NOMBRECOLUMNA"=>"ben_doc","TIPO"=>"normal","FORMATO"=>"normal","VISIBLE"=>TRUE,"TITULO"=>"C.I.","ANCHO"=>"7%","MASCARA"=>""),
			"ben_fen"=>array("NOMBRECOLUMNA"=>"ben_fen","TIPO"=>"fecha","FORMATO"=>"fecha","VISIBLE"=>TRUE,"TITULO"=>"Fec.Nacimiento","ANCHO"=>"8%","MASCARA"=>""),
			"ben_bet_cod"=>array("NOMBRECOLUMNA"=>"ben_bet_cod","TIPO"=>"select","FORMATO"=>"normal_numero","VISIBLE"=>TRUE,"TITULO"=>"Tipo Beneficiario","ANCHO"=>"10%","MASCARA"=>"SELECT bet_cod,bet_nom FROM beneficiario_tipo order by bet_nom"),
			"ben_sex"=>array("NOMBRECOLUMNA"=>"ben_sex","TIPO"=>"select","FORMATO"=>"normal_numero","VISIBLE"=>TRUE,"TITULO"=>"Sexo","ANCHO"=>"10%","MASCARA"=>"0:Femenino;1:Masculino"),
			"beh_fin1"=>array("NOMBRECOLUMNA"=>"beh_fin1","TIPO"=>"fecha","FORMATO"=>"fecha","VISIBLE"=>FALSE,"TITULO"=>"FechaIngreso desde","ANCHO"=>"10%","MASCARA"=>""),
			"beh_fin2"=>array("NOMBRECOLUMNA"=>"beh_fin2","TIPO"=>"fecha","FORMATO"=>"fecha","VISIBLE"=>FALSE,"TITULO"=>"FechaIngreso hasta","ANCHO"=>"10%","MASCARA"=>"")
		);

	if(isset($new_Query) && $new_Query!=""){
		$new_Query=decode64Level($new_Query,6);
		
	}
	$query = "SELECT pb.`pbe_pro_cod`,
	pb.pbe_cod,pb.pbe_ben_cod,
	b.ben_doc,b.ben_nom,b.ben_app,b.ben_apm,b.ben_fen,b.ben_bet_cod,b.ben_sex
	, pc.pco_dep_cod, pc.pco_mun_cod, pc.pco_com_cod
	FROM `proyecto_beneficiario` pb ,beneficiario b ,proyecto_comunidad pc
	WHERE pb.`pbe_pro_cod`=$pro_cod AND pb.pbe_ben_cod=b.ben_cod AND pb.pbe_pco_cod=pc.pco_cod";
	
	
	$nombreCampoPrincipal="pbe_cod";
	$pressTR = FALSE;
	$divTarget="divBeneficiarios";
	$funcionDestino="xajax_lista_beneficiarios_gral";
	$functionOfChange="";
	$divOnChange="";
	$divDialog="div_dialog_msg";
	
	
	
	
	$botonEditar="xajax_edit_listaBeneficiarios( token,$pro_cod ,1);";
	$botonEliminar="xajax_conf_eliminar_beneficiario( $pro_cod,token,'',0 );";
	$botonAgregar="xajax_agregar_beneficiario_v2($pro_cod,token,-1,1 );";
	
	$codPermisoMostrar=69;
	$codPermisoAgregar=95;
	$codPermisoEditar=96;
	$codPermisoEliminar=97;
	
	$esZona=1;
	
	/*$range = getRangeComun($newRange);
	$page = getPageComun($newPage);*/
	$range = getRangeComun($newRange,"listabeneficiariosgral");
 	if(isset($newPage) && $newPage!="")
		$page = $newPage;
	else $page=1;
	
	
	transmisionDatosVerBeneficiarios($objResponse,$range,$page,$order,$typeOrder,$query,$new_Query,$datosProcesar,$nombreCampoPrincipal,$pressTR,
	$divTarget,$divOnChange,$funcionDestino,$functionOfChange,
	$divDialog,$botonAgregar,$botonEditar,$botonEliminar,
	$codPermisoMostrar,$codPermisoAgregar,$codPermisoEditar,$codPermisoEliminar,$pro_cod,$esZona);
	
	return $objResponse;
}

/**********************LOAD PROVINCIA MUNICIPIO COMUNIDAD ---EDIT**************************/
$xajax->registerFunction ( "load_provincia_proy_con_edit" );

function load_provincia_proy_con_edit($dep_cod, $prv_cod, $mun_cod, $com_cod, $prv_cod_txt, $prv_mun_txt, $prv_com_txt) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT prv_cod,prv_nom FROM provincia WHERE prv_dep_cod='$dep_cod'" )) {
		$my_return .= "\n<select title='box' name='$prv_cod_txt' onChange=\"javascript:xajax_load_municipio_proy(this.value,'$prv_cod_txt','$prv_mun_txt','$prv_com_txt');\" >\n";
		$my_return .= "<option value='-1'>Seleccione uno</option>";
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
$xajax->registerFunction ( "load_municipio_proy_con_edit" );

function load_municipio_proy_con_edit($dep_cod, $prv_cod, $mun_cod, $com_cod, $mun_cod_txt, $com_txt) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT mun_cod,mun_nom FROM municipio WHERE mun_prv_cod='$prv_cod'" )) {
		$my_return .= "\n<select title='box' name='$mun_cod_txt' onChange=\"javascript:xajax_load_comunidad_proy(this.value,'$prv_txt','$mun_cod_txt','$com_txt');\">\n";
		$my_return .= "<option value='-1'>Seleccione uno</option>";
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
$xajax->registerFunction ( "load_comunidad_proy_con_edit" );

function load_comunidad_proy_con_edit($dep_cod, $prv_cod, $mun_cod, $com_cod, $com_cod_txt) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	if ($dbx->query ( "SELECT com_cod,com_nom,com_cor FROM comunidad WHERE com_mun_cod='$mun_cod' ORDER BY com_nom ASC" )) {
		$my_return .= "\n<select title='box' name='$com_cod_txt' >\n";
		$my_return .= "<option value='-1'>Seleccione uno</option>";
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $com_cod ) && $com_cod == $dbx->field ( 'com_cod' ))
				$selected = "selected='selected'";
			
			$com_cor=$dbx->field ( 'com_cor' );
			if(!isset($com_cor))
				$com_cor="";
			$my_return .= "<option $selected value='" . $dbx->field ( 'com_cod' ) . "'>" . $dbx->field ( 'com_nom' ). "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else {
		
		$my_return .= "No se encontraron Comunidades";
	
	}
	
	$objResponse->assign ( "divcomunidad_proy", "innerHTML", $my_return );
	
	return $objResponse;

}
/********************************LOAD PROVINCIA MUNICIPIO COMUNIDAD -- nuevo************************************/

$xajax->registerFunction ( "load_provincia_proy" );

function load_provincia_proy($cod_dep, $prv_cod_txt, $prv_mun_txt, $prv_com_txt) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT prv_cod,prv_nom FROM provincia WHERE prv_dep_cod=$cod_dep" )) {
		$my_return .= "\n<select title='box' name='$prv_cod_txt' onChange=\"javascript:xajax_load_municipio_proy(this.value,'$prv_cod_txt','$prv_mun_txt','$prv_com_txt');\">\n";
		$my_return .= "<option value='-1'>Seleccione uno</option>";
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'prv_cod' ) . "'>" . $dbx->field ( 'prv_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else {
		
		$my_return .= "No se encontraron Provincias";
	
	}
	
	$objResponse->assign ( "divprovincia_proy", "innerHTML", $my_return );
	
	$objResponse->assign ( "divmunicipio_proy", "innerHTML", "&nbsp;" );
	
	$objResponse->assign ( "divcomunidad_proy", "innerHTML", "&nbsp;" );
	
	return $objResponse;

}

$xajax->registerFunction ( "load_municipio_proy" );

function load_municipio_proy($cod_prv, $prv_cod_txt, $prv_mun_txt, $prv_com_txt) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT mun_cod,mun_nom FROM municipio WHERE mun_prv_cod='$cod_prv'" )) {
		$my_return .= "\n<select title='box' name='$prv_mun_txt' onChange=\"javascript:xajax_load_comunidad_proy(this.value,'$prv_cod_txt','$prv_mun_txt','$prv_com_txt');\">\n";
		$my_return .= "<option value='-1'>Seleccione uno</option>";
		while ( $dbx->get () ) {
			
			$my_return .= "<option value='" . $dbx->field ( 'mun_cod' ) . "'>" . $dbx->field ( 'mun_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else {
		
		$my_return .= "No se encontraron Municipios";
	
	}
	
	$objResponse->assign ( "divmunicipio_proy", "innerHTML", $my_return );
	
	$objResponse->assign ( "divcomunidad_proy", "innerHTML", "&nbsp;" );
	
	return $objResponse;

}
$xajax->registerFunction ( "load_comunidad_proy" );

function load_comunidad_proy($cod_mun, $prv_cod_txt, $prv_mun_txt, $prv_com_txt) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT com_cod,com_nom,com_cor FROM comunidad WHERE com_mun_cod='$cod_mun' ORDER BY com_nom ASC" )) {
		$my_return .= "\n<select title='box' name='$prv_com_txt' >\n";
		$my_return .= "<option value='-1'>Seleccione uno</option>";
		while ( $dbx->get () ) {
			$com_cor=$dbx->field ( 'com_cor' );
			if(!isset($com_cor))
				$com_cor="";
			$my_return .= "<option value='" . $dbx->field ( 'com_cod' ) . "'>" .  $dbx->field ( 'com_nom' ) ."</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else {
		
		$my_return .= "No se encontraron Comunidades";
	
	}
	
	$objResponse->assign ( "divcomunidad_proy", "innerHTML", $my_return );
	
	return $objResponse;

}

/**********************************************************************************************************/
/***********************************CICLO DE INGRESOS Y EGRESOS UN BENEFICIARIO**************************************************/

$xajax->registerFunction ( "validar_ciclo_beneficiario" );

function validar_ciclo_beneficiario($pro_cod, $pbe_cod, $fecha1, $beh_obs_ing, $fecha2, $beh_obs_egr, $es_nuevo = FALSE) 

{
	$objResponse = new xajaxResponse ( );
	
	validar_ciclo_beneficiario_njs ( $objResponse, $pro_cod, $pbe_cod, $fecha1, $beh_obs_ing, $fecha2, $beh_obs_egr, $es_nuevo );
	
	return $objResponse;
}
function habilitarInputFechas($objResponse, $se_activa) {
	if ($se_activa) {
		
		$objResponse->assign ( 'feg_day_his', 'disabled', 'disabled' );
		$objResponse->assign ( 'feg_year_his', 'disabled', 'disabled' );
		$objResponse->assign ( 'feg_month_his', 'disabled', 'disabled' );
		$objResponse->assign ( 'beh_obs_egr', 'disabled', 'disabled' );
		
		$objResponse->assign ( 'fin_day_his', 'disabled', '' );
		$objResponse->assign ( 'fin_year_his', 'disabled', '' );
		$objResponse->assign ( 'fin_month_his', 'disabled', '' );
		$objResponse->assign ( 'beh_obs_ing', 'disabled', '' );
	
	} else {
		
		$objResponse->assign ( 'feg_day_his', 'disabled', '' );
		$objResponse->assign ( 'feg_year_his', 'disabled', '' );
		$objResponse->assign ( 'feg_month_his', 'disabled', '' );
		$objResponse->assign ( 'beh_obs_egr', 'disabled', '' );
		
		$objResponse->assign ( 'fin_day_his', 'disabled', 'disabled' );
		$objResponse->assign ( 'fin_year_his', 'disabled', 'disabled' );
		$objResponse->assign ( 'fin_month_his', 'disabled', 'disabled' );
		$objResponse->assign ( 'beh_obs_ing', 'disabled', 'disabled' );
	}
}
function validar_ciclo_beneficiario_njs($objResponse, $pro_cod, $pbe_cod, $fecha1, $beh_obs_ing, $fecha2, $beh_obs_egr, $es_nuevo = FALSE)
{
	//$fecha1="$fin_year_his-$fin_month_his-$fin_day_his";
	//$fecha2="$feg_year_his-$feg_month_his-$feg_day_his";
	//$objResponse->alert("TTT:   $pro_cod,$pbe_cod,$fecha1,$beh_obs_ing,$fecha2,$beh_obs_egr,$es_nuevo");
	$msg_error = "";
	$dbx = new MySql ( );
	if (! $dbx->get ( "SELECT * FROM beneficiario_historial WHERE beh_pbe_cod=$pbe_cod ORDER BY beh_cod DESC LIMIT 1" )) {
		if (validarFecha ( $fecha1 )) {
			if (esFechaMayorQProyecto ( $fecha1, $pro_cod )) {
				if (insertaHistorialBeneficiario ( $objResponse, $pbe_cod, $fecha1, $beh_obs_ing )) {
					habilitarInputFechas ( $objResponse, FALSE );
					$ocultar = TRUE;
				
				}
			
			} else
				$msg_error .= "- La fecha de INGRESO tiene que ser mayor que la fecha de inicio del proyecto.\n";
		} else
			$msg_error .= "- Fecha de INGRESO invalida.\n";
	} else {
		$beh_cod_base = $dbx->field ( 'beh_cod' );
		$beh_pbe_cod_base = $dbx->field ( 'beh_pbe_cod' );
		$beh_fin_base = $dbx->field ( 'beh_fin' );
		$beh_feg_base = $dbx->field ( 'beh_feg' );
		$beh_obs_ing_base = $dbx->field ( 'beh_obs_ing' );
		$beh_obs_egr_base = $dbx->field ( 'beh_obs_egr' );
		
		$ocultar = FALSE;
		
		if (isset ( $beh_feg_base ) && $beh_feg_base != "") {
			
			if (validarFecha ( $fecha1 )) {
				if (esFecha2MayorFecha1 ( $fecha1, $beh_feg_base )) {
					if (esFechaMayorQProyecto ( $fecha1, $pro_cod )) {
						if (insertaHistorialBeneficiario ( $objResponse, $pbe_cod, $fecha1, $beh_obs_ing )) {
							habilitarInputFechas ( $objResponse, FALSE );
							$ocultar = TRUE;
						}
					} else
						$msg_error .= "- La fecha de INGRESO tiene que ser mayor que la fecha de inicio del proyecto.\n";
				} else
					$msg_error .= "- La fecha de INGRESO no puede ser menor que la fecha en la que el beneficiario salio por ultima vez del proyecto.";
			} else
				$msg_error .= "- Fecha de INGRESO invalida.\n";
		
		} else {
			if (validarFecha ( $fecha2 )) {
				if (esFecha2MayorFecha1 ( $fecha2, $fecha1 )) {
					
					if (esFechaMayorQProyecto ( $fecha2, $pro_cod )) {
						if (actualizarHistorialBeneficiario ( $objResponse, $beh_cod_base, $fecha2, $beh_obs_egr )) {
							habilitarInputFechas ( $objResponse, TRUE );
							$ocultar = TRUE;
						}
					} else
						$msg_error .= "- La fecha de SALIDA tiene que ser mayor a la fecha de inicio del proyecto.\n";
				} else
					$msg_error .= "- La fecha de SALIDA es menor que la fecha de INGRESO.\n";
			} else
				$msg_error .= "- Fecha de SALIDA invalida.\n";
		}
	}
	if ($msg_error != "")
		$objResponse->alert ( $msg_error );
	$dbx->close ();
	return $ocultar;

}
/*
	 * @fehca fecha a desintegrar
	 * @devolver 1=dia;2=mes,3=año
	*/
function getDatoFecha($fecha, $devolver) {
	$valoresPrimera = explode ( "-", $fecha );
	
	$fei_year = $valoresPrimera [0];
	
	$fei_month = $valoresPrimera [1];
	
	$fei_day = $valoresPrimera [2];
	
	switch ($devolver) {
		case 1 :
			return $fei_day;
			break;
		case 2 :
			return $fei_month;
			break;
		case 3 :
			return $fei_year;
			break;
		default :
			return "";
			break;
	}
}
function esFecha2MayorFecha1($fecha_menor, $fecha_mayor) {
	$diferencia = gregoriantojd ( getDatoFecha ( $fecha_mayor, 2 ), getDatoFecha ( $fecha_mayor, 1 ), getDatoFecha ( $fecha_mayor, 3 ) ) - gregoriantojd ( getDatoFecha ( $fecha_menor, 2 ), getDatoFecha ( $fecha_menor, 1 ), getDatoFecha ( $fecha_menor, 3 ) );
	if ($diferencia <= 0)
		return TRUE;
	else
		return FALSE;
}
function esFechaMayorQProyecto($fecha, $pro_cod) {
	$dbx = new MySQL ( );
	
	if ($dbx->get ( "SELECT pro_fei,pro_fef FROM proyecto WHERE pro_cod=$pro_cod" )) {
		$fec_ini = $dbx->field ( 'pro_fei' );
		
		$fec_ini_dif = (gregoriantojd ( getDatoFecha ( $fecha, 2 ), getDatoFecha ( $fecha, 1 ), getDatoFecha ( $fecha, 3 ) ) - gregoriantojd ( getDatoFecha ( $fec_ini, 2 ), getDatoFecha ( $fec_ini, 1 ), getDatoFecha ( $fec_ini, 3 ) ));
		
		if ($fec_ini_dif <= 0)
			return FALSE;
	
	}
	
	return TRUE;
}

function insertaHistorialBeneficiario($objResponse, $pbe_cod, $fecha, $observacion) {
	$dbx = new MySQL ( );
	$dbx->insert ( "beneficiario_historial" );
	
	$dbx->add ( 'beh_pbe_cod', htmlentities ( utf8_decode ( $pbe_cod ) ) );
	$dbx->add ( 'beh_fin', htmlentities ( utf8_decode ( $fecha ) ) );
	if (isset ( $observacion ) && $observacion != "")
		$dbx->add ( 'beh_obs_ing', htmlentities ( utf8_decode ( $observacion ) ) );
	if (! $dbx->insert ()) {
		$objResponse->alert ( "- No se pudo guardar el nuevo INGRESO.\n" );
	} else {
		$objResponse->assign ( "mensaje_ciclo", "innerHTML", "<font color='#009933' >Se guardo con exito</font>" );
		return TRUE;
	}
	
	return FALSE;
}
function actualizarHistorialBeneficiario($objResponse, $beh_cod, $fecha, $observacion) {
	$dbx = new MySQL ( );
	$dbx->update ( "beneficiario_historial", "beh_cod=$beh_cod" );
	
	$dbx->edit ( 'beh_feg', htmlentities ( utf8_decode ( $fecha ) ) );
	if (isset ( $observacion ) && $observacion != "")
		$dbx->edit ( 'beh_obs_egr', htmlentities ( utf8_decode ( $observacion ) ) );
	if (! $dbx->update ()) {
		$objResponse->alert ( "- No se pudo guardar la SALIDA de este ciclo.\n" );
	} else {
		$objResponse->assign ( "mensaje_ciclo", "innerHTML", "<font color='#009933' >Se actualizo y cerro el ciclo con exito</font>" );
		return TRUE;
	}
	return FALSE;
}
function validarFecha($fecha) {
	$valoresPrimera = explode ( "-", $fecha );
	
	$fei_year = $valoresPrimera [0];
	
	$fei_month = $valoresPrimera [1];
	
	$fei_day = $valoresPrimera [2];
	
	return checkdate ( $fei_month, $fei_day, $fei_year );
}

/**********************************************************************************************************/


?>