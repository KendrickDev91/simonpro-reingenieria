<?php

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );

$lower [] = "225";
$upper [] = "193"; //a 
$lower [] = "233";
$upper [] = "201"; //e 
$lower [] = "237";
$upper [] = "205"; //i 
$lower [] = "243";
$upper [] = "211"; //o 
$lower [] = "250";
$upper [] = "218"; //u 
$lower [] = "241";
$upper [] = "209"; //ñ 
function my_strtoupper($text) 

{
	
	global $lower;
	
	global $upper;
	
	$text = strtoupper ( $text );
	
	$new_text = "";
	
	for($i = 0; $i < strlen ( $text ); $i ++) 

	{
		
		$char = substr ( $text, $i, 1 );
		
		for($k = 0; $k < count ( $lower ); $k ++) 

		{
			
			if ($lower [$k] == ord ( $char )) 

			{
				
				$char = chr ( $upper [$k] );
				
				break;
			
			}
		
		}
		
		$new_text .= $char;
	
	}
	
	return strtoupper ( $new_text );

}

function char_normalize($texto) {
	$traduce = array ('á' => '&aacute;', 'é' => '&eacute;', 'í' => '&iacute;', 'ó' => '&oacute;', 'ú' => '&uacute;', 'ñ' => '&ntilde;', '"' => '&quot;' ,
	'Á' => '&Aacute;', 'É' => '&Eacute;', 'Í' => '&Iacute;', 'Ó' => '&Oacute;', 'Ú' => '&Uacute;', 'Ñ' => '&Ntilde;',' '=>'&nbsp;',' '=>' ');
	$texto = strtr ( $texto, $traduce );
	return $texto;
}
function char_eliminar_tildes($texto) {
	$traduce = array ('á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'ñ', '"' => '&quot;'
		,'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ñ' => 'N' ,'´'=>"'");
	$texto = strtr ( $texto, $traduce );
	return $texto;
}
function char_normalize_inversa($texto) {
	$traduce = array ('&aacute;'=>'á', '&eacute;'=>'é' , '&iacute;'=>'í', '&oacute;'=>'ó', '&uacute;'=>'ú', '&ntilde;' => 'ñ',  '&quot;'=>'"' ,
	'&Aacute;'=>'Á', '&Eacute;'=>'É' , '&Iacute;'=>'Í', '&Oacute;'=>'Ó', '&Uacute;'=>'Ú', '&Ntilde;' => 'Ñ'
	,'&Atilde;'=>'Á', '&Etilde;'=>'É' , '&Itilde;'=>'Í', '&Otilde;'=>'Ó', '&Utilde;'=>'Ú','&nbsp;'=>' ','&acute;'=>'´');
	$texto = strtr ( $texto, $traduce );
	
	return $texto;
}


function char_eliminar_file($texto) {
	$traduce = array ('/;'=>'_', '\\'=>'_' , ':'=>'_', '*'=>'_', '?'=>'_', '"' => '_',  '<'=>'_' ,
	'>'=>'_', '|'=>'_' , '%'=>'_');
	$texto = strtr ( $texto, $traduce );
	return $texto;
}


function my_strtolower($text) 

{
	
	global $lower;
	
	global $upper;
	
	$text = strtolower ( $text );
	
	$new_text = "";
	
	for($i = 0; $i < strlen ( $text ); $i ++) 

	{
		
		$char = substr ( $text, $i, 1 );
		
		for($k = 0; $k < count ( $upper ); $k ++) 

		{
			
			if ($upper [$k] == ord ( $char )) 

			{
				
				$char = chr ( $lower [$k] );
				
				break;
			
			}
		
		}
		
		$new_text .= $char;
	
	}
	
	return strtolower ( $new_text );

}

function my_tiptext($txt_msg) 

{
	
	global $str_path_inc;
	
	echo "Tip('" . $txt_msg . "', BALLOON, true, BALLOONIMGPATH, '" . $str_path_inc . "lib/balloon/tip_balloon')";

}

function get_my_tiptext($txt_msg) 

{
	
	global $str_path_inc;
	
	return "Tip('" . $txt_msg . "', BALLOON, true, BALLOONIMGPATH, '" . $str_path_inc . "lib/balloon/tip_balloon')";

}

