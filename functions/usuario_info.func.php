<?php

####################################################################

# Funciones para el módulo USUARIOS (edición personal)

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//------------------------------------------------------------

//Carga el formulario para editar los datos generales;

//------------------------------------------------------------

$xajax->registerFunction ( "edit_usuario_info" );

function edit_usuario_info($edit_usu_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if ($dbx->get ( "SELECT * FROM seg_usuarios WHERE usu_cod=" . $edit_usu_cod )) 

	{
		
		//carga todos los datos		

		foreach ( $dbx->fields as $index => $value ) 

		{
			
			if (! is_integer ( $index )) 

			{
				
				eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
			
			}
		
		}
		
	//$objResponse->alert($dbx->sql);																						

	}
	
	$my_return = "";
	
	$my_return .= "<form name=\"frm_usuarios\" id=\"frm_usuarios\" onSubmit=\"return false;\">";
	
	$my_return .= "<input name='usu_cod' type='hidden' value='" . $edit_usu_cod . "'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='4'>MIS DATOS DE USUARIO</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='150px'><strong>Nombre</strong></td>";
	
	$my_return .= "<td colspan='3' align='left'><input name='usu_nom' value='$usu_nom' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Usuario" ) . "\"></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Apellido Paterno</strong></td>";
	
	$my_return .= "<td colspan='3' align='left'><input name='usu_app' value='$usu_app' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el APELLIDO PATERNO del Usuario" ) . "\"></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Apellido Materno</strong></td>";
	
	$my_return .= "<td colspan='3' align='left'><input name='usu_apm' value='$usu_apm' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el APELLIDO MATERNO del Usuario" ) . "\"></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Fecha de nacimiento</strong></td>";
	
	$my_return .= "<td colspan='3' align='left'>";
	
	$my_return .= "<select name=\"fen_day\" title='box'>";
	
	for($i = 1; $i <= 31; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fen_day ) && intval ( $fen_day ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= " - ";
	
	$my_return .= "<select name=\"fen_month\" title='box'>";
	
	for($i = 1; $i <= 12; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fen_month ) && intval ( $fen_month ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= " - ";
	
	$my_return .= "<select name=\"fen_year\" title='box'>";
	
	for($i = date ( "Y" ) - 80; $i <= date ( "Y" ); $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fen_year ) && intval ( $fen_year ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Direcci&oacute;n</strong></td>";
	
	$my_return .= "<td colspan='3' align='left'><input name='usu_dir' value='$usu_dir' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DIRECCI&Oacute;N del Usuario" ) . "\"></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Tel&eacute;fono</strong></td>";
	
	$my_return .= "<td align='left'><input name='usu_tel' value='$usu_tel' style='width:80px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el N&Uacute;MERO TELEF&Oacute;NICO del Usuario" ) . "\"></td>";
	
	$my_return .= "<td align='right' width='67px'><strong>Celular</strong></td>";
	
	$my_return .= "<td align='left'><input name='usu_cel' value='$usu_cel' style='width:80px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el N&Uacute;MERO DE CELULAR del Usuario" ) . "\"></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Correo Electr&oacute;nico</strong></td>";
	
	$my_return .= "<td colspan='3' align='left'><input name='usu_mai' value='$usu_mai' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el CORREO ELECTR&Oacute;NICO del Usuario" ) . "\"></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	//$objResponse->alert($usu_cpa);	

	if (isset ( $usu_cpa ) && $usu_cpa != 2) 

	{
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Login</strong></td>";
		
		$my_return .= "<td align='left' colspan='3'><input disabled='disabled' name='usu_log' value='$usu_log' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el LOGIN del Usuario" ) . "\" /></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Contrase&ntilde;a</strong></td>";
		
		$my_return .= "<td align='left' colspan='3'><input name='usu_pas' style='width:250px;' type='password' onMouseOver=\"" . get_my_tiptext ( "Ingrese la CONTRASE&Ntilde;A del Usuario" ) . "\" /></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Confirmar contrase&ntilde;a</strong></td>";
		
		$my_return .= "<td align='left' colspan='3'><input name='usu_pas2' style='width:250px;' type='password' onMouseOver=\"" . get_my_tiptext ( "Confirme la CONTRASE&Ntilde;A del Usuario" ) . "\" /></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td colspan='4' align='center'>(*) Ingrese una nueva contrase&ntilde;a si desea cambiar la actual.</td>";
		
		$my_return .= "</tr>";
	
	}
	
	$my_return .= "<td colspan='4' align='center'>";
	
	$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"my_submit('save_usuario_info','frm_usuarios');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table></form>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',420,330)" );
	
	return $objResponse;

}
//------------------------------------------------------------

