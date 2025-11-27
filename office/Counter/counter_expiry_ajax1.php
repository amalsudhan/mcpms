
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	//$id=$_GET['id'];
	//$extra=0;
	//$counter_index = $_SESSION['counter_id'];
	$product_index=$_GET['prdct_index'];
	$index=$_GET['stock_index'];
	$counter_index=$_GET['counter'];
	$row_id =$_GET['row_id'];
	//$counter_index = 8;
	$push_array=array();
	$date =date('Y/m/d');
	switch($condition)
	{
		case 'Pdt_details':
		{  						
					$push_array=array("Pdt_details"); 
					array_push($push_array,$row_id); 
					//$QRY="select ptype,comp_id from parameter.product_m where product_index='$product_index' and description='$product_name'";
					$QRY="select description,ptype,comp_id from parameter.product_m where product_index='$product_index' and product_index in (select product_index from godown.stock_godown_m where stock_godown_m_index='$index')";
					//array_push($push_array,$QRY);
					$execQRY = pg_query($conn, $QRY);
					while($row=pg_fetch_object($execQRY))
					{
							//$product_index=$row->product_index;
							$ptype=$row->ptype;
							$comp_id=$row->comp_id;
							$description=$row->description;
							$case_qty=$row->case_qty;
							//$stock_godown_m_index = getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index ='$product_index'");
							$qry2=pg_query($conn,"select batch_id,expiry_date,packet,cr,mrp, case when stock_godown_m_index is not null then 
							(select (counter_quantity-sales_quantity) from godown.stock_godown_d where stock_godown_m_index='$index' and counter_index='$counter_index') 
							end as counter_quantity,case when stock_godown_m_index is not null then 
							(select rack_name from parameter.rack_details where rack_id in (select rack_id from godown.stock_godown_d where stock_godown_m_index='$index' and counter_index='$counter_index')) 
							end as rack_id from godown.stock_godown_m where stock_godown_m_index='$index'");
							while($rows=pg_fetch_object($qry2))
							{
							$rack_id=$rows->rack_id;
							if(!$rack_id) $rack_id="";
							$counter_quantity=$rows->counter_quantity;
							$batch_id=$rows->batch_id;
							$batch_id=trim($batch_id);
							$expiry_date=$rows->expiry_date;
							$cr=$rows->cr;
							$packet=$rows->packet;
							$mrp1=$rows->mrp;
							$mrp=round(($mrp1/$packet),2);
							$month = date("m",strtotime($expiry_date));
							$year = date("Y",strtotime($expiry_date)); 
							$Exp_month =$month."/".$year; 
							}
							$array=array($product_index,$ptype,$comp_id,$batch_id,$Exp_month,$counter_quantity,$cr);
									
							array_push($push_array,$array);
					 }
					
					break;
		}
		default : break ;
	}
		
	echo json_encode($push_array);
	
?>

