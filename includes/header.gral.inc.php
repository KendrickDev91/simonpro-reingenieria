<tr>	<td colspan="2" background="images/bgTop2.gif" height="44">	<table border="0" width="100%">		<tr>			<td>			<div style="position: relative; top: -10px;"><strong><?php
			echo $nombre_sistema;
			?></strong> <!-- <span style="font-size:9px">&Uacute;ltima modificaci&oacute;n: <?php
			echo $_ultima_modificacion;
			?></span>  --></div>			</td>			<td align="right">			<div style="position: relative; top: -10px;"><span class="txt_normal"><strong>Usuarios:</strong></span>			<span				onMouseOver="<?php
				my_tiptext ( "Editar mi CONFIGURACI&Oacute;N PERSONAL" );
				?>"				class="link_panel" style="font-size: 12px"><a href="#"				onClick="xajax_edit_usuario_info(<?php
				echo $_SESSION ["usuario"] ["usu_cod"];
				?>);"><?php
				echo $_SESSION ["usuario"] ["name"];
				?></a></span> <span class="txt_normal"><strong>|</strong></span> <span				onMouseOver="<?php
				my_tiptext ( "Editar mi CONFIGURACI&Oacute;N PERSONAL de ALERTAS" );
				?>"				class="link_panel" style="font-size: 12px"><a href="#"				onClick="xajax_edit_usuario_alertas(<?php
				echo $_SESSION ["usuario"] ["usu_cod"];
				?>);">Configurar Alertas</a></span> <span class="txt_normal"><strong>|</strong></span>			<span				onMouseOver="<?php
				my_tiptext ( "Click aquí para SALIR DEL SISTEMA" );
				?>"				class="link_panel"><a href="#" onClick="xajax_salir_sistema();">Salir			del Sistema</a></span></div>			</td>		</tr>	</table>	</td></tr>