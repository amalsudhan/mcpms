<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =$_GET['condition'];
	$id=$_GET['id'];
	$row_id =$_SESSION['row_id'];
	$counter_index = $_SESSION['counter_id'];
	//$counter_index = 8;
	$push_array=array();
	//$date =date('m/Y');
	$date =date('Y/m/d');
	$seltype=$_GET['seltype'];
	$curnt_date=date('d/m/Y');
	$db_cur=getdbdate($curnt_date);
	$counter_indx=$_SESSION['counter_id'];
	
	if(!$counter_index) $counter_index=8;
	switch($condition)
	{
		case 'LOAD_ALLPRODUCTS':
		{  
					$push_array=array("LOAD_ALLPRODUCTS");
					array_push($push_array,$row_id);
					/*$sqlselect="select * from godown.stock_godown_m where expiry_date >='$db_cur' and quantity>0 and product_index 
					in(select product_index from parameter.product_m where product_index is not null order by comp_id ) ";*/
					$QRY="select a.batch_id,a.product_index,a.sel_price,a.expiry_date,a.stock_godown_m_index,b.comp_id,b.description,b.ptype,b.comp_id,b.case_qty from godown.stock_godown_m a,parameter.product_m b where a.expiry_date >='$db_cur' and a.quantity>0 and a.product_index=b.product_index";
					if($id==1)
					{
							$QRY.= " and a.product_index in (select product_index from parameter.product_m where lower(description) like lower('$extra%'))";
					}
					else if($id ==2) /////////case of chemical name////////////
					{
							$QRY.= " and a.product_index in (select product_index from parameter.product_m where lower(chemical_name) like lower('%$extra%'))";
					}
					else if($id ==3) /////////case of type////////////
					{
							$QRY.= " and a.product_index in (select product_index from parameter.product_m where lower(ptype) like lower('$extra%'))";
					}
					else if($id ==4) /////////Mfr////////////
					{
							$QRY.= " and a.product_index in (select product_index from parameter.product_m where lower(comp_id) like lower('$extra%'))";
					}
					else 
					{
							$QRY.= " and a.product_index in (select product_index from parameter.product_m where lower(description) like lower('$extra%'))";
					}
					$QRY .=" order by (b.comp_id,b.description)";
					/*$sqlselect="select batch_id,godow.product_index,sel_price from godown.stock_godown_m as godow
					join
					parameter.product_m as prd on prd.product_index=godow.product_index where godow.expiry_date>='$db_cur' and godow.quantity>0 order by prd.description limit 500";*/
					$qury_row=pg_query($conn,$QRY);
					while($rows=pg_fetch_object($qury_row))
					{
						$batch_id=trim($rows->batch_id);
						$product_index=$rows->product_index;
						$sr=$rows->sel_price;
						$expiry_date=$rows->expiry_date;
						$stockindex=$rows->stock_godown_m_index;
						
						  $product_name=$rows->description;
						  $ptype=$rows->ptype;
						  $comp_id=$rows->comp_id;
						  $case_qty=$rows->case_qty;
						  $quantity=$row->quantity;
						  
						//}
						if($expiry_date) $dis_expire=getdisplaydate($expiry_date); else $dis_expire="";
						$product_name=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
						
						//$qry="select counter_quantity,sales_quantity from godown.stock_godown_d where stock_godown_m_index=$stockindex and counter_index=12";
						// where stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_m where product_index='$product_indx' and batch_id='$batch_id' and sel_price=$sr )";
						//$rslt=pg_query($conn,$qry);
						//$row=pg_fetch_array($rslt);
						//$qty_purchase=$row['counter_quantity'];
						//$qty_issu=$row['sales_quantity'];
						//$blance_qty=$qty_purchase-$qty_issu;							
						$blance_qty=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where counter_index=$counter_index and stock_godown_m_index=$stockindex");

						
						
						
						//$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
						//$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
						//$case_qty=getAfield($conn,"case_qty","parameter.product_m","where product_index='$product_index'");
						//$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where batch_id='$batch_id' and product_index='$product_index'");
						//$sr=getAfield($conn,"sr","godown.stock_godown_m","where batch_id='$batch_id' and product_index='$product_index'");
						
						//$dis_expire="2016-12-11";
						$cntr_stck=$blance_qty;//get_Counter_stock($conn,$product_index,$batch_id,$sr);
						if($cntr_stck<0)
						$cntr_stck=0;
						//$array=array($product_index,$product_name,$batch_id,$comp_id,$ptype,$case_qty,$cntr_stck);
						$array=array($product_index,$product_name,$ptype,$comp_id,$case_qty,$batch_id,$dis_expire,$cntr_stck,$counter_index);
						array_push($push_array,$array);
												
					}
					break;
		}
		
		default : break ;
	}
		
	echo json_encode($push_array);
		
?>