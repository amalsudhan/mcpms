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
header("Content-Disposition: attachment; filename=".'sales_tax_detail'.".xls");

?>
<table border=1>
		<tr><td colspan="7"><h1><center><?php echo "HDS Paying Counter"; ?></h2></center></td></tr>
        <tr><td colspan="7"><h2><center></center><?php echo " Medical College Hospital, Trivandrum"; ?></h3></center></td></tr>
		<tr><td colspan="7"><h3><center><?php echo"Sales Tax Report Between ".$from_date1." and ".$to_date1 ?></h2></td></tr>
		<tr>
				
				<th align="left">GST</th>
				<th align="left">Amount</th>		
				<th align="left">Tax Amount</th>
				<th align="left">Total Amount</th>
				
		</tr>
		<?php
		$Ex_total_amount=0;
		$total_tax_amount=0;
		$In_total_amount=0;

$salsql="select distinct(product_id),batch_id,mrp from counter.sales_d where 
		bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date' 
		and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0))  order by product_id";
		$qry_rslt=pg_query($conn,$salsql);
		if(pg_num_rows($qry_rslt))
		{
			while($row=pg_fetch_object($qry_rslt))
			{
				   $product_id=trim($row->product_id);
				   $batch_id=trim($row->batch_id);
				   $mrp=trim($row->mrp);
				   $sum=getAfield($conn,"sum(quantity*mrp)","counter.sales_d","where product_id='$product_id' and batch_id='$batch_id'  and mrp='$mrp'
										and bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date' 
										and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0))");
				   $sum=round($sum,2);
				   
				   //$sr=getAfield($conn,"sr_temp","godown.stock_godown_m","where product_id='$product_id' and batch_id='$batch_id' and sel_price='$mrp'"); 
			   
			 // $sr=$mrp*$pack;

              $selqry2="select distinct(cgst),sgst,igst,ugst from counter.sales_d where product_id='$product_id' and batch_id='$batch_id' and mrp='$mrp' 
			  and bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date' 
and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)) ";
			
			 //$selqry2="select cgst,sgst,igst,ugst from godown.purchase_invoice_d where product_id='$product_id' and batch_id='$batch_id' order by invoice_dep_index ";
             $selqry_rslt2=pg_query($conn,$selqry2);
			
											if(pg_num_rows($selqry_rslt2))
											{
													while($row2=pg_fetch_object($selqry_rslt2))
													{     
																	$cgst=$row2->cgst;
																	$sgst=$row2->sgst;
																	$igst=$row2->igst;
																	$ugst=$row2->ugst;
																	$tot_gst=$cgst+$sgst+$igst+$ugst;
																	
																	if($tot_gst>=0)
																	{
																					 if($tot_gst==0)
																					 {
																							//$zero_amnt=$row2->amnt;
																							$Ex_zero_total_amount=$Ex_zero_total_amount+$sum;
																					 }
																					  if($tot_gst==5)
																					 {
																							//$five_amnt=$row2->amnt;
																							$Ex_five_total_amount=$Ex_five_total_amount+$sum;
																					 }
																					  if($tot_gst==12)
																					 {
																							//$twelve_amnt=$row2->amnt;
																							$Ex_twelve_total_amount=$Ex_twelve_total_amount+$sum;
																					 }
																					  if($tot_gst==18)
																					 {
																							//$eighteen_amnt=$row2->amnt;
																							$Ex_eighteen_total_amount=$Ex_eighteen_total_amount+$sum;
																					 }
																					  if($tot_gst==28)
																					 {
																							//$twntfour_amnt=$row2->amnt;
																							$Ex_twntfour_total_amount=$Ex_twntfour_total_amount+$sum;
																					 }
																		 
																	}
				                                            
													}
											}
											
											else
											{
											// echo "<br>".$product_id;
											// echo "<br>".$batch_id;
											}
 
 
              $sum1=$sum1+$sum;
			  
			   //echo "<br>".
			  // select * from godown.purchase_invoice_d where product_id='PRD/10021' and batch_id='D971H027' 
			   
		}
		
		// echo "<br>"."sum=======================".$sum1;
		// echo "<br>"."Ex total=======================".($Ex_zero_total_amount+$Ex_five_total_amount+$Ex_twelve_total_amount+$Ex_eighteen_total_amount+$Ex_twntfour_total_amount);
		 
		//echo "<br>"."Ex zero total=======================".($Ex_zero_total_amount);
		//$Ex_five_total_amount;
		//echo "<br>"."Ex 5 total=======================".($Ex_five_total_amount);
		$five_tax=(($Ex_five_total_amount*5)/100);
		$In_total_five_amount=$Ex_five_total_amount+$five_tax;
		//echo "<br>"."tax 5 total=======================".($five_tax);
		//echo "<br>"."in 5 total=======================".($In_total_five_amount);
		//$Ex_twelve_total_amount;
		//echo "<br>"."Ex 12 total=======================".($Ex_twelve_total_amount);
		$twelve_tax=(($Ex_twelve_total_amount*12)/100);
		$In_total_twelve_amount=$Ex_twelve_total_amount+$twelve_tax;
		//echo "<br>"."tax 12 total=======================".($twelve_tax);
		//echo "<br>"."in 12 total=======================".($In_total_twelve_amount);
		
		//$Ex_eighteen_total_amount;
		//echo "<br>"."Ex 18 total=======================".($Ex_eighteen_total_amount);
		$eighteen_tax=(($Ex_eighteen_total_amount*18)/100);
		$In_total_eighteen_amount=$Ex_eighteen_total_amount+$eighteen_tax;
		
		$twntfour_tax=(($Ex_twntfour_total_amount*28)/100);
		$In_total_twntfour_amount=$Ex_twntfour_total_amount+$twntfour_tax;
		}
 
