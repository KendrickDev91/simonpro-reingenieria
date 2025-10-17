<?php

$xajax->registerFunction ( "alertasListaGralProcesos" );

function alertasListaGralProcesos() {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$my_return = "";
	
	if (check_access_opc ( 144 ) == TRUE) {
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th align='left' width='100%'>ALERTAS ASIGNADAS A PROCESOS</th>";
		
		if (check_access_opc ( 151 ) == TRUE) {
			
			$my_return .= "<td align='right'><input onClick=\"xajax_asignar_alerta(0);\" align='right' class='my_button' type='button' value='Asignar Alerta a Proceso(+)' /></td>";
		
		}
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		$my_return .= "<th>Grupo</th>";
		$my_return .= "<th>Usuario</th>";
		$my_return .= "<th>Proceso</th>";
		$my_return .= "<th>Etapa</th>";
		
		if (check_access_opc ( 145 ) == TRUE) {
			$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
		}
		if (check_access_opc ( 146 ) == TRUE) {
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
		}
		
		$my_return .= "</tr>";
		
		if ($dbx->query ( "SELECT DISTINCT(ac.`alc_cod`),buscarGrupos(ac.`alc_usu_cod`) AS grupos ,
						CONCAT(u.`usu_nom`,' ',validarTexto(u.`usu_app`),' ',validarTexto(u.`usu_apm`)) AS usuario,pro.`ppt_nom`,
						ac.`alc_pro`,ac.`alc_etp`,ac.`alc_pro`,ac.`alc_hit`,ac.`alc_fin`,ac.`alc_apt`
						FROM seg_usuarios u,alerta_config ac,proyecto_proceso pro
						WHERE u.`usu_cod`=ac.`alc_usu_cod` AND ac.`alc_ppt_cod`=pro.`ppt_cod` AND ac.`alc_prc`=1" )) {
			$n = 1;
			
			while ( $dbx->get () ) {
				$etapas = $dbx->field ( 'alc_etp' );
				if ($etapas == "1")
					$etapas = "Si";
				else
					$etapas = "No";
				
				$alc_cod = $dbx->field ( 'alc_cod' );
				
				$my_return .= "<tr><td>$n</td><td>" . $dbx->field ( 'grupos' ) . "</td><td>" . $dbx->field ( 'usuario' ) . "</td>
							<td>" . $dbx->field ( 'ppt_nom' ) . "</td><td>" . $etapas . "</td>";
				
				if (check_access_opc ( 145 ) == TRUE) {
					$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar la alerta de proceso Nro: " . $n ) . "\" onclick='xajax_asignar_alerta(0,$alc_cod);'><img src='images/editar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_modificar</td>";
				
				}
				if (check_access_opc ( 146 ) == TRUE) {
					$link_eliminar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar la alerte de proceso Nro: " . $n ) . "\" onclick='xajax_conf_del_asignar_alerta(0,$n,$alc_cod);'><img src='images/eliminar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_eliminar</td>";
				
				}
				$my_return .= "</tr>";
				
				$n ++;
			
			}
		
		} else {
			
			$my_return .= "<tr><td>Ningun PROCESO tiene alertas de usuario asignadas.</td></tr>";
		
		}
		
		$my_return .= "</table>";
		
		$my_return .= "</br>";
		
		$my_return .= "</br>";
	}
	$objResponse->clear ( "div_view_alerta_proceso", "innerHTML" );
	
	$objResponse->assign ( "div_view_alerta_proceso", "innerHTML", $my_return );
	
	return $objResponse;

}
$xajax->registerFunction ( "alertasListaGralProyectos" );

function alertasListaGralProyectos() {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$my_return = "";
	
	if (check_access_opc ( 147 ) == TRUE) {
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th align='left' width='100%'>ALERTAS ASIGNADAS A PROYECTOS</th>";
		
		if (check_access_opc ( 150 ) == TRUE) {
			
			$my_return .= "<td align='right'><input onClick=\"xajax_asignar_alerta(1);\" align='right' class='my_button' type='button' value='Asignar Alerta a Proyecto(+)' /></td>";
		
		}
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		$my_return .= "<th>Grupo</th>";
		$my_return .= "<th>Usuario</th>";
		$my_return .= "<th>Proyecto</th>";
		$my_return .= "<th>Estado</th>";
		$my_return .= "<th>Hitos</th>";
		$my_return .= "<th>Productos <br>no evaluados</th>";
		$my_return .= "<th>Financiamiento</th>";
		$my_return .= "<th>Aportes</th>";
		
		if (check_access_opc ( 148 ) == TRUE) {
			$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
		}
		if (check_access_opc ( 149 ) == TRUE) {
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
		}
		
		$my_return .= "</tr>";
		
		if ($dbx->query ( "SELECT DISTINCT(ac.`alc_cod`),buscarGrupos(ac.`alc_usu_cod`) AS grupos ,
						CONCAT(u.`usu_nom`,' ',validarTexto(u.`usu_app`),' ',validarTexto(u.`usu_apm`)) AS usuario,pro.`pro_nom`, pro.pro_id,pro.pro_sta,
						ac.`alc_pro`,ac.`alc_etp`,ac.`alc_pro`,ac.`alc_hit`,ac.`alc_fin`,ac.`alc_apt`,ac.`alc_hif`
						FROM seg_usuarios u,alerta_config ac,proyecto pro
						WHERE u.`usu_cod`=ac.`alc_usu_cod` AND ac.`alc_pro_cod`=pro.`pro_cod` AND ac.`alc_pro`=1 ORDER BY pro.pro_sta ASC,pro.pro_id ASC" )) {
			$n = 1;
			while ( $dbx->get () ) {
				$hitos = $dbx->field ( 'alc_hit' );
				if ($hitos == "1")
					$hitos = "Si";
				else
					$hitos = "No";
				$finan = $dbx->field ( 'alc_fin' );
				if ($finan == "1")
					$finan = "Si";
				else
					$finan = "No";
				$aportes = $dbx->field ( 'alc_apt' );
				if ($aportes == "1")
					$aportes = "Si";
				else
					$aportes = "No";
					
				$hitos_fecha = $dbx->field ( 'alc_hif' );
				if ($hitos_fecha == "1")
					$hitos_fecha = "Si";
				else
					$hitos_fecha = "No";
				
				$alc_cod = $dbx->field ( 'alc_cod' );
				
				$my_return .= "<tr><td>$n</td><td>" . $dbx->field ( 'grupos' ) . "</td><td>" . $dbx->field ( 'usuario' ) . "</td>
							<td>(".$dbx->field ( 'pro_id' ).")" . $dbx->field ( 'pro_nom' ) . "</td><td>" . getMyEstadoProyecto($dbx->field("pro_sta")) . "</td><td>" . $hitos_fecha . "</td><td>" . $hitos . "</td><td>" . $finan . "</td><td>" . $aportes . "</td>";
				
				if (check_access_opc ( 148 ) == TRUE) {
					$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar la alerta de proyecto Nro: " . $n ) . "\" onclick='xajax_asignar_alerta(1,$alc_cod);'><img src='images/editar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_modificar</td>";
				
				}
				if (check_access_opc ( 149 ) == TRUE) {
					$link_eliminar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar la alerte de proyecto Nro: " . $n ) . "\" onclick='xajax_conf_del_asignar_alerta(1,$n,$alc_cod);'><img src='images/eliminar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_eliminar</td>";
				
				}
				$my_return .= "</tr>";
				$n ++;
			
			}
		
		} else {
			
			$my_return .= "<tr><td>Ningun proyecto tiene alertas de usuario asignadas.</td></tr>";
		
		}
		
		$my_return .= "</table>";
		
		$my_return .= "</br>";
		
		$my_return .= "</br>";
	}
	
	$objResponse->clear ( "div_view_alerta_proyecto", "innerHTML" );
	
	$objResponse->assign ( "div_view_alerta_proyecto", "innerHTML", $my_return );
	
	return $objResponse;

}

/**********************************************************************************************************/
/***********************************ASIGNAR ALERTA**************************************************/

$xajax->registerFunction ( "asignar_alerta" );

function asignar_alerta($es_proyecto, $alc_cod) 

{
	$dbx = new MySql ( );
	$dbz = new MySql ( );
	$objResponse = new xajaxResponse ( );
	
	$my_return = "";
	
	$my_return .= "<form name=\"frm_usuario_alerta\" id=\"frm_usuario_alerta\" onSubmit=\"return false;\">";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2'>ASIGNAR ALERTAS A USUARIOS</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2' align='right'>";
	
	$my_return .= "<a href='#' onClick=\"my_submit('save_alerta_config','frm_usuario_alerta');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
	$my_return .= "</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr><td><table  cellpadding='0' cellspacing='0' class='table_box'>";
	
	$my_return .= "<tr><td>";
	
	
	
	if (isset ( $alc_cod )) {
		$my_return .= "<input name='alc_cod' type='hidden' value='$alc_cod'>";
		if ($dbx->get ( "SELECT * FROM alerta_config WHERE alc_cod=$alc_cod" )) {
			$alc_usu_cod = $dbx->field ( 'alc_usu_cod' );
			if ($dbz->get ( "SELECT usg_gru_cod FROM seg_usuarios_grupos WHERE usg_usu_cod=$alc_usu_cod LIMIT 1" ))
				$gru_cod = $dbz->field ( 'usg_gru_cod' );
			
			$alc_pro_cod = $dbx->field ( 'alc_pro_cod' );
			$alc_ppt_cod = $dbx->field ( 'alc_ppt_cod' );
			
			$alc_etp = $dbx->field ( 'alc_etp' );
			$alc_hit = $dbx->field ( 'alc_hit' );
			$alc_fin = $dbx->field ( 'alc_fin' );
			$alc_apt = $dbx->field ( 'alc_apt' );
			$alc_hif = $dbx->field ( 'alc_hif' );
		}
	
	}
	
	if ($es_proyecto)
		
		$my_return .= "<input name='es_proyecto' type='hidden' value='SI'/>";
	else
		$my_return .= "<input name='es_proyecto' type='hidden' value='NO'/>";
	
	$my_return .= "<table  cellpadding='0' cellspacing='0' class='table_box'>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Grupo:</strong> </td>";
	
	$my_return .= "<td>";
	
	$consulta = "SELECT gru_cod,gru_nom FROM seg_grupos ORDER BY gru_nom";
	
	if ($dbx->query ( $consulta )) 

	{
		
		$my_return .= "<select name='gru_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione un Grupo de Usuarios" ) . "\" onChange=\"xajax_asignar_usuario(this.value)\" >";
		
		$my_return .= "<option  value=''></option>";
		
		while ( $dbx->get () ) 

		{
			$my_return .= "<option  value='" . $dbx->field ( "gru_cod" ) . "'>" . $dbx->field ( "gru_nom" ) . "</option>";
		
		}
		
		$my_return .= "</select>";
	
	} 

	else 

	{
		
		$my_return .= "No existen grupos.";
	}
	
	$my_return .= "</td></tr>";
	
	$my_return .= "<tr><td>&nbsp;</td></tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Usuario:</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<div id=\"div_usuarios_alerta\"></div></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr><td>&nbsp;</td></tr>";
	
	if (! $es_proyecto) 

	{
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'> <strong>Procesos:</strong> </td>";
		
		$my_return .= "<td>";
		
		$consulta = "SELECT ppt_cod,ppt_ref,ppt_nom,ppt_sta FROM proyecto_proceso WHERE ppt_sta=0 ORDER BY ppt_nom";
		
		if ($dbx->query ( $consulta )) 

		{
			
			$my_return .= "<select name='alc_ppt_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione un proceso que sera relacionado con el usuario seleccionado." ) . "\" >";
			
			$my_return .= "<option  value=''></option>";
			
			while ( $dbx->get () ) 

			{
				$pro_sta = $dbx->field ( "ppt_sta" );
				$estado = "";
				switch ($pro_sta) {
					case "1" :
						$estado = "(Completado)";
						break;
					case "0" :
						$estado = "(EnProceso)";
						break;
					case "-1" :
						$estado = "(Cancelado)";
						break;
					default :
						$estado = "";
						break;
				}
				
				$selected = "";
				
				if (isset ( $alc_ppt_cod ) && $alc_ppt_cod == $dbx->field ( 'ppt_cod' ))
					$selected = "selected='selected'";
				
				$my_return .= "<option $selected value='" . $dbx->field ( "ppt_cod" ) . "'>" . truncarTexto("(".$dbx->field ( "ppt_ref" ).")". $dbx->field ( "ppt_nom" ) ,80) . "$estado</option>";
			
			}
			
			$my_return .= "</select>";
		
		} 

		else 

		{
			
			$my_return .= "No existen procesos.";
		}
		
		$my_return .= "</td></tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'> &nbsp; </td>";
		
		$my_return .= "<td>";
		
		$checked = "";
		if (isset ( $alc_etp ) && $alc_etp)
			$checked = 'checked';
		
		$my_return .= "<strong>Etapas:</strong>&nbsp;<input name='alc_etp' type='checkbox' $checked  onMouseOver=\"" . get_my_tiptext ( "Habilite esta casilla para enviar alertas de ETAPAS." ) . "\"/>";
		
		$my_return .= "</td></tr>";
		
		$my_return .= "<tr><td>&nbsp;</td></tr>";
	
	} 

	else {
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'> <strong>Proyectos:</strong> </td>";
		
		$my_return .= "<td>";
		
		$consulta = "SELECT pro_id,pro_cod,pro_nom,pro_sta FROM proyecto WHERE pro_sta=-1 OR pro_sta=1 ORDER BY pro_nom";
		
		if ($dbx->query ( $consulta )) 

		{
			
			$my_return .= "<select name='alc_pro_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione un Proyecto que se relacionara con el usuario seleccionado." ) . "\" >";
			
			$my_return .= "<option  value=''></option>";
			
			while ( $dbx->get () ) 

			{
				$pro_sta = $dbx->field ( "pro_sta" );
				$estado = "";
				switch ($pro_sta) {
					case "1" :
						$estado = "(Vigente)";
						break;
					case "-1" :
						$estado = "(EnProceso)";
						break;
					case "0" :
						$estado = "(Concluido)";
						break;
					default :
						$estado = "";
						break;
				}
				
				$selected = "";
				
				if (isset ( $alc_pro_cod ) && $alc_pro_cod == $dbx->field ( 'pro_cod' ))
					$selected = "selected='selected'";
				
				$my_return .= "<option $selected value='" . $dbx->field ( "pro_cod" ) . "'>(".$dbx->field ( "pro_id" ).")" . truncarTexto ( $dbx->field ( "pro_nom" ),50 ) . "$estado</option>";
			
			}
			
			$my_return .= "</select>";
		
		} 

		else 

		{
			
			$my_return .= "No existen proyectos.";
		}
		
		$my_return .= "</td></tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'> <strong>&nbsp;</strong> </td>";
		
		$my_return .= "<td>";
		$checked = "";
		if (isset ( $alc_hif ) && $alc_hif=="1")
			$checked = 'checked';
		
		$my_return .= "<strong>HITOS:</strong>&nbsp;<input name='alc_hif' $checked type='checkbox'  />";
		
		
		
		$checked = "";
		if (isset ( $alc_hit ) && $alc_hit=="1")
			$checked = 'checked';
		
		$my_return .= "<strong>Productos no evaluados:</strong>&nbsp;<input name='alc_hit' $checked type='checkbox'  />";
		
		$checked = "";
		if (isset ( $alc_fin ) && $alc_fin)
			$checked = 'checked';
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Planificación Financiamiento:</strong>&nbsp;<input name='alc_fin' type='checkbox'  $checked
					 onMouseOver=\"" . get_my_tiptext ( "Habilite esta casilla para enviar alertas de los FINANCIAMIENTOS PLANIFICADOS." ) . "\"/>";
		
		$checked = "";
		if (isset ( $alc_apt ) && $alc_apt)
			$checked = 'checked';
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Planificación Aportes:</strong>&nbsp;<input name='alc_apt' type='checkbox'  $checked
					 onMouseOver=\"" . get_my_tiptext ( "Habilite esta casilla para enviar alertas de los APORTES PLANIFICADOS." ) . "\"/>";
		
		$my_return .= "<td>";
		
		$my_return .= "</td></tr>";
	
	}
	
	$my_return .= "</table>";
	
	$my_return .= "</td></tr><table>";
	
	$my_return .= "</table>";
	
	$my_return .= "</form>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',750,350)" );
	if (isset ( $alc_usu_cod ) && isset ( $gru_cod ))
		$objResponse->call ( "xajax_asignar_usuario($gru_cod,$alc_usu_cod)" );
	
	return $objResponse;
}
$xajax->registerFunction ( "asignar_usuario" );

