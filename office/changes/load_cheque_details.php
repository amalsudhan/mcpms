<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$row_id= $_GET['id'];
	$invoice_d_id=$_GET['invoice_d_id'];
	$RetStr="$GloId|";
	$extra_data=$_GET['extra_data'];
	//$GloId='Load_Invoice_D';
	if($fn)
	{
			$str="";
			$str="<table width='400' height='70' >";
			$str.=" <tr bgcolor='#87CEFA'>";
			$str.=" <td width='10'>Bill No</td>";
			$str.=" <td width='50'>Amount</td>";
			$str.=" </tr>";
			
			$qry=pg_query($conn,"select * from counter.lp_payment_d where lp_index in (select lp_index from counter.lp_payment_m where cheque_no='$fn')");
			 $s1=1;
			while($row=pg_fetch_object($qry))
			{
					$billno=$row->billno;
					//$product_index.=",".$fn;
					$amount=$row->amount; 
					$lp_index=$row->lp_index; 
					$total=getAfield($conn,"total","counter.lp_payment_m","where cheque_no='$fn'");
					$str.="<tr bgcolor='#ADD8E6' >";
					$str.=" <td>$billno</td>";
					$str.=" <td>$amount</td>";
					$str.="  </tr>  ";			
					$s1++;
					
			}
			$str.=" <tr bgcolor='#87CEFA'>";
			 $str.=" <td width='60'>Total</td>";
			  $str.=" <td>$total</td>";
			  $str.="</table>";
			  print("$GloId|@|$str");
			
	}		
	
	
?>
