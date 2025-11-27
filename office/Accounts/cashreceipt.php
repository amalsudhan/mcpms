<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../Accounts/mcpmscheque.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");
	
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$CurUsId=getCurUserId();
	$today = date("Y-m-d H:i:s");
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
	$_SESSION['menuidcash']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuidcash'];
	 $flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve

 /*************************************************************************/
 function getnextrefid($conn)
	{
	
	$counter_id=getAfield($conn,"receipt_id ","accounts.cash_to_office_d","order by to_number(receipt_id ,'9999999999999999999999999') 
	desc limit 1");
	$id=explode("/", $counter_id);
	$nxtid=$id[1]+1;
	$nxt_isu_id='RCT/'.$nxtid;
	return($nxt_isu_id);
	}
	
  $nextid=getnextrefid($conn);
 /********************************************/
	  $rdate=isset($_POST["txt_date"]) && $_POST["txt_date"] ?getdbdate( test_input($_POST["txt_date"])) : '';
	  $curnt_date1=date('Y-m-d');
	  $amount=isset($_POST["txt_amount"]) && $_POST["txt_amount"] ? test_input($_POST["txt_amount"]) : '0';
	  $ref_id=isset($_POST["ref_num"]) && $_POST["ref_num"] ? test_input($_POST["ref_num"]) : '';
	  
	  $refno=isset($_POST["cmb_issue_ref"]) && $_POST["cmb_issue_ref"] ? test_input($_POST["cmb_issue_ref"]) : '';
	
 /********************************************/
 if(isset($_POST['butn_save']) && $_POST['butn_save']=="Save"   )
 {
	$refnum=getAfield($conn,"refno","accounts.daily_expense_d","where expense_index=$refno");	
	$fields="rdate,amount,refno,receipt_id,userid,created";
	$values="'$rdate','$amount','$refnum','$ref_id','$CurUsId','$curnt_date1'";
	$msg_main=InsertQry($conn,"accounts.cash_to_office_d",$fields,$values);
    if($msg_main)
    {
	    $updt= UpdateQry($conn,"accounts.daily_expense_d","status = 'C'","where refno= '$refnum'");
		if($updt)
		{
		  print("<script>alert('Receipt Details saved successfully'); window.parent.location.href='cashreceipt.php';</script>");

		}
		else
		{
		 print("<script>alert('Receipt Details save  Operation Failed'); window.parent.location.href='cashreceipt.php';</script>");

		}
	}
	else
	{
		print("<script>alert('Receipt Details save  Operation Failed'); window.parent.location.href='cashreceipt.php';</script>");

	}
	$activityflag=3;
	$activity_table_name='accounts.cash_to_office_d';
	$activity_table_index1=getmaximumvalue('refno_index',$activity_table_name,'');
	$activity_table_index=$activity_table_index1-1;
	$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				
}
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
	<script type="text/javascript">
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='cashreceipt.php';
		}
	/*******************************************/
		function go_print()
			{
					var txt_receive_index=document.getElementById("txt_receive_index").value;
					if(txt_receive_index)
					window.open ('print_receipt.php?receipt_index='+txt_receive_index);
			}
	/*******************************************/
			function fullvalid(btnid)
			{
			    var btnvlue=document.getElementById(btnid).value;
				var amt1=document.getElementById("txt_amountissue").value;
				var amt2=document.getElementById("txt_amount").value;
				var issue=document.getElementById("cmb_issue_ref").value;
				
			   if(issue==0)
			   {
			   	 alert('Please  select  Issue Ref. No. ');
				 return false;
			   }
			   else  if(!document.getElementById("txt_amount").value)
			   {
			   	 alert('Please  Enter Reciept Amount');
				 document.getElementById("txt_amount").focus;
				 return false;
			   
			   }
			   else  if(parseFloat(amt1)!=parseFloat(amt2))
			   {
				 alert('Receipt Amount Should  be equal to Amount');
				 return false;
			   }
			   else if(!document.getElementById("txt_date").value)
			   {
			   	 alert('Please  Enter Receipt Date');
				 document.getElementById("txt_date").focus;
				 return false;
			   
			   }
			   else
			   {
			  	   var  val = show_confirm(btnvlue);
		           if(val==true)
		           {
			         return true;
		            }
		           else
		            return false;
		       }
	}
/***************************************************************************/						
	function show_confirm(button_name)
	{
		if(button_name == "Save")
			var r=confirm("Do you want to Save Reciept Details ..?");
		else if(button_name == "Update")
			var r=confirm("Do you want to Update ..?");
		else if(button_name == "Approve")
			var r=confirm("Do you want to Approve ..?");
		if (r==true)
			return true;
		else
			return false;
	}
/***************************************************************************/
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
			<td align="center"><b> CASH RECEIPT FROM MAIN CASH</b></td>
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
                    <td colspan="6"  align="left"><fieldset class="fieldsetnew">
					<table width="670">
					<tr>
					  <td colspan="6"  align="left"><legend>Issue Details</legend></td>
					  </tr>
					<tr>
                    <td width="99"  align="left">Issue Ref. No. <span class="mandatory">*</span></td>
                    <td width="3" >:</td>
                    <td width="190" ><select name="cmb_issue_ref" id="cmb_issue_ref"  onChange="loadDetails();">
					<option value="0">--Select Ref. No.--</option>
					<?php  LoadCombomultiple($conn,"accounts.daily_expense_d","expense_index","refno","edate",'',"where etype='Petty' and status = 'P' order by expense_index DESC"); ?>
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
                    <td ><input type="text" name="txt_amountissue" id="txt_amountissue" class="txtbox"  maxlength="20"/>
                    </td>
                  </tr>
					</table>
					</fieldset></td>
                  </tr>
				  <tr>
                    <td colspan="6"  align="left"><fieldset class="fieldsetnew">
					<table width="670">
					<tr>
					  <td colspan="6"  align="left"><legend>Receipt Details</legend></td>
					  </tr>
					<tr>
                    <td width="99"  align="left">Receipt Ref. No.</td>
                    <td width="3" >:</td>
                    <td width="190" >
					<input type="text" name="ref_num" id="ref_num" value="<?php print($nextid); ?>" class="txtboxreadonly" maxlength="20" >                    
                     </td>
                  </tr>
				  <tr>
				  <td width="99"  align="left">Receipt Date  <span class="mandatory">*</span></td>
                      <td width="3" >:</td>
                    <td width="190" >
                    <input name="txt_date" type="text" id="txt_date" value="<?Php echo $curnt_date ?>"size="12" maxlength="10" onBlur="checkDate(this);"  onpaste="return false" onKeyPress="return numeric(event);">
						  <img src="../images/cal.gif" alt="" width="20" height="18" border="0" align="absmiddle" id="cal1"/> 
							<script type="text/javascript">
								Calendar.setup({
								inputField : "txt_date",
								ifFormat : "%d/%m/%Y",
								button : "cal1"
								}); 
							  </script></td></tr>
                  <tr>
                    <td  align="left"> Receipt Amount  <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><input type="text" name="txt_amount" id="txt_amount" class="txtbox"  maxlength="20"/></td>
                    
                  </tr>
					</table>
					</fieldset></td>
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
					 "order": [ 4, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 4 }],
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
