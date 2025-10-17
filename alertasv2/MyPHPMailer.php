<?php

require("../lib/phpmailer/class.phpmailer.php");

class MyPHPMailer extends phpmailer {
	var $Mailer = "smtp";	
	var $Host = "mail.fdta-valles.org"; 
	var $SMTPAuth = true;     
	var $Port = 25;
	var $Username = "simon@fdta-valles.org";  
	var $Password = "monsi+2012"; 
	var $From = "simon@fdta-valles.org";
	var $FromName = "SIMON";
	var $WordWrap = 50;
	var $copia = "mflorido@fdta-valles.org";
	
	function error_handler($msg) {
		print("Error de envio de correo del sistema");
		print("Descripcion:");
		printf("%s", $msg);
		exit;
	}
	
	
}

?>