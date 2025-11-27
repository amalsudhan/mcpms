<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");	
	include("headermaster.php");
	$conn=dbconnect();
	
	if($_SESSION['kelerpuser'])
     $_SESSION['userid']=$_SESSION['kelerpuser'];
	else
	$_SESSION['kelerpuser']=0;
	
	$_SESSION['usercat']=1;
	
	$counter_index = $_SESSION['counter_id'];
	
	$CurUsId=getCurUserId();
	$Curtime=time();
	$Curdate=date('Y-m-d');
	$present_time=date('H:i:s');

	 $curnt_date=date('d/m/Y');
	
		$splitdate=explode('/',$curnt_date);
 		$newdate=$splitdate[0].'-'.$splitdate[1].'-'.$splitdate[2];
	 	 $date = new DateTime($newdate);
			  $date->modify('-1 day');
			  $prev_date=$date->format('Y-m-d');	


	//echo '</br>'.strtotime("9 AM"); 
	//echo date("H:i", strtotime("3 PM"));
	//print "test===". date('h: a', strtotime($date));
	
	
	//select CONVERT(varchar(15),CAST('17:30:00.0000000' AS TIME),100)
	// $CurShift=getAfield($conn,"shift_value","parameter.shifttime","where shiftstarttime<='$Curtime' and shiftendtime>'$Curtime'");
    // $CurshiftId=getAfield($conn,"shift_id","parameter.shifttime","where shift_value='$CurShift'");
	 $AddlShist=$_POST['CboAddlSeat'];
	 if($AddlShist) $Shiftval=getAfield($conn,"shift_value","parameter.shifttime","where shift_id=$AddlShist");
	//if(!$AddlShist) $AddlShist=$CurshiftId;
	//print "Adnl===".$AddlShist;
	$Sys_ip=$_SERVER['REMOTE_ADDR'];
	if(isset($_POST['Submit']))
	{
	//print $_POST['Submit'];
		if($AddlShist)
		{
		 	$val_exist=ChekRowExist($conn,"shift_id","parameter.shiftlogstatus"," where   logstatus=1 and userdate='$Curdate' and counter_index=$counter_index");
			$shiftval=getAfield($conn,"shift_value","parameter.shifttime","where shift_id in (select shift_id from parameter.shiftlogstatus where logstatus=1 and userdate='$Curdate' and counter_index=$counter_index)");
			if($val_exist)
			{
			
			  $mes1=" $shiftval Shift is Already Open ";
			  $values="'$Sys_ip','$Shiftval',$CurUsId,'$Curdate',$Curtime";
		   $mes=InsertQry($conn,"parameter.shiftlog","sys_ip,shift_value,userid,userdate,logintime",$values);
		   if($Sys_ip && $CurUsId && $AddlShist)
		   {
		     $RowEsxt1=ChekRowExist($conn,"log_statusid","parameter.shiftlogstatus"," where userid=$CurUsId and  logstatus=1 and userdate='$Curdate' and counter_index=$counter_index");
			 if($RowEsxt1)
			  {
			   $OpenShiftid=getAfield($conn,"shift_id","parameter.shifttime","where shift_id in(select shift_id from parameter.shiftlogstatus where logstatus=1  and userdate='$Curdate'  and counter_index=$counter_index)");
			  // $mes1=" $Shiftval Shift is Already Open ";
			   $_SESSION['shift_id_sess']=$OpenShiftid;
			  }
			 else
			 {
			     $_SESSION['shift_id_sess']=$AddlShist;
				 $RowEsxt=ChekRowExist($conn,"log_statusid","parameter.shiftlogstatus"," where  userid=$CurUsId and shift_id=$AddlShist and logstatus=1 and userdate='$Curdate' and counter_index=$counter_index");
				 if($RowEsxt)
				 {
				   $mes=UpdateQry($conn,"parameter.shiftlogstatus","logintime=$Curtime,sys_ip='$Sys_ip'","where userid=$CurUsId and shift_id=$AddlShist and logstatus=1 and userdate='$Curdate' and counter_index=$counter_index" );
				 }
				 else
				 { //staus=1-Active
				  $values1="'$Sys_ip','$Shiftval',$AddlShist,$CurUsId,'$Curdate',$Curtime,1,$counter_index";
				  $mes=InsertQry($conn,"parameter.shiftlogstatus","sys_ip,shift_value,shift_id,userid,userdate,logintime,logstatus,counter_index",$values1);
				 }
			 }
		   }
			}
			else
			{
		   $values="'$Sys_ip','$Shiftval',$CurUsId,'$Curdate',$Curtime";
		   $mes=InsertQry($conn,"parameter.shiftlog","sys_ip,shift_value,userid,userdate,logintime",$values);
		   if($Sys_ip && $CurUsId && $AddlShist)
		   {
		     $RowEsxt1=ChekRowExist($conn,"log_statusid","parameter.shiftlogstatus"," where userid=$CurUsId and  logstatus=1 and userdate='$Curdate' and counter_index=$counter_index");
			 if($RowEsxt1)
			  {
			   $OpenShiftid=getAfield($conn,"shift_id","parameter.shifttime","where shift_id in(select shift_id from parameter.shiftlogstatus where logstatus=1  and userdate='$Curdate'  and counter_index=$counter_index)");
			   $mes1=" $Shiftval Shift is Already Open ";
			   $_SESSION['shift_id_sess']=$OpenShiftid;
			  }
			 else
			 {
			     $_SESSION['shift_id_sess']=$AddlShist;
				 $RowEsxt=ChekRowExist($conn,"log_statusid","parameter.shiftlogstatus"," where  userid=$CurUsId and shift_id=$AddlShist and logstatus=1 and userdate='$Curdate' and counter_index=$counter_index");
				 if($RowEsxt)
				 {
				   $mes=UpdateQry($conn,"parameter.shiftlogstatus","logintime=$Curtime,sys_ip='$Sys_ip'","where userid=$CurUsId and shift_id=$AddlShist and logstatus=1 and userdate='$Curdate' and counter_index=$counter_index" );
				 }
				 else
				 { //staus=1-Active
				  $values1="'$Sys_ip','$Shiftval',$AddlShist,$CurUsId,'$Curdate',$Curtime,1,$counter_index";
				  $mes=InsertQry($conn,"parameter.shiftlogstatus","sys_ip,shift_value,shift_id,userid,userdate,logintime,logstatus,counter_index",$values1);
				 }
			 }
		   }
		   }
		}
	//else
	//$_SESSION['shift_id_sess']=$CurshiftId;
	//print("<meta http-equiv='refresh' content='0;url=home.php'>");	
	}
