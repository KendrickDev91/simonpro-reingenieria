<?php

error_reporting ( 0 );

/*error_reporting ( E_ALL );
ini_set ( 'display_errors', true );
ini_set ( 'html_errors', false );*/

session_start ();

ob_implicit_flush ();

$module_name = basename ( __FILE__ );

if (! isset ( $str_path_inc ) || $str_path_inc == "../")
	$str_path_inc = "";

require_once $str_path_inc . "includes/time_ini.inc.php";

require_once $str_path_inc . "includes/libraries.inc.php";

require_once $str_path_inc . "includes/functions.panel.inc.php";

require_once $str_path_inc . "includes/var_config.inc.php";

require_once $str_path_inc . "includes/login_check.inc.php";

include_once  $str_path_inc . 'adicionales/funciones.comunes.php';

include_once $str_path_inc . 'adicionales/funciones.simon.report.php';

include_once $str_path_inc . 'adicionales/funciones.simon.generador.php';

include_once  $str_path_inc . 'adicionales/generador.reportes.php';

include_once $str_path_inc . 'modules/comun.componentes.func.php';



$xajax->processRequest ();



$xajax->printJavascript ();



?><html xmlns="http://www.w3.org/1999/xhtml"><head>
	<?php
	
	include $str_path_inc . "includes/meta_tags.inc.php";
	
	require_once $str_path_inc . "includes/styles.inc.php";
	
	?>	
	
	<script language="javascript" src="<?php echo $str_path_inc; ?>lib/dtree/dtree.js" type="text/javascript">
	</script>
