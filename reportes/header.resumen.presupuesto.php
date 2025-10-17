<table width='100%' class='table' border=0>    
<?php
	
	$total_pago=0;
	$total_resto=0;
	$total_total=0;
	if($dbx->query("SELECT fin_cod,fin_nom FROM recursos, financiador WHERE rec_cad_cod IS NULL AND rec_fin_cod=fin_cod AND rec_pro_cod=$pro_cod GROUP BY fin_cod ORDER BY fin_nom ASC"))
	{
		?>
        <tr>
            <td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"></td>
            <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong></strong></td>
            <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong><strong>Desemb.</strong></strong></td>
            <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong>Rest.</strong></td>
            <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong>Total</strong></td>
            <td style="border:0px" nowrap="nowrap" class="txt_normal_10">&nbsp;</td>
        </tr>
        
		<?php
		while($dbx->get())
		{
			$fin_cod=$dbx->field("fin_cod");
			$pagado=doubleval($dby->getval("pagado","SELECT SUM(rep_mon) AS pagado FROM pagos,recu_pago,recursos,financiador WHERE rec_cad_cod IS NULL AND fin_cod=$fin_cod AND fin_cod=rec_fin_cod AND rec_cod=rep_rec_cod AND pag_cod=rep_pag_cod AND pag_pro_cod=$pro_cod GROUP BY fin_cod ORDER BY fin_nom"));			
			$aporte=doubleval($dby->getval("aporte","SELECT SUM(rec_mon) AS aporte FROM recursos WHERE rec_cad_cod IS NULL AND rec_pro_cod=$pro_cod AND rec_fin_cod=$fin_cod"));
			
			$total_pago+=$pagado;
			$total_resto+=($aporte-$pagado);
			$total_total+=$aporte;
		?>
			<tr>
                <td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><strong><?php echo $dbx->field("fin_nom"); ?></strong></td>
                <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
                <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo my_format($pagado); ?></td>
                <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo my_format($aporte-$pagado); ?></td>
                <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo my_format($aporte); ?></td>
                <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo $mon_abr; ?></td>
            </tr>
        <?php
		}
		
		if($dbx->query("SELECT fin_cod,fin_nom FROM recursos, financiador WHERE NOT rec_cad_cod IS NULL AND rec_fin_cod=fin_cod AND rec_pro_cod=$pro_cod GROUP BY fin_cod ORDER BY fin_nom ASC"))
		{
			?>
			<tr>
					<td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><em><strong>Recursos Adicionales</strong></em></td>
					<td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center">&nbsp;</td>
                    <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center">&nbsp;</td>
                    <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center">&nbsp;</td>
                    <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center">&nbsp;</td>
                    <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center">&nbsp;</td>
			</tr>
            <?php
			while($dbx->get())
			{
				$fin_cod=$dbx->field("fin_cod");
				$pagado=doubleval($dby->getval("pagado","SELECT SUM(rep_mon) AS pagado FROM pagos,recu_pago,recursos,financiador WHERE NOT rec_cad_cod IS NULL AND fin_cod=$fin_cod AND fin_cod=rec_fin_cod AND rec_cod=rep_rec_cod AND pag_cod=rep_pag_cod AND pag_pro_cod=$pro_cod GROUP BY fin_cod ORDER BY fin_nom"));			
				$aporte=doubleval($dby->getval("aporte","SELECT SUM(rec_mon) AS aporte FROM recursos WHERE NOT rec_cad_cod IS NULL AND rec_pro_cod=$pro_cod AND rec_fin_cod=$fin_cod"));
				
				$total_pago+=$pagado;
				$total_resto+=($aporte-$pagado);
				$total_total+=$aporte;
			?>
				<tr>
					<td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><strong><?php echo $dbx->field("fin_nom"); ?></strong></td>
					<td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
					<td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo my_format($pagado); ?></td>
					<td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo my_format($aporte-$pagado); ?></td>
					<td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo my_format($aporte); ?></td>
					<td style="border:0px" nowrap="nowrap" class="txt_normal_10"><?php echo $mon_abr; ?></td>
				</tr>
			<?php
			}
		}
		
		
		?>
        	<tr>
                <td style="border:0px" nowrap="nowrap" class="txt_normal_10" width="130px"><strong>Totales</strong></td>
                <td style="border:0px" nowrap="nowrap" class="txt_normal_10" align="center"><strong>:</strong></td>
                <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong><?php echo my_format($total_pago); ?></strong></td>
                <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong><?php echo my_format($total_resto); ?></strong></td>
                <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong><?php echo my_format($total_total); ?></strong></td>
                <td style="border:0px" nowrap="nowrap" class="txt_normal_10"><strong><?php echo $mon_abr; ?></strong></td>
            </tr>
        
		<?php       
	}
	
?>    
</table>   