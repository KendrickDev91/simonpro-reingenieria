<?php

$xajax->registerFunction ( "solicitarAprobacion" );

function solicitarAprobacion($pro_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	
	$from="";
	$from_nom="";
	$to="";
	$asunto="";
	$cuerpo="";
	
	$usu_cod=$_SESSION["usuario"]["usu_cod"];
	
	$dbx=new MySQL();
	$query="SELECT u.usu_nom,validarTexto(u.usu_app)AS usu_app,u.usu_mai FROM proyecto_responsables pr, seg_usuarios u WHERE pr.uso_pro_cod=$pro_cod AND pr.uso_cor_cod=u.usu_cod";
	if($dbx->get($query))
	{
		$nombre_to=$dbx->field("usu_nom")." ".$dbx->field("usu_app");
		$to=$dbx->field("usu_mai");
		
	}
	
	if($dbx->get ( "SELECT CONCAT(su.usu_nom,' ',validarTexto(su.usu_app),' ',validarTexto(su.usu_apm ) ) AS nombre
	,su.usu_mai FROM seg_usuarios su WHERE  su.usu_cod=".$usu_cod ))
	{
		$from_nom=$dbx->field("nombre");
		$from=$dbx->field("usu_mai");
	}
	
	if($dbx->get (  "SELECT pro_nom,pro_id FROM proyecto p WHERE  p.pro_cod=$pro_cod" ))
	{
		$pro_nom=$dbx->field("pro_nom");
		$pro_id	=$dbx->field("pro_id");
	}
	
	$asunto="Solicitud de aprobacion de datos generales del proyecto $pro_id";
	
	

	$cuerpo="<a href='/p/otra-prueba/' 
	style='color: #666666;
		    text-decoration: none;'>
		<span itemprop='name' style='font-size: 200%;'>Proyecto: $pro_id</span>
		
		</a>
		<hr />
		<p style='font-size: 110%;width:400px;text-align:justify;'>
		Estimado $nombre_to, el usuario $from_nom solicita la aprobaci&oacute;n de los datos generales y plan de hitos del proyecto $pro_id:
		<br /><br />
		<strong>C&oacute;digo:</strong> $pro_id
		<br /><br />
		<strong>Nombre:</strong> $pro_nom
		<br /><br />
		Dirijase al sitio <a href='".selfURL().selfContext()."proyecto.edit.php?pro_cod=$pro_cod&list=gral' 
			style='color: #000aaa;
		    text-decoration: none;'>Sistema Seguimiento PIC</a>
		 , si ya esta logueado en el sistema el enlace lo llevara directamente al proyecto si no esta logueado el sistema le pedira que inicie sesi&oacute;n en el sistema.<br/>
		 Para dirigirse al proyecto busque y de un click sobre el proyecto $pro_id, luego dirijase
		 a la pestaña \"Datos generales\"  y ya estando ahi presione el boton que tendra el rotulo de \"Aprobar proyecto\".<br />
		 Luego de aprobar los datos generales del proyecto dirijase a la secci&oacute;n de hitos y presione el boton con rotulo \"Aprobaci&oacute;n PlanHitos\" para aprobar el plande hitos.<br/>
		 
		 Previamente a la aprobaci&oacute;n tiene que validar la informaci&oacute;n del proyecto que se encuentra en el sistema.
		    
		<br /><br />
		El resumen del proyecto en formato PDF se encuentra en el siguiente enlace:
		<br />
		<a href='".selfURL().selfContext()."misreportes/informe_procesado.cdc.php?d=1&pc=$pro_cod&uc=$usu_cod' 
			style='color: #000aaa;
		    text-decoration: none;'>&nbsp;&nbsp;&nbsp;Ficha resumen del proyecto</a><br/><br/>
		El documento digitalizado se encuntra en la seccion \"Documentos del proyecto\":
		<br />
		<a href='".selfURL().selfContext()."proyecto.edit.php?pro_cod=$pro_cod&list=itg' 
			style='color: #000aaa;
		    text-decoration: none;'>&nbsp;&nbsp;&nbsp;Documentos de proyecto</a>
		</p>";
			
	
	enviarMail($from,$from_nom,$to,$asunto,$cuerpo);
	
	return $objResponse;
}
?>