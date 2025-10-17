<?php

$comienzo = explode ( " ", $m );

$final = explode ( " ", microtime () );

$tiempo = ($final [1] + $final [0]) - ($comienzo [1] - $comienzo [0]);

$tiempo = round ( $tiempo * 1000 ) / 1000;

echo "Generado en $tiempo segundos";

?>
