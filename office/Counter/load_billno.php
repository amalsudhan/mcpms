<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$counter_index =	$_GET['index'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	$counter_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index='$counter_index'");
	$rslt=pg_query($conn,"select nbillno  from counter.salescountup where  counterid='LP' ");
	
	if($myRow=pg_fetch_object($rslt))
	$nbillno=$myRow->nbillno;
	$nxtid=$nbillno+1;
	$billno = $counter_name.'/'.'PP'.'/'.$nxtid;
	  
	  print("$GloId|$$$|$billno");
?>
