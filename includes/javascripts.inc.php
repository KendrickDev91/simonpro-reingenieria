<?php

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
?>

<?php
if (! isset ( $str_path_inc ))
	$str_path_inc = "";

?>



<!--Comprueba si está logeado-->

<script language="javascript">
	setInterval('xajax_is_logged()', <?php
	echo (session_cache_expire () * 1000) + 5000;
	?>);
</script>







<script language="javascript"
	src="<?php
	echo $str_path_inc;
	?>js/input_validator.js"
	type="text/javascript"></script>

<script language="javascript"
	src="<?php
	echo $str_path_inc;
	?>js/functions.js"
	type="text/javascript"></script>

<script language="javascript"
	src="<?php
	echo $str_path_inc;
	?>lib/balloon/wz_tooltip.js"
	type="text/javascript"></script>

<script language="javascript"
	src="<?php
	echo $str_path_inc;
	?>lib/balloon/tip_balloon.js"
	type="text/javascript"></script>

<script language="javascript"
	src="<?php
	echo $str_path_inc;
	?>js/modaldbox.js"
	type="text/javascript"></script>



<script language="javascript"
	src="<?php
	echo $str_path_inc;
	?>js/loading.js"
	type="text/javascript"></script>

<script language="javascript"
	src="<?php
	echo $str_path_inc;
	?>js/controles.js"
	type="text/javascript"></script>

	
<script language="javascript"
	src="<?php
	echo $str_path_inc;
	?>js/AC_RunActiveContent.js"
	type="text/javascript"></script>
	
<script language="javascript" type="text/javascript"
	src="<?php
	echo $str_path_inc;
	?>lib/cesar/js/calculos_lon_lat.js"></script>
<script language="javascript" type="text/javascript"
	src="<?php
	echo $str_path_inc;
	?>lib/cesar/js/funciones_js.js"></script>
	


<script type="text/javascript" src="<?php
	echo $str_path_inc;
	?>lib/uploadify/jquery-1.4.2.min.js"></script>


<script type="text/javascript" src="<?php
	echo $str_path_inc;
	?>js/jquery/jquery-ui-1.8.13.custom.min.js"></script>
<script type="text/javascript" src="<?php
	echo $str_path_inc;
	?>lib/cesar/js/jquery.cookie.js"></script>	
	


<script type="text/javascript" src="<?php
	echo $str_path_inc;
	?>lib/uploadify/swfobject.js"></script>

<script type="text/javascript" src="<?php
	echo $str_path_inc;
	?>lib/uploadify/jquery.uploadify.v2.1.4.min.js"></script>
	
<script type="text/javascript" src="<?php
	echo $str_path_inc;
	?>lib/jdownload/jquery.jdownload.js"></script>









