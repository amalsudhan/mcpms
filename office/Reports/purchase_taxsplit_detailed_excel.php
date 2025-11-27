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
header("Content-Disposition: attachment; filename=".'purchase tax detail'.".xls");

?>
<table border=1>
		<tr><td colspan="12"><h1><center><?php echo "HDS Paying Counter"; ?></h2></center></td></tr>
        <tr><td colspan="12"><h2><center><?php echo " Medical College Hospital, Trivandrum"; ?></h3></center></td></tr>
		<tr><td colspan="12"><h3><center><?php echo"Purchase Tax Split Detailed Report Between ".$from_date1." and ".$to_date1 ?></h3></center></td></tr>
		<tr>
				<th align="left">Sl No</th>
				<th align="left">Company</th>
				<th  align="left">Invoice No</th>
				<th align="left">Invoice Date</th>
				<th align="left">Recive Date</th>
				<th align="left">GST No</th>
				<th align="left"> Amount</th>
				<th align="left">Tax Amount</th>
				<th align="left">CGST</th>
				<th align="left">SGST</th>
				<th align="left">IGST</th>
				<th align="left">UGST</th>
				<th align="left">Total Invoice Amount</th>
				<th align="left">Credit Amt</th>
				<th align="left">Debit Amt</th>
				<th align="left">Payable Amount</th>
		</tr>
	<?php
	$sl=1;
	
	$tot_amount=0;

/*$salsql="SELECT invoice_index, invoiceno,invoice_date, amount,rec_date,sup_index FROM godown.purchase_invoice_m where rec_date
   		between '$from_date' and '$to_date' and app_status=3 order by invoice_index asc ";*/
		$salsql="SELECT sup_index,
case when sup_index is not null then (select supplier_name from parameter.supplier_m as a where a.sup_index=godown.purchase_invoice_m.sup_index)end as supplier,
invoice_index, invoiceno,invoice_date, amount,rec_date,adj_amount,sup_gst_no FROM godown.purchase_invoice_m where rec_date
   		between '$from_date' and '$to_date' and app_status=3 order by rec_date,supplier";
//$salsql="SELECT invoice_index, invoiceno,invoice_date, amount,rec_date,sup_index FROM godown.purchase_invoice_m where invoiceno='5111906046'";

