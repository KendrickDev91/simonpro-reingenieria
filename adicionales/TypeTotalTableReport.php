<?php

class TypeTotalTableReport implements Serializable {
	public $valor=0.0;
	public $tipo="NONE";
	function __construct($valor,$tipo) {
		settype($tipo, "string");
		$this->valor=$valor;
		$this->tipo=$tipo;
	}
	/**
	 * @see Serializable::serialize()
	 *
	 */
	public function serialize() {
		return $this->__sleep();
	}
	
	public function __toString()
    {
        return "VALOR:".$this->valor."  TIPO:".$this->tipo;
    }
	
	
	/**
	 * @see Serializable::unserialize()
	 *
	 * @param serialized $serialized
	 */
	public function unserialize($serialized) {
		$this->valor = unserialize($serialized);
	}
	
	
	public function __sleep() {
        return array("\\0TypeTotalTableReport\\0valor","\\0TypeTotalTableReport\\0tipo");
    }
	/**
	 * @return unknown
	 */
	public function getTipo() {
		return $this->tipo;
	}
	
	/**
	 * @return unknown
	 */
	public function getValor() {
		return $this->valor;
	}
	
	/**
	 * @param unknown_type $tipo
	 */
	public function setTipo($tipo) {
		$this->tipo = $tipo;
	}
	
	/**
	 * @param unknown_type $valor
	 */
	public function setValor($valor) {
		$this->valor = $valor;
	}

	
	
}

?>