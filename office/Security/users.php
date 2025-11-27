<?php
	if(!isset($_SESSION)) session_start();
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
	
	$curnt_date=date('d/m/Y');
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
	$encripted_menuidies=$_SESSION['pster_user'];
	$_SESSION['pster_user']=$encripted_menuidies;
	// $flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$savefunc=0;//check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	//$updatefunc=0;//check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	//$delfunc=0;//check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	//$approvfunc=0;//check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//  $editfunc=0;//check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	////////////////////////////////
	
	$roleid=$_SESSION['user_role'];
	$functid=4;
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
	
	
	
	////////////////////////////////

/*    include("../nccfns.php");
	include("prmsfns.php");
*/
	
	
//print "view=============".$permission;
	$txtempname=(isset($_REQUEST['txtempname']))? pg_escape_string(trim($_REQUEST['txtempname'] )): "";
	
	$RType=isset($_REQUEST['rardiotype']) && $_REQUEST['rardiotype'] ? $_REQUEST['rardiotype'] : 0;
	
	$cborole=isset($_POST['cborole']) && $_POST['cborole'] ? $_POST['cborole'] : 0;
	$cbooffice=isset($_POST['cbooffice']) && $_POST['cbooffice'] ? $_POST['cbooffice'] : 0;
	$txtloginname=isset($_POST['txtloginname']) && $_POST['txtloginname'] ?  pg_escape_string(trim($_POST['txtloginname'] )): "";
	$txtpassword=isset($_POST['txtpassword']) && $_POST['txtpassword'] ?  pg_escape_string(trim($_POST['txtpassword'] )): 0;
	$txtretypepwd=isset($_POST['txtretypepwd']) && $_POST['txtretypepwd'] ?  pg_escape_string(trim($_POST['txtretypepwd'])) : 0;
	$cbodesignation=isset($_POST['cbodesignation']) && $_POST['cbodesignation'] ? $_POST['cbodesignation'] : 0;
	//$txtage=isset($_POST['txtage']) && $_POST['txtage'] ? $_POST['txtage'] : 0;
	$userstatus=isset($_REQUEST['chkactive']) && $_REQUEST['chkactive'] ? $_REQUEST['chkactive'] : 0;
	$cboprivelege=isset($_POST['cboprivelege']) && $_POST['cboprivelege'] ? $_POST['cboprivelege'] : 0;
	//$cbodept=isset($_POST['cboDept']) && $_POST['cboDept'] ? $_POST['cboDept'] : 0;
	//$cbosect=isset($_POST['cboSection']) && $_POST['cboSection'] ? $_POST['cboSection'] : 0;
	//$cboseat=isset($_POST['cboSeat']) && $_POST['cboSeat'] ? $_POST['cboSeat'] : 0;
	//$cbodept1=isset($_POST['cboDept1']) && $_POST['cboDept1'] ? $_POST['cboDept1'] : 0;
	//$cbosect1=isset($_POST['cboSection1']) && $_POST['cboSection1'] ? $_POST['cboSection1'] : 0;
	//$cboseat1=isset($_POST['cboSeat1']) && $_POST['cboSeat1'] ? $_POST['cboSeat1'] : 0;
//------------------------------------------------------------------------------------------------------------------------------
	/*$grphead=isset($_REQUEST['CboHead']) && $_REQUEST['CboHead'] ? $_REQUEST['CboHead'] : 0;
	$unitoff=isset($_REQUEST['CboUnit']) && $_REQUEST['CboUnit'] ? $_REQUEST['CboUnit'] : 0;
	$school=isset($_REQUEST['CboSchl']) && $_REQUEST['CboSchl'] ? $_REQUEST['CboSchl'] : 0;
	$txtphone=isset($_REQUEST['txtphone']) && $_REQUEST['txtphone'] ? $_REQUEST['txtphone'] : '';
	$txtmail=isset($_REQUEST['txtmail']) && $_REQUEST['txtmail'] ? $_REQUEST['txtmail'] : '';*/
	//$anoid=isset($_REQUEST['CboAno']) && $_REQUEST['CboAno'] ? $_REQUEST['CboAno'] : 0;
	//$Anoname=getAfield($conn,"anoname","cadets.anosdetails","where  anoid=$anoid");

	if($CurUrOfftype==2){ $grphead=$CurUrOffi;	}
	if($CurUrOfftype==3){ $unitoff=$CurUrOffi; }

