<tr>	<td align="center" valign="top" colspan="2">
        <?php
								
								if (isset ( $pro_cod ) && $dbx->get ( "SELECT * FROM proyecto,ejecutor, moneda, proyecto_rubro, sub_rubro, proyecto_estado WHERE pro_sru_cod=sru_cod AND pro_pre_cod=pre_cod AND pro_pru_cod=pru_cod AND pro_mon_cod=mon_cod AND pro_eje_cod=eje_cod AND pro_cod=$pro_cod" )) 

								{
									
									$pro_nom = $dbx->field ( "pro_nom" );
									
									$pro_fei = $dbx->field ( "pro_fei" );
									
									$pro_fef = $dbx->field ( "pro_fef" );
									
									$pro_mon = $dbx->field ( "pro_mon" );
									
									$pro_mon_cod = $dbx->field ( "pro_mon_cod" );
									
									$pru_nom = $dbx->field ( "pru_nom" );
									
									$sru_nom = $dbx->field ( "sru_nom" );
									
									$pre_nom = $dbx->field ( "pre_nom" );
									
									$mon_abr = $dbx->field ( "mon_abr" );
									
									$pro_eje_cod = $dbx->field ( "pro_eje_cod" );
									
									$pro_tie = $dbx->field ( "pro_tie" );
									
									$pro_obs = $dbx->field ( "pro_des" );
									
									$pro_tec_cod = $dbx->field ( "pro_tec_cod" );
									
									$pro_fis_cod = $dbx->field ( "pro_fis_cod" );
									
									$proyecto_func = "xajax_edit_proyecto($pro_cod);";
								
								} 

								else 

								{
									
									echo "no hay proyecto";
									
									$msg = "No se encontraron datos del proyecto seleccionado!";
									
									echo "<script language=\"javascript\">";
									
									echo "setTimeout('xajax_msg_information(\'$msg\',290,70,\'true\')',250);";
									
									echo "</script>";
								
								}
								
								?>
       <!-- <form name="data.general" id="data.general" onSubmit="return false;">-->
        <?php
								
								if (isset ( $pro_cod )) 

								{
									
									echo "<input type=\"hidden\" name=\"pro_cod\" value=\"$pro_cod\" />";
								
								}
								
								?>
            <fieldset class="field_title"		style="width: 100%; border: 1px solid #000000;">	<table width='100%' class='table_box' border=0>		<tr>			<td width="100%" style="color: #333333; font-size: 14px"><strong>&raquo;			Datos del Proyecto</strong></td>
                <?php
																if (! isset ( $no_btn_print )) {
																	?>
                <td>			<div id='no_print'><img				src="<?php
																	echo $str_path_inc;
																	?>images/impresora.gif" />&nbsp;<input id='no_print'				onClick="viewinit();" class='my_button' type='button'				value='Imprimir'></div>			</td>
                <?php
																}
																?>
                <?php
																if (isset ( $print_ficha )) {
																	?>
                <td><img src="images/impresora.gif" /></td>			<td><input				onClick="open_window('reportes/ficha_tecnica.php?id=<?php
																	echo $pro_cod;
																	?>');"				class='my_button' type='button' value='Ficha T&eacute;cnica'></td>
                <?php
																}
																?>
                </tr>	</table>	</fieldset>	<fieldset class="field_view2" style="width: 100%">	<table cellpadding=0 cellspacing=0 width='98%' border=0>		<tr>			<td align='center' class="link_panel" valign="top">			<table border="0" width="100%">				<tr>					<td width="170px" nowrap="nowrap" class="txt_normal"><strong>Nombre					del Proyecto</strong></td>					<td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>					<td nowrap="nowrap" class="txt_normal"><strong><?php
					echo $pro_nom;
					?></strong></td>				</tr>				<tr>					<td nowrap="nowrap" class="txt_normal"><strong>Tipo de Proyecto</strong></td>					<td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>					<td align='left' class="txt_normal">
                                        <?php
																																								
																																								echo $pru_nom . " (" . $sru_nom . ")";
																																								
																																								?>
                                    </td>				</tr>				<tr>					<td nowrap="nowrap" class="txt_normal"><strong>Empresa Ejecutora</strong></td>					<td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>					<td nowrap="nowrap" class="txt_normal" colspan="3">
                                        <?php
																																								
																																								if (isset ( $pro_eje_cod ) && $dbx->get ( "SELECT * FROM ejecutor WHERE eje_cod=$pro_eje_cod ORDER BY eje_rso ASC" )) 

																																								{
																																									
																																									echo $dbx->field ( "eje_rso" );
																																								
																																								}
																																								
																																								?>
                                    </td>				</tr>				<tr>					<td nowrap="nowrap" class="txt_normal"><strong>Tipo de Ejecución</strong></td>					<td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>					<td nowrap="nowrap" class="txt_normal" colspan="3">
                                        <?php
																																								
																																								$m_tie [] = "Municipio - Contratista";
																																								
																																								$m_tie [] = "Municipio - Directo";
																																								
																																								$m_tie [] = "MMCC - Contratista";
																																								
																																								for($i = 0; $i < count ( $m_tie ); $i ++) 

																																								{
																																									
																																									if (isset ( $pro_tie ) && $pro_tie == $m_tie [$i]) 

																																									{
																																										
																																										echo $m_tie [$i];
																																									
																																									}
																																								
																																								}
																																								
																																								?>
                                    </td>				</tr>				<tr>					<td nowrap="nowrap" class="txt_normal"><strong>Supervisor Asignado</strong></td>					<td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>					<td nowrap="nowrap" class="txt_normal" colspan="3">
                                        <?php
																																								
																																								if (isset ( $pro_tec_cod ) && $dbx->get ( "SELECT * FROM tecnicos WHERE tec_cod=$pro_tec_cod ORDER BY tec_app ASC" )) 

																																								{
																																									
																																									echo get_name ( $dbx->field ( "tec_app" ), $dbx->field ( "tec_apm" ), $dbx->field ( "tec_nom" ) );
																																								
																																								}
																																								
																																								?>
                                    </td>				</tr>			</table>			</td>			<td align='center' class="link_panel" valign="top">			<table border="0" width="100%">				<tr>					<td nowrap="nowrap" class="txt_normal"><strong>Estado del Proyecto</strong></td>					<td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>					<td align='left' class="txt_normal">
                                        <?php
																																								
																																								echo $pre_nom;
																																								
																																								?>
                                    </td>				</tr>				<tr>					<td nowrap="nowrap" class="txt_normal"><strong>Monto inicial</strong></td>					<td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>					<td align='left' class="txt_normal">
										<?php
										
										echo my_format ( $pro_mon );
										
										echo "&nbsp;";
										
										if ($dbx->get ( "SELECT * FROM moneda WHERE mon_cod=$pro_mon_cod ORDER BY mon_nom ASC" )) 

										{
											
											$mon_abr = $dbx->field ( "mon_nom" );
											
											echo $mon_abr;
										
										}
										
										?>
									</td>				</tr>
								
								<?php
								if ($dbx->get ( "SELECT SUM(rec_mon) AS rec_mon FROM recursos WHERE NOT rec_cad_cod IS NULL AND rec_pro_cod=$pro_cod" )) {
									?>
								
								<tr>					<td nowrap="nowrap" class="txt_normal"><strong>Monto ordenes de					cambio</strong></td>					<td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>					<td align='left' class="txt_normal">
										<?php
									
									$mon_adicional = $dbx->field ( "rec_mon" );
									
									echo my_format ( $mon_adicional );
									
									echo "&nbsp;";
									
									echo $mon_abr;
									
									?>
									</td>				</tr>				<tr>					<td nowrap="nowrap" class="txt_normal"><strong>Monto total</strong></td>					<td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>					<td align='left' class="txt_normal">
										<?php
									
									echo "<b>" . my_format ( $pro_mon + $mon_adicional ) . "</b>";
									
									echo "&nbsp;";
									
									echo "<b>" . $mon_abr . "</b>";
									
									?>
									</td>				</tr>
								
								<?php
								}
								?>
							</table>			</td>
                        <?php
																								
																								$headerRpt = "header." . basename ( $_SERVER ['PHP_SELF'] );
																								
																								if (file_exists ( $headerRpt )) 

																								{
																									
																									echo "<td>";
																									
																									include $headerRpt;
																									
																									echo "</td>";
																								
																								}
																								
																								?>							
                    </tr>	</table>	</fieldset>	<!-- </form>		--></td></tr>