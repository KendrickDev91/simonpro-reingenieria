
        	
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

if (isset ( $_GET ['pro_cod'] )) {
	
	$_SESSION ['pro_cod'] = $_GET ['pro_cod'];
	
	$pro_cod = $_GET ['pro_cod'];

} else {
	
	$pro_cod = - 1;

}

if (! isset ( $str_path_inc ) || $str_path_inc == "../")
	$str_path_inc = "";

require_once $str_path_inc . "includes/time_ini.inc.php";

require_once $str_path_inc . "includes/login_check.inc.php";

require_once $str_path_inc . "includes/libraries.inc.php";

require_once $str_path_inc . "includes/functions.proyecto.edit.inc.php";

require_once $str_path_inc . "modules/contactos.edit.func.php";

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

			 	
			 	xajax_cargar_edit_contactos();
			 	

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


		</table>

		</td>

	</tr>












	<tr>

		<td align="center" valign="top">

		<div id="divContactos"></div>

		</td>

	</tr>
	<tr>

		<td align="center" valign="top">

		<div id="divPersonasContacto"></div>

		</td>

	</tr>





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





<script language="javascript" type="text/javascript">

			init();

		</script>



</body>

</html>

