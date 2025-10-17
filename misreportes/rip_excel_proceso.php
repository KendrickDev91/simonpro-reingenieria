<?php
/*error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('html_errors', false);*/

error_reporting ( 0 );

require_once '../lib/excel/excel.php';
require_once '../lib/excel/excel-ext.php';
require_once '../lib/excel/PHPExcel.php';
require_once '../lib/mysql/mysql.php';

$objReader = PHPExcel_IOFactory::createReader ( 'Excel2007' );
$objReader->setReadDataOnly ( true );

$objPHPExcel = $objReader->load ( "prueba.xlsx" );
$objWorksheet = $objPHPExcel->getActiveSheet ();

$dbx = new MySQL ( );
$dby = new MySQL ( );
$dbz = new MySQL ( );

echo '<table>' . "\n";
$cont = 1;
foreach ( $objWorksheet->getRowIterator () as $row ) {
	echo '<tr>' . "\n";
	
	$rotulos = array (// 'con_cod', 
'con_nom', 'con_sig', 'con_nit', 'con_dir', 'con_te1', 'con_te2', 'con_cel', 'con_fax', 'con_ma1', 'con_ma2', 'con_www', 'con_dep_cod', 'con_prv_cod', 'con_mun_cod', 'con_fin', 'con_cof', 'con_ofe', 'con_dem', 'con_otr', 'con_soc', 'con_fun', 'con_agr', 'con_pri', 'con_act', 'con_pro', 'con_geo', 'con_obs' );
	$empresa = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'B' . $cont )->getValue () );
	$rubro = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'C' . $cont )->getValue () );
	$actividad = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'D' . $cont )->getValue () );
	$producto = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'E' . $cont )->getValue () );
	$demanda = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'F' . $cont )->getValue () );
	$ciudad = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'G' . $cont )->getValue () );
	$fono = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'L' . $cont )->getValue () );
	$fax = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'M' . $cont )->getValue () );
	$celular = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'N' . $cont )->getValue () );
	$dir = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'O' . $cont )->getValue () );
	$mail = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'R' . $cont )->getValue () );
	$web = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'S' . $cont )->getValue () );
	
	$con_nombre_a = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'H' . $cont )->getValue () );
	$con_cargo_a = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'I' . $cont )->getValue () );
	$con_mail_a = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'P' . $cont )->getValue () );
	$con_nombre_b = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'J' . $cont )->getValue () );
	$con_cargo_b = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'K' . $cont )->getValue () );
	$con_mail_b = getValor ( $objPHPExcel->getActiveSheet ()->getCell ( 'Q' . $cont )->getValue () );
	
	/*$empresa= getValor($empresa);
 $empresa=getValor($empresa);
 $rubro=getValor($rubro);
 $actividad=getValor($actividad);
 $producto=getValor($producto);
 $demanda=getValor($demanda);
 $ciudad=getValor($ciudad);
 $fono=getValor($fono);
 $fax=getValor($fax);
 $celular=getValor($celular);
 $dir=getValor($dir);
 $mail=getValor($mail);
 $web=getValor($web);
 
 
 $con_nombre_a=getValor($con_nombre_a);
 $con_cargo_a=getValor($con_cargo_a);
 $con_mail_a=getValor($con_mail_a);
 $con_nombre_b=getValor($con_nombre_b);
 $con_cargo_b=getValor($con_cargo_b);
 $con_mail_b=getValor($con_mail_b);*/
	
	if ($cont > 1) {
		$dbx->query ( "SET FOREIGN_KEY_CHECKS=0" );
		$dbx->insert ( "contacto" );
		$dbx->add ( "con_nom", $empresa );
		$dbx->add ( "con_pro", $producto );
		$dbx->add ( "con_dep_cod", getCodigoCiudad ( strtolower ( $ciudad ) ) );
		$dbx->add ( "con_te1", $fono );
		$dbx->add ( "con_fax", $fax );
		$dbx->add ( "con_cel", $celular );
		$dbx->add ( "con_dir", $dir );
		$dbx->add ( "con_ma1", $mail );
		$dbx->add ( "con_www", $web );
		$dbx->add ( "con_dmd", $demanda );
		
		if ($dbx->insert ()) {
			
			echo "<td> $empresa </td><td>$rubro </td><td>$actividad</td><td> $producto</td><td> $demanda</td><td> $ciudad</td><td> $fono
	  </td><td> $fax </td><td>$celular </td><td>$dir </td><td>$mail </td><td>$web </td>" . "\n";
			$con_cod = mysql_insert_id ();
			
			if (isset ( $con_nombre_a ) && $con_nombre_a != "") {
				$dby->insert ( "contacto_persona" );
				$dby->add ( 'cpe_nom', getNombre ( $con_nombre_a ) );
				$dby->add ( 'cpe_app', getApellidoPat ( $con_nombre_a ) );
				$dby->add ( 'cpe_apm', getApellidoMat ( $con_nombre_a ) );
				$dby->add ( 'cpe_car', $con_cargo_a );
				// $dby->add('cpe_mai',$con_mail_a);
				getCorreos ( $con_mail_a, $dby );
				if (! $dby->insert ())
					echo "<br>No se pudo insertar el contacto $con_nombre_a";
				else
					$cpe_cod_a = mysql_insert_id ();
				
				if (isset ( $cpe_cod_a ) && isset ( $con_cod )) {
					$dbz->insert ( "contactopersona_contacto" );
					$dbz->add ( "cpc_cpe_cod", $cpe_cod_a );
					$dbz->add ( "cpc_con_cod", $con_cod );
					$dbz->add ( "cpc_pco", "1" );
					if (! $dbz->insert ())
						echo "No se pudo insertar la relacion de $con_nombre_a con $empresa<br>";
				}
			}
			if (isset ( $con_nombre_b ) && $con_nombre_b != "") {
				$dby->insert ( "contacto_persona" );
				$dby->add ( 'cpe_nom', getNombre ( $con_nombre_b ) );
				$dby->add ( 'cpe_app', getApellidoPat ( $con_nombre_b ) );
				$dby->add ( 'cpe_apm', getApellidoMat ( $con_nombre_b ) );
				$dby->add ( 'cpe_car', $con_cargo_b );
				// $dby->add('cpe_mai',$con_mail_b);
				getCorreos ( $con_mail_b, $dby );
				if (! $dby->insert ())
					echo "<br>No se pudo insertar el contacto $con_nombre_b";
				else
					$cpe_cod_b = mysql_insert_id ();
				
				if (isset ( $cpe_cod_b ) && isset ( $con_cod )) {
					$dbz->insert ( "contactopersona_contacto" );
					$dbz->add ( "cpc_cpe_cod", $cpe_cod_b );
					$dbz->add ( "cpc_con_cod", $con_cod );
					$dbz->add ( "cpc_pco", "1" );
					if (! $dbz->insert ())
						echo "No se pudo insertar la relacion de $con_nombre_b con $empresa<br>";
				}
			}
		
		} else {
			echo "<td>No se pudo insertar $empresa<br>" . $dbx->str_error . "<br>" . $dbx->sql . "<br><br><br><br></td>";
		}
	}
	$cont ++;
	
	echo '</tr>' . "\n";
}
echo '</table>' . "\n";

