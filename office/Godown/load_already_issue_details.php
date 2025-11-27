<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$batch=trim($_GET['batch']);
	$p_id=trim($_GET['pid']);
	$counter_index=trim($_GET['counter_index']);
	$countarr=array();
	if($p_id && $batch && $counter_index)
	{
			$already_issued=getAfield($conn,"qty_issued","godown.counter_issue_d"," where product_index=$p_id  and batch_id='$batch' and issue_index in (select issue_index from godown.counter_issue_m
			where counter_index=$counter_index and status='P')");
			$str="";
			$str="<table width='400' height='30' align='right' >";
			$str.=" <tr bgcolor='#FFFFFF'>";
			if($already_issued>0)
			$str.=" <td ><font color='#ff0000' ><h2>Already issued quantity:&nbsp;$already_issued</h2></font></td>";
			else
			$str.="";
			$str.=" </tr>";
			  $str.="</table>";
			  print("$GloId|@|$str");
	}
	
?>
