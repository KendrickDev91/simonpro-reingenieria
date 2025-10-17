<?php
session_start ();
error_reporting ( 0 );
if (! isset ( $str_path_inc ) || $str_path_inc == "../")
	$str_path_inc = "";
require_once $str_path_inc . "includes/time_ini.inc.php";
require_once $str_path_inc . "includes/login_check.inc.php";
require_once $str_path_inc . "includes/libraries.inc.php";
require_once $str_path_inc . "includes/functions.proyecto.edit.inc.php";
require_once $str_path_inc . "includes/var_config.inc.php";
require_once $str_path_inc . "functions/login_check.func.php";
//$xajax->processRequest ();
//$xajax->printJavascript ();
if (isset ( $_GET ['pro_cod'] )) {
	$_SESSION ['pro_cod'] = $_GET ['pro_cod'];
	$pro_cod = $_GET ['pro_cod'];

} else {
	
	$pro_cod = - 1;

}
if (isset ( $_GET ['ben_cod'] )) {
	$ben_cod = $_GET ['ben_cod'];
} else {
	$ben_cod = - 1;
}
if (isset ( $_GET ['evt_cod'] )) {
	$evt_cod = $_GET ['evt_cod'];
} else {
	$evt_cod = - 1;
}
if (isset ( $_GET ['accion'] )) {
	$accion = $_GET ['accion'];
} else {
	$accion = - 1;
}
$msg_error="";
$dbx=new MySQL();
$dby=new MySQL();
$dbz=new MySQL();
if ($accion==1){ /*agregar a evento*/
	if ($dbx->query ( "SELECT count(pbe_cod) cantidad FROM proyecto_beneficiario b WHERE b.pbe_ben_cod=$ben_cod AND pbe_eve_cod=$evt_cod" )) {
		if ( $dbx->get () ) {
			$cantidad = $dbx->field ('cantidad');
			if ($cantidad==0){ /*no hay el beneficiario en el evento, por lo tanto insertar*/
				if ($dby->query ("SELECT pbe_pco_cod,pbe_dem_cod,pbe_eve_cod,pbe_cod FROM proyecto_beneficiario WHERE pbe_ben_cod=$ben_cod ORDER BY pbe_eve_cod")) {
					if ( $dby->get () ) { //obtener la comunidad
						$comunidad=$dby->field('pbe_pco_cod');
						if ($dby->field('pbe_eve_cod')==0){ /*si hay con evento=0 entonces reusar ese registro*/
							$dbz->update( "proyecto_beneficiario" , "pbe_cod=".$dby->field('pbe_cod'));
							$data_proy_ben ["pbe_eve_cod"] = $evt_cod;
							foreach ( $data_proy_ben as $index => $valor ) {
								$dbz->edit ( $index, htmlentities(utf8_decode($valor)));
							}
							if (! $dbz->update())
								$msg_error = "Error, no se pudo actualizar los datos introducidos.\n";						
							else
								$msg_error .= "Beneficiario asignado correctamente.";
						}
						else{
							$dbz->insert( "proyecto_beneficiario");
							$data_proy_ben ["pbe_pro_cod"] = $pro_cod;
							$data_proy_ben ["pbe_ben_cod"] = $ben_cod;
							$data_proy_ben ["pbe_dem_cod"] = $dby->field('pbe_dem_cod');
							$data_proy_ben ["pbe_eve_cod"] = $evt_cod;
							$data_proy_ben ["pbe_pco_cod"] = $comunidad;
							$data_proy_ben ["pbe_obs"] = "";
							foreach ( $data_proy_ben as $index => $value ) {
								$dbz->add ($index, htmlentities(utf8_decode($value)));
							}
							if (!$dbz->insert ()){
								$msg_error .= "No se pudo asignar el beneficiario al evento";
							}
							else
								$msg_error .= "Beneficiario asignado correctamente.";
						}
						
					}
					else{
						$msg_error .= "Error, no existe comunidad del beneficiario.";
					}
					
				}
			}
			else
				$msg_error .= "Error, beneficiario ya esta asignado al evento.";
		}
	}
}
else if ($accion==2){ /* eliminar de evento */
	if ($dbx->query ( "SELECT pbe_cod FROM proyecto_beneficiario b WHERE b.pbe_ben_cod=$ben_cod AND pbe_eve_cod=$evt_cod" )) {
		if ( $dbx->get () ) {
			$id = $dbx->field ('pbe_cod');
			$dby->delete ( "proyecto_beneficiario", "pbe_cod=".$id);
			$msg_error .= "Se eliminó al beneficiario del evento";
		}
		else
			$msg_error .= "Error, no se puede eliminar al beneficiario del evento.";
		
	}
}
echo utf8_encode($msg_error);