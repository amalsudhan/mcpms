<?php
function openpage()
	{
		if(!isset($_SESSION)) session_start();		
		if(!$_SESSION['SCUser']) print("<meta http-equiv='refresh' content='0;url=index.php'>");
		else
		 {
			$connection=dbconnect();
			$uID=getcurrentuserid();
			$AccessTime=time();
			if($uID)
			{
			    $upd_sql="update st.memberdetails set lastaccess=$AccessTime where memid='$uID'";
				$res_upd=pg_query($connection,$upd_sql);
			}
		}
	} 
	

   
function fetchafieldfromdbtable($table,$field,$condition) // to fetch a field from the table
	{
		$connection=dbconnect();
		$qry="select $field as ff from $table $condition";
		//print("<br>".$qry);
		$rslt=pg_query($connection,$qry);
		if(pg_num_rows($rslt))
		{
			$row=pg_fetch_object($rslt);
			return($row->ff);
		}
		else 
		return(0);
	}				

function getcurrentusername()
	{
		 $username=$_SESSION['SCUser'];
		 return $username;
	}


function getofficenamefor($param)
{
	$conn=dbconnect();
	
	$qry=" select allocname from st.allocationtitles where allocid=$param ;";
	$exe=pg_query($conn,$qry);
	if(pg_num_rows($exe))
	{
		$user=pg_fetch_object($exe);
		$userid=$user->allocname;
	}
	return $userid;
	// return $username;
}
function getofficecatogory($ok)
{
	$conn=dbconnect();
	
	$qry=" select offcatogory from st.stdistoffices where offid=$ok ";
//	print $qry;
	$exe=pg_query($conn,$qry);
	if(pg_num_rows($exe))
	{
		$user=pg_fetch_object($exe);
		$userid=$user->offcatogory;
	}
	return $userid;
}

function getofficetreasury($id)
{
	$conn=dbconnect();
	$query="select treasuryid from st.stdistoffices where offid=$id";
	$rslt=pg_query($conn,$query);
	if (pg_num_rows($rslt))
	{	
		$row=pg_fetch_object($rslt);
		$treasuryid=$row->treasuryid; 

	}
	return $treasuryid;

}
function getofficedesignation($ID)
{
	$conn=dbconnect();
	$query="select designationid from st.stdistoffices where offid=$ID";
	$rslt=pg_query($conn,$query);
	if (pg_num_rows($rslt))
	{	
		$row=pg_fetch_object($rslt);
		$desigid=$row->designationid ; 
	}
	return $desigid;
}
//amal
function getactivemenu($uid)
{
	$conn=dbconnect();
	$query="select menuid from webparameters.menuactive where userid=$uid";
	$rslt=pg_query($conn,$query);
	if (pg_num_rows($rslt))
	{	
		$row=pg_fetch_object($rslt);
		$menuid=$row->menuid; 
	}
	return $menuid;
}


function getuserprivilage()
	{
		$username=$_SESSION['SCUser'];
		$conn=dbconnect();
		$qry=" select memprivilage from st.memberdetails where loginname='$username'";
		$exe=pg_query($conn,$qry);
		if(pg_num_rows($exe))
		{
			$user=pg_fetch_object($exe);
			$privilege=$user->memprivilage;
		}
		return $privilege;
		// return $username;
	}
//modified on 03-05-12
function getmenuprivilege($funid,$UsrPrvl)
{
	if($UsrPrvl)
	$Usrprivsts=getfieldname("parameters.assignprivilege","id","where privilegeid=$UsrPrvl and submenuid=$funid");
	if($Usrprivsts)
	return 1;
	else
	return 0;



}
function getmenuprivilege_new($funid,$UsrPrvl,$oprnid)
{
	if($UsrPrvl)
	$Usrprivsts=getfieldname("parameters.assignprivilege","id","where privilegeid=$UsrPrvl and submenuid=$funid and operanid=$oprnid");
	if($Usrprivsts)
	return 1;
	else
	return 0;
	//return $Usrprivsts;
}

function getdistid()
	{
		$username=$_SESSION['SCUser'];
		$conn=dbconnect();
		$qry=" select districtid from st.memberdetails where loginname='$username'";
		$exe=pg_query($conn,$qry);
		if(pg_num_rows($exe))
		{
			$user=pg_fetch_object($exe);
			$District=$user->districtid;
		}
		return $District;
		// return $username;
	}
