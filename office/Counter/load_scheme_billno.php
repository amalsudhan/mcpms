<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	//$fn =	$_GET['funct'];
	$scheme =	$_GET['index'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	//$counter_name=getAfield($conn,"counter_name","parameter.lp_sales_countup","where scheme_index=$scheme");
	$rslt=pg_query($conn,"select last_billno,scheme_prefix  from counter.lp_sales_countup  where  scheme_index=$scheme ");
	
	if($myRow=pg_fetch_object($rslt))
	$nbillno=$myRow->last_billno;
	$prefix=$myRow->scheme_prefix;
	
	$nxtid=$nbillno+1;
	$billno ='LP'.'/'.$prefix.'/'.$nxtid;
	  
	  print("$GloId|$$$|$billno");
?>
