<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	$push_array=array();
	switch($condition)
	{
		case 'Load_Intend_All':
		{   
					$push_array=array("Load_Intend_All");
					$QRY = pg_query($conn,"SELECT  intend_index,intend_id, intend_date, app_status,status
									FROM counter.refund_intend_m where intend_index =  $id");
					
					if($row =  pg_fetch_object($QRY))
					{
							$intend_index  = $row -> intend_index;
							$intend_id = $row -> intend_id;
							$intend_date =  getdisplaydate($row -> intend_date);
							$app_status  = $row ->app_status;
							$statusnew=$row ->status;
							$array = array ($intend_index,$intend_id , $intend_date ,$app_status,$statusnew );
							array_push($push_array,$array);
					}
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
							$stock=getAfield($conn,"qty_in-qty_out","counter.refund_stock","where product_index='$product_index' and batch_id='$batch_id' and sr='$sr'");
							if($app_status==3) $stock=$stock+$quantity;
							else
							$stock=$stock;
							$array=array($product_index,$product,$ptype,$batch_id,$sr,$expiry_date, $quantity,$stock);
							array_push($push_array,$array);
					}
					break;
		}
		
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
