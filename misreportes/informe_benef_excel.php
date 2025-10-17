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


$pro_cod = $_GET ['pc'];
if (isset ( $_GET ['uc'] ))
	$usu_cod = $_GET ['uc'];
else $usu_cod=-1;
if (isset ( $_GET ['ec'] ))
	$eve_cod = $_GET ['ec'];
else $eve_cod=-1;
if (isset ( $_GET ['cc'] ))
	$com_cod = $_GET ['cc'];
else $com_cod=-1;


	$objPHPExcel = new PHPExcel ( );
	$pos_Header=1;
	$pos_ascii = 1;
	$objPHPExcel->getProperties ()->setCreator ( "FDTA-Valles" )->setLastModifiedBy ( "FDTA-Valles" )->setTitle ( "Reporte Excel" )->setSubject ( "Reporte Excel" )->setDescription ( "Archivo generado desde SIMONPRO" )->setKeywords ( "SIMONPRO Reportes" )->setCategory ( "Reportes" );
	$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial');
	$objPHPExcel->getDefaultStyle()->getFont()->setSize(8); 
	

//////ggg
				$dbx = new MySQL ( );
				$pro_nom = $dbx->getval ( "pro_nom", "SELECT pro_nom FROM proyecto WHERE  pro_cod=$pro_cod" );
				$pro_nom =  $pro_nom ;
				setBold($objPHPExcel,"Proyecto:",0,$pos_Header,false,false,false);
				setBold($objPHPExcel,$pro_nom,1,$pos_Header,false,false,false);
				$pos_Header++;					
				$pos_Header++;					

				
				$dbx = new MySQL ( );
				$dbr = new MySQL ( );
				$num_ben_gral=0;
				$num_ben_gral_hom=0;
				$num_ben_gral_muj=0;
				
				$str_com="";
				if (isset($_GET["cc"])&&$_GET["cc"]!=0){
					$str_com=' AND pb.pbe_pco_cod='.$_GET["cc"];
				}
				$tt=1;
				if (isset($_GET["tt"])){
					$tt=$_GET["tt"];
				}				
				if($dbr->query("
					SELECT pb.pbe_cod,CONCAT(b.ben_nom,' ',validarTexto(b.ben_app),' ',validarTexto(b.ben_apm ) ) AS nombre,b.ben_sex,b.ben_sex as Sexo ,ben_tel,ben_cargo,bt.bet_nom ben_tipo,
					getDepartamento(pc.pco_dep_cod)as departamento,getMinicipio(pc.pco_mun_cod)as municipio, getComunidad(pc.pco_com_cod)as comunidad
					FROM proyecto_beneficiario pb,proyecto_comunidad pc,beneficiario b,beneficiario_tipo bt
					WHERE pb.pbe_pco_cod=pc.pco_cod 
					$str_com
					AND pb.pbe_pro_cod=$pro_cod
					AND pb.pbe_ben_cod=b.ben_cod 
					AND b.ben_bet_cod=bt.bet_cod
					ORDER BY pc.pco_com_cod,b.ben_nom,b.ben_app,b.ben_apm")){
							$k=1;
							$num_ben_hom=0;
							$num_ben_muj=0;
							$i=0;
							while ($dbr->get()){
								if ($i==0){
									setBold($objPHPExcel,"N.",0,$pos_Header,false,false,false);
									setBold($objPHPExcel,"Departamento",1,$pos_Header,false,false,false);
									setBold($objPHPExcel,"Municipio",2,$pos_Header,false,false,false);
									setBold($objPHPExcel,"Comunidad",3,$pos_Header,false,false,false);
									setBold($objPHPExcel,"Beneficiario",4,$pos_Header,false,false,false);
									setBold($objPHPExcel,"Sexo",5,$pos_Header,false,false,false);
									setBold($objPHPExcel,"C.I.",6,$pos_Header,false,false,false);
									setBold($objPHPExcel,"Teléfono",7,$pos_Header,false,false,false);
									setBold($objPHPExcel,"Cargo",8,$pos_Header,false,false,false);
									setBold($objPHPExcel,"Tipo",9,$pos_Header,false,false,false);
									$i++;
									$pos_Header++;					
								}

								$pbe_cod=$dbr->field("pbe_cod");
								$nombreBen=$dbr->field("nombre");
								$sexoBen=($dbr->field("Sexo")?"M":"F");
								if($sexoBen=="M"){
									$num_ben_gral_hom++;
									$num_ben_hom++;
									
								}
								else if($sexoBen=="F"){
									$num_ben_gral_muj++;
									$num_ben_muj++;
								}
								$ciBen=$dbr->field("ben_doc");
								$pacs_contador="";
								if ($tt==1){
									setBold($objPHPExcel,($k),0,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("departamento"),1,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("municipio"),2,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("comunidad"),3,$pos_Header,false,false,false);
									setBold($objPHPExcel,$nombreBen,4,$pos_Header,false,false,false);
									setBold($objPHPExcel,$sexoBen,5,$pos_Header,false,false,false);
									setBold($objPHPExcel,$ciBen,6,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("ben_tel"),7,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("ben_cargo"),8,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("ben_tipo"),9,$pos_Header,false,false,false);
									$pos_Header++;					
								}
								else if ($tt==2){
									setBold($objPHPExcel,$i,0,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("departamento"),1,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("municipio"),2,$pos_Header,false,false,false);
									setBold($objPHPExcel,$nombreBen,3,$pos_Header,false,false,false);
									setBold($objPHPExcel,$sexoBen,4,$pos_Header,false,false,false);
									setBold($objPHPExcel,$ciBen,5,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("ben_tel"),6,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("ben_cargo"),7,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("ben_tipo"),8,$pos_Header,false,false,false);
									$pos_Header++;					
								}
								else if ($tt==3){
									setBold($objPHPExcel,$i,0,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("departamento"),1,$pos_Header,false,false,false);
									setBold($objPHPExcel,$nombreBen,2,$pos_Header,false,false,false);
									setBold($objPHPExcel,$sexoBen,3,$pos_Header,false,false,false);
									setBold($objPHPExcel,$ciBen,4,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("ben_tel"),5,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("ben_cargo"),6,$pos_Header,false,false,false);
									setBold($objPHPExcel,$dbr->field("ben_tipo"),7,$pos_Header,false,false,false);
									$pos_Header++;					
								}
								$k++;			
							}
							setBold($objPHPExcel,"TOTAL",0,$pos_Header,false,false,false);
							setBold($objPHPExcel,($k-1),1,$pos_Header,false,false,false);
							setBold($objPHPExcel,"Hombres",2,$pos_Header,false,false,false);
							setBold($objPHPExcel,$num_ben_hom,3,$pos_Header,false,false,false);
							setBold($objPHPExcel,"Mujeres",4,$pos_Header,false,false,false);
							setBold($objPHPExcel,$num_ben_muj,5,$pos_Header,false,false,false);
							$pos_Header++;					
							$cont_tmp=0;
						}				
							
						
						$dbx->close ();
						$dbr->close ();		
//////ggg

	$objPHPExcel->getActiveSheet ()->setTitle ( 'Benef-evento' );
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
	//$objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($x,$y)->getAlignment()->setWrapText($iswrap);
	//$objPHPExcel->getActiveSheet()->getStyle($x,$y)->applyFromArray(stylo($isBold,$isFill));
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
