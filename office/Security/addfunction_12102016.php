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
	
 	$UsrTypeId=isset($_POST['cbousrfType']) && $_POST['cbousrfType'] ? $_POST['cbousrfType'] : 0;
	$UsrTypeName=isset($_POST['txtUsrType']) && $_POST['txtUsrType'] ? $_POST['txtUsrType'] : "";
	$Moduleid=isset($_POST['cbomodule']) && $_POST['cbomodule'] ? $_POST['cbomodule'] : 0;
	
	//////////////////////////////
	$flagfunc=1;
	/*$roleid=$_SESSION['user_role'];
	$functid=7;
	
	if($functid)
	{
		$sqlpr=pg_query($conn,"select * from security.privilagefunctions where privid=$roleid");
		$flagfunc=0;
		while($rolefn=pg_fetch_array($sqlpr))
		{
			$fnid=$rolefn['functionid'];
			if($fnid==$functid)
			{
				$flagfunc=1;
			}
		}
	
	}*/
	
	
	
	
	
	
	////////////////////////////////
	
	
	
	if(isset($_POST['btnSave']))
	{
		$QryExsit=ChekRowExist($conn,"functionid","security.functions","where lower(functionname)=lower('$UsrTypeName')");
		if($QryExsit) $mes="Already Exists...";
		else
		{
			$UsrTypeInd=getNextIndex($conn,"functionid","security.functions");		
			$mes=InsertQry($conn,"security.functions","functionid,functionname,moduleid","$UsrTypeInd,'$UsrTypeName',$Moduleid");
			if($mes==true)
			$mes="Saved Successfully";
			else
			$mes="Opeartion Failed!!!!!!";
		}
	}
	else if(isset($_POST['btnEdit']))
	{
	 	$mes=UpdateQry($conn,"security.functions","functionname='$UsrTypeName',moduleid=$Moduleid","where functionid=$UsrTypeId");
		if($mes==true)
			$mes="Updated Successfully";
			else
			$mes="Opeartion Failed!!!!!!";
	}
	else if(isset($_POST['btnDelete']))
	{
		$mes=DeleteQry($conn,"security.functions","where functionid=$UsrTypeId");
		if($mes==true)
			$mes="Deleted Successfully";
			else
			$mes="Opeartion Failed!!!!!!";
	}
	else
	{
		$mes="";
	}
	if($UsrTypeId)
	{
		$UsrTypeName=getAfield($conn,"functionname","security.functions","where functionid=$UsrTypeId");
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
		if(!document.frm.txtUsrType.value)
		{
			alert("Please Enter function name");
			document.frm.txtUsrType.focus();
			return false;
		}
		else return true;
	}
	else if(actionname=="edit")
	{
		if(document.frm.cbousrfType.value==0)
		{
			alert("Please Select a function");
			document.frm.cbousrfType.focus();
			return false;
		}
		else if(!document.frm.txtUsrType.value)
		{
			alert("Please Select a function");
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
<?php
if($flagfunc)
{
?>
<table width="55%" border="0" align="center"><!-- class="table_bor_1"-->
  <tr>
    <td align="center" ><table width="100%" class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
      <tr class="headerrow">
        <td colspan="9" align="center"><b>ADD FUNCTION</b> </td>
      </tr>
      <tr>
        <td width="8%">&nbsp;</td>
        <td height="25" colspan="2">Select Module </td>
        <td width="2%">&nbsp;</td>
        <td width="16%" valign="bottom" class="font_style"><select name="cbomodule" id="cbomodule" class="combo_small"  >
          <!--onchange="return onChangeAction('department',this.value)"-->
          <option value="0"></option>
          <?php
	     LoadCombo($conn,"system.modulemaster" ,"id" ,"modulename",$Moduleid," where id in(select moduleid from system.activemodules where activeflag=1)","order by id");
	?>
        </select>        </td>
        <td colspan="4">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" nowrap="nowrap" class="font_style">Select Functions for Update </td>
        <td width="16%"><select name="cbousrfType" id="cbousrfType" class="combo_small"  onchange="return getusertype();"><!--onchange="return onChangeAction('department',this.value)"-->
            <option value="0"></option>
            <?php
	     LoadCombo($conn,"security.functions" ,"functionid" ,"functionname",$UsrTypeId,"","order by functionname asc");
	?>
        </select></td>
        <td>&nbsp;</td>
        <td align="center"><input name="txtUsrType" type="text" id="txtUsrType" style="width:130px"  value="<?php print($UsrTypeName);?>"  onkeypress="return checkchar(event)" maxlength="25"/></td>
        <td colspan="4" align="left" nowrap="nowrap"></td>
      </tr>
      <tr>
        <td class="font_style" >&nbsp;</td>
        <td width="8%" class="font_style" >&nbsp;</td>
        <td colspan="3"></td>
        <td colspan="4" align="left">&nbsp;</td>
      </tr>
      <tr>
        <td class="font_style" >&nbsp;</td>
        <td class="font_style" >&nbsp;</td>
        <td colspan="7" align="center"><div id="DispBtn">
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
      <tr>
        <td>&nbsp;</td>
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
