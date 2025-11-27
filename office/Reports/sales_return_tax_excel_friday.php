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
header("Content-Disposition: attachment; filename=".'exhausted_stock'.".xls");

?>
<table border=1>
		<tr><td colspan="6"><h1><center><?php echo "HDS Paying Counter"; ?></h2></center></td></tr>
        <tr><td colspan="6"><h2><center><?php echo " Medical College Hospital, Trivandrum"; ?></h3></center></td></tr>
		<tr><td colspan="6"><h3><center><?php echo"Sales Return Tax Report Between ".$from_date1." and ".$to_date1 ?></center></h3></td></tr>
		<tr>
				<th align="left">GST %</th>
				<th align="left">Amount</th>
				<th align="left">Tax Amount</th>
				<th align="left">Total Amount</th>
				<th align="left">Deduct Amount</th>
				<th align="left">Refund Amount</th>
		</tr>
		<?php
		
$sl=1;
$Ex_zero_total_amount=0; 
$Ex_zero_total_amount=0; 				
$deduct_zero=0; 
$refund_amount_zero=0;

$Ex_five_total_amount=0;
$five_tax=0;			
$In_total_five_amount=0;
$deduct_five_tot=0;
$refund_amount_five=0;
		
$Ex_twelve_total_amount=0; 
$twelve_tax=0;				
$In_total_twelve_amount=0; 
$deduct_twelve_tot=0;
$refund_amount_twel=0;

$Ex_eighteen_total_amount=0; 
$eighteen_tax=0;				
$In_total_eighteen_amount=0;
$deduct_eighteen_tot=0;
$refund_amount_eighteen=0;

$Ex_twntfour_total_amount=0;
$twntfour_tax=0;			
$In_total_twntfour_amount=0;
$deduct_twnt_tot=0;
$refund_amount_twnt=0;

 $salsql="select product_id,batch_id,sr,refund_index from counter.refund_d where   
		refund_index in(select refund_index from counter.refund_m where refund_date between '$from_date' and '$to_date' ) order by refund_index";
