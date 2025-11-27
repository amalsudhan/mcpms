<?php
if(!isset($_SESSION))  session_start();
/**
 * This is an example code that shows how you can save Handsontable data on server using PHP with PDO (SQLite).
 * This code is not intended to be maximally efficient nor safe. It is for demonstrational purposes only.
 * Changes and more examples in different languages are welcome.
 *
 * Copyright 2012, Marcin Warpechowski
 * Licensed under the MIT license.
 * http://github.com/handsontable/handsontable/
 */
								
include("../Functions/commonfns.php");
$beg_wrk="BEGIN WORK";
$ret_wrk="ROLLBACK WORK";
$com_wrk="COMMIT WORK";

		$conn=dbconnect();
		$cur_userid=getCurUserId();
		$userid=$cur_userid;
		$invoiceno =$_REQUEST['invoiceno'];
		//$invoice_index=$_REQUEST['txt_invoice_index'];
		// print "test invoice number".;
		//$order_index =$_REQUEST['order_index'];
		$cmb_tax =$_REQUEST['cmb_tax'];
		if($cmb_tax=='MRP') $taxval=getAfield($conn,"taxvalue","parameter.taxconstant","where taxon='MRP'");
		else if($cmb_tax=='SR') $taxval=getAfield($conn,"taxvalue","parameter.taxconstant","where taxon='SR'");
		
		
		//$taxval =$_REQUEST['taxvalSr'];
 		////////////for ist table/////////////////////
        $invoice_index=$_REQUEST["txt_invoice_index"];
		if(!$invoice_index)$invoice_index=0;
		$invoice_date=$_REQUEST["txt_inv_date"];
		if($invoice_date) $invdatedb=getdbdate($invoice_date);
		$lrno=$_REQUEST["txt_lr"];
		if(!$lrno) $lrno="";
		$gst_no=$_REQUEST["txt_gst_no"];
		if(!$gst_no) $gst_no="";
		$despatchedby=$_REQUEST["txt_despatch"];
		if(!$despatchedby)$despatchedby="";
		$amount=$_REQUEST["txt_grand_tot_amt"];
		if(!$amount)$amount=0;
		$supplier=$_REQUEST["supplier"];
		if(!$supplier) $supplier=0;
		$rec_date=$_REQUEST["txt_rcvd_date"];
		if($rec_date) $rcdatedb=getdbdate($rec_date);
		$adj_amount=$_REQUEST["txt_adj_amt"];
		if(!$adj_amount)$adj_amount=0;
		$remarks=$_REQUEST["txt_remarks"];
		if(!$remarks)$remarks="";
		//$chqstatus=""; 
		$taxon=$cmb_tax;
		$userid=$cur_userid;
		$error=0;
		$stock_checked=$_REQUEST["stck_chckr"];
		pg_query($conn,$beg_wrk);
   if($invoiceno && $invoice_date && $amount && $supplier && $rec_date && $taxon  && $stock_checked)
	{
		$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$supplier'");
		$gstup=UpdateQry($conn,"parameter.supplier_m","gst_number='$gst_no'"," WHERE sup_index=$sup_index");
		$app_status=3;
		$approve_date= date("Y-m-d H:i:s");
		$FieldValList="invoiceno='$invoiceno', invoice_date='$invdatedb',lrno='$lrno', despatchedby='$despatchedby', amount='$amount',sup_index='$sup_index', supplier='$supplier',rec_date='$rcdatedb', adj_amount='$adj_amount', remarks='$remarks',taxon='$taxon',app_status='$app_status',approve_user='$userid',approve_date='$approve_date',stock_checked='$stock_checked'";
		$UpQry="update godown.purchase_invoice_m set $FieldValList WHERE invoice_index='$invoice_index'";
		$ExcUp=pg_query($conn,$UpQry);
		
		
		
		     if($invoice_index)
			   {
					$SelQry="select *from godown.purchase_invoice_d where invoice_index='$invoice_index'";
					$ResInv=pg_query($conn,$SelQry);
					$NumRowsInv=pg_num_rows($ResInv);
					if($NumRowsInv>0)
					{
					$DelQry="delete from godown.purchase_invoice_d where invoice_index='$invoice_index'";
					$ExcDelQry=pg_query($conn,$DelQry);
					}
				}
		
			if (isset($_POST['data']) && $_POST['data'])
			{
			$rcount=count($_POST['data']);
			$aRow=$_POST['data'];
			for ($r = 0, $rlen = $rcount; $r < $rlen-1; $r++) {
			
			// $newVal =$_POST['data'];
			//$newVal = $_POST['data'][$r][$c];
			//array_push($_POST['data'],1);
			//$out[0]=$r;
			//$out[1]=$c;
			
			$product_indexStr=$aRow[$r][0];
			
			if($product_indexStr)
			{
			$prdctArray=explode('*',$product_indexStr);
			$product_index=$prdctArray[0];
			//$product_index=getAfield($conn,"product_index","parameter.product_m"," where description='$product_indexStr'");
			//$product_id=getAfield($conn,"product_id","parameter.product_m"," where description='$product_indexStr'");
			$product_id=getAfield($conn,"product_id","parameter.product_m"," where product_index=$product_index");
			$order_index=$prdctArray[2];
			if($order_index) $orderno=getAfield($conn,"order_id","godown.godown_order_m","where order_index='$order_index'"); 
			}
			else
			{
			$product_index=0;
			$product_id="";
			}
			//$order_index =
		   // $orderno=getAfield($conn,"order_id","godown.godown_order_m","where order_index='$order_index'");

			//$product_index=20325;
			//$product_id=$aRow[$r][1];//mfgr//productid
			$mfr=$aRow[$r][3];//mfgr//productid
			if(!$mfr)$mfr="";
			$batch_id=$aRow[$r][4];//Batch
			if(!$batch_id)$batch_id="";
			$expiry_datefr=$aRow[$r][5];//Expiry
			if($expiry_datefr)  $expiry_date=getdbexpiry($expiry_datefr);
			else $expiry_date='NULL';
			//$expiry_date='2016-11-16';
			$pack=$aRow[$r][6];//pack
			if(!$pack)$pack=0;
			$qty=$aRow[$r][7];//qty
			if(!$qty)$qty=0;
			$free=$aRow[$r][8];//qty
			if(!$free)$free=0;
			////qtywithfree
			$qtywithfree=($free*$pack)+($qty*$pack);
			$qtywithoutfree=$qtywithfree-($free*$pack);
			///////////////////////
			$cgst=$aRow[$r][14];//CGST
			if(!$cgst)$cgst=0;
			$sgst=$aRow[$r][15];//SGST
			if(!$sgst)$sgst=0;
			$igst=$aRow[$r][16];//IGST
			if(!$igst)$igst=0;
			$ugst=$aRow[$r][17];//UGST
			if(!$ugst)$ugst=0;
			
			
			$replaced=$aRow[$r][9];//qty
			if(!$replaced)$replaced=0;
			$mrp=$aRow[$r][11];//mrp
			if(!$mrp) $mrp=0;
			//$cr=$aRow[$r][16];//mrp
			//if(!$cr)$cr=0;
			$sr=$aRow[$r][21];//mrp//sellingrate
			if(!$sr)$sr=0;
			///editable cr
			$edcr=$aRow[$r][20];//editable crrate
			if(!$edcr)$edcr=0;
			
			
			
			//$amount=$aRow[$r][18];//amount
			//if(!$amount)$amount=0;
			//$er=$aRow[$r][12];//exise
			//if(!$er)$er=0;
			$er=0;
			$st=0;
			//$st=$aRow[$r][13];//stax
			//if(!$st)$st=0;
			$discount=$aRow[$r][13];//mrp
			if(!$discount)$discount=0;
			$supplier_rate=$aRow[$r][12];//srate
			if(!$supplier_rate)$supplier_rate=0;
			//$order_index=27046;
			//$orderno='12';
			$cost_value=$amount;
			if(!$cost_value)$cost_value=0;
			$listorder=$r;
			$invoice_index=getAfield($conn,"invoice_index","godown.purchase_invoice_m","where invoiceno='$invoiceno'");
			//if(!$invoiceno) $invoice_index=26998;
			$invoiceno=$invoiceno;
			
			////crate
			////crate
			 if($cmb_tax=="SR")
				{
				 //$taxval =$_REQUEST['taxvalSr'];
				 	$taxval=getAfield($conn,"taxvalue","parameter.taxconstant","where taxon='SR'");
					$st=floatval($cgst)+floatval($sgst)+floatval($igst)+floatval($ugst);
					/*
					if($discount!=0)
					{
					//$newsupr=floatval($supplier_rate)-floatval($discount); 
					$newsupr=floatval($supplier_rate)-floatval($supplier_rate)*floatval($discount/100); 
					}
					
					else 
					{
					$newsupr=floatval($supplier_rate);
					}*/
					//if($free==0)
					//{
					
						 if($discount!=0)
						{
						$newsr=floatval($supplier_rate)-(floatval($supplier_rate)*floatval($discount/100));
						}
						else
						{
						$newsr=floatval($supplier_rate);
						}
						$tot_qty=floatval($newsr)*floatval($st/100);
					    $tot_qty=floatval($tot_qty)/$taxval;
					
					//}
					
			
			}
					
			if($edcr)
			{
			$cr=$edcr;
			} 
			else
			{
			//if($free==0)
			 $cr=floatval($newsr)+floatval($tot_qty);
			//else $cr=$newsupr;
			}
			$cr=round($cr,4);
			if(!$cr)$cr=0;
			/////////////////
			$tot_quantity=$tot_qty*$pack;
			
			$tot_quantitynew=$qty+$free+$replaced;
			$tot_quantitynew=$pack*$tot_quantitynew;
			////Amount///////////////
			//$totqty4amnt=($qty*$pack); //////////////////////////commented aftr GST
			$totqty4amnt=$qty;
			if(!$totqty4amnt)$totqty4amnt=0;
			$amount=$totqty4amnt*$cr;
			$amount=round($amount,2);
			if(!$amount) $amount=0;
			
			$cr_unit=$cr/$pack;
			$sr_unit=$sr/$pack;
			
			
			
			
			//if($product_index && $order_index && $batch_id && $pack && $qty && $mrp && $amount && $supplier_rate && $sr <= $mrp && $sr >= $cr && $supplier_rate<=$sr )
			if($mrp==0)
			{
			 if($product_index && $order_index && $batch_id && $pack  && $amount && $supplier_rate  && $supplier_rate && $sr )
			 {
			   $q="insert into godown.purchase_invoice_d (invoice_index, invoiceno, product_index, product_id,batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr,amount, er, st, discount, supplier_rate, order_index, orderno,cost_value, listorder,cgst,sgst,igst,ugst) values($invoice_index, '$invoiceno', $product_index, '$product_id','$batch_id', '$expiry_date' , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr','$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno','$cost_value', '$listorder','$cgst','$sgst','$igst','$ugst')";
				$Exc=pg_query($conn,$q);
				/////
				//$out[0]="SELECT stock_godown_m_index FROM godown.stock_godown_m WHERE product_index='$product_index' and batch_id='$batch_id' and sel_price='$sr' ";
				if($Exc)
				{
						$stock_row_exst=pg_query($conn,"SELECT stock_godown_m_index FROM godown.stock_godown_m WHERE product_index='$product_index' and batch_id='$batch_id' and sel_price='$sr_unit'");
						if(pg_num_rows($stock_row_exst)>0)
						{
							if($stock_row=pg_fetch_object($stock_row_exst))
							{
							$stock_godown_m_index=$stock_row->stock_godown_m_index;
							
							$stock_field_val=" expiry_date= '$expiry_date' , tot_quantity=(tot_quantity+'$tot_quantitynew'), quantity=(quantity+'$tot_quantitynew'), 
							cr='$cr_unit', sel_price='$sr_unit',mrp='$mrp', cr_temp='$cr',sr_temp='$sr', packet='$pack',userid='$userid' ";
							 $stock_upd=UpdateQry($conn,"godown.stock_godown_m",$stock_field_val,"WHERE stock_godown_m_index='$stock_godown_m_index'");
							if($stock_upd) $error=0;
								else
								{
								pg_query($conn,$ret_wrk);
								$error=1;
								
								//break;
								}/**/
							}
						}		//pgnumrows	
					 else
					  {
				//$product_index, '$product_id','$batch_id', '$expiry_date' , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr','$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index'
						$stock_fields=" product_index, product_id, batch_id, expiry_date,tot_quantity, quantity, sel_price, cr, sr_temp,cr_temp,mrp, packet, userid";
						$stock_values=" '$product_index', '$product_id', '$batch_id', '$expiry_date', '$tot_quantitynew', '$tot_quantitynew', '$sr_unit', '$cr_unit','$sr','$cr', '$mrp', '$pack', '$userid'";
						
						$stock_ins=InsertQry($conn,"godown.stock_godown_m",$stock_fields,$stock_values);
						//print $out[0]=$stock_fields." ".$stock_values;
						
						if($stock_ins) {  $error=0;}
						else
						{
						$error=1;
						}
						/*else
						{
						pg_query($conn,$ret_wrk);
						$error=1;
						
						//break;
						}*/
					}//else*/
				}//exc
			 }
			}
			else if($product_index && $order_index && $batch_id && $pack && $mrp && $amount && $supplier_rate && $sr )
			{
				$q="insert into godown.purchase_invoice_d (invoice_index, invoiceno, product_index, product_id,batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr,amount, er, st, discount, supplier_rate, order_index, orderno,cost_value, listorder,cgst,sgst,igst,ugst) values($invoice_index, '$invoiceno', $product_index, '$product_id','$batch_id', '$expiry_date' , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr','$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno','$cost_value', '$listorder','$cgst','$sgst','$igst','$ugst')";
				$Exc=pg_query($conn,$q);
				/////
				//$out[0]="SELECT stock_godown_m_index FROM godown.stock_godown_m WHERE product_index='$product_index' and batch_id='$batch_id' and sel_price='$sr' ";
				if($Exc)
				{
						$sr_unit_chk=round($sr_unit,2);
						$stock_row_exst=pg_query($conn,"SELECT stock_godown_m_index FROM godown.stock_godown_m WHERE product_index='$product_index' and batch_id='$batch_id' and sel_price='$sr_unit_chk'");
						if(pg_num_rows($stock_row_exst)>0)
						{
							if($stock_row=pg_fetch_object($stock_row_exst))
							{
							$stock_godown_m_index=$stock_row->stock_godown_m_index;
							
							$stock_field_val=" expiry_date= '$expiry_date' , tot_quantity=(tot_quantity+'$tot_quantitynew'), quantity=(quantity+'$tot_quantitynew'), 
							cr='$cr_unit', sel_price='$sr_unit',mrp='$mrp',sr_temp='$sr',cr_temp='$cr', packet='$pack',userid='$userid' ";
							 $stock_upd=UpdateQry($conn,"godown.stock_godown_m",$stock_field_val,"WHERE stock_godown_m_index='$stock_godown_m_index'");
							if($stock_upd) $error=0;
								else
								{
								pg_query($conn,$ret_wrk);
								$error=1;
								
								//break;
								}/**/
							}
						}		//pgnumrows	
					 else
					  {
				//$product_index, '$product_id','$batch_id', '$expiry_date' , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr','$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index'
						$stock_fields=" product_index, product_id, batch_id, expiry_date,tot_quantity, quantity, sel_price, cr, sr_temp,cr_temp,mrp, packet, userid";
						$stock_values=" '$product_index', '$product_id', '$batch_id', '$expiry_date', '$tot_quantitynew', '$tot_quantitynew', '$sr_unit', '$cr_unit', '$sr','$cr','$mrp', '$pack', '$userid'";
						
						$stock_ins=InsertQry($conn,"godown.stock_godown_m",$stock_fields,$stock_values);
						//print $out[0]=$stock_fields." ".$stock_values;
						
						if($stock_ins) {  $error=0;}
						else
						{
						$error=1;
						}
						/*else
						{
						pg_query($conn,$ret_wrk);
						$error=1;
						
						//break;
						}*/
					}//else*/
				}//exc
				
			/////////////////
			}
			else 
			{
			 $error=1;
			 pg_query($conn,$ret_wrk);
			 break;
			 $mes="Selling Rate must be less than mrp and greater than Supplier rate";
			 
			}
			
			
			
			}//for
			}//post data/**/
			
			if($error==0)
			{
			
			  //	$distn_order = pg_query($conn,"select distinct(order_index) from godown.purchase_invoice_d where invoice_index = '$invoice_index'" ); 
 				/*while($row_order=pg_fetch_object($distn_order))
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

																		
																}
																else
																{
																
																$app_flag=0;
																}
																
																
														}//if
														
												
										}//while
								}//while
								
								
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
									
																		
								}*/
								
								$distn_order = pg_query($conn,"select distinct (order_index) from godown.purchase_invoice_d where invoice_index = '$invoice_index'" );
								while($row_order=pg_fetch_object($distn_order))
								{
										$order_index=$row_order->order_index;
										$ordered_prod = pg_query($conn, "select product_index, quantity from godown.godown_order_d where order_index  ='$order_index' ");
										$order_count=getafield($conn,"count(product_index)","godown.godown_order_d","where order_index='$order_index'");
										$receive_count=getafield($conn,"count(product_index)","godown.purchase_invoice_d","where order_index='$order_index'");
										$aflag=0;
										while($prod_row = pg_fetch_object($ordered_prod))
										{
												$product_index=$prod_row->product_index;
												 $quantity = $prod_row->quantity;
												$pack_qty=getAfield($conn,"pack","godown.purchase_invoice_d","where order_index='$order_index' and product_index = $product_index ");
												$quantity_recvd=getAfield($conn,"sum(qty)","godown.purchase_invoice_d","where order_index='$order_index' and product_index = $product_index ");
												 $totquantity_recvd=$quantity_recvd*$pack_qty;
												
																
																if($totquantity_recvd == $quantity && $receive_count>=$order_count)
																{
																$aflag==0;
																$cnt++;
																if($cnt==$order_count)  break;
																		//$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Delivered'","WHERE order_index='$order_index'");
																		/*if($order_stat)
																		$error=0;
																		else
																		{
																				$error=1;
																				pg_query($conn,$ret_wrk);
																		}*/
																}
																else
																{
																
																$aflag==1;
																//$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Pending'","WHERE order_index='$order_index'");
																		/*if($order_stat)
																		$error=0;
																		else
																		{
																				$error=1;
																				pg_query($conn,$ret_wrk);
																		}*/
																}
																
														
												
										}
										
										if($aflag==0 && $order_count==$cnt) 
										{
										$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Delivered'","WHERE order_index='$order_index'");
										$error=0;
										}
										else
										{
										$order_stat=UpdateQry($conn,"godown.godown_order_m","status='Pending'","WHERE order_index='$order_index'");
										$error=0;
										}
								}
								
								
								if($error==0)
								{
										pg_query($conn,$com_wrk);
										$out[0]='Purchase Invoice details Approved successfully';
										//$dis_msg="Purchase Invoice details Approved successfully";
										/*print("<script>alert('Purchase Invoice details Approved successfully');</script>");
										print("<script> window.parent.location.href='purchase_invoice.php?pastr='$encripted_menuidies;</script>");*/
								}
								else
								{
										pg_query($conn,$ret_wrk);
										
										$out[0]='Operation Failed';
										/*print("<script>alert('Operation Failed');</script>");
										print("<script> window.parent.location.href='purchase_invoice.php?pastr='$encripted_menuidies;</script>");*/
								}
							}//eror
			else
			{
					//pg_query($conn,$ret_wrk);
					
					$out[0]='Operation Failed';
					/*print("<script>alert('Operation Failed');</script>");
					print("<script> window.parent.location.href='purchase_invoice.php?pastr='$encripted_menuidies;</script>");*/
			}
}//invoice
else
{
	pg_query($conn,$ret_wrk);
	$out[0]='Please correctly insert  all mandatory fields';
}	

	
echo json_encode($out);
?>
