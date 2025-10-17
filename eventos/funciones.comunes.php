<?php

/*******************************CONTACTO BUSQUEDA INGRESOS***********************************/
$xajax->registerFunction ( "contacto_busqueda_inputs" );

function contacto_busqueda_inputs($eve_cod,$tipo_asignacion) {
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	$my_return = "";
	
	$my_return .= "<br/><br/>";
	
	$my_return .= "<fieldset class=\"field_view\">";
	
	$my_return .= "<form name=\"frm_contacto_categoria_inputs\" id=\"frm_contacto_categoria_inputs\" onSubmit=\"return false;\">";
	
	if (isset($eve_cod )) {
			
			$my_return .= "<input name='eve_cod' type='hidden' value='" . $eve_cod . "'>";
		
		}
	$my_return .= "<input name='tipo_asignacion' type='hidden' value='" . $tipo_asignacion . "'>";
	
	$my_return .= "<table align='center' width='90%' class='table' border='0' >";
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>Nombre contacto:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;' width='50%'>
		<input name='nombre' type='text' size='40' maxlength='100'
		onKeyPress=\"
		if(event.keyCode=='13'){
		my_submit('sesionar_contacto_Busqueda','frm_contacto_categoria_inputs');
		}
		\"/></td>\n";
	$my_return .= "</tr>";
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>Sigla contacto:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;' width='50%'>
		<input name='sigla' type='text' size='40' maxlength='100'
		onKeyPress=\"
		if(event.keyCode=='13'){
		my_submit('sesionar_contacto_Busqueda','frm_contacto_categoria_inputs');
		}
		\"/></td>\n";
	$my_return .= "</tr>";
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='right'  style='border:0 none;' width='25%'><strong>Categoria:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;' width='50%'>";
	if ($dbx->query ( "SELECT cc.`cca_cod`,cc.`cca_nom` FROM `contacto_categoria` cc" )) {
		$my_return .= "<select name='categoria'>";
		$my_return .= "<option value=''>Todos</option>";
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'cca_cod' ) . "'>" . $dbx->field ( 'cca_nom' ) . "</option>";
		}
		$my_return .= "</select>";
	} else
		$my_return .= "Sin registros de categorias.";
	$my_return .= "</td>\n";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='right'  style='border:0 none;' width='25%'><strong>Departamento:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;' width='50%' >";
	if ($dbx->query ( "SELECT dep_cod,dep_nom FROM `departamento` cc" )) {
		$my_return .= "<select name='dep_cod'>";
		$my_return .= "<option value=''>Todos</option>";
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'dep_cod' ) . "'>" . $dbx->field ( 'dep_nom' ) . "</option>";
		}
		$my_return .= "</select>";
	} else
		$my_return .= "Sin registros de categorias.";
	$my_return .= "</td>\n";
	
	$my_return .= "</tr>";

	
	$my_return .= "<tr ><td style='border:0 none;'>&nbsp;</td><td style='color:#06F;font-size:12px'>Si se desea buscar por persona de contacto solo se tomara como criterio de b&uacute;squeda a la <br>persona de contacto y no a los campos de b&uacute;squeda restantes.</td></tr>";
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>Persona de contacto:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;' width='50%'>
		<input name='percontacto' type='text' size='40' maxlength='100'
		onKeyPress=\"
		if(event.keyCode=='13'){
		my_submit('sesionar_contacto_Busqueda','frm_contacto_categoria_inputs');
		}
		\"/></td>\n";
	

	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "<input  type='button' 
		value='Buscar' onClick=\"my_submit('sesionar_contacto_Busqueda','frm_contacto_categoria_inputs');\" />\n";
	
	$my_return .= "</form>";
	
	$my_return.="</fieldset>";
	
	$my_return .= "<br/><br/>";
	
	$objResponse->assign ( "divBusquedaContactos", "innerHTML", $my_return );
	
	return $objResponse;

}

$xajax->registerFunction ( "sesionar_contacto_Busqueda" );

