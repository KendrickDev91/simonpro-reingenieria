<?php
$xajax->registerFunction ( "ggg" );

function ggg() {
	$objResponse = new xajaxResponse ( );
	$objResponse->alert ( "ffff" );
	return $objResponse;
}

/*******************************CONTACTO BUSQUEDA INGRESOS***********************************/
$xajax->registerFunction ( "contacto_busqueda_inputs" );

function contacto_busqueda_inputs() {
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	$my_return = "";
	
	
	$my_return .= "<form name=\"frm_contacto_categoria_inputs\" id=\"frm_contacto_categoria_inputs\" onSubmit=\"return false;\">";
	
	$my_return .= "<table align='center' width='90%' class='table' border='0' >";
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>Nombre contacto:</strong></td>";
	$my_return .= "<td align='left'  width='25%' style='border:0 none;'>
		<input name='nombre' type='text' size='40' maxlength='100'
		onKeyPress=\"
		if(event.keyCode=='13'){
		my_submit('sesionar_contacto_Busqueda','frm_contacto_categoria_inputs');
		}
		\"/></td>\n";
	
	
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>Es Financiador:</strong></td>";
	$my_return .= "<td align='left' width='25%'  style='border:0 none;'>";
	$my_return .= "<select name='con_fin'>";
	$my_return .= "<option value=''>ambos</option>";
	$my_return .= "<option value='0'>no</option>";
	$my_return .= "<option value='1'>si</option>";
	$my_return .= "</select>";
	$my_return .= "</td>\n";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Categoria:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;'>";
	if ($dbx->query ( "SELECT cc.`cca_cod`,cc.`cca_nom` FROM `contacto_categoria` cc ORDER BY cc.cca_nom" )) {
		$my_return .= "<select name='categoria'>";
		$my_return .= "<option value=''>Todos</option>";
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'cca_cod' ) . "'>" . truncarTexto($dbx->field ( 'cca_nom' ),50) . "</option>";
		}
		$my_return .= "</select>";
	} else
		$my_return .= "Sin registros de categorias.";
	$my_return .= "</td>\n";
	
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Es CoFinanciador:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;'>";
	$my_return .= "<select name='con_cof'>";
	$my_return .= "<option value=''>ambos</option>";
	$my_return .= "<option value='0'>no</option>";
	$my_return .= "<option value='1'>si</option>";
	$my_return .= "</select>";
	$my_return .= "</td>\n";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Departamento:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;'>";
	if ($dbx->query ( "SELECT dep_cod,dep_nom FROM `departamento` cc" )) {
		$my_return .= "<select name='dep_cod'>";
		$my_return .= "<option value=''>Todos</option>";
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'dep_cod' ) . "'>" . $dbx->field ( 'dep_nom' ) . "</option>";
		}
		$my_return .= "</select>";
	} else
		$my_return .= "Sin registros de departamentos.";
	$my_return .= "</td>\n";
	
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Es Oferente:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;'>";
	$my_return .= "<select name='con_ofe'>";
	$my_return .= "<option value=''>ambos</option>";
	$my_return .= "<option value='0'>no</option>";
	$my_return .= "<option value='1'>si</option>";
	$my_return .= "</select>";
	$my_return .= "</td>\n";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>Sigla contacto:</strong></td>";
	$my_return .= "<td align='left'  width='25%' style='border:0 none;'>
		<input name='sigla' type='text' size='40' maxlength='100'
		onKeyPress=\"
		if(event.keyCode=='13'){
		my_submit('sesionar_contacto_Busqueda','frm_contacto_categoria_inputs');
		}
		\"/></td>\n";
	
	//$my_return .= "<td style='border:0 none;'>&nbsp;</td><td style='border:0 none;'>&nbsp;</td>";
	
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Es Demandante:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;'>";
	$my_return .= "<select name='con_dem'>";
	$my_return .= "<option value=''>ambos</option>";
	$my_return .= "<option value='0'>no</option>";
	$my_return .= "<option value='1'>si</option>";
	$my_return .= "</select>";
	$my_return .= "</td>\n";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>Sitio web:</strong></td>";
	$my_return .= "<td align='left'  width='25%' style='border:0 none;'>
		<input name='sit_web' type='text' size='40' maxlength='100'
		onKeyPress=\"
		if(event.keyCode=='13'){
		my_submit('sesionar_contacto_Busqueda','frm_contacto_categoria_inputs');
		}
		\"/></td>\n";
	
	//$my_return .= "<td style='border:0 none;'>&nbsp;</td><td style='border:0 none;'>&nbsp;</td>";
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>Productos:</strong></td>";
	$my_return .= "<td align='left'  width='25%' style='border:0 none;'>
		<input name='productos' type='text' size='40' maxlength='100'
		onKeyPress=\"
		if(event.keyCode=='13'){
		my_submit('sesionar_contacto_Busqueda','frm_contacto_categoria_inputs');
		}
		\"/></td>\n";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Area:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;'>";
	if ($dbx->query ( "SELECT car_cod,car_nom FROM `contacto_area`" )) {
		$my_return .= "<select name='car_cod' onChange=\"javascript:xajax_busqueda_subarea(this.value)\">";
		$my_return .= "<option value=''>Todos</option>";
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'car_cod' ) . "'>" . truncarTexto($dbx->field ( 'car_nom' ),50) . "</option>";
		}
		$my_return .= "</select>";
	} else
		$my_return .= "Sin registros de areas.";
	$my_return .= "</td>\n";
	
	//$my_return .= "<td style='border:0 none;'>&nbsp;</td><td style='border:0 none;'>&nbsp;</td>";
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>Actividades:</strong></td>";
	$my_return .= "<td align='left'  width='25%' style='border:0 none;'>
		<input name='actividad' type='text' size='40' maxlength='100'
		onKeyPress=\"
		if(event.keyCode=='13'){
		my_submit('sesionar_contacto_Busqueda','frm_contacto_categoria_inputs');
		}
		\"/></td>\n";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Sub Area:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;'><div id='div_busqueda_subarea'></div></td>";
	
	
	//$my_return .= "<td style='border:0 none;'>&nbsp;</td><td style='border:0 none;'>&nbsp;</td>";
	
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Miembro FDTA-Valles:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;'>";
	$my_return .= "<select name='con_fun'>";
	$my_return .= "<option value=''>ambos</option>";
	$my_return .= "<option value='0'>no</option>";
	$my_return .= "<option value='1'>si</option>";
	$my_return .= "</select>";
	$my_return .= "</td>\n";
	
	$my_return .= "</tr>";
	
	
	
	
	
	$my_return .= "<tr>";
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Persona de contacto:</strong></td>";
	$my_return .= "<td align='left'  width='25%' style='border:0 none;'>
		<input name='persona_contacto' type='text' size='40' maxlength='100'
		onKeyPress=\"
		if(event.keyCode=='13'){
		my_submit('sesionar_contacto_Busqueda','frm_contacto_categoria_inputs');
		}
		\"/></td>\n";
	$my_return .= "&nbsp;";
	$my_return .= "</td>\n";
	
	$my_return .= "</tr>";
	
/*	$my_return .= "<tr>";
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Otro Contacto:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;'>";
	$my_return .= "<select name='con_otr'>";
	$my_return .= "<option value=''>ambos</option>";
	$my_return .= "<option value='0'>no</option>";
	$my_return .= "<option value='1'>si</option>";
	$my_return .= "</select>";
	$my_return .= "</td>\n";
	
	
	
	
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Agro Relacionado:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;'>";
	$my_return .= "<select name='con_agr'>";
	$my_return .= "<option value=''>ambos</option>";
	$my_return .= "<option value='0'>no</option>";
	$my_return .= "<option value='1'>si</option>";
	$my_return .= "</select>";
	$my_return .= "</td>\n";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Contacto Socio:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;'>";
	$my_return .= "<select name='con_soc'>";
	$my_return .= "<option value=''>ambos</option>";
	$my_return .= "<option value='0'>no</option>";
	$my_return .= "<option value='1'>si</option>";
	$my_return .= "</select>";
	$my_return .= "</td>\n";
	
	
	
	
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Oficina Principal:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;'>";
	$my_return .= "<select name='con_pri'>";
	$my_return .= "<option value=''>ambos</option>";
	$my_return .= "<option value='0'>no</option>";
	$my_return .= "<option value='1'>si</option>";
	$my_return .= "</select>";
	$my_return .= "</td>\n";
	
	$my_return .= "</tr>";*/
	
	$my_return .= "</table>";
	
	$my_return .= "<input  type='button' 
		value='Buscar' onClick=\"my_submit('sesionar_contacto_Busqueda','frm_contacto_categoria_inputs');\" />\n";
	
	$my_return .= "</form>";
	
	
	$objResponse->assign ( "divBusquedaContactos", "innerHTML", $my_return );
	
	return $objResponse;

}

$xajax->registerFunction ( "busqueda_subarea" );

function busqueda_subarea($cod) 
{
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	$my_return="";


	if ($dbx->query ( "SELECT csa_cod,csa_nom FROM `contacto_subarea`,contacto_area WHERE csa_car_cod=car_cod AND csa_car_cod=$cod" )) {
		$my_return .= "<select name='csa_cod'>";
		$my_return .= "<option value=''>Todos</option>";
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'csa_cod' ) . "'>" . $dbx->field ( 'csa_nom' ) . "</option>";
		}
		$my_return .= "</select>";
	} else
		$my_return .= "Sin registros de subareas.";

	$objResponse->assign ( "div_busqueda_subarea", "innerHTML", $my_return );
	return $objResponse;
}

$xajax->registerFunction ( "sesionar_contacto_Busqueda" );

function sesionar_contacto_Busqueda($data) {
	$objResponse = new xajaxResponse ( );
	
	$con_categoria = 0;
	$con_area = 0;
	$con_subarea=0;
	$con_personacontacto=0;
	
	$add_busqueda = "";
	
	if (isset ( $data ['nombre'] ) && $data ['nombre'] != "")
		$add_busqueda .= " AND contacto.con_nom LIKE '%" . $data ['nombre'] . "%' ";
		
	if (isset ( $data ['sigla'] ) && $data ['sigla'] != "")
		$add_busqueda .= " AND contacto.con_sig LIKE '%" . $data ['sigla'] . "%' ";
		
	if (isset ( $data ['sit_web'] ) && $data ['sit_web'] != "")
		$add_busqueda .= " AND contacto.con_www LIKE '%" . $data ['sit_web'] . "%' ";
	
	if (isset ( $data ['dep_cod'] ) && $data ['dep_cod'] != "")
		$add_busqueda .= " AND contacto.con_dep_cod = " . $data ['dep_cod'];
	
	if (isset ( $data ['categoria'] ) && $data ['categoria'] != "") {
		$add_busqueda .= " AND contact_categorie.cc1_cca_cod = " . $data ['categoria'];
		$con_categoria = 1;
	}
	if (isset ( $data ['car_cod'] ) && $data ['car_cod'] != "") {
		$add_busqueda .= " AND contact_area_subarea.cas_car_cod = " . $data ['car_cod'];
		$con_area = 1;
	}
	if (isset ( $data ['csa_cod'] ) && $data ['csa_cod'] != "") {
		$add_busqueda .= " AND contact_area_subarea.cas_csa_cod = " . $data ['csa_cod'];
		$con_subarea = 1;
	}
	if (isset ( $data ['actividad'] ) && $data ['actividad'] != "")
		$add_busqueda .= " AND contacto.con_act LIKE '%" . $data ['actividad'] . "%' ";
	if (isset ( $data ['productos'] ) && $data ['productos'] != "")
		$add_busqueda .= " AND contacto.con_pro LIKE '%" . $data ['productos'] . "%' ";

	if (isset ( $data ['persona_contacto'] ) && $data ['persona_contacto'] != "")
	{	
		$add_busqueda .= " 
			AND (
			CONCAT(contacto_persona.cpe_nom,' ',validarTexto(contacto_persona.cpe_app),' ',validarTexto(contacto_persona.cpe_apm)) LIKE '%".$data ['persona_contacto']."%'
			)
			 ";
		$con_personacontacto=1;
	}
	
	
	if (isset ( $data ['con_fin'] ) && $data ['con_fin'] != "")
		$add_busqueda .= " AND contacto.con_fin= " . $data ['con_fin'];
	
	if (isset ( $data ['con_cof'] ) && $data ['con_cof'] != "")
		$add_busqueda .= " AND contacto.con_cof= " . $data ['con_cof'];
	
	if (isset ( $data ['con_ofe'] ) && $data ['con_ofe'] != "")
		$add_busqueda .= " AND contacto.con_ofe= " . $data ['con_ofe'];
	
	if (isset ( $data ['con_dem'] ) && $data ['con_dem'] != "")
		$add_busqueda .= " AND contacto.con_dem= " . $data ['con_dem'];
	
	if (isset ( $data ['con_otr'] ) && $data ['con_otr'] != "")
		$add_busqueda .= " AND contacto.con_otr= " . $data ['con_otr'];
	
	if (isset ( $data ['con_soc'] ) && $data ['con_soc'] != "")
		$add_busqueda .= " AND contacto.con_soc= " . $data ['con_soc'];
	
	if (isset ( $data ['con_fun'] ) && $data ['con_fun'] != "")
		$add_busqueda .= " AND contacto.con_fun= " . $data ['con_fun'];
	
	if (isset ( $data ['con_agr'] ) && $data ['con_agr'] != "")
		$add_busqueda .= " AND contacto.con_agr= " . $data ['con_agr'];
	
	if (isset ( $data ['con_pri'] ) && $data ['con_pri'] != "")
		$add_busqueda .= " AND contacto.con_pri= " . $data ['con_pri'];
		
	
	//$add_busqueda = cambiarComillasContacto ( TRUE, $add_busqueda );
	
	$add_busqueda=encode64Level($add_busqueda,2);
	//$objResponse->alert($add_busqueda);
	$objResponse->call ( "xajax_cargar_edit_contactos('" . $add_busqueda . "',$con_categoria,-1,$con_area,$con_subarea,$con_personacontacto)" );
	
	return $objResponse;
}
$xajax->registerFunction ( "ocultarBusquedaContactos" );

