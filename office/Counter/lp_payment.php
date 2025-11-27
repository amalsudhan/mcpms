<?php
	if(!isset($_SESSION))  session_start();
	
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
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
	$encripted_menuidies=$_SESSION['pster_paymnt'];
	$_SESSION['pster_paymnt']=$encripted_menuidies;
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
			//$cheque_date=getdbdate($cheque_date1);
			if(empty($cheque_date1)) $cheque_date = "null";
			else 
			{
			$cheque_date1=getdbdate($cheque_date1);
			$cheque_date="'".$cheque_date1."'";
			}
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
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='lp_payment.php';
		}
		

		function fullvalid(btnid)
		{
				if(document.getElementById('txt_billno').value == 0)
				{
						alert("Please Enter from bill number  !!");
						document.getElementById('txt_billno').focus();
						return false;
				}
				else if(!document.getElementById('txt_billno1').value.trim())
				{
						alert("Please Enter to bill number  !!");
						document.getElementById('txt_billno1').focus();
						return false;
				}
				else if(!document.getElementById('sel_scheme').value.trim())
				{
						alert("Please Choose Scheme !!");
						document.getElementById('sel_scheme').focus();
						return false;
				}
				else if(!document.getElementById('txt_num').value.trim())
				{
						alert("Please Enter Cheque number !!");
						document.getElementById('txt_num').focus();
						return false;
				}
				/*else if(!document.getElementById('cheque_date').value.trim())
				{
						alert("Please Enter Cheque_date !!");
						document.getElementById('cheque_date').focus();
						return false;
				}*/
				else if(!document.getElementById('txt_amount').value.trim())
				{
						alert("Please Enter Amount !!");
						document.getElementById('txt_amount').focus();
						return false;
				}
				else if(document.getElementById('txt_amount_re').value=='')
				{
					alert("Please Eneter Amount !!");
					document.getElementById('txt_amount_re').focus();
					return false;
				}
				else 
				return true;
		}
	function fullvalidshow()
	{
	if(document.getElementById('txt_billno').value == 0)
	{
			alert("Please Enter from bill number  !!");
			document.getElementById('txt_billno').focus();
			return false;
	}
	else if(!document.getElementById('txt_billno1').value.trim())
	{
			alert("Please Enter to bill number  !!");
			document.getElementById('txt_billno1').focus();
			return false;
	}
	else if(document.getElementById('sel_scheme').value==0)
	{
			alert("Please Choose Scheme !!");
			document.getElementById('sel_scheme').focus();
			return false;
	}
	
	else 
	return true;
	}
	function checkunchk(chkid,cmpany_id,total)
	{
	 	
		//document.getElementById("txt_amount").value=0; 
		if(document.getElementById(chkid).checked==true)
		{
			//var newamnt=total; 
			var textvalue=document.getElementById("txt_amount").value;
			//alert("text"+textvalue);
			//alert("hayy");
			//alert(total);
			var newamnt=document.getElementById("txt_amount").value=total;
			//alert(newamnt);
			var abcd=parseFloat(total)+parseFloat(textvalue);
			if(abcd>0)
			{
			document.getElementById("txt_amount").value=parseFloat(abcd).toFixed(2);
			}
			//var total_final=parseInt(final)+parseInt(newamnt);
			//var totalamnt=parseInt(final)+parseInt(total);
			//document.getElementById("txt_amount").value=total_final;
					
		}
		else
		{
			//var newamnt=total; 
			var textvalue=document.getElementById("txt_amount").value; 
			//alert("text"+textvalue);
			//alert("hayy");
			//alert(total);
			//var newamnt=document.getElementById("txt_amount").value=total;
			//alert(newamnt);
			var abcd=parseFloat(textvalue)-parseFloat(total); 
			//if(abcd>0)
			//{
			document.getElementById("txt_amount").value=parseFloat(abcd).toFixed(4);
			//}
			//var total_final=parseInt(final)+parseInt(newamnt);
			//var totalamnt=parseInt(final)+parseInt(total);
			//document.getElementById("txt_amount").value=total_final;
			
		}
	}
	function selectall(source)
	{
	
	if(document.getElementById("checkall").checked==true)
	{
	 var k=document.getElementById("txthidi").value; 
	//var total_amnt=0;
	var new_tot=0;
  	 for(var i=1;i<=k;i++)
	   {
	   		document.getElementById("chkbill"+i).checked=true;
			var total_amnt=document.getElementById("total"+i).value; 
			 new_tot=parseFloat(new_tot)+parseFloat(total_amnt); 
			  if(new_tot>0)
				{
				document.getElementById("txt_amount").value=parseFloat(new_tot).toFixed(2);
				}
			 
	   }
	  
	 }
	if(document.getElementById("checkall").checked==false)
	 {
	 var k=document.getElementById("txthidi").value; 
	 for(var i=1;i<=k;i++)
	   { 
			document.getElementById("chkbill"+i).checked=false;
			document.getElementById("txt_amount").value='';
	   }
	 }
	}
	function amount_checking(re_amount)
	{
	var amount=document.getElementById("txt_amount").value;
	if(parseFloat(amount)!=parseFloat(re_amount))
	{
	alert("Please Check The Amount Entered!!!!!!!!!");
	document.getElementById("txt_amount_re").value='';
	return false;
	}
	else
	return true;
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
			<td colspan="6" align="center"><b>LP PAYMENT RECEIPT</b></td>
		</tr>
		<tr>
		<td colspan="4" >
		          <fieldset  class="fieldsetnew1" >
		        <table >
                  <tr>
                    <td ><legend>LP Payment Receipt</legend>
                        </td>
                  </tr>
                    <tr>
                    <td  align="left">Bill No.From <span class="mandatory">*</span></td>
					
                    <td width="1%" >:</td>
                    <td width="14%" nowrap="nowrap" >
						<input name="txt_billno" id="txt_billno" type="text"  autocomplete="off" size="15" maxlength="50" value="<?php echo $frmbill; ?>">
					</td>
					
						 <td width="14%" align="left">Bill No.To <span class="mandatory">*</span></td>
                         <td width="54%" >:
                      <input name="txt_billno1" id="txt_billno1" type="text"  autocomplete="off" size="15" maxlength="50" value="<?php echo $tobill; ?>"></td>
                    
                  </tr>
                <tr>
                    <td  align="left">Scheme <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><select name="sel_scheme" id="sel_scheme">
					  <option value="0" selected>--Select--</option>
					<?php
					//onChange="submit(this.form);"
					
						//LoadCombo($conn,"parameter.lp_customer_m","customer_index","cname","","","where cname like '%MCH%' or cname like '%SAT%' or cname like '%Oth%' "); 
						  
							$query = "SELECT customer_index, cname FROM parameter.lp_customer_m where customer_index is not null";
							$result = pg_query($query);
							while($row = pg_fetch_array($result))
							{
							if ($row['customer_index'] == $_POST['sel_scheme'])
      						 $selected = "selected=\"selected\"";
							else
								$selected = "";
							echo "<option value=\"".$row['customer_index']."\" $selected>".$row['cname']."</option>\n ";
								
							 }
					?>
					
					
					
					</select></td>
					<td><input type="submit" id="btn_show" name="btn_show" value="Show" class="button1m" onClick="return fullvalidshow();"> </td>
					<td><input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
                  </tr>
				  
				  <tr></tr>
				    <tr></tr>
				
				  		<?php
		
			if(isset($_POST['btn_show']) && $_POST['btn_show'] == "Show")
			{
		?>
		<tr>
			
			<?php if($frmbill && $tobill && $scheme )
					{
					$frmnew=$frmbill;
					$tobillnew=$tobill;
					$schemenew=$scheme;
					
					?>
					
			<!--<td colspan="6" align="center"><font color="#0066FF"><b><?php echo "Bill Details of Scheme ".$scheme_name." From Bill number ". $frmbill. " To Bill Number ".$tobill; ?> </b></font></td>	-->				
		</tr>
		<!--<tr>
		<td  align="left">Cheque No <span class="mandatory">*</span></td>
		<td >:</td>
		<td ><input type="text" name="txt_num" id="txt_num" value="" size="25" maxlength="20"></td>
		</tr>
		 <tr>
		 <td  align="left">Cheque Date <span class="mandatory">*</span></td>
			<td >:</td>
		<td><input type="text" name="cheque_date" id="cheque_date" value="<?php echo $curnt_date;?>" onKeyPress="return false" onChange="checkDate(this);" class="txtbox"  maxlength="10" >
		  <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
		  <script type="text/javascript">
			Calendar.setup({
			inputField : "cheque_date",
			ifFormat : "%d/%m/%Y",
			button : "cal1"
			}); 
		  </script></td>
			<div id="status_div" style="display:none; ">
           </tr>
			<tr>
			<td  align="left">Amount <span class="mandatory">*</span></td>
			<td >:</td>
			<td ><input type="text" name="txt_amount" id="txt_amount" value="" size="25" maxlength="20"></td>
			</tr>
			<tr>
			<td>&nbsp;</td>
			<td></td>
			<td align="right">&nbsp;</td>
			<td align="left">&nbsp;</td>
			<td>&nbsp;</td>
			<td></td>
			</tr>-->
		
		<tr>
			<td width="23%"></td>
			<td colspan="4">
			<table width="100%">
			<tr bgcolor="#CCCCFF">
				<td width="31%" align="center">Bill Number</td>
				<td width="30%" align="center">Bill Date</td>
				<td align="center" width="30%">Amount</td>
				<td align="center" width="9%">Select All<input type='checkbox' name='checkall' id='checkall' onclick='selectall(this.id);'/></td>
				<td></td>
				</tr>
			</table>
			<div id="disp" style="overflow-y:scroll; height:180; background-color:#FFFFFF; width:790px">
			<table width="100%">
			
				<?php
					$i=1;
					
					$frmbill_index=getAfield($conn,"bill_index","counter.sales_m","where billno='$frmbill'");
					$tobill_index=getAfield($conn,"bill_index","counter.sales_m","where billno='$tobill'");
					$sqlselect="select bill_index,billno,total,bill_date,counter_index from counter.sales_m where scheme_type='L' and paystatus=1 and bill_index between $frmbill_index and $tobill_index and
					 scheme_index='$scheme' and cancel_flag!=3  order by  billno" ;
					$qury_row=pg_query($conn,$sqlselect);
					$rowscount = pg_num_rows($qury_row);
					if($rowscount==0)
					print("<script>alert('No Data Available');</script>");
					else
					{
					while($rows=pg_fetch_object($qury_row))
					{
						$bill_index=$rows->bill_index;
						$bill_date=getdisplaydate($rows->bill_date);
						$billno=$rows->billno;
						$total=$rows->total;
						$counter_index=$rows->counter_index;
						$counter_name=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_index");
						$lpbillno=$counter_name.'/'.$billno;
				?>
					<tr>
					  
					<td width="30" align="left"><label class="smallabel" id="label<?php echo $i ?>" ><?php echo $lpbillno; ?></label></td>
					<td width="30"><label class="smallabel" id="label<?php echo $i ?>" ><?php echo $bill_date; ?></label></td>
					<td width="20" ><label class="smallabel" id="label<?php echo $i ?>" ><?php echo $total; ?></label></td>
					<td width="20"align="left"><input type="checkbox" name="chkbill<?php echo $i ?>" id="chkbill<?php echo $i ?>" onClick="return checkunchk(this.id,<?php echo $bill_index ?>,<?php echo $total ?>);" ></td>
					<td></td>
					<input type="hidden" name="bill_index<?php echo $i ?>" id="bill_index<?php echo $i ?>" value="<?php echo $bill_index ?>">
					<input type="hidden" name="total<?php echo $i ?>" id="total<?php echo $i ?>" value="<?php echo $total ?>">
					</tr>
				<?php
						$i++;
					}
					}
				?>
				
			</table>
		<tr>
		<td  align="left">Cheque No <span class="mandatory">*</span></td>
		<td >:</td>
		<td ><input type="text" name="txt_num" id="txt_num" value="" size="25" maxlength="20"></td>
		</tr>
		 <tr>
		 <td  align="left">Cheque Date <span class="mandatory">*</span></td>
			<td >:</td>
		<td><input type="text" name="cheque_date" id="cheque_date" value="<?php echo $curnt_date;?>"  onChange="checkDate(this);" class="txtbox"  maxlength="10" >
		<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
		  <script type="text/javascript">
			Calendar.setup({
			inputField : "cheque_date",
			ifFormat : "%d/%m/%Y",
			button : "cal1"
			}); 
		  </script></td>
			<div id="status_div" style="display:none; ">
           </tr>
			<tr>
			<td  align="left">Amount <span class="mandatory">*</span></td>
			<td >:</td>
			<td ><input type="text" name="txt_amount" id="txt_amount" value="" size="25" maxlength="20"></td>
			</tr>
			<tr>
			<td  align="left">Re Enter Amount <span class="mandatory">*</span></td>
			<td >:</td>
			<td ><input type="text" name="txt_amount_re" id="txt_amount_re" value="" size="25" maxlength="20" onchange="amount_checking(this.value);"></td>
			</tr>
			<tr>
			<td>&nbsp;</td>
			<td></td>
			<td align="right">&nbsp;</td>
			<td align="left">&nbsp;</td>
			<td>&nbsp;</td>
			<td></td>
			</tr>
			<input type="hidden" name="txthidi" id="txthidi" value="<?php echo $i ?>">
			</div>
			</td>
			<td width="0%" valign="top"><div id="pdctdet" style="overflow:scroll; width:200; height:250px; font-family:Arial, Helvetica, sans-serif; font-size:12px; display:none; color:#993300;" ></div></td>
		</tr>
		</table>
    </fieldset></td>
    <td colspan="2"></td>
  	</tr>
	
		<tr>
			<td width="14%"></td>
			<td width="36%" align="right"><input type="submit" name="btn_save" id="btn_save" value="Save" onClick="return fullvalid();" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>></td>
			<td width="39%">
			<input type="reset" name="btn_clear" id="btn_clear" value="Clear" class="button1m" onClick="return resetall();"></td>
			<td width="1%"></td>
			<td width="10%"></td>
		</tr>
		
	</table>
	<?php 
	}
	?>
<?php
	}
	if($_SERVER['REQUEST_METHOD']=="POST")
	{
	$beg_wrk="BEGIN WORK";
	$ret_wrk="ROLLBACK WORK";
	$com_wrk="COMMIT WORK";
	if($_POST['btn_save']=="Save")
	{
				$error = 0;
				pg_query ($conn, $beg_wrk);
				$si=isset($_POST['txthidi']) && trim($_POST['txthidi'] )? $_POST['txthidi'] :'';
				$at_chk=0;
				$status="";
			if($frmbill && $tobill && $scheme && $cheque && $cheque_date && $amount &&$amount_re  )	
			{
						for($k=1;$k<=$si-1;$k++)
						{
							$comp_chk=isset($_POST['chkbill'.$k]) && trim($_POST['chkbill'.$k] )? $_POST['chkbill'.$k] :'';
								if($comp_chk)
								{
									$at_chk=1;
									$bill_index=isset($_POST['bill_index'.$k]) && trim($_POST['bill_index'.$k] )? $_POST['bill_index'.$k] :'';
									if($bill_index)
									{
										$billno=getAfield($conn,"billno","counter.sales_m","where  bill_index='$bill_index'");
										$pay_stat=UpdateQry($conn,"counter.sales_m","paystatus='2'","WHERE bill_index='$bill_index'");
										//$inser_as=InsertQry($conn,"counter.lp_payment_d","","'$frmbill','$tobill','$cheque','$cheque_date','$amount',$scheme");
									}
								}
						
						}
						//$inser_as=InsertQry($conn,"counter.lp_payment_m","bill_from,bill_to,cheque_num,cheque_date,cheque_amount,scheme_index","'$frmbill','$tobill','$cheque','$cheque_date','$amount',$scheme");
						$fields = "billno_from, billno_to, cheque_no, cheque_date, total, scheme_index,status";
						$values = "'$frmbill', '$tobill', '$cheque', $cheque_date, 
										$amount, $scheme,'$status'";
						$main_insr =  InsertQry($conn,"counter.lp_payment_m",$fields,$values);
				
					if($main_insr)
					{
						$lp_index=getAfield($conn,"max(lp_index)","counter.lp_payment_m","where billno_from='$frmbill' and billno_to='$tobill'");
								$listorder = 1;
								for($k=1;$k<=$si-1;$k++)
								{
									$comp_chk=isset($_POST['chkbill'.$k]) && trim($_POST['chkbill'.$k] )? $_POST['chkbill'.$k] :'';
									
												if($comp_chk)
												{
													$at_chk=1;
													$bill_index=isset($_POST['bill_index'.$k]) && trim($_POST['bill_index'.$k] )? $_POST['bill_index'.$k] :'';
																if($bill_index)
																{
																	$billno=getAfield($conn,"billno","counter.sales_m","where  bill_index='$bill_index'");
																	$amount=getAfield($conn,"total","counter.sales_m","where  bill_index='$bill_index'");
																				//$inser_as=InsertQry($conn,"counter.lp_payment_d","","'$frmbill','$tobill','$cheque','$cheque_date','$amount',$scheme");
																	$fields2 =  "lp_index, bill_index, billno, amount, listorder";
																							$values2 =  "$lp_index, '$bill_index', '$billno', '$amount', $listorder";
																												
																							$dep_insr =  InsertQry($conn,"counter.lp_payment_d",$fields2,$values2);
																				
																	
																}
															if($dep_insr)
															{
																	$error = 0;
																	$listorder ++;
															}
															else
															{
																	$error = 1;
																	break;
															}
												}
								
								}
						}
						else
							$error = 1;
							$activityflag=2;
							$activity_table_name='counter.sales_m';
							$activity_table_index1=getmaximumvalue('bill_index',$activity_table_name,'');
							$activity_table_index=$activity_table_index1-1;
							$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
						if($error == 1)
						{
								pg_query($conn,$ret_wrk);
								$dis_msg = "Operation Failed";
						}
						
						else 
							{
							pg_query($conn,$com_wrk);
							//$dis_msg = "Successfully Saved!!!";
							print("<script>alert('Successfully Saved'); window.parent.location.href='lp_payment.php';</script>");
							
							}
				
				/*if($pay_stat==true && $inser_as==true)
					print("<script>alert('Successfully Assigned'); window.parent.location.href='lp_payment.php';</script>");
				else
					print("<script>alert('Assignation Failed');</script>");*/
				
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