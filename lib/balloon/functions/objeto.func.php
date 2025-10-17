<?php

####################################################################

# Funciones para el módulo OBJETO

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//------------------------------------------------------------

//Carga los datos

//------------------------------------------------------------

$xajax->registerFunction ( "load_objeto" );

function load_objeto($page = -1) 

{
	
	if ($page > 0) {
		$_SESSION ["objeto_page"] = $page;
	}
	
	if (! isset ( $_SESSION ["objeto_page"] )) {
		$_SESSION ["objeto_page"] = 1;
	}
	
	$dbx = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	$dbx->page_size = 10;
	
	$dbx->page = $_SESSION ["objeto_page"];
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! isset ( $_SESSION ["objeto_search"] ))
		$_SESSION ["objeto_search"] = "";
	
	if (check_access_opc ( 5 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para visualizar el listado de Objetos";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
	//$objResponse->call("setTimeout('xajax_panel_no_show()', 10)");	

	} 

	else 

	{
		
		$filter_adm = "obj_tio_cod>=0";
		
		if ($_SESSION ["usuario"] ["usu_cod"] > 1) 

		{
			
			$filter_adm = "obj_tio_cod>1";
		
		}
		
		if ($dbx->query ( "SELECT * FROM seg_objetos, seg_tipos_objetos WHERE " . $filter_adm . " AND obj_tio_cod=tio_cod " . $_SESSION ["objeto_search"] . " ORDER BY tio_nom ASC, obj_nom ASC" )) 

		{
			
			$my_return = "";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			$my_return .= "<th width='50px'>C&Oacute;D.</th>\n";
			
			$my_return .= "<th>TIPO</th>";
			
			$my_return .= "<th>NOMBRE</th>";
			
			$my_return .= "<th>DESCRIPCI&Oacute;N</th>";
			
			if (check_access_opc ( 19 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			}
			
			if (check_access_opc ( 16 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
			
			}
			
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			while ( $dbx->get () ) 

			{
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='center'>" . $n ++ . "</td>";
				
				$my_return .= "<td align='center'>" . $dbx->field ( "obj_cod" ) . "</td>";
				
				$my_return .= "<td>" . $dbx->field ( "tio_nom" ) . "</td>";
				
				$my_return .= "<td>" . $dbx->field ( "obj_nom" ) . "</td><td>" . $dbx->field ( "obj_des" ) . "&nbsp;</td>";
				
				if (check_access_opc ( 19 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Editar el Objeto: " . $dbx->field ( "obj_nom" ) ) . "\" href='#' onclick='xajax_edit_objeto(" . $dbx->field ( "obj_cod" ) . ")'><img src='images/editar.gif' border='0' /></a></td>";
				
				}
				
				if (check_access_opc ( 16 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Eliminar el Objeto: " . $dbx->field ( "obj_nom" ) ) . "\" href='#' onclick='xajax_conf_del_objeto(" . $dbx->field ( "obj_cod" ) . ")'><img src='images/eliminar.gif' border='0' /></a></td>";
				
				}
				
				$my_return .= "</tr>";
			
			}
			
			$my_return .= "</table>";
			
			$_SESSION ["objeto_page"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			if (isset ( $_SESSION ["objeto_str_search"] ))
				$my_paginate .= " encontrados";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["objeto_page"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["objeto_page"] - 1) ) . "\" href='#' onclick='xajax_load_objeto(" . ($_SESSION ["objeto_page"] - 1) . ")'><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["objeto_page"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["objeto_page"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["objeto_page"] + 1) ) . "\" href='#' onclick='xajax_load_objeto(" . ($_SESSION ["objeto_page"] + 1) . ")'><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			$objResponse->assign ( "div_pag", "innerHTML", $my_paginate );
		
		} 

		else 

		{
			
			$my_return = "NO SE ENCONTRARON REGISTROS DE OBJETOS!";
			
			//$objResponse->alert($my_return);						

			//$objResponse->alert($dbx->sql);			

			$my_return = "<span class='txt_error'>" . $my_return . "</span>";
		
		}
		
		$m_search [] = "xxx_todos";
		$l_search [] = "Todos";
		
		$m_search [] = "obj_cod";
		$l_search [] = "C&oacute;digo";
		
		$m_search [] = "tio_nom";
		$l_search [] = "Tipo";
		
		$m_search [] = "obj_nom";
		$l_search [] = "Nombre";
		
		$m_search [] = "obj_des";
		$l_search [] = "Descripci&oacute;n";
		
		$my_search = "";
		
		$my_search .= "<table width='95%' border=0><tr><td align='center'>";
		
		$my_search .= "<span class='txt_normal'>Buscar ";
		
		$my_search_val = "";
		if (isset ( $_SESSION ["objeto_str_search"] ))
			$my_search_val = $_SESSION ["objeto_str_search"];
		
		$my_search .= "<input type='text' id='txt_search' value='$my_search_val'>";
		
		$my_search .= " por";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<select id='x_col'>";
		
		for($i = 0; $i < count ( $m_search ); $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $_SESSION ["objeto_x_col"] ) && $_SESSION ["objeto_x_col"] == $m_search [$i])
				$selected = "selected='selected'";
			
			$my_search .= "<option value='" . $m_search [$i] . "'>" . $l_search [$i] . "</option>";
		
		}
		
		$my_search .= "</select>";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<input onClick=\"xajax_search_objeto(getElementById('x_col').value,getElementById('txt_search').value);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para BUSCAR" ) . "\" class='btn_normal' type='button' value='Iniciar B&uacute;squeda'>";
		
		$my_search .= "</span>";
		
		$my_search .= "</td><td width='100px' align='center' class=\"link_panel\">";
		
		//$my_search.="<span class='my_href' onclick=\"xajax_new_objeto();\" onMouseOver=\"".get_my_tiptext("Click aqu&iacute; para agregar un NUEVO Objeto")."\"><img border=0 width='18px' src='".$str_path_inc."images/btnNuevo.gif' /><br>Nuevo</span>";		

		$my_search .= "</td>";
		
		$my_search .= "</tr></table>";
		
		$objResponse->assign ( "div_title", "innerHTML", "<strong>OBJETOS</strong>" );
		
		$objResponse->assign ( "div_search", "innerHTML", $my_search );
		
		$objResponse->assign ( "div_view", "innerHTML", $my_return );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Filtro de búsqueda

//------------------------------------------------------------

$xajax->registerFunction ( "search_objeto" );

function search_objeto($x_col, $str_search) 

{
	
	$objResponse = new xajaxResponse ( );
	
	$str_search = trim ( $str_search );
	
	if ($str_search == "") 

	{
		
		$_SESSION ["objeto_search"] = "";
		
		$_SESSION ["objeto_str_search"] = "";
		
		$_SESSION ["objeto_x_col"] = "";
		
		unset ( $_SESSION ["objeto_str_search"] );
	
	} 

	else 

	{
		if ($x_col == "xxx_todos") 

		{
			
			$m_search [] = "obj_cod";
			
			$m_search [] = "obj_nom";
			
			$m_search [] = "obj_des";
			
			$m_search [] = "tio_nom";
			
			$_SESSION ["objeto_search"] = "AND (";
			
			for($i = 0; $i < count ( $m_search ); $i ++) 

			{
				
				$_SESSION ["objeto_search"] .= " " . $m_search [$i] . " LIKE '%" . $str_search . "%' OR";
			
			}
			
			$_SESSION ["objeto_search"] = substr ( $_SESSION ["objeto_search"], 0, strlen ( $_SESSION ["objeto_search"] ) - 3 );
			
			$_SESSION ["objeto_search"] .= ")";
		
		} 

		else 

		{
			
			$_SESSION ["objeto_search"] = "AND " . $x_col . " LIKE '%" . $str_search . "%'";
		
		}
		
		$_SESSION ["objeto_str_search"] = $str_search;
		
		$_SESSION ["objeto_x_col"] = $x_col;
	
	}
	
	$objResponse->call ( "setTimeout('xajax_load_objeto()', 1)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "save_objeto" );

function save_objeto($data) 

{
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if ($data ["obj_nom"] == "") 

	{
		
		$objResponse->call ( "frm_objeto.obj_nom.focus()" );
		
		$objResponse->alert ( "Ingrese el NOMBRE del Objeto" );
	
	} 

	else 

	{
		
		if (isset ( $data ["obj_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		$module_name = basename ( __FILE__ );
		
		switch ($type) 

		{
			
			case "new" :
				
				$dbx->insert ( "seg_objetos" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ())
					$msg_error = "No se pudo guardar el OBJETO";
				
				break;
			
			case "edit" :
				
				$dbx->update ( "seg_objetos", "obj_cod=" . $data ["obj_cod"] );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ())
					$msg_error = "No se pudo actualizar el OBJETO";
				
				break;
		
		}
		
		if (! isset ( $msg_error )) 

		{
			
			$objResponse->call ( "hm('box')" );
			
			$objResponse->clear ( "box", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_load_objeto()', 10)" );
		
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

$xajax->registerFunction ( "new_objeto" );

function new_objeto() 

{
	
	$dbx = new MySql ( );
	
	$dbx->paginate = FALSE;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 2 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para INSERTAR un nuevo Objeto!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_objeto\" id=\"frm_objeto\" onSubmit=\"return false;\">";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>NUEVO OBJETO</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Tipo</strong></td>";
		
		$my_return .= "<td>";
		
		if ($dbx->query ( "SELECT * FROM seg_tipos_objetos" )) 

		{
			
			$my_return .= "<select name='obj_tio_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el TIPO DE OBJETO" ) . "\">";
			
			while ( $dbx->get () ) 

			{
				
				$my_return .= "<option value='" . $dbx->field ( "tio_cod" ) . "'>" . $dbx->field ( "tio_nom" ) . "</option>";
			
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
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Nombre</strong></td>";
		
		$my_return .= "<td align='left'><input name='obj_nom' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Objeto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Descripci&oacute;n</strong></td>";
		
		$my_return .= "<td align='left'><input name='obj_des' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCI&Oacute;N del Objeto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td colspan='2' align='center'>";
		
		$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"my_submit('save_objeto','frm_objeto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table></form>";
		
		//$objResponse->alert($my_return);		

		$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('mbox',400,110)" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para editar los datos

//------------------------------------------------------------

$xajax->registerFunction ( "edit_objeto" );

function edit_objeto($obj_cod) 

{
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dby->paginate = FALSE;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 19 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para EDITAR Objetos!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		if ($dbx->get ( "SELECT * FROM seg_objetos WHERE obj_cod=" . $obj_cod )) 

		{
			
			$my_return = "";
			
			$my_return .= "<form name=\"frm_objeto\" id=\"frm_objeto\" onSubmit=\"return false;\">";
			
			$my_return .= "<input name='obj_cod' type='hidden' value='" . $obj_cod . "'>";
			
			$my_return .= "<table width='100%' border='1' class='table_box'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2'>OBJETO: " . $obj_cod . "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Tipo</strong></td>";
			
			$my_return .= "<td>";
			
			if ($dby->query ( "SELECT * FROM seg_tipos_objetos" )) 

			{
				
				$my_return .= "<select name='obj_tio_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el TIPO DE OBJETO" ) . "\">";
				
				while ( $dby->get () ) 

				{
					
					$selected = "";
					
					if ($dbx->field ( "obj_tio_cod" ) == $dby->field ( "tio_cod" )) {
						$selected = "selected='selected'";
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
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Nombre</strong></td>";
			
			$my_return .= "<td align='left'><input name='obj_nom' style='width:250px;' type='text' value='" . $dbx->field ( "obj_nom" ) . "' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Objeto" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><strong>Descripci&oacute;n</strong></td>";
			
			$my_return .= "<td align='left'><input name='obj_des' style='width:250px;' type='text' value='" . $dbx->field ( "obj_des" ) . "' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCI&Oacute;N del Objeto" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td colspan='2' align='center'>";
			
			$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"my_submit('save_objeto','frm_objeto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
			
			$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "</table></form>";
			
			$objResponse->assign ( "mbox", "innerHTML", $my_return );
			
			$objResponse->call ( "sm('mbox',400,100)" );
		
		} 

		else 

		{
			
			$objResponse->alert ( "NO SE PUDO CARGAR LOS DATOS DEL OBJETO: " . $obj_cod );
		
		}
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Elimina un registro

//------------------------------------------------------------

$xajax->registerFunction ( "del_objeto" );

function del_objeto($obj_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! $dbx->delete ( "seg_objetos", "obj_cod=" . $obj_cod )) 

	{
		
		$objResponse->alert ( "NO SE PUDO ELIMINAR EL OBJETO: " . $obj_cod );
	
	} 

	else 

	{
		
		$objResponse->call ( "setTimeout('xajax_load_objeto()', 10)" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Confirmación para eliminar un registro

//------------------------------------------------------------

$xajax->registerFunction ( "conf_del_objeto" );

function conf_del_objeto($obj_cod) 

{
	
	global $str_path_inc;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 16 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para ELIMINAR Objetos!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$obj_nom = "";
		
		if ($dbx->get ( "SELECT * FROM seg_objetos WHERE obj_cod=" . $obj_cod ))
			$obj_nom = $dbx->field ( "obj_nom" );
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar el Objeto:<br>&raquo; (" . $obj_cod . ") " . $obj_nom . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_objeto(" . $obj_cod . ")\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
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