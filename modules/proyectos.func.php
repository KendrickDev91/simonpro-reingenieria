<?php

####################################################################


# Funciones para el módulo PROYECTOS INSPECCIONADORES


####################################################################


if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );

if (! isset ( $str_path_inc ))
	$str_path_inc = "";

require_once $str_path_inc . 'modules/Pagos.transaccion.php';

/*------------------------------------------------------------

	Carga los datos

	------------------------------------------------------------*/

$xajax->registerFunction ( "load_proyecto" );

function load_proyecto($page = -1, $orden = "pro_nom", $tipo = "ASC") 

{
	
	eliminarSessiones();
	if ($page > 0) {
		$_SESSION ["proyecto_page"] = $page;
	}
	
	if (! isset ( $_SESSION ["proyecto_page"] )) {
		$_SESSION ["proyecto_page"] = 1;
	}
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	global $str_path_inc;
	
	$dbx->page_size = 10;
	
	$dbx->page = $_SESSION ["proyecto_page"];
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! isset ( $_SESSION ["proyecto_search"] )) 

	{
		
		$_SESSION ["proyecto_search"] = " ";
	
	}
	
	if (! isset ( $_SESSION ["proyecto_search_2"] )) 

	{
		
		$_SESSION ["proyecto_search_2"] = " ";
	
	}
	
	if (! isset ( $_SESSION ["proyecto_search_componente"] )) 

	{
		
		$_SESSION ["proyecto_search_componente"] = " ";
	
	}
	
	if (! isset ( $_SESSION ["proyecto_str_search_2"] )) 

	{
		
		$_SESSION ["proyecto_str_search_2"] = "activos";
		
		$_SESSION ["proyecto_search_2"] = "AND pro_sta=0 ";
	
	}
	
	
	if (! isset ( $_SESSION ["componente_search"] )) 

	{
		
		$_SESSION ["componente_search"] = "-1";
		
	
	}
	if ($page == - 1) 

	{
		
	/*if(isset($_SESSION["proyecto_str_search"]))unset($_SESSION["proyecto_str_search"]);*/
	
	}
	
	$my_return = "";
	
	if (check_access_opc ( 25 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para visualizar el listado de Proyectos";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		$es_responsable = FALSE;
		
		$gru_nom = getGrupoUsuario ();
		if ($gru_nom == "Coordinador" || $gru_nom == "Oferente")
			$es_responsable = TRUE;
		
		$usu_cod = $_SESSION ["usuario"] ["usu_cod"];
		
		if ($es_responsable) {
			$my_sql = "";
			
			$my_sql .= "SELECT pro_nom,pro_cod,pro_id,pro_fei,pro_ofe_cod,pro_fef,pro_cos,pro_apo,pro_fis,pro_fin,pro_fap,pro_sta,sub_nom ";
			
			$my_sql .= "FROM proyecto,subestado,proyecto_responsables ";
			
			$my_sql .= "WHERE proyecto.pro_sub_cod=subestado.sub_cod AND (uso_ofe_cod=$usu_cod OR uso_cor_cod=$usu_cod) AND uso_pro_cod=pro_cod ";
			
			$my_sql .= $_SESSION ["proyecto_search_2"];
			
			$my_sql .= $_SESSION ["proyecto_search_componente"];
			
			$my_sql .= $_SESSION ["proyecto_search"];
			
			
			$my_sql .= "GROUP BY pro_cod ";
			
			$my_sql .= "ORDER BY $orden  $tipo";

		} else {
			
			$my_sql = "";
			
			$my_sql .= "SELECT pro_nom,pro_cod,pro_id,pro_fei,pro_ofe_cod,pro_fef,pro_cos,pro_apo,pro_fis,pro_fin,pro_fap,pro_sta,sub_nom ";
			
			$my_sql .= "FROM proyecto,subestado ";
			
			$my_sql .= "WHERE proyecto.pro_sub_cod=subestado.sub_cod ";
			
			$my_sql .= $_SESSION ["proyecto_search_2"];
			
			$my_sql .= $_SESSION ["proyecto_search_componente"];
			
			$my_sql .= $_SESSION ["proyecto_search"];
			
			$my_sql .= "GROUP BY pro_cod ";
			
			$my_sql .= "ORDER BY $orden  $tipo";
		}
		
		if ($dbx->query ( $my_sql )) 

		{
			
			switch ($tipo) 

			{
				
				case "ASC" :
					
					$new_tipo = "DESC";
					
					$img_arrow = "<img border=0 src='images/arrow_up.gif' />";
					
					break;
				
				case "DESC" :
					
					$new_tipo = "ASC";
					
					$img_arrow = "<img border=0 src='images/arrow_down.gif' />";
					
					break;
			
			}
			
			$my_return .= "<fieldset class=\"field_view\">";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			
			
			
			/*ID PROYECTO*/
			
			$my_return .= "<th>";
			
			if ($orden == "pro_id") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_id','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>Cod</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_id','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>Cod</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			/*NOMBRE PROYECTO*/
			
			$my_return .= "<th>";
			
			if ($orden == "pro_nom") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_nom','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>PROYECTO</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_nom','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>PROYECTO</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			/*OFERENTE*/
			
			$my_return .= "<th width='35px'>OFERENTE</th>\n";
			
			/*

				$my_return.="<th>";

				if($orden=="con_nom")

				{

					$my_return.="<span class='my_href' onClick=\"xajax_load_proyecto(".$_SESSION["proyecto_page"].",'con_nom','$new_tipo');\">";

					$my_return.="<table class='table_box'><tr><td align='center' width='100%'><strong>OFERENTE</strong></td><td>$img_arrow</td></tr></table>";

					$my_return.="</span>";

				}

				else

				{

					$my_return.="<span class='my_href' onClick=\"xajax_load_proyecto(".$_SESSION["proyecto_page"].",'ofe_nom','ASC');\">";

					$my_return.="<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>OFERENTE</strong></td></tr></table>";

					$my_return.="</span>";					

				}

				$my_return.="</th>";

				*/
			
			/*FECHA INICIO*/
			
			$my_return .= "<th>";
			
			if ($orden == "pro_fei") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_fei','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>FEC. INICIO</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_fei','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>FEC. INICIO</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			/*FECHA FIN*/
			
			$my_return .= "<th>";
			
			if ($orden == "pro_fef") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_fef','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>FEC. FIN</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_fef','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>FEC. FIN</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			$my_return .= "<th width='35px'>Total Dias</th>\n";
			
			$my_return .= "<th width='35px'>Dias Restantes</th>\n";
			
			/*COSTO*/
			
			$my_return .= "<th>";
			
			if ($orden == "pro_cos") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_cos','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>COSTO</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_cos','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>COSTO</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			/*APORTE*/
			
			$my_return .= "<th>";
			
			if ($orden == "pro_apo") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_apo','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>APORTE</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_apo','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>APORTE</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			$my_return .= "<th>";
			
			if ($orden == "pro_fis") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_fis','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>% FISICO</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_fis','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>% FISICO</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			$my_return .= "<th>";
			
			if ($orden == "pro_fin") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_fin','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>% FINANCIERO</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_fin','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>% FINANCIERO</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			
			$my_return .= "<th>";
			
			if ($orden == "pro_fin") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_fap','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>%APORTES</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_fap','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>%APORTES</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			$my_return .= "<th width='35px'>ESTADO</th>\n";
			
			/*$my_return .= "<th>";
			
			if ($orden == "pro_sub_cod") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_sub_cod','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>SUB-ESTATO</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_proyecto(" . $_SESSION ["proyecto_page"] . ",'pro_sub_cod','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>SUB-ESTADO</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";*/
			
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			while ( $dbx->get () ) 

			{
				
				$totaldias = 10;
				
				$restantes = 10;
				
				$estado = getMyEstadoProyecto ( $dbx->field ( "pro_sta" ) );
				
				$fisico = $dbx->field ( "pro_fis" );
				
				$finan = $dbx->field ( "pro_fin" );
				
				$finan_aport = $dbx->field ( "pro_fap" );
				
				$calculador = new clsWorkDays ( );
				
				if ($dbx->field ( "pro_fei" ) == "") {
					
					$valor = "color='black'";
					
					$diasrestantes = "";
					
					$diastotal = "";
				
				} else {
					
					$inicioreal = $dbx->field ( "pro_fei" );
					
					$fechafin = $dbx->field ( "pro_fef" );
					
					$fecha_actual = date ( "Y-m-d" );
					
					$diasdif = $calculador->days_diff ( $fecha_actual, $fechafin );
					
					//$objResponse->alert("diasDif: $diasdif");
					

					if ($diasdif > 0) {
						$diasrestantes = $calculador->days_diff ( $fecha_actual, $fechafin );
					} else {
						$diasrestantes = intval ( $calculador->days_diff ( $fechafin, $fecha_actual ) ) * (- 1);
					
					}
					
					$diastotal = $calculador->days_diff ( $inicioreal, $fechafin );
					
					if ($diasrestantes > 40) {
						
						$valor = "color='green'";
					
					} else {
						
						if ($diasrestantes > 20) {
							
							$valor = "color='yellow'";
						
						} else {
							if ($diasrestantes > 0) {
								$valor = "color='red'";
							} else {
								
								$valor = "color='#03C'";
							
							}
						
						}
					
					}
				
				}
				
				$nombre = $dbx->field ( "pro_nom" );
				$nombre = char_normalize_inversa ( $nombre );
				
				$avancefin = "<div id=\"boxf\"> <div id=\"barf\" style=\"width:$finan;\">$finan</div></div>";
				
				$avancefis = "<div id=\"boxf\"> <div id=\"barf\" style=\"width:$fisico;\">$fisico</div></div>";
				
				$avanceaport = "<div id=\"boxf\"> <div id=\"barf\" style=\"width:$finan_aport;\">$finan_aport</div></div>";
				
				
				
				if (check_access_opc ( 64 ) == TRUE)
					$my_return .= "<tr onMouseOver=\"mOver(this);" . get_my_tiptext ( "Ver resumen" ) . ";\" onMouseOut=\"mOut(this);\" onClick=\"javascript:window.location.href='proyecto.edit.php?pro_cod=" . $dbx->field ( "pro_cod" ) . "'\">";
				else
					$my_return .= "<tr onMouseOver=\"mOver(this);" . get_my_tiptext ( "Ver resumen" ) . ";\" onMouseOut=\"mOut(this);\" >";
				
				$my_return .= "<td align='center'>" . $n ++ . "</td>";
				
				$my_return .= "<td align='left'>" . $dbx->field ( "pro_id" ) . "</td>";
				
				$my_return .= "<td align='left'>" . $nombre . "</td>";
				
				$cod_oferente = $dbx->field ( "pro_ofe_cod" );
				if (isset ( $cod_oferente ))
					$nombre_oferente = $dby->getval ( "nombre", "SELECT con_sig AS nombre FROM contacto WHERE con_cod=" . $dbx->field ( "pro_ofe_cod" ) );
				else
					$nombre_oferente = "";
				
				$my_return .= "<td align='left'>" . $nombre_oferente . "</td>";
				
				$my_return .= "<td align='left'>" . formatoFechaBoliviano ( getFechaVacia ( $dbx->field ( "pro_fei" ) ) ) . "</td>";
				
				$my_return .= "<td align='left'>" . formatoFechaBoliviano ( getFechaVacia ( $dbx->field ( "pro_fef" ) ) ) . "</td>";
				
				$my_return .= "<td align='left'>" . getDiaVacio ( $diastotal ) . "</td>";
				
				if (getDiaVacio ( $diastotal ) == "") {
					
					$valor = "bgcolor='white'";
				
				}
				
				$my_return .= "<td align='left'><font size=4 $valor>" . getDiaVacio ( $diasrestantes ) . "</font></td>";
				
				$my_return .= "<td align='left'>" . number_format($dbx->field ( "pro_cos" ) ,2). "</td>";
				
				$my_return .= "<td align='left'>" . number_format($dbx->field ( "pro_apo" ),2) . "</td>";
				
				$my_return .= "<td align='left'>" . $avancefis . "</td>";
				
				$my_return .= "<td align='left'>" . $avancefin . "</td>";
				
				$my_return .= "<td align='left'>" . $avanceaport . "</td>";
				
				$my_return .= "<td align='left'>" . $estado. "</td>";
				
				$my_return .= "</tr>";
				
			
			}
			
			$my_return .= "</table>";
			
			$my_return .= "</fieldset>";
			
			$_SESSION ["proyecto_page"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			
			if (isset ( $_SESSION ["proyecto_str_search"] ))
				$my_paginate .= " encontrados";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["proyecto_page"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["proyecto_page"] - 1) ) . "\" href='#' onclick=\"xajax_load_proyecto(" . ($_SESSION ["proyecto_page"] - 1) . ",'$orden','$tipo')\"><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["proyecto_page"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["proyecto_page"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["proyecto_page"] + 1) ) . "\" href='#' onclick=\"xajax_load_proyecto(" . ($_SESSION ["proyecto_page"] + 1) . ",'$orden','$tipo')\"><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			$my_return .= "<br /><br />";
			
			$my_return .= "<fieldset class=\"field_view\">";
			
			$my_return .= "<div id=\"div_pag\">" . $my_paginate . "</div>";
			
			$my_return .= "</fieldset>";
		
		} 

		else 

		{
			
			$objResponse->assign ( "div_view", "innerHTML", utf8_encode ( $my_return ) );
		
		}
		
		$m_search [] = "pro_id";
		$l_search [] = "Codigo";
		
		$m_search [] = "pro_nom";
		$l_search [] = "Proyecto";
		
		/*$m_search [] = "pro_cos";
		$l_search [] = "Costo";
		
		$m_search [] = "pro_apo";
		$l_search [] = "Aporte";
		
		$m_search [] = "pro_fis";
		$l_search [] = "Avance Fisico";
		
		$m_search [] = "pro_fin";
		$l_search [] = "Avance Fisico";*/
		
		$my_search = "";
		
		$my_search .= "<fieldset class=\"field_view\">";
		
		$my_search .= "<table width='95%' border=0 align='left'><tr><td>";
		
		$my_search .= "<span class='txt_normal'>Buscar ";
		
		$my_search_val = "";
		if (isset ( $_SESSION ["proyecto_str_search"] ))
			$my_search_val = $_SESSION ["proyecto_str_search"];
		
		$my_search .= "<input type='text' id='txt_search' value='$my_search_val' onKeyPress='return busquedaProyectoKey(event);'>";
		
		$my_search .= " por";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<select id='x_col'>";
		
		for($i = 0; $i < count ( $m_search ); $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $_SESSION ["proyecto_x_col"] ) && $_SESSION ["proyecto_x_col"] == $m_search [$i])
				$selected = "selected='selected'";
			
			$my_search .= "<option " . $selected . " value='" . $m_search [$i] . "'>" . $l_search [$i] . "</option>";
		
		}
		
		$my_search .= "</select>";
		
		$my_search .= "&nbsp;";
		
		$my_search .= "<input onClick=\"xajax_search_proyecto(getElementById('x_col').value,getElementById('txt_search').value);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para BUSCAR" ) . "\" class='btn_normal' type='button' value='B&uacute;squeda'>";
		
		$my_search .= "</span>";
		
		$my_search .= "</td>";
		
		
		
		$my_search .= "<td width='100px'>";
		$cmp_cod=$_SESSION ["componente_search"];
		if($dbx->query("SELECT cmp_cod,cmp_nom FROM componente ORDER BY cmp_nom"))
		{
			$my_search .= "\n<select title='mbox' name='cmp_cod' onchange='xajax_search_proyecto_mapapisa(this.value)'>\n";
			
			$my_search .= "<option selected='selected' value='-1'>Todos</option>";
			
			while ( $dbx->get () ) {
				$selected = "";
				
				if (isset ( $cmp_cod ) && intval ( $cmp_cod ) == $dbx->field ( 'cmp_cod' ))
					$selected = "selected='selected'";
				
				$my_search .= "<option $selected value='" . $dbx->field ( 'cmp_cod' ) . "'>" . truncarTexto ( $dbx->field ( 'cmp_nom' ),20 ) . "</option>";
			}
			
			$my_search .= "</select>\n";
		}
		else $my_search.= "Componentes no disponibles";
		$my_search .= "</td>";
		
		
		
		
		
		$my_search .= "<td class=\"link_panel\">&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</td>";
		
		
		
		
		$checked = "";
		if (isset ( $_SESSION ["proyecto_str_search_2"] ) && $_SESSION ["proyecto_str_search_2"] == "activos")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='10px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_search_proyecto2('activos');\" style=\"border:0px;\" type=\"radio\" name=\"activos\" value=\"activos\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Activos</td>";
		
		$checked = "";
		if (isset ( $_SESSION ["proyecto_str_search_2"] ) && $_SESSION ["proyecto_str_search_2"] == "en_proceso")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='10px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_search_proyecto2('en_proceso');\" style=\"border:0px;\" type=\"radio\" name=\"activos\" value=\"en_proceso\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">En Proceso</td>";
		
		$checked = "";
		if (isset ( $_SESSION ["proyecto_str_search_2"] ) && $_SESSION ["proyecto_str_search_2"] == "concluidos")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='10px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_search_proyecto2('concluidos');\" style=\"border:0px;\" type=\"radio\" name=\"activos\" value=\"concluidos\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Concluidos</td>";
		
		$checked = "";
		if (isset ( $_SESSION ["proyecto_str_search_2"] ) && $_SESSION ["proyecto_str_search_2"] == "todos")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='15px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_search_proyecto2('todos');\" style=\"border:0px;\" type=\"radio\" name=\"activos\" value=\"todos\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Todos</td>";
		
		$my_search .= "</tr></table>";
		
		$my_search .= "</fieldset>";
		
		$my_return = $my_search . "<br><br>" . $my_return;
		
		if (! isset ( $_SESSION ["proyecto_str_search"] ))
			$objResponse->assign ( "div_search", "innerHTML", $my_search );
		
		$objResponse->assign ( "div_view", "innerHTML", $my_return );
	
	}
	
	return $objResponse;

}

/*------------------------------------------------------------

	Filtro de búsqueda

	------------------------------------------------------------*/

$xajax->registerFunction ( "search_proyecto_mapapisa" );

function search_proyecto_mapapisa($cmp_cod) 
{
	
	$objResponse = new xajaxResponse ( );
	
	$str_search = trim ( $str_search );
	if (intval ( $cmp_cod ) >= 0)
		$_SESSION ["proyecto_search_componente"] = " AND pro_cmp_cod=$cmp_cod ";
	else
		$_SESSION ["proyecto_search_componente"] = "  ";
	$_SESSION ["componente_search"] = $cmp_cod;
	$objResponse->call ( "setTimeout('xajax_load_proyecto()', 1)" );
	return $objResponse;

}


$xajax->registerFunction ( "search_proyecto2" );

function search_proyecto2($str_search)

{
	
	$objResponse = new xajaxResponse ( );
	
	$str_search = trim ( $str_search );
	
	switch ($str_search) 

	{
		
		case "activos" :
			
			$_SESSION ["proyecto_search_2"] = " AND pro_sta=1 ";
			
			break;
		
		case "en_proceso" :
			
			$_SESSION ["proyecto_search_2"] = " AND pro_sta=-1 ";
			
			break;
			
		case "concluidos" :
			
			$_SESSION ["proyecto_search_2"] = " AND pro_sta=0 ";
			
			break;
		
		case "todos" :
			
			$_SESSION ["proyecto_search_2"] = " ";
			
			break;
	
	}
	
	$_SESSION ["proyecto_str_search_2"] = $str_search;
	
	$objResponse->call ( "setTimeout('xajax_load_proyecto()', 1)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "search_proyecto" );

function search_proyecto($x_col, $str_search) 

{
	
	$objResponse = new xajaxResponse ( );
	
	$str_search = trim ( $str_search );
	
	if ($str_search == "") 

	{
		
		$_SESSION ["proyecto_search"] = "";
		
		$_SESSION ["proyecto_str_search"] = "";
		
		$_SESSION ["proyecto_x_col"] = "";
		
		if (isset ( $_SESSION ["proyecto_str_search"] ))
			unset ( $_SESSION ["proyecto_str_search"] );
		
		if (isset ( $_SESSION ["proyecto_search"] ))
			unset ( $_SESSION ["proyecto_search"] );
		
		if (isset ( $_SESSION ["proyecto_x_col"] ))
			unset ( $_SESSION ["proyecto_x_col"] );
	
	} 

	else 

	{
		if ($x_col == "xxx_todos") 

		{
			
			if (isset ( $_SESSION ["proyecto_x_col"] ))
				unset ( $_SESSION ["proyecto_x_col"] );
			
			$m_search [] = "pro_nom";
			
			$m_search [] = "pro_cos";
			
			$m_search [] = "pro_apo";
			
			$_SESSION ["proyecto_search"] = " AND (";
			
			for($i = 0; $i < count ( $m_search ); $i ++) 

			{
				
				$_SESSION ["proyecto_search"] .= " " . $m_search [$i] . " LIKE '%" . $str_search . "%' OR";
			
			}
			
			$_SESSION ["proyecto_search"] .= ") ";
		
		} 

		else 

		{
			
			$_SESSION ["proyecto_search"] = " AND " . $x_col . " LIKE '%" . $str_search . "%'";
			
			$_SESSION ["proyecto_x_col"] = $x_col;
		
		}
		
		$_SESSION ["proyecto_str_search"] = $str_search;
	
	}
	
	$objResponse->call ( "setTimeout('xajax_load_proyecto()', 1)" );
	
	return $objResponse;

}

/*------------------------------------------------------------

	Guarda o actualiza un registro

	------------------------------------------------------------*/

$xajax->registerFunction ( "save_proyecto" );

function save_proyecto($data) 

{
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$msg_error = "";
	
	if ($data ["pro_cmp_cod"] == "") 

	{
		
		$msg_error .= "- Seleccione un componente!\n";
	
	}
	if (! isset ( $data ["pro_pti_cod"] ) || $data ["pro_pti_cod"] == "") 

	{
		
		$msg_error .= "- Seleccione un Tipo de proyecto!\n";
	
	}
	
	if ($data ["pro_nom"] == "") 

	{
		
		$msg_error .= "- Ingrese el NOMBRE del Proyecto!\n";
	
	}
	
	if ($data ["pro_sta"] == "-2") 

	{
		
		$msg_error .= "- El Estado del Proyecto es obligatorio!\n";
	
	}
	
	$valor = $data ['checkerdate'];
	
	if ($valor == 'si') {
		
		if ($data ["fei_month"] == "" || $data ["fei_day"] == "") 

		{
			
			$msg_error .= "- Porfavor ingrese Las fechas de inicio y fin del proceso!\n";
		
		}
		
		if (! checkdate ( $data ["fei_month"], $data ["fei_day"], $data ["fei_year"] )) 

		{
			
			$data ["fei_day"] = get_max_dia_mes ( $data ["fei_month"], $data ["fei_year"] );
		
		}
		
		if (! checkdate ( $data ["fef_month"], $data ["fef_day"], $data ["fef_year"] )) 

		{
			
			$data ["fef_day"] = get_max_dia_mes ( $data ["fef_month"], $data ["fef_year"] );
		
		}
		
		if ((gregoriantojd ( $data ["fef_month"], $data ["fef_day"], $data ["fef_year"] ) - gregoriantojd ( $data ["fei_month"], $data ["fei_day"], $data ["fei_year"] )) <= 0) 

		{
			
			$msg_error .= "- Las fechas de inicio y fin de proceso son erroneas la fecha de inicio debe ser anterior a la de fin!\n";
		
		}
	
	}
	
	if (isset ( $data ["pro_cos"] ) && isset ( $data ["pro_cod"] )) {
		
		$montoentrante = $data ["pro_cos"];
		
		$montoalmacenadofinanciamiento = $dbx->getval ( "suma", "SELECT SUM(pfi_mon) AS suma FROM proyecto_financiador WHERE pfi_pro_cod=" . $data ["pro_cod"] );
		
		if ($montoalmacenadofinanciamiento > $montoentrante) {
			
			$msg_error .= "El monto de Costo (Financiamiento) ingresado NO PUEDE ser menor al financiamiento actual del proyecto \n";
		
		}
	
	}
	
	if (isset ( $data ["pro_apo"] ) && isset ( $data ["pro_cod"] )) {
		
		$montoentrante = $data ["pro_apo"];
		
		$montoalmacenadoaporte = $dbx->getval ( "suma", "SELECT SUM(pap_mon) AS suma FROM planificacion_aporte WHERE pap_pro_cod=" . $data ["pro_cod"] );
		
		if ($montoalmacenadoaporte > $montoentrante) {
			
			$msg_error .= "El monto de Aporte ingresado NO PUEDE ser menor al Aporte acumulado actual del proyecto \n";
		
		}
	
	}
	/*if (! isset ( $data ["pro_usu_cod"] ) || $data ["pro_usu_cod"] == "-1" || $data ["pro_usu_cod"] == "")
		$msg_error .= "- Seleccione un usuario supervisor para el proyecto.\n";*/
	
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
		
		$module_name = basename ( __FILE__ );
		
		if ($data ["tipo"] == 0) {
			
			$data ["pro_fei"] = $data ["fei_year"] . "/" . $data ["fei_month"] . "/" . $data ["fei_day"];
			
			$data ["pro_fef"] = $data ["fef_year"] . "/" . $data ["fef_month"] . "/" . $data ["fef_day"];
		
		}
		
		switch ($type) 

		{
			
			case "new" :
				
				if (! isset ( $data ["pro_usu_cod"] ))
					$data ["pro_usu_cod"] = $_SESSION ["usuario"] ["usu_cod"];
				
				if (is_null ( $data ["pro_cos"] ) || is_null ( $data ["pro_apo"] )) {
					
					isset ( $data ["pro_cos"] );
					
					isset ( $data ["pro_apo"] );
				
				}
				
				$dbx->insert ( "proyecto" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ()) 

				{
					
					$msg_error = "No se pudo guardar el PROYECTO.\n" . $dbx->sql;
				
				} 

				else 

				{
					$data ["pro_cod"] = mysql_insert_id ();
					
					$dbz = new MySQL ( );
					
					/***********************guardamos el codigo del proceso que invoco a este proyecto****************************/
					if (isset ( $data ['ppt_cod'] )) {
						$data_proceso = array ();
						$data_proceso ['ppt_pro_cod'] = $data ['pro_cod'];
						$data_proceso ['ppt_cod'] = $data ['ppt_cod'];
						
						$dbz->update ( "proyecto_proceso", "ppt_cod=" . $data_proceso ["ppt_cod"] );
						
						foreach ( $data_proceso as $index => $value ) 

						{
							
							$dbz->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
						
						}
						
						if (! $dbz->update ()) {
							
							$msg_error = "No se pudo guardar este proyecto para el proceso que lo invoco.";
						
						}
					}
					/***************************************************/
					
					$msg_error_porte = "";
					
					for($t = 1; $t >= 0; $t --) {
						unset ( $data_aporte );
						$data_aporte = array ();
						
						$data_aporte ["pyp_pro_cod"] = $data ["pro_cod"];
						$data_aporte ["pyp_mon"] = 0;
						$data_aporte ["pyp_apt_cod"] = $t;
						
						$dbz->insert ( "proyecto_aporte" );
						
						foreach ( $data_aporte as $index_aporte => $value_aporte ) 

						{
							
							$dbz->add ( $index_aporte, $value_aporte );
						
						}
						
						if (! $dbz->insert ()) 

						{
							$msg_error_porte .= "No se pudo generar Aporte FDTA-DOTAL.\n" . $dbz->str_error . "\n";
						
						} else {
						
						}
					}
					if ($msg_error_porte != "")
						$objResponse->alert ( utf8_encode ( $msg_error_porte ) );
				
				}
				
				break;
			
			case "edit" :
				$dby = new MySQL ( );
				
				if ($dby->get ( "SELECT pro_pgr_cod FROM PROYECTO WHERE pro_cod=" . $data ['pro_cod'] )) {
					$codigo_programa = $dby->field ( 'pro_pgr_cod' );
				
				} else
					$objResponse->alert ( "No existe o no se pudo obtener el codigo \ndel programa relacionado con este proyecto." );
				
				if (isset ( $data ["fri_month"] ) && isset ( $data ["fri_day"] ) && isset ( $data ["fri_year"] )) 

				{
					
					if (! checkdate ( $data ["fri_month"], $data ["fri_day"], $data ["fri_year"] )) 

					{
						
						$data ["fri_day"] = get_max_dia_mes ( $data ["fri_month"], $data ["fri_year"] );
					
					}
					
					$data ["pro_fri"] = $data ["fri_year"] . "/" . $data ["fri_month"] . "/" . $data ["fri_day"];
				
				}
				
				if (isset ( $data ["frf_month"] ) && isset ( $data ["frf_day"] ) && isset ( $data ["frf_year"] )) 

				{
					
					if (! checkdate ( $data ["frf_month"], $data ["frf_day"], $data ["frf_year"] )) 

					{
						
						$data ["frf_day"] = get_max_dia_mes ( $data ["frf_month"], $data ["frf_year"] );
					
					}
					
					$data ["pro_frf"] = $data ["frf_year"] . "/" . $data ["frf_month"] . "/" . $data ["frf_day"];
				
				}
				
				$dbx->update ( "proyecto", "pro_cod=" . $data ["pro_cod"] );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ()) 

				{
					
					$msg_error = "No se pudo actualizar el PROYECTO";
				
				} else {
					if (isset ( $codigo_programa )) {
						
						if ($codigo_programa != $data ['pro_pgr_cod']) {
							
							$dbx->delete ( "proyecto_cadena", "pca_pro_cod=" . $data ["pro_cod"] );
						
						}
					}
				
				}
				
				break;
		
		}
		
		if (! isset ( $msg_error )) 

		{
			
			$objResponse->redirect ( "proyecto.edit.php?pro_cod=" . $data ["pro_cod"] );
		
		} 

		else 

		{
			
			$objResponse->alert ( utf8_encode ( $msg_error ) . "\nError encontrado:\n" . $dbx->str_error );
		
		}
	
	}
	
	return $objResponse;

}