function getmaximumindex($param,$tablename)
	{ 
		$conn=dbconnect();
		$max="select MAX($param) as maxcode from $tablename";
		$maxvalue=pg_query($conn,$max);	
		if($maxvalue)
			$value=pg_fetch_object($maxvalue);
		$Val1=$value->maxcode;
		//$username=$_SESSION['SCUser'];
		$Val1+=1;
		return $Val1;
	}
	
	function getsumamount($param,$tablename,$cond)
	{ 
		$conn=dbconnect();
		$max="select sum($param) as amount from $tablename $cond";
		/*if($tablename=="stbudgetfund.expenditure")
		print("<br>".$max);*/
		$maxvalue=pg_query($conn,$max);	
		if($maxvalue)
		{
			$value=pg_fetch_object($maxvalue);
			$Val1=$value->amount;
			//$username=$_SESSION['SCUser'];
		}
		return $Val1;
	}

	function getsumamount1($param,$tablename,$cond)
	{ 
		$conn=dbconnect();
		$max="select  distinct(deptid),sum($param) as amount from $tablename $cond";
		//print("<br>".$max);
		$maxvalue=pg_query($conn,$max);	
		if($maxvalue)
		{
			$value=pg_fetch_object($maxvalue);
			$Val1=$value->amount;
			//$username=$_SESSION['SCUser'];
		}
		return $Val1;
	}
function mainmenu()
{

  $officeid=getofficeid();
  //if($officeid>10)
  //$enta ="select * from webparameters.stmainmenu where mainmenuuserid=1 and active=1 order by mainmenuprivilage ";
 // else
	$enta ="select * from webparameters.stmainmenu where active=1 order by mainmenuprivilage ";
	$conn=dbconnect();
	$uid=getcurrentuserid();
	//$mnu=getactivemenu($uid);$mnu=$_SESSION['selmainmenu'];
	if(isset($_REQUEST['selmenu']))
	$mnu=$_REQUEST['selmenu'];
	else if(isset($_SESSION['selmainmenu'])) $mnu=$_SESSION['selmainmenu'];
	else $mnu=0;
	$SQR=pg_query($conn,$enta);
	print("<div id=menu4>");
	/*print("</br>");
	print("</br>");	*/
	print("<ul>");
	while($rs=pg_fetch_object($SQR))
	   {
	   	$mid=$rs->mainmenuid;
		 $mlink=$rs->mainmenulink;
		// $mname=$rs->mainmenuname;
		// $mtitle=$rs->mainmenuname;
		   $mname=$rs->mainmenuname_eng;
		   $mtitle=$rs->mainmenuname_eng;
		  
		   if($mid==$mnu)
		   {
		   	//echo "hii";$_SESSION['selsubmenu']='';
		   	print("<li class='selec'><a href=$mlink?selmenu=$mid  title=$mtitle ><b>$mname </b></a></li>");
		   	}
		   else
		   {
		 	//echo "$mid"; 
			//
		 print("<li class='norm'><a  id=\"$mid\" href=$mlink?selmenu=$mid   title=$mtitle > <b>$mname </b></a></li>");
		 }
	   }
	print("	</ul>");
	print("</div>");
}

function submenus($mainid)
{
	$_SESSION['selmainmenu']=$mainid;
	if(isset($_REQUEST['selsub']))
	$selsub=$_REQUEST['selsub'];
	else if(isset($_SESSION['selsubmenu'])) $selsub=$_SESSION['selsubmenu'];
	else $selsub=0;
	$_SESSION['selsubmenu']=$selsub;
	$offid=getofficeid();
	//if( $offid!=10)
//$enta ="select * from webparameters.stmainsubmenu where mainmenuid=$mainid and mainsubmenupriority=2 order by mainsubmenuid ";
	//else
	$enta ="select * from webparameters.stmainsubmenu where mainmenuid=$mainid order by mainsubmenuid ";
	$conn=dbconnect();
			$SQR=pg_query($conn,$enta);

	print("	<ul id=\"menu\">");//
	while($rs=pg_fetch_object($SQR))
	   {
		 $mlink=trim($rs->mainsubmenulink);
		 //$mname=$rs->mainsubmenuname;
		 $msid=$rs->mainsubmenuid;
		 $mname=$rs->mainsubmenuname_eng;
		 if($msid==769)
		  print("<li><a class='sub' href=$mlink?selsub=$msid target=\"_blank\" title=$mname >$mname</a></li>");
		  else if($selsub==$msid)
		  	 print("<li><a class='selsub' href=$mlink?selsub=$msid  title=$mname >$mname</a></li>");

		  else
		  print("<li><a class='sub' href=$mlink?selsub=$msid title=$mname >$mname</a></li>");

	   }
	print("</ul>");
}
function getfieldSum($table,$field,$condition)
{
	$conn=dbconnect();
	$selQ="select sum($field) as tot from $table $condition";
	/*if($table=="psu.asdetails")
		print($selQ."<br>");*/
	$exec=pg_query($conn,$selQ);
	if($exec)
	{		
		$row=pg_fetch_object($exec);
		$name=$row->tot;
	}
	 return($name);
}

function get_current_month() 
{ 
    //get the current timestamp 
    $currdate = gmdate("Ymd"); 
    $currday = substr($currdate,6,2); 
    $currmonth = substr($currdate,4,2); 
    $curryear = substr($currdate,0,4); 
    $currdate_stamp = ($curryear . "-" . $currmonth . "-" . $currday); 

    //return $currdate_stamp; 
	return $currmonth;
} 
function get_current_year()
{ 
    //get the current timestamp 
    $currdate = gmdate("Ymd"); 
    $currday = substr($currdate,6,2); 
    $currmonth = substr($currdate,4,2); 
    $curryear = substr($currdate,0,4); 
    $currdate_stamp = ($curryear . "-" . $currmonth . "-" . $currday); 

    //return $currdate_stamp; 
	return $curryear;

} 