$qry_rslt=pg_query($conn,$salsql);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{
				$invoice_index=trim($row->invoice_index);
				$invoiceno=trim($row->invoiceno);
				$debit=getAfield($conn,"amount","accounts.debitnote","where invoiceno='$invoiceno'");
				$creditnote=getAfield($conn,"amount","accounts.creditnote","where invoiceno='$invoiceno'");
				if($debit)
				$debit=$debit;
				else
				$debit=0;
				
				$final_debit=$final_debit+$debit;
				
				if($creditnote)
				$creditnote=$creditnote;
				else
				$creditnote=0;
				
				$amount=trim($row->amount);
				$tot_amount=$tot_amount+$amount;
				$rec_date=trim($row->rec_date);
				$rec_date=getdisplaydate($rec_date);
				$adj_amount=$row->adj_amount;
				$final_adj_amount=$final_adj_amount+$adj_amount;
				$invoice_date=trim($row->invoice_date);
				$invoice_date=getdisplaydate($invoice_date);
				$sup_index=trim($row->sup_index);
				//$gst_number=getAfield($conn,"gst_number","parameter.supplier_m","where sup_index=$sup_index");
				$gst_number=($row->sup_gst_no);
				$sup_id=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$sup_index");
				$salsql_gst="SELECT  pack, qty, mrp, cr, sr,amount,supplier_rate,cgst, sgst, igst, ugst,discount FROM godown.purchase_invoice_d where invoice_index=$invoice_index";
				$qry_rslt_gst=pg_query($conn,$salsql_gst);
				
					while($row_gst=pg_fetch_object($qry_rslt_gst))
					{
					 		$pack=$row_gst->pack;
							$qty=$row_gst->qty;
							$mrp=$row_gst->mrp;
							$cr=$row_gst->cr;
							$sr=$row_gst->sr;
					        $discount=$row_gst->discount;
						    //$discount=10;
							$amount1=$row_gst->amount;
							$supplier_rate=$row_gst->supplier_rate;
							
							$cgst=$row_gst->cgst;
							$sgst=$row_gst->sgst;
							$igst=$row_gst->igst;
							$ugst=$row_gst->ugst;
							//$igst=28;
							//$ugst=18;
							if($cgst>0)
							{ 
							 $total_cgst_amount=$total_cgst_amount+$amount1;
							 $cgst_tax_amount=(($supplier_rate*$qty)*($cgst/100));
							  if($discount>0)
							   {
							   	$cgst_discount_tax_amount=($cgst_tax_amount*$discount)/100;
								$cgst_tot_discount_tax_amount=$cgst_tot_discount_tax_amount+$cgst_discount_tax_amount;
								$cgst_tax_amount=$cgst_tax_amount-$cgst_discount_tax_amount;
							   }
							  $total_cgst_tax_amount=$total_cgst_tax_amount+$cgst_tax_amount;
							}
                         //echo "<br>====================================================================================";
							if($sgst>0)
							{ 
							 $total_sgst_amount=$total_sgst_amount+$amount1;
							 $sgst_tax_amount=(($supplier_rate*$qty)*($sgst/100));
							  if($discount>0)
							   {
							   	$sgst_discount_tax_amount=($sgst_tax_amount*$discount)/100;
								$sgst_tot_discount_tax_amount=$sgst_tot_discount_tax_amount+$sgst_discount_tax_amount;
								$sgst_tax_amount=$sgst_tax_amount-$sgst_discount_tax_amount;
							   }
							  $total_sgst_tax_amount=$total_sgst_tax_amount+$sgst_tax_amount;
							}
							
						//echo "<br>====================================================================================";
							if($igst>0)
							{ 
							 $total_igst_amount=$total_igst_amount+$amount1;
							 $igst_tax_amount=(($supplier_rate*$qty)*($igst/100));
							  if($discount>0)
							   {
							   	$igst_discount_tax_amount=($igst_tax_amount*$discount)/100;
								$igst_tot_discount_tax_amount=$igst_tot_discount_tax_amount+$igst_discount_tax_amount;
								$igst_tax_amount=$igst_tax_amount-$igst_discount_tax_amount;
							   }
							  $total_igst_tax_amount=$total_igst_tax_amount+$igst_tax_amount;
							}
							
						//echo "<br>====================================================================================";
							if($ugst>0)
							{ 
							 $total_ugst_amount=$total_ugst_amount+$amount1;
							 $ugst_tax_amount=(($supplier_rate*$qty)*($ugst/100));
							  if($discount>0)
							   {
							   	$ugst_discount_tax_amount=($ugst_tax_amount*$discount)/100;
								$ugst_tot_discount_tax_amount=$ugst_tot_discount_tax_amount+$ugst_discount_tax_amount;
								$ugst_tax_amount=$ugst_tax_amount-$ugst_discount_tax_amount;
							   }
							  $total_ugst_tax_amount=$total_ugst_tax_amount+$ugst_tax_amount;
							}

					    //echo "<br>====================================================================================";
		                   if($cgst==0 && $sgst==0 && $igst==0 && $ugst==0)
						   { 
						   
							   $total_zero_amount=$total_zero_amount+$amount1;
							   if($discount>0)
							   {
							   	$zero_discount_tax_amount=($discount)/100;
								$zero_tot_discount_tax_amount=$zero_tot_discount_tax_amount+$zero_discount_tax_amount;
							   }
							  // $total_five_tax_amount=$total_five_tax_amount+$five_tax_amount;
						   }
							
				}				
				
				$gst_tax_amount=$total_cgst_tax_amount+$total_sgst_tax_amount+$total_igst_tax_amount+$total_ugst_tax_amount;
				$final_gst_tax_amount=round(($final_gst_tax_amount+$gst_tax_amount),2);
				
                $tot_invoice_amount=$amount+$debit;
				$final_tot_invoice_amount=round(($final_tot_invoice_amount+$tot_invoice_amount),2);
				
				$tot_invoice=$amount-$gst_tax_amount;
				$final_tot_invoice=round(($final_tot_invoice+$tot_invoice),2);
				
				$payable=$amount-$adj_amount;
				$final_payable=$final_payable+$payable;
				?>
		<tr>
									
									<td align="left"><?php echo $sl ?></td>
									<td align="left"><?php echo $sup_id ?></td>
									<td align="left"><?php echo $invoiceno ?></td>
									<td align="left"><?php echo $invoice_date ?></td>
									<td align="left"><?php echo $rec_date ?></td>
									<td align="left"><?php echo $gst_number ?></td>
									<td align="left"><?php echo $tot_invoice ?></td>
									<td align="left"><?php echo $gst_tax_amount ?></td>
									<td align="left"><?php echo $total_cgst_tax_amount ?></td>
									<td align="left"><?php echo $total_sgst_tax_amount ?></td>
									<td align="left"><?php echo $total_igst_tax_amount ?></td>
									<td align="left"><?php echo $total_ugst_tax_amount ?></td>
									
									<td align="left"><?php echo $tot_invoice_amount ?></td>
									<td align="left"><?php echo $adj_amount ?></td>
									<td align="left"><?php echo $debit ?></td>
									<td align="left"><?php echo $payable ?></td>
									
									</tr>
									<?php
				$final_total_cgst_tax_amount=$final_total_cgst_tax_amount+$total_cgst_tax_amount;
				$final_total_sgst_tax_amount=$final_total_sgst_tax_amount+$total_sgst_tax_amount;
				$final_total_igst_tax_amount=$final_total_igst_tax_amount+$total_igst_tax_amount;
				$final_total_ugst_tax_amount=$final_total_ugst_tax_amount+$total_ugst_tax_amount;
				
				$gst_tax_amount=0;$total_cgst_tax_amount=0;$total_sgst_tax_amount=0;$total_igst_tax_amount=0;$total_ugst_tax_amount=0;
				$sl++;
			   
	    }
		
		?>
		<tr>
		<td align="left" colspan="6">Total</td>
		
		<td align="left"><?php echo $final_tot_invoice; ?></td>
		<td align="left"><?php echo $final_gst_tax_amount; ?></td>
		<td align="left"><?php echo round($final_total_cgst_tax_amount,2); ?></td>
		<td align="left"><?php echo round($final_total_sgst_tax_amount,2);?></td>
		<td align="left"><?php echo round($final_total_igst_tax_amount,2);?></td>
		<td align="left"><?php echo round($final_total_ugst_tax_amount,2); ?></td>
		
		<td align="left"><?php echo $final_tot_invoice_amount; ?></td>
		<td align="left"><?php echo $final_adj_amount; ?></td>
		<td align="left"><?php echo $final_debit; ?></td>
		<td align="left"><?php echo $final_payable; ?></td>
		
		</tr>
									
<?php }  ?>
									
 
		
	</table>