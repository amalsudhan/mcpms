<?php
	 if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
	$conn=dbconnect();	
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$CurUsName=$_SESSION['kelerpuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	if($CurUsId)$CurUrDist=getAfield($conn,"district","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_DistId']=$CurUrDist;
	if($CurUsId)$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;
	if($CurUsId)$CurUrOfftype=getAfield($conn,"officetypecode","security.officedetails","where officeid=$CurUrOffi");
	$roleid=$_SESSION['user_role'];
	//echo 'ModuleSel== '.$_SESSION['ModuleSel'];
	//$encripted_menuidies=$_REQUEST['pstr'];
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_funmastr'];
	$_SESSION['pster_funmastr']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	//$flagfunc=1;$savefunc=1;
 	$UsrTypeId=isset($_POST['cbousrfType']) && $_POST['cbousrfType'] ? $_POST['cbousrfType'] : 0;
	$UsrTypeName=isset($_POST['txtUsrType']) && $_POST['txtUsrType'] ? $_POST['txtUsrType'] : "";
	$ModuleId=isset($_POST['cbomodule']) && $_POST['cbomodule'] ? $_POST['cbomodule'] : 0;
	$MainmenuId=isset($_POST['cbomainmenu']) && $_POST['cbomainmenu'] ? $_POST['cbomainmenu'] : 0;
	//////////////////////////////
		
