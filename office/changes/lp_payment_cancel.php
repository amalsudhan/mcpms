<?php
	if(!isset($_SESSION))  session_start();
	
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("lp_payment_ajax.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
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
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_lppaymnt'];
	$_SESSION['pster_lppaymnt']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=1;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
		
			$scheme = isset($_POST['sel_scheme']) && $_POST['sel_scheme'] ?test_input($_POST['sel_scheme'] ):'0';
			$counter_id =  getAfield($conn,"counter_id","parameter.counter_m","where counter_index = $counter_index");
			$frmbill = isset($_POST['txt_billno']) && $_POST['txt_billno'] ?test_input($_POST['txt_billno'] ):'';
			$tobill = isset($_POST['txt_billno1']) && $_POST['txt_billno1'] ?test_input($_POST['txt_billno1'] ):'';
			$cheque = isset($_POST['txt_num']) && $_POST['txt_num'] ?test_input($_POST['txt_num'] ):'0';
			$cheque_date1 = isset($_POST['cheque_date']) && $_POST['cheque_date'] ?test_input($_POST['cheque_date'] ):'';
			$cheque_date=getdbdate($cheque_date1);
			$amount = isset($_POST['txt_amount']) && $_POST['txt_amount'] ?test_input($_POST['txt_amount'] ):'0';
			$amount_re = isset($_POST['txt_amount_re']) && $_POST['txt_amount_re'] ?test_input($_POST['txt_amount_re'] ):'0';
			$userid = $cur_userid;
			$scheme_name=getAfield($conn,"cname","parameter.lp_customer_m","where customer_index=$scheme");
		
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
		$(function() {
		$( "#txt_billno" ).autocomplete({
		source: 'refund_items_bill_search.php',
		data : {"counter_name":$("#cmb_counter option:selected").text()},
		minLength: 1
		});
		
	});

		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='lp_payment_cancel.php';
		}
		

		function fullvalid(btnid)
		{
				if(document.getElementById('txt_billno').value == 0)
				{
						alert("Please Enter Cheque number  !!");
						document.getElementById('txt_billno').focus();
						return false;
				}
				
				else 
				return true;
		}
	function go_pdf(date1,date2,distributor)
		{
			
			window.open ('lp_payment_cancel_pdf.php');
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
	<form id="frm" name="frm" method="post" action=""  >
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
	<input type="hidden" name="product_num" id="product_num" value="" >
	<table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>LP PAYMENT CANCEL</b></td>
		</tr>
		<tr>
		<td colspan="4" >
		          <fieldset  class="fieldsetnew1" >
		        <table >
                  <tr>
                    <td ><legend>LP Payment Cancel</legend>
                        </td>
                  </tr>
                    <tr>
                    <td  align="right">Cheque No <span class="mandatory">*</span></td>
					
                    <td width="1%" >:</td>
                    <td width="14%" nowrap="nowrap" >
						<input name="txt_billno" id="txt_billno" type="text"  autocomplete="off" size="15" maxlength="50" value="<?php echo $frmbill; ?>" onChange="load_chqdetails(this.value);">
					</td>
					                    
            </tr>
			<tr>
			<td width="23%"></td>
			<td colspan="4">
			
			<!--<div id="disp" style="overflow-y:scroll; height:180; background-color:#FFFFFF; width:800px">-->
		
			<input type="hidden" name="txthidi" id="txthidi" value="<?php echo $i ?>">
			</div>
			</td>
			<td width="0%" valign="top"><div id="pdctdet" style="overflow:scroll; width:200; height:250px; font-family:Arial, Helvetica, sans-serif; font-size:12px; display:none; color:#993300;" ></div></td>
		</tr>
		<tr>
		<tr><td width="300" colspan="2"></td><td width="200" align="center">
					<div id="prev_det_box" style="display:block; 
					padding: 8px 20px 5px 
					border: 2px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;
					height:150px;  
					width: 100%;'" >
					</div></td></tr>
		</tr>
		</table>
    </fieldset></td>
    <td colspan="2"></td>
  	</tr>
	
		<tr>
			<td width="14%"></td>
			<td width="36%" align="right"><input type="submit" name="btn_save" id="btn_save" value="Cancel" onClick="return fullvalid();" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>></td>
			<td width="39%">
			<input type="reset" name="btn_clear" id="btn_clear" value="Clear" class="button1m" onClick="return resetall();"></td>
			<td width="1%"></td>
			<td width="10%"></td>
		</tr>
		
	</table>
	<table width="93%" align="center">
	<tr>
	<td width="71%"></td>
	<td width="19%"></td>
	<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
		onClick="go_pdf();">&nbsp;
		 </td>
</tr>
</table>
 <tr>
	<td>
	<table id="payment_cancel_grid" class="display"  cellspacing="0" width="100%" >
	 <thead>
	  <tr>
		<th width="18%" align="left">Cheque Date</th>
		<th width="18%" align="left">Cheque Number</th>
		<th width="18%" align="left">Amount</th>
			
	  </tr>
	 </thead>
	 <tfoot>
	  <tr>
		<th width="18%" align="left">Cheque Date</th>
		<th width="18%" align="left">Cheque Number</th>
		<th width="18%" align="left">Amount</th>
		</tr>
	</tfoot>
	</table>
<!--------------------------------------------------------------------------------------->
<script type="text/javascript">
	$(document).ready(
	function(){
	$('#payment_cancel_grid').DataTable({
	 "order": [ 1, 'desc' ],
	 "processing": true,
	 "serverSide": true,
	 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 2}],
	 "sAjaxSource": "lp_payment_cancel_grid.php"
	});
	$('#payment_cancel_grid thead').css(
	{
		'cursor':'pointer',
		'font-size':'small'
	}
	);
	$('#payment_cancel_grid tbody,tfoot').css(
	{
	  'font-size':'small'
	});
   });
