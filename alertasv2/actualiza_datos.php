<?php
error_reporting ( E_ALL );
ini_set ( 'display_errors', true );
ini_set ( 'html_errors', false );
require_once '../lib/mysql/mysql.php';
require_once '../lib/clsWorkDays.php';

recorrer_proyectos ();

function recorrer_proyectos() {
	$dbx = new MySQL ( );
	$dby = new MySQL ( );
	
	if ($dbx->query ( "SELECT p.pro_cod,p.pro_nom,p.pro_fef FROM proyecto p WHERE NOT p.`pro_sta`=0" )) {
		while ( $dbx->get () ) {
			$pro_cod = $dbx->field ( 'pro_cod' );
			$pro_nom = $dbx->field ( 'pro_nom' );
			$pro_fef = $dbx->field ( 'pro_fef' );
			
			if (es_fecha_retraso ( $pro_fef )) {
				$dby->update ( "proyecto", "pro_cod=$pro_cod" );
				$dby->edit ( 'pro_sta', "0" );
				$dby->edit ( 'pro_sub_cod', "1" );
				if ($dby->update ()) {
					actualizar_ProyectoPorcentajes ( $pro_cod );
					echo "Proyecto OK actualizado: $pro_nom<br>";
				} else
					echo "no se pudo actualizar el Proyecto:$pro_nom<br>";
			} else
				echo "Proyecto :$pro_nom (no necesita actualizaciones)<br>";
		
		}
	}
}

function es_fecha_retraso($pro_fef) {
	$calculador = new clsWorkDays ( );
	$fecha_actual = date ( "Y-m-d" );
	
	$diasdif = $calculador->days_diff ( $fecha_actual, $pro_fef, FALSE, FALSE );
	if ($diasdif < 1)
		$diasdif = intval ( $calculador->days_diff ( $pro_fef, $fecha_actual, FALSE, FALSE ) ) * (- 1);
	if ($diasdif < 1)
		return TRUE;
	else
		return FALSE;

}
function actualizar_ProyectoPorcentajes($pro_cod) {
	actualizarHitoPorcFisico ( $pro_cod );
	actualizarPorcentajeFinanciamiento ( $pro_cod );

}
function actualizarPorcentajeFinanciamiento($pro_cod) {
	$dbx = new MySQL ( );
	
	$query = "SELECT ROUND(((SUM(tc.`tra_mon`))*100/pf.pfi_mon),0) AS porcentaje
						FROM proyecto p, proyecto_financiador pf, planificacion_pago pp,pago pag, `transaccion_contable` tc,contacto c
						WHERE pf.`pfi_fin_cod`=c.`con_cod` AND pag.`pag_plp_cod`=pp.`plp_cod` AND pag.`pag_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1
						AND pp.`plp_pfi_cod`=pf.`pfi_cod` AND pf.`pfi_pro_cod`=p.`pro_cod` AND p.pro_cod=$pro_cod 
						GROUP BY p.pro_id ORDER BY p.pro_id";
	$porcentaje = 0;
	if ($dbx->get ( $query )) {
		$porcentaje = $dbx->field ( 'porcentaje' );
	} else {
		if ($dbx->str_error == "")
			$porcentaje = 0;
	}
	$dbx->update ( "proyecto", "pro_cod=" . $pro_cod );
	$data_porcent ['pro_fin'] = $porcentaje;
	foreach ( $data_porcent as $index => $value )
		$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
	if (! $dbx->update ()) {
		logError("actualizarPorcentajeFinanciamiento","ERROR:ALERTAACTDATOS001",
		"Se trato de actualizar el estado financiero de $pro_cod [".$dbx->str_error."]");
	}

}

function actualizarHitoPorcFisico($pro_cod) {
	$dbx = new MySql ( );
	$dby = new MySql ( );
	$dbz = new MySQL ( );
	
	$cont_niv3 = 0;
	
	$acum_niv3_porc = 0;
	
	if ($dbx->query ( "SELECT n2.`ni2_cod`,pc.`pci_nom` FROM nivel2 n2, proyecto_ciclo pc WHERE n2.`ni2_pro_cod`=" . $pro_cod . " AND pc.`pci_cod`=n2.`ni2_pci_cod` ORDER BY n2.`ni2_pci_cod`" )) {
		
		while ( $dbx->get () ) {
			
			if ($dby->query ( "SELECT n3.`ni3_cod` FROM nivel3 n3 WHERE n3.`ni3_ni2_cod`=" . $dbx->field ( 'ni2_cod' ) )) {
				
				while ( $dby->get () ) {
					
					if ($dbz->query ( "SELECT n3.`n3h_lba`,n3.`n3h_met`,n3.`n3h_res`,h.`hit_fec`
									FROM nivel3_hito n3,hito h
									WHERE n3.`n3h_ni3_cod`=" . $dby->field ( 'ni3_cod' ) . " AND h.`hit_cod`=n3.`n3h_hit_cod`
									ORDER BY h.`hit_fec` ASC" )) {
						while ( $dbz->get () ) {
							$n3_met = $dbz->field ( 'n3h_met' );
							if (! isset ( $n3_met ) || $n3_met == "")
								$n3_met = 0;
							$n3_res = $dbz->field ( 'n3h_res' );
							if (! isset ( $n3_res ) || $n3_res == "")
								$n3_res = 0;
							
							if ($n3_met == 0)
								$resultado_temporal = 0;
							else
								$resultado_temporal = $n3_res * 100 / $n3_met;
							$acum_niv3_porc += $resultado_temporal;
							$cont_niv3 ++;
						
						}
					}
				
				}
			}
		
		}
	}
	if ($cont_niv3 == 0)
		$resultado_final_niv3 = 0;
	else
		$resultado_final_niv3 = round ( $acum_niv3_porc / $cont_niv3, 2 );
		//$objResponse->alert("Porcentaje proyecto:$resultado_final_niv3");
	/***********************ACTUALIZANDO PORCENTAJE FISICO EN DB**********************************/
	$dbx->update ( "proyecto", "pro_cod=" . $pro_cod );
	$data_porcent ['pro_fis'] = $resultado_final_niv3;
	foreach ( $data_porcent as $index => $value )
		$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
	if (! $dbx->update ()) {
		echo "No se pudo actualizarlos PORCENTAJE FISICO:\n" . $dbx->str_error . "\n" . $dbx->sql;
	} else {
		//$objResponse->alert("Se actualizo porcentaje  FISICO todo bien y en orden");
	}

}

?>