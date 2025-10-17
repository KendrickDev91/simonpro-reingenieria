<?php
error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('html_errors', false);
//error_reporting ( 0 );
class Informes {

	public $usu_cod;
	function Informes($usu_cod) {
		if(isset($usu_cod))
			$this->usu_cod=$usu_cod;
	}
	function getPanelInformes($objResponse, $pro_cod,$usu_cod) {
		if(isset($usu_cod))
			$this->usu_cod=$usu_cod;
		$dbx = new MySQL ( );
		
		$my_return = "";
		
		$my_return .= "<table width='80%' border='0' class='table'><tr><td>\n";
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th align='left' width='40%'>Documento</th>";
		
		//$my_return.="<th align='left' width='30%'>Visualizar</th>";
		

		$my_return .= "<th align='left' width='30%'>Descargar</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='center'><strong>Primer informe</strong></td>";
		
		//$my_return.="<td align='center'><input name='visualizar' type='button'  onclick='javascript:abrirInforme()' value='Vizualizar'/></td>";
		$usuario_cod=0;
		if(isset($this->usu_cod))
		$usuario_cod=$this->usu_cod;
		if (check_access_opc ( 88 ) == TRUE) {
			
			$my_return .= "<td align='center'><a href='misreportes/informe_procesado.php?d=1&pc=$pro_cod&uc=$usuario_cod' target='_blank'><img src='images/seg_opciones.gif' border='0'width='23' height='31' alt='informe_hito'/></a></td>";
		
		} else
			$my_return .= "<td align='center'>No tiene permisos para descargar este Informe.</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='center'><strong>Segundo informe</strong></td>";
		
		//$my_return.="<td align='center'><input name='visualizar' type='button'  onclick='javascript:abrirInforme()' value='Vizualizar'/></td>";
		

		if (check_access_opc ( 88 ) == TRUE) {
			
			$my_return .= "<td align='center'><a href='misreportes/informe_procesado.php?d=2&pc=$pro_cod&uc=$usuario_cod' target='_blank'><img src='images/seg_opciones.gif' border='0'width='23' height='31' alt='informe_hito'/></a></td>";
		} else
			$my_return .= "<td align='center'>No tiene permisos para descargar este Informe.</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='center'><strong>Informe según HITO Seleccionado</strong></td>";
		
		//$my_return.="<td align='center'><input name='visualizar' type='button'  onclick='javascript:abrirInforme()' value='Vizualizar'/></td>";
		

		if (check_access_opc ( 88 ) == TRUE) {
			
			$my_return .= "<td align='center'>";
			if ($dbx->query ( "SELECT h.hit_cod,h.hit_npa FROM hito h WHERE h.hit_pro_cod=$pro_cod ORDER BY h.hit_fec" )) {
				$contador = 1;
				while ( $dbx->get () ) {
					$my_return .= "<a href='misreportes/informe_procesado.php?d=4&pc=$pro_cod&hc=" . $dbx->field ( 'hit_cod' ) . "&hnpa=" . $dbx->field ( 'hit_npa' ) . "&nh=$contador&uc=$usuario_cod' class='mi_a' target='_blank'>Informe Hito $contador <img src='images/seg_opciones.gif' border='0'width='16' height='21' alt='informe_hito'/></a><br/>";
					$contador ++;
				}
			} else
				$my_return = "El proyecto no tiene hitos registrados.";
			$my_return .= "</td>";
		} else
			$my_return .= "<td align='center'>No tiene permisos para descargar este Informe.</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='center'><strong>Informe de todos los HITOS</strong></td>";
		
		//$my_return.="<td align='center'><input name='visualizar' type='button'  onclick='javascript:abrirInforme()' value='Vizualizar'/></td>";
		

		if (check_access_opc ( 88 ) == TRUE) {
			
			$my_return .= "<td align='center'>
			<a href='misreportes/informe_procesado.php?d=5&pc=$pro_cod&uc=$usu_cod&tipo=pdf' target='_blank'>PDF<img src='images/seg_opciones.gif' border='0'width='23' height='31' alt='informe_hito'/></a> 
			<a href='misreportes/informe_procesado.php?d=5&pc=$pro_cod&uc=$usu_cod&tipo=excel' target='_blank'>EXCEL<img src='images/seg_opciones.gif' border='0'width='23' height='31' alt='informe_hito'/></a>
			</td>";
		} else
			$my_return .= "<td align='center'>No tiene permisos para descargar este Informe.</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "</td></tr></table>";
		
		$objResponse->clear ( "divDocumentos", "innerHTML" );
		
		$objResponse->assign ( "divInformes", "innerHTML", $my_return );
		return $objResponse;
	}
	function setLinea($pdf) {
		$pdf->ezImage ( '../images/borde_text.png', 0, 495, 495, 'left' );
	}
	function getDocumentoUnoDownload_v03($pro_cod,$usu_cod) {
		$dbx = new MySql ( );
		$dby = new MySql ( );
		
		$nombreProyecto = "";
		
		
		if ($dbx->get ( "SELECT * FROM proyecto WHERE proyecto.`pro_cod`=$pro_cod" )) {
			$nombreProyecto = $dbx->field ( 'pro_nom' );
			$resumen = $dbx->field ( 'pro_des' );
			$pro_id = $dbx->field ( 'pro_id' );
			$estado=getMyEstadoProyecto($dbx->field('pro_sta'));
			$subestado=getMySubEstadoProyecto($dbx->field('pro_sub_cod'));
			$fecha_ini = $dbx->field ( 'pro_fei' );
			$fecha_fin = $dbx->field ( 'pro_fef' );
			$porcentaje_fisico = $dbx->field ( 'pro_fis' );
			$coste_proyecto = round ( $dbx->field ( 'pro_cos' ), 2 );
			
			
			$calculador = new clsWorkDays ( );
			$fecha_actual = date ( "Y-m-d" );
		
			$diasdif_actual = $calculador->days_diff ($fecha_ini, $fecha_actual,FALSE,FALSE );
			$diasdif_real = $calculador->days_diff ( $fecha_ini, $fecha_fin,FALSE,FALSE );
			if($diasdif_real==0)
				$porcentaje_cronologico=0;
			else $porcentaje_cronologico=round($diasdif_actual*100/$diasdif_real,0);
		}
		$financiadores = "";		
		/*******************SOLO LISTA DE FINANCIADORES***********************************/
		$financiamiento_nombres = "";
		if ($dbx->query ( "SELECT c.`con_nom`  FROM tipo_financiador tf, proyecto_financiador pf,contacto c
				WHERE pf.`pfi_fin_cod`=c.con_cod AND tf.`tipo_financiador`=pf.`pfi_tfi_cod` AND tf.`controlable`=1
				AND pf.`pfi_pro_cod`=$pro_cod" )) {
			$cont = 0;
			while ( $dbx->get () ) {
				if ($cont > 0)
					$financiamiento_nombres .= "," . $dbx->field ( 'con_nom' );
				else
					$financiamiento_nombres .= $dbx->field ( 'con_nom' );
				$cont ++;
			}
		}
		/****************************************************************************/
		$financiadores_presupuesto = "";
		$financiadores_presupuesto_total = "";
		$monto_total=0;
		$monto_total_cumplido=0;
		$porcentaje_pagos="";
		if ($dbx->query ( "SELECT c.`con_nom`,pf.pfi_cod  FROM tipo_financiador tf, proyecto_financiador pf,contacto c
				WHERE pf.`pfi_fin_cod`=c.con_cod AND tf.`tipo_financiador`=pf.`pfi_tfi_cod` AND tf.`controlable`=1
				AND pf.`pfi_pro_cod`=$pro_cod" )) {
			while ( $dbx->get () ) 
			{
					$cod_financiador_actual = $dbx->field ( 'pfi_cod' );
					
					
					$queryMontoFinanciamiento_individual = "SELECT ROUND(SUM(tc.`tra_mon`),2) AS monto
								FROM proyecto p, proyecto_financiador pf, planificacion_pago pp,pago pag, `transaccion_contable` tc,contacto c
								WHERE pf.`pfi_fin_cod`=c.`con_cod` AND pag.`pag_plp_cod`=pp.`plp_cod` AND pag.`pag_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1
								AND pp.`plp_pfi_cod`=pf.`pfi_cod` AND pf.`pfi_pro_cod`=p.`pro_cod` AND p.pro_cod=$pro_cod  AND pp.plp_pfi_cod=$cod_financiador_actual
								GROUP BY p.pro_id ORDER BY p.pro_id";
													
					$montoalmacenadopago_individual	= $dby->getval("monto",$queryMontoFinanciamiento_individual);	
												
					$monto_financiador_total = $dby->getval ( "monto_financiamiento", "SELECT pf.`pfi_mon` AS monto_financiamiento FROM `proyecto_financiador` pf
												WHERE pf.`pfi_cod`=$cod_financiador_actual LIMIT 1" );
												
					$monto_total_cumplido+=$montoalmacenadopago_individual;
					$monto_total+=$monto_financiador_total;
					
					if($monto_financiador_total>0)
						$porcentaje_pagos.=round(($montoalmacenadopago_individual*100/$monto_financiador_total),0)."%\n";
					else $porcentaje_pagos.="0%\n";
					
					//$financiadores_presupuesto .= "\n  " . $dbx->field ( 'con_nom' );
					$financiadores.=$dbx->field ( 'con_nom' )."\n";
					
					if ($monto_financiador_total > $montoalmacenadopago_individual) {
						$monto_financiador_total = number_format ( $monto_financiador_total, 2 );
						$montoalmacenadopago_individual = number_format ( $montoalmacenadopago_individual, 2 );
						$financiadores_presupuesto .=  $montoalmacenadopago_individual . "\n";
						$financiadores_presupuesto_total.="$monto_financiador_total\n";
					} else {
						$monto_financiador_total = number_format ( $monto_financiador_total, 2 );
						$montoalmacenadopago_individual = number_format ( $montoalmacenadopago_individual, 2 );
						$financiadores_presupuesto .= $monto_total_cumplido . "\n";
						$financiadores_presupuesto_total.="$monto_financiador_total\n";
					}
			}
			if($monto_total>0)
			{
				$financiadores.="<b><i>TOTAL</i></b>";
				$financiadores_presupuesto .=  number_format($monto_total_cumplido,2) ."\n";
				$financiadores_presupuesto_total .= number_format($monto_total,2)."\n";
				if($monto_total>0)
					$porcentaje_pagos.=round(($monto_total_cumplido*100/$monto_total),0)."%\n";
				else $porcentaje_pagos.="0%\n";
			}
		}
		
		$oferentes = "";
		if ($dbx->query ( "SELECT pro.`pro_ofe_cod`,co.`con_nom` FROM proyecto pro, 
				contacto co WHERE co.`con_cod`=pro.`pro_ofe_cod` AND pro.`pro_cod`=$pro_cod" )) {
			while ( $dbx->get () )
				$oferentes .= $dbx->field ( 'con_nom' );
		}
		
		if ($dbx->query ( "SELECT n1.*,u.`uni_nom` FROM nivel1 n1,unidad u 
			WHERE n1.ni1_pro_cod=$pro_cod AND u.`uni_cod`=n1.`ni1_uni_cod` LIMIT 1" )) {
			while ( $dbx->get () ) 
			{
				$ni1_cod = $dbx->field ( "ni1_cod" );
				$ni1_obj = $dbx->field ( "ni1_obj" );
				$ni1_ind = $dbx->field ( "ni1_ind" );
				$ni1_obs = $dbx->field ( "ni1_obs" );
				$ni1_lba = $dbx->field ( "ni1_lba" );
				
				if($ni1_obj!="" && $ni1_obj!="." && $ni1_obj!="'" )
					$data_obj = array (array ('valor' => char_normalize_inversa($ni1_obj) ) );
				if($ni1_ind!="" && $ni1_ind!="." && $ni1_ind!="'" )
					$data_ind = array (array ('valor' => char_normalize_inversa($ni1_ind) ) );
				if (isset ( $ni1_obs ))
					if ($ni1_obs != "")
						$data_obs = array (array ('valor' => char_normalize_inversa($ni1_obs) ) );
				
				$my_query = "SELECT n1.*,u.`uni_nom`,h.`hit_fec`
				FROM nivel1_hito n1,unidad u, hito h
				WHERE n1.`n1h_ni1_cod`=$ni1_cod AND u.`uni_cod`=n1.`n1h_uni_cod` AND h.`hit_cod`=n1.`n1h_hit_cod`
				ORDER BY h.`hit_fec` ASC";
				
				$data_hitos = array ();
				if ($dby->query ( $my_query )) {
					
					while ( $dby->get () ) {
						$n1h_ni1_cod = $dby->field ( "n1h_ni1_cod" );
						$n1h_hit_cod = $dby->field ( "n1h_hit_cod" );
						$n1h_lba = $dby->field ( "n1h_lba" );
						$n1h_met = $dby->field ( "n1h_met" );
						$n1h_res = $dby->field ( "n1h_res" );
						$n1h_obs = $dby->field ( "n1h_obs" );
						$uni_nom = $dby->field ( "uni_nom" );
						$hit_fec = $dby->field ( "hit_fec" );
						
						if (isset ( $n1h_ni1_cod )) {
							if ($n1h_met != "" && $n1h_res != "")
								$data_hitos [] = array ("linea_base" => round ( $n1h_lba, 2 ), "unidad" => $uni_nom, "meta" => round ( $n1h_met, 2 ), "resultado" => round ( $n1h_res, 2 ), "observacion" => $n1h_obs, "hit_fecha" => $hit_fec );
						}
					}
				}
			}
		}		
		if ($dbx->get ( "SELECT pyp_mon FROM proyecto_aporte WHERE pyp_pro_cod=$pro_cod AND pyp_apt_cod=0" )) //fdta
		{
			$total_fdta = $dbx->field ( 'pyp_mon' );
		}
		else
			$total_fdta = "No se pudo obtener\nel total FDTA";
		if(!isset($total_fdta) || $total_fdta=="")
			$total_fdta='0';
		$montoalmacenadoaporte_fdta = $dby->getval ( "suma", "SELECT SUM(pap_mon) AS suma FROM planificacion_aporte WHERE pap_pro_cod=$pro_cod AND pap_tip=0 AND pap_sta=1" );
		
		if(!isset($montoalmacenadoaporte_fdta) || $montoalmacenadoaporte_fdta=="")
			$montoalmacenadoaporte_fdta="0";
		if ($total_fdta == '0' || $total_fdta=="No se pudo obtener\nel total FDTA")
			$porcentaje_fdta = '0%';
		else
			$porcentaje_fdta = round ( $montoalmacenadoaporte_fdta * 100 / $total_fdta, 0 )."%";
		
		$total_fdta = number_format ( $total_fdta, 2 );
		$montoalmacenadoaporte_fdta = number_format ( $montoalmacenadoaporte_fdta, 2 );
		
		$data_presupuesto = array ();
		
		$data_presupuesto [] =  array ("Financiadores" => "$financiadores", "ejecutado" => $financiadores_presupuesto,
		"planificado" => "$financiadores_presupuesto_total", "porcentaje" => $porcentaje_pagos);
		
		$data_aporte = array ();
		
		$data_aporte [] =  array ("Financiadores" => "FDTA", 
		"ejecutado" => $montoalmacenadoaporte_fdta,"planificado" => "$total_fdta", "porcentaje" => $porcentaje_fdta);
		
		
		
		$pdf = $this->setCaracteristicasDeHoja ();
		$nombre_usu = $this->getNombreUsuario($usu_cod);
		$this->setPieDePagina ( $pdf,TRUE,"",$nombre_usu );
		
		//--------------------CUERPO ENTERO PDF UNO----------------------------/
		$formato_texto = array ('spacing' => 2 );
		$formato_texto_justify = array ('justification' => 'center' );
		$titles = array ('valor' => '<b>TITULO</b>' );
		$titulos_hitos = array ('linea_base' => '<b>LINEA BASE</b>', 'unidad' => '<b>UNIDAD</b>', 'meta' => '<b>META</b>', 'resultado' => '<b>RESULTADO</b>', 'observacion' => '<b>OBSERVACIÓN</b>', 'hit_fecha' => '<b>HITO FECHA</b>' );
		
		$titulos_presupuesto = array ("Financiadores" => "<b>Financiadores</b>",
		  "ejecutado" => "<b>Ejecutado</b>","planificado" => "<b>Planificado</b>","porcentaje" => "<b>Porcentaje</b>");//, "fdta" => "<b>APORTE FDTA</b>", "monto_b" => "<b>monto</b>", "dotal" => "<b>APORTE Dotal</b>", "monto_c" => "<b>monto</b>" );
		
		$titulos_fdta = array ("Financiadores" => "<b>Aporte</b>",  "ejecutado" => "<b>Ejecutado</b>",
		"planificado" => "<b>Planificado</b>","porcentaje" => "<b>Porcentaje</b>");//, "fdta" => "<b>APORTE FDTA</b>", "monto_b" => "<b>monto</b>", "dotal" => "<b>APORTE Dotal</b>", "monto_c" => "<b>monto</b>" );
		
		
		$titulos_beneficiarios = array ("Zona_Geofrafica" => "<b>ZonaGeofrafica</b>", "programado" => "<b>Programado</b>",
		"ejecutado" => "<b>Ejecutado</b>");//, "fdta" => "<b>APORTE FDTA</b>", "monto_b" => "<b>monto</b>", "dotal" => "<b>APORTE Dotal</b>", "monto_c" => "<b>monto</b>" );
		
		
		$titulo = "<b>Titulo:</b><i>  $nombre</i>\n";
		if(isset($pro_id))
			$titulo .="\n<b>Código:</b> $pro_id";
		if(isset($estado))
			$titulo .="     /     <b>Estado:</b> $estado";
		if(isset($subestado))
			$titulo .="    /     <b>Sub Estado:</b>$subestado";
		$oferente_demandante = "\n<b>Oferente:</b> $oferentes\n\n<b>Financiadores:</b> $financiamiento_nombres";
		$oferente_demandante=char_normalize_inversa($oferente_demandante);
		$titulo=char_normalize_inversa($titulo);
		$pdf->ezText ( "<u><b><i>Ficha Resumen de Proyecto</i></b></u>\n", 12 ,$formato_texto_justify);
		$pdf->ezText ( $titulo, 10 );
		
		$pdf->ezText ( $oferente_demandante, 10 );
		
		
		
		if($resumen!="" && $resumen!="." && $resumen!="'")
		{
			$pdf->ezText ( "\n<i>Resumen:</i>", 10 );
			$data_res = array (array ('valor' => $resumen ) );
			$pdf->ezTable ( $data_res, $titles, '', array ('showHeadings' => 0, 'shaded' => 0, 'width' => 470 ) );
		}
		
		if(isset($data_obj) && count($data_obj)>0)
		{
			$pdf->ezText ( "\n<i>Objetivo:</i>", 10 );
			$pdf->ezTable ( $data_obj, $titles, '', array ('showHeadings' => 0, 'shaded' => 0, 'width' => 470 ) );
		}
		if(isset($data_ind) && count($data_ind)>0)
		{
			$pdf->ezText ( "\n<i>Indicador:</i>", 10 );
			$pdf->ezTable ( $data_ind, $titles, '', array ('showHeadings' => 0, 'shaded' => 0, 'width' => 470 ) );
		}
		if(isset($data_obs) && count($data_obs)>0)
		{
			$pdf->ezText ( "\n<i>Observación:</i>", 10 );
			$pdf->ezTable ( $data_obs, $titles, '', array ('showHeadings' => 0, 'shaded' => 0, 'width' => 470 ) );
		}
		if(isset($data_hitos) && count($data_hitos)>0)
		{
			$pdf->ezText ( "\n", 10 );
			$pdf->ezTable ( $data_hitos, $titulos_hitos, '', array ('shaded' => 0, 'width' => 470, 'fontSize' => 8 ) );
		
		}
		$datos_fechas= "\n<i>Fecha Inicio:</i>" . formatoFechaBoliviano( $fecha_ini ).
		"          <i>Fecha Conclusión:</i>" . formatoFechaBoliviano ( $fecha_fin );
		if(isset($porcentaje_cronologico) && $porcentaje_cronologico!="")
			$datos_fechas.="          <i>Ejecución Cronologica:</i>" . $porcentaje_cronologico."%";
		if(isset($porcentaje_fisico) && $porcentaje_fisico!="")
			$datos_fechas.="          <i>Ejecución Tecnica:</i>" . $porcentaje_fisico."%";
		$pdf->ezText ($datos_fechas, 9 );
		
		/*-----------------------------------------------------------------------------------*/
		$pdf->ezText ( "\n", 10 );
		
		$pdf->ezTable ( $data_presupuesto, $titulos_presupuesto, '', array ('shaded' => 0, 'width' => 470, 'fontSize' => 8 ) );
		
		$pdf->ezText ( "\n", 10 );
		
		$pdf->ezTable ( $data_aporte, $titulos_fdta, '', array ('shaded' => 0, 'width' => 470, 'fontSize' => 8 ) );
		
		/*-----------------------------------------------------------------------------------*/
		$data_beneficiarios=$this->getBeneficiarios($pro_cod);
		if(isset($data_beneficiarios) && count($data_beneficiarios)>0)
		{
			$pdf->ezText ( "\n", 10 );
			$pdf->ezTable ( $data_beneficiarios, $titulos_beneficiarios, '', array ('shaded' => 0, 'width' => 470, 'fontSize' => 8 ) );
		}
		$pdf->ezStream ();
	
	}
	function getNombreUsuario($usu_cod)
	{
		$dbx = new MySQL ( );
		$nombre_usu = $dbx->getval ( "nombre", "SELECT GROUP_CONCAT(u.usu_nom,' ',validarTexto(u.usu_app),' ',validarTexto(u.usu_apm ))as nombre FROM seg_usuarios u WHERE  u.usu_cod=$usu_cod" );
		if(!isset($nombre_usu))
			$nombre_usu="";
		else $nombre_usu = "<b>Usuario:</b>".char_normalize_inversa ( $nombre_usu );
		return $nombre_usu;
	}
	function getBeneficiarios($pro_cod)
	{
		$data_beneficiario= array();
		$my_query = "SELECT * FROM beneficiarios_esperados WHERE obj_pro_cod=$pro_cod";
		
		$dbz=new MySQL();
		$dby=new MySQL();
		
		if ($dby->query ( $my_query )) 
		{
			while ( $dby->get () ) 
			{
				$obj_dep_cod = $dby->field ( "obj_dep_cod" );
				$obj_prv_cod = $dby->field ( "obj_prv_cod" );
				$obj_mun_cod = $dby->field ( "obj_mun_cod" );
				$obj_com_cod = $dby->field ( "obj_com_cod" );
				$obj_ca0 = $dby->field ( "obj_ca0" );
				$obj_ca1 = $dby->field ( "obj_ca1" );
				$obj_ej0 = $dby->field ( "obj_ej0" );
				$obj_ej1 = $dby->field ( "obj_ej1" );
				
				if (! isset ( $obj_dep_cod ) || $obj_dep_cod == "")
					$obj_dep_cod_nom = "";
				else
					$obj_dep_cod_nom = $dbz->getval ( "nombre", "SELECT d.`dep_nom` AS nombre FROM `departamento` d WHERE d.`dep_cod`=$obj_dep_cod" );
				
				if (! isset ( $obj_prv_cod ) || $obj_prv_cod == "")
					$obj_prv_cod_nom = "";
				else
					$obj_prv_cod_nom = $dbz->getval ( "nombre", "SELECT d.`prv_nom` AS nombre FROM `provincia` d WHERE d.`prv_cod`='$obj_prv_cod'" );
				
				if (! isset ( $obj_mun_cod ) || $obj_mun_cod == "")
					$obj_mun_cod_nom = "";
				else
					$obj_mun_cod_nom = $dbz->getval ( "nombre", "SELECT d.`mun_nom` AS nombre FROM `municipio` d WHERE d.`mun_cod`='$obj_mun_cod'" );
				
				if (! isset ( $obj_com_cod ) || $obj_com_cod == "")
					$obj_com_cod_nom = "";
				else
					$obj_com_cod_nom = $dbz->getval ( "nombre", "SELECT d.`com_nom` AS nombre FROM `comunidad` d WHERE d.`com_cod`='$obj_com_cod'" );
				
				if($obj_ca1=="")
					$obj_ca1=0;
				else $obj_ca1=intval($obj_ca1);
				if($obj_ca0=="")
					$obj_ca0=0;
				else $obj_ca0=intval($obj_ca0);
				
				if($obj_ej1=="")
					$obj_ej1=0;
				else $obj_ej1=intval($obj_ej1);
				
				if($obj_ej0=="")
					$obj_ej0=0;
				else $obj_ej0=intval($obj_ej0);
				
				$data_beneficiario[]=array("Zona_Geofrafica"=>"$obj_com_cod_nom/$obj_mun_cod_nom/$obj_prv_cod_nom/$obj_dep_cod_nom",
				"programado" => ($obj_ca1+$obj_ca0),"ejecutado" =>($obj_ej1+$obj_ej0));
			}
		}
		return $data_beneficiario;
	}
	/***********************************INFORME DE hitos en FORMATO VERTICAL*********************************************/
	
	function generarInforme_2HITO($pro_cod,$usu_cod) {
		$dbo = new MySQL ( );
		if( $dbo->get (  "SELECT pro_nom,pro_id FROM proyecto WHERE pro_cod=$pro_cod" ))
		{
			$pro_nom=$dbo->field("pro_nom");
			$pro_id=$dbo->field("pro_id");
		}
		$usuario=$this->getNombreUsuario($usu_cod);
		if (! isset ( $pro_nom ))
			$pro_nom = "SIN NOMBRE DE PROYECTO";
		else
			$pro_nom = char_normalize_inversa ( $pro_nom );
		
		$pdf = $this->setCaracteristicasDeHoja ( 'landscape' );
		$this->setPieDePagina ( $pdf, FALSE, $pro_nom,$usuario );
		$this->setLogo ( $pdf );
		$pdf->ezText ( "<b>PLANDE HITOS DEL PROYECTO</b>", 12, array ('justification' => 'center' ) );
		
		$pdf->ezText ( "<b>($pro_id)$pro_nom</b>", 12, array ('justification' => 'center' ) );
		
		$this->getarbolHitos ( $pdf, $pro_cod );
		$dbo->close ();
		
		ob_end_clean();
		$pdf->ezStream ();
	
	}
/***********************************INFORME FINANCIERO*********************************************/
	
	function informeFinanciadoresProyecto($pro_cod,$usu_cod) {
		$dbo = new MySQL ( );
		$usuario=$this->getNombreUsuario($usu_cod);
		$respuesta=$this->getMatrizFinanciadoresReporte($dbo,$pro_cod);
		//$respuesta=$this->getMatrizAportesReporte($dbo,$pro_cod);
		$total=$respuesta["TOTAL"];
		$transacciones=$respuesta["TRANSACCIONES"];
		if($dbo->get("SELECT pro_id,pro_nom,pro_cos,pro_apo,pro_fei,pro_fef FROM proyecto WHERE pro_cod=$pro_cod"))
		{
			//$pdf->selectFont('../lib/php2pdf/fonts/Times-Roman.afm');
			//$pdf->selectFont ( '../lib/php2pdf/fonts/php_Times-Roman.afm' );
			
			$pro_id=$dbo->field("pro_id");
			$pro_nom=char_normalize_inversa($dbo->field("pro_nom"));
			$pro_cos=$dbo->field("pro_cos");
			$pro_apo=$dbo->field("pro_apo");
			$pro_fei=$dbo->field("pro_fei");
			$pro_fef=$dbo->field("pro_fef");
			$saldo=$pro_cos-$total;
			
			$pro_fei=formatoFechaBoliviano($pro_fei);
			$pro_fef=formatoFechaBoliviano($pro_fef);
			
			$pdf = $this->setCaracteristicasDeHoja ( 'landscape' );
			$this->setPieDePagina ( $pdf, FALSE, $pro_nom,$usuario );
			$this->setLogo ( $pdf );
			$pdf->ezText ( "<b>Reporte Financiero</b>\n", 14, array ('justification' => 'center' ) );
			
			$datosPrimarios=array();
			$datosPrimarios[]=array("TITULO"=>"<b>Montos expresados en:</b>","DATO"=>"Bolivianos");
			$datosPrimarios[]=array("TITULO"=>"<b>Fecha inicio:</b>","DATO"=>"$pro_fei");
			$datosPrimarios[]=array("TITULO"=>"<b>Fecha finalización:</b>","DATO"=>"$pro_fef");
			$datosPrimarios[]=array("TITULO"=>"<b>Monto del contrato:</b>","DATO"=>getFormatoColumna($pro_cos,"dinero"));
			$datosPrimarios[]=array("TITULO"=>"<b>Aporte comprometido:</b>","DATO"=>getFormatoColumna($pro_apo,"dinero"));
			$datosPrimarios[]=array("TITULO"=>"<b>Total depositado:</b>","DATO"=>getFormatoColumna($total,"dinero"));
			$datosPrimarios[]=array("TITULO"=>"<b>Saldo:</b>","DATO"=>getFormatoColumna($saldo,"dinero"));
		
			$pdf->ezText ( "<b>($pro_id) $pro_nom</b>\n\n", 12, array ('justification' => 'left' ) );
			$opt = array ("showHeadings" => 0, 'shaded' => 0, 'fontSize' => 12, 'width' => 400 ,'showLines'=> 0);//, 'cols' => $col_opt );
			$pdf->ezTable ( $datosPrimarios, '', '', $opt );
			$pdf->ezText ( "\n\n");
			$dbo->close ();
			
			
			
			//$col_opt = array ('DEPOSITO' => array ('justification' => 'left', 'width' => 100 ) );
			$opt = array ("showHeadings" => 1, 'shaded' => 1, 'fontSize' => 12, 'width' => 400);//, 'cols' => $col_opt );
			$pdf->ezTable ( $transacciones, '', '', $opt );
			
			ob_end_clean();
			$pdf->ezStream ();
			
		}
		else if($dbo->str_error!="")
		{
			echo "Ocurrio un error al tratar de recuperar datos del proyecto,<br>Comuniquese con el administrador del sistema.";
		}
		
	
	}
	function informeAportesProyecto($pro_cod,$usu_cod) {
		$dbo = new MySQL ( );
		$usuario=$this->getNombreUsuario($usu_cod);
		$respuesta=$this->getMatrizAportesReporte($dbo,$pro_cod);
		$total=$respuesta["TOTAL"];
		$transacciones=$respuesta["TRANSACCIONES"];
		if($dbo->get("SELECT pro_id,pro_nom,pro_cos,pro_apo,pro_fei,pro_fef FROM proyecto WHERE pro_cod=$pro_cod"))
		{
			//$pdf->selectFont('../lib/php2pdf/fonts/Times-Roman.afm');
			//$pdf->selectFont ( '../lib/php2pdf/fonts/php_Times-Roman.afm' );
			
			$pro_id=$dbo->field("pro_id");
			$pro_nom=char_normalize_inversa($dbo->field("pro_nom"));
			$pro_cos=$dbo->field("pro_cos");
			$pro_apo=$dbo->field("pro_apo");
			$pro_fei=$dbo->field("pro_fei");
			$pro_fef=$dbo->field("pro_fef");
			$saldo=$pro_apo-$total;
			
			$pro_fei=formatoFechaBoliviano($pro_fei);
			$pro_fef=formatoFechaBoliviano($pro_fef);
			
			$pdf = $this->setCaracteristicasDeHoja ( 'landscape' );
			$this->setPieDePagina ( $pdf, FALSE, $pro_nom,$usuario );
			$this->setLogo ( $pdf );
			$pdf->ezText ( "<b>Aportes</b>\n", 14, array ('justification' => 'center' ) );
			
			$datosPrimarios=array();
			$datosPrimarios[]=array("TITULO"=>"<b>Montos expresados en:</b>","DATO"=>"Bolivianos");
			$datosPrimarios[]=array("TITULO"=>"<b>Fecha inicio:</b>","DATO"=>"$pro_fei");
			$datosPrimarios[]=array("TITULO"=>"<b>Fecha finalización:</b>","DATO"=>"$pro_fef");
			$datosPrimarios[]=array("TITULO"=>"<b>Monto del contrato:</b>","DATO"=>getFormatoColumna($pro_cos,"dinero"));
			$datosPrimarios[]=array("TITULO"=>"<b>Aporte comprometido:</b>","DATO"=>getFormatoColumna($pro_apo,"dinero"));
			$datosPrimarios[]=array("TITULO"=>"<b>Total depositado:</b>","DATO"=>getFormatoColumna($total,"dinero"));
			$datosPrimarios[]=array("TITULO"=>"<b>Saldo:</b>","DATO"=>getFormatoColumna($saldo,"dinero"));
		
			$pdf->ezText ( "<b>($pro_id) $pro_nom</b>\n\n", 12, array ('justification' => 'left' ) );
			$opt = array ("showHeadings" => 0, 'shaded' => 0, 'fontSize' => 12, 'width' => 400 ,'showLines'=> 0);//, 'cols' => $col_opt );
			$pdf->ezTable ( $datosPrimarios, '', '', $opt );
			$pdf->ezText ( "\n\n");
			$dbo->close ();
			
			
			
			//$col_opt = array ('DEPOSITO' => array ('justification' => 'left', 'width' => 100 ) );
			$opt = array ("showHeadings" => 1, 'shaded' => 1, 'fontSize' => 12, 'width' => 400);//, 'cols' => $col_opt );
			$pdf->ezTable ( $transacciones, '', '', $opt );
			ob_end_clean();
			$pdf->ezStream ();
			
		}
		else if($dbo->str_error!="")
		{
			echo "Ocurrio un error al tratar de recuperar datos del proyecto,<br>Comuniquese con el administrador del sistema.";
		}
		
	
	}
	function getMatrizAportesReporte($dbx,$pro_cod)
	{
		$total=0;
		$query="SELECT t.`tra_mon`,t.`tra_fec`
				FROM planificacion_aporte pa, transaccion_contable t,aporte a
				WHERE
				a.`apo_pap_cod`= pa.`pap_cod` AND a.`apo_tra_cod`=t.tra_cod
				AND t.`tra_est`=1 AND
				pa.pap_pro_cod=$pro_cod AND pa.pap_tip=0
				GROUP BY `tra_mon`,`tra_fec` ORDER BY tra_fec";
		$transacciones=array();
		if($dbx->query($query))
		{
			while($dbx->get())
			{
				$tra_mon=$dbx->field("tra_mon");
				$tra_fec=$dbx->field("tra_fec");
				$total+=$tra_mon;
				$transacciones[]=array("DEPOSITO"=>getFormatoColumna($tra_mon,"dinero"),"FECHA"=>formatoFechaCambiar($tra_fec,1));
			}
		}
		
		
		
		return array("TRANSACCIONES"=>$transacciones,"TOTAL"=>$total);
	}
	function getMatrizFinanciadoresReporte($dbx,$pro_cod)
	{
		$total=0;
		$query="SELECT c.con_sig,c.con_nom,tc.tra_mon,tc.tra_fec
			 FROM proyecto_financiador pf,planificacion_pago pp,pago p,transaccion_contable tc,contacto c
			 WHERE pf.pfi_fin_cod=c.con_cod AND
			 pf.pfi_pro_cod=$pro_cod AND pf.pfi_cod=pp.plp_pfi_cod AND p.pag_plp_cod=pp.plp_cod
			 AND p.pag_tra_cod=tc.tra_cod AND tc.tra_est=1 GROUP BY c.con_nom,tc.tra_mon,tc.tra_fec ORDER BY tc.tra_fec";
		$transacciones=array();
		if($dbx->query($query))
		{
			while($dbx->get())
			{
				$con_sig=$dbx->field("con_sig");
				$con_nom=$dbx->field("con_nom");
				$tra_mon=$dbx->field("tra_mon");
				$tra_fec=$dbx->field("tra_fec");
				$total+=$tra_mon;
				$transacciones[]=array("SIGLA"=>$con_sig,"CONTACTO"=>$con_nom,"DEPOSITO"=>getFormatoColumna($tra_mon,"dinero"),"FECHA"=>formatoFechaCambiar($tra_fec,1));
			}
		}
		else if($dbx->str_error!=""){$transacciones[]=array("SIGLA"=>"ERROR","CONTACTO"=>"$query","DEPOSITO"=>"ERROR","FECHA"=>"ERROR");}
		
		
		
		return array("TRANSACCIONES"=>$transacciones,"TOTAL"=>$total);
	}
	
	/***********************************/
	

	function getarbolHitos($pdf, $pro_cod) {
		$contador_res_inter = 1;
		$dbx = new MySql ( );
		$dby = new MySql ( );
		
		$hitosS=array();
		if($dbx->query("select hit_cod,hit_fec from hito where hit_pro_cod=$pro_cod ORDER BY hit_fec"))
		{
			while ($dbx->get())
			{
				$hitosS[]=formatoFechaBoliviano($dbx->field("hit_fec"));
			}
		}
		$numero_dehitos=count($hitosS);
//		$numero_dehitos = $dbx->getval ( "cont", "SELECT COUNT(hit_cod) as cont FROM hito WHERE hit_pro_cod=$pro_cod" );
		if (! isset ( $numero_dehitos ) || $numero_dehitos == "")
			$numero_dehitos = 0;
			
		$data_ni1_temp = array ();
		
		$pdf->ezText ( "OBJETIVO GENERAL\n", 10 );
		if ($dbx->get ( "SELECT ni1_cod,ni1_lba FROM nivel1 WHERE ni1_pro_cod=$pro_cod" )) {
			$ni1_cod = $dbx->field ( 'ni1_cod' );
			$data_ni1_temp [] = $this->getHitosIInforme_2HITO ($pdf, $pro_cod, $ni1_cod, 1 );
			$pdf->ezTable ( $data_ni1_temp, '', '', $this->getCalculoAnchoCols ( $hitosS ) );
			$pdf->ezText ( "\n", 10 );
		}
		
		if ($dbx->query ( "SELECT n2.`ni2_cod`,pc.`pci_nom` FROM nivel2 n2, proyecto_ciclo pc WHERE n2.`ni2_pro_cod`=" . $pro_cod . " AND pc.`pci_cod`=n2.`ni2_pci_cod` ORDER BY n2.`ni2_ord`" )) {
			
			while ( $dbx->get () ) {
				unset ( $data_ni3_temp );
				$data_ni3_temp = array ();
				
				$data_ni3_temp [] = $this->getHitosIInforme_2HITO ( $pdf,$pro_cod, $dbx->field ( 'ni2_cod' ), 2 );
				
				
				$ciclo_nombre=$dbx->field ( 'pci_nom' ) ;
				if ($dby->query ( "SELECT n3.`ni3_cod` FROM nivel3 n3 WHERE n3.`ni3_ni2_cod`=" . $dbx->field ( 'ni2_cod' ) ." ORDER BY n3.`ni3_ord`")) {
					$contador_temp_resultado = 1;
					
					while ( $dby->get () ) {
						
						$data_ni3_temp [] = $this->getHitosIInforme_2HITO ($pdf, $pro_cod, $dby->field ( 'ni3_cod' ), 3 );
						
						$contador_temp_resultado ++;
					}
					
					$pdf->ezText ( "RESULTADO INTERMEDIO $contador_res_inter - $ciclo_nombre\n", 10 );
					$pdf->ezTable ( $data_ni3_temp, '', '', $this->getCalculoAnchoCols ( $hitosS ) );
					$pdf->ezText ( "\n", 10 );
				
				}
				
				$contador_res_inter ++;
			}
		}

	
	}
function getarbolHitosHistorial($pdf, $pro_cod,$versionHito) {
		$contador_res_inter = 1;
		$dbx = new MySql ( );
		$dby = new MySql ( );
		$hitosS=array();
		if($dbx->query("select hit_cod,hit_fec from hito where hit_pro_cod=$pro_cod ORDER BY hit_fec"))
		{
			while ($dbx->get())
			{
				$hitosS[]=formatoFechaBoliviano($dbx->field("hit_fec"));
			}
		}
		$numero_dehitos=count($hitosS);
//		$numero_dehitos = $dbx->getval ( "cont", "SELECT COUNT(hit_cod) as cont FROM hito_historial WHERE hit_pro_cod=$pro_cod AND hit_ver=$versionHito" );
		if (! isset ( $numero_dehitos ) || $numero_dehitos == "")
			$numero_dehitos = 0;
			
		$data_ni1_temp = array ();
		
		$pdf->ezText ( "OBJETIVO GENERAL\n", 10 );
		if ($dbx->get ( "SELECT ni1_cod,ni1_lba FROM nivel1_historial WHERE ni1_pro_cod=$pro_cod AND ni1_ver=$versionHito" )) {
			$ni1_cod = $dbx->field ( 'ni1_cod' );
			$data_ni1_temp [] = $this->getHitosIInforme_2HITO ($pdf, $pro_cod, $ni1_cod, 1  ,TRUE,$versionHito);
			$pdf->ezTable ( $data_ni1_temp, '', '', $this->getCalculoAnchoCols ( $hitosS ) );
			$pdf->ezText ( "\n", 10 );
		}
		$queryNivel1= "SELECT n2.`ni2_cod`,pc.`pci_nom` FROM nivel2_historial n2, proyecto_ciclo pc WHERE n2.`ni2_pro_cod`=" . $pro_cod . " AND n2.ni2_ver=$versionHito AND pc.`pci_cod`=n2.`ni2_pci_cod` ORDER BY n2.`ni2_ord`";
		
		if ($dbx->query ( $queryNivel1 )) {
			
			while ( $dbx->get () ) {
				unset ( $data_ni3_temp );
				$data_ni3_temp = array ();
				
				$data_ni3_temp [] = $this->getHitosIInforme_2HITO ($pdf, $pro_cod, $dbx->field ( 'ni2_cod' ), 2  ,TRUE,$versionHito);
				
				
				$ciclo_nombre=$dbx->field ( 'pci_nom' ) ;
				$queryNivel2="SELECT n3.`ni3_cod` FROM nivel3_historial n3 WHERE n3.ni3_ver=$versionHito AND n3.`ni3_ni2_cod`=" . 
				$dbx->field ( 'ni2_cod' )." ORDER BY n3.`ni3_ord`" ;
				
				if ($dby->query ( $queryNivel2) ){
					$contador_temp_resultado = 1;
					
					while ( $dby->get () ) {
						
						$data_ni3_temp [] = $this->getHitosIInforme_2HITO ($pdf, $pro_cod, $dby->field ( 'ni3_cod' ), 3 ,TRUE,$versionHito);
						
						$contador_temp_resultado ++;
					}
					
					$pdf->ezText ( "RESULTADO INTERMEDIO $contador_res_inter - $ciclo_nombre\n", 10 );
					$pdf->ezTable ( $data_ni3_temp, '', '', $this->getCalculoAnchoCols ( $hitosS ) );
					$pdf->ezText ( "\n", 10 );
				
				}
				
				$contador_res_inter ++;
			}
		}

	
	}
	function getHitosIInforme_2HITO($pdf,$pro_cod, $nivel_cod, $num_nivel,$esHistorial=FALSE,$versionHito=0) {
		$dbx = new MySQL ( );
		if(!$esHistorial)
		$my_query = "SELECT n1.*,u.`uni_nom`,h.`hit_fec`
				FROM nivel" . $num_nivel . "_hito n1,unidad u, hito h
				WHERE n1.`n" . $num_nivel . "h_ni" . $num_nivel . "_cod`=$nivel_cod AND u.`uni_cod`=n1.`n" . $num_nivel . "h_uni_cod` AND h.`hit_cod`=n1.`n" . $num_nivel . "h_hit_cod`
				ORDER BY h.`hit_fec` ASC";
		else $my_query = "SELECT n1.*,u.`uni_nom`,h.`hit_fec`
				FROM nivel" . $num_nivel . "_hito_historial n1,unidad u, hito_historial h
				WHERE n1.`n" . $num_nivel . "h_ni" . $num_nivel . "_cod`=$nivel_cod AND u.`uni_cod`=n1.`n" . $num_nivel . "h_uni_cod` AND h.`hit_cod`=n1.`n" . $num_nivel . "h_hit_cod`
				AND n1.n" . $num_nivel . "h_ver=".$versionHito." AND h.hit_ver=".$versionHito."
				ORDER BY h.`hit_fec` ASC";
		
		//$pdf->ezText($my_query,10);
		$hitos_data = array ();
		
		$hitos_data ['objetivo'] = $this->getDatosResultadoFinal ( $nivel_cod, $pro_cod, $num_nivel );
		$sumaMetaHitos=0;
		$sumaResultadosHitos=0;
		if ($dbx->query ( $my_query )) {
			
			$n = 0;
			
			while ( $dbx->get () ) {
				$n1h_ni1_cod = $dbx->field ( "n" . $num_nivel . "h_ni" . $num_nivel . "_cod" );
				$n1h_hit_cod = $dbx->field ( "n" . $num_nivel . "h_hit_cod" );
				
				$n1h_met = $dbx->field ( "n" . $num_nivel . "h_met" );
				$n1h_res = $dbx->field ( "n" . $num_nivel . "h_res" );
				$n1h_obs = $dbx->field ( "n" . $num_nivel . "h_obs" );
				
				$hit_fec = formatoFechaBoliviano($dbx->field ( "hit_fec" ));
				
				if (isset ( $n1h_met ) && $n1h_met != "")
				{
					if($n1h_met=="0")
						$n1h_met=0;
					else $n1h_met = round ( $n1h_met, 2 );
				}
				else $n1h_met = -1;
				
				if (isset ( $n1h_res ) && $n1h_res != "")
				{
					if($n1h_res=="0")
						$n1h_res=0;
					else $n1h_res = round ( $n1h_res, 2 );
				}
				else $n1h_res = -1;
				
				if (! isset ( $n1h_obs ))
					$n1h_obs = "";
				else
					$n1h_obs = char_normalize_inversa ( $n1h_obs );
				$separador = "";
				if ($n1h_obs == "" && $n1h_met < 0 && $n1h_res < 0)
				{
					if ($n1h_met <=0)
						$n1h_met="";
					if ($n1h_res <=0)
						$n1h_res="";
					$n1h_obs = "";
				}
				else {
					
					
					if ($n1h_met >0 && $n1h_res >0)
						$separador = "  <b>|</b>  ";
					
					if ($n1h_obs == "")
						$n1h_obs = "--------";
					if ($n1h_met >0)
					{
						$sumaMetaHitos+=$n1h_met;
						$n1h_met = "<b>Me:</b>" . $n1h_met;
						
					}
					else $n1h_met="";
					if ($n1h_res >0)
					{
						$sumaResultadosHitos+=$n1h_res;
						$n1h_res = "<b>Re:</b>" . $n1h_res;
						
					}
					else $n1h_res="";
					
				
				}
				
				$hitos_data ["Hito" . ($n + 1) . "[$hit_fec]"] = $n1h_obs . "\n" . $n1h_met . "$separador" . $n1h_res;
				
				$n ++;
			
			}
			$porcentajeEjecutado="";
			if($sumaMetaHitos>0)
				$porcentajeEjecutado="%:".round(($sumaResultadosHitos*100/$sumaMetaHitos),0);
			else $porcentajeEjecutado="%:0";
			$hitos_data ["ACUMULADOS"] = "<b>Me:</b>". $sumaMetaHitos . "$separador \n<b>Re:</b>" . $sumaResultadosHitos."\n".$porcentajeEjecutado;
		
		}
		
		return $hitos_data;
	}
	function getCalculoAnchoCols($hitos) {
		
		$num_hitos=count($hitos);
		if ($num_hitos > 0) {
			$ancho = round ( (550 / $num_hitos), 0 );
			if ($num_hitos == 1) {
				$col_opt = array ('objetivo' => array ('justification' => 'left', 'width' => 400 ) );
			
			} else {
				
				$col_opt = array ();
				$col_opt ['objetivo'] = array ('justification' => 'left', 'width' => 150 );
				for($i = 0; $i < $num_hitos; $i ++) {
					
					$col_opt ["Hito".($i+1)."[".$hitos[$i]."]"] = array ('justification' => 'left', 'width' => $ancho );
				}
			
			}
		} else
			$col_opt = array ('objetivo' => array ('justification' => 'left', 'width' => 700 ) );
		
		$opt = array ("showHeadings" => 1, 'shaded' => 5, 'showLines' => 2, 'fontSize' => 8, 'width' => 700, 'cols' => $col_opt );
		
		return $opt;
	}
	
	/************************************/
	/***********************************INFORME DE APROBACION DE 3 NIVELS, OFERENTE, COORDINADOR, GERENTE*********************************************/
	
	function generarInforme_1HITO($pro_cod, $hito_codigo, $numero_de_hito ,$usu_cod ,$hito_npago) {
		$pdf = $this->setCaracteristicasDeHoja ();
		
		$x_cabecera=40;
		$y_cabecera=800;
		$ancho_cabecera=500;
		$alto_cabecera=50;
		
		
		$pdf->line ( $x_cabecera, $y_cabecera, $x_cabecera+$ancho_cabecera, $y_cabecera);
		$pdf->line ( $x_cabecera+$ancho_cabecera, $y_cabecera, $x_cabecera+$ancho_cabecera, $y_cabecera-$alto_cabecera);
		$pdf->line ( $x_cabecera, $y_cabecera, $x_cabecera, $y_cabecera-$alto_cabecera);
		$pdf->line ( $x_cabecera, $y_cabecera-$alto_cabecera, $x_cabecera+$ancho_cabecera, $y_cabecera-$alto_cabecera);
		
		$ini_tercer_seccion_cabe=410;
		
		$pdf->line ( $x_cabecera+70, $y_cabecera, $x_cabecera+70, $y_cabecera-$alto_cabecera);
		$pdf->line ( $x_cabecera+$ini_tercer_seccion_cabe, $y_cabecera, $x_cabecera+$ini_tercer_seccion_cabe, $y_cabecera-$alto_cabecera);
		
		$this->setPieDePagina ( $pdf, FALSE ,"" , $this->getNombreUsuario($usu_cod));
		$this->setLogo ( $pdf );
		
		
		$ini_y_cabe01=15;
		$ini_y_cabe02=28;
		$ini_y_cabe03=40;
		
		$pdf->addText ( 120, $y_cabecera-25, 13, "Acta de conformidad de cumplimiento de Hito" );
		$pdf->addText ( $x_cabecera+$ini_tercer_seccion_cabe+5, $y_cabecera-$ini_y_cabe01+3, 8, "R-PRG-001" );
		$pdf->addText ( $x_cabecera+$ini_tercer_seccion_cabe+5, $y_cabecera-$ini_y_cabe02, 8, "Versión 1" );
		$pdf->addText ( $x_cabecera+$ini_tercer_seccion_cabe+5, $y_cabecera-$ini_y_cabe03, 8, "Fecha de vigencia");
		$pdf->addText ( $x_cabecera+$ini_tercer_seccion_cabe+5, $y_cabecera-$ini_y_cabe03-8, 8, "13/03/2012" );
		$pdf->line ( $x_cabecera+$ini_tercer_seccion_cabe, $y_cabecera-$ini_y_cabe01, $x_cabecera+$ancho_cabecera, $y_cabecera-$ini_y_cabe01);
		$pdf->line ( $x_cabecera+$ini_tercer_seccion_cabe, $y_cabecera-$ini_y_cabe02-3, $x_cabecera+$ancho_cabecera, $y_cabecera-$ini_y_cabe02-3);
		
		
		
		$this->generarInforme_1HITO_parte1 ( $pdf, $pro_cod );
		$array_financiadores=$this->generarInforme_1HITO_parte2 ( $pdf, $pro_cod );
		
		
		
		
		$posgral_y = 594;
		foreach ($array_financiadores as $index=>$valor)
		{
			$posgral_y-=12;
		}
		$posgral_y = $this->generarInforme_1HITO_parte3 ( $pdf, $pro_cod, $posgral_y );
		$posgral_y += 20;
		$posgral_y = $this->generarInforme_1HITO_parte4 ( $pdf, $pro_cod, $posgral_y );
		$posgral_y += 15;
		
		$posgral_y = $this->generarInforme_1HITO_parte5 ( $pdf, $numero_de_hito, $posgral_y ,$hito_npago);
		$posgral_y += 15;
		$this->generarInforme_1HITO_parte6 ( $pdf, $pro_cod, $hito_codigo, $posgral_y );
		
		
		$pdf->ezText ( "\n", 10 );
		
		$posgral_y=$pdf->y;
		$this->generarInforme_1HITO_parte7 ( $pdf, $pro_cod, $hito_codigo, $numero_de_hito );
		
		ob_end_clean();
		$pdf->ezStream ();
	
	}
	function generarInforme_1HITO_parte1($pdf, $pro_cod) {
		
		$dbx = new MySQL ( );
		
		$financiamiento = "";
		if ($dbx->query ( "SELECT c.`con_nom`  FROM tipo_financiador tf, proyecto_financiador pf,contacto c
				WHERE pf.`pfi_fin_cod`=c.con_cod AND tf.`tipo_financiador`=pf.`pfi_tfi_cod` AND tf.`controlable`=1
				AND pf.`pfi_pro_cod`=$pro_cod" )) {
			$cont = 0;
			while ( $dbx->get () ) {
				if ($cont > 0)
					$financiamiento .= "," . $dbx->field ( 'con_nom' );
				else
					$financiamiento .= $dbx->field ( 'con_nom' );
				$cont ++;
			}
		}
		
		if ($dbx->get ( "SELECT * FROM proyecto WHERE proyecto.`pro_cod`=$pro_cod" )) {
			
			//$coste_proyecto = round ( $dbx->field ( 'pro_cos' ), 2 );
			foreach ( $dbx->fields as $index => $value ) {
				if (! is_integer ( $index ))
					eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
			}
			

			$fuente_finan = 10;
			if (strlen ( $financiamiento ) > 57)
				$fuente_finan = 6;
			
			$this->getUnaCeldaPintada ( $pdf, "Tipo de Financiamiento", char_normalize_inversa("$financiamiento"), 50, 720, 200, 220, $fuente_finan );
			$this->getUnaCeldaPintada_derecha ( $pdf, "Contrato", "$pro_con", 370, 720, 130, 50 );
		
		} else {
			$pdf->ezText ( "<i><b><u>ERROR:No se pudo obtener datos del proyecto</u></b></i>", 12, array ('justification' => 'center' ) );
			$pdf->ezText ( "\n", 10 );
		}
	
	}
	function limpiarComillas($texto)
	{
		$texto=eregi_replace('"','\"',$texto);
		return $texto;
	}
	function generarInforme_1HITO_parte2($pdf, $pro_cod) {
		$dbx = new MySQL ( );
		$dby = new MySQL ( );
		if ($dbx->get ( "SELECT * FROM proyecto WHERE proyecto.`pro_cod`=$pro_cod" )) {
			foreach ( $dbx->fields as $index => $value ) {
				if (! is_integer ( $index ))
					eval ( "\$" . $index . "=\"" . $this->limpiarComillas(char_normalize_inversa ( $dbx->field ( $index ) ) ) ."\";" );
			}
			
			$monto_contraparte = 0;
			/*if ($dby->query ( "SELECT pf.pfi_mon  FROM tipo_financiador tf, proyecto_financiador pf
					WHERE  tf.`tipo_financiador`=pf.`pfi_tfi_cod` AND tf.`controlable`=0
					AND pf.`pfi_pro_cod`=$pro_cod" )) {
				
				while ( $dby->get () ) {
					$monto_contraparte += intval ( $dby->field ( 'pfi_mon' ) );
				
				}
			}*/
			
			$calculador = new clsWorkDays ( );
			$diasdif = $calculador->days_diff ( $pro_fei, $pro_fef, FALSE, FALSE );
			$diasdif = round ( ($diasdif / 30), 1 );
			
			$pdf->ezSetY ( 710 );
			$pdf->ezText ( "1. Datos del Proyecto", 10 );
			
			$this->getUnaCeldaPintada ( $pdf, "Titulo", "$pro_nom", 55, 680, 320, 200, 9 );
			//$this->getUnaCeldaPintada($pdf,"Código","$pro_id",420,680 , 80, 90);
			$this->getUnaCeldaPintada_derecha ( $pdf, "Código", "$pro_id", 420, 680, 80, 45 );
			
			$this->getUnaCeldaPintada_down ( $pdf, "Fecha de inicio", "$pro_fei", 55, 640, 90, 0 ); //125 x aumento
			$this->getUnaCeldaPintada_down ( $pdf, "Fecha de conclusión", "$pro_fef", 170, 640, 90, 45 );
			$this->getUnaCeldaPintada_down ( $pdf, "Duración(meses)", "$diasdif", 285, 640, 90, 45 );
			$this->getUnaCeldaPintada_down ( $pdf, "Aporte(Bs.)", number_format($pro_apo,2), 390, 640, 90, 45 );
			
			//$this->getUnaCeldaPintada_down ( $pdf, "Monto Total FCI(Bs.)", "$pro_cos", 55, 610, 90, 45 );
			//$this->getUnaCeldaPintada_down ( $pdf, "Monto Contraparte(Bs.)", "$monto_contraparte", 240, 610, 90, 45 );
			$inicialIncrememtoY=598;
			$incremetoYCelda=15;
			
			$financiadores=$this->getFinanciadores($pro_cod);
			$montoAcumulado=0;
			foreach ($financiadores as $index=>$valor)
			{
				$this->getUnaCeldaPintada_derecha ( $pdf, $valor['SIGLA'], number_format($valor['MONTO'],2), 55, $inicialIncrememtoY, 90, 120,8 );
				$inicialIncrememtoY=$inicialIncrememtoY-$incremetoYCelda;	
				$montoAcumulado+=$valor['MONTO'];
			}
			
			
			//$monto_total = $monto_contraparte + intval ( $pro_apo ) + intval ( $pro_cos );
			$monto_total =  floatval ( $pro_cos );
			
			$monto_contraparte=$monto_total-$montoAcumulado;
			//$this->getUnaCeldaPintada_down ( $pdf, "Monto Contraparte(Bs.)", number_format($monto_contraparte,2), 240, 610, 90, 45 );
			
			$alto_cuadro=100;
			if(isset($financiadores) && count($financiadores)>0)
			{
				$aumento=count($financiadores)*12;
				$alto_cuadro=$alto_cuadro+$aumento;
			}
			$this->getMarco ( $pdf, 50, 695, 500, $alto_cuadro );
			
			$this->getUnaCeldaPintada_down ( $pdf, "Total Proyecto", number_format($monto_total,2), 400, 610, 90, 45 );
			return $financiadores;
		
		} else {
			$pdf->ezText ( "<i><b><u>ERROR:No se pudo obtener el nombre del proyecto</u></b></i>", 12, array ('justification' => 'center' ) );
			$pdf->ezText ( "\n", 10 );
			return array();
		}
	}
	function getFinanciadores($pro_cod)
	{
		$dby=new MySQL();
		$financiadores=array();
		if($dby->query("SELECT c.con_sig,SUM(f.pfi_mon) AS monto FROM contacto c,proyecto_financiador f WHERE f.pfi_pro_cod=$pro_cod AND c.con_cod=f.pfi_fin_cod GROUP BY c.con_sig  ORDER BY c.con_sig"))
		{
			while($dby->get())
			{
				$sigla=$dby->field("con_sig");
				$monto=$dby->field("monto");
				$financiadores[]=array("SIGLA"=>$sigla,"MONTO"=>$monto);
			}
		}
		return $financiadores;
	}
	function generarInforme_1HITO_parte3($pdf, $pro_cod, $posy_ini = 594) {
		$posgralY = $posy_ini - 29;
		$pdf->ezSetY ( $posy_ini );
		$pdf->ezText ( "2. Datos del Demandante", 10 );
		$dbx = new MySQL ( );
		$dby = new MySQL ( );
		$dbz = new MySQL ( );
		$cont_dem = 0;
		if ($dbx->query ( "SELECT pde_dem_cod FROM proyecto_demandante WHERE `pde_pro_cod`=$pro_cod " )) {
			
			while ( $dbx->get () ) {
				if ($dby->get ( "SELECT * FROM contacto WHERE `con_cod`=" . $dbx->field ( 'pde_dem_cod' ) )) {
					$nombre_con = $sigla = $representante = $ced_id = $dir = "";
					$nombre_con = char_normalize_inversa ( $dby->field ( 'con_nom' ) );
					$sigla = char_normalize_inversa ( $dby->field ( 'con_sig' ) );
					$dir = char_normalize_inversa ( $dby->field ( 'con_dir' ) );
					$cont_repre = 1;
					if ($dbz->query ( "SELECT c.cpe_nom,c.cpe_app,c.cpe_apm,c.cpe_ci,c.cpe_dir  FROM contacto_persona c,contactopersona_contacto cpc WHERE cpc.cpc_con_cod=" . $dbx->field ( 'pde_dem_cod' ) . " AND cpc.cpc_cpe_cod=c.cpe_cod AND cpc.cpc_pco=1 ORDER BY c.cpe_nom LIMIT 1" )) {
						
						while ( $dbz->get () ) {
							if ($cont_repre > 1) {
								$representante .= "\n$cont_repre." . char_normalize_inversa ( $dbz->field ( 'cpe_nom' ) . " " . $dbz->field ( 'cpe_app' ) . " " . $dbz->field ( 'cpe_apm' ) );
								$ced_id = "\n$cont_repre." . $dbz->field ( 'cpe_ci' );
								$dir = "\n$cont_repre." . $dbz->field ( 'cpe_dir' );
							} else {
								$representante .= "" . char_normalize_inversa ( $dbz->field ( 'cpe_nom' ) . " " . $dbz->field ( 'cpe_app' ) . " " . $dbz->field ( 'cpe_apm' ) );
								$ced_id = "" . $dbz->field ( 'cpe_ci' );
							
							}
							
						//$cont_repre++;
						}
					}
					$alto = $cont_repre * 13;
					$this->getUnaCeldaPintada ( $pdf, "Nombre", "$nombre_con", 55, $posgralY, 300, 200, 9 );
					$this->getUnaCeldaPintada_derecha ( $pdf, "Sigla", "$sigla", 410, $posgralY, 100, 35, 8 );
					
					$this->getUnaCeldaPintada_derecha ( $pdf, "Representante", "$representante", 55, $posgralY - 35, 200, 90, 9, $alto );
					$this->getUnaCeldaPintada_derecha ( $pdf, "Cedula de Identidad", "$ced_id", 350, $posgralY - 35, 90, 105, 9, $alto );
					
					$this->getUnaCeldaPintada_derecha ( $pdf, "Dirección", "$dir", 55, $posgralY - 55, 350, 90, 9 );
					
					$posgralY -= 90;
				
				}
				$cont_dem ++;
			}
		
		} else {
			$pdf->ezText ( "<i><b><u>No se pudo obtener datos de los demandantes</u></b></i>", 12, array ('justification' => 'center' ) );
			$pdf->ezText ( "\n", 10 );
			$posgralY -= 40;
		}
		if ($cont_dem == 0)
			$this->getMarco ( $pdf, 50, $posy_ini - 14, 500, 20 );
		else
			$this->getMarco ( $pdf, 50, $posy_ini - 14, 500, $cont_dem * 85 );
		
		return $posgralY;
	}
	function generarInforme_1HITO_parte4($pdf, $pro_cod, $posy_ini) {
		
		$posgralY = $posy_ini - 29;
		$pdf->ezSetY ( $posy_ini );
		$pdf->ezText ( "3. Datos del Oferente", 10 );
		$dbx = new MySQL ( );
		$dby = new MySQL ( );
		$dbz = new MySQL ( );
		$cont_dem = 0;
		if ($dbx->get ( "SELECT pro_ofe_cod FROM proyecto WHERE `pro_cod`=$pro_cod " )) {
			
			if ($dby->get ( "SELECT * FROM contacto WHERE `con_cod`=" . $dbx->field ( 'pro_ofe_cod' ) )) {
				$nombre_con = $sigla = $representante = $ced_id = $dir = "";
				$nombre_con = char_normalize_inversa ( $dby->field ( 'con_nom' ) );
				$sigla = char_normalize_inversa ( $dby->field ( 'con_sig' ) );
				$nit = char_normalize_inversa ( $dby->field ( 'con_nit' ) );
				$dir = char_normalize_inversa ( $dby->field ( 'con_dir' ) );
				$cont_repre = 1;
				if ($dbz->query ( "SELECT c.cpe_nom,c.cpe_app,c.cpe_apm,c.cpe_ci,c.cpe_dir  FROM contacto_persona c,contactopersona_contacto cpc WHERE cpc.cpc_con_cod=" . $dbx->field ( 'pro_ofe_cod' ) . " AND cpc.cpc_cpe_cod=c.cpe_cod AND cpc.cpc_pco=1 ORDER BY c.cpe_nom LIMIT 1" )) {
					
					while ( $dbz->get () ) {
						if ($cont_repre > 1) {
							$representante .= "\n$cont_repre." . char_normalize_inversa ( $dbz->field ( 'cpe_nom' ) . " " . $dbz->field ( 'cpe_app' ) . " " . $dbz->field ( 'cpe_apm' ) );
							$ced_id = "\n$cont_repre." . $dbz->field ( 'cpe_ci' );
							$dir = "\n$cont_repre." . $dbz->field ( 'cpe_dir' );
						} else {
							$representante .= "" . char_normalize_inversa ( $dbz->field ( 'cpe_nom' ) . " " . $dbz->field ( 'cpe_app' ) . " " . $dbz->field ( 'cpe_apm' ) );
							$ced_id = "" . $dbz->field ( 'cpe_ci' );
						
						}
						
					//$cont_repre++;
					}
				}
				$alto = $cont_repre * 13;
				$this->getUnaCeldaPintada ( $pdf, "Nombre", "$nombre_con", 55, $posgralY, 300, 200, 9 );
				$this->getUnaCeldaPintada_derecha ( $pdf, "Sigla", "$sigla", 410, $posgralY, 100, 35, 9 );
				$this->getUnaCeldaPintada_derecha ( $pdf, "NIT", "$nit", 410, $posgralY - 18, 100, 35, 9 );
				
				$this->getUnaCeldaPintada_derecha ( $pdf, "Representante", "$representante", 55, $posgralY - 35, 200, 90, 9, $alto );
				$this->getUnaCeldaPintada_derecha ( $pdf, "Cedula de Identidad", "$ced_id", 350, $posgralY - 35, 90, 105, 9, $alto );
				
				$this->getUnaCeldaPintada_derecha ( $pdf, "Dirección", "$dir", 55, $posgralY - 55, 350, 90, 9 );
				
				$posgralY -= 90;
				$cont_dem ++;
			}
			else{
				$posgralY -= 40;
				$pdf->ezText ( "<i><b><u>No se pudo obtener datos del oferente</u></b></i>", 12, array ('justification' => 'center' ) );
				$pdf->ezText ( "\n", 10 );
			}
			
		
		} else {
			$pdf->ezText ( "<i><b><u>No se pudo obtener datos del oferente</u></b></i>", 12, array ('justification' => 'center' ) );
			$pdf->ezText ( "\n", 10 );
			$posgralY -= 40;
		}
		if ($cont_dem == 0)
			$this->getMarco ( $pdf, 50, $posy_ini - 14, 500, 20 );
		else
			$this->getMarco ( $pdf, 50, $posy_ini - 14, 500, $cont_dem * 85 );
		
		return $posgralY;
	}
	function generarInforme_1HITO_parte5($pdf, $num_hito, $posy_ini ,$nro_pago) {
		$posgralY = $posy_ini - 29;
		$pdf->ezSetY ( $posy_ini );
		$pdf->ezText ( "4. Cumplimiento de Resultados", 10 );
		
		$dbx = new MySQL ();
		
		$dby = new MySQL ( );
		$dbz = new MySQL ( );
		$cont_dem = 0;
		
		if(!isset($nro_pago) || $nro_pago<=0)
			$nro_pago=$num_hito;
		
		
		$this->getUnaCeldaPintada_derecha ( $pdf, "Nº Pago", "$nro_pago", 55, $posgralY, 100, 45, 9 );
		$this->getUnaCeldaPintada_derecha ( $pdf, "Nº de HITO", "$num_hito", 300, $posgralY, 100, 60, 9 );
		$this->getMarco ( $pdf, 50, $posy_ini - 14, 500, 20 );
		return $posgralY;
	}
	function generarInforme_1HITO_parte6($pdf, $pro_cod, $num_hito, $posy_ini) {
		$posgralY = $posy_ini - 50;
		
		$this->getUnaCeldaPintada_derecha ( $pdf, "", "Resultado planificado en HITO", 45, $posgralY, 120, 0, 8, 26, 10 );
		$this->getUnaCeldaPintada_derecha ( $pdf, "", "Informe de Cumplimiento", 165, $posgralY + 13, 200, 0, 8 );
		$this->getUnaCeldaPintada_derecha ( $pdf, "", "Meta", 165, $posgralY, 40, 0, 7, 13, 3 );
		$this->getUnaCeldaPintada_derecha ( $pdf, "", "Resultado", 205, $posgralY, 40, 0, 7, 13, 3 );
		$this->getUnaCeldaPintada_derecha ( $pdf, "", "Cumple", 245, $posgralY, 40, 0, 7, 13, 3 );
		$this->getUnaCeldaPintada_derecha ( $pdf, "", "No Cumple", 285, $posgralY, 40, 0, 7, 13, 3 );
		$this->getUnaCeldaPintada_derecha ( $pdf, "", "Parcial", 325, $posgralY, 40, 0, 7, 13, 3 );
		$this->getUnaCeldaPintada_derecha ( $pdf, "", "Observaciones", 365, $posgralY, 90, 0, 8, 26, 10 );
		$this->getUnaCeldaPintada_derecha ( $pdf, "", "Recomendaciones", 455, $posgralY, 90, 0, 8, 26, 10 );
		
		//$this->getMarco($pdf,50,$posy_ini-14,500,20);
		

		$posgralY = $posy_ini - 50;
		$pdf->ezSetY ( $posgralY );
		
		$col_opt = array ('res' => array ('justification' => 'left', 'width' => 120 ), 'meta' => array ('justification' => 'left', 'width' => 40 ), 'resultado' => array ('justification' => 'left', 'width' => 40 ), 'cumple' => array ('justification' => 'left', 'width' => 40 ), 'no_cumple' => array ('justification' => 'left', 'width' => 40 ), 'parcial' => array ('justification' => 'left', 'width' => 40 ), 'obs' => array ('justification' => 'left', 'width' => 90 ), 'reco' => array ('justification' => 'left', 'width' => 90 ) );
		
		$opt = array ("showHeadings" => 0, 'shaded' => 1, 'fontSize' => 8, 'width' => 500, 'cols' => $col_opt );
		
		$data = $this->getDatosHitos ( $num_hito, $pro_cod );
		
		$pdf->ezTable ( $data, '', '', $opt );
		
		return $posgralY;
	}
	function generarInforme_1HITO_parte7($pdf, $pro_cod, $codigo_hito, $num_hito) {
		
		$dbq = new MySQL ( );
		$dbx = new MySQL ( );
		$dbr = new MySQL ( );
		$uso_cod = $dbq->getval ( "uso_cod", "SELECT pr.uso_cod FROM proyecto_responsables pr 
									WHERE  pr.uso_pro_cod=$pro_cod" );
		$estado_oferente = $dbq->getval ( "pre_est", "SELECT prh.pre_est FROM proyecto_responsables_hitos prh
										WHERE prh.pre_hit_cod=$codigo_hito AND prh.pre_uso_cod=$uso_cod" );
		
		$coordinador_nombre = "";
		$gerente_nombre = "";
		$director_nombre = "";
		
		$coordinador_firma = "0";
		$gerente_firma = "0";
		$director_firma = "0";
		
		$tit_cor = "";
		$tit_ger = "";
		$tit_dir = "";
		
		$fec_cor = "";
		$fec_ger = "";
		$fec_dir = "";
		
		$des_cor = "";
		$des_ger = "";
		$des_dir = "";
		
		$fir_cor = "";
		$fir_ger = "";
		$fir_dir = "";
		
		if (isset ( $uso_cod )) {
			
			if ($dbx->get ( "SELECT * FROM proyecto_responsables WHERE uso_cod=$uso_cod" )) {
				$uso_cor_cod = $dbx->field ( 'uso_cor_cod' );
				$uso_ger_cod = $dbx->field ( 'uso_ger_cod' );
				$uso_dir_cod = $dbx->field ( 'uso_dir_cod' );
				
				if ($dbr->get ( "SELECT usu_cod,usu_nom,usu_app,usu_apm,usu_fir  FROM seg_usuarios WHERE usu_cod=$uso_cor_cod" )) {
					$coordinador_nombre = $dbr->field ( 'usu_nom' ) . " " . $dbr->field ( 'usu_app' ) . " " . $dbr->field ( 'usu_apm' );
					
					if($dbr->field ( 'usu_fir' )=="1")
						$coordinador_firma=$dbr->field ( 'usu_cod' );
					
				}
				if ($dbr->get ( "SELECT usu_cod,usu_nom,usu_app,usu_apm,usu_fir  FROM seg_usuarios WHERE usu_cod=$uso_ger_cod" )) {
					$gerente_nombre = $dbr->field ( 'usu_nom' ) . " " . $dbr->field ( 'usu_app' ) . " " . $dbr->field ( 'usu_apm' );
					
					if($dbr->field ( 'usu_fir' )=="1")
						$gerente_firma=$dbr->field ( 'usu_cod' );
				}
				if ($dbr->get ( "SELECT usu_cod,usu_nom,usu_app,usu_apm,usu_fir  FROM seg_usuarios WHERE usu_cod=$uso_dir_cod" )) {
					$director_nombre = $dbr->field ( 'usu_nom' ) . " " . $dbr->field ( 'usu_app' ) . " " . $dbr->field ( 'usu_apm' );

					if( $dbr->field ( 'usu_fir' )=="1")
						$director_firma=$dbr->field ( 'usu_cod' );
				}
				
				$tit_cor = $dbx->field ( 'uso_cor_des' );
				$tit_ger = $dbx->field ( 'uso_ger_des' );
				$tit_dir = $dbx->field ( 'uso_dir_des' );
				$tit_cor = char_normalize_inversa ( "$tit_cor" );
				$tit_ger = char_normalize_inversa ( "$tit_ger" );
				$tit_dir = char_normalize_inversa ( "$tit_dir" );
			
			}
		
		}
		
		if ($dbq->get ( "SELECT * FROM proyecto_responsables_hitos WHERE pre_uso_cod=$uso_cod AND pre_hit_cod=$codigo_hito" )) {
			$fec_cor = $dbq->field ( 'pre_fec_cor' );
			$fec_ger = $dbq->field ( 'pre_fec_ger' );
			$fec_dir = $dbq->field ( 'pre_fec_dir' );
			
			$des_cor = $dbq->field ( 'pre_des_cor' );
			$des_ger = $dbq->field ( 'pre_des_ger' );
			$des_dir = $dbq->field ( 'pre_des_dir' );
			
			$fir_cor = $dbq->field ( 'pre_fir_cor' );
			$fir_ger = $dbq->field ( 'pre_fir_ger' );
			$fir_dir = $dbq->field ( 'pre_fir_dir' );
		
		}
		
		$texto1_01 = char_normalize_inversa ( "$des_cor" );
		$texto1_02 = char_normalize_inversa ( "$des_ger" );
		$texto1_03 = char_normalize_inversa ( "$des_dir" );
		
		
		
		if ($estado_oferente != "0") {
			$pdf->ezText ( "\n", 10 );
			$pdf->ezText ( "<b>Conformidad y Conclusiones:</b>", 10 );
			$pdf->ezText ( "\n", 10 );
		}
		if ($estado_oferente == "1") {
			
			$this->getFirmaNivel ( $pdf, "$texto1_01", "", "$coordinador_nombre","$coordinador_firma",$fir_cor, "$tit_cor", "$fec_cor", 20 );
		}
		
		if ($estado_oferente == "2") {
			$this->getFirmaNivel ( $pdf, "$texto1_01", "", "$coordinador_nombre","$coordinador_firma",$fir_cor, "$tit_cor", "$fec_cor", 20 );
			$this->getFirmaNivel ( $pdf, "$texto1_02", "", "$gerente_nombre","$gerente_firma",$fir_ger, "$tit_ger", "$fec_ger", 20 );
		}
		
		if ($estado_oferente == "3") {
			$this->getFirmaNivel ( $pdf, "$texto1_01", "", "$coordinador_nombre","$coordinador_firma",$fir_cor, "$tit_cor", "$fec_cor", 20 );
			$this->getFirmaNivel ( $pdf, "$texto1_02", "", "$gerente_nombre","$gerente_firma",$fir_ger, "$tit_ger", "$fec_ger", 20 );
			$this->getFirmaNivel ( $pdf, "$texto1_03", "", "$director_nombre","$director_firma",$fir_dir, "$tit_dir", "$fec_dir", 20 );
		}
	
	}
	function getFirmaNivel($pdf, $texto_1, $texto_2, $nombre, $firma,$seFirma, $cargo, $fecha, $alto_texto_1 = 20) {
		if($pdf->y<=200)
		{
			$pdf->ezNewPage();	
			$pdf->ezText ( "\n\n", 10 );
		}
		$pdf->ezText ( "$texto_1", 10 );
		//$this->getMarco ( $pdf, 48, $pdf->y + 10, 500, $alto_texto_1 );
		
		$posgralY = $pdf->y - 10;
		$this->getMarco ( $pdf, 48, $posgralY+5, 500, 75 );
		$posgralY -= 22;
		$this->getUnaCeldaPintada_derecha ( $pdf, "Nombre", "$nombre", 55, $posgralY, 190, 80, 9 );
		$posgralY -= 13;
		$this->getUnaCeldaPintada_derecha ( $pdf, "Cargo", "$cargo", 55, $posgralY, 190, 80, 9 );
		$posgralY -= 13;
		$this->getUnaCeldaPintada_derecha ( $pdf, "Fecha", "$fecha", 55, $posgralY, 190, 80, 9 );
		$posgralY -= 12;
		$pdf->ezSetY ( $posgralY );
		$pdf->ezText ( "$texto_2", 10 );
		$posgralY -= 14;
		$pdf->ezSetY ( $posgralY );
		
		
		
		if(intval($firma)>0)
			$this->setFirma($pdf,$firma,$seFirma);
		$pdf->addText ( 440, $posgralY + 20, 10, "Firma" );
		$pdf->line ( 380, $posgralY + 30, 530, $posgralY + 30 );
		
	
	}
	
	function getDatosHitos($num_hito, $pro_cod) { /*
		$dbx = new MySQL ( );
		$data=array();
		
		$data_sub=array("res"=>"Elaborada una linea de base en el área de ejecución delp proyecto (Aplicaciñon de 40 encuestas.)","meta"=>"50","resultado"=>"35",
				"cumple"=>"X","no_cumple"=>" ","parcial"=>" ","obs"=>"Se ha realizado un censo a los 40 productores beneficiarios del proyecto. Se adjunta formulario de encuestas.","reco"=>" ");
		for($i=1;$i<5;$i++)
			$data[]=$data_sub;*/
		
		$dbx = new MySql ( );
		$dby = new MySql ( );
		$dbr = new MySql ( );
		$contadoN2=0;
		$data = array ();
		
		$consulta="SELECT n2.`ni2_cod`,pc.`pci_nom` FROM nivel2 n2, proyecto_ciclo pc WHERE n2.`ni2_pro_cod`=" . $pro_cod . " AND pc.`pci_cod`=n2.`ni2_pci_cod` ORDER BY n2.`ni2_ord`";
		
		if ($dbx->query ($consulta)) 
		{
			
			while ( $dbx->get () ) {
				
				$contadoN2++;
				
				$ni2_cod=$dbx->field ( 'ni2_cod' );
				$cont_aux=0;
				if ($dby->query ( "SELECT n3.`ni3_cod` FROM nivel3 n3 WHERE n3.`ni3_ni2_cod`=" . $ni2_cod ." ORDER BY n3.`ni3_ord`")) {
					while ( $dby->get () ) {
						$ni3_cod = $dby->field ( 'ni3_cod' );
						$datos_hito = $this->getDatosHito ( $num_hito, $ni3_cod,$pro_cod );
						$meta = $datos_hito ['meta'];
						$resultado = $datos_hito ['resultado'];
						if ($meta != "" || $resultado != "")
							$cont_aux++;
					}
				}
				
				
				if ($dby->query ( "SELECT n3.`ni3_cod` FROM nivel3 n3 WHERE n3.`ni3_ni2_cod`=" . $ni2_cod ." ORDER BY n3.`ni3_ord` ASC,n3.`ni3_cod` ASC")) {
					
					/*$cantidad=$dbr->getval("num","SELECT COUNT(n3.`ni3_cod`)AS num FROM nivel3 n3 WHERE n3.`ni3_ni2_cod`=" . $ni2_cod);*/
					if($cont_aux>0)
					{
						
						$data [] = array ("res" => strtoupper( $dbx->field("pci_nom")." (".$contadoN2.")"), "meta" => "---", "resultado" => "---", "cumple" => "---", "no_cumple" => "---", "parcial" => "---", "obs" => "---", "reco" => "---" );
					}
					
					while ( $dby->get () ) {
						$ni3_cod = $dby->field ( 'ni3_cod' );
						$nombre_resultado = $this->getDatosResultadoFinal ( $ni3_cod, $pro_cod );
						$datos_hito = $this->getDatosHito ( $num_hito, $ni3_cod ,$pro_cod);
						
						$meta = $datos_hito ['meta'];
						$resultado = $datos_hito ['resultado'];
						$cumple = $datos_hito ['cumple'];
						$no_cumple = $datos_hito ['no_cumple'];
						$parcial = $datos_hito ['parcial'];
						$observacion = $datos_hito ['observacion'];
						$recomendacion = $datos_hito ['recomendacion'];
						
						if ($meta != "" || $resultado != "") {
							$data [] = array ("res" => $nombre_resultado, "meta" => $meta, "resultado" => $resultado, "cumple" => $cumple, "no_cumple" => $no_cumple, "parcial" => $parcial, "obs" => $observacion, "reco" => "$recomendacion" );
						}
						
					/*$data[]=array("res"=>"$nombre_resultado","meta"=>"X","resultado"=>"X","cumple"=>"X",
						"no_cumple"=>"X","parcial"=>"X","obs"=>"X","reco"=>"");*/
					
					}
				
				}
			
			}
		}
		
		return $data;
	}
	function getDatosResultadoFinal($ni3_cod, $pro_cod, $nivel = 3) {
		$codi_hito_sql = " AND n1.ni" . $nivel . "_cod=$ni3_cod ";
		$resultado_dato = "";
		$dbx = new MySQL ( );
		$my_query = "SELECT n1.*,u.`uni_nom` FROM nivel$nivel n1,unidad u WHERE n1.ni" . $nivel . "_pro_cod=$pro_cod AND u.`uni_cod`=n1.`ni" . $nivel . "_uni_cod`" . $codi_hito_sql . " LIMIT 1";
		
		if ($dbx->query ( $my_query )) 

		{
			while ( $dbx->get () ) 

			{
				$ni1_cod = $dbx->field ( "ni" . $nivel . "_cod" );
				
				$ni1_ind = $dbx->field ( "ni" . $nivel . "_ind" );
				$ni1_obs = $dbx->field ( "ni" . $nivel . "_obs" );
				$ni1_lba = $dbx->field ( "ni" . $nivel . "_lba" );
				if (! isset ( $ni1_ind ))
					$ni1_ind = "";
				else
					$ni1_ind = char_normalize_inversa ( $ni1_ind );
				
				if (! isset ( $ni1_obs ))
					$ni1_obs = "";
				else
					$ni1_obs = char_normalize_inversa ( $ni1_obs );
				
				if (isset ( $ni1_lba ))
					$ni1_lba = round ( $ni1_lba, 2 );
				else
					$ni1_lba = "0";
				
				$uni_nom = $dbx->field ( "uni_nom" );
				$resultado_dato .= "$ni1_ind\n<i><b>L.Base:</b>$ni1_lba</i>\n<i><b>Unidad:</b>$uni_nom</i>";
			}
		
		}
		return $resultado_dato;
	}
	function getDatosHito($num_hito, $ni3_cod,$pro_cod) {
		$datos_hito = array ();
		$dbx = new MySQL ( );
		$dbi=new MySQL();
		$my_query = "SELECT n1.*,u.`uni_nom`,h.`hit_fec`
				FROM nivel3_hito n1,unidad u, hito h
				WHERE n1.`n3h_ni3_cod`=$ni3_cod AND u.`uni_cod`=n1.`n3h_uni_cod` AND h.`hit_cod`=n1.`n3h_hit_cod`
				ORDER BY h.`hit_fec` ASC";
		
		$hitos_temp=array();
		
		if ($dbi->query ( "SELECT h.hit_cod FROM hito h WHERE h.hit_pro_cod=$pro_cod ORDER BY h.hit_fec" ))
		{
			while($dbi->get())
				$hitos_temp[]=$dbi->field('hit_cod');
		}
		if ($dbx->query ( $my_query )) {
			
			$n = 0;
			
			while ( $dbx->get () ) {
				if ($hitos_temp[$n] == $num_hito) {
					//$n1h_ni1_cod = $dbx->field ( "n3h_ni3_cod" );
					//$n1h_hit_cod = $dbx->field ( "n3h_hit_cod" );
					//$n1h_lba = $dbx->field ( "n3h_lba" );
					$n1h_met = $dbx->field ( "n3h_met" );
					$n1h_res = $dbx->field ( "n3h_res" );
					$n1h_obs = $dbx->field ( "n3h_obs" );
					$n1h_rec = $dbx->field ( "n3h_rec" );
					$n1h_cum = $dbx->field ( "n3h_cum" );
					
					//$uni_nom = $dbx->field ( "uni_nom" );
					//$hit_fec = $dbx->field ( "hit_fec" );
					

					//if(isset($n1h_lba))
					//	$n1h_lba= round ( $n1h_lba, 2 );
					if (isset ( $n1h_met ))
						$n1h_met = round ( $n1h_met, 2 );
					else
						$n1h_met = "";
					if (isset ( $n1h_res ))
						$n1h_res = round ( $n1h_res, 2 );
					else
						$n1h_res = "";
						//if(isset($hit_fec))
					//	$hit_fec=formatoFechaBoliviano ( $hit_fec );
					if (isset ( $n1h_obs ))
						$n1h_obs = char_normalize_inversa ( $n1h_obs );
					else
						$n1h_obs = "";
					
					if (isset ( $n1h_rec ))
						$n1h_rec = char_normalize_inversa ( $n1h_rec );
					else
						$n1h_rec = "";
					
					$cumple = "";
					$nocumple = "";
					$parcial = "";
					if($n1h_met != "" || $n1h_res != "")
					{
					if ($n1h_met == "" ) 
						$n1h_met=0;
					
					if ( $n1h_res == "") 
						$n1h_res=0;
					
						if (isset ( $n1h_cum ) && $n1h_cum!="") {
							switch ($n1h_cum) {
								case "1" :
									$cumple = "X";
									break;
								case "2" :
									$nocumple = "X";
									break;
								case "3" :
									$parcial = "X";
									break;
								default :
									break;
							}
							
						} else {
							
							if ($n1h_res >= $n1h_met)
								$cumple = "X";
							else {
								$diferencia = round ( $n1h_met / 3, 0 );
								if ($n1h_res < $n1h_met && $n1h_res >= $n1h_met - $diferencia)
									$parcial = "X";
								else
									$nocumple = "X";
							}
							
						
						}
					}
					
					
					$datos_hito = array ("meta" => $n1h_met, "resultado" => $n1h_res, "cumple" => $cumple, "no_cumple" => $nocumple, "parcial" => $parcial, "observacion" => $n1h_obs, "recomendacion" => $n1h_rec );
					break;
				}
				$n ++;
			
			}
		
		}
		if (count ( $datos_hito ) == 0)
			$datos_hito = array ("meta" => "", "resultado" => "", "cumple" => "", "no_cumple" => "", "parcial" => "", "observacion" => "", "recomendacion" => "" );
		return $datos_hito;
	}
	/***********************************FUNCIONES COMUNES DE CELDAS*********************************************/
	function getUnaCeldaPintada($pdf, $titulo, $texto, $xpos, $ypos, $ancho, $incremento, $tam_fuente = 10) {
		$opt = array ("showHeadings" => 0, 'shaded' => 2, 'fontSize' => $tam_fuente, 'xPos' => ($xpos + $incremento), 'width' => $ancho );
		$data = array (array ("dato" => char_normalize_inversa($texto) ) );
		$pdf->addText ( $xpos, $ypos, 10, "<b>".char_normalize_inversa($titulo)."</b>" );
		$pdf->ezSetY ( $ypos + 12 );
		$pdf->ezTable ( $data, '', '', $opt );
	
	}
	function getUnaCeldaPintada_derecha($pdf, $titulo, $texto, $xpos, $ypos, $ancho, $incremento, $tam_fuente = 10, $alto = 13, $desplaz = 0) {
		$this->getMarcoVer2 ( $pdf, $xpos + $incremento - 3, $ypos - 2, $ancho, $alto );
		$pdf->setColor ( 0, 0, 0 );
		$pdf->addText ( $xpos, $ypos, 10, "<b>".char_normalize_inversa($titulo)."</b>" );
		$pdf->addText ( $xpos + $incremento, $ypos + $desplaz, $tam_fuente, char_normalize_inversa("$texto") );
	
	}
	function getUnaCeldaPintada_down($pdf, $titulo, $texto, $xpos, $ypos, $ancho, $incremento) {
		$this->getMarcoVer2 ( $pdf, $xpos, $ypos - 13, $ancho, 11 );
		$pdf->setColor ( 0, 0, 0 );
		$pdf->addText ( $xpos, $ypos, 10, "<b>$titulo</b>" );
		$pdf->addText ( $xpos + 2, $ypos - 11, 10, "$texto" );
	
	}
	function getMarco($pdf, $xpos, $ypos, $ancho = 500, $alto = 300) {
		$pdf->setStrokeColor ( 0.7, 0.7, 0.7 );
		//$pdf->line ( $xpos, $ypos, $xpos + $ancho, $ypos );
		//$pdf->line ( $xpos, $ypos, $xpos, $ypos - $alto );
		//$pdf->line ( $xpos + $ancho, $ypos, $xpos + $ancho, $ypos - $alto );
		$pdf->line ( $xpos, $ypos - $alto, $xpos + $ancho, $ypos - $alto );
		$pdf->setColor ( 0, 0, 0 );
	
	}
	function getMarcoVer2($pdf, $xpos, $ypos, $ancho = 500, $alto = 300) {
		$pdf->setColor ( 0.7, 0.7, 0.7 );
		$pdf->setStrokeColor ( 0, 0, 0 );
		$pdf->setLineStyle ( 1 );
		
		$pdf->filledrectangle ( $xpos, $ypos, $ancho, $alto );
		$pdf->rectangle ( $xpos, $ypos, $ancho, $alto );
	}
	function puntos_cm($medida, $resolucion = 72) {
		//// 2.54 cm / pulgada
		return ($medida / (2.54)) * $resolucion;
	}
	
	/***********************************SEGUNDO INFORME*********************************************/
	
	function generarSegundoInforme($pro_cod,$usu_cod) {
		$pdf = $this->setCaracteristicasDeHoja ();
		
		$this->getTitulo ( $pdf, $pro_cod );
		
		$this->getPrimerNivel ( $pdf, $pro_cod );
		
		$this->segundoNivel ( $pdf, $pro_cod );
		
		$pdf->ezStream ();
	
	}
	
	
	function generarSegundoInformeHistorial($pro_cod,$versionHito,$usu_cod) {
		
		$usuario=$this->getNombreUsuario($usu_cod);
		$dbo = new MySQL ( );
		
		if($dbo->get( "SELECT p.pro_nom,p.pro_id,h.hit_fre,h.hit_use FROM proyecto p,hito_historial h 
		WHERE p.pro_cod=h.hit_pro_cod AND pro_cod=$pro_cod AND h.hit_ver=$versionHito LIMIT 1" ))
		{
			
			$textoReformulado="";
			$pro_nom=$dbo->field("pro_nom");
			$pro_id=$dbo->field("pro_id");
			$hit_fre=$dbo->field("hit_fre");
			$hit_use=$dbo->field("hit_use");
			if(isset($hit_use) && $hit_use!="")
				$textoReformulado.="$hit_use reformulo en ";
			if(isset($hit_fre) && $hit_fre!="" && $hit_fre!="0000-00-00 00:00:00" && $hit_fre!="1899-12-29")
				$textoReformulado.="fecha ".formatoFechaBolivianoConHora($hit_fre);
			if(trim($textoReformulado)!="")
				$textoReformulado="($textoReformulado)";
			else $textoReformulado="\n(No se dispone de la fecha reformulada debido a que fueron reformulados antes de las actualizaciones que se realizo al sistema.)";
				echo $textoReformulado;
			if (! isset ( $pro_nom ))
				$pro_nom = "SIN NOMBRE DE PROYECTO";
			else
				$pro_nom = char_normalize_inversa ( $pro_nom );
			
			$pdf = $this->setCaracteristicasDeHoja ( 'landscape' );
			$this->setPieDePagina ( $pdf, FALSE, $pro_nom ,$usuario);
			$this->setLogo ( $pdf );
			$pdf->ezText ( "<b>PLANDE HITOS DEL PROYECTO (Reformulado en)</b>", 12, array ('justification' => 'center' ) );
			$pdf->ezText ( "<b>$textoReformulado</b>", 8, array ('justification' => 'center' ) );
			$pdf->ezText ( "<b>($pro_id)$pro_nom</b>\n", 12, array ('justification' => 'center' ) );
			
			$this->getarbolHitosHistorial ( $pdf, $pro_cod ,$versionHito);
			$dbo->close ();
			
			ob_end_clean();
			$pdf->ezStream ();
		}else {
		if($dbo->str_error!="")
			echo "No se pudo obtener los datos de historial solicitado, comuniquese con el administrador del sistema por favor.<br>".$dbo->str_error;
		else echo "Sin resultados";
		}
	}
	/**************Informe historial de hitos********/
	function getTituloHistorial($pdf, $pro_cod,$ver_hit) {
		$dbx = new MySQL ( );
		if ($dbx->get ( "SELECT pro_nom,pro_des,pro_fei,pro_fef,pro_cos FROM proyecto WHERE proyecto.`pro_cod`=$pro_cod" )) {
			$nombre = $dbx->field ( 'pro_nom' );
			$resumen = $dbx->field ( 'pro_des' );
			$fecha_ini = $dbx->field ( 'pro_fei' );
			$fecha_fin = $dbx->field ( 'pro_fef' );
			$coste_proyecto = round ( $dbx->field ( 'pro_cos' ), 2 );
			
			$pdf->ezText ( "<i><b><u>$nombre</u></b></i>", 12, array ('justification' => 'center' ) );
			$pdf->ezText ( "\n<i><b><u>Informe de Componentes y Resultados Intermedios de la Aprobacion Nº $ver_hit del plan de Hitos</u></b></i>", 8, array ('justification' => 'center' ) );
			
			$pdf->ezText ( "\n", 10 );
		} else {
			$pdf->ezText ( "<i><b><u>ERROR:No se pudo obtener el nombre del proyecto</u></b></i>", 12, array ('justification' => 'center' ) );
			$pdf->ezText ( "\n", 10 );
		}
	
	}
	function getPrimerNivelHistorial($pdf, $pro_cod,$ver_hit) {
		$contenido = "";
		
		$titulos_hitos = array ('linea_base' => '<b>LINEA BASE</b>', 'unidad' => '<b>UNIDAD</b>', 'meta' => '<b>META</b>', 'resultado' => '<b>RESULTADO</b>', 'observacion' => '<b>OBSERVACIÓN</b>', 'hit_fecha' => '<b>HITO FECHA</b>' );
		
		$dbx = new MySQL ( );
		$dby = new MySQL ( );
		
		if ($dbx->query ( "SELECT n1.*,u.`uni_nom` FROM nivel1_historial n1,unidad u 
			WHERE n1.ni1_pro_cod=$pro_cod AND u.`uni_cod`=n1.`ni1_uni_cod` AND n1.ni1_ver=$ver_hit" )) {
			while ( $dbx->get () ) 

			{
				$ni1_cod = $dbx->field ( "ni1_cod" );
				$ni1_obj = $dbx->field ( "ni1_obj" );
				$ni1_ind = $dbx->field ( "ni1_ind" );
				$ni1_obs = $dbx->field ( "ni1_obs" );
				$ni1_lba = $dbx->field ( "ni1_lba" );
				
				$contenido .= "<b><i>Objetivo:</i></b>" . $ni1_obj;
				if(isset($ni1_ind) && $ni1_ind!="" && $ni1_ind!="'" && $ni1_ind!=".")
				$contenido .= "\n<b><i>Indicador:</i></b>" . $ni1_ind;
				if (isset ( $ni1_obs ))
					if ($ni1_obs != "")
						$contenido .= "\n<b><i>Observacion:</i></b>" . $ni1_obs;
				
				$contenido = char_normalize_inversa( $contenido );
				
				$my_query = "SELECT n1.*,u.`uni_nom`,h.`hit_fec`
				FROM nivel1_historial_hito n1,unidad u, hito_historial h
				WHERE n1.`n1h_ni1_cod`=$ni1_cod AND u.`uni_cod`=n1.`n1h_uni_cod` AND h.`hit_cod`=n1.`n1h_hit_cod` AND n1.`n1h_ver`=$ver_hit
				ORDER BY h.`hit_fec` ASC";
				
				$data_hitos1 = array ();
				if ($dby->query ( $my_query )) {
					
					while ( $dby->get () ) {
						$n1h_ni1_cod = $dby->field ( "n1h_ni1_cod" );
						$n1h_hit_cod = $dby->field ( "n1h_hit_cod" );
						$n1h_lba = $dby->field ( "n1h_lba" );
						$n1h_met = $dby->field ( "n1h_met" );
						$n1h_res = $dby->field ( "n1h_res" );
						$n1h_obs = $dby->field ( "n1h_obs" );
						$uni_nom = $dby->field ( "uni_nom" );
						$hit_fec = $dby->field ( "hit_fec" );
						
						if (isset ( $n1h_ni1_cod )) {
							if ($n1h_met != "" && $n1h_res != "")
								$data_hitos1 [] = array ("linea_base" => round ( $n1h_lba, 2 ), "unidad" => $uni_nom, "meta" => round ( $n1h_met, 2 ), "resultado" => round ( $n1h_res, 2 ), "observacion" => char_normalize_inversa($n1h_obs), "hit_fecha" => formatoFechaBoliviano($hit_fec) );
						}
					}
				}
			
			}
		}
		
		$pdf->ezText ( "<i><b><u>Objetivo General del Proyecto</u></b></i>", 10, array ('justification' => 'center' ) );
		$pdf->ezText ( "\n", 10 );
		$pdf->ezText (  $contenido , 10 );
		
		
		if(isset($data_hitos1) && count($data_hitos1)>0)
		{
			$pdf->ezText ( "\n", 10 );
			$pdf->ezTable ( $data_hitos1, $titulos_hitos, '', array ('shaded' => 0, 'width' => 470, 'fontSize' => 8 ) );
		}
		$pdf->ezText ( "\n", 10 );
		$pdf->ezText ( "\n________________________________________________________________________________________\n\n", 10 );
	
	}
	
	function segundoNivelHistorial($pdf, $pro_cod , $ver_hit) {
		$dbx = new MySQL ( );
		$dby = new MySQL ( );
		$dbz = new MySQL ( );
		$contenido = "";
		$contador_temporal = 1;
		
		$titulos_hitos = array ('linea_base' => '<b>LINEA BASE</b>', 'unidad' => '<b>UNIDAD</b>', 'meta' => '<b>META</b>', 'resultado' => '<b>RESULTADO</b>', 'observacion' => '<b>OBSERVACIÓN</b>', 'hit_fecha' => '<b>HITO FECHA</b>' );
		
		$conulsta_01="SELECT n2.`ni2_cod`,n2.`ni2_obj`,n2.`ni2_ind`, n2.`ni2_obs`,pc.`pci_nom` FROM nivel2_historial n2,proyecto_ciclo pc WHERE n2.`ni2_pro_cod`=$pro_cod AND pc.`pci_cod`=n2.`ni2_pci_cod` AND n2.ni2_ver=$ver_hit ORDER BY n2.`ni2_ord`";
		if ($dbx->query ( $conulsta_01 )) {
			$contenido = "";
			
			while ( $dbx->get () ) {
				$ciclo_n2 = $dbx->field ( "pci_nom" );
				$ni2_cod = $dbx->field ( "ni2_cod" );
				$objetivo_n2 = $dbx->field ( "ni2_obj" );
				$indicador_n2 = $dbx->field ( "ni2_ind" );
				$observacion_n2 = $dbx->field ( "ni2_obs" );
				
				if (! isset ( $ciclo_n2 ))
					$ciclo_n2 = "";
				
				$contenido .= "<b><u>$ciclo_n2 - Resultado Intermedio $contador_temporal</u></b>\n";
				
				$contenido .= "<b><i>Obj:</i></b>  $objetivo_n2\n";
				$contenido .= "<b><i>Ind:</i></b>  $indicador_n2\n";
				$contenido .= "<b><i>Observaciones:</i></b>  $observacion_n2\n";
				$contenido =char_normalize_inversa($contenido);
				$my_query = "SELECT n2.*,u.`uni_nom`,h.`hit_fec`
				FROM nivel2_hito_historial n2,unidad u, hito_historial h
				WHERE n2.`n2h_ni2_cod`=$ni2_cod AND u.`uni_cod`=n2.`n2h_uni_cod` AND h.`hit_cod`=n2.`n2h_hit_cod` AND n2.n2h_ver=$ver_hit
				ORDER BY h.`hit_fec` ASC";
				//$pdf->ezText("\n\n\n$my_query\n\n\n", 10);
				//"SELECT n2.`ni2_cod`,pc.`pci_nom` FROM nivel2 n2, proyecto_ciclo pc
				// WHERE n2.`ni2_pro_cod`=".$pro_cod." AND pc.`pci_cod`=n2.`ni2_pci_cod` ORDER BY n2.`ni2_pci_cod`"
				

				$data_hitos2 = array ();
				if ($dby->query ( $my_query )) {
					
					while ( $dby->get () ) {
						$n2h_ni2_cod = $dby->field ( "n2h_ni2_cod" );
						$n2h_hit_cod = $dby->field ( "n2h_hit_cod" );
						$n2h_lba = $dby->field ( "n2h_lba" );
						$n2h_met = $dby->field ( "n2h_met" );
						$n2h_res = $dby->field ( "n2h_res" );
						$n2h_obs = $dby->field ( "n2h_obs" );
						$uni_nom = $dby->field ( "uni_nom" );
						$hit_fec = $dby->field ( "hit_fec" );
						//SELECT n3.`ni3_cod` FROM nivel3 n3 WHERE n3.`ni3_ni2_cod`=".$dbx->field('ni2_cod'))
						if (isset ( $n2h_ni2_cod )) {
							if ($n2h_met != "" && $n2h_res != "")
								$data_hitos2 [] = array ("linea_base" => round ( $n2h_lba, 2 ), "unidad" => $uni_nom, "meta" => round ( $n2h_met, 2 ), "resultado" => round ( $n2h_res, 2 ), "observacion" => $n2h_obs, "hit_fecha" => formatoFechaBoliviano($hit_fec) );
						}
					}
				}
				
				$pdf->ezText ( $contenido, 10 );
				$pdf->ezText ( "\n", 10 );
				
				if (isset($data_hitos2) && count($data_hitos2)>0 )
					$pdf->ezTable ( $data_hitos2, $titulos_hitos, '', array ('shaded' => 0, 'width' => 470, 'fontSize' => 8 ) );
				unset ( $contenido );
				$contenido = "";
				
				/*unset($resultado_array);*/
				/*********************************NIVEL 3************************************/
				$contador_temporal_niv3 = 1;
				$data_hitos3 = array ();
				if ($dby->query ( "SELECT n3.* FROM nivel3_historial n3 WHERE n3.`ni3_ni2_cod`=$ni2_cod AND n3.ni3_ver=$ver_hit" )) {

					while ( $dby->get () ) {
						$contenido_n3 = "";
						$ni3_cod = $dby->field ( "ni3_cod" );
						
						$indicador_n3 = $dby->field ( "ni3_ind" );
						$observacion_n3 = $dby->field ( "ni3_obs" );
						
						
						
						$contenido_n3 .= "   <b><u>Indicador $contador_temporal-$contador_temporal_niv3</u></b>\n";
						$contenido_n3 .= "   <b><i>Ind:</i></b>  $indicador_n3\n";
						$contenido_n3 .= "   <b><i>Observaciones:</i></b>  $observacion_n3\n";
						
						$contenido_n3=char_normalize_inversa($contenido_n3);
						
						$my_query = "SELECT DISTINCT (n3.`n3h_hit_cod`) as codigo_hito,n3.*,u.`uni_nom`,h.`hit_fec`
						FROM nivel3_hito_historial n3,unidad u, hito_historial h
						WHERE n3.`n3h_ni3_cod`=$ni3_cod AND u.`uni_cod`=n3.`n3h_uni_cod` AND h.`hit_cod`=n3.`n3h_hit_cod` AND n3.n3h_ver=$ver_hit
						ORDER BY h.`hit_fec` ASC";
						
						$data_hitos3 = array ();
						if ($dbz->query ( $my_query )) {
							
							while ( $dbz->get () ) {
								$n3h_ni3_cod = $dbz->field ( "n3h_ni3_cod" );
								
								$n3h_lba = $dbz->field ( "n3h_lba" );
								$n3h_met = $dbz->field ( "n3h_met" );
								$n3h_res = $dbz->field ( "n3h_res" );
								$n3h_obs = $dbz->field ( "n3h_obs" );
								$uni_nom = $dbz->field ( "uni_nom" );
								$hit_fec = $dbz->field ( "hit_fec" );
								//$pdf->ezText("\n($n3h_ni3_cod),$n3h_lba,$n3h_met,$n3h_res,$n3h_obs,$uni_nom,$hit_fec\n", 10);
								

								if (! isset ( $n3h_lba ))
									$n3h_lba = "";
								if (! isset ( $n3h_met ))
									$n3h_met = "";
								if (! isset ( $n3h_res ))
									$n3h_res = "";
								if (! isset ( $n3h_obs ))
									$n3h_obs = "";
								if (! isset ( $uni_nom ))
									$uni_nom = "";
								if (! isset ( $hit_fec ))
									$hit_fec = "";
								
								if (isset ( $n3h_ni3_cod )) {
									
									if ($n3h_met != "" && $n3h_res != "")
										$data_hitos3 [] = array ("linea_base" => round ( $n3h_lba ), "unidad" => $uni_nom, "meta" => round ( $n3h_met ), "resultado" => round ( $n3h_res ), "observacion" => $n3h_obs, "hit_fecha" =>formatoFechaBoliviano( $hit_fec) );
									
								/*if($n3h_met!="" && $n3h_res!="")
										$data_hitos3[]=array("linea_base"=>round($n3h_lba),"unidad"=>'a',"meta"=>'u'
									,"resultado"=>round(2),"observacion"=>'b',"hit_fecha"=>'c');*/
								
								}
							}
						}
						
						$pdf->ezText ( $contenido_n3, 10 );
						unset ( $contenido_n3 );
						$contenido_n3 = "";
						if (isset ( $data_hitos3 ) && count($data_hitos3)>0 ) {
							$titulos_hitos3 = array ('linea_base' => '<b>LINEA BASE</b>', 'unidad' => '<b>UNIDAD</b>', 'meta' => '<b>META</b>', 'resultado' => '<b>RESULTADO</b>', 'observacion' => '<b>OBSERVACIÓN</b>', 'hit_fecha' => '<b>HITO FECHA</b>' );
							$pdf->ezTable ( $data_hitos3, $titulos_hitos3, '', array ('shaded' => 0, 'width' => 470, 'fontSize' => 8 ) );
							unset ( $data_hitos3 );
							$data_hitos3 = array ();
						}
						
						//$pdf->ezText("\n\n\n$my_query\n\n\n", 10);
						$contador_temporal_niv3 ++;
					
					}
				
				}
				
				/*******************************************************/
				$pdf->ezText ( "====================================================================================\n", 10 );
				
				$contador_temporal ++;
			}
		}
	
	}
	
	
	/***************************/
	function getTitulo($pdf, $pro_cod) {
		$dbx = new MySQL ( );
		if ($dbx->get ( "SELECT pro_nom,pro_des,pro_fei,pro_fef,pro_cos FROM proyecto WHERE proyecto.`pro_cod`=$pro_cod" )) {
			$nombre = $dbx->field ( 'pro_nom' );
			$resumen = $dbx->field ( 'pro_des' );
			$fecha_ini = $dbx->field ( 'pro_fei' );
			$fecha_fin = $dbx->field ( 'pro_fef' );
			$coste_proyecto = round ( $dbx->field ( 'pro_cos' ), 2 );
			$nombre=char_normalize_inversa($nombre);
			$pdf->ezText ( "<i><b><u>$nombre</u></b></i>", 12, array ('justification' => 'center' ) );
			$pdf->ezText ( "\n<i><b><u>Informe de Componentes y Resultados Intermedios</u></b></i>", 8, array ('justification' => 'center' ) );
			
			$pdf->ezText ( "\n", 10 );
		} else {
			$pdf->ezText ( "<i><b><u>ERROR:No se pudo obtener el nombre del proyecto</u></b></i>", 12, array ('justification' => 'center' ) );
			$pdf->ezText ( "\n", 10 );
		}
	
	}
	
	function getPrimerNivel($pdf, $pro_cod) {
		$contenido = "";
		
		$titulos_hitos = array ('linea_base' => '<b>LINEA BASE</b>', 'unidad' => '<b>UNIDAD</b>', 'meta' => '<b>META</b>', 'resultado' => '<b>RESULTADO</b>', 'observacion' => '<b>OBSERVACIÓN</b>', 'hit_fecha' => '<b>HITO FECHA</b>' );
		
		$dbx = new MySQL ( );
		$dby = new MySQL ( );
		
		if ($dbx->query ( "SELECT n1.*,u.`uni_nom` FROM nivel1 n1,unidad u 
			WHERE n1.ni1_pro_cod=$pro_cod AND u.`uni_cod`=n1.`ni1_uni_cod`" )) {
			while ( $dbx->get () ) 

			{
				$ni1_cod = $dbx->field ( "ni1_cod" );
				$ni1_obj = $dbx->field ( "ni1_obj" );
				$ni1_ind = $dbx->field ( "ni1_ind" );
				$ni1_obs = $dbx->field ( "ni1_obs" );
				$ni1_lba = $dbx->field ( "ni1_lba" );
				
				$contenido .= "<b><i>Objetivo:</i></b>" . $ni1_obj;
				if(isset($ni1_ind) && $ni1_ind!="" && $ni1_ind!="'" && $ni1_ind!=".")
				$contenido .= "\n<b><i>Indicador:</i></b>" . $ni1_ind;
				if (isset ( $ni1_obs ))
					if ($ni1_obs != "")
						$contenido .= "\n<b><i>Observacion:</i></b>" . $ni1_obs;
				
				$contenido = char_normalize_inversa( $contenido );
				
				$my_query = "SELECT n1.*,u.`uni_nom`,h.`hit_fec`
				FROM nivel1_hito n1,unidad u, hito h
				WHERE n1.`n1h_ni1_cod`=$ni1_cod AND u.`uni_cod`=n1.`n1h_uni_cod` AND h.`hit_cod`=n1.`n1h_hit_cod`
				ORDER BY h.`hit_fec` ASC";
				
				$data_hitos1 = array ();
				if ($dby->query ( $my_query )) {
					
					while ( $dby->get () ) {
						$n1h_ni1_cod = $dby->field ( "n1h_ni1_cod" );
						$n1h_hit_cod = $dby->field ( "n1h_hit_cod" );
						$n1h_lba = $dby->field ( "n1h_lba" );
						$n1h_met = $dby->field ( "n1h_met" );
						$n1h_res = $dby->field ( "n1h_res" );
						$n1h_obs = $dby->field ( "n1h_obs" );
						$uni_nom = $dby->field ( "uni_nom" );
						$hit_fec = $dby->field ( "hit_fec" );
						
						if (isset ( $n1h_ni1_cod )) {
							if ($n1h_met != "" && $n1h_res != "")
								$data_hitos1 [] = array ("linea_base" => round ( $n1h_lba, 2 ), "unidad" => $uni_nom, "meta" => round ( $n1h_met, 2 ), "resultado" => round ( $n1h_res, 2 ), "observacion" => char_normalize_inversa($n1h_obs), "hit_fecha" => formatoFechaBoliviano($hit_fec) );
						}
					}
				}
			
			}
		}
		
		$pdf->ezText ( "<i><b><u>Objetivo General del Proyecto</u></b></i>", 10, array ('justification' => 'center' ) );
		$pdf->ezText ( "\n", 10 );
		$pdf->ezText (  $contenido , 10 );
		
		
		if(isset($data_hitos1) && count($data_hitos1)>0)
		{
			$pdf->ezText ( "\n", 10 );
			$pdf->ezTable ( $data_hitos1, $titulos_hitos, '', array ('shaded' => 0, 'width' => 470, 'fontSize' => 8 ) );
		}
		$pdf->ezText ( "\n", 10 );
		$pdf->ezText ( "\n________________________________________________________________________________________\n\n", 10 );
	
	}
	
	function segundoNivel($pdf, $pro_cod) {
		$dbx = new MySQL ( );
		$dby = new MySQL ( );
		$dbz = new MySQL ( );
		$contenido = "";
		$contador_temporal = 1;
		
		$titulos_hitos = array ('linea_base' => '<b>LINEA BASE</b>', 'unidad' => '<b>UNIDAD</b>', 'meta' => '<b>META</b>', 'resultado' => '<b>RESULTADO</b>', 'observacion' => '<b>OBSERVACIÓN</b>', 'hit_fecha' => '<b>HITO FECHA</b>' );
		
		if ($dbx->query ( "SELECT n2.`ni2_cod`,n2.`ni2_obj`,n2.`ni2_ind`, n2.`ni2_obs`,pc.`pci_nom` FROM nivel2 n2,proyecto_ciclo pc WHERE n2.`ni2_pro_cod`=$pro_cod AND pc.`pci_cod`=n2.`ni2_pci_cod` ORDER BY n2.`ni2_ord`" )) {
			$contenido = "";
			
			while ( $dbx->get () ) {
				$ciclo_n2 = $dbx->field ( "pci_nom" );
				$ni2_cod = $dbx->field ( "ni2_cod" );
				$objetivo_n2 = $dbx->field ( "ni2_obj" );
				$indicador_n2 = $dbx->field ( "ni2_ind" );
				$observacion_n2 = $dbx->field ( "ni2_obs" );
				
				if (! isset ( $ciclo_n2 ))
					$ciclo_n2 = "";
				
				$contenido .= "<b><u>$ciclo_n2 - Resultado Intermedio $contador_temporal</u></b>\n";
				
				$contenido .= "<b><i>Obj:</i></b>  $objetivo_n2\n";
				$contenido .= "<b><i>Ind:</i></b>  $indicador_n2\n";
				$contenido .= "<b><i>Observaciones:</i></b>  $observacion_n2\n";
				$contenido =char_normalize_inversa($contenido);
				$my_query = "SELECT n2.*,u.`uni_nom`,h.`hit_fec`
				FROM nivel2_hito n2,unidad u, hito h
				WHERE n2.`n2h_ni2_cod`=$ni2_cod AND u.`uni_cod`=n2.`n2h_uni_cod` AND h.`hit_cod`=n2.`n2h_hit_cod`
				ORDER BY h.`hit_fec` ASC";
				//$pdf->ezText("\n\n\n$my_query\n\n\n", 10);
				//"SELECT n2.`ni2_cod`,pc.`pci_nom` FROM nivel2 n2, proyecto_ciclo pc
				// WHERE n2.`ni2_pro_cod`=".$pro_cod." AND pc.`pci_cod`=n2.`ni2_pci_cod` ORDER BY n2.`ni2_pci_cod`"
				

				$data_hitos2 = array ();
				if ($dby->query ( $my_query )) {
					
					while ( $dby->get () ) {
						$n2h_ni2_cod = $dby->field ( "n2h_ni2_cod" );
						$n2h_hit_cod = $dby->field ( "n2h_hit_cod" );
						$n2h_lba = $dby->field ( "n2h_lba" );
						$n2h_met = $dby->field ( "n2h_met" );
						$n2h_res = $dby->field ( "n2h_res" );
						$n2h_obs = $dby->field ( "n2h_obs" );
						$uni_nom = $dby->field ( "uni_nom" );
						$hit_fec = $dby->field ( "hit_fec" );
						//SELECT n3.`ni3_cod` FROM nivel3 n3 WHERE n3.`ni3_ni2_cod`=".$dbx->field('ni2_cod'))
						if (isset ( $n2h_ni2_cod )) {
							if ($n2h_met != "" || $n2h_res != "")
								$data_hitos2 [] = array ("linea_base" => round ( $n2h_lba, 2 ), "unidad" => $uni_nom, "meta" => round ( $n2h_met, 2 ), "resultado" => round ( $n2h_res, 2 ), "observacion" => $n2h_obs, "hit_fecha" => formatoFechaBoliviano($hit_fec) );
						}
					}
				}
				
				$pdf->ezText ( $contenido, 10 );
				$pdf->ezText ( "\n", 10 );
				
				if (isset($data_hitos2) && count($data_hitos2)>0 )
					$pdf->ezTable ( $data_hitos2, $titulos_hitos, '', array ('shaded' => 0, 'width' => 470, 'fontSize' => 8 ) );
				unset ( $contenido );
				$contenido = "";
				
				/*unset($resultado_array);*/
				/*********************************NIVEL 3************************************/
				$contador_temporal_niv3 = 1;
				$data_hitos3 = array ();
				if ($dby->query ( "SELECT n3.* FROM nivel3 n3 WHERE n3.`ni3_ni2_cod`=$ni2_cod" )) {
					$contador_temp_resultado = 1;
					
					//$resultado_array = array(); 
					

					while ( $dby->get () ) {
						$contenido_n3 = "";
						$ni3_cod = $dby->field ( "ni3_cod" );
						
						$indicador_n3 = $dby->field ( "ni3_ind" );
						$observacion_n3 = $dby->field ( "ni3_obs" );
						
						
						
						$contenido_n3 .= "   <b><u>Indicador $contador_temporal-$contador_temporal_niv3</u></b>\n";
						$contenido_n3 .= "   <b><i>Ind:</i></b>  $indicador_n3\n";
						$contenido_n3 .= "   <b><i>Observaciones:</i></b>  $observacion_n3\n";
						
						$contenido_n3=char_normalize_inversa($contenido_n3);
						
						$my_query = "SELECT n3.*,u.`uni_nom`,h.`hit_fec`
						FROM nivel3_hito n3,unidad u, hito h
						WHERE n3.`n3h_ni3_cod`=$ni3_cod AND u.`uni_cod`=n3.`n3h_uni_cod` AND h.`hit_cod`=n3.`n3h_hit_cod`
						ORDER BY h.`hit_fec` ASC";
						
						$data_hitos3 = array ();
						if ($dbz->query ( $my_query )) {
							
							while ( $dbz->get () ) {
								$n3h_ni3_cod = $dbz->field ( "n3h_ni3_cod" );
								
								$n3h_lba = $dbz->field ( "n3h_lba" );
								$n3h_met = $dbz->field ( "n3h_met" );
								$n3h_res = $dbz->field ( "n3h_res" );
								$n3h_obs = $dbz->field ( "n3h_obs" );
								$uni_nom = $dbz->field ( "uni_nom" );
								$hit_fec = $dbz->field ( "hit_fec" );
								//$pdf->ezText("\n($n3h_ni3_cod),$n3h_lba,$n3h_met,$n3h_res,$n3h_obs,$uni_nom,$hit_fec\n", 10);
								

								if (! isset ( $n3h_lba ))
									$n3h_lba = "";
								
								if (! isset ( $n3h_met ))
									$n3h_met = "";
								else $n3h_met = round($n3h_met,2);
								if (! isset ( $n3h_res ))
									$n3h_res = "";
								else $n3h_res = round($n3h_res,2);
								if (! isset ( $n3h_obs ))
									$n3h_obs = "";
								if (! isset ( $uni_nom ))
									$uni_nom = "";
								if (! isset ( $hit_fec ))
									$hit_fec = "";
									
									
								if(  ($n3h_met=="0" && $n3h_res=="") || ($n3h_met=="" && $n3h_res=="0") 
									|| ($n3h_met=="0" && $n3h_res=="0") || ($n3h_met=="" && $n3h_res=="") )
								{
									$n3h_met="";
									$n3h_res="";
								}
								$n3h_obs=char_normalize_inversa($n3h_obs);
								if (isset ( $n3h_ni3_cod )) {
									
									
									if (!($n3h_met == "" && $n3h_res == ""))
									{
										
											
											$data_hitos3 [] = array ("linea_base" => round ( $n3h_lba,2 ), "unidad" => $uni_nom, "meta" => round ( $n3h_met,2 ), "resultado" => round ( $n3h_res,2 ), "observacion" => $n3h_obs, "hit_fecha" =>formatoFechaBoliviano( $hit_fec) );
									}
								/*if($n3h_met!="" && $n3h_res!="")
										$data_hitos3[]=array("linea_base"=>round($n3h_lba),"unidad"=>'a',"meta"=>'u'
									,"resultado"=>round(2),"observacion"=>'b',"hit_fecha"=>'c');*/
								
								}
							}
						}
						
						$pdf->ezText ( $contenido_n3, 10 );
						unset ( $contenido_n3 );
						$contenido_n3 = "";
						if (isset ( $data_hitos3 ) && count($data_hitos3)>0 ) {
							$titulos_hitos3 = array ('linea_base' => '<b>LINEA BASE</b>', 'unidad' => '<b>UNIDAD</b>', 'meta' => '<b>META</b>', 'resultado' => '<b>RESULTADO</b>', 'observacion' => '<b>OBSERVACIÓN</b>', 'hit_fecha' => '<b>HITO FECHA</b>' );
							$pdf->ezTable ( $data_hitos3, $titulos_hitos3, '', array ('shaded' => 0, 'width' => 470, 'fontSize' => 8 ) );
							unset ( $data_hitos3 );
							$data_hitos3 = array ();
						}
						
						//$pdf->ezText("\n\n\n$my_query\n\n\n", 10);
						$contador_temporal_niv3 ++;
					
					}
				
				}
				
				/*******************************************************/
				$pdf->ezText ( "====================================================================================\n", 10 );
				
				$contador_temporal ++;
			}
		}
	
	}
	
	function getFechaNormal($fecha_val) {
		$valoresPrimera = explode ( "-", $fecha_val );
		
		$fei_year = $valoresPrimera [0];
		
		$fei_month = $valoresPrimera [1];
		
		$fei_day = $valoresPrimera [2];
		return "$fei_day/$fei_month/$fei_year";
	}
	function setCaracteristicasDeHoja($orientacion = 'portrait') {
		$pdf = new Cezpdf ( 'a4', $orientacion );
		
		
		$pdf->selectFont ( '../lib/php2pdf/fonts/Helvetica.afm' );
		
		$i = $pdf->ezStartPageNumbers ( 500, 30, 10, '', '', 1 );
		
		
		$pdf->ezSetMargins ( 60, 60, 50, 50 );
		return $pdf;
	}
	function setPieDePagina($pdf, $conlineas = TRUE, $pro_nom = "",$usu_nombre="") {
		
		$all = $pdf->openObject ();
		$pdf->saveState ();
		$pdf->setStrokeColor ( 0, 0, 0, 1 );
		if ($conlineas) {
			$pdf->line ( 50, 70, 548, 70 );
			$pdf->line ( 50, 780, 548, 780 );
		}
		/*if ($pro_nom != "")
			$pdf->addText ( 150, 540, 8, "$pro_nom" );*/
		$pdf->addText ( 50, 45, 8, $usu_nombre);//$_SESSION ["usuario"] ["name"] );
		$pdf->addText ( 200, 45, 8, $this->Dia () . ", " . date ( "d" ) . " de " . $this->Mes () . " de " . date ( "Y" ) );
		$pdf->restoreState ();
		$pdf->closeObject ();
		$pdf->addObject ( $all, 'all' );
	
	}
	function setLogo($pdf) {
		$pdf->ezImage ( 'images/logo.png', 0, 50,50, 'left' );
		
		
		//$pdf->addJpegFromFile("logo.png",0,0,50);
		
		
	}
	function setFirma($pdf,$usu_cod,$seFirma=0) {
		
//		$pdf2 = new Cezpdf ( 'a4', $orientacion );
		if($seFirma==1)
		{
			$y=$pdf->y;
			$pdf->ezSetY ( $y+75);
			$pdf->ezSetMargins(0,0,140,0);
			
			$pdf->ezImage ( "images/users/$usu_cod.png", 0, 90, 90, 'center' );
			$pdf->ezSetY($y);
		}
		//$pdf->addJpegFromFile("logo.png",0,0,50);
		
		
	}
	function getInfoPDF($pdf) {
		$datacreator = array ('Title' => 'Informe Nº1', 'Author' => 'FDTA-VALLES', 'Subject' => 'INFORME 1', 'Creator' => 'info@fdta-valles.com', 'Producer' => 'http://www.fdta-valles.com' );
		$pdf->addInfo ( $datacreator );
	}
	function Mes() {
		$dateMes = date ( "m" );
		$mes = Array ("", "enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre" );
		return $mes [intval ( $dateMes )];
	}
	function Dia() {
		$dateDia = date ( "w" );
		
		$dia = Array ("", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado", "Domingo" );
		return $dia [intval ( $dateDia )];
	}
	function format_number($number, $numbers) 

	{
		
		$len_number = strlen ( strval ( $number ) );
		
		for($i = 0; $i < $numbers - $len_number; $i ++) 

		{
			
			$number = "0" . $number;
		
		}
		
		return $number;
	
	}
	
	
	
	

}

?>