function getfieldname($table,$field,$condition)
{
	$conn=dbconnect();
	$selQ="select $field from $table $condition";
	/*if($table=="dmg.physicalparam")
	print($selQ."<br>");*/
	$exec=pg_query($conn,$selQ);
	if($exec)
	 {		
		$row=pg_fetch_object($exec);
		$name=$row->$field;
	 }
	 return($name);
}
/////////////////////////////////
function FillComboDT($Tb,$f1,$SelVal,$cond)
{
	$conn=dbconnect();
	$selQ="select distinct($f1) as alotdt from $Tb $cond";
	//print($selQ."<br>");
	$exec=pg_query($conn,$selQ);
	if($exec)
	{		
		while($row=pg_fetch_object($exec))
		{
			$Val1=getdisplaydate($row->alotdt);
			if($SelVal==$Val1)	print("<option value='$Val1' selected>$Val1</option>");
			else print("<option value='$Val1'>$Val1</option>");
		}
	}
}
//////////////////////////////////////
function FillCombo($Tb,$f1,$f2,$SelVal,$con,$orderby)
{
  $conn=dbconnect();
  $Qry="select $f1,$f2 from $Tb $con $orderby";
  //print $Qry;
  $SQR=pg_query($conn,$Qry);
  
  while($rs=pg_fetch_object($SQR))
	{
		$Val1=$rs->$f1;
		$Val2=$rs->$f2;
		if($Val2)
		if($SelVal==$Val1)	print("<option value='$Val1' selected>$Val2</option>");
		//else if($SelVal) print("<option value='$SelVal' selected>$Val2</option>");
		else print("<option value='$Val1'>$Val2</option>");
	}
}
function FillComboreadonly($Tb,$f1,$f2,$SelVal,$con,$orderby)
{
  $conn=dbconnect();
  $SQR=pg_query($conn,"select $f1,$f2 from $Tb $con $orderby");
  print "select $f1,$f2 from $Tb $con $orderby";
  while($rs=pg_fetch_object($SQR))
	{
		$Val1=$rs->$f1;
		$Val2=$rs->$f2;
		if($SelVal==$Val1)	print("<option  value='$Val1' selected  >$Val2</option>");
	}
}

function FillCombooffice($Tb,$f1,$f2,$SelVal,$con,$orderby,$cat)
	{
	
	$offid=getofficeid();
	$Dis=$offid;
	  $conn=dbconnect();
	   if($cat==1)
	   $con="where offid >50 and offid <100";
	  if($cat==2)
	  $con="where offid >10 and offid <50";
	   if($cat==8)
	   {
	   if( $Dis==51)
			{
			$blorange=200;
			}
			elseif($Dis==52)
			{
			$blorange=250;
			}
			elseif($Dis==53)
			{
			$blorange=300;
			}
			elseif($Dis==54)
			{
			$blorange=350;
			}
			elseif($Dis==55)
			{
			$blorange=400;
			}
			elseif($Dis==56)
			{
			$blorange=450;
			}
			elseif($Dis==57)
			{
			$blorange=500;
			}
			elseif($Dis==58)
			{
			$blorange=550;
			}
			elseif( $Dis==59)
			{
			$blorange=600;
			}
			elseif($Dis==60)
			{
			$blorange=650;
			}
			elseif($Dis==61)
			{
			$blorange=700;
			}
			elseif($Dis==62)
			{
			$blorange=750;
			}
			elseif($Dis==63)
			{
			$blorange=800;
			}
			else
			{
			$blorange=850;
			}
			$con="where offid > $blorange and offid < $blorange+50 ";
			}
		/*if($cat==12)
	    $con="where offid >10 and offid <50";*/
		
	  $SQR=pg_query("select $f1,$f2,offcatogory from $Tb $con $orderby");
	  while($rs=pg_fetch_object($SQR))
	    {	   
			$Val1=$rs->$f1;
			$Val2=$rs->$f2;
			$Val3=$rs->offcatogory;
			$param=getofficenamefor($Val3);
			$Val2=$param.", ".$Val2;
			if($SelVal==$Val1)
				print("<option value='$Val1' selected>$Val2</option>");
			else
				print("<option value='$Val1'>$Val2</option>");
	    }
    }

