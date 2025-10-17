<?php

#---------------------------------------------------------------------------+

#	CLASS MySQL MANAGER VER 2.31											#

#	BY lUcHeXrB (luis.rb@hotmail.com)										#

#	UPDATE: 2007/10/10

# 	(c) 2006 - 2007															#

#---------------------------------------------------------------------------+

#---------------------------------------------------------------------------+

# 2007/10/10																#

# Agregado atributo: optimize, tipo: booleano para auto optimización de las	#

# tablas al eliminar un registro.											#

# 2007/10/22																#

# Agregada función:  getval(index,sql), devuelve un valor indicado en la    #

# consulta sql.																#

#---------------------------------------------------------------------------+

#---------------------------------------------------------------------------+

# START CLASS																#

#---------------------------------------------------------------------------+

class MySQL 

{
	
	//variables para la conexión con el servidor	

	var $host;
	
	var $port;
	
	var $user;
	
	var $pass;
	
	var $mydb;
	
	var $debug = FALSE;
	
	var $is_update_db = FALSE;
	
	var $optimize = TRUE; //Optimizar tablas al eliminar un registro	

	//variables para manejo de las consultas	

	var $rs;
	
	var $cn;
	
	var $sql;
	
	var $fields;
	
	//Varialbes de inserción de datos	

	var $table_insert = NULL;
	
	var $arr_insert = NULL;
	
	//Variables de actualización de datos	

	var $table_update = NULL;
	
	var $arr_update = NULL;
	
	var $cond_update = NULL;
	
	//Información de la base de datos	

	var $tables = array ();
	
	//Variables para la paginación		

	var $num_rows;
	
	var $page_size = 20;
	
	var $page = 1;
	
	var $num_pages;
	
	var $paginate = FALSE;
	
	//Variables para la paginación	

	var $str_error = "";
	
	#---------------------------------------------------------------------------+	

	# CONSTRUCTOR FUNCTION 														#	

	#---------------------------------------------------------------------------+	

	function MySql($usuario_consultas=FALSE) 

	{
		//if ($this->debug==FALSE){error_reporting(0);}		
		if($usuario_consultas)
			include "mysql.reportes.config.php";
		else include "mysql.config.php";
		
		$this->host = trim ( $host );
		
		$this->port = trim ( $port );
		
		$this->user = trim ( $username );
		
		$this->pass = trim ( $password );
		
		$this->mydb = trim ( $database );
		
		$this->cn = mysql_connect ( $this->host, $this->user, $this->pass );
		
		/*if (mysql_error () != "")
			die ( "NO SE PUDO CONECTAR AL SERVIDOR!<br>".mysql_error ());*/
		
		if (! mysql_select_db ( $this->mydb ))
			die ( "NO SE PUDO SELECCIONAR LA BASE DE DATOS!" );
		
		$this->is_update_db = FALSE;
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PUBLIC) QUERY FUNCTION														#	

	#---------------------------------------------------------------------------+	

	function query($query_sql) 

	{
		
		$this->sql = $query_sql;
		
		$this->rs = $this->execute ( $this->sql );
		
		if ($this->rs == FALSE)
			return FALSE;
		
		$this->num_rows = mysql_num_rows ( $this->rs );
		
		if (mysql_error () != "")
			return FALSE;
		
		if ($this->num_rows > 0) 

		{
			
			$this->num_pages = ceil ( $this->num_rows / $this->page_size );
			
			if ($this->page < 1)
				$this->page = 1;
			
			elseif ($this->page > $this->num_pages)
				$this->page = $this->num_pages;
			
			if ($this->paginate == TRUE)
				
				$this->sql = $this->sql . " LIMIT " . (($this->page - 1) * $this->page_size) . "," . $this->page_size;
			
			else
				
				$this->sql = $this->sql;
			
			$this->rs = $this->execute ( $this->sql );
			
			return TRUE;
		
		} 

		else 

		{
			
			return FALSE;
		
		}
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PUBLIC) THIS FUNCTION GET THE RESULT FROM THE SQL QUERY					#	

	#---------------------------------------------------------------------------+	

	function get($query_sql = "") 

	{
		
		if ($query_sql != "") {
			$this->query ( $query_sql );
		}
		
		if ($this->rs == FALSE)
			return FALSE;
		
		$row = mysql_fetch_array ( $this->rs ); // or die(mysql_error());		

		if (mysql_error () != "") 

		{
			
			$to_return = FALSE;
		
		} 

		else 

		{
			
			$to_return = TRUE;
			
			if ($this->num_rows == 0)
				
				$to_return = FALSE;
		
		}
		
		$this->fields = $row;
		
		if ($row == false)
			$to_return = FALSE;
		
		return $to_return;
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PUBLIC) RETURN VALUE OF $INDEX FIELD										#	

	#---------------------------------------------------------------------------+	

	function getval($index, $query_sql) 