$qry_rslt=pg_query($conn,$salsql);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{
		      $product_id=trim($row->product_id);
			/// $product_id= 'PRD/1058';
			   $batch_id=trim($row->batch_id);
			   $sr=trim($row->sr);
			   $refund_index=trim($row->refund_index);
			   $bill_index=getAfield($conn,"bill_index","counter.refund_m","where  refund_index='$refund_index'");
			   $sum=getAfield($conn,"sum(qty_returned*sr)","counter.refund_d","where product_id='$product_id' and batch_id='$batch_id'  and refund_index='$refund_index' and
									refund_index in(select refund_index from counter.refund_m where refund_date between '$from_date' and '$to_date' )");
			 $deduct_percent=getAfield($conn,"deduct_percent","counter.refund_m","where  refund_index='$refund_index'");
          	// echo " <br>";
			  //echo " <br>".$product_id."---".$sum;
			 // $sum=round($sum);
			   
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
											$tot_gst=$cgst+$sgst+$igst+$ugst;
										 // echo "<br>";echo "<br>";
											
									if($tot_gst>=0)
									{
											if($tot_gst==0)
											 {
													//$zero_amnt=$row2->amnt;
													$Ex_zero_total_amount=round(($Ex_zero_total_amount+$sum),2);																							
													$a=$sum;																
													$deduct_zero=(($a*$deduct_percent)/100);																							
													$deduct_zero_tot=($deduct_zero_tot+$deduct_zero);
													
													//echo "<br>"."Ex_zero_total_amount===".$Ex_zero_total_amount;
													//echo "<br>"."sum===".$a;
													//echo "<br>".$deduct_zero."=====0===========".$deduct_zero_tot;
													
													//echo "<br>"."deduct_zero0==".$deduct_zero;

													
											 }
															  if($tot_gst==5)
															 {//echo "5%===================================";
															 //echo "<br>";
																	//$five_amnt=$row2->amnt;
																	$Ex_five_total_amount=$Ex_five_total_amount+$sum;
																	 $a=$sum+(($sum*5)/100);
																	
																	$five_tax=(($Ex_five_total_amount*5)/100);
																	$In_total_five_amount=round(($Ex_five_total_amount+$five_tax),2);																							
																	//echo "<br>"."5==".$=(($a*$deduct_percent)/100);
																	 $deduct_five=(($a*$deduct_percent)/100);
																	$deduct_five_tot=$deduct_five_tot+$deduct_five;
																	
																	//echo "<br>"."Ex_five_total_amount===".$Ex_five_total_amount;
																	//echo "<br>"."sum===".$a;
																	//echo "<br>"."deduct_five==".$deduct_five;
																	//echo "<br>".$deduct_five."========5========".$deduct_five_tot;
															 }
															  if($tot_gst==12)
															  {
															 //echo "12%===================================";
															 //echo "<br>";
																	//$twelve_amnt=$row2->amnt;
																	//echo "<br>";
																	//echo "<br>";
																	//echo "<br>"."sum==".$sum;
																	//echo "<br>";
																	//echo "<br>"."refund_index==".$refund_index;
																	//echo "<br>";
																	$Ex_twelve_total_amount=$Ex_twelve_total_amount+$sum;
																	$a=$sum+(($sum*12)/100);
																	//echo "<br>"."sum==".$a;
																	//echo "<br>";
																	$twelve_tax=(($Ex_twelve_total_amount*12)/100);
																	//echo "<br>";
																	$In_total_twelve_amount=$Ex_twelve_total_amount+$twelve_tax;
																	//echo "<br>";
																	 $deduct_twelve=(($a*$deduct_percent)/100);
																	 $deduct_twelve=round(($deduct_twelve),2);
																	//echo "<br>"."12==".$deduct_twelve=(($a*$deduct_percent)/100);
																	//echo "<br>";
																	 $deduct_twelve_tot=$deduct_twelve_tot+$deduct_twelve;
																	 $deduct_twelve_tot=round(($deduct_twelve_tot),2);
																	//echo "<br>";
																	//echo "*******************";
																	//echo "<br>"."Ex_twelve_total_amount===".$Ex_twelve_total_amount;
																	//echo "<br>"."sum===".$a;
																	//echo "<br>"."deduct_twelve==".$deduct_twelve;
																	//echo "<br>".$deduct_twelve."======12==========".$deduct_twelve_tot;
																	

															 }
															
															  if($tot_gst==18)
															 {
																	//$eighteen_amnt=$row2->amnt;
																	$Ex_eighteen_total_amount=$Ex_eighteen_total_amount+$sum;
																	$a=$sum+(($sum*18)/100);
																	$eighteen_tax=(($Ex_eighteen_total_amount*18)/100);
																	$In_total_eighteen_amount=$Ex_eighteen_total_amount+$eighteen_tax;
																	
																	$deduct_eighteen=(($a*$deduct_percent)/100);
																	//echo "<br>"."18==".$deduct_eighteen=(($a*$deduct_percent)/100);
																	$deduct_eighteen_tot=$deduct_eighteen_tot+$deduct_eighteen;
																	//echo "<br>".$product_id;
																	$deduct_eighteen."======18==========".$deduct_eighteen_tot;
															 }
															  if($tot_gst==28)
															 {
																	//$twntfour_amnt=$row2->amnt;
																	$Ex_twntfour_total_amount=$Ex_twntfour_total_amount+$sum;
																	$a=$sum+(($sum*28)/100);
																	$twntfour_tax=(($Ex_twntfour_total_amount*28)/100);			
																	$In_total_twntfour_amount=$Ex_twntfour_total_amount+$twntfour_tax;
																	
																	$deduct_twnteight=(($a*$deduct_percent)/100);
																	$deduct_twnt_tot=$deduct_twnt_tot+$deduct_twnteight;
																	//echo "<br>".$deduct_twnteight."========28========".$deduct_twnt_tot;
															 }
															 //echo "<br>====================";
												 
											}
									
							}
											}
              $sum1=$sum1+$sum;
			   
		}
		
		
		/*$five_tax=(($Ex_five_total_amount*5)/100);
		$In_total_five_amount=$Ex_five_total_amount+$five_tax;
		
		$twelve_tax=(($Ex_twelve_total_amount*12)/100);
		$In_total_twelve_amount=$Ex_twelve_total_amount+$twelve_tax;
		
		
		$eighteen_tax=(($Ex_eighteen_total_amount*18)/100);
		$In_total_eighteen_amount=$Ex_eighteen_total_amount+$eighteen_tax;
		
		$twntfour_tax=(($Ex_twntfour_total_amount*28)/100);
		$In_total_twntfour_amount=$Ex_twntfour_total_amount+$twntfour_tax;*/
		
 		$refund_amount_zero=$Ex_zero_total_amount-$deduct_zero_tot;
		$refund_amount_five=$In_total_five_amount-$deduct_five_tot;
		$refund_amount_twel=$In_total_twelve_amount-$deduct_twelve_tot;
		$refund_amount_eighteen=$In_total_eighteen_amount-$deduct_eighteen_tot;
		$refund_amount_twnt=$In_total_twntfour_amount-deduct_twnt_tot;
		
		
				$Ex_zero_total_amount=round(($Ex_zero_total_amount),2); 
				$Ex_zero_total_amount=round(($Ex_zero_total_amount),2); 				
				$deduct_zero_tot=round(($deduct_zero_tot),2); 
				$refund_amount_zero=round(($refund_amount_zero),2); 
		
		
				$Ex_five_total_amount=round(($Ex_five_total_amount),2); 
				$five_tax=round(($five_tax),2); 				
				$In_total_five_amount=round(($In_total_five_amount),2); 
				$deduct_five_tot=round(($deduct_five_tot),2); 
				$refund_amount_five=round(($refund_amount_five),2); 
						
				$Ex_twelve_total_amount=round(($Ex_twelve_total_amount),2); 
				$twelve_tax=round(($twelve_tax),2); 				
				$In_total_twelve_amount=round(($In_total_twelve_amount),2); 
				$deduct_twelve_tot=round(($deduct_twelve_tot),2); 
				$refund_amount_twel=round(($refund_amount_twel),2); 
				
				$Ex_eighteen_total_amount=round(($Ex_eighteen_total_amount),2); 
				$eighteen_tax=round(($eighteen_tax),2); 				
				$In_total_eighteen_amount=round(($In_total_eighteen_amount),2); 
				$deduct_eighteen_tot=round(($deduct_eighteen_tot),2); 
				$refund_amount_eighteen=round(($refund_amount_eighteen),2); 

				$Ex_twntfour_total_amount=round(($Ex_twntfour_total_amount),2); 
				$twntfour_tax=round(($twntfour_tax),2); 				
				$In_total_twntfour_amount=round(($In_total_twntfour_amount),2); 
				$deduct_twnt_tot=round(($deduct_twnt_tot),2); 
				$refund_amount_twnt=round(($refund_amount_twnt),2); 