function get_month($month) 

{
	
	switch ($month) 

	{
		
		case "01" :
			return "Enero";
			Break;
		
		case "02" :
			return "Febrero";
			Break;
		
		case "03" :
			return "Marzo";
			Break;
		
		case "04" :
			return "Abril";
			Break;
		
		case "05" :
			return "Mayo";
			Break;
		
		case "06" :
			return "Junio";
			Break;
		
		case "07" :
			return "Julio";
			Break;
		
		case "08" :
			return "Agosto";
			Break;
		
		case "09" :
			return "Septiembre";
			Break;
		
		case "10" :
			return "Octubre";
			Break;
		
		case "11" :
			return "Noviembre";
			Break;
		
		case "12" :
			return "Diciembre";
			Break;
	
	}

}

function get_max_dia_mes($mes, $año) 

{
	
	$ultimo_dia = 28;
	
	while ( checkdate ( $mes, $ultimo_dia + 1, $año ) ) 

	{
		
		$ultimo_dia ++;
	
	}
	
	return $ultimo_dia;

}

function date_diferencia($fecha_ini, $fecha_fin) 

{
	
	//echo $fecha_ini." - ".$fecha_fin;
	

	$fecha_ini = trim ( $fecha_ini );
	
	$fecha_fin = trim ( $fecha_fin );
	
	//2007-01-10
	

	$dia_ini = substr ( $fecha_ini, 8, 2 );
	
	$mes_ini = substr ( $fecha_ini, 5, 2 );
	
	$anio_ini = substr ( $fecha_ini, 0, 4 );
	
	//echo $mes_ini."<br>";
	

	$dia_fin = substr ( $fecha_fin, 8, 2 );
	
	$mes_fin = substr ( $fecha_fin, 5, 2 );
	
	$anio_fin = substr ( $fecha_fin, 0, 4 );
	
	$num_dias = 0;
	
	//echo $anio_fin." - ".$anio_ini."<br>";
	

	if ($anio_fin > $anio_ini)
		
		$num_dias = date ( "z", mktime ( 0, 0, 0, $mes_fin, $dia_fin, $anio_fin ) ) + (365 - date ( "z", mktime ( 0, 0, 0, $mes_ini, $dia_ini, $anio_ini ) ));
	
	else
		
		$num_dias = date ( "z", mktime ( 0, 0, 0, $mes_fin, $dia_fin, $anio_fin ) ) - date ( "z", mktime ( 0, 0, 0, $mes_ini, $dia_ini, $anio_ini ) );
		
	//echo "->".date("z", mktime(0,0,0,$mes_fin,$dia_fin,$anio_fin))." - ".date("z", mktime(0,0,0,$mes_ini,$dia_ini,$anio_ini));
	

	return abs ( $num_dias ) + 1;

}

//ordena una matriz bidimensional (matrix[x][y]) 
//x=filas, y=columnas 
function order_matrix($matrix, $col_to_order = 1, $order = "desc") 

{
	
	$fils = intval ( count ( $matrix ) );
	
	$cols = intval ( count ( $matrix [0] ) );
	
	//echo $fils."-".$cols;
	

	for($i = 0; $i < $fils; $i ++) 

	{
		
		for($j = $i; $j < $fils; $j ++) 

		{
			
			$change = false;
			
			switch ($order) 

			{
				
				case "asc" :
					
					if ($matrix [$j] [$col_to_order] < $matrix [$i] [$col_to_order])
						
						$change = true;
					
					break;
				
				case "desc" :
					
					if ($matrix [$j] [$col_to_order] > $matrix [$i] [$col_to_order])
						
						$change = true;
					
					break;
			
			}
			
			if ($change == true) 

			{
				
				for($k = 0; $k < $cols; $k ++)
					$matrix_tmp [$k] = $matrix [$i] [$k];
				
				for($k = 0; $k < $cols; $k ++)
					$matrix [$i] [$k] = $matrix [$j] [$k];
				
				for($k = 0; $k < $cols; $k ++)
					$matrix [$j] [$k] = $matrix_tmp [$k];
			
			}
		
		}
	
	}
	
	unset ( $matrix_tmp );
	
	return $matrix;

}

