<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$term = trim($_GET['term']); 
	$sup_id=$_REQUEST['supplier_id'];
	$fn =	$_REQUEST['order_index'];
	
	//$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
	//$comp_index=getAfield($conn,"comp_index","parameter.supplier_d","where sup_index='102'");
	if($term)
	{
		$strup = strtoupper($term);
		$strlw = strtolower($term);
		$strfir = ucfirst($term); 
		$return_arr = array();
		
		//$SQR=pg_query($conn,"select description,ptype,product_index,comp_id from parameter.product_m where(description like '$strup%' or description like '$strlw%' or description like '$strfir%') and comp_index in 
		//(select comp_index from parameter.supplier_d where sup_index=$sup_index)");
		$SQR=pg_query($conn,"select * from parameter.product_m where (description like '$strup%' or description like '$strlw%' or description like '$strfir%') and product_index in
			(select distinct(product_index) from godown.godown_order_d where order_index='$fn')");
		if($SQR)
		{
			//$return_arr[0]="--Already Existed--";
			$i=0;
			while($rows=pg_fetch_object($SQR))
			{
				//$valu=$rows->description;
				$product_index=$rows->product_index;
				$description=$rows->description;
				$ptype=$rows->ptype;
				$comp_id=$rows->comp_id;
				$descriptionnew=$description.'-'.$ptype;
				$quantity_ordered=getAfield($conn,"quantity","godown.godown_order_d","where product_index='$product_index' and order_index='$fn'");
				$pack_qty=getAfield($conn,"pack","godown.purchase_invoice_d","where order_index='$fn' and product_index = $product_index ");
				$quantity_recvd=getAfield($conn,"sum(qty)","godown.purchase_invoice_d","where order_index='$fn' and product_index = $product_index ");
				$totquantity_recvd=$quantity_recvd*$pack_qty;
				$balance_qty=$quantity_ordered - $totquantity_recvd;
				
				//$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
				//$valu=$description."-".$product_index."-".$ptype."(Company :".$comp_id.")"."/".$fn;
				//$prod_order_index=$product_index.",".$fn;
				//$return_arr[$i]=trim($valu);
				
				if($balance_qty>0)
				{
				$prod_ord_index=$product_index.",".$fn;
				$tempArray = array(
                 'id' => $prod_ord_index,
                'value' => $descriptionnew
           			 );
           		 $results[] = $tempArray;
				}
				$i++;
			}
			
			 echo json_encode($results);
			
		}
	}
?>