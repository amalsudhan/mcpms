<?
function getallofficeseatnames($curactive)
{
	$conn=dbconnect();
	$today1=date("Y-m-d");
	$today="$today1 00:00:00";
	$qry = "select seatid from security.seatassign where userid in(select userid from security.userdetails where useronline='t' and userstatus=1 and lastlogintime>$curactive order by lastlogintime DESC) and delflag=0";
	//$qry = "select distinct seatid  from administration.userlogin where lastlogintime>$curactive and userid in (select userid from 	administration.login_details where logintime>='$today' and online_status=1)";
	$res=pg_query($conn,$qry);
	$cnt=pg_num_rows($res);
	while($row = pg_fetch_array($res))
	{
		$seatid=$row['seatid'];
		$seat=getseatname($seatid);
		$str.=$seatid."|**|".$seat."|**|";
	}
	return "$cnt~$str~";
}

function getofficeseatnames($office)
{ 
	$conn=dbconnect();
 	$qry = "select seatid,userid,officeid from security.seatassign where  officeid=$office and userid in(select userid from security.userdetails where offid=$office order by offid,deptid,sectid,seatid ) and delflag=0";
	$res=pg_query($conn,$qry);
	$cnt=pg_num_rows($res); 
	while($row = pg_fetch_array($res))
	{
		$seatid=$row['seatid'];
		$userid=$row['userid'];
		$offid=$row['officeid'];
		//if($userid) $offid=getAfield($conn,"officeid","security.officedetails","where userid=$userid");
		$seatname=getAfield($conn,"seatname","security.seat","where seatid=$seatid");
		//$offid=$row['offid'];
		$office=getAfield($conn,"officename","security.officedetails","where officeid=$offid");
		//if($offid) $deptid=getAfield($conn,"deptid","security.department","where officeid=$offid");
		if($seatid) $deptid=getAfield($conn,"deptid","security.seat","where seatid=$seatid");
		if($deptid) $dept=getAfield($conn,"deptshort","security.department","where deptid=$deptid");
		if($deptid && $offid) $sectionid=getAfield($conn,"sectionid","security.section","where officeid=$offid and deptid=$deptid");
		//$dept=get_dept_code($row['deptid']);
		$sectionshrt=get_sec_code($sectionid);
		$seat=$office."/".$dept."/".$sectionshrt."/".$seatname;
		$str.=$seatid."|**|".$seat."|**|";
	}
	return "$cnt~$str";
}

function getseatname($seatid)//or seatid
{
	$conn=dbconnect();
 	//$qry = "select * from kelerp.userdetails where seatid=$seatid";
	$qry = "select seatid,userid,officeid from security.seatassign where seatid=$seatid and delflag=0";
	//print $qry ;
	$res=pg_query($conn,$qry);
	$cnt=pg_num_rows($res);
	while($row = pg_fetch_array($res))
	{
		$seatid=$row['seatid'];
		$seatname=getAfield($conn,"seatname","security.seat","where seatid=$seatid");
		$userid=$row['userid'];
		// $userid=getAfield($conn,"userid","kelerp.userdetails","where seatid=$seatid");
		 $offid=getAfield($conn,"officeid","security.officedetails","where userid=$userid");
		
		$offid=$row['officeid'];
		$office=getAfield($conn,"officename","security.officedetails","where officeid=$offid");
		//if($offid) $deptid=getAfield($conn,"deptid","security.department","where officeid=$offid");//edit on 170615
		if($seatid) $deptid=getAfield($conn,"deptid","security.seat","where seatid=$seatid");
		$dept=get_dept_code($deptid);
		if($deptid && $offid) $sectionid=getAfield($conn,"sectionid","security.section","where officeid=$offid and deptid=$deptid");
		$section=get_sec_code($sectionid);
		$seat=$office."/".$dept."/".$section."/".$seatname;
		$str=$seat;
	}
	return $str;
}
function getoffices()
{
	$conn=dbconnect();
 	$qry = "select * from security.officedetails order by officeid,officename";
	$res=pg_query($conn,$qry);
	$cnt=pg_num_rows($res);
	$str="";
	while($row = pg_fetch_array($res))
	{
		$officeid=$row['officeid'];
		$officename=$row['officename'];
		$str.="$officeid|**|$officename|**|";
	}
	return "$cnt~$str~";
}
function get_dept_code($deptid)
{
    if($deptid)
	{
	$conn=dbconnect();
 	$qry = "select deptshort from security.department where deptid=$deptid";
	$res=pg_query($conn,$qry);
	$row = pg_fetch_array($res);
	$dept=$row['deptshort'];
	}
	else {
	$dept="";
	}
	
	return $dept;
}
function get_sec_code($secid)
{
    if($secid)
	{
	$conn=dbconnect();
 	$qry = "select secshort from security.section where sectionid=$secid";
	$res=pg_query($conn,$qry);
	$row = pg_fetch_array($res);
	$Sec=$row['secshort'];
	}
	else {
	$Sec="";
	}
	return $Sec;
}


?>


