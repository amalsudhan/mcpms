<?php
	include("../Functions/commonfns.php");
	

	$conn = dbconnect();
	$fnct =	$_GET['data'];
	if($fnct) $fnArray=explode(",",$fnct);
	$fn=$fnArray[1];
	$GloId = $fnArray[0];
	$RetStr="$fn~";
	
	switch($fn)
	{
		case 'designation':
		   
			if($GloId)
			{ 
				
				$SQR=pg_query($conn,"select * from security.designation where desigid=$GloId order by designation");
				if($SQR)
				{
					if(pg_num_rows($SQR))
					{
						while($rows=pg_fetch_object($SQR))
						{
							$designation=$rows->designation;
							$desig_level=$rows->desig_level;
							$RetStr.="$GloId~$designation~$desig_level~";
						}
					}
				}
				
			}
			
			print($RetStr);
			break;

			
			default : break ;
	}		
	
	
?>
