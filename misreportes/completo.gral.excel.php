<?php
error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('html_errors', false);
///error_reporting ( 0 );

//session_start ();

require_once '../lib/excel/excel.php';
require_once '../lib/excel/excel-ext.php';
require_once '../lib/excel/PHPExcel.php';
require_once 'CompletoGralExcel.php';
require_once 'DatosMatriz.php';

//if (isset ( $_GET ['datos'] ) && isset ( $_GET ['headers'] )) {
	
	//echo "ingreso<br>";
	

	//$objPHPExcel->getActiveSheet()->getStyle('X')->getAlignment()->setWrapText(true);
	
	$programas=$_GET['prog'];
	$programas=unserialize($programas);
	$financiador_controlable=$_GET['fin_con'];
	$financiador_controlable=unserialize($financiador_controlable);
	$financiador_no_controlable=$_GET['fin_no_con'];
	$financiador_no_controlable=unserialize($financiador_no_controlable);
	$tipo_proyecto=$_GET['tip_pro'];
	$tipo_proyecto=unserialize($tipo_proyecto);
	$estado=$_GET['estado'];
	$estado=unserialize($estado);
	
	$desde=$_GET['desde'];
	$hasta=$_GET['hasta'];


	
	
	
	
	
	
	
	// Create new PHPExcel object
	$objPHPExcel = new PHPExcel ( );
	// Add some data
	

	$objPHPExcel->getProperties ()->setCreator ( "FDTA-Valles" )->setLastModifiedBy ( "FDTA-Valles" )->setTitle ( "Reporte Excel" )->setSubject ( "Reporte Excel" )->setDescription ( "Archivo generado desde SIMONPRO" )->setKeywords ( "SIMONPRO Reportes" )->setCategory ( "Reportes" );
	
	
	
	$completo=new CompletoGralExcel();
	
	$pos_Header=3;
	foreach ($completo->getTipodeProyectoCods($tipo_proyecto) as $index_tp=>$valor_tp)
	{
		if($hasta=="0")
			$fecha_msg=date ( "d-m-Y" );
		else $fecha_msg=formatoFechaBoliviano($hasta);
		textoaclarativo($objPHPExcel,$pos_Header,65,"Relación de $valor_tp por programa y tipo de financiamiento (al $fecha_msg)");
		$pos_Header++;
		$titulos=$completo->estadoactual_Titulos($financiador_controlable,"1");
		$datos_controlable_conclu=NULL;
		$datos_controlable_ejecu=NULL;
		$datos_controlable_proce=NULL;
		
		
		
		foreach ($estado as $index=>$valor)
		{
			if($valor=="-1")
			{
				$datos_controlable_proce=$completo->estadoactual($financiador_controlable,$programas,$index_tp,"1","-1",$desde,$hasta);
				$finan_proceso=$completo->getPresupuestos($completo->getFinanciadoresCods("1",$financiador_controlable),"-1");
			}
			if($valor=="1")
			{
				$datos_controlable_ejecu=$completo->estadoactual($financiador_controlable,$programas,$index_tp,"1","1",$desde,$hasta);
				$finan_ejecutados=$completo->getPresupuestos($completo->getFinanciadoresCods("1",$financiador_controlable),"1");
			}
			if($valor=="0")
			{
				$datos_controlable_conclu=$completo->estadoactual($financiador_controlable,$programas,$index_tp,"1","0",$desde,$hasta);
				$finan_concluidos=$completo->getPresupuestos($completo->getFinanciadoresCods("1",$financiador_controlable),"0");
			}
		}
		
		
		$pos_Header=llenarDatosExcelProgramaFinanciador($objPHPExcel,$titulos,$datos_controlable_conclu,$datos_controlable_ejecu,$datos_controlable_proce,$valor_tp,$pos_Header);
		$pos_Header+=2;
	}
	
	$finan_proceso=array();
	$finan_ejecutados=array();
	$finan_concluidos=array();
	foreach ($estado as $index=>$valor)
		{
			if($valor=="-1")
			{
				$finan_proceso=$completo->getPresupuestos($completo->getFinanciadoresCods("1",$financiador_controlable),"-1");
			}
			if($valor=="1")
			{
				$finan_ejecutados=$completo->getPresupuestos($completo->getFinanciadoresCods("1",$financiador_controlable),"1");
			}
			if($valor=="0")
			{
				$finan_concluidos=$completo->getPresupuestos($completo->getFinanciadoresCods("1",$financiador_controlable),"0");
			}
		}
	setcapital($objPHPExcel,$finan_proceso,$finan_ejecutados,$finan_concluidos,$pos_Header);
	$pos_Header++;

	
	$objPHPExcel->getActiveSheet ()->setTitle ( 'ReporteSIMON' );
	
	// Set active sheet index to the first sheet, so Excel opens this as the first sheet
	$objPHPExcel->setActiveSheetIndex ( 0 );
	
	// Redirect output to a client’s web browser (Excel5)
	header ( 'Content-Type: application/vnd.ms-excel' );
	header ( 'Content-Disposition: attachment;filename="Reporte_SIMON.xls"' );
	header ( 'Cache-Control: max-age=0' );
	
	$objWriter = PHPExcel_IOFactory::createWriter ( $objPHPExcel, 'Excel5' );
	$objWriter->save ( 'php://output' );
	
	
	
	exit ();

