<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Refund/daily_expence_ajax.js");
	include("../Counter/edit_color_change.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$edate=getdbdate($curnt_date);
	$cur_userid=getCurUserId();
	$CurUsId=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role']; 
	$encripted_menuidies=$_REQUEST['pstr']; 
	//$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$flagfunc=1;
	$sel_amnt="SELECT sum(amount) as amt FROM counter.refund_exp_d where edate='$edate'";//28-12-2016
										$result=pg_query($conn,$sel_amnt);
										if(pg_num_rows($result))
											 {
												 $row_val=pg_fetch_object($result);
												 $total_amount=$row_val->amt;
											}
	//$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	//$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	//$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	//$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	$savefunc=1;$updatefunc=1;
	/*echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;*/
if($_SERVER["REQUEST_METHOD"]=="POST")
{
		$beg_wrk="BEGIN WORK";
		$ret_wrk="ROLLBACK WORK";
		$com_wrk="COMMIT WORK";
		//echo $refno;
		$refund_exp_index = isset($_POST["txt_expense_index"]) && $_POST["txt_expense_index"] ?$_POST["txt_expense_index"] : '0';  
	    $edate=isset($_POST["txt_date"]) && $_POST["txt_date"] ?getdbdate( test_input($_POST["txt_date"])) : '0';  
		//$edate=getdbdate($edate);
		$sel_amnt="SELECT sum(amount) as amt FROM counter.refund_exp_d where edate='$edate'";//28-12-2016
										$result=pg_query($conn,$sel_amnt);
										if(pg_num_rows($result))
											 {
												 $row_val=pg_fetch_object($result);
												 $total_amount=$row_val->amt;
											}
					
											

		$amount=isset($_POST["txt_amount"]) && $_POST["txt_amount"] ? test_input($_POST["txt_amount"]) : '0';
		$remarks=isset($_POST["txt_remarks"]) && $_POST["txt_remarks"] ? test_input($_POST["txt_remarks"]) : '';
		//$total_amount=isset($_POST["txt_total"]) && $_POST["txt_total"] ? test_input($_POST["txt_total"]) : '0';
		$error = 1;
		pg_query($conn,$beg_wrk);
		if(isset($_POST['butn_save']) && $_POST['butn_save']=="Save")
		{
				//echo $invoice_date;
				if($edate && $amount && $remarks  )
				{
						
						
						$chk_row = ChekRowExist($conn,"refund_exp_index","counter.refund_exp_d","where edate='$edate' and amount='$amount'");
						if(!$chk_row){
								$fields=" edate, amount, remarks, userid";
								$values="'$edate', '$amount', '$remarks', '$cur_userid'";
								$msg_main=InsertQry($conn,"counter.refund_exp_d",$fields,$values);
		
								if($msg_main)
								{
										$error = 0;
										/*$sel_amnt="SELECT sum(amount) as amt FROM counter.refund_exp_d where edate='$edate'";
										$result=pg_query($conn,$sel_amnt);
										if(pg_num_rows($result))
											 {
												 $row_val=pg_fetch_object($result);
												 $total_amount=$row_val->amt;
											}*/
								}
								else
								{
										$error=1;
								}
						}
						else
						{
								$error = 1;
								msgalert("These Data Already Saved in this date!!!");
						}
						$activityflag=2;
						$activity_table_name='counter.refund_exp_d';
						$activity_table_index1=getmaximumvalue('refund_exp_index',$activity_table_name,'');
						$activity_table_index=$activity_table_index1-1;
						$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
						if($error==0 && $activityqry==1)
						{
								pg_query($conn,$com_wrk);
								$dis_msg="Daily Expense saved successfully";
								
						}
						else
						{
								$dis_msg="Operation Failed.";
						}
				}
				else
				{
						pg_query($conn,$ret_wrk);
						$dis_msg="Please correctly insert  all mandatory fields";
				}
				
		}
		else if($_POST['butn_save']=="Update"   )
		{
				if($edate && $amount && $remarks && $refund_exp_index  )
				{
						
						$chk_row = ChekRowExist($conn,"refund_exp_index","counter.refund_exp_d","where edate='$edate' and amount='$amount'");
						if(!$chk_row){
								$FieldValList="edate='$edate', amount='$amount', remarks='$remarks'";
								$msg_main=UpdateQry($conn,"counter.refund_exp_d",$FieldValList,"WHERE refund_exp_index='$refund_exp_index'");
								if($msg_main)
								{
										$error =0;
								}
								else
								{
										$error=1;
								}
						}
						else
						{
								$error = 1;
								msgalert("These Data Already Saved in this date!!!");
						}
						$activityflag=3;
						$activity_table_name='counter.refund_exp_d';
						$activity_table_index1=getmaximumvalue('refund_exp_index',$activity_table_name,'');
						$activity_table_index=$activity_table_index1-1;
						$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
						if($error==0 && $activityqry==1)
						{
								pg_query($conn,$com_wrk);
								$dis_msg="Daily Expense details Updated successfully";
						}
						
						else
						{
								pg_query($conn,$ret_wrk);
								$dis_msg="Operation Failed";
						}
						
				}
				else
				{
						pg_query($conn,$ret_wrk);
						$dis_msg="Please correctly input all mandaratory fields";
				}
		}
		
		if($dis_msg )
		{
				msgalert($dis_msg);?>
				<meta http-equiv="refresh" content="0">
				<?php
		}
		
		
}
?>

<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Govt.Medical College Hospital</title>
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
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='daily_expence.php';
		}

		function fullvalid(btnid)
		{
			 if(!document.getElementById("txt_date").value.trim())
			{
				alert("Please select  expense  date");
				document.getElementById("txt_date").focus();
				return false;
			}
			else if(!document.getElementById("txt_amount").value.trim())
			{
				alert("Please Enter a Amount");
				document.getElementById("txt_amount").focus();
				return false;
			}
			else if(document.getElementById("txt_remarks").value==0)
			{
				alert("Please select amount receiving Person");
				document.getElementById("txt_remarks").focus();
				return false;
			}
			/*else 
			{
					return confirm("Are you sure to want Transfer");
			}*/
			else 
			{
					
					var proceed=confirm("Do you want to Save");
					if(proceed==true)
					{
							return true;
					}
					else
					return false;
			}
			
			
			
		}

		
		function go_print()
			{
					var expense_index=document.getElementById("txt_expense_index").value;
					if(expense_index)
					window.open ('daily_expense_pdf.php?expense_index='+expense_index);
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
	<?php
	if($flagfunc)
	{
	?>
	<form id="frm" name="frm" method="post" action="<?php //echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" >
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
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
	
	<input type="hidden" name="txt_expense_index" id="txt_expense_index" value="">
    <input type="hidden" name="img_id" id="img_id" value="">
	<table width="89%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td align="center"><b>Daily Expense Details </b></td>
		</tr>
		<tr>
		<td >
		          <fieldset  class="fieldsetnew1" >
		        <table width="716" height="205" >
                  <tr>
                    <td colspan="3" ><legend>Daily Expense Details</legend>
                        </td>
                  </tr>
                  <tr>
                    <td width="139" align="left">Date<span class="mandatory">*</span></td>
                    <td width="15">:</td>
                    <td ><input type="text" name="txt_date" id="txt_date" value="<?php echo $curnt_date;?>"  class="txtbox"  maxlength="10">
                        <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
                        <script type="text/javascript">
				Calendar.setup({
				inputField : "txt_date",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			          </script></td>
                  </tr>
                  <tr>
                    <td  align="left">Amount<span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><input type="text" name="txt_amount" id="txt_amount" value=""  class="txtbox" onChange="return stringchknum(txt_amount)"  maxlength="10">
                       </td>
                  </tr>
                  <tr>
                    <td  align="left"> Remarks <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><input type="text" name="txt_remarks" id="txt_remarks" class="txtbox"  maxlength="50"/></td>
                  </tr>
				  
				  <tr>
                    <td  align="left"> Total</td>
                    <td >:</td>
                    <td>
					<?php
					$sel_amnt="SELECT sum(amount) as amt FROM counter.refund_exp_d where edate='$edate'";//28-12-2016
										$result=pg_query($conn,$sel_amnt);
										if(pg_num_rows($result))
											 {
												 $row_val=pg_fetch_object($result);
												 $total_amount=$row_val->amt;
											}
					?>
					<input type="text" name="txt_total" id="txt_total" class="txtbox"  maxlength="50"  value="<?php echo  $total_amount ?>" readonly/></td>
                  </tr>
				  
				  
				  
                  <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td align="right"><div align="left">
					  <input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>/>
					  <input type="button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style="display:none "/>					
					  <input type="reset" name="butn_clear" id="butn_clear"  class="button1m" value="Clear" onClick="return resetall();"/>
                    </div></td>
                  </tr>
                                                                    </table>
		          </fieldset>
         </td>
   </tr>
		</table>
</form>
		<table width="90%" align="center">
		<tr>
			<td ><table id="daily_expence_grid"  class="display compact"   width="100%" >
	<thead>
	  <tr >
		<th >Expense Date </th>
		<th >Amount</th>
		<th  >Remarks</th>
		<th >Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >Expense Date </th>
		<th >Amount</th>
		<th >Remarks</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table></td>
		</tr>
		</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#daily_expence_grid').DataTable({
					 "order": [ 0, 'desc' ],
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 3 }],
					"sAjaxSource": "daily_expence_grid.php"
				});
				
		  		$('#daily_expence_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#daily_expence_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
	
</body>
</html>
