<?php
	if(!isset($_SESSION))  session_start();
	include("commonfns.php");	
	include("getcommonfunctions.php");	
	include("../System/headermaster.php");//General/General/
	$conn=dbconnect();
	//echo 'kelerpuser======'.$_SESSION['kelerpuser'];
	if($_SESSION['kelerpuser'])
	$_SESSION['userid']=$_SESSION['kelerpuser'];
	else
	$_SESSION['kelerpuser']=0;
	
	$_SESSION['usercat']=1;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<link type="text/css" rel="stylesheet" href="css/nccstyle.css">

<style>
.main {
width:100%;
border:1px solid 9A9A9C;
}
.month {
background-color:#616161;
font:bold 12px verdana;
color:white;
}
.daysofweek {
background-color:gray;
font:bold 12px verdana;
color:white;
}
.days {
font-size: 12px;
font-family:verdana;
color:black;
background-color:#B4C6EA;
padding: 2px;
}
.days #today{
font-weight: bold;
color: red;
}
.font0
{
font-family:Arial, Helvetica, sans-serif;
font-size:12px;
color:#000000;

}
</style>
</head>
<body  topmargin="0" leftmargin="0" rightmargin="0">
<form method="post" name="frm1">
<?php
	MasterPageHeader("../");
?>

</form>
</body>
</html>