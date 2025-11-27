<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	$conn=dbconnect();
	$today=date("Y-m-d H:i:s");
	$curnt_date=date('d/m/Y');
	$cur_userid=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role'];
	if($_REQUEST['pstr'])
	{
		$encripted_menuidies=$_REQUEST['pstr'];
		$_SESSION['menuidrcpt']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuidrcpt'];
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update
	$delfunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,4);//delete
	
	// Get form values
	$id=isset($_POST["txt_id"]) && $_POST["txt_id"] ? test_input($_POST["txt_id"]) : '';
	$scheme_type=isset($_POST["cmb_scheme_type"]) && $_POST["cmb_scheme_type"] ? test_input($_POST["cmb_scheme_type"]) : '';
	$scheme_id=isset($_POST["sel_scheme"]) && $_POST["sel_scheme"] ? test_input($_POST["sel_scheme"]) : 0;
	$effective_date=isset($_POST["txt_date"]) && $_POST["txt_date"] ? test_input($_POST["txt_date"]) : $curnt_date;
	if($effective_date) $effective_date=getdbdate($effective_date);
	$amount=isset($_POST["txt_amount"]) && $_POST["txt_amount"] ? test_input($_POST["txt_amount"]) : '0';
	$remarks=isset($_POST["remark_txt"]) && $_POST["remark_txt"] ? test_input($_POST["remark_txt"]) : '';
	$cancel_flag=isset($_POST["chk_cancel_flag"]) && $_POST["chk_cancel_flag"] ? 1 : 0;
	$cancel_reason=isset($_POST["txt_cancel_reason"]) && $_POST["txt_cancel_reason"] ? test_input($_POST["txt_cancel_reason"]) : '';
	
	$beg_wrk="BEGIN WORK";
	$ret_wrk="ROLLBACK WORK";
	$com_wrk="COMMIT WORK";
	
	// Save operation
	if(isset($_POST['butn_save']) && $_POST['butn_save']=="Save")
	{
		pg_query($conn,$beg_wrk);
		
		// Ensure scheme_type is integer (1 or 2)
		$scheme_type_int = intval($scheme_type);
		if($scheme_type_int == 0) $scheme_type_int = 1; // Default to 1 if not set
		$scheme_id_int = intval($scheme_id);
		$cancel_flag_int = intval($cancel_flag);
		$amount_float = floatval($amount);
		
		// Validate required fields
		if($scheme_id_int == 0) {
			pg_query($conn,$ret_wrk);
			print("<script>alert('Please select a Scheme');</script>");
		}
		else if($amount_float <= 0) {
			pg_query($conn,$ret_wrk);
			print("<script>alert('Please enter a valid Amount');</script>");
		}
		else {
			// Build the INSERT query manually to capture errors
			$cancel_reason_val = $cancel_reason ? "'".pg_escape_string($cancel_reason)."'" : "NULL";
			$remarks_escaped = pg_escape_string($remarks);
			$insert_query = "INSERT INTO counter.scheme_amount_receipt(scheme_type,scheme_id,effective_date,amount,remarks,cancel_flag,cancel_reason) VALUES($scheme_type_int,$scheme_id_int,'$effective_date',$amount_float,'$remarks_escaped',$cancel_flag_int,$cancel_reason_val)";
			
			$mesgmain = pg_query($conn, $insert_query);
			$db_error = '';
			if(!$mesgmain) {
				$db_error = pg_last_error($conn);
			}
			
			if($mesgmain) {
				// Get the inserted ID for activity log
				$activity_table_name='counter.scheme_amount_receipt';
				$inserted_id = getmaximumvalue('id',$activity_table_name,'');
				$activityflag=2;
				$activity_table_index=$inserted_id;
				$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				
				if($activityqry==1) {
					pg_query($conn,$com_wrk);
					print("<script>alert('Added Successfully');window.parent.location.href='scheme_amount_receipt.php';</script>");
				}
				else {
					pg_query($conn,$ret_wrk);
					print("<script>alert('Data saved but Activity Log Failed');</script>");
				}
			}
			else
			{
				pg_query($conn,$ret_wrk);
				$error_msg = "Adding Failed";
				if($db_error) {
					$error_msg .= "\\nDatabase Error: " . $db_error;
				}
				$error_msg = addslashes($error_msg);
				print("<script>alert('$error_msg');</script>");
			}
		}
	}
	// Update operation
	else if(isset($_POST['butn_save']) && $_POST['butn_save']=="Update")
	{
		pg_query($conn,$beg_wrk);
		$activityflag=3;
		$activity_table_name='counter.scheme_amount_receipt';
		$activity_table_index=$id;
		$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		
		// Ensure values are correct types
		$scheme_type_int = intval($scheme_type);
		if($scheme_type_int == 0) $scheme_type_int = 1; // Default to 1 if not set
		$scheme_id_int = intval($scheme_id);
		$cancel_flag_int = intval($cancel_flag);
		$amount_float = floatval($amount);
		$cancel_reason_sql = $cancel_reason ? "'$cancel_reason'" : "NULL";
		$FieldValList="scheme_type=$scheme_type_int,scheme_id=$scheme_id_int,effective_date='$effective_date',amount=$amount_float,remarks='$remarks',cancel_flag=$cancel_flag_int,cancel_reason=$cancel_reason_sql";
		$mesgmain=UpdateQry($conn,"counter.scheme_amount_receipt",$FieldValList,"WHERE id='$id'");
		
		if($mesgmain==true && $activityqry==1)
		{
			pg_query($conn,$com_wrk);
			print("<script>alert('Updated Successfully');window.parent.location.href='scheme_amount_receipt.php';</script>");
		}
		else
		{
			pg_query($conn,$ret_wrk);
			$error_msg = "Updating Failed";
			if(!$mesgmain) {
				$db_error = pg_last_error($conn);
				$error_msg .= " - Database Error: " . $db_error;
			}
			if($activityqry != 1) {
				$error_msg .= " - Activity Log Failed";
			}
			print("<script>alert('$error_msg');</script>");
		}
	}
	// Delete operation
	else if(isset($_POST['butn_delete']) && $_POST['butn_delete']=="Delete")
	{
		$id=$_POST['txt_id'];
		if($id)
		{
			pg_query($conn,$beg_wrk);
			$activityflag=4;
			$activity_table_name='counter.scheme_amount_receipt';
			$activity_table_index=$id;
			$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			
			$mesgmain=DeleteQry($conn,"counter.scheme_amount_receipt","WHERE id='$id'");
			
			if($mesgmain==true && $activityqry==1)
			{
				pg_query($conn,$com_wrk);
				print("<script>alert('Deleted Successfully');window.parent.location.href='scheme_amount_receipt.php';</script>");
			}
			else
			{
				pg_query($conn,$ret_wrk);
				print("<script>alert('Deletion Failed');</script>");
			}
		}
	}
	
	// Load data for edit
	$edit_id=isset($_GET['edit_id']) ? test_input($_GET['edit_id']) : '';
	$edit_data=null;
	$scheme_type='';
	$scheme_id=0;
	$effective_date=$curnt_date;
	$amount='';
	$remarks='';
	$cancel_flag=0;
	$cancel_reason='';
	$id='';
	
	if($edit_id)
	{
		$edit_qry="SELECT * FROM counter.scheme_amount_receipt WHERE id='$edit_id'";
		$edit_res=pg_query($conn,$edit_qry);
		if($edit_res && pg_num_rows($edit_res)>0)
		{
			$edit_data=pg_fetch_object($edit_res);
			$scheme_type=$edit_data->scheme_type;
			$scheme_id=$edit_data->scheme_id;
			$effective_date=getdisplaydate($edit_data->effective_date);
			$amount=$edit_data->amount;
			$remarks=$edit_data->remarks;
			$cancel_flag=$edit_data->cancel_flag;
			$cancel_reason=$edit_data->cancel_reason;
			$id=$edit_data->id;
		}
	}
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Scheme Amount Receipt - Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<script>
		function resetall()
		{
			window.parent.location.href='scheme_amount_receipt.php';
		}

		function fullvalid(btnid)
		{
			var btnvlue=document.getElementById(btnid).value;
			if(!document.getElementById("txt_date").value)
			{
				alert("Please select date");
				document.getElementById("txt_date").focus();
				return false;
			}
			else if(!document.getElementById("cmb_scheme_type").value || document.getElementById("cmb_scheme_type").value==0)
			{
				alert("Please Select Scheme Type");
				document.getElementById("cmb_scheme_type").focus();
				return false;
			}
			else if(!document.getElementById("sel_scheme").value || document.getElementById("sel_scheme").value==0)
			{
				alert("Please Select Scheme");
				document.getElementById("sel_scheme").focus();
				return false;
			}
			else if(!document.getElementById("txt_amount").value.trim())
			{
				alert("Please Enter Amount");
				document.getElementById("txt_amount").focus();
				return false;
			}
			else
			{
				var val = show_confirm(btnvlue);
				if(val==true)
				{
					return true;
				}
				else
				{
					return false;
				}
			}
		}
		
		function show_confirm(button_name)
		{
			if(button_name == "Save")
				var r=confirm("Do you want to Save ..?");
			else if(button_name == "Update")
				var r=confirm("Do you want to Update ..?");
			else if(button_name == "Delete")
				var r=confirm("Do you want to Delete ..?");
			if (r==true)
				return true;
			else
				return false;
		}
		
		function loadEdit(edit_id)
		{
			window.location.href='scheme_amount_receipt.php?edit_id='+edit_id;
		}
		
		function confirmDelete(id)
		{
			if(confirm("Do you want to Delete this record?"))
			{
				document.getElementById("txt_id").value=id;
				document.getElementById("butn_delete").click();
			}
		}
		
		function checkCancelFlag()
		{
			if(document.getElementById("chk_cancel_flag").checked)
			{
				document.getElementById("txt_cancel_reason").disabled=false;
			}
			else
			{
				document.getElementById("txt_cancel_reason").disabled=true;
				document.getElementById("txt_cancel_reason").value="";
			}
		}
	</script>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	</style>
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
</head>
<body>
<?php
	MasterPageHeader("../");
