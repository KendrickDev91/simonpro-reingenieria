<?php
/*error_reporting ( E_ALL );
ini_set ( 'display_errors', true );
ini_set ( 'html_errors', false );*/
error_reporting ( 0 );
session_start ();

$module_name = basename ( __FILE__ );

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

require_once $str_path_inc . "includes/var_config.inc.php";

require_once $str_path_inc . "misreportes/reportes.phpreport.php";

require_once $str_path_inc . "misreportes/reportes.contactos.func.php";

require_once $str_path_inc . "functions/login_check.func.php";

include_once $str_path_inc . "includes/php_functions.inc.php";

require_once $str_path_inc . "adicionales/simon_report.php";

include_once  $str_path_inc . 'adicionales/funciones.comunes.php';

include_once $str_path_inc . "adicionales/funciones.simon.report.php";

require_once $str_path_inc . "adicionales/TypeTotalTableReport.php";

require_once $str_path_inc . "extras/graficas/splash.graficos.php";

require_once $str_path_inc . "extras/graficas/scripts.graficos.php";

$xajax->processRequest ();

$xajax->printJavascript ();

?>



<html xmlns="http://www.w3.org/1999/xhtml">

<head>



	<?php
	
	include $str_path_inc . "includes/meta_tags.inc.php";
	
	require_once $str_path_inc . "includes/styles.inc.php";
	
	
	borrarSessionConsultas();
	?>



<script language="javascript">

			function init()
			{
				xajax_cargar_menu_reportes();
			}

			
</script>


<!--<script type="text/javascript" src="https://getfirebug.com/firebug-lite-debug.js"></script>-->

</head>



<body topmargin="0" bottommargin="0" leftmargin="0" rightmargin="0">



	<?php
	require_once $str_path_inc . "includes/javascripts.inc.php";
	unset($_SESSION ["current_search"]);
	
	unset($_SESSION["especiales"]);
	?>
	
	
	<script src="js/mootools-yui-compressed.js" type="text/javascript"></script>
	
	<script type="text/javascript" src="js/highcharts/highcharts.js"></script>
	
	<script type="text/javascript" src="js/highcharts/adapters/prototype-adapter.js"></script>
	
	<script type="text/javascript" src="js/highcharts/adapters/mootools-adapter.js"></script>
	<script type="text/javascript" src="js/highcharts/themes/grid.js"></script>
	<script type="text/javascript" src="js/highcharts/modules/exporting.js"></script> 
	
	
<center>
		<table border="0" width="100%" cellpadding="0" cellspacing="0">

		<?php
		include "includes/header.gral.inc.php";
		?>

			

			<tr>

		<td colspan="2" align="center" valign="top" id="no_print1">

		

				<?php
				include "includes/menu.inc.php";
				?>

		 		</td>

	</tr>


	<tr>

		<td align="center" valign="top" id="no_print2">
			
		<div id="divReportesMenu"></div>

		</td>

	</tr>
	<tr><td align="center" valign="top">
	<?php $path="extras/graficas/images/";?>
			<div id='gallery'>
			    <ul>
			        <li>
			            <a href='#' onClick='xajax_splash(1)'>
			                <img src='<?php echo $path;?>thumb_image1.jpg' width='72' height='72' alt='' />
			                
			            </a>
			            <br><strong style=" font-size: 8;">Porcentajes</strong>
			            
			        </li>
			        <li>
			            <a href='#' onClick='xajax_splash(2)'>
			                <img src='<?php echo $path;?>thumb_image2.jpg' width='72' height='72' alt='' />
			            </a>
						<br><strong style=" font-size: 8;">Ejec.Financiera</strong>	             
			        </li>
			        <li>
			           <a href='#' onClick='xajax_splash(3)'>
			                <img src='<?php echo $path;?>thumb_image3.jpg' width='72' height='72' alt='' />
			            </a>
			            <br><strong style=" font-size: 8;">%Financiero</strong>
			        </li>
			        <li>
			            <a href='#' onClick='xajax_splash(4)'>
			                <img src='<?php echo $path;?>thumb_image4.jpg' width='72' height='72' alt='' />
			            </a>
			            <br><strong style=" font-size: 8;">Prog.por Municipio</strong>
			        </li>
			        <li>
			            <a href='#' onClick='xajax_splash(5)'>
			                <img src='<?php echo $path;?>thumb_image5.jpg' width='72' height='72' alt='' />
			            </a>
			            <br><strong style=" font-size: 8;">Prog.por Comunidad</strong>
			        </li>
			    </ul>
			</div>
	</td></tr>





	<tr>

		<td align="center" valign="top">

		<div id="divReportes"></div>
		
		

	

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
	</center>
</body>



</html>