function stFillCombooffice($Tb,$f1,$f2,$SelVal,$con,$orderby,$cat)
	{
	
	$offid=getofficeid();
	$Dis=$offid;
	$conn=dbconnect();
	  /* if($cat==1)
	   $con="where offid =10";
	  if($cat==2)
	  $con="where offid >50 and offid <100";
	   if($cat==3)
	    $con="where offid >=101 and offid <200";
		if ($cat==6)
 		$con="where offid =100";*/
	  
		print "select $f1,$f2,offcatogory from $Tb $con $orderby";
	  $SQR=pg_query("select $f1,$f2,offcatogory from $Tb $con $orderby");
	  while($rs=pg_fetch_object($SQR))
	    {	   
			$Val1=$rs->$f1;
			$Val2=$rs->$f2;
			$Val3=$rs->offcatogory;
			if($SelVal==$Val1)
				print("<option value='$Val1' selected>$Val2</option>");
			else
				print("<option value='$Val1'>$Val2</option>");
	    }
    }

  function userdisplay()
	{
		print("<meta http-equiv=Content-Type content=text/html; charset=utf-8>");
		$uname= $_SESSION['SCUser'];
		$connection=dbconnect();
		$sel="select * from st.memberdetails where loginname='$uname'";
		$exec=pg_query($connection,$sel);
        if($exec)
         {		
			$row=pg_fetch_object($exec);
			$memid=$row->memid;
			$name=$row->membername;
			$district=$row->districtid;
			$office=$row->officename;$_SESSION['usercode']=$name;
         }
		$sel1_mail="select mailsend_id from messaging.mailsend_det where sendto=$memid and readflag='f' and archieveid=0 and inoutbox=1";
		$exec1_m=pg_query($connection,$sel1_mail);
		if(pg_num_rows($exec1_m))
        {		
			$unread=1;
		 }
		 else
		 $unread=0;
		 if($unread==1) {$ims='images/intrane.gif';$tit='Unread mails in your mailbox ';} else {$ims='images/intranet.png';$tit='Intranet';}
		$sel1="select offname from st.stdistoffices where offid=$office";
		$exec1=pg_query($connection,$sel1);
		if($exec1)
         {		
			$row1=pg_fetch_object($exec1);
			$distname=$row1->offname;
			
		 }
		print("<table width=100% border=0>");
		print("<tr>");
		print("<td width=3% valign=\"middle\"><a href=home.php title=\"Home\"><img src=images/home.gif width=25 height=25 border=0/></a></td>");
		print("<td width=15%><font color='#2661DD'; size='2'; face=\"Arial, Helvetica, sans-serif\";> <b>$name </b></font></td>");
		print("<td width=15% align='left'> <a href='nodalofficers.pdf' title=\"Nodal Officers Pdf Report\" style=\"text-decoration:none\" target=\"_blank\"><font color='#BE472F'; size='2';  face=\"Arial, Helvetica, sans-serif\";>List of Nodal Officers</font></a></td>");
//print("<td width=10%><img src=images/email.jpg >&nbsp;&nbsp;</td>");		
		print("<td width=13%> <a href=changepasswd.php title=\"Change Password\" style=\"text-decoration:none\"><font color='#0000EE'; size='1'; face=\"Arial, Helvetica, sans-serif\";><b>Change Password</b></font></a></td>");
		print("<td width=10%><a href=sendmail.php?selmenu=26 title=\"Send MIS\" style=\"text-decoration:none\"><font  size='2' color='#BE472F'; face=\"Arial, Helvetica, sans-serif\";><b>Send MIS</b></font></a>&nbsp;&nbsp;</td>");
		print("<td width=3%><a href=noticeboard.php?selmenu=27 title=\"$tit\" style=\"text-decoration:none;\"><img src=$ims height=25 border=0 ></a></td>");
		print("<td width=5%><a href=noticeboard.php?selmenu=27 title=\"Intranet\" style=\"text-decoration:none;\"><font  size='2' color='#0000EE'; face=\"Arial, Helvetica, sans-serif\"; ><b>Intranet</b></font></a></td>");
		print("<td width=3% align='right'><a href=ihelp.php?selmenu=27 title=\"Help\" style=\"text-decoration:none;\"><img src='images/h1.jpg' width='20' border=0></a></td>");
		$offname=getofficename();
		print("<td width=30% align=right><font color='#2661DD';size='2';face=\"Arial, Helvetica, sans-serif\";  ><b>$distname</b></font></td>");//$offname,,$distname
		print("<td width=3% align=right><a href=logout.php title=\"Log out\"><img src=images/idmislogout.gif width=25 height=25 border=0/></a></td>");
		print("</tr>");
		print("</table>");
    }
	
	function firsthalf()
	{
		print("<table width=100% height=100% border=1 bgcolor=#FFF3CE>");
		print("<tr>");
		print("<td colspan=2 height=120 ><img src=Image/headst.jpg width=100% height=120></td>");
		print("</tr>");
		print("<tr>");
		print("<td height=21 colspan=2 >");
		userdisplay();
		print("</td>");
		print("</tr>");
		print("<tr>");
		print("<td width=12% valign=top bordercolor=\"#FADB88\">");
		mainmenu();
		print("</td>");
		print("<td width=88% valign=top halign=left>");
	}
	
