<?php

class Beneficiarios {
	function Beneficiarios() {
	}
	function getPanelBeneficiarios($objResponse, $pro_cod) {
		
		$my_return = "";
		
		$my_return .= "HOLA";
		
		$objResponse->clear ( "divBeneficiarios", "innerHTML" );
		
		$objResponse->assign ( "divBeneficiarios", "innerHTML", utf8_encode ( $my_return ) );
		
		return $objResponse;
	}

}

?>