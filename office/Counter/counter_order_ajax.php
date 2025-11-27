<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	$extra=0;
	$extra=$_GET['extra_data'];
	$row_id =$_SESSION['row_id'];
/*	$counter_index = $_SESSION['counter_id'];
	if(!$counter_index) $counter_index = 8;
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;
	*/
	$counter_index = $_SESSION['counter_id'];
	//if(!$counter_index) $counter_index = 8;
	//if($UsrOffiId==3)
	//{
		//$counter_index=$_SESSION['counter_id'];
		
	//}
	if($counter_index)
	$counter_index=$counter_index;
	else
	$counter_index=8;
	$push_array=array();
	//$date =date('m/Y');
	$date =date('Y-m-d');
	switch($condition)
	{
		case 'PRODUCT_SEARCH':
		{  
					$push_array=array("PRODUCT_SEARCH");
					array_push($push_array,$row_id);
					
					
					/*$QRY="SELECT stock_godown_m_index , product_index , batch_id ,sel_price , expiry_date ,mrp,";
					$QRY.=" case when stock_godown_m_index is not null then ";
					$QRY.=" (SELECT counter_quantity-sales_quantity from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = '$counter_index') end as prod_qty,";
					$QRY.=" case when stock_godown_m_index is not null then ";
					$QRY.=" (SELECT rack_name from parameter.rack_details where rack_id in (select rack_id from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and ";
					$QRY.=" counter_index = '$counter_index')) end as rack_id,";
					$QRY.=" case when product_index is not null then ";
					$QRY.=" (SELECT description from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as product,";
					$QRY.=" case when product_index is not null then ";
					$QRY.=" (SELECT ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index ) end as ptype,";
					$QRY.=" case when product_index is not null then ";
					$QRY.=" (SELECT chemical_name from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as chemical_name,";
					$QRY.=" case when product_index is not null then ";
					//$QRY.=" (SELECT costly from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as costly,";
					//$QRY.=" case when product_index is not null then ";
					$QRY.=" (SELECT comp_id from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as comp_id";
					//$QRY.=" case when product_index is not null then ";
					//$QRY.=" (SELECT narcotic from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as narcotic";
					$QRY.=" from godown.stock_godown_m ";
					$QRY.=" where stock_godown_m_index in ";
					$QRY.=" (SELECT stock_godown_m_index  from  godown.stock_godown_d where counter_index='$counter_index')";*/
					$QRY="SELECT stock_godown_m_index , product_index , batch_id ,sel_price , expiry_date ,mrp , quantity ,";
					$QRY.=" case when stock_godown_m_index is not null then";
					$QRY.=" (SELECT description from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as product,";
					 $QRY.=" case when product_index is not null then";
					$QRY.=" (SELECT ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as ptype,";
					$QRY.=" case when product_index is not null then";
				   $QRY.="  (SELECT comp_id from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as comp_id,";
					$QRY.=" case when product_index is not null then";
				   $QRY.="  (SELECT case_qty from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as case_qty";
				   $QRY.="  from godown.stock_godown_m where product_index is not null";
		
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
					
					$QRY .=" order by product,batch_id asc";
					
					$execQRY = pg_query($conn,$QRY);
							
							
					while($row=pg_fetch_object($execQRY))
					{
							$product_indx=$row->product_index;
							$ptype=$row->ptype;
							if(!$ptype) $ptype="";
							$descrptn=$row->product;
							$comp_id=$row->comp_id;
							$case_qty=$row->case_qty;
							$batch_id=$row->batch_id;
							$expiry_date=$row->expiry_date;
							$sr=$row->sel_price;
							$stockindex=$row->stock_godown_m_index;
							$quantity=$row->quantity;
							/*$order_qty_qry = pg_query($conn, "select qty_ordered from counter.counter_order_d where corder_index in (select max(corder_index) from counter.counter_order_d where product_index='$product_indx')");
				 			 if($ord_qty_row = pg_fetch_object($order_qty_qry)) 
							 $order_qty = $ord_qty_row ->qty_ordered;
							 /*$corder_index=getAfield($conn,"max(corder_index)","counter.counter_order_d"," where product_index='$product_indx'");
							 $order_qty=getAfield($conn,"qty_ordered","counter.counter_order_d"," where corder_index='$corder_index'");*/
							$expiry_dateYM=getdisplayexpiry($row->expiry_date);
						
							
							$cntr_stck=$cqty;
							//$cntr_stck=get_Counter_stock($conn,$product_indx,$batch_id,$sr);
							if($cntr_stck<0)
							$cntr_stck=0;
							if($expiry_date > $date && $quantity >0)
							{
							$qry1="select counter_quantity,sales_quantity from godown.stock_godown_d where stock_godown_m_index=$stockindex and counter_index=$counter_indx";
							// where stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_m where product_index='$product_indx' and batch_id='$batch_id' and sel_price=$sr )";
							$rslt1=pg_query($conn,$qry1);
							$row1=pg_fetch_array($rslt1);
							$qty_purchase=$row1['counter_quantity'];
							$qty_issu=$row1['sales_quantity'];
							//$blance_qty=$qty_purchase-$qty_issu;
							$blance_qty=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where counter_index=$counter_index and stock_godown_m_index=$stockindex");
							$cntr_stck=$blance_qty;
							//$array=array($product_indx,$descrptn,$ptype,$comp_id,$case_qty,$batch_id,$expiry_dateYM,$cntr_stck,$order_qty);
							$array=array($product_indx,$descrptn,$ptype,$comp_id,$case_qty,$batch_id,$expiry_dateYM,$cntr_stck);
							array_push($push_array,$array);
							}
							
						
					}
					break;
		}
		
		default : break ;
	}
		
	echo json_encode($push_array);
	
?>

