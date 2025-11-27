<?php
	include("commonfns.php");
	include("seatfunctions.php");
	$conn=dbconnect();
	if(isset($_REQUEST['funct']))
	$fn=$_REQUEST['funct'];
	else $fn='';
	if(isset($_REQUEST['dat']))
	$GloId=$_REQUEST['dat'];
	else $GloId=0;
	
	//$RetStr=$fn.$GloId;
	  
	switch($fn)
	{  
		case 'printmail':
			if($GloId)
			{$lname='';$uname='';$RetStr='';
						$lname=getseatname($GloId);
						/*$chk_sql="select loginname,employeename from kelerp.userdetails where userid=$GloId";
						$chk_res=pg_query($conn,$chk_sql);
						if(pg_num_rows($chk_res))
						{
							$row_chk=pg_fetch_object($chk_res);
							$lname=$row_chk->loginname;
							$uname=$row_chk->employeename;
						}($uname)
						*/
			}
			else $RetStr="";
			print("$lname");
		    break;
		case 'getuser':
			if($GloId)
			{
							$memid='';
							$loginname='';
							$membername='';$RetStr='';
							$UserString=getofficeseatnames($GloId);
							$UserArray=explode("~",$UserString);
							//$UserCount=$UserArray[0];
							$UserNameArray=$UserArray[1];
							$UserStringArray=explode("|**|",$UserNameArray);
							$UserCount=sizeof($UserStringArray);
							if($UserCount)
							{
								for($s=0;$s<$UserCount;$s+=2)
								{
									$k=$s+1;
									$memid=$UserStringArray[$s];
									$loginname=$UserStringArray[$k];
									$membername=$UserStringArray[$k];
									if($RetStr)
									$RetStr=$RetStr.'||@||'.$memid.'~'.$loginname;
									else
									$RetStr=$memid.'~'.$loginname;
								}
						
							}
						
						
			}
			else $RetStr="";
			print("$RetStr");
		    break;
		default : break ;
	}
?>