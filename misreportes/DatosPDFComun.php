<?php
//session_start ();
class DatosPDFComun {
	function setPieDePagina($pdf, $cabecera,$nombre) {
		$all = $pdf->openObject ();
		$pdf->saveState ();
		$pdf->setStrokeColor ( 0, 0, 0, 1 );
		
		$pdf->line ( 50, 70, 548, 70 );
		$pdf->line ( 50, 780, 548, 780 );
		
		$pdf->addText ( 50, 800, 8, "$cabecera" );
		
		//$pdf->addText ( 50, 30, 8, "Usuario: " . $_SESSION ["usuario"] ["name"] );
		$pdf->addText ( 50, 30, 8,  $nombre );
		
		//$pdf->addText(50,34,6,'http://ros.co.nz/pdf - http://www.sourceforge.net/projects/pdf-php');
		$pdf->addText ( 400, 30, 8, $this->Dia () . ", " . date ( "d" ) . " de " . $this->Mes () . " de " . date ( "Y" ) );
		$pdf->restoreState ();
		$pdf->closeObject ();
		$pdf->addObject ( $all, 'all' );
	
	}
	function getInfoPDF($pdf) {
		$datacreator = array ('Title' => 'Informe Nº1', 'Author' => 'FDTA-VALLES', 'Subject' => 'INFORME 1', 'Creator' => 'info@fdta-valles.com', 'Producer' => 'http://www.fdta-valles.com' );
		$pdf->addInfo ( $datacreator );
	}
	function Mes() {
		$dateMes = date ( "m" );
		$mes = Array ("", "enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre" );
		return $mes [intval ( $dateMes )];
	}
	function Dia() {
		$dateDia = date ( "w" );
		
		$dia = Array ("", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado", "Domingo" );
		return $dia [intval ( $dateDia )];
	}

}

?>