/*} else {
	echo "Disculpe las molestias, pero no se pudo generar el reporte, consulte al desarrollador de SIMONPRO.";

}*/


function llenarDatosExcelProgramaFinanciador($objPHPExcel,$header,$data_concl,$data_no_concl,$data_procs,$nombre_tipo_proy,$pos_Header=1)
{
	$totales=array();
	for($i=0;$i<count($header);$i++)
		$totales[$i]=0;
	
	//$pos_Header = 1;
		$pos_ascii = 65;
		for($i = 0; $i < count ( $header ); $i ++) {
			$objPHPExcel->getActiveSheet ()->setCellValue ( chr ( $pos_ascii ) . $pos_Header, utf8_encode($header [$i]) );
			
			//formato ( $objPHPExcel, chr ( $pos_ascii ) . $pos_Header );
			setBordes($objPHPExcel,chr ( $pos_ascii ) . $pos_Header,2,TRUE);
			controlarAnchos($objPHPExcel,$i,$pos_ascii);
			
			$pos_ascii ++;
		
		}
		$pos_Header ++;
		/***busqueda de finaciadores controlables CONCLUIDOS***/
		if(isset($data_concl))
		{
			$conta_temp=0;
			
			if(count($data_concl)>1)
			{
				$pos_ascii = 65;
				combinar_celdas_cols($objPHPExcel,$pos_Header,$pos_Header+count($data_concl)-2,$pos_ascii);
			}
			foreach ( $data_concl as $index => $value ) {
				
				
				$pos_ascii = 65;
				$cont_col=0;
				for($i = 0; $i < count ( $header ); $i ++) {
					
					if ($data_concl [$index] [$i] == "0")
						$data_concl [$index] [$i] = "";
						
					
					$celda=chr ( $pos_ascii ) . $pos_Header;
					$objPHPExcel->getActiveSheet ()->setCellValue ($celda , utf8_encode($data_concl [$index] [$i]) );
					setBordes($objPHPExcel,$celda);
					$pos_ascii ++;
					
					if(count($data_concl)-1==$conta_temp)
					{
						if($cont_col==0)
						{
							combinar_celdas($objPHPExcel,$pos_Header,$pos_ascii,"Total $nombre_tipo_proy's concluidos");
						}
						setBordes($objPHPExcel,$celda,2,TRUE);
						$num_x=intval($totales[$cont_col]);
						$num_x=$num_x+intval($data_concl [$index] [$i]);
						$totales[$cont_col]=$num_x;
						$cont_col++;
					}
					
				
				}
				
				$pos_Header ++;
				$conta_temp++;
			}
		}
		/***busqueda de finaciadores controlables EJECUCION***/
		if(isset($data_no_concl))
		{
			$conta_temp=0;
			
			if(count($data_no_concl)>1)
			{
				$pos_ascii = 65;
				combinar_celdas_cols($objPHPExcel,$pos_Header,$pos_Header+count($data_no_concl)-2,$pos_ascii);
			}
			foreach ( $data_no_concl as $index => $value ) {
				
				
				
				$pos_ascii = 65;
				$cont_col=0;
				for($i = 0; $i < count ( $header ); $i ++) {
					
					if ($data_no_concl [$index] [$i] == "0")
						$data_no_concl [$index] [$i] = "";
						
					
					$celda=chr ( $pos_ascii ) . $pos_Header;
					$objPHPExcel->getActiveSheet ()->setCellValue ($celda , utf8_encode($data_no_concl [$index] [$i]) );
					setBordes($objPHPExcel,$celda);
					$pos_ascii ++;
					
					if(count($data_no_concl)-1==$conta_temp)
					{
						if($cont_col==0)
						{
							combinar_celdas($objPHPExcel,$pos_Header,$pos_ascii,"Total $nombre_tipo_proy's en ejecución");
							
							
						}
						setBordes($objPHPExcel,$celda,2,TRUE);
						$num_x=intval($totales[$cont_col]);
						$num_x=$num_x+intval($data_no_concl [$index] [$i]);
						$totales[$cont_col]=$num_x;
						$cont_col++;
					}
					
				
				}
				
				$pos_Header ++;
				$conta_temp++;
				
			}
			
		}
		
		/***busqueda de finaciadores controlables PROCESO***/
		if(isset($data_procs))
		{
			$conta_temp=0;
			if(count($data_procs)>1)
			{
				$pos_ascii = 65;
				combinar_celdas_cols($objPHPExcel,$pos_Header,$pos_Header+count($data_procs)-2,$pos_ascii);
			}
			foreach ( $data_procs as $index => $value ) {
				
				
				$pos_ascii = 65;
				$cont_col=0;
				for($i = 0; $i < count ( $header ); $i ++) {
					
					if ($data_procs [$index] [$i] == "0")
						$data_procs [$index] [$i] = "";
						
					
					$celda=chr ( $pos_ascii ) . $pos_Header;
					$objPHPExcel->getActiveSheet ()->setCellValue ($celda , utf8_encode($data_procs [$index] [$i]) );
					setBordes($objPHPExcel,$celda);
					$pos_ascii ++;
					
					if(count($data_procs)-1==$conta_temp)
					{
						
						if($cont_col==0)
						{
							combinar_celdas($objPHPExcel,$pos_Header,$pos_ascii,"Total $nombre_tipo_proy's en Proceso");
							
						}
						$objPHPExcel->getDefaultStyle()->getFont()->setSize(8); 
						setBordes($objPHPExcel,$celda,2,TRUE);
						$num_x=intval($totales[$cont_col]);
						$num_x=$num_x+intval($data_procs [$index] [$i]);
						$totales[$cont_col]=$num_x;
						$cont_col++;
					}
					
				
				}
				
				$pos_Header ++;
				$conta_temp++;
			}
		}
		
		
		/***************TOTALES************/
		$pos_ascii = 65;
		foreach ($totales as $index=>$valor)
		{
			$celda=chr ( $pos_ascii ) . $pos_Header;
			if($valor=="0")
				$valor="";
			
				
			$objPHPExcel->getActiveSheet ()->setCellValue ($celda , utf8_encode($valor) );
					
			setBordes($objPHPExcel,$celda,2,TRUE);
			$pos_ascii ++;
			if($pos_ascii==66)
				combinar_celdas($objPHPExcel,$pos_Header,$pos_ascii,"Total $nombre_tipo_proy's");
				
		}
		$pos_Header++;
		return $pos_Header;
		
}

