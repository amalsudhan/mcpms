
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$product_index=$_GET['prdct_index'];
	$stock=$_GET['stock_index'];
	//$product_name=$_GET['product_name'];
	$rowid=$_GET['rowid'];
	$counter_index = $_SESSION['counter_id'];
	if(!$counter_index) $counter_index = 8;
	$push_array=array();
	$date =date('Y/m/d');
	
	/*$QRY="select description,ptype,comp_id from parameter.product_m where description='$product_name' and product_index in 
		 (select product_index from godown.stock_godown_m where stock_godown_m_index='$stock')";*/
		 
	$QRY="select description,ptype,comp_id from parameter.product_m where product_index=product_index and product_index in 
		 (select product_index from godown.stock_godown_m where stock_godown_m_index='$stock')";
					
	$execQRY = pg_query($conn, $QRY);
	while($row=pg_fetch_object($execQRY))
	{
		$ptype=$row->ptype;
		$comp_id=$row->comp_id;
		$description=$row->description;
							
	  $qry2=pg_query($conn,"select batch_id,expiry_date,packet,sel_price,mrp,case when stock_godown_m_index is not null then 
		 (select (counter_quantity-sales_quantity) from godown.stock_godown_d where stock_godown_m_index='$stock' and 
		 counter_index='$counter_index') end as counter_quantity from godown.stock_godown_m where stock_godown_m_index='$stock'");
	 while($rows=pg_fetch_object($qry2))
	 {
		$counter_quantity=$rows->counter_quantity;
		$batch_id=$rows->batch_id;
		$batch_id=trim($batch_id);
		$expiry_date=$rows->expiry_date;
		$sel_price=$rows->sel_price;
		$packet=$rows->packet;
		$mrp1=$rows->mrp;
		$mrp=round(($mrp1/$packet),2);
		$month=date("m",strtotime($expiry_date));
		$year=date("Y",strtotime($expiry_date)); 
		$Exp_month =$month."/".$year; 
	}
	$array=array($rowid,$ptype,$comp_id,$batch_id,$Exp_month,$sel_price,$counter_quantity);
	array_push($push_array,$array);
  }
	echo json_encode($push_array);
	
?>

