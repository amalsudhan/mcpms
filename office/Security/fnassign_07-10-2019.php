<?php
    if(!isset($_SESSION))  session_start();
	include("agent.php");
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
	$agent->init();
    include("privilegeclass.php");

	$conn=dbconnect();	
	$permission=1;//Permissions(assignrights);
	////////////////////////////////////////
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role'];
	$functid=5;
	
	$curnt_date=date('d/m/Y');
	$cur_userid=getCurUserId();
	//$receipt_id =getReceiptId($conn);
	$CurUsId=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	//echo $CurUsId;
	$roleid=$_SESSION['user_role']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_fnassign'];
	$_SESSION['pster_fnassign']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=0;//check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//$flagfunc=1;
	/*if($functid)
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
	
	}
	*/
	
	
	
	///////////////////////////////////////////////
	
	$CurUsName=$_SESSION['kelerpuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	if($CurUsId)$CurUrDist=getAfield($conn,"district","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_DistId']=$CurUrDist;
	if($CurUsId)$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;
	if($CurUsId)$CurUrOfftype=getAfield($conn,"officetypecode","security.officedetails","where officeid=$CurUrOffi");

 	$UsrTypeId=isset($_POST['cbousrfType']) && $_POST['cbousrfType'] ? $_POST['cbousrfType'] : 0;//4=Administrator
	$UsrTypeName=isset($_POST['cboFn']) && $_POST['cboFn'] ? $_POST['cboFn'] : 0;
	$Moduleid=isset($_POST['cbomodule']) && $_POST['cbomodule'] ? $_POST['cbomodule'] : 1;//1=file flow
	$actionid=isset($_POST['selaction']) && $_POST['selaction'] ? $_POST['selaction'] : 0;//1=file flow
	
	
	//$encripted_menuidies=$_REQUEST['pstr'];
	//$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	//$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
	//$savefunc=1;
	//$flagfunc=1;
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	if(isset($_POST['btnSave']))
	{
		/*$QryExsit=ChekRowExist($conn,"prifnid","security.privilagefunctions","where privid=$UsrTypeId and functionid=$UsrTypeName and moduleid=$Moduleid");
		if($QryExsit) $mes="Already Exists...";
		else
		{
			$UsrTypeInd=getNextIndex($conn,"prifnid","security.privilagefunctions");		
			$mes=InsertQry($conn,"security.privilagefunctions","prifnid,privid,functionid,moduleid","$UsrTypeInd,$UsrTypeId,$UsrTypeName,$Moduleid");
		}*/
		$privilege=$UsrTypeId;	
		$rarr=$_POST['checkbox'];
		$assignrightobj=new AssignRights($privilege,$rarr,$Moduleid,$actionid);
		$mes=$assignrightobj->AssignPrivilegeRight();
	}
	else if(isset($_POST['btnEdit']))
	{
	 	$mes=UpdateQry($conn,"security.privilagefunctions","functionid=$UsrTypeName,moduleid=$Moduleid","where prifnid=$UsrType");
		$activityflag=3;
		$activity_table_name='security.privilagefunctions';
		$activity_table_index1=getmaximumvalue('prifnid',$activity_table_name,'');
		$activity_table_index=$activity_table_index1-1;
		$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		if($mes==true && $activityqry==1)
			//$mes="Updated Successfully";
			print("<script>alert('Updated successfully !!!'); window.parent.location.href='fnassign.php';</script>");
			else
			$mes="Opeartion Failed!!!!!!";
	}
	else if(isset($_POST['btnDelete']))
	{
		$mes=DeleteQry($conn,"security.privilagefunctions","where usertypeid=$UsrType");
		$activityflag=4;
		$activity_table_name='security.privilagefunctions';
		$activity_table_index1=getmaximumvalue('prifnid',$activity_table_name,'');
		$activity_table_index=$activity_table_index1-1;
		$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		if($mes==true && $activityqry==1)
			//$mes="Deleted Successfully";
			print("<script>alert('Deleted successfully !!!'); window.parent.location.href='fnassign.php';</script>");
			else
			$mes="Opeartion Failed!!!!!!";
	}
	else
	{
		$mes="";
	}
	/*if($UsrTypeId)
	{
		$UsrTypeName=getAfield($conn,"usertype","parameters.userprevilege","where usertypeid=$UsrTypeId");
	}*/
	function load_table($privilege,$cbomodule,$actionid)
	{
	include("../Functions/dbconns.php");
	$conn=dbconnect();	
	$res=load_privilege_rights($privilege,$cbomodule,$actionid);
	return $res; 
	}

 function load_privilege_rights($privilege,$cbomodule,$actionid)
 {
  $tot_row=0;
  $m=1;
 // include("../Functions/commonfns.php");
    $conn=dbconnect();	
	$privilegeid=$privilege;
	$privilegenameq="select usertype from security.userprevilege where usertypeid=$privilegeid ";
	$privilegenameqres=pg_query($conn,$privilegenameq);
	if($privilegenameqres)
	{
		while($privilegenameqrow=pg_fetch_array($privilegenameqres))
		{
		$privilegename=$privilegenameqrow['usertype'];
		}
	
	}
	$res="<table width=\"100%\" border=\"0\" align=\"center\" cellpadding=\"0\" cellspacing=\"1\" style=\"border-color:#299FA9\">
	<tr  bgcolor=\"#FFFFFF\">
	<td height='15' colspan=\"4\" align=\"center\" >$privilegename</td></tr>
	<tr style=\"background-image:url('../images/tableheadline.jpg');\">
	<td height='25' width=\"7%\" align='center' class=\"tdth\">Slno</td>
	<td width=\"40%\" align='center' class=\"tdth\">Functions</td>
	<td width=\"15%\" align='center' class=\"tdth\">Enabled/Disabled<input type='checkbox' name='checkbox1' id='checkall' onclick='selectall(this);'/></td>
	</tr>";     
	
	
	 $pq="select functionname,functionid from security.functions where moduleid=$cbomodule and actionid=$actionid order by moduleid,mainmenuid,submenuid";
	//print $pq;
	$pres=pg_query($conn,$pq);
	$i=1;
	if($pres)
	{
		while($rows=pg_fetch_object($pres))
		{		     
			$prvfunid=$rows->functionid;
			if($prvfunid) 
			{
			$q1="select status,prifnid from security.privilagefunctions where functionid=$prvfunid and moduleid=$cbomodule and privid=$privilege";
			$re=pg_query($conn,$q1);
			$rws=pg_fetch_object($re);
			$privilege_status=$rws->status;
			$rightsid=$rws->prifnid;
			}
			/*$function=$rows->functionid;
			$privilege_status=$rows->status;
			if($privsId) 
			$q1="select usertype from security.userprevilege where usertypeid=$privsId";
			$re=pg_query($conn,$q1);
			$rws=pg_fetch_object($re);
			$utype=$rws->usertype;
			
			
			$q2="select functionname from security.functions where functionid=$function";
			$re2=pg_query($conn,$q2);
			$rws2=pg_fetch_object($re2);*/
			$fun=$rows->functionname;
			//$privsrName=ucfirst(strtolower($utype));
			$pDeptName=ucfirst(strtolower($fun));
			
			if($i%2==0)
			$bgcolor="#C0D5DA";	
			else
			$bgcolor="#A6B9D0";
			
			$res=$res."<tr bgcolor=\"$bgcolor\">
			<td align='center'  class=\"tdtr\">$i&nbsp;</td>
			
			<td class=\"tdtr\">$pDeptName</td>
			<td align='center' class=\"tdtr\">";
			if($privilege_status==1)
			{
			$res=$res."<input type='checkbox' name='checkbox[]' id='checkbox[]' checked='checked' value='$prvfunid'  onclick='deselect();'/>";
			//$res=$res."<input type='checkbox' name='checkbox[]' checked='checked' value='$prvfunid' id=";
			//$res=$res.$m; $res=$res.
			$tot_row++;
			}
			else
			{
			$res=$res."<input type='checkbox' name='checkbox[]' id='checkbox[]' value='$prvfunid' onclick='deselect();'/>";
			$tot_row++;
			}
			$res=$res."</td></tr>";      
			$i++;
		}
	}	 
	
	?>
	 <input type="hidden" name="numrows" id="numrows" value="<?php echo $tot_row?>"/>
	  
	<?php 
	//$savefunc=1;
	
	$res=$res."<tr>
	<td height='25' colspan=\"4\" align=\"center\"><input type='submit' name='btnSave' id='btnSave' value='Save' class='button' onclick=\"return check_permission()\" /></td></tr>";
	$res=$res."</table>";
	return $res;
	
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

function selectall(source)
{
  //var totalrow=document.getElementById("numrows").value;
    //document.getElementById("checkall").checked=true;
    selectval=document.getElementsByName('checkbox[]');
    for(var k in selectval)
   {
        selectval[k].checked = source.checked;
   }
}

function deselect()
{
  selectval=document.getElementsByName('checkbox[]');
  for(var k in selectval)
   {
     if(selectval[k].checked==false)
	 {
	     document.getElementById("checkall").checked=false;
	 }
   }
  /*if(document.getElementsByName('checkbox[]').checked==false)
  {
   document.getElementById("checkall").checked=false;
  }*/
}


function check(actionname)
{
	if(actionname=="save")
	{
	   if(document.frm.cbomodule.value==0)
		{
			alert("Please Select Module");
			document.frm.cbomodule.focus();
			return false;
		}
		else if(document.frm.cbousrfType.value==0)
		{
			alert("Please Select a Privilage Type");
			document.frm.cbousrfType.focus();
			return false;
		}
		else if(document.frm.cboFn.value==0)
		{
			alert("Please Select a Function");
			document.frm.cboFn.focus();
			return false;
		}
		else return true;
	}
	else if(actionname=="edit")
	{
		if(document.frm.cbousrfType.value==0)
		{
			alert("Please Select a Privilage Type");
			document.frm.cbousrfType.focus();
			return false;
		}
		else if(document.frm.cboFn.value==0)
		{
			alert("Please Select a Function");
			document.frm.cboFn.focus();
			return false;
		}
		else return true;
	}
	else if(actionname=="delete")
	{
		if(document.frm.cbousrfType.value==0)
		{
			alert("Please Select a Privilage Type");
			document.frm.cbousrfType.focus();
			return false;
		}
		else if(document.frm.cboFn.value==0)
		{
			alert("Please Select a Function");
			document.frm.cboFn.focus();
			return false;
		}
		else return true;
	}
	else if(actionname=="clear")
	{
	    document.frm.cbomodule.value=0;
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
function load_table()
{
	var privilege=document.getElementById('cbousrfType').value;
	var cbomodule=document.getElementById('cbomodule').value;
	var action=document.getElementById('selaction').value;
	
	if(privilege!=0)
	 agent.call('','load_table','display_table',privilege,cbomodule,action);
    else
	 document.getElementById('table_privilege').innerHTML="";
}

function display_table(res)
{
	document.getElementById('table_privilege').innerHTML=res;
}
function check_permission()
{
   var val=document.getElementById('permission').value;
	if(val==0)
	{
		alert("You have no permission to do this operation");
		return false;
	}
	return confirm("Do You Really Want To Save?");
}

</script>
<style type="text/css">
<!--
.style23 {
	color: #CC0066;
	font-weight: bold;
}
.style25 {color: #CC0066}
.font2{
font-family:Arial, Helvetica, sans-serif;
font-size:14px;
color:#990033;
font-weight:bold;



}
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
<?php
if($flagfunc)
{
?>
<table width="50%" border="0" align="center"   ><!-- class="table_bor_1"-->
  <tr>
    <td align="center" ><table width="100%" class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
      <tr class="headerrow">
        <td colspan="4" align="center"><b>Function Assign to Role</b></td>
      </tr>
      
      <tr>
        <td width="24%" nowrap="nowrap" class="font_style"><input type="hidden" name="permission" id="permission" value="<?php echo $permission;?>" /></td>
        <td width="21%" nowrap="nowrap" class="font_style">Role</td>
        <td width="36%"><span class="font_style">
          <select name="cbousrfType" id="cbousrfType" class="combo_small"  onchange="load_table();">
            <!--onchange="return onChangeAction('department',this.value)"-->
            <option value="0">Select</option>
            <?php
	     LoadCombo($conn,"security.userprevilege" ,"usertypeid" ,"usertype",$UsrTypeId,"","order by usertype");
	?>
          </select>
        </span></td>
        <td width="19%">&nbsp;</td>
      </tr>
      <tr>
        <td nowrap="nowrap" class="font_style">&nbsp;</td>
        <td nowrap="nowrap" class="font_style">Select Module </td>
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
        <td nowrap="nowrap" class="font_style">&nbsp;</td>
        <td nowrap="nowrap" class="font_style">Select Action </td>
        <td><span class="font_style">
          <label>
          <select name="selaction" id="selaction" onChange="submit('this.form');">
          <option value="0">Select</option>
           <option value="1" <?php if($actionid==1) echo 'selected'; ?>>View</option>
            <option value="2" <?php if($actionid==2) echo 'selected'; ?>>Save</option>
            <option value="3" <?php if($actionid==3) echo 'selected'; ?>>Edit/Update</option>
            <option value="4" <?php if($actionid==4) echo 'selected'; ?>>Delete</option>
             <option value="10" <?php if($actionid==10) echo 'selected'; ?>>All</option>
          </select>
          </label>
        </span></td>
        <td>&nbsp;</td>
      </tr>
	  
	  
      <tr>
        <td colspan="4"><table width="100%" border="1" align="center">
            <tr>
              <td class="smalltxt" width="100%"><div id="table_privilege">
    <?php 
	if($UsrTypeId && $Moduleid && $actionid)
	echo $tbl=load_privilege_rights($UsrTypeId,$Moduleid,$actionid);?>
    
    </div></td>
              </tr>
			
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
