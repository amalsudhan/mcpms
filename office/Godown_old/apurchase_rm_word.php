<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
$conn=dbconnect();	
$purch_rm_index=$_REQUEST['purch_rm_index'];	

$filename="purchase_rm_report";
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
<br><div align="left"><b>Raw Meterial Purchase Details</b></div>
<?php
$purchase_no=getAfield($conn,"purchase_no","godown.rm_purchase_m","where purchase_id=$purch_rm_index");
$date=getAfield($conn,"puchase_date","godown.rm_purchase_m","where purchase_id=$purch_rm_index");
$dis_date=getdisplaydate($date);
$purchase_details=getAfield($conn,"purchase_details","godown.rm_purchase_m","where purchase_id=$purch_rm_index");
$remarks=getAfield($conn,"remarks","godown.rm_purchase_m","where purchase_id=$purch_rm_index");
?>

	<table  width="100%"  border="1" align="left">
		<tr>
			<td colspan="3">Purchase No :<?php echo $purchase_no ?>    Date :<?php echo $dis_date ?>
			<br><br>Purchase Details :<?php echo $purchase_details ?>    Remarks :<?php echo $remarks ?></td>
		<tr>
		<tr>
			<th>Sl No</th>
			<th>Material</th>
			<th>Quantity</th>
			<th>Unit</th>
			<th>Total Amount</th>
		<tr>
		<?php
			$sql_product="select * from godown.rm_purchase_d where purchase_id='$purch_rm_index' order by purchase_dep_id";
			$sl=1;
			$qury_row=pg_query($conn,$sql_product);
			while($row=pg_fetch_object($qury_row))
			{
					
					$material=$row->material;
					$quantity=$row->quantity;
					$unit=$row->unit;
					$material_cost=$row->material_cost;
		
		?>
	  <tr>
			<td align="center"><?php echo $sl ?></td>
			<td><?php echo $material ?></td>
			<td align="center"><?php echo $quantity ?></td>
			<td align="center"><?php echo $unit ?></td>
			<td align="center"><?php echo $material_cost ?></td>
	  <tr>
		<?php
				$sl++;
			}
		
		?>
	  <tr>
			<td align="center" colspan="3">Total</td>
			<td align="center" colspan="3"><?php echo $total ?></td>
	  </tr>
	</table>
	<br>
	Prepared By
	<br>
	<br>
	
	Pharmacy Supervisor &nbsp;&nbsp;&nbsp;Officer-In-Charge&nbsp;&nbsp;&nbsp;Supdt.& Secretary
	<br>
	
</form>