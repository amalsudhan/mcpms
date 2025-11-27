<?php if(!isset($_SESSION)) session_start();
echo 'ip '.$ClientIp=$_SERVER['REMOTE_ADDR'];
  echo $curtime=time();
 ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><head>
<?php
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
{  
$curtime=time();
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
	   echo $officetype=getAfield($conn,"officetypecode","security.officedetails","where ipaddress='$ClientIp' and status='1'");
	   $officeid=getAfield($conn,"officeid","security.officedetails","where ipaddress='$ClientIp' and status='1'");
	   if(!$officetype)$officetype=0;
	   if(!$officeid)$officeid=0;
	   $_SESSION['office_type']=$officetype;
	   $_SESSION['office_id']=$officeid;
	   
	  if($officetype)
		{
			$res=InsertQry($conn,"security.login_details","userid, client_ip, office_type,office_id,role_id,login_status,login_time","$Cuid,'$ClientIp',$officetype,$officeid,$roleid,1,'$curtime'");
			
			//print("<meta http-equiv='refresh' content='0;url=System/home.php'>");	
		}
		else if($roleid==1000)
		{
			$res=InsertQry($conn,"security.login_details","userid, client_ip,role_id,login_status,login_time","$Cuid,'$ClientIp',$roleid,1,'$curtime'");
			//print("<meta http-equiv='refresh' content='0;url=System/home.php'>");	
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

<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title><?php echo $proj_name; ?></title>
<link href="css/stylelog.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="css/dynamic.css" type="text/css">
<link rel="stylesheet" href="css/login.css" type="text/css">
</head><body id="public" class="login firefox" onload="document.frm.txtLogin.focus();">
<script language="javascript">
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
.hdfons
{
font-family:Arial, Helvetica, sans-serif;
font-size:13px;
font-weight:bold;
color:#000099;


}
.error{
font-family:Arial, Helvetica, sans-serif;
font-size:11px;
font-weight:bold;
color:#F71C30;


}
</style>
<div id="overlay"></div>
<div id="lightbox" class="done" style="visibility: visible; margin-top: -212px;">
<div id="lbContent" class="clearfix">
<form id="loginForm" name="frm" action="" method="post">
<div class="info">
<h2><?php echo $proj_name.$curtime; ?></h2>
<div>Please log in.</div>
</div>
<ul>
<li>
<div>
<label class="desc" for="email">Username</label>
<input gtbfieldid="1" id="txtLogin" name="txtLogin" class="field text large" type="text" placeholder="Username" >
</div>
</li>
<li>
<div>
<label class="desc" for="password">Password</label>
<input id="txtPassword" name="txtPassword" class="field text large" value="" type="password" placeholder="Password"></div>
</li>

<li >
<button type="submit" id="login" class="button" name="login" onclick="return Logincheck()" title="Login Please">
<img src="css/door_in.png" alt=""> Login</button>
<a href="login.php" class="negative button"><img src="css/cross.png" alt=""><font color="#000000">Cancel</font></a></li>
</ul>
<h5 class="error">
 <?php if($msg) print($msg)?></h5>
 <br>
 <br>
 <div align="left" style="color:#000000; font-weight:bold; font-size:9px; " >
 <img src="images/keltron.jpg" width="14" height="13"/>&nbsp;Designed & Developed by KELTRON</div>
<!-- <a href="#" title="Don't worry, 
we'll get you a new one.">
<font color="#0000FF">Forget your password?</font></a>
<a href="#" title="Read our Login FAQ" target="_blank">
<font color="#0000FF">Login FAQ</font></a> -->
</form>  
<br>
<br>
<div id="noaccount">
<a href="#">
 <br>
<img src="images/medicalcollage.png" width="350px" height="210px"><br>

<br>
<div><font class="hdfons"><?php //echo $proj_name; ?></font></div>
<br>
</a></div> 
  
<noscript>
<style type="text/css">
#lightbox form, #noaccount{display:none;}
#lightbox {visibility:visible !important}
</style>
<h2 class="error">Oh no!  needs JavaScript!</h2>
<h3>Sorry,  Admin interface can only work on a JavaScript enabled browser.</h3>
</noscript>
</div>
</div>

</body></html>