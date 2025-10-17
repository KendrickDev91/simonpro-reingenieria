<?php
/*error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('html_errors', false);*/
error_reporting ( 0 );

session_start ();

$module_name = basename ( __FILE__ );

/**

 * no caeria mal un control a cerca de

 * los permisos que tiene este usuario para ver los datos del

 * proceso

 */

if (isset ( $_GET ['eve_cod'] )) {
	
	$_SESSION ['eve_cod'] = $_GET ['eve_cod'];
	
	$eve_cod = $_GET ['eve_cod'];
	
	if (isset ( $_GET ['list'] )) {
		
		$listar = $_GET ['list'];
	
	} else {
		
		$listar = "gral";
	
	}

} else {
	
	$eve_cod = - 1;

}

if (! isset ( $str_path_inc ) || $str_path_inc == "../")
	$str_path_inc = "";

require_once $str_path_inc . "includes/time_ini.inc.php";

require_once $str_path_inc . "includes/login_check.inc.php";

require_once $str_path_inc . "includes/libraries.inc.php";

require_once $str_path_inc . "includes/functions.proyecto.edit.inc.php";

require_once $str_path_inc . "eventos/funciones.comunes.php";

require_once $str_path_inc . "eventos/eventos.lista.php";

require_once $str_path_inc . "eventos/eventos.edit.func.php";

require_once $str_path_inc . "includes/var_config.inc.php";

require_once $str_path_inc . "functions/login_check.func.php";



$xajax->processRequest ();

$xajax->printJavascript ();

?>



<html xmlns="http://www.w3.org/1999/xhtml">

<head>

	<?php
	
	include $str_path_inc . "includes/meta_tags.inc.php";
	
	require_once $str_path_inc . "includes/styles.inc.php";
	
	?>

	<script language="javascript">

			

			function init()
			{
			 	xajax_load_lista_eventos();
			}
			function load_gral_eventos()
			{
			 	
			 	xajax_cargar_evento_personal(<?php echo $eve_cod;?>);
			 	xajax_cargar_evento_participante(<?php echo $eve_cod;?>);
			 	xajax_cargar_evento(<?php echo $eve_cod;?>);
			}
			function load_asistencia_eventos()
			{
			 	xajax_load_asignar_participantes(<?php echo $eve_cod;?>,1);
			 	xajax_info_evento(<?php echo $eve_cod;?>);
			}
			function load_personal_eventos()
			{
				xajax_load_asignar_personal(<?php echo $eve_cod;?>,0);
			 	xajax_info_evento(<?php echo $eve_cod;?>);
			}
			

		
			
	</script>

</head>



<body topmargin="0" bottommargin="0" leftmargin="0" rightmargin="0">

	<?php
	require_once $str_path_inc . "includes/javascripts.inc.php";
	?>

		<table border="0" width="100%" cellpadding="0" cellspacing="0">

		<?php
		include "includes/header.gral.inc.php";
		?>

			

			<tr>

		<td colspan="2" align="center" valign="top">

		

				<?php
				include "includes/menu.inc.php";
				?>

		 		</td>

	</tr>

			<?php
			if ($eve_cod > - 1) {
				
				switch ($listar) {
					
					case "gral" :
						?>
						
			<tr><td align="center"><table  width="96%" >			
			<tr>

				<td align="center" valign="top" width="90%" colspan="3">
		
				<div id="div_eventos_gral_info"></div>
		
				</td>
				
		
			</tr>
			<tr>
				<td  width="40%"  valign="top"><div  id="div_eventos_gral_personal"></div></td>
				
				<td>&nbsp;</td>
				<td width="60%"  valign="top"><div id="div_eventos_participantes"  >Recuperando informaci&oacute;n..</div></td>
			</tr>	</table></td></tr>
				
				
				<?php
						break;
						?>
			<?php

					case "asis" : 
						?>
			<tr>

		<td align="center" valign="top" width="60%">
		<div id="div_eventos_asistencia"></div>
		</td>

		<td align="center" valign="top" width="40%">
		<div id="div_info_eventos"></div>
		</td>

	</tr>
	<tr>
		<td colspan="2">
		<div id="divPersonasContactoEvento" width="90%"></div>
		</td>
	</tr>
				<?php
						break;
						?>
			<?php

					case "per" :
						?>
			<tr>

		<td align="center" valign="top" width="60%">
		<div id="div_eventos_personal"></div>
		</td>

		<td align="center" valign="top" width="40%">
		<div id="div_info_eventos"></div>
		</td>

	</tr>
	<tr>
		<td colspan="2">
		<div id="divPersonasContactoEvento" width="90%"></div>
		</td>
	</tr>
	
				<?php
						break;
						?>
				
			<?php

					default :
						?>
				<tr>

		<td align="center" valign="top" width="90%">

		<div id="div_lista_eventos"></div>

		</td>


	</tr>
				<?php
						break;
						?>

			<?php
				}
			} else {
				
				if(isset($_GET['list']) && $_GET['list']=="gafdip")
				{
					
					?>
			<tr>

				<td align="center" colspan="2">
		
				<table width='75%' border=0 class='table'>
					<tr>
						<td align='center'><iframe width=900 height=550
							src="eventos/subida/eventolist.php"></iframe>
				
				</table>
		
				</td>
		
			</tr>
	
				
				<?php 	
					
				}
				else
				{
				?>
				<tr>

		<td align="center" valign="top" width="90%">

		<div id="div_lista_eventos"></div>

		</td>


	</tr>
			<?php
				}
			}
			?>

			<tr>

		<td colspan="2" align="center"><?php
		include "includes/copyright.inc.php";
		?>	</td>

	</tr>

</table>

<div id="box" class="dialog"></div>

<div id="loading" class="loading"><br>

<img src="images/ajax-loader3.gif" /> <br>

<em>Procesando...</em></div>

		

		

		<?php
		if (! isset ( $eve_cod ) || $eve_cod < 0) {
			?>

		<script language="javascript" type="text/javascript">

			init();

		</script>

		<?php
		
		} 

		else 

		{
			
			if ($eve_cod > - 1 && $listar == "asis") {
				?>
					
					<script language="javascript" type="text/javascript">

						load_asistencia_eventos();

					</script> 

				<?php
			
			} else {
				if ($eve_cod > - 1 && $listar == "per") {
					
					?>
					
					<script language="javascript" type="text/javascript">
						
					load_personal_eventos();
						

					</script> 

				<?php
				}
				else
				{
					if ($eve_cod > - 1 && $listar == "gral") {
					
					?>
					
					<script language="javascript" type="text/javascript">
						
						load_gral_eventos();
						

					</script> 

					<?php
					
					}
					else {
						$msg = "No tiene permisos para CREAR o EDITAR un Evento!";
						
						echo "<script language=\"javascript\">";
						
						echo "setTimeout('xajax_msg_prohibited(\'$msg\',290,70,\'true\')',250);";
						
						echo "</script>";
					}
				}
			}
		
		}
		
		?>

		

<div id="div_dialog_msg" ></div>

</body>

</html>