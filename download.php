<?php

require_once $str_path_inc . "includes/libraries.inc.php";

error_reporting ( 0 );

$doc_nom = $_GET ["loc"];

$doc_cod = $_GET ["cod"];

$file = "documentos/$doc_cod.file";

$dbx = new MySql ( );

$nombre = $dbx->getval ( "doc_fil", "SELECT doc_fil FROM documento WHERE doc_cod=$doc_cod " );

header ( "Content-type: application/octet-stream" );

header ( "Content-Disposition: attachment; filename=\"$nombre\"\n" );

$fp = fopen ( $file, 'r' );

fpassthru ( $fp );
fclose ( $fp );

?>
