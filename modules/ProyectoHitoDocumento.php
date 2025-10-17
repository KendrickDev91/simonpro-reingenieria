<?php

$xajax->registerFunction ( 'load_documentosHITOS' );

function load_documentosHITOS($hit_cod, $hit_pro_cod, $hit_num) {
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbz = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	global $mod_cod;
	
	$usu_cod = $_SESSION ["usuario"] ["usu_cod"];
	
	$my_return = "";
	
	$colspan = 4;
	
	$my_title = "<table width='100%'  border='0' class='table'>";
	
	$my_title .= "<tr>";
	
	$my_title .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
	
	$my_title .= "<fieldset class=\"field_title\" style=\"width:100%\">";
	
	$my_title .= "<table width='100%' class='table_box' border=0><tr>";
	
	$my_title .= "<td align='left' width='100%'><span style=\"font-size:14px;\"><strong>&raquo; Documentos del HITO $hit_num</strong></span></td>";
	
	//if (check_access_opc ( 59 ) == TRUE) 
	

	//{
	

	$my_title .= "<td><input onClick=\"xajax_new_documento_hito(''," . $hit_cod . "," . $hit_pro_cod . "," . $hit_num . ");\" class='my_button' type='button' value='Agregar documento' /></td>";
	
	//}
	

	$my_title .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"document.getElementById('divDocumentosEtapas').innerHTML='';\" onMouseOver=\"" . get_my_tiptext ( "Cerrar documentos" ) . "\"><img border=0 src='images/cerrar.gif' /></span></td>";
	
	$my_title .= "</tr></table>";
	
	$my_title .= "</fieldset>";
	
	$my_title .= "</td>";
	
	$my_title .= "</tr>";
	
	$my_title .= "</table>";
	
	$my_return .= $my_title;
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<th width='35px'>N&deg;</th>\n";
	
	$my_return .= "<th>Nombre</th>";
	
	$my_return .= "<th>Fecha</th>";
	
	$my_return .= "<th>Descripci&oacute;n</th>";
	
	$my_return .= "<th>Responsable</th>";
	
	//if (check_access_opc ( 60 ) == TRUE) 
	

	//{
	

	$my_return .= "<th width='50px' style='font-size:9px'>Descargar</th>";
	
	//}
	

	//if (check_access_opc ( 62 ) == TRUE) 
	

	//{
	

	$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
	
	//}
	

	//if (check_access_opc ( 61 ) == TRUE) 
	

	//{
	

	$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
	
	//}
	

	/*

			 * ya se tiene el codigo de modulo y el de proceso junto con el de proyecto etapa

			 * primero se recuperan los documentos asociados a cada etapa del proceso de la tabla proyecto_etapa_documento y luego se lista cada uno de ellos a partir de 

			 * 

			 */
	
	//ahora sacamos los datos de cada documento
	$codigo_req = $dbx->field ( 'prq_cod' );
	
	$n=1;
	$doc_cods=array();
	if ($dby->query ( "SELECT mo.`mod_cod`,doc.`doc_cod`,doc.`doc_nom`,doc.`doc_fec`,doc.`doc_des`,doc.`doc_fil`,doc.`doc_usu_cod`
								FROM modulo mo, documento doc
								WHERE mo.`mod_doc_cod`=doc.`doc_cod` 
								AND mo.`mod_nom_mut`='hito' AND mo.`mod_cod_mut`=$hit_cod AND doc.doc_sta=1 ORDER BY doc.doc_fec" )) {
		
		while ( $dby->get () ) {
			$mod_cod = $dby->field ( "mod_cod" );
			
			$doc_cod = $dby->field ( "doc_cod" );
			
			$doc_nombre = $dby->field ( "doc_nom" );
			
			$doc_fecha = $dby->field ( "doc_fec" );
			
			$doc_des = $dby->field ( "doc_des" );
			
			$doc_fil = $dby->field ( "doc_fil" );
			
			$doc_usu_cod = $dby->field ( "doc_usu_cod" );
			
			$nombre_usuario = $dbz->getval ( "nombre", "SELECT CONCAT(s.`usu_nom`,' ',s.`usu_app`,' ',s.`usu_apm`) as nombre FROM `seg_usuarios` s WHERE s.`usu_cod`=$doc_usu_cod" );
			
			$my_return .= "<tr id='doc_cod_'" . $doc_cod . ">";
			
			
			
			$my_return .= "<td align='center'>" . $n . "</td>";
			
			$my_return .= "<td align='left'>" . $doc_nombre . "</td>";
			
			$my_return .= "<td align='left'>" . $doc_fecha . "</td>";
			
			$my_return .= "<td align='left'>" . $doc_des . "</td>";
			
			$my_return .= "<td align='left'>" . $nombre_usuario . "</td>";
			
			//$objResponse->alert("$doc_cod,$pre_cod,$numero,$numbershowed,$ppt_cod");
			

			if (check_access_opc ( 60 ) == TRUE) 

			{
				$file_donwload = selfContext()."documentos/$hit_pro_cod/$doc_fil";
				
				$nombre_img= "floppy_red.gif";
				if(existeArchivoEnServidor("documentos/$hit_pro_cod/$doc_fil"))
					$nombre_img="floppy.gif";
				
				$objResponse->call("downloader($doc_cod);");
				$doc_cods[]=$doc_cod;
				$link_descargar = "<a id='download_$doc_cod'  url='$file_donwload' title='$doc_nombre' class='my_href download' href='javascript:downloader($doc_cod)'  ><img src='images/$nombre_img' border='0' /></a>";
				$my_return .= "<td class='tdCenter'>$link_descargar</td>";
				
			}
			if (check_access_opc ( 62 ) == TRUE) {
				$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el Documento: " . $doc_nombre ) . "\" onclick='xajax_new_documento_hito(" . $doc_cod . "," . $hit_cod . "," . $hit_pro_cod . "," . $hit_num . ");'><img src='images/editar.gif' border='0' /></span>";
				$my_return .= "<td class='tdCenter'>$link_modificar</td>";
			}
			
			if (check_access_opc ( 61 ) == TRUE) {
				$link_eliminar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar el Documento: " . $doc_nombre ) . "\" onclick='xajax_conf_del_documentos_hito($mod_cod,$doc_cod,$hit_cod,$hit_pro_cod,$hit_num);'><img src='images/eliminar.gif' border='0' /></span>";
				$my_return .= "<td class='tdCenter'>$link_eliminar</td>";
			}
			$my_return .= "</tr>";
			$n++;
		}
	}
	else $my_return.="<tr><td>No se tiene registrado ningun Documento  relacionado con este HITO</td></tr>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "divDocumentosHito", "innerHTML", $my_return );
	foreach ($doc_cods as $index=>$valor)
		$objResponse->call("downloader($valor)");
	return $objResponse;

}

$xajax->registerFunction ( "conf_del_documentos_hito" );

function conf_del_documentos_hito($mod_cod, $doc_cod, $hit_cod, $hit_pro_cod, $hit_num) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$doc_nom = "";
	
	if ($dbx->get ( "SELECT * FROM documento WHERE doc_cod=" . $doc_cod )) 

	{
		
		$doc_nom = $dbx->field ( "doc_nom" );
	
	}
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Desea eliminar el Documento:<br>" . $doc_nom . " del HITO Nº $hit_num";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_documentos_hito($mod_cod,$doc_cod,$hit_cod,$hit_pro_cod,$hit_num);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR el documento" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',315,70)" );
	
	/*}*/
	
	return $objResponse;

}

