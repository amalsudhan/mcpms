<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("headermaster.php");

	$conn=dbconnect();
	if(isset($_POST['btnSave']))
	{
		$EntLimit=isset($_POST['txtNumNotices']) && $_POST['txtNumNotices'] ? $_POST['txtNumNotices'] : 0;
		if($EntLimit)
		{
			$SQR=pg_query($conn,"select * from kelerp.sysparms");

			if($SQR)
			{
				if(pg_num_rows($SQR))
				{//update
					$msg=UpdateQry($conn,"kelerp.sysparms","rowlimit=$EntLimit","");
				}
				else
				{//insert
					$msg=InsertQry($conn,"kelerp.sysparms","rowlimit","$EntLimit");
				}
			}
		}
	}
	
	$SQ="select rowlimit from kelerp.sysparms";
	$SQR=pg_query($conn,$SQ);
	if($SQR && pg_num_rows($SQR))
	{
		$rs=pg_fetch_object($SQR);
		if($rs->rowlimit) $nLimit=$rs->rowlimit;
		else $nLimit="";
	}
	else $nLimit="";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link type="text/css" rel="stylesheet" href="messtyle.css">
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<script type="text/javascript" src="../snccjsfns.js"></script>
<script type="text/javascript">
	function ValiMesLimit()
	{
		if(!document.getElementById("txtNumNotices").value)
		{
			alert("Please Enter the Limit");
			document.getElementById("txtNumNotices").focus();
			return false;
		}
		return true;
	}
</script>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<link type="text/css" rel="stylesheet" href="MessStyle.css" />
<title>LAW:: Parameters</title>
</head>
<body topmargin="0" bottommargin="0" leftmargin="0" rightmargin="0" bgcolor="#F1F8EF">
<form method="post" name="frm">

<?php
	//fnMsgPageOpen("../");
	MasterPageHeader("../");
	//mesmenu();

	$fColor="#800000";

	$fFace="Arial";
	$fSize="3";
	
	$Head="Parameters";
	$NumNotice="No. of Rows in a Page";
	//$NumChatMes="No. of Messages to be shown at a time in chat window";
	
?>
      <TABLE width="100%" height="430">
	    <TR>
		  <TD align="center" valign="top">
	<table border="0" width="100%">
		<tr>
			<td width="15%" align="left"></td>
			<td width="70%" align="center"><font class="mesHead"><u>PARAMETERS</u></font></td>
			<td width="15%">&nbsp;</td>
		</tr>
	  <tr> 
		<td height="30" colspan="2">&nbsp;</td>
	  </tr>
	</table>
				
                <table width="50%" border="0" cellspacing="1" cellpadding="1" align="center" class="table_bor_1">
                  <tr> </tr>
                  <tr>
                    <td height="45" colspan="2">&nbsp;</td>
                  </tr>
  <td align="right" width="60%"><?php print("<font face='$fFace' size='$fSize'>$NumNotice:&nbsp;</font>");?> </td>
      <td width="40%" align="left"><input type="text" name="txtNumNotices" id="txtNumNotices" <?php print("value='$nLimit'");?> 
						style="width:80px;" onkeypress="return numeric(event);" maxlength="4"/>
          <!--<input type="submit" name="btnSave" value="Save" onclick="return ValiMesLimit();"/> -->      <input type="submit" name="btnSave" class="buttons" value="Save" onclick="return ValiMesLimit();"/></td>
  </tr>
  
  <tr>
    <td height="45" colspan="2" align="center"><?php msgprint($msg);?></td>
  </tr>
                </table></TD>
	    </TR>
		<TR> 
			<TD valign="top" align="center">
				<table width="100%">
					<tr><td>&nbsp;</td></tr>
				</table>			</TD> 
		</TR>
	</TABLE>
<?php
	//fnMsgPageClose();
//msgprint($msg);
?>
</form>
</body>
</html>
