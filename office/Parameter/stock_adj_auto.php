
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	//$id=$_GET['id'];
	//$extra=0;
	//$counter_index = $_SESSION['counter_id'];
	$product_index=$_GET['prdct_index'];
	$index=$_GET['stock_index'];
	$counter_index=$_GET['counter'];
	$row_id =$_GET['row_id'];
	//$counter_index = 8;
	$push_array=array();
	$date =date('Y/m/d');
	switch($condition)
	{
		case 'Pdt_details':
		{  			
			if($product_index && $index)			
			{
					$push_array=array("Pdt_details"); 
					array_push($push_array,$row_id); 
					//$QRY="select ptype,comp_id from parameter.product_m where product_index='$product_index' and description='$product_name'";
					$QRY="select description,ptype,comp_id,case_qty from parameter.product_m where product_index='$product_index' and product_index in (select product_index from godown.stock_godown_m where stock_godown_m_index='$index')";
					//array_push($push_array,$QRY);
					$execQRY = pg_query($conn, $QRY);
					while($row=pg_fetch_object($execQRY))
					{
							//$product_index=$row->product_index;
							$ptype=$row->ptype;
							$comp_id=$row->comp_id;
							$description=$row->description;
							$case_qty=$row->case_qty;
							
							$batch=getAfield($conn,"batch_id","godown.stock_godown_m","where stock_godown_m_index='$index'");
							$sel_price=getAfield($conn,"sel_price","godown.stock_godown_m","where stock_godown_m_index='$index'");
							$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index='$index'");
							if($counter_index==1)
							$qty=getAfield($conn,"quantity","godown.stock_godown_m","where stock_godown_m_index='$index'");
							else
							$qty=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where counter_index=$counter_index and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_m where  stock_godown_m_index='$index')");
							$expiry_dateYM=getdisplayexpiry($expiry_date);
							//$rack_id=getAfield($conn,"max(rack_id)","counter.counter_receipt_d","where product_index='$product_index' and batch_id='$batch_id' and sr='$sel_price'"); 
							//if($counter_quantity > 0)
							//if($expiry_date > $date)
							//{
									
							//}
							$array=array($product_index,$comp_id,$ptype,$batch,$qty,$expiry_dateYM,$sel_price);
									
									array_push($push_array,$array);
					 }
					}
					break;
		}
		default : break ;
	}
		
	echo json_encode($push_array);
	
?>

