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
header("Content-Disposition: attachment; filename=".'purchase tax abstract report'.".xls");

?>
<table border=1>
		<tr><td colspan="6"><h1><center><?php echo "HDS Paying Counter"; ?></h2></center></td></tr>
        <tr><td colspan="6"><h2><center><?php echo " Medical College Hospital, Trivandrum"; ?></h3></center></td></tr>
		<tr><td colspan="6"><h3><center><?php echo"Purchase Tax Abstract Report Between ".$from_date1." and ".$to_date1 ?></center></h3></td></tr>
				<th align="left">GST %</th>
				<th align="left">Amount</th>
				<th align="left">Tax Amount</th>
				<th align="left">Total Amount</th>
				
		</tr>
		<?php
		
$sl=1;
												 $total_zero_amount=0;
												  $total_five_amount=0;
												  $total_eighteen_amount=0;
												  $total_twelve_amount=0;
												  $total_twentyeight_amount=0;
												  
												 $zero_tot_discount_tax_amount=0;
												 $five_tot_discount_tax_amount=0;
												 $twelve_tot_discount_tax_amount=0;
												  $eighteen_tot_discount_tax_amount=0;
												   $twentyeight_tot_discount_tax_amount=0;
												 
												  $total_five_tax_amount=0;
												  $total_twelve_tax_amount=0;
												  $total_eighteen_tax_amount=0;
												  $total_twentyeight_tax_amount=0;
												  
$salsql="SELECT invoice_index, invoiceno,invoice_date, amount,rec_date,sup_index FROM godown.purchase_invoice_m where rec_date between '$from_date' and '$to_date' and app_status=3 
order by invoice_index asc";
// $salsql="SELECT invoice_index, invoiceno,invoice_date, amount,rec_date,sup_index FROM godown.purchase_invoice_m where  invoiceno='5111906046' ";