//-------------------------------------------------------------------------------------------------------------------------------	
	//$cboseat=(isset($_REQUEST['cboSeat']))? $_REQUEST['cboSeat'] : 0;
		
	if($txtpassword!=$txtretypepwd && $txtpassword)
	{
		$flag=1;
	}
	else if($txtpassword==$txtretypepwd)
	{
		$orgpasswd=md5($txtpassword);//(sha1(crc32(md5(base64_decode))))
	}
	$CurUId=getCurUserId();
	if($CurUId)
	$CurUserPwd=getAfield($conn,"pasword","security.userdetails","where userid=$CurUId");
	
	//$encripted_menuidies=$_REQUEST['pstr'];
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
    $savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);
 	$editfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);
	 //$savefunc=1;
	//$editfunc=1;
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	if(isset($_REQUEST['btnSave']))
	{//echo "in if $txtpassword re======== $txtretypepwd";
	$begtrans="BEGIN";
	$exctrans=pg_query($conn,$begtrans);
	  if($txtpassword==$txtretypepwd)
		 {
		 	
		    $chekqry=ChekRowExist($conn,"loginname","security.userdetails","where loginname='$txtloginname'");
			if($chekqry)
			   $mes="The Login Name Already Exists";
			else
			{
				$NextUsrId=getNextIndex($conn,"userid","security.userdetails");
				$mes=InsertQry($conn,"security.userdetails","userid,employeename,userprivilage,loginname,pasword,designation,userstatus,offid,usrtype","$NextUsrId,'$txtempname',$cborole,'$txtloginname','$orgpasswd','$cbodesignation',$userstatus,$cbooffice,0");
		  		$activityflag=2;
				$activity_table_name='security.userdetails';
				$activity_table_index1=getmaximumvalue('userid',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				if($mes==true && $activityqry==1)
				{
				pg_query($conn,"COMMIT");
				//$mes="Saved Successfully";
				print("<script>alert('Saved Successfully'); window.parent.location.href='users.php';</script>");
				}
				else
				$mes="Opeartion Failed!!!!!!";
		   }
	   }
 }
 else if(isset($_POST['btnedit1']) || isset($_POST['btndelete']))
	{//echo "haii";
	$begtrans="BEGIN";
	$exctrans=pg_query($conn,$begtrans);
	$UserId=isset($_POST['hidUId']) && $_POST['hidUId'] ? $_POST['hidUId'] : 0;
		
		if(isset($_POST['btnedit1'])) 
		{
		   
			$mes=UpdateQry($conn,"security.userdetails","employeename='$txtempname',userprivilage=$cborole,designation='$cbodesignation',userstatus=$userstatus","where userid=$UserId");
			$activityflag=3;
			$activity_table_name='system.moduleassign';
			$activity_table_index1=getmaximumvalue('assignid',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($mes==true && $activityqry==1)
			{
			pg_query($conn,"COMMIT");
			//$mes="Updated Successfully";
			print("<script>alert('Updated Successfully'); window.parent.location.href='users.php';</script>");
			}
			else
			$mes="Opeartion Failed!!!!!!";
		}
		else if(isset($_POST['btndelete'])) 
		{
			
			$mes=UpdateQry($conn,"security.userdetails","userstatus=0","where userid=$UserId");
			//$mes=DeleteQry($conn,"security.userdetails","where userid=$UserId");
			$activityflag=4;
			$activity_table_name='system.moduleassign';
			$activity_table_index1=getmaximumvalue('assignid',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($mes==true && $activityqry==1)
			{
			pg_query($conn,"COMMIT");
			//$mes="Deleted Successfully";
			print("<script>alert('Deleted Successfully'); window.parent.location.href='users.php';</script>");
			}
			else
			$mes="Opeartion Failed!!!!!!";
			if($mes==true )
			{
				$txtempname="";
				$txtempcode=0;
				$txtempaddress="";
				$cborole=0;
				$cbodesignation=0;
				//$ageofemployee=0;
				
				$UserId=0;
			}
			else $mes="This Operation  Failed";
		}
	}	
	else if(isset($_POST['btncancel']) || isset($_POST['btnclear']))
	{
				$txtloginname="";
				$txtempname="";
				$txtempcode="";
				$txtempaddress="";
				$cborole=0;
				$cbodesignation=0;
				
				
				$UserId=0;
	}
	
	if($UserId)	
	{
		$disa=" disabled=\"disabled\" ";
		$SQR=pg_query($conn,"select * from security.userdetails where userid=$UserId");
		$SelRow=pg_fetch_object($SQR);
		$empname=$SelRow->employeename;
		$empcode=$SelRow->employeecode;
		$empaddress=$SelRow->employeeaddress;
		$desig=$SelRow->designation;
		$address=$SelRow->employeeaddress;
		$loginname=$SelRow->loginname;
		//$age=$SelRow->ageofemployee;
		//,,,district,,pasword,,,
	}	
	else $disa="";
		/*$Privlegeid=getAfield($conn,"privilegeid","security.seatassign","where deptid=$cbodept and secid=$cbosect and officeid=$cbooffice and desigid=$cbodesignation");
		if($Privlegeid)
		 $PrvlgeName=getAfield($conn,"usertype","security.userprevilege","where usertypeid=$Privlegeid");*/
		 
function load_check_seat_avilability($seatid,$count)
{
	include_once('../dbconns.php');
	$conn=dbconnect();
	$i=0;
	$i=0;
	$flg=NULL;
	for($z=0;$z<$count;$z++)
	{
		$qry_addtn_seat="select userstatus from security.userdetails where seatid=$seatid[$z]";
		$res_addtn_seat=pg_query($qry_addtn_seat);
		if(pg_num_rows($res_addtn_seat))
		{
			if($row = pg_fetch_array($res_addtn_seat))
			{
				$status=$row['userstatus'];
				if($status==1)
				{
					$flg[$i][0]=1;
				}
				else
				{
					$flg[$i][0]=0;	
				}
				$flg[$i][1]=$seatid[$z];
				$i++;
			}
		}
		else
		{
			$flg[$i][0]='';
			$flg[$i][1]='';
		}
	}
	return $flg;
}		 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html >
<head>
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<title><?php echo $_SESSION['projname']; ?></title>
<script type="text/javascript" src="../js/snccjsfns.js"></script>
<script src="AdmAjax.js"></script>
<script src="usersAjax.js"></script>
<style type="text/css"> 
@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
</style>
<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
<script language="javascript">
function checkvalidation()
{
	
	 if(document.frm.txtempname.value=="")
	{
		alert("Please Enter Employee name")
		document.frm.txtempname.focus()
		return false
	}else if(document.frm.cbodesignation.value==0)
	{
		alert("Please Select Designation ")
		document.frm.cbodesignation.focus()
		return false
	}	
	else if(document.frm.cbooffice.value==0)
	{
		alert("Please Select Office ")
		document.frm.cbooffice.focus()
		return false
	}
	else if(document.frm.cborole.value==0)
	{
		alert("Please Select  Role ")
		document.frm.cborole.focus()
		return false
	}
	
	else if(!document.frm.txtloginname.value.trim())
	{
		alert("Please Enter  Loginname ")
		document.frm.txtloginname.focus()
		return false
	}
	else if(!document.frm.txtpassword.value.trim())
	{
		alert("Please Enter Password ")
		document.frm.txtpassword.focus()
		return false
	}
	else if(document.frm.txtpassword.value.length < 6)
	{
		alert("The password must be atleast 6 character in length!!");
		document.frm.txtpassword.value="";
		document.frm.txtretypepwd.value="";
		document.frm.txtpassword.focus();
		return false
	}
	else if(document.frm.txtretypepwd.value=="")
	{
		alert("Please Enter RePassword ");
		document.frm.txtretypepwd.focus();
		return false
	}
	else if(document.frm.txtpassword.value!=document.frm.txtretypepwd.value)
	{
		alert('The passwords does not match. Please Enter Correctly');
		document.frm.txtretypepwd.focus();
		return false;
	}
	
		else return true;
}

function checkvalidation1()
{
	
	 if(document.frm.txtempname.value=="")
	{
		alert("Please Enter Employee name")
		document.frm.txtempname.focus()
		return false
	}else if(document.frm.cbodesignation.value==0)
	{
		alert("Please Select Designation ")
		document.frm.cbodesignation.focus()
		return false
	}	
	else if(document.frm.cbooffice.value==0)
	{
		alert("Please Select Office ")
		document.frm.cbooffice.focus()
		return false
	}
	else if(document.frm.cborole.value==0)
	{
		alert("Please Select  Role ")
		document.frm.cborole.focus()
		return false
	}
	
	else if(!document.frm.txtloginname.value.trim())
	{
		alert("Please Enter  Loginname ")
		document.frm.txtloginname.focus()
		return false
	}
	/*else if(!document.frm.txtpassword.value.trim())
	{
		alert("Please Enter Password ")
		document.frm.txtpassword.focus()
		return false
	}
	else if(document.frm.txtpassword.value.length < 6)
	{
		alert("The password must be atleast 6 character in length!!");
		document.frm.txtpassword.value="";
		document.frm.txtretypepwd.value="";
		document.frm.txtpassword.focus();
		return false
	}
	else if(document.frm.txtretypepwd.value=="")
	{
		alert("Please Enter RePassword ");
		document.frm.txtretypepwd.focus();
		return false
	}
	else if(document.frm.txtpassword.value!=document.frm.txtretypepwd.value)
	{
		alert('The passwords does not match. Please Enter Correctly');
		document.frm.txtretypepwd.focus();
		return false;
	}*/
	
		else return true;
}

function CheckPassWordsAndChange(curUserId,curUserPwd)
{
	var CurPwdEtered=document.getElementById("txtCurPwd").value;
	var newPwd=document.getElementById("txtNewPwd").value;
	var ReNewPwd=document.getElementById("txtReNewPwd").value;
	
	if(!CurPwdEtered)
	{
		alert("Please Enter Current Password");
		document.getElementById("txtCurPwd").focus();
		return false;
	}
	else if(!newPwd)
	{
		alert("Please Enter New Password");
		document.getElementById("txtNewPwd").focus();
		return false;
	}
	else if(!ReNewPwd)
	{
		alert("Please Re Enter Password");
		document.getElementById("txtReNewPwd").focus();
		return false;
	}
	else if(newPwd!=ReNewPwd)
	{
		alert("Two Passwords doesn't match");
		document.getElementById("txtNewPwd").value="";
		document.getElementById("txtReNewPwd").value="";
		document.getElementById("txtNewPwd").focus();
		return false();
	}
	else if(curUserId) 
	{
		var PassStr=curUserId+","+curUserPwd+","+CurPwdEtered+","+newPwd;
		CallFn(PassStr);
	}
	else return false();
}
function btnclear()
{
		window.parent.location.href='users.php';
		/*document.getElementById('txtempname').value="";
		document.getElementById('cbooffice').value=0;
		document.getElementById('cborole').value=0;
		document.getElementById('txtloginname').value="";
		document.getElementById('cbodesignation').value=0;
		document.getElementById('ShowChangePwdCtrls').style.display='none';
		document.getElementById('chkactive').value=0;
		document.getElementById('hidUId').value=0;
		document.getElementById('chkactive').checked=false;
		return false;*/
}
function check_seat_avilability(dis)
{
	var c=document.frm.addtn_seat_name.options.length;
	var s=new Array();
	var k=0;
	var i;
	for(i=0;i<c;i++)
	{
		if(document.frm.addtn_seat_name.options[i].selected==true)
		{
			var id=document.frm.addtn_seat_name.options[i].value;
			s[k]=id;
			k++;
		}
		//alert(s[k]);
	}
	if(s!=0)
	{
		agent.call('','load_check_seat_avilability','callback_check_seat_avilability',s,k);
	}
}
function callback_check_seat_avilability(array)
{
	var len=array.length;
	for(var m=0;m<len;m++)
	{
		if(array[m][0]==1)
		{
			//alert(array[m][1]);
			alert("The seat is assigned to another user. Please de-activate that user");
			var c=document.frm.addtn_seat_name.options.length;
			for(i=0;i<c;i++)
			{
				if(document.frm.addtn_seat_name.options[i].value==array[m][1])
					document.frm.addtn_seat_name.options[i].selected=false;
			}
			
			
		}
	}
}

</script>
</head>

<body>
<form id="frm" name="frm" method="post" action="">
<?php
MasterPageHeader("../");?>
<?php //PlaceBackIcon("secuindex.php","../"); ?>
<br/><br/><br/><br/><br/>
<?php
if($flagfunc)
{
?>
<table  width="80%" class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
  
  <tr class="headerrow">
    <td colspan="6" align="center"><b>USER MANAGEMENT</b></td>
  </tr>
 
  <tr>
    <td width="1%" class="font_style">&nbsp;</td>
    <td width="20%" nowrap="nowrap" class="font_style">Employee Name &nbsp;<span class="mandatry"><font  color="#FF0000">*&nbsp;</font></span></td>
    <td width="27%"  ><input type="text" tabindex="2" name="txtempname"  id="txtempname" class="textboxsmall" <?php print(" value='$txtempname'");?> maxlength="50"/></td>
    <td class="font_style" nowrap="nowrap">Designation &nbsp;<span class="mandatry"><font  color="#FF0000">*&nbsp;</font></span></td>
    <td width="27%"  ><label></label>    <select tabindex="7" name="cbodesignation" id="cbodesignation" class="combo_small" >
      <!--onchange="submit(this.form);"-->
      <option value="0">Select Designation</option>
      <?php
	  	     LoadCombo($conn,"security.designation" ,"desigid" ,"designation",$cbodesignation,"","order by desigid");
			 
	 ?>
    </select></td>
    <td width="1%">&nbsp;</td>
  </tr>
    
  <tr>
    <td class="font_style">&nbsp;</td>
    <td class="font_style" nowrap="nowrap">Office Name  &nbsp;<span class="mandatry"><font  color="#FF0000">*&nbsp;</font></span></td>
    <td><select tabindex="6" name="cbooffice" id="cbooffice" class="combo_small">
	<option value="0">Select Office</option>
	<?php
	 /// LoadCombo($conn,"security.officedetails" ,"officeid" ,"officename",$cbooffice,"order by officeid");
		   //LoadOfficeCombo($conn,$cbooffice,"");
LoadCombo($conn,"security.officetype" ,"catid" ,"category",$OffTypeId,"","order by category");
	?>

    </select></td>
    <td width="26%"  class="font_style" nowrap="nowrap">Role &nbsp;<span class="mandatry"><font  color="#FF0000">*&nbsp;</font></span></td>
    <td width="27%" ><select tabindex="8" name="cborole" id="cborole" class="combo_small" >
      <option value="0">Select Role</option>
      <?php
	     LoadCombo($conn,"security.userprevilege" ,"usertypeid" ,"usertype",$cborole,'',"order by usertypeid");
	?>
    </select></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="font_style">&nbsp;</td>
	<td class="font_style" nowrap="nowrap">Login Name  &nbsp;<span class="mandatry"><font  color="#FF0000">*&nbsp;</font></span></td>
    <td><input type="text" tabindex="9" name="txtloginname" id="txtloginname" class="textboxsmall" <?php print(" value='$txtloginname'");?> maxlength="25"/></td>
    <td nowrap="nowrap"  class="font_style">Active  &nbsp;<span class="mandatry"><font  color="#FF0000">*&nbsp;</font></span></td>
    <td><span class="font_style">
      <input type="checkbox" tabindex="12" name="chkactive" id="chkactive" value=1 <?php if($userstatus==1) print(" checked=\"checked\"");?>/>
    </span></td>
	<td>&nbsp;</td>
  </tr>
  <tr>
    <td class="font_style">&nbsp;</td>
    <td class="font_style" nowrap="nowrap"><div id="lblhidepasswrd">Password &nbsp;<span class="mandatry"><font  color="#FF0000">*&nbsp;</font></span></div></td>
    <td><label></label>    <div id="txtpasshide"><input type="password" tabindex="10" name="txtpassword" id="txtpassword" class="textboxsmall" / maxlength="20"></div></td>
    <td nowrap="nowrap"  class="font_style"><div id="lblhiderepasswrd">Re-Type Password &nbsp;<span class="mandatry"><font  color="#FF0000">*</font></span></div></td>
    <td> <div id="txtrepasshide"><input type="password" tabindex="11" name="txtretypepwd" id="txtretypepwd" class="textboxsmall" maxlength="20" /></div></td>
    <td>&nbsp;</td>
  </tr>
  
  <tr>
	<td></td>
    <td></td>
    <td colspan="3">&nbsp;</td>
	<td>&nbsp;</td>
  </tr>
  <tr align="center">
    <td colspan="6" align="center">
  <div id="ShowChangePwdCtrls" style="display:none" align="center"> <!-- -->
		<table width="84%" align="center" border="0" class="table_bor_1">
			<tr>
			  <td width="4%" nowrap="nowrap" class="font_style" >&nbsp;</td>
			  <td width="16%" nowrap="nowrap" class="font_style" >&nbsp;</td>
			  <td width="26%" >&nbsp;</td>
			  <td width="25%" class="font_style" nowrap="nowrap">&nbsp;</td>
			  <td width="25%">&nbsp;</td>
			  <td width="4%">&nbsp;</td>
		    </tr>
			<tr>
			  <td class="font_style" nowrap="nowrap" >&nbsp;</td>
				<td class="font_style" nowrap="nowrap" >Current User </td>
			    <td ><input name="txtUser" type="text" id="txtUser" style="width:150px" value="<?php if($_SESSION['kelerpuser']) echo $_SESSION['kelerpuser']; ?>" readonly="yes"></td>
			    <td width="25%" class="font_style" nowrap="nowrap">Current Password </td>

		        <td width="25%"><input name="txtCurPwd" type="password" id="txtCurPwd" style="width:150px" /></td>
	          <td width="5%">&nbsp;</td>
			</tr>
			<tr>
			  <td class="font_style" nowrap="nowrap">&nbsp;</td>
			  <td class="font_style" nowrap="nowrap">New Password </td>
		      <td><input name="txtNewPwd" type="password" id="txtNewPwd" style="width:150px" /></td>
		      <td class="font_style" nowrap="nowrap">Re Enter New Password </td>
		      <td><input name="txtReNewPwd" type="password" id="txtReNewPwd" style="width:150px" /></td>
		      <td>&nbsp;</td>
			</tr>
			<tr>
			  <td>&nbsp;</td>
			  <td>&nbsp;</td>
		      <td>&nbsp;</td>
		      <td>&nbsp;</td>
	          <td align="left"><input name="btnChange" type="button" id="btnChange" value="Change" <?php print("onclick=\"return CheckPassWordsAndChange('$CurUId','$CurUserPwd');\""); ?> class="btnstyle"/>
	            <input name="btnedit" type="button" id="btnedit" value="Close" onclick="document.getElementById('ShowChangePwdCtrls').style.display = 'none';" class="btnstyle"/></td>
	          <td>&nbsp;</td>
			</tr>
			<tr>
			  <td colspan="6">&nbsp;</td>
		    </tr>
		</table>
  </div>	</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td colspan="3" align="center" >
	<div id="editdel">
	  <?php if($UserId){ ?>
		   <input tabindex="13" name="btnedit" type="submit" id="btnedit" value="Update" class="btnstyle"  onClick="return checkvalidation1();"/>
		  <!--<input name="btndelete" type="submit" id="btndelete" value="Delete" class="btnstyle"/>-->
		  <input tabindex="14" name="btncancel" type="submit" id="btncancel" value="Clear" class="btnstyle" onclick="return btnclear();"/>	  
	  <?php } else { ?>
	<input type="submit" tabindex="13" name="btnSave" value="Save" <?php if($savefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?>  onClick="return checkvalidation();"/>
    <input type="submit" tabindex="14" name="btncancel" value="Clear" class="btnstyle"  onclick="return btnclear();"/>
    <!--<input tabindex="15" type="button" name="changepwd" value="Change Password" class="btnstyle_len" onclick="document.getElementById('ShowChangePwdCtrls').style.display = '';"/>-->
	 <?php }?>
	  </div>
	  <input type="hidden" name="hidUId" id="hidUId" <?php print("value=\"$UsId\"");?>/><input type="hidden" id="edithidden" value="<?php print($editfunc);?>"/></td>
	<td>&nbsp;</td>
  </tr>
</table>
<br />
<br />
<table width="80%" border="0" align="center" cellpadding="0" cellspacing="2" style="border-color:#299FA9">
  <tr style="background-image:url('../images/tableheadline.jpg');" class="tdth">
    <th width="49"  class="tdth"><div align="center">Sl No </div></th>
    <th width="133" class="tdth" align="center">Office Name</th>
    <th width="122" class="tdth" align="center">Employee Name</th>
    <th width="152" class="tdth" align="center">Designation </th>
    <th width="107" class="tdth" align="center">Login Name </th>
    <th width="52" class="tdth"><div align="center">Edit</div></th>
</tr>
  
 <?php

    $SQR=pg_query($conn,"select * from security.userdetails  order by employeename");
// $s1="select * from security.userdetails where  usrtype=$RType  order by employeename";
	$SlNo=1;
	//print "select * from security.userdetails where offid=$CurUrOffi and usrtype=$RType order by employeename";
	while($rs=pg_fetch_object($SQR))
	{
		$UsId=$rs->userid;
		$OfId=$rs->offid;
		$OfName=getAfield($conn,"officename","security.officedetails","where officeid=$OfId");
		$EmpName=$rs->employeename;
		
		$Desid=$rs->designation;
		if($Desid) $Desig=getAfield($conn,"designation","security.designation","where desigid=$Desid");
		$LogName=$rs->loginname;
		$SecId=$rs->sectid;
		$Deptid=$rs->deptid;
		$UserSta=$rs->userstatus;
		
		$passstr="$UsId,user,$OfId,$Deptid,$SecId";
		if($UserSta==0) $BgColor='#FFFFFF';
		else if($BgColor=='#C0D5DA') $BgColor='#A6B9D0';
		else $BgColor='#C0D5DA';
 ?>
 
  <tr  <?php print("bgcolor=\"$BgColor\"");?>>
    <td class="tdtr" valign="middle"><div align="center"><?php print("$SlNo");?></div></td>
    <td width="133" class="tdtr" align="left" valign="middle"><?php print("$OfName");?>&nbsp;</td>
    <td width="122" class="tdtr" align="left" valign="middle"><?php print("$EmpName");?>&nbsp;<?php if($UserSta==0) { print("<img src=\"../images/inact.png\" width=15 height=15 title=\"inactive\" />");} ?></td>
    <td width="152" class="tdtr" align="left" valign="middle"><?php print("$Desig");?>&nbsp;</td>
    <td align="left" class="tdtr" valign="middle">&nbsp;<?php print("$LogName");?></td>
    <td valign="middle" class="tdtr" align="center" ><?php if($Usrtype!=2) { ?> <img src="../images/bedit.png" <?php print(" onclick=\"DisplayDet('$passstr')\"");?>/> <?php } ?></td>
  </tr>
  <?php 
	  $SlNo++;
  }?>
</table>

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
