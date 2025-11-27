<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("headermaster.php");

	$CurUsName=$_SESSION['snccuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	$CurUrDist=getAfield($conn,"district","security.userdetails","where userid=$CurUsId");
	$_SESSION['Sncc_DistId']=$CurUrDist;
	$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$_SESSION['Sncc_OffId']=$CurUrOffi;

	if(isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$_SESSION['mybalrows'];
    if($_SESSION['seat_id_sess'])
		$seatid=$_SESSION['seat_id_sess'];
	else
		$seatid=getAfield($conn,"seatid","security.seatassign","where userid=$CurUsId");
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
	}/**/

 	$ModuleId=isset($_REQUEST['CboModule']) && $_REQUEST['CboModule'] ? $_REQUEST['CboModule'] : 0;
	$Mainmenuid=isset($_REQUEST['cbomain']) && $_REQUEST['cbomain'] ? $_REQUEST['cbomain'] : 0;
	$TotCnt=isset($_POST['totrows']) && $_POST['totrows'] ? $_POST['totrows'] : 0;
	$Lmt=25;
	$conn=dbconnect();
	/////////////////////////////////////////
	$roleid=$_SESSION['user_role'];
	$functid=14;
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
	
	
	//////////////////////////////////////////////
	
	//$encripted_menuidies=$_REQUEST['pstr'];
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_sub_act'];
	$_SESSION['pster_sub_act']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	//$flagfunc=1;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
	//$savefunc=1;
    $editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	//$editfunc=1;
	$deletefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);
	//$deletefunc=1;
	
	//$flagfunc=1;$savefunc=1;$editfunc=1;$deletefunc=1;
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
	/*if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_subactmod'];
	$_SESSION['pster_subactmod']=$encripted_menuidies;
	*/
    if(isset($_POST['btnsave']))
     { 
	 	 $bgq="begin work";
         pg_query($conn,$bgq);
	   $QryExsit1=ChekRowExist($conn,"submenuid","system.submenu","where mainmenuid=$Mainmenuid and moduleid=$ModuleId and activeflag=1");
	   if($QryExsit1)
	   {
			$mes=UpdateQry($conn,"system.submenu","activeflag=0","where mainmenuid=$Mainmenuid and moduleid=$ModuleId and activeflag=1");
	   		if($mes==true)
			//$mes="Updated Successfully";
			print("<script>alert('Updated Successfully'); window.parent.location.href='submenuactivate.php';</script>");
			else
			$mes="Opeartion Failed!!!!!!";
	   }
		
	    for($i=0;$i<=$TotCnt;$i++)
		{
			$SubMenuidHre=isset($_POST['chkname'.$i]) && $_POST['chkname'.$i] ? $_POST['chkname'.$i] : "";
			$MenuidOrder=isset($_POST['priority_txt'.$i]) && $_POST['priority_txt'.$i] ? $_POST['priority_txt'.$i] : "";
 
			//print "menu id=====<br>".$MenuidOrder;
			if($ModuleId && $Mainmenuid && $SubMenuidHre && $MenuidOrder)
			{
				  $QryExsit=ChekRowExist($conn,"submenuid","system.submenu","where moduleid=$ModuleId and mainmenuid=$Mainmenuid and submenuid=$SubMenuidHre and activeflag=1");
				  if($QryExsit)
				   { 
						continue;
						//$mes="Saved Successfully";
						print("<script>alert('Saved Successfully'); window.parent.location.href='submenuactivate.php';</script>");
				   }
				   else
				   {
				   $mes=UpdateQry($conn,"system.submenu","activeflag=1 , menu_order=$MenuidOrder","where moduleid=$ModuleId and mainmenuid=$Mainmenuid and submenuid=$SubMenuidHre and activeflag=0");
					if($mes==true)
			//$mes="Updated Successfully";
			print("<script>alert('Updated Successfully'); window.parent.location.href='submenuactivate.php';</script>");
			else
			$mes="Opeartion Failed!!!!!!";				 
				  //$mes=UpdateQry($conn,"kelerp.submenu","menu_order=$MenuidOrder","where moduleid=$ModuleId and mainmenuid=$Mainmenuid and submenuid=$SubMenuidHre ");//and activeflag=0

				   }
		   }
       }
	        $activityflag=3;
			$activity_table_name='system.submenu';
			$activity_table_index1=getmaximumvalue('submenuid',$activity_table_name,'');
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
<script type="text/javascript" src="jsfunctions.js"></script>
<script type="text/javascript">
function check_values()
{
var module_txt=document.frm.CboModule.value;
//alert(''+module_txt);	
/**/if(module_txt!=0)
	{
	var cbomain=document.frm.cbomain.value;
	//	alert(''+cbomain);	
		if(cbomain !=0)
		{
		var totat_num=document.frm.totrows.value;
		//alert(''+totat_num);	
		for( var i=1; i<totat_num; i++)
			{
			//		alert('i-------->'+i);
			var chk=document.getElementById('chkname'+i).checked;
				//				alert(''+chk);
				if(chk==true)
				{
				var order_val=document.getElementById('priority_txt'+i).value;
				//		alert('order_val------->'+order_val);
					if (order_val=="")
					{
					alert('Please Enter Priority');
					document.getElementById('priority_txt'+i).focus();
					return false;//
					}
					//else {}
				}//else {}
			}/**/
		}
		else {
		alert('Please Select Main Menu');
		document.frm.cbomain.focus();
		return false;
			 }
	}else 
	{
	alert('Please Select Module');
	document.frm.CboModule.focus();
	return false;
	}
}
/*function check(actiontype)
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
}*/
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
<?php
if($flagfunc)
{
?>
<table height="321"  align="center" class="table_bor_1" cellpadding="3" cellspacing="0" border="0">
  <tr class="darker2">
<td height="25" colspan="3" align="center"><b>ACTIVATE SUB MENU</b></td>
</tr>
    <tr class="darker">
      <td width="237" height="28" align="right" class="fontclass">&nbsp;</td>
      <td width="249" align="left">&nbsp;</td>
    </tr>
    <tr class="darker">
      <td height="28" align="right" class="fontclass">Module Name </td>
      <td align="left"><span class="fontclass">
        <select name="CboModule" id="CboModule" class="combo_small" onchange="submit(this.form);">
          <option value="0"></option>
          <?php 
	     LoadCombo($conn,"system.modulemaster" ,"id" ,"modulename",$ModuleId," where id in(select moduleid from system.activemodules where activeflag=1)","order by id asc");
	?>
        </select>
      </span></td>
    </tr>
    <tr class="darker">
      <td height="28" align="right" class="fontclass">Main Menu</td>
      <td align="left"><span class="fontclass">
        <select name="cbomain" id="cbomain" class="combo_small" onchange="submit(this.form);">
          <option value="0"></option>
          <?php 
	     LoadCombo($conn,"system.mainmenu" ,"mainmenuid" ,"mainmenuname",$Mainmenuid," where moduleid=$ModuleId and activeflag=1","order by mainmenuid asc");
	?>
        </select>
      </span></td>
    </tr>
    
    <tr class="darker">
      <th height="28" colspan="3" align="right" class="fontclass"><table width="100%" border="0">
        <tr>
          <th width="7%" align="center" class="fontclass">&nbsp;</th>
          <th width="26%" align="left" class="fontclass">Sub Menu Name</th>
          <th width="22%" align="center" class="fontclass">Active</th>
           <th width="45%" align="left" class="fontclass">Priority</th>
	      </tr>
		<?php
		if($ModuleId && $Mainmenuid)
		{
			$SelQry="select *from system.submenu where moduleid=$ModuleId and mainmenuid=$Mainmenuid order by submenuid";
			$ExcSelQry=pg_query($conn,$SelQry);
			$NumRows=pg_num_rows($ExcSelQry);
			$i=1;
			if($NumRows>0)
			{
				while($rowsrslt=pg_fetch_object($ExcSelQry))
				{
				
					$SelSubId=$rowsrslt->submenuid;
					$SelMainId=$rowsrslt->mainmenuid;
					if($SelMainId) $SelMainMenu=getAfield($conn,"mainmenuname","system.mainmenu"," where mainmenuid=$SelMainId"); 
					
					$mid=$rowsrslt->menu_order;
					$SelModuleid=$rowsrslt->moduleid;
					if($SelModuleid) $SelModule=getAfield($conn,"modulename","system.modulemaster"," where id=$SelModuleid"); 
					$SelSubMenuName=$rowsrslt->submenuname;
					
					$RowEx=ChekRowExist($conn,"submenuid","system.submenu","where moduleid=$SelModuleid and  mainmenuid=$SelMainId and submenuname='$SelSubMenuName' and activeflag=1 ");
		
		?>
        <tr>
          <td align="left" class="fontclass">&nbsp;</td>
          <td align="left" class="fontclass"><?php if($SelSubMenuName) print($SelSubMenuName);?></td>
          <?php
	   print("<td height=\"28\" class=\"fontclass\" align=\"center\"><input type=\"checkbox\"  name=\"chkname$i\" id=\"chkname$i\" value=\"$SelSubId\""); if($RowEx) print("checked=\"checked\" "); print("/>");?></td>
           <td align="left" class="fontclass"><input onkeypress="return numeric(event);" name="priority_txt<?php echo $i; ?>" id="priority_txt<?php echo $i; ?>" type="text" size="3" maxlength="3" onKeyPress="return numeric(event)" value="<?php echo $mid;?>" /></td></tr>
		  <?php
		$i++;
		}
		
   }
   }
	?>
	 <input type="hidden" name="totrows" id="totrows" value="<?php print($NumRows);?>" />
        <tr>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          </tr>
      </table></th>
    </tr>
    <tr class="darker">
      <th height="28" colspan="3" align="right" class="fontclass">&nbsp;</th>
    </tr>
	
    <tr class="darker">
      <td height="23" colspan="3" align="right"><div id="editdel">
        <?php if($HidnId){ ?>
        <input name="btnedit" type="submit" id="btnedit" value="Edit" <?php if($editfunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onclick="return check('edit');"/>
        <input name="btndelete" type="submit" id="btndelete" value="Delete" <?php if($deletefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> />
        <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle"/>	  
        <?php } else {?>
        <input name="btnsave" type="submit" id="btnsave" value="Edit" <?php if($editfunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onclick="return  check_values();"/><!--,check('save')-->
        <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle"/>
        <?php }?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      </div><input type="hidden" name="hidnId" id="hidnId" <?php print("value=\"$HidnId\"");?>/></td>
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
