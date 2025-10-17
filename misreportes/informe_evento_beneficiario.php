<?php
function setBold($objPHPExcel,$texto,$x,$y,$isBold=FALSE,$isFill=FALSE,$iswrap=true)
{
	//$objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($x,$y)->getAlignment()->setWrapText($iswrap);
	//$objPHPExcel->getActiveSheet()->getStyle($x,$y)->applyFromArray(stylo($isBold,$isFill));
	$objPHPExcel->getActiveSheet ()->setCellValueByColumnAndRow($x,$y, utf8_encode($texto) );
	//echo utf8_encode($texto) ." ";
}
	function getNombreUsuario($usu_cod)
	{
		$dbx = new MySQL ( );
		$nombre_usu = $dbx->getval ( "nombre", "SELECT GROUP_CONCAT(u.usu_nom,' ',validarTexto(u.usu_app),' ',validarTexto(u.usu_apm ))as nombre FROM seg_usuarios u WHERE  u.usu_cod=$usu_cod" );
		if(!isset($nombre_usu))
			$nombre_usu="";
		else $nombre_usu = "<b>Usuario:</b>".char_normalize_inversa ( $nombre_usu );
		return $nombre_usu;
	}

error_reporting(0);
ini_set('display_errors', false);
ini_set('html_errors', false);
//error_reporting ( 0 );
//session_start ();
$sizeMemoryLimit=1024;
$sizeExecutionTime=6000;//15 min
ini_set("memory_limit",$sizeMemoryLimit."M");
ini_set("execution_time",$sizeExecutionTime);
include '../lib/mysql/mysql.php';
include '../includes/php_functions.inc.php';
include 'InformeBeneficiarios.php';
include 'funciones.comunes.pdf.php';
include '../lib/PHPRtfLite.php';
include '../lib/php2pdf/class.ezpdf.php';
include 'DatosPDFComun.php';
include '../lib/clsWorkDays.php';


require_once '../lib/excel/excel.php';
require_once '../lib/excel/excel-ext.php';
require_once '../lib/excel/PHPExcel.php';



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

