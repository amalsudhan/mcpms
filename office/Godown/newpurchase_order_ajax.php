
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	$extra=0;
	$extra=$_GET['extra_data'];
	$row_id =$_SESSION['row_id'];
	$sup_id=$_GET['sup_id'];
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
					$extra=strtolower($extra);
					//$QRY="SELECT * from parameter.product_m where description='$extra'";
					//$QRY="SELECT * from parameter.product_m where lower(description) like '$extra%'";
					//$QRY="SELECT * from parameter.product_m where comp_index in(select comp_index from parameter.supplier_d where sup_id='$sup_id') and lower(description) like '$extra%'";
					$QRY="SELECT * from parameter.product_m where comp_index in(select comp_index from parameter.supplier_d where sup_id='$sup_id')";
					if($id==1)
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
					else if($id ==4) /////////Mfr////////////
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(comp_id) like lower('$extra%'))";
					}
					else 
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(description) like lower('$extra%'))";
					}
					$execQRY = pg_query($conn,$QRY);
					while($rows=pg_fetch_object($execQRY))
					{
						$product_indx=$rows->product_index;
						$descrptn=$rows->description;
						$product_name=$descrptn."-".$product_indx."-".$ptype."(Company :".$comp_id.")";
						$ptype=$rows->ptype;
						$comp_id=$rows->comp_id;
						$case_qty=$rows->case_qty;
						//$month_req=$rows->month_req;
						$month_req=get_month_req($product_indx);
						//$invoice_indx=get_invoice($sup_index,$product_indx);
						if($product_indx)
						{
							$qry="select max(invoice_index) as totl from godown.purchase_invoice_d where product_index='$product_indx' ";
							$rslt=pg_query($conn,$qry);
							$row=pg_fetch_array($rslt);
							$invoice_indx=$row['totl'];
							$cstock=get_Counter_stock_n($conn,$product_indx);
						}
						
						//$cstock=getAfield($conn,"counter_stock","godown.godown_order_d","where product_index=$product_indx");
						if($cstock<0)
							$cstock=0;
							if(!$cstock) $cstock=0;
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
							
							$qntity=getAfield($conn,"qty","godown.purchase_invoice_d","where invoice_index=$invoice_indx and product_index=$product_indx");
							$cr=getAfield($conn,"supplier_rate","godown.purchase_invoice_d","where invoice_index=$invoice_indx and product_index=$product_indx");
							$cost=$cr;
							$dis_inv=getdisplaydate($invoice_dat);
							//if(!$invoice_dat) $dis_inv=0;
							//if(!$invoice_num) $invoice_num=0;
							//if(!$qntity) $qntity=0;
							
						}
						else
						{
						$invoice_num=0;$qntity=0;$dis_inv=0;
						}
									//$array=array($product_index,$product,$ptype,$box,$stock,$monthly,$average,$invoicenum,$invoicedt ,$lastpqty,$cstock);
						$array=array($product_indx,$descrptn,$ptype,$case_qty,$stock,$month_req,$avg_sale,$invoice_num,$dis_inv,$qntity,$cstock,$comp_id,$air_stock);
						
						//$array=array(1,2,3,4,4,5,6,7,8,9,10);
						//$array=array($product_indx,$descrptn,$ptype);
						array_push($push_array,$array);
								
							
						
					}
					break;
		}
		
		default : break ;
	}
		
	echo json_encode($push_array);
	
?>

