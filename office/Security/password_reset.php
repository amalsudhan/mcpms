<?php
	if(!isset($_SESSION)) session_start();
	include("commonfns.php");
	include("headermaster.php");
	$conn=dbconnect();	
	
	$user_select=$_POST['user_select'];
	$password=$_POST['pass_txt'];
	$repassword=$_POST['re_pass_txt'];
	
	$CurUsName=$_SESSION['kelerpuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	if($CurUsId)
	{$CurUrDist=getAfield($conn,"district","archives.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_DistId']=$CurUrDist;
	$CurUrOffi=getAfield($conn,"offid","archives.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;
	
	$CurUrOfftype=getAfield($conn,"officetypecode","archives.officedetails","where officeid=$CurUrOffi");
	}
	
//print "view=============".$permission;

	$txtempname=(isset($_REQUEST['txtempname']))? $_REQUEST['txtempname'] : "";
	$txtempcode=(isset($_REQUEST['txtempcode']))? $_REQUEST['txtempcode'] : "";
	$DateBirth=isset($_REQUEST['txtdate']) && $_REQUEST['txtdate'] ? $_REQUEST['txtdate'] : "";
		if($DateBirth) $DateBirth_db="'".getDateIn_YMD($DateBirth)."'"; else $DateBirth_db="null";
	
	$RType=isset($_REQUEST['rardiotype']) && $_REQUEST['rardiotype'] ? $_REQUEST['rardiotype'] : 0;
	//print $RType;
	$txtempaddress=isset($_POST['txtempaddress']) && $_POST['txtempaddress'] ? $_POST['txtempaddress'] : "";
	$cbodistrict=isset($_POST['cbodistrict']) && $_POST['cbodistrict'] ? $_POST['cbodistrict'] : 0;
	$cbooffice=isset($_POST['cbooffice']) && $_POST['cbooffice'] ? $_POST['cbooffice'] : 0;
	$txtloginname=isset($_POST['txtloginname']) && $_POST['txtloginname'] ? $_POST['txtloginname'] : "";
	$txtpassword=isset($_POST['txtpassword']) && $_POST['txtpassword'] ? $_POST['txtpassword'] : 0;
	$txtretypepwd=isset($_POST['txtretypepwd']) && $_POST['txtretypepwd'] ? $_POST['txtretypepwd'] : 0;
	$cbodesignation=isset($_POST['cbodesignation']) && $_POST['cbodesignation'] ? $_POST['cbodesignation'] : 0;
	$txtage=isset($_POST['txtage']) && $_POST['txtage'] ? $_POST['txtage'] : 0;
	$userstatus=isset($_REQUEST['chkactive']) && $_REQUEST['chkactive'] ? $_REQUEST['chkactive'] : 0;
	$cboprivelege=isset($_POST['cboprivelege']) && $_POST['cboprivelege'] ? $_POST['cboprivelege'] : 0;
	$cbodept=isset($_POST['cboDept']) && $_POST['cboDept'] ? $_POST['cboDept'] : 0;
	$cbosect=isset($_POST['cboSection']) && $_POST['cboSection'] ? $_POST['cboSection'] : 0;
	$cboseat=isset($_POST['cboSeat']) && $_POST['cboSeat'] ? $_POST['cboSeat'] : 0;
	$cbodept1=isset($_POST['cboDept1']) && $_POST['cboDept1'] ? $_POST['cboDept1'] : 0;
	$cbosect1=isset($_POST['cboSection1']) && $_POST['cboSection1'] ? $_POST['cboSection1'] : 0;
	$cboseat1=isset($_POST['cboSeat1']) && $_POST['cboSeat1'] ? $_POST['cboSeat1'] : 0;
//------------------------------------------------------------------------------------------------------------------------------
	$grphead=isset($_REQUEST['CboHead']) && $_REQUEST['CboHead'] ? $_REQUEST['CboHead'] : 0;
	$unitoff=isset($_REQUEST['CboUnit']) && $_REQUEST['CboUnit'] ? $_REQUEST['CboUnit'] : 0;
	$school=isset($_REQUEST['CboSchl']) && $_REQUEST['CboSchl'] ? $_REQUEST['CboSchl'] : 0;
	//$anoid=isset($_REQUEST['CboAno']) && $_REQUEST['CboAno'] ? $_REQUEST['CboAno'] : 0;
	//$Anoname=getAfield($conn,"anoname","cadets.anosdetails","where  anoid=$anoid");

	if($CurUrOfftype==2){ $grphead=$CurUrOffi;	}
	if($CurUrOfftype==3){ $unitoff=$CurUrOffi; }

//-------------------------------------------------------------------------------------------------------------------------------	
	//$cboseat=(isset($_REQUEST['cboSeat']))? $_REQUEST['cboSeat'] : 0;
	$flag=0;
	$v1=sizeof($_POST['addtn_seat_name']);
	$addtn_seat="";
	if($v1>0)
	{
		for($h1=0;$h1<$v1;$h1++)
		{
			if($addtn_seat)
			{
				$addtn_seat=$addtn_seat.','.$_POST['addtn_seat_name'][$h1];
			}
			else
			{
				$addtn_seat=$_POST['addtn_seat_name'][$h1];
			}
		}
	}

	
	if($txtpassword!=$txtretypepwd && $txtpassword)
	{
		$flag=1;
	}
	else if($txtpassword==$txtretypepwd)
	{
		$orgpasswd=md5($txtpassword);//(sha1(crc32(md5(base64_decode))))
	}
	$CurUId=getCurUserId();
	if($CurUId)
	{
	$CurUserPwd=getAfield($conn,"pasword","archives.userdetails","where userid=$CurUId");
	}

if(isset($_REQUEST['save_btn']))
	{
	//print "in if $txtpassword $txtretypepwd";
	 $passlength=strlen($password);
	 if($passlength >=6)
	 {
	  if($password==$repassword)
	  	 {
		 $password=md5($password);
echo $update_qry="update archives.userdetails set pasword='$password',userstatus=1 where loginname='$user_select'";
		$update_qry_rs=pg_query($conn,$update_qry);
		if($update_qry_rs)
		$mes="Password is Reset";
		else $mes="This Operation Failed";			
	     }
	 }
	 else
	 {
	  $mes="Password Needs 6 Digits";
	 }
 }	
if(isset($_REQUEST['clr_btn']))
{
echo '<script type="text/javascript">';
echo 'window.parent.location.href="password_reset.php"';
echo '</script>';//print '<meta http-equiv="refresh" content="0;url=password_reset.php">';
} 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<!--<link type="text/css" rel="stylesheet" href="prmsstyle.css">
--><link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<title>KELERP :: Administration -Password Reset</title>
<script type="text/javascript" src="../snccjsfns.js"></script>
<script src="AdmAjax.js"></script>
<script src="usersAjax.js"></script>
<style type="text/css"> 
@import url("../jscalendar/calendar-win2k-cold-2.css"); 
</style>
<script type="text/javascript" src="../jscalendar/calendar.js"></script>
<script type="text/javascript" src="../jscalendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="../jscalendar/calendar-setup.js"></script>

<script language="javascript">
function clr()
{
document.frm.user_select.value=0;
document.frm.pass_txt.value="";
document.frm.re_pass_txt.value="";
}

function chk_values()
{
	if(document.frm.user_select.value=="0")
	{
	alert('Select User Name');
	return false
	}
	else
	{
	var pass=document.frm.pass_txt.value;
	//alert('pass'+pass);
	var passlength=pass.length;
	//alert('pass'+passlength);
	var repass=document.frm.re_pass_txt.value;
	//alert('repass'+repass);
		if(pass!="" && repass!="")
		{
			if(passlength>=6)
			{
				if(pass==repass)
				{
					if(confirm('Do You Wanted To Reset Password'))
					return true
					else
					return false
				}
				else
				{
				alert('Password Does Not Match');
				document.frm.pass_txt.value="";
				document.frm.pass_txt.focus();
				document.frm.re_pass_txt.value="";
				//document.frm.re_pass_txt.focus();
				return false
				}
			}
			else
			{
			alert('Password Needs 6 Digits ');
			document.frm.pass_txt.value="";
			document.frm.pass_txt.focus();
			document.frm.re_pass_txt.value="";
			return false
			}
		}
		else
		{
		alert('Enter Values');
		if(repass)
		document.frm.re_pass_txt.focus();
		else
		document.frm.pass_txt.focus();
		
		return false
		
		}
	}
}
</script>
</head>

<body>
<form id="frm" name="frm" method="post" action="">
<?php
//
MasterPageHeader("../");?>
<?php //PlaceBackIcon("secuindex.php","../"); ?>
<br/><br/><br/><br/><br/>
<table  width="80%" class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
  
  <tr class="headerrow">
    <td colspan="6" align="center"><b>RESET PASSWORD </b></td>
  </tr>
 
  <tr>
    <td class="font_style">&nbsp;</td>
    <td colspan="2" align="right" nowrap="nowrap" class="font_style">&nbsp;</td>
    <td colspan="2" nowrap="nowrap"  class="font_style">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td width="3%" class="font_style">&nbsp;</td>
    <td colspan="2" align="right" nowrap="nowrap" class="font_style"><strong>Select UserName :</strong> </td>
    <td colspan="2" nowrap="nowrap"  class="font_style"> <select name="user_select" onchange="submit(this.value)">
	<option value="0" selected="selected">Select Name </option>
<?php 
$user_qry="select * from archives.userdetails  order by employeename";
$user_qry_rs=pg_query($conn,$user_qry);
if(pg_num_rows($user_qry_rs))
{
	while($user_row=pg_fetch_object($user_qry_rs))
	{
	$loginname=$user_row->loginname;
		if($loginname==$user_select)
		{
		echo " <option value='$loginname'selected>$loginname</option>";
		}else
		{
		echo " <option value='$loginname'>$loginname</option>";
		}
	
	}
}
?>
      </select></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="font_style">&nbsp;</td>
    <td colspan="2" align="right" nowrap="nowrap" class="font_style"><strong>Password :</strong></td>
    <td colspan="2" nowrap="nowrap"  class="font_style"><input type="password" name="pass_txt" /></td>
    <td width="3%">&nbsp;</td>
  </tr>
  
  <tr>
    <td class="font_style" >&nbsp;</td>
    <td colspan="2"align="right" nowrap="nowrap" class="font_style"><strong>Re-Type Password :</strong></td>
    <td colspan="2" nowrap="nowrap" class="font_style"><input type="password" name="re_pass_txt" /></td>
    <td>&nbsp;</td>
  </tr>
  
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td colspan="3">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td width="11%">&nbsp;</td>
    <td colspan="3" align="center"> 
	<input type="submit" name="save_btn" id="save_btn" value="Save" class="btnstyle" onclick="return chk_values()"/><!--  -->
      <input type="submit" name="clr_btn" value="Clear" class="btnstyle" onclick="return clr()"/></td>
	<td>&nbsp;</td>
  </tr>
  <tr align="center">
    <td colspan="6" align="center">
  <div id="ShowChangePwdCtrls" style="display:none" align="center"> <!-- -->
		<table width="84%" align="center" border="0" class="table_bor_1">
			<tr>
			  <td width="4%" nowrap="nowrap" class="font_style" >&nbsp;</td>
			  <td width="16%" nowrap="nowrap" class="font_style" >&nbsp;</td>
			  <td width="26%" >&nbsp;</td>
			  <td width="25%" class="font_style" nowrap="nowrap">&nbsp;</td>
			  <td width="25%">&nbsp;</td>
			  <td width="4%">&nbsp;</td>
		    </tr>
			<tr>
			  <td class="font_style" nowrap="nowrap" >&nbsp;</td>
				<td class="font_style" nowrap="nowrap" >Current User </td>
			    <td ><input name="txtUser" type="text" id="txtUser" style="width:150px" value="<?php if($_SESSION['kelerpuser']) echo $_SESSION['kelerpuser']; ?>" readonly="yes"></td>
			    <td width="25%" class="font_style" nowrap="nowrap">Current Password </td>

		        <td width="25%"><input name="txtCurPwd" type="password" id="txtCurPwd" style="width:150px" /></td>
	          <td width="5%">&nbsp;</td>
			</tr>
			<tr>
			  <td class="font_style" nowrap="nowrap">&nbsp;</td>
			  <td class="font_style" nowrap="nowrap">New Password </td>
		      <td><input name="txtNewPwd" type="password" id="txtNewPwd" style="width:150px" /></td>
		      <td class="font_style" nowrap="nowrap">Re Enter New Password </td>
		      <td><input name="txtReNewPwd" type="password" id="txtReNewPwd" style="width:150px" /></td>
		      <td>&nbsp;</td>
			</tr>
			<tr>
			  <td>&nbsp;</td>
			  <td>&nbsp;</td>
		      <td>&nbsp;</td>
		      <td>&nbsp;</td>
	          <td align="left"><input name="btnChange" type="button" id="btnChange" value="Change" <?php print("onclick=\"return CheckPassWordsAndChange('$CurUId','$CurUserPwd');\""); ?> class="btnstyle"/>
	            <input name="btnedit" type="button" id="btnedit" value="Close" onclick="document.getElementById('ShowChangePwdCtrls').style.display = 'none';" class="btnstyle"/></td>
	          <td>&nbsp;</td>
			</tr>
			<tr>
			  <td colspan="6">&nbsp;</td>
		    </tr>
		</table>
  </div>	</td>
  </tr>
 </table>
<input type="hidden" name="hidUId" id="hidUId" <?php print("value=\"$UsId\"");?>/>
<br />
<br />
</form>

<?php
 msgalert($mes);
?>
</body>
</html>
