<?php
if(!isset($_SESSION)) session_start();
?>
<html>
<?php
$_SESSION['scrX']=800;
$_SESSION['scrY']=600;
?>

<head>
<title>Law Automation System</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
</head>
<script>
function showpage()
{	
	document.frm.txtScreenX.value=screen.width;
	document.frm.txtScreenY.value=screen.height;
	document.frm.action="../login.php";
	document.frm.submit();
	return true;
}
</script>
<body onLoad="showpage()"  topmargin="0" rightmargin="0" leftmargin="0" bgcolor="#F1F8EF">
<form name="frm"  method="post">
  <table width="100%" height="175" border="0" cellpadding="0" cellspacing="0">
    <tr > 
      <td width="10%" height="0%" rowspan="4" align="left" valign="top"></td>
    </tr>
    <tr> 
	<?php
		//unset($_SESSION['officeid']);
	 ?>
      <td width="80%" height="40%" align="center" valign="bottom">
      <input type="hidden"  name="txtScreenX">
        <input type="hidden" name="txtScreenY"> </td>
    </tr>
  </table>
</form>
</body>
</html>
