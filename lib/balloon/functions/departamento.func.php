<?php

/*
	 * funciones necesarias para el manejo de departamentos en la interfaz
	 */

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );

$xajax->registerFunction ( "load_departamentos" );

function load_departamentos($page = -1) {
	
	if ($page > 0) {
		$_SESSION ["departamento"] ["page"] = $page;
	}
	
	if (! isset ( $_SESSION ["departamento"] ["page"] )) {
		$_SESSION ["departamento"] ["page"] = 1;
	}
	
	$dbx = new MySql ( );
	
	$dbx->paginate = true;
	
	$dbx->page_size = 10;
	
	$dbx->page = $_SESSION ["departamento"] ["page"];
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! isset ( $_SESSION ["departamento_search"] ))
		$_SESSION ["departamento_search"] = "";
	
	if (check_access_opc ( 138 ) == FALSE) {
		
		$msg = "No tiene los permisos necesarios para visualizar la lista de Departamentos";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		if ($dbx->query ( "SELECT * FROM departamento ORDER BY dep_nom ASC" )) {
			
			$my_return = "";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			$my_return .= "<th width='50px'>C&Oacute;D.</th>\n";
			
			$my_return .= "<th>NOMBRE</th>";
			
			$my_return .= "<th>ABREVIATURA</th>";
			
			$my_return .= "<th>TAMANIO DE POBLACI&Oacute;N</th>";
			
			if (check_access_opc ( 139 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			}
			
			if (check_access_opc ( 140 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
			
			}
			
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			while ( $dbx->get () ) 

			{
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='center'>" . $n ++ . "</td>";
				
				$my_return .= "<td align='center'>" . $dbx->field ( "dep_cod" ) . "</td>";
				
				$my_return .= "<td>" . $dbx->field ( "dep_nom" ) . "</td><td>" . $dbx->field ( "dep_abr" ) . "</td><td>" . $dbx->field ( "dep_pob" ) . "&nbsp;</td>";
				
				if (check_access_opc ( 139 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Editar el Departamento: " . $dbx->field ( "dep_nom" ) ) . "\" href='#' onclick='xajax_edit_departamento(" . $dbx->field ( "dep_cod" ) . ")'><img src='images/editar.gif' border='0' /></a></td>";
				
				}
				
				if (check_access_opc ( 140 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Eliminar el Departamento: " . $dbx->field ( "dep_nom" ) ) . "\" href='#' onclick='xajax_conf_del_departamento(" . $dbx->field ( "dep_cod" ) . ")'><img src='images/eliminar.gif' border='0' /></a></td>";
				
				}
				
				$my_return .= "</tr>";
			
			}
			
			$my_return .= "</table>";
			
			$_SESSION ["departamento"] ["page"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			if (isset ( $_SESSION ["departamento_str_search"] ))
				$my_paginate .= " encontrados";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["departamento"] ["page"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["departamento"] ["page"] - 1) ) . "\" href='#' onclick='xajax_load_departamentos(" . ($_SESSION ["departamento"] ["page"] - 1) . ")'><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["departamento"] ["page"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["departamento"] ["page"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["departamento"] ["page"] + 1) ) . "\" href='#' onclick='xajax_load_departamentos(" . ($_SESSION ["departamento"] ["page"] + 1) . ")'><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			$objResponse->assign ( "div_pag", "innerHTML", $my_paginate );
		
		} else {
			
			$my_return = "No se encontraron registros de departamentos!";
			
			$my_return = "<span class='txt_error'>" . $my_return . "</span>";
		
		}
		
		$m_search [] = "xxx_todos";
		$l_search [] = "Todos";
		
		$m_search [] = "dep_cod";
		$l_search [] = "C&oacute;digo";
		
		$m_search [] = "dep_nom";
		$l_search [] = "Nombre";
		
		$m_search [] = "dep_pob";
		$l_search [] = "Poblaci&oacute;n";
		
		$my_search = "";
		
		$my_search .= "<table width='95%' border=0><tr><td align='center'>";
		
		$my_search .= "<span class='txt_normal'>Buscar ";
		
		$my_search_val = "";
		
		if (isset ( $_SESSION ["departamento_str_search"] ))
			$my_search_val = $_SESSION ["departamento_str_search"];
		
		$my_search .= "<input type='text' id='txt_search' value='$my_search_val'>";
		
		$my_search .= " por";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<select id='x_col'>";
		
		for($i = 0; $i < count ( $m_search ); $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $_SESSION ["departamento_x_col"] ) && $_SESSION ["departamento_x_col"] == $m_search [$i])
				$selected = "selected='selected'";
			
			$my_search .= "<option value='" . $m_search [$i] . "'>" . $l_search [$i] . "</option>";
		
		}
		
		$my_search .= "</select>";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<input onClick=\"xajax_search_departamento(getElementById('x_col').value,getElementById('txt_search').value);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para BUSCAR" ) . "\" class='btn_normal' type='button' value='Iniciar B&uacute;squeda'>";
		
		$my_search .= "</span>";
		
		$my_search .= "</td><td width='100px' align='center' class=\"link_panel\">";
		
		$my_search .= "<span class='my_href' onclick=\"xajax_new_departamento();\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para agregar un NUEVO Departamento" ) . "\"><img border=0 width='18px' src='" . $str_path_inc . "images/btnNuevo.gif' /><br>Nuevo</span>";
		
		$my_search .= "</td>";
		
		$my_search .= "</tr></table>";
		
		$objResponse->assign ( "div_title", "innerHTML", "<strong>DEPARTAMENTOS</strong>" );
		
		$objResponse->assign ( "div_search", "innerHTML", $my_search );
		
		$objResponse->assign ( "div_view", "innerHTML", $my_return );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "new_departamento" );

function new_departamento() 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 141 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para INSERTAR un nuevo Departamento!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_tipo_objeto\" id=\"frm_tipo_objeto\" onSubmit=\"return false;\">";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>NUEVO DEPARTAMENTO</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Nombre</strong></td>";
		
		$my_return .= "<td align='left'><input name='dep_nom' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Departamento" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Poblacion</strong></td>";
		
		$my_return .= "<td align='left'><input name='dep_pob' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la POBLACI&Oacute;N del Departamento" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td colspan='2' align='center'>";
		
		$my_return .= "<input class='btn_normal' type='submit' value='Guardar' onClick=\"my_submit('save_departamento','frm_tipo_objeto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\">";
		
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

?>
