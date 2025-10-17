<?php

$path_modules = "modules";

if (! empty ( $_REQUEST ) && (isset ( $_REQUEST ["view"] ) || isset ( $_REQUEST ["view2"] ) || isset ( $_REQUEST ["mod"] ) || isset ( $_REQUEST ["view3"] ))) 

{
	
	if (isset ( $_REQUEST ["view"] )) 

	{
		
		$file = $path_modules . "/" . $_REQUEST ["view"] . "/" . $_REQUEST ["view"] . "_view.php";
	
	} 

	elseif (isset ( $_REQUEST ["rep"] )) 

	{
		
		$file = "reportes/" . $_REQUEST ["rep"] . "/" . $_REQUEST ["rep"] . "_view.php";
	
	} 

	elseif (isset ( $_REQUEST ["mod"] )) 

	{
		
		switch ($_REQUEST ["mod"]) 

		{
			
			case "about" :
				
				$file = $_REQUEST ["mod"] . "/" . $_REQUEST ["mod"] . ".php";
				
				$no_show_copyright = TRUE;
				
				break;
			
			default :
				
				$file = $path_modules . "/" . $_REQUEST ["mod"] . "/" . $_REQUEST ["mod"] . ".php";
				
				break;
		
		}
	
	} 

	elseif (isset ( $_REQUEST ["view2"] )) 

	{
		
		$file = $path_modules . "/" . $_REQUEST ["view2"] . "/" . $_REQUEST ["view2"] . "_edit.php";
	
	} 

	elseif (isset ( $_REQUEST ["view3"] )) 

	{
		
		$file = $path_modules . "/" . $_REQUEST ["view3"] . "/" . $_REQUEST ["view3"] . "_img.php";
	
	}
	
	//echo $file;	

	if (file_exists ( $file )) 

	{
		
		include $file;
	
	} 

	else 

	{
		
		//msgbox($file);		

		msgbox ( "NO SE ENCONTRÓ EL MODULO!" );
		
	//history_back();	

	}

} 

else 

{
	
//include ($path_modules."/evento/evento_view.php");

}

?>