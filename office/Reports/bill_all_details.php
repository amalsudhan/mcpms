<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("bill_all_details_ajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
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
	///////////////////////////////////////////////////////for privilage/////////////////////////
    
	 $from_date=date("d/m/Y", strtotime("-1 month"));
	 $to_date=date('d/m/Y');
	 $dbfrmdate = getdbdate($from_date); 
	 $dbtodate = getdbdate($to_date);
	
	
		
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_porder'];
	$_SESSION['pster_porder']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=0;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	
	if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
	{}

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
	<script type="text/javascript" >
	function resetall()
		{
			window.parent.location.href='bill_all_details.php';
		}
		function fullvalid(btnid)
		{
			 if(!document.getElementById("billno").value)
			{
				alert("Please Enter  The Valid Billno");
				document.getElementById("billno").focus();
				return false;
			}
			else
			;
				return true;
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
	
	<style type="text/css"> 
	.thumbnail:hover {
    position:right;
    top:-25px;
    left:-35px;
    width:500px;
    height:auto;
    display:block;
    z-index:999;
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
	<?php
	$flagfunc=1;
	if($flagfunc)
	{
	?>
	<form name="frm" id="frm" action="post">
	
	
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>BILL DETAILS</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew"     >
		
		<table width="100% ">
			<tr>
				
		  		<td colspan="5" ><legend>Bill Number Details</legend>
				</td>
		 		 <td></td>
		  	</tr>
			
			<table border="0">
			<tr>
				<td width="10%" align="left"><label class="fontlabel">Bill Number </label></td>
				  <td width="1%">:</td>
				<td width="16%"><input type="text" name="billno" id="billno" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php if($billno) echo  $billno; ?>" onChange="return ajaxpagemcpms11('Load_product');"></td>
				<td width="16%"><input type="submit" name="butn_save" id="butn_save"  value="Show"  onClick="return fullvalid(this.id);" class="button1m">
												<input type="submit" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();">
												</td>
				<td>
				
				<table width="" height="100" bgcolor="#FFCCFF" align="right" class="" >
						<tr><td colspan="5" align="center"><font color="#663300"><b><u>Bill Basic Details</u></b></font></td></tr>
						<tr>
						</tr>
						<tr>
							<td width="13%"></td>
							<td width="25%" align="left" class="smallabel12">Bill Number</td>
							<td width="22%" id="tdintend" class="smallabel11"></td>
							<td width="25%" class="smallabel12" id="tdbillno" ></td>
							<td width="15%" id="tdorddate" class="smallabel11"></td>
						</tr>
						<tr>
							<td></td>
							<td width="25%" align="left" class="smallabel12">Bill date</td>
							<td id="" class="smallabel11"></td>
							<td  id="tdbill_date" ></td>
							<td class="smallabel11"></td>
						</tr>
						
						<tr>
							<td></td>
							<td width="25%" align="left" class="smallabel12">Bill Time</td>
							<td id="" class="smallabel11"></td>
							<td id="tdbill_time"></td>
							<td id="" class="smallabel11"></td>
						</tr>
						
						<tr>
							<td></td>
							<td width="25%" align="left" class="smallabel12">Counter Name</td>
							<td  class="smallabel11"></td>
							<td id="tdcounter_id" class="smallabel12"></td>
							<td id="" class="smallabel11"></td>
						</tr>
						<tr>
							<td></td>
							<td width="25%" align="left" class="smallabel12">Shift</td>
							<td class="smallabel11"></td>
							<td id="tdshift_value" class="smallabel12"></td>
							<td id="" class="smallabel11"></td>
						</tr>
						
						<tr>
							<td></td>
							<td width="25%" align="left" class="smallabel12">Patient Name</td>
							<td id="" class="smallabel11"></td>
							<td class="smallabel12" id="tdpatient" ></td>
							<td id="" class="smallabel11"></td>
						</tr>
						<tr>
							<td></td>
							<td width="25%" align="left" class="smallabel12">Doctor Name</td>
							<td id="" class="smallabel11"></td>
							<td class="smallabel12" id="tddoctor" ></td>
							<td id="" class="smallabel11"></td>
						</tr>
						<tr id="trdepartment">
							<td></td>
							<td width="25%" align="left" class="smallabel12">Department</td>
							<td id="" class="smallabel11"></td>
							<td class="smallabel12" id="tddepartment" ></td>
							<td id="" class="smallabel11"></td>
						</tr>
						<tr>
							<td></td>
							<td width="25%" align="left" class="smallabel12">User</td>
							<td id="" class="smallabel11"></td>
							<td class="smallabel12" id="tdemployeename" ></td>
							<td id="" class="smallabel11"></td>
						</tr>
						
						<tr id="trschemetype">
							<td></td>
							<td width="25%" align="left" class="smallabel12">Scheme Type</td>
							<td id="" class="smallabel11"></td>
							<td class="smallabel12" id="tdscheme_type" ></td>
							<td id="" class="smallabel11"></td>
						</tr>
						<tr id="trcname">
							<td></td>
							<td width="25%" align="left" class="smallabel12">Scheme Name</td>
							<td id="" class="smallabel11"></td>
							<td class="smallabel12" id="tdcname" ></td>
							<td id="" class="smallabel11"></td>
						</tr>
						<tr id="trcard_num">
							<td></td>
							<td width="25%" align="left" class="smallabel12">Card Number</td>
							<td id="" class="smallabel11"></td>
							<td class="smallabel12" id="tdcard_num" ></td>
							<td id="" class="smallabel11"></td>
						</tr>
						<tr id="trip_num">
							<td></td>
							<td width="25%" align="left" class="smallabel12">IP Number</td>
							<td id="" class="smallabel11"></td>
							<td class="smallabel12" id="tdip_num" ></td>
							<td id="" class="smallabel11"></td>
						</tr>
						
						<tr id="trpaystatus">
							<td></td>
							<td width="25%" align="left" class="smallabel12">Payment Status</td>
							<td id="" class="smallabel11"></td>
							<td class="smallabel12" id="tdpaystatus" ></td>
							<td id="" class="smallabel11"></td>
						</tr>
						<tr id="trchque_num">
							<td></td>
							<td width="25%" align="left" class="smallabel12">Cheque Number</td>
							<td id="" class="smallabel11"></td>
							<td class="smallabel12" id="tdchque_num" ></td>
							<td id="" class="smallabel11"></td>
						</tr>
						<tr id="trchque_dt">
							<td></td>
							<td width="25%" align="left" class="smallabel12">Cheque Date</td>
							<td id="" class="smallabel11"></td>
							<td class="smallabel12" id="tdchque_dt" ></td>
							<td id="" class="smallabel11"></td>
						</tr>

						
						
				</table>
				
				</td>
			
		    </tr>
		
   </table>
    </fieldset>
	</td>
	</table>
	
<table>
<td class="labels"><fieldset class="fieldsetnew">
	<table width="100%">
		<tr>
			<td colspan="2" ><legend>Bill Product Details</legend></td>
		</tr>
		
		<tr>
		<td colspan="">
			<table style="width:300px;table-layout:fixed;">
				<tr bgcolor="#7e94e5">
					    <td style="width:50px;word-wrap:break-word;">Sl.No.</td>
						<td style="width:250px;word-wrap:break-word;">Item Name</td>
						<td style="width:70px;word-wrap:break-word;">Type</td>
						<td style="width:100px;word-wrap:break-word;">Mfgr</td>
						<td style="width:100px;word-wrap:break-word;">Batch</td>
						<td style="width:60px;word-wrap:break-word;">Expiry</td>
						<td style="width:50px;word-wrap:break-word;">Qnty</td>
						<td style="width:80px;word-wrap:break-word;">Rate</td>
						<td style="width:40px;word-wrap:break-word;">Cgst</td>
						<td style="width:40px;word-wrap:break-word;">Sgst</td>
						<td style="width:40px;word-wrap:break-word;">Igst</td>
						<td style="width:40px;word-wrap:break-word;">Ugst</td>
						<td style="width:80px;word-wrap:break-word;">Gst Rate</td>
						<td style="width:100px;word-wrap:break-word;">Amount</td>
						
			   </tr>
			   <?php
			   if(isset($_POST['butn_save']))
				{
				
				 $billno =  isset($_POST['billno'] ) && $_POST['billno'] ? test_input($_POST['billno']) : "";

	
				     $qry="SELECT * FROM counter.sales_m where billno='$billno' ";
 					 $result_qry= pg_query($conn,$qry);
					while($result_row = pg_fetch_object($result_qry))
						{
							$billno=$result_row -> billno;
							$bill_index=$result_row -> bill_index;
							$bill_date=$result_row -> bill_date;
							$bill_date=getdisplaydate($bill_date);
							$bill_time=$result_row -> bill_time;
							
							$counter_index=$result_row -> counter_index;
							$counter_id = getAfield($conn,"counter_id","parameter.counter_m","where counter_index = '$counter_index'  ");
							$shift=$result_row -> shift;
							$shift_value = getAfield($conn,"shift_value","parameter.shifttime","where shift_id = '$shift'  ");
							
							$patient=$result_row -> patient;
							$doctor=$result_row -> doctor;
							$department=$result_row -> department;
							
							$userid=$result_row -> userid;
							$employeename = getAfield($conn,"employeename","security.userdetails","where userid = '$userid'  ");
							
							
							
							$scheme_type=$result_row -> scheme_type;
							if($scheme_type=='L')
							{
							$scheme_type='Local Purchase';
							}
							else if($scheme_type=='P')
							{
							$scheme_type='Poor Patient';
							}
							$scheme_index=$result_row -> scheme_index;
							if($scheme_index)
							{
							$cname = getAfield($conn,"cname","parameter.lp_customer_m","where customer_index = '$scheme_index'  ");
							}
							$card_num=$result_row -> card_num;
							$ip_num=$result_row -> ip_num;
							$paystatus=$result_row -> paystatus;
							if($paystatus==1)
							{
								$paystatus_Name='Not Paid';
							}
							if($paystatus==2)
							{
								$paystatus_Name='By Cheque';
							}
							if($paystatus==3)
							{
								$paystatus_Name='By Cash';
							}

							$qry_lp="SELECT * FROM counter.lp_payment_m where lp_index in(select lp_index from counter.lp_payment_d where bill_index='$bill_index')";

							$result_qry_lp= pg_query($conn,$qry_lp);
							$result_row_lp = pg_fetch_object($result_qry_lp);
							$cheque_no=$result_row_lp -> cheque_no;
							$total=$result_row_lp -> total;
							$cheque_no=$cheque_no.', '.$total;
							$cheque_date=$result_row_lp -> cheque_date;
							$cheque_date=getdisplaydate($cheque_date);
							
							?>
				<input type="hidden" name="hid_billno" id="hid_billno" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $billno; ?>">
				<input type="hidden" name="bill_date" id="bill_date" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $bill_date; ?>">
				<input type="hidden" name="bill_time" id="bill_time" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $bill_time; ?>">
				<input type="hidden" name="counter_id" id="counter_id" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $counter_id; ?>">
				<input type="hidden" name="shift_value" id="shift_value" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $shift_value; ?>">
				<input type="hidden" name="patient" id="patient" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $patient; ?>">
				<input type="hidden" name="doctor" id="doctor" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $doctor; ?>">
				<input type="hidden" name="department" id="department" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $department; ?>">
				<input type="hidden" name="employeename" id="employeename" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $employeename; ?>">
				
				<input type="hidden" name="scheme_type" id="scheme_type" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $scheme_type; ?>">
				<input type="hidden" name="cname" id="cname" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $cname; ?>">
				<input type="hidden" name="card_num" id="card_num" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $card_num; ?>">
				<input type="hidden" name="ip_num" id="ip_num" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $ip_num; ?>">
				<input type="hidden" name="paystatus" id="paystatus" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $paystatus_Name; ?>">

				<input type="hidden" name="cheque_no" id="cheque_no" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $cheque_no; ?>">
				<input type="hidden" name="cheque_date" id="cheque_date" autofocus="autofocus" class="txtboxlarge1" maxlength="50"  autocomplete="off" value="<?php echo $cheque_date; ?>">

					
				<script type="text/javascript">
				      var billno=document.getElementById('hid_billno').value;
					  document.getElementById('billno').value=billno;
				      document.getElementById("tdbillno").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + billno + "</span>";
					  
				      var bill_date=document.getElementById('bill_date').value;
				      document.getElementById("tdbill_date").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + bill_date + "</span>";
					  
					  var bill_time=document.getElementById('bill_time').value;
				      document.getElementById("tdbill_time").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + bill_time + "</span>";
					  
					  var counter_id=document.getElementById('counter_id').value;
				      document.getElementById("tdcounter_id").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + counter_id + "</span>";
					  
					  var shift_value=document.getElementById('shift_value').value;
				      document.getElementById("tdshift_value").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + shift_value + "</span>";
					  
					  var patient=document.getElementById('patient').value;
				      document.getElementById("tdpatient").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + patient + "</span>";
					  
					  var doctor=document.getElementById('doctor').value;
				      document.getElementById("tddoctor").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + doctor + "</span>";
					  
					  var department=document.getElementById('department').value;
				      document.getElementById("tddepartment").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + department + "</span>";
					  
					  var employeename=document.getElementById('employeename').value;
				      document.getElementById("tdemployeename").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + employeename + "</span>";
					  
					
					  var scheme_type=document.getElementById('scheme_type').value;
				      
					  if(scheme_type)
					  {
					   document.getElementById("tdscheme_type").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + scheme_type + "</span>";
					  
					  var cname=document.getElementById('cname').value;
				      document.getElementById("tdcname").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + cname + "</span>";
					  
					  var card_num=document.getElementById('card_num').value;
				      document.getElementById("tdcard_num").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + card_num + "</span>";
					  
					  var ip_num=document.getElementById('ip_num').value;
				      document.getElementById("tdpaystatus").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + ip_num + "</span>";

				      var paystatus=document.getElementById('paystatus').value;
				      document.getElementById("tdpaystatus").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + paystatus + "</span>";

				      var cheque_no=document.getElementById('cheque_no').value;
				      document.getElementById("tdchque_num").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + cheque_no + "</span>";

				      var cheque_date=document.getElementById('cheque_date').value;
				      document.getElementById("tdchque_dt").innerHTML ="<span style=\"color:green\"   class=\" smallabel12\" >:" + cheque_date + "</span>";
					  
					   var obj5 = document.getElementById("trdepartment");
					  obj5.innerHTML = " ";
                     }
					 
					  if(!scheme_type)
					  {
					 var obj1 = document.getElementById("trschemetype");
					 obj1.innerHTML = " ";
					  var obj2 = document.getElementById("trcname");
					 obj2.innerHTML = " ";
					  var obj3= document.getElementById("trcard_num");
					 obj3.innerHTML = " ";
					  var obj4 = document.getElementById("trip_num");
					 obj4.innerHTML = " ";
					 var obj6 = document.getElementById("trpaystatus");
					 obj6.innerHTML = " ";
					
					 }

				</script>
				   <?php
							
							
					    }
						
					
				    $data_qry="SELECT * FROM counter.sales_d where billno='$billno' ";
 					$rslt = pg_query($conn,$data_qry);
	 				$TotalRows=pg_num_rows($rslt );
					
					  if(pg_num_rows($rslt))
					 {
						 $slNo=1;
						while($rslt_row = pg_fetch_object($rslt))
						{	
							$product_index=$rslt_row -> product_index;
							$desc = getAfield($conn,"description","parameter.product_m","where product_index = '$product_index'  ");
							$type = getAfield($conn,"ptype","parameter.product_m","where product_index = '$product_index'  ");
							$comp_id = getAfield($conn,"comp_id","parameter.product_m","where product_index = '$product_index'  ");
							
							$batch_id = trim($rslt_row -> batch_id);
							
							$expiry_date1 = getAfield($conn,"expiry_date","godown.stock_godown_m","where product_index = '$product_index'  and batch_id='$batch_id' ");
							$expiry_date = getdisplayexpiry($expiry_date1);
							
							$quantity = floatval($rslt_row -> quantity);
							$Rate = $rslt_row -> mrp;
							$cgst1 = $rslt_row -> cgst;
							$sgst1 = $rslt_row -> sgst;
							$igst1 = $rslt_row -> igst;
							$ugst1 = $rslt_row -> ugst;
							$tot_gst1=$cgst1+$sgst1+$igst1+$ugst1;
							$gst_rate=$Rate+($Rate *$tot_gst1/100);
							//echo "<br>gst_Rate=".$gst_rate=round($gst_rate,2);
							$amount = $rslt_row -> amount;
							?>
									
						<tr bgcolor="#b1f4b0">
							<td style="width:50px;word-wrap:break-word;"><?php echo $slNo;?></td>
							<td style="width:250px;word-wrap:break-word;"><?php echo $desc;?></td>
							<td style="width:70px;word-wrap:break-word;"><?php echo $type;?></td>
							<td style="width:100px;word-wrap:break-word;"><?php echo $comp_id;?></td>
							<td style="width:100px;word-wrap:break-word;"><?php echo $batch_id;?></td>
							<td style="width:60px;word-wrap:break-word;"><?php echo $expiry_date;?></td>
							<td style="width:50px;word-wrap:break-word;"><?php echo $quantity;?></td>
							<td style="width:80px;word-wrap:break-word;"><?php echo $Rate;?></td>
							<td style="width:40px;word-wrap:break-word;"><?php echo $cgst1;?></td>
							<td style="width:40px;word-wrap:break-word;"><?php echo $sgst1;?></td>
							<td style="width:40px;word-wrap:break-word;"><?php echo $igst1;?></td>
							<td style="width:40px;word-wrap:break-word;"><?php echo $ugst1;?></td>
							<td style="width:80px;word-wrap:break-word;"><?php echo $gst_rate;?></td>
							<td style="width:100px;word-wrap:break-word;"><?php echo $amount;?></td>
						</tr>
					 <?php
					  $slNo++;
					   }
			       }
			  }
				?>
			  
			 </table>
		 <td>
		</tr>
      </table>  
	</td>
</table>




<table>
<td class="labels"><fieldset class="fieldsetnew">
	<table width="100%">
		<tr>
			<td colspan="2" ><legend>GST Details</legend></td>
		</tr>
		 <?php
		 if($bill_index )
		 {
				$sql_bill="select product_index,batch_id,amount,mrp,quantity,created,cgst, sgst, igst, ugst from counter.sales_d where bill_index=$bill_index order by oid asc";
				$sl=1;
				$i=0;
				$L=0;
				$M=0;
				$new_rowcount=0;
				
				$qury_row=pg_query($conn,$sql_bill);
				$rowscount = pg_num_rows($qury_row);   // total rows
				$rowscount_dup = $rowscount;   // total rows duplicate value
				$rowscountdup=$rowscount;
				while($row=pg_fetch_object($qury_row))
				{
					//echo $rowscount;
					$firstloop=0;
					$product_index=$row->product_index;
					$hsn_code=getAfield($conn,"hsn_code","parameter.product_m","where product_index=$product_index");
					$description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
					$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index=$product_index");
					$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index=$product_index");
					$batch_id=trim($row->batch_id);
					$amount=$row->amount;
					$rate=$row->mrp; /////////////////////////mrp in table represents selling price
					$quantity=$row->quantity;
					$quantity=(int)$quantity;
					$create_dt=$row->created;
					
					$sel_rate=($amount/$quantity);
					$sr=getAfield($conn,"sel_price","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id' and sel_price='$rate'" );
					$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id'  and sel_price='$rate'" );	
					
					$packet=getAfield($conn,"packet","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index" );
					
					$new_sr=$sr*$packet;

					$mrp1=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp2=$mrp1/$packet;
					$mrp=round($mrp2,2);
					$mrp_tot_each=$quantity*$mrp;
					$mrp_tot_both+=$mrp_tot_each;

					//$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' and  sr='$new_sr' and mrp='$mrp1'" );	
					//$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' " );	
					$cgst=$row->cgst;
					$sgst=$row->sgst;
					$igst=$row->igst;
					$ugst=$row->ugst;
					$gst_rate=$cgst+$sgst+$igst+$ugst;
					
					$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					
					$month = date("m",strtotime($expiry_date));
					$year = date("y",strtotime($expiry_date)); 
					$Exp_month =$month."-".$year; 
					
					$check_expiry=date("Y-m-d");
					
					if($expiry_date<=$check_expiry)
					{
					 $Exp_month=$Exp_month."(e)";
					 //echo $Exp_month;
					}
					$amount_without_tax=$quantity * $sr;
					$taxable_amount=$taxable_amount+$amount_without_tax;
					$tot_gst_each=$amount_without_tax * $gst_rate/100;
					$tot_gst=round(($tot_gst+$tot_gst_each),2);
					$cgst=round(($tot_gst/2),2);
					$sgst=round(($tot_gst/2),2);
					$pay_amount1=$taxable_amount+$tot_gst;
					$pay_amount=round($pay_amount1,2);
					if($gst_rate==5)
					{
					$total_amnt=$quantity * $sr;
					$total_amnt_fiv=$total_amnt_all_fiv + $total_amnt;
					$gst_five=$total_amnt_fiv * $gst_rate/100;
					$cgst_five=round(($gst_five /2),2);
					$sgst_five=round(($gst_five /2),2);
					}
					if($gst_rate==12)
					{
					$total_amnt=$quantity * $sr;
					$total_amnt_twlv=$total_amnt_twlv + $total_amnt;
					$gst_twlv=$total_amnt_twlv * $gst_rate/100;
					$cgst_twlv=round(($gst_twlv /2),2);
					$sgst_twlv=round(($gst_twlv /2),2);
					}
					if($gst_rate==18)
					{
					$total_amnt=$quantity * $sr;
					$total_amnt_eightn=$total_amnt_eightn + $total_amnt;
					$gst_eightn=$total_amnt_eightn * $gst_rate/100;
					$cgst_eightn=round(($gst_eightn /2),2);
					$sgst_eightn=round(($gst_eightn /2),2);
					}
					if($gst_rate==28)
					{
					$total_amnt=$quantity * $sr;
					$total_amnt_twntyegt=$total_amnt_twntyegt + $total_amnt;
					$gst_twntyeght=$total_amnt_twntyegt * $gst_rate/100;
					$cgst_twntyeight=round(($gst_twntyeght /2),2);
					$sgst_twntyeight=round(($gst_twntyeght /2),2);
					}

					if($total_amnt_fiv<=0)
					{
						$total_amnt_fiv="0.00";
					}
					if($total_amnt_twlv<=0)
					{
						$total_amnt_twlv="0.00";
					}
					if($total_amnt_eightn<=0)
					{
						$total_amnt_eightn="0.00";
					}
					if($total_amnt_twntyegt<=0)
					{
						$total_amnt_twntyegt="0.00";
					}

					if($gst_five<=0)
					{
						$gst_five="0.00";
					}
					if($cgst_five<=0)
					{
						$cgst_five="0.00";
					}
					if($sgst_five<=0)
					{
						$sgst_five="0.00";
					}


					if($gst_twlv<=0)
					{
						$gst_twlv="0.00";
					}
					if($cgst_twlv<=0)
					{
						$cgst_twlv="0.00";
					}
					if($sgst_twlv<=0)
					{
						$sgst_twlv="0.00";
					}


					if($gst_eightn<=0)
					{
						$gst_eightn="0.00";
					}
					if($cgst_eightn<=0)
					{
						$cgst_eightn="0.00";
					}
					if($sgst_eightn<=0)
					{
						$sgst_eightn="0.00";
					}


					if($gst_twntyeght<=0)
					{
						$gst_twntyeght="0.00";
					}
					if($cgst_twntyeight<=0)
					{
						$cgst_twntyeight="0.00";
					}
					if($sgst_twntyeight<=0)
					{
						$sgst_twntyeight="0.00";
					}

					if($cgst<=0)
					{
						$cgst="0.00";
					}
					if($sgst<=0)
					{
						$sgst="0.00";
					}
					if($tot_gst<=0)
					{
						$tot_gst="0.00";
					}
			}
			}
		 ?>
		<tr>
		<td colspan="">
			<table style="width:300px;table-layout:fixed;">
				<tr bgcolor="#CCCCCC">
					    <td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>0% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b>0.00</b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>5% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $total_amnt_fiv; ?></b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>12% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $total_amnt_twlv; ?></b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>18% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $total_amnt_eightn; ?></b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>28% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $total_amnt_twntyegt; ?></b></font></td>
						<td style="width:150px;word-wrap:break-word;"><font color="#0033FF"><b>TAXABLE AMOUNT</b></font></td>
						<td style="width:100px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $taxable_amount; ?></b></font></td>
			   </tr>
			   
			   <tr bgcolor="#CCCCCC">
					    <td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>0% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b>0.00</b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>5% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $cgst_five; ?></b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>12% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $cgst_twlv; ?></b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>18% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $cgst_eightn; ?></b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>28% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $cgst_twntyeight; ?></b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>CGST</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $cgst; ?></b></font></td>
			   </tr>
			   
			   <tr bgcolor="#CCCCCC">
					    <td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>0% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b>0.00</b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>5% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $sgst_five; ?></b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>12% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $sgst_twlv; ?></b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>18% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $sgst_eightn; ?></b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>28% Amt.</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $sgst_twntyeight; ?></b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>SGST</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $sgst; ?></b></font></td>
			   </tr>
			   
			     </tr>
			   
			   <tr bgcolor="#CCCCCC">
					    
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA" colspan="10"><font color="#400000"><b></b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>TOTAL TAX</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $tot_gst; ?></b></font></td>
			   </tr>
			   
			      <tr bgcolor="#CCCCCC">
					    
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA" colspan="10"><font color="#400000"><b></b></font></td>
						<td style="width:80px;word-wrap:break-word;"><font color="#0033FF"><b>INVOICE TOTAL</b></font></td>
						<td style="width:80px;word-wrap:break-word;" bgcolor="#BEB2FA"><font color="#400000"><b><?php echo $pay_amount; ?></b></font></td>
			   </tr>
			
			  
			 </table>
		 <td>
		</tr>
      </table>  
	</td>
</table>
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
