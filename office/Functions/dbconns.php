<?php
function dbconnect()
{
	$conn=pg_connect("dbname=mcpmsnew user=mcpms password=mcpms host=localhost");//localhost210.212.24.5
	//$conn=0;
	//$connection=pg_connect("dbname=agriboard user=agri password=agri host=localhost");//keltron.org
	if(!$conn) 
	{
		print("Connection Failed");
		return 0;
	}
	
	else return($conn);
}
function dbconupd()
{	
	$connection=pg_connect("dbname=kelerpnew user=kelerp password=kelerp host=localhost");
	if (!$connection) 
	{
		print("Connection Failed.");
		exit;
	}

	return ($connection);
}

function tr_start($connection)
{
	$qry = "begin";
	$rslt = kel_qry($connection,$qry);
	return($rslt);
}

function tr_abort($connection)
{
	$qry = "rollback";
	$rslt = kel_qry($connection,$qry);
	return($rslt);
}

function tr_finish($connection)
{
	$qry = "commit";
	$rslt = kel_qry($connection,$qry);
	return($rslt);
}

function kel_lock($connection,$tbl)
{
	$qry = "Lock table ".$tbl;
	$rslt = kel_qry($connection,$qry);
	return($rslt);
}

function kel_qry($connection,$qry)
{
	$rslt = false ;
	if(($connection) && (strlen($qry) >= 5))
			$rslt = pg_query($connection,$qry);
	return($rslt);
}

function prepareQry($connection,$statement,$sql,$paramsarray,$loop)
{


//sql="SELECT * FROM shops WHERE name = $1";
	$result=false;
	if(($connection) && (strlen($sql) >= 5))
	{
  
		if($loop==0)
                    pg_prepare($connection,$statement,$sql);
		$result=pg_execute($connection,$statement,$paramsarray);
	    
	
	}
     return $result;




}

function msgBox($msg)
{
    echo "<script type=\"text/javascript\">
			 alert(\"$msg\");
		  </script>";
}


/*
example
while ($row = pg_fetch_row($result)) {
  echo "Author: $row[0]  E-mail: $row[1]";
  echo "<br />\n";
}


*/
?>