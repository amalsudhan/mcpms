<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../MainCash/daily_expense_ajax.js");
	include("../Counter/edit_color_change.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
   
	$CurUsId=getCurUserId();
	$roleid=$_SESSION['user_role'];
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	if($_REQUEST['pstr'])
	{
    $encripted_menuidies=$_REQUEST['pstr'];
	$_SESSION['menuidexpense']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuidexpense'];
	
    $flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	//$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;

function dayCount($from, $to)
		  {
				$first_date = strtotime($from);
				$second_date = strtotime($to);
				$offset = $second_date-$first_date; 
				return floor($offset/60/60/24);
        }
		
/*function open_balance($edate)
{
 $conn=dbconnect();
  $setdate='2017-04-18';
   $edate=$edate;
  
                $first_date = strtotime($setdate);
				$second_date = strtotime($edate);
				$offset = $second_date-$first_date; 
			    $days= floor($offset/60/60/24);
				 //echo "<br>";
		     //echo $days=dayCount($setdate,$edate); 

	       $total_hand=0;$open_bal=0;$close_bal=0;

		   for($j=0;$j<$days;$j++)
		   {
		     //echo "<br>"."haiiiiiiiiiii".$j;
		    $open_bal=$open_bal+$close_bal;
			//echo "<br>"."<br>"."Opening Balance--------------------------------".$open_bal;
			$close_bal=0;
			
		    $sel="select sum(total) as tot from counter.sales_m where bill_date='$setdate'";
				    $res=pg_query($conn,$sel);
					$row=pg_fetch_object($res);
				    $am=$row->tot;
					
			$sel_main_amt="SELECT sum(amount) as amt FROM accounts.daily_expense_d where etype='Main' and edate='$setdate'";
			
					$selmainsult=pg_query($conn,$sel_main_amt);
					$rowresultmain=pg_fetch_object($selmainsult);
					$main_amt=$rowresultmain->amt;
					
			$sel_petty_amt="SELECT sum(amount) as amt FROM accounts.daily_expense_d where etype='Petty' and edate='$setdate'";
			
					$selpettysult=pg_query($conn,$sel_petty_amt);
					$rowresultpetty=pg_fetch_object($selpettysult);
					$petty_amt=$rowresultpetty->amt;
					
			$sel_refund_amt="SELECT sum(amount) as amt FROM accounts.daily_expense_d where etype='Refund' and edate='$setdate'";
			
					$selrefundsult=pg_query($conn,$sel_refund_amt);
					$rowresultrefund=pg_fetch_object($selrefundsult);
					$refund_amt=$rowresultrefund->amt;
					
					  $close_bal=($open_bal+$am)-($main_amt+$petty_amt+$refund_amt);
					 
					  $date = new DateTime($setdate);
					  $date->modify('+1 day');
					  $setdate=$date->format('Y-m-d');	
					
		   }  
		  return $open_bal=$close_bal;
}*/






if($_SERVER["REQUEST_METHOD"]=="POST")
{       
		$etype = trim($_POST['cmb_ledger']);
		$refno = getRefno($conn,$etype);
		$beg_wrk="BEGIN WORK";
		$ret_wrk="ROLLBACK WORK";
		$com_wrk="COMMIT WORK";
		//echo $refno;
		 $edate=isset($_POST["txt_date"]) && $_POST["txt_date"] ?getdbdate( test_input($_POST["txt_date"])) : '0';
		 
         /*echo $NewDate=Date('Y/m/d', strtotime("-3 days"));
		 if($edate>$NewDate)
		 {
		  echo "cant save";
		 }*/
		 $curnt_date1=date('Y-m-d');
		 $date1=date_create($edate);
         $date2=date_create($curnt_date1);
         $diff=date_diff($date1,$date2);
         $diff=$diff->format("%R%a days");
		     //$diff<3 || $diff>(-3)
		
           //$diff<3 || $diff>(-3)
		//print  $diff1;
		$amount=isset($_POST["txt_amount"]) && $_POST["txt_amount"] ? test_input($_POST["txt_amount"]) : '0';
		$person=isset($_POST["cmb_take_person"]) && $_POST["cmb_take_person"] ? test_input($_POST["cmb_take_person"]) : '';
		$remarks=isset($_POST["txt_remarks"]) && $_POST["txt_remarks"] ? test_input($_POST["txt_remarks"]) : '';
		$expense_index=isset($_POST["txt_expense_index"]) && $_POST["txt_expense_index"] ? test_input($_POST["txt_expense_index"]) : '';
		$status ="P";
		$error = 1;
		pg_query($conn,$beg_wrk);
		if(isset($_POST['butn_save']) && $_POST['butn_save']=="Save"   )
		{
		       //$open_bal=open_balance($edate);
			//if($amount<=$open_bal)
			//{
			
				if($edate && $amount && $person && $refno )
				{
						$fields=" edate, etype, amount, person, remarks, 
            			refno, status, userid";
						$values="'$edate', '$etype', '$amount', '$person', '$remarks', 
						'$refno', '$status', '$CurUsId'";
						$msg_main=InsertQry($conn,"accounts.daily_expense_d",$fields,$values);

						if($msg_main)
						{
								$error = 0;
								
									  $sel_row="select * from accounts.opening_balance where c_date='$edate' ";
									  $res_row=pg_query($conn,$sel_row);
									  $rowscount = pg_num_rows($res_row);//select the number of rows
										  if($rowscount<1)
										  {
												$closing_bal=0;$opening_bal=0;$sales_tot_amount=0;$cash_recp_amount=0;
										 		$exp_tot_amount=$amount;
												$date = new DateTime($edate);
												$date->modify('-1 day');
												$prevedate=$date->format('Y-m-d');	
												
												 $sel_closing_row="select closing_bal from accounts.opening_balance where c_date='$prevedate' ";
												 $res_closing_row=pg_query($conn,$sel_closing_row);
												 $res_closing_row1=pg_fetch_object($res_closing_row);
												 $prev_closing_bal=$res_closing_row1->closing_bal;
												 if($prev_closing_bal>0)
												 {$opening_bal=$prev_closing_bal;}
												 else
												 {$opening_bal=0;}
												 
												 $closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-($exp_tot_amount);
												 
											 $insertopen=InsertQry($conn,"accounts.opening_balance","c_date,sales_tot_amount,exp_tot_amount,cash_recp_amount,closing_bal","'$edate','$sales_tot_amount','$exp_tot_amount','$cash_recp_amount','$closing_bal' ");
										  }
										  
										  else
										  {
													while($row=pg_fetch_object($res_row))
														{
															$c_date=$row->c_date;
															$opening_index=$row->opening_index;
															
															$new_exp_tot_amount=$row->exp_tot_amount;
															if($new_exp_tot_amount>0)
															{
															 $exp_tot_amount=$new_exp_tot_amount+$amount;
															}
															else
															{
															$exp_tot_amount=$amount;
															}
															
															$sales_tot_amount=$row->sales_tot_amount;
															
															if($sales_tot_amount>0)
															{
															 $sales_tot_amount=$sales_tot_amount;
															}
															else
															{
															$sales_tot_amount=0;
															}
															
															$cash_recp_amount=$row->cash_recp_amount;
															if($cash_recp_amount>0)
															{
															 $cash_recp_amount=$cash_recp_amount;
															}
															else
															{
															$cash_recp_amount=0;
															}
													}
													
												$date = new DateTime($edate);
												$date->modify('-1 day');
												$prevedate=$date->format('Y-m-d');	
												
												 $sel_closing_row="select closing_bal from accounts.opening_balance where c_date='$prevedate' ";
												 $res_closing_row=pg_query($conn,$sel_closing_row);
												 $res_closing_row1=pg_fetch_object($res_closing_row);
												 $prev_closing_bal=$res_closing_row1->closing_bal;
												 
												 $opening_bal=$prev_closing_bal;
						 						 $closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-($exp_tot_amount);
						 
													 
												$FieldValList="c_date='$edate', sales_tot_amount='$sales_tot_amount',exp_tot_amount='$exp_tot_amount',cash_recp_amount='$cash_recp_amount',closing_bal='$closing_bal' ";
												$updateopen=UpdateQry($conn,"accounts.opening_balance",$FieldValList,"WHERE opening_index='$opening_index'");
								    }
								
						}
						else
						{
								$error=1;
						}
						$activityflag=2;
						$activity_table_name='accounts.daily_expense_d';
						$activity_table_index1=getmaximumvalue('expense_index',$activity_table_name,'');
						$activity_table_index=$activity_table_index1-1;
						$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
						if($error==0 && $activityqry==1)
						{
								pg_query($conn,$com_wrk);
								//$dis_msg="Expense saved successfully";
								print("<script>alert('Expense saved successfully'); window.parent.location.href='daily_expense.php';</script>");
								$refno = getRefno($conn,$etype);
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
			
		/*else
		{
		 $dis_msg="Low Balance";
		}*/
		  }
		/*else
		{
		 $dis_msg="Cant save check the date";
		}*/
				
		//}
		else if($_POST['butn_save']=="Update"   )
		{
		$prevdate=isset($_POST["prevdate"]) && $_POST["prevdate"] ?getdbdate( test_input($_POST["prevdate"])) : '0';
		/*if($prevdate)
		{
		 $curnt_date2=date('Y-m-d');
		 $date3=date_create($prevdate);
         $date4=date_create($curnt_date2);
      	 $diff1=date_diff($date4,$date3);
         $diff1=$diff1->format("%R%a days");
		 }
		  if($diff1>3)     //$diff<3 || $diff>(-3)
		     {*/
				if($expense_index &&  $edate && $amount && $person  )
				{
						$FieldValList="edate='$edate', amount='$amount', person='$person', remarks='$remarks'";
						$msg_main=UpdateQry($conn,"accounts.daily_expense_d",$FieldValList,"WHERE expense_index='$expense_index'");
						if($msg_main)
						{
								$error =0;
								
									  $sel_row="select * from accounts.opening_balance where c_date='$edate' ";
									  $res_row=pg_query($conn,$sel_row);
									  $rowscount = pg_num_rows($res_row);//select the number of rows
										  if($rowscount>=1)
										  {
										     $sel_exp_row="select sum(amount) as tot_amount from accounts.daily_expense_d where edate='$edate' ";
											 $res_exp_row=pg_query($conn,$sel_exp_row);
											 $res_exp_row1=pg_fetch_object($res_exp_row);
											 $exp_tot_amount=$res_exp_row1->tot_amount;
											 
												while($row=pg_fetch_object($res_row))
													{
															$c_date=$row->c_date;
															$opening_index=$row->opening_index;
															
															$sales_tot_amount=$row->sales_tot_amount;
															
															if($sales_tot_amount>0)
															{
															 $sales_tot_amount=$sales_tot_amount;
															}
															else
															{
															$sales_tot_amount=0;
															}
															
															$cash_recp_amount=$row->cash_recp_amount;
															if($cash_recp_amount>0)
															{
															 $cash_recp_amount=$cash_recp_amount;
															}
															else
															{
															$cash_recp_amount=0;
															}
													}
													$date = new DateTime($edate);
													$date->modify('-1 day');
													$prevedate=$date->format('Y-m-d');	
													
													 $sel_closing_row="select closing_bal from accounts.opening_balance where c_date='$prevedate' ";
													 $res_closing_row=pg_query($conn,$sel_closing_row);
													 $res_closing_row1=pg_fetch_object($res_closing_row);
													 $prev_closing_bal=$res_closing_row1->closing_bal;
													 
													 $opening_bal=$prev_closing_bal;
													 $closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-($exp_tot_amount);

											$FieldValList="c_date='$edate', sales_tot_amount='$sales_tot_amount',exp_tot_amount='$exp_tot_amount',cash_recp_amount='$cash_recp_amount',closing_bal='$closing_bal' ";
											$updateopen=UpdateQry($conn,"accounts.opening_balance",$FieldValList,"WHERE opening_index='$opening_index'");

										  }
										  
						}
						else
						{
								$error=1;
						}
						
						$activityflag=3;
						$activity_table_name='accounts.daily_expense_d';
						$activity_table_index1=getmaximumvalue('expense_index',$activity_table_name,'');
						$activity_table_index=$activity_table_index1-1;
						$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
						if($error==0 && $activityqry==1)
						{
								pg_query($conn,$com_wrk);
								//$dis_msg="Daily Expense details Updated successfully";
								print("<script>alert('Expense saved successfully'); window.parent.location.href='daily_expense.php';</script>");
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
		   /* }
		 else
		  {
		    $dis_msg="Cant Update check the date";
		  }*/
		}

		if($dis_msg )
		{
		
				msgalert($dis_msg);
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
			window.parent.location.href='daily_expense.php';
		}

		function fullvalid(btnid)
		{
			if(document.getElementById("cmb_ledger").value==0)
			{
				alert("Please Select a Ledger");
				document.getElementById("cmb_ledger").focus();
				return false;
			}
			
			else if(!document.getElementById("txt_date").value.trim())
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
			else if(document.getElementById("cmb_take_person").value==0)
			{
				alert("Please select amount receiving Person");
				document.getElementById("cmb_take_person").focus();
				return false;
			}
			else 
			{
					return confirm("Are you sure to want Transfer");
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
       <form id="frm" name="frm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" >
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
	<input type="hidden" name="txtcurdate" id="txtcurdate" value="<?php  print($curnt_date);?>">
	<input type="hidden" name="txt_expense_index" id="txt_expense_index" value="">
    <input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="prevdate" id="prevdate" value="">
    <input type="hidden" name="img_id" id="img_id" value="">

	<?php

if($flagfunc)
{
?>
	<table width="89%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td align="center"><b>Daily Expense Details </b></td>
		</tr>
		<tr>
		<td >
		          <fieldset  class="fieldsetnew1" >
		        <table width="716" height="205" >
                  <tr>
                    <td colspan="6" ><legend>Daily Expense Details</legend>                    </td>
                  </tr>
                  <tr>
                    <td width="139" align="left">Ledger <span class="mandatory">*</span></td>
                    <td width="15">:</td>
                    <td width="186" ><select name="cmb_ledger" id="cmb_ledger" class="combo_small" onChange="submit(this)">
                      <option  value="0">--Select Ledger --</option>
                      <option  value="Main" <?php if($etype == "Main" ) echo "selected"; else echo "";?>>Main</option>
                      <option value="Petty" <?php if($etype == "Petty" ) echo "selected"; else echo "";?>>Petty</option>
                 <!--     <option value="Refund" <?php if($etype == "Refund" ) echo "selected"; else echo "";?>>Refund</option>-->
                    </select></td>
                    <td width="116" align="left"> Ref. No. <span class="mandatory">*</span></td>
                    <td width="3" >:</td>
                    <td width="161" ><input type="text" name="txt_ref_no" id="txt_ref_no" value="<?php echo $refno;?>" class="txtboxreadonly"   readonly="true">                    </td>
                  </tr>
                  <tr>
                    <td  align="left">Date. <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><input type="text" name="txt_date" id="txt_date" class="textboxsmall1" onChange="checkDate(this),cmpdates(this, document.frm.txtcurdate.value);"  value="<?php echo $curnt_date; ?>" onKeyPress="return numeric(event);" autofocus="autofocus" maxlength="10">
                        <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="call"/>
                        <script type="text/javascript">
				Calendar.setup({
				inputField : "txt_date",
				ifFormat : "%d/%m/%Y",
				button : "call"
				}); 
			          </script></td>
                    <td  align="left"> Amount <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><input type="text" name="txt_amount" id="txt_amount" class="txtbox" onBlur="return stringchknum(this.value,this.id);" onPaste="return false" onKeyPress="return FloatChecknew(event,this.value);" maxlength="10">                     </td>
                  </tr>
                  <tr>
                    <td  align="left"> Person Taken. <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><select name="cmb_take_person" id="cmb_take_person" class="combo_small" >
                      <option  value="0">--Select Person --</option>
					 <?php  LoadCombo($conn,"security.userdetails" ,"loginname" ,"loginname",$person);?>
                    </select></td>
                    <td  align="left"> Remarks </td>
                    <td >:</td>
                    <td ><textarea name="txt_remarks" id="txt_remarks" maxlength="50" cols="30" rows="3"></textarea></td>
                  </tr>
                  <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td align="right"><input type="submit" name="butn_save" id="butn_save" value="Save"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> onClick="return fullvalid(this.id);"/>					  
                    <input type="button" name="btn_print" id="btn_print" value="Print" class="button1m" onClick="go_print();" style="display:none "/></td><td align="left"><input type="reset" name="butn_clear" class="button1m" id="butn_clear" value="Clear" onClick="return resetall();"/></td>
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
			<td ><table id="daily_expense_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="15%" align="left">Ref. Number</th>
		<th width="11%" align="left">Ledger</th>
		<th width="12%" align="left">Amount</th>
		<th width="16%" align="left">Person Taken </th>
		<th width="10%" align="left">Date</th>
		<th width="26%" align="left">Remarks</th>
		<th width="10%" align="left">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th align="left">Ref. Number</th>
		<th align="left">Ledger</th>
		<th align="left">Amount</th>
		<th align="left">Person Taken </th>
		<th align="left">Date</th>
		<th align="left">Remarks</th>
		<th align="left">Edit</th>
	</tr>
	</tfoot>
	</table><!--</td>
		</tr>
		
		</table>-->
		
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#daily_expense_grid').DataTable({
					 "order": [ 4, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 6 }],
					"sAjaxSource": "daily_expense_grid.php"
				});
				
		  		$('#daily_expense_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#daily_expense_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr>
	</table>
	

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
function getRefno($conn,$etype)
{
		if($etype)
		{
				$unique_ref_qry = pg_query($conn,"select refno  from accounts.daily_expense_d where  expense_index = (select 
				max(expense_index) from accounts.daily_expense_d where  etype = '$etype'  )");
				if(pg_num_rows($unique_ref_qry))
				{
						if($ref_row = pg_fetch_object($unique_ref_qry))
						{
								$ref = $ref_row -> refno;
								$ref_arr =  split("/",$ref);
								$ref_arr [1]++;
								$refno = $ref_arr[0]."/".$ref_arr[1];
						}
				}
				else
				{
						//echo  $etype;
						$refno =$etype."/1";
				}
		}
		return $refno;
}?>
