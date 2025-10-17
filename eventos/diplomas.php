<?php

include_once '../lib/mysql/mysql.php';
include_once '../includes/php_functions.inc.php';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>..::DIPLOMAS::..</title>
<meta HTTP-EQUIV="Pragma" CONTENT="no-cache">
<meta HTTP-EQUIV="Expires" CONTENT="-1">
</head>

<body bgcolor="#CCCCCC">
<center>

<?php

if (isset ( $_GET ['eve_cod'] ) && isset($_GET ['datos']))
{
	$eve_cod = $_GET ['eve_cod'];
	$cpe_cods=array();
	$cpe_cods = unserialize ( urldecode ( $_GET ['datos'] ) );
	$tipo = $_GET ['tipo'];
	generarContenidoFlash ( $eve_cod ,$cpe_cods, $tipo);
}
else echo "No se pudo obtener los datos necesarios para generar los diplomas.";


function generarContenidoFlash($eve_cod = 0,$cpe_cods, $tipo) {
	//$cod_participantes = array ("44", "45", "46", "47", "48", "49", "50", "51", "52", "53", "54", "55", "56", "57", "58" );
	
	$dbx=new MySQL();
	$dby=new MySQL();
	
	if($dbx->get("SELECT * FROM evento WHERE eve_cod=$eve_cod"))
	{
	
		$vars_nombre = "";
		
		$vars_apellido = "";
		$vars_asociacion = "";
		$fecha = $dbx->field('eve_fei');
		$nombre_evento = "";
		
		$nombre_evento = $dbx->field('eve_nom');
		$texto_ini = $dbx->field('eve_tx1');
		$titulo = $dbx->field('eve_tit');
		$descripcion = $dbx->field('eve_tx2');
		$fecha = $dbx->field('eve_ftx');
		$firma1_a = $dbx->field('eve_fi1_a');
		$firma1_b = $dbx->field('eve_fi1_b');
		$firma1_c = $dbx->field('eve_fi1_c');
		$firma2_a = $dbx->field('eve_fi2_a');
		$firma2_b = $dbx->field('eve_fi2_b');
		$firma2_c = $dbx->field('eve_fi2_c');
		$firma3_a = $dbx->field('eve_fi3_a');
		$firma3_b = $dbx->field('eve_fi3_b');
		$firma3_c = $dbx->field('eve_fi3_c');
		$dir_img = $dbx->field('eve_lo1');
		
		$dir_img_firma01 = $dbx->field('eve_fi1');
		$dir_img_firma02 = $dbx->field('eve_fi2');
		$dir_img_firma03 = $dbx->field('eve_fi3');
		
		
		
		
		$primero = TRUE;
		foreach ( $cpe_cods as $index => $cpe_cod ) 
		{
			if ($dby->get ( "SELECT cpe_nom,cpe_app,cpe_apm FROM contacto_persona WHERE cpe_cod=$cpe_cod" )) {
				if ($primero) {
					$vars_nombre .= $dby->field ( 'cpe_nom' )." ".$dby->field ( 'cpe_app' ) . " " . $dby->field ( 'cpe_apm' );
					
					$vars_asociacion .= getNombreContacto($cpe_cod);
					$primero = FALSE;
				} else {
					$vars_nombre .= "_._" . $dby->field ( 'cpe_nom' )." ".$dby->field ( 'cpe_app' ) . " " . $dby->field ( 'cpe_apm' );
					
					//$vars_asociacion .= "_._" . getNombreContacto($cpe_cod);
				}
			
			}
		}
		/*$texto_ini="Fundación Valles, a través del Servicio de Información y Análisis de Mercados Agropecuarios (SIMA), otorga el presente:";
		$titulo="Reconocimiento";
		$descripcion="por su participación en el V Encuentro de Mayoristas y por su aporte en la sociedad, al brindar información constante y fidedigna respecto a la dinámica de los mercados agropecuarios.";
		$fecha="Cochabamba, 9 de diciembre de 2010";
		$firma1_a="Cesarin";
		$firma1_b="Director";
		$firma1_c="FVALLE";
		$firma2_a="";
		$firma2_b="";
		$firma2_c="";
		$firma3_a="";
		$firma3_b="";
		$firma3_c="";*/
		
		//$dir_img="cargadas/fdta_logo.jpg";
		if( isset($dir_img) && $dir_img!="" )
			$dir_img="cargadas/".$dir_img;
			
			
		if( isset($dir_img_firma01) && $dir_img_firma01!="" )
			$dir_img_firma01="cargadas/".$dir_img_firma01;
		if( isset($dir_img_firma02) && $dir_img_firma02!="" )
			$dir_img_firma02="cargadas/".$dir_img_firma02;
		if( isset($dir_img_firma03) && $dir_img_firma03!="" )
			$dir_img_firma03="cargadas/".$dir_img_firma03;
		
		$texto_ini=char_normalize($texto_ini);
		$titulo=char_normalize($titulo);
		$vars_nombre=char_normalize($vars_nombre);
		$descripcion=char_normalize($descripcion);
		$fecha=char_normalize($fecha);
		
		$firma1_a=char_normalize($firma1_a);
		$firma1_b=char_normalize($firma1_b);
		$firma1_c=char_normalize($firma1_c);
		$firma2_a=char_normalize($firma2_a);
		$firma2_b=char_normalize($firma2_b);
		$firma2_c=char_normalize($firma2_c);
		$firma3_a=char_normalize($firma3_a);
		$firma3_b=char_normalize($firma3_b);
		$firma3_c=char_normalize($firma3_c);
		
		if($tipo==1)
		{
			$contenido = "
					<br>
					<object width='800' height='650'>
					   <param name='Diploma_FV_05' value='Diploma_FV_05.swf' />
					   <param name='FlashVars' value='texto_ini=$texto_ini&titulo=$titulo&nombre=$vars_nombre&descripcion=$descripcion&fecha=$fecha
					    &firma1_a=$firma1_a&firma1_b=$firma1_b&firma1_c=$firma1_c
					    &firma2_a=$firma2_a&firma2_b=$firma2_b&firma2_c=$firma2_c
					    &firma3_a=$firma3_a&firma3_b=$firma3_b&firma3_c=$firma3_c&dir_img=$dir_img
					    &dir_firma_img_01=$dir_img_firma01&dir_firma_img_02=$dir_img_firma02&dir_firma_img_03=$dir_img_firma03
					    '  />
					   <embed src='Diploma_FV_05.swf' width='800' height='650'
					    FlashVars='texto_ini=$texto_ini&titulo=$titulo&nombre=$vars_nombre&descripcion=$descripcion&fecha=$fecha
					    &firma1_a=$firma1_a&firma1_b=$firma1_b&firma1_c=$firma1_c
					    &firma2_a=$firma2_a&firma2_b=$firma2_b&firma2_c=$firma2_c
					    &firma3_a=$firma3_a&firma3_b=$firma3_b&firma3_c=$firma3_c&dir_img=$dir_img
					    &dir_firma_img_01=$dir_img_firma01&dir_firma_img_02=$dir_img_firma02&dir_firma_img_03=$dir_img_firma03
					    ' />
					</object>";
		}
		if($tipo==2)
		{
			$contenido = "
					<br>
					<object width='800' height='650'>
					   <param name='Diploma_X_mc1 value='Diploma_X_mc1.swf' />
					   <param name='FlashVars' value='texto_ini=$texto_ini&titulo=$titulo&nombre=$vars_nombre&descripcion=$descripcion&fecha=$fecha
					    &firma1_a=$firma1_a&firma1_b=$firma1_b&firma1_c=$firma1_c
					    &firma2_a=$firma2_a&firma2_b=$firma2_b&firma2_c=$firma2_c
					    &firma3_a=$firma3_a&firma3_b=$firma3_b&firma3_c=$firma3_c&dir_img=$dir_img
					    &dir_firma_img_01=$dir_img_firma01&dir_firma_img_02=$dir_img_firma02&dir_firma_img_03=$dir_img_firma03
					    '  />
					   <embed src='Diploma_X_mc1.swf' width='800' height='650'
					    FlashVars='texto_ini=$texto_ini&titulo=$titulo&nombre=$vars_nombre&descripcion=$descripcion&fecha=$fecha
					    &firma1_a=$firma1_a&firma1_b=$firma1_b&firma1_c=$firma1_c
					    &firma2_a=$firma2_a&firma2_b=$firma2_b&firma2_c=$firma2_c
					    &firma3_a=$firma3_a&firma3_b=$firma3_b&firma3_c=$firma3_c&dir_img=$dir_img
					    &dir_firma_img_01=$dir_img_firma01&dir_firma_img_02=$dir_img_firma02&dir_firma_img_03=$dir_img_firma03
					    ' />
					</object>";
		}
		
		print $contenido;
	}
	else print "Lo sentimos pero no se pudo obtener los datos correspondientes para este evento.";
}

function getNombreContacto($cpe_cod)
{
	$dbz=new MySQL();
	$con_cod=$dbz->getval("cpc_con_cod","SELECT cpc_con_cod FROM contactopersona_contacto WHERE cpc_cpe_cod=$cpe_cod LIMIT 1");
	if(isset($con_cod))
	{
		$nombre_contacto="";
		$nombre_contacto=$dbz->getval("con_nom","SELECT con_nom FROM contacto WHERE con_cod=$con_cod LIMIT 1");
		return $nombre_contacto;
	}
	else return "XXXXX";
}

?>
</center>
</body>
</html>