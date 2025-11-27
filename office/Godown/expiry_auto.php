
<?php
	if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$extra=$_GET['term'];
	$seltype=$_GET['seltype'];
	$push_array=array();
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
	if($seltype=='E')
	{
		$dbCurdated=dateadd($timestampDate,"D",90);
		if($dbCurdated) $dbCurdate=getdbdate($dbCurdated);
		$datecond=" and expiry_date <= '$dbCurdate'";
	}
	else $datecond=" and expiry_date > '$db_cur'";
	
	
	$QRY="select * from godown.stock_godown_m where product_index in(select product_index from parameter.product_m where lower(description) like lower('$extra%')) $datecond  and quantity>0";
	
	
	$execQRY = pg_query($conn,$QRY);
	while($row=pg_fetch_object($execQRY))
	{
		$product_indx=$row->product_index;
		$stockindex=$row->stock_godown_m_index;
		if($product_indx)
		$prductstr1=getAfield($conn,"description","parameter.product_m","where product_index='$product_indx'");
		$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_indx'");
		$prductstr=$prductstr1.'***'.$ptype;
		$tempArray = array('value' => $prductstr,'id'=>$product_indx,'id1'=>$stockindex);
		$results[]=$tempArray;

	}
	echo json_encode($results);
?>

