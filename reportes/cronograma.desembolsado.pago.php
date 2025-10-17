<?php
	//error_reporting(E_ALL);
	error_reporting(0);
	session_start();
	
	$module_name=basename(__FILE__);
	
	
	if(isset($_GET["id"]))$pro_cod=$_GET["id"];	
	if(isset($_GET["p"]))$pag_cod=$_GET["p"];	
		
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
			
				$pag_nro=0;
				$pag_fep=$dbx->getval("pag_fep","SELECT pag_fep FROM pagos WHERE pag_cod=$pag_cod");
				$pag_mon=$dbx->getval("pag_mon","SELECT pag_mon FROM pagos WHERE pag_cod=$pag_cod");
				$mon_abr=$dbx->getval("mon_abr","SELECT mon_abr FROM pagos,moneda WHERE pag_mon_cod=mon_cod AND pag_cod=$pag_cod");
				
				if($dbx->query("SELECT pag_cod FROM pagos WHERE pag_pro_cod=$pro_cod ORDER BY pag_fep ASC, pag_cod ASC"))
				{
					while($dbx->get())
					{							
						$pag_nro++;
						if($dbx->field("pag_cod")==$pag_cod)
						{
							break;
						}							
					}
				}								
								
				include "header.inc.php"; 
			?>       
            
            <?php if(isset($pro_cod) && isset($pag_cod)){ ?>                     
            
            <tr>
                <td align="center" valign="top">						
                    <fieldset class="field_title" style="width:100%;border:1px solid #000000;">						
                        <table width='100%' class='table_box' border=0><tr>
                        <td width="100%" style="color:#333333; font-size:14px"><strong>&raquo; Gr&aacute;fico de Desembolso - Pago N&deg; <?php echo $pag_nro; ?></strong></td>			
                        </tr></table>												
                    </fieldset>
					<img src="../charts/cronograma.desembolsado.pago.php?id=<?php echo $pro_cod."&p=".$pag_cod ?>&w=900&h=400"/>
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