<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
$conn=dbconnect();	
$order_indx=$_REQUEST['ord_index'];	

$filename="approve_report";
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
<br><div align="left"><b>Purchase Order</b></div>
<?php
$order_id=getAfield($conn,"order_id","godown.godown_order_m","where order_index=$order_indx");
$date=getAfield($conn,"ord_date","godown.godown_order_m","where order_index=$order_indx");
$dis_date=getdisplaydate($date);
$supplier_index=getAfield($conn,"supplier_index","godown.godown_order_m","where order_index=$order_indx");
$supplier_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$supplier_index");
?>

	<table  width="100%"  border="1" align="left">
		<tr>
			<td colspan="3">Order Id :<?php echo $order_id ?>    Date :<?php echo $dis_date ?>
			<br><br>Supplier :<?php echo $supplier_name ?></td>
		<tr>
		<tr>
			<th>Sl No</th>
			<th>Description</th>
			<th>Quantity</th>
			<th>Net Rate</th>
			
		<tr>
		<?php
			$sql_product="select * from godown.godown_order_d where order_index='$order_indx' order by order_dep_index";
			$sl=1;
			$qury_row=pg_query($conn,$sql_product);
			while($row=pg_fetch_object($qury_row))
			{
					
					$product_index=$row->product_index;
					$invoiceno=$row->invoiceno;
					$description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
					//$net_rate=getAfield($conn,"supplier_rate","godown.purchase_invoice_d","where product_index=$product_index and invoiceno='$invoiceno'");
					//$net_rate=getAfield($conn,"cr","godown.purchase_invoice_d","where product_index=$product_index and invoiceno='$invoiceno'");
		$c_rate=getAfield($conn,"cr","godown.purchase_invoice_d","where product_index=$product_index and invoiceno='$invoiceno'");
		$pack=getAfield($conn,"pack","godown.purchase_invoice_d","where product_index=$product_index and invoiceno='$invoiceno'");
		$net_rate=$c_rate/$pack;
		if($net_rate==0 || $net_rate=='')
		{
		$net_rate=0;
		}
							
					$net_rate=round($net_rate,2);
					$quantity=$row->quantity;
					$cost=$quantity*$net_rate;
					$total=$total+$cost;
		?>
	  <tr>
			<td align="center"><?php echo $sl ?></td>
			<td><?php echo $description ?></td>
			<td align="center"><?php echo $quantity ?></td>
			<!--<td align="center"><?php echo $cost ?></td>-->
			<td align="center"><?php echo $net_rate ?></td>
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
	<br>
	NB :1  Subjected to all Offers and discounts<br>
		2  Net Rate Inclusive Of All Taxes
    </p>
</form>