//Editar datos de las alertas que llegaran al usuario;

//------------------------------------------------------------

$xajax->registerFunction ( "edit_usuario_alertas" );

function edit_usuario_alertas($edit_usu_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if ($dbx->get ( "SELECT * FROM alerta WHERE ale_usu_cod=" . $edit_usu_cod )) 

	{
		
		$ale_lun = $dbx->field ( 'ale_lun' );
		$ale_mar = $dbx->field ( 'ale_mar' );
		$ale_mie = $dbx->field ( 'ale_mie' );
		$ale_jue = $dbx->field ( 'ale_jue' );
		$ale_vie = $dbx->field ( 'ale_vie' );
		$ale_sab = $dbx->field ( 'ale_sab' );
		$ale_dom = $dbx->field ( 'ale_dom' );
	
	}
	
	$my_return = "";
	
	$my_return .= "<form name=\"5\" id=\"frm_usuario_alerta\" onSubmit=\"return false;\">";
	
	$my_return .= "<input name='ale_usu_cod' type='hidden' value='" . $edit_usu_cod . "'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='4'>CONFIGURACION DE ALERTAS</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='150px'><strong>Lunes</strong></td>";
	$chekear = "";
	if (isset ( $ale_lun ) && $ale_lun)
		$chekear = "checked";
	$my_return .= "<td colspan='3' align='left'><input name='ale_lun' type='checkbox' value='' $chekear /></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='150px'><strong>Martes</strong></td>";
	$chekear = "";
	if (isset ( $ale_mar ) && $ale_mar)
		$chekear = "checked";
	$my_return .= "<td colspan='3' align='left'><input name='ale_mar' type='checkbox' value='' $chekear /></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='150px'><strong>Miercoles</strong></td>";
	$chekear = "";
	if (isset ( $ale_mie ) && $ale_mie)
		$chekear = "checked";
	$my_return .= "<td colspan='3' align='left'><input name='ale_mie' type='checkbox' value='' $chekear /></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='150px'><strong>Jueves</strong></td>";
	$chekear = "";
	if (isset ( $ale_jue ) && $ale_jue)
		$chekear = "checked";
	$my_return .= "<td colspan='3' align='left'><input name='ale_jue' type='checkbox' value='' $chekear /></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='150px'><strong>Viernes</strong></td>";
	$chekear = "";
	if (isset ( $ale_vie ) && $ale_vie)
		$chekear = "checked";
	$my_return .= "<td colspan='3' align='left'><input name='ale_vie' type='checkbox' value='' $chekear /></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='150px'><strong>Sabado</strong></td>";
	$chekear = "";
	if (isset ( $ale_sab ) && $ale_sab)
		$chekear = "checked";
	$my_return .= "<td colspan='3' align='left'><input name='ale_sab' type='checkbox' value='' $chekear /></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='150px'><strong>Domingo</strong></td>";
	$chekear = "";
	if (isset ( $ale_dom ) && $ale_dom)
		$chekear = "checked";
	$my_return .= "<td colspan='3' align='left'><input name='ale_dom' type='checkbox' value='' $chekear /></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<td colspan='4' align='center'>";
	
	$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"my_submit('save_usuario_alerta','frm_usuario_alerta');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table></form>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',420,330)" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Actualiza la información del usuario

//------------------------------------------------------------

$xajax->registerFunction ( "save_usuario_info" );

function save_usuario_info($data) 

{
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$module_name = basename ( __FILE__ );
	
	if ($data ["usu_nom"] == "") 

	{
		
		$objResponse->call ( "frm_usuarios.usu_nom.focus()" );
		
		$objResponse->alert ( "Ingrese el NOMBRE del Usuario" );
	
	} 

	elseif (strval ( $data ["usu_pas"] ) != strval ( $data ["usu_pas2"] )) 

	{
		
		$objResponse->alert ( "Los passwords ingresados no son iguales!" );
	
	} 

	else 

	{
		
		$dbx->update ( "seg_usuarios", "usu_cod=" . $data ["usu_cod"] );
		
		if (strlen ( strval ( $data ["usu_pas"] ) ) > 0) 

		{
			
			$data ["usu_pas"] = md5 ( $data ["usu_pas"] );
			
			$dbx->edit ( "usu_pas", $data ["usu_pas"] );
		
		}
		
		$dbx->edit ( "usu_fep", my_now () );
		
		foreach ( $data as $index => $value ) 

		{
			
			if ($index != "usu_pas") 

			{
				
				$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
		
		}
		
		if (! $dbx->update ())
			$msg_error = "No se pudo actualizar el USUARIO";
		
		if (! isset ( $msg_error )) 

		{
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
		//$objResponse->call("setTimeout('xajax_load_usuarios()', 10)");		

		} 

		else 

		{
			
			$objResponse->alert ( $msg_error . "\nError encontrado:\n" . $dbx->str_error );
		
		}
	
	}
	
	return $objResponse;

}
//------------------------------------------------------------

//Actualiza las Alertas del usuario

//------------------------------------------------------------

$xajax->registerFunction ( "save_usuario_alerta" );

function save_usuario_alerta($data) 

{
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$module_name = basename ( __FILE__ );
	
	if (! isset ( $data ['ale_lun'] ) && ! isset ( $data ['ale_mar'] ) && ! isset ( $data ['ale_mie'] ) && ! isset ( $data ['ale_jue'] ) && ! isset ( $data ['ale_vie'] ) && ! isset ( $data ['ale_sab'] ) && ! isset ( $data ['ale_dom'] )) 

	{
		
		//$objResponse->call("frm_usuarios.usu_nom.focus()");		$objResponse->alert ( "Por lo menos tiene que habilitar un dia." );
	
	} else {
		$data ['ale_lun'] = getValorBooleano ( $data ['ale_lun'] );
		$data ['ale_mar'] = getValorBooleano ( $data ['ale_mar'] );
		$data ['ale_mie'] = getValorBooleano ( $data ['ale_mie'] );
		$data ['ale_jue'] = getValorBooleano ( $data ['ale_jue'] );
		$data ['ale_vie'] = getValorBooleano ( $data ['ale_vie'] );
		$data ['ale_sab'] = getValorBooleano ( $data ['ale_sab'] );
		$data ['ale_dom'] = getValorBooleano ( $data ['ale_dom'] );
		
		$dbx->update ( "alerta", "ale_usu_cod=" . $data ["ale_usu_cod"] );
		
		unset ( $data ["ale_usu_cod"] );
		
		foreach ( $data as $indice => $value ) 

		{
			
			$dbx->edit ( $indice, htmlentities ( utf8_decode ( $value ) ) );
		
		}
		
		if (! $dbx->update ())
			$msg_error = "No se pudo actualizar las Alertas del USUARIO"; //\n".$dbx->str_error."\n".$dbx->sql;		

		if (! isset ( $msg_error )) 

		{
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
		//$objResponse->call("setTimeout('xajax_load_usuarios()', 10)");		

		} 

		else 

		{
			
			$objResponse->alert ( $msg_error . "\nError encontrado:\n" . $dbx->str_error );
		
		}
	
	}
	
	return $objResponse;

}

function getValorBooleano($valor) {
	if (! isset ( $valor ))
		return 0;
	else
		return 1;
}

?>