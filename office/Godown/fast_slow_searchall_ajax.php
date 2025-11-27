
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
	
	$from_date=date("d/m/Y", strtotime("-1 month"));
	 $to_date=date('d/m/Y');
	$dbfrmdate = getdbdate($from_date); 
	$dbtodate = getdbdate($to_date);
	
	switch($condition)
	{
		case 'LOAD_ALLPRODUCTS':
		{  
					$push_array=array("LOAD_ALLPRODUCTS");
					array_push($push_array,$row_id);
					///$QRY="select * from parameter.product_m where comp_index in(select comp_index from parameter.supplier_d where sup_id='$sup_id') order by description asc";
					 
	                if($id==1)
					{
					$QRY="select product_index,batch_id,mrp,sum(quantity) as total from counter.sales_d where DATE(created) >'$dbfrmdate' and  DATE(created) < '$dbtodate' group by product_index,batch_id,mrp order by  total asc ";
					}
					 if($id==2)
					{
					$QRY="select product_index,batch_id,mrp,sum(quantity) as total from counter.sales_d where DATE(created) >'$dbfrmdate' and  DATE(created) < '$dbtodate' group by product_index,batch_id,mrp order by  total desc ";
					}
					$execQRY = pg_query($conn,$QRY);
					
					while($rows=pg_fetch_object($execQRY))
					{
						$product_index=$rows->product_index; 
						$desc=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
							/*if($desc)
								{
								  $desc1=$desc1.$desc.",";
								}
						 $desc=$desc.",";*/
						$batch_id=$rows->batch_id; 
						$sr=$rows->mrp; 
						$sale_qty=$rows->total; 
						$sale_qty=$sale_qty;
						
						
						$array=array($product_index,$desc,$batch_id,$sr,$sale_qty);
						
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

