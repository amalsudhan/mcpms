
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	//$extra=0;
	$extra=$_GET['extra_data'];
	$row_id =$_SESSION['row_id'];
	//$counter_index = $_SESSION['counter_id'];
	//$counter_index = 8;
	$seltype=$_GET['seltype'];
	$push_array=array();
	//$date =date('m/Y');
	$date =date('Y/m/d');
	$curnt_date=date('d/m/Y');
	if($curnt_date) $timestampDate=BeDateToTimeStamp($curnt_date);
	$db_cur=getdbdate($curnt_date);
	if($UsrOffiId==3)
	{
		$counter_index=$_SESSION['counter_id'];
		
	}
	if($counter_index)
	$counter_index=$counter_index;
	else
	$counter_index=8;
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
					//$QRY="select * from godown.stock_godown_m where expiry_date>'$db_cur' and product_index in(select product_index from parameter.product_m where description='$extra')";
					$QRY="select * from godown.stock_godown_m where product_index in(select product_index from parameter.product_m where product_index is not null )$datecond  and quantity>0";
					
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
					
					$QRY .=" order by product_index";
					
					
					$execQRY = pg_query($conn,$QRY);
					while($row=pg_fetch_object($execQRY))
					{
							$product_indx=$row->product_index;
							if($product_indx) $prductstr=getAfield($conn,"description","parameter.product_m","where product_index='$product_indx'");
							$batch_id=trim($row->batch_id);
							$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_indx'");
							$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_indx'");
							$stock_m_index=$row->stock_godown_m_index;
							$expiry_date=$row->expiry_date;
							$cr=$row->cr;
							$mrp=$row->mrp;
							$expiry_dateYM=getdisplayexpiry($row->expiry_date);
							//$stock_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_indx' and batch_id='$batch_id' and sr='$sr'");
							$stck=$row->quantity;
							$array=array($product_indx,$prductstr,$ptype,$batch_id,$expiry_dateYM,$cr,$stck,$mrp,$mfgr,$stock_m_index);
							//$array=array($product_indx,$extra,$ptype,$mfgr,$sr,$batch_id,$expiry_dateYM,$stock_m_index);
							array_push($push_array,$array);
											
						
					}
					break;
		}
		
		default : break ;
	}
		
	echo json_encode($push_array);
	
?>

