<?php

include_once '../lib/mysql/mysql.php';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>..::GAFETES::..</title>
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
	
	generarContenidoFlash ( $eve_cod ,$cpe_cods,$tipo);
}
else echo "No se pudo obtener los datos necesarios para generar los gafetes.";


function generarContenidoFlash($eve_cod = 0,$cpe_cods,$tipo=1) {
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
		
		
		$primero = TRUE;
		foreach ( $cpe_cods as $index => $cpe_cod ) 
		{
			if ($dby->get ( "SELECT cpe_nom,cpe_app,cpe_apm FROM contacto_persona WHERE cpe_cod=$cpe_cod" )) {
				if ($primero) {
					$vars_nombre .= $dby->field ( 'cpe_nom' );
					$vars_nombre_array=explode(" ",$vars_nombre);
					$vars_nombre=$vars_nombre_array[0];
					
					$vars_apellido .= $dby->field ( 'cpe_app' ) ;//. " " . $dby->field ( 'cpe_apm' );
					$vars_asociacion .= getNombreContacto($cpe_cod);
					$primero = FALSE;
				} else {
					$vars_nombre .= "_._" . $dby->field ( 'cpe_nom' );
					$vars_nombre_array=explode(" ",$vars_nombre);
					$vars_nombre=$vars_nombre_array[0];
					$vars_apellido .= "_._" . $dby->field ( 'cpe_app' ) ;//. " " . $dby->field ( 'cpe_apm' );
					$vars_asociacion .= "_._" . getNombreContacto($cpe_cod);
				}
			
			}
		}
		if($tipo==1)
		{
			$contenido = "<object width='615' height='703'>
					   <param name='gafete_FV' value='gafete_FV.swf' />
					   <param name='FlashVars' value='var1=valor1&var2=valor2' />
					   <embed src='gafete_FV.swf' width='615' height='703'
					    FlashVars='nombres=$vars_nombre&apellidos=$vars_apellido&asociacion=".char_normalize_inversa($vars_asociacion)."&nom_evento=$nombre_evento&fecha=$fecha'/>
					</object>";
		}
		if($tipo==2)
		{
			$contenido = "<object width='615' height='703'>
					   <param name='gafete_X_mac_fvalle' value='gafete_X_mac_fvalle.swf' />
					   <param name='FlashVars' value='var1=valor1&var2=valor2' />
					   <embed src='gafete_X_mac_fvalle.swf' width='615' height='703'
					    FlashVars='nombres=$vars_nombre&apellidos=$vars_apellido&asociacion=".char_normalize_inversa($vars_asociacion)."&nom_evento=$nombre_evento&fecha=$fecha'/>
					</object>";
		}
		if($tipo==3)
		{
			$contenido = "<object width='615' height='703'>
					   <param name='gafete_FV_responsable' value='gafete_FV_responsable.swf' />
					   <param name='FlashVars' value='var1=valor1&var2=valor2' />
					   <embed src='gafete_FV_responsable.swf' width='615' height='703'
					    FlashVars='nombres=$vars_nombre&apellidos=$vars_apellido&asociacion=".char_normalize_inversa($vars_asociacion)."&nom_evento=$nombre_evento&fecha=$fecha'/>
					</object>";
		}
		if($tipo==4)
		{
			$contenido = "<object width='615' height='703'>
					   <param name='gafete_X_responsable_mac_fvalle' value='gafete_X_responsable_mac_fvalle.swf' />
					   <param name='FlashVars' value='var1=valor1&var2=valor2' />
					   <embed src='gafete_X_responsable_mac_fvalle.swf' width='615' height='703'
					    FlashVars='nombres=$vars_nombre&apellidos=$vars_apellido&asociacion=".char_normalize_inversa($vars_asociacion)."&nom_evento=$nombre_evento&fecha=$fecha'/>
					</object>";
		}
		if($tipo==5)
		{
			$contenido = "<object width='615' height='703'>
					   <param name='gafete_FV_blanco' value='gafete_FV_blanco.swf' />
					   <param name='FlashVars' value='var1=valor1&var2=valor2' />
					   <embed src='gafete_FV_blanco.swf' width='615' height='703'
					    FlashVars='nombres=$vars_nombre&apellidos=$vars_apellido&asociacion=".char_normalize_inversa($vars_asociacion)."&nom_evento=$nombre_evento&fecha=$fecha'/>
					</object>";
		}
		if($tipo==6)
		{
			$contenido = "<object width='615' height='703'>
					   <param name='gafete_X_blanco_mac_fvalle' value='gafete_X_blanco_mac_fvalle.swf' />
					   <param name='FlashVars' value='var1=valor1&var2=valor2' />
					   <embed src='gafete_X_blanco_mac_fvalle.swf' width='615' height='703'
					    FlashVars='nombres=$vars_nombre&apellidos=$vars_apellido&asociacion=".char_normalize_inversa($vars_asociacion)."&nom_evento=$nombre_evento&fecha=$fecha'/>
					</object>";
		}
		
		print $contenido;
	}
	else print "Lo sentimos pero no se pudo obtener los datos correspondientes para este evento.";
}
function eliminarCaracteresRaros($texto) {
	$traduce = array ('&amp;' => 'Y');
	
	
	$texto = strtr ( $texto, $traduce );
	//$texto=htmlentities($texto);
	return $texto;
}
function char_normalize_inversa($texto) {
	$traduce = array ('&aacute;'=>'%E1', '&eacute;'=>'%E9' , '&iacute;'=>'%ED', '&oacute;'=>'%F3', '&uacute;'=>'%FA', '&ntilde;' => '%F1',  '&quot;'=>'%22' ,
	'&Atilde;'=>'%C1', '&Etilde;'=>'%C9' , '&Itilde;'=>'%CD', '&Otilde;'=>'%D3', '&Utilde;'=>'%DA', '&Ntilde;' => '%D1'
	,'&nbsp;'=>'%20','&acute;'=>'%B4','&amp;'=>'%26');
	$texto = strtr ( $texto, $traduce );
	
	return $texto;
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