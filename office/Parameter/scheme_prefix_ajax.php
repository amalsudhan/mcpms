<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	//$fn =	$_GET['funct'];
	$scheme =	$_GET['index'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	//$counter_name=getAfield($conn,"counter_name","parameter.lp_sales_countup","where scheme_index=$scheme");
	$rslt=pg_query($conn,"select max(bill_index) as index from counter.sales_m where  scheme_index=$scheme");
	
	if($myRow=pg_fetch_object($rslt))
	$bill_index=$myRow->index;
	$billno= getAfield($conn,"billno","counter.sales_m","where bill_index=$bill_index");
	if(!$billno) $billno=0;
	 print("$GloId|$$$|$billno");
?>
