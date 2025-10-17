<?php
/*error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('html_errors', false);*/

if(isset($_GET["list"]) && $_GET["list"]=="hit")
	echo "<!DOCTYPE html
			PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\"
			\"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">";
	
session_start ();
error_reporting ( 0 );
$module_name = basename ( __FILE__ );

if (! isset ( $str_path_inc ) || $str_path_inc == "../")
	$str_path_inc = "";

require_once $str_path_inc . "includes/time_ini.inc.php";

require_once $str_path_inc . "includes/login_check.inc.php";

require_once $str_path_inc . "includes/libraries.inc.php";

require_once $str_path_inc . "includes/functions.proyecto.edit.inc.php";

require_once $str_path_inc . "includes/var_config.inc.php";

require_once $str_path_inc . "functions/login_check.func.php";

require_once $str_path_inc . "extras/graficas/scripts.graficos.php";

/*gggggg*/
require_once $str_path_inc . "eventos/eventos.lista.php";
/*ggggggg*/

$xajax->processRequest ();

$xajax->printJavascript ();

/**

 * no caeria mal un control a cerca de

 * los permisos que tiene este usuario para ver los datos del

 * proceso

 */

if (isset ( $_GET ['pro_cod'] )) {
	
	$_SESSION ['pro_cod'] = $_GET ['pro_cod'];
	
	$pro_cod = $_GET ['pro_cod'];
	
	if (isset ( $_GET ['list'] )) {
		
		$listar = $_GET ['list'];
	
	} else {
		
		$listar = "gral";
		
				if(check_access_opc(65)==TRUE)
					$listar = "gral";
				else
				{
					if(check_access_opc(66)==TRUE)
						$listar = "con";
					else
					{
						if(check_access_opc(67)==TRUE)
						$listar = "hit";
						else
						{
							if(check_access_opc(68)==TRUE)
								$listar = "inf";
							else
							{
								if(check_access_opc(69)==TRUE)
									$listar = "ben";
								else
								{
									if(check_access_opc(69)==TRUE)
										$listar = "ind";
									else{
										unset($listar);
									}
								}
							}
						}
					}
				}
			
	
	}

} else {
	
	$pro_cod = - 1;

}


?>


<html xmlns="http://www.w3.org/1999/xhtml">

<head>
<!--<script type="text/javascript" src="https://getfirebug.com/firebug-lite-debug.js"></script>-->
	<?php
	
	include $str_path_inc . "includes/meta_tags.inc.php";
	
	require_once $str_path_inc . "includes/styles.inc.php";
	
	
	?>
	
	
	<script language="javascript" src="<?php echo $str_path_inc; ?>js/busqueda/SpryAssets/SpryCollapsiblePanel.js" type="text/javascript"></script>
	<link href="<?php echo $str_path_inc; ?>js/busqueda/SpryAssets/SpryCollapsiblePanel.css" type="text/css" rel="stylesheet" />	
	
	<script language="javascript">

			

			function init()

			{

			 	setTimeout("xajax_proyecto_load_datos_generales(<?php
					echo $pro_cod;
					?>)",100);

			}

			function load_contactos() {
				
				setTimeout("xajax_proyecto_load_contactos()",100);

			}
			function load_hitos() 
			{
				
				xajax_proyecto_load_hitos('true')
				
			}
			function load_informe()
			{
				setTimeout("xajax_load_informe(<?php
				echo $pro_cod;
				?>)",100);
			}
			function load_beneficiarios()
			{
				setTimeout("xajax_load_beneficiarios(<?php
				echo $pro_cod;
				?>)",100);
			}
			function load_indicadores()
			{
				xajax_load_indicador_proyecto('','','',2,<?php echo $pro_cod;?>);
				//xajax_load_actividadesvalores_proyecto('','','',1,<?php echo $pro_cod;?>);
			}

			
			
	</script>
	
	

</head>



