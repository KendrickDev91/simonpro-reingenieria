<?php

//if(!empty($_SERVER['HTTP_REFERER'])) echo $_SERVER['HTTP_REFERER'];

$module = basename ( $_SERVER ['PHP_SELF'] );

//echo $module;

$my_menu = "";

$my_smenu = "";

$my_menu .= "<table align='center' border='0' cellpadding=0 cellspacing=0 class='table_box'>\n";

$my_menu .= "<tr>";

$my_menu .= "<td align='center'>";

$my_menu .= "<div align='center' id=\"tabs\" style='text-align:center;'>";

$my_menu .= "<ul>";

if ($module == "index.php")
	
	$my_menu .= "<li><a href=\"" . $str_path_inc . "index.php\" title=\"Lista de Proyectos\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#000;font-size:12px;\">Lista de Proyectos</span></a></li>";

else
	
	$my_menu .= "<li><a href=\"" . $str_path_inc . "index.php\" title=\"Lista de Proyectos\"><span style=\"font-size:12px;\">Lista de Proyectos</span></a></li>";

$_color_smenu = "style=\"color:#007160;font-size:12px;\"";

if ($module == "panel.php") 

{
	
	if (isset ( $_GET ["menu"] ))
		
		$menu = $_GET ["menu"];
	
	else
		
		$menu = 1;
	
	if ($menu == 1) 

	{
		
		if (! isset ( $_GET ["list"] ))
			$_GET ["list"] = "fin";
		
		$my_menu .= "<li><a href=\"panel.php?menu=1\" title=\"Opciones Generales\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#000;font-size:12px;\">Opciones Generales</span></a></li>";
		
		$my_menu .= "<li><a href=\"panel.php?menu=2\" title=\"Opciones de Seguridad\"><span style=\"font-size:12px;\">Opciones de Seguridad</span></a></li>";
		
		$color_smenu = "";
		if (isset ( $_GET ["list"] ) && $_GET ["list"] == "fin")
			$color_smenu = $_color_smenu;
		
		$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de FINANCIADORES" ) . "\" class=\"link_panel\">";
		
		$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=fin\"><strong>Financiadores</strong></a>";
		
		$my_smenu .= "</span>";
		
		$my_smenu .= "&nbsp; | &nbsp;";
		
		$color_smenu = "";
		if (isset ( $_GET ["list"] ) && $_GET ["list"] == "eje")
			$color_smenu = $_color_smenu;
		
		$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de EJECUTORES" ) . "\" class=\"link_panel\">";
		
		$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=eje\"><strong>Ejecutores</strong></a>";
		
		$my_smenu .= "</span>";
		
		$my_smenu .= "&nbsp; | &nbsp;";
		
		$color_smenu = "";
		if (isset ( $_GET ["list"] ) && $_GET ["list"] == "tec")
			$color_smenu = $_color_smenu;
		
		$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de SUPERVISORES" ) . "\" class=\"link_panel\">";
		
		$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=tec\"><strong>Supervisores</strong></a>";
		
		$my_smenu .= "</span>";
		
		$my_smenu .= "&nbsp; | &nbsp;";
		
		$color_smenu = "";
		if (isset ( $_GET ["list"] ) && $_GET ["list"] == "fis")
			$color_smenu = $_color_smenu;
		
		$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de SUPERVISORES EXTERNOS" ) . "\" class=\"link_panel\">";
		
		$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=fis\"><strong>S. Externos</strong></a>";
		
		$my_smenu .= "</span>";
		
		$my_smenu .= "&nbsp; | &nbsp;";
		
		$color_smenu = "";
		if (isset ( $_GET ["list"] ) && $_GET ["list"] == "tid")
			$color_smenu = $_color_smenu;
		
		$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de TIPOS DE DOCUMENTOS" ) . "\" class=\"link_panel\">";
		
		$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=tid\"><strong>Tipos de documento</strong></a>";
		
		$my_smenu .= "</span>";
		
		$my_smenu .= "&nbsp; | &nbsp;";
		
		$color_smenu = "";
		if (isset ( $_GET ["list"] ) && $_GET ["list"] == "mon")
			$color_smenu = $_color_smenu;
		
		$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de MONEDAS" ) . "\" class=\"link_panel\">";
		
		$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=mon\"><strong>Monedas</strong></a>";
		
		$my_smenu .= "</span>";
	
	} 

	else 

	{
		
		$my_menu .= "<li><a href=\"panel.php?menu=1\" title=\"Opciones Generales\"><span style=\"font-size:12px;\">Opciones Generales</span></a></li>";
		
		$my_menu .= "<li><a href=\"panel.php?menu=2\" title=\"Opciones de Seguridad\" style=\"background-position:0% -42px;\"><span style=\"background-position:100% -42px;color:#000;font-size:12px;\">Opciones de Seguridad</span></a></li>";
		
		if (! isset ( $_GET ["list"] ))
			$_GET ["list"] = "usu";
		
		$color_smenu = "";
		if (isset ( $_GET ["list"] ) && $_GET ["list"] == "usu")
			$color_smenu = $_color_smenu;
		
		$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de USUARIOS" ) . "\" class=\"link_panel\">";
		
		$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=usu\"><strong>Usuarios</strong></a>";
		
		$my_smenu .= "</span>";
		
		$my_smenu .= "&nbsp; | &nbsp;";
		
		$color_smenu = "";
		if (isset ( $_GET ["list"] ) && $_GET ["list"] == "gru")
			$color_smenu = $_color_smenu;
		
		$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para ver el listado de GRUPOS" ) . "\" class=\"link_panel\">";
		
		$my_smenu .= "<a $color_smenu href=\"panel.php?menu=$menu&list=gru\"><strong>Grupos</strong></a>";
		
		$my_smenu .= "</span>";
		
		$my_smenu .= "&nbsp; | &nbsp;";
		
		//esta parte es la que se modifico		

		$color_smenu = "";
		if (isset ( $_GET ["list"] ) && $_GET ["list"] == "mkr")
			$color_smenu = $_color_smenu;
		
		$my_smenu .= "<span style=\"font-size:11px;\" onMouseOver=\"" . get_my_tiptext ( "Click aquí para editar Tablas de Configuracion" ) . "\" class=\"link_panel\">";
		
		$my_smenu .= "<a $color_smenu href=\"phpmaker/index.php\"><strong>Configuraciones Generales</strong></a>";
		
		$my_smenu .= "</span>";
		
		$my_smenu .= "&nbsp; | &nbsp;";
		
		//fin de la modificacion		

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
		
		$my_smenu .= "</span>";
	
	}

}

$my_menu .= "</ul>";

$my_menu .= "</div>";

$my_menu .= "</td>";

$my_menu .= "</tr>";

$my_menu .= "</table>";

$my_title = "";

$proyecto = "PANEL DE ADMINISTRACIÓN";

$my_title .= "<fieldset class=\"field_title\">";

$my_title .= "<table width='100%' class='table_box' border=0><tr>";

$my_title .= "<td width=\"100%\" style=\"color:#333333; font-size:16px;text-align:center;\"><strong>" . strtoupper ( $proyecto ) . "</strong></td>";

$my_title .= "</tr></table>";

$my_title .= "</fieldset>";

//$my_menu.="<fieldset class=\"field_title\"><strong>".$proyecto."</strong></fieldset><br><br>";

$my_menu .= $my_title;

$my_menu .= "<table align='center' border='0' width='95%' class='table'>\n";

$my_menu .= "<tr>";

$my_menu .= "<th align='center'>";

$my_menu .= $my_smenu;

$my_menu .= "</th>";

$my_menu .= "</tr>";

$my_menu .= "</table>";

echo $my_menu;

?>