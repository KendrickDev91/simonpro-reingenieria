<?php

$my_sql="SELECT mun_cod,mun_nom FROM recursos,proyecto,financiador,municipio WHERE pro_pru_cod=$pro_pru_cod AND pro_sru_cod=$pro_sru_cod AND fin_mun_cod=mun_cod AND rec_fin_cod=fin_cod AND rec_pro_cod=pro_cod  AND (pro_fei LIKE '$gestion-%-%' OR pro_fef LIKE '$gestion-%-%') GROUP BY fin_cod";

//echo $my_sql;
							
$my_return="";
$my_return.="<table width='100%' cellpadding='3' class='table' border='0'>";							
if($dby->query($my_sql))
{
															
	$my_return.="<tr><th align='center'><strong>Municipio</strong></th>";
	$my_return.="<th align='center'><strong>Propios</strong></th>";
	$my_return.="<th align='center'><strong>%</strong></th>";
	if($dbx->query("SELECT fin_cod,fin_nom FROM proyecto, mun_pro, municipio,recursos,financiador WHERE pro_pru_cod=$pro_pru_cod AND pro_sru_cod=$pro_sru_cod AND rec_pro_cod=pro_cod AND rec_fin_cod=fin_cod AND mun_cod=mup_mun_cod AND mup_pro_cod=pro_cod AND (pro_fei LIKE '$gestion-%-%' OR pro_fef LIKE '$gestion-%-%') AND fin_tip=1 GROUP BY fin_cod ORDER BY fin_nom"))
	{
		$i=0;
		while($dbx->get())
		{
			$fin_cod[$i]=$dbx->field("fin_cod");
			$fin_nom[$i]=$dbx->field("fin_nom");
			$fin_total[$i]=0;
			$my_return.="<th align='center'><strong>".$dbx->field("fin_nom")."</strong></th>";
			$my_return.="<th align='center'><strong>%</strong></th>";	
			$i++;
		}
	}
	$my_return.="<th align='center'><strong>Total</strong></th></tr>";
	
	$total_total_fila=0;
	$total_mun=0;
	
	while($dby->get())
	{	
		$total_fila=0;
		
		$my_sql="SELECT pro_cod FROM proyecto, mun_pro, municipio WHERE pro_pru_cod=$pro_pru_cod AND pro_sru_cod=$pro_sru_cod AND mun_cod=mup_mun_cod AND mup_pro_cod=pro_cod AND (pro_fei LIKE '$gestion-%-%' OR pro_fef LIKE '$gestion-%-%') AND mun_cod=".$dbx->field("mun_cod")." ORDER BY mun_nom ASC";
		$mon_fin=0;
		$mon_mun=doubleval($dbx->getval("monto","SELECT SUM(rec_mon) AS monto FROM recursos,proyecto,financiador,municipio WHERE pro_pru_cod=$pro_pru_cod AND pro_sru_cod=$pro_sru_cod AND fin_mun_cod=mun_cod AND rec_fin_cod=fin_cod AND rec_pro_cod=pro_cod  AND (pro_fei LIKE '$gestion-%-%' OR pro_fef LIKE '$gestion-%-%') AND fin_mun_cod=".$dby->field("mun_cod")." GROUP BY fin_cod"));
		
		$total_fila+=$mon_mun;									
		$total_mun+=$mon_mun;
		
		for($i=0;$i<count($fin_cod);$i++)
		{									
			$mon_fin=doubleval($dbx->getval("monto","SELECT SUM(rec_mon) AS monto FROM  proyecto, mun_pro, municipio,recursos,financiador WHERE pro_pru_cod=$pro_pru_cod AND pro_sru_cod=$pro_sru_cod AND rec_fin_cod=fin_cod AND rec_pro_cod=pro_cod AND mun_cod=mup_mun_cod AND mup_pro_cod=pro_cod AND (pro_fei LIKE '$gestion-%-%' OR pro_fef LIKE '$gestion-%-%') AND mun_cod=".$dby->field("mun_cod")." AND fin_cod=".$fin_cod[$i]." GROUP BY mun_cod ORDER BY mun_nom ASC"));
			//$my_return.="<td nowrap='nowrap' align='right'>".my_format($mon_fin)."</td>";
			$fin_mon[$i]=$mon_fin;
			$total_fila+=$mon_fin;
			$fin_total[$i]+=$mon_fin;
		}
		
		
		$my_return.="<tr><td nowrap='nowrap' align='left'>".$dby->field("mun_nom")."</td>";
		$my_return.="<td nowrap='nowrap' align='right'>".my_format($mon_mun)."</td>";
		$my_return.="<td nowrap='nowrap' align='right'>".my_round(($mon_mun*100)/$total_fila)."</td>";
		for($i=0;$i<count($fin_cod);$i++)
		{									
			$my_return.="<td nowrap='nowrap' align='right'>".my_format($fin_mon[$i])."</td>";
			$my_return.="<td nowrap='nowrap' align='right'>".my_round(($fin_mon[$i]*100)/$total_fila)."</td>";
		}
		$my_return.="<td nowrap='nowrap' align='right'>".my_format($total_fila)."</td></tr>";						
		$total_total_fila+=$total_fila;
	}
	
	$gestion_data[0][0]="Municipios";
	$gestion_data[0][1]=$total_mun;
	
	$my_return.="<tr><td nowrap='nowrap' align='right'><strong>Total Bolivianos</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_format($total_mun)."</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_round(($total_mun*100)/$total_total_fila)."</strong></td>";		
	
	for($i=0;$i<count($fin_cod);$i++)
	{
		$gestion_data[$i+1][0]=$fin_nom[$i];
		$gestion_data[$i+1][1]=$fin_total[$i];
		$my_return.="<td nowrap='nowrap' align='right'><strong>".my_format($fin_total[$i])."</strong></td>";
		$my_return.="<td nowrap='nowrap' align='right'><strong>".my_round(($fin_total[$i]*100)/$total_total_fila)."</strong></td>";
	}																											
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_format($total_total_fila)."</strong></td></tr>";
	
	
	
	$total_total_sus=0;
	
	$total_mun_sus=$dbx->getval("monto","SELECT SUM(rec_mon/rec_tca) AS monto FROM recursos,proyecto,financiador,municipio WHERE pro_pru_cod=$pro_pru_cod AND pro_sru_cod=$pro_sru_cod AND fin_mun_cod=mun_cod AND rec_fin_cod=fin_cod AND rec_pro_cod=pro_cod  AND (pro_fei LIKE '$gestion-%-%' OR pro_fef LIKE '$gestion-%-%')");
	$total_total_sus+=$total_mun_sus;
	
	for($i=0;$i<count($fin_cod);$i++)
	{									
		$mon_fin_sus=doubleval($dbx->getval("monto","SELECT SUM(rec_mon/rec_tca) AS monto FROM recursos,financiador, proyecto WHERE pro_pru_cod=$pro_pru_cod AND pro_sru_cod=$pro_sru_cod AND rec_pro_cod=pro_cod AND rec_fin_cod=fin_cod AND rec_pro_cod=pro_cod AND (pro_fei LIKE '$gestion-%-%' OR pro_fef LIKE '$gestion-%-%') AND fin_tip=".$fin_cod[$i]));
		$fin_total_sus[$i]=$mon_fin_sus;
		$total_total_sus+=$mon_fin_sus;
	}
	
	$my_return.="<tr><td nowrap='nowrap' align='right'><strong>Total D&oacute;lares</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_format($total_mun_sus)."</strong></td>";
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_round(($total_mun_sus*100)/$total_total_sus)."</strong></td>";											
	for($i=0;$i<count($fin_cod);$i++)
	{
		$my_return.="<td nowrap='nowrap' align='right'><strong>".my_format($fin_total_sus[$i])."</strong></td>";
		$my_return.="<td nowrap='nowrap' align='right'><strong>".my_round(($fin_total_sus[$i]*100)/$total_total_sus)."</strong></td>";
	}
	$my_return.="<td nowrap='nowrap' align='right'><strong>".my_format($total_total_sus)."</strong></td></tr>";
}
else
{
	$my_return.="<tr><td nowrap='nowrap' colspan='3'>No se encontraron inversiones en municipios para la gestión: $gestion</td></tr>";
	$no_show_pie=true;
}
$my_return.="</table>";



?>