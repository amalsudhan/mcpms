<?php
    include("../Functions/commonfns.php");
	

	$conn = dbconnect();
	$lopp =	$_GET['funct'];
	$product_indx = $_GET['dat'];
	$suppler_id = $_GET['suppl'];
	$date =date('Y-m-d');
	 // echo $product_indx;
	if($lopp && $product_indx && $suppler_id)
	{ 
		$suppler_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$suppler_id'");
		$SQR=pg_query($conn,"select * from parameter.product_m where product_index=$product_indx");
		if($SQR)
		{
			$month=array();
			if($rows=pg_fetch_object($SQR))
			{
				$product_indx=$rows->product_index;
				$product_id=$rows->product_id;
				$desc=$rows->description;
				$ptype=$rows->ptype;
				$case_qty=$rows->case_qty;
				$hsn_code=$rows->hsn_code;
				//$month_req=$rows->month_req;
				$month_req=get_month_req($product_indx);
				$invoice_indx=get_invoice($suppler_index,$product_indx);
				//$invoice_all=get_invoiceall($conn,$suppler_index,$product_indx);
				/*$invoice_arr=explode('`~@~`',$invoice_all);
				$invoice_indx=$invoice_arr[0];
				$invoice_num=$invoice_arr[1];
				$invoice_dat=$invoice_arr[2];
				$dis_inv=getdisplaydate($invoice_dat);*/
				$cstock=get_Counter_stock_n($conn,$product_indx);
				
	
				if($cstock<0)
					$cstock=0;
				$stock=get_godown_stock($product_indx);
				if($stock<0)
					$stock=0;
				$air_stock=get_air_stock($product_indx);
				if($air_stock<0)
					$air_stock=0;
				$avg_sale=get_avg_Sale($product_indx);
				$avg_sale=round($avg_sale);
				if($invoice_indx)
				{
					$invoice_num=getAfield($conn,"invoiceno","godown.purchase_invoice_m","where invoice_index=$invoice_indx");
					$invoice_dat=getAfield($conn,"invoice_date","godown.purchase_invoice_m","where invoice_index=$invoice_indx");
					$rec_dat=getAfield($conn,"rec_date","godown.purchase_invoice_m","where invoice_index=$invoice_indx");
					$qntity1=getAfield($conn,"qty","godown.purchase_invoice_d","where invoice_index=$invoice_indx and product_index=$product_indx");
					$pack=getAfield($conn,"pack","godown.purchase_invoice_d","where invoice_index=$invoice_indx and product_index=$product_indx");
					$qntity=$qntity1 * $pack;
					$cr=getAfield($conn,"supplier_rate","godown.purchase_invoice_d","where invoice_index=$invoice_indx and product_index=$product_indx");
					$cost=$cr;
					$dis_inv=getdisplaydate($invoice_dat);
					$rec_dat=getdisplaydate($rec_dat);
					
				}
			}
			
		}
		print("$lopp|~%|~$ptype|~%|~$case_qty|~%|~$invoice_num|~%|~$dis_inv|~%|~$month_req|~%|~$avg_sale|~%|~$qntity|~%|~$cost|~%|~$stock|~%|~$cstock|~%|~$desc|~%|~$air_stock|~%|~$hsn_code|~%|~$rec_dat");
	}
	
	
	
?>
