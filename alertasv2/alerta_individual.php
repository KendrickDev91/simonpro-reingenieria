<?php
/*error_reporting ( E_ALL );
ini_set ( 'display_errors', true );
ini_set ( 'html_errors', false );*/
error_reporting ( 0 );
ini_set('max_execution_time', 1200); //300 seconds = 5 minutes
ini_set('memory_limit','1024M');

require_once 'MyPHPMailer.php';
require_once '../lib/mysql/mysql.php';
require_once '../lib/clsWorkDays.php';
require_once '../includes/php_functions.inc.php';
require_once '../modules/ControlLogs.php';

recorrer_proyectos(5);
function recorrer_proyectos($diastotal)
{	
	$dbx=new MySQL();
	$usuarios=array();
	$fecha_act=date("Y-m-d");
	$fecha_sumada=restar_add_Fecha($fecha_act,"+".$diastotal);
	/*$consulta="SELECT p.pro_cod, p.pro_fef,CONCAT(su.`usu_nom`,' ',`validarTexto`(su.`usu_app`),' ',`validarTexto`(su.`usu_apm`))AS nombre, su.usu_mai,su.usu_cod
				FROM proyecto p,alerta_config ac,seg_usuarios su
				WHERE ac.alc_pro_cod=p.pro_cod AND ac.`alc_usu_cod`=su.`usu_cod`
				AND
				(p.pro_sta=1 OR p.pro_sta=-1)";*/
	
	$consulta="SELECT DISTINCT(su.usu_cod),CONCAT(su.`usu_nom`,' ',`validarTexto`(su.`usu_app`),' ',`validarTexto`(su.`usu_apm`))AS nombre,ac.`alc_usu_cod`,su.usu_mai
				FROM alerta_config ac,seg_usuarios su,proyecto p WHERE su.`usu_cod`=ac.`alc_usu_cod` AND ac.`alc_pro_cod`=p.`pro_cod` AND
				(p.pro_sta=1 OR p.pro_sta=-1)";
	if($dbx->query($consulta))
	{
		while ($dbx->get())
		{
			//$pro_cod=$dbx->field("pro_cod");
			//$pro_fef=$dbx->field("pro_fef");
			$nombre=$dbx->field("nombre");
			$usu_mai=$dbx->field("usu_mai");
			$usu_cod=$dbx->field("alc_usu_cod");
			$usuarios[]=array("nombre"=>$nombre,"usu_mai"=>$usu_mai,"usu_cod"=>$usu_cod);
		}
	}
	$dbx->close();
	echo "Numero de usuarios:".count($usuarios)."<br>";
	foreach ($usuarios as $index=>$valor)
	{
			recorrerUsuariosIndividual($valor["usu_cod"],$valor["nombre"],$valor["usu_mai"]);
	}
	exit();
}
function recorrerUsuariosIndividual($usuario_cod,$usu_nom,$usu_mail) {
	$subject = "[SIMON] Recordatorio de Proyectos y Procesos";
	
	$dbz = new MySQL ( );
	$se_envia = FALSE;
	
	
	if (isset ( $usuario_cod ) && isset ( $usu_nom ) ) {
		
		$usu_cod = $usuario_cod;
		$usu_nom = $usu_nom;
		
		if (isset ( $usu_mail )) {
			$mail_destino = $usu_mail;
			
			
			
			$contenidos=getContenidoProyectoProceso($dbz,$usu_cod);
			if ($contenidos["se_envia"]) {
				$se_envia=TRUE;
				$contenido_proyecto=$contenidos["proyecto"];
				$contenido_proceso=$contenidos["proceso"];
			
			} 

			else {
				$dbz->insert("alerta");
				$dbz->add("ale_usu_cod",$usu_cod);
				if(!$dbz->insert())
					echo "<br>No se pudo obtener la configuracion personal de d&iacute;as del usuario=$usu_nom";
				else{
					$contenidos=getContenidoProyectoProceso($dbz,$usu_cod);
					if ($contenidos["se_envia"]) {
						
						$se_envia=TRUE;
						$contenido_proyecto=$contenidos["proyecto"];
						$contenido_proceso=$contenidos["proceso"];
					
					} 
				}
				//error_mail("No se pudo obtener la configuracion personal de dias del usuario=$usu_nom");
			}
			if ($se_envia) {
				$contenido_usuario = "<table id='Tabla_01' width='550' height='400' border='0' cellpadding='0' cellspacing='0'>
		
							<tr>
								<td colspan='3' bgcolor='#FFFFFF'>
									<img src='='http://190.181.38.176/simon/alertasv2/plantilla_mail/imagenes/cabecera.jpg' width='550' height='93' alt=''></td>
							</tr>
							<tr>
								<td bgcolor='#FFFFFF' width='30'>
									&nbsp;
								</td>
								<td bgcolor='#FFFFFF' width='500'>";
				
				$contenido_usuario .= "<table  width='500' height='400' border='0' cellpadding='0' cellspacing='0'>";
				
				$contenido_usuario .= "<tr><td><h2 style='color: #000aaa;font-size: 15px;font-weight: 100;padding: 0 0 0 11px;letter-spacing: -1px;
						line-height: 12px;'><strong>USUARIO:</strong>&nbsp;&nbsp;&nbsp;&nbsp;$usu_nom</h2></td><tr><td>" . $contenido_proceso . "</td></tr><tr><td>$contenido_proyecto</td></tr>";
				
				$contenido_usuario .= "</table>";
				
				$contenido_usuario .= "</td>
								<td bgcolor='#FFFFFF' width='31'>
									&nbsp;
								</td>
							</tr>	<tr>
								<td colspan='3' bgcolor='#FFFFFF'>
									<img src='='http://190.181.38.176/simon/alertasv2/plantilla_mail/imagenes/pie_pagina.jpg' width='550' height='39' alt=''></td>
							</tr>
						</table>";
				
				enviarMailNotificacionV2 (  $usu_mail, $subject, $contenido_usuario,$usu_nom );
				
				
			} else
				echo "Este dia no se envia";
		} else {
			echo "El mail de $usu_nom es NULO.";
		}
	
	} else {
		echo "Se recibio parametro vacio de Codigo de Usuario o Nombre de usuario o Mail de origen.";
	}
	
}
function getContenidoProyectoProceso($dbz,$usu_cod)
{
	$se_envia=FALSE;
	$contenido_proceso="";
	$contenido_proyecto="";
	if ($dbz->get ( "SELECT a.* FROM alerta a WHERE a.`ale_usu_cod`=$usu_cod LIMIT 1" )) {
		$ale_lun = $dbz->field ( 'ale_lun' );
		$ale_mar = $dbz->field ( 'ale_mar' );
		$ale_mie = $dbz->field ( 'ale_mie' );
		$ale_jue = $dbz->field ( 'ale_jue' );
		$ale_vie = $dbz->field ( 'ale_vie' );
		$ale_sab = $dbz->field ( 'ale_sab' );
		$ale_dom = $dbz->field ( 'ale_dom' );
		
		$dias_array = array ($ale_lun, $ale_mar, $ale_mie, $ale_jue, $ale_vie, $ale_sab, $ale_dom );
		if ($dias_array [diasemana ()]) {
			$contenido_proceso = getDatosProcesos ( $usu_cod );
			
			$contenido_proyecto = getDatosProyecto ( $usu_cod );
			
			$se_envia = TRUE;
		}
	}
	return array("se_envia"=>$se_envia,"proyecto"=>$contenido_proyecto,"proceso"=>$contenido_proceso);
}

