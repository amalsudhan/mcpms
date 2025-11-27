<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpms_godown_ajaxgrid.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$cur_userid=getCurUserId();
	//$CurUsId=getCurUserId(); 
	$roleid=$_SESSION['user_role']; 
	//if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	/*else
	$encripted_menuidies=$_SESSION['pster_pi'];
	$_SESSION['pster_pi']=$encripted_menuidies;*/
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid); 
	//$flagfunc=0;
	 $savefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,2);//save 
	 $savefunc=1;
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,5);//approve
	$taxvalMRP=getAfield($conn,"taxvalue","parameter.taxconstant","where taxon='MRP'");
	$taxvalSR=getAfield($conn,"taxvalue","parameter.taxconstant","where taxon='SR'");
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
		$taxon=isset($_POST["cmb_tax"]) && $_POST["cmb_tax"] ? test_input($_POST["cmb_tax"]) : '0';
		$userid=$cur_userid;
		$error=0;
		$stock_checked=isset($_POST["stck_chckr"]) && $_POST["stck_chckr"] ? test_input($_POST["stck_chckr"]) : '0';
		/*pg_query($conn,$beg_wrk);
		if(isset($_POST['save']) ) //&& $_POST['save']=="save"
		{
				//echo $invoice_date;
				//if($invoiceno && $invoice_date && $lrno && $amount && $supplier && $rec_date && $taxon  && $stock_checked)
				if($invoiceno && $invoice_date && $amount && $supplier && $rec_date && $taxon  && $stock_checked)
				{
						$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$supplier'");
						
						$app_status=1;
						 $fields=" invoiceno, invoice_date,
						lrno, despatchedby, amount, sup_index, supplier, rec_date, 
						adj_amount, remarks, taxon, userid,app_status,stock_checked";
						 $values="'$invoiceno', '$invoice_date', 
						'$lrno', '$despatchedby', '$amount', $sup_index, '$supplier', '$rec_date', 
						'$adj_amount', '$remarks', '$taxon', '$userid','$app_status','$stock_checked'";
						$msg_main=InsertQry($conn,"godown.purchase_invoice_m",$fields,$values);
						
						//print "in loop".$_POST['data'];
						if($msg_main)
						{
						
							/*if (isset($_POST['data']) && $_POST['data'])
							{
							$rcount=count($_POST['data']);
							$aRow=$_POST['data'];
							for ($r = 0, $rlen = $rcount; $r < $rlen-1; $r++) {

							$product_index=20333;
							$product_id=$aRow[$r][1];//mfgr//productid
							$mfr=$aRow[$r][2];//mfgr//productid
							$batch_id=$aRow[$r][3];//Batch
							$expiry_date=$aRow[$r][4];//Expiry
							$expiry_date='2016-11-15';
							$pack=$aRow[$r][5];//pack
							$qty=$aRow[$r][6];//qty
							$free=$aRow[$r][7];//qty
							$replaced=$aRow[$r][8];//qty
							$mrp=$aRow[$r][9];//mrp
							$cr=$aRow[$r][10];//mrp
							$sr=$aRow[$r][11];//mrp
							$amount=$aRow[$r][12];//mrp
							$er=$aRow[$r][13];//mrp
							$st=$aRow[$r][14];//mrp
							$discount=$aRow[$r][15];//mrp
							$supplier_rate=$aRow[$r][16];//mrp
							$order_index=27046;
							$orderno='12';
							$cost_value='1111';
							$listorder='1';
							$invoice_index=26998;
							$invoiceno='345';
		
		
							 print $q="insert into godown.purchase_invoice_d (invoice_index, invoiceno, product_index, product_id,batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr,amount, er, st, discount, supplier_rate, order_index, orderno,cost_value, listorder) values($invoice_index, '$invoiceno', $product_index, '$product_id','$batch_id', '$expiry_date' , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr','$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno','$cost_value', '$listorder')";
							 $Exc=pg_query($conn,$q);
		
		//$msg_dep=InsertQry($conn,"godown.purchase_invoice_d",$fields2,$values2);
		
						

								/*$invoice_index=getAfield($conn,"invoice_index","godown.purchase_invoice_m","where invoiceno='$invoiceno'");
								$product_num=isset($_POST["product_num"]) && $_POST["product_num"] ? $_POST["product_num"]: '';
								$numrow=array();
								$numrow=explode('~',$product_num);
								$numrow[0]=1;
								//$rowcnt=count($numrow);
								for($d=0; $d<count($numrow); $d++)
								{
										$rowid=$numrow[$d];
										$product_index1=isset($_POST["txt_prod_code".$rowid]) && $_POST["txt_prod_code".$rowid] ? test_input($_POST["txt_prod_code".$rowid]) : '0';
										//$prod_arr=explode('-',$product_index1);
										//$product_index=$prod_arr[1];
										//$prod_arr1=explode('/',$product_index1);
										$prod_arr=explode(',',$product_index1);
										$product_index=$prod_arr[0];
										$order_index=$prod_arr[1];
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
										$er=isset($_POST["txt_ex".$rowid]) && $_POST["txt_ex".$rowid] ? test_input($_POST["txt_ex".$rowid]) : '0';
										$st=isset($_POST["txt_stax".$rowid]) && $_POST["txt_stax".$rowid] ? test_input($_POST["txt_stax".$rowid]) : '0';
										$discount=isset($_POST["txt_disc".$rowid]) && $_POST["txt_disc".$rowid] ? test_input($_POST["txt_disc".$rowid]) : '0';
										$supplier_rate=isset($_POST["txt_supr".$rowid]) && $_POST["txt_supr".$rowid] ? test_input($_POST["txt_supr".$rowid]) : '0';
										$cost_value=$amount;
										$listorder=0;
										$tot_quantity=$qty+$free+$replaced;
										$tot_quantity=$pack*$tot_quantity;
										$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$product_index'");
										$orderno=getAfield($conn,"order_id","godown.godown_order_m","where order_index='$order_index'"); 
										$fields2=" invoice_index, invoiceno, product_index, product_id, 
										batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr, 
										amount, er, st, discount, supplier_rate, order_index, orderno, 
										cost_value, listorder";
										$values2=" $invoice_index, '$invoiceno', $product_index, '$product_id', 
										'$batch_id', $expiry_date , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr', 
										'$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno', 
										'$cost_value', '$listorder'";
										
										if($product_index && $order_index && $batch_id && $pack && $qty && $mrp && $amount && $sr <= $mrp && $sr >= $cr )
										{
												//$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$product_index'");
												//$orderno=getAfield($conn,"order_id","godown.godown_order_m","where order_index='$order_index'"); 
												
												/*$msg_dep=InsertQry($conn,"godown.purchase_invoice_d",$fields2,$values2);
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
								}*/
								/* }//for
								}//if*//*
*/
						/*}
						else
						{
								pg_query($conn,$ret_wrk);
								$error=1;
						}
						if($error==0)
						{
								pg_query($conn,$com_wrk);
								//$dis_msg="Purchase Invoice details saved successfully";
								print("<script>alert('Purchase Invoice details saved successfully');</script>");
								print("<script> window.parent.location.href='purchase_invoicehandgrid.php?pastr='$encripted_menuidies;</script>");
								
						}
						else
						{
								//$dis_msg="Operation Failed.";
								print("<script>alert('Operation Failed');</script>");
								print("<script> window.parent.location.href='purchase_invoicehandgrid.php?pastr='$encripted_menuidies;</script>");
						}
				/*}
				else
				{
						/*pg_query($conn,$ret_wrk);
						//$dis_msg="Please correctly insert  all mandatory fields";
								print("<script>alert('Please correctly insert  all mandatory fields');</script>");
								print("<script> window.parent.location.href='purchase_invoicehandgrid.php?pastr='$encripted_menuidies;</script>");*/
				/*} //**
				
		}
		elseif($_POST['butn_save']=="Update"  || $_POST['btn_approve']=="Approve"  )
		{
				s//if($invoice_index &&  $invoice_date && $lrno && $amount && $supplier && $rec_date && $taxon )
				if($invoice_index &&  $invoice_date && $amount && $supplier && $rec_date && $taxon )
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
								//$dis_msg="Purchase Invoice details Updated successfully";
								print("<script>alert('Purchase Invoice details Updated successfully');</script>");
								print("<script> window.parent.location.href='purchase_invoicehandgrid.php?pastr='$encripted_menuidies;</script>");
								
								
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
																		/*$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Delivered'","WHERE order_index='$order_index'");
																		//$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Pending'","WHERE order_index='$order_index'");
																		if($order_stat)
																		$error=0;
																		else
																		{
																				$error=1;
																				pg_query($conn,$ret_wrk);
																		}*/
																/*}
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
																/*$app_flag=0;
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
								if($error==0)
								{
										pg_query($conn,$com_wrk);
										//$dis_msg="Purchase Invoice details Approved successfully";
										print("<script>alert('Purchase Invoice details Approved successfully');</script>");
										print("<script> window.parent.location.href='purchase_invoicehandgrid.php?pastr='$encripted_menuidies;</script>");
								}
								else
								{
										pg_query($conn,$ret_wrk);
										//$dis_msg="Operation Failed";
										print("<script>alert('Operation Failed');</script>");
										print("<script> window.parent.location.href='purchase_invoicehandgrid.php?pastr='$encripted_menuidies;</script>");
								}
						}
						else
						{
								//$dis_msg="Operation Failed.";
								print("<script>alert('Operation Failed');</script>");
								print("<script> window.parent.location.href='purchase_invoicehandgrid.php?pastr='$encripted_menuidies;</script>");
						}
				}
				else
				{
						pg_query($conn,$ret_wrk);
						//$dis_msg="Please correctly input all mandaratory fields";
						print("<script>alert('Please correctly input all mandaratory fields');</script>");
						print("<script> window.parent.location.href='purchase_invoicehandgrid.php?pastr='$encripted_menuidies;</script>");
				}
		}
		
		if($dis_msg )
		{
				msgalert($dis_msg);
		}
		*/
		
}
?>
<script>  var resultarray=new Array();
var Taxresultarray=new Array();
//var sumArray=0;
</script>
<!doctype html>
<html>
<head>
  <meta charset='utf-8'>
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

  
 
 <link data-jsfiddle="common" rel="stylesheet" media="screen" href="handgrid/dist/handsontable.css">
  <link data-jsfiddle="common" rel="stylesheet" media="screen" href="handgrid/dist/pikaday/pikaday.css">
 <script data-jsfiddle="common" src="handgrid/dist/pikaday/pikaday.js"></script>
   <script data-jsfiddle="common" src="handgrid/dist/moment/moment.js"></script>
  <script data-jsfiddle="common" src="handgrid/dist/zeroclipboard/ZeroClipboard.js"></script>
 <script data-jsfiddle="common" src="handgrid/dist/numbro/numbro.js"></script>
 <script data-jsfiddle="common" src="handgrid/dist/numbro/languages.js"></script>
  <script data-jsfiddle="common" src="handgrid/dist/handsontable.js"></script>
  <!--
 <!-- Loading demo dependencies. They are used here only to enhance the examples on this page
  -->
  <!-- <link rel="stylesheet" media="screen" href="handgrid/demo/css/samples.css"> -->