/** PHPExcel */

function formato($objPHPExcel_tempo, $celda) {
	$objPHPExcel_tempo->getActiveSheet ()->getStyle ( $celda )->getFill ()->setFillType ( PHPExcel_Style_Fill::FILL_SOLID );
	$objPHPExcel_tempo->getActiveSheet ()->getStyle ( $celda )->getFill ()->getStartColor ()->setARGB ( '6fb6f2' );
	
	$objPHPExcel_tempo->getActiveSheet ()->getStyle ( $celda )->applyFromArray ( array ('font' => array ('bold' => true ), 'alignment' => array ('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ), 'borders' => array ('outline' => array ('style' => PHPExcel_Style_Border::BORDER_THICK, 'color' => array ('argb' => '2084d8' ) ) ), 'fill' => array ('type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR, 'rotation' => 90, 'startcolor' => array ('argb' => '666' ), 'endcolor' => array ('argb' => 'FFFFFF' ) ) ) );
}
function setBordes($objPHPExcel,$celda,$tipo_borde=1,$fill=FALSE,$color_fill='a7a7a7a7')
{
	if($tipo_borde==1)
	{
		$objPHPExcel->getActiveSheet()->getStyle($celda)->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
		$objPHPExcel->getActiveSheet()->getStyle($celda)->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
		$objPHPExcel->getActiveSheet()->getStyle($celda)->getBorders()->getLeft()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
		$objPHPExcel->getActiveSheet()->getStyle($celda)->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
	}
	if($tipo_borde==2)
	{
		$objPHPExcel->getActiveSheet()->getStyle($celda)->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_MEDIUM);
		$objPHPExcel->getActiveSheet()->getStyle($celda)->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_MEDIUM);
		$objPHPExcel->getActiveSheet()->getStyle($celda)->getBorders()->getLeft()->setBorderStyle(PHPExcel_Style_Border::BORDER_MEDIUM);
		$objPHPExcel->getActiveSheet()->getStyle($celda)->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_MEDIUM);
	}
	
	if($fill)
	{
		$objPHPExcel->getActiveSheet()->getStyle($celda)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
		$objPHPExcel->getActiveSheet()->getStyle($celda)->getFill()->getStartColor()->setARGB($color_fill);
	}
}

