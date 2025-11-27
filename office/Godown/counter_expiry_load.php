<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$product_index=$_GET['prdct_index'];
	$stock=$_GET['stock_index'];
	$rowid=$_GET['rowid'];
	$counter_index = $_SESSION['counter_id'];
	if(!$counter_index) $counter_index = 8;
	$push_array=array();
	$date =date('Y/m/d');
	
	$QRY="select description,ptype,comp_id from parameter.product_m where product_index in 
		 (select product_index from godown.stock_godown_m where stock_godown_m_index='$stock')";
					
	$execQRY = pg_query($conn, $QRY);
	while($row=pg_fetch_object($execQRY))
	{
		$ptype=$row->ptype;
		$comp_id=$row->comp_id;
		$description=$row->description;
	  $qry2=pg_query($conn,"select batch_id,expiry_date,packet,cr,quantity from godown.stock_godown_m where stock_godown_m_index='$stock'");
	 while($rows=pg_fetch_object($qry2))
	 {
		$counter_quantity=$rows->quantity;
		$batch_id=$rows->batch_id;
		$batch_id=trim($batch_id);
		$expiry_date=$rows->expiry_date;
		$cr=$rows->cr;
		$packet=$rows->packet;
		$mrp1=$rows->mrp;
		$mrp=round(($mrp1/$packet),2);
		$month=date("m",strtotime($expiry_date));
		$year=date("Y",strtotime($expiry_date)); 
		$Exp_month =$month."/".$year; 
	}
	$array=array($rowid,$ptype,$comp_id,$batch_id,$Exp_month,$cr,$counter_quantity,$product_index,$stock);
	array_push($push_array,$array);
  }
	echo json_encode($push_array);
	
?>
