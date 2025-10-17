<?php

/********************************************************/
/******************LISTA DE ACTIVIDADES***************************/
$xajax->registerFunction ( "lista_actividades_proyecto" );

function lista_actividades_proyecto($pro_cod) {
	$dbx = new MySql ( );
	$objResponse = new xajaxResponse ( );
	
	$pac_cods=array();
	$my_return = "";
	
	verificarHitosNuevosActividades($dbx,$pro_cod);
	
	$query="SELECT la.lac_nom,pa.pac_tem,pa.pac_cod,pa.pac_fec,pa.pac_obs,pa.pac_res,pa.pac_lug
		FROM proyectoactividad pa,listaactividad la WHERE pa.pac_pro_cod=$pro_cod AND pa.pac_lac_cod=la.lac_cod";
	if ($dbx->query( $query )) {
		while($dbx->get())
		{
			$pac_cod = $dbx->field ( 'pac_cod' );
			$lac_nom = $dbx->field ( 'lac_nom' );
			$pac_tem = $dbx->field ( 'pac_tem' );
			$pac_fec = $dbx->field ( 'pac_fec' );
			$pac_obs = $dbx->field ( 'pac_obs' );
			$pac_res = $dbx->field ( 'pac_res' );
			$pac_lug = $dbx->field ( 'pac_lug' );
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th align='left' width='100%' class='actividades-beneficiarios'><span>
			<strong>Actividad:</strong>$lac_nom &nbsp;&nbsp;&nbsp;&nbsp;||&nbsp;&nbsp;&nbsp;&nbsp;
			<strong>Fecha:</strong>".getFormatoColumna($pac_fec,"fecha")." &nbsp;&nbsp;&nbsp;&nbsp;||&nbsp;&nbsp;&nbsp;&nbsp;
			<strong>Tema:</strong>$pac_tem &nbsp;&nbsp;&nbsp;&nbsp;||&nbsp;&nbsp;&nbsp;&nbsp;
			<br><strong>Lugar:</strong>$pac_lug &nbsp;&nbsp;&nbsp;&nbsp;||&nbsp;&nbsp;&nbsp;&nbsp;
			<strong>Resultado:</strong>$pac_res &nbsp;&nbsp;&nbsp;&nbsp;||&nbsp;&nbsp;&nbsp;&nbsp;
			<strong>Observaci&oacute;n:</strong>$pac_obs 
			</span>
			</th>";
			
			if (check_access_opc ( 99 ) == TRUE) 
	
			{
				
				$link_modificar = "<span class='my_href' onclick='xajax_edit_beneficiarios_comunidades($pro_cod,$pac_cod,\"\");'><img src='images/desplegar.jpg' border='0' width: 80px; height: 80px;/></span>";
				
				$my_return .= "<td class='tdCenter'>$link_modificar</td>";
			
			}
			
			if (check_access_opc ( 99 ) == TRUE) 
	
			{
				
				$link_modificar = "<span class='my_href' onclick='xajax_edit_actividades_proyecto($pac_cod,$pro_cod);'><img src='images/editar.gif' border='0' /></span>";
				
				$my_return .= "<td class='tdCenter'>$link_modificar</td>";
			
			}
			
			if (check_access_opc ( 100 ) == TRUE) 
	
			{
				
				$link_eliminar = "<span class='my_href' onclick='xajax_conf_del_actividades_proyecto($pac_cod,$pro_cod);'><img src='images/eliminar.gif' border='0' /></span>";
				
				$my_return .= "<td class='tdCenter'>$link_eliminar</td>";
			
			}
	
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			$my_return .= "<td colspan='2'>";
			
			$my_return .= "<fieldset><div id='div_$pac_cod'></div></fieldset>";
			
			$my_return .= "</td>";
			
			$my_return .= "</table>";
			
			$pac_cods[]=$pac_cod;
			
			$my_return .= "</br>";
			
			$my_return .= "</br>";
		}
	
	} else {
		
		$my_return .= "<fieldset>No se encontraron actividades para el proyecto</fieldset>";
	
	}
	
	$objResponse->assign ( "divBeneficiariosEsperados", "innerHTML", $my_return );
	foreach ($pac_cods as $index=>$valor)
		$objResponse->call("xajax_lista_beneficiarios_comunidades($valor,$pro_cod)");
	
	return $objResponse;

}
$xajax->registerFunction ( "edit_actividades_proyecto" );

function edit_actividades_proyecto($pac_cod, $pro_cod) {
	
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	$query = "SELECT pac_lac_cod,pac_tem,pac_fec,pac_obs,pac_res,pac_lug FROM proyectoactividad
	WHERE pac_cod=$pac_cod";
	$msgError = "";
	$dbx = new MySQL ( );
	$pac_lac_cod = "";
	$pac_tem = "";
	$pac_fec = "";
	$pac_obs = "";
	$pac_res = "";
	$pac_lug = "";
	
	$titulo = "Nueva Actividad";
	if (isset ( $pac_cod ) && $pac_cod != "") {
		if ($dbx->get ( $query )) {
			$pac_lac_cod = $dbx->field ( "pac_lac_cod" );
			$pac_tem = $dbx->field ( "pac_tem" );
			$pac_fec = $dbx->field ( "pac_fec" );
			$pac_obs = $dbx->field ( "pac_obs" );
			$pac_res = $dbx->field ( "pac_res" );
			$pac_lug = $dbx->field ( "pac_lug" );
			
			$titulo = "Editando Actividad";
		} else {
			if ($dbx->str_error != "")
				$msgError = "La consulta SQL realizada tiene errores.";
				logError("edit_actividades_proyecto","ERROR:BENEFICIARIOS004",$msgError,NULL,NULL,$dbx->str_error,$dbx->sql);
		}
	}
	
	if ($msgError == "") {
		$varCampoPrincipal = "pac_cod";
		$nombreTabla = "proyectoactividad";
		$nombreFormulario = "frm_actividad";
		$nombreSaveForm = "save_actividades_proyecto";
		$divDialog = "div_dialog_msg";
		
		$lac_cods="";
		if($dbx->query("SELECT pac_lac_cod  FROM proyectoactividad WHERE pac_pro_cod=$pro_cod"))
		{
			while($dbx->get())
			{
				$lac_cods.=" AND lac_cod!=".$dbx->field("pac_lac_cod")." ";
			}
		}
		

		$campos = array (	"pac_pro_cod" => array ("VALOR" => "$pro_cod", "TIPO" => "hidden", "CONTROLAR" => FALSE, "TITULO" => "Proyecto", "OPCIONES" => "" ), 
							"pac_cod" => array ("VALOR" => "$pac_cod", "TIPO" => "hidden", "CONTROLAR" => FALSE, "TITULO" => "Codigo", "OPCIONES" => "" ), 
							"pac_lac_cod" => array ("VALOR" => "$pac_lac_cod", "TIPO" => "select", "CONTROLAR" => TRUE, "TITULO" => "Actividad", "OPCIONES" => 
							identificarMascaraDialogComun("SELECT la.lac_cod,la.lac_nom FROM listaactividad la WHERE la.lac_cod=la.lac_cod $lac_cods ORDER BY la.lac_nom" )), 
							"pac_fec" => array ("VALOR" => "$pac_fec", "TIPO" => "fecha", "CONTROLAR" => FALSE, "TITULO" => "Fecha", "OPCIONES" => "" ), 
							"pac_tem" => array ("VALOR" => "$pac_tem", "TIPO" => "textarea", "CONTROLAR" => TRUE, "TITULO" => "Tema", "OPCIONES" => "" ), 
							"pac_obs" => array ("VALOR" => "$pac_obs", "TIPO" => "textarea", "CONTROLAR" => TRUE, "TITULO" => "Obseraci&oacute;n", "OPCIONES" => "" ), 
							"pac_res" => array ("VALOR" => "$pac_res", "TIPO" => "textarea", "CONTROLAR" => TRUE, "TITULO" => "Resultado", "OPCIONES" => "" ),
							"pac_lug" => array ("VALOR" => "$pac_lug", "TIPO" => "textfield", "CONTROLAR" => TRUE, "TITULO" => "Lugar", "OPCIONES" => "" ) 
		);
		
		$my_return .= getTableBoxContentComun ( $varCampoPrincipal, $campos, $nombreTabla, $nombreFormulario, $nombreSaveForm, $divDialog );
		getDialogShowGRALComun ( $objResponse, $divDialog, $my_return, $titulo, 600 );
	} else
		myAlertMSGComun ( $objResponse, $msgError );
	
	return $objResponse;
}

