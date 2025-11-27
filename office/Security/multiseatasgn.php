<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");

	$CurUsName=$_SESSION['kelerpuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	if($CurUsId)
	$CurUrDist=getAfield($conn,"district","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_DistId']=$CurUrDist;
	if($CurUsId)
	$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;
/*    include("../nccfns.php");
	include("prmsfns.php");
*/
	$conn=dbconnect();
	$cbooffice=isset($_POST['cbooffice']) && $_POST['cbooffice'] ? $_POST['cbooffice'] : 0;
	$cbooffice_seat=isset($_POST['cbooffice_seat']) && $_POST['cbooffice_seat'] ? $_POST['cbooffice_seat'] : 0;
	$PostUserId=(isset($_REQUEST['CboUser']))? $_REQUEST['CboUser'] : 0;
	$SeatId=isset($_POST['cboSeat']) && $_POST['cboSeat'] ? $_POST['cboSeat'] : 0;
	$Utype=isset($_POST['utype']) && $_POST['utype'] ? $_POST['utype'] : 0;//new one
	$AssignDt=isset($_POST['txtAssignDt']) && $_POST['txtAssignDt'] ? getDateIn_YMD($_POST['txtAssignDt']) : "";
	$userstatus=isset($_POST['chkactive']) && $_POST['chkactive'] ? $_POST['chkactive'] : 0;
	if(isset($_POST['btnAssign']))
	{
		$ChkExt=ChekRowExist($conn,"asignid","security.seatassign","where seatid=$SeatId and userstatus=1 and userid=$PostUserId");
		if($ChkExt) $msg="Already Exists...";
		else 
		{
			$NxtInd=getNextIndex($conn,"asignid","security.seatassign");
			
			$msg=InsertQry($conn,"security.seatassign","asignid,seatid,officeid,userid,assigndt,office_seatid","$NxtInd,$SeatId,$cbooffice,$PostUserId,'$AssignDt',$cbooffice_seat");
		}
	}
 else if(isset($_POST['btnedit']) || isset($_POST['btndelete']))
	{
		$AsgnId=isset($_POST['hidAsgnId']) && $_POST['hidAsgnId'] ? $_POST['hidAsgnId'] : 0;
		if(isset($_POST['btnedit'])) 
		{
			$msg=UpdateQry($conn,"security.seatassign","officeid=$cbooffice,seatid=$SeatId,assigndt='$AssignDt',userstatus=$userstatus,office_seatid=$cbooffice_seat","where asignid=$AsgnId");//officeid=$officeId and deptid=$DepId and secid=$SecId and 
		}
		else if(isset($_POST['btndelete'])) 
		{
		 			$msg_del=UpdateQry($conn,"security.seatassign","delflag=1","where asignid=$AsgnId");//officeid=$officeId and deptid=$DepId and secid=$SecId and 
					if($msg_del=="Updated Successfully") $msg="Deleted Successfully";
                  
		}
	}	
	else if(isset($_POST['btncancel']) || isset($_POST['btnclear']))
	{
		$PostUserId=0;
		$SeatId=0;
		$cbooffice=0;
		$AssignDt="";
		$userstatus=0;		
		$AsgnId=0;
	}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<!--<link type="text/css" rel="stylesheet" href="prmsstyle.css">
--><link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<title>KELERP :: Administration -Seat Assign</title>
<script type="text/javascript" src="../js/snccjsfns.js"></script>
<script type="text/javascript" src="AdmAjax.js"></script>
<style type="text/css"> 
@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
</style>
<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>

<script type="text/javascript">
function check()
{
    if(document.frm.cbooffice.value==0)
	{
		alert("Please Select an Office");
		document.frm.cbooffice.focus();
		return false;
	}
	else if(document.frm.CboUser.value==0)
	{
		alert("Please Select User");
		document.frm.CboUser.focus();
		return false;
	}
	else if(document.frm.cboSeat.value==0)
	{
		alert("Please Select Seat");
		document.frm.cboSeat.focus();
		return false;
	}
	
	else if(!document.frm.txtAssignDt.value)
	{
		alert("Please Enter the Date");
		document.frm.txtAssignDt.focus();
		return false;
	}
	else return true;
}
</script>
</head>

<body>
<form id="frm" name="frm" method="post" action="">
<?php
MasterPageHeader("../");
?>
<?php //PlaceBackIcon("secuindex.php","../"); ?>
<br/><br/><br/><br/><br/>
<table width="55%" border="0" align="center">
  <tr>
    <td align="center"><table width="100%" class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
      <tr class="headerrow">
        <td colspan="3" align="center"><b> SEAT  ASSIGN</b></td>
      </tr>
      <tr>
        <td class="font_style" >&nbsp;</td>
        <td align="left" class="font_style">Office name of the user <span class="mandatory"><font color="#FF0000">*</font></span></td>
        <td align="left"><select name="cbooffice" id="cbooffice" class="combo_small" onchange="submit(this.form);">
          <option value="0">Select Office</option>
          <?php
	     LoadCombo($conn,"security.officedetails" ,"officeid" ,"officename",$cbooffice,"order by officeid");
		// LoadOfficeCombo($conn,$cbooffice,"");

	?>
        </select></td>
      </tr>
      
      <tr>
        <td width="17%" class="font_style" >&nbsp;</td>
        <td width="27%" align="left" class="font_style">User&nbsp; <span class="mandatory"><font color="#FF0000">*</font></span></td>
        <td width="56%" align="left"><select name="CboUser" id="CboUser" class="combo_small"  onchange="submit(this.form);">
          <option value="0">Select User</option>
    <?php

		 LoadCombo($conn,"security.userdetails","userid","loginname",$PostUserId," where offid=$cbooffice","order by loginname asc");
	
	?>
        </select></td>
      </tr>
      <tr>
        <td class="font_style" >&nbsp;</td>
        <td class="font_style" align="left"> Office&nbsp;name of the seat <span class="mandatory"><font color="#FF0000">*</font></span></td>
        <td align="left"><select name="cbooffice_seat" id="cbooffice_seat" class="combo_small" onchange="submit(this.form);">
          <option value="0">Select Office</option>
          <?php
	     LoadCombo($conn,"security.officedetails" ,"officeid" ,"officename",$cbooffice_seat,"order by officeid");
		// LoadOfficeCombo($conn,$cbooffice,"");

	?>
        </select></td>
      </tr>
      <tr>
        <td class="font_style" >&nbsp;</td>
        <td class="font_style" align="left">Seat &nbsp; <span class="mandatory"><font color="#FF0000">*</font></span></td>
        <td align="left"><select name="cboSeat" id="cboSeat" class="combo_small" >
          <option value="0">Select Seat</option>
          <?php
	     $sql="select  seatid ,seatname,deptid from  security.seat where officeid=$cbooffice_seat order by seatname asc";
	print $sql;
	$sql1=pg_query($sql);
	while($row=pg_fetch_array($sql1))
	{
	    $Seldeptid=$row['deptid'];
		$SelSeat=$row['seatname'];
		if($Seldeptid) 	$pDeptName=getAfield($conn,"deptname","security.department","where deptid=$Seldeptid");
        else $pDeptName="";
		$DeptNaSeat=$pDeptName." / ".$SelSeat;
		if($row["seatid"]==$SeatId)
			print("<option value=\"$row[seatid]\" selected=\"selected\">$DeptNaSeat</option>");
		else
			print("<option value=\"$row[seatid]\">$DeptNaSeat</option>");
	}
		 //$SeatCon="where seatid in (select seatid from security.userdetails where userid=$PostUserId)";
		// LoadCombo($conn,"security.seat" ,"seatid" ,"seatname",$SeatId," where officeid=$cbooffice ","order by seatid");
		 //or officeid=0 or officeid is null
	?>
        </select></td>
      </tr>
      
      <tr>
        <td>&nbsp;</td>
        <td><span class="font_style">From Date&nbsp; <span class="mandatory"><font color="#FF0000">*</font></span></span></td>
        <td><input type="text" name="txtAssignDt" id="txtAssignDt" onkeypress="return onlydate(event)" onchange="return checkDate(this);"class="textboxvrysmall" maxlength="10"/>
		 &nbsp;<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal5"/>
	<script type="text/javascript">
	Calendar.setup({
	inputField : "txtAssignDt",
	ifFormat : "%d/%m/%Y",
	button : "cal5"
	}); 
	</script></td>
      </tr>
      <tr>
        <td></td>
        <td align="left"><span class="font_style">Active</span></td>
        <td align="left"><span class="font_style">
          <input type="checkbox" name="chkactive" id="chkactive" value="1" <?php if($userstatus==1) print(" checked=\"checked\"");?>/>
        </span></td>
      </tr>
      <tr>
        <td></td>
        <td colspan="2" align="center"><div id="editdel">
		<?php if($AsgnId){ ?>
			 <input name="btnedit" type="submit" id="btnedit" value="Edit" class="btnstyle"/>
			 <input name="btndelete" type="submit" id="btndelete" value="Delete" class="btnstyle"/>
			  <input name="btncancel" type="submit" id="btncancel" value="Clear" class="btnstyle" onclick="return btnclear();"/>
		<?php } 
		else {?>
			   <input name="btnAssign" type="submit" id="btnAssign" value="Assign" class="btnstyle" onclick="return check();"/>
			  <input name="btncancel" type="submit" id="btncancel" value="Clear" class="btnstyle" onclick="return btnclear();"/>
		<?php }?>
			  	  
		</div><input type="hidden" name="hidAsgnId" id="hidAsgnId" <?php print("value=\"$AsgnId\"");?>/></td>
        </tr>
    </table></td>
  </tr>
</table><br/>

<table width="50%" cellspacing="2" cellpadding="0" align="center" style="border-color:#299FA9" border="0">
  <tr bgcolor="#51BCFD" class="tdth">
    <th width="9%" class="tdth" scope="col">No</th>
    <th width="29%" class="tdth" scope="col">User</th>
    <th width="29%" class="tdth" scope="col">Seat Name</th>
    <th width="28%" class="tdth" scope="col">Office</th>
    <th width="17%" class="tdth" scope="col">Date</th>
	<th width="17%" class="tdth" scope="col">Edit</th>
</tr>

<?php
	$slno=1;
	if($PostUserId)
	{
		$SelRslt=pg_query("select * from security.seatassign where userid=$PostUserId  and delflag=0 order by userid");
		//print "select * from security.seatassign where userid=$PostUserId  and delflag=0 order by userid";
		while($rows=pg_fetch_object($SelRslt))
		{
			$pAssId=$rows->asignid;
			$pSeatid=$rows->seatid;
			$pOffid=$rows->officeid;
			$pUserId=$rows->userid;
			if($pUserId)
			{
			 $pUser=ucfirst(strtolower(getAfield($conn,"loginname","security.userdetails","where userid=$pUserId and userstatus=1")));
			}
			if($pSeatid)
			  $pSeatName=ucfirst(strtolower(getAfield($conn,"seatname","security.seat","where seatid=$pSeatid")));
			if($pOffid)	
			  $pOff=ucfirst(strtolower(getAfield($conn,"officename","security.officedetails","where officeid=$pOffid")));
			
			$pAssigndt=getDateIn_DMY($rows->assigndt);
			$AstArr="$pAssId,seatassign";
			if($BgColor=='#C0D5DA') $BgColor='#A6B9D0';
			else $BgColor='#C0D5DA';
				
			print("<tr class=\"tdtr\" align=\"center\" bgcolor=\"$BgColor\">");
			print("<td class=\"tdtr\">$slno</td>");
			print("<td class=\"tdtr\">$pUser</td>");
			print("<td class=\"tdtr\" align=\"left\">&nbsp;$pSeatName</td>");
			print("<td class=\"tdtr\" align=\"left\">&nbsp;$pOff</td>");
			print("<td class=\"tdtr\" align=\"left\">&nbsp;$pAssigndt</td>");
			print("<td class=\"tdtr\" align=\"center\"><img src=\"../images/bedit.png\" border=\"0\" onClick=\"return DisplayDet('$AstArr');\"></td>");
			print("</tr>");
			$slno++;
	   }
	}
?>
</table>
<?php
	//fnPrmsPageClose();
?>
</form>
</body>
</html>
<?php
 if($msg) msgalert($msg);
?>