function controlarAnchos($objPHPExcel, $pos, $pos_ascii) {
	

		
		if ($pos == 0)
		{
			$objPHPExcel->getActiveSheet ()->getColumnDimension ( chr ( $pos_ascii ) )->setWidth ( 16 );
		}
		else
		{
			if($pos == 1)
				$objPHPExcel->getActiveSheet ()->getColumnDimension ( chr ( $pos_ascii ) )->setWidth ( 18 );
			else $objPHPExcel->getActiveSheet()->getColumnDimension(chr ( $pos_ascii))->setAutoSize(true);
		}
		
		
		$objPHPExcel->getActiveSheet ()->getStyle ( chr ( $pos_ascii ) )->getAlignment ()->setWrapText ( true );
		$objPHPExcel->getActiveSheet ()->getStyle ( chr ( $pos_ascii ) )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_CENTER );
		$objPHPExcel->getActiveSheet ()->getStyle ( chr ( $pos_ascii ) )->getAlignment ()->setVertical ( PHPExcel_Style_Alignment::VERTICAL_CENTER );
		
		$objPHPExcel->getDefaultStyle()->getFont()->setSize(10); 

}
function combinar_celdas($objPHPExcel, $pos, $pos_ascii,$texto)
{
	$objPHPExcel->getActiveSheet()->mergeCells(chr ( $pos_ascii -1) . $pos.":".chr ( $pos_ascii) . $pos);
	$objPHPExcel->getActiveSheet ()->setCellValue (chr ( $pos_ascii-1) . $pos , utf8_encode($texto) );
	$objPHPExcel->getActiveSheet ()->getStyle ( chr ( $pos_ascii-1 ).$pos )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
	if(strlen($texto)>25)
		$objPHPExcel->getActiveSheet()->getRowDimension($pos)->setRowHeight(30);
}
function combinar_celdas_cols($objPHPExcel, $fila_ini, $fila_fin,$pos_ascii)
{
	$objPHPExcel->getActiveSheet()->mergeCells(chr ( $pos_ascii ) . $fila_ini.":".chr ( $pos_ascii) . $fila_fin);
	//$objPHPExcel->getActiveSheet ()->setCellValue (chr ( $pos_ascii-1) . $pos , utf8_encode($texto) );
	/*$objPHPExcel->getActiveSheet ()->getStyle ( chr ( $pos_ascii-1 ).$pos )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
	if(strlen($texto)>25)
		$objPHPExcel->getActiveSheet()->getRowDimension($pos)->setRowHeight(30);*/
}
function textoaclarativo($objPHPExcel, $pos, $pos_ascii,$texto)
{
	$objPHPExcel->getActiveSheet()->mergeCells(chr ( $pos_ascii ) . $pos.":".chr ( $pos_ascii+5) . $pos);
	$objPHPExcel->getActiveSheet ()->setCellValue (chr ( $pos_ascii) . $pos , utf8_encode($texto) );
	$objPHPExcel->getActiveSheet()->getStyle(chr ( $pos_ascii) . $pos)->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_NONE);
		$objPHPExcel->getActiveSheet()->getStyle(chr ( $pos_ascii) . $pos)->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_NONE);
		$objPHPExcel->getActiveSheet()->getStyle(chr ( $pos_ascii) . $pos)->getBorders()->getLeft()->setBorderStyle(PHPExcel_Style_Border::BORDER_NONE);
		$objPHPExcel->getActiveSheet()->getStyle(chr ( $pos_ascii) . $pos)->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_NONE);
		$objPHPExcel->getActiveSheet ()->getStyle ( chr ( $pos_ascii ) )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
		$objPHPExcel->getActiveSheet()->getRowDimension($pos)->setRowHeight(30);
		$objPHPExcel->getActiveSheet ()->getStyle ( chr ( $pos_ascii) . $pos)->getAlignment ()->setWrapText ( true );
	
}