	{
		
		if ($this->get ( $query_sql )) 

		{
			
			return $this->field ( $index );
		
		} 

		else 

		{
			
			return false;
		
		}
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PUBLIC) RETURN VALUE OF $NAME FIELD										#	

	#---------------------------------------------------------------------------+	

	function field($name_field) 

	{
		
		if (isset ( $this->fields [$name_field] )) 

		{
			
			return $this->fields [$name_field];
		
		}
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PUBLIC) INSERT TABLE														#	

	#---------------------------------------------------------------------------+	

	function insert($tablename = "") 

	{
		
		//if(!$this->is_update_db)$this->update_db_info();		//echo "TABLA:".$tablename;
		

		if ($tablename != "")
			$this->update_db_info_table ( $tablename );
		
		if ($tablename != "") 

		{
			
			if (array_key_exists ( $tablename, $this->tables )) 

			{
				
				$this->table_insert = $tablename;
				
				$this->arr_insert = NULL;
			
			}
		
		} 

		else 

		{
			
			if (! is_null ( $this->arr_insert ) && is_array ( $this->arr_insert ) && ! is_null ( $this->table_insert )) 

			{
				
				$this->sql = "INSERT INTO " . $this->table_insert . "(";
				
				$campos = $valores = "";
				
				foreach ( $this->arr_insert as $field => $value ) 

				{
					
					$campos .= $field . ",";
					
					if (is_null ( $value )) 

					{
						
						$valores .= "NULL,";
					
					} 

					else 

					{
						
						$quot = $this->quote ( $this->tables [$this->table_insert] [$field] ["Type"] );
						
						$valores .= $quot . addslashes ( $value ) . $quot . ",";
					
					}
				
				}
				
				$campos = substr ( $campos, 0, strlen ( $campos ) - 1 );
				
				$valores = substr ( $valores, 0, strlen ( $valores ) - 1 );
				
				$this->sql .= $campos . ") VALUES(" . $valores . ")";
				
				$this->execute ( $this->sql );
				
				if (mysql_error ( $this->cn ) != "") {
					
					return FALSE;
				} else {
					
					return TRUE;
				}
			} 

			else 

			{
				
				return FALSE;
			
			}
		
		}
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PUBLIC) ADD INSERT COL TABLE	(INSERT) 									#	

	#---------------------------------------------------------------------------+	

	function add($fieldname, $value) 

	{
		
		if (is_null ( $this->table_insert ))
			return;
		
		if (array_key_exists ( $fieldname, $this->tables [$this->table_insert] ))
			
			$this->arr_insert [$fieldname] = $value;
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PUBLIC) UPDATE TABLE														#	

	#---------------------------------------------------------------------------+	

	function update($tablename = "", $cond_where = "") 

	{
		
		//if(!$this->is_update_db)$this->update_db_info();		

		if ($tablename != "")
			$this->update_db_info_table ( $tablename );
		
		if ($tablename == "" && $cond_where == "") 

		{
			
			//Realiza la consulta de actualización			

			if (! empty ( $this->arr_update ) && is_array ( $this->arr_update ) && $this->table_update != "" && $this->cond_update != "") 

			{
				
				$this->sql = "UPDATE " . $this->table_update . " SET ";
				
				foreach ( $this->arr_update as $field => $value ) 

				{
					if (is_null ( $value ) || $value== "NULL") 

					{
						
						$this->sql .= $field . "=NULL,";
					
					} 
					else
					{	
						$quot = $this->quote ( $this->tables [$this->table_update] [$field] ["Type"] );
					
						$this->sql .= $field . "=" . $quot . $value . $quot . ",";
					}
				}
				
				$this->sql = substr ( $this->sql, 0, strlen ( $this->sql ) - 1 );
				
				$this->sql .= " WHERE " . $this->cond_update;
				
				//echo $this->sql;				

				$this->execute ( $this->sql );
				
				if (mysql_error ( $this->cn ) != "")
					
					return FALSE;
				
				else
					
					return TRUE;
			
			} else {
				
				return (FALSE);
			
			}
		
		} 

		else 

		{
			
			$this->arr_update = NULL;
			
			$this->cond_update = ($cond_where != "") ? $cond_where : $this->cond_update;
			
			if (array_key_exists ( $tablename, $this->tables )) 

			{
				
				$this->table_update = $tablename;
			
			}
		
		}
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PUBLIC) ADD EDIT COL TABLE (UPDATE)	 									#	

	#---------------------------------------------------------------------------+	

	function edit($fieldname, $value) 

	{
		
		if (is_null ( $this->table_update ))
			return;
		
		if (array_key_exists ( $fieldname, $this->tables [$this->table_update] ))
			
			$this->arr_update [$fieldname] = $value;
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PUBLIC) DELETE FROM TABLE												#	

	#---------------------------------------------------------------------------+	

	function delete($tablename = "", $cond_where = "") 

