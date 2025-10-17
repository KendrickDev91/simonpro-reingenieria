<?php
function redimencionarCelda($texto, $pos_titulo) {
	if (strlen ( $texto ) > 5) {
		$new_text = "";
		$limi = 30;
		$texto = ereg_replace ( "<br/>", "\n", $texto );
		$texto = ereg_replace ( "<font color='#0033FF' size='-2'>", "", $texto );
		$texto = ereg_replace ( "<font color='#FF0000'>", "", $texto );
		$texto = ereg_replace ( "</font>", "", $texto );
		if ($pos_titulo == 22 || $pos_titulo == 10) {
			for($i = 0; $i < strlen ( $texto ); $i ++) {
				if ($texto [$i] == ",") {
					$new_text .= "\n";
				} else {
					$new_text .= $texto [$i];
				}
			
			}
		} else {
			if ($pos_titulo == 1 || $pos_titulo == 22) {
				if (strlen ( $texto ) > 40)
					$limi = 30;
				else
					$limi = 150; /*nunca se dara este tamaño si se controla menor qu 30*/
			}
			for($i = 0; $i < strlen ( $texto ); $i ++) {
				if ($i % $limi == 0) {
					$new_text .= "\n" . $texto [$i];
				} else {
					$new_text .= $texto [$i];
				}
			
			}
		}
		return $new_text;
	} else
		return $texto;

}

function setBlancoGraficas($texto, $limit = 70) {
	if (isset ( $texto )) {
		$texto = ereg_replace ( "\n", " ", $texto );
		$texto = ereg_replace ( "//", "/", $texto );
		$texto = ereg_replace ( "/ /", "/", $texto );
		return redimencionarCeldaGraficas ( $texto, $limit );
	} else
		return "&nbsp;";

}

function redimencionarCeldaGraficas($texto, $limi = 70) {
	if (strlen ( $texto ) > 5) {
		$new_text = "";
		/*
			$texto = ereg_replace ( "<br/>", "\n", $texto );
			$texto = ereg_replace ( "<font color='#0033FF' size='-2'>", "", $texto );
			$texto = ereg_replace ( "<font color='#FF0000'>", "", $texto );
			$texto = ereg_replace ( "</font>", "", $texto );
			$texto = char_normalize_inversa($texto);*/
		
		$bandera = FALSE;
		for($i = 0; $i < strlen ( $texto ); $i ++) {
			
			if (($i % $limi) == 0 && $i > 0)
				$bandera = TRUE;
			if ($bandera) {
				if ($texto [$i] == "," || $texto [$i] == " ") {
					$new_text .= "\n";
					$bandera = FALSE;
				}
			}
			$new_text .= $texto [$i];
		
		}
		
		return $new_text;
	} else
		return $texto;

}

function soloTamanoTexto($texto) {
	$new_texto = "";
	for($i = 0; $i < 50; $i ++) {
		if (isset ( $texto )) {
			if (isset ( $texto [$i] ))
				$new_texto .= $texto [$i];
			else
				$new_texto .= " ";
		} else
			$new_texto .= " ";
	}
	return $new_texto;
}
?>