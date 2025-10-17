<?php

error_reporting ( E_ALL );
ini_set ( 'display_errors', true );
ini_set ( 'html_errors', false );

include '../lib/mysql/mysql.php';

$animateChart = $_GET ['animate'];
$pro_cod = $_GET ['pc'];

if ($animateChart == "")
	$animateChart = "1";


$strXML = "<chart palette='2' caption='Estado de Financiadores' yaxisname='Bs' 
    hovercapbg='FFFFFF' toolTipBorder='889E6D' divLineColor='999999' divLineAlpha='80' showShadow='0' 
    canvasBgColor='FEFEFE' canvasBaseColor='FEFEFE' canvasBaseAlpha='50' divLineIsDashed='1' divLineDashLen='1' 
    divLineDashGap='2' numberPrefix='Bs  ' numberSuffix='' chartRightMargin='30' useRoundEdges='2' legendBorderAlpha='0'
    inThousandSeparator=',' inDecimalSeparator='.' formatNumberScale='0' decimals='2'
    >";

$dbx = new MySQL ( );


$transacciones_planif=getMatrizFinanciadoresReporte($dbx,$pro_cod,TRUE);
$transacciones_ejecutado=getMatrizFinanciadoresReporte($dbx,$pro_cod,FALSE);

$aportes=getMatrizAportesReporte($dbx,$pro_cod);



		$COLORES=array(0=>"2adaea",1=>"8EAC41",2=>"2a97ea",3=>"c0e06a",4=>"e06abd");
		
		$contador=0;
$strXML .= "<categories>
		<category label='Esperado'/>
		<category label='Ejecutado'/>
		</categories>";
foreach ($transacciones_planif as $index=>$valor)
{
	$color=$COLORES[$contador];
	$strXML .= "<dataset seriesname='$index' color='$color'>
		<set value='".round($valor['MONTO'],2)."'/>
		<set value='".round($transacciones_ejecutado[$index]["MONTO"],2)."'/>
		</dataset>";
	$contador++;
}
$color=$COLORES[$contador];
$strXML .= "<dataset seriesname='Aporte' color='71a45d'>
<set value='".round($aportes['TOTAL'],2)."'/>
		<set value='".round($aportes['ACUMULADO'],2)."'/>
</dataset>";

		
$strXML .= "</chart>";

header ( 'Content-type: text/xml' );

echo $strXML;





function getMatrizAportesReporte($dbx,$pro_cod)
	{
		$total=0;
		
		$acumulado=0;		
		$query="SELECT sum(t.`tra_mon`)AS suma
				FROM planificacion_aporte pa, transaccion_contable t,aporte a
				WHERE
				a.`apo_pap_cod`= pa.`pap_cod` AND a.`apo_tra_cod`=t.tra_cod
				AND t.`tra_est`=1 AND 
				pa.pap_pro_cod=$pro_cod AND pa.pap_tip=0";
		if($dbx->get($query))
		{
			$acumulado=$dbx->field("suma");
			
			
		}
		$total=$dbx->getval("pro_apo","SELECT pro_apo FROM proyecto WHERE pro_cod=$pro_cod");
		if(!isset($total))
			$total=0;
		
		return array("ACUMULADO"=>$acumulado,"TOTAL"=>$total);
	}
function getMatrizFinanciadoresReporte($dbx,$pro_cod,$esPlanificado=TRUE)
	{
		if($esPlanificado)
			$query="SELECT c.con_sig,c.con_nom,SUM(pp.plp_mon) AS suma
			 FROM proyecto_financiador pf,planificacion_pago pp,contacto c
			 WHERE pf.pfi_fin_cod=c.con_cod AND
			 pf.pfi_pro_cod=$pro_cod AND pf.pfi_cod=pp.plp_pfi_cod 
			 GROUP BY c.con_nom ";
		else 
		$query="SELECT c.con_sig,c.con_nom,SUM(tc.tra_mon) AS suma
			 FROM proyecto_financiador pf,planificacion_pago pp,pago p,transaccion_contable tc,contacto c
			 WHERE pf.pfi_fin_cod=c.con_cod AND
			 pf.pfi_pro_cod=$pro_cod AND pf.pfi_cod=pp.plp_pfi_cod AND p.pag_plp_cod=pp.plp_cod
			 AND p.pag_tra_cod=tc.tra_cod AND tc.tra_est=1 GROUP BY c.con_nom ORDER BY tc.tra_fec";
		$transacciones=array();
		if($dbx->query($query))
		{
			while($dbx->get())
			{
				$con_sig=$dbx->field("con_sig");
				$con_nom=$dbx->field("con_nom");
				$suma=$dbx->field("suma");
				$transacciones[$con_sig]=array("SIGLA"=>$con_sig,"CONTACTO"=>$con_nom,"MONTO"=>$suma);
			}
		}
		else if($dbx->str_error!=""){$transacciones["ERROR"]=array("SIGLA"=>"ERROR","CONTACTO"=>"$query","MONTO"=>"ERROR");}
		
		
		
		return $transacciones;
	}
	
	
?>
