
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	//$extra=0;
	$extra=$_GET['extra_data'];
	$row_id =$_SESSION['row_id'];
	$counter_index = $_SESSION['counter_id'];
	if(!$counter_index) $counter_index = 8;
	$push_array=array();
	//$date =date('m/Y');
	$date =date('Y-m-d');
	switch($condition)
	{
		case 'PRODUCT_SEARCH':
		{  
					$push_array=array("PRODUCT_SEARCH");
					array_push($push_array,$row_id);
					
					//$QRY="select distinct(product_index),sr,batch_id,expiry_date from counter.counter_receipt_d where product_index is not null";
					$QRY="SELECT stock_godown_m_index , product_index , batch_id ,sel_price , expiry_date ,mrp,case when product_index is not null then 
					
					(SELECT counter_quantity-sales_quantity from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = '$counter_index') end as prod_qty,
					case when stock_godown_m_index is not null then 
					(SELECT description from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as product,
					case when product_index is not null then 
					(SELECT ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index ) end as ptype,
					case when product_index is not null then 
					(SELECT comp_id from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as comp_id
					from godown.stock_godown_m where stock_godown_m_index in 
					(SELECT stock_godown_m_index  from  godown.stock_godown_d where counter_index='$counter_index')";
					
					
					 /////////case of product name////////////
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
					
					$QRY .=" order by product,batch_id";
							
							
					$execQRY = pg_query($conn,$QRY);
					while($row=pg_fetch_object($execQRY))
					{
							$product_indx=$row->product_index;
							$batch_id=trim($row->batch_id);
							
							
							$ptype=$row->ptype;//getAfield($conn,"ptype","parameter.product_m","where product_index='$product_indx'");
							$mfgr=$row->comp_id;//getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_indx'");
							$expiry_date=$row->expiry_date;
							//$sr=0;
							if($product_indx && $batch_id)
							$sr=getAfield($conn,"sel_price","godown.stock_godown_m","where product_index='$product_indx' and batch_id='$batch_id'");
							// $sr=getAfield($conn,"sr","godown.purchase_invoice_d","where product_index='$product_indx' and batch_id='$batch_id'");
							$product=$row->product;
							
							$expiry_dateYM=getdisplayexpiry($row->expiry_date);
							$cntr_stck=$row->prod_qty;//get_Counter_stock($conn,$product_indx,$batch_id,$sr); 
							if($cntr_stck<0)
							$cntr_stck=0;
							if($cntr_stck>0)
							{
							//$array=array($product_indx,$descrptn,$ptype,$comp_id,$batch_id,$expiry_dateYM,$cntr_stck);
							$array=array($product_indx,$product,$ptype,$mfgr,$sr,$batch_id,$expiry_dateYM,$cntr_stck);
							array_push($push_array,$array);
							}
							
						
					}
					break;
		}
		
		default : break ;
	}
		
	echo json_encode($push_array);
	
?>