if(isset($_POST['btnsave']))
{ 
$status='0';
$total_num_rows=$_POST['total_rows_txt'];
	 for($i=1;$i<=$total_num_rows;$i++)
	{
	$submenu_name=trim($_POST["submenu_name$i"]);
	//echo 'submenu_id'.
	$submenu_id=$_POST["submenu_id_txt$i"];		
	//$submenu_name=str_replace(' ', '_',$submenu_name);
////////////////////////////////////////////////////////////////ALL////////////////////////////////////////////
	$submenu_name=str_replace(' ', '_',$submenu_name);
	$UsrTypeName='';
	$UsrTypeName=$submenu_name._.'all';
	$UsrTypeInd=getNextIndex($conn,"functionid","security.functions");
	$QryExsit_All=ChekRowExist($conn,"functionname","security.functions","where lower(functionname)=lower('$UsrTypeName')");
	//echo 'view'.$view=$_POST["view$i"];
	if($QryExsit_All)
		{
		if(isset($_POST["checkbox_all$i"]))
			{
			$status='1';
			$UpdateQry=UpdateQry($conn,"security.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			}
			else
			{	
			//echo 'tgfrtgdf';
			$status='0';
			$UpdateQry=UpdateQry($conn,"security.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			/*$view=InsertQry($conn,"security.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
			"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");*/
			}
			
		}
		else
			{
				if(isset($_POST["checkbox_all$i"]))
				{
				$submenu_name=str_replace(' ', '_',$submenu_name);
				$UsrTypeName=$submenu_name._.'all';
				//				echo 'submenu_name---'.$UsrTypeName;
				$actionid='10';
				$status='1';
				$view=InsertQry($conn,"security.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
				"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");
				}
			}
////////////////////////////////////////////////////////////////view////////////////////////////////////////////
	$submenu_name=str_replace(' ', '_',$submenu_name);
	$UsrTypeName='';
	$UsrTypeName=$submenu_name._.'view';
	$UsrTypeInd=getNextIndex($conn,"functionid","security.functions");
	$QryExsit_View=ChekRowExist($conn,"functionname","security.functions","where lower(functionname)=lower('$UsrTypeName')");
	//echo 'view'.$view=$_POST["view$i"];
	if($QryExsit_View)
		{
		if(isset($_POST["view$i"]))
			{
			$status='1';
			$UpdateQry=UpdateQry($conn,"security.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			}
			else
			{	
			//echo 'tgfrtgdf';
			$status='0';
			$UpdateQry=UpdateQry($conn,"security.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			/*$view=InsertQry($conn,"security.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
			"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");*/
			}
			
		}
		else
			{
				if(isset($_POST["view$i"]))
				{
				$submenu_name=str_replace(' ', '_',$submenu_name);
				$UsrTypeName=$submenu_name._.'view';
				//				echo 'submenu_name---'.$UsrTypeName;
				$actionid='1';
				$status='1';
				$view=InsertQry($conn,"security.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
				"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");
				}
			}
//////////////////////////////////////////////////////save/////////////////////////////////////////////////
	$submenu_name=str_replace(' ', '_',$submenu_name);
	$UsrTypeName=$submenu_name._.'save';
	$UsrTypeInd=getNextIndex($conn,"functionid","security.functions");
	$QryExsit_Save=ChekRowExist($conn,"functionname","security.functions","where lower(functionname)=lower('$UsrTypeName')");
	if($QryExsit_Save)
		{
		if(isset($_POST["save$i"]))
			{
			$status='1';
			$UpdateQry=UpdateQry($conn,"security.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			}
			else
			{	
			$status='0';
			$UpdateQry=UpdateQry($conn,"security.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			/*$view=InsertQry($conn,"security.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
			"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");*/
			}
			
		}
		else
			{
				if(isset($_POST["save$i"]))
				{
				$submenu_name=str_replace(' ', '_',$submenu_name);
				$UsrTypeName=$submenu_name._.'save';
				//echo 'submenu_name---'.$UsrTypeName;
				$actionid='2';
				$status='1';
				$view=InsertQry($conn,"security.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
				"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");
				}
			}
/////////////////////////////////////////////EDIT/////////////////////////////////////////////////////////
	$submenu_name=str_replace(' ', '_',$submenu_name);
	$UsrTypeName=$submenu_name._.'edit';
	$UsrTypeInd=getNextIndex($conn,"functionid","security.functions");
	
	$QryExsit_Edit=ChekRowExist($conn,"functionname","security.functions","where lower(functionname)=lower('$UsrTypeName')");
	if($QryExsit_Edit)
		{
		if(isset($_POST["edit$i"]))
			{
			$status='1';
			$UpdateQry=UpdateQry($conn,"security.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			}
			else
			{	
			$status='0';
			$UpdateQry=UpdateQry($conn,"security.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			/*$view=InsertQry($conn,"security.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
			"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");*/
			}
			
		}
		else
			{
				if(isset($_POST["edit$i"]))
				{
				$submenu_name=str_replace(' ', '_',$submenu_name);
				$UsrTypeName=$submenu_name._.'edit';
				//echo 'submenu_name---'.$UsrTypeName;
				$actionid='3';
				$status='1';
				$view=InsertQry($conn,"security.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
				"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");
				}
			}
//////////////////////////////////////////approve/////////////////////////////
$submenu_name=str_replace(' ', '_',$submenu_name);
	$UsrTypeName=$submenu_name._.'approve';
	$UsrTypeInd=getNextIndex($conn,"functionid","security.functions");
	
	$QryExsit_Edit=ChekRowExist($conn,"functionname","security.functions","where lower(functionname)=lower('$UsrTypeName')");
	if($QryExsit_Edit)
		{
		if(isset($_POST["approve$i"]))
			{
			$status='1';
			$UpdateQry=UpdateQry($conn,"security.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			}
			else
			{	
			$status='0';
			$UpdateQry=UpdateQry($conn,"security.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			/*$view=InsertQry($conn,"security.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
			"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");*/
			}
			
		}
		else
			{
				if(isset($_POST["approve$i"]))
				{
				$submenu_name=str_replace(' ', '_',$submenu_name);
				$UsrTypeName=$submenu_name._.'approve';
				//echo 'submenu_name---'.$UsrTypeName;
				$actionid='5';
				$status='1';
				$view=InsertQry($conn,"security.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
				"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");
				}
			}
//////////////////////////////////////////delete/////////////////////////////

	$submenu_name=str_replace(' ', '_',$submenu_name);
	$UsrTypeName=$submenu_name._.'delete';
	$UsrTypeInd=getNextIndex($conn,"functionid","security.functions");
	
	$QryExsit_Delete=ChekRowExist($conn,"functionname","security.functions","where lower(functionname)=lower('$UsrTypeName')");
	if($QryExsit_Delete)
		{
		if(isset($_POST["delete$i"]))
			{
			$status='1';
			$UpdateQry=UpdateQry($conn,"security.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			}
			else
			{	
			$status='0';
			$UpdateQry=UpdateQry($conn,"security.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			/*$view=InsertQry($conn,"security.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
			"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");*/
			}
			
		}
		else
			{
				if(isset($_POST["delete$i"]))
				{
				$submenu_name=str_replace(' ', '_',$submenu_name);
				$UsrTypeName=$submenu_name._.'delete';
				//echo 'submenu_name---'.$UsrTypeName;
				$actionid='4';
				$status='1';
				$view=InsertQry($conn,"security.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
				"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");
				}
			}
		//$mes='Saved Sucessfully';
		print("<script>alert('Saved Successfully !!!'); window.parent.location.href='addfunction.php';</script>");
	}
	
}  
	
	
	
	////////////////////////////////
	
	
	
	if(isset($_POST['btnSave1']))
	{
		$QryExsit=ChekRowExist($conn,"functionid","security.functions","where lower(functionname)=lower('$UsrTypeName')");
		if($QryExsit) $mes="Already Exists...";
		else
		{
			$UsrTypeInd=getNextIndex($conn,"functionid","security.functions");		
			$mes=InsertQry($conn,"security.functions","functionid,functionname,moduleid","$UsrTypeInd,'$UsrTypeName',$Moduleid");
			if($mes==true)
			//$mes="Saved Successfully";
			print("<script>alert('Saved Successfully !!!'); window.parent.location.href='addfunction.php';</script>");
			else
			$mes="Opeartion Failed!!!!!!";
		}
	}
	else if(isset($_POST['btnEdit']))
	{
	 	$mes=UpdateQry($conn,"security.functions","functionname='$UsrTypeName',moduleid=$Moduleid","where functionid=$UsrTypeId");
		if($mes==true)
			//$mes="Updated Successfully";
			print("<script>alert('Updated Successfully !!!'); window.parent.location.href='addfunction.php';</script>");
			else
			$mes="Opeartion Failed!!!!!!";
	}
	else if(isset($_POST['btnDelete']))
	{
		$mes=DeleteQry($conn,"security.functions","where functionid=$UsrTypeId");
		if($mes==true)
			//$mes="Deleted Successfully";
			print("<script>alert('Deleted Successfully !!!'); window.parent.location.href='addfunction.php';</script>");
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

function remove_disable()
{
var total_no=document.getElementById("total_rows_txt").value;
	for(var i=1;i<=total_no;i++)
	{
	var chk=document.getElementById("view"+i).checked;
	if(chk==true)
		{
		document.getElementById("view"+i).disabled=false;document.getElementById("view"+i).checked=true;
		}
		

	}
}
function select_all()
{

var select_all_view=document.getElementById("select_all_txt").checked;
if(select_all_view==true)
	{
var total_no=document.getElementById("total_rows_txt").value;
		for(var i=1;i<=total_no;i++)
		{
		document.getElementById("select_all_save_txt").checked=true;
		document.getElementById("select_all_view_txt").checked=true;
		document.getElementById("select_all_edit_txt").checked=true;
		document.getElementById("select_all_delete_txt").checked=true;
		document.getElementById("select_all_approve_txt").checked=true;
		document.getElementById("checkbox_all"+i).checked=true;
		document.getElementById("view"+i).checked=true;
		document.getElementById("save"+i).checked=true;
		document.getElementById("edit"+i).checked=true;
		document.getElementById("delete"+i).checked=true;
		document.getElementById("approve"+i).checked=true;
		document.getElementById("view"+i).disabled=true;
		document.getElementById("select_all_view_txt").disabled=true;
		}
	
	}
	else
	{
var total_no=document.getElementById("total_rows_txt").value;
		document.getElementById("select_all_save_txt").checked=false;
		document.getElementById("select_all_view_txt").checked=false;
		document.getElementById("select_all_edit_txt").checked=false;
		document.getElementById("select_all_delete_txt").checked=false;
		document.getElementById("select_all_approve_txt").checked=false;
		for(var i=1;i<=total_no;i++)
		{
		document.getElementById("checkbox_all"+i).checked=false;
		document.getElementById("edit"+i).checked=false;
		document.getElementById("save"+i).checked=false;
		document.getElementById("view"+i).checked=false;
		document.getElementById("delete"+i).checked=false;
		document.getElementById("approve"+i).checked=false;
		checkall(i);
		save_check(i)
		edit_check(i)
		delete_check(i)
		approve_check(i)
		}
	
	}
}
function select_all_delete()
{

var select_all_view=document.getElementById("select_all_delete_txt").checked;
if(select_all_view==true)
	{
var total_no=document.getElementById("total_rows_txt").value;
document.getElementById("select_all_view_txt").checked=true;
document.getElementById("select_all_view_txt").disabled=true;
		for(var i=1;i<=total_no;i++)
		{
		document.getElementById("view"+i).checked=true;
		document.getElementById("view"+i).disabled=true;
		//document.getElementById("delete"+i).disabled=false;
		document.getElementById("delete"+i).checked=true;
		
		}
	
	}
	else
	{
var total_no=document.getElementById("total_rows_txt").value;
		document.getElementById("select_all_txt").checked=false;
		document.getElementById("select_all_delete_txt").checked=false;
if(document.getElementById("select_all_save_txt").checked==false)
{
if(document.getElementById("select_all_delete_txt").checked==false)
document.getElementById("select_all_view_txt").disabled=false;
}
		for(var i=1;i<=total_no;i++)
		{
		
		//document.getElementById("view"+i).disabled=false;
		document.getElementById("checkbox_all"+i).checked=false;
		document.getElementById("delete"+i).checked=false;
		delete_check(i);
		}
	
	}
}
function select_all_approve()
{

var select_all_view=document.getElementById("select_all_approve_txt").checked;
if(select_all_view==true)
	{
var total_no=document.getElementById("total_rows_txt").value;
document.getElementById("select_all_view_txt").checked=true;
document.getElementById("select_all_view_txt").disabled=true;
		for(var i=1;i<=total_no;i++)
		{
		document.getElementById("view"+i).checked=true;
		document.getElementById("view"+i).disabled=true;
		//document.getElementById("delete"+i).disabled=false;
		document.getElementById("approve"+i).checked=true;
		
		}
	
	}
	else
	{
var total_no=document.getElementById("total_rows_txt").value;
		document.getElementById("select_all_txt").checked=false;
		document.getElementById("select_all_approve_txt").checked=false;
if(document.getElementById("select_all_save_txt").checked==false)
{
if(document.getElementById("select_all_approve_txt").checked==false)
document.getElementById("select_all_view_txt").disabled=false;
}
		for(var i=1;i<=total_no;i++)
		{
		
		//document.getElementById("view"+i).disabled=false;
		document.getElementById("checkbox_all"+i).checked=false;
		document.getElementById("approve"+i).checked=false;
		delete_check(i);
		}
	
	}
}
function select_all_view()
{

var select_all_view=document.getElementById("select_all_view_txt").checked;
if(select_all_view==true)
	{
var total_no=document.getElementById("total_rows_txt").value;
		for(var i=1;i<=total_no;i++)
		{
		var view_state=document.getElementById("view"+i).checked;
			if(view_state==false)
			{
			document.getElementById("view"+i).disabled=false;
			document.getElementById("view"+i).checked=true;
			}
		}
	
	}
	else
	{
var total_no=document.getElementById("total_rows_txt").value;
		//document.getElementById("select_all_save_txt").checked=false;
		//document.getElementById("select_all_edit_txt").checked=false;
		//document.getElementById("select_all_delete_txt").checked=false;
		//document.getElementById("select_all_txt").checked=false;
		for(var i=1;i<=total_no;i++)
		{
		//alert(''+i);
		//document.getElementById("view"+i).disabled=false;
		/*document.getElementById("checkbox_all"+i).checked=false;
		document.getElementById("save"+i).checked=false;
		document.getElementById("edit"+i).checked=false;
		document.getElementById("delete"+i).checked=false;*/
		document.getElementById("view"+i).checked=false;
		view_check(i);
		}
	
	}
}
function select_all_save()
{

var select_all_edit=document.getElementById("select_all_save_txt").checked;
if(select_all_edit==true)
	{
var total_no=document.getElementById("total_rows_txt").value;
document.getElementById("select_all_view_txt").checked=true;
document.getElementById("select_all_view_txt").disabled=true;
		for(var i=1;i<=total_no;i++)
		{
		document.getElementById("view"+i).checked=true;
		document.getElementById("view"+i).disabled=true;
		//document.getElementById("save"+i).disabled=false;
		document.getElementById("save"+i).checked=true;
		}
	
	}
	else
	{
var total_no=document.getElementById("total_rows_txt").value;
document.getElementById("select_all_txt").checked=false;
if(document.getElementById("select_all_edit_txt").checked==false)
{
if(document.getElementById("select_all_delete_txt").checked==false)
document.getElementById("select_all_view_txt").disabled=false;
}
		for(var i=1;i<=total_no;i++)
		{
		document.getElementById("checkbox_all"+i).checked=false;
		//document.getElementById("view"+i).disabled=false;
		
		document.getElementById("save"+i).checked=false;
		
		save_check(i);
		}
		
	
	}
}
function select_all_edit()
{

var select_all_edit=document.getElementById("select_all_edit_txt").checked;
if(select_all_edit==true)
	{
var total_no=document.getElementById("total_rows_txt").value;
document.getElementById("select_all_view_txt").checked=true;
document.getElementById("select_all_view_txt").disabled=true;

		for(var i=1;i<=total_no;i++)
		{
		document.getElementById("view"+i).checked=true;
		document.getElementById("view"+i).disabled=true;
		//document.getElementById("edit"+i).disabled=false;
		
		document.getElementById("edit"+i).checked=true;
		}
	
	}
	else
	{
var total_no=document.getElementById("total_rows_txt").value;
document.getElementById("select_all_txt").checked=false;
if(document.getElementById("select_all_save_txt").checked==false)
{
if(document.getElementById("select_all_delete_txt").checked==false)
document.getElementById("select_all_view_txt").disabled=false;
}
		for(var i=1;i<=total_no;i++)
		{
		//document.getElementById("view"+i).disabled=false;
		document.getElementById("checkbox_all"+i).checked=false;
		document.getElementById("edit"+i).checked=false;
		edit_check(i);
		}
	
	}
}

function checkall(i)
{
//alert('i='+i);
var chk=document.getElementById("checkbox_all"+i).checked;

	if(chk==true)
	{
	document.getElementById("view"+i).disabled=true;
	document.getElementById("view"+i).checked=true;
	document.getElementById("save"+i).checked=true;
	document.getElementById("edit"+i).checked=true;
	document.getElementById("delete"+i).checked=true; 
	document.getElementById("approve"+i).checked=true;
	delete_check(i);
	}else
	{
	document.getElementById("select_all_save_txt").checked=false;
	document.getElementById("select_all_view_txt").checked=false;
	document.getElementById("select_all_view_txt").disabled=false;
	document.getElementById("select_all_edit_txt").checked=false;
	document.getElementById("select_all_delete_txt").checked=false;
	document.getElementById("select_all_approve_txt").checked=false;
	document.getElementById("select_all_txt").checked=false;
	document.getElementById("view"+i).disabled=false;
	document.getElementById("view"+i).checked=false;
	document.getElementById("save"+i).checked=false;
	document.getElementById("edit"+i).checked=false;
	document.getElementById("delete"+i).checked=false;
	 document.getElementById("approve"+i).checked=false;
	//alert('chk='+chk);
	}
}

function save_check(i)
{
//alert('i='+i);
var save=document.getElementById("save"+i).checked;
//alert('save='+save);
	if(save==true)
	{
	document.getElementById("view"+i).checked=true;
	document.getElementById("view"+i).disabled=true;
	//document.getElementById("view"+i).value=false;//readonly
		
		var edit_check=document.getElementById("edit"+i).checked;
		if(edit_check==true)
		{
			var delete_check=document.getElementById("delete"+i).checked;
			if(delete_check==true)
			{
			document.getElementById("checkbox_all"+i).checked=true;
			}
			else
			{
			document.getElementById("checkbox_all"+i).checked=false;
			}
		}
		
		else
		{
		document.getElementById("checkbox_all"+i).checked=false;
		}
		
	}
	else if(save==false)
	{
	//alert('i='+i);
	document.getElementById("select_all_view_txt").checked=false;
	document.getElementById("select_all_view_txt").disabled=false;
	document.getElementById("select_all_save_txt").checked=false;
	document.getElementById("checkbox_all"+i).checked=false;
	document.getElementById("select_all_txt").checked=false;
	//document.getElementById("view"+i).disabled=false;
	
	var edit_check=document.getElementById("edit"+i).checked;
		if(edit_check==true)
		{
		document.getElementById("view"+i).checked=true;
		document.getElementById("view"+i).disabled=true;
			
		}
		else
		{
		var delete_check=document.getElementById("delete"+i).checked;
			if(delete_check==true)
			{
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=true;
			}
			else
			{
			var chk_view=document.getElementById("view"+i).checked;
			if(chk_view==true)
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=false;
		/*document.getElementById("view"+i).checked=false;document.getElementById("view"+i).checked=false;
		document.getElementById("view"+i).disabled=true;*/
			}
		}

	}

}
function edit_check(i)
{
//alert('i='+i);
		var edit_check=document.getElementById("edit"+i).checked;
//alert('save='+edit_check);
	if(edit_check==true)
	{
	document.getElementById("view"+i).checked=true;
	document.getElementById("view"+i).disabled=true;
		
		var save_check=document.getElementById("save"+i).checked;
		if(save_check==true)
		{
			var delete_check=document.getElementById("delete"+i).checked;
			if(delete_check==true)
			{
			document.getElementById("checkbox_all"+i).checked=true;
			}
			else
			{document.getElementById("checkbox_all"+i).checked=false;}
		}
		else
		{document.getElementById("checkbox_all"+i).checked=false;}
	}
	else if(edit_check==false)
	{
	//alert('i='+i);
	document.getElementById("select_all_edit_txt").checked=false;
	document.getElementById("select_all_txt").checked=false;
	document.getElementById("checkbox_all"+i).checked=false;
	save_check=document.getElementById("save"+i).checked;
		if(save_check==true)
		{	
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=true;
			
		}
		else
		{
		delete_check=document.getElementById("delete"+i).checked;
			if(delete_check==true)
			{
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=true;
			}
			else
			{
			var chk_view=document.getElementById("view"+i).checked;
			if(chk_view==true)
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=false;
			}
		/*document.getElementById("view"+i).checked=false;
		document.getElementById("view"+i).disabled=true;*/
		}
	}
}
function delete_check(i)
{
//alert('i='+i);
var delete_check=document.getElementById("delete"+i).checked;
//alert('save='+delete_check);
	if(delete_check==true)
	{
	document.getElementById("view"+i).checked=true;
	document.getElementById("view"+i).disabled=true;
		
		var save_check=document.getElementById("save"+i).checked;
		if(save_check==true)
		{
			var edit_check=document.getElementById("edit"+i).checked;
			if(edit_check==true)
			{
			document.getElementById("checkbox_all"+i).checked=true;
			}
			else
			{document.getElementById("checkbox_all"+i).checked=false;}
		}
		else
		{document.getElementById("checkbox_all"+i).checked=false;}
	}
	else if(delete_check==false)
	{
	//alert('i='+i);
	document.getElementById("select_all_delete_txt").checked=false;
	document.getElementById("select_all_txt").checked=false;
	document.getElementById("checkbox_all"+i).checked=false;
	var save_check=document.getElementById("save"+i).checked;
		if(save_check==true)
		{
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=true;
		}
		else
		{
		var edit_check=document.getElementById("edit"+i).checked;
			if(edit_check==true)
			{
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=true;
			}
			else
			{
			var chk_view=document.getElementById("view"+i).checked;
			if(chk_view==true)
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=false;			
			}
		/*document.getElementById("view"+i).checked=false;
		document.getElementById("view"+i).disabled=true;*/
		}
	}
}
function approve_check(i)
{
//alert('i='+i);
var delete_check=document.getElementById("approve"+i).checked;
//alert('save='+delete_check);
	if(delete_check==true)
	{
	document.getElementById("view"+i).checked=true;
	document.getElementById("view"+i).disabled=true;
		
		var save_check=document.getElementById("save"+i).checked;
		if(save_check==true)
		{
			var edit_check=document.getElementById("edit"+i).checked;
			if(edit_check==true)
			{
			document.getElementById("checkbox_all"+i).checked=true;
			}
			else
			{document.getElementById("checkbox_all"+i).checked=false;}
		}
		else
		{document.getElementById("checkbox_all"+i).checked=false;}
	}
	else if(delete_check==false)
	{
	//alert('i='+i);
	document.getElementById("select_all_approve_txt").checked=false;
	document.getElementById("select_all_txt").checked=false;
	document.getElementById("checkbox_all"+i).checked=false;
	var save_check=document.getElementById("save"+i).checked;
		if(save_check==true)
		{
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=true;
		}
		else
		{
		var edit_check=document.getElementById("edit"+i).checked;
			if(edit_check==true)
			{
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=true;
			}
			else
			{
			var chk_view=document.getElementById("view"+i).checked;
			if(chk_view==true)
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=false;			
			}
		/*document.getElementById("view"+i).checked=false;
		document.getElementById("view"+i).disabled=true;*/
		}
	}
}
function view_check(i)
{
//alert('i='+i);
var view_check=document.getElementById("view"+i).checked;
//alert('save='+view_check);
	if(view_check==true)
	{
	document.getElementById("view"+i).checked=true;
	//document.getElementById("view"+i).disabled=true;
		
		var save_check=document.getElementById("save"+i).checked;
		if(save_check==true)
		{
			var edit_check=document.getElementById("edit"+i).checked;
			if(edit_check==true)
			{
			document.getElementById("checkbox_all"+i).checked=true;
			}
			else
			{
			//document.getElementById("checkbox_all"+i).checked=false;
			}
		}
		else
		{
		//document.getElementById("checkbox_all"+i).checked=false;
		}
	}
	else if(view_check==false)
	{
	//alert('i='+i);
	document.getElementById("select_all_view_txt").checked=false;
	document.getElementById("select_all_view_txt").disabled=false;
	document.getElementById("select_all_txt").checked=false;
	//document.getElementById("checkbox_all"+i).checked=false;
	var save_check=document.getElementById("save"+i).checked;
		if(save_check==true)
		{
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=true;
			var edit_check=document.getElementById("edit"+i).checked;
			if(edit_check==true)
			{
			var delete_check=document.getElementById("delete"+i).checked;
				if(delete_check==true)
				{
				document.getElementById("delete"+i).checked=true;
				}
			}
		}
		else
		{
		var edit_check=document.getElementById("edit"+i).checked;
			if(edit_check==true)
			{
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=true;
			}
			else
			{
			var chk_view=document.getElementById("view"+i).checked;
			if(chk_view==true)
			document.getElementById("view"+i).checked=true;
			document.getElementById("view"+i).disabled=false;			
			}
		/*document.getElementById("view"+i).checked=false;
		document.getElementById("view"+i).disabled=true;*/
		}
	}
}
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
<table width="75%" border="0" align="center"><!-- class="table_bor_1"-->
  <tr>
    <td align="center" ><table width="100%" class="tb_main" cellpadding="0" cellspacing="0" border="0" align="center">
      <tr class="headerrow">
        <td colspan="9" align="center"><b>ADD FUNCTION</b> </td>
      </tr>
      <tr>
        <td width="13%">&nbsp;</td>
        <td height="25">Select Module </td>
        <td height="25"><span class="font_style">
          <select name="cbomodule" id="cbomodule" class="combo_small"   onchange="return submit(this.form);">
            <option value="0"></option>
            <?php
	     LoadCombo($conn,"system.modulemaster" ,"id" ,"modulename",$ModuleId," where id in(select moduleid from system.activemodules where activeflag=1)","order by id");
	?>
          </select>
        </span></td>
        <td width="2%">&nbsp;</td>
        <td width="27%" valign="bottom" class="font_style">&nbsp;</td>
        <td width="3%" colspan="4">&nbsp;</td>
      </tr>
      <tr>
        <td nowrap="nowrap" class="font_style">&nbsp;</td>
        <td nowrap="nowrap" class="font_style">Select Mainmenu</td>
        <td><span class="font_style">
          <select name="cbomainmenu" id="cbomainmenu" class="combo_small"  onchange="return submit(this.form);" >
            <!--onchange="return onChangeAction('department',this.value)"-->
            <option value="0"></option>
            <?php
	     LoadCombo($conn,"system.mainmenu" ,"mainmenuid" ,"mainmenuname",$MainmenuId," where  moduleid=$ModuleId and activeflag=1 ","order by mainmenuid");
	?>
          </select>
        </span></td>
        <td>&nbsp;</td>
        <td align="center">&nbsp;</td>
        <td colspan="4" align="left" nowrap="nowrap"></td>
      </tr>
      <tr>
        <td colspan="3" nowrap="nowrap" class="font_style">&nbsp;</td>
        <td nowrap="nowrap" class="font_style">&nbsp;</td>
        <td nowrap="nowrap" class="font_style">&nbsp;</td>
        <td colspan="4" align="left" nowrap="nowrap"></td>
      </tr>
      <tr>
        <td colspan="5" nowrap="nowrap" class="font_style">

        <table width="100%" border="1">
          <tr>
            <th width="10%" height="43" align="center" class="fontclass">Slno.</th>
            <th width="42%" align="center" class="fontclass">Sub Menu Name</th>
            <th width="8%" align="left" class="fontclass"><div align="center">View
              <input name="select_all_view_txt" type="checkbox" id="select_all_view_txt" onclick="select_all_view()"  />
            </div></th>
            <th width="8%" align="center" class="fontclass"><div align="center">Save
              <input name="select_all_save_txt" type="checkbox" id="select_all_save_txt" onclick="select_all_save()" />
            </div></th>
            <th width="8%" align="center" class="fontclass"><div align="center">Edit&nbsp;
              <input name="select_all_edit_txt" type="checkbox" id="select_all_edit_txt" onclick="select_all_edit()" />
            </div></th>
            <th width="8%" align="left" class="fontclass"><div align="center">Delete
              <input name="select_all_delete_txt" type="checkbox" id="select_all_delete_txt" onclick="select_all_delete()" />
            </div></th>
            <th width="8%" align="left" class="fontclass"><div align="center">Approve
              <input name="select_all_approve_txt" type="checkbox" id="select_all_approve_txt" onclick="select_all_approve()" /></div></th>
            <th width="8%" align="left" class="fontclass"><div align="center">All&nbsp;
              <input name="select_all_txt" type="checkbox" id="select_all_txt" onclick="select_all()" /></div></th>
            <!--   <th width="10%" align="left" class="fontclass">&nbsp;</th> -->
          </tr>
          <tr><?php
$num=0;
if( $ModuleId && $MainmenuId)//
{
//echo 'display_view_count'.$display_view_count;?> 
            <?php 
		
	$display_view_count=0;
	$SelQry="select * from system.submenu where moduleid=$ModuleId and mainmenuid=$MainmenuId and activeflag=1 order by submenuid";
	$ExcSelQry=pg_query($conn,$SelQry);
	$NumRows=pg_num_rows($ExcSelQry);
	$i=1;
	
	//
	if($NumRows)
	{ 
	$check=1;
	}
	else
	{
	$display_view_count=0;
	$SelQry1="select * from system.submenu where moduleid=$ModuleId and mainmenuid=$MainmenuId and activeflag=1 ";//order by submenuid
	$ExcSelQry=pg_query($conn,$SelQry1);
	$NumRows=pg_num_rows($ExcSelQry);
	$i=1;
	$check=2;
	}
	/*if($NumRows==0 || $NumRows=="")
	{
	$SelQry="select * from kelerp.mainmenu where moduleid=$ModuleId";
	$ExcSelQry=pg_query($conn,$SelQry);
	$NumRows=pg_num_rows($ExcSelQry);
	}
	*/
		
		while($rowsrslt=pg_fetch_object($ExcSelQry))
		{
		
			if($check=='1')
			{
			$SelSubId=$rowsrslt->submenuid;
			$SelMainId=$rowsrslt->mainmenuid;
			$SelModuleid=$rowsrslt->moduleid;
			$SelSubMenuName=trim($rowsrslt->submenuname);
			}
			else
			{
			$SelSubId='0';
			$SelSubMenuName=trim($rowsrslt->mainmenuname);
			}
			//if($SelMainId) $SelMainMenu=getAfield($conn,"mainmenuname","kelerp.mainmenu"," where mainmenuid=$SelMainId"); 
			
			//$mid=$rowsrslt->menu_order;
			
			//if($SelModuleid) $SelModule=getAfield($conn,"modulename","kelerp.modulemaster"," where id=$SelModuleid"); 
			
			
			
			$display_view_name=str_replace(' ', '_',$SelSubMenuName);
			$display_view_name=$display_view_name._.'view';
			$display_view="";
			$display_view=getAfield($conn,"status","security.functions","where lower(functionname)=lower('$display_view_name')");
			if($display_view)
			$display_view_count++;
			
			
			$display_save_name=str_replace(' ', '_',$SelSubMenuName);
			$display_save_name=$display_save_name._.'save';
			$display_save="";
			$display_save=getAfield($conn,"status","security.functions","where lower(functionname)=lower('$display_save_name')");
			
			$display_edit_name=str_replace(' ', '_',$SelSubMenuName);
			$display_edit_name=$display_edit_name._.'edit';
			$display_edit="";
			$display_edit=getAfield($conn,"status","security.functions","where lower(functionname)=lower('$display_edit_name')");
			
			$display_delete_name=str_replace(' ', '_',$SelSubMenuName);
			$display_delete_name=$display_delete_name._.'delete';
			$display_delete="";
			$display_delete=getAfield($conn,"status","security.functions","where lower(functionname)=lower('$display_delete_name')");
			
			$display_approve_name=str_replace(' ', '_',$SelSubMenuName);
			$display_approve_name=$display_approve_name._.'approve';
			$display_approve="";
			$display_approve=getAfield($conn,"status","security.functions","where lower(functionname)=lower('$display_approve_name')");
			
			$display_all_name=str_replace(' ', '_',$SelSubMenuName);
			$display_all_name=$display_all_name._.'all';
			$display_all="";
			$display_all=getAfield($conn,"status","security.functions","where lower(functionname)=lower('$display_delete_name')");
			
			//$RowEx=ChekRowExist($conn,"submenuid","kelerp.submenu","where moduleid=$SelModuleid and  mainmenuid=$SelMainId and submenuname='$SelSubMenuName' and activeflag=1 ");
			
$num++;
		?>
          </tr>
          <tr align="center">
            <!-- -->
            <td height="31" align="" class="fontclass"><?php echo $num; ?></td>
            <td align="" class="fontclass"><div align="left">
                <input type="hidden" name="submenu_name<?php echo $num;?>" id="submenu_name<?php echo $num;?>" value=" <?php echo $SelSubMenuName; ?>"/>
                <?php echo $SelSubMenuName; ?>
                <input name="num_txt<?php echo $num;?>" type="hidden" id="num_txt<?php echo $num;?>" value="<?php echo $num;?>" size="3" maxlength="3"/>
                <input type="hidden" name="submenu_id_txt<?php echo $num;?>" id="submenu_id_txt<?php echo $num;?>" value="<?php echo $SelSubId;?>"/>
            </div></td>
            <td align="" class="fontclass"><input name="view<?php echo $num;?>" id="view<?php echo $num;?>" type="checkbox"
		onclick="view_check(document.getElementById('num_txt<?php echo $num;?>').value)"  <?php if($display_view){?> checked="checked" <?php } ?>value="1" /></td>
            <td align="" class="fontclass"><input name="save<?php echo $num;?>" id="save<?php echo $num;?>" type="checkbox" value="" 
		onclick="save_check(document.getElementById('num_txt<?php echo $num;?>').value)" <?php if($display_save){?> checked="checked" <?php } ?>value=""/></td>
            <td align="" class="fontclass"><input name="edit<?php echo $num;?>" id="edit<?php echo $num;?>" type="checkbox" 
		onclick="edit_check(document.getElementById('num_txt<?php echo $num;?>').value)" <?php if($display_edit){?> checked="checked" <?php } ?>value=""/></td>
            <td align="" class="fontclass"><input name="delete<?php echo $num;?>" id="delete<?php echo $num;?>" type="checkbox" 
		onclick="delete_check(document.getElementById('num_txt<?php echo $num;?>').value)" <?php if($display_delete){?> checked="checked" <?php } ?>value=""/></td>
            <td align="" class="fontclass"><input name="approve<?php echo $num;?>" id="approve<?php echo $num;?>" type="checkbox" 
		onclick="approve_check(document.getElementById('num_txt<?php echo $num;?>').value)" <?php if($display_approve){?> checked="checked" <?php } ?>value=""/></td>
            <td align="" class="fontclass"><input  type="checkbox" id="checkbox_all<?php echo $num;?>" name="checkbox_all<?php echo $num;?>"
		onclick="checkall(document.getElementById('num_txt<?php echo $num;?>').value)" <?php 
		if($display_all){?> checked="checked" <?php } ?>/></td>
          </tr>
          <?php
		$i++;
		}//while
	//}if
}//conection
	?>
          <tr align="center"class="darker">
            <td height="36" colspan="8"align="right" class="fontclass">&nbsp;
                <input name="btnsave" type="submit" id="btnsave" value="Save" onclick="remove_disable();" <?php if($savefunc<>1) echo 'disabled'; else echo "class='btnstyle'";  ?>/>
                <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle"/>            </td>
          </tr>
          <input type="hidden" name="totrows" id="totrows" value="<?php print($NumRows);?>" />
        </table></td>
        <td colspan="4" align="left" nowrap="nowrap"> <input type="hidden" name="totrows" id="totrows" value="<?php print($NumRows);?>" /><input type="hidden" name="total_rows_txt" id="total_rows_txt" value="<?php print($num);?>"/></td>
      </tr>
      <tr>
        <td colspan="2" nowrap="nowrap" class="font_style">&nbsp;</td>
        <td width="33%">&nbsp;</td>
        <td>&nbsp;</td>
        <td align="center">&nbsp;</td>
        <td colspan="4" align="left" nowrap="nowrap"></td>
      </tr>
      <tr>
        <td class="font_style" >&nbsp;</td>
        <td width="22%" class="font_style" >&nbsp;</td>
        <td colspan="3"></td>
        <td colspan="4" align="left">&nbsp;</td>
      </tr>
      <tr>
        <td class="font_style" >&nbsp;</td>
        <td class="font_style" >&nbsp;</td>
        <td colspan="7" align="center"><div id="DispBtn"></div></td>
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
