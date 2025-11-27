<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("../Refund/cash_receipt_ajax.js");
	include("../Counter/edit_color_change.js");

	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$cur_userid=getCurUserId();
	$receipt_id = getReceiptId($conn);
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
	$encripted_menuidies=$_SESSION['pster_cash_rcpt'];
	$_SESSION['pster_cash_rcpt']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
if($_SERVER["REQUEST_METHOD"]=="POST")
{
		$beg_wrk="BEGIN WORK";
		$ret_wrk="ROLLBACK WORK";
		$com_wrk="COMMIT WORK";
		
		
		$rdate= isset($_POST["txt_date"]) && $_POST["txt_date"] ?getdbdate( test_input($_POST["txt_date"])) : '0';
		$amount=isset($_POST["txt_received_amt"]) && $_POST["txt_received_amt"] ? test_input($_POST["txt_received_amt"]) : '0';
		$refno=isset($_POST["cmb_issue_ref"]) && $_POST["cmb_issue_ref"] ? test_input($_POST["cmb_issue_ref"]) : '0';
		$userid=$cur_userid;
		$error=0;
		pg_query($conn,$beg_wrk);
		if(isset($_POST['butn_save']) && $_POST['butn_save']=="Save"   )
		{
				//echo $invoice_date;
				if($receipt_id && $rdate && $refno && $amount )
				{
						$fields="rdate, amount, refno, receipt_id, userid";
						$values="'$rdate', '$amount', '$refno', '$receipt_id', '$userid'";
						$msg_main=InsertQry($conn,"accounts.cash_to_refund_d",$fields,$values);
						print("hi".$msg_main);
						if($msg_main){
							$updt= UpdateQry($conn,"accounts.daily_expense_d","status = 'C'","where refno= '$refno'");
							if($updt){
								$error = 0;
							}
							else
							{
								$error=1;
							}
						}
						else{
								$error=1;
						}
						$activityflag=2;
						$activity_table_name='accounts.cash_to_refund_d';
						$activity_table_index1=getmaximumvalue('refno_index',$activity_table_name,'');
						$activity_table_index=$activity_table_index1-1;
						$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
						if($error==0 && $activityqry==1)
						{
								pg_query($conn,$com_wrk);
								$dis_msg="Cash receipted successfully";
						}
						else 
						{
								pg_query($conn,$ret_wrk);
								$dis_msg="Operation Failed.";
						}
				}
				else
				{
						pg_query($conn,$ret_wrk);
						$dis_msg="Please correctly insert  all mandatory fields";
				}
				
		}
		
		
		if($dis_msg )
		{
				msgalert($dis_msg);?>
				<script>window.parent.location.href='cash_receipt.php';</script><?php 
		}
		
		
}
$receipt_id = getReceiptId($conn);
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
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
			window.parent.location.href='cash_receipt.php';
		}

		function fullvalid(btnid)
		{
			if(!document.getElementById("txt_date").value.trim())
			{
				alert("Please enter a received date");
				document.getElementById("txt_date").focus();
				return false;
			}
			else if(document.getElementById("cmb_issue_ref").value==0)
			{
				alert("Please select refund Issue Ref. No.");
				document.getElementById("cmb_issue_ref").focus();
				return false;
			}
			else if(!document.getElementById("txt_received_amt").value.trim())
			{
				alert("Please Enter the received amount");
				document.getElementById("txt_received_amt").focus();
				return false;
			}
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
					var txt_receive_index=document.getElementById("txt_receive_index").value;
					if(txt_receive_index)
					window.open ('cash_receipt_pdf.php?receipt_index='+txt_receive_index);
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
	<form id="frm" name="frm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" >
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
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
	
	<input type="hidden" name="txt_receive_index" id="txt_receive_index" value="">
    <input type="hidden" name="img_id" id="img_id" value="">
    <table width="89%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td align="center"><b>Details of Cash Receipt From Main Cash </b></td>
		</tr>
		<tr>
		<td >
		          <fieldset  class="fieldsetnew" >
		        <table width="799" height="205" >
                  <tr>
                    <td colspan="6" ><legend>Cash Receipt Details</legend>
                    </td>
                  </tr>
                  <tr>
                    <td width="193" align="left">Receipt. No <span class="mandatory">*</span></td>
                    <td width="9">:</td>
                    <td width="262" ><input type="text" name="txt_ref_no" id="txt_ref_no" class="txtbox" value="<?php echo $receipt_id;?>"  maxlength="20" autofocus="autofocus" readonly="true" ></td>
                    <td width="105" align="left"> Date <span class="mandatory">*</span></td>
                    <td width="14" >:</td>
                    <td width="219" ><input type="text" name="txt_date" id="txt_date" value="<?php echo $curnt_date;?>" onBlur="checkDate(this);" class="txtbox"  maxlength="10">                        <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                        <script type="text/javascript">
				Calendar.setup({
				inputField : "txt_inv_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			          </script></td></tr>
                  <tr>
                    <td colspan="6"  align="left"><fieldset class="fieldsetnew">
					<table width="670">
					<tr>
					  <td colspan="6"  align="left"><legend>Issue Details</legend></td>
					  </tr>
					<tr>
                    <td width="99"  align="left">Issue Ref. No. <span class="mandatory">*</span></td>
                    <td width="3" >:</td>
                    <td width="190" ><select name="cmb_issue_ref" id="cmb_issue_ref" onChange="load_details('LoadRefundIssue',this.value);">
					<option value="0">--Select Ref. No.--</option>
					<?php
					$SelQ="select refno,edate from accounts.daily_expense_d where status = 'P'  and etype ='Refund'  order by  edate desc";
					$ExcQry=pg_query($conn,$SelQ);
					while($rsltRws=pg_fetch_object($ExcQry))
					{
					
					    $Selrefno=$rsltRws->refno;
						$refDate=$rsltRws->edate;
						if($refDate) $refDatedisp=getdisplaydate($refDate);
						$SelDesc="$Selrefno  $refDatedisp";
						if($Selrefno==$refno)
						print("<option value=\"$Selrefno\" selected=\"selected\">$SelDesc</option>");
						else
						print("<option value=\"$Selrefno\">$SelDesc</option>");
					}
					
					// LoadCombo($conn,"accounts.daily_expense_d" ,"refno" ,"refno",$refno,"where status = 'P'  and etype ='Refund'  order by  edate desc");
					 ?>
                    </select> 
					<input name="txt_issue_ref" class="txtbox" id="txt_issue_ref" type="text" readonly="true" style="display:none">                     
                     </td>
					  <td width="99"  align="left">Issue Date </td>
                      <td width="3" >:</td>
                    <td width="190" ><input type="text" name="issue_date" id="issue_date" value="" readonly="true"></td>
                  </tr>
                  <tr>
                    <td  align="left"> Person Taken. </td>
                    <td >:</td>
                    <td ><input type="text" name="txt_person" id="txt_person" class="txtbox"  maxlength="20" readonly="true"/></td>
                    <td  align="left"> Amount </td>
                    <td >:</td>
                    <td ><input type="text" name="txt_amount" id="txt_amount" class="txtbox"  maxlength="20"/>
                    </td>
                  </tr>
					</table>
					</fieldset></td>
                  </tr>
				  
                  
                  <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td align="right">&nbsp;</td>
                    <td align="left">Received Amount </td>
                    <td>&nbsp;</td>
                    <td ><input type="text" name="txt_received_amt" id="txt_received_amt" class="txtbox"  maxlength="20" readonly="true"/>
                    </td>
                  </tr>
                  <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td align="right">&nbsp;</td>
                    <td align="left">&nbsp;</td>
                    <td>&nbsp;</td>
                    <td >&nbsp;</td>
                  </tr>
                  <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td align="right"><input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>/>
					<input type="button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style="display:none "/></td>
                    <td align="left"><input type="reset" name="butn_clear" class="button1m" id="butn_clear" value="Clear" onClick="return resetall();"/></td>
                    <td>&nbsp;</td>
                    <td >&nbsp;</td>
                  </tr>
                  </table>
		          </fieldset>
         </td>
   </tr>
	  </table>
</form>
		<table width="90%" align="center">
		<tr>
			<td ><table id="cash_receipt_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th >Receipt Number</th>
		<th >Receipt Date</th>
		<th >Issue Ref. No.</th>
		<th > Received Amount</th>
		<th>Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >Receipt Number</th>
		<th >Receipt Date</th>
		<th >Issue Ref. No.</th>
		<th >Received Amount</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table></td>
		</tr>
		</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#cash_receipt_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 4 }],
					"sAjaxSource": "cash_receipt_grid.php"
				});
				
		  		$('#cash_receipt_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#cash_receipt_grid tbody,tfoot').css(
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
<?php 
function getReceiptId($conn)
{
		if($conn)
		{
				$unique_ref_qry = pg_query($conn,"select receipt_id  from accounts.cash_to_refund_d order by to_number(receipt_id,'999999999999999999999999999999') desc limit 1");
				if(pg_num_rows($unique_ref_qry))
				{
						if($ref_row = pg_fetch_object($unique_ref_qry))
						{
								$receipt_id = $ref_row -> receipt_id;
								$ref_arr =  split("/",$receipt_id);
								$ref_arr [1]=$ref_arr [1]+1 ;
								$rec_id = "RCT/".$ref_arr[1];
						}
				}
				else
				{
						//echo  $etype;
						$rec_id ="RCT/1";
				}
				return $rec_id;
		}
		
}?>