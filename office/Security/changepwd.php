<?php
session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
$uid=getCurUserId();
$conn=dbconnect();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Change Pwd</title>
<link type="text/css" rel="Stylesheet" href= "../css/nccstyle.css">
</head>
<body class="body">

<?php 
if($_POST['submit'])
{
	$oldpwd1=$_POST['oldpwd'];
    $password1=$_POST['newpwd'];
	
	$oldpwd=md5($oldpwd1);
	$password=md5($password1);
	
	$pwd=getAfield($conn,"pasword","security.userdetails","where userid='$uid' ");
	if($pwd==$oldpwd)
	{
	$updqr="update security.userdetails set pasword='$password' where userid='$uid' ";
	$wresult =pg_query($conn,$updqr);
	//echo "Password changed successfully";
	print("<script>alert('Password changed successfully');</script>");
	}
	else 
	{
	//echo "Please check your old password";
	print("<script>alert('Please check your old password');</script>");
	}
}
?>

<script>
function validate()
{
	if(document.form1.oldpwd.value == "")
	{
		alert("Enter Old Password !!");
		document.form1.oldpwd.focus();
		return false;
	}
	else if(document.form1.newpwd.value == "")
	{
		alert("Enter New Password !!");
		document.form1.newpwd.focus();
		return false;
	}
	else if(document.form1.newpwd.value.length < 6)
	{
		alert("The Password must be atleast 6 character in length..!!");
		document.form1.newpwd.value="";
		document.form1.confirmpwd.value="";
		document.form1.newpwd.focus();
		return false;
	}
	else if(document.form1.confirmpwd.value == "")
	{
		alert("Confirm New Password  !!");
		document.form1.confirmpwd.focus();
		return false;
	}	
	else
	{
		return true;
	}
}
function rtppass_validation(rtp_pass)
{
	var pass = document.form1.newpwd.value;
	if(rtp_pass!=pass)
	{
		alert("Check Password");
		document.form1.confirmpwd.value = "";
		document.form1.confirmpwd.focus();
		return false;
	}
	return true;
}
</script>
<form  name="form1" method="post" action="">
<table width="60%" align="center">
<tr>
<td width="693" valign="top">
<table  width="423" height="162" class="table_bor_1" cellpadding="3" cellspacing="3" border="0"> 
<tr class="darker">

<td width="112" height="56" align="right" class="offiStyle">Old password</td>
<td width="290" align="left"><input type="password" name="oldpwd" id="oldpwd"></td>
</tr>
<tr><td colspan="" class="offiStyle" align="right">New password</td><td align="left"><input type="password" name="newpwd" id="newpwd" /></td></tr>
<tr><td colspan="" class="offiStyle" align="right">Confirm password</td><td align="left"><input type="password" name="confirmpwd" id="confirmpwd" onChange="return rtppass_validation(this.value);"/></td></tr>
<tr class="darker">
  <td></td>
  <td><input type="submit" name="submit" id="submit" value="Change" class="button" onClick="return validate();">
  <button type="button" class="button" onclick="javascript:window.close()">Close</button></td>
</tr>
</table> 
</td>
</tr>
</table>
</form>
</body>
</html>