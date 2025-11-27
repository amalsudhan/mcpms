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
$qry_bad=$_SESSION['qry_expire_stc'];
$title_exp=$_SESSION['title_expire'];
$counter_sel=$_SESSION['counter_sel'];
$counter_sel=1;
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'expire_stock'.".xls");

?>
<table border=1>
        <tr><td colspan="7"><h3><center>HDS Paying Counter</h3></center></td></tr>
        <tr><td colspan="7"><h3>Medical College Hospital, Trivandrum</h3></td></tr>
		<tr><td colspan="7"><h3><?php echo "Nearing Expiry ".$title_exp ?></h2></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Product Name</th>
				<th>Type</th>
				<th>Batch Id</th>
				<th>Exp Date</th>
				<th>Company Id</th>
				<th>Qty</th>
				
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry_bad);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
				
			$stock_godown_m_index=$Rows->stock_godown_m_index;
			$batch_id=$Rows->batch_id;
			$product_index=$Rows->product_index;
			$sel_price=$Rows->sel_price;
			$sql=pg_query($conn,"select description,ptype,comp_id from  parameter.product_m where product_index=$product_index  order by description asc");
		    $row=pg_fetch_object($sql);
		    $description=$row->description;
		    $ptype=$row->ptype;
		    $mfgr=$row->comp_id;
	        $expiry_date=$Rows->expiry_date;
			$dis_exp=getdisplayexpiry($expiry_date);
			
			if($counter_sel==1)
			$quantity=$Rows->quantity;
			else
			{
			 $quantity=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where 
					   stock_godown_m_index='$stock_godown_m_index' and  counter_index=$counter_sel ");
			}
			if($quantity<0)
			$quantity=0;
			$qntity_sum=$qntity_sum+$quantity;
		?>
		<tr>
			<td><?php echo $sl ?></td>
			<td><?php echo $description ?></td>
			<td><?php echo $ptype ?></td>
			<td><?php echo $batch_id ?></td>
			<td><?php echo $dis_exp ?></td>
			<td><?php echo $mfgr ?></td>
			<td><?php echo $quantity ?></td>
		</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td align="center" colspan="6">Total Qty</td>
			<td align="right"><?php echo $qntity_sum ?></td>
			
		</tr>
		<?php
		
		}
		?>
	</table>