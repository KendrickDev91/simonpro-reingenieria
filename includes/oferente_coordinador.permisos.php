<?php

$xajax->registerFunction ( "asignar_responsables" );

function asignar_responsables($page = -1, $orden = "ofer_nom", $tipo = "ASC") 
{	
	$objResponse = new xajaxResponse ( );
	
	
	$dbx = new MySql ( );

	
	
	if ($page > 0) {
		$_SESSION ["asign_respon"] = $page;
	}
	
	if (! isset ( $_SESSION ["asign_respon"] )) {
		$_SESSION ["asign_respon"] = 1;
	}
	
	
	$dbx = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	
	
	$dbx->page_size = 10;
	
	$dbx->page = $_SESSION ["asign_respon"];
	
	
	
	$my_return = "";
	
	
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		
		$my_return .= "<th align='left' width='100%'>ASIGNACIÓN DE RESPONSABLES DE PROYECTOS</th>";
		$tipo_consulta="0";
		$nom_bot="Asignar responsables(+)";
		
		
		
		$my_return .= "<td align='right'><input onClick=\"xajax_asignar_responsabilidad();\" align='right' class='my_button' type='button' value='$nom_bot' /></td>";
		
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		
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
		
		/*PROYECTO*/
			
			$my_return .= "<th width='30%' >";
			
			if ($orden == "p.pro_nom") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'p.pro_nom','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>Proyecto</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'p.pro_nom','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>Proyecto</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
		
		/*OFERENTE*/
			
			$my_return .= "<th>";
			
			if ($orden == "usu_nom") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'ofer_nom','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>Oferente</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'ofer_nom','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>Oferente</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
		/*FECHA INGRESO OFERENTE*/
			
			$my_return .= "<th>";
			
			if ($orden == "su.usu_fei") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'ofer_usu_fei','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>Fecha que Ingreso</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'ofer_usu_fei','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>Ultim.Fec. Ingreso</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
		/********************************************************/	
			
		/*COORDINADOR*/
			
			$my_return .= "<th>";
			
			if ($orden == "usu_nom") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'coor_nom','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>Coordinador</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'coor_nom','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>Coordinador</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
		/*FECHA INGRESO COORDINADOR*/
			
			$my_return .= "<th>";
			
			if ($orden == "su.usu_fei") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'coor_usu_fei','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>Fecha que Ingreso</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'coor_usu_fei','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>Ultim.Fec. Ingreso</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
		/********************************************************/	
			
		/*GERENTE*/
			
			$my_return .= "<th>";
			
			if ($orden == "usu_nom") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'gere_nom','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>Gerente</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'gere_nom','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>Gerente</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
		/*FECHA INGRESO GERENTE*/
			
			$my_return .= "<th>";
			
			if ($orden == "su.usu_fei") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'gere_usu_fei','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>Fecha que Ingreso</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'gere_usu_fei','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>Ultim.Fec. Ingreso</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
		/********************************************************/	
		/*DIRECTOR*/
			
			$my_return .= "<th>";
			
			if ($orden == "usu_nom") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'dire_nom','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>Director</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'dire_nom','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>Director</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
		/*FECHA INGRESO OFERENTE*/
			
			$my_return .= "<th>";
			
			if ($orden == "su.usu_fei") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'dire_usu_fei','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>Fecha que Ingreso</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_asignar_responsables(" . $_SESSION ["asign_respon"] . ",'dire_usu_fei','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>Ultim.Fec. Ingreso</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
		/********************************************************/	
		
		

		
		
		$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
		
		
		$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
		
		
				
		$my_return .= "</tr>";
		
		
		$consulta="SELECT pr.`uso_cod`,
				buscarUsuario(pr.uso_ofe_cod) as oferente,
				buscarUsuario(pr.uso_cor_cod) as coordinador,
				buscarUsuario(pr.uso_ger_cod) as gerente,
				buscarUsuario(pr.uso_dir_cod) as director,
				
				
				p.pro_nom,p.pro_id,getFechaInicioResponsable(pr.uso_ofe_cod) as fec_ini_ofer,
				getFechaInicioResponsable(pr.uso_cor_cod) as fec_ini_coor,
				getFechaInicioResponsable(pr.uso_ger_cod) as fec_ini_gere,
				getFechaInicioResponsable(pr.uso_dir_cod) as fec_ini_dire
				FROM proyecto_responsables pr,proyecto p
				WHERE pr.`uso_pro_cod`=p.`pro_cod`";
		
		//$consulta.=" ofer.`usu_cod`=pr.`uso_ofe_cod` AND ";
		//$consulta.=" coor.`usu_cod`=pr.`uso_cor_cod` AND ";
		//$consulta.=" gere.`usu_cod`=pr.`uso_ger_cod` AND ";
		//$consulta.=" dire.`usu_cod`=pr.`uso_dir_cod` AND ";
				
		//$consulta.=" p.`pro_cod`=pr.`uso_pro_cod`   GROUP BY pr.`uso_cod` ORDER BY $orden  $tipo";
		
		//$objResponse->alert("$consulta");
		
			
		if ($dbx->query ( $consulta )) 
		{
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			while ( $dbx->get () ) {
				$uso_cod=$dbx->field('uso_cod');
				$ofer_nom=$dbx->field('oferente');
				$coor_nom=$dbx->field('coordinador');
				$gere_nom=$dbx->field('gerente');
				$dire_nom=$dbx->field('director');
				$pro_nom=$dbx->field('pro_nom');
				$pro_id=$dbx->field('pro_id');
				
				$pro_nom="($pro_id) $pro_nom";
				
				
				$ofer_usu_fei=$dbx->field('fec_ini_ofer');
				$coor_usu_fei=$dbx->field('fec_ini_coor');
				$gere_usu_fei=$dbx->field('fec_ini_gere');
				$dire_usu_fei=$dbx->field('fec_ini_dire');
				
				$my_return .= "<td class='tdCenter'>$n</td>";
				$my_return .= "<td >$pro_nom</td>";
				$my_return .= "<td class='tdCenter'>$ofer_nom</td>";
				$my_return .= "<td class='tdCenter'>".formatoFechaBoliviano($ofer_usu_fei)."</td>";
				$my_return .= "<td class='tdCenter'>$coor_nom</td>";
				$my_return .= "<td class='tdCenter'>".formatoFechaBoliviano($coor_usu_fei)."</td>";
				$my_return .= "<td class='tdCenter'>$gere_nom</td>";
				$my_return .= "<td class='tdCenter'>".formatoFechaBoliviano($gere_usu_fei)."</td>";
				$my_return .= "<td class='tdCenter'>$dire_nom</td>";
				$my_return .= "<td class='tdCenter'>".formatoFechaBoliviano($dire_usu_fei)."</td>";
				
				
				
				$link_modificar = "<span class='my_href'  onclick='xajax_asignar_responsabilidad($uso_cod);'><img src='images/editar.gif' border='0' /></span>";
					
				$my_return .= "<td class='tdCenter'>$link_modificar</td>";
				
				
				
				$link_eliminar = "<span class='my_href'  onclick='xajax_conf_del_asignar_responsabilidad($n,$uso_cod);'><img src='images/eliminar.gif' border='0' /></span>";
					
				$my_return .= "<td class='tdCenter'>$link_eliminar</td>";
				
				
				$my_return .= "</tr>";
				
				$n ++;
			
			}
		
		} else {
			
			$my_return .= "<tr><td>No se encontraron proyectos asignados.</td></tr>";
		
		}
		
		$my_return .= "</table>";
		
		
		
		
		$_SESSION ["asign_respon"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["asign_respon"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["asign_respon"] - 1) ) . "\" href='#' onclick=\"xajax_asignar_responsables(" . ($_SESSION ["asign_respon"] - 1) . ",'$orden','$tipo')\"><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["asign_respon"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["asign_respon"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["asign_respon"] + 1) ) . "\" href='#' onclick=\"xajax_asignar_responsables(" . ($_SESSION ["asign_respon"] + 1) . ",'$orden','$tipo')\"><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			$my_return .= "<br /><br />";
			
			$my_return .= "<fieldset class=\"field_view\">";
			
			$my_return .= "<div id=\"div_pag\">" . $my_paginate . "</div>";
			
			$my_return .= "</fieldset>";
		
		$my_return .= "</br>";
		
		$my_return .= "</br>";
	
	$objResponse->clear ( "div_view_alerta_proceso", "innerHTML" );
	
	
	$objResponse->assign ( "div_view", "innerHTML", $my_return );
	
	return $objResponse;

}