//$data=array("0",$Ex_zero_total_amount,"0",$Ex_zero_total_amount,$deduct_zero_tot,$refund_amount_zero);
?>
		<tr>				
									<td align="left">0</td>
									<td align="left"><?php echo $Ex_zero_total_amount ?></td>
									<td align="left">0</td>
									<td align="left"><?php echo $Ex_zero_total_amount ?></td>
									<td align="left"><?php echo $deduct_zero_tot ?></td>
									<td align="left"><?php echo $refund_amount_zero ?></td>
		</tr>
		
		<tr>				
									<td align="left">5</td>
									<td align="left"><?php echo $Ex_five_total_amount ?></td>
									<td align="left"><?php echo $five_tax ?></td>
									<td align="left"><?php echo $In_total_five_amount ?></td>
									<td align="left"><?php echo $deduct_five_tot ?></td>
									<td align="left"><?php echo $refund_amount_five ?></td>
		</tr>
		
		<tr>				
									<td align="left">12</td>
									<td align="left"><?php echo $Ex_twelve_total_amount ?></td>
									<td align="left"><?php echo $twelve_tax ?></td>
									<td align="left"><?php echo $In_total_twelve_amount ?></td>
									<td align="left"><?php echo $deduct_twelve_tot ?></td>
									<td align="left"><?php echo $refund_amount_twel ?></td>
		</tr>
		
		<tr>				
									<td align="left">18</td>
									<td align="left"><?php echo $Ex_eighteen_total_amount ?></td>
									<td align="left"><?php echo $eighteen_tax ?></td>
									<td align="left"><?php echo $In_total_eighteen_amount ?></td>
									<td align="left"><?php echo $deduct_eighteen_tot ?></td>
									<td align="left"><?php echo $refund_amount_eighteen ?></td>
		</tr>
		
		<tr>				
									<td align="left">28</td>
									<td align="left"><?php echo $Ex_twntfour_total_amount ?></td>
									<td align="left"><?php echo $twntfour_tax ?></td>
									<td align="left"><?php echo $In_total_twntfour_amount ?></td>
									<td align="left"><?php echo $deduct_twnt_tot ?></td>
									<td align="left"><?php echo $refund_amount_twnt ?></td>
		</tr>