function ocultarBusquedaContactos() {
	$objResponse = new xajaxResponse ( );
	
	if (! isset ( $_SESSION ['ocultarBusquedaContact'] )) {
		$_SESSION ['ocultarBusquedaContact'] = 'viendo';
		$objResponse->call ( "xajax_contacto_busqueda_inputs()" );
	} else {
		if ($_SESSION ['ocultarBusquedaContact'] == 'viendo') {
			$_SESSION ['ocultarBusquedaContact'] = 'oculto';
			$objResponse->clear ( "divBusquedaContactos", "innerHTML" );
		} else {
			$_SESSION ['ocultarBusquedaContact'] = 'viendo';
			$objResponse->call ( "xajax_contacto_busqueda_inputs()" );
		}
	}
	//$objResponse->alert($_SESSION['ocultarBusquedaContact']);
	return $objResponse;
}
/*************************************************/
function cambiarComillasContacto($val, $texto) {
	if ($val) {
		$texto = ereg_replace ( "'", "_._", $texto );
	
	} else {
		$texto = ereg_replace ( "_._", "'", $texto );
	}
	return $texto;
}

/****************************************************/

$xajax->registerFunction ( "cargar_edit_contactos" );

function cargar_edit_contactos($add_consulta, $con_categoria, $page = -1 ,$con_area=NULL,$con_subarea=NULL,$con_perscontacto=NULL) {
	
	if ($add_consulta != "")
	{
		$add_consulta=decode64Level($add_consulta,2);
		$add_consulta=htmlentities(utf8_decode($add_consulta));		
	}
	$objResponse = new xajaxResponse ( );
	$dbx = new MySql ( );
	
	if($page<1)
		$page=1;

	$dbx = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	$dbx->page=$page;
	$dbx->page_size = 10;
	$my_return = "";
	
	/********************BUSQUEDA CONTACTO	*************************************************/
	
	$my_return .= "<fieldset class=\"field_view\">";
	
	$my_return .= "<input type='button' value='Busqueda Avanzada(Ocultar/Mostrar)' onClick='xajax_ocultarBusquedaContactos()'/>";
	
	$my_return .= "<br/>";
	
	$my_return .= "<div id='divBusquedaContactos'>				
				</div>";
	
	$my_return .= "</fieldset><br/>";
	
	/*********************************************************************/
	
	$my_return .= "<form name=\"frm_exportacion\" id=\"frm_exportacion\" onSubmit=\"return false;\">";
	
	

	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th align='left' width='100%'>CONTACTOS INSTITUCIONALES</th>";
	
	if (check_access_opc ( 33 ) == TRUE) {
		
		$my_return .= "<td align='right'><input onClick=\"xajax_editar_contacto_ver2(-1);\" align='right' class='my_button' type='button' value='Agregar Contacto(+)' /></td>";
	
	}
	
	if (check_access_opc ( 35 ) == TRUE) {
		
		$my_return .= "<td align='right'><input onClick=\"my_submit('conf_exportar_contactos','frm_exportacion');\" align='right' class='my_button' type='button' value='Exportar Contactos' /></td>";
	}
	
	if (check_access_opc ( 35 ) == TRUE) {
		
		$my_return .= "<td align='right'><input onClick=\"xajax_conf_importar_contactos();\" align='right' class='my_button' type='button' value='Importar Contactos' /></td>";
	}
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th width='35px'>N&deg;</th>\n";
	$my_return .= "<th>Nombre</th>";
	$my_return .= "<th>Sigla</th>";
	$my_return .= "<th>NIT</th>";
	$my_return .= "<th>Dirección</th>";
	$my_return .= "<th>Teléfono 1</th>";
	$my_return .= "<th>Celular</th>";
	$my_return .= "<th>Fax</th>";
	$my_return .= "<th>Mail 1</th>";
	$my_return .= "<th>Pagina WEB</th>";
	$my_return .= "<th>Observación</th>";
	
	if (check_access_opc ( 35 ) == TRUE) {
		$my_return .= "<th width='50px' style='font-size:9px'>Exportar</th>";
	}
	
	$my_return .= "<th width='50px' style='font-size:9px'>Info</th>";
	
	if (check_access_opc ( 33 ) == TRUE) {
		$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
	}
	if (check_access_opc ( 34 ) == TRUE) {
		$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
	}
	$my_return .= "</tr>";
	
	if ($page == 1)
		$n = 1;
	else
		$n = ((($dbx->page - 1) * $dbx->page_size) + 1);
	
		

		
	$consulta = "SELECT contacto.* ";
	
	
	$consulta .=" FROM contacto ";
	
	if (isset ( $con_categoria ) && $con_categoria=="1")
		$consulta.=" ,contact_categorie,contacto_categoria ";

	if (isset ( $con_area )&& $con_area=="1")
		$consulta.=" ,contact_area_subarea,contacto_area ";
		
	if (isset ( $con_subarea )&& $con_subarea=="1" && $con_area=="0")
		$consulta.=" ,contact_area_subarea,contacto_subarea ";
		
	if (isset ( $con_subarea )&& $con_subarea=="1" && $con_area=="1")
		$consulta.=" ,contacto_subarea ";
		
		
	if(isset($con_perscontacto) && $con_perscontacto=="1")
		$consulta.=" ,contacto_persona,contactopersona_contacto ";
		
	$consulta .=" WHERE contacto.con_cod=contacto.con_cod ";
	
	if (isset ( $con_categoria )&& $con_categoria=="1")
		$consulta.=" AND contact_categorie.`cc1_con_cod`=contacto.`con_cod`  AND contact_categorie.`cc1_cca_cod`=contacto_categoria.`cca_cod` ";
		
	if (isset ( $con_area )&& $con_area=="1")
		$consulta.=" AND contact_area_subarea.`cas_con_cod`=contacto.`con_cod`  AND contact_area_subarea.`cas_car_cod`=contacto_area.`car_cod` ";
		
	if (isset ( $con_subarea )&& $con_subarea=="1")
		$consulta.=" AND contact_area_subarea.`cas_con_cod`=contacto.`con_cod`  AND contact_area_subarea.`cas_csa_cod`=contacto_subarea.`csa_cod` ";
	
	if(isset($con_perscontacto) && $con_perscontacto=="1")
		$consulta.=" AND contactopersona_contacto.cpc_con_cod=contacto.con_cod AND contactopersona_contacto.cpc_cpe_cod=contacto_persona.cpe_cod ";
		
	$consulta .=" $add_consulta ";
	$consulta .="GROUP BY contacto.con_nom  ORDER BY contacto.con_nom ";	
	
	//$objResponse->alert($consulta);
	if ($dbx->query ( $consulta )) {
		
		//cargamos la planificacion del financiamiento
		while ( $dbx->get () ) {
			$con_cod = $dbx->field ( 'con_cod' );
			$con_nom = $dbx->field ( 'con_nom' );
			$con_sig = $dbx->field ( 'con_sig' );
			$con_nit = $dbx->field ( 'con_nit' );
			$con_dir = $dbx->field ( 'con_dir' );
			$con_te1 = $dbx->field ( 'con_te1' );
			$con_te2 = $dbx->field ( 'con_te2' );
			$con_cel = $dbx->field ( 'con_cel' );
			$con_fax = $dbx->field ( 'con_fax' );
			$con_ma1 = $dbx->field ( 'con_ma1' );
			$con_ma2 = $dbx->field ( 'con_ma2' );
			$con_www = $dbx->field ( 'con_www' );
			$con_obs = $dbx->field ( 'con_obs' );
			if (isset ( $con_categoria ) && $con_categoria)
				$cca_nom = $dbx->field ( 'cca_nom' );
			
			if (check_access_opc ( 36 ) == TRUE) {
				$my_return .= "<tr onMouseOver=\"mOver(this);\" onMouseOut=\"mOut(this);\" onClick=\"mOverSelect(this);xajax_mostrar_personacontacto($con_cod);\">";
			} else {
				$my_return .= "<tr onMouseOver=\"mOver(this);\" onMouseOut=\"mOut(this);\" onClick=\"mOverSelect(this);\">";
			}
			$my_return .= "<td>" . getNBSP ( $n ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $con_nom ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $con_sig ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $con_nit ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $con_dir ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $con_te1 ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $con_cel ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $con_fax ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $con_ma1 ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $con_www ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $con_obs ) . "</td>";
			
			if (check_access_opc ( 35 ) == TRUE) 

			{
				
				$link_modificar = "<input name='con_cod_exp$n' type='checkbox' value='$con_cod' />";
				
				$my_return .= "<td class='tdCenter'>$link_modificar</td>";
			
			}
			
			$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Información de " . $con_nom ) . "\" onclick='mostrarContactosPDF($con_cod,". $_SESSION ["usuario"] ["usu_cod"].");'><img src='images/seg_opciones.gif' border='0' height='20'  /></span>";
			
			$my_return .= "<td class='tdCenter'>$link_modificar</td>";
			
			if (check_access_opc ( 33 ) == TRUE) 

			{
				
				$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar Contacto: " . $con_nom ) . "\" onclick='xajax_editar_contacto_ver2($n,$con_cod);'><img src='images/editar.gif' border='0' /></span>";
				
				$my_return .= "<td class='tdCenter'>$link_modificar</td>";
			
			}
			
			if (check_access_opc ( 34 ) == TRUE) 

			{
				
				$link_eliminars = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar Contacto: " . $con_nom ) . "\" onclick='xajax_conf_eliminar_contacto_ver2(\"$con_nom\",$con_cod);'><img src='images/eliminar.gif' border='0' /></span>";
				
				$my_return .= "<td class='tdCenter'>$link_eliminars</td>";
			
			}
			
			$my_return .= "</tr>";
			
			$n ++;
		
		}
	
	} else {
		
		$my_return .= "<tr><td>No se encontraron registros de contactos</td></tr>";
	
	}
	$my_return .= "</table>";
	
	$my_return .= "</form>";
	
	/****************PAGINADOR*******************/
	
	$add_consulta=encode64Level($add_consulta,2);

	if($add_consulta!="")
		$add_consulta = cambiarComillasContacto ( TRUE, $add_consulta );
	
	$_SESSION ["contacto_page"] = $dbx->page;
	
	$my_paginate = "<span class=\"txt_link\">";
	
	$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
	
	$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
																																			//cargar_edit_contactos($add_consulta, $con_categoria, $page = -1 ,$con_area,$con_subarea)
	
	if ($_SESSION ["contacto_page"] > 1)
		$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["contacto_page"] - 1) ) . "\" href='#' onclick=\"xajax_cargar_edit_contactos('$add_consulta','$con_categoria'," . ($_SESSION ["contacto_page"] - 1) . ")\"><span style='font-size:16px'>&laquo;</span></a> ";
	
	$my_paginate .= "P&aacute;gina " . $_SESSION ["contacto_page"] . " de " . $dbx->num_pages;
	
	if ($_SESSION ["contacto_page"] < $dbx->num_pages)
		$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["contacto_page"] + 1) ) . "\" href='#' onclick=\"xajax_cargar_edit_contactos('$add_consulta','$con_categoria'," . ($_SESSION ["contacto_page"] + 1) . ")\"><span style='font-size:16px'>&raquo;</span></a>";
	
	$my_paginate .= "</span>";
	$my_return .= $my_paginate;
	/************************************************/
	
	$my_return .= "</br>";
	
	$my_return .= "</br>";
	
	$objResponse->clear ( "divPersonasContacto", "innerHTML" );
	
	$objResponse->assign ( "divContactos", "innerHTML", $my_return );
	
	if ($_SESSION ['ocultarBusquedaContact'] == 'viendo')
		$objResponse->call ( "xajax_contacto_busqueda_inputs()" );
	
	return $objResponse;

}

/**********************************AGREGAR AREA********************************************/
$xajax->registerFunction ( "agregar_area_contacto" );

function agregar_area_contacto($con_cod, $cas_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	/*if($dbx->get("SELECT pbt_bti_cod FROM proyecto_beneficio_tipo WHERE pbt_cod=$pbt_cod")&& $pbt_cod!=0)
		
			$bti_cod=$dbx->field('pbt_bti_cod');*/
	
	$my_return = "";
	
	$my_return .= "<form name=\"frm_agregar_area_contacto\" id=\"frm_agregar_area_contacto\" onSubmit=\"return false;\">";
	
	$my_return .= "<input name='cas_con_cod' type='hidden' value='" . $con_cod . "'>";
	if (isset ( $cas_cod ))
		$my_return .= "<input name='cas_cod' type='hidden' value='" . $cas_cod . "'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2'>AGREGAR AREA DEL CONTACTO</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2' align='right'>";
	
	$my_return .= "<a href='#' onClick=\"my_submit('save_area_contacto','frm_agregar_area_contacto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
	$my_return .= "</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Areas:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	if ($dbx->get ( "SELECT casa.`cas_car_cod`,casa.`cas_csa_cod`  FROM `contact_area_subarea` casa
					WHERE casa.`cas_cod`=$cas_cod" )) {
		$cas_car_cod = $dbx->field ( 'cas_car_cod' );
		$cas_csa_cod = $dbx->field ( 'cas_csa_cod' );
	}
	
	$existe_ = FALSE;
	
	if ($dbx->query ( "SELECT ca.car_cod,ca.car_nom FROM contacto_area ca" )) {
		$my_return .= "\n<select title='box' name='cas_car_cod' onChange=\"javascript:xajax_load_subarea_contacto(this.value);\">\n";
		
		$my_return .= "<option selected='selected' value='-1'>Seleccione</option>";
		
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $cas_car_cod ) && $cas_car_cod == $dbx->field ( 'car_cod' )) {
				$selected = "selected='selected'";
				$existe_ = TRUE;
			
			}
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'car_cod' ) . "'>" . $dbx->field ( 'car_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else
		$my_return .= "No existen registros areas de contacto.";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Sub Areas:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<div id=\"divsubarea_contacto\"></div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "</form>";
	if ($existe_ && isset ( $cas_csa_cod ))
		
		$objResponse->call ( "xajax_load_subarea_contacto($cas_car_cod,$cas_csa_cod)" );
	
	//$objResponse->assign ( "box", "innerHTML", $my_return );
	
	//$objResponse->call ( "sm('box',750,300)" );
	getDialogShowGRALComun($objResponse,"box",$my_return,"AGREGAR AREA DE CONTACTO",600);
	
	return $objResponse;

}
/********************************CARGAR SUB AREAS DE CONTACTOS******************************************************/
$xajax->registerFunction ( "load_subarea_contacto" );

