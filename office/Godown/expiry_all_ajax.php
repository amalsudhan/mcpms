
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =$_GET['condition'];
	$id=$_GET['id'];
	$row_id =$_SESSION['row_id'];
	//$counter_index = $_SESSION['counter_id'];
	$counter_index = 8;
	$push_array=array();
	//$date =date('m/Y');
	$date =date('Y/m/d');
	$seltype=$_GET['seltype'];
	switch($condition)
	{
		case 'LOAD_ALLPRODUCTS':
		{  
					$push_array=array("LOAD_ALLPRODUCTS");
					array_push($push_array,$row_id);
					if($seltype=='E')
					{
						$end_dt = date('Y-m-d', strtotime('+3 month')); //changed 1 month to 3 month
						//echo $date;
						$Qry="SELECT *
								  FROM godown.stock_godown_m where quantity>0 and expiry_date<='$end_dt' order by expiry_date asc";
					
					}
					else
					{
					$Qry="SELECT *
								  FROM godown.stock_godown_m where quantity>0 and expiry_date>='$date'order by product_index asc";
					}
					//echo $Qry;
					$qury_row=pg_query($conn,$Qry);
					while($rows=pg_fetch_object($qury_row))
					{
						$batch_id=$rows->batch_id;
						$product_index=$rows->product_index;
						
						$product_name=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
						$product_type=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
						$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
						$expiry_date=getdisplaydate($rows->expiry_date);
						$sel_price=$rows->sel_price;
						$quantity=$rows->quantity;
						$cr=$rows->cr;
						$array=array($product_index,$product_name,$product_type,$batch_id,$expiry_date,$cr,$quantity,$cr,$comp_id);
						array_push($push_array,$array);
								
						
					}
					break;
		}
		
		default : break ;
	}
		
	echo json_encode($push_array);
		
?>

