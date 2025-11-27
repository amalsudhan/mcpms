<?php
	 if(!isset($_SESSION))  session_start();
	include("commonfns.php");
	include("headermaster.php");
	$conn=dbconnect();	
	
	
	$CurUsName=$_SESSION['kelerpuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	if($CurUsId)$CurUrDist=getAfield($conn,"district","kelerp.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_DistId']=$CurUrDist;
	if($CurUsId)$CurUrOffi=getAfield($conn,"offid","kelerp.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;
	if($CurUsId)$CurUrOfftype=getAfield($conn,"officetypecode","kelerp.officedetails","where officeid=$CurUrOffi");
	
 	$UsrTypeId=isset($_POST['cbousrfType']) && $_POST['cbousrfType'] ? $_POST['cbousrfType'] : 0;
	$UsrTypeName=isset($_POST['txtUsrType']) && $_POST['txtUsrType'] ? $_POST['txtUsrType'] : "";
	
	if(isset($_POST['btnSave']))
	{
		$QryExsit=ChekRowExist($conn,"usertypeid","kelerp.userprevilege","where lower(usertype)=lower('$UsrTypeName')");
		if($QryExsit) $mes="Already Exists...";
		else
		{
			$UsrTypeInd=getNextIndex($conn,"usertypeid","kelerp.userprevilege");		
			$mes=InsertQry($conn,"kelerp.userprevilege","usertypeid,usertype","$UsrTypeInd,'$UsrTypeName'");
		}
	}
	else if(isset($_POST['btnEdit']))
	{
	 	$mes=UpdateQry($conn,"kelerp.userprevilege","usertype='$UsrTypeName'","where usertypeid=$UsrTypeId");
	}
	else if(isset($_POST['btnDelete']))
	{
		$mes=DeleteQry($conn,"kelerp.userprevilege","where usertypeid=$UsrTypeId");
	}
	else
	{
		$mes="";
	}
	if($UsrTypeId)
	{
		$UsrTypeName=getAfield($conn,"usertype","kelerp.userprevilege","where usertypeid=$UsrTypeId");
	}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<!--<link type="text/css" rel="stylesheet" href="prmsstyle.css">-->
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<title>LAW :: Administration - Add User Privilege</title>
<script type="text/javascript" src="../snccjsfns.js"></script>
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
		document.getElementById("DispBtn").innerHTML="<input name=\"btnSave\" type=\"submit\" id=\"btnSave\" value=\"Save\"  onclick=\"return check('save');\" class=\"btnstyle\"/> <input name=\"btnClear\" type=\"button\" id=\"btnClear\" value=\"Clear\"  onclick=\"return check('clear');\" class=\"btnstyle\"/>";
		
	}
}
function getusertype()
 { 
	 if(document.frm.cbousrfType.value!=0)
	 {
		  document.frm.txtUsrType.value=document.frm.cbousrfType.options[document.frm.cbousrfType.selectedIndex].text;
		  document.getElementById("DispBtn").innerHTML="<input name=\"btnEdit\" type=\"submit\" id=\"btnEdit\" value=\"Edit\"  onclick=\"return check('edit');\" class=\"btnstyle\"/> <input name=\"btnDelete\" type=\"submit\" id=\"btnDelete\" value=\"Delete\"  onclick=\"return check('delete');\" class=\"btnstyle\"/> <input name=\"btnClear\" type=\"button\" id=\"btnClear\" value=\"Clear\"  onclick=\"return check('clear');\" class=\"btnstyle\"/>";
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
	     LoadCombo($conn,"kelerp.userprevilege" ,"usertypeid" ,"usertype",$UsrTypeId,"","order by usertype");
	?>
        </select></td>
        <td>&nbsp;</td>
        <td align="left">&nbsp;</td>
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
            <input name="btnEdit" type="submit" id="btnEdit" value="Edit"  onclick="return check('edit');" class="btnstyle"/>
          <input name="btnDelete" type="submit" id="btnDelete" value="Delete"  onclick="return check('delete');" class="btnstyle"/>
          <input name="btnClear" type="submit" id="btnClear" value="Clear"  onclick="return check('clear');" class="btnstyle"/>
            <?php }
		else
		{?>
            <input name="btnSave" type="submit" id="btnSave" value="Save"  onclick="return check('save');" class="btnstyle"/>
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
 msgalert($mes);
?>
</body>
</html>
