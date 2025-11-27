<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");	
	include("headermaster.php");
	$conn=dbconnect();
	
	if($_SESSION['kelerpuser'])
     $_SESSION['userid']=$_SESSION['kelerpuser'];
	else
	$_SESSION['kelerpuser']=0;
	
	$_SESSION['usercat']=1;
	$CurUsId=getCurUserId();
		//print $_SESSION['office_id'];
?>

   

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<link type="text/css" rel="stylesheet" href="../Messaging/messtyle.css">
<style type="text/css">
.fyle { font-size: 12px; font-weight: normal; font-family:Arial, Helvetica, sans-serif;}
.sugfyle { font-size: 12px; font-weight: bold; font-family:Arial, Helvetica, sans-serif; color:#009999;}
.sug { font-size: 11px; font-weight: normal; font-family:Arial, Helvetica, sans-serif; color:#000000;}

.pwdfyle { font-size: 18px; font-weight: bold; font-family:Arial, Helvetica, sans-serif; color:#006633;}
.style24 {
	font-size: large;
	font-weight: bold;
}
.style27 {
	font-size: medium;
	font-style: italic;
}
.style28 {font-size: medium; font-weight: bold; }
.mesHead { font-size: 12px; font-weight: bold; font-family:Arial, Helvetica, sans-serif; color:#660000;}
</style>
</head>
<body  topmargin="0" leftmargin="0" rightmargin="0"  >
<?php

		$counter_index=$_SESSION['office_id'];
		?>
		<table width="50%" align="center" border="0">
<tr>
<td width="100%" height="47" valign="top" >Select Shift
<select name="CboAddlSeat" id="CboAddlSeat" class="combo_small">
          <option value="0"></option>
    <?php
	      $Cond="where seatid in(select addlseatid from parameters.addlseat where userid=$usrid) ";
		 LoadCombo($conn,"parameters.seat","seatid","seatname","",$Cond,"order by seatid");
	?>
 </select>
<label>
<input type="submit" name="Submit" value="Save" />
</label></td>
</tr>
</table>
	
</body>
<script>
function discussion_start()
{
		document.getElementById("disc_box").style.display="";
		document.getElementById("logo_box").style.display="none";
}
function discussion_close()
{
		document.getElementById("disc_box").style.display="none";
		document.getElementById("logo_box").style.display="";
}
</script>
</html>