/*------------------------------------------------------------

	Carga los usuarios responsables

	------------------------------------------------------------*/

/*$xajax->registerFunction ( "load_usuarios_supervisores" );

function load_usuarios_supervisores($gru_cod, $pro_usu_cod) {
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	if ($gru_cod == - 1) {
		$consulta = "SELECT su.usu_cod,CONCAT(su.usu_nom,' ',validarTexto(su.usu_app),' ',validarTexto(su.usu_apm ) ) AS nombre FROM seg_usuarios su WHERE su.usu_cod=$pro_usu_cod ORDER BY nombre ASC";
	} else {
		$consulta = "SELECT su.usu_cod,CONCAT(su.usu_nom,' ',validarTexto(su.usu_app),' ',validarTexto(su.usu_apm ) ) AS nombre FROM seg_usuarios_grupos sg,seg_usuarios su WHERE sg.usg_gru_cod=" . $gru_cod . " AND sg.usg_usu_cod=su.usu_cod ORDER BY nombre ASC";
	}
	if ($dbx->query ( $consulta )) 

	{
		
		$my_return = "<select name='pro_usu_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione un Usuarui Supervisor" ) . "\">";
		
		while ( $dbx->get () ) 

		{
			
			$selected = "";
			
			if (isset ( $pro_usu_cod ) && $pro_usu_cod == $dbx->field ( "usu_cod" )) 

			{
				
				$selected = "selected='selected'";
				
				$mup_prv_cod = $dbx->field ( "sub_cod" );
			
			}
			
			$my_return .= "<option " . $selected . " value='" . $dbx->field ( "usu_cod" ) . "'>" . $dbx->field ( "nombre" ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$objResponse->assign ( "divUsuariosGrupos", "innerHTML", $my_return );
	
	} 

	else 

	{
		
		$objResponse->alert ( "No se encontraron Usuarios creados para este grupo." );
	
	}
	
	return $objResponse;

}*/
/*------------------------------------------------------------

	Carga los financiadores

	------------------------------------------------------------*/

$xajax->registerFunction ( "load_sub_rubro" );

function load_sub_rubro($sru_pru_cod = -1, $sru_cod = -1) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$my_return = "";
	
	if ($dbx->query ( "SELECT * FROM proyecto_rubro,sub_rubro WHERE pru_cod=sru_pru_cod AND pru_cod=" . $sru_pru_cod . " ORDER BY sru_nom ASC" )) 

	{
		
		$my_return .= "<select name='pro_sru_cod' onMouseOver=\"" . get_my_tiptext ( "Seleccione el SUB RUBRO del Proyecto" ) . "\">\n";
		
		while ( $dbx->get () ) 

		{
			
			$selected = "";
			
			if ($dbx->field ( "sru_cod" ) == $sru_cod)
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $dbx->field ( "sru_cod" ) . "'>" . $dbx->field ( "sru_nom" ) . "</option>\n";
		
		}
		
		$my_return .= "</select>\n";
	
	}
	
	if ($sru_pru_cod == 2)
		
		$objResponse->script ( "document.getElementById('pro_sru_cod').style.visibility='hidden';" );
	
	else
		
		$objResponse->script ( "document.getElementById('pro_sru_cod').style.visibility='visible';" );
	
	$objResponse->assign ( "pro_sru_cod", "innerHTML", utf8_encode ( $my_return ) );
	
	return $objResponse;

}

$xajax->registerFunction ( "load_subestados" );

function load_subestados($pro_sta,$sub_cod=-5) {
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$consulta = "SELECT * FROM subestado WHERE sub_sta=$pro_sta ORDER BY sub_nom ASC";
	
	if ($dbx->query ( $consulta )) 

	{
		
		$my_return = "<select name='pro_sub_cod' title='mbox' >";
		
		while ( $dbx->get () ) 

		{
			
			$selected = "";
			
			if ($sub_cod == $dbx->field ( "sub_cod" )) 

			{
				
				$selected = "selected='selected'";
				
				//$mup_prv_cod = $dbx->field ( "sub_cod" );
			
			} 
			$my_return .= "<option " . $selected . " value='" . $dbx->field ( "sub_cod" ) . "'>" . $dbx->field ( "sub_nom" ) . "</option>";

		
		}
		
		$my_return .= "</select>";
		
		$objResponse->assign ( "div_subestado", "innerHTML", $my_return );
	
	} 

	else 

	{
		
		$objResponse->alert ( "No se encontraron SUBESTADOS!\nAgrege al menos un registro para poder continuar" );
	
	}
	
	return $objResponse;

}
/*--------------------------------------------------------------
	 Cargar las CADENAS
	----------------------------------------------------------------*/

$xajax->registerFunction ( "load_cadenas_prog" );

function load_cadenas_prog($id_programa) {
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT * FROM cadena WHERE cd_pgr_cod=" . $id_programa . " ORDER BY cad_nom ASC" )) 

	{
		
		$my_return = "<select name='cad_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione una Cadena" ) . "\">";
		
		while ( $dbx->get () ) 

		{
			
			$selected = "";
			
			$my_return .= "<option " . $selected . " value='" . $dbx->field ( "cad_cod" ) . "'>" . $dbx->field ( "cad_nom" ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$objResponse->assign ( "pro_cad_cod", "innerHTML", $my_return );
	
	} 

	else 

	{
		
		$objResponse->alert ( "No se encontraron CADENAS!\nAgrege al menos un registro para poder continuar" );
		
		return $objResponse;
	
	}
	
	return $objResponse;

}

/*------------------------------------------------------------

	Carga las provincias

	------------------------------------------------------------*/

$xajax->registerFunction ( "load_provincias" );

function load_provincias($mup_dep_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT * FROM provincia WHERE prv_dep_cod=" . $mup_dep_cod . " ORDER BY prv_nom ASC" )) 

	{
		
		$my_return = "<select onChange=\"javascript:xajax_load_municipios(this.value);\" name='mup_prv_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione la PROVINCIA" ) . "\">";
		
		while ( $dbx->get () ) 

		{
			
			$selected = "";
			
			if (isset ( $_SESSION ["proyecto"] ["mup_prv_cod"] ) && $_SESSION ["proyecto"] ["mup_prv_cod"] == $dbx->field ( "prv_cod" )) 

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
		
		if (isset ( $mup_prv_cod ))
			$objResponse->call ( "setTimeout('xajax_load_municipios(" . $mup_prv_cod . ")', 1)" );
		
		$objResponse->assign ( "div_prv", "innerHTML", $my_return );
	
	} 

	else 

	{
		
		$objResponse->alert ( "No se encontraron PROVINCIAS!\nAgrege al menos un registro para poder continuar" );
		
		$objResponse->call ( "hm('mbox'))" );
		
		return $objResponse;
	
	}
	
	return $objResponse;

}

/*------------------------------------------------------------

	Guarda o actualiza un registro

	------------------------------------------------------------*/

$xajax->registerFunction ( "save_proyecto_municipios" );

function save_proyecto_municipios($data) 

{
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$dbx->delete ( "mun_pro", "mup_pro_cod=" . $data ["mup_pro_cod"] );
	
	$no_selected = true;
	
	foreach ( $data as $index => $value ) 

	{
		
		if (substr ( $index, 0, 7 ) == "chk_mup") 

		{
			
			if ($dbx->get ( "SELECT * FROM municipio WHERE mun_cod=$value" )) 

			{
				
				$dbx->insert ( "mun_pro" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( "mup_pro_cod", $data ["mup_pro_cod"] );
					
					$dbx->add ( "mup_mun_cod", $dbx->field ( "mun_cod" ) );
					
					$dbx->add ( "mup_dep_cod", $dbx->field ( "mun_dep_cod" ) );
					
					$dbx->add ( "mup_prv_cod", $dbx->field ( "mun_prv_cod" ) );
				
				}
				
				if (! $dbx->insert ())
					$msg_error = "No se pudo guardar la relación de Municipios";
				
				$no_selected = false;
			
			}
		
		}
	
	}
	
	if ($no_selected == true)
		$msg_error = "Seleccione por lo menos un municipio!";
	
	if (! isset ( $msg_error )) 

	{
		
		$objResponse->call ( "hm('mbox')" );
		
		$objResponse->clear ( "mbox", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_load_proyecto_municipios_div(" . $data ["mup_pro_cod"] . ")', 10)" );
	
	} 

	else 

	{
		
		$objResponse->alert ( utf8_encode ( $msg_error ) );
	
	}
	
	return $objResponse;

}

/*------------------------------------------------------------

	Carga el ejecutor en un combo box

	------------------------------------------------------------*/

$xajax->registerFunction ( "load_proyecto_municipios_div" );

function load_proyecto_municipios_div($pro_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table class=\"table\" width=\"100%\">";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th width='35px' align=\"center\" class=\"txt_normal\"><strong>N&deg;</strong></th>";
	
	$my_return .= "<th align=\"center\" class=\"txt_normal\"><strong>Municipio</strong></th>";
	
	$my_return .= "<th align=\"center\" class=\"txt_normal\"><strong>Provincia</strong></th>";
	
	$my_return .= "<th align=\"center\" class=\"txt_normal\"><strong>Departamento</strong></th>";
	
	$my_return .= "</tr>";
	
	$my_sql = "";
	
	$my_sql .= "SELECT mun_nom, prv_nom, dep_nom ";
	
	$my_sql .= "FROM mun_pro, municipio, provincia, departamento ";
	
	$my_sql .= "WHERE mup_pro_cod=$pro_cod ";
	
	$my_sql .= "AND municipio.mun_cod=mun_pro.mup_mun_cod ";
	
	$my_sql .= "AND provincia.prv_cod=mun_pro.mup_prv_cod ";
	
	$my_sql .= "AND departamento.dep_cod=mun_pro.mup_dep_cod ";
	
	$my_sql .= "ORDER BY mun_nom ASC";
	
	if ($dbx->query ( $my_sql )) 

	{
		
		$n = 1;
		
		while ( $dbx->get () ) 

		{
			
			$my_return .= "<tr>";
			
			$my_return .= "<td nowrap='nowrap' class='txt_normal' align='center'>" . $n ++ . "</td>";
			
			$my_return .= "<td nowrap='nowrap' class='txt_normal' align='left'>" . $dbx->field ( "mun_nom" ) . "</td>";
			
			$my_return .= "<td nowrap='nowrap' class='txt_normal' align='left'>" . $dbx->field ( "prv_nom" ) . "</td>";
			
			$my_return .= "<td nowrap='nowrap' class='txt_normal' align='left'>" . $dbx->field ( "dep_nom" ) . "</td>";
			
			$my_return .= "</tr>";
		
		}
		
		$objResponse->script ( "is_set_municipios=true;" );
	
	} 

	else 

	{
		
		$my_return = "<table width='100%' border='0' class='table'><tr><td colspan='5'>No se han seleccionado el/los municipio(s) participante(s).</td></tr>";
		
		$objResponse->script ( "is_set_municipios=false;" );
	
	}
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mun_pro", "innerHTML", utf8_encode ( $my_return ) );
	
	return $objResponse;

}

/*------------------------------------------------------------

	Carga los municipios

	------------------------------------------------------------*/

$xajax->registerFunction ( "load_proyecto_municipios_box" );

function load_proyecto_municipios_box($pro_cod) 

{
	
	$dbx = new MySQL ( );
	
	$dbx->paginate = false;
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT * FROM mun_pro WHERE mup_pro_cod=$pro_cod" )) 

	{
		
		while ( $dbx->get () ) 

		{
			
			$m_mup_pro [] = $dbx->field ( "mup_mun_cod" );
		
		}
	
	}
	
	if ($dbx->query ( "SELECT * FROM municipio ORDER BY mun_nom ASC" )) 

	{
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_mup\" id=\"frm_mup\" onSubmit=\"return false;\">";
		
		$my_return .= "<input name='mup_pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>SELECCIONAR MUNICIPIOS</th>";
		
		$my_return .= "</tr>";
		
		while ( $dbx->get () ) 

		{
			
			$checked = "";
			
			if (@m_search ( $m_mup_pro, $dbx->field ( "mun_cod" ) ) == TRUE)
				$checked = "checked='checked'";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td width='50px' align='center'><input " . $checked . " type='checkbox' name='chk_mup_" . $dbx->field ( "mun_cod" ) . "' value='" . $dbx->field ( "mun_cod" ) . "'</td>";
			
			$my_return .= "<td>" . $dbx->field ( "mun_nom" ) . "</td>";
			
			$my_return .= "</tr>";
		
		}
		
		$my_return .= "<tr><td colspan='2' align='center' height='50px' valign='middle'>";
		
		$my_return .= "<input onClick=\"my_submit('save_proyecto_municipios','frm_mup');\" type='button' class='my_button' value='Aceptar' />";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input onClick=\"hm('mbox');\" type='button' class='my_button' value='Cancelar' />";
		
		$my_return .= "</td></tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "</form>";
		
		$objResponse->clear ( "mbox", "innerHTML" );
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',300,290)" );
	
	} 

	else 

	{
		
		$objResponse->alert ( "No se encontraron MUNICIPIOS!\nAgrege al menos un registro para poder continuar" );
		
		$objResponse->call ( "hm('mbox'))" );
		
		return $objResponse;
	
	}
	
	return $objResponse;

}
/*-----------------LOAD HITOS--------------------------*/
include 'ProyectoHitoNoClass.php';

$xajax->registerFunction ( "proyecto_load_hitos" );

function proyecto_load_hitos($hito_ingresado = 'false') {
	
	$objResponse = new xajaxResponse ( );
	$objResponse->call ( "xajax_is_logged()" );
	
	if ($hito_ingresado == 'true') {
		$_SESSION ["numero_nivel"] = 'nivel1';
		$_SESSION ["nivel_nix_cod"] = - 1;
	}
	
	$pro_cod = $_GET ["pro_cod"];
	
	$p_hito = new ProyectoHito ( );
	$p_hito->actualizarHitoPorcentajeFisico ( $pro_cod, $objResponse );
	
	$_SESSION ["proyecto_codigo"] = $pro_cod;
	
	if (isset ( $_SESSION ["numero_nivel"] ) && isset ( $_SESSION ["nivel_nix_cod"] )) {
		$my_return = $p_hito->panelObjetivoGral ( $objResponse, $pro_cod, $_SESSION ["numero_nivel"], $_SESSION ["nivel_nix_cod"] );
		$objResponse->assign ( "content_div_hitos", "innerHTML", $my_return );
	} else {
		$p_hito->panelNUmeroHitos2 ( $objResponse, $pro_cod );
	}
	
	/*$resp_json = $p_hito->sedDatosRaw ( $objResponse, $pro_cod );
	
	$objResponse->call ( "mostrarArbol($resp_json)" );*/
	
	return $objResponse;
}

/*-----------------LOAD BENEFICIARIOS--------------------------*/

include 'beneficiarios.func.php';

include 'beneficiarios.esperados.func.php';

$xajax->registerFunction ( "load_beneficiarios" );

function load_beneficiarios() {
	$pro_cod = $_GET ["pro_cod"];
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$objResponse->call ( "setTimeout('xajax_edit_beneficiarios(" . $pro_cod . ")', 10)" );
	
	return $objResponse;
}

/*-----------------LOAD INFORMES--------------------------*/
include 'InformesNoClass.php';
$xajax->registerFunction ( "load_informe" );

function load_informe() {
	$pro_cod = $_GET ["pro_cod"];
	
	$objResponse = new xajaxResponse ( );
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	$informe = new Informes ( );
	
	$informe->getPanelInformes ( $objResponse, $pro_cod , $_SESSION ["usuario"] ["usu_cod"]);
	
	return $objResponse;
}

$xajax->registerFunction ( "proyecto_load_contactos" );

function proyecto_load_contactos($page = -1, $orden = "con_nom", $tipo = "ASC", $valor = -1) {
	
	if ($page > 0) {
		$_SESSION ["contacto_page"] = $page;
	}
	
	if (! isset ( $_SESSION ["contacto_page"] )) {
		$_SESSION ["contacto_page"] = 1;
	}
	
	$listar = "con";
	
	$pro_cod = $_GET ["pro_cod"];
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	$dbx->page_size = 10;
	
	$dbx->page = $_SESSION ["contacto_page"];
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! isset ( $_SESSION ["contacto_search"] )) 

	{
		
		$_SESSION ["contacto_search"] = " ";
	
	}
	
	if (! isset ( $_SESSION ["contacto_search_2"] )) 

	{
		
		$_SESSION ["contacto_str_search_2"] = "financiadores";
		
		$_SESSION ["contacto_search_2"] = " SELECT co.* FROM `proyecto_financiador` pf,
				`contacto` co WHERE pf.`pfi_pro_cod`=$pro_cod AND co.`con_cod`=pf.`pfi_fin_cod`";
	
	}
	
	if (! isset ( $_SESSION ["contacto_str_search_2"] )) 

	{
		
		$_SESSION ["contacto_str_search_2"] = "financiadores";
		
		$_SESSION ["contacto_search_2"] = " SELECT co.* FROM `proyecto_financiador` pf,
				`contacto` co WHERE pf.`pfi_pro_cod`=$pro_cod AND co.`con_cod`=pf.`pfi_fin_cod` ORDER BY $orden  $tipo";
	
	}
	
	if ($valor != - 1) {
		if ($valor == 'financiadores') {
			$_SESSION ["contacto_str_search_2"] = "financiadores";
			
			$_SESSION ["contacto_search_2"] = " SELECT co.* FROM `proyecto_financiador` pf,
				`contacto` co WHERE pf.`pfi_pro_cod`=$pro_cod AND co.`con_cod`=pf.`pfi_fin_cod` ORDER BY $orden  $tipo";
		
		}
		
		if ($valor == 'oferente') {
			$_SESSION ["contacto_str_search_2"] = "oferente";
			
			$_SESSION ["contacto_search_2"] = " SELECT co.* 
					FROM proyecto pro,contacto co WHERE pro.pro_cod=$pro_cod AND co.`con_cod`=pro.`pro_ofe_cod` ";
		}
		
		if ($valor == 'demandante') {
			$_SESSION ["contacto_str_search_2"] = "demandante";
			
			$_SESSION ["contacto_search_2"] = "SELECT co.* FROM `proyecto_demandante` pd,`contacto` co
												WHERE pd.`pde_pro_cod`=$pro_cod AND co.`con_cod`=pd.`pde_dem_cod` ORDER BY $orden  $tipo";
		}
		
		if ($valor == 'todos') {
			$_SESSION ["contacto_str_search_2"] = "todos";
			
			$_SESSION ["contacto_search_2"] = " SELECT co.* FROM `proyecto_financiador` pf,
				`contacto` co WHERE pf.`pfi_pro_cod`=$pro_cod AND co.`con_cod`=pf.`pfi_fin_cod` 
				UNION
				SELECT co.* FROM proyecto pro,contacto co WHERE pro.pro_cod=$pro_cod AND co.`con_cod`=pro.`pro_ofe_cod` 
				UNION
				SELECT co.* FROM `proyecto_demandante` pd,`contacto` co
				WHERE pd.`pde_pro_cod`=$pro_cod AND co.`con_cod`=pd.`pde_dem_cod` ORDER BY $orden  $tipo";
		
		}
	}
	
	$my_return = "";
	
	if (check_access_opc ( 66 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para visualizar el listado de Contactos";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$my_sql = $_SESSION ["contacto_search_2"];
		
		if ($dbx->query ( $my_sql )) 

		{
			
			switch ($tipo) 

			{
				
				case "ASC" :
					
					$new_tipo = "DESC";
					
					$img_arrow = "<img border=0 src='images/arrow_up.gif' />";
					
					break;
				
				case "DESC" :
					
					$new_tipo = "ASC";
					
					$img_arrow = "<img border=0 src='images/arrow_down.gif' />";
					
					break;
			
			}
			
			$my_return .= "<fieldset class=\"field_view\">";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			$my_return .= "<th>";
			
			if ($orden == "con_nom") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_proyecto_load_contactos(" . $_SESSION ["contacto_page"] . ",'con_nom','$new_tipo','$valor');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>NOMBRE</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_proyecto_load_contactos(" . $_SESSION ["contacto_page"] . ",'con_nom','ASC','$valor');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>NOMBRE</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			$my_return .= "<th>";
			
			if ($orden == "con_dir") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_proyecto_load_contactos(" . $_SESSION ["contacto_page"] . ",'con_dir','$new_tipo','$valor');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>DIRECCION</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_proyecto_load_contactos(" . $_SESSION ["contacto_page"] . ",'con_dir','ASC','$valor');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>DIRECCION</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			$my_return .= "<th>";
			
			if ($orden == "con_te1") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_proyecto_load_contactos(" . $_SESSION ["contacto_page"] . ",'con_te1','$new_tipo','$valor');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>TELEFONO</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_proyecto_load_contactos(" . $_SESSION ["contacto_page"] . ",'con_te1','ASC','$valor');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>TELÉFONO</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			$my_return .= "<th>";
			
			if ($orden == "con_cel") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_proyecto_load_contactos(" . $_SESSION ["contacto_page"] . ",'con_cel','$new_tipo','$valor');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>CELULAR</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_proyecto_load_contactos(" . $_SESSION ["contacto_page"] . ",'con_cel','ASC','$valor');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>CELULAR</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			$my_return .= "<th>DEPARTAMENTO</th>\n";
			
			$my_return .= "<th>PROVINCIA</th>\n";
			
			$my_return .= "<th>MUNICIPIO</th>\n";
			
			$my_return .= "<th>TIPO(S)</th>\n";
			
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			while ( $dbx->get () ) 

			{
				
				$nombre = strtoupper ( char_normalize_inversa($dbx->field ( "con_nom" )) );
				
				$direccion = $dbx->field ( "con_dir" );
				
				$fono = $dbx->field ( "con_te1" );
				
				$celu = $dbx->field ( "con_cel" );
				
				$departamentoid = $dbx->field ( "con_dep_cod" );
				
				$departamento = $dby->getval ( "dep_nom", "SELECT dep_nom FROM departamento WHERE dep_cod=$departamentoid " );
				
				$provinciaid = intval ( $dbx->field ( "con_prv_cod" ) );
				
				$provincia = $dby->getval ( "prv_nom", "SELECT prv_nom FROM provincia WHERE prv_cod=$provinciaid " );
				
				$municipioid = intval ( $dbx->field ( "con_mun_cod" ) );
				
				$municipio = $dby->getval ( "mun_nom", "SELECT mun_nom FROM municipio WHERE mun_cod=$municipioid " );
				
				$involucrado = "";
				
				if ($dbx->field ( "con_fin" ) == 1) {
					
					$involucrado .= " Financiador, ";
				
				}
				
				if ($dbx->field ( "con_cof" ) == 1) {
					
					$involucrado .= " Co-Financiador, ";
				
				}
				
				if ($dbx->field ( "con_ofe" ) == 1) {
					
					$involucrado .= " Oferente, ";
				
				}
				
				if ($dbx->field ( "con_dem" ) == 1) {
					
					$involucrado .= " Demandante, ";
				
				}
				
				if ($dbx->field ( "con_otr" ) == 1) {
					
					$involucrado .= " OtroTipo, ";
				
				}
				
				if ($dbx->field ( "con_soc" ) == 1) {
					
					$involucrado .= " Socio, ";
				
				}
				
				if ($dbx->field ( "con_fun" ) == 1) {
					
					$involucrado .= " Fundador, ";
				
				}
				
				if ($dbx->field ( "con_agr" ) == 1) {
					
					$involucrado .= " AgroRelacionado, ";
				
				}
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='center'>" . $n ++ . "</td>";
				
				$my_return .= "<td align='left'><a href='#' class='mi_a' 
				onclick='javascript:mostrarContactosPDF(" . $dbx->field ( 'con_cod' ) . ",". $_SESSION ["usuario"] ["usu_cod"].")'>" . $nombre . "</a></td>";
				
				
				
				$my_return .= "<td align='left'>" . $direccion . "</td>";
				
				$my_return .= "<td align='left'>" . $fono . "</td>";
				
				$my_return .= "<td align='left'>" . $celu . "</td>";
				
				$my_return .= "<td align='left'>" . $departamento . "</td>";
				
				$my_return .= "<td align='left'>" . $provincia . "</td>";
				
				$my_return .= "<td align='left'>" . $municipio . "</td>";
				
				$my_return .= "<td align='left'>" . $involucrado . "</td>";
				
				$my_return .= "</tr>";
			
			}
			
			$my_return .= "</table>";
			
			$my_return .= "</fieldset>";
			
			$_SESSION ["contacto_page"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			if (isset ( $_SESSION ["contacto_str_search"] ))
				$my_paginate .= " encontrados";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["contacto_page"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["contacto_page"] - 1) ) . "\" href='#' onclick=\"xajax_proyecto_load_contactos(" . ($_SESSION ["contacto_page"] - 1) . ",'$orden','$tipo','$valor')\"><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["contacto_page"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["contacto_page"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["contacto_page"] + 1) ) . "\" href='#' onclick=\"xajax_proyecto_load_contactos(" . ($_SESSION ["contacto_page"] + 1) . ",'$orden','$tipo','$valor')\"><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			$my_return .= "<br /><br />";
			
			$my_return .= "<fieldset class=\"field_view\">";
			
			$my_return .= "<div id=\"div_pag\">" . $my_paginate . "</div>";
			
			$my_return .= "</fieldset>";
		
		} 

		else 

		{
			
			$objResponse->assign ( "divGenerales", "innerHTML",  $my_return  );
		
		}
		
		$m_search [] = "con_nom";
		$l_search [] = "Nombre";
		
		$m_search [] = "con_sig";
		$l_search [] = "Sigla";
		
		$m_search [] = "con_dir";
		$l_search [] = "Direccion";
		
		$m_search [] = "pro_te1";
		$l_search [] = "Telefono";
		
		$m_search [] = "pro_cel";
		$l_search [] = "Celular";
		
		$m_search [] = "pro_ma1";
		$l_search [] = "E-mail";
		
		$my_search = "";
		
		$my_search .= "<fieldset class=\"field_view\">";
		
		$my_search .= "<table width='95%' border=0 align='left'><tr><td width='60%'>&nbsp;";
		
		$my_search .= "</td>";
		
		$checked = "";
		if (isset ( $_SESSION ["contacto_str_search_2"] ) && $_SESSION ["contacto_str_search_2"] == "financiadores")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='15px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_proyecto_load_contactos(-1,'con_nom','ASC','financiadores');\" style=\"border:0px;\" type=\"radio\" name=\"activos\" value=\"financiadores\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Financiadores</td>";
		
		$checked = "";
		if (isset ( $_SESSION ["contacto_str_search_2"] ) && $_SESSION ["contacto_str_search_2"] == "oferente")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='15px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_proyecto_load_contactos(-1,'con_nom','ASC','oferente');\" style=\"border:0px;\" type=\"radio\" name=\"activos\" value=\"oferente\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Oferente</td>";
		
		$checked = "";
		if (isset ( $_SESSION ["contacto_str_search_2"] ) && $_SESSION ["contacto_str_search_2"] == "demandante")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='15px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_proyecto_load_contactos(-1,'con_nom','ASC','demandante');\" style=\"border:0px;\" type=\"radio\" name=\"activos\" value=\"demandante\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Demandante</td>";
		
		$checked = "";
		if (isset ( $_SESSION ["contacto_str_search_2"] ) && $_SESSION ["contacto_str_search_2"] == "todos")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='15px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_proyecto_load_contactos(-1,'con_nom','ASC','todos');\" style=\"border:0px;\" type=\"radio\" name=\"activos\" value=\"todos\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Todos</td>";
		
		$my_search .= "</tr></table>";
		
		$my_search .= "</fieldset>";
		
		$my_return = $my_search . "<br><br>" . $my_return;
		
		if (! isset ( $_SESSION ["contacto_str_search"] ))
			$objResponse->assign ( "div_search", "innerHTML", $my_search );
		
		$objResponse->assign ( "divGenerales", "innerHTML",  $my_return );
	
	}
	
	return $objResponse;

}

/*------------------------------------------------------------

	Carga el formulario para crear un nuevo registro

	------------------------------------------------------------*/

$xajax->registerFunction ( "proyecto_load_datos_generales" );

function proyecto_load_datos_generales($pro_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	if ($pro_cod == - 1) {
		
		$objResponse->call ( "setTimeout('xajax_new_proyecto()', 150)" );
	
	} else {
		
		$objResponse->call ( "setTimeout('xajax_edit_proyecto(" . $pro_cod . ")', 20)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "new_proyecto" );

function new_proyecto() 

{
	
	$dbx = new MySQL ( );
	
	$objResponse = new xajaxResponse ( );
	
	$pro_cod = - 1;
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 63 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para INSERTAR un nuevo Proyecto!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		/*if (isset ( $_SESSION ["proyecto"] ["pro_cod"] ))
			unset ( $_SESSION ["proyecto"] ["pro_cod"] );
		
		if (isset ( $_SESSION ["proyecto"] ["pro_id"] ))
			unset ( $_SESSION ["proyecto"] ["pro_id"] );
		
		if (isset ( $_SESSION ["proyecto"] ["pro_ofe_cod"] ))
			unset ( $_SESSION ["proyecto"] ["pro_ofe_cod"] );
		
		if (isset ( $_SESSION ["proyecto"] ["pro_tie"] ))
			unset ( $_SESSION ["proyecto"] ["pro_tie"] );
		
		if (isset ( $_SESSION ["proyecto"] ["pro_pti_cod"] ))
			unset ( $_SESSION ["proyecto"] ["pro_pti_cod"] );
		
		if (isset ( $_SESSION ["proyecto"] ["pro_sub_cod"] ))
			unset ( $_SESSION ["proyecto"] ["pro_sub_cod"] );
		
		if (isset ( $_SESSION ["proyecto"] ["pro_pgr_cod"] ))
			unset ( $_SESSION ["proyecto"] ["pro_pgr_cod"] );*/
		
		$my_return = "";
		
		$my_return .= "<fieldset class=\"field_title\"><table width='100%' class='table_box' border=0><tr><td width=\"100%\" style=\"color:#333333; font-size:14px\"><strong>&raquo; Datos Basicos del Proyecto</strong></td></tr></table></fieldset>";
		
		$my_return .= "<fieldset class=\"field_view\" style=\"width: 95%\"><table align=\"center\" border=\"0\" cellpadding=0 cellspacing=0 width='98%' border=\"0\"><tr><td align='center' class=\"link_panel\" valign=\"top\">";
		
		$my_return .= "<form name=\"frm_proyecto\" id=\"frm_proyecto\" onSubmit=\"return false;\">";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='10' align='left'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_proyecto','frm_proyecto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Nombre Del Proyecto</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		if (isset ( $_GET ['ppt_cod'] )) {
			
			$my_return .= "<input name='ppt_cod' type='hidden' value='" . $_GET ['ppt_cod'] . "'/>";
		
		}
		
		$my_return .= "<input name='pro_nom' style='width:300px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Proyecto" ) . "\"></td>";
		
		$my_return .= "<td align='left'><strong>Codigo Asignado</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'><input name='pro_id' style='width:150px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el CODIGO del Proyecto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Tipo de Contrato</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<div id=\"pro_tie\">";
		
		$my_return .= "\n<select name='pro_tie'>\n";
		
		$m_tie [] = "Plazo Fijo";
		
		$m_tie [] = "Directa";
		
		$m_tie [] = "Reembolso";
		
		for($index = 0; $index < count ( ($m_tie) ); $index ++) {
			
			$selected = "";
			
			if (isset ( $pro_tie ) && $pro_tie == $m_tie [$i])
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $m_tie [$index] . "'>" . $m_tie [$index] . "</option>";
		
		}
		
		$my_return .= "</select>\n";
		
		$my_return .= "</div>";
		
		$my_return .= "</td>";
		
		$my_return .= "<td align='left'><strong>Nro Contrato</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'><input name='pro_con' style='width:150px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Número de Contrato del Proyecto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		/************REPONSABLE DEL PROYECTO******************/
		/*$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Grupo Supervisor</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<div id=\"gru_cod\">";
		
		if ($dbx->query ( "SELECT * FROM seg_grupos ORDER BY gru_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='gru_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Grupo" ) . "\"  onChange=\"xajax_load_usuarios_supervisores(this.value)\" >\n";
			
			$my_return .= "<option selected='selected' value=''></option>";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "gru_cod" ) . "'>" . $dbx->field ( "gru_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
		
		}
		
		$my_return .= "</div>";
		
		$my_return .= "</td>";
		$my_return .= "<td align='left'><strong>Usuario Supervisor</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td>";
		
		$my_return .= "<div id=\"divUsuariosGrupos\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";*/
		/*************************************/
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Unidad de Programas</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<div id=\"pro_ate_cod\">";
		
		if ($dbx->query ( "SELECT * FROM area_tematica ORDER BY ate_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='pro_ate_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione la unidad de programas" ) . "\">\n";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "ate_cod" ) . "'>" . $dbx->field ( "ate_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
			
			$my_return .= "<h1>No se encuentran los datos de Unidad de programas</h1>";
		
		}
		
		$my_return .= "</div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Componente</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<div id=\"pro_cmp_cod\">";
		
		if ($dbx->query ( "SELECT * FROM componente ORDER BY cmp_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='pro_cmp_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Componente" ) . "\"  onChange=\"xajax_load_TipoProyectos(this.value)\" >\n";
			
			$my_return .= "<option selected='selected' value=''></option>";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "cmp_cod" ) . "'>" . $dbx->field ( "cmp_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
		
		}
		
		$my_return .= "</div>";
		
		$my_return .= "</td>";
		$my_return .= "<td align='left'><strong>Tipo de Proyecto</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td>";
		
		$my_return .= "<div id=\"divTipoProyecto\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Estado</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<div id=\"pro_sta\">";
		
		$my_return .= "\n<select name='pro_sta' onChange=\"javascript:xajax_load_subestados(this.value);\">\n";
		
		$m_sta ["-2"] = "  ";
		
		$m_sta ["-1"] = "En Proceso";
		
		$m_sta ["1"] = "En Ejecucion";
		
		$m_sta ["0"] = "Concluido";
		
		foreach ( $m_sta as $indice => $valor ) {
			
			$selected = "";
			
			if (isset ( $pro_sta ) && $pro_sta == $indice)
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $valor . "</option>";
		
		}
		
		$my_return .= "</select>\n";
		
		$my_return .= "</div>";
		
		$my_return .= "</td>";
		
		$my_return .= "<td align='left'><strong>Sub-Estado</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<div id='div_subestado'></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Costo del Proyecto</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'><input name='pro_cos' onKeyPress='return vDecimal(event);' value=0 style='width:100px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Costo del Proyecto" ) . "\"></td>";
		
		$my_return .= "<td align='left'><strong>Monto de Aporte</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'><input name='pro_apo' onKeyPress='return vDecimal(event);' value=0 style='width:100px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Aporte del Proyecto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Tipo de Cambio</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'><input name='pro_tca' onKeyPress='return vDecimal(event);' value=0 style='width:100px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Tipo de cambio Bs/Sus " ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Programa</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		if ($dbx->query ( "SELECT pgr_cod,pgr_nom FROM programa ORDER BY pgr_nom" )) {
			
			$my_return .= "\n<select name='pro_pgr_cod'>\n";
			
			while ( $dbx->get () ) {
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( 'pgr_cod' ) . "'>" . $dbx->field ( 'pgr_nom' ) . "</option>";
			
			}
			$my_return .= "</select>\n";
		} else
			$my_return .= "No hay programas";
		
		$my_return .= "</td>";
		
		$my_return .= "</td></tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<strong>Fechas del Proyecto:</strong>";
		/**Proyecto nuevo***/
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type='checkbox' name='checkerdate' value='si' onclick=\"javascript:xajax_load_fechas(this.checked,$pro_cod);\">";
		
		$my_return .= "</td>";
		
		$my_return .= "<td colspan='3' align='left'>";
		
		$my_return .= "<div id=\"divfechainicio\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "<td colspan='3' align='left'>";
		
		$my_return .= "<div id=\"divfechafin\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<strong>Resumen del Proyecto:</strong>";
		
		$my_return .= "&nbsp;<input type='checkbox' name='checker' onclick=\"javascript:xajax_load_resumen(this.checked,$pro_cod);\">";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong></strong></td>";
		
		$my_return .= "<td align='left'><strong></strong></td>";
		
		$my_return .= "<td colspan='20'>";
		
		$my_return .= "<div id=\"divresumen\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<strong>Objetivo Principal:</strong>";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type='checkbox' name='checker' onclick=\"javascript:xajax_load_objetivo_principal(this.checked,$pro_cod);\">";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong></strong></td>";
		
		$my_return .= "<td align='left'><strong></strong></td>";
		
		$my_return .= "<td colspan='20'>";
		
		$my_return .= "<div id=\"divobjetivoprincipal\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<strong>Obetivos Especificos:</strong>";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;<input type='checkbox' name='checker' onclick=\"javascript:xajax_load_objetivos_especificos(this.checked,$pro_cod);\">";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong></strong></td>";
		
		$my_return .= "<td align='left'><strong></strong></td>";
		
		$my_return .= "<td colspan='20'>";
		
		$my_return .= "<div id=\"divobjetivosespecificos\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<strong>Proyecto Padre:</strong>";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type='checkbox' name='checker' onclick=\"javascript:xajax_load_proyectos_padre(this.checked,$pro_cod);\">";
		
		$my_return .= "</td>";
		
		$my_return .= "<td colspan='20'>";
		
		$my_return .= "<div id=\"divproyectospadres\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table></form>";
		
		$my_return .= "</td></tr></table></fieldset>";
	
	}
	
	$objResponse->assign ( "divGenerales", "innerHTML", $my_return );
	
	return $objResponse;

}

$xajax->registerFunction ( "load_TipoProyectos" );

function load_TipoProyectos($cmp_cod, $pti_cod) {
	
	$objResponse = new xajaxResponse ( );
	$dbx = new MySQL ( );
	
	$my_return = "";
	if (isset ( $cmp_cod ) && $cmp_cod != "") {
		if ($dbx->query ( "SELECT * FROM proyecto_tipo WHERE pti_cmp_cod=$cmp_cod ORDER BY pti_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='pro_pti_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Tipo de Proyecto" ) . "\">\n";
			
			$my_return .= "<option selected='selected' value=''></option>";
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				if (isset ( $pti_cod ) && $pti_cod == $dbx->field ( 'pti_cod' )) {
					$selected = "selected='selected'";
				
				}
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "pti_cod" ) . "'>" . $dbx->field ( "pti_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
			
			$my_return .= "No exiten registros de tipo de proyecto para el componente seleccionado.";
		
		}
	}
	
	$objResponse->assign ( "divTipoProyecto", "innerHTML", $my_return );
	
	return $objResponse;
}

$xajax->registerFunction ( "load_objetivos_especificos" );

function load_objetivos_especificos($tipo, $pro_cod = -1) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$my_return = "";
	
	if ($tipo == 'true') {
		
		if ($pro_cod > - 1) {
			
			$value = $dbx->getval ( "pro_obe", "SELECT pro_obe FROM proyecto WHERE pro_cod=$pro_cod " );
		
		} else {
			
			$value = "";
		
		}
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<textarea rows=\"7\"  cols=\"100\" style=\"width:100%\" name=\"pro_obe\">$value</textarea>";
		
		$my_return .= "</td>";
	
	} else {
		
		$my_return .= "";
	
	}
	
	$objResponse->assign ( "divobjetivosespecificos", "innerHTML", $my_return );
	
	return $objResponse;

}

$xajax->registerFunction ( "load_resumen" );

function load_resumen($tipo, $pro_cod = -1) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$my_return = "";
	
	if ($tipo == 'true') {
		
		if ($pro_cod > - 1) {
			
			$value = $dbx->getval ( "pro_des", "SELECT pro_des FROM proyecto WHERE pro_cod=$pro_cod " );
		
		} else {
			
			$value = "";
		
		}
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<textarea rows=\"7\"  cols=\"100\" style=\"width:100%\" name=\"pro_des\">$value</textarea>";
		
		$my_return .= "</td>";
	
	} else {
		
		$my_return .= "";
	
	}
	
	$objResponse->assign ( "divresumen", "innerHTML", $my_return );
	
	return $objResponse;

}