function lasthalf()
{
	print("</td>");
	print(" </tr>");
	print("</table> <div  align='center' style=\"background-color:#FAD783;font-size:10px\">
    <p><img src='Image/keltron.jpg' width='14' height='13'/>&nbsp;&nbsp;&copy;2012-2013 Designed,Developed and Maintained by KELTRON</p>
   </div>");
}


function readonlycheck($kk)
{
	if($kk>0)
	{
		 $chem="readonly='true'";
		 return $chem;
	}
	else
	{
		$chem="";
		return $chem;
	}
}
	//******************** FUNCTION FROM AGHIL *****************************
function MyIsleapyear($year)
{
	if($year%100==0)
	{
		if($year%400==0) return(true);
	}
	else if($year%4==0) return(true);
	else return(false);
}
	//---------------------------------------------------
function GetMaxDayOfMonth($month,$year)
{

	$leap=MyIsleapyear($year);
	switch($month)
	{
		case 1: 
		{
				$actualdate=31;
				break;
		}
		case 2:
		{
			if($leap)$actualdate=29;
			else $actualdate=28;
			break;
		}
		case 3: 
		{
				$actualdate=31;
				break;
		}
		case 4:
		{
			$actualdate=30;
			break;
		}
		case 5:
		{
				$actualdate=31;
				break;
		}
		case 6: 
		{
				$actualdate=30;
				break;
		}
		case 7:
		{
				$actualdate=31;
				break;
		}
		case 8:
		{
				$actualdate=31;
				break;
		}
		case 9: 
		{
				$actualdate=30;
				break;
		}
		case 10:
		{
				$actualdate=31;
				break;
		}
		case 11: 
		{
				$actualdate=30;
				break;
		}
		case 12 :
		{
				$actualdate=31;
				break;
		}
		default : break;
	}
	return($actualdate);
}
	//-------------------------------------------
function LengthCheck($month)
{
	if(strlen($month)==1)
	{
		$month='0'.$month;
	}
	return $month;
}
	//**********************************************************************
function FillCombotwovalue($Tb,$f1,$f2,$f3,$SelVal,$con,$orderby)
{
  $conn=dbconnect();
  $SQR=pg_query("select $f1,$f2,$f3 from $Tb $con $orderby");
  print($SQR);
  while($rs=pg_fetch_object($SQR))
	{
		$Val1=$rs->$f1;
		$Val2=$rs->$f2;
		$Val3=$rs->$f3;
		if($SelVal==$Val1)	print("<option value='$Val1' selected>$Val2($Val3)</option>");
		else				print("<option value='$Val1'>$Val2($Val3)</option>");
	}
}
function DisplayDaysInaCombo($Dy)
{
	if($Dy) $curday=$Dy;
	else $curday=date("d");
	for ($counter = 1; $counter <= 31; $counter += 1)
	{
		if($curday==$counter)
			print("<option value=$counter selected=selected>$counter</option>");
		else
			print("<option value=$counter>$counter</option>");
	}
}
/*
function msgprint($mes)
{
	print("<br/><strong>$mes</strong><br/>");
}
function InsertQry($conn,$table,$fields,$values)
{
	$qry="insert into $table($fields) values($values)";
	//print $qry;
 // msgprint($qry);
	//if($table=="messaging.filetransfer")
	// msgprint($qry);
	
	$rslt=pg_query($conn,$qry);
	if($rslt) $mes="Saved Successfully";
	else $mes="This Operation Failed";
	return($mes);
}*/
function getListOfCodeAndNames($conn,$table,$CodeField,$NameField,$cond,$orderby)
{
	$ValList="";
	$qryrslt=pg_query($conn,"select $CodeField as fcode,$NameField as fname from $table $cond $orderby");
	while($rows=pg_fetch_object($qryrslt))
	{
		$myCode=$rows->fcode;
		$myName=trim($rows->fname);
		$ValList.="$myCode~$myName~";
	}
	return($ValList);
}
//To check a given value exist in the table
/*function ChekRowExist($conn,$field,$table,$cond)
{
	$rslt=pg_query("select $field from $table $cond");

	if(pg_num_rows($rslt)) $ret=true;
	else $ret=false;
	return($ret);
}
//Function to convert date from yyyy-mm-dd to dd-mm-yyyy format
function getDateIn_DMY($dt) 
{
	if($dt)
	{
		$year=substr($dt,0,4);
		$month=substr($dt,5,2);
		$day=substr($dt,8,2);
		$date=$day."/".$month."/".$year;
		return($date);
	}
	else return("");
}
//Function to convert date from dd-mm-yyyy to yyyy-mm-dd format
function getDateIn_YMD($dt)
{
	$year=substr($dt,6,4);
	$month=substr($dt,3,2);
	$day=substr($dt,0,2);
	$date=$year."-".$month."-".$day;
	return($date);

}
function UpdateQry($conn,$table,$FieldValList,$cond)
{
	$qry="update $table set $FieldValList $cond";
	
	$rslt=pg_query($conn,$qry);
	if($rslt) $mes="Updated Successfully";
	else $mes="This Operation Failed";
	return($mes);
}
function GetMonthName($month)
{
	if($month==1)$monthnm="January";elseif($month==2)$monthnm="February";elseif($month==3)$monthnm="March";
	elseif($month==4)$monthnm="April";elseif($month==5)$monthnm="May";elseif($month==6)$monthnm="June";elseif($month==7)$monthnm="July";elseif($month==8)$monthnm="August";elseif($month==9)$monthnm="September";elseif($month==10)$monthnm="October";elseif($month==11)$monthnm="November";elseif($month==12)$monthnm="December";
	
	return $monthnm;
}*/
function getCount($conn,$tblname,$field,$cond)
{
	 $selq="select count($field) as selcount from $tblname $cond";
	$selres=pg_query($conn,$selq);
	if(pg_num_rows($selres))
	{
	$row=pg_fetch_array($selres);
	$selcount=$row['selcount']; return $selcount;
	}
	else return 0;
}

function getbudget_alloc_expence($conn,$fyear)
{
	$qrybudget="select sum(budgetamount) as budamount from stbudgetfund.budget where finyear=$fyear and hasubminor in(select subminorindex from stbudgetfund.headassign where finyear=$fyear)";
	
	   $qryplanamt="select sum(budgetamount) as planamout from stbudgetfund.budgetplan where finyear=$fyear";
	
		$qryDICexpence="select sum(expendamount) as expenceamtdic from stbudgetfund.expenditure where finyear=$fyear and hasubminor=193 and deptid=1";
	
	    $qryexpence="select sum(expendamount) as expenceamt from stbudgetfund.expenditure where finyear=$fyear and hasubminor in(select subminorindex from stbudgetfund.headassign where finyear=$fyear)";
		
		$qryKsidcexpence="select sum(expamount) as expenceamtksidc from projets.projectexpence where finyear=$fyear and deptid=14 and headid in (select subminorindex from stbudgetfund.headassign where finyear=$fyear)";
		
		$qrypsuexpence="select sum(amount) as expenceamtpsu from psu.payment where finyear=$fyear and projectid in(select budgetid from psu.production_budget where finyear=$fyear)";
		
		$ksidcall_amount="select  sum(allocation) as ksidcallocamt from projets.target_achievenemt where financialyr=$fyear and deptid=14 and headid in(select subminorindex from stbudgetfund.headassign where finyear=$fyear)";
		
	$psuall_amount="select  sum(production_budget) as psuallocamt from psu.production_budget where financialyear=$fyear and headid in(select subminorindex from stbudgetfund.headassign where finyear=$fyear)";
	
	$qryalloc="select sum(allotedamount) as allocamt from stbudgetfund.fundallocation where finyear=$fyear and subminorindex in(select subminorindex from stbudgetfund.headassign where finyear=$fyear)";
	//$qryexpencedic="select sum(expcurmonth) as expendamountdic from dicextract.planprogres where eyear=$fyear and emonth>=4";
	
	$buggetres=pg_query($conn,$qrybudget);
	$qryplanamt=pg_query($conn,$qryplanamt);
	$expenceres=pg_query($conn,$qryexpence);
	$expenceresDIC=pg_query($conn,$qryDICexpence);
	$expenceresKSIDC=pg_query($conn,$qryKsidcexpence);
	$expencerespsu=pg_query($conn,$qrypsuexpence);
	//$qryexpence=$qryexpence-$qryDICexpence;
	$allocresul=pg_query($conn,$qryalloc);
	$ksidcallocresul=pg_query($conn,$ksidcall_amount);
	$psuallocresul=pg_query($conn,$psuall_amount);
	
	//$expenceresdic=pg_query($conn,$qryexpencedic);
	
	if($buggetres)
		{
			$value=pg_fetch_object($buggetres);
			$amtarray[0]=$value->budamount;		
		}
		else { $amtarray[0]=0;}

   if($qryplanamt)
		{
			$value3=pg_fetch_object($qryplanamt);
			$amtarray[1]=$value3->planamout;		
		}
		else { $amtarray[1]=0;}		
		if($expenceres)
		{
			$value1=pg_fetch_object($expenceres);
			$amtarray[3]=$value1->expenceamt;	
			$amtarray[3]=$amtarray[3];
		}
		else
		 { 
		    $amtarray[3]=0;
			$amtarray[3]=$amtarray[3]; 
		}
		/////////////////////////	
		if($expenceresDIC)
		{
			$value4=pg_fetch_object($expenceresDIC);
			$amtarray[4]=$value4->expenceamtdic;	
			$amtarray[4]=$amtarray[4];
		}
		else
		 { 
		    $amtarray[4]=0;
			$amtarray[4]=$amtarray[4]; 
		 }	
		/////////////////////////	
		if($expenceresKSIDC)
		{
			$value6=pg_fetch_object($expenceresKSIDC);
			$amtarray[6]=$value6->expenceamtksidc;	
			$amtarray[6]=$amtarray[6];
			if($amtarray[6]) $amtarray[6]=$amtarray[6]*10000; 
		}
		else
		 { 
		    $amtarray[6]=0;
			$amtarray[6]=$amtarray[4]; 
		 }	 
		/////////////////////////	
		if($expencerespsu)
		{
			$value8=pg_fetch_object($expencerespsu);
			$amtarray[8]=$value8->expenceamtpsu;	
			$amtarray[8]=$amtarray[8];
			if($amtarray[8]) $amtarray[8]=$amtarray[8]*100; 
		}
		else
		 { 
		    $amtarray[8]=0;
			$amtarray[8]=$amtarray[8]; 
		 }	  
		// print $amtarray[8];
			$amtarray[3]=$amtarray[8]+$amtarray[6]+$amtarray[3]-$amtarray[4];
			//print $amtarray[3];
		if($allocresul)
		{
			$value2=pg_fetch_object($allocresul);
			$amtarray[2]=$value2->allocamt;		
		}
		else { $amtarray[2]=0; }
		if($ksidcallocresul)
		{
			$value5=pg_fetch_object($ksidcallocresul);
			$amtarray[5]=$value5->ksidcallocamt;
			if($amtarray[5]) $amtarray[5]=$amtarray[5]*10000; 
		}
		else {$amtarray[5]=0; }	
		if($psuallocresul)
		{
			$value7=pg_fetch_object($psuallocresul);
			$amtarray[7]=$value7->psuallocamt;
			if($amtarray[7]) $amtarray[7]=$amtarray[7]*100; 
		}
		else  {
		      	$amtarray[7]=0; 
			  }		  
			  
			
		 $amtarray[2]=$amtarray[2]+$amtarray[5]+$amtarray[7];
		  //$amtarray[2]=$amtarray[2]+$amtarray[7];
			//print $amtarray[2];
			return $amtarray;
		
}

function get_department_expence($conn,$fyear)
{
	
	//$qryexpencedic="select sum(expcurmonth) as expendamountdic from dicextract.planprogres where eyear=$fyear and emonth>=4";
	
	$qryexpencedic="select sum(expendamount) as expendamountdic from stbudgetfund.expenditure where finyear=$fyear and deptid=1 and hasubminor in(select subminorindex from stbudgetfund.headassign where finyear=$fyear)";
	$qryexpenceddht="select sum(expendamount) as expendamountdht from stbudgetfund.expenditure where finyear=$fyear and deptid=17 and hasubminor in(select subminorindex from stbudgetfund.headassign where finyear=$fyear)";
	
	$qryexpencedksidc="select sum(expamount) as expendamountksidc from projets.projectexpence where finyear=$fyear and deptid=14 and headid in (select subminorindex from stbudgetfund.headassign where finyear=$fyear)";
		
	/*
	$qryexpencedksidc="select sum(expendamount) as expendamountksidc from stbudgetfund.expenditure where finyear=$fyear and deptid=14 and hasubminor in(select subminorindex from stbudgetfund.headassign where finyear=$fyear)";*/
	
	$qryexpencekinfra="select sum(expendamount) as expendamountkinfra from stbudgetfund.expenditure where finyear=$fyear and deptid=15 and hasubminor in(select subminorindex from stbudgetfund.headassign where finyear=$fyear)";
	$qryexpencedmg="select sum(expendamount) as expendamountdmg from stbudgetfund.expenditure where finyear=$fyear and deptid=12 and hasubminor in(select subminorindex from stbudgetfund.headassign where finyear=$fyear)";
	$qryexpencekbip="select sum(expendamount) as expendamountkbip from stbudgetfund.expenditure where finyear=$fyear and deptid=19 and hasubminor in(select subminorindex from stbudgetfund.headassign where finyear=$fyear)";
	$qryexpenceriab="select sum(expendamount) as expendamountriab from stbudgetfund.expenditure where finyear=$fyear and deptid=18 and hasubminor in(select subminorindex from stbudgetfund.headassign where finyear=$fyear)";
	//PSUs
	$qryexpenceinkel="select sum(amount) as expendamountinkel from psu.payment where finyear=$fyear and projectid in(select budgetid from psu.production_budget where finyear=$fyear)";
	/*$qryexpenceinkel="select sum(expendamount) as expendamountinkel from stbudgetfund.expenditure where finyear=$fyear and deptid=16 and hasubminor in(select subminorindex from stbudgetfund.headassign where finyear=$fyear)";*/
	
		$expenceresdic=pg_query($conn,$qryexpencedic);
		$expenceresdht=pg_query($conn,$qryexpenceddht);
		$expenceresksidc=pg_query($conn,$qryexpencedksidc);
		$expencereskinfra=pg_query($conn,$qryexpencekinfra);
		$expenceresdmg=pg_query($conn,$qryexpencedmg);
		$expencereskbip=pg_query($conn,$qryexpencekbip);
		$expenceresriab=pg_query($conn,$qryexpenceriab);
		$expenceresinkel=pg_query($conn,$qryexpenceinkel);//psus
		
	  if($expenceresdic)
		{
			$value=pg_fetch_object($expenceresdic);
			$amtarray[0]=$value->expendamountdic;
		   //$amtarray[0]=$amtarray[0]/1000;	
		}
		else { $amtarray[0]=0;}

      if($expenceresdht)
		{
			$value1=pg_fetch_object($expenceresdht);
			$amtarray[1]=$value1->expendamountdht;
			//$amtarray[1]=$amtarray[1]/10;		
		}
		else { $amtarray[1]=0;}	
			
		if($expenceresksidc)
		{
			$value2=pg_fetch_object($expenceresksidc);
			$amtarray[2]=$value2->expendamountksidc;
			$amtarray[2]=$amtarray[2]*10000;		
		}
		else { $amtarray[2]=0; }
		
		if($expencereskinfra)
		{
			$value3=pg_fetch_object($expencereskinfra);
			$amtarray[3]=$value3->expendamountkinfra;
			//$amtarray[3]=$amtarray[3]/10;
		}
		else { $amtarray[3]=0; }
				
		
      if($expenceresdmg)
		{
			$value4=pg_fetch_object($expenceresdmg);
			$amtarray[4]=$value4->expendamountdmg;
			//$amtarray[4]=$amtarray[4]/10;	
		}
		else { $amtarray[4]=0; }
				
		
		if($expencereskbip)
		{
			$value5=pg_fetch_object($expencereskbip);
			$amtarray[5]=$value5->expendamountkbip;
			//$amtarray[5]=$amtarray[5]/10;
		}
				else { $amtarray[5]=0; }
				
		
		if($expenceresriab)
		{
			$value6=pg_fetch_object($expenceresriab);
			$amtarray[6]=$value6->expendamountriab;
			//$amtarray[6]=$amtarray[6]/10;		
		}
		else { $amtarray[6]=0; }
				
		
		if($expenceresinkel)//pSUs
		{
			$value7=pg_fetch_object($expenceresinkel);
			$amtarray[7]=$value7->expendamountinkel;
			$amtarray[7]=$amtarray[7]*100;	
		}
		else { $amtarray[7]=0; }
				
	return $amtarray;
		
}


function major_proect_expence($conn,$fyear)
{

	$qrynumber="select  * from projets.projectdetails where chkmajor=1 and startyear<=$fyear and year_of_cmpln>=$fyear";
	$qrytotalcost="select sum(tot_projct_cost) as totalc from projets.projectdetails where chkmajor=1 and startyear<=$fyear and year_of_cmpln>=$fyear";
	$qrycurrentcost="select sum(proj_cost_curr_year) as cytotalc from projets.projectdetails where chkmajor=1 and finyear=$fyear and startyear<=$fyear and year_of_cmpln>=$fyear";
	$qryexpencetot="select sum(expamount) as expenceamttotal  from projets.projectexpence  where projctid in (select  id from projets.projectdetails where chkmajor=1 and startyear<=$fyear and year_of_cmpln>=$fyear)";
	$qryexpenceyear="select sum(expamount) as yearexpenceamttotal  from projets.projectexpence  where projctid in (select  id from projets.projectdetails where chkmajor=1 and startyear<=$fyear and year_of_cmpln>=$fyear) and finyear=$fyear";
	
	$resqrynumber=pg_query($conn,$qrynumber);
	$resqrytotalcost=pg_query($conn,$qrytotalcost);
	$resqrycurrentcost=pg_query($conn,$qrycurrentcost);
	$resqryexpencetot=pg_query($conn,$qryexpencetot);
	$resqryexpenceyear=pg_query($conn,$qryexpenceyear);
	
	
	if($resqrynumber)
		{
			$amtarray[0]=pg_num_rows($resqrynumber);
		}
		else { $amtarray[0]=0;}

   if($resqrytotalcost)
		{
			$value1=pg_fetch_object($resqrytotalcost);
			$amtarray[1]=$value1->totalc;		
		}
		else { $amtarray[1]=0;}		
		
			if($resqrycurrentcost)
		{
			$value2=pg_fetch_object($resqrycurrentcost);
			$amtarray[2]=$value2->cytotalc;		
		}
		else { $amtarray[2]=0; }
		
		if($resqryexpencetot)
		{
			$value3=pg_fetch_object($resqryexpencetot);
			$amtarray[3]=$value3->expenceamttotal;		
		}
				else { $amtarray[3]=0; }
				
		
		if($resqryexpenceyear)
		{
			$value4=pg_fetch_object($resqryexpenceyear);
			$amtarray[4]=$value4->yearexpenceamttotal;		
		}
				else { $amtarray[4]=0; }
				
			return $amtarray;
		
}
function getofficenamefortotalrpt($param)
{
	$conn=dbconnect();
	$qry=" select allocname from st.allocationtitles where allocid=$param and report=1 ;";
	$exe=pg_query($conn,$qry);
	if(pg_num_rows($exe))
	{
		$user=pg_fetch_object($exe);
		$userid=$user->allocname;
	}
	return $userid;
	// return $username;
}
function getmax($param,$tablename,$cond)
{ 
	$conn=dbconnect();
	$max="select MAX($param) as maxcode from $tablename $cond";
	$maxvalue=pg_query($conn,$max);	//echo $max;
	if($maxvalue)
		$value=pg_fetch_object($maxvalue);
	$Val1=$value->maxcode;
	return $Val1;
}
?>