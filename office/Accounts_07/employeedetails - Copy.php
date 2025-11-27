<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("mcpmsajaxaccounts.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	//echo $CurUsId;
	
	//To get next employee id 
	function getnextempid($conn)
	{
		$rslt=pg_query($conn,"select max(emp_index) as empindx from parameter.employee_m");
		$myRow=pg_fetch_object($rslt);
		$emp_indx=$myRow->empindx;
		if($emp_indx)
		{
			$emp_id=getAfield($conn,"emp_id","parameter.employee_m","where emp_index=$emp_indx");
			$id=explode("EMP", $emp_id);
			
			$nxtid=$id[1]+1;
			$nxt_emp_id='EMP'.$nxtid;
		}
		else
		{
			$nxtid=1;
			$nxt_emp_id='EMP'.$nxtid;
		}
		return($nxt_emp_id);
	}

	$employee_id=getnextempid($conn);
	
	$empid=isset($_POST['empid']) && trim($_POST['empid'] )? $_POST['empid'] :'';
	$empname=isset($_POST['empname']) && trim($_POST['empname'] )? test_input($_POST['empname']) :'';
	$address=isset($_POST['address']) && trim($_POST['address'] )? test_input($_POST['address']) :'';
	$designation=isset($_POST['designation']) && trim($_POST['designation'] )? test_input($_POST['designation']) :'';
	$basicpay=isset($_POST['basicpay']) && trim($_POST['basicpay'] )? test_input($_POST['basicpay']) :'';
	$dob=isset($_POST['dob']) && trim($_POST['dob'] )? test_input($_POST['dob']) :'';
	$phoneno=isset($_POST['phoneno']) && trim($_POST['phoneno'] )? test_input($_POST['phoneno']) :'';
	$qualification=isset($_POST['qualif']) && trim($_POST['qualif'] )? test_input($_POST['qualif']) :'';
	$university=isset($_POST['university']) && trim($_POST['university'] )? test_input($_POST['university']) :'';
	$completedt=isset($_POST['completedt']) && trim($_POST['completedt'] )? test_input($_POST['completedt']) :'';
	$joindt=isset($_POST['joindt']) && trim($_POST['joindt'] )? test_input($_POST['joindt']) :'';
	$completedt=isset($_POST['completedt']) && trim($_POST['completedt'] )? test_input($_POST['completedt']) :'';
	$remarks=isset($_POST['remarks']) && trim($_POST['remarks'] )? test_input($_POST['remarks']) :'';
	if($joindt)$db_joindt=getdbdate($joindt);else $db_joindt="";
	if($completedt)$db_completedt=getdbdate($completedt);else $db_completedt="";
	if($dob)$db_dob=getdbdate($dob);else $db_dob="";
	
	//$sup_id=isset($_POST['supplier']) && trim($_POST['supplier'] )? $_POST['supplier'] :'0';
	//$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
	//$sup_id=getAfield($conn,"sup_id","parameter.supplier_m","where sup_index=$sup_index");
	//echo $sup_index;
	//echo $today = date("Y-m-d H:i:s");
	if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
	{
		if($_POST['butn_save']=="Save")
		{
			$chkrowexist=getAfield($conn,"emp_name","parameter.employee_m","where  emp_name='$empname' and emp_id='$employee_id'");
			if($chkrowexist)
			{
				print("<script>alert('The Employee is Already Existed');</script>");
			}
			else
			{
				$mesginset=InsertQry($conn,"parameter.employee_m","emp_id,emp_name,address,djoin,basic,phone,dob,design_id,qualif_id,university_id,course_dt,memo,approveflg,userid,created","'$employee_id','$empname','$address','$db_joindt','$basicpay','$phoneno','$db_dob','$designation','$qualification','$university','$db_completedt','$remarks',1,$CurUsId,'now()'");
				
				if($mesginset==true)
				{
					print("<script>alert('The Employee Details Added Sucessfully'); window.parent.location.href='employeedetails.php';</script>");
				}
				else
				{
					print("<script>alert('The Employee Adding Failed');</script>");
				}
			}
		}
		else
		if($_POST['butn_save']=="Update" || isset($_POST['butn_appruv']))
		{
			$employ_index=isset($_POST['employee_index']) && trim($_POST['employee_index'] )?test_input( $_POST['employee_index']) :'';
			$apprl_flg=getAfield($conn,"approveflg","parameter.employee_m","where emp_index='$employ_index'" );

			if($_POST['butn_save']=="Update")
			{
				if($employ_index && $apprl_flg==1)
				{
					$mes=UpdateQry($conn,"parameter.employee_m","emp_name='$empname',address='$address',djoin='$db_joindt',basic='$basicpay',phone='$phoneno',dob='$db_dob',design_id='$designation',qualif_id='$qualification',university_id='$university',course_dt='$db_completedt',memo='$remarks',approveflg=2","where emp_index=$employ_index");
					if($mes==true)
						print("<script>alert('Employee Details Updated Successfully');</script>");
					else
						print("<script>alert('Employee Details Updation Failed!!');</script>");
				}
				else
				{
					print("<script>alert('Employee Details cannot be updated!!');</script>");
				}
			}
	
			if(isset($_POST['butn_appruv'])=="Approve")
			{
				$employ_index=isset($_POST['employee_index']) && trim($_POST['employee_index'] )? test_input($_POST['employee_index']) :'';
				$apprl_flg=getAfield($conn,"approveflg","parameter.employee_m","where emp_index='$employ_index'" );

				if($employ_index && ($apprl_flg==1 || $apprl_flg==2))
				{
					$mes_updt=UpdateQry($conn,"parameter.employee_m","approveflg=3,approve_userid=$CurUsId,approvedt='now()'","where emp_index='$employ_index'");
					if($mes_updt==true)
					{
						print("<script>alert('Employee Details Approved Successfully');</script>");
					}
					else
					{
						print("<script>alert('Employee Details Approved Failed');</script>");
					}
				}
				else
				{
					print("<script>alert('Employee Details cannot be approved!!');</script>");
				}
			}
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
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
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
	function fullvalid(btnid)
	{
		var btnvlue=document.getElementById(btnid).value;
		if(!document.getElementById("empname").value)
		{
			alert("Please Enter Employee name");
			document.getElementById("empname").focus();
			return false;
		}
		else
		if(!document.getElementById("address").value)
		{
			alert("Please Enter Address");
			document.getElementById("address").focus();
			return false;
		}
		else
		if(document.getElementById("designation").value==0)
		{
			alert("Please Select Designation");
			document.getElementById("designation").focus();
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
		if(button_name == "Save")
			var r=confirm("Do you want to Add Employee ..?");
		else if(button_name == "Update")
			var r=confirm("Do you want to Update ..?");
		else if(button_name == "Approve")
			var r=confirm("Do you want to Approve ..?");
		if (r==true)
			return true;
		else
			return false;
	}
	function clearsearch()
	{
		window.parent.location.href='employeedetails.php';
	}
	function addmoreproduct()
	{
			prod_exst= product_exst_chk();
			if(prod_exst==true)
			{
					var times=document.getElementById("product_num").value;
					if(times=="")
					{
							timesdis=2;
					}
					else
					{
							var sp_vlu=times.split('~')
							var len=sp_vlu.length;
							var vlaid=sp_vlu[len-1];
							timesdis=parseInt(vlaid);
							timesdis=timesdis+1; 
					}
					var product_prev=timesdis-1;
					clear_tbl_row(timesdis);
					document.getElementById('added'+timesdis).style.display="";
					vlaid=times+'~'+timesdis;
					document.getElementById("product_num").value=vlaid;
			}
			else
			return false;
			
	}
					
	
	

	</script>
	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	</style>
</head>
<body>
	<form id="frm" name="frm" method="post" action="">
	<div id="loading" align="center" style=" 
			width: 100%;
		   height: 100%;
		   top: 0px;
		   left: 0px;
		   position: fixed;
		   display: none;
		   opacity: 0.7;
		   background-color: #fff;
		   z-index: 100;
		   text-align: center;" > 
	  <p align="center" style="font-size: large; top:50px; left:30px;">
	
		<img align="" src="../images/processing.gif" width="5%" height="5%" style="position: absolute;
  top: 350px;
  left: 520px;
  z-index: 100; ">
		
	  </p>
</div>
	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<input type="hidden" name="employee_index" id="employee_index" value="">
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>EMPLOYEE DETAILS</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%" >
        <tr>
            <td colspan="3" ><legend>Employee Details</legend></td>
		  	</tr>
			<tr>
			<td width="28%" align="left"><label class="fontlabel">ID</label></td>
			  <td width="3%">:</td>
			<td width="16%"><input name="empid" type="text" id="empid" class="txtboxreadonly" readonly="yes" value="<?php print($nxt_cust_id)?>"></td>
			<input type="text" name="empid" id="empid"  readonly="readonly" class="txtboxreadonly" value="<?php print($employee_id);?>">

		    <td width="28%">&nbsp;</td>
		    <td width="2%">&nbsp;</td>
		    <td width="23%">&nbsp;</td>
		  </tr>
		<tr>
		  <td width="28%" align="left"><label class="fontlabel">Name<span class="mandatory">*</span></label></td>
			<td width="3%">:</td>
			<td width="16%"><input type="text" name="empname" id="empname" class="txtbox" onBlur="return ajaxpagemcpms('Load_product');"  onpaste="return false" maxlength="30"></td>
			<td align="left"><label class="fontlabel">Address<span class="mandatory">*</span></label></td>
		    <td>:</td>
		    <td><textarea name="address" id="address"  class="txtareabx" onPaste="return false"></textarea></td>
		</tr>
        <tr>
          <td align="left"><label class="fontlabel">Designation<span class="mandatory">*</span></label></td>
          <td>:</td>
          <td><select name="designation" id="designation" class="combo_small">
            <option value="0">--Select Designation--</option>
            <?php  LoadCombo($conn,"security.designation","desigid","designation",'',"order by designation asc"); ?>
          </select></td>
          <td><label class="fontlabel">Phone<span class="mandatory">*</span></label></td>
          <td>:</td>
          <td><input type="text" name="phoneno" id="phoneno" class="txtbox"  onkeypress="return numeric(event) ;" onPaste="return false" onBlur="return stringchknum(this.value,this.id);" onChange="return ValidatePhone(this.id)" maxlength="12"></td>
        </tr>
        <tr>
          <td align="left"><label class="fontlabel">Basic</label></td>
          <td>:</td>
          <td><input type="text" name="basicpay" id="basicpay" class="txtbox"  maxlength="6" onKeyPress="return numeric(event) ;" onPaste="return false"></td>
          <td width="28%">&nbsp;</td>
            <td width="2%">&nbsp;</td>
            <td width="23%"></td>
        </tr>
		<tr><script type="text/javascript">

				Calendar.setup({

				inputField : "dob",

				ifFormat : "%d/%m/%Y",

				button : "cal1"

				});</script>
		  <td align="left"><label class="fontlabel">Date of Birth</label></td>
		  <td>:</td>
		  <td><input type="text" name="dob" id="dob"  autofocus="autofocus" maxlength="10" class="textboxsmall1" onBlur="checkDate(this);" onPaste="return false">
		    <img src="../images/cal.gif" name="cal1" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			 </td>
		  <td width="28%"><label class="fontlabel">Date of join<span class="mandatory">*</span></label></td>
		    <td width="2%">:</td>
		    <td width="23%"><input type="text" name="joindt" id="joindt" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10" onPaste="return false">
	        <img src="../images/cal.gif" name="cal1" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			<script type="text/javascript">

				Calendar.setup({

				inputField : "joindt",

				ifFormat : "%d/%m/%Y",

				button : "cal1"

				});</script> </td>
		</tr>
        
		<tr>
		  <td width="28%"><label class="fontlabel">Remarks</label></td>
		  <td width="3%">:</td>
		  <td colspan="4">
	        <textarea name="remarks" id="remarks" class="txtboxlargem1" onPaste="return false" ></textarea>		    </td>
	      </tr>
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
			  <tr>
				<td colspan="4" class="labels"><fieldset class="fieldsetnew1" >
				<table width="100%">
					<tr>
						
						<td colspan="5" ><legend>Add Qualification </legend></td>
						 <td colspan="7"></td>
					</tr>
				<tr bgcolor="#CC9999">
					<th width="207" align="center" class="tdtr1s">Qualification</th>
					<th width="207" align="center" class="tdtr1s">Name of  School</th>
					<th width="200" align="center" class="tdtr1s">University</th>
					<th width="200" align="center" class="tdtr1s">completed on </th>
					<th width="200" align="center" class="tdtr1s">Marks(% or CGPA) </th>
				</tr>
				<tr id="added1">
					<td nowrap="nowrap">
						<select name="qualif" id="qualif" class="combo_small">
						<option value="0">--Select Qualification--</option>
						<?php  LoadCombo($conn,"security.qualification","qualif_id","qualif_name",'',"order by qualif_id asc"); ?>
						</select>		       </td>
					<td><input type="text" name="txt_type1" id="txt_type1" value="" class="txtboxlarge12" ></td>
					<td><select name="university" id="university" class="combo_small">
	 		                   <option value="0">--Select University--</option>
			                       <?php  LoadCombo($conn,"security.university","university_id","university_name",'',"order by university_id asc"); ?>
			                    </select></td>
					<td><input type="text" name="txt_mfg1" id="txt_mfg1" value="" class="txtboxlarge12" r></td>
					<td><input type="text" name="txt_mfg1" id="txt_mfg1" value="" class="txtboxlarge12" r></td>
					<td><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="return addmoreproduct();"/></td>
				</tr>
				
				
				<?php
				for($im=2;$im<=50;$im++)
				{
				?>
				
				<tr id="<?php echo 'added'.$im;?>" style="display:none ">
				
					<td nowrap="nowrap"><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge12" title="For choosing product Click on the search icon" onKeyPress="return pdtautocomplete('<?php echo $im ?>',this.value);" onKeyUp="return autosearch('<?php echo $im ?>',event);"onBlur="load_pdt_details('Pdt_details','<?php echo $im ?>',this.value)" >
					<input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly" >
					<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search<?php echo $im ?>" title="Search" style=" cursor:pointer;" onClick="return search_action(<?php echo $im ?>);">					</td>
					<td><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value=""  style="width:50px; " class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_mfg<?php echo $im ?>" id="txt_mfg<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_expiry<?php echo $im ?>" id="txt_expiry<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_mrp<?php echo $im ?>" id="txt_mrp<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_rate<?php echo $im ?>" id="txt_rate<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_avail<?php echo $im ?>" id="txt_avail<?php echo $im ?>" value="" class="textboxsmallpage" style="width:100px;" readonly="readonly"></td>
					<td><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="textboxsmallpage" onKeyPress="return numeric(event);" onChange="cmp_qty(<?php echo $im ?>);total_amt(<?php echo $im ?>);"  ></td>
					<td><input type="text" name="txt_amount<?php echo $im ?>" id="txt_amount<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"></td>
					<td><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>
				</tr>
				<?php
				}
				?>
				</table>
			</fieldset></td>
			<td colspan="2"></td>
			</tr>
  
  
  
  
  
	  <tr>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td align="center"> 
            <input type="submit" name="butn_appruv" id="butn_appruv" class="button1m" value="Approve" style="display:none;">
			  <input type="submit" name="butn_save" id="butn_save" class="button1m" value="Save" onClick="return fullvalid(this.id);"> 
			  <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return clearsearch();"></td>
			<td width="1%">&nbsp;</td>
			<td width="1%"></td>
			
		</tr>
	  </table>
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="employee_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="21%" >Employee ID</th>
		<th width="26%" >Employee Name</th>
		<th width="20%" >Date of Join</th>
		<th width="20%" >Remarks</th>
		<th width="18%" >Edit</th>
</tr>
	 </thead>
     
	 <tfoot>
	  <tr >
		<th >Employee ID</th>
		<th >Employee Name</th>
		<th >Date of Join</th>
        <th >Remarks</th>
		<th >Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#employee_grid').DataTable({
					 "order": [ 4, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 4 }],
					"sAjaxSource": "employee_grid.php"
				});
				
		  		$('#employee_grid thead').css(
				{
					'cursor':'pointer',
					'font-size':'small'
				}
				);
				$('#employee_grid tbody,tfoot').css(
				{
					'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr>
	</table>
	</form>
</body>
</html>