$xajax->registerFunction ( "load_objetivo_principal" );

function load_objetivo_principal($tipo, $pro_cod = -1) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$my_return = "";
	
	if ($tipo == 'true') {
		
		if ($pro_cod > - 1) {
			
			$value = $dbx->getval ( "pro_obp", "SELECT pro_obp FROM proyecto WHERE pro_cod=$pro_cod " );
		
		} else {
			
			$value = "";
		
		}
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<textarea rows=\"7\"  cols=\"100\" style=\"width:100%\" name=\"pro_obp\">$value</textarea>";
		
		$my_return .= "</td>";
	
	} else {
		
		$my_return .= "";
	
	}
	
	$objResponse->assign ( "divobjetivoprincipal", "innerHTML", $my_return );
	
	return $objResponse;

}

$xajax->registerFunction ( "load_proyectos_padre" );

function load_proyectos_padre($tipo, $pro_cod = -1) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$val = $dby->getval ( "pro_pro_cod", "SELECT pro_pro_cod FROM proyecto WHERE pro_cod=$pro_cod" );
	
	if (! isset ( $val ) || $val == "") {
		
		$val = 0;
	
	}
	
	$my_return = "";
	
	if ($tipo == 'true') {
		
		$my_return .= "<td colspan='2' align='left'>";
		
		if ($dbx->query ( "SELECT pro_cod,pro_id,pro_nom FROM proyecto ORDER BY pro_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='pro_pro_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Proyecto Padre" ) . "\">\n";
			
			while ( $dbx->get () ) 

			{
				
				if ($dbx->field ( "pro_cod" ) == $val) {
					
					$selected = "selected='selected'";
				
				} else {
					
					$selected = "";
				
				}
				$nom = $dbx->field ( "pro_nom" );
				if (strlen ( $nom ) > 100)
					$nom = substr ( $nom, 0, 100 ) . "...";
				$cod_referencia = $dbx->field ( "pro_id" );
				
				if (isset ( $cod_referencia ) && $cod_referencia != "")
					$cod_referencia = "(" . $dbx->field ( "pro_id" ) . ")";
				else
					$cod_referencia = "(SinCodigo)";
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "pro_cod" ) . "'>$cod_referencia" . "$nom</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
			
			$my_return .= "<h1>No se encuentran los datos de Proyecto</h1>";
		
		}
		
		$my_return .= "</td>";
	
	} else {
		
		$my_return .= " ";
	
	}
	
	$objResponse->assign ( "divproyectospadres", "innerHTML", $my_return );
	
	return $objResponse;

}

$xajax->registerFunction ( "load_fechas" );

/**

 * parte en la que se cargan las fechas

 * @param $tipo evento escuchado mediante el checkbox 

 * @param $pro_cod codigo del proyecto que se esta modificando, en caso de que no exista el 

 * 		  valor -1 es la clave para no cargar ningun dato

 * @return xajaxResponse()

 */

function load_fechas($tipo, $pro_cod = -1) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$my_return = "";
	
	if ($tipo == 'true') {
		
		if ($pro_cod > - 1) {
			
			$pro_fei = $dbx->getval ( "pro_fei", "SELECT pro_fei FROM proyecto WHERE pro_cod=$pro_cod " );
			
			$pro_fef = $dbx->getval ( "pro_fef", "SELECT pro_fef FROM proyecto WHERE pro_cod=$pro_cod " );
			
			$valoresPrimera = explode ( "-", $pro_fei );
			
			$valoresSegunda = explode ( "-", $pro_fef );
			
			$fei_year = $valoresPrimera [0];
			
			$fei_month = $valoresPrimera [1];
			
			$fei_day = $valoresPrimera [2];
			
			$fef_year = $valoresSegunda [0];
			
			$fef_month = $valoresSegunda [1];
			
			$fef_day = $valoresSegunda [2];
		
		} else {
			
			$fei_year = date ( "Y" );
			
			$fei_month = date ( "m" );
			
			$fei_day = date ( "d" );
			
			$fef_year = date ( "Y" );
			
			$fef_month = date ( "m" ) + 1;
			
			$fef_day = date ( "d" );
		
		}
		
		$my_return .= "<td align='left'><strong>Fecha INICIO</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<select name=\"fei_day\" title='mbox'>";
		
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
		
		$my_return .= "<select name=\"fei_month\" title='mbox'>";
		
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
		
		$my_return .= "<select name=\"fei_year\" title='mbox'>";
		
		for($i = date ( "Y" ) - 15; $i <= date ( "Y" ) + 10; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fei_year ) && intval ( $fei_year ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= "</td>";
		
		$my_return2 = "";
		
		$my_return2 .= "<td align='left'><strong>Fecha FIN</strong></td>";
		
		$my_return2 .= "<td align='left'><strong>:</strong></td>";
		
		$my_return2 .= "<td colspan='2' align='left'>";
		
		$my_return2 .= "<select name=\"fef_day\" title='mbox'>";
		
		for($i = 1; $i <= 31; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fef_day ) && intval ( $fef_day ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return2 .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
		
		}
		
		$my_return2 .= "</select>";
		
		$my_return2 .= " - ";
		
		$my_return2 .= "<select name=\"fef_month\" title='mbox'>";
		
		for($i = 1; $i <= 12; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fef_month ) && intval ( $fef_month ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return2 .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
		
		}
		
		$my_return2 .= "</select>";
		
		$my_return2 .= " - ";
		
		$my_return2 .= "<select name=\"fef_year\" title='mbox'>";
		
		for($i = date ( "Y" ) - 15; $i <= date ( "Y" ) + 10; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fef_year ) && intval ( $fef_year ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return2 .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
		
		}
		
		$my_return2 .= "</select>";
		
		$my_return2 .= "</td>";
	
	} else {
		
		$my_return2 .= "";
	
	}
	
	$objResponse->assign ( "divfechainicio", "innerHTML", $my_return );
	
	$objResponse->assign ( "divfechafin", "innerHTML", $my_return2 );
	
	return $objResponse;

}

function load_fechasProyectoExistente($pro_cod = -1) {
	
	$dbx = new MySql ( );
	
	$my_return = "";
	
	if ($pro_cod > - 1) {
		
		$pro_fei = $dbx->getval ( "pro_fei", "SELECT pro_fei FROM proyecto WHERE pro_cod=$pro_cod " );
		
		$pro_fef = $dbx->getval ( "pro_fef", "SELECT pro_fef FROM proyecto WHERE pro_cod=$pro_cod " );
		
		$valoresPrimera = explode ( "-", $pro_fei );
		
		$valoresSegunda = explode ( "-", $pro_fef );
		
		$fei_year = $valoresPrimera [0];
		
		$fei_month = $valoresPrimera [1];
		
		$fei_day = $valoresPrimera [2];
		
		$fef_year = $valoresSegunda [0];
		
		$fef_month = $valoresSegunda [1];
		
		$fef_day = $valoresSegunda [2];
	
	} else {
		
		$fei_year = date ( "Y" );
		
		$fei_month = date ( "m" );
		
		$fei_day = date ( "d" );
		
		$fef_year = date ( "Y" );
		
		$fef_month = date ( "m" ) + 1;
		
		$fef_day = date ( "d" );
	
	}
	
	$my_return .= "<td align='left'><strong>Fecha INICIO</strong></td>";
	
	$my_return .= "<td align='left'><strong>:</strong></td>";
	
	$my_return .= "<td colspan='2' align='left'>";
	
	$my_return .= "<select name=\"fei_day\" title='mbox'>";
	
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
	
	$my_return .= "<select name=\"fei_month\" title='mbox'>";
	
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
	
	$my_return .= "<select name=\"fei_year\" title='mbox'>";
	
	for($i = date ( "Y" ) - 15; $i <= date ( "Y" ) + 10; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fei_year ) && intval ( $fei_year ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= "</td>";
	
	$my_return2 = "";
	
	$my_return2 .= "<td align='left'><strong>Fecha FIN</strong></td>";
	
	$my_return2 .= "<td align='left'><strong>:</strong></td>";
	
	$my_return2 .= "<td colspan='2' align='left'>";
	
	$my_return2 .= "<select name=\"fef_day\" title='mbox'>";
	
	for($i = 1; $i <= 31; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fef_day ) && intval ( $fef_day ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return2 .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
	
	}
	
	$my_return2 .= "</select>";
	
	$my_return2 .= " - ";
	
	$my_return2 .= "<select name=\"fef_month\" title='mbox'>";
	
	for($i = 1; $i <= 12; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fef_month ) && intval ( $fef_month ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return2 .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
	
	}
	
	$my_return2 .= "</select>";
	
	$my_return2 .= " - ";
	
	$my_return2 .= "<select name=\"fef_year\" title='mbox'>";
	
	for($i = date ( "Y" ) - 15; $i <= date ( "Y" ) + 10; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fef_year ) && intval ( $fef_year ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return2 .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
	
	}
	
	$my_return2 .= "</select>";
	
	$my_return2 .= "</td>";
	
	$my_return_final .= "<td colspan='3' align='left'>";
	
	$my_return_final .= "<div id=\"divfechainicio\"><table><tr>$my_return</tr></table></div>";
	
	$my_return_final .= "</td>";
	
	$my_return_final .= "<td colspan='3' align='left'>";
	
	$my_return_final .= "<div id=\"divfechafin\"><table><tr>$my_return2</tr></table></div>";
	
	$my_return_final .= "</td>";
	
	return $my_return_final;

}

/*-----------------------------------------------------------

	Carga el formulario para editar los datos

	------------------------------------------------------------*/

$xajax->registerFunction ( "edit_proyecto" );

function edit_proyecto($pro_cod) 

{
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 70 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para EDITAR Proyectos!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		if ($dbx->get ( "SELECT pro_cod FROM proyecto WHERE pro_cod=" . $pro_cod )) 

		{
			
			$colspan = 4;
			
			$name = $dby->getval ( "pro_id", "SELECT pro_id FROM proyecto WHERE pro_cod=$pro_cod " );
			
			if (strlen ( $name ) > 60)
				$name = substr ( $name, 0, 60 ) . "...";
			
			if (check_access_opc ( 102 ) == TRUE) {
				$my_title = "<table width='100%'  border='0' class='table'>";
				
				$my_title .= "<tr>";
				
				$my_title .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
				
				$my_title .= "<fieldset class=\"field_title\" style=\"width:100%\">";
				
				$my_title .= "<table width='100%' class='table_box' border=0><tr>";
				
				$my_title .= "<td align='left' width='100%' ><span style=\"font-size:14px;\"><strong>&raquo; Información General del Proyecto: $name</strong></span></td>";
				
				$my_title .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"document.getElementById('divGenerales').innerHTML='';\" onMouseOver=\"" . get_my_tiptext ( "Ocultar Datos Generales" ) . "\"><img border=0 src='images/arrow_up.gif' /></span></td>";
				
				$my_title .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"xajax_cargar_generales(" . $pro_cod . ",1);\" onMouseOver=\"" . get_my_tiptext ( "Mostrar Datos Generales" ) . "\"><img border=0 src='images/arrow_down.gif' /></span></td>";
				
				$my_title .= "</tr></table>";
				
				$my_title .= "</fieldset>";
				
				$my_title .= "</td>";
				
				$my_title .= "</tr>";
				
				$my_title .= "</table>";
			}
			
			if (check_access_opc ( 105 ) == TRUE) {
				$my_title2 = "<table width='100%'  border='0' class='table'>";
				
				$my_title2 .= "<tr>";
				
				$my_title2 .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
				
				$my_title2 .= "<fieldset class=\"field_title\" style=\"width:100%\">";
				
				$my_title2 .= "<table width='100%' class='table_box' border=0><tr>";
				
				$my_title2 .= "<td align='left' width='100%'><span style=\"font-size:14px;\"><strong>&raquo; Financiamiento del proyecto: $name</strong></span></td>";
				
				
				
				$my_title2 .= "<td><input onClick=\"xajax_cargarChartFinanciamientoProyecto($pro_cod);\" class='my_button' type='button' value='Grafica de estado financiero' /></td>";
				
				
				$my_title2 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"document.getElementById('divFinanciamiento').innerHTML='';\" onMouseOver=\"" . get_my_tiptext ( "Ocultar Financiamiento" ) . "\"><img border=0 src='images/arrow_up.gif' /></span></td>";
				
				$my_title2 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"xajax_cargar_financiamiento(" . $pro_cod . ",1);\" onMouseOver=\"" . get_my_tiptext ( "Mostrar Financiamiento del proyecto" ) . "\"><img border=0 src='images/arrow_down.gif' /></span></td>";
				
				$my_title2 .= "</tr></table>";
				
				$my_title2 .= "</fieldset>";
				
				$my_title2 .= "</td>";
				
				$my_title2 .= "</tr>";
				
				$my_title2 .= "</table>";
				
				
				
				
			}
			
			
			
			if (check_access_opc ( 107 ) == TRUE) {
				$my_title4 = "<table width='100%'  border='0' class='table'>";
				
				$my_title4 .= "<tr>";
				
				$my_title4 .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
				
				$my_title4 .= "<fieldset class=\"field_title\" style=\"width:100%\">";
				
				$my_title4 .= "<table width='100%' class='table_box' border=0><tr>";
				
				$my_title4 .= "<td align='left' width='100%'><span style=\"font-size:14px;\"><strong>&raquo; Documentos del proyecto: $name</strong></span></td>";
				
				if (check_access_opc ( 121 ) == TRUE) 

				{
					
					$my_title4 .= "<td><input onClick=\"xajax_new_documento_proyecto(" . $pro_cod . ");\" class='my_button' type='button' value='Documento (+)' /></td>";
				
				}
				
				$my_title4 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"document.getElementById('divDocumentos').innerHTML='';\" onMouseOver=\"" . get_my_tiptext ( "Ocultar Documentos" ) . "\"><img border=0 src='images/arrow_up.gif' /></span></td>";
				
				$my_title4 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"xajax_cargar_proyecto_documentos(" . $pro_cod . ",1);\" onMouseOver=\"" . get_my_tiptext ( "Mostrar Documentos" ) . "\"><img border=0 src='images/arrow_down.gif' /></span></td>";
				
				$my_title4 .= "</tr></table>";
				
				$my_title4 .= "</fieldset>";
				
				$my_title4 .= "</td>";
				
				$my_title4 .= "</tr>";
				
				$my_title4 .= "</table>";
				
			}
			
			if (check_access_opc ( 104 ) == TRUE) {
				$my_title5 = "<table width='100%'  border='0' class='table'>";
				
				$my_title5 .= "<tr>";
				
				$my_title5 .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
				
				$my_title5 .= "<fieldset class=\"field_title\" style=\"width:100%\">";
				
				$my_title5 .= "<table width='100%' class='table_box' border=0><tr>";
				
				$my_title5 .= "<td align='left' width='100%'><span style=\"font-size:14px;\"><strong>&raquo; Oferentes/Demandantes: $name</strong></span></td>";
				
				$my_title5 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"document.getElementById('divOferenteDemandante').innerHTML='';\" onMouseOver=\"" . get_my_tiptext ( "Ocultar Oferentes/Demandantes" ) . "\"><img border=0 src='images/arrow_up.gif' /></span></td>";
				
				$my_title5 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"xajax_cargar_proyecto_ofer_dem(" . $pro_cod . ",1);\" onMouseOver=\"" . get_my_tiptext ( "Mostrar Oferentes/Demandantes" ) . "\"><img border=0 src='images/arrow_down.gif' /></span></td>";
				
				$my_title5 .= "</tr></table>";
				
				$my_title5 .= "</fieldset>";
				
				$my_title5 .= "</td>";
				
				$my_title5 .= "</tr>";
				
				$my_title5 .= "</table>";
			}
			
			if (check_access_opc ( 103 ) == TRUE) {
				$my_title6 = "<table width='100%'  border='0' class='table'>";
				
				$my_title6 .= "<tr>";
				
				$my_title6 .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
				
				$my_title6 .= "<fieldset class=\"field_title\" style=\"width:100%\">";
				
				$my_title6 .= "<table width='100%' class='table_box' border=0><tr>";
				
				$my_title6 .= "<td align='left' width='100%'><span style=\"font-size:14px;\"><strong>&raquo; Cadenas: $name</strong></span></td>";
				
				$my_title6 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"document.getElementById('divProgramaCadenas').innerHTML='';\" onMouseOver=\"" . get_my_tiptext ( "Ocultar Programa-Cadenas" ) . "\"><img border=0 src='images/arrow_up.gif' /></span></td>";
				
				$my_title6 .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"xajax_cargar_proyecto_cadenas(" . $pro_cod . ");\" onMouseOver=\"" . get_my_tiptext ( "Mostrar Programa-Cadenas" ) . "\"><img border=0 src='images/arrow_down.gif' /></span></td>";
				
				$my_title6 .= "</tr></table>";
				
				$my_title6 .= "</fieldset>";
				
				$my_title6 .= "</td>";
				
				$my_title6 .= "</tr>";
				
				$my_title6 .= "</table>";
			}
			
			if ($my_title)
				$objResponse->assign ( "divGeneralestitle", "innerHTML", $my_title );
			if ($my_title6)
				$objResponse->assign ( "divProgramaCadenastitle", "innerHTML", $my_title6 );
			if ($my_title2)
				$objResponse->assign ( "divFinanciamientotitle", "innerHTML", $my_title2 );
			/*if ($my_title3)
				$objResponse->assign ( "divIndicadorestitle", "innerHTML", $my_title3 );*/
			if ($my_title4)
				$objResponse->assign ( "divDocumentostitle", "innerHTML", $my_title4 );
			if ($my_title5)
				$objResponse->assign ( "divOferenteDemandantetitle", "innerHTML", $my_title5 );
		
		} 

		else 

		{
			
			$objResponse->alert ( utf8_encode ( "NO SE PUDO CARGAR LOS DATOS DEL PROYECTO: " ) . $pro_cod );
		
		}
	
	}
	
	return $objResponse;

}
$xajax->registerFunction ( "cargarChartFinanciamientoProyecto" );

