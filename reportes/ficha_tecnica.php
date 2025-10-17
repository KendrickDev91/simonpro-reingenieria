<?php
	error_reporting(E_ALL);
	//error_reporting(0);
	session_start();
	
	$module_name=basename(__FILE__);
	
	
	if(isset($_GET["id"]))$pro_cod=$_GET["id"];	
		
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
            
        $nombre_modulo="Reporte - Ficha T&eacute;cnica";		
        include $str_path_inc."includes/meta_tags.inc.php";	
        require_once $str_path_inc."includes/styles.inc.php";
    ?>
    <STYLE>H1.SaltoDePagina { PAGE-BREAK-AFTER: always }</STYLE>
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
		   <!-- <param name="template" value="MeadCo://IE7" />-->
		</object>     
	</div>
    
    
</head>

<body topmargin="0" bottommargin="0" leftmargin="0" rightmargin="0">
	<?php require_once $str_path_inc."includes/javascripts.inc.php"; ?>
	
    <table border="0" align="center" width="100%"><tr><td width="100%" valign="top">
        <table align="center" border="0" width="670px" cellpadding="0" cellspacing="0">
             
            <tr>
                <td align="center" valign="top">
                    <table width='100%' class='table_box' border=0><tr>				
                    <td width="100%" style="color:#000000; font-size:16px; text-align:center"><strong>FICHA T&Eacute;CNICA</strong></td>
                    </tr></table>											
                    <?php
            
                        if(isset($pro_cod) && $dbx->get("SELECT * FROM proyecto,ejecutor, moneda, proyecto_rubro, sub_rubro, proyecto_estado WHERE pro_sru_cod=sru_cod AND pro_pre_cod=pre_cod AND pro_pru_cod=pru_cod AND pro_mon_cod=mon_cod AND pro_eje_cod=eje_cod AND pro_cod=$pro_cod"))
                        {
                            $pro_nom=$dbx->field("pro_nom");
                            $pro_fei=$dbx->field("pro_fei");
                            $pro_fef=$dbx->field("pro_fef");
                            $pro_mon=$dbx->field("pro_mon");
                            $pro_mon_cod=$dbx->field("pro_mon_cod");
                            $mon_abr=$dbx->field("mon_abr");
							$pru_nom=$dbx->field("pru_nom");
							$sru_nom=$dbx->field("sru_nom");
							$pre_nom=$dbx->field("pre_nom");
                            $pro_eje_cod=$dbx->field("pro_eje_cod");
                            $pro_tie=$dbx->field("pro_tie");
                            $pro_obs=$dbx->field("pro_des");
							$pro_pre_cod=$dbx->field("pro_pre_cod");
                            $pro_tec_cod=$dbx->field("pro_tec_cod");
                            $pro_fis_cod=$dbx->field("pro_fis_cod");
                            $proyecto_func="xajax_edit_proyecto($pro_cod);";
							
							$pro_gex=$dbx->field("pro_gex");
							$pro_gey=$dbx->field("pro_gey");
							$pro_gez=$dbx->field("pro_gez");
							$pro_met=$dbx->field("pro_met");
							$pro_obp=$dbx->field("pro_obp");
							$pro_obe=$dbx->field("pro_obe");
							$pro_mai=$dbx->field("pro_mai");
							$pro_jus=$dbx->field("pro_jus");
							$pro_res=$dbx->field("pro_res");
							$pro_mot=$dbx->field("pro_mot");
                        }                        
                    ?> 
                        <fieldset class="field_title" style="width:100%;border:1px solid #000000;">												
                            <table width='100%' class='table_box' border=0><tr>				
                            <td width="100%" style="color:#333333; font-size:14px"><strong>&raquo; Datos del Proyecto</strong></td>
                            <td><div id='no_print'><img src="../images/impresora.gif" />&nbsp;<input id='no_print' onClick="viewinit();" class='my_button' type='button' value='Imprimir'></div></td>
                            </tr></table>											
                        </fieldset>			
                        <fieldset class="field_view2" style="width:100%">
                            <table cellpading=0 cellspacing=0 width='98%' border=0>
                                <tr>
                                    <td align='center' class="link_panel" valign="top">
                                        <table border="0" width="100%">
                                            <tr>
                                                <td width="170px" nowrap="nowrap" class="txt_normal"><strong>Nombre del Proyecto</strong></td>
                                                <td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>
                                                <td nowrap="nowrap" class="txt_normal"><strong><?php echo $pro_nom; ?></strong></td>
                                            </tr>
                                            <tr>
                                                <td nowrap="nowrap" class="txt_normal"><strong>Tipo de Proyecto</strong></td>
                                                <td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>
                                                <td align='left' class="txt_normal">
                                                    <?php 
                                                        echo $pru_nom." (".$sru_nom.")";										
                                                    ?>
                                                </td>																														
                                            </tr>
                                            
                                             <tr>
                                                <td nowrap="nowrap" class="txt_normal"><strong>Estado del Proyecto</strong></td>
                                                <td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>
                                                <td align='left' class="txt_normal">
                                                    <?php 
                                                        echo $pre_nom;											
                                                    ?>
                                                </td>																														
                                            </tr>
                                            
                                            
                                            <?php if($pro_pre_cod==2 || $pro_pre_cod==3){ ?>
                                           <tr>
                                           		<?php if($pro_pre_cod==2){ ?>
                                                	<td nowrap="nowrap" class="txt_normal" valign="top"><strong>Motivo de Suspensi&oacute;n</strong></td>
                                                <?php }else{ ?>
                                                	<td nowrap="nowrap" class="txt_normal" valign="top"><strong>Motivo de Anulaci&oacute;n</strong></td>
                                                <?php } ?>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>:</strong></td>
                                                <td class="txt_normal" colspan="3">
                                                  	<p align="justify">
                                                    <?php
                                                        echo nl2br($pro_mot);
                                                    ?>
                                                    </p>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                            
                                                   
                                            <tr>
                                                <td nowrap="nowrap" class="txt_normal"><strong>Monto inicial</strong></td>
                                                <td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>
                                                <td align='left' class="txt_normal">
                                                    <?php 
                                                        echo my_format($pro_mon);
                                                        echo "&nbsp;";
                                                        if($dbx->get("SELECT * FROM moneda WHERE mon_cod=$pro_mon_cod ORDER BY mon_nom ASC"))
                                                        {
                                                            $mon_abr=$dbx->field("mon_nom");				
															echo $mon_abr;
                                                        }												
                                                    ?>
                                                </td>																														
                                            </tr>
											
											<?php if($dbx->get("SELECT SUM(rec_mon) AS rec_mon FROM recursos WHERE NOT rec_cad_cod IS NULL AND rec_pro_cod=$pro_cod")){ ?>
											
											<tr>
                                                <td nowrap="nowrap" class="txt_normal"><strong>Monto ordenes de cambio</strong></td>
                                                <td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>
                                                <td align='left' class="txt_normal">
                                                    <?php 
														$mon_adicional=$dbx->field("rec_mon");
                                                        echo my_format($mon_adicional);	
														echo "&nbsp;";
														echo $mon_abr;										
                                                    ?>
                                                </td>																														
                                            </tr>
											
											<tr>
                                                <td nowrap="nowrap" class="txt_normal"><strong>Monto total</strong></td>
                                                <td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>
                                                <td align='left' class="txt_normal">
                                                    <?php 
                                                        echo "<b>".my_format($pro_mon+$mon_adicional)."</b>";	
														echo "&nbsp;";
														echo "<b>".$mon_abr."</b>";										
                                                    ?>
                                                </td>																														
                                            </tr>
											
											<?php } ?>
																													
                                            <tr>
                                                <td nowrap="nowrap" class="txt_normal"><strong>Empresa Ejecutora</strong></td>
                                                <td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>
                                                <td nowrap="nowrap" class="txt_normal" colspan="3">
                                                    <?php
                                                        if(isset($pro_eje_cod) && $dbx->get("SELECT * FROM ejecutor WHERE eje_cod=$pro_eje_cod ORDER BY eje_rso ASC"))
                                                        {
                                                           echo $dbx->field("eje_rso");
                                                        }
                                                    ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td nowrap="nowrap" class="txt_normal"><strong>Tipo de Ejecución</strong></td>
                                                <td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>
                                                <td nowrap="nowrap" class="txt_normal" colspan="3">
                                                    <?php
                                                        $m_tie[]="Municipio - Contratista";
                                                        $m_tie[]="Municipio - Directo";
                                                        $m_tie[]="MMCC - Contratista";
                                                        
                                                        for($i=0;$i<count($m_tie);$i++)
                                                        {
                                                            if(isset($pro_tie) && $pro_tie==$m_tie[$i])
                                                            {
                                                                echo $m_tie[$i];
                                                            }
                                                        }
                                                    ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td nowrap="nowrap" class="txt_normal"><strong>Supervisor Asignado</strong></td>
                                                <td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>
                                                <td nowrap="nowrap" class="txt_normal" colspan="3">
                                                    <?php
                                                        if(isset($pro_tec_cod) && $dbx->get("SELECT * FROM tecnicos WHERE tec_cod=$pro_tec_cod ORDER BY tec_app ASC"))
                                                        {
                                                            echo get_name($dbx->field("tec_app"),$dbx->field("tec_apm"),$dbx->field("tec_nom"));
                                                        }
                                                    ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td nowrap="nowrap" class="txt_normal"><strong>Supervisor Externo</strong></td>
                                                <td nowrap="nowrap" class="txt_normal"><strong>:</strong></td>
                                                <td nowrap="nowrap" class="txt_normal" colspan="3">
                                                    <?php
                                                        if(isset($pro_fis_cod) && $dbx->get("SELECT * FROM fiscal WHERE fis_cod=$pro_fis_cod ORDER BY fis_nom ASC"))
                                                        {
                                                            echo $dbx->field("fis_nom");                                                    
                                                        }
                                                    ?>
                                                </td>
                                            </tr>
                                            
											<tr>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>Ubicaci&oacute;n Geogr&aacute;fica</strong></td>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>:</strong></td>
                                                <td class="txt_normal" colspan="3">
	                                                <p align="justify">
														<!--<strong>X:</strong> <?php echo $pro_gex; ?>
														<strong>Y:</strong> <?php echo $pro_gey; ?>
														<strong>Z:</strong> <?php echo $pro_gez; ?>-->
														<?php echo "LS: ".$pro_gex; ?>, <?php echo "LO: ".$pro_gey; ?>, <?php echo $pro_gez." m.s.n.m"; ?>
                                                    </p>
                                                </td>
                                            </tr>
											
                                            <tr>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>Descripci&oacute;n</strong></td>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>:</strong></td>
                                                <td class="txt_normal" colspan="3">
                                                    <?php
                                                        echo nl2br($pro_obs)."<br><br>";
                                                    ?>
                                                </td>
                                            </tr>
                                                                                                                                    
                                            <tr>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>Grupo Meta</strong></td>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>:</strong></td>
                                                <td class="txt_normal" colspan="3">
                                                	<p align="justify">
                                                    <?php
                                                        echo nl2br($pro_met)."<br><br>";
                                                    ?>
                                                    </p>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>Objetivo Principal</strong></td>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>:</strong></td>
                                                <td class="txt_normal" colspan="3">
                                                	<p align="justify">
                                                    <?php
                                                        echo nl2br($pro_obp)."<br><br>";
                                                    ?>
                                                    </p>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>Objetivos Espec&iacute;ficos</strong></td>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>:</strong></td>
                                                <td class="txt_normal" colspan="3">
                                                	<p align="justify">
                                                    <?php
                                                        echo nl2br($pro_obe)."<br><br>";
                                                    ?>
                                                    </p>
                                                </td>
                                            </tr>
                                             <tr>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>Justificaci&oacute;n</strong></td>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>:</strong></td>
                                                <td class="txt_normal" colspan="3">
                                                	<p align="justify">
                                                    <?php
                                                        echo nl2br($pro_jus);
														if($pro_pre_cod==4) echo "<br><br>";
                                                    ?>
                                                    </p>
                                                </td>
                                            </tr>
                                            <?php if($pro_pre_cod==4){ ?>
                                           <tr>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>Resultados Obtenidos</strong></td>
                                                <td nowrap="nowrap" class="txt_normal" valign="top"><strong>:</strong></td>
                                                <td class="txt_normal" colspan="3">
                                                  	<p align="justify">
                                                    <?php
                                                        echo nl2br($pro_res);
                                                    ?>
                                                    </p>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                            											
                                        </table>
                                    </td>							
                                </tr>                                
                            </table>
                        </fieldset>	
                        <br>
                </td>
            </tr>
		</table>
        <H1 class=SaltoDePagina> </H1><br>
        <table align="center" border="0" width="670px" cellpadding="0" cellspacing="0">                      
            <tr>
                <td align="center"  valign="top">
                                                        
                    <fieldset class="field_title" style="width:100%;border:1px solid #000000;">						
                        <table width='100%' class='table_box' border=0><tr>
                        <td width="100%" style="color:#333333; font-size:14px"><strong>&raquo; Ubicaci&oacute;n Pol&iacute;tica</strong></td>			
                        </tr></table>												
                    </fieldset>	
                    
                     <table width='100%' class='table' border='0' cellpadding="0" cellspacing="0">
                        <tr><td align="center" valign="middle" style="border:1px solid #000000;">
                        <?php
						
							$my_return="";
							$my_return.="<table width='100%' cellpadding='3' class='table' border='0'>";							
							if($dby->query("SELECT mun_nom,prv_nom,dep_nom FROM mun_pro, municipio, provincia, departamento WHERE mup_dep_cod=dep_cod AND mup_prv_cod=prv_cod AND mup_mun_cod=mun_cod AND mup_pro_cod=".$pro_cod." ORDER BY mun_nom ASC"))
							{
								$my_return.="<tr><th align='center'><strong>Municipio</strong></th><th align='center'><strong>Provincia</strong></th><th align='center'><strong>Departamento</strong></th></tr>";
								while($dby->get())
								{	
									$my_return.="<tr><td nowrap='nowrap' align='center'>".$dby->field("mun_nom")."</td>";								
									$my_return.="<td nowrap='nowrap' align='center'>".$dby->field("prv_nom")."</td>";
									$my_return.="<td nowrap='nowrap' align='center'>".$dby->field("dep_nom")."</td></tr>";						
								}
							}
							else
							{
								$my_return.="<tr><td nowrap='nowrap' colspan='3'>No se han seleccionado municipios</td></tr>";
							}
							$my_return.="</table>";
							
							echo $my_return;
						
						?>
	                    </td></tr>
                    </table>
                    <br>
                
                </td>
            </tr>
            
            <tr>
                <td align="center"  valign="top">
                                                        
                    <fieldset class="field_title" style="width:100%;border:1px solid #000000;">					
                        <table width='100%' class='table_box' border=0><tr>
                        <td width="100%" style="color:#333333; font-size:14px"><strong>&raquo; Financiamiento</strong></td>			
                        </tr></table>												
                    </fieldset>	
                    
                    <table width='100%' class='table' border='0' cellpadding="0" cellspacing="0">
                         <tr><td align="center" valign="middle" style="border:1px solid #000000;">
                        <?php
                           
                                 
                                $my_return="";
                                                                
								$my_return.="<table width='100%' border='0' class='table'>\n";
								$my_return.="<table class=\"table\" width=\"100%\">";
								$my_return.="<tr>";
								$my_return.="<th width='35px' align=\"center\" class=\"txt_normal\"><strong>N&deg;</strong></th>";
								$my_return.="<th width='270px' align=\"center\" class=\"txt_normal\"><strong>Financiador</strong></th>";
								$my_return.="<th width='120px' align=\"center\" class=\"txt_normal\"><strong>Monto</strong></th>";
								$my_return.="<th width='70px' align=\"center\" class=\"txt_normal\"><strong>%</strong></th>";
								$my_return.="<th width='100px' align=\"center\" class=\"txt_normal\"><strong>Tipo</strong></th>";                                   
                                $my_return.="</tr>";
								
								if($dbx->query("SELECT * FROM recursos, financiador, tipo_recurso, moneda, proyecto WHERE rec_cad_cod IS NULL AND rec_pro_cod=$pro_cod AND rec_fin_cod=fin_cod AND rec_tir_cod=tir_cod AND rec_mon_cod=mon_cod AND rec_pro_cod=pro_cod ORDER BY pro_cod DESC, fin_nom ASC"))
								{	
																
									$total_monto=0;
									$total_porcien=0;
									$moneda_abr="";
									$n=1;
									
									while($dbx->get())
									{
									
										$moneda_abr=$dbx->field("mon_abr");
										$total_monto+=$dbx->field("rec_mon");
										$total_porcien+=(100*$dbx->field("rec_mon"))/$dbx->field("pro_mon");
										
					
										$my_return.="<tr>";
										$my_return.="<td align='center'>".$n++."</td>";
										$my_return.="<td align='left'>".$dbx->field("fin_nom")."</td>";
										$my_return.="<td align='right'>".my_format($dbx->field("rec_mon"))." ".$dbx->field("mon_abr")."</td>";
										$my_return.="<td align='right'>".my_round((100*$dbx->field("rec_mon"))/$dbx->field("pro_mon"))."%</td>";
										$my_return.="<td align='center'>".$dbx->field("tir_nom")."</td>";
										$my_return.="</tr>";
					
									}			
					
									$my_return.="<tr>";
									$my_return.="<td style='border:0px;' colspan='2' align='right'><strong>Total</strong></td>";
									$my_return.="<td align='right'><strong>".my_format($total_monto)." ".$moneda_abr."</strong></td>";
									$my_return.="<td align='right'><strong>".my_round($total_porcien)."%</strong></td>";
									$my_return.="</tr>";					
								}
								
								else
								{
									$my_return="<table width='100%' border='0' class='table'><tr><td>No se han agregado recursos financieros.</td></tr>";
								}
								$my_return.="</table>";
                                    
                                                
                                    if($dbx->query("SELECT * FROM recursos, financiador, tipo_recurso, moneda, proyecto WHERE NOT rec_cad_cod IS NULL AND rec_pro_cod=$pro_cod AND rec_fin_cod=fin_cod AND rec_tir_cod=tir_cod AND rec_mon_cod=mon_cod AND rec_pro_cod=pro_cod ORDER BY pro_cod DESC, fin_nom ASC"))
                                    {	
                                    
                                        $my_return.="<table width='100%' border='0' class='table'><tr><th style=\"text-align:left;\">&nbsp;<strong>Recursos Adicionales</strong></th></tr></table>";
                                    
                                    
                                        $my_return.="<table width='100%' border='0' class='table'>\n";
                                        $my_return.="<table class=\"table\" width=\"100%\">";
                                        $my_return.="<tr>";
                                        $my_return.="<th width='35px' align=\"center\" class=\"txt_normal\"><strong>N&deg;</strong></th>";
                                        $my_return.="<th width='270px' align=\"center\" class=\"txt_normal\"><strong>Financiador</strong></th>";
                                        $my_return.="<th width='120px' align=\"center\" class=\"txt_normal\"><strong>Monto</strong></th>";
                                        $my_return.="<th width='70px' align=\"center\" class=\"txt_normal\"><strong>%</strong></th>";
                                        $my_return.="<th width='100px' align=\"center\" class=\"txt_normal\"><strong>Tipo</strong></th>";
                                                                                
                                        $total_total_monto=0;
                                        $total_total_porcien=0;
                                        
                                        $total_total_monto+=$total_monto;
                                        $total_total_porcien+=$total_porcien;
                                                                    
                                        $total_monto=0;
                                        $total_porcien=0;
                                        $moneda_abr="";
                                        $n=1;
                                        
                                        while($dbx->get())
                                        {
                                        
                                            $moneda_abr=$dbx->field("mon_abr");
                                            $total_monto+=$dbx->field("rec_mon");
                                            $total_porcien+=(100*$dbx->field("rec_mon"))/$dbx->field("pro_mon");
                                            
                        
                                            $my_return.="<tr>";
                                            $my_return.="<td align='center'>".$n++."</td>";
                                            $my_return.="<td align='left'>".$dbx->field("fin_nom")."</td>";
                                            $my_return.="<td align='right'>".my_format($dbx->field("rec_mon"))." ".$dbx->field("mon_abr")."</td>";
                                            $my_return.="<td align='right'>".my_round((100*$dbx->field("rec_mon"))/$dbx->field("pro_mon"))."%</td>";
                                            $my_return.="<td align='center'>".$dbx->field("tir_nom")."</td>";                                          
                                            $my_return.="</tr>";
                        
                                        }			
                                        
                                        $total_total_monto+=$total_monto;
                                        $total_total_porcien+=$total_porcien;
                                        
                                        $my_return.="<tr>";
                                        $my_return.="<td style='border:0px;' colspan='2' align='right'><strong>Total</strong></td>";
                                        $my_return.="<td align='right'><strong>".my_format($total_monto)." ".$moneda_abr."</strong></td>";
                                        $my_return.="<td align='right'><strong>".my_round($total_porcien)."%</strong></td>";
                                        $my_return.="</tr>";					
                                        $my_return.="</table>";
                                    }
                                    
                                    if(isset($total_total_monto) && $total_total_monto>0 && isset($total_total_porcien) && $total_total_porcien>0)
                                    {
                                        $my_return.="<table width='100%' border='0' class='table'>\n";
                                        $my_return.="<tr>";
                                        $my_return.="<td style='border:0px;font-size:11px;' width='332px' align='right'><strong>Total Recursos</strong></td>";
                                        $my_return.="<td width='127px' style='font-size:11px' align='right'><strong>".my_format($total_total_monto)." ".$moneda_abr."</strong></td>";
                                        $my_return.="<td width='68px' style='font-size:11px' align='right'><strong>".my_round($total_total_porcien)."%</strong></td>";
                                        $my_return.="<td style='border:0px;'>&nbsp;</td>";
                                        $my_return.="</tr>";					
                                        $my_return.="</table>";
                                    }
								echo $my_return;
						?>                         
                           
                        </td></tr>
                    </table>
                
                </td>
            </tr>
                                                        
        </table>
    </td></tr></table>
	</body>
    <script language="javascript">
		resizefull();
		//viewinit();		
    </script>  	
</html>