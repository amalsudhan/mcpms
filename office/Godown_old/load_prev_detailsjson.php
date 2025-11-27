<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$fn =	$_REQUEST['changes'];
	$GloId = $_REQUEST['dat'];
	//$row_id= $_GET['id'];
	//$invoice_d_id=$_GET['invoice_d_id'];
	//$RetStr="$GloId|";
	//$extra_data=$_GET['extra_data'];
	//$GloId='Load_Invoice_D';
	if($fn)
	{
			$str="";
			$str="<table width='400' height='70' >";
			$str.=" <tr bgcolor='#87CEFA'>";
			$str.=" <td width='10'>MRP</td>";
			$str.=" <td width='50'>Sup.Rate</td>";
			$str.=" <td width='10'>S.tax</td>";
			$str.=" <td width='10'>Dis</td>";
			$str.=" <td width='10'>CR</td>";
			$str.=" <td width='10'>SR</td>";
			$str.=" <td width='10'>EX</td>";
			$str.=" <td width='10'>pack</td>";
			$str.=" </tr>";
			
			$qry=pg_query($conn,"select mrp,cr,sr,discount,supplier_rate,st,er,pack from godown.purchase_invoice_d where invoice_dep_index in
			(select max(invoice_dep_index) from godown.purchase_invoice_d where product_index='$fn')");
			 $s1=1;
			while($row=pg_fetch_object($qry))
			{
					$product_index=$row->product_index;
					//$product_index.=",".$fn;
					$mrp=$row->mrp; 
					$sr=$row->sr;
					$cr=$row->cr;
					$discount=$row->discount;
					$supplier_rate=$row->supplier_rate;
					$st=$row->st;
					$er=$row->er;
					$pack=$row->pack;
					$str.="<tr bgcolor='#ADD8E6' >";
					$str.=" <td>$mrp</td>";
					$str.="<td>$supplier_rate</td>";
					$str.=" <td>$st</td>";
					$str.=" <td>$discount</td>";
					$str.=" <td>$cr</td>";
					$str.=" <td>$sr</td>";
					$str.=" <td>$er</td>";
					$str.=" <td>$pack</td>";
					$str.="  </tr>  ";			
					$s1++;
					
			}
			  $str.="</table>";
			  echo json_encode("$GloId|@|$str");
			 // print("$GloId|@|$str");
			
	}		
	
	
?>
