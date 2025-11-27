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
						/*$chk_sql="select loginname,employeename from archives.userdetails where userid=$GloId";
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
	
				/*		if($GloId==8)
						$chk_sql="select a1.designation ,a1.loginname as loginname,a1.membername as membername,a1.officename,a1.memid as memid,a2.positionindex,a2.priority,a2.positionname as position,a3.offid,a3.offcatogory,a3.offname from st.memberdetails a1,parameters.positiondetails a2,st.stdistoffices a3 where a1.designation=a2.positionindex and a1.officename=a3.offid and a3.offcatogory=$GloId ,parameters.positiondetails a2order by  a1.loginname asca1.designation=a2.positionindex and";
						else,a2.priority,a2.positionname as position*/
						if($GloId>48)
						{
					$chk_sql="select a1.designation ,a1.loginname as loginname,a1.employeename as membername,a1.offid,a1.userid as memid,a4.schid,a4.schname from archives.userdetails a1,parameters.schooldet a4 where a1.offid=a4.schid and  a4.schid=$GloId  order by a4.schname asc";
						}
						else
						{
						
						$chk_sql="select a1.designation ,a1.loginname as loginname,a1.employeename as membername,a1.offid,a1.userid as memid,a3.officeid,a3.officetypecode,a3.officename from archives.userdetails a1,archives.officedetails a3 where  a1.offid=a3.officeid and a3.officeid=$GloId order by a3.officename asc";
                        }
						$chk_res=pg_query($conn,$chk_sql);
						if(pg_num_rows($chk_res))
						{
							while($row_chk=pg_fetch_object($chk_res))
							{
							$memid=$row_chk->memid;
							$loginname=$row_chk->loginname;
							$membername=$row_chk->membername;
							if($RetStr)
							$RetStr=$RetStr.'||@||'.$memid.'~'.$loginname.'('.$membername.')';
							else
							$RetStr=$memid.'~'.$loginname.'('.$membername.')';
							}
						}
						
			}
			else $RetStr="";
			print("$RetStr");
		    break;
		default : break ;
	}
?>