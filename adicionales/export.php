<?php
/*error_reporting ( E_ALL );
ini_set ( 'display_errors', true );
ini_set ( 'html_errors', false );*/
error_reporting ( 0 );

session_start ();

include_once '../includes/php_functions.inc.php';
include_once '../lib/mysql/mysql.php';
include_once 'funciones.simon.report.php';
include_once 'TypeTotalTableReport.php';


$queryShow=isset($_SESSION['qr'])?$_SESSION['qr']:NULL;
$numSQL=isset($_GET['n'])?$_GET['n']:NULL;
$nameUser=isset($_GET['u'])?$_GET['u']:NULL;
$tipoImpresion=isset($_GET['ti'])?$_GET['ti']:NULL;
if (isset ( $queryShow ) && isset ( $numSQL ) && isset ( $nameUser ) && isset ( $tipoImpresion) ) {
	$queryShow = decode64Level ( $queryShow, 9 );
	$numSQL = decode64Level ( $numSQL, 3 );
	$nameUser = decode64Level( $nameUser , 2 );
	$dbx = new MySQL ( );
	
	$titleDocument="";
	$query="";
	$filtros=array();
	$titulos=array();
	$nameColumns=array();
	$visibilidad=array();
	$subConsultas=array();
	$mascaras=array();
	$funciones=array();
	$agrupaciones=array();
	
	$queryGral=" SELECT c.cre_tit,c.cre_sql,col.cor_tip,col.cor_tit,col.cor_nom,col.cor_vis,
	col.cor_vib,col.cor_sql,col.cor_fun,col.cor_sco,col.cor_gru   
	FROM cabecera_reportes c,columnas_reporte col 
	WHERE c.cre_cod=$numSQL AND c.cre_cod=col.cor_cre_cod ORDER BY col.cor_ord";
	
	$queryAgrupaciones="SELECT tcr_tip FROM tipocontenidocolumnas tc WHERE tcr_cre_cod=$numSQL";
	
	
	if($dbx->query($queryGral))
	{
		while ($dbx->get())
		{
			if($query=="")
			{
				$titleDocument=$dbx->field("cre_tit");
				$query=$dbx->field("cre_sql");
				$query=isset($query)?strtolower($query):"";
			}
			if (preg_match ( "/especial_/i", $dbx->field("cor_tip") )) 
			{
				$queryShow=VerificarEspecialesEnSQL($queryShow);
				
				
			}
			else
			{
				$filtros[]=$dbx->field("cor_tip");
				$titulos[]=$dbx->field("cor_tit");
				$nameColumns[]=$dbx->field("cor_nom");
				$visibilidad[]=$dbx->field("cor_vis");
				$subConsultas[]=$dbx->field("cor_sql");
				$mascaras[]=identificarMascara($dbx->field("cor_sco"));
				$funciones[]=$dbx->field("cor_fun");
				$agrupaciones[]=$dbx->field("cor_gru");
			}
		}
		$queryShow=cambiarTokensANulls($queryShow);
	}

	//echo $queryShow;
	
	$matrixPrint = getMatrixReport ($queryShow, $filtros,$nameColumns,$visibilidad,$subConsultas,$mascaras,$funciones);
	switch ($tipoImpresion)
	{
		case "html":printHTML ($titulos, $matrixPrint, $nameUser, $titleDocument ,$numSQL,$visibilidad,$agrupaciones,$nameColumns);
		break;
		case "pdf":printPDF ($titulos, $matrixPrint, $nameUser, $titleDocument ,$numSQL,$visibilidad,$agrupaciones,$nameColumns);
		break;
		default:showErrorMSG ();
		break;
	
	}
	
	

} else showErrorMSG ();

function showErrorMSG($msg=NULL)
{
	if(!isset($msg))
		$msg="Sucedio algo inesperado , por favor comuniquese con el administrador del sistema o intentelo mas tarde.";
	echo $msg;
}