function getDatosProcesos($usu_cod) {
	$dby = new MySQL ( );
	$contenido_proceso_main = "";
	
	if ($dby->query ( "SELECT pp.`ppt_cod`,pp.`ppt_nom`,pp.`ppt_fe3`,pp.`ppt_fe1`,pp.ppt_sta,ac.`alc_etp` FROM `alerta_config` ac,proyecto_proceso pp 
					WHERE ac.`alc_prc`=1 AND pp.ppt_sta=0 AND ac.`alc_usu_cod`=$usu_cod AND pp.`ppt_cod`=ac.`alc_ppt_cod`" )) {
		
		$contenido_proceso = "";
		while ( $dby->get () ) {
			$contenido_proceso_aux = "";
			$ppt_cod = $ppt_nom = $ppt_fe3 = "";
			$ppt_cod = $dby->field ( 'ppt_cod' );
			$ppt_nom = $dby->field ( 'ppt_nom' );
			$ppt_fe1 = $dby->field ( 'ppt_fe1' );
			$ppt_fe3 = $dby->field ( 'ppt_fe3' );
			//$ppt_sta=$dby->field('ppt_sta');
			$alc_etp = $dby->field ( 'alc_etp' );
			
			$calculador = new clsWorkDays ( );
			$fecha_actual = date ( "Y-m-d" );
			
			$diasdif = $calculador->days_diff ( $fecha_actual, $ppt_fe3, FALSE, FALSE );
			if ($diasdif <= 0)
				$diasdif = "-" . $calculador->days_diff ( $ppt_fe3, $fecha_actual, FALSE, FALSE );
			
			$color = getColor ( $diasdif );
			
			//if(intval($diasdif)<=$ale_prc){
			

			$contenido_proceso_aux .= "<tr><td colspan='2'>
													<table width='100%' border='1' cellpadding='1' cellspacing='1'>
													<tr>
														<th>Terminara en fecha</th>
														<th>D&iacute;as faltantes</th>
														
													</tr>
													<tr>
														<td>" . formatoFechaBoliviano ( $ppt_fe3 ) . "</td>
														<td $color>$diasdif d&iacute;as</td>
														
													</tr>
													
													
													</table></td></tr>";
			
			//}
			

			//else echo "<br>EL usuario $usu_nom salio del limite dif:$diasdif  fechaac:$fecha_actual  fecfinal:$ppt_fe3.";
			

			$contenido_proceso_aux .= getDatosEtapas ( $ppt_cod, $alc_etp, $ppt_fe1 );
			
			if ($contenido_proceso_aux != "") {
				$contenido_proceso .= "<tr><td width='25%'><h2 style='color: #000aaa;font-size: 15px;font-weight: 100;padding: 0 0 0 11px;letter-spacing: -1px;
								line-height: 16px;'>PROCESO</h2></td><td width='75%' align='left'>\"$ppt_nom\"</td></tr>";
				$contenido_proceso .= $contenido_proceso_aux;
				$contenido_proceso .= "<tr><td colspan='2'><br><hr><br></td></tr>";
			}
		
		}
		if ($contenido_proceso != "") {
			$contenido_proceso_main .= "<br>
								<center><h2 style='color: #000aaa;font-size: 15px;font-weight: 100;padding: 0 0 0 11px;letter-spacing: -1px;
														line-height: 16px;'><strong>PROCESOS</strong></h2></center>
								<table width='100%' border='0' cellpadding='0' cellspacing='0'>";
			$contenido_proceso_main .= $contenido_proceso;
			
			$contenido_proceso_main .= "</table><br><br>";
		}
	}
	//else echo "<br>EL usuario $usu_nom no tiene PROCESOS asignados<br>.";
	//$dby->close();
	//$contenido_proceso.="</table><br><hr><br>";
	$dby->close ();
	return $contenido_proceso_main;
}
function getDatosEtapas($ppt_cod, $alc_etp, $ppt_fe1) {
	$dbx = new MySQL ( );
	$dbz = new MySQL ( );
	$contenido_etapa = "";
	if ($alc_etp) {
		$fecha_actual2 = date ( "Y-m-d" );
		$consulta = "SELECT pre_fe3,pre_pet_cod FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod AND pre_fe3>'$ppt_fe1' AND pre_est=0 ORDER BY pre_fe3 ";
		
		if ($dbx->query ( $consulta )) {
			
			$etapa_datos = array ();
			
			while ( $dbx->get () ) {
				//$flag_mostrar=FALSE;
				

				$pre_fe3 = $dbx->field ( 'pre_fe3' );
				$pet_cod = $dbx->field ( 'pre_pet_cod' );
				$nombretapa = $dbz->getval ( "pet_nom", "SELECT pet_nom FROM proceso_etapa WHERE pet_cod=$pet_cod " );
				
				$calculador2 = new clsWorkDays ( );
				
				$diasdif2 = $calculador2->days_diff ( $fecha_actual2, $pre_fe3, FALSE, FALSE );
				if ($diasdif2 <= 0)
					$diasdif2 = "-" . $calculador2->days_diff ( $pre_fe3, $fecha_actual2, FALSE, FALSE );
				
				
				/*if($diasdif2 >= 0 && $diasdif2<=$ale_etp )
										{
											$flag_mostrar=TRUE;
										}
										
										if($flag_mostrar)*/
				//if(intval($diasdif2)<=$ale_etp )
				//{
				

				$etapa_datos [] = array ("ETAPA" => "$nombretapa", "FECHA" => formatoFechaBoliviano ( $pre_fe3 ), "DIAS" => "$diasdif2" );
				
			//	}
			

			}
			
			if (count ( $etapa_datos ) > 0)
				$contenido_etapa .= "<tr><td colspan='2'><table width='100%' border='1' cellpadding='1' cellspacing='1'>";
			
			$bandera_tit = TRUE;
			foreach ( $etapa_datos as $index => $value ) {
				if ($bandera_tit) {
					$contenido_etapa .= "<tr>";
					$contenido_etapa .= "<th scope='col'>ETAPA</th>";
					$contenido_etapa .= "<th scope='col'>Termina en</th>";
					$contenido_etapa .= "<th scope='col'>Días restantes</th>";
					$contenido_etapa .= "</tr>";
					$bandera_tit = FALSE;
				}
				
				$color = getColor ( $value ["DIAS"] );
				$contenido_etapa .= "<tr>";
				$contenido_etapa .= "<td>" . $value ["ETAPA"] . "</td>";
				$contenido_etapa .= "<td >" . $value ["FECHA"] . "</td>";
				$contenido_etapa .= "<td $color>" . textoNegativo($value ["DIAS"]) . " d&iacute;as</td>";
				$contenido_etapa .= "</tr>";
			
			}
			if (count ( $etapa_datos ) > 0)
				$contenido_etapa .= "</table></td></tr>";
		}
	
	}
	//$dbz->close();
	//$dbx->close();
	return $contenido_etapa;

}
function getDatosProyecto($usu_cod) {
	$dby = new MySQL ( );
	$dbz = new MySQL ( );
	
	$contenido_proyecto_main = "";
	if ($dby->query ( "SELECT p.`pro_cod`,p.`pro_id`,p.`pro_nom`,p.`pro_fef`,p.`pro_fei`,p.pro_sta, p.pro_sub_cod,ac.`alc_hit`,ac.`alc_fin`,ac.`alc_apt` ,ac.`alc_hif` 
					FROM `alerta_config` ac,proyecto p WHERE ac.`alc_pro`=1 AND ac.`alc_usu_cod`=$usu_cod AND p.`pro_cod`=ac.`alc_pro_cod` 
					AND NOT buscarSubEstado(p.`pro_sub_cod`)='Cerrado'" )) {
		
		$contenido_proyecto = "";
		while ( $dby->get () ) {
			$contenido_proyecto_aux = "";
			$pro_cod = $pro_id = $pro_nom = $pro_fef = $pro_sta = $alc_hit = $alc_fin = $alc_apt = "";
			$pro_cod = $dby->field ( 'pro_cod' );
			$pro_id = $dby->field ( 'pro_id' );
			$pro_nom = $dby->field ( 'pro_nom' );
			$pro_fei = $dby->field ( 'pro_fei' );
			$pro_fef = $dby->field ( 'pro_fef' );
			$pro_sta = $dby->field ( 'pro_sta' );
			$pro_sub_cod = $dby->field ( 'pro_sub_cod' );
			echo $pro_nom."<br/>";
			$estado = getMyEstadoProyecto ( $pro_sta );
			
			$sub_estado = $dbz->getval ( "sub_nom", "SELECT sub_nom FROM subestado WHERE sub_cod=$pro_sub_cod" );
			
			$alc_hit = $dby->field ( 'alc_hit' );
			$alc_fin = $dby->field ( 'alc_fin' );
			$alc_apt = $dby->field ( 'alc_apt' );
			$alc_hif = $dby->field ( 'alc_hif' );
			
			$calculador = new clsWorkDays ( );
			$fecha_actual = date ( "Y-m-d" );
			
			$diasdif = $calculador->days_diff ( $fecha_actual, $pro_fef, FALSE, FALSE );
			
			
			if ($diasdif <= 0)
				$diasdif = "-" . $calculador->days_diff ( $pro_fef, $fecha_actual, FALSE, FALSE );
				
			//if( intval($diasdif)<=$ale_pro)
			//{
			$color = getColor ( $diasdif );
			$diasdif=textoNegativo($diasdif);
			$contenido_proyecto_aux .= "<tr><td colspan='2'>
													<table width='100%' border='1' cellpadding='1' cellspacing='1'>
													<tr>
														<th>Terminara en fecha</th>
														<th>D&iacute;as faltantes</th>
														<th>Estado</th>
														<th>Sub-Estado</th>
													</tr>
													<tr>
														<td>" . formatoFechaBoliviano ( $pro_fef ) . "</td>
														<td $color>$diasdif dias</td>
														<td>$estado</td>
														<td>$sub_estado</td>
													</tr>
													
													
													</table><br></td></tr>";
			//}
			
													
			$contenido_proyecto_aux .= getDatosHitosFecha ( $pro_cod, $alc_hif );										

			$contenido_proyecto_aux .= getDatosHitos ( $pro_cod, $alc_hit );
			
			$contenido_proyecto_aux .= getDatosFinanciamiento ( $pro_cod, $alc_fin, $pro_fei );
			
			$contenido_proyecto_aux .= getDatosAportes ( $pro_cod, $alc_apt, $pro_fei );
			//else echo "<br>EL usuario $usu_nom salio del limite dif:$diasdif  fechaac:$fecha_actual  fecfinal:$ppt_fe3.";
			

			//$contenido_proyecto.=getDatosEtapas($ppt_cod,$alc_etp,$ale_etp);
			

			if ($contenido_proyecto_aux != "") {
				$contenido_proyecto .= "<tr><td width='30%' ><h2 style='color: #000aaa;font-size: 15px;font-weight: 100;padding: 0 0 0 11px;letter-spacing: -1px;
								line-height: 16px;'>PROYECTO - $pro_id </h2></td><td width='70%' style='font-size: 12px;'>\"$pro_nom\"</td></tr>";
				
				$contenido_proyecto .= $contenido_proyecto_aux;
				
				$contenido_proyecto .= "<tr><td colspan='2'><br/><hr/><br/></td></tr>";
			}
		
		}
		if ($contenido_proyecto!="") {
			$contenido_proyecto_main .= "<br>
								<center><h2 style='color: #000aaa;font-size: 15px;font-weight: 100;padding: 0 0 0 11px;letter-spacing: -1px;
														line-height: 16px;'><strong>PROYECTOS</strong></h2></center>
								<table width='100%' border='0' cellpadding='0' cellspacing='0'>";
			$contenido_proyecto_main .= $contenido_proyecto;
			
			$contenido_proyecto_main .= "</table><br><br><br>";
		}
	}
	//else echo "<br>EL usuario $usu_nom no tiene PROYECTOS asignados<br>.";
	//$dby->close();
	$dbz->close ();
	$dby->close ();
	//echo $contenido_proyecto_main;
	return $contenido_proyecto_main;

}

function getDatosHitosFecha($pro_cod, $alc_hif) {
	$contenido_hito = "";
	
	if ($alc_hif) {
		$fecha_actual=date("Y-m-d");
		$calculador = new clsWorkDays ( );
		$contenido_hito_td = "";
		$contenido_hito_th = "";
		$hitos_fecha=array();
		$dbx = new MySql ( );
		$query="SELECT hit_fec FROM hito h WHERE h.hit_pro_cod=$pro_cod ORDER BY hit_fec";
		if($dbx->query($query))
		{
			
			while ($dbx->get())
			{
				$hitos_fecha[]=$dbx->field("hit_fec");
				
			}
		}
		foreach ($hitos_fecha as $index=>$valor)
		{
			$diasdif = $calculador->days_diff ( $fecha_actual, $valor, FALSE, FALSE );
			$texto_vencido="vencido";
			$color=getColor($diasdif);
			if($diasdif>0)
				$texto_vencido="Vigente";
			
			$contenido_hito_th.="<th>Hito ".($index+1)." ($texto_vencido)</th>";
			$contenido_hito_td.="<td $color align='center'>".formatoFechaBoliviano($valor).($diasdif>0?" faltan $diasdif d&iacute;as":"")."</td>";
		}
		
		if(count($hitos_fecha)>0)
		{
			
			$contenido_hito .= "<tr><td colspan='2'>
								<br/><h3 align='center'>Fechas de hitos proximos</h3>
								<table width='100%' border='1' cellpadding='1' cellspacing='1'>
								<tr>$contenido_hito_th</tr>
								<tr>$contenido_hito_td</tr>
								</table></td></tr>";
		}else $contenido_hito .= "<tr><td colspan='2'>
								<br/><h3 align='center'>Fechas de hitos proximos</h3>
								Las fechas de todos los hitos ya se vencieron</td></tr>";
	
	}
	return $contenido_hito;

}
function getDatosHitos($pro_cod, $alc_hit) {
	$contenido_hito = "";
	
	if ($alc_hit) {
		
		$contenido_hito .= getDatosHitos2 ( $pro_cod );
	
	}
	return $contenido_hito;

}
function getDatosHitos2($pro_cod) {
	$contador_temporal = 1;
	$dbx = new MySql ( );
	$dby = new MySql ( );
	$contenido_tabla = "";
	
	$query_ni2="SELECT n2.`ni2_cod`,pc.`pci_nom` FROM nivel2 n2, proyecto_ciclo pc WHERE n2.`ni2_pro_cod`=" . $pro_cod . " AND pc.`pci_cod`=n2.`ni2_pci_cod` ORDER BY n2.`ni2_ord` ASC,n2.`ni2_cod` ASC";
	
	
	if ($dbx->query ( $query_ni2 )) {
		$contenido_nivel2 = "";
		while ( $dbx->get () ) {
			
			$contenido_nivel3 = "";
			
			if ($dby->query ( "SELECT n3.`ni3_cod` FROM nivel3 n3 WHERE n3.`ni3_ni2_cod`=" . $dbx->field ( 'ni2_cod' ) ." ORDER BY n3.ni3_ord ASC,n3.ni3_cod ASC")) 
			{
				$contador_temp_resultado = 1;
				
				while ( $dby->get () ) {
					
					$titulo_actual_RES = "(PRODUCTO $contador_temporal-$contador_temp_resultado)";
					$contenido_nivel3 .= getTablaHito ( $titulo_actual_RES, $pro_cod, $dby->field ( 'ni3_cod' ) );
					$contador_temp_resultado ++;
				}
			
			}
			
			$titulo_actual_OESP = "(<strong style='font-size:14px; color:blue;'>" . $dbx->field ( 'pci_nom' ) . "</strong> - <strong style='font-size:10px; color:black;'>OBJETIVO $contador_temporal</strong>)";
			
			if ($contenido_nivel3 != "")
				$contenido_nivel2 .= "<tr><td >&nbsp;&nbsp;&nbsp;$titulo_actual_OESP</td></tr><tr><td>$contenido_nivel3</td></tr>";
			
			$contador_temporal ++;
		}
		if ($contenido_nivel2 != "") {
			$contenido_tabla .= "<tr><td colspan='2'><br/><h3 align='center'>Productos no evaluados</h3><table width='100%' border='1' cellpadding='1' cellspacing='1'>
								<tr><td>$contenido_nivel2</td></tr></table></td></tr>";
		}
	
	}
	return $contenido_tabla;
}

/*********************************************************************************/
/**************RECOLECCION DE HITOS***************/
/*********************************************************************************/

function getTablaHito($titulo, $pro_cod, $cod_hito_nivel) {
	
	$my_return_gral = "";
	
	$dbx = new MySql ( );
	
	$my_query = "SELECT n1.*,u.`uni_nom` FROM nivel3 n1,unidad u WHERE n1.ni3_pro_cod=$pro_cod AND u.`uni_cod`=n1.`ni3_uni_cod` AND n1.ni3_cod=$cod_hito_nivel ORDER BY n1.ni3_ord ASC,n1.ni3_cod ASC";
	if ($dbx->query ( $my_query )) 

	{
		
		$my_return = "";
		
		while ( $dbx->get () ) 

		{
			$my_return_hito = "";
			$se_llena = FALSE;
			
			$ni1_cod = $dbx->field ( "ni3_cod" );
			
			$ni1_ind = $dbx->field ( "ni3_ind" );
			
			$ni1_lba = $dbx->field ( "ni3_lba" );
			
			$uni_nom = $dbx->field ( "uni_nom" );
			
			$my_return_hito .= "<tr><td  width='20%' align='left' colspan='4' ><strong>Indicadores:</strong>";
			
			$my_return_hito .= $ni1_ind;
			
			$my_return_hito .= "</td></tr>";
			
			$my_return_hito .= "<tr><td  width='20%'  align='left'><strong>Linea Base:</strong></td><td width='30%' align='left'>";
			
			$my_return_hito .= round ( $ni1_lba, 2 );
			
			$my_return_hito .= "</td>";
			
			$my_return_hito .= "<td  width='20%' align='left'><strong>Unidad:</strong></td><td width='30%' align='left'>";
			
			$my_return_hito .= ($uni_nom=="")?"Sin unidad":$uni_nom;
			
			$my_return_hito .= "</td></tr>";
			
			if (isset ( $ni1_cod )) {
				
				$my_return_hito_tabla = getTablaHitosFecha ( $pro_cod, $ni1_cod );
				if ($my_return_hito_tabla != "") {
					$my_return_hito .= $my_return_hito_tabla;
					$se_llena = TRUE;
				}
			
			}
			if ($se_llena)
				$my_return .= $my_return_hito;
		
		}
		//echo $my_return_hito;
		if ($my_return != "") {
			$my_return_gral = "<table width='100%' border='0' >\n";
			
			$my_return_gral .= "<tr>";
			
			$my_return_gral .= "<th align='left' width='90%' style='font-size:12px;color:#00006c;;' >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$titulo</th><th>";
			

			$my_return_gral .= "</tr>";
			
			$my_return_gral .= "</table>";
			
			$my_return_gral .= "<table width='100%' border='0' >\n";
			
			$my_return_gral .= $my_return;
			
			$my_return_gral .= "</table>";
		
		}
	
	} else {
		
		$my_return .= "No se tiene los datos relativos a este Proyecto";
	
	}
	return $my_return_gral;

}
function getTablaHitosFecha($pro_cod, $ni1_cod) {
	
	$contenido_hito = "";
	
	$consulta = "SELECT n1.*,u.`uni_nom`,h.`hit_fec`
				FROM nivel3_hito n1,unidad u, hito h
				WHERE n1.`n3h_ni3_cod`=$ni1_cod AND u.`uni_cod`=n1.`n3h_uni_cod` AND h.`hit_cod`=n1.`n3h_hit_cod`
				ORDER BY h.`hit_fec` ASC";
	$dbx = new MySql ( );
	//$dby=new MySQL();
	$calculador = new clsWorkDays ( );
	
	$fecha_actual = date ( "Y-m-d" );
	
	if ($dbx->query ( $consulta )) {
		$num_hitos = 1;
		
		$hitos_datos = array ();
		
		while ( $dbx->get () ) {
			//$flag_mostrar=FALSE;
			

			$hit_fec = $dbx->field ( 'hit_fec' );
			
			$meta="";
			$result="";
			
			$meta = $dbx->field ( 'n3h_met' );
			$result = $dbx->field ( 'n3h_res' );
			
			$evaluacion = $dbx->field ( 'n3h_rec' );
			
			$cum = $dbx->field ( 'n3h_cum' );
			
			$diasdif = $calculador->days_diff ( $fecha_actual, $hit_fec, FALSE, FALSE );
			
			if ($diasdif <= 0)
				$diasdif = "-" . $calculador->days_diff ( $hit_fec, $fecha_actual, FALSE, FALSE );
			
			$nombre_hito = "HITO $num_hitos";
			
			if ($meta!="" || $result!="") 
			{
				if(!isset($evaluacion) || $evaluacion=="" )
				{
					$hitos_datos [] = array ("HITO" => "$nombre_hito", "FECHA" => formatoFechaBoliviano ( $hit_fec ), "DIAS" => "$diasdif" );
				}
			}
			
			/*if ($meta!="" || $result!="") 
			{
				if($meta=="")
					$meta=0;
				if($result=="")
					$result=0;
				
				if (isset ( $cum ) && $cum!="1") 
				{
					$hitos_datos [] = array ("HITO" => "$nombre_hito", "FECHA" => formatoFechaBoliviano ( $hit_fec ), "DIAS" => "$diasdif" );
				}
				else {
					if (($result < $meta) && $cum!="1")
					{
						$hitos_datos [] = array ("HITO" => "$nombre_hito", "FECHA" => formatoFechaBoliviano ( $hit_fec ), "DIAS" => "$diasdif" );
					}
				}
			}*/
			
			$num_hitos ++;
		}
		
		$hitos = "";
		$fechas = "";
		$dias = "";
		
		$bandera_tit = TRUE;
		foreach ( $hitos_datos as $index => $value ) {
			if ($bandera_tit) {
				$hitos .= "<th scope='row'>HITO</th>";
				$fechas .= "<th scope='row'>Termina en</th>";
				$dias .= "<th scope='row'>Días restantes</th>";
				$bandera_tit = FALSE;
			}
			
			$color = getColor ( $value ["DIAS"] );
			$hitos .= "<td>" . $value ["HITO"] . "</td>";
			$fechas .= "<td>" . $value ["FECHA"] . "</td>";
			$dias .= "<td $color>" . textoNegativo($value ["DIAS"]) . " dias</td>";
		
		}
		
		if (count ( $hitos_datos ) > 0)
			$contenido_hito .= "<tr><td colspan='4'><table width='100%' border='1' cellpadding='1' cellspacing='1'>
								<tr>$hitos</tr><tr>$fechas</tr><tr>$dias</tr></table></td></tr>";
		
	//$contenido_hito.="<tr><td colspan='4'>$consulta</td></tr>";
	
	}
	
	return $contenido_hito;
}
function textoNegativo($valor)
{
	
	if(intval($valor)<0)
		$valor="hace ".abs($valor);
	
	return  $valor;
}

/*********************************************************************************/

function getDatosFinanciamiento($pro_cod, $alc_fin, $pro_fei) {
	$contenido_financiamiento = "";
	if ($alc_fin) {
		$dbx = new MySQL ( );
		$calculador = new clsWorkDays ( );
		$fecha_actual = date ( "Y-m-d" );
		$my_query = "SELECT planificacion_pago.*,proyecto_financiador.*,contacto.con_nom,contacto.con_cod FROM proyecto_financiador,planificacion_pago,
			contacto WHERE proyecto_financiador.pfi_fin_cod=contacto.con_cod AND contacto.con_fin=1 AND
			planificacion_pago.plp_pfi_cod=proyecto_financiador.pfi_cod AND proyecto_financiador.pfi_pro_cod=$pro_cod
            AND planificacion_pago.`plp_fec`>'$pro_fei' ORDER BY planificacion_pago.plp_fec ";
		
		//echo "<br>$my_query<br>";
		if ($dbx->query ( $my_query )) 

		{
			
			$finan_datos = array ();
			
			while ( $dbx->get () ) {
				//$flag_mostrar=FALSE;
				$planif_pago_cod = $dbx->field ( "plp_cod" );
				
				$pfi_cod = $dbx->field ( "plp_pfi_cod" );
				
				$finan_nom = $dbx->field ( "con_nom" );
				
				$finan_cod = $dbx->field ( "con_cod" );
				
				$fecha_plp = $dbx->field ( "plp_fec" );
				
				$estado = getEstadoAporte ( $dbx->field ( "plp_est" ) );
				
				$monto = getMontoPagosRealizados ( $planif_pago_cod, $dbx->field ( "plp_mon" ) );
				
				$diasdif = $calculador->days_diff ( $fecha_actual, $fecha_plp, FALSE, FALSE );
				
				if ($diasdif <= 0)
					$diasdif = "-" . $calculador->days_diff ( $fecha_plp, $fecha_actual, FALSE, FALSE );
					
				/*if($diasdif >= 0 && $diasdif<=$ale_fin)
					{
						$flag_mostrar=TRUE;
					}
								
					if($flag_mostrar)*/
				//if(intval($diasdif)<=$ale_fin)
				//{
				

				if ($estado == "No cumplido")
					$finan_datos [] = array ("FINANCIADOR" => "$finan_nom", "FECHA" => formatoFechaBoliviano ( $fecha_plp ), "DIAS" => "$diasdif", "MONTO" => $monto, "ESTADO" => $estado );
				/*$contenido_financiamiento.="<br>&nbsp;&nbsp;&nbsp;PLANIFICACION FINANCIAMIENTO<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>FINANCIADOR:</strong>\"$finan_nom\"
																<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Terminara en fecha:</strong>\"".formatoFechaBoliviano($fecha_plp)."\"
																<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Dias faltantes:</strong>$diasdif dias
																<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Monto:</strong>$monto
																<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Estado:</strong>$estado";*/
			//}
			

			}
			if (count ( $finan_datos ) > 0)
				$contenido_financiamiento .= "<tr><td colspan='2'><br><br><table width='100%' border='1' cellpadding='1' cellspacing='1'>";
			
			$bandera_tit = TRUE;
			foreach ( $finan_datos as $index => $value ) {
				if ($bandera_tit) {
					
					$contenido_financiamiento .= "<tr>";
					$contenido_financiamiento .= "<th scope='col'>Financiador</th>";
					$contenido_financiamiento .= "<th scope='col'>Termina en</th>";
					$contenido_financiamiento .= "<th scope='col'>Días restantes</th>";
					$contenido_financiamiento .= "<th scope='col'>Monto</th>";
					$contenido_financiamiento .= "<th scope='col'>Estado</th>";
					$contenido_financiamiento .= "</tr>";
					$bandera_tit = FALSE;
				}
				
				$color = getColor ( $value ["DIAS"] );
				$contenido_financiamiento .= "<tr>";
				$contenido_financiamiento .= "<td>" . $value ["FINANCIADOR"] . "</td>";
				$contenido_financiamiento .= "<td>" . $value ["FECHA"] . "</td>";
				$contenido_financiamiento .= "<td $color>" . textoNegativo($value ["DIAS"]) . " dias</td>";
				$contenido_financiamiento .= "<td>" . $value ["MONTO"] . "</td>";
				$contenido_financiamiento .= "<td>" . $value ["ESTADO"] . "</td>";
				$contenido_financiamiento .= "</tr>";
			
			}
			if (count ( $finan_datos ) > 0)
				$contenido_financiamiento .= "</table></td></tr>";
		
		}
	}
	return $contenido_financiamiento;

}

function getDatosAportes($pro_cod, $alc_apt, $pro_fei) {
	$contenido_aportes = "";
	if ($alc_apt) {
		$dbx = new MySQL ( );
		$calculador = new clsWorkDays ( );
		$fecha_actual = date ( "Y-m-d" );
		$my_query = "SELECT planificacion_aporte.* FROM planificacion_aporte WHERE planificacion_aporte.pap_pro_cod=$pro_cod 
			AND planificacion_aporte.pap_fec>'$pro_fei' ORDER BY planificacion_aporte.pap_fec";
		
		//echo "<br>$my_query<br>";
		if ($dbx->query ( $my_query )) 

		{
			
			$aportes_datos = array ();
			
			while ( $dbx->get () ) {
				//$flag_mostrar=FALSE;
				

				$aporte_cod = $dbx->field ( "pap_cod" );
				
				$tipoaporte = getTipoAporteName ( $dbx->field ( "pap_tip" ) );
				
				$fecha_pap = $dbx->field ( "pap_fec" );
				
				$estado = getEstadoAporte ( $dbx->field ( "pap_sta" ) );
				
				$monto_pap = $dbx->field ( "pap_mon" );
				
				$monto = getAportesRealizados ( $aporte_cod, $monto_pap );
				
				$diasdif = $calculador->days_diff ( $fecha_actual, $fecha_pap, FALSE, FALSE );
				
				if ($diasdif <= 0)
					$diasdif = "-" . $calculador->days_diff ( $fecha_pap, $fecha_actual, FALSE, FALSE );
					
				/*if($diasdif >= 0 && $diasdif<=$ale_apt)
					{
						$flag_mostrar=TRUE;
					}
								
					if($flag_mostrar)*/
				//if(intval($diasdif)<=$ale_apt)
				//{
				if ($estado == "No cumplido")
					$aportes_datos [] = array ("TIPO_APORTE" => "$tipoaporte", "FECHA" => formatoFechaBoliviano ( $fecha_pap ), "DIAS" => "$diasdif", "MONTO" => $monto, "ESTADO" => $estado );
				
			/*$contenido_aportes.="<br>&nbsp;&nbsp;&nbsp;PLANIFICACION APORTES<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>TIPO APORTE:</strong>\"$tipoaporte\"
																<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Terminara en fecha:</strong>\"".formatoFechaBoliviano($fecha_pap)."\"
																<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Dias faltantes:</strong>$diasdif dias
																<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Monto:</strong>$monto
																<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Estado:</strong>$estado";*/
			//}
			

			}
			
			if (count ( $aportes_datos ) > 0)
				$contenido_aportes .= "<tr><td colspan='2'><br><br><table width='100%' border='1' cellpadding='1' cellspacing='1'>";
			
			$bandera_tit = TRUE;
			foreach ( $aportes_datos as $index => $value ) {
				
				if ($bandera_tit) {
					$contenido_aportes .= "<tr>";
					$contenido_aportes .= "<th scope='col'>Tipo APORTE</th>";
					$contenido_aportes .= "<th scope='col'>Termina en</th>";
					$contenido_aportes .= "<th scope='col'>Días restantes</th>";
					$contenido_aportes .= "<th scope='col'>Monto</th>";
					$contenido_aportes .= "<th scope='col'>Estado</th>";
					$contenido_aportes .= "</tr>";
					$bandera_tit = FALSE;
				}
				
				$color = getColor ( $value ["DIAS"] );
				$contenido_aportes .= "<tr>";
				$contenido_aportes .= "<td>" . $value ["TIPO_APORTE"] . "</td>";
				$contenido_aportes .= "<td>" . $value ["FECHA"] . "</td>";
				$contenido_aportes .= "<td $color>" . textoNegativo($value ["DIAS"]) . " dias</td>";
				$contenido_aportes .= "<td>" . $value ["MONTO"] . "</td>";
				$contenido_aportes .= "<td>" . $value ["ESTADO"] . "</td>";
				$contenido_aportes .= "</tr>";
			
			}
			if (count ( $aportes_datos ) > 0)
				$contenido_aportes .= "</table></td></tr>";
		
		}
	}
	return $contenido_aportes;

}

/***************************************************************************/
/*FUNCIONA CLON DE LA CLASE modules/Pagos.transaccion.php
	Cualquier cambio que se realice en esa funncion tendra que ser realizado en esta tambien
	*/
function getMontoPagosRealizados($plp_cod, $total_pago_planificado) {
	
	$dbx = new MySQL ( );
	
	$montoanterior = $dbx->getval ( "acumulado", "SELECT SUM(tc.`tra_mon`)AS acumulado FROM `transaccion_contable` tc, `pago` p
					WHERE p.`pag_plp_cod`=$plp_cod AND p.`pag_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1" );
	
	if ($montoanterior == "NULL" || ! isset ( $montoanterior ))
		
		$montoanterior = "0";
	
	$acumulado = number_format ( $montoanterior, 2 ) . " / " . number_format ( $total_pago_planificado, 2 );
	
	return $acumulado;

}
function getAportesRealizados($pap_cod, $total_aporte_planificado) {
	
	$dbx = new MySQL ( );
	
	$montoanterior = $dbx->getval ( "acumulado", "SELECT SUM(tc.`tra_mon`)AS acumulado FROM `transaccion_contable` tc, `aporte` a
					WHERE a.`apo_pap_cod`=$pap_cod AND a.`apo_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1" );
	
	if ($montoanterior == "NULL" || ! isset ( $montoanterior ))
		
		$montoanterior = "0";
	
	$acumulado = number_format ( $montoanterior, 2 ) . " / " . number_format ( $total_aporte_planificado, 2 );
	
	return $acumulado;

}
/********************************************************/

/*function esVacioDiasDiff($dato)
	{
		if(!isset($dato) || $dato=="")
			return 30;
		else return intval($dato);	
	}*/


function restar_add_Fecha($fecha, $dias) {
	$fecha_resta = date ( "Y-m-d", strtotime ( "$dias days", strtotime ( $fecha ) ) );
	return $fecha_resta;
}

function getColor($diasdif_ori) {
	$diasdif = intval ( $diasdif_ori );
	if ($diasdif > 10) {
		$color = " style='color:green;' ";
	} else {
		
		if ($diasdif > 5)
			$color = " style='color:#DDDF15;' ";
		else {
			if ($diasdif > 0)
				$color = " style='color:red;' ";
			else
				$color = " style='color:red;' ";
		}
	}
	return $color;
}
function diasemana() {
	return date ( 'w' );
}

function enviarMailNotificacionV2( $mail_destino, $subject, $contenido,$usu_nom) {
	
	echo "<br>ENVIANDO::TO:$mail_destino<br>Usuario:$usu_nom <br>Asunto:$subject<br><br><br>";
	
	$mail=new phpmailer();
	
	$headers = 'MIME-Version: 1.0' . "\r\n";
	$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	
	$message = '<html>
						<head>
						<title>mail</title>
						<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
						</head>
						<body bgcolor="#FFFFFF" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
						
						<table id="Table_01" width="800" height="600" border="0" cellpadding="0" cellspacing="0">
							<tr>
								<td colspan="3">
									&nbsp;
								</td>
							</tr>
							<tr>
								<td>
								&nbsp;	
								</td>
								<td width="474" height="362">' . $contenido . '</td>
								<td bgcolor="#FFFFFF">
								&nbsp;	
								</td>
							</tr>
							<tr>
								<td colspan="3">
									&nbsp;
								</td>
							</tr>
						</table>
						
						</body>
						</html>';
	
	
	$mail = new MyPHPMailer();
	
	$mail->AddAddress("$mail_destino","$usu_nom");
	$mail->AddCC($mail->copia,"Administrador");
	$mail->Subject = $subject;
	$mail->IsHTML(TRUE);
	$mail->Body = $message;

	if(!$mail->Send())
		echo "<br>NO se pudo enviar";
	else echo "<br><br>Envio satisfactorio";

}
	


?>