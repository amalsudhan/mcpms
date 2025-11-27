<?php
	if(!isset($_SESSION))  session_start();
	
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");
	include("../Refund/refund_items_ajax.js");
	include("../Counter/edit_color_change.js");
	include("../Parameter/mcpmsajax.js");
	include("debit_godown_edit_ajax.js");
	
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
	if(!$counter_index) $counter_index =8;
	 $current_shiftid = $_SESSION['shift_id_sess'];
	$roleid=$_SESSION['user_role']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_refund'];
	$_SESSION['pster_refund']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=1;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$refund_id=getNextRefundId($conn);
	$status=1;

	$rslt=pg_query($conn,"select max(debit_index) as rindx from manualdebitnote.godown_debit_note");
	$myRow=pg_fetch_object($rslt);
	$cst_indx=$myRow->rindx;
	if($cst_indx)
	{
	   $ref_id=getAfield($conn,"debit_noteno","manualdebitnote.godown_debit_note","where debit_index=$cst_indx");
	   $id=explode("DB",$ref_id);
	   $nxtid=$id[1]+1;
	   $nxt_cust_id='DB'.$nxtid;
	}
	else
	{
	 $nxtid=1784;
	 $nxt_cust_id='DB'.$nxtid;
	}


	function getDebitNotIndex()
	{
		$conn=dbconnect();
		$rslt=pg_query($conn,"select max(debit_index) as rindx from manualdebitnote.godown_debit_note");
		$myRow=pg_fetch_object($rslt);
		$cst_indx=$myRow->rindx;
		if($cst_indx)
		{
			$cst_indx+=1;
		}
		else{
			$cst_indx=1784;
		}
		return $cst_indx;

	}
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	if($_SERVER['REQUEST_METHOD']=="POST")
	{
			$beg_wrk="BEGIN WORK";
			$ret_wrk="ROLLBACK WORK";
			$com_wrk="COMMIT WORK";
			
			$debit_date = isset($_POST['txt_date']) && $_POST['txt_date'] ?getdbdate(test_input($_POST['txt_date'] )):'null';
			$debit_noteno = isset($_POST['txt_debit_no']) && $_POST['txt_debit_no'] ?test_input($_POST['txt_debit_no'] ):'';
			$invoice_no = isset($_POST['txt_invoice_no']) && $_POST['txt_invoice_no'] ?test_input($_POST['txt_invoice_no'] ):'';
			$invoice_date = isset($_POST['txt_invoice_date']) && $_POST['txt_invoice_date'] ?getdbdate(test_input($_POST['txt_invoice_date'] )):'null';
			//$receiver_name = isset($_POST['txt_receiver_name']) && $_POST['txt_receiver_name'] ?test_input($_POST['txt_receiver_name'] ):'';
			//$receiver_address = isset($_POST['txt_address']) && $_POST['txt_address'] ?test_input($_POST['txt_address'] ):'';
			//$receiver_gstno = isset($_POST['txt_gst_no']) && $_POST['txt_gst_no'] ?test_input($_POST['txt_gst_no'] ):'';
			$reason = isset($_POST['txt_remarks']) && $_POST['txt_remarks'] ?test_input($_POST['txt_remarks'] ):'';
			$ifsc = isset($_POST['txt_ifsc_code']) && $_POST['txt_ifsc_code'] ?test_input($_POST['txt_ifsc_code'] ):'';
			$bankname = isset($_POST['txt_bank_name']) && $_POST['txt_bank_name'] ?test_input($_POST['txt_bank_name'] ):'';
			$account_no = isset($_POST['txt_account_no']) && $_POST['txt_account_no'] ?test_input($_POST['txt_account_no'] ):'';
			
			//$total_deduction = isset($_POST['txt_ded_amt']) && $_POST['txt_ded_amt'] ?test_input($_POST['txt_ded_amt'] ):'0';
			$total_gst = isset($_POST['txt_tot_gst']) && $_POST['txt_tot_gst'] ?test_input($_POST['txt_tot_gst'] ):'0';
			$net_amount = isset($_POST['txt_net_amt']) && $_POST['txt_net_amt'] ?test_input($_POST['txt_net_amt'] ):'0';
			 
			$sup_id=isset($_POST['supplier']) && trim($_POST['supplier'] )? $_POST['supplier'] :'0';
			$sup_address=isset($_POST['txt_supaddress']) && trim($_POST['txt_supaddress'] )? $_POST['txt_supaddress'] :'';

			
			$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
			$userid = $cur_userid;

			$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_index");
			$debit_index=getDebitNotIndex();
			
			if(isset($_POST['butn_save']) && $_POST['butn_save'] == "Save"  )
			{
					$error = 0;
					pg_query ($conn, $beg_wrk);
					pg_query($conn,"LOCK TABLE manualdebitnote.godown_debit_note IN EXCLUSIVE MODE");
					
					if($debit_noteno  && $debit_date && $counter_index && $invoice_no  && $userid )
					{
							 $fields = "debit_noteno, debit_notedate, invoiceno, invoicedate,counter_index,counter_id, 
											supplier_index, accountnumber, bankname, ifsccode,remarks,
											userid,net_amount,total_gst,status,debit_index,supplier_address";
							 $values = "'$debit_noteno', '$debit_date','$invoice_no','$invoice_date', '$counter_index', '$counter_id', 
											$sup_index, '$account_no', '$bankname','$ifsc','$reason', '$userid',$net_amount,$total_gst,$status,$debit_index,'$sup_address'";
											
							pg_query($conn,"LOCK TABLE manualdebitnote.godown_debit_note IN EXCLUSIVE MODE");
							$main_insr =  InsertQry($conn,"manualdebitnote.godown_debit_note",$fields,$values);
							
							if($main_insr)
							{
									$debit_index = getAfield($conn,"id","manualdebitnote.godown_debit_note","where debit_noteno = '$debit_noteno' and counter_index = $counter_index ");
									$prod_num = isset($_POST['product_num']) && $_POST['product_num'] ?test_input($_POST['product_num'] ):' ';
									$prod_arr = split('~',$prod_num);
									$prod_arr[0] = 1;
									$listorder = 1;
									$refund_stat = 0;
									for($i=0; $i < count($prod_arr); $i++)
									{
											$product_index = isset($_POST['txt_product_code'.$prod_arr[$i]]) && $_POST['txt_product_code'.$prod_arr[$i]] ?test_input($_POST['txt_product_code'.$prod_arr[$i]] ):'0';
											$product_id =  getAfield($conn,"product_id","parameter.product_m","where product_index = '$product_index' ");
											
											$hsn_id = isset($_POST['txt_hsn'.$prod_arr[$i]]) && $_POST['txt_hsn'.$prod_arr[$i]] ?test_input($_POST['txt_hsn'.$prod_arr[$i]] ):'';
											$sr = isset($_POST['txt_sr'.$prod_arr[$i]]) && $_POST['txt_sr'.$prod_arr[$i]] ?test_input($_POST['txt_sr'.$prod_arr[$i]] ):'0';
											$qty = isset($_POST['txt_qty'.$prod_arr[$i]]) && $_POST['txt_qty'.$prod_arr[$i]] ?test_input($_POST['txt_qty'.$prod_arr[$i]] ):'0';
											$uom = isset($_POST['txt_uom'.$prod_arr[$i]]) && $_POST['txt_uom'.$prod_arr[$i]] ?test_input($_POST['txt_uom'.$prod_arr[$i]] ):'0';
											$amount = isset($_POST['txt_stock'.$prod_arr[$i]]) && $_POST['txt_stock'.$prod_arr[$i]] ?test_input($_POST['txt_stock'.$prod_arr[$i]] ):'0';
											$disc = isset($_POST['txt_disc'.$prod_arr[$i]]) && $_POST['txt_disc'.$prod_arr[$i]] ?test_input($_POST['txt_disc'.$prod_arr[$i]] ):'0';
                                            $disc_amount = isset($_POST['txt_disc_val'.$prod_arr[$i]]) && $_POST['txt_disc_val'.$prod_arr[$i]] ?test_input($_POST['txt_disc_val'.$prod_arr[$i]] ):'0';

                                            $taxable = isset($_POST['txt_taxable'.$prod_arr[$i]]) && $_POST['txt_taxable'.$prod_arr[$i]] ?test_input($_POST['txt_taxable'.$prod_arr[$i]] ):'0';
											$cgst_rate = isset($_POST['txt_cgst_rate'.$prod_arr[$i]]) && $_POST['txt_cgst_rate'.$prod_arr[$i]] ?test_input($_POST['txt_cgst_rate'.$prod_arr[$i]] ):'0';
											$sgst_rate = isset($_POST['txt_sgst_rate'.$prod_arr[$i]]) && $_POST['txt_sgst_rate'.$prod_arr[$i]] ?test_input($_POST['txt_sgst_rate'.$prod_arr[$i]] ):'0';
											$igst_rate = isset($_POST['txt_igst_rate'.$prod_arr[$i]]) && $_POST['txt_igst_rate'.$prod_arr[$i]] ?test_input($_POST['txt_igst_rate'.$prod_arr[$i]] ):'0';
											$cgst_amount = isset($_POST['txt_cgst_amount'.$prod_arr[$i]]) && $_POST['txt_cgst_amount'.$prod_arr[$i]] ?test_input($_POST['txt_cgst_amount'.$prod_arr[$i]] ):'0';
											$sgst_amount = isset($_POST['txt_sgst_amount'.$prod_arr[$i]]) && $_POST['txt_sgst_amount'.$prod_arr[$i]] ?test_input($_POST['txt_sgst_amount'.$prod_arr[$i]] ):'0';
											$igst_amount = isset($_POST['txt_igst_amount'.$prod_arr[$i]]) && $_POST['txt_igst_amount'.$prod_arr[$i]] ?test_input($_POST['txt_igst_amount'.$prod_arr[$i]] ):'0';
											$total_amount = isset($_POST['total_amount'.$prod_arr[$i]]) && $_POST['total_amount'.$prod_arr[$i]] ?test_input($_POST['total_amount'.$prod_arr[$i]] ):'0';
                                           // $expiry = isset($_POST['txt_expiry'.$prod_arr[$i]]) && $_POST['txt_expiry'.$prod_arr[$i]] ?getdbdate(test_input($_POST['txt_expiry'.$prod_arr[$i]] )):'null';
											
											$expiry = isset($_POST['txt_expiry'.$prod_arr[$i]]) && $_POST['txt_expiry'.$prod_arr[$i]]? getdbdate(test_input('01/'.$_POST['txt_expiry'.$prod_arr[$i]])) : 'null';

											
											$batch = isset($_POST['txt_batch'.$prod_arr[$i]]) && $_POST['txt_batch'.$prod_arr[$i]] ?test_input($_POST['txt_batch'.$prod_arr[$i]] ):'0';

                                            $remarks = isset($_POST['remarks'.$prod_arr[$i]]) && $_POST['remarks'.$prod_arr[$i]] ?test_input($_POST['remarks'.$prod_arr[$i]] ):'0';
                                           
                                            
											
											
											
											if($product_index  && $sr && $qty >= 0 )
											{
													$refund_stat = 1;
													$fields2 =  "debit_note_index, product_index, product_id, 
																		hsn, sr, qty, amount,taxable_value,cgst_rate,cgst_amount,sgst_rate,sgst_amount,igst_rate,igst_amount,total_amount,uom,discount,expiry_date,remarks,batch,discount_amount";
                                                                         $values2 =  "$debit_index, '$product_index', '$product_id', 
																		'$hsn_id',$sr,$qty,$amount,$taxable,$cgst_rate,$cgst_amount,$sgst_rate,$sgst_amount,$igst_rate,$igst_amount,$total_amount,'$uom',$disc,'$expiry','$remarks','$batch',$disc_amount";
													$dep_insr =  InsertQry($conn,"manualdebitnote.godown_debit_note_d",$fields2,$values2);
													if($dep_insr)
													{
															$error = 0;
															
													}
													else
													{
															$error =1;
															break;
													}
											}
									}

							}
							else
							$error = 1;
							
							if($error == 1)
							{
									pg_query($conn,$ret_wrk);
									$dis_msg = "Operation Failed";
							}
							
							else if($refund_stat == 1 && $error ==0 )
							{
									pg_query($conn,$com_wrk);
									//$dis_msg = "The amount refunded successfully!!!";refund_bill_array_s.phpwindow.open('refund_bill_array_12-08-17.php?billid=$bill_index'); 
									echo "<script> alert('The Debit Note Created successfully!!'); 
									window.parent.location.href='debit_note_godown.php';</script>";
									//print("<script> </script>");
							}
					}
					else
					{
							$dis_msg = "Please correectly insert all mandatory input fields";
							
					}
			}

			///////////////////UPDATE
			else if(isset($_POST['btn_approve']) && $_POST['btn_approve'] == "Update & Approve"  )
			{
					$error = 0;
					
					$debit_masterid_hid=isset($_POST['masterid_hid']) && trim($_POST['masterid_hid'] )? $_POST['masterid_hid'] :'0';
					$sup_address=isset($_POST['txt_supaddress']) && trim($_POST['txt_supaddress'] )? $_POST['txt_supaddress'] :'';
					$CurUsId=getCurUserId();
					$curnt_datedb=date('Y-m-d');
				
					pg_query ($conn, $beg_wrk);
					pg_query($conn,"LOCK TABLE manualdebitnote.godown_debit_note IN EXCLUSIVE MODE");
					
					if($debit_noteno  && $debit_date && $counter_index && $invoice_no  && $userid )
					{
							 $fields = "debit_noteno, debit_notedate, invoiceno, invoicedate,counter_index,counter_id, 
											supplier_index, accountnumber, bankname, ifsccode,remarks,
											userid,net_amount,total_gst,status,debit_index";
							 $values = "'$debit_noteno', '$debit_date','$invoice_no','$invoice_date', '$counter_index', '$counter_id', 
											$sup_index, '$account_no', '$bankname','$ifsc','$reason', '$userid',$net_amount,$total_gst,$status,$debit_index";
											
							pg_query($conn,"LOCK TABLE manualdebitnote.godown_debit_note IN EXCLUSIVE MODE");
							$app_status=2;//approved
							$main_update=UpdateQry($conn,"manualdebitnote.godown_debit_note","accountnumber='$account_no',bankname='$bankname',ifsccode='$ifsc',remarks='$reason',status='$app_status',net_amount=$net_amount,total_gst=$total_gst,supplier_address='$sup_address',approve_date='$curnt_datedb',approved_user=$CurUsId","where id=$debit_masterid_hid");
							//echo "update manualdebitnote.godown_debit_note set accountnumber='$account_no',bankname='$bankname',ifsccode='$ifsc',remarks='$reason',status='$app_status',net_amount=$net_amount,total_gst=$total_gst where id=$debit_masterid_hid ";
							if($main_update)
							{
								if($debit_masterid_hid)
								{
										$msg_dlt=pg_query($conn,"delete from manualdebitnote.godown_debit_note_d  where debit_note_index=$debit_masterid_hid");
										if($msg_dlt==false)
										{
											pg_query($conn,"ROLLBACK");
											$error=1;
										}
																		
								}

									$prod_num = isset($_POST['product_num']) && $_POST['product_num'] ?test_input($_POST['product_num'] ):' ';
									$prod_arr = split('~',$prod_num);
									$prod_arr[0] = 1;
									$listorder = 1;
									$refund_stat = 0;
									$debit_index=$debit_masterid_hid;


									for($i=0; $i < count($prod_arr); $i++)
									{
											
											
											$product_index = isset($_POST['txt_product_code'.$prod_arr[$i]]) && $_POST['txt_product_code'.$prod_arr[$i]] ?test_input($_POST['txt_product_code'.$prod_arr[$i]] ):'0';
											$product_id =  getAfield($conn,"product_id","parameter.product_m","where product_index = '$product_index' ");
											
											$hsn_id = isset($_POST['txt_hsn'.$prod_arr[$i]]) && $_POST['txt_hsn'.$prod_arr[$i]] ?test_input($_POST['txt_hsn'.$prod_arr[$i]] ):'';
											$sr = isset($_POST['txt_sr'.$prod_arr[$i]]) && $_POST['txt_sr'.$prod_arr[$i]] ?test_input($_POST['txt_sr'.$prod_arr[$i]] ):'0';
											$qty = isset($_POST['txt_qty'.$prod_arr[$i]]) && $_POST['txt_qty'.$prod_arr[$i]] ?test_input($_POST['txt_qty'.$prod_arr[$i]] ):'0';
											$uom = isset($_POST['txt_uom'.$prod_arr[$i]]) && $_POST['txt_uom'.$prod_arr[$i]] ?test_input($_POST['txt_uom'.$prod_arr[$i]] ):'0';
											$amount = isset($_POST['txt_stock'.$prod_arr[$i]]) && $_POST['txt_stock'.$prod_arr[$i]] ?test_input($_POST['txt_stock'.$prod_arr[$i]] ):'0';
											$disc = isset($_POST['txt_disc'.$prod_arr[$i]]) && $_POST['txt_disc'.$prod_arr[$i]] ?test_input($_POST['txt_disc'.$prod_arr[$i]] ):'0';
                                            $disc_amount = isset($_POST['txt_disc_val'.$prod_arr[$i]]) && $_POST['txt_disc_val'.$prod_arr[$i]] ?test_input($_POST['txt_disc_val'.$prod_arr[$i]] ):'0';

                                            $taxable = isset($_POST['txt_taxable'.$prod_arr[$i]]) && $_POST['txt_taxable'.$prod_arr[$i]] ?test_input($_POST['txt_taxable'.$prod_arr[$i]] ):'0';
											$cgst_rate = isset($_POST['txt_cgst_rate'.$prod_arr[$i]]) && $_POST['txt_cgst_rate'.$prod_arr[$i]] ?test_input($_POST['txt_cgst_rate'.$prod_arr[$i]] ):'0';
											$sgst_rate = isset($_POST['txt_sgst_rate'.$prod_arr[$i]]) && $_POST['txt_sgst_rate'.$prod_arr[$i]] ?test_input($_POST['txt_sgst_rate'.$prod_arr[$i]] ):'0';
											$igst_rate = isset($_POST['txt_igst_rate'.$prod_arr[$i]]) && $_POST['txt_igst_rate'.$prod_arr[$i]] ?test_input($_POST['txt_igst_rate'.$prod_arr[$i]] ):'0';
											$cgst_amount = isset($_POST['txt_cgst_amount'.$prod_arr[$i]]) && $_POST['txt_cgst_amount'.$prod_arr[$i]] ?test_input($_POST['txt_cgst_amount'.$prod_arr[$i]] ):'0';
											$sgst_amount = isset($_POST['txt_sgst_amount'.$prod_arr[$i]]) && $_POST['txt_sgst_amount'.$prod_arr[$i]] ?test_input($_POST['txt_sgst_amount'.$prod_arr[$i]] ):'0';
											$igst_amount = isset($_POST['txt_igst_amount'.$prod_arr[$i]]) && $_POST['txt_igst_amount'.$prod_arr[$i]] ?test_input($_POST['txt_igst_amount'.$prod_arr[$i]] ):'0';
											$total_amount = isset($_POST['total_amount'.$prod_arr[$i]]) && $_POST['total_amount'.$prod_arr[$i]] ?test_input($_POST['total_amount'.$prod_arr[$i]] ):'0';
											$expiry = isset($_POST['txt_expiry'.$prod_arr[$i]]) && $_POST['txt_expiry'.$prod_arr[$i]]? getdbdate(test_input('01/'.$_POST['txt_expiry'.$prod_arr[$i]])) : 'null';
											$batch = isset($_POST['txt_batch'.$prod_arr[$i]]) && $_POST['txt_batch'.$prod_arr[$i]] ?test_input($_POST['txt_batch'.$prod_arr[$i]] ):'0';
                                            $remarks = isset($_POST['remarks'.$prod_arr[$i]]) && $_POST['remarks'.$prod_arr[$i]] ?test_input($_POST['remarks'.$prod_arr[$i]] ):'0';
											
											
											if($product_index  && $sr && $qty >= 0 )
											{
													$refund_stat = 1;
													$fields2 =  "debit_note_index, product_index, product_id, 
																		hsn, sr, qty, amount,taxable_value,cgst_rate,cgst_amount,sgst_rate,sgst_amount,igst_rate,igst_amount,total_amount,uom,discount,expiry_date,remarks,batch,discount_amount";
													 $values2 =  "$debit_index, '$product_index', '$product_id', 
																		'$hsn_id',$sr,$qty,$amount,$taxable,$cgst_rate,$cgst_amount,$sgst_rate,$sgst_amount,$igst_rate,$igst_amount,$total_amount,'$uom',$disc,'$expiry','$remarks','$batch',$disc_amount";
													$dep_insr =  InsertQry($conn,"manualdebitnote.godown_debit_note_d",$fields2,$values2);


													if($dep_insr)
													{
															$error = 0;
															
													}
													else
													{
															$error =1;
															break;
													}
											}
									}

							}
							else
							$error = 1;
							
							if($error == 1)
							{
									pg_query($conn,$ret_wrk);
									$dis_msg = "Operation Failed";
							}
							
							else if($refund_stat == 1 && $error ==0 )
							{
									pg_query($conn,$com_wrk);
									//$dis_msg = "The amount refunded successfully!!!";refund_bill_array_s.phpwindow.open('refund_bill_array_12-08-17.php?billid=$bill_index'); 
									echo "<script> alert('The Debit Update/Approved successfully!!'); 
									window.parent.location.href='debit_note_godown.php';</script>";
									//print("<script> window.parent.location.href='refund_items.php';</script>");
							}
					}
					else
					{
							$dis_msg = "Please correectly insert all mandatory input fields";
							
					}
			}

			///END///////////////////
			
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
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function goexport_rpt(rpttype)
		{
			if(rpttype==1)//pdf
			{
				var id=document.getElementById("masterid_hid").value;
				window.open ('debit_note__gdwn_pdf.php?id='+id);
			}
			else if(rpttype==2)//EXCEL
			{
				var id=document.getElementById("masterid_hid").value;
				window.open ('debit_note_godown_excel.php?id='+id);

			}
			
		}
		function toAmountCal(rowid)
		{
				var rate = parseFloat(document.getElementById('txt_sr'+rowid).value.trim());
				if(!rate) rate = 0;
				var actual_qty = parseFloat(document.getElementById('txt_qty'+rowid).value.trim());
				if(!actual_qty) actual_qty = 0;
				document.getElementById('txt_stock'+rowid).value = 0;
				document.getElementById('txt_taxable'+rowid).value = 0;
				 var cgst=parseFloat(document.getElementById('txt_cgst_amount'+rowid).value.trim());
				 var sgst=parseFloat(document.getElementById('txt_sgst_amount'+rowid).value.trim());
				 var igst=parseFloat(document.getElementById('txt_igst_amount'+rowid).value.trim());
				 if(!cgst) cgst = 0; if(!sgst) sgst = 0; if(!igst) igst = 0;
                 var disc_Per=parseFloat(document.getElementById('txt_disc'+rowid).value.trim());
                if(!disc_Per) disc_Per=0;
                


				if(rate &&  actual_qty)
				{
                        if(disc_Per>0)
                        {
                            var gross=(rate*actual_qty);
                            var discount=parseFloat((gross*disc_Per)/100);
                            //var gross_with_disc=gross_with_disc.toFixed(2);
                            if(discount)
                            {
                                document.getElementById('txt_disc_val'+rowid).value =discount;
                                document.getElementById('txt_stock'+rowid).value = parseFloat(gross-discount).toFixed(2);
                                document.getElementById('txt_taxable'+rowid).value = parseFloat(gross-discount).toFixed(2);
                            }
                            else
                            {
                                document.getElementById('txt_disc_val'+rowid).value =0;
                                document.getElementById('txt_stock'+rowid).value = (rate*actual_qty).toFixed(2);
                                document.getElementById('txt_taxable'+rowid).value = (rate*actual_qty).toFixed(2);
                            }
                        }
                        else
                        {
                            document.getElementById('txt_disc_val'+rowid).value =0;
                            document.getElementById('txt_stock'+rowid).value = (rate*actual_qty).toFixed(2);
                            document.getElementById('txt_taxable'+rowid).value = (rate*actual_qty).toFixed(2);
                        }
						var total_amount1=(rate*actual_qty)+cgst+sgst+igst;
						var total_amount=total_amount1.toFixed(2);
						document.getElementById('total_amount'+rowid).value =total_amount;
						toTotalReturned();
						return true;
				}
				
		}
		function gstAmountcalc(rowid)
		{
			
            


           var totalamnount=document.getElementById('txt_stock'+rowid).value;
		   var cgst_rate=document.getElementById('txt_cgst_rate'+rowid).value; 
		   tot_cgst_each=totalamnount * cgst_rate/100;
		   if(!tot_cgst_each) tot_cgst_each=0;
		   document.getElementById('txt_cgst_amount'+rowid).value=tot_cgst_each.toFixed(2);
		   var cgst_amount=parseFloat(document.getElementById('txt_cgst_amount'+rowid).value);

		   if(!cgst_amount) cgst_amount=0;

			var sgst_rate=document.getElementById('txt_sgst_rate'+rowid).value; 
			tot_sgst_each=totalamnount * sgst_rate/100;
			if(!tot_sgst_each) tot_sgst_each=0;
			document.getElementById('txt_sgst_amount'+rowid).value=tot_sgst_each.toFixed(2);
			var sgst_amount=parseFloat(document.getElementById('txt_sgst_amount'+rowid).value);
			if(!sgst_amount) sgst_amount=0;

		   var igst_rate=document.getElementById('txt_igst_rate'+rowid).value; 
		   tot_igst_each=totalamnount * igst_rate/100;
		   if(!tot_igst_each) tot_igst_each=0;
		   document.getElementById('txt_igst_amount'+rowid).value=tot_igst_each.toFixed(2);
		   var igst_amount=parseFloat(document.getElementById('txt_igst_amount'+rowid).value);
		   if(!igst_amount) igst_amount=0;


		   var grand_total_amount1=parseFloat(totalamnount)+parseFloat(cgst_amount)+parseFloat(sgst_amount)+parseFloat(igst_amount);
		 
			var grand_total_amount=grand_total_amount1.toFixed(2);
			

		   document.getElementById('total_amount'+rowid).value =grand_total_amount;
		   toTotalReturned();
		   return true;




		}
		function toTotalReturned()
		{
			
				var prod_num = document.getElementById('product_num').value.trim();
				//alert("yes"+prod_num)
				prod_arr = prod_num.split('~');
				prod_arr[0] = 1;
				var total = 0;
				var tot_cgst=0;
				var tot_sgst=0;
				var tot_igst=0;
				for(i=0; i<prod_arr.length;i++)
				{
						amt = parseFloat(document.getElementById('txt_stock'+prod_arr[i]).value.trim());
						var cgst_rate=document.getElementById('txt_cgst_rate'+prod_arr[i]).value; 
						tot_cgst_each=amt * cgst_rate/100;
						tot_cgst=tot_cgst+tot_cgst_each;

						var sgst_rate=document.getElementById('txt_sgst_rate'+prod_arr[i]).value; 
						tot_sgst_each=amt * sgst_rate/100;
						tot_sgst=tot_sgst+tot_sgst_each;

						var igst_rate=document.getElementById('txt_igst_rate'+prod_arr[i]).value; 
						tot_igst_each=amt * igst_rate/100;
						tot_igst=tot_igst+tot_igst_each;

						if(!amt) amt = 0;
						total += amt;
						pay_amount=parseFloat(total)+parseFloat(tot_cgst)+parseFloat(tot_sgst)+parseFloat(tot_igst);
						//alert(">>>"+pay_amount);
						gst_amount=parseFloat(tot_cgst)+parseFloat(tot_sgst)+parseFloat(tot_igst);
				}
				//alert(">>>"+pay_amount);
				document.getElementById('txt_net_amt').value = pay_amount.toFixed(2);
				document.getElementById('txt_tot_gst').value = gst_amount.toFixed(2);
				//toDeductedAmt();
				return;
		}
		function toDeductedAmt()
		{
				var deduct_percent = parseFloat(document.getElementById('txt_deduct').value.trim());
				if(!deduct_percent) deduct_percent = 0;
				var tot_returned_amt = parseFloat(document.getElementById('txt_tot_returned').value.trim());
				if(!tot_returned_amt) tot_returned_amt = 0;
				var billAmt = parseFloat(document.getElementById('txt_bill_amt').value.trim());
				if(!billAmt) billAmt = 0;
				document.getElementById('txt_net_amt').value = (billAmt - tot_returned_amt).toFixed(2);
				deduct_amt = (tot_returned_amt*deduct_percent)/100;
				document.getElementById('txt_ded_amt').value =  deduct_amt.toFixed(2);
				document.getElementById('txt_refund_amt').value = (tot_returned_amt - deduct_amt).toFixed(2);
				return;
		}
		function fullvalid(btnid)
		{
				if(document.getElementById('txt_debit_no').value == "" || document.getElementById('txt_debit_no').value ==0)
				{
						alert("Please enter Debit note number  !!");
						document.getElementById('txt_debit_no').focus();
						return false;
				}
				else if(!document.getElementById('txt_date').value.trim())
				{
						alert("Please Enter a Date !!");
						document.getElementById('txt_date').focus();
						return false;
				}
				
				else if(!document.getElementById('txt_invoice_no').value )
				{
						alert("Please Enter Invoice No !!");
						document.getElementById('txt_invoice_no').focus();
						return false;
				}
				else if(!document.getElementById('txt_invoice_date').value )
				{
						alert("Please Enter Invoice Date !!");
						document.getElementById('txt_invoice_date').focus();
						return false;
				}
				
				else 
				{ 
				//alert("in");
				//alert(btnid);
				if(btnid=='butn_save')
				{
				 //alert("1");
				 document.getElementById('butn_save').style.display='none';
				}
				
				return true;
				
				}
		}
		function resetall()
		{
			window.parent.location.href='debit_note_expiry.php';
		}
		function addmoreproduct()
		{
			
			var times=document.getElementById("product_num").value;
			
			if(times=="")
			{
				timesdis=2;
				
			}
			else
			{
				var sp_vlu=times.split('~')
				var len=sp_vlu.length;
				var vlaid=sp_vlu[len-1];
				timesdis=parseInt(vlaid);
				timesdis=timesdis+1;
			}
			var product_prev=timesdis-1;
			
			if(!document.getElementById("txt_product"+product_prev).value)
			{
				alert("Please Select Product");
				document.getElementById("txt_product"+product_prev).focus();
				return false;
				
			}
			else
			if(!document.getElementById("txt_qty"+product_prev).value)
			{
				alert("Please Enter Quantity");
				document.getElementById("txt_qty"+product_prev).focus();
				return false;
			}
			else
			{
			
				document.getElementById('added'+timesdis).style.display="";
				
				vlaid=times+'~'+timesdis;
				
				document.getElementById("product_num").value=vlaid;
			}
		}
		function delproduct(im)
		{
			//alert(document.getElementById("butn_save").value);
			// if(document.getElementById("butn_save").value=="Update")
			// {
			// 	var dlt=document.getElementById("delt_hid").value;
			// 	var dlt=dlt+'~'+im;
				
			// 	document.getElementById("delt_hid").value=dlt;
			// }
			var times=document.getElementById("product_num").value;
			//alert(times)
			var sp_vlu=times.split('~')
			var len=sp_vlu.length;
			var dispvl="";
			
			
			for(var j=0;j<=len-1;j++)
			{  
				if(sp_vlu[j]==im)
				{
					
					clear_row(im);
					document.getElementById('added'+im).style.display="none";
					sp_vlu[j]=0;
					
				}
				if(sp_vlu[j]!="")
				{
					dispvl=dispvl+'~'+sp_vlu[j];
					
				}
				
			}
			
			document.getElementById("product_num").value=dispvl;

			toTotalReturned();
			
		}
		function clear_row(im)
		{
		
		document.getElementById("txt_product"+im).value="";
		document.getElementById("txt_product_code"+im).value="";
		document.getElementById("txt_index"+im).value="";
		document.getElementById("txt_hsn"+im).value="";
		document.getElementById("txt_taxable"+im).value="";
		document.getElementById("txt_sr"+im).value="";
		document.getElementById("txt_qty"+im).value="";
		document.getElementById("txt_stock"+im).value="";
		document.getElementById("txt_hid_id"+im).value="";
		document.getElementById("total_amount"+im).value="";
		//toTotalReturned();
		}
	</script>

<script>
function supautocomplete()
	{
	 $(document).ready(function(){
		//alert('IN..........')
		$( "#suppliername" ).autocomplete({
		source: '../Godown/searchsupl_man.php',
		minLength: 1,
		focus: function( event, ui ) { // What happens when an autocomplete result is focused on
					$("#suppliername").val( ui.item.value );
					return false;
			  },
			  select: function ( event, ui ) { // What happens when an autocomplete result is selected
				  $("#suppliername").val( ui.item.value );
				  $('#supplier').val( ui.item.id );
			  }
		});
		
	});
	if(document.getElementById("suppliername").value=="")
	document.getElementById("supplier").value=="";
	}
	function split_supplier(value)
		{
		var split_value=value.split('***');
		document.getElementById("suppliername").value=split_value[0];
		}


		
function pdtautocomplete(val)
{ 
	
	var supp_id=document.frm.supplier.value;
	//alert(supp_id)
	if(supp_id)
	{
		  $(document).ready(function(){
		  $("#txt_product"+val).autocomplete({
			   source: '../Godown/searchsupl_man1.php?supplier_id='+supp_id, // The source of the AJAX results
				minLength: 1, // The minimum amount of characters that must be typed before the autocomplete is triggered
				focus: function( event, ui ) { // What happens when an autocomplete result is focused on
					$("#txt_product"+val).val( ui.item.value );
					return false;
			  },
			  select: function ( event, ui ) { // What happens when an autocomplete result is selected
				//alert(ui.item.value)
				  $("#txt_product"+val).val( ui.item.value );
				  $('#txt_product_code'+val).val( ui.item.id );
			  }
		  });
		});
	}
	else
	{
	alert("Please Choose Supplier Id!"); 
	return false;
	}
	if(document.getElementById("txt_product"+val).value=="")
	clear_row(val);
}
/***********************************************************************************************/

// document.addEventListener('keydown', function(k) {
//     if (k.keyCode == 13) { // Check if Enter key is pressed
//         if (k.target.tagName == 'TEXTAREA') { // Only prevent Enter outside textarea
//             k.preventDefault(); // Prevent default action (e.g., form submission)
//             // Your custom code here (e.g., trigger another event)
//             console.log("Enter key pressed outside textarea");
//         }
//     }
// });



$(document).keypress(function(k)
						{
							
							//console.log(k.keyCode);		
								if (k.keyCode == 13 && k.target.tagName !== 'TEXTAREA') 
								{

									
								var times=document.getElementById("product_num").value;
			
								if(times=="")
								{
									timesdis=2;
									
								}
								else
								{
									var sp_vlu=times.split('~')
									var len=sp_vlu.length;
									var vlaid=sp_vlu[len-1];
									timesdis=parseInt(vlaid);
									timesdis=timesdis+1;
									
								}
								var val=confirm("Do yo want to add more product");
								
								if(val==true)
								{
								addmoreproduct();
								document.getElementById("txt_product"+timesdis).focus();
								return false;
								}
								else
								{
								//alert("cxzzzzzzzzzz");
								 //var btnid="btn_save";
								 //fullvalid(btnid)
								  document.getElementById("btn_save").focus();
								 /*var valsave=confirm("Do yo want to save");
								 if(valsave==true)
								 {
								  return true;
								 }
								 else
								 return false;*/
								}
								}
							
						});
						/****************************************************************************************************************************/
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
	<input type="hidden" name="img_id" id="img_id" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="masterid_hid" id="masterid_hid" value="">

	
	<table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>DEBIT NOTE</b></td>
		</tr>
		<tr>
		<td colspan="4" >
		          <fieldset  class="fieldsetnew1" >
				  <table width="100%">
                        <tr>
                            <td width="25%" align="left"><label>Debit Note No<span class="mandatory">*</span></label> </td>
                            <td width="5%">:</td>
                            <td width="20%"><input type="text" name="txt_debit_no" id="txt_debit_no" class="txtbox"  maxlength="20" readonly="yes" value="<?php print($nxt_cust_id)?>" ></td>
                            <td width="20%" align="left"><label>Date<span class="mandatory">*</span></label> </td>
                            <td width="5%">:</td>
                            <td width="25%"><input type="text" name="txt_date" id="txt_date" value="<?php echo $curnt_date; ?>" onBlur="checkDate(this);" class="txtbox" maxlength="10" ></td>
                        </tr>
                        <tr>
                            <td align="left" width="25%" ><label>Invoice No.<span class="mandatory">*</span></label> </td>
                            <td width="5%">:</td>
                            <td width="20%"><input name="txt_invoice_no" id="txt_invoice_no" type="text" autocomplete="off" class="txtbox" maxlength="200" ></td>
                            <td width="20%" align="left"><label>Invoice Date<span class="mandatory">*</span></label></td>
                            <td  width="5%">:</td>
                            <td width="25%"><input type="text" name="txt_invoice_date" id="txt_invoice_date" onBlur="checkDate(this);" class="txtbox" maxlength="10" ></td>
                        </tr>
                        <tr>
						<td align="left" width="25%"><label>Receiver Name (Supplier Id):</label></td>
						<td width="5%">:</td>
						<td width="20%"><input type="text" name="suppliername" id="suppliername" autofocus="autofocus" class="txtbox" maxlength="100" onKeyPress="supautocomplete();" onChange="split_supplier(this.value);return ajaxpagemcpms('Load_product');"><input type="hidden" name="supplier" id="supplier" value="">
						<input type="hidden" name="img_id" id="img_id" value=""></td>
						<td width="20%" align="left"><label>Bank Name:</label></td>
						<td  width="5%">:</td>
						<td width="25%"><input type="text" name="txt_bank_name" id="txt_bank_name" class="txtbox"></td>
                        </tr>
                        
                        <tr>
                            <td align="left" width="25%" ><label>Account Number:</label></td>
                            <td width="5%">:</td>
                            <td width="20%"><input type="text" name="txt_account_no" id="txt_account_no" class="txtbox"></td>
                            <td width="20%" align="left"><label>IFSC Code:</label></td>
                            <td width="5%">:</td>
                            <td width="25%"><input type="text" name="txt_ifsc_code" id="txt_ifsc_code" class="txtbox"></td>
                        </tr>
						<tr>
                            <td align="left" width="25%" ><label>Remarks:</label></td>
                            <td width="5%">:</td>
                          
                            <td width="70%"><textarea name="txt_remarks" id="txt_remarks" cols="50" rows="3"></textarea></td>

							<td align="left" width="25%" ><label>Supplier Address:</label></td>
                            <td width="5%">:</td>
                          
                            <td width="70%"><textarea name="txt_supaddress" id="txt_supaddress" cols="50" rows="3"></textarea></td>
                        </tr>
                    </table>
          		 </fieldset>
         </td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
		<td colspan="4" >
			<div style="overflow:auto;width=950px; ">
		    <fieldset   class="fieldsetnew1">
			
			<table width="100%" height="163">
			<tr>
				
		  		<td colspan="6" ><legend>Product Details</legend></td>
		 		 <td colspan="1"></td>
		  	</tr>
		<tr bgcolor="#CC9999">
			<th width="27%" align="center" class="tdtr1s">Product Name</th>
			<th width="11%" align="center" class="tdtr1s">HSN Code</th>
            <th width="11%" align="center" class="tdtr1s">UOM</th>
            <th width="11%" align="center" class="tdtr1s">Batch</th>
            <th width="11%" align="center" class="tdtr1s">Expiry</th>
			
			<th width="11%" align="center" class="tdtr1s">Qty</th>
			<th width="11%" align="center" class="tdtr1s">Rate</th>
            <th width="11%" align="center" class="tdtr1s">Dis%</th>

			<th width="11%" align="center" class="tdtr1s">Amount</th>

			<th width="11%" align="center" class="tdtr1s">Taxable Value</th>
            <th colspan="2" align="center" class="tdtr1s">CGST</th>
            <th colspan="2" align="center" class="tdtr1s">SGST</th>
            <th colspan="2" align="center" class="tdtr1s">IGST</th>
			<th width="11%" align="center" class="tdtr1s">Total</th>
			<th width="3%" align="center" class="tdtr1s">Remarks</th>
		</tr>
        <tr bgcolor="#CC9999">
        <!-- Sub-Headers for the tax columns -->
        <th width="27%" align="center" class="tdtr1s"></th>
			<th width="11%" align="center" class="tdtr1s"></th>
			<th width="11%" align="center" class="tdtr1s"></th>
			<th width="11%" align="center" class="tdtr1s"></th>
			<th width="11%" align="center" class="tdtr1s"></th>
            <th width="11%" align="center" class="tdtr1s"></th>
			<th width="11%" align="center" class="tdtr1s"></th>
			<th width="11%" align="center" class="tdtr1s"></th>
            <th width="11%" align="center" class="tdtr1s"></th>

			<th width="11%" align="center" class="tdtr1s"></th>

        <th width="5%" align="center" class="tdtr1s">Rate</th>
        <th width="6%" align="center" class="tdtr1s">Amount</th>
        <th width="5%" align="center" class="tdtr1s">Rate</th>
        <th width="6%" align="center" class="tdtr1s">Amount</th>
        <th width="5%" align="center" class="tdtr1s">Rate</th>
        <th width="6%" align="center" class="tdtr1s">Amount</th>
		<th width="11%" align="center" class="tdtr1s"></th>
        <th width="11%" align="center" class="tdtr1s"></th>
    </tr>
		<tr>
		<?php
		//echo $sup_index;
		?>
			<input type="hidden" name="txt_hid_id1" id="txt_hid_id1" value="">
			<td align="center" nowrap="nowrap"><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge1" onKeyPress="return pdtautocomplete(1);">
			<!--<input type="text" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge1" >-->
			<input type="hidden" name="txt_product_code1" id="txt_product_code1" class="txtboxavrg"/>
			<input type="hidden" name="txt_index1" id="txt_index1" class="txtboxavrg"/>
		</td>
			<td align="center"><input type="text" name="txt_hsn1" id="txt_hsn1" value="" class="txtboxavrg" ></td>

            <td align="center"><input type="text" name="txt_uom1" id="txt_uom1" value="" class="txtboxavrg" ></td>
            <td align="center"><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg" ></td>
            <td align="center"><input type="text" name="txt_expiry1" id="txt_expiry1" value="" class="txtboxavrg" onblur="checkDate_mY(this);" maxlength="7"></td>

			<td align="center"><input type="text" name="txt_qty1" id="txt_qty1" value="" class="txtboxavrg" maxlength="10" onChange ="return toAmountCal(1);">
			<td align="center"><input type="text" name="txt_sr1" id="txt_sr1" value="" class="txtboxavrg" maxlength="10" onChange ="return toAmountCal(1);"></td>
            <td align="center"><input type="text" name="txt_disc1" id="txt_disc1" value="" class="txtboxavrg" maxlength="5"  onChange ="return toAmountCal(1);" ><input type="hidden" name="txt_disc_val1" id="txt_disc_val1" value="" class="txtboxavrg" maxlength="5"   ></td>

            <td align="center"><input type="text" name="txt_stock1" id="txt_stock1" value="" class="txtboxavrg" maxlength="5" readonly ></td>

			<td align="center"><input type="text" name="txt_taxable1" id="txt_taxable1" value="" class="txtboxavrg" readonly></td>
           
            </td>
            <td align="center"><input type="text" name="txt_cgst_rate1" id="txt_cgst_rate1" value="" class="txtboxavrg"  onChange ="return gstAmountcalc(1)"></td>
			<td align="center"><input type="text" name="txt_cgst_amount1" id="txt_cgst_amount1" value="" class="txtboxavrg" readonly></td>
			<td align="center"><input type="text" name="txt_sgst_rate1" id="txt_sgst_rate1" value="" class="txtboxavrg" maxlength="5"  onChange ="return gstAmountcalc(1)"></td>
			<td align="center"><input type="text" name="txt_sgst_amount1" id="txt_sgst_amount1" value="" class="txtboxavrg" maxlength="10" readonly></td>
			<td align="center"><input type="text" name="txt_igst_rate1" id="txt_igst_rate1" value="" class="txtboxavrg" maxlength="5"  onChange ="return gstAmountcalc(1)"></td>
			<td align="center"><input type="text" name="txt_igst_amount1" id="txt_igst_amount1" value="" class="txtboxavrg" maxlength="10" readonly ></td>
			<td align="center"><input type="text" name="total_amount1" id="total_amount1" value="" class="txtboxavrg" readonly></td>
            <td align="center"><input type="text" name="remarks1" id="remarks1" value="" class="txtboxavrg" ></td>

            <td align="center"><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="addmoreproduct();"/></td>
		</tr>
		<?php
		for($im=2;$im<=200;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="">
			<td align="center" nowrap="nowrap"><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge1" onKeyPress="return pdtautocomplete('<?php echo $im ?>',this.value);" onChange="split_product(this.value,<?php echo $im ?>);return load_product_details(this.value,'<?php echo $im ?>');"></td>
			<td align="center"><input type="text" name="txt_hsn<?php echo $im ?>" id="txt_hsn<?php echo $im ?>" value="" class="txtboxavrg" ></td>
			
            <td align="center"><input type="text" name="txt_uom<?php echo $im ?>" id="txt_uom<?php echo $im ?>" value="" class="txtboxavrg" ></td>
            <td align="center"><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="txtboxavrg" ></td>
            <td align="center"><input type="text" name="txt_expiry<?php echo $im ?>" id="txt_expiry<?php echo $im ?>" onblur="checkDate_mY(this);" value="" class="txtboxavrg" maxlength="7"></td>

            <td align="center"><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="txtboxavrg" onChange ="return toAmountCal(<?php echo $im?>);"></td>
			<td align="center"><input type="text" name="txt_sr<?php echo $im ?>" id="txt_sr<?php echo $im ?>" value="" class="txtboxavrg" onChange ="return toAmountCal(<?php echo $im?>);"></td>
            <td align="center"><input type="text" name="txt_disc<?php echo $im ?>" id="txt_disc<?php echo $im ?>" value="" class="txtboxavrg" maxlength="5"  onChange ="return toAmountCal(<?php echo $im?>);"><input type="hidden" name="txt_disc_val<?php echo $im ?>" id="txt_disc_val<?php echo $im ?>" value="" class="txtboxavrg" maxlength="5"   ></td>

            <td align="center"><input type="text" name="txt_stock<?php echo $im ?>" id="txt_stock<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10" readonly ></td>
			<td align="center"><input type="text" name="txt_taxable<?php echo $im ?>" id="txt_taxable<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10" readonly >
			<td align="center"><input type="text" name="txt_cgst_rate<?php echo $im ?>" id="txt_cgst_rate<?php echo $im ?>" value="" class="txtboxavrg" onChange ="return gstAmountcalc(<?php echo $im?>);"  ></td>
			<td align="center"><input type="text" name="txt_cgst_amount<?php echo $im ?>" id="txt_cgst_amount<?php echo $im ?>" value="" class="txtboxavrg" readonly></td>
			<td align="center"><input type="text" name="txt_sgst_rate<?php echo $im ?>" id="txt_sgst_rate<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10" onChange ="return gstAmountcalc(<?php echo $im?>);"></td>
			<td align="center"><input type="text" name="txt_sgst_amount<?php echo $im ?>" id="txt_sgst_amount<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10" readonly></td>
			<td align="center"><input type="text" name="txt_igst_rate<?php echo $im ?>" id="txt_igst_rate<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10" onChange ="return gstAmountcalc(<?php echo $im?>);"></td>
			<td align="center"><input type="text" name="txt_igst_amount<?php echo $im ?>" id="txt_igst_amount<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10" readonly></td>
			<td align="center"><input type="text" name="total_amount<?php echo $im ?>" id="total_amount<?php echo $im ?>" value="" class="txtboxavrg" ></td>
            <td align="center"><input type="text" name="remarks<?php echo $im ?>" id="remarks<?php echo $im ?>" value="" class="txtboxavrg" ></td>

            <input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" class="txtboxavrg"/>
            <input type="hidden" name="txt_index<?php echo $im ?>" id="txt_index<?php echo $im ?>" class="txtboxavrg"/>        
            </td>
			<td align="center"><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>
		</tr>
		<?php
		}
		?>
		</table>
		    </fieldset></div></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
		  <td height="182" colspan="4" ><fieldset  class="fieldsetnew1" >
            <table width="100%" >
              <tr>
                <td colspan="4" ><legend>Summary</legend>
                    </td>
              </tr>
             
              <tr>
                <td  align="left">Total GST </td>
                <td  >:</td>
                <td ><input name="txt_tot_gst" id="txt_tot_gst" type="text" readonly="true"></td>
              </tr>
              <!-- <tr>
                <td width="149" align="left">Discount Amount </td>
                <td width="6" >:</td>
                <td width="144" ><input name="txt_ded_amt" id="txt_ded_amt" type="text" readonly="true"></td>
              </tr> -->
			     <tr>
                <td width="149"  align="left">Net Amount </td>
                <td width="6"  >:</td>
                <td width="144" ><input name="txt_net_amt" id="txt_net_amt" type="text" readonly="true"></td>
              </tr>
             
           
			    <tr>
                <td colspan="4" align="center">
				
              </tr>
            </table>
		    </fieldset></td>
		  <td colspan="2">&nbsp;</td>
	  </tr>
		<tr>
			<td width="17%">&nbsp;</td>
			<td width="1%"></td>
			<td width="36%" align="right">
			<input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>/>
			<input type="submit" name="btn_approve" id="btn_approve" class="button1m" value="Update & Approve" onClick="return fullvalid(this.id);" style=" display : none ">
			<input type="button" name="butn_print_off" id="butn_print_off" class="button1m" value="Print" onClick="return goexport_rpt(1);" style="display:none;">
			<input type="button" name="butn_excel" id="butn_excel" class="button1m" value="Excel" onClick="return goexport_rpt(2);" style="display:none;">

			<td width="40%" align="left"><input type="reset" class="button1m" name="butn_clear" id="butn_clear" value="Clear" onClick="return resetall();"/></td></td>
			<td width="5%">&nbsp;</td>
			<td width="1%"></td>
			
		</tr>
		</table>
		</form>
		<table width="80%" align="center">
		<tr>
			<td ><table id="refund_item_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th >Debit Note Number</th>
		<th > Date</th>
		<th >Invoice No</th>
		<th >Invoice Date </th>
		<th >Approve Status </th>
		<th >Edit </th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
	  <th >Debit Note Number</th>
		<th > Date</th>
		<th >Invoice No</th>
		<th >Invoice Date </th>
		<th >Approve Status </th>
		<th >Edit </th>
	</tr>
	</tfoot>
	</table></td>
		</tr>
		</table>
		<script>
			function checkDate_mY(input) {
				//alert(input)
				var datePattern = /^(0?[1-9]|1[0-2])\/\d{4}$/; // Regular expression for m/yyyy format
				var dateValue = input.value;

				if (!datePattern.test(dateValue)) {
				alert("Invalid date. Please enter the date in mm/yyyy format.");
				input.focus();
				}
}
	   </script>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#refund_item_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 4 }],
					"sAjaxSource": "debit_note_godown_grid.php"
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
		// function load_excel_report(id)
		// {
		// 	window.open ('debit_note_excel.php?id='+id);
		// }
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
function getNextRefundId($conn)
{
		$cryr=date('y');
		$nxt_rf="SELECT refund_id
  			FROM counter.refund_m 
			order by to_number(refund_id,'999999999999999999999999999999') desc limit 1";
		//$rslt=pg_query($conn,"select max(refund_index) as refund_index from counter.refund_m where refund_date=(select max(refund_date) from counter.refund_m) ");
		$rslt=pg_query($conn,$nxt_rf);
		$myRow=pg_fetch_object($rslt);
		$refund_id=$myRow->refund_id;
		//$refund_id=getAfield($conn,"refund_id","counter.refund_m","where refund_index=$refund_index");
		$id=explode("/", $refund_id);
		
		$nxtid=$id[1]+1;
		
		$nxt_isu_id='RET/'.$nxtid;
		
		return($nxt_isu_id);
}
?>