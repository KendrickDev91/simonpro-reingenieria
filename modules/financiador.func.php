<?php

####################################################################

# Funciones para el módulo FINANCIADOR

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//------------------------------------------------------------

//Carga los datos

//------------------------------------------------------------

$xajax->registerFunction ( "load_financiador" );

function load_financiador($page = -1) 

{
	
	if ($page > 0) {
		$_SESSION ["financiador"] ["page"] = $page;
	}
	
	if (! isset ( $_SESSION ["financiador"] ["page"] )) {
		$_SESSION ["financiador"] ["page"] = 1;
	}
	
	$dbx = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	global $str_path_inc;
	
	//$dbx->page_size=10;	

	$dbx->page = $_SESSION ["financiador"] ["page"];
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! isset ( $_SESSION ["financiador"] ["search"] ))
		$_SESSION ["financiador"] ["search"] = "";
	
	$my_return = "";
	
	if (check_access_opc ( 23 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para visualizar el listado de financiadores";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		if ($dbx->query ( "SELECT * FROM financiador " . $_SESSION ["financiador"] ["search"] . " ORDER BY fin_tip ASC, fin_nom ASC" )) 

		{
			
			//$my_return.="<fieldset class=\"field_view\">";			

			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			$my_return .= "<th width='50px'>C&Oacute;D.</th>\n";
			
			$my_return .= "<th>TIPO</th>\n";
			
			$my_return .= "<th>NOMBREE</th>";
			
			$my_return .= "<th>CONTACTO</th>";
			
			$my_return .= "<th>TEL&Eacute;FONO</th>";
			
			$my_return .= "<th>DIRECCI&Oacute;N</th>";
			
			$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
			
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			while ( $dbx->get () ) 

			{
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='center'>" . $n ++ . "</td>";
				
				$my_return .= "<td align='center'>" . $dbx->field ( "fin_cod" ) . "</td>";
				
				//$tipo=($dbx->field("fin_tip")==0)?"Internos":"Externos";				

				$my_return .= "<td align='center'>" . (($dbx->field ( "fin_tip" ) == 0) ? "Internos" : "Externos") . "</td>";
				
				$my_return .= "<td>" . $dbx->field ( "fin_nom" ) . "</td>";
				
				$my_return .= "<td>" . $dbx->field ( "fin_con" ) . "&nbsp;</td>";
				
				$my_return .= "<td>" . $dbx->field ( "fin_tel" ) . "&nbsp;</td>";
				
				$my_return .= "<td>" . $dbx->field ( "fin_dir" ) . "&nbsp;</td>";
				
				$my_return .= "<td class='tdCenter'><span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el Financiador: " . $dbx->field ( "fin_nom" ) ) . "\" onclick='xajax_edit_financiador(" . $dbx->field ( "fin_cod" ) . ")'><img src='images/editar.gif' border='0' /></span></td>";
				
				$my_return .= "<td class='tdCenter'><span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar el Financiador: " . $dbx->field ( "fin_nom" ) ) . "\" onclick='xajax_conf_del_financiador(" . $dbx->field ( "fin_cod" ) . ")'><img src='images/eliminar.gif' border='0' /></span></td>";
				
				$my_return .= "</tr>";
			
			}
			
			$my_return .= "</table>";
			
			//$my_return.="</fieldset>";			

			$_SESSION ["financiador"] ["page"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			if (isset ( $_SESSION ["financiador"] ["str_search"] ))
				$my_paginate .= " encontrados";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["financiador"] ["page"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["financiador"] ["page"] - 1) ) . "\" href='#' onclick='xajax_load_financiador(" . ($_SESSION ["financiador"] ["page"] - 1) . ")'><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["financiador"] ["page"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["financiador"] ["page"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["financiador"] ["page"] + 1) ) . "\" href='#' onclick='xajax_load_financiador(" . ($_SESSION ["financiador"] ["page"] + 1) . ")'><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			/*
				$my_return.="<br /><br />";
				$my_return.="<fieldset class=\"field_view\">";
				$my_return.="<div id=\"div_pag\">".$my_paginate."</div>";
				$my_return.="</fieldset>";
				*/
			
			$objResponse->assign ( "div_pag", "innerHTML", $my_paginate );
		
		} 

		else 

		{
			
			$my_return = "NO SE ENCONTRARON REGISTROS DE FINANCIADORES!";
			
			//$objResponse->alert($my_return);						

			//$objResponse->alert($dbx->sql);			

			$my_return = "<span class='txt_error'>" . $my_return . "</span>";
		
		}
		
		$m_search [] = "xxx_todos";
		$l_search [] = "Todos";
		
		$m_search [] = "fin_cod";
		$l_search [] = "C&oacute;digo";
		
		$m_search [] = "fin_con";
		$l_search [] = "Contacto";
		
		$m_search [] = "fin_tel";
		$l_search [] = "Tel&eacute;fono";
		
		$my_search = "";
		
		//$my_search.="<fieldset class=\"field_view\">";		

		$my_search .= "<table width='95%' border=0><tr><td align='center'>";
		
		$my_search .= "<span class='txt_normal'>Buscar ";
		
		$my_search_val = "";
		if (isset ( $_SESSION ["financiador"] ["str_search"] ))
			$my_search_val = $_SESSION ["financiador"] ["str_search"];
		
		$my_search .= "<input type='text' id='txt_search' value='$my_search_val'>";
		
		$my_search .= " por";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<select id='x_col'>";
		
		for($i = 0; $i < count ( $m_search ); $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $_SESSION ["financiador"] ["x_col"] ) && $_SESSION ["financiador"] ["x_col"] == $m_search [$i])
				$selected = "selected='selected'";
			
			$my_search .= "<option $selected value='" . $m_search [$i] . "'>" . $l_search [$i] . "</option>";
		
		}
		
		$my_search .= "</select>";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<input onClick=\"xajax_search_financiador(getElementById('x_col').value,getElementById('txt_search').value);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para BUSCAR" ) . "\" class='btn_normal' type='button' value='Iniciar B&uacute;squeda'>";
		
		$my_search .= "</span>";
		
		$my_search .= "</td><td width='100px' align='center' class=\"link_panel\">";
		
		//$my_search.="<span class='my_href' onclick=\"xajax_new_financiador();\" onMouseOver=\"".get_my_tiptext("Click aqu&iacute; para agregar un NUEVO Financiador")."\"><img border=0 width='18px' src='".$str_path_inc."images/btnNuevo.gif' /><br>Nuevo</span>";		

		$my_search .= "</td>";
		
		$my_search .= "</tr></table>";
		
		//$my_search.="</fieldset>";		

		//$my_return=ch."<br><br>".$my_return;		

		$objResponse->assign ( "div_title", "innerHTML", "<strong>FINANCIADORES</strong>" );
		
		$objResponse->assign ( "div_search", "innerHTML", $my_search );
		
		$objResponse->assign ( "div_view", "innerHTML", $my_return );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Filtro de búsqueda

