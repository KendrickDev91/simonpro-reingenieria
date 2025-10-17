<?php
error_reporting ( 0 );

/*error_reporting ( E_ALL );
ini_set ( 'display_errors', true );
ini_set ( 'html_errors', false );*/
session_start ();

$module_name = basename ( __FILE__ );

if (! isset ( $str_path_inc ) || $str_path_inc == "../")
	$str_path_inc = "";

require_once $str_path_inc . "includes/time_ini.inc.php";

require_once $str_path_inc . "includes/login_check.inc.php";

require_once $str_path_inc . "includes/libraries.inc.php";

require_once $str_path_inc . "includes/functions.index.inc.php";

require_once $str_path_inc . "includes/var_config.inc.php";

require_once $str_path_inc . "functions/login_check.func.php";

$xajax->processRequest ();

$xajax->printJavascript ();

?>

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<?php
	
	$nombre_modulo = "Página Principal";
	
	include $str_path_inc . "includes/meta_tags.inc.php";
	
	require_once $str_path_inc . "includes/styles.inc.php";
	
	?>
    <script language="javascript">
		function init()
		{
			setTimeout("xajax_load_proyecto()",100);
						setTimeout("xajax_search_proyecto2(\"activos\")",1);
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

		<td align="center" colspan="2">	
            	<?php
													
													include "includes/menu.inc.php";
													
													if (isset ( $_SESSION ["proyecto"] ["search"] )) 

													{
														
														$_SESSION ["proyecto"] ["search"] = " ";
														
														$_SESSION ["proyecto"] ["str_search"] = " ";
													
													}
													
													?>
            </td>

	</tr>

	<tr>

		<td align="center" valign="top" colspan="2">

		<div id="div_view"></div>

		</td>

	</tr>

	<tr>

		<td colspan="2" align="center"><?php
		include "includes/copyright.inc.php";
		?>	</td>

	</tr>

</table>



<div id="box" class="dialog"></div>

<div id="loading" class="loading" align="center" width="40px" height="40px" ><br>

<img src="images/ajax-loader3.gif" /> <br>

<em>Procesando...</em></div>
	
	<?php
	if (check_access_opc ( 25 ) == TRUE) {
		?>
	<script language="javascript" type="text/javascript">
		init();
	</script>
	<?php
	
	} 

	else 

	{
		
		$msg = "No tiene permisos para VISUALIZAR el Listado de Proyectos!";
		
		echo "<script language=\"javascript\">";
		
		echo "setTimeout('xajax_msg_prohibited(\'$msg\',290,70,\'true\')',250);";
		
		echo "</script>";
	
	}
	
	?>
	
</body>



</html>