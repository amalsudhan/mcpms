<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	
	$push_array=array();
	$curdate=date('Y-m-d');
	switch($condition)
	{
		case 'Load_product':
		{   
					$push_array=array("Load_product");
					
					$chkQRY=pg_query($conn,"SELECT * FROM godown.godown_order_d where order_index=$id and product_index not in
					(SELECT product_index FROM godown.purchase_invoice_d where order_index=$id)");
				   
					while($row_s=pg_fetch_object($chkQRY))
					{
						$order_dep_index=$row_s->order_dep_index;
						$product_index=$row_s->product_index;
						$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
						$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
						$company=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
						$case_qty=getAfield($conn,"case_qty","parameter.product_m","where product_index='$product_index'");
						//$product_display=$description."(Company :".$company.")";
						$product_display=$description.",".$product_index.",".$ptype."(Company :".$company.")";
						$quantity=$row_s->quantity;
						$boxes=$quantity/$case_qty;
						$required=$row_s->required;
						$avg=$row_s->avg;
						$stock=$row_s->stock;
						$invoiceno=$row_s->invoiceno;
						$invoice_date=$row_s->invoice_date;
						if($invoice_date)
						$dis_invoice=getdisplaydate($invoice_date);
						$lp_qty=$row_s->lp_qty;
						$avgcr=$row_s->avgcr;
						//$cstock=get_Counter_stock($conn,$product_index);
						$cstock=$row_s->counter_stock;
						$air_stock=get_air_stock($product_index);
						
						if($air_stock<0)
						$air_stock=0;
							$array=array($product_index,$quantity,$required,$avg,$stock,$invoiceno,$dis_invoice,$lp_qty,$avgcr,$cstock,$ptype,$case_qty,$boxes,$order_dep_index,$product_display,$air_stock);
							array_push($push_array,$array);
					}
					break;
		}
		
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