<?php
//$data=array("5",$Ex_five_total_amount,$five_tax,$In_total_five_amount,$deduct_five_tot,$refund_amount_five);
//$data=array("12",$Ex_twelve_total_amount,$twelve_tax,$In_total_twelve_amount,$deduct_twelve_tot,$refund_amount_twel);
//$data=array("18",$Ex_eighteen_total_amount,$eighteen_tax,$In_total_eighteen_amount,$deduct_eighteen_tot,$refund_amount_eighteen);
//$data=array("28",$Ex_twntfour_total_amount,$twntfour_tax,$In_total_twntfour_amount,$deduct_twnt_tot,$refund_amount_twnt);
//$pdf->Row($data,1);

$total_Ex_amount=$Ex_zero_total_amount+$Ex_five_total_amount+$Ex_twelve_total_amount+$Ex_eighteen_total_amount+$Ex_twntfour_total_amount;
$total_amount=$Ex_zero_total_amount + $In_total_five_amount + $In_total_twelve_amount + $In_total_eighteen_amount + $In_total_twntfour_amount;
$total_refund_amount=round(($refund_amount_zero+$refund_amount_five+$refund_amount_twel+$refund_amount_eighteen+$refund_amount_twnt),2);
$deduct_tot=$deduct_zero_tot+$deduct_five_tot+$deduct_twelve_tot+$deduct_eighteen_tot+$deduct_twnt_tot;
$tot_tax=$five_tax+$twelve_tax+$eighteen_tax+$twntfour_tax;

//$data=array("Total",$total_Ex_amount,$tot_tax,$total_amount,$deduct_tot,$total_refund_amount);
//$pdf->Row($data,1);
//$data=array($five_total_tax_amount);
//$data=array($In_total_five_amount);
//$data=array($Ex_total_amount);
?>
<tr>				
									<td align="left">Total</td>
									<td align="left"><?php echo $total_Ex_amount ?></td>
									<td align="left"><?php echo $tot_tax ?></td>
									<td align="left"><?php echo $total_amount ?></td>
									<td align="left"><?php echo $deduct_tot ?></td>
									<td align="left"><?php echo $total_refund_amount ?></td>
		</tr>
<?php

}

			


?>
 
		
	</table>