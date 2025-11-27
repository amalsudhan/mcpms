<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$product_index =$_REQUEST['changes'];
	$order_index=$_REQUEST['order_index'];
	//$GloId = $_GET['dat'];
	//$invoice_d_id=$_GET['invoice_d_id'];
	$RetStr="$GloId|";
	//$extra_data=$_GET['extra_data'];
	//$GloId='Load_Invoice_D';
		if($product_index && $order_index)
		{
		
		
			
			$pack_qty=getAfield($conn,"pack","godown.purchase_invoice_d","where order_index=$order_index and product_index = $product_index ");
			$quantity_recvd=getAfield($conn,"sum(qty)","godown.purchase_invoice_d","where order_index=$order_index and product_index = $product_index ");
			$totquantity_recvd=$quantity_recvd*$pack_qty;
			$totorder_qty=getAfield($conn,"quantity","godown.godown_order_d","where order_index=$order_index and product_index = $product_index ");
			$balance_qty=$totorder_qty - $totquantity_recvd;
			$str="";
			$str="<table><tr><td width='50%' height='30'><table width='100%' height='30' >";
			$str.="<tr bgcolor='#B0E0E6'>";
			$str.=" <td ><font color='#ff0000'>Received quantity:&nbsp;$totquantity_recvd</font></td>";
			$str.=" <td ><font color='#ff0000'>Balance Quantity:&nbsp;$balance_qty</td>";
			$str.=" </tr>";
			 $str.="</table></td>";
			 // $str1="";
			$str1="<td width='50%' height='70' ><table width='100%' height='70' >";
			$str1.=" <tr bgcolor='#87CEFA'>";
			$str1.=" <td width='10'>MRP</td>";
			$str1.=" <td width='50'>Sup.Rate</td>";
			//$str1.=" <td width='10'>S.tax</td>";
			$str1.=" <td width='10'>Dis</td>";
			$str1.=" <td width='10'>CGST</td>";
			$str1.=" <td width='10'>SGST</td>";
			$str1.=" <td width='10'>IGST</td>";
			$str1.=" <td width='10'>UGST</td>";
			$str1.=" <td width='10'>CR</td>";
			$str1.=" <td width='10'>SR</td>";
			//$str1.=" <td width='10'>EX</td>";
			$str1.=" <td width='10'>Pack </td>";
			$str1.=" </tr>";
			$qry=pg_query($conn,"select mrp,cr,sr,discount,supplier_rate,st,er,pack,cgst,sgst,igst,ugst from godown.purchase_invoice_d where invoice_dep_index in
			(select max(invoice_dep_index) from godown.purchase_invoice_d where product_index='$product_index'  and invoice_index in (select invoice_index from godown.purchase_invoice_m where app_status=3))");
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
					$cgst=$row->cgst;
					$sgst=$row->sgst;
					$igst=$row->igst;
					$ugst=$row->ugst;
					$pack=$row->pack;
					$str1.="<tr bgcolor='#ADD8E6' >";
					$str1.=" <td>$mrp</td>";
					$str1.="<td>$supplier_rate</td>";
					//$str1.=" <td>$st</td>";
					$str1.=" <td>$discount</td>";
					$str1.=" <td>$cgst</td>";
					$str1.=" <td>$sgst</td>";
					$str1.=" <td>$igst</td>";
					$str1.=" <td>$ugst</td>";
					$str1.=" <td>$cr</td>";
					$str1.=" <td>$sr</td>";
					//$str1.=" <td>$er</td>";
					$str1.=" <td>$pack</td>";
					$str1.="  </tr>  ";			
					$s1++;
					
			}
			  $str1.="</td></table><tr></table>";  
			  $tble="$str$str1";
			  
			//  print("$GloId|@|$str");
			
	}		
	echo json_encode("$GloId|@|$tble|@|");
	
	//echo json_encode("$product_index|@|$order_index");
?>
