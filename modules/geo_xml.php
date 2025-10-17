<?php

require_once '../lib/mysql/mysql.php';
if (isset ( $_GET ['bc'] )) {
	$consulta = "SELECT * FROM beneficiario ben_cod=" . $_GET ['bc'];
	$dbx = new MySQL ( );
	
	$dom = new DOMDocument ( "1.0" );
	$node = $dom->createElement ( "beneficiarios" );
	$parnode = $dom->appendChild ( $node );
	
	if ($dbx->query ( $consulta )) {
		header ( "Content-type: text/xml" );
		while ( $dbx->get () ) {
			// ADD TO XML DOCUMENT NODE  
			$node = $dom->createElement ( "beneficiario" );
			$newnode = $parnode->appendChild ( $node );
			$newnode->setAttribute ( "nombre", $dbx->field ( 'ben_nom' ) . " " . $dbx->field ( 'ben_app' ) );
			$newnode->setAttribute ( "lat", $dbx->field ( 'ben_lat' ) );
			$newnode->setAttribute ( "lng", $dbx->field ( 'ben_lon' ) );
			//$newnode->setAttribute ( "type", $row ['type'] );
		}
		echo $dom->saveXML ();
	} else
		echo "no se encontro xml";
} else
	echo "Respuesta vacia..."?>