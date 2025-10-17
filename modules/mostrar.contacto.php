
<?php
$str_path_inc = "../";
include '../lib/mysql/mysql.php';
$dbx = new MySQL ( );
$dby = new MySQL ( );

if (isset ( $_GET ['cc'] ))
	$codigo_contacto = $_GET ['cc'];
else
	$msg_error = "Codigo de contacto no valido.";

if ($dbx->get ( "SELECT * FROM contacto WHERE con_cod=$codigo_contacto" ))
	$nombre = $dbx->field ( 'con_nom' );
else
	$nombre = "No se pudo obtener";

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Contacto</title>
<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>css/estilos.css" />

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>css/tables.css" />

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>css/modaldbox.css" />

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>lib/dtree/dtree.css" />

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>css/tabs.css" />

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>lib/dragdrop/dragdrop.css" />

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>css/modules.css" />

<link rel="stylesheet" type="text/css"
	href="<?php
	echo $str_path_inc;
	?>css/link_menu.css" />
</head>

<body>

<strong>
<h2><?php
echo $nombre;
?></h2>
</strong>
<br />

<table width='80%' border='0' class="table">

<?php

if ($msg_error != "") {
	echo "<tr><td>$msg_error</td></tr>";
} else {
	if ($dbx->get ( "SELECT * FROM contacto WHERE con_cod=$codigo_contacto" )) {
		foreach ( $dbx->fields as $index => $value ) 

		{
			
			if (! is_integer ( $index ) && $index != 'con_cod') 

			{
				eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
				
				if ($index == 'con_nom')
					
					$index = "Nombre:";
				if ($index == 'con_sig')
					
					$index = "Sigla:";
				if ($index == 'con_nit')
					
					$index = "NIT:";
				if ($index == 'con_dir')
					
					$index = "Direccion:";
				if ($index == 'con_te1')
					
					$index = "Telefono 1:";
				if ($index == 'con_te2')
					
					$index = "Telefono 2:";
				if ($index == 'con_cel')
					
					$index = "Celular:";
				if ($index == 'con_fax')
					
					$index = "FAX:";
				if ($index == 'con_ma1')
					
					$index = "E-Mail 1:";
				if ($index == 'con_ma2')
					
					$index = "E-Mail 2:";
				if ($index == 'con_www')
					
					$index = "Sitio WEB:";
				if ($index == 'con_dep_cod') {
					
					$index = "Departamento:";
					$value = $dby->getval ( "nombre_dep", "SELECT dep_nom AS nombre_dep FROM departamento WHERE dep_cod=$value" );
				}
				if ($index == 'con_prv_cod') {
					
					$index = "Provincia:";
					$value = $dby->getval ( "nombre_prv", "SELECT prv_nom AS nombre_prv FROM provincia WHERE prv_cod='$value'" );
				}
				if ($index == 'con_mun_cod') {
					
					$index = "Municipio:";
					$value = $dby->getval ( "nombre_mun", "SELECT mun_nom AS nombre_mun FROM municipio WHERE mun_cod='$value'" );
				}
				if ($index == 'con_fin') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es Financiador:";
				}
				if ($index == 'con_cof') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es CoFinanciador:";
				}
				if ($index == 'con_ofe') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es Oferente/Ejecutor:";
				}
				if ($index == 'con_dem') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es Demandante/Asociacion:";
				}
				if ($index == 'con_otr') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es Otro Contacto:";
				}
				if ($index == 'con_soc') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es Socio:";
				}
				if ($index == 'con_fun') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Es Miembro:";
				}
				if ($index == 'con_agr') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Agro Relacionado:";
				}
				if ($index == 'con_pri') {
					if ($value == '1')
						$value = "Si";
					else
						$value = "No";
					$index = "Oficina Principalr:";
				}
				if ($index == 'con_act')
					
					$index = "Actividades:";
				if ($index == 'con_pro')
					
					$index = "Productos:";
				if ($index == 'con_geo')
					
					$index = "Area Geografica:";
				if ($index == 'con_obs')
					
					$index = "Observaciones:";
				
				echo "<tr><td>$index</td><td>$value</td></tr>\n";
			
			}
		
		}
		
		$consulta = "SELECT cp.`cpe_cod`,cp.`cpe_nom`,cp.`cpe_app`,cp.`cpe_apm`,cp.`cpe_dir`,
						cp.`cpe_te1`,cp.`cpe_cel`,cp.`cpe_mai`,cp.`cpe_car`,cp.`cpe_act`,cp.`cpe_obs`
						FROM contacto_persona cp, contactopersona_contacto cpc
						WHERE cp.`cpe_cod`=cpc.`cpc_cpe_cod` AND cpc.`cpc_con_cod`=$codigo_contacto  AND cpc.`cpc_pco`=1";
		
		$texto_pdf_conta = "";
		if ($dby->query ( $consulta )) {
			$contactos = "";
			$contactos .= "<table border='0' width='100%'>";
			while ( $dby->get () ) {
				$fono = "";
				if ($dby->field ( 'cpe_te1' ) != "")
					$fono = "(" . $dby->field ( 'cpe_te1' ) . ")";
				$mail = "";
				if ($dby->field ( 'cpe_mai' ) != "")
					$mail = "(" . $dby->field ( 'cpe_mai' ) . ")";
				$contactos .= "<tr><td style='border:0 none;'>" . $dby->field ( 'cpe_nom' ) . " " . $dby->field ( 'cpe_app' ) . " " . $dby->field ( 'cpe_apm' ) . "$fono $mail</td></tr>";
				$texto_pdf_conta .= $dby->field ( 'cpe_nom' ) . " " . $dby->field ( 'cpe_app' ) . " " . $dby->field ( 'cpe_apm' ) . $fono . " " . $mail;
			}
			$contactos .= "</table>";
		} else
			$contactos = "";
		echo "<tr><td>Contactos</td><td>$contactos</td></tr>\n";
	}
}
?>
<tr>
		<td style="border-style: none;"><br />
		&nbsp;</td>
		<td align="right" style="border-style: none;"><input value="Cerrar"
			type="button" onclick="javascript:window.close();" align="right" /></td>
	</tr>

</table>



</body>
</html>