<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
$conn=dbconnect();
/**********************************************************************/
$date1=$_REQUEST['datep1'];
if($date1)
$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
$db_from=getdbdate($date2);
$qry_bad=$_SESSION['qry_bad_stc'];
$title_exp=$_SESSION['title_exp'];
/**********************************************************************/
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'bad_stock'.".xls");
/**********************************************************************/
?>
<table border=1>
		<tr><td colspan="10"><h2>HDS Paying Counter</h2></td></tr>
        <tr><td colspan="10"><h2>Medical College Hospital, Trivandrum</h2></td></tr>
		<tr><td colspan="10"><h3><?php echo $title_exp ?></h2></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Date</th>
				<th>Product Name</th>
				<th>Type</th>
				<th>Company Id</th>
				<th>Batch Id</th>
				<th>Exp Date</th>
				<th>Cost</th>
				<th>Qty</th>
                <th>Rate</th>
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry_bad);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
		
			 		$cdamage_index=$Rows->cdamage_index;
		            $batch_id=$Rows->batch_id;
		            $product_index=$Rows->product_index;
		            $description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
		            $ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
		            $comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
		            $date_d=getAfield($conn,"cdamage_date","counter.counter_damaged_stock_m","where cdamage_index='$cdamage_index'");
		            $dis_date=getdisplaydate($date_d);
		            $expiry_date=$Rows->expiry_date;
		            $dis_exp=getdisplaydate($expiry_date);
		            $quantity=$Rows->quantity;
		            $rate=$Rows->rate;
		            $amnt=$quantity*$rate;
		            $totl_amnt=$totl_amnt+$amnt;
		?>
		<tr>
			<td><?php echo $sl ?></td>
			<td><?php echo $dis_date ?></td>
			<td><?php echo $description ?></td>
			<td><?php echo $ptype ?></td>
			<td><?php echo $comp_id ?></td>
			<td><?php echo $batch_id ?></td>
			<td><?php echo $dis_exp ?></td>
			<td><?php echo $rate ?></td>
			<td><?php echo $quantity ?></td>
            <th><?php echo $amnt ?></th>
			</tr>
		<?php
			$sl++;
		}
		?>
		<!--<tr>
			<td align="center" colspan="8">Total Amount</td>
			<td align="center"><?php echo $totl_amnt ?></td>
			
		</tr>-->
		<?php
		
		}
		?>
	</table>