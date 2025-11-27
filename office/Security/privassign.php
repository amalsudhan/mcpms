<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
	$conn=dbconnect();	
	
	
	$CurUsName=$_SESSION['kelerpuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	if($CurUsId)$CurUrDist=getAfield($conn,"district","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_DistId']=$CurUrDist;
	if($CurUsId)$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;
	if($CurUsId)$CurUrOfftype=getAfield($conn,"officetypecode","security.officedetails","where officeid=$CurUrOffi");

	$officeId=isset($_POST['cbooffice']) && $_POST['cbooffice']? $_POST['cbooffice'] : 0;
	$SeatId=isset($_POST['cboSeat']) && $_POST['cboSeat'] ? $_POST['cboSeat'] : 0;
	$PrivlgId=isset($_POST['cboPriv']) && $_POST['cboPriv'] ? $_POST['cboPriv'] : 0; //New one 01/06/11 by biji
	$AssignDt=isset($_POST['txtAssignDt']) && $_POST['txtAssignDt'] ? getDateIn_YMD($_POST['txtAssignDt']) : "";
	$userstatus=isset($_POST['chkactive']) && $_POST['chkactive'] ? $_POST['chkactive'] : 0;
	$cdate=date('Y-m-d');
	if(isset($_POST['btnAssign']))
	{
		$ChkExt=ChekRowExist($conn,"prvassignid","security.prvassigntoseat","where  seatid=$SeatId and assigndt='$AssignDt' and officeid=$officeId");
		if($ChkExt) $msg="Already Exists...";
		else 
		{
			$NxtInd=getNextIndex($conn,"prvassignid","security.prvassigntoseat");
			
			$msg=InsertQry($conn,"security.prvassigntoseat","prvassignid,officeid,seatid,assigndt,privilegeid,userstatus","$NxtInd,$officeId,$SeatId,'$AssignDt',$PrivlgId,1");
			if($msg=="Saved Successfully")
			{
			 $Q4="select functionid,moduleid from security.privilagefunctions where privid=$PrivlgId";
			 $E4=pg_query($conn,$Q4);
			 $NumRws=pg_num_rows($E4);
			 if($NumRws)
			 {
			   while($funres=pg_fetch_object($E4))
			   {
			    $PrvFunctionId=$funres->functionid;
				$PrvModuleId=$funres->moduleid;
				$FunInd=getNextIndex($conn,"functnasgnd","security.functionasgnseat");		
			$mes1=InsertQry($conn,"security.functionasgnseat","functnasgnd,seatid,officeid,functionid,moduleid,userid,userdate","$FunInd,$SeatId,$officeId,$PrvFunctionId,$PrvModuleId,$CurUsId,'$cdate'");
			   }
			 }
			}
			
		}
	}
 else if(isset($_POST['btnedit']))
	{
		$AsgnId=isset($_POST['hidAsgnId']) && $_POST['hidAsgnId'] ? $_POST['hidAsgnId'] : 0;
		if(isset($_POST['btnedit'])) 
		{
			$msg=UpdateQry($conn,"security.prvassigntoseat","seatid=$SeatId,assigndt='$AssignDt',officeid=$officeId,privilegeid=$PrivlgId,userstatus=$userstatus","where prvassignid=$AsgnId");//officeid=$officeId and deptid=$DepId and secid=$SecId and 
		}
	}	
	else if(isset($_POST['btncancel']) || isset($_POST['btnclear']))
	{
		$SeatId=0;
		$officeId=0;//parent seat
		$AssignDt="";
		$PrivlgId=0; //New one 01/06/11 by biji
		$userstatus=0;		
		$AsgnId=0;
	}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<title>Law :: Administration - Privilege Assign</title>
