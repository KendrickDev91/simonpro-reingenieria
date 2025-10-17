<?php

####################################################################

# Funciones para el módulo TIPO DE OBJETO

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//------------------------------------------------------------

//Carga los datos

//------------------------------------------------------------

$xajax->registerFunction ( "load_tipo_objeto" );

function load_tipo_objeto($page = -1) 

{
	
	if ($page > 0) {
		$_SESSION ["tipo_objeto_page"] = $page;
	}
	
	if (! isset ( $_SESSION ["tipo_objeto_page"] )) {
		$_SESSION ["tipo_objeto_page"] = 1;
	}
	
	$dbx = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	$dbx->page_size = 10;
	
	$dbx->page = $_SESSION ["tipo_objeto_page"];
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! isset ( $_SESSION ["tipo_objeto_search"] ))
		$_SESSION ["tipo_objeto_search"] = "";
	
	if (check_access_opc ( 3 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para visualizar el listado de Tipos de Objetos";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$filter_adm = "tio_cod>=0";
		
		if ($_SESSION ["usuario"] ["usu_cod"] > 1) 

		{
			
			$filter_adm = "tio_cod>1";
		
		}
		
		if ($dbx->query ( "SELECT * FROM seg_tipos_objetos WHERE " . $filter_adm . " " . $_SESSION ["tipo_objeto_search"] . " ORDER BY tio_nom ASC" )) 

		{
			
			$my_return = "";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			$my_return .= "<th width='50px'>C&Oacute;D.</th>\n";
			
			$my_return .= "<th>TIPO</th>";
			
			$my_return .= "<th>DESCRIPCI&Oacute;N</th>";
			
			if (check_access_opc ( 18 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			}
			
			if (check_access_opc ( 17 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
			
			}
			
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			while ( $dbx->get () ) 

			{
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='center'>" . $n ++ . "</td>";
				
				$my_return .= "<td align='center'>" . $dbx->field ( "tio_cod" ) . "</td>";
				
				$my_return .= "<td>" . $dbx->field ( "tio_nom" ) . "</td><td>" . $dbx->field ( "tio_des" ) . "&nbsp;</td>";
				
				if (check_access_opc ( 18 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Editar el Objeto: " . $dbx->field ( "tio_nom" ) ) . "\" href='#' onclick='xajax_edit_tipo_objeto(" . $dbx->field ( "tio_cod" ) . ")'><img src='images/editar.gif' border='0' /></a></td>";
				
				}
				
				if (check_access_opc ( 17 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Eliminar el Objeto: " . $dbx->field ( "tio_nom" ) ) . "\" href='#' onclick='xajax_conf_del_tipo_objeto(" . $dbx->field ( "tio_cod" ) . ")'><img src='images/eliminar.gif' border='0' /></a></td>";
				
				}
				
				$my_return .= "</tr>";
			
			}
			
			$my_return .= "</table>";
			
			$_SESSION ["tipo_objeto_page"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			if (isset ( $_SESSION ["tipo_objeto_str_search"] ))
				$my_paginate .= " encontrados";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["tipo_objeto_page"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["tipo_objeto_page"] - 1) ) . "\" href='#' onclick='xajax_load_tipo_objeto(" . ($_SESSION ["tipo_objeto_page"] - 1) . ")'><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["tipo_objeto_page"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["tipo_objeto_page"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["tipo_objeto_page"] + 1) ) . "\" href='#' onclick='xajax_load_tipo_objeto(" . ($_SESSION ["tipo_objeto_page"] + 1) . ")'><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			$objResponse->assign ( "div_pag", "innerHTML", $my_paginate );
		
		} 

		else 

		{
			
			$my_return = "NO SE ENCONTRARON REGISTROS DE TIPOS DE OBJETO!";
			
			$objResponse->alert ( $my_return );
			
			//$objResponse->alert($dbx->sql);			

			$my_return = "<span class='txt_error'>" . $my_return . "</span>";
		
		}
		
		$m_search [] = "xxx_todos";
		$l_search [] = "Todos";
		
		$m_search [] = "tio_cod";
		$l_search [] = "C&oacute;digo";
		
		$m_search [] = "tio_nom";
		$l_search [] = "Tipo";
		
		$m_search [] = "tio_des";
		$l_search [] = "Descripci&oacute;n";
		
		$my_search = "";
		
		$my_search .= "<table width='95%' border=0><tr><td align='center'>";
		
		$my_search .= "<span class='txt_normal'>Buscar ";
		
		$my_search_val = "";
		if (isset ( $_SESSION ["tipo_objeto_str_search"] ))
			$my_search_val = $_SESSION ["tipo_objeto_str_search"];
		
		$my_search .= "<input type='text' id='txt_search' value='$my_search_val'>";
		
		$my_search .= " por";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<select id='x_col'>";
		
		for($i = 0; $i < count ( $m_search ); $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $_SESSION ["tipo_objeto_x_col"] ) && $_SESSION ["tipo_objeto_x_col"] == $m_search [$i])
				$selected = "selected='selected'";
			
			$my_search .= "<option value='" . $m_search [$i] . "'>" . $l_search [$i] . "</option>";
		
		}
		
		$my_search .= "</select>";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<input onClick=\"xajax_search_tipo_objeto(getElementById('x_col').value,getElementById('txt_search').value);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para BUSCAR" ) . "\" class='btn_normal' type='button' value='Iniciar B&uacute;squeda'>";
		
		$my_search .= "</span>";
		
		$my_search .= "</td><td width='100px' align='center' class=\"link_panel\">";
		
		//$my_search.="<span class='my_href' onclick=\"xajax_new_tipo_objeto();\" onMouseOver=\"".get_my_tiptext("Click aqu&iacute; para agregar un NUEVO Tipo de Objeto")."\"><img border=0 width='18px' src='".$str_path_inc."images/btnNuevo.gif' /><br>Nuevo</span>";		

		$my_search .= "</td>";
		
		$my_search .= "</tr></table>";
		
		$objResponse->assign ( "div_title", "innerHTML", "<strong>TIPOS DE OBJETOS</strong>" );
		
		$objResponse->assign ( "div_search", "innerHTML", $my_search );
		
		$objResponse->assign ( "div_view", "innerHTML", $my_return );
		
	//$objResponse->alert($my_return);	

	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Filtro de búsqueda

//------------------------------------------------------------

$xajax->registerFunction ( "search_tipo_objeto" );

function search_tipo_objeto($x_col, $str_search) 

{
	
	$objResponse = new xajaxResponse ( );
	
	$str_search = trim ( $str_search );
	
	if ($str_search == "") 

	{
		
		$_SESSION ["tipo_objeto_search"] = "";
		
		$_SESSION ["tipo_objeto_str_search"] = "";
		
		$_SESSION ["tipo_objeto_x_col"] = "";
		
		unset ( $_SESSION ["tipo_objeto_str_search"] );
	
	} 

	else 

	{
		if ($x_col == "xxx_todos") 

		{
			
			$m_search [] = "tio_cod";
			
			$m_search [] = "tio_nom";
			
			$m_search [] = "tio_des";
			
			$_SESSION ["tipo_objeto_search"] = " AND (";
			
			for($i = 0; $i < count ( $m_search ); $i ++) 

			{
				
				$_SESSION ["tipo_objeto_search"] .= " " . $m_search [$i] . " LIKE '%" . $str_search . "%' OR";
			
			}
			
			$_SESSION ["tipo_objeto_search"] = substr ( $_SESSION ["tipo_objeto_search"], 0, strlen ( $_SESSION ["tipo_objeto_search"] ) - 3 );
			
			$_SESSION ["tipo_objeto_search"] .= ")";
		
		} 

		else 

		{
			
			$_SESSION ["tipo_objeto_search"] = " AND " . $x_col . " LIKE '%" . $str_search . "%'";
		
		}
		
		$_SESSION ["tipo_objeto_str_search"] = $str_search;
		
		$_SESSION ["tipo_objeto_x_col"] = $x_col;
	
	}
	
	$objResponse->call ( "setTimeout('xajax_load_tipo_objeto()', 1)" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Guarda o actualiza un registro

//------------------------------------------------------------

$xajax->registerFunction ( "save_tipo_objeto" );

function save_tipo_objeto($data) 

{
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if ($data ["tio_nom"] == "") 

	{
		
		$objResponse->call ( "frm_tipo_objeto.tio_nom.focus()" );
		
		$objResponse->alert ( "Ingrese el NOMBRE del Tipo de Objeto" );
	
	} 

	else 

	{
		
		if (isset ( $data ["tio_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		$module_name = basename ( __FILE__ );
		
		switch ($type) 

		{
			
			case "new" :
				
				$dbx->insert ( "seg_tipos_objetos" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ())
					$msg_error = "No se pudo guardar el TIPO DE OBJETO";
				
				break;
			
			case "edit" :
				
				$dbx->update ( "seg_tipos_objetos", "tio_cod=" . $data ["tio_cod"] );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ())
					$msg_error = "No se pudo actualizar el TIPO DE OBJETO";
				
				break;
		
		}
		
		if (! isset ( $msg_error )) 

		{
			
			$objResponse->call ( "hm('box')" );
			
			$objResponse->clear ( "box", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_load_tipo_objeto()', 10)" );
		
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

$xajax->registerFunction ( "new_tipo_objeto" );

function new_tipo_objeto() 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 2 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para INSERTAR un nuevo Tipo de Objeto!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_tipo_objeto\" id=\"frm_tipo_objeto\" onSubmit=\"return false;\">";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>NUEVO TIPO DE OBJETO</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Tipo</strong></td>";
		
		$my_return .= "<td align='left'><input name='tio_nom' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Tipo de Objeto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Descripci&oacute;n</strong></td>";
		
		$my_return .= "<td align='left'><input name='tio_des' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCI&Oacute;N del Tipo de Objeto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td colspan='2' align='center'>";
		
		$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"my_submit('save_tipo_objeto','frm_tipo_objeto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table></form>";
		
		$objResponse->assign ( "box", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('box',400,100)" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para editar los datos

//------------------------------------------------------------

$xajax->registerFunction ( "edit_tipo_objeto" );

function edit_tipo_objeto($tio_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 18 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para EDITAR Tipos de Objetos!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		if ($dbx->get ( "SELECT * FROM seg_tipos_objetos WHERE tio_cod=" . $tio_cod )) 

		{
			
			$my_return = "";
			
			$my_return .= "<form name=\"frm_tipo_objeto\" id=\"frm_tipo_objeto\" onSubmit=\"return false;\">";
			
			$my_return .= "<input name='tio_cod' type='hidden' value='" . $tio_cod . "'>";
			
			$my_return .= "<table width='100%' border='1' class='table_box'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2'>TIPO DE OBJETO: " . $tio_cod . "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Tipo</strong></td>";
			
			$my_return .= "<td align='left'><input name='tio_nom' style='width:250px;' type='text' value='" . $dbx->field ( "tio_nom" ) . "' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Tipo de Objeto" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><strong>Descripci&oacute;n</strong></td>";
			
			$my_return .= "<td align='left'><input name='tio_des' style='width:250px;' type='text' value='" . $dbx->field ( "tio_des" ) . "' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCI&Oacute;N del Tipo de Objeto" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td colspan='2' align='center'>";
			
			$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"my_submit('save_tipo_objeto','frm_tipo_objeto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
			
			$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\">";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "</table></form>";
			
			$objResponse->assign ( "box", "innerHTML", $my_return );
			
			$objResponse->call ( "sm('box',400,100)" );
		
		} 

		else 

		{
			
			$objResponse->alert ( "NO SE PUDO CARGAR LOS DATOS DEL TIPO DE OBJETO: " . $tio_cod );
		
		}
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Elimina un registro

//------------------------------------------------------------

$xajax->registerFunction ( "del_tipo_objeto" );

function del_tipo_objeto($tio_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! $dbx->delete ( "seg_tipos_objetos", "tio_cod=" . $tio_cod )) 

	{
		
		$objResponse->alert ( "NO SE PUDO ELIMINAR EL TIPO DE OBJETO: " . $tio_cod );
	
	} 

	else 

	{
		
		$objResponse->call ( "setTimeout('xajax_load_tipo_objeto()', 10)" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Confirmación para eliminar un registro

//------------------------------------------------------------

$xajax->registerFunction ( "conf_del_tipo_objeto" );

function conf_del_tipo_objeto($tio_cod) 

{
	
	global $str_path_inc;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 17 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para ELIMINAR Tipos de Objetos!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$tio_nom = "";
		
		if ($dbx->get ( "SELECT * FROM seg_tipos_objetos WHERE tio_cod=" . $tio_cod ))
			$tio_nom = $dbx->field ( "tio_nom" );
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar el Tipo de Objeto:<br>&raquo; (" . $tio_cod . ") " . $tio_nom . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_tipo_objeto(" . $tio_cod . ")\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "box", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('box',315,70)" );
	
	}
	
	return $objResponse;

}

?>