function my_round($number, $pos = 2) 

{
	
	return number_format ( $number, $pos, ".", "." );

}

function my_format($number, $pos = 2) 

{
	
	return my_round ( $number, $pos );

}

function query_search($db, $tables, $txt_search) 

{
	
	$count = count ( $tables );
	
	$tmp_return = "";
	
	for($i = 0; $i < $count; $i ++) 

	{
		
		if ($db->query ( "SHOW COLUMNS FROM " . $tables [$i] )) 

		{
			
			for($j = 0; $j < $db->num_rows; $j ++) 

			{
				
				$db->get ();
				
				if ($j > 0)
					$tmp_return .= " OR ";
				
				$tmp_return .= $tables [$i] . "." . $db->field ( "Field" ) . " LIKE '%" . $txt_search . "%'";
			
			}
			
			if ($i < $count - 1)
				$tmp_return .= " OR ";
		
		}
	
	}
	
	return "(" . $tmp_return . ")";

}

function redirect($url, $time = 0) 

{
	
	echo "<script language=\"JavaScript\">\n";
	
	echo "<!--\n";
	
	echo "var TargetURL = \"" . $url . "\";\n";
	
	echo "var Sec = " . $time . " * 1000;\n";
	
	echo "if($time==0)\n";
	
	echo "window.location.href = TargetURL;\n";
	
	echo "else\n";
	
	echo "setTimeout( \"window.location.href = TargetURL\", Sec);\n";
	
	echo "//-->";
	
	echo "</script>";

}

function redirect2($url) 

{
	
	echo "<script language=\"javascript\">";
	
	echo "if(window.opener!=null){";
	
	echo "window.opener.location.href='" . $url . "';}";
	
	echo "</script>";

}

function history_back() 

{
	
	echo "<script language=\"javascript\">";
	
	echo "window.history.back();";
	
	echo "</script>";

}

function unload() 

{
	
	echo "<script language=\"javascript\">window.close();</script>";

}

function msgbox($msg) 

{
	
	echo "<script language=\"javascript\" type=\"text/javascript\">";
	
	echo "alert('" . $msg . "');";
	
	echo "</script>";

}

function refresh($frm) 

{
	
	echo "<script language=\"javascript\">";
	
	echo "if(window.opener.document." . $frm . "!=null){";
	
	echo "window.opener.document." . $frm . ".submit();}";
	
	echo "</script>";

}

function refresh_opener() 

{
	
	echo "<script language=\"javascript\">";
	
	echo "if(window.opener!=null){";
	
	echo "window.opener.location.reload(true);}";
	
	echo "</script>";

}

function my_now() 

{
	
	return my_date ( "Y" ) . "/" . my_date ( "m" ) . "/" . my_date ( "d" );

}

function my_hour() 

{
	
	return my_date ( "H" ) . ":" . my_date ( "i" ) . ":" . my_date ( "s" );

}

function my_date($type) 

{
	
	$diferencia_horaria = - 1;
	
	$diferencia_horaria = $diferencia_horaria + date ( "H" );
	
	return date ( $type, mktime ( $diferencia_horaria, date ( "i" ), date ( "s" ), date ( "m" ), date ( "d" ), date ( "Y" ) ) );

}

function getMyEstadoProceso($number) {
	
	$return = "";
	
	if ($number > 1 || $number < - 1) {
		
		$return = "Bad Registry";
	
	} else {
		
		switch ($number) {
			
			case - 1 :
				
				$return = "Cancelado";
				
				break;
			
			case 0 :
				
				$return = "En Proceso";
				
				break;
			
			case 1 :
				
				$return = "Completado";
				
				break;
		
		}
	
	}
	
	return $return;

}

function getMyEstadoGen($number) {
	
	$return = "";
	
	if ($number > 1 || $number < - 1) {
		
		$return = "Bad Registry";
	
	} else {
		
		switch ($number) {
			
			case - 1 :
				
				$return = "N/A";
				
				break;
			
			case 0 :
				
				$return = "No Cumplido";
				
				break;
			
			case 1 :
				
				$return = "Cumplido";
				
				break;
		
		}
	
	}
	
	return $return;

}