function load_subarea_contacto($car_cod, $csa_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$my_return = "";
	
	if (isset ( $car_cod )) {
		if ($car_cod != "-1") {
			$my_query = "SELECT csa.`csa_cod`,csa.`csa_nom`,csa.`csa_des` FROM contacto_subarea csa
					WHERE csa.`csa_car_cod`=$car_cod";
			
			if ($dbx->query ( $my_query )) {
				$my_return .= "\n<select title='box' name='cas_csa_cod'>\n";
				
				$my_return .= "<option selected='selected' value='-1'>Seleccione</option>";
				
				while ( $dbx->get () ) {
					$selected = "";
					
					$csa_nom = $dbx->field ( "csa_nom" );
					$csa_des = $dbx->field ( "csa_des" );
					
					if (isset ( $csa_cod ) && $csa_cod == $dbx->field ( 'csa_cod' )) {
						$selected = "selected='selected'";
						$existe_ = TRUE;
					
					}
					
					$my_return .= "<option $selected value='" . $dbx->field ( 'csa_cod' ) . "'>" . $dbx->field ( 'csa_nom' ) . "</option>";
				}
				
				$my_return .= "</select>\n";
			
			} else
				$my_return .= "No existen registros de subarea areas para el contacto.";
		
		}
	
	} else
		$my_return .= "El codigo del AREA seleccionado es invalido.";
	
	$my_return = char_normalize ( $my_return );
	
	$objResponse->assign ( "divsubarea_contacto", "innerHTML", utf8_encode ( $my_return ) );
	
	return $objResponse;

}
/*********************************************************************************************/
/**********************************AGREGAR SUB CATEGORIA********************************************/
$xajax->registerFunction ( "agregar_subcategoria" );

function agregar_subcategoria($con_cod, $cca_cod, $cca_nom, $cs1_cod, $csc_cod) 

{
	
	$objResponse = new xajaxResponse ( );
	
	if ($cca_cod != - 999) {
		$dbx = new MySql ( );
		
		$my_return = "";
		
		$dbz = new MySQL ( );
		
		if (isset ( $cca_cod )) {
			
			$my_return .= "<form name=\"frm_agregar_sub_categoria\" id=\"frm_agregar_sub_categoria\" onSubmit=\"return false;\">";
			
			$my_return .= "<input name='cs1_con_cod' type='hidden' value='" . $con_cod . "'>";
			
			if (isset ( $cs1_cod ))
				$my_return .= "<input name='cs1_cod' type='hidden' value='" . $cs1_cod . "'>";
			
			$my_return .= "<table width='100%' border='1' class='table_box'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2'>AGREGAR SUB CATEGORIA</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2' align='right'>";
			
			$my_return .= "<a href='#' onClick=\"my_submit('save_subcategoria','frm_agregar_sub_categoria');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
			
			$my_return .= "&nbsp;&nbsp;";
			
			$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
			
			$my_return .= "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='left'><strong>Categoria:</strong></td>";
			
			$my_return .= "<td align='left'>$cca_nom</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='left'><strong>Sub Categoria:</strong></td>";
			
			$my_return .= "<td align='left'>";
			
			if ($dbx->query ( "SELECT csc.csc_cod,csc.csc_nom FROM contacto_subcategoria csc WHERE csc.csc_cca_cod=$cca_cod" )) {
				$my_return .= "\n<select title='box' name='cs1_csc_cod' >\n";
				
				$my_return .= "<option selected='selected' value=''>Seleccione</option>";
				
				while ( $dbx->get () ) {
					$selected = "";
					
					if (isset ( $csc_cod ) && $csc_cod == $dbx->field ( 'csc_cod' )) {
						$selected = "selected='selected'";
						$existe_ = TRUE;
					
					}
					
					$my_return .= "<option $selected value='" . $dbx->field ( 'csc_cod' ) . "'>" . $dbx->field ( 'csc_nom' ) . "</option>";
				}
				
				$my_return .= "</select>\n";
			
			} else
				$my_return .= "No existen registros de sub categorias para $cca_nom.";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "</table>";
			
			$my_return .= "</form>";
			if ($existe_ && isset ( $cas_csa_cod ))
				
				$objResponse->call ( "xajax_load_subarea_contacto($cas_car_cod,$cas_csa_cod)" );
			
			//$objResponse->assign ( "box", "innerHTML", $my_return );
			
			//$objResponse->call ( "sm('box',450,300)" );
			getDialogShowGRALComun($objResponse,"box",$my_return,"AGREGAR SUB CATEGORIA",600);
		
		} else
			$objResponse->alert ( "No tiene asignado ninguna Categoria al contacto." );
	} else
		$objResponse->alert ( "El contacto no tiene selecionado una Categoria de Contacto." );
	
	return $objResponse;

}
/***************************************************************/

$xajax->registerFunction ( "save_area_contacto" );