$xajax->registerFunction ( "save_actividades_proyecto" );

function save_actividades_proyecto($data) {
	
	$objResponse = new xajaxResponse ( );
	$dbx = new MySQL ( );
	//$funcionOfChange=$data["funcion_of_change"];
	$nombreFormulario = $data ["nombre_formulario"];
	$divDialog = $data ["div_dialog"];
	$nombreCampoPrincipal = $data ['nombre_c'];
	$nombreTabla = decode64Level ( $data ['nombre_t'], 8 );
	$codigo = $data ["$nombreCampoPrincipal"];
	$pro_cod = $data ["pac_pro_cod"];
	$msg = "";
	$type = "new";
	
	$msg = verificarDataComun ( $data );
	if ($msg == "") {
		if (isset ( $codigo ) && $codigo != "")
			$type = "edit";
		switch ($type) {
			case "new" :
				unset ( $data ["$nombreCampoPrincipal"] );
				$dbx->insert ( "$nombreTabla" );
				
				foreach ( $data as $index => $valor ) {
					$dbx->add ( $index, htmlentities ( utf8_decode ( $valor ) ) );
				}
				if (! $dbx->insert ()){	
					$msg = "- No se pudo insertar los datos introducidos.";
					logError("save_actividades_proyecto","ERROR:BENEFICIARIOS005",$msg,$data,NULL,$dbx->str_error,$dbx->sql);
				}
				else
				{
					$pac_cod=mysql_insert_id();
					if(generarActividadesXbeneficiarios_v2($dbx,$pro_cod,$pac_cod))
					{
						$objResponse->alert("SE GUARDO BIEN");
					}
					else $objResponse->alert("HUBO PROBLEMAS AL GUARDAR LOS DATOS");
					//generarActividadesXbeneficiarios($dbx,$pro_cod);
				}
				break;
			case "edit" :
				$dbx->update ( "$nombreTabla", "$nombreCampoPrincipal=$codigo" );
				foreach ( $data as $index => $valor ) {
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $valor ) ) );
				}
				if (! $dbx->update ()){	
					$msg = "- No se pudo actualizar los datos introducidos.\n";
					logError("save_actividades_proyecto","ERROR:BENEFICIARIOS006",$msg,$data,NULL,$dbx->str_error,$dbx->sql);
				}
				else 
				{
					//generarActividadesXbeneficiarios($dbx,$pro_cod);
				}
				break;
		}
	}
	if ($msg != "") {
		$objResponse->alert ( "Se presentaron los sgtes errores:\n" . $msg );
	
	} else {
		$objResponse->call ( "$('#" . $divDialog . "').dialog('destroy')" );
		$objResponse->call ( "$('#" . $nombreFormulario . "').attr('id','')" );
		$objResponse->call ( "xajax_lista_actividades_proyecto($pro_cod)" );
	}
	
	return $objResponse;
}
$xajax->registerFunction ( "conf_del_actividades_proyecto" );

function conf_del_actividades_proyecto($pac_cod, $pro_cod) {
	$objResponse = new xajaxResponse ( );
	$accion = "xajax_del_actividades_proyecto($pac_cod,$pro_cod);";
	myAlertMSGComunOption ( $objResponse, "Desea borrar el componente seleccionado??", $accion, "div_dialog_msg" );
	return $objResponse;
}

$xajax->registerFunction ( "del_actividades_proyecto" );

function del_actividades_proyecto($pac_cod, $pro_cod) {
	$objResponse = new xajaxResponse ( );
	$dbx = new MySQL ( );
	if (! $dbx->delete ( "proyectoactividad", "pac_cod=$pac_cod" ))
	{
		
		if (preg_match ( "/indicadorproyecto_fk3/i", $dbx->str_error ))
		{
			$msg="Existe un indicador de este proyecto relacionado con esta actividad\npara eliminar esta actividad tiene que eliminar el indicador.";
			$objResponse->alert($msg);
		}
		else {
			$msg= "No se pudo borrar la actividad seleccionada." ;
			logError("del_actividades_proyecto","ERROR:PROYACT011",$msg,NULL,$objResponse,$dbx->str_error,$dbx->sql);
		}
	}
	else
		$objResponse->call ( "xajax_lista_actividades_proyecto($pro_cod)" );
	return $objResponse;
}
/********************************************************/
/******************BENEFICARIOS ESPERADOS***************************/
$xajax->registerFunction ( "lista_beneficiarios_comunidades" );

