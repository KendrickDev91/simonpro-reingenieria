<?php
	//error_reporting(E_ALL);
	error_reporting(0);
	session_start();
	
	$module_name=basename(__FILE__);
	
	
	if(isset($_GET["id"]))$pro_cod=$_GET["id"];	
	if(isset($_GET["i"]))$inf_cod=$_GET["i"];	
		
	if(!isset($str_path_inc))$str_path_inc="../";
	require_once $str_path_inc."includes/time_ini.inc.php";
	require_once $str_path_inc."includes/login_check.inc.php";
	require_once $str_path_inc."includes/libraries.inc.php";
	require_once $str_path_inc."includes/functions.reportes.inc.php";
	require_once $str_path_inc."includes/var_config.inc.php";	
	
	require_once $str_path_inc."functions/login_check.func.php";
	$xajax->processRequest();
	$xajax->printJavascript();
	
	$dbx=new MySql();
	$dby=new MySql();	
	$dbx->paginate=FALSE;
	$dby->paginate=FALSE;
	

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<?php	
            
        $nombre_modulo="Reporte - Cronograma de Desembolsos";		
        include $str_path_inc."includes/meta_tags.inc.php";	
        require_once $str_path_inc."includes/styles.inc.php";
    ?>
    <script language="javascript" src="../js/printer.js"></script>
    <script type="text/javascript" language="jscript">
		var supported=false;
		function viewinit() 
		{
			if (factory.object) 
			{
				factory.printing.header = ""
				factory.printing.footer = "<?php echo $creditos_reportes; ?>";
				factory.printing.leftMargin = 20;
				factory.printing.topMargin = 20;
				factory.printing.rightMargin = 20;
				factory.printing.bottomMargin = 20;
				factory.printing.portrait = false;
				if(factory.printing.IsTemplateSupported())
				{
					supported=true;
				}
			}			
			myPreview();
			//window.close();
		}
		
	</script>
	<div style="display:none">
		<object id="factory" style="display:none"
			viewastext classid="clsid:1663ED61-23EB-11D2-B92F-008048FDD814"
			codebase="../lib/scriptx/smsx.cab#Version=6,3,435,20">
			<param name="PerUser" value="true">
			<param name="template" value="MeadCo://IE7" />
		</object>     
	</div>
    
    
</head>

<body topmargin="0" bottommargin="0" leftmargin="0" rightmargin="0">
	<?php require_once $str_path_inc."includes/javascripts.inc.php"; ?>
	
    <table border="0" align="center" width="100%"><tr><td width="100%">
        <table align="center" border="0" width="900px" cellpadding="0" cellspacing="0">
             
            <?php 

				$inf_nro=0;
				$inf_obs=$dbx->getval("inf_obs","SELECT inf_obs FROM informes WHERE inf_cod=$inf_cod");
				$inf_fei=$dbx->getval("inf_fei","SELECT inf_fei FROM informes WHERE inf_cod=$inf_cod");
				$inf_por=$dbx->getval("avance","SELECT SUM((ico_por/(100/ico_cro_por))) AS avance FROM icomponentes,informes  WHERE inf_pro_cod=$pro_cod AND inf_cod=$inf_cod AND ico_inf_cod=inf_cod GROUP BY inf_cod ORDER BY inf_fei ASC, inf_cod ASC");
				if($dbx->query("SELECT inf_cod FROM informes WHERE inf_pro_cod=$pro_cod ORDER BY inf_fei ASC, inf_cod ASC"))
				{
					while($dbx->get())
					{							
						$inf_nro++;
						if($dbx->field("inf_cod")==$inf_cod)
						{
							break;
						}							
					}
				}								
					
			
				include "header.inc.php"; 
			?>       
            
            <?php if(isset($pro_cod)){ ?>
            <tr>            	
                <td align="center" valign="top">						
                    <fieldset class="field_title" style="width:100%;border:1px solid #000000;">						
                        <table width='100%' class='table_box' border=0><tr>
                        <td width="100%" style="color:#333333; font-size:14px"><strong>&raquo; Gr&aacute;fico Cronograma Ejecutado</strong></td>			
						<td nowrap="nowrap" style="font-size:12px">
							<img src="../images/leyenda_componente.jpg"> Componentes
						</td>
						<td width="10px">&nbsp;</td>
						<td nowrap="nowrap" style="font-size:12px">
							<img src="../images/leyenda_actividad.jpg"> Actividades
						</td>
						<td width="10px">&nbsp;</td>
						<td nowrap="nowrap" style="font-size:12px">
							<img src="../images/leyenda_avance.jpg"> Avance
						</td>
						<td width="10px">&nbsp;</td>
                        </tr></table>												
                    </fieldset>
					<img src="../charts/cronograma.ejecutado.informe.php?id=<?php echo $pro_cod."&i=".$inf_cod; ?>&w=900&h=400"/>
                </td>
            </tr> 
            <tr>
            	<td align="left" valign="top" class="txt_normal">
                	<strong>Observaciones:</strong>
                    <?php echo $inf_obs; ?>
                </td>
            </tr>     
            <?php } ?>  
                                                        
        </table>
    </td></tr></table>
	</body>
    <script language="javascript">
		resizefull();
		//viewinit();		
    </script>  	
</html>