<?php
/*error_reporting(E_ALL);
ini_set('display_errors', true);
ini_set('html_errors', false);*/
error_reporting ( 0 );

$sizeMemoryLimit=1024;
$sizeExecutionTime=6000;//15 min
ini_set("memory_limit",$sizeMemoryLimit."M");
ini_set("execution_time",$sizeExecutionTime);

class InformeBeneficiarios {
	private $pdf;
	private $pro_cod;
	private $opt_comun;
	function InformeBeneficiarios($pro_cod = -1,$usuarioNombre="") {
		
		if (isset ( $pro_cod ) && $pro_cod > 0) {
			$this->pro_cod = $pro_cod;
			$this->pdf = new Cezpdf ( 'a4' );
			
			$this->pdf->selectFont ( '../lib/php2pdf/fonts/Times-Roman.afm' );
			
			$this->opt_comun = array ('titleFontSize' => 8, 'fontSize' => 10, 'showHeadings' => 1, 'shaded' => 1, 'shadeCol' => array (0.9, 0.9, 0.9 ), 'showLines' => 1, 'xOrientation' => 'center', 'width' => 500, array ("Nro." => array ('width' => 60 ) ) );
			
			$this->pdf->ezSetMargins ( 70, 70, 50, 50 );
			
			$dbx = new MySQL ( );
			$pro_nom = $dbx->getval ( "pro_nom", "SELECT pro_nom FROM proyecto WHERE  pro_cod=$pro_cod" );
			$pro_nom = char_normalize_inversa ( $pro_nom );
			
			$usuarioNombre = char_normalize_inversa ( $usuarioNombre );
			
			$datos_pdf = new DatosPDFComun ( );
			$datos_pdf->setPieDePagina ( $this->pdf, $pro_nom ,$usuarioNombre);
		}
	
	}
	function generarInformeGeneral($pro_cod) {
		$this->getCuerpoInformeUno ( $this->pdf, $pro_cod );
		
		$this->pdf->ezStream ();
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
	
	function getCuerpoInformeBeneficios($pdf, $pro_cod) {
		$dbx = new MySQL ( );
		$dby = new MySQL ( );
		$data = array ();
		
		$pdf->ezText ( "<b><u>BENEFICIOS DEL PROYECTO   </u></b>\n", 10, array ('justification' => 'center' ) );
		
		$my_query = "SELECT pbt.`pbt_cod`,pbt.`pbt_bti_cod` FROM proyecto_beneficio_tipo pbt WHERE pbt.`pbt_pro_cod`=$pro_cod";
		
		if ($dbx->query ( $my_query )) 

		{
			
			$n = 1;
			
			while ( $dbx->get () ) 

			{
				$pbt_bti_cod = $dbx->field ( "pbt_bti_cod" );
				
				if ($dby->get ( "SELECT bt.`bti_nom`,bt.`bti_des`,bt.`bti_obs`,u.`uni_nom`
								FROM beneficio_tipo bt, unidad u WHERE bt.`bti_cod`=$pbt_bti_cod
								AND bt.`bti_uni_cod`=u.`uni_cod`" )) {
					
					$data [] = array ('Nro.' => $n, $dby->field ( 'bti_nom' ), $dby->field ( 'bti_des' ), $dby->field ( 'bti_obs' ), $dby->field ( 'uni_nom' ) );
					
					$n ++;
				}
			
			}
			$titulos = array ('Nro.' => "Nro.", "Beneficio", "Descripción", "Observación", "Unidad" );
			$pdf->ezTable ( $data, $titulos, '', $this->opt_comun );
		} else {
			
			$pdf->ezText ( "<b>No existen BENEFICIOS para este Proyecto</b>", 10 );
		
		}
		$dbx->close ();
		$dby->close ();
		$pdf->ezText ( "\n", 10 );
	}
	function getTablaComunidadesBene($pdf, $pro_cod) {
		$dbx = new MySQL ( );
		$data = array ();
		
		$pdf->ezText ( "<b><u>COMUINIDADES BENEFICIADAS   </u></b>\n", 10, array ('justification' => 'center' ) );
		
		$my_query = "SELECT pc.`pco_cod`, d.`dep_nom`,p.`prv_nom`,m.`mun_nom`,c.`com_nom`
				FROM proyecto_comunidad pc,departamento d,provincia p, municipio m, comunidad c
				WHERE pco_pro_cod=$pro_cod AND pc.`pco_dep_cod`=d.`dep_cod` AND pc.`pco_prv_cod`=p.`prv_cod`
				AND pc.`pco_mun_cod`=m.`mun_cod` AND pc.`pco_com_cod`=c.`com_cod`";
		
		if ($dbx->query ( $my_query )) 

		{
			
			$n = 1;
			
			while ( $dbx->get () ) 

			{
				//$pco_cod =	$dbx->field("pco_cod");
				

				$dep_nom = $dbx->field ( "dep_nom" );
				
				$prv_nom = $dbx->field ( "prv_nom" );
				
				$mun_nom = $dbx->field ( "mun_nom" );
				
				$com_nom = $dbx->field ( "com_nom" );
				
				$data [] = array ('Nro.' => $n, $dep_nom, $prv_nom, $mun_nom, $com_nom );
				
				$n ++;
			
			}
			$titulos = array ('Nro.' => "Nro.", "Departamento", "Provincia", "Municipio", "Comunidad" );
			$pdf->ezTable ( $data, $titulos, '', $this->opt_comun );
		
		} else {
			$pdf->ezText ( "<b>No se tiene los datos de Zonas Geograficas para este Proyecto</b>", 10 );
		
		}
		$dbx->close ();
		
		$pdf->ezText ( "\n", 10 );
	}
	/*function getBeneficiariosEsperados($pdf, $pro_cod) {

		$data = $this->getBeneficiadosEsperados ( $pro_cod );
		$opt_particular = array ('titleFontSize' => 4, 'fontSize' => 8, 'showHeadings' => 1, 'shaded' => 1, 'shadeCol' => array (0.9, 0.9, 0.9 ), 'showLines' => 1, 'xOrientation' => 'center', 'width' => 500 );
		
		$pdf->ezText ( "<b><u>BENEFICIARIOS ESPERADOS</u></b>\n", 10, array ('justification' => 'center' ) );
		
		//$my_query = "SELECT * FROM beneficiarios_esperados WHERE obj_pro_cod=$pro_cod";
		

		if (isset ( $data ) && count ( $data ) > 0) //($dby->query ( $my_query )) 
		{
			$titulos = array ('Nro.' => "Nro.", 'Zona_geografica' => "Zona geografica", '3' => "Ben.Hom.\nESPERADOS", '4' => "Ben.Muj.\nESPERADOS", '5' => "Ben.Hom.\nEJECUTADOS", '6' => "Ben.Muj.\nEJECUTADOS" );
			$pdf->ezTable ( $data, $titulos, '', $opt_particular );
		} else {
			$pdf->ezText ( "<b>No se tiene datos de BENEFICIARIOS ESPERADOS para este Proyecto</b>", 10 );
		
		}
		$pdf->ezText ( "\n", 10 );
	}*/
	function getBeneficiadosEsperados($pro_cod) {
		$dby = new MySQL ( );
		$dbz = new MySQL ( );
		$data = array ();
		
		$my_query = "SELECT * FROM beneficiarios_esperados WHERE obj_pro_cod=$pro_cod";
		
		if ($dby->query ( $my_query )) 

		{
			
			$n = 1;
			
			while ( $dby->get () ) 

			{
				//$obj_cod =	$dby->field("obj_cod");
				

				//$obj_niv =	$dby->field("obj_niv");
				$obj_dep_cod = $dby->field ( "obj_dep_cod" );
				$obj_prv_cod = $dby->field ( "obj_prv_cod" );
				$obj_mun_cod = $dby->field ( "obj_mun_cod" );
				$obj_com_cod = $dby->field ( "obj_com_cod" );
				$obj_ca0 = $dby->field ( "obj_ca0" );
				$obj_ca1 = $dby->field ( "obj_ca1" );
				$obj_ej0 = $dby->field ( "obj_ej0" );
				$obj_ej1 = $dby->field ( "obj_ej1" );
				//$obj_obs =	$dby->field("obj_obs");
				if (! isset ( $obj_dep_cod ) || $obj_dep_cod == "")
					$obj_dep_cod_nom = "";
				else
					$obj_dep_cod_nom = $dbz->getval ( "nombre", "SELECT d.`dep_nom` AS nombre FROM `departamento` d WHERE d.`dep_cod`=$obj_dep_cod" );
				
				if (! isset ( $obj_prv_cod ) || $obj_prv_cod == "")
					$obj_prv_cod_nom = "";
				else
					$obj_prv_cod_nom = $dbz->getval ( "nombre", "SELECT d.`prv_nom` AS nombre FROM `provincia` d WHERE d.`prv_cod`='$obj_prv_cod'" );
				
				if (! isset ( $obj_mun_cod ) || $obj_mun_cod == "")
					$obj_mun_cod_nom = "";
				else
					$obj_mun_cod_nom = $dbz->getval ( "nombre", "SELECT d.`mun_nom` AS nombre FROM `municipio` d WHERE d.`mun_cod`='$obj_mun_cod'" );
				
				if (! isset ( $obj_com_cod ) || $obj_com_cod == "")
					$obj_com_cod_nom = "";
				else
					$obj_com_cod_nom = $dbz->getval ( "nombre", "SELECT d.`com_nom` AS nombre FROM `comunidad` d WHERE d.`com_cod`='$obj_com_cod'" );
				
				$data [] = array ('Nro.' => $n, 'Zona_geografica' => setBlancoGraficas ( "$obj_dep_cod_nom/\n$obj_prv_cod_nom/$obj_mun_cod_nom/$obj_com_cod_nom" ), '3' => $obj_ca1, '4' => $obj_ca0, '5' => $obj_ej1, '6' => $obj_ej0 );
				
				$n ++;
			
			}
		
		}
		$dbz->close ();
		$dby->close ();
		
		return $data;
	}
	function getTituloHitos($arregloHitos)
	{
		 $arregloTit=array();
		 $contador=0;
		foreach ($arregloHitos as $index=>$valor)
		{
			$contador++;
			$arregloTit["H$contador"]= array ('justification' => 'center', 'width' => 20 ) ;
		}
		return $arregloTit;
	}
	
	function getActividadesPorHito($dbx,$pro_cod)
	{
		$actividades=array();
		$query="SELECT ba.pab_cod,ba.`pab_pbe_cod`,ba.`pab_pac_cod`,ba.`pab_hit_cod`,ba.`pab_est` FROM proyectobeneficiario_actividad ba  	,hito h	
		WHERE h.hit_cod=ba.`pab_hit_cod` AND h.`hit_pro_cod`=$pro_cod ORDER BY pab_pbe_cod asc,pab_pac_cod ASC,pab_hit_cod ASC ";
		if($dbx->query("$query"))
		{
			while ($dbx->get())
			{
				if(!isset($actividades[$dbx->field("pab_pbe_cod")]))
					$actividades[$dbx->field("pab_pbe_cod")]=array();
				$actividades[$dbx->field("pab_pbe_cod")][$dbx->field("pab_pac_cod")][$dbx->field("pab_hit_cod")]=array("pab_cod"=>$dbx->field("pab_cod"),"pab_est"=>$dbx->field("pab_est"));
			}
		}
		return $actividades;
	}
function getCuerpoInformeUno($pdf, $pro_cod) {
		
		$dbx = new MySQL ( );
		
		$dby = new MySQL ( );
		
		$dbz = new MySQL ( );
		
		$dbu = new MySQL ( );
		
		$dbt = new MySQL ( );
		
		$dbr = new MySQL ( );
		
		$dbi= new MySQL();
		
		$num_ben_gral=0;
		$num_ben_gral_hom=0;
		$num_ben_gral_muj=0;
		
		$actividadesBen=$this->getActividadesPorHito($dbx,$pro_cod);

		$actividadesArray=$this->getArregloActividadesInfBen($dbx,$pro_cod);
		$hitosArray=$this->getArregloHitosInfBen($dbx,$pro_cod);
		
		$pacs_contador=array();
//		$titulosBenArray=$this->getTituloHitos($hitosArray);
		foreach ($actividadesArray as $index=>$valor)
		{
			$pdf->ezText ( "<b>Actividad ".($index+1).":</b>".char_normalize_inversa($valor['lac_nom'])."-".char_normalize_inversa($valor['pac_tem'])."\n", 8, array ('justification' => 'left' ) );
			if(!isset($pacs_contador[$valor["pac_cod"]]))
				$pacs_contador[$valor["pac_cod"]]=0;
		}
	
		$pdf->ezText ( "<b><u>USUARIOS   </u></b>\n", 10, array ('justification' => 'center' ) );
		$pdf->ezText ( "",10);
		if ($dbx->query ( "SELECT DISTINCT(d.`dep_cod`),d.`dep_nom` FROM `departamento` d, `proyecto_comunidad` pc
				WHERE pc.`pco_dep_cod`=d.`dep_cod` AND pc.`pco_pro_cod`=$pro_cod ORDER BY d.`dep_nom`" )) {
			while ( $dbx->get () ) {
				$dep_cod = $dbx->field ( 'dep_cod' );
				
				
				
				$pdf->setColor(0.7,0.7,0.7);
				$pdf->filledRectangle(45,$pdf->y,500,15);
				$pdf->setColor(0,0,0);
				$pdf->ezSetY($pdf->y+15);
				$pdf->ezText ( "" . $dbx->field ( 'dep_nom' ), 12 );
				
				if ($dby->query ( "SELECT DISTINCT(p.`prv_cod`),p.`prv_nom` FROM `provincia` p, `proyecto_comunidad` pc
					WHERE pc.`pco_dep_cod`=" . $dbx->field ( 'dep_cod' ) . " AND pc.`pco_prv_cod`=p.`prv_cod` AND pc.`pco_pro_cod`=$pro_cod ORDER BY p.`prv_nom`" )) {
					while ( $dby->get () ) {
						$prv_cod = $dby->field ( 'prv_cod' );
						
						
						$pdf->ezText ( "   <b>Provincia:</b>" . $dby->field ( 'prv_nom' ), 8);
						if ($dbz->query ( "SELECT DISTINCT(m.`mun_cod`),m.`mun_nom` FROM `municipio` m, `proyecto_comunidad` pc
							WHERE pc.`pco_dep_cod`=" . $dbx->field ( 'dep_cod' ) . " AND pc.`pco_prv_cod`='" . $dby->field ( 'prv_cod' ) . "'
							AND pc.`pco_mun_cod`=m.mun_cod  AND pc.`pco_pro_cod`=$pro_cod ORDER BY m.`mun_nom`" )) {
							while ( $dbz->get () ) {
								$mun_cod = $dbz->field ( 'mun_cod' );
								$municipio = $dbz->field ( 'mun_nom') ;
//								$pdf->ezText ( "      " . $dbz->field ( 'mun_nom' ), 8);
								if ($dbu->query ( "SELECT DISTINCT(c.`com_cod`),c.`com_nom` FROM `comunidad` c, `proyecto_comunidad` pc
									WHERE pc.`pco_dep_cod`=" . $dbx->field ( 'dep_cod' ) . " AND pc.`pco_prv_cod`='" . $dby->field ( 'prv_cod' ) . "'
									AND pc.`pco_mun_cod`='" . $dbz->field ( 'mun_cod' ) . "' AND pc.`pco_com_cod`=c.com_cod AND pc.`pco_pro_cod`=$pro_cod ORDER BY c.`com_nom`" )) {
									$arregloComunidades=array();
									while ( $dbu->get () ) {
										
										$com_cod = $dbu->field ( 'com_cod' );										
										$pco_cod = $this->getPco_Cod ( $pro_cod, $dep_cod, $prv_cod, $mun_cod, $com_cod );
										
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
												if($sexoBen=="Masculino")
													$num_ben_gral_hom++;
												if($sexoBen=="Femenino")
													$num_ben_gral_muj++;
												$ciBen=$dbr->field("ben_doc");
												$resultado_tmp=$this->getArregloActividades($pbe_cod,$actividadesArray,$hitosArray,$actividadesBen,$pacs_contador);
												$arregloActividades=$resultado_tmp["texto"];
												$pacs_contador=$resultado_tmp["pacs_contador"];
												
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
											$arregloComunidades[]=array("COM"=>char_normalize_inversa($dbu->field ( 'com_nom' )) ,"DATA"=>$datosBeneFiciarios);
										}
											
								
									}
									if(count($arregloComunidades)>0)
									{
										
										$pdf->ezText ( "      " . char_normalize_inversa($municipio), 8);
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
												$numBen=count($valor_c["DATA"])." usuarios.";
												$num_ben_gral+=$numBen;
											}
		
											$opt_ben = array ("showHeadings" => 1, 'shaded' => 1, 'fontSize' => 7, 'width' => 300, 'cols' => $col_opt_ben );
											$pdf->ezText ( "\n               <u>" . char_normalize_inversa($valor_c["COM"]) . "</u>: $numBen"."\n", 10 );
											$tablaBeneficiarios=$valor_c["DATA"];
											$pdf->ezTable($tablaBeneficiarios,'', '', $opt_ben);
										//	if(isset($tablaBeneficiarios))
												//$pdf->exText("Nro. de beneficiarios:",8);
										}
									}
									
								}
							}
						}
					}
				}
			}
			
			$pdf->ezText ( "\n Total de usuarios:$num_ben_gral   Total hombres:$num_ben_gral_hom    Total mujeres:$num_ben_gral_muj"."\n", 10 );
			$cont_tmp=0;
			foreach ($pacs_contador as $index=>$valor)
			{
				$cont_tmp++;
				/*foreach ($actividadesArray as $valor_act){
					if($valor_act["pac_cod"]==$index)
					{*/
						$pdf->ezText ( "\n Act$cont_tmp "./*$valor_act["lac_nom"].*/": $valor usuarios.\n", 10 );
					/*	break;
					}
				}*/
				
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
	function getArregloActividades($pbe_cod,$actividades,$hitos,$actividadesBen,$pacs_contador=NULL)
	{
		
		$arregloActividadesHitos=array();
		$contadorHitos=0;
		$act_cont=array();
		foreach($hitos as $valor)
		{
			$contadorHitos++;
			$hit_cod=$valor['hit_cod'];
			$numAct=0;
			$my_return="";
			
			foreach ($actividades as $valor_act)
			{
				$numAct++;
				$pac_cod=$valor_act["pac_cod"];
				
				$indiceArreglo=$actividadesBen[$pbe_cod][$pac_cod][$hit_cod];
				$pab_est=$indiceArreglo["pab_est"];
				if( $pab_est=="1")
				{
					
					if(!isset($act_cont["Act".$pac_cod]))
					{
						$act_cont["Act".$pac_cod]=1;
						$pacs_contador[$pac_cod]=$pacs_contador[$pac_cod]+1;
					}
					$my_return.=" Act".$numAct."[X]\n";
				}
				else $my_return.="Act".$numAct."[_]\n";
			
			}
			$arregloActividadesHitos["H:$contadorHitos"]=$my_return;
		}
		return array("texto"=>$arregloActividadesHitos,"pacs_contador"=>$pacs_contador);
		
	}
	function getTablaPDFBeneficiosBene($nombre_ben, $tipo_ben, $pro_cod, $pbe_cod, $pdf) {
		$dbu = new MySQL ( );
		$dbr = new MySQL ( );
		$dbz = new MySQL ( );
		
		$beneficiario = array ($nombre_ben, $tipo_ben );
		
		$beneficios = array ();
		
		$opt = array ('titleFontSize' => 6, 'fontSize' => 6, 'showHeadings' => 0, 'shadeCol' => array (0.9, 0.9, 0.9 ), 'xOrientation' => 'center', 'cols' => array ('0' => array ('width' => 120 ), '1' => array ('width' => 150 ) ) ); //,'width'=>740
		//,'cols'=>array('Nro'=>array('width'=>200))
		;
		
		if ($dbu->query ( "SELECT bt.`bti_cod`,bt.`bti_nom`,u.`uni_abr` FROM proyecto_beneficio_tipo pbt, `beneficio_tipo` bt,unidad u
						WHERE pbt.`pbt_pro_cod`=$pro_cod AND bt.`bti_cod`=pbt.`pbt_bti_cod` AND u.`uni_cod`=bt.`bti_uni_cod` ORDER BY bt.`bti_nom`" )) {
			$conta_aux = 0;
			while ( $dbu->get () ) {
				$hit_benes_array = array ();
				
				$bti_cod = $dbu->field ( 'bti_cod' );
				$bti_nom_aux = $dbu->field ( 'bti_nom' );
				
				if ($conta_aux == 0)
					$hit_benes_array [] = "<b>$nombre_ben</b>";
				else {
					if ($conta_aux == 1)
						$hit_benes_array [] = "<i>$tipo_ben</i>";
					else
						$hit_benes_array [] = "";
				}
				
				$hit_benes_array [] = $bti_nom_aux;
				if ($dbz->query ( "SELECT hit_cod,hit_fec FROM hito WHERE hit_pro_cod=$pro_cod ORDER BY hit_fec" )) {
					$contador_hitos = 1;
					
					while ( $dbz->get () ) {
						
						$tabla_beneficios = "";
						$hit_cod = $dbz->field ( 'hit_cod' );
						if (! $dbr->get ( "SELECT pbb_cod,pbb_can FROM proyecto_beneficios_beneficiario WHERE pbb_pbe_cod=$pbe_cod 
										AND pbb_bti_cod=$bti_cod AND pbb_hit_cod=$hit_cod  ORDER BY pbb_cod DESC LIMIT 1" )) {
							$tabla_beneficios .= "X";
						} else
							$tabla_beneficios .= round ( $dbr->field ( 'pbb_can' ), 2 );
						$contador_hitos ++;
						$hit_benes_array [] = $tabla_beneficios;
					}
				
				}
				$beneficios [] = $hit_benes_array;
				
				$conta_aux ++;
			
			}
			/*$cabecera=array();
						for($i=1;$i<$contador_hitos;$i++)
							$cabecera[]="H$i";*/
			
			$pdf->ezTable ( $beneficios, '', '', $opt );
		
		} else {
			
		//$tabla_beneficios_nombres="Sin registros de beneficios para este proyecto.";
		}
	
	}

}

?>