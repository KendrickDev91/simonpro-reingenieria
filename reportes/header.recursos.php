<?php
	
	$total_monto=0;
	$total_porcien=0;
	$str_total="";
	if($dby->query("SELECT * FROM recursos, financiador, tipo_recurso, moneda, proyecto WHERE NOT rec_cad_cod IS NULL AND rec_fin_cod=fin_cod AND rec_tir_cod=tir_cod AND rec_mon_cod=mon_cod AND rec_pro_cod=pro_cod AND rec_pro_cod=$pro_cod"))
	{
		while($dby->get())
		{
			$porcien=(100*$dby->field("rec_mon"))/$dby->field("pro_mon");
			$monto=$dby->field("rec_mon");
			$total_porcien+=$porcien;
			$total_monto+=$monto;
		}
	}

	$total_total_porcien=100+$total_porcien;
	
	$total_pagos=$dbx->getval("total_pagos","SELECT SUM(pag_mon) AS total_pagos FROM pagos WHERE pag_pro_cod=$pro_cod");
	$total_restante=$pro_mon-$total_pagos;
	$porcien_pagos=($total_pagos*100)/$pro_mon;
	$porcien_restante=100-$porcien_pagos;
	$monto_adicional=doubleval($dbx->getval("total_adicional","SELECT SUM(rec_mon) AS total_adicional FROM recursos WHERE NOT rec_cad_cod IS NULL AND rec_pro_cod=$pro_cod"));
	if($monto_adicional>0)
	{
		$str_total="(Totales)";
	}

?>

<table width='100%' class='table' border=0>
    <tr>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><strong>Monto Inicial</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo my_format($pro_mon); ?></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo $mon_abr; ?></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10">(100.00 %)</td>
    </tr>

	 <tr>
		<td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong>Monto adicional</strong></td>
		<td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
		<td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo my_format($monto_adicional); ?></td>
		<td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo $mon_abr; ?></td>
		<td width="100%" style="border:0px" nowrap="nowrap" class="txt_normal_10">(<?php echo my_round($total_porcien); ?> %)</td>
	</tr>
    <tr>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong>Moto total del proyecto</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong><?php echo my_format($monto_adicional+$pro_mon); ?></strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong><?php echo $mon_abr; ?></strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong>(<?php echo my_round($total_total_porcien); ?> %)</strong></td>
    </tr>
</table>											
           