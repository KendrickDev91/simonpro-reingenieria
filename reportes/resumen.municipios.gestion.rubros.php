<?php
	//error_reporting(E_ALL);
	error_reporting(0);
	session_start();
	
	$module_name=basename(__FILE__);
	
	
	if(isset($_GET["a"]))$gestion=$_GET["a"];
	if(isset($_GET["pro_pru_cod"]))$pro_pru_cod=$_GET["pro_pru_cod"];
	if(isset($_GET["pro_sru_cod"]))$pro_sru_cod=$_GET["pro_sru_cod"];
		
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
            
        $nombre_modulo="Reporte - Resumen Inversi&oacute;n por Municipios";		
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
				factory.printing.portrait = true;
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
        <table align="center" border="0" width="670px" cellpadding="0" cellspacing="0">
                        
            <?php if(isset($gestion)){ ?>
            <tr>
                <td align="center" valign="top">						
                    
					<table width='100%' class='table_box' border=0><tr>				
                    <td width="100%" style="color:#000000; font-size:16px; text-align:center"><strong>Res&uacute;men de Inversión por Municipios y Rubros<br><span id='sub_title' style="font-size:12px"></span></strong></td>					
                    </tr></table>
					
						<div id='no_print'>						
							<br>
							<form name="data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
								<table border="0" cellpadding="0" cellspacing="0"><tr>
									<td nowrap="nowrap" style="font-size:12px">
										Rubro:&nbsp;
									</td>
									<td>
										<select name="pro_pru_cod" onChange="document.data.submit();">
											<?php
												if($dbx->query("SELECT * FROM proyecto_rubro ORDER BY pru_nom ASC"))
												{
													while($dbx->get())
													{
														$selected="";
														if(isset($pro_pru_cod) && $pro_pru_cod==$dbx->field("pru_cod"))
															$selected="selected='selected'";
														elseif(!isset($pro_pru_cod))
															$pro_pru_cod=$dbx->field("pru_cod");
														echo "<option ".$selected." value='".$dbx->field("pru_cod")."'>".$dbx->field("pru_nom")."</option>";
													}
												}
											?>
										</select>
									</td>
									<?php if($pro_pru_cod!=2){ ?>
									<td>
										&nbsp;
									</td>
									<td nowrap="nowrap" style="font-size:12px">
										Sub Rubro:&nbsp;
									</td>
									<td>
										<select name="pro_sru_cod" onChange="document.data.submit();">
											<?php
												if($dbx->query("SELECT * FROM proyecto_rubro,sub_rubro WHERE pru_cod=sru_pru_cod AND pru_cod=".$pro_pru_cod." ORDER BY sru_nom ASC"))
												{
													while($dbx->get())
													{
														$selected="";
														if(isset($pro_sru_cod) && $pro_sru_cod==$dbx->field("sru_cod"))
															$selected="selected='selected'";
														elseif(!isset($pro_sru_cod))
															$pro_sru_cod=$dbx->field("sru_cod");
														echo "<option ".$selected." value='".$dbx->field("sru_cod")."'>".$dbx->field("sru_nom")."</option>";
													}
												}												
											?>
										</select>
										<?php //echo $db->sql; ?>
									</td>
									<?php 
										}
										else
										{
											$pro_sru_cod=1;
										}
										
										$sub_title="";
										$pru_nom=$dbx->getval("pru_nom","SELECT pru_nom FROM proyecto_rubro WHERE pru_cod=$pro_pru_cod");
										if($pro_pru_cod!=2)
										{
											if(isset($pro_sru_cod))
												$sru_nom=$dbx->getval("sru_nom","SELECT sru_nom FROM sub_rubro WHERE sru_cod=$pro_sru_cod");										
											else
												$sru_nom="";
											$sub_title="Tipo / Rubro: $pru_nom ($sru_nom) - Gestion: $gestion";
										}
										else
										{
											$sub_title="Tipo / Rubro: $pru_nom - Gestion: $gestion";
										}
										
										//echo $sub_title;
									?>
									<td>
										&nbsp;
									</td>
									<td nowrap="nowrap" style="font-size:12px">
										Gesti&oacute;n:&nbsp;
									</td>
									<td>
										<select name="a" onChange="document.data.submit();">
											<?php
												$year=date("Y");
												for($i=$year;$i>$year-10;$i--)
												{
													if($dbx->get("SELECT pro_cod FROM recursos,proyecto,financiador,municipio WHERE fin_mun_cod=mun_cod AND rec_fin_cod=fin_cod AND rec_pro_cod=pro_cod  AND (pro_fei LIKE '$i-%-%' OR pro_fef LIKE '$i-%-%') GROUP BY fin_cod"))
													{														
														$selected="";
														if(isset($gestion) && $gestion==$i)$selected="selected='selected'";
														echo "<option ".$selected." value=\"".$i."\">".$i."</option>";
													}
												}
											?>
										</select>
									</td>							
								</tr></table>
							</form>
							<br>
						</div>											
					
					<fieldset class="field_title" style="width:100%;border:1px solid #000000;">						
						<table width='100%' class='table_box' border=0><tr>
						<td width="100%" style="color:#333333; font-size:14px"><strong>&raquo; Datos de Inversi&oacute;n</strong></td>
						<td>
							<script language="javascript">
								function _viewinit()
								{
									document.getElementById("sub_title").innerHTML="<?php echo $sub_title;  ?>";
									document.getElementById("btn_print").style.display="none";
									viewinit();
									document.getElementById("sub_title").innerHTML="";
									document.getElementById("btn_print").style.display="";
								}
							</script>
							<div id="btn_print">
								<img src="<?php echo $str_path_inc; ?>images/impresora.gif" />&nbsp;<input onClick="_viewinit();" class='my_button' type='button' value='Imprimir'>
							</div>
						</td>
						</tr></table>												
					</fieldset>					
                    <table width='100%' class='table' border='0' cellpadding="0" cellspacing="0">
                        <tr><td align="center" valign="middle" style="border:1px solid #000000;">
                        <?php
						
							//$my_sql="SELECT mun_cod, mun_nom FROM proyecto, mun_pro, municipio WHERE mun_cod=mup_mun_cod AND mup_pro_cod=pro_cod AND (pro_fei LIKE '$gestion-%-%' OR pro_fef LIKE '$gestion-%-%') GROUP BY mun_cod ORDER BY mun_nom ASC";
							//$gestion=date("Y");
							include "data.resumen.municipios.gestion.rubros.php";
							
							echo $my_return;
							
							if(isset($gestion_data))
							{
								$name_gestion_data="gestion_data_".rand(1,99999);
								$_SESSION[$name_gestion_data]=$gestion_data;
							}
							
							//echo $name_gestion_data;	
						
						?>
	                    </td></tr>
                    </table>
                    
					<?php if(!isset($no_show_pie)){ ?>
					<tr>
						<td align="center" valign="top">						
							<br>
							<fieldset class="field_title" style="width:100%;border:1px solid #000000;">						
								<table width='100%' class='table_box' border=0><tr>
								<td width="100%" style="color:#333333; font-size:14px"><strong>&raquo; Gr&aacute;fico de Inversi&oacute;n</strong></td>			
								</tr></table>												
							</fieldset>
							<img src="../charts/resumen.municipios.gestion.php?ng=<?php echo $name_gestion_data; ?>&w=670&h=400"/>
						</td>
					</tr>        
					<?php } ?>
					
                    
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