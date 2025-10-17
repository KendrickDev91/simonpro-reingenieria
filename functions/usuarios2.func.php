<?php

####################################################################

# Funciones para el módulo USUARIOS

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//------------------------------------------------------------

//Carga los datos

//------------------------------------------------------------

$xajax->registerFunction ( "load_usuarios" );

function load_usuarios($page = -1) 

{
	
	if ($page > 0) {
		$_SESSION ["usuarios_page"] = $page;
	}
	
	if (! isset ( $_SESSION ["usuarios_page"] )) {
		$_SESSION ["usuarios_page"] = 1;
	}
	
	$dbx = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	$dbx->page_size = 10;
	
	$dbx->page = $_SESSION ["usuarios_page"];
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! isset ( $_SESSION ["usuarios_search"] ))
		$_SESSION ["usuarios_search"] = "";
	
	if (check_access_opc ( 12 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para visualizar el listado de usuarios";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$filter_adm = "usu_cod>=0";
		
		if ($_SESSION ["usuario"] ["usu_cod"] > 1) 

		{
			
			$filter_adm = "usu_cod>1";
		
		}
		
		if ($dbx->query ( "SELECT * FROM seg_usuarios WHERE " . $filter_adm . " " . $_SESSION ["usuarios_search"] . " ORDER BY usu_app ASC" )) 

		{
			
			$my_return = "";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			$my_return .= "<th width='50px'>C&Oacute;D.</th>\n";
			
			$my_return .= "<th>NOMBRE</th>";
			
			$my_return .= "<th>LOGIN</th>";
			
			$my_return .= "<th>ESTADO</th>";
			
			if (check_access_opc ( 22 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			}
			
			if (check_access_opc ( 13 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
			
			}
			
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			while ( $dbx->get () ) 

			{
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='center'>" . $n ++ . "</td>";
				
				$my_return .= "<td align='center'>" . $dbx->field ( "usu_cod" ) . "</td>";
				
				$my_return .= "<td>" . get_name ( $dbx->field ( "usu_app" ), $dbx->field ( "usu_apm" ), $dbx->field ( "usu_nom" ) ) . "</td>";
				
				$my_return .= "<td>" . $dbx->field ( "usu_log" ) . "&nbsp;</td>";
				
				$estado = "";
				
				switch ($dbx->field ( "usu_est" )) 

				{
					
					case 0 :
						$estado = "Deshabilitado";
						break;
					
					case 1 :
						$estado = "Habilitado";
						break;
				
				}
				
				$my_return .= "<td>" . $estado . "&nbsp;</td>";
				
				if (check_access_opc ( 22 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Editar el Usuario: " . $dbx->field ( "usu_nom" ) ) . "\" href='#' onclick='xajax_edit_usuario(" . $dbx->field ( "usu_cod" ) . ")'><img src='images/editar.gif' border='0' /></a></td>";
				
				}
				
				if (check_access_opc ( 13 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Eliminar el Usuario: " . $dbx->field ( "usu_nom" ) ) . "\" href='#' onclick='xajax_conf_del_usuarios(" . $dbx->field ( "usu_cod" ) . ")'><img src='images/eliminar.gif' border='0' /></a></td>";
				
				}
				
				$my_return .= "</tr>";
			
			}
			
			$my_return .= "</table>";
			
			$_SESSION ["usuarios_page"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			if (isset ( $_SESSION ["usuarios_str_search"] ))
				$my_paginate .= " encontrados";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["usuarios_page"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["usuarios_page"] - 1) ) . "\" href='#' onclick='xajax_load_usuarios(" . ($_SESSION ["usuarios_page"] - 1) . ")'><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["usuarios_page"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["usuarios_page"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["usuarios_page"] + 1) ) . "\" href='#' onclick='xajax_load_usuarios(" . ($_SESSION ["usuarios_page"] + 1) . ")'><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			$objResponse->assign ( "div_pag", "innerHTML", $my_paginate );
		
		} 

		else 

		{
			
			$my_return = "NO SE ENCONTRARON REGISTROS DE USUARIOS!";
			
			//$objResponse->alert($my_return);						

			//$objResponse->alert($dbx->sql);			

			$my_return = "<span class='txt_error'>" . $my_return . "</span>";
		
		}
		
		$m_search [] = "xxx_todos";
		$l_search [] = "Todos";
		
		$m_search [] = "usu_cod";
		$l_search [] = "C&oacute;digo";
		
		$m_search [] = "usu_nom";
		$l_search [] = "Nombre";
		
		$m_search [] = "usu_app";
		$l_search [] = "Paterno";
		
		$m_search [] = "usu_apm";
		$l_search [] = "Materno";
		
		$m_search [] = "usu_log";
		$l_search [] = "Login";
		
		$my_search = "";
		
		$my_search .= "<table width='95%' border=0><tr><td align='center'>";
		
		$my_search .= "<span class='txt_normal'>Buscar ";
		
		$my_search_val = "";
		if (isset ( $_SESSION ["usuarios_str_search"] ))
			$my_search_val = $_SESSION ["usuarios_str_search"];
		
		$my_search .= "<input type='text' id='txt_search' value='$my_search_val'>";
		
		$my_search .= " por";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<select id='x_col'>";
		
		for($i = 0; $i < count ( $m_search ); $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $_SESSION ["usuarios_x_col"] ) && $_SESSION ["usuarios_x_col"] == $m_search [$i])
				$selected = "selected='selected'";
			
			$my_search .= "<option value='" . $m_search [$i] . "'>" . $l_search [$i] . "</option>";
		
		}
		
		$my_search .= "</select>";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<input onClick=\"xajax_search_usuarios(getElementById('x_col').value,getElementById('txt_search').value);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para BUSCAR" ) . "\" class='btn_normal' type='button' value='Iniciar B&uacute;squeda'>";
		
		$my_search .= "</span>";
		
		$my_search .= "</tr></table>";
		
		$objResponse->call ( "setTimeout('xajax_clear_usuarios_data_tmp()', 10)" );
		
		$objResponse->assign ( "div_title", "innerHTML", "<strong>USUARIOS</strong>" );
		
		$objResponse->assign ( "div_search", "innerHTML", $my_search );
		
		$objResponse->assign ( "div_view", "innerHTML", $my_return );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Filtro de búsqueda

//------------------------------------------------------------

$xajax->registerFunction ( "search_usuarios" );

function search_usuarios($x_col, $str_search) 

{
	
	$objResponse = new xajaxResponse ( );
	
	$str_search = trim ( $str_search );
	
	if ($str_search == "") 

	{
		
		$_SESSION ["usuarios_search"] = "";
		
		$_SESSION ["usuarios_str_search"] = "";
		
		$_SESSION ["usuarios_x_col"] = "";
		
		unset ( $_SESSION ["usuarios_str_search"] );
	
	} 

	else 

	{
		if ($x_col == "xxx_todos") 

		{
			
			$m_search [] = "usu_cod";
			
			$m_search [] = "usu_nom";
			
			$m_search [] = "usu_app";
			
			$m_search [] = "usu_apm";
			
			$m_search [] = "usu_log";
			
			$_SESSION ["usuarios_search"] = " AND (";
			
			for($i = 0; $i < count ( $m_search ); $i ++) 

			{
				
				$_SESSION ["usuarios_search"] .= " " . $m_search [$i] . " LIKE '%" . $str_search . "%' OR";
			
			}
			
			$_SESSION ["usuarios_search"] = substr ( $_SESSION ["usuarios_search"], 0, strlen ( $_SESSION ["usuarios_search"] ) - 3 );
			
			$_SESSION ["usuarios_search"] .= ")";
		
		} 

		else 

		{
			
			$_SESSION ["usuarios_search"] = " AND " . $x_col . " LIKE '%" . $str_search . "%'";
		
		}
		
		$_SESSION ["usuarios_str_search"] = $str_search;
		
		$_SESSION ["usuarios_x_col"] = $x_col;
	
	}
	
	$objResponse->call ( "setTimeout('xajax_load_usuarios()', 1)" );
	
	return $objResponse;

}
//------------------------------------------------------------


//REDIRECCIONAR SEGUN PESTANIA


//----
$xajax->registerFunction ( "save_datos_gral" );
function save_datos_gral($data, $save_all = false) 
{	
	$objResponse = new xajaxResponse ( );
//	$objResponse->alert("save_datos_gral");
	$data["pestania"]="general";
	save_tmp_cuenta($data,$save_all,$objResponse);
	return $objResponse;
}
$xajax->registerFunction ( "save_datos_cuenta" );
function save_datos_cuenta($data, $save_all = false) 
{	
	$objResponse = new xajaxResponse ( );
//	$objResponse->alert("save_datos_cuenta");
	$data["pestania"]="cuenta";
	save_tmp_cuenta($data,$save_all,$objResponse);
	return $objResponse;
}
$xajax->registerFunction ( "save_datos_grupo" );
function save_datos_grupo($data, $save_all = false) 
{	
	$objResponse = new xajaxResponse ( );
//	$objResponse->alert("save_datos_grupo");
	$data["pestania"]="grupo";
	save_tmp_cuenta($data,$save_all,$objResponse);
	return $objResponse;
}
$xajax->registerFunction ( "save_datos_individual" );
function save_datos_individual($data, $save_all = false) 
{	
	$objResponse = new xajaxResponse ( );
//	$objResponse->alert("save_datos_individual");
	$data["pestania"]="individual";
	save_tmp_cuenta($data,$save_all,$objResponse);
	return $objResponse;
}

//------------------------------------------------------------

//Guarda o actualiza los datos generales

//------------------------------------------------------------

$xajax->registerFunction ( "save_tmp_general" );

function save_tmp_general($data, $save_all = false,$objR=NULL) 

{
	
	if(isset($objR))
		$objResponse =$objR;
	else $objResponse = new xajaxResponse ( );
	
	$_SESSION ["usuarios"] ["data_general"] = $data;
	
	switch ($data ["pestania"]) 

	{
		
		case "general" :
			$objResponse->call ( "setTimeout('xajax_edit_usuario()', 1)" );
			break;
		
		case "cuenta" :
			$objResponse->call ( "setTimeout('xajax_edit_usuario_cuenta()', 1)" );
			break;
		
		case "grupo" :
			$objResponse->call ( "setTimeout('xajax_edit_usuario_grupo()', 1)" );
			break;
		
		case "individual" :
			$objResponse->call ( "setTimeout('xajax_edit_usuario_individual()', 1)" );
			break;
	
	}
	
	if ($save_all == true)
		$objResponse->call ( "xajax_save_usuarios()" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Guarda o actualiza los datos de la cuenta

//------------------------------------------------------------

$xajax->registerFunction ( "save_tmp_cuenta" );

function save_tmp_cuenta($data, $save_all = false,$objR=NULL) 

{
	if(isset($objR))
		$objResponse =$objR;
	else $objResponse = new xajaxResponse ( );
	
	
/*	$val ="";
	foreach ($data as $index=>$valor)
	{
		$val.="$index=>$valor\n";
	}
	$objResponse->alert($val);*/
//	$_SESSION ["usuarios"] ["data_cuenta"] = $data;
	
	
	//$objResponse->alert($data ["clickTab"]);	

	switch ($data ["pestania"]) 

	{
		
		case "general" :
			$_SESSION ["usuarios"] ["data_general"] = $data;
			$objResponse->call ( "xajax_edit_usuario()" );
			break;
		
		case "cuenta" :
			$_SESSION ["usuarios"] ["data_cuenta"] = $data;
			$objResponse->call ( "xajax_edit_usuario_cuenta()" );
			break;
		
		case "grupo" :
			$_SESSION ["usuarios"] ["data_grupo"] = $data;
			$objResponse->call ( "xajax_edit_usuario_grupo()" );
			break;
		
		case "individual" :
			$_SESSION ["usuarios"] ["data_individual"] = $data;
			$objResponse->call ( "xajax_edit_usuario_individual()" );
			break;
	
	}
	
	if ($save_all == true)
		$objResponse->call ( "setTimeout('xajax_save_usuarios()', 10)" );
	
	//return $objResponse;

}

//------------------------------------------------------------

//Guarda o actualiza los datos de los grupos

//------------------------------------------------------------

$xajax->registerFunction ( "save_tmp_grupo" );

function save_tmp_grupo($data, $save_all = false,$objR=NULL) 

{
	
	if(isset($objR))
		$objResponse =$objR;
	else $objResponse = new xajaxResponse ( );
	
	$_SESSION ["usuarios"] ["data_grupo"] = $data;
	
	switch ($data ["pestania"]) 

	{
		
		case "general" :
			$objResponse->call ( "setTimeout('xajax_edit_usuario()', 1)" );
			break;
		
		case "cuenta" :
			$objResponse->call ( "setTimeout('xajax_edit_usuario_cuenta()', 1)" );
			break;
		
		case "grupo" :
			$objResponse->call ( "setTimeout('xajax_edit_usuario_grupo()', 1)" );
			break;
		
		case "individual" :
			$objResponse->call ( "setTimeout('xajax_edit_usuario_individual()', 1)" );
			break;
	
	}
	
	if ($save_all == true)
		$objResponse->call ( "setTimeout('xajax_save_usuarios()', 10)" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Guarda o actualiza los datos los permisos individuales

//------------------------------------------------------------

$xajax->registerFunction ( "save_tmp_individual" );

function save_tmp_individual($data, $save_all = false,$objR=NULL) 

{
	
	if(isset($objR))
		$objResponse =$objR;
	else $objResponse = new xajaxResponse ( );
	
	$_SESSION ["usuarios"] ["data_individual"] = $data;
	
	switch ($data ["pestania"]) 

	{
		
		case "general" :
			$objResponse->call ( "setTimeout('xajax_edit_usuario()', 1)" );
			break;
		
		case "cuenta" :
			$objResponse->call ( "setTimeout('xajax_edit_usuario_cuenta()', 1)" );
			break;
		
		case "grupo" :
			$objResponse->call ( "setTimeout('xajax_edit_usuario_grupo()', 1)" );
			break;
		
		case "individual" :
			$objResponse->call ( "setTimeout('xajax_edit_usuario_individual()', 1)" );
			break;
	
	}
	
	if ($save_all == true)
		$objResponse->call ( "setTimeout('xajax_save_usuarios()', 10)" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Borra los datos temporales

//------------------------------------------------------------

$xajax->registerFunction ( "clear_usuarios_data_tmp" );

function clear_usuarios_data_tmp() 

{
	$objResponse = new xajaxResponse ( );
	if (isset ( $_SESSION ["usuarios"] ["data_general"] ))
		unset ( $_SESSION ["usuarios"] ["data_general"] );
	
	if (isset ( $_SESSION ["usuarios"] ["data_cuenta"] ))
		unset ( $_SESSION ["usuarios"] ["data_cuenta"] );
	
	if (isset ( $_SESSION ["usuarios"] ["data_grupo"] ))
		unset ( $_SESSION ["usuarios"] ["data_grupo"] );
	
	if (isset ( $_SESSION ["usuarios"] ["data_individual"] ))
		unset ( $_SESSION ["usuarios"] ["data_individual"] );
	
	if (isset ( $_SESSION ["usuarios"] ["edit_usuario"] ))
		unset ( $_SESSION ["usuarios"] ["edit_usuario"] );
		
	$objResponse->call ("$('#box').dialog('destroy')");
	return $objResponse;

}

//------------------------------------------------------------

//Guarda o actualiza un registro

//------------------------------------------------------------

$xajax->registerFunction ( "save_usuarios" );

function save_usuarios() 

{
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$is_set_error = FALSE;
	
	$msg_error = "";
	
	$module_name = basename ( __FILE__ );
	
	if (isset ( $_SESSION ["usuarios"] ["data_general"] )) 

	{
		
		$data = $_SESSION ["usuarios"] ["data_general"];
		
		if ($data ["usu_nom"] == "")
			$msg_error .= "- Ingrese el NOMBRE del Usuario\n";
	
	} 

	else 

	{
		
		$msg_error .= "- No ha ingresado los datos generales del usuario!\n";
	
	}
	
	if (isset ( $_SESSION ["usuarios"] ["data_cuenta"] )) 

	{
		
		$data = $_SESSION ["usuarios"] ["data_cuenta"];
		
		if (strval ( $data ["usu_log"] ) == "")
			$msg_error .= "- Ingrese el LOGIN del Usuario\n";
		
		if (! isset ( $_SESSION ["usuarios"] ["edit_usuario"] )) 

		{
			
			if (strval ( $data ["usu_pas"] ) == "")
				$msg_error .= "- Ingrese el PASSWORD del Usuario\n";
		
		}
		
		if (strval ( $data ["usu_pas"] ) != strval ( $data ["usu_pas2"] ))
			$msg_error .= "- Los passwords ingresados no son iguales!\n";
		
	//$msg_error.=$data["usu_pas"]." - ".$data["usu_pas2"]."\n";	

	} 

	else 

	{
		
		$msg_error .= "- No ha ingresado los datos de la cuenta del usuario!\n";
	
	}
	
	if (isset ( $_SESSION ["usuarios"] ["data_grupo"] )) 

	{
		
		$data = $_SESSION ["usuarios"] ["data_grupo"];
		
		$no_selected_grupo = TRUE;
		
		foreach ( $data as $variable => $value ) 

		{
			
			//$objResponse->alert($variable);			

			if (strstr ( $variable, "chk_gru" ) != FALSE)
				$no_selected_grupo = FALSE;
		
		}
		
		if ($no_selected_grupo == TRUE)
			$msg_error .= "- No ha seleccionado el grupo al que pertenece el usuario!\n";
	
	} 

	else 

	{
		
		$msg_error .= "- No ha seleccionado el grupo al que pertenece el usuario!\n";
	
	}
	
	if (isset ( $msg_error ) && $msg_error != "") 

	{
		
		$msg_error = "Se necesitan los siguientes datos:\n" . $msg_error;
		
		$objResponse->alert ( $msg_error );
	
	} 

	else 

	{
		
		if (isset ( $msg_error ))
			unset ( $msg_error );
		
		if (isset ( $_SESSION ["usuarios"] ["edit_usuario"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		switch ($type) 

		{
			
			case "new" :
				
				//guaerda los datos generales				

				$data = $_SESSION ["usuarios"] ["data_general"];
				
				$dbx->insert ( "seg_usuarios" );
				
				$dbx->add ( "usu_fen", $data ["fen_year"] . "/" . $data ["fen_month"] . "/" . $data ["fen_day"] );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				//guarda los datos de la cuenta				

				$data = $_SESSION ["usuarios"] ["data_cuenta"];
				
				$dbx->add ( "usu_fec", $data ["fec_year"] . "/" . $data ["fec_month"] . "/" . $data ["fec_day"] );
				
				$dbx->add ( "usu_fep", my_now () );
				
				$dbx->add ( "usu_fe1", my_now () );
				
				if (strval ( $data ["usu_est"] ) == 0)
					$dbx->add ( "usu_fe2", my_now () );
				
				$data ["usu_pas"] = md5 ( $data ["usu_pas"] );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ()) 

				{
					
					$msg_error = "No se pudo guardar el USUARIO";
				
				} 

				else 

				{
					
					//Guarda la asignación de grupos					

					$usg_usu_cod = mysql_insert_id ();
					
					$data = $_SESSION ["usuarios"] ["data_grupo"];
					
					foreach ( $data as $variable => $value ) 

					{
						
						if (strstr ( $variable, "chk_gru" ) != FALSE) 

						{
							
							$dbx->insert ( "seg_usuarios_grupos" );
							
							$dbx->add ( "usg_usu_cod", htmlentities ( utf8_decode ( $usg_usu_cod ) ) );
							
							$dbx->add ( "usg_gru_cod", htmlentities ( utf8_decode ( $value ) ) );
							
							if (! $dbx->insert ())
								$msg_error = "No se pudo asignar el(os) grupo(s) al usuario";
						
						}
					
					}
					
					// Guarda los permisos individuales					

					if (isset ( $_SESSION ["usuarios"] ["data_individual"] )) 

					{
						
						$pri_usu_cod = $usg_usu_cod;
						
						$data = $_SESSION ["usuarios"] ["data_individual"];
						
						$msg_error = "";
						
						foreach ( $data as $index => $value ) 

						{
							
							if (substr ( $index, 0, 7 ) == "chk_opc") 

							{
								
								if ($dbx->get ( "SELECT * FROM seg_opciones WHERE opc_cod=" . $value )) 

								{
									
									$pri_tio_cod = $dbx->field ( "opc_tio_cod" );
									
									$pri_obj_cod = $dbx->field ( "opc_obj_cod" );
									
									$dbx->insert ( "seg_privilegios_individuales" );
									
									$dbx->add ( "pri_usu_cod", $pri_usu_cod );
									
									$dbx->add ( "pri_tio_cod", $pri_tio_cod );
									
									$dbx->add ( "pri_obj_cod", $pri_obj_cod );
									
									$dbx->add ( "pri_opc_cod", $value );
									
									$dbx->add ( "pri_pri", "SI" );
									
									if (! $dbx->insert ()) 

									{
										
										$msg_error .= "No se pudo guardar la OPCI&Oacute;N " . $index . ": " . $value . "\n";
										
									//$objResponse->alert($dbx->sql);									

									}
									
								//$objResponse->alert($value);								

								}
							
							}
						
						}
						
						if ($msg_error == "")
							unset ( $msg_error );
					
					}
				
				}
				
				break;
			
			case "edit" :
				
				//edita datos generales				

				$data = $_SESSION ["usuarios"] ["data_general"];
				
				$dbx->update ( "seg_usuarios", "usu_cod=" . $_SESSION ["usuarios"] ["edit_usuario"] );
				
				$dbx->edit ( "usu_fen", $data ["fen_year"] . "/" . $data ["fen_month"] . "/" . $data ["fen_day"] );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				//edita datos de la cuenta				

				$data = $_SESSION ["usuarios"] ["data_cuenta"];
				
				$dbx->edit ( "usu_fec", $data ["fec_year"] . "/" . $data ["fec_month"] . "/" . $data ["fec_day"] );
				
				if (strval ( $data ["usu_est"] ) == 0)
					$dbx->edit ( "usu_fe2", my_now () );
				
				if (strlen ( strval ( $data ["usu_pas"] ) ) > 0) 

				{
					
					$data ["usu_pas"] = md5 ( $data ["usu_pas"] );
					
					$dbx->edit ( "usu_pas", $data ["usu_pas"] );
				
				}
				
				if (! isset ( $data ["usu_cca"] ))
					$data ["usu_cca"] = "NO";
				
				foreach ( $data as $index => $value ) 

				{
					
					if ($index != "usu_pas") 

					{
						
						$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
				
				}
				
				if (! $dbx->update ()) 

				{
					
					$msg_error = "No se pudo actualizar el USUARIO";
				
				} 

				else 

				{
					
					//edita los grupos del usuario					

					$usg_usu_cod = $_SESSION ["usuarios"] ["edit_usuario"];
					
					if ($dbx->delete ( "seg_usuarios_grupos", "usg_usu_cod=" . $usg_usu_cod )) 

					{
						
						$data = $_SESSION ["usuarios"] ["data_grupo"];
						
						foreach ( $data as $variable => $value ) 

						{
							
							if (strstr ( $variable, "chk_gru" ) != FALSE) 

							{
								
								$dbx->insert ( "seg_usuarios_grupos" );
								
								$dbx->add ( "usg_usu_cod", htmlentities ( utf8_decode ( $usg_usu_cod ) ) );
								
								$dbx->add ( "usg_gru_cod", htmlentities ( utf8_decode ( $value ) ) );
								
								if (! $dbx->insert ())
									$msg_error = "No se pudo asignar el(os) grupo(s) al usuario";
							
							}
						
						}
					
					} 

					else 

					{
						
						$msg_error = "No se pudo actualizar el(os) grupo(s) al que pertenece el usuario";
					
					}
					
					// Edita los permisos individuales					

					if (isset ( $_SESSION ["usuarios"] ["data_individual"] )) 

					{
						
						$pri_usu_cod = $usg_usu_cod;
						
						if ($dbx->delete ( "seg_privilegios_individuales", "pri_usu_cod=" . $pri_usu_cod )) 

						{
							
							$data = $_SESSION ["usuarios"] ["data_individual"];
							
							$msg_error = "";
							
							foreach ( $data as $index => $value ) 

							{
								
								if (substr ( $index, 0, 7 ) == "chk_opc") 

								{
									
									if ($dbx->get ( "SELECT * FROM seg_opciones WHERE opc_cod=" . $value )) 

									{
										
										$pri_tio_cod = $dbx->field ( "opc_tio_cod" );
										
										$pri_obj_cod = $dbx->field ( "opc_obj_cod" );
										
										$dbx->insert ( "seg_privilegios_individuales" );
										
										$dbx->add ( "pri_usu_cod", $pri_usu_cod );
										
										$dbx->add ( "pri_tio_cod", $pri_tio_cod );
										
										$dbx->add ( "pri_obj_cod", $pri_obj_cod );
										
										$dbx->add ( "pri_opc_cod", $value );
										
										$dbx->add ( "pri_pri", "SI" );
										
										if (! $dbx->insert ()) 

										{
											
											$msg_error .= "No se pudo guardar la OPCI&Oacute;N " . $index . ": " . $value . "\n";
										
										}
									
									}
								
								}
							
							}
							
							if ($msg_error == "")
								unset ( $msg_error );
						
						} 

						else 

						{
							
							$msg_error = "No se pudo actualizar el(os) privilegio(s) individuales del usuario";
						
						}
					
					}
				
				}
				
				break;
		
		}
		
		if (! isset ( $msg_error )) 

		{
			
			$objResponse->call ( "hm('box')" );
			
			$objResponse->clear ( "box", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_load_usuarios()', 10)" );
		
		} 

		else 

		{
			
			$objResponse->alert ( $msg_error . "\nError encontrado:\n" . $dbx->str_error );
		
		}
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para crear un nuevo registro (datos cuenta)

//------------------------------------------------------------

$xajax->registerFunction ( "edit_usuario_cuenta" );

function edit_usuario_cuenta() 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	
	
	if (isset ( $_SESSION ["usuarios"] ["data_cuenta"] )) 

	{
		
		$data = $_SESSION ["usuarios"] ["data_cuenta"];
		$var="";
		foreach ( $data as $variable => $value ) 

		{
			
			if (! is_integer ( $variable )) 

			{
				$var.="\$" . $variable . "=\"" . $value . "\";\n";
				eval ( "\$" . $variable . "=\"" . $value . "\";" );
			
			}
		
		}
		
		$objResponse->alert($var);	

	} 

	else 

	{
		
		$usu_log = "";
		
		$usu_pas = "";
		
		$usu_pas2 = "";
		
		$usu_cpa = 0;
		
		$usu_est = 1;
		
		$usu_per = 15;
		
		$usu_cca = "NO";
		
		$fec_year = date ( "Y" );
		
		$fec_month = date ( "m" );
		
		$fec_day = date ( "d" );
	
	}
	
	$my_return = "";
	
	$my_return .= "<form name=\"frm_usuarios\" id=\"frm_usuarios\" onSubmit=\"return false;\">";
	
	$my_return .= "<input name='clickTab' type='hidden'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th>DATOS DEL USUARIO</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='center'>";
	
	$my_return .= "<div align='center' id=\"tabs\" style='text-align:center;'>";
	
	$my_return .= "<ul>";
	
	$my_return .= "<li><a href=\"#\" onClick=\"change_value('clickTab','general');my_submit('save_datos_gral','frm_usuarios');\" title=\"Datos Generales\"><span>Datos Generales</span></a></li>";
	
	$my_return .= "<li><a href=\"#\" title=\"Datos Cuenta\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#000;\">Datos Cuenta</span></a></li>";
	
	$my_return .= "<li><a href=\"#\" onClick=\"change_value('clickTab','grupo');my_submit('save_datos_grupo','frm_usuarios');\" title=\"Miembro de\"><span>Miembro de</span></a></li>";
	
	$my_return .= "<li><a href=\"#\" onClick=\"change_value('clickTab','individual');my_submit('save_datos_individual','frm_usuarios');\" title=\"Permisos Individuales\"><span>Permisos Individuales</span></a></li>";
	
	$my_return .= "</ul>";
	
	$my_return .= "</div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	//datos de la cuenta		

	$my_return .= "<tr>";
	
	$my_return .= "<td align='center'>";
	
	$my_return .= "<fieldset  style=\"border:1px solid #999999;\">";
	
	$my_return .= "<legend><span class=\"txt_title_10\">Datos de la cuenta</span></legend>";
	
	$my_return .= "<table width='100%' border='0' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='120px'><strong>Login</strong></td>";
	
	$my_return .= "<td align='left'><input name='usu_log' value='$usu_log' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el LOGIN del Usuario" ) . "\" /></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Contrase&ntilde;a</strong></td>";
	
	$my_return .= "<td align='left'><input name='usu_pas' value='$usu_pas' style='width:250px;' type='password' onMouseOver=\"" . get_my_tiptext ( "Ingrese la CONTRASE&Ntilde;A del Usuario" ) . "\" /></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Confirmar contrase&ntilde;a</strong></td>";
	
	$my_return .= "<td align='left'><input name='usu_pas2' value='$usu_pas2' style='width:250px;' type='password' onMouseOver=\"" . get_my_tiptext ( "Confirme la CONTRASE&Ntilde;A del Usuario" ) . "\" /></td>";
	
	$my_return .= "</tr>";
	
	if (isset ( $_SESSION ["usuarios"] ["edit_usuario"] )) 

	{
		
		$my_return .= "<tr>";
		
		$my_return .= "<td colspan='2' align='center'>(*) Ingrese una nueva contrase&ntilde;a si desea cambiar la actual.</td>";
		
		$my_return .= "</tr>";
	
	}
	
	$my_return .= "</table>";
	
	$my_return .= "</fieldset>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	//opciones de la cuenta	

	$my_return .= "<tr>";
	
	$my_return .= "<td align='center'>";
	
	$my_return .= "<fieldset  style=\"border:1px solid #999999;\">";
	
	$my_return .= "<legend><span class=\"txt_title_10\">Opciones de la cuenta</span></legend>";
	
	$my_return .= "<table cellpadding='0' cellspacing='1' width='100%' border='0' class='table_box'>\n";
	
	$checked = "";
	if ($usu_cpa == 0)
		$checked = "checked='checked'";
	
	$my_return .= "<tr><td align='left'><input " . $checked . " name='usu_cpa' type='radio' value='0' onMouseOver=\"" . get_my_tiptext ( "El Usuario PUEDE CAMBIAR LA CONTRASE&Ntilde;A cuando lo desee" ) . "\"> El usuario puede cambiar la contrase&ntilde;a cuando lo desee.</td></tr>";
	
	$checked = "";
	if ($usu_cpa == 1)
		$checked = "checked='checked'";
	
	$my_return .= "<tr><td align='left'><input " . $checked . " name='usu_cpa' type='radio' value='1' onMouseOver=\"" . get_my_tiptext ( "El Usuario DEBE CAMBIAR LA CONTRASE&Ntilde;A en el siguiente inicio de sesi&oacute;n" ) . "\"> El usuario debe cambiar la contrase&ntilde;a en el siguiente inicio de sesi&oacute;n.</td></tr>";
	
	$checked = "";
	if ($usu_cpa == 2)
		$checked = "checked='checked'";
	
	$my_return .= "<tr><td align='left'><input " . $checked . " name='usu_cpa' type='radio' value='2' onMouseOver=\"" . get_my_tiptext ( "El Usuario NO PUEDE CAMBIAR LA CONTRASE&Ntilde;A" ) . "\"> El usuario NO puede cambiar la contrase&ntilde;a.</td></tr>";
	
	$checked = "";
	if ($usu_cpa == 3)
		$checked = "checked='checked'";
	
	$my_return .= "<tr><td align='left'><input " . $checked . " name='usu_cpa' type='radio' value='3' onMouseOver=\"" . get_my_tiptext ( "El Usuario DEBE CAMBIAR LA CONTRASE&Ntilde;A en X d&iacute;as" ) . "\"> El usuario debe cambiar la contrase&ntilde;a en <input name='usu_per' value='$usu_per' style='width:2em; text-align:center;font-size:10px;' maxlength='2' type='text' /> d&iacute;as.</td></tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "</fieldset>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	//estado de la cuenta	

	$my_return .= "<tr>";
	
	$my_return .= "<td align='center'>";
	
	$my_return .= "<fieldset  style=\"border:1px solid #999999;\">";
	
	$my_return .= "<legend><span class=\"txt_title_10\">Estado de la cuenta</span></legend>";
	
	$my_return .= "<table cellpadding='0' cellspacing='1' width='100%' border='0' class='table_box'>\n";
	
	$checked = "";
	if ($usu_est == 1)
		$checked = "checked='checked'";
	
	$my_return .= "<tr><td align='left'><input " . $checked . " name='usu_est' type='radio' value='1' onMouseOver=\"" . get_my_tiptext ( "Habilitado" ) . "\"> La cuenta est&aacute; habilitada.</td></tr>";
	
	$checked = "";
	if ($usu_est == 0)
		$checked = "checked='checked'";
	
	$my_return .= "<tr><td align='left'><input " . $checked . " name='usu_est' type='radio' value='0' onMouseOver=\"" . get_my_tiptext ( "Deshabilitado" ) . "\"> La cuenta est&aacute; deshabilitada.</td></tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "</fieldset>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	//cuenta que caduca	

	$my_return .= "<tr>";
	
	$my_return .= "<td align='center'>";
	
	$my_return .= "<fieldset  style=\"border:1px solid #999999;\">";
	
	$my_return .= "<legend><span class=\"txt_title_10\">Expiraci&oacute;n de la cuenta</span></legend>";
	
	$my_return .= "<table cellpadding='0' cellspacing='1' width='100%' border='0' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'>";
	
	$checked = "";
	if (isset ( $usu_cca ) && $usu_cca == "SI")
		$checked = "checked='checked'";
	
	$my_return .= "<input name='usu_cca' " . $checked . " type='checkbox' value='SI' onMouseOver=\"" . get_my_tiptext ( "La cuenta caduca" ) . "\"> La cuenta caduca en fecha: ";
	
	$my_return .= "<select name=\"fec_day\" title='box'>";
	
	for($i = 1; $i <= 31; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fec_day ) && intval ( $fec_day ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= " - ";
	
	$my_return .= "<select name=\"fec_month\" title='box'>";
	
	for($i = 1; $i <= 12; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fec_month ) && intval ( $fec_month ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= " - ";
	
	$my_return .= "<select name=\"fec_year\" title='box'>";
	
	for($i = date ( "Y" ); $i <= date ( "Y" ) + 10; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fec_year ) && intval ( $fec_year ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "</fieldset>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"xajax_save_tmp_cuenta(xajax.getFormValues('frm_usuarios'),true);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box');setTimeout('xajax_clear_usuarios_data_tmp()', 10);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table></form>";
	
	
	
	
	//$objResponse->alert($my_return);	
	getDialogShowGRALComun($objResponse,"box",$my_return,"DATOS DEL USUARIO",600);

	//$objResponse->assign ( "mbox", "innerHTML", $my_return );
	

	
	//$objResponse->call ( "sm('box',400,390)" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para los datos del grupo

//------------------------------------------------------------

$xajax->registerFunction ( "edit_usuario_grupo" );

function edit_usuario_grupo() 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (isset ( $_SESSION ["usuarios"] ["data_grupo"] )) 

	{
		
		if (isset ( $m_usuario_grupos ))
			unset ( $m_usuario_grupos );
		
		$data = $_SESSION ["usuarios"] ["data_grupo"];
		
		foreach ( $data as $variable => $value ) 

		{
			
			//$objResponse->alert($value);			

			$m_usuario_grupos [] = $value;
		
		}
		
	//$objResponse->alert($m_usuarios_grupos[0]);	

	} 

	else 

	{
		
	//$objResponse->alert("no data");	

	}
	
	$my_return = "";
	
	$my_return .= "<form name=\"frm_usuarios\" id=\"frm_usuarios\" onSubmit=\"return false;\">";
	
	$my_return .= "<input name='clickTab' type='hidden'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th>DATOS DEL USUARIO</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='center'>";
	
	$my_return .= "<div align='center' id=\"tabs\" style='text-align:center;'>";
	
	$my_return .= "<ul>";
	
	$my_return .= "<li><a href=\"#\" onClick=\"change_value('clickTab','general');my_submit('save_datos_gral','frm_usuarios');\" title=\"Datos Generales\"><span>Datos Generales</span></a></li>";
	
	$my_return .= "<li><a href=\"#\" onClick=\"change_value('clickTab','cuenta');my_submit('save_datos_cuenta','frm_usuarios');\" title=\"Datos Cuenta\"><span>Datos Cuenta</span></a></li>";
	
	$my_return .= "<li><a href=\"#\" title=\"Miembro de\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#000;\">Miembro de</span></a></li>";
	
	$my_return .= "<li><a href=\"#\" onClick=\"change_value('clickTab','individual');my_submit('save_datos_individual','frm_usuarios');\" title=\"Permisos Individuales\"><span>Permisos Individuales</span></a></li>";
	
	$my_return .= "</ul>";
	
	$my_return .= "</div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='center'>";
	
	$my_return .= "<fieldset  style=\"border:1px solid #999999;\">";
	
	$my_return .= "<legend><span class=\"txt_title_10\">Miembro de</span></legend>";
	
	$my_return .= "<table cellpadding='0' cellspacing='1' width='100%' border='0' class='table_box'>\n";
	
	$my_return .= "<tr><td>";
	
	$my_return .= "<div align='center' style='height:150px;width:100%;overflow:auto;vertical-align:top;text-align=center;'>";
	
	$filter_adm = "gru_cod>=0";
	
	if ($_SESSION ["usuario"] ["usu_cod"] > 1) 

	{
		
		$filter_adm = "gru_cod>1";
	
	}
	
	if ($dbx->query ( "SELECT * FROM seg_grupos WHERE " . $filter_adm )) 

	{
		
		$my_return .= "<table border='1' width='95%'>";
		
		$my_return .= "<th>&nbsp;</th>";
		
		$my_return .= "<th>Grupo</th>";
		
		$my_return .= "<th>Descripci&oacute;n</th>";
		
		while ( $dbx->get () ) 

		{
			
			$checked = "";
			
			if (@m_search ( $m_usuario_grupos, $dbx->field ( "gru_cod" ) ) == TRUE)
				$checked = "checked=\"checked\"";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td><input type='checkbox' " . $checked . " name='chk_gru_" . $dbx->field ( "gru_cod" ) . "' value='" . $dbx->field ( "gru_cod" ) . "'</td>";
			
			$my_return .= "<td>" . $dbx->field ( "gru_nom" ) . "</td>";
			
			$my_return .= "<td>" . $dbx->field ( "gru_des" ) . "</td>";
			
			$my_return .= "</tr>";
		
		}
		
		$my_return .= "</table>";
	
	} 

	else 

	{
		
		$objResponse->alert ( "No se encontraron GRUPOS DEFINIDOS!\nAgrege al menos un registro para poder continuar" );
		
		$objResponse->call ( "hm('box'))" );
		
		//$objResponse->call("setTimeout('xajax_new_tipo_objeto()', 10)");		

		return $objResponse;
	
	}
	
	$my_return .= "</div>";
	
	$my_return .= "</td></tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "</fieldset>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"xajax_save_tmp_grupo(xajax.getFormValues('frm_usuarios'),true);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box');setTimeout('xajax_clear_usuarios_data_tmp()', 10);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table></form>";
	
	//$objResponse->alert($my_return);	getDialogShowGRALComun($objResponse,"box",$my_return,"DATOS DEL USUARIO",600);

	//$objResponse->assign ( "box", "innerHTML", $my_return );
	
	//$objResponse->call ( "sm('box',400,250)" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para los datos de permisos individuales

//------------------------------------------------------------

$xajax->registerFunction ( "edit_usuario_individual" );

function edit_usuario_individual() 

{
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbz = new MySql ( );
	
	$dbx->paginate = FALSE;
	
	$dby->paginate = FALSE;
	
	$dbz->paginate = FALSE;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (isset ( $_SESSION ["usuarios"] ["data_individual"] )) 

	{
		
		if (isset ( $m_usuario_grupos ))
			unset ( $m_usuario_grupos );
		
		$data = $_SESSION ["usuarios"] ["data_individual"];
	
	}
	
	$my_return = "";
	
	$my_return .= "<form name=\"frm_usuarios\" id=\"frm_usuarios\" onSubmit=\"return false;\">";
	
	$my_return .= "<input name='clickTab' type='hidden'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th>DATOS DEL USUARIO</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='center'>";
	
	$my_return .= "<div align='center' id=\"tabs\" style='text-align:center;'>";
	
	$my_return .= "<ul>";
	
	$my_return .= "<li><a href=\"#\" onClick=\"change_value('clickTab','general');my_submit('save_datos_gral','frm_usuarios');\" title=\"Datos Generales\"><span>Datos Generales</span></a></li>";
	
	$my_return .= "<li><a href=\"#\" onClick=\"change_value('clickTab','cuenta');my_submit('save_datos_cuenta','frm_usuarios');\" title=\"Datos Cuenta\"><span>Datos Cuenta</span></a></li>";
	
	$my_return .= "<li><a href=\"#\" title=\"Miembro de\" onClick=\"change_value('clickTab','grupo');my_submit('save_datos_grupo','frm_usuarios');\"><span>Miembro de</span></a></li>";
	
	$my_return .= "<li><a href=\"#\" title=\"Permisos Individuales\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#000;\">Permisos Individuales</span></a></li>";
	
	$my_return .= "</ul>";
	
	$my_return .= "</div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='center'>";
	
	$my_return .= "<span class='txt_link'><a href=\"javascript: d.openAll();\">Expandir todos</a> | <a href=\"javascript: d.closeAll();\">Contraer todos</a></span>";
	
	$my_return .= "<div id='div_tree'></div>";
	
	$filter_adm = "tio_cod>=0";
	
	/*if ($_SESSION ["usuario"] ["usu_cod"] > 1) 

	{
		
		$filter_adm = "tio_cod>1";
	
	}*/
	
	if ($dbx->query ( "SELECT * FROM seg_tipos_objetos WHERE " . $filter_adm . " ORDER BY tio_nom ASC" ))
	
	{
		
		$my_script = "";
		
		$my_script .= "d = new dTree('d');\n";
		
		$chk = "NO";
		if (isset ( $data ["chk_root"] ))
			$chk = "SI";
		
		$my_script .= "d.add(0,-1,'root','$chk','Opciones Individuales de acceso');\n";
		
		$idx = 1;
		
		$idy = 0;
		
		$idz = 0;
		
		$idw = 0;
		
		while ( $dbx->get () ) 

		{
			
			$chk = "NO";
			if (isset ( $data ["chk_tio_" . $dbx->field ( "tio_cod" )] ) && $data ["chk_tio_" . $dbx->field ( "tio_cod" )] == $dbx->field ( "tio_cod" ))
				$chk = "SI";
			
			$my_script .= "d.add(" . $idx . "," . $idy . ",'tio_" . $dbx->field ( "tio_cod" ) . "','$chk','" . $dbx->field ( "tio_nom" ) . "','check_select_id(" . $idx . ",true)');\n";
			
			$idz = $idx;
			
			$idx ++;
			
			if ($dby->query ( "SELECT * FROM seg_objetos WHERE obj_tio_cod=" . $dbx->field ( "tio_cod" ) )) 

			{
				
				while ( $dby->get () ) 

				{
					$chk = "NO";
					if (isset ( $data ["chk_obj_" . $dby->field ( "obj_cod" )] ) && $data ["chk_obj_" . $dby->field ( "obj_cod" )] == $dby->field ( "obj_cod" ))
						$chk = "SI";
					
					$my_script .= "d.add(" . $idx . "," . $idz . ",'obj_" . $dby->field ( "obj_cod" ) . "','$chk','" . $dby->field ( "obj_nom" ) . "','check_select_id(" . $idx . ",true)');\n";
					
					$idw = $idx;
					
					$idx ++;
					
					if ($dbz->query ( "SELECT * FROM seg_opciones WHERE opc_tio_cod=" . $dbx->field ( "tio_cod" ) . " AND opc_obj_cod=" . $dby->field ( "obj_cod", true ) )) 

					{
						
						while ( $dbz->get () ) 

						{
							
							$chk = "NO";
							if (isset ( $data ["chk_opc_" . $dbz->field ( "opc_cod" )] ) && $data ["chk_opc_" . $dbz->field ( "opc_cod" )] == $dbz->field ( "opc_cod" ))
								$chk = "SI";
							
							$my_script .= "d.add(" . $idx . "," . $idw . ",'opc_" . $dbz->field ( "opc_cod" ) . "','$chk','" . $dbz->field ( "opc_nom" ) . "','check_select_id(" . $idx . ",true)');\n";
							
							$idx ++;
						
						}
					
					}
				
				}
			
			}
			
		//$idy++;		

		}
		
		//$objResponse->alert($my_script);		

		//$my_script."alert(d);";		

		$my_script .= "setTimeout('load_grupo_opciones_usu_tree()', 10);\n";
		
		$objResponse->script ( $my_script );
		
		$my_script = "";
		
		$my_script .= "xajax_load_grupo_opciones_usu(\"\"+d+\"\");";
		
		$objResponse->setFunction ( "load_grupo_opciones_usu_tree", "", $my_script );
	
	}
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"xajax_save_tmp_individual(xajax.getFormValues('frm_usuarios'),true);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box');setTimeout('xajax_clear_usuarios_data_tmp()', 10);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table></form>";
	
	//$objResponse->alert($my_return);	getDialogShowGRALComun($objResponse,"box",$my_return,"DATOS DEL USUARIO",600);

	//$objResponse->assign ( "box", "innerHTML", $my_return );
	
	//$objResponse->call ( "sm('box',400,250)" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el arbol de opciones

//------------------------------------------------------------

$xajax->registerFunction ( "load_grupo_opciones_usu" );

function load_grupo_opciones_usu($str_script) 

{
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	//$objResponse->alert($str_script);	

	$objResponse->assign ( "div_tree", "innerHTML", $str_script );
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para crear un nuevo registro (datos generales)

//------------------------------------------------------------

$xajax->registerFunction ( "edit_usuario" );

function edit_usuario($edit_usu_cod = -1) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$permitir_editar = FALSE;
	
	if ($edit_usu_cod > 0) 

	{
		
		if (check_access_opc ( 22 ) == FALSE) 

		{
			
			$msg = "No tiene los permisos suficientes para EDITAR Usuarios!";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} 

		else 

		{
			
			$permitir_editar = true;
			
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
				
				$_SESSION ["usuarios"] ["edit_usuario"] = $usu_cod;
				
				//carga datos generales				

				$fen_year = substr ( $usu_fen, 0, 4 );
				
				$fen_month = substr ( $usu_fen, 5, 2 );
				
				$fen_day = substr ( $usu_fen, 8, 2 );
				
				//cargar datos cuenta				

				if (isset ( $data ))
					unset ( $data );
				
				$data ["usu_log"] = $usu_log;
				
				$data ["usu_pas"] = ""; //$usu_pas;				

				$data ["usu_pas2"] = ""; //$usu_pas;				

				$data ["usu_cpa"] = $usu_cpa;
				
				$data ["usu_est"] = $usu_est;
				
				$data ["usu_per"] = $usu_per;
				
				$data ["usu_cca"] = $usu_cca;
				
				$data ["fec_year"] = substr ( $usu_fec, 0, 4 );
				
				$data ["fec_month"] = substr ( $usu_fec, 5, 2 );
				
				$data ["fec_day"] = substr ( $usu_fec, 8, 2 );
				
				$_SESSION ["usuarios"] ["data_cuenta"] = $data;
				
				//carga datos de los grupos asignados				

				if ($dbx->query ( "SELECT * FROM seg_usuarios_grupos WHERE usg_usu_cod=" . $usu_cod )) 

				{
					
					if (isset ( $data ))
						unset ( $data );
					
					while ( $dbx->get () ) 

					{
						
						$data ["chk_gru_" . $dbx->field ( "usg_gru_cod" )] = $dbx->field ( "usg_gru_cod" );
					
					}
					
					$_SESSION ["usuarios"] ["data_grupo"] = $data;
				
				}
				
				if (isset ( $data ))
					unset ( $data );
				
				if ($dbx->query ( "SELECT pri_opc_cod FROM seg_privilegios_individuales WHERE pri_usu_cod=" . $usu_cod )) 

				{
					
					while ( $dbx->get () ) 

					{
						
						$data ["chk_opc_" . $dbx->field ( "pri_opc_cod" )] = $dbx->field ( "pri_opc_cod" );
					
					}
				
				}
				
				if ($dbx->query ( "SELECT pri_obj_cod FROM seg_privilegios_individuales WHERE pri_usu_cod=" . $usu_cod . " GROUP BY pri_obj_cod" )) 

				{
					
					while ( $dbx->get () ) 

					{
						
						$data ["chk_obj_" . $dbx->field ( "pri_obj_cod" )] = $dbx->field ( "pri_obj_cod" );
					
					}
				
				}
				
				if ($dbx->query ( "SELECT pri_tio_cod FROM seg_privilegios_individuales WHERE pri_usu_cod=" . $usu_cod . " GROUP BY pri_tio_cod" )) 

				{
					
					while ( $dbx->get () ) 

					{
						
						$data ["chk_tio_" . $dbx->field ( "pri_tio_cod" )] = $dbx->field ( "pri_tio_cod" );
					
					}
				
				}
				
				if (isset ( $data ))
					$_SESSION ["usuarios"] ["data_individual"] = $data;
			
			} 

			else 

			{
				
				if (isset ( $_SESSION ["usuarios"] ["edit_usuario"] ))
					unset ( $_SESSION ["usuarios"] ["edit_usuario"] );
				
				$objResponse->alert ( "No se encontraron los datos del usuario!" );
				
				
				
			//	$objResponse->call ( "hm('box')" );
				
				$objResponse->call ( "xajax_clear_usuarios_data_tmp()" );
				
				return $objResponse;
			
			}
		
		}
	
	} 

	else 

	{
		
		if (check_access_opc ( 11 ) == FALSE && ! isset ( $_SESSION ["usuarios"] ["data_individual"] )) 

		{
			
			$msg = "No tiene los permisos suficientes para INSERTAR un nuevo Usuario!";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} 

		else 

		{
			
			$permitir_editar = true;
			
			//$objResponse->alert($edit_usu_cod);			

			if (isset ( $_SESSION ["usuarios"] ["data_general"] )) 

			{
				
				$data = $_SESSION ["usuarios"] ["data_general"];
				
				foreach ( $data as $variable => $value ) 

				{
					
					if (! is_integer ( $variable )) 

					{
						
						eval ( "\$" . $variable . "=\"" . $value . "\";" );
					
					}
				
				}
			
			} 

			else 

			{
				
				$usu_nom = "";
				
				$usu_app = "";
				
				$usu_apm = "";
				
				$fen_year = date ( "Y" );
				
				$fen_month = date ( "m" );
				
				$fen_day = date ( "d" );
				
				$usu_dir = "";
				
				$usu_tel = "";
				
				$usu_cel = "";
				
				$usu_mai = "";
			
			}
		
		}
	
	}
	
	if ($permitir_editar == TRUE) 

	{
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_usuarios\" id=\"frm_usuarios\" onSubmit=\"return false;\">";
		
		$my_return .= "<input id='clickTab' name='clickTab' type='hidden'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='4'>DATOS DEL USUARIO</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td colspan='4' align='center'>";
		
		$my_return .= "<div align='center' id=\"tabs\" style='text-align:center;'>";
		
		$my_return .= "<ul>";
		
		$my_return .= "<li><a href=\"#\" title=\"Datos Generales\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#000;\">Datos Generales</span></a></li>";
		
		$my_return .= "<li><a href=\"#\" onClick=\"change_value('clickTab','cuenta');my_submit('save_datos_cuenta','frm_usuarios');\" title=\"Datos Cuenta\"><span>Datos Cuenta</span></a></li>";
		
		$my_return .= "<li><a href=\"#\" onClick=\"change_value('clickTab','grupo');my_submit('save_datos_grupo','frm_usuarios');\" title=\"Miembro de\"><span>Miembro de</span></a></li>";
		
		$my_return .= "<li><a href=\"#\" onClick=\"change_value('clickTab','individual');my_submit('save_datos_individual','frm_usuarios');\" title=\"Permisos Individuales\"><span>Permisos Individuales</span></a></li>";
		
		$my_return .= "</ul>";
		
		$my_return .= "</div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Nombre</strong></td>";
		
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
		
		$my_return .= "<td colspan='4' align='center'>";
		
		$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"xajax_save_tmp_general(xajax.getFormValues('frm_usuarios'),true);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box');setTimeout('xajax_clear_usuarios_data_tmp()', 10);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table></form>";
		
		
		/*$my_return .= "<script>";
	
	/*$my_return .= "
			$('#tabs').tabs({
		    load: function(event, ui) {
		        $('a', ui.panel).click(function() {
		            $(ui.panel).load(this.href);
		            return false;
		        });
		    }
		});";
	
	$my_return .= "</script>";*/
	
	getDialogShowGRALComun($objResponse,"box",$my_return,"DATOS DEL USUARIO",600);
	
		//$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		//$objResponse->call ( "sm('box',400,230)" );
		
		
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Elimina un registro

//------------------------------------------------------------

$xajax->registerFunction ( "del_usuarios" );

function del_usuarios($usu_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! $dbx->delete ( "seg_usuarios", "usu_cod=" . $usu_cod )) 

	{
		
		$objResponse->alert ( "NO SE PUDO ELIMINAR EL USUARIO: " . $usu_cod );
	
	} 

	else 

	{
		
		$objResponse->call ( "setTimeout('xajax_load_usuarios()', 10)" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Confirmación para eliminar un registro

//------------------------------------------------------------

$xajax->registerFunction ( "conf_del_usuarios" );

function conf_del_usuarios($usu_cod) 

{
	
	global $str_path_inc;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 13 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para ELIMINAR Usuarios!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$usu_nom = "";
		
		if ($dbx->get ( "SELECT * FROM seg_usuarios WHERE usu_cod=" . $usu_cod )) 

		{
			
			$usu_nom = get_name ( $dbx->field ( "usu_app" ), $dbx->field ( "usu_apm" ), $dbx->field ( "usu_nom" ) );
		
		}
		
		if ($usu_cod == 1) 

		{
			
			$msg = utf8_encode ( "No puede eliminar la cuenta de Configuración del Sistema!" );
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} 

		elseif ($_SESSION ["usuario"] ["usu_cod"] == $usu_cod) 

		{
			
			$msg = "Usted no puede eliminar su propia cuenta!";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} 

		else 

		{
			
			$my_return = "";
			
			$my_return .= "<table border='0' width='100%'>";
			
			$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
			
			$my_return .= "<tr><td><span class='txt_normal'>";
			
			$my_return .= "&iquest;Desea eliminar al Usuario:<br>&raquo; (" . $usu_cod . ") " . $usu_nom . "?";
			
			$my_return .= "</span></tr></td>";
			
			$my_return .= "<tr><td align='center'>";
			
			$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_usuarios(" . $usu_cod . ")\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
			
			$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
			
			$my_return .= "</tr><td/>";
			
			$my_return .= "</table>";
			
			$objResponse->assign ( "box", "innerHTML", $my_return );
			
			$objResponse->call ( "sm('box',315,70)" );
		
		}
	
	}
	
	return $objResponse;

}

?>