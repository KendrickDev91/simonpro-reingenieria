<?php
//We've included  ../Includes/DBConn.php, which contains functions
//to help us easily connect to a database.


include '../lib/mysql/mysql.php';
include '../misreportes/funciones.comunes.pdf.php';
include '../misreportes/InformeBeneficiarios.php';
include '../includes/php_functions.inc.php';
//Default.php has passed us a property animate. We request that.
$animateChart = $_GET ['animate'];
$pro_cod = $_GET ['pc'];

//Set default value of 1
if ($animateChart == "")
	$animateChart = "1";
	
//$strXML will be used to store the entire XML document generated
//Generate the chart element
//  $strXML = "<chart caption='Factory Output report' subCaption='By Quantity' pieSliceDepth='30' showBorder='1' formatNumberScale='0' numberSuffix=' Cantidad' animation=' " . $animateChart . "'>";


$strXML = "<chart palette='2' caption='Beneficios por Zona Geográfica' yaxisname='Numero de Beneficiarios' 
    hovercapbg='FFFFFF' toolTipBorder='889E6D' divLineColor='999999' divLineAlpha='80' showShadow='0' 
    canvasBgColor='FEFEFE' canvasBaseColor='FEFEFE' canvasBaseAlpha='50' divLineIsDashed='1' divLineDashLen='1' 
    divLineDashGap='2' numberPrefix='' numberSuffix=' Pers.' chartRightMargin='30' useRoundEdges='1' legendBorderAlpha='0'>";


	



$departamento=array();
$hom_esp=array();
$muj_esp=array();
$hom_real=array();
$muj_real=array();

$info_bene=new InformeBeneficiarios();
$ben_esperados=$info_bene->getBeneficiadosEsperados($pro_cod);
//echo count($ben_esperados)."<br>----<br>";
foreach ($ben_esperados as $index=>$valor)
{
	//echo "<br>".count($valor);
	$departamento[]=setBlancoGraficas($valor['Zona_geografica']);
	$hom_esp[]=setBlancoGraficas($valor['3']);
	$muj_esp[]=setBlancoGraficas($valor['4']);
	$hom_real[]=setBlancoGraficas($valor['5']);
	$muj_real[]=setBlancoGraficas($valor['6']);
}


$strXML .= "<categories>\n";
foreach ($departamento as $index=>$valor)
{
	$strXML .= "<category label='$valor'/>\n";
}
$strXML .= "</categories>\n";

$strXML .= "<dataset seriesName='Hom.Esperados.' color='3e73eb' showValues='0'>\n";
foreach ($hom_esp as $index=>$valor)
{
	$strXML .= "<set value='$valor'/>\n";
}
$strXML .= "</dataset>\n";



$strXML .= "<dataset seriesName='Muj.Esperadas.' color='eda2ec' showValues='0'>\n";
foreach ($muj_esp as $index=>$valor)
{
	$strXML .= "<set value='$valor'/>\n";
}
$strXML .= "</dataset>\n";

$strXML .= "<dataset seriesName='Hom.Ejecutados.' color='1039ad' showValues='0'>\n";
foreach ($hom_real as $index=>$valor)
{
	$strXML .= "<set value='$valor'/>\n";
}
$strXML .= "</dataset>\n";

$strXML .= "<dataset seriesName='Muj.Ejecutados.' color='cf10cd' showValues='0'>\n";
foreach ($muj_real as $index=>$valor)
{
	$strXML .= "<set value='$valor'/>\n";
}
$strXML .= "</dataset>\n";
$strXML=char_eliminar_tildes($strXML);

/*

<chart caption="Country Comparison" shownames="1" showvalues="0" decimals="0" numberPrefix="$">

<categories>
<category label="Austria"/>
<category label="Brazil"/>
<category label="France"/>
<category label="Germany"/>
<category label="USA"/>
</categories>

<dataset seriesName="1996" color="AFD8F8" showValues="0">
<set value="25601.34"/>
<set value="20148.82"/>
<set value="17372.76"/>
<set value="35407.15"/>
<set value="38105.68"/>
</dataset>

<dataset seriesName="1997" color="F6BD0F" showValues="0">
<set value="57401.85"/>
<set value="41941.19"/>
<set value="45263.37"/>
<set value="117320.16"/>
<set value="114845.27"/>
</dataset>

<dataset seriesName="1998" color="8BBA00" showValues="0">
<set value="45000.65"/>
<set value="44835.76"/>
<set value="18722.18"/>
<set value="77557.31"/>
<set value="92633.68"/>
</dataset>
</chart>*/


$strXML .= "</chart>";


header ( 'Content-type: text/xml' );

echo $strXML;
?>