function getHeaderHtml($titulo)
{
	$css="";
	//$css.="<link rel='stylesheet' type='text/css' href='css/csstg.css'/>\n";
	$css.="<link rel='stylesheet' type='text/css' href='css/mytables.css'/>";
	$my_return="";
	$my_return.="<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">\n";
	$my_return.="<html xmlns=\"http://www.w3.org/1999/xhtml\">\n";
	$my_return.="<head>\n";
	$my_return.="<meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\" />\n";
	$my_return.="<title>$titulo</title>\n";
	$my_return.=$css;
	$my_return.="</head>\n";
	return $my_return;
}
function getContenidoHTML($titulos,$data,$visibilidad,$agrupaciones,$nameColumns)
{
	$my_return="";

	$agrupacionesEncontradas=getMatrizAgrupacionesEncontradas($agrupaciones,$nameColumns);
	$my_return .= "<table width='100%' border='1' cellspacing='0' cellpadding='0' class='collapse' >\n";
	
	$contOdd=1;
	$my_return .= "<thead><tr>\n";
	$my_return .= "<th>Nro.</th>\n";
	foreach ( $titulos as $index => $valor )
	{
		if($visibilidad[$index] && !$agrupaciones[$index])
			$my_return .= "<th>".$titulos[$index]."</th>\n";
	}
	$my_return .= "</tr></thead>\n";
	$my_return .= "<tbody>\n";
	
	foreach ( $data as $index => $valor ) {
		
		if(is_integer($index))
		{	
			$class="";
			if($contOdd%2==0)
				$class=" class='odd' ";
			
			$filaTemp="";
			
			foreach ( $valor as $subIndex => $subValor ) {
				if(!isset($agrupacionesEncontradas[$subIndex]))
				{
					$filaTemp .= "<td>". $subValor . "</td>\n";
					
				}
				
				
			}
			foreach ($agrupacionesEncontradas as $indexAgru=>$valorAgru)
			{	
				$respuesta=controlTitulosSeparadores($data[$index][$indexAgru],($index>0)?$data[$index-1][$indexAgru]:NULL,$agrupacionesEncontradas,$valor);
				if($respuesta["ESSALTO"])
				{
					$my_return .= $respuesta["DATOS"];
				}
				
			}
			$my_return .= "<tr $class>\n";
			$my_return .= $filaTemp;
			$my_return .= "</tr>\n";
			$contOdd++;
		}
	}
	if(isset($data['foot']))
	{
		$my_return.=getFootTableExport($data['foot'],$visibilidad,$agrupaciones);
	}
		
	$my_return .= "</tbody>\n";
	
	$my_return .= "</table>";
	
	return $my_return;
}

