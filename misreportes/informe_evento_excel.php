<?php

error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('html_errors', false);
ini_set('memory_limit','1024M');
ini_set('max_execution_time','600');
/*error_reporting ( 0 );*/

//session_start ();

require_once '../lib/excel/excel.php';
require_once '../lib/excel/excel-ext.php';
require_once '../lib/excel/PHPExcel.php';
require_once '../lib/mysql/mysql.php';


$pro_cod=$_GET["pc"];
$usu_cod=$_GET["uc"];
$tipo_evento=(isset($_GET["et"])?$_GET["et"]:6);

	$objPHPExcel = new PHPExcel ( );
	$pos_Header=1;
	$pos_ascii = 1;
	$objPHPExcel->getProperties ()->setCreator ( "FDTA-Valles" )->setLastModifiedBy ( "FDTA-Valles" )->setTitle ( "Reporte Excel" )->setSubject ( "Reporte Excel" )->setDescription ( "Archivo generado desde SIMONPRO" )->setKeywords ( "SIMONPRO Reportes" )->setCategory ( "Reportes" );
	$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial');
	$objPHPExcel->getDefaultStyle()->getFont()->setSize(8); 
	
//-------------
		$contador_res_inter = 1;
		$dbx = new MySql ( );
		$dby = new MySql ( );
		
		$data_ni1_temp = array ();

		
		$pos_Header++;
		
		setBordesTemp($objPHPExcel,"Proyecto",$pos_ascii,$pos_Header,2,TRUE,"a7a7a7a7",0);
			$pos_ascii++;
		
		if ($dbx->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=$pro_cod" )) {
			$ni1_cod = $dbx->field ( 'pro_nom' );
			setBordesTemp($objPHPExcel,html_entity_decode($dbx->field ( 'pro_nom' )),$pos_ascii,$pos_Header,2,TRUE,"a7a7a7a7",7);
			$pos_ascii++;
			$pos_Header++;
		}
		
		$queryActividad="SELECT e.eve_cod,e.eve_nom,eve_lug,eve_fei,eve_fef
						 FROM evento e
						 WHERE e.eve_pro_cod=$pro_cod AND eve_evt_cod=$tipo_evento
						 ORDER BY e.eve_nom";
		$actividades=array();
		$evento=array();
		$str_evento="0";
		if($dbx->query($queryActividad))
		{
			$i=1;
			while($dbx->get())
			{
				$evento[$dbx->field("eve_cod")]=array(
					"eve_cod"=>$dbx->field("eve_cod"),
					"eve_num"=>$i,
					"eve_nom"=>html_entity_decode($dbx->field("eve_nom")."(".$dbx->field("eve_lug").") ".$dbx->field("eve_fei")."/".$dbx->field("eve_fef"))
					);
				$inverso[$dbx->field("eve_cod")]=$i;
				$i++;
				$str_evento.=",".$dbx->field("eve_cod");
			}
		}
		$query2="SELECT distinct b.ben_cod,b.ben_doc,
					getDepartamento(pc.pco_dep_cod)as departamento, 
					getMinicipio(pc.pco_mun_cod)as municipio , 
					getComunidad(pc.pco_com_cod)as comunidad,
					CONCAT_WS(' ',ben_app,ben_apm,ben_nom) as nombre
				FROM beneficiario b,proyecto_beneficiario pb, proyecto_comunidad pc
				WHERE 
					pb.pbe_ben_cod=b.ben_cod  
					AND pb.pbe_pco_cod=pc.pco_cod 
					AND pb.pbe_pro_cod=$pro_cod 
					AND pb.pbe_eve_cod in ($str_evento)
				ORDER BY ben_app,ben_apm,ben_nom";
		$datos = array ();
		$i=0;
		$pos_Header++;
		if ($dbx->query ( $query2 )) {
			while ( $dbx->get () ) {
				$pos_ascii=1;
				if ($i==0){
					setBold($objPHPExcel,"N.",$pos_ascii,$pos_Header,false,false,false);
					$pos_ascii++;;
					setBold($objPHPExcel,"Departamento",$pos_ascii,$pos_Header,false,false,false);
					$pos_ascii++;;
					setBold($objPHPExcel,"Municipio",$pos_ascii,$pos_Header,false,false,false);
					$pos_ascii++;;
					setBold($objPHPExcel,"Comunidad",$pos_ascii,$pos_Header,false,false,false);
					$pos_ascii++;;
					setBold($objPHPExcel,"Beneficiario",$pos_ascii,$pos_Header,false,false,false);
					$pos_ascii++;;
					foreach ($evento as $key=>$e){
						setBold($objPHPExcel,"E".$e["eve_num"],$pos_ascii,$pos_Header,false,false,false);
						$pos_ascii++;;
					}
					$i++;
					$pos_ascii=1;
					$pos_Header++;					
				}
				setBold($objPHPExcel,$i,$pos_ascii,$pos_Header,false,false,false);
				$pos_ascii++;;
				setBold($objPHPExcel,$dbx->field('departamento'),$pos_ascii,$pos_Header,false,false,false);
				$pos_ascii++;;
				setBold($objPHPExcel,$dbx->field('municipio'),$pos_ascii,$pos_Header,false,false,false);
				$pos_ascii++;;
				setBold($objPHPExcel,$dbx->field('comunidad'),$pos_ascii,$pos_Header,false,false,false);
				$pos_ascii++;;
				setBold($objPHPExcel,$dbx->field('nombre'),$pos_ascii,$pos_Header,false,false,false);
				$pos_ascii++;;
				$queryActividad="SELECT pbe_eve_cod 
									FROM proyecto_beneficiario pb 
									WHERE pbe_pro_cod=$pro_cod 
									AND pbe_ben_cod=".$dbx->field("ben_cod"). " AND pb.pbe_eve_cod in ($str_evento)";
				if($dby->query($queryActividad))
				{
					while($dby->get())
					{
						setBold($objPHPExcel,1,$pos_ascii-1+$inverso[$dby->field('pbe_eve_cod')],$pos_Header,false,false,false);
						$pos_ascii++;;
					}
				}
				$i++;
				$pos_Header++;
			}
		}
		/*echo "<pre>";
		print_r($datos);
		echo "</pre>";*/
		$pos_ascii=61;
		$pos_Header++;
		foreach ($evento as $e){
			setBold($objPHPExcel,"E".$e['eve_num'].":".$e['eve_nom'],$pos_ascii,$pos_Header,false,false,false);
			$pos_Header++;
		}
