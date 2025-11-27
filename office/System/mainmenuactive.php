<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("headermaster.php");

	/*$CurUsName=$_SESSION['snccuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	$CurUrDist=getAfield($conn,"district","parameters.userdetails","where userid=$CurUsId");
	$_SESSION['Sncc_DistId']=$CurUrDist;
	$CurUrOffi=getAfield($conn,"offid","parameters.userdetails","where userid=$CurUsId");
	$_SESSION['Sncc_OffId']=$CurUrOffi;

	if(isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$_SESSION['mybalrows'];
    if($_SESSION['seat_id_sess'])
		$seatid=$_SESSION['seat_id_sess'];
	else
		$seatid=getAfield($conn,"seatid","parameters.seatassign","where userid=$CurUsId");
	$gloSortBy=isset($_REQUEST['SortBy']) && $_REQUEST['SortBy'] ? $_REQUEST['SortBy'] : "";
	$gloOrd=isset($_REQUEST['ord']) && $_REQUEST['ord'] ? $_REQUEST['ord'] : "";
	
	if($gloSortBy && $gloOrd)
	{
		unset($_SESSION['SOffset']);
		unset($_SESSION['BalRows']);
		unset($_SESSION['STotRows']);
		unset($_SESSION['mysec']);
		unset($_SESSION['mybalrows']);
	}
	
	$FirstVal=isset($_REQUEST['txtEntVal']) && $_REQUEST['txtEntVal'] ? $_REQUEST['txtEntVal'] : 0;//For Pagination
	$GgloSel=isset($_REQUEST['gloSel']) && $_REQUEST['gloSel'] ? $_REQUEST['gloSel'] : "";//For Pagination
	//For Pagination

	if($gloSortBy && $gloOrd) 
	{
		$_SESSION['Type_OrderBy']=$gloSortBy;
		$_SESSION['Type_Ord']=$gloOrd;
		if($gloSortBy==$_SESSION['Type_preOrdBy'])
		{
			if($_SESSION['Type_preOrd']=="asc") $_SESSION['Type_Ord']="desc";
			else $_SESSION['Type_Ord']="asc";
		}
	}*/

	$TotCnt=isset($_POST['totrows']) && $_POST['totrows'] ? $_POST['totrows'] : 0;
	$Lmt=25;
   // $usrid=getCurUserId();
	$conn=dbconnect();
	$HidnId=isset($_POST['hidnId']) && $_POST['hidnId'] ? $_POST['hidnId'] : 0;
	//////////////////////////////////////
	$roleid=$_SESSION['user_role'];
	$functid=12;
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
	
	}*/
	
	
	$module_id=isset($_POST['CboModule']) && $_POST['CboModule'] ? $_POST['CboModule']:0;
	
	
	//////////////////////////////////////////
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
	$encripted_menuidies=$_SESSION['pster_main_act'];
	$_SESSION['pster_main_act']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	 $editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	//$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	//$flagfunc=1;
	//$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
	//$savefunc=1;
   // $editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	//$editfunc=1;
	//$deletefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);
	//$deletefunc=1;
	
	
	
    if(isset($_POST['btnsave']))
     { 
	  $bgq="begin work";
      pg_query($conn,$bgq);
	   $QryExsit1=ChekRowExist($conn,"mainmenuid","system.mainmenu","where activeflag=1");
	   if($QryExsit1)
	   {
			$mes=UpdateQry($conn,"system.mainmenu","activeflag=1","where activeflag=1");
			if($mes==true)
			//$mes="Updated Successfully";
			print("<script>alert('Updated successfully '); window.parent.location.href='mainmenuactive.php';</script>");
			else
			$mes="Opeartion Failed!!!!!!";
	   }
		
	    for($i=0;$i<=$TotCnt;$i++)
		{
			
			$ModuleHre=isset($_POST['module'.$i]) && $_POST['module'.$i] ? $_POST['module'.$i] : "";
			$MenuidHre=isset($_POST['chkname'.$i]) && $_POST['chkname'.$i] ? $_POST['chkname'.$i] : "";
			$MenuidOrder=isset($_POST['priority_txt'.$i]) && $_POST['priority_txt'.$i] ? $_POST['priority_txt'.$i] : "";
			//print "menu id=====<br>".$MenuidOrder;
			if($ModuleHre && $MenuidHre && $MenuidOrder)
			{
				  $QryExsit=ChekRowExist($conn,"mainmenuid","system.mainmenu","where moduleid=$ModuleHre and mainmenuid=$MenuidHre and activeflag=1");
				  if($QryExsit)
				   { 
						continue;
						//$mes="Saved Successfully";
						print("<script>alert('Saved successfully '); window.parent.location.href='mainmenuactive.php';</script>");
				   }
				   else
				   {
						 
						  $mes=UpdateQry($conn,"system.mainmenu","activeflag=1 ,menu_order='$MenuidOrder'","where moduleid=$ModuleHre and mainmenuid=$MenuidHre and activeflag=0");
						  // $mes=UpdateQry($conn,"system.mainmenu","","where moduleid=$ModuleHre and mainmenuid=$MenuidHre");// and mainmenuid=$MenuidHre and activeflag=0
// 							if($mes==true)
			if($mes==true)
			//$mes="Updated Successfully";
			print("<script>alert('Updated successfully '); window.parent.location.href='mainmenuactive.php';</script>");
			else
			$mes="Opeartion Failed!!!!!!";
				   }
		   }
       }
	       $activityflag=3;
			$activity_table_name='system.mainmenu';
			$activity_table_index1=getmaximumvalue('mainmenuid',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			
			$lockcom="COMMIT WORK";
			$lockcomexecute=pg_query($conn,$lockcom);
	}   
	
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title><?php echo $_SESSION['projname']; ?></title>
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<script type="text/javascript">
function check_values()
{
var totat_num=document.frm.totrows.value;
for(var i=1;i<totat_num;i++)
	{
	//alert(''+i);
    var chk=document.getElementById('chkname'+i).checked;
		//alert(''+chk);
		if(chk==true)
		{
		var order_val=document.getElementById('priority_txt'+i).value;
			//alert(''+order_val);
			if(order_val=="")
			{
			alert('Please Enter Priority');
			document.getElementById('priority_txt'+i).focus();
			return false;
			
			}
			else {}
			
		}else {}
	}
}
function remove_menu(val)
{
var chk=document.getElementById('chkname'+val).checked;
//alert('c_p_value='+chk);
	if(chk==false)
	{
	document.getElementById('priority_txt'+val).disabled=true;
	document.getElementById('chkname'+val).checked=false;
	return true
	}
	else if(chk==true)
		{
		document.getElementById('priority_txt'+val).disabled=false;
		document.getElementById('chkname'+val).checked=true;
		return true
		
		}//if(chk==true)*/
}

function check(actiontype)
{
  if(actiontype=='save' || actiontype=='edit')
   {
		if(document.frm.txtdesignation.value=="")
		{
			alert('Please Enter The designation');
			document.frm.txtdesignation.focus();
			return false;
		}
		else return true;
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
<form method="post" name="frm" >
<?php
	MasterPageHeader("../");

?>
<br/><br/><br/><br/><br/>
<?php
if($flagfunc)
{
?>

<table height="209"  align="center" class="table_bor_1" cellpadding="3" cellspacing="0" border="0" width="75%">
  <tr class="darker2">
    <td height="25" colspan="5" align="center"><b> ACTIVATE MAIN MENU </b></td>
  </tr>

  <tr class="darker" align="center">
    <td class="fontclass" align="right">&nbsp;</td>
    <td height="28" colspan="3" align="right" class="fontclass">&nbsp;</td>
    <td align="left">&nbsp;</td>
  </tr>
  <tr class="darker" align="center">
    <td class="fontclass" align="right">&nbsp;</td>
    <td height="28" colspan="3" align="right" class="fontclass">
	  <div align="center"><strong>Module Name</strong>	      
	    <select name="CboModule" id="CboModule" class="combo_small" onchange="submit(this.form);">
            <option value="0"></option>
            <?php 
	     LoadCombo($conn,"system.modulemaster" ,"id" ,"modulename",$module_id," where id in(select moduleid from system.activemodules where activeflag=1)","order by id asc");
	?>
          </select>
      </div></td>
    <td align="left">&nbsp;</td>
  </tr>
  <tr class="darker">
    <td class="fontclass" align="right">&nbsp;</td>
    <td height="28" align="left" class="fontclass">&nbsp;</td>
    <th align="left" class="fontclass">&nbsp;</th>
    <th align="center" class="fontclass">&nbsp;</th>
    <td align="left" class="fontclass">&nbsp;</td>
  </tr>
  <tr class="darker">
    <td class="fontclass" align="right">&nbsp;</td>
    <td width="210" height="28" align="left" class="fontclass"><b>Module Name</b> </td>
    <th width="214" align="left" class="fontclass">Main Menu </th>
    <th align="center" class="fontclass">Active</th>
    <td align="left" class="fontclass"><strong>Priority&nbsp;</strong></td>
  </tr>
  <?php
	$SelQry="select mainmenuid,moduleid,mainmenuname,menu_order,activeflag from system.mainmenu"; 
	if($module_id)
	$SelQry.=" where moduleid=$module_id";
	 $SelQry.=" order by mainmenuid";
	 //echo   $SelQry;
	$ExcSelQry=pg_query($conn,$SelQry);
	$NumRows=pg_num_rows($ExcSelQry);
	$i=1;
	if($NumRows>0)
	{
		  while($rowsrslt=pg_fetch_object($ExcSelQry))
		  {
		    $SelMainId=$rowsrslt->mainmenuid;
		    $SelModuleid=$rowsrslt->moduleid;
			if($SelModuleid) $SelModule=getAfield($conn,"modulename","system.modulemaster"," where id=$SelModuleid"); 
			$SelMainMenuName=$rowsrslt->mainmenuname;
			$SelMainMenuName=pg_escape_string($SelMainMenuName);
			//echo '<br>mid-->'.
			$mid=$rowsrslt->menu_order;
			$RowEx=ChekRowExist($conn,"mainmenuid","system.mainmenu","where moduleid=$SelModuleid and mainmenuname='$SelMainMenuName' and activeflag=1");
			
		?>
  <tr class="darker">
    <td width="48" class="fontclass" align="right">&nbsp;</td>
    <td height="28" align="left" class="fontclass"><?php if($SelModule) print($SelModule);print("<input type=\"hidden\" name=\"module$i\" id=\"module$i\" value=\"$SelModuleid\"  />");?></td>
    <td height="28" align="left" class="fontclass"><?php if($SelMainMenuName) print($SelMainMenuName);?></td>
    <?php
	   print("<td height=\"28\" class=\"fontclass\" align=\"center\"><input type=\"checkbox\"  name=\"chkname$i\" id=\"chkname$i\" onClick=\"return remove_menu($i)\" value=\"$SelMainId\""); if($RowEx) print("checked=\"checked\" "); print("/>");?>
    <td width="125" align="left"><input type="text" name="priority_txt<?php echo $i; ?>" id="priority_txt<?php echo $i; ?>" maxlength="3" size="3" value="<?php echo $mid;?>" onkeypress="return numeric(event)" />
&nbsp;</td>
  </tr>
  <?php
		$i++;
		}
		
   }
	?>
  <input type="hidden" name="totrows" id="totrows" value="<?php print($NumRows);?>" />
  <tr class="darker">
    <td height="21" colspan="5">&nbsp;</td>
  </tr>
  <tr class="darker">
    <td height="23" colspan="5" align="right"><div id="editdel">
        <?php if($HidnId){ ?>
        <input name="btnedit" type="submit" id="btnedit" value="Edit" class="btnstyle" onclick="return check('edit');"/>
        <input name="btndelete" type="submit" id="btndelete" value="Delete" class="btnstyle" />
        <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle"/>
        <?php } else {?>
        <input name="btnsave" type="submit" id="btnsave" value="Edit" <?php if($editfunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onclick="return check_values();"/>
        <!--  -->
        <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle"/>
        <?php }?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </div>
        <input type="hidden" name="hidnId" id="hidnId" <?php print("value=\"$HidnId\"");?>/></td>
  </tr>
</table>
<br/>
<br/><br/>


</form>
<?php
}
else
{

print("<script>alert('Not Sufficient Previlege!!');</script>");
}
?>
<?php
  DesignBy("../");
?>
</body>
</html>
<?php if($mes) msgalert($mes);?>
