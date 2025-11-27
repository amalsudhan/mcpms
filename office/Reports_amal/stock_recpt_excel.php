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
$qry_bad=$_SESSION['qry_stk_rec_reprt'];
$title_exp=$_SESSION['title_rec'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'bad_stock'.".xls");

?>
<table border=1>
		<tr><td colspan="8"><h2>HDS Paying Counter</h2></td></tr>
        <tr><td colspan="8"><h2>Medical College Hospital, Trivandrum</h2></td></tr>
		<tr><td colspan="8"><h3><?php echo $title_exp ?></h2></td></tr>
		<tr >
				<th align="left">Sl No.</th>
				<th align="left">Date</th>
				<th align="left">Ref.No</th>
				<th align="left">Product Name</th>
				<th align="left">Batch Id</th>
				<th align="left">Exp Date</th>
				<th align="left">Qty</th>
				<th align="right">Cost</th>
				
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry_bad);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
				
			$batch_id=$Rows->batch_id;
			$product_index=$Rows->product_index;
			$expiry_date=$Rows->expiry_date;
			$xreceipt_id=$Rows->xreceipt_id;
			$dis_exp=getdisplaydate($expiry_date);
			$rate=$Rows->rate;
			$qty_received=$Rows->qty_received;
			$xreceipt_dep_index=$Rows->xreceipt_dep_index;
			$xreceipt_index=$Rows->xreceipt_index;
			$xreceipt_date=getAfield($conn,"xreceipt_date","godown.exgodown_receipt_m","where xreceipt_index=$xreceipt_index");
			$dis_date=getdisplaydate($xreceipt_date);
			$qry_new = pg_query($conn, "select description,ptype,chemical_name,comp_id from parameter.product_m where product_index=$product_index");
			if($row = pg_fetch_object($qry_new)) 
			 $desc = $row ->description;
			 $cost=$rate*$qty_received;
			 $totl_amnt=$totl_amnt+$cost;
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $dis_date ?></td>
			<td align="left"><?php echo $xreceipt_id ?></td>
			<td align="left"><?php echo $desc ?></td>
			<td align="left"><?php echo $batch_id ?></td>
			<td align="left"><?php echo $dis_exp ?></td>
			<td align="left"><?php echo $qty_received ?></td>
			<td align="left"><?php echo $cost ?></td>
			</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td align="center" colspan="7"><b>Total Amount</b></td>
			<td align="right"><b><?php echo $totl_amnt ?></b></td>
			
		</tr>
		<?php
		
		}
		?>
	</table>