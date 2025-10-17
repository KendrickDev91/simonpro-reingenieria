<tr>	<td colspan="2" background="images/bgTop2.gif" height="44">	<table border="0" width="100%">		<tr>			<td>			<div style="position: relative; top: -10px;"><strong><?php
			echo $nombre_sistema;
			?></strong> <span style="font-size: 9px">&Uacute;ltima modificaci&oacute;n: <?php
			echo $_ultima_modificacion;
			?></span></div>			</td>			<td align="right">			<div style="position: relative; top: -10px;"><span class="txt_normal"><strong>Usuario:</strong></span>			<span class="txt_normal" "style="font-size: 12px"><?php
			echo $_SESSION ["usuario"] ["name"];
			?></span>
                        <?php
																								if (check_access_opc ( 1 ) == TRUE) {
																									?>
                        <span class="txt_normal"><strong>|</strong></span>			<span class="link_panel"><a href="../panel.php?menu=2">Volver Al			Panel</a></span>
                        <?php
																								}
																								?>
                        <span class="txt_normal"><strong>|</strong></span>			</div>			</td>		</tr>	</table>	</td></tr>