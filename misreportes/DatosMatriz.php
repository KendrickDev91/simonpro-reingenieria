<?php


class DatosMatriz
{
	
	var $header;
	var $datos;
	function DatosMatriz($header,$datos)
	{
		$this->header=array();
		$this->datos=array();
		$this->header=$header;
		$this->datos=$datos;
	}


}

?>