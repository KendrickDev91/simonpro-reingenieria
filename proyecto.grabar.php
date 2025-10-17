<?php
session_start ();
error_reporting ( 0 );
if (! isset ( $str_path_inc ) || $str_path_inc == "../")
	$str_path_inc = "";
require_once $str_path_inc . "includes/time_ini.inc.php";
require_once $str_path_inc . "includes/login_check.inc.php";
require_once $str_path_inc . "includes/libraries.inc.php";
require_once $str_path_inc . "includes/functions.proyecto.edit.inc.php";
require_once $str_path_inc . "includes/var_config.inc.php";
require_once $str_path_inc . "functions/login_check.func.php";
//$xajax->processRequest ();
//$xajax->printJavascript ();
if (isset ( $_GET ['pro_cod'] )) {
	$_SESSION ['pro_cod'] = $_GET ['pro_cod'];
	$pro_cod = $_GET ['pro_cod'];

} else {
	
	$pro_cod = - 1;

}

/*echo "<pre>";
print_r($_REQUEST);
print_r($_FILES);
echo "</pre>";
*/
/*if ($_FILES["archivo"]["error"] > 0)
  {
  echo "Error: " . $_FILES["file"]["error"] . "<br>";
  }
else
  {
  echo "Upload: " . $_FILES["file"]["name"] . "<br>";
  echo "Type: " . $_FILES["file"]["type"] . "<br>";
  echo "Size: " . ($_FILES["file"]["size"] / 1024) . " kB<br>";
  echo "Stored in: " . $_FILES["file"]["tmp_name"];
  }
*/  
/*gggggggggg*/

