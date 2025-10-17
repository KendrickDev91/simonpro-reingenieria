<?php

include 'ProyectoHitoDocumento.php';

class ProyectoHito {
	
	
	
	function ProyectoHito() {
	
	}
	
	function actualizarHitos($objResponse, $pro_cod) {
		
		$dbx = new MySql ( );
		$dby = new MySql ( );
		$dbu = new MySQL ( );
		$dbt = new MySQL ( );
		$dbr = new MySQL ( );
		$proyectohito = new ProyectoHito ( );
		
		if ($dbr->query ( "SELECT hit_cod FROM hito WHERE hit_pro_cod=$pro_cod" )) {
			
			while ( $dbr->get () ) {
				$cod_hitos = $dbr->field ( 'hit_cod' );
				
				/********NIVEL 1*****/
				if ($dbt->get ( "SELECT ni1_cod,ni1_lba FROM nivel1 WHERE ni1_pro_cod=$pro_cod" )) {
					$ni1_cod = $dbt->field ( 'ni1_cod' );
					$ni1_lba = $dbt->field ( 'ni1_lba' );
					$proyectohito->generarNuevosHitos ( $objResponse, $dbu,  $ni1_cod, $ni1_lba, 1, $cod_hitos );
				}
				/********NIVEL 2*****/
				if ($dbx->query ( "SELECT n2.`ni2_cod`,n2.`ni2_lba`,pc.`pci_nom` FROM nivel2 n2, proyecto_ciclo pc WHERE n2.`ni2_pro_cod`=" . $pro_cod . " AND pc.`pci_cod`=n2.`ni2_pci_cod` ORDER BY n2.`ni2_pci_cod`" )) {
					
					while ( $dbx->get () ) {
						
						$ni2_cod = $dbx->field ( 'ni2_cod' );
						
						$ni2_lba = $dbx->field ( 'ni2_lba' );
						

						$proyectohito->generarNuevosHitos ( $objResponse, $dbu,  $ni2_cod, $ni2_lba, 2, $cod_hitos );
						
						/********NIVEL 3*****/
						if ($dby->query ( "SELECT n3.`ni3_cod`,n3.`ni3_lba` FROM nivel3 n3 WHERE n3.`ni3_ni2_cod`=$ni2_cod ORDER BY n3.`ni3_cod`" )) {
							
							while ( $dby->get () ) {
								$ni3_cod = $dby->field ( 'ni3_cod' );
								$ni3_lba = $dby->field ( 'ni3_lba' );
								$proyectohito->generarNuevosHitos ( $objResponse, $dbu,  $ni3_cod, $ni3_lba, 3, $cod_hitos );
							}
						}
					
					}
				}
			
			}
		}
	
	}
	
