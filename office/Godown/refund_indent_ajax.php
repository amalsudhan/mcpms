<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	$push_array=array();
	switch($condition)
	{
		case 'Load_Refund_Intend_All':
		{   
					$push_array=array("Load_Refund_Intend_All");
					$QRY = pg_query($conn, "SELECT receipt_index, receipt_id, receipt_date, intend_id,  intend_index
									FROM godown.godown_receipt_m where receipt_index = $id ");
					if($row=pg_fetch_object($QRY))
					{
							$receipt_index=$row->receipt_index;
							$receipt_id=$row->receipt_id;
							$receipt_date=getdisplaydate($row->receipt_date);
							$intend_id=$row->intend_id;
							$intend_index=$row->intend_index;
							$array=array($receipt_index,$receipt_id,$receipt_date,$intend_index);
							array_push($push_array,$array);
					}
					
					$QRY = pg_query($conn, "SELECT  product_index, 
									case when product_index is not null then (select description from parameter.product_m where product_index = godown.godown_receipt_d.product_index) end as product,
									case when product_index is not null then (select ptype from parameter.product_m where product_index = godown.godown_receipt_d.product_index) end as ptype,
									 batch_id, sr, expiry_date, qty
									FROM godown.godown_receipt_d where receipt_index = $id "); 
					while($row=pg_fetch_object($QRY))
					{
							$product_index=$row->product_index;
							$product=$row->product;
							$ptype=$row->ptype;
							$batch_id=trim($row->batch_id);
							$sr=$row->sr;
							$expiry_date=getdisplayexpiry($row->expiry_date);
							$qty = $row ->qty;
							$array=array($product_index,$product,$ptype,$batch_id,$sr,$expiry_date, $qty);
							array_push($push_array,$array);
					}
					break;
		}
		case 'LoadProducts':
		{   
					$push_array=array("LoadProducts");
					$QRY = pg_query($conn, "SELECT    product_index,  
									case when product_index is not null then ( select description from parameter.product_m where product_index = counter.refund_intend_d.product_index ) end as product,
									case when product_index is not null then ( select ptype from parameter.product_m where product_index = counter.refund_intend_d.product_index ) end as ptype,
									batch_id, sr, expiry_date, quantity
									FROM counter.refund_intend_d where intend_index = $id order by listorder asc");
					while($row=pg_fetch_object($QRY))
					{
							$product_index=$row->product_index;
							$product=$row->product;
							$ptype=$row->ptype;
							$batch_id=$row->batch_id;
							$sr=$row->sr;
							$expiry_date=getdisplayexpiry($row->expiry_date);
							$quantity = $row ->quantity;
							$array=array($product_index,$product,$ptype,$batch_id,$sr,$expiry_date, $quantity);
							array_push($push_array,$array);
					}
					break;
		}
		
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