function sesionar_contacto_Busqueda($data) {
	
	
	$objResponse = new xajaxResponse ( );
	
	$con_categoria = "";
	
	$add_busqueda = "";
	
	
	if(isset($data['eve_cod']))
	{
		$tipo_asignacion=$data['tipo_asignacion'];
		$eve_cod=$data['eve_cod'];
		if (isset ( $data ['nombre'] ) && $data ['nombre'] != "")
			$add_busqueda .= " AND contacto.con_nom LIKE '%" . $data ['nombre'] . "%' ";
		if (isset ( $data ['sigla'] ) && $data ['sigla'] != "")
			$add_busqueda .= " AND contacto.con_sig LIKE '%" . $data ['sigla'] . "%' ";
		
		if (isset ( $data ['dep_cod'] ) && $data ['dep_cod'] != "")
			$add_busqueda .= " AND contacto.con_dep_cod = " . $data ['dep_cod'];
		
		if (isset ( $data ['categoria'] ) && $data ['categoria'] != "") {
			$add_busqueda .= " AND contact_categorie.cc1_cca_cod = " . $data ['categoria'];
			$con_categoria = 1;
		}
		
		$persona_contacto="";
		if (isset ( $data ['percontacto'] ) && $data ['percontacto'] != "")
			$persona_contacto= $data ['percontacto'];
		
		
		$add_busqueda = cambiarComillasContacto ( TRUE, $add_busqueda );
		
		$add_busqueda=encode64Level($add_busqueda,4);
		$funcinDestino="xajax_load_asignar_participantes";
		if($tipo_asignacion==0)
			$funcinDestino="xajax_load_asignar_personal";
		$objResponse->call ( "$funcinDestino($eve_cod,$tipo_asignacion,'" . $add_busqueda . "',-1,'$persona_contacto','$con_categoria')" );
	}
	else $objResponse->alert("Lo sentimos pero no se puede realizar una busqueda avanzada por que no se pudo obtener el codigo del evento.");
	
	
	return $objResponse;
}
$xajax->registerFunction ( "ocultarBusquedaContactos" );

function ocultarBusquedaContactos($eve_cod,$tipo_asignacion) {
	$objResponse = new xajaxResponse ( );
	
	if (! isset ( $_SESSION ['ocultarBusquedaContact'] )) {
		$_SESSION ['ocultarBusquedaContact'] = 'viendo';
		$objResponse->call ( "xajax_contacto_busqueda_inputs($eve_cod,$tipo_asignacion)" );
	} else {
		if ($_SESSION ['ocultarBusquedaContact'] == 'viendo') {
			$_SESSION ['ocultarBusquedaContact'] = 'oculto';
			$objResponse->clear ( "divBusquedaContactos", "innerHTML" );
		} else {
			$_SESSION ['ocultarBusquedaContact'] = 'viendo';
			$objResponse->call ( "xajax_contacto_busqueda_inputs($eve_cod,$tipo_asignacion)" );
		}
	}
	//$objResponse->alert($_SESSION['ocultarBusquedaContact']);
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
	
	$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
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
		$my_return .= "\n<select title='mbox' name='cca_cod' >\n";
		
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
		$my_return .= "\n<select title='mbox' name='con_pai_cod' onChange=\"javascript:xajax_load_departamento_proy_con(this.value,'$con_dep_cod','$con_prv_cod','$con_mun_cod');\">\n";
		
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
		$my_return .= "\n<select title='mbox' name='con_dep_cod' onChange=\"javascript:xajax_load_provincia_proy_con(this.value,'$con_prv_cod','$con_mun_cod');\">\n";
		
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
	$my_return .= "\n<select name='con_fin' title='mbox' style='width:100px;'>\n";
	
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
	$my_return .= "\n<select name='con_cof' title='mbox' style='width:100px;'>\n";
	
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
	$my_return .= "\n<select name='con_ofe' title='mbox' style='width:100px;'>\n";
	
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
	$my_return .= "\n<select name='con_dem' title='mbox' style='width:100px;'>\n";
	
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
	$my_return .= "\n<select name='con_otr' title='mbox' style='width:100px;'>\n";
	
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
	
	$my_return .= "<td align='right'><strong>Es Mienbro/Socio:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	$my_return .= "\n<select name='con_soc' title='mbox' style='width:100px;'>\n";
	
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
	
	$my_return .= "<td align='right'><strong>Es Fundador:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	$my_return .= "\n<select name='con_fun' title='mbox' style='width:100px;'>\n";
	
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
	$my_return .= "\n<select name='con_agr' title='mbox' style='width:100px;'>\n";
	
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
	$my_return .= "\n<select name='con_pri' title='mbox' style='width:100px;'>\n";
	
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
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',550,840)" );
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Area geografica:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<textarea name='con_geo' rows=\"2\"  cols=\"50\" type='text'  style='width:100%;' >$con_geo</textarea>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	return $objResponse;

}



/**************************************************************/


$xajax->registerFunction ( "load_departamento_proy_con" );