function setcapital($objPHPExcel,$finan01,$finan02,$finan03,$pos_Header)
{
	$pos_ascii = 65;
	
	if(count($finan01)>0)
	{
		$celda=chr ( $pos_ascii ) . $pos_Header;
		$objPHPExcel->getActiveSheet ()->setCellValue ($celda , utf8_encode("Proyectos en procesos" ));
		$pos_ascii++;
		foreach($finan01 as $index=>$valor)
		{
			
			$celda=chr ( $pos_ascii ) . $pos_Header;
			$objPHPExcel->getActiveSheet ()->setCellValue ($celda , utf8_encode($valor ));
			$pos_ascii++;
		}
		
	}
	$pos_ascii = 65;
	$pos_Header++;
	if(count($finan02)>0)
	{
		$celda=chr ( $pos_ascii ) . $pos_Header;
		$objPHPExcel->getActiveSheet ()->setCellValue ($celda , utf8_encode("Proyectos en ejecución" ));
		$pos_ascii++;
		foreach($finan02 as $index=>$valor)
		{
			
			$celda=chr ( $pos_ascii ) . $pos_Header;
			$objPHPExcel->getActiveSheet ()->setCellValue ($celda , utf8_encode($valor ));
			$pos_ascii++;
		}
		
	}
	$pos_ascii = 65;
	$pos_Header++;
	if(count($finan03)>0)
	{
		$celda=chr ( $pos_ascii ) . $pos_Header;
		$objPHPExcel->getActiveSheet ()->setCellValue ($celda , utf8_encode("Proyectos concluidos" ));
		$pos_ascii++;
		foreach($finan03 as $index=>$valor)
		{
			
			$celda=chr ( $pos_ascii ) . $pos_Header;
			$objPHPExcel->getActiveSheet ()->setCellValue ($celda , utf8_encode($valor ));
			$pos_ascii++;
		}
		
	}
}



function formatoFechaBoliviano($fecha) {
	$fecha_modif = "";
	if (isset ( $fecha ) && $fecha != "") {
		$valoresPrimera = explode ( "/", $fecha );
		
		$fin_year_his = $valoresPrimera [0];
		
		$fin_month_his = $valoresPrimera [1];
		
		$fin_day_his = $valoresPrimera [2];
		$fecha_modif = "$fin_day_his-$fin_month_his-$fin_year_his";
	}
	return $fecha_modif;
}

?>