<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
/*************************************************************************/
$conn=dbconnect();
$date1=$_REQUEST['datep1'];
if($date1)
$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
$db_from=getdbdate($date2);
$serch_val=$_REQUEST['serch_val'];
$qry_exahst=$_SESSION['qry_exhast_rprt'];
$title_exhast=$_SESSION['title_exhast'];
/************************************************************************/
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'exhausted_stock'.".xls");
/************************************************************************/
?>
<table border=1>
        <tr><td colspan="6"><h2>HDS Paying Counter</h2></td></tr>
        <tr><td colspan="6"><h2>Medical College Hospital, Trivandrum</h2></td></tr>
		<tr><td colspan="6"><h3><?php echo $title_exhast ?></h2></td></tr>
		<tr >
				<th align="left">Sl No.</th>
				<th align="left">Product Name</th>
				<th align="left">Type</th>
				<th align="left">Company Id</th>
				<th align="left">Qty</th>
                <th align="left">Counter Stock</th>
                
				
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry_exahst);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
			$stock_godown_m_index=$Rows->stock_godown_m_index;
			$product_index=$Rows->product_index;
			$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
			$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
			$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
			$quantity=getAfield($conn,"quantity","godown.stock_godown_m","where product_index='$product_index'");
			$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index'");
			$countr_stck=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d",
			                       "where stock_godown_m_index='$stock_godown_m_index'");
			//$countr_stck=get_Counter_stock_n($conn,$product_index);
			if(!$countr_stck)
			$countr_stck=0;
			if($quantity==0)
			{
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $description ?></td>
			<td align="left"><?php echo $ptype ?></td>
			<td align="left"><?php echo $mfgr ?></td>
			<td align="left"><?php echo $quantity ?></td>
			<td align="left"><?php echo $countr_stck ?></td>
		</tr>
		<?php
			$sl++;
			}
		}
		?>
		<?php
		
		}
		?>
	</table>