/**********************************************************************************************************/


/**********************************************************************************************************/
/***********************************ASIGNAR PROYECTO**************************************************/

$xajax->registerFunction ( "asignar_responsabilidad" );

function asignar_responsabilidad($uso_cod) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$my_return = "";
	
	$my_return .= "<form name=\"frm_usuario_proyecto\" id=\"frm_usuario_proyecto\" onSubmit=\"return false;\">";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	
	$my_return .= "<th colspan='2'>ASIGNAR RESPONSABLES</th>";

	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2' align='right'>";
	
	$my_return .= "<a href='#' onClick=\"my_submit('save_asignar_responsabilidad','frm_usuario_proyecto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
	$my_return .= "</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr><td><table  cellpadding='0' cellspacing='0' class='table_box'>";
	
	$my_return .= "<tr><td>";
	
	
	$tit_ofe = "Oferente";
	$tit_cor = "Coordinador";
	$tit_ger = "Gerente";
	$tit_dir = "Director";
	if (isset ( $uso_cod )) {
		$my_return .= "<input name='uso_cod' type='hidden' value='$uso_cod'>";
		
		if ($dbx->get ( "SELECT * FROM proyecto_responsables WHERE uso_cod=$uso_cod" )) {
			$uso_ofe_cod = $dbx->field ( 'uso_ofe_cod' );
			$uso_cor_cod = $dbx->field ( 'uso_cor_cod' );
			$uso_ger_cod = $dbx->field ( 'uso_ger_cod' );
			$uso_dir_cod = $dbx->field ( 'uso_dir_cod' );
			$uso_pro_cod = $dbx->field ( 'uso_pro_cod' );
			$tit_ofe = $dbx->field ( 'uso_ofe_des' );
			$tit_cor = $dbx->field ( 'uso_cor_des' );
			$tit_ger = $dbx->field ( 'uso_ger_des' );
			$tit_dir = $dbx->field ( 'uso_dir_des' );
			
			
		}
	
	}

	$data_usu_ofer=getUsuariosGrupo('Oferente');
	$data_usu_coor=getUsuariosGrupo('Coordinador');
	$data_usu_gere=getUsuariosGrupo('Gerente');
	$data_usu_dire=getUsuariosGrupo('Director');
	
	/************OFERENTES**********************/
	$my_return .= "<table  cellpadding='0' cellspacing='0' class='table_box'>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Oferentes:</strong> </td>";
	
	$my_return .= "<td>";
	
	if (count($data_usu_ofer)>0) 
	{	
		$my_return.= "<select name='uso_ofe_cod' title='box' style='width:180px;' onMouseOver=\"" . get_my_tiptext ( "Seleccione un Usuario del Grupo de Oferentes" ) . "\">";
		$my_return .= "<option  value=''></option>";
		
		foreach ($data_usu_ofer as $index=>$valor)
		{
			
			$selected = "";
			
			if (isset ( $uso_ofe_cod ) && $uso_ofe_cod == $valor['usu_cod'])
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $valor['usu_cod'] . "'>" . $valor['usu_nombre'] . "</option>";
		}
		$my_return .= "</select>";
		$my_return.="</td><td>Titulo Oferente</td><td><input  name='uso_ofe_des' type='text' value='$tit_ofe'/></td>";
	} 
	else 
	{
		$my_return .= "&nbsp;</td><td>No existen Oferentes registrados.";
	}
	

	$my_return .= "</td></tr>";
	/*****************************************/
	/************COORDIANDORES**********************/
	
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Coordinador:</strong> </td>";
	
	$my_return .= "<td>";
	
	if (count($data_usu_coor)>0) 
	{	
		$my_return.= "<select name='uso_cor_cod' title='box' style='width:180px;' nMouseOver=\"" . get_my_tiptext ( "Seleccione un Usuario del Grupo de Coordiandores" ) . "\">";
		$my_return .= "<option  value=''></option>";
		
		foreach ($data_usu_coor as $index=>$valor)
		{
			
			$selected = "";
			
			if (isset ( $uso_cor_cod ) && $uso_cor_cod == $valor['usu_cod'])
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $valor['usu_cod'] . "'>" . $valor['usu_nombre'] . "</option>";
		}
		$my_return .= "</select>";
		$my_return.="</td><td>Titulo Coordinador</td><td> <input  name='uso_cor_des' type='text' value='$tit_cor'/></td>";
	} 
	else 
	{
		$my_return .= "&nbsp;</td><td>No existen Coordinadores registrados.";
	}
	

	$my_return .= "</td></tr>";
	/*****************************************/
	/************GERENTES**********************/

	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Gerente:</strong> </td>";
	
	$my_return .= "<td>";
	
	if (count($data_usu_gere)>0) 
	{	
		$my_return.= "<select name='uso_ger_cod' title='box' style='width:180px;' onMouseOver=\"" . get_my_tiptext ( "Seleccione un Usuario del Grupo Gerentes" ) . "\">";
		$my_return .= "<option  value=''></option>";
		
		foreach ($data_usu_gere as $index=>$valor)
		{
			
			$selected = "";
			
			if (isset ( $uso_ger_cod ) && $uso_ger_cod == $valor['usu_cod'])
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $valor['usu_cod'] . "'>" . $valor['usu_nombre'] . "</option>";
		}
		$my_return .= "</select>";
		$my_return.="</td><td>Titulo Gerente</td><td> <input  name='uso_ger_des' type='text' value='$tit_ger'/></td>";
	} 
	else 
	{
		$my_return .= "&nbsp;</td><td>No existen Gerentes registrados.";
	}
	

	$my_return .= "</td></tr>";
	/*****************************************/
	/************DIRECTORES**********************/

	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Director:</strong> </td>";
	
	$my_return .= "<td>";
	
	if (count($data_usu_dire)>0) 
	{	
		$my_return.= "<select name='uso_dir_cod' title='box' style='width:180px;' onMouseOver=\"" . get_my_tiptext ( "Seleccione un Usuario del Grupo Directores" ) . "\">";
		
		$my_return .= "<option  value=''></option>";
		foreach ($data_usu_dire as $index=>$valor)
		{
			
			$selected = "";
			
			if (isset ( $uso_dir_cod ) && $uso_dir_cod == $valor['usu_cod'])
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $valor['usu_cod'] . "'>" . $valor['usu_nombre'] . "</option>";
		}
		$my_return .= "</select>";
		
		$my_return.="</td><td>Titulo Director</td><td> <input  name='uso_dir_des' type='text' value='$tit_dir'/></td>";
	} 
	else 
	{
		$my_return .= "&nbsp;</td><td>No existen Directores registrados.";
	}
	

	$my_return .= "</td></tr>";
	/*****************************************/
	/*****************PROYECTOS************************/
	
	$my_return .= "<tr><td></td></tr>";
	
	
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left' > <strong>Proyecto:</strong> </td>";
	
	$my_return .= "<td colspan='3'>";
	

	$consulta = "SELECT pro_cod,pro_id,pro_nom FROM proyecto ORDER BY pro_nom";
	
	if ($dbx->query ( $consulta )) 

	{
		
		$my_return.= "<select name='uso_pro_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione un Proyecto" ) . "\">";
		$my_return .= "<option  value=''></option>";
		
		while ( $dbx->get () ) 

		{
			$nombre = "(".$dbx->field ( "pro_id" ).") ".$dbx->field ( "pro_nom" );
			$selected = "";
			
			if (isset ( $uso_pro_cod ) && $uso_pro_cod == $dbx->field ( "pro_cod" ))
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $dbx->field ( "pro_cod" ) . "'>" . redimensinarTexto($nombre) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
	
	} 

	else 

	{
		
		$my_return .= "No existen Proyectos.";
	}
	

	$my_return .= "</td></tr>";
	
	
	
	$my_return .= "<tr><td>&nbsp;</td></tr>";
	
	
	
	$my_return .= "<tr><td>&nbsp;</td></tr>";
	



	
	$my_return .= "</table>";
	
	
	$my_return .= "</form>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',700,190)" );

	
	return $objResponse;
}

