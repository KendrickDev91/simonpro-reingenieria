<?php

####################################################################

# Funciones para el módulo GRUPO

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//------------------------------------------------------------

//Carga los datos

//------------------------------------------------------------

$xajax->registerFunction ( "load_grupo" );

function load_grupo($page = -1) 

{
	
	if ($page > 0) {
		$_SESSION ["grupo"] ["page"] = $page;
	}
	
	if (! isset ( $_SESSION ["grupo"] ["page"] )) {
		$_SESSION ["grupo"] ["page"] = 1;
	}
	
	$dbx = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	$dbx->page_size = 10;
	
	$dbx->page = $_SESSION ["grupo"] ["page"];
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! isset ( $_SESSION ["grupo_search"] ))
		$_SESSION ["grupo_search"] = "";
	
	if (check_access_opc ( 10 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para visualizar el listado de Grupos";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$filter_adm = "gru_cod>=0";
		
		if ($_SESSION ["usuario"] ["usu_cod"] > 1) 

		{
			
			$filter_adm = "gru_cod>1";
		
		}
		
		if ($dbx->query ( "SELECT * FROM seg_grupos WHERE " . $filter_adm . " " . $_SESSION ["grupo_search"] . " ORDER BY gru_nom ASC" )) 

		{
			
			$my_return = "";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			$my_return .= "<th width='50px'>C&Oacute;D.</th>\n";
			
			$my_return .= "<th>NOMBRE</th>";
			
			$my_return .= "<th>DESCRIPCI&Oacute;N</th>";
			
			if (check_access_opc ( 21 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			}
			
			if (check_access_opc ( 14 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
			
			}
			
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			while ( $dbx->get () ) 

			{
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='center'>" . $n ++ . "</td>";
				
				$my_return .= "<td align='center'>" . $dbx->field ( "gru_cod" ) . "</td>";
				
				$my_return .= "<td>" . $dbx->field ( "gru_nom" ) . "</td><td>" . $dbx->field ( "gru_des" ) . "&nbsp;</td>";
				
				if (check_access_opc ( 21 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Editar el Grupo: " . $dbx->field ( "gru_nom" ) ) . "\" href='#' onclick='xajax_edit_grupo(" . $dbx->field ( "gru_cod" ) . ")'><img src='images/editar.gif' border='0' /></a></td>";
				
				}
				
				if (check_access_opc ( 14 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Eliminar el Grupo: " . $dbx->field ( "gru_nom" ) ) . "\" href='#' onclick='xajax_conf_del_grupo(" . $dbx->field ( "gru_cod" ) . ")'><img src='images/eliminar.gif' border='0' /></a></td>";
				
				}
				
				$my_return .= "</tr>";
			
			}
			
			$my_return .= "</table>";
			
			$_SESSION ["grupo"] ["page"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			if (isset ( $_SESSION ["grupo_str_search"] ))
				$my_paginate .= " encontrados";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["grupo"] ["page"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["grupo"] ["page"] - 1) ) . "\" href='#' onclick='xajax_load_grupo(" . ($_SESSION ["grupo"] ["page"] - 1) . ")'><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["grupo"] ["page"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["grupo"] ["page"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["grupo"] ["page"] + 1) ) . "\" href='#' onclick='xajax_load_grupo(" . ($_SESSION ["grupo"] ["page"] + 1) . ")'><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			$objResponse->assign ( "div_pag", "innerHTML", $my_paginate );
		
		} 

		else 

		{
			
			$my_return = "NO SE ENCONTRARON REGISTROS DE GRUPOS!";
			
			//$objResponse->alert($my_return);						

			//$objResponse->alert($dbx->sql);			

			$my_return = "<span class='txt_error'>" . $my_return . "</span>";
		
		}
		
		$m_search [] = "xxx_todos";
		$l_search [] = "Todos";
		
		$m_search [] = "gru_cod";
		$l_search [] = "C&oacute;digo";
		
		$m_search [] = "gru_nom";
		$l_search [] = "Nombre";
		
		$m_search [] = "gru_des";
		$l_search [] = "Descripci&oacute;n";
		
		$my_search = "";
		
		$my_search .= "<table width='95%' border=0><tr><td align='center'>";
		
		$my_search .= "<span class='txt_normal'>Buscar ";
		
		$my_search_val = "";
		if (isset ( $_SESSION ["grupo_str_search"] ))
			$my_search_val = $_SESSION ["grupo_str_search"];
		
		$my_search .= "<input type='text' id='txt_search' value='$my_search_val'>";
		
		$my_search .= " por";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<select id='x_col'>";
		
		for($i = 0; $i < count ( $m_search ); $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $_SESSION ["grupo_x_col"] ) && $_SESSION ["grupo_x_col"] == $m_search [$i])
				$selected = "selected='selected'";
			
			$my_search .= "<option value='" . $m_search [$i] . "'>" . $l_search [$i] . "</option>";
		
		}
		
		$my_search .= "</select>";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<input onClick=\"xajax_search_grupo(getElementById('x_col').value,getElementById('txt_search').value);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para BUSCAR" ) . "\" class='btn_normal' type='button' value='Iniciar B&uacute;squeda'>";
		
		$my_search .= "</span>";
		
		$my_search .= "</tr></table>";
		
		$objResponse->assign ( "div_title", "innerHTML", "<strong>GRUPOS</strong>" );
		
		$objResponse->assign ( "div_search", "innerHTML", $my_search );
		
		$objResponse->assign ( "div_view", "innerHTML", $my_return );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Filtro de búsqueda

//------------------------------------------------------------

$xajax->registerFunction ( "search_grupo" );

function search_grupo($x_col, $str_search) 

{
	
	$objResponse = new xajaxResponse ( );
	
	$str_search = trim ( $str_search );
	
	if ($str_search == "") 

	{
		
		$_SESSION ["grupo_search"] = "";
		
		$_SESSION ["grupo_str_search"] = "";
		
		$_SESSION ["grupo_x_col"] = "";
		
		unset ( $_SESSION ["grupo_str_search"] );
	
	} 

	else 

	{
		if ($x_col == "xxx_todos") 

		{
			
			$m_search [] = "gru_cod";
			
			$m_search [] = "gru_nom";
			
			$m_search [] = "gru_des";
			
			$_SESSION ["grupo_search"] = " AND (";
			
			for($i = 0; $i < count ( $m_search ); $i ++) 

			{
				
				$_SESSION ["grupo_search"] .= " " . $m_search [$i] . " LIKE '%" . $str_search . "%' OR";
			
			}
			
			$_SESSION ["grupo_search"] = substr ( $_SESSION ["grupo_search"], 0, strlen ( $_SESSION ["grupo_search"] ) - 3 );
			
			$_SESSION ["grupo_search"] .= ")";
		
		} 

		else 

		{
			
			$_SESSION ["grupo_search"] = " AND " . $x_col . " LIKE '%" . $str_search . "%'";
		
		}
		
		$_SESSION ["grupo_str_search"] = $str_search;
		
		$_SESSION ["grupo_x_col"] = $x_col;
	
	}
	
	$objResponse->call ( "setTimeout('xajax_load_grupo()', 1)" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Guarda o actualiza un registro

//------------------------------------------------------------

$xajax->registerFunction ( "save_grupo" );

function save_grupo($data) 

{
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($data ["gru_nom"] == "") 

	{
		
		$objResponse->call ( "frm_grupo.gru_nom.focus()" );
		
		$objResponse->alert ( "Ingrese el NOMBRE del Grupo" );
	
	} 

	else 

	{
		
		if (isset ( $data ["gru_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		$module_name = basename ( __FILE__ );
		
		switch ($type) 

		{
			
			case "new" :
				
				$dbx->insert ( "seg_grupos" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ()) 

				{
					
					$msg_error = "No se pudo guardar el GRUPO";
				
				} 

				else 

				{
					
					$plp_gru_cod = mysql_insert_id ();
					
					$msg_error = "";
					
					foreach ( $data as $index => $value ) 

					{
						
						if (substr ( $index, 0, 7 ) == "chk_opc") 

						{
							
							if ($dbx->get ( "SELECT * FROM seg_opciones WHERE opc_cod=" . $value )) 

							{
								
								$plp_tio_cod = $dbx->field ( "opc_tio_cod" );
								
								$plp_obj_cod = $dbx->field ( "opc_obj_cod" );
								
								$dbx->insert ( "seg_privilegios_grupo" );
								
								$dbx->add ( "plp_gru_cod", $plp_gru_cod );
								
								$dbx->add ( "plp_tio_cod", $plp_tio_cod );
								
								$dbx->add ( "plp_obj_cod", $plp_obj_cod );
								
								$dbx->add ( "plp_opc_cod", $value );
								
								$dbx->add ( "plp_pri", "SI" );
								
								if (! $dbx->insert ()) 

								{
									
									$msg_error .= "No se pudo guardar la OPCI&Oacute;N " . $index . ": " . $value . "\n";
									
								//$objResponse->alert($dbx->sql);								

								}
							
							}
						
						}
					
					}
					
					if ($msg_error == "")
						unset ( $msg_error );
				
				}
				
				break;
			
			case "edit" :
				
				$dbx->update ( "seg_grupos", "gru_cod=" . $data ["gru_cod"] );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ()) 

				{
					
					$msg_error = "No se pudo actualizar el GRUPO";
				
				} 

				else 

				{
					
					$plp_gru_cod = $data ["gru_cod"];
					
					$filter_adm = "plp_tio_cod>=0";
					
					if ($_SESSION ["usuario"] ["usu_cod"] > 1) 

					{
						
						$filter_adm = "plp_tio_cod>1";
					
					}
					
					if ($dbx->delete ( "seg_privilegios_grupo", "plp_gru_cod=" . $plp_gru_cod . " AND " . $filter_adm )) 

					{
						
						$msg_error = "";
						
						foreach ( $data as $index => $value ) 

						{
							
							if (substr ( $index, 0, 7 ) == "chk_opc") 

							{
								
								if ($dbx->get ( "SELECT * FROM seg_opciones WHERE opc_cod=" . $value )) 

								{
									
									$plp_tio_cod = $dbx->field ( "opc_tio_cod" );
									
									$plp_obj_cod = $dbx->field ( "opc_obj_cod" );
									
									$dbx->insert ( "seg_privilegios_grupo" );
									
									$dbx->add ( "plp_gru_cod", $plp_gru_cod );
									
									$dbx->add ( "plp_tio_cod", $plp_tio_cod );
									
									$dbx->add ( "plp_obj_cod", $plp_obj_cod );
									
									$dbx->add ( "plp_opc_cod", $value );
									
									$dbx->add ( "plp_pri", "SI" );
									
									if (! $dbx->insert ()) 

									{
										
										$msg_error .= "No se pudo guardar la OPCI&Oacute;N " . $index . ": " . $value . "\n";
										
									//$objResponse->alert($dbx->sql);									

									}
								
								}
							
							}
						
						}
						
						if ($msg_error == "")
							unset ( $msg_error );
					
					} 

					else 

					{
						
						$msg_error .= "No se pudo actualizar las opciones del Grupo";
					
					}
				
				}
				
				break;
		
		}
		
		if (! isset ( $msg_error )) 

		{
			
			$objResponse->call ( "hm('box')" );
			
			$objResponse->clear ( "box", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_load_grupo()', 10)" );
		
		} 

		else 

		{
			
			$objResponse->alert ( $msg_error . "\nError encontrado:\n" . $dbx->str_error );
		
		}
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para crear un nuevo registro

//------------------------------------------------------------

$xajax->registerFunction ( "new_grupo" );

function new_grupo() 

{
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbz = new MySql ( );
	
	$dbx->paginate = FALSE;
	
	$dby->paginate = FALSE;
	
	$dbz->paginate = FALSE;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 14 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para INSERTAR un nuevo Grupo!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_grupo\" id=\"frm_grupo\" onSubmit=\"return false;\">";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>NUEVO GRUPO</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Nombre</strong></td>";
		
		$my_return .= "<td align='left'><input name='gru_nom' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Grupo" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Descripci&oacute;n</strong></td>";
		
		$my_return .= "<td align='left'><input name='gru_des' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCI&Oacute;N del Grupo" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td></td>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<span class='txt_link'><a href=\"javascript: d.openAll();\">Expandir todos</a> | <a href=\"javascript: d.closeAll();\">Contraer todos</a></span>";
		
		$my_return .= "<div id='div_tree'></div>";
		
		$filter_adm = "tio_cod>=0";
		
		if ($_SESSION ["usuario"] ["usu_cod"] > 1) 

		{
			
			$filter_adm = "tio_cod>1";
		
		}
		
		if ($dbx->query ( "SELECT * FROM seg_tipos_objetos WHERE " . $filter_adm . " ORDER BY tio_nom ASC" ))
			;
		
		{
			
			$my_script = "";
			
			$my_script .= "d = new dTree('d');\n";
			
			$my_script .= "d.add(0,-1,'root','NO','Opciones del Grupo');\n";
			
			$idx = 1;
			
			$idy = 0;
			
			$idz = 0;
			
			$idw = 0;
			
			while ( $dbx->get () ) 

			{
				
				$my_script .= "d.add(" . $idx . "," . $idy . ",'tio_" . $dbx->field ( "tio_cod" ) . "','NO','" . $dbx->field ( "tio_nom" ) . "','check_select_id(" . $idx . ",true)');\n";
				
				$idz = $idx;
				
				$idx ++;
				
				if ($dby->query ( "SELECT * FROM seg_objetos WHERE obj_tio_cod=" . $dbx->field ( "tio_cod" ) . " ORDER BY obj_nom ASC" )) 

				{
					
					while ( $dby->get () ) 

					{
						
						$my_script .= "d.add(" . $idx . "," . $idz . ",'obj_" . $dby->field ( "obj_cod" ) . "','NO','" . $dby->field ( "obj_nom" ) . "','check_select_id(" . $idx . ",true)');\n";
						
						$idw = $idx;
						
						$idx ++;
						
						if ($dbz->query ( "SELECT * FROM seg_opciones WHERE opc_tio_cod=" . $dbx->field ( "tio_cod" ) . " AND opc_obj_cod=" . $dby->field ( "obj_cod", true ) )) 

						{
							
							while ( $dbz->get () ) 

							{
								
								$my_script .= "d.add(" . $idx . "," . $idw . ",'opc_" . $dbz->field ( "opc_cod" ) . "','NO','" . $dbz->field ( "opc_nom" ) . "','check_select_id(" . $idx . ",true)');\n";
								
								$idx ++;
							
							}
						
						}
					
					}
				
				}
				
			//$idy++;			

			}
			
			//$objResponse->alert($my_script);			

			//$my_script."alert(d);";			

			$my_script .= "setTimeout('load_grupo_opciones_tree()', 10);\n";
			
			$objResponse->script ( $my_script );
			
			$my_script = "";
			
			$my_script .= "xajax_load_grupo_opciones(\"\"+d+\"\");";
			
			$objResponse->setFunction ( "load_grupo_opciones_tree", "", $my_script );
		
		}
		
		/*
			else
			{
				$objResponse->alert("NO SE ENCONTRARON TIPOS DE OBJETOS");
			}
			*/
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<td colspan='2' align='center'>";
		
		$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"my_submit('save_grupo','frm_grupo');$('#box').dialog('destroy');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"$('#box').dialog('destroy')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table></form>";
		
		getDialogShowGRALComun($objResponse,"box",$my_return,"DATOS DE GRUPO",600);
		//$objResponse->assign ( "box", "innerHTML", $my_return );
		
		//$objResponse->call ( "sm('box',400,100)" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el arbol de opciones

//------------------------------------------------------------

$xajax->registerFunction ( "load_grupo_opciones" );

function load_grupo_opciones($str_script) 

{
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	//$objResponse->alert($str_script);	

	$objResponse->assign ( "div_tree", "innerHTML", $str_script );
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para editar los datos

//------------------------------------------------------------

$xajax->registerFunction ( "edit_grupo" );

function edit_grupo($gru_cod) 

{
	
	$dbw = new MySql ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbz = new MySql ( );
	
	$dbw->paginate = FALSE;
	
	$dbx->paginate = FALSE;
	
	$dby->paginate = FALSE;
	
	$dbz->paginate = FALSE;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 21 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para EDITAR Grupos!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		if ($dbx->get ( "SELECT * FROM seg_grupos WHERE gru_cod=" . $gru_cod )) 

		{
			
			$my_return = "";
			
			$my_return .= "<form name=\"frm_grupo\" id=\"frm_grupo\" onSubmit=\"return false;\">";
			
			$my_return .= "<input name='gru_cod' type='hidden' value='" . $gru_cod . "'>";
			
			$my_return .= "<table width='100%' border='1' class='table_box'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2'>GRUPO: " . $gru_cod . "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Nombre</strong></td>";
			
			$my_return .= "<td align='left'><input name='gru_nom' style='width:250px;' type='text' value='" . $dbx->field ( "gru_nom" ) . "' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Grupo" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><strong>Descripci&oacute;n</strong></td>";
			
			$my_return .= "<td align='left'><input name='gru_des' style='width:250px;' type='text' value='" . $dbx->field ( "gru_des" ) . "' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCI&Oacute;N del Grupo" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td></td>";
			
			$my_return .= "<td align='left'>";
			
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
				
				$my_script .= "d.add(0,-1,'root','NO','Opciones del Grupo');\n";
				
				$idx = 1;
				
				$idy = 0;
				
				$idz = 0;
				
				$idw = 0;
				
				while ( $dbx->get () ) 

				{
					
					$my_script .= "d.add(" . $idx . "," . $idy . ",'tio_" . $dbx->field ( "tio_cod" ) . "','NO','" . $dbx->field ( "tio_nom" ) . "','check_select_id(" . $idx . ",true)');\n";
					
					$idz = $idx;
					
					$idx ++;
					
					if ($dby->query ( "SELECT * FROM seg_objetos WHERE obj_tio_cod=" . $dbx->field ( "tio_cod" ) . " ORDER BY obj_nom ASC" )) 

					{
						
						while ( $dby->get () ) 

						{
							
							$my_script .= "d.add(" . $idx . "," . $idz . ",'obj_" . $dby->field ( "obj_cod" ) . "','NO','" . $dby->field ( "obj_nom" ) . "','check_select_id(" . $idx . ",true)');\n";
							
							$idw = $idx;
							
							$idx ++;
							
							if ($dbz->query ( "SELECT * FROM seg_opciones WHERE opc_tio_cod=" . $dbx->field ( "tio_cod" ) . " AND opc_obj_cod=" . $dby->field ( "obj_cod", true ) )) 

							{
								
								while ( $dbz->get () ) 

								{
									
									$chk = "NO";
									if ($dbw->get ( "SELECT * FROM seg_privilegios_grupo WHERE plp_gru_cod=$gru_cod AND plp_opc_cod=" . $dbz->field ( "opc_cod" ) ))
										$chk = 'SI';
									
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

				$my_script .= "setTimeout('load_grupo_opciones_tree()', 1);\n";
				
				$objResponse->script ( $my_script );
				
				$my_script = "";
				
				$my_script .= "xajax_load_grupo_opciones(\"\"+d+\"\");";
				
				//$my_script.="setTimeout('d.openAll()', 500);\n";				

				$objResponse->setFunction ( "load_grupo_opciones_tree", "", $my_script );
				
			//$objResponse->call("setTimeout('d.openAll()',500)");			

			}
			
			/*
				else
				{
					$objResponse->alert("NO SE ENCONTRARON TIPOS DE OBJETOS");
				}
				*/
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td colspan='2' align='center'>";
			
			$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"my_submit('save_grupo','frm_grupo');$('#box').dialog('destroy');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
			
			$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"$('#box').dialog('destroy')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "</table></form>";
			
			getDialogShowGRALComun($objResponse,"box",$my_return,"GRUPOS",600);
			//$objResponse->assign ( "box", "innerHTML", $my_return );
			
			//$objResponse->call ( "sm('box',400,100)" );
		
		} 

		else 

		{
			
			$objResponse->alert ( "NO SE PUDO CARGAR LOS DATOS DEL GRUPO: " . $gru_cod );
		
		}
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Elimina un registro

//------------------------------------------------------------

$xajax->registerFunction ( "del_grupo" );

function del_grupo($gru_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! $dbx->delete ( "seg_grupos", "gru_cod=" . $gru_cod )) 

	{
		
		$objResponse->alert ( "NO SE PUDO ELIMINAR EL GRUPO: " . $gru_cod."\n".$dbx->str_error );
	
	} 

	else 

	{
		
		$objResponse->call ( "setTimeout('xajax_load_grupo()', 1)" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Confirmación para eliminar un registro

//------------------------------------------------------------

$xajax->registerFunction ( "conf_del_grupo" );

function conf_del_grupo($gru_cod) 

{
	
	global $str_path_inc;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 14 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para ELIMINAR Grupos!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$gru_nom = "";
		
		if ($dbx->get ( "SELECT * FROM seg_grupos WHERE gru_cod=" . $gru_cod ))
			$gru_nom = $dbx->field ( "gru_nom" );
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar el Grupo:<br>&raquo; (" . $gru_cod . ") " . $gru_nom . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_grupo(" . $gru_cod . ")\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"$('#box').dialog('destroy')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "box", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('box',315,70)" );
	
	}
	
	return $objResponse;

}

?>