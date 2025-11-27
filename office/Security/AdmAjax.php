<?php
	include("../Functions/commonfns.php");
	$conn=dbconnect();
   	if(!isset($_SESSION)) session_start();
    $passStr=explode(',',$_GET['data']);
	$Id=$passStr[0];
	$selopt=$passStr[1];
	$SelOff=$passStr[2];
	$Depid=$passStr[3];
	$SelSecId=$passStr[4];
	print("$selopt~");
	$CurUsId=getCurUserId();
	$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$CurUrOfftype=getAfield($conn,"officetypecode","security.officedetails","where officeid=$CurUrOffi");
	
	$offstr="";
	if($CurUrOfftype==1 && $SelOff)
	{
		$unitqryrslt=pg_query($conn,"select officeid,officename from security.officedetails where grouphd=$SelOff order by officeid");
		while($unitrow=pg_fetch_object($unitqryrslt))
		{
			$officeid=$unitrow->officeid;
			$officename=$unitrow->officename;
			$offstr.="$officeid|*|*|$officename|*|*|";
		}
		
	}
	if($CurUrOfftype==2 && $SelOff)
	{
		$unitqryrslt=pg_query($conn,"select officeid,officename from security.officedetails where grouphd=$CurUrOffi order by officeid");
		while($unitrow=pg_fetch_object($unitqryrslt))
		{
			$officeid=$unitrow->officeid;
			$officename=$unitrow->officename;
			$offstr.="$officeid|*|*|$officename|*|*|";
		}
		
	}
	if($CurUrOfftype==3 && $SelOff)
	{
		$officeid=$CurUrOffi;
		$officename=getAfield($conn,"officename","security.officedetails","where officeid=$CurUrOffi");
		$offstr.="$officeid|*|*|$officename|*|*|";
	}
	if($SelOff)
	{
		$Qry="select deptid,deptname from security.department where officeid=$SelOff";
		$ExcQry=pg_query($conn,$Qry);
		while($Rslt=pg_fetch_object($ExcQry))
		{
		   $DeptId=$Rslt->deptid;
		   $DeptName=$Rslt->deptname;
		   $Deptstr.="$DeptId|*|*|$DeptName|*|*|";
	
		}
	}	
	if($Depid)
	{
		   $Q1="select sectionid,sectionname from security.section where deptid=$Depid";
		   $EQry=pg_query($conn,$Q1);
		   while($SecRes=pg_fetch_object($EQry))
		   {
			   $SectId=$SecRes->sectionid;
			   $SecName=$SecRes->sectionname;
			   $SecStr.="$SectId|*|*|$SecName|*|*|";
		   }
	}
	if($SelSecId)
	{
		   $Q2="select seatid,seatname from security.seat where sectionid=$SelSecId";
		   $EQry2=pg_query($conn,$Q2);
		   while($SetRes=pg_fetch_object($EQry2))
		   {
			   $SeatId=$SetRes->seatid;
			   $SeatName=$SetRes->seatname;
			   $SeatStr.="$SeatId|*|*|$SeatName|*|*|";
		   }
	}
	
	switch($selopt)
	{
	case "moduleassign":
	
			$SQR=pg_query($conn,"select * from system.moduleassign where assignid=$Id");
			
			$qrow=pg_fetch_object($SQR);
			
			$OffCat=$qrow->officetypeid;
			$module=$qrow->moduleid;
			$stat=$qrow->status;
           // $ShortDesc=$qrow->shortdisc;
			print("$Id~$OffCat~$module~$stat~");
			break;	
	case "office":
	
			$SQR=pg_query($conn,"select * from security.officedetails where officeid=$Id");
			
			$qrow=pg_fetch_object($SQR);
			
			$OffCat=$qrow->officetypecode;
			//$DisId=$qrow->distcode;
			$OffName=$qrow->counter_index;
			//$OffMail=$qrow->email;
			$ipAdd=$qrow->ipaddress;
			$stat=$qrow->status;
           // $ShortDesc=$qrow->shortdisc;
			print("$Id~$OffCat~$ipAdd~$OffName~$stat~");
			break;	
			
	case "user":
	
			$SQR=pg_query($conn,"select * from security.userdetails where userid=$Id");
			$qrow=pg_fetch_object($SQR);
			//$Id=$qrow->userid;
			$empname=$qrow->employeename;
			$empcode=$qrow->employeecode;
			$empadd=$qrow->employeeaddress;
			//$district=$qrow->userprivilage;
			$loginname=$qrow->loginname;
			$offid=$qrow->offid;
			if($offid)
			{		
		   	$Q2="select seatid,seatname from security.seat where seatid in (select seatid from security.seatassign where officeid=$offid)";
		   	$EQry2=pg_query($conn,$Q2);
			   while($SetRes=pg_fetch_object($EQry2))
			   {
				   $SeatId=$SetRes->seatid;
				   $SeatName=$SetRes->seatname;
				   $SeatStrg.="$SeatId|*|*|$SeatName|*|*|";
				}
			}
			$desig=$qrow->designation;
			//$age=$qrow->ageofemployee;
			$db=$qrow->datebirth;
			if($db) $dbDt_db=getDateIn_DMY($db); else $dbDt_db="";

			$userstatus=$qrow->userstatus;
			$userprivilage=$qrow->userprivilage;
			$phone=$qrow->phone;
			$email=$qrow->email;
			//$Section=$qrow->sectid;
			//$Seat=$qrow->seatid;
			//$Deptid=$qrow->deptid;
			//$Addlseat=$qrow->addlseat;
			print("$Id~$empname~$empcode~$empadd~$userprivilage~$loginname~$offid~$desig~$dbDt_db~$userstatus~$phone~$email~");
			break;	
	
	case "prvassign":
	
			$SQR=pg_query($conn,"select * from security.prvassigntoseat where prvassignid=$Id");
			
			$qrow=pg_fetch_object($SQR);
			
			$Prvofficeid=$qrow->officeid;
			$PrvSeatId=$qrow->seatid;
			$PrvId=$qrow->privilegeid;
			$AssignDt=$qrow->assigndt;
			if($AssignDt) $AssignDt_db=getDateIn_DMY($AssignDt); else $AssignDt_db="";
            $Prvuserstatus=$qrow->userstatus;
			print("$Id~$Prvofficeid~$PrvSeatId~$PrvId~$AssignDt_db~$Prvuserstatus~");
			break;
	case "seatassign"://29/01/2013
	
			$SQR=pg_query($conn,"select * from security.seatassign where asignid=$Id");
			
			$qrow=pg_fetch_object($SQR);
			
			$Aofficeid=$qrow->officeid;
			$SeatId=$qrow->seatid;
			$AUserId=$qrow->userid;
			$AssignDt=$qrow->assigndt;
			if($AssignDt) $AssignDt_db=getDateIn_DMY($AssignDt); else $AssignDt_db="";
			$Auserstatus=$qrow->userstatus;
			print("$Id~$Aofficeid~$SeatId~$AUserId~$AssignDt_db~$Auserstatus~");
			break;
		default:
		 	print("");
			break;
		}
?> 