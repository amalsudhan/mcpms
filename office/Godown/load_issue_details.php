<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$batch=trim($_GET['batch']);
	$p_id=trim($_GET['pid']);
	$countarr=array();
	if($p_id && $batch)
	{
			$str="";
			$str="<table width='350' height='50' >";
			$str.=" <tr bgcolor='#87CEFA'>";
			$str.=" <td width='10'><font size='2'>Slno</font></td>";
			$str.=" <td width='50'><font size='2'>Counter Name</font></td>";
			$str.=" <td width='10'><font size='2'>P.issued Qty</font></td>";
			$str.=" </tr>";
			$c_index=pg_query($conn,"select counter_index from parameter.counter_m where counter_index!=1 order by counter_name asc");
			while($cot=pg_fetch_object($c_index))
			{
			   $countarr1=$cot->counter_index;
			   array_push($countarr,$countarr1);
			}
			$s=0;
			for($i=0;$i<count($countarr);$i++)
			{
			  
			 $qry=pg_query($conn,"select max(issue_dep_index) as issuid from godown.counter_issue_d where  product_index='$p_id' and 
			 batch_id='$batch' and  issue_index IN (select issue_index  from godown.counter_issue_m where counter_index='$countarr[$i]') ");
			 $row=pg_fetch_object($qry);
			 $isueid=$row->issuid; 
			 if($isueid)
			 {
				 $qunty=getAfield($conn,"qty_issued","godown.counter_issue_d","where issue_dep_index='$isueid'");
				 if($qunty)
			     {
			        $s++;
			  	    $counter_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index='$countarr[$i]' 
				                   order by counter_name asc");
								   
				    $str.="<tr bgcolor='#ADD8E6' >";
					$str.=" <td><font size='2'>$s</font></td>";
					$str.="<td><font size='2'>$counter_name</font></td>";
					$str.=" <td><font size='2'>$qunty</font></td>";
					$str.=" </tr>  ";			
			   }
			 }// if($isueid)
		}		
		$str.="</table>";
		echo $str;
	}
?>
