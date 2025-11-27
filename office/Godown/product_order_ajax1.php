
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	$extra=0;
	$extra=$_GET['extra_data'];
	$row_id =$_SESSION['row_id'];
	$sup_index=$_GET['sup_index']
	//$counter_index = $_SESSION['counter_id'];
	$counter_index = 8;
	$push_array=array();
	//$date =date('m/Y');
	$date =date('Y/m/d');
	switch($condition)
	{
		case 'PRODUCT_SEARCH':
		{  
					$push_array=array("PRODUCT_SEARCH");
					array_push($push_array,$row_id);
					$QRY=="select * from parameter.product_m where(description like lower('$extra%')) and comp_index in 
					(select comp_index from parameter.supplier_d where sup_index=$sup_index)";
					//array_push($push_array,$QRY);
					 /////////case of product name////////////
					/*if($id == 1)
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(description) like lower('$extra%'))";
					}
					else if($id ==2) /////////case of chemical name////////////
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(chemical_name) like lower('%$extra%'))";
					}
					else if($id ==3) /////////case of type////////////
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(ptype) like lower('$extra%'))";
					}
					else if($id ==4) /////////case of mfgr////////////
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(comp_id) like lower('$extra%'))";
					}
					else if($id ==4) /////////case of mfgr////////////
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(comp_id) like lower('$extra%'))";
					}
					else if($id ==5) /////////case of costly////////////
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(cast(costly as string)) like lower('$extra%'))";
					}*/
					$qury_row=pg_query($conn,$QRY);
					while($rows=pg_fetch_object($qury_row))
					{
						$month=array();
						$product_indx=$rows->product_index;
						$descrptn=$rows->description;
						$product_name=$descrptn."-".$product_indx."-".$ptype."(Company :".$comp_id.")";
						$ptype=$rows->ptype;
						$comp_id=$rows->comp_id;
						$case_qty=$rows->case_qty;
						$month_req=$rows->month_req;
						$invoice_indx=get_invoice($sup_index,$product_indx);
						$cstock=get_Counter_stock_n($conn,$product_indx);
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
							
						}
												
						$array=array($product_indx,$product_name,$ptype,$case_qty,$stock,$month_req,$avg_sale,$invoice_num,$invoice_dat,$qntity,$cstock);
						array_push($push_array,$array);
							
						
						/*if($color=="#C0D5DA")
						{
							$color="#A6B9D0";
						}
						else
						{
							$color="#C0D5DA";
						}*/
					}
					break;
		}
		
		default : break ;
	}
		
	echo json_encode($push_array);
	
?>