function getMyEstadoProyecto($number) {
	
	$return = "";
	
	if ($number > 1 || $number < - 1) {
		
		$return = "Bad Registry";
	
	} else {
		
		switch ($number) {
			
			case - 1 :
				
				$return = "En Proceso";
				
				break;
			
			case 1 :
				
				$return = "En Ejecucion";
				
				break;
			
			case 0 :
				
				$return = "Concluido";
				
				break;
		
		}
	
	}
	
	return $return;

}

function getMySubEstadoProyecto($sub_cod)
{
	$subestado="";
	
	
		$dbf=new MySQL();
			if ($dbf->get ( "SELECT sub_nom FROM subestado WHERE sub_cod=$sub_cod LIMIT 1" ))
			{
				$subestado = $dbf->field ( 'sub_nom' );
				
				
			}
	
	return $subestado;
}

function getTextoSugerido($texto) {
	
	$retorno = "";
	
	if (isset ( $texto ) && ! is_null ( $texto ) && $texto != "") {
		
		$retorno = $texto;
	
	}
	
	return $retorno;

}

function getExtensionOfFile($name) {
	
	$ext = "";
	
	if (isset ( $name ) && $name != "") {
		
		$ext = strtolower ( substr ( $name, (strrpos ( $name, '.' ) + 1) ) );
	
	}
	
	return $ext;

}
/*
ORIGINAL
function logError($modulo,$codError,$msg,$datos=array(),$objResponse=NULL,$errorSQL=NULL,$querySQL=NULL)
{
	if(!class_exists("ControlLogs"))
		include 'modules/ControlLogs.php';
	$controlLogs=new ControlLogs();
	if(isset($objResponse))
		$objResponse->alert($msg);
	if(isset($errorSQL))
		$msg.="[$errorSQL]";
	if(isset($querySQL))
		$msg.="[$querySQL]";	
	$controlLogs->saveLogError($modulo,$codError,$msg,$datos);
	
}
function logOperacion($modulo,$msg="",$datos=array(),$objResponse=NULL)
{
	if(!class_exists("ControlLogs"))
		include 'modules/ControlLogs.php';
	$controlLogs=new ControlLogs();
	$usu_cod=$_SESSION["usuario"]["usu_cod"];
	$controlLogs->saveLog($msg,$usu_cod,$modulo,$datos);
	if(isset($objResponse))
		$objResponse->alert($msg);
}*/
function logError($modulo, $codError, $msg, $datos = array(), $objResponse = NULL, $errorSQL = NULL, $querySQL = NULL) {
	if (! class_exists ( "ControlLogs" ))
		include 'modules/ControlLogs.php';
	$controlLogs = new ControlLogs ( );
	if (isset ( $objResponse ))
		$objResponse->alert ( $msg );
	if (isset ( $errorSQL ))
		$msg .= "[$errorSQL]";
	if (isset ( $querySQL ))
		$msg .= "[$querySQL]";
	$controlLogs->saveLogError ( $modulo, $codError, $msg, $datos );

}
function logErrorUsuCod($usu_cod,$modulo, $codError, $msg, $datos = array(), $objResponse = NULL, $errorSQL = NULL, $querySQL = NULL) {
	if (! class_exists ( "ControlLogs" ))
		include 'modules/ControlLogs.php';
	$controlLogs = new ControlLogs ( );
	if (isset ( $objResponse ))
		$objResponse->alert ( $msg );
	if (isset ( $errorSQL ))
		$msg .= "[$errorSQL]";
	if (isset ( $querySQL ))
		$msg .= "[$querySQL]";
	$controlLogs->saveLogErrorUsuCod($usu_cod, $modulo, $codError, $msg, $datos );

}
function logOperacion($modulo, $msg = "", $datos = array(), $objResponse = NULL) {
	if (! class_exists ( "ControlLogs" ))
		include 'modules/ControlLogs.php';
	$controlLogs = new ControlLogs ( );
	$usu_cod = $_SESSION ["usuario"] ["usu_cod"];
	$controlLogs->saveLog ( $msg, $usu_cod, $modulo, $datos );
	if (isset ( $objResponse ))
		$objResponse->alert ( $msg );
}
function logOperacionUsuCod($usu_cod,$modulo, $msg = "", $datos = array(), $objResponse = NULL) {
	if (! class_exists ( "ControlLogs" ))
		include 'modules/ControlLogs.php';
	$controlLogs = new ControlLogs ( );
	
	$controlLogs->saveLog($msg,$usu_cod, $modulo, $datos );
	if (isset ( $objResponse ))
		$objResponse->alert ( $msg );
}
/************************************/