function cargarChartFinanciamientoProyecto($pro_cod) {
	
	$objResponse = new xajaxResponse ( );
	$id_div="div_dialog_chart";
	$my_return="";
	$my_return.="<div id='".$id_div."_tabla'></div>\n";
	$my_return.="<div id='$id_div'></div>\n";
	
	getDialogShowGRALComun($objResponse,"box",$my_return,"ESTADO FINANCIERO",1000,TRUE);
	
	$objResponse->assign ( $id_div."_tabla","innerHTML",generarChartTablaEstadoFinanciero($pro_cod) );
	$objResponse->assign ( "$id_div", "innerHTML","PROCESANDOOOO......" );
	$objResponse->script(generarChartEstadoFinanciero($id_div));
	
	
	return $objResponse;
}


$xajax->registerFunction ( "cargar_financiamiento" );

function cargar_financiamiento($pro_cod, $ind) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$my_return = "";
	
	if ($dbx->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=" . $pro_cod )) {
		
		if (check_access_opc ( 125 ) == TRUE) {
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th align='left' width='90%'>FINANCIADORES</th>";
			
			
			$my_return .= "<td>
				
				<input onClick=\"mostrarReporteFinanciero($pro_cod,".$_SESSION["usuario"]["usu_cod"].",1)\" align='right' class='my_button' type='button' value='Reporte Financiero' />
				</td>";
			
			
			if (check_access_opc ( 126 ) == TRUE) {
				$my_return .= "<td align='right'><input onClick=\"xajax_edit_financiamiento_proyecto(0,$pro_cod,0);\" align='right' class='my_button' type='button' value='Agregar (+)' /></td>";
			}
			$my_return .= "</tr>";
			
			$my_return .= "</table>";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			$my_return .= "<th>Financiador</th>";
			
			$my_return .= "<th>Tipo</th>";
			
			$my_return .= "<th>Monto(\$)</th>";
			
			$my_return .= "<th>Observaciones</th>";
			
			/**********************actualizando % financiamiento**************************************/
			
			actualizarPorcentajeFinanciamiento ( $pro_cod, $objResponse );
			
			actualizarPorcentajeFinancAportes ( $pro_cod, $objResponse );
			
			/************************************************************/
			
			if (check_access_opc ( 127 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			}
			
			if (check_access_opc ( 128 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
			
			}
			
			$my_return .= "</tr>";
			
			$my_query = "SELECT proyecto_financiador.*,contacto.con_nom,financiamiento_tipo.fti_nom FROM proyecto_financiador,financiamiento_tipo,contacto WHERE proyecto_financiador.pfi_pro_cod=$pro_cod AND proyecto_financiador.pfi_fin_cod=contacto.con_cod AND proyecto_financiador.pfi_fti_cod=financiamiento_tipo.fti_cod ";
			
			if ($dbx->query ( $my_query )) 

			{
				
				$n = 1;
				
				while ( $dbx->get () ) 

				{
					
					$financod = $dbx->field ( "pfi_cod" );
					
					$financiador = $dbx->field ( "con_nom" );
					
					$tipo_finan = $dbx->field ( "fti_nom" );
					
					$monto = $dbx->field ( "pfi_mon" );
					
					$observaciones = $dbx->field ( "pfi_obs" );
					
					$my_return .= "<tr id='fin_cod_'" . $financod . ">";
					
					$my_return .= "<td align='center'>" . $n . "</td>";
					
					$my_return .= "<td align='left'>" . $financiador . "</td>";
					
					$my_return .= "<td align='left'>" . $tipo_finan . "</td>";
					
					$my_return .= "<td align='left'>" . getFormatoColumna($monto,"dinero") . "</td>";
					
					$my_return .= "<td align='left'>" . $observaciones . "</td>";
					
					if (check_access_opc ( 127 ) == TRUE) 

					{
						
						$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el Financiador de: " . $financiador ) . "\" onclick='xajax_edit_financiamiento_proyecto($financod,$pro_cod,$n);'><img src='images/editar.gif' border='0' /></span>";
						
						$my_return .= "<td class='tdCenter'>$link_modificar</td>";
					
					}
					
					if (check_access_opc ( 128 ) == TRUE) 

					{
						
						$link_eliminars = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar el Financiador de: " . $financiador ) . "\" onclick='xajax_conf_del_financiamiento_proyecto($financod,$pro_cod,$n);'><img src='images/eliminar.gif' border='0' /></span>";
						
						$my_return .= "<td class='tdCenter'>$link_eliminars</td>";
					
					}
					
					$my_return .= "</tr>";
					
					$n ++;
				
				}
				
				//$montoalmacenadofinanciamiento = $dby->getval ( "suma", "SELECT SUM(pfi_mon) AS suma FROM proyecto_financiador WHERE pfi_pro_cod=$pro_cod " );
				
				$queryMontoFinanciamiento = "SELECT ROUND(SUM(tc.`tra_mon`),2) AS monto
						FROM proyecto p, proyecto_financiador pf, planificacion_pago pp,pago pag, `transaccion_contable` tc,contacto c
						WHERE pf.`pfi_fin_cod`=c.`con_cod` AND pag.`pag_plp_cod`=pp.`plp_cod` AND pag.`pag_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1
						AND pp.`plp_pfi_cod`=pf.`pfi_cod` AND pf.`pfi_pro_cod`=p.`pro_cod` AND p.pro_cod=$pro_cod 
						GROUP BY p.pro_id ORDER BY p.pro_id";
				$montoalmacenadofinanciamiento = $dby->getval("monto",$queryMontoFinanciamiento);
				
				
				$montoproyecto = $dby->getval ( "pro_cos", "SELECT pro_cos FROM proyecto WHERE pro_cod=$pro_cod " );
				
				if ($montoproyecto > $montoalmacenadofinanciamiento) {
					
					$valor = "color='red'";
				
				} else {
					
					$valor = "color='green'";
				
				}
				
				$my_return .= "<tr>";
				
				$my_return .= "</tr>";
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='center'></td>";
				
				$my_return .= "<td align='center'></td>";
				
				$my_return .= "<td align='left'>TOTAL FINANCIAMIENTO/COSTO PROYECTO</td>";
				
				$my_return .= "<td align='left'><font size=4 $valor>" . number_format ( $montoalmacenadofinanciamiento, 2 ) . "/" . number_format ( $montoproyecto, 2 ) . "</font></td>";
				
				$my_return .= "</tr>";
			
			} else {
				
				$my_return .= "<tr><td>No se tienen registrados financiadores para este proyecto</td></tr>";
			
			}
			
			$my_return .= "</table>";
			
			$my_return .= "</br>";
		}
		
		
		
		if (check_access_opc ( 133 ) == TRUE) {
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th width='90%'>PLANIFICACION FINANCIAMIENTO</th>";
			
			
			
			if (check_access_opc ( 131 ) == TRUE) {
				$my_return .= "<td align='right'><input onClick=\"xajax_edit_financiamiento_financiador(0,$pro_cod,0);\" align='right' class='my_button' type='button' value='Agregar (+)' /></td>";
			}
			
			$my_return .= "</tr>";
			
			$my_return .= "</table>";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th>Financiador</th>";
			
			$my_return .= "<th>Monto(\$)</th>";
			
			$my_return .= "<th>Fecha</th>";
			
			$my_return .= "<th>Estado</th>";
			
			$my_return .= "<th>Observaciones</th>";
			
			if (check_access_opc ( 139 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Pago</th>";
			
			}
			
			if (check_access_opc ( 132 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			}
			
			if (check_access_opc ( 134 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
			
			}
			
			$my_return .= "</tr>";
			
			$my_query = "SELECT planificacion_pago.*,proyecto_financiador.*,contacto.con_nom,contacto.con_cod FROM proyecto_financiador,planificacion_pago,contacto WHERE proyecto_financiador.pfi_fin_cod=contacto.con_cod AND contacto.con_fin=1 AND planificacion_pago.plp_pfi_cod=proyecto_financiador.pfi_cod AND proyecto_financiador.pfi_pro_cod=$pro_cod ORDER BY planificacion_pago.plp_fec ASC ";
			
			if ($dbx->query ( $my_query )) 

			{
				
				$n = 1;
				
				while ( $dbx->get () ) 

				{
					
					$planif_pago_cod = $dbx->field ( "plp_cod" );
					
					$pfi_cod = $dbx->field ( "plp_pfi_cod" );
					
					$finan_nom = $dbx->field ( "con_nom" );
					
					$finan_cod = $dbx->field ( "con_cod" );
					
					$fecha = $dbx->field ( "plp_fec" );
					
					$estado = getEstadoAporte ( $dbx->field ( "plp_est" ) );
					
					$monto = getPagosRealizados ( $planif_pago_cod, $dbx->field ( "plp_mon" ),$pro_cod );
					
					$observaciones = $dbx->field ( "plp_obs" );
					
					$my_return .= "<tr id='plp_cod_'" . $planif_pago_cod . ">";
					
					$my_return .= "<td align='center'><a href='#' class='mi_a' onclick='javascript:mostrarContactos(" . $dbx->field ( 'con_cod' ) . ")'>" . $finan_nom . "</a></td>";
					
					$my_return .= "<td align='left'>" . $monto . "</td>";
					
					$my_return .= "<td align='left'>" . formatoFechaBoliviano ( $fecha ) . "</td>";
					
					$my_return .= "<td align='left'>" . $estado . "</td>";
					
					$my_return .= "<td align='left'>" . $observaciones . "</td>";
					
					if (check_access_opc ( 139 ) == TRUE) 

					{
						
						$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Pago a " . $finan_nom ) . "\" onclick='xajax_edit_realizar_pago_real($planif_pago_cod,$pro_cod);'><img src='images/desplegar.jpg' border='0' /></span>";
						
						$my_return .= "<td class='tdCenter'>$link_modificar</td>";
					
					}
					
					if (check_access_opc ( 132 ) == TRUE) 

					{
						
						$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar La planificacion de financiamiento de: " . $finan_nom ) . "\" onclick='xajax_edit_financiamiento_financiador($planif_pago_cod,$pro_cod,$finan_cod);'><img src='images/editar.gif' border='0' /></span>";
						
						$my_return .= "<td class='tdCenter'>$link_modificar</td>";
					
					}
					
					if (check_access_opc ( 134 ) == TRUE) 

					{
						if (seborraPlanificacionFinanciamiento ( $planif_pago_cod )) {
							$link_eliminar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar La planificacion de financiamiento de: " . $finan_nom ) . "\" onclick='xajax_conf_del_financiamiento_financiador($planif_pago_cod,$pro_cod,$finan_cod);'><img src='images/eliminar.gif' border='0' /></span>";
							
							$my_return .= "<td class='tdCenter'>$link_eliminar</td>";
						} else {
							$link_eliminar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "El financiador ($finan_nom) ya tiene pagos realizados" ) . " \"><img src='images/eliminar_disable.gif' border='0' /></span>";
							
							$my_return .= "<td class='tdCenter'>$link_eliminar</td>";
						}
					
					}
					
					$my_return .= "</tr>";
					
					$n ++;
				
				}
				
				$queryMontoFinanciamiento = "SELECT ROUND(SUM(tc.`tra_mon`),2) AS monto
						FROM proyecto p, proyecto_financiador pf, planificacion_pago pp,pago pag, `transaccion_contable` tc,contacto c
						WHERE pf.`pfi_fin_cod`=c.`con_cod` AND pag.`pag_plp_cod`=pp.`plp_cod` AND pag.`pag_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1
						AND pp.`plp_pfi_cod`=pf.`pfi_cod` AND pf.`pfi_pro_cod`=p.`pro_cod` AND p.pro_cod=$pro_cod 
						GROUP BY p.pro_id ORDER BY p.pro_id";
				$montoalmacenadopago = $dby->getval ( "monto", $queryMontoFinanciamiento);
				$montofinanciado = $dby->getval ( "sum", "SELECT SUM(pfi_mon) AS sum FROM proyecto_financiador WHERE pfi_pro_cod=$pro_cod " );
				
				if ($montofinanciado > $montoalmacenadopago) {
					
					$valor = "color='red'";
				
				} else {
					
					$valor = "color='green'";
				
				}
				
				$my_return .= "<tr>";
				$my_return .= "</tr>";
				
				if ($dbx->query ( "SELECT DISTINCT (planificacion_pago.plp_pfi_cod),contacto.`con_nom` FROM (proyecto_financiador)
								LEFT OUTER JOIN (planificacion_pago,contacto) ON (proyecto_financiador.pfi_cod=planificacion_pago.plp_pfi_cod
								AND contacto.`con_cod` = proyecto_financiador.`pfi_fin_cod`)
								WHERE proyecto_financiador.pfi_pro_cod=$pro_cod" )) {
					while ( $dbx->get () ) 

					{
						if ($dbx->field ( 'con_nom' ) != null && strlen ( $dbx->field ( 'con_nom' ) ) > 0) {
							
							$cod_financiador_actual = $dbx->field ( 'plp_pfi_cod' );
							
							
							$queryMontoFinanciamiento_individual = "SELECT ROUND(SUM(tc.`tra_mon`),2) AS monto
								FROM proyecto p, proyecto_financiador pf, planificacion_pago pp,pago pag, `transaccion_contable` tc,contacto c
								WHERE pf.`pfi_fin_cod`=c.`con_cod` AND pag.`pag_plp_cod`=pp.`plp_cod` AND pag.`pag_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1
								AND pp.`plp_pfi_cod`=pf.`pfi_cod` AND pf.`pfi_pro_cod`=p.`pro_cod` AND p.pro_cod=$pro_cod  AND pp.plp_pfi_cod=$cod_financiador_actual
								GROUP BY p.pro_id ORDER BY p.pro_id";
													
							$montoalmacenadopago_individual	= $dby->getval("monto",$queryMontoFinanciamiento_individual);					
													
							$monto_financiador_total = $dby->getval ( "monto_financiamiento", "SELECT pf.`pfi_mon` AS monto_financiamiento FROM `proyecto_financiador` pf
													WHERE pf.`pfi_cod`=$cod_financiador_actual LIMIT 1" );
							
							$my_return .= "<tr>";
							
							$my_return .= "<td align='left'>TOTAL PAGOS CUMPLIDOS/FINANCIAMIENTO <strong>(" . $dbx->field ( 'con_nom' ) . ")</strong></td>";
							
							if ($monto_financiador_total > $montoalmacenadopago_individual) {
								$monto_financiador_total = number_format ( $monto_financiador_total, 2 );
								$montoalmacenadopago_individual = number_format ( $montoalmacenadopago_individual, 2 );
								$my_return .= "<td align='left'><font size=2 $valor>" . $montoalmacenadopago_individual . "/$monto_financiador_total</font></td>";
							} else {
								$monto_financiador_total = number_format ( $monto_financiador_total, 2 );
								$montoalmacenadopago_individual = number_format ( $montoalmacenadopago_individual, 2 );
								$my_return .= "<td align='left'><font size=2 color='#33CC00' $valor>" . $montoalmacenadopago_individual . "/$monto_financiador_total</font></td>";
							}
							
							$my_return .= "</tr>";
						
						}
					}
				}
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='left'>TOTAL PAGOS PLANIFICADOS/FINANCIAMIENTO ACTUAL</td>";
				
				$my_return .= "<td align='left'><font size=4 $valor>" . number_format ( $montoalmacenadopago, 2 ) . "/" . number_format ( $montofinanciado, 2 ) . "</font></td>";
				
				$my_return .= "</tr>";
			
			} else {
				
				$my_return .= "<tr><td>No se tienen financiamientos planificados para este Proyecto</td></tr>";
			
			}
			
			$my_return .= "</table>";
			
			$my_return .= "</br>";
		
		}
		//$objResponse->assign ( "divFinanciadores", "innerHTML", utf8_encode ( $my_return ) );
		
		
		
		
		
		
		
		
		
		
		
		
		//$my_return="";
		
		if (check_access_opc ( 129 ) == TRUE) {
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<tr>";

			
			
			$my_return .= "<th align='left' width='90%'>APORTES</th>";
			
			$my_return .= "<td>
				
				<input onClick=\"mostrarReporteFinanciero($pro_cod,".$_SESSION["usuario"]["usu_cod"].",0)\" align='right' class='my_button' type='button' value='Reporte de Aportes' />
				</td>";

			$my_return .= "</tr>";
			
			$my_return .= "</table>";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			$my_return .= "<th>Tipo</th>";
			
			$my_return .= "<th>Monto(\$)</th>";
			
			$my_return .= "<th>Observaciones</th>";
			
			if (check_access_opc ( 130 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			}
			
			$my_return .= "</tr>";
			
			$my_query = "SELECT pa.* FROM proyecto_aporte pa WHERE pa.`pyp_pro_cod`=$pro_cod";
			
			if ($dbx->query ( $my_query )) 

			{
				
				$n = 1;
				
				while ( $dbx->get () ) 

				{
					
					$cod_aporte = $dbx->field ( "pyp_cod" );
					
					$tipo_aporte = $dbx->field ( "pyp_apt_cod" );
					
					$monto_aporte = $dbx->field ( "pyp_mon" );
					
					$aporte_observacion = $dbx->field ( "pyp_obs" );
					
					
					if($tipo_aporte!='1')//Evitamos que sea DOTAL
					
					{
						$my_return .= "<tr id='pyp_cod'" . $cod_aporte . ">";
					
					
						$my_return .= "<td align='center'>" . $n . "</td>";
						
						switch ($tipo_aporte) {
							case '0' :
								$dotal_fdta = 'FDTA';
								break;
							case '1' :
								$dotal_fdta = 'DOTAL';
								break;
							default :
								$dotal_fdta = '';
								break;
						}
						
						$my_return .= "<td align='left'>$dotal_fdta</td>";
						
						$my_return .= "<td align='left'>" .getFormatoColumna( $monto_aporte , "dinero" ). "</td>";
						
						$my_return .= "<td align='left'>" . $aporte_observacion . "</td>";
						
						if (check_access_opc ( 130 ) == TRUE) 
	
						{
							
							$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el Aporte: " . $dotal_fdta ) . "\" onclick='xajax_edit_aporte_proy_estimado($cod_aporte,$pro_cod);'><img src='images/editar.gif' border='0' /></span>";
							
							$my_return .= "<td class='tdCenter'>$link_modificar</td>";
						
						}
						
						$my_return .= "</tr>";
					
						$n ++;
					}
				
				}
				
				$montoalmacenadoaporte = $dby->getval ( "suma", "SELECT SUM(pyp_mon) AS suma FROM proyecto_aporte WHERE pyp_pro_cod=$pro_cod" );
				
				$monto_aporte_proyecto = $dby->getval ( "pro_apo", "SELECT pro_apo FROM proyecto WHERE pro_cod=$pro_cod " );
				
				$montoalmacenadoaporte = round ( $montoalmacenadoaporte, 2 );
				
				$monto_aporte_proyecto = round ( $monto_aporte_proyecto, 2 );
				
				if ($monto_aporte_proyecto > $montoalmacenadoaporte) {
					
					$valor = "color='red'";
				
				} else {
					
					$valor = "color='green'";
				
				}
				
				$my_return .= "<tr>";
				
				$my_return .= "</tr>";
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='center'></td>";
				
				$my_return .= "<td align='center'></td>";
				
				$my_return .= "<td align='left'>TOTAL APORTES/COSTO APORTES</td>";
				
				$my_return .= "<td align='left'><font size=4 $valor>" . number_format ( $montoalmacenadoaporte, 2 ) . "/" . number_format ( $monto_aporte_proyecto, 2 ) . "</font></td>";
				
				$my_return .= "</tr>";
			
			} else {
				
				$my_return .= "<tr><td>No se tienen financiamientos planificados para este proyecto</td></tr>";
			
			}
			
			$my_return .= "</table>";
			
			$my_return .= "</br>";
		}
		if (check_access_opc ( 138 ) == TRUE) {
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='20' width='90%' >PLANIFICACION APORTES</th>";
			
			if (check_access_opc ( 135 ) == TRUE) {
				$my_return .= "<td align='right'><input onClick=\"xajax_edit_aporte_proyecto(0,$pro_cod,0);\" align='right' class='my_button' type='button' value='Agregar (+)' /></td>";
			}
			$my_return .= "</tr>";
			
			$my_return .= "</table>";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			$my_return .= "<th>Tipo</th>";
			
			$my_return .= "<th>Fecha</th>";
			
			$my_return .= "<th>Monto(\$)</th>";
			
			$my_return .= "<th>Estado</th>";
			
			$my_return .= "<th>Observaciones</th>";
			
			if (check_access_opc ( 140 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Pago</th>";
			
			}
			
			if (check_access_opc ( 136 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			}
			
			if (check_access_opc ( 137 ) == TRUE) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
			
			}
			
			$my_return .= "</tr>";
			
			$my_query = "SELECT planificacion_aporte.* FROM planificacion_aporte WHERE planificacion_aporte.pap_pro_cod=$pro_cod ORDER BY planificacion_aporte.pap_fec";
			
			if ($dbx->query ( $my_query )) 

			{
				
				$n = 1;
				
				while ( $dbx->get () ) 

				{
					
					$aporte_cod = $dbx->field ( "pap_cod" );
					
					$tipoaporte = getTipoAporteName ( $dbx->field ( "pap_tip" ) );
					
					$fecha = $dbx->field ( "pap_fec" );
					
					$estado = getEstadoAporte ( $dbx->field ( "pap_sta" ) );
					
					$monto = $dbx->field ( "pap_mon" );
					
					$observaciones = $dbx->field ( "pap_obs" );
					
					$my_return .= "<tr id='apo_cod_'" . $aporte_cod . ">";
					
					$my_return .= "<td align='center'>" . $n . "</td>";
					
					$my_return .= "<td align='left'>" . $tipoaporte . "</td>";
					
					$my_return .= "<td align='left'>" . formatoFechaBoliviano ( $fecha ) . "</td>";
					
					$my_return .= "<td align='left'>" . getAportesRealizados ( $aporte_cod, $monto ,$pro_cod) . "</td>";
					
					$my_return .= "<td align='left'>" . $estado . "</td>";
					
					$my_return .= "<td align='left'>" . $observaciones . "</td>";
					
					if (check_access_opc ( 140 ) == TRUE) 

					{
						
						$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Realizar el pago del Aporte a " . $tipoaporte ) . "\" onclick='xajax_edit_realizar_aporte_real($aporte_cod,$pro_cod);'><img src='images/desplegar.jpg' border='0' /></span>";
						
						$my_return .= "<td class='tdCenter'>$link_modificar</td>";
					
					}
					
					if (check_access_opc ( 136 ) == TRUE) 

					{
						
						$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el Aporte de: " . $tipoaporte ) . "\" onclick='xajax_edit_aporte_proyecto($aporte_cod,$pro_cod,$n);'><img src='images/editar.gif' border='0' /></span>";
						
						$my_return .= "<td class='tdCenter'>$link_modificar</td>";
					
					}
					
					if (check_access_opc ( 137 ) == TRUE) 

					{
						if (seborraPlanificacionAporte ( $aporte_cod )) {
							$link_eliminar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar el Aporte de: " . $tipoaporte ) . "\" onclick='xajax_conf_del_aporte_proyecto($aporte_cod,$pro_cod,$n);'><img src='images/eliminar.gif' border='0' /></span>";
						
							$my_return .= "<td class='tdCenter'>$link_eliminar</td>";
						} else {
							$link_eliminar = "<span class='my_href'><img src='images/eliminar_disable.gif' border='0' /></span>";
							
							$my_return .= "<td class='tdCenter'>$link_eliminar</td>";
						}
					}
					
					$my_return .= "</tr>";
					
					$n ++;
				
				}
				
				$montoalmacenadoaporte = $dby->getval ( "suma", "SELECT SUM(pap_mon) AS suma FROM planificacion_aporte WHERE pap_pro_cod=$pro_cod AND pap_sta=1 " );
				
				$aporteproyecto = $dby->getval ( "pro_apo", "SELECT pro_apo FROM proyecto WHERE pro_cod=$pro_cod " );
				
				$montoalmacenadoaporte = number_format ( $montoalmacenadoaporte, 2 );
				
				$montoalmacenadoaporte = str_replace ( ",", "", $montoalmacenadoaporte );
				
				$aporteproyecto = number_format ( $aporteproyecto, 2 );
				
				$aporteproyecto = str_replace ( ",", "", $aporteproyecto );
				
				if ($aporteproyecto > $montoalmacenadoaporte) {
					
					$valor = "color='red'";
				
				} else {
					
					$valor = "color='green'";
				
				}
				
				$montoalmacenadoaporte_fdta = $dby->getval ( "suma", "SELECT SUM(t.`tra_mon`) AS suma
FROM planificacion_aporte pa, transaccion_contable t,aporte a
WHERE
a.`apo_pap_cod`= pa.`pap_cod` AND a.`apo_tra_cod`=t.tra_cod
AND t.`tra_est`=1 AND
pa.pap_pro_cod=$pro_cod AND pa.pap_tip=0" );
				
//				$montoalmacenadoaporte_dotal = $dby->getval ( "suma", "SELECT SUM(pap_mon) AS suma FROM planificacion_aporte WHERE pap_pro_cod=$pro_cod AND pap_tip=1 AND pap_sta=1" );
				
				$monto_fdta = $dby->getval ( "pyp_mon", "SELECT pa.`pyp_mon` FROM proyecto_aporte  pa WHERE pa.`pyp_pro_cod`=$pro_cod AND pa.`pyp_apt_cod`=0" );
				
//				$monto_dotal = $dby->getval ( "pyp_mon", "SELECT pa.`pyp_mon` FROM proyecto_aporte  pa WHERE pa.`pyp_pro_cod`=$pro_cod AND pa.`pyp_apt_cod`=1" );
				
				$montoalmacenadoaporte_fdta = number_format ( $montoalmacenadoaporte_fdta, 2 );
//				$montoalmacenadoaporte_dotal = number_format ( $montoalmacenadoaporte_dotal, 2 );
				
				if ($montoalmacenadoaporte_fdta < $monto_fdta) {
					
					$valor_fdta = "color='red'";
				
				} else {
					
					$valor_fdta = "color='green'";
				
				}
//				if ($montoalmacenadoaporte_dotal < $monto_dotal) {
//					
//					$valor_dotal = "color='red'";
//				
//				} else {
//					
//					$valor_dotal = "color='green'";
//				
//				}
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='center'></td>";
				
				$my_return .= "<td align='center'></td>";
				
				$my_return .= "<td align='left'>TOTAL APORTES/FDTA</td>";
				
				$my_return .= "<td align='left'><font size=4 $valor_fdta>" . $montoalmacenadoaporte_fdta . "/" . number_format ( $monto_fdta, 2 ) . "</font></td>";
				
				$my_return .= "</tr>";
				

			
			} else {
				
				$my_return .= "<tr><td>No se tienen aportes planificados para este proyecto</td></tr>";
			
			}
			
			$my_return .= "</table>";
		}
	
	} else {
		
		$my_return .= "No se encontraron los datos de proyecto necesarios para cargar la parte de documentos";
	
	}
	
	//$objResponse->assign ( "divAportes", "innerHTML", utf8_encode ( $my_return ) );
	$objResponse->assign ( "divFinanciamiento", "innerHTML", utf8_encode ( $my_return ) );
	
	
	return $objResponse;

}

$xajax->registerFunction ( "conf_del_financiamiento_financiador" );

function conf_del_financiamiento_financiador($planif_pago_cod, $pro_cod, $finan_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	if (check_access_opc ( 134 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR Financiamientos!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		$name = $dbx->getval ( "con_nom", "SELECT con_nom FROM contacto WHERE con_cod=$finan_cod " );
		
		$fecha = $dbx->getval ( "plp_fec", "SELECT plp_fec FROM planificacion_pago WHERE plp_cod=$planif_pago_cod " );
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea Eliminar el Pago de $name en fecha: $fecha " . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_financiamiento_financiador($planif_pago_cod,$pro_cod,$finan_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "del_financiamiento_financiador" );

function del_financiamiento_financiador($plp_cod, $pro_cod, $finan_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	$tra_cods=array();	
	$pag_cods=array();	
	$financiador="Desconocido";
	$monto_financiador="ERROR";
	if($dbx->query("SELECT c.con_nom,pp.plp_mon,p.pag_tra_cod,p.pag_cod FROM pago p,transaccion_contable t,proyecto_financiador pf,planificacion_pago pp,contacto c WHERE p.pag_plp_cod=$plp_cod
	AND p.pag_tra_cod=t.tra_cod AND t.tra_est=0 AND p.pag_plp_cod=pp.plp_cod AND pp.plp_pfi_cod=pf.pfi_cod AND pf.pfi_fin_cod=c.con_cod"))
	{
		while ($dbx->get())
		{
			$tra_cods[]=$dbx->field("pag_tra_cod");
			$financiador=$dbx->field("con_nom");
			$monto_financiador=$dbx->field("plp_mon");
			$pag_cods[]=$dbx->field("pag_cod");
		}
	}
	foreach ($tra_cods as $index=>$valor)
	{
		$dbx->delete("transaccion_contable","tra_cod=$valor");
	}
	$dbx->delete("pago","pag_plp_cod=$plp_cod");
	
	if (! $dbx->delete ( "planificacion_pago", "plp_cod=$plp_cod" )) {
		
		$objResponse->alert ( "NO SE PUDO ELIMINAR EL Pago"  );
		logError("del_financiamiento_financiador","ERROR:PROYECTO014","NO SE PUDO ELIMINAR EL Pago",NULL,NULL,$dbx->str_error,$dbx->sql);
		
	
	} else {
		logOperacion("del_financiamiento_financiador","Se elimino el pago programado de ($financiador) de cantidad ($monto_financiador)",NULL,NULL);
		
		$objResponse->call ( "setTimeout('xajax_cargar_financiamiento(" . $pro_cod . ")', 10)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "edit_financiamiento_financiador" );

function edit_financiamiento_financiador($plp_cod, $pro_cod, $finan_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$msg = "";
	
	if ($plp_cod == 0) {
		
		if (check_access_opc ( 131 ) == FALSE) {
			
			$msg .= "\n No cuenta con los permisos suficientes para Insertar un nuevo financiamiento planificado";
		
		}
		
		$montoalmacenadoplanifpago = $dby->getval ( "suma", "SELECT SUM(planificacion_pago.plp_mon) AS suma FROM planificacion_pago,proyecto_financiador WHERE planificacion_pago.plp_pfi_cod=proyecto_financiador.pfi_cod AND proyecto_financiador.pfi_pro_cod=$pro_cod " );
		
		$montofinanciamientoalmacenado = $dby->getval ( "sum", "SELECT SUM(pfi_mon) AS sum FROM proyecto_financiador WHERE pfi_pro_cod=$pro_cod " );
		
		if (($montofinanciamientoalmacenado <= $montoalmacenadoplanifpago)) {
			
			$msg .= "\n No se puede crear un nuevo Pago debido a que ya se cubrio el monto de los financiadores, agregue mas financiadores.";
		
		}
	
	} else {
		
		if (check_access_opc ( 132 ) == FALSE) {
			
			$msg .= "\n No cuenta con los permisos necesarios para Editar un registro de la planificacion de financiamiento";
		
		}
	
	}
	
	$habilitado = "";
	
	if ($msg != "") {
		
		$objResponse->alert ( "Se tiene los siguientes problemas: " . $msg );
	
	} else {
		
		if ($dbx->get ( "SELECT planificacion_pago.* FROM planificacion_pago WHERE planificacion_pago.plp_cod=$plp_cod " ) && $plp_cod != 0) {
			
			$plp_pfi_cod = $dbx->field ( "plp_pfi_cod" );
			
			$finan_nom = $dby->getval ( "con_nom", "SELECT con_nom FROM contacto WHERE con_cod=$finan_cod " );
			
			$plp_fec = $dbx->field ( "plp_fec" );
			
			$plp_mon = number_format ( $dbx->field ( "plp_mon" ), 2 );
			
			$plp_mon = str_replace ( ",", "", $plp_mon );
			
			$plp_obs = $dbx->field ( "plp_obs" );
			
			$plp_est = $dbx->field ( "plp_est" );
			if ($plp_est == '1')
				$habilitado = " disabled=\"disabled\" ";
			
			$title = "EDITAR EL FINANCIAMIENTO DE $finan_nom";
		
		} else {
			
			$plp_mon = 0.00;
			
			$plp_obs = "";
			
			$plp_est = 0;
			
			$title = "NUEVO PAGO";
		
		}
		
		if (isset ( $plp_fec ) && $plp_fec != "") {
			
			$valoresPrimera = explode ( "-", $plp_fec );
			
			$fip_year = $valoresPrimera [0];
			
			$fip_month = $valoresPrimera [1];
			
			$fip_day = $valoresPrimera [2];
		
		} else {
			
			$fip_year = date ( "Y" );
			
			$fip_month = date ( "m" );
			
			$fip_day = date ( "d" );
		
		}
		
		$my_return = "";
		
		$my_return .= "<form  name=\"frm_planificacion_financiamiento\" id=\"frm_planificacion_financiamiento\" onSubmit=\"return false;\">";
		
		if ($plp_cod != 0) {
			
			$my_return .= "<input name='plp_cod' type='hidden' value='" . $plp_cod . "'>";
		
		}
		
		$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>$title</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2' align='right'>";
		
		if ($plp_est == '0') 

		{
			
			$my_return .= "<a href='#' onClick=\"my_submit('save_financiamiento_financiador','frm_planificacion_financiamiento');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		}
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Financiador</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$mi_sql = "SELECT proyecto_financiador.pfi_cod,proyecto_financiador.pfi_mon,contacto.con_cod,contacto.con_nom
					FROM proyecto_financiador,contacto,tipo_financiador WHERE proyecto_financiador.pfi_pro_cod=$pro_cod
					AND proyecto_financiador.pfi_fin_cod=contacto.con_cod AND contacto.con_fin=1
					
					AND tipo_financiador.`controlable`=1 ORDER BY contacto.con_nom ASC";
		
		if ($dbx->query ( $mi_sql )) 

		{
			
			$my_return .= "\n<select $habilitado name='plp_pfi_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Financiador" ) . "\">\n";
			
			while ( $dbx->get () ) 

			{
				
				$montoalmacenadoplanifpago = $dby->getval ( "suma", "SELECT SUM(plp_mon) AS suma FROM planificacion_pago WHERE plp_pfi_cod=" . $dbx->field ( "pfi_cod" ) . " " );
				
				$montofinanciamiento = $dbx->field ( "pfi_mon" );
				
				if (($montofinanciamiento > $montoalmacenadoplanifpago) || $plp_cod != 0) {
					
					$selected = "";
					
					if (isset ( $plp_pfi_cod ) && $plp_pfi_cod == $dbx->field ( "pfi_cod" ))
						$selected = "selected='selected'";
					
					$my_return .= "<option " . $selected . " value='" . $dbx->field ( "pfi_cod" ) . "'>" . $dbx->field ( "con_nom" ) . "</option>\n";
				} else
					$my_return .= "<option " . $selected . " value='" . $dbx->field ( "pfi_cod" ) . "'>" . $dbx->field ( "con_nom" ) . "</option>\n";
			/**En este sector no reconocia nuevo financiamiento asi que se coloco un else**/
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
			
			$my_return .= "&nbsp;<b style='color:#F00'>Sin Financiadores</b>";
		
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Fecha</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<select $habilitado name=\"fip_day\" title='mbox'>";
		
		for($i = 1; $i <= 31; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fip_day ) && intval ( $fip_day ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select $habilitado name=\"fip_month\" title='mbox'>";
		
		for($i = 1; $i <= 12; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fip_month ) && intval ( $fip_month ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select $habilitado name=\"fip_year\" title='mbox'>";
		
		for($i = date ( "Y" ) - 2; $i <= date ( "Y" ) + 10; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fip_year ) && intval ( $fip_year ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Estado</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "\n<select name='plp_est' title='mbox' disabled='disabled' onChange=\"javascript:if(this.value==1)alert('OJO esta cambiando a un estado en el cual se AFIRMA que se cumplio con este pago. VERIFIQUE ESE DATO.');\"  onMouseOver=\"" . get_my_tiptext ( "Seleccione el Estado del Aporte" ) . "\">\n";
		
		$m_tie2 = array ("1" => "Cumplido", "0" => "No cumplido" );
		foreach ( $m_tie2 as $indice => $contenido ) {
			
			$selected = "";
			
			if (isset ( $plp_est ) && intval ( $plp_est ) == $indice)
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
		
		}
		
		$my_return .= "</select>\n";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Monto</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input $habilitado name='plp_mon' value='$plp_mon' onKeyPress='return vDecimal(event);' value=0 style='width:100px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Monto de Financiamiento A pagarse en la fecha" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Observaciones:</strong></td>";
		
		$my_return .= "<td align='left'><strong></strong>";
		
		$my_return .= "<textarea $habilitado rows=\"3\" name='plp_obs' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese las Observaciones del Financiamiento" ) . "\">$plp_obs</textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		//$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		//$objResponse->call ( "sm('mbox',700,220)" );
		
		getDialogShowGRALComun($objResponse,"box",$my_return,"NUEVO PAGO",700);
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_financiamiento_financiador" );

function save_financiamiento_financiador($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$pro_cod = $data ["pro_cod"];
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$mensaje = "";
	
	$flag = false;
	
	$msg_error = "";
	
	$fechainicioproyecto = $dbx->getval ( "pro_fei", "SELECT pro_fei FROM proyecto WHERE pro_cod=$pro_cod " );
	
	if (isset ( $fechainicioproyecto ) && $fechainicioproyecto != "" && $fechainicioproyecto != "0000-00-00") {
		
		$fechafindelproyecto = $dbx->getval ( "pro_fef", "SELECT pro_fef FROM proyecto WHERE pro_cod=$pro_cod " );
		
		$flag = true;
	
	} else {
		
		$flag = false;
	
	}
	
	if ($data ["fip_month"] == "" || $data ["fip_day"] == "") 

	{
		
		$mensaje .= "- Porfavor ingrese La fecha de desembolso esperado!\n";
	
	}
	
	if (! checkdate ( $data ["fip_month"], $data ["fip_day"], $data ["fip_year"] )) 

	{
		
		$data ["fip_day"] = get_max_dia_mes ( $data ["fip_month"], $data ["fip_year"] );
	
	}
	
	if ($flag) {
		
		$fechaingresada = $data ["fip_year"] . "-" . $data ["fip_month"] . "-" . $data ["fip_day"];
		
		$calculador = new clsWorkDays ( );
		
		$nrodiasingresoinicio = $calculador->days_diff ( $fechaingresada, $fechainicioproyecto );
		
		$nrodiasingresofin = $calculador->days_diff ( $fechafindelproyecto, $fechaingresada );
		
		if ($nrodiasingresoinicio > 0) {
			
			$mensaje .= "- La fecha ingresada no puede ser anterior al inicio del proyecto!\n";
		
		}
		
		if ($nrodiasingresofin > 0) {
			
			$mensaje .= "- La fecha ingresada no puede ser posterior a la fecha de finalizacion del proyecto!\n";
		
		}
	
	}
	
	if (! isset ( $data ["plp_mon"] ) || $data ["plp_mon"] == "0" || strlen ( $data ["plp_mon"] ) < 1) {
		
		$mensaje .= "Porfavor ingrese un monto para el financiemiento \n";
	
	} else {
		
		if (! isset ( $data ["plp_cod"] )) {
			
			$pfi_cod = $data ["plp_pfi_cod"];
			
			$montoentrante = $data ["plp_mon"];
			
			$montoalmacenadoplanifpago = $dbx->getval ( "suma", "SELECT SUM(plp_mon) AS suma FROM planificacion_pago WHERE plp_pfi_cod=$pfi_cod AND plp_sta=1 " );
			
			$montofinanciamiento = $dbx->getval ( "pfi_mon", "SELECT pfi_mon FROM proyecto_financiador WHERE pfi_cod=$pfi_cod " );
			
			$totalingreso = $montoentrante + $montoalmacenadoplanifpago;
		
		/*********Este if no permite ingresar mas capital que el financiamiento original*******
		 * if($totalingreso > $montofinanciamiento){

					$mensaje.="El monto ingresado excede Monto del financiamiento del Financiador \n";

		 */
		
		} else {
			
			$pfi_cod = $data ["plp_pfi_cod"];
			
			$montoentrante = $data ["plp_mon"];
			
			$montoanterior = $dbx->getval ( "plp_mon", "SELECT plp_mon FROM planificacion_pago WHERE plp_cod=" . $data ["plp_cod"] . " " );
			
			$montoalmacenadoplanifpago = $dbx->getval ( "suma", "SELECT SUM(plp_mon) AS suma FROM planificacion_pago WHERE plp_pfi_cod=$pfi_cod AND plp_sta=1 " );
			
			$montofinanciamiento = $dbx->getval ( "pfi_mon", "SELECT pfi_mon FROM proyecto_financiador WHERE pfi_cod=$pfi_cod " );
			
			$totalingreso = $montoentrante + $montoalmacenadoplanifpago - $montoanterior;
			
			if ($totalingreso > $montofinanciamiento) {
				
				$mensaje .= "El monto ingresado excede Monto del financiamiento del Financiador \n";
			
			}
		
		}
	
	}
	
	if ($data ["plp_obs"] == "") {
		
		$mensaje .= "Porfavor ingrese alguna observacion o comentario al Pago \n";
	
	}
	
	if ($mensaje != "") {
		
		$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
	
	} else {
		
		if (isset ( $data ["plp_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		if ($dbx->get ( "SELECT pfi_mon FROM proyecto_financiador WHERE pfi_cod=" . $data ["plp_pfi_cod"] . " " )) {
			
			switch ($type) {
				
				case "new" :
					
					$data ["plp_fec"] = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
					
					$dbx->insert ( "planificacion_pago" );
					
					foreach ( $data as $index => $value ) 

					{
						
						$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->insert ()) 

					{
						
						$msg_error .= "No se pudo guardar la Planificacion de Pago " . $dbx->insert ();
					
					} else {
						
						actualizarPorcentajeFinanciamiento ( $pro_cod, $objResponse );
						actualizarPorcentajeFinancAportes ( $pro_cod, $objResponse );
					
					}
					
					break;
				
				case "edit" :
					
					$data ["plp_fec"] = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
					
					unset ( $data ["fip_year"] );
					
					unset ( $data ["fip_month"] );
					
					unset ( $data ["fip_day"] );
					
					$dby->update ( "planificacion_pago", "plp_cod=" . $data ["plp_cod"] );
					
					foreach ( $data as $index => $value ) 

					{
						
						$dby->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dby->update ()) {
						
						$msg_error .= "Error al intentar modificar el Aporte ";
					
					} else {
						actualizarPorcentajeFinanciamiento ( $pro_cod, $objResponse );
						actualizarPorcentajeFinancAportes ( $pro_cod, $objResponse );
					
					}
					
					break;
			
			}
		
		} else {
			
			$msg_error .= "Error con el cod de Proyecto Financiador\n";
		
		}
		
		if ($msg_error == "") {
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_cargar_financiamiento(" . $pro_cod . ")', 10)" );
		
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $msg_error ) );
		
		}
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "conf_del_financiamiento_proyecto" );

function conf_del_financiamiento_proyecto($pfi_cod, $pro_cod, $nro) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 128 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR Financiadores!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea Eliminar el financiamiento Nro: $nro" . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_financiemiento_proyecto($pfi_cod,$pro_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "del_aporte_proyecto" );

function del_aporte_proyecto($pap_cod, $pro_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$pap_mon=$dbx->getval("pap_mon","SELECT pap_mon FROM planificacion_aporte WHERE pap_cod=$pap_cod");
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (check_access_opc ( 137 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR un Aporte Planificado!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\"$msg\")', 10)" );
	
	} else {
		$tra_cods=array();
		if($dbx->query("SELECT t.tra_cod FROM transaccion_contable t,aporte a WHERE  a.apo_tra_cod=t.tra_cod AND a.apo_pap_cod=$pap_cod AND t.tra_est=0"))
		{
			while ($dbx->get())
			{
				$tra_cods[]=$dbx->field("tra_cod");
			}
		}
		foreach ($tra_cods as $index=>$valor)
			$dbx->delete("transaccion_contable","tra_cod=$valor");
			
		$dbx->delete("aporte","apo_pap_cod=$pap_cod");
			if (! $dbx->delete ( "planificacion_aporte", "pap_cod=" . $pap_cod )) {
				
				$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL APORTE" ) );
				
				logError("del_aporte_proyecto","ERROR:PROYECTO024","NO SE PUDO ELIMINAR EL APORTE",NULL,NULL,$dbx->str_error,$dbx->sql);
			
			} else {
				logOperacion("del_aporte_proyecto","SE ELIMINNO UN APORTE del proyecto pro_cod=$pro_cod con monto de ($pap_mon)",NULL);
				
				$objResponse->call ( "setTimeout('xajax_cargar_financiamiento(" . $pro_cod . ")', 10)" );
			
			}
		
	
	}
	
	return $objResponse;

}

//------------------------------------BORRAR CADENA-----------------------------------------------------------
$xajax->registerFunction ( "conf_del_cadena_proyecto" );

function conf_del_cadena_proyecto($pro_cod, $pca_cod, $pro_pgr_cod, $nro, $cadena_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 111 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR Cadenas!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea Eliminar el demandante Nro: $nro" . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_cadena_proyecto($pro_cod,$pca_cod,$pro_pgr_cod,$nro,$cadena_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "del_cadena_proyecto" );

function del_cadena_proyecto($pro_cod, $pca_cod, $pro_pgr_cod, $nro, $cadena_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (check_access_opc ( 111 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR una Cadena!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} else {
		
		if (! $dbx->delete ( "proyecto_cadena", "pca_cod=" . $pca_cod )) {
			
			$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR LA CADENA: " ) . $nro );
			
			$objResponse->alert ( $dbx->str_error );
		
		} else {
			
			$objResponse->call ( "setTimeout('xajax_cargar_proyecto_cadenas(" . $pro_cod . ")', 10)" );
		
		}
	
	}
	
	return $objResponse;

}

//------------------------------------DEMANDANTE-----------------------------------------------------------
$xajax->registerFunction ( "conf_del_demandante_proyecto" );

function conf_del_demandante_proyecto($pde_cod, $pro_cod, $nro) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 117 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR Demandantes!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea Eliminar el demandante Nro: $nro" . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_demandante_proyecto($pde_cod,$pro_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "del_demandante_proyecto" );

function del_demandante_proyecto($pde_cod, $pro_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (check_access_opc ( 117 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR un Demandante!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} else {
		
		if (! $dbx->delete ( "proyecto_demandante", "pde_cod=" . $pde_cod )) {
			
			$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR AL DEMANDANTE: " ) . $pde_cod );
			
			$objResponse->alert ( $dbx->str_error );
		
		} else {
			
			$objResponse->call ( "setTimeout('xajax_cargar_proyecto_ofer_dem(" . $pro_cod . ")', 10)" );
		
		}
	
	}
	
	return $objResponse;

}

//------------------------------------OFERENTE-----------------------------
$xajax->registerFunction ( "conf_del_oferente_proyecto" );

function conf_del_oferente_proyecto($ofer_cod, $pro_cod, $nro) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 114 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR Oferentes!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea Eliminar el oferente Nro: $nro" . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_oferente_proyecto($ofer_cod,$pro_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "del_oferente_proyecto" );

function del_oferente_proyecto($ofer_cod, $pro_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (check_access_opc ( 114 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR un Oferente!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} else {
		$data = array ('pro_ofe_cod' => "NULL" );
		
		$dbx->update ( "proyecto", "pro_cod=" . $pro_cod );
		
		foreach ( $data as $index => $value ) 

		{
			
			$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
		}
		
		if (! $dbx->update ()) {
			$msg_error = "NO SE PUDO ELIMINAR EL OFERENTE";
		} else {
			
			$objResponse->call ( "setTimeout('xajax_cargar_proyecto_ofer_dem(" . $pro_cod . ")', 10)" );
		
		}
	
	}
	
	return $objResponse;

}
/*---------------------------------------------------------------------------------------------------------*/
$xajax->registerFunction ( "del_financiemiento_proyecto" );

function del_financiemiento_proyecto($pfi_cod, $pro_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (check_access_opc ( 128 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR un Financiador!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} else {
		
		if (! $dbx->delete ( "proyecto_financiador", "pfi_cod=" . $pfi_cod )) {
			
			$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL APORTE: " ) . $pap_cod );
			
			$objResponse->alert ( $dbx->str_error );
		
		} else {
			
			$objResponse->call ( "setTimeout('xajax_cargar_financiamiento(" . $pro_cod . ")', 10)" );
		
		}
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "conf_del_aporte_proyecto" );

function conf_del_aporte_proyecto($pap_cod, $pro_cod, $nro) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 137 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR Financiamientos!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea Eliminar el Aporte Nro: $nro" . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_aporte_proyecto($pap_cod,$pro_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "edit_aporte_proyecto" );

function edit_aporte_proyecto($apor_cod, $pro_cod, $number) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	$montoalmacenadoaportes = $dbx->getval ( "suma", "SELECT SUM(pap_mon) AS suma FROM planificacion_aporte WHERE pap_pro_cod=$pro_cod " );
	
	$aportedelproyecto = $dbx->getval ( "pro_apo", "SELECT pro_apo FROM proyecto WHERE pro_cod=$pro_cod " );
	
	if (isset ( $apor_cod ) && $apor_cod > 0) {
		if (check_access_opc ( 136 ) == FALSE) 

		{
			$msg = "No tiene los permisos suficientes para EDITAR aportes del proyecto!";
		}
	} else {
		if (check_access_opc ( 135 ) == FALSE) 

		{
			
			$msg = "No tiene los permisos suficientes para Agregar aportes al proyecto!";
		}
	}
	
	if (isset ( $msg )) {
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	} else {
		
		if ($dbx->get ( "SELECT planificacion_aporte.* FROM planificacion_aporte WHERE planificacion_aporte.pap_cod=$apor_cod " ) && $apor_cod != 0) {
			
			$pap_tip = $dbx->field ( "pap_tip" );
			
			$pap_fec = $dbx->field ( "pap_fec" );
			
			$pap_mon = number_format ( $dbx->field ( "pap_mon" ), 2 );
			
			$pap_mon = str_replace ( ",", "", $pap_mon );
			
			$pap_obs = $dbx->field ( "pap_obs" );
			
			$pap_sta = $dbx->field ( "pap_sta" );
			
			$title = "EDITAR EL APORTE Nro $number";
		
		} else {
			
			$pap_tip = 0;
			
			$pap_mon = 0.00;
			
			$pap_obs = "";
			
			$pap_sta = 0;
			
			$title = "NUEVO APORTE";
		
		}
		
		if (isset ( $pap_fec ) && $pap_fec != "") {
			
			$valoresPrimera = explode ( "-", $pap_fec );
			
			$fip_year = $valoresPrimera [0];
			
			$fip_month = $valoresPrimera [1];
			
			$fip_day = $valoresPrimera [2];
		
		} else {
			
			$fip_year = date ( "Y" );
			
			$fip_month = date ( "m" );
			
			$fip_day = date ( "d" );
		
		}
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_proyecto_aporte\" id=\"frm_proyecto_aporte\" onSubmit=\"return false;\">";
		
		if ($apor_cod != 0) {
			
			$my_return .= "<input name='pap_cod' type='hidden' value='" . $apor_cod . "'>";
		
		}
		
		$my_return .= "<input name='pap_pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>$title</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2' align='right'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_aporte_proyecto','frm_proyecto_aporte');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Tipo Aporte</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "\n<select name='pap_tip' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Tipo de Aporte" ) . "\">\n";
		
		$m_tie = array ("0" => "FDTA");//, "1" => "Dotal" );
		
		foreach ( $m_tie as $indice => $contenido ) {
			
			$selected = "";
			
			if (isset ( $pap_tip ) && intval ( $pap_tip ) == $indice)
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
		
		}
		
		$my_return .= "</select>\n";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Fecha Desembolso</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<select name=\"fip_day\" title='mbox'>";
		
		for($i = 1; $i <= 31; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fip_day ) && intval ( $fip_day ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"fip_month\" title='mbox'>";
		
		for($i = 1; $i <= 12; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fip_month ) && intval ( $fip_month ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"fip_year\" title='mbox'>";
		
		for($i = date ( "Y" ) - 2; $i <= date ( "Y" ) + 10; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fip_year ) && intval ( $fip_year ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Estado</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "\n<select name='pap_sta'  disabled='disabled' onChange=\"javascript:if(this.value==1)alert('OJO esta cambiando a un estado en el cual se AFIRMA que se cumplio con este pago. VERIFIQUE ESE DATO.');\" title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Estado del Aporte" ) . "\">\n";
		
		$m_tie2 = array ("0" => "No cumplido", "1" => "Cumplido" );
		
		foreach ( $m_tie2 as $indice => $contenido ) {
			
			$selected = "";
			
			if (isset ( $pap_sta ) && intval ( $pap_sta ) == $indice)
				$selected = "selected='selected'";
			$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
		
		}
		
		$my_return .= "</select>\n";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Monto</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='pap_mon' value='$pap_mon' onKeyPress='return vDecimal(event);' value=0 style='width:100px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Monto de Financiamiento" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Observaciones:</strong></td>";
		
		$my_return .= "<td align='left'><strong></strong>";
		
		$my_return .= "<textarea rows=\"3\" name='pap_obs' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese las Observaciones del aporte" ) . "\">$pap_obs</textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		//$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		//$objResponse->call ( "sm('mbox',350,220)" );
		
		getDialogShowGRALComun($objResponse,"box",$my_return,"NUEVO APORTE",500);
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "edit_aporte_proy_estimado" );

function edit_aporte_proy_estimado($pyp_cod, $pro_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	$dby = new MySQL ( );
	
	$montoalmacenadoaporte = $dby->getval ( "suma", "SELECT SUM(pyp_mon) AS suma FROM proyecto_aporte WHERE pyp_pro_cod=$pro_cod" );
	
	$monto_aporte_proyecto = $dby->getval ( "pro_apo", "SELECT pro_apo FROM proyecto WHERE pro_cod=$pro_cod " );
	
	$montoalmacenadoaporte = round ( $montoalmacenadoaporte, 2 );
	
	$monto_aporte_proyecto = round ( $monto_aporte_proyecto, 2 );
	
	if (check_access_opc ( 130 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para EDITAR Aportes del proyecto!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		if ($dbx->get ( "SELECT pa.* FROM proyecto_aporte pa WHERE pa.`pyp_pro_cod`=$pro_cod AND pa.`pyp_cod`=$pyp_cod " ) && $pyp_cod != 0) {
			
			$pyp_apt = $dbx->field ( "pyp_apt_cod" );
			
			$pyp_mon =  $dbx->field ( "pyp_mon" );
			
			$pyp_obs = $dbx->field ( "pyp_obs" );
			
			$title = "EDITAR EL APORTE";
		
		} else {
			
			$pyp_apt = 0;
			
			$pyp_mon = 0.00;
			
			$pyp_obs = "";
			
			$title = "NUEVO APORTE";
		}
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_proyecto_aporte_tipo\" id=\"frm_proyecto_aporte_tipo\" onSubmit=\"return false;\">";
		
		if ($pyp_cod != 0) {
			
			$my_return .= "<input name='pyp_cod' type='hidden' value='" . $pyp_cod . "'>";
		
		}
		$my_return .= "<input name='pyp_pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>$title</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2' align='right'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_aporte_proyecto_tipo','frm_proyecto_aporte_tipo');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Tipo Aporte</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		switch ($pyp_apt) {
			case "0" :
				$my_return .= "FDTA";
				break;
			case "1" :
				$my_return .= "DOTAL";
				break;
			default :
				$my_return .= "NO se pudo obtener el tipo de aporte";
				break;
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Monto</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='pyp_mon' value='$pyp_mon' onKeyPress='return vDecimal(event);' value=0 style='width:100px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Monto del Aporte" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Observaciones:</strong></td>";
		
		$my_return .= "<td align='left'><strong></strong>";
		
		$my_return .= "<textarea rows=\"3\" name='pyp_obs' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese las Observaciones del aporte" ) . "\">$pyp_obs</textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		$my_return .= "</form>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',350,220)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_aporte_proyecto" );

function save_aporte_proyecto($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$pro_cod = $data ["pap_pro_cod"];
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$mensaje = "";
	
	$flag = false;
	
	$msg_error = "";
	
	$fechainicioproyecto = $dbx->getval ( "pro_fei", "SELECT pro_fei FROM proyecto WHERE pro_cod=$pro_cod " );
	
	if (isset ( $fechainicioproyecto ) && $fechainicioproyecto != "" && $fechainicioproyecto != "0000-00-00") {
		
		$fechafindelproyecto = $dbx->getval ( "pro_fef", "SELECT pro_fef FROM proyecto WHERE pro_cod=$pro_cod " );
		
		$flag = true;
	
	} else {
		
		$flag = false;
	
	}
	
	if ($data ["fip_month"] == "" || $data ["fip_day"] == "") 

	{
		
		$mensaje .= "- Porfavor ingrese La fecha de desembolso esperado!\n";
	
	}
	
	if (! checkdate ( $data ["fip_month"], $data ["fip_day"], $data ["fip_year"] )) 

	{
		
		$data ["fip_day"] = get_max_dia_mes ( $data ["fip_month"], $data ["fip_year"] );
	
	}
	
	if ($flag) {
		
		$fechaingresada = $data ["fip_year"] . "-" . $data ["fip_month"] . "-" . $data ["fip_day"];
		
		$calculador = new clsWorkDays ( );
		
		$nrodiasingresoinicio = $calculador->days_diff ( $fechaingresada, $fechainicioproyecto );
		
		$nrodiasingresofin = $calculador->days_diff ( $fechafindelproyecto, $fechaingresada );
		
		if ($nrodiasingresoinicio > 0) {
			
			$mensaje .= "- La fecha ingresada no puede ser anterior al inicio del proyecto!\n";
		
		}
		
		if ($nrodiasingresofin > 0) {
			
			$mensaje .= "- La fecha ingresada no puede ser posterior a la fecha de finalizacion del proyecto!\n";
		
		}
	
	}
	
	if ($data ["pap_mon"] == "0") {
		
		$mensaje .= "Porfavor ingrese un monto para el Aporte \n";
	
	} else {
		
		if (! isset ( $data ["pap_cod"] )) {
			
			$montoentrante = $data ["pap_mon"];
			
			$montoalmacenadoaportes = $dbx->getval ( "suma", "SELECT SUM(pap_mon) AS suma FROM planificacion_aporte WHERE pap_pro_cod=$pro_cod " );
			
			$aportedelproyecto = $dbx->getval ( "pro_apo", "SELECT pro_apo FROM proyecto WHERE pro_cod=$pro_cod " );
			
			$totalingreso = $montoentrante + $montoalmacenadoaportes;
			if (round($totalingreso,2) > round($aportedelproyecto,2)){
				
				$mensaje .= "El monto ingresado excede al presupuestado 2\n";
			
			}
		
		} else {
			
			$montoentrante = $data ["pap_mon"];
			
			$montoanterior = $dbx->getval ( "pap_mon", "SELECT pap_mon FROM planificacion_aporte WHERE pap_cod=" . $data ["pap_cod"] );
			
			$montoalmacenadoaportes = $dbx->getval ( "suma", "SELECT SUM(pap_mon) AS suma FROM planificacion_aporte WHERE pap_pro_cod=$pro_cod " );
			
			$aportedelproyecto = $dbx->getval ( "pro_apo", "SELECT pro_apo FROM proyecto WHERE pro_cod=$pro_cod " );
			
			$totalingreso = $montoentrante + $montoalmacenadoaportes - $montoanterior;
			
			if (round($totalingreso,2) > round($aportedelproyecto,2)) {
				
				$mensaje .= "El monto ingresado excede al presupuestado\n";
			
			}
		
		}
	
	}
	
	if ($data ["pap_obs"] == "") {
		
		$mensaje .= "Porfavor ingrese alguna observacion o comentario al Aporte \n";
	
	}
	
	if ($mensaje != "") {
		
		$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
	
	} else {
		
		if (isset ( $data ["pap_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		if ($dbx->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=" . $data ["pap_pro_cod"] . " " )) {
			
			switch ($type) {
				
				case "new" :
					
					$data ["pap_fec"] = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
					
					$dbx->insert ( "planificacion_aporte" );
					
					foreach ( $data as $index => $value ) 

					{
						
						$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->insert ()) 

					{
						
						$msg_error .= "No se pudo guardar el Aporte.";
						
						logError("save_aporte_proyecto","ERROR:PROYECTO015",$msg_error,NULL,NULL,$dbx->str_error,$dbx->sql);
					
					} else {
					
					}
					
					break;
				
				case "edit" :
					
					$data ["pap_fec"] = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
					
					unset ( $data ["fip_year"] );
					
					unset ( $data ["fip_month"] );
					
					unset ( $data ["fip_day"] );
					
					$dby->update ( "planificacion_aporte", "pap_cod=" . $data ["pap_cod"] );
					
					foreach ( $data as $index => $value ) 

					{
						
						$dby->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dby->update ()) {
						
						$msg_error .= "Error al intentar modificar el Aporte ";
						logError("save_aporte_proyecto","ERROR:PROYECTO016",$msg_error,NULL,NULL,$dby->str_error,$dby->sql);
					
					} else {
					
					}
					
					break;
			
			}
		
		} else {
			
			$msg_error .= "Error con el cod de proyecto\n";
		
		}
		
		if ($msg_error == "") {
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_cargar_financiamiento(" . $pro_cod . ")', 10)" );
		
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $msg_error ) );
		
		}
	
	}
	
	return $objResponse;

}

/*********************EDITAR APORTE**********************/

$xajax->registerFunction ( "save_aporte_proyecto_tipo" );

function save_aporte_proyecto_tipo($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$pro_cod = $data ["pyp_pro_cod"];
	$pyp_apt_cod = $data ["pyp_pro_cod"];
	$pyp_cod = $data ["pyp_cod"];
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$mensaje = "";
	
	$flag = false;
	
	$msg_error = "";
	
	if ($data ["pyp_mon"] == "0") {
		
		$mensaje .= "Porfavor ingrese un monto para el Aporte \n";
	
	} else {
		
		if (isset ( $data ["pyp_cod"] )) {
			
			$montoentrante = $data ["pyp_mon"];
			
			if ($pyp_apt_cod)
				
				$montoaaportes = $dbx->getval ( "monto", "SELECT pa.`pyp_mon` FROM proyecto_aporte  pa WHERE pa.`pyp_pro_cod`=$pro_cod AND pa.`pyp_cod`=$pyp_cod" );
			
			$aportedelproyecto = $dbx->getval ( "pro_apo", "SELECT pro_apo FROM proyecto WHERE pro_cod=$pro_cod " );
			
			$totalingreso = $montoentrante + $montoaaportes;
			
			if ($totalingreso > $aportedelproyecto) {
				
				$mensaje .= "El monto ingresado excede al monto estimado de aporte\n";
			
			}
		
		}
	
	}
	
	if ($data ["pyp_obs"] == "") {
		
		$mensaje .= "Porfavor ingrese alguna observacion o comentario al Aporte \n";
	
	}
	
	if ($mensaje != "") {
		
		$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
	
	} else {
		
		if (isset ( $data ["pyp_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		if ($dbx->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=" . $data ["pyp_pro_cod"] . " " )) {
			
			switch ($type) {
				
				case "new" :
					
					$dbx->insert ( "proyecto_aporte" );
					
					foreach ( $data as $index => $value ) 

					{
						
						$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->insert ()) 

					{
						
						$msg_error = "No se pudo guardar el Aporte " . $dbx->insert ();
						logError("save_aporte_proyecto_tipo","ERROR:PROYECTO017",$msg_error,NULL,NULL,$dbx->str_error,$dbx->sql);
					
					} else {
					
					}
					
					break;
				
				case "edit" :
					
					$dby->update ( "proyecto_aporte", "pyp_cod=$pyp_cod" );
					
					foreach ( $data as $index => $value ) 

					{
						
						$dby->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dby->update ()) {
						
						$msg_error = "Error al intentar modificar el Aporte ";
						logError("save_aporte_proyecto_tipo","ERROR:PROYECTO018",$msg_error,NULL,NULL,$dbx->str_error,$dbx->sql);
					
					} else {
					
					}
					
					break;
			
			}
		
		} else {
			
			$msg_error .= "Error con el cod de proyecto\n";
		
		}
		
		if ($msg_error == "") {
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_cargar_financiamiento(" . $pro_cod . ")', 10)" );
		
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $msg_error ) );
		
		}
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_financimiento_proyecto" );

function save_financimiento_proyecto($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$pro_cod = $data ["pfi_pro_cod"];
	
	$dbx = new MySql ( );
	
	$mensaje = "";
	
	$msg_error = "";
	
	
	
	$_pfi_fin_cod = $data ["pfi_fin_cod"];
	
	if ($data ["pfi_mon"] == "0") {
		
		$mensaje .= "Porfavor ingrese un monto para el financiemiento \n";
	
	} else {
		
		if (! isset ( $data ["pfi_cod"] )) {
			
			$montoentrante = $data ["pfi_mon"];
			
			$montoalmacenadofinanciamiento = $dbx->getval ( "suma", "SELECT SUM(pfi_mon) AS suma FROM proyecto_financiador WHERE pfi_pro_cod=$pro_cod " );
			
			$costodelproyecto = $dbx->getval ( "pro_cos", "SELECT pro_cos FROM proyecto WHERE pro_cod=$pro_cod " );
			
			$totalingreso = $montoentrante + $montoalmacenadofinanciamiento;
			
			if ($totalingreso > $costodelproyecto) {
				
				$mensaje .= "El monto ingresado excede el costo del proyecto \n";
			
			}
		
		} else {
			
			$montoentrante = $data ["pfi_mon"];
			
			$montoanterior = $dbx->getval ( "pfi_mon", "SELECT pfi_mon FROM proyecto_financiador WHERE pfi_cod=" . $data ["pfi_cod"] );
			
			$montoalmacenadofinanciamiento = $dbx->getval ( "suma", "SELECT SUM(pfi_mon) AS suma FROM proyecto_financiador WHERE pfi_pro_cod=$pro_cod " );
			
			$costodelproyecto = $dbx->getval ( "pro_cos", "SELECT pro_cos FROM proyecto WHERE pro_cod=$pro_cod " );
			
			$totalingreso = $montoentrante + $montoalmacenadofinanciamiento - $montoanterior;
			
			if ($totalingreso > $costodelproyecto) {
				
				$mensaje .= "El monto ingresado excede al presupuestado \n";
			
			}
		
		}
	
	}
	
	if ($data ["pfi_obs"] == "") {
		
		$mensaje .= "Porfavor ingrese alguna observacion o comentario al financiamiento \n";
	
	}
	
	if ($mensaje != "") {
		
		$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
	
	} else {
		
		if (isset ( $data ["pfi_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		if ($dbx->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=" . $data ["pfi_pro_cod"] . " " )) {
			
			switch ($type) {
				
				case "new" :
					
					$dbx->insert ( "proyecto_financiador" );
					
					foreach ( $data as $index => $value ) 

					{
						
						$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->insert ()) {
						
						$msg_error .= "- No se pudo guardar el financiamiento\n";
						if (! isset ( $data ['pfi_fti_cod'] ))
							$msg_error .= "- No se seleeciono el típo de recurso.\n";
						if (! isset ( $data ['pfi_tfi_cod'] ))
							$msg_error .= "- No se seleeciono el típo de financiamiento.\n";
					
					} else {
					
					}
					
					break;
				
				case "edit" :
					
					$dbx->update ( "proyecto_financiador", "pfi_cod=" . $data ["pfi_cod"] );
					
					foreach ( $data as $index => $value ) 

					{
						
						$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->update ()) {
						
						$msg_error .= "Error al intentar modificar el Financiamiento \n";
					
					} else {
					
					}
					
					break;
			
			}
		
		} else {
			
			$msg_error .= "Error con el cod de proyecto\n";
		
		}
		
		if ($msg_error == "") {
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_cargar_financiamiento(" . $pro_cod . ")', 10)" );
		
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores:\n " . $msg_error );
		
		}
	
	}
	
	return $objResponse;

}

/*-----------------------------DEMANDANTE------------------------------------------*/
$xajax->registerFunction ( "edit_demandante_proyecto" );

function edit_demandante_proyecto($deman_cod, $pro_cod, $nro) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	$flag = false;
	
	if ($deman_cod == 0) {
		
		if (check_access_opc ( 115 ) == FALSE) {
			
			$msg = "No tiene los permisos suficientes para INSERTAR Demandantes!";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} else {
			
			$flag = true;
		
		}
	
	} else {
		
		if (check_access_opc ( 116 ) == FALSE) 

		{
			
			$msg = "No tiene los permisos suficientes para EDITAR Demandantes!";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} else {
			
			$flag = true;
		
		}
	
	}
	
	if ($flag) {
		
		if ($dbx->get ( "SELECT proyecto_demandante.*,contacto.con_nom,contacto.con_cod FROM proyecto_demandante, contacto
				WHERE proyecto_demandante.pde_pro_cod=$pro_cod AND proyecto_demandante.`pde_dem_cod`=contacto.con_cod
				AND proyecto_demandante.`pde_cod`=$deman_cod" )) {
			
			$nombre = $dbx->field ( "con_nom" );
			
			$pde_cod = $dbx->field ( "pde_cod" );
			
			$pde_dem_cod = $dbx->field ( "pde_dem_cod" );
			
			$titulo = "EDITAR EL DEMANDANTE Nro $n";
		
		} else {
			
			$nombre = "";
			
			$pde_cod = "";
			
			$pde_dem_cod = "";
			
			$titulo = "NUEVO DEMANDANTE";
		
		}
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_proyecto_demandante\" id=\"frm_proyecto_demandante\" onSubmit=\"return false;\">";
		
		if ($finan_cod != 0) {
			
			$my_return .= "<input name='pde_dem_cod' type='hidden' value='" . $deman_cod . "'>";
			$my_return .= "<input name='pde_cod' type='hidden' value='" . $pde_cod . "'>";
		
		}
		
		$my_return .= "<input name='pde_pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>$titulo</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan=	'2' align='right'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_demandante_proyecto','frm_proyecto_demandante');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Demandante</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($dbx->query ( "SELECT con_cod,con_nom,con_sig FROM contacto WHERE con_dem=1 ORDER BY con_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='pde_dem_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione un Demandante" ) . "\">\n";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $nombre ) && $nombre == $dbx->field ( "con_nom" ))
					$selected = "selected='selected'";
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "con_cod" ) . "'>(".$dbx->field ( "con_sig" ).") " . truncarTexto($dbx->field ( "con_nom" ),50 ). "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
			$my_return .= "&nbsp;<b style='color:#F00'>Sin demandantes</b>";
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('mbox',590,220)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_demandante_proyecto" );

function save_demandante_proyecto($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$pro_cod = $data ["pde_pro_cod"];
	$pde_dem_cod = $data ["pde_dem_cod"];
	$pde_cod = $data ["pde_cod"];
	
	$dbx = new MySql ( );
	
	$mensaje = "";
	
	$msg_error = "";
	
	if ($dbx->get ( "SELECT pd.`pde_cod` FROM `proyecto_demandante` pd
			WHERE pd.`pde_pro_cod`=$pro_cod AND pd.`pde_dem_cod`=$pde_dem_cod" ))
		$mensaje .= "Ya existe un demandante con el mismo nombre. \n";
	
	if ($mensaje != "") {
		
		$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
	
	} else {
		
		if (isset ( $data ["pde_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		if ($dbx->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=" . $data ["pde_pro_cod"] . " " )) {
			
			switch ($type) {
				
				case "new" :
					
					$dbx->insert ( "proyecto_demandante" );
					
					foreach ( $data as $index => $value ) 

					{
						
						$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->insert ()) {
						
						$msg_error .= "No se pudo guardar el Demandante " . $dbx->insert ();
					
					} else {
					
					}
					
					break;
				
				case "edit" :
					
					$dbx->update ( "proyecto_demandante", "pde_cod=" . $data ["pde_cod"] );
					
					foreach ( $data as $index => $value ) 

					{
						
						$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->update ()) {
						
						$msg_error .= "Error al intentar modificar el Demandante \n";
					
					} else {
					
					}
					
					break;
			
			}
		
		} else {
			
			$msg_error .= "Error con el cod de proyecto\n";
		
		}
		
		if ($msg_error == "") {
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_cargar_proyecto_ofer_dem(" . $pro_cod . ")', 10)" );
		
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $msg_error ) );
		
		}
	
	}
	
	return $objResponse;

}

/*-------------------------------------------------------------------------
	-----------------------------EDITAR CADENA------------------------------------------*/
$xajax->registerFunction ( "edit_cadena_proyecto" );

function edit_cadena_proyecto($pro_cod, $pca_cod, $pro_pgr_cod, $n, $cad_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	$flag = false;
	
	if ($cad_cod == - 1) {
		
		if (check_access_opc ( 109 ) == FALSE) {
			
			$msg = "No tiene los permisos suficientes para INSERTAR Cadenas!";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} else {
			
			$flag = true;
		
		}
	
	} else {
		
		if (check_access_opc ( 110 ) == FALSE) 

		{
			
			$msg = "No tiene los permisos suficientes para EDITAR Cadenas!";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} else {
			
			$flag = true;
		
		}
	
	}
	
	if ($flag) {
		
		if ($dbx->get ( "SELECT pc.pca_cod FROM proyecto_cadena pc WHERE pc.pca_cod=$pca_cod" )) {
			
			$titulo = "EDITAR CADENA Nro $n";
		
		} else {
			
			$titulo = "NUEVA CADENA";
		
		}
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_proyecto_cadena\" id=\"frm_proyecto_cadena\" onSubmit=\"return false;\">";
		
		$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<input name='pca_pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		if (isset ( $pca_cod ))
			if ($pca_cod >= 0)
				$my_return .= "<input name='pca_cod' type='hidden' value='" . $pca_cod . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>$titulo</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan=	'2' align='right'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_cadena_proyecto','frm_proyecto_cadena');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Cadenas</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($dbx->query ( "SELECT cad.cad_cod,cad.cad_nom FROM cadena cad
							WHERE  cad.cd_pgr_cod=$pro_pgr_cod" )) 

		{
			
			$my_return .= "\n<select name='pca_cad_cod' title='mbox' >\n";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $cad_cod ) && $cad_cod == $dbx->field ( "cad_cod" ))
					$selected = "selected='selected'";
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "cad_cod" ) . "'>" . $dbx->field ( "cad_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
			$my_return .= "&nbsp;<b style='color:#F00'>Sin Cadenas</b>";
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('mbox',350,220)" );
	
	}
	
	return $objResponse;

}

/*-------------------------------------------------------------------------
	-----------------------------Oferente------------------------------------------*/
$xajax->registerFunction ( "edit_oferente_proyecto" );

function edit_oferente_proyecto($ofer_cod, $pro_cod, $nro) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	$flag = false;
	
	if ($ofer_cod == 0) {
		
		if (check_access_opc ( 112 ) == FALSE) {
			
			$msg = "No tiene los permisos suficientes para INSERTAR Oferentes!";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} else {
			
			$flag = true;
		
		}
	
	} else {
		
		if (check_access_opc ( 113 ) == FALSE) 

		{
			
			$msg = "No tiene los permisos suficientes para EDITAR Oferentes!";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} else {
			
			$flag = true;
		
		}
	
	}
	
	if ($flag) {
		
		if ($dbx->get ( "SELECT pro.`pro_ofe_cod`,co.`con_nom` FROM proyecto pro, contacto co
				WHERE co.`con_cod`=pro.`pro_ofe_cod` AND pro.`pro_cod`=1 AND co.`con_cod`=$ofer_cod" )) {
			
			$nombre = $dbx->field ( "con_nom" );
			
			$titulo = "EDITAR EL OFERENTE Nro $n";
		
		} else {
			
			$nombre = "";
			
			$con_cod = "";
			
			$titulo = "NUEVO OFERENTE";
		
		}
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_proyecto_oferente\" id=\"frm_proyecto_oferente\" onSubmit=\"return false;\">";
		
		$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>$titulo</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan=	'2' align='right'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_oferente_proyecto','frm_proyecto_oferente');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Oferente</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($dbx->query ( "SELECT con_cod,con_nom FROM contacto WHERE con_ofe=1 ORDER BY con_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='pro_ofe_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione un Oferente" ) . "\">\n";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $nombre ) && $nombre == $dbx->field ( "con_nom" ))
					$selected = "selected='selected'";
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "con_cod" ) . "'>" . $dbx->field ( "con_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
			$my_return .= "&nbsp;<b style='color:#F00'>Sin oferentes</b>";
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',350,220)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_oferente_proyecto" );

function save_oferente_proyecto($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$pro_cod = $data ["pro_cod"];
	
	$dbx = new MySql ( );
	
	$mensaje = "";
	
	$msg_error = "";
	
	if ($mensaje != "") {
		
		$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
	
	} else {
		
		if ($dbx->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=$pro_cod " )) {
			
			$dbx->update ( "proyecto", "pro_cod=" . $pro_cod );
			
			foreach ( $data as $index => $value ) 

			{
				if ($index != 'pro_cod') {
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				}
			
			}
			
			if (! $dbx->update ()) {
				
				$msg_error .= "Error al intentar modificar el Oferente \n";
			
			} else {
			
			}
		} else {
			
			$msg_error .= "Error con el cod de proyecto\n";
		
		}
		
		if ($msg_error == "") {
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_cargar_proyecto_ofer_dem(" . $pro_cod . ")', 10)" );
		
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $msg_error ) );
		
		}
	
	}
	
	return $objResponse;

}

/*-------------------------------------------------------------------------
	----------------------------Guardar CADENA-----------------------------
	-------------------------------------------------------------------------*/

$xajax->registerFunction ( "save_cadena_proyecto" );

function save_cadena_proyecto($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$pro_cad_cod = $data ["pca_cad_cod"];
	$pca_cod = $data ["pca_cod"];
	$pro_cod = $data ["pro_cod"];
	
	$dbx = new MySql ( );
	
	$mensaje = "";
	
	$msg_error = "";
	
	if ($dbx->get ( "SELECT pca_cod FROM proyecto_cadena WHERE pca_pro_cod=$pro_cod AND pca_cad_cod=$pro_cad_cod" ))
		$mensaje .= "Ya existe esta cadena ingrese otra por favor.";
	
	if ($mensaje != "") {
		
		$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
	
	} else {
		
		if ($pca_cod != null && $pca_cod != '-1') {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		switch ($type) {
			case "edit" :
				
				$dbx->update ( "proyecto_cadena", "pca_cod=$pca_cod" );
				
				foreach ( $data as $index => $value ) 

				{
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ()) {
					
					$msg_error = "Error al intentar modificar la Cedena \n";
					logError("save_cadena_proyecto","ERROR:PROYECTO019",$msg_error,NULL,NULL,$dbx->str_error,$dbx->sql);
				
				} else {
				
				}
				break;
			case "new" :
				
				$dbx->insert ( "proyecto_cadena" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ()) 

				{
					
					$msg_error = "\nNo se pudo insertar una nueva cadena.";
					logError("save_cadena_proyecto","ERROR:PROYECTO020",$msg_error,NULL,NULL,$dbx->str_error,$dbx->sql);
				
				} else {
				
				}
				
				break;
			default :
				$msg_error = "No se pudo guardar o actualizar los datos.";
				break;
		
		}
		
		if ($msg_error == "") {
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_cargar_proyecto_cadenas(" . $pro_cod . ")', 10)" );
		
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $msg_error ) );
		
		}
	
	}
	return $objResponse;

}

/*-------------------------------------------------------------------------*/

$xajax->registerFunction ( "edit_financiamiento_proyecto" );

function edit_financiamiento_proyecto($finan_cod, $pro_cod, $nro) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	$flag = false;
	
	$montoalmacenadofinanciamiento = $dbx->getval ( "suma", "SELECT SUM(pfi_mon) AS suma FROM proyecto_financiador WHERE pfi_pro_cod=$pro_cod " );
	
	$costodelproyecto = $dbx->getval ( "pro_cos", "SELECT pro_cos FROM proyecto WHERE pro_cod=$pro_cod " );
	
	if ($finan_cod == 0) {
		
		if (check_access_opc ( 126 ) == FALSE) {
			
			$msg = "No tiene los permisos suficientes para INSERTAR Financiamiento al proyecto!";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} else {
			
			$flag = true;
		
		}
	
	} else {
		
		if (check_access_opc ( 127 ) == FALSE) 

		{
			
			$msg = "No tiene los permisos suficientes para EDITAR el Financiamiento de el proyecto!";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} else {
			
			$flag = true;
		
		}
	
	}
	
	if ($flag) {
		
		if ($dbx->get ( "SELECT proyecto_financiador.*,financiamiento_tipo.fti_nom,contacto.con_nom,contacto.con_cod
					FROM proyecto_financiador,contacto,financiamiento_tipo
					WHERE proyecto_financiador.pfi_cod=$finan_cod AND proyecto_financiador.pfi_fin_cod=contacto.con_cod
					AND proyecto_financiador.`pfi_pro_cod`=$pro_cod 
					AND proyecto_financiador.`pfi_fti_cod`=financiamiento_tipo.`fti_cod`" ) && $finan_cod != 0) {
			
			$nombre = $dbx->field ( "fti_nom" );
			
			$pfi_fin_cod = $dbx->field ( "pfi_fin_cod" );
			
			$pfi_fti_cod = $dbx->field ( "pfi_fti_cod" );
			
			$pfi_mon = $dbx->field ( "pfi_mon" );
			
			$pfi_obs = $dbx->field ( "pfi_obs" );
			
			$pfi_tfi_cod = $dbx->field ( "pfi_tfi_cod" );
			
			$titulo = "EDITAR EL FINANCIAMIENTO Nro $n";
		
		} else {
			
			$nombre = $dbx->field ( "fti_nom" );
			
			$pfi_fin_cod = "";
			
			$pfi_fti_cod = "";
			
			$pfi_mon = 0.00;
			
			$pfi_obs = "";
			
			$titulo = "NUEVO FINANCIAMIENTO";
		
		}
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_proyecto_financiamiento\" id=\"frm_proyecto_financiamiento\" onSubmit=\"return false;\">";
		
		if ($finan_cod != 0) {
			
			$my_return .= "<input name='pfi_cod' type='hidden' value='" . $finan_cod . "'>";
		
		}
		
		$my_return .= "<input name='pfi_pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>$titulo</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan=	'2' align='right'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_financimiento_proyecto','frm_proyecto_financiamiento');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Financiador</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($dbx->query ( "SELECT con_cod,con_nom FROM contacto WHERE con_fin=1 ORDER BY con_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='pfi_fin_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Financiador" ) . "\">\n";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $pfi_fin_cod ) && $pfi_fin_cod == $dbx->field ( "con_cod" ))
					$selected = "selected='selected'";
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "con_cod" ) . "'>" . $dbx->field ( "con_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
			$my_return .= "&nbsp;<b style='color:#F00'>Sin Financiadores</b>";
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='rigth'><strong>Tipo de Recurso</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($dbx->query ( "SELECT * FROM financiamiento_tipo ORDER BY fti_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='pfi_fti_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Financiador" ) . "\">\n";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $pfi_fti_cod ) && $pfi_fti_cod == $dbx->field ( "fti_cod" ))
					$selected = "selected='selected'";
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "fti_cod" ) . "'>" . $dbx->field ( "fti_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
		
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Tipo Financiador</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($dbx->query ( "SELECT * FROM tipo_financiador ORDER BY tipo_financiador ASC" )) 

		{
			$m_tie = array ();
			$m_controlable = array ();
			$my_return .= "\n<select name='pfi_tfi_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Tipo de Financiador" ) . "\">\n";
			while ( $dbx->get () ) 

			{
				
				//$m_tie[]=$dbx->field("tipo_financiador");
				$m_tie [] = array ('TIPO_FINANCIADOR' => $dbx->field ( "tipo_financiador" ), 'CONTROLABLE' => $dbx->field ( "controlable" ) );
			}
			
			foreach ( $m_tie as $indice => $contenido ) {
				$selected = "";
				
				if (isset ( $pfi_tfi_cod ) && $contenido ['TIPO_FINANCIADOR'] == $pfi_tfi_cod) {
					$selected = "selected='selected'";
				
				}
				
				$my_return .= "<option " . $selected . " value='" . $contenido ['TIPO_FINANCIADOR'] . "'>" . $contenido ['TIPO_FINANCIADOR'] . "</option>";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
			$my_return .= "&nbsp;<b style='color:#F00'>No se agregaron tipos.</b>";
		
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Monto</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='pfi_mon' value='$pfi_mon' onKeyPress='return vDecimal(event);' value=0 style='width:100px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Monto de Financiamiento" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Observaciones</strong></td>";
		
		$my_return .= "<td align='left'><textarea rows=\"3\" name='pfi_obs' style='width:250px;' type='text' >$pfi_obs</textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		//$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		//$objResponse->call ( "sm('mbox',650,220)" );
		
		getDialogShowGRALComun($objResponse,"box",$my_return,"FINANCIADOR",700);
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "load_municipios_contacto" );

function load_municipios_contacto($prv_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	if (isset ( $_SESSION ["contacto"] ["mun_cod"] )) {
		
		$val = $_SESSION ["contacto"] ["mun_cod"];
	
	} else {
		
		$val = 0;
	
	}
	
	$dby = new MySql ( );
	
	$my_return = "";
	
	if ($dby->query ( "SELECT mun_cod,mun_nom FROM municipio WHERE mun_prv_cod=$prv_cod ORDER BY mun_nom ASC" )) 

	{
		
		$my_return .= "\n<strong>: </strong><select name='con_mun_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Municipio del Contacto" ) . "\">\n";
		
		$my_return .= "<option " . $selected . " value='0'></option>\n";
		
		while ( $dby->get () ) 

		{
			
			if ($dby->field ( "mun_cod" ) == $val) {
				
				$selected = "selected='selected'";
			
			} else {
				
				$selected = "";
			
			}
			
			$my_return .= "<option " . $selected . " value='" . $dby->field ( "mun_cod" ) . "'>" . $dby->field ( "mun_nom" ) . "</option>\n";
		
		}
		
		$my_return .= "</select>\n";
	
	} 

	else 

	{
		
		$my_return .= "Seleccione un municipio";
	
	}
	
	$my_return .= "</td>\n";
	
	$objResponse->assign ( "con_mun_cod", "innerHTML", $my_return );
	
	return $objResponse;

}

$xajax->registerFunction ( "load_provincias_contacto" );

function load_provincias_contacto($dep_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	if (isset ( $_SESSION ["contacto"] ["prv_cod"] )) {
		
		$val = $_SESSION ["contacto"] ["prv_cod"];
	
	} else {
		
		$val = 0;
	
	}
	
	$dby = new MySql ( );
	
	$my_return = "";
	
	if ($dby->query ( "SELECT prv_cod,prv_nom FROM provincia WHERE prv_dep_cod=$dep_cod ORDER BY prv_nom ASC" )) 

	{
		
		$my_return .= "\n<strong>: </strong><select name='con_prv_cod' onChange=\"javascript:xajax_load_municipios_contacto(this.value);\" title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione La Provinvia del Contacto" ) . "\">\n";
		
		$my_return .= "<option " . $selected . " value='0'></option>\n";
		
		while ( $dby->get () ) 

		{
			
			if ($dby->field ( "prv_cod" ) == $val) {
				
				$selected = "selected='selected'";
			
			} else {
				
				$selected = "";
			
			}
			
			$my_return .= "<option " . $selected . " value='" . $dby->field ( "prv_cod" ) . "'>" . $dby->field ( "prv_nom" ) . "</option>\n";
		
		}
		
		$my_return .= "</select>\n";
	
	} 

	else 

	{
		
		$my_return .= "Seleccione un provincia";
	
	}
	
	$my_return .= "</td>\n";
	
	$objResponse->assign ( "con_prv_cod", "innerHTML", $my_return );
	
	return $objResponse;

}

$xajax->registerFunction ( "edit_contacto" );

/**

 * @param integer si es cero es un nuevo registro $con_cod

 * @param integer codigo del poryecto $pro_cod

 * @param integer si es cero es ejecutor, 1 financiador, 2 normal $tipo

 * @return xajaxResponse

 */

function edit_contacto($con_cod, $pro_cod, $origen) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$msg = "";
	
	if ($con_pro) {
		
		if (check_access_opc ( 71 ) == FALSE) {
			
			$msg .= "\n No tiene los permisos necesarios para Insertar un Contacto";
		
		}
	
	} else {
		
		if (check_access_opc ( 72 ) == FALSE) {
			
			$msg .= "\n No tiene los permisos necesarios para Editar un contacto";
		
		}
	
	}
	
	if ($msg != "") {
		
		$objResponse->alert ( " Se encuentran los siguientes Errores: " . $msg );
	
	} else {
		
		if ($dbx->get ( "SELECT contacto.* FROM contacto WHERE con_cod=$con_cod " ) && $con_cod != 0) {
			
			$con_nom = $dbx->field ( "con_nom" );
			
			$con_sig = $dbx->field ( "con_sig" );
			
			$con_nit = $dbx->field ( "con_nit" );
			
			$con_dir = $dbx->field ( "con_dir" );
			
			$con_te1 = $dbx->field ( "con_te1" );
			
			$con_te2 = $dbx->field ( "con_te2" );
			
			$con_cel = $dbx->field ( "con_cel" );
			
			$con_fax = $dbx->field ( "con_fax" );
			
			$con_ma1 = $dbx->field ( "con_ma1" );
			
			$con_ma2 = $dbx->field ( "con_ma2" );
			
			$con_www = $dbx->field ( "con_www" );
			
			$con_dep_cod = $dbx->field ( "con_dep_cod" );
			
			$con_prv_cod = $dbx->field ( "con_prv_cod" );
			
			$con_mun_cod = $dbx->field ( "con_mun_cod" );
			
			$_SESSION ["contacto"] ["prv_cod"] = $con_prv_cod;
			
			$_SESSION ["contacto"] ["mun_cod"] = $con_mun_cod;
			
			$con_fin = $dbx->field ( "con_fin" );
			
			$con_cof = $dbx->field ( "con_cof" );
			
			$con_ofe = $dbx->field ( "con_ofe" );
			
			$con_dem = $dbx->field ( "con_dem" );
			
			$con_otr = $dbx->field ( "con_otr" );
			
			$con_soc = $dbx->field ( "con_soc" );
			
			$con_fun = $dbx->field ( "con_fun" );
			
			$con_agr = $dbx->field ( "con_agr" );
			
			$con_pri = $dbx->field ( "con_pri" );
			
			$con_act = $dbx->field ( "con_act" );
			
			$con_pro = $dbx->field ( "con_pro" );
			
			$con_geo = $dbx->field ( "con_geo" );
			
			$con_obs = $dbx->field ( "con_obs" );
			
			$titulo = "EDITAR EL CONTACTO Nro $con_nom";
		
		} else {
			
			$con_nom = "";
			
			$con_sig = "";
			
			$con_nit = "";
			
			$con_dir = "";
			
			$con_te1 = "";
			
			$con_te2 = "";
			
			$con_cel = "";
			
			$con_fax = "";
			
			$con_ma1 = "";
			
			$con_ma2 = "";
			
			$con_www = "";
			
			$con_dep_cod = "";
			
			$con_prv_cod = "";
			
			$con_mun_cod = "";
			
			unset ( $_SESSION ["contacto"] ["prv_cod"] );
			
			unset ( $_SESSION ["contacto"] ["mun_cod"] );
			
			$con_fin = 0;
			
			$con_cof = 0;
			
			$con_ofe = 0;
			
			$con_dem = 0;
			
			$con_otr = 0;
			
			$con_soc = 0;
			
			$con_fun = 0;
			
			$con_agr = 0;
			
			$con_pri = 1;
			
			$con_act = "";
			
			$con_pro = "";
			
			$con_geo = "";
			
			$con_obs = "";
			
			$titulo = "NUEVO CONTACTO";
		
		}
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_edit_contacto\" id=\"frm_edit_contacto\" onSubmit=\"return false;\">";
		
		if ($con_cod != 0) {
			
			$my_return .= "<input name='con_cod' type='hidden' value='" . $con_cod . "'>";
		
		}
		
		$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<input name='origen' type='hidden' value='" . $origen . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>$titulo</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2' align='right'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_contacto','frm_edit_contacto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Nombre</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='con_nom' value='$con_nom' style='width:300px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Contacto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Sigla</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='con_sig' value='$con_sig' style='width:300px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la Sigla del Contacto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>NIT</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='con_nit' value='$con_nit' style='width:300px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese El NIT del Contacto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Direccion</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='con_dir' value='$con_dir' style='width:300px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la Direccion del Contacto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Telefono1</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='con_te1' onKeyPress='return vDecimal(event);' value='$con_te1' style='width:300px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Primer Nro de Telefono del Contacto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Telefono2</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='con_te2' onKeyPress='return vDecimal(event);' value='$con_te2' style='width:300px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Primer Nro de Telefono 2 del Contacto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Celular</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='con_cel' onKeyPress='return vDecimal(event);' value='$con_cel' style='width:300px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Nro de Celular del Contacto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Fax</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='con_fax' onKeyPress='return vDecimal(event);' value='$con_fax' style='width:300px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Primer Nro de Fax del Contacto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>e-mail</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='con_ma1' value='$con_ma1' style='width:300px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el e-mail 1 del Contacto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>e-mail2</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='con_ma2' value='$con_ma2' style='width:300px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el e-mail 2 del Contacto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Sitio Web</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='con_www' value='$con_www' style='width:300px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Sitio Web del Contacto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Departamento</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($dbx->query ( "SELECT dep_cod,dep_nom FROM departamento ORDER BY dep_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='con_dep_cod' onChange=\"javascript:xajax_load_provincias_contacto(this.value);\" title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Departamento" ) . "\">\n";
			
			$my_return .= "<option value='0'></option>\n";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $con_dep_cod ) && $con_dep_cod == $dbx->field ( "dep_cod" ))
					$selected = "selected='selected'";
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "dep_cod" ) . "'>" . $dbx->field ( "dep_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
		
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Provincia</strong></td>";
		
		$my_return .= "<td>";
		
		$my_return .= "<div id=\"con_prv_cod\"></div>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Municipio</strong></td>";
		
		$my_return .= "<td>";
		
		$my_return .= "<div id=\"con_mun_cod\"></div>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Persona de Contacto</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($dbx->query ( "SELECT con_nom,con_cod FROM contacto ORDER BY con_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='con_cpe_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Indicador" ) . "\">\n";
			
			$my_return .= "<option " . $selected . " value='0'></option>\n";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $con_cpe_cod ) && $con_cpe_cod == $dbx->field ( "con_cod" ))
					$selected = "selected='selected'";
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "con_cod" ) . "'>" . $dbx->field ( "con_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
		
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Financiador</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($con_fin > 0) {
			
			$value = "checked";
		
		} else {
			
			$value = "";
		
		}
		
		$my_return .= "<input type='checkbox' name='con_fin' value='1' $value>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Co-Financiador</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($con_cof > 0) {
			
			$value = "checked";
		
		} else {
			
			$value = "";
		
		}
		
		$my_return .= "<input type='checkbox' name='con_cof' value='1' $value>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Oferente</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($con_ofe > 0) {
			
			$value = "checked";
		
		} else {
			
			$value = "";
		
		}
		
		$my_return .= "<input type='checkbox' name='con_ofe' value='1' $value>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Demandante/Asociacion</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($con_dem > 0) {
			
			$value = "checked";
		
		} else {
			
			$value = "";
		
		}
		
		$my_return .= "<input type='checkbox' name='con_dem' value='1' $value>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Otro Tipo</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($con_otr > 0) {
			
			$value = "checked";
		
		} else {
			
			$value = "";
		
		}
		
		$my_return .= "<input type='checkbox' name='con_otr' value='1' $value>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Miembro/Socio</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($con_soc > 0) {
			
			$value = "checked";
		
		} else {
			
			$value = "";
		
		}
		
		$my_return .= "<input type='checkbox' name='con_soc' value='1' $value>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Fundador</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($con_fun > 0) {
			
			$value = "checked";
		
		} else {
			
			$value = "";
		
		}
		
		$my_return .= "<input type='checkbox' name='con_fun' value='1' $value>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Agro-Relacionado</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($con_agr > 0) {
			
			$value = "checked";
		
		} else {
			
			$value = "";
		
		}
		
		$my_return .= "<input type='checkbox' name='con_agr' value='1' $value>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Oficina Principal</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		if ($con_pri > 0) {
			
			$value = "checked";
		
		} else {
			
			$value = "";
		
		}
		
		$my_return .= "<input type='checkbox' name='con_pri' value='1' $value>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Actividades</strong></td>";
		
		$my_return .= "<td align='left'><textarea rows=\"3\" name='con_act' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese las Actividades del Contacto" ) . "\">$con_act</textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Productos</strong></td>";
		
		$my_return .= "<td align='left'><textarea rows=\"3\" name='con_pro' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese los Productos del Contacto" ) . "\">$con_pro</textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Area Geografica del Contacto</strong></td>";
		
		$my_return .= "<td align='left'><textarea rows=\"3\" name='con_geo' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Area Geografica del Contacto" ) . "\">$con_geo</textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Observaciones</strong></td>";
		
		$my_return .= "<td align='left'><textarea rows=\"3\" name='con_obs' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese algunas observaciones acerca del contacto" ) . "\">$con_obs</textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',350,220)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_contacto" );

function save_contacto($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$origen = $data ["origen"];
	
	$msg = "";
	
	$msg_error = "";
	
	if ($data ["con_cpe_cod"] == 0) {
		
		unset ( $data ["con_cpe_cod"] );
	
	}
	
	$data ["con_prv_cod"] = intval ( $data ["con_prv_cod"] );
	
	$data ["con_mun_cod"] = intval ( $data ["con_mun_cod"] );
	
	if (isset ( $data ["con_cod"] ) && $data ["con_cod"] > 0) {
		
		if (check_access_opc ( 72 ) == FALSE) {
			
			$msg .= "Usted no tiene permisos suficientes para Editar Contactos \n";
		
		}
	
	} else {
		
		if (check_access_opc ( 71 ) == FALSE) {
			
			$msg .= "Usted no tiene permisos suficientes para agregar Contactos \n";
		
		}
	
	}
	
	if ($data ["con_nom"] == "") {
		
		$msg .= "Coloque un nombre al contacto porfavor\n";
	
	}
	
	if ($data ["con_dir"] == "") {
		
		$msg .= "Coloque la direccion al contacto porfavor\n";
	
	}
	
	if ($data ["con_dep_cod"] == "") {
		
		$msg .= "Coloque el departamento relacionado al contacto porfavor\n";
	
	}
	
	if ($msg != "") {
		
		$objResponse->alert ( "Se encuentran los siguientes errores" );
	
	} else {
		
		$pro_cod = $data ["pro_cod"];
		
		if (isset ( $data ["con_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		switch ($type) {
			
			case "new" :
				
				$dbx->insert ( "contacto" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ()) 

				{
					
					$msg_error = "No se pudo guardar el Contacto " ;
					logError("save_contacto","ERROR:PROYECTO021",$msg_error,NULL,NULL,$dbx->str_error,$dbx->sql);
				
				} else {
				
				}
				
				break;
			
			case "edit" :
				
				$dbx->update ( "contacto", "con_cod=" . $data ["con_cod"] );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ()) {
					
					$msg_error .= "Error al intentar modificar el Contacto \n";
					logError("save_contacto","ERROR:PROYECTO022",$msg_error,NULL,NULL,$dbx->str_error,$dbx->sql);
				
				} else {
				
				}
				
				break;
		
		}
		
		if ($msg_error == "") {
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			if ($origen == 0) {
				
				$objResponse->call ( "setTimeout('xajax_cargar_generales($pro_cod,0)', 10)" );
			
			} else {
				
				$objResponse->call ( "setTimeout('xajax_proyecto_load_contactos()', 10)" );
			
			}
		
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $msg_error ) );
		
		}
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "cargar_proyecto_documentos" );

function cargar_proyecto_documentos($pro_cod, $indicador) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$my_return = "";
	
	if ($dbx->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=" . $pro_cod )) {
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		
		$my_return .= "<th>Nombre</th>";
		
		$my_return .= "<th>Fecha</th>";
		
		$my_return .= "<th>Observaciones</th>";
		
		$my_return .= "<th>Responsable</th>";
		
		if (check_access_opc ( 124 ) == TRUE) 

		{
			$my_return .= "<th width='50px' style='font-size:9px'>Descargar</th>";
		}
		
		if (check_access_opc ( 122 ) == TRUE) 
		{
			$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
		}
		
		if (check_access_opc ( 123 ) == TRUE) 
		{
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
		}
		$my_query = "SELECT mo.`mod_cod`,doc.`doc_cod`,doc.`doc_nom`,doc.`doc_fec`,doc.`doc_des`,doc.`doc_fil`,doc.`doc_usu_cod`
								FROM modulo mo, documento doc
								WHERE mo.`mod_doc_cod`=doc.`doc_cod`
								AND mo.`mod_nom_mut`='proyecto' AND mo.`mod_cod_mut`=$pro_cod AND doc.doc_sta=1 ORDER BY doc.doc_fec";
		$doc_cods=array();
		if ($dbx->query ( $my_query )) 
		{
			
			$n = 1;
			
			while ( $dbx->get () ) 

			{
				
				$doc_cod = $dbx->field ( "doc_cod" );
				
				$mod_cod = $dbx->field ( "mod_cod" );
				
				$doc_nombre = $dbx->field ( "doc_nom" );
				
				$doc_fecha = $dbx->field ( "doc_fec" );
				
				$doc_fil = $dbx->field ( "doc_fil" );
				
				$doc_des = $dbx->field ( "doc_des" );
				
				$doc_usu_cod = $dbx->field ( "doc_usu_cod" );
				
				$nombre_usuario = $dby->getval ( "nombre", "SELECT CONCAT(s.`usu_nom`,' ',s.`usu_app`,' ',s.`usu_apm`) as nombre FROM `seg_usuarios` s WHERE s.`usu_cod`=$doc_usu_cod" );
				
				$numbershowed = $n;
				
				$l11n = '' . $dbx->field ( "doc_fil" ) . '';
				
				$my_return .= "<tr id='doc_cod_'" . $doc_cod . " onmouseout='mOut(this);' onmouseover='mOver(this);'>";
				
				$my_return .= "<td align='center' >" . $numbershowed . "</td>";
				
				$my_return .= "<td align='left'>" . $doc_nombre . "</td>";
				
				$my_return .= "<td align='left'>" . $doc_fecha . "</td>";
				
				$my_return .= "<td align='left'>" . $doc_des . "</td>";
				
				$my_return .= "<td align='left'>" . $nombre_usuario . "</td>";
				
				if (check_access_opc ( 124 ) == TRUE) 
				{
//					$path = selfPath();
					$file_donwload = selfContext()."documentos/$pro_cod/$doc_fil";
					
					$nombre_img= "floppy_red.gif";
					if(existeArchivoEnServidor("documentos/$pro_cod/$doc_fil"))
						$nombre_img="floppy.gif";
						
					$objResponse->call("downloader($doc_cod);");
					$doc_cods[]=$doc_cod;
					$link_descargar = "<a id='download_$doc_cod'  url='$file_donwload' title='$doc_nombre' class='my_href download' href='javascript:downloader($doc_cod)'  ><img src='images/$nombre_img' border='0' /></a>";
					$my_return .= "<td class='tdCenter'>$link_descargar</td>";
					
					
					/*
					$link_descargar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Descargar el Documento: " . $doc_nombre ) . "\" onclick=\"document.location.href='download.php?loc=" . $l11n . "&cod=" . $doc_cod . "'\"><img src='images/floppy.gif' border='0' /></span>";
					$my_return .= "<td class='tdCenter'>$link_descargar</td>";*/
				
				}
				if (check_access_opc ( 122 ) == TRUE){
					$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el Documento: " . $doc_nombre ) . "\" onclick='xajax_edit_documento_proyecto($doc_cod,$pro_cod,$numbershowed);'><img src='images/editar.gif' border='0' /></span>";
					$my_return .= "<td class='tdCenter'>$link_modificar</td>";
				}
				if (check_access_opc ( 123 ) == TRUE) {
					$link_eliminar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar el Documento: " . $doc_nombre ) . "\" onclick='xajax_conf_del_documento_proyecto($mod_cod,$doc_cod,$pro_cod,$numbershowed);'><img src='images/eliminar.gif' border='0' /></span>";
					$my_return .= "<td class='tdCenter'>$link_eliminar</td>";
				}
				$my_return .= "</tr>";
				$n ++;
			}
		} else {
			$my_return .= "<tr><td>No se tienen documentos relacionados a este Proyecto</td></tr>";
		}
	} else {
		$my_return .= "No se encontraron los datos de proyecto necesarios para cargar la parte de documentos";
	}
	$objResponse->assign ( "divDocumentos", "innerHTML", utf8_encode ( $my_return ) );
	foreach ($doc_cods as $index=>$valor)
		$objResponse->call("downloader($valor)");
	return $objResponse;

}

$xajax->registerFunction ( "conf_del_documento_proyecto" );

function conf_del_documento_proyecto($mod_cod, $doc_cod, $pro_cod, $number) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 123 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para ELIMINAR Documentos!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else {
		
		$doc_nom = "";
		
		if ($dbx->get ( "SELECT * FROM documento WHERE doc_cod=" . $doc_cod )) 

		{
			
			$doc_nom = $dbx->field ( "doc_nom" );
		
		}
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar el Documento:<br>&raquo; (" . $doc_cod . ") " . $doc_nom . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_documento_proyecto($mod_cod,$doc_cod,$pro_cod,$number);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "del_documento_proyecto" );

function del_documento_proyecto($mod_cod, $doc_cod, $pro_cod, $number) {
	
	$objResponse = new xajaxResponse ( );
	
	/*$dbx = new MySql ( );
	
	$doc_fil = $dbx->getval("doc_fil","SELECT doc_fil FROM documento WHERE doc_cod=$doc_cod");*/
	
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	archivarBorrarFile($doc_cod);
	/*if (! $dbx->delete ( "modulo", "mod_cod=" . $mod_cod )) {
		
		$objResponse->alert ( "NO SE PUDO ELIMINAR EL MODULO RELACIONADO CON EL DOCUMENTO" );
	
	} else {
		
		if (! $dbx->delete ( "documento", "doc_cod=" . $doc_cod )) {
			
			$objResponse->alert ( "NO SE PUDO ELIMINAR EL DOCUMENTO fase 2" );
		
		} else {
			@unlink ( "documentos/$pro_cod/$doc_fil" );
			archivarBorrarFile($doc_cod);
			
			$objResponse->call ( "setTimeout('xajax_cargar_proyecto_documentos($pro_cod,1)', 1)" );
		
		}
	
	}*/
	$objResponse->call ( "xajax_cargar_proyecto_documentos($pro_cod,1)" );
	return $objResponse;

}

$xajax->registerFunction ( "edit_documento_proyecto" );

function edit_documento_proyecto($doc_cod, $pro_cod, $n) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	if (isset ( $_SESSION ["documentos"] ["doc_cod"] ))
		unset ( $_SESSION ["documentos"] ["doc_cod"] );
	
	if (isset ( $_SESSION ["documentos"] ["doc_pro"] ))
		unset ( $_SESSION ["documentos"] ["doc_pro"] );
	
	if (check_access_opc ( 122 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para EDITAR Documentos de un proyecto!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		if ($dbx->get ( "SELECT * FROM documento WHERE doc_cod = $doc_cod " )) {
			
			$nombre = $dbx->field ( "doc_nom" );
			
			$descripcion = $dbx->field ( "doc_des" );
			
			$doc_fil = $dbx->field ( "doc_fil" );
			
			$doc_ver = $dbx->field ( "doc_ver" );
			
			$doc_sta = $dbx->field ( "doc_sta" );
			
			$ext_file = "." . substr ( strrchr ( $nombre, '.' ), 1 );
			
			$solonombre = str_replace ( $ext_file, '', $nombre );
			
			$my_return = "";
			
			$my_return .= "<form method=\"post\" enctype=\"multipart/form-data\" name=\"frm_documentos_proyecto\" id=\"frm_documentos_proyecto\" action=\"modules/documentos.upload.php\" onSubmit=\"return false;\" target=\"_blank\">";
			
			$my_return .= "<table width='100%' border='1' class='table_box'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2'>EDITAR EL DOCUMENTO Nro: $n </th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2' align='right'>";
			
			$my_return .= "<span class='my_href' onClick=\"my_submit('save_documento_proyecto','frm_documentos_proyecto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></span>";
			
			$my_return .= "&nbsp;&nbsp;";
			
			$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
			
			$my_return .= "</th>";
			
			$my_return .= "</tr>";
			
			
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Archivo</strong></td>";
			
			
			$my_return .= "<td align='left'><input type=\"file\" style='width:250px;' name=\"fileUpload\" id=\"fileUpload\" /></td>";
//			$my_return .= "<td align='left'><input onChange=\"changeName(this);\" type=\"file\" style='width:250px;' name=\"fileUpload\" id=\"fileUpload\" /></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td></td>";
			
			$my_return .= "<td colspan='2' align='left'>(*) Seleccione un nuevo archivo si desea cambiar el actual.</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Nombre</strong></td>";
			
			$my_return .= "<td align='left'>";
			$my_return .= "<input id='doc_cod' name='doc_cod' type='hidden' value='$doc_cod'>";
			$my_return .= "<input id='pro_cod' name='pro_cod' type='hidden' value='" . $pro_cod . "'>";
			$my_return .= "<input id='doc_fil' name='doc_fil' type='hidden' value='" . $doc_fil . "'>";
			$my_return .= "<input id='doc_ver' name='doc_ver' type='hidden' value='" . $doc_ver . "'>";
			$my_return .= "<input id='doc_sta' name='doc_sta' type='hidden' value='" . $doc_sta . "'>";
			$my_return .= "<input id='destino_file' name='destino_file' type='hidden' value='proyecto'>";
			
			
			$my_return .= "<input id='doc_nom' name='doc_nom' value='$solonombre' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Documento" ) . "\">";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Descripción</strong></td>";
			
			$my_return .= "<td align='left'><textarea rows=\"3\" name='doc_des' id='doc_des' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCION del Documento" ) . "\">$descripcion</textarea></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "</table>";
			
//			$my_return .= "<iframe style=\"display:none\" name=\"iframeUpload\"></iframe></form>";
			
			$objResponse->assign ( "mbox", "innerHTML", html_entity_decode( $my_return ) );
			
			$objResponse->call ( "sm('mbox',460,300)" );
			
			$objResponse->script("uploader($pro_cod)");
		
		} else {
			
			$objResponse->alert ( "No se encuentran los datos necesarios para editar un proceso" );
		
		}
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "new_documento_proyecto" );

function new_documento_proyecto($pro_cod,$doc_cod=NULL, $n=NULL) {
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$_SESSION ["documentos"] ["doc_cod"] = "";
	
	unset ( $_SESSION ["documentos"] ["doc_cod"] );
	
	$pro_nom = $dbx->getval ( "pro_nom", "SELECT pro_nom FROM proyecto WHERE pro_cod=$pro_cod " );
	
	if (!isset($doc_cod))
		$doc_cod="";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 121 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para INSERTAR un nuevo Documento a la etapa!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		if ($dbx->get ( "SELECT * FROM documento WHERE doc_cod = $doc_cod " ))
		{
			$nombre_doc = $dbx->field ( "doc_nom" );
			$descripcion_doc = $dbx->field ( "doc_des" );
			$doc_fil = $dbx->field ( "doc_fil" );
		}
		$my_return = "";
		
		$my_return .= "<form method=\"post\" enctype=\"multipart/form-data\" name=\"frm_documentos_proyecto\" id=\"frm_documentos_proyecto\" action=\"modules/documentos.upload.php\" onSubmit=\"return false;\" target=\"_blank\">";
		
		$my_return .= "<input id='pro_cod' name='pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		if(isset($doc_cod) && $doc_cod!="")
			$my_return .= "<th colspan='2'>EDITAR EL DOCUMENTO PARA EL PROYECTO: $pro_nom </th>";
		else $my_return .= "<th colspan='2'>NUEVO DOCUMENTO PARA EL PROYECTO: $pro_nom </th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2' align='right'>";
		
		$my_return .= "<span class='my_href' onClick=\"my_submit('save_documento_proyecto','frm_documentos_proyecto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></span>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Archivo</strong></td>";

		$my_return .= "<td align='left'>
		<input type=\"file\" style='width:250px;' name=\"fileUpload\" id=\"fileUpload\" />
		</td>";
		
		$my_return .= "<input id='doc_ver' name='doc_ver' type='hidden' value='1'>";
		
		$my_return .= "<input id='doc_sta' name='doc_sta' type='hidden' value='1'>";
		
		$my_return .= "<input id='doc_cod' name='doc_cod' type='hidden' value='$doc_cod'>";
		
		$my_return .= "<input id='doc_fil' name='doc_fil' type='hidden' value='$doc_fil'>";
		
		$my_return .= "<input id='destino_file' name='destino_file' type='hidden' value='proyecto'>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Nombre</strong></td>";
		
		$my_return .= "<td align='left'>
		
		<input id='doc_nom' name='doc_nom' id='doc_nom' style='width:250px;' value='$nombre_doc' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Documento" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Descripción</strong></td>";
		
		$my_return .= "<td align='left'>
		
		<textarea rows=\"3\" name='doc_des' id='doc_des' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCION del Documento" ) . "\">$descripcion_doc</textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
//		$my_return .= "<iframe style=\"display:none\" name=\"iframeUpload\"></iframe></form>";
		
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode($my_return) );
		
		$objResponse->call ( "sm('mbox',460,320)" );
		
		//getDialogShowGRALComun($objResponse,"box",$my_return,"NUEVO PAGO",400);
		
		$objResponse->script("uploader($pro_cod)");

	
	}
	
	return $objResponse;

}
$xajax->registerFunction ( "archivarFile" );

function archivarFile($doc_cod,$pro_cod,$estado) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx=new MySQL();
	if($dbx->get("SELECT doc_fil,doc_ver FROM documento WHERE doc_cod=$doc_cod"))
	{
		$doc_fil=$dbx->field("doc_fil");
		$doc_ver=$dbx->field("doc_ver");
		if($estado==1 )
			rename("documentos/$pro_cod/$doc_fil","documentos/$pro_cod/".$doc_cod."_".$doc_fil);
		$dbx->update("documento","doc_cod=$doc_cod");
		$dbx->edit("doc_sta",$estado);
		if($estado==1)
			$dbx->edit("doc_fil",$doc_cod."_".$doc_fil);
		if(!$dbx->update())
			logError("archivarFile","ERROR:PROYECTO004","No Se pudo cambiar el estado de un documento.".$dbx->str_error,NULL,$objResponse);
	}
	else logError("archivarFile","ERROR:PROYECTO004","No Se pudo cambiar el estado de un documento.".$dbx->str_error,NULL,$objResponse);
	return $objResponse;
}
$xajax->registerFunction ( "archivarBorrarFile" );

function archivarBorrarFile($doc_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx=new MySQL();
	if($dbx->get("SELECT doc_fil,doc_ver FROM documento WHERE doc_cod=$doc_cod"))
	{
		$doc_fil=$dbx->field("doc_fil");
		$doc_ver=$dbx->field("doc_ver");
		$dbx->update("documento","doc_cod=$doc_cod");
		$dbx->edit("doc_sta",0);
		if(!$dbx->update())
			logError("archivarBorrarFile","ERROR:PROYECTO004","No Se pudo cambiar el estado de un documento.".$dbx->str_error,NULL,$objResponse);
	}
	else logError("archivarBorrarFile","ERROR:PROYECTO004","No Se pudo cambiar el estado de un documento.".$dbx->str_error,NULL,$objResponse);
	return $objResponse;
}

$xajax->registerFunction ( "save_documento_proyecto" );

function save_documento_proyecto($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	//$pro_cod = $data ["fileUpload"];
	
	$pro_cod = $data ["pro_cod"];
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$msg_error = "";
	if (!isset($data ["pro_cod"]) || $data ["pro_cod"] == "") {
		$msg_error .= "- El codigo del proyecto es nulo, comuniquese con el administrador del sistema para solucionar este problema.";
	}
	if (! isset ( $data ["doc_cod"] ) && $data ["fileUpload"] == "") {
		$msg_error .= "- Seleccione el ARCHIVO a subir\n";
	}
	
	if ($data ["doc_nom"] == "") {
		$msg_error .= "- Ingrese el NOMBRE del Documento";
	}
	if ( $msg_error != "") {
		
		$msg_error = "Ocurrieron los siguientes errores\n" . $msg_error;
		
		$objResponse->alert ( $msg_error );
	} else {
		
		
		
		$seSube=FALSE;
		$path=selfPath()."documentos/$pro_cod";		
		if(!is_dir($path )){
			if(@mkdir($path, 0700))
				$seSube=TRUE;
			else 
			{
				$objResponse->alert("No se pudo crear la carpeta de descargas para el proyecto");
				logError("save_documento_proyecto","ERROR:PROYECTO002","No se pudo crear una carpeta para guardar archivos",$data);
			}
		}
		else $seSube=TRUE;	

		if($seSube)
		{
			$existenciaArchivo=getValidarArchivo($dbx,$data["doc_cod"],$data["doc_fil"]);
			switch ($existenciaArchivo)
			{
				case -1:logError("save_documento_proyecto","ERROR:PROYECTO001","Ocurrio un problema al tratar de subir el archivo.",$data,$objResponse);
				break;
				case 0:$objResponse->call("archivoNuevo()");
				break;
				case 1:$objResponse->call("mantenerArchivo()");
				break;
				case 2:$objResponse->call("remplazarArchivo()");
				break;
				default:logError("save_documento_proyecto","ERROR:PROYECTO003","Operacion desconocida",$data,$objResponse);
			
			}
		}
		
	}
	
	return $objResponse;

}
$xajax->registerFunction ( "saveUploadCorrect" );
function saveUploadCorrect($pro_cod,$doc_cod,$doc_nom,$doc_des,$doc_ver,$name=NULL,$ext=NULL,$size=NULL)
{
	$data=array();
	$msg_error="";
	$objResponse = new xajaxResponse ( );
	$dbx = new MySql ( );
	$type = "new";
	if (isset ( $doc_cod ) && $doc_cod!="" && intval($doc_cod)>0)
		$type = "edit";
	
	if ($dbx->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=" . $pro_cod . " " )) {
		switch ($type) {
			case "new" :
				//$ext_file = getExtensionOfFile($doc_nom);
				$data ["doc_pro_cod"] = $pro_cod;
				$data ["doc_nom"] = $doc_nom;
				$data ["doc_fec"] = date ( "Y:m:d H:i:s", time () );
				if($name)
					$data ["doc_fil"]=str_replace(" ","_",$name);
				$data ["doc_usu_cod"] = $_SESSION ["usuario"] ["usu_cod"];
				$data ["doc_des"] = $doc_des;
				$data ["doc_ver"] = $doc_ver;
				$dbx->insert ( "documento" );
				foreach ( $data as $index => $value ) 
				{
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				}
				if (! $dbx->insert ()) 
				{
					$msg_error = "No se pudo guardar el Documento";
				} else {
					$doc_cod=mysql_insert_id ();
					$_SESSION ["documentos"] ["doc_cod"] = $doc_cod;
					
					archivarFile($doc_cod,$pro_cod,1);
					$dbx->insert ( "modulo" );
					$dbx->add ( "mod_doc_cod", $_SESSION ["documentos"] ["doc_cod"] );
					$dbx->add ( "mod_nom_mut", "proyecto" );
					$dbx->add ( "mod_cod_mut", $pro_cod );
					if (! $dbx->insert ()) {
						$msg_error = "No se pudo guardar la referencia que \ntiene este documento hacia el requerimiento que selecciono.";
					}
				}
				break;
			
			case "edit" :
				$data ["doc_fec"] = date ( "Y:m:d H:i:s", time () );
					
				$ext_file = getExtensionOfFile ( $doc_nom );
				$data ["doc_nom"] = $doc_nom;
				if($name)
					$data ["doc_fil"]=str_replace(" ","_",$name);
				$data ["doc_ver"] = $doc_ver;
				$data ["doc_des"] = $doc_des;
				$dbx->update ( "documento", "doc_cod=" . $doc_cod );
				foreach ( $data as $index => $value ) 
				{
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				}
				if (! $dbx->update ()) {
					$msg_error = "Error al intentar modificar el documento";
				}
				
				
				$_SESSION ["documentos"] ["doc_cod"] = $data ["doc_cod"];
				break;
				
		}
	} else {
		$msg_error = "Se produjo un error inesperado con el codigo del documento.";
	}
	if ($msg_error!="" ) 
		$objResponse->alert ( $msg_error . "\nError encontrado:\n" . $dbx->str_error );
	else 
	{
		$objResponse->call ( "hm('mbox')" );
		
		$objResponse->clear ( "mbox", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_cargar_proyecto_documentos(" . $pro_cod . ")', 10)" );
	}
	return $objResponse;
}

$xajax->registerFunction ( "cargar_generales" );

function cargar_generales($pro_cod, $indicador) {
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->get ( "SELECT p.*,s.* FROM proyecto p, subestado s  WHERE p.pro_cod=" . $pro_cod ." AND p.`pro_sub_cod`=s.`sub_cod`")) 

	{
		
		$_SESSION ["proyecto"] ["pro_sub_cod"] = $dbx->field ( 'pro_sub_cod' );
		
		$_SESSION ["proyecto"] ["pro_pgr_cod"] = $dbx->field ( 'pro_pgr_cod' );
		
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
		
		$my_return = "";
		
		$my_return .= "<fieldset class=\"field_view\" style=\"width: 95%\"><table align=\"center\" border=\"0\" cellpadding=0 cellspacing=0 width='98%' border=\"0\"><tr><td align='center' class=\"link_panel\" valign=\"top\">";
		
		$my_return .= "<form name=\"frm_proyecto\" id=\"frm_proyecto\" onSubmit=\"return false;\">";
		
		$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		if (check_access_opc ( 108 ) == TRUE) {
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='10' align='left'>";
			
			$my_return .= "<a href='#' onClick=\"my_submit('save_proyecto','frm_proyecto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
			
			$my_return .= "</th>";
			
			$my_return .= "</tr>";
		}
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Nombre Del Proyecto</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'><input name='pro_nom' value='$pro_nom' style='width:300px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Proyecto" ) . "\"></td>";
		
		$my_return .= "<td align='left'><strong>Codigo Asignado</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		if (! isset ( $pro_id ) || $pro_id == "") {
			
			$pro_id = "";
		
		}
		
		$my_return .= "<td colspan='2' align='left'><input name='pro_id' value='$pro_id' style='width:150px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el CODIGO del Proyecto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Tipo de Contrato</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<div id=\"pro_tie\">";
		
		$my_return .= "\n<select name='pro_tie'>\n";
		
		$m_tie = array ("H" => "Plazo Fijo", "D" => "Directa", "R" => "Reembolso" );
		
		foreach ( $m_tie as $indice => $contenido ) {
			
			$selected = "";
			
			if (isset ( $pro_tie ) && $pro_tie == $indice)
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
		
		}
		
		$my_return .= "</select>\n";
		
		$my_return .= "</div>";
		
		$my_return .= "</td>";
		
		$my_return .= "<td align='left'><strong>Nro Contrato</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'><input name='pro_con' style='width:150px;' value='$pro_con' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Número de Contrato del Proyecto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		/************REPONSABLE DEL PROYECTO******************/
		
		
		
		$uso_cor_cod=$dbx->getval ("uso_cor_cod" ,"SELECT uso_cor_cod FROM proyecto_responsables WHERE uso_pro_cod=$pro_cod " );
		if(!isset($uso_cor_cod) || $uso_cor_cod=="")
			$responsable="Supervisor NO asignado.";
		else
		{
			$consulta = "SELECT su.usu_cod,CONCAT(su.usu_nom,' ',validarTexto(su.usu_app),' ',validarTexto(su.usu_apm ) ) AS nombre 
			FROM seg_usuarios su WHERE su.usu_cod=$uso_cor_cod";
			$responsable=$dbx->getval("nombre",$consulta);
			if(!isset($responsable) || $responsable=="")
				$responsable="Ocurrio un error al tratar de obtener al supervisor del proyecto.";
		}
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>&nbsp;</strong></td>";
		
		$my_return .= "<td align='left'><strong></strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		/*$my_return .= "<div id=\"gru_cod\">";
		
		if ($dbx->query ( "SELECT * FROM seg_grupos ORDER BY gru_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='gru_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Grupo" ) . "\"  onChange=\"xajax_load_usuarios_supervisores(this.value,$pro_usu_cod)\" >\n";
			
			$my_return .= "<option selected='selected' value=''></option>";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "gru_cod" ) . "'>" . $dbx->field ( "gru_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
		
		}
		
		$my_return .= "</div>";*/
		
		$my_return .= "</td>";
		$my_return .= "<td align='left'><strong>Usuario Supervisor</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td>";
		
		$my_return .= "$responsable";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		/*************************************/
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Unidad de Programas</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<div id=\"pro_ate_cod\">";
		
		if ($dbx->query ( "SELECT * FROM area_tematica ORDER BY ate_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='pro_ate_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione la Unidad de Programas" ) . "\">\n";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $pro_ate_cod ) && $pro_ate_cod == $dbx->field ( "ate_cod" ))
					$selected = "selected='selected'";
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "ate_cod" ) . "'>" . $dbx->field ( "ate_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
			
			$my_return .= "<h1>No se encuentran los datos de Unidad de Programas</h1>";
		
		}
		
		$my_return .= "</div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Componente</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<div id=\"pro_cmp_cod\">";
		
		if ($dbx->query ( "SELECT * FROM componente ORDER BY cmp_nom ASC" )) 

		{
			
			$my_return .= "\n<select name='pro_cmp_cod' title='mbox' onMouseOver=\"" . get_my_tiptext ( "Seleccione el Componente" ) . "\"  onChange=\"xajax_load_TipoProyectos(this.value)\" >\n";
			
			$my_return .= "<option selected='selected' value=''></option>";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $pro_cmp_cod ) && $pro_cmp_cod == $dbx->field ( "cmp_cod" )) {
					$selected = "selected='selected'";
					$objResponse->call ( "xajax_load_TipoProyectos($pro_cmp_cod,$pro_pti_cod)" );
				}
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "cmp_cod" ) . "'>" . $dbx->field ( "cmp_nom" ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
		
		}
		
		$my_return .= "</div>";
		
		$my_return .= "</td>";
		$my_return .= "<td align='left'><strong>Tipo de Proyecto</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td>";
		
		$my_return .= "<div id=\"divTipoProyecto\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Estado</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<div id=\"pro_sta\">";
		
		$my_return .= "\n<select name='pro_sta' onChange=\"javascript:xajax_load_subestados(this.value);\">\n";
		
		$m_sta ["-2"] = "  ";
		
		$m_sta ["-1"] = "En Proceso";
		
		$m_sta ["1"] = "En Ejecucion";
		
		$m_sta ["0"] = "Concluido";
		
		foreach ( $m_sta as $indice => $valor ) {
			
			$selected = "";
			
			if (isset ( $pro_sta ) && $pro_sta == $indice) {
				
				$selected = "selected='selected'";
				
				//$objResponse->call ( "setTimeout('xajax_load_subestados($pro_sta)', 10)" );
			
			}
			
			$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $valor . "</option>";
		
		}
		$objResponse->call ( "xajax_load_subestados($pro_sta,$sub_cod)" );
		$my_return .= "</select>\n";
		
		$my_return .= "</div>";
		
		$my_return .= "</td>";
		
		$my_return .= "<td align='left'><strong>Sub-Estado</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$my_return .= "<div id=\"div_subestado\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Costo del Proyecto</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'><input name='pro_cos' value='$pro_cos' onKeyPress='return vDecimal(event);' value=0 style='width:100px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Costo del Proyecto" ) . "\"></td>";
		
		$my_return .= "<td align='left'><strong>Monto de Aporte</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'><input name='pro_apo' value='$pro_apo' onKeyPress='return vDecimal(event);' value=0 style='width:100px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Aporte del Proyecto" ) . "\"></td>";
		
		$my_return .= "</tr>";
		
		$pro_tca = number_format ( $pro_tca, 2 );
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Tipo de Cambio</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'><input name='pro_tca' value='$pro_tca' onKeyPress='return vDecimal(event);' value=0 style='width:100px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el Tipo de cambio Bs/\$us " ) . "\">Bs/\$us</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Programa</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong></td>";
		
		$my_return .= "<td colspan='2' align='left'>";
		
		$dby = new MySQL ( );
		
		if ($dby->query ( "SELECT pgr_cod,pgr_nom FROM programa ORDER BY pgr_nom" )) {
			
			$my_return .= "\n<select name='pro_pgr_cod' onMouseOver=\"" . get_my_tiptext ( "<strong>Si se cambia el PROGRAMA y se guardan los cambios, todas las <br/>cadenas relacionadas desapareceran, debido a que no puede exisitir cadenas <br/>mescladas que pertenescan a distintos programas.</strong>" ) . "\">\n";
			
			while ( $dby->get () ) {
				
				$selected = "";
				
				if ($dby->field ( 'pgr_cod' ) == $_SESSION ["proyecto"] ["pro_pgr_cod"]) {
					
					$selected = "selected='selected'";
				
				}
				
				$my_return .= "<option " . $selected . " value='" . $dby->field ( 'pgr_cod' ) . "'>" . $dby->field ( 'pgr_nom' ) . "</option>";
			
			}
			$my_return .= "</select>\n";
		} else
			$my_return .= "No hay programas";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<strong>Fechas del Proyecto:</strong>";
		
		$my_return .= "</td>";
		
		$my_return .= load_fechasProyectoExistente ( $pro_cod );
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<strong>Resumen del Proyecto:</strong>";
		
		$my_return .= "&nbsp;<input type='checkbox' name='checker' onclick=\"javascript:xajax_load_resumen(this.checked,$pro_cod);\">";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong></strong></td>";
		
		$my_return .= "<td align='left'><strong></strong></td>";
		
		$my_return .= "<td colspan='20'>";
		
		$my_return .= "<div id=\"divresumen\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<strong>Objetivo Principal:</strong>";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type='checkbox' name='checker' onclick=\"javascript:xajax_load_objetivo_principal(this.checked,$pro_cod);\">";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong></strong></td>";
		
		$my_return .= "<td align='left'><strong></strong></td>";
		
		$my_return .= "<td colspan='20'>";
		
		$my_return .= "<div id=\"divobjetivoprincipal\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<strong>Obetivos Especificos:</strong>";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;<input type='checkbox' name='checker' onclick=\"javascript:xajax_load_objetivos_especificos(this.checked,$pro_cod);\">";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong></strong></td>";
		
		$my_return .= "<td align='left'><strong></strong></td>";
		
		$my_return .= "<td colspan='20'>";
		
		$my_return .= "<div id=\"divobjetivosespecificos\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<strong>Proyecto Padre:</strong>";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type='checkbox' name='checker' onclick=\"javascript:xajax_load_proyectos_padre(this.checked,$pro_cod);\">";
		
		$my_return .= "</td>";
		
		$my_return .= "<td colspan='20'>";
		
		$my_return .= "<div id=\"divproyectospadres\"></div>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table></form>";
		
		$my_return .= "</td></tr></table></fieldset>";
		
		/*if (isset ( $pro_usu_cod ))
			$objResponse->call ( "xajax_load_usuarios_supervisores(-1,$pro_usu_cod)" );*/
	
	} else {
		
		$my_return .= "<h4>No se pueden cargar los datos del proyecto</h4>";
		if($dbx->str_error!="")
			logError("cargar_generales","ERROR:PROYECTO004","Ocurrio un error al cargar el proyecto[".$dbx->str_error."]");
	
	}
	
	$objResponse->assign ( "divGenerales", "innerHTML",  $my_return  );
	
	return $objResponse;

}

/*----------------------------------------------------------------
	--------------------LISTA DE CADENAS*/
$xajax->registerFunction ( "cargar_proyecto_cadenas" );

function cargar_proyecto_cadenas($pro_cod) {
	$ind = 1;
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$my_return = "";
	
	if ($dbx->get ( "SELECT pro_nom,pro_pgr_cod FROM proyecto WHERE pro_cod=" . $pro_cod )) {
		
		$pro_pgr_cod = $dbx->field ( 'pro_pgr_cod' );
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th align='left' width='100%'>CADENAS</th>";
		
		if (check_access_opc ( 109 ) == TRUE) {
			$my_return .= "<td align='right'><input onClick=\"xajax_edit_cadena_proyecto($pro_cod,-1,$pro_pgr_cod,-1,-1);\" align='right' class='my_button' type='button' value='Agregar Cadena(+)' /></td>";
		
		}
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		$my_return .= "<th>Cadena</th>";
		
		if (check_access_opc ( 110 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
		
		}
		
		if (check_access_opc ( 111 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
		
		}
		
		$my_return .= "</tr>";
		
		$my_query = "SELECT pc.*,ca.cad_nom FROM  
				proyecto_cadena pc, cadena ca WHERE ca.cad_cod=pc.pca_cad_cod AND pc.`pca_pro_cod`=$pro_cod";
		
		if ($dbx->query ( $my_query )) 

		{
			
			$n = 1;
			
			while ( $dbx->get () ) 

			{
				$pca_cod = $dbx->field ( "pca_cod" );
				
				$cadena_cod = $dbx->field ( "pca_cad_cod" );
				
				$cadena_nom = $dbx->field ( "cad_nom" );
				
				$my_return .= "<tr id='pca_cod'" . $cadena_cod . ">";
				
				$my_return .= "<td align='center'>" . $n . "</td>";
				
				$my_return .= "<td align='left'>" . $cadena_nom . "</td>";
				
				if (check_access_opc ( 110 ) == TRUE) 

				{
					
					$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar Cadena: " . $cadena_nom ) . "\" onclick='xajax_edit_cadena_proyecto($pro_cod,$pca_cod,$pro_pgr_cod,$n,$cadena_cod);'><img src='images/editar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_modificar</td>";
				
				}
				
				if (check_access_opc ( 111 ) == TRUE) 

				{
					
					$link_eliminars = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar Cadena: " . $cadena_nom ) . "\" onclick='xajax_conf_del_cadena_proyecto($pro_cod,$pca_cod,$pro_pgr_cod,$n,$cadena_cod);'><img src='images/eliminar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_eliminars</td>";
				
				}
				
				$my_return .= "</tr>";
				
				$n ++;
			
			}
		} else {
			
			$my_return .= "<tr><td>No se tiene los datos de Cadenas para este Proyecto</td></tr>";
		
		}
		
		$my_return .= "</table>";
		
		$my_return .= "</br>";
		
		$my_return .= "</br>";
	
	} else {
		
		$my_return .= "No se encontraron los datos de proyecto necesarios para cargar la parte de documentos";
	
	}
	
	$objResponse->assign ( "divProgramaCadenas", "innerHTML",  ( $my_return ) );
	
	return $objResponse;

}

/*----------------------------------------------------------------
	-------------------Oferentes demandantes*/
$xajax->registerFunction ( "cargar_proyecto_ofer_dem" );

function cargar_proyecto_ofer_dem($pro_cod, $ind) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$my_return = "";
	
	if ($dbx->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=" . $pro_cod )) {
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th align='left' width='70%'>OFERENTES / DEMANDANTES</th>";
		if (check_access_opc ( 112 ) == TRUE) {
			$my_return .= "<td align='right'><input onClick=\"xajax_edit_oferente_proyecto(0,$pro_cod,0);\" align='right' class='my_button' type='button' value='Agregar Oferente(+)' /></td>";
		}
		if (check_access_opc ( 115 ) == TRUE) {
			$my_return .= "<td align='right'><input onClick=\"xajax_edit_demandante_proyecto(0,$pro_cod,0);\" align='right' class='my_button' type='button' value='Agregar Demandante(+)' /></td>";
		}
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		
		$my_return .= "<th width='40%'>Oferente</th>";
		
		if (check_access_opc ( 113 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
		
		}
		
		if (check_access_opc ( 114 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
		
		}
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		$my_return .= "<th>Demandante</th>";
		
		if (check_access_opc ( 116 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
		
		}
		
		if (check_access_opc ( 117 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
		
		}
		
		$my_return .= "</tr>";
		
		$my_query = "SELECT pro.`pro_ofe_cod`,co.`con_nom` FROM proyecto pro, 
				contacto co WHERE co.`con_cod`=pro.`pro_ofe_cod` AND pro.`pro_cod`=$pro_cod";
		
		if ($dbx->query ( $my_query )) 

		{
			
			$n = 1;
			
			while ( $dbx->get () ) 

			{
				
				$oferente_cod = $dbx->field ( "pro_ofe_cod" );
				
				$oferente = $dbx->field ( "con_nom" );
				
				$my_return .= "<tr id='fin_cod_'" . $oferente_cod . ">";
				
				$my_return .= "<td align='center'>" . $n . "</td>";
				
				$my_return .= "<td align='left'><a href='#' class='mi_a' onclick='javascript:mostrarContactos($oferente_cod)'>" . $oferente . "</a></td>";
				
				if (check_access_opc ( 113 ) == TRUE) 

				{
					
					$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el Oferente: " . $demandante ) . "\" onclick='xajax_edit_oferente_proyecto($oferente_cod,$pro_cod,$n);'><img src='images/editar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_modificar</td>";
				
				}
				
				if (check_access_opc ( 114 ) == TRUE) 

				{
					
					$link_eliminars = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar el Oferente: " . $financiador ) . "\" onclick='xajax_conf_del_oferente_proyecto($oferente_cod,$pro_cod,$n);'><img src='images/eliminar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_eliminars</td>";
				
				}
				
				$my_return .= "</tr>";
				
				$n ++;
			
			}
		} else {
			
			$my_return .= "<tr><td>No se tiene los datos Oferentes para este Proyecto</td></tr>";
		
		}
		
		$my_query = "SELECT proyecto_demandante.*,contacto.con_nom,contacto.con_cod FROM proyecto_demandante, contacto
						WHERE proyecto_demandante.pde_pro_cod=$pro_cod AND proyecto_demandante.`pde_dem_cod`=contacto.con_cod";
		
		if ($dbx->query ( $my_query )) 

		{
			
			$n = 1;
			
			while ( $dbx->get () ) 

			{
				
				$deman_cod = $dbx->field ( "pde_cod" );
				
				$demandante = $dbx->field ( "con_nom" );
				
				$my_return .= "<tr id='fin_cod_'" . $deman_cod . ">";
				$my_return .= "<td align='center'>&nbsp;</td>";
				$my_return .= "<td align='center'>&nbsp;</td>";
				$my_return .= "<td align='center'>&nbsp;</td>";
				$my_return .= "<td align='center'>&nbsp;</td>";
				
				$my_return .= "<td align='center'>" . $n . "</td>";
				
				$my_return .= "<td align='left'><a href='#' class='mi_a' onclick='javascript:mostrarContactos(" . $dbx->field ( 'con_cod' ) . ")'>" . $demandante . "</a></td>";
				
				if (check_access_opc ( 116 ) == TRUE) 

				{
					
					$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el Demandante: " . $demandante ) . "\" onclick='xajax_edit_demandante_proyecto($deman_cod,$pro_cod,$n);'><img src='images/editar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_modificar</td>";
				
				}
				
				if (check_access_opc ( 117 ) == TRUE) 

				{
					
					$link_eliminars = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar el Demandante: " . $financiador ) . "\" onclick='xajax_conf_del_demandante_proyecto($deman_cod,$pro_cod,$n);'><img src='images/eliminar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_eliminars</td>";
				
				}
				
				$my_return .= "</tr>";
				
				$n ++;
			
			}
		} else {
			
			$my_return .= "<tr><td>No se tiene los datos Demandantes a este Proyecto</td></tr>";
		
		}
		
		$my_return .= "</table>";
		
		$my_return .= "</br>";
		
		$my_return .= "</br>";
	
	} else {
		
		$my_return .= "No se encontraron los datos de proyecto necesarios para cargar la parte de documentos";
	
	}
	
	$objResponse->assign ( "divOferenteDemandante", "innerHTML", $my_return );
	
	return $objResponse;

}

/*------------------------------------------------------------

	Elimina un registro

	------------------------------------------------------------*/

$xajax->registerFunction ( "del_proyecto_no_municipios" );

function del_proyecto_no_municipios() 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	return $objResponse;

}

/*------------------------------------------------------------

	Elimina un registro

	------------------------------------------------------------*/

$xajax->registerFunction ( "del_proyecto" );

function del_proyecto($pro_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (! $dbx->delete ( "proyecto", "pro_cod=" . $pro_cod )) 

	{
		
		$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL PROYECTO: " ) . $pro_cod );
		
		$objResponse->alert ( $dbx->str_error );
	
	} 

	else 

	{
		
		$objResponse->script ( "is_set_municipios=true;" );
		
		$objResponse->redirect ( "index.php" );
	
	}
	
	return $objResponse;

}

/*------------------------------------------------------------

	Confirmación para eliminar un registro

	-----------------------------------------------------------*/

$xajax->registerFunction ( "conf_del_proyecto" );

function conf_del_proyecto($pro_cod) 

{
	
	global $str_path_inc;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 52 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR Proyectos!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$pro_nom = "";
		
		if ($dbx->get ( "SELECT * FROM proyecto WHERE pro_cod=" . $pro_cod )) 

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
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_proyecto(" . $pro_cod . ")\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}

function actualizarPorcentajeFinanciamiento($pro_cod, $objResponse) {
	$dbx = new MySQL ( );
	
	/*$query = "SELECT ROUND(((SUM(tc.`tra_mon`))*100/pf.pfi_mon),0) AS porcentaje
						FROM proyecto p, proyecto_financiador pf, planificacion_pago pp,pago pag, `transaccion_contable` tc,contacto c
						WHERE pf.`pfi_fin_cod`=c.`con_cod` AND pag.`pag_plp_cod`=pp.`plp_cod` AND pag.`pag_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1
						AND pp.`plp_pfi_cod`=pf.`pfi_cod` AND pf.`pfi_pro_cod`=p.`pro_cod` AND p.pro_cod=$pro_cod 
						GROUP BY p.pro_id ORDER BY p.pro_id";*/

	$query_planificado="SELECT SUM(pp.`plp_mon`) AS planificado

				FROM proyecto p, proyecto_financiador pf, planificacion_pago pp,contacto c
				WHERE pf.`pfi_fin_cod`=c.`con_cod` 
				AND pp.`plp_pfi_cod`=pf.`pfi_cod` AND pf.`pfi_pro_cod`=p.`pro_cod`
				AND p.pro_cod=$pro_cod
				ORDER BY p.pro_id";
						
	$query_ejectutado = "
				SELECT SUM(tc.`tra_mon`) AS ejecutado
				FROM proyecto p, proyecto_financiador pf, planificacion_pago pp,pago pag, `transaccion_contable` tc,contacto c
				WHERE pf.`pfi_fin_cod`=c.`con_cod` AND pag.`pag_plp_cod`=pp.`plp_cod` AND pag.`pag_tra_cod`=tc.`tra_cod`
				AND tc.`tra_est`=1
				AND pp.`plp_pfi_cod`=pf.`pfi_cod` AND pf.`pfi_pro_cod`=p.`pro_cod`
				AND p.pro_cod=$pro_cod
				ORDER BY p.pro_id";
	$planificado=$dbx->getval("planificado",$query_planificado);
	$ejecutado=$dbx->getval("ejecutado",$query_ejectutado);
	$porcentaje=0;
	if(!isset($planificado))
		$planificado=0;
	if(!isset($ejecutado))
		$ejecutado=0;
	if($planificado!=0)
		$porcentaje=round($ejecutado*100/$planificado,0);
	
	
	$dbx->update ( "proyecto", "pro_cod=" . $pro_cod );
	$dbx->edit ( "pro_fin", htmlentities ( utf8_decode ( $porcentaje ) ) );
	if (! $dbx->update ()) {
		$objResponse->alert ( "No se pudo actualizarlos porcentaje financiero." );
		logError("actualizarPorcentajeFinanciamiento","ERROR:PROYECTO013","No se pudo actualizarlos porcentaje financiero",NULL,NULL,$dbx->str_error,$dbx->sql);
	}

}

function actualizarPorcentajeFinancAportes($pro_cod, $objResponse) {
	$dbx = new MySQL ( );
	$dby = new MySQL ( );
	
	$query_ejecutado="SELECT SUM(tc.`tra_mon`)AS ejecutado
		FROM planificacion_aporte pa,aporte a,transaccion_contable tc
		WHERE a.`apo_pap_cod`=pa.`pap_cod` AND a.`apo_tra_cod`=tc.tra_cod AND tc.`tra_est`=1 AND pa.`pap_pro_cod`=$pro_cod";
	$query_planificado="SELECT SUM(pa.`pap_mon`)AS planificado
		FROM planificacion_aporte pa
		WHERE pa.`pap_pro_cod`=$pro_cod";
	
	$ejecutado = $dby->getval ( "ejecutado", "$query_ejecutado" );
				
	$planificado = $dby->getval ( "planificado", "$query_planificado" );
	
	$porcentaje=0;
	if(!isset($planificado))
		$planificado=0;
	if(!isset($ejecutado))
		$ejecutado=0;
	if($planificado!=0)
		$porcentaje=round($ejecutado*100/$planificado,0);
	
	
		
	$dbx->update ( "proyecto", "pro_cod=" . $pro_cod );
	$dbx->edit ( "pro_fap", htmlentities ( utf8_decode ( $porcentaje ) ) );
	if (! $dbx->update ()) {
		$objResponse->alert ( "No se pudo actualizarlos porcentaje de aportes:\n" );
		logError("actualizarPorcentajeFinancAportes","ERROR:PROYECTO012","No se pudo actualizarlos porcentaje de aportes",NULL,NULL,$dbx->str_error,$dbx->sql);
	} else {
	
	}

}


function getTotalPago($pro_cod,$cod_financiador_actual)
{
	$montoalmacenadopago_individual = $dby->getval ( "suma_ind", "SELECT SUM(plp_mon) AS suma_ind FROM proyecto_financiador,planificacion_pago
													WHERE proyecto_financiador.pfi_cod=planificacion_pago.plp_pfi_cod
													AND proyecto_financiador.pfi_pro_cod=$pro_cod AND planificacion_pago.plp_est=1 AND planificacion_pago.plp_pfi_cod=$cod_financiador_actual" );
	return $montoalmacenadopago_individual;
}
?>