?>
<br><br><br><br>
<form id="frm" name="frm" method="post" action="">
	<input type="hidden" name="txt_id" id="txt_id" value="<?php echo isset($id) ? $id : ''; ?>">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="delval" id="delval" value="<?php print($delfunc)?>">
	<input type="submit" name="butn_delete" id="butn_delete" value="Delete" style="display:none;">
	<?php
	if($flagfunc)
	{
	?>
		<table width="89%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
			<tr class="headerrow">
				<td align="center"><b>Scheme Amount Receipt Details</b></td>
			</tr>
			<tr>
				<td>
					<fieldset class="fieldsetnew">
						<table width="100%">
							<tr>
								<td colspan="6"><legend>Scheme Amount Receipt Details</legend></td>
							</tr>
							<tr>
								<td width="20%" align="left">Date <span class="mandatory">*</span></td>
								<td width="3%">:</td>
								<td width="30%">
									<input type="text" name="txt_date" id="txt_date" class="textboxsmall1" 
										onKeyPress="return numeric(event);" onChange="checkDate(this)" 
										value="<?php echo isset($effective_date) ? $effective_date : $curnt_date; ?>" 
										autofocus="autofocus" maxlength="10">
									<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
									<script type="text/javascript">
									Calendar.setup({
										inputField : "txt_date",
										ifFormat : "%d/%m/%Y",
										button : "cal1"
									}); 
									</script>
								</td>
								<td width="20%" align="left">Scheme Type <span class="mandatory">*</span></td>
								<td width="3%">:</td>
								<td width="24%">
									<select name="cmb_scheme_type" id="cmb_scheme_type" class="combo_small">
										<option value="0">--Select Type--</option>
										<option value="1" <?php echo (isset($scheme_type) && $scheme_type=='1') ? 'selected' : ''; ?>>Local Purchase</option>
										<option value="2" <?php echo (isset($scheme_type) && $scheme_type=='2') ? 'selected' : ''; ?>>Poor Patient</option>
									</select>
								</td>
							</tr>
							<tr>
								<td align="left">Scheme <span class="mandatory">*</span></td>
								<td>:</td>
								<td>
									<select name="sel_scheme" id="sel_scheme" class="combo_small">
										<option value="0" <?php echo (!$scheme_id || $scheme_id==0) ? 'selected' : ''; ?>>--Select--</option>
										<?php
											// Query to fetch options from the database - exclude MEDISEP (47) for new entries
											$selected_scheme = intval($scheme_id);
											$query = "SELECT customer_index, cname FROM parameter.lp_customer_m WHERE customer_index IS NOT NULL AND customer_index != 47 ORDER BY list";
											$result = pg_query($conn, $query);
											$scheme_found = false;
											if($result) {
												while ($row = pg_fetch_assoc($result)) {
													// Compare both as integers to avoid type mismatch
													$row_value = intval($row['customer_index']);
													$selected = ($selected_scheme > 0 && $selected_scheme == $row_value) ? 'selected' : '';
													if($selected) $scheme_found = true;
													echo "<option value=\"{$row['customer_index']}\" $selected>{$row['cname']}</option>";
												}
											}
											// If editing with MEDISEP (47), add it to the dropdown
											if($selected_scheme == 47) {
												$medisep_check = pg_query($conn, "SELECT customer_index, cname FROM parameter.lp_customer_m WHERE customer_index = 47");
												if($medisep_check && pg_num_rows($medisep_check) > 0) {
													$medisep_row = pg_fetch_assoc($medisep_check);
													$medisep_selected = 'selected';
													echo "<option value=\"47\" $medisep_selected>{$medisep_row['cname']}</option>";
												}
											}
										?>
									</select>
								</td>
								<td align="left">Amount <span class="mandatory">*</span></td>
								<td>:</td>
								<td>
									<input type="text" name="txt_amount" id="txt_amount" value="<?php echo isset($amount) ? $amount : ''; ?>" 
										class="txtbox" onpaste="return false" 
										onKeyPress="return FloatChecknew(event,this.value);" 
										onBlur="return stringchknum(this.value,this.id);" maxlength="10">
								</td>
							</tr>
							<tr>
								<td align="left">Remarks</td>
								<td>:</td>
								<td colspan="4">
									<textarea name="remark_txt" id="remark_txt" maxlength="200" cols="60" rows="3"><?php echo isset($remarks) ? $remarks : ''; ?></textarea>
								</td>
							</tr>
							<tr>
								<td align="left">Cancel Flag</td>
								<td>:</td>
								<td>
									<input type="checkbox" name="chk_cancel_flag" id="chk_cancel_flag" 
										value="1" <?php echo (isset($cancel_flag) && $cancel_flag==1) ? 'checked' : ''; ?> 
										onChange="checkCancelFlag();">
								</td>
								<td align="left">Cancel Reason</td>
								<td>:</td>
								<td>
									<input type="text" name="txt_cancel_reason" id="txt_cancel_reason" 
										value="<?php echo isset($cancel_reason) ? $cancel_reason : ''; ?>" 
										class="txtbox" maxlength="100" 
										<?php echo (!isset($cancel_flag) || $cancel_flag==0) ? 'disabled' : ''; ?>>
								</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td></td>
								<td align="right">
									<?php if($edit_id && $updatefunc==1) { ?>
										<input type="submit" name="butn_save" id="butn_save" value="Update" class="button1m" onClick="return fullvalid(this.id);"/>
									<?php } else if($savefunc==1) { ?>
										<input type="submit" name="butn_save" id="butn_save" value="Save" class="button1m" onClick="return fullvalid(this.id);"/>
									<?php } else { ?>
										<input type="submit" name="butn_save" id="butn_save" value="Save" class="button1" disabled/>
									<?php } ?>
								</td>
								<td align="left">
									<input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"/>
								</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
						</table>
					</fieldset>
				</td>
			</tr>
		</table>
	</form>
	<table width="90%" align="center">
		<tr>
			<td>
				<table id="scheme_amount_receipt_grid" class="display compact" cellspacing="0" width="100%">
					<thead>
						<tr>
							<th width="5%" align="left">ID</th>
							<th width="15%" align="left">Date</th>
							<th width="15%" align="left">Scheme Type</th>
							<th width="20%" align="left">Scheme</th>
							<th width="12%" align="left">Amount</th>
							<th width="18%" align="left">Remarks</th>
							<th width="5%" align="left">Cancel</th>
							<th width="10%" align="left">Actions</th>
						</tr>
					</thead>
					<tfoot>
						<tr>
							<th align="left">ID</th>
							<th align="left">Date</th>
							<th align="left">Scheme Type</th>
							<th align="left">Scheme</th>
							<th align="left">Amount</th>
							<th align="left">Remarks</th>
							<th align="left">Cancel</th>
							<th align="left">Actions</th>
						</tr>
					</tfoot>
				</table>
			</td>
		</tr>
	</table>
	
	<script type="text/javascript">
		$(document).ready(function(){
			$('#scheme_amount_receipt_grid').DataTable({
				"order": [ 0, 'desc' ],
				"processing": true,
				"serverSide": true,
				"columnDefs": [{ "orderable": false, "searchable": false, "targets": 7 }],
				"sAjaxSource": "scheme_amount_receipt_grid.php"
			});
			
			$('#scheme_amount_receipt_grid thead').css({
				'cursor':'pointer',
				'font-size':'small'
			});
			$('#scheme_amount_receipt_grid tbody,tfoot').css({
				'font-size':'small'
			});
		});
	</script>
	<?php 
	}
	else
	{
		print("<script>alert('Not Sufficient Privilege!!');</script>");
	}
	?>
</body>
</html>

