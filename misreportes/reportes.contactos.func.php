<?php

$xajax->registerFunction ( "cargar_menu_reportes" );
function cargar_menu_reportes() 
{
	$dbx = new MySql ( );	
	$objResponse = new xajaxResponse ( );
	
	$my_title = "";
	if (check_access_opc ( 26 ) == TRUE) {
		$my_title .= "<h2 style='width:80%;'>Reportes</h2>";
		
		$my_title .= "<table  width='80%' class='table' style='padding-left:10px;padding-right:10px;'>";
		
		//@todo Menu de nuevos items 
		/***************************NUEVO*********************************/
		
		unset($_SESSION["current_search"]);
		
		
		$usu_cod=$_SESSION["usuario"]["usu_cod"];
		if($usu_cod!=1)
		{
			$grupos=array();
			
			if($dbx->query("SELECT usg_gru_cod FROM seg_usuarios_grupos  WHERE usg_usu_cod=$usu_cod"))
			{
				while ($dbx->get())
				{
					$grupos[]=$dbx->field("usg_gru_cod");
				}
			}
			
			$addSQL="";
			$esPrimero=TRUE;
			if($grupos>1)
				$addSQL.=" AND (";
			foreach ($grupos as $index=>$valor)
			{
				if($esPrimero)
				{
					$addSQL.=" rgg_gru_cod=$valor ";
					$esPrimero=FALSE;
				}else $addSQL.=" OR rgg_gru_cod=$valor ";
			}
			if($grupos>1)
				$addSQL.=" ) ";
			
			$query="SELECT c.cre_tit,c.cre_cod FROM cabecera_reportes c,reporte_grupo g WHERE c.cre_sta=1  AND g.`rgg_cre_cod`=c.`cre_cod` $addSQL  ORDER BY c.cre_ord";
		}
		else $query="SELECT c.cre_tit,c.cre_cod FROM cabecera_reportes c WHERE c.cre_sta=1 ORDER BY c.cre_ord";
		$contadorReportes=0;
		
		if($dbx->query($query))
		{
			while($dbx->get())
			{
				$contadorReportes++;
				
				$my_title .= "<tr>";
		
				$my_title .= "<td align='left' width='50%' style='border:0 none;'>";
				
				$titulo="";
				
				$titulo="Proyectos por programa y departamento";
				
				$my_title .= "<a href='#' class='mi_a' onClick=\"xajax_selectReport(".$dbx->field('cre_cod').")\">($contadorReportes) ".$dbx->field('cre_tit')."</a>";
				
				$my_title .= "</td>";
				
				$my_title .= "</tr>";
			}
		}
		else if($dbx->str_error!="")
			logError("cargar_menu_reportes","ERROR:INFORME003","Consulta mal elavorada",NULL,NULL,$dbx->str_error,$dbx->sql);
		
		
		$my_title .= "</table><br/><br/>";
	}
/*	
	if (check_access_opc ( 142 ) == TRUE) {
		
		$my_title .= "<h2 style='width:80%;'>Procesos</h2>";
		
		$my_title .= "<table  width='80%' class='table' style='padding-left:10px;padding-right:10px;'>";
		
		$my_title .= "<tr>";
		
		$my_title .= "<td align='left' width='50%' style='border:0 none;'>";
		
		$titulo="";
		$titulo="Lista de PROCESOS";
		
		$my_title .= "<a href='#' class='mi_a' onClick=\"xajax_cambiar_reporte_phpreport('phpreport_12','$titulo')\">(1) $titulo.</a>";
		
		$my_title .= "</td>";
		
		$my_title .= "</tr>";
		
		$my_title .= "</table><br/><br/>";
	
	}
	
	if (check_access_opc ( 143 ) == TRUE) {
		
		$my_title .= "<h2 style='width:80%;'>Contactos</h2>";
		
		$my_title .= "<table  width='80%' class='table' style='padding-left:10px;padding-right:10px;'>";
		
		
		$my_title .= "<tr>";
		
		$my_title .= "<td align='left' width='50%' style='border:0 none;'>";
		
		$titulo="";
		$titulo="Contactos y personas de contacto";
		
		$my_title .= "<a href='#' class='mi_a' onClick=\"xajax_cambiar_reporte_phpreport('phpreport_08','$titulo')\">(1) $titulo.</a>";
		
		$my_title .= "</td>";
		
		$my_title .= "</tr>";
		
		$my_title .= "</table><br/><br/>";
	}
	*/
	$objResponse->assign ( "divReportesMenu", "innerHTML", $my_title );
	
	return $objResponse;

}


function getNBSP($texto) {
	if (isset ( $texto )) {
		if ($texto == "")
			return "&nbsp;";
		else
			return $texto;
	} else
		return "&nbsp;";
}
function formatoFechaReporte($fecha) {
	$anio = substr ( $fecha, 0, 4 );
	$mes = substr ( $fecha, 5, 2 );
	$dia = substr ( $fecha, 8, 2 );
	if (isset ( $dia ) && $dia != "" && isset ( $mes ) && $mes != "" && isset ( $anio ) && $anio != "") {
		return "$dia/$mes/$anio";
	} else
		return "&nbsp;";
}
function getNBSP_pdf($texto) {
	$texto = ereg_replace ( "<br/>", "\n", $texto );
	$texto = ereg_replace ( "<font color='#0033FF' size='-2'>", "", $texto );
	$texto = ereg_replace ( "<font color='#FF0000'>", "", $texto );
	$texto = ereg_replace ( "</font>", "", $texto );
	if (isset ( $texto )) {
		if ($texto == "")
			return " ";
		else
			return $texto;
	} else
		return " ";
}
function formatoFechaReporte_pdf($fecha) {
	$anio = substr ( $fecha, 0, 4 );
	$mes = substr ( $fecha, 5, 2 );
	$dia = substr ( $fecha, 8, 2 );
	if (isset ( $dia ) && $dia != "" && isset ( $mes ) && $mes != "" && isset ( $anio ) && $anio != "") {
		return "$dia/$mes/$anio";
	} else
		return " ";
}
function cambiarComillas($val, $texto) {
	
	if ($val) {
		$texto = ereg_replace ( "'", "_._", $texto );

	} else {
		$texto = ereg_replace ( "_._", "'", $texto );

	}
	return $texto;
}

?>