<?php

####################################################################

# Funciones para el control de SESIONES

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//------------------------------------------------------------

//Cierra la sesión

//------------------------------------------------------------	

$xajax->registerFunction ( "salir_sistema" );

function salir_sistema() 

{
	
	global $str_path_inc;
	
	$objResponse = new xajaxResponse ( );
	
	if (isset ( $_SESSION ["var_http_ref"] ))
		unset ( $_SESSION ["var_http_ref"] );
	
	if (isset ( $_SESSION ["usuario"] ["usu_cod"] ))
		unset ( $_SESSION ["usuario"] ["usu_cod"] );
	
	if (isset ( $_SESSION ))
		unset ( $_SESSION );
	
	$objResponse->redirect ( $str_path_inc . "login.php" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Comprueba si está logeado en el sistema

//------------------------------------------------------------	

$xajax->registerFunction ( "is_logged" );
function is_logged() {
	
	$objResponse = new xajaxResponse ( );
	
	/*$base="http://".$_SERVER ['HTTP_HOST']."/simon" ;
	$accede=FALSE;
	if($base=="http://200.105.212.179/simon" || $base=="http://192.168.1.100/simon" )
		$accede=TRUE;
	*/
	if (! isset ( $_SESSION ["usuario"] ["usu_cod"] ) ) 

	{
		
		//$objResponse->alert(utf8_encode("Su sesión ha expirado, por favor vuelva a ingresar al sistema!"));		

		$objResponse->call ( "setTimeout('xajax_salir_sistema()', 100)" );
	
	} 

	else 

	{
		
		return TRUE;
	
	}
	
	return $objResponse;

}


//------------------------------------------------------------

//Actualiza la información del usuario (contraseña)

//------------------------------------------------------------

$xajax->registerFunction ( "save_usuario_pwd" );

function save_usuario_pwd($data) 

{
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$module_name = basename ( __FILE__ );
	
	$data ["usu_pas"] = trim ( $data ["usu_pas"] );
	
	if ($dbx->get ( "SELECT * FROM seg_usuarios WHERE usu_cod=" . $data ["usu_cod"] )) 

	{
		
		$old_pas = $dbx->field ( "usu_pas" );
	
	}
	
	if ($data ["usu_pas"] == "") 

	{
		
		$objResponse->alert ( "Ingrese su nuevo PASSWORD de acceso" );
	
	} 

	elseif (strval ( $data ["usu_pas"] ) != strval ( $data ["usu_pas2"] )) 

	{
		
		$objResponse->alert ( "Los passwords ingresados no son iguales!" );
	
	} 

	elseif (md5 ( $data ["usu_pas"] ) == $old_pas) 

	{
		
		$objResponse->alert ( "El password NUEVO debe ser DIFERENTE que el ANTERIOR!" );
	
	} 

	else 

	{
		
		$dbx->update ( "seg_usuarios", "usu_cod=" . $data ["usu_cod"] );
		
		$dbx->edit ( "usu_pas", md5 ( $data ["usu_pas"] ) );
		
		$dbx->edit ( "usu_fep", my_now () );
		
		$dbx->edit ( "usu_cpa", "0" );
		
		if (! $dbx->update ())
			$msg_error = "No se pudo actualizar el USUARIO";
		
		if (! isset ( $msg_error )) 

		{
			
			$objResponse->call ( "hm('box')" );
			
			$objResponse->clear ( "box", "innerHTML" );
			
			$objResponse->redirect ( "login.php" );
			
			$objResponse->alert ( "Por favor, ingrese sus nuevos datos de acceso al sistema." );
			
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

//Cancelar cambiar password

//------------------------------------------------------------

$xajax->registerFunction ( "edit_usuario_pwd_cancel" );

function edit_usuario_pwd_cancel($edit_usu_cod) 

{
	
	global $module_name;
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dbx->get ( "SELECT * FROM seg_usuarios WHERE usu_cod=$edit_usu_cod" );
	
	$objResponse->call ( "hm('box')" );
	
	$module_name = basename ( __FILE__ );
	
	if ($dbx->field ( "usu_cpa" ) == 3) 

	{
		
		$msg_error = "<strong>ACCESO PERMITIDO!</strong><br><span style=\"font-size:10px\"><em>Cargando p&aacute;gina principal...</em></span>";
		
		$_SESSION ["usuario"] ["usu_cod"] = $dbx->field ( "usu_cod" );
		
		$_SESSION ["usuario"] ["name"] = $dbx->field ( "usu_nom" ) . " " . $dbx->field ( "usu_app" ) . " " . $dbx->field ( "usu_apm" );
		
		$dbx->update ( "seg_usuarios", "usu_cod=" . $_SESSION ["usuario"] ["usu_cod"] );
		
		$dbx->edit ( "usu_fei", my_now () );
		
		$dbx->update ();
		
		$objResponse->assign ( "div_error", "innerHTML", $msg_error );
		
		$objResponse->assign ( "div_login", "innerHTML", "" );
		
		$objResponse->redirect ( "panel.php", 1 );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para editar los datos de acceso;

//------------------------------------------------------------

$xajax->registerFunction ( "edit_usuario_pwd" );

function edit_usuario_pwd($edit_usu_cod) 

{
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$module_name = basename ( __FILE__ );
	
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
	
	$my_return .= "<th colspan='4'>MI CONTRASE&Ntilde;A DE ACCESO</th>";
	
	$my_return .= "</tr>";
	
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
	
	$my_return .= "<td colspan='4' align='center'>";
	
	$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"my_submit('save_usuario_pwd','frm_usuarios');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"xajax_edit_usuario_pwd_cancel($edit_usu_cod);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table></form>";
	
	$objResponse->assign ( "box", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('box',420,130)" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Inicia la sesión en el sistema

//------------------------------------------------------------

$xajax->registerFunction ( "login_check" );

function login_check($data) 

{
	
	global $module_name;
	
	global $str_path_inc;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$user = $data ["user"];
	
	$pwd = $data ["pwd"];
	
	$module_name = basename ( __FILE__ );
	
	$sql = "SELECT * FROM seg_usuarios WHERE usu_log=\"" . addslashes ( $user ) . "\" AND usu_pas=\"" . addslashes ( md5 ( $pwd ) ) . "\"";
	//$msg_error="<span style=\"color:#FF0000\"><strong>UU".$dbx->get($sql)."</strong><br></span>";
	if ($dbx->get ( $sql )) //////////////DDDDD//if(true)
	{
		
		if ($dbx->field ( "usu_log" ) == $user && $dbx->field ( "usu_pas" ) == md5 ( $pwd )) //if(true)
{
			
			$date_now = str_replace ( "-", "", str_replace ( "/", "", my_now () ) );
			
			$date_exp = str_replace ( "-", "", str_replace ( "/", "", $dbx->field ( "usu_fec" ) ) );
			
			$date_fep = str_replace ( "-", "", str_replace ( "/", "", $dbx->field ( "usu_fep" ) ) );
			
			$usu_cod = $dbx->field ( "usu_cod" );
			
			if ($dbx->field ( "usu_est" ) != 1) 

			{
				
				$msg_error = "<span style=\"color:#FF0000\"><strong>" . $dbx->field ( "usu_est" ) . "--SU CUENTA HA SIDO DESHABILITADA!</strong><br><span style='font-size:10px;'>Para mayor informaci&oacute;n, p&oacute;ngase en contacto con el administrador.</span></span>";
			
			} 

			elseif ($dbx->field ( "usu_cca" ) == "SI" && $date_now > $date_exp) 

			{
				
				$msg_error = "<span style=\"color:#FF0000\"><strong>SU CUENTA HA CADUCADO!</strong><br><span style='font-size:10px;'>Para mayor informaci&oacute;n, p&oacute;ngase en contacto con el administrador.</span></span>";
				
			//$msg_error.=$date_now." - ".$date_exp;			

			} 

			elseif ($dbx->field ( "usu_cpa" ) == 1) 

			{
				
				$msg_error = "<span style=\"color:#FF0000\"><strong>CAMBIE SU CONTRASE&Ntilde;A!</strong><br>";
				
				$msg_error .= "<span style='font-size:10px;'>El administrador del sistema ha definido que cambie su contrase&ntilde;a<br>el pr&oacute;ximo inicio de sesi&oacute;n, para que pueda ingresar al sistema.</span></span>";
				
				$objResponse->call ( "setTimeout('xajax_edit_usuario_pwd($usu_cod)', 5000)" );
			
			} 

			elseif ($dbx->field ( "usu_cpa" ) == 3 && $date_now > $date_fep) 

			{
				
				$msg_error = "<span style=\"color:#FF0000\"><strong>CAMBIE SU CONTRASE&Ntilde;A!</strong><br>";
				
				$msg_error .= "<span style='font-size:10px;'>Para mayor seguridad el administrador del sistema ha definido<br> que cambie su contrase&ntilde;a peri&oacute;dicamente cada " . $dbx->field ( "usu_per" ) . " d&iacute;a(s).</span></span>";
				
				$objResponse->call ( "setTimeout('xajax_edit_usuario_pwd($usu_cod)', 5000)" );
			
			} 

			else 

			{
				
				if (! isset ( $msg_error ))
					unset ( $msg_error );
				
				$msg_error = "<fieldset style='width=250px;'><strong>ACCESO PERMITIDO!</strong><br><span style=\"font-size:10px\"><em>Cargando p&aacute;gina principal...</em></span></fieldset>";
				
				$_SESSION ["usuario"] ["usu_cod"] = $dbx->field ( "usu_cod" );
				
				$_SESSION ["usuario"] ["name"] = $dbx->field ( "usu_nom" ) . " " . $dbx->field ( "usu_app" ) . " " . $dbx->field ( "usu_apm" );
				
				$dbx->update ( "seg_usuarios", "usu_cod=" . $_SESSION ["usuario"] ["usu_cod"] );
				
				$dbx->edit ( "usu_fei", my_now () );
				
				$dbx->update ();
				
				$objResponse->assign ( "div_login", "innerHTML", "" );
				
				$redirect = getRedireccin ( $usu_cod, $objResponse );
				/*********LOGS DE INGRESO*************/
				
				include "modules/ControlLogs.php";
				$controLogs=new ControlLogs();
				$controLogs->registrarIngreso($usu_cod);
				/***********************************************/
				$objResponse->redirect ( $redirect );
			
			}
		
		}
	
	}
	
	if (! isset ( $msg_error ))
		$msg_error = "<span style=\"color:#FF0000\"><strong>ACCESO DENEGADO!</strong><br><span style='font-size:10px;'>Verifique sus datos y vuelva a intentarlo.</span></span>";
		
	//$msg_error.=" - ".$sql;	

	$objResponse->assign ( "div_error", "innerHTML", $msg_error );
	
	$objResponse->call ( "frm_login.user.focus()" );
	
	$objResponse->call ( "frm_login.user.select()" );
	
	return $objResponse;

}
function getRedireccin($cod_usu, $objResponse) {
	$str_path_inc="";
	$url_inicio = $str_path_inc ."login.php";
	if (check_access_opc_conUSU_COD ( 23, $cod_usu ,$objResponse) == TRUE)
		$url_inicio = $str_path_inc . "contactos.edit.php";
	else {
		if (check_access_opc_conUSU_COD ( 24, $cod_usu ,$objResponse) == TRUE)
			$url_inicio = $str_path_inc . "procesos.seguidos.php";
		else {
			if (check_access_opc_conUSU_COD ( 25, $cod_usu ,$objResponse) == TRUE)
				$url_inicio = $str_path_inc . "index.php";
			else {
				if (check_access_opc_conUSU_COD ( 26, $cod_usu ,$objResponse) == TRUE)
					$url_inicio = $str_path_inc . "reportes.php";
				else {
					if (check_access_opc_conUSU_COD ( 27, $cod_usu ,$objResponse) == TRUE)
						$url_inicio = $str_path_inc . "panel.php?menu=1";
					else {
						if (check_access_opc_conUSU_COD ( 29, $cod_usu ,$objResponse) == TRUE)
							$url_inicio = $str_path_inc . "panel.php?menu=2";
						else {
							if (check_access_opc_conUSU_COD ( 28, $cod_usu ,$objResponse) == TRUE)
								$url_inicio = $str_path_inc . "ayuda.usuario.php";
							else
							{
								if (check_access_opc_conUSU_COD (30, $cod_usu ,$objResponse) == TRUE)
								$url_inicio = $str_path_inc . "alertas.php";
								else $url_inicio = $str_path_inc . "login.php";
							}
						}
					}
				}
			}
		}
	}

	
	
		return $url_inicio;

}
function check_access_opc_conUSU_COD($opc_cod, $usu_cod) 

{
	
	$dbac_con = new MySQL ( );
	
	$sql = "SELECT plp_opc_cod AS opc_cod FROM seg_usuarios_grupos, seg_grupos, seg_privilegios_grupo ";
	
	$sql .= "WHERE plp_gru_cod=gru_cod AND usg_gru_cod=gru_cod AND plp_opc_cod=$opc_cod AND usg_usu_cod=$usu_cod";
	
	$sql .= " UNION ";
	
	$sql .= "SELECT pri_opc_cod AS opc_cod ";
	
	$sql .= "FROM seg_privilegios_individuales ";
	
	$sql .= "WHERE pri_opc_cod=$opc_cod AND pri_usu_cod=$usu_cod";
	

	if ($dbac_con->get ( $sql ))
		
		return TRUE;
	
	else
		
		return FALSE;

}

?>