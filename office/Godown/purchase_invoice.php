<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpms_godown_ajax.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$cur_userid=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr'];
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_invoice'];
	$_SESSION['pster_invoice']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid); 
	//$flagfunc=0;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,2);//save 
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,5);//approve
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$cur_userid."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	//$taxvalMRP=getAfield($conn,"taxvalue","parameter.taxconstant","where taxon='MRP'");
	$taxvalSR=1;
if($_SERVER["REQUEST_METHOD"]=="POST")
{
		$beg_wrk="BEGIN WORK";
		$ret_wrk="ROLLBACK WORK";
		$com_wrk="COMMIT WORK";
		
		
		$invoice_index=isset($_POST["txt_invoice_index"]) && $_POST["txt_invoice_index"] ? test_input($_POST["txt_invoice_index"]) : '0';
		$invoiceno=isset($_POST["txt_invoice_no"]) && $_POST["txt_invoice_no"] ? test_input($_POST["txt_invoice_no"]) : '0';
		$invoice_date= isset($_POST["txt_inv_date"]) && $_POST["txt_inv_date"] ?getdbdate( test_input($_POST["txt_inv_date"])) : '0';
		$lrno=isset($_POST["txt_lr"]) && $_POST["txt_lr"] ? test_input($_POST["txt_lr"]) : '0';
		$despatchedby=isset($_POST["txt_despatch"]) && $_POST["txt_despatch"] ? test_input($_POST["txt_despatch"]) : '0';
		$amount=isset($_POST["txt_grand_tot_amt"]) && $_POST["txt_grand_tot_amt"] ? test_input($_POST["txt_grand_tot_amt"]) : '0';
		$supplier=isset($_POST["supplier"]) && $_POST["supplier"] ? test_input($_POST["supplier"]) : '0';
		$rec_date=isset($_POST["txt_rcvd_date"]) && $_POST["txt_rcvd_date"] ? getdbdate(test_input($_POST["txt_rcvd_date"])) : '0';
		$adj_amount=isset($_POST["txt_adj_amt"]) && $_POST["txt_adj_amt"] ? test_input($_POST["txt_adj_amt"]) : '0';
		$remarks=isset($_POST["txt_remarks"]) && $_POST["txt_remarks"] ? test_input($_POST["txt_remarks"]) : '0';
		//$chqstatus=""; 
		$taxon='SR';
		$taxable=isset($_POST["txt_taxable_amt"]) && $_POST["txt_taxable_amt"] ? test_input($_POST["txt_taxable_amt"]) : '0';
		$totaltax=isset($_POST["txt_total_tax"]) && $_POST["txt_total_tax"] ? test_input($_POST["txt_total_tax"]) : '0';
		$userid=$cur_userid;
		$error=0;
		$stock_checked=3;//isset($_POST["stck_chckr"]) && $_POST["stck_chckr"] ? test_input($_POST["stck_chckr"]) : '0';
		pg_query($conn,$beg_wrk);
		if(isset($_POST['butn_save']) && $_POST['butn_save']=="Save"   )
		{
				//echo $invoice_date;
				if($invoiceno && $invoice_date  && $amount && $supplier && $rec_date && $taxon  && $stock_checked)
				//if($invoiceno)
				{
					$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$supplier'");
						
						$app_status=1;
						$chqstatus='P';
						$fields=" invoiceno, invoice_date,
						lrno, despatchedby, amount, sup_index, supplier, rec_date, 
						adj_amount, remarks, taxon, userid,app_status,stock_checked,chqstatus";
						$values="'$invoiceno', '$invoice_date', 
						'$lrno', '$despatchedby', '$amount', $sup_index, '$supplier', '$rec_date', 
						'$adj_amount', '$remarks', '$taxon', '$userid','$app_status','$stock_checked','$chqstatus'";
						$msg_main=InsertQry($conn,"godown.purchase_invoice_m",$fields,$values);
						if($msg_main)
						{

								$invoice_index=getAfield($conn,"invoice_index","godown.purchase_invoice_m","where invoiceno='$invoiceno'");
								$product_num=isset($_POST["product_num"]) && $_POST["product_num"] ? $_POST["product_num"]: '';
								$numrow=array();
								$numrow=explode('~',$product_num);
								$numrow[0]=1;
								//$rowcnt=count($numrow);
								for($d=0; $d<count($numrow); $d++)
								{
										$rowid=$numrow[$d]; 
										$product_index1=isset($_POST["txt_prod_code".$rowid]) && $_POST["txt_prod_code".$rowid] ? test_input($_POST["txt_prod_code".$rowid]) : '0';
										$chkmanuaEntry1=isset($_POST["chkcompany".$rowid]) && $_POST["chkcompany".$rowid] ? test_input($_POST["chkcompany".$rowid]) : 0;
										if($chkmanuaEntry1==true)
										 $manualFlag=1;
									    else
										$manualFlag=0;
										//$prod_arr=explode('-',$product_index1);
										//$product_index=$prod_arr[1];
										//$prod_arr1=explode('/',$product_index1);
										$prod_arr=explode(',',$product_index1);
										$product_index=$prod_arr[0];
										echo "hi".$order_index=$prod_arr[1];
										//$order_index=$prod_arr[1];
										//$order_index=isset($_POST["order_index".$rowid]) && $_POST["order_index".$rowid] ? test_input($_POST["order_index".$rowid]) : '0'; //print("Order".$order_index);
										$batch_id=isset($_POST["txt_batch".$rowid]) && $_POST["txt_batch".$rowid] ? test_input($_POST["txt_batch".$rowid]) : '0';
										$expiry_date=isset($_POST["txt_exp_date".$rowid]) && $_POST["txt_exp_date".$rowid] ? getdbexpiry(test_input($_POST["txt_exp_date".$rowid])) : 'NULL';
										//echo $expiry_date;
										if($expiry_date!="NULL")
										$expiry_date="'".$expiry_date."'";
										$pack=isset($_POST["txt_pack".$rowid]) && $_POST["txt_pack".$rowid] ? test_input($_POST["txt_pack".$rowid]) : '0';
										$qty=isset($_POST["txt_qty".$rowid]) && $_POST["txt_qty".$rowid] ? test_input($_POST["txt_qty".$rowid]) : '0';
										$free=isset($_POST["txt_free_pack".$rowid]) && $_POST["txt_free_pack".$rowid] ? test_input($_POST["txt_free_pack".$rowid]) : '0';
										$replaced=isset($_POST["txt_replace".$rowid]) && $_POST["txt_replace".$rowid] ? test_input($_POST["txt_replace".$rowid]) : '0';
										$mrp=isset($_POST["txt_mrp".$rowid]) && $_POST["txt_mrp".$rowid] ? test_input($_POST["txt_mrp".$rowid]) : '0';
										$cr=isset($_POST["txt_c_rate".$rowid]) && $_POST["txt_c_rate".$rowid] ? test_input($_POST["txt_c_rate".$rowid]) : '0';
										$sr=isset($_POST["txt_sr".$rowid]) && $_POST["txt_sr".$rowid] ? test_input($_POST["txt_sr".$rowid]) : '0';
										$amount=isset($_POST["txt_amt".$rowid]) && $_POST["txt_amt".$rowid] ? test_input($_POST["txt_amt".$rowid]) : '0';
										//$er=isset($_POST["txt_ex".$rowid]) && $_POST["txt_ex".$rowid] ? test_input($_POST["txt_ex".$rowid]) : '0';
										//$st=isset($_POST["txt_stax".$rowid]) && $_POST["txt_stax".$rowid] ? test_input($_POST["txt_stax".$rowid]) : '0';
										$cgst=isset($_POST["txt_cgst".$rowid]) && $_POST["txt_cgst".$rowid] ? test_input($_POST["txt_cgst".$rowid]) : '0';
										$sgst=isset($_POST["txt_sgst".$rowid]) && $_POST["txt_sgst".$rowid] ? test_input($_POST["txt_sgst".$rowid]) : '0';
										$ugst=isset($_POST["txt_ugst".$rowid]) && $_POST["txt_ugst".$rowid] ? test_input($_POST["txt_ugst".$rowid]) : '0';
										$igst=isset($_POST["txt_igst".$rowid]) && $_POST["txt_igst".$rowid] ? test_input($_POST["txt_igst".$rowid]) : '0';
										
										//$st=isset($_POST["txt_stax".$rowid]) && $_POST["txt_stax".$rowid] ? test_input($_POST["txt_stax".$rowid]) : '0';
										$er=0;
										$st=0;
										$discount=isset($_POST["txt_disc".$rowid]) && $_POST["txt_disc".$rowid] ? test_input($_POST["txt_disc".$rowid]) : '0';
										$supplier_rate=isset($_POST["txt_supr".$rowid]) && $_POST["txt_supr".$rowid] ? test_input($_POST["txt_supr".$rowid]) : '0';
										$cost_value=$amount;
										//$listorder=0;
										$listorder=$rowid;
										$tot_quantity=$qty+$free+$replaced;
										$tot_quantity=$pack*$tot_quantity;
										$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$product_index'");
										$orderno=getAfield($conn,"order_id","godown.godown_order_m","where order_index='$order_index'"); 
										$fields2=" invoice_index, invoiceno, product_index, product_id, 
										batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr, 
										amount, er, st, discount, supplier_rate, order_index, orderno, 
										cost_value, listorder,manualentryflag,cgst,sgst,igst,ugst";
										$values2=" $invoice_index, '$invoiceno', $product_index, '$product_id', 
										'$batch_id', $expiry_date , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr', 
										'$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno', 
										'$cost_value', '$listorder',$manualFlag,'$cgst','$sgst','$igst','$ugst'";
										if($mrp==0)
										{
										if($product_index && $order_index && $batch_id && $pack && $qty && $amount  )
										{
												//$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$product_index'");
												//$orderno=getAfield($conn,"order_id","godown.godown_order_m","where order_index='$order_index'"); 
												
												$msg_dep=InsertQry($conn,"godown.purchase_invoice_d",$fields2,$values2);
												if($msg_dep)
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
										else
										{
										if($product_index && $order_index && $batch_id && $pack && $qty && $mrp && $amount && $sr <= $mrp && $sr >= $supplier_rate ) //cr replaced with supplier rate aftr GST
										{
												//$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$product_index'");
												//$orderno=getAfield($conn,"order_id","godown.godown_order_m","where order_index='$order_index'"); 
												
												$msg_dep=InsertQry($conn,"godown.purchase_invoice_d",$fields2,$values2);
												if($msg_dep)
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

						}
						else
						{
								pg_query($conn,$ret_wrk);
								$error=1;
						}
						$activityflag=2;
						$activity_table_name='godown.purchase_invoice_m';
						$activity_table_index1=getmaximumvalue('invoiceno',$activity_table_name,'');
						$activity_table_index=$activity_table_index1-1;
						$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
						if($error==0 && $activityqry==1)
						{
								pg_query($conn,$com_wrk);
								//$dis_msg="Purchase Invoice details saved successfully";
								/*print("<script>alert('Purchase Invoice details saved successfully');</script>");
								print("<script> window.parent.location.href='purchase_invoice.php?pastr='$encripted_menuidies;</script>");*/
								print("<script>alert('Purchase Invoice details saved successfully !!!'); window.parent.location.href='purchase_invoice.php';</script>");
								
						}
						else
						{
								//$dis_msg="Operation Failed.";
								/*print("<script>alert('Operation Failed');</script>");
								print("<script> window.parent.location.href='purchase_invoice.php?pastr='$encripted_menuidies;</script>");*/
								print("<script>alert('Operation Failed'); window.parent.location.href='purchase_invoice.php';</script>");
						}
				}
				else
				{
						pg_query($conn,$ret_wrk);
						//$dis_msg="Please correctly insert  all mandatory fields";
								/*print("<script>alert('Please correctly insert  all mandatory fields');</script>");
								print("<script> window.parent.location.href='purchase_invoice.php?pastr='$encripted_menuidies;</script>");*/
								print("<script>alert('Please correctly insert  all mandatory fields'); window.parent.location.href='purchase_invoice.php';</script>");
				}
				
		}
		else if($_POST['butn_save']=="Update"  || $_POST['btn_approve']=="Approve"  )
		{
				//if($invoice_index &&  $invoice_date && $lrno && $amount && $supplier && $rec_date && $taxon )
				if($invoice_index &&  $invoice_date && $amount && $supplier && $rec_date && $taxon )
				{
						$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$supplier'");
						if($_POST['btn_approve']=="Approve")
						{
							$app_status=3;
							$approve_date= date("Y-m-d H:i:s");
							$FieldValList="invoice_date='$invoice_date',
						lrno='$lrno', despatchedby='$despatchedby', amount='$amount', 
						sup_index='$sup_index', supplier='$supplier',
						rec_date='$rec_date', adj_amount='$adj_amount', remarks='$remarks',
						taxon='$taxon',app_status='$app_status',stock_checked='$stock_checked',
						approve_user='$userid',approve_date='$approve_date'";
						
						}
						else
						{
						$app_status=2;
						$FieldValList="invoiceno='$invoiceno', invoice_date='$invoice_date',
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
										$chkmanuaEntry1=isset($_POST["chkcompany".$rowid]) && $_POST["chkcompany".$rowid] ? test_input($_POST["chkcompany".$rowid]) : 0;
										if($chkmanuaEntry1==true)
										 $manualFlag=1;
									    else
											  $manualFlag=0;
										$product_index1=isset($_POST["txt_prod_code".$rowid]) && $_POST["txt_prod_code".$rowid] ? test_input($_POST["txt_prod_code".$rowid]) : '0'; 
										$prod_arr=explode(',',$product_index1);
										$product_index=$prod_arr[0];
										$order_index=$prod_arr[1]; 
										//$order_index=isset($_POST["order_index".$rowid]) && $_POST["order_index".$rowid] ? test_input($_POST["order_index".$rowid]) : '0'; 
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
										//$er=isset($_POST["txt_ex".$rowid]) && $_POST["txt_ex".$rowid] ? test_input($_POST["txt_ex".$rowid]) : '0';
										//$st=isset($_POST["txt_stax".$rowid]) && $_POST["txt_stax".$rowid] ? test_input($_POST["txt_stax".$rowid]) : '0';
										$er=0;
										$st=0;
										$cgst=isset($_POST["txt_cgst".$rowid]) && $_POST["txt_cgst".$rowid] ? test_input($_POST["txt_cgst".$rowid]) : '0';
										$sgst=isset($_POST["txt_sgst".$rowid]) && $_POST["txt_sgst".$rowid] ? test_input($_POST["txt_sgst".$rowid]) : '0';
										$ugst=isset($_POST["txt_ugst".$rowid]) && $_POST["txt_ugst".$rowid] ? test_input($_POST["txt_ugst".$rowid]) : '0';
										$igst=isset($_POST["txt_igst".$rowid]) && $_POST["txt_igst".$rowid] ? test_input($_POST["txt_igst".$rowid]) : '0';
										
										$cr_unit=$cr/$pack;
										$sr_unit=$sr/$pack;
										
										$discount=isset($_POST["txt_disc".$rowid]) && $_POST["txt_disc".$rowid] ? test_input($_POST["txt_disc".$rowid]) : '0';
										$supplier_rate=isset($_POST["txt_supr".$rowid]) && $_POST["txt_supr".$rowid] ? test_input($_POST["txt_supr".$rowid]) : '0';
										$cost_value=$amount;
										//$listorder=0;
										$listorder=$rowid;
										$tot_quantity=$qty+$free+$replaced;
										$tot_quantity=$pack*$tot_quantity;
										$fields2=" invoice_index, invoiceno, product_index, product_id, 
										batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr, 
										amount, er, st, discount, supplier_rate, order_index, orderno, 
										cost_value, listorder,manualentryflag,cgst,sgst,ugst,igst";
										$values2=" $invoice_index, '$invoiceno', $product_index, '$product_id', 
										'$batch_id', $expiry_date, '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr', 
										'$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno', 
										'$cost_value', '$listorder',$manualFlag,'$cgst','$sgst','$ugst','$igst'";
										if($mrp==0)
										{
										if($product_index && $order_index && $batch_id && $pack && $qty && $amount )
										{
												$msg_dep=InsertQry($conn,"godown.purchase_invoice_d",$fields2,$values2);
												if($msg_dep && isset($_POST['btn_approve']) && $_POST['btn_approve']=="Approve")
												{
														////////////////////////////stock Updation  //////////////////
														$stock_row_exst=pg_query($conn,"SELECT stock_godown_m_index FROM 
															godown.stock_godown_m WHERE
															product_index='$product_index' and batch_id='$batch_id' and sel_price='$sr_unit'");
														if(pg_num_rows($stock_row_exst))
														{
																if($stock_row=pg_fetch_object($stock_row_exst))
																{
																		$stock_godown_m_index=$stock_row->stock_godown_m_index;
																		$cr_unit=$cr/$pack;
																		$sr_unit=$sr/$pack;
																		$stock_field_val=" expiry_date= $expiry_date , tot_quantity=(tot_quantity+'$tot_quantity'), quantity=(quantity+'$tot_quantity'), 
																	   cr='$cr_unit', mrp='$mrp',  packet='$pack',userid='$userid',sr_temp='$sr',cr_temp='$cr' ";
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
																$cr_unit=$cr/$pack;
																$sr_unit=$sr/$pack;
																$stock_fields=" product_index, product_id, batch_id, expiry_date, 
																tot_quantity, quantity, sel_price, cr, mrp, packet, userid, sr_temp, cr_temp";
																$stock_values=" '$product_index', '$product_id', '$batch_id', $expiry_date, 
																'$tot_quantity', '$tot_quantity', '$sr_unit', '$cr_unit', '$mrp', '$pack', '$userid', $sr, $cr";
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
										else
										{
										if($product_index && $order_index && $batch_id && $pack && $qty && $mrp && $amount && $sr <= $mrp && $sr >= $supplier_rate )
										{
												$msg_dep=InsertQry($conn,"godown.purchase_invoice_d",$fields2,$values2);
												if($msg_dep && isset($_POST['btn_approve']) && $_POST['btn_approve']=="Approve")
												{
														////////////////////////////stock Updation  //////////////////
														$stock_row_exst=pg_query($conn,"SELECT stock_godown_m_index FROM 
															godown.stock_godown_m WHERE
															product_index='$product_index' and batch_id='$batch_id' and sel_price='$sr_unit'");
														if(pg_num_rows($stock_row_exst))
														{
																if($stock_row=pg_fetch_object($stock_row_exst))
																{
																		
																		$stock_godown_m_index=$stock_row->stock_godown_m_index;
																		$cr_unit=$cr/$pack;
																		$sr_unit=$sr/$pack;
																		$stock_field_val=" expiry_date= $expiry_date , tot_quantity=(tot_quantity+'$tot_quantity'), quantity=(quantity+'$tot_quantity'), 
																	   cr='$cr_unit', mrp='$mrp',  packet='$pack',userid='$userid',sr_temp='$sr',cr_temp='$cr' ";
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
																$cr_unit=$cr/$pack;
																$sr_unit=$sr/$pack;
																$stock_fields=" product_index, product_id, batch_id, expiry_date, 
																tot_quantity, quantity, sel_price, cr, mrp, packet, userid, sr_temp, cr_temp";
																$stock_values=" '$product_index', '$product_id', '$batch_id', $expiry_date, 
																'$tot_quantity', '$tot_quantity', '$sr_unit', '$cr_unit', '$mrp', '$pack', '$userid', $sr, $cr";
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
						}
						else
						{
								$error=1;
								pg_query($conn,$ret_wrk);
						}
						
						$activityflag=3;
						$activity_table_name='godown.purchase_invoice_m';
						$activity_table_index1=getmaximumvalue('invoice_index',$activity_table_name,'');
						$activity_table_index=$activity_table_index1-1;
						$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
						if($error==0 && isset($_POST['butn_save']) && $activityqry==1 )
						{
								pg_query($conn,$com_wrk);
								//$dis_msg="Purchase Invoice details Updated successfully";
								/*print("<script>alert('Purchase Invoice details Updated successfully');</script>");
								print("<script> window.parent.location.href='purchase_invoice.php?pastr='$encripted_menuidies;</script>");*/
								print("<script>alert('Purchase Invoice details Updated successfully'); window.parent.location.href='purchase_invoice.php';</script>");
								
								
						}
						else if($error==0 && isset($_POST['btn_approve']) )
						{
								$distn_order = pg_query($conn,"select distinct(order_index) from godown.purchase_invoice_d where invoice_index = '$invoice_index'" ); 
								
								//$distn_order=getAfield($conn,"order_index","godown.purchase_invoice_d"," where invoice_index ='$invoice_index'" );print($distn_order);
								while($row_order=pg_fetch_object($distn_order))
								{
										$order_index=$row_order->order_index; 
										$order_sum=getAfield($conn,"count(order_dep_index)","godown.godown_order_d","where order_index=$order_index"); 
										
										$receive_sum=getAfield($conn,"count(invoice_dep_index)","godown.purchase_invoice_d","where order_index=$order_index");
										//$ordered_prod=getAfield($conn,"count(invoice_dep_index)","godown.purchase_invoice_d","where order_index=$order_index");
										$ordered_prod = pg_query($conn, "select product_index, quantity from godown.godown_order_d where order_index  ='$order_index' "); 
										
										while($prod_row = pg_fetch_object($ordered_prod))
										{
												$product_index=$prod_row->product_index;
												
												
												
												$quantity = $prod_row->quantity;
												$quantity_recvd=getAfield($conn,"sum(qty)","godown.purchase_invoice_d","where order_index=$order_index and product_index = $product_index ");
												$received_prod = pg_query($conn, " select pack as pack_qty,qty,free,replaced from godown.purchase_invoice_d where order_index = ' $order_index ' and product_index = $product_index ");
															
														if($prod_recei = pg_fetch_object ($received_prod) )
														{
																$pack = $prod_recei->pack_qty; 
																$qty = $prod_recei-> qty; 
																$free = $prod_recei -> free; 
																$replaced = $prod_recei ->replaced; 
																
																$tot_receive_qty=$qty+$free+$replaced; 
																//$tot_receive_qty=$tot_receive_qty * $pack; print("sum tot_receive_qty".$tot_receive_qty);
																$tot_receive_qty=$quantity_recvd* $pack;
																//if($tot_receive_qty >= $quantity) ///////////////////////////// if($tot_receive_qty >= $quantity) //////////////edited by mm
																$app_flag=0;
																if(($order_sum<=$receive_sum ) && ($tot_receive_qty >= $quantity))
																{
																		
																		$app_flag=1;
																		$auto_stat=UpdateQry($conn,"godown.godown_order_d","autopo_status=0","WHERE order_index='$order_index' and product_index=$product_index");
																		/*$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Delivered'","WHERE order_index='$order_index'");
																		//$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Pending'","WHERE order_index='$order_index'");
																		if($order_stat)
																		$error=0;
																		else
																		{
																				$error=1;
																				pg_query($conn,$ret_wrk);
																		}*/
																}
																else
																{
																/*$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Pending'","WHERE order_index='$order_index'");
																		//$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Pending'","WHERE order_index='$order_index'");
																		if($order_stat)
																		$error=0;
																		else
																		{
																				$error=1;
																				pg_query($conn,$ret_wrk);
																		}
																		print("pending");
																		*/
																$app_flag=0;
																}
																
																
														}
														
												
										}
								}
								if($app_flag==1)
								{
									$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Delivered'","WHERE order_index='$order_index'");
									
									//$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Pending'","WHERE order_index='$order_index'");
									if($order_stat)
									$error=0;
									else
									{
											$error=1;
											pg_query($conn,$ret_wrk);
									}
									
								}
								if($app_flag==0)
								{
									$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Pending'","WHERE order_index='$order_index'");
									//$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Pending'","WHERE order_index='$order_index'");
									if($order_stat)
									$error=0;
									else
									{
											$error=1;
											pg_query($conn,$ret_wrk);
									}
									
																		
								}
								$activityflag=5;
								$activity_table_name='godown.purchase_invoice_m';
								$activity_table_index1=getmaximumvalue('invoice_index',$activity_table_name,'');
								$activity_table_index=$activity_table_index1-1;
								$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
								if($error==0 && $activityqry==1)
								{
										pg_query($conn,$com_wrk);
										//$dis_msg="Purchase Invoice details Approved successfully";
										/*print("<script>alert('Purchase Invoice details Approved successfully');</script>");
										print("<script> window.parent.location.href='purchase_invoice.php?pastr='$encripted_menuidies;</script>");*/
										print("<script>alert('Purchase Invoice details Approved successfully'); window.parent.location.href='purchase_invoice.php';</script>");
								}
								else
								{
										pg_query($conn,$ret_wrk);
										//$dis_msg="Operation Failed";
										/*print("<script>alert('Operation Failed');</script>");
										print("<script> window.parent.location.href='purchase_invoice.php?pastr='$encripted_menuidies;</script>");*/
										print("<script>alert('Operation Failed'); window.parent.location.href='purchase_invoice.php';</script>");
								}
						}
						else
						{
								//$dis_msg="Operation Failed.";
								/*print("<script>alert('Operation Failed');</script>");
								print("<script> window.parent.location.href='purchase_invoice.php?pastr='$encripted_menuidies;</script>");*/
								print("<script>alert('Operation Failed'); window.parent.location.href='purchase_invoice.php';</script>");
						}
				}
				else
				{
						pg_query($conn,$ret_wrk);
						//$dis_msg="Please correctly input all mandaratory fields";
						/*print("<script>alert('Please correctly input all mandaratory fields');</script>");
						print("<script> window.parent.location.href='purchase_invoice.php?pastr='$encripted_menuidies;</script>");*/
						print("<script>alert('Please correctly input all mandatory fields'); window.parent.location.href='purchase_invoice.php';</script>");
				}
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
	$( "#suppliername" ).autocomplete({
	source: 'searchsupl_man.php',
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
	
//
//if(document.getElementById("suppliername").value=="")
	//document.getElementById("supplier").value=="";
});

function chkmannualEntry(id)
{
if(document.getElementById("chkcompany"+id).checked==true)
{
$("#txt_tot_qty"+id).prop('readonly', false);
$("#txt_atax_amt"+id).prop('readonly', false);
$("#txt_c_rate"+id).prop('readonly', false);
$("#txt_amt"+id).prop('readonly', false);
$("#txt_pay").prop('readonly', false);
return true;
}
else
{
$("#txt_tot_qty"+id).prop('readonly', true);
$("#txt_atax_amt"+id).prop('readonly', true);
$("#txt_c_rate"+id).prop('readonly', true);
$("#txt_amt"+id).prop('readonly', true);

}
}


function pdtautocomplete(val,str)
{
// clear_row(val);
var supp_id=document.frm.supplier.value;
	var func=document.getElementById("order_index").value;
	
	if(supp_id)
	{
  $(document).ready(function(){
  $("#product_sel"+val).autocomplete({
        source:  'searchPdt_manInv.php?order_index='+func, // The source of the AJAX results
        minLength: 1, // The minimum amount of characters that must be typed before the autocomplete is triggered
        focus: function( event, ui ) { // What happens when an autocomplete result is focused on
            $("#product_sel"+val).val( ui.item.value );
            return false;
      },
      select: function ( event, ui ) { // What happens when an autocomplete result is selected
          $("#product_sel"+val).val( ui.item.value );
          $('#txt_prod_code'+val).val( ui.item.id );
      }
  });
});
//if(document.getElementById("product_sel"+val).value=="")
//clear_row(val);
}
}

function autosearch(val,kv)
{
	//alert(' v = '+val+' kv '+kv.keyCode);
	//counter_index=document.getElementById('txt_counter_index').value.trim();
	var supp_id=document.frm.supplier.value;
	var func=document.getElementById("order_index").value;
	var i=0;
	if (kv.keyCode == 113) //alert("F2"); 
	{
	if(func)
	{
		window.open("purchase_pdt_search.php?row_id="+val+"&order_index="+func ,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
	}
	else
	alert("Please Choose Order Id!"); 
	}
	
	
}

$(document).keypress(function(k)
	{
		
		//console.log(k.keyCode);		
			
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
			if (k.keyCode == 13) 
			{
			var val=confirm("Do yo want to add more product");
			
				if(val==true)
				{
				addmoreproduct();
				document.getElementById("product_sel"+timesdis).focus();
				return false;
				}
				else
				{
				document.getElementById("stck_chckr").focus();
				return false;
				}
			}
			
			
	});


	function find_tot_qty(id)
	{
			pack_qty=qty=free_pack=replace_pack=0;
			 pack_qty=parseFloat(document.getElementById("txt_pack"+id).value.trim());
			 if(!pack_qty)
			 pack_qty=0;
			 qty=parseFloat(document.getElementById("txt_qty"+id).value.trim());
			 if(!qty)
			 qty=0;
			 free_pack=parseFloat(document.getElementById("txt_free_pack"+id).value.trim());
			 if(!free_pack)
			 free_pack=0;
			 replace_pack=parseFloat(document.getElementById("txt_replace"+id).value.trim());
			 if(!replace_pack)
			 replace_pack=0;
			 tot_qty=0;
			tot_qty=pack_qty * qty;
			tot_qty=tot_qty+(pack_qty*free_pack);
			tot_qty=tot_qty+(pack_qty*replace_pack);
			document.getElementById("txt_tot_qty"+id).value="";
			document.getElementById("txt_tot_qty"+id).value=tot_qty;
			find_tot_tax(id);
			tot_amt_cal(id);
	}
	function find_tot_qty_new(id)
	{
			pack_qty=qty=free_pack=replace_pack=0;
			 pack_qty=parseFloat(document.getElementById("txt_pack"+id).value.trim());
			 if(!pack_qty)
			 pack_qty=0;
			 qty=parseFloat(document.getElementById("txt_qty"+id).value.trim());
			 if(!qty)
			 qty=0;
			 free_pack=parseFloat(document.getElementById("txt_free_pack"+id).value.trim());
			 if(!free_pack)
			 free_pack=0;
			 replace_pack=parseFloat(document.getElementById("txt_replace"+id).value.trim());
			 if(!replace_pack)
			 replace_pack=0;
			 tot_qty=0;
			tot_qty=pack_qty * qty;
			tot_qty=tot_qty+(pack_qty*free_pack);
			tot_qty=tot_qty+(pack_qty*replace_pack);
			document.getElementById("txt_tot_qty"+id).value="";
			document.getElementById("txt_tot_qty"+id).value=tot_qty;
			find_tot_tax(id);
			//tot_amt_cal(id);
	}
	function tax_Change(value)
	{ 
		for(i=1;i<=100;i++)
		{
			find_tot_tax(i);
		}
	}
	function find_tot_cgst(value,id)
	{
	var cgst=document.getElementById("txt_cgst"+id).value;
	var sgst=document.getElementById("txt_sgst"+id).value;
	var igst=document.getElementById("txt_igst"+id).value;
	var ugst=document.getElementById("txt_ugst"+id).value;
	
	if(cgst >0 )
	var cgst=cgst;
	else
	var cgst=0;
	if(sgst >0 )
	var sgst=sgst;
	else
	var sgst=0;
	if(ugst >0 )
	var ugst=ugst;
	else
	var ugst=0;
	if(igst >0 )
	var igst=igst;
	else
	var igst=0;
	
	var newval=parseFloat(cgst) + parseFloat(sgst) + parseFloat(igst) +parseFloat(ugst);
	document.getElementById("tot_gst"+id).value=newval;
	}
	
	/*function find_tot_sgst(value,id)
	{
	if(value >0)
	document.getElementById("tot_gst"+id).value=parseFloat(document.getElementById("tot_gst"+id).value) + parseFloat(value);
	else
	document.getElementById("tot_gst"+id).value=parseFloat(document.getElementById("tot_gst"+id).value) - parseFloat(value);
	
	}
	function find_tot_igst(value,id)
	{
	if(value > 0)
	document.getElementById("tot_gst"+id).value=parseFloat(document.getElementById("tot_gst"+id).value )+ parseFloat(value);
	else
	document.getElementById("tot_gst"+id).value=parseFloat(document.getElementById("tot_gst"+id).value )- parseFloat(value);
	}
	function find_tot_ugst(value,id)
	{
	if(value > 0)
	document.getElementById("tot_gst"+id).value=parseFloat(document.getElementById("tot_gst"+id).value) + parseFloat(value);
	else
	document.getElementById("tot_gst"+id).value=parseFloat(document.getElementById("tot_gst"+id).value) - parseFloat(value);
	}*/
	function find_tot_tax(id)
	{
	
			var cmb_tax=document.getElementById("cmb_tax").value.trim();
			var free=document.getElementById("txt_free_pack"+id).value; 
			if(!free)
			free=0;
			var disc=document.getElementById("txt_disc"+id).value; 
			if(!disc) disc=0;
			pack_qty=parseFloat(document.getElementById("txt_pack"+id).value.trim());
			var qtywithfree=document.getElementById("txt_tot_qty"+id).value; 
			var qtywithoutfree=qtywithfree-(free*pack_qty);
			mrp=supr=stax=tot_qty=crate=amount=0;
			mrp=parseFloat(document.getElementById("txt_mrp"+id).value.trim());
			if(!mrp)
			mrp=0;
			 supr=parseFloat(document.getElementById("txt_supr"+id).value.trim());
			 if(!supr)
			 supr=0;
		//	 stax=parseFloat(document.getElementById("txt_stax"+id).value.trim());
			stax=parseFloat(document.getElementById("tot_gst"+id).value);
			//stax=parseFloat(document.getElementById("txt_cgst"+id).value)+parseFloat(document.getElementById("txt_sgst"+id).value)+parseFloat(document.getElementById("txt_ugst"+id).value)+parseFloat(document.getElementById("txt_igst"+id).value);
			if(!stax)
			stax=0;
			
			 if(cmb_tax=="SR") //(1122-(1122×5%))×(5%)
			{
				var disc=document.getElementById("txt_disc"+id).value; 
				var taxval=1;
				if(!disc)
				 disc=0;
				
				if(disc!=0)
				{
				newsupr=parseFloat(supr)-(parseFloat(supr)*parseFloat(disc/100));
				//alert(newsupr);
				
				//newsupr=parseFloat(supr)-(parseFloat(supr) * parseFloat(disc/100)); 
				//newsupr=parseFloat(supr*(disc/100));
				}
				else 
				{
				newsupr=parseFloat(supr); 
				}
				
				//if(!free || free==0)
				//{
				//alert("in");
					var taxval=document.getElementById("taxvalSr").value; 
					
					 if(disc!=0)
					newsr=parseFloat(supr)-(parseFloat(supr)*parseFloat(disc/100));
					else
					newsr=parseFloat(supr);
					tot_qty=parseFloat(newsr)*parseFloat(stax/100);
					
					tot_qty=parseFloat(tot_qty)/taxval;
					
				
			}
			document.getElementById("txt_atax_amt"+id).value=tot_qty.toFixed(4);
			ax=parseFloat(document.getElementById("txt_atax_amt"+id).value.trim());
			if(!ax)
			ax=0;

			crate=parseFloat(newsupr)+parseFloat(ax);
			document.getElementById("txt_c_rate"+id).value=crate.toFixed(4);
			tot_amt_cal(id);
			//totaltaxcal(id);
			//taxable_amt_cal(id);
			//taxable_amnt_cal();
	
	}
	function find_tot_tax_new(id)
	{
	
			var cmb_tax=document.getElementById("cmb_tax").value.trim();
			var free=document.getElementById("txt_free_pack"+id).value; 
			if(!free)
			free=0;
			var disc=document.getElementById("txt_disc"+id).value; 
			if(!disc) disc=0;
			pack_qty=parseFloat(document.getElementById("txt_pack"+id).value.trim());
			var qtywithfree=document.getElementById("txt_tot_qty"+id).value; 
			var qtywithoutfree=qtywithfree-(free*pack_qty);
			mrp=supr=stax=tot_qty=crate=amount=0;
			mrp=parseFloat(document.getElementById("txt_mrp"+id).value.trim());
			if(!mrp)
			mrp=0;
			 supr=parseFloat(document.getElementById("txt_supr"+id).value.trim());
			 if(!supr)
			 supr=0;
		//	 stax=parseFloat(document.getElementById("txt_stax"+id).value.trim());
			stax=parseFloat(document.getElementById("tot_gst"+id).value);
			
			if(!stax)
			stax=0;
			
			 if(cmb_tax=="SR") //(1122-(1122×5%))×(5%)
			{
				var disc=document.getElementById("txt_disc"+id).value; 
				var taxval=1;
				if(!disc)
				 disc=0;
				
				if(disc!=0)
				{
				newsupr=parseFloat(supr)-(parseFloat(supr)*parseFloat(disc/100));
				//alert(newsupr);
				
				//newsupr=parseFloat(supr)-(parseFloat(supr) * parseFloat(disc/100)); 
				//newsupr=parseFloat(supr*(disc/100));
				}
				else 
				{
				newsupr=parseFloat(supr); 
				}
				
				//if(!free || free==0)
				//{
				//alert("in");
					var taxval=document.getElementById("taxvalSr").value; 
					
					 if(disc!=0)
					newsr=parseFloat(supr)-(parseFloat(supr)*parseFloat(disc/100));
					else
					newsr=parseFloat(supr);
					tot_qty=parseFloat(newsr)*parseFloat(stax/100);
					
					tot_qty=parseFloat(tot_qty)/taxval;
					
				
			}
			document.getElementById("txt_atax_amt"+id).value=tot_qty.toFixed(4);
			ax=parseFloat(document.getElementById("txt_atax_amt"+id).value.trim());
			if(!ax)
			ax=0;

			crate=parseFloat(newsupr)+parseFloat(ax);
			document.getElementById("txt_c_rate"+id).value=crate.toFixed(4);
			tot_amt_cal(id);
			//totaltaxcal(id);
			//taxable_amt_cal(id);
			//taxable_amnt_cal();
	}

	function tot_amt_cal(id)
	{
		c_rate=qty=amt=0;
		//qty=parseFloat(document.getElementById("txt_tot_qty"+id).value);
		qty=parseFloat(document.getElementById("txt_qty"+id).value);
		free=parseFloat(document.getElementById("txt_free_pack"+id).value);
		//if(free>0)
		//qty=qty+free;
		//else
		//qty=qty;
		if(!qty)
		qty=0;
		c_rate=parseFloat(document.getElementById("txt_c_rate"+id).value);
		if(!c_rate)
		c_rate=0;
		amt=qty*c_rate;
		//document.getElementById("txt_amt"+id).value="";
		document.getElementById("txt_amt"+id).value=amt.toFixed(2);
		//taxable_amt_cal();
		grant_amt_cal();
		taxable_amount();
		totaltaxcal();
	}
	function grant_amt_cal()
	{
			grand_amt=0;
			var prod_num=document.getElementById('product_num').value;
			prod_num_arr=prod_num.split('~');
			//alert(prod_num_arr);
			prod_num_arr[0]=1;
			for(var i=0;i<prod_num_arr.length;i++)
			{
					
					ind_amt=parseFloat(document.getElementById("txt_amt"+prod_num_arr[i]).value);
					if(!ind_amt)
					ind_amt=0;
					grand_amt=grand_amt+ind_amt;
			}
			//document.getElementById("txt_grand_tot_amt").value="";
			document.getElementById("txt_grand_tot_amt").value=grand_amt.toFixed(2);
			//taxable_amt_cal()
			find_pay_amt();
			
	}
	function taxable_amount()
	{
	
			final_taxable_value=0;
			var prod_num=document.getElementById('product_num').value;
			prod_num_arr=prod_num.split('~');
			//alert(prod_num_arr);
			prod_num_arr[0]=1;
			for(var i=0;i<prod_num_arr.length;i++)
			{
					
					var supr=parseFloat(document.getElementById("txt_supr"+prod_num_arr[i]).value);
					var disc=parseFloat(document.getElementById("txt_disc"+prod_num_arr[i]).value);
					//var disc=document.getElementById("txt_disc"+prod_num_arr[i]).value);
					 if(disc>0)
					 {
					newsr=parseFloat(supr)-(parseFloat(supr)*parseFloat(disc/100));
					}
					else
					{
					newsr=parseFloat(supr);
					}
					var qty=document.getElementById("txt_qty"+prod_num_arr[i]).value;
					var taxable_amount=newsr*qty;  
					final_taxable_value=parseFloat(final_taxable_value) + parseFloat(taxable_amount);
					//document.getElementById("txt_taxable_amt").value=final_taxable_value;
					
			}
			
			if(final_taxable_value > 0)
			document.getElementById("txt_taxable_amt").value=parseFloat(final_taxable_value).toFixed(2);
			else
			document.getElementById("txt_taxable_amt").value=0;
			//find_pay_amt();
			
	}
	function totaltaxcal()
	{
	var cmb_tax=document.getElementById("cmb_tax").value.trim();
	var prod_num=document.getElementById('product_num').value;
	prod_num_arr=prod_num.split('~');
	prod_num_arr[0]=1;
	var final_tax_value=0;
	if(cmb_tax=="SR")
	{
	for(var i=0;i<prod_num_arr.length;i++)
	{
	
	var taxvalue_one=document.getElementById("txt_atax_amt"+prod_num_arr[i]).value;
	var tot_qty_one=document.getElementById("txt_qty"+prod_num_arr[i]).value;
	var total_tax_each_pdt=taxvalue_one*tot_qty_one;  
	final_tax_value=final_tax_value + total_tax_each_pdt;
	document.getElementById("txt_tot_taxvalue").value=parseFloat(final_tax_value).toFixed(4);
	document.getElementById("txt_total_tax").value=parseFloat(final_tax_value).toFixed(2);
	} 
	}
	/*else
	{
	for(var i=0;i<prod_num_arr.length;i++)
	{
	
	var taxvalue_one=document.getElementById("txt_atax_amt"+prod_num_arr[i]).value;
	var tot_qty_one1=document.getElementById("txt_qty"+prod_num_arr[i]).value;
	var tot_qty_one2=document.getElementById("txt_free_pack"+prod_num_arr[i]).value;
	if(tot_qty_one2>0)
	tot_qty_one=parseFloat(tot_qty_one1)+parseFloat(tot_qty_one2);
	else
	tot_qty_one=parseFloat(tot_qty_one1);
	var total_tax_each_pdt=taxvalue_one*tot_qty_one; 
	final_tax_value=final_tax_value + total_tax_each_pdt;
	document.getElementById("txt_tot_taxvalue").value=parseFloat(final_tax_value).toFixed(4);
	} 
	}*/
	}
	function find_pay_amt()
	{
			adj_amt=grand_amt=grand_amt=pay=0;
			grand_amt=parseFloat(document.getElementById("txt_grand_tot_amt").value);
			if(!grand_amt)
			grand_amt=0;
			adj_amt=parseFloat(document.getElementById("txt_adj_amt").value);
			if(!adj_amt)
			adj_amt=0;
			pay=grand_amt-adj_amt;
			document.getElementById("txt_pay").value=pay.toFixed(2);
	}
	function chk_sr_rate(id)
	{
			var str_check=stringchknum(document.getElementById('txt_sr'+id));
			if(str_check==true)
			{
					sr=parseFloat(document.getElementById('txt_sr'+id).value.trim());
					mrp=parseFloat(document.getElementById("txt_mrp"+id).value.trim());
					supr=parseFloat(document.getElementById("txt_supr"+id).value.trim());
					if(mrp!=0)
					{
					if(mrp >= sr &&  sr >= supr)
					{
						return true;
					}
					else
					{
						document.getElementById('txt_sr'+id).value="";
						alert("Selling Rate must be less than Mrp and greater than Supplier Rate");
						document.getElementById('txt_sr'+id).focus();
						return false;
					}
					}
					else
					{
					alert("MRP is 0");
					return true;
					}
			}
			else
			return false;
			
	}

		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';hidpastrpurchase_pdt_search.php?row_id="+val
			//var passtring=document.getElementById("hidpastr").value;
			window.parent.location.href='purchase_invoice.php?funct='+passtring;
			//window.parent.location.href='purchase_invoice.php?pastr='$encripted_menuidies;
		}
		
		function fullvalid(btnid)
		{
		//alert(btnid)
			if(!document.getElementById("txt_invoice_no").value.trim())
			{
				alert("Please Enter A Invoice Number");
				document.getElementById("txt_invoice_no").focus();
				return false;
			}
			else if(!document.getElementById("txt_inv_date").value.trim())
			{
				alert("Please select A Invoice date");
				document.getElementById("txt_inv_date").focus();
				return false;
			}
			else if(!document.getElementById("txt_rcvd_date").value.trim())
			{
				alert("Please select A Received date");
				document.getElementById("txt_rcvd_date").focus();
				return false;
			}
			else if(!document.getElementById("supplier").value.trim())
			{
				alert("Please Enter A Supplier Name");
				document.getElementById("supplier").focus();
				return false;
			}
			/*else if(!document.getElementById("txt_lr").value.trim())
			{
				alert("Please Enter A LR No");
				document.getElementById("txt_lr").focus();
				return false;
			}*/
			else if(document.getElementById("stck_chckr").value==0)
			{
				alert("Please Select Stock Checked Person");
				document.getElementById("stck_chckr").focus();
				return false;
			}
			else
			{
					var prod_num=document.getElementById('product_num').value;
					prod_num_arr=prod_num.split('~');
					prod_num_arr[0]=1;
					for(var i=0;i<prod_num_arr.length;i++)
					{
							 if(!document.getElementById("txt_prod_code"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Choose a product");
								document.getElementById("product_sel"+prod_num_arr[i]).focus();
								return false;
							}
							else if(!document.getElementById("txt_batch"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a Batch Id");
								document.getElementById("txt_batch"+prod_num_arr[i]).focus();
								return false;
							}
							else  if(!document.getElementById("txt_exp_date"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a Expiry Date");
								document.getElementById("txt_exp_date"+prod_num_arr[i]).focus();
								return false;
								
							}
							else  if(!document.getElementById("txt_qty"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a Quantity");
								document.getElementById("txt_qty"+prod_num_arr[i]).focus();
								return false;
								
							}
							else  if(!document.getElementById("txt_mrp"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a Price of Product");
								document.getElementById("txt_mrp"+prod_num_arr[i]).focus();
								return false;
								
							}
							else  if(!document.getElementById("txt_supr"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a Supplier Rate");
								document.getElementById("txt_supr"+prod_num_arr[i]).focus();
								return false;
								
							}
							
							else  if(!document.getElementById("txt_sr"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a SR amount");
								document.getElementById("txt_sr"+prod_num_arr[i]).focus();
								return false;
								
							}
							
					}
					
					var times=document.getElementById("product_num").value;
					if(times)
					{
					var sp_vlu=times.split('~')
					var len=sp_vlu.length;
					}
					
			var myuid = new Array();
			var mybatchid = new Array();
	var times=document.getElementById("product_num").value;
	var sp_vluArray=times.split('~')
	var lenofArray=sp_vluArray.length;
	
	
	if(!len)len=1;
	//alert("count="+len);
	for(var i=1; i<=len; i++) {
	
	
	
	//alert(sp_vlu[i]);
	    var newval=i-1;
	    var Orgvaluel=sp_vluArray[newval];
		
		if(i>1) var valuel=Orgvaluel;
		else var valuel=i;
		if(document.getElementById('txt_prod_code'+valuel).value && document.getElementById('txt_batch'+valuel).value) {
		//alert(document.getElementById('txt_prod_code'+valuel).value);
		myuid[i]=document.getElementById('txt_prod_code'+valuel).value;
		mybatchid[i]=document.getElementById('txt_batch'+valuel).value;
		//alert("i==="+i)
			for(var k=1;k<i;k++)
			{
				//alert("Inside k="+k);
				if(document.getElementById('txt_prod_code'+valuel).value  && document.getElementById('txt_batch'+valuel).value)
				{
					var uids=document.getElementById('txt_prod_code'+valuel).value;
					var bids=document.getElementById('txt_batch'+valuel).value;
					var productStr=document.getElementById('product_sel'+valuel).value;
					var uidarr=myuid[k];
					var bidarr=mybatchid[k];
					uids=uids.trim();uidarr=uidarr.trim();
					bids=bids.trim();bidarr=bidarr.trim();
					//alert(uids+"    "+ uidarr);
						if(uids==uidarr && (bids==bidarr))
						{
						//alert(uids+" In   "+ uidarr);
						
						alert('Sorry'    +" "+   productStr   +' Product Repeated.');
						return false;
						}
						//return false;
				}
			
		   }
		}
		}
					
				var btnvalue=btnid;
				if(btnvalue=='Save')
				var r=confirm("Do you want to Save ..?");
				else if(btnvalue=='Update')
				var r=confirm("Do you want to Update ..?");
				else if(btnvalue=='Approve')
				var r=confirm("Do you want to Approve ..?");
				if (r==true)
				return true;
				else
				return false;
			}
			
		}

		function addmoreproduct()
		{
			 document.getElementById("prev_det_box").innerHTML="";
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
			
			if(document.getElementById("product_sel"+product_prev).value==0  && document.getElementById("txt_product_name"+product_prev).value.trim() =="")
			{
				alert("Please Select Product");
				document.getElementById("product_sel"+product_prev).focus();
				return false;
				
			}
			else
			if(!document.getElementById("txt_batch"+product_prev).value.trim())
			{
				alert("Please Enter Batch No of Product");
				document.getElementById("txt_batch"+product_prev).focus();
				return false;
			}
			else
			if(!document.getElementById("txt_exp_date"+product_prev).value.trim())
			{
				alert("Please Enter Expiry date of Product");
				document.getElementById("txt_exp_date"+product_prev).focus();
				return false;
			}
			else
			{
				
						document.getElementById("product_sel"+product_prev).style.display="";
						//document.getElementById('txt_product_name'+product_prev).style.display=""; ////commented by mm for enabling product_sel
						
						//document.getElementById('txt_prod_code'+id).value=value;
				document.getElementById('added'+timesdis).style.display="";
				
				vlaid=times+'~'+timesdis;
				
				document.getElementById("product_num").value=vlaid;
			}
		}
		function delproduct(im)
		{
			var times=document.getElementById("product_num").value;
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
			 grant_amt_cal();
		}
		function go_print()
			{
					var txt_invoice_index=document.getElementById("txt_invoice_index").value;
					if(txt_invoice_index)
					window.open ('counter_issue_pdf.php?invoice_index='+txt_invoice_index);
			}
		function chk_batch(cur_btch,id)
		{
			if(cur_btch && id)
			{
				var prdct=document.getElementById("product_sel"+id).value;
				if(prdct)
				{
					var flag=0;
					for(var i=1;i<id;i++)
					{
						var chk_prdct=document.getElementById("product_sel"+i).value;
						var chk_btch=document.getElementById("txt_batch"+i).value;
						if(chk_prdct==prdct && chk_btch==cur_btch)
						{
							flag=1;
							break;
						}
						
					}
					if(flag==1)
					{
						alert("The Product is alredyexisted with the same batch id");
						document.getElementById("txt_batch"+id).value="";
						document.getElementById("txt_batch"+id).fovus();
					}
				}
			}
			
		}
function clear_row(im)
		{
			document.getElementById('product_sel'+im).value="";
			document.getElementById('txt_prod_code'+im).value="";
			document.getElementById('txt_type'+im).value="";
			document.getElementById('txt_mfg'+im).value="";
			
			//load_invoice_d(k,prod_order);
			document.getElementById('txt_batch'+im).value="";
			document.getElementById('txt_exp_date'+im).value="";
			document.getElementById('txt_pack'+im).value="";
			document.getElementById('txt_qty'+im).value="";
			document.getElementById('txt_free_pack'+im).value="";
			document.getElementById('txt_replace'+im).value="";
			document.getElementById('txt_mrp'+im).value="";
			document.getElementById('txt_c_rate'+im).value="";
			document.getElementById('txt_sr'+im).value="";
			document.getElementById('txt_amt'+im).value="";
		//	document.getElementById('txt_ex'+im).value="";
			//document.getElementById('txt_stax'+im).value="";
			document.getElementById('txt_disc'+im).value="";
			document.getElementById('txt_supr'+im).value="";
			document.getElementById('txt_atax_amt'+im).value="";
			//document.getElementById('txt_grand_tot_amt').value="";
			//document.getElementById('txt_adj_amt').value="";
			//document.getElementById('txt_pay').value="";
			document.getElementById('txt_tot_qty'+im).value="";
			
		}
		
		
function clearproduct1()
{
			document.getElementById('product_sel1').value="";
			document.getElementById('txt_prod_code1').value="";
			document.getElementById('txt_type1').value="";
			document.getElementById('txt_mfg1').value="";
			
			//load_invoice_d(k,prod_order);
			document.getElementById('txt_batch1').value="";
			document.getElementById('txt_exp_date1').value="";
			document.getElementById('txt_pack1').value="";
			document.getElementById('txt_qty1').value="";
			document.getElementById('txt_free_pack1').value="";
			document.getElementById('txt_replace1').value="";
			document.getElementById('txt_mrp1').value="";
			document.getElementById('txt_c_rate1').value="";
			document.getElementById('txt_sr1').value="";
			document.getElementById('txt_amt1').value="";
			//document.getElementById('txt_ex1').value="";
			//document.getElementById('txt_stax1').value="";
			document.getElementById('txt_disc1').value="";
			document.getElementById('txt_supr1').value="";
			document.getElementById('txt_atax_amt1').value="";
			//document.getElementById('txt_grand_tot_amt').value="";
			//document.getElementById('txt_adj_amt').value="";
			//document.getElementById('txt_pay').value="";
			document.getElementById('txt_tot_qty1').value="";
			grant_amt_cal();
}
function clearall()
{
document.getElementById('txt_inv_date').value=today;
document.getElementById('txt_lr').value="";
document.getElementById('txt_despatch').value="";
document.getElementById('txt_grand_tot_amt').value="";
document.getElementById('supplier').value="";
document.getElementById('txt_rcvd_date').value=today;
document.getElementById('txt_adj_amt').value="";
document.getElementById('txt_remarks').value="";
document.getElementById('cmb_tax').value="";
document.getElementById('txt_app_stat').value="";
document.getElementById('txt_prod_code1').value="";
document.getElementById('product_sel1').value="";
document.getElementById('txt_type1').value="";
document.getElementById('txt_mfg1').value="";
document.getElementById('txt_batch1').value="";
document.getElementById('txt_exp_date1').value="";
document.getElementById('txt_pack1').value="";
document.getElementById('txt_qty1').value="";
document.getElementById('txt_free_pack1').value="";
document.getElementById('txt_replace1').value="";
document.getElementById('txt_mrp1').value="";
document.getElementById('txt_c_rate1').value="";
document.getElementById('txt_sr1').value="";
document.getElementById('txt_amt1').value="";
//document.getElementById('txt_ex1').value="";
//document.getElementById('txt_stax1').value="";
document.getElementById('txt_disc1').value="";
document.getElementById('txt_supr1').value="";
document.getElementById('txt_pay').value="";
document.getElementById('txt_tot_qty1').value="";
document.getElementById('txt_atax_amt1').value="";
document.getElementById('stck_chckr').value=0;
document.getElementById('butn_save').value='Save';
document.getElementById('butn_save').disabled=false;
document.getElementById('btn_approve').disabled=false;

}
function showIETooltip(cboname)
{
	//alert(cboname);
	var obj = document.getElementById(cboname);
	if(cboname=='txt_mrp1')              tooltip =  document.getElementById('dvDiv1');
	tooltip.innerHTML = obj.options[obj.selectedIndex].title;
	//alert(tooltip.innerHTML);
	//alert(tooltip.innerHTML);
	/*  mouseX=e.pageX?e.pageX:e.clientX;
	mouseY=e.pageY?e.pageY:e.clientY;
	tooltip.style.left=mouseX+50;
	tooltip.style.top=mouseY;*/
	
    tooltip.style.display = 'block';
	var t=setTimeout(function (){tooltip.style.display = 'none';} ,3000);
}
function hideIETooltip(tooltip){
	tooltip.innerHTML = '';
	tooltip.style.display = 'none';
}
function invoicecheck()
{

if(document.getElementById("txt_invoice_no").value=="")
{
alert("Please enter the invoice number");
return false;
}
else
return true;
}
 function split_supplier(value)
		{
		var split_value=value.split('***');
		document.getElementById("suppliername").value=split_value[0];
		}
	</script>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	.verysmalltxtexp {
	background-image:url(images/form_bg.jpg);
	background-repeat:repeat-x;
	border:1px solid #d1c7ac;
	width: 57px;
	color:#333333;
	font-size:12px;
	padding:3px;
	margin-right:4px;
	margin-bottom:8px;
	font-family:Arial, Helvetica, sans-serif;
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
	<form id="frm" name="frm" method="post" >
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
	
	<input type="hidden" name="txt_invoice_index" id="txt_invoice_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="txt_app_stat" id="txt_app_stat" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hiddeleteval" id="hiddeleteval" value="<?php print($deletefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="10" align="center"><b>PURCHASE INVOICE </b></td>
		</tr>
		<tr>
		<td colspan="4" >
		       <!--   <fieldset  class="fieldsetnew1" >-->
			    <fieldset  class="fieldsetnew" >
			  
		        <table width="100%" border='0' >
                  <tr>
                    <td colspan="6" ><legend style="width:50% ">Invoice Details</legend>
                    </td>
                  </tr>
                  <tr>
                    <td width="88" align="left">Invoice No <span class="mandatory">*</span></td>
                    <td width="3">:</td>
                    <td width="164" ><input type="text" name="txt_invoice_no" id="txt_invoice_no" class="txtbox" value=""  maxlength="20" autofocus="autofocus" onChange="invoice_chk(this)" ></td>
                    <td width="34" rowspan="5" align="left">Order No. </td>
                    <td width="4" rowspan="5" >:</td>
                    <td width="20%" rowspan="5" align="justify">
					<input type="hidden" id="order_count"/>
					<div id="order_sel_box" style='
					height:200px;  
					display: block;
					padding: 8px 20px 5px 10px;
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;
					width: 70%;'>
                     </div></td>
					 <td width="211" rowspan="6" align="left"><input type="hidden" name="order_no" id="order_no">
					<div id="order_det_box" style="display:block; 
					padding: 8px 20px 5px 
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;
					height:200px;  
					width: 98%;'" >
					
					</div>
					</td>
					
                  </tr>
                  <tr>
                    <td align="left"> Invoice Date <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><input type="text" name="txt_inv_date" id="txt_inv_date" value="<?php echo $curnt_date;?>" onBlur="checkDate(this);" class="txtbox"  maxlength="10">
                        <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                        <script type="text/javascript">
				Calendar.setup({
				inputField : "txt_inv_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			    </script></td>
                  </tr>
                  <tr>
                    <td  align="left">Received On <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><input type="text" name="txt_rcvd_date" id="txt_rcvd_date" value="<?php echo $curnt_date;?>" onBlur="checkDate(this);" class="txtbox"  maxlength="10">
                        <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
                        <script type="text/javascript">
				Calendar.setup({
				inputField : "txt_rcvd_date",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			</script></td>
                  </tr>
                  <tr>
                    <td  align="left"> Supplier Id <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><input type="text" name="suppliername" id="suppliername" class="txtbox"  maxlength="20" onClick="return invoicecheck();" onChange="split_supplier(this.value);" onBlur="loadOrder_product(document.getElementById('supplier'),'Load_Supplier');">
					<input type="hidden" name="supplier" id="supplier" value="">
					<input type="hidden" name="order_index" id="order_index" value="">
					
					</td>
                  </tr>
                  <tr>
                  <!--  <td  align="left"> LR No. <span class="mandatory">*</span></td>-->
				  <td  align="left"> LR No.</td>
                    <td >:</td>
                    <td ><input type="text" name="txt_lr" id="txt_lr" class="txtbox"  maxlength="20"/></td>
                  </tr>
                  <tr>
                    <td  align="left"> Tax on <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><select name="cmb_tax" id="cmb_tax" >
                      <?php ?>
                    <!--  <option value="MRP">MRP</option>-->
					    <option value="SR">SR</option>
                      </select>
                    </td>
			        <td align="left"> Despatched By. </td>
			        <td >:</td>
			        <td ><input name="txt_despatch" id="txt_despatch" type="text"></td>
                  </tr>
                  <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td><input type="hidden" name="taxvalMrp" id="taxvalMrp" value=<?php echo $taxvalMRP ?>></td>
					<td><input type="hidden" name="taxvalSr" id="taxvalSr" value=<?php echo $taxvalSR ?>></td>
          
                    <td>&nbsp;</td>
                    <td></td>
                  </tr>
                </table>
          </fieldset>
         </td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
		<td colspan="4" >
			<div style="overflow:auto;width=100%; ">
		    <fieldset   class="fieldsetnew1">
			
		    <table width="100%" height="166" >
			    <tr>
		  		<td colspan="22" ><legend>Product Details</legend></td>
		  	    </tr>
				<tr><td colspan="17" align="right">
				<div id="order_qty_box" style="display:block; 
					padding: 8px 20px 5px 
					border: 2px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;
					height:30px;  
					width: 100%;'" ></div></td></tr>
		    <tr bgcolor="#CC9999">
		  <th width="164" align="center" class="tdtr1s">&nbsp;</th>
			 <th width="44" align="center" class="tdtr1s">Type</th>
		      <th width="164" align="center" class="tdtr1s">Product</th>
		      <th width="60" align="center" class="tdtr1s">HSN Code</th>
		      <th width="80" align="center" class="tdtr1s">Mfgr</th>
		      <th width="60" align="center" class="tdtr1s">Batch</th>
		      <th width="49" align="center" class="tdtr1s">Expiry</th>
		      <th width="60" align="center" class="tdtr1s">Pack</th>
		      <th width="60" align="center" class="tdtr1s">Quantity</th>
		      <th width="60" align="center" class="tdtr1s">Free</th>
		      <th width="60" align="center" class="tdtr1s">Replace</th>
		      <th width="60" align="center" class="tdtr1s">Tot Qty</th>
		      <th width="80" align="center" class="tdtr1s">MRP</th>
		      <th width="80" align="center" class="tdtr1s">Sup.Rate</th>
		  <!--    <th width="60" align="center" class="tdtr1s">Ex</th>
		      <th width="60" align="center" class="tdtr1s">STx</th>-->
		      <th width="60" align="center" class="tdtr1s">Dis</th>
			    <th width="60" align="center" class="tdtr1s">CGST</th>
			  <th width="60" align="center" class="tdtr1s">SGST</th>
			  <th width="60" align="center" class="tdtr1s">IGST</th>
			  <th width="60" align="center" class="tdtr1s">UGST</th>
			    <th width="60" align="center" class="tdtr1s">TxAmnt</th>
		      <th width="80" align="center" class="tdtr1s">CRate</th>
		      <th width="80" align="center" class="tdtr1s">SR</th>
		      <th width="80" align="center" class="tdtr1s">Amount</th>
		      <th width="49" bgcolor="#FFFFFF"></th>
		    </tr>
		    <tr>
		      <td><input type="checkbox" name="chkcompany1" id="chkcompany1"  onClick="return chkmannualEntry(1);" title="For Mannual Entry" ></td>
		    <?php
		//echo $sup_index;
		?>
		<td><input type="text" name="txt_type1" id="txt_type1" value="" class="txtboxlarge12" readonly="readonly"></td>
		      <td><input name="txt_product_name1" id="txt_product_name1" type="hidden" readonly="true" style="display:none " >
			 
			 <!-- <select name="product_sel1" id="product_sel1" class="combo_small" onChange="return load_invoice_d(1,this.value);">
			      <option value="0">--Select Product--</option>
			    </select>-->
				 <input name="txt_prod_code1" id="txt_prod_code1" type="hidden" value="">
                 <input type="text" name="product_sel1" id="product_sel1" value="" class="txtboxlarge12" onKeyPress="return pdtautocomplete(1,this.value);" onKeyUp="return autosearch(1,event);" onBlur="return load_invoice_d(1,this.value);">
</td>
			    <td><input type="text" name="txt_hsn1" id="txt_hsn1" value="" class="normalsmall"  readonly="readonly"></td>
		     <!-- <td><input type="text" name="txt_type1" id="txt_type1" value="" class="verysmall" readonly="readonly"></td>-->
		      <td><input type="text" name="txt_mfg1" id="txt_mfg1" value="" class="normalsmall" onChange="return calculate_qnt(1,this.value);"></td>
		      <td><input type="text" name="txt_batch1" id="txt_batch1" value="" class="normalsmall" onKeyPress="return qtydetails(1);" ></td>
		      <td><input type="text" name="txt_exp_date1" id="txt_exp_date1" value="" class="verysmalltxtexp"  maxlength="7" onBlur="checkExp(this,this.value);" placeholder = "mm-yyyy"></td>
		      <td><input type="text" name="txt_pack1" id="txt_pack1" value="" class="normalsmall"  onChange="return stringchknum(this),find_tot_qty(1);" onKeypress="return numeric(event);" ></td>
		      <td><input type="text" name="txt_qty1" id="txt_qty1" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_qty(1);" onKeypress="return numeric(event);"></td>
		      <td><input type="text" name="txt_free_pack1" id="txt_free_pack1" value="" class="normalsmall" width="10" onChange="return stringchknum(this),find_tot_qty(1);" onKeypress="return numeric(event);"></td>
		      <td><input type="text" name="txt_replace1" id="txt_replace1" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_qty(1);" onKeypress="return numeric(event);" ></td>
		      <td><input type="text" name="txt_tot_qty1" id="txt_tot_qty1" value="" class="normalsmall" readonly="readonly"></td>
		  	 <td><input  type="text" name="txt_mrp1" id="txt_mrp1" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_tax(1);" onDblClick="return load_prev_dtls(1);"></td>
		   	  <td><input type="text" name="txt_supr1" id="txt_supr1" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_tax(1);" onDblClick="return load_prev_dtls(1);"  ></td>
			<!--  <td><input type="text" name="txt_ex1" id="txt_ex1" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_tax(1);" onDblClick="return load_prev_dtls(1);" ></td>
		      <td><input type="text" name="txt_stax1" id="txt_stax1" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_tax(1);" onDblClick="return load_prev_dtls(1);"  ></td>-->
		     <td><input type="text" name="txt_disc1" id="txt_disc1" value="" class="normalsmall"  onChange="return stringchknum(this),find_tot_tax(1);" onDblClick="return load_prev_dtls(1);"></td>
			  <td><input type="text" name="txt_cgst1" id="txt_cgst1" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_cgst(this.value,1),find_tot_tax(1);" onDblClick="return load_prev_dtls(1);"  ></td>
		      <td><input type="text" name="txt_sgst1" id="txt_sgst1" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_cgst(this.value,1),find_tot_tax(1);" onDblClick="return load_prev_dtls(1);"  ></td>
			   <td><input type="text" name="txt_igst1" id="txt_igst1" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_cgst(this.value,1),find_tot_tax(1);" onDblClick="return load_prev_dtls(1);"  ></td>
			    <td><input type="text" name="txt_ugst1" id="txt_ugst1" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_cgst(this.value,1),find_tot_tax(1);" onDblClick="return load_prev_dtls(1);"  >
				<input type="hidden" name="tot_gst1" id="tot_gst1" value="0" class="normalsmall">
				</td>
			
			  <td><input type="text" name="txt_atax_amt1" id="txt_atax_amt1" value="" class="normalsmall" readonly="readonly" onDblClick="return load_prev_dtls(1);" ></td>
		      <td><input type="text" name="txt_c_rate1" id="txt_c_rate1" value="" class="normalsmall" onDblClick="return load_prev_dtls(1);" onChange="tot_amt_cal(1);"></td>
		      <td><input type="text" name="txt_sr1" id="txt_sr1" value="" class="normalsmall"  onChange="return chk_sr_rate(1);" onDblClick="return load_prev_dtls(1);"></td>
		      <td><input type="text" name="txt_amt1" id="txt_amt1" value="" class="bigsmall" readonly="readonly" ></td>
			  <td><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="addmoreproduct();" /></td>
			  <td><img src="../images/del.png" id="habitclear" name="habitclear"  onclick="clearproduct1();"/></td>
		    </tr>
			
		    <?php
		 for($im=2;$im<=20;$im++)
		{
		?>
		    <tr id="<?php echo 'added'.$im;?>" style="display:none ">
		      <td><input type="checkbox" id="chkcompany<?php echo $im ?>" name="chkcompany<?php echo $im ?>"  onClick="return chkmannualEntry(<?php echo $im ?>);" title="For Mannual Entry"></td>
					<td><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly"></td>
					<td><input name="txt_product_name<?php echo $im ?>" id="txt_product_name<?php echo $im ?>" type="text" readonly="true" style="display:none ">
					<input name="txt_prod_code<?php echo $im ?>" id="txt_prod_code<?php echo $im ?>" type="hidden" >
					<!--<select name="product_sel<?php echo $im ?>" id="product_sel<?php echo $im ?>" class="combo_small" onChange="return load_invoice_d(<?php echo $im ?>,this.value);">
					<option value="0">--Select Product--</option>
					</select>-->
					<input type="text" name="product_sel<?php echo $im ?>" id="product_sel<?php echo $im ?>" value="" class="txtboxlarge12" onKeyPress="return pdtautocomplete(<?php echo $im ?>,this.value);" onKeyUp="return autosearch('<?php echo $im ?>',event);"  onBlur="return load_invoice_d(<?php echo $im ?>,this.value);">
					</td>
					<td><input type="text" name="txt_hsn<?php echo $im ?>" id="txt_hsn<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
					<!--<td><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="verysmall" readonly="readonly"></td>-->
					<td><input type="text" name="txt_mfg<?php echo $im ?>" id="txt_mfg<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
					<td><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="normalsmall" onChange="return chk_batch(this.value,<?php echo $im; ?>);" onKeyPress="return qtydetails('<?php echo $im; ?>');"></td>
					<td><input type="text" name="txt_exp_date<?php echo $im ?>" id="txt_exp_date<?php echo $im ?>" value="" class="verysmalltxtexp"  maxlength="7"  onBlur="checkExp(this,this.value);" placeholder = "mm-yyyy"></td>
					<td><input type="text" name="txt_pack<?php echo $im ?>" id="txt_pack<?php echo $im ?>" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_qty(<?php echo $im ?>);" onKeypress="return numeric(event);"  ></td>
					<td><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value=""  onChange="return stringchknum(this),find_tot_qty('<?php echo $im; ?>');" onKeypress="return numeric(event);"  class="normalsmall"></td>
					<td><input type="text" name="txt_free_pack<?php echo $im ?>" id="txt_free_pack<?php echo $im; ?>" value="" onChange="return stringchknum(this),find_tot_qty( <?php echo $im; ?> );" onKeypress="return numeric(event);" class="normalsmall"> </td> 
					<td><input type="text" name="txt_replace<?php echo $im ?>" id="txt_replace<?php echo $im ?>" value="" onChange="return stringchknum(this),find_tot_qty(<?php echo $im; ?>);" onKeypress="return numeric(event);" class="normalsmall" ></td>
					<td><input type="text" name="txt_tot_qty<?php echo $im ?>" id="txt_tot_qty<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
					<td><input type="text" name="txt_mrp<?php echo $im ?>" id="txt_mrp<?php echo $im ?>" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_tax(<?php echo $im; ?>);" onDblClick="return load_prev_dtls(<?php echo $im; ?>);"></td>
					<td><input type="text" name="txt_supr<?php echo $im ?>" id="txt_supr<?php echo $im ?>" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_tax(<?php echo $im; ?>);" onDblClick="return load_prev_dtls(<?php echo $im; ?>);"></td>
					<td><input type="text" name="txt_disc<?php echo $im ?>" id="txt_disc<?php echo $im ?>" value="" class="normalsmall" onChange="find_tot_tax(<?php echo $im; ?>);" onDblClick="return load_prev_dtls(<?php echo $im; ?>);"></td>
					<td><input type="text" name="txt_cgst<?php echo $im ?>" id="txt_cgst<?php echo $im ?>" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_cgst(this.value,<?php echo $im; ?>),find_tot_tax(<?php echo $im; ?>);" onDblClick="return load_prev_dtls(<?php echo $im; ?>);"></td>
					<td><input type="text" name="txt_sgst<?php echo $im ?>" id="txt_sgst<?php echo $im ?>" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_cgst(this.value,<?php echo $im; ?>),find_tot_tax(<?php echo $im; ?>);" onDblClick="return load_prev_dtls(<?php echo $im; ?>);"></td>
					<td><input type="text" name="txt_igst<?php echo $im ?>" id="txt_igst<?php echo $im ?>" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_cgst(this.value,<?php echo $im; ?>),find_tot_tax(<?php echo $im; ?>);" onDblClick="return load_prev_dtls(<?php echo $im; ?>);"></td>
					<td><input type="text" name="txt_ugst<?php echo $im ?>" id="txt_ugst<?php echo $im ?>" value="" class="normalsmall" onChange="return stringchknum(this),find_tot_cgst(this.value,<?php echo $im; ?>),find_tot_tax(<?php echo $im; ?>);" onDblClick="return load_prev_dtls(<?php echo $im; ?>);">
					<input type="hidden" name="tot_gst<?php echo $im ?>" id="tot_gst<?php echo $im ?>" value="" class="normalsmall">
					</td>
				
				
					<td><input type="text" name="txt_atax_amt<?php echo $im ?>" id="txt_atax_amt<?php echo $im ?>" value="" class="normalsmall" readonly="readonly" onDblClick="return load_prev_dtls(<?php echo $im; ?>);" ></td>
					<td><input type="text" name="txt_c_rate<?php echo $im ?>" id="txt_c_rate<?php echo $im ?>" value="" class="normalsmall" onChange="tot_amt_cal(<?php echo $im; ?>);" onDblClick="return load_prev_dtls(<?php echo $im; ?>);"></td>
					<td><input type="text" name="txt_sr<?php echo $im ?>" id="txt_sr<?php echo $im ?>" value="" class="normalsmall" onChange="return chk_sr_rate(<?php echo $im; ?>);" onDblClick="return load_prev_dtls(<?php echo $im; ?>);"></td>
					<td><input type="text" name="txt_amt<?php echo $im ?>" id="txt_amt<?php echo $im ?>" value="" class="bigsmall" readonly="readonly" ></td>
					<td><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>
		    </tr>
		    <?php
		} 
		?>
		<tr>
		  <td nowrap="nowrap">&nbsp;</td>
		  <td nowrap="nowrap"><input type="button" name="but_tot_tax" id="but_tot_tax" value="Total Tax" onClick="return totaltaxcal();"><input type="text" name="txt_tot_taxvalue" id="txt_tot_taxvalue" class="bigsmall" readonly="readonly"></td></tr>
		<tr><td width="300" colspan="7"></td><td width="200" colspan='10' align="center"><input type="hidden" name="order_no" id="order_no">
					<div id="prev_det_box" style="display:block; 
					padding: 8px 20px 5px 10px
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					width: 400px;'" >
					
					</div></td></tr>
		    </table>
		    </fieldset></div></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
		  <td height="182" colspan="4" ><fieldset  class="fieldsetnew1" >
            <table >
              <tr>
                <td colspan="4" ><legend>Invoice Summary</legend>
                    </td>
              </tr>
              <tr>
                <td width="444" align="left"><label class="fontlabel">Remarks</label></td>
                <td width="96" align="left">&nbsp;</td>
                <td width="3"  ></td>
                <td width="145" >&nbsp;</td> <!--<td width="100"><input type="hidden" name="order_no" id="order_no">
					<div id="prev_det_box" style="display:block; 
					padding: 8px 20px 5px 
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					width: 200px;'" >
					
					</div></td>-->
              </tr>
               <tr>
                <td rowspan="5" align="left"><textarea  cols="50" rows="7" id="txt_remarks" name="txt_remarks" ></textarea></td>
                <td width="96" align="left"><label class="fontlabel">Taxable Amount</label> </td>
                <td width="3" >:</td>
                <td width="145"  ><input name="txt_taxable_amt" id="txt_taxable_amt" onChange="return stringchknum(this);" type="text"></td>
				
              </tr>
			   <tr>
                <td width="96" align="left"><label class="fontlabel">Total Tax </label></td>
                <td width="3" >:</td>
                <td width="145" ><input name="txt_total_tax" id="txt_total_tax" onChange="return stringchknum(this);" type="text"></td>
              </tr>
			   <tr>
                <td width="96" align="left"><label class="fontlabel">Total Amount</label></td>
                <td width="3" >:</td>
                <td width="145" ><input name="txt_grand_tot_amt" id="txt_grand_tot_amt" type="text" readonly="true"></td>
              </tr>
              <tr>
                <td width="96" align="left"><label class="fontlabel">Adjusted Amount </label></td>
                <td width="3" >:</td>
                <td width="145" ><input name="txt_adj_amt" id="txt_adj_amt" onChange="return stringchknum(this),find_pay_amt();" type="text"></td>
              </tr>
              <tr>
                <td width="96"  align="left"><label class="fontlabel">Payable Amount </label></td>
                <td width="3"  >:</td>
                <td width="145" ><input name="txt_pay" id="txt_pay" type="text" readonly="true"></td>
              </tr>
			    <tr>
                <td colspan="4" align="center">
				
              </tr>
			  <tr>
                <td colspan="1" align="right"><label class="fontlabel">Stock Checked By <span class="mandatory">*</span> :</label></td>
				<td colspan="1" align="center"><select name="stck_chckr" id="stck_chckr" onChange="">
				<option value="0" selected>--Select--</option>
				<?php  LoadCombo($conn,"security.userdetails","userid","employeename",'',"order by employeename asc"); ?>
				</select></td>
				<td colspan="1" align="center"></td>
				<td colspan="1" align="center"></td>
              </tr>
            </table>
		    </fieldset></td>
		  <td colspan="2">&nbsp;</td>
	  </tr>
		<tr>
			<td width="17%">&nbsp;</td>
			<td width="1%"></td>
			<td width="36%" align="right"><input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.value);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>
															 <input name="btn_approve" id="btn_approve" class="button1m" type="submit" onClick="return fullvalid(this.value);" style="display:none;" value="Approve"></td>
															 <input type="Button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style=" display : none "></td>
			<td width="40%" align="left"><input type="submit" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return clearall();"/></td>
			<td width="5%">&nbsp;</td>
			<td width="1%"></td>
			
		</tr>
		</table>
		</form>
		
		<table width="90%" align="center">
		<tr>
			<td ><table id="purchase_order_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th >Invoice Number</th>
		<th >Invoice Date</th>
		<th >Supplier Id</th>
		<th >Received Date</th>
		<th >Amount</th>
		<th >Approve Status</th>
		<th>Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >Invoice Number</th>
		<th >Invoice Date</th>
		<th >Supplier Id</th>
		<th >Received Date</th>
		<th >Amount</th>
		<th >Approve Status</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table></td>
		</tr>
		</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#purchase_order_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 6 }],
					"sAjaxSource": "purchase_invoice_grid.php"
				});
				
		  		$('#purchase_order_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#purchase_order_grid tbody,tfoot').css(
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