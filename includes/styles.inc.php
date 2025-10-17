<?php
if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
?>
<?php
if (! isset ( $str_path_inc ))
	$str_path_inc = "";
?>

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>css/estilos.css" />

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>css/tables.css" />

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>css/modaldbox.css" />

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>lib/dtree/dtree.css" />

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>css/tabs.css" />

<!--<link rel="stylesheet" type="text/css"-->
<!--	href="<?php
	echo $str_path_inc;
	?>lib/dragdrop/dragdrop.css" />-->

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>css/modules.css" />

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>css/link_menu.css" />
	
	
<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>css/jquery-ui.css" />



<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>lib/cesar/css/contenedor_tree.css" />

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>lib/cesar/css/default_tree/style.css" />
	

<link href="<?php
	echo $str_path_inc;
	?>lib/uploadify/uploadify.css" type="text/css" rel="stylesheet" />

<link href="<?php
	echo $str_path_inc;
	?>lib/jdownload/jquery.jdownload.css" type="text/css" rel="stylesheet" />	
<link href="<?php
	echo $str_path_inc;
	?>lib/jdownload/jquery-ui.css" type="text/css" rel="stylesheet" />	







