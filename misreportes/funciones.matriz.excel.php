<?php

function getarbolHitosExcel($objPHPExcel, $pro_cod,$pos_Header=1,$pos_ascii = 65) {
		
		$contador_res_inter = 1;
		$dbx = new MySql ( );
		$dby = new MySql ( );
		
		$hitosS=getHitosArray($dbx,$pro_cod);
		$numero_dehitos=count($hitosS);
		
		if (! isset ( $numero_dehitos ) || $numero_dehitos == "")
			$numero_dehitos = 0;
		$data_ni1_temp = array ();

		setAnchosHitos($objPHPExcel,$pos_ascii,$hitosS);
		setTitulosHitos($objPHPExcel,$pos_ascii,$pos_Header,$hitosS);
		
		$pos_Header++;
		
		setBordesTemp($objPHPExcel,"OBJETIVO GENERAL",$pos_ascii,$pos_Header,2,TRUE,"a7a7a7a7",$numero_dehitos+3);
		$pos_Header++;
		$pos_ascii_temp=$pos_ascii;
		
		if ($dbx->get ( "SELECT ni1_cod,ni1_lba FROM nivel1 WHERE ni1_pro_cod=$pro_cod" )) {
			$ni1_cod = $dbx->field ( 'ni1_cod' );
			$data_ni1_temp [] = getHitosIInforme_2HITO_EXCEL ( $pro_cod, $ni1_cod, 1 );
			
			foreach ($data_ni1_temp as $index=>$valor)
			{
				$pos_ascii_temp=$pos_ascii;
				foreach ($valor as $index_col=>$valor_col)
				{
					setBold($objPHPExcel,$data_ni1_temp[$index][$index_col],$pos_ascii_temp,$pos_Header);
					$pos_ascii_temp++;
				}
				$pos_Header++;
			}
		}
		
		$query2="SELECT n2.`ni2_cod`,pc.`pci_nom` FROM nivel2 n2, proyecto_ciclo pc 
				WHERE n2.`ni2_pro_cod`=" . $pro_cod . " AND pc.`pci_cod`=n2.`ni2_pci_cod` ORDER BY n2.`ni2_ord`";
		if ($dbx->query ( $query2 )) {
			
			while ( $dbx->get () ) {
				unset ( $data_ni3_temp );
				$data_ni3_temp = array ();
				
				$data_ni3_temp [] = getHitosIInforme_2HITO_EXCEL ( $pro_cod, $dbx->field ( 'ni2_cod' ), 2 );
				$ciclo_nombre=$dbx->field ( 'pci_nom' ) ;
				
				if ($dby->query ( "SELECT n3.`ni3_cod` FROM nivel3 n3 WHERE n3.`ni3_ni2_cod`=" . $dbx->field ( 'ni2_cod' ) )) {
					$contador_temp_resultado = 1;
					
					while ( $dby->get () ) {
						
						$data_ni3_temp [] = getHitosIInforme_2HITO_EXCEL ( $pro_cod, $dby->field ( 'ni3_cod' ), 3 );
						
						$contador_temp_resultado ++;
					}
					
					setBordesTemp($objPHPExcel,"RESULTADO INTERMEDIO $contador_res_inter - $ciclo_nombre",$pos_ascii,$pos_Header,2,TRUE,"66666666",$numero_dehitos+3);
					$pos_Header++;
					$pos_Header=printExcelData($objPHPExcel,$data_ni3_temp,$pos_ascii,$pos_Header);
					$pos_Header++;
					
				}
				
				$contador_res_inter ++;
			}
		}
	}	
	
