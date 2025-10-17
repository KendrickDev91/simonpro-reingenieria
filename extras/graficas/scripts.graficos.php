<?php
/***************************************************************************/
/********************************CHART DE INDICADORES********************************/
/***************************************************************************/
function fechasFiltroChart($fec_desde_ini=NULL,$fec_hasta_ini=NULL,$fec_desde_fin=NULL,$fec_hasta_fin=NULL)
{
	$fechas_SQL = " ";
	if(isset($fec_desde_ini))
	{
		if ($fec_desde_ini != - 100 && $fec_desde_ini != "")
			$fechas_SQL = " AND pro_fei>='$fec_desde_ini' ";
		else $fechas_SQL = "";
	}
	
	if(isset($fec_hasta_ini))
	{
		if ($fec_hasta_ini != - 100 && $fec_hasta_ini != "")
			$fechas_SQL = " AND pro_fei<='$fec_hasta_ini' ";
		else $fechas_SQL = "";
	}
	
	
	if(isset($fec_desde_fin))
	{
		if ($fec_desde_fin != - 100 && $fec_desde_fin != "")
			$fechas_SQL = " AND pro_fef>='$fec_desde_fin' ";
		else $fechas_SQL = "";
	}
	
	if(isset($fec_hasta_fin))
	{
		if ($fec_hasta_fin != - 100 && $fec_hasta_fin != "")
			$fechas_SQL = " AND pro_fef<='$fec_hasta_fin' ";
		else $fechas_SQL = "";
	}
	return $fechas_SQL;
}
function generarChartSplash($id_div_splash, $cmp_cod = NULL, $pro_sta = NULL, $pro_cod = NULL,$fec_desde_ini=NULL,$fec_hasta_ini=NULL,$fec_desde_fin=NULL,$fec_hasta_fin=NULL) {
	$cmp_SQL = "";
	if (isset ( $cmp_cod ))
		$cmp_SQL = " AND pro_cmp_cod=$cmp_cod ";
	$pro_sta_SQL = " pro_sta=1 ";
	if (isset ( $pro_sta )) {
		if ($pro_sta == - 100)
			$pro_sta_SQL = " pro_id=pro_id ";
		else
			$pro_sta_SQL = " pro_sta=$pro_sta ";
	}
	$pro_cod_SQL = " ";
	if (isset ( $pro_cod )) {
		if ($pro_cod != - 100 && $pro_cod != "")
			$pro_cod_SQL = " AND pro_cod=$pro_cod ";
		else
			$pro_cod_SQL = "";
	}
	
	$fechas_SQL=fechasFiltroChart($fec_desde_ini,$fec_hasta_ini,$fec_desde_fin,$fec_hasta_fin);
	
	$query = "SELECT pro_id,pro_fis,pro_fin,pro_fei,pro_fef FROM proyecto WHERE $pro_sta_SQL $cmp_SQL $pro_cod_SQL $fechas_SQL GROUP BY pro_id,pro_fis,pro_fin,pro_fei,pro_fef ORDER BY pro_id";
	
	
	$dbx = new MySQL ( );
	$seccionProyectos = "";
	$seccionFisico = "";
	$seccionFinanciero = "";
	$seccionCronologico = "";
	$esPrimero = TRUE;
	
	if ($dbx->query ( $query )) {
		while ( $dbx->get () ) {
			$pro_id = $dbx->field ( "pro_id" );
			$pro_fis = $dbx->field ( "pro_fis" );
			$pro_fin = $dbx->field ( "pro_fin" );
			$pro_fei = $dbx->field ( "pro_fei" );
			$pro_fef = $dbx->field ( "pro_fef" );
			
			if ($esPrimero) {
				$seccionProyectos .= "'$pro_id'";
				$seccionFisico .= "$pro_fis";
				$seccionFinanciero .= "$pro_fin";
				$diasCalculadosArray = getDias ( $pro_fei, $pro_fef );
				if ($diasCalculadosArray ["diastotal"] > 0)
					$calculoCronologico = ($diasCalculadosArray ["diasrestantes"] * 100) / $diasCalculadosArray ["diastotal"];
				else
					$calculoCronologico = 0;
				$seccionCronologico .= round ( $calculoCronologico, 0 );
				$esPrimero = FALSE;
			} else {
				$diasCalculadosArray = getDias ( $pro_fei, $pro_fef );
				if ($diasCalculadosArray ["diastotal"] > 0)
					$calculoCronologico = ($diasCalculadosArray ["diasrestantes"] * 100) / $diasCalculadosArray ["diastotal"];
				else
					$calculoCronologico = 0;
				
				$seccionProyectos .= ",'$pro_id'";
				$seccionFisico .= ",$pro_fis";
				$seccionFinanciero .= ",$pro_fin";
				
				$seccionCronologico .= "," . round ( $calculoCronologico, 0 );
			}
		
		}
	}
	
	$fecha = date ( "d/m/Y" );
	
	$codeChart = "
	var chart;
		$(document).ready(function() {
   		chart = new Highcharts.Chart({
      chart: {
         renderTo: '$id_div_splash',
         defaultSeriesType: 'line',
         marginRight: 130,
         marginBottom: 25
      },
       credits: {
        	text: 'http://www.fdta-valles.org',
        	href: 'http://www.fdta-valles.org'
    	  },
      title: {
         text: 'Porcentajes de avance por proyectos',
         x: -20 
      },
      subtitle: {
         text: 'en fecha: $fecha',
         x: -20
      },
      xAxis: {
         categories: [$seccionProyectos],
 		  labels: {
            align: 'center',
            " . ((isset ( $pro_sta ) && $pro_sta == - 100) ? "rotation:90," : "") . "
            style: {
                font: 'normal 8px Verdana, sans-serif'
            }
         },
         gridLineWidth: 1
         
         
      },
     
      yAxis: {
         title: {
            text: 'Porcentaje (%)'
         },
         plotLines: [{
            value: 0,
            width: 1,
            color: '#808080'
         }]
      },
      tooltip: {
         formatter: function() {
                   return '<b>'+ this.series.name +'</b><br/>'+
               this.x +': '+ this.y +'%';
         }
      },
      legend: {
         layout: 'vertical',
         align: 'right',
         verticalAlign: 'top',
         x: -10,
         y: 100,
         borderWidth: 0
      },
      
      series: [{
         name: 'Finaciero',
         data: [$seccionFinanciero]
      }, {
         name: 'Fisico',
         data: [$seccionFisico]
      }, {
         name: 'Cronologico',
         data: [$seccionCronologico]
      }
      ]
   });
   
   
});
   
   ";
	
	/*$codeChart="
	var chart;
$(document).ready(function() {
   chart = new Highcharts.Chart({
      chart: {
         renderTo: '$id_div_splash',
         defaultSeriesType: 'line',
         marginRight: 130,
         marginBottom: 25
      },
      title: {
         text: 'Monthly Average Temperature',
         x: -20 //center
      },
      subtitle: {
         text: 'Source: WorldClimate.com',
         x: -20
      },
      xAxis: {
         categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 
            'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
      },
      yAxis: {
         title: {
            text: 'Temperature (Â°C)'
         },
         plotLines: [{
            value: 0,
            width: 1,
            color: '#808080'
         }]
      },
      tooltip: {
         formatter: function() {
                   return '<b>'+ this.series.name +'</b><br/>'+
               this.x +': '+ this.y +'Â°C';
         }
      },
      legend: {
         layout: 'vertical',
         align: 'right',
         verticalAlign: 'top',
         x: -10,
         y: 100,
         borderWidth: 0
      },
      series: [{
         name: 'Tokyo',
         data: [7.0, 6.9, 9.5, 14.5, 18.2, 21.5, 25.2, 26.5, 23.3, 18.3, 13.9, 9.6]
      }, {
         name: 'New York',
         data: [-0.2, 0.8, 5.7, 11.3, 17.0, 22.0, 24.8, 24.1, 20.1, 14.1, 8.6, 2.5]
      }, {
         name: 'Berlin',
         data: [-0.9, 0.6, 3.5, 8.4, 13.5, 17.0, 18.6, 17.9, 14.3, 9.0, 3.9, 1.0]
      }, {
         name: 'London',
         data: [3.9, 4.2, 5.7, 8.5, 11.9, 15.2, 17.0, 16.6, 14.2, 10.3, 6.6, 4.8]
      }]
   });
   
   
});
   ";*/
	
	return $codeChart;
}
/*******************************************************/
/***************************************************************************/
function generarChart2Tabla($id_div_splash, $cmp_cod = NULL, $pro_sta = NULL, $pro_cod = NULL,$fec_desde_ini=NULL,$fec_hasta_ini=NULL,$fec_desde_fin=NULL,$fec_hasta_fin=NULL) {
	$cmp_SQL = "";
	if (isset ( $cmp_cod ))
		$cmp_SQL = " AND pro_cmp_cod=$cmp_cod ";
	$pro_sta_SQL = " AND pro_sta=1 ";
	if (isset ( $pro_sta )) {
		if ($pro_sta != - 100)
			$pro_sta_SQL = " AND pro_sta=$pro_sta ";
		else
			$pro_sta_SQL = "";
	}
	$pro_cod_SQL = " ";
	if (isset ( $pro_cod )) {
		if ($pro_cod != - 100 && $pro_cod != "")
			$pro_cod_SQL = " AND pro_cod=$pro_cod ";
		else
			$pro_cod_SQL = "";
	}
	
	$fechas_SQL=fechasFiltroChart($fec_desde_ini,$fec_hasta_ini,$fec_desde_fin,$fec_hasta_fin);
	
	$query_ejec = "SELECT c.con_nom AS financiador,SUM(tc.`tra_mon`) AS ejecutado
			FROM proyecto p , proyecto_financiador pf,planificacion_pago pp,pago pa,transaccion_contable tc,contacto c
			WHERE pf.`pfi_pro_cod`=p.pro_cod AND pp.`plp_pfi_cod`=pf.pfi_cod AND pa.`pag_plp_cod`=pp.`plp_cod`
			AND pa.`pag_tra_cod`=tc.`tra_cod` AND pf.`pfi_fin_cod`=c.con_cod AND tc.`tra_est`=1 $pro_sta_SQL $cmp_SQL $pro_cod_SQL $fechas_SQL
			GROUP BY c.con_nom ORDER BY c.con_nom";
			
	$query_plan = "SELECT p.pro_id,c.con_nom AS financiador,SUM(pp.`plp_mon`) AS planificado
			FROM proyecto p , proyecto_financiador pf,planificacion_pago pp,contacto c
			WHERE pf.`pfi_pro_cod`=p.pro_cod AND pp.`plp_pfi_cod`=pf.pfi_cod 
			AND pf.`pfi_fin_cod`=c.con_cod $pro_sta_SQL $cmp_SQL $pro_cod_SQL $fechas_SQL
			GROUP BY financiador ORDER BY financiador";
	
	$financiador = array ();
	$dbx = new MySQL ( );
	
	if ($dbx->query ( $query_ejec )) {
		while ( $dbx->get () ) {
			$financiador [$dbx->field ( "financiador" )] = array("ejecutado"=>$dbx->field ( "ejecutado" ));
		}
	}
	
	
	if ($dbx->query ( $query_plan )) {
		while ( $dbx->get () ) {
			if(isset($financiador [$dbx->field ( "financiador" )]))
				$financiador [$dbx->field ( "financiador" )] = array("planificado"=>$dbx->field ( "planificado" ),"ejecutado"=>$financiador [$dbx->field ( "financiador" )]["ejecutado"] );
			else $financiador [$dbx->field ( "financiador" )] = array("planificado"=>$dbx->field ( "planificado" ),"ejecutado"=>0 );
		}
	}
	
	
	$my_return = "";
	$my_return .= "<center><table id='datatable' border='1'>\n";
	$my_return .= "<thead>
							<tr style='border:none;'>
								<th style='border:none;'></th>
								<th style='border:none;'>Planificado</th>
								<th style='border:none;'>Ejecutado</th>
							</tr>
						</thead>";
	$my_return .= "<tbody style='border:none;'>";
	foreach ( $financiador as $index => $valor ) {
		$my_return .= "
			<tr style='font-size:10px;border:none;'>
				<th style='font-size:9px;border:none;' align='right' >" . $index . "</th>
				<td align='right'style='border-top:none;border-bottom:none;'>" . number_format($financiador [$index]["planificado"] ,2). "</td>
				<td style='border:none;' align='right'>" . number_format($financiador [$index]["ejecutado"],2) . "</td>
			</tr>\n
			";
	}
	$my_return .= "</tbody></table></center>";
	
	return $my_return;

}
function generarChartSplash_2($id_div_splash, $cmp_cod = NULL, $pro_sta = NULL) {
	
	$fecha = date ( "d/m/Y" );
	
	$codeChart = "
/**
 * Visualize an HTML table using Highcharts. The top (horizontal) header 
 * is used for series names, and the left (vertical) header is used 
 * for category names. This function is based on jQuery.
 * @param {Object} table The reference to the HTML table to visualize
 * @param {Object} options Highcharts options
 */
Highcharts.visualize = function(table, options) {
   // the categories
   options.xAxis.categories = [];
   $('tbody th', table).each( function(i) {
      options.xAxis.categories.push(this.innerHTML);
   });
   
   // the data series
   options.series = [];
   $('tr', table).each( function(i) {
      var tr = this;
      $('th, td', tr).each( function(j) {
         if (j > 0) { // skip first column
            if (i == 0) { // get the name and init the series
               options.series[j - 1] = { 
                  name: this.innerHTML,
                  data: []
               };
            } else { // add values
            	var cadena=this.innerHTML;
            	var nuevaCadena='';
            	for(var t=0;t<cadena.length;t++)
            	{
					if(cadena.charAt(t)!=',')
						nuevaCadena=nuevaCadena+cadena.charAt(t);
            	}
               options.series[j - 1].data.push(parseFloat(nuevaCadena));
            }
         }
      });
   });
   
   var chart = new Highcharts.Chart(options);
}
   
// On document ready, call visualize on the datatable.
$(document).ready(function() {         
   var table = document.getElementById('datatable'),
   options = {
         chart: {
            renderTo: '$id_div_splash',
            zoomType: 'y',
            defaultSeriesType: 'column'
         },
         title: {
            text: 'Ejecución finaciera por financiador'
         },
         xAxis: {
         },
         yAxis: {
            title: {
               text: 'Bolivianos (Bs)'
            }
         },
         tooltip: {
            formatter: function() {
               return '<b>'+ this.series.name +'</b><br/>'+
                  formatoMoneda(this.y) +' Bs<br/>'+ this.x;
            }
         }
      };
   
                     
   Highcharts.visualize(table, options);
});
	
   
	
   ";
	
	return $codeChart;
}
/*******************************************************/
/***************************************************************************/
function generarChartSplash_3($id_div_splash, $cmp_cod = NULL, $pro_sta = NULL, $pro_cod = NULL,$fec_desde_ini=NULL,$fec_hasta_ini=NULL,$fec_desde_fin=NULL,$fec_hasta_fin=NULL) {
	$cmp_SQL = "";
	if (isset ( $cmp_cod ))
		$cmp_SQL = " AND pro_cmp_cod=$cmp_cod ";
	$pro_sta_SQL = " AND pro_sta=1 ";
	if (isset ( $pro_sta )) {
		if ($pro_sta != - 100)
			$pro_sta_SQL = " AND pro_sta=$pro_sta ";
		else
			$pro_sta_SQL = "";
	}
	$pro_cod_SQL = " ";
	if (isset ( $pro_cod )) {
		if ($pro_cod != - 100 && $pro_cod != "")
			$pro_cod_SQL = " AND pro_cod=$pro_cod ";
		else
			$pro_cod_SQL = "";
	}
	
	$fechas_SQL=fechasFiltroChart($fec_desde_ini,$fec_hasta_ini,$fec_desde_fin,$fec_hasta_fin);
	
	$query = "SELECT c.con_nom AS financiador,SUM(tc.`tra_mon`) AS ejecutado
		FROM proyecto p , proyecto_financiador pf,planificacion_pago pp,pago pa,transaccion_contable tc,contacto c
		WHERE pf.`pfi_pro_cod`=p.pro_cod AND pp.`plp_pfi_cod`=pf.pfi_cod AND pa.`pag_plp_cod`=pp.`plp_cod`
		AND pa.`pag_tra_cod`=tc.`tra_cod` AND pf.`pfi_fin_cod`=c.con_cod AND tc.`tra_est`=1 $pro_sta_SQL $cmp_SQL $pro_cod_SQL $fechas_SQL
		GROUP BY c.con_nom ORDER BY c.con_nom";
	
	$dbx = new MySQL ( );
	$financiador = array ();
	$ejecutado = array ();
	$total = 0;
	$dbx = new MySQL ( );
	if ($dbx->query ( $query )) {
		while ( $dbx->get () ) {
			$financiador [] = $dbx->field ( "financiador" );
			$ejecutado [] = $dbx->field ( "ejecutado" );
			$total += $dbx->field ( "ejecutado" );
		}
	}
	$porcentajes = array ();
	foreach ( $financiador as $index => $valor ) {
		if ($total > 0)
			$porcentaje = round ( $ejecutado [$index] * 100 / $total, 2 );
		else
			$porcentaje = 0;
		$porcentajes [] = array ("FINANCIADOR" => $valor, "PORCENTAJE" => $porcentaje );
	}
	$esPrimero = TRUE;
	$porcentajesString = "";
	foreach ( $porcentajes as $index => $valor ) {
		if ($esPrimero) {
			$esPrimero = FALSE;
			$porcentajesString .= "['" . char_normalize_inversa ( $valor ["FINANCIADOR"] ) . "',   " . round ( $valor ["PORCENTAJE"], 2 ) . "]";
		} else {
			$porcentajesString .= ",['" . char_normalize_inversa ( $valor ["FINANCIADOR"] ) . "',   " . round ( $valor ["PORCENTAJE"], 2 ) . "]";
		}
	
	}
	$fecha = date ( "d/m/Y" );
	
	$codeChart = "

	
			var chart = new Highcharts.Chart({
    chart: {
        renderTo: '$id_div_splash',
        defaultSeriesType: 'pie'
    },
	title: {
	         text: 'Financiamiento ejecutado de Financiadores'
	      },
    tooltip: {
	         formatter: function() {
	            return '<b>'+ this.point.name +'</b>:<br/> '+ this.percentage +' %';
	         }
	      },
	credits: {
        	text: 'http://www.fdta-valles.org',
        	href: 'http://www.fdta-valles.org'
    	  },
    plotOptions: {
        pie: {
            innerSize: '50%',
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
               enabled: true,
				formatter: function() {
                    return this.percentage +'%';
                }
            },
            showInLegend: true
        }
    },

    
    series: [{
        data: [
            $porcentajesString
            
        
            
        ]
    }]
});
	   
   ";
	
	return $codeChart;
}
/*******************************************************/
/***************************************************************************/
function generarChartSplash_4($id_div_splash, $cmp_cod = NULL, $pro_sta = NULL, $pro_cod = NULL,$fec_desde_ini=NULL,$fec_hasta_ini=NULL,$fec_desde_fin=NULL,$fec_hasta_fin=NULL) {
	$cmp_SQL = "";
	if (isset ( $cmp_cod ))
		$cmp_SQL = " AND pro_cmp_cod=$cmp_cod ";
	$pro_sta_SQL = " AND pro_sta=1 ";
	if (isset ( $pro_sta )) {
		if ($pro_sta != - 100)
			$pro_sta_SQL = " AND pro_sta=$pro_sta ";
		else
			$pro_sta_SQL = "";
	}
	$pro_cod_SQL = " ";
	if (isset ( $pro_cod )) {
		if ($pro_cod != - 100 && $pro_cod != "")
			$pro_cod_SQL = " AND pro_cod=$pro_cod ";
		else
			$pro_cod_SQL = "";
	}
	
	$fechas_SQL=fechasFiltroChart($fec_desde_ini,$fec_hasta_ini,$fec_desde_fin,$fec_hasta_fin);
	
	/*$query = "SELECT pg.pgr_nom,getDepartamento(pc.`pco_dep_cod`)AS Depa,COUNT(pc.`pco_mun_cod`)AS mun FROM proyecto p,programa pg,proyecto_comunidad pc
			WHERE p.pro_pgr_cod=pg.`pgr_cod` AND p.pro_cod=pc.pco_pro_cod $pro_sta_SQL $cmp_SQL $pro_cod_SQL
			GROUP BY pg.pgr_nom,pc.`pco_dep_cod`";*/
	$query = "SELECT pg.pgr_nom,getDepartamento(pc.`pco_dep_cod`)AS Depa,pc.`pco_mun_cod` FROM proyecto p,programa pg,proyecto_comunidad pc
			WHERE p.pro_pgr_cod=pg.`pgr_cod` AND p.pro_cod=pc.pco_pro_cod $pro_sta_SQL $cmp_SQL $pro_cod_SQL $fechas_SQL
			GROUP BY pc.pco_mun_cod";
	
	$dbx = new MySQL ( );
	$programas = array ();
	$departamentos = array ();
	
	$dbx = new MySQL ( );
	if ($dbx->query ( $query )) {
		while ( $dbx->get () ) {
			if (! isset ( $departamentos [$dbx->field ( "Depa" )] ))
				$departamentos [$dbx->field ( "Depa" )] = $dbx->field ( "Depa" );
			
			if(!isset($programas [$dbx->field ( "pgr_nom" )][$dbx->field ( "Depa" )]))
				$programas [$dbx->field ( "pgr_nom" )][$dbx->field ( "Depa" )]=1;
			else $programas [$dbx->field ( "pgr_nom" )][$dbx->field ( "Depa" )]++;
			
		}
	}
	
	$esPrimero = TRUE;
	
	$progs = "";
	foreach ( $programas as $index_pgr => $valor_pgr ) {
		
		if ($esPrimero)
			$esPrimero = FALSE;
		else
			$progs .= ",\n";
		$progs .= "'$index_pgr'";
	}
	$esPrimero = TRUE;
	$zonas = "";
	
	foreach ( $departamentos as $index_dep => $valor_dep ) {
		
		if ($esPrimero)
			$esPrimero = FALSE;
		else
			$zonas .= ",";
		
		$zonas .= "{\nname: '$index_dep',\n";
		$zonas .= "data: [";
		$esPrimero_sub = TRUE;
		foreach ( $programas as $index_pgr => $valor_pgr ) {
			
			if ($esPrimero_sub)
				$esPrimero_sub = FALSE;
			else
				$zonas .= ",";
			if (isset ( $programas [$index_pgr] [$valor_dep] ))
				$zonas .= $programas [$index_pgr] [$valor_dep];
			else
				$zonas .= "0.0";
		
		}
		$zonas .= "]";
		$zonas .= "}\n";
	
	}
	
	$fecha = date ( "d/m/Y" );
	
	$codeChart = "

	
			var chart;
$(document).ready(function() {
   chart = new Highcharts.Chart({
      chart: {
         renderTo: '$id_div_splash',
         zoomType: 'y',
         defaultSeriesType: 'column'
      },
      title: {
         text: 'Número de municipios por programa.'
      },
      subtitle: {
         text: 'en fecha $fecha'
      },
      xAxis: {
         categories: [
            $progs
         ]
      },
      yAxis: {
         min: 0,
         title: {
            text: 'Nro Municpios'
         }
      },
      credits: {
        	text: 'http://www.fdta-valles.org',
        	href: 'http://www.fdta-valles.org'
    	  },
      legend: {
         layout: 'horizontal',
         backgroundColor: Highcharts.theme.legendBackgroundColor || '#FFFFFF',
         align: 'left',
         verticalAlign: 'top',
         x: 100,
         y: 70,
         floating: true,
         shadow: true
      },
      tooltip: {
         formatter: function() {
            return ''+
               this.x +':<br/> '+ this.y +' mun';
         }
      },
      plotOptions: {
         column: {
            pointPadding: 0.2,
            borderWidth: 0
         }
      },
           series: [
           $zonas
        ]
   });
   
   
});



   
	   
   ";
	
	return $codeChart;
}
/*******************************************************/
/***************************************************************************/
function generarChartSplash_5($id_div_splash, $cmp_cod = NULL, $pro_sta = NULL, $pro_cod = NULL,$fec_desde_ini=NULL,$fec_hasta_ini=NULL,$fec_desde_fin=NULL,$fec_hasta_fin=NULL) {
	$cmp_SQL = "";
	if (isset ( $cmp_cod ))
		$cmp_SQL = " AND pro_cmp_cod=$cmp_cod ";
	$pro_sta_SQL = " AND pro_sta=1 ";
	if (isset ( $pro_sta )) {
		if ($pro_sta != - 100)
			$pro_sta_SQL = " AND pro_sta=$pro_sta ";
		else
			$pro_sta_SQL = "";
	}
	$pro_cod_SQL = " ";
	if (isset ( $pro_cod )) {
		if ($pro_cod != - 100 && $pro_cod != "")
			$pro_cod_SQL = " AND pro_cod=$pro_cod ";
		else
			$pro_cod_SQL = "";
	}
	
	$fechas_SQL=fechasFiltroChart($fec_desde_ini,$fec_hasta_ini,$fec_desde_fin,$fec_hasta_fin);
	
	/*$query = "SELECT pg.pgr_nom,getDepartamento(pc.`pco_dep_cod`)AS Depa,COUNT(pc.`pco_com_cod`)AS mun FROM proyecto p,programa pg,proyecto_comunidad pc
			WHERE p.pro_pgr_cod=pg.`pgr_cod` AND p.pro_cod=pc.pco_pro_cod $pro_sta_SQL $cmp_SQL $pro_cod_SQL
			GROUP BY pg.pgr_nom,pc.`pco_dep_cod`";*/
			
			
	$query = "SELECT pg.pgr_nom,getDepartamento(pc.`pco_dep_cod`)AS Depa,(pc.`pco_com_cod`)AS com FROM proyecto p,programa pg,proyecto_comunidad pc
			WHERE p.pro_pgr_cod=pg.`pgr_cod` AND p.pro_cod=pc.pco_pro_cod $pro_sta_SQL $cmp_SQL $pro_cod_SQL $fechas_SQL
			GROUP BY pc.pco_com_cod";
	
	$dbx = new MySQL ( );
	$programas = array ();
	$departamentos = array ();
	$dbx = new MySQL ( );
	if ($dbx->query ( $query )) {
		while ( $dbx->get () ) {
			if (! isset ( $departamentos [$dbx->field ( "Depa" )] ))
				$departamentos [$dbx->field ( "Depa" )] = $dbx->field ( "Depa" );
			if(!isset($programas [$dbx->field ( "pgr_nom" )] [$dbx->field ( "Depa" )]))
				$programas [$dbx->field ( "pgr_nom" )] [$dbx->field ( "Depa" )]=1;
			else $programas [$dbx->field ( "pgr_nom" )] [$dbx->field ( "Depa" )]++;
		
		}
	}
	
	$esPrimero = TRUE;
	
	$progs = "";
	foreach ( $programas as $index_pgr => $valor_pgr ) {
		
		if ($esPrimero)
			$esPrimero = FALSE;
		else
			$progs .= ",\n";
		$progs .= "'$index_pgr'";
	}
	$esPrimero = TRUE;
	$zonas = "";
	
	foreach ( $departamentos as $index_dep => $valor_dep ) {
		
		if ($esPrimero)
			$esPrimero = FALSE;
		else
			$zonas .= ",";
		
		$zonas .= "{\nname: '$index_dep',\n";
		$zonas .= "data: [";
		$esPrimero_sub = TRUE;
		foreach ( $programas as $index_pgr => $valor_pgr ) {
			
			if ($esPrimero_sub)
				$esPrimero_sub = FALSE;
			else
				$zonas .= ",";
			if (isset ( $programas [$index_pgr] [$valor_dep] ))
				$zonas .= $programas [$index_pgr] [$valor_dep];
			else
				$zonas .= "0.0";
		
		}
		$zonas .= "]";
		$zonas .= "}\n";
	
	}
	
	$fecha = date ( "d/m/Y" );
	
	$codeChart = "

	
			var chart;
$(document).ready(function() {
   chart = new Highcharts.Chart({
      chart: {
         renderTo: '$id_div_splash',
         zoomType: 'y',
         defaultSeriesType: 'column'
      },
      title: {
         text: 'Número de COMUNIDADES por programa.'
      },
      subtitle: {
         text: 'en fecha $fecha'
      },
      xAxis: {
         categories: [
            $progs
         ]
      },
      yAxis: {
         min: 0,
         title: {
            text: 'Nro Comunidades'
         }
      },
      credits: {
        	text: 'http://www.fdta-valles.org',
        	href: 'http://www.fdta-valles.org'
    	  },
      legend: {
         layout: 'horizontal',
         backgroundColor: Highcharts.theme.legendBackgroundColor || '#FFFFFF',
         align: 'left',
         verticalAlign: 'top',
         x: 100,
         y: 70,
         floating: true,
         shadow: true
      },
      tooltip: {
         formatter: function() {
            return ''+
               this.x +':<br/> '+ this.y +' comunidades';
         }
      },
      plotOptions: {
         column: {
            pointPadding: 0.2,
            borderWidth: 0
         }
      },
           series: [
           $zonas
        ]
   });
   
   
});



   
	   
   ";
	
	return $codeChart;
}



