<?php
/*error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('html_errors', false);*/
error_reporting ( 0 );

session_start ();

//require_once '../lib/fpdf/PDF.php';


if (isset ( $_GET ['datos'] ) && isset ( $_GET ['headers'] )) {
	//echo "ingreso<br>";
	$header = unserialize ( urldecode ( $_GET ['headers'] ) );
	$data = unserialize ( urldecode ( $_GET ['datos'] ) );
	
	/*foreach($header as $index=>$value)
	{
		echo "$index=>$value<br>";
	}*/
	
	if (isset ( $_SESSION ["reporte_col_total"] )) {
		$header_aux = $header;
		$data_aux = $data;
		unset ( $header );
		$header = array ();
		unset ( $data );
		$data = array ();
		
		//echo "ingreso<br>";
		

		for($i = 0; $i < $_SESSION ["reporte_col_total"]; $i ++) {
			if ($_SESSION ["reporte_proyecto"] ["$i"] == '1') {
				$header [] = $header_aux [$i];
			}
		
		}
		
		//$acumulado.=$_SESSION["reporte_proyecto"]["$i"]."__";
		foreach ( $data_aux as $index => $value ) {
			unset ( $data2_tempo );
			$data2_tempo = array ();
			for($i = 0; $i < $_SESSION ["reporte_col_total"]; $i ++) {
				if ($_SESSION ["reporte_proyecto"] ["$i"] == '1') {
					
					$data2_tempo [] = redimencionarCelda ( $data_aux [$index] [$i], $i );
				}
			}
			$data [] = $data2_tempo;
		}
	
	}
	//else echo "No ingreso";
	

	include ('../lib/php2pdf/class.ezpdf.php');
	/*$pdf =  new Cezpdf ( );
	$pdf->selectFont ( '../lib/php2pdf/fonts/Helvetica.afm' );*/
	
	$pdf =  new Cezpdf ( 'a4', 'landscape' );
	
	$pdf->selectFont ( '../lib/php2pdf/fonts/Times-Roman.afm' );
	
	$i = $pdf->ezStartPageNumbers ( 500, 30, 10, '', '', 1 );
	
	//$pdf->ezSetMargins(70,70,50,50);
	$pdf->ezSetCmMargins ( 2, 1.5, 1.5, 1.5 );
	
	$pdf->ezText ( "Usuario: " . $_SESSION ["usuario"] ["name"] . "                           REPORTES SIMONPRO                             Fecha: " . date ( "d/m/Y" ), 12 );
	$pdf->ezText ( " ", 12 );
	$pdf->ezText ( " ", 12 );
	//$opt=array('titleFontSize'=>6,'fontSize'=>8,'width'=>100);//,'shadeCol'=>array(1.2,0.8,0.2));
	$opt = array ('titleFontSize' => 6, 'fontSize' => 8, 'showHeadings' => 1, 'shadeCol' => array (0.9, 0.9, 0.9 ), 'xOrientation' => 'center', 'width' => 740 );//,'cols'=>array('Nro'=>array('width'=>200))

	$pdf->ezTable ( $data, $header, '', $opt );
	
	$pdf->ezStream ();
	
//echo $data;


/*$pdf=new PDF('L','mm','A4');
	$pdf->SetFont('Arial','',6);
	$pdf->AddPage();
$pdf->BasicTable($header,$data);
	/*$pdf->AddPage();
	$pdf->FancyTable($header,$data);
	$pdf->Output();*/

/*echo "\n******HEADER**********\n";
	foreach($header as $index=>$value)
	{
		echo "$index=>$value<br>";
	}
	echo "\n******DATA**********\n";
	foreach($data as $index=>$value)
	{
		foreach($value as $index2=>$value2)
		{
			echo "$index2=>$value2  ";
		}
		echo "<br><br>\n";
	}
	echo "<br>****************<br>";*/
} else {
	echo "Disculpe las molestias, pero no se pudo generar el reporte, consulte al desarrollador de SIMONPRO.";

}

function redimencionarCelda($texto, $pos_titulo) {
	if (strlen ( $texto ) > 5) {
		$new_text = "";
		$limi = 30;
		$texto = ereg_replace ( "<br/>", "\n", $texto );
		$texto = ereg_replace ( "<font color='#0033FF' size='-2'>", "", $texto );
		$texto = ereg_replace ( "<font color='#FF0000'>", "", $texto );
		$texto = ereg_replace ( "</font>", "", $texto );
		if ($pos_titulo == 22 || $pos_titulo == 10) {
			for($i = 0; $i < strlen ( $texto ); $i ++) {
				if ($texto [$i] == ",") {
					$new_text .= ";\n";
				} else {
					$new_text .= $texto [$i];
				}
			
			}
		} else {
			if ($pos_titulo == 1 || $pos_titulo == 22) {
				if (strlen ( $texto ) > 40)
					$limi = 30;
				else
					$limi = 150; /*nunca se dara este tamaño si se controla menor qu 30*/
			}
			for($i = 0; $i < strlen ( $texto ); $i ++) {
				if ($i % $limi == 0) {
					$new_text .= "\n" . $texto [$i];
				} else {
					$new_text .= $texto [$i];
				}
			
			}
		}
		return $new_text;
	} else
		return $texto;

}

?>