?>

   

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<link type="text/css" rel="stylesheet" href="../Messaging/messtyle.css">
<style type="text/css">
.fyle { font-size: 12px; font-weight: normal; font-family:Arial, Helvetica, sans-serif;}
.sugfyle { font-size: 12px; font-weight: bold; font-family:Arial, Helvetica, sans-serif; color:#009999;}
.sug { font-size: 11px; font-weight: normal; font-family:Arial, Helvetica, sans-serif; color:#000000;}

.pwdfyle { font-size: 18px; font-weight: bold; font-family:Arial, Helvetica, sans-serif; color:#006633;}
.style24 {
	font-size: large;
	font-weight: bold;
}
.style27 {
	font-size: medium;
	font-style: italic;
}
.style28 {font-size: medium; font-weight: bold; }
.mesHead { font-size: 12px; font-weight: bold; font-family:Arial, Helvetica, sans-serif; color:#660000;}
</style>
<script type="text/javascript">
function GotoPwdChange()
{
 var myWindow = window.open("../Security/changepwd.php", "_blank", "left=400,top=270,width=500, height=220");
}
</script>
</head>
<body  topmargin="0" leftmargin="0" rightmargin="0"  >
<?php
if($_SESSION['office_type']<>3 || $_SESSION['shift_id_sess'])
{
	MasterPageHeader("../");
	
?>
 <br/><br/><br/>
 <br/>
<form method="post" name="frm">
<div align="right" style="width:90%" class="pwdfyle"><a onclick="GotoPwdChange();"  style="cursor:pointer; " ><font class="pwdfyle">Change Password</font></a></div>

<br />

<div align="center"  id="disc_box" style="display:none ">
 <iframe id="container" width="50%" height="450px" scrolling="no" style="background-color:#FFFFFF" src="chatroom.php" ></iframe>
  <p align="center">
  <input type="button" onclick="discussion_close()" value="Close Discussion Room"  title="Click here to Stop Discussion"/></p> 
  <br />
 </div>
  <div align="right" style="width:90%" class="pwdfyle" id="logo_box">
  <img src="../images/home.jpg" width="750px" height="200px" />
  <br/>
  <p align="center">
  <input type="button" onclick="discussion_start()" value="Open Discussion Room"  title="Click here to Start discussion"/></p>  </div>
</form>

<?php
	DesignBy("../");
	}
	else
	{
		 $ShOffId=$_SESSION['office_id'];
		
		 $counterid=getAfield($conn,"counter_index","security.officedetails","where officeid=$ShOffId");
	   $_SESSION['counter_id']=$counterid;
		?>
		<form method="post" name="frm">

		<table width="50%" align="center" border="0">
<tr>
<td width="100%" height="47" valign="top" >Select Shift
<?php

?>
<select name="CboAddlSeat" id="CboAddlSeat" class="combo_small">

    <?php
	    //
    // $CurshiftId=getAfield($conn,"shift_id","parameter.shifttime","where shift_value='$CurShift'"); or shift_id in(select shift_id from parameter.shiftlogstatus where logstatus!=2 and userdate='$Curdate' )
	
	  if($Curtime>=strtotime('00:00:00') && $Curtime<=strtotime('06:00:00'))
	   // || ($present_time<='07:00:00'))
	   {  
		 $SelQ="select shift_start,shift_end,shift_id,shift_value from parameter.shifttime where shift_id in (select shiftid from parameter.counter_shift where counter_index=$counterid 
			 and (shift_id not in(select shift_id from parameter.shiftlogstatus where logstatus=2 and
			  userdate='$prev_date' and counter_index=$counterid  )) order by shift_id)";

	  }
	  else
	   {
	   $logstatus=getAfield($conn,"log_statusid","parameter.shiftlogstatus","where logstatus=1 and userdate='$prev_date' and counter_index=$counterid ");
		if($logstatus)
		{
		 $SelQ="select shift_start,shift_end,shift_id,shift_value from parameter.shifttime where shift_id in (select shiftid from parameter.counter_shift where counter_index=$counterid 
			 and (shift_id not in(select shift_id from parameter.shiftlogstatus where logstatus=2 and
			  userdate='$prev_date' and counter_index=$counterid  )) order by shift_id)";
		}
		else
		{
		$SelQ="select shift_start,shift_end,shift_id,shift_value from parameter.shifttime where shift_id in (select shiftid from parameter.counter_shift where counter_index=$counterid) and (shift_id not in(select shift_id from parameter.shiftlogstatus where logstatus=2 and userdate='$Curdate' and counter_index=$counterid )) order by shift_id";
		}
	  }
	   $ExcQ=pg_query($conn,$SelQ);
	  
	   while($rows=pg_fetch_object($ExcQ))
	   { // $SelQ;
	     $Strat_shift=$rows->shift_start;
		$End_shift=$rows->shift_end;
		$ShiftId=$rows->shift_id;
		
		 $Shift_val=$rows->shift_value;
		 $Shift_start_time=strtotime($Strat_shift);
		 $Shift_End_time=strtotime($End_shift);
		 if($Shift_start_time<=$Curtime && $Shift_End_time>=$Curtime)
		 {  
		   // print "s===".$Shift_val;
		 //  if($ShiftId==$AddlShist)
			print("<option value=\"$ShiftId\" selected=\"selected\">$Shift_val</option>");
		   //else
			//print("<option value=\"$ShiftId\">$Shift_val</option>");
		  
		 }
		 else
		 {
		  print("<option value=\"$ShiftId\">$Shift_val</option>");
		 }
		// $CurShift=getAfield($conn,"shift_value","parameter.shifttime","where shiftstarttime<='$Curtime' and shiftendtime>'$Curtime'");
		 
		 
	   }
	
	
	    //  $Cond="where shift_id in(select shiftid from parameter.counter_shift where counter_index=$counterid) ";
		// LoadCombo($conn,"parameter.shifttime","shift_id","shift_value",$AddlShist,$Cond,"order by shift_id");
	?>
 </select>
<label>
<input type="submit" name="Submit" id="Submit" value="Go" />
</label></td>
</tr>
</table>
	<?php }
	
	
	msgalert($mes1);
?>
</form>
</body>
<script>
function discussion_start()
{
		document.getElementById("disc_box").style.display="";
		document.getElementById("logo_box").style.display="none";
}
function discussion_close()
{
		document.getElementById("disc_box").style.display="none";
		document.getElementById("logo_box").style.display="";
}
</script>
</html>

