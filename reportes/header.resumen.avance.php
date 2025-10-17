<?php
	$cro_fip="";
	$cro_ffp="";
	$dias_programados=0;
	$dias_transcurridos=0;
	$dias_adicional=$dbx->getval("adicional","SELECT SUM(cat_dia) AS adicional FROM cambio_tiempo WHERE cat_pro_cod=$pro_cod");
	
	if($dbx->get("SELECT MIN(com_fip) AS cro_fip, MAX(com_ffp) AS  cro_ffp FROM componentes WHERE com_pro_cod=$pro_cod"))
	{
		$cro_fip=$dbx->field("cro_fip");
		$cro_ffp=$dbx->field("cro_ffp");
		$dias_programados=date_diff($cro_fip, $cro_ffp);
		
		$ultimo_informe=$dbx->getval("inf_fei","SELECT MAX(inf_fei) AS inf_fei FROM informes WHERE inf_pro_cod=$pro_cod");
		$dias_transcurridos=date_diff($cro_fip, $ultimo_informe);
	}
	
	$dias_retraso=0;
	if($dias_transcurridos>($dias_programados+$dias_adicional))
	{
		$dias_retraso=$dias_transcurridos-($dias_programados+$dias_adicional);
	}
	
	
	
?>
<table width='100%' class='table' border=0>    
	 <tr>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><strong>Tiempo Programado</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo $dias_programados; ?> d&iacute;as</td>
    </tr>
    <tr>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><strong>Tiempo Adicional</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo $dias_adicional; ?> d&iacute;as</td>
    </tr>
    <tr>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><strong>Tiempo Total</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo ($dias_programados+$dias_adicional); ?> d&iacute;as</td>
    </tr>
    <tr>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><strong>Tiempo Ejecutado</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo ($dias_transcurridos); ?> d&iacute;as</td>
    </tr>
    <tr>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><strong>Tiempo Retraso</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo $dias_retraso; ?> d&iacute;as</td>
    </tr>
</table>   