	/*
	pregunto cuantos hitos hay
	dentro el while recorro y pregunto si existe, si no existe que se cree con un insert
	* 
	* */
	function panelObjetivoGral($objResponse, $pro_cod, $orden_nivel, $cod_hito_nivel = -1) {
		$my_return = "";
		switch ($orden_nivel) {
			case "nivel1" :
				$num_nivel = 1;
				break;
			case "nivel2" :
				$num_nivel = 2;
				break;
			case "nivel3" :
				$num_nivel = 3;
				break;
			default :
				$num_nivel = 0;
				break;
		}
		if ($num_nivel == 0) {
			$msg = "No se pudo reconocer el nivel que se desea MOSTRAR_$orden_nivel";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\"$msg\")', 1)" );
			
			return $my_return;
		
		} else {
			
			//verificamos que el proyecto exista
			$titulo_session="";
			if(isset($_SESSION ["TITULO_ACTUAL"]) )
				$titulo_session=$_SESSION ["TITULO_ACTUAL"] ;
			$_SESSION ["nivel_nix_cod"] = $titulo_session;
				
			$dbx = new MySql ( );
			$dby = new MySql ( );
			if ($dbx->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=" . $pro_cod )) {
				
				$my_return .= "<table width='95%' border='0' class='table'>\n";
				
				$my_return .= "<tr>";
				
				switch ($num_nivel) {
					case 1 :
						$my_return .= "<th align='left' width='90%'>OBJETIVO GENERAL</th>";
						break;
					case 2 :
						$my_return .= "<th align='left' width='90%'>RESULTADO INTERMEDIO " . $titulo_session . "</th><th>";
						if ($cod_hito_nivel != - 1) {
							if (check_access_opc ( 80 ) == TRUE && esHitoEditable($pro_cod)) {
								$my_return .= "<img src='images/desplegar.jpg' border='0' width='13px' height='13px'  onClick=\"xajax_edit_objetivo_gral($pro_cod,'nivel3',true,$cod_hito_nivel);\" onMouseOver=\"" . get_my_tiptext ( "Adicionar un nuevo Indicador a este Objetivo especifico." ) . "\"/>&nbsp;&nbsp;&nbsp;&nbsp;";
							}
							if (check_access_opc ( 81 ) == TRUE && esHitoEditable($pro_cod)) {
								$my_return .= "<img src='images/editar.gif' border='0' width='13px' height='13px'  onClick=\"xajax_edit_objetivo_gral($pro_cod,'nivel2',false,$cod_hito_nivel);\" onMouseOver=\"" . get_my_tiptext ( "Editar este Resultado Intermedio." ) . "\"/>&nbsp;&nbsp;&nbsp;&nbsp;";
							}
							if (check_access_opc ( 82 ) == TRUE && esHitoEditable($pro_cod)) {
								$my_return .= "<img src='images/eliminar.gif' border='0' width='13px' height='13px'  onClick=\"xajax_conf_del_obj_gralespres($pro_cod,'nivel2','$cod_hito_nivel');\" onMouseOver=\"" . get_my_tiptext ( "Eliminar este Resultado Intermedio." ) . "\"/></th>";
							}
						}
						break;
					case 3 :
						$my_return .= "<th align='left' width='90%'>INDICADOR " . $titulo_session . "</th><th>";
						if ($cod_hito_nivel != - 1) {
							
							if (check_access_opc ( 86 ) == TRUE && esHitoEditable($pro_cod)) {
								$my_return .= "<img src='images/editar.gif' border='0' width='13px' height='13px'  onClick=\"xajax_edit_objetivo_gral($pro_cod,'nivel3',false,$cod_hito_nivel);\" onMouseOver=\"" . get_my_tiptext ( "Editar este Indicador." ) . "\"/>&nbsp;&nbsp;&nbsp;&nbsp;";
							}
							if (check_access_opc ( 87 ) == TRUE && esHitoEditable($pro_cod)) {
								$my_return .= "<img src='images/eliminar.gif' border='0' width='13px' height='13px'  onClick=\"xajax_conf_del_obj_gralespres($pro_cod,'nivel3','$cod_hito_nivel');\" onMouseOver=\"" . get_my_tiptext ( "Eliminar este Indicador." ) . "\"/></th>";
							}
						}
						break;
				}
				
				$my_return .= "</tr>";
				
				$my_return .= "</table>";
				
				$my_return .= "<table width='95%' border='0' class='table'>\n";
				
				if (($num_nivel == 2 || $num_nivel == 3) && $cod_hito_nivel != - 1)
					$codi_hito_sql = " AND n1.ni" . $num_nivel . "_cod=$cod_hito_nivel ";
				else
					$codi_hito_sql = "";
				
				$my_query = "SELECT n1.*,u.`uni_nom` FROM nivel" . $num_nivel . " n1,unidad u WHERE n1.ni" . $num_nivel . "_pro_cod=$pro_cod AND u.`uni_cod`=n1.`ni" . $num_nivel . "_uni_cod`" . $codi_hito_sql;
				
				if ($dbx->query ( $my_query )) 

				{
					while ( $dbx->get () ) 

					{
						$ni1_cod = $dbx->field ( "ni" . $num_nivel . "_cod" );
						
						$ni1_ind = $dbx->field ( "ni" . $num_nivel . "_ind" );
						$ni1_obs = $dbx->field ( "ni" . $num_nivel . "_obs" );
						$ni1_lba = $dbx->field ( "ni" . $num_nivel . "_lba" );
						
						$uni_nom = $dbx->field ( "uni_nom" );
						
						if ($num_nivel != 3) {
							$ni1_obj = $dbx->field ( "ni" . $num_nivel . "_obj" );
							
							$my_return .= "<tr><td align='center' width='100px'><strong>Objetivo:</strong></td><td>";
							
							$my_return .= $ni1_obj;
							
							$my_return .= "</td></tr>";
						}
						
						$my_return .= "<tr><td align='center' width='100px'><strong>Indicadores:</strong></td><td>";
						
						$my_return .= $ni1_ind;
						
						$my_return .= "</td></tr>";
						
						$my_return .= "<tr><td align='center' width='100px'><strong>Observacion:</strong></td><td>";
						
						$my_return .= $ni1_obs;
						
						$my_return .= "</td></tr>";
						
						$my_return .= "<tr><td align='center' width='100px'><strong>Linea Base:</strong></td><td>";
						
						$my_return .= round ( $ni1_lba, 2 );
						
						$my_return .= "</td></tr>";
						
						$my_return .= "<tr><td align='center' width='100px'><strong>Unidad:</strong></td><td>";
						
						$my_return .= $uni_nom;
						
						$my_return .= "</td></tr>";

						if ($num_nivel == 2) {
							$ni2_pci_cod = $dbx->field ( "ni" . $num_nivel . "_pci_cod" );
							$my_return .= "<tr><td align='center' width='100px'><strong>Fase:</strong></td><td>";
							
							if ($dby->query ( "SELECT * FROM proyecto_ciclo ORDER 	BY pci_nom ASC" )) 
							{
								while ( $dby->get () ) 
								{
									if ($dby->field ( "pci_cod" ) == $ni2_pci_cod) {
										$my_return .= $dby->field ( "pci_nom" );
										break;
									}
								}
							
							} else $my_return .= "No existen CICLOS disponibles.";
							$my_return .= "</td></tr>";
						}
					}
				
				} else {
					$my_return .= "<tr><td>No se tiene los datos relativos a este Proyecto</td></tr>";
				
				}
				
				$my_return .= "</table>";
				
				if (isset ( $ni1_cod )) {
					/**********Actualizando HITOS************/
					/*$dbf = new MySQL ( );
					if ($dbf->query ( "SELECT hit_cod FROM hito WHERE hit_pro_cod=$pro_cod" )) {
						while ( $dbf->get () ) {
							$this->generarNuevosHitos ( $objResponse, $dbx, $pro_cod, $ni1_cod, $ni1_lba, $num_nivel, $dbf->field ( 'hit_cod' ) );
						}
					}*/
					
					/****************************************/
					$my_return .= $this->getHitos ( $dbx, $pro_cod, $ni1_cod, $num_nivel, $cod_hito_nivel );
				}
			
			} else {
				
				$my_return .= "No se encontraron los datos de proyecto necesarios para cargar la parte de documentos";
			
			}
			
			return $my_return;
		}
		
	}
	
	/**
	 *Crea nuevos hitos si es que se agregaron mas  hitos en el panel principal 
	 */
	function generarNuevosHitos($objResponse, $dbx,  $niv_cod, $ni1_lba, $num_nivel, $cod_hito_nivel = -1) {
		$mensaje = "";
		
		$cod_uni = $dbx->getval ( "cod_uni", "SELECT n1.`ni" . $num_nivel . "_uni_cod` AS cod_uni FROM nivel" . $num_nivel . " n1 WHERE n1.`ni" . $num_nivel . "_cod`=$niv_cod" );
		if (isset ( $cod_uni ) && $cod_uni != "") 
		{
			
			$miconsulta = "SELECT n" . $num_nivel . "h_ni" . $num_nivel . "_cod FROM nivel" . $num_nivel . "_hito 
			WHERE n" . $num_nivel . "h_ni" . $num_nivel . "_cod=$niv_cod AND n" . $num_nivel . "h_hit_cod=" . $cod_hito_nivel;
			
			if (! $dbx->query ( $miconsulta ) && $cod_hito_nivel != - 1) {
				
				$data ["n" . $num_nivel . "h_ni" . $num_nivel . "_cod"] = $niv_cod;
				$data ["n" . $num_nivel . "h_hit_cod"] = $cod_hito_nivel;
				$data ["n" . $num_nivel . "h_uni_cod"] = $cod_uni;
				if (isset ( $ni1_lba ))
					$data ["n" . $num_nivel . "h_lba"] = $ni1_lba;
					
				$dbx->insert ( "nivel" . $num_nivel . "_hito" );
				
				foreach ( $data as $index => $value ) 
				{
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				}
				
				if (! $dbx->insert ()) 
				{
					$mensaje .= "\nNo se pudo generar o actualizar HITOS para esta operación\n$num_nivel\n" . $dbx->sql . "\n" . $dbx->str_error . "\n" . $miconsulta;
				} else {
					//$mensaje .="Se guarda bien";

				}
			} else {
				
				if (isset ( $ni1_lba )) {
					$data ["n" . $num_nivel . "h_lba"] = $ni1_lba;
					$data ["n" . $num_nivel . "h_uni_cod"] = $cod_uni;
					$dbx->update ( "nivel" . $num_nivel . "_hito", "n" . $num_nivel . "h_hit_cod=" . $cod_hito_nivel . " AND n" . $num_nivel . "h_ni" . $num_nivel . "_cod=" . $niv_cod );
					foreach ( $data as $index => $value ) {
						$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
					}
					if (! $dbx->update ()) {
						$mensaje .= "Error al actualizar la LINEA BASE de un hito.\n" . $dbx->sql;
					} else {
						//$mensaje .="Se actualza bien";
					}
				} else
					$objResponse->alert ( "No existe linea base para asignar a los hitos." );
			}
		
		}
		
	
		if ($mensaje == "") {
			//se guarda bien
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $mensaje ) );
		
		}
	
	}

	
	function getHitos($dbx, $pro_cod, $nivel_cod, $num_nivel) {
		$my_return = "";
		$my_return .= "<table width='95%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th align='left' width='100%'>HITOS</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		$my_return .= "<table width='95%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		$my_return .= "<th>LINEA BASE</th>";
		$my_return .= "<th>META</th>";
		$my_return .= "<th>RESULTADO</th>";
		if ($num_nivel == 3) {
			$my_return .= "<th onMouseOver=\"" . get_my_tiptext ( "CUMPLE" ) . ";\">C&nbsp;</th>";
			$my_return .= "<th onMouseOver=\"" . get_my_tiptext ( "NO CUMPLE" ) . ";\">NC</th>";
			$my_return .= "<th onMouseOver=\"" . get_my_tiptext ( "PARCIAL" ) . ";\">P&nbsp;</th>";
		}
		$my_return .= "<th>OBSERVACIÓN</th>";
		if ($num_nivel == 3)
			$my_return .= "<th>RECOMENDACIÓN</th>";
		$my_return .= "<th>UNIDAD</th>";
		$my_return .= "<th>FECHA</th>";
		
		$codigo_de_validacion = 84;
		if ($num_nivel == 3)
			$codigo_de_validacion = 85;
		
		if (check_access_opc ( $codigo_de_validacion ) == TRUE) 

		{
			$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
		
		}
		
		$my_return .= "</tr>";
		
		$my_query = "SELECT n1.*,u.`uni_nom`,h.`hit_fec`
				FROM nivel" . $num_nivel . "_hito n1,unidad u, hito h
				WHERE n1.`n" . $num_nivel . "h_ni" . $num_nivel . "_cod`=$nivel_cod AND u.`uni_cod`=n1.`n" . $num_nivel . "h_uni_cod` AND h.`hit_cod`=n1.`n" . $num_nivel . "h_hit_cod`
				ORDER BY h.`hit_fec` ASC";
		
		if ($dbx->query ( $my_query )) {
			
			$n = 1;
			
			while ( $dbx->get () ) {
				$n1h_ni1_cod = $dbx->field ( "n" . $num_nivel . "h_ni" . $num_nivel . "_cod" );
				$n1h_hit_cod = $dbx->field ( "n" . $num_nivel . "h_hit_cod" );
				$n1h_lba = $dbx->field ( "n" . $num_nivel . "h_lba" );
				$n1h_met = $dbx->field ( "n" . $num_nivel . "h_met" );
				$n1h_res = $dbx->field ( "n" . $num_nivel . "h_res" );
				$n1h_obs = $dbx->field ( "n" . $num_nivel . "h_obs" );
				if ($num_nivel == 3) {
					$n1h_rec = $dbx->field ( "n" . $num_nivel . "h_rec" );
					$n1h_cum = $dbx->field ( "n" . $num_nivel . "h_cum" );
					
					if (! isset ( $n1h_rec ))
						$n1h_rec = "";
					if (! isset ( $n1h_cum ))
						$n1h_cum = "0";
					
					$cumple = "";
					$nocumple = "";
					$parcial = "";
					switch ($n1h_cum) {
						case "1" :
							$cumple = "X";
							$nocumple = "";
							$parcial = "";
							break;
						case "2" :
							$cumple = "";
							$nocumple = "X";
							$parcial = "";
							break;
						case "3" :
							$cumple = "";
							$nocumple = "";
							$parcial = "X";
							break;
						default :
							$cumple = "";
							$nocumple = "";
							$parcial = "";
							break;
					}
				}
				$uni_nom = $dbx->field ( "uni_nom" );
				$hit_fec = $dbx->field ( "hit_fec" );
				
				$my_return .= "<tr id='n" . $num_nivel . "h_hit_cod'" . $n1h_hit_cod . ">";
				
				$my_return .= "<td align='center'>" . $n . "</td>";
				
				$my_return .= "<td align='center'>" . round ( $n1h_lba, 2 ) . "</td>";
				
				$my_return .= "<td align='center'>" . round ( $n1h_met, 2 ) . "</td>";
				
				$my_return .= "<td align='center'>" . round ( $n1h_res, 2 ) . "</td>";
				
				if ($num_nivel == 3) {
					$my_return .= "<td align='center'>" . $cumple . "</td>";
					$my_return .= "<td align='center'>" . $nocumple . "</td>";
					$my_return .= "<td align='center'>" . $parcial . "</td>";
				}
				
				$my_return .= "<td align='center'>" . ($n1h_obs) . "</td>";
				
				if ($num_nivel == 3)
					$my_return .= "<td align='center'>" . $n1h_rec . "</td>";
				
				$my_return .= "<td align='center'>" . $uni_nom . "</td>";
				
				$my_return .= "<td align='center'>" . formatoFechaBoliviano ( $hit_fec ) . "</td>";
				
				if (check_access_opc ( $codigo_de_validacion ) == TRUE) 

				{
					if ($num_nivel == 3) {
						
						$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el HITO " . $hito_num ) . "\" 
							onclick='xajax_edit_hito($pro_cod,$n1h_ni1_cod,$n1h_hit_cod,\"$uni_nom\",\"$hit_fec\",$n,$num_nivel,\"$n1h_cum\");'><img src='images/editar.gif' border='0' /></span>";
					} else {
						
						$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el HITO " . $hito_num ) . "\" 
							onclick='xajax_edit_hito($pro_cod,$n1h_ni1_cod,$n1h_hit_cod,\"$uni_nom\",\"$hit_fec\",$n,$num_nivel);'><img src='images/editar.gif' border='0' /></span>";
					}
					
					$my_return .= "<td class='tdCenter'>$link_modificar</td>";
				
				}
				
				$my_return .= "</tr>";
				
				$n ++;
			
			}
		
		} else {
			
			$my_return .= "<tr><td>No se tiene hitos asignados.</td></tr>";
		
		}
		
		$my_return .= "</table>";
		return $my_return;
	}
	
	function panelNUmeroHitos2($objResponse, $pro_cod) {
		
		$my_return = "";
		
		//verificamos que el proyecto exista
		

		$dbx = new MySql ( );
		$dbz = new MySql ( );
		if ($dbx->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=" . $pro_cod )) {
			
			//cargamos la planificacion del financiamiento
			
			
			$numero_aprobaciones=$dbz->getval("pro_ver_hit","SELECT pro_ver_hit FROM proyecto WHERE pro_cod=$pro_cod");
			if(isset($numero_aprobaciones) && $numero_aprobaciones!="" )
			{
				if(intval($numero_aprobaciones)>0)
				{
					for($i=1;$i<=$numero_aprobaciones;$i++)
					{
						if($numero_aprobaciones==$i)
							$my_return .= "<a href='misreportes/informe_procesado.php?d=6&pc=$pro_cod&nhv=0&uc=".$_SESSION["usuario"]["usu_cod"]."' target='_blank' class='mi_a' style='font-size:12'>AprobaciónNº-$i(Vigente)<img src='images/seg_opciones.gif' border='0'width='11' height='16' /></a>&nbsp;&nbsp;";
						else $my_return .= "<a href='misreportes/informe_procesado.php?d=6&pc=$pro_cod&nhv=$i&uc=".$_SESSION["usuario"]["usu_cod"]."' target='_blank' class='mi_a' style='font-size:12'>AprobaciónNº-$i<img src='images/seg_opciones.gif' border='0'width='11' height='16' /></a>&nbsp;&nbsp;";
					}
				}
				else $my_return .="No se disponen de aprobaciones disponibles.";
			}
			else $my_return .="No se disponen de aprobaciones disponibles.";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th align='left' width='90%'>HITOS</th>";
			if (check_access_opc ( 74 ) == TRUE && esHitoEditable($pro_cod)) 

			{
			
				$my_return .= "<td align='right'><input onClick=\"xajax_edit_num_hitos(0,$pro_cod,0,0,0);\" align='right' class='my_button' type='button' value='Agregar (+)' /></td>";
			
			}
			$my_return .= "</tr>";
			
			$my_return .= "</table>";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<tr >";
			
			$my_return .= "<th width='80px'>N&deg;</th>\n";
			
			$my_return .= "<th width='80px'>N&deg; de Pago</th>\n";
			
			$my_return .= "<th>FECHAS META</th>";
			
			if (check_access_opc ( 75 ) == TRUE && esHitoEditable($pro_cod)) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
			
			}
			
			if (check_access_opc ( 76 ) == TRUE && esHitoEditable($pro_cod)) 

			{
				
				$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
			
			}
			
			$my_return .= "</tr>";
			
			$my_query = "SELECT h.hit_cod,h.hit_num,h.hit_fec,h.hit_npa FROM hito h WHERE h.hit_pro_cod=$pro_cod ORDER BY h.hit_fec ASC";
			
			if ($dbx->query ( $my_query )) 

			{
				
				$n = 1;
				
				while ( $dbx->get () ) 

				{
					
					$hito_num = $dbx->field ( "hit_num" );
					
					$hito_fecha = $dbx->field ( "hit_fec" );
					
					$hito_cod = $dbx->field ( "hit_cod" );
					
					$hito_npago = $dbx->field ( "hit_npa" );
					if(!isset($hito_npago))
						$hito_npago=$hito_num;
					
					$my_return .= "<tr id='fin_cod_'" . $pro_cod . "   onMouseOver=\"mOver(this);\"  onMouseOut=\"mOut(this);\" onClick=\"mOverSelect(this); xajax_load_documentosHITOS($hito_cod,$pro_cod,$hito_num)\" >";
					
					$my_return .= "<td align='center'>" . $hito_num . "</td>";
					
					$my_return .= "<td align='center'>" . $hito_npago . "</td>";
									
					
					$my_return .= "<td align='center'>" . formatoFechaBoliviano ( $hito_fecha ) . "</td>";
					
					if (check_access_opc ( 75 ) == TRUE && esHitoEditable($pro_cod)) 

					{
						
						$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el HITO " . $hito_num ) . "\" onclick='xajax_edit_num_hitos($hito_cod,$pro_cod,$hito_num,\"$hito_fecha\",$hito_npago);'><img src='images/editar.gif' border='0' /></span>";
						
						$my_return .= "<td class='tdCenter'>$link_modificar</td>";
					
					}
					
					if (check_access_opc ( 76 ) == TRUE && esHitoEditable($pro_cod)) 

					{
						
						$link_eliminars = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar el HITO " . $hito_num ) . "\" onclick='xajax_conf_del_hito($pro_cod,$hito_cod,$hito_num);'><img src='images/eliminar.gif' border='0' /></span>";
						
						$my_return .= "<td class='tdCenter'>$link_eliminars</td>";
					
					}
					
					$my_return .= "</tr>";
					
					$n ++;
				
				}
				
				$my_return .= "<tr>";
			
			} else {
				
				$my_return .= "<tr><td>No se tiene los datos relativos a este Proyecto</td></tr>";
			
			}
			
			$my_return .= "</table>";
			
			
			$my_return .= "<div id=\"divDocumentosHito\"></div>";
			
			
			
		
		} else {
			
			$my_return .= "No se encontraron los datos de proyecto necesarios para cargar la parte de documentos";
		
		}
		
		$objResponse->assign ( "content_div_hitos", "innerHTML", $my_return );
		
		return $objResponse;
	}
	
	function actualizarHitoPorcentajeFisico($pro_cod, $objResponse) {
		$dbx = new MySql ( );
		$dby = new MySql ( );
		//$dbz = new MySql ( );
		/*
		if($dbz->query("select pro_cod from proyecto"))
		{
			while($dbz->get())
			{*/
		
		$resultados=0;
		$contadorResultados=0;
		$query_main="SELECT  n3.`ni3_cod` FROM nivel3 n3
				WHERE n3.`ni3_pro_cod`=".$pro_cod;
		if($dby->query($query_main))
		{
			while ($dby->get())
			{
				$query="SELECT  nh.`n3h_ni3_cod`,nh.`n3h_hit_cod`,nh.`n3h_met`,nh.`n3h_res` FROM nivel3_hito nh
				WHERE nh.`n3h_ni3_cod`=".$dby->field("ni3_cod");
				$sumMetaIndividual=0;
				$sumMetaResIndividual=0;
				$resultadoTemp=0;
				if($dbx->query($query))
				{
					while ( $dbx->get () ) 
					{
						$n3_met = $dbx->field ( 'n3h_met' );
						$n3_res = $dbx->field ( 'n3h_res' );
						if(!isset($n3_met) || $n3_met=="")
							$n3_met=0;
						if(!isset($n3_res) || $n3_res=="")
							$n3_res=0;
						$sumMetaIndividual+=$n3_met;
						$sumMetaResIndividual+=$n3_res;
					}
				}
				else if($dbx->str_error!="")
					logError("actualizarHitoPorcentajeFisico","ERROR:PROYHITO009","Error al recorrer los hitos nivel 3",NULL,NULL,$dbx->str_error,$dbx->sql);
				
				if($sumMetaIndividual==0)
					$resultadoTemp=0;
				else $resultadoTemp=$sumMetaResIndividual*100/$sumMetaIndividual;
				$resultados+=$resultadoTemp;
				$contadorResultados++;
				
			}
		}
		else if($dby->str_error!="")
			logError("actualizarHitoPorcentajeFisico","ERROR:PROYHITO009","Error al recorrer los hitos nivel 3",NULL,NULL,$dby->str_error,$dby->sql);
		
		
		
				
		if($contadorResultados==0)
			$resultado_final_niv3=0;
		else $resultado_final_niv3=$resultados/$contadorResultados;
		
		if($resultado_final_niv3>100)
			$resultado_final_niv3=100;

		//$objResponse->alert("Porcentaje proyecto:$resultado_final_niv3");
		/***********************ACTUALIZANDO PORCENTAJE FISICO EN DB**********************************/
		$dbx->update ( "proyecto", "pro_cod=" . $pro_cod );
		$data_porcent ['pro_fis'] = $resultado_final_niv3;
		foreach ( $data_porcent as $index => $value )
			$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
		if (! $dbx->update ()) {
			$msg="No se pudo actualizarlos PORCENTAJE FISICO.";
			logError("actualizarHitoPorcentajeFisico","ERROR:PROYHITO008",$msg,NULL,$objResponse,$dbx->str_error,$dbx->sql);
		} else {
			//$objResponse->alert("Se actualizo porcentaje  FISICO todo bien y en orden");
		}
			/*}}*/
		return $objResponse;
	
	}
	
	function reformulardatosHito($pro_cod)
	{
		$mensaje="";
		$dbr=new MySQL();
		$dbr->update("proyecto","pro_cod=$pro_cod");
		$dbr->edit("pro_edi","1");
		if(!$dbr->update())
		{
			$mensaje.=" -No se pudo habilitar la reformulación del proyecto\n";
		}
		return $mensaje;
	}
	function  aprobarDatosHito($pro_cod)
	{
		$mensaje="";
		$dbx=new MySQL();
		$ver_hito=$dbx->getval("pro_ver_hit","SELECT pro_ver_hit FROM proyecto WHERE pro_cod=$pro_cod");
		if(!isset($ver_hito) || $ver_hito=="")
			$mensaje="- No se pudo obtener la versión del historia de hitos para este proyecto\n";
		else
		{
			$ver_hito=intval($ver_hito)+1;
			if($dbx->query("SELECT * FROM hito WHERE hit_pro_cod=$pro_cod"))
			{
				
				while ($dbx->get())
				{
					$mensaje_temp=$this->clonarDatosHito($dbx->fields,"hito_historial","hit_ver",$ver_hito);
					if($mensaje_temp!="")
					{
						$mensaje.="- Ocurrio un error al intentar guardar el historial de fechas meta hitos.\n".$mensaje_temp;
						logError("aprobarDatosHito","ERROR:PROYECTO080","$mensaje_temp",NULL,NULL,$dbx->str_error,$dbx->sql);
						break;
					}
				}
			}
			else $mensaje="- No existen hitos a ser guardados en el historial de hitos.\n";
			
			
			$mensaje_1=$this->recorreHitos($pro_cod,"1",$ver_hito);
			$mensaje_2=$this->recorreHitos($pro_cod,"2",$ver_hito);
			$mensaje_3=$this->recorreHitos($pro_cod,"3",$ver_hito);
			
			$mensaje.=$mensaje_1.$mensaje_2.$mensaje_3;
			
			if($mensaje!="")
			{
				$this->borrarIngresados($ver_hito);
				logError("aprobarDatosHito","XXXX","borrando ingresados 001");
			}
			else
			{
				
				$dbr=new MySQL();
				$dbr->update("proyecto","pro_cod=$pro_cod");
				$dbr->edit("pro_ver_hit","$ver_hito");
				$dbr->edit("pro_edi","0");
				if(!$dbr->update())
				{
					$mensaje.=" -No se pudo actualizar la versión de aprobación de HITO version=$ver_hito.";
					logError("aprobarDatosHito","ERROR:PROYECTO081","$mensaje",NULL,NULL,$dbr->str_error,$dbr->sql);
					$this->borrarIngresados($ver_hito);
				}
				
			}
		}
		
		return $mensaje;
	}
	function borrarIngresados($ver_hito)
	{
		$dbr=new MySQL();
		$dbr->query("SET FOREIGN_KEY_CHECKS=0");
		$dbr->delete("nivel3_hito_historial","n3h_ver=$ver_hito");
			
		$dbr->delete("nivel2_hito_historial","n2h_ver=$ver_hito");
		$dbr->delete("nivel1_hito_historial","n1h_ver=$ver_hito");
		
		$dbr->delete("nivel3_historial","ni3_ver=$ver_hito");
		$dbr->delete("nivel2_historial","ni2_ver=$ver_hito");
		$dbr->delete("nivel1_historial","ni1_ver=$ver_hito");
		
		$dbr->delete("hito_historial","hit_ver=$ver_hito");
		$dbr->close();
	}
	
	function recorreHitos($pro_cod,$num_nivel1,$ver_hito)
	{
		ini_set('max_execution_time', 300); //300 seconds = 5 minutes
		$dbr=new MySQL();
		$mensaje="";
		
		
		$datos=array();
		if($dbr->query("SELECT * FROM nivel".$num_nivel1." WHERE ni".$num_nivel1."_pro_cod=$pro_cod"))
		{
			
			while($dbr->get())
			{
				$fila_datos=array();
				foreach ( $dbr->fields as $index => $value ) 
				{
					if (! is_integer ( $index )) 
					{
						$fila_datos[$index]=$value;
					}
				}
				$datos[]=$fila_datos;
				
			}
		}
		foreach ($datos as $index=>$valor)
		{
			$nix_cod=$valor["ni".$num_nivel1."_cod"];
			$mensaje_temp=$this->clonarDatos($dbr,$valor,"nivel".$num_nivel1."_historial","ni".$num_nivel1."_ver",$ver_hito,$num_nivel1);
			if($mensaje_temp!="")
			{
				$mensaje.="- Ocurrio un error al intentar guardar el historial del nivel".$num_nivel1.".\n".$mensaje_temp;
				break;
			}
			else
			{
				
				if($dbr->query("SELECT * FROM nivel".$num_nivel1."_hito WHERE n".$num_nivel1."h_ni".$num_nivel1."_cod=$nix_cod"))
				{
					while ($dbr->get())
					{
						$mensaje_temp=$this->clonarDatos($dbr,$dbr->fields,"nivel".$num_nivel1."_hito_historial","n".$num_nivel1."h_ver",$ver_hito,$num_nivel1);
						if($mensaje_temp!="")
						{
							$mensaje.="- Ocurrio un error al intentar guardar el historial del Nivelhito $num_nivel1 .\n".$mensaje_temp;
							break;
						}
					}
				}
			}
		}
		
		
		ini_set('max_execution_time', 60); //300 seconds = 5 minutes
		return $mensaje;
	}
	function clonarDatos($dbt,$data,$tabla,$campo_historial,$version,$num_nivel1=-1)
	{
		//$dbt=new MySQL();
		$dbt->insert($tabla);
		
		foreach ($data as $campo=>$valor)
		{
			if(isset($valor) && $valor!="")
				$dbt->add("$campo",htmlentities ( utf8_decode ( $valor ) ));
		}
		$dbt->add($campo_historial,$version);
		$ok="";
		if(!$dbt->insert())
		{
			
			$ok = $dbt->str_error;
			logError("clonarDatos","ERROR:PROYECTO082","Error al clonar datos de aprobacion",NULL,NULL,$dbt->str_error,$dbt->sql);
		}else{
			
		}
		return $ok;
	}
	
	function clonarDatosHito($data,$tabla,$campo_historial,$version)
	{
		$usuario=getNombreUsuarioActual($_SESSION['usuario']["usu_cod"]);
		$dbt=new MySQL();
		$dbt->insert($tabla);
		$dbt->add("hit_fre",date("Y-m-d H:i:s"));
		$dbt->add("hit_use",htmlentities ( utf8_decode ( $usuario ) ));
		foreach ($data as $campo=>$valor)
		{
			if(isset($valor) && $valor!="")
				$dbt->add("$campo",htmlentities ( utf8_decode ( $valor ) ));
		}
		$dbt->add($campo_historial,$version);
		$ok="";
		if(!$dbt->insert())
		{
			$ok = $dbt->str_error;
			logError("clonarDatosHito","ERROR:PROYECTO083","Error al clonar datos hito en aprobacion",NULL,NULL,$dbt->str_error,$dbt->sql);
		}
		return $ok;
	}
	

}

?>