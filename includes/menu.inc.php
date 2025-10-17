	
	<?php
	
	//if(!empty($_SERVER['HTTP_REFERER'])) echo $_SERVER['HTTP_REFERER'];	

	$module = basename ( $_SERVER ['PHP_SELF'] );
	
	//echo $module;	
	$color_smenu = "";
	
	$boton = "";
		$my_menu = "";
	
	$my_smenu = "";
	
	$my_ssmenu = "";
	
	$b = false;
	
	$b1 = false;
	
	$b2 = false;
	
	$b3 = false;
	
	$b4 = false;		$b5 = false;
		$b6 = false;	
	$my_menu .= "<table align='center' border='0' cellpadding=0 cellspacing=0 class='table_box'>\n";
	
	$my_menu .= "<tr>";
	
	$my_menu .= "<td align='center'>";
	
	$my_menu .= "<div align='center' id=\"tabs\" style='text-align:center;'>";
	
	$my_menu .= "<ul>";
	
	if (check_access_opc ( 23 ) == TRUE) {
		if ($module == "contactos.edit.php") {			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "contactos.edit.php\" title=\"Contactos\" ><span style=\"background-position:100% -42px;color:#06F;font-size:14px;\">Contactos</span></a></li>";
		
		} 

		else
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "contactos.edit.php\" title=\"Contactos\"><span style=\"font-size:12px;\">Contactos</span></a></li>";
	
	}
	
	if (check_access_opc ( 24 ) == TRUE) {
		if ($module == "procesos.seguidos.php" || $module == "etapas.requisitos.php") {
			
			$my_menu .= "<li ><a  href=\"" . $str_path_inc . "procesos.seguidos.php\" title=\"Procesos Seguidos\" $valor><span style=\"background-position:100% -42px;color:#06F;font-size:14px;\">Procesos</span></a></li>";
		
		} 

		else
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "procesos.seguidos.php\" title=\"Procesos Seguidos\"><span style=\"font-size:12px;\">Procesos</span></a></li>";
	}
	
	if (check_access_opc ( 25 ) == TRUE) {
		if ($module == "index.php" || $module == "proyecto.edit.php") {
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "index.php\" title=\"Lista de Proyectos\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#06F;font-size:14px;\">Proyectos</span></a></li>";
		
		} else
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "index.php\" title=\"Lista de Proyectos\"><span style=\"font-size:12px;\">Proyectos</span></a></li>";
	}			if (check_access_opc ( 174 ) == TRUE) {		if ($module == "indicadores.php") {						$my_menu .= "<li><a href=\"" . $str_path_inc . "indicadores.php\" title=\"Indicadores\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#06F;font-size:14px;\">Indicadores</span></a></li>";				} else						$my_menu .= "<li><a href=\"" . $str_path_inc . "indicadores.php\" title=\"Indicadores\"><span style=\"font-size:12px;\">Indicadores</span></a></li>";	}
	
	if (check_access_opc ( 26 ) == TRUE) {
		if ($module == "reportes.php") {
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "reportes.php\" 	 title=\"Reportes\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#06F;font-size:14px;\">Reportes</span></a></li>";
			


		} 

		else
			$my_menu .= "<li><a href=\"" . $str_path_inc . "reportes.php\" title=\"Reportes\"><span style=\"font-size:12px;\">Reportes</span></a></li>";
	}


	if (check_access_opc ( 31 ) == TRUE) {
		if ($module == "eventos.php") {
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "eventos.php\" 	 title=\"Eventos\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#06F;font-size:14px;\">Eventos</span></a></li>";
		
		} 

		else
			$my_menu .= "<li><a href=\"" . $str_path_inc . "eventos.php\" title=\"Eventos\"><span style=\"font-size:12px;\">Eventos</span></a></li>";
	}
	

	if (check_access_opc ( 27 ) == TRUE) {
		
		if ($module == "panel.php" && $_GET ["menu"] == 1 || $module == "panel.php" && $_GET ["menu"] == 3) {
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "panel.php?menu=1\" title=\"Configuraciones Generales\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#06F;font-size:14px;\">Configuración</span></a></li>";
		
		} 

		else
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "panel.php?menu=1\" title=\"Configuraciones Generales\"><span style=\"font-size:12px;\">Configuración</span></a></li>";
	
	}
	
	if (check_access_opc ( 29 ) == TRUE) {
		
		if ($module == "panel.php" && $_GET ["menu"] == 2) {
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "panel.php?menu=2\" title=\"Configuraciones de Seguridad\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#06F;font-size:14px;\">Seguridad</span></a></li>";
		
		} 

		else
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "panel.php?menu=2\" title=\"Configuraciones de Seguridad\"><span style=\"font-size:12px;\">Seguridad</span></a></li>";
	
	}	
		if (check_access_opc ( 30 ) == TRUE) {
		if ($module == "alertas.php") {
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "alertas.php\" title=\"Configuración de las Alertas de Usuario\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#06F;font-size:14px;\">Alertas</span></a></li>";
		
		} 

		else
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "alertas.php\" title=\"Configuración de las Alertas de Usuario\"><span style=\"font-size:12px;\">Alertas</span></a></li>";
	}
	
	if (check_access_opc ( 28 ) == TRUE) {
		if ($module == "ayuda.usuario.php") {
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "ayuda.usuario.php\" title=\"Ayuda al Usuario\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#06F;font-size:14px;\">Ayuda</span></a></li>";
		
		} 

		else
			
			$my_menu .= "<li><a href=\"" . $str_path_inc . "ayuda.usuario.php\" title=\"Ayuda al Usuario\"><span style=\"font-size:12px;\">Ayuda</span></a></li>";
	}
	
	/***
	 * ahora construimos cada submenu sin importar la parte de arriba ya que ya la tenemos terminada
	 */
	
	if ($module == "etapas.requisitos.php") {
		
		$_color_smenu = "style=\"color:#007160;font-size:12px;\"";
		
		if ($module == "procesos.seguidos.php") {
			
			$color_smenu = $_color_smenu;
		
		}
		
		$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver la lista de Procesos" ) . "\" class=\"link_panel\">";
		
		$my_smenu .= "<a $color_smenu href=\"" . $str_path_inc . "procesos.seguidos.php\"><strong>Procesos</strong></a>";
		
		$my_smenu .= "</span>";
		
		$color_smenu = "";
		
		if (isset ( $_SESSION ['process'] ['ppt_cod'] ) && $_SESSION ['process'] ['ppt_cod'] != "") {
			
			$my_smenu .= "&nbsp; | &nbsp;";
			
			if ($module == "etapas.requisitos.php") {
				
				$color_smenu = $_color_smenu;
			
			}
			
			$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver las Requisitos de la Etapa" ) . "\" class=\"link_panel\">";
			
			$my_smenu .= "<a $color_smenu href=\"" . $str_path_inc . "etapas.requisitos.php?ppt_cod=" . $_SESSION ['process'] ['ppt_cod'] . "\"><strong>Etapas - Requisitos del Proceso</strong></a>";
			
			$my_smenu .= "</span>";
		
		} else {
			
			$my_smenu .= "&nbsp; | &nbsp;";
			
			$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver las Requisitos de la Etapa" ) . "\" class=\"link_panel\">";
			
			$my_smenu .= "<a $color_smenu href=\"javascript:alert('Primero Seleccione un Proceso')\"><strong>Etapas - Requisitos del Proceso</strong></a>";
			
			$my_smenu .= "</span>";
		
		}
	
	}
	
	if ($module == "proyecto.edit.php" && $pro_cod > - 1) {
		
		if (! isset ( $_GET ["list"] ))		{			if(check_access_opc(65)==TRUE)
				$_GET ["list"] = "gral";			else			{				if(check_access_opc(66)==TRUE)					$_GET ["list"] = "con";				else				{					if(check_access_opc(67)==TRUE)					$_GET ["list"] = "hit";					else					{						if(check_access_opc(68)==TRUE)							$_GET ["list"] = "inf";						else						{							if(check_access_opc(69)==TRUE)								$_GET ["list"] = "ben";							else							{								if(check_access_opc(177)==TRUE)									$_GET ["list"] = "ind";								else								{									unset($_GET ["list"]);								}							}						}					}				}			}		}		
		
		$_color_smenu = "style=\"color:#007160;font-size:12px;\"";
						$dbx = new MySql ( );						$name_proy =  $dbx->getval ( "pro_nom", "SELECT pro_nom FROM proyecto WHERE pro_cod=$pro_cod" );												if(check_access_opc(65)==TRUE)		{
			$color_smenu = "";
			if (isset ( $_GET ["list"] ) && $_GET ["list"] == "gral")
				$color_smenu = $_color_smenu;
			
			$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver los datos Generales" ) . "\" class=\"link_panel\">";
			
			$my_smenu .= "<a $color_smenu href=\"proyecto.edit.php?pro_cod=$pro_cod&list=gral\"><strong>General</strong></a>";
			
			$my_smenu .= "</span>";
			
			$my_smenu .= "&nbsp; | &nbsp;";			
		}				if(check_access_opc(66)==TRUE)		{
			$color_smenu = "";
			if (isset ( $_GET ["list"] ) && $_GET ["list"] == "con")
				$color_smenu = $_color_smenu;
			
			$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver Los Contactos del Proyecto") . "\" class=\"link_panel\">";
			
			$my_smenu .= "<a $color_smenu href=\"proyecto.edit.php?pro_cod=$pro_cod&list=con\"><strong>Contactos</strong></a>";
			
			$my_smenu .= "</span>";
			
			$my_smenu .= "&nbsp; | &nbsp;";		}				
		if(check_access_opc(67)==TRUE)		{
			$color_smenu = "";
			if (isset ( $_GET ["list"] ) && $_GET ["list"] == "hit")
				$color_smenu = $_color_smenu;
			
			$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver Los Hitos del Proyecto" ) . "\" class=\"link_panel\">";
			
			$my_smenu .= "<a $color_smenu href=\"proyecto.edit.php?pro_cod=$pro_cod&list=hit\"><strong>Hitos</strong></a>";
			
			$my_smenu .= "</span>";
			
			$my_smenu .= "&nbsp; | &nbsp;";		}
						if(check_access_opc(68)==TRUE)		{
			$color_smenu = "";
			if (isset ( $_GET ["list"] ) && $_GET ["list"] == "inf")
				$color_smenu = $_color_smenu;
			
			$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver Los Informes del Proyecto" ) . "\" class=\"link_panel\">";
			
			$my_smenu .= "<a $color_smenu href=\"proyecto.edit.php?pro_cod=$pro_cod&list=inf\"><strong>Informes</strong></a>";
			
			$my_smenu .= "</span>";
			
			$my_smenu .= "&nbsp; | &nbsp;";		}		
		if(check_access_opc(69)==TRUE)		{
			$color_smenu = "";
			if (isset ( $_GET ["list"] ) && $_GET ["list"] == "ben")
				$color_smenu = $_color_smenu;
			
			$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver Los Beneficiarios del Proyecto" ) . "\" class=\"link_panel\">";
			
			$my_smenu .= "<a $color_smenu href=\"proyecto.edit.php?pro_cod=$pro_cod&list=ben\"><strong>Eventos-Beneficiarios</strong></a>";
			
			$my_smenu .= "</span>";						$my_smenu .= "&nbsp; | &nbsp;";		}		if(check_access_opc(177)==TRUE)		{			$color_smenu = "";			if (isset ( $_GET ["list"] ) && $_GET ["list"] == "ind")				$color_smenu = $_color_smenu;						$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver los Indicadores" ) . "\" class=\"link_panel\">";						$my_smenu .= "<a $color_smenu href=\"proyecto.edit.php?pro_cod=$pro_cod&list=ind\"><strong>Indicadores</strong></a>";						$my_smenu .= "</span>";		}
	
	}
	
	if ($module == "eventos.php" && $eve_cod > - 1) {
		
		if (! isset ( $_GET ["list"] ))
			$_GET ["list"] = "gral";
		
		$_color_smenu = "style=\"color:#007160;font-size:12px;\"";
		
		$color_smenu = "";
		if (isset ( $_GET ["list"] ) && $_GET ["list"] == "gral")
			$color_smenu = $_color_smenu;
		
		$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver los datos Generales" ) . "\" class=\"link_panel\">";
		
		$my_smenu .= "<a $color_smenu href=\"eventos.php?eve_cod=$eve_cod&list=gral\"><strong>General</strong></a>";
		
		$my_smenu .= "</span>";
		
		$my_smenu .= "&nbsp; | &nbsp;";
		
		$color_smenu = "";
		if (isset ( $_GET ["list"] ) && $_GET ["list"] == "asis")
			$color_smenu = $_color_smenu;
		
		$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para asignar participantes." ) . "\" class=\"link_panel\">";
		
		$my_smenu .= "<a $color_smenu href=\"eventos.php?eve_cod=$eve_cod&list=asis\"><strong>Asignar Participantes</strong></a>";
		
		$my_smenu .= "</span>";
		
		$my_smenu .= "&nbsp; | &nbsp;";
		
		$color_smenu = "";
		if (isset ( $_GET ["list"] ) && $_GET ["list"] == "per")
			$color_smenu = $_color_smenu;
		
		$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para asignar personal." ) . "\" class=\"link_panel\">";
		
		$my_smenu .= "<a $color_smenu href=\"eventos.php?eve_cod=$eve_cod&list=per\"><strong>Asignar Personal</strong></a>";
		
		$my_smenu .= "</span>";
		
		$my_smenu .= "&nbsp; | &nbsp;";
	
	}
	
	if ($module == "panel.php") 

	{
		
		if (isset ( $_GET ["menu"] ))
			
			$menu = $_GET ["menu"];
		
		else
			
			$menu = 1;
		
		if ($menu == 1) 

		{
			
			if (! isset ( $_GET ["list"] ))
				$_GET ["list"] = "ate";
			
			$_color_smenu = "style=\"color:#007160;font-size:12px;\"";
			
			//$b = false;			

			if ( $_GET ["list"] == "prot" || $_GET ["list"] == "sube" || $_GET ["list"] == "ate" || $_GET ["list"] == "ind" || $_GET ["list"] == "pro" || $_GET ["list"] == "cad" || $_GET ["list"] == "cmp") {
				
				$color_ssmenu = $_color_smenu;
				
				$b = true;
			
			} else {
				
				$color_ssmenu = "";
			
			}
			
			$my_ssmenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Tipo de Proyectos" ) . "\" class=\"link_panel\">";
			
			$my_ssmenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=prot\"><strong>Proyectos</strong></a>";
			
			$my_ssmenu .= "</span>";
			
			$my_ssmenu .= "&nbsp; | &nbsp;";
			
			if ($_GET ["list"] == "pai" || $_GET ["list"] == "dep" || $_GET ["list"] == "mun" || $_GET ["list"] == "prov" || $_GET ["list"] == "com"  ) {
				
				$color_ssmenu = $_color_smenu;
				
				$b1 = true;
			
			} else {
				
				$color_ssmenu = "";
			
			}
			
			$my_ssmenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Tipo de Proyectos" ) . "\" class=\"link_panel\">";
			
			$my_ssmenu .= "<a $color_ssmenu href=\"panel.php?menu=$menu&list=dep\"><strong>Ubicacion Geografica</strong></a>";
			
			$my_ssmenu .= "</span>";
			
			$my_ssmenu .= "&nbsp; | &nbsp;";
			
			if ($_GET ["list"] == "pti" || $_GET ["list"] == "pet" || $_GET ["list"] == "ere") {
				
				$color_ssmenu = $_color_smenu;
				
				$b2 = true;
			
			} else {
				
				$color_ssmenu = "";
			
			}
			
			$my_ssmenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Tipo de Proyectos" ) . "\" class=\"link_panel\">";
			
			$my_ssmenu .= "<a $color_ssmenu href=\"panel.php?menu=$menu&list=pti\"><strong>Procesos</strong></a>";
			
			$my_ssmenu .= "</span>";
			
			$my_ssmenu .= "&nbsp; | &nbsp;";
			
			if ($_GET ["list"] == "cco" || $_GET ["list"] == "cpe" || $_GET ["list"] == "cpc" || $_GET ["list"] == "pco" || $_GET ["list"] == "coa" || $_GET ["list"] == "cca" || $_GET ["list"] == "csu" || $_GET ["list"] == "csc") {
				
				$color_ssmenu = $_color_smenu;
				
				$b3 = true;
			
			} else {
				
				$color_ssmenu = "";
			
			}
			
			$my_ssmenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para configuraci&oacute;n de contactos." ) . "\" class=\"link_panel\">";
			
			$my_ssmenu .= "<a $color_ssmenu href=\"panel.php?menu=$menu&list=coa\"><strong>Contactos</strong></a>";
			
			$my_ssmenu .= "</span>";
			
			$my_ssmenu .= "&nbsp; | &nbsp;";
			
			if ($_GET ["list"] == "fti" || $_GET ["list"] == "tif" || $_GET ["list"] == "pci" || $_GET ["list"] == "uni" || $_GET ["list"] == "tib" || $_GET ["list"] == "bet" || $_GET ["list"] == "evetip" || $_GET ["list"] == "peri")  {
				
				$color_ssmenu = $_color_smenu;
				
				$b4 = true;
			
			} else {
				
				$color_ssmenu = "";
			
			}
			
			$my_ssmenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para configuraic&oacute;n de varios." ) . "\" class=\"link_panel\">";
			
			$my_ssmenu .= "<a $color_ssmenu href=\"panel.php?menu=$menu&list=fti\"><strong>Varios</strong></a>";
			
			$my_ssmenu .= "</span>";
			
			$my_ssmenu .= "&nbsp; | &nbsp;";									if ($_GET ["list"] == "gre" )  {								$color_ssmenu = $_color_smenu;								$b5 = true;						} else {								$color_ssmenu = "";						}			$my_ssmenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Generar reportes" ) . "\" class=\"link_panel\">";						$my_ssmenu .= "<a $color_ssmenu href=\"panel.php?menu=$menu&list=gre\"><strong>Generador Reportes</strong></a>";						$my_ssmenu .= "</span>";						$my_ssmenu .= "&nbsp; | &nbsp;";									if ($_GET ["list"] == "igl" || $_GET ["list"] == "lac" ||  $_GET ["list"] == "procom" )  {								$color_ssmenu = $_color_smenu;								$b6 = true;						} else {								$color_ssmenu = "";						}			$my_ssmenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Configuraci&oacute;n de indicadores" ) . "\" class=\"link_panel\">";						$my_ssmenu .= "<a $color_ssmenu href=\"panel.php?menu=$menu&list=igl\"><strong>Indicadores</strong></a>";						$my_ssmenu .= "</span>";						$my_ssmenu .= "&nbsp; | &nbsp;";
			
			if ($b) {
				
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "prot")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Tipo de Proyectos" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=prot\"><strong>Tipo de Proyecto</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "sube")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Subestados" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=sube\"><strong>Sub Estado</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "ate")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Area Tematica" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=ate\"><strong>Area Tematica</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				/*$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "ind")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Indicadores" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=ind\"><strong>Indicador</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";*/
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "pro")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Programas" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=pro\"><strong>Programa</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "cad")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Cadenas" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=cad\"><strong>Cadena</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";												$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "cmp")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver los componentes" ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=cmp\"><strong>Componentes</strong></a>";								$my_smenu .= "</span>";												$my_smenu .= "</br>";												
			}
			
			if ($b1) {												$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "pai")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Paises" ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=pai\"><strong>Pais</strong></a>";								$my_smenu .= "</span>";								$my_smenu .= "&nbsp; | &nbsp;";				
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "dep")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Departamentos" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=dep\"><strong>Departamento</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "prov")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Provincias" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=prov\"><strong>Provincia</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "mun")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Municipios" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=mun\"><strong>Municipio</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "com")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Comunidades" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=com\"><strong>Comunidad</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
				
				$my_smenu .= "</br>";
			
			}
			
			//$my_smenu.="PROCESOS:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ";			

			if ($b2) {
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "pti")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Proceso Tipo" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=pti\"><strong>Proceso Tipo</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "pet")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Proceso Etapa" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=pet\"><strong>Proceso Etapa</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "ere")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Etapas Requisito" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=ere\"><strong>Etapa Requisito</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
				
				$my_smenu .= "</br>";
			
			}
			
			//$my_smenu.="CONTACTOS: &nbsp;&nbsp; ";			

			if ($b3) {
				
				/*$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "cco")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Contactos" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=cco\"><strong>Contactos</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "cpe")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Personas" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=cpe\"><strong>Personas</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "cpc")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Personas Contacto" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=cpc\"><strong>Personas Contacto</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				*/
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "coa")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Contacto Area" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=coa\"><strong>Contacto Area</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";												$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "csu")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Contacto SubArea" ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=csu\"><strong>Contacto SubArea</strong></a>";								$my_smenu .= "</span>";								$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "cca")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Contacto Categoria" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=cca\"><strong>Contacto Categoria</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";												$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "csc")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Sub Categoria" ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=csc\"><strong>Contacto SubCategoria</strong></a>";								$my_smenu .= "</span>";
				
				
				
				$my_smenu .= "";
				
				$my_smenu .= "</br>";
			
			}
			
			//$my_smenu.="VARIOS: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ";			

			if ($b4) {
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "fti")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Financiamiento Tipo" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=fti\"><strong>Financiamiento Tipo</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "tif")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Tipo Financiador" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=tif\"><strong>Tipo Financiador</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "pci")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Proyecto Ciclo" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=pci\"><strong>Proyecto Ciclo</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "uni")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Unidades" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=uni\"><strong>Unidad</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "tib")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Tipos de Beneficio" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=tib\"><strong>Tipo Beneficio</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "bet")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Tipo de Beneficiarios" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=bet\"><strong>Tipo Beneficiaros</strong></a>";
				
				$my_smenu .= "</span>";				$my_smenu .= "&nbsp; | &nbsp;";												$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "evetip")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Tipos de Evento" ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=evetip\"><strong>Tipo Evento</strong></a>";								$my_smenu .= "</span>";								$my_smenu .= "&nbsp; | &nbsp;";												$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "peri")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Periodicidad" ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=peri\"><strong>Periodicidad</strong></a>";								$my_smenu .= "</span>";						
				
				$my_smenu .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			}					if ($b5) {								$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "gre")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para generar o editar reportes" ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=gre\"><strong>Generador de Reportes</strong></a>";								$my_smenu .= "</span>";								$my_smenu .= "&nbsp; | &nbsp;";										}					if ($b6) {								$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "igl")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para generar o editar Indicadores globales." ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=igl\"><strong>Indicadores Globlales</strong></a>";								$my_smenu .= "</span>";								$my_smenu .= "&nbsp; | &nbsp;";												$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "lac")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para generar o editar actividades." ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=lac\"><strong>Actividades</strong></a>";								$my_smenu .= "</span>";								$my_smenu .= "&nbsp; | &nbsp;";												/*$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "icom")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para relacionar indicadores con componentes." ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=icom\"><strong>Indicadores de componentes</strong></a>";								$my_smenu .= "</span>";								$my_smenu .= "&nbsp; | &nbsp;";*/											/*	$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "procom")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Componentes de Proyectos" ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=procom\"><strong>Componentes</strong></a>";								$my_smenu .= "</span>";								$my_smenu .= "&nbsp; | &nbsp;";*/										}
			
		/*
	    if(!isset($_GET["list"]))$_GET["list"]="fin";
	    $_color_smenu="style=\"color:#007160;font-size:12px;\"";
	    $color_smenu="";if(isset($_GET["list"]) && $_GET["list"]=="fin") $color_smenu=$_color_smenu;
	    $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver el listado de FINANCIADORES")."\" class=\"link_panel\">";
	    $my_smenu.="<a $color_smenu href=\"panel.php?menu=$menu&list=fin\"><strong>Financiadores</strong></a>";
	    $my_smenu.="</span>";
	    $my_smenu.="&nbsp; | &nbsp;";
	    	
	    $color_smenu="";if(isset($_GET["list"]) && $_GET["list"]=="eje") $color_smenu=$_color_smenu;
	    $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver el listado de EJECUTORES")."\" class=\"link_panel\">";
	    $my_smenu.="<a $color_smenu href=\"panel.php?menu=$menu&list=eje\"><strong>Ejecutores</strong></a>";
	    $my_smenu.="</span>";
	    $my_smenu.="&nbsp; | &nbsp;";
	    	
	    $color_smenu="";if(isset($_GET["list"]) && $_GET["list"]=="tec") $color_smenu=$_color_smenu;
	    $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver el listado de SUPERVISORES")."\" class=\"link_panel\">";
	    $my_smenu.="<a $color_smenu href=\"panel.php?menu=$menu&list=tec\"><strong>Supervisores</strong></a>";
	    $my_smenu.="</span>";
	    $my_smenu.="&nbsp; | &nbsp;";
	    	
	    $color_smenu="";if(isset($_GET["list"]) && $_GET["list"]=="fis") $color_smenu=$_color_smenu;
	    $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver el listado de SUPERVISORES EXTERNOS")."\" class=\"link_panel\">";
	    $my_smenu.="<a $color_smenu href=\"panel.php?menu=$menu&list=fis\"><strong>S. Externos</strong></a>";
	    $my_smenu.="</span>";
	    $my_smenu.="&nbsp; | &nbsp;";
	    	
	    $color_smenu="";if(isset($_GET["list"]) && $_GET["list"]=="tid") $color_smenu=$_color_smenu;
	    $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver el listado de TIPOS DE DOCUMENTOS")."\" class=\"link_panel\">";
	    $my_smenu.="<a $color_smenu href=\"panel.php?menu=$menu&list=tid\"><strong>Tipos de documento</strong></a>";
	    $my_smenu.="</span>";
	    $my_smenu.="&nbsp; | &nbsp;";
	    	
	    $color_smenu="";if(isset($_GET["list"]) && $_GET["list"]=="mon") $color_smenu=$_color_smenu;
	    $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver el listado de MONEDAS")."\" class=\"link_panel\">";
	    $my_smenu.="<a $color_smenu href=\"panel.php?menu=$menu&list=mon\"><strong>Monedas</strong></a>";
	    $my_smenu.="</span>";
	    $my_smenu.="&nbsp; | &nbsp;";
	    
	    $color_smenu="";if(isset($_GET["list"]) && $_GET["list"]=="lela") $color_smenu=$_color_smenu;
	    $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver Configuraciones Especiales")."\" class=\"link_panel\">";
	    $my_smenu.="<a $color_smenu href=\"panel.php?menu=3&list=pti\"><strong>Conf. Especiales</strong></a>";
	    $my_smenu.="</span>";
	    */
		
		} 

		else 

		{
			
			if ($menu == 2) {
				
				if (! isset ( $_GET ["list"] ))
					$_GET ["list"] = "usu";
				
				$_color_smenu = "style=\"color:#007160;font-size:12px;\"";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "usu")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de USUARIOS" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=usu\"><strong>Usuarios</strong></a>";
				
				$my_smenu .= "</span>";
				
//		if(check_access_opc(191)==FALSE || check_access_opc(11)==FALSE){ //gggggg
				$my_smenu .= "&nbsp; | &nbsp;";								$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "gru")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de GRUPOS" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=gru\"><strong>Grupos</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";																$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "res_proy")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Oferente-Coordinadores" ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=res_proy\"><strong>Responsables de Proyectos</strong></a>";								$my_smenu .= "</span>";								$my_smenu .= "&nbsp; | &nbsp;";								/*$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "ofe_cor_1")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de Oferente-Coordinadores" ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=ofe_cor_1\"><strong>Coordinadores-Proyecto</strong></a>";								$my_smenu .= "</span>";								$my_smenu .= "&nbsp; | &nbsp;";*/								
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "opc")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de OPCIONES" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=opc\"><strong>Opciones</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "obj")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de OBJETOS" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=obj\"><strong>Objetos</strong></a>";
				
				$my_smenu .= "</span>";
				
				$my_smenu .= "&nbsp; | &nbsp;";
				
				$color_smenu = "";
				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "tio")
					$color_smenu = $_color_smenu;
				
				$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de TIPOS DE OBJETO" ) . "\" class=\"link_panel\">";
				
				$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=tio\"><strong>Tipos de Objeto</strong></a>";
				
				$my_smenu .= "</span>";								$my_smenu .= "&nbsp; | &nbsp;";								$color_smenu = "";				if (isset ( $_GET ["list"] ) && $_GET ["list"] == "back")					$color_smenu = $_color_smenu;								$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de backups de la base de datos" ) . "\" class=\"link_panel\">";								$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=back\"><strong>Backup DB</strong></a>";								$my_smenu .= "</span>";		//}
			
			} else {				
			
			}
		
		}		
		
	 switch(strtolower($_GET["list"]))
	  {
	    case "fin":
	      $name="FINANCIADORES";
	      $boton="<td><img border=0 width='18px' src=\"".$str_path_inc."images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_new_financiador();\" class='my_button' type='button' value='Nuevo FINANCIADOR'></td>";
	      break;
	    case "eje":
	      $name="EJECUTORES";
	      $boton="<td><img border=0 width='18px' src=\"".$str_path_inc."images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_new_ejecutor();\" class='my_button' type='button' value='Nuevo EJECUTOR'></td>";
	      break;
	    case "tec":
	      $name="SUPERVISORES";
	      $boton="<td><img border=0 width='18px' src=\"".$str_path_inc."images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_new_tecnico();\" class='my_button' type='button' value='Nuevo SUPERVIDOR'></td>";
	      break;
	    case "fis":
	      $name="SUPERVISORES EXTERNOS";
	      $boton="<td><img border=0 width='18px' src=\"".$str_path_inc."images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_new_fiscal();\" class='my_button' type='button' value='Nuevo SUPERVIDOR EXTERNO'></td>";
	      break;
	    case "tid":
	      $name="TIPOS DE DOCUMENTOS";
	      $boton="<td><img border=0 width='18px' src=\"".$str_path_inc."images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_new_tipo_documento();\" class='my_button' type='button' value='Nuevo TIPO DE DOCUMENTO'></td>";
	      break;
	    case "mon":
	      $name="MONEDAS";
	      $boton="<td><img border=0 width='18px' src=\"".$str_path_inc."images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_new_monedas();\" class='my_button' type='button' value='Nueva MONEDA'></td>";
	      break;
	    case "tio":
	      $name="TIPO OBJETO";
	      $boton="<td><img border=0 width='18px' src=\"".$str_path_inc."images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_new_tipo_objeto();\" class='my_button' type='button' value='Nuevo TIPO DE OBJETO'></td>";
	      break;	      	    case "back":	      $name="BACKUP DB";	      $boton="<td><img border=0 width='18px' src=\"".$str_path_inc."images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_crear_backup_db();\" class='my_button' type='button' value='BACKUP DB'></td>";	      break;
	    case "obj":
	      $name="OBJETOS";
	      $boton="<td><img border=0 width='18px' src=\"".$str_path_inc."images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_new_objeto();\" class='my_button' type='button' value='Nuevo OBJETO'></td>";
	      break;
	    case "opc":
	      $name="OPCIONES";
	      $boton="<td><img border=0 width='18px' src=\"".$str_path_inc."images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_new_opciones();\" class='my_button' type='button' value='Nueva OPCION'></td>";
	      break;
	    case "gru":
	      $name="GRUPOS";
	      $boton="<td><img border=0 width='18px' src=\"".$str_path_inc."images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_new_grupo();\" class='my_button' type='button' value='Nuevo GRUPO'></td>";
	      break;
	    case "usu":
	      $name="USUARIOS";
	      $boton="<td><img border=0 width='18px' src=\"".$str_path_inc."images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_edit_usuario();\" class='my_button' type='button' value='Nuevo USUARIO'></td>";
	      break;
	    case "bet": 	
	      $name="TIPO DE BENEFICIARIO";		
	      break;
	    case "tib": 	
	      $name="TIPO DE BENEFICIO";		
	      break;
	    case "coa": 	
	      $name="CONTACTO AREA";			
	      break;
	    case "cca": 	
	      $name="CONTACTO CATEGORIA";			
	      break;
	    case "csu": 	
	      $name="CONTACTO SUB AREA";	
	      break;
	    case "ere": 	
	      $name="ETAPA REQUISITO";			
	      break;
	    case "fti":		
	      $name="FINANCIAMIENTO TIPO";		
	      break;	     	    case "tif":			      $name="TIPO FINANCIADOR";			      break;
	    case "pet":		
	      $name="PROCESO ETAPA";			
	      break;
	    case "pti":	
	      $name="PROCESO TIPO";		
	      break;
	    case "pci":	
	      $name="PROYECTO CICLO";			
	      break;
	    case "cad":	
	      $name="CADENA";		
	      break;	      	     case "cmp":		      $name="COMPONENTE";			      break;
	    case "com":		
	      $name="COMUNIDAD";		
	      break;
	    case "dep":	
	      $name="DEPARTAMENTO";		
	      break;	    case "pai":		      $name="PAIS";			      break;
	    case "ind":		
	      $name="INDICADOR";		
	      break;
	    case "mun":		
	      $name="MUNICIPIO";		
	      break;
	    case "pro":		
	      $name="PROGRAMA";		
	      break;
	    case "prov":		
	      $name="PROVINCIA";		
	      break;	    case "procom":			      $name="PROYECTO COMPONENTE";			      break;	      
	    case "prot":		
	      $name="PROYECTO TIPO";		
	      break;
	    case "sube":		
	      $name="SUB-ESTADO";		
	      break;
	    case "uni":		
	      $name="UNIDAD";		
	      break;
	    case "ate":		
	      $name="AREA TEMATICA";		
	      break;	      	    case "gre":			      $name="GENERADOR DE REPORTES";			      break;	    case "igl":			      $name="INDICADOR GLOBAL";			      break;	    case "lac":			      $name="ACTIVIDADES";			      break;
	     
	  }
	
	}
	
	if (isset ( $_GET )) {
	
	}
	
	/*
	 if(isset($pro_cod))
	 {
	 $_SESSION["proyecto_selected_cod"]=$pro_cod;
	 $my_menu.="<li><a href=\"".$str_path_inc."proyecto.resumen.php?id=$pro_cod\" title=\"Proyecto\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#000;font-size:12px;\"><strong>Proyecto</strong></span></a></li>";
	
	
	 $_color_smenu="style=\"color:#007160;font-size:12px;\"";
	 $color_smenu="";
	 if($module=="proyecto.resumen.php")
	 {
	 $color_smenu=$_color_smenu;
	 $_SESSION["last_module"]=$module;
	 }
	 //$my_smenu="<img border=0 width='12px' src=\"".$str_path_inc."images/btnNuevo.gif\" />";
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver el RESUMEN del Proyecto")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."proyecto.resumen.php?id=$pro_cod\"><strong>Resumen</strong></a>";
	 $my_smenu.="</span>";
	
	 $my_smenu.="&nbsp; | &nbsp;";
	
	 $color_smenu="";if($module=="proyecto.avance.php")
	 {
	 $color_smenu=$_color_smenu;
	 $_SESSION["last_module"]=$module;
	 }
	 //$my_smenu.="<img border=0 width='12px' src=\"".$str_path_inc."images/btnNuevo.gif\" />";
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver el AVANCE FÍSICO del Proyecto")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."proyecto.avance.php?id=$pro_cod\"><strong>Avance F&iacute;sico</strong></a>";
	 $my_smenu.="</span>";
	
	 $my_smenu.="&nbsp; | &nbsp;";
	
	 $color_smenu="";if($module=="proyecto.presupuesto.php")
	 {
	 $color_smenu=$_color_smenu;
	 $_SESSION["last_module"]=$module;
	 }
	 //$my_smenu.="<img border=0 width='12px' src=\"".$str_path_inc."images/btnNuevo.gif\" />";
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver la EJECUCIÓN PRESUPUESTARIA del Proyecto")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."proyecto.presupuesto.php?id=$pro_cod\"><strong>Ejecuci&oacute;n Presupuestaria</strong></a>";
	 $my_smenu.="</span>";
	
	 $my_smenu.="&nbsp; | &nbsp;";
	
	 $color_smenu="";if($module=="reportes.proyecto.php")
	 {
	 $color_smenu=$_color_smenu;
	 $_SESSION["last_module"]=$module;
	 }
	 //$my_smenu.="<img border=0 width='12px' src=\"".$str_path_inc."images/btnNuevo.gif\" />";
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver los REPORTES del Proyecto")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."reportes.proyecto.php?id=$pro_cod\"><strong>Reportes</strong></a>";
	 $my_smenu.="</span>";
	
	
	 if(check_access_opc(55)==TRUE)
	 {
	
	 $my_smenu.="&nbsp; | &nbsp;";
	  
	 $color_smenu="";if($module=="proyecto.edit.php")
	 {
	 $color_smenu=$_color_smenu;
	 $_SESSION["last_module"]=$module;
	 }
	 //$my_smenu.="<img border=0 width='12px' src=\"".$str_path_inc."images/editar.gif\" />&nbsp;";
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para MODIFICAR el Proyecto")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."proyecto.edit.php?id=$pro_cod\"><strong>Modificar</strong></a>";
	 $my_smenu.="</span>";
	 }
	 elseif(check_access_opc(57)==TRUE)
	 {
	 $my_smenu.="&nbsp; | &nbsp;";
	  
	 $color_smenu="";if($module=="proyecto.edit.php")
	 {
	 $color_smenu=$_color_smenu;
	 $_SESSION["last_module"]=$module;
	 }
	 //$my_smenu.="<img border=0 width='12px' src=\"".$str_path_inc."images/editar.gif\" />&nbsp;";
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver los DATOS del Proyecto")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."proyecto.edit.php?id=$pro_cod\"><strong>Datos Base</strong></a>";
	 $my_smenu.="</span>";
	 }
	
	
	 if(check_access_opc(56)==TRUE)
	 {
	 //$my_smenu.="&nbsp; &bull; &nbsp;";
	 $my_smenu.="&nbsp; | &nbsp;";
	 //$my_smenu.="<img border=0 width='12px' src=\"".$str_path_inc."images/eliminar.gif\" />&nbsp;";
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ELIMINAR el Proyecto")."\" class=\"link_panel\">";
	 $my_smenu.="<a href=\"#\" onClick=\"xajax_conf_del_proyecto($pro_cod);\"><strong>Eliminar</strong></a>";
	 $my_smenu.="</span>";
	 }
	
	 }
	 */
	
	/*
	 if(isset($_SESSION["ayuda.usuario_selected"]))
	 {
	  
	 if(isset($_GET["ma"]))
	 $ma=$_GET["ma"];
	 elseif(isset($_SESSION["last_module_a"]))
	 $ma=$_SESSION["last_module_a"];
	 else
	 $ma="portada.htm";
	
	 $_color_smenu="style=\"color:#007160;font-size:12px;\"";
	
	 $color_smenu="";if($ma=="portada.htm"){$_SESSION["last_module_a"]=$ma;$color_smenu=$_color_smenu;}
	 $my_smenu="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver la PORTADA")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."ayuda.usuario.php?ma=portada.htm\"><strong>Portada</strong></a>";
	 $my_smenu.="</span>";
	
	 $my_smenu.="&nbsp; | &nbsp;";
	
	 $color_smenu="";if($ma=="acerca_deL.htm"){$_SESSION["last_module_a"]=$ma;$color_smenu=$_color_smenu;}
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver el ACERCA DE")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."ayuda.usuario.php?ma=acerca_deL.htm\"><strong>Acerca</strong></a>";
	 $my_smenu.="</span>";
	 $my_smenu.="&nbsp; | &nbsp;";
	
	 $color_smenu="";if($ma=="ingreso_sistema.htm"){$_SESSION["last_module_a"]=$ma;$color_smenu=$_color_smenu;}
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver el INGRESO AL SISTEMA")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."ayuda.usuario.php?ma=ingreso_sistema.htm\"><strong>Login</strong></a>";
	 $my_smenu.="</span>";
	 $my_smenu.="&nbsp; | &nbsp;";
	
	 $color_smenu="";if($ma=="menu_principal.htm"){$_SESSION["last_module_a"]=$ma;$color_smenu=$_color_smenu;}
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver el MENÚ PRINCIPAL")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."ayuda.usuario.php?ma=menu_principal.htm\"><strong>Menú Principal</strong></a>";
	 $my_smenu.="</span>";
	 $my_smenu.="&nbsp; | &nbsp;";
	
	 $color_smenu="";if($ma=="menu_proyecto.htm"){$_SESSION["last_module_a"]=$ma;$color_smenu=$_color_smenu;}
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver el MENÚ DEL PROYECTO")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."ayuda.usuario.php?ma=menu_proyecto.htm\"><strong>Menú Proyecto</strong></a>";
	 $my_smenu.="</span>";
	 $my_smenu.="&nbsp; | &nbsp;";
	
	 $color_smenu="";if($ma=="ventana_principa.htm"){$_SESSION["last_module_a"]=$ma;$color_smenu=$_color_smenu;}
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver la VENTANA PRINCIPAL")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."ayuda.usuario.php?ma=ventana_principa.htm\"><strong>Ventana Principal</strong></a>";
	 $my_smenu.="</span>";
	 $my_smenu.="&nbsp; | &nbsp;";
	
	 $color_smenu="";if($ma=="crear_modificar_proyecto.htm"){$_SESSION["last_module_a"]=$ma;$color_smenu=$_color_smenu;}
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver cómo CREAR o MODIFICAR PROYECTOS")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."ayuda.usuario.php?ma=crear_modificar_proyecto.htm\"><strong>Crear/Modificar Proy.</strong></a>";
	 $my_smenu.="</span>";
	 $my_smenu.="&nbsp; | &nbsp;";
	
	 $color_smenu="";if($ma=="avance_fisico.htm"){$_SESSION["last_module_a"]=$ma;$color_smenu=$_color_smenu;}
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver cómo hacer el AVANCE FÍSICO")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."ayuda.usuario.php?ma=avance_fisico.htm\"><strong>Avance F&iacute;sico</strong></a>";
	 $my_smenu.="</span>";
	 $my_smenu.="&nbsp; | &nbsp;";
	
	 $color_smenu="";if($ma=="ejecucion_presupuestaria.htm"){$_SESSION["last_module_a"]=$ma;$color_smenu=$_color_smenu;}
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver cómo hacer la EJECUCIÓN PRESUPUESTARIA")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."ayuda.usuario.php?ma=ejecucion_presupuestaria.htm\"><strong>Ejec. Presupuestaria</strong></a>";
	 $my_smenu.="</span>";
	 $my_smenu.="&nbsp; | &nbsp;";
	
	 $color_smenu="";if($ma=="panel_administracion.htm"){$_SESSION["last_module_a"]=$ma;$color_smenu=$_color_smenu;}
	 $my_smenu.="<span style=\"font-size:11px;\" onMouseOver=\"".get_my_tiptext("Click aquí para ver las opciones de SEGURIDAD")."\" class=\"link_panel\">";
	 $my_smenu.="<a $color_smenu href=\"".$str_path_inc."ayuda.usuario.php?ma=panel_administracion.htm\"><strong>Seguridad</strong></a>";
	 $my_smenu.="</span>";
	 }
	 */
	
	$my_menu .= "</ul>";
	
	$my_menu .= "</div>";
	
	$my_menu .= "</td>";
	
	$my_menu .= "</tr>";
	
	$my_menu .= "</table>";
	
	$my_title = "";
	
	/*if(isset($pro_cod))
	{
	  $proyecto=html_entity_decode($db->getval("pro_nom","SELECT pro_nom FROM proyecto WHERE pro_cod=$pro_cod"));
	  $my_title.="<fieldset class=\"field_title\">";
	  $my_title.="<table width='100%' class='table_box' border=0><tr>";
	  $my_title.="<td width=\"100%\" style=\"color:#333333; font-size:16px;text-align:center;\"><strong>".strtoupper($proyecto)."</strong></td>";
	  $my_title.="</tr></table>";
	  $my_title.="</fieldset>";
	}*/
	
	//$proyecto es el titulo que viene luego de las pestanias	

	switch ($module) {
		
		case "reportes.globales.php" :
			
			$proyecto = "REPORTES GLOBALES - GESTIÓN " . date ( "Y" );
			
			break;
		
		case "ayuda.usuario.php" :
			
			$proyecto = "MANUAL DE USUARIO";
			
			break;
		
		case "procesos.seguidos.php" :
			
			$proyecto = "SEGUIMIENTO DE PROCESOS";
			
			break;
		
		case "etapas.requisitos.php" :
			
			$proyecto = "ETAPAS DEL PROCESO";
			
			break;
		
		case "index.php" :
			
			$proyecto = "SEGUIMIENTO DE PROYECTOS";
			
			break;
		
		case "proyecto.edit.php" :
			
			if ($pro_cod == - 1) {
				
				$proyecto = "NUEVO PROYECTO";
			
			} else {
				
				$dbx = new MySql ( );
				
				$name =  $dbx->getval ( "pro_id", "SELECT pro_id FROM proyecto WHERE pro_cod=$pro_cod" );								if($dbx->getval ( "pro_edi", "SELECT pro_edi FROM proyecto WHERE pro_cod=$pro_cod" ))					$name.="  <font size='-1' color='#FF0000'>(EN ESPERA DE APROBACIÓN)</font>";
				
				$nombre_ori = $name;				$name=char_normalize_inversa($name);
				$proyecto = "PROYECTO : $name";
			
			}
			
			break;
		case "indicadores.php" :						$proyecto = "INDICADORES";						break;
		case "panel.php" :
			if(!isset($name))				$name="";
			$proyecto = $name;
			
			$nombre_ori = $name;
			$botonnuevo = $boton;
			
			break;
		case "eventos.php" :
			
			$proyecto = "SIMONPRO - EVENTOS";
			
			$nombre_ori = $proyecto;
			
			break;
		case "contactos.edit.php" :
			
			$proyecto = "SIMONPRO - CONTACTOS";
			
			$nombre_ori = $proyecto;
			
			break;			
		default :
			
			$proyecto = "SIMONPRO";
			
			$nombre_ori = $proyecto;
			
			break;
	
	}
	
	
	$my_title .= "<fieldset class=\"field_title\">";
	
	$my_title .= "<table width='100%' class='table_box' border=0><tr>";
	
	$my_title .= "<td width=\"100%\" style=\"color:#333333; font-size:16px;text-align:center;\"  ><strong>" . strtoupper ( $proyecto ) . "</strong></td>";
	
	//aniadimos botones de control para crear	

	if (check_access_opc ( 63 ) == TRUE && $module == "index.php") 

	{
		
		$my_title .= "<td><img border=0 width='18px' src=\"" . $str_path_inc . "images/btnNuevo.gif\" /></td><td><input onclick=\"document.location.href='proyecto.edit.php'\" class='my_button' type='button' value='Nuevo Proyecto'></td>";
	
	}

	if (isset($_GET ["list"]) && check_access_opc ( 71 ) == TRUE && $module == "proyecto.edit.php" &&  $_GET ["list"] == "con") 

	{
		
		$codigo_proy = $_GET ["pro_cod"];
		
		$my_title .= "<td><img border=0 width='18px' src=\"" . $str_path_inc . "images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_edit_contacto(0,$codigo_proy,3);\" class='my_button' type='button' value='Nuevo Contacto'></td>";
	
	}
	
	if (check_access_opc ( 152 ) == TRUE && $module == "eventos.php" && ! isset ( $_GET ['eve_cod'] )) 

	{
		$codigo_evento = -1;						if(check_access_opc(166)==TRUE)					$my_title .= "<td><img border=0 width='18px' src=\"" . $str_path_inc . "images/agenda.gif\" /></td><td><input onclick=\"location.href='eventos.php?list=gafdip';\" class='my_button' type='button' value='Configurar Impresiones'></td>";			
		if(check_access_opc(152)==TRUE)		
			$my_title .= "<td><img border=0 width='18px' src=\"" . $str_path_inc . "images/agenda.gif\" /></td><td><input onclick=\"xajax_edit_evento(-1);\" class='my_button' type='button' value='Nuevo Evento'></td>";
	
	}
	
	if (check_access_opc ( 48 ) == TRUE && $module == "procesos.seguidos.php") 

	{
		
		$my_title .= "<td><img border=0 width='18px' src=\"" . $str_path_inc . "images/btnNuevo.gif\" /></td><td><input onclick=\"xajax_new_proceso();\" class='my_button' type='button' value='Nuevo Proceso'></td>";
	
	}
	
	if ($module == "panel.php") {
		
		$my_title .= $botonnuevo;
	
	}
	
	$my_title .= "</tr></table>";
	
	$my_title .= "</fieldset>";		$name_proy="";		$dbt = new MySql ( );	if(isset($_GET['pro_cod']))	{		$name_proy =  $dbt->getval ( "pro_nom", "SELECT pro_nom FROM proyecto WHERE pro_cod=$pro_cod" );				if(isset($name_proy) && $name_proy!="")			$my_title.="<br><font face='Tahoma, Geneva, sans-serif' size='-1'><strong>$name_proy</strong></font>";
	}
	//$my_menu.="<fieldset class=\"field_title\"><strong>".$proyecto."</strong></fieldset><br><br>";	

	$my_menu .= $my_title;
	
	$my_menu .= "<table align='center' border='0' width='95%' class='table'>\n";
	
	if ($b || $b1 || $b2 || $b3 || $b4 || $b5 || $b6) {
		
		$my_menu .= "<tr>";
		
		$my_menu .= "<th align='center'>";
		
		$my_menu .= $my_ssmenu;
		
		$my_menu .= "</th>";
		
		$my_menu .= "</tr>";
	
	}
	
	$my_menu .= "<tr>";
	
	$my_menu .= "<th align='center'>";
	
	$my_menu .= $my_smenu;
	
	$my_menu .= "</th>";
	
	$my_menu .= "</tr>";
	
	$my_menu .= "<tr><td></td></tr>";
	
	$my_menu .= "</table>";
	
	echo $my_menu;
	
	?>