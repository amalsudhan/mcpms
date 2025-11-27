<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
	$CurUsName=$_SESSION['kelerpuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	$conn=dbconnect();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	////////////////////////////////////////////
	$roleid=$_SESSION['user_role'];
	$functid=3;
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
	
	
	
	
	
	//////////////////////////////////////
	if($CurUsId)
	$CurUrDist=getAfield($conn,"district","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_DistId']=$CurUrDist;
	if($CurUsId)
	$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;
	if($_SESSION['seat_id_sess'])
		$seatid=$_SESSION['seat_id_sess'];
	else
		$seatid=getAfield($conn,"seatid","security.seatassign","where userid=$CurUsId");
	if(isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$_SESSION['mybalrows'];
  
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
	$Lmt=100;//For Pagination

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

 	$DesigDesc=isset($_REQUEST['txtdesignation']) && $_REQUEST['txtdesignation'] ? $_REQUEST['txtdesignation'] : "";
	$Desiglevel=isset($_REQUEST['txtdesiglevel']) && $_REQUEST['txtdesiglevel'] ? $_REQUEST['txtdesiglevel'] : 0;
    $usrid=getCurUserId();
	
	// $encripted_menuidies=$_REQUEST['pstr'];
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_desig'];
	$_SESSION['pster_desig']=$encripted_menuidies;
	 $flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	 $savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
     $editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	 $deletefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);
	 //$editfunc=1;
	 //$deletefunc=1;
//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc; 
    if(isset($_POST['btnsave']))
     { 
	 $begtrans="BEGIN";
	$exctrans=pg_query($conn,$begtrans);
		unset($_SESSION['SOffset']);
		unset($_SESSION['BalRows']);
		unset($_SESSION['STotRows']);
		unset($_SESSION['Type_OrderBy']);
		unset($_SESSION['Type_preOrdBy']);
		unset($_SESSION['Type_Ord']);
		unset($_SESSION['Type_preOrd']);
	   
	   $QryExsit=ChekRowExist($conn,"desigid","security.designation","where trim(designation)=trim('$DesigDesc')");
	   if($QryExsit)
	   {
	    $mes="Already Exists...";
	   }
	   else
	   {
			$Next_Id=getNextIndex($conn,"desigid","security.designation");
			if($Next_Id)
			{
				$mes=InsertQry($conn,"security.designation","desigid,designation,desig_level","$Next_Id,'$DesigDesc',$Desiglevel");
				$activityflag=2;
				$activity_table_name='security.designation';
				$activity_table_index1=getmaximumvalue('desigid',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	  			if($mes==true && $activityqry==1)
				{
				pg_query($conn,"COMMIT");
				//$mes="Saved Successfully";
				print("<script>alert('Saved Successfully'); window.parent.location.href='designation.php';</script>");
				}
				else
				$mes="Opeartion Failed!!!!!!";
			}
			else $mes="There is an Error while Saving";
	  }
    }
	else if(isset($_POST['btnedit']) || isset($_POST['btndelete']))
	{
	$begtrans="BEGIN";
	$exctrans=pg_query($conn,$begtrans);
		unset($_SESSION['SOffset']);
		unset($_SESSION['BalRows']);
		unset($_SESSION['STotRows']);
		unset($_SESSION['Type_OrderBy']);
		unset($_SESSION['Type_preOrdBy']);
		unset($_SESSION['Type_Ord']);
		unset($_SESSION['Type_preOrd']);

		$HidnId=isset($_POST['hidnId']) && $_POST['hidnId'] ? $_POST['hidnId'] : 0;
		if(isset($_POST['btnedit'])) 
		{
			$mes=UpdateQry($conn,"security.designation","designation='$DesigDesc',desig_level=$Desiglevel","where desigid=$HidnId");
				$activityflag=3;
				$activity_table_name='security.designation';
				$activity_table_index1=getmaximumvalue('desigid',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	  			if($mes==true && $activityqry==1)
				{
				pg_query($conn,"COMMIT");
				//$mes="Updated Successfully";
				print("<script>alert('Updated Successfully'); window.parent.location.href='designation.php';</script>");
				}
			else
			$mes="Opeartion Failed!!!!!!";
			$HidnId=0;
		}
		else if(isset($_POST['btndelete'])) 
		{
			$mes=DeleteQry($conn,"security.designation","where desigid=$HidnId");
				$activityflag=4;
				$activity_table_name='security.designation';
				$activity_table_index1=getmaximumvalue('desigid',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	  			if($mes==true && $activityqry==1)
				{
				pg_query($conn,"COMMIT");
				//$mes="Deleted Successfully";
				print("<script>alert('Deleted Successfully'); window.parent.location.href='designation.php';</script>");
				}
			else
			$mes="Opeartion Failed!!!!!!";
			if($mes==true)
			{
				$DesigDesc="";
			}
			$HidnId=0;
		}
		else $mes="";
	}
	else if(isset($_POST['btnclear']))
	{
		$DesigDesc="";
		
		$HidnId=0;
	}
	if($HidnId)	
	{
		$SQR=pg_query($conn,"select * from security.designation where desigid=$HidnId");
		$SelRow=pg_fetch_object($SQR);
		$DesigDesc=$SelRow->designation;
	}
	//$permission=checkpermnseatwithfunction($seatid,43);//functionid
	//print "permission====".$permission;

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title><?php echo $_SESSION['projname']; ?></title>
<script type="text/javascript" src="estparaAjax.js"></script>
<script type="text/javascript" src="../js/snccjsfns.js"></script>
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<script type="text/javascript">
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
function stringchknum(vlue,idv)
{
	
	if (isNaN(vlue))
	{
		alert("Please Enter A Valid Level")
		document.getElementById(idv).value="";
		return false;
		
	}
	else
	{
		
		return true;
	}
}
</script>
</head>
<body  topmargin="0" leftmargin="0" rightmargin="0">
<form method="post" name="frm">
<?php
	MasterPageHeader("../");
//if($permission==1)
//{

?>
<br/><br/><br/><br/><br/>
<?php
if($flagfunc)
{
?>
<table height="143"  align="center" class="table_bor_1" cellpadding="3" cellspacing="0" border="0">
  <tr class="darker2">
<td height="25" colspan="2" align="center">
<b>DESIGNATION</b></td>
</tr>
    <tr class="darker">
      <td height="28" class="fontclass" align="right">&nbsp;</td>
      <td width="212" align="left">&nbsp;</td>
    </tr>
    <tr class="darker">
      <td width="185" height="28" class="fontclass" align="right">Designation Name </td>
      <td align="left">
      <input type="text" name="txtdesignation" id="txtdesignation" maxlength="100" onKeyPress="return checkchar(event);"></td>
    </tr>
    <tr class="darker">
      <td height="21" class="fontclass" align="right">Level</td>
      <td height="21"><input type="text" name="txtdesiglevel" id="txtdesiglevel" maxlength="3" onblur="return stringchknum(this.value,this.id);" onkeypress="return numeric(event);" /></td>
    </tr>
    <tr class="darker">
      <td height="23" colspan="2" align="right"><div id="editdel">
        <?php if($HidnId){ ?>
        <input name="btnedit" type="submit" id="btnedit" value="Edit" class="btnstyle" onclick="return check('edit');"/>
        <input name="btndelete" type="submit" id="btndelete" value="Delete" class="btnstyle" onclick="return confirm('Are you sure to want delete!!!!');"/>
        <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle"/>	  
        <?php } else {?>
        <input name="btnsave" type="submit" id="btnsave" value="Save" <?php if($savefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onclick="return check('save');"/>
        <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle"/>
        <?php }?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      </div><input type="hidden" name="hidnId" id="hidnId" <?php print("value=\"$HidnId\"");?>/><input type="hidden" id="edithidden" value="<?php print($editfunc);?>"><input type="hidden" id="deletehidden" value="<?php print($deletefunc);?>"></td>
    </tr>
</table>
  <br/>

<?php
		/////////// For Pagination
		$Qry="select * from security.designation ";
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
		$Qry.=" order by desig_level ";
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
  
<table width="40%" border="0" align="center" cellpadding="0" cellspacing="2" style="border-color:#299FA9">
      <tr>
    <th colspan="5" bgcolor="#0B70B3" align="left">
	<?php
		displayRptButtons($_SESSION['SOffset'],$TotalRows,$_SESSION['BalRows'],$_SESSION['STotRows'],"designation.php",$FColor,$Lmt);
	?>	</th>
    </tr>
  <tr bgcolor="#0B70B3" class="tdth">
    <th class="tdth" align="center">Sl No</th>
    <th width="54%" align="center" class="tdth"><a <?php print("href=\"designation.php?SortBy=designation&ord=asc\"");?>><font class="tbtoplink">Name </font></a></th>
    <th width="27%" align="center" class="tdth"><a <?php print("href=\"designation.php?SortBy=designation&ord=asc\"");?>></a>Level</th>
    <th width="8%" align="center" class="tdth">Edit</th>
</tr>
  
 <?php
	
	$SlNo=$_SESSION['SOffset']+1;
	while($rs=pg_fetch_object($SQR))
	{
		$dDesigid=$rs->desigid;
		$dDes=$rs->designation;
		$dDeslevel=$rs->desig_level;
		$passstr="$dDesigid,designation";
		
		if($BgColor=='#C0D5DA') $BgColor='#A6B9D0';
		else $BgColor='#C0D5DA';
 ?>
 
  <tr <?php print("bgcolor=\"$BgColor\"");?>>
    <td width="11%" class="tdtr" valign="middle"><div align="center"><?php print("$SlNo");?></div></td>
    <td class="tdtr" align="left" valign="middle"><?php print("$dDes");?></td>
    <td class="tdtr" align="left" valign="middle"><?php print("$dDeslevel");?></td>
    <td valign="middle" class="tdtr" align="center"><img src="../images/bedit.png" <?php print(" onclick=\"LoadValues('$passstr')\"");?>/></td>
  </tr>
  <?php 
	  $SlNo++;
  }
  ?>
</table>
<?php }
//} else $mes="Access Denied...";?>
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
 msgalert($mes);
  DesignBy("../");
?>
</body>
</html>
