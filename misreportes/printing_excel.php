<?php
/*error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('html_errors', false);*/
error_reporting ( 0 );

session_start ();

require_once '../lib/excel/excel.php';
require_once '../lib/excel/excel-ext.php';
require_once '../lib/excel/PHPExcel.php';

if (isset ( $_GET ['datos'] ) && isset ( $_GET ['headers'] )) {
	
	//echo "ingreso<br>";
	

	//$objPHPExcel->getActiveSheet()->getStyle('X')->getAlignment()->setWrapText(true);
	

	$header = unserialize ( urldecode ( $_GET ['headers'] ) );
	$data = unserialize ( urldecode ( $_GET ['datos'] ) );
	
	// Create new PHPExcel object
	$objPHPExcel = new PHPExcel ( );
	// Add some data
	

	$objPHPExcel->getProperties ()->setCreator ( "FDTA-Valles" )->setLastModifiedBy ( "FDTA-Valles" )->setTitle ( "Reporte Excel" )->setSubject ( "Reporte Excel" )->setDescription ( "Archivo generado desde SIMONPRO" )->setKeywords ( "SIMONPRO Reportes" )->setCategory ( "Reportes" );
	
	if (isset ( $_SESSION ["reporte_col_total"] )) {
		$header_aux = $header;
		$data_aux = $data;
		unset ( $header );
		$header = array ();
		unset ( $data );
		$data = array ();
		
		//echo "ingreso<br>";
		$pos_Header = 1;
		$pos_ascii = 65;
		for($i = 0; $i < $_SESSION ["reporte_col_total"]; $i ++) {
			if ($_SESSION ["reporte_proyecto"] ["$i"] == '1') {
				$header [] = $header_aux [$i];
				//$objPHPExcel->setActiveSheetIndex(0)->setCellValue('B'.$pos_Header, $header_aux[$i]);
				

				controlarAnchos ( $objPHPExcel, $i, $pos_ascii );
				$objPHPExcel->getActiveSheet ()->setCellValue ( chr ( $pos_ascii ) . $pos_Header, $header_aux [$i] );
				
				formato ( $objPHPExcel, chr ( $pos_ascii ) . $pos_Header );
				
				$pos_ascii ++;
			}
		
		}
		$pos_Header ++;
		
		foreach ( $data_aux as $index => $value ) {
			unset ( $data2_tempo );
			$data2_tempo = array ();
			$pos_ascii = 65;
			for($i = 0; $i < $_SESSION ["reporte_col_total"]; $i ++) {
				if ($_SESSION ["reporte_proyecto"] ["$i"] == '1') {
					if ($data_aux [$index] [$i] == "&nbsp;")
						$data_aux [$index] [$i] = "";
					$data_aux [$index] [$i] = ereg_replace ( "<br/>", "\n", $data_aux [$index] [$i] );
					$data_aux [$index] [$i] = ereg_replace ( "<font color='#0033FF' size='-2'>", "", $data_aux [$index] [$i] );
					$data_aux [$index] [$i] = ereg_replace ( "<font color='#FF0000'>", "", $data_aux [$index] [$i] );
					$data_aux [$index] [$i] = ereg_replace ( "</font>", "", $data_aux [$index] [$i] );
					
					$data2_tempo [$header_aux [$i]] = $data_aux [$index] [$i];
					$objPHPExcel->getActiveSheet ()->setCellValue ( chr ( $pos_ascii ) . $pos_Header, $data_aux [$index] [$i] );
					$pos_ascii ++;
				}
			}
			$data [] = $data2_tempo;
			$pos_Header ++;
		}
	
	} else {
		$pos_Header = 1;
		$pos_ascii = 65;
		for($i = 0; $i < count ( $header ); $i ++) {
			
			//$objPHPExcel->setActiveSheetIndex(0)->setCellValue('B'.$pos_Header, $header_aux[$i]);
			

			controlarAnchos ( $objPHPExcel, $i, $pos_ascii );
			$objPHPExcel->getActiveSheet ()->setCellValue ( chr ( $pos_ascii ) . $pos_Header, $header [$i] );
			
			formato ( $objPHPExcel, chr ( $pos_ascii ) . $pos_Header );
			
			$pos_ascii ++;
		
		}
		$pos_Header ++;
		
		foreach ( $data as $index => $value ) {
			
			$pos_ascii = 65;
			for($i = 0; $i < count ( $header ); $i ++) {
				
				if ($data [$index] [$i] == "&nbsp;")
					$data [$index] [$i] = "";
				
				$objPHPExcel->getActiveSheet ()->setCellValue ( chr ( $pos_ascii ) . $pos_Header, $data [$index] [$i] );
				$pos_ascii ++;
			
			}
			
			$pos_Header ++;
		}
	
	}
	
	$objPHPExcel->getActiveSheet ()->setTitle ( 'ReporteSIMON' );
	
	// Set active sheet index to the first sheet, so Excel opens this as the first sheet
	$objPHPExcel->setActiveSheetIndex ( 0 );
	
	// Redirect output to a client’s web browser (Excel5)
	header ( 'Content-Type: application/vnd.ms-excel' );
	header ( 'Content-Disposition: attachment;filename="Reporte_SIMON.xls"' );
	header ( 'Cache-Control: max-age=0' );
	
	$objWriter = PHPExcel_IOFactory::createWriter ( $objPHPExcel, 'Excel5' );
	$objWriter->save ( 'php://output' );
	
	/*header('Content-Type: application/pdf');
			header('Content-Disposition: attachment;filename="01simple.pdf"');
			header('Cache-Control: max-age=0');
			
			$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'PDF');
			$objWriter->save('php://output');*/
	
	exit ();

} else {
	echo "Disculpe las molestias, pero no se pudo generar el reporte, consulte al desarrollador de SIMON.";

}

