
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =$_GET['condition'];
	$id=$_GET['id'];
	$extra=0;
	$extra=$_GET['extra_data'];
	$row_id =$_SESSION['row_id'];
	//$counter_index = $_SESSION['counter_id'];
	$counter_index = 8;
	$push_array=array();
	//$date =date('m/Y');
	$date =date('Y/m/d');
	$sup_id=$_GET['sup_id'];
	switch($condition)
	{
		case 'LOAD_ALLPRODUCTS':
		{  
					$push_array=array("LOAD_ALLPRODUCTS");
					array_push($push_array,$row_id);
					$QRY="select * from parameter.product_m where comp_index in(select comp_index from parameter.supplier_d where sup_id='$sup_id') order by description asc";
					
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
						if($product_indx)
						{
							$qry="select max(invoice_index) as totl from godown.purchase_invoice_d where product_index='$product_indx' ";
							$rslt=pg_query($conn,$qry);
							$row=pg_fetch_array($rslt);
							$invoice_indx=$row['totl'];
							
							
							/*$qryq="select sum(counter_quantity) as cntr_qty from godown.stock_godown_d where stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_m where product_index='$product_indx')";
							$rsltq=pg_query($conn,$qryq);
							
							if($rowq=pg_fetch_array($rsltq))
							{
							$qty_purchase=$rowq['cntr_qty'];
							
							}
							$qry_issu="select sum(quantity) as issue from counter.sales_d where product_index='$product_indx'";
							$rslt_issu=pg_query($conn,$qry_issu);
							if($rowss=pg_fetch_array($rslt_issu))
							{
							$qty_issu=$rowss['issue'];
							
							}
							if(!$qty_issu) $qty_issu=0;
						   $blance_qty=$qty_purchase-$qty_issu;*/
						   $cstock=get_Counter_stock_n($conn,$product_indx);
						}
						
						//$cstock=0;
						
						
						//$invoice_indx=get_invoice($sup_index,$product_indx);
						//$cstock=0;
						//$cstock=$blance_qty;//get_Counter_stock_n($conn,$product_indx);
						//$cstock=getAfield($conn,"counter_stock","godown.godown_order_d","where product_index=$product_indx");
						if(!$cstock) $cstock=0;
							
						$stock=get_godown_stock($product_indx);
						if(!$stock) $stock=0;
							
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
						$invoice_num=0;$dis_inv=0;$qntity=0;
						}
						
									//$array=array($product_index,$product,$ptype,$box,$stock,$monthly,$average,$invoicenum,$invoicedt ,$lastpqty,$cstock);
						$array=array($product_indx,$descrptn,$ptype,$case_qty,$stock,$month_req,$avg_sale,$invoice_num,$dis_inv,$qntity,$cstock,$comp_id);
						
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

