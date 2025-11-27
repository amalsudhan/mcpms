
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$extra=$_GET['term'];
	$counter_index = $_SESSION['counter_id'];
	if(!$counter_index) $counter_index = 8;
	$push_array=array();
	$date =date('Y-m-d');
	
	$QRY="SELECT stock_godown_m_index , product_index , batch_id ,sel_price , expiry_date ,mrp,case when product_index is not null
	 then (SELECT counter_quantity-sales_quantity from godown.stock_godown_d where stock_godown_m_index = 
	 godown.stock_godown_m.stock_godown_m_index and counter_index = '$counter_index') end as prod_qty,
	 case when stock_godown_m_index is not null then 
	(SELECT description from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as product,
	 case when product_index is not null then 
	(SELECT ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index ) end as ptype,
	 case when product_index is not null then 
	(SELECT comp_id from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as comp_id
	 from godown.stock_godown_m where stock_godown_m_index in 
	 (SELECT stock_godown_m_index  from  godown.stock_godown_d where counter_index='$counter_index')
	 and product_index in (select product_index from parameter.product_m where lower(description) like lower('$extra%'))
	";
					
	 $execQRY = pg_query($conn,$QRY);
	 $i=0;
	 while($row=pg_fetch_object($execQRY))
	 {
	 		$batch_id=$row->batch_id;
			$product1=$row->product;
			$product_indx=$row->product_index;
			$type=$row->ptype;
			$mfgr=$row->comp_id;			
			$expiry_date=$row->expiry_date;
			$month = date("m",strtotime($expiry_date));
				$year = date("Y",strtotime($expiry_date)); 
				$Exp_month =$month."/".$year; 
			$stockindex=$row->stock_godown_m_index;
			$expiry_dateYM=getdisplayexpiry($row->expiry_date);
			$cntr_stck=$row->prod_qty;//get_Counter_stock($conn,$product_indx,$batch_id,$sr); 
			$product=$product1.'***'.$type.'***'.$mfgr.'***'.$batch_id.'***'.$Exp_month.'****'.$cntr_stck;
			if($cntr_stck<0)
			$cntr_stck=0;
			if($expiry_date>$date && $cntr_stck>0)
			{
			  $tempArray = array('value' => $product,'id'=>$product_indx,'id1'=>$stockindex);
			  $results[]=$tempArray;
			}
			  $i++;
			
	 }
		
	echo json_encode($results);
	
?>

