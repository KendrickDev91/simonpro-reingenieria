<?php
/*error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('html_errors', false);*/
error_reporting ( 0 );
require_once '../lib/mysql/mysql.php';

	$mail_origen="info@fdta-valles.com";
	$mail_destino="hideeworm@gmail.com";
	$subject = "SIMON ALERTA";
	$contenido = "probando el mensaje";
	
	recorrer_proyectos(12);
	
	function recorrer_proyectos($diastotal)
	{
		$dbx=new MySQL();
		
		
		$fecha_act=date("Y-m-d");
		$fecha_sumada=restar_add_Fecha($fecha_act,"+".$diastotal);
		$consulta="SELECT p.pro_cod, p.`pro_fef` FROM proyecto p WHERE (p.pro_sta=1 OR p.pro_sta=-1)
					AND (p.pro_fef BETWEEN  DATE('$fecha_act') AND  DATE('$fecha_sumada'))";
		
		
		
		echo "$fecha_act=>$fecha_sumada<br>$consulta";
	}
	function restar_add_Fecha($fecha,$dias)
	{
		$fecha_resta = date("Y-m-d",strtotime("$dias days",strtotime($fecha)));
		return $fecha_resta;	
	}
	
	
	
	
	/*if(enviarMail($mail_origen,$mail_destino,$subject,$contenido))
		echo "se envio satisfactoriamente.";
	else echo "no se pudo enviar el correo.";*/
	
	function enviarMail($mail_origen,$mail_destino,$subject,$contenido)
	{
		$headers  = 'MIME-Version: 1.0' . "\r\n";	
		$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
		
		
		
		
		
		$message='<html>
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
								<td width="474" height="362">'.$contenido.'</td>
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
		
		$headers .= 'To: '.$to. "\r\n";
		$headers .= 'From: ' .$mail_origen. "\r\n";
		if (mail($to, $subject, $message, $headers)){
			error_mail("OKOKO '$to:$contenido'");
			return 1; 
		} else {
			error_mail("no se pudo enviar mail a '$to:$contenido'");
			return 0;
		}
		
	}
	function error_mail($texto)
	{
		$ddf = fopen('error_envio_'.date("Y-m-d").'.log','a');
		fwrite($ddf,"[".date("H:i:s")."] $texto
		");
		fclose($ddf);
	}
	set_error_handler('error');

?>