//------------------------------------------------------------

$xajax->registerFunction ( "search_financiador" );

function search_financiador($x_col, $str_search) 

{
	
	$objResponse = new xajaxResponse ( );
	
	$str_search = trim ( $str_search );
	
	if ($str_search == "") 

	{
		
		$_SESSION ["financiador"] ["search"] = "";
		
		$_SESSION ["financiador"] ["str_search"] = "";
		
		$_SESSION ["financiador"] ["x_col"] = "";
		
		unset ( $_SESSION ["financiador"] ["str_search"] );
	
	} 

	else 

	{
		if ($x_col == "xxx_todos") 

		{
			
			$m_search [] = "fin_cod";
			
			$m_search [] = "fin_con";
			
			$m_search [] = "fin_tel";
			
			$_SESSION ["financiador"] ["search"] = "WHERE";
			
			for($i = 0; $i < count ( $m_search ); $i ++) 

			{
				
				$_SESSION ["financiador"] ["search"] .= " " . $m_search [$i] . " LIKE '%" . $str_search . "%' OR";
			
			}
			
			$_SESSION ["financiador"] ["search"] = substr ( $_SESSION ["financiador"] ["search"], 0, strlen ( $_SESSION ["financiador"] ["search"] ) - 3 );
		
		} 

		else 

		{
			
			$_SESSION ["financiador"] ["search"] = "WHERE " . $x_col . " LIKE '%" . $str_search . "%'";
		
		}
		
		$_SESSION ["financiador"] ["str_search"] = $str_search;
		
		$_SESSION ["financiador"] ["x_col"] = $x_col;
	
	}
	
	$objResponse->call ( "setTimeout('xajax_load_financiador()', 1)" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Guarda o actualiza un registro

//------------------------------------------------------------

$xajax->registerFunction ( "save_financiador" );

function save_financiador($data) 

{
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if ($data ["fin_nom"] == "") 

	{
		
		$objResponse->call ( "frm_financiador.fin_nom.focus()" );
		
		$objResponse->alert ( "Ingrese el NOMBRE del Financiador" );
	
	} 

	else 

	{
		
		if (isset ( $data ["fin_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		$module_name = basename ( __FILE__ );
		
		switch ($type) 

		{
			
			case "new" :
				
				$dbx->insert ( "financiador" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ())
					$msg_error = "No se pudo guardar el FINANCIADOR";
				
				break;
			
			case "edit" :
				
				$dbx->update ( "financiador", "fin_cod=" . $data ["fin_cod"] );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ())
					$msg_error = "No se pudo actualizar el FINANCIADOR";
				
				break;
		
		}
		
		if (! isset ( $msg_error )) 

		{
			
			$objResponse->call ( "hm('box')" );
			
			$objResponse->clear ( "box", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_load_financiador()', 10)" );
		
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

$xajax->registerFunction ( "new_financiador" );

function new_financiador($divid) 

{
	
	$dbx = new MySql ( );
	
	global $str_path_inc;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 24 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para INSERTAR un nuevo Financiador!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_financiador\" id=\"frm_financiador\" onSubmit=\"return false;\">";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>NUEVO FINANCIADOR</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2' align='right'>";
		
		$my_return .= "<span class='my_href' onClick=\"my_submit('save_financiador','frm_financiador');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></span>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Nombre</strong></td>";
		
		$my_return .= "<td align='left'><input name='fin_nom' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Financiador" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Contacto</strong></td>";
		
		$my_return .= "<td align='left'><input name='fin_con' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el nombre del CONTACTO del Financiador" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Tel&eacute;fono</strong></td>";
		
		$my_return .= "<td align='left'><input name='fin_tel' maxlength='10' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el n&uacute;mero de TEL&Eacute;FONO del Financiador" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Direcci&oacute;n</strong></td>";
		
		$my_return .= "<td align='left'><input name='fin_dir' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el nombre la DIRECCI&Oacute;N del Financiador" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Tipo</strong></td>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<select onChange=\"xajax_load_municipios_fin(this.value);\" name=\"fin_tip\" title='box'>";
		
		$my_return .= "<option value='1'>Financiador Externo</option>";
		
		$my_return .= "<option value='0'>Municipio</option>";
		
		$my_return .= "</select>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><div id='lbl_mun'></div></td>";
		
		$my_return .= "<td align='left'><div id='mun_mun'></div></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table></form>";
		
		$objResponse->assign ( "box", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('box',400,200)" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga los municipios

//------------------------------------------------------------

$xajax->registerFunction ( "load_municipios_fin" );

function load_municipios_fin($fin_tip) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	//$objResponse->alert($fin_tip);	

	if ($fin_tip == 0) 

	{
		
		if ($dbx->query ( "SELECT mun_cod,mun_nom FROM municipio ORDER BY mun_nom ASC" )) 

		{
			
			$my_return = "<select name='fin_mun_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el MUNICIPIO" ) . "\">";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $_SESSION ["finandiacor"] ["fin_mun_cod"] )) 

				{
					
					if ($_SESSION ["finandiacor"] ["fin_mun_cod"] == $dbx->field ( "mun_cod" )) 

					{
						
						$selected = "selected='selected'";
					
					}
				
				}
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "mun_cod" ) . "'>" . $dbx->field ( "mun_nom" ) . "</option>";
			
			}
			
			$my_return .= "</select>";
		
		}
		
		$objResponse->assign ( "lbl_mun", "innerHTML", "<strong>Municipio</strong>" );
		
		$objResponse->assign ( "mun_mun", "innerHTML", $my_return );
	
	} 

	else 

	{
		
		$objResponse->assign ( "lbl_mun", "innerHTML", "" );
		
		$objResponse->assign ( "mun_mun", "innerHTML", "" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para editar los datos

//------------------------------------------------------------

$xajax->registerFunction ( "edit_financiador" );

function edit_financiador($fin_cod) 

{
	
	$dbx = new MySql ( );
	
	global $str_path_inc;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 127 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para EDITAR Financiadores!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		if ($dbx->get ( "SELECT * FROM financiador WHERE fin_cod=" . $fin_cod )) 

		{
			
			$my_return = "";
			
			$my_return .= "<form name=\"frm_financiador\" id=\"frm_financiador\" onSubmit=\"return false;\">";
			
			$my_return .= "<input name='fin_cod' type='hidden' value='" . $fin_cod . "'>";
			
			$my_return .= "<table width='100%' border='1' class='table_box'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2'>FINANCIADOR: " . $fin_cod . "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2' align='right'>";
			
			$my_return .= "<span class='my_href' onClick=\"my_submit('save_financiador','frm_financiador');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></span>";
			
			$my_return .= "&nbsp;&nbsp;";
			
			$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
			
			$my_return .= "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Nombre</strong></td>";
			
			$my_return .= "<td align='left'><input name='fin_nom' style='width:250px;' type='text' value='" . $dbx->field ( "fin_nom" ) . "' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Financiador" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><strong>Contacto</strong></td>";
			
			$my_return .= "<td align='left'><input name='fin_con' style='width:250px;' type='text' value='" . $dbx->field ( "fin_con" ) . "' onMouseOver=\"" . get_my_tiptext ( "Ingrese el nombre del CONTACTO del Financiador" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><strong>Tel&eacute;fono</strong></td>";
			
			$my_return .= "<td align='left'><input name='fin_tel' maxlength='10' style='width:250px;' type='text' value='" . $dbx->field ( "fin_tel" ) . "' onMouseOver=\"" . get_my_tiptext ( "Ingrese el n&uacute;mero de TEL&Eacute;FONO del Financiador" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><strong>Direcci&oacute;n</strong></td>";
			
			$my_return .= "<td align='left'><input name='fin_dir'  style='width:250px;' type='text' value='" . $dbx->field ( "fin_dir" ) . "' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DIRECCI&Oacute;N del Financiador" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<td align='right'><strong>Tipo</strong></td>";
			
			$my_return .= "<td align='left'>";
			
			$my_return .= "<select onChange=\"xajax_load_municipios_fin(this.value);\" name=\"fin_tip\" title='box'>";
			
			$selected = "";
			if ($dbx->field ( "fin_tip" ) == 1)
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='1'>Financiador Externo</option>";
			
			$selected = "";
			if ($dbx->field ( "fin_tip" ) == 0)
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='0'>Municipio</option>";
			
			$my_return .= "</select>";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><div id='lbl_mun'></div></td>";
			
			$my_return .= "<td align='left'><div id='mun_mun'></div></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "</table></form>";
			
			$objResponse->assign ( "box", "innerHTML", $my_return );
			
			$objResponse->call ( "sm('box',400,200)" );
			
			if ($dbx->field ( "fin_tip" ) == 0) 

			{
				
				$_SESSION ["finandiacor"] ["fin_mun_cod"] = $dbx->field ( "fin_mun_cod" );
				
				$objResponse->call ( "xajax_load_municipios_fin(0)" );
			
			}
		
		} 

		else 

		{
			
			$objResponse->alert ( "NO SE PUDO CARGAR LOS DATOS DEL FINANCIADOR: " . $fin_cod );
		
		}
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Elimina un registro

//------------------------------------------------------------

$xajax->registerFunction ( "del_financiador" );

function del_financiador($fin_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! $dbx->delete ( "financiador", "fin_cod=" . $fin_cod )) 

	{
		
		$objResponse->alert ( "NO SE PUDO ELIMINAR EL FINANCIADOR: " . $fin_cod );
	
	} 

	else 

	{
		
		$objResponse->call ( "setTimeout('xajax_load_financiador()', 10)" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Confirmación para eliminar un registro

//------------------------------------------------------------

$xajax->registerFunction ( "conf_del_financiador" );

function conf_del_financiador($fin_cod) 

{
	
	global $str_path_inc;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 128 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para ELIMINAR Financiadores!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$fin_nom = "";
		
		if ($dbx->get ( "SELECT * FROM financiador WHERE fin_cod=" . $fin_cod ))
			$fin_nom = $dbx->field ( "fin_nom" );
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar el Financiador:<br>&raquo; (" . $fin_cod . ") " . $fin_nom . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_financiador(" . $fin_cod . ")\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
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