/*
 * -1 = Error, 0 = nuevo , 1=iguales , 2=distintos
*/
function getValidarArchivo($dbo,$doc_cod,$doc_fil=NULL)
{
	$respuesta=0;
	$dbo=new MySQL();
	if(isset($doc_cod) && $doc_cod!="")
	{
		if($dbo->get("SELECT doc_fil,doc_nom FROM documento WHERE doc_cod=$doc_cod"))
		{
			$doc_fil_tmp=$dbo->field("doc_fil");
			$doc_nom_tmp=$dbo->field("doc_nom");
			
			if($doc_fil_tmp==$doc_fil)
				$respuesta=1;
			else $respuesta=2;
		}
		else if($dbo->str_error!="")
		$respuesta=-1;
	}
	return $respuesta;
}
function formatoFechaBoliviano($fecha) {
	$fecha_modif = "";
	$fecha22=$fecha;
	
	if (isset ( $fecha ) && $fecha != "" && $fecha!="0000-00-00" && $fecha!="&nbsp;") {
		
		$valoresPrimera = explode ( "-", $fecha );
		
		$fin_year_his = $valoresPrimera [0];
		
		$fin_month_his = $valoresPrimera [1];
		
		$fin_day_his = $valoresPrimera [2];
		$fecha_modif = "$fin_day_his-$fin_month_his-$fin_year_his";
	}
	return $fecha_modif;
}
function formatoFechaBolivianoConHora($fecha) {
	$fecha_modif = "";
	$fecha=explode(" ",$fecha);
	$hora=$fecha[1];
	$fecha=$fecha[0];
	if (isset ( $fecha ) && $fecha != "") {
		$valoresPrimera = explode ( "-", $fecha );
		
		$fin_year_his = $valoresPrimera [0];
		
		$fin_month_his = $valoresPrimera [1];
		
		$fin_day_his = $valoresPrimera [2];
		$fecha_modif = "$fin_day_his-$fin_month_his-$fin_year_his ($hora)";
	}
	return $fecha_modif;
}
function formatoFechaCambiar($fecha,$opcion)
{
	$fecha_modif = "";
	$fecha22=$fecha;
	
	if (isset ( $fecha ) && $fecha != "" && $fecha!="0000-00-00" && $fecha!="&nbsp;") {
		
		$valoresPrimera = explode ( "-", $fecha );
		
		$fin_year_his = $valoresPrimera [0];
		
		$fin_month_his = intval($valoresPrimera [1]);
		
		$fin_day_his = $valoresPrimera [2];
		$meses =  Array (1=>"Ene", 2=>"Feb", 3=>"Mar", 4=>"Abr", 5=>"May", 6=>"Jun", 7=>"Jul", 8=>"Ago", 9=>"Sep", 10=>"Oct", 11=>"Nov", 12=>"Dic" );
		switch ($opcion)
		{
			
			case 1:
				 $fecha_modif=$fin_day_his."/".$meses[$fin_month_his]."/".$fin_year_his;
			break;
			default:$fecha_modif=$fecha;
			
		}
	}
	return $fecha_modif;
}
function getTiposFormatos()
{
	return array("NORMAL"=>"normal","PORCENTAJE"=>"porcentaje","FECHA"=>"fecha","DINERO"=>"dinero","ENTERO"=>"entero","MASCARASQL"=>"mascarasql");
}
function getFormatoColumna($valor,$tipo)
{
	$respuesta="";
	switch ($tipo)
	{
		case "normal":$respuesta=$valor;
		break;
		case "normal_numero":$respuesta=$valor;
		break;
		case "porcentaje":$respuesta=$valor."%";
		break;
		case "fecha":$respuesta=formatoFechaBoliviano($valor);
		break;
		case "dinero":$respuesta=number_format($valor,2);
		break;
		case "entero":$respuesta=$valor;
		break;
		case "mascarasql":$respuesta=$valor;
		break;
		case "nbsp":$respuesta=(isset($valor) && $valor!="")?$valor:"&nbsp;";
		break;
		case "blanco":$respuesta=(!isset($valor))?$valor:"";
		break;
		default:$respuesta="";
		break;
		
	}
	return $respuesta;
}