function getUsuariosGrupo($nombre_busqueda)
{
	$dbx=new MySQL();
	$consulta = "SELECT su.`usu_cod`,su.`usu_nom`,su.`usu_app`,su.`usu_apm` FROM `seg_usuarios` su,`seg_usuarios_grupos` sg,seg_grupos sgr
		WHERE sg.`usg_usu_cod`=su.`usu_cod` AND sg.`usg_gru_cod`=sgr.`gru_cod` AND sgr.`gru_nom`='$nombre_busqueda'
                    ORDER BY su.`usu_nom`";
    $usu_data=array();
    if($dbx->query($consulta))
    {
    	while ($dbx->get())
    	{
    		$usu_data[]=array("usu_cod"=>$dbx->field('usu_cod'),"usu_nombre"=>($dbx->field('usu_nom')." ".$dbx->field('usu_app')." ".$dbx->field('usu_apm')));
    	}
    }
    
    return $usu_data;
}




//------------------------------------------------------------


//Guarda o actualiza un registro


//------------------------------------------------------------

$xajax->registerFunction ( "save_asignar_responsabilidad" );

function save_asignar_responsabilidad($data) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$msg_error = "";
	
	$uso_pro_cod = $data ['uso_pro_cod'];
	
	$uso_ofe_cod = $data ['uso_ofe_cod'];
	
	$uso_cor_cod = $data ['uso_cor_cod'];
	
	$uso_ger_cod = $data ['uso_ger_cod'];
	
	$uso_dir_cod = $data ['uso_dir_cod'];
	

	
	if (!isset($uso_pro_cod) || $uso_pro_cod == "")
		$msg_error .= "- Tiene que seleccionar un Proyecto.\n";
	if (!isset($uso_ofe_cod) || $uso_ofe_cod == "")
		unset($data ['uso_ofe_cod']);
	if (!isset($uso_cor_cod) || $uso_cor_cod == "")
		unset($data ['uso_cor_cod']);
	if (!isset($uso_ger_cod) || $uso_ger_cod == "")
		unset($data ['uso_ger_cod']);
	if (!isset($uso_dir_cod) || $uso_dir_cod == "")
		unset($data ['uso_dir_cod']);
		
		
	
	if(!isset($data ['uso_ofe_des']) || $data ['uso_ofe_des']=="")
	{
		$msg_error.="- No ingreso titulo del Oferente\n";
	}
	if(!isset($data ['uso_cor_des']) || $data ['uso_cor_des']=="")
	{
		$msg_error.="- No ingreso titulo del Coordinador\n";
	}
	if(!isset($data ['uso_ger_des']) || $data ['uso_ger_des']=="")
	{
		$msg_error.="- No ingreso titulo del Gerente\n";
	}
	if(!isset($data ['uso_dir_des']) || $data ['uso_dir_des']=="")
	{
		$msg_error.="- No ingreso titulo del Director\n";
	}
	
	
	
	
	
	if(!isset($data['uso_cod']))
	{
		if (isset ( $data ['uso_pro_cod'] ) &&  $dbx->get ( "SELECT ac.`uso_cod` FROM proyecto_responsables ac WHERE  ac.uso_pro_cod=$uso_pro_cod " )) {
			$msg_error .= "- El PROYECTO que selecciono ya fue asignado.\n";
		}
	}	
	
	
	
	if ($msg_error == "") {
		
		$uso_cod = $data ['uso_cod'];
		unset ( $data ['uso_cod'] );
		if (isset ( $uso_cod ) && $uso_cod != "") 
		{
			
			$dbx->update ( "proyecto_responsables", "uso_cod=" . $uso_cod);
			
			foreach ( $data as $index => $value ) 
			{
				$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->update ())
				$msg_error = "No se pudo guardar los cambios realizados.\n" . $dbx->sql;
		
		} else {
			
			$dbx->insert ( "proyecto_responsables" );
			
			foreach ( $data as $index => $value ) {
				$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->insert ())
				$msg_error = "No se pudo guardar los datos seleccionados.\n" . $dbx->sql;
		}
	
	}
	
	if ($msg_error == "") 

	{
		
		$objResponse->call ( "hm('box')" );
		
		$objResponse->clear ( "box", "innerHTML" );

		$objResponse->call ( "setTimeout('xajax_asignar_responsables()', 10)" );
		
	
	} 

	else 

	{
		
		$objResponse->alert ( utf8_encode ( $msg_error ) );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "conf_del_asignar_responsabilidad" );

function conf_del_asignar_responsabilidad($n,$uso_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Desea eliminar la asignación Nro $n" . "?";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_asignar_responsabilidad($n,$uso_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "box", "innerHTML",  $my_return  );
	
	$objResponse->call ( "sm('box',315,70)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "del_asignar_responsabilidad" );

function del_asignar_responsabilidad($n,$uso_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (! $dbx->delete ( "proyecto_responsables", "uso_cod=" . $uso_cod)) {
		
		$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR LA ASIGNACIÓN Nro $n" ) );
		
		$objResponse->alert ( $dbx->str_error );
	
	} else {
		
		
		$objResponse->call ( "setTimeout('xajax_asignar_responsables()', 10)" );

	
	}
	
	return $objResponse;

}

function redimensinarTexto($texto) {
	$texto_aux = "";
	if (strlen ( $texto ) > 80)
		$texto_aux = substr ( $texto, 0, 79 ) . "...";
	else
		$texto_aux = $texto;
	
	return $texto_aux;
}
?>