<?php

/*error_reporting ( E_ALL );
ini_set ( 'display_errors', true );
ini_set ( 'html_errors', false );*/
error_reporting ( 0 );
//session_start ();

include_once '../lib/mysql/mysql.php';
include_once '../lib/php2pdf/class.ezpdf.php';
include_once '../includes/php_functions.inc.php';

$dbx = new MySQL ( );
$dby = new MySQL ( );
$nombre_usuario=getNombreUsuarioActual($_GET ['cu']);

if (isset ( $_GET ['cc'] )) {
	
	$codigo_contacto = $_GET ['cc'];
	$nombre_contacto = "";
	if ($dbx->get ( "SELECT * FROM contacto WHERE con_cod=$codigo_contacto" )) {
		$datos_contacto = array ();
		$contador = 0;
		//echo "<table>";
		foreach ( $dbx->fields as $index => $value ) 

		{
			
			if (! is_integer ( $index ) && $index != 'con_cod') 

			{
				eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
				
				if ($index == 'con_nom') {
					$index = "Nombre:";
					$nombre_contacto = char_normalize_inversa( $value);
				}
				if ($index == 'con_sig')
					
					$index = "Sigla:";
				if ($index == 'con_nit')
					
					$index = "NIT:";
				if ($index == 'con_dir')
					
					$index = "Direccion:";
				if ($index == 'con_te1')
					
					$index = "Telefono 1:";
				if ($index == 'con_te2')
					
					$index = "Telefono 2:";
				if ($index == 'con_cel')
					
					$index = "Celular:";
				if ($index == 'con_fax')
					
					$index = "FAX:";
				if ($index == 'con_ma1')
					
					$index = "E-Mail 1:";
				if ($index == 'con_ma2')
					
					$index = "E-Mail 2:";
				if ($index == 'con_www')
					
					$index = "Sitio WEB:";
				if ($index == 'con_dmd')
					
					$index = "Demanda:";	
				if ($index == 'con_pai_cod')
				{
					$index = "Pais:";
					$value = $dby->getval ( "nombre_pais", "SELECT pai_nom AS nombre_pais FROM pais WHERE pai_cod=$value" );
				}
				if ($index == 'con_dep_cod') {
					
					$index = "Departamento:";
					$value = $dby->getval ( "nombre_dep", "SELECT dep_nom AS nombre_dep FROM departamento WHERE dep_cod=$value" );
				}
				if ($index == 'con_prv_cod') {
					
					$index = "Provincia:";
					$value = $dby->getval ( "nombre_prv", "SELECT prv_nom AS nombre_prv FROM provincia WHERE prv_cod='$value'" );
				}
				if ($index == 'con_mun_cod') {
					
					$index = "Municipio:";
					$value = $dby->getval ( "nombre_mun", "SELECT mun_nom AS nombre_mun FROM municipio WHERE mun_cod='$value'" );
				}
				if ($index == 'con_fin') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es Financiador:";
				}
				if ($index == 'con_cof') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es CoFinanciador:";
				}
				if ($index == 'con_ofe') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es Oferente/Ejecutor:";
				}
				if ($index == 'con_dem') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es Demandante/Asociacion:";
				}
				if ($index == 'con_otr') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es Otro Contacto:";
				}
				if ($index == 'con_soc') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es Socio:";
				}
				if ($index == 'con_fun') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es Miembro:";
				}
				if ($index == 'con_agr') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Agro Relacionado:";
				}
				if ($index == 'con_pri') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Oficina Principalr:";
				}
				if ($index == 'con_act')
					
					$index = "Actividades:";
				if ($index == 'con_pro')
					
					$index = "Productos:";
				if ($index == 'con_geo')
					
					$index = "Area Geografica:";
				if ($index == 'con_obs')
					
					$index = "Observaciones:";
					
				//echo "<tr><td>$index</td><td>$value</td></tr>\n";
				$datos_contacto [$contador] = array ('dato' => $index, 'valor' => setBlanco ( $value ) );
				//echo "<tr><td>".$datos_contacto[$contador]['dato']."</td><td>".$datos_contacto[$contador]['valor']."</td></tr>\n";
				$contador ++;
			
			}
		
		}
		echo "</table>";
		
		$consulta1 = "SELECT cp.*
						FROM contacto_persona cp, contactopersona_contacto cpc
						WHERE cp.`cpe_cod`=cpc.`cpc_cpe_cod` AND cpc.`cpc_con_cod`=$codigo_contacto  
						AND cpc.`cpc_pco`=1 ORDER BY cp.`cpe_nom`";
		
		//$texto_pdf_conta="";
		if ($dby->query ( $consulta1 )) {
			$contactos1 = array ();
			//$contactos="";
			//$contactos.="<table border='0' width='100%'>";
			while ( $dby->get () ) {
				$fono = setBlanco ( $dby->field ( 'cpe_te1' ) );
				
				$cel = setBlanco ( $dby->field ( 'cpe_cel' ) );
				
				$mail = setBlanco ( $dby->field ( 'cpe_mai' ) );
				
				$mail2 = setBlanco ( $dby->field ( 'cpe_mai2' ) );
				
				$direc = (setBlanco ( $dby->field ( 'cpe_dir' ) ) );
				
				$profesion = (setBlanco ( $dby->field ( 'cpe_pro' ) ) );
				
				$ocupacion = (setBlanco ( $dby->field ( 'cpe_ocu' ) ) );
				
				$nombre_full_contacto = ($dby->field ( 'cpe_nom' ) . " " . $dby->field ( 'cpe_app' ) . " " . $dby->field ( 'cpe_apm' ));
				
				$contactos1 [] = array ('Nombre' => char_normalize_inversa($nombre_full_contacto), 'Celular' => $cel, 'Teléfono' => $fono, 'E-Mail1' => $mail, 'E-Mail2' => $mail2, 'Dirección' => $direc, 'Profesión' => $profesion, 'Ocupación' => $ocupacion );
			
			}
		
		}
		$consulta2 = "SELECT cp.*
						FROM contacto_persona cp, contactopersona_contacto cpc
						WHERE cp.`cpe_cod`=cpc.`cpc_cpe_cod` AND cpc.`cpc_con_cod`=$codigo_contacto  
						AND cpc.`cpc_pco`=0 ORDER BY cp.`cpe_nom`";
		
		if ($dby->query ( $consulta2 )) {
			$contactos2 = array ();
			while ( $dby->get () ) {
				$fono = setBlanco ( $dby->field ( 'cpe_te1' ) );
				
				$cel = setBlanco ( $dby->field ( 'cpe_cel' ) );
				
				$mail = setBlanco ( $dby->field ( 'cpe_mai' ) );
				
				$mail2 = setBlanco ( $dby->field ( 'cpe_mai2' ) );
				
				$direc = setBlanco ( $dby->field ( 'cpe_dir' ) );
				
				$profesion = setBlanco ( $dby->field ( 'cpe_pro' ) );
				
				$ocupacion = setBlanco ( $dby->field ( 'cpe_ocu' ) );
				
				$nombre_full_contacto = $dby->field ( 'cpe_nom' ) . " " . $dby->field ( 'cpe_app' ) . " " . $dby->field ( 'cpe_apm' );
				
				$contactos2 [] = array ('Nombre' => char_normalize_inversa($nombre_full_contacto), 'Celular' => $cel, 'Teléfono' => $fono, 'E-Mail1' => $mail, 'E-Mail2' => $mail2, 'Dirección' => $direc, 'Profesión' => $profesion, 'Ocupación' => $ocupacion );
			
			}
		}
		$consulta_area = "SELECT casa.cas_cod,ca.`car_nom`,ca.`car_des`,csa.`csa_nom`,csa.`csa_des` FROM contacto_area ca,contacto_subarea csa,
						`contact_area_subarea` casa
						WHERE casa.`cas_con_cod`=$codigo_contacto AND casa.`cas_car_cod`=ca.`car_cod` AND casa.`cas_csa_cod`=csa.`csa_cod`";
		if ($dby->query ( $consulta_area )) {
			$area = array ();
			
			while ( $dby->get () ) {
				$car_nom = setBlanco ( $dby->field ( 'car_nom' ) );
				
				$car_des = setBlanco ( $dby->field ( 'car_des' ) );
				
				$csa_nom = setBlanco ( $dby->field ( 'csa_nom' ) );
				
				$csa_des = setBlanco ( $dby->field ( 'csa_des' ) );
				
				$area [] = array ('Área' => $car_nom, 'Descripcion Área' => $car_des, 'Sub-Área' => $csa_nom, 'Descripción Sub-Area' => $csa_des );
			}
		}
	
	}
	
	$header = array ("dato", "valor" );
	if (isset ( $datos_contacto )) {
		
		
		
		$pdf =  new Cezpdf ( 'a4', 'portrait' );
		
		$pdf->selectFont ( '../lib/php2pdf/fonts/Times-Roman.afm' );
		
		$i = $pdf->ezStartPageNumbers ( 500, 30, 10, '', '', 1 );
		
		//$pdf->ezSetMargins(70,70,50,50);
		$pdf->ezSetCmMargins ( 2, 1.5, 1.5, 1.5 );
		
		$pdf->ezText ( "Contacto: " . $nombre_contacto, 14 );
		$pdf->ezText ( "Usuario: " . $nombre_usuario . "                                         Fecha: " . date ( "d/m/Y" ), 12 );
		$pdf->ezText ( " ", 12 );
		$pdf->ezText ( " ", 12 );
		//$opt=array('titleFontSize'=>6,'fontSize'=>8,'width'=>100);//,'shadeCol'=>array(1.2,0.8,0.2));
		$opt = array ('titleFontSize' => 6, 'fontSize' => 8, 'showHeadings' => 1, 'shadeCol' => array (0.9, 0.9, 0.9 ), 'xOrientation' => 'center', 'width' => 400 ); //,'cols'=>array('Nro'=>array('width'=>200))
		

		$pdf->ezTable ( $datos_contacto );
		
		if (isset ( $area )) {
			$pdf->ezText ( " ", 12 );
			$pdf->ezText ( "Área / Sub-Área", 14 );
			$pdf->ezText ( " ", 12 );
			$pdf->ezTable ( $area, '', '', array ('width' => 500 ) );
			$pdf->ezText ( " ", 12 );
		}
		if (isset ( $contactos1 )) {
			$pdf->ezText ( "Contactos Principales", 14 );
			$pdf->ezText ( " ", 12 );
			$pdf->ezTable ( $contactos1, '', '', array ('width' => 500 ) );
			$pdf->ezText ( " ", 12 );
		}
		if (isset ( $contactos2 )) {
			$pdf->ezText ( "Personas", 14 );
			$pdf->ezText ( " ", 12 );
			$pdf->ezTable ( $contactos2, '', '', array ('width' => 500 ) );
		
		}
		
		$pdf->ezStream ();
	
	} else {
		echo "Disculpe las molestias, pero no se pudo obtener los datos del contacto, consulte al desarrollador de SIMONPRO.";
	
	}
} else {
	echo "Disculpe las molestias, pero no se pudo obtener los datos del contacto, consulte al desarrollador de SIMONPRO.";

}
function setBlanco($texto, $limit = 70) {
	if (isset ( $texto )) {
		return redimencionarCelda ( $texto, $limit );
	} else
		return "";

}

function redimencionarCelda($texto, $limi = 70) {
	if (strlen ( $texto ) > 5) {
		$new_text = "";
		//$limi = 70;
		$texto = ereg_replace ( "<br/>", "\n", $texto );
		$texto = ereg_replace ( "<font color='#0033FF' size='-2'>", "", $texto );
		$texto = ereg_replace ( "<font color='#FF0000'>", "", $texto );
		$texto = ereg_replace ( "</font>", "", $texto );
		$texto = char_normalize_inversa ( $texto );
		
		$bandera = FALSE;
		for($i = 0; $i < strlen ( $texto ); $i ++) {
			
			if (($i % $limi) == 0 && $i > 0)
				$bandera = TRUE;
			if ($bandera) {
				if ($texto [$i] == "," || $texto [$i] == " ") {
					$new_text .= "\n";
					$bandera = FALSE;
				}
			}
			$new_text .= $texto [$i];
		
		}
		
		return $new_text;
	} else
		return $texto;

}
?>