$qry_rslt=pg_query($conn,$salsql);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{
		        $invoice_index=trim($row->invoice_index);
			  // $invoiceno=trim($row->invoiceno);
			   //$amount=trim($row->amount);
			 //  $tot_amount=$tot_amount+$amount;
			  // $rec_date=trim($row->rec_date);
			 //  $invoice_date=trim($row->invoice_date);
			  //  $invoice_date=getdisplaydate($invoice_date);
				// $sup_index=trim($row->sup_index);
				//$gst_number=getAfield($conn,"gst_number","parameter.supplier_m","where sup_index=$sup_index");
				//$sup_id=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$sup_index");
$salsql_gst="SELECT  pack, qty, mrp, cr, sr, 
				amount,supplier_rate,discount,cgst, sgst, igst, ugst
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
							$amount1=$row_gst->amount;
							$supplier_rate=$row_gst->supplier_rate;
							$discount=$row_gst->discount;
							
							$cgst=$row_gst->cgst;
							$sgst=$row_gst->sgst;
							$igst=$row_gst->igst;
							$ugst=$row_gst->ugst;
							
							$tot_gst=$cgst+$sgst+$igst+$ugst;
							
							 if($tot_gst==0)
							 {
							   $total_zero_amount=$total_zero_amount+$amount1;
							   
							   //$five_tax_amount=(($supplier_rate*$qty)*($tot_gst/100));
							   if($discount>0)
							   {
							   	$zero_discount_tax_amount=($discount)/100;
								$zero_tot_discount_tax_amount=$zero_tot_discount_tax_amount+$zero_discount_tax_amount;
							   }
							  // $total_five_tax_amount=$total_five_tax_amount+$five_tax_amount;
							 }
							
							
							 if($tot_gst==5)
							 {
							   $total_five_amount=$total_five_amount+$amount1;
							   
							   $five_tax_amount=(($supplier_rate*$qty)*($tot_gst/100));
							   if($discount>0)
							   {
							   	$five_discount_tax_amount=($five_tax_amount*$discount)/100;
								$five_tot_discount_tax_amount=$five_tot_discount_tax_amount+$five_discount_tax_amount;
								$five_tax_amount=$five_tax_amount-$five_discount_tax_amount;
							   }
							   else
							   {
							    $five_tax_amount=$five_tax_amount;
							   }
							 
							   $total_five_tax_amount=$total_five_tax_amount+$five_tax_amount;
							 }
							 if($tot_gst==12)
							 {
							$total_twelve_amount=$total_twelve_amount+$amount1;
							   
							  $twelve_tax_amount=(($supplier_rate*$qty)*($tot_gst/100));
							   if($discount>0)
							   {
							   $twelve_discount_tax_amount=($twelve_tax_amount*$discount)/100;
								$twelve_tot_discount_tax_amount=$twelve_tot_discount_tax_amount+$twelve_discount_tax_amount;
								$twelve_tax_amount=$twelve_tax_amount-$twelve_discount_tax_amount;
							   }
							   else
							   {
							    $twelve_tax_amount=$twelve_tax_amount;
							   }
							   
								$total_twelve_tax_amount=$total_twelve_tax_amount+$twelve_tax_amount;
							 }
							
							  if($tot_gst==18)
							 {
							   $total_eighteen_amount=$total_eighteen_amount+$amount1;
							   
							   $eighteen_tax_amount=(($supplier_rate*$qty)*($tot_gst/100));
							   if($discount>0)
							   {
							   	$eighteen_discount_tax_amount=($eighteen_tax_amount*$discount)/100;
								$eighteen_tot_discount_tax_amount=$eighteen_tot_discount_tax_amount+$eighteen_discount_tax_amount;
								$eighteen_tax_amount=$eighteen_tax_amount-$eighteen_discount_tax_amount;
							   }
							   else
							   {
							    $eighteen_tax_amount=$eighteen_tax_amount;
							   }
							   $total_eighteen_tax_amount=$total_eighteen_tax_amount+$eighteen_tax_amount;
							 }
							 if($tot_gst==28)
							 {
							   $total_twentyeight_amount=$total_twentyeight_amount+$amount1;
							   
							   $twentyeight_tax_amount=(($supplier_rate*$qty)*($tot_gst/100));
							   if($discount>0)
							   {
							   	$twentyeight_discount_tax_amount=($twentyeight_tax_amount*$discount)/100;
								$twentyeight_tot_discount_tax_amount=$twentyeight_tot_discount_tax_amount+$twentyeight_discount_tax_amount;
								$twentyeight_tax_amount=$twentyeight_tax_amount-$twentyeight_discount_tax_amount;
							   }
							   else
							   {
							    $twentyeight_tax_amount=$twentyeight_tax_amount;
							   }
							   $total_twentyeight_tax_amount=$total_twentyeight_tax_amount+$twentyeight_tax_amount;
							 }
							
				}
				
				
				 
				// echo "<br>total_five_amount====".$total_five_amount;
			  //   $total_five_tax_amount=($total_five_tax_amount-$five_tot_discount_tax_amount);
				 $total_five_tax_amount=round($total_five_tax_amount,2);
				 $total_five_Ex_amount=$total_five_amount-$total_five_tax_amount;
				 $total_five_Ex_amount=round($total_five_Ex_amount,2);
				 
				 //echo "<br>******************************************************";
				 
				  //echo "<br>total_twelve_amount====".$total_twelve_amount;
			     //$total_twelve_tax_amount=($total_twelve_tax_amount-$twelve_tot_discount_tax_amount);
			$total_twelve_tax_amount=round($total_twelve_tax_amount,2);
				 $total_twelve_Ex_amount=$total_twelve_amount-$total_twelve_tax_amount;
				 $total_twelve_Ex_amount=round($total_twelve_Ex_amount,2);
				 
				//echo "<br>******************************************************";
				 
				// echo "<br>total_eighteen_amount====".$total_eighteen_amount;
			   //  $total_eighteen_tax_amount=($total_eighteen_tax_amount-$eighteen_tot_discount_tax_amount);
				  $total_eighteen_tax_amount=round($total_eighteen_tax_amount,2);
				 $total_eighteen_Ex_amount=$total_eighteen_amount-$total_eighteen_tax_amount;
				  $total_eighteen_Ex_amount=round($total_eighteen_Ex_amount,2);
				 
				 //echo "<br>******************************************************";
				 
				 //echo "<br>total_twentyeight_amount====".$total_twentyeight_amount;
			    // $total_twentyeight_tax_amount=($total_twentyeight_tax_amount-$twentyeight_tot_discount_tax_amount);
				 $total_twentyeight_tax_amount=round($total_twentyeight_tax_amount,2);
				 $total_twentyeight_Ex_amount=$total_twentyeight_amount-$total_twentyeight_tax_amount;
				 $total_twentyeight_Ex_amount=round($total_twentyeight_Ex_amount,2);
			      
				 //echo "<br>******************************************************";
				 
				 $total_ex_amount=$total_zero_amount+$total_five_Ex_amount + $total_twelve_Ex_amount + $total_eighteen_Ex_amount + $total_twentyeight_Ex_amount ;
				 $total_tax_amount=$total_five_tax_amount + $total_twelve_tax_amount + $total_eighteen_tax_amount + $total_twentyeight_tax_amount ;
 			     $total_in_amount=$total_zero_amount+$total_five_amount + $total_twelve_amount + $total_eighteen_amount + $total_twentyeight_amount ;

				  
				
			   
	    }
		
		//$data2=array("TOTAL","","","",($tot_amount-$total_tax_amount_tot),$total_tax_amount_tot,$tot_amount);
		///$pdf->Row($data2,0);
}
?>

 <tr>				
									<td align="left">0</td>
									<td align="left"><?php echo $total_zero_amount ?></td>
									<td align="left">0</td>
									<td align="left"><?php echo $total_zero_amount ?></td>
		</tr>
		
	
     	<tr>				
									<td align="left">5</td>
									<td align="left"><?php echo $total_five_Ex_amount ?></td>
									<td align="left"><?php echo $total_five_tax_amount ?></td>
									<td align="left"><?php echo $total_five_amount ?></td>
		</tr>


		<tr>				
									<td align="left">12</td>
									<td align="left"><?php echo $total_twelve_Ex_amount ?></td>
									<td align="left"><?php echo $total_twelve_tax_amount ?></td>
									<td align="left"><?php echo $total_twelve_amount ?></td>
		</tr>

		<tr>				
									<td align="left">18</td>
									<td align="left"><?php echo $total_eighteen_Ex_amount ?></td>
									<td align="left"><?php echo $total_eighteen_tax_amount ?></td>
									<td align="left"><?php echo $total_eighteen_amount ?></td>
		</tr>

		<tr>				
									<td align="left">28</td>
									<td align="left"><?php echo $total_twentyeight_Ex_amount ?></td>
									<td align="left"><?php echo $total_twentyeight_tax_amount ?></td>
									<td align="left"><?php echo $total_twentyeight_amount ?></td>
		</tr>
		<tr>				
									<td align="left">Total</td>
									<td align="left"><?php echo $total_ex_amount ?></td>
									<td align="left"><?php echo $total_tax_amount ?></td>
									<td align="left"><?php echo $total_in_amount ?></td>
		</tr>

	   
	</table>