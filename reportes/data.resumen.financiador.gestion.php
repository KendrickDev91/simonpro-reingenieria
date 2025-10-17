<?php

$my_sql="SELECT pro_cod, pro_nom, pro_por FROM proyecto, mun_pro, municipio,recursos,financiador WHERE rec_pro_cod=pro_cod AND rec_fin_cod=fin_cod AND mun_cod=mup_mun_cod AND mup_pro_cod=pro_cod AND (pro_fei LIKE '$gestion-%-%' OR pro_fef LIKE '$gestion-%-%') AND fin_cod=$financiador GROUP BY pro_cod ORDER BY fin_nom";
							
$my_return="";
$my_return.="<table width='100%' cellpadding='3' class='table' border='0'>";							
if($dby->query($my_sql))
{
															
	$my_return.="<tr><th align='center'><strong>Proyecto</strong></th>";
	$my_return.="<th align='center'><strong>Municipio</strong></th>";
	$my_return.="<th align='center'><strong>Aporte</strong></th>";
	$my_return.="<th align='center'><strong>%</strong></th>";
	$my_return.="<th align='center'><strong>Resto</strong></th>";
	$my_return.="<th align='center'><strong>%</strong></th>";	
	$my_return.="<th align='center'><strong>Total</strong></th>";
	$my_return.="<th align='center'><strong>% Avance</strong></th></tr>";
	
	$total_total_aporte=0;
	$total_total_resto=0;
	$total_total_total=0;
	$total_aporte_sus=0;
	$total_resto_sus=0;
	$total_porcien=0;
	
	while($dby->get())
	{	
		$total_recursos=$dbx->getval("total_recursos","SELECT SUM(rec_mon) AS total_recursos FROM recursos WHERE rec_pro_cod=".$dby->field("pro_cod"));
		$total_aporte=$dbx->getval("total_aporte","SELECT SUM(rec_mon) AS total_aporte FROM recursos WHERE rec_fin_cod=$financiador AND rec_pro_cod=".$dby->field("pro_cod"));
		$total_resto=$total_recursos-$total_aporte;
		$aporte_porcien=my_round(($total_aporte*100)/$total_recursos);
		$resto_porcien=my_round(100-$aporte_porcien);
		
		$total_total_aporte+=$total_aporte;
		$total_total_resto+=$total_resto;
		$total_total_total+=$total_recursos;
		
		$total_aporte_sus+=$dbx->getval("total_aporte_sus","SELECT SUM(rec_mon/rec_tca) AS total_aporte_sus FROM recursos WHERE rec_fin_cod=$financiador AND rec_pro_cod=".$dby->field("pro_cod"));
		$total_resto_sus+=$dbx->getval("total_aporte_sus","SELECT SUM(rec_mon/rec_tca) AS total_aporte_sus FROM recursos WHERE rec_fin_cod<>$financiador AND rec_pro_cod=".$dby->field("pro_cod"));
		
		$total_porcien+=$dby->field("pro_por");
		
		
		$municipios="";
					
		if($dbx->query("SELECT mun_nom FROM mun_pro, municipio WHERE mup_mun_cod=mun_cod AND mup_pro_cod=".$dby->field("pro_cod")." ORDER BY mun_nom ASC"))
		{
			while($dbx->get())
			{
				$municipios.=$dbx->field("mun_nom")."<br>";
			}
			//$municipios=substr($municipios,0,strlen($municipios)-3);
		}
				
		$my_return.="<tr><td nowrap='nowrap' align='left'>".$dby->field("pro_nom")."</td>";
		$my_return.="<td nowrap='nowrap' align='center'>".$municipios."</td>";
		$my_return.="<td nowrap='nowrap' align='right'>".my_format($total_aporte)."</td>";
		$my_return.="<td nowrap='nowrap' align='right'>".$aporte_porcien."</td>";
		$my_return.="<td nowrap='nowrap' align='right'>".my_format($total_resto)."</td>";
		$my_return.="<td nowrap='nowrap' align='right'>".$resto_porcien."</td>";		
		$my_return.="<td nowrap='nowrap' align='right'>".my_format($total_recursos)."</td>";		
		$my_return.="<td nowrap='nowrap' align='right'>".$dby->field("pro_por")."</td>";
		
	}
	
	$total_porcien=$total_porcien/$dby->num_rows;
	
	$gestion_data[0][0]=$fin_nombre;
	$gestion_data[0][1]=$total_total_aporte;
	
	$gestion_data[1][0]="Otros";
	$gestion_data[1][1]=$total_total_resto;
	
	$total_total_sus=$total_aporte_sus+$total_resto_sus;
	
	$my_return.="<tr><td colspan=2 nowrap='nowrap' align='right'><strong>Total Bolivianos</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_format($total_total_aporte)."</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_round(($total_total_aporte*100)/$total_total_total)."</strong></td>";		
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_format($total_total_resto)."</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_round(100-($total_total_aporte*100)/$total_total_total)."</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_format($total_total_total)."</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_round($total_porcien)."</strong></td>";
	
	$my_return.="<tr><td colspan=2 nowrap='nowrap' align='right'><strong>Total D&oacute;lares</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_format($total_aporte_sus)."</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_round(($total_aporte_sus*100)/$total_total_sus)."</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_format($total_resto_sus)."</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_round(100-($total_aporte_sus*100)/$total_total_sus)."</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_format($total_total_sus)."</strong></td>";
		$my_return.="<td nowrap='nowrap' align='right'><strong>&nbsp;</strong></td>";
}	
else
{
	$my_return.="<tr><td nowrap='nowrap' colspan='3'>No se encontraron inversiones en proyectos para el financiador: ".$fin_nombre." en la gestión: $gestion</td></tr>";
	$no_show_pie=true;
}
$my_return.="</table>";



?>