/*****************PROYECTO ESTADO FINANCIERO**************************/
function getMatrizAportesReporte($dbx,$pro_cod)
	{
		$total=0;
		
		$acumulado=0;		
		$query="SELECT sum(t.`tra_mon`)AS suma
				FROM planificacion_aporte pa, transaccion_contable t,aporte a
				WHERE
				a.`apo_pap_cod`= pa.`pap_cod` AND a.`apo_tra_cod`=t.tra_cod
				AND t.`tra_est`=1 AND 
				pa.pap_pro_cod=$pro_cod AND pa.pap_tip=0";
		if($dbx->get($query))
		{
			$acumulado=$dbx->field("suma");
			
			
		}
		$total=$dbx->getval("pro_apo","SELECT pro_apo FROM proyecto WHERE pro_cod=$pro_cod");
		if(!isset($total))
			$total=0;
		
		return array("ACUMULADO"=>$acumulado,"TOTAL"=>$total);
	}
function generarChartTablaEstadoFinanciero( $pro_cod = NULL) {
	
	$query_ejec = "SELECT c.con_nom AS financiador,SUM(tc.`tra_mon`) AS ejecutado
			FROM proyecto p , proyecto_financiador pf,planificacion_pago pp,pago pa,transaccion_contable tc,contacto c
			WHERE pf.`pfi_pro_cod`=p.pro_cod AND pp.`plp_pfi_cod`=pf.pfi_cod AND pa.`pag_plp_cod`=pp.`plp_cod`
			AND pa.`pag_tra_cod`=tc.`tra_cod` AND pf.`pfi_fin_cod`=c.con_cod AND tc.`tra_est`=1  AND p.pro_cod=$pro_cod 
			GROUP BY c.con_nom ORDER BY c.con_nom";
			
	$query_plan = "SELECT p.pro_id,c.con_nom AS financiador,SUM(pp.`plp_mon`) AS planificado
			FROM proyecto p , proyecto_financiador pf,planificacion_pago pp,contacto c
			WHERE pf.`pfi_pro_cod`=p.pro_cod AND pp.`plp_pfi_cod`=pf.pfi_cod AND p.pro_cod=$pro_cod 
			AND pf.`pfi_fin_cod`=c.con_cod 
			GROUP BY financiador ORDER BY financiador";
	
	$financiador = array ();
	$dbx = new MySQL ( );
	
	if ($dbx->query ( $query_ejec )) {
		while ( $dbx->get () ) {
			$financiador [$dbx->field ( "financiador" )] = array("ejecutado"=>$dbx->field ( "ejecutado" ));
		}
	}
	
	
	if ($dbx->query ( $query_plan )) {
		while ( $dbx->get () ) {
			if(isset($financiador [$dbx->field ( "financiador" )]))
				$financiador [$dbx->field ( "financiador" )] = array("planificado"=>$dbx->field ( "planificado" ),"ejecutado"=>$financiador [$dbx->field ( "financiador" )]["ejecutado"] );
			else $financiador [$dbx->field ( "financiador" )] = array("planificado"=>$dbx->field ( "planificado" ),"ejecutado"=>0 );
		}
	}
	$aportesVal=getMatrizAportesReporte($dbx,$pro_cod);
	$financiador ["aporte"] = array("planificado"=>$aportesVal["TOTAL"],"ejecutado"=>$aportesVal["ACUMULADO"] );
	
	
	
	$my_return = "";
	$my_return .= "<center><table id='datatable' border='1'>\n";
	$my_return .= "<thead>
							<tr style='border:none;'>
								<th style='border:none;'></th>
								<th style='border:none;'>Planificado</th>
								<th style='border:none;'>Ejecutado</th>
							</tr>
						</thead>";
	$my_return .= "<tbody style='border:none;'>";
	foreach ( $financiador as $index => $valor ) {
		$my_return .= "
			<tr style='font-size:10px;border:none;'>
				<th style='font-size:9px;border:none;' align='right' >" . $index . "</th>
				<td align='right'style='border-top:none;border-bottom:none;'>" . number_format($financiador [$index]["planificado"] ,2). "</td>
				<td style='border:none;' align='right'>" . number_format($financiador [$index]["ejecutado"],2) . "</td>
			</tr>\n
			";
	}
	$my_return .= "</tbody></table></center>";
	
	return $my_return;

}
function generarChartEstadoFinanciero($id_div) {
	
	
	$codeChart = "
		Highcharts.visualize = function(table, options) {
		   options.xAxis.categories = [];
		   $('tbody th', table).each( function(i) {
		      options.xAxis.categories.push(this.innerHTML);
		   });
		   
		   options.series = [];
		   $('tr', table).each( function(i) {
		      var tr = this;
		      $('th, td', tr).each( function(j) {
		         if (j > 0) { // skip first column
		            if (i == 0) { // get the name and init the series
		               options.series[j - 1] = { 
		                  name: this.innerHTML,
		                  data: []
		               };
		            } else { 
		            	var cadena=this.innerHTML;
		            	var nuevaCadena='';
		            	for(var t=0;t<cadena.length;t++)
		            	{
							if(cadena.charAt(t)!=',')
								nuevaCadena=nuevaCadena+cadena.charAt(t);
		            	}
		               options.series[j - 1].data.push(parseFloat(nuevaCadena));
		            }
		         }
		      });
		   });
		   
		   var chart = new Highcharts.Chart(options);
		}
		   
		$(document).ready(function() {   
		      
		   var table = document.getElementById('datatable'),
		   options = {
		         chart: {
		            renderTo: '$id_div',
		            zoomType: 'y',
		            defaultSeriesType: 'column'
		         },
		         title: {
		            text: 'Ejecución finaciera por financiador'
		         },
		         xAxis: {
		         },
		         yAxis: {
		            title: {
		               text: 'Bolivianos (Bs)'
		            }
		         },
		         tooltip: {
		            formatter: function() {
		               return '<b>'+ this.series.name +'</b><br/>'+
		                  formatoMoneda(this.y) +' Bs<br/>'+ this.x;
		            }
		         }
		      };
		   
		                     
		   Highcharts.visualize(table, options);
		});
	
   ";
	
	return $codeChart;
}
?>