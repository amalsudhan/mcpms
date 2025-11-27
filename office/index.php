<?php if(!isset($_SESSION)) session_start();
$ClientIp=$_SERVER['REMOTE_ADDR'];

$_SESSION['scrX']=800;
$_SESSION['scrY']=600;
if(isset($_POST['txtScreenX']))
	$_SESSION['scrX']=$_POST['txtScreenX'];
if(isset($_POST['txtScreenY']))
	$_SESSION['scrY']=$_POST['txtScreenY'];
	$_SESSION['user_role']='0';
include("Functions/commonfns.php");
$conn=dbconnect();
$proj_name=getAfield($conn,"projectname","system.bannermaster","");
$_SESSION['projname']=$proj_name;
$msg="";
if(isset($_POST['txtLogin']) && ($_POST['txtPassword']))
{  $curtime=time();
	$name=$_POST['txtLogin'];
	$pword=$_POST['txtPassword'];
	$pwor=md5($pword);//sha1(crc32(md5(base64_decode())))
	//print "passss===".$pwor;
	$sel=ChekRowExist($conn,"loginname","security.userdetails","where loginname='$name' and pasword='$pwor' and userstatus=1");
	if($sel)
	{  
	   $_SESSION['kelerpuser']=$name;
	   $roleid=getAfield($conn,"userprivilage","security.userdetails","where loginname='$name'");
	   $_SESSION['user_role']=$roleid;
	   $Cuid=getCurUserId();	  
	   $m=UpdateQry($conn,"security.userdetails","useronline='t',lastlogintime=$curtime","where userid=$Cuid");	   
	   $officetype=getAfield($conn,"officetypecode","security.officedetails","where ipaddress='$ClientIp' and status='1'");
	   $officeid=getAfield($conn,"officeid","security.officedetails","where ipaddress='$ClientIp' and status='1'");
	   if(!$officetype)$officetype=0;
	   if(!$officeid)$officeid=0;
	  $_SESSION['office_type']=$officetype;
	  $_SESSION['office_id']=$officeid;
	   
	    if($officetype)
		{
			$res=InsertQry($conn,"security.login_details","userid, client_ip, office_type,office_id,role_id,login_status,login_time","$Cuid,'$ClientIp',$officetype,$officeid,$roleid,1,'$curtime'");
			
			print("<meta http-equiv='refresh' content='0;url=System/home.php'>");	
		}
		else if($roleid==1000)
		{
			$res=InsertQry($conn,"security.login_details","userid, client_ip,role_id,login_status,login_time","$Cuid,'$ClientIp',$roleid,1,'$curtime'");
			print("<meta http-equiv='refresh' content='0;url=System/home.php'>");	
		}		
		else
		{
			$res=InsertQry($conn,"security.login_details","userid, client_ip, role_id,login_status,login_time","$Cuid,'$ClientIp',$roleid,2,'$curtime'");
			$msg='Invalid Login Please Contact System Administrator';
		}
	}
	else
	{
		$res=InsertQry($conn,"security.login_details"," client_ip, login_status","'$ClientIp',3");
		$msg='Invalid User Name Or Password';
	}
}
?> 

<!---Page desgined and developed by AKhil---->
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Login Page</title>
<script type="text/javascript">
function capLock(e){
 kc = e.keyCode?e.keyCode:e.which;
 sk = e.shiftKey?e.shiftKey:((kc == 16)?true:false);
 if(((kc >= 65 && kc <= 90) && !sk)||((kc >= 97 && kc <= 122) && sk))
  document.getElementById('divMayus').style.visibility = 'visible';
 else
  document.getElementById('divMayus').style.visibility = 'hidden';
}
 function Logincheck()

  {
	if(document.frm.txtLogin.value=="")
	{
		alert("Please Enter the Username");
		document.frm.txtLogin.focus();
		return false;
	}
	else if(document.frm.txtPassword.value=="")
	{
		alert("Please Enter Password ");
		document.frm.txtPassword.focus();
		return false;
	}
	
	else
	{
	
   return true;
	}
}
</script>
<style type="text/css">

