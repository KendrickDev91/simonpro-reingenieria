<?php
//error_reporting ( 1 );
session_start ();

error_reporting ( E_ALL );
ini_set ( 'display_errors', true );
ini_set ( 'html_errors', false );

$module_name = basename ( __FILE__ );

if (! isset ( $str_path_inc ) || $str_path_inc == "../")
	$str_path_inc = "";

require_once $str_path_inc . "includes/time_ini.inc.php";

require_once $str_path_inc . "includes/libraries.inc.php";

require_once $str_path_inc . "includes/functions.login.inc.php";

require_once $str_path_inc . "includes/var_config.inc.php";

require_once $str_path_inc . 'lib/clsWorkDays.php';

$xajax->processRequest ();

$xajax->printJavascript ();

?>

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<?php

$nombre_modulo = "Control de Acceso";

include $str_path_inc . "includes/meta_tags.inc.php";

require_once $str_path_inc . "includes/styles.inc.php";

?>

</head>



<body  onload="frm_login.user.focus();" >

	<?php
	require_once $str_path_inc . "includes/javascripts.inc.php";
	
	?>

	<table width="100%" height="100%" border="0" align="center">
	<tr>
		<td align="center" valign="middle">

		<div id="div_error">&nbsp;</div>

		<br>

		<div id="div_login">

		<table border="0">
			<tr>
				<td width="250px">

				<fieldset><legend><span class="txt_title_12"><?php
				echo $nombre_sistema;
				?></span></legend>

				<form name="frm_login" id="frm_login" onSubmit="return false;">                    	

						<?php
						
						if (isset ( $_SESSION ["var_http_ref"] ) && $_SESSION ["var_http_ref"] != "")
							
							echo "<input type=\"hidden\" name=\"redirect\" value=\"" . $_SESSION ["var_http_ref"] . "\" />";
						
						else
							
							echo "<input type=\"hidden\" name=\"redirect\" value=\"\" />";
						
						?>

						<table>

					<tr>

						<td colspan="2" align="center"><img src="images/key_intro.gif"></td>

					</tr>

					<tr>

						<td><span class="txt_login">Usuario</span></td>

						<td><input
							onMouseOver="<?php
							my_tiptext ( "Ingrese su NOMBRE DE USUARIO" );
							?>"
							name="user" type="text"></td>

					</tr>

					<tr>

						<td><span class="txt_login">Contrase�a</span></td>

						<td><input
							onMouseOver="<?php
							my_tiptext ( "Ingrese su CONTRASE�A" );
							?>"
							name="pwd" type="password"></td>

					</tr>

					<tr>

						<td colspan="2" align="center"><input class="btn_normal"
							onMouseOver="<?php
							my_tiptext ( "Haga click aqu� para INGRESAR AL SISTEMA" );
							?>"
							type="submit" value="Ingresar"
							onClick="my_submit('login_check','frm_login');" /></td>

					</tr>

				</table>

				</form>

				</fieldset>

				</td>
			</tr>
		</table>

		<br>
		<br>

		<?php
		include "includes/copyright.inc.php";
		?>	

	
		
		</td>
	</tr>
</table>

<div id="box" class="dialog"></div>

<div id="loading" class="loading"><br>

<img src="images/ajax-loader3.gif" /> <br>

<em>Cargando...</em></div>

<script type="text/javascript"> $('#loading').hide();</script>
</body>

</html>