//GRABAR DATOS EN LOTE
if (isset($_POST['sexo'])){
		$dby = new MySql ( );
		$dbx = new MySql ( );
		$sexo=$_POST["sexo"];
		$cargo=$_POST["cargo"];
		$telefono=$_POST["telefono"];
		$tiposbeneficiario=$_POST["tipobeneficiario"];
		$ci=$_POST["ci"];
		$materno=$_POST["materno"];
		$paterno=$_POST["paterno"];
		$nombre=$_POST["nombre"];
		$comunidad=$_POST["municipio"];
		$msg_errors=array();
		$indice=1;
		foreach($_POST['municipio'] as $key=>$dato){
			$msg_error="";
			$data['ben_bet_cod'] = $tiposbeneficiario[$key];
			$data['pbe_pco_cod'] = $comunidad[$key];
			$data['ben_nom'] = ($nombre[$key]);
			$data['ben_app'] = ($paterno[$key]);
			$data['ben_apm'] = ($materno[$key]);
			$data['ben_doc'] = $ci[$key];
			$data['ben_cargo'] = $cargo[$key];
			$data['ben_tel'] = $telefono[$key];
			$data['ben_sex'] = $sexo[$key];
			$data['ben_lat'] = "";
			$data['ben_lon'] = "";
			$data['ben_alt'] = "";
			$data['pbe_pro_cod']=$pro_cod;
			$data['pbe_dem_cod']=$pro_cod;
			if ($data ['ben_bet_cod'] == '-1'){
				$msg_error .= "No se selecciono el tipo de beneficiario.\n";
				$msg_errors[]=$msg_error;
				continue;
			}

			if ($data ['pbe_pco_cod'] == '-1'){
				$msg_error .= "No se selecciono la comunidad beneficiada.\n";
				$msg_errors[]=$msg_error;
				continue;
			}
			else
				$pbe_pco_cod = $data ['pbe_pco_cod'];

			if (! isset ( $data ['ben_nom'] ) || $data ['ben_nom'] == ""){
				$msg_error .= "No ingreso el nombre del beneficiario.\n";
				$msg_errors[]=$msg_error;
				continue;
			}
			else {
				$ben_nom = trim ( $data ['ben_nom'] );
			}

			if (! isset ( $data ['ben_app'] ) || $data ['ben_app'] == ""){
				$msg_error .= "No ingreso el apellido paterno del beneficiario.\n";
				$msg_errors[]=$msg_error;
				continue;
			}
			else {
				$ben_app = trim ( $data ['ben_app'] );
			}

			if (! isset ( $data ['ben_apm'] ) || $data ['ben_apm'] == "")
				$ben_apm = " AND b.ben_apm =''";
			else
				$ben_apm = " AND b.ben_apm ='" .utf8_decode(trim ( ($data ['ben_apm'] )) ). "' ";

			if (! isset ( $data ['ben_doc'] ) || $data ['ben_doc'] == "")
				$ben_doc = "";//" AND b.ben_doc ='" . trim ( $data ['ben_doc'] ) . "' ";
			else
				$ben_doc = "";//" AND b.ben_doc ='" . trim ( $data ['ben_doc'] ) . "' ";

			if ($dbx->query ("SELECT b.ben_cod FROM beneficiario b WHERE b.ben_nom='".utf8_decode($ben_nom)."' AND b.ben_app ='".utf8_decode($ben_app)."' $ben_apm ")) {
				if ( $dbx->get()){
					$ben_cod = $dbx->field ('ben_cod');
					if (isset($_SESSION['eve_cod']))
						$data_proy_ben ["pbe_eve_cod"] = $_SESSION['eve_cod'];								
					else
						$data_proy_ben ["pbe_eve_cod"] = 0;
					if ($dby->get("SELECT pb.pbe_cod FROM proyecto_beneficiario pb WHERE pb.pbe_ben_cod=$ben_cod AND pb.pbe_pco_cod=$pbe_pco_cod AND pb.pbe_eve_cod=".$data_proy_ben ["pbe_eve_cod"])){
						$msg_error .= ("El BENEFICIARIO $ben_app ".(isset($data["ben_apm"])?$data["ben_apm"]:"")." $ben_nom ya fue registrado anteriormente, no se lo puede introducir nuevamente.");
						$msg_errors[]=$msg_error;
					}
					else{
						$msg_error .= "Solo se agrega al evento.";
						$data_proy_ben ["pbe_fre"] = date("Y-m-d");
						$data_proy_ben ["pbe_pro_cod"] = $data ['pbe_pro_cod'];
						$data_proy_ben ["pbe_ben_cod"] = $ben_cod;

						if($data["pbe_dem_cod"]==""){
							unset($data["pbe_dem_cod"]);
							$data_proy_ben ["pbe_dem_cod"]="NULL";
						}
						else $data_proy_ben ["pbe_dem_cod"] = $data ['pbe_dem_cod'];
						$data_proy_ben ["pbe_pco_cod"] = $data ['pbe_pco_cod'];
						if (isset ( $data ['pbe_obs'] ) && $data ['pbe_obs'] != "")
							$data_proy_ben ["pbe_obs"] = $data ['pbe_obs'];
						$dby->insert ( "proyecto_beneficiario" );
						foreach ( $data_proy_ben as $index => $value ) {
							$dby->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
						}
						if (! $dby->insert ()){
						}
					}
				}
			}
			if ($msg_error != "") {
				$msg_errors[]=$msg_error;
				//echo "Error encontrado fila $indice:\n" . utf8_encode ( $msg_error ) ;
				continue;
				/*return;*/
			}
			if ($msg_error == "") {
				$dbx->insert ( "beneficiario" );
				foreach ( $data as $index => $value ) {
					$dbx->add ( $index, utf8_decode ( $value ) );
				}
				if (! $dbx->insert ()){
					$msg_error .= " - No se pudo guardar al beneficiario(Nivel 1).\n" . $dbx->sql;
					logError("save_beneficiario_proyecto_v2","ERROR:BENEFICIARIOS013","No se pudo guardar al beneficiario(Nivel 1)",$data,NULL,$dby->str_error,$dby->sql);
				} 
				else {
					$data_proy_ben ["pbe_fre"] = date("Y-m-d");
					$data_proy_ben ["pbe_pro_cod"] = $data ['pbe_pro_cod'];
					$data_proy_ben ["pbe_ben_cod"] = mysql_insert_id ();
					if (isset($_SESSION['eve_cod']))
						$data_proy_ben ["pbe_eve_cod"] = $_SESSION['eve_cod'];
					if($data["pbe_dem_cod"]==""){
						unset($data["pbe_dem_cod"]);
						$data_proy_ben ["pbe_dem_cod"]="NULL";
					}
					else $data_proy_ben ["pbe_dem_cod"] = $data ['pbe_dem_cod'];
					$data_proy_ben ["pbe_pco_cod"] = $data ['pbe_pco_cod'];
					if (isset ( $data ['pbe_obs'] ) && $data ['pbe_obs'] != "")
						$data_proy_ben ["pbe_obs"] = $data ['pbe_obs'];
					$dby->insert ( "proyecto_beneficiario" );
					foreach ( $data_proy_ben as $index => $value ) {
						$dby->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					}
					if (! $dby->insert ()){
						$msg_error .= " - No se pudo guardar al beneficiario(Nivel 2).";
						logError("save_beneficiario_proyecto_v2","ERROR:BENEFICIARIOS014","No se pudo guardar al beneficiario(Nivel 2)",$data,NULL,$dby->str_error,$dby->sql);
						$dby->delete ( "beneficiario", "ben_cod=" . $data_proy_ben ["pbe_ben_cod"] );
					}
				}
			}	
			$indice++;	
		}
		if(!empty($msg_errors)){
			echo implode("\n",$msg_errors);
			if ($indice>1)
				echo "Se grabaron ".($indice-1)." registros";
		}
		else
			echo "Se grabaron ".($indice-1)." registros";
	}