function asignar_usuario($gru_cod, $usu_cod) {
	$dbx = new MySQL ( );
	$objResponse = new xajaxResponse ( );
	
	$my_return = "";
	
	$consulta = "SELECT su.`usu_cod`,su.`usu_nom`,su.`usu_app`,su.`usu_apm` FROM `seg_usuarios` su,`seg_usuarios_grupos` sg
					WHERE sg.`usg_usu_cod`=su.`usu_cod` AND sg.`usg_gru_cod`=$gru_cod ORDER BY su.`usu_nom`";
	
	if ($dbx->query ( $consulta )) 

	{
		
		$my_return = "<select name='alc_usu_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione un Usuario" ) . "\">";
		
		while ( $dbx->get () ) 

		{
			$nombre = $dbx->field ( "usu_nom" ) . " " . $dbx->field ( "usu_app" ) . " " . $dbx->field ( "usu_apm" );
			$selected = "";
			
			if (isset ( $usu_cod ) && $usu_cod == $dbx->field ( "usu_cod" ))
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $dbx->field ( "usu_cod" ) . "'>" . $nombre . "</option>";
		
		}
		
		$my_return .= "</select>";
	
	} 

	else 

	{
		
		$my_return .= "No existen Usuarios.";
	}
	$objResponse->assign ( "div_usuarios_alerta", "innerHTML", $my_return );
	$dbx->close ();
	return $objResponse;

}

