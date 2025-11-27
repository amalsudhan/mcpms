<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
/*/$date1=$_REQUEST['datep1'];
if($date1)
		$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
		$db_from=getdbdate($date2);
		$sel_counter=$_REQUEST['sel_counter'];

$serch_val=$_REQUEST['serch_val'];
$qry_exahst=$_SESSION['qry_cexhast_rprt'];
$title_exhast=$_SESSION['title_exhast'];*/


$from_date1=$_GET['fdate']; 
$to_date1=$_GET['todate']; 
if($from_date1)
$from_date=getdbdate($from_date1);
else 
$from_date="";

if($to_date1)
$to_date=getdbdate($to_date1);
else 
$to_date="";


header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'sales return tax detail'.".xls");

?>
<table border=1>
		<tr><td colspan="11"><h1><center><?php echo "HDS Paying Counter"; ?></h2></center></td></tr>
        <tr><td colspan="11"><h2><center><?php echo " Medical College Hospital, Trivandrum"; ?></h3></center></td></tr>
		<tr><td colspan="11"><h3><center><?php echo"Sales Return Tax Detail Report Between ".$from_date1." and ".$to_date1 ?></h3></center></td></tr>
		<tr>
				<th align="left">Sl No</th>
				<th align="left">HSN Code</th>
				<th colspan="3" align="left">Descripition</th>
				<th align="left">Quantity</th>
				<th align="left">GST%</th>
				<th align="left">Tax Amount</th>
				<th align="left">Total Amount</th>
				<th align="left">Deduct Amount</th>
				<th align="left">Refund Amount</th>
		</tr>
		<?php
		
$sl=1;
$Ex_total_amount=0;
$total_tax_amount=0;
$In_total_amount=0;

 $salsql="select refund_index, refund_id, product_index, product_id,batch_id, sr, qty_returned
  		 from counter.refund_d where refund_index in
		 (select refund_index from counter.refund_m where refund_date between '$from_date' and '$to_date' ) order by refund_index";
$qry_rslt=pg_query($conn,$salsql);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{
		       $product_id=trim($row->product_id);
			   $refund_index=trim($row->refund_index);
			   $hsncode=getAfield($conn,"hsn_code","parameter.product_m","where product_id='$product_id' ");
			   $description=getAfield($conn,"description","parameter.product_m","where product_id='$product_id' ");			   
			   $batch_id=trim($row->batch_id);
			   $qty_returned=trim($row->qty_returned);
			   $sr=trim($row->sr);
			   $deduct_percent=getAfield($conn,"deduct_percent","counter.refund_m","where  refund_index='$refund_index'");
			   $bill_index=getAfield($conn,"bill_index","counter.refund_m","where  refund_index='$refund_index'");
			   //$pre_date = date ("Y-m-d", strtotime("-20 days", strtotime($from_date)));
			   
			    $pre_date = date ("Y-m-d", strtotime("-20 days", strtotime($from_date)));
      	    	$selqry2="select cgst,sgst,igst,ugst from counter.sales_d where product_id='$product_id' and batch_id='$batch_id' and mrp='$sr' and bill_index='$bill_index'";

             		$selqry_rslt2=pg_query($conn,$selqry2);
			
					if(pg_num_rows($selqry_rslt2))
						{
						while($row2=pg_fetch_object($selqry_rslt2))
							{     
											$cgst=$row2->cgst;
											$sgst=$row2->sgst;
											$igst=$row2->igst;
											$ugst=$row2->ugst;
											$gst=$cgst+$sgst+$igst+$ugst;
										 
										// echo "<br>".$gst;
										 }
										 }
											
									
				 $Ex_tax_amount=$qty_returned*$sr;
				// echo "<br>"."Ex_tax_amount=======".$Ex_tax_amount;
				$tax_amount=$Ex_tax_amount*($gst/100);
				// echo "<br>"."tax_amount=======".$tax_amount;
				$Include_tax_amount=$tax_amount+$Ex_tax_amount;
				// echo "<br>"."Include_tax_amount=======".$Include_tax_amount;
				
				if($deduct_percent>0)
				{
				 $deduct_Amount=(($Include_tax_amount*$deduct_percent)/100);
				 $refund_amount=$Include_tax_amount-$deduct_Amount;
				 }
				 else
				 {
				 $deduct_Amount=0;
				  $refund_amount=$Include_tax_amount;
				 }
				// echo "<br>"."5==========================================";
				$tot_tax_amount=round(($tot_tax_amount+$tax_amount),2);
				$tot_Include_tax_amount=round(($tot_Include_tax_amount+$Include_tax_amount),2);
				$tot_deduct_Amount=round(($tot_deduct_Amount+$deduct_Amount),2);
				$tot_refund_amount=round(($tot_refund_amount+$refund_amount),2);
					
		
		/*$selqry2="select distinct(cgst),sgst,igst,ugst from counter.sales_d where product_id='$product_id' and batch_id='$batch_id' and mrp='$sr' 
			          and bill_index in(select bill_index from counter.sales_m where bill_date between '$pre_date' and '$to_date' ) limit 1 ";
				  
				  $qry_rslt=pg_query($conn,$selqry2);
				if(pg_num_rows($qry_rslt))
				{
				while($row=pg_fetch_object($qry_rslt))
				{
				$cgst=$row->cgst;
				$sgst=$row->sgst;
				$igst=$row->igst;
				$ugst=$row->ugst;
				
				$tot_gst=$cgst+$sgst+$igst+$ugst;
				
				
				}}*/
				
				$deduct_Amount=round(($deduct_Amount),2); 
				$tax_amount=round(($tax_amount),2); 				
				$Include_tax_amount=round(($Include_tax_amount),2); 
				$refund_amount=round(($refund_amount),2); 				
				
				?>
				 <tr>
									<td align="left"><?php echo $sl ?></td>
									<td align="left"><?php echo $hsncode ?></td>
									<td colspan="3" align="left"><?php echo $description ?></td>
									<td align="left"><?php echo $qty_returned ?></td>
									<td align="left"><?php echo $gst ?></td>
									<td align="left"><?php echo $tax_amount ?></td>
									<td align="left"><?php echo $Include_tax_amount ?></td>
									<td align="left"><?php echo $deduct_Amount ?></td>
									<td align="left"><?php echo $refund_amount ?></td>
								
								
								</tr>
								<?php

			   //$qty_returned=getAfield($conn,"SUM(qty_returned)","counter.refund_d","where product_id='$product_id' ");
			 
			  
		$sl++;

			   
			   
		}
		
		
		?>
		<tr>
									<td align="left"></td>
									<td align="left"></td>
									<td colspan="3" align="left"></td>
									<td align="left"></td>
									<td align="left"></td>
									<td align="left"><?php echo $tot_tax_amount ?></td>
									<td align="left"><?php echo $tot_Include_tax_amount ?></td>
									<td align="left"><?php echo $tot_deduct_Amount ?></td>
									<td align="left"><?php echo $tot_refund_amount ?></td>
		</tr>

		<?php
		
}
			


?>
 
		
	</table>