function lista_beneficiarios_comunidades($pac_cod,$pro_cod) {
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbz = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$msg_error = "";
	
	//$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		
		$my_return .= "<th width='5%'>Departamento</th>";
		
		$my_return .= "<th width='5%'>Provincia</th>";
		
		$my_return .= "<th width='5%'>Municipio</th>";
		
		$my_return .= "<th width='5%'>Comunidad</th>";
		
		
		$my_return .= "<th width='10px'>Hito</th>";
		
		$my_return .= "<th width='5%'>Hombres<br>Esperados</th>";
		
		$my_return .= "<th width='5%'>Mujeres<br>Esperadas</th>";
		
		$my_return .= "<th width='5%'>Hombres<br>Ejecutados</th>";
		
		$my_return .= "<th width='5%'>Mujeres<br>Ejecutadas</th>";
		
		$my_return .= "<th width='5%'>Hombres<br>(Dato reportado)</th>";
		
		$my_return .= "<th width='5%'>Mujeres<br>(Dato reportado)</th>";
		
		$my_return .= "<th width='5%'>Beneficarios<br>acumulados</th>";
		
		$my_return .= "<th>Observaciones</th>";
		
		$my_return .= "<th width='10px'>Dato<br>real</th>";
		
		
		if (check_access_opc ( 101 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Editar<br>Hito</th>";
		
		}
		
		if (check_access_opc ( 99 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Editar<br>Zona</th>";
		
		}
		
		if (check_access_opc ( 100 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
		
		}
		
		$my_return .= "</tr>";
		
		$my_query = "SELECT * FROM beneficiarios_esperados WHERE obj_pac_cod=$pac_cod ";
		
		if ($dby->query ( $my_query )) 

		{
			
			$n = 1;
			
			while ( $dby->get () ) 

			{
				$obj_cod = $dby->field ( "obj_cod" );
				
				$obj_niv = $dby->field ( "obj_niv" );
				$obj_dep_cod = $dby->field ( "obj_dep_cod" );
				$obj_prv_cod = $dby->field ( "obj_prv_cod" );
				$obj_mun_cod = $dby->field ( "obj_mun_cod" );
				$obj_com_cod = $dby->field ( "obj_com_cod" );
				
				/*if (! actualizarNumBeneficiarioSimple ( $objResponse, $pro_cod, $obj_cod, $obj_dep_cod, $obj_prv_cod, $obj_mun_cod, $obj_com_cod )) {
					$msg_error .= "- No se pudo actualizar el ESTADO de los BENEFICIARIOS ESPERADOS POR ACTIVIDAD en la fila $n\n.";
				}*/
				
				if (! isset ( $obj_dep_cod ) || $obj_dep_cod == "")
				{
					unset($obj_dep_cod);
					$obj_dep_cod_nom = "";
				}
				else
					$obj_dep_cod_nom = $dbz->getval ( "nombre", "SELECT d.`dep_nom` AS nombre FROM `departamento` d WHERE d.`dep_cod`=$obj_dep_cod" );
				
				if (! isset ( $obj_prv_cod ) || $obj_prv_cod == "")
				{
					unset($obj_prv_cod);
					$obj_prv_cod_nom = "";
				}
				else
					$obj_prv_cod_nom = $dbz->getval ( "nombre", "SELECT d.`prv_nom` AS nombre FROM `provincia` d WHERE d.`prv_cod`='$obj_prv_cod'" );
				
				if (! isset ( $obj_mun_cod ) || $obj_mun_cod == "")
				{
					unset($obj_mun_cod);
					$obj_mun_cod_nom = "";
				}
				else
					$obj_mun_cod_nom = $dbz->getval ( "nombre", "SELECT d.`mun_nom` AS nombre FROM `municipio` d WHERE d.`mun_cod`='$obj_mun_cod'" );
				
				if (! isset ( $obj_com_cod ) || $obj_com_cod == "")
				{
					unset($obj_com_cod);
					$obj_com_cod_nom = "";
				}
				else
					$obj_com_cod_nom = $dbz->getval ( "nombre", "SELECT CONCAT(d.`com_nom`,'<br>(',validartexto(d.`com_cor`),')') AS nombre FROM `comunidad` d WHERE d.`com_cod`='$obj_com_cod'" );
				
				$my_return .= "<tr id='pco_cod'" . $obj_cod . ">";
				
				$my_return .= "<td align='center'>" . $n . "</td>";
				
				$my_return .= "<td align='center'>" . $obj_dep_cod_nom . "</td>";
				
				$my_return .= "<td align='center'>" . $obj_prv_cod_nom . "</td>";
				
				$my_return .= "<td align='center'>" . $obj_mun_cod_nom . "</td>";
				
				$my_return .= "<td align='center'>" . $obj_com_cod_nom . "</td>";
				
				
				
				$my_return.=getPersonasProgEjec($obj_cod,$pac_cod,$pro_cod,$obj_niv,$obj_dep_cod,$obj_prv_cod,$obj_mun_cod,$obj_com_cod);
				
				
				
				if (check_access_opc ( 99 ) == TRUE) 

				{
					
					$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Edita solo zona geografica: " . $n ) . "\" onclick='xajax_edit_beneficiarios_comunidades($pro_cod,$pac_cod,$obj_cod);'><img src='images/editar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_modificar</td>";
				
				}
				
				if (check_access_opc ( 100 ) == TRUE) 

				{
					
					$link_eliminars = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar beneficiario esperado: " . $n ) . "\" onclick='xajax_conf_eliminar_beneficiario_esperado($pro_cod,$pac_cod,$obj_cod,$n);'><img src='images/eliminar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_eliminars</td>";
				
				}
				
				$my_return .= "</tr>";
				
				$n ++;
			
			}
		} else {
			
			$my_return .= "<tr><td>No se tiene datos de BENEFICIARIOS ESPERADOS POR ACTIVIDAD para este Proyecto</td></tr>";
		
		}
		
		$my_return .= "</table>";
		
		$my_return .= "</br>";
		
		$my_return .= "</br>";
	
	
	
	$objResponse->assign ( "div_$pac_cod", "innerHTML", $my_return );
	
	return $objResponse;

}

function getCantidadBeneficiarios($sexo,$pro_cod,$pac_cod,$obj_cod,$hit_cod="",$dep_cod=NULL,$prv_cod=NULL,$mun_cod=NULL,$com_cod=NULL,$es_benef_individual=TRUE) {
	
	$dbx=new MySQL();
	
	$hit_sql="";
	$count_sql="COUNT(DISTINCT(b.ben_cod))AS numben ";
	if($es_benef_individual)
	{
		$hit_sql=" AND pba.`pab_hit_cod`=$hit_cod ";
		if($hit_cod=="")
			logError("getCantidadBeneficiarios","ERROR:BENEFICIARIOS019","Se quizo obtener valor individual de beneficiarios por conteo pero el hito llego vacio");
			
		$count_sql="COUNT(b.ben_cod)AS numben ";
	}
	
	
	$query="SELECT $count_sql
			FROM proyectobeneficiario_actividad pba, proyecto_beneficiario pb, proyecto_comunidad pc,
			beneficiario b, proyectoactividad pa,beneficiarios_esperados be
			WHERE  pb.`pbe_pco_cod`=pc.`pco_cod` AND pb.`pbe_pro_cod`=$pro_cod 
			AND pba.`pab_pbe_cod`=pb.`pbe_cod` AND be.`obj_pac_cod`=pa.`pac_cod` AND pba.`pab_pac_cod`=$pac_cod 
			AND pb.`pbe_ben_cod`=b.`ben_cod` AND pba.`pab_pac_cod`=pa.`pac_cod` $hit_sql
			AND b.ben_sex=$sexo AND be.obj_cod=$obj_cod AND pba.pab_est=1";

	if(isset($dep_cod))
		$query .= " AND pc.`pco_dep_cod`=$dep_cod ";
	if(isset($prv_cod))
		$query .= " AND pc.`pco_prv_cod`=$prv_cod ";
	if(isset($mun_cod))
		$query .= " AND pc.`pco_mun_cod`=$mun_cod ";
	if(isset($com_cod))
		$query .= " AND pc.`pco_com_cod`=$com_cod ";	
		
	$numeroBeneficiario=$dbx->getval("numben",$query);
	if(isset($numeroBeneficiario) && is_integer(intval($numeroBeneficiario)))
		return $numeroBeneficiario;
	else return 0;

}
function actualizarBeneficiarioEjecutado($dbx,$bhi_cod,$homej,$mujej)
{
	//$dbx=new MySQL();
	$dbx->update("beneficiarios_esperados_hitos","bhi_cod=$bhi_cod");
	$dbx->edit("bhi_hej",$homej);
	$dbx->edit("bhi_mej",$mujej);
	if(!$dbx->update())
	{
		logError("actualizarBeneficiarioEjecutado","ERROR:BENEFICIARIOS012","No se pudo actualizar los beneficiarios ejecutados.",NULL,NULL,$dbx->str_error,$dbx->sql);
	}
}

function getPersonasProgEjec($obj_cod,$pac_cod,$pro_cod,$obj_niv=-1,$obj_dep_cod=NULL,$obj_prv_cod=NULL,$obj_mun_cod=NULL,$obj_com_cod=NULL)
{
	$dbx=new MySQL();
	$objDatos=array();

	
	$query="SELECT b.bhi_cod,b.bhi_hit_cod,b.bhi_hes,b.bhi_mes,b.bhi_hej,b.bhi_mej,b.bhi_hin,b.bhi_min,b.bhi_obs,b.bhi_ban FROM beneficiarios_esperados_hitos b,hito h 
	WHERE b.bhi_hit_cod=h.hit_cod AND b.bhi_obj_cod=$obj_cod ORDER BY h.hit_fec";
	if($dbx->query($query))
	{
		while ($dbx->get())
		{
			$bhi_cod=$dbx->field("bhi_cod");
			$bhi_hit_cod=$dbx->field("bhi_hit_cod");
			$bhi_hes=$dbx->field("bhi_hes");
			$bhi_mes=$dbx->field("bhi_mes");
			$bhi_hej=$dbx->field("bhi_hej");
			$bhi_mej=$dbx->field("bhi_mej");
			$bhi_hin=$dbx->field("bhi_hin");
			$bhi_min=$dbx->field("bhi_min");
			$bhi_obs=$dbx->field("bhi_obs");
			$bhi_ban=$dbx->field("bhi_ban");
			$objDatos[$bhi_cod]=array("bhi_cod"=>$bhi_cod,"bhi_hes"=>$bhi_hes,"bhi_hit_cod"=>$bhi_hit_cod,"bhi_mes"=>$bhi_mes,
								"bhi_hej"=>$bhi_hej,"bhi_mej"=>$bhi_mej,"bhi_hin"=>$bhi_hin,"bhi_min"=>$bhi_min,"bhi_obs"=>$bhi_obs,"bhi_ban"=>$bhi_ban);
		}
	}
	$lac_cod=$dbx->getval("lac_cod","SELECT la.lac_cod FROM proyectoactividad pa, listaactividad la WHERE pa.pac_lac_cod=la.lac_cod AND pa.pac_cod=$pac_cod");
	$my_return="";
	$textHitos="<table class='table' width='100%' border='0' cellspacing='0' cellpadding='0'>\n";
	$hombresEsp="<table class='table' width='100%' border='0' cellspacing='0' cellpadding='0'>\n";
	$mujeresEsp="<table class='table' width='100%' border='0' cellspacing='0' cellpadding='0'>\n";
	$hombresEje="<table class='table' width='100%' border='0' cellspacing='0' cellpadding='0'>\n";
	$mujeresEje="<table class='table' width='100%' border='0' cellspacing='0' cellpadding='0'>\n";
	$hombresIngre="<table class='table' width='100%' border='0' cellspacing='0' cellpadding='0'>\n";
	$mujeresIngre="<table class='table' width='100%' border='0' cellspacing='0' cellpadding='0'>\n";
	$beneficiariosAcumulados="<table class='table' width='100%' border='0' cellspacing='0' cellpadding='0'>\n";
	$obseraciones="<table class='table' width='100%' border='0' cellspacing='0' cellpadding='0'>\n";
	$banderas="<table class='table' width='100%' border='0' cellspacing='0' cellpadding='0'>\n";
	$edicion="<table class='table' width='100%' border='0' cellspacing='0' cellpadding='0'>\n";
	$contadorHitos=0;
	$beneAcumulado=0;
	
	$total=array();
	
	
	$contador=0;
	foreach ($objDatos as $index=>$valor)
	{
		$mujeresEjecutadas=getCantidadBeneficiarios(0,$pro_cod,$pac_cod,$obj_cod,$valor["bhi_hit_cod"],$obj_dep_cod,$obj_prv_cod,$obj_mun_cod,$obj_com_cod) ;
		$hombresEjecutados=getCantidadBeneficiarios(1,$pro_cod,$pac_cod,$obj_cod,$valor["bhi_hit_cod"],$obj_dep_cod,$obj_prv_cod,$obj_mun_cod,$obj_com_cod) ;
		
		
			
		actualizarBeneficiarioEjecutado($dbx,$valor["bhi_cod"],$hombresEjecutados,$mujeresEjecutadas);
		
		
		$contadorHitos++;
		$textHitos.="<tr><td  class='tdCenter' width='10px'>H$contadorHitos:</td></tr>";
		$hombresEsp.="<tr><td class='tdCenter'>".$valor["bhi_hes"]."</td></tr>";
		$mujeresEsp.="<tr><td class='tdCenter'>".$valor["bhi_mes"]."</td></tr>";
		$hombresEje.="<tr><td class='tdCenter'>".$hombresEjecutados."</td></tr>";
		$mujeresEje.="<tr><td class='tdCenter'>".$mujeresEjecutadas."</td></tr>";
		$hombresIngre.="<tr><td class='tdCenter'>".$valor["bhi_hin"]."</td></tr>";
		$mujeresIngre.="<tr><td class='tdCenter'>".$valor["bhi_min"]."</td></tr>";
		
		$total[0]="TOTAL";
		$total[1]+=floatval($valor["bhi_hes"]);
		$total[2]+=floatval($valor["bhi_mes"]);
		$total[3]+=floatval($hombresEjecutados);
		$total[4]+=floatval($mujeresEjecutadas);
		$total[5]+=floatval($valor["bhi_hin"]);
		$total[6]+=floatval($valor["bhi_min"]);
		
		
		$beneTemp=floatval($valor["bhi_hin"])+floatval($valor["bhi_min"]);
		$beneAcumulado+=$beneTemp;
		$beneficiariosAcumulados.="<tr><td class='tdCenter'>".$beneAcumulado."</td></tr>";
		$obseraciones.="<tr><td>".$valor["bhi_obs"]."</td></tr>";
		$banderaImg="";
		$link_modificar="";
		if($valor["bhi_ban"]==1)
			$banderaImg="<img src='images/flag_g.gif' border='0' width='10px'/>";
		else $banderaImg="<img src='images/flag_r.gif' border='0' width='10px'/>";
			
		$banderas.="<tr><td width='10px'>".$banderaImg."</td></tr>";
		$link_modificar = "<span class='my_href' onclick='xajax_edit_hito_comunidades(".$valor["bhi_cod"].",$pac_cod,$pro_cod,$lac_cod,$contadorHitos);'><img src='images/editar.gif' border='0' width='12px'/></span>";
		$contador++;
		$edicion .= "<tr><td class='tdCenter'>$contador: $link_modificar</td></tr>";
	}
	$totalCode=array();
	$mujeresEjecutadasTotal=getCantidadBeneficiarios(0,$pro_cod,$pac_cod,$obj_cod,"",$obj_dep_cod,$obj_prv_cod,$obj_mun_cod,$obj_com_cod,FALSE) ;
	$hombresEjecutadosTotal=getCantidadBeneficiarios(1,$pro_cod,$pac_cod,$obj_cod,"",$obj_dep_cod,$obj_prv_cod,$obj_mun_cod,$obj_com_cod,FALSE) ;
	foreach ($total as $indext=>$valort)
		$totalCode[$indext]="<tr><td class='tdCenter'>".$valort."</td></tr>";
	
	$totalCode[3]="<tr><td class='tdCenter' style='background-color:#C63'>".$hombresEjecutadosTotal."</td></tr>";
	$totalCode[4]="<tr><td class='tdCenter' style='background-color:#C63'>".$mujeresEjecutadasTotal."</td></tr>";
	
	
	
	$textHitos.=$totalCode[0]."</table>\n";
	$hombresEsp.="<tr><td>&nbsp;</td></tr></table>\n";
	$mujeresEsp.="<tr><td>&nbsp;</td></tr></table>\n";
	$hombresEje.=$totalCode[3]."</table>\n";
	$mujeresEje.=$totalCode[4]."</table>\n";
	$hombresIngre.="<tr><td>&nbsp;</td></tr></table>\n";
	$mujeresIngre.="<tr><td>&nbsp;</td></tr></table>\n";
	$beneficiariosAcumulados.="<tr><td class='tdCenter'>&nbsp;</td></tr></table>\n";
	$obseraciones.="<tr><td style='border:none;'>&nbsp;</td></tr></table>\n";
	$banderas.="</table>\n";
	$edicion.="</table>\n";
	
	$my_return.="<td align='top'>$textHitos</td><td align='top'>$hombresEsp</td><td align='top'>$mujeresEsp</td>
	<td align='top'>$hombresEje</td><td align='top'>$mujeresEje</td><td align='top'>$hombresIngre</td>
	<td align='top'>$mujeresIngre</td><td align='top'>$beneficiariosAcumulados</td><td align='top'>$obseraciones</td>
	<td align='top'>$banderas</td><td align='top'>$edicion</td>";
	
	
	return $my_return;
}


$xajax->registerFunction ( "edit_hito_comunidades" );


function edit_hito_comunidades($bhi_cod,$pac_cod,$pro_cod,$nact,$nhit) {
	
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	$query = "SELECT bhi_cod,bhi_hes,bhi_mes,bhi_hej,bhi_mej,bhi_hin,bhi_min,bhi_obs FROM beneficiarios_esperados_hitos
	WHERE bhi_cod=$bhi_cod";
	$msgError = "";
	$dbx = new MySQL ( );
	$lac_nom=$dbx->getval("lac_nom","SELECT la.lac_nom FROM listaactividad la WHERE la.lac_cod=$nact");
	$bhi_hes = "";
	$bhi_mes = "";
	$bhi_hej = "";
	$bhi_mej = "";
	$bhi_hin = "";
	$bhi_min = "";
	$bhi_obs = "";
	
	$titulo = "Nueva Actividad";
	if(isset($bhi_cod) && $bhi_cod!="")
	{
		if ($dbx->get ( $query )) {
			$bhi_hes = $dbx->field ( "bhi_hes" );
			$bhi_mes = $dbx->field ( "bhi_mes" );
			$bhi_hej = $dbx->field ( "bhi_hej" );
			$bhi_mej = $dbx->field ( "bhi_mej" );
			$bhi_hin = $dbx->field ( "bhi_hin" );
			$bhi_min = $dbx->field ( "bhi_min" );
			$bhi_obs = $dbx->field ( "bhi_obs" );
			if(!isset($bhi_obs))
				$bhi_obs="";
			
			$titulo = "Editando Hito:$nhit en Actividad:$lac_nom";
		} else {
			if ($dbx->str_error != "")
				$msgError = "La consulta SQL realizada tiene errores.";
				logError("edit_actividades_proyecto","ERROR:BENEFICIARIOS008",$msgError,NULL,NULL,$dbx->str_error,$dbx->sql);
		}
	}
	if ($msgError == "") {
		$varCampoPrincipal = "bhi_cod";
		$nombreTabla = "beneficiarios_esperados_hitos";
		$nombreFormulario = "frm_hito_actividad";
		$nombreSaveForm = "save_hito_comunidades";
		$divDialog = "div_dialog_msg";

		$campos = array (	
							"pro_cod" => array ("VALOR" => "$pro_cod", "TIPO" => "hidden", "CONTROLAR" => FALSE, "TITULO" => "PRO", "OPCIONES" => "" ), 
							"pac_cod" => array ("VALOR" => "$pac_cod", "TIPO" => "hidden", "CONTROLAR" => FALSE, "TITULO" => "PAC", "OPCIONES" => "" ), 
							"bhi_cod" => array ("VALOR" => "$bhi_cod", "TIPO" => "hidden", "CONTROLAR" => FALSE, "TITULO" => "BHI", "OPCIONES" => "" ), 
							"bhi_hes" => array ("VALOR" => "$bhi_hes", "TIPO" => "textfield_numerico", "CONTROLAR" => TRUE, "TITULO" => "Hom. Esperados", "OPCIONES" => "" ), 
							"bhi_mes" => array ("VALOR" => "$bhi_mes", "TIPO" => "textfield_numerico", "CONTROLAR" => TRUE, "TITULO" => "Muj. Esperados", "OPCIONES" => "" ), 
							"bhi_hej" => array ("VALOR" => "$bhi_hej", "TIPO" => "textfield_disabled", "CONTROLAR" => TRUE, "TITULO" => "Hom. Ejecutados", "OPCIONES" => "" ), 
							"bhi_mej" => array ("VALOR" => "$bhi_mej", "TIPO" => "textfield_disabled", "CONTROLAR" => TRUE, "TITULO" => "Muj. Ejecutados", "OPCIONES" => "" ),
							"bhi_hin" => array ("VALOR" => "$bhi_hin", "TIPO" => "textfield", "CONTROLAR" => TRUE, "TITULO" => "Hom.(Dato Reportado)", "OPCIONES" => "" ),
							"bhi_min" => array ("VALOR" => "$bhi_min", "TIPO" => "textfield", "CONTROLAR" => TRUE, "TITULO" => "Muj.(Dato reportado)", "OPCIONES" => "" ),
							"bhi_obs" => array ("VALOR" => "$bhi_obs", "TIPO" => "textarea", "CONTROLAR" => TRUE, "TITULO" => "Observaciones", "OPCIONES" => "" ) 
		);
		
		$my_return .= getTableBoxContentComun ( $varCampoPrincipal, $campos, $nombreTabla, $nombreFormulario, $nombreSaveForm, $divDialog );
		getDialogShowGRALComun ( $objResponse, $divDialog, $my_return, $titulo, 600 );
	} else
		myAlertMSGComun ( $objResponse, $msgError );
	
	return $objResponse;
}

$xajax->registerFunction ( "save_hito_comunidades" );

function save_hito_comunidades($data) {
	
	$objResponse = new xajaxResponse ( );
	$dbx = new MySQL ( );
	//$funcionOfChange=$data["funcion_of_change"];
	$nombreFormulario = $data ["nombre_formulario"];
	$divDialog = $data ["div_dialog"];
	$nombreCampoPrincipal = $data ['nombre_c'];
	$nombreTabla = decode64Level ( $data ['nombre_t'], 8 );
	$codigo = $data ["$nombreCampoPrincipal"];
	$msg = "";
	$type = "new";
	if($data["bhi_hin"]=="")
		$data["bhi_hin"]="NULL";
	if($data["bhi_min"]=="")
		$data["bhi_min"]="NULL";
	if($data["bhi_obs"]=="")
		$data["bhi_obs"]="NULL";
	
	
	
	$msg = verificarDataComun ( $data );
	if ($msg == "") {
		if (isset ( $codigo ) && $codigo != "")
			$type = "edit";
		switch ($type) {
			case "new" :
				if($data["bhi_hej"] != $data["bhi_hin"] || $data["bhi_mej"] != $data["bhi_min"])
					$data["bhi_ban"]=0;
				else $data["bhi_ban"]=1;
				unset ( $data ["$nombreCampoPrincipal"] );
				$dbx->insert ( "$nombreTabla" );
				
				foreach ( $data as $index => $valor ) {
					$dbx->add ( $index, htmlentities ( utf8_decode ( $valor ) ) );
				}
				if (! $dbx->insert ()){	
					$msg = "- No se pudo insertar los datos introducidos.";
					logError("save_actividades_proyecto","ERROR:BENEFICIARIOS009",$msg,$data,NULL,$dbx->str_error,$dbx->sql);
				}
				break;
			case "edit" :
				if($data["bhi_hej"] != $data["bhi_hin"] || $data["bhi_mej"] != $data["bhi_min"])
					$data["bhi_ban"]=0;
				else $data["bhi_ban"]=1;
				$dbx->update ( "$nombreTabla", "$nombreCampoPrincipal=$codigo" );
				foreach ( $data as $index => $valor ) {
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $valor ) ) );
				}
				if (! $dbx->update ()){	
					$msg = "- No se pudo actualizar los datos introducidos.\n";
					logError("save_actividades_proyecto","ERROR:BENEFICIARIOS010",$msg,$data,NULL,$dbx->str_error,$dbx->sql);
				}
				break;
		}
	}
	if ($msg != "") {
		$objResponse->alert ( "Se presentaron los sgtes errores:\n" . $msg );
	
	} else {
		$objResponse->call ( "$('#" . $divDialog . "').dialog('destroy')" );
		$objResponse->call ( "$('#" . $nombreFormulario . "').attr('id','')" );
		$pac_cod = $data ["pac_cod"];
		$pro_cod = $data ["pro_cod"];
		$objResponse->call ( "xajax_lista_beneficiarios_comunidades($pac_cod,$pro_cod)" );
	}
	
	return $objResponse;
}