#login-box {

	width:333px;
	height: 352px;
	padding: 58px 76px 0 76px;
	color: #ebebeb;
	font: 12px Arial, Helvetica, sans-serif;
	margin-left:50%;
	background: url(images/login-box-backg.png) no-repeat left top;
	
}

#login-box img {
	border:none;
	}

#login-box h2 {
	padding:0;
	margin:0;
	color: #009900;
	font: bold 44px "Calibri", Arial;
}


#login-box-name {
	float: left;
	display:inline;
	width:80px;
	text-align: right;
	padding: 14px 10px 0 0;
	margin:0 0 7px 0;
}

#login-box-field {
	float: left;
	display:inline;
	width:230px;
	margin:0;
	margin:0 0 7px 0;
}


.form-login  {
	width: 205px;
	padding: 10px 15px;
	border: 1px solid #009933;
	
	border-radius:15px;
	background-color:#009933;
	font-size: 14px;
	font-weight:bold;
	color: #FFFFFF;
	
	
}
.form-login:focus 
{
background-color:#33CC66;
}


.login-box-options  {
	clear:both;
	padding-left:87px;
	font-size: 11px;
	color:#000000;
}

.login-box-options a {
	color: #ebebeb;
	font-size: 11px;
}
.buttons
{
background-image:url(images/login-btn.png);
 margin-left:90px;
 border:0px;
 color:#FFFFFF;
 width:103px;
 height:42px;
 border-bottom-left-radius:9px;
 border-bottom-right-radius:9px;
 border-top-left-radius:9px;
border-top-right-radius:9px;
border-right-color:#508EE1;
cursor:pointer;
}
#outer
{
width:100%;
height:450px;
background-color:#00CC99;
/*background: linear-gradient(#5CAFFF,#FFFFFF);*/
margin-top:5%;
-webkit-box-shadow: -13px 11px 5px 0px rgba(0,0,0,0.46);
-moz-box-shadow: -13px 11px 5px 0px rgba(0,0,0,0.46);
box-shadow: -13px 11px 5px 0px rgba(0,0,0,0.46);
}
#leftbox
{
width:50%;
height:auto;
margin-top:0%;
font-family:Verdana, Arial, Helvetica, sans-serif;
color:#FFFFFF;
font-size:36px;
}
#apply
{

 
}
#apply a
{
text-decoration:none;
color:#FFFFFF;
}
#apply a:hover
{
color:#CCCCCC;
}
.style25 {font-size: 24px;color:#FFFFFF; font-family:Verdana, Arial, Helvetica, sans-serif;}
.style26 {font-size: 14px;color:#FFFFFF; font-family:Verdana, Arial, Helvetica, sans-serif;}
.buttonp {
  display: inline-block;
  vertical-align: top;
  position: relative;
  overflow: hidden;
  min-width: 96px;
  line-height: 46px;
  padding: 0 24px;
  font-size: 14px;
  color: white;
  text-align: center;
  text-decoration: none;
  text-shadow: 0 1px #154c86;
  background-color: #247edd;
  background-clip: padding-box;
  border: 1px solid;
  border-color: #1c65b2 #18589c #18589c;
  border-radius: 4px;
  -webkit-box-shadow: inset 0 1px rgba(255, 255, 255, 0.4), 0 1px 2px rgba(0, 0, 0, 0.2);
  box-shadow: inset 0 1px rgba(255, 255, 255, 0.4), 0 1px 2px rgba(0, 0, 0, 0.2);
  background-image: -webkit-linear-gradient(top, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0) 50%, rgba(0, 0, 0, 0.12) 51%, rgba(0, 0, 0, 0.04));
  background-image: -moz-linear-gradient(top, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0) 50%, rgba(0, 0, 0, 0.12) 51%, rgba(0, 0, 0, 0.04));
  background-image: -o-linear-gradient(top, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0) 50%, rgba(0, 0, 0, 0.12) 51%, rgba(0, 0, 0, 0.04));
  background-image: linear-gradient(to bottom, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0) 50%, rgba(0, 0, 0, 0.12) 51%, rgba(0, 0, 0, 0.04));
}
.buttonp:before {
  content: '';
  position: absolute;
  top: -25%;
  bottom: -25%;
  left: -20%;
  right: -20%;
  border-radius: 50%;
  background: transparent;
  -webkit-box-shadow: inset 0 0 38px rgba(255, 255, 255, 0.5);
  box-shadow: inset 0 0 38px rgba(255, 255, 255, 0.5);
}
.buttonp:hover {
  background-color: #1a74d3;
  border-color:#1a74d3;
}
.buttonp:active {
  color: rgba(255, 255, 255, 0.9);
  text-shadow: 0 -1px #154c86;
  background: #1f71c8;
  border-color: #113f70 #154c86 #1c65b2;
  -webkit-box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.2), 0 1px rgba(255, 255, 255, 0.4);
  box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.2), 0 1px rgba(255, 255, 255, 0.4);
  background-image: -webkit-linear-gradient(top, #1a5da5, #3a8be0);
  background-image: -moz-linear-gradient(top, #1a5da5, #3a8be0);
  background-image: -o-linear-gradient(top, #1a5da5, #3a8be0);
  background-image: linear-gradient(to bottom, #1a5da5, #3a8be0);
}
.buttonp:active:before {
  top: -50%;
  bottom: -125%;
  left: -15%;
  right: -15%;
  -webkit-box-shadow: inset 0 0 96px rgba(0, 0, 0, 0.2);
  box-shadow: inset 0 0 96px rgba(0, 0, 0, 0.2);
}
.error{
font-family:Arial, Helvetica, sans-serif;
font-size:11px;
font-weight:bold;
color:#F71C30;
}
.disps{
font-family:Arial, Helvetica, sans-serif;
font-size:11px;
font-weight:bold;
color:#FFFFFF;

}
.hid{
font-family:Arial, Helvetica, sans-serif;
font-size:11px;
font-weight:bold;
color:#00CC99;

}
</style>

</head>

<body bgcolor="#FFF">
<form id="frm" name="frm" method="post" action="">
<div id="outer">
  <table width="100%" border="0">
    <tr>
      <td align="center">&nbsp;<img src="images/medicalcollage.png" height="352px" width="474px" border="5px"  style="border-color:#009900;"/>
      </a></td>
      <td align="center"><div id="login-box" align="right" style="margin-top:0%;margin-left:-10%;">

<div align="left">
<H2>MCPMS</H2>
<font color="#009900" size="3">Pharmacy Management System</font>
</div>
<br />
<br />
<div class="error" align="center"> <?php if($msg) print($msg)?></div>
<div id="login-box-name" style="margin-top:20px;color:#000000; font-weight:bold;">User Name:</div><div id="login-box-field" style="margin-top:20px;">
<input name="txtLogin" id="txtLogin" class="form-login"  size="30" maxlength="20" onkeypress="return checkchar(event)" /></div>
<div id="login-box-name" style="color:#000000; font-weight:bold;">Password:</div><div id="login-box-field">
<input name="txtPassword" id="txtPassword" type="password" class="form-login"size="30" maxlength="20" onkeypress="capLock(event)"/></div>
<br />
<span class="login-box-options" id="divMayus" style="visibility:hidden;margin-left:10%;float:left;"><img src="images/alert.png" style="MARGIN-TOP:1%;" /> Caps Lock is on</span>
<br />

<br />
<br />

    <input type="submit" name="login" id="login" value="" class="buttons" onClick="return Logincheck();" />
<!--<img src="imagesv2/login-btn.png" width="103" height="42" style="margin-left:90px;" name="Login" value="Login" onClick="return check();" />-->
</div><div align="left">
<table border="0">
<tr><td class="disps" >
Designed & Developed by</td>
<td> 
<img src="images/Keltron.png" width="60" height="20" />
</td>
<td class="hid"><?php echo 'ip '.$ClientIp; ?></td></tr>
</table>
</div></td>
    </tr>
  </table>
</div>

</form>
</body>
</html>
