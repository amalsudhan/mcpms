<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("adjust_edit_ajax.js");
	$conn=dbconnect();
	$user_offtype_id=$_SESSION['office_type'];
	//$counter_index = $_SESSION['counter_id'];
	$officeid=$_SESSION['office_id'];
	//echo "office".$officeid;
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$curnt_date=date('d/m/Y');
	$cur_userid=getCurUserId();
	$CurUsId=getCurUserId();
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	//print "value of se===".$_SESSION['pstr']=$encripted_menuidies;
	$activitytime=date('H:i:s');
	$activitydate=date('Y-m-d');
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_cancel'];
	$_SESSION['pster_cancel']=$encripted_menuidies;
	$delfunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,4);//delete
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid); 
	
	//echo "cur_userid=".$cur_userid."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."delfunc=".$delfunc;
	if($_SERVER['REQUEST_METHOD']=="POST")
	{
			$beg_wrk="BEGIN WORK";
			$ret_wrk="ROLLBACK WORK";
			$com_wrk="COMMIT WORK";
			//print "val====".$encripted_menuidies=$_SESSION['pstr'];
			////////////////////////////////////////$counter_index = isset($_POST['cmb_counter']) && $_POST['cmb_counter'] ?test_input($_POST['cmb_counter'] ):'0';
			///////////////////////////////////////$counter_id =  getAfield($conn,"counter_id","parameter.counter_m","where counter_index = $counter_index");
			$invoice_number = isset($_POST['txt_billno']) && $_POST['txt_billno'] ?test_input($_POST['txt_billno'] ):'0';
			$invoice_index = isset($_POST['invoice_index']) && $_POST['invoice_index'] ?test_input($_POST['invoice_index']) :"";
			$adj_amount = isset($_POST['adj_amount']) && $_POST['adj_amount'] ?test_input($_POST['adj_amount']) :"";
			
			if(isset($_POST['butn_update']) && $_POST['butn_update'] == "Update"  )
			{
					$error = 0;
					//pg_query ($conn, $beg_wrk);
					if($invoice_number && $invoice_index && $adj_amount)
					{// echo "invoice_number ".$invoice_number ;
					//echo "invoice_index ".$invoice_index ;
					//echo "reason ".$reason ;
					//$fields4=$reason;
					/*$sale_cnt_updt = UpdateQry($conn,"godown.purchase_invoice_m","$reason","WHERE invoice_index = '$invoice_index' ");
					
														if($sale_cnt_updt)
																$error = 0;
														else
														{
																$error = 1;
																break;
														}*/
					 $result=pg_query($conn,"UPDATE godown.purchase_invoice_m SET  adj_amount='$adj_amount' WHERE invoice_index='$invoice_index'");
									 if (!$result)
									 {
									$dis_msg= "Update failed!!";
									}
									else
									{
									//$dis_msg= "Update successfull;";
			print("<script>alert('Updated successfully !!!'); window.parent.location.href='adjust_edit.php';</script>");

									} 
					}
					else
					{
							$dis_msg = "Please correctly insert all mandatory input fields";
							
					}
							
			}
			
			if($dis_msg)
			msgalert($dis_msg);
	}////////////($_SERVER method if//////////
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

	<!-- <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script> -->
	
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<script>
	/*function loadbill()
	{
	$(function() {
		$( "#txt_billno" ).autocomplete({
		source: 'counter_sales_cancel_search.php?counter_id='+document.getElementById('cmb_counter').value,
		minLength: 1
		});
		
	});
	}*/
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////                                                     For  Counter Setting And  BillNo Box Enabling                                                    ///////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		function counter_setting(element)
		{
				if(element.value !=  0)
				{
						document.getElementById('txt_billno').value = "";
						document.getElementById('txt_billno').disabled = false;
						
				}
				else
				{
						document.getElementById('txt_billno').value = "";
						document.getElementById('txt_billno').disabled = true;
				}
				
		}
		function fullvalid(btnid)
		{
				/*if(document.getElementById('cmb_counter').value == 0)
				{
						alert("Please choose a counter  !!");
						document.getElementById('cmb_counter').focus();
						return false;
				}*/
			 if(!document.getElementById('txt_billno').value.trim())
				{
						alert("Please Enter The Invoice Number !!");
						document.getElementById('txt_billno').focus();
						return false;
				}
				else if(document.getElementById('reason').value=="")
				{
						alert("Please Enter the Reason !!");
						document.getElementById('reason').focus();
						return false;
				}
				else 
				return true;
		}
		
		
		function adjust()
		{
		//alert ("haii");
		var invoice_amount=document.getElementById('invoice_amount').value;
		var adj_amount=document.getElementById('adj_amount').value;		
		var Payable_amount=parseFloat(invoice_amount)-parseFloat(adj_amount);
		document.getElementById('Payable_amount').value=Payable_amount.toFixed(2);
		}
		
		/*function resetall()
		{
			window.parent.location.href='counter_sales_cancel.php';
		}*/
		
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
	<form id="frm" name="frm" method="post"   >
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
	

	<table width="100%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
      <tr class="headerrow">
        <td colspan="6" align="center"><b>Change Adjusted Amount  </b></td>
      </tr>
      <tr>
        <td height="299" colspan="4" align="center" ><fieldset  class="fieldsetnew1" >
          <table width="100%" height="247"  align="center">
            <tr></tr>
            <tr>
              <td width="19%"  align="right"><p>Invoice No. <span class="mandatory">*</span></p></td>
              <td width="28%" nowrap="nowrap" ><input name="txt_billno" id="txt_billno" type="text"  autocomplete="off" size="50" maxlength="50"    onChange="return load_details('LoadBillDate');">
                  <input name="invoice_index" id="invoice_index" type="hidden"  autocomplete="off" size="50" maxlength="50" >
                  <!--onKeyUP="load_details('BillNoAutoComplete');" -->
              </td>
              <td width="4%" >&nbsp;</td>
            </tr>
            <tr> </tr>
			
			 <tr>
              <td colspan="3" align="right"><span class="tdtr1s"><b> Invoice Amount:</b><span class="mandatory">*</span></span></td>
              <td colspan="3"><span class="tdtr1s">
                <input type="text"  name="invoice_amount" id="invoice_amount" cols="30" rows="5"readonly >
              </span>          
            </tr>
			
			
			
			
            <tr>
              <td colspan="3" align="right"><span class="tdtr1s"><b> Adjusted Amount </b><span class="mandatory">*</span></span></td>
              <td colspan="3"><span class="tdtr1s">
                <input type="text"  name="adj_amount" id="adj_amount"  onChange="return adjust();" cols="30" rows="5" >
              </span>          
            </tr>
			
			<tr>
              <td colspan="3" align="right"><span class="tdtr1s"><b> Payable Amount:</b><span class="mandatory">*</span></span></td>
              <td colspan="3"><span class="tdtr1s">
                <input type="text"  name="Payable_amount" id="Payable_amount" cols="30" rows="5" readonly >
              </span>          
            </tr>
			
			
			
			
            <tr>
              <td>&nbsp;</td>
              <td></td>
              <td align="right">&nbsp;</td>
              <td width="30%" align="left">&nbsp;</td>
              <td width="10%">&nbsp;</td>
              <td width="9%"></td>
            </tr>
        </table>
        </fieldset></td>
      </tr>
      <tr>
       
        <td colspan="3" width="36%" align="right"><input type="submit" name="butn_update" id="butn_update" value="Update" onClick="return fullvalid();" <?php if($delfunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>/></td>
        <td colspan="3" width="40%" align="left"><input type="reset" class="button1m" name="butn_clear" id="butn_clear" value="Clear" onClick="return resetall();"/></td>

      </tr>
    </table>
	</form>
		
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#refund_item_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 4 }],
					"sAjaxSource": "refund_items_grid.php"
				});
				
		  		$('#refund_item_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#refund_item_grid tbody,tfoot').css(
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
