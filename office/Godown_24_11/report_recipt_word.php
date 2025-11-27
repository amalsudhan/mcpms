<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
$conn=dbconnect();	
$srecipt_index=$_REQUEST['recipt_index'];	

$filename="receipt_report";
header("Content-Type: application/vnd.ms-word");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".$filename.".doc");
//$agent->init();
?>
<form name="form1" id="form1" method="post">
Community Pharmacy Services
<br>Medical College Hospital, Trivandrum
<br>
<br><div align="left"><b>Solution Receipt</b></div>
<?php
$sreceipt_id=getAfield($conn,"sreceipt_id","godown.solution_receipt_m","where sreceipt_index=$srecipt_index");
$date=getAfield($conn,"sreceipt_date","godown.solution_receipt_m","where sreceipt_index=$srecipt_index");
$dis_date=getdisplaydate($date);
?>

	<table  width="100%"  border="1" align="left">
		<tr>
			<td colspan="3">Receipt Id :<?php echo $sreceipt_id ?>    Date :<?php echo $dis_date ?>
			</td>
		<tr>
		<tr>
			<th>Sl No</th>
			<th>Product Name</th>
			<th>Type</th>
			<th>Mfgr</th>
			<th>Batch No</th>
			<th>Expiry</th>
			<th>SR</th>
			<th>Rec Qty</th>
		<tr>
		<?php
			$sql_product="select * from godown.solution_receipt_d where sreceipt_index='$srecipt_index' order by sreceipt_dep_index";
			$sl=1;
			$qury_row=pg_query($conn,$sql_product);
			while($row=pg_fetch_object($qury_row))
			{
					
					$product_index=$row->product_index;
					$description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
					$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index=$product_index");
					$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index=$product_index");
					$batch_id=$row->batch_id;
					$expiry_date=$row->expiry_date;
					$dis_exp_dat=getdisplaydate($expiry_date);
					$sr=$row->sr;
					$qty_received=$row->qty_received;
		?>
	  <tr>
			<td align="center"><?php echo $sl ?></td>
			<td><?php echo $description ?></td>
			<td align="center"><?php echo $ptype ?></td>
			<td align="center"><?php echo $comp_id ?></td>
			<td align="center"><?php echo $batch_id ?></td>
			<td align="center"><?php echo $dis_exp_dat ?></td>
			<td align="center"><?php echo $sr ?></td>
			<td align="center"><?php echo $qty_received ?></td>
	  <tr>
		<?php
				$sl++;
			}
		
		?>
	  
	</table>
	<br>
	Prepared By
	<br>
	<br>
	
	Pharmacy Supervisor &nbsp;&nbsp;&nbsp;Officer-In-Charge&nbsp;&nbsp;&nbsp;Supdt.& Secretary
	<br>
	
</form>