<body topmargin="0" bottommargin="0" leftmargin="0" rightmargin="0">


	<?php
	require_once $str_path_inc . "includes/javascripts.inc.php";
	if(isset($listar) && $listar=="hit")
	{
		?><link rel="stylesheet" type="text/css" href="<?php echo $str_path_inc;?>js/jstree/themes/default/style.css" />
		<script type="text/javascript" src="<?php echo $str_path_inc;?>js/jstree/jquery.jstree.js"></script>
		
		<?php 	
	}
	
	?>
	<script type="text/javascript" src="js/mootools-yui-compressed.js"></script>
		<script type="text/javascript" src="js/highcharts/highcharts.js"></script>
		<script type="text/javascript" src="js/highcharts/adapters/prototype-adapter.js"></script>
		<script type="text/javascript" src="js/highcharts/adapters/mootools-adapter.js"></script>
		<script type="text/javascript" src="js/highcharts/themes/grid.js"></script>
		<script type="text/javascript" src="js/highcharts/modules/exporting.js"></script> 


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

			<tr>

						<?php
						
						?>

				</tr>

		</table>

		</td>

	</tr>

		

			<?php
			if ($pro_cod > - 1) {
				
				switch ($listar) {
					
					case "gral" :
						?>

		

			<tr>

		<td align="center" valign="top" colspan="2">

		<fieldset class="field_view2" style="width: 95%">

		<table align="center" border="0" cellpadding=0 cellspacing=0
			width='98%' border="0">

			<tr>

				<td align='center' valign="top">

				<div id="divGeneralestitle"></div>

				<div id="divGenerales"></div>

				</td>

			</tr>
			<tr>

				<td align='center' valign="top">

				<div id="divProgramaCadenastitle"></div>

				<div id="divProgramaCadenas"></div>

				</td>

			</tr>
			<tr>

				<td align='center' valign="top">

				<div id="divOferenteDemandantetitle"></div>

				<div id="divOferenteDemandante"></div>

				</td>

			</tr>

			<tr>

				<td align='center' valign="top">

				<div id="divFinanciamientotitle"></div>

				<div id="divFinanciamiento">
<!--					<div id="divFinanciadores"></div>-->
<!--					<div id="divAportes"></div>-->
				</div>

				</td>

			</tr>

			

			<tr>

				<td align='center' valign="top">

				<div id="divDocumentostitle"></div>

				<div id="divDocumentos"></div>

				</td>

			</tr>

		</table>

		</fieldset>

		</td>

	</tr>

			<?php
						break;
						?>

			<?php

					case "con" :
						?>

				<?php
						
						$_SESSION ["contacto_search_2"] = null;
						if (isset ( $_SESSION ["contacto"] ["search"] )) 

						{
							
							$_SESSION ["contacto"] ["search"] = " ";
							
							$_SESSION ["contacto"] ["str_search"] = " ";
						
						}
						
						?>

				<tr>

		<td align="center" valign="top">

		<div id="divGenerales"></div>

		</td>

	</tr>

			<?php
						break;
						?>
			<?php

					case "hit" :
						?>

				

				<tr>

		<td align="center" valign="top">
		<?php 
		if(check_access_opc(73)==TRUE){?>
		
		<?php 
		if(check_access_opc(167)==TRUE){?>
		<input type="button" value="Definir Nro. HITOS" id="edit_num_hitos"
			onclick="xajax_cargar_num_hitos(<?php
						echo ($pro_cod);
						?>);" /> 
			<?php }?>			
						
		<?php 
		if(check_access_opc(168)==TRUE && esHitoEditable($pro_cod) ){?>				
		<input type="button" value="Editar OBJETIVO GENERAL."
			id="edit_obj_gral"
			onclick="xajax_edit_objetivo_gral(<?php
						echo ($pro_cod . ",'nivel1'");
						?>);" />
		<?php }?>
		<?php 
		if(check_access_opc(169)==TRUE && esHitoEditable($pro_cod)){?>
		<input type="button" value="Nuevo RESULTADO INTERMEDIO" id="nuevo_obj"
			onclick="xajax_edit_objetivo_gral(<?php
						echo ($pro_cod . ",'nivel2'");
						?>);" />
		<?php }?>
		<?php 
		if(check_access_opc(170)==TRUE){?>
		<input type="button" value="Lista de INDICADORES" id="lista_obj"
			onclick="xajax_lista_resultados_finales(<?php
						echo ($pro_cod );
						?>);" />
		<?php }?>
		
		
		<?php 
		
			if(esHitoEditable($pro_cod))
			{
				if(check_access_opc(171)==TRUE)
				{
					
						
					?>
					<input type="button" value="Aprobación PlanHitos" id="lista_obj"
					onclick="xajax_aprobacionHitos(<?php
								echo ($pro_cod );
								?>);" />
					<?php 
					
				}
			}
			else
			{
				if(check_access_opc(172)==TRUE)
				{
					
					?>
				<input type="button" value="Reformulación PlanHitos" id="lista_obj"
					onclick="xajax_reformulacionHitos(<?php
								echo ($pro_cod );
								?>);" />
				<?php 
					
				}
			}
		}
		
		?>
		

		

		<div id="divHitos" align="left">

		<table width="97%" cellpadding="5" cellspacing="5"
			style="margin-left: 15px; margin-right: 15px; border-style: double;">

			<tr>
				<td width="35%">
				<div id="treeOne"></div>
				</td>
				<td>
				<div id="content_div_hitos" style="border-left-style: dotted; padding-left: 10px;">....</div>
				</td>
			</tr>
		</table>

		
		<script type="text/javascript">

		$(function () {
			$("#treeOne").jstree({ 
				
					"types" : {
					//"valid_children" : [ "root" ],
					"types" : {
						"root" : {
							"icon" : { 
								"image" : "images/nivel1.png" 
							},
							"hover_node" : true,
							"select_node" : function (data) {
								var id=data.attr("id");
								var pro=data.attr("pro");
								var nivel="nivel1";
								var niv=data.attr("niv");
								var titulo=data.attr("title");
								xajax_cargar_objetivo_gral(pro,nivel,niv,titulo,id);

								}

						},
						"intermedio" : {

							"icon" : { 
							"image" : "images/nivel2.png" 
							},
							"hover_node" : true,
							"select_node" : function (data) {
								var id=data.attr("id");
								var pro=data.attr("pro");
								var nivel="nivel2";
								var niv=data.attr("niv");
								var titulo=data.attr("title");
								xajax_cargar_objetivo_gral(pro,nivel,niv,titulo,id);
								}
						},
						"resultado" : {
							"icon" : { 
								"image" : "images/nivel3.png" 
							},
							"hover_node" : true,
							"select_node" : function (data) {
								var id=data.attr("id");
								var pro=data.attr("pro");
								var nivel="nivel3";
								var niv=data.attr("niv");
								var titulo=data.attr("title");
								xajax_cargar_objetivo_gral(pro,nivel,niv,titulo,id);
								},
								"types" :{
									"lim" : {
									max_children : 2
									}
									}
						},
						"default" : {
							"icon" : { 
							"image" : "images/nivel_nuevo.png" 
							}

						}
					}
				},

				"core" : { "initially_open" : [ "root" ] },
				"html_data" : {
					"data" : "<?php  echo getDataArbolHitos($pro_cod)?>"
				},
				
							
				"plugins" : [ "themes", "html_data","ui", "types",<?php if(esHitoEditable ( $pro_cod )){?>"crrm","dnd",<?php } ?>"cookies"]
				
								
			})
			
			.bind("create.jstree", function (e, data) {
			          
			
			          parentId = getParentId(data.rslt.parent);
			
				       alert("midi:"+data.rslt.obj.attr("rel")+"   parent:"+parentId);   
			
			
			          if (data.rslt.obj.attr("rel") == 'folder_item') {
			            url = 'createDiscountFolder.html';
			            preffix = 'folder_item_';
			            itemUrl = '';
			          }

			      })
			<?php

			
			
			if(esHitoEditable ( $pro_cod ))
			{
			?>   
			 .bind("move_node.jstree", function (e, data) {
				 var obj_o = data.rslt.o;
				 var obj_r = data.rslt.r;
				 var obj_p = data.rslt.p;
				 var obj_cp = data.rslt.cp;
				 var obj_op = data.rslt.op;
				 var obj_or = data.rslt.or;
				 var obj_np = data.rslt.np;

				 if(obj_op.attr("id")==obj_np.attr("id"))
				 {
					 if(obj_op.attr("rel")==obj_np.attr("rel"))
					 {
						 var nivelOrigen=obj_o.attr("nivel");
						 var nivelParent=obj_np.attr("nivel");
						 var idNode=obj_o.attr("ids");
						 var idParent=obj_np.attr("ids");
						 var posicion=obj_cp;
						 var descPosicion=obj_p;
						

						$.ajax({
			                  type: "GET",
			                  url: "modules/tree.validators.php",
			                  data: {
								  "opc" : "intercambiar",
			                      "nivelOrigen" : nivelOrigen,
			                      "nivelParent" : nivelParent,
			                      "idNode" : idNode,
			                      "idParent" : idParent,
			                      "posicion" : posicion,
			                      "descPosicion" : descPosicion
			                  },
			                  success: function (msg) {
				                  if(msg!="OK")
					              {
				                	  $.jstree.rollback(data.rlbk);
						              alert("Ocurrieron los siguientes problemas:\n"+msg);
					              }
			                    }
			              });
						
						
					 }
					 else
					 {
						 $.jstree.rollback(data.rlbk);
						  alert("No esta permitido mover a un nivel superior o inferior.");
					 }
				 }else{
					 $.jstree.rollback(data.rlbk);
					 alert("Solo esta permitido mover el indicador dentro \ndel mismo indicador intermedio que lo contiene.");
				 }
			      })
			      
			      <?php }?>
			
			
			;
		});

		function verificar(){ 
			   $("#final").fadeOut("slow"); 
			   $.ajax({type: "GET",url:"vef.php",data:"nick="+document.nickval.nick.value,success:function(msg){ 
			      $("#final").fadeIn("slow",function(){ 
			   $("#final").html(msg); 
			   }) 
			   }}) 
			} 

		</script></td>

	</tr>

			<?php
						break;
						?>
			<?php

					case "inf" :
						?>

				
				<tr>

		<td align="center" valign="top">

		<div id="divInformes"></div>

		</td>

	</tr>

			<?php
						break;
						?>
			<?php

					case "ben" :
						?>

				
				<tr>

		<td align="center" valign="top" colspan="2">
		<table align="center" border="0" cellpadding=0 cellspacing=0
			width='98%' border="0">

			<tr>

				<td align='center' valign="top">

				<div id="divBotonesBeneficiarios">
						
						<?php
						$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( 'Grafica de Beneficarios para este proyecto' ) . "\" 
								onclick='mostrarGraficaBeneficiario($pro_cod,1);'><img src='images/grafica.jpg' border='0' />Graf. Beneficiarios</span>";
								
						
						$link_modificar .= "<span class='mi_a' onMouseOver=\"" . get_my_tiptext ( 'Informe general de los beneficiarios por Comunidad' ) . "\" >
						<a onclick='xajax_conf_imprimir_proyecto_comunidad(0,$pro_cod);' href='#' class='mi_a'><img src='images/seg_opciones.gif' border='0'width='23' height='31' alt='informe'/>Benef. x Comunidad</a>
						</span>";
						
						$link_modificar .= "<span class='mi_a' onMouseOver=\"" . get_my_tiptext ( 'Informe general de los beneficiarios por Evento PDF' ) . "\" >
						<a href='misreportes/informe_evento_beneficiario.php?d=3&ev=1&pc=$pro_cod&formato=pdf&uc=".$_SESSION["usuario"]["usu_cod"]."' target='_blank' class='mi_a'><img src='images/seg_opciones.gif' border='0'width='23' height='31' alt='informe'/>Benef. x Evento</a>
						</span>";
						
						$link_modificar .= "<span class='mi_a' onMouseOver=\"" . get_my_tiptext ( 'Informe general de los beneficiarios de este proyecto en EXCEL' ) . "\" >
						<a href='misreportes/informe_procesado.php?d=3&pc=$pro_cod&formato=excel&uc=".$_SESSION["usuario"]["usu_cod"]."' target='_blank' class='mi_a'><img src='images/seg_opciones.gif' border='0'width='23' height='31' alt='informe'/>Beneficiarios EXCEL</a>
						</span>";
						
						$link_modificar.= "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( 'Grafica de la posicion geografica de todos los Beneficarios de este Proyecto' ) . "\" 
								onclick='mostrarGraficaBeneficiariosTotal($pro_cod);'><img src='images/grafica.jpg' border='0' />Posición Beneficiarios</span>";
						
						
								
						echo $link_modificar;
						
						?>
						
						</div>



				</td>

			</tr>
		</table>

		<fieldset class="field_view2" style="width: 95%">

		<div id="div_dialog_beneficiarios"></div>
		
		<table align="center" border="0" cellpadding=0 cellspacing=0
			width='98%' border="0">
			<tr>

				<td align='center' valign="top">

				<div id="divProyectoComunidadtitle"></div>

				<div id="divProyectoComunidad"></div>

				</td>

			</tr>

			<?php /*ggg*/?>
			<tr>

				<td align='center' valign="top">

				<div id="divProyectoEventotitle"></div>

				<div id="divProyectoEvento"></div>

				</td>

			</tr>
			<?php /*ggg*/?>

			<tr>

				<td align='center' valign="top">

				<div id="divBeneficioProyectotitle"></div>

				<div id="divBeneficioProyecto"></div>

				</td>

			</tr>

			<tr>

				<td align='center' valign="top">

				<div id="divBeneficiariostitle"></div>

				<div id="divBeneficiarios"></div>

				</td>

			</tr>


			<?php /*ggg*/?>
			<tr>

				<td align='center' valign="top">

				<div id="divProyectoEventotitle1"></div>

				<div id="divProyectoEvento1"></div>

				</td>

			</tr>
			<?php /*ggg*/?>

			<tr>

				<td align='center' valign="top">

				<div id="divBeneficiariosEsperadostitle"></div>

				<div id="divBeneficiariosEsperados"></div>

				</td>

			</tr>




		</table>

		</fieldset>

		</td>

	</tr>

			<?php
						break;
						
						case "ind" :
						?>

				
				<tr>
					<td align="center" valign="top" colspan="2">
					
					<fieldset class="field_view2" style="width: 95%" >
				
					<div id='div_dialog' class='my-dialog'></div>
					<div id='dialog_msg' class='my-dialog'></div>
					<center>
						<div id="div_indicadores_proy" class="div-lista-indicador-proy"></div>
					</center>
			
					</fieldset>
			
					</td>
			
				</tr>

			<?php
						break;
						?>

			<?php
				}
				?>

			<?php
			} else {
				?>

				

			<tr>



		<td align="center" valign="top">

		<div id="divGenerales"></div>

		</td>

	</tr>

		

			<?php
			}
			?>

			<tr>

		<td colspan="2" align="center"><?php
		include "includes/copyright.inc.php";
		?>	</td>

	</tr>

