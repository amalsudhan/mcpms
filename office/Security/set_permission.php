<?php
	if(!isset($_SESSION))  session_start();
	include("commonfns.php");
	include("headermaster.php");

	$CurUsName=$_SESSION['kelerpuser'];;
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	/*$CurUrDist=getAfield($conn,"district","parameters.userdetails","where userid=$CurUsId");
	$_SESSION['Sncc_DistId']=$CurUrDist;*/
	if($CurUsId)
	{
	$CurUrOffi=getAfield($conn,"offid","parameters.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;

	if(isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$_SESSION['mybalrows'];
    if($_SESSION['seat_id_sess'])
		$seatid=$_SESSION['seat_id_sess'];
	else
		$seatid=getAfield($conn,"seatid","archives.seatassign","where userid=$CurUsId and assigndt <= CURRENT_DATE order by assigndt desc");
	
	}
	echo 'ModuleId'.$ModuleId=isset($_REQUEST['CboModule']) && $_REQUEST['CboModule'] ? $_REQUEST['CboModule'] : 0;
	echo 'Mainmenuid'.$MainmenuId=isset($_REQUEST['cbomain']) && $_REQUEST['cbomain'] ? $_REQUEST['cbomain'] : 0;
	
	$TotCnt=isset($_POST['totrows']) && $_POST['totrows'] ? $_POST['totrows'] : 0;
	$conn=dbconnect();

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
	$UsrTypeInd=getNextIndex($conn,"functionid","archives.functions");
	$QryExsit_All=ChekRowExist($conn,"functionname","archives.functions","where lower(functionname)=lower('$UsrTypeName')");
	//echo 'view'.$view=$_POST["view$i"];
	if($QryExsit_All)
		{
		if(isset($_POST["checkbox_all$i"]))
			{
			$status='1';
			$UpdateQry=UpdateQry($conn,"archives.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			}
			else
			{	
			echo 'tgfrtgdf';
			$status='0';
			$UpdateQry=UpdateQry($conn,"archives.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			/*$view=InsertQry($conn,"archives.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
			"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");*/
			}
			
		}
		else
			{
				if(isset($_POST["checkbox_all$i"]))
				{
				$submenu_name=str_replace(' ', '_',$submenu_name);
				$UsrTypeName=$submenu_name._.'all';
				//
				echo 'submenu_name---'.$UsrTypeName;
				$actionid='10';
				$status='1';
				$view=InsertQry($conn,"archives.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
				"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");
				}
			}
////////////////////////////////////////////////////////////////view////////////////////////////////////////////
	$submenu_name=str_replace(' ', '_',$submenu_name);
	$UsrTypeName='';
	$UsrTypeName=$submenu_name._.'view';
	$UsrTypeInd=getNextIndex($conn,"functionid","archives.functions");
	$QryExsit_View=ChekRowExist($conn,"functionname","archives.functions","where lower(functionname)=lower('$UsrTypeName')");
	//echo 'view'.$view=$_POST["view$i"];
	if($QryExsit_View)
		{
		if(isset($_POST["view$i"]))
			{
			$status='1';
			$UpdateQry=UpdateQry($conn,"archives.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			}
			else
			{	
			echo 'tgfrtgdf';
			$status='0';
			$UpdateQry=UpdateQry($conn,"archives.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			/*$view=InsertQry($conn,"archives.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
			"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");*/
			}
			
		}
		else
			{
				if(isset($_POST["view$i"]))
				{
				$submenu_name=str_replace(' ', '_',$submenu_name);
				$UsrTypeName=$submenu_name._.'view';
				//
				echo 'submenu_name---'.$UsrTypeName;
				$actionid='1';
				$status='1';
				$view=InsertQry($conn,"archives.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
				"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");
				}
			}
//////////////////////////////////////////////////////save/////////////////////////////////////////////////
	$submenu_name=str_replace(' ', '_',$submenu_name);
	$UsrTypeName=$submenu_name._.'save';
	$UsrTypeInd=getNextIndex($conn,"functionid","archives.functions");
	$QryExsit_Save=ChekRowExist($conn,"functionname","archives.functions","where lower(functionname)=lower('$UsrTypeName')");
	if($QryExsit_Save)
		{
		if(isset($_POST["save$i"]))
			{
			$status='1';
			$UpdateQry=UpdateQry($conn,"archives.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			}
			else
			{	
			$status='0';
			$UpdateQry=UpdateQry($conn,"archives.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			/*$view=InsertQry($conn,"archives.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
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
				$view=InsertQry($conn,"archives.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
				"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");
				}
			}
/////////////////////////////////////////////EDIT/////////////////////////////////////////////////////////
	$submenu_name=str_replace(' ', '_',$submenu_name);
	$UsrTypeName=$submenu_name._.'edit';
	$UsrTypeInd=getNextIndex($conn,"functionid","archives.functions");
	
	$QryExsit_Edit=ChekRowExist($conn,"functionname","archives.functions","where lower(functionname)=lower('$UsrTypeName')");
	if($QryExsit_Edit)
		{
		if(isset($_POST["edit$i"]))
			{
			$status='1';
			$UpdateQry=UpdateQry($conn,"archives.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			}
			else
			{	
			$status='0';
			$UpdateQry=UpdateQry($conn,"archives.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			/*$view=InsertQry($conn,"archives.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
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
				$view=InsertQry($conn,"archives.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
				"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");
				}
			}
//////////////////////////////////////////delete/////////////////////////////
	$submenu_name=str_replace(' ', '_',$submenu_name);
	$UsrTypeName=$submenu_name._.'delete';
	$UsrTypeInd=getNextIndex($conn,"functionid","archives.functions");
	
	$QryExsit_Delete=ChekRowExist($conn,"functionname","archives.functions","where lower(functionname)=lower('$UsrTypeName')");
	if($QryExsit_Delete)
		{
		if(isset($_POST["delete$i"]))
			{
			$status='1';
			$UpdateQry=UpdateQry($conn,"archives.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			}
			else
			{	
			$status='0';
			$UpdateQry=UpdateQry($conn,"archives.functions","status='$status'","where  lower(functionname)=lower('$UsrTypeName')");
			/*$view=InsertQry($conn,"archives.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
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
				$view=InsertQry($conn,"archives.functions","functionid,functionname,moduleid,mainmenuid,submenuid,actionid,status",
				"'$UsrTypeInd','$UsrTypeName','$ModuleId','$MainmenuId','$submenu_id','$actionid','$status'");
				}
			}
		$mes='Saved Sucessfully';
	}
	
}   
	//	echo 'ModuleId'.$ModuleId;echo 'Mainmenuid'. $MainmenuId;
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title><?php echo "Law Automation System"; ?></title>
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<script type="text/javascript" src="jsfunctions.js"></script>
<script type="text/javascript" src="check_box_functions.js"></script>
<script language="javascript">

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
		document.getElementById("checkbox_all"+i).checked=true;
		document.getElementById("view"+i).checked=true;
		document.getElementById("save"+i).checked=true;
		document.getElementById("edit"+i).checked=true;
		document.getElementById("delete"+i).checked=true;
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
		for(var i=1;i<=total_no;i++)
		{
		document.getElementById("checkbox_all"+i).checked=false;
		document.getElementById("edit"+i).checked=false;
		document.getElementById("save"+i).checked=false;
		document.getElementById("view"+i).checked=false;
		document.getElementById("delete"+i).checked=false;
		checkall(i);
		save_check(i)
		edit_check(i)
		delete_check(i)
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
	delete_check(i);
	}else
	{
	document.getElementById("select_all_save_txt").checked=false;
	document.getElementById("select_all_view_txt").checked=false;
	document.getElementById("select_all_view_txt").disabled=false;
	document.getElementById("select_all_edit_txt").checked=false;
	document.getElementById("select_all_delete_txt").checked=false;
	document.getElementById("select_all_txt").checked=false;
	document.getElementById("view"+i).disabled=false;
	document.getElementById("view"+i).checked=false;
	document.getElementById("save"+i).checked=false;
	document.getElementById("edit"+i).checked=false;
	document.getElementById("delete"+i).checked=false; 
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

function LoadValues(id)
{
  var conf=myFunction();
  if(conf==true)
  {
	 var Hdnid=id;
	 document.frm.hidnId.value=Hdnid;
	 document.frm.submit();
  } else return false;
}
function myFunction()
{
var cnfrm=confirm("Are you sure you want to delete !");
if(cnfrm==false) return false;
else return true;
}
</script>
</head>
<body  topmargin="0" leftmargin="0" rightmargin="0">
<form method="post" name="frm" enctype="multipart/form-data">
<?php
	MasterPageHeader("../");

?>
<br/><br/><br/><br/><br/>
<table width="496"  border="0"  align="center" cellpadding="3" cellspacing="0" class="table_bor_1">
     <tr class="darker2">
        <td colspan="9" align="center"><b>SET PERMISSION </b></td>
      </tr>
      <tr>
    <tr class="darker">
      <td width="228" height="28" align="right" class="fontclass"><p>&nbsp;</p>
      <p>Module Name </p></td>
      <td width="254" align="left"><p class="fontclass">&nbsp;
          </p>
        <p class="fontclass">
          <select name="CboModule" id="CboModule" class="combo_small" onchange="submit(this.form);">
            <option value="0"></option>
            <?php 
	     LoadCombo($conn,"archives.modulemaster" ,"id" ,"modulename",$ModuleId," where id in(select moduleid from archives.activemodules where activeflag=1)","order by id asc");
	?>
          </select>
        </p></td>
    </tr>
    <tr class="darker">
      <td height="28" align="right" class="fontclass">Main Menu</td>
      <td align="left"><span class="fontclass">
        <select name="cbomain" id="cbomain" class="combo_small" onchange="submit(this.form);">
          <option value="0"></option>
          <?php 
	     LoadCombo($conn,"archives.mainmenu" ,"mainmenuid" ,"mainmenuname",$MainmenuId," where moduleid=$ModuleId and activeflag=1","order by mainmenuid asc");
	?>
        </select>
      </span></td>
    </tr>
    <tr class="darker">
      <td height="28" align="right" class="fontclass">&nbsp;</td>
      <td align="left"><span class="fontclass">
      </span></td>
    </tr>
    
    <tr class="darker" align="center">
      <th height="28" colspan="3" align="left" class="fontclass">
<?php
$num=0;
if( $ModuleId &&$MainmenuId)//
{
//echo 'display_view_count'.$display_view_count;?>    
<table width="100%" border="1">
<tr>
<th width="11%" height="43" align="center" class="fontclass">Slno.</th>
  <th width="42%" align="center" class="fontclass">Sub Menu Name</th>
  <th width="11%" align="left" class="fontclass"><div align="center">View
		<input name="select_all_view_txt" type="checkbox" id="select_all_view_txt" onClick="select_all_view()"  />
  </div></th>
  <th width="9%" align="center" class="fontclass"><div align="center">Save 
		<input name="select_all_save_txt" type="checkbox" id="select_all_save_txt" onClick="select_all_save()" />
  </div></th>
  <th width="8%" align="center" class="fontclass"><div align="center">Edit
		<input name="select_all_edit_txt" type="checkbox" id="select_all_edit_txt" onClick="select_all_edit()" />
  </div></th>
  <th width="10%" align="left" class="fontclass"><div align="center">Delete
		<input name="select_all_delete_txt" type="checkbox" id="select_all_delete_txt" onClick="select_all_delete()" />
  </div></th>
  <th width="9%" align="left" class="fontclass"><div align="center">All
		<input name="select_all_txt" type="checkbox" id="select_all_txt" onclick="select_all()" />
  </div></th>
<!--   <th width="10%" align="left" class="fontclass">&nbsp;</th> -->
</tr>
<tr>
<?php  
	$display_view_count=0;
	$SelQry="select * from archives.submenu where moduleid=$ModuleId and mainmenuid=$MainmenuId order by submenuid";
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
	$SelQry1="select * from archives.mainmenu where moduleid=$ModuleId and mainmenuid=$MainmenuId ";//order by submenuid
	$ExcSelQry=pg_query($conn,$SelQry1);
	$NumRows=pg_num_rows($ExcSelQry);
	$i=1;
	$check=2;
	}
	/*if($NumRows==0 || $NumRows=="")
	{
	$SelQry="select * from archives.mainmenu where moduleid=$ModuleId";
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
			//if($SelMainId) $SelMainMenu=getAfield($conn,"mainmenuname","archives.mainmenu"," where mainmenuid=$SelMainId"); 
			
			//$mid=$rowsrslt->menu_order;
			
			//if($SelModuleid) $SelModule=getAfield($conn,"modulename","archives.modulemaster"," where id=$SelModuleid"); 
			
			
			
			$display_view_name=str_replace(' ', '_',$SelSubMenuName);
			$display_view_name=$display_view_name._.'view';
			$display_view="";
			$display_view=getAfield($conn,"status","archives.functions","where lower(functionname)=lower('$display_view_name')");
			if($display_view)
			$display_view_count++;
			
			
			$display_save_name=str_replace(' ', '_',$SelSubMenuName);
			$display_save_name=$display_save_name._.'save';
			$display_save="";
			$display_save=getAfield($conn,"status","archives.functions","where lower(functionname)=lower('$display_save_name')");
			
			$display_edit_name=str_replace(' ', '_',$SelSubMenuName);
			$display_edit_name=$display_edit_name._.'edit';
			$display_edit="";
			$display_edit=getAfield($conn,"status","archives.functions","where lower(functionname)=lower('$display_edit_name')");
			
			$display_delete_name=str_replace(' ', '_',$SelSubMenuName);
			$display_delete_name=$display_delete_name._.'delete';
			$display_delete="";
			$display_delete=getAfield($conn,"status","archives.functions","where lower(functionname)=lower('$display_delete_name')");
			
			$display_all_name=str_replace(' ', '_',$SelSubMenuName);
			$display_all_name=$display_all_name._.'all';
			$display_all="";
			$display_all=getAfield($conn,"status","archives.functions","where lower(functionname)=lower('$display_delete_name')");
			
			//$RowEx=ChekRowExist($conn,"submenuid","archives.submenu","where moduleid=$SelModuleid and  mainmenuid=$SelMainId and submenuname='$SelSubMenuName' and activeflag=1 ");
			
$num++;
		?>   
		
		<tr align="center"> <!-- -->
		<td height="31" align="" class="fontclass"><?php echo $num; ?></td>
		<td align="" class="fontclass">
		  <div align="left">
		  <input type="hidden" name="submenu_name<?php echo $num;?>" id="submenu_name<?php echo $num;?>" value=" <?php echo $SelSubMenuName; ?>"/>
		  <?php echo $SelSubMenuName; ?>
		  <input name="num_txt<?php echo $num;?>" type="hidden" id="num_txt<?php echo $num;?>" value="<?php echo $num;?>" size="3" maxlength="3"/>
		  <input type="hidden" name="submenu_id_txt<?php echo $num;?>" id="submenu_id_txt<?php echo $num;?>" value="<?php echo $SelSubId;?>"/>
		    </div></td>
		<td align="" class="fontclass">
		<input name="view<?php echo $num;?>" id="view<?php echo $num;?>" type="checkbox"
		onClick="view_check(document.getElementById('num_txt<?php echo $num;?>').value)"  <?php if($display_view){?> checked <?php } ?>value="1" /></td>
		<td align="" class="fontclass">
		<input name="save<?php echo $num;?>" id="save<?php echo $num;?>" type="checkbox" value="" 
		onClick="save_check(document.getElementById('num_txt<?php echo $num;?>').value)" <?php if($display_save){?> checked <?php } ?>value=""/></td> 
		<td align="" class="fontclass"><input name="edit<?php echo $num;?>" id="edit<?php echo $num;?>" type="checkbox" 
		onClick="edit_check(document.getElementById('num_txt<?php echo $num;?>').value)" <?php if($display_edit){?> checked <?php } ?>value=""/></td>
		<td align="" class="fontclass"><input name="delete<?php echo $num;?>" id="delete<?php echo $num;?>" type="checkbox" value="" 
		onClick="delete_check(document.getElementById('num_txt<?php echo $num;?>').value)" <?php if($display_delete){?> checked <?php } ?>value=""/></td>
		<td align="" class="fontclass">
		<input  type="checkbox" id="checkbox_all<?php echo $num;?>" name="checkbox_all<?php echo $num;?>"
		onClick="checkall(document.getElementById('num_txt<?php echo $num;?>').value)" <?php 
		if($display_all){?> checked <?php } ?>/></td>
		</tr>
       <?php
		$i++;
		}//while
	//}if
}//conection
	?>
	<tr align="center"class="darker">
		  <td height="36" colspan="7"align="right" class="fontclass">&nbsp;
		 <input name="btnsave" type="submit" id="btnsave" value="Save" class="btnstyle" onclick="  remove_disable();"/>
<input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle"/>

		  </td></tr>
        <input type="hidden" name="totrows" id="totrows" value="<?php print($NumRows);?>" />
      </table>
</tr>
<tr class="darker">
<td height="28" colspan="3" align="" class="fontclass"><input type="hidden" name="total_rows_txt" id="total_rows_txt" value="<?php print($num);?>"/></td>
</tr>
<tr class="darker">
<td height="23" colspan="3" align="right">
</td>
</tr>
</table>

<?php DesignBy('../');?>
</form>
</body>
</html>
<?php if($mes) msgalert($mes);?>
