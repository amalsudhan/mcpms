<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Godown/newpurchase_order_ajax.js");
	$conn=dbconnect();
	$condition =$_GET['condition'];
	$row_id =$_SESSION['row_id'];
	//$row_id =$_SESSION['row_id'];
	$sup_id=$_GET['sup_id'];
	
				switch($condition)
				{
					case 'LOAD_ALLPRODUCTS':
					{  
					
					$QRY="select * from parameter.product_m where comp_index in(select comp_index from parameter.supplier_d where sup_id='$sup_id')";
					
					$execQRY = pg_query($conn,$QRY);
					while($rows=pg_fetch_object($execQRY))
					{
						$product_indx=$rows->product_index;
						$descrptn=$rows->description;
						$product_name=$descrptn."-".$product_indx."-".$ptype."(Company :".$comp_id.")";
						$ptype=$rows->ptype;
						$comp_id=$rows->comp_id;
						$case_qty=$rows->case_qty;
						$month_req=$rows->month_req;
						$invoice_indx=get_invoice($sup_index,$product_indx);
						$cstock=get_Counter_stock_n($conn,$product_indx);
						//$cstock=getAfield($conn,"counter_stock","godown.godown_order_d","where product_index=$product_indx");
						if($cstock<0)
							$cstock=0;
						$stock=get_godown_stock($product_indx);
						if($stock<0)
							$stock=0;
						$avg_sale=get_avg_Sale($product_indx);
						$avg_sale=round($avg_sale);
						if($invoice_indx)
						{
							$invoice_num=getAfield($conn,"invoiceno","godown.purchase_invoice_m","where invoice_index=$invoice_indx");
							$invoice_dat=getAfield($conn,"invoice_date","godown.purchase_invoice_m","where invoice_index=$invoice_indx");
							
							$qntity=getAfield($conn,"qty","godown.purchase_invoice_d","where invoice_index=$invoice_indx and product_index=$product_indx");
							$cr=getAfield($conn,"supplier_rate","godown.purchase_invoice_d","where invoice_index=$invoice_indx and product_index=$product_indx");
							$cost=$cr;
							$dis_inv=getdisplaydate($invoice_dat);
							if(!$invoice_dat) $dis_inv=0;
							if(!$invoice_num) $invoice_num=0;
							if(!$qntity) $qntity=0;
							
						}
					
				}
				print("$condition|@|$product_indx|~%|~$descrptn");
				//print("$GloId|@|$product_indx|~%|~$descrptn|~%|~$comp_index|~%|~$carrier|~%|~$address|~%|~$city|~%|~$state_id|~%|~$freight|~%|~$despatch_date|~%|~$received_date|~%|~$billno|~%|~$value|~%|~$packages|~%|~$topay");
				break;
		}
		
		default : break ;
	}
	echo json_encode($push_array);
?>