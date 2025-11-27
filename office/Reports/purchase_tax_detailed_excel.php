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
		<tr><td colspan="12"><h3><center><?php echo"Purchase Tax Detail Report Between ".$from_date1." and ".$to_date1 ?></h3></center></td></tr>
		<tr>
				<th align="left">Sl No</th>
				<th align="left">Company</th>
				<th  align="left">Invoice No</th>
				<th align="left">Invoice Date</th>
				<th align="left">Recive Date</th>
				<th align="left">GST No</th>
				<th align="left"> Amount</th>
				<th align="left">Tax Amount</th>
				<th align="left">Total Invoice Amount</th>
				<th align="left">Credit Amount</th>
				<th align="left">Debit Amount</th>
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
				if($creditnote)
				$creditnote=$creditnote;
				else
				$creditnote=0;
				
			   $amount=trim($row->amount);
			    $adj_amount=$row->adj_amount;
				$tot_adj_amount=$tot_adj_amount+$adj_amount;
			   $tot_amount=$tot_amount+$amount;
			   $rec_date=trim($row->rec_date);
			   $rec_date=getdisplaydate($rec_date);
				
				$invoice_date=trim($row->invoice_date);
				$invoice_date=getdisplaydate($invoice_date);
				$sup_index=trim($row->sup_index);
				//$gst_number=getAfield($conn,"gst_number","parameter.supplier_m","where sup_index=$sup_index");
				$gst_number=($row->sup_gst_no);
				$sup_id=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$sup_index");
				$salsql_gst="SELECT  pack, qty, mrp, cr, sr, 
				amount,supplier_rate,cgst, sgst, igst, ugst,discount
				FROM godown.purchase_invoice_d where 
				invoice_index=$invoice_index";
				$qry_rslt_gst=pg_query($conn,$salsql_gst);
				
					while($row_gst=pg_fetch_object($qry_rslt_gst))
					{
					 		$pack=$row_gst->pack;
							$qty=$row_gst->qty;
							$mrp=$row_gst->mrp;
							$cr=$row_gst->cr;
							$sr=$row_gst->sr;
					        $discount=$row_gst->discount;
							$amount1=$row_gst->amount;
							$supplier_rate=$row_gst->supplier_rate;
							
							$cgst=$row_gst->cgst;
							$sgst=$row_gst->sgst;
							$igst=$row_gst->igst;
							$ugst=$row_gst->ugst;
							//echo "<br>".$discount;
							$tot_gst=$cgst+$sgst+$igst+$ugst;
							$tax_amount=(($supplier_rate*$qty)*($tot_gst/100));
							if($discount>0)
							{
							//echo "<br>".$discount;
						     $tax_discount=$tax_amount*($discount/100);
							//echo $tax_discount;
							
							}
							
							
							$total_tax_amount=$total_tax_amount+$tax_amount-$tax_discount;
							$tax_discount=0;
							$total_tax_amount=round(($total_tax_amount),2);
							//echo "<br>******************************************************";
							
							//echo "<br>"."------------------------------------------------";
							$tax_amount=0;
				}
				//$payable=$amount-$debit-$adj_amount;
				//$payable=$amount-$debit;
				//$payable=$amount-$adj_amount;
				$tot_debit=$tot_debit+$debit;
				$payable=$amount-$adj_amount;
				$tot_payable=$payable+$tot_payable;
				$tot_invoice_amount=$amount+$debit;
				$grant_tot_invoice_amount=$grant_tot_invoice_amount+$tot_invoice_amount;
				
				$tot_invoice=$amount-$total_tax_amount;				
				$total_tax_amount11=$total_tax_amount;
				$total_tax_amount_tot=$total_tax_amount_tot+$total_tax_amount11;
				//$tot_adj_amount=$tot_adj_amount+$adj_amount;
				
				
				?>
		<tr>
									
									<td align="left"><?php echo $sl ?></td>
									<td align="left"><?php echo $sup_id ?></td>
									<td align="left"><?php echo $invoiceno ?></td>
									<td align="left"><?php echo $invoice_date ?></td>
									<td align="left"><?php echo $rec_date ?></td>
									<td align="left"><?php echo $gst_number ?></td>
									<td align="left"><?php echo $tot_invoice ?></td>
									<td align="left"><?php echo $total_tax_amount ?></td>
									<td align="left"><?php echo $amount ?></td>
									<td align="left"><?php echo $adj_amount ?></td>
									<td align="left"><?php echo $debit ?></td>
									<td align="left"><?php echo $payable ?></td>
									
									</tr>
									<?php
			 $sl++; 
			 $debit=0;
			 $total_tax_amount=0;  
	    }
		
		
		?>
		<tr>
									<td align="left" colspan="6">Total</td>
									
									<td align="left"><?php echo($tot_amount-$total_tax_amount_tot) ?></td>
									<td align="left"><?php echo $total_tax_amount_tot?></td>
									<td align="left"><?php echo $grant_tot_invoice_amount ?></td>
									<td align="left"><?php echo $tot_adj_amount?></td>
									<td align="left"><?php echo $tot_debit?></td>
									<td align="left"><?php echo $tot_payable ?></td>
									</tr>
									
<?php }  ?>
									
 
		
	</table>