/** PHPExcel */

function formato($objPHPExcel_tempo, $celda) {
	$objPHPExcel_tempo->getActiveSheet ()->getStyle ( $celda )->getFill ()->setFillType ( PHPExcel_Style_Fill::FILL_SOLID );
	$objPHPExcel_tempo->getActiveSheet ()->getStyle ( $celda )->getFill ()->getStartColor ()->setARGB ( '6fb6f2' );
	
	$objPHPExcel_tempo->getActiveSheet ()->getStyle ( $celda )->applyFromArray ( array ('font' => array ('bold' => true ), 'alignment' => array ('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ), 'borders' => array ('outline' => array ('style' => PHPExcel_Style_Border::BORDER_THICK, 'color' => array ('argb' => '2084d8' ) ) ), 'fill' => array ('type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR, 'rotation' => 90, 'startcolor' => array ('argb' => '666' ), 'endcolor' => array ('argb' => 'FFFFFF' ) ) ) )

	;
}

function controlarAnchos($objPHPExcel, $pos, $pos_ascii) {
	
	if ($pos == 1 || $pos == 22) {
		$objPHPExcel->getActiveSheet ()->getColumnDimension ( chr ( $pos_ascii ) )->setWidth ( 20 );
		$objPHPExcel->getActiveSheet ()->getStyle ( chr ( $pos_ascii ) )->getAlignment ()->setWrapText ( true );
		$objPHPExcel->getActiveSheet ()->getStyle ( chr ( $pos_ascii ) )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
	} 

	else {
		if ($pos == 0)
			$objPHPExcel->getActiveSheet ()->getColumnDimension ( chr ( $pos_ascii ) )->setWidth ( 5 );
		else
			$objPHPExcel->getActiveSheet ()->getColumnDimension ( chr ( $pos_ascii ) )->setWidth ( 16 );
		$objPHPExcel->getActiveSheet ()->getStyle ( chr ( $pos_ascii ) )->getAlignment ()->setWrapText ( true );
		$objPHPExcel->getActiveSheet ()->getStyle ( chr ( $pos_ascii ) )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_CENTER );
		$objPHPExcel->getActiveSheet ()->getStyle ( chr ( $pos_ascii ) )->getAlignment ()->setVertical ( PHPExcel_Style_Alignment::VERTICAL_CENTER );
	
	} //$objPHPExcel->getActiveSheet()->getColumnDimension(chr($pos_ascii))->setAutoSize(true);


}

?>