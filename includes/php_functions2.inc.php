<?php

function get_base_path($cDir = 3) 

{
	
	$script_path = $_SERVER ['HTTP_HOST'] . $_SERVER ['PHP_SELF'];
	
	$script_path = str_replace ( "\\", "\/", $script_path );
	
	$m_path = split ( "/", $script_path );
	
	$base_path = "http://";
	
	for($i = 0; $i < count ( $m_path ) - $cDir; $i ++) 

	{
		
		$base_path .= $m_path [$i] . "/";
	
	}
	
	return $base_path;

}

function resize_jpg($file_src, $file_dest, $nw = 100, $qualiy = 75, $img_ext = "jpg") 

{
	
	if (! file_exists ( $file_src ))
		return FALSE;
		
	//$img_src=@imagecreatefromjpeg($file_src);	

	switch ($img_ext) 

	{
		
		case "gif" :
			$img_src = @imagecreatefromgif ( $file_src );
			break;
		
		case "bmp" :
			$img_src = @imagecreatefromwbmp ( $file_src );
			break;
		
		case "png" :
			$img_src = @imagecreatefrompng ( $file_src );
			break;
		
		case "jpg" :
			$img_src = @imagecreatefromjpeg ( $file_src );
			break;
	
	}
	
	//echo $file_src;	

	//echo $img_ext;	

	if (! $img_src)
		return FALSE;
	
	$ow = imagesx ( $img_src );
	
	$oh = imagesy ( $img_src );
	
	$nh = ($nw * $oh) / $ow;
	
	$img_out = imagecreate ( $nw, $nh );
	
	if (function_exists ( "imagecreatetruecolor" )) 

	{
		$img_out = imagecreatetruecolor ( $nw, $nh );
	} 

	else 

	{
		$img_out = imagecreate ( $nw, $nh );
	}
	
	if (function_exists ( "imagecopyresampled" )) 

	{
		@imagecopyresampled ( $img_out, $img_src, 0, 0, 0, 0, $nw, $nh, $ow, $oh );
	} 

	else 

	{
		@imagecopyresized ( $img_out, $img_src, 0, 0, 0, 0, $nw, $nh, $ow, $oh );
	}
	
	@imagejpeg ( $img_out, $file_dest, $qualiy );
	
	@imagedestroy ( $img_src );
	
	@imagedestroy ( $img_out );
	
	if (file_exists ( $file_dest ))
		
		return TRUE;
	
	else
		
		return FALSE;

}

function clear_name_file($name_file) 

{
	
	$matrix_search = array (

	"á" => "a", 

	"é" => "e", 

	"í" => "i", 

	"ó" => "o", 

	"ú" => "u", 

	"ñ" => "n", 

	":" => "_", 

	" " => "_", 

	"@" => "_", 

	"#" => "_", 

	"-" => "_" );

	
	
	$name_file = strtolower ( trim ( $name_file ) );
	
	foreach ( $matrix_search as $search => $replace ) 

	{
		
		$name_file = str_replace ( $search, $replace, $name_file );
	
	}
	
	return $name_file;

}

function m_search($m, $cod) 

{
	
	if (! isset ( $m ))
		return FALSE;
	
	for($i = 0; $i < count ( $m ); $i ++) 

	{
		
		if ($m [$i] == $cod)
			return TRUE;
	
	}
	
	return FALSE;

}

function format_number($number, $numbers) 

{
	
	$len_number = strlen ( strval ( $number ) );
	
	for($i = 0; $i < $numbers - $len_number; $i ++) 

	{
		
		$number = "0" . $number;
	
	}
	
	return $number;

}

function get_module($path_file) 

{
	
	$module = str_replace ( "_edit.php", "", str_replace ( "_view.php", "", $path_file ) );
	
	return $module;

}

function matrix_search_p($Id_To_Search, $matrix, $opt_value = "", $idx_value = 1) 

{
	
	//global $matrix;	

	//msgbox(count($matrix));	

	for($i = 0; $i < count ( $matrix ); $i ++) 

	{
		
		if ($opt_value != "") 

		{
			
			if (intval ( $Id_To_Search ) == intval ( $matrix [$i] [0] ) && $opt_value == $matrix [$i] [$idx_value])
				return $i;
		
		} 

		else 

		{
			
			if (intval ( $Id_To_Search ) == intval ( $matrix [$i] [0] ))
				return $i;
		
		}
		
	//msgbox($Id_To_Search." - ".$matrix[$i][0]);	

	}
	
	return - 1;

}

function matrix_reindex_p($Id_To_Search, $matrix, $cols = 1, $opt_value = "", $idx_value = 1) 

{
	
	$index = matrix_search_p ( $Id_To_Search, $matrix, $opt_value, $idx_value );
	
	//msgbox($index);	

	for($i = 0; $i < $index; $i ++) 

	{
		
		$tmp_matrix [] [0] = $matrix [$i] [0];
		
		for($j = 0; $j < $cols; $j ++) 

		{
			
			$tmp_matrix [count ( $tmp_matrix ) - 1] [$j + 1] = $matrix [$i] [$j + 1];
		
		}
	
	}
	
	$index ++;
	
	for($i = $index; $i < count ( $matrix ); $i ++) 

	{
		
		$tmp_matrix [] [0] = $matrix [$i] [0];
		
		for($j = 0; $j < $cols; $j ++) 

		{
			
			$tmp_matrix [count ( $tmp_matrix ) - 1] [$j + 1] = $matrix [$i] [$j + 1];
		
		}
	
	}
	
	if (isset ( $tmp_matrix ))
		return $tmp_matrix;

}

?>