if (isset ( $_GET ['v'] )) {
	echo "todo ok";
} 
else {
	if(isset($_GET["formato"])){
		if($_GET["formato"]=="pdf"){
			if (isset($_GET["ev"])){ //por eventooo
				$pdf = new Cezpdf ( 'a4' );
				$pdf->selectFont ( '../lib/php2pdf/fonts/Times-Roman.afm' );
				$opt_comun = array ('titleFontSize' => 8, 'fontSize' => 10, 'showHeadings' => 1, 'shaded' => 1, 'shadeCol' => array (0.9, 0.9, 0.9 ), 'showLines' => 1, 'xOrientation' => 'center', 'width' => 500, array ("Nro." => array ('width' => 60 ) ) );
				$pdf->ezSetMargins ( 70, 70, 15, 15 );
				$dbx = new MySQL ( );
				$pro_nom = $dbx->getval ( "pro_nom", "SELECT pro_nom FROM proyecto WHERE  pro_cod=$pro_cod" );
				$pro_nom = $pro_nom ;
				$usuarioNombre = getNombreUsuario($usu_cod);
				$datos_pdf = new DatosPDFComun ( );
				$datos_pdf->setPieDePagina ($pdf, $pro_nom ,$usuarioNombre);
						
				$dbx = new MySQL ( );
				$dbr = new MySQL ( );
				$num_ben_gral=0;
				$num_ben_gral_hom=0;
				$num_ben_gral_muj=0;
				
				$pdf->ezText ( "",10);
				$i=1;
				$str_evento="";
				if (isset($_GET["ec"])){
					$str_evento=' AND eve_cod='.$_GET["ec"];
				}
				if ($dbx->query ( "SELECT eve_cod,eve_nom,eve_lug,eve_fei,eve_fef,eve_dis FROM evento
						WHERE eve_pro_cod=$pro_cod $str_evento ORDER BY eve_nom limit 50" )) {
					while ( $dbx->get () ) {
						$eve_cod = $dbx->field ( 'eve_cod' );
						/*$pdf->setColor(0.7,0.7,0.7);
						$pdf->filledRectangle(45,$pdf->y,500,15);
						$pdf->setColor(0,0,0);
						$pdf->ezSetY($pdf->y+15);*/
						$pdf->ezText (html_entity_decode($dbx->field ( 'eve_nom' )), 12 );
						$pdf->ezText ("Comunidad:".html_entity_decode($dbx->field("eve_lug")),8);
						$pdf->ezText ("Disertante:".html_entity_decode($dbx->field("eve_dis")),8);
						$pdf->ezText ("Inicio:".$dbx->field("eve_fei")." Fin:".$dbx->field("eve_fef"),8);
						$i++;
						$arregloComunidades=array();
						$hayBeneficariarios=FALSE;
						$datosBeneFiciarios=array();
						if($dbr->query("
							SELECT pb.pbe_cod,CONCAT(b.ben_nom,' ',validarTexto(b.ben_app),' ',validarTexto(b.ben_apm ) ) AS nombre,b.ben_sex,b.ben_sex as Sexo ,ben_tel,ben_cargo,bt.bet_nom ben_tipo,
							getMinicipio(pc.pco_mun_cod)as municipio, getComunidad(pc.pco_com_cod)as comunidad
							FROM proyecto_beneficiario pb,proyecto_comunidad pc,beneficiario b,beneficiario_tipo bt
							WHERE pb.pbe_pco_cod=pc.pco_cod 
							AND pb.pbe_eve_cod=$eve_cod 
							AND pb.pbe_ben_cod=b.ben_cod 
							AND b.ben_bet_cod=bt.bet_cod
							ORDER BY pc.pco_com_cod,b.ben_nom,b.ben_app,b.ben_apm")){
							$k=1;
							$num_ben_hom=0;
							$num_ben_muj=0;
							while ($dbr->get())
							{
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
								$datosBeneFiciarios[]=array(
											"Municipio"=>$k.". ".$dbr->field("municipio"),
											"Comunidad"=>$dbr->field("comunidad"),
											"Beneficiario"=>$nombreBen,
											"Sexo"=>$sexoBen,
											"C.I."=>$ciBen,
											"Teléfono"=>$dbr->field("ben_tel"),
											"Cargo"=>$dbr->field("ben_cargo"),
											"Tipo"=>$dbr->field("ben_tipo")
											);
								$k++;			
							}
							$datosBeneFiciarios[]=array(
										"Municipio"=>"TOTAL:".($k-1),
										"Comunidad"=>"Hombres:".$num_ben_hom,
										"Beneficiario"=>"Mujeres=".$num_ben_muj,
										"Sexo"=>"",
										"C.I."=>"",
										"Teléfono"=>"",
										"Cargo"=>"",
										"Tipo"=>""
										);													
							if(count($datosBeneFiciarios)>0)
								$hayBeneficariarios=TRUE;
						}
						if($hayBeneficariarios)
						{
							$arregloComunidades[]=array("COM"=>"Total" ,"DATA"=>$datosBeneFiciarios);
						}
							
				
						if(count($arregloComunidades)>0){
							//$pdf->ezText ( "      " . char_normalize_inversa($municipio), 8);
							foreach ($arregloComunidades as $index_c=>$valor_c)
							{
								$col_opt_ben = array (
								'Beneficiario' => array ('justification' => 'left', 'width' => 130 ), 
								'Sexo' => array ('justification' => 'center', 'width' => 25 ), 
								'C.I.' => array ('justification' => 'center', 'width' => 30 ),
								'Teléfono' => array ('justification' => 'center', 'width' => 50 ),
								'Cargo' => array ('justification' => 'left', 'width' => 60 ),
								'Tipo' => array ('justification' => 'center', 'width' => 50 ),
								'Municipio' => array ('justification' => 'left', 'width' => 100 ),
								'Comunidad' => array ('justification' => 'left', 'width' => 100 )
								);
								/*$numBen="";
								if(is_array($valor_c["DATA"]))
								{
									$numBen=count($valor_c["DATA"])." usuarios.";
									$num_ben_gral+=$numBen;
								}
*/
								$opt_ben = array ("showHeadings" => 1, 'shaded' => 1, 'fontSize' => 7, 'width' => 300, 'cols' => $col_opt_ben );
								$pdf->ezText ( "\n",5);
								//$pdf->ezText ( "\n<u>" . char_normalize_inversa($valor_c["COM"]) . "</u>: $numBen"."\n", 10 );
								$tablaBeneficiarios=$valor_c["DATA"];
								$pdf->ezTable($tablaBeneficiarios,'', '', $opt_ben);
							//	if(isset($tablaBeneficiarios))
									//$pdf->exText("Nro. de beneficiarios:",8);
							}
						}
						$pdf->ezText ( "\n",7);
					}
					$num_ben_gral=$num_ben_gral_hom+$num_ben_gral_muj;
					$pdf->ezText ( "\n Total de usuarios:$num_ben_gral   Total hombres:$num_ben_gral_hom    Total mujeres:$num_ben_gral_muj"."\n", 10 );
				}
				$dbx->close ();
				$dbr->close ();				
				$pdf->ezStream ();
			}
			else{
				$pdf = new Cezpdf ( 'a4' );
				$pdf->selectFont ( '../lib/php2pdf/fonts/Times-Roman.afm' );
				$opt_comun = array ('titleFontSize' => 8, 'fontSize' => 10, 'showHeadings' => 1, 'shaded' => 1, 'shadeCol' => array (0.9, 0.9, 0.9 ), 'showLines' => 1, 'xOrientation' => 'center', 'width' => 500, array ("Nro." => array ('width' => 60 ) ) );
				$pdf->ezSetMargins ( 70, 70, 50, 50 );
				$dbx = new MySQL ( );
				$pro_nom = $dbx->getval ( "pro_nom", "SELECT pro_nom FROM proyecto WHERE  pro_cod=$pro_cod" );
				$pro_nom = char_normalize_inversa ( $pro_nom );
				$usuarioNombre = getNombreUsuario($usu_cod);
				$datos_pdf = new DatosPDFComun ( );
				$datos_pdf->setPieDePagina ($pdf, $pro_nom ,$usuarioNombre);
						
				$dbx = new MySQL ( );
				$dbr = new MySQL ( );
				$num_ben_gral=0;
				$num_ben_gral_hom=0;
				$num_ben_gral_muj=0;
				$i++;
				$arregloComunidades=array();
				$hayBeneficariarios=FALSE;
				$datosBeneFiciarios=array();
				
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
					while ($dbr->get())
					{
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
						if ($tt==1)
						$datosBeneFiciarios[]=array(
									"Departamento"=>$k.". ".$dbr->field("departamento"),
									"Municipio"=>$dbr->field("municipio"),
									"Comunidad"=>$dbr->field("comunidad"),
									"Beneficiario"=>$nombreBen,
									"Sexo"=>$sexoBen,
									"C.I."=>$ciBen,
									"Teléfono"=>$dbr->field("ben_tel"),
									"Cargo"=>$dbr->field("ben_cargo"),
									"Tipo"=>$dbr->field("ben_tipo")
									);
						else if ($tt==2)
						$datosBeneFiciarios[]=array(
									"Departamento"=>$k.". ".$dbr->field("departamento"),
									"Municipio"=>$dbr->field("municipio"),
									"Beneficiario"=>$nombreBen,
									"Sexo"=>$sexoBen,
									"C.I."=>$ciBen,
									"Teléfono"=>$dbr->field("ben_tel"),
									"Cargo"=>$dbr->field("ben_cargo"),
									"Tipo"=>$dbr->field("ben_tipo")
									);
						else if ($tt==3)
						$datosBeneFiciarios[]=array(
									"Departamento"=>$k.". ".$dbr->field("departamento"),
									"Beneficiario"=>$nombreBen,
									"Sexo"=>$sexoBen,
									"C.I."=>$ciBen,
									"Teléfono"=>$dbr->field("ben_tel"),
									"Cargo"=>$dbr->field("ben_cargo"),
									"Tipo"=>$dbr->field("ben_tipo")
									);
						$k++;			
					}
					$datosBeneFiciarios[]=array(
								"Departamento"=>"",
								"Beneficiario"=>"TOTAL:".($k-1).", Hombres:".$num_ben_hom.", Mujeres=".$num_ben_muj,
								"Sexo"=>"",
								"C.I."=>"",
								"Teléfono"=>"",
								"Cargo"=>"",
								"Tipo"=>""
								);													
					if(count($datosBeneFiciarios)>0)
						$hayBeneficariarios=TRUE;
				}
				if($hayBeneficariarios){
					$arregloComunidades[]=array("COM"=>"Total" ,"DATA"=>$datosBeneFiciarios);
				}
				if(count($arregloComunidades)>0){
					//$pdf->ezText ( "      " . char_normalize_inversa($municipio), 8);
					foreach ($arregloComunidades as $index_c=>$valor_c)
					{
						$tam=100;
						if ($tt==2) $tam=180;
						else if ($tt==3) $tam=260;
						$col_opt_ben = array (
						'Beneficiario' => array ('justification' => 'left', 'width' => $tam ), 
						'Sexo' => array ('justification' => 'center', 'width' => 25 ), 
						'C.I.' => array ('justification' => 'center', 'width' => 30 ),
						'Teléfono' => array ('justification' => 'center', 'width' => 50 ),
						'Cargo' => array ('justification' => 'center', 'width' => 50 ),
						'Tipo' => array ('justification' => 'center', 'width' => 50 ),
						'Departamento' => array ('justification' => 'left', 'width' => 60 ),
						'Municipio' => array ('justification' => 'left', 'width' => 80 ),
						'Comunidad' => array ('justification' => 'left', 'width' => 80 )
						);
						$numBen="";
						if(is_array($valor_c["DATA"]))
						{
							$numBen=count($valor_c["DATA"])." usuarios.";
							$num_ben_gral+=$numBen;
						}

						$opt_ben = array ("showHeadings" => 1, 'shaded' => 1, 'fontSize' => 7, 'width' => 300, 'cols' => $col_opt_ben );
						$pdf->ezText ( "\n",5);
						//$pdf->ezText ( "\n<u>" . char_normalize_inversa($valor_c["COM"]) . "</u>: $numBen"."\n", 10 );
						$tablaBeneficiarios=$valor_c["DATA"];
						$pdf->ezTable($tablaBeneficiarios,'', '', $opt_ben);
					//	if(isset($tablaBeneficiarios))
							//$pdf->exText("Nro. de beneficiarios:",8);
					}
				}
				$pdf->ezText ( "\n",7);
				$num_ben_gral=$num_ben_gral_hom+$num_ben_gral_muj;
				$pdf->ezText ( "\n Total de usuarios:$num_ben_gral   Total hombres:$num_ben_gral_hom    Total mujeres:$num_ben_gral_muj"."\n", 10 );
				$cont_tmp=0;
				/*foreach ($pacs_contador as $index=>$valor){
					$cont_tmp++;
					$pdf->ezText ( "\n Act$cont_tmp : $valor usuarios.\n", 10 );
					
				}*/
				
			
				$dbx->close ();
				$dbr->close ();				
				$pdf->ezStream ();
			}
		}
		else if($_GET["formato"]=="excel"){


		}
	}
	else echo "Existen problemas al generar el reporte por favor comuniquese con el administrador del sistema.";
}

?>
