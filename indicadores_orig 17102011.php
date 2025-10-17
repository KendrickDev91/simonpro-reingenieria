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


if (! isset ( $str_path_inc ) || $str_path_inc == "../")
	$str_path_inc = "";

require_once $str_path_inc . "includes/time_ini.inc.php";

require_once $str_path_inc . "includes/login_check.inc.php";

require_once $str_path_inc . "includes/libraries.inc.php";

require_once $str_path_inc . "includes/functions.proyecto.edit.inc.php";

require_once $str_path_inc . "eventos/funciones.comunes.php";

require_once $str_path_inc . "includes/var_config.inc.php";

require_once $str_path_inc . "functions/login_check.func.php";

require_once $str_path_inc . "modules/indicadores.global.php";

require_once $str_path_inc . "modules/componentes.global.php";



$xajax->processRequest ();

$xajax->printJavascript ();

?>



<html xmlns="http://www.w3.org/1999/xhtml">

<head>

	<?php
	
	include $str_path_inc . "includes/meta_tags.inc.php";
	
	require_once $str_path_inc . "includes/styles.inc.php";
	
	?>
	<script language="javascript" src="<?php echo $str_path_inc; ?>js/busqueda/SpryAssets/SpryCollapsiblePanel.js" type="text/javascript"></script>
	<link href="<?php echo $str_path_inc; ?>js/busqueda/SpryAssets/SpryCollapsiblePanel.css" type="text/css" rel="stylesheet" />		
	
	
	
</head>



<body topmargin="0" bottommargin="0" leftmargin="0" rightmargin="0">

	<?php
	require_once $str_path_inc . "includes/javascripts.inc.php";
	?>
	
	
	<script src="js/mootools-yui-compressed.js" type="text/javascript"></script>
	
	<script type="text/javascript" src="js/highcharts/highcharts.js"></script>
	
	<script type="text/javascript" src="js/highcharts/adapters/prototype-adapter.js"></script>
	
	<script type="text/javascript" src="js/highcharts/adapters/mootools-adapter.js"></script>
	<script type="text/javascript" src="js/highcharts/themes/grid.js"></script>
	<script type="text/javascript" src="js/highcharts/modules/exporting.js"></script> 
<!--	<script type="text/javascript" src="js/lightbox/jquery.lightbox-0.5.min.js"></script>-->
	

	
	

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
			
			<tr>

				<td align="center" colspan="2">
		
				<div style="width: 90%;">
				<div id="gral_componentes_div" class="gral-componentes"></div>
				<div id="gral_indicadores_div" class="gral-indicadores"></div>
				<div id="periodos_indicadores_div" class="periodos-indicadores"></div>
				</div>
				
				<div id="container_chart" style="width: 90%; height: 300px"></div>
		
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

<script language="javascript">

	init();
	function init()
	{
		xajax_load_Componentes_Global();
	 	//xajax_load_indicadores_global();
	 	
		

		
	}
	
			
</script>
<div id="dialog_msg" class="dialog"></div>
</body>

</html>

