<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");

	$CurUsName=$_SESSION['kelerpuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	if($CurUsId)
	$CurUrDist=getAfield($conn,"district","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_DistId']=$CurUrDist;
	if($CurUsId)
	$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;


	$conn=dbconnect();
	
	
	$offtype=isset($_REQUEST['cbooffcat']) && $_REQUEST['cbooffcat'] ? $_REQUEST['cbooffcat'] : 0;//office category
	$off=isset($_POST['cbooff']) && $_POST['cbooff'] ? $_POST['cbooff'] : 0;//office
	$desigid=isset($_REQUEST['cbodesig']) && $_REQUEST['cbodesig'] ? $_REQUEST['cbodesig'] : 0;//office category
	$DeptId=isset($_POST['cboDept']) && $_POST['cboDept'] ? $_POST['cboDept'] : 0;
	$DeptName=isset($_POST['txtDept']) && $_POST['txtDept'] ? htmlentities($_POST['txtDept']) : "";
	$DeptSht=isset($_POST['txtDeptSht']) && $_POST['txtDeptSht'] ? htmlentities($_POST['txtDeptSht']) : "";
	
	$SecId=isset($_POST['cboSection']) && $_POST['cboSection'] ? $_POST['cboSection'] : 0;
	$SecName=isset($_POST['txtSection']) && $_POST['txtSection'] ? htmlentities($_POST['txtSection']) : "";
	$SecSht=isset($_POST['txtSectionSht']) && $_POST['txtSectionSht'] ? htmlentities($_POST['txtSectionSht']) : "";
	
	$SeatId=isset($_POST['cboSeat']) && $_POST['cboSeat'] ? $_POST['cboSeat'] : 0;
	$SeatName=isset($_POST['txtSeat']) && $_POST['txtSeat'] ? htmlentities($_POST['txtSeat']) : "";
	$SeatSht=isset($_POST['txtSeatSht']) && $_POST['txtSeatSht'] ? htmlentities($_POST['txtSeatSht']) : "";
	
   if(isset($_POST['btnDeptSave']))
     { 
	   $QryExsit=ChekRowExist($conn,"deptid","security.department","where lower(deptname)=lower('$DeptName') and offtype=$offtype and officeid=$off");
	   if($QryExsit)
	   {
	    $mes="Already Exists...";
	   }
	   else
	   {
		$DeptInd=getNextIndex($conn,"deptid","security.department");
		$mes=InsertQry($conn,"security.department","deptid,deptname,deptshort,offtype,officeid","$DeptInd,'$DeptName','$DeptSht',$offtype,$off");
	   }
     }
	 else 
	 if(isset($_POST['btnDeptEdit']))
	 {
	 	$mes=UpdateQry($conn,"security.department","deptname='$DeptName',deptshort='$DeptSht'","where deptid=$DeptId");
	 }
	 else if(isset($_POST['btnDeptDelete']))
	 {
		$QryExsit1=ChekRowExist($conn,"deptid","security.section","where deptid=$DeptId");
		$QryExsit2=ChekRowExist($conn,"deptid","security.seat","where deptid=$DeptId");
	 	if($QryExsit1 && $QryExsit2) $mes="Some data related to this department exists";
		else $mes=DeleteQry($conn,"security.department","where deptid=$DeptId");
	 }
	 else 
	 if(isset($_POST['btnSecSave']))
	 {
	   $QryExsit=ChekRowExist($conn,"sectionid","security.section","where lower(sectionname)=lower('$SecName') and  officeid=$off ");
	   if($QryExsit)
	   {
	    $mes="Already Exists...";
	   }
	   else
	   {
		$SecInd=getNextIndex($conn,"sectionid","security.section");
		$mes=InsertQry($conn,"security.section","sectionid,sectionname,secshort,officeid,deptid","$SecInd,'$SecName','$SecSht',$off,$DeptId");
	   }
	 }
	 else if(isset($_POST['btnSecEdit']))
	 {
	 	$mes=UpdateQry($conn,"security.section","sectionname='$SecName',secshort='$SecSht',officeid=$off","where sectionid=$SecId ");
	 }
	 else if(isset($_POST['btnSecDelete']))
	 {
		$QryExsit2=ChekRowExist($conn,"sectionid","security.seat","where sectionid=$SecId");
		if($QryExsit2) $mes="Some data related to this section exists"; 
		else $mes=DeleteQry($conn,"security.section","where sectionid=$SecId and officeid=$off");
	 }
	 else if(isset($_POST['btnSeatSave']))
	 {
	   $QryExsit=ChekRowExist($conn,"seatid","security.seat","where lower(seatname)=lower('$SeatName') and officeid=$off and sectionid=$SecId");
	   if($QryExsit)
	   {
	    $mes="Already Exists...";
	   }
	   else
	   {
		$SeatInd=getNextIndex($conn,"seatid","security.seat");
		$mes=InsertQry($conn,"security.seat","seatid,seatname,seatshort,officeid,sectionid,deptid,desigid","$SeatInd,'$SeatName','$SeatSht',$off,$SecId,$DeptId,$desigid");
	   }
	 }
	 else if(isset($_POST['btnSeatEdit']))
	 {
	 	$mes=UpdateQry($conn,"security.seat","seatname='$SeatName',seatshort='$SeatSht',officeid=$off,desigid=$desigid","where seatid=$SeatId ");
	 }
	 else if(isset($_POST['btnSeatDel']))
	 {
	 	$mes=DeleteQry($conn,"security.seat","where seatid=$SeatId and officeid=$off");
	 }
	 else $mes="";
	 
	 if($DeptId)
	 {
	  	$DeptShrtDes=getAfield($conn,"deptshort","security.department","where deptid=$DeptId");
	 	$DeptName=getAfield($conn,"deptname","security.department","where deptid=$DeptId");
	 }
	 if($SecId)
	 {
	   $SecShrtDes=getAfield($conn,"secshort","security.section","where sectionid=$SecId");
	   $SecName=getAfield($conn,"sectionname","security.section","where sectionid=$SecId");
	 }
	 if($SeatId)
	 {
	   $SeatSht=getAfield($conn,"seatshort","security.seat","where seatid=$SeatId");
	   $SeatName=getAfield($conn,"seatname","security.seat","where seatid=$SeatId");
	 }
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<!--<link type="text/css" rel="stylesheet" href="prmsstyle.css">
-->
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<title><?php echo $_SESSION['projname']; ?></title>
<script type="text/javascript" src="../js/snccjsfns.js"></script>
<script type="text/javascript" src="DeptAjax.js"></script>
<script type="text/javascript">
function check(fname,actionname)
{
	if(fname=="department")
	{
		if(actionname=="save")
		{
		    if(document.frm.cbooffcat.value==0)
			{
				alert("Please Select a Office Category");
				document.frm.cbooffcat.focus();
				return false;
			}
			else if(document.frm.cbooff.value==0)
			{
				alert("Please Select the Office");
				document.frm.cbooff.focus();
				return false;
			}
			else if(!document.frm.txtDept.value)
			{
				alert("Please Enter the Department Name");
				document.frm.txtDept.focus();
				return false;
			}
			else return true;
		}
		else if(actionname=="edit")
		{
			if(document.frm.cboDept.value==0)
			{
				alert("Please Select a Department");
				document.frm.cboDept.focus();
				return false;
			}
			else if(!document.frm.txtDept.value)
			{
				alert("Please Enter the Department Name");
				document.frm.txtDept.focus();
				return false;
			}
			else return true;
		}
		else if(actionname=="delete")
		{
			if(document.frm.cboDept.value==0)
			{
				alert("Please Select a Department");
				document.frm.cboDept.focus();
				return false;
			}
			else
			{
				var cfm=confirm("Do you want to delete?");
				if(cfm) return true;
				else return false;
			}
		}
		else if(actionname=="clear")
		{
			document.frm.cboDept.value=0;
			document.frm.txtDept.value="";
			document.frm.txtDeptSht.value="";
		}
		else return true;
	}
	else if(fname=="section")
	{
		if(actionname=="save")
		{
		    if(document.frm.cbooff.value==0)
			{
				alert("Please Select the Office");
				document.frm.cbooff.focus();
				return false;
			}
			else if(!document.frm.txtSection.value)
			{
				alert("Please Enter the Section Name");
				document.frm.txtSection.focus();
				return false;
			}
			else return true;
		}
		else if(actionname=="edit")
		{
			if(document.frm.cboSection.value==0)
			{
				alert("Please Select a Section");
				document.frm.cboSection.focus();
				return false;
			}
			else if(!document.frm.txtSection.value)
			{
				alert("Please Enter the Section Name");
				document.frm.txtSection.focus();
				return false;
			}
			else return true;
		}
		else if(actionname=="delete")
		{
			if(document.frm.cboSection.value==0)
			{
				alert("Please Select a Section");
				document.frm.cboSection.focus();
				return false;
			}
			else
			{
				var cfm=confirm("Do you want to delete?");
				if(cfm) return true;
				else return false;
			}
		}
		else if(actionname=="clear")
		{
			document.frm.cboSection.value=0;
			document.frm.txtSection.value="";
			document.frm.txtSectionSht.value="";
		}
		else return true;
	}
	else if(fname=="seat")
	{
		if(actionname=="save")
		{
		  /*  if(document.frm.cboSection.value==0)
			{
				alert("Please Select a Section");
				document.frm.cboSection.focus();
				return false;
			}
			else */if(!document.frm.txtSeat.value)
			{
				alert("Please Enter the Seat Name");
				document.frm.txtSeat.focus();
				return false;
			}
			else return true;
		}
		else if(actionname=="edit")
		{
			if(document.frm.cboSeat.value==0)
			{
				alert("Please Select a Seat");
				document.frm.cboSeat.focus();
				return false;
			}
			else if(!document.frm.txtSeat.value)
			{
				alert("Please Enter the Seat Name");
				document.frm.txtSeat.focus();
				return false;
			}
			else return true;
		}
		else if(actionname=="delete")
		{
			if(document.frm.cboSeat.value==0)
			{
				alert("Please Select a Seat");
				document.frm.cboSeat.focus();
				return false;
			}
			else
			{
				var cfm=confirm("Do you want to delete?");
				if(cfm) return true;
				else return false;
			}
		}
		else if(actionname=="clear")
		{
			document.frm.cboSeat.value=0;
			document.frm.txtSeat.value="";
			document.frm.txtSeatSht.value="";
		}
		else return true;
	}
	else return true;
}

/*function onChangeAction(fname,vid)
{
	if(fname=="department")
	{
	    var passchar=vid+"~"+document.frm.cbooff.value;
		getajaxdata(fname,passchar);
		document.frm.submit();
	    return true;
	}
	if(fname=="section")
	{
		var passchar=vid+"~"+document.frm.cbooff.value+"~"+document.frm.cboDept.value;
		getajaxdata(fname,passchar);
	}
	if(fname=="seat")
	{

		var passchar=vid+"~"+document.frm.cbooff.value+"~"+document.frm.cboSection.value;
		getajaxdata(fname,passchar);
	}
	
}
*/</script>
<style type="text/css">
<!--
.style1 {
	font-size: 14px;
	font-weight: bold;
	color: #990000;
	font-family: Arial, Helvetica, sans-serif;
}
-->
</style>
</head>

<body>
<form id="frm" name="frm" method="post" action="">
<?php
MasterPageHeader("../");
//if($CurUrOffType==1 || $CurUrDesig==1)//admin Designation is Administrator
//{
?>

<br/><br/><br/><br/><br/>
<table width="75%"class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
    <tr class="headerrow"> 
      <td colspan="11" align="center"><b>DEPT/SEC/SEAT DETAILS</b></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td height="25" nowrap="nowrap">&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td valign="bottom" class="font_style">&nbsp;</td>
      <td valign="bottom">&nbsp;</td>
      <td valign="bottom" class="font_style" >&nbsp;</td>
      <td colspan="4">&nbsp;</td>
    </tr>
    <tr>
      <td width="4%">&nbsp;</td> 
      <td width="11%" height="33" nowrap="nowrap" align="left" class="font_style">Office Category</td>
      <td width="21%" align="left"><select name="cbooffcat" id="cbooffcat" class="combo_small" onchange="submit(this.form);">
        <option value="0"></option>
        <?php
	  	  LoadCombo($conn,"security.officetype" ,"catid" ,"category",$offtype,''," order by catid");

	  ?>
      </select></td>
      <td width="1%">&nbsp;</td>
      <td width="15%" valign="bottom" class="font_style"><div align="center"><strong> 
        Name</strong></div></td>
      <td width="1%" valign="bottom">&nbsp;</td>
      <td width="15%" valign="bottom" class="font_style" ><div align="center"><strong>ShortDesc</strong></div></td>
      <td colspan="4">&nbsp;</td>
    </tr>
    <tr>
      <td class="font_style" >&nbsp;</td>
      <td class="font_style" >Office Name </td>
      <td><select name="cbooff" id="cbooff" class="combo_small" onchange="submit(this.form);">
        <option value="0"></option>
        <?php
	  	  //LoadCombo($conn,"kelerp.officetype" ,"catid" ,"category",$offtype,''," order by catid");
LoadCombo($conn,"security.officedetails" ,"officeid" ,"officename",$off," where officetypecode=$offtype","order by officeid");
	  ?>
      </select></td>
      <td>&nbsp;</td>
      <td align="center">&nbsp;</td>
      <td align="center">&nbsp;</td>
      <td align="center">&nbsp;</td>
      <td colspan="4" align="left" nowrap="nowrap">&nbsp;</td>
    </tr>
    
    <tr>
      <td class="font_style" >&nbsp;</td>
      <td class="font_style" >Designation</td>
      <td><select name="cbodesig" id="cbodesig" class="combo_small" onchange="submit(this.form);">
        <option value="0"></option>
        <?php
	  	  //LoadCombo($conn,"kelerp.officetype" ,"catid" ,"category",$offtype,''," order by catid");
LoadCombo($conn,"security.designation" ,"desigid" ,"designation",$desigid,"","order by desigid");
	  ?>
      </select></td>
      <td>&nbsp;</td>
      <td align="center">&nbsp;</td>
      <td align="center">&nbsp;</td>
      <td align="center">&nbsp;</td>
      <td colspan="4" align="left">&nbsp;</td>
    </tr>
    <tr>
      <td class="font_style" >&nbsp;</td>
      <td class="font_style" >Department</td>
      <td><select name="cboDept" id="cboDept" class="combo_small" onchange="submit('this.form')">
        <option value="0"></option>
        <?php
	     LoadCombo($conn,"security.department" ,"deptid" ,"deptname",$DeptId,"where officeid=$off","order by deptname");
	?>
      </select></td>
      <td>&nbsp;</td>
      <td align="center"><input name="txtDept" type="text" id="txtDept" style="width:130px"  value="<?php print($DeptName);?>"  onkeypress="return checkchar(event)" maxlength="30"/></td>
      <td align="center">&nbsp;</td>
      <td align="center"><input name="txtDeptSht" type="text" id="txtDeptSht" style="width:130px"  onkeypress="return checkchar(event)" <?php print("value='$DeptSht'");?>  maxlength="10"/></td>
      <td colspan="4" align="left"><div id="DispBtn4Dept">
        <?php
	  	if($DeptId)
		{?>
        <input name="btnDeptEdit" type="submit" id="btnDeptEdit" value="Edit"  onclick="return check('department','edit');" class="btnstyle"/>
        <input name="btnDeptDelete" type="submit" id="btnDeptDelete" value="Delete"  onclick="return check('department','delete');" class="btnstyle"/>
        <input name="btnDeptClear" type="submit" id="btnDeptClear" value="Clear"  onclick="return check('department','clear');" class="btnstyle"/>
        <?php }
		else
		{?>
        <input name="btnDeptSave" type="submit" id="btnDeptSave" value="Save"  onclick="return check('department','save');" class="btnstyle"/>
        <input name="btnDeptClear" type="submit" id="btnDeptClear" value="Clear"  onclick="return check('department','clear');" class="btnstyle"/>
        <?php }
	  ?>
      </div></td>
    </tr>
    <tr>
      <td class="font_style" >&nbsp;</td> 
      <td class="font_style" >Section</td>
      <td><select name="cboSection" id="cboSection" class="combo_small"  onchange="submit('this.form')">
        <option value="0"></option>
        <?php
		//$SecCond=" where officeid=$off";
		//if($DeptId) $SecCond.=" and deptid=$DeptId";
		if($DeptId) $SecCond.=" where deptid=$DeptId ";
	    LoadCombo($conn,"security.section","sectionid" ,"sectionname",$SecId,$SecCond,"order by sectionname");
	?>
     </select> </td>
      <td>&nbsp;</td>
      <td align="center"><input name="txtSection" type="text" id="txtSection" style="width:130px"  onkeypress="return checkchar(event)" <?php print(" value='$SecName'");?>  maxlength="30"/></td>
      <td align="center">&nbsp;</td>
      <td align="center"><input name="txtSectionSht" type="text" id="txtSectionSht" style="width:130px"  onkeypress="return checkchar(event)" <?php print(" value='$SecSht'");?> maxlength="10"/></td>
      <td colspan="4" align="left">
	  <div id="DispBtn4Sec">
	    <?php
	  	if($SecId)
		{?>
	    <input name="btnSecEdit" type="submit" id="btnSecEdit" value="Edit"  onclick="return check('section','edit');" class="btnstyle"/> <input name="btnSecDelete" type="submit" id="btnSecDelete" value="Delete"  onclick="return check('section','delete');" class="btnstyle"/> <input name="btnSecClear" type="submit" id="btnSecClear" value="Clear"  onclick="return check('section','clear');" class="btnstyle"/>
	    <?php }
		else
		{?>
	    <input name="btnSecSave" type="submit" id="btnSecSave" value="Save"  onclick="return check('section','save');" class="btnstyle"/> <input name="btnSecClear" type="submit" id="btnSecClear" value="Clear"  onclick="return check('section','clear');" class="btnstyle"/>
	    <?php }
	  ?>
	    </div>       </td>
    </tr>
    <tr>
      <td class="font_style" >&nbsp;</td> 
      <td class="font_style" >Seat</td>
      <td><select name="cboSeat" id="cboSeat" class="combo_small" onchange="submit('this.form')">
        <option value="0"></option> 
    <?php
	if($off && $DeptId && $SecId) $SeatCon=" where officeid=$off and deptid=$DeptId and sectionid=$SecId";
	if($off && $DeptId && !$SecId) $SeatCon=" where officeid=$off and deptid=$DeptId";
	if($off && !$DeptId && !$SecId) $SeatCon=" where officeid=$off";
	if(!$off && !$DeptId && !$SecId) $SeatCon=" ";
	//
		 //if($SecId) $SeatCon.=" where sectionid=$SecId and officeid is null";
		 LoadCombo($conn,"security.seat" ,"seatid" ,"seatname",$SeatId,$SeatCon,"");
	?>
     </select></td>
      <td>&nbsp;</td>
      <td align="center"><input name="txtSeat" type="text" id="txtSeat" style="width:130px"  onkeypress="return checkchar(event)" <?php print(" value='$SeatName'");?>  maxlength="30"/></td>
      <td align="center">&nbsp;</td>
      <td align="center"><input name="txtSeatSht" type="text" id="txtSeatSht" style="width:130px"  onkeypress="return checkchar(event)" <?php print(" value='$SeatSht'");?>  maxlength="10"/></td>
      <td colspan="4" align="left">
	  <div id="DispBtn4Seat">
	      <?php
	  	if($SeatId)
		{?>
	      <input name="btnSeatEdit" type="submit" id="btnSeatEdit" value="Edit"  onclick="return check('seat','edit');" class="btnstyle"/> <input name="btnSeatDel" type="submit" id="btnSeatDel" value="Delete"  onclick="return check('seat','delete');" class="btnstyle"/> <input name="btnSeatClear" type="submit" id="btnSeatClear" value="Clear"  onclick="return check('seat','clear');" class="btnstyle"/>
            <?php }
		else
		{?>
	      <input name="btnSeatSave" type="submit" id="btnSeatSave" value="Save"  onclick="return check('seat','save');" class="btnstyle"/> <input name="btnSeatClear" type="submit" id="btnSeatClear" value="Clear"  onclick="return check('seat','clear');" class="btnstyle"/>
            <?php }
	  ?>
	  </div>	  </td>
    </tr>
    <tr>
      <td>&nbsp;</td> 
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td colspan="4">&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td> 
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td width="13%">&nbsp;</td>
      <td width="3%">&nbsp;</td>
      <td width="8%">&nbsp;</td>
      <td width="8%">&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td> 
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td> 
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </table>

<?php
//}
//else msgalert("Permission Denied");?>

</form>

<?php
 msgalert($mes);
?>
</body>
</html>