$xajax->registerFunction ( "edit_beneficiarios_comunidades" );

function edit_beneficiarios_comunidades($pro_cod, $pac_cod ,$obj_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$my_return = "";
	
	$my_return .= "<form name=\"frm_beneficiarios_esperados\" id=\"frm_beneficiarios_esperados\" onSubmit=\"return false;\">";
	
	if (isset ( $obj_cod ) && $obj_cod!="") {
		$my_return .= "<input name='obj_cod' type='hidden' value='" . $obj_cod . "'>";
		
		
		
		$my_query = "SELECT * FROM beneficiarios_esperados WHERE obj_pro_cod=$pro_cod AND obj_cod=$obj_cod";
		if ($dbx->get ( $my_query )) {
			
			$obj_dep_cod = $dbx->field ( "obj_dep_cod" );
			$obj_prv_cod = $dbx->field ( "obj_prv_cod" );
			$obj_mun_cod = $dbx->field ( "obj_mun_cod" );
			$obj_com_cod = $dbx->field ( "obj_com_cod" );
			
		}
	
	}
	
	$my_return .= "<input name='obj_pro_cod' type='hidden' value='" . $pro_cod . "'>";
	$my_return .= "<input name='obj_pac_cod' type='hidden' value='" . $pac_cod . "'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2'>BENEFICIARIOS POR ACTIVIDAD</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2' align='right'>";
	
	$my_return .= "<a href='#' onClick=\"my_submit('save_beneficiarios_comunidades','frm_beneficiarios_esperados');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
	$my_return .= "</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Departamento:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$val = TRUE;
	if ($dbx->query ( "SELECT dep_cod,dep_nom FROM departamento" )) {
		$my_return .= "\n<select title='box' name='obj_dep_cod' onChange=\"javascript:xajax_load_provincia_proy(this.value,'obj_prv_cod','obj_mun_cod','obj_com_cod');\">\n";
		
		$my_return .= "<option selected='selected' value='-1'>Seleccione uno</option>";
		
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $obj_dep_cod ) && $obj_dep_cod == $dbx->field ( 'dep_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'dep_cod' ) . "'>" . $dbx->field ( 'dep_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	}
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Provincia:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<div id=\"divprovincia_proy\"></div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Municipio:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<div id=\"divmunicipio_proy\"></div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Comunidad:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<div id=\"divcomunidad_proy\"></div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table></form>";
	
	if (isset ( $obj_cod )) {
		if (isset ( $obj_prv_cod ))
			$objResponse->call ( "xajax_load_provincia_proy_con_edit('$obj_dep_cod','$obj_prv_cod','$obj_mun_cod','$obj_com_cod','obj_prv_cod','obj_mun_cod','obj_com_cod')" );
		if (isset ( $obj_mun_cod ))
			$objResponse->call ( "xajax_load_municipio_proy_con_edit('$obj_dep_cod','$obj_prv_cod','$obj_mun_cod','$obj_com_cod','obj_mun_cod','obj_com_cod')" );
		if (isset ( $obj_com_cod ))
			$objResponse->call ( "xajax_load_comunidad_proy_con_edit('$obj_dep_cod','$obj_prv_cod','$obj_mun_cod','$obj_com_cod','obj_com_cod')" );
	
	}
	
	//$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	//$objResponse->call ( "sm('mbox',450,450)" );
	getDialogShowGRALComun($objResponse,"box",$my_return,"Alcance Geografico",600);
	
	return $objResponse;

}

/**********************************SAVE BENEFICIARIOS ESPERADOS**********************************************/

$xajax->registerFunction ( "save_beneficiarios_comunidades" );

function save_beneficiarios_comunidades($data) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$msg_error = "";
	
	$pac_cod=$data["obj_pac_cod"];
	$pro_cod=$data["obj_pro_cod"];

	$consulta_aditiva = "";
	if (isset ( $data ['obj_dep_cod'] )) {
		
		if ($data ['obj_dep_cod'] == "-1") {
			unset ( $data ['obj_dep_cod'] );
			$msg_error .= "Por lo menos tiene que seleccionar departamento\n";
		} else
			$consulta_aditiva .= " AND be.obj_dep_cod=" . $data ['obj_dep_cod'] . " ";
	}
	
	if (isset ( $data ['obj_prv_cod'] )) {
		
		if ($data ['obj_prv_cod'] == "-1") {
			unset ( $data ['obj_prv_cod'] );
		} else
			$consulta_aditiva .= " AND be.obj_prv_cod='" . $data ['obj_prv_cod'] . "' ";
	}
	if (isset ( $data ['obj_mun_cod'] )) {
		
		if ($data ['obj_mun_cod'] == "-1") {
			unset ( $data ['obj_mun_cod'] );
		} else
			$consulta_aditiva .= " AND be.obj_mun_cod='" . $data ['obj_mun_cod'] . "' ";
	}
	if (isset ( $data ['obj_com_cod'] )) {
		
		if ($data ['obj_com_cod'] == "-1") {
			unset ( $data ['obj_com_cod'] );
		} else
			$consulta_aditiva .= " AND be.obj_com_cod='" . $data ['obj_com_cod'] . "' ";
	}
	$data ['obj_niv'] = '1';
	
	if (isset ( $data ['obj_com_cod'] )) {
		$data ['obj_niv'] = '4';
	} else {
		if (isset ( $data ['obj_mun_cod'] )) {
			$data ['obj_com_cod'] = 'NULL';
			
			$data ['obj_niv'] = '3';
		} else {
			if (isset ( $data ['obj_prv_cod'] )) {
				$data ['obj_com_cod'] = 'NULL';
				$data ['obj_mun_cod'] = 'NULL';
				
				$data ['obj_niv'] = '2';
			} else {
				$data ['obj_com_cod'] = 'NULL';
				$data ['obj_mun_cod'] = 'NULL';
				$data ['obj_prv_cod'] = 'NULL';
				
				$data ['obj_niv'] = '1';
			}
		}
	}
	$consulta = "SELECT be.obj_cod FROM beneficiarios_esperados be WHERE AND be.obj_pro_cod=" . $data ['obj_pro_cod'] . " be.obj_cod=be.obj_cod $consulta_aditiva";
	
	if (isset ( $data ['obj_cod'] ))
		$type = "edit";
	else
		$type = "new";
	
	if ($dbx->get ( $consulta ) && $type == 'new')
		$msg_error .= "No se permite datos geograficos repetidos, ingrese otros datos por favor.\n";
	
	if ($msg_error != "") {
		$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
		return $objResponse;
	}
	
	switch ($type) 
	{
		
		case "new" :
			
			$dbx->insert ( "beneficiarios_esperados" );
			
			foreach ( $data as $index => $value ) 

			{
				if($index=="obj_dep_cod" && $value=="")
					$value="NULL";
				if($index=="obj_prv_cod" && $value=="")
					$value="NULL";
				if($index=="obj_mun_cod" && $value=="")
					$value="NULL";
				if($index=="obj_com_cod" && $value=="")
					$value="NULL";
				$dbx->add ( $index,  (  ( $value ) ) );
			
			}
			
			if (! $dbx->insert ()) 

			{
				
				$error_sql_por_null = $dbx->sql;
				$error_sql_por_null = ereg_replace ( "\"NULL\"", "NULL", $error_sql_por_null );
				
				if (! $dbx->execute ( $error_sql_por_null )) {
					$msg_error = "No se pudo guardar los beneficiarios por actividad.";
					logError ( "save_beneficiarios_comunidades", "ERROR:BENEFICIARIOS001", "No se pudo guardar los beneficiarios por actividad.", $data, NULL, $dbx->str_error, $dbx->sql );
				}
				else{
					$obj_codigo=mysql_insert_id();
					asociarProyectoComunidadHitos($dbx,$pro_cod,$obj_codigo,$objResponse);
				}
				
			}
			else{
				$obj_codigo=mysql_insert_id();
				asociarProyectoComunidadHitos($dbx,$pro_cod,$obj_codigo,$objResponse);
			}
			
			break;
		
		case "edit" :
			
			$obj_codigo = $data ["obj_cod"];
			
			unset ( $data ["obj_cod"] );
			
			$dbx->update ( "beneficiarios_esperados", "obj_cod=" . $obj_codigo );
			
			foreach ( $data as $index => $value ) 

			{
				
				$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->update ()) 

			{
				$error_sql_por_null = $dbx->sql;
				$error_sql_por_null = ereg_replace ( "\"NULL\"", "NULL", $error_sql_por_null );
				if ($dbx->execute ( $error_sql_por_null )) {
				
				} else {
					$msg_error = "No se pudo actualizar los beneficiarios por actividad.";
					logError ( "save_beneficiarios_comunidades", "ERROR:BENEFICIARIOS002", "No se pudo actualizar los beneficiarios por actividad", $data, NULL, $dbx->str_error, $dbx->sql );
				}
			
			}
			
			break;
	
	}
	
	if ($msg_error == "") 

	{
		
		$objResponse->call ( "hm('mbox')" );
		
		$objResponse->clear ( "mbox", "innerHTML" );
		
		
		
		$objResponse->call ( "xajax_lista_beneficiarios_comunidades($pac_cod,$pro_cod)" );
	
	} 

	else 

	{
		
		$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
	
	}
	
	return $objResponse;
}
function asociarProyectoComunidadHitos($dbx,$pro_cod,$obj_cod,$objResponse)
{
	//$dbx=new MySQL();
	$hit_cods=array();
	if($dbx->query("SELECT hit_cod FROM hito WHERE hit_pro_cod=$pro_cod ORDER BY hit_fec"))
	{
		while ($dbx->get())
		{
			$hit_cods[]=$dbx->field("hit_cod");
		}
	}
	foreach ($hit_cods as $index=>$valor)
	{
		$dbx->insert("beneficiarios_esperados_hitos");
		$dbx->add("bhi_hit_cod",$valor);
		$dbx->add("bhi_obj_cod",$obj_cod);
		$dbx->add("bhi_hes",0);
		$dbx->add("bhi_mes",0);
		$dbx->add("bhi_hej",0);
		$dbx->add("bhi_mej",0);
		$dbx->add("bhi_obs","");
		$dbx->add("bhi_ban",1);
		if(!$dbx->insert())
			logError("asociarProyectoComunidadHitos","ERROR:BENEFICIARIOS007","No se pudo introducir el hito nro $index respectivo para esta zona.",NULL,$objResponse,$dbx->str_error,$dbx->sql);
	}
	
}
function verificarHitosNuevosActividades($dby,$pro_cod)
{
	$dbx=new MySQL();
	
	$hit_cods=array();
		if($dbx->query("SELECT hit_cod FROM hito WHERE hit_pro_cod=$pro_cod ORDER BY hit_fec"))
		{
			while ($dbx->get())
			{
				$hit_cod=$dbx->field("hit_cod");
				
				$hit_cods[$hit_cod]=$hit_cod;
			}
		}
	$obj_cods=array();
	
	
	if($dbx->query("SELECT b.obj_cod
		FROM beneficiarios_esperados b
		WHERE b.`obj_pro_cod`=$pro_cod 
		GROUP BY b.obj_cod"))
	{
		while ($dbx->get())
		{
			$obj_cod=$dbx->field("obj_cod");
			$obj_cods[]=$obj_cod;
			
		}
	}
	$bhi_hit_cods=array();
	
	foreach ($obj_cods as $index_obj=>$valor_obj)
	{
		if($dbx->query("SELECT h.`bhi_cod`,h.`bhi_hit_cod`
			FROM beneficiarios_esperados_hitos h
			WHERE h.`bhi_obj_cod`=$valor_obj"))
		{
			while ($dbx->get())
			{
				$bhi_hit_cod=$dbx->field("bhi_hit_cod");
				$bhi_hit_cods[$bhi_hit_cod]=$bhi_hit_cod;
				
			}
		}
		
		
		foreach ($hit_cods as $index=>$valor)
		{
			if(!$bhi_hit_cods[$valor])
			{
				$dbx->insert("beneficiarios_esperados_hitos");
				$dbx->add("bhi_hit_cod",$valor);
				$dbx->add("bhi_obj_cod",$valor_obj);
				$dbx->add("bhi_hes",0);
				$dbx->add("bhi_mes",0);
				$dbx->add("bhi_hej",0);
				$dbx->add("bhi_mej",0);
				$dbx->add("bhi_obs","");
				$dbx->add("bhi_ban",1);
				if(!$dbx->insert())
					logError("asociarProyectoComunidadHitos","ERROR:BENEFICIARIOS007","No se pudo introducir el hito nro $index respectivo para esta zona.",NULL,NULL,$dbx->str_error,$dbx->sql);
				
				//logError(" $index=>$valor","($valor_obj)$pro_cod",count($hit_cods). "---".count($bhi_hit_cods));
			}
		}
	}
	/*if(count($hit_cods)==0)
		logError(" NADA","$pro_cod",count($hit_cods). "---".count($bhi_hit_cods));*/
}
/*********************Eliminar BENEFICIARIO ESPERADO****************************/

$xajax->registerFunction ( "conf_eliminar_beneficiario_esperado" );

function conf_eliminar_beneficiario_esperado($pro_cod,$pac_cod ,$obj_cod, $num) {
	$objResponse = new xajaxResponse ( );
	
	$msg = "";
	
	//$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Desea eliminar la fila Nro ($num) de beneficiados esperados?";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_eliminar_beneficiario_esperado($pro_cod,$pac_cod,$obj_cod,$num)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</td></tr>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
	
	$objResponse->call ( "sm('mbox',315,80)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_beneficiario_esperado" );

function del_eliminar_beneficiario_esperado($pro_cod,$pac_cod, $obj_cod, $num) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (! $dbx->delete ( "beneficiarios_esperados", "obj_cod=$obj_cod" )) {
		
		//$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR LA FINA $num DE BENEFICIARIOS ESPERADOS.\n" ) );
		logError("del_eliminar_beneficiario_esperado","ERROR:BENEFICIARIOS003","NO SE PUDO ELIMINAR LA FILA $num DE BENEFICIARIOS ESPERADOS.\n",NULL,$objResponse,$dbx->str_error,$dbx->sql);
	
	} else {
		/*OK Y EN ORDEN*/
		
		$objResponse->call ( "xajax_lista_beneficiarios_comunidades($pac_cod,$pro_cod)" );
	
	}
	
	return $objResponse;

}


?>