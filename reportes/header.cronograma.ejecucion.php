<?php
	$cro_fip="";
	$cro_ffp="";
	if($dbx->get("SELECT MIN(com_fip) AS cro_fip, MAX(com_ffp) AS  cro_ffp FROM componentes WHERE com_pro_cod=$pro_cod"))
	{
		$cro_fip=$dbx->field("cro_fip");
		$cro_ffp=$dbx->field("cro_ffp");
	}
?>
<table width='100%' class='table' border=0>    
	 <tr>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><strong>Inicio Programado</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo $cro_fip; ?></td>
    </tr>
    <tr>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><strong>Fin Programado</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo $cro_ffp; ?></td>
    </tr>
</table>   