</table>

<div id="box" class="dialog"></div>

<div id="loading" class="loading" align="center"><br>

<img src="images/ajax-loader3.gif" width="40px" height="40px" /> <br>

<em>Procesando...</em>
</div>



		

		<?php
		if (($pro_cod > - 1 && $listar == "gral") || ($pro_cod == - 1)) {
			?>

		<script language="javascript" type="text/javascript">

			init();

		</script>

		<?php
		
		} 

		else 

		{
			
			if ($pro_cod > - 1 && $listar == "con") {
				?>
					
					<script language="javascript" type="text/javascript">

						load_contactos();

					</script> 

				<?php
			
			} else {
				if ($pro_cod > - 1 && $listar == "hit") {
					
					?>
					


<script language="javascript" type="text/javascript">
						
						load_hitos();
						

					</script> 

				<?php
				} else {
					if ($pro_cod > - 1 && $listar == "inf") {
						
						?>
							
							<script language="javascript" type="text/javascript">
								
								load_informe();
								
		
								</script> 
						<?php
					} else {
						if ($pro_cod > - 1 && $listar == "ben") {
/*gggggggggg*/

//GRABAR DATOS EN LOTE
	if (isset($_POST['sexo'])){
			$dby = new MySql ( );
echo "<script>alert('asdfasdfads');</script>";
		$sexo=$_POST["sexo"];
		$fechanacimiento=$_POST["fechanacimiento"];
		$tiposbeneficiario=$_POST["tipobeneficiario"];
		$ci=$_POST["ci"];
		$materno=$_POST["materno"];
		$paterno=$_POST["paterno"];
		$nombre=$_POST["nombre"];
		$comunidad=$_POST["municipio"];
		$msg_error="";
		foreach($_POST['nombre'] as $key=>$dato){
			$data['ben_bet_cod'] = $tiposbeneficiario[$key];
			$data['pbe_pco_cod'] = $comunidad[$key];
			$data['ben_nom'] = $nombre[$key];
			$data['ben_app'] = $paterno[$key];
			$data['ben_apm'] = $materno[$key];
			$data['ben_doc'] = $ci[$key];
			$data['ben_fen'] = $fechanacimiento[$key];
			$data ['ben_lat'] = "";
			$data ['ben_lon'] = "";
			$data ['ben_alt'] = "";
			$data ['pbe_pro_cod']=$pro_cod;
			$data ['pbe_dem_cod']=$pro_cod;
						if ($data ['ben_bet_cod'] == '-1')
							$msg_error .= "No se seleccion el tipo de beneficiario.\n";

						if ($data ['pbe_pco_cod'] == '-1')
							$msg_error .= "No se seleccion la comunidad beneficiada.\n";
						else
							$pbe_pco_cod = $data ['pbe_pco_cod'];

						if (! isset ( $data ['ben_nom'] ) || $data ['ben_nom'] == "")
							$msg_error .= "No ingreso el nombre del beneficiario.\n";
						else {
							$ben_nom = trim ( $data ['ben_nom'] );
						}

						if (! isset ( $data ['ben_app'] ) || $data ['ben_app'] == "")
							$msg_error .= "No ingreso el apellido paterno del beneficiario.\n";
						else {
							$ben_app = trim ( $data ['ben_app'] );
						}

						if (! isset ( $data ['ben_apm'] ) || $data ['ben_apm'] == "")
							unset ( $data ['ben_apm'] );
						else {
							$ben_apm = " AND b.ben_apm ='" . trim ( $data ['ben_apm'] ) . "' ";
						}

						if (! isset ( $data ['ben_doc'] ) || $data ['ben_doc'] == "")
							unset ( $data ['ben_doc'] );
						else
							$ben_doc = " AND b.ben_doc ='" . trim ( $data ['ben_doc'] ) . "' ";

						if ($msg_error != "") {
							echo "\nError encontrado:\n" . utf8_encode ( $msg_error ) ;
						}
/*
						if ($dbx->query ( "SELECT b.ben_cod FROM beneficiario b WHERE b.ben_nom='$ben_nom' AND b.ben_app ='$ben_app' $ben_apm $ben_doc" )) {
							while ( $dbx->get () ) {
								$ben_cod = $dbx->field ( 'ben_cod' );
								if ($dby->get ( "SELECT pb.pbe_cod FROM proyecto_beneficiario pb WHERE pb.pbe_ben_cod=$ben_cod AND pb.pbe_pco_cod=$pbe_pco_cod" )) {
									$msg_error .= "El BENEFICIARIO ya fue registrado anteriormente \ny no se lo puede introducir nuevamente.";
									break;
								}
							}
						}
*/
						if ($msg_error == "") {
							$dbx->insert ( "beneficiario" );
							foreach ( $data as $index => $value ) {
								$dbx->add ( $index, utf8_decode ( $value ) );
							}
							if (! $dbx->insert ()){
								$msg_error .= " - No se pudo guardar al beneficiario(Nivel 1).\n" . $dbx->sql;
								logError("save_beneficiario_proyecto_v2","ERROR:BENEFICIARIOS013","No se pudo guardar al beneficiario(Nivel 1)",$data,NULL,$dby->str_error,$dby->sql);
							} 
							else {
								$data_proy_ben ["pbe_fre"] = date("Y-m-d");
								$data_proy_ben ["pbe_pro_cod"] = $data ['pbe_pro_cod'];
								$data_proy_ben ["pbe_ben_cod"] = mysql_insert_id ();
								if (isset($_SESSION['eve_cod']))
									$data_proy_ben ["pbe_eve_cod"] = $_SESSION['eve_cod'];
								if($data["pbe_dem_cod"]==""){
									unset($data["pbe_dem_cod"]);
									$data_proy_ben ["pbe_dem_cod"]="NULL";
								}
								else $data_proy_ben ["pbe_dem_cod"] = $data ['pbe_dem_cod'];
								$data_proy_ben ["pbe_pco_cod"] = $data ['pbe_pco_cod'];
								if (isset ( $data ['pbe_obs'] ) && $data ['pbe_obs'] != "")
									$data_proy_ben ["pbe_obs"] = $data ['pbe_obs'];
								$dby->insert ( "proyecto_beneficiario" );
								foreach ( $data_proy_ben as $index => $value ) {
									$dby->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
								}
								if (! $dby->insert ()){
									$msg_error .= " - No se pudo guardar al beneficiario(Nivel 2).";
									logError("save_beneficiario_proyecto_v2","ERROR:BENEFICIARIOS014","No se pudo guardar al beneficiario(Nivel 2)",$data,NULL,$dby->str_error,$dby->sql);
									$dby->delete ( "beneficiario", "ben_cod=" . $data_proy_ben ["pbe_ben_cod"] );
								}
							}
						}		
		}
	}

/*gggggggggg*/
						
							
							?>

							
							<!--							<script type='text/javascript' src='http://maps.google.com/maps/api/js?sensor=true&amp;key=ABQIAAAArNNkZwk9GG5NCIPqLbTDXRQqAQDRNIseASvmBPdWwkQl5C_HyxR-sdFT-O9-zNWpcD-rjtSMHFM4Rw'></script>-->
							<script type='text/javascript' src='http://maps.google.com/maps/api/js?sensor=true'></script>
							
							<script language="javascript" type="text/javascript">
								function asignarevento(control,evento,benef){
									if ($(control).is(":checked")){
										$.post("proyecto.evento.php?pro_cod=<?=$pro_cod?>&evt_cod="+evento+"&ben_cod="+benef+"&accion=1",
											function(dato){
												alert(dato.trim());
												//xajax_cargar_evento_beneficiario('','','',2,"","","-1");	
											}
										);
									}
									else{
										$.post("proyecto.evento.php?pro_cod=<?=$pro_cod?>&evt_cod="+evento+"&ben_cod="+benef+"&accion=2",
											function(dato){
												alert(dato.trim());
												//xajax_cargar_evento_beneficiario('','','',2,"","","-1");	
											}
										);
									}
									
								}
								function grabarlote(){
									$.post("proyecto.grabar.php?pro_cod=<?=$pro_cod?>&list=ben",
										 $("#grabarlote").serialize(),
										 function(dato){
											alert(dato.trim());
											//xajax_lista_beneficiarios_gral('','','',2,<?=$pro_cod?>);
										}
									);
								}
								function cambiar_tipo_reporte(valor){
									var tmp1=$("#opcpdf").attr("href");
									var tmp2=$("#opcexcel").attr("href");
									$("#opcpdf").attr("href",tmp1.substring(0,tmp1.length-5)+"&tt="+valor);
									$("#opcexcel").attr("href",tmp2.substring(0,tmp2.length-5)+"&tt="+valor);
								}
								function borrarfila(algo){
									$(algo).closest('tr').remove();
								}
								function subirarchivo(){
									var formData = new FormData();
									formData.append("archivo",$("#archivo"));
									formData.append("extra","extra");
									$.ajax({
										url: 'proyecto.grabar.php',  //Server script to process data
										type: 'POST',
									/*	xhr: function() {  // Custom XMLHttpRequest
											var myXhr = $.ajaxSettings.xhr();
											if(myXhr.upload){ // Check if upload property exists
												myXhr.upload.addEventListener('progress',progressHandlingFunction, false); // For handling the progress of the upload
											}
											return myXhr;
										},*/
										//Ajax events
										beforeSend: nada,
										success: function(){
											$("#progress").html("Ok");
										},
										error: nada,
										// Form data
										data: formData,
										//Options to tell jQuery not to process data or worry about content-type.
										cache: false,
										contentType: false,
										processData: false
									});
								}
								function pegar(){
									var data = $("#pegar").val();
									var rows = data.split("\n");
									var table = $('#tablaben');
									while ($('#tablaben tr:last').hasClass("insertar")){
											$('#tablaben tr:last').remove();
									}
									for(var y in rows) {
										var cells1 = rows[y];
										if (typeof cells1=='string' || cells1 instanceof String){
											var cells=cells1.split("\t");
											var row = $('<tr class="insertar"/>');
											var c0=c1=c2=c3=c4=c5=c8=c6="";
											for(var x in cells) {
												if (typeof cells[x]=='string' || cells[x] instanceof String){
													if (x==0)
														c0='<td><input type=text name="nombre[]" value="'+cells[x]+'"/></td>';
													else if (x==1)
														c1='<td><input type=text name="paterno[]" value="'+cells[x]+'"/></td>';
													else if (x==2)
														c2='<td><input type=text name="materno[]" value="'+cells[x]+'"/></td>';
													else if (x==3){
														if (cells[x]=="F")
															c3='<td><select name="sexo[]"><option value=0 selected>Femenino</option><option value=1 >Masculino</option></select></td>';
														else
															c3='<td><select name="sexo[]"><option value=0>Femenino</option><option value=1 selected>Masculino</option></select></td>';
													}
													else if (x==4)
														c4='<td><input type=text name="ci[]" value="'+cells[x]+'"/></td>';
													else if (x==5)
														c5='<td><input type=text name="cargo[]" value="'+cells[x]+'"/></td>';
													else if (x==6)
														c6='<td><input type=text name="telefono[]" value="'+cells[x]+'"/></td>';
													else if (x==8){
														var opciones=$("#str_comunidad").html();
														var n= opciones.indexOf(cells[x]);
														var final=opciones.substring(0,n-1)+"  selected  " + opciones.substring(n-1);
														c8='<td><select id="mun'+x+'" name="municipio[]" >'+final+'</select></td>';
													}
												}
											}
											row.append("<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>"+c8+c0+c1+c2+c4+c6+c5+"<td><select  name='tipobeneficiario[]'><option value='1' selected>Productor</option><option value='2'>Técnico del proyecto</option></select></td>"+c3);
											row.append("<td>&nbsp;</td><td>&nbsp;</td><td><center><img onclick='borrarfila(this);' src='images/eliminar.gif' border='0'/></center></td>");
											table.append(row);
										}
									}
									var row = $('<tr class="insertar" />');
									row.append("<td colspan=11><center><button id=grabar type=button onclick='grabarlote();' name=grabar value=graber>Grabar Datos</button></center></td>");
									table.append(row);
									
								}
								function progressHandlingFunction(e){
									if(e.lengthComputable){
										$('#progress').html(e.loaded+"/"+e.total);
									}
								}
								function nada(){
								}
								load_beneficiarios();
								</script> 
							<?php
						} else {
							
							if ($pro_cod > - 1 && $listar == "ind") {
								?>
								
							
								<script language="javascript" type="text/javascript">
									
									load_indicadores();
									
			
									</script> 
								<?php
							}else
							{
								$msg = "No tiene permisos para CREAR o EDITAR un Proyecto!";
								
								echo "<script language=\"javascript\">";
								
								echo "setTimeout('xajax_msg_prohibited(\'$msg\',290,70,\'true\')',250);";
								
								echo "</script>";
							}
						}
					}
				
				}
			}
		}
		
		?>
<div id="div_dialog_msg" ></div>

</body>

</html>