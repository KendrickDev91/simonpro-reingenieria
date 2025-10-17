<?php

// Menu
define("EW_MENUBAR_CLASSNAME", "ewMenuBarVertical", TRUE);
define("EW_MENUBAR_SUBMENU_CLASSNAME", "", TRUE);
?>
<?php

// MenuItem Adding event
function MenuItem_Adding(&$Item) {

	//var_dump($Item);
	// Return FALSE if menu item not allowed

	return TRUE;
}
?>
<!-- Begin Main Menu -->
<div class="phpmaker">
<?php

// Generate all menu items
$RootMenu = new cMenu("RootMenu");
$RootMenu->IsRoot = TRUE;
$RootMenu->AddMenuItem(2, $Language->MenuPhrase("2", "MenuText"), "componentelist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(3, $Language->MenuPhrase("3", "MenuText"), "proyecto_tipolist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(4, $Language->MenuPhrase("4", "MenuText"), "subestadolist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(5, $Language->MenuPhrase("5", "MenuText"), "area_tematicalist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(6, $Language->MenuPhrase("6", "MenuText"), "indicadorlist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(7, $Language->MenuPhrase("7", "MenuText"), "programalist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(8, $Language->MenuPhrase("8", "MenuText"), "cadenalist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(9, $Language->MenuPhrase("9", "MenuText"), "departamentolist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(10, $Language->MenuPhrase("10", "MenuText"), "paislist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(11, $Language->MenuPhrase("11", "MenuText"), "unidadlist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(12, $Language->MenuPhrase("12", "MenuText"), "provincialist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(13, $Language->MenuPhrase("13", "MenuText"), "municipiolist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(14, $Language->MenuPhrase("14", "MenuText"), "comunidadlist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(15, $Language->MenuPhrase("15", "MenuText"), "proceso_tipolist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(16, $Language->MenuPhrase("16", "MenuText"), "proceso_etapalist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(17, $Language->MenuPhrase("17", "MenuText"), "etapa_requisitoslist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(18, $Language->MenuPhrase("18", "MenuText"), "contacto_arealist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(19, $Language->MenuPhrase("19", "MenuText"), "contacto_subarealist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(20, $Language->MenuPhrase("20", "MenuText"), "contacto_categorialist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(21, $Language->MenuPhrase("21", "MenuText"), "contacto_subcategorialist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(22, $Language->MenuPhrase("22", "MenuText"), "financiamiento_tipolist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(23, $Language->MenuPhrase("23", "MenuText"), "tipo_financiadorlist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(24, $Language->MenuPhrase("24", "MenuText"), "proyecto_ciclolist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(25, $Language->MenuPhrase("25", "MenuText"), "beneficio_tipolist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(26, $Language->MenuPhrase("26", "MenuText"), "beneficiario_tipolist.php", -1, "", TRUE);
$RootMenu->AddMenuItem(27, $Language->MenuPhrase("27", "MenuText"), "evento_tipolist.php", -1, "", TRUE);
$RootMenu->Render();
?>
</div>
<!-- End Main Menu -->
