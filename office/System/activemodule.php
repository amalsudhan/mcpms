<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("headermaster.php");
	//echo 'hidnId-->>'.$_POST['totrows'];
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
	$Lmt=rowlimit();

   // $usrid=getCurUserId();
	$conn=dbconnect();
	$HidnId=isset($_POST['hidnId']) && $_POST['hidnId'] ? $_POST['hidnId'] : 0;
	///////////////////////////////////////
	$roleid=$_SESSION['user_role'];
	$functid=10;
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
	
	////////////////////////////////////////////
	$CurUsId=getCurUserId();
	//$encripted_menuidies=$_REQUEST['pstr'];
	//$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	
	//$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
	
   // $editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	
	//$deletefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);
	
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_mod_master'];
	$_SESSION['pster_mod_master']=$encripted_menuidies;
	$flagfunc=1;$savefunc=1;$editfunc=1;$deletefunc=1;
	
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	//echo $CurUsId;
	$roleid=$_SESSION['user_role']; 
	//if(isset($_REQUEST['pstr']))
	//$encripted_menuidies=$_REQUEST['pstr'];
	//else
	//$encripted_menuidies=$_SESSION['pster_actmod'];
	//$_SESSION['pster_actmod']=$encripted_menuidies;
	//$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	//$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	//$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	//$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	
    if(isset($_POST['btnsave']))
     { 
	  $bgq="begin work";
      pg_query($conn,$bgq);
	   $QryExsit1=ChekRowExist($conn,"activeid","system.activemodules","where activeflag=1");
	   if($QryExsit1)
	   {
			$mes=DeleteQry($conn,"system.activemodules","where activeflag=1");
			
			if($mes==true)
			//$mes="Deleted Successfully";
			print("<script>alert('Saved successfully !!!'); window.parent.location.href='activemodule.php';</script>");
			else
			$mes="Opeartion Failed!!!!!!";
			
			
	   }
	    for($i=0;$i<=$TotCnt;$i++)
		{
			
			$ModuleHre=isset($_POST['chkname'.$i]) && $_POST['chkname'.$i] ? $_POST['chkname'.$i] : "";
			$ModuleOrder=isset($_POST['chkname'.$i]) && $_POST['chkname'.$i] ? $_POST['chkname'.$i] : "";
			if($ModuleHre)
			{
			//echo 'ModuleOrder--->'.
			$ModuleOrder=isset($_POST['priority_txt'.$i]) && $_POST['priority_txt'.$i] ? $_POST['priority_txt'.$i] : "";
				if($ModuleOrder)
				{
			
				  $QryExsit=ChekRowExist($conn,"activeid","system.activemodules","where moduleid=$ModuleHre and activeflag=1");
				  
				  if($QryExsit)
				   { 
						continue;
						//$mes="Saved Successfully";
						print("<script>alert('Saved successfully !!!'); window.parent.location.href='activemodule.php';</script>");
				   }
				   else
				   {
						$Next_Id=getNextIndex($conn,"activeid","system.activemodules");
						//echo '<br>Next_Id---->'.$Next_Id;
						if($Next_Id)
						{
						   $field="activeid,moduleid,activeflag";
						   $Val="$Next_Id,$ModuleHre,1";
						   $mes=InsertQry($conn,"system.activemodules",$field,$Val);
		
						   if($mes==true)
							//$mes="Saved Successfully";
							print("<script>alert('Saved successfully !!!'); window.parent.location.href='activemodule.php';</script>");
							else
							$mes="Opeartion Failed!!!!!!";
						   //echo 'mid---->'.$mid=getAfield($conn,"module_order","system.modulemaster","where id=$ModuleHre");
						   $mes=UpdateQry($conn,"system.modulemaster","module_order=$ModuleOrder","where id=$ModuleHre");
						  
						      if($mes==true)
							  
							//$mes="Updated Successfully";
							print("<script>alert('Updated successfully !!!'); window.parent.location.href='activemodule.php';</script>");
							else
							$mes="Opeartion Failed!!!!!!";
						   			   
						}
						else $mes="There is an Error while Saving";
				  }
				}
				else $mes="There is an Error while Saving Select priority";
		   }
       }
	    $activityflag=3;
			$activity_table_name='system.activemodules';
			$activity_table_index1=getmaximumvalue('activeid',$activity_table_name,'');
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
function check_values()
{
var totat_num=document.frm.totrows.value;
//var chk=document.getElementById('chkname'+val).checked;
	for(i=1;i<totat_num;i++)
	{
	//alert(''+i);
    var chk=document.getElementById('chkname'+i).checked;
		//alert(''+chk);
		if(chk==true)
		{
		var order_val=document.getElementById('priority_txt'+i).value;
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
//alert('c_p_value='+val);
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
<table height="153"  align="center" class="table_bor_1" cellpadding="3" cellspacing="0" border="0">
  <tr class="darker2">
<td height="25" colspan="5" align="center">
<b> ACTIVE MODULE </b></td>
</tr>
    <tr class="darker">
      <td class="fontclass" align="right">&nbsp;</td>
      <td height="28" colspan="2" align="right" class="fontclass">&nbsp;</td>
      <td width="43" align="left">&nbsp;</td>
      <td align="left">&nbsp;</td>
    </tr>
    <tr class="darker">
      <td class="fontclass" align="right">&nbsp;</td>
      <td width="177" height="28" align="right" class="fontclass"><b>Module Name</b> </td>
      <td width="88" align="center" class="fontclass">&nbsp;</td>
      <th align="center">Active</th>
      <td align="left"><strong>Priority&nbsp;</strong></td>
    </tr>
	<?php
	$SelQry="select modulename,module_order,id from system.modulemaster order by id";
	$ExcSelQry=pg_query($conn,$SelQry);
	$NumRows=pg_num_rows($ExcSelQry);
	$i=1;
	if($NumRows>0)
	{
		  while($rowsrslt=pg_fetch_object($ExcSelQry))
		  {
			$SelModuleName=$rowsrslt->modulename;
			$SelId=$rowsrslt->id;
			$mid=$rowsrslt->module_order;
			$RowEx=ChekRowExist($conn,"activeid","system.activemodules","where moduleid=$SelId and activeflag=1");
			/*if($RowEx)
			$mid=$rowsrslt->module_order;
			else
			$mid="";*/
		?>
	<tr class="darker">
	  <td width="33" class="fontclass" align="right">&nbsp;</td>
	  <td height="28" align="right" class="fontclass"><?php if($SelModuleName) print($SelModuleName);?></td>
	  <td height="28" align="left" class="fontclass">&nbsp;</td>
	  <?php
	   print("<td height=\"28\" class=\"fontclass\" align=\"left\"><input type=\"checkbox\"  name=\"chkname$i\" id=\"chkname$i\" onClick=\"return remove_menu($i)\" value=\"$SelId\""); if($RowEx) print("checked=\"checked\" "); print("/>");?></td>
		  <td width="161" align="left"><?php //$mid=getAfield($conn,"module_order","system.modulemaster","where id=$SelId");<?php if(!$RowEx) {?readonly=""<?php }?>
		  <input type="text" name="priority_txt<?php echo $i; ?>" id="priority_txt<?php echo $i; ?>" maxlength="3" size="3" onKeyPress="return numeric(event)" value="<?php echo $mid;?>"  /></td>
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
        <input name="btnedit" type="submit" id="btnedit" value="Edit" <?php if($seditfunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onclick="return check('edit');"/>
        <input name="btndelete" type="submit" id="btndelete" value="Delete" <?php if($deletefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> />
        <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle"/>	  
        <?php } else {?>
        <input name="btnsave" type="submit" id="btnsave" value="Edit" <?php if($editfunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onclick="return check_values();"/>
        <input name="btnclear" type="submit" id="btnclear" value="Clear" class="btnstyle"/>
        <?php }?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      </div><input type="hidden" name="hidnId" id="hidnId" <?php print("value=\"$HidnId\"");?>/></td>
    </tr>
</table>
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
