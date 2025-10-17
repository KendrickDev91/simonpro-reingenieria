<?php

/*

  i-Bridge Systems Software Solutions
  http://www.ibridge.co.uk

  Copyright (c) 2006 i-Bridge Systems & www.ibridge.co.uk
  for more information, products or support contact simon AT ibridge.co.uk or support AT ibridge . co . uk

*/

class clsWorkDays {
	
	//	

	//Class    : Hold all the functions to help when calculating dates	

	//Params	

	//         : 	

	//	

	var $holidays = array ();
	
	var $holiday_dates = array ();
	
	var $seconds_per_day = 86400;
	
	var $sunday_val = "0";
	
	var $saturday_val = "6";
	
	function clsWorkDays($p_type = 'UK') {
		
		//		

		//Function : constructor to automaticaly set the list of holidays.		

		//Params		

		//         : p_type   this param can be used when adding other countrys holidays		

		// Returns		

		//         : sets of holidays		

		//		

		// future dates may be found from the same place i looked		

		// http://www.dti.gov.uk/employment/bank-public-holidays/index.html		

		// or for previous try		

		// http://www.dti.gov.uk/employment/bank-public-holidays/bank-public-holidays/page18893.html		

		//		

		//		

		for($i = date ( "Y" ) - 2; $i < date ( "Y" ) + 10; $i ++) {
			
			$this->holidays [] = new Holiday ( "Anio Nuevo", $this->get_timestamp ( "$i-01-01" ) );
			
			$this->holidays [] = new Holiday ( "Dia Del Trabajo", $this->get_timestamp ( "$i-05-01" ) );
			
			$this->holidays [] = new Holiday ( "Independencia de Bolivia", $this->get_timestamp ( "$i-08-06" ) );
			
			$this->holidays [] = new Holiday ( "Todos Santos", $this->get_timestamp ( "$i-11-02" ) );
			
			$this->holidays [] = new Holiday ( "Navidad", $this->get_timestamp ( "$i-12-25" ) );
			
		//$this->holidays[] = new Holiday("Fin de Anio", $this->get_timestamp("$i-12-31"));		

		}
		
		$this->holidays [] = new Holiday ( "Viernes Santo", $this->get_timestamp ( "2010-04-02" ) );
		
		$this->holidays [] = new Holiday ( "Viernes Santo", $this->get_timestamp ( "2011-04-22" ) );
		
		$this->holidays [] = new Holiday ( "Viernes Santo", $this->get_timestamp ( "2012-04-07" ) );
		
		$this->holidays [] = new Holiday ( "Viernes Santo", $this->get_timestamp ( "2013-03-30" ) );
		
		$this->holidays [] = new Holiday ( "Viernes Santo", $this->get_timestamp ( "2014-04-19" ) );
		
		$this->holidays [] = new Holiday ( "Viernes Santo", $this->get_timestamp ( "2015-04-04" ) );
		
		$this->holidays [] = new Holiday ( "Viernes Santo", $this->get_timestamp ( "2016-03-26" ) );
		
		$this->holidays [] = new Holiday ( "Viernes Santo", $this->get_timestamp ( "2017-04-15" ) );
		
		$this->holidays [] = new Holiday ( "Viernes Santo", $this->get_timestamp ( "2018-03-31" ) );
		
		$this->holidays [] = new Holiday ( "Viernes Santo", $this->get_timestamp ( "2019-04-20" ) );
		
		$this->holidays [] = new Holiday ( "Viernes Santo", $this->get_timestamp ( "2020-04-11" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2010-02-15" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2010-02-16" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2011-03-7" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2011-03-8" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2012-02-20" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2012-02-21" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2013-02-11" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2013-02-12" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2014-03-03" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2014-03-04" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2015-02-16" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2015-02-17" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2016-02-08" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2016-02-09" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2017-02-23" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2017-02-24" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2018-02-12" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2018-02-13" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2019-03-04" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2019-03-05" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2020-02-24" ) );
		
		$this->holidays [] = new Holiday ( "Carnaval", $this->get_timestamp ( "2020-02-25" ) );
		
		//go fill array to enable fast searches		

		foreach ( $this->holidays as $holiday_date ) {
			
			$this->holiday_dates [] = $holiday_date->date;
		
		}
	
	}
	
	function days_diff($p_start_date, $p_end_date = NULL, $p_workdays_only = TRUE, $p_skip_holidays = TRUE) {
		
		//		

		//Function : Main function to calculate the number of days or work days between 2 dates. If no end date passed		

		//           in then this can be used to identify if the day is a working day as the function will return 1 or 0		

		//Params		

		//         : p_start_date     This paramter is the range starting date		

		//         : p_end_date       This paramter is the range ending date (can be null)		

		//         : p_workdays_only  This paramter is set if you DO NOT want to count weekends		

		//         : p_skip_holidays  This paramter is set if you DO NOT want to count standard Bank Holidays & enforced business shutdowns		

		// Returns		

		//         : number of days between the 2 dates or if no end date passed in then 1/0 if the start day is a work day		

		//		

		$end_date = $p_end_date;
		
		if (strlen ( $p_end_date ) == 0)
			$end_date = $p_start_date;
		
		$end_date = strtotime ( $end_date );
		
		$start_date = strtotime ( $p_start_date );
		
		$nbr_work_days = 0;
		
		for($day_val = $start_date; $day_val <= $end_date; $day_val += $this->seconds_per_day) {
			
			$pointer_day = date ( "w", $day_val );
			
			if ($p_workdays_only == true) {
				
				if (($pointer_day != $this->sunday_val) and ($pointer_day != $this->saturday_val)) {
					
					if ($p_skip_holidays == true) {
						
						if (! in_array ( $day_val, $this->holiday_dates )) {
							
							$nbr_work_days ++;
						
						}
					
					} else {
						
						$nbr_work_days ++;
					
					}
				
				}
			
			} else {
				
				if ($p_skip_holidays == true) {
					
					if (! in_array ( $day_val, $this->holiday_dates )) {
						
						$nbr_work_days ++;
					
					}
				
				} else {
					
					$nbr_work_days ++;
				
				}
			
			}
		
		}
		
		if ($nbr_work_days > 0) {
			
			$nbr_work_days = $nbr_work_days - 1;
		
		}
		
		return $nbr_work_days;
	
	}
	
	function diasDiffTStamp($dia1, $mes1, $ano1, $dia2, $mes2, $ano2) {
		
		//calculo timestam de las dos fechas 		$timestamp1 = mktime ( 0, 0, 0, $mes1, $dia1, $ano1 );
		$timestamp2 = mktime ( 4, 12, 0, $mes2, $dia2, $ano2 );
		
		//resto a una fecha la otra 		$segundos_diferencia = $timestamp1 - $timestamp2;
		//echo $segundos_diferencia; 		

		//convierto segundos en días 		$dias_diferencia = $segundos_diferencia / (60 * 60 * 24);
		
		//obtengo el valor absoulto de los días (quito el posible signo negativo) 		//$dias_diferencia = abs($dias_diferencia); 		

		//quito los decimales a los días de diferencia 		//$dias_diferencia = floor($dias_diferencia); 		

		return $dias_diferencia;
	}
	
	function calculatiempo($dateini, $diashabiles) {
		
		//$fecha3	= date("Y-m-d",strtotime("+$diashabiles days",strtotime($dateini)));		

		//debemos calcular si el dia de hoy es feriado o si es un dia habil		

		//asumimos que es un dia habil		

		$diashabilescontados = 1;
		
		$diastotal = 0;
		
		while ( $diashabiles > $diashabilescontados ) {
			
			$day_1 = strtotime ( "+$diastotal days", strtotime ( $dateini ) );
			
			$diastotal = $diastotal + 1;
			
			$pointer = date ( "w", $day_1 );
			
			if ($pointer != 0 && $pointer != 6 && ! in_array ( $day_1, $this->holiday_dates )) {
				
				$diashabilescontados = $diashabilescontados + 1;
			
			}
		
		}
		
		$fecha3 = date ( "Y-m-d", strtotime ( "+$diastotal days", strtotime ( $dateini ) ) );
		
		return $fecha3;
	
	}
	
	function get_timestamp($p_date) {
		
		//		

		//Function : internal function to convert a date from mySQL fmt to unix timestamp		

		//Params		

		//         : p_date     This paramter takes a date in the format yyyy-mm-dd		

		// Returns		

		//         : a unix timestamp		

		//		

		$date_array = explode ( "-", $p_date ); // split the array		

		$the_year = $date_array [0];
		
		$the_month = $date_array [1];
		
		$the_day = $date_array [2];
		
		$the_timestamp = mktime ( 0, 0, 0, $the_month, $the_day, $the_year );
		
		return ($the_timestamp); // return it to the user	

	}

}

class Holiday {
	
	//	

	//Class    : Create and hold the list of bank holidays and enforced business shutdowns	

	//Params	

	//         : 	

	// Returns	

	//         : array of holidays	

	//	

	public $name;
	
	public $date;
	
	//constructor to automaticaly define the details of each holiday as it is created.	

	function holiday($name, $date) {
		
		$this->name = $name; // Holiday title		

		$this->date = $date; // Timestamp of date	

	}

}

?>