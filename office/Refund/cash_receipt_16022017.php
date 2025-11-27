<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("../Refund/cash_receipt_ajax.js");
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
	$roleid=$_SESSION['user_role']; 
	$encripted_menuidies=$_REQUEST['pstr']; 
	//$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$flagfunc=1;
	//$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$savefunc=1;
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
if($_SERVER["REQUEST_METHOD"]=="POST")
{
		$beg_wrk="BEGIN WORK";
		$ret_wrk="ROLLBACK WORK";
		$com_wrk="COMMIT WORK";
		
		
		
		$error=0;
		pg_query($conn,$beg_wrk);
		if(isset($_POST['butn_save']) && $_POST['butn_save']=="Save"   )
		{
				//echo $invoice_date;
				echo $rdate= isset($_POST["txt_date"]) && $_POST["txt_date"] ?getdbdate( test_input($_POST["txt_date"])) : '0';
				echo $amount=isset($_POST["txt_received_amt"]) && $_POST["txt_received_amt"] ? test_input($_POST["txt_received_amt"]) : '0';
				echo $refno=isset($_POST["cmb_issue_ref"]) && $_POST["cmb_issue_ref"] ? test_input($_POST["cmb_issue_ref"]) : '0';
				echo $userid=$cur_userid;
				
				if($receipt_id && $rdate && $refno && $amount )
				{
						$fields="rdate, amount, refno, receipt_id, userid";
						$values="'$rdate', '$amount', '$refno', '$receipt_id', '$userid'";
						$msg_main=InsertQry($conn,"accounts.cash_to_refund_d",$fields,$values);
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
		else if($_POST['butn_save']=="Update"  || $_POST['btn_approve']=="Approve"  )
		{
				if($invoice_index &&  $invoice_date && $lrno && $amount && $supplier && $rec_date && $taxon )
				{
						$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$supplier'");
						if($_POST['btn_approve']=="Approve")
						{
							$app_status=3;
							$approve_date= date("Y-m-d H:i:s");
							$FieldValList=" invoice_date='$invoice_date',
						lrno='$lrno', despatchedby='$despatchedby', amount='$amount', 
						sup_index='$sup_index', supplier='$supplier',
						rec_date='$rec_date', adj_amount='$adj_amount', remarks='$remarks',
						taxon='$taxon',app_status='$app_status',stock_checked='$stock_checked',
						approve_user='$userid',approve_date='$approve_date'";
						
						}
						else
						{
						$app_status=2;
						$FieldValList=" invoice_date='$invoice_date',
						lrno='$lrno', despatchedby='$despatchedby', amount='$amount', 
						sup_index='$sup_index', supplier='$supplier',
						rec_date='$rec_date', adj_amount='$adj_amount', remarks='$remarks',
						taxon='$taxon',app_status='$app_status',stock_checked='$stock_checked'";
						}
						$msg_main=UpdateQry($conn,"godown.purchase_invoice_m",$FieldValList,"WHERE invoice_index='$invoice_index'");
						if($msg_main)
						{
								$delete_dep=DeleteQry($conn,"godown.purchase_invoice_d","where invoice_index='$invoice_index'");
								$product_num=isset($_POST["product_num"]) && $_POST["product_num"] ? $_POST["product_num"]: '';
								$numrow=array();
								$numrow=explode('~',$product_num);
								$numrow[0]=1;
								//$rowcnt=count($numrow);
								for($d=0; $d<count($numrow); $d++)
								{
										$rowid=$numrow[$d];
										$product_index1=isset($_POST["txt_prod_code".$rowid]) && $_POST["txt_prod_code".$rowid] ? test_input($_POST["txt_prod_code".$rowid]) : '0';
										$prod_arr=explode(',',$product_index1);
										$product_index=$prod_arr[0];
										$order_index=$prod_arr[1];
										$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$product_index'");
										$orderno=getAfield($conn,"order_id","godown.godown_order_m","where order_index='$order_index'");
										$batch_id=isset($_POST["txt_batch".$rowid]) && $_POST["txt_batch".$rowid] ? test_input($_POST["txt_batch".$rowid]) : '0';
										$expiry_date=isset($_POST["txt_exp_date".$rowid]) && $_POST["txt_exp_date".$rowid] ? getdbexpiry(test_input($_POST["txt_exp_date".$rowid])) : '0';
										if($expiry_date!="NULL")
										$expiry_date=" ' ".$expiry_date." ' ";
										$pack=isset($_POST["txt_pack".$rowid]) && $_POST["txt_pack".$rowid] ? test_input($_POST["txt_pack".$rowid]) : '0';
										$qty=isset($_POST["txt_qty".$rowid]) && $_POST["txt_qty".$rowid] ? test_input($_POST["txt_qty".$rowid]) : '0';
										$free=isset($_POST["txt_free_pack".$rowid]) && $_POST["txt_free_pack".$rowid] ? test_input($_POST["txt_free_pack".$rowid]) : '0';
										$replaced=isset($_POST["txt_replace".$rowid]) && $_POST["txt_replace".$rowid] ? test_input($_POST["txt_replace".$rowid]) : '0';
										$mrp=isset($_POST["txt_mrp".$rowid]) && $_POST["txt_mrp".$rowid] ? test_input($_POST["txt_mrp".$rowid]) : '0';
										$cr=isset($_POST["txt_c_rate".$rowid]) && $_POST["txt_c_rate".$rowid] ? test_input($_POST["txt_c_rate".$rowid]) : '0';
										$sr=isset($_POST["txt_sr".$rowid]) && $_POST["txt_sr".$rowid] ? test_input($_POST["txt_sr".$rowid]) : '0';
										$amount=isset($_POST["txt_amt".$rowid]) && $_POST["txt_amt".$rowid] ? test_input($_POST["txt_amt".$rowid]) : '0';
										$er=isset($_POST["txt_ex".$rowid]) && $_POST["txt_ex".$rowid] ? test_input($_POST["txt_ex".$rowid]) : '0';
										$st=isset($_POST["txt_stax".$rowid]) && $_POST["txt_stax".$rowid] ? test_input($_POST["txt_stax".$rowid]) : '0';
										$discount=isset($_POST["txt_disc".$rowid]) && $_POST["txt_disc".$rowid] ? test_input($_POST["txt_disc".$rowid]) : '0';
										$supplier_rate=isset($_POST["txt_supr".$rowid]) && $_POST["txt_supr".$rowid] ? test_input($_POST["txt_supr".$rowid]) : '0';
										$cost_value=$amount;
										$listorder=0;
										$tot_quantity=$qty+$free+$replaced;
										$tot_quantity=$pack*$tot_quantity;
										$fields2=" invoice_index, invoiceno, product_index, product_id, 
										batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr, 
										amount, er, st, discount, supplier_rate, order_index, orderno, 
										cost_value, listorder";
										$values2=" $invoice_index, '$invoiceno', $product_index, '$product_id', 
										'$batch_id', $expiry_date, '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr', 
										'$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno', 
										'$cost_value', '$listorder'";
										if($product_index && $order_index && $batch_id && $pack && $qty && $mrp && $amount && $sr <= $mrp && $sr >= $cr )
										{
												$msg_dep=InsertQry($conn,"godown.purchase_invoice_d",$fields2,$values2);
												if($msg_dep && isset($_POST['btn_approve']) && $_POST['btn_approve']=="Approve")
												{
														////////////////////////////stock Updation  //////////////////
														$stock_row_exst=pg_query($conn,"SELECT stock_godown_m_index FROM 
															godown.stock_godown_m WHERE
															product_index='$product_index' and batch_id='$batch_id' and sel_price='$sr' ");
														if(pg_num_rows($stock_row_exst))
														{
																if($stock_row=pg_fetch_object($stock_row_exst))
																{
																		$stock_godown_m_index=$stock_row->stock_godown_m_index;
																		
																		$stock_field_val=" expiry_date= $expiry_date , tot_quantity=(tot_quantity+'$tot_quantity'), quantity=(quantity+'$tot_quantity'), 
																	   cr='$cr', mrp='$mrp',  packet='$pack',userid='$userid' ";
																		$stock_upd=UpdateQry($conn,"godown.stock_godown_m",$stock_field_val,"WHERE stock_godown_m_index='$stock_godown_m_index'");
																		if($stock_upd)
																		$error=0;
																		else
																		{
																				$error=1;
																				pg_query($conn,$ret_wrk);
																				break;
																		}
																}
														}
														else
														{
																$stock_fields=" product_index, product_id, batch_id, expiry_date, 
																tot_quantity, quantity, sel_price, cr, mrp, packet, userid";
																$stock_values=" '$product_index', '$product_id', '$batch_id', $expiry_date, 
																'$tot_quantity', '$tot_quantity', '$sr', '$cr', '$mrp', '$pack', '$userid'";
																$stock_ins=InsertQry($conn,"godown.stock_godown_m",$stock_fields,$stock_values);
																if($stock_ins)
																$error=0;
																else
																{
																		$error=1;
																		pg_query($conn,$ret_wrk);
																		break;
																}
														}
														
														
												
												}
												else if($msg_dep && isset($_POST['butn_save']) && $_POST['butn_save']=="Update")
												{
														$error=0;
												}
												else
												{
														$error=1;
														pg_query($conn,$ret_wrk);
														break;
												}
										}
								}
						}
						else
						{
								$error=1;
								pg_query($conn,$ret_wrk);
						}
						
						
						if($error==0 && isset($_POST['butn_save']) )
						{
								pg_query($conn,$com_wrk);
								$dis_msg="Purchase Invoice details Updated successfully";
						}
						else if($error==0 && isset($_POST['btn_approve']) )
						{
								$distn_order = pg_query($conn,"select distinct (order_index) from godown.purchase_invoice_d where invoice_index = '$invoice_index'" );
								while($row_order=pg_fetch_object($distn_order))
								{
										$order_index=$row_order->order_index;
										$ordered_prod = pg_query($conn, "select product_index, quantity from godown.godown_order_d where order_index  ='$order_index' ");
										while($prod_row = pg_fetch_object($ordered_prod))
										{
												$product_index=$prod_row->product_index;
												$quantity = $prod_row->quantity;
												
												$received_prod = pg_query($conn, " select pack as pack_qty ,qty,free,replaced from godown.purchase_invoice_d where order_index = ' $order_index ' and product_index = $product_index and invoice_index = $invoice_index ");
												
														if($prod_recei = pg_fetch_object ($received_prod) )
														{
																$pack = $prod_recei->pack_qty;
																$qty = $prod_recei-> qty;
																$free = $prod_recei -> free;
																$replaced = $prod_recei ->replaced;
																
																$tot_receive_qty=$qty+$free+$replaced;
																$tot_receive_qty=$tot_receive_qty * $pack;
																
																if($tot_receive_qty >= $quantity)
																{
																		$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Delivered'","WHERE order_index='$order_index'");
																		if($order_stat)
																		$error=0;
																		else
																		{
																				$error=1;
																				pg_query($conn,$ret_wrk);
																		}
																}
																
														}
												
										}
								}
								if($error==0)
								{
										pg_query($conn,$com_wrk);
										$dis_msg="Purchase Invoice details Approved successfully";
								}
								else
								{
										pg_query($conn,$ret_wrk);
										$dis_msg="Operation Failed";
								}
						}
						else
						{
								$dis_msg="Operation Failed.";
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
				msgalert($dis_msg);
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
                    <td ><input type="text" name="txt_amount" id="txt_amount" class="txtbox"  maxlength="20" readonly="true"/>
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