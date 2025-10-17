<?php
/*error_reporting ( E_ALL );
ini_set ( 'display_errors', true );
ini_set ( 'html_errors', false );

session_start ();*/
error_reporting ( 0 );

require_once '../lib/mysql/mysql.php';
include ('../lib/php2pdf/class.ezpdf.php');
include '../includes/php_functions.inc.php';
if (isset ( $_GET ['eve_cod'] ) )
{
	$eve_cod = $_GET ['eve_cod'];
	$usu_cod = $_GET ['uc'];
	
	generarLista ( $eve_cod,$usu_cod);
}
else echo "No se pudo obtener los datos necesarios para generar los gafetes.";

function generarLista( $eve_cod ,$usu_cod )
{
	$pdf =  new Cezpdf ( 'a4', 'portrait' );
			
	$pdf->selectFont ( '../lib/php2pdf/fonts/Times-Roman.afm' );

	$pdf->ezSetCmMargins ( 2, 1.5, 1.5, 1.5 );
		
	$dbx=new MySQL();
	$usu_nom=$dbx->getval("usu_nom","SELECT usu_nom FROM seg_usuarios WHERE usu_cod=$usu_cod");
			
	$pdf->ezText ( "Usuario: " .$usu_nom . "                                         Fecha: " . date ( "d/m/Y" ), 12 );
	$pdf->ezText ( " ", 12 );
	$pdf->ezText ( " ", 12 );
	getParticipantesDatos($eve_cod,$pdf);
			
	$pdf->ezStream();
		
	
	
}
function getParticipantesDatos($eve_cod,$pdf)
{
	$dbx = new MySQL ( );
	
	$n = 1;
	$n_con_invit = 1;
		
		$cont_mujeres=0;
		$cont_hombres=0;
		$consulta="SELECT ea.*,cpc.`cpe_nom`,cpc.`cpe_app`,cpc.`cpe_apm`,cpc.`cpe_sex` FROM evento_asistencia ea, `contacto_persona` cpc
						WHERE eas_eve_cod=$eve_cod AND ea.`eas_cpe_cod`=cpc.`cpe_cod` ORDER BY cpc.`cpe_nom`";
						
		
		
		$datos_contacto = array ();
		$datos_contacto_invitados = array ();
		
		if($dbx->query($consulta))
		{
			while($dbx->get())
			{
				
					$eas_cpe_cod=$dbx->field('eas_cpe_cod');
				
					$nombre_persona=$dbx->field('cpe_nom')." ".$dbx->field('cpe_app')." ".$dbx->field('cpe_apm');
					$sexo=$dbx->field('cpe_sex');
					
					$eas_cod=$dbx->field('eas_cod');
					$eas_inv=$dbx->field('eas_inv');
					$eas_par=$dbx->field('eas_par');
					$eas_gaf=$dbx->field('eas_gaf');
					
					/*if($eas_inv==0)
						$datos_contacto [] = array ('N'=>$n,'Participante' => char_normalize_inversa($nombre_persona), 'Pertenece_a' => char_normalize_inversa($nom_contacto));
					else $datos_contacto_invitados [] = array ('N'=>$n,'Participante' => char_normalize_inversa($nombre_persona), 'Pertenece_a' => char_normalize_inversa($nom_contacto));
					*/
					
					if($sexo)
						$cont_hombres++;
					else $cont_mujeres++;
					
					
					$nom_contacto=char_normalize_inversa( getNombreContacto($eas_cpe_cod) );
					
					/*$chekear1="";
					if($eas_inv)
						$chekear1="X";
					
					$chekear2="";
					if($eas_par)
						$chekear2="X";
					
					$chekear3="";
					if($eas_gaf)
						$chekear3="X";*/
					
			$nombre_persona=setBlanco($nombre_persona);	
			$nom_contacto=setBlanco($nom_contacto);
		/*	$chekear1=setBlanco($chekear1);
			$chekear2=setBlanco($chekear2);
			$chekear3=setBlanco($chekear3);*/
					if($eas_inv==0)	
					{
						$datos_contacto [] = array ('N'=>$n,'Participante' => char_normalize_inversa($nombre_persona), 'Pertenece_a' => char_normalize_inversa($nom_contacto));//, 'C1' => $chekear1, 'C2' => $chekear2, 'C3' => $chekear3);	
						$n++;
					}
					else {
						$datos_contacto_invitados [] = array ('N'=>$n_con_invit,'Participante' => char_normalize_inversa($nombre_persona), 'Pertenece_a' => char_normalize_inversa($nom_contacto));
						$n_con_invit++;
					}
					
				
			}
		}
		
		$col_opt = array ('N' => array ('justification' => 'left', 'width' => 30 ), 
											'Participante' => array ('justification' => 'left', 'width' => 200 ), 
											'Pertenece_a' => array ('justification' => 'left', 'width' => 200 ));
		
		$opt = array ('titleFontSize' => 6, 'fontSize' => 8, 'showHeadings' => 1, 'shadeCol' => array (0.9, 0.9, 0.9 ), 'xOrientation' => 'center', 'width' => 400 ,'cols'=>$col_opt);
		
		$headers  = array ('N'=>'Nro', 'Participante'=>'PARTICIPANTE',  'Pertenece_a'=>'PERTENECE A');//,  'C1'=>'INVITACION','C2'=> 'PARTICIPA', 'C3'=>'GAFETE');	
		
		
		
		$pdf->ezText ( " ", 12 );
		datosEvento ( $eve_cod,$pdf );
		$pdf->ezText ( " ", 12 );
		getPersonalDatos($eve_cod,$pdf );
		if(count($datos_contacto)>0)
		{
			$pdf->ezText ( " ", 12 );
			$pdf->ezText ( "\n\t\t<b>Participantes</b>\n", 12 );
			$pdf->ezTable ( $datos_contacto,  $headers,'', $opt );
		}
		if(count($datos_contacto_invitados)>0)
		{
			$pdf->ezText ( "\n\t\t<b>Participantes Invitados</b>\n", 12 );
			$pdf->ezTable ( $datos_contacto_invitados,  $headers,'', $opt );
			$pdf->ezText ( " ", 12 );
		}
		
}
function getPersonalDatos($eve_cod,$pdf)
{
	$dbx = new MySQL ( );
	
	$n = 1;
		
	$consulta="SELECT e.epe_cod,e.epe_res,c.cpe_nom,c.cpe_app,c.cpe_apm,con.con_nom FROM evento_personal e,contacto_persona c,contacto con,contactopersona_contacto cpc WHERE
			e.epe_eve_cod=$eve_cod AND
			e.epe_cpe_cod=c.cpe_cod AND
			cpc.cpc_con_cod=con.con_cod AND
			cpc.cpc_cpe_cod=c.cpe_cod ORDER BY
			e.epe_res DESC,c.cpe_nom ASC";
	$datos_contacto = array ();
	
	if($dbx->query($consulta))
	{
		while($dbx->get())
		{
			
				$epe_cod=$dbx->field('epe_cod');
				$cpe_nom=$dbx->field('cpe_nom');
				$cpe_app=$dbx->field('cpe_app');
				$cpe_apm=$dbx->field('cpe_apm');
				$nom_contacto=$dbx->field('con_nom');
				
				$nombre_persona=$cpe_nom." ".$cpe_app." ".$cpe_apm;
				
				$epe_res=$dbx->field('epe_res');
				if(isset($epe_res) && $epe_res==1)
					$epe_res="(R)";
				else $epe_res="";
				
				$nombre_persona=setBlanco($nombre_persona);	

					$datos_contacto [] = array ('N'=>$n,'Personal' => $epe_res.char_normalize_inversa($nombre_persona), 'Pertenece_a' => char_normalize_inversa($nom_contacto));//, 'C1' => $chekear1, 'C2' => $chekear2, 'C3' => $chekear3);	
					$n++;

				
			
		}
	}
	
	$col_opt = array ('N' => array ('justification' => 'left', 'width' => 30 ), 
										'Participante' => array ('justification' => 'left', 'width' => 200 ), 
										'Pertenece_a' => array ('justification' => 'left', 'width' => 200 ));
	
	$opt = array ('titleFontSize' => 6, 'fontSize' => 8, 'showHeadings' => 1, 'shadeCol' => array (0.9, 0.9, 0.9 ), 'xOrientation' => 'center', 'width' => 400 ,'cols'=>$col_opt);
	
	$headers  = array ('N'=>'Nro', 'Personal'=>'PERSONAL',  'Pertenece_a'=>'PERTENECE A');//,  'C1'=>'INVITACION','C2'=> 'PARTICIPA', 'C3'=>'GAFETE');	
	
	
	if(count($datos_contacto)>0)
	{
		$pdf->ezText ( " ", 12 );
		$pdf->ezText ( "\n\t\t<b>PERSONAL (R=Responsable)</b>\n", 12 );
		$pdf->ezTable ( $datos_contacto,  $headers,'', $opt );
	}
		
}
function datosEvento($eve_cod,$pdf)
{
	$dbx=new MySQL();
	if($dbx->get("SELECT e.*,d.dep_nom,p.prv_nom,m.mun_nom,c.com_nom FROM evento e,`departamento` d, `provincia` p,municipio m,comunidad c
				WHERE eve_cod=$eve_cod AND e.`eve_dep_cod`=d.`dep_cod` AND e.`eve_prv_cod`=p.prv_cod AND
				e.eve_mun_cod=m.`mun_cod` AND e.`eve_com_cod`=c.`com_cod`") )
		{
			foreach($dbx->fields as $index=>$value)
			{
				if(!is_integer($index))
				{
					eval("\$".$index."=\"".$dbx->field($index)."\";");
				}
			}
		
			$pdf->ezText ( "<b>Evento:</b>   ".char_normalize_inversa($eve_nom), 14 );
			$pdf->ezText ( "<b>Lugar:</b>   ".char_normalize_inversa($eve_lug), 14 );
			$pdf->ezText ( "<b>Fecha inicio:</b>   ".formatoFechaBoliviano($eve_fei)."         <b>Fecha final:</b>   ".formatoFechaBoliviano($eve_fef), 14 );
			$pdf->ezText ( "<b>Duración:</b>   ".char_normalize_inversa($eve_dur)." horas.", 14 );
			if(isset($eve_dis) && $eve_dis!="")
				$pdf->ezText ( "<b>Disertante:</b>   ".char_normalize_inversa($eve_dis), 14 );
			$pdf->ezText ( "<b>Nro Hombres:</b>   ".char_normalize_inversa($eve_hom), 14 );
			$pdf->ezText ( "<b>Nro Mujeres:</b>   ".char_normalize_inversa($eve_muj), 14 );
			$pdf->ezText ( "<b>Total participantes:</b>   ".($eve_muj+$eve_hom), 14 );
		
		}
	
}
function getNombreContacto($cpe_cod)
{
	$dbz=new MySQL();
	$con_cod=$dbz->getval("cpc_con_cod","SELECT cpc_con_cod FROM contactopersona_contacto WHERE cpc_cpe_cod=$cpe_cod LIMIT 1");
	if(isset($con_cod))
	{
		$nombre_contacto="";
		$nombre_contacto=$dbz->getval("con_nom","SELECT con_nom FROM contacto WHERE con_cod=$con_cod LIMIT 1");
		return $nombre_contacto;
	}
	else return "XXXXX";
}
function setBlanco($texto) {
	if (isset ( $texto )) {
		return $texto;
	} else
		return "";

}
?>