function getBeneficiariosProyectoExcel( $objPHPExcel, $pro_cod,$pos_Header=1,$pos_ascii = 65) {
		$dbx = new MySQL ( );
		
		$dby = new MySQL ( );
		
		$dbz = new MySQL ( );
		
		$dbu = new MySQL ( );
		
		$dbt = new MySQL ( );
		
		$dbr = new MySQL ( );
		
		$dbi= new MySQL();
		
		$pos_Header++;
		
		setBordesTemp($objPHPExcel,"Nombre",$pos_ascii,$pos_Header,1,TRUE,"a7a7a7a7");
		setBordesTemp($objPHPExcel,"Sexo",$pos_ascii+1,$pos_Header,1,TRUE,"a7a7a7a7");
		setBordesTemp($objPHPExcel,"C.I.",$pos_ascii+2,$pos_Header,1,TRUE,"a7a7a7a7");
		setBordesTemp($objPHPExcel,"Fecha Ingreso",$pos_ascii+3,$pos_Header,1,TRUE,"a7a7a7a7");
		
		setAnchosBeneficiarios($objPHPExcel,$pos_ascii);
		
		$actividadesArray=getArregloActividadesInfBen($dbx,$pro_cod);
		$hitosArray=getArregloHitosInfBen($dbx,$pro_cod);

		
		if(count($actividadesArray)>0)
		{
			$pos_ascii_temp=$pos_ascii;
			foreach ($actividadesArray as $index=>$valor)
			{
	//			$pdf->ezText ( "<b>Actividad ".($index+1).":</b>".$valor['lac_nom']."\n", 8, array ('justification' => 'left' ) );
				
				setBordesTemp($objPHPExcel,"Actividad ".($index+1).":".$valor['lac_nom']."\n",$pos_ascii_temp,$pos_Header,2,TRUE,"a7a7a7a7");
				$pos_ascii_temp++;
			}
		}else setBordesTemp($objPHPExcel,"Sin Actividades en este proyecto",$pos_ascii,$pos_Header,2,TRUE,"a7a7a7a7",3);
		$pos_Header++;
	
//		$pdf->ezText ( "<b><u>BENEFICIARIOS   </u></b>\n", 10, array ('justification' => 'center' ) );
		setBordesTemp($objPHPExcel,"BENEFICIARIOS",$pos_ascii,$pos_Header,2,TRUE,"a7a7a7a7",3);
		
//		$pdf->ezText ( "",10);
		$pos_Header++;
		if ($dbx->query ( "SELECT DISTINCT(d.`dep_cod`),d.`dep_nom` FROM `departamento` d, `proyecto_comunidad` pc
				WHERE pc.`pco_dep_cod`=d.`dep_cod` AND pc.`pco_pro_cod`=$pro_cod ORDER BY d.`dep_nom`" )) {
			while ( $dbx->get () ) {
				$dep_cod = $dbx->field ( 'dep_cod' );
				
				
				
				/*$pdf->setColor(0.7,0.7,0.7);
				$pdf->filledRectangle(45,$pdf->y,500,15);
				$pdf->setColor(0,0,0);
				$pdf->ezSetY($pdf->y+15);
				$pdf->ezText ( "" . $dbx->field ( 'dep_nom' ), 12 );*/
				
				if ($dby->query ( "SELECT DISTINCT(p.`prv_cod`),p.`prv_nom` FROM `provincia` p, `proyecto_comunidad` pc
					WHERE pc.`pco_dep_cod`=" . $dbx->field ( 'dep_cod' ) . " AND pc.`pco_prv_cod`=p.`prv_cod` AND pc.`pco_pro_cod`=$pro_cod ORDER BY p.`prv_nom`" )) {
					while ( $dby->get () ) {
						$prv_cod = $dby->field ( 'prv_cod' );
						
						
						//$pdf->ezText ( "   <b>Provincia:</b>" . $dby->field ( 'prv_nom' ), 8);
						$pos_Header++;
						setBordesTemp($objPHPExcel,"Provincia:".$dby->field ( 'prv_nom' ),$pos_ascii,$pos_Header,2,TRUE,"a7a7a7a7");
						$pos_Header++;
						
						
						if ($dbz->query ( "SELECT DISTINCT(m.`mun_cod`),m.`mun_nom` FROM `municipio` m, `proyecto_comunidad` pc
							WHERE pc.`pco_dep_cod`=" . $dbx->field ( 'dep_cod' ) . " AND pc.`pco_prv_cod`='" . $dby->field ( 'prv_cod' ) . "'
							AND pc.`pco_mun_cod`=m.mun_cod  AND pc.`pco_pro_cod`=$pro_cod ORDER BY m.`mun_nom`" )) {
							while ( $dbz->get () ) {
								$mun_cod = $dbz->field ( 'mun_cod' );
								$municipio = $dbz->field ( 'mun_nom') ;
//								$pdf->ezText ( "      " . $dbz->field ( 'mun_nom' ), 8);
								$pos_Header++;
								setBordesTemp($objPHPExcel,"Municipio:".$municipio,$pos_ascii,$pos_Header,2,TRUE,"8989adad");
								$pos_Header++;

								
								if ($dbu->query ( "SELECT DISTINCT(c.`com_cod`),c.`com_nom` FROM `comunidad` c, `proyecto_comunidad` pc
									WHERE pc.`pco_dep_cod`=" . $dbx->field ( 'dep_cod' ) . " AND pc.`pco_prv_cod`='" . $dby->field ( 'prv_cod' ) . "'
									AND pc.`pco_mun_cod`='" . $dbz->field ( 'mun_cod' ) . "' AND pc.`pco_com_cod`=c.com_cod AND pc.`pco_pro_cod`=$pro_cod ORDER BY c.`com_nom`" )) {
									$arregloComunidades=array();
									while ( $dbu->get () ) {
										
										$com_cod = $dbu->field ( 'com_cod' );										
										$pco_cod = getPco_Cod ( $pro_cod, $dep_cod, $prv_cod, $mun_cod, $com_cod );
										
										$hayBeneficariarios=FALSE;
										$datosBeneFiciarios=array();
										
										if($dbr->query("SELECT pb.pbe_cod,CONCAT(b.ben_nom,' ',validarTexto(b.ben_app),' ',validarTexto(b.ben_apm ) ) AS nombre,b.ben_sex,getSexo(b.ben_sex) as Sexo  
										FROM proyecto_beneficiario pb,proyecto_comunidad pc,beneficiario b 
										WHERE pb.pbe_pco_cod=pc.pco_cod AND pc.pco_cod=$pco_cod AND pb.pbe_ben_cod=b.ben_cod 
										ORDER BY b.ben_sex"))
										{
											while ($dbr->get())
											{
												$pbe_cod=$dbr->field("pbe_cod");
												$nombreBen=$dbr->field("nombre");
												$sexoBen=$dbr->field("Sexo");
												$ciBen=$dbr->field("ben_doc");
												$arregloActividades=getArregloActividades($dbi,$pbe_cod,$actividadesArray,$hitosArray);
												
												$fechaIngreso=$dbi->getval ("ingreso", "SELECT MIN(beh_fin) as ingreso FROM beneficiario_historial WHERE beh_pbe_cod=$pbe_cod " );
												$datosBeneFiciarios[]=array_merge(
															array("Beneficiario"=>$nombreBen,"Sexo"=>$sexoBen,"C.I."=>$ciBen,"Fecha de Ingreso"=>formatoFechaBoliviano($fechaIngreso)),
															$arregloActividades);
												//$datosBeneFiciarios[]=array("Beneficiario"=>$nombreBen,"Sexo"=>$sexoBen,"C.I."=>$ciBen,"Fecha de Ingreso"=>formatoFechaBoliviano($fechaIngreso));

											}
											
											if(count($datosBeneFiciarios)>0)
												$hayBeneficariarios=TRUE;
										}
										if($hayBeneficariarios)
										{
											$arregloComunidades[]=array("COM"=>$dbu->field ( 'com_nom' ) ,"DATA"=>$datosBeneFiciarios);
											
											
											
										}
											
								
									}
									if(count($arregloComunidades)>0)
									{
										
//										$pdf->ezText ( "      " . $municipio, 8);
									    $pos_Header++;
										foreach ($arregloComunidades as $index_c=>$valor_c)
										{
											
											
											
											$col_opt_ben = array ('Beneficiario' => array ('justification' => 'left', 'width' => 170 ), 
											'Sexo' => array ('justification' => 'center', 'width' => 40 ), 
											'C.I.' => array ('justification' => 'center', 'width' => 40 ),
											'Fecha de Ingreso' => array ('justification' => 'center', 'width' => 50 ));
											
//											$col_opt_ben=array_merge($col_opt_ben,$titulosBenArray);
											
											$numBen="";
											if(is_array($valor_c["DATA"]))
											{
												$numBen=count($valor_c["DATA"])." beneficiarios.";
											}
		
											$opt_ben = array ("showHeadings" => 1, 'shaded' => 1, 'fontSize' => 7, 'width' => 300, 'cols' => $col_opt_ben );
//											$pdf->ezText ( "\n               <u>" . $valor_c["COM"] . "</u>: $numBen"."\n", 10 );
											setBordesTemp($objPHPExcel,$valor_c["COM"] . ": $numBen",$pos_ascii,$pos_Header,1,TRUE,"cdcdcda1",3);
											
											$tablaBeneficiarios=$valor_c["DATA"];
											$pos_Header++;
											$pos_Header=printExcelData($objPHPExcel,$tablaBeneficiarios,$pos_ascii,$pos_Header,FALSE);
											$pos_Header++;
											//$pdf->ezTable($tablaBeneficiarios,'', '', $opt_ben);
										}
									}
									
								}
							}
						}
					}
				}
			}
		}
		
		$dbx->close ();
		$dby->close ();
		$dbz->close ();
		$dbu->close ();
		$dbt->close ();
		$dbr->close ();
	}
	function getArregloActividadesInfBen($dby,$pro_cod)
	{
		$actividades=array();
		$queryActividad="SELECT p.pac_cod,l.lac_nom FROM proyectoactividad p,listaactividad l 
		WHERE p.pac_lac_cod=l.lac_cod AND p.pac_pro_cod=$pro_cod ORDER BY pac_cod";
		if($dby->query("$queryActividad"))
		{
			while($dby->get())
			{
				$actividades[]=array("pac_cod"=>$dby->field("pac_cod"),"lac_nom"=>$dby->field("lac_nom"));
			}
		}
		return $actividades;
	}
	function getArregloHitosInfBen($dby,$pro_cod)
	{
		$hitos=array();
		$hitosQuery="SELECT hit_cod,hit_fec FROM hito WHERE hit_pro_cod=$pro_cod ORDER BY hit_fec";
		if($dby->query($hitosQuery))
		{
			while($dby->get())
				$hitos[]=array("hit_cod"=>$dby->field("hit_cod"),"hit_fec"=>$dby->field("hit_fec"));
		}
		return $hitos;
	}
	function getArregloActividades($dby,$pbeCod,$actividades,$hitos)
	{
		
		//$hitos=$this->getArregloHitosInfBen($dby,$pro_cod);
		//$actividades=$this->getArregloActividadesInfBen($dby,$pro_cod);
		$arregloActividadesHitos=array();
		$contadorHitos=0;
		foreach($hitos as $index=>$valor)
		{
			$contadorHitos++;
			$hitCod=$valor['hit_cod'];
			$numAct=0;
			$my_return="";
			foreach ($actividades as $index_act=>$valor_act)
			{
				$numAct++;
				$pacCod=$valor_act["pac_cod"];
				$queryHitoSimple="SELECT ba.pab_cod FROM proyectobeneficiario_actividad ba 
				WHERE ba.pab_pbe_cod=$pbeCod AND ba.pab_hit_cod=$hitCod AND ba.pab_pac_cod=$pacCod";
				$hitoActBen=$dby->getval("pab_cod",$queryHitoSimple);
				$actividad=$valor_act["lac_nom"];
				if(isset($hitoActBen) && $hitoActBen!="")
					$my_return.="Act".$numAct."[X]\n";
				else $my_return.="Act".$numAct."[_]\n";
			
			}
			$arregloActividadesHitos["H:$contadorHitos"]=$my_return;
		}
		return $arregloActividadesHitos;
		
	}
	function getPco_Cod($pro_cod, $dep_cod, $prv_cod, $mun_cod, $com_cod) {
		$dbx = new MySQL ( );
		$pco_cod = $dbx->getval ( "pco_cod", "SELECT pc.`pco_cod`
						FROM proyecto_comunidad pc
						WHERE pco_pro_cod=$pro_cod  AND pc.`pco_dep_cod`=$dep_cod AND pc.`pco_prv_cod`='$prv_cod'
						AND pc.`pco_mun_cod`='$mun_cod' AND pc.`pco_com_cod`='$com_cod' ORDER BY pc.`pco_cod` DESC LIMIT 1" );
		
		if (isset ( $pco_cod ))
			return $pco_cod;
		else
			return "-1";
	}
?>