function getFootTableExport($dataTotal,$visibilidad,$agrupaciones)
{
	$my_return="";
	$my_return.="<tfoot><tr>";
	$my_return.="<td class='tfoot-total'>TOTAL</td>";
	foreach($dataTotal as $index=>$valor)
	{
		if($visibilidad[$index] && !$agrupaciones[$index])
		{
			$my_return.="<td>";
		
			if($valor->getTipo()=="AVG")
			{
				$my_return.=number_format(getPromedioArray($valor->getValor()),2);
			}
			else $my_return.=$valor->getValor();
			
			if($valor->getTipo()!="NONE")
			{
				$my_return.="(".reemplazarTipo($valor->getTipo()).")";
			}
		
			$my_return.="</td>";
		}
	}
	$my_return.="</tr></tfoot>";
	return $my_return;
}
function getCabecera($numSQL)
{
	$dbx=new MySQL();
	
	
	$query="SELECT l.`lor_url`,cr.`cre_tit`,cr.`cre_reg`,cr.`cre_ver`
			FROM cabecera_reportes cr,logo_reporte l
			WHERE cr.`cre_lor_cod`=l.`lor_cod` AND cr.cre_cod='$numSQL'";
	
	$my_return="";
	if($dbx->get($query) && $numSQL!="")
	{
		$lor_url=$dbx->field("lor_url");
		$cre_tit=$dbx->field("cre_tit");
		$cre_reg=$dbx->field("cre_reg");
		$cre_ver=$dbx->field("cre_ver");
		$my_return .= "<table width='100%' border='1' cellspacing='0' cellpadding='0' class='collapse'>\n";
  		$my_return .= "<tr>\n";
  		$my_return .= " <td class='tdCabeceralogo' rowspan='2'>";
  		$my_return .= "<img src='images/logos/$lor_url' alt='logo' />";
  		$my_return .= "</td>\n";
	   	$my_return .= "<td class='tdCabeceraTitulos' rowspan='2'>$cre_tit</td>\n";
	   	$my_return .= "<td class='tdCabeceraDatos'>$cre_reg</td>\n";
	   	$my_return.= "</tr><tr>";
	   	$my_return .= "<td class='tdCabeceraDatos'>$cre_ver</td>\n";
		$my_return .= "</tr>\n";
		$my_return .= "</table>";
	}
	
	
	return $my_return;
	
}
function getHTMLComun($titulos,$data,$nameUser,$titleDocument ,$numSQL,$visibilidad,$agrupaciones,$nameColumns,$tipoImpresion="")
{
	$cssDivContenedor="";
	$rotuloUsuarioFecha="";
	switch ($tipoImpresion)
	{
		case "html":$cssDivContenedor="class='content-gral-html' ";
		$rotuloUsuarioFecha="<div class='div-user-fecha-paginas div-user'>Usuario:$nameUser</div>";
		$rotuloUsuarioFecha.="<div class='div-user-fecha-paginas div-fecha'>" .diaActual()." ".date("d")." de ". mesActual()." del ". date ( "Y" )."(".date("H:i:s").")</div>";
		break;
		case "pdf":$cssDivContenedor="class='content-gral-pdf' ";
		break;
		default:showErrorMSG ();
		break;
	
	}
	$my_return ="";	
	
	$my_return .= getHeaderHtml($titleDocument);
	$my_return .= "<body>\n";	
	
	$my_return .= "<div $cssDivContenedor >\n";
	$my_return .= $rotuloUsuarioFecha;
	$my_return .= getCabecera($numSQL);
	$my_return .= getContenidoHTML ($titulos,$data,$visibilidad,$agrupaciones,$nameColumns);
	$my_return .= "</div>\n";
	$my_return .= "</body>\n";
	$my_return .= "</html>";
	$my_return = utf8_encode($my_return);
	return $my_return;
}
function printHTML($titulos,$data,$nameUser,$titleDocument ,$numSQL,$visibilidad,$agrupaciones,$nameColumns) {
	$my_return = "";
	//$my_return .= "$titleDocument<br>";
	//$my_return .= "Usuario: $nameUser";
	$my_return .= getHTMLComun($titulos,$data,$nameUser,$titleDocument ,$numSQL,$visibilidad,$agrupaciones,$nameColumns,"html");
	echo $my_return;
}
function printPDF($titulos,$data,$nameUser,$titleDocument ,$numSQL,$visibilidad,$agrupaciones,$nameColumns) {
	
	require_once ("../lib/dompdf/dompdf_config.inc.php");
	
	
	$tamData=count($data);
	if(isset($tamData) && $tamData>100)
	{
		$tamData=round($tamData/100,0)+1;
	}
	else $tamData=1;
	
	$sizeMemoryLimit=$tamData*128;
	$sizeExecutionTime=$tamData*3000;
	ini_set("memory_limit",$sizeMemoryLimit."M");
	ini_set("execution_time",$sizeExecutionTime);
	
	
	
	
	$my_return = "";
	$my_return .= getHTMLComun($titulos,$data,$nameUser,$titleDocument ,$numSQL,$visibilidad,$agrupaciones,$nameColumns,"pdf");
	$dompdf = new DOMPDF ( );
	
	
	$dompdf->load_html ( $my_return );
	
	
	$dompdf->render ();
	
	if (isset ( $dompdf->_pdf )) {
		$pdf = $dompdf->_pdf;
		
		$font = Font_Metrics::get_font ( "verdana" );
		;
		$size = 6;
		$color = array (0, 0, 0 );
		$text_height = Font_Metrics::get_font_height ( $font, $size );
		
		$foot = $pdf->open_object ();
		
		$w = $pdf->get_width ();
		$h = $pdf->get_height ();
		
		// Draw a line along the bottom
		$y = $h - $text_height - 24;
		$pdf->line ( 16, $y, $w - 16, $y, $color, 0.5 );
		
		$pdf->close_object ();
		$pdf->add_object ( $foot, "all" );
		
		$text = "Usuario:$nameUser                         Página {PAGE_NUM} de {PAGE_COUNT}                         " .diaActual()." ".date ( "d" )." de ". mesActual()." del ". date ( "Y" )."(".date("H:i:s").")";
		$text=utf8_encode($text);
		// Center the text
		$width = Font_Metrics::get_text_width ( "Usuario:Juan Perez___________Pàgina 1 de 2_____________30de septiembre del 2088 a horas 24:60:60", $font, $size );
		$pdf->page_text ( $w / 2 - $width / 2, $y, $text, $font, $size, $color );
	
	}
	$dompdf->stream ( "sample.pdf" );
}