<script  data-jsfiddle="common" src="handgrid/demo/js/samples.js"></script>
   <script src="handgrid/demo/js/highlight/highlight.pack.js"></script>
  <link rel="stylesheet" media="screen" href="handgrid/demo/js/highlight/styles/github.css">
  <link rel="stylesheet" href="handgrid/demo/css/font-awesome/css/font-awesome.min.css">

  <!--
  Facebook open graph. Don't copy this to your project :)
  -->
  <!--<meta property="og:title" content="Load &amp; Save (Ajax)">
  <meta property="og:description"
        content="Use the onChange callback to track changes made in the table. In the example below, $.ajax is used to load and save grid data.">
  <meta property="og:url" content="http://handsontable.com/demo/ajax.html">
  <meta property="og:image" content="http://handsontable.com/demo/image/og-image.png">
  <meta property="og:image:type" content="image/png">
  <meta property="og:image:width" content="409">
  <meta property="og:image:height" content="164">
  <link rel="canonical" href="http://handsontable.com/demo/ajax.html">-->

  <!--
  Google Analytics for GitHub Page. Don't copy this to your project :)
  -->
 </script>
 <script>
$(function() {

	$( "#supplier" ).autocomplete({
	
	source: 'searchsupl_man.php',
	minLength: 1
	});
	
});
/*function pdtautocomplete(val,str)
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
*/
function validfun(value, callback)
{
alert("value===="+value);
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

/*$(document).keypress(function(k)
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
	function tax_Change(value)
	{ 
		for(i=1;i<=100;i++)
		{
			find_tot_tax(i);
		}
	}
	
	function find_tot_tax(id)
	{
	alert(id)
			var cmb_tax=document.getElementById("cmb_tax").value.trim();
			alert(cmb_tax)
			var free=document.getElementById("txt_free_pack"+id).value; 
			if(!free)
			free=0;
			/*var excise=document.getElementById("txt_ex"+id).value;
			if(!excise) excise=0;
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
			 stax=parseFloat(document.getElementById("txt_stax"+id).value.trim());
			 if(!stax)
			 stax=0;
			if(cmb_tax=="MRP")
			{
				var taxval=document.getElementById("taxvalMrp").value;
				if(excise!=0 && disc==0)
				{
				newsupr=parseFloat(supr)+parseFloat(excise); 
				}
				else if(excise==0 &&  disc!=0)
				{
				newsupr=parseFloat(supr)-parseFloat(disc); 
				}
				else if(excise!=0 &&  disc!=0)
				{
				newsupr=parseFloat(supr)-parseFloat(excise)*parseFloat(disc)+parseFloat(excise); 
				}
				else 
				{
				newsupr=parseFloat(supr);
				}
				if(free==0)
				{ 
				tot_qty=mrp*(stax/100);
				tot_qty=tot_qty/taxval;
				}
				else
				{
				var taxval=document.getElementById("taxvalMrp").value;
				tot_qty=mrp*(stax/100);
				tot_qty=tot_qty/taxval;
				tot_qty=tot_qty*qtywithfree+supr;
				tot_qty=tot_qty/qtywithoutfree;
				}
				
			}
			else if(cmb_tax=="SR")
			{
				if(excise!=0 && disc==0)
				{
				newsupr=parseFloat(supr)+parseFloat(excise); 
				}
				else if(excise==0 &&  disc!=0)
				{
				newsupr=parseFloat(supr)-parseFloat(disc); 
				}
				else if(excise!=0 &&  disc!=0)
				{
				newsupr=parseFloat(supr)-parseFloat(excise)*parseFloat(disc)+parseFloat(excise); 
				}
				else 
				{
				newsupr=parseFloat(supr);
				}
				if(free==0)
				{
					var taxval=document.getElementById("taxvalSr").value;
					tot_qty=supr*(stax/100);
					tot_qty=tot_qty/taxval;
					
				}
				else
				{
				var taxval=document.getElementById("taxvalSr").value;
				tot_qty=supr*(stax/100);
				tot_qty=tot_qty/taxval;
				tot_qty=tot_qty*qtywithoutfree;
				tot_qty=tot_qty/qtywithfree;
				}
				
			}
			//alert(tot_qty);
			document.getElementById("txt_atax_amt"+id).value=tot_qty.toFixed(2);
			ax=parseFloat(document.getElementById("txt_atax_amt"+id).value.trim());
			if(!ax)
			ax=0;
			//var newsup=document.getElementById("txt_newsupr"+id).value;
			crate=newsupr+ax;
			document.getElementById("txt_c_rate"+id).value=crate.toFixed(2);
			tot_amt_cal(id);
			
	}*/
	/*function tot_amt_cal(id)
	{
		c_rate=qty=amt=0;
		qty=parseFloat(document.getElementById("txt_tot_qty"+id).value);
		if(!qty)
		qty=0;
		c_rate=parseFloat(document.getElementById("txt_c_rate"+id).value);
		if(!c_rate)
		c_rate=0;
		amt=qty*c_rate;
		document.getElementById("txt_amt"+id).value="";
		document.getElementById("txt_amt"+id).value=amt.toFixed(2);
		grant_amt_cal();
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
			document.getElementById("txt_grand_tot_amt").value="";
			document.getElementById("txt_grand_tot_amt").value=grand_amt.toFixed(2);
			find_pay_amt();
			
	}*/
	function find_pay_amt()
	{
	//alert("amnt")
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
					supr=parseFloat(document.getElementById("txt_c_rate"+id).value.trim());
					if(mrp >= sr &&  sr >= supr)
					{
						return true;
					}
					else
					{
						document.getElementById('txt_sr'+id).value="";
						alert("Selling Rate must be less than mrp and greater than Supplier rate");
						document.getElementById('txt_sr'+id).focus();
						return false;
					}
			}
			else
			return false;
			
	}

		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';hidpastrpurchase_pdt_search.php?row_id="+val
			//var passtring=document.getElementById("hidpastr").value;
			window.parent.location.href='purchase_invoicehandgrid.php?funct='+passtring;
			//window.parent.location.href='purchase_invoicehandgrid.php?pastr='$encripted_menuidies;
		}
		
		function fullvalid(btnid)
		{
		// hot.instance.getDataAtCell(row, 5); 
		 var Erowcount = hot.countRows();
		var rowcount=Erowcount-2;
		 //alert(Erowcount);
		// var Emptyrowcount = hot.countEmptyRows();
		// var rowcount=Erowcount-Emptyrowcount;
		 //alert(rowcount)
		
		 var p1=hot.getDataAtCell(rowcount, 0);
		 var batchid=hot.getDataAtCell(rowcount, 3);
		 var expdate=hot.getDataAtCell(rowcount, 4);
		 var pack=hot.getDataAtCell(rowcount, 5);
		 var qty=hot.getDataAtCell(rowcount, 6);
		  var mrp=hot.getDataAtCell(rowcount, 10);
		  var suprate=hot.getDataAtCell(rowcount, 11);
		   var SellingRate=hot.getDataAtCell(rowcount, 17);
		// var Emptyrowcount = hot.countEmptyRows();
		// var rowcount=Erowcount-Emptyrowcount;
		// alert(rowcount)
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
			
			
			else if(document.getElementById("stck_chckr").value==0)
			{
				alert("Please Select Stock Checked Person");
				document.getElementById("stck_chckr").focus();
				return false;
			}
			else if(p1==null)
			{
				 alert("Please Choose a product");
				 return false;
			}
			else if(batchid==null || batchid==0)
			{
				alert("Please Enter a Batch Id");
				 return false;
			}
			else if(expdate==null || expdate=="")
			{
				alert("Please Enter a Expiry Date");
				 return false;
			}
			else if(pack==null || pack=="" ||  pack==0)
			{
				alert("Please Enter a Package of Product");
				 return false;
			}
			else if(qty==null || qty=="" ||  qty==0)
			{
				alert("Please Enter a Quantity");
				 return false;
			}
			else if(mrp==null || mrp=="" ||  mrp==0 )
			{
				alert("Please Enter a Price of Product");
				 return false;
			}
			else if(suprate==null || suprate=="" ||  suprate==0 )
			{
				alert("Please Enter A Supplier Name");
				return false;
			}
			else if(SellingRate==null || SellingRate=="" ||  SellingRate==0 )
			{
				alert("Please Enter A Selling Rate");
				return false;
			}
			else return true;
			/*else
			{
			var proceed=confirm("Do you want Proceed");
					if(proceed==true)
					{
							return true;
					}
					else
					return false;
			}*/
			
		}

		/*function addmoreproduct()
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
		}*/
		function go_print()
			{
					var txt_invoice_index=document.getElementById("txt_invoice_index").value;
					if(txt_invoice_index)
					window.open ('counter_issue_pdf.php?invoice_index='+txt_invoice_index);
			}
		/*function chk_batch(cur_btch,id)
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
			document.getElementById('txt_ex'+im).value="";
			document.getElementById('txt_stax'+im).value="";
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
			document.getElementById('txt_ex1').value="";
			document.getElementById('txt_stax1').value="";
			document.getElementById('txt_disc1').value="";
			document.getElementById('txt_supr1').value="";
			document.getElementById('txt_atax_amt1').value="";
			//document.getElementById('txt_grand_tot_amt').value="";
			//document.getElementById('txt_adj_amt').value="";
			//document.getElementById('txt_pay').value="";
			document.getElementById('txt_tot_qty1').value="";
			grant_amt_cal();
}*/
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
document.getElementById('txt_ex1').value="";
document.getElementById('txt_stax1').value="";
document.getElementById('txt_disc1').value="";
document.getElementById('txt_supr1').value="";
document.getElementById('txt_pay').value="";
document.getElementById('txt_tot_qty1').value="";
document.getElementById('txt_atax_amt1').value="";
document.getElementById('stck_chckr').value=0;
document.getElementById('save').value='Save';
document.getElementById('save').disabled=false;
//document.getElementById('btn_approve').disabled=false;

}
function showIETooltip(cboname)
{
	alert(cboname);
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
</script>
  <script>
			  //total qty
			   function calculatedColumnRender(instance, td, row, col, prop, value) {
      //  Handsontable.NumericCell.renderer.apply(this, arguments);
     // cellProperties.readOnly = false;

        var pack_qty=0, qty=0,free_pack=0,replace_pack=0;;
        pack_qty = instance.getDataAtCell(row, 5);
        qty = instance.getDataAtCell(row, 6); 
		free_pack = instance.getDataAtCell(row, 7); 
		replace_pack = instance.getDataAtCell(row, 8); 
		 if(!free_pack) free_pack=0;
		 if(!replace_pack) replace_pack=0;
		if(!qty) qty=0;
		 tot_qty=0;
		tot_qty=pack_qty * qty;
		tot_qty=tot_qty+(pack_qty*free_pack);
		tot_qty=tot_qty+(pack_qty*replace_pack);
		//cellProperties.readOnly = false;
		//alert(cmb_tax)
		 td.innerHTML = tot_qty;
		  return td;
       //  find_tot_tax(row);
    }

//2nd fun
  function calculatedColumntaxRender(instance, td, row, col, prop, value, cellProperties) {
        Handsontable.NumericCell.renderer.apply(this, arguments);
        cellProperties.readOnly = true;

       var pack_qty=0, qty=0,free=0;
        pack_qty = instance.getDataAtCell(row, 5);
		free = instance.getDataAtCell(row, 7); 
		if(!free) free=0;
		 qty = instance.getDataAtCell(row, 6); 
		 if(!qty) qty=0;
		var qtywithfree=(free*pack_qty)+(qty*pack_qty);
		var qtywithoutfree=qtywithfree-(free*pack_qty);
		
		
		var cmb_tax=document.getElementById("cmb_tax").value.trim();
		var excise= instance.getDataAtCell(row, 12);
			if(!excise) excise=0;
			//var qtywithfree=instance.getDataAtCell(row, 9);
			//var qtywithoutfree=qtywithfree-(free*pack_qty);
			var mrp=supr=stax=tot_qty=crate=amount=0;
			mrp=instance.getDataAtCell(row, 10);
			if(!mrp)mrp=0;
			 supr=instance.getDataAtCell(row, 11);
			 if(!supr)supr=0;
			 stax=instance.getDataAtCell(row, 13);
			 if(!stax) stax=0;
			 var disc=instance.getDataAtCell(row, 15);
			if(!disc) disc=0;
			
			 
			if(cmb_tax=="MRP")
			{
			  var taxval=document.getElementById("taxvalMrp").value;
			   if((excise!=0 || excise!="") && (disc=="" || disc==0))
				{
				newsupr=parseFloat(supr)+parseFloat(excise); 
				}
				else if((excise==0 || excise=="") &&  (disc!="" || disc!=0))
				{
				newsupr=parseFloat(supr)-parseFloat(disc); 
				}
				else if((excise!=0  || excise!="") &&  (disc!=""  || disc!=0))
				{
				newsupr=parseFloat(supr)-parseFloat(excise)*parseFloat(disc)+parseFloat(excise); 
				}
				else 
				{
				newsupr=parseFloat(supr);
				}
				if(disc)
				{
				newmrp=(mrp-disc/100);
				}
				else
				{
				newmrp=mrp;
				}
				if(free==0 || free=="")
				{ 
				tot_qty=mrp*(stax/100);
				tot_qty=tot_qty/taxval;
				}
				else
				{
				
				var taxval=document.getElementById("taxvalMrp").value;
				
				tot_qty=newmrp*(stax/100);
				
				tot_qty=tot_qty/taxval;
				newsuprval=parseFloat(tot_qty)*parseInt(qtywithfree)+(parseFloat(supr)*parseInt(qtywithoutfree));
				newsupr=parseFloat(newsuprval)/parseInt(qtywithfree); 
				//alert(qtywithfree)
				//tot_qty=(tot_qty*qtywithfree)+supr;
				
				//tot_qty=tot_qty/qtywithoutfree;
				}
			}
			else if(cmb_tax=="SR")
			{
				if((excise!=0 || excise!="") && (disc==0 || disc==""))
				{
				newsupr=parseFloat(supr)+parseFloat(excise); 
				}
				else if((excise==0 || excise=="") &&  (disc!=0 || disc!=""))
				{
				newsupr=parseFloat(supr)-parseFloat(disc); 
				}
				else if((excise!=0 || excise!="") &&  (disc!=0 || disc!=""))
				{
				newsupr=parseFloat(supr)-parseFloat(excise)*parseFloat(disc)+parseFloat(excise); 
				}
				else 
				{
				newsupr=parseFloat(supr);
				}
				if(disc)
				{
				newsr=(supr-disc/100);
				}
				else
				{
				newsr=supr;
				}
				if(free==0 || free=="")
				{
					var taxval=document.getElementById("taxvalSr").value;
					tot_qty=supr*(stax/100);
					tot_qty=tot_qty/taxval;
					
				}
				else
				{
				var taxval=document.getElementById("taxvalSr").value;
				/*tot_qty=supr*(stax/100);
				tot_qty=tot_qty/taxval;
				tot_qty=tot_qty*qtywithoutfree;
				tot_qty=tot_qty/qtywithfree;*/
				tot_qty=newsr*(stax/100);
				tot_qty=tot_qty/taxval; 
				//tot_qty=tot_qty*qtywithoutfree;
				//tot_qty=tot_qty/qtywithfree;
				//newsuprval=parseFloat(tot_qty)*parseInt(qtywithoutfree); 
				//newsupr=parseFloat(newsuprval)/parseInt(qtywithfree); 
				if(tot_qty)
				newsuprval=parseFloat(supr)*parseFloat(tot_qty)*parseInt(qtywithoutfree);
				else
				newsuprval=parseFloat(supr)*parseInt(qtywithoutfree);
				newsupr=parseFloat(newsuprval)/parseInt(qtywithfree); 
				
				
				}
				
			}
			// cellProperties.readOnly = false;
			
		//alert(cmb_tax)
		//if(tot_qty)tot_qty=round(tot_qty,2);
		 td.innerHTML = tot_qty.toFixed(4);
		 
		 
		 
		 value=tot_qty.toFixed(4);
		 Taxresultarray[row]=value;
		 
		var TaxsumArray=0;
		for( var k = 0; k < Taxresultarray.length; k++ ){
		
				TaxsumArray+=parseFloat(Taxresultarray[k]);
				/*// alert(sumArray);
				//document.getElementById('hidden_grand_tot_amt').value=sumArray.toFixed(2);*/
				document.getElementById('txt_tot_taxvalue').value=TaxsumArray.toFixed(2);
				}
				 return td;
		 
       //  find_tot_tax(row);
    }
		  
	//2nd fun
  function calculatedColumncrate(instance, td, row, col, prop, value, cellProperties) {
      
		// var escaped = Handsontable.helper.stringify(value);
		Handsontable.NumericCell.renderer.apply(this, arguments);
		//alert(cellProperties.cellClass);
		 //td.innerHTML = '<div class="editableCellInnerDiv">' + td.innerHTML + '</div>'
		
       // cellProperties.readOnly = true;
		var ischecked= instance.getDataAtCell(row, 20);
         
 
        var pack_qty=0, qty=0,free=0;
        pack_qty = instance.getDataAtCell(row, 5);
		free = instance.getDataAtCell(row, 7); 
		if(!free) free=0;
		 qty = instance.getDataAtCell(row, 6); 
		 if(!qty) qty=0;
		var qtywithfree=(free*pack_qty)+(qty*pack_qty);
		var qtywithoutfree=qtywithfree-(free*pack_qty);
		
		
		var cmb_tax=document.getElementById("cmb_tax").value.trim();
		var excise= instance.getDataAtCell(row, 12);
			if(!excise) excise=0;
			//var qtywithfree=instance.getDataAtCell(row, 9);
			//var qtywithoutfree=qtywithfree-(free*pack_qty);
			var mrp=supr=stax=tot_qty=crate=amount=0;
			mrp=instance.getDataAtCell(row, 10);
			if(!mrp)mrp=0;
			 supr=instance.getDataAtCell(row, 11);
			 if(!supr)supr=0;
			 stax=instance.getDataAtCell(row, 13);
			 if(!stax) stax=0;
			 var disc=instance.getDataAtCell(row, 15);
			if(!disc) disc=0;
			
			 
			if(cmb_tax=="MRP")
			{
			  var taxval=document.getElementById("taxvalMrp").value;
			   if((excise!=0 || excise!="") && (disc=="" || disc==0))
				{
				newsupr=parseFloat(supr)+parseFloat(excise); 
				}
				else if((excise==0 || excise=="") &&  (disc!="" || disc!=0))
				{
				newsupr=parseFloat(supr)-parseFloat(disc); 
				}
				else if((excise!=0  || excise!="") &&  (disc!=""  || disc!=0))
				{
				newsupr=parseFloat(supr)-parseFloat(excise)*parseFloat(disc)+parseFloat(excise); 
				}
				else 
				{
				newsupr=parseFloat(supr);
				}
				if(disc)
				{
				newmrp=(mrp-disc/100);
				}
				else
				{
				newmrp=mrp;
				}
				if(free==0 || free=="")
				{ 
				tot_qty=mrp*(stax/100);
				tot_qty=tot_qty/taxval;
				}
				else
				{
				
				var taxval=document.getElementById("taxvalMrp").value;
				
				tot_qty=newmrp*(stax/100);
				
				tot_qty=tot_qty/taxval;
				newsuprval=parseFloat(tot_qty)*parseInt(qtywithfree)+(parseFloat(supr)*parseInt(qtywithoutfree));
				newsupr=parseFloat(newsuprval)/parseInt(qtywithfree); 
				//alert(qtywithfree)
				//tot_qty=(tot_qty*qtywithfree)+supr;
				
				//tot_qty=tot_qty/qtywithoutfree;
				}
			}
			else if(cmb_tax=="SR")
			{
				if((excise!=0 || excise!="") && (disc==0 || disc==""))
				{
				newsupr=parseFloat(supr)+parseFloat(excise); 
				}
				else if((excise==0 || excise=="") &&  (disc!=0 || disc!=""))
				{
				newsupr=parseFloat(supr)-parseFloat(disc); 
				}
				else if((excise!=0 || excise!="") &&  (disc!=0 || disc!=""))
				{
				newsupr=parseFloat(supr)-parseFloat(excise)*parseFloat(disc)+parseFloat(excise); 
				}
				else 
				{
				newsupr=parseFloat(supr);
				}
				if(disc)
				{
				newsr=(supr-disc/100);
				}
				else
				{
				newsr=supr;
				}
				if(free==0 || free=="")
				{
					var taxval=document.getElementById("taxvalSr").value;
					tot_qty=supr*(stax/100);
					tot_qty=tot_qty/taxval;
					
				}
				else
				{
				var taxval=document.getElementById("taxvalSr").value;
				/*tot_qty=supr*(stax/100);
				tot_qty=tot_qty/taxval;
				tot_qty=tot_qty*qtywithoutfree;
				tot_qty=tot_qty/qtywithfree;*/
				tot_qty=newsr*(stax/100);
				tot_qty=tot_qty/taxval; 
				//tot_qty=tot_qty*qtywithoutfree;
				//tot_qty=tot_qty/qtywithfree;
				//newsuprval=parseFloat(tot_qty)*parseInt(qtywithoutfree); 
				//newsupr=parseFloat(newsuprval)/parseInt(qtywithfree); 
				if(tot_qty)
				newsuprval=parseFloat(supr)*parseFloat(tot_qty)*parseInt(qtywithoutfree);
				else
				newsuprval=parseFloat(supr)*parseInt(qtywithoutfree);
				newsupr=parseFloat(newsuprval)/parseInt(qtywithfree); 
				
				
				}
				
			}
			ax=tot_qty.toFixed(4);
			if(!ax)
			ax=0;
			if(free==0)
			crate=parseFloat(newsupr)+parseFloat(ax);
			else
			crate=parseFloat(newsupr);
			
			//var ax=instance.getDataAtCell(row, 14);
			//if(!ax)ax=0;
			//alert(ax)
			//var newsup=document.getElementById("txt_newsupr"+id).value;
			//crate=newsupr+tot_qty;
			
			//document.getElementById("txt_c_rate"+id).value=crate.toFixed(2);
		//alert(cmb_tax) 
		//cellProperties.readOnly = false;
		
		
		
		//if(ischecked=='yes')
		//{
		//var cell = hot.getCell(row,col);
       // $(cell).addClass('yellow');
		
		
		
		// td.event.preventDefault();
		// $(td).addClass(cellProperties.cellClass)
		// Handsontable.TextCell.editor.apply(this, arguments);
		 // Handsontable.NumericCell.editor.apply(this, arguments);
		
		//  
		// renderer = hasChanged;
		//Handsontable.Dom.empty(td);
		// $(td).addClass('changeInput');
		//cellProperties.editor='numeric';
		//td.innerHTML = '<div class="">' + td.innerHTML + '</div>';
		//return td;
		//hot.updateSettings();// close();
		//td.innerHTML =12;
		//}
		//else 
		//{
		//alert(ischecked);
		//cellProperties.renderer = noChange;
		// 
		//cellProperties.editor='renderer';
		// 
		 //cellProperties.editor.close();
		// }
		// return td;
       //  find_tot_tax(row);
	   
	   td.innerHTML = crate.toFixed(4);
    }
	  function calculatedColumnamount(instance, td, row, col, prop, value, cellProperties) {
        Handsontable.NumericCell.renderer.apply(this, arguments);
		//alert(value+"===="+cellProperties);
		//var grandtot=0;
      //  cellProperties.readOnly = true;
	
	 // var result = [];
	
		c_rate=qty=amt=free=pack_qty=0;
		 pack_qty = instance.getDataAtCell(row, 5);
		free = instance.getDataAtCell(row, 7); 
		if(!free) free=0;
		//var qtywithfree=instance.getDataAtCell(row, 9); 
		 qty = instance.getDataAtCell(row, 6); 
		 if(!qty) qty=0;
		var totqty4amount=(qty*pack_qty);
		if(!totqty4amount)totqty4amount=0;
		//var colnhdntot=instance.setDataAtCell(row, 19, 10);
		////crate
		//  var free_pack=0,replace_pack=0;
     //   pack_qty = instance.getDataAtCell(row, 5);
		//free = instance.getDataAtCell(row, 7); 
		//if(!free) free=0;
		//var qtywithfree=instance.getDataAtCell(row, 9); 
		// qty = instance.getDataAtCell(row, 6); 
		// if(!qty) qty=0;
		var qtywithfree=(free*pack_qty)+(qty*pack_qty);
		
		var qtywithoutfree=qtywithfree-(free*pack_qty);
		
		
		var cmb_tax=document.getElementById("cmb_tax").value.trim();
		var excise= instance.getDataAtCell(row, 12);
			if(!excise) excise=0;
			
			mrp=instance.getDataAtCell(row, 10);
			if(!mrp)mrp=0;
			 supr=instance.getDataAtCell(row, 11);
			 if(!supr)supr=0;
			 stax=instance.getDataAtCell(row, 13);
			 if(!stax) stax=0;
			 var disc=instance.getDataAtCell(row, 15);
			if(!disc) disc=0;
			
			 
			if(cmb_tax=="MRP")
			{
			  var taxval=document.getElementById("taxvalMrp").value;
			   if(excise!=0 && disc=="")
				{
				newsupr=parseFloat(supr)+parseFloat(excise); 
				}
				else if(excise==0 &&  disc!="")
				{
				newsupr=parseFloat(supr)-parseFloat(disc); 
				}
				else if(excise!=0 &&  disc!="")
				{
				newsupr=parseFloat(supr)-parseFloat(excise)*parseFloat(disc)+parseFloat(excise); 
				}
				else 
				{
				newsupr=parseFloat(supr);
				}
				if(free==0)
				{ 
				tot_qty=mrp*(stax/100);
				tot_qty=tot_qty/taxval;
				}
				else
				{
				var taxval=document.getElementById("taxvalMrp").value;
				tot_qty=mrp*(stax/100);
				tot_qty=tot_qty/taxval;
				tot_qty=tot_qty*qtywithfree+supr;
				tot_qty=tot_qty/qtywithoutfree;
				}
			}
			else if(cmb_tax=="SR")
			{
				if(excise!=0 && disc==0)
				{
				newsupr=parseFloat(supr)+parseFloat(excise); 
				}
				else if(excise==0 &&  disc!=0)
				{
				newsupr=parseFloat(supr)-parseFloat(disc); 
				}
				else if(excise!=0 &&  disc!=0)
				{
				newsupr=parseFloat(supr)-parseFloat(excise)*parseFloat(disc)+parseFloat(excise); 
				}
				else 
				{
				newsupr=parseFloat(supr);
				}
				if(free==0)
				{
					var taxval=document.getElementById("taxvalSr").value;
					tot_qty=supr*(stax/100);
					tot_qty=tot_qty/taxval;
					
				}
				else
				{
				var taxval=document.getElementById("taxvalSr").value;
				tot_qty=supr*(stax/100);
				tot_qty=tot_qty/taxval;
				tot_qty=tot_qty*qtywithoutfree;
				tot_qty=tot_qty/qtywithfree;
				}
				
			}
			
			//var ax=instance.getDataAtCell(row, 14);
			//if(!ax)ax=0;
			//alert(ax)
			//var newsup=document.getElementById("txt_newsupr"+id).value;
			c_rate=newsupr+tot_qty;
		/////////////
		
		
		
		//c_rate=3.24;
		if(!c_rate) c_rate=0;
		
		amt=totqty4amount*c_rate;
	 
		//alert("tot===="+grandtot);
		//grandtot=grandtot+amt;
		
		// td.className = '';
		//  td.readOnly = false;
		//cellProperties.visible = false;
		// cellProperties.type = 'numeric';
		// cellProperties.readOnly = false;
		// cellProperties.disabled = false;
		//Handsontable.NumericCell.editor.apply(this, arguments);
		 Handsontable.NumericCell.renderer.apply(this, arguments);
		 td.innerHTML = amt.toFixed(2);
		//if(amt>0)
		//{
		 value=amt.toFixed(2);
		 resultarray[row]=value;
		 
		var sumArray=0;
		for( var m = 0; m < resultarray.length; m++ ){
		
				sumArray+=parseFloat(resultarray[m]);
				// alert(sumArray);
				//document.getElementById('hidden_grand_tot_amt').value=sumArray.toFixed(2);
				document.getElementById('txt_grand_tot_amt').value=sumArray.toFixed(2);
				var adjamnt=document.getElementById('txt_adj_amt').value;
				if(adjamnt)
				{
				//document.getElementById('txt_adj_amt').value="";
				document.getElementById('txt_pay').value=sumArray.toFixed(2)-parseFloat(adjamnt).toFixed(2);
				}
				else
				{
				 document.getElementById('txt_adj_amt').value="";
				 document.getElementById('txt_pay').value="";
				}
				//document.getElementById('hidden_grand_tot_amt').value=450;
				//total += someArray[i]
				}
		 
		  return td;
		// alert(resultarray[1]);
		 
		// result.push(value);
		// }
		//  var sum = result[row].reduce(add, 0);

		//alert("res==="+result);
		 
		 
		//var toAmnt=instance.getDataAtCell(row, 18);
		// alert(toAmnt);
		  // var toAmnt=instance.getDataAtCell(row, 17);
		//alert("==="+toAmnt);
		 //instance.setDataAtCell(row, 19, amt);
		 
		//if(grandtot) document.getElementById("hidden_grand_tot_amt").value=grandtot.toFixed(2);
		/*if(document.getElementById("hidden_grand_tot_amt").value>0 && grandtot>0)
		{
		 document.getElementById("hidden_grand_tot_amt").value+=grandtot.toFixed(2);
		}
		else if(grandtot>0)
		{
		document.getElementById("hidden_grand_tot_amt").value=grandtot.toFixed(2);
		}*/
		 // cellProperties.editor=true;
} 
////////////////////////
function myAutocompleteRenderer(instance, td, row, col, prop, value, cellProperties) {
    Handsontable.AutocompleteCell.renderer.apply(this, arguments);
   // td.style.fontStyle = 'italic';
   // td.title = 'Type to show the list of options';
}

function rfun(instance, td, row, col, prop, value, cellProperties) {
    Handsontable.TextCell.renderer.apply(this, arguments);
    $(td).addClass(cellProperties.cellClass)
    td.innerHTML = '<div class="editableCellInnerDiv">' + td.innerHTML + '</div>';
    return td;
}

function rfun2(instance, td, row, col, prop, value, cellProperties) {
    Handsontable.TextCell.renderer.apply(this, arguments);
    $(td).addClass(cellProperties.cellClass)
    td.innerHTML = '<div class="editableUpdatedCellInnerDiv">' + td.innerHTML + '</div>';
    return td;
}



function isEmptyRow(instance, row) {
			
			var rowData = instance.getData()[row];
			
			for (var i = 0, ilen = rowData.length; i < ilen; i++) {
			if (rowData[i] !== null) {
			return false;
			}
			}
			
			return true;
			}
			function defaultValueRenderer(instance, td, row, col, prop, value, cellProperties) {
			var args = arguments;
			
			if (args[5] === null && isEmptyRow(instance, row)) {
			args[5] = tpl[col];
			td.style.color = '#999';
			}
			else {
			td.style.color = '';
			}
			Handsontable.renderers.TextRenderer.apply(this, args);
			}
	
	 $(document).on('click', '.close', function(){
        $(this).parent().hide(400);
    });
	  
	
	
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
	.close {
    float: right;
    color: #f00;
    cursor:pointer;
	
	
	font-size:20px;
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
		$flagfunc=1;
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
			<td colspan="6" align="center"><b>PURCHASE INVOICE </b></td>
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
                    <td ><input type="text" name="supplier" id="supplier" class="txtbox"  maxlength="20" onClick="return invoicecheck();" onBlur="loadOrder_product(this,'Load_Supplier');">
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
                    <td ><select name="cmb_tax" id="cmb_tax"  onChange="tax_Change(this.value);">
                      <?php ?>
                      <option value="MRP">MRP</option>
					    <option value="SR">SR</option>
                      </select>
                    </td>
			        <td align="left"> Desp By. </td>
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
		</td>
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
                <td width="444" align="left">Remarks</td>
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
                <td rowspan="3" align="left"><textarea  cols="50" rows="7" id="txt_remarks" name="txt_remarks" ></textarea></td>
                <td width="96" align="left">Total Amount </td>
                <td width="3" >:</td>
				<script type="text/javascript">
				/*alert("test"+resultarray.length);
				var sumArray=0;
				for( var i = 0; i < =resultarray.length; i++ ){
				sumArray+=resultarray[i];
				//document.getElementById('hidden_grand_tot_amt').value=sumArray;
				document.getElementById('hidden_grand_tot_amt').value=450;
				//total += someArray[i]
				}*/
				</script>
                <td width="145"  ><input name="txt_grand_tot_amt" id="txt_grand_tot_amt" type="text" readonly="true">
				<input name="hidden_grand_tot_amt" id="hidden_grand_tot_amt" type="hidden"><input name="last_grand_tot_amt" id="last_grand_tot_amt" type="hidden"></td> 
				
              </tr>
              <tr>
                <td width="96" align="left">Adjusted Amount </td>
                <td width="3" >:</td>
                <td width="145" ><input name="txt_adj_amt" id="txt_adj_amt" onChange="return stringchknum(this),find_pay_amt();" type="text"></td>
              </tr>
              <tr>
                <td width="96"  align="left">Payable Amount </td>
                <td width="3"  >:</td>
                <td width="145" ><input name="txt_pay" id="txt_pay" type="text" readonly="false"  ></td>
              </tr>
			    <tr>
                <td colspan="4" align="center">
				
              </tr>
			  <tr>
                <td colspan="1" align="right">Stock Checked By <span class="mandatory">*</span> :</td>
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
		<tr >
			<td width="17%" >&nbsp;</td>
			<td width="1%"><input type="hidden" id="pak_index" name="pak_index"><input type="hidden" id="hdninvoice" name="hdninvoice"></td>
			<td width="36%" align="right"><!--<input  type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);" <?php //if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>-->
															 <input name="btn_approve" id="btn_approve" class="button1m" type="submit" style="display:none;" value="Approve"></td>
															 <input type="Button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style=" display : none "></td>
			<td width="40%" align="left"><input type="submit" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return clearall();"/></td></td>
			<td width="5%">&nbsp;</td>
			<td width="1%"></td>
			
		</tr>
		</table>
	</form>
	 <div id="order_qty_box" style="display:none; 
					padding: 8px 15px 5px ;
					border: 2px #dadada solid;
					background-color:#FFFFFF;
					overflow: hidden;
					height:70px;  
					width: 50%;'" ><span id='close' class="close" title="close">X</span> </div>
					<!--<div id="prev_det_box" style="display:none; 
					padding: 8px 20px 5px 10px;
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					width: 400px;'"  align="center"> 
					
					</div>-->
<div class="wrapper">

  <div class="wrapper-row">
    

    <div id="container">
      <div class="columnLayout">

        <div class="rowLayout">
         <fieldset   class="fieldsetnew1">
		    <div class="descLayout">
		    <div class="pad" data-jsfiddle="example1">
			
          
		  
		  
		  
		   <legend >Product Details</legend>
             
			 
			  <p>
               <!-- <button name="load" id="load" disabled>Load</button>-->
                <button name="save" id="save"  onClick="return fullvalid(this.id);" >Save</button>
				 <button name="update" id="update" onClick="return fullvalid(this.id);" disabled >Update</button>
				  <button name="approve" id="approve" onClick="return fullvalid(this.id);" disabled >Approve</button>
                <label><input type="checkbox" name="autosave" id="autosave" checked="checked" autocomplete="off"> Autosave</label>
              </p>
			  
			  
             
              <pre id="example1console" class="console"></pre>
              <div id="example1"></div>
            </div>
           </div>

          <div class="codeLayout">
            <div class="pad">
              
				<div align="center"><font class="txtnewhead">Total Tax</font><input type="text" name="txt_tot_taxvalue" id="txt_tot_taxvalue" class="bigsmall" readonly="readonly"></div>

              <script data-jsfiddle="example1">
			
                 var
              $container = $("#example1"),
              $console = $("#exampleConsole"),
			
              $parent = $container.parent(),
              autosaveNotification,
              hot;
			
            hot = new Handsontable($container[0], {
                  startRows: 1,
                  startCols: 20,
                  rowHeaders: true,
				  hiddenColumns: {
      columns: [19],
     // indicators: true
    },
				 // colWidths: ["","",0.1],
				  manualColumnResize: true,
              manualRowResize: false,
			
                  colHeaders: ['Product', 'Type', 'Mfgr','Batch','Expiry','Pack','Quantity','Free','Replace','Total','MRP','Supplier Rate','Ex','Service Tax','Tax Amount','Discount','CRate','Selling Rate','Amount','id',''],
				columns: [
				
                { 
				
				
				
				//type: 'autocomplete',
				type: 'autocomplete',
				
				//editor: 'select',
				/*type: {
                renderer: myAutocompleteRenderer,
                editor: Handsontable.AutocompleteEditor
            },*/
		 		source: function (query, process) {
				//alert(process)
		
				 $.ajax({
		
		  url: 'supauto.php?order_index=' + $('#order_index').val(),
		// url: 'json/autocomplete.json',
		   minLength: 1,
            dataType: 'json',
            data: {
              query: query,
            },
			
            success: function (response) {
			//alert(response.data);
			var pdctArray=new Array();
			var pdctidArray=new Array();
			 var selection = hot.getSelected();
			// alert(selection);
			  var rws=selection[0];
			  for (var i = 0; i<response.data.length; i++) {
			// alert(response.data[i])
			  // alert(i);
			 pdctArray[i]=response.data[i];
			// pdctArray[i]=response.data[i][1];//pdct desc
			// pdctidArray[i]=response.data[i][0];
			// id:response.data[i][0];
			 //alert(pdctidArray);
			// console.log(response.data[i][0]);
			///alert(process(pdctArray));
			 process(pdctArray);
			 //response.data[i][0].select
			 // var val = hot.getValue();
			 //alert(val);
			// hot.setDataAtCell(rws, 19, response.data[i][0]);
			 // hot.handsontable('setDataAtCell', rws, 19, pdctidArray[0]);
			 //hot.setDataAtCell(rws, 19, pdctidArray);
			// hot.setData.push([rws, 19, pdctidArray]);
			 }
			
			// alert(rws);
			// 
			// alert(selection);
		   //  var rowcount=Erowcount-2;
			//alert(response.data[1]);
			// alert(response.data[1]);
			 //var reslt = JSON.parse(res.response);
			/*for (var i = 0; i<response.data.length; i++) {
			var pid=response.data[i][0];
			if(pid)
				{
				
				//hot.setDataAtCell(rws, 19, pid);
				
				}*/
			
			//}
			/* 
			 // alert(response.data[i][1]);
			   
				/*
			 }/**/
			// var pid=response.data[0];
			 //alert(pid);
			//  var pdesc=response.data[0];
			//JSONObject object =  new JSONObject(response);
			//alert(response);
			
			//var pdctstr=response.value;
			//
			//alert(pdctstr);
			//if(datastr) String arrypStr=datastr.split('*');
			
			//alert(datastr);
			
            // console.log("pdctstr",pdctstr);
			//console.log("response",response.data[0]);
			//console.log("response",response.data);
			
			
			//alert(result)
			// hot.setDataAtCell(0, 0, pdctstr);
			// alert("v=="+response);
			// console.log("id", response.id);
			//   var datastr = response.data;  
			//  var val = datastr['id']; 
			   
			// alert(id);
			// var datastr=JSON.parse(response.data);
			// alert(datastr.split('*'));
			// alert(datastr[0]);
           // JSON.parse takes string as a argument
          
			
			//alert(response.data)

            }
			
			///////////
			
			
          });//ajax end
		  
		
		  ////////////
		 } 
       // ,strict: true
		//
		  },{data: 'product',type: 'text'},{data: 'type'},
				{data: 'mfr',type: 'text'},
				{type: 'date', dateFormat: 'MM-YY'},
                {data: 'packcol',type: 'numeric',  format: '0'},//pack
                {data: 'qtycol',type: 'numeric',  format: '0'},//qty
				{data: 'frcol',type: 'numeric',  format: '0'},//free
				{data: 'repcol',type: 'numeric',  format: '0'},//repalce
                {data: 'totcol',type:{ renderer: calculatedColumnRender },  format: '0'},//, editor: 'numeric'total
                {data: 'mrpcol',type: 'numeric',  format: '0.00'},
				{data: 'srcol',type: 'numeric',  format: '0.00'},
				{data: 'excol',type: 'numeric',  format: '0.00'},
                {data: 'stcol',type: 'numeric',  format: '0.00'},
				 {data: 'tmcol',type:{ renderer: calculatedColumntaxRender }, format: '0.0'},
				 {data: 'discol',type: 'numeric',  format: '0.00'},
				{data: 'ratecol',type:{ renderer: calculatedColumncrate },  format: '0.00'},
				{data: 'selRatelcol',type: 'numeric',  format: '0.00'},
				{data: 'amountcol',type:{ renderer: calculatedColumnamount },  format: '0.00'},
				{data: 'id',type: 'numeric'},{
        data: "ifchk",
        type: "checkbox",
        checkedTemplate: 'yes',
        uncheckedTemplate: 'no'
      }
				
				 ], 
				 
				/*cells: function (row, col, prop) {
				var cellProperties = {};
				if(col=="ifchk")
				{
				//alert(col)
					if (row === 0 && col === 4) {
					
					cellProperties.readOnly = true;
					}
				}
				//return cellProperties;
				},*/
				 
				 
				 
				/*cells: function (r, c, prop) {
				
                //Here we can change every single cell's properties.
                var cellProperties = {}   
				if(r==0) 
				{ 
				 alert(c);
				}            
                cellProperties = {
				
                 //   readOnly: _viewModel.readOnly,                    
                    /* type: {
                      renderer: typeof (changesObj['row' + r]) != 'undefined' && typeof (changesObj['row' + r]['col' + prop]) != 'undefined' ?
                        rfun2 : rfun,}*/

               //}                
              //  return cellProperties
            //},
                  minSpareRows: 1,
                  contextMenu: true,
				
				 

				  
                  afterChange: function (change, source) {
				//  alert(source);
				   var data;
				    
                    if (!autosave.checked) {
                      return;
                    }
					if(change) { data = change[0]; 
					if(data[1]=="ifchk")
					{
					//alert(data[3]);
					if(data[3]=='yes')
					{
					//alert("checked ");
					
					
					
					
					}
					//hot.setDataAtCell(data[0], 4, 'yes');
					else
					 alert("Not checked");
					 
					}
					/*if(data[1]==0)
					{
						if(data[3]=="")
						{
						alert("Please Select Product");
						return false;
						}
					
					}
					else if(data[1]=='mfr')
					{
						if(data[3]=="")
						{
						alert("Please Enter Batch No of Product");
						return false;
						}
					
					}*/
					
					
					
					 if(data[1]=='srcol'  || data[1]=='stcol' || data[1]=='discol')
					 {
						var row=data[0];
						var sum=0;
						var c_rate=qty=amt=free=pack_qty=0;
						pack_qty = hot.getDataAtCell(row, 5);
						free = hot.getDataAtCell(row, 7); 
						if(!free) free=0;
						//var qtywithfree=instance.getDataAtCell(row, 9); 
						qty = hot.getDataAtCell(row, 6); 
						if(!qty) qty=0;
						var totqty4amount=(qty*pack_qty);
						if(!totqty4amount)totqty4amount=0;
						
						var qtywithfree=(free*pack_qty)+(qty*pack_qty);
						
						var qtywithoutfree=qtywithfree-(free*pack_qty);
						
						
						var cmb_tax=document.getElementById("cmb_tax").value.trim();
						var excise= hot.getDataAtCell(row, 12);
						if(!excise) excise=0;
						
						mrp=hot.getDataAtCell(row, 10);
						if(!mrp)mrp=0;
						supr=hot.getDataAtCell(row, 11);
						if(!supr)supr=0;
						stax=hot.getDataAtCell(row, 13);
						if(!stax) stax=0;
						var disc=hot.getDataAtCell(row, 15);
						if(!disc) disc=0;
						
						
						if(cmb_tax=="MRP")
						{
						var taxval=document.getElementById("taxvalMrp").value;
						if(excise!=0 && disc=="")
						{
						newsupr=parseFloat(supr)+parseFloat(excise); 
						}
						else if(excise==0 &&  disc!="")
						{
						newsupr=parseFloat(supr)-parseFloat(disc); 
						}
						else if(excise!=0 &&  disc!="")
						{
						newsupr=parseFloat(supr)-parseFloat(excise)*parseFloat(disc)+parseFloat(excise); 
						}
						else 
						{
						newsupr=parseFloat(supr);
						}
						if(free==0)
						{ 
						tot_qty=mrp*(stax/100);
						tot_qty=tot_qty/taxval;
						}
						else
						{
						var taxval=document.getElementById("taxvalMrp").value;
						tot_qty=mrp*(stax/100);
						tot_qty=tot_qty/taxval;
						tot_qty=tot_qty*qtywithfree+supr;
						tot_qty=tot_qty/qtywithoutfree;
						}
						}
						else if(cmb_tax=="SR")
						{
						if(excise!=0 && disc==0)
						{
						newsupr=parseFloat(supr)+parseFloat(excise); 
						}
						else if(excise==0 &&  disc!=0)
						{
						newsupr=parseFloat(supr)-parseFloat(disc); 
						}
						else if(excise!=0 &&  disc!=0)
						{
						newsupr=parseFloat(supr)-parseFloat(excise)*parseFloat(disc)+parseFloat(excise); 
						}
						else 
						{
						newsupr=parseFloat(supr);
						}
						if(free==0)
						{
						var taxval=document.getElementById("taxvalSr").value;
						tot_qty=supr*(stax/100);
						tot_qty=tot_qty/taxval;
						
						}
						else
						{
						var taxval=document.getElementById("taxvalSr").value;
						tot_qty=supr*(stax/100);
						tot_qty=tot_qty/taxval;
						tot_qty=tot_qty*qtywithoutfree;
						tot_qty=tot_qty/qtywithfree;
						}
						
						}
						
						
						c_rate=newsupr+tot_qty;
						/////////////
						
						
						
						//c_rate=3.24;
						if(!c_rate) c_rate=0;
						
						amt=totqty4amount*c_rate;
		                sum = parseFloat(amt);
						
						
						
		
			    }//document.getElementById("txt_grand_tot_amt").value=sum.toFixed(2);
				
				if(data[1]==0)//prdct column
				{
				var prdtStr=data[3];
				if(prdtStr) var ArrayPrdctStr=prdtStr.split('*');
				var prdctindex=ArrayPrdctStr[0];
				   $.ajax({
                  url: 'gettypemfr.php',
                  dataType: 'json',
                  type: 'POST',
                  data: {changes: prdctindex}, // data[3]contains changed cells' data
                  success: function (res) {
				   var reslt=res;
				   var resArray=reslt.split(',');
				   var txt_type=resArray[0];
				   var txt_mfg=resArray[1];
				 //  alert(txt_mfg)
				var row = data[0];
				//alert(row)
               var col = data[1];
				if(txt_type) hot.setDataAtCell(row, 1, txt_type);
				if(txt_mfg) hot.setDataAtCell(row, 2, txt_mfg);
				//$container.handsontable('setDataAtCell', row, parseInt(col) + 1, "test");
                 //   $console.text('Autosaved (' + change.length + ' cell' + (change.length > 1 ? 's' : '') + ')');
 					
					
					
                  //  autosaveNotification = setTimeout(function () {
                    //  $console.text('Changes will be autosaved');
					  
					  
					  
                   // }, 1000);
                  }
                });
				
          
				}
					/////batchid
				if(data[1]==0)//batchid
				{
				 var row=data[0]; 
				
				 var prdtStr=hot.getDataAtCell(row, 0); 
				// var batchid=hot.getDataAtCell(row, 3);
				  //alert(prdtStr);
				
				
				 var ArrayPrdctStr=prdtStr.split('*');
				 var prdctindex=ArrayPrdctStr[0];
				 var order_index= $('#order_index').val();
				 if(order_index)
				 { 
				   $.ajax({
                  url:'load_qty_detailsjson.php?order_index=' + $('#order_index').val(),
				 // url=url+"?funct="+prdctindex+"&index="+order_index,
                  dataType: 'json',
                  type: 'POST',
                  data: {changes: prdctindex}, // data[3]contains changed cells' data
                  success: function (res) {
				 var newDataArr=res.split('|@|');
				 if(newDataArr)
				   {
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						//alert(newDataArr[1]);
						document.getElementById("order_qty_box").style.display='block';
						
						 document.getElementById("order_qty_box").innerHTML="<span id='close' class=\"close\">X</span>"+newDataArr[1];
						
 						//document.getElementById("prev_det_box").innerHTML=newDataArr[2];
								
				   }
				 
                  }
                });
				
				 
				 }
				
				
				}
					////mrp
					
				/*if(data[1]=='mrpcol')//mrp || data[1]=='srcol' || data[1]=='excol' || data[1]=='stcol' ||  data[1]=='discol' || data[1]=='selRatelcol' 
				{
				 var row=data[0];
				// alert(data[1])
				var mrp=hot.getDataAtCell(row, 10);
				// if(mrp)
				 
				 var prdtStr=hot.getDataAtCell(row, 0);
				 var ArrayPrdctStr=prdtStr.split('*');
				 var prdctindex=ArrayPrdctStr[0];
				// var order_index= $('#order_index').val();
				 if(mrp)
				 { 
				   $.ajax({
                  url:'load_prev_detailsjson.php',
				 // url=url+"?funct="+prdctindex+"&index="+order_index,
                  dataType: 'json',
                  type: 'POST',
                  data: {changes: prdctindex}, // data[3]contains changed cells' data
                  success: function (res) {
				 // alert(res);
				 var newDataArr=res.split('|@|');
				 if(newDataArr)
				   {
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						//alert(array_len);
						
						 document.getElementById("prev_det_box").innerHTML=newDataArr[1];
						

								
				   }
				 
                  }
                });
				
				 
				 }
				
				
				}*/
					///
				
					
				 }
                clearTimeout(autosaveNotification);
                $.ajax({
                  url: '../php/save.php',
                  dataType: 'json',
                  type: 'POST',
                  data: {changes: change}, // contains changed cells' data
                  success: function () {
				
                    $console.text('Autosaved (' + change.length + ' cell' + (change.length > 1 ? 's' : '') + ')');
 					
					
					
                    autosaveNotification = setTimeout(function () {
                      $console.text('Changes will be autosaved');
					  
					  
					  
                    }, 1000);
                  }
                });
              }
			  
			
			  
			  
            });

			

			 $parent.find('button[name=save]').click(function () {
			 
			//alert("nbnnnn"+hot.getData())//order_index=' + $('#order_index').val()+'&order_index='+ $('#order_index').val()
              $.ajax({
			 
               url: '../php/save.php?invoiceno=' + $('#txt_invoice_no').val(),
              //data: {data: hot.getData(),order_index:$("#order_index").val(),cmb_tax:$("#cmb_tax").val(),taxvalSr:$("#taxvalSr").val()}, // returns all cells' data
                 data: {data: hot.getData(),order_index:$("#order_index").val(),cmb_tax:$("#cmb_tax").val(),taxvalSr:$("#taxvalSr").val(),txt_invoice_index:$("#txt_invoice_index").val(),txt_inv_date:$("#txt_inv_date").val(),txt_lr:$("#txt_lr").val(),txt_despatch:$("#txt_despatch").val(),txt_grand_tot_amt:$("#txt_grand_tot_amt").val(),supplier:$("#supplier").val(),txt_rcvd_date:$("#txt_rcvd_date").val(),txt_adj_amt:$("#txt_adj_amt").val(),txt_remarks:$("#txt_remarks").val(),stck_chckr:$("#stck_chckr").val()}, // returns all cells' data

			    dataType: 'json',
                type: 'POST',
                success: function (res) {
				  alert(res);
				  if(res=='Purchase Invoice details saved successfully')
				   window.parent.location.href='gotest.php';
                  if (res.result === 'ok') {
                    $console.text('Data saved');
                  }
                  else {
				//  alert("test1");
				   //alert(res.result)
                 $console.text('Save error');
                  }
                },
                error: function () {
				//  alert("test");
				// alert(res.result)
                 $console.text('Save error');
                }
              });
            });
			
			////Update/////////////////
			 $parent.find('button[name=update]').click(function () {
			
			  var JSONObject= {"invoiceno":$('#txt_invoice_no').val()};
			  
		      var invoiceno = JSONObject['invoiceno'];  
			  
			   //var order_index= $('#order_index').val();
			  // var order_index = JSONObject['order_index'];  
			   //alert(order_index);
			//alert("nbnnnn"+hot.getData())//order_index=' + $('#order_index').val()+'&order_index='+ $('#order_index').val()
              $.ajax({
			 
               url: "../php/update.php?invoiceno=" + invoiceno,
              //data: {data: hot.getData(),order_index:$("#order_index").val(),cmb_tax:$("#cmb_tax").val(),taxvalSr:$("#taxvalSr").val()}, // returns all cells' data
               data: {data: hot.getData(),order_index:$("#order_index").val(),cmb_tax:$("#cmb_tax").val(),taxvalSr:$("#taxvalSr").val(),txt_invoice_index:$("#txt_invoice_index").val(),txt_inv_date:$("#txt_inv_date").val(),txt_lr:$("#txt_lr").val(),txt_despatch:$("#txt_despatch").val(),txt_grand_tot_amt:$("#txt_grand_tot_amt").val(),supplier:$("#supplier").val(),txt_rcvd_date:$("#txt_rcvd_date").val(),txt_adj_amt:$("#txt_adj_amt").val(),txt_remarks:$("#txt_remarks").val(),stck_chckr:$("#stck_chckr").val()}, // returns all cells' data

			    dataType: 'json',
                type: 'POST',
                success: function (res) {
				
				 alert(res);
				 if(res=='Purchase Invoice details Updated Successfully')
				   window.parent.location.href='gotest.php';
                  if (res.result === 'ok') {
                    $console.text('Data saved');
                  }
                  else {
				//  alert("test1");
				   //alert(res.result)
                 $console.text('Save error');
                  }
                },
                error: function () {
				//  alert("test");
				// alert(res.result)
                 $console.text('Save error');
                }
              });
            });
			////Update/////////////////
			 $parent.find('button[name=approve]').click(function () {
			
			  var JSONObject= {"invoiceno":$('#txt_invoice_no').val()};
			  
		      var invoiceno = JSONObject['invoiceno'];  
			  
			   //var order_index= $('#order_index').val();
			  // var order_index = JSONObject['order_index'];  
			   //alert(order_index);
			//alert("nbnnnn"+hot.getData())//order_index=' + $('#order_index').val()+'&order_index='+ $('#order_index').val()
              $.ajax({
			 
               url: "../php/approve.php?invoiceno=" + invoiceno,
              //data: {data: hot.getData(),order_index:$("#order_index").val(),cmb_tax:$("#cmb_tax").val(),taxvalSr:$("#taxvalSr").val()}, // returns all cells' data
               data: {data: hot.getData(),order_index:$("#order_index").val(),cmb_tax:$("#cmb_tax").val(),taxvalSr:$("#taxvalSr").val(),txt_invoice_index:$("#txt_invoice_index").val(),txt_inv_date:$("#txt_inv_date").val(),txt_lr:$("#txt_lr").val(),txt_despatch:$("#txt_despatch").val(),txt_grand_tot_amt:$("#txt_grand_tot_amt").val(),supplier:$("#supplier").val(),txt_rcvd_date:$("#txt_rcvd_date").val(),txt_adj_amt:$("#txt_adj_amt").val(),txt_remarks:$("#txt_remarks").val(),stck_chckr:$("#stck_chckr").val()}, // returns all cells' data

			    dataType: 'json',
                type: 'POST',
                success: function (res) {
				
				 alert(res);
				  if(res=='Purchase Invoice details Approved successfully')
				   window.parent.location.href='gotest.php';
				
                  if (res.result === 'ok') {
                    $console.text('Data saved');
                  }
                  else {
				//  alert("test1");
				   //alert(res.result)
                 $console.text('Save error');
                  }
                },
                error: function () {
				//  alert("test");
				// alert(res.result)
                 $console.text('Save error');
                }
              });
            });
			
 
           /*  Handsontable.Dom.addEvent(load, 'click', function() {
				
				var JSONObject= {"invoice_index":$('#txt_invoice_no').val()};
				
				var jsonData = JSONObject['invoice_index'];  
				//alert(jsonData)
				
                  ajax('json/load1.php', 'POST', 'invoice_index='+jsonData, function(res) {
				
				  var data = JSON.parse(res.response);
 
                   // hot.loadData(data.data);
                    //exampleConsole.innerText = 'Data loyrytyaded'data.cars.length;
                    for (var i = 0; i<data.cars.length; i++) {
					
					//var pindex=data.cars[i][0];
						//var j=1;
						//var pindex=res.cars[i][0];
						
						var prdctdescArray=data.cars[i][1];
						var datas=prdctdescArray.split('-');
						var prdctdesc=datas[0];
						var prdctindexOrdInde=datas[1];
						var prdOrdAray=prdctindexOrdInde.split('/'); 
						var PrdctInd=prdOrdAray[0];
						var ord_id=prdOrdAray[1];
						//alert(prdctdesc);
						var productDesInd=PrdctInd+"*"+prdctdesc;
						
						var prdcttyp=data.cars[i][2];
						var mfgr=data.cars[i][3];
						var batch=data.cars[i][4];
						var expry=data.cars[i][5];
						var pack=data.cars[i][6];
						var Qnty=data.cars[i][7];
						var free=data.cars[i][8];
						var rplc=data.cars[i][9];
						//alert(res.cars[i][19]);
						var tot=data.cars[i][18];
						var mrp=data.cars[i][10];
						var supate=data.cars[i][11];
						var ex=data.cars[i][12];
						var st=data.cars[i][13];
						var taxamnt=data.cars[i][14];
						var disc=data.cars[i][15];
						//var crte=data.cars[i][16];
						var sr=data.cars[i][17];
						
						//var taxamnt=100;
						hot.setDataAtCell(i, 0, productDesInd);
						hot.setDataAtCell(i, 1, prdcttyp);
						hot.setDataAtCell(i, 2, mfgr);
						hot.setDataAtCell(i, 3, batch);
						hot.setDataAtCell(i, 4, expry);
						hot.setDataAtCell(i, 5, pack);
						hot.setDataAtCell(i, 6, Qnty);
						hot.setDataAtCell(i, 7, free);
						hot.setDataAtCell(i, 8, rplc);
						hot.setDataAtCell(i, 10, mrp);
						hot.setDataAtCell(i, 11, supate);
						hot.setDataAtCell(i, 12, ex);
						hot.setDataAtCell(i, 13, st);
						//hot.setDataAtCell(i, 14, taxamnt)
						hot.setDataAtCell(i, 15, disc);
						//hot.setDataAtCell(i, 16, crte);
						hot.setDataAtCell(i, 17, sr);
						//hot.setDataAtCell(i, 18, 10);
						//hot.setDataAtCell(i, 18, 10);
						//hot.setDataAtCell(i, 9, tot);
						
						// $('#example').handsontable(
													// $('#example1').handsontable('setDataAtCell', 0, 0, 'new value'  
						//hot.alter('remove_row', 1);
						//var rowcount=hot.countRows();
						//alert(rowcount);
						//hot.colHeaders: ['Product', 'Type', 'Mfgr','Batch','Expiry','Pack','Quantity','Free','Replace','Total','MRP','Supplier Rate','Ex','Service Tax','Tax Amount','Discount','CRate','Selling Rate','Amount'];
						
						/*hot.setDataAtCell(0, 1, 'Product');
						hot.setDataAtCell(0, 2, 'Type');
						hot.setDataAtCell(0, 3, 'Mfgr');
						hot.setDataAtCell(0, 4, 'Batch');
						hot.setDataAtCell(0, 5, 'Expiry');
						hot.setDataAtCell(0, 6, 'Pack');
						hot.setDataAtCell(0, 7, 'Quantity');
						hot.setDataAtCell(0, 8, 'Free');
						hot.setDataAtCell(0, 9, 'Replace');
						hot.setDataAtCell(0, 10, 'Total');
						hot.setDataAtCell(0, 11, 'MRP');
						hot.setDataAtCell(0, 12, 'Supplier Rate');
						hot.setDataAtCell(0, 13, 'Ex');
						hot.setDataAtCell(0, 14, 'Service Tax');
						hot.setDataAtCell(0, 15, 'Tax Amount');
						hot.setDataAtCell(0, 16, 'Discount');
						hot.setDataAtCell(0, 17, 'CRate');
						hot.setDataAtCell(0, 18, 'Selling Rate');
						hot.setDataAtCell(0, 19, 'Amount');
						hot.setDataAtCell(i+1, 0, i+1);
						hot.setDataAtCell(i, 0, prdctdesc);
						hot.setDataAtCell(i, 1, prdcttyp);
						hot.setDataAtCell(i, 2, mfgr);
						hot.setDataAtCell(i, 3, batch);
						hot.setDataAtCell(i, 4, expry);
						hot.setDataAtCell(i, 5, pack);
						hot.setDataAtCell(i, 6, Qnty);
						hot.setDataAtCell(i, 7, free);
						hot.setDataAtCell(i, 8, rplc);
						//var tot=calculatedColumnRender();
						hot.setDataAtCell(i, 9, tot);
						hot.setDataAtCell(i, 10, mrp);
						hot.setDataAtCell(i, 11, supate);
						hot.setDataAtCell(i, 12, ex);
						
						hot.setDataAtCell(i, 13, st);
						//hot.setDataAtCell(i+1, 15, taxamnt);
						hot.setDataAtCell(i, 15, disc);
						
						hot.setDataAtCell(i, 16, crte);
						hot.setDataAtCell(i, 17, sr);
						hot.setDataAtCell(i, 18, taxamnt);  
                  /*  exampleConsole.innerText = 'Data loaded';*/
					/*}
                  });
                });*/

                $parent.find('button[name=reset]').click(function () {
			//alert("reset")
              $.ajax({
                url: 'php/reset.php',
                success: function () {
                  $parent.find('button[name=load]').click();
                },
                error: function () {
                  $console.text('Data reset failed');
                }
              });
            });

                Handsontable.Dom.addEvent(autosave, 'click', function() {
                  if (autosave.checked) {
                    exampleConsole.innerText = 'Changes will be autosaved';
                  }
                  else {
                    exampleConsole.innerText ='Changes will not be autosaved';
                  }
                });
	/*function openwin(rows,col)
	{
	var row=rows;
	var col=col;
	
	    if(col=='product')
		{*/
		
			hot.updateSettings({
			
			
			beforeKeyDown: function (e) {
			var selection = hot.getSelected();
			
				if (e.keyCode == 113 ) //alert("F2"); 
				{
				   Handsontable.dom.stopImmediatePropagation(e);
				  // hot.spliceCol(selection[1], selection[0], 1);
				//alert(data[1]);
				
				//alert(selection);
				var ordind=$('#order_index').val();
				if(ordind)
				{
				window.open("purchase_pdt_searchgrid.php?row_id="+1+"&order_index="+$('#order_index').val()+"&hot="+hot+"&sel="+selection ,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
				}
				else
				alert("Please Choose Order Id");
				}/**/
				}
				});
				
				/* hot.updateSettings({
				 
    cells: function (row, col, prop) {
	
      var cellProperties = {};
	  var ischecked= hot.getDataAtCell(row, 20);
	 if(row==0)
	 {
     if(ischecked=='yes')
	 {
	   //alert(hot.getDataAtRowProp(row, prop));
	 }
     if (hot.getDataAtRowProp(row, prop) === 'yes') {
        cellProperties.editor = true;
      } else {
        cellProperties.editor = 'text';
      }
    }
      return cellProperties;
    }
  });*/
				
		// }
		//}
		/*hot.updateSettings({
     	afterRenderer: function ( td, row, col, prop, value, cellProperties) {
		alert(value[0][18]);
		var tot = hot.getDataAtCell(0, 17); 
		if(tot>0)
		{
		//alert(tot);
		}
		}
		});*/
		//alert(value);

		
              </script>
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
	 <!-- </fieldset> --></div>
      </div>
	  </fieldset>
    </div>

       
      </div>

    </div>

</div>


<div id="outside-links-wrapper"></div>
		   <!-- </fieldset>
	</div>-->
	</div>     
	<?php 
	}?>
</body>
</html>
