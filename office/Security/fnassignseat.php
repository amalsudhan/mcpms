<?php
	 if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
	include("privilegeclass.php");
	$conn=dbconnect();	
	
	
	$CurUsName=$_SESSION['kelerpuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	if($CurUsId)$CurUrDist=getAfield($conn,"district","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_DistId']=$CurUrDist;
	if($CurUsId)$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;
	if($CurUsId)$CurUrOfftype=getAfield($conn,"officetypecode","security.officedetails","where officeid=$CurUrOffi");
	
	$Functionid=isset($_POST['cboFn']) && $_POST['cboFn'] ? $_POST['cboFn'] : 0;
	$Moduleid=isset($_POST['cbomodule']) && $_POST['cbomodule'] ? $_POST['cbomodule'] : 0;
	$SeatId=isset($_POST['cboSeat']) && $_POST['cboSeat'] ? $_POST['cboSeat'] : 0;
	$officeId=isset($_POST['cbooffice']) && $_POST['cbooffice']? $_POST['cbooffice'] : 0;
	$HdnId=isset($_REQUEST['hdnindex']) && $_REQUEST['hdnindex'] ? $_REQUEST['hdnindex'] : 0;
    $cdate=date('Y-m-d');
	if(isset($_POST['btnSave']))
	{
		$rarr=$_POST['checkbox'];
		$assignseatobj=new FunctionAssignSeat($SeatId,$officeId,$Moduleid,$CurUsId,$rarr);
		$mes=$assignseatobj->AssignfunctionSeat();
	}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<!--<link type="text/css" rel="stylesheet" href="prmsstyle.css">-->
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<title>LAW :: Administration - Function Assign to seat</title>
<script type="text/javascript" src="../js/snccjsfns.js"></script>
<script type="text/javascript">
function check(actionname)
{
      var chk = document.getElementsByName('checkbox[]');
	  var len = chk.length;
	    var has_rslt = false;
	if(actionname=="save")
	{
	   if(document.frm.cbomodule.value==0)
		{
			alert("Please Select Module");
			document.frm.cbomodule.focus();
			return false;
		}
		else if(document.frm.cbooffice.value==0)
		{
			alert("Please Select Office");
			document.frm.cbooffice.focus();
			return false;
		}
		else if(document.frm.cboSeat.value==0)
		{
			alert("Please Select a Seat");
			document.frm.cboSeat.focus();
			return false;
		}
		 for(i=0;i<len;i++)
		  {
           if(chk[i].checked)
		    {
			   has_rslt = true;
               break; 
			 
			}
		}
		if( !has_rslt)
		{
			  alert("Please Select atleast one function");
			  return false;
		}
		
		else return true;
	}
	
}
function getvalues(id)
{
	var answer= confirm("Are You sure to delete this Record");
	if(answer)
	document.frm.hdnindex.value=id;
	document.frm.submit();
	return true;
}
</script>
<style type="text/css">
<!--
.style23 {
	color: #CC0066;
	font-weight: bold;
}
.style25 {color: #CC0066}
-->
</style>
</head>

<body>
<form id="frm" name="frm" method="post" action="">
<?php
MasterPageHeader("../");
?>
<?php //PlaceBackIcon("secuindex.php","../"); ?>
<br/><br/><br/><br/><br/>
<table width="60%" border="0" align="center"><!-- class="table_bor_1"-->
  <tr>
    <td align="center" ><table width="100%" class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
      <tr class="headerrow">
        <td colspan="4" align="center"><b>Function Assign to Seat</b></td>
      </tr>
      
      <tr>
        <td nowrap="nowrap" class="font_style">&nbsp;</td>
        <td nowrap="nowrap" class="font_style">Select Module</td>
        <td><span class="font_style">
          <select name="cbomodule" id="cbomodule" class="combo_small"  onchange="submit('this.form');" >
            <!--onchange="return onChangeAction('department',this.value)"-->
            <option value="0"></option>
            <?php
	     LoadCombo($conn,"system.modulemaster" ,"id" ,"modulename",$Moduleid,"where id in(select moduleid from system.activemodules where activeflag=1)","order by id");
	?>
          </select>
        </span></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td width="24%" nowrap="nowrap" class="font_style">&nbsp;</td>
        <td width="21%" nowrap="nowrap" class="font_style">Office</td>
        <td width="36%"><select name="cbooffice" id="cbooffice" class="combo_large" onchange="submit(this.form);">
          <option value="0"></option>
          <?php
	     LoadCombo($conn,"security.officedetails" ,"officeid" ,"officename",$officeId,"","order by officeid");
	?>
        </select></td>
        <td width="19%">&nbsp;</td>
      </tr>
      <tr>
        <td nowrap="nowrap" class="font_style">&nbsp;</td>
        <td nowrap="nowrap" class="font_style">Seat</td>
        <td><select name="cboSeat" id="cboSeat" class="combo_small" onchange="submit(this.form);">
          <option value="0"></option>
          <?php
    $sql="select  seatid ,seatname,deptid from  security.seat where officeid=$officeId order by seatid";
	//print $sql;
	$sql1=pg_query($sql);
	while($row=pg_fetch_array($sql1))
	{
	    $Seldeptid=$row['deptid'];
		$SelSeat=$row['seatname'];
		if($Seldeptid) 	$pDeptName=getAfield($conn,"deptname","security.department","where deptid=$Seldeptid");
        else $pDeptName="";
		$DeptNaSeat=$pDeptName." / ".$SelSeat;
		
		if($row["seatid"]==$SeatId)
			print("<option value=\"$row[seatid]\" selected=\"selected\">$DeptNaSeat</option>");
		else
			print("<option value=\"$row[seatid]\">$DeptNaSeat</option>");
	}
	?>
        </select></td>
        <td>&nbsp;</td>
      </tr>

      <tr>
        <td class="font_style" >&nbsp;</td>
        <td class="font_style" ><input type="hidden" name="hdnindex" id="hdnindex"  value="<?php print($HdnId);?>"></td>
        <td align="center"><input name="btnSave" type="submit" id="btnSave" value="Assign"  onclick="return check('save');" class="btnstyle"/></td>
        <td>&nbsp;</td>
        </tr>
      <tr>
        <td colspan="4"><table width="100%" border="1" align="center">
            <tr>
              <td class="smalltxt"><span class="style23"> No </span></td>
              <td  class="smalltxt"><span class="style25"><strong>Module name</strong></span></td>
              <td   class="smalltxt"><span class="style25">Function Name</span></td>
              <td   class="smalltxt" align="center"><span class="style25">Enabled/Disabled</span></td>
              </tr>
			<?php
	$slno=1;
	if($officeId) $cond="where officeid=$officeId";
	else $cond="where officeid!=0";
	if($SeatId) $cond.=" and seatid=$SeatId";
	if($Moduleid)  $condm=" where moduleid=$Moduleid"; else $condm=" where moduleid!=0";
	
	$funqry="select functionname,functionid,moduleid from security.functions $condm order by moduleid";
	$SelRslt=pg_query($conn,$funqry);
	
	
	//$SelRslt=pg_query("select * from security.functionasgnseat  $cond order by seatid,functnasgnd");
	while($rows=pg_fetch_object($SelRslt))
	{
		//
		$function=$rows->functionid;
		$FunName=$rows->functionname;
		//$Seat=$rows->seatid;
		//if($Seat) $SeatName=getAfield($conn,"seatname","security.seat","where seatid=$Seat");
		$Mdlid=$rows->moduleid;
		if($Mdlid)  $ModlName=ucfirst(strtolower(getAfield($conn,"modulename","system.modulemaster","where id=$Mdlid")));
		if($function)
		{
			$SelFun="select * from security.functionasgnseat  $cond and functionid=$function order by seatid,functnasgnd ";
			$pgfunqry=pg_query($conn,$SelFun);
			$rsltfun=pg_fetch_object($pgfunqry);
			$AsgnId=$rsltfun->functnasgnd;
		  
		}
		
		//if($function) $FunName=ucfirst(strtolower(getAfield($conn,"functionname","security.functions","where functionid=$function")));
		$passstr="$function";
				
		print("<tr> ");
         print("     <td class=\"tdtr\" align=\"center\" >$slno</td> ");
		   print("    <td class=\"tdtr\" align=\"center\" >$ModlName</td> ");
           print("   <td class=\"tdtr\" align=\"left\" >$FunName</td> ");
		    if($AsgnId)
			 print("  <td class=\"tdtr\" align=\"center\"><input type='checkbox' name='checkbox[]' id='checkbox[]' checked='checked' value=$function /></td>");
			else
			 print("  <td class=\"tdtr\" align=\"center\"><input type='checkbox' name='checkbox[]' id='checkbox[]' value=$function /></td>");
		$slno++;
	}
?>
          </table>
          <div align="center"></div></td>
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
