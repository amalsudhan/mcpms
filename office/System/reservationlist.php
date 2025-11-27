<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
	$conn=dbconnect();	
	
	
	$date=trim($_POST['txtdate']);
	$curdate=date('d/m/Y');
	$dbdte1=getdbdate($date);
	$curdb=getdbdate($curdate);
	$ipsel=trim($_POST['CboModule']);
	
	
	
	$CurUsName=$_SESSION['kelerpuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	if($CurUsId)$CurUrDist=getAfield($conn,"district","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_DistId']=$CurUrDist;
	if($CurUsId)$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;
	if($CurUsId)$CurUrOfftype=getAfield($conn,"officetypecode","security.officedetails","where officeid=$CurUrOffi");

/*    include("../nccfns.php");
	include("prmsfns.php");
*/
	
	
//print "view=============".$permission;
	

//-------------------------------------------------------------------------------------------------------------------------------	
	$roleid=$_SESSION['user_role'];
	$functid=16;
	
	if($functid)
	{
		$sqlpr=pg_query($conn,"select * from security.privilagefunctions where privid=$roleid");
		$flagfunc=0;
		while($rolefn=pg_fetch_array($sqlpr))
		{
			$fnid=$rolefn['functionid'];
			if($fnid==$functid)
			{
				$flagfunc=1;
			}
		}
	
	}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html >
<head>
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<title>Nature Cure Hospital</title>
<script type="text/javascript" src="../js/snccjsfns.js"></script>
<script src="AdmAjax.js"></script>
<script src="usersAjax.js"></script>
<style type="text/css"> 
@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
</style>
<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>



<script language="javascript">

function checkvalidation()
{
	
	 if(document.frm.txtdate.value=="")
	{
		alert("Please Enter Date")
		document.frm.txtdate.focus()
		return false
	}
	
}
function btnclear()
{
		document.getElementById('txtdate').value="";
		window.parent.location.href='reservationlist.php';
}
function goaction(rid,ipflag,labid)
{
	
	window.location.href='payment_labtest.php?regid='+rid+'&ipfla='+ipflag+'&lbid='+labid;
	
}
</script>
</head>

<body>
<form id="frm" name="frm" method="post" action="">
<?php
MasterPageHeader("../");?>
<?php //PlaceBackIcon("secuindex.php","../"); ?>
<br/><br/><br/><br/><br/>
<?php
if($flagfunc)
{
?>
<table  width="80%" class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
  
  <tr class="headerrow">
    <td colspan="6" align="center"><b>RESERVATION LIST</b></td>
  </tr>
 
  <tr>
   <td width="34%">&nbsp;</td>
    <td width="7%"><span class="font_style">Date &nbsp;<span class="mandatry"><font  color="#FF0000">*&nbsp;</font></span></span></td>
    <td width="1%" nowrap="nowrap" class="font_style">:</td>
    <td width="15%"><span class="font_style">
      <input type="text" tabindex="2" name="txtdate" id="txtdate" class="textboxvrysmall" maxlength="10" onblur="checkDate(this);" value="<?php if($date) print ($date); else print ($curdate);?>"/>
    &nbsp;<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal5"/>
	<script type="text/javascript">
	Calendar.setup({
	inputField : "txtdate",
	ifFormat : "%d/%m/%Y",
	button : "cal5"
	}); 
	</script></span></td>
    <td width="4%"><input name="btnlist" type="submit" id="btnlist" value="List"  class="btnstyle"/>	</td>
	<td width="39%"><input name="btncancel" type="reset" id="btncancel" value="Clear"  class="btnstyle" onclick="return btnclear();"/></td>
  </tr>
  <tr>
   <td width="34%">&nbsp;</td>
    <td width="7%">&nbsp;</td>
    <td width="1%" nowrap="nowrap" class="font_style">&nbsp;</td>
    <td width="15%">&nbsp;
      </td>
	  <td width="4%">&nbsp;</td>
	  <td width="39%">&nbsp;</td>
    
  </tr>
 
</table>
<table width="73%" border="0" align="center" cellpadding="0" cellspacing="2" style="border-color:#299FA9">
   <tr  style="background-image:url('../images/tableheadline.jpg');" class="tdth">  
   
    <th width="38"  class="tdth" align="center">Sl No </th>
	<th width="115" class="tdth" align="center">Reservation ID</th>
    <th width="195" class="tdth" align="center">Name</th>
    <th width="70" class="tdth" align="center">Age</th>
    <th width="102" class="tdth" align="center">Gender</th>
	<th width="113" class="tdth" align="center">District</th>
    <th width="146" class="tdth" align="center">Room Wanted Date</th>
	
    
</tr>
  
 <?php
 
  	$SlNo=1;
	//echo $dbdte1;
	if($dbdte1!="--")
	{
		
			
				$qry1="select * from administration.room_reg where reg_date='$dbdte1'";
			
	}
	else
	{
		
			$qry1="select * from administration.room_reg where reg_date='$curdb'";
		
	}
	
	$reslt1=pg_query($conn,$qry1);
	while($rs1=pg_fetch_object($reslt1))
	{
		$regid=$rs1->regid;
		$resrvid=$rs1->reservationid;
		$name=$rs1->name;
		$age=$rs1->age;
		$gndr=$rs1->gender;
		$distr=$rs1->district;
		$rmwntd=$rs1->room_date;
		$rmdte=getdisplaydate($rmwntd);
		$gender=getAfield($conn,"gender","parameter.gender","where genderid=$gndr");
		$distrct=getAfield($conn,"distname","security.district","where distid=$distr");
			
			
			
			
			
			if($color=="#C0D5DA")
			{
				$color="#A6B9D0";
			}
			else
			{
				$color="#C0D5DA";
			}
		
		


?>
 
  <tr bgcolor="<?php echo $color ?>">
    <td class="tdtr" valign="middle" align="center"><?php print("$SlNo");?></td>
    <td width="115" class="tdtr"  valign="middle" align="center"><?php print("$resrvid");?></td>
    <td width="195" class="tdtr" align="left" valign="middle"><?php print("$name");?></td>
	<td  align="center" valign="middle" class="tdtr" ><?php print("$age");?></td>
	<td valign="middle" class="tdtr" align="center" ><?php print("$gender");?></td>
	<td  align="center" valign="middle" class="tdtr" ><?php print("$distrct");?></td>
	<td align="center" valign="middle" class="tdtr" ><?php print("$rmdte");?></td>

 </tr>
  <?php 
	  $SlNo++;
	  
	}
	

 ?>
</table>




</form>
<?php
}
else
{

print("<script>alert('Not Sufficient Previlege!!');</script>");
}
?>
<?php
 msgalert($mes);
  DesignBy("../");
?>
</body>
</html>
