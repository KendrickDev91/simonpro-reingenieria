<?php
$xajax->registerFunction ( "load_backup_db" );

function load_backup_db($objRes=NULL) 
{
	if(isset($objRes))
		$objResponse=$objRes;
	else $objResponse = new xajaxResponse ( );
	
	$my_return="";
	$path="backup/";
	$path_descarga=selfContext()."$path";
	
	$directorio=dir($path);
	
	//$my_return.= "Directorio ".$path.":<br><br>";
	while ($archivo = $directorio->read())
	{
		
		if($archivo!="." && $archivo!=".." && $archivo!="..." && $archivo!="....")
		{
			$archivo_descarga=$path_descarga."/$archivo";
	    
	    
			$my_return.="<a  title='$archivo' class='my_href download' href='$archivo_descarga'  >".$archivo."<a/><br>";;
			
			//$objResponse->call("downloader_ver2('$archivo')");
			//$my_return .= "<a id='download_$archivo'  url='$archivo_descarga' title='$archivo' class='my_href download' href='javascript:downloader_ver2(\"$archivo\")'  ><img src='images/floppy.gif' border='0' />$archivo</a><br>";
			
			
		}
	}


	$directorio->close();


	
	
	$objResponse->assign ( "div_pag", "innerHTML", "$my_return" );
	
	return $objResponse;
}
$xajax->registerFunction ( "crear_backup_db" );

function crear_backup_db() 
{
	$objResponse = new xajaxResponse ( );
	
	include "lib/mysql/mysql.config.php";
	
	$fecha=date("d-m-Y-H_i_s");
	
	exec("mysqldump -u $username -p $database --password=$password -h $host --no-create-db > backup/data-$fecha.sql",$respuesta);
	
	$mensaje="";
	
	foreach ($respuesta as $index=>$valor)
	{
		$mensaje.="$index=>$valor\n";
	}
	if($mensaje!="")
		$objResponse->alert("Ocurrion un error inesperado al intentar sacar un backup de la BASE DE DATOS,\npor favor intentelo mas tarde.");
	else load_backup_db($objResponse);
	
	return $objResponse;
}
?>