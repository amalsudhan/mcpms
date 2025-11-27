<?php
   include("commonfns.php");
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
	$CurUrOffi=getAfield($conn,"offid","kelerp.userdetails","where userid=$CurUsId");
	$CurUrOfftype=getAfield($conn,"officetypecode","kelerp.officedetails","where officeid=$CurUrOffi");
	
	$offstr="";
	if($CurUrOfftype==1 && $SelOff)
	{
		$unitqryrslt=pg_query($conn,"select officeid,officename from kelerp.officedetails where grouphd=$SelOff order by officeid");
		while($unitrow=pg_fetch_object($unitqryrslt))
		{
			$officeid=$unitrow->officeid;
			$officename=$unitrow->officename;
			$offstr.="$officeid|*|*|$officename|*|*|";
		}
		
	}
	if($CurUrOfftype==2 && $SelOff)
	{
		$unitqryrslt=pg_query($conn,"select officeid,officename from kelerp.officedetails where grouphd=$CurUrOffi order by officeid");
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
		$officename=getAfield($conn,"officename","kelerp.officedetails","where officeid=$CurUrOffi");
		$offstr.="$officeid|*|*|$officename|*|*|";
	}
	if($SelOff)
	{
		$Qry="select deptid,deptname from kelerp.department where officeid=$SelOff";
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
		   $Q1="select sectionid,sectionname from kelerp.section where deptid=$Depid";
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
		   $Q2="select seatid,seatname from kelerp.seat where sectionid=$SelSecId";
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
	case "office":
	
			$SQR=pg_query($conn,"select * from kelerp.officedetails where officeid=$Id");
			
			$qrow=pg_fetch_object($SQR);
			
			$OffCat=$qrow->officetypecode;
			$DisId=$qrow->distcode;
			$OffName=$qrow->officename;
			$OffMail=$qrow->email;
			$OffAdd=$qrow->officeaddress;
			$OffPh=$qrow->phone;
            $ShortDesc=$qrow->shortdisc;
			print("$Id~$OffCat~$DisId~$OffName~$OffMail~$OffAdd~$OffPh~$ShortDesc~");
			break;	
			
	case "user":
	
			$SQR=pg_query($conn,"select * from kelerp.userdetails where userid=$Id");
			$qrow=pg_fetch_object($SQR);
			//$Id=$qrow->userid;
			$empname=$qrow->employeename;
			$empcode=$qrow->employeecode;
			$empadd=$qrow->employeeaddress;
			$district=$qrow->district;
			$loginname=$qrow->loginname;
			$offid=$qrow->offid;
			if($offid)
			{		
		   	$Q2="select seatid,seatname from kelerp.seat where seatid in (select seatid from kelerp.seatassign where officeid=$offid)";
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
			//$userprivilage=$qrow->userprivilage;
			//$Section=$qrow->sectid;
			//$Seat=$qrow->seatid;
			//$Deptid=$qrow->deptid;
			//$Addlseat=$qrow->addlseat;
			print("$Id~$empname~$empcode~$empadd~$district~$loginname~$offid~$desig~$dbDt_db~$userstatus~");//
			break;	
	case "unit":
	
			$SQR=pg_query($conn,"select * from kelerp.unitoffice where unitid=$Id");
			
			$qrow=pg_fetch_object($SQR);
			
			$Head=$qrow->headid;
			$Battalion=$qrow->battypeid;
			$DisId=$qrow->distid;
			$OffName=$qrow->name;
			$OffMail=$qrow->email;
			$OffAdd=$qrow->officeaddress;
			$OffPh=$qrow->phone;
			print("$Id~$Head~$Battalion~$DisId~$OffName~$OffMail~$OffAdd~$OffPh~");
			break;	
    case "school":
	
			$SQR=pg_query($conn,"select * from kelerp.schooldet  where schid=$Id");
			
			$qrow=pg_fetch_object($SQR);
			
			$Head=$qrow->grouphd;
			$Unit=$qrow->unithd;
			$DisId=$qrow->distcode;
			$SchName=$qrow->schname;
			$OffMail=$qrow->email;
			$OffAdd=$qrow->schaddress;
			$OffPh=$qrow->phone;
			$SchType=$qrow->schtype;
			$SchArea=$qrow->area;
			$InstType=$qrow->insttype;
			print("$Id~$DisId~$SchName~$OffMail~$OffAdd~$OffPh~$SchType~$SchArea~$Head~$Unit~$offstr~$SelOff~$CurUrOfftype~$InstType~");
			break;	
	case "prvassign":
	
			$SQR=pg_query($conn,"select * from kelerp.prvassigntoseat where prvassignid=$Id");
			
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
	
			$SQR=pg_query($conn,"select * from kelerp.seatassign where asignid=$Id");
			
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