<script type="text/javascript" src="../js/snccjsfns.js"></script>
<script src="AdmAjax.js"></script>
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
	else if(document.frm.cboSeat.value==0)
	{
		alert("Please Select Seat");
		document.frm.cboSeat.focus();
		return false;
	}
	else if(document.frm.cboPriv.value==0)
	{
		alert("Please Select Privilege");
		document.frm.cboPriv.focus();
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
<table width="75%" border="0" align="center">
  <tr>
    <td align="center"><table width="100%" class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
      <tr class="headerrow">
        <td colspan="3" align="center"><b>ROLE  ASSIGN TO SEAT </b></td>
      </tr>
      <tr>
        <td width="21%" class="font_style">&nbsp;</td>
        <td width="23%" class="font_style">Office </td>
        <td width="56%"><select name="cbooffice" id="cbooffice" class="combo_large" onchange="submit(this.form);">
          <option value="0"></option>
          <?php
	     LoadCombo($conn,"security.officedetails" ,"officeid" ,"officename",$officeId,"order by officeid");
	?>
        </select></td>
        </tr>
      <tr>
        <td class="font_style" >&nbsp;</td>
        <td class="font_style" align="left">Seat </td>
        <td align="left"><select name="cboSeat" id="cboSeat" class="combo_small" onchange="submit(this.form);">
          <option value="0"></option> 
          <?php
	     
		// $SeatCon="where seatid in(select seatid from parameters.prvassigntoseat where deptid=$DepId and secid=$SecId)"or officeid=0 or officeid is null;
		// LoadCombo($conn,"parameters.seat" ,"seatid" ,"seatname",$SeatId,"where officeid=$officeId ","order by seatid");
		 ?>
		 <?php
    $sql="select  seatid ,seatname,deptid from  security.seat where officeid=$officeId order by seatid";
	//print $sql;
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
	?>
      </select> </td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td><span class="font_style">Role </span></td>
        <td><select name="cboPriv" id="cboPriv" class="combo_small"  onchange="return getusertype();">
          <!--onchange="return onChangeAction('department',this.value)"-->
          <option value="0"></option>
          <?php
	     LoadCombo($conn,"security.userprevilege" ,"usertypeid" ,"usertype",$UsrTypeId,"","order by usertype");
	?>
        </select></td>
        </tr>
      <tr>
        <td>&nbsp;</td>
        <td><span class="font_style">Date</span></td>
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
			<!-- <input name="btndelete" type="submit" id="btndelete" value="Delete" class="btnstyle"/>-->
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

<table width="51%" cellspacing="2" cellpadding="0" align="center" style="border-color:#299FA9" border="0">
  <tr bgcolor="#51BCFD" class="tdth">
    <th width="5%" class="tdth" scope="col">No</th>
    <th width="30%" class="tdth" scope="col">Seat</th>
    <th width="30%" class="tdth" scope="col">Role Name</th>
    <th width="14%" class="tdth" scope="col">Date</th>
	<th width="8%" class="tdth" scope="col">Edit</th>
</tr>

<?php
	$slno=1;
	if($SeatId)
	{
		$SelRslt=pg_query("select * from security.prvassigntoseat where seatid=$SeatId order by prvassignid");
		//print "select * from parameters.prvassigntoseat where secid=$SecId order by userid";
		while($rows=pg_fetch_object($SelRslt))
		{
			$pAssId=$rows->prvassignid;
			$PrvLgId=$rows->privilegeid;
			$prvseatid=$rows->seatid;
			if($prvseatid)  $PrvlSeat=getAfield($conn,"seatname","security.seat","where seatid=$prvseatid");
		    $PrvlgeName=getAfield($conn,"usertype","security.userprevilege","where usertypeid=$PrvLgId");
			$pAssigndt=getDateIn_DMY($rows->assigndt);
			$AstArr="$pAssId,prvassign";
			if($BgColor=='#C0D5DA') $BgColor='#A6B9D0';
			else $BgColor='#C0D5DA';
				
			print("<tr class=\"tdtr\" align=\"center\" bgcolor=\"$BgColor\">");
			print("<td class=\"tdtr\">$slno</td>");
			print("<td class=\"tdtr\">$PrvlSeat</td>");
			print("<td class=\"tdtr\" align=\"left\">&nbsp;$PrvlgeName</td>");
			print("<td class=\"tdtr\" align=\"center\">&nbsp;$pAssigndt</td>");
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
