<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("../changes/counter_salescancel_ajax.js");
	include("../changes/mcpmsajaxcountr_cancel.js");
	$conn=dbconnect();
	$user_offtype_id=$_SESSION['office_type'];
	$counter_index = $_SESSION['counter_id'];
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
			$counter_index = isset($_POST['cmb_counter']) && $_POST['cmb_counter'] ?test_input($_POST['cmb_counter'] ):'0';
			$counter_id =  getAfield($conn,"counter_id","parameter.counter_m","where counter_index = $counter_index");
			$billno_num_part = isset($_POST['txt_billno']) && $_POST['txt_billno'] ?test_input($_POST['txt_billno'] ):'0';
			$billno = $counter_id."/".$billno_num_part;
			$bill_index = getAfield($conn,"bill_index","counter.sales_m","where billno = '$billno' and counter_index = $counter_index ");
			$reason = isset($_POST['reason']) && $_POST['reason'] ?test_input($_POST['reason']) :"";
			//$bill_create_date = isset($_POST['txt_bill_date']) && $_POST['txt_bill_date'] ?test_input($_POST['txt_bill_date']) :"";
			$bill_create_date = isset($_POST['txt_bill_date']) && $_POST['txt_bill_date'] ?getdbdate(test_input($_POST['txt_bill_date'])) :"";
			$bill_time=date('H:i:s');
			$bill_date=date('Y-m-d');
			$userid = $cur_userid;
			if(isset($_POST['butn_delete']) && $_POST['butn_delete'] == "Delete"  )
			{
					$error = 0;
					pg_query ($conn, $beg_wrk);
					if($counter_index && $billno && $bill_index && $userid )
					{
					$fields = " cancel_flag=3 ";
					$sales_cancel=UpdateQry($conn,"counter.sales_m",$fields,"WHERE bill_index='$bill_index'");
						if($sales_cancel)
						{
							$fields1 = "bill_index,bill_cancel_date,bill_cancel_time,billno,cancel_reason,createddate,userid";
							//$values = "$bill_index,'$createddate','$bill_time','$billno','$reason','$bill_date',$userid";
							$values = "$bill_index,'$bill_date','$bill_time','$billno','$reason','$bill_create_date',$userid";
							pg_query($conn,"LOCK TABLE counter.counter_sales_cancel_log IN ROW EXCLUSIVE MODE");
							$main=InsertQry($conn,"counter.counter_sales_cancel_log",$fields1,$values);
								if($main)
								{
									$prod_num = isset($_POST['product_num']) && $_POST['product_num'] ?test_input($_POST['product_num'] ):' ';
									$prod_arr = split('~',$prod_num);
									$prod_arr[0] = 1;
									$listorder = 1;
									$refund_stat = 0;
									for($i=0; $i < count($prod_arr); $i++)
									{
									$product_index = isset($_POST['txt_product_code'.$prod_arr[$i]]) && $_POST['txt_product_code'.$prod_arr[$i]] ?test_input($_POST['txt_product_code'.$prod_arr[$i]] ):'0';
									$product_id =  getAfield($conn,"product_id","parameter.product_m","where product_index = '$product_index' ");
									$batch_id = isset($_POST['txt_batch'.$prod_arr[$i]]) && $_POST['txt_batch'.$prod_arr[$i]] ?test_input($_POST['txt_batch'.$prod_arr[$i]]) :'';
									$quantity = isset($_POST['txt_qty'.$prod_arr[$i]]) && $_POST['txt_qty'.$prod_arr[$i]] ?test_input($_POST['txt_qty'.$prod_arr[$i]]) :0;
									$amount = isset($_POST['txt_amount'.$prod_arr[$i]]) && $_POST['txt_amount'.$prod_arr[$i]] ?test_input($_POST['txt_amount'.$prod_arr[$i]]) :0;
									$mrp = isset($_POST['txt_rate'.$prod_arr[$i]]) && $_POST['txt_rate'.$prod_arr[$i]] ?test_input($_POST['txt_rate'.$prod_arr[$i]]) :0;
									$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id' and sel_price='$mrp'" );											 
									$Stock_Qty=getAfield($conn,"counter_quantity ","godown.stock_godown_d ","where stock_godown_m_index = $Stock_godown_index  " );			
									$stock_godown = pg_query($conn,"SELECT stock_godown_m_index FROM godown.stock_godown_m where product_index = $product_index and batch_id = '$batch_id' and sel_price='$mrp'");
										if(pg_num_rows($stock_godown))
										{
												if($stock_row = pg_fetch_object($stock_godown))
												{
														$stock_godown_m_index = $stock_row -> stock_godown_m_index;
														$fields4 = " sales_quantity = (sales_quantity - $quantity)";
														$sale_cnt_updt = UpdateQry($conn,"godown.stock_godown_d",$fields4,"WHERE stock_godown_m_index = '$Stock_godown_index'  and counter_index = '$counter_index' ");
														if($sale_cnt_updt)
																$error = 0;
														else
														{
																$error = 1;
																break;
														}
												}
										}
										else
										{
												//msgalert("The stocks not exist");
												$error = 1;
												break;
										}
									}
								
								}
								
							
						}
						$activityflag=4;
						$activity_table_name='counter.counter_sales_cancel_log';
						$activity_table_index1=getmaximumvalue('bill_cancel_index',$activity_table_name,'');
						$activity_table_index=$activity_table_index1-1;
						//echo "RESHMA".$encripted_menuidies;
						$activityqry=activity_log_keeping($cur_userid,$client_ip,$activitydate,$activitytime,$officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$user_offtype_id,$remarks);
					if($error == 1 && $activityqry==0)
					{
							pg_query($conn,$ret_wrk);
							$dis_msg = "Operation Failed";
					}
					else if($error == 0 && $activityqry==1)
					{		
							pg_query($conn,$com_wrk);
							/*echo "<script> alert('Sales Deleted successfully!!'); </script>";*/
							print("<script>alert('Sales Deleted successfully !!!'); window.parent.location.href='counter_sales_cancel.php';</script>");
														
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
	function loadbill()
	{
	$(function() {
		$( "#txt_billno" ).autocomplete({
		source: 'counter_sales_cancel_search.php?counter_id='+document.getElementById('cmb_counter').value,
		minLength: 1
		});
		
	});
	}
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
				if(document.getElementById('cmb_counter').value == 0)
				{
						alert("Please choose a counter  !!");
						document.getElementById('cmb_counter').focus();
						return false;
				}
				else if(!document.getElementById('txt_billno').value.trim())
				{
						alert("Please Enter a the number part of Bill Number !!");
						document.getElementById('txt_billno').focus();
						return false;
				}
				else if(document.getElementById('reason').value=="")
				{
						alert("Please Enter the Bill Cancellation Reason !!");
						document.getElementById('reason').focus();
						return false;
				}
				else 
				return true;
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
	
	<input type="hidden" name="product_num" id="product_num" value="" >
	<table width="100%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
      <tr class="headerrow">
        <td colspan="6" align="center"><b>COUNTER WISE SALES CANCELLATION</b></td>
      </tr>
      <tr>
        <td height="299" colspan="4" align="center" ><fieldset  class="fieldsetnew1" >
          <table width="151%"  align="center">
            <tr>
              <td colspan="6" ><legend>Bill Details</legend></td>
            </tr>
            <tr>
              <td width="9%"  align="right">Bill No. <span class="mandatory">*</span></td>
              <td width="28%" >:
                <select name="cmb_counter" id="cmb_counter" class="combo_small"  style="width:120px "  onChange="counter_setting(this);"  >
                  <option value="0" selected>--Select Counter--</option>
                  <?php  LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",'',"where status='C' order by counter_name asc"); ?>
                </select>
              /
              <input name="txt_billno" id="txt_billno" type="text"  autocomplete="off" size="15" maxlength="15"disabled="true"   onKeyPress="return numeric(event),loadbill() ;"   onChange="return load_details('LoadBillDate');"></td>
               <td width="6%"  align="right">Bill Date</td>
              <td width="23%" >
              <input type="text" name="txt_bill_date"  id="txt_bill_date" class="txtbox"  readonly="true" ></td>
              <td width="7%" align="left">&nbsp;</td>
            </tr><tr></tr><tr></tr>
			<tr><td width="9%"  align="right">Patient</td><td><input type="text" name="txt_patient"  id="txt_patient" class="txtbox"  readonly="true" ></td>
			<td width="6%"  align="right">Doctor</td><td ><input type="text" name="txt_doctor"  id="txt_doctor" class="txtbox"  readonly="true" ></td>
			</tr>
			<tr>
			<td width="5%"  align="right">User</td><td width="25%" ><input type="text" name="txt_user"  id="txt_user" class="txtbox"  readonly="true" ></td>
			</tr>
			<tr>
			 <td colspan="3" align="right"><span class="tdtr1s">Reason <span class="mandatory">*</span></span></td>
             <td colspan="3"><span class="tdtr1s"><textarea name="reason" id="reason" cols="30" rows="5" ></textarea>
			</tr>
            <tr>
              <td>&nbsp;</td>
              <td></td>
              <td align="right">&nbsp;</td>
              <td align="left">&nbsp;</td>
              <td>&nbsp;</td>
              <td width="27%"></td>
            </tr>
        </table>
          <table width="782">
            <tr bgcolor="#CC9999">
              <th width="164" align="center" class="tdtr1s">Product Name</th>
              <th width="50" align="center" class="tdtr1s">Type</th>
              <th width="70" align="center" class="tdtr1s">Mfgr</th>
              <th width="70" align="center" class="tdtr1s">Batch ID</th>
              <th width="70" align="center" class="tdtr1s">Ex. Date</th>
              <th width="70" align="center" class="tdtr1s">MRP</th>
              <th width="70" align="center" class="tdtr1s">Rate</th>
              <th width="50" align="center" class="tdtr1s">Qty</th>
              <th width="80" align="center" class="tdtr1s">Amount</th>
              <th width="0" bgcolor="#FFFFFF"></th>
            </tr>
            <tr id="added1">
              <td><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge12"  readonly="readonly" title="For choosing product Click on the search icon">
                  <input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge12" readonly="readonly">
              </td>
              <td><input type="text" name="txt_type1" id="txt_type1" value="" class="textboxsmallpage" style="width:50px; " readonly="readonly"></td>
              <td><input type="text" name="txt_mfg1" id="txt_mfg1" value="" class="textboxsmallpage" readonly="readonly"></td>
              <td><input type="text" name="txt_batch1" id="txt_batch1" value="" class="textboxsmallpage" readonly="true"></td>
              <td><input type="text" name="txt_expiry1" id="txt_expiry1" value="" class="textboxsmallpage" readonly="readonly" ></td>
              <td><input type="text" name="txt_mrp1" id="txt_mrp1" value="" class="textboxsmallpage" readonly="readonly"></td>
              <td><input type="text" name="txt_rate1" id="txt_rate1" value="" class="textboxsmallpage" readonly="true"  ></td>
              <td><input type="text" name="txt_qty1" id="txt_qty1" value="" class="textboxsmallpage"  style="width:50px; " readonly ="true" ></td>
              <td><input type="text" name="txt_amount1" id="txt_amount1" value="" class="textboxsmallpage" readonly="true"  style="width:150px;"  ></td>
              <!--<td><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="return addmoreproduct();"/></td>-->
            </tr>
            <?php
				for($im=2;$im<=50;$im++)
				{
				?>
            <tr id="<?php echo 'added'.$im;?>" style="display:none ">
              <td><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge12" title="For choosing product Click on the search icon" readonly="readonly">
                  <input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly">
              </td>
              <td><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value=""  style="width:50px; " class="textboxsmallpage" readonly="readonly"></td>
              <td><input type="text" name="txt_mfg<?php echo $im ?>" id="txt_mfg<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
              <td><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"></td>
              <td><input type="text" name="txt_expiry<?php echo $im ?>" id="txt_expiry<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
              <td><input type="text" name="txt_mrp<?php echo $im ?>" id="txt_mrp<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
              <td><input type="text" name="txt_rate<?php echo $im ?>" id="txt_rate<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"></td>
              <td><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="textboxsmallpage"  style="width:50px; " onKeyPress="return numeric(event);" readonly ></td>
              <td><input type="text" name="txt_amount<?php echo $im ?>" id="txt_amount<?php echo $im ?>" value="" class="textboxsmallpage" style="width:150px;" readonly="true"></td>
              <!--<td><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>-->
            </tr>
			
            <?php
				}
				?>
				
            <tr >
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr><tr><td colspan="8" align="right">Net Amount</td><td><input type="text" name="txt_net_amount" id="txt_net_amount" value=""></td></tr>
          </table>
        </fieldset></td>
      </tr>
      <tr>
       
        <td colspan="3" width="36%" align="right"><input type="submit" name="butn_delete" id="butn_delete" value="Delete" onClick="return fullvalid();" <?php if($delfunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>/></td>
        <td colspan="3" width="40%" align="left"><input type="reset" class="button1m" name="butn_clear" id="butn_clear" value="Clear" onClick="return resetall();"/></td>

      </tr>
    </table>
	</form>
		
			<table width="80%" align="center">
		<tr>
			<td ><table id="cancel_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th  align="left">Bill Number</th>
		<th align="left">Bill Date</th>
		<th align="left">Bill Cancel Date</th>
		<th align="left">Bill Amount</th>
		<th width="16%" align="left">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th align="left">Bill Number</th>
		<th align="left">Bill Date</th>
		<th align="left">Bill Cancel Date</th>
		<th align="left">Bill Amount</th>
		<th width="16%" align="left">Edit</th>
	</tr>
	</tfoot>
	</table></td>
		</tr>
		</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#cancel_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 4 }],
					"sAjaxSource": "cancel_grid.php"
				});
				
		  		$('#cancel_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#cancel_grid tbody,tfoot').css(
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