</head><body topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0"	onLoad="xajax_is_logged();">
	<?php
	require_once $str_path_inc . "includes/javascripts.inc.php";
	?>		
	<?php
	
	if (check_access_opc ( 1 ) == FALSE) 

	{
		
		$msg = "No tiene permisos para VISUALIZAR el Panel de Configuraci&oacute;n!";
		
		echo "<script language=\"javascript\">";
		
		echo "setTimeout('xajax_msg_prohibited(\'$msg\',290,70,\'true\')',250);";
		
		echo "</script>";
		
		$no_load_user = TRUE;
	
	} 

	else 

	{
		
		?>
	<table border="0" cellpadding="0" cellspacing="0" align="center"	width="100%">
		<?php
		include "includes/header.gral.inc.php";
		?>
		<tr>		<td align="center" colspan="2">	
            	<?php
		
		include "includes/menu.inc.php";
		
		?>
            </td>	</tr>
        <?php
		if ($_GET ["menu"] > 1) {
			?>
		<tr>		<td align="center" colspan="2"			style="padding-top: 5px; padding-bottom: 5px;">		<fieldset			style="border: 1px solid #333333; width: 95%; padding: 5px 5px 5px 5px; vertical-align: middle">		<div id="div_search"></div>		</fieldset>		</td>	</tr>	<tr>		<td align="center" colspan="2">		<fieldset			style="border: 1px solid #333333; width: 95%; padding: 5px 5px 5px 5px;">		<div id="div_view"></div>		</fieldset>		</td>	</tr>	<tr>		<td align="center" colspan="2">		<fieldset			style="border: 1px solid #333333; width: 95%; padding: 5px 5px 5px 5px;">		<div id="div_pag"></div>		</fieldset>		</td>	</tr>	<tr>		<td colspan="2" align="center"><?php
			include "includes/copyright.inc.php";
			?>	</td>	</tr>
			
	<?php
		}
		?>
	
	<?php
		if ($_GET ["menu"] == 1) {
			?>

	       <?php
			
			if (! isset ( $_GET ["list"] )) {
				
				$_GET ["list"] = "ate";
			
			}
			
			switch (strtolower ( $_GET ["list"] )) 

			{
				case "evetip" :
					$load = "phpmaker/evento_tipolist.php";
					break;
				
				case "bet" :
					$load = "phpmaker/beneficiario_tipolist.php";
					break;
				
				case "tib" :
					$load = "phpmaker/beneficio_tipolist.php";
					break;
				
				case "coa" :
					$load = "phpmaker/contacto_arealist.php";
					break;
				
				case "cca" :
					$load = "phpmaker/contacto_categorialist.php";
					break;
				
				case "cco" :
					$load = "phpmaker/contactolist.php";
					break;
				
				case "cpe" :
					$load = "phpmaker/contacto_personalist.php";
					break;
				
				case "cpc" :
					$load = "phpmaker/contactopersona_contactolist.php";
					break;
				
				case "csu" :
					$load = "phpmaker/contacto_subarealist.php";
					break;
					
				case "csc" :
					$load = "phpmaker/contacto_subcategorialist.php";
					break;
				
				case "ere" :
					$load = "phpmaker/etapa_requisitoslist.php";
					break;
				
				case "fti" :
					$load = "phpmaker/financiamiento_tipolist.php";
					break;
				
				case "tif" :
					$load = "phpmaker/tipo_financiadorlist.php";
					break;
				
				case "pet" :
					$load = "phpmaker/proceso_etapalist.php";
					break;
				
				case "pti" :
					$load = "phpmaker/proceso_tipolist.php";
					break;
				
				case "pci" :
					$load = "phpmaker/proyecto_ciclolist.php";
					break;
				
				case "cad" :
					$load = "phpmaker/cadenalist.php";
					break;
					
				case "cmp" :
					$load = "phpmaker/componentelist.php";
					break;
				
				case "com" :
					$load = "phpmaker/comunidadlist.php?cmd=resetall";
					break;
				
				case "pai" :
					$load = "phpmaker/paislist.php";
					break;	
					
				case "dep" :
					$load = "phpmaker/departamentolist.php";
					break;
				
				case "mun" :
					$load = "phpmaker/municipiolist.php?cmd=resetall";
					break;
				
				case "pro" :
					$load = "phpmaker/programalist.php";
					break;
				
				case "prov" :
					$load = "phpmaker/provincialist.php?cmd=resetall";
					break;
				
				case "prot" :
					$load = "phpmaker/proyecto_tipolist.php";
					break;
				
				case "procom" :
					$load = "phpmaker/componentelist.php";
					break;
				
				case "sube" :
					$load = "phpmaker/subestadolist.php";
					break;
				
				case "uni" :
					$load = "phpmaker/unidadlist.php";
					break;
				
				case "ate" :
					$load = "phpmaker/area_tematicalist.php";
					break;
					
				case "gre" :
					$load_xajax = "xajax_getGeneratorTableReport();";
					break;
					
				case "igl" :
					$load = "phpmaker/indicador_globallist.php";
					break;
				
				case "lac" :
					$load = "phpmaker/listaactividadlist.php";
					break;
				case "peri" :
					$load = "phpmaker/periodicidadlist.php";
					break;
				/*case "icom" :
					$load = "phpmaker/indicadorcomponentelist.php";
					break;*/
				
				case "login" :
					$load = "phpmaker/login.php";
					break;
				
				case "logout" :
					$load = "phpmaker/logout.php";
					break;
				
				default :
					
					msgbox ( "Módulo no encontrado!" );
					
					history_back ();
					
					break;
			
			}
			
			?>
				<tr>		<td align="center" colspan="2">		<table width='75%' border=0 class='table'>			<tr>				<td align='center'>
				<?php if($_GET['list']=="gre"){?>
				<div id="contenedor_chart_reportes">
				<div id="contenedor_generador_reportes">
				<script language="javascript" type="text/javascript">

				<?php echo $load_xajax;?>

			</script>
				
				</div>
				<?php }else{?>
				<iframe width=700 height=550					src="<?php
					print ( $load );
			?>"></iframe>
			<?php }?>			</td>
		</tr>		</table>		</td>	</tr>	<tr>		<td colspan="2" align="center"><?php
			include "includes/copyright.inc.php";
			?>	</td>	</tr>
	       
	<?php
		}
		?>
	
	</table>
	<?php
	}
	?>
	<div id="box" class="dialog"></div><div id="loading" class="loading"><br><img src="images/ajax-loader3.gif" /> <br><em>Procesando...</em></div>
	<?php
	
	if (! isset ( $no_load_user ) && isset ( $_GET ["list"] ) && $_GET ["menu"] > 1) 

	{
		
		switch (strtolower ( $_GET ["list"] )) 

		{
			
			case "fin" :
				$load_xajax = "xajax_load_financiador()";
				break;
			
			case "eje" :
				$load_xajax = "xajax_load_ejecutor()";
				break;
			
			case "tec" :
				$load_xajax = "xajax_load_tecnico()";
				break;
			
			case "fis" :
				$load_xajax = "xajax_load_fiscal()";
				break;
			
			case "tid" :
				$load_xajax = "xajax_load_tipo_documento()";
				break;
			
			case "mon" :
				$load_xajax = "xajax_load_monedas()";
				break;
			
			case "tio" :
				$load_xajax = "xajax_load_tipo_objeto()";
				break;
				
			case "back" :
				$load_xajax = "xajax_load_backup_db()";
				break;
			
			case "obj" :
				$load_xajax = "xajax_load_objeto()";
				break;
			
			case "opc" :
				$load_xajax = "xajax_load_opciones()";
				break;
			
			case "gru" :
				$load_xajax = "xajax_load_grupo()";
				break;
				
			case "res_proy" :
				$load_xajax = "xajax_asignar_responsables()";
				break;
				
			
			
			case "usu" :
				$load_xajax = "xajax_load_usuarios()";
				break;
			
			default :
				
				msgbox ( "Módulo no encontrado!" );
				
				history_back ();
				
				break;
		
		}
		
		?>
	
			<script language="javascript" type="text/javascript">
				setTimeout("<?php echo $load_xajax;?>",10);
				
			</script>
	<?php
	}
	?>
	<div id="debug"></div>
<script language="javascript" type="text/javascript">
	$('#loading').hide();
</script></body></html>