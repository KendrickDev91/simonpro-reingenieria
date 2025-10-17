<?php
error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('html_errors', false);
//error_reporting ( 0 );
//session_start ();
$sizeMemoryLimit=1024;
$sizeExecutionTime=6000;//15 min
ini_set("memory_limit",$sizeMemoryLimit."M");
ini_set("execution_time",$sizeExecutionTime);

include '../lib/mysql/mysql.php';
include '../modules/Informes.php';
include 'InformeBeneficiarios.php';
include 'funciones.comunes.pdf.php';
include '../lib/PHPRtfLite.php';
include '../lib/php2pdf/class.ezpdf.php';
include 'DatosPDFComun.php';
include '../includes/php_functions.inc.php';
include '../lib/clsWorkDays.php';


require_once '../lib/excel/excel.php';
require_once '../lib/excel/excel-ext.php';
require_once '../lib/excel/PHPExcel.php';



$pro_cod = $_GET ['pc'];
if (isset ( $_GET ['hc'] ))
	$hit_cod = $_GET ['hc'];
if (isset ( $_GET ['nh'] ))
	$numero_hito = $_GET ['nh'];
if (isset ( $_GET ['nhv'] ))
	$numeroHitoVersion = $_GET ['nhv'];
if (isset ( $_GET ['uc'] ))
	$usu_cod = $_GET ['uc'];
else $usu_cod=-1;
if (isset ( $_GET ['hnpa'] ))
	$hito_npago = $_GET ['hnpa'];
else $hito_npago="0";
$informe = new Informes ($usu_cod);
if (isset ( $_GET ['v'] )) {
	echo "todo ok";

} else {
	$nombreUsuario=$informe->getNombreUsuario($usu_cod);
	$informe_beneficiario = new InformeBeneficiarios ( $pro_cod ,$nombreUsuario);
	if (isset ( $_GET ['d'] )) {
		switch ($_GET ['d']) {
			case "1" :
				$informe->getDocumentoUnoDownload_v03 ( $pro_cod ,$usu_cod);
				break;
			case "2" :
				$informe->generarSegundoInforme ( $pro_cod ,$usu_cod);
				break;
			case "3" :
				
				if(isset($_GET["formato"]))
				{
					if($_GET["formato"]=="pdf")
						$informe_beneficiario->generarInformeGeneral ( $pro_cod );
					if($_GET["formato"]=="excel")
					{
						header("Location: reportesExcel.php?pc=$pro_cod &uc=$usu_cod&n=1");
						exit;
					}
				}
				else echo "Existen problemas al generar el reporte por favor comuniquese con el administrador del sistema.";
				break;
			case "4" :
				if (! isset ( $hit_cod ) || ! isset ( $numero_hito ))
					echo "Lo sentimos pero no pudo obtener datos del hito que selecciono.<br>";
				else
					$informe->generarInforme_1HITO ( $pro_cod, $hit_cod, $numero_hito ,$usu_cod ,$hito_npago);
				break;
			case "5" :
				if($_GET["tipo"]=="pdf")
					$informe->generarInforme_2HITO ( $pro_cod ,$usu_cod);
				if($_GET["tipo"]=="excel")
				{
					header("Location: reportesExcel.php?pc=$pro_cod&uc=$usu_cod&n=2");
					exit;
				}
						
				break;
			case "6" :
				if($numeroHitoVersion==0)
					$informe->generarInforme_2HITO ( $pro_cod,$usu_cod );
				else $informe->generarSegundoInformeHistorial ( $pro_cod, $numeroHitoVersion ,$usu_cod);
				break;
			case "7" :
				if(isset($_GET["tf"]))
				{
					$tipoFinanciamiento=$_GET["tf"];
					switch ($tipoFinanciamiento)
					{
						case 0:$informe->informeAportesProyecto( $pro_cod,$usu_cod );
						break;
						case 1:$informe->informeFinanciadoresProyecto ( $pro_cod,$usu_cod );
						break;
						default: echo "Operaci&oacute;n desconocida.";
					}
				}
				else echo "Operaci&oacute;n invalida.";
				break;
			default :
				break;
		}
	} else
		echo "Operacion no valida.";
}

?>