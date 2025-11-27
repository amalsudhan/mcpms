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
	
	/////////////////////////////////
	$roleid=$_SESSION['user_role'];
	$functid=8;

	
	//$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	//$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
	//$cur_userid=getCurUserId();
	//$receipt_id = getReceiptId($conn);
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
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_reset'];
	$_SESSION['pster_reset']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	
	if(isset($_POST['btnSave']))
	{
		$username=$_POST['txtUserName'] ;
		$password1=$_POST['txtConfPwd'] ;
		$password=md5($password1);
		$QryExsit=ChekRowExist($conn,"userid","security.userdetails","where lower(loginname)=lower('$username')");
		if(!$QryExsit) $mes="User name does not exist.....Please enter a valid username..!!!!";
		else
		{  $begtrans="BEGIN";
	       $exctrans=pg_query($conn,$begtrans);
			$mes=UpdateQry($conn,"security.userdetails","pasword='$password'","where loginname=lower('$username')");
			$activityflag=3;
			$activity_table_name='security.userdetails';
			$activity_table_index1=getmaximumvalue('userid',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($mes==true)
			{
			  pg_query($conn,"COMMIT");
			//  $mes="Updated Successfully";
			print("<script>alert('Updated successfully !!!'); window.parent.location.href='reset_password.php';</script>");
			}
			else
			$mes="Opeartion Failed!!!!!!";
		}
		    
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
		var pass = document.frm.txtNewPwd.value;
		var rtp_pass = document.frm.txtConfPwd.value;
		var passlength=pass.length;
		if(!document.frm.txtUserName.value)
		{
			alert("Please Enter a User Name");
			document.frm.txtUserName.focus();
			return false;
		}
		else if(!document.frm.txtNewPwd.value)
		{
			alert("Please Enter a New Password");
			document.frm.txtNewPwd.focus();
			return false;
		}
		else if(passlength < 6)
		{
			alert("The password must be atleast 6 character in length!!");
			document.frm.txtNewPwd.value="";
			document.frm.txtConfPwd.value="";
			document.frm.txtNewPwd.focus();
			return false;
		}
		else if(!document.frm.txtConfPwd.value)
		{
			alert("Please Re Enter the New Password");
			document.frm.txtConfPwd.focus();
			return false;
		}
		else if(rtp_pass!=pass)
		{
			alert("Please correctly reenter Password");
			document.frm.txtConfPwd.value = "";
			document.frm.txtConfPwd.focus();
			return false;
		}
		else 
		return true;
	}
	else if(actionname=="clear")
	{
		document.frm.txtUserName.value="";
		document.frm.txtNewPwd.value="";
		document.frm.txtConfPwd.value="";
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
        <td colspan="8" align="center"><b>RESET PASSWORD</b> </td>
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
        <td class="font_style" nowrap="nowrap">User Name </td>
        <td><input name="txtUserName" type="text" id="txtUserName" style="width:130px"  value="<?php print($username);?>"   maxlength="25"/></td>
        <td>&nbsp;</td>
        <td align="left">&nbsp;</td>
        <td colspan="3" align="left" nowrap="nowrap"></td>
      </tr>
      <tr>
        <td class="font_style" >&nbsp;</td>
        <td class="font_style" >New Password </td>
        <td><input name="txtNewPwd" type="password" id="txtNewPwd" style="width:130px"  value=""   maxlength="8"/></td>
        <td>&nbsp;</td>
        <td align="center">&nbsp;</td>
        <td colspan="3" align="left">&nbsp;</td>
      </tr>
	  <tr>
        <td class="font_style" >&nbsp;</td>
        <td class="font_style" >Confirm Password </td>
        <td><input name="txtConfPwd" type="password" id="txtConfPwd" style="width:130px"  value=""  maxlength="8"/></td>
        <td>&nbsp;</td>
        <td align="center">&nbsp;</td>
        <td colspan="3" align="left">&nbsp;</td>
      </tr>
      <tr>
        <td class="font_style" >&nbsp;</td>
        <td class="font_style" >&nbsp;</td>
        <td colspan="6" align="center"><div id="DispBtn">
		<input name="btnSave" type="submit" id="btnSave" value="Save"  onclick="return check('save');" <?php if($savefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?>/>
          <input name="btnClear" type="button" id="btnClear" value="Clear"  onclick="return check('clear');" class="btnstyle"/>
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
