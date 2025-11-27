<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
$conn=dbconnect();	
$transfer_index=$_REQUEST['tra_index'];

$filename="transfernot";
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
<br><div align="left"><b>Stock Transfer Note</b></div>
<?php
$transfer_id=getAfield($conn,"transfer_id","counter.counter_transfer_m","where transfer_index=$transfer_index");
$date=getAfield($conn,"transfer_date","counter.counter_transfer_m","where transfer_index=$transfer_index");
$dis_date=getdisplaydate($date);
$cfrom=getAfield($conn,"cfrom","counter.counter_transfer_m","where transfer_index=$transfer_index");
$cto=getAfield($conn,"cto","counter.counter_transfer_m","where transfer_index=$transfer_index");
$userid=getAfield($conn,"userid","counter.counter_transfer_m","where transfer_index=$transfer_index");
$select_user="SELECT employeename from security.userdetails where userid=$userid";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
?>

	<table  width="100%"  border="1" align="left">
		<tr>
			<td colspan="3">Transfer Id :<?php echo $transfer_id ?>    Date :<?php echo $dis_date ?><br>
			From :<?php echo $cfrom ?>    To :<?php echo $cto ?>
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
			<th>Quantity</th>
		<tr>
		<?php
			$sql_product="select * from counter.counter_transfer_d where transfer_index='$transfer_index' order by transfer_dep_index";
			$sl=1;
			$qury_row=pg_query($conn,$sql_product);
			while($row=pg_fetch_object($qury_row))
			{
					
					$product_index=$row->product_index;
					$description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
					$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
					$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
					$batch_id=$row->batch_id;
					$expiry_date=$row->expiry_date;
					$dis_expire=getdisplayexpiry($expiry_date);
					$sr=$row->sr;
					$qty_transferred=$row->qty_transferred;
		?>
	  <tr>
			<td align="center"><?php echo $sl ?></td>
			<td><?php echo $description ?></td>
			<td align="center"><?php echo $ptype ?></td>
			<td align="center"><?php echo $comp_id ?></td>
			<td align="center"><?php echo $batch_id ?></td>
			<td align="center"><?php echo $dis_expire ?></td>
			<td align="center"><?php echo $sr ?></td>
			<td align="center"><?php echo $qty_transferred ?></td>
	  <tr>
		<?php
				$sl++;
			}
		
		?>
	  
	</table>
	<br>
	<br>
	<br>
	
	Pharmacy Supervisor &nbsp;&nbsp;&nbsp;Officer-In-Charge&nbsp;&nbsp;&nbsp;Supdt.& Secretary
	<br>
	<br>
	<br>
	<br>
	Prepared By <?php echo $employ_name; ?>
	
</form>