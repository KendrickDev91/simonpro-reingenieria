<?php

####################################################################

# Funciones para el módulo PROYECTOS INSPECCIONADORES

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//------------------------------------------------------------

//Carga los datos

//------------------------------------------------------------

$xajax->registerFunction ( "load_municipio" );

function load_municipio($page = -1) 

{
	
	if ($page > 0) {
		$_SESSION ["municipio"] ["page"] = $page;
	}
	
	if (! isset ( $_SESSION ["municipio"] ["page"] )) {
		$_SESSION ["municipio"] ["page"] = 1;
	}
	
	$dbx = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	global $str_path_inc;
	
	//$dbx->page_size=10;	

	$dbx->page = $_SESSION ["municipio"] ["page"];
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (! isset ( $_SESSION ["municipio"] ["search"] ))
		$_SESSION ["municipio"] ["search"] = "";
	
	$my_return = "";
	
	if (check_access_opc ( 53 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para visualizar el listado de Proyectos" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} 

	else 

	{
		
		$my_sql = "";
		
		$my_sql .= "SELECT municipio.*, mun_nom, prv_nom, dep_nom, eje_rso, mon_abr ";
		
		$my_sql .= "FROM municipio,mun_pro, municipio, provincia, departamento, ejecutor, moneda ";
		
		$my_sql .= "WHERE municipio.pro_cod=mun_pro.mup_pro_cod ";
		
		$my_sql .= "AND municipio.mun_cod=mun_pro.mup_mun_cod ";
		
		$my_sql .= "AND provincia.prv_cod=mun_pro.mup_prv_cod ";
		
		$my_sql .= "AND departamento.dep_cod=mun_pro.mup_dep_cod ";
		
		$my_sql .= "AND ejecutor.eje_cod=municipio.pro_eje_cod ";
		
		$my_sql .= "AND moneda.mon_cod=municipio.pro_mon_cod ";
		
		$my_sql .= $_SESSION ["municipio"] ["search"];
		
		$my_sql .= "ORDER BY pro_cod DESC";
		
		if ($dbx->query ( $my_sql )) 

		{
			
			$my_return .= "<fieldset class=\"field_view\">";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			$my_return .= "<th width='50px'>C&Oacute;D.</th>\n";
			
			$my_return .= "<th>DEPARTAMENTO</th>";
			
			$my_return .= "<th>PROVINCIA</th>";
			
			$my_return .= "<th>MUNICIPIO</th>";
			
			$my_return .= "<th>PROYECTO</th>";
			
			$my_return .= "<th>EJECUTOR</th>";
			
			$my_return .= "<th>MONTO</th>";
			
			if (check_access_opc ( 51 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			}
			
			if (check_access_opc ( 52 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
			
			}
			
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			while ( $dbx->get () ) 

			{
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='center'>" . $n ++ . "</td>";
				
				$my_return .= "<td align='center'>" . $dbx->field ( "pro_cod" ) . "</td>";
				
				$my_return .= "<td align='left'>" . $dbx->field ( "dep_nom" ) . "</td>";
				
				$my_return .= "<td align='left'>" . $dbx->field ( "prv_nom" ) . "</td>";
				
				$my_return .= "<td align='left'>" . $dbx->field ( "mun_nom" ) . "</td>";
				
				$my_return .= "<td align='left'>" . $dbx->field ( "pro_nom" ) . "</td>";
				
				$my_return .= "<td align='left'>" . $dbx->field ( "eje_rso" ) . "</td>";
				
				$my_return .= "<td align='right'>" . my_format ( $dbx->field ( "pro_mon" ) ) . " " . $dbx->field ( "mon_abr" ) . "</td>";
				
				if (check_access_opc ( 51 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Editar el Proyecto: " . $dbx->field ( "pro_nom" ) ) . "\" href='#' onclick='xajax_edit_municipio(" . $dbx->field ( "pro_cod" ) . ")'><img src='images/editar.gif' border='0' /></a></td>";
				
				}
				
				if (check_access_opc ( 52 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><a onMouseOver=\"" . get_my_tiptext ( "Eliminar el Proyecto: " . $dbx->field ( "pro_nom" ) ) . "\" href='#' onclick='xajax_conf_del_municipio(" . $dbx->field ( "pro_cod" ) . ")'><img src='images/eliminar.gif' border='0' /></a></td>";
				
				}
				
				$my_return .= "</tr>";
			
			}
			
			$my_return .= "</table>";
			
			$my_return .= "</fieldset>";
			
			$_SESSION ["municipio"] ["page"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			if (isset ( $_SESSION ["municipio"] ["str_search"] ))
				$my_paginate .= " encontrados";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["municipio"] ["page"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["municipio"] ["page"] - 1) ) . "\" href='#' onclick='xajax_load_municipio(" . ($_SESSION ["municipio"] ["page"] - 1) . ")'><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["municipio"] ["page"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["municipio"] ["page"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["municipio"] ["page"] + 1) ) . "\" href='#' onclick='xajax_load_municipio(" . ($_SESSION ["municipio"] ["page"] + 1) . ")'><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			$my_return .= "<br /><br />";
			
			$my_return .= "<fieldset class=\"field_view\">";
			
			$my_return .= "<div id=\"div_pag\">" . $my_paginate . "</div>";
			
			$my_return .= "</fieldset>";
		
		} 

		else 

		{
			
			$my_return = "NO SE ENCONTRARON REGISTROS DE PROYECTOS!";
			
			$objResponse->alert ( utf8_encode ( $my_return ) );
			
			//$objResponse->alert($dbx->sql);			

			$my_return = "<span class='txt_error'>" . $my_return . "</span>";
		
		}
		
		$m_search [] = "xxx_todos";
		$l_search [] = "Todos";
		
		$m_search [] = "pro_cod";
		$l_search [] = "C&oacute;digo";
		
		$m_search [] = "pro_nom";
		$l_search [] = "Nombre";
		
		$m_search [] = "pro_app";
		$l_search [] = "Paterno";
		
		$m_search [] = "pro_apm";
		$l_search [] = "Materno";
		
		$m_search [] = "pro_tel";
		$l_search [] = "Tel&eacute;fono";
		
		$my_search = "";
		
		$my_search .= "<fieldset class=\"field_view\">";
		
		$my_search .= "<table width='95%' border=0><tr><td align='center'>";
		
		$my_search .= "<span class='txt_normal'>Buscar ";
		
		$my_search_val = "";
		if (isset ( $_SESSION ["municipio"] ["str_search"] ))
			$my_search_val = $_SESSION ["municipio"] ["str_search"];
		
		$my_search .= "<input type='text' id='txt_search' value='$my_search_val'>";
		
		$my_search .= " por";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<select id='x_col'>";
		
		for($i = 0; $i < count ( $m_search ); $i ++) 

		{
			
			$my_search .= "<option value='" . $m_search [$i] . "'>" . $l_search [$i] . "</option>";
		
		}
		
		$my_search .= "</select>";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<input onClick=\"xajax_search_municipio(getElementById('x_col').value,getElementById('txt_search').value);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para BUSCAR" ) . "\" class='btn_normal' type='button' value='Iniciar B&uacute;squeda'>";
		
		$my_search .= "</span>";
		
		$my_search .= "</td><td width='100px' align='center' class=\"link_panel\">";
		
		if (check_access_opc ( 50 ) == TRUE) 

		{
			
			$my_search .= "<a href='#' onclick=\"xajax_new_municipio();\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para agregar un NUEVO T&eacute;cnico" ) . "\"><img border=0 width='18px' src='" . $str_path_inc . "images/btnNuevo.gif' /><br>Nuevo</a>";
		
		}
		
		$my_search .= "</td>";
		
		$my_search .= "</tr></table>";
		
		$my_search .= "</fieldset>";
		
		$my_return = "<fieldset class=\"field_title\"><div id=\"div_title\"><strong>PROYECTOS</strong></div></fieldset><br/><br/>" . $my_search . "<br><br>" . $my_return;
		
		if (! isset ( $_SESSION ["municipio"] ["str_search"] ))
			$objResponse->assign ( "div_search", "innerHTML", $my_search );
		
		$objResponse->assign ( "div_view", "innerHTML", utf8_encode ( $my_return ) );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Filtro de búsqueda

//------------------------------------------------------------

$xajax->registerFunction ( "search_municipio" );

function search_municipio($x_col, $str_search) 

{
	
	$objResponse = new xajaxResponse ( );
	
	$str_search = trim ( $str_search );
	
	if ($str_search == "") 

	{
		
		$_SESSION ["municipio"] ["search"] = "";
		
		$_SESSION ["municipio"] ["str_search"] = "";
		
		unset ( $_SESSION ["municipio"] ["str_search"] );
	
	} 

	else 

	{
		if ($x_col == "xxx_todos") 

		{
			
			$m_search [] = "pro_cod";
			
			$m_search [] = "pro_nom";
			
			$m_search [] = "pro_app";
			
			$m_search [] = "pro_apm";
			
			$m_search [] = "pro_tel";
			
			$_SESSION ["municipio"] ["search"] = "WHERE";
			
			for($i = 0; $i < count ( $m_search ); $i ++) 

			{
				
				$_SESSION ["municipio"] ["search"] .= " " . $m_search [$i] . " LIKE '%" . $str_search . "%' OR";
			
			}
			
			$_SESSION ["municipio"] ["search"] = substr ( $_SESSION ["municipio"] ["search"], 0, strlen ( $_SESSION ["municipio"] ["search"] ) - 3 );
		
		} 

		else 

		{
			
			$_SESSION ["municipio"] ["search"] = "WHERE " . $x_col . " LIKE '%" . $str_search . "%'";
		
		}
		
		$_SESSION ["municipio"] ["str_search"] = $str_search;
	
	}
	
	$objResponse->call ( "setTimeout('xajax_load_municipio()', 10)" );
	
	return $objResponse;

}

//------------------------------------------------------------

//Guarda o actualiza un registro

//------------------------------------------------------------

$xajax->registerFunction ( "save_municipio" );

function save_municipio($data) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	$msg_error = "";
	
	if ($data ["pro_nom"] == "") 

	{
		
		$msg_error .= "- Ingrese el NOMBRE del Proyecto!\n";
	
	}
	
	if ($data ["pro_mon"] == "") 

	{
		
		$msg_error .= "- Ingrese el MONTO del Proyecto!\n";
	
	}
	
	if (isset ( $msg_error ) && $msg_error != "") 

	{
		
		$msg_error = "Se necesitan los siguientes datos:\n" . $msg_error;
		
		$objResponse->alert ( utf8_encode ( $msg_error ) );
	
	} 

	else 

	{
		
		if ($msg_error == "")
			unset ( $msg_error );
		
		if (isset ( $data ["pro_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		$data ["pro_fei"] = $data ["fei_year"] . "/" . $data ["fei_month"] . "/" . $data ["fei_day"];
		
		///$objResponse->alert($data["pro_fei"]);		

		switch ($type) 

		{
			
			case "new" :
				
				$dbx->insert ( "municipio" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ()) 

				{
					
					$msg_error = "No se pudo guardar el PROYECTO";
				
				} 

				else 

				{
					
					$data ["mup_pro_cod"] = mysql_insert_id ();
					
					$dbx->insert ( "mun_pro" );
					
					foreach ( $data as $index => $value ) 

					{
						
						$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->insert ()) 

					{
						
						$msg_error = "No se pudo guardar la relación de Municipios";
						
						$objResponse->alert ( $dbx->sql );
					
					}
				
				}
				
				break;
			
			case "edit" :
				
				$dbx->update ( "municipio", "pro_cod=" . $data ["pro_cod"] );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ()) 

				{
					
					$msg_error = "No se pudo actualizar el PROYECTO";
				
				} 

				elseif ($dbx->delete ( "mun_pro", "mup_pro_cod=" . $data ["pro_cod"] )) 

				{
					
					$data ["mup_pro_cod"] = $data ["pro_cod"];
					
					$dbx->insert ( "mun_pro" );
					
					foreach ( $data as $index => $value ) 

					{
						
						$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->insert ()) 

					{
						
						$msg_error = "No se pudo guardar la relación de Municipios";
						
						$objResponse->alert ( $dbx->sql );
					
					}
				
				} 

				else 

				{
					
					$msg_error = "No se pudo actualizar la relación de Municipios";
				
				}
				
				break;
		
		}
		
		if (! isset ( $msg_error )) 

		{
			
			$objResponse->call ( "hm('box')" );
			
			$objResponse->clear ( "box", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_load_municipio()', 10)" );
		
		} 

		else 

		{
			
			$objResponse->alert ( utf8_encode ( $msg_error ) . "\nError encontrado:\n" . $dbx->str_error );
		
		}
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga las provincias

//------------------------------------------------------------

$xajax->registerFunction ( "load_provincias" );

function load_provincias($mup_dep_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	//$objResponse->alert($mup_dep_cod);	

	if ($dbx->query ( "SELECT * FROM provincia WHERE prv_dep_cod=" . $mup_dep_cod . " ORDER BY prv_nom ASC" )) 

	{
		
		$my_return = "<select onChange=\"javascript:xajax_load_municipios(this.value);\" name='mup_prv_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione la PROVINCIA" ) . "\">";
		
		while ( $dbx->get () ) 

		{
			
			$selected = "";
			
			if (isset ( $_SESSION ["municipio"] ["mup_prv_cod"] ) && $_SESSION ["municipio"] ["mup_prv_cod"] == $dbx->field ( "prv_cod" )) 

			{
				
				$selected = "selected='selected'";
				
				$mup_prv_cod = $dbx->field ( "prv_cod" );
			
			} 

			elseif (! isset ( $mup_prv_cod )) 

			{
				
				$mup_prv_cod = $dbx->field ( "prv_cod" );
			
			}
			
			$my_return .= "<option " . $selected . " value='" . $dbx->field ( "prv_cod" ) . "'>" . $dbx->field ( "prv_nom" ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		//$objResponse->alert($my_return);		

		if (isset ( $mup_prv_cod ))
			$objResponse->call ( "setTimeout('xajax_load_municipios(" . $mup_prv_cod . ")', 1)" );
			
		//if(isset($mup_prv_cod))$objResponse->call("xajax_load_municipios(".$mup_prv_cod.")");		

		$objResponse->assign ( "div_prv", "innerHTML", $my_return );
	
	} 

	else 

	{
		
		$objResponse->alert ( "No se encontraron PROVINCIAS!\nAgrege al menos un registro para poder continuar" );
		
		$objResponse->call ( "hm('box'))" );
		
		return $objResponse;
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga los municipios

//------------------------------------------------------------

$xajax->registerFunction ( "load_municipios" );

function load_municipios($mup_prv_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	//$objResponse->alert($mup_dep_cod);	

	if ($dbx->query ( "SELECT * FROM municipio WHERE mun_prv_cod=" . $mup_prv_cod . " ORDER BY mun_nom ASC" )) 

	{
		
		$my_return = "<select name='mup_mun_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el MUNICIPIO" ) . "\">";
		
		while ( $dbx->get () ) 

		{
			
			$selected = "";
			
			if (isset ( $_SESSION ["municipio"] ["mup_mun_cod"] )) 

			{
				
				if ($_SESSION ["municipio"] ["mup_mun_cod"] == $dbx->field ( "mun_cod" )) 

				{
					
					$selected = "selected='selected'";
				
				}
			
			}
			
			$my_return .= "<option " . $selected . " value='" . $dbx->field ( "mun_cod" ) . "'>" . $dbx->field ( "mun_nom" ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		//$objResponse->alert($my_return);		

		$objResponse->assign ( "div_mun", "innerHTML", $my_return );
	
	} 

	else 

	{
		
		$objResponse->alert ( "No se encontraron MUNICIPIOS!\nAgrege al menos un registro para poder continuar" );
		
		$objResponse->call ( "hm('box'))" );
		
		return $objResponse;
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para crear un nuevo registro

//------------------------------------------------------------

$xajax->registerFunction ( "new_municipio" );

function new_municipio() 

{
	
	$dbx = new MySql ( );
	
	global $str_path_inc;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	$fei_year = date ( "Y" );
	
	$fei_month = date ( "m" );
	
	$fei_day = date ( "d" );
	
	if (check_access_opc ( 63 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para INSERTAR un nuevo Proyecto!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} 

	else 

	{
		
		if (isset ( $_SESSION ["municipio"] ["mup_dep_cod"] ))
			unset ( $_SESSION ["municipio"] ["mup_dep_cod"] );
		
		if (isset ( $_SESSION ["municipio"] ["mup_prv_cod"] ))
			unset ( $_SESSION ["municipio"] ["mup_prv_cod"] );
		
		if (isset ( $_SESSION ["municipio"] ["mup_mun_cod"] ))
			unset ( $_SESSION ["municipio"] ["mup_dep_cod"] );
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_municipio\" id=\"frm_municipio\" onSubmit=\"return false;\">";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='4'>NUEVO PROYECTO</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='4' align='right'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_municipio','frm_municipio');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<a href='#' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></a>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='120px'><strong>Departamento</strong></td>";
		
		$my_return .= "<td colspan='3'>";
		
		if ($dbx->query ( "SELECT * FROM departamento ORDER BY dep_nom ASC" )) 

		{
			
			$my_return .= "\n<select onChange=\"javascript:xajax_load_provincias(this.value);\" name='mup_dep_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el DEPARTAMENTO" ) . "\">\n";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $_SESSION ["municipio"] ["mup_dep_cod"] )) 

				{
					
					if ($dbx->field ( "dep_cod" ) == $_SESSION ["municipio"] ["mup_dep_cod"]) 

					{
						
						$selected = "selected='selected'";
						
						if (! isset ( $mup_dep_cod ))
							$mup_dep_cod = $dbx->field ( "dep_cod" );
					
					}
				
				} 

				else 

				{
					
					if (! isset ( $mup_dep_cod ))
						$mup_dep_cod = $dbx->field ( "dep_cod" );
				
				}
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "dep_cod" ) . "'>" . $dbx->field ( "dep_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
			
			$objResponse->alert ( "No se encontraron DEPARTAMENTOS!\nAgrege al menos un registro para poder continuar" );
			
			$objResponse->call ( "hm('box'))" );
			
			return $objResponse;
		
		}
		
		//$objResponse->alert($my_return);		

		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr><td align='right'><strong>Provincia</strong></td><td colspan='3'><div id='div_prv'></div></td></tr>";
		
		$my_return .= "<tr><td align='right'><strong>Municipio</strong></td><td colspan='3'><div id='div_mun'></div></td></tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Nombre</strong></td>";
		
		$my_return .= "<td colspan='3' align='left'><input name='pro_nom' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Proyecto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Fecha de Inicio</strong></td>";
		
		$my_return .= "<td colspan='3' align='left'>";
		
		$my_return .= "<select name=\"fei_day\" title='box'>";
		
		for($i = 1; $i <= 31; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fei_day ) && intval ( $fei_day ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"fei_month\" title='box'>";
		
		for($i = 1; $i <= 12; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fei_month ) && intval ( $fei_month ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"fei_year\" title='box'>";
		
		for($i = date ( "Y" ) - 80; $i <= date ( "Y" ); $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fei_year ) && intval ( $fei_year ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Monto</strong></td>";
		
		$my_return .= "<td align='left'><input onKeyPress='return vDecimal(event);' name='pro_mon' style='width:80px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el N&Uacute;MERO TELEF&Oacute;NICO del Proyecto" ) . "\"></td>";
		
		$my_return .= "<td align='right' width='67px'><strong>Moneda</strong></td>";
		
		$my_return .= "<td>";
		
		if ($dbx->query ( "SELECT * FROM moneda ORDER BY mon_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='pro_mon_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el TIPO DE MONEDA" ) . "\">\n";
			
			while ( $dbx->get () ) 

			{
				
				$my_return .= "<option value='" . $dbx->field ( "mon_cod" ) . "'>" . $dbx->field ( "mon_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Ejecutor</strong></td>";
		
		$my_return .= "<td colspan='3'>";
		
		if ($dbx->query ( "SELECT * FROM ejecutor ORDER BY eje_rso ASC" )) 

		{
			
			$my_return .= "\n<select name='pro_eje_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el EJECUTOR" ) . "\">\n";
			
			while ( $dbx->get () ) 

			{
				
				$my_return .= "<option value='" . $dbx->field ( "eje_cod" ) . "'>" . $dbx->field ( "eje_rso" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Observaciones</strong></td>";
		
		$my_return .= "<td colspan='3' align='left'><textarea rows=\"3\" name='pro_des' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCIÓN del Proyecto" ) . "\"></textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table></form>";
		
		$objResponse->assign ( "box", "innerHTML", utf8_encode ( $my_return ) );
		
		if (isset ( $mup_dep_cod ))
			$objResponse->call ( "setTimeout('xajax_load_provincias(" . $mup_dep_cod . ")', 1)" );
		
		$objResponse->call ( "sm('box',400,290)" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para editar los datos

//------------------------------------------------------------

$xajax->registerFunction ( "edit_municipio" );

function edit_municipio($pro_cod) 

{
	
	$dbx = new MySql ( );
	
	global $str_path_inc;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (check_access_opc ( 55 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para EDITAR Proyectos!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} 

	else 

	{
		
		if ($dbx->get ( "SELECT * FROM municipio WHERE pro_cod=" . $pro_cod )) 

		{
			
			//carga todos los datos			

			foreach ( $dbx->fields as $index => $value ) 

			{
				
				if (! is_integer ( $index )) 

				{
					
					eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
				
				}
			
			}
			
			$fei_year = substr ( $pro_fei, 0, 4 );
			
			$fei_month = substr ( $pro_fei, 5, 2 );
			
			$fei_day = substr ( $pro_fei, 8, 2 );
			
			if ($dbx->get ( "SELECT * FROM mun_pro WHERE mup_pro_cod=" . $pro_cod )) 

			{
				
				$_SESSION ["municipio"] ["mup_dep_cod"] = $dbx->field ( "mup_dep_cod" );
				
				$_SESSION ["municipio"] ["mup_prv_cod"] = $dbx->field ( "mup_prv_cod" );
				
				$_SESSION ["municipio"] ["mup_mun_cod"] = $dbx->field ( "mup_mun_cod" );
			
			}
			
			$my_return = "";
			
			$my_return .= "<form name=\"frm_municipio\" id=\"frm_municipio\" onSubmit=\"return false;\">";
			
			$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'>";
			
			$my_return .= "<table width='100%' border='1' class='table_box'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='4'>PROYECTO: " . $pro_cod . "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='4' align='right'>";
			
			$my_return .= "<a href='#' onClick=\"my_submit('save_municipio','frm_municipio');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
			
			$my_return .= "&nbsp;&nbsp;";
			
			$my_return .= "<a href='#' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></a>";
			
			$my_return .= "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='120px'><strong>Departamento</strong></td>";
			
			$my_return .= "<td colspan='3'>";
			
			if ($dbx->query ( "SELECT * FROM departamento ORDER BY dep_nom ASC" )) 

			{
				
				$my_return .= "\n<select onChange=\"javascript:xajax_load_provincias(this.value);\" name='mup_dep_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el DEPARTAMENTO" ) . "\">\n";
				
				while ( $dbx->get () ) 

				{
					
					$selected = "";
					
					if (isset ( $_SESSION ["municipio"] ["mup_dep_cod"] )) 

					{
						
						if ($dbx->field ( "dep_cod" ) == $_SESSION ["municipio"] ["mup_dep_cod"]) 

						{
							
							$selected = "selected='selected'";
							
							if (! isset ( $mup_dep_cod ))
								$mup_dep_cod = $dbx->field ( "dep_cod" );
						
						}
					
					} 

					else 

					{
						
						if (! isset ( $mup_dep_cod ))
							$mup_dep_cod = $dbx->field ( "dep_cod" );
					
					}
					
					$my_return .= "<option " . $selected . " value='" . $dbx->field ( "dep_cod" ) . "'>" . $dbx->field ( "dep_nom" ) . "</option>\n";
				
				}
				
				$my_return .= "</select>\n";
			
			} 

			else 

			{
				
				$objResponse->alert ( "No se encontraron DEPARTAMENTOS!\nAgrege al menos un registro para poder continuar" );
				
				$objResponse->call ( "hm('box'))" );
				
				return $objResponse;
			
			}
			
			//$objResponse->alert($my_return);			

			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr><td align='right'><strong>Provincia</strong></td><td colspan='3'><div id='div_prv'></div></td></tr>";
			
			$my_return .= "<tr><td align='right'><strong>Municipio</strong></td><td colspan='3'><div id='div_mun'></div></td></tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><strong>Nombre</strong></td>";
			
			$my_return .= "<td colspan='3' align='left'><input value='$pro_nom' name='pro_nom' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Proyecto" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><strong>Fecha de Inicio</strong></td>";
			
			$my_return .= "<td colspan='3' align='left'>";
			
			$my_return .= "<select name=\"fei_day\" title='box'>";
			
			for($i = 1; $i <= 31; $i ++) 

			{
				
				$selected = "";
				
				if (isset ( $fei_day ) && intval ( $fei_day ) == $i) {
					$selected = "selected=\"selected\"";
				}
				
				$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
			
			}
			
			$my_return .= "</select>";
			
			$my_return .= " - ";
			
			$my_return .= "<select name=\"fei_month\" title='box'>";
			
			for($i = 1; $i <= 12; $i ++) 

			{
				
				$selected = "";
				
				if (isset ( $fei_month ) && intval ( $fei_month ) == $i) {
					$selected = "selected=\"selected\"";
				}
				
				$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
			
			}
			
			$my_return .= "</select>";
			
			$my_return .= " - ";
			
			$my_return .= "<select name=\"fei_year\" title='box'>";
			
			for($i = date ( "Y" ) - 80; $i <= date ( "Y" ); $i ++) 

			{
				
				$selected = "";
				
				if (isset ( $fei_year ) && intval ( $fei_year ) == $i) {
					$selected = "selected=\"selected\"";
				}
				
				$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
			
			}
			
			$my_return .= "</select>";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><strong>Monto</strong></td>";
			
			$my_return .= "<td align='left'><input value='$pro_mon' onKeyPress='return vDecimal(event);' name='pro_mon' style='width:80px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el N&Uacute;MERO TELEF&Oacute;NICO del Proyecto" ) . "\"></td>";
			
			$my_return .= "<td align='right' width='67px'><strong>Moneda</strong></td>";
			
			$my_return .= "<td>";
			
			if ($dbx->query ( "SELECT * FROM moneda ORDER BY mon_nom ASC" )) 

			{
				
				$my_return .= "\n<select name='pro_mon_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el TIPO DE MONEDA" ) . "\">\n";
				
				while ( $dbx->get () ) 

				{
					
					$selected = "";
					
					if ($pro_mon_cod == $dbx->field ( "mon_cod" ))
						$selected = "selected=\"selected\"";
					
					$my_return .= "<option " . $selected . " value='" . $dbx->field ( "mon_cod" ) . "'>" . $dbx->field ( "mon_nom" ) . "</option>\n";
				
				}
				
				$my_return .= "</select>\n";
			
			}
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><strong>Ejecutor</strong></td>";
			
			$my_return .= "<td colspan='3'>";
			
			if ($dbx->query ( "SELECT * FROM ejecutor ORDER BY eje_rso ASC" )) 

			{
				
				$my_return .= "\n<select name='pro_eje_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el EJECUTOR" ) . "\">\n";
				
				while ( $dbx->get () ) 

				{
					
					$selected = "";
					
					if ($pro_eje_cod == $dbx->field ( "eje_cod" ))
						$selected = "selected=\"selected\"";
					
					$my_return .= "<option " . $selected . " value='" . $dbx->field ( "eje_cod" ) . "'>" . $dbx->field ( "eje_rso" ) . "</option>\n";
				
				}
				
				$my_return .= "</select>\n";
			
			}
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Observaciones</strong></td>";
			
			$my_return .= "<td colspan='3' align='left'><textarea rows=\"3\" name='pro_des' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCIÓN del Proyecto" ) . "\">$pro_des</textarea></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "</table></form>";
			
			$objResponse->assign ( "box", "innerHTML", utf8_encode ( $my_return ) );
			
			$objResponse->call ( "sm('box',400,290)" );
			
			if (isset ( $mup_dep_cod ))
				$objResponse->call ( "setTimeout('xajax_load_provincias(" . $mup_dep_cod . ")', 1)" );
		
		} 

		else 

		{
			
			$objResponse->alert ( utf8_encode ( "NO SE PUDO CARGAR LOS DATOS DEL PROYECTO: " ) . $pro_cod );
		
		}
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Elimina un registro

//------------------------------------------------------------

$xajax->registerFunction ( "del_municipio" );

function del_municipio($pro_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (! $dbx->delete ( "municipio", "pro_cod=" . $pro_cod )) 

	{
		
		$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL PROYECTO: " ) . $pro_cod );
	
	} 

	else 

	{
		
		$objResponse->call ( "setTimeout('xajax_load_municipio()', 10)" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Confirmación para eliminar un registro

//------------------------------------------------------------

$xajax->registerFunction ( "conf_del_municipio" );

function conf_del_municipio($pro_cod) 

{
	
	global $str_path_inc;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (check_access_opc ( 52 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR Proyectos!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} 

	else 

	{
		
		$pro_nom = "";
		
		if ($dbx->get ( "SELECT * FROM municipio WHERE pro_cod=" . $pro_cod )) 

		{
			
			$pro_nom = get_name ( $dbx->field ( "pro_app" ), $dbx->field ( "pro_apm" ), $dbx->field ( "pro_nom" ) );
		
		}
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar el Proyecto:<br>&raquo; (" . $pro_cod . ") " . $pro_nom . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_municipio(" . $pro_cod . ")\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "box", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('box',315,70)" );
	
	}
	
	return $objResponse;

}

?>