//-----------
	
	
	
	
			
	$objPHPExcel->getActiveSheet ()->setTitle ( 'ReporteSIMON22' );
	$objPHPExcel->setActiveSheetIndex ( 0 );
	header ( 'Content-Type: application/vnd.ms-excel' );
	header ( 'Content-Disposition: attachment;filename="reporte_proyecto_evento_beneficiario.xls"' );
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
					setBold($objPHPExcel,$data[$index][$index_col],$pos_ascii_temp,$pos_Header,$isBold,TRUE,false);
				else setBold($objPHPExcel,$data[$index][$index_col],$pos_ascii_temp,$pos_Header,$isBold,false,false);
				$pos_ascii_temp++;
			}
			if($esPrimero)
				$esPrimero=FALSE;
			$pos_Header++;
		}
		return $pos_Header;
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
function setBold($objPHPExcel,$texto,$x,$y,$isBold=FALSE,$isFill=FALSE,$iswrap=true)
{
	$objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($x,$y)->getAlignment()->setWrapText($iswrap);
	$objPHPExcel->getActiveSheet()->getStyle($x,$y)->applyFromArray(stylo($isBold,$isFill));
	$objPHPExcel->getActiveSheet ()->setCellValueByColumnAndRow($x,$y, utf8_encode($texto) );
}
function setBordesTemp($objPHPExcel,$texto,$pos_ascii,$pos_Header,$tipo_borde=1,$fill=FALSE,$color_fill='a7a7a7a7',$merge=0)
{
	$celda=chr ( $pos_ascii+64 ) . $pos_Header;
	/*if($merge>0)
	{
		$objPHPExcel->getActiveSheet()->mergeCells(chr ( $pos_ascii +64) . $pos_Header.":".chr ( $pos_ascii+64+$merge) . $pos_Header);
	}*/
	$objPHPExcel->getActiveSheet()->getStyle($celda)->getAlignment()->setWrapText(true);
	$objPHPExcel->getActiveSheet ()->setCellValueByColumnAndRow ($pos_ascii,$pos_Header , utf8_encode($texto) );
	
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