/*
$data=array("0",$Ex_zero_total_amount,"0",$Ex_zero_total_amount);
$pdf->Row($data,1);
$data=array("5",$Ex_five_total_amount,$five_tax,$In_total_five_amount);
$pdf->Row($data,1);
$data=array("12",$Ex_twelve_total_amount,$twelve_tax,$In_total_twelve_amount);
$pdf->Row($data,1);
$data=array("18",$Ex_eighteen_total_amount,$eighteen_tax,$In_total_eighteen_amount);
$pdf->Row($data,1);
$data=array("28",$Ex_twntfour_total_amount,$twntfour_tax,$In_total_twntfour_amount);
$pdf->Row($data,1);*/

$total_amount=$Ex_zero_total_amount + $In_total_five_amount + $In_total_twelve_amount + $In_total_eighteen_amount + $In_total_twntfour_amount;



?>
                    <tr>
									<td align="left"><?php echo "0" ?></td>									
									<td align="left"><?php echo $Ex_zero_total_amount ?></td>
									<td align="left"><?php echo "0" ?></td>									
									<td align="left"><?php echo $Ex_zero_total_amount ?></td>
									
					</tr>
								 <tr>
									<td align="left"><?php echo "5" ?></td>									
									<td align="left"><?php echo $Ex_five_total_amount ?></td>
									<td align="left"><?php echo $five_tax ?></td>									
									<td align="left"><?php echo $In_total_five_amount ?></td>
									
								</tr>
					 <tr>
									<td align="left"><?php echo "12" ?></td>									
									<td align="left"><?php echo $Ex_twelve_total_amount ?></td>
									<td align="left"><?php echo $twelve_tax ?></td>									
									<td align="left"><?php echo $In_total_twelve_amount ?></td>
									
								</tr>
						 <tr>
									<td align="left"><?php echo "18" ?></td>									
									<td align="left"><?php echo $Ex_eighteen_total_amount ?></td>
									<td align="left"><?php echo $eighteen_tax ?></td>									
									<td align="left"><?php echo $In_total_eighteen_amount ?></td>
									
								</tr>
								
								 <tr>
									<td align="left"><?php echo "28" ?></td>									
									<td align="left"><?php echo $Ex_twntfour_total_amount ?></td>
									<td align="left"><?php echo $twntfour_tax ?></td>									
									<td align="left"><?php echo $In_total_twntfour_amount ?></td>
									
								</tr>
								
								 <tr>
									<td align="left"><?php echo "" ?></td>									
									<td align="left"></td>
									<td align="left"></td>									
									<td align="left"><?php echo $total_amount ?></td>
									
								</tr>
		
	</table>