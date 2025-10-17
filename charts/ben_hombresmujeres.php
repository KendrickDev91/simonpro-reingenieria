<?php
//We've included  ../Includes/DBConn.php, which contains functions
//to help us easily connect to a database.


include '../lib/mysql/mysql.php';

//Default.php has passed us a property animate. We request that.
$animateChart = $_GET ['animate'];
$pro_cod = $_GET ['pc'];

//Set default value of 1
if ($animateChart == "")
	$animateChart = "1";
	
//$strXML will be used to store the entire XML document generated
//Generate the chart element
//  $strXML = "<chart caption='Factory Output report' subCaption='By Quantity' pieSliceDepth='30' showBorder='1' formatNumberScale='0' numberSuffix=' Cantidad' animation=' " . $animateChart . "'>";


$strXML = "<chart palette='2' caption='Beneficiarios esperados' yaxisname='Numero de Beneficiarios' 
    hovercapbg='FFFFFF' toolTipBorder='889E6D' divLineColor='999999' divLineAlpha='80' showShadow='0' 
    canvasBgColor='FEFEFE' canvasBaseColor='FEFEFE' canvasBaseAlpha='50' divLineIsDashed='1' divLineDashLen='1' 
    divLineDashGap='2' numberPrefix='' numberSuffix=' Pers.' chartRightMargin='30' useRoundEdges='1' legendBorderAlpha='0'>";

$dbx = new MySQL ( );

$hombres_real = $dbx->getval ( "numero", "SELECT COUNT(b.`ben_sex`) as numero FROM proyecto_beneficiario pb,beneficiario b
		WHERE pb.`pbe_pro_cod`=$pro_cod AND pb.`pbe_ben_cod`=b.`ben_cod` AND b.`ben_sex`=1" );
$mujeres_real = $dbx->getval ( "numero", "SELECT COUNT(b.`ben_sex`) as numero FROM proyecto_beneficiario pb,beneficiario b
		WHERE pb.`pbe_pro_cod`=$pro_cod AND pb.`pbe_ben_cod`=b.`ben_cod` AND b.`ben_sex`=0" );
$mujeresHombresTotalReal=$hombres_real+$mujeres_real;
$mujeres_esperados = $dbx->getval ( "numero", "SELECT SUM(be.obj_ca0) as numero FROM beneficiarios_esperados be
		WHERE be.`obj_pro_cod`=$pro_cod " );
$hombres_esperados = $dbx->getval ( "numero", "SELECT SUM(be.obj_ca1) as numero FROM beneficiarios_esperados be
		WHERE be.`obj_pro_cod`=$pro_cod " );

$strXML .= "<categories>
		<category label='Reales'/>
		<category label='Esperados'/>
		</categories>
		
		<dataset seriesname='Hombres' color='8EAC41'>
		<set value='$hombres_real'/>
		<set value='$hombres_esperados'/>
		</dataset>
		
		<dataset seriesname='Mujeres' color='607142'>
		<set value='$mujeres_real'/>
		<set value='$mujeres_esperados'/>
		</dataset>";

//Finally, close <chart> element
$strXML .= "</chart>";

//Set Proper output content-type
header ( 'Content-type: text/xml' );

//Just write out the XML data
//NOTE THAT THIS PAGE DOESN'T CONTAIN ANY HTML TAG, WHATSOEVER
echo $strXML;
?>
