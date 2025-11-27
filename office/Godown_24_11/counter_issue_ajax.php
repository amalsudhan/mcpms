<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	$extra=0;
	$extra=$_GET['extra_data'];
	$push_array=array();
	switch($condition)
	{
		case 'Load_product':
		{   
					$push_array=array("Load_product");
					$chkQRY=pg_query($conn,"SELECT distinct(product_index), 
					case when product_index is not null then (select description from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as product,
					case when product_index is not null then (select ptype from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as ptype,
					case when product_index is not null then (select comp_id from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as comp_id,
				   qty_ordered, batch
				   FROM counter.counter_order_d where corder_index='$id';");
					while($row=pg_fetch_object($chkQRY))
					{
							$product_index=$row->product_index;
							$product_desc=$row->product;
							$product_type=$row->ptype;
							$product_mfg=$row->comp_id;
							$qty_ordered=$row->qty_ordered;
							$batch=$row->batch;
							$array=array($product_index,$product_desc,$product_type,$product_mfg,$batch,$qty_ordered);
							array_push($push_array,$array);
					}
					break;
		}
		case 'Load_Counter_Issue':
		{   
					$push_array=array("Load_Counter_Issue");
					$chkQRY=pg_query($conn,"SELECT issue_index, issue_id, issue_date, counter_index, counter_id, 
								   corder_index, corder_id,app_status
									FROM godown.counter_issue_m where issue_index='$id'");
					while($row=pg_fetch_object($chkQRY))
					{
							$issue_index=$row->issue_index;
							$issue_id=$row->issue_id;
							$issue_date=getdisplaydate($row->issue_date);
							$counter_index=$row->counter_index;
							$counter_id=$row->counter_id;
							$corder_index=$row->corder_index;
							$corder_id=$row->corder_id;
							$app_status=$row->app_status;
							$array=array($issue_index,$issue_id,$issue_date,$counter_index,$counter_id,$corder_index,$corder_id,$app_status);
							array_push($push_array,$array);
					}
					$QRY2=pg_query($conn,"SELECT    product_index, 
									case when product_index is not null then (select description from parameter.product_m  where product_index=godown.counter_issue_d.product_index) end as product,
									case when product_index is not null then (select ptype from parameter.product_m  where product_index=godown.counter_issue_d.product_index) end as ptype,
									case when product_index is not null then (select comp_id from parameter.product_m  where product_index=godown.counter_issue_d.product_index) end as comp_id,
								   batch_id, expiry_date, sr, qty_issued
									FROM godown.counter_issue_d where issue_index='$id'");
					while($row=pg_fetch_object($QRY2))
					{
							$product_index=$row->product_index;
							$product_desc=$row->product;
							$batch_id=$row->batch_id;
							$expiry_date=getdisplayexpiry($row->expiry_date);
							$sr=$row->sr;
							$qty_issued=$row->qty_issued;
							$ptype=$row->ptype;
							$qty_ordered=getAfield($conn,"sum(qty_ordered) ","counter.counter_order_d","where corder_index =$corder_index and  product_index='$product_index' ");
							$comp_id=$row->comp_id;
							$array=array($product_index,$product_desc,$batch_id,$expiry_date,$sr,$qty_issued,$ptype,$comp_id,$qty_ordered);
							array_push($push_array,$array);
					}
					break;
		}
		case 'Load_order':
		{   
					$push_array=array("Load_order");
					array_push($push_array,$extra);
					$chkQRY=pg_query($conn,"select corder_index,corder_id from counter.counter_order_m where counter_index='$id' and status='P' and app_status='3' order by corder_date desc");
					while($row=pg_fetch_object($chkQRY))
					{
							$corder_index=$row->corder_index;
							$corder_id=$row->corder_id;
							$array=array($corder_index,$corder_id);
							array_push($push_array,$array);
					}
					break;
		}
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
