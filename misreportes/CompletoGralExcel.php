<?php
//include_once '../includes/php_functions.inc.php';
include_once '../lib/mysql/mysql.php';
include_once 'DatosMatriz.php';
class CompletoGralExcel
{
	
	/*****************************************************************************/
	/*****************************************************************************/
	/*****************************************************************************/
	/*****************************************************************************/
	function estadoactual_Titulos($financiadores,$controlable)
	{
		
		$titulos=array();
		$titulos[]="Estado actual";
		$titulos[]="Programas";
		$financiadores=$this->getFinanciadoresCods($controlable,$financiadores);
		foreach ($financiadores as $index=>$valor)
		{	
			$titulos[]=$valor;
		}
		$titulos[]="Total";

		return $titulos;
	}
	function estadoactual($financiadores,$programas,$proyecto_tipo,$controlable="1",$estado="1",$desde="0",$hasta="0")
	{
		
		$financiadores=$this->getFinanciadoresCods($controlable,$financiadores);
		$programas=$this->getProgramaCods($programas);
		
		$datos_fila=array();
		
		foreach ($programas as $index=>$valor)
		{
			
			$total=0;
			$datos=array();
			
			
			if($estado=="-1")
				$datos[]="En Proceso";
			if($estado=="1")
				$datos[]="En Ejecución";
			if($estado=="0")
				$datos[]="Concluido";
			$datos[]=$valor;
			
			foreach ($financiadores as $index_c=>$valor_c)
			{
				$cantidad=0;
				$cantidad=$this->getFinanciadorPrograma($index,$index_c,$estado,$proyecto_tipo,$desde,$hasta);
				
				$total+=$cantidad;

				$datos[]=$cantidad;
			}
			$datos[]=$total;
			$datos_fila[]=$datos;
			
		}
		
		
		$datos_fila[]=$this->getFilaTotalesFinanciador($datos_fila);
		
		
		return $datos_fila;
	}
	function getFilaTotalesFinanciador($datos)
	{
		$total_indiv=array();
		
		foreach ($datos as $index=>$valor)
		{
			$cont=0;
			foreach ($valor as $index2=>$valor2)
			{
				if(!isset($total_indiv[$cont]))
					$total_indiv[$cont]="";
				if($cont>1)
				{
					$num_temp=0;
					$num_temp=intval($total_indiv[$cont]);
					$num_temp+=$valor2;
					$total_indiv[$cont]="$num_temp";
				}
				else $total_indiv[$cont]="";
				$cont++;
			}
		}
		return $total_indiv;
	}
	function getFinanciadorPrograma($pgr_cod,$cod_cod,$estado,$pti_cod,$desde="0",$hasta="0")
	{
		$dbx=new MySQL();
		$desde_sql="";
		$hasta_sql="";
		if($desde!="0")
			$desde_sql=" AND p.pro_fef>='$desde' ";
		if($hasta!="0")
			$hasta_sql=" AND p.pro_fef<='$hasta' ";
		$num=$dbx->getval("num","SELECT count(DISTINCT(p.pro_cod))as num   FROM proyecto p,contacto c,proyecto_financiador pf
		WHERE p.pro_pgr_cod=$pgr_cod AND p.pro_cod=pf.pfi_pro_cod AND pf.pfi_fin_cod=$cod_cod AND p.pro_pti_cod=$pti_cod AND p.pro_sta=$estado $desde_sql $hasta_sql");
		if(!isset($num) || $num=="")
			$num=0;
		else $num=intval($num);
		return $num;
	}
	/**************Programas*******************/
	function getPrograma()
	{
		$dby=new MySQL();
		
		$programas=array();
		if ($dby->query ( "SELECT pg.pgr_cod,pg.pgr_nom FROM programa pg ORDER BY pg.pgr_nom " )) 
		{
			while($dby->get())
			{
				$programas[$dby->field('pgr_cod')]=$dby->field('pgr_nom');
			}
		}
		return $programas;
	}
	function getProgramaCods($cods)
	{
		if($this->esFull($cods))
			return $this->getPrograma();
		else
		{
			$dby=new MySQL();
			
			$programas=array();
			if ($dby->query ( "SELECT pg.pgr_cod,pg.pgr_nom FROM programa pg ORDER BY pg.pgr_nom " )) 
			{
				while($dby->get())
				{
					foreach ($cods as $index=>$valor)
					{
						if($valor==$dby->field('pgr_cod'))
						{
							$programas[$dby->field('pgr_cod')]=$dby->field('pgr_nom');
						}
					}
				}
			}
			return $programas;
		}
	}
	/*function normalizarProgramas($programas)
	{
		$this->getpro
		
	}*/
	/*******************************************/
	/**************Componentes*******************/
	function getComponente()
	{
		$dby=new MySQL();
		
		$componentes=array();
		if ($dby->query ( "SELECT pg.cmp_cod,pg.cmp_nom FROM componente pg ORDER BY pg.cmp_nom " )) 
		{
			while($dby->get())
			{
				$componentes[$dby->field('cmp_cod')]=$dby->field('cmp_nom');
			}
		}
		return $componentes;
	}
	function getComponenteCods($cods)
	{
		$dby=new MySQL();
		
		$componentes=array();
		if ($dby->query ( "SELECT pg.cmp_cod,pg.cmp_nom FROM componente pg ORDER BY pg.cmp_nom " )) 
		{
			while($dby->get())
			{
				foreach ($cods as $index=>$valor)
				{
					if($valor==$dby->field('cmp_cod'))
					{
						$componentes[$dby->field('cmp_cod')]=$dby->field('cmp_nom');
						break;
					}
				}
			}
		}
		return $componentes;
	}
	
	/*******************************************/
	
	/**************Financiadores*******************/
	function getFinanciadores($controlable)
	{
		$dbx=new MySQL();
		$financiadores=array();
		if ($dbx->query ( "SELECT c.`con_cod`,c.`con_nom`  FROM tipo_financiador tf, proyecto_financiador pf,contacto c
				WHERE pf.`pfi_fin_cod`=c.con_cod AND tf.`tipo_financiador`=pf.`pfi_tfi_cod` AND tf.`controlable`=$controlable ORDER BY c.`con_nom`" )) {
			while ( $dbx->get () ) {
				$financiadores[$dbx->field ( 'con_cod' )]= $dbx->field ( 'con_nom' );
			}
		}
		return $financiadores;
	}
	function getFinanciadoresCods($controlable,$cods)
	{
		if($this->esFull($cods))
			return $this->getFinanciadores($controlable);
		else
		{
			$dbx=new MySQL();
			$financiadores=array();
			if ($dbx->query ( "SELECT c.`con_cod`,c.`con_nom`  FROM tipo_financiador tf, proyecto_financiador pf,contacto c
					WHERE pf.`pfi_fin_cod`=c.con_cod AND tf.`tipo_financiador`=pf.`pfi_tfi_cod` AND tf.`controlable`=$controlable ORDER BY c.`con_nom`" )) {
				while ( $dbx->get () ) {
					foreach ($cods as $index=>$valor)
					{
						if($valor==$dbx->field('con_cod'))
						{
					
							$financiadores[$dbx->field ( 'con_cod' )]= $dbx->field ( 'con_nom' );
						}
					}
				}
			}
			return $financiadores;
		}
	}
	/*******************************************/
	/**************Tipo de proyectos*******************/
	function getTipodeProyecto()
	{
		$dbx=new MySQL();
		$tipo_proyecto=array();
		if ($dbx->query ( "SELECT pti_cod,pti_nom FROM proyecto_tipo ORDER BY pti_nom" )) {
			while ( $dbx->get () ) {
				$tipo_proyecto[$dbx->field ( 'pti_cod' )]= $dbx->field ( 'pti_nom' );
			}
		}
		return $tipo_proyecto;
		
	}
	
	function getTipodeProyectoCods($cods)
	{
		if($this->esFull($cods))
			return $this->getTipodeProyecto();
		else
		{
			$dbx=new MySQL();
			$tipo_proyecto=array();
			if ($dbx->query ( "SELECT pti_cod,pti_nom FROM proyecto_tipo ORDER BY pti_nom" )) {
				while ( $dbx->get () ) {
					foreach ($cods as $index=>$valor)
					{
						if($valor==$dbx->field('pti_cod'))
						{
							$tipo_proyecto[$dbx->field ( 'pti_cod' )]= $dbx->field ( 'pti_nom' );
						}
					}
				}
			}
			return $tipo_proyecto;
		}
		
	}
	/*******************************************/
	function getComponenteCod($cmp_cod)
	{
		$dby=new MySQL();
		
		$componentes=array();
		if ($dby->get ( "SELECT pg.cmp_nom FROM componente pg WHERE pg.cmp_cod=$cmp_cod" )) 
		{
			return $dby->field('cmp_nom');
			
		}
		else return "No Disponible";
	}
	/*******************************/
	function esFull($cods)
	{
		$full=FALSE;
		foreach ($cods as $index=>$valor)
		{
			if($valor=="X")
			{
				$full=TRUE;
				break;
			}
		}
		return $full;
	}
	/*****************************************************/
	/**********************Presupuesto de proyectos*************************/
	function getPresupuestos($cods_finan,$estado)
	{
		/*$financiadores_presupuesto = "";
		$financiadores_presupuesto_total = "";*/
		$monto_total=0;
		$monto_total_cumplido=0;
		$porcentaje_pagos="";
		
		
		$monto_total_fdta=0;
		$monto_total_cumplido_fdta=0;
		$porcentaje_pagos_fdta="";
		
		
		$dbx=new MySQL();
		$dby=new MySQL();
		$dbz=new MySQL();
		if($dbz->query("SELECT pro_cod FROM proyecto"))
		{
			
			while($dbz->get())
			{
				$pro_cod=$dbz->field('pro_cod');
				if ($dbx->query ( "SELECT c.con_cod,c.`con_nom`,pf.pfi_cod  FROM tipo_financiador tf, proyecto_financiador pf,contacto c
						WHERE pf.`pfi_fin_cod`=c.con_cod AND tf.`tipo_financiador`=pf.`pfi_tfi_cod` AND tf.`controlable`=1
						AND pf.`pfi_pro_cod`=$pro_cod" )) {
					while ( $dbx->get () ) 
		
					{
							
							$cod_contacto = $dbx->field ( 'con_cod' );
							$procede=FALSE;
							foreach ($cods_finan as $index_t=>$valor_t)
							{
								//$porcentaje_pagos_fdta.="$valor_t -- ";
								if($cod_contacto==$index_t)
								{
									
									$procede=TRUE;
									break;
								}
							}
							if($procede)
							{
							
							
								$cod_financiador_actual = $dbx->field ( 'pfi_cod' );
								
								$montoalmacenadopago_individual = $dby->getval ( "suma_ind", "SELECT SUM(plp_mon) AS suma_ind FROM proyecto_financiador,planificacion_pago
															WHERE proyecto_financiador.pfi_cod=planificacion_pago.plp_pfi_cod
															AND proyecto_financiador.pfi_pro_cod=$pro_cod AND planificacion_pago.plp_est=1 AND planificacion_pago.plp_pfi_cod=$cod_financiador_actual" );
								
								if(!isset($montoalmacenadopago_individual) || $montoalmacenadopago_individual=="")
									$montoalmacenadopago_individual=0;
								else $montoalmacenadopago_individual=intval($montoalmacenadopago_individual);
								
								$monto_financiador_total = $dby->getval ( "monto_financiamiento", "SELECT pf.`pfi_mon` AS monto_financiamiento FROM `proyecto_financiador` pf
															WHERE pf.`pfi_cod`=$cod_financiador_actual LIMIT 1" );

								if(!isset($monto_financiador_total) || $monto_financiador_total=="")
									$monto_financiador_total=0;
								else $monto_financiador_total=intval($monto_financiador_total);
								
								$monto_total+=$monto_financiador_total;
								$monto_total_cumplido+=$montoalmacenadopago_individual;
								/*$monto_total_cumplido+=$montoalmacenadopago_individual;
								$monto_total+=$monto_financiador_total;
								
								
								
								if ($monto_financiador_total > $montoalmacenadopago_individual) {
									$monto_financiador_total = number_format ( $monto_financiador_total, 2 );
									$montoalmacenadopago_individual = number_format ( $montoalmacenadopago_individual, 2 );
									$financiadores_presupuesto .=  $montoalmacenadopago_individual . "";
									$financiadores_presupuesto_total.="$monto_financiador_total";
								} else {
									$monto_financiador_total = number_format ( $monto_financiador_total, 2 );
									$montoalmacenadopago_individual = number_format ( $montoalmacenadopago_individual, 2 );
									$financiadores_presupuesto .= $monto_total_cumplido . "\n";
									$financiadores_presupuesto_total.="$monto_financiador_total\n";
								}*/
								
								
								/**********************MONTO FDTA***************************/
								if ($dbx->get ( "SELECT pyp_mon FROM proyecto_aporte WHERE pyp_pro_cod=$pro_cod AND pyp_apt_cod=0" )) //fdta
								{
									$total_fdta = intval($dbx->field ( 'pyp_mon' ));
								}
								else
									$total_fdta = 0;
								if(!isset($total_fdta) || $total_fdta=="")
									$total_fdta=0;
							
								$montoalmacenadoaporte_fdta = $dby->getval ( "suma", "SELECT SUM(pap_mon) AS suma FROM planificacion_aporte WHERE pap_pro_cod=$pro_cod AND pap_tip=0 AND pap_sta=1" );
								
								if(!isset($montoalmacenadoaporte_fdta) || $montoalmacenadoaporte_fdta=="")
									$montoalmacenadoaporte_fdta=0;
									
								
									
									
								$monto_total_fdta+=intval($total_fdta);
								$monto_total_cumplido_fdta+=intval($montoalmacenadoaporte_fdta);
							
								/*if ($total_fdta == '0' || $total_fdta=="No se pudo obtener\nel total FDTA")
									$porcentaje_fdta = '0%';
								else
									$porcentaje_fdta = round ( $montoalmacenadoaporte_fdta * 100 / $total_fdta, 0 )."%";
								
								$total_fdta = number_format ( $total_fdta, 2 );
								$montoalmacenadoaporte_fdta = number_format ( $montoalmacenadoaporte_fdta, 2 );*/
							
							
							}
						
					}
					
					
		
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					/*if($monto_total>0)
					{
						$financiadores.="<b><i>TOTAL</i></b>";
						$financiadores_presupuesto .=  number_format($monto_total_cumplido,2) ."\n";
						$financiadores_presupuesto_total .= number_format($monto_total,2)."\n";
						if($monto_total>0)
							$porcentaje_pagos.=($monto_total_cumplido*100/$monto_total)."%\n";
						else $porcentaje_pagos.="0%\n";
					}*/
				}
			}
		}
		
		if($monto_total>0)
			$porcentaje_pagos.=($monto_total_cumplido*100/$monto_total)."%";
		else $porcentaje_pagos.="0%";
		
		if($monto_total_fdta>0)
			$porcentaje_pagos_fdta.=($monto_total_cumplido_fdta*100/$monto_total_fdta)."%";
		else $porcentaje_pagos_fdta.="0%";
		
		$presupuesto=array("programado"=>"$monto_total","ejecutado"=>"$monto_total_cumplido","porcentaje"=>"$porcentaje_pagos",
		"fdta_prog"=>"$monto_total_fdta","fdta_cumplido"=>"$monto_total_cumplido_fdta","fdta_porcent"=>"$porcentaje_pagos_fdta");
		
		return $presupuesto;
		
	}
	
	

	
	
}


?>