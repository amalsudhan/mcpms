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

 	$ModuleName=isset($_REQUEST['modulename']) && $_REQUEST['modulename'] ? pg_escape_string(trim($_REQUEST['modulename'])) : "";
	$FileName=isset($_REQUEST['txtuploadfile']) && $_REQUEST['txtuploadfile'] ? $_REQUEST['txtuploadfile'] : "";
	$Lmt=rowlimit();
	
   // $usrid=getCurUserId();
	$conn=dbconnect();
	$HidnId=isset($_POST['hidnId']) && $_POST['hidnId'] ? $_POST['hidnId'] : 0;
	////////////////////////////////////////
	$CurUsId=getCurUserId();
	$roleid=$_SESSION['user_role'];
	$encripted_menuidies=$_REQUEST['pstr'];
	//$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$functid=9;
		$cur_userid=getCurUserId();
	//$receipt_id = getReceiptId($conn);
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
	$encripted_menuidies=$_SESSION['pster_moduleadd'];
	$_SESSION['pster_moduleadd']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	
	/*$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
	$editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	$deletefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);
	*/	
    if(isset($_POST['btnsave']))
     { 
		unset($_SESSION['SOffset']);
		unset($_SESSION['BalRows']);
		unset($_SESSION['STotRows']);
		unset($_SESSION['Type_OrderBy']);
		unset($_SESSION['Type_preOrdBy']);
		unset($_SESSION['Type_Ord']);
		unset($_SESSION['Type_preOrd']);
	   
	   $QryExsit=ChekRowExist($conn,"id","system.modulemaster","where modulename='$ModuleName'");
	   if($QryExsit)
	   {
	    $mes="Already Exists...";
	   }
	   else
	   {
			
			///////////////////////////////////////////////////////////
			$bgq="begin work";
			pg_query($conn,$bgq);
			$lock_sql = "lock table system.modulemaster IN ROW EXCLUSIVE MODE";
			$lock_res=pg_query($conn,$lock_sql);
			$Next_Id=getNextIndex($conn,"id","system.modulemaster");
			/*for($yr=11;$yr<=60;$yr++)
			{
				$rs1=@mkdir('../images/module/'.$yr, 0777);
				for($mn=100;$mn<200;$mn++)
				{
					$rs=@mkdir('../images/module/'.$yr.'/'.$mn, 0777);
				}
			}*/
			$attachid=$Next_Id;
			$n=($attachid+1)%5000;
			$y=floor($n/100)+11;
			$m=$n%100+100;
			$target_path ="../images/module/";//$y/$m/
			$tarpath=$target_path;
			$target_path_new ="images/module/";//$y/$m/
			$filename = $_FILES['txtuploadfile']['name'];
			$ext = pathinfo($filename, PATHINFO_EXTENSION);
			if($ext=='gif' || $ext=='png')
			{
				$tarname=$attachid.'modl'.'_'. basename( $_FILES['txtuploadfile']['name']);
				$target_path = $target_path .$tarname; 
				$target_path_new=$target_path_new.$tarname; 
				move_uploaded_file($_FILES['txtuploadfile']['tmp_name'],$target_path);
				
				////////////////////////////////////////////////////////////
				if($Next_Id)
				{
					$mes=InsertQry($conn,"system.modulemaster","id,modulename,modulefilepath,modulefilename","$Next_Id,'$ModuleName','$target_path_new','$tarname'");
					if($mes==true)
					$mes="Saved Successfully";
					else
					$mes="Opeartion Failed!!!!!!";
					/*print "insert into system.modulemaster(id,modulename,modulefilepath,modulefilename) values($Next_Id,'$ModuleName','$target_path','$tarname') ";*/
				}
				else $mes="There is an Error while Saving";
			}
			else 
			{
				$target_path="";
				$tarname="";
				$mes="Error, not a valid  type only gif file can be uploaded";
			}
			$activityflag=2;
			$activity_table_name='system.modulemaster';
			$activity_table_index1=getmaximumvalue('id',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			$lockcom="COMMIT WORK";
			$lockcomexecute=pg_query($conn,$lockcom);
	  }
    }
	
	if($HidnId)
	{
	$bgq="begin work";
    pg_query($conn,$bgq);
	$chk_delete_qry="select moduleid from system.mainmenu where moduleid =$HidnId";
	$chk_delete_qry_rs=pg_query($conn,$chk_delete_qry);
		if(pg_num_rows($chk_delete_qry_rs))
		{
			$mes='Canot Delete ';
		}
		else
		{
			$mes=DeleteQry($conn,"system.modulemaster","where id=$HidnId");
			$activityflag=4;
			$activity_table_name='system.modulemaster';
			$activity_table_index1=getmaximumvalue('id',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($mes==true)
			
			//$mes="Deleted Successfully";
			print("<script>alert('Deleted successfully'); window.parent.location.href='addmodule.php';</script>");
			else
			$mes="Opeartion Failed!!!!!!";
			$HidnId=0;
		}
		$lockcom="COMMIT WORK";
			$lockcomexecute=pg_query($conn,$lockcom);
	}
		
	/*else if(isset($_POST['btnclear']))
	{
		$HidnId=0;
	}
	if($HidnId)	
	{
		$SQR=pg_query($conn,"select * from system.modulemaster where id=$HidnId");
		$SelRow=pg_fetch_object($SQR);
		$DesigDesc=$SelRow->designation;
		$DesigLevl=$SelRow->desig_level;
	}*/
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<!--<title>Add Module</title>-->
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<script type="text/javascript">
function check(actiontype)
{
  if(actiontype=='save' || actiontype=='edit')
   {
		if(document.frm.modulename.value=="")
		{
			alert('Please Enter The Module Name');
			document.frm.modulename.focus();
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
  //alert("hai"+deleteval);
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
<table height="153"  align="center" class="table_bor_1" cellpadding="3" cellspacing="0" border="0">
  <tr class="darker2">
<td height="25" colspan="3" align="center">
<b> MODULE MASTER</b></td>
</tr>
    <tr class="darker">
      <td height="28" class="fontclass" align="right">&nbsp;</td>
      <td colspan="2" align="left">&nbsp;</td>
    </tr>
    <tr class="darker">
      <td height="28" class="fontclass" align="right">Module Name </td>
      <td colspan="2" align="left"><input type="text" name="modulename" id="modulename" maxlength="100" onkeypress="return checkchar(event);" /></td>
    </tr>
    <tr class="darker">
      <td width="152" height="28" class="fontclass" align="right">File Name</td>
      <td width="240" colspan="2" align="left"><input name="txtuploadfile" type="file" id="txtuploadfile"/>
      &nbsp;</td>
    </tr>
    <tr class="darker">
      <td height="21" colspan="3">&nbsp;</td>
    </tr>
    <tr class="darker">
      <td height="23" colspan="3" align="right"><div id="editdel">
        <?php if($HidnId){ ?>
        <input name="btnedit" type="submit" id="btnedit" value="Edit" <?php if($editfunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onclick="return check('edit');"/>
        <input name="btndelete" type="submit" id="btndelete" value="Delete" <?php if($deletefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> />
        <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle"/>	  
        <?php } else {?>
        <input name="btnsave" type="submit" id="btnsave" value="Save"  onclick="return check('save');"  <?php if($savefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?>/>
        <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle"/>
        <?php }?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      </div><input type="hidden" name="hidnId" id="hidnId" <?php print("value=\"$HidnId\"");?>/><input type="hidden" id="deletehidden" value="<?php print($deletefunc);?>"></td>
    </tr>
</table>
  <br/>

<?php
		/////////// For Pagination
		$Qry="select * from system.modulemaster ";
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
		$Qry.=" order by id ";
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
    <th colspan="4" bgcolor="#0B70B3" align="left">
	<?php
		displayRptButtons($_SESSION['SOffset'],$TotalRows,$_SESSION['BalRows'],$_SESSION['STotRows'],"registration.php",$FColor,$Lmt,$_SESSION['maxrowdisplay']);
	?>	</th>
    </tr>
  <tr bgcolor="#0B70B3" class="tdth">
    <th class="tdth" align="center">Sl No</th>
    <th width="42%" align="center" class="tdth"><font class="tbtoplink">Name </font></th>
    <th width="19%" align="center" class="tdth"><font class="tbtoplink">File Name </font></th>
    <th width="26%" align="center" class="tdth">Delete</th>
</tr>
  
 <?php
	
	$SlNo=$_SESSION['SOffset']+1;
	while($rs=pg_fetch_object($SQR))
	{
		$did=$rs->id;
		$SelModule=$rs->modulename;
		$SelModulepath=$rs->modulefilepath;
		if($SelModulepath) $SelModulepath="../".$SelModulepath;
		$passstr="$did";
		
		if($BgColor=='#C0D5DA') $BgColor='#A6B9D0';
		else $BgColor='#C0D5DA';
 ?>
 
  <tr <?php print("bgcolor=\"$BgColor\"");?>>
    <td width="13%" class="tdtr" valign="middle"><div align="center"><?php print("$SlNo");?></div></td>
    <td class="tdtr" align="left" valign="middle"><?php print("$SelModule");?>&nbsp;</td>
	<td class="tdtr" align="left" valign="middle"><?php if($SelModulepath) print("<a href='$SelModulepath' target='_blank'><img src='../images/module/viewimg.jpg'></a>");?>&nbsp;</td>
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
