<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
    $conn=dbconnect();
	$CurUsName=$_SESSION['kelerpuser'];
	
	$CurPage=basename($_SERVER['PHP_SELF']);
	
	$CurUsId=getCurUserId();
	
	if($CurUsId)
	$CurUrDist=getAfield($conn,"district","security.userdetails","where userid=$CurUsId");
	
	$_SESSION['kelerp_DistId']=$CurUrDist;
	if($CurUsId)
	$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	
	$_SESSION['kelerp_OffId']=$CurUrOffi;
	
	
	if($_SESSION['seat_id_sess'])
		$seatid=$_SESSION['seat_id_sess'];
	else
		$seatid=getAfield($conn,"seatid","security.seatassign","where userid=$CurUsId");
		
		$conn=dbconnect();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	////////////////////////////////////////	
		$roleid=$_SESSION['user_role'];
		
		
		//$encripted_menuidies=$_REQUEST['pstr'];
		if(isset($_REQUEST['pstr']))
		$encripted_menuidies=$_REQUEST['pstr'];
		else
		$encripted_menuidies=$_SESSION['pster_ofc_type'];
		$_SESSION['pster_ofc_type']=$encripted_menuidies;
	    $flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
		$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
    	$editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
		$deletefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);
		//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc; 
		//$functid=1;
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
		
		
		
		
	///////////////////////////////////////////////
	
	
	
 	$OffTypeId=isset($_POST['cboOffType']) && $_POST['cboOffType'] ? $_POST['cboOffType'] : 0;
	$OffTypeName=isset($_POST['txtOffType']) && $_POST['txtOffType'] ?pg_escape_string( trim($_POST['txtOffType'])) : "";
	
	if(isset($_POST['btnSave']))
	{
	$begtrans="BEGIN";
	$exctrans=pg_query($conn,$begtrans);
	$activityflag=2;
	$activity_table_name='security.officetype';
	$activity_table_index1=getmaximumvalue('catid',$activity_table_name,'');
	$activity_table_index=$activity_table_index1-1;
	$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		$QryExsit=ChekRowExist($conn,"catid","security.officetype","where lower(category)=lower('$OffTypeName')");
		if($QryExsit) $mes="Already Exists...";
		else
		{
			$OffCatInd=getNextIndex($conn,"catid","security.officetype where catid<>100");		
			$mes=InsertQry($conn,"security.officetype","catid,category","$OffCatInd,'$OffTypeName'");
			if($mes==true && $activityqry==1)
			{
			pg_query($conn,"COMMIT");
			//$mes="Saved Successfully";
			print("<script>alert('Saved Successfully'); window.parent.location.href='officetype.php';</script>");
			}
			else
			$mes="Opeartion Failed!!!!!!";
		}
	}
	else if(isset($_POST['btnEdit']))
	{
	$begtrans="BEGIN";
	$exctrans=pg_query($conn,$begtrans);
	$activityflag=3;
	$activity_table_name='security.officetype';
	$activity_table_index1=getmaximumvalue('catid',$activity_table_name,'');
	$activity_table_index=$activity_table_index1-1;
	$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	 	$mes=UpdateQry($conn,"security.officetype","category='$OffTypeName'","where catid=$OffTypeId");
		if($mes==true && $activityqry==1)
		{
		pg_query($conn,"COMMIT");
		//$mes="Updated Successfully";
		print("<script>alert('Updated Successfully'); window.parent.location.href='officetype.php';</script>");
		}
			else
			$mes="Opeartion Failed!!!!!!";
			$OffTypeId=$OffTypeName="";
	}
	else if(isset($_POST['btnDelete']))
	{
	$begtrans="BEGIN";
	$exctrans=pg_query($conn,$begtrans);
	$activityflag=4;
	$activity_table_name='security.officetype';
	$activity_table_index1=getmaximumvalue('catid',$activity_table_name,'');
	$activity_table_index=$activity_table_index1-1;
	$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		$mes=DeleteQry($conn,"security.officetype","where catid=$OffTypeId");
		if($mes==true && $activityqry==1)
		{
			pg_query($conn,"COMMIT");
			//$mes="Deleted Successfully";
			print("<script>alert('Deleted Successfully'); window.parent.location.href='officetype.php';</script>");
		}
			else
			$mes="Opeartion Failed!!!!!!";
			
			$OffTypeId=$OffTypeName="";
			
	}
	else
	{
		$mes="";
	}
	if($OffTypeId)
	{
		$OffTypeName=getAfield($conn,"category","security.officetype","where catid=$OffTypeId");
	}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<!--<link type="text/css" rel="stylesheet" href="prmsstyle.css">-->
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<title><?php echo $_SESSION['projname']; ?></title>
<script type="text/javascript" src="../js/snccjsfns.js"></script>
<script type="text/javascript">
function check(actionname)
{
	if(actionname=="save")
	{
		if(!document.frm.txtOffType.value)
		{
			alert("Please Enter Office Type");
			document.frm.txtOffType.focus();
			return false;
		}
		else return true;
	}
	else if(actionname=="edit")
	{
		if(document.frm.cboOffType.value==0)
		{
			alert("Please Select an Office Type");
			document.frm.cboOffType.focus();
			return false;
		}
		else if(!document.frm.txtOffType.value)
		{
			alert("Please Enter Office Type");
			document.frm.txtOffType.focus();
			return false;
		}
		else return true;
	}
	else if(actionname=="delete")
	{
		if(document.frm.cboOffType.value==0)
		{
			alert("Please Select an Office Type");
			document.frm.cboOffType.focus();
			return false;
		}
		else return confirm('Are you Sure to Want Delete!!!');
	}
	else if(actionname=="clear")
	{
		document.frm.cboOffType.value=0;
		document.frm.txtOffType.value="";
		//document.getElementById("DispBtn").innerHTML="<input name=\"btnSave\" type=\"submit\" id=\"btnSave\" value=\"Save\"  onclick=\"return check('save');\" class=\"btnstyle\"/> <input name=\"btnClear\" type=\"button\" id=\"btnClear\" value=\"Clear\"  onclick=\"return check('clear');\" class=\"btnstyle\"/>";
		if(document.frm.savehidden.value==0)
		{
		document.getElementById("DispBtn").innerHTML="<input name=\"btnSave\" type=\"submit\" id=\"btnSave\" value=\"Save\"  onclick=\"return check('save');\"/> <input name=\"btnClear\" type=\"button\" id=\"btnClear\" value=\"Clear\"  onclick=\"return check('clear');\" class=\"btnstyle\"/>";
		document.getElementById("btnSave").disabled=true;
		}
		else
		{
		document.getElementById("DispBtn").innerHTML="<input name=\"btnSave\" type=\"submit\" id=\"btnSave\" value=\"Save\"  onclick=\"return check('save');\" class=\"btnstyle\" /> <input name=\"btnClear\" type=\"button\" id=\"btnClear\" value=\"Clear\"  onclick=\"return check('clear');\" class=\"btnstyle\"/>";
		}
	}
}
function getOfficetype()
 { 
	 if(document.frm.cboOffType.value!=0)
	 {
	      
		   document.frm.txtOffType.value=document.frm.cboOffType.options[document.frm.cboOffType.selectedIndex].text;
		   if(document.frm.edithidden.value==0 && document.frm.deletehidden.value==0)
		   {
		   document.getElementById("DispBtn").innerHTML="<input name=\"btnEdit\" type=\"submit\" id=\"btnEdit\" value=\"Edit\"  onclick=\"return check('edit'); \"  /> <input name=\"btnDelete\" type=\"submit\" id=\"btnDelete\" value=\"Delete\"  onclick=\"return check('delete');\" /> <input name=\"btnClear\" type=\"button\" id=\"btnClear\" value=\"Clear\"  onclick=\"return check('clear');\" class=\"btnstyle\"/>";
	       document.getElementById("btnEdit").disabled=true;
		   document.getElementById("btnDelete").disabled=true;
		   }
		   if(document.frm.edithidden.value==1 && document.frm.deletehidden.value==0)
		   {
		    document.getElementById("DispBtn").innerHTML="<input name=\"btnEdit\" type=\"submit\" id=\"btnEdit\" value=\"Edit\"  onclick=\"return check('edit');\" class=\"btnstyle\"/> <input name=\"btnDelete\" type=\"submit\" id=\"btnDelete\" value=\"Delete\"  onclick=\"return check('delete');\" /> <input name=\"btnClear\" type=\"button\" id=\"btnClear\" value=\"Clear\"  onclick=\"return check('clear');\" class=\"btnstyle\"/>";
            document.getElementById("btnEdit").disabled=false; 
			document.getElementById("btnDelete").disabled=true; 
		   }
		   if(document.frm.edithidden.value==0 && document.frm.deletehidden.value==1)
		   {
		    document.getElementById("DispBtn").innerHTML="<input name=\"btnEdit\" type=\"submit\" id=\"btnEdit\" value=\"Edit\"  onclick=\"return check('edit'); \"  /> <input name=\"btnDelete\" type=\"submit\" id=\"btnDelete\" value=\"Delete\"  onclick=\"return check('delete');\"  class=\"btnstyle\" /> <input name=\"btnClear\" type=\"button\" id=\"btnClear\" value=\"Clear\"  onclick=\"return check('clear');\" class=\"btnstyle\"/>";
            document.getElementById("btnEdit").disabled=true; 
		   }
		    if(document.frm.edithidden.value==1 && document.frm.deletehidden.value==1)
		   {
		    document.getElementById("DispBtn").innerHTML="<input name=\"btnEdit\" type=\"submit\" id=\"btnEdit\" value=\"Edit\"  onclick=\"return check('edit');\"  class=\"btnstyle\"  /> <input name=\"btnDelete\" type=\"submit\" id=\"btnDelete\" value=\"Delete\"  onclick=\"return check('delete');\"  class=\"btnstyle\" /> <input name=\"btnClear\" type=\"button\" id=\"btnClear\" value=\"Clear\"  onclick=\"return check('clear');\" class=\"btnstyle\"/>";
            document.getElementById("btnEdit").disabled=false; 
			document.getElementById("btnDelete").disabled=false; 
		   }
   
	  }
	  else
	  {
		   document.frm.txtOffType.value="";
		   document.getElementById("DispBtn").innerHTML="<input name=\"btnSave\" type=\"submit\" id=\"btnSave\" value=\"Save\"  onclick=\"return check('save');\" class=\"btnstyle\"/> <input name=\"btnClear\" type=\"button\" id=\"btnClear\" value=\"Clear\"  onclick=\"return check('clear');\" class=\"btnstyle\"/>";
	  }	   
		   
   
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
<?php
if($flagfunc)
{
?>
<table width="68%" border="0" align="center"><!---->
  <tr>
    <td align="center"><table width="100%" class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
      <tr class="headerrow">
        <td colspan="9" align="center"><b>OFFICE TYPE</b></td>
      </tr>
      <tr>
        <td height="25" colspan="4"><span class="font_style">Select office type to Update </span></td>
        <td width="22%" valign="bottom" class="font_style" align="left"><select name="cboOffType" id="cboOffType" class="combo_small" onchange="return getOfficetype();" >
          <option value="0"></option>
          <?php
	     LoadCombo($conn,"security.officetype" ,"catid" ,"category",$OffTypeId,"","order by category");
	?>
        </select></td>
        <td width="46%" colspan="4"><input type="hidden" id="edithidden" value="<?php print($editfunc);?>"><input type="hidden" id="deletehidden" value="<?php print($deletefunc);?>"><input type="hidden" id="savehidden" value="<?php print($savefunc);?>">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="4" nowrap="nowrap" class="font_style">Add New Office Type</td>
        <td align="left"><input name="txtOffType" type="text" id="txtOffType" style="width:130px"  value="<?php print($OffTypeName);?>"  onkeypress="return checkchar(event)" maxlength="30"/></td>
        <td colspan="4" align="left" nowrap="nowrap"><div id="DispBtn">
            <?php
	  	if($OffTypeId)
	 
		{  
		?>
		
            <input name="btnEdit" type="submit" id="btnEdit" value="Edit"  onclick="return check('edit');" <?php if($seditfunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?>/>
          <input name="btnDelete" type="submit" id="btnDelete" value="Delete"  onclick="return check('delete');" <?php if($deletefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?>/>
          <input name="btnClear" type="submit" id="btnClear" value="Clear"  onclick="return check('clear');" class="btnstyle"/>
            <?php }
		else
		{?>
            <input name="btnSave" type="submit" id="btnSave" value="Save"  onclick="return check('save');" <?php if($savefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?>/>
          <input name="btnClear" type="button" id="btnClear" value="Clear"  onclick="return check('clear');" class="btnstyle"/>
            <?php }
	  ?>
        </div></td>
      </tr>
      <tr>
        <td width="2%" class="font_style" >&nbsp;</td>
        <td width="3%" class="font_style" >&nbsp;</td>
        <td width="5%">&nbsp;</td>
        <td width="22%">&nbsp;</td>
        <td align="center">&nbsp;</td>
        <td colspan="4" align="left">&nbsp;</td>
      </tr>
      <tr>
        <td class="font_style" >&nbsp;</td>
        <td class="font_style" >&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td align="center">&nbsp;</td>
        <td colspan="4" align="left">&nbsp;</td>
      </tr>
      
        
    </table></td>
  </tr>
</table>
<?php

//else $mes="Access Denied!!!";
	//fnPrmsPageClose();
?>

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