function save_area_contacto($data) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$msg_error = "";
	
	if (isset ( $data ['cas_con_cod'] ) && isset ( $data ['cas_car_cod'] ) && isset ( $data ['cas_csa_cod'] )) {
		
		if ($data ['cas_car_cod'] == "-1") {
			unset ( $data ['cas_car_cod'] );
			$msg_error .= "No se selecciono ningun AREA.\n";
		}
		if ($data ['cas_csa_cod'] == "-1") {
			unset ( $data ['cas_csa_cod'] );
			$msg_error .= "No se selecciono ningun SUB-AREA.\n";
		}
		if ($dbx->query ( "SELECT cas_cod FROM contact_area_subarea WHERE 
				cas_con_cod=" . $data ['cas_con_cod'] . "  AND cas_car_cod=" . $data ['cas_car_cod'] . "  
				AND cas_csa_cod=" . $data ['cas_csa_cod'] )) {
			$msg_error .= "No puede ingresar esos datos, por que ya estan registrados.";
		}
	
	} else
		$msg_error .= "Todos los campos son requeridos.";
	
	if ($msg_error != "") {
		$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
		return $objResponse;
	}
	
	//$objResponse->alert("con_cod:".$data['cas_con_cod'] ."     carcod:". $data['cas_car_cod']."   csa_cod:".$data['cas_csa_cod']);
	

	if (isset ( $data ['cas_cod'] ))
		$type = "edit";
	else
		$type = "new";
		//$objResponse->alert("con_cod:".$data['cas_con_cod']. "   tipo:".$type);
	

	switch ($type) 

	{
		
		case "new" :
			
			$dbx->insert ( "contact_area_subarea" );
			
			foreach ( $data as $index => $value ) 

			{
				
				$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->insert ()) 

			{
				$msg_error .= "No se pudo guardar el AREA y SUBAREA seleccionado.";
			} else {
				//Todo en orden
			}
			
			break;
		
		case "edit" :
			
			$cas_cod = $data ["cas_cod"];
			
			unset ( $data ["cas_cod"] );
			
			$dbx->update ( "contact_area_subarea", "cas_cod=" . $cas_cod );
			
			foreach ( $data as $index => $value ) 

			{
				
				$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->update ()) 

			{
				$msg_error .= "No se pudo actualizar el AREA y SUBAREA seleccionado.\n";
			}
			
			break;
	
	}
	
	if ($msg_error == "") 

	{
		
		$objResponse->call ( "hm('box')" );
		
		$objResponse->clear ( "box", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_mostrar_personacontacto(" . $data ['cas_con_cod'] . ")', 1)" );
	
	} 

	else 

	{
		
		$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
	
	}
	
	return $objResponse;
}
/****************************Guardar SubCategoria*********************************************/

$xajax->registerFunction ( "save_subcategoria" );

function save_subcategoria($data) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$msg_error = "";
	
	if (isset ( $data ['cs1_con_cod'] ) && isset ( $data ['cs1_csc_cod'] )) {
		
		if ($data ['cs1_csc_cod'] == "") {
			unset ( $data ['cs1_csc_cod'] );
			$msg_error .= "No se selecciono ninguna Sub Categoria.\n";
		}
		if ($dbx->query ( "SELECT cs1_cod FROM contact_subcategorie WHERE 
				cs1_con_cod=" . $data ['cs1_con_cod'] . "  AND cs1_csc_cod=" . $data ['cs1_csc_cod'] )) {
			$msg_error .= "No puede ingresar esos datos, por que ya estan registrados.";
		}
	
	} else
		$msg_error .= "Todos los campos son requeridos.";
	
	if ($msg_error != "") {
		$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
		return $objResponse;
	}
	
	//$objResponse->alert("con_cod:".$data['cas_con_cod'] ."     carcod:". $data['cas_car_cod']."   csa_cod:".$data['cas_csa_cod']);
	

	if (isset ( $data ['cs1_cod'] ))
		$type = "edit";
	else
		$type = "new";
		//$objResponse->alert("con_cod:".$data['cas_con_cod']. "   tipo:".$type);
	

	switch ($type) 

	{
		
		case "new" :
			
			$dbx->insert ( "contact_subcategorie" );
			
			foreach ( $data as $index => $value ) 

			{
				
				$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->insert ()) 

			{
				$msg_error .= "No se pudo guardar la Sub Categoria seleccionado.";
			} else {
				//Todo en orden
			}
			
			break;
		
		case "edit" :
			
			$cs1_cod = $data ["cs1_cod"];
			
			unset ( $data ["cs1_cod"] );
			
			$dbx->update ( "contact_subcategorie", "cs1_cod=" . $cs1_cod );
			
			foreach ( $data as $index => $value ) 

			{
				
				$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->update ()) 

			{
				$msg_error .= "No se pudo actualizar la sub categoria seleccionado.\n";
			}
			
			break;
	
	}
	
	if ($msg_error == "") 

	{
		
		$objResponse->call ( "hm('box')" );
		
		$objResponse->clear ( "box", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_mostrar_personacontacto(" . $data ['cs1_con_cod'] . ")', 1)" );
	
	} 

	else 

	{
		
		$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
	
	}
	
	return $objResponse;
}
/*******************************EDITAR CONTACTO*********************************/
$xajax->registerFunction ( "editar_contacto_ver2" );

function editar_contacto_ver2($n, $con_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	//puede editar o insertar =)
	

	if ($dbx->get ( "SELECT * FROM contacto WHERE con_cod=$con_cod" )) {
		
		$titulo = "EDITAR CONTACTO Nro $n(" . $dbx->field ( 'con_nom' ) . ")";
		
		foreach ( $dbx->fields as $index => $value ) 

		{
			
			if (! is_integer ( $index )) 

			{
				eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
			
			}
		
		}
	
	} else {
		
		$titulo = "NUEVO CONTACTO";
	
	}
	
	$my_return = "";
	
	$my_return .= "<form name=\"frm_contacto\" id=\"frm_contacto\" onSubmit=\"return false;\">";
	
	if (isset ( $con_cod ))
		$my_return .= "<input name='con_cod' type='hidden' value='" . $con_cod . "'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2'>$titulo</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan=	'2' align='right'>";
	
	$my_return .= "<a href='#' onClick=\"my_submit('save_contacto_ver2','frm_contacto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
	$my_return .= "</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Nombre:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='con_nom' type='text'  style='width:100%;' value='" . $con_nom . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Sigla:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='con_sig' type='text'  style='width:100%;' value='" . $con_sig . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>NIT:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='con_nit' type='text'  style='width:100%;' value='" . $con_nit . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Dirección:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='con_dir' type='text'  style='width:100%;' value='" . $con_dir . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Teléfono 1:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='con_te1' type='text'  style='width:100%;' value='" . $con_te1 . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Teléfono 2:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='con_te2' type='text'  style='width:100%;' value='" . $con_te2 . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Celular:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='con_cel' type='text'  style='width:100%;' value='" . $con_cel . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Fax:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='con_fax' type='text'  style='width:100%;' value='" . $con_fax . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>E-Mail 1:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='con_ma1' type='text'  style='width:100%;' value='" . $con_ma1 . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>E-Mail 2:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='con_ma2' type='text'  style='width:100%;' value='" . $con_ma2 . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Página WEB:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='con_www' type='text'  style='width:100%;' value='" . $con_www . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Categoria de Contacto:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	if ($dbx->get ( "SELECT cca.`cca_cod`,cca.`cca_nom` FROM `contact_categorie` cce,contacto_categoria cca
							WHERE cce.`cc1_con_cod`=$con_cod AND cce.`cc1_cca_cod`=cca.`cca_cod`" )) {
		$cc1_con_cod = $dbx->field ( "cca_cod" );
	}
	
	if ($dbx->query ( "SELECT cca.`cca_cod`,cca.`cca_nom` FROM contacto_categoria cca ORDER BY cca.`cca_nom`" )) {
		$my_return .= "\n<select title='box' name='cca_cod' >\n";
		
		$my_return .= "<option value='-1' selected='selected'>Seleccione</option>";
		
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $cc1_con_cod ) && intval ( $cc1_con_cod ) == $dbx->field ( 'cca_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'cca_cod' ) . "'>" . $dbx->field ( 'cca_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else
		$my_return .= "Sin resultados";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	

	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Pais:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	if ($dbx->query ( "SELECT pai_cod,pai_nom FROM pais" )) {
		$my_return .= "\n<select title='box' name='con_pai_cod' onChange=\"javascript:xajax_load_departamento_proy_con(this.value,'$con_dep_cod','$con_prv_cod','$con_mun_cod');\">\n";
		
		$my_return .= "<option value='-1' selected='selected'>Seleccione</option>";
		
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $con_pai_cod ) && intval ( $con_pai_cod ) == $dbx->field ( 'pai_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'pai_cod' ) . "'>" . $dbx->field ( 'pai_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else
		$my_return .= "Sin resultados";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	/*
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Departamento:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	if ($dbx->query ( "SELECT dep_cod,dep_nom FROM departamento" )) {
		$my_return .= "\n<select title='box' name='con_dep_cod' onChange=\"javascript:xajax_load_provincia_proy_con(this.value,'$con_prv_cod','$con_mun_cod');\">\n";
		
		$my_return .= "<option value='-1' selected='selected'>Seleccione</option>";
		
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $con_dep_cod ) && intval ( $con_dep_cod ) == $dbx->field ( 'dep_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'dep_cod' ) . "'>" . $dbx->field ( 'dep_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else
		$my_return .= "Sin resultados";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	*/
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Departamento:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<div id=\"divdepartamento_proy\"></div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Provincia:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<div id=\"divprovincia_proy\"></div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Municipio:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<div id=\"divmunicipio_proy\"></div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Es Financiador:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	$my_return .= "\n<select name='con_fin' title='box' style='width:100px;'>\n";
	
	foreach ( $m_si_no as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $con_fin ) && intval ( $con_fin ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Es CoFinanciador:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	$my_return .= "\n<select name='con_cof' title='box' style='width:100px;'>\n";
	
	foreach ( $m_si_no as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $con_cof ) && intval ( $con_cof ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Es Oferente/Ejecutor:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	$my_return .= "\n<select name='con_ofe' title='box' style='width:100px;'>\n";
	
	foreach ( $m_si_no as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $con_ofe ) && intval ( $con_ofe ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Es Demandante/Asociación:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	$my_return .= "\n<select name='con_dem' title='box' style='width:100px;'>\n";
	
	foreach ( $m_si_no as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $con_dem ) && intval ( $con_dem ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Es Otro Contacto:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	$my_return .= "\n<select name='con_otr' title='box' style='width:100px;'>\n";
	
	foreach ( $m_si_no as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $con_otr ) && intval ( $con_otr ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Es Socio:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	$my_return .= "\n<select name='con_soc' title='box' style='width:100px;'>\n";
	
	foreach ( $m_si_no as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $con_soc ) && intval ( $con_soc ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Es Mienbro:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	$my_return .= "\n<select name='con_fun' title='box' style='width:100px;'>\n";
	
	foreach ( $m_si_no as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $con_fun ) && intval ( $con_fun ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Agro Relacionado:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	$my_return .= "\n<select name='con_agr' title='box' style='width:100px;'>\n";
	
	foreach ( $m_si_no as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $con_agr ) && intval ( $con_agr ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Oficina Principal:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	$my_return .= "\n<select name='con_pri' title='box' style='width:100px;'>\n";
	
	foreach ( $m_si_no as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $con_pri ) && intval ( $con_pri ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Actividades:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<textarea name='con_act' rows=\"2\"  cols=\"50\" type='text'  style='width:100%;' >$con_act</textarea>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Productos:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<textarea name='con_pro' rows=\"2\"  cols=\"50\" type='text'  style='width:100%;' >$con_pro</textarea>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Área geográfica:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<textarea name='con_geo' rows=\"2\"  cols=\"50\" type='text'  style='width:100%;' >$con_geo</textarea>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Observaciones:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<textarea name='con_obs' rows=\"2\"  cols=\"50\" type='text'  style='width:100%;' >$con_obs</textarea>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	if (isset ( $con_dep_cod ))
		$objResponse->call ( "xajax_load_departamento_proy_con('$con_pai_cod','$con_dep_cod','$con_prv_cod','$con_mun_cod')" );
	if (isset ( $con_prv_cod ))
		$objResponse->call ( "xajax_load_provincia_proy_con('$con_dep_cod','$con_prv_cod','$con_mun_cod')" );
	if (isset ( $con_mun_cod ))
		$objResponse->call ( "xajax_load_municipio_proy_con('$con_prv_cod','$con_prv_cod','$con_mun_cod')" );
	
	$my_return .= "</table>";
	
	//$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	//$objResponse->call ( "sm('mbox',550,840)" );
	getDialogShowGRALComun($objResponse,"box",$my_return,$titulo,600);
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Area geografica:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<textarea name='con_geo' rows=\"2\"  cols=\"50\" type='text'  style='width:100%;' >$con_geo</textarea>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	return $objResponse;

}

$xajax->registerFunction ( "editar_contactopersona" );

function editar_contactopersona($con_cod, $cpe_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	//puede editar o insertar =)
	

	if ($dbx->get ( "SELECT cp.*,cpc.`cpc_pco`,cpc.`cpc_baj` FROM contacto_persona cp,contactopersona_contacto cpc
					WHERE cp.`cpe_cod`= $cpe_cod AND cpc.`cpc_cpe_cod`=cp.`cpe_cod` AND cpc.`cpc_con_cod`=$con_cod" )) {
		
		$titulo = "EDITAR PERSONA " . getNBSP ( $dbx->field ( 'cpe_nom' ) ) . " " . getNBSP ( $dbx->field ( 'cpe_app' ) ) . " " . getNBSP ( $dbx->field ( 'cpe_apm' ) );
		
		foreach ( $dbx->fields as $index => $value ) 

		{
			
			if (! is_integer ( $index )) 

			{
				eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
			
			}
		
		}
	
	} else {
		
		$titulo = "NUEVA PERSONA";
	
	}
	
	$my_return = "";
	
	$my_return .= "<form name=\"frm_contactopersona\" id=\"frm_contactopersona\" onSubmit=\"return false;\">";
	
	if (!isset ( $cpe_cod ))
		$cpe_cod="";
	
	$my_return .= "<input name='cpe_cod' id='cpe_cod' type='hidden' value='" . $cpe_cod . "'>";
	
	$my_return .= "<input name='relacionar' id='relacionar' type='hidden' value='0'>";
	
	
	if (isset ( $con_cod ))
		$my_return .= "<input name='con_cod' id='con_cod' type='hidden' value='" . $con_cod . "'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2'>$titulo</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan=	'2' align='right'>";
	
	$my_return .= "<a href='#' onClick=\"my_submit('save_contactopersona','frm_contactopersona');\" ><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<span class='my_href' onclick=\"hm('box')\" ><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
	$my_return .= "</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>CI:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_ci' id='cpe_ci' type='text'  style='width:100%;' value='" . $cpe_ci . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Nombre:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_nom' id='cpe_nom' type='text'  style='width:100%;' value='" . $cpe_nom . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Apellido Paterno:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_app' id='cpe_app' type='text'  style='width:100%;' value='" . $cpe_app . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Apellido Materno:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_apm' id='cpe_apm' type='text'  style='width:100%;' value='" . $cpe_apm . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Sexo:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "Mujer", "1" => "Hombre" );
	$my_return .= "\n<select name='cpe_sex' id='cpe_sex' title='box' style='width:100px;'>\n";
	
	foreach ( $m_si_no as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $cpe_sex ) && intval ( $cpe_sex ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	if (isset ( $cpe_fec ) && $cpe_fec != "") {
		
		$valoresPrimera = explode ( "-", $cpe_fec );
		
		$fip_year = $valoresPrimera [0];
		
		$fip_month = $valoresPrimera [1];
		
		$fip_day = $valoresPrimera [2];
	
	} else {
		
		if ($titulo == "NUEVA PERSONA") {
			$fip_year = date ( "Y" );
			
			$fip_month = date ( "m" );
			
			$fip_day = date ( "d" );
		} else {
			$fip_year = '0';
			
			$fip_month = '0';
			
			$fip_day = '0';
		}
	
	}
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Fecha Nacimiento:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<select name=\"fip_day\" id=\"fip_day\" title='box'>";
	
	$my_return .= "<option value=''></option>";
	
	for($i = 1; $i <= 31; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fip_day ) && intval ( $fip_day ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= " - ";
	
	$my_return .= "<select name=\"fip_month\" id=\"fip_month\" title='box'>";
	
	$my_return .= "<option value=''></option>";
	
	for($i = 1; $i <= 12; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fip_month ) && intval ( $fip_month ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= " - ";
	
	$my_return .= "<select name=\"fip_year\" id=\"fip_year\" title='box'>";
	
	$my_return .= "<option value=''></option>";
	
	for($i = date ( "Y" ) - 80; $i <= date ( "Y" ) + 10; $i ++) 

	{
		
		$selected = "";
		
		if (isset ( $fip_year ) && intval ( $fip_year ) == $i) {
			$selected = "selected=\"selected\"";
		}
		
		$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
	
	}
	
	$my_return .= "</select>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	unset ( $fip_year );
	unset ( $fip_month );
	unset ( $fip_day );
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Departamento:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	if ($dbx->query ( "SELECT dep_cod,dep_nom FROM departamento" )) {
		$my_return .= "\n<select title='box' name='cpe_dep_cod' id='cpe_dep_cod' >\n";
		
		$my_return .= "<option value='-1' selected='selected'>Seleccione</option>";
		
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $cpe_dep_cod ) && intval ( $cpe_dep_cod ) == $dbx->field ( 'dep_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'dep_cod' ) . "'>" . $dbx->field ( 'dep_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else
		$my_return .= "Sin resultados";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Direccion:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_dir' id='cpe_dir' type='text'  style='width:100%;' value='" . $cpe_dir . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Celular:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_cel' id='cpe_cel' type='text'  style='width:100%;' value='" . $cpe_cel . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Teléfono 1:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_te1' id='cpe_te1' type='text'  style='width:100%;' value='" . $cpe_te1 . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Teléfono 2:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_te2' id='cpe_te2' type='text'  style='width:100%;' value='" . $cpe_te2 . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Interno:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_int' id='cpe_int' type='text'  style='width:100%;' value='" . $cpe_int . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Fax:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_fax' id='cpe_fax' type='text'  style='width:100%;' value='" . $cpe_fax . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>E-Mail 1:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_mai' id='cpe_mai' type='text'  style='width:100%;' value='" . $cpe_mai . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>E-Mail 2:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_mai2' id='cpe_mai2' type='text'  style='width:100%;' value='" . $cpe_mai2 . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Cargo:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_car' id='cpe_car' type='text'  style='width:100%;' value='" . $cpe_car . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Profesion:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_pro' id='cpe_pro' type='text'  style='width:100%;' value='" . $cpe_pro . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Ocupación:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_ocu' id='cpe_ocu' type='text'  style='width:100%;' value='" . $cpe_ocu . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Fecha de Actualización:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "" . date ( "d/m/Y");
	
	$my_return .= "<input name='cpe_act' id='cpe_act' type='hidden' value='" . date ( "Y-m-d" ) . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Observaciones:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<textarea name='cpe_obs' id='cpe_obs' rows=\"2\"  cols=\"50\" type='text'  style='width:100%;' >$cpe_obs</textarea>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Es la persona de contacto:</strong></td>";

	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	
	$my_return .= "\n<select name='cpc_pco' title='box' style='width:100px;'>\n";
	
	foreach ( $m_si_no as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $cpc_pco ) && intval ( $cpc_pco ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Activo:</strong></td>";

	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	
	$my_return .= "\n<select name='cpc_baj' title='box' style='width:100px;'>\n";
	
	foreach ( $m_si_no as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $cpc_baj ) && intval ( $cpc_baj ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "</form>";
	
	/***********************BUSQUEDA DE CONTACTO*********************************/
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='120px'><strong>Persona a buscar:</strong></td>";

	$my_return .= "<td align='left'>";
	
	
	$my_return .= "<input id='buscarContacto' type='text'  style='width:100%;' value='" . $cpe_pro . "' onKeyUp='return keyBuscarContacto(event);'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right' width='120px' ><strong>Contactos encontrados:</strong></td>";
	$my_return .= "<td>";
	$my_return .= "<div id='div_personas_encontradas'></div>";
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	$my_return .= "<td align='right' width='120px' ><strong>Tambien esta en:</strong></td>";
	$my_return .= "<td>";
	$my_return .= "<div id='div_personas_encontradas_contactos'></div>";
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "</br>";
	/********************************************************/
	
	//$objResponse->assign ( "box", "innerHTML", $my_return );
	
	//$objResponse->call ( "sm('box',400,570)" );
	getDialogShowGRALComun($objResponse,"box",$my_return,$titulo,600);
	
	return $objResponse;

}
$xajax->registerFunction ( "buscar_contacto" );
function buscar_contacto($texto)
{
	$dbx=new MySQL();
	$objResponse = new xajaxResponse ( );
	
	
	$my_return ="";
	
	if($dbx->query("  SELECT c.cpe_cod,c.contacto FROM soloNombreContactos c
					WHERE c.contacto like '%".htmlentities(utf8_decode($texto))."%'   ORDER BY c.contacto ASC")) 
	{
		$my_return .= "\n<select name='encontradas' title='box' style='width:100%;' onChange='xajax_change_datos_contacto(this.value)'>\n";
		
		$my_return .= "<option  value=''></option>";
		while ($dbx->get())
		{
			
			$my_return .= "<option  value='" . $dbx->field("cpe_cod")  . "'>" . $dbx->field("contacto") . "</option>";
		
		}
			
		$my_return .= "</select>\n";
	}
	else $my_return.="Sin coincidencias.";
	//$arrayCampos=array("cpe_cod"=>, "cpe_ci"=>, "cpe_nom"=>, "cpe_app"=>, "cpe_apm"=>, "cpe_sex"=>, "cpe_fec"=>, "cpe_dep_cod"=>, "cpe_dir"=>, "cpe_cel"=>, "cpe_te1"=>, "cpe_te2"=>, "cpe_int"=>, "cpe_fax"=>, "cpe_mai"=>, "cpe_mai2"=>, "cpe_car"=>, "cpe_pro"=>, "cpe_ocu"=>, "cpe_act"=>, "cpe_obs")
	$objResponse->assign ( "div_personas_encontradas", "innerHTML", $my_return );
	return $objResponse;
}
$xajax->registerFunction ( "change_datos_contacto" );
function change_datos_contacto($cpe_cod)
{
	$dbx=new MySQL();
	$objResponse = new xajaxResponse ( );
	$contactos="No existe en otro lugar";
	
	
	if($dbx->query("SELECT c.con_sig,c.con_nom FROM contactopersona_contacto cp,contacto c WHERE cp.cpc_cpe_cod=$cpe_cod AND cp.cpc_con_cod=c.con_cod"))
	{
		$contactos="";
		while ($dbx->get())
		{
			$contactos.="(".$dbx->field("con_sig").")".truncarTexto($dbx->field("con_nom"),70)."<br>";
		}
	}
	
	if($dbx->get("  SELECT c.* FROM contacto_persona c WHERE c.cpe_cod=$cpe_cod")) 
	{
		$objResponse->script(" document.getElementById('relacionar').value='1';");
		
		foreach ( $dbx->fields as $index => $value ) 
		{
			if (! is_integer ( $index ) && $index!="cpe_act") 
			{
				
				$value=html_entity_decode($value);
				$objResponse->script(" document.getElementById('$index').value='$value';");
				
				
				if($index=="cpe_fec")
				{
					if($value!="")
					{
						$fecha = explode ( "-", $value );
						$fei_year = intval($fecha [0]);
						$fei_month = intval($fecha [1]);
						$fei_day = intval($fecha [2]);
						$objResponse->script(" document.getElementById('fip_day').value='$fei_day';");
						$objResponse->script(" document.getElementById('fip_month').value='$fei_month';");
						$objResponse->script(" document.getElementById('fip_year').value='$fei_year';");
					}else
					{
						$objResponse->script(" document.getElementById('fip_day').value='';");
						$objResponse->script(" document.getElementById('fip_month').value='';");
						$objResponse->script(" document.getElementById('fip_year').value='';");
						$objResponse->script(" document.getElementById('fip_year').value='';");
					}
					
				}
			}
		
		}

	}
	$objResponse->assign ( "div_personas_encontradas_contactos", "innerHTML", utf8_encode ( $contactos ) );
	return $objResponse;
}


$xajax->registerFunction ( "mostrar_personacontacto" );

function mostrar_personacontacto($con_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$my_return = "";
	
	$nombre_contacto = $dbx->getval ( "con_nom", "SELECT con_nom FROM contacto WHERE  con_cod=$con_cod" );
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th align='left' width='100%'>PERSONAS CONTACTO - $nombre_contacto</th>";
	
	if (check_access_opc ( 38 ) == TRUE) {
		$my_return .= "<td align='right'><input onClick=\"xajax_editar_contactopersona($con_cod);\" align='right' class='my_button' type='button' value='Agregar Persona de Contacto(+)' /></td>";
	}
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th width='35px'>N&deg;</th>\n";
	$my_return .= "<th>Nombre</th>";
	$my_return .= "<th>Ap.Paterno</th>";
	$my_return .= "<th>Ap.Materno</th>";
	$my_return .= "<th>Direccion</th>";
	$my_return .= "<th>Teléfono 1</th>";
	$my_return .= "<th>Celular</th>";
	$my_return .= "<th>Mail</th>";
	$my_return .= "<th>Cargo</th>";
	$my_return .= "<th>Fecha Actualización</th>";
	$my_return .= "<th>Observaciones</th>";
	
	if (check_access_opc ( 39 ) == TRUE) {
		$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
	}
	if (check_access_opc ( 40 ) == TRUE) {
		$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
	}
	$my_return .= "</tr>";
	
	$n = 1;
	
	$consulta = "SELECT cp.`cpe_cod`,cp.`cpe_nom`,cp.`cpe_app`,cp.`cpe_apm`,cp.`cpe_dir`,
				cp.`cpe_te1`,cp.`cpe_cel`,cp.`cpe_mai`,cp.`cpe_car`,cp.`cpe_act`,cp.`cpe_obs`
				FROM contacto_persona cp, contactopersona_contacto cpc
				WHERE cp.`cpe_cod`=cpc.`cpc_cpe_cod` AND cpc.`cpc_con_cod`=$con_cod ORDER BY cp.`cpe_nom` ASC,cp.`cpe_app` ASC,cp.`cpe_apm` ASC";
	
	if ($dbx->query ( $consulta )) {
		while ( $dbx->get () ) {
			
			$my_return .= "<tr >";
			
			$my_return .= "<td>" . getNBSP ( $n ) . "</td>";
			
			foreach ( $dbx->fields as $index => $value ) {
				
				if (! is_integer ( $index ) && $index != 'cpe_cod') 

				{
					eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
					$my_return .= "<td>" . getNBSP ( $dbx->field ( $index ) ) . "</td>";
				
				}
				if ($index == 'cpe_cod')
					$cpe_cod = $value;
			
			}
			$cpe_nom =str_replace("'", "", $cpe_nom );
			$cpe_app =str_replace("'", "", $cpe_app );
			$cpe_apm =str_replace("'", "", $cpe_apm );
			if (check_access_opc ( 39 ) == TRUE) 

			{
				
				$link_modificar = "<span class='my_href'  onclick='xajax_editar_contactopersona($con_cod,$cpe_cod);'><img src='images/editar.gif' border='0' /></span>";
				
				$my_return .= "<td class='tdCenter'>$link_modificar</td>";
			
			}
			
			if (check_access_opc ( 40 ) == TRUE) 

			{
				
				$link_eliminars = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar Persona: " . $cpe_nom ) . "\" onclick='xajax_conf_eliminar_contactopersona($con_cod,\"$cpe_nom $cpe_app $cpe_apm\",$cpe_cod);'><img src='images/eliminar.gif' border='0' /></span>";
				
				$my_return .= "<td class='tdCenter'>$link_eliminars</td>";
			
			}
			
			$my_return .= "</tr>";
			$n ++;
		}
	
	} else {
		
		$my_return .= "<tr><td>No se encontraron registros de contactos</td></tr>";
	
	}
	
	$my_return .= "</table>";
	
	$my_return .= "</form>";
	
	
	
	
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th align='left' width='100%'>AREAS / SUB-AREAS</th>";
	
	if (check_access_opc ( 42 ) == TRUE) {
		$my_return .= "<td align='right'><input onClick=\"xajax_agregar_area_contacto($con_cod)\" align='right' class='my_button' type='button' value='Agregar AREA y SUB-AREA(+)' /></td>";
	}
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th width='35px'>N&deg;</th>\n";
	$my_return .= "<th>Area</th>";
	$my_return .= "<th>Descripcion Area</th>";
	$my_return .= "<th>Contacto Sub-Area</th>";
	$my_return .= "<th>Descripcion Sub-Area</th>";
	
	if (check_access_opc ( 43 ) == TRUE) {
		$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
	}
	if (check_access_opc ( 44 ) == TRUE) {
		$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
	}
	$my_return .= "</tr>";
	
	$n = 1;
	
	$consulta = "SELECT casa.cas_cod,ca.`car_nom`,ca.`car_des`,csa.`csa_nom`,csa.`csa_des` FROM contacto_area ca,contacto_subarea csa,
			`contact_area_subarea` casa
			WHERE casa.`cas_con_cod`=$con_cod AND casa.`cas_car_cod`=ca.`car_cod` AND casa.`cas_csa_cod`=csa.`csa_cod`";
	
	if ($dbx->query ( $consulta )) {
		while ( $dbx->get () ) {
			$cas_cod = $dbx->field ( 'cas_cod' );
			
			$my_return .= "<tr >";
			
			$my_return .= "<td>" . getNBSP ( $n ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $dbx->field ( 'car_nom' ) ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $dbx->field ( 'car_des' ) ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $dbx->field ( 'csa_nom' ) ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $dbx->field ( 'csa_des' ) ) . "</td>";
			
			//$objResponse->alert("dfsdf:$cpe_cod");
			if (check_access_opc ( 43 ) == TRUE) 

			{
				
				$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar fila: $n" ) . "\" onclick='xajax_agregar_area_contacto($con_cod,$cas_cod);'><img src='images/editar.gif' border='0' /></span>";
				
				$my_return .= "<td class='tdCenter'>$link_modificar</td>";
			
			}
			
			if (check_access_opc ( 44 ) == TRUE) 

			{
				
				$link_eliminars = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar fila: $n" ) . "\" onclick='xajax_conf_eliminar_area_contacto($con_cod,$cas_cod);'><img src='images/eliminar.gif' border='0' /></span>";
				
				$my_return .= "<td class='tdCenter'>$link_eliminars</td>";
			
			}
			
			$my_return .= "</tr>";
			$n ++;
		}
	
	} else {
		
		$my_return .= "<tr><td>No se encontraron AREAS ni SUB-AREAS para este contacto</td></tr>";
	
	}
	
	$my_return .= "</table>";
	
	$my_return .= "</br>";
	
	$dbz = new MySQL ( );
	$consulta = "SELECT cc.cca_cod,cc.cca_nom FROM contact_categorie cc1,contacto_categoria cc WHERE cc1.cc1_con_cod=$con_cod AND cc1.cc1_cca_cod=cc.cca_cod";
	
	if ($dbz->get ( $consulta )) {
		$cca_cod = $dbz->field ( 'cca_cod' );
		$cca_nom = $dbz->field ( 'cca_nom' );
	}
	
	$my_return .= "</table>";
	
	$my_return .= "</form>";
	
	$my_return .= "</br>";
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th align='left' width='100%'>SUB CATEGORIAS</th>";
	
	if (check_access_opc ( 42 ) == TRUE) {
		
		if (! isset ( $cca_cod ) || $cca_cod == "") {
			$cca_cod = - 999;
		}
		$my_return .= "<td align='right'><input onClick=\"xajax_agregar_subcategoria($con_cod,$cca_cod,'$cca_nom')\" 
		align='right' class='my_button' type='button' value='Agregar Sub Categoria(+)' /></td>";
	
	}
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th width='35px'>N&deg;</th>\n";
	$my_return .= "<th>Categoria</th>";
	$my_return .= "<th>Sub Categoria</th>";
	$my_return .= "<th>Descripción</th>";
	
	if (check_access_opc ( 43 ) == TRUE) {
		$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
	}
	if (check_access_opc ( 44 ) == TRUE) {
		$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
	}
	$my_return .= "</tr>";
	
	$n = 1;
	
	$consulta = "SELECT csc1.`cs1_cod`,csc.csc_cod,csc.`csc_nom`,csc.`csc_des`
			FROM `contact_subcategorie` csc1, `contacto_subcategoria` csc, contacto c
			WHERE c.con_cod=$con_cod AND csc1.`cs1_con_cod`=c.con_cod AND csc.`csc_cca_cod`=$cca_cod 
			AND csc1.`cs1_csc_cod`=csc.`csc_cod`";
	
	if ($dbx->query ( $consulta )) {
		while ( $dbx->get () ) {
			$cs1_cod = $dbx->field ( 'cs1_cod' );
			$csc_cod = $dbx->field ( 'csc_cod' );
			$csc_nom = $dbx->field ( 'csc_nom' );
			$csc_des = $dbx->field ( 'csc_des' );
			
			$my_return .= "<tr >";
			
			$my_return .= "<td>" . getNBSP ( $n ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $cca_nom ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $csc_nom ) . "</td>";
			
			$my_return .= "<td>" . getNBSP ( $csc_des ) . "</td>";
			
			//$objResponse->alert("dfsdf:$cpe_cod");
			if (check_access_opc ( 43 ) == TRUE) 

			{
				if (! isset ( $cca_cod ) || $cca_cod == "") {
					$cca_cod = - 999;
				}
				
				$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar Sub categoria $csc_nom" ) . "\" onclick='xajax_agregar_subcategoria($con_cod,$cca_cod,\"$cca_nom\",$cs1_cod,$csc_cod);'><img src='images/editar.gif' border='0' /></span>";
				
				$my_return .= "<td class='tdCenter'>$link_modificar</td>";
			
			}
			
			if (check_access_opc ( 44 ) == TRUE) 

			{
				
				$link_eliminars = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar Sub Categoria $csc_nom" ) . "\" onclick='xajax_conf_eliminar_subcategoria($con_cod,$cs1_cod);'><img src='images/eliminar.gif' border='0' /></span>";
				
				$my_return .= "<td class='tdCenter'>$link_eliminars</td>";
			
			}
			
			$my_return .= "</tr>";
			$n ++;
		}
	
	} else {
		
		$my_return .= "<tr><td>No se encontraron Sub Categorias para este contacto</td></tr>";
	
	}
	
	$my_return .= "</table>";
	
	$my_return .= "</br>";
	
	$objResponse->assign ( "divPersonasContacto", "innerHTML", $my_return );
	
	return $objResponse;

}
/***********************IMPORTAR CONTACTOS**********************************************/

$xajax->registerFunction ( "conf_importar_contactos" );

function conf_importar_contactos($data) {
	
	$objResponse = new xajaxResponse ( );
	
	if (check_access_opc ( 35 == FALSE )) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para IMPORTAR Contactos!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_conf_importacion\" id=\"frm_conf_importacion\" onSubmit=\"return false;\">";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<span class='txt_normal'>";
			
		$my_return .= "&iquest;Desea IMPORTAR contactos nuevos que fueron generados por SantiaMON?";
		
		$my_return .= "</span></td></tr>";
		
		$my_return .= "<tr><td align='center'>";
		
			
		$my_return .= "<input class='btn_normal' type='button' value='Importar' onClick=\"xajax_save_importar_contactos();hm('box');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para IMPORTAR" ) . "\">";
			
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin importar" ) . "\">";
		
		$my_return .= "<td/></tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "</form>";
		
		//$objResponse->assign ( "box", "innerHTML", utf8_decode ( $my_return ) );
		
		//$objResponse->call ( "sm('box',315,70)" );
		
		getDialogShowGRALComun($objResponse,"box",$my_return,"EXPORTANDO",380);
	
	}
	
	return $objResponse;

}


$xajax->registerFunction ( "save_importar_contactos" );

function save_importar_contactos() {
	
	$objResponse = new xajaxResponse ( );
	

	$dbx = new MySql ( );
	$dby = new MySql ( );
	
	
	$conNoms=array();
	$conSigs=array();
	$conNits=array();
	$query="SELECT c.con_cod,c.con_nom,c.con_sig,c.con_nit FROM contacto c";
	if($dbx->query($query))
	{
		while($dbx->get())
		{
			$con_cod=$dbx->field("con_cod");
			$con_nom=$dbx->field("con_nom");
			$con_sig=$dbx->field("con_sig");
			$con_nit=$dbx->field("con_nit");
			if(isset($con_nom) && $con_nom!="")
				$conNoms[$con_nom]=$con_cod;
			if(isset($con_sig) && $con_sig!="")
				$conSigs[$con_sig]=$con_cod;
			if(isset($con_nit) && $con_nit!="")
				$conNits[$con_nit]=$con_cod;
		}
		
	}
	
	$query="SELECT c.* FROM contacto_clon c ";
	if($dbx->query($query))
	{
		$msg_error="";
		while($dbx->get())
		{
			$con_cod=$dbx->field("con_cod");
			$con_nom=$dbx->field("con_nom");
			$con_sig=$dbx->field("con_sig");
			$con_nit=$dbx->field("con_nit");
			$con_tip=$dbx->field("con_tip");
			
			if(!isset($con_nom))
				$con_nom="";
			if(!isset($con_sig))
				$con_sig="";
			if(!isset($con_nit))
				$con_nit="";
			if(!(isset($conNoms[$con_nom]) || isset($conSigs[$con_sig]) || isset($conNits[$con_nit])))
			{
				$dby->insert("contacto");
				foreach ( $dbx->fields as $index => $value ) 
				{
					if (! is_integer ( $index ) && $index!="con_cod") 
					{
						$dby->add("$index", $dbx->field ( $index ));
					}
				}
				if(!$dby->insert())
				{
					$msg_error.=" - No se pudo importar al contacto $con_nom.\n";
					logError("save_importar_contactos","ERROR:CONTACTOS007","No se pudo importar al contacto $con_nom",NULL,NULL,$dby->str_error,$dby->sql);
				}
				else
				{
					$new_con_cod=mysql_insert_id();
					importarPersonasDeContacto($con_cod,$dby,$objResponse,$new_con_cod);
				}
				
				$dby->update("contacto_clon","con_cod=$con_cod");
				$dby->edit("con_tip",9);
				if(!$dby->update())
					logError("save_importar_contactos","ERROR:CONTACTOS008","No se pudo actualizar el estado tipo del contacto leido $con_nom",NULL,NULL,$dby->str_error,$dby->sql);
			}
			else {
				$new_con_cod=0;
				if(isset($conNoms[$con_nom]))
					$new_con_cod=$conNoms[$con_nom];
				else
				{
					if(isset($conSigs[$con_sig]))
						$new_con_cod=$conSigs[$con_sig];
				}
				importarPersonasDeContactoExistente($con_cod,$dby,$objResponse,$new_con_cod);
			}

			
			
		}
		if ($msg_error!= "")
			$objResponse->alert ( "No se pudieron importar los sgtes Contactos.\n$msg_error" );
		
	}
	else if($dbx->str_error!="")
	{
		$msg_error="- Error al consultar contactos nuevos.\n";
		logError("save_importar_contactos","ERROR:CONTACTOS006",$msg_error,NULL,NULL,$dbx->str_error,$dbx->sql);
	}
	

	return $objResponse;

}
function importarPersonasDeContactoExistente($clon_con_cod,$dby,$objResponse,$new_con_cod)
{
	$dbx=new MySQL();
	$nomContactoClon=$dbx->getval("con_nom","SELECT con_nom FROM contacto_clon WHERE con_cod=$clon_con_cod");
	$nomContactoExistente=$dbx->getval("con_nom","SELECT con_nom FROM contacto WHERE con_cod=$new_con_cod");
	if($nomContactoClon==$nomContactoExistente)
	{
		$conNoms=array();
		$conCI=array();
		$conFecs=array();
		
		$query="SELECT c.cpe_cod,c.cpe_nom,c.cpe_app,c.cpe_apm,c.cpe_ci,c.cpe_fec FROM contacto_persona c,contactopersona_contacto cp 
		WHERE cp.cpc_con_cod=$new_con_cod AND cp.cpc_cpe_cod=c.cpe_cod";
		if($dbx->query($query))
		{
			while($dbx->get())
			{
				$cpe_cod=$dbx->field("con_cod");
				$cpe_nom=$dbx->field("cpe_nom");
				$cpe_app=$dbx->field("cpe_app");
				$cpe_apm=$dbx->field("cpe_apm");
				
				$cpe_ci=$dbx->field("cpe_ci");
				$cpe_fec=$dbx->field("cpe_fec");
				
				$nombre=$cpe_nom.$cpe_app.$cpe_apm;
				
				if(isset($nombre) && $nombre!="")
					$conNoms[$nombre]=$cpe_cod;
				if(isset($cpe_ci) && $cpe_ci!="")
					$conCI[$cpe_ci]=$cpe_cod;
				if(isset($cpe_fec) && $cpe_fec!="")
					$conFecs[$cpe_fec]=$cpe_cod;
			}
			
		}
		
		
		$query="SELECT cp.* FROM contactopersona_contacto_clon c,contacto_persona_clon cp WHERE c.cpc_cpe_cod=cp.cpe_cod AND c.cpc_con_cod=$clon_con_cod AND  cp.cpe_tip=1";
		if($dbx->query($query))
		{
			$msg_error="";
			while($dbx->get())
			{
				$cpe_cod=$dbx->field("cpe_cod");
				$cpe_nom=$dbx->field("cpe_nom");
				$cpe_app=$dbx->field("cpe_app");
				$cpe_apm=$dbx->field("cpe_apm");
				
				$cpe_ci=$dbx->field("cpe_ci");
				$cpe_fec=$dbx->field("cpe_fec");
				
				$nombre=$cpe_nom.$cpe_app.$cpe_apm;
				if(!isset($nombre))
					$nombre="";
				if(!isset($cpe_ci))
					$cpe_ci="";
				if(!isset($cpe_fec))
					$cpe_fec="";
				if(!(isset($conNoms[$nombre]) || isset($conCI[$cpe_ci]) || isset($conFecs[$cpe_fec])))
				{
					$dby->insert("contacto_persona");
					foreach ( $dbx->fields as $index => $value ) 
					{
						if (! is_integer ( $index ) && $index!="cpe_cod") 
						{
							$dby->add("$index", $dbx->field ( $index ));
						}
					}
					if(!$dby->insert())
					{
						$msg_error.=" - No se pudo importar a la persona de contacto $nombre.\n";
						logError("importarPersonasDeContacto","ERROR:CONTACTOS009","No se pudo importar a la persona de contacto $nombre",NULL,NULL,$dby->str_error,$dby->sql);
					}
					else
					{
						$cpc_cpe_cod=mysql_insert_id();
						$dby->insert("contactopersona_contacto");
						$dby->add("cpc_cpe_cod",$cpc_cpe_cod);
						$dby->add("cpc_con_cod",$new_con_cod);
						$dby->add("cpc_pco",0);
						$dby->add("cpc_baj",1);
						if(!$dby->insert())
							logError("importarPersonasDeContacto","ERROR:CONTACTOS011","no se pudo insertar la relacion de contactos importados",NULL,NULL,$dby->str_error,$dby->sql);
					}
					
					$dby->update("contacto_persona_clon","cpe_cod=$cpe_cod");
					$dby->edit("cpe_tip",9);
					if(!$dby->update())
						logError("importarPersonasDeContacto","ERROR:CONTACTOS010","No se pudo actualizar el estado tipo del contacto leido $nombre",NULL,NULL,$dby->str_error,$dby->sql);
					
				}
				
				
				
			}
			if ($msg_error!= "")
				$objResponse->alert ( "No se pudieron importar los sgtes Contactos.\n$msg_error" );
			
		}
		else if($dbx->str_error!="")
		{
			$msg_error="- Error al consultar contactos nuevos.\n";
			logError("save_importar_contactos","ERROR:CONTACTOS006",$msg_error,NULL,NULL,$dbx->str_error,$dbx->sql);
		}
	}
}
function importarPersonasDeContacto($clon_con_cod,$dby,$objResponse,$new_con_cod)
{
	$dbx=new MySQL();
	
	$query="SELECT cp.* FROM contactopersona_contacto_clon c,contacto_persona_clon cp WHERE c.cpc_cpe_cod=cp.cpe_cod AND c.cpc_con_cod=$clon_con_cod AND  cp.cpe_tip=1";
	if($dbx->query($query))
	{
		$msg_error="";
		while($dbx->get())
		{
			$cpe_cod=$dbx->field("cpe_cod");
			$cpe_nom=$dbx->field("cpe_nom");
			$cpe_app=$dbx->field("cpe_app");
			$cpe_apm=$dbx->field("cpe_apm");
			
			$cpe_ci=$dbx->field("cpe_ci");
			$cpe_fec=$dbx->field("cpe_fec");
			
			$nombre=$cpe_nom.$cpe_app.$cpe_apm;
			if(!isset($nombre))
				$nombre="";
			if(!isset($cpe_ci))
				$cpe_ci="";
			if(!isset($cpe_fec))
				$cpe_fec="";
			
				$dby->insert("contacto_persona");
				foreach ( $dbx->fields as $index => $value ) 
				{
					if (! is_integer ( $index ) && $index!="cpe_cod") 
					{
						$dby->add("$index", $dbx->field ( $index ));
					}
				}
				if(!$dby->insert())
				{
					$msg_error.=" - No se pudo importar a la persona de contacto $nombre.\n";
					logError("importarPersonasDeContacto","ERROR:CONTACTOS009","No se pudo importar a la persona de contacto $nombre",NULL,NULL,$dby->str_error,$dby->sql);
				}
				else
				{
					$cpc_cpe_cod=mysql_insert_id();
					$dby->insert("contactopersona_contacto");
					$dby->add("cpc_cpe_cod",$cpc_cpe_cod);
					$dby->add("cpc_con_cod",$new_con_cod);
					$dby->add("cpc_pco",0);
					$dby->add("cpc_baj",1);
					if(!$dby->insert())
						logError("importarPersonasDeContacto","ERROR:CONTACTOS011","no se pudo insertar la relacion de contactos importados",NULL,NULL,$dby->str_error,$dby->sql);
				}
				
				$dby->update("contacto_persona_clon","cpe_cod=$cpe_cod");
				$dby->edit("cpe_tip",9);
				if(!$dby->update())
					logError("importarPersonasDeContacto","ERROR:CONTACTOS010","No se pudo actualizar el estado tipo del contacto leido $nombre",NULL,NULL,$dby->str_error,$dby->sql);
				
			
			
			
		}
		if ($msg_error!= "")
			$objResponse->alert ( "No se pudieron importar los sgtes Contactos.\n$msg_error" );
		
	}
	else if($dbx->str_error!="")
	{
		$msg_error="- Error al consultar contactos nuevos.\n";
		logError("save_importar_contactos","ERROR:CONTACTOS006",$msg_error,NULL,NULL,$dbx->str_error,$dbx->sql);
	}
	
}
/***********************PREGUNTAR SI SE EXPORTA CONTACTOS**********************************************/

$xajax->registerFunction ( "conf_exportar_contactos" );

function conf_exportar_contactos($data) {
	
	$objResponse = new xajaxResponse ( );

	
	$exporta = FALSE;
	
	if (count ( $data ) > 0)
		$exporta = TRUE;
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 35 == FALSE )) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para EXPORTAR Contactos!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_conf_exportacion\" id=\"frm_conf_exportacion\" onSubmit=\"return false;\">";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<span class='txt_normal'>";
		
		if ($exporta)
			
			$my_return .= "&iquest;Desea EXPORTAR los contactos seleccionados?";
		
		else
			$my_return .= "No selecciono ningun contacto.";
		
		$my_return .= "</span></td></tr>";
		
		$my_return .= "<tr><td>&nbsp;";
		
		foreach ( $data as $index => $valor )
			
			$my_return .= "<input name='$index' type='hidden' value='$valor'>";
		
		$my_return .= "</td></tr>";
		
		$my_return .= "<tr><td align='center'>";
		if ($exporta) {
			
			$my_return .= "<input class='btn_normal' type='button' value='Exportar' onClick=\"my_submit('save_exportar_contactos','frm_conf_exportacion');hm('box');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para EXPORTAR" ) . "\">";
			
			$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		}
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin exportar" ) . "\">";
		
		$my_return .= "<td/></tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "</form>";
		
		//$objResponse->assign ( "box", "innerHTML", utf8_decode ( $my_return ) );
		
		//$objResponse->call ( "sm('box',315,70)" );
		
		getDialogShowGRALComun($objResponse,"box",$my_return,"EXPORTANDO",350);
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_exportar_contactos" );

function save_exportar_contactos($data) {
	
	$objResponse = new xajaxResponse ( );
	

	$dbx = new MySql ( );
	$dby = new MySql ( );
	$dbt = new MySQL ( );
	$dbu = new MySQL ( );
	
	$mensaje = "";
	
	foreach ( $data as $index => $valor ) {
		
		if ($dbx->get ( "SELECT * FROM contacto WHERE con_cod=$valor" )) {
			$dby->insert ( "contacto_clon" );
			
			foreach ( $dbx->fields as $index => $value ) {
				if (isset ( $value ))
					$dby->add ( $index, $value );
			
			}
			if (! $dby->insert ()) {
				
				if (preg_match ( "/(Duplicate entry)/i", $dby->str_error )) {
					$dby->update ( "contacto_clon", "con_cod=$valor" );
					foreach ( $dbx->fields as $index_up => $value_up ) {
						if (isset ( $value_up ))
							$dby->edit ( $index_up, $value_up );
					}
					if (! $dby->update ())
						$mensaje .= " No se pudo actualizar el contacto  con codigo $valor***\n";
					else {
						
						insertar_actualizar_per_con_clon ( $valor, $objResponse );
//						insertar_categoriacon_clon ( $valor, $objResponse, $dbt, $dbu );
						
//						insertar_subcategoriacon_clon ( $valor, $objResponse, $dbt, $dbu );
//						insertar_area_clon ( $valor, $objResponse, $dbt, $dbu );
					}
				} else
					$mensaje .= "No se pudo clonar el contacto con codigo $valor:::\n" . $dby->str_error . "\n" . $dby->sql;
			} else {
				
				insertar_actualizar_per_con_clon ( $valor, $objResponse );
//				insertar_categoriacon_clon ( $valor, $objResponse, $dbt, $dbu );
//				insertar_subcategoriacon_clon ( $valor, $objResponse, $dbt, $dbu );
//				insertar_area_clon ( $valor, $objResponse, $dbt, $dbu );
			}
		} else
			$mensaje .= " No existe el codigo $valor en Contactos\n";
	}
	
	if ($mensaje != "")
		$objResponse->alert ( "No se pudieron clonar los sgtes Contactos.\n$mensaje" );
	
	return $objResponse;

}
function insertar_actualizar_per_con_clon($con_cod, $objResponse) {
	$dbx = new MySQL ( );
	$dby = new MySQL ( );
	$dbz = new MySQL ( );
	
	if ($dbx->query ( "SELECT cpc_cpe_cod,cpc_pco,cpc_baj FROM contactopersona_contacto WHERE cpc_con_cod=$con_cod" )) {
		
		while ( $dbx->get () ) {
			$cpe_cod = $mensaje = "";
			$cpe_cod = $dbx->field ( 'cpc_cpe_cod' );
			$cpe_pco = $dbx->field ( 'cpc_pco' );
			$cpe_baj = $dbx->field ( 'cpc_baj' );
			
			if ($dby->get ( "SELECT * FROM contacto_persona WHERE cpe_cod=$cpe_cod" )) {
				$dbz->insert ( "contacto_persona_clon" );
				foreach ( $dby->fields as $indice => $valor ) {
					if (isset ( $valor ))
						$dbz->add ( $indice, $valor );
				
				}
				$dbz->add ( 'cpe_tip', "0" );
				if (! $dbz->insert ()) {
					
					if (preg_match ( "/(Duplicate entry)/i", $dbz->str_error )) {
						$dbz->update ( "contacto_persona_clon", "cpe_cod=$cpe_cod AND cpe_tip=0" );
						foreach ( $dby->fields as $index_up => $value_up ) {
							if (isset ( $value_up ))
								$dbz->edit ( $index_up, $value_up );
						}
						
						if (! $dbz->update ())
							$mensaje .= " No se pudo actualizar el contacto persona " . $dby->field ( 'cpe_nom' ) . "***\n";
						else {
							insertar_actualizar_per_con_clon ( $valor );
						}
					} else
						$mensaje .= "No se pudo clonar a la persona de contacto\n";
				} else {
					relacionar_clonper_cloncontact ( $con_cod, $cpe_cod, $cpe_pco, $cpe_baj,$objResponse );
				}
			} else
				$mensaje .= " No existe el codigo $cpe_cod en ContactosPersona\n";
		
		}
	
	}
	if ($mensaje != "")
		$objResponse->alert ( $mensaje );

}
function relacionar_clonper_cloncontact($con_cod, $cpe_cod, $cpe_pco,$cpe_baj ,$objResponse) {
	$dbx = new MySQL ( );
	$dbx->insert ( "contactopersona_contacto_clon" );
	$dbx->add ( 'cpc_con_cod', $con_cod );
	$dbx->add ( 'cpc_cpe_cod', $cpe_cod );
	$dbx->add ( 'cpc_pco', $cpe_pco );
	$dbx->add ( 'cpc_baj', $cpe_baj );
	if (! $dbx->insert ()) {
		$objResponse->alert ( "Hubo un error no se pudo relacionar el codigo contacto:$con_cod con el codigo de contactopersona:$cpe_cod" );
	}
}
/********RELACIONAR Categoria-CONTACTO**********/
/*function insertar_categoriacon_clon($con_cod, $objResponse, $dbt, $dbu) {
	

	$dbt->delete ( "contact_categorie_clon", "cc1_con_cod=$con_cod" );
	if ($dbt->query ( "SELECT cc1_cod,cc1_cca_cod FROM contact_categorie WHERE cc1_con_cod=$con_cod" )) {
		
		while ( $dbt->get () ) {
			$mensaje = "";
			
			$cc1_cod = $dbt->field ( 'cc1_cod' );
			$cca_cod = $dbt->field ( 'cc1_cca_cod' );
			
			$dbu->insert ( "contact_categorie_clon" );
			$dbu->add ( 'cc1_con_cod', $con_cod );
			$dbu->add ( 'cc1_cca_cod', $cca_cod );
			
			if (! $dbu->insert ()) {
				//$objResponse->alert ( "Hubo un error no se pudo relacionar el codigo contacto:$con_cod con el codigo de CategoriaContacto:$cca_cod\n".$dbu->sql );
			}
		
		}
	
	}
	
	if ($mensaje != "")
		$objResponse->alert ( $mensaje );


}*/

/********RELACIONAR Categoria-CONTACTO**********/

/*function insertar_subcategoriacon_clon($con_cod, $objResponse, $dbt, $dbu) {

	$dbt->delete ( "contact_subcategorie_clon", "cs1_con_cod=$con_cod" );
	if ($dbt->query ( "SELECT cs1_cod,cs1_csc_cod FROM contact_subcategorie WHERE cs1_con_cod=$con_cod" )) {
		
		while ( $dbt->get () ) {
			$mensaje = "";
			
			$cs1_cod = $dbt->field ( 'cs1_cod' );
			$csc_cod = $dbt->field ( 'cs1_csc_cod' );
			
			$dbu->insert ( "contact_subcategorie_clon" );
			$dbu->add ( 'cs1_csc_cod', $csc_cod );
			$dbu->add ( 'cs1_con_cod', $con_cod );
			if (! $dbu->insert ()) {
				$objResponse->alert ( "Hubo un error no se pudo relacionar el codigo contacto:$con_cod con el codigo de SubCategoria:$csc_cod" );
			}
		
		}
	
	}
	
	if ($mensaje != "")
		$objResponse->alert ( $mensaje );

}*/
/********RELACIONAR Area-CONTACTO**********/
/*function insertar_area_clon($con_cod, $objResponse, $dbt, $dbu) {
	
	$dbt->delete ( "contact_area_subarea_clon", "cas_con_cod=$con_cod" );
	
	if ($dbt->query ( "SELECT cas_cod,cas_car_cod,cas_csa_cod FROM contact_area_subarea WHERE cas_con_cod=$con_cod" )) {
		
		while ( $dbt->get () ) {
			$mensaje = "";
			
			$cas_cod = $dbt->field ( 'cas_cod' );
			$cas_car_cod = $dbt->field ( 'cas_car_cod' );
			$cas_csa_cod = $dbt->field ( 'cas_csa_cod' );
			
			$dbu->insert ( "contact_area_subarea_clon" );
			$dbu->add ( 'cas_con_cod', $con_cod );
			$dbu->add ( 'cas_car_cod', $cas_car_cod );
			$dbu->add ( 'cas_csa_cod', $cas_csa_cod );
			if (! $dbu->insert ()) {
				//$objResponse->alert ( "Hubo un error no se pudo relacionar el codigo contacto:$con_cod con el codigo de SubCategoria:$csc_cod\n".$dbu->sql );
			}
		
		}
	
	}
	
	if ($mensaje != "")
		$objResponse->alert ( $mensaje );

}*/

/**************************************************************/

$xajax->registerFunction ( "load_departamento_proy_con" );

function load_departamento_proy_con($con_pai_cod, $con_dep_cod, $con_prv_cod, $con_mun_cod) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT dep_cod,dep_nom FROM departamento WHERE dep_pai_cod=$con_pai_cod" )) {
		$my_return .= "\n<select title='box' name='con_dep_cod' onChange=\"javascript:xajax_load_provincia_proy_con(this.value,'$con_prv_cod','$con_mun_cod');\">\n";
		$my_return .= "<option value='-1'>Seleccione</option>";
		while ( $dbx->get () ) {
			$selected = "";
			
			if ($con_dep_cod == $dbx->field ( 'dep_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'dep_cod' ) . "'>" . $dbx->field ( 'dep_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else {
		///$objResponse->alert ( "No se encontraron Provincias!\nAgrege al menos un registro para poder continuar" );
	//$my_return.="No se encontraron Provincias!\nAgrege al menos un registro para poder continuar";
	

	}
	
	$objResponse->assign ( "divdepartamento_proy", "innerHTML", $my_return );
	$objResponse->assign ( "divprovincia_proy", "innerHTML", "" );
	
	$objResponse->assign ( "divmunicipio_proy", "innerHTML", "" );
	
	return $objResponse;

}

$xajax->registerFunction ( "load_provincia_proy_con" );

function load_provincia_proy_con($cod_dep, $con_prv_cod, $con_mun_cod) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT prv_cod,prv_nom FROM provincia WHERE prv_dep_cod=$cod_dep" )) {
		$my_return .= "\n<select title='box' name='con_prv_cod' onChange=\"javascript:xajax_load_municipio_proy_con(this.value,'$con_prv_cod','$con_mun_cod');\">\n";
		$my_return .= "<option value='-1'>Seleccione</option>";
		while ( $dbx->get () ) {
			$selected = "";
			
			if ($con_prv_cod == $dbx->field ( 'prv_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'prv_cod' ) . "'>" . $dbx->field ( 'prv_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else {
		///$objResponse->alert ( "No se encontraron Provincias!\nAgrege al menos un registro para poder continuar" );
	//$my_return.="No se encontraron Provincias!\nAgrege al menos un registro para poder continuar";
	

	}
	
	$objResponse->assign ( "divprovincia_proy", "innerHTML", $my_return );
	$objResponse->assign ( "divmunicipio_proy", "innerHTML", "" );
	
	return $objResponse;

}

$xajax->registerFunction ( "load_municipio_proy_con" );

function load_municipio_proy_con($cod_prv, $con_prv_cod, $con_mun_cod) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	//$objResponse->alert($cod_prv."---SELECT mun_cod,mun_nom FROM municipio WHERE mun_prv_cod='$cod_prv'");
	

	if ($dbx->query ( "SELECT mun_cod,mun_nom FROM municipio WHERE mun_prv_cod='$cod_prv'" )) {
		$my_return .= "\n<select title='box' name='con_mun_cod' >\n";
		$my_return .= "<option value='-1'>Seleccione</option>";
		while ( $dbx->get () ) {
			$selected = "";
			
			if ($con_mun_cod == $dbx->field ( 'mun_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'mun_cod' ) . "'>" . $dbx->field ( 'mun_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else {
		//$objResponse->alert ( "No se encontraron Municipios!\nAgrege al menos un registro para poder continuar" );
	//$my_return.="No se encontraron Municipios!\nAgrege al menos un registro para poder continuar";
	

	}
	
	$objResponse->assign ( "divmunicipio_proy", "innerHTML", $my_return );
	
	return $objResponse;

}

$xajax->registerFunction ( "save_contactopersona" );

function save_contactopersona($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$mensaje = "";
	
	$msg_error = "";
	/*$dd="";
	foreach ($data as $index=>$valor)
	{
		$dd.="$index=>$valor\n";
		
	}
	$objResponse->alert("$dd");*/
	
	if (isset ( $data ['con_cod'] ) && $data ['con_cod'] != "") {
		
		//Talvez se habilite
		/*if($dbx->get("SELECT pro.`pro_ofe_cod` FROM proyecto pro 
					WHERE pro.`pro_cod`=$pro_cod AND pro.`pro_ofe_cod` IS NOT NULL"))
				$mensaje.="Solo es permitido un solo oferente.\n";*/
		
		if (! isset ( $data ['cpe_nom'] ) || $data ['cpe_nom'] == "")
			$mensaje .= "Ingree un nombre por favor.\n";
		
		if (! isset ( $data ['cpe_app'] ) || $data ['cpe_app'] == "")
			$mensaje .= "Ingree el apellido paterno.\n";

			
			
			
		if (isset ( $data ["fip_year"] ) && isset ( $data ["fip_month"] ) && isset ( $data ["fip_day"] ) && $data ["fip_year"] != "" && $data ["fip_month"] != "" && $data ["fip_day"] != "") {
			$data ["cpe_fec"] = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
		}
		else
		{
			if ($data ["fip_year"]=="" && $data ["fip_month"]=="" && $data ["fip_day"]=="")
				unset($data ["cpe_fec"]);
			else $mensaje .=" - Ingrese todos los campos de fecha o tambien puede dejar en blanco todos los campos de fecha.";
		}
		unset ( $data ["fip_year"] );
		
		unset ( $data ["fip_month"] );
		
		unset ( $data ["fip_day"] );
		
		if ($mensaje != "") {
			
			$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
		
		} else {
			
			if (isset($data ['cpe_cod']) && $data ['cpe_cod'] != '') {
				$type = "edit";
			} else {
				$type = "new";
			}
			
			//$objResponse->alert("con_cod:".$data['con_cod']." tuipo:$type");
			switch ($type) {
				case "edit" :
					
					$dbx->update ( "contacto_persona", "cpe_cod=" . $data ['cpe_cod'] );
					
					foreach ( $data as $index => $value ) 
					{
						$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					if (! $dbx->update ()) {
						
						$msg_error .= "Error al intentar modificar la PERSONA CONTACTO\n";
						logError("save_contactopersona","ERROR:CONTACTOS0013","Error al intentar modificar la PERSONA CONTACTO",$data,NULL,$dbx->str_error,$dbx->sql);
					
					} else {
						if($data["relacionar"]==1)
						{
							$dbx->insert("contactopersona_contacto");
							$dbx->add("cpc_cpe_cod",$data["cpe_cod"]);
							$dbx->add("cpc_con_cod",$data["con_cod"]);
							$dbx->add("cpc_pco",$data["cpc_pco"]);
							$dbx->add("cpc_baj",$data["cpc_baj"]);
							if(!$dbx->insert())
							{
								logError("save_contactopersona","ERROR:CONTACTOS001","No se pudo relacionar un contacto persona que ya exiistia con un contacto",$data,NULL,$dbx->str_error,$dbx->sql);
							}
						}
						else
						{
							$dbx->update ( "contactopersona_contacto", "cpc_cpe_cod=" . $data ['cpe_cod'] ." AND cpc_con_cod=".$data ['con_cod']);
							$dbx->edit ( "cpc_pco", $data ['cpc_pco']  );
							$dbx->edit ( "cpc_baj", $data["cpc_baj"]);
							if(!$dbx->update())
							{
								
								$msg_error .= "\nNo se pudo actualizar el estado si es persona de contacto principal o no,\n
								el resto de los datos fueron guardados correctamente.";
								logError("save_contactopersona","ERROR:CONTACTOS004",$msg_error,$data,NULL,$dbx->str_error,$dbx->sql);
							}
						}
					//Se guardo bien
					

					}
					break;
				case "new" :
					unset($data["cpe_cod"]);
					//$objResponse->alert("INGRESO A NUEVO");
					$dbx->insert ( "contacto_persona" );
					
					foreach ( $data as $index => $value ) 

					{
						
						$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->insert ()) 

					{
						
						$msg_error .= "\n- No se pudo insertar la nueva PERSONA CONTACTO.";
						logError("save_contactopersona","ERROR:CONTACTOS004",$msg_error,$data,NULL,$dbx->str_error,$dbx->sql);
					
					} else {
						$data_cpc = array ();
						$data_cpc ["cpc_cpe_cod"] = mysql_insert_id ();
						//$data_cpc['cpc_cpe_cod']=$data['cpe_cod'];
						$data_cpc ['cpc_con_cod'] = $data ['con_cod'];
						$data_cpc ['cpc_pco'] = $data ['cpc_pco'];
						$data_cpc ['cpc_baj'] = $data ['cpc_baj'];
						
						$dbx->insert ( "contactopersona_contacto" );
						
						foreach ( $data_cpc as $index => $value ) 

						{
							
							$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
						
						}
						
						if (! $dbx->insert ()) 

						{
							
							$msg_error .= "\nNo se pudo RELACIONAR la persona \nintroducida con el CONTACTO SELECCIONADO.";
							logError("save_contactopersona","ERROR:CONTACTOS005",$msg_error,$data,NULL,$dbx->str_error,$dbx->sql);
						
						} else {
							
						//se guarda bien
						

						}
					
					}
					
					break;
				default :
					$msg_error = "No se pudo guardar o actualizar los datos.";
					break;
			
			}
			
			if ($msg_error == "") {
				
				$objResponse->call ( "hm('box')" );
				
				$objResponse->clear ( "box", "innerHTML" );
				
				$objResponse->call ( "setTimeout('xajax_mostrar_personacontacto(" . $data ['con_cod'] . ")', 10)" );
			
			} else {
				
				$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $msg_error ) );
			
			}
		
		}
	} else {
		$msg_error = "No se pudo obtener el codigo del contacto";
		
		$objResponse->alert ( utf8_encode ( $msg_error ) );
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_contacto_ver2" );

function save_contacto_ver2($data) {
	
	$objResponse = new xajaxResponse ( );
	
	//$objResponse->alert("PCA_COD:$pca_cod");
	

	$dbx = new MySql ( );
	
	$mensaje = "";
	
	$msg_error = "";
	
	//Talvez se habilite
	/*if($dbx->get("SELECT pro.`pro_ofe_cod` FROM proyecto pro 
				WHERE pro.`pro_cod`=$pro_cod AND pro.`pro_ofe_cod` IS NOT NULL"))
			$mensaje.="Solo es permitido un solo oferente.\n";*/
	
	if (! isset ( $data ['cca_cod'] ) || $data ['cca_cod'] == '-1')
		$mensaje .= "Seleccione una categoria para el contacto.\n";
	
	if (! isset ( $data ['con_nom'] ) || $data ['con_nom'] == "")
		$mensaje .= "Ingree un nombre por favor.\n";
	
	if (! isset ( $data ['con_dep_cod'] ) || $data ['con_dep_cod'] == '-1') 

	{
		//$mensaje .= "Seleccione un departamento.\n";
		

		unset ( $data ['con_dep_cod'] );
	}
	
	/*if (! isset ( $data ['con_prv_cod'] ) || $data ['con_prv_cod'] == '-1')
		$mensaje .= "Seleccione una provincia.\n";
	if (! isset ( $data ['con_mun_cod'] ) || $data ['con_mun_cod'] == '-1')
		$mensaje .= "Seleccione un municipio.\n";*/
	
	if ($mensaje != "") {
		
		$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
	
	} else {
		
		if ($data ['con_cod'] != null && $data ['con_cod'] != '-1') {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		//$objResponse->alert("con_cod:".$data['con_cod']." tuipo:$type");
		switch ($type) {
			case "edit" :
				
				$dbx->update ( "contacto", "con_cod=" . $data ['con_cod'] );
				
				foreach ( $data as $index => $value ) 

				{
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ()) {
					if (preg_match ( "/duplicate/i", $dbx->str_error ))
						$msg_error .= "- El contacto que intenta modificar ya existe. \n";
					else {
						$msg_error .= "- Error al intentar modificar el contacto \n";
						logError("save_contacto_ver2","ERROR:CONTACTOS014","Error al intentar modificar el contacto",$data,NULL,$dbx->str_error,$dbx->sql);
					}
				
				} else {
					
					//todo bien companiero
					

					$data_ccat ["cc1_con_cod"] = $data ['con_cod'];
					$data_ccat ['cc1_cca_cod'] = $data ['cca_cod'];
					
					if ($dbx->query ( "SELECT cc1_con_cod FROM contact_categorie WHERE cc1_con_cod=" . $data ['con_cod'] )) {
						
						$dbx->update ( "contact_categorie", "cc1_con_cod=" . $data ['con_cod'] );
						
						foreach ( $data_ccat as $index => $value ) 

						{
							$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
						
						}
						
						if (! $dbx->update ()) {
							
							$msg_error .= "- Error al intentar modificar la CATEGORIA del contacto(Error actualización).\n";
						
						}
					} else {
						$dbx->insert ( "contact_categorie" );
						
						foreach ( $data_ccat as $index => $value ) 

						{
							$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
						
						}
						
						if (! $dbx->insert ()) {
							
							$msg_error .= "- Error al intentar modificar la CATEGORIA del contacto(Error Insercion).\n";
						
						}
					}
				
				}
				break;
			case "new" :
				
				//$objResponse->alert("INGRESO A NUEVO");
				$dbx->insert ( "contacto" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ()) 

				{
					if (preg_match ( "/Duplicate/i", $dbx->str_error ))
						$msg_error .= "- El contacto que intenta ingresar ya existe.\n";
					else $msg_error .= "- No se pudo insertar un nuevo contacto.\n";
				
				} else {
					$data_ccat ["cc1_con_cod"] = mysql_insert_id ();
					$data_ccat ['cc1_cca_cod'] = $data ['cca_cod'];
					
					//se guarda bien
					

					$dbx->insert ( "contact_categorie" );
					
					foreach ( $data_ccat as $index => $value ) 

					{
						
						$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->insert ()) 

					{
						$msg_error .= "- No se pudo insertar la CATEGORIA del contacto.\n" . $dbx->str_error;
					} else {
						/*SIN PROBLEMAS SE GUARDO*/
					}
				
				}
				
				break;
			default :
				$msg_error = "- No se pudo guardar o actualizar los datos.";
				break;
		
		}
		
		if ($msg_error == "") {
			
			$objResponse->call ( "hm('box')" );
			
			$objResponse->clear ( "box", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_cargar_edit_contactos()', 10)" );
		
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores:\n " . utf8_encode ( $msg_error ) );
		
		}
	
	}
	
	return $objResponse;

}

/****************************ELIMINAR SUBCATEGORIA***************************************/
$xajax->registerFunction ( "conf_eliminar_subcategoria" );

function conf_eliminar_subcategoria($con_cod, $cs1_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Desea Eliminar la sub categoria seleccionada?";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_eliminar_subcategoria($con_cod,$cs1_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	//$objResponse->assign ( "box", "innerHTML", utf8_decode ( $my_return ) );
	
	//$objResponse->call ( "sm('box',315,70)" );
	getDialogShowGRALComun($objResponse,"box",$my_return,"ELIMINAR SUB CATEGORIA",350);
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_subcategoria" );

function del_eliminar_subcategoria($con_cod, $cs1_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbz = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	$mensaje = "";
	
	if (! $dbz->delete ( "contact_subcategorie", "cs1_cod=$cs1_cod" )) {
		$mensaje .= "- No se pudo eliminar la subcategoria que selecciono.\n";
	}
	if ($mensaje != "")
		$objResponse->alert ( $mensaje );
	
	$objResponse->call ( "setTimeout('xajax_mostrar_personacontacto($con_cod)', 1)" );
	return $objResponse;

}
/*************************************************************************/
$xajax->registerFunction ( "conf_eliminar_contacto_ver2" );

function conf_eliminar_contacto_ver2($con_nom, $con_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Desea Eliminar el Contacto: $con_nom" . "?";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_eliminar_contacto_ver2($con_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	//$objResponse->assign ( "box", "innerHTML", utf8_decode ( $my_return ) );
	
	//$objResponse->call ( "sm('box',315,70)" );
	getDialogShowGRALComun($objResponse,"box",$my_return,"ELIMINAR CONTACTO",350);
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_contacto_ver2" );

function del_eliminar_contacto_ver2($con_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	$dby = new MySql ( );
	$dbz = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	$mensaje = "";
	$proyectosrelacionados=$dbz->getval("proyectos","SELECT GROUP_CONCAT('Proyecto:',p.pro_id,b.ben_nom,' ',validarTexto(b.ben_app),' ',validarTexto(b.ben_apm ),'\n' )as proyectos 
													FROM proyecto p,proyecto_beneficiario pb,beneficiario b WHERE pb.pbe_pro_cod=p.pro_cod AND pb.pbe_ben_cod=b.ben_cod AND pb.pbe_dem_cod=$con_cod ");
	if(isset($proyectosrelacionados) && $proyectosrelacionados!="")
	{
		$mensaje="- El contacto que desea borrar se encuentra en los sgtes. proyectos y beneficiarios:\n ".$proyectosrelacionados;
		$objResponse->alert ( $mensaje );
	}
	else
	{
		$mensaje = "";
		if ($dby->query ( "SELECT cpc_cod,cpc_cpe_cod FROM contactopersona_contacto WHERE cpc_con_cod=$con_cod" )) {
			while ( $dby->get () ) {
				$cpc_cpe_cod = $dby->field ( 'cpc_cpe_cod' );
					if (! $dbz->delete ( "contacto_persona", "cpe_cod=" . $cpc_cpe_cod)) {
							if (!preg_match ( "/foreign key/i", $dbz->str_error ))
							{
								$mensaje .= " - No se pudo eliminar una persona de contacto de este contacto.\n";
								logError("del_eliminar_contacto_ver2","ERROR:CONTACTOS012","No se pudo eliminar una persona de contacto de este contacto",NULL,NUll,$dbz->str_error,$dbz->sql);
							}
						}
			
			}
		}
		if ($mensaje != "")
			$objResponse->alert ( $mensaje );
		else
		if ($dbx->delete ( "contact_categorie", "cc1_con_cod=" . $con_cod )) {
			
			/*********Eliminando sub categoria*************/
			$dbz->delete ( "contact_subcategorie", "cs1_con_cod=$con_cod" );
			$dbz->delete ( "contact_area_subarea", "cas_con_cod=$con_cod" );
			/**********************/
			if (! $dbx->delete ( "contacto", "con_cod=" . $con_cod )) {
				
				logError("del_eliminar_contacto_ver2","ERROR:CONTACTOS013","NO SE PUDO ELIMINAR EL CONTACTO (Nivel2)",NULL,$objResponse,$dbx->str_error,$dbx->sql);
			
			} else {
				
				$objResponse->call ( "xajax_cargar_edit_contactos()" );
			
			}
		} else
		{
			logError("del_eliminar_contacto_ver2","ERROR:CONTACTOS013","NO SE PUDO ELIMINAR EL CONTACTO (Nivel1)",NULL,$objResponse,$dbx->str_error,$dbx->sql);
		}
	}
	
	
	return $objResponse;

}

/*****************ELIMINAR CONTACTO PERSONA******************************/
$xajax->registerFunction ( "conf_eliminar_contactopersona" );

function conf_eliminar_contactopersona($con_cod, $con_nom_completo, $cpe_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Desea Eliminar esta persona: $con_nom_completo" . "?";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_eliminar_contactopersona($con_cod,$cpe_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	//$objResponse->assign ( "box", "innerHTML", utf8_encode ( $my_return ) );
	
	//$objResponse->call ( "sm('box',315,70)" );
	getDialogShowGRALComun($objResponse,"box",$my_return,"ELIMINAR PERSONA DE CONTACTO",600);
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_contactopersona" );

function del_eliminar_contactopersona($con_cod, $cpe_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (! $dbx->delete ( "contactopersona_contacto", "cpc_con_cod=$con_cod AND cpc_cpe_cod=$cpe_cod" )) {
		
		logError("del_eliminar_contactopersona","ERROR:CONTACTOS002","NO SE PUDO ELIMINAR A ESTA PERSONA(nivel 1):",NULL,$objResponse,$dbx->str_error,$dbx->sql);
	
	} else {
		if (! $dbx->delete ( "contacto_persona", "cpe_cod=" . $cpe_cod )) {
			if (preg_match ( "/foreign key constraint/i", $dbx->str_error ))
			{
				$objResponse->call ( "xajax_mostrar_personacontacto($con_cod)" );
			}
			else logError("del_eliminar_contactopersona","ERROR:CONTACTOS003","NO SE PUDO ELIMINAR A ESTA PERSONA(nivel 2):",NULL,$objResponse,$dbx->str_error,$dbx->sql);
			
		} else {
			
			$objResponse->call ( "xajax_mostrar_personacontacto($con_cod)'" );
		
		}
	
	}
	
	return $objResponse;

}
/****************************************ELIMINAR AREA SUBA AREA****************************************/
$xajax->registerFunction ( "conf_eliminar_area_contacto" );

function conf_eliminar_area_contacto($con_cod, $cas_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Desea Eliminar esta AREA y SUB-AREA?";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_eliminar_area_contacto($con_cod,$cas_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	//$objResponse->assign ( "box", "innerHTML", utf8_encode ( $my_return ) );
	
	//$objResponse->call ( "sm('box',315,70)" );
	getDialogShowGRALComun($objResponse,"box",$my_return,"ELIMINAR AREA DE CONTACTO",600);
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_area_contacto" );

function del_eliminar_area_contacto($con_cod, $cas_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (! $dbx->delete ( "contact_area_subarea", "cas_cod=$cas_cod" )) {
		
		$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL AREA SUB AREA: \n" . $dbx->str_error ) );
	
	} else {
		//OK Y EN ORDEN
		$objResponse->call ( "setTimeout('xajax_mostrar_personacontacto($con_cod)', 10)" );
	
	}
	
	return $objResponse;

}
/********************************************************/

function getNBSP($texto) {
	if (isset ( $texto )) {
		if ($texto == "")
			return "&nbsp;";
		else
			return $texto;
	} else
		return "&nbsp;";
}

?>