function getFechaVacia($fecha) {
	
	$ext = "";
	
	if ($fecha == "0000-00-00") {
		
		$ext = "";
	
	} else {
		
		$ext = $fecha;
	
	}
	
	return $ext;

}

function getDiaVacio($dias) {
	
	$ext = "";
	
	if (intval ( $dias ) <= 0) {
		
		$ext = "";
	
	} else {
		
		$ext = $dias;
	
	}
	
	return $ext;

}

function getTipoAporteName($tipo) {
	
	$res = "";
	
	if (isset ( $tipo ) && $tipo != "") {
		
		if (intval ( $tipo ) == 0) {
			
			$res = "FDTA";
		
		} else {
			
			$res = "Dotal";
		
		}
	
	}
	
	return $res;

}

function getEstadoAporte($sta) {
	
	$res = "";
	
	if (isset ( $sta ) && $sta != "") {
		
		if (intval ( $sta ) == 0) {
			
			$res = "No cumplido";
		
		} else {
			
			$res = "Cumplido";
		
		}
	
	}
	
	return $res;

}

function getNameAcumulable($acu) {
	
	$res = "";
	
	if (isset ( $acu ) && $acu != "") {
		
		if (intval ( $acu ) == 0) {
			
			$res = "No";
		
		} else {
			
			$res = "Acumulable";
		
		}
	
	}
	
	return $res;

}
function getGrupoUsuario()
{
	$grupo="";
	if (isset ( $_SESSION ["usuario"] ["usu_cod"] ))
	{
		$usu_cod=$_SESSION ["usuario"] ["usu_cod"] ;
		$dbf=new MySQL();
			if ($dbf->get ( "SELECT DISTINCT(sug.usg_gru_cod),sg.gru_nom FROM seg_usuarios_grupos sug,seg_grupos sg 
				WHERE sug.usg_usu_cod=$usu_cod AND sug.usg_gru_cod=sg.gru_cod LIMIT 1" ))
			{
				$grupo = $dbf->field ( 'gru_nom' );
				$grupo= char_normalize_inversa($grupo);
				
			}
	}
	return $grupo;
}
function getNombreUsuarioActual($usu_cod)
{
	$dbf=new MySQL();
	$nombre=$dbf->getval("nombre","SELECT CONCAT(su.usu_nom,' ',validarTexto(su.usu_app),' ',validarTexto(su.usu_apm ) ) AS nombre FROM seg_usuarios su WHERE  su.usu_cod=$usu_cod");
	if(isset($nombre))
		return $nombre;
	else return "";
}

function isNotEmpty($value)
{
	if(!isset($value) || $value=="")
		return FALSE;
	else return TRUE;
} 





function strleft($s1, $s2) { return substr($s1, 0, strpos($s1, $s2));}

function selfPath(){
	return $_SERVER['DOCUMENT_ROOT'].selfContext();
}

function selfContext(){
	return "/";
}
function existeArchivoEnServidor($semi_ruta)
{
	if(file_exists(selfPath().$semi_ruta))
				return TRUE;
	else return FALSE;
}

function selfURL() { 
	$s = empty($_SERVER["HTTPS"]) ? '' : ($_SERVER["HTTPS"] == "on") ? "s" : ""; 
	$protocol = strleft(strtolower($_SERVER["SERVER_PROTOCOL"]), "/").$s; 
	$port = ($_SERVER["SERVER_PORT"] == "80") ? "" : (":".$_SERVER["SERVER_PORT"]); 
	$URL = $protocol."://".$_SERVER['SERVER_NAME']."/";
	/*$pos = strpos($URL, "www.");
	if ($pos == false){
	    $pos = strlen("http://");
	    $URL = substr($URL,0,$pos).'www.'.substr($URL,$pos);
	}*/
	return $URL;
}  

function truncarTexto($texto,$length) {
	$texto_aux = "";
	if (strlen ( $texto ) > $length)
		$texto_aux = substr ( $texto, 0, $length-1 ) . "...";
	else
		$texto_aux = $texto;
	
	return $texto_aux;
}


function mesActual() {
	$dateMes = date ( "m" );
	$mes = array ("", "enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre" );
	return $mes [intval ( $dateMes )];
}
function diaActual() {
	$dateDia = date ( "w" );
	
	$dia = array ("", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado", "Domingo" );
	return $dia [intval ( $dateDia )];
}

function encode64Level($value,$level=3)
{
	if (isset ( $value ) && $value!="") {
		$var = $value;
		for($i = 0; $i < $level; $i ++)
			$var = base64_encode ( $var );
		return $var;
	} else return $value;
}
function decode64Level($value,$level=3)
{
	if (isset ( $value ) && $value!="") {
		$var = $value;
		for($i = 0; $i < $level; $i ++)
			$var = base64_decode( $var );
		return $var;
	} else return $value;
}
function blankToNbsp($valor)
{
	if(isset($valor) && $valor!="")
		return $valor;
	else return "&nbsp;";
}
function interpretarSiNo($valor)
{
	$respuesta="";
	if(!isset($valor))
		$valor="";
	switch ($valor)
	{
		case "1":$respuesta="Si";
		break;
		case "0":$respuesta="No";
		break;
		default:break;
	}
	return $respuesta;
}
function eliminarSessiones()
{
	unset($_SESSION["pro_cod_indproy"]);
	unset($_SESSION["pro_cod_actproy"]);
}


function enviarMail($from,$nombre_from,$to,$asunto,$cuerpo) {
	
	//para el envío en formato HTML
	$headers = "MIME-Version: 1.0\r\n";
	$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
	
	//dirección del remitente
	$headers .= "From: $nombre_from <$from>\r\n";
	
	//dirección de respuesta, si queremos que sea distinta que la del remitente
	$headers .= "Reply-To: $from\r\n";
	
	//ruta del mensaje desde origen a destino
	//$headers .= "Return-path: $to\r\n";
	
	//direcciones que recibián copia
	//$headers .= "Cc: maria@desarrolloweb.com\r\n";
	
	//direcciones que recibirán copia oculta
	//$headers .= "Bcc: pepe@pepe.com,juan@juan.com\r\n";
	
	if(mail($to,$asunto,$cuerpo,$headers))
		logError("enviarMail","ERROR MAIL","Se envio el mail Correctamente");
	else logError("enviarMail","ERROR MAIL","Noooo se envio el mail Correctamente");

}
function enviarMailNotificacion($mail_origen, $mail_destino, $subject, $contenido) {
	
	////$mail_destino.=";hideeworm@gmail.com";
	
	$headers = 'MIME-Version: 1.0' . "\r\n";
	$headers = 'X-Mailer: PHP/' . "\r\n";
	
	$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	
	$message = '<html>
						<head>
						<title>mail</title>
						<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
						</head>
						<body bgcolor="#FFFFFF" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
						
						<table id="Table_01" width="800" height="600" border="0" cellpadding="0" cellspacing="0">
							<tr>
								<td colspan="3">
									&nbsp;
								</td>
							</tr>
							<tr>
								<td>
								&nbsp;	
								</td>
								<td width="474" height="362">' . $contenido . '</td>
								<td bgcolor="#FFFFFF">
								&nbsp;	
								</td>
							</tr>
							<tr>
								<td colspan="3">
									&nbsp;
								</td>
							</tr>
						</table>
						
						</body>
						</html>';
	
	$to = $mail_destino;
	//$desde = $mail_origen;
	

	//$headers .= 'To: ' . $to . "\r\n";
	$headers .= 'From: ' . $mail_origen . "\r\n";
	if (mail ( $to, $subject, $message, $headers )) {
		logOperacionUsuCod(1,"enviarMailNotificacion","Correo enviado satisfacotoriamente a $to");
		return 1;
	} else {
		
		logErrorUsuCod(1,"enviarMailNotificacion","ERROR::PROYECTO027","No se pudo enviar el correo a $to");
		return 0;
	}

}
?> 