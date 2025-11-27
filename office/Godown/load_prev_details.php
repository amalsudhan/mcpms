<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$fn =$_GET['funct'];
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
			$str.=" <td width='10'>MRP</td>";
			$str.=" <td width='50'>Sup.Rate</td>";
			$str.=" <td width='50'>Disc</td>";
			$str.=" <td width='10'>CGST</td>";
			$str.=" <td width='10'>SGST</td>";
			$str.=" <td width='10'>IGST</td>";
			$str.=" <td width='10'>UGST</td>";
			$str.=" <td width='10'>SR</td>";
			$str.=" <td width='10'>pack</td>";
			$str.=" </tr>";
			
			$qry=pg_query($conn,"select mrp,sr,discount,supplier_rate,cgst,sgst,igst,ugst,pack from godown.purchase_invoice_d where invoice_dep_index in
			(select max(invoice_dep_index) from godown.purchase_invoice_d where product_index='$fn')");
			 $s1=1;
			while($row=pg_fetch_object($qry))
			{
					$product_index=$row->product_index;
					//$product_index.=",".$fn;
					$mrp=$row->mrp; 
					$sr=$row->sr;
					$discount=$row->discount;
					$supplier_rate=$row->supplier_rate;
					$cgst=$row->cgst;
					$sgst=$row->sgst;
					$ugst=$row->ugst;
					$igst=$row->igst;
					$pack=$row->pack;
					$str.="<tr bgcolor='#ADD8E6' >";
					$str.=" <td>$mrp</td>";
					$str.="<td>$supplier_rate</td>";
					$str.=" <td>$discount</td>";
					$str.=" <td>$cgst</td>";
					$str.=" <td>$sgst</td>";
					$str.=" <td>$igst</td>";
					$str.=" <td>$ugst</td>";
					$str.=" <td>$sr</td>";
					$str.=" <td>$pack</td>";
					$str.="  </tr>  ";			
					$s1++;
					
			}
			  $str.="</table>";
			  print("$GloId|@|$str");
			
	}		
	
	
?>
