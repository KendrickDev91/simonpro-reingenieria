<?php

####################################################################

# Funciones para el módulo OPCIONES DE OBJETO

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//------------------------------------------------------------

//Carga los datos

//------------------------------------------------------------

$xajax->registerFunction ( "load_opciones" );

function load_opciones($page = -1) 

{
	
	if ($page > 0) {
		$_SESSION ["opciones_page"] = $page;
	}
	
	if (! isset ( $_SESSION ["opciones_page"] )) {
		$_SESSION ["opciones_page"] = 1;
	}
	
	$dbx = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	$dbx->page_size = 10;
	
	$dbx->page = $_SESSION ["opciones_page"];
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! isset ( $_SESSION ["opciones_search"] ))
		$_SESSION ["opciones_search"] = "";
	
	if (check_access_opc ( 7 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para visualizar el listado de Opciones";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$filter_adm = "opc_tio_cod>=0";
		
		if ($_SESSION ["usuario"] ["usu_cod"] > 1) 

		{
			
			$filter_adm = "opc_tio_cod>1";
		
		}
		
		if ($dbx->query ( "SELECT * FROM seg_opciones, seg_objetos, seg_tipos_objetos WHERE " . $filter_adm . " AND opc_obj_cod=obj_cod AND opc_tio_cod=tio_cod " . $_SESSION ["opciones_search"] . " ORDER BY tio_nom ASC, obj_nom ASC, opc_nom ASC" )) 

		{
			
			$my_return = "";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			$my_return .= "<th width='50px'>C&Oacute;D.</th>\n";
			
			$my_return .= "<th>TIPO</th>";
			
			$my_return .= "<th>OBJETO</th>";
			
			$my_return .= "<th>OPCI&Oacute;N</th>";
			
			$my_return .= "<th>DESCRIPCI&Oacute;N</th>";
			
			if (check_access_opc ( 20 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			}
			
			if (check_access_opc ( 15 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
			
			}
			
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			while ( $dbx->get () ) 

			{
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='center'>" . $n ++ . "</td>";
				
				$my_return .= "<td align='center'>" . $dbx->field ( "opc_cod" ) . "</td>";
				
				$my_return .= "<td align='center'>" . $dbx->field ( "tio_nom" ) . "</td>";
				
				$my_return .= "<td align='center'>" . $dbx->field ( "obj_nom" ) . "</td>";
				
				$my_return .= "<td>" . $dbx->field ( "opc_nom" ) . "</td><td>" . $dbx->field ( "opc_des" ) . "&nbsp;</td>";
				
				if (check_access_opc ( 20 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Editar la Opci&oacute;n: " . $dbx->field ( "opc_nom" ) ) . "\" href='#' onclick='xajax_edit_opciones(" . $dbx->field ( "opc_cod" ) . ")'><img src='images/editar.gif' border='0' /></a></td>";
				
				}
				
				if (check_access_opc ( 15 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Eliminar la Opci&oacute;n: " . $dbx->field ( "opc_nom" ) ) . "\" href='#' onclick='xajax_conf_del_opciones(" . $dbx->field ( "opc_cod" ) . ")'><img src='images/eliminar.gif' border='0' /></a></td>";
				
				}
				
				$my_return .= "</tr>";
			
			}
			
			$my_return .= "</table>";
			
			$_SESSION ["opciones_page"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			if (isset ( $_SESSION ["opciones_str_search"] ))
				$my_paginate .= " encontrados";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["opciones_page"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["opciones_page"] - 1) ) . "\" href='#' onclick='xajax_load_opciones(" . ($_SESSION ["opciones_page"] - 1) . ")'><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["opciones_page"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["opciones_page"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["opciones_page"] + 1) ) . "\" href='#' onclick='xajax_load_opciones(" . ($_SESSION ["opciones_page"] + 1) . ")'><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			$objResponse->assign ( "div_pag", "innerHTML", $my_paginate );
		
		} 

		else 

		{
			
			$my_return = "NO SE ENCONTRARON REGISTROS DE OPCIONES!";
			
			//$objResponse->alert($my_return);						

			//$objResponse->alert($dbx->sql);			

			$my_return = "<span class='txt_error'>" . $my_return . "</span>";
		
		}
		
		$m_search [] = "xxx_todos";
		$l_search [] = "Todos";
		
		$m_search [] = "opc_cod";
		$l_search [] = "C&oacute;digo";
		
		$m_search [] = "tio_nom";
		$l_search [] = "Tipo";
		
		$m_search [] = "obj_nom";
		$l_search [] = "Objeto";
		
		$m_search [] = "opc_nom";
		$l_search [] = "Opci&oacute;n";
		
		$m_search [] = "opc_des";
		$l_search [] = "Descripci&oacute;n";
		
		$my_search = "";
		
		$my_search .= "<table width='95%' border=0><tr><td align='center'>";
		
		$my_search .= "<span class='txt_normal'>Buscar ";
		
		$my_search_val = "";
		if (isset ( $_SESSION ["opciones_str_search"] ))
			$my_search_val = $_SESSION ["opciones_str_search"];
		
		$my_search .= "<input type='text' id='txt_search' value='$my_search_val'>";
		
		$my_search .= " por";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<select id='x_col' title='search'>";
		
		for($i = 0; $i < count ( $m_search ); $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $_SESSION ["opciones_x_col"] ) && $_SESSION ["opciones_x_col"] == $m_search [$i])
				$selected = "selected='selected'";
			
			$my_search .= "<option $selected value='" . $m_search [$i] . "'>" . $l_search [$i] . "</option>";
		
		}
		
		$my_search .= "</select>";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<input onClick=\"xajax_search_opciones(getElementById('x_col').value,getElementById('txt_search').value);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para BUSCAR" ) . "\" class='btn_normal' type='button' value='Iniciar B&uacute;squeda'>";
		
		$my_search .= "</span>";
		
		$my_search .= "</td><td width='100px' align='center' class=\"link_panel\">";
		
		///$my_search.="<span class='my_href' onclick=\"xajax_new_opciones();\" onMouseOver=\"".get_my_tiptext("Click aqu&iacute; para agregar un NUEVA Opci&oacute;n")."\"><img border=0 width='18px' src='".$str_path_inc."images/btnNuevo.gif' /><br>Nuevo</span>";		

		$my_search .= "</td>";
		
		$my_search .= "</tr></table>";
		
		$objResponse->assign ( "div_title", "innerHTML", "<strong>OPCIONES DE OBJETOS</strong>" );
		
		$objResponse->assign ( "div_search", "innerHTML", $my_search );
		
		$objResponse->assign ( "div_view", "innerHTML", $my_return );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Filtro de búsqueda

//------------------------------------------------------------

$xajax->registerFunction ( "search_opciones" );

function search_opciones($x_col, $str_search) 

{
	
	$objResponse = new xajaxResponse ( );
	
	$str_search = trim ( $str_search );
	
	if ($str_search == "") 

	{
		
		$_SESSION ["opciones_search"] = "";
		
		$_SESSION ["opciones_str_search"] = "";
		
		$_SESSION ["opciones_x_col"] = "";
		
		unset ( $_SESSION ["opciones_str_search"] );
	
	} 

	else 

	{
		if ($x_col == "xxx_todos") 

		{
			
			$m_search [] = "opc_cod";
			
			$m_search [] = "tio_nom";
			
			$m_search [] = "obj_nom";
			
			$m_search [] = "opc_nom";
			
			$m_search [] = "opc_des";
			
			$_SESSION ["opciones_search"] = "AND (";
			
			for($i = 0; $i < count ( $m_search ); $i ++) 

			{
				
				$_SESSION ["opciones_search"] .= " " . $m_search [$i] . " LIKE '%" . $str_search . "%' OR";
			
			}
			
			$_SESSION ["opciones_search"] = substr ( $_SESSION ["opciones_search"], 0, strlen ( $_SESSION ["opciones_search"] ) - 3 );
			
			$_SESSION ["opciones_search"] .= ")";
		
		} 

		else 

		{
			
			$_SESSION ["opciones_search"] = "AND " . $x_col . " LIKE '%" . $str_search . "%'";
		
		}
		
		$_SESSION ["opciones_str_search"] = $str_search;
		
		$_SESSION ["opciones_x_col"] = $x_col;
	
	}
	
	$objResponse->call ( "setTimeout('xajax_load_opciones()', 1)" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Guarda o actualiza un registro

//------------------------------------------------------------

$xajax->registerFunction ( "save_opciones" );

function save_opciones($data) 

{
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if ($data ["opc_nom"] == "") 

	{
		
		$objResponse->call ( "frm_opciones.opc_nom.focus()" );
		
		$objResponse->alert ( "Ingrese el NOMBRE" );
	
	} 

	else 

	{
		
		if (isset ( $data ["opc_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		$module_name = basename ( __FILE__ );
		
		switch ($type) 

		{
			
			case "new" :
				
				$dbx->insert ( "seg_opciones" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ())
					$msg_error = "No se pudo guardar la OPCI&Oacute;N";
				
				break;
			
			case "edit" :
				
				$dbx->update ( "seg_opciones", "opc_cod=" . $data ["opc_cod"] );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ())
					$msg_error = "No se pudo actualizar la OPCI&Oacute;N";
				
				break;
		
		}
		
		if (! isset ( $msg_error )) 

		{
			
			if (isset ( $data ["no_salir"] )) 

			{
				
				if (isset ( $_SESSION ["opciones"] ["edit_no_salir"] ))
					unset ( $_SESSION ["opciones"] ["edit_no_salir"] );
				
				if (isset ( $_SESSION ["opciones"] ["edit_obj_cod"] ))
					unset ( $_SESSION ["opciones"] ["edit_obj_cod"] );
				
				if (isset ( $_SESSION ["opciones"] ["edit_tio_cod"] ))
					unset ( $_SESSION ["opciones"] ["edit_tio_cod"] );
				
				$objResponse->call ( "hm('box')" );
				
				$objResponse->clear ( "box", "innerHTML" );
			
			} 

			else 

			{
				
				$_SESSION ["opciones"] ["edit_no_salir"] = TRUE;
				
				$_SESSION ["opciones"] ["edit_obj_cod"] = $data ['opc_obj_cod'];
				
				$_SESSION ["opciones"] ["edit_tio_cod"] = $data ['opc_tio_cod'];
				
				$objResponse->call ( "setTimeout('xajax_new_opciones()', 1)" );
			
			}
			
			$objResponse->call ( "setTimeout('xajax_load_opciones()', 1)" );
		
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

$xajax->registerFunction ( "load_objetos_opciones" );

function load_objetos_opciones($obj_tio_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	//$objResponse->alert($obj_tio_cod);	

	if ($dbx->query ( "SELECT * FROM seg_objetos WHERE obj_tio_cod=" . $obj_tio_cod . " ORDER BY obj_nom ASC" )) 

	{
		
		$my_return = "<select name='opc_obj_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el OBJETO" ) . "\">";
		
		while ( $dbx->get () ) 

		{
			
			$selected = "";
			
			if (isset ( $_SESSION ["opciones"] ["edit_obj_cod"] )) 

			{
				
				if ($dbx->field ( "obj_cod" ) == $_SESSION ["opciones"] ["edit_obj_cod"]) {
					$selected = "selected='selected'";
				}
			
			}
			
			$my_return .= "<option " . $selected . " value='" . $dbx->field ( "obj_cod" ) . "'>" . $dbx->field ( "obj_nom" ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$objResponse->assign ( "div_objs", "innerHTML", $my_return );
	
	} 

	else 

	{
		
		$objResponse->alert ( "No se encontraron OBJETOS!\nAgrege al menos un registro para poder continuar" );
		
		$objResponse->call ( "hm('box'))" );
		
		$objResponse->call ( "setTimeout('xajax_new_objeto()', 1)" );
		
		return $objResponse;
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para crear un nuevo registro

//------------------------------------------------------------

$xajax->registerFunction ( "new_opciones" );

function new_opciones() 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	//if(isset($_SESSION["opciones"]["edit_obj_cod"]))unset($_SESSION["opciones"]["edit_obj_cod"]);	

	if (check_access_opc ( 8 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para INSERTAR nuevas Opciones!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_opciones\" id=\"frm_opciones\" onSubmit=\"return false;\">";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>NUEVA OPCI&Oacute;N</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Tipo</strong></td>";
		
		$my_return .= "<td>";
		
		if ($dbx->query ( "SELECT * FROM seg_tipos_objetos" )) 

		{
			
			$my_return .= "<select onChange=\"xajax_load_objetos_opciones(this.value)\" name='opc_tio_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el TIPO DE OBJETO" ) . "\">";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $_SESSION ["opciones"] ["edit_tio_cod"] )) 

				{
					
					if ($dbx->field ( "tio_cod" ) == $_SESSION ["opciones"] ["edit_tio_cod"]) 

					{
						
						$selected = "selected='selected'";
						
						if (! isset ( $tio_cod ))
							$tio_cod = $dbx->field ( "tio_cod" );
					
					}
				
				} 

				else 

				{
					
					if (! isset ( $tio_cod ))
						$tio_cod = $dbx->field ( "tio_cod" );
				
				}
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "tio_cod" ) . "'>" . $dbx->field ( "tio_nom" ) . "</option>";
			
			}
			
			$my_return .= "</select>";
		
		} 

		else 

		{
			
			$objResponse->alert ( "No se encontraron TIPOS DE OBJETOS!\nAgrege al menos un registro para poder continuar" );
			
			$objResponse->call ( "hm('box'))" );
			
			$objResponse->call ( "setTimeout('xajax_new_tipo_objeto()', 1)" );
			
			return $objResponse;
		
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr><td align='right' width='100px'><strong>Objeto</strong></td><td><div id='div_objs'></div></td></tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Opci&oacute;n</strong></td>";
		
		$my_return .= "<td align='left'><input name='opc_nom' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE de la Opci&oacute;n" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Descripci&oacute;n</strong></td>";
		
		$my_return .= "<td align='left'><input name='opc_des' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCI&Oacute;N de la Opci&oacute;n" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td colspan='2' align='center' style=\"vertical-align:middle\">";
		
		$checked = "checked=\"checked\"";
		
		if (isset ( $_SESSION ["opciones"] ["edit_no_salir"] ))
			$checked = "";
		
		$my_return .= "<input type=\"checkbox\" name=\"no_salir\" " . $checked . " /> Cerrar la ventana al guardar ";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td colspan='2' align='center'>";
		
		$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"my_submit('save_opciones','frm_opciones');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table></form>";
		
		$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('mbox',400,160)" );
		
		if (isset ( $tio_cod ))
			$objResponse->call ( "setTimeout('xajax_load_objetos_opciones(" . $tio_cod . ")', 1)" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para editar los datos

//------------------------------------------------------------

$xajax->registerFunction ( "edit_opciones" );

function edit_opciones($opc_cod) 

{
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dby->paginate = FALSE;
	
	if (isset ( $_SESSION ["opciones"] ["edit_obj_cod"] ))
		unset ( $_SESSION ["opciones"] ["edit_obj_cod"] );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 20 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para EDITAR Opciones!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		if ($dbx->get ( "SELECT * FROM seg_opciones WHERE opc_cod=" . $opc_cod )) 

		{
			
			$my_return = "";
			
			$my_return .= "<form name=\"frm_opciones\" id=\"frm_opciones\" onSubmit=\"return false;\">";
			
			$my_return .= "<input name='opc_cod' type='hidden' value='" . $opc_cod . "'>";
			
			$my_return .= "<input name='no_salir' type='hidden' value='true'>";
			
			$my_return .= "<table width='100%' border='1' class='table_box'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2'>OPCI&Oacute;N: " . $opc_cod . "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Tipo</strong></td>";
			
			$my_return .= "<td>";
			
			if ($dby->query ( "SELECT * FROM seg_tipos_objetos" )) 

			{
				
				$my_return .= "<select onChange=\"xajax_load_objetos_opciones(this.value)\" name='opc_tio_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el TIPO DE OBJETO" ) . "\">";
				
				while ( $dby->get () ) 

				{
					
					$selected = "";
					
					if ($dbx->field ( "opc_tio_cod" ) == $dby->field ( "tio_cod" )) 

					{
						
						$selected = "selected='selected'";
						
						if (! isset ( $tio_cod ))
							$tio_cod = $dby->field ( "tio_cod" );
					
					}
					
					$my_return .= "<option " . $selected . " value='" . $dby->field ( "tio_cod" ) . "'>" . $dby->field ( "tio_nom" ) . "</option>";
				
				}
				
				$my_return .= "</select>";
			
			} 

			else 

			{
				
				$objResponse->alert ( "No se encontraron TIPOS DE OBJETOS!\nAgrege al menos un registro para poder continuar" );
				
				$objResponse->call ( "hm('box'))" );
				
				$objResponse->call ( "setTimeout('xajax_new_tipo_objeto()', 10)" );
				
				return $objResponse;
			
			}
			
			$_SESSION ["opciones"] ["edit_obj_cod"] = $dbx->field ( "opc_obj_cod" );
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr><td align='right' width='100px'><strong>Objeto</strong></td><td><div id='div_objs'></div></td></tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Opci&oacute;n</strong></td>";
			
			$my_return .= "<td align='left'><input name='opc_nom' style='width:250px;' type='text' value='" . $dbx->field ( "opc_nom" ) . "' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE de la Opci&oacute;n" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><strong>Descripci&oacute;n</strong></td>";
			
			$my_return .= "<td align='left'><input name='opc_des' style='width:250px;' type='text' value='" . $dbx->field ( "opc_des" ) . "' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCI&Oacute;N de la Opci&oacute;n" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td colspan='2' align='center'>";
			
			$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"my_submit('save_opciones','frm_opciones');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
			
			$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "</table></form>";
			
			$objResponse->assign ( "mbox", "innerHTML", $my_return );
			
			$objResponse->call ( "sm('mbox',400,130)" );
			
			if (isset ( $tio_cod ))
				$objResponse->call ( "setTimeout('xajax_load_objetos_opciones(" . $tio_cod . ")', 10)" );
		
		} 

		else 

		{
			
			$objResponse->alert ( "NO SE PUDO CARGAR LOS DATOS DEL OPCI&Oacute;N: " . $opc_cod );
		
		}
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Elimina un registro

//------------------------------------------------------------

$xajax->registerFunction ( "del_opciones" );

function del_opciones($opc_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! $dbx->delete ( "seg_opciones", "opc_cod=" . $opc_cod )) 

	{
		
		$objResponse->alert ( "NO SE PUDO ELIMINAR la OPCI&Oacute;N: " . $opc_cod );
	
	} 

	else 

	{
		
		$objResponse->call ( "setTimeout('xajax_load_opciones()', 10)" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Confirmación para eliminar un registro

//------------------------------------------------------------

$xajax->registerFunction ( "conf_del_opciones" );

function conf_del_opciones($opc_cod) 

{
	
	global $str_path_inc;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 15 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para ELIMINAR Opciones!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$opc_nom = "";
		
		if ($dbx->get ( "SELECT * FROM seg_opciones WHERE opc_cod=" . $opc_cod ))
			$opc_nom = $dbx->field ( "opc_nom" );
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar la Opci&oacute;n:<br>&raquo; (" . $opc_cod . ") " . $opc_nom . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_opciones(" . $opc_cod . ")\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}

?>