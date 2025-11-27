<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_compny'];
	$_SESSION['pster_compny']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$searchbys=isset($_POST['searchby']) && trim($_POST['searchby'] )? $_POST['searchby'] :'0';
$searchtypes=isset($_POST['searchtype']) && trim($_POST['searchtype'] )? $_POST['searchtype'] :'1';
$searchvalues=isset($_POST['searchvalue']) && trim($_POST['searchvalue'] )?pg_escape_string(trim( $_POST['searchvalue'])) :'';
if(isset($_POST['butn_company']))
{
	$comp_id=isset($_POST['cmpany_id']) && trim($_POST['cmpany_id'] )?pg_escape_string(trim( $_POST['cmpany_id'])) :'';
	$company_name=isset($_POST['cmpany_name']) && trim($_POST['cmpany_name'] )?pg_escape_string(trim( $_POST['cmpany_name'])) :'';
	$address=isset($_POST['company_address']) && trim($_POST['company_address'] )?pg_escape_string(htmlentities(trim($_POST['company_address']))) :'';
	$city=isset($_POST['city']) && trim($_POST['city'] )?pg_escape_string(trim( $_POST['city'])) :'';
	$state_id=isset($_POST['cmpany_state']) && trim($_POST['cmpany_state'] )? $_POST['cmpany_state'] :'0';
	$phone=isset($_POST['phone']) && trim($_POST['phone'] )?pg_escape_string(trim( $_POST['phone'])) :'';
	$pincode=isset($_POST['pincde']) && trim($_POST['pincde'] )?pg_escape_string(trim( $_POST['pincde'])) :'';
	$email=isset($_POST['cmpany_email']) && trim($_POST['cmpany_email'] )?pg_escape_string(trim( $_POST['cmpany_email'])) :'';
	$web=isset($_POST['cmpany_web']) && trim($_POST['cmpany_web'] )?pg_escape_string(trim( $_POST['cmpany_web'])) :'';
	$license=isset($_POST['licence_no']) && trim($_POST['licence_no'] )?pg_escape_string(trim( $_POST['licence_no'])) :'';
    $ast_no=isset($_POST['ast_no']) && trim($_POST['ast_no'] )?pg_escape_string(trim( $_POST['ast_no'])) :'';
	if($ast_no=='')
	{
	 $ast_no=0;
	 //echo $ast_no;
	}
	$cst_no=isset($_POST['cst_no']) && trim($_POST['cst_no'] )?pg_escape_string(trim( $_POST['cst_no'])) :'';
	if($cst_no=='')
	{
	 $cst_no=0;
	 //echo $cst_no;
	}
	
	$dated=isset($_POST['dated']) && trim($_POST['dated'] )?pg_escape_string(trim( $_POST['dated'])) :'';
	$dbdate=getdbdate($dated);
	$faxno=isset($_POST['fax_no']) && trim($_POST['fax_no'] )?pg_escape_string(trim( $_POST['fax_no'])) :'';
	$rep_name=isset($_POST['rep_name']) && trim($_POST['rep_name'] )?pg_escape_string(trim( $_POST['rep_name'])) :'';
	$rep_address=isset($_POST['rep_address']) && trim($_POST['rep_address'] )?pg_escape_string(trim( $_POST['rep_address'])) :'';
	$rep_phone=isset($_POST['rep_phone']) && trim($_POST['rep_phone'] )?pg_escape_string(trim( $_POST['rep_phone'])) :'';
	$rep_mobile=isset($_POST['rep_mobile']) && trim($_POST['rep_mobile'] )?pg_escape_string(trim( $_POST['rep_mobile'])) :'';
	$area_man_name=isset($_POST['area_manager']) && trim($_POST['area_manager'] )?pg_escape_string(trim( $_POST['area_manager'])) :'';
	$area_address=isset($_POST['am_address']) && trim($_POST['am_address'] )?pg_escape_string(trim( $_POST['am_address'])) :'';
	$area_phone=isset($_POST['am_phone']) && trim($_POST['am_phone'] )?pg_escape_string(trim( $_POST['am_phone'])) :'';
	$area_mobile=isset($_POST['am_mobile']) && trim($_POST['am_mobile'] )?pg_escape_string(trim( $_POST['am_mobile'])) :'';
	$zonal_man_name=isset($_POST['zonal_managr']) && trim($_POST['zonal_managr'] )?pg_escape_string(trim( $_POST['zonal_managr'])) :'';
	$zonal_address=isset($_POST['zm_address']) && trim($_POST['zm_address'] )?pg_escape_string(trim( $_POST['zm_address'])) :'';
	$zonal_phone=isset($_POST['zm_phone']) && trim($_POST['zm_phone'] )?pg_escape_string(trim( $_POST['zm_phone'])) :'';
	$zonal_mobile=isset($_POST['zm_mobile']) && trim($_POST['zm_mobile'] )?pg_escape_string(trim( $_POST['zm_mobile'])) :'';
	$depo_address=isset($_POST['depot_address']) && trim($_POST['depot_address'] )?pg_escape_string(trim( $_POST['depot_address'])) :'';
	                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     
	//////////////Save Company/////////////////////////////////////////////////////////////////////////////////////////////////	
	
	if($_POST['butn_company']=="Add Company")
	{
		$begtrans="BEGIN ";
		$exctrans=pg_query($conn,$begtrans);
		$chkrowexist=getAfield($conn,"comp_id","parameter.company_m","where  comp_id='$comp_id' or company_name='$company_name'");
		if($chkrowexist)
		{
			print("<script>alert('The Company is Already Existed');</script>");
		}
		else
		{
			$qry_insert="INSERT INTO parameter.company_m(comp_id,company_name,address";
			$values="VALUES('$comp_id','$company_name','$address'";
			if($city)
			{
				$qry_insert.=",city";
				$values.=",'$city'";
			}
			
			if($state_id)
			{
				$qry_insert.=",state_id";
				$values.=",'$state_id'";
			}
			
			if($phone)
			{
				$qry_insert.=",phone";
				$values.=",'$phone'";
			}
			
			if($pincode)
			{
				$qry_insert.=",pincode";
				$values.=",'$pincode'";
			}
			
			if($email)
			{
				$qry_insert.=",email";
				$values.=",'$email'";
			}
			
			if($web)
			{
				$qry_insert.=",web";
				$values.=",'$web'";
			}
			
			if($license)
			{
				$qry_insert.=",license";
				$values.=",'$license'";
			}
			
			if($ast_no)
			{
				$qry_insert.=",ast_no";
				$values.=",'$ast_no'";
			}
			
			if($cst_no)
			{
				$qry_insert.=",cst_no";
				$values.=",'$cst_no'";
			}
			
			if($dated)
			{
				$qry_insert.=",dated";
				$values.=",'$dbdate'";
			}
			
			if($faxno)
			{
				$qry_insert.=",faxno";
				$values.=",'$faxno'";
			}
			
			if($rep_name)
			{
				$qry_insert.=",rep_name";
				$values.=",'$rep_name'";
			}
			
			if($rep_address)
			{
				$qry_insert.=",rep_address";
				$values.=",'$rep_address'";
			}
			
			if($rep_phone)
			{
				$qry_insert.=",rep_phone";
				$values.=",'$rep_phone'";
			}
			
			if($rep_mobile)
			{
				$qry_insert.=",rep_mobile";
				$values.=",'$rep_mobile'";
			}
			
			if($area_man_name)
			{
				$qry_insert.=",area_man_name";
				$values.=",'$area_man_name'";
			}
			
			if($area_address)
			{
				$qry_insert.=",area_address";
				$values.=",'$area_address'";
			}
			
			if($area_phone)
			{
				$qry_insert.=",area_phone";
				$values.=",'$area_phone'";
			}
			
			if($area_mobile)
			{
				$qry_insert.=",area_mobile";
				$values.=",'$area_mobile'";
			}
			
			if($zonal_man_name)
			{
				$qry_insert.=",zonal_man_name";
				$values.=",'$zonal_man_name'";
			}
			
			if($zonal_address)
			{
				$qry_insert.=",zonal_address";
				$values.=",'$zonal_address'";
			}
			
			if($zonal_phone)
			{
				$qry_insert.=",zonal_phone";
				$values.=",'$zonal_phone'";
			}
			
			if($zonal_mobile)
			{
				$qry_insert.=",zonal_mobile";
				$values.=",'$zonal_mobile'";
			}
			
			if($depo_address)
			{
				$qry_insert.=",depo_address";
				$values.=",'$depo_address'";
			}
			
			$qry_insert.=")";
			$values.=")";
			$qry_insert.="$values";
			//echo $qry_insert;
			$sql_result=pg_query($conn,$qry_insert);
			$activityflag=2;
			$remarks='Saved with company_id='.$comp_id;
			$activity_table_name='parameter.company_m';
			$activity_table_index1=getmaximumvalue('comp_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($sql_result && $activityqry==1)
			{
				pg_query($conn,"COMMIT");
				print("<script>alert('The Company Added Sucessfully'); window.parent.location.href='add_company.php';</script>");
			}
			else
			{
				print("<script>alert('The Company Adding Failed');</script>");
			}
		}
	}
	if($_POST['butn_company']=="Update")
	{
		$begtrans="BEGIN ";
		$exctrans=pg_query($conn,$begtrans);
		$company_index=isset($_POST['company_index']) && trim($_POST['company_index'] )?pg_escape_string(trim( $_POST['company_index'])) :''; 
		$mes=UpdateQry($conn,"parameter.company_m","company_name='$company_name',address='$address',city='$city',phone='$phone',
		pincode='$pincode',email='$email',web='$web',license='$license',ast_no=$ast_no,cst_no=$cst_no,dated='$dbdate',faxno='$faxno',
		rep_name='$rep_name',rep_address='$rep_address',rep_phone='$rep_phone',rep_mobile='$rep_mobile',area_man_name='$area_man_name',area_address='$area_address',
		area_phone='$area_phone',area_mobile='$area_mobile',zonal_man_name='$zonal_man_name',zonal_address='$zonal_address',zonal_phone='$zonal_phone',
		zonal_mobile='$zonal_mobile',depo_address='$depo_address',state_id='$state_id'","where comp_index=$company_index");
			$activityflag=3;
			$activity_table_name='parameter.company_m';
			$remarks='Updated with company_name='.$company_name;
			$activity_table_index1=getmaximumvalue('comp_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		if($mes==true)
		{
		pg_query($conn,"COMMIT");
		/*print("<script>alert('Updated Successfully');</script>");*/
		print("<script>alert('Updated Successfully'); window.parent.location.href='add_company.php';</script>");
		}
		else
		print("<script>alert('Updation Failed!!');</script>");
	}

} 
////////////////////for pagination////////////////////////////////////////////////////////////////////////////////////////
	$FromSelVal=isset($_REQUEST['hidFromSel']) && $_REQUEST['hidFromSel'] ? $_REQUEST['hidFromSel'] : 0; 
	$GgloSel=isset($_REQUEST['gloSel']) && $_REQUEST['gloSel'] ? $_REQUEST['gloSel'] : ""; 
	$FirstReg=isset($_REQUEST['txtEntVal']) && $_REQUEST['txtEntVal'] ? $_REQUEST['txtEntVal'] : 0;
	
	
	$ActType=isset($_REQUEST['radioacttype']) && $_REQUEST['radioacttype'] ? $_REQUEST['radioacttype'] : "";
	
	if(isset($_REQUEST['cmbmaxrowdisplay']))
	{
		$_SESSION['maxrowdisplay']=$_REQUEST['cmbmaxrowdisplay'];
	}
	else
	{
	  $_SESSION['maxrowdisplay']=10;
	}
	
	$Lmt=$_SESSION['maxrowdisplay'];
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

?>
<html>

<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<script>
	$(function() {

		$( "#cmpany_id" ).autocomplete({
		source: 'searchcmp.php',
		minLength: 1
		});
		$( "#cmpany_name" ).autocomplete({
		source: 'searchnmcmp.php'
		});
		
		
	});
	function split_company(value)
	{
	var split_value=value.split('***');
	document.getElementById("cmpany_id").value=split_value[0];
	}
	function split_company1(value)
	{
	var split_value=value.split('***');
	document.getElementById("cmpany_name").value=split_value[0];
	}
	</script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
		function stringchknum(vlue,idv)
		{
			if (isNaN(vlue))
			{
				document.getElementById(idv).value="";
				alert("Only Numbers are Possible");
				return false;
			}
			else
			{
				return true;
			}
		}
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='add_company.php';
		}
		function fullvalid(btnid)
		{
			var btnvlue=document.getElementById(btnid).value;
			if(!document.getElementById("cmpany_id").value)
			{
				alert("Please Enter Company Id");
				document.getElementById("cmpany_id").focus();
				return false;
			}
			else
			if(!document.getElementById("cmpany_name").value)
			{
				alert("Please Enter Company Name");
				document.getElementById("cmpany_name").focus();
				return false;
			}
			else
			if(!document.getElementById("company_address").value)
			{
				alert("Please Enter Company Address");
				document.getElementById("company_address").focus();
				return false;
			}
			else
			if(document.getElementById("cmpany_state").value=="--Select State--")
			{
				alert("Please Select State");
				document.getElementById("cmpany_state").focus();
				return false;
			}
			
			
			else
			var  val = show_confirm(btnvlue);
			if(val==true)
			{
				return true;
			}
			else
			return false;
		
		}
		function show_confirm(button_name)
		{
			if(button_name == "Add Company")
				var r=confirm("Do you want to Add Company ..?");
			else if(button_name == "Update")
				var r=confirm("Do you want to Update ..?");
					
			if (r==true)
				return true;
			else
				return false;
		}
		function goaction(categ,type,svalue)
		{
			
			window.open('add_company_pdf.php?categ='+categ+'&type='+type+'&svalue='+svalue);
		}
		function goactionex(categ,type,svalue)
		{
			
			window.open('add_company_excel.php?categ='+categ+'&type='+type+'&svalue='+svalue);
		}
	</script>
	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
</head>
<body>
	<form id="frm" name="frm" method="post" action="">
	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<?php
	if($flagfunc)
	{
	?>
	<input type="hidden" name="company_index" id="company_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
    <input type="hidden" name="img_id" id="img_id" value="">
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>COMPANY DETAILS</b></td>
		</tr>
		<tr>
		<td colspan="4" class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Company Details</legend></td>
		 		 <td></td>
		  	</tr>
			<tr>
			<td width="23%" align="left"><label class="fontlabel">Company Id  <span class="mandatory">*</span></label></td>
			  <td width="1%">:</td>
			<td width="16%"><input type="text" name="cmpany_id" id="cmpany_id" value="" class="txtbox" maxlength="20" autofocus="autofocus" onChange="split_company(this.value);"></td>
			<td width="30%" align="left"><label class="fontlabel">Company Name  <span class="mandatory">*</span></label></td>
			<td width="2%">:</td>
			<td width="28%"><input type="text" name="cmpany_name" id="cmpany_name" value="" class="txtboxlarge1" maxlength="50" onChange="split_company1(this.value);"></td>
		
		</tr>
		<tr>
			<td width="23%" align="left"><label class="fontlabel">Address  <span class="mandatory">*</span></label></td>
			<td width="1%">:</td>
			<td width="16%"><textarea name="company_address" id="company_address" rows="2" cols="16" class="txtareabx" maxlength=""></textarea></td>
			<td width="30%" align="left"><label class="fontlabel">City</label></td>
			<td width="2%">:</td>
			<td width="28%"><input type="text" name="city" id="city" value="" class="txtbox" maxlength="50"></textarea></td>
			
		</tr>
		<tr>
			<td width="23%" align="left"><label class="fontlabel">State  <span class="mandatory">*</span></label></td>
			<td width="1%">:</td>
			<td width="16%"><select name="cmpany_state" id="cmpany_state" class="combo_small">
				<option>--Select State--</option>
				<?php  LoadCombo($conn,"parameter.state_details","state_id","statename",'',"order by state_id asc"); ?>
			</select></td>
			<td width="30%" align="left"><label class="fontlabel">Pincode</label></td>
			<td width="2%">:</td>
			<td width="28%"><input type="text" name="pincde" id="pincde" value="" class="txtbox" maxlength="6" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);"></td>
		</tr>
		
		<tr>
			<td width="23%" align="left"><label class="fontlabel">Phone</label></td>
			<td width="1%">:</td>
			<td width="16%"><input type="text" name="phone" id="phone" value="" class="txtbox" maxlength="12" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" onChange="return ValidatePhone(this.id)"></td>
			<td width="30%" align="left"><label class="fontlabel">E Mail</label></td>
			<td width="2%">:</td>
			<td width="28%"><input type="text" name="cmpany_email" id="cmpany_email" value="" class="txtbox" onChange="return EmailValidation(this.id);" maxlength="50"></td>
		</tr>
		<tr>
			<td width="23%" align="left"><label class="fontlabel">Web</label></td>
			<td width="1%">:</td>
			<td width="16%"><input type="text" name="cmpany_web" id="cmpany_web" value="" class="txtbox" maxlength="50"></td>
			<td width="30%" align="left"><label class="fontlabel">Licence No</label></td>
			<td width="2%">:</td>
			<td width="28%"><input type="text" name="licence_no" id="licence_no" value="" class="txtbox" maxlength="50"></td>
		</tr>
		<tr>
			<td width="23%" align="left"><label class="fontlabel">AST No</label></td>
			<td width="1%">:</td>
			<td width="16%"><input type="text" name="ast_no" id="ast_no" value="" class="txtbox" maxlength="30" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);"></td>
			<td width="30%" align="left"><label class="fontlabel">CST No</label></td>
			<td width="2%">:</td>
			<td width="28%"><input type="text" name="cst_no" id="cst_no" value="" class="txtbox" maxlength="30" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);"></td>
		</tr>
		<tr>
			<td width="23%" align="left"><label class="fontlabel">Dated</label></td>
			<td width="1%">:</td>
			<td width="16%"><input type="text" name="dated" id="dated" value="<?php echo $curnt_date; ?>" class="textboxsmall1" onBlur="checkDate(this);" maxlength="10">			  <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			  <script type="text/javascript">
				Calendar.setup({
				inputField : "dated",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script>
		    </td><td width="30%" align="left"><label class="fontlabel">Fax No</label></td>
			<td width="2%">:</td>
			<td width="28%"><input type="text" name="fax_no" id="fax_no" value="" class="txtbox" maxlength="30"></td>
		</tr>
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
		<td colspan="4" class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Representative Details</legend></td>
		 		 <td></td>
		  	</tr>
		<tr>
			<td width="18%" align="left"><label class="fontlabel">Rep.Name</label></td>
			<td width="1%">:</td>
			<td width="40%"><input type="text" name="rep_name" id="rep_name" value="" class="txtbox" maxlength="30"></td>
			<td width="20%" align="left"><label class="fontlabel">Rep.Address</label></td>
			<td width="3%">:</td>
			<td width="18%"><textarea name="rep_address" id="rep_address" rows="2" cols="16" class="txtareabx" maxlength="50"></textarea></td>
		</tr>
		<tr>
			<td width="18%" align="left"><label class="fontlabel">Rep.Phone</label></td>
			<td width="1%">:</td>
			<td width="40%"><input type="text" name="rep_phone" id="rep_phone" value="" class="txtbox" maxlength="12" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" onChange="return ValidatePhone(this.id)"></td>
			<td width="20%" align="left"><label class="fontlabel">Rep.Mobile</label></td>
			<td width="3%">:</td>
			<td width="18%"><input type="text" name="rep_mobile" id="rep_mobile" value="" class="txtbox" maxlength="12" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" onChange="return ValidatePhone(this.id)"></td>
		
		</tr>
		<tr>
			<td width="18%" align="left"><label class="fontlabel">Area Manager</label></td>
			<td width="1%">:</td>
			<td width="40%"><input type="text" name="area_manager" id="area_manager" value="" class="txtbox" maxlength="30"></td>
			<td width="20%" align="left"><label class="fontlabel">A.M.Address</label></td>
			<td width="3%">:</td>
			<td width="18%"><textarea name="am_address" id="am_address" rows="2" cols="16" class="txtareabx" maxlength="50"></textarea></td>
		</tr>
		<tr>
			<td width="18%" align="left"><label class="fontlabel">A.M.Phone</label></td>
			<td width="1%">:</td>
			<td width="40%"><input type="text" name="am_phone" id="am_phone" value="" class="txtbox" maxlength="12" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" onChange="return ValidatePhone(this.id)"></td>
			<td width="20%" align="left"><label class="fontlabel">A.M.Mobile</label></td>
			<td width="3%">:</td>
			<td width="18%"><input type="text" name="am_mobile" id="am_mobile" value="" class="txtbox" maxlength="12" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" onChange="return ValidatePhone(this.id)"></td>
		  </tr>
		<tr>
			<td width="18%" align="left"><label class="fontlabel">Zonal Manager</label></td>
			<td width="1%">:</td>
			<td width="40%"><input type="text" name="zonal_managr" id="zonal_managr" value="" class="txtbox" maxlength="30"></td>
			<td width="20%" align="left"><label class="fontlabel">Z.M.Address</label></td>
			<td width="3%">:</td>
			<td width="18%"><textarea name="zm_address" id="zm_address" rows="2" cols="16" class="txtareabx" maxlength="50"></textarea></td>
			
		</tr>
		<tr>
			<td width="18%" align="left"><label class="fontlabel">Z.M.Phone</label></td>
			<td width="1%">:</td>
			<td width="40%"><input type="text" name="zm_phone" id="zm_phone" value="" class="txtbox" maxlength="12" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" onChange="return ValidatePhone(this.id)"></td>
			<td width="20%" align="left"><label class="fontlabel">Z.M.Mobile</label></td>
			<td width="3%">:</td>
			<td width="18%"><input type="text" name="zm_mobile" id="zm_mobile" value="" class="txtbox" maxlength="12" onKeyPress="return numeric(event);" onBlur="return stringchknum(this.value,this.id);" onChange="return ValidatePhone(this.id)"></td>
			
		</tr>
		<tr>
			<td width="18%" align="left"><label class="fontlabel">Depot Address</label></td>
			<td width="1%">:</td>
			<td width="40%"><textarea name="depot_address" id="depot_address" rows="2" cols="16" class="txtareabx" maxlength="100"></textarea></td>
			<td width="20%"></td>
			<td width="3%"></td>
			<td width="18%"></td>
		</tr>
		</table>
    </fieldset></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td width="17%">&nbsp;</td>
			<td width="1%"></td>
			<td width="38%" align="right"><input type="submit" name="butn_company" id="butn_company" value="Add Company" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>
		    <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		  <td width="39%" align="left">&nbsp;		    </td>
			<td width="4%">&nbsp;</td>
			<td width="1%"></td>
			
		</tr>
	  </table>
		<table width="81%" cellpadding="3" cellspacing="3" border="0" align="center">
		<tr>
			<td width="18%">&nbsp;</td>
			<td width="1%"></td>
			<td width="40%"></td>
			<td width="20%"></td>
			<td width="3%">&nbsp;</td>
			<td width="18%"></td>
			
		</tr>
		<tr>
			<td colspan="6" rowspan="1">
			<div align="right">
						
						  <?php print("<img src='../images/pdf.png' height='30' width='30' onClick=goaction('$searchbys','$searchtypes','$searchvalues');>");?>						  <!-- <input type="reset" name="clear_search" id="clear_search" value="Clear" onClick="return clearsearch();"> -->
					     <?php print("<img src='../images/excel_icon1.png' height='30' width='30' onClick=goactionex('$searchbys','$searchtypes','$searchvalues');>");?></td>
					
			</div>
			
			</td>
			
		</tr>
	</table>
<table id="company_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th >Company Id</th>
		<th >Company Name</th>
		<th >Address</th>
		<th>Phone</th>
		<th >License</th>
		<th >Rep.Name</th>
		<th>Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >Company Id</th>
		<th >Company Name</th>
		<th >Address</th>
		<th>Phone</th>
		<th >License</th>
		<th >Rep.Name</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#company_grid').DataTable({
					 "order": [ 0, 'asc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 6 }],
					"sAjaxSource": "company_grid.php"
				});
				
		  		$('#company_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#company_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	
    </form>
	<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
</body>
</html>