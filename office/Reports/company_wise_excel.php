<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();

$qry=$_SESSION['qry_status_rprt'];
$product_index=$_SESSION['prdct'];

$title_cnd=$_SESSION['title_order_rprt'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'company_wise'.".xls");

?>
<table border=1>

		<tr><td colspan="4"><h3><center>HDS Paying Counter</center></h2></td></tr>
        <tr><td colspan="4"><h3><center>Medical College Hospital, Trivandrum</center></h2></td></tr>
        <tr><td colspan="4"><h3><?php echo $title_cnd ?></h2></td></tr>
		<tr>
				<th align="left">Sl No.</th>
				<th align="left">Supplier</th>
				<th align="left">Order Date</th>
				<th align="left">Order Date</th>
				<th align="left">Status</th>
				
		</tr>
		<?php
		echo $qry;
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
			$order_index=$Rows->order_index;
			$order_id=$Rows->order_id;
			$ord_date=$Rows->ord_date;
			$dis_order=getdisplaydate($ord_date);
			$status=$Rows->status;
			$supplier_index=$Rows->supplier_index;
			$sup_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index='$supplier_index'");
				
			
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $sup_name ?></td>
			<td align="left"><?php echo $order_id ?></td>
			<td align="left"><?php echo $dis_order ?></td>
			<td align="left"><?php echo $status ?></td>
		</tr>
		<?php
			$sl++;
		}
		
		
	}
		?>
	</table>