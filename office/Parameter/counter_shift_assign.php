	<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
	include("../Parameter/mcpmsajax.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$dbcurdate=date('Y-m-d');
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role'];
	$functid=2;
	//$flagfunc=1;
	/*if($functid)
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
	
	}*/
	
	
	$CurUsName=$_SESSION['kelerpuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
//	print "userid========".$CurUsId;
	$CurUrOffType=getAfield($conn,"officetypecode","security.officedetails","where userid=$CurUsId");
	//print "offf=====".$CurUrOffType;
	//print "offtype===".$CurUrOffType;
	$CurUrDist=getAfield($conn,"district","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_DistId']=$CurUrDist;
	$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;

	if(isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$_SESSION['mybalrows'];
  
	$gloSortBy=isset($_REQUEST['SortBy']) && $_REQUEST['SortBy'] ? $_REQUEST['SortBy'] : "";
	$gloOrd=isset($_REQUEST['ord']) && $_REQUEST['ord'] ? $_REQUEST['ord'] : "";
	
	if($gloSortBy && $gloOrd)
	{
		unset($_SESSION['SOffset']);
		unset($_SESSION['BalRows']);
		unset($_SESSION['STotRows']);
		unset($_SESSION['mysec']);
		unset($_SESSION['mybalrows']);
	}
	$FirstVal=isset($_REQUEST['txtEntVal']) && $_REQUEST['txtEntVal'] ? $_REQUEST['txtEntVal'] : 0;//For Pagination
	$GgloSel=isset($_REQUEST['gloSel']) && $_REQUEST['gloSel'] ? $_REQUEST['gloSel'] : "";//For Pagination
	$Lmt=20;//For Pagination

	if($gloSortBy && $gloOrd) 
	{
		$_SESSION['OffDet_OrderBy']=$gloSortBy;
		$_SESSION['OffDet_Ord']=$gloOrd;
		if($gloSortBy==$_SESSION['OffDet_preOrdBy'])
		{
			if($_SESSION['OffDet_preOrd']=="asc") $_SESSION['OffDet_Ord']="desc";
			else $_SESSION['OffDet_Ord']="asc";
		}
	}
$counterindex=isset($_REQUEST['cmb_counter']) && $_REQUEST['cmb_counter'] ? pg_escape_string(trim( $_REQUEST['cmb_counter'] )): "";
$shiftid=isset($_REQUEST['cmb_shift']) && $_REQUEST['cmb_shift'] ? pg_escape_string(trim( $_REQUEST['cmb_shift'] )): "";
$active=1;
 //   $encripted_menuidies=$_REQUEST['pstr'];
 if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_cshift'];
	$_SESSION['pster_cshift']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	//$flagfunc=1;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
	//$savefunc=1;
    $editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	//$editfunc=1;
	$deletefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);
	//$deletefunc=1;

	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;


	if($_POST['btnsave']=="Add New")
	{
		$begtrans="BEGIN";
		$exctrans=pg_query($conn,$begtrans);
		$QryExsit=ChekRowExist($conn,"assignid","parameter.counter_shift","where counter_index='$counterindex' and shiftid=$shiftid ");
		if($QryExsit)
		{
			$mes=" Details Already Exist ...";
		}
		else if($counterindex && $shiftid)
		{
			$res=InsertQry($conn,"parameter.counter_shift","counter_index,shiftid,status,userid","'$counterindex','$shiftid',$active,$CurUsId");
			$activityflag=2;
			$activity_table_name='parameter.counter_shift';
			$activity_table_index1=getmaximumvalue('assignid',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($res==true && $activityqry==1)
			{
			pg_query($conn,"COMMIT");
			//$mes="Saved Successfully";
			print("<script>alert('Saved Successfully'); window.parent.location.href='counter_shift_assign.php';</script>");
			}
			else
			$mes="Opeartion Failed!!!!!!";
		}
	
	}
	else  
	if($_POST['btnsave']=="Update")
	{
		$begtrans="BEGIN";
		$exctrans=pg_query($conn,$begtrans);
		$dayId=isset($_REQUEST['txt_id']) && $_REQUEST['txt_id'] ? $_REQUEST['txt_id'] : 0;
		$QryExsit=ChekRowExist($conn,"assignid","parameter.counter_shift","where counter_index='$counterindex' and shiftid=$shiftid ");
		if($QryExsit)
		{
			$mes=" Details Already Exist ...";
		}
		else if($counterindex && $shiftid)
		{
		$mes=UpdateQry($conn,"parameter.counter_shift","shiftid='$shiftid',update_user=$CurUsId,update_date='$dbcurdate'","where assignid=$dayId");
		$activityflag=2;
			$activity_table_name='parameter.counter_shift';
			$activity_table_index1=getmaximumvalue('assignid',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($res==true && $activityqry==1)
			{
			pg_query($conn,"COMMIT");
			//$mes="Updated Successfully";
			print("<script>alert('Updated Successfully'); window.parent.location.href='counter_shift_assign.php';</script>");
			}
		else
		$mes="Opeartion Failed!!!!!!";
		}
	}
	
	
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link type="text/css" rel="stylesheet" href="prmsstyle.css">
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<title><?php echo $_SESSION['projname']; ?></title>
<script type="text/javascript" src="../js/snccjsfns.js"></script>
<script src="AdmAjax.js"></script>
<script type="text/javascript">
function check()
{
	if(document.frm.cmb_counter.value==0)
	{
		alert('Please Select Counter');
		document.frm.cmb_counter.focus();
		return false;
	}
	
	else if(document.frm.cmb_shift.value==0)
	{
		alert('Please Select Shift');
		document.frm.txtip.focus();
		return false;
	}
	else return true;
}
function btnclear()
{
		document.getElementById('cmb_counter').value=0;
		document.getElementById('cmb_shift').value=0;
		document.getElementById('hidPrmId').value="";
		
		return true;
}
</script>
<style type="text/css">
<!--
.style3 {color: #333300;
		font-size:12px;
        }
.style4 {
	font-size: 14px;
	font-family: Arial, Helvetica, sans-serif;
}
.style10 {
	color: #990000;
	font-weight: bold;
}
-->
</style>

</head>

<body>

<form id="frm" name="frm" method="post" action="">
<?php
MasterPageHeader("../");
?>
<?php //if($CurUrOffType==1)//admin
//{?>
<br/><br/><br/><br/><br/>
<?php
if($flagfunc)
{
?>
<input type="hidden" name="txt_id" id="txt_id" value="">
<table  width="75%" class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
  <tr class="headerrow">
    <td colspan="5" align="center"><b>Counter Shift Assign</b></td>
  </tr>
  <tr>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td>&nbsp;</td>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td width="182" class="font_style" nowrap="nowrap">&nbsp;</td>
    <td width="140" class="font_style" nowrap="nowrap">Counter<font  color="#FF0000">*</font></td>
    <td width="195"><select name="cmb_counter"  class="combo_small"  id="cmb_counter"  onchange="submit(this);">
      <option value="0">Select</option>
      <?php LoadCombo($conn,"parameter.counter_m" ,"counter_index" ,"counter_name",$counterindex," where status='C' order by  status,counter_name  asc ");?>
    </select></td>
    <td width="15" class="font_style" nowrap="nowrap">&nbsp;</td>
    <td width="165">&nbsp;</td>
  </tr>
<!--Only for counter-->
   
  <tr>
    <td height="30" nowrap="nowrap" class="font_style">&nbsp;</td>
    <td class="font_style" nowrap="nowrap">Shift <font  color="#FF0000">*</font></td>
    <td><select name="cmb_shift"  class="combo_small"  id="cmb_shift"  >
      <option value="0">Select</option>
      <?php LoadCombo($conn,"parameter.shifttime" ,"shift_id" ,"shift_value",$shiftid," order by  shift_id asc ");?>
    </select></td>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
 
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td> <input name="btnsave" type="submit" id="btnsave" value="Add New"  <?php if($savefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onclick="return check();"/>
      <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle" onclick="return btnclear()"/>
     <td colspan="2">
      </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td height="25">&nbsp;</td>
    <td>&nbsp;</td>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>
<br />
<br />
  
 <?php
		$Qry="select * from parameter.counter_shift ";
		
$Qry.=" order by counter_index,shiftid desc ";
		$TotalRows=pg_num_rows(pg_query($conn,$Qry));
		$_SESSION['STotRows']=$TotalRows;
		
		if(!isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$TotalRows;
		
		setOffSetAndBalanceRows4Off($GgloSel,$FirstVal,$Lmt,$Lmt,$TotalRows);
		
		//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		/*if($_SESSION['OffDet_OrderBy'] && $_SESSION['OffDet_Ord']) 
		{
			$Qry.=" order by ".$_SESSION['OffDet_OrderBy']." ".$_SESSION['OffDet_Ord']." ";
		}
		else
		{
			$Qry.=" order by distcode,officetypecode ";
		}*/
		
		if($_SESSION['OffDet_OrderBy']) $_SESSION['OffDet_preOrdBy']=$_SESSION['OffDet_OrderBy'];
		if($_SESSION['OffDet_Ord']) $_SESSION['OffDet_preOrd']=$_SESSION['OffDet_Ord'];
		//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		
		
		$Qry=$Qry." offset ".$_SESSION['SOffset']." limit $Lmt";	
		$SQR=pg_query($conn,$Qry);
		//msgprint($Qry);
		$FColor="#FFFFFF";
		$SlNo=$_SESSION['SOffset']+1;
	if($TotalRows) {		
?>
	<table width="80%" border="0" align="center" cellpadding="0" cellspacing="2" style="border-color:#299FA9">
		<tr>
			<th colspan="6" bgcolor="#004080" align="left">
			<?php
				displayRptButtons4Off($_SESSION['SOffset'],$TotalRows,$_SESSION['BalRows'],$_SESSION['STotRows'],"counter_shift_assign.php",$FColor,$Lmt,$offtype);
			?>
			</th>
		</tr>
	  <tr style="background-image:url('../images/tableheadline.jpg');" class="tdth">
		<th width="49"  class="tdth"><div align="center">Sl No</div></th>
		<th width="133" class="tdth" align="center">Counter </th>
		<th width="152" class="tdth" align="center">Shift </th>
		<th width="107" class="tdth" align="center">Status</th>
		<th width="52" class="tdth"><div align="center">Edit</div></th>
	</tr>
<?php
	while($rs=pg_fetch_object($SQR))
	{
		$id=$rs->assignid;
		$counter_index=$rs->counter_index;
		$counter=getAfield($conn,"counter_name","parameter.counter_m","where counter_index=$counter_index");
		$shiftid=$rs->shiftid;
		$shift=getAfield($conn,"shift_value","parameter.shifttime","where shift_id=$shiftid");
		$stat=$rs->status;
		if($stat==1) $statdesc='Active';
		else $statdesc='Inactive';
		
		/*$DisName=getAfield($conn,"distname","security.district","where distid=$DisId");$PhNo=$rs->phone;*/
		$passstr="$id,counter_shift_assign";
		
		if($BgColor=='#C0D5DA') $BgColor='#A6B9D0';
		else $BgColor='#C0D5DA';
 ?>
 
  <tr <?php print("bgcolor=\"$BgColor\"");?>>
    <td class="tdtr" valign="middle"><div align="center"><?php print("$SlNo");?></div></td>
    <td width="133" class="tdtr" align="left" valign="middle"><?php print("$counter");?>&nbsp;</td>
    <td width="152" class="tdtr" align="left" valign="middle"><?php print("$shift");?>&nbsp;</td>
    <td align="left" class="tdtr" valign="middle">&nbsp;<?php print("$statdesc");?></td>
    <td valign="middle" class="tdtr" align="center"><img src="../images/bedit.png" <?php print(" onclick=\"ajaxpagemcpms('$passstr')\"");?>/></td>
  </tr>
  <?php 
	  $SlNo++;
  }?>
</table>
<br/>
<?php
}
	//fnPrmsPageClose();
?>
<?php
//}
//else msgalert("Permission Denied");?>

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
  

	function setOffSetAndBalanceRows4Off($GgloSel,$FirstCase,$Lmt,$RecLmt,$TotalRows)
	{
		if($GgloSel=="pre")
		{	
			$_SESSION['SOffset']-=$Lmt;
			$_SESSION['BalRows']+=$Lmt;
			
			if($_SESSION['SOffset']<0)
			{
				$_SESSION['SOffset']=0;
				$_SESSION['BalRows']=$_SESSION['STotRows'];
			}
		}
		else if($GgloSel=="next")
		{	
			$cuoffset=$_SESSION['SOffset']+1;
			
			if($cuoffset==$FirstCase)
			{	
				if(isset($_SESSION['BalRows']) && $_SESSION['BalRows'])
				{	
					if($_SESSION['BalRows']>$Lmt)
					{		
						$_SESSION['SOffset']+=$Lmt;
						$_SESSION['BalRows']-=$Lmt;
					}
					else
					{
						$_SESSION['SOffset']+=$_SESSION['BalRows'];
						$_SESSION['BalRows']=0;
					}
				}
				//else msgprint("IN 1st ELSE");
			}
			else
			{
				if($FirstCase)  
				{
					if($FirstCase<=$Lmt)
					{
						$_SESSION['SOffset']=0;
						$_SESSION['BalRows']=$_SESSION['STotRows'];
					}
					else
					{
						$_SESSION['SOffset']=$FirstCase-1;
						$_SESSION['BalRows']=$_SESSION['STotRows']-$_SESSION['SOffset'];
					}
				}
				//else msgprint("IN 2nd ELSE");
			}
		}
		else if($GgloSel=="first")
		{
			$_SESSION['SOffset']=0;
			$_SESSION['BalRows']=$_SESSION['STotRows'];
		}
		else if($GgloSel=="last")
		{
			if($TotalRows>$Lmt)
				$_SESSION['SOffset']=$TotalRows-$Lmt;
			else $_SESSION['SOffset']=0;
			$_SESSION['BalRows']=0;
		}
		else $_SESSION['SOffset']=0;
		
		$_SESSION['mysec']=$_SESSION['SOffset'];
		$_SESSION['mybalrows']=$_SESSION['BalRows'];
	}
	
	function displayRptButtons4Off($secOffset,$TotalRows,$secBalRows,$secTotRows,$spage,$FColor,$Lmt,$OffType)
	{
		if($TotalRows)
		{
			$blnctotal=$secOffset+$secBalRows;
			$sval="next";
			$fromnum=$secOffset+1;
			$tonum=$fromnum+$Lmt-1;
			if($tonum>$TotalRows) $tonum=$TotalRows;
			print("<table border='0' width='100%' cellpadding='0' cellspacing='0'>");
			print("<tr>");
			print("<td align='left' width='10%' valign='middle' height='30' nowrap>&nbsp;&nbsp;");
			print("<a href=\"$spage?gloSel=first&cbooffcat=$OffType\" title='First'>");
			print("<font color='$FColor'>");
			print("<img src='../images/first.gif' border='0'title='First'/>");
			print("</font></a>&nbsp;&nbsp;");
			if($secBalRows==$secTotRows)
			{
				print("<font color='$FColor'>");
				print("<img src='../images/previous.gif' border='0' title='Previous'/>");
				print("</font>&nbsp;&nbsp;");
			}
			else
			{
				print("<a href=\"$spage?gloSel=pre&cbooffcat=$OffType\">");
				print("<font color='$FColor'>");
				print("<img src='../images/previous.gif' border='0' title='Previous'/>");
				print("</font></a>&nbsp;&nbsp;");
			}
			print("</td>");
			print("<td align='left' width='20%' valign='middle' nowrap nowrap>");
			print("<input type='text' name='txtEntVal' id='txtEntVal' class='smalltxt' ");
			print(" onKeyPress='return Numeric(event)' maxlength='10' ");
			print("value='$fromnum'/>&nbsp;");
			print("<font color='$FColor'>&nbsp;to <strong>$tonum</strong>");
			print(" of <strong>&nbsp;$TotalRows</strong> &nbsp;&nbsp;</font>");
			print("<input type=\"hidden\" name=\"hidTotDisp\" id=\"hidTotDisp\" value=\"$tonum\"/></td>");
			print("<td align='left' width='70%' valign='middle' nowrap>");
			print("<font color='$FColor'>");
			print("<img src='../images/next.gif' border='0' class='btncur' title='Next' ");
			
			print("onClick=\"sbtForm('$spage','$sval',$TotalRows)\"");
			
			print("/>");
			print("</font>");
			print("&nbsp;&nbsp;<a href=\"$spage?gloSel=last&cbooffcat=$OffType\">");//,
			print("<font color='$FColor'>");
			print("<img src='../images/last.gif' border='0' title='Last'/>");
			print("</font></a>");
			print("</td>");
			
			print("</tr>");
			print("</table>");
		} else print("&nbsp;");
	}
	
?>
</body>
</html>

