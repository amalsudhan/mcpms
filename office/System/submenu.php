<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("headermaster.php");

	/*$*/$CurUsName=$_SESSION['snccuser'];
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
	}

 	$ModuleId=isset($_REQUEST['CboModule']) && $_REQUEST['CboModule'] ? $_REQUEST['CboModule'] : 0;
	$Mainmenuid=isset($_REQUEST['cbomain']) && $_REQUEST['cbomain'] ? $_REQUEST['cbomain'] : 0;
	$FilePage=isset($_REQUEST['menupagen']) && $_REQUEST['menupagen'] ?pg_escape_string( trim($_REQUEST['menupagen']) ): "";
	$SubName=isset($_REQUEST['menuname']) && $_REQUEST['menuname'] ? pg_escape_string(trim($_REQUEST['menuname'] )): "";
	$Lmt=rowlimit();//for limit

   // $usrid=getCurUserId();
	$conn=dbconnect();
	$HidnId=isset($_POST['hidnId']) && $_POST['hidnId'] ? $_POST['hidnId'] : 0;
	////////////////////////////////////////
	$roleid=$_SESSION['user_role'];
	$functid=13;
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
	
	///////////////////////////////////////
	
	//$encripted_menuidies=$_REQUEST['pstr'];
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_submenu'];
	$_SESSION['pster_submenu']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
	$editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	$deletefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);
	
	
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
	$encripted_menuidies=$_SESSION['pster_submenu'];
	$_SESSION['pster_submenu']=$encripted_menuidies;
	
	
	
    if(isset($_POST['btnsave']))
     { 
		unset($_SESSION['SOffset']);
		unset($_SESSION['BalRows']);
		unset($_SESSION['STotRows']);
		unset($_SESSION['Type_OrderBy']);
		unset($_SESSION['Type_preOrdBy']);
		unset($_SESSION['Type_Ord']);
		unset($_SESSION['Type_preOrd']);
	   
	   $QryExsit=ChekRowExist($conn,"submenuid","system.submenu","where moduleid=$ModuleId  and mainmenuid=$Mainmenuid and submenuname='$SubName'");
	   if($QryExsit)
	   {
	    $mes="Already Exists...";
	   }
	   else
	   {
			
			///////////////////////////////////////////////////////////
			$bgq="begin work";
			pg_query($conn,$bgq);
			$lock_sql = "lock table system.submenu IN ROW EXCLUSIVE MODE";
			$lock_res=pg_query($conn,$lock_sql);
			$Next_Id=getNextIndex($conn,"submenuid","system.submenu");
			
			$mid=$_POST['CboModule'];
			//echo 'target_path_new--->'.$FilePage;
			/*if($mid!=1)
			{
			$target_path_new=getAfield($conn,"modulename","kelerp.modulemaster","where id=$mid");
			echo '<br>tarname-->'.$target_path_new=trim(ucfirst($target_path_new));
			$tarname= $_FILES['menupagen']['name'];
			//
			
			$target_path_new=$target_path_new."/".$tarname;
			//echo '<br>tarname---->'.
			$tarname=$target_path_new;
			}
			else
			{
			//echo '<br>tarname---->'.
			$tarname=basename( $_FILES['menupagen']['name']);
			$target_path_new=General."/".$tarname;
			//echo '<br>target_path_new--->'.
			$tarname=$target_path_new;
			}*/
			//////////////////////////////////////////////////////////////////////////////////////////////////
				if($Next_Id)
				{
					//					
					$mes=InsertQry($conn,"system.submenu","submenuid,mainmenuid,moduleid,submenuname,submenufilepath,submenufilename,activeflag","$Next_Id,$Mainmenuid,$ModuleId,'$SubName','$FilePage','$FilePage',0");
					if($mes==true)
					//$mes="Saved Succesfully";
					print("<script>alert('Saved successfully !!!'); window.parent.location.href='submenu.php';</script>");
					else
					$mes="Operation Failed!!!!";
				}
				else $mes="There is an Error while Saving";
				 $activityflag=2;
			$activity_table_name='system.submenu';
			$activity_table_index1=getmaximumvalue('submenuid',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	   
			
			$lockcom="COMMIT WORK";
			$lockcomexecute=pg_query($conn,$lockcom);
	  }
	  
    }
	
	if($HidnId)
	{
	$mes=DeleteQry($conn,"system.submenu","where submenuid=$HidnId");
	if($mes==true)
	//$mes="Deleted Successfully";
	print("<script>alert('Deleted successfully !!!'); window.parent.location.href='submenu.php';</script>");
	else
	$mes="Opeartion Failed!!!!!!";
	$HidnId=0;
	}
		
	/*else if(isset($_POST['btnclear']))
	{
		$HidnId=0;
	}
	if($HidnId)	
	{
		$SQR=pg_query($conn,"select * from kelerp.mainmenu where id=$HidnId");
		$SelRow=pg_fetch_object($SQR);
		$DesigDesc=$SelRow->designation;
		$DesigLevl=$SelRow->desig_level;
	}*/
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title><?php echo $_SESSION['projname']; ?></title>
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<script type="text/javascript">
function check(actiontype)
{
  if(actiontype=='save' || actiontype=='edit')
   {
		if(document.frm.CboModule.value==0)
		{
			alert('Please Select The Module Name');
			document.frm.CboModule.focus();
			return false;
		}
		else
		if(document.frm.cbomain.value==0)
		{
			alert('Please Select The Main Menu Name');
			document.frm.cbomain.focus();
			return false;
		}
		else
		if(document.frm.menuname.value=="")
		{
			alert('Please Enter The Sub menu Name');
			document.frm.menuname.focus();
			return false;
		}
		else
		if(document.frm.menupagen.value=="")
		{
			alert('Please Enter The Sub menu Page Name');
			document.frm.menupagen.focus();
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
 var deleteval=document.getElementById("deletehidden").value;
 alert("hai"+deleteval);
  if(deleteval==1)
  {
	var cnfrm=confirm("Are you sure you want to delete !");
	if(cnfrm==false) return false;
	else return true;
  }
  else
  {
    alert("No Permission to Delete");
  }
 }
function checkphppage(vlue)
{
	var parts = vlue.split('.');
	
	var ext = parts[1];
	if(ext)
	{
		if(ext=='php')
		{
			return true;
		}
		else
		{
			document.frm.menupagen.value="";
			alert("Only Php Page is Possible");
			return false;
		}
	}
	else
	{
		document.frm.menupagen.value="";
		alert("Please Enter A Valid Page Name");
	}
}
function clearform()
{
		
	window.parent.location.href='submenu.php';
	return false;
		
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
<table height="237"  align="center" class="table_bor_1" cellpadding="3" cellspacing="0" border="0">
  <tr class="darker2">
<td height="25" colspan="3" align="center">
<b> SUB MENU MASTER</b></td>
</tr>
    <tr class="darker">
      <td width="151" height="28" align="right" class="fontclass">&nbsp;</td>
      <td width="240" colspan="2" align="left">&nbsp;</td>
    </tr>
    <tr class="darker">
      <td height="28" class="fontclass" align="right">Module Name </td>
      <td colspan="2" align="left"><span class="fontclass">
        <select name="CboModule" id="CboModule" class="combo_small" onchange="submit(this.form);">
          <option value="0"></option>
          <?php 
	     LoadCombo($conn,"system.modulemaster" ,"id" ,"modulename",$ModuleId," where id in(select moduleid from system.activemodules where activeflag=1)","order by id asc");
	?>
        </select>
      </span></td>
    </tr>
    <tr class="darker">
      <td height="28" class="fontclass" align="right">Main Menu</td>
      <td colspan="2" align="left"><span class="fontclass">
        <select name="cbomain" id="cbomain" class="combo_small" onchange="submit(this.form);">
          <option value="0"></option>
          <?php 
	     LoadCombo($conn,"system.mainmenu" ,"mainmenuid" ,"mainmenuname",$Mainmenuid," where moduleid=$ModuleId and activeflag=1","order by mainmenuid asc");
	?>
        </select>
      </span></td>
    </tr>
    <tr class="darker">
      <td height="28" class="fontclass" align="right">Sub Menu Name</td>
      <td colspan="2" align="left"><input type="text" name="menuname" 
	  id="menuname" maxlength="100" onkeypress="return checkchar(event);" /></td>
    </tr>
    <tr class="darker">
      <td height="28" class="fontclass" align="right">Sub Menu Page</td>
      <td colspan="2" align="left"> <input type="text" name="menupagen" id="menupagen" maxlength="100"  onblur="return checkphppage(this.value);"/> <!----><!--onkeypress="return checkchar(event);"--></td>
    </tr> 
    <!-- <tr class="darker">
      <td width="152" height="28" class="fontclass" align="right">File Name</td> 
      <td width="240" colspan="2" align="left"><input name="menupagen" type="file" id="menupagen"/><!-- <input name="txtuploadfile" type="file" id="txtuploadfile"/> -->
     <!--  &nbsp;</td>
    </tr> -->
    <tr class="darker">
      <td height="21" colspan="3">&nbsp;</td>
    </tr>
    <tr class="darker">
      <td height="23" colspan="3" align="right"><div id="editdel">
        <?php if($HidnId){ ?>
        <input name="btnedit" type="submit" id="btnedit" value="Edit" <?php if($seditfunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onclick="return check('edit');"/>
        <input name="btndelete" type="submit" id="btndelete" value="Delete" <?php if($deletefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> />
        <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle"/>	  
        <?php } else {?>
        <input name="btnsave" type="submit" id="btnsave" value="Save" <?php if($savefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onclick="return check('save');"/>
        <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle" onclick="return clearform();"/>
        <?php }?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      </div><input type="hidden" name="hidnId" id="hidnId" <?php print("value=\"$HidnId\"");?>/><input type="hidden" id="deletehidden" value="<?php print($deletefunc);?>"></td>
    </tr>
</table>
  <!-- -->
  <br/>

<?php
		/////////// For Pagination
		if($ModuleId)
		$Qry="select * from system.submenu  where moduleid=$ModuleId";
		else 
		$Qry="select * from system.submenu ";
		$TotalRows=pg_num_rows(pg_query($conn,$Qry));
		$_SESSION['STotRows']=$TotalRows;

		if(!isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$TotalRows;

		setOffSetAndBalanceRows($GgloSel,$FirstVal,$Lmt,$Lmt,$TotalRows);

		
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	if($_SESSION['Type_OrderBy'] && $_SESSION['Type_Ord']) 
	{
		$Qry.=" order by ".$_SESSION['Type_OrderBy']." ".$_SESSION['Type_Ord']." ";
	}
	else
	{
		$Qry.=" order by submenuid ";
	}

	if($_SESSION['Type_OrderBy']) $_SESSION['Type_preOrdBy']=$_SESSION['Type_OrderBy'];
	if($_SESSION['Type_Ord']) $_SESSION['Type_preOrd']=$_SESSION['Type_Ord'];
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


		$Qry=$Qry." offset ".$_SESSION['SOffset']." limit $Lmt";	
		//msgprint($Qry);
		$SQR=pg_query($conn,$Qry);
				
		$FColor="#FFFFFF";
 if($TotalRows){		
	?>
  
<table width="50%" border="0" align="center" cellpadding="0" cellspacing="2" style="border-color:#299FA9">
      <tr>
    <th colspan="5" bgcolor="#0B70B3" align="left">
	<?php
		displayRptButtonsWithVal($_SESSION['SOffset'],$TotalRows,$_SESSION['BalRows'],$_SESSION['STotRows'],"submenu.php",$FColor,$Lmt,"CboModule",$ModuleId);
	?>	</th>
    </tr>
  <tr bgcolor="#0B70B3" class="tdth">
    <th class="tdth" align="center">Sl No</th>
    <th width="42%" align="center" class="tdth">Main Menu  Name </th>
    <th width="42%" align="center" class="tdth"><font class="tbtoplink">Sub Menu Name </font></th>
    <th width="19%" align="center" class="tdth"><font class="tbtoplink">File Name </font></th>
    <th width="26%" align="center" class="tdth">Delete</th>
</tr>
  
 <?php
	
	$SlNo=$_SESSION['SOffset']+1;
	while($rs=pg_fetch_object($SQR))
	{
		$SubMenuid=$rs->submenuid;
		$SubMenuNm=$rs->submenuname;
		$MainMenuId=$rs->mainmenuid;
		if($MainMenuId) $SelMainMenu=getAfield($conn,"mainmenuname","system.mainmenu"," where mainmenuid=$MainMenuId"); 
		$SelMenupath=$rs->submenufilepath;
		if($SelMenupath) $SelMenupath="../".$SelMenupath;
		$SelModuleid=$rs->moduleid;
		if($SelModuleid) $SelModule=getAfield($conn,"modulename","system.modulemaster"," where id=$SelModuleid"); 
		else $SelModule="";
		$passstr="$SubMenuid";
		
		if($BgColor=='#C0D5DA') $BgColor='#A6B9D0';
		else $BgColor='#C0D5DA';
 ?>
 
  <tr <?php print("bgcolor=\"$BgColor\"");?>>
    <td width="13%" class="tdtr" valign="middle"><div align="center"><?php print("$SlNo");?></div></td>
    <td class="tdtr" align="left" valign="middle"><?php print("$SelMainMenu");?></td>
    <td class="tdtr" align="left" valign="middle"><?php print("$SubMenuNm");?>&nbsp;</td>
	<td class="tdtr" align="left" valign="middle"><?php if($SelMenupath) print("<a href='$SelMenupath' target='_blank'><img src='../images/module/viewimg.jpg'></a>");?>&nbsp;</td>
    <td valign="middle" class="tdtr" align="center"><img src="../images/module/del.png" <?php print(" onclick=\"LoadValues('$passstr')\"");?> width="10"/></td>
  </tr>
  <?php 
	  $SlNo++;
  }
  ?>
</table>
<?php }
?>
  <br/><br/><br/>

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
