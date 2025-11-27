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
					$push_array=array("Load_Refund_Items");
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
							$bill_date = getdisplaydate(getAfield($conn,"bill_date","counter.sales_m","where bill_index ='$bill_index'"));
							$bill_amt = getAfield($conn,"total","counter.sales_m","where bill_index ='$bill_index'");
							$array =  array($refund_index,$refund_id, $refund_date , $counter_index , $billno,$bill_date , $deduct_percent ,$bill_amt,$refund_amount,$reason);
							array_push($push_array,$array);
							
							$qry2 = pg_query($conn,"SELECT    product_index, 
							case when product_index is not null then 
							(SELECT description from parameter.product_m where product_index = counter.refund_d.product_index) end as product,
							case when product_index is not null then 
							(SELECT ptype from parameter.product_m where product_index = counter.refund_d.product_index ) end as ptype,
							case when product_index is not null then 
							(SELECT comp_id from parameter.product_m where product_index = counter.refund_d.product_index) end as comp_id,
						   	batch_id, expiry_date, sr, sold_qty, qty_returned
						  	FROM counter.refund_d where  refund_index =$refund_index order by listorder asc ");
							  while($row2 = pg_fetch_object($qry2))
							  {
										$product_index = $row2 -> product_index;
										$batch_id =$row2 -> batch_id;
										$expiry_date = getdisplayexpiry($row2 -> expiry_date);
										$sr = $row2 -> sr;
										$sold_qty  = $row2 -> sold_qty;
										$qty_returned  = $row2 -> qty_returned;
										$product = $row2 ->product;
										$ptype = $row2 -> ptype;
										$comp_id  =  $row2 ->comp_id;
										$max_price = getAfield($conn,"mrp","godown.stock_godown_m","where product_index ='$product_index'  and batch_id = '$batch_id' and sel_price ='$sr' ");
										$array = array($product_index,$product,$ptype,$comp_id,$batch_id ,$expiry_date ,$max_price , $sr , $sold_qty, $qty_returned);
										array_push($push_array,$array);
							  }
					}
					
					break;
		}
		case 'LoadBillDate':
		{   
					$push_array=array("LoadBillDate");
					$QRY =pg_query($conn,"SELECT product_index, batch_id ,mrp, quantity,bill_date,total,
					case when product_index is not null then 
					(SELECT description from parameter.product_m where product_index = counter.sales_d.product_index) end as product,
					case when product_index is not null then 
					(SELECT ptype from parameter.product_m where product_index = counter.sales_d.product_index ) end as ptype,
					case when product_index is not null then 
					(SELECT comp_id from parameter.product_m where product_index = counter.sales_d.product_index) end as comp_id
					 from counter.sales_d,counter.sales_m 
					where counter.sales_m.billno = counter.sales_d.billno and counter.sales_m.billno = '$id' and counter.sales_d.counter_index = '$extra'
					order by listorder asc");
					
					/* $QRY=pg_query($conn,"SELECT bill_index,bill_date,
				   FROM counter.sales_m where counter_index = '$extra'  and  billno = '$id'  "); */
				   if(pg_num_rows($QRY))
					{
							while($row=pg_fetch_object($QRY))
							{
									
									$product_index = $row ->product_index;
									$batch_id = trim($row -> batch_id);
									$mrp = trim($row -> mrp);
									$quantity = $row ->quantity;
									
									$refund_qty_qry = pg_query($conn, "select sum (qty_returned) as qty_ret, from counter.refund_d where refund_index  in
									 (select refund_index from counter.refund_m where billno = '$id' ) and product_index = $product_index and batch_id ='$batch_id' and  sr = '$mrp'  ");
									 if($ret_qty_row = pg_fetch_object($refund_qty_qry))
									 $ret_qty = $ret_qty_row ->qty_ret;
									 $quantity =  $quantity - $ret_qty; 
									$bill_date=getdisplaydate($row->bill_date);
									$product = $row -> product;
									$ptype = $row -> ptype;
									$comp_id = $row->comp_id;
									$total = $row ->total;
									
									$qry2= pg_query($conn, "SELECT mrp as max_price, expiry_date from godown.stock_godown_m where
									product_index ='$product_index'  and batch_id = '$batch_id' and sel_price ='$mrp' ");
									if ($row2 = pg_fetch_object ($qry2))
									{
											$expiry_date = getdisplayexpiry($row2 -> expiry_date);
											$max_price = $row2 -> max_price;
									}
									
									$array =  array($bill_date,$product_index, $product , $ptype , $comp_id , $batch_id ,$expiry_date,$max_price,$mrp ,$quantity,$total);
									array_push($push_array,$array);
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
