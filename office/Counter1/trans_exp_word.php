<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
$conn=dbconnect();	
$expir_indx=$_REQUEST['expir_indx'];

$filename="transfer_expire";
header("Content-Type: application/vnd.ms-word");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".$filename.".doc");
//$agent->init();
?>
<form name="form1" id="form1" method="post">
HDS Paying Counter
<br>Medical College Hospital, Trivandrum
<br>
<br><div align="left"><b>Transfer To Expiry Godown</b></div>
<?php
$cdamage_id=getAfield($conn,"cdamage_id","counter.counter_damaged_stock_m","where cdamage_index=$expir_indx");
$date=getAfield($conn,"cdamage_date","counter.counter_damaged_stock_m","where cdamage_index=$expir_indx");
$dis_date=getdisplaydate($date);
$dtype=getAfield($conn,"dtype","counter.counter_damaged_stock_m","where cdamage_index=$expir_indx");
$dtype_dis=getAfield($conn,"categoryname","parameter.category","where categoryshort='$dtype'");
$userid=getAfield($conn,"userid","counter.counter_damaged_stock_m","where cdamage_index=$expir_indx");
$remarks=getAfield($conn,"remarks","counter.counter_damaged_stock_m","where cdamage_index=$expir_indx");
$total=getAfield($conn,"total","counter.counter_damaged_stock_m","where cdamage_index=$expir_indx");
$select_user="SELECT employeename from security.userdetails where userid=$userid";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
?>
	<table  width="100%"  border="1" align="left">
		<tr>
			<td colspan="8">Transfer Id :<?php echo $cdamage_id ?>    Date :<?php echo $dis_date ?>
			<br><br>Type :<?php echo $dtype_dis ?></td>
		<tr>
		<tr>
			<th>Sl No</th>
			<th>Product Name</th>
			<th>Type</th>
			<th>Comp Id</th>
			<th>Batch Id</th>
			<th>Expiry</th>
			<th>Rate</th>
			<th>Qty</th>
			<th>Amount(Rs)</th>
		<tr>
		<?php
			$sql_product="select * from counter.counter_damaged_stock_d where cdamage_index='$expir_indx' order by cdamage_dep_index";
			$sl=1;
			$qury_row=pg_query($conn,$sql_product);
			while($row=pg_fetch_object($qury_row))
			{
					
				$product_index=$row->product_index;
				$batch_id=$row->batch_id;
				$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
				$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
				$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
				$expiry_date=$row->expiry_date;
				$dis_expir=getdisplaydate($expiry_date);
				$rate=$row->rate;
				$quantity=$row->quantity;
				$amount=$quantity*$rate;
		
		?>
			<tr>
			<td align="center"><?php echo $sl ?></td>
			<td><?php echo $description ?></td>
			<td align="center"><?php echo $ptype ?></td>
			<td align="center"><?php echo $comp_id ?></td>
			<td align="center"><?php echo $batch_id ?></td>
			<td align="center"><?php echo $dis_expir ?></td>
			<td align="center"><?php echo $rate ?></td>
			<td align="center"><?php echo $quantity ?></td>
			<td align="center"><?php echo $amount ?></td>
		<tr>
		<?php
				$sl++;
				
			}
		
		?>
		<tr>
			<td align="center" colspan="7">Total</td>
			<td align="center" colspan="2"><?php echo $total ?></td>
		</tr>
	</table>
	
	<br>
	<br>
	
	Pharmacy Supervisor &nbsp;&nbsp;&nbsp;Officer-In-Charge&nbsp;&nbsp;&nbsp;Supdt.& Secretary
	<br>
	<br>
	Remarks:-
	<br>
	<br>
	<br>
	<br>
	<br>
	<br>
	Prepared By <?php echo $employ_name; ?>
	
</form>