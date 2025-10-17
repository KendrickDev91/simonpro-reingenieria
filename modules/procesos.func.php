<?php

/***
 * edited by JoNaThAn March 12 2010
 */

####################################################################

# Funciones para el módulo PROYECTOS INSPECCIONADORES

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//------------------------------------------------------------

//Carga los datos

//------------------------------------------------------------

$xajax->registerFunction ( "load_procesos" );

function load_procesos($page = -1) 

{
	
	if ($page > 0) {
		$_SESSION ["procesos"] ["page"] = $page;
	}
	
	if (! isset ( $_SESSION ["procesos"] ["page"] )) {
		$_SESSION ["procesos"] ["page"] = 1;
	}
	
	$dbx = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	global $str_path_inc;
	
	//$dbx->page_size=10;	

	$dbx->page = $_SESSION ["procesos"] ["page"];
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (! isset ( $_SESSION ["procesos"] ["str_search2"] )) 

	{
		
		$_SESSION ["procesos"] ["str_search2"] = "activos";
		
		$_SESSION ["procesos"] ["search2"] = "AND ppt_sta=0 ";
	
	}
	
	if (! isset ( $_SESSION ["procesos"] ["search"] ))
		$_SESSION ["procesos"] ["search"] = "";
	
	$my_return = "";
	
	if (check_access_opc ( 24 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para visualizar el listado de Procesos" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} 

	else 

	{
		
		$my_sql = "";
		
		$my_sql .= "SELECT proyecto_proceso.*, prt_nom, prt_cod ";
		
		$my_sql .= "FROM proyecto_proceso,proceso_tipo ";
		
		$my_sql .= "WHERE proyecto_proceso.ppt_prt_cod=proceso_tipo.prt_cod ";
		
		$my_sql .= $_SESSION ["procesos"] ["search"];
		
		$my_sql .= $_SESSION ["procesos"] ["search2"];
		
		$my_sql .= "ORDER BY ppt_fe1 ASC ";
		
		//$objResponse->alert($my_sql);		

		if ($dbx->query ( $my_sql )) 

		{
			
			$my_return .= "<fieldset class=\"field_view\">";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			$my_return .= "<th width='50px'>COD.REFERENCIA</th>\n";
			
			$my_return .= "<th>PROCESO (POA) </th>";
			
			$my_return .= "<th>TIPO</th>";
			
			$my_return .= "<th>FECHA INICIO</th>";
			
			$my_return .= "<th>FECHA FIN</th>";
			
			$my_return .= "<th>FECHA PREVISTA</th>";
			
			$my_return .= "<th>DIAS RESTANTES</th>";
			
			$my_return .= "<th width='35px'>ESTADO</th>\n";
			
			//si no existe un proyecto asignado se debe mostrar un link que permita crearlo			

			$my_return .= "<th>AVANCE(%)</th>";
			
			$my_return .= "<th>PROYECTO</th>";
			
			if (check_access_opc ( 49 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>ETAPAS</th>";
			
			}
			
			if (check_access_opc ( 46 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			}
			
			if (check_access_opc ( 47 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
			
			}
			
			$dby = new MySql ( );
			
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			/*
				 * una de tantas pruebas para el aprovechamiento de funciones
				 * $query = "SELECT * FROM proyecto_proceso ";
				$valom = $dby->getval("ppt_cod", $query);
				$objResponse->alert($valom." es el valor entregado");
				*/
			
			//$objResponse->alert("SELECT proceso_etapa.pet_nom,proyecto_etapa.pre_cod FROM proyecto_etapa,proceso_etapa WHERE proyecto_etapa.pre_pet_cod=proceso_etapa.pet.cod AND proyecto_etapa.pre_ppt_cod=".$dbx->field("ppt_cod")." ");			

			while ( $dbx->get () ) 

			{
				
				/**
				 * vemos si el proceso tiene un proyecto
				 */
				
				$temporal = getMyEstadoProceso ( $dbx->field ( "ppt_sta" ) );
				
				/**
				 *calculo de avance del proyecto
				 *primero se cuentan las etapas del proceso
				 *luego se divide las completadas con el 
				 *total 
				 */
				
				$prt_cod = $dbx->field ( "prt_cod" );
				
				$ppt_cod = $dbx->field ( "ppt_cod" );
				
				$dbm = new MySql ( );
				
				$nroetapasnoconcluidas = intval ( $dbm->getval ( "no_cumplidas", "SELECT COUNT(pre_cod) AS no_cumplidas FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod AND pre_est=0 " ) );
				
				$nroetapasnoaplica = intval ( $dbm->getval ( "no_aplica", "SELECT COUNT(pre_cod) AS no_aplica FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod AND pre_est=-1 " ) );
				
				$nroetapastotales = intval ( $dbm->getval ( "total", "SELECT COUNT(pre_cod) AS total FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod " ) );
				
				$nroetapasconcluidas = $nroetapastotales - ($nroetapasnoconcluidas + $nroetapasnoaplica);
				
				$relativo = $nroetapasconcluidas + $nroetapasnoaplica;
				
				$avance = ($relativo / $nroetapastotales) * 100;
				
				$tiptext = "Avance del Proceso ( " . $relativo . " Etapas concluidas / " . $nroetapastotales . " Etapas totales), " . number_format ( $avance, 2 ) . "% ";
				
				$avance = number_format ( $avance, 0 );
				
				/**
				 * aqui podemos crear una barra de porcentaje y colocarlo luego en la pagina como en
				 * http://pixelspread.com/blog/296/css-percentage-bars mediante el css MG810d
				 */
				
				//$avance=100;				

				$avance = "<div id=\"boxf\"> <div id=\"barf\" style=\"width:$avance;\">$avance</div></div>";
				
				//$objResponse->alert(" $avance es el valor $prt_cod $ppt_cod ");				

				if ($dbx->field ( "ppt_pro_cod" ) == "") {
					
					$valor = "No Asignado";
					
					if (check_access_opc ( 50 ) == TRUE) 

					{
						
						$valor = "<a onMouseOver=\"" . get_my_tiptext ( "Crear Proyecto para el Proceso: " . $dbx->field ( "ppt_nom" ) ) . "\" href='#' onclick='xajax_relacionar_proyecto(" . $dbx->field ( "ppt_cod" ) . ")'><img src='images/documentos.gif' border='0' /></a>";
					
					}
				
				} else {
					
					/**
					 * recuperar el nombre del proyecto y ponerlo como link almacenandolo en $valor
					 */
					
					if ($dby->query ( "SELECT pro_nom FROM proyecto WHERE pro_cod =" . $dbx->field ( "ppt_pro_cod" ) . " " )) {
						
						while ( $dby->get () ) {
							
							$valor = "<a $color_smenu href=\"" . $str_path_inc . "proyecto.edit.php?pro_cod=" . $dbx->field ( "ppt_pro_cod" ) . "\"><strong>" . $dby->field ( "pro_nom" ) . "</strong></a> </br> </br>";
						
						}
					
					}
				
				}
				
				/*
					if($dbx->field("ppt_fe2")==""){
						$fechafin = "Fecha fin abierta";
					}else{
						$fechafin = $dbx->field("ppt_fe2"); 
					}
					*/
				
				$calculador = new clsWorkDays ( );
				
				if (intval ( $dbx->field ( "ppt_sta" ) ) == 1) {
					
					$fechaactual = date ( $dbx->field ( "ppt_fe2" ) );
					
					$fechaprevista = $dbx->field ( "ppt_fe3" );
					
					$nrodiasrestantes = $calculador->days_diff ( $fechaactual, $fechaprevista );
					
					if ($nrodiasrestantes == 0) {
						
						$nrodiasrestantes = "-" . $calculador->days_diff ( $fechaprevista, $fechaactual );
					
					}
				
				} else {
					
					$fechaactual = date ( "Y-m-d", time () );
					
					$fechaprevista = $dbx->field ( "ppt_fe3" );
					
					$nrodiasrestantes = $calculador->days_diff ( $fechaactual, $fechaprevista );
				
				}
				
				$ppt_ref = $dbx->field ( "ppt_ref" );
				
				$ppt_nom = $dbx->field ( "ppt_nom" );
				
				$fechafin = $dbx->field ( "ppt_fe2" );
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='center'>" . $n ++ . "</td>";
				
				$my_return .= "<td align='center'>" . $ppt_ref . "</td>";
				
				//$my_return.="<td align='center'>".$ppt_nom."</td>";				

				$my_return .= "<td onMouseOver=\"mOver(this);" . get_my_tiptext ( $tiptext ) . ";\" onMouseOut=\"mOut(this);\" onClick=\"javascript:window.location.href='etapas.requisitos.php?ppt_cod=" . $ppt_cod . "'\" align='left'>" . $dbx->field ( "ppt_nom" ) . " (" . $dbx->field ( "ppt_poa" ) . ")" . "</td>";
				
				$my_return .= "<td align='left'>" . $dbx->field ( "prt_nom" ) . "</td>";
				
				$my_return .= "<td align='left'>" . formatoFechaBoliviano ( $dbx->field ( "ppt_fe1" ) ) . "</td>";
				
				$my_return .= "<td align='left'>" . formatoFechaBoliviano ( $fechafin ) . "</td>";
				
				$my_return .= "<td align='left'>" . formatoFechaBoliviano ( $fechaprevista ) . "</td>";
				
				$my_return .= "<td align='left'>" . $nrodiasrestantes . "</td>";
				
				$my_return .= "<td align='center'>" . $temporal . "</td>";
				
				$my_return .= "<td align='left'>" . $avance . "</td>";
				
				$my_return .= "<td class='tdCenter'>" . $valor . "</td>";
				
				//mostrar calculo de avance				

				if (check_access_opc ( 49 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a $color_smenu href=\"" . $str_path_inc . "etapas.requisitos.php?ppt_cod=" . $dbx->field ( "ppt_cod" ) . "\"><img src='images/desplegar.jpg' border='0' /></a></td>";
					
				//"<a $color_smenu href=\"".$str_path_inc."etapas_requisitos.php?ppt_cod=".$dbx->field("ppt_cod")."\"><img src='images/desplegar.jpg' border='0' /></a>";							

				}
				
				if (check_access_opc ( 46 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Editar el Proceso: " . $dbx->field ( "ppt_nom" ) ) . "\" href='#' onclick='xajax_edit_proceso(" . $dbx->field ( "ppt_cod" ) . ")'><img src='images/editar.gif' border='0' /></a></td>";
				
				}
				
				if (check_access_opc ( 47 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Eliminar el Proceso: " . $dbx->field ( "ppt_nom" ) ) . "\" href='#' onclick='xajax_conf_del_proceso(" . $dbx->field ( "ppt_cod" ) . ")'><img src='images/eliminar.gif' border='0' /></a></td>";
				
				}
				
				//sacamos las etapas del proceso				

				$my_return .= "</tr>";
			
			}
			
			$my_return .= "</table>";
			
			$my_return .= "</fieldset>";
			
			$_SESSION ["procesos"] ["page"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			if (isset ( $_SESSION ["procesos"] ["str_search"] ))
				$my_paginate .= " encontrados";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["procesos"] ["page"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["procesos"] ["page"] - 1) ) . "\" href='#' onclick='xajax_load_procesos(" . ($_SESSION ["procesos"] ["page"] - 1) . ")'><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["procesos"] ["page"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["procesos"] ["page"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["procesos"] ["page"] + 1) ) . "\" href='#' onclick='xajax_load_procesos(" . ($_SESSION ["procesos"] ["page"] + 1) . ")'><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			$my_return .= "<br /><br />";
			
			$my_return .= "<fieldset class=\"field_view\">";
			
			$my_return .= "<div id=\"div_pag\">" . $my_paginate . "</div>";
			
			$my_return .= "</fieldset>";
		
		} 

		else 

		{
			
			$my_return = "NO SE ENCONTRARON REGISTROS DE PROCESOS!";
			
			//$objResponse->alert ( utf8_encode ( $my_return ) );
			

			//$objResponse->alert($dbx->sql);			

			$my_return = "<span class='txt_error'>" . $my_return . "</span>";
		
		}
		
		$m_search [] = "xxx_todos";
		$l_search [] = "Todos";
		
		$m_search [] = "ppt_nom";
		$l_search [] = "Proceso";
		
		$m_search [] = "ppt_ref";
		$l_search [] = "Cod.Referencia";
		
		$my_search = "";
		
		$my_search .= "<fieldset class=\"field_view\">";
		
		$my_search .= "<table width='95%' border=0 align='left'><tr><td>";
		
		$my_search .= "<span class='txt_normal'>Buscar ";
		
		$my_search_val = "";
		if (isset ( $_SESSION ["procesos"] ["search"] ))
			$my_search_val = $_SESSION ["procesos"] ["str_search"];
		
		$my_search .= "<input type='text' id='txt_search' value='$my_search_val'>";
		
		$my_search .= " por";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<select id='x_col'>";
		
		for($i = 0; $i < count ( $m_search ); $i ++) 

		{
			
			$my_search .= "<option value='" . $m_search [$i] . "'>" . $l_search [$i] . "</option>";
		
		}
		
		$my_search .= "</select>";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<input onClick=\"xajax_search_proceso(getElementById('x_col').value,getElementById('txt_search').value);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para BUSCAR" ) . "\" class='btn_normal' type='button' value='B&uacute;squeda'>";
		
		$my_search .= "</span>";
		
		$my_search .= "</td><td width='100px' align='center' class=\"link_panel\">";
		
		$my_search .= "</td>";
		
		//$my_search.="<table width='30%' border=0>";		

		//$my_search.="</td>";		

		$checked = "";
		if (isset ( $_SESSION ["procesos"] ["str_search2"] ) && $_SESSION ["procesos"] ["str_search2"] == "activos")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='5px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_search_proceso2('activos');\" style=\"border:0px;\" type=\"radio\" name=\"activos\" value=\"activos\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Activos</td>";
		
		$checked = "";
		if (isset ( $_SESSION ["procesos"] ["str_search2"] ) && $_SESSION ["procesos"] ["str_search2"] == "culminados")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='5px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_search_proceso2('culminados');\" style=\"border:0px;\" type=\"radio\" name=\"culminados\" value=\"culminados\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Culminados</td>";
		
		/*
			$checked="";if(isset($_SESSION["procesos"]["str_search2"]) && $_SESSION["procesos"]["str_search2"]=="anulados")$checked="checked='checked'";
			$my_search.="<td width='5px' class=\"link_panel\"><input ".$checked." onclick=\"xajax_search_proceso2('anulados');\" style=\"border:0px;\" type=\"radio\" name=\"anulados\" value=\"anulados\" /></td>";
			$my_search.="<td class=\"link_panel\">Anulados</td>";
			*/
		
		$checked = "";
		if (isset ( $_SESSION ["procesos"] ["str_search2"] ) && $_SESSION ["procesos"] ["str_search2"] == "todos")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='5px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_search_proceso2('todos');\" style=\"border:0px;\" type=\"radio\" name=\"todos\" value=\"todos\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Todos</td>";
		
		//$my_search.="</table>";		

		$my_search .= "</tr></table>";
		
		$my_search .= "</fieldset>";
		
		$my_return = $my_search . "<br><br>" . $my_return;
		
		if (! isset ( $_SESSION ["procesos"] ["str_search"] ))
			$objResponse->assign ( "div_search", "innerHTML", $my_search );
		
		$objResponse->assign ( "div_view", "innerHTML", $my_return );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "search_proceso" );

function search_proceso($x_col, $str_search) {
	
	$objResponse = new xajaxResponse ( );
	
	$str_search = trim ( $str_search );
	
	$_SESSION ["procesos"] ["str_search"] = $str_search;
	
	if ($str_search == "") 

	{
		
		$_SESSION ["procesos"] ["search"] = "";
		
		if (isset ( $_SESSION ["procesos"] ["search"] ))
			unset ( $_SESSION ["procesos"] ["search"] );
	
	} 

	else 

	{
		switch ($x_col) {
			case "xxx_todos" :
				$_SESSION ["procesos"] ["search"] = "";
				break;
			case "ppt_nom" :
				$_SESSION ["procesos"] ["search"] = " AND proyecto_proceso.ppt_nom LIKE '%$str_search%' ";
				break;
			case "ppt_ref" :
				$_SESSION ["procesos"] ["search"] = " AND proyecto_proceso.ppt_ref LIKE '%$str_search%'";
				break;
			default :
				$_SESSION ["procesos"] ["search"] = "";
				break;
		}
	
	}
	
	$objResponse->call ( "setTimeout('xajax_load_procesos()', 1)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "search_proceso2" );

function search_proceso2($valor) {
	
	$objResponse = new xajaxResponse ( );
	
	$valor = trim ( $valor );
	
	switch ($valor) 

	{
		
		case "activos" :
			
			$_SESSION ["procesos"] ["search2"] = " AND proyecto_proceso.ppt_sta=0 ";
			
			break;
		
		case "culminados" :
			
			$_SESSION ["procesos"] ["search2"] = " AND proyecto_proceso.ppt_sta=1 ";
			
			break;
		
		case "anulados" :
			
			$_SESSION ["procesos"] ["search2"] = " AND proyecto_proceso.ppt_sta=-1 ";
			
			break;
		
		case "todos" :
			
			$_SESSION ["procesos"] ["search2"] = " ";
			
			break;
	
	}
	
	$_SESSION ["procesos"] ["str_search2"] = $valor;
	
	$objResponse->call ( "setTimeout('xajax_load_procesos()', 1)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "load_tipo_proceso" );

/**
 * Metodo encargado de cargar los tipos de procesos
 * @param integer $tip_cod
 * @return xajaxResponse|xajaxResponse
 */

function load_tipo_proceso($tip_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	//$objResponse->alert($mup_dep_cod);	

	if ($dbx->query ( "SELECT * FROM proceso_tipo WHERE prt_cod=" . $tip_cod . " ORDER BY prt_cod ASC" )) 

	{
		
		$my_return = "<select name='ppt_prt_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Tipo de Proceso" ) . "\">";
		
		while ( $dbx->get () ) 

		{
			
			$selected = "";
			
			if (isset ( $_SESSION ["procesos"] ["ppt_prt_cod"] )) 

			{
				
				if ($_SESSION ["procesos"] ["ppt_prt_cod"] == $dbx->field ( "prt_cod" )) 

				{
					
					$selected = "selected='selected'";
				
				}
			
			}
			
			$my_return .= "<option " . $selected . " value='" . $dbx->field ( "prt_cod" ) . "'>" . $dbx->field ( "prt_obs" ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		//$objResponse->alert($my_return);		

		$objResponse->assign ( "div_mun", "innerHTML", $my_return );
	
	} 

	else 

	{
		
		$objResponse->alert ( "No se encontraron Tipos de Procesos!\nAgrege al menos un registro para poder continuar" );
		
		$objResponse->call ( "hm('mbox'))" );
		
		return $objResponse;
	
	}
	
	return $objResponse;

}

/**************************Formulario relacion proceso-proyecto*****************************/

$xajax->registerFunction ( "relacionar_proyecto" );

function relacionar_proyecto($ppt_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	$cod_pro = 1;
	//$objResponse->call("xajax_load_proyecto($cod_pro)");	

	$my_return = "";
	
	$my_return .= "<form name=\"frm_nuevo_proyecto\" id=\"frm_nuevo_proyecto\" onSubmit=\"return false;\">";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='4'>SELECCIONE PROYECTO</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='4' align='right'>";
	
	$my_return .= "<a href='#' onClick=\"my_submit('save_proceso_proyecto','frm_nuevo_proyecto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<a href='#' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></a>";
	
	$my_return .= "</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='100px'><strong>Proyecto</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='ppt_cod' type='hidden' value='" . $ppt_cod . "'>";
	
	$my_return .= "<select name='ppt_pro_cod'  title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el proyecto que desea relacionar" ) . "\">";
	
	if ($dbx->query ( "SELECT pr.`ppt_cod` FROM proyecto_proceso pr					WHERE   pr.`ppt_pro_cod` IS NOT NULL" )) {
		if ($dbx->query ( "SELECT DISTINCT(p.`pro_cod`),p.`pro_id`,p.`pro_nom`,p.`pro_sta` FROM proyecto p,proyecto_proceso pr						WHERE (p.`pro_sta`=1 OR p.`pro_sta`=-1) AND existeProyectoEnProceso(p.`pro_cod`)=0" )) {
			
			while ( $dbx->get () ) {
				$nom_proy = $dbx->field ( 'pro_nom' );
				$nom_id = $dbx->field ( 'pro_id' );
				if(!isset($nom_id) )
					$nom_id="";
				
				$nom_proy=char_normalize_inversa(truncarTexto("($nom_id)".$nom_proy,80));
				$my_return .= "<option value='" . $dbx->field ( 'pro_cod' ) . "'>" . $nom_proy . "</option>";
			
			}
		}
	} else {
		if ($dbx->query ( "SELECT pro.`pro_cod`,pro.pro_nom,pro.pro_id FROM proyecto pro					WHERE    pro.`pro_sta`!=0" )) {
			while ( $dbx->get () ) {
				$nom_proy = $dbx->field ( 'pro_nom' );
				$nom_id = $dbx->field ( 'pro_id' );
				if(!isset($nom_id) )
					$nom_id="";
				
				$nom_proy=char_normalize_inversa(truncarTexto("($nom_id)".$nom_proy,80));
				$my_return .= "<option value='" . $dbx->field ( 'pro_cod' ) . "'>" . $nom_proy . "</option>";
			
			}
		}
	}
	
	$my_return .= "<option value='-1'>nuevo proyecto</option>";
	
	$my_return .= "</select>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table></form>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	if (isset ( $mup_dep_cod ))
		$objResponse->call ( "setTimeout('xajax_load_provincias(" . $mup_dep_cod . ")', 1)" );
	
	$objResponse->call ( "sm('mbox',750,290)" );
	
	return $objResponse;

}
$xajax->registerFunction ( "save_proceso_proyecto" );

function save_proceso_proyecto($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$ppt_cod = $data ['ppt_cod'];
	
	$msg_error = "";
	
	if ($data ['ppt_pro_cod'] == '-1') {
		$objResponse->redirect ( $str_path_inc . "proyecto.edit.php?ppt_cod=$ppt_cod", 1 );
		
		return $objResponse;
	} else {
		$dbx->update ( "proyecto_proceso", "ppt_cod=" . $data ["ppt_cod"] );
		
		foreach ( $data as $index => $value ) 

		{
			
			$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
		
		}
		
		if (! $dbx->update ()) {
			
			$msg_error = "No se pudo guardar el proyecto para este proceso";
		
		}
	}
	
	if ($msg_error == "") 

	{
		
		$objResponse->call ( "hm('mbox')" );
		
		$objResponse->clear ( "mbox", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_load_procesos()', 1)" );
	
	} else {
		
		$objResponse->alert ( utf8_encode ( $msg_error ) . "\nError encontrado:\n" . $dbx->str_error );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para crear un nuevo registro

//------------------------------------------------------------

$xajax->registerFunction ( "new_proceso" );

/**
 * Metodo encargado de mostrar el formulario para crear un proceso
 * @return xajaxResponse|xajaxResponse
 */

function new_proceso() 

{
	
	$dbx = new MySql ( );
	
	global $str_path_inc;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	$fip_year = date ( "Y" );
	
	$fip_month = date ( "m" );
	
	$fip_day = date ( "d" );
	
	if (check_access_opc ( 48 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para INSERTAR un nuevo Proceso!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} 

	else 

	{
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_proceso\" id=\"frm_proceso\" onSubmit=\"return false;\">";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='4'>NUEVO PROCESO</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='4' align='right'>";
		
		$my_return .= "<input name='tipo' type='hidden' value='1'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_proceso','frm_proceso');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<a href='#' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></a>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='120px'><strong>Tipo de Proceso</strong></td>";
		
		$my_return .= "<td colspan='3'>";
		
		if ($dbx->query ( "SELECT * FROM proceso_tipo ORDER BY prt_nom ASC" )) 

		{
			
			$my_return .= "\n<select onChange=\"javascript:xajax_load_tipo_procesos(this.value);\" name='ppt_prt_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Tipo de Proceso" ) . "\">\n";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $_SESSION ["procesos"] ["ppt_prt_cod"] )) 

				{
					
					if ($dbx->field ( "prt_cod" ) == $_SESSION ["procesos"] ["ppt_prt_cod"]) 

					{
						
						$selected = "selected='selected'";
						
						if (! isset ( $ppt_prt_cod ))
							$ppt_prt_cod = $dbx->field ( "prt_cod" );
					
					}
				
				} 

				else 

				{
					
					if (! isset ( $ppt_prt_cod ))
						$ppt_prt_cod = $dbx->field ( "prt_cod" );
					
				//$objResponse->alert($dbx->field('prt_nom'))
				

				}
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "prt_cod" ) . "'>" . $dbx->field ( "prt_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
		
		} 

		else 

		{
			
			$objResponse->alert ( "No se encontraron TIPOS DE PROCESOS!\nAgrege al menos un registro para poder continuar" );
			
			$objResponse->call ( "hm('mbox'))" );
			
			return $objResponse;
		
		}
		
		// nombre del proceso		

		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Nombre del Proceso</strong></td>";
		
		/*$my_return .= "<td align='left'><input name='ppt_nom' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Proceso" ) . "\"></td>";*/
		
		$my_return .= "<td><textarea rows=\"4\" name='ppt_nom' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Proceso" ) . "\"></textarea></td>";
		
		$my_return .= "</tr>";
		
		// Codigo referencia		

		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Codigo de Referencia</strong></td>";
		
		$my_return .= "<td align='left'><input name='ppt_ref' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el CODIGO de REFERENCIA" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		//$objResponse->alert($my_return);		

		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='120px'><strong>POA</strong></td>";
		
		$my_return .= "<td>";
		
		$my_return .= "<select name=\"ppt_poa\" title='mbox'>";
		
		for($i = date ( "Y" ) - 10; $i <= date ( "Y" ) + 10; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fip_year ) && intval ( $fip_year ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Fecha de Inicio</strong></td>";
		
		$my_return .= "<td colspan='3' align='left'>";
		
		$my_return .= "<select name=\"fip_day\" title='mbox'>";
		
		for($i = 1; $i <= 31; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fip_day ) && intval ( $fip_day ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"fip_month\" title='mbox'>";
		
		for($i = 1; $i <= 12; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fip_month ) && intval ( $fip_month ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"fip_year\" title='mbox'>";
		
		for($i = date ( "Y" ) - 10; $i <= date ( "Y" ) + 20; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fip_year ) && intval ( $fip_year ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		/*
			$my_return.="<td align='right'><strong>Fecha de Fin</strong></td>";
			$my_return.="<td align='left'>";
			$my_return.="<select onChange=\"xajax_load_fecha_fin(this.value);\" name=\"tipo\" title='mbox'>";			
			$my_return.="<option value='1'>Fecha Abierta</option>";
			$my_return.="<option value='0'>Asignar Fecha</option>";
			$my_return.="</select>";
			$my_return.="</td>";
			$my_return.="</tr>";
			
			$my_return.="<tr>";
			$my_return.="<td align='right'><div id='label_ffin'></div></td>";
			$my_return.="<td align='left'><div id='fec_fin'></div></td>";
			$my_return.="</tr>";
			*/
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Observaciones</strong></td>";
		
		$my_return .= "<td colspan='3' align='left'><textarea rows=\"3\" name='ppt_obs' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCIÓN del Proceso" ) . "\"></textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table></form>";
		
		
		$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		if (isset ( $mup_dep_cod ))
			$objResponse->call ( "setTimeout('xajax_load_provincias(" . $mup_dep_cod . ")', 1)" );
		
		$objResponse->call ( "sm('mbox',400,290)" );
	
	}
	
	return $objResponse;

}

//deprecado

$xajax->registerFunction ( "load_fecha_fin" );

function load_fecha_fin($tipo) {
	
	$objResponse = new xajaxResponse ( );
	
	$ffp_year = date ( "Y" );
	
	$ffp_month = date ( "m" );
	
	$ffp_day = date ( "d" );
	
	if ($tipo == 0) {
		
		$my_return .= "<tr>";
		
		$my_return .= "<td colspan='3' align='left'>";
		
		$my_return .= "<select name=\"ffp_day\" title='mbox'>";
		
		for($i = 1; $i <= 31; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $ffp_day ) && intval ( $ffp_day ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"ffp_month\" title='mbox'>";
		
		for($i = 1; $i <= 12; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $ffp_month ) && intval ( $ffp_month ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"ffp_year\" title='mbox'>";
		
		for($i = date ( "Y" ); $i <= date ( "Y" ) + 20; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $ffp_year ) && intval ( $ffp_year ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$objResponse->assign ( "label_ffin", "innerHTML", "<strong>Fecha Fin</strong>" );
		
		$objResponse->assign ( "fec_fin", "innerHTML", $my_return );
	
	} else {
		
		$objResponse->assign ( "label_ffin", "innerHTML", "" );
		
		$objResponse->assign ( "fec_fin", "innerHTML", "" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "new_etapa" );

function new_etapa($ppt_cod) {
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	global $str_path_inc;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	$fit_year = date ( "Y" );
	
	$fit_month = date ( "m" );
	
	$fit_day = date ( "d" );
	
	$fft_year = date ( "Y" );
	
	$fft_month = date ( "m" );
	
	$fft_day = date ( "d" );
	
	if (check_access_opc ( 155 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para Agregar una etapa al proceso!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} 

	else 

	{
		
		$pet_cod = 0;
		
		$fechainicio = false;
		
		if ($dbx->query ( "SELECT max(pre_pet_cod) AS result FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod " )) {
			
			while ( $dbx->get () ) {
				
				$valor = $dbx->field ( "result" );
				
				if (isset ( $valor ) && $valor != "") {
					
					$pet_cod = $dbx->field ( "result" ) + 1;
					
					if ($dby->query ( "SELECT pre_fe2 FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod " )) {
						
						while ( $dby->get () ) {
							
							$fechainicio = $dby->field ( "pre_fe2" );
						
						}
					
					}
				
				} else {
					
					//sacamos el primer codigo de el tipo de proceso					

					$pet_cod = 1;
					
					//sacamos la fecha del proyecto					

					if ($dbx->query ( "SELECT ppt_fe1 FROM proyecto_proceso WHERE ppt_cod=$ppt_cod " )) {
						
						while ( $dbx->get () ) {
							
							$fechainicio = $dbx->field ( "ppt_fe1" );
						
						}
					
					}
				
				}
			
			}
			
			if ($dby->query ( "SELECT pet_nom FROM proceso_etapa WHERE pet_cod=$pet_cod " )) {
				
				while ( $dby->get () ) {
					
					$valor2 = $dby->field ( "pet_nom" );
					
					if (isset ( $valor2 ) && $valor2 != "") {
						
						$flag = false;
						
						$nombre_etapa = $valor2;
					
					} else {
						
						$flag = true;
					
					}
				
				}
			
			}
		
		}
		
		/**
		 * seteando valores por defecto para evitar errores,
		 * comienza cuando la etapa anterior termina
		 * si no hay fechainicio significa
		 * que se comienza la primera etapa del proceso
		 */
		
		$valoresPrimera = explode ( "-", $fechainicio );
		
		$fip_year = $valoresPrimera [0];
		
		$fip_month = $valoresPrimera [1];
		
		$fip_day = $valoresPrimera [2];
		
		if ($fip_month < 12) {
			
			$ffp_month = $valoresPrimera [1] + 1;
			
			$ffp_year = $valoresPrimera [0];
		
		} else {
			
			$ffp_year = $valoresPrimera [0] + 1;
			
			$ffp_month = 01;
		
		}
		
		$ffp_day = $valoresPrimera [2];
		
		//$objResponse->alert("El numero de pet_cod es: $pet_cod el nombre de la etapa es = $nombre_etapa pre_fe1 = $fip_year , $fip_month, $fip_day ");		

		if ($flag) {
			
			$objResponse->alert ( "Ya se realizaron todas las etapas del proceso" );
			
			$objResponse->call ( "hm('mbox'))" );
			
			return $objResponse;
		
		}
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_proceso\" id=\"frm_proceso\" onSubmit=\"return false;\">";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<input name='pre_ppt_cod' type='hidden' value='" . $ppt_cod . "'>";
		
		$my_return .= "<input name='pre_pet_cod' type='hidden' value='" . $pet_cod . "'>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='4'>AGREGAR ETAPA AL PROCESO Nro: $ppt_cod ( $nombre_etapa )</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='4' align='right'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_etapa','frm_proceso');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR los datos" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<a href='#' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></a>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Fecha de Inicio</strong></td>";
		
		$my_return .= "<td colspan='3' align='left'>";
		
		$my_return .= "<select name=\"fip_day\" title='mbox'>";
		
		for($i = 1; $i <= 31; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fip_day ) && intval ( $fip_day ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"fip_month\" title='mbox'>";
		
		for($i = 1; $i <= 12; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fip_month ) && intval ( $fip_month ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"fip_year\" title='mbox'>";
		
		for($i = date ( "Y" ) - 10; $i <= date ( "Y" ) + 10; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fip_year ) && intval ( $fip_year ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Fecha de Fin</strong></td>";
		
		$my_return .= "<td colspan='3' align='left'>";
		
		$my_return .= "<select name=\"ffp_day\" title='mbox'>";
		
		for($i = 1; $i <= 31; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $ffp_day ) && intval ( $ffp_day ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"ffp_month\" title='mbox'>";
		
		for($i = 1; $i <= 12; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $ffp_month ) && intval ( $ffp_month ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"ffp_year\" title='mbox'>";
		
		for($i = date ( "Y" ) - 10; $i <= date ( "Y" ) + 10; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $ffp_year ) && intval ( $ffp_year ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='120px'><strong>Estado del proceso</strong></td>";
		
		$my_return .= "<td colspan='3'>";
		
		$my_return .= "\n<select name='pre_est' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Estado del proceso" ) . "\">\n";
		
		$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='-1'>N/A</option>\n";
		
		$my_return .= "<option value='0'>No</option>\n";
		
		$my_return .= "<option value='1'>Si</option>\n";
		
		$my_return .= "</select>\n";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Observaciones</strong></td>";
		
		$my_return .= "<td colspan='3' align='left'><textarea rows=\"3\" name='pre_obs' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Observaciones de la Etapa" ) . "\"></textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table></form>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',400,290)" );
		
		//getDialogShowGRALComun($objResponse,"mbox",$my_return,"NUEVA ETAPA",600);
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_etapa" );

function save_etapa($data) {
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbx->paginate = FALSE;
	
	$objResponse = new xajaxResponse ( );
	
	$msg_error = "";
	
	if ($data ["fip_month"] == "" || $data ["fip_day"] == "") 

	{
		
		$msg_error .= "- Porfavor ingrese Las fechas de inicio y fin del proceso!\n";
	
	}
	
	if (! checkdate ( $data ["fip_month"], $data ["fip_day"], $data ["fip_year"] )) 

	{
		
		$data ["fip_day"] = get_max_dia_mes ( $data ["fip_month"], $data ["fip_year"] );
	
	}
	
	if (! checkdate ( $data ["ffp_month"], $data ["ffp_day"], $data ["ffp_year"] )) 

	{
		
		$data ["ffp_day"] = get_max_dia_mes ( $data ["ffp_month"], $data ["ffp_year"] );
	
	}
	
	//$objResponse->alert($data["ffp_month"]."/".$data["ffp_day"]."/".$data["ffp_year"]."  primera fecha ".$data["fip_month"]."/".$data["fip_day"]."/".$data["fip_year"].'   '.(gregoriantojd($data["ffp_month"],$data["ffp_day"],$data["ffp_year"])-gregoriantojd($data["fip_month"],$data["fip_day"],$data["fip_year"])));	

	if ((gregoriantojd ( $data ["ffp_month"], $data ["ffp_day"], $data ["ffp_year"] ) - gregoriantojd ( $data ["fip_month"], $data ["fip_day"], $data ["fip_year"] )) <= 0) 

	{
		
		$msg_error .= "- Las fechas de inicio y fin de proceso son erroneas la fecha de inicio debe ser anterior a la de fin!\n";
	
	}
	
	if (isset ( $msg_error ) && $msg_error != "") 

	{
		
		$msg_error = "Se necesitan los siguientes datos:\n" . $msg_error;
		
		$objResponse->alert ( utf8_encode ( $msg_error ) );
	
	} 

	else 

	{
		
		if ($msg_error == "")
			unset ( $msg_error );
		
		if (isset ( $data ["ppt_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		$data ["pre_fe1"] = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
		
		$data ["pre_fe2"] = $data ["ffp_year"] . "/" . $data ["ffp_month"] . "/" . $data ["ffp_day"];
		
		$module_name = basename ( __FILE__ );
		
		switch ($type) 

		{
			
			case "new" :
				
				$dbx->insert ( "proyecto_etapa" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ()) 

				{
					
					$msg_error = "No se pudo guardar la Etapa al Proceso";
					
					$objResponse->alert ( $dbx->sql );
				
				}
				
				break;
			
			case "edit" :
				
				$dbx->update ( "proyecto_etapa", "pre_cod=" . $data ["pre_cod"] );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ()) 

				{
					
					$msg_error = "No se pudo actualizar las ETAPAS del PROCESO";
				
				}
				
				break;
		
		}
		
		if (! isset ( $msg_error )) 

		{
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_load_procesos()', 10)" );
		
		} 

		else 

		{
			
			$objResponse->alert ( utf8_encode ( $msg_error ) . "\nError encontrado:\n" . $dbx->str_error );
		
		}
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "edit_proceso" );

/**
 * Metodo encargado de mostrar el formulario de edicion del proceso
 * @param integer $ppt_cod
 * @return xajaxResponse | xajaxResponse la respuesta de xajax
 */

function edit_proceso($ppt_cod = 0) {
	
	$objResponse = new xajaxResponse ( );
	
	if ($ppt_cod == 0) 

	{
		
		$msg = utf8_encode ( "El valor del id de proceso no es correcto!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} else {
		
		//el id que llega es correcto		

		global $str_path_inc;
		
		$dbx = new MySql ( );
		
		$dby = new MySql ( );
		
		$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
		
		if (check_access_opc ( 46 ) == FALSE) 

		{
			
			$msg = utf8_encode ( "No tiene los permisos suficientes para EDITAR un Proceso!" );
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
		
		} else {
			
			//$objResponse->alert("editar el proceso nro ".$ppt_cod);			

			/***
			 * comienza el formulario para ser visto
			 */
			
			if ($dbx->get ( "SELECT * FROM proyecto_proceso WHERE ppt_cod=" . $ppt_cod )) {
				
				foreach ( $dbx->fields as $index => $value ) 

				{
					
					if (! is_integer ( $index )) 

					{
						
						eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
					
					}
				
				}
				
				$valoresPrimera = explode ( "-", $ppt_fe1 );
				
				$valoresSegunda = explode ( "-", $ppt_fe2 );
				
				$fip_year = $valoresPrimera [0];
				
				$fip_month = $valoresPrimera [1];
				
				$fip_day = $valoresPrimera [2];
				
				$ffp_year = $valoresSegunda [0];
				
				$ffp_month = $valoresSegunda [1];
				
				$ffp_day = $valoresSegunda [2];
				
				//$objResponse->alert("fecha 1 nro "."$anioPrimera mes $mesPrimera dia $diaPrimera");				

				$_SESSION ["procesos"] ["ppt_prt_cod"] = $ppt_prt_cod;
				
				$my_return = "";
				
				$my_return .= "<form name=\"frm_proceso\" id=\"frm_proceso\" onSubmit=\"return false;\">";
				
				$my_return .= "<input name='ppt_cod' type='hidden' value='" . $ppt_cod . "'>";
				
				$my_return .= "<input name='ppt_nom' type='hidden' value='" . $ppt_nom . "'>";
				
				$my_return .= "<input name='ppt_ref' type='hidden' value='" . $ppt_ref . "'>";
				
				$my_return .= "<table width='100%' border='1' class='table_box'>\n";
				
				$my_return .= "<tr>";
				
				$my_return .= "<th colspan='4'>PROCESO: " . $ppt_nom . "</th>";
				
				$my_return .= "</tr>";
				
				$my_return .= "<tr>";
				
				$my_return .= "<th colspan='4' align='right'>";
				
				$my_return .= "<a href='#' onClick=\"my_submit('save_proceso','frm_proceso');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
				
				$my_return .= "&nbsp;&nbsp;";
				
				$my_return .= "<a href='#' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></a>";
				
				$my_return .= "</th>";
				
				$my_return .= "</tr>";
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='right' width='120px'><strong>POA</strong></td>";
				
				$my_return .= "<td>";
				
				$my_return .= "<select name=\"ppt_poa\" title='mbox'>";
				
				for($i = date ( "Y" ) - 10; $i <= date ( "Y" ) + 10; $i ++) 

				{
					
					$selected = "";
					
					if (isset ( $ppt_poa ) && intval ( $ppt_poa ) == $i) {
						$selected = "selected=\"selected\"";
					}
					
					$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
				
				}
				
				$my_return .= "</select>";
				
				$my_return .= "</td>";
				
				$my_return .= "</tr>";
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='right'><strong>Fecha de Inicio</strong></td>";
				
				$my_return .= "<td colspan='3' align='left'>";
				
				$my_return .= "<select name=\"fip_day\" title='mbox'>";
				
				for($i = 1; $i <= 31; $i ++) 

				{
					
					$selected = "";
					
					if (isset ( $fip_day ) && intval ( $fip_day ) == $i) {
						$selected = "selected=\"selected\"";
					}
					
					$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
				
				}
				
				$my_return .= "</select>";
				
				$my_return .= " - ";
				
				$my_return .= "<select name=\"fip_month\" title='mbox'>";
				
				for($i = 1; $i <= 12; $i ++) 

				{
					
					$selected = "";
					
					if (isset ( $fip_month ) && intval ( $fip_month ) == $i) {
						$selected = "selected=\"selected\"";
					}
					
					$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
				
				}
				
				$my_return .= "</select>";
				
				$my_return .= " - ";
				
				$my_return .= "<select name=\"fip_year\" title='mbox'>";
				
				for($i = date ( "Y" ) - 10; $i <= date ( "Y" ) + 10; $i ++) 

				{
					
					$selected = "";
					
					if (isset ( $fip_year ) && intval ( $fip_year ) == $i) {
						$selected = "selected=\"selected\"";
					}
					
					$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
				
				}
				
				$my_return .= "</select>";
				
				$my_return .= "</td>";
				
				$my_return .= "</tr>";
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='right'><strong>Cancelar Proceso</strong></td>";
				
				$my_return .= "<td align='left'>";
				
				$my_return .= "<select onChange=\"xajax_load_fecha_fin(this.value);\" name=\"tipo\" title='mbox'>";
				
				$my_return .= "<option value='1'>NO Cancelar</option>";
				
				$my_return .= "<option value='0'>Cancelar</option>";
				
				$my_return .= "</select>";
				
				$my_return .= "</td>";
				
				$my_return .= "</tr>";
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='right'><div id='label_ffin'></div></td>";
				
				$my_return .= "<td align='left'><div id='fec_fin'></div></td>";
				
				$my_return .= "</tr>";
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='right' width='100px'><strong>Observaciones</strong></td>";
				
				$my_return .= "<td colspan='3' align='left'><textarea rows=\"3\" name='ppt_obs' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCIÓN del Proceso" ) . "\">$ppt_obs</textarea></td>";
				
				$my_return .= "</tr>";
				
				$my_return .= "</table></form>";
				
				$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
				
				$objResponse->call ( "sm('mbox',400,290)" );
				
				//getDialogShowGRALComun($objResponse,"mbox",$my_return,"EDITANDO PROCESO",600);
			
			} else {
				
				$msg = utf8_encode ( "No se encuentran los datos del Proceso a ser editado!" );
				
				$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
			
			}
		
		}
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "del_proceso" );

/**
 * Metodo encargado de eliminar un proceso si este no tiene etapas cumplidas
 * @param integer $ppt_cod
 * @return xajaxResponse
 */

function del_proceso($ppt_cod = 0) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	if ($ppt_cod == 0) 

	{
		
		$msg = utf8_encode ( "El valor del id de proceso no es correcto!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} else {
		
		//el id que llega es correcto		

		global $str_path_inc;
		
		$dbx = new MySql ( );
		
		$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
		
		if (check_access_opc ( 47 ) == FALSE) 

		{
			
			$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR un Proceso!" );
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
		
		} else {
			
			//$objResponse->alert("eliminar el proceso nro ".$ppt_cod);			

			if (! $dbx->query ( "SELECT pet_nom,pre_cod
									FROM proyecto_etapa, proceso_etapa
									WHERE proyecto_etapa.pre_pet_cod = proceso_etapa.pet_cod
									AND proyecto_etapa.pre_ppt_cod =" . $ppt_cod . " " )) {
				
				if (! $dbx->delete ( "proyecto_proceso", "ppt_cod=" . $ppt_cod )) {
					
					$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL PROCESO: " ) . $ppt_cod );
					
					$objResponse->alert ( $dbx->str_error );
				
				} else {
					
					$objResponse->alert ( utf8_encode ( "PROCESO ELIMINADO EXITOSAMENTE: " ) );
					
					$objResponse->redirect ( "procesos.seguidos.php" );
				
				}
			
			} else {
				
				$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL PROCESO, ELIMINE PRIMERO LAS ETAPAS DEL PROCESO Nro : " ) . $ppt_cod );
				
			//$objResponse->alert($dbx->str_error);			

			}
		
		}
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_proceso" );

/**
 * Metodo encargado de guardar los datos que se tipearon en el formulario new o edit
 * @param array $data
 * @return xajaxResponse
 */

function save_proceso($data) 

{
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbz = new MySql ( );
	
	$dbx->paginate = FALSE;
	
	$objResponse = new xajaxResponse ( );
	
	$msg_error = "";
	
	if ($data ["ppt_nom"] == "") {
		$msg_error .= "- Por favor ingrese NOMBRE del proceso.\n";
	}
	if ($data ["ppt_ref"] == "") {
		$msg_error .= "- Por favor ingrese el CODIGO de REFERENCIA del proceso.\n";
	}
	
	if ($data ["fip_month"] == "" || $data ["fip_day"] == "") 

	{
		
		$msg_error .= "- Por favor ingrese Las fechas de inicio y fin del proceso!\n";
	
	}
	
	if (! checkdate ( $data ["fip_month"], $data ["fip_day"], $data ["fip_year"] )) 

	{
		
		$data ["fip_day"] = get_max_dia_mes ( $data ["fip_month"], $data ["fip_year"] );
	
	}
	
	if ($data ["tipo"] == 0) {
		
		if (! checkdate ( $data ["ffp_month"], $data ["ffp_day"], $data ["ffp_year"] )) 

		{
			
			$data ["ffp_day"] = get_max_dia_mes ( $data ["ffp_month"], $data ["ffp_year"] );
		
		}
		
		//$objResponse->alert($data["ffp_month"]."/".$data["ffp_day"]."/".$data["ffp_year"]."  primera fecha ".$data["fip_month"]."/".$data["fip_day"]."/".$data["fip_year"].'   '.(gregoriantojd($data["ffp_month"],$data["ffp_day"],$data["ffp_year"])-gregoriantojd($data["fip_month"],$data["fip_day"],$data["fip_year"])));		

		if ((gregoriantojd ( $data ["ffp_month"], $data ["ffp_day"], $data ["ffp_year"] ) - gregoriantojd ( $data ["fip_month"], $data ["fip_day"], $data ["fip_year"] )) <= 0) 

		{
			
			$msg_error .= "- Las fechas de inicio y fin de proceso son erroneas la fecha de inicio debe ser anterior a la de fin!\n";
		
		}
	
	}
	
	if (isset ( $msg_error ) && $msg_error != "") 

	{
		
		$msg_error = "Se necesitan los siguientes datos:\n" . $msg_error;
		
		$objResponse->alert ( utf8_encode ( $msg_error ) );
		
	//return $objResponse;	

	} 

	else 

	{
		
		if ($msg_error == "")
			unset ( $msg_error );
		
		if (isset ( $data ["ppt_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		$data ["ppt_fe1"] = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
		
		$fechainicio = $data ["fip_year"] . "-" . $data ["fip_month"] . "-" . $data ["fip_day"];
		
		//no se almacena la fecha de fin real por ahora		

		//podemos ver como usar esto del tipo como la opcion de cancelar el proceso o anularlo		

		if ($data ["tipo"] == 0) {
			
			$data ["ppt_fe2"] = $data ["ffp_year"] . "/" . $data ["ffp_month"] . "/" . $data ["ffp_day"];
		
		}
		
		//nace como en proceso o no concluido 0 se concluye con 1 y se anula con -1 		

		$prt_cod = $data ["ppt_prt_cod"];
		
		$ppt_nom = $data ["ppt_nom"];
		
		$module_name = basename ( __FILE__ );
		
		switch ($type) 

		{
			
			case "new" :
				
				$dates = new clsWorkDays ( );
				
				$nrodediashabilesrequerido = $dbz->getval ( "valor", "SELECT SUM(pet_ndd) AS valor FROM proceso_etapa WHERE pet_prt_cod=$prt_cod " );
				
				$data ["ppt_sta"] = 0;
				
				$fecharecibida = $dates->calculatiempo ( $fechainicio, $nrodediashabilesrequerido );
				
				$data ["ppt_fe3"] = $fecharecibida;
				
				$dbx->insert ( "proyecto_proceso" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ()) 

				{
					
					$msg_error .= "No se pudo guardar el Proceso";
					
					//$objResponse->alert ( $msg_error . $dbx->sql );
					

					$flag1 = false;
				
				} else {
					
					$flag1 = true;
				
				}
				
				break;
			
			case "edit" :
				
				$dbx->update ( "proyecto_proceso", "ppt_cod=" . $data ["ppt_cod"] );
				
				if ($data ["tipo"] == 0) {
					
					$data ["ppt_sta"] = - 1;
				
				}
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ()) 

				{
					
					$msg_error .= "No se pudo actualizar el PROCESO";
				
				}
				
				break;
		
		}
		
		if ($flag1) {
			
			/**
			 * queda completa la parte de alacenar el proceso
			 * ahora se deben crear primero las etapas y luego los requisitos
			 * del proyecto
			 */
			
			$dby = new MySql ( );
			
			$dbz = new MySql ( );
			
			$dbw = new MySql ( );
			
			$dbq = new MySql ( );
			
			$query = "SELECT MAX(ppt_cod) AS ppt_cod FROM proyecto_proceso ";
			
			$id_proceso_almacenado = $dby->getval ( "ppt_cod", $query );
			
			//$msg="Se comienza creando las etapas del proceso :\n el  id del proceso es: $id_proceso_almacenado";			

			//sacamos todas las etapas del tipo de proceso			

			$query = "SELECT pet_cod,pet_nom FROM proceso_etapa WHERE pet_prt_cod= $prt_cod  ORDER BY pet_ord";
			
			$fechain = $fechainicio;
			
			if ($dby->query ( $query )) {
				
				while ( $dby->get () ) {
					
					$pet_nom = $dby->field ( "pet_nom" );
					
					$pet_cod = $dby->field ( "pet_cod" );
					
					$observacion = "Etapa de " . $pet_nom . " del proceso $ppt_nom ";
					
					$days = $dbw->getval ( "pet_ndd", "SELECT pet_ndd FROM proceso_etapa WHERE pet_cod=$pet_cod " );
					
					$finprev = $dates->calculatiempo ( $fechain, $days );
					
					//$objResponse->alert("fecha3:".$finprev);					

					$dataproetapa = array ("pre_ppt_cod" => $id_proceso_almacenado, "pre_pet_cod" => $pet_cod, "pre_est" => 0, "pre_obs" => $observacion, "pre_fe3" => $finprev, "pre_fe1" => $fechain );
					
					$dbz->insert ( "proyecto_etapa" );
					
					foreach ( $dataproetapa as $index => $value ) {
						
						$dbz->add ( $index, htmlentities ( utf8_decode($value) ) );
					
					}
					
					$fechain = $dates->calculatiempo ( $finprev, 2 );
					
					if (! $dbz->insert ()) {
						
						//existio un error al momento de crear las etapas del proceso						

						$msg_error .= " Error al momento de crear las etapas del proceso";
					
					} else {
						
						//$msg=$msg."\n Bien creado Etapa... \n";						

						/**
						 * ahora creamos los requisitos
						 */
						
						$query2 = "SELECT MAX(pre_cod) AS pre_cod FROM proyecto_etapa ";
						
						$id_etapa_almacenada = $dbw->getval ( "pre_cod", $query2 );
						
						//$msg=$msg."\n Comienza requisito ... \n";						

						$query2 = "SELECT etr_cod,etr_nom FROM etapa_requisitos WHERE etr_pet_cod= $pet_cod ";
						
						if ($dbw->query ( $query2 )) {
							
							while ( $dbw->get () ) {
								
								$etr_cod = $dbw->field ( "etr_cod" );
								
								$etr_nom = $dbw->field ( "etr_nom" );
								
								$observations = $etr_nom . " necesario para la etapa $pet_nom";
								
								$dataetapareq = array ("prq_ppt_cod" => $id_proceso_almacenado, "prq_pre_cod" => $id_etapa_almacenada, "prq_etr_cod" => $etr_cod, "prq_cum" => 0, "prq_obs" => $observations );
								
								$dbq->insert ( "proyecto_requisito" );
								
								foreach ( $dataetapareq as $indice => $valor ) {
									
									$dbq->add ( $indice, htmlentities ( $valor ) );
								
								}
								
								if (! $dbq->insert ()) {
									
									$msg_error .= "Error al momento de crear los requisitos de la etapa $dbx->sql \n";
								
								} else {
									
								//$msg=$msg."\n Bien creado Requerimiento... \n";								

								}
							
							}
						
						}
					
					}
				
				}
			
			}
			
		//$objResponse->alert(utf8_encode($msg."YYY"));		

		}
		
		if ($msg_error == "") 

		{
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_load_procesos()', 10)" );
		
		} 

		else 

		{
			$mensaje_base = $dbx->str_error;
			
			if (preg_match ( "/(Data too long for column 'ppt_nom')/i", $mensaje_base )) 

			{
				$msg_error .= "\n- El Nombre que intenta introducir no puede ser mayor a 250 caracteres.";
			
			}
			if (preg_match ( "/(Duplicate entry)/i", $mensaje_base )) {
				$msg_error .= "\n- El Codigo o Nombre que intenta introducir ya existe.";
			
			}
			
			$objResponse->alert ( utf8_encode ( $msg_error ) );
		
		}
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "conf_del_proceso" );

/**
 * Metodo encargado de mostrar una pequenia ventana de confirmacion
 * para el eliminado de un proceso, seria bueno indicar si es posible o que debe eliminar o si no es posible
 * @param unknown_type $ppt_cod
 * @return xajaxResponse
 */

function conf_del_proceso($ppt_cod) 

{
	
	global $str_path_inc;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 47 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR procesos!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea Eliminar el proceso Nro: <br>&raquo; (" . $ppt_cod . ") " . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_proceso(" . $ppt_cod . ")\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
		//getDialogShowGRALComun($objResponse,"mbox",$my_return,"ELIMINAR PROCESO",600);
		
	}
	
	return $objResponse;

}

?>