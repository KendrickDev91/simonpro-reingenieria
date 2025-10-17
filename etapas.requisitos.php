<?php

error_reporting ( 0 );

session_start ();

$module_name = basename ( __FILE__ );

/**
 * no caeria mal un control a cerca de
 * los permisos que tiene este usuario para ver los datos del
 * proceso
 */

if (isset ( $_GET ['ppt_cod'] )) {
	
	$_SESSION ['process'] ['ppt_cod'] = $_GET ['ppt_cod'];
	
	$ppt_cod = $_GET ['ppt_cod'];

}

if (! isset ( $str_path_inc ) || $str_path_inc == "../")
	$str_path_inc = "";

require_once $str_path_inc . "includes/time_ini.inc.php";

require_once $str_path_inc . "includes/login_check.inc.php";

require_once $str_path_inc . "includes/libraries.inc.php";

require_once $str_path_inc . "includes/functions.etapa.requisito.php";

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
				setTimeout("xajax_load_etapas(<?php
				echo $ppt_cod;
				?>)",100);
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

	<!--  -->

	<tr>

		<td>

		<table border="0px" width="96%" align="center">

			<tr>
						<?php
						
						$_SESSION ["etapa_req_cod"] == 0;
						
						?>
				</tr>

		</table>

		</td>

	</tr>
		
		<?php
		if (isset ( $ppt_cod )) {
			?>
		<tr>

		<td align="center" valign="top" colspan="2">

		<fieldset class="field_title">

		<table width='100%' class='table_box' border=0>

			<tr>

				<td width="100%" style="color: #333333; font-size: 14px"><strong>&raquo;
				Administracion de Etapas del Proceso</strong></td>







			</tr>

		</table>

		</fieldset>

		<fieldset class="field_view2" style="width: 95%">

		<table align="center" border="0" cellpading=0 cellspacing=0
			width='98%' border="0">

			<tr>

				<td align='center' class="link_panel" valign="top">

				<div id="divEtapas"></div>

				</td>

			</tr>

			<tr>

				<td align='center' valign="top">

				<div id="divRequerimientos"></div>

				</td>

			</tr>

			<tr>

				<td align='center' valign="top">

				<div id="divDocumentosEtapas"></div>

				</td>

			</tr>

		</table>

		</fieldset>

		</td>

	</tr>
		<?php
		}
		?>
		<tr>

		<td colspan="2" align="center"><?php
		include "includes/copyright.inc.php";
		?>	</td>

	</tr>

</table>

<div id="box" class="dialog"></div>

<div id="div_dialog_msg" ></div>

<div id="loading" class="loading"><br>

<img src="images/ajax-loader3.gif" /> <br>

<em>Procesando...</em></div>
		
		<?php
		if (check_access_opc ( 49 ) == TRUE) {
			?>
		<script language="javascript" type="text/javascript">
			init();
		</script>
		<?php
		
		} 

		else 

		{
			
			$msg = "No tiene permisos para VISUALIZAR el Listado de Etapas del Proceso!";
			
			echo "<script language=\"javascript\">";
			
			echo "setTimeout('xajax_msg_prohibited(\'$msg\',290,70,\'true\')',250);";
			
			echo "</script>";
		
		}
		
		?>
</body>
</html>