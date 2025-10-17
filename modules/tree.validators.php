<?php
//error_reporting ( 0 );
error_reporting ( E_ALL );
ini_set ( 'display_errors', true );
ini_set ( 'html_errors', false );
session_start();

include_once '../lib/mysql/mysql.php';
include 'ControlLogs.php';

if(!isset($_GET['opc']) )
	$opc="";
else $opc=$_GET['opc'];

$repuesta="";
switch ($opc)
{
	case "intercambiar":$repuesta=intercambiarNodos();
	break;
	default:$repuesta=operacionNoPermitidaTree();
	break;
}
	 

print $repuesta;

function intercambiarNodos()
{
	$msg="";
	$dbx=new MySQL();
	if(isset($_GET['idNode']) && isset($_GET['idParent']) &&  isset($_GET['posicion']) &&  
	isset($_GET['nivelOrigen']) && isset($_GET['nivelParent']) && isset($_GET['descPosicion']) )
	{
		$idNodo=$_GET['idNode'];
		$idParent=$_GET['idParent'];
		$posicion=$_GET['posicion'];
		$nivelOrigen=$_GET['nivelOrigen'];
		$nivelParent=$_GET['nivelParent'];
		$descPosicion=$_GET['descPosicion'];
		
		$origen=$dbx->getval("ord","SELECT ni".$nivelOrigen."_ord AS ord FROM nivel$nivelOrigen WHERE ni".$nivelOrigen."_cod=$idNodo");
		//$msg="SELECT ni".$nivelOrigen."_ord AS ord FROM nivel$nivelOrigen WHERE ni".$nivelOrigen."_cod=$idNodo";
		if(dataOrdenar($dbx,$origen,$posicion,$nivelOrigen,$nivelParent,$idParent))
			$msg="OK";
		else $msg="LO SENTIMOS PERO ALGO FALLO AL TRATAR DE ORDENAR EL ARBOL.\n(Comuniquese con el administrador del sistema)";
		
		
		
	}	
	else $msg="No se pudo actualizar la accion realizada";
	return $msg;
}
function dataOrdenar($dbx,$origen,$destino,$nivelOrigen,$nivelParent,$idParent)
{
	$origen=intval($origen);
	$destino=intval($destino);
	if($nivelOrigen==3 || $nivelOrigen==2)
	{
		$respuesta=ordernarCorrectamente($dbx,$nivelOrigen,$nivelParent,$idParent);
		$todoOK=$respuesta["TODOOK"];
		$matriz=$respuesta["DATA"];
		
		$tamanio_matriz=count($matriz);
		
		/*$tt="";
		foreach ($matriz as $ii=>$aa)
		{	$tt="[$ii=>$aa] ";
			logErrorTree("","$tt","($origen==>>$destino)");
		}*/
		
		
		$mataux=array();
		$auxiliar=$matriz[$origen];
		unset($matriz[$origen]);
		
		$contador=1;
		foreach ($matriz as $orden=>$codhit)
		{	
			$destino_temp=$destino;
			if($destino<$origen)
				$destino_temp++;
			
			if($destino_temp==$contador)
			{
				$mataux[$contador]=$auxiliar;
				$contador++;
				$mataux[$contador]=$codhit;
				$contador++;
			}
			else{
				$mataux[$contador]=$codhit;
				$contador++;
			}
		}
		if($tamanio_matriz== $destino)
			$mataux[$contador]=$auxiliar;
		
		
		/*$tt="";
		foreach ($mataux as $ii=>$aa)
		{	$tt="[$ii=>$aa] ";
			logErrorTree("*****","$tt","($origen==>>$destino)");
		}*/
		
		if($todoOK)
		{		
			foreach ($mataux as $index=>$valor)
			{
				$dbx->update("nivel$nivelOrigen","ni".$nivelOrigen."_cod=".$valor);
				$dbx->edit("ni".$nivelOrigen."_ord","$index");
				if(!$dbx->update())
				{
						$todoOK=$todoOK&&FALSE;
						logErrorTree("dataOrdenar","ERROR:TREEVALIDATOR001","Al ordenar los datos del arbol[".$dbx->str_error."][".$dbx->sql."]");
				}	
			}
		}
		return $todoOK;
	}
	/*else
	{
		$todoOK="OK";
		if($nivelOrigen==2)
		{
		//	logErrorTree("","","NIVEL 2");
			reordenarRama($dbx,$origen,$destino,$nivelOrigen,$nivelParent,$idParent);
		}
		return $todoOK;
		
	}*/
}
function reordenarRama($dbx,$origen,$destino,$nivelOrigen,$nivelParent,$idParent)
{
//	$dby=new MySQL();
	$datos=array();
	$origen=intval($origen);
	$destino=intval($destino);
	$contadorReordenador=0;
	if($dbx->query("SELECT ni2_cod,ni2_ord FROM nivel2 WHERE ni2_ni1_cod=$idParent ORDER BY ni2_ord" ))
	{
		
		while ($dbx->get())
		{
			
			$datos[$contadorReordenador]=$dbx->field("ni2_cod");
			//logErrorTree("YYYYY","","index:".$contadorReordenador."=>".$dbx->field("ni2_cod"));
			$contadorReordenador++;
		}
	}else if($dbx->str_error!="")
		logErrorTree("reordenarRama","ERROR:TREEVALIDATOR002","Error de consulta[".$dbx->str_error."][".$dbx->sql."]");
	
	if($origen<=$destino)
	{
//		logErrorTree("ORIGEN:$origen","DESTINO:$destino","");
		$valorTempo="";
		$valorTempo=$datos[intval($origen)];
		for ($i=$origen+1;$i<=$destino-1;$i++)
		{
			$datos[$i-1]=$datos[$i];

				
		}
		$datos[intval($destino)-1]=$valorTempo;
		
	}
	else
	{
		//logErrorTree("ORIGENXXXXXXXXXXX:$origen","DESTINO:$destino","");
		$valorTempo="";
		$valorTempo=$datos[$origen];
		for ($i=$origen;$i>$destino;$i--)
		{
			if(($i-1)>=0)
				$datos[$i]=$datos[$i-1];

				
		}
		$datos[$destino]=$valorTempo;
		
	}
	foreach ($datos as $index=>$valor)
	{
		$dbx->update("nivel2","ni2_cod=$valor");
		$dbx->edit("ni2_ord",$index);
		if(!$dbx->update())
			logErrorTree("reordenarRama","ERROR:TREEVALIDATOR002","[".$dbx->str_error."][".$dbx->sql."]");
		//else logErrorTree("ORIGENUUUUUUUU:$origen","DESTINOUU:$destino",$dbx->sql);
	}
	
}
function ordernarCorrectamente($dbx,$nivelOrigen,$nivelParent,$idParent)
{
	$matriz=array();
		$query="SELECT ni".$nivelOrigen."_cod,ni".$nivelOrigen."_ord 
				FROM nivel$nivelOrigen WHERE ni".$nivelOrigen."_ni".$nivelParent."_cod=$idParent   ORDER BY ni".$nivelOrigen."_ord ASC";
		$todoOK=TRUE;
		$contador=1;
		if($dbx->query($query))
		{
			while ($dbx->get())
			{
				
				$nix_cod=$dbx->field("ni".$nivelOrigen."_cod");
				
				$matriz["$contador"]=$nix_cod;
				$dbx->update("nivel$nivelOrigen","ni".$nivelOrigen."_cod=$nix_cod");
				$dbx->edit("ni".$nivelOrigen."_ord","$contador");
				if(!$dbx->update())
				{
					$todoOK=$todoOK&&FALSE;
				}	
				$contador++;
			}
		}
		return array("TODOOK"=>$todoOK,"DATA"=>$matriz);
}
function operacionNoPermitidaTree()
{
	$msg="Operacion no permitida.";
	return $msg;
}
function logErrorTree($modulo,$codError,$msg)
{
	
	$dbx=new MySQL();
		$usu_cod=$_SESSION["usuario"]["usu_cod"];
		$usuario=$dbx->getval("usu_nom","SELECT usu_nom FROM seg_usuarios WHERE usu_cod=$usu_cod");
		$fecha=date("d-m-Y");
		$hora=date("H:i:s");
		$nameFile=$fecha;
		$path="logs/error/";
		$ip = $_SERVER['REMOTE_ADDR']; 
	/*	$datatxt="";
		foreach ($data as $index=>$valor)
		{
			$datatxt.="$index=$valor::";
		}
		if($datatxt!="")
			$datatxt="DATOS[$datatxt]";
		if($this->crearCarpeta("logs/error/")!="OK")
		{
			$path="";
		}*/
		
		$ddf = fopen("../logs/error/".$nameFile.'.log','a');
		fwrite($ddf,"$hora ; $fecha ; $ip ; $modulo ; $usuario ;[ $codError ] $msg  
		");
}
?>