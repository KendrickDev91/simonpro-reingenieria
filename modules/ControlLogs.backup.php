<?php

class ControlLogs {
	function registrarIngreso($usu_cod)
	{
		$dbx=new MySQL();
		$fecha=date("Y-m-d");
		$hora=date("H");
		$minuto=date("i");
		$segundo=date("s");
		$horaSave="$hora:$minuto:$segundo";
		$ip = $_SERVER['REMOTE_ADDR']; 
		
		$dbx->insert("seg_log");
		$dbx->add("log_fec",$fecha);
		$dbx->add("log_hor",$horaSave);
		$dbx->add("log_usu_cod",$usu_cod);
		$dbx->add("log_ipu",$ip);
		if(!$dbx->insert())
		{
			$this->saveLog("No se pudo guardar en la base de datos el registro de ingreso del usuario:(codigo=$usu_cod)","(codigo=$usu_cod)","Registro de Ingreso");
		}
		//else $this->saveLog("TODO OK",$usu_cod,"registrarIngreso");
		
	}
	function saveLogProyecto($msg,$usu_cod="",$pro_cod="",$modulo="mod_desconocido",$data=array())
	{
		
		$dbx=new MySQL();
		$pro_id=$dbx->getval("pro_id","SELECT pro_id FROM proyecto WHERE pro_cod=$pro_cod");
		$usuario=$dbx->getval("usu_log","SELECT usu_log FROM seg_usuarios WHERE usu_cod=$usu_cod");
		$fecha=date("d-m-Y");
		$hora=date("H:i:s");
		$nameFile=$fecha;
		$path="logs/";
		$this->verificarCarpetaLog("$path");
		$ip = $_SERVER['REMOTE_ADDR']; 
		$datatxt="";
		foreach ($data as $index=>$valor)
		{
			$datatxt.="$index=$valor::";
		}
		if($datatxt!="")
			$datatxt="DATOS[$datatxt]";
		
		if($this->crearCarpeta("logs")!="OK")
		{
			$path="";
		}
		
		$nombre_archivo_log=$path.$nameFile.'.php';
		if(!file_exists($nombre_archivo_log))
		{
			$ddf = fopen($nombre_archivo_log,'a');
			fwrite($ddf,"<?php 
			");
		}
		$ddf = fopen($nombre_archivo_log,'a');
		fwrite($ddf,"$hora ; $fecha ; $ip ; [$pro_id]$modulo ; $usuario ; $msg $datatxt
		");
		fclose($ddf);
	}
	function saveLog($msg,$usu_cod="",$modulo="mod_desconocido",$data=array())
	{
		$dbx=new MySQL();
		$usuario=$dbx->getval("usu_log","SELECT usu_log FROM seg_usuarios WHERE usu_cod=$usu_cod");
		$fecha=date("d-m-Y");
		$hora=date("H:i:s");
		$nameFile=$fecha;
		$path="logs/";
		$this->verificarCarpetaLog("$path");
		$ip = $_SERVER['REMOTE_ADDR']; 
		$datatxt="";
		foreach ($data as $index=>$valor)
		{
			$datatxt.="$index=$valor::";
		}
		if($datatxt!="")
			$datatxt="DATOS[$datatxt]";
		if($this->crearCarpeta("logs")!="OK")
		{
			$path="";
		}
		
		
		
		$nombre_archivo_log=$path.$nameFile.'.php';
		if(!file_exists($nombre_archivo_log))
		{
			$ddf = fopen($nombre_archivo_log,'a');
			fwrite($ddf,"<?php 
			");
		}
		$ddf = fopen($nombre_archivo_log,'a');
		fwrite($ddf,"$hora ; $fecha ; $ip ; $modulo ; $usuario ; $msg $datatxt
		");
		fclose($ddf);
	}
	function saveLogError($modulo="mod_desconocido",$codigo="ERROR:DES000",$msg="",$data=array())
	{
		$log_raiz="logs";
		$log_raiz_error="error";
		
		$dbx=new MySQL();
		$usu_cod=$_SESSION["usuario"]["usu_cod"];
		$usuario=$dbx->getval("usu_log","SELECT usu_log FROM seg_usuarios WHERE usu_cod=$usu_cod");
		$fecha=date("d-m-Y");
		$hora=date("H:i:s");
		$nameFile=$fecha;
		$this->verificarCarpetaLog("$log_raiz");
		$this->verificarCarpetaLog("$log_raiz/$log_raiz_error/");
		
		$path="$log_raiz/$log_raiz_error/";
		$ip = $_SERVER['REMOTE_ADDR']; 
		$datatxt="";
		foreach ($data as $index=>$valor)
		{
			$datatxt.="$index=$valor::";
		}
		if($datatxt!="")
			$datatxt="DATOS[$datatxt]";
		if($this->crearCarpeta("$log_raiz/$log_raiz_error/")!="OK")
		{
			$path="";
		}
		
		
		$nombre_archivo_log=$path.$nameFile.'.php';
		if(!file_exists($nombre_archivo_log))
		{
			$ddf = fopen($nombre_archivo_log,'a');
			fwrite($ddf,"<?php 
			");
		}
		$ddf = fopen($nombre_archivo_log,'a');
		fwrite($ddf,"$hora ; $fecha ; $ip ; $modulo ; $usuario ;[ $codigo ] $msg  ; $datatxt
		");
		fclose($ddf);
	}
function crearCarpeta($path)
	{
		$msg="";
		if(!is_dir($path )){
			if(@mkdir($path, 0700))
			{
				$msg="OK";
				$this->verificarIndexSeguridad($path);
			}
			else {
				$path="";
				$msg="No se pudo crear la carpeta: $path";
			}
		}
		else {
			$this->verificarIndexSeguridad($path);
			$msg="OK";
		}
		return $msg;
	}
	function verificarCarpetaLog($path)
	{
		if(!is_dir($path )){
			if(@mkdir($path, 0700))
			{
				
				$this->verificarIndexSeguridad($path);
			}
			
		}
		else $this->verificarIndexSeguridad($path);
	}
	function verificarIndexSeguridad($path)
	{
		$index_path=$path."/index.php";
		if(!file_exists($index_path))
		{
			$ddf = fopen($index_path,'a');
			fwrite($ddf,"
			Ingreso indevido");
			fclose($ddf);
		}
	}
	

}

?>