function getValor($texto) {
	
	if (isset ( $texto )) {
		
		$texto = eliminarEspacios ( $texto );
		
		$texto = utf8_decode ( $texto );
		return $texto;
	} else
		return "";
}
function getCorreos($mail, $dby) {
	if (isset ( $mail ) && $mail != "") {
		$mail = trim ( $mail );
		$mail = str_replace ( " ", "", $mail );
		$valoresPrimera = explode ( ",", $mail );
		$cant = count ( $valoresPrimera );
		if ($cant == 1)
			$dby->add ( 'cpe_mai', $valoresPrimera [0] . "" );
		if ($cant == 2) {
			$dby->add ( 'cpe_mai', $valoresPrimera [0] . "" );
			$dby->add ( 'cpe_mai2', $valoresPrimera [1] . "" );
		}
	}
}

function getNombre($nombre) {
	$res = "";
	if (isset ( $nombre ) && $nombre != "") {
		$valoresPrimera = explode ( " ", $nombre );
		$cant = count ( $valoresPrimera );
		
		switch ($cant) {
			case 0 :
				$res = "";
				break;
			case 1 :
				$res = "$nombre";
				break;
			case 2 :
				$res = $valoresPrimera [0] . "";
				break;
			case 3 :
				$res = $valoresPrimera [0] . "";
				break;
			case 4 :
				$res = $valoresPrimera [0] . $valoresPrimera [1] . "";
				break;
			default :
				$res = $valoresPrimera [0] . $valoresPrimera [1] . "";
				break;
		}
	}
	return $res;
}
function getApellidoPat($nombre) {
	$res = "";
	if (isset ( $nombre ) && $nombre != "") {
		$valoresPrimera = explode ( " ", $nombre );
		$cant = count ( $valoresPrimera );
		
		switch ($cant) {
			case 0 :
				$res = "";
				break;
			case 1 :
				$res = "";
				break;
			case 2 :
				$res = $valoresPrimera [1] . "";
				break;
			case 3 :
				$res = $valoresPrimera [1] . "";
				break;
			case 4 :
				$res = $valoresPrimera [2] . "";
				break;
			default :
				$res = $valoresPrimera [2] . "";
				break;
		}
	}
	return $res;
}
function getApellidoMat($nombre) {
	$res = "";
	if (isset ( $nombre ) && $nombre != "") {
		$valoresPrimera = explode ( " ", $nombre );
		$cant = count ( $valoresPrimera );
		
		switch ($cant) {
			case 0 :
				$res = "";
				break;
			case 1 :
				$res = "";
				break;
			case 2 :
				$res = "";
				break;
			case 3 :
				$res = $valoresPrimera [2] . "";
				break;
			case 4 :
				$res = $valoresPrimera [3] . "";
				break;
			default :
				$res = $valoresPrimera [3] . "";
				break;
		}
	}
	return $res;
}
function getCodigoCiudad($text) {
	$cod = "NULL";
	$text = trim ( $text );
	switch ($text) {
		case "chuquisaca" :
			$cod = 1;
			break;
		case "la paz" :
			$cod = 2;
			break;
		case "cochabamba" :
			$cod = 3;
			break;
		case "oruro" :
			$cod = 4;
			break;
		case "potosí" :
			$cod = 5;
			break;
		case "potosi" :
			$cod = 5;
			break;
		case "tarija" :
			$cod = 6;
			break;
		case "santa cruz" :
			$cod = 7;
			break;
		case "beni" :
			$cod = 8;
			break;
		case "pando" :
			$cod = 9;
			break;
		default :
			$cod = "NULL";
			break;
	}
	return $cod;

}
function eliminarEspacios($texto) {
	$texto = trim ( $texto );
	$nuevo = "";
	
	for($i = 0; $i < strlen ( $texto ); $i ++) {
		
		if (isset ( $texto [$i + 1] )) {
			if (($texto [$i] == " " && $texto [$i + 1] != " ") || ($texto [$i] != " " && $texto [$i + 1] == " ") || ($texto [$i] != " " && $texto [$i + 1] != " "))
				$nuevo .= $texto [$i];
		} else
			$nuevo .= $texto [$i];
	}
	return $nuevo;
}
?>