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

$type=$_GET['type'];
if($type==1)
	$str=' product';
elseif($type==2)
	$str=' hsn';

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'sales_tax'.".xls");

?>
<table border=1>
		<tr><td colspan="7"><h1><center><?php echo "HDS Paying Counter"; ?></h2></center></td></tr>
        <tr><td colspan="7"><h2><center></center><?php echo " Medical College Hospital, Trivandrum"; ?></h3></center></td></tr>
		<tr><td colspan="7"><h3><center><?php echo"Sales Tax Report Between ".$from_date1." and ".$to_date1 ?></h2></td></tr>
		<tr>
				<th align="left">HSN Code</th>
				<th align="left">Product Name</th>
				<th align="left">sale</th>
				<th align="left">Amount</th>
				<th align="left">GST</th>
				<th align="left">Tax Amount</th>
				<th align="left">Total Amount</th>

		</tr>
		<?php
		$Ex_total_amount=0;
         $total_tax_amount=0;
         $In_total_amount=0;


	// $salsql="select distinct(product_id) from counter.sales_d where
	// 		bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date'
	// 		and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0))  order by product_id";

	$salsql="select distinct(product_id),sum(quantity*mrp) as sum,sum(quantity) as sales,mrp,
						case when product_id is not null then
						(select description from parameter.product_m as p where p.product_id=a.product_id)end as product,
						case when product_id is not null then
						(select hsn_code from parameter.product_m as p where p.product_id=a.product_id)end as hsn
						from counter.sales_d a where
						bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date'
						and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)) group by a.product_id,a.mrp
						order by $str";

			$qry_rslt=pg_query($conn,$salsql);

