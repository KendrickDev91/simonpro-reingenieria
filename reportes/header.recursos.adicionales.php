<?php
	
	$monto_adicional=doubleval($dbx->getval("total_adicional","SELECT SUM(rec_mon) AS total_adicional FROM recursos WHERE NOT rec_cad_cod IS NULL AND rec_pro_cod=$pro_cod"));
	if($monto_adicional>0)
	{
?>

<table width='100%' class='table' border=0>
	 <tr>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><strong>Fecha. Ord. Camb.</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center">&nbsp;</td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong>Monto</strong></td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10">&nbsp;</td>
        <td style="border:0px" nowrap="nowrap" class="txt_normal_10">&nbsp;</td>
    </tr>
	<?php
    	if($dbx->query("SELECT cad_fec, SUM(rec_mon) AS monto FROM cambio_dinero, recursos WHERE rec_cad_cod=cad_cod AND cad_pro_cod=$pro_cod GROUP BY cad_cod"))
		{
			while($dbx->get())
			{
			?>
				<tr>
					<td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><?php echo $dbx->field("cad_fec"); ?></td>
					<td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center">:</td>
					<td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo my_format($dbx->field("monto")); ?></td>
					<td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo $mon_abr; ?></td>
					<td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo my_round(($dbx->field("monto")*100)/$monto_adicional); ?> %</td>
				</tr>
             <?php  
			}
		}
		?>
        
        
        <tr>
            <td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><strong>Total</strong></td>
            <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
            <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong><?php echo my_format($monto_adicional); ?></strong></td>
            <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong><?php echo $mon_abr; ?></strong></td>
            <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong>(100.00 %)</strong></td>
        </tr>
                      
</table>											
<?php
	}
?>