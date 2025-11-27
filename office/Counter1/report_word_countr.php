<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
$conn=dbconnect();	
$order_indx=$_REQUEST['ord_index'];

$filename="counter_order";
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
<br><div align="left"><b>Counter Intend</b></div>
<?php
$corder_id=getAfield($conn,"corder_id","counter.counter_order_m","where corder_index=$order_indx");
$date=getAfield($conn,"corder_date","counter.counter_order_m","where corder_index=$order_indx");
$dis_date=getdisplaydate($date);
$userid=getAfield($conn,"userid","counter.counter_order_m","where corder_index=$order_indx");
$select_user="SELECT employeename from security.userdetails where userid=$userid";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
?>

	<table  width="100%"  border="1" align="left">
		<tr>
			<td colspan="7">Order Id :<?php echo $corder_id ?>    Date :<?php echo $dis_date ?><br>
			<!--Order Id :<?php echo $corder_id ?>-->
			</td>
		<tr>
		<tr>
			<th>Sl No</th>
			<th>Product Name</th>
			<th>Qty</th>
			<th>Batch No</th>
			
		<tr>
		<?php
			$sql_product="select * from counter.counter_order_d where corder_index='$order_indx' order by corder_dep_index";
			$sl=1;
			$qury_row=pg_query($conn,$sql_product);
			while($row=pg_fetch_object($qury_row))
			{
					
					$product_index=$row->product_index;
					$description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
					$qty_ordered=$row->qty_ordered;
					$batch=$row->batch;

		
		?>
	  <tr>
			<td align="center"><?php echo $sl ?></td>
			<td><?php echo $description ?></td>
			<td align="center"><?php echo $qty_ordered ?></td>
			<td align="center"><?php echo $batch ?></td>
			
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