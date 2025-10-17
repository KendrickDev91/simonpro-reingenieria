<?php

error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('html_errors', false);
/*error_reporting ( 0 );*/

//session_start ();

require_once '../lib/excel/excel.php';
require_once '../lib/excel/excel-ext.php';
require_once '../lib/excel/PHPExcel.php';
require_once '../lib/mysql/mysql.php';
include_once 'funciones.matriz.excel.php';


$pro_cod=$_GET["pc"];
$usu_cod=$_GET["uc"];
$numreporte=$_GET["n"];

	$objPHPExcel = new PHPExcel ( );
	$pos_Header=1;
	$pos_ascii = 65;
	$objPHPExcel->getProperties ()->setCreator ( "FDTA-Valles" )->setLastModifiedBy ( "FDTA-Valles" )->setTitle ( "Reporte Excel" )->setSubject ( "Reporte Excel" )->setDescription ( "Archivo generado desde SIMONPRO" )->setKeywords ( "SIMONPRO Reportes" )->setCategory ( "Reportes" );
	$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial');
	$objPHPExcel->getDefaultStyle()->getFont()->setSize(8); 
	
	if($numreporte==1)
		getBeneficiariosProyectoExcel($objPHPExcel,$pro_cod,$pos_Header,$pos_ascii);
	if($numreporte==2)
		getarbolHitosExcel($objPHPExcel,$pro_cod,$pos_Header,$pos_ascii);
	
			
	$objPHPExcel->getActiveSheet ()->setTitle ( 'ReporteSIMON22' );
	$objPHPExcel->setActiveSheetIndex ( 0 );
	header ( 'Content-Type: application/vnd.ms-excel' );
	header ( 'Content-Disposition: attachment;filename="Reporte_SIMON.xls"' );
	header ( 'Cache-Control: max-age=0' );
	$objWriter = PHPExcel_IOFactory::createWriter ( $objPHPExcel, 'Excel5' );
	$objWriter->save ( 'php://output' );
	
	
	
	exit ();

	
	
	
	
	
	
	
	
	
	
	function getHitosArray($dbx,$pro_cod)
	{
		$hitosS=array();
		if($dbx->query("select hit_cod,hit_fec from hito where hit_pro_cod=$pro_cod ORDER BY hit_fec"))
		{
			while ($dbx->get())
			{
				$hitosS[]=($dbx->field("hit_fec"));
			}
		}
		return $hitosS;
	}
	function setTitulosHitos($objPHPExcel,$pos_ascii,$pos_Header,$hitosS)
	{
		$numero_dehitos=count($hitosS);
		setBordesTemp($objPHPExcel,"Objetivo",$pos_ascii,$pos_Header,2,TRUE,"a7a7a7a7");
		for ($i=1;$i<=$numero_dehitos;$i++ )
			setBordesTemp($objPHPExcel,"H$i:".formatoFechaBoliviano($hitosS[($i-1)])."",$pos_ascii+$i,$pos_Header,2,TRUE,"a7a7a7a7");
		
		setBordesTemp($objPHPExcel,"ACUMULADOS",$pos_ascii+$numero_dehitos+1,$pos_Header,2,TRUE,"a7a7a7a7",2);
	}
	function setAnchosHitos($objPHPExcel,$pos_ascii,$hitosS)
	{
		$numero_dehitos=count($hitosS);
		setAnchoColumna($objPHPExcel,$pos_ascii,20);
		for ($i=1;$i<=$numero_dehitos;$i++ )
			setAnchoColumna($objPHPExcel,$pos_ascii+$i,15);
		setAnchoColumna($objPHPExcel,$pos_ascii+$numero_dehitos+1,12);
		setAnchoColumna($objPHPExcel,$pos_ascii+$numero_dehitos+2,12);
		setAnchoColumna($objPHPExcel,$pos_ascii+$numero_dehitos+3,12);
	}
	
	function printExcelData($objPHPExcel,$data,$pos_ascii,$pos_Header,$soloPrimeroPintado=FALSE)
	{
		$esPrimero=TRUE;
		foreach ($data as $index=>$valor)
		{
			$pos_ascii_temp=$pos_ascii;
			foreach ($valor as $index_col=>$valor_col)
			{
				$isBold=FALSE;
				if($pos_ascii==65)
					$isBold=TRUE;
				if($esPrimero && $soloPrimeroPintado)
					setBold($objPHPExcel,$data[$index][$index_col],$pos_ascii_temp,$pos_Header,$isBold,TRUE);
				else setBold($objPHPExcel,$data[$index][$index_col],$pos_ascii_temp,$pos_Header,$isBold);
				$pos_ascii_temp++;
			}
			if($esPrimero)
				$esPrimero=FALSE;
			$pos_Header++;
		}
		return $pos_Header;
	}
	function getHitosIInforme_2HITO_EXCEL($pro_cod, $nivel_cod, $num_nivel,$esHistorial=FALSE,$versionHito=0) {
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
		
		$hitos_data = array ();
		
		$hitos_data ['objetivo'] = getDatosResultadoFinal ( $nivel_cod, $pro_cod, $num_nivel );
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
					$n1h_obs = html_entity_decode( $n1h_obs );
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
						$separador = "  |  ";
					
					if ($n1h_obs == "")
						$n1h_obs = "--------";
					if ($n1h_met >0)
					{
						$sumaMetaHitos+=$n1h_met;
						$n1h_met = "Me:" . $n1h_met;
						
					}
					else $n1h_met="";
					if ($n1h_res >0)
					{
						$sumaResultadosHitos+=$n1h_res;
						$n1h_res = "Re:" . $n1h_res;
						
					}
					else $n1h_res="";
				}
				
				$hitos_data ["Hito" . ($n + 1) . "[$hit_fec]"] = $n1h_obs . "\n" . $n1h_met . "$separador" . $n1h_res;
				
				$n ++;
			
			}
			$porcentajeEjecutado="";
			if($sumaMetaHitos>0)
				$porcentajeEjecutado="%:\n".round(($sumaResultadosHitos*100/$sumaMetaHitos),0);
			else $porcentajeEjecutado="%:\n0";
			$hitos_data ["ACUMULADOS1"] = "\nMet.Acu.:\n". $sumaMetaHitos ;
			$hitos_data ["ACUMULADOS2"] = "\nRes.Acu.:\n" . $sumaResultadosHitos;
			$hitos_data ["ACUMULADOS3"] = "\nAcu.".$porcentajeEjecutado;
		}
		
		return $hitos_data;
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
					$ni1_ind =  html_entity_decode( $ni1_ind );
				
				if (! isset ( $ni1_obs ))
					$ni1_obs = "";
				else
					$ni1_obs =  html_entity_decode( $ni1_obs );
				
				if (isset ( $ni1_lba ))
					$ni1_lba = round ( $ni1_lba, 2 );
				else
					$ni1_lba = "0";
				
				$uni_nom = $dbx->field ( "uni_nom" );
				$resultado_dato .= "$ni1_ind\nL.Base:$ni1_lba\nUnidad:$uni_nom";
			}
		}
		return $resultado_dato;
	}
	
	
