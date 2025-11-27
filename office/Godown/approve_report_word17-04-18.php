<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
$conn=dbconnect();	
$order_indx=$_REQUEST['ord_index'];	

$filename="office_report";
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
<br><div align="left"><b>Purchase Indent</b></div>
<?php
$order_id=getAfield($conn,"order_id","godown.godown_order_m","where order_index=$order_indx");
$date=getAfield($conn,"ord_date","godown.godown_order_m","where order_index=$order_indx");
$dis_date=getdisplaydate($date);
$supplier_index=getAfield($conn,"supplier_index","godown.godown_order_m","where order_index=$order_indx");
$supplier_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$supplier_index");
?>
	<table  width="100%"  border="1" align="left">
		<tr>
			<td colspan="8">Order Id :<?php echo $order_id ?>    Date :<?php echo $dis_date ?>
			<br><br>Supplier :<?php echo $supplier_name ?></td>
		<tr>
		<tr>
			<th>Sl No</th>
			<th>Description</th>
			<th>Quantity</th>
			<th>Tstock</th>
			<th>Invoice No</th>
			<th>Date</th>
			<th>LP Qty</th>
			<th>Sales</th>
		<tr>
		<?php
			$sql_product="select * from godown.godown_order_d where order_index='$order_indx' order by order_dep_index";
			$sl=1;
			$qury_row=pg_query($conn,$sql_product);
			while($row=pg_fetch_object($qury_row))
			{
					
					$product_index=$row->product_index;
					$description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
					$quantity=$row->quantity;
					$stock1=$row->stock;
					$cstock=$row->counter_stock;
					$air_stock=get_air_stock($product_index);
					if($air_stock<0)
					$air_stock=0;
					$stock=$stock1+$air_stock+$cstock;
					$invoiceno=$row->invoiceno;
					$invoice_date=$row->invoice_date;
					$dis_inv_dat=getdisplaydate($invoice_date);
					$lp_qty=$row->lp_qty;
					$saleqry="select sum(sales_quantity) as sales from godown.stock_godown_d where stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_m where 
					product_index=$product_index)";
					$qury_row1=pg_query($conn,$saleqry);
					while($rows=pg_fetch_object($qury_row1))
					{
					$sales=$rows->sales;
					}
		?>
			<tr>
			<td align="center"><?php echo $sl ?></td>
			<td><?php echo $description ?></td>
			<td align="center"><?php echo $quantity ?></td>
			<td align="center"><?php echo $stock ?></td>
			<td align="center"><?php echo $invoiceno ?></td>
			<td align="center"><?php echo $dis_inv_dat ?></td>
			<td align="center"><?php echo $lp_qty ?></td>
			<td align="center"><?php echo $sales ?></td>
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
	<br>
	Remarks:-
	
</form>