function load_departamento_proy_con($con_pai_cod,$con_dep_cod,$con_prv_cod,$con_mun_cod) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT dep_cod,dep_nom FROM departamento WHERE dep_pai_cod=$con_pai_cod" )) {
		$my_return .= "\n<select title='mbox' name='con_dep_cod' onChange=\"javascript:xajax_load_provincia_proy_con(this.value,'$con_prv_cod','$con_mun_cod');\">\n";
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
		$my_return .= "\n<select title='mbox' name='con_prv_cod' onChange=\"javascript:xajax_load_municipio_proy_con(this.value,'$con_prv_cod','$con_mun_cod');\">\n";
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
		$my_return .= "\n<select title='mbox' name='con_mun_cod' >\n";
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

/***********************************************/

$xajax->registerFunction ( "editar_contactopersona" );

function editar_contactopersona($con_cod, $cpe_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	//puede editar o insertar =)
	

	if ($dbx->get ( "SELECT cp.*,cpc.`cpc_pco` FROM contacto_persona cp,contactopersona_contacto cpc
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
	
	if (isset ( $cpe_cod ))
		$my_return .= "<input name='cpe_cod' type='hidden' value='" . $cpe_cod . "'>";
	if (isset ( $con_cod ))
		$my_return .= "<input name='con_cod' type='hidden' value='" . $con_cod . "'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2'>$titulo</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan=	'2' align='right'>";
	
	$my_return .= "<a href='#' onClick=\"my_submit('save_contactopersona','frm_contactopersona');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
	$my_return .= "</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>CI:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_ci' type='text'  style='width:100%;' value='" . $cpe_ci . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Nombre:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_nom' type='text'  style='width:100%;' value='" . $cpe_nom . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Apellido Paterno:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_app' type='text'  style='width:100%;' value='" . $cpe_app . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Apellido Materno:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_apm' type='text'  style='width:100%;' value='" . $cpe_apm . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Sexo:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "Mujer", "1" => "Hombre" );
	$my_return .= "\n<select name='cpe_sex' title='mbox' style='width:100px;'>\n";
	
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
	
	$my_return .= "<select name=\"fip_day\" title='mbox'>";
	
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
	
	$my_return .= "<select name=\"fip_month\" title='mbox'>";
	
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
	
	$my_return .= "<select name=\"fip_year\" title='mbox'>";
	
	$my_return .= "<option value=''></option>";
	
	for($i = date ( "Y" ) - 50; $i <= date ( "Y" ) + 10; $i ++) 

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
		$my_return .= "\n<select title='mbox' name='cpe_dep_cod' >\n";
		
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
	
	$my_return .= "<input name='cpe_dir' type='text'  style='width:100%;' value='" . $cpe_dir . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Celular:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_cel' type='text'  style='width:100%;' value='" . $cpe_cel . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Teléfono 1:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_te1' type='text'  style='width:100%;' value='" . $cpe_te1 . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Teléfono 2:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_te2' type='text'  style='width:100%;' value='" . $cpe_te2 . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Interno:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_int' type='text'  style='width:100%;' value='" . $cpe_int . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Fax:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_fax' type='text'  style='width:100%;' value='" . $cpe_fax . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>E-Mail 1:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_mai' type='text'  style='width:100%;' value='" . $cpe_mai . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>E-Mail 2:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_mai2' type='text'  style='width:100%;' value='" . $cpe_mai2 . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Cargo:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='con_car' type='text'  style='width:100%;' value='" . $cpe_car . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Profesion:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_pro' type='text'  style='width:100%;' value='" . $cpe_pro . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Ocupación:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<input name='cpe_ocu' type='text'  style='width:100%;' value='" . $cpe_ocu . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Fecha de Actualización:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "" . date ( "d/m/Y", time () );
	
	$my_return .= "<input name='cpe_act' type='hidden' value='" . date ( "Y-m-d", time () ) . "'>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Observaciones:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<textarea name='cpe_obs' rows=\"2\"  cols=\"50\" type='text'  style='width:100%;' >$cpe_obs</textarea>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='right'><strong>Es la persona de contacto:</strong></td>";
	

	$my_return .= "<td align='left'>";
	
	$m_si_no = array ("0" => "No", "1" => "Si" );
	
	$my_return .= "\n<select name='cpc_pco' title='mbox' style='width:100px;'>\n";
	
	foreach ( $m_si_no as $indice => $contenido ) {
		
		$selected = "";
		
		if (isset ( $cpc_pco ) && intval ( $cpc_pco ) == $indice)
			$selected = "selected='selected'";
		
		$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
	
	}
	$my_return .= "</select>\n";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',400,570)" );
	
	return $objResponse;

}




$xajax->registerFunction ( "save_contactopersona" );

function save_contactopersona($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	$dby = new MySql ( );
	
	$mensaje = "";
	
	$msg_error = "";
	
	if (isset ( $data ['con_cod'] ) && $data ['con_cod'] != "") {
		
		//Talvez se habilite
		/*if($dbx->get("SELECT pro.`pro_ofe_cod` FROM proyecto pro 
					WHERE pro.`pro_cod`=$pro_cod AND pro.`pro_ofe_cod` IS NOT NULL"))
				$mensaje.="Solo es permitido un solo oferente.\n";*/
		
		if (! isset ( $data ['cpe_nom'] ) || $data ['cpe_nom'] == "")
			$mensaje .= "Ingree un nombre por favor.\n";
		
		if (! isset ( $data ['cpe_app'] ) || $data ['cpe_app'] == "")
			$mensaje .= "Ingree el apellido paterno.\n";
		
		/*if (! isset ( $data ['cpe_dep_cod'] ) || $data ['cpe_dep_cod'] == '-1')
			$mensaje .= "Seleccione un departamento.\n";*/
		
		if (isset ( $data ["fip_year"] ) && isset ( $data ["fip_month"] ) && isset ( $data ["fip_day"] ) && $data ["fip_year"] != "" && $data ["fip_month"] != "" && $data ["fip_day"] != "") {
			$data ["cpe_fec"] = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
		}
		
		unset ( $data ["fip_year"] );
		
		unset ( $data ["fip_month"] );
		
		unset ( $data ["fip_day"] );
		
		if ($mensaje != "") {
			
			$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
		
		} else {
			
			if ($data ['cpe_cod'] != null && $data ['cpe_cod'] != '-1') {
				$type = "edit";
			} else {
				$type = "new";
			}
			
			//$objResponse->alert("con_cod:".$data['con_cod']." tuipo:$type");
			switch ($type) {
				case "edit" :
					
					$dbx->update ( "contacto_persona", "cpe_cod=" . $data ['cpe_cod'] );
					
					$dbx->edit("cpe_tip","2");
					
					foreach ( $data as $index => $value ) 

					{
						//$objResponse->alert("ESTO:   index:$index   value:$value     pca_cod:".$dbx->field('pca_cod'));
						//$ee.="$index=>$value";
						$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					//$objResponse->alert($ee);
					if (! $dbx->update ()) {
						
						$msg_error .= "Error al intentar modificar la PERSONA CONTACTO\n";
					
					} else {
						
					//Se guardo bien
					

					}
					break;
				case "new" :
					
					//$objResponse->alert("INGRESO A NUEVO");
					$dbx->insert ( "contacto_persona" );
					$cod_actual=getTiempoActual();
					$dbx->add("cpe_cod",$cod_actual);
					$dbx->add("cpe_tip","1");
					
					foreach ( $data as $index => $value ) 

					{
						
						$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->insert ()) 

					{
						
						$msg_error .= "\nNo se pudo insertar la nueva PERSONA CONTACTO." . $dbx->str_error."\n".$dbx->sql;
					
					} else {
						$data_cpc = array ();
						/*$data_cpc ["cpc_cpe_cod"] = mysql_insert_id ();*/
						$data_cpc ["cpc_cpe_cod"] = $cod_actual;
						//$data_cpc['cpc_cpe_cod']=$data['cpe_cod'];
						$data_cpc ['cpc_con_cod'] = $data ['con_cod'];
						$data_cpc ['cpc_pco'] = $data ['cpc_pco'];
						
						$dbx->insert ( "contactopersona_contacto" );
						
						foreach ( $data_cpc as $index => $value ) 

						{
							
							$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
						
						}
						
						if (! $dbx->insert ()) 

						{
							
							$msg_error .= "\nNo se pudo RELACIONAR la persona \nintroducida con el CONTACTO SELECCIONADO." . $dbx->str_error."\n".$dbx->sql;
						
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
				
				$objResponse->call ( "hm('mbox')" );
				
				$objResponse->clear ( "mbox", "innerHTML" );
				
				$objResponse->call ( "setTimeout('xajax_mostrar_personacontacto_asistencia(" . $data ['con_cod'] . ")', 10)" );
			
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
	
	/*if (! isset ( $data ['con_dep_cod'] ) || $data ['con_dep_cod'] == '-1')
		$mensaje .= "Seleccione un departamento.\n";*/
		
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
				
				$dbx->edit("con_tip","2");
				
				foreach ( $data as $index => $value ) 

				{
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ()) {
					
					$msg_error .= "Error al intentar modificar el contacto \n";
				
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
							
							$msg_error .= "Error al intentar modificar la CATEGORIA del contacto(Error actualización).\n";
						
						}
					} else {
						$dbx->insert ( "contact_categorie" );
						
						foreach ( $data_ccat as $index => $value ) 

						{
							$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
						
						}
						
						if (! $dbx->insert ()) {
							
							$msg_error .= "Error al intentar modificar la CATEGORIA del contacto(Error Insercion).\n";
						
						}
					}
				
				}
				break;
			case "new" :
				
				$dbx->add("con_tip","1");
				
				
				$dbx->insert ( "contacto" );
				$cod_actual=getTiempoActual();
				$dbx->add("con_cod",$cod_actual);
				$dbx->add("con_tip","1");
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ()) 

				{
					$msg_error .= "\nNo se pudo insertar una nuevo contacto.\n" . $dbx->str_error;
				
				} else {
					$data_ccat ["cc1_con_cod"] = $cod_actual;
					$data_ccat ['cc1_cca_cod'] = $data ['cca_cod'];
					
					//se guarda bien
					

					$dbx->insert ( "contact_categorie" );
					
					foreach ( $data_ccat as $index => $value ) 

					{
						
						$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->insert ()) 

					{
						$msg_error .= "\nNo se pudo insertar la CATEGORIA del contacto.\n" . $dbx->str_error;
					} else {
						/*SIN PROBLEMAS SE GUARDO*/
					}
				
				}
				
				break;
			default :
				$msg_error = "No se pudo guardar o actualizar los datos.";
				break;
		
		}
		
		if ($msg_error == "") {
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_load_asignar_participantes()', 10)" );
		
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $msg_error ) );
		
		}
	
	}
	
	return $objResponse;

}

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
	
	$my_return .= "&iquest;Desea Eliminar el contacto: $con_nom" . "?";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_eliminar_contacto_ver2($con_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", utf8_decode ( $my_return ) );
	
	$objResponse->call ( "sm('mbox',315,70)" );
	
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
	if ($dby->query ( "SELECT cpc_cod,cpc_cpe_cod FROM contactopersona_contacto WHERE cpc_con_cod=$con_cod" )) {
		while ( $dby->get () ) {
			$cpc_cod = $dby->field ( 'cpc_cod' );
			$cpc_cpe_cod = $dby->field ( 'cpc_cpe_cod' );
			if ($dbz->delete ( "contactopersona_contacto", "cpc_cod=$cpc_cod" )) {
				if (! $dbz->delete ( "contacto_persona", "cpe_cod=" . $dby->field ( 'cpc_cpe_cod' ) )) {
					$mensaje .= "No se pudo eliminar a la persona, con codigo $cpc_cpe_cod\n";
				
				}
			} else
				$mensaje .= "No se pudo eliminar la relacion entre contacto y persona, con codigo $cpc_cod\n";
		}
	}
	if ($mensaje != "")
		$objResponse->alert ( $mensaje );
	
	if ($dbx->delete ( "contact_categorie", "cc1_con_cod=" . $con_cod )) {
		
		/*********Eliminando sub categoria*************/
		$dbz->delete("contact_subcategorie","cs1_con_cod=$con_cod");
		$dbz->delete("contact_area_subarea","cas_con_cod=$con_cod");
		/**********************/
		
		if (! $dbx->delete ( "contacto", "con_cod=" . $con_cod )) {
			
			$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL contacto (Nivel2): \n" . $dbx->str_error ) );
		
		} else {
			
			$objResponse->call ( "setTimeout('xajax_load_asignar_participantes()', 10)" );
		
		}
	} else
		$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL contacto (Nivel1): \n" . $dbx->str_error ) );
	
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
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_eliminar_contactopersona($con_cod,$cpe_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
	
	$objResponse->call ( "sm('mbox',315,70)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_contactopersona" );

function del_eliminar_contactopersona($con_cod, $cpe_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (! $dbx->delete ( "contactopersona_contacto", "cpc_con_cod=$con_cod AND cpc_cpe_cod=$cpe_cod" )) {
		
		$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR A ESTA PERSONA(nivel 1): \n" . $dbx->str_error ) );
	
	} else {
		if (! $dbx->delete ( "contacto_persona", "cpe_cod=" . $cpe_cod )) {
			
			$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR A ESTA PERSONA(nivel 2): \n" . $dbx->str_error ) );
		
		} else {
			
			$objResponse->call ( "setTimeout('xajax_mostrar_personacontacto_asistencia($con_cod)', 10)" );
		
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
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_eliminar_area_contacto($con_cod,$cas_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
	
	$objResponse->call ( "sm('mbox',315,70)" );
	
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
		$objResponse->call ( "setTimeout('xajax_mostrar_personacontacto_asistencia($con_cod)', 10)" );
	
	}
	
	return $objResponse;

}
/********************************************************/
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
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_eliminar_subcategoria($con_cod,$cs1_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", utf8_decode ( $my_return ) );
	
	$objResponse->call ( "sm('mbox',315,70)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_subcategoria" );

function del_eliminar_subcategoria($con_cod,$cs1_cod) {
	
	$objResponse = new xajaxResponse ( );

	$dbz = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	$mensaje = "";


	if (! $dbz->delete ( "contact_subcategorie", "cs1_cod=$cs1_cod")) {
		$mensaje .= "- No se pudo eliminar la subcategoria que selecciono.\n";
	}
	if ($mensaje != "")
		$objResponse->alert ( $mensaje );
	
	
	$objResponse->call ( "setTimeout('xajax_mostrar_personacontacto_asistencia($con_cod)', 1)" );
	return $objResponse;

}
/*************************************************************************/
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
	
	$my_return .= "<th colspan='2'>AGREGAR AREA CONTACTO</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2' align='right'>";
	
	$my_return .= "<a href='#' onClick=\"my_submit('save_area_contacto','frm_agregar_area_contacto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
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
		$my_return .= "\n<select title='mbox' name='cas_car_cod' onChange=\"javascript:xajax_load_subarea_contacto(this.value);\">\n";
		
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
	
	$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('mbox',450,300)" );
	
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
				$my_return .= "\n<select title='mbox' name='cas_csa_cod'>\n";
				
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
	
	if($cca_cod!=-999)
	{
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
			
			$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
			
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
				$my_return .= "\n<select title='mbox' name='cs1_csc_cod' >\n";
				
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
			
			$objResponse->assign ( "mbox", "innerHTML", $my_return );
			
			$objResponse->call ( "sm('mbox',450,300)" );
		
		} else
			$objResponse->alert ( "No tiene asignado ninguna Categoria al contacto." );
	}
	else $objResponse->alert("El contacto no tiene selecionado una Categoria de Contacto.");
	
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
		
		$objResponse->call ( "hm('mbox')" );
		
		$objResponse->clear ( "mbox", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_mostrar_personacontacto_asistencia(" . $data ['cas_con_cod'] . ")', 1)" );
	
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
		
		$objResponse->call ( "hm('mbox')" );
		
		$objResponse->clear ( "mbox", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_mostrar_personacontacto_asistencia(" . $data ['cs1_con_cod'] . ")', 1)" );
	
	} 

	else 

	{
		
		$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
	
	}
	
	return $objResponse;
}
/*****************************************************/
/***********************************************************/
/***********************PREGUNTAR SI SE SELECCIONAR PERSONAS CONTACTOS**********************************************/

$xajax->registerFunction ( "conf_seleccionar_contactos" );

function conf_seleccionar_contactos($data) 
{
	
	$objResponse = new xajaxResponse ( );
	
	
	 $mensaje="";
	/*	foreach ($data as $indice=>$valor) {

			$mensaje.="Se llega con $indice => $valor \n";

		}
		$objResponse->alert($mensaje);*/
	
	$exporta = FALSE;

	if(isset($data['eas_eve_cod']))
	{
		$eas_eve_cod=$data['eas_eve_cod'];
		unset($data['eas_eve_cod']);	
	}
	$tipo_asignacion=$data['tipo_asignacion'];
	unset($data['tipo_asignacion']);
	
	if (count ( $data ) > 0)
		$exporta = TRUE;
	
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 35 == FALSE )) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para Seleeccionar Personas de Contacto!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_conf_exportacion\" id=\"frm_conf_exportacion\" onSubmit=\"return false;\">";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<span class='txt_normal'>";
		
		if(isset($eas_eve_cod))
		{
			
			
			if ($exporta)
			{
				if($tipo_asignacion==0)
					$my_return .= "&iquest;Desea asignar como PERSONAL a las  personas que seleccionado?";
				else $my_return .= "&iquest;Desea asignar como PARTICIPANTES a las  personas que seleccionado?";
			}
			else
				$my_return .= "No selecciono ninguna persona de contacto.";
		}
		else 
		{
			$exporta=FALSE;
			$my_return .= "No se pudo obtener el codigo del evento, recargue la pagina por favor.";
		}
		
		$my_return .= "</span></td></tr>";
		
		$my_return .= "<tr><td>&nbsp;";
		
		if(isset($eas_eve_cod))
		{
			
			$my_return .= "<input name='eas_eve_cod' type='hidden' value='$eas_eve_cod'>";
		}
		$my_return .= "<input name='tipo_asignacion' type='hidden' value='$tipo_asignacion'>";
		$n=1;
		foreach ( $data as $index => $valor )
		{
			$my_return .= "<input name='eas_cpe_cod_$n' type='hidden' value='$valor'>";
			$n++;
		}
		
		$my_return .= "</td></tr>";
		
		$my_return .= "<tr><td align='center'>";
		if ($exporta) {
			
			$my_return .= "<input class='btn_normal' type='button' value='Asignar' onClick=\"my_submit('save_seleccionar_contactos','frm_conf_exportacion');hm('mbox');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para EXPORTAR" ) . "\">";
			
			$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		}
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin exportar" ) . "\">";
		
		$my_return .= "<td/></tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "</form>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_decode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',315,90)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_seleccionar_contactos" );

function save_seleccionar_contactos($data) {
	$objResponse = new xajaxResponse ( );
	
	/*$mensaje="";
		foreach ($data as $indice=>$valor) {

			$mensaje.="Se llega con $indice => $valor \n";

		}
		$objResponse->alert($mensaje);*/
	
	$dbx = new MySql ( );
	$dby = new MySql ( );
	$dbt = new MySQL ()	;
	$mensaje = "";
	$tipo_asignacion=$data['tipo_asignacion'];
	unset($data['tipo_asignacion']);
	$eve_cod=$data['eas_eve_cod'];
	unset($data['eas_eve_cod']);
	$n=1;
	$no_guardados="";
	
	if($tipo_asignacion==0)
	{
		foreach ( $data as $index => $valor ) {
			$cpe_cod=$data['eas_cpe_cod_'.$n];
			if(!$dbt->get("SELECT * FROM evento_personal WHERE epe_cpe_cod=$cpe_cod AND epe_eve_cod=$eve_cod"))
			{
				$dbx->insert("evento_personal");
				
				$dbx->add("epe_cpe_cod",$cpe_cod);
				$dbx->add("epe_eve_cod",$eve_cod);
				
				if(!$dbx->insert())
				{
					$nom_persona="";
					if($dby->get("SELECT * FROM contacto_persona WHERE cpe_cod=".$cpe_cod))
						$nom_persona=$dby->field("cpe_nom")." ".$dby->field("cpe_app")." ".$dby->field("cpe_apm")."\n";
					$no_guardados.=$nom_persona."\n";
					logError("save_seleccionar_contactos","ERROR:EVENTO001","No se pudo asignar como personal a $nom_persona",$data,NULL,$dbx->str_error,$dbx->sql);
						
				}
			}
			$n++;
			
		}
	}
	else
	{
		foreach ( $data as $index => $valor ) {
			
			$cpe_cod=$data['eas_cpe_cod_'.$n];
			if(!$dbt->get("SELECT * FROM evento_asistencia WHERE eas_cpe_cod=$cpe_cod AND eas_eve_cod=$eve_cod"))
			{
				$dbx->insert("evento_asistencia");
				
				$dbx->add("eas_cpe_cod",$cpe_cod);
				$dbx->add("eas_eve_cod",$eve_cod);
				
				if(!$dbx->insert())
				{
					$nom_persona="";
					if($dby->get("SELECT * FROM contacto_persona WHERE cpe_cod=".$cpe_cod))
						$nom_persona=$dby->field("cpe_nom")." ".$dby->field("cpe_app")." ".$dby->field("cpe_apm")."\n";
					$no_guardados.=$nom_persona."\n";
					logError("save_seleccionar_contactos","ERROR:EVENTO001","No se pudo asignar como participante a $nom_persona",$data,NULL,$dbx->str_error,$dbx->sql);
						
				}
			}
			$n++;
			
		}
	}
	
	$mensaje.=$no_guardados;
	
	if ($mensaje != "")
		$objResponse->alert ( "No se pudieron seleccionar las sgtes Personas.\n$mensaje" );
	
	return $objResponse;

}




function getTiempoActual()
{
	return date("ymdHisu");
}
/*************************************************/
/***********************PREGUNTAR SI SE SELECCIONAR PERSONAS CONTACTOS**********************************************/

$xajax->registerFunction ( "conf_asignar_personal" );

function conf_asignar_personal($data) 
{
	
	$objResponse = new xajaxResponse ( );
	
	
	 $mensaje="";
	/*	foreach ($data as $indice=>$valor) {

			$mensaje.="Se llega con $indice => $valor \n";

		}
		$objResponse->alert($mensaje);*/
	
	$exporta = FALSE;

	if(isset($data['epe_eve_cod']))
	{
		$epe_eve_cod=$data['epe_eve_cod'];
		unset($data['epe_eve_cod']);	
	}
	

	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 35 == FALSE )) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para Seleeccionar Personal de Evento!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_conf_personal\" id=\"frm_conf_personal\" onSubmit=\"return false;\">";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<span class='txt_normal'>";
		
		if(isset($epe_eve_cod))
		{
			
			
			
				$my_return .= "&iquest;Desea asignar como PERSONAL a los  usuarios que selecciono?";

		}
		else 
		{
			
			$my_return .= "No se pudo obtener el codigo del evento, recargue la pagina por favor.";
		}
		
		$my_return .= "</span></td></tr>";
		
		$my_return .= "<tr><td>&nbsp;";
		
		if(isset($epe_eve_cod))
		{
			
			$my_return .= "<input name='epe_eve_cod' type='hidden' value='$epe_eve_cod'>";
		}
		$n=1;
		foreach ( $data as $index => $valor )
		{
			$my_return .= "<input name='$index' type='hidden' value='$valor'>";
			$n++;
		}
		
		$my_return .= "</td></tr>";
		
		$my_return .= "<tr><td align='center'>";
		
			
			$my_return .= "<input class='btn_normal' type='button' value='Asignar' onClick=\"my_submit('save_seleccionar_personal','frm_conf_personal');hm('mbox');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para EXPORTAR" ) . "\">";
			
			$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin exportar" ) . "\">";
		
		$my_return .= "<td/></tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "</form>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_decode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_seleccionar_personal" );

function save_seleccionar_personal($data) {
	$objResponse = new xajaxResponse ( );
	
	/*$mensaje="";
		foreach ($data as $indice=>$valor) {

			$mensaje.="Se llega con $indice => $valor \n";

		}
		$objResponse->alert($mensaje);*/
	
	$dbx = new MySql ( );
	$dby = new MySql ( );
	$dbt = new MySQL ()	;
	
	
	
	
	$mensaje = "";
	$eve_cod=$data['epe_eve_cod'];
	unset($data['epe_eve_cod']);
	
	if(isset($eve_cod))
	{
	
		$dbt->delete("evento_personal","epe_eve_cod=$eve_cod");
		
		$no_guardados="";
		foreach ( $data as $index => $valor ) {
			
			if (preg_match ( "/(epe_usu_cod_norm_)/i", $index )) 
			{			
			
				$usu_cod=$valor;
				if(!$dbt->get("SELECT * FROM evento_personal WHERE epe_usu_cod_=$usu_cod AND epe_eve_cod=$eve_cod"))
				{
					$dbx->insert("evento_personal");
					
					$dbx->add("epe_usu_cod",$usu_cod);
					$dbx->add("epe_eve_cod",$eve_cod);
					
					if(!$dbx->insert())
					{
						$nom_persona="";
						if($dby->get("SELECT * FROM seg_usuarios WHERE usu_cod=".$usu_cod))
							$nom_persona=$dby->field("usu_nom")." ".$dby->field("usu_app")." ".$dby->field("usu_apm")."\n";
						
						$no_guardados.=$nom_persona." -->".$dbx->str_error.".\n";
							
					}
				}
			}
			
		}
		
		
		if ($no_guardados != "")
			$no_guardados.= "No se pudieron asignar como personal los sgtes Usuarios.\n$no_guardados" ;
		
		foreach ( $data as $index => $valor ) {
			
			if (preg_match ( "/(epe_usu_cod_res)/i", $index )) 
			{			
			
				
					$dbx->update("evento_personal","epe_cod=1");
					
					$dbx->edit("epe_res",1);
					
					
					if(!$dbx->update())
					{
						
						
						
						$no_guardados="- No se pudieron guardar como personal algunos contactos.\n";
							
					}
				
				
			}
			
		}
		
		$mensaje.=$no_guardados;
		
		if ($mensaje != "")
			$objResponse->alert ( "No se pudieron asignar como personal los sgtes Usuarios.\n$mensaje" );
	}
	else $objResponse->alert ( "Lo sentimos pero no se pudo obtener datos del evento para poder guardar el personal que selecciono." );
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

?>