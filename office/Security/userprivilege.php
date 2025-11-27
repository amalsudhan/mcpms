<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
	$conn=dbconnect();	
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$CurUsName=$_SESSION['kelerpuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	if($CurUsId)$CurUrDist=getAfield($conn,"district","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_DistId']=$CurUrDist;
	if($CurUsId)$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;
	if($CurUsId)$CurUrOfftype=getAfield($conn,"officetypecode","security.officedetails","where officeid=$CurUrOffi");
	
 	$UsrTypeId=isset($_POST['cbousrfType']) && $_POST['cbousrfType'] ? $_POST['cbousrfType'] : 0;
	$UsrTypeName=isset($_POST['txtUsrType']) && $_POST['txtUsrType'] ? $_POST['txtUsrType'] : "";
	/////////////////////////////////////////
	$roleid=$_SESSION['user_role'];
	$functid=6;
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
	
	
	
	
	
	////////////////////////////////////////
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_userprivilage'];
	$_SESSION['pster_userprivilage']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
    $editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	$deletefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);
	//$editfunc=1;
	//$deletefunc=1;
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	if(isset($_POST['btnSave']))
	{
	$begtrans="BEGIN";
	$exctrans=pg_query($conn,$begtrans);
		$QryExsit=ChekRowExist($conn,"usertypeid","security.userprevilege","where lower(usertype)=lower('$UsrTypeName')");
		if($QryExsit) $mes="Already Exists...";
		else
		{
			$UsrTypeInd=getNextIndex($conn,"usertypeid","security.userprevilege where usertypeid<>1000");		
			$mes=InsertQry($conn,"security.userprevilege","usertypeid,usertype","$UsrTypeInd,'$UsrTypeName'");
			$activityflag=2;
				$activity_table_name='security.userprevilege';
				$activity_table_index1=getmaximumvalue('usertypeid',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	  			if($mes==true && $activityqry==1)
				{
				pg_query($conn,"COMMIT");
				//$mes="Saved Successfully";
				print("<script>alert('Saved Successfully !!!'); window.parent.location.href='userprivilege.php';</script>");
				}
			else
			$mes="Opeartion Failed!!!!!!";
		}
	}
	else if(isset($_POST['btnEdit']))
	{
	$begtrans="BEGIN";
	$exctrans=pg_query($conn,$begtrans);
	 	$mes=UpdateQry($conn,"security.userprevilege","usertype='$UsrTypeName'","where usertypeid=$UsrTypeId");
		$activityflag=3;
				$activity_table_name='security.userprevilege';
				$activity_table_index1=getmaximumvalue('usertypeid',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	  			if($mes==true && $activityqry==1)
				{
				pg_query($conn,"COMMIT");
				//$mes="Updated Successfully";
				print("<script>alert('Updated Successfully !!!'); window.parent.location.href='userprivilege.php';</script>");
				}
			else
			$mes="Opeartion Failed!!!!!!";
			$UsrTypeId=$UsrTypeName="";
	}
	else if(isset($_POST['btnDelete']))
	{
		$mes=DeleteQry($conn,"security.userprevilege","where usertypeid=$UsrTypeId");
		$activityflag=4;
				$activity_table_name='security.userprevilege';
				$activity_table_index1=getmaximumvalue('usertypeid',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	  			if($mes==true && $activityqry==1)
				{
				pg_query($conn,"COMMIT");
				//$mes="Deleted Successfully";
				print("<script>alert('Deleted Successfully !!!'); window.parent.location.href='userprivilege.php';</script>");
				}
			else
			$mes="Opeartion Failed!!!!!!";
			$UsrTypeId=$UsrTypeName="";
	}
	else
	{
		$mes="";
	}
	if($UsrTypeId)
	{
		$UsrTypeName=getAfield($conn,"usertype","security.userprevilege","where usertypeid=$UsrTypeId");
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
		if(!document.frm.txtUsrType.value)
		{
			alert("Please Enter User Type");
			document.frm.txtUsrType.focus();
			return false;
		}
		else return true;
	}
	else if(actionname=="edit")
	{
		if(document.frm.cbousrfType.value==0)
		{
			alert("Please Select an User Type");
			document.frm.cbousrfType.focus();
			return false;
		}
		else if(!document.frm.txtUsrType.value)
		{
			alert("Please Enter User Type");
			document.frm.txtUsrType.focus();
			return false;
		}
		else return true;
	}
	else if(actionname=="delete")
	{
		if(document.frm.cbousrfType.value==0)
		{
			alert("Please Select an User Type");
			document.frm.cbousrfType.focus();
			return false;
		}
		else return true;
	}
	else if(actionname=="clear")
	{
		document.frm.cbousrfType.value=0;
		document.frm.txtUsrType.value="";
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
function getusertype()
 { 
	 if(document.frm.cbousrfType.value!=0)
	 {
		  document.frm.txtUsrType.value=document.frm.cbousrfType.options[document.frm.cbousrfType.selectedIndex].text;
		  document.getElementById("DispBtn").innerHTML="<input name=\"btnEdit\" type=\"submit\" id=\"btnEdit\" value=\"Edit\"  onclick=\"return check('edit');\" class=\"btnstyle\"/> <input name=\"btnDelete\" type=\"submit\" id=\"btnDelete\" value=\"Delete\"  onclick=\"return check('delete');\" class=\"btnstyle\"/> <input name=\"btnClear\" type=\"button\" id=\"btnClear\" value=\"Clear\"  onclick=\"return check('clear');\" class=\"btnstyle\"/>";
	 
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
		   document.frm.txtUsrType.value="";
		   document.getElementById("DispBtn").innerHTML="<input name=\"btnSave\" type=\"submit\" id=\"btnSave\" value=\"Save\"  onclick=\"return check('save');\" class=\"btnstyle\"/><input name=\"btnClear\" type=\"button\" id=\"btnClear\" value=\"Clear\"  onclick=\"return check('clear');\" class=\"btnstyle\"/>";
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
<table width="65%" border="0" align="center"><!-- class="table_bor_1"-->
  <tr>
    <td align="center" ><table width="99%" class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
      <tr class="headerrow">
        <td colspan="8" align="center"><b>USER PRIVILEGE</b> </td>
      </tr>
     
      <tr>
        <td width="2%" nowrap="nowrap" class="font_style">&nbsp;</td>
        <td width="23%" nowrap="nowrap" class="font_style">&nbsp;</td>
        <td width="27%">&nbsp;</td>
        <td width="2%">&nbsp;</td>
        <td width="44%" align="center">&nbsp;</td>
        <td width="2%" colspan="3" align="left" nowrap="nowrap"></td>
      </tr>
      <tr>
        <td class="font_style" nowrap="nowrap">&nbsp;</td>
        <td class="font_style" nowrap="nowrap">Select User Type for Update </td>
        <td><select name="cbousrfType" id="cbousrfType" class="combo_small"  onchange="return getusertype();"><!--onchange="return onChangeAction('department',this.value)"-->
            <option value="0"></option>
            <?php
	     LoadCombo($conn,"security.userprevilege" ,"usertypeid" ,"usertype",$UsrTypeId,"","order by usertype");
	?>
        </select></td>
        <td>&nbsp;</td>
        <td align="left"><input type="hidden" id="edithidden" value="<?php print($editfunc);?>"><input type="hidden" id="deletehidden" value="<?php print($deletefunc);?>"><input type="hidden" id="savehidden" value="<?php print($savefunc);?>">&nbsp;</td>
        <td colspan="3" align="left" nowrap="nowrap"></td>
      </tr>
      <tr>
        <td class="font_style" >&nbsp;</td>
        <td class="font_style" >Add New User Type </td>
        <td><input name="txtUsrType" type="text" id="txtUsrType" style="width:130px"  value="<?php print($UsrTypeName);?>"  onkeypress="return checkchar(event)" maxlength="25"/></td>
        <td>&nbsp;</td>
        <td align="center">&nbsp;</td>
        <td colspan="3" align="left">&nbsp;</td>
      </tr>
      <tr>
        <td class="font_style" >&nbsp;</td>
        <td class="font_style" >&nbsp;</td>
        <td colspan="6" align="center"><div id="DispBtn">
            <?php
	  	if($UsrTypeId)
		{?>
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
     
      
    </table></td>
  </tr>
</table>
<?php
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