function stylo($isBold=FALSE,$isFill=FALSE)
{
	$bold=array('bold'=>$isBold);
	if($isFill)
		$fill=array(
			'type' => PHPExcel_Style_Fill::FILL_SOLID,
			//'rotation' => 90,
			'startcolor' => array(
				'argb' => 'a7a7a7a7',
			));
	else $fill=array(
			'type' => PHPExcel_Style_Fill::FILL_NONE,
			);
	$styleArray = array(
	'font' => array(
		$bold,
	),
	'alignment' => array(
		'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
	),
	'borders' => array(
		'top' => array(
			'style' => PHPExcel_Style_Border::BORDER_THIN,
		),
	),
	'fill' =>$fill,
);
	return $styleArray;
}	
function setAnchoColumna($objPHPExcel,$pos_ascii,$ancho=12)
{
	$celda=chr ( $pos_ascii );
	$objPHPExcel->getActiveSheet()->getColumnDimension($celda)->setWidth($ancho);
}
function setBold($objPHPExcel,$texto,$pos_ascii,$pos_Header,$isBold=FALSE,$isFill=FALSE)
{
	$celda=chr ( $pos_ascii ) . $pos_Header;
	$objPHPExcel->getActiveSheet()->getStyle($celda)->getAlignment()->setWrapText(true);
	$objPHPExcel->getActiveSheet()->getStyle($celda)->applyFromArray(stylo($isBold,$isFill));
	$objPHPExcel->getActiveSheet ()->setCellValue ($celda , utf8_encode($texto) );
}
function setBordesTemp($objPHPExcel,$texto,$pos_ascii,$pos_Header,$tipo_borde=1,$fill=FALSE,$color_fill='a7a7a7a7',$merge=0)
{
	$celda=chr ( $pos_ascii ) . $pos_Header;
	if($merge>0)
	{
		$objPHPExcel->getActiveSheet()->mergeCells(chr ( $pos_ascii ) . $pos_Header.":".chr ( $pos_ascii+$merge) . $pos_Header);
	}
	$objPHPExcel->getActiveSheet()->getStyle($celda)->getAlignment()->setWrapText(true);
	$objPHPExcel->getActiveSheet ()->setCellValue ($celda , utf8_encode($texto) );
	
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
function formatoFechaBoliviano($fecha) {
	$fecha_modif = "";
	if (isset ( $fecha ) && $fecha != "" && $fecha!="0000-00-00" && $fecha!="&nbsp;") {
		$valoresPrimera = explode ( "-", $fecha );
		$fin_year_his = $valoresPrimera [0];
		$fin_month_his = $valoresPrimera [1];
		$fin_day_his = $valoresPrimera [2];
		$fecha_modif = "$fin_day_his-$fin_month_his-$fin_year_his";
	}
	return $fecha_modif;
}
function setAnchosBeneficiarios($objPHPExcel,$pos_ascii)
	{
		setAnchoColumna($objPHPExcel,$pos_ascii,35);
		setAnchoColumna($objPHPExcel,$pos_ascii+1,15);
		setAnchoColumna($objPHPExcel,$pos_ascii+2,15);
		setAnchoColumna($objPHPExcel,$pos_ascii+3,15);
		
	}
?>