//------------------------------------------------------------


//Guarda o actualiza un registro


//------------------------------------------------------------


$xajax->registerFunction ( "save_alerta_config" );

function save_alerta_config($data) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$msg_error = "";
	
	$alc_pro_cod = $data ['alc_pro_cod'];
	
	$alc_ppt_cod = $data ['alc_ppt_cod'];
	
	$alc_usu_cod = $data ['alc_usu_cod'];
	
	$es_proyecto = $data ['es_proyecto'];
	if ($es_proyecto == "SI")
		$es_proyecto = TRUE;
	else
		$es_proyecto = FALSE;
	
	if ($data ['alc_pro_cod'] == "" && $data ['alc_ppt_cod'] == "")
		$msg_error .= "- Tiene que seleccionar un Proyecto/Proceso.\n";
	
	if ($data ['alc_usu_cod'] == "" && $data ['alc_usu_cod'] == "")
		$msg_error .= "- Tiene que seleccionar a un usuario.\n";
	
	$data_guardar = array ();
	
	$data_guardar ['alc_usu_cod'] = $alc_usu_cod;
	
	if ($msg_error == "") {
		if (isset ( $alc_pro_cod ) && $alc_pro_cod != "") {
			$data_guardar ['alc_pro_cod'] = $alc_pro_cod;
			$data_guardar ['alc_pro'] = "1";
			
			if (isset ( $data ['alc_hif'] ))
				$data_guardar ['alc_hif'] = "1";
			else
				$data_guardar ['alc_hif'] = "0";
			if (isset ( $data ['alc_hit'] ))
				$data_guardar ['alc_hit'] = "1";
			else
				$data_guardar ['alc_hit'] = "0";
			if (isset ( $data ['alc_fin'] ))
				$data_guardar ['alc_fin'] = "1";
			else
				$data_guardar ['alc_fin'] = "0";
			if (isset ( $data ['alc_apt'] ))
				$data_guardar ['alc_apt'] = "1";
			else
				$data_guardar ['alc_apt'] = "0";
			$data_guardar ['alc_prc'] = "0";
			$data_guardar ['alc_etp'] = "0";
			//$es_proyecto=TRUE;
		}
		
		if (isset ( $alc_ppt_cod ) && $alc_ppt_cod != "") {
			$data_guardar ['alc_ppt_cod'] = $alc_ppt_cod;
			$data_guardar ['alc_prc'] = "1";
			if (isset ( $data ['alc_etp'] ))
				$data_guardar ['alc_etp'] = "1";
			else
				$data_guardar ['alc_etp'] = "0";
			$data_guardar ['alc_pro'] = "0";
			$data_guardar ['alc_hif'] = "0";
			$data_guardar ['alc_hit'] = "0";
			$data_guardar ['alc_fin'] = "0";
			$data_guardar ['alc_apt'] = "0";
			//$es_proyecto=FALSE;
		}
		
		if (isset ( $data ['alc_pro_cod'] ) && (! isset ( $data ['alc_cod'] ) || $data ['alc_cod'] == "") && $dbx->get ( "SELECT ac.`alc_cod` FROM alerta_config ac WHERE  ac.alc_pro_cod=$alc_pro_cod AND ac.alc_usu_cod=$alc_usu_cod" )) {
			$msg_error .= "- El PROYECTO que selecciono ya esta relacionado con el usuario seleccionado.";
		}
		if (isset ( $data ['alc_ppt_cod'] ) && (! isset ( $data ['alc_cod'] ) || $data ['alc_cod'] == "") && $dbx->get ( "SELECT ac.`alc_cod` FROM alerta_config ac WHERE  ac.alc_ppt_cod=$alc_ppt_cod AND ac.alc_usu_cod=$alc_usu_cod" )) {
			$msg_error .= "El PROCESO que selecciono ya esta relacionado con el usuario seleccionado.";
		}
	
	}
	
	if ($msg_error == "") {
		unset ( $data ['es_proyecto'] );
		unset ( $data ['gru_cod'] );
		$alc_cod = $data ['alc_cod'];
		unset ( $data ['alc_cod'] );
		if (isset ( $alc_cod ) && $alc_cod != "") {
			$dbx->update ( "alerta_config", "alc_cod=" . $alc_cod );
			
			foreach ( $data_guardar as $index => $value ) {
				$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->update ())
			{
				$msg_error = "No se pudo actualizar la alerta.\n" . $dbx->sql;
				logError("save_alerta_config","ERROR::PROYECTO028",$msg_error,$data,NULL,$dbx->str_error,$dbx->sql);
			}
		
		} else {
			
			$dbx->insert ( "alerta_config" );
			
			foreach ( $data_guardar as $index => $value ) {
				$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->insert ())
			{
				$msg_error = "No se pudo guardar la nueva alerta.\n";
				logError("save_alerta_config","ERROR::PROYECTO029",$msg_error,$data,NULL,$dbx->str_error,$dbx->sql);
			}
		}
	
	}
	
	if ($msg_error == "") 

	{
		
		$objResponse->call ( "hm('box')" );
		
		$objResponse->clear ( "box", "innerHTML" );
		if ($es_proyecto)
			
			$objResponse->call ( "setTimeout('xajax_alertasListaGralProyectos()', 10)" );
		else
			$objResponse->call ( "setTimeout('xajax_alertasListaGralProcesos()', 10)" );
	
	} 

	else 

	{
		
		$objResponse->alert ( utf8_encode ( $msg_error ) );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "conf_del_asignar_alerta" );

function conf_del_asignar_alerta($es_proyecto, $n, $alc_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Desea eliminar la ALERTA Nro: $n" . "?";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_asignar_alerta($es_proyecto,$alc_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "box", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('box',315,70)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "del_asignar_alerta" );

function del_asignar_alerta($es_proyecto, $alc_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (! $dbx->delete ( "alerta_config", "alc_cod=" . $alc_cod )) {
		
		$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR LA ALERTA" ) );
		
		$objResponse->alert ( $dbx->str_error );
	
	} else {
		
		if ($es_proyecto)
			$objResponse->call ( "setTimeout('xajax_alertasListaGralProyectos()', 10)" );
		else
			$objResponse->call ( "setTimeout('xajax_alertasListaGralProcesos()', 10)" );
	
	}
	
	return $objResponse;

}

function redimensinarTexto($texto) {
	$texto_aux = "";
	if (strlen ( $texto ) > 80)
		$texto_aux = substr ( $texto, 0, 79 ) . "...";
	else
		$texto_aux = $texto;
	
	return $texto_aux;
}
?>