if(pg_num_rows($qry_rslt))
	  {
		while($row=pg_fetch_object($qry_rslt))
		{
			$product_id=trim($row->product_id);
			$description=trim($row->product);
			$qnty=trim($row->sales);
			$hsncode=trim($row->hsn);
			$mrp=trim($row->mrp);
			$sum=trim($row->sum);
				// $description=getAfield($conn,"description","parameter.product_m","where product_id='$product_id' ");
				// $qnty=getAfield($conn,"sum(quantity)","counter.sales_d","where product_id='$product_id' and DATE(created) between '$from_date' and '$to_date' ");
				// $hsncode=getAfield($conn,"hsn_code","parameter.product_m","where product_id='$product_id' ");
			  // $sum=getAfield($conn,"sum(quantity*mrp)","counter.sales_d","where product_id='$product_id'
				// 	and bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date'
				// 	and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0))");

        // $sum=round($sum,2);
			   $sum1=$sum1+$sum;

			  // $salsql_gst="SELECT cgst, sgst,igst, ugst FROM godown.purchase_invoice_d where product_id='$product_id' order by invoice_index desc limit 1";
				$salsql_gst="select distinct(cgst),sgst,igst,ugst from counter.sales_d where product_id='$product_id' and mrp='$mrp'
									and bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date'
									and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)) limit 1  ";
				 $qry_rslt_gst=pg_query($conn,$salsql_gst);
				if(pg_num_rows($qry_rslt_gst))
				{
					while($row_gst=pg_fetch_object($qry_rslt_gst))
					{
							$cgst=$row_gst->cgst;
							$sgst=$row_gst->sgst;
							$igst=$row_gst->igst;
							$ugst=$row_gst->ugst;

							$tot_gst=$cgst+$sgst+$igst+$ugst;
							if($tot_gst==0)
					 		{
							   $Ex_total_amount=$Ex_total_amount+$sum;
							   $tax=($sum*0);
							   $total_tax_amount=$total_tax_amount+$tax;
							   $totamount=$sum+$tax;
							   $In_total_amount=$In_total_amount+$totamount;
							   ?>
							   <tr>
									<td align="left"><?php echo $hsncode ?></td>
									<td align="left"><?php echo $description ?></td>
									<td align="left"><?php echo $qnty ?></td>
									<td align="left"><?php echo $sum ?></td>
									<td align="left"><?php echo $tot_gst ?></td>
									<td align="left"><?php echo $tax ?></td>
									<td align="left"><?php echo $totamount ?></td>
								</tr>
								<?php
							  // $data=array($hsncode,$description,$qnty,$sum,$tot_gst,$tax,$totamount);
							 //  $pdf->Row($data,1);
							}
							if($tot_gst==5)
							 {
							   $Ex_total_amount=$Ex_total_amount+$sum;
							   $tax=(($sum*5)/100);
							   $total_tax_amount=$total_tax_amount+$tax;
							   $totamount=$sum+$tax;
							   $In_total_amount=$In_total_amount+$totamount;
							     ?>
							   <tr>
									<td align="left"><?php echo $hsncode ?></td>
									<td align="left"><?php echo $description ?></td>
									<td align="left"><?php echo $qnty ?></td>
									<td align="left"><?php echo $sum ?></td>
									<td align="left"><?php echo $tot_gst ?></td>
									<td align="left"><?php echo $tax ?></td>
									<td align="left"><?php echo $totamount ?></td>
								</tr>
								<?php
							  // $data=array($hsncode,$description,$qnty,$sum,$tot_gst,$tax,$totamount);
							  // $pdf->Row($data,1);
							 }
							 if($tot_gst==12)
							 {
							   $Ex_total_amount=$Ex_total_amount+$sum;
							   $tax=(($sum*12)/100);
							   $total_tax_amount=$total_tax_amount+$tax;
							   $totamount=$sum+$tax;
							   $In_total_amount=$In_total_amount+$totamount;
							     ?>
							   <tr>
									<td align="left"><?php echo $hsncode ?></td>
									<td align="left"><?php echo $description ?></td>
									<td align="left"><?php echo $qnty ?></td>
									<td align="left"><?php echo $sum ?></td>
									<td align="left"><?php echo $tot_gst ?></td>
									<td align="left"><?php echo $tax ?></td>
									<td align="left"><?php echo $totamount ?></td>
								</tr>
								<?php
							  // $data=array($hsncode,$description,$qnty,$sum,$tot_gst,$tax,$totamount);
							   //$pdf->Row($data,1);
							 }
							  if($tot_gst==18)
							 {
							   $Ex_total_amount=$Ex_total_amount+$sum;
							   $tax=(($sum*18)/100);
							   $total_tax_amount=$total_tax_amount+$tax;
							   $totamount=$sum+$tax;
							   $In_total_amount=$In_total_amount+$totamount;
							     ?>
							   <tr>
									<td align="left"><?php echo $hsncode ?></td>
									<td align="left"><?php echo $description ?></td>
									<td align="left"><?php echo $qnty ?></td>
									<td align="left"><?php echo $sum ?></td>
									<td align="left"><?php echo $tot_gst ?></td>
									<td align="left"><?php echo $tax ?></td>
									<td align="left"><?php echo $totamount ?></td>
								</tr>
								<?php
							  // $data=array($hsncode,$description,$qnty,$sum,$tot_gst,$tax,$totamount);
							  // $pdf->Row($data,1);
							 }
							  if($tot_gst==28)
							 {
							   $Ex_total_amount=$Ex_total_amount+$sum;
							   $tax=(($sum*28)/100);
							   $total_tax_amount=$total_tax_amount+$tax;
							   $totamount=$sum+$tax;
							   $In_total_amount=$In_total_amount+$totamount;
							     ?>
							   <tr>
									<td align="left"><?php echo $hsncode ?></td>
									<td align="left"><?php echo $description ?></td>
									<td align="left"><?php echo $qnty ?></td>
									<td align="left"><?php echo $sum ?></td>
									<td align="left"><?php echo $tot_gst ?></td>
									<td align="left"><?php echo $tax ?></td>
									<td align="left"><?php echo $totamount ?></td>
								</tr>
								<?php
							  // $data=array($hsncode,$description,$qnty,$sum,$tot_gst,$tax,$totamount);
							   //$pdf->Row($data,1);
							 }
							//echo $product_id."=====".$hsncode."=====".$tot_gst;
			  			    //echo "<br>";
					}
				}

	    }
}

?>
 <tr>
									<td align="left"></td>
									<td align="left"></td>
									<td align="left"></td></td>
									<td align="left"><?php echo $Ex_total_amount ?></td>
									<td align="left"></td>
									<td align="left"><?php echo $total_tax_amount ?></td>
									<td align="left"><?php echo $In_total_amount ?></td>
								</tr>


	</table>
