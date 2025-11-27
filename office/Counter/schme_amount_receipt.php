<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
	include("../Parameter/mcpmsajax.js");
	include("../Counter/counter_sales_ajax.js");

	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	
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
	
	$CurUsId=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	//echo $CurUsId;
	$roleid=$_SESSION['user_role']; 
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
$days=isset($_REQUEST['txtdays']) && $_REQUEST['txtdays'] ? pg_escape_string(trim( $_REQUEST['txtdays'] )): "";
$effect_date=isset($_REQUEST['dated']) && $_REQUEST['dated'] ? pg_escape_string(trim( $_REQUEST['dated'] )): "";
$db_effect=getdbdate($effect_date);
$active=isset($_REQUEST['chk_active']) && $_REQUEST['chk_active'] ? trim( $_REQUEST['chk_active'] ): 0;
if(!$active)
$active=0;

	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_sales'];
	$_SESSION['pster_sales']=$encripted_menuidies;
    $flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
    $editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	$deletefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);


	if($_POST['btnsave']=="Add New")
	{
		 $begtrans="BEGIN";
		$exctrans=pg_query($conn,$begtrans);
		$QryExsit=ChekRowExist($conn,"id","parameter.sales_days","where effectfrom='$db_effect' ");
		if($QryExsit)
		{
			$mes=" Details Already Exist in This Date...";
		}
		else if($days && $effect_date)
		{
			$res=InsertQry($conn,"parameter.sales_days","days,effectfrom,status","'$days','$db_effect',$active");
			$activityflag=2;
			$activity_table_name='parameter.sales_days';
			$activity_table_index1=getmaximumvalue('id',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($res==true && $activityqry==1)
			{
			pg_query($conn,"COMMIT");
			//$mes="Saved Successfully";
			print("<script>alert('Saved Successfully'); window.parent.location.href='sales_days.php';</script>");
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
		$mes=UpdateQry($conn,"parameter.sales_days","days='$days',effectfrom='$db_effect',status='$active' ","where id=$dayId");
		$activityflag=3;
			$activity_table_name='parameter.sales_days';
			$activity_table_index1=getmaximumvalue('id',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		if($mes==true && $activityqry==1)
			{
			pg_query($conn,"COMMIT");
			//$mes="Updated Successfully";
			print("<script>alert('Updated Successfully'); window.parent.location.href='sales_days.php';</script>");
			}
		else
		$mes="Opeartion Failed!!!!!!";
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
	if(document.frm.cbooffcat.value==0)
	{
		alert('Please Select an Office Category');
		document.frm.cbooffcat.focus();
		return false;
	}
	else if(document.frm.cbooffcat.value==3 && document.frm.txtoffname.value==0)
	{
		alert('Please Select Counter');
		document.frm.txtoffname.focus();
		return false;
	}
	else if(document.frm.txtip.value=='')
	{
		alert('Please Enter IP Address');
		document.frm.txtip.focus();
		return false;
	}
	else return true;
}
function btnclear()
{
		document.getElementById('cbooffcat').value=0;
		document.getElementById('txtip').value='';
		document.getElementById('hidPrmId').value="";
		
		return true;
}
function checktype(typeval)
					{
					if(typeval=='P')
					{
					document.getElementById('sel_scheme').disabled=true;
					document.getElementById('sel_scheme').value=0;
					document.getElementById('txt_card_num').disabled=true;
					//document.getElementById('hidden_div').style.display = "block";
					document.getElementById('order_det_box').style.display = "block";
					document.getElementById('txt_ip_num').focus();
					}
					else
					{
					document.getElementById('sel_scheme').disabled=false;
					document.getElementById('txt_card_num').disabled=false;
					document.getElementById('hidden_div').style.display = "none";
					document.getElementById('order_det_box').style.display = "none";
					document.getElementById('sel_scheme').focus();
					}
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
    <td colspan="5" align="center"><b>SCHEME AMOUNT RECEIPT </b></td>
  </tr>
  <tr>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td>&nbsp;</td>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td class="font_style" nowrap="nowrap">Scheme Type </td>
    <td><select name="sel_type" id="sel_type" onChange="checktype(this.value),load_expense_dtls(this.value,<?php echo $counter_index;?>);" >
                          <option value="L" selected>Local Purchase</option>
                      </select></td>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td class="font_style" nowrap="nowrap">Scheme</td>
    <td><select name="sel_scheme" id="sel_scheme" onChange="load_scheme_billno(this.value),dispscheme(this.value);">
					  <option value="0" selected>--Select--</option>
					<?php
					
						LoadCombo($conn,"parameter.lp_customer_m","customer_index","cname","","","where customer_index is not null order by order_no"); 
					
					?>
					</select></td>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td width="182" class="font_style" nowrap="nowrap">&nbsp;</td>
    <td width="140" class="font_style" nowrap="nowrap">Effect From <font  color="#FF0000">*</font></td>
    <td width="195"><input type="text" name="dated" id="dated" value="<?php echo $curnt_date; ?>" class="textboxvrysmall" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
                <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                <script type="text/javascript">
				Calendar.setup({
				inputField : "dated",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			  </script></td>
    <td width="15" class="font_style" nowrap="nowrap">&nbsp;</td>
    <td width="165">&nbsp;</td>
  </tr>
<!--Only for counter-->
   
  <tr>
    <td height="30" nowrap="nowrap" class="font_style">&nbsp;</td>
    <td class="font_style" nowrap="nowrap">Amount<font  color="#FF0000">*</font></td>
    <td><input type="text" name="txtdays" id="txtdays" maxlength="15" class="txtbox"/>
    </td>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td class="font_style" nowrap="nowrap">Remarks</td>
    <td><textarea name="txtdays" id="txtdays" maxlength="15" class="txtbox"/></textarea></td>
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
		$Qry="select * from parameter.sales_days ";
		
$Qry.=" order by id desc ";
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
				displayRptButtons4Off($_SESSION['SOffset'],$TotalRows,$_SESSION['BalRows'],$_SESSION['STotRows'],"sales_days.php",$FColor,$Lmt,$offtype);
			?>
			</th>
		</tr>
	  <tr style="background-image:url('../images/tableheadline.jpg');" class="tdth">
		<th width="49"  class="tdth"><div align="center">Sl No</div></th>
		<th width="133" class="tdth" align="center">Scheme </th>
		<th width="152" class="tdth" align="center">Effect From </th>
		<th width="107" class="tdth" align="center">Amount</th>
		
		<th width="52" class="tdth"><div align="center">Edit</div></th>
	</tr>
<?php
	while($rs=pg_fetch_object($SQR))
	{
		$id=$rs->id;
		$days=$rs->days;
		$effectfrom=$rs->effectfrom;
		$efct_dis=getdisplaydate($effectfrom);
		$stat=$rs->status;
		if($stat==1) $statdesc='Active';
		else $statdesc='Inactive';
		
		/*$DisName=getAfield($conn,"distname","security.district","where distid=$DisId");$PhNo=$rs->phone;*/
		$passstr="$id,sales_day";
		
		if($BgColor=='#C0D5DA') $BgColor='#A6B9D0';
		else $BgColor='#C0D5DA';
 ?>
 
  <tr <?php print("bgcolor=\"$BgColor\"");?>>
    <td class="tdtr" valign="middle"><div align="center"><?php print("$SlNo");?></div></td>
    <td width="133" class="tdtr" align="left" valign="middle"><?php print("$days");?>&nbsp;</td>
    <td width="152" class="tdtr" align="left" valign="middle"><?php print("$efct_dis");?>&nbsp;</td>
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