</script>
<!--------------------------------------------------------------------------------------->

<?php
	
	if($_SERVER['REQUEST_METHOD']=="POST")
	{
	$beg_wrk="BEGIN WORK";
	$ret_wrk="ROLLBACK WORK";
	$com_wrk="COMMIT WORK";
	if($_POST['btn_save']=="Cancel")
	{
				$error = 0;
				pg_query ($conn, $beg_wrk);
				//$si=isset($_POST['txthidi']) && trim($_POST['txthidi'] )? $_POST['txthidi'] :'';
			
			if($frmbill)	
			{
						$chkrowexist=getAfield($conn,"total","counter.lp_payment_m","where cheque_no='$frmbill' and status='C'");
						/*if($chkrowexist)
							{
								print("<script>alert('Already Cancelled');</script>");
								//$error = 1;
							}
						*/
						$pay_stat=UpdateQry($conn,"counter.lp_payment_m","status='C'","WHERE cheque_no='$frmbill'");
						$error = 0;
						if($pay_stat)			
						{	
						$qry=pg_query($conn,"select * from counter.lp_payment_d where lp_index in (select lp_index from counter.lp_payment_m where cheque_no='$frmbill')");
												
						while($row=pg_fetch_object($qry))
						{
								$billno=$row->billno;
								$lp_index=$row->lp_index;
								$pay_stat_bill=UpdateQry($conn,"counter.sales_m","paystatus='1'","WHERE billno='$billno'");
								$del_qry=DeleteQry($conn,"counter.lp_payment_d","WHERE lp_index=$lp_index");
								$error = 0;
								
						}
						}
						
						else
							$error = 1;
							$activityflag=2;
							$activity_table_name='counter.lp_payment_m';
							$activity_table_index1=getmaximumvalue('cheque_no',$activity_table_name,'');
							$activity_table_index=$activity_table_index1-1;
							$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
						if($error == 1 )
						{
								pg_query($conn,$ret_wrk);
								//$dis_msg = "Operation Failed";
								print("<script>alert('Operation Failed'); window.parent.location.href='lp_payment_cancel.php';</script>");
						}
						
						else 
							{
							pg_query($conn,$com_wrk);
							//$dis_msg = "Successfully Saved!!!";
							print("<script>alert('Successfully Cancelled'); window.parent.location.href='lp_payment_cancel.php';</script>");
							
							}
				
				
			}
			
				else
				{
						$dis_msg = "Please correectly insert all mandatory input fields";
						
				}
			
		}
		if($dis_msg)
			msgalert($dis_msg);
	}
		
		
		
?>
				  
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
<?php 

?>