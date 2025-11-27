<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
	$conn=dbconnect();
	
	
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
	$Lmt=100;//For Pagination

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

 	$offtype=isset($_REQUEST['cbooffcat']) && $_REQUEST['cbooffcat'] ? $_REQUEST['cbooffcat'] : 0;
	if($offtype==3)
	$offname=isset($_REQUEST['txtoffname']) && $_REQUEST['txtoffname'] ? $_REQUEST['txtoffname'] : 0;
	else
	$offname=0;
	$ipaddress=isset($_REQUEST['txtip']) && $_REQUEST['txtip'] ? pg_escape_string(trim( $_REQUEST['txtip'] )): "";
	
	$cDate=date('Y-m-d');
    $usrid=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	
	$Next_OfficeId=getNextIndex($conn,"officeid","security.officedetails");
	
	//$encripted_menuidies=$_REQUEST['pstr'];
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_off_det'];
	$_SESSION['pster_off_det']=$encripted_menuidies;
    $flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
    $editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	$deletefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);
	//$editfunc=1;
	//$deletefunc=1;
//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc; 
    if(isset($_REQUEST['btnsave']))
     {
	 $begtrans="BEGIN";
	$exctrans=pg_query($conn,$begtrans);
		if (!filter_var($ipaddress, FILTER_VALIDATE_IP) === false) {
		 $QryExsit=ChekRowExist($conn,"officetypecode","security.officedetails","where ipaddress='$ipaddress' and status=1 ");
	   if($QryExsit)
	   {
	    $mes=" IP Address Already Exists...";
	   }
	   else if($offtype==3 && !$offname)
	 
	 $mes="Please Enter Office name...";
	 else if($ipaddress && $offtype)
	   {
			$res=InsertQry($conn,"security.officedetails","officeid,counter_index,officetypecode,userid,createddate,modifieddate,ipaddress,status","$Next_OfficeId,'$offname',$offtype,$usrid,'$cDate','$cDate','$ipaddress',1");
			$activityflag=2;
			$activity_table_name='security.officedetails';
			$activity_table_index1=getmaximumvalue('officeid',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	  		if($res==true && $activityqry==1)
			{
			pg_query($conn,"COMMIT");
			//$mes="Saved Successfully";
			print("<script>alert('Saved Successfully'); window.parent.location.href='officedet.php';</script>");
			}
			else
			$mes="Opeartion Failed!!!!!!";
	  }
	  else $mes="Please Enter Office type and ip address";
		} else {
		$mes="$ipaddress is not a valid IP address";
		}
	  
	
    }
	else if(isset($_REQUEST['btnedit']) || isset($_REQUEST['btndelete']))
	{
	 $begtrans="BEGIN";
	$exctrans=pg_query($conn,$begtrans);
		$OfficeId=isset($_REQUEST['hidPrmId']) && $_REQUEST['hidPrmId'] ? $_REQUEST['hidPrmId'] : 0;
		if(isset($_REQUEST['btnedit'])) 
		{
			if (!filter_var($ipaddress, FILTER_VALIDATE_IP) === false) {
			$mes=UpdateQry($conn,"security.officedetails","ipaddress='$ipaddress',counter_index='$offname',modifieddate='$cDate' ","where officeid=$OfficeId");
			$activityflag=3;
			$activity_table_name='security.officedetails';
			$activity_table_index1=getmaximumvalue('officeid',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	  		if($mes==true && $activityqry==1)
			{
			pg_query($conn,"COMMIT");
			//$mes="Updated Successfully";
			print("<script>alert('Updated Successfully'); window.parent.location.href='officedet.php';</script>");
			}
			else
			$mes="Opeartion Failed!!!!!!";
			} else {
			$mes="$ipaddress is not a valid IP address";
			}
		}
		else if(isset($_REQUEST['btndelete'])) 
		{
			$mes=UpdateQry($conn,"security.officedetails","status=2,modifieddate='$cDate' ","where officeid=$OfficeId");
			$activityflag=4;
			$activity_table_name='security.officedetails';
			$activity_table_index1=getmaximumvalue('officeid',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	  		if($mes==true && $activityqry==1)
			{
			pg_query($conn,"COMMIT");
			//$mes="Deleted Successfully";
			print("<script>alert('Deleted Successfully'); window.parent.location.href='officedet.php';</script>");
			}
			else
			$mes="Opeartion Failed!!!!!!";
			if($mes==true)
			{
				
				$offcat=0;
				
				$offname=0;
				
				$OfficeId=0;
			}
		}
		//else $mes="This Operation  Failed";
	}
	else if(isset($_REQUEST['btncancel']) || isset($_REQUEST['btnclear']))
	{
		$offcat=0;
		$dist=0;
		$offname="";
		$offmail="";
		$offaddress="";
		$pnum="";
		$shortdesc="";
		$OfficeId=0;
	}
	
	if($OfficeId)	
	{
		$disa=" disabled=\"disabled\" ";
		$SQR=pg_query($conn,"select * from security.officedetails where officeid=$OfficeId");
		$SelRow=pg_fetch_object($SQR);
		$offcat=$SelRow->officetypecode;
		$dist=$SelRow->distcode;
		$offname=$SelRow->officename;
		$offmail=$SelRow->email;
		$offaddress=$SelRow->officeaddress;
		$pnum=$SelRow->phone;
		$shortdesc=$SelRow->shortdesc;
		//echo "short disc is ".$shortdesc;
	}	
	else $disa="";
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
function test()
{
 var flagfun=document.getElementById('flagfunchidden').value;
  if(flagfun==1)
   {
    alert(flagfun);
   }
  else
  {
   alert('Not Sufficient Previlege!!'); 
   return true;
  }
 
}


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
<table  width="75%" class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
  <tr class="headerrow">
    <td colspan="5" align="center"><b>OFFICE DETAILS</b></td>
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
    <td width="140" class="font_style" nowrap="nowrap">Office Category <font  color="#FF0000">*</font></td>
    <td width="195"><select name="cbooffcat" id="cbooffcat" class="combo_small" onchange="submit(this.form);">
      <option value="0"></option>
      <?php
	  	  LoadCombo($conn,"security.officetype" ,"catid" ,"category",$offtype,''," order by catid");

	  ?>
    </select></td>
    <td width="15" class="font_style" nowrap="nowrap">&nbsp;</td>
    <td width="165">&nbsp;</td>
  </tr>
<!--Only for counter-->
   
  <tr>
    <td height="30" nowrap="nowrap" class="font_style">&nbsp;</td>
    <td class="font_style" nowrap="nowrap">Counter Name <font  color="#FF0000">*</font></td>
    <td><select name="txtoffname" id="txtoffname" class="combo_small" <?php if($offtype<>3) echo 'disabled';?>>
      <option value="0">Select</option>
      <?php
	 // if($offtype==3)
	  	  LoadCombo($conn,"parameter.counter_m" ,"counter_index" ,"counter_name",$offname,"where status='C'"," order by counter_name");

	  ?>
    </select>
    </td>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td class="font_style" nowrap="nowrap">I P Address<font  color="#FF0000"> *</font></td>
    <td><label>
      <input type="text" name="txtip" id="txtip" maxlength="15" />
    </label></td>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td><div id="editdel">
      <?php if($OfficeId){ ?>
      <input name="btnedit" type="submit" id="btnedit" value="Edit" class="btnstyle"/>
      <input name="btndelete" type="submit" id="btndelete" value="Delete" <?php if($deletefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?>/>
      <input name="btncancel" type="submit" id="btncancel" value="Clear" class="btnstyle" onclick="return btnclear()"/>
      <?php } else {?>
      <input name="btnsave" type="submit" id="btnsave" value="Save" <?php if($savefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onclick="return check();"/>
      <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle" onclick="return btnclear()"/>
      <?php }?>
    </div>
      <input type="hidden" name="hidPrmId" id="hidPrmId" <?php print("value=\"$OfficeId\"");?>/><input type="hidden" id="edithidden" value="<?php print($editfunc);?>"><input type="hidden" id="deletehidden" value="<?php print($deletefunc);?>"><input type="hidden" id="flagfunchidden" value="<?php print($flagfunc);?>"></td>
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
		$Qry="select * from security.officedetails ";
		if($offtype) 
		{
		$Qry.=" where officetypecode=$offtype and status=1";
		}
		else
		{
		 $Qry.=" where status=1"; 
		}
$Qry.=" order by officetypecode ";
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
				displayRptButtons4Off($_SESSION['SOffset'],$TotalRows,$_SESSION['BalRows'],$_SESSION['STotRows'],"officedet.php",$FColor,$Lmt,$offtype);
			?>
			</th>
		</tr>
	  <tr style="background-image:url('../images/tableheadline.jpg');" class="tdth">
		<th width="49"  class="tdth"><div align="center">Sl No</div></th>
		<th width="133" class="tdth" align="center">Office Category </th>
		<th width="152" class="tdth" align="center">Office Name </th>
		<th width="107" class="tdth" align="center">IP Address</th>
        <th width="107" class="tdth" align="center">Status</th>
		<th width="52" class="tdth"><div align="center">Edit</div></th>
	</tr>
<?php
	while($rs=pg_fetch_object($SQR))
	{
		$OffId=$rs->officeid;
		$OfCateId=$rs->officetypecode;
		$OfCateName=getAfield($conn,"category","security.officetype","where catid =$OfCateId");
		
		$counterid=$rs->counter_index;
		if(counterid)
		$OfName=getAfield($conn,"counter_name","parameter.counter_m","where counter_index=$counterid");
		$ipaddress=$rs->ipaddress;
		$stat=$rs->status;
		if($stat==1) $statdesc='Active';
		else $statdesc='Inactive';
		
		/*$DisName=getAfield($conn,"distname","security.district","where distid=$DisId");$PhNo=$rs->phone;*/
		$passstr="$OffId,office";
		
		if($BgColor=='#C0D5DA') $BgColor='#A6B9D0';
		else $BgColor='#C0D5DA';
 ?>
 
  <tr <?php print("bgcolor=\"$BgColor\"");?>>
    <td class="tdtr" valign="middle"><div align="center"><?php print("$SlNo");?></div></td>
    <td width="133" class="tdtr" align="left" valign="middle"><?php print("$OfCateName");?>&nbsp;</td>
    <td width="122" class="tdtr" align="left" valign="middle"><?php print("$OfName");?>&nbsp;</td>
    <td width="152" class="tdtr" align="left" valign="middle"><?php print("$ipaddress");?>&nbsp;</td>
    <td align="left" class="tdtr" valign="middle">&nbsp;<?php print("$statdesc");?></td>
    <td valign="middle" class="tdtr" align="center"><img src="../images/bedit.png" <?php print(" onclick=\"DisplayDet('$passstr')\"");?>/></td>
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
			print("<img src='../images/first.gif' border='0'title='First' />");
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