$xajax->registerFunction ( "del_documentos_hito" );

function del_documentos_hito($mod_cod, $doc_cod, $hit_cod, $hit_pro_cod, $hit_num) {
	
	//$dbx = new MySql ( );
	
	//$doc_fil = $dbx->getval("doc_fil","SELECT doc_fil FROM documento WHERE doc_cod=$doc_cod");
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	//eliminamos el registro de la tabla intermedia primero
	
/*
	if (! $dbx->delete ( "modulo", "mod_cod=" . $mod_cod )) {
		
		$objResponse->alert ( "NO SE PUDO ELIMINAR EL MODULO RELACIONADO CON EL DOCUMENTO" );
	
	} else {
		
		if (! $dbx->delete ( "documento", "doc_cod=" . $doc_cod )) {
			
			$objResponse->alert ( "NO SE PUDO ELIMINAR EL DOCUMENTO fase 2" );
		
		} else {
			
			@unlink ( "documentos/$hit_pro_cod/$doc_fil" );
			
			$objResponse->call ( "setTimeout('xajax_load_documentosHITOS($hit_cod,$hit_pro_cod,$hit_num)', 1)" );
		
		}
	
	}*/
	archivarBorrarFileHito($doc_cod);
	$objResponse->call ( "xajax_load_documentosHITOS($hit_cod,$hit_pro_cod,$hit_num)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "new_documento_hito" );

/**

 * Metodo que nos permite aniadir un documento a la etapa que se ve

 * @param unknown_type $pre_cod

 * @return xajaxResponse

 */
function new_documento_hito($doc_cod=NULL,$hit_cod, $hit_pro_cod, $hit_num) {
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	$doc_nombre = "";
	if(!isset($doc_cod))
		$doc_cod = "";
	$doc_des = "";
	$doc_fil = "";
	$doc_sta = "1";
	$doc_ver = "1";
	$valueDescarga = "";
	$query="SELECT mo.`mod_cod`,doc.`doc_cod`,doc.`doc_nom`,doc.`doc_fec`,doc.`doc_des`,doc.`doc_fil`,doc.`doc_usu_cod`,doc.doc_sta,doc.doc_ver
									FROM modulo mo, documento doc
									WHERE mo.`mod_doc_cod`=doc.`doc_cod` 
									AND mo.`mod_nom_mut`='hito' AND mo.`mod_cod_mut`=$hit_cod AND doc.doc_cod=$doc_cod AND doc.doc_sta=1 ORDER BY doc.doc_fec";
	if ($dby->get ( $query )) {
			$doc_nombre = $dby->field ( "doc_nom" );
			$doc_des = $dby->field ( "doc_des" );
			$doc_fil = $dby->field ( "doc_fil" );
			$doc_ver = $dby->field ( "doc_ver" );
			$doc_sta = $dby->field ( "doc_sta" );
			$urlDownload = selfURL().selfContext()."documentos/$hit_pro_cod/".$doc_fil;
			$valueDescarga = " value='$urlDownload' ";
	}
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<form method=\"post\" enctype=\"multipart/form-data\" name=\"frm_documentos_hito\" id=\"frm_documentos_hito\" action=\"modules/documentos.upload.php\" onSubmit=\"return false;\" target=\"_blank\">"; //target=\"iframeUpload\">";
	

	$my_return .= "<iframe style=\"display:none\" name=\"iframeUpload\">Ver un <a href='muestraiframe.htm'>ejemplo</a></iframe>";
	
	$my_return .= "<input name='pro_cod' id='pro_cod' type='hidden' value='" . $hit_pro_cod . "'>";
	
	$my_return .= "<input name='hit_num' id='hit_num' type='hidden' value='" . $hit_num . "'>";
	
	$my_return .= "<input name='hit_cod' id='hit_cod' type='hidden' value='" . $hit_cod . "'>";
	
	$my_return .= "<input name='doc_cod' id='doc_cod' type='hidden' value='" . $doc_cod . "'>";
	
	$my_return .= "<input id='doc_ver' name='doc_ver' type='hidden' value='$doc_ver'>";
		
	$my_return .= "<input id='doc_sta' name='doc_sta' type='hidden' value='$doc_sta'>";
	
	$my_return .= "<input id='doc_fil' name='doc_fil' type='hidden' value='$doc_fil'>";
	
	$my_return .= "<input id='destino_file' name='destino_file' type='hidden' value='hito'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	
	if(isset($doc_cod) && $doc_cod!="")
		$my_return .= "<th colspan='2'>EDITAR EL DOCUMENTO PARA EL HITO: $hit_num </th>";
	else $my_return .= "<th colspan='2'>NUEVO DOCUMENTO PARA EL HITO: $hit_num </th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2' align='right'>";
	
	$my_return .= "<span class='my_href' onClick=\"my_submit('save_documentos_hito','frm_documentos_hito');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></span>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
	$my_return .= "</th>";
	
	$my_return .= "</tr>";
	
	/*$sFunction = "changeName";
	
	$sArgs = "obj";
	
	$sScript = "";
	
	$sScript .= "var name=get_name_file(obj.value);";
	
	$sScript .= "document.getElementById('doc_nom').value=name;";
	
	$objResponse->setFunction ( $sFunction, $sArgs, $sScript );*/
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='100px'><strong>Archivo</strong></td>";
	
	$my_return .= "<td align='left'>
		<input type=\"file\" style='width:250px;' name=\"fileUpload\" id=\"fileUpload\" $valueDescarga/>
		</td>";
    
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='100px'><strong>Nombre</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input id='doc_nom' name='doc_nom' style='width:250px;' type='text' value='$doc_nombre' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Documento" ) . "\">";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='100px'><strong>Descripción</strong></td>";
	
	$my_return .= "<td align='left'><textarea rows=\"3\" name='doc_des' id='doc_des' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCION del Documento" ) . "\">$doc_des</textarea></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "</form>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',450,280)" );
	
	$objResponse->script("uploader($hit_pro_cod)");
		
	
	return $objResponse;

}

$xajax->registerFunction ( "save_documentos_hito" );

function save_documentos_hito($data) {
	
	$objResponse = new xajaxResponse ( );
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	$msg_error = "";
	if (!isset($data ["pro_cod"]) || $data ["pro_cod"] == "") {
		$msg_error .= "- El codigo del proyecto es nulo, comuniquese con el administrador del sistema para solucionar este problema.";
	}
	if (! isset ( $data ["doc_cod"] ) && $data ["fileUpload"] == "") {
		$msg_error .= "- Seleccione el ARCHIVO a subir\n";
	}
	if ($data ["doc_nom"] == "") {
		$msg_error .= "- Ingrese el NOMBRE del Documento";
	}
	if (isset ( $msg_error ) && $msg_error != "") {
		$msg_error = "Ocurrieron los siguientes errores\n" . $msg_error;
		$objResponse->alert ( $msg_error );
	
	} 
	else {
		$seSube=FALSE;
		$pro_cod=$data['pro_cod'];
		$path=selfPath()."documentos/$pro_cod";
		if(!is_dir($path )){
			if(@mkdir($path, 0700))
				$seSube=TRUE;
			else logError("save_documentos_hito","ERROR:PROYHITODOC001","No se pudo crear una carpeta para guardar archivos",$data);
		}
		else $seSube=TRUE;
		
		if($seSube)
		{
			$dbx=new MySQL();
			$existenciaArchivo=getValidarArchivo($dbx,$data["doc_cod"],$data["doc_fil"]);
			switch ($existenciaArchivo)
			{
				case -1:logError("save_documentos_hito","ERROR:PROYECTO002","Ocurrio un problema al tratar de subir el archivo.",$data,$objResponse);
				break;
				case 0:$objResponse->call("archivoNuevo()");
				break;
				case 1:$objResponse->call("mantenerArchivo()");
				break;
				case 2:$objResponse->call("remplazarArchivo()");
				break;
				default:logError("save_documentos_hito","ERROR:PROYECTO003","Operacion desconocida",$data,$objResponse);
			
			}
		}	
	}
	return $objResponse;

}

$xajax->registerFunction ( "saveUploadCorrectHito" );
function saveUploadCorrectHito($pro_cod,$hit_cod,$hit_num,$doc_cod,$doc_nom,$doc_des,$doc_ver,$name=NULL,$ext=NULL,$size=NULL)
{
	$data=array();
	$msg_error="";
	$objResponse = new xajaxResponse ( );
	$dbx = new MySql ( );
	$type = "new";
	if (isset ( $doc_cod ) && $doc_cod!="" && intval($doc_cod)>0)
		$type = "edit";
		
	switch ($type) {
			case "new" :
				//$ext_file = getExtensionOfFile ( $data ["fileUpload"] );
				//$data ["doc_pro_cod"] = $pro_cod;
				$data ["doc_nom"] = $doc_nom;
				$data ["doc_fec"] = date ( "Y:m:d H:i:s", time () );
				if($name)
					$data ["doc_fil"] = str_replace(" ","_",$name);
				$data ["doc_usu_cod"] = $_SESSION ["usuario"] ["usu_cod"];
				$data ["doc_des"] = $doc_des;
				$data ["doc_ver"] = $doc_ver;
				
				$dbx->insert ( "documento" );
				
				foreach ( $data as $index => $value ) {
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				}
				
				if (! $dbx->insert ()){
					$msg_error = "No se pudo guardar el Documento";
				} else {
					
					$doc_cod = mysql_insert_id ();
					archivarFile($doc_cod,$pro_cod,1);
					$dbx->insert ( "modulo" );
					$dbx->add ( "mod_doc_cod", $doc_cod );
					$dbx->add ( "mod_nom_mut", "hito" );
					$dbx->add ( "mod_cod_mut", $hit_cod );
					if (! $dbx->insert ()) {
						$msg_error = "No se pudo guardar la referencia que \ntiene este documento hacia el hito que selecciono.";
					}
					/*}*/
				}
				
				break;
			
			case "edit" :
				
				$data ["doc_nom"] = $doc_nom;
				//$data ["doc_fil"] = $name;
				if($name)
					$data ["doc_fil"] = str_replace(" ","_",$name);
				$data ["doc_des"] = $doc_des;
				$data ["doc_ver"] = $doc_ver;
				
				/*if ($data ["fileUpload"] == "") {
					
					$data ["doc_nom"] = $data ["doc_nom"];
				
				} else {
					
					$ext_file = getExtensionOfFile ( $data ["fileUpload"] );
					
					$data ["doc_nom"] = $data ["doc_nom"];
					
					$data ["doc_fil"] = $data ["doc_nom"] . "." . $ext_file;
				
				}*/
				
				

				$dbx->update ( "documento", "doc_cod=" . $doc_cod);
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ()) {
					
					$msg_error = "Error al intentar modificar el documento";
				
				}
				
				$_SESSION ["documentos"] ["doc_cod"] = $doc_cod;
				
				break;
		
		}
if ($msg_error != "")
		$objResponse->alert ( $msg_error . "\nError encontrado:\n" . $dbx->str_error );
	else {
		$objResponse->call ( "hm('mbox')" );
		
		$objResponse->clear ( "mbox", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_load_documentosHITOS(" . $hit_cod . "," . $pro_cod . "," . $hit_num . ")', 10)" );
	
	}
	
	
	return $objResponse;
		

}
$xajax->registerFunction ( "archivarFileHito" );

function archivarFileHito($doc_cod,$pro_cod,$estado) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx=new MySQL();
	if($dbx->get("SELECT doc_fil,doc_ver FROM documento WHERE doc_cod=$doc_cod"))
	{
		$doc_fil=$dbx->field("doc_fil");
		$doc_ver=$dbx->field("doc_ver");
		if($estado==1 )
			rename("documentos/$pro_cod/$doc_fil","documentos/$pro_cod/".$doc_cod."_".$doc_fil);
		$dbx->update("documento","doc_cod=$doc_cod");
		$dbx->edit("doc_sta",$estado);
		if($estado==1)
			$dbx->edit("doc_fil",$doc_cod."_".$doc_fil);
		if(!$dbx->update())
			logError("archivarFileHito","ERROR:PROYHITO001","No Se pudo cambiar el estado de un documento.".$dbx->str_error,NULL,$objResponse);
	}
	else logError("archivarFileHito","ERROR:PROYHITO001","No Se pudo cambiar el estado de un documento.".$dbx->str_error,NULL,$objResponse);
	return $objResponse;
}
$xajax->registerFunction ( "archivarBorrarFileHito" );

function archivarBorrarFileHito($doc_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx=new MySQL();
	if($dbx->get("SELECT doc_fil,doc_ver FROM documento WHERE doc_cod=$doc_cod"))
	{
		$doc_fil=$dbx->field("doc_fil");
		$doc_ver=$dbx->field("doc_ver");
		if(!isset($doc_ver))
			$doc_ver=1;
		else $doc_ver=intval($doc_ver)+1;
		
		$dbx->update("documento","doc_cod=$doc_cod");
		$dbx->edit("doc_sta","0");
		if(!$dbx->update())
			logError("archivarBorrarFileHito","ERROR:PROYHITO002","No Se pudo cambiar el estado de un documento.".$dbx->str_error,NULL,$objResponse);
	}
	else logError("archivarBorrarFileHito","ERROR:PROYHITO002","No Se pudo cambiar el estado de un documento.".$dbx->str_error,NULL,$objResponse);
	return $objResponse;
}
?>