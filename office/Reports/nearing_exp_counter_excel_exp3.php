<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$date1=$_REQUEST['datep1'];
if($date1)
		$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
		$db_from=getdbdate($date2);
//$qry=$_SESSION['table_qry_exp_counter'];
//$countr_indx=$_REQUEST['counter']; 


$qry=$_SESSION['table_qry_exp_counter2'];
$countr_indx=$_REQUEST['counter'];
if($countr_indx)
$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");
$companyid=$_REQUEST['company'];
if($companyid)
    $comp_cond="  and product_index in  (select product_index	from parameter.product_m where comp_index=$companyid ) order by expiry_date asc";
    else $comp_cond="";

	$qry.=$comp_cond;
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'exp_counter'.".xls");

?>
<table border=1>
<tr><td colspan="7"><h3><center><?php echo "HDS Paying Counter"; ?></center></h2></td></tr>
<?php
if($date1 && $date2)
	$title="Nearing Expiry At $countr_id From $date1 To $date2";
else
	$title="Nearing Expiry At $countr_id and Date $date1";
?>
		<tr><td colspan="5"><h3><?php echo $title ?></h2></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Product Name</th>
				<th>Type</th>
				<th>Batch</th>
				<th>Company</th>
				<th>Expiry</th>
				<th>Quantity</th>
				<th>C.Rate</th>
				<th>Total Amount</th>

		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
				
				$product_index=$Rows->product_index;
				$stock_godown_m_index=$Rows->stock_godown_m_index;
				$batch_id=$Rows->batch_id;
				$expiry_date=$Rows->expiry_date;
				$dis_exp=getdisplaydate($expiry_date);
				$cr=$Rows->cr;
				$product_index=$Rows->product_index;
				$qry_new = pg_query($conn, "select description,ptype,comp_id from parameter.product_m where product_index=$product_index order by description");
				if($row = pg_fetch_object($qry_new)) 
				 $desc = $row ->description;
				 $ptype = $row ->ptype;
				 $comp_id = $row ->comp_id;
				 if($counter_sel>0)
		 			$qty=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d","where stock_godown_m_index=$stock_godown_m_index and counter_index=$countr_indx");
				else
					$qty=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d","where stock_godown_m_index=$stock_godown_m_index ");

					$tot=$qty*$cr;
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $desc ?></td>
			<td align="left"><?php echo $ptype ?></td>
			<td align="left"><?php echo $batch_id ?></td>
			<td align="left"><?php echo $comp_id ?></td>
			<td align="left"><?php echo $expiry_date ?></td>
			<td align="left"><?php echo $qty ?></td>
			<td align="left"><?php echo $cr ?></td>
			<td align="left"><?php echo $tot ?></td>

		</tr>
		<?php
			$sl++;
		}
		?>
		<!--<tr>
			<td align="center" colspan="5">Total</td>
			<td align="right"><?php echo $sum_total ?></td>
		</tr>-->
		<?php
		}
		?>
	</table>