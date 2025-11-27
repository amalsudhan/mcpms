
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	//$extra=0;
	$extra=trim($_GET['extra_data']);
	$row_id =$_SESSION['row_id'];
	//$counter_index = $_SESSION['counter_id'];
	//if(!$counter_index) $counter_index = 8;
	$seltype=$_GET['seltype'];
	$counter_index=$_GET['counter'];
	$push_array=array();
	//$date =date('m/Y');
	$date =date('Y/m/d');
	$curnt_date=date('d/m/Y');
	if($curnt_date) $timestampDate=BeDateToTimeStamp($curnt_date);
	$db_cur=getdbdate($curnt_date);
	switch($condition)
	{
		case 'PRODUCT_SEARCH':
		{  
					$push_array=array("PRODUCT_SEARCH");
					array_push($push_array,$row_id);
					if($seltype=='E')
					{
					  $dbCurdated=dateadd($timestampDate,"D",90);
					 if($dbCurdated) $dbCurdate=getdbdate($dbCurdated);
					  $datecond=" and expiry_date <= '$dbCurdate'";
					}
					else $datecond=" and expiry_date > '$db_cur'";
					//$QRY="select * from godown.stock_godown_m where expiry_date > '$db_cur' and product_index in(select product_index from parameter.product_m where description='$extra')";
					$QRY="select * from godown.stock_godown_m where  product_index in (select product_index from parameter.product_m where product_index is not null)
					$datecond  and  stock_godown_m_index in(select stock_godown_m_index  from godown.stock_godown_d where counter_index=$counter_index and (counter_quantity-sales_quantity)>0) ";
					//$QRY="select * from godown.stock_godown_m where product_index in (select product_index from parameter.product_m where description='$extra')";
					
					
					 /////////case of product name////////////
					if($id==1)
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(description) like lower('$extra%'))";
					}
					
					else if($id ==2) /////////case of chemical name////////////
					{
							$QRY.= " and product_index in (select product_index from parameter.product_m where lower(chemical_name) like lower('$extra%'))";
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
					 $QRY .=" order by product_index";
					
					
					
					$execQRY = pg_query($conn,$QRY);
					while($row=pg_fetch_object($execQRY))
					{
							$product_indx=$row->product_index;
							if($product_indx) $prductstr=getAfield($conn,"description","parameter.product_m","where product_index='$product_indx'");
							$batch_id=$row->batch_id;
							$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_indx'");
							$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_indx'");
							$expiry_date=$row->expiry_date;
							$sr=$row->sel_price;
							$cr=$row->cr;
							$mrp1=$row->mrp;
							$packet=$row->packet;
							$mrp2=$mrp1/$packet;
							$mrp=round($mrp2,2);
							$expiry_dateYM=getdisplayexpiry($row->expiry_date);
							$stock_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_indx' and batch_id='$batch_id' and sel_price='$sr'");
							$cntr_stck=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_m_index' and counter_index='$counter_index'");
							//$cntr_stck=get_Counter_stock($conn,$product_indx,$batch_id,$sr);
							if($cntr_stck<0)
							$cntr_stck=0;
							$array=array($product_indx,$prductstr,$ptype,$batch_id,$expiry_dateYM,$cr,$cntr_stck,$mrp,$mfgr,$stock_m_index);
							//$array=array($product_indx,$extra,$ptype,$mfgr,$sr,$batch_id,$expiry_dateYM,$stock_m_index);
							array_push($push_array,$array);
											
						
					}
					break;
		}
		
		default : break ;
	}
		
	echo json_encode($push_array);
	
?>

