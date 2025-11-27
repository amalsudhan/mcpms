<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	$extra = $_GET['extra'];

	$push_array=array();
	switch($condition)
	{
		case 'Load_Refund_Items':
		{   
					/*$push_array=array("Load_Refund_Items");
					$QRY =pg_query($conn,"SELECT refund_index, refund_id, refund_date, counter_index, bill_index ,
				  	 billno , deduct_percent, refund_amount, reason
					FROM counter.refund_m where refund_index =$id ");
					if($row=pg_fetch_object($QRY))
					{
							$bill_index = $row  -> bill_index;
							$refund_index = $row ->refund_index;
							$refund_id = $row -> refund_id;
							$refund_date = getdisplaydate($row -> refund_date);
							$counter_index = $row ->counter_index;
							$billno_com=split("/",$row->billno);
							$billno = $billno_com[1];
							$deduct_percent = $row -> deduct_percent;
							$refund_amount = $row -> refund_amount;
							$reason = $row->reason;
							//$refund_amount1=getAfield($conn,"refund_amount","counter.refund_m","where refund_index =$id");
							$bill_date = getdisplaydate(getAfield($conn,"bill_date","counter.sales_m","where bill_index ='$bill_index'"));
							$bill_amt = getAfield($conn,"total","counter.sales_m","where bill_index ='$bill_index' and counter_index=$counter_index");
							$qry_p=pg_query($conn,"select refund_dep_index from counter.refund_d where  refund_index in (select refund_index from counter.refund_m where bill_index=$bill_index)");
							 while($row3 = pg_fetch_object($qry_p))
							  {
								 $refund_dep_index=$row3->refund_dep_index;
								 $ref_amount= getAfield($conn,"(sold_qty * qty_returned)","counter.refund_d","where refund_dep_index= $refund_dep_index");
								 $tot_refund=$tot_refund +   $ref_amount;
								 
    						  }
							
							//$bill_amt=getAfield($conn,"total","counter.sales_m","where bill_index in (select bill_index from counter.refund_m where refund_index=$id)");
							//$qty_return=getAfield($conn,"qty_returned","counter.refund_d","where refund_id in (select refudn_id from counter.refund_m where refund_index=$id)");
							//$count=getAfield($conn,"sum(refund_amount)","counter.refund_m","where bill_index=$bill_index");
							//$refund_amnt=getAfield($conn,"refund_amount","counter.refund_m","where bill_index in (select bill_index from counter.refund_m where refund_index=$id)");
							
							$bill_amt1=$bill_amt - $tot_refund;
							//if($count )
							//$bill_amt1=$bill_amt-$tot_refund+$refund_amnt;
							//else
							//$bill_amt1=$bill_amt+$refund_amnt;
							$array =  array($refund_index,$refund_id, $refund_date , $counter_index , $billno,$bill_date , $deduct_percent , $bill_amt,$tot_refund,$reason);
							array_push($push_array,$array);
							
							$qry2 = pg_query($conn,"SELECT    product_index, 
							case when product_index is not null then 
							(SELECT description from parameter.product_m where product_index = counter.refund_d.product_index) end as product,
							case when product_index is not null then 
							(SELECT ptype from parameter.product_m where product_index = counter.refund_d.product_index ) end as ptype,
							case when product_index is not null then 
							(SELECT comp_id from parameter.product_m where product_index = counter.refund_d.product_index) end as comp_id,
						   	batch_id, expiry_date, sr, sold_qty, qty_returned,cess
						  	FROM counter.refund_d where  refund_index =$refund_index order by listorder asc ");
							  while($row2 = pg_fetch_object($qry2))
							  {
										$product_index = $row2 -> product_index;
										$batch_id =trim($row2 -> batch_id);
										$expiry_date = getdisplayexpiry($row2 -> expiry_date);
										$sr = $row2 -> sr;
										$sold_qty  = $row2 -> sold_qty;
										$qty_returned  = $row2 -> qty_returned;
										$product = $row2 ->product;
										$ptype = $row2 -> ptype;
										$comp_id  =  $row2 ->comp_id;
										$max_price1 = getAfield($conn,"mrp","godown.stock_godown_m","where product_index ='$product_index'  and batch_id = '$batch_id' and sel_price='$sr'");
										$packet = getAfield($conn,"packet","godown.stock_godown_m","where product_index ='$product_index'  and batch_id = '$batch_id' and sel_price='$sr'");
										$max_price=round(($max_price1/$packet),2);
										$new_sr=$sr*$packet;
										$cess  =  $row2 ->cess;
										if(!$cess)
										{
											$cess=0;
										}
										//$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' " );	
									    $gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","counter.sales_d","where  product_index = $product_index and batch_id = '$batch_id' and bill_index = '$bill_index' " );	
																				
										$array = array($product_index,$product,$ptype,$comp_id,$batch_id ,$expiry_date ,$max_price , $sr , $sold_qty, $qty_returned,$gst_rate,$cess);
										array_push($push_array,$array);
							  }
					}
					
					break;*/
		}
		case 'LoadRefundDate':
		{   
					$push_array=array("LoadRefundDate");
					$refund_index = getAfield($conn,"refund_index","counter.refund_m","where refund_id ='$id'");
					if($refund_index)
					{
								$id=$refund_index;
								$QRY =pg_query($conn,"SELECT refund_index, refund_id, refund_date, counter_index, bill_index ,
								billno , deduct_percent, refund_amount, reason,counter_id,created
								FROM counter.refund_m where refund_index =$id ");
								if($row=pg_fetch_object($QRY))
								{
									$bill_index = $row  -> bill_index;
									$refund_index = $row ->refund_index;
									$refund_id = $row -> refund_id;
									$refund_date = getdisplaydate($row -> refund_date);
									$counter_index = $row ->counter_index;
									$billno_org=$row->billno;
									$billno_com=split("/",$row->billno);
									$billno = $billno_com[1];
									$deduct_percent = $row -> deduct_percent;
									$refund_amount = $row -> refund_amount;
									$reason = $row->reason;
									$counter_id = $row->counter_id;
									
									$created = $row->created;
									$mTime=explode(".",$created);
									$mTime1=$mTime[0];
									$current=date("Y-m-d h:i:s");
									$hourdiff = round((strtotime($current) - strtotime($mTime1))/3600, 1);
											
									//$refund_amount1=getAfield($conn,"refund_amount","counter.refund_m","where refund_index =$id");
									$bill_date = getdisplaydate(getAfield($conn,"bill_date","counter.sales_m","where bill_index ='$bill_index'"));
									$bill_amt = getAfield($conn,"total","counter.sales_m","where bill_index ='$bill_index' and counter_index=$counter_index");
									$qry_p=pg_query($conn,"select refund_dep_index from counter.refund_d where  refund_index in (select refund_index from counter.refund_m where bill_index=$bill_index)");
									while($row3 = pg_fetch_object($qry_p))
									{
										$refund_dep_index=$row3->refund_dep_index;
										$ref_amount= getAfield($conn,"(sold_qty * qty_returned)","counter.refund_d","where refund_dep_index= $refund_dep_index");
										$tot_refund=$tot_refund +   $ref_amount;
									
									}
									
									//$bill_amt=getAfield($conn,"total","counter.sales_m","where bill_index in (select bill_index from counter.refund_m where refund_index=$id)");
									//$qty_return=getAfield($conn,"qty_returned","counter.refund_d","where refund_id in (select refudn_id from counter.refund_m where refund_index=$id)");
									//$count=getAfield($conn,"sum(refund_amount)","counter.refund_m","where bill_index=$bill_index");
									//$refund_amnt=getAfield($conn,"refund_amount","counter.refund_m","where bill_index in (select bill_index from counter.refund_m where refund_index=$id)");
									
									$bill_amt1=$bill_amt - $tot_refund;
									//if($count )
									//$bill_amt1=$bill_amt-$tot_refund+$refund_amnt;
									//else
									//$bill_amt1=$bill_amt+$refund_amnt;
									$array =  array($refund_index,$refund_id, $refund_date , $counter_index , $billno_org,$bill_date , $deduct_percent , $bill_amt,$tot_refund,$reason,$bill_index,$hourdiff,$counter_id);
									array_push($push_array,$array);
									
									$qry2 = pg_query($conn,"SELECT    product_index, 
									case when product_index is not null then 
									(SELECT description from parameter.product_m where product_index = counter.refund_d.product_index) end as product,
									case when product_index is not null then 
									(SELECT ptype from parameter.product_m where product_index = counter.refund_d.product_index ) end as ptype,
									case when product_index is not null then 
									(SELECT comp_id from parameter.product_m where product_index = counter.refund_d.product_index) end as comp_id,
									batch_id, expiry_date, sr, sold_qty, qty_returned,cess
									FROM counter.refund_d where  refund_index =$refund_index order by listorder asc ");
									  while($row2 = pg_fetch_object($qry2))
									  {
												$product_index = $row2 -> product_index;
												$batch_id =trim($row2 -> batch_id);
												$expiry_date = getdisplayexpiry($row2 -> expiry_date);
												$sr = $row2 -> sr;
												$sold_qty  = $row2 -> sold_qty;
												$qty_returned  = $row2 -> qty_returned;
												$product = $row2 ->product;
												$ptype = $row2 -> ptype;
												$comp_id  =  $row2 ->comp_id;
												$max_price1 = getAfield($conn,"mrp","godown.stock_godown_m","where product_index ='$product_index'  and batch_id = '$batch_id' and sel_price='$sr'");
												$packet = getAfield($conn,"packet","godown.stock_godown_m","where product_index ='$product_index'  and batch_id = '$batch_id' and sel_price='$sr'");
												$max_price=round(($max_price1/$packet),2);
												$new_sr=$sr*$packet;
												$cess  =  $row2 ->cess;
												if(!$cess)
												{
													$cess=0;
												}
												//$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' " );	
												$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","counter.sales_d","where  product_index = $product_index and batch_id = '$batch_id' and bill_index = '$bill_index' " );	
																						
												$array = array($product_index,$product,$ptype,$comp_id,$batch_id ,$expiry_date ,$max_price , $sr , $sold_qty, $qty_returned,$gst_rate,$cess);
												array_push($push_array,$array);
									  }
									}
						}
						else
						{
						 $array = array ("EMPTY");
						 array_push($push_array,$array);
						}
					
					break;
		}
		
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