	{
		
		if ($tablename == "")
			return FALSE;
		
		$this->sql = "DELETE FROM " . $tablename;
		
		if ($cond_where != "")
			$this->sql .= " WHERE " . $cond_where;
		
		$this->execute ( $this->sql );
		
		if (mysql_error ( $this->cn ) != "") 

		{
			
			return FALSE;
		
		} 

		else 

		{
			
			if ($this->optimize == TRUE)
				$this->execute ( "OPTIMIZE TABLE " . $tablename );
			
			return TRUE;
		
		}
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PUBLIC) EXECUTE ANY QUERY				 								#	

	#---------------------------------------------------------------------------+	

	function execute($consulta) {
		
		//echo $consulta."<br>";		

		if (is_null ( $this->cn ))
			return FALSE;
		
		$ret = mysql_query ( $consulta, $this->cn );
		
		if (mysql_error () != "") 

		{
			
			$this->str_error = mysql_error ();
			
			return FALSE;
		
		}
		
		return $ret;
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PRIVATE) UPDATE DB INFO					 								#	

	#---------------------------------------------------------------------------+	

	function update_db_info() 

	{
		
		$rsTables = $this->execute ( "SHOW TABLES FROM " . $this->mydb );
		
		if (mysql_num_rows ( $rsTables ) > 0) 

		{
			
			while ( $table = mysql_fetch_row ( $rsTables ) ) 

			{
				
				$rsFields = $this->execute ( "SHOW COLUMNS FROM " . $table [0] );
				
				unset ( $arr_field );
				
				while ( $field = mysql_fetch_array ( $rsFields ) ) 

				{
					
					$tipo = str_replace ( strstr ( $field ["Type"], "(" ), "", $field ["Type"] );
					
					$arr_detail ["Type"] = str_replace ( strstr ( $field ["Type"], "(" ), "", $field ["Type"] );
					
					$arr_detail ["Null"] = $field ["Null"];
					
					$arr_field [$field ["Field"]] = $arr_detail;
				
				}
				
				$arr_table [$table [0]] = $arr_field;
			
			}
			
			if (mysql_select_db ( $this->mydb, $this->cn )) 

			{
				
				$this->tables = $arr_table;
				
				$this->is_update_db = TRUE;
				
				return TRUE;
			
			} 

			else 

			{
				
				return FALSE;
			
			}
		
		} 

		else 

		{
			
			return FALSE;
		
		}
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PRIVATE) UPDATE DB INFO (ONE TABLE)		 								#	

	#---------------------------------------------------------------------------+	

	function update_db_info_table($table) 

	{
		
		$rsFields = $this->execute ( "SHOW COLUMNS FROM " . $table );
		
		if ($rsFields != FALSE && mysql_num_rows ( $rsFields ) > 0) 

		{
			
			unset ( $arr_field );
			
			while ( $field = mysql_fetch_array ( $rsFields ) ) 

			{
				
				$tipo = str_replace ( strstr ( $field ["Type"], "(" ), "", $field ["Type"] );
				
				$arr_detail ["Type"] = str_replace ( strstr ( $field ["Type"], "(" ), "", $field ["Type"] );
				
				$arr_detail ["Null"] = $field ["Null"];
				
				$arr_field [$field ["Field"]] = $arr_detail;
			
			}
			
			$arr_table [$table] = $arr_field;
			
			unset ( $this->tables );
			
			$this->tables = $arr_table;
			
			return TRUE;
		
		} 

		else 

		{
			
			return FALSE;
		
		}
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PRIVATE) QUOTE DATA TYPE							 						#	

	#---------------------------------------------------------------------------+	

	function quote($tipo) 

	{
		
		$MYSQL_NUMERIC = "tinyint,bit,bool,boolean,smallint,mediunint,int,integer,bigint,float,double,real,decimal,dec,numeric,fixed";
		
		$MYSQL_DATE = "date,datetime,timestamp,time,year";
		
		$MYSQL_TEXT = "char,varchar,binary,varbinary,tinyblob,tinytext,blob,text,mediumblob,mediumtext,longblob,longtext,enum,set";
		
		$tipo = strtolower ( $tipo );
		
		//echo $tipo;		

		if (strstr ( $MYSQL_NUMERIC, $tipo ))
			return "";
		
		if (strstr ( $MYSQL_DATE, $tipo ))
			return "\"";
		
		if (strstr ( $MYSQL_TEXT, $tipo ))
			return "\"";
	
	}
	
	#---------------------------------------------------------------------------+	

	# (PUBLIC) CLOSE CONEXION													#	

	#---------------------------------------------------------------------------+	

	function close() 

	{
		
		if ($this->debug == FALSE) {
			error_reporting ( 0 );
		}
		
		mysql_close ( $this->cn ) or die ( mysql_error () );
		
		error_reporting ( E_ALL );
	
	}

}

#---------------------------------------------------------------------------+

# END CLASS																	#

#---------------------------------------------------------------------------+

?>