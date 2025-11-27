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
$qry_bad=$_SESSION['qry_bad_stck'];
$title_exp=$_SESSION['title_exp'];
/**********************************************************************/
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'bad_stock'.".xls");
/**********************************************************************/
?>
<table border=1>
		<tr><td colspan="12"><h2>HDS Paying Counter</h2></td></tr>
        <tr><td colspan="12"><h2>Medical College Hospital, Trivandrum</h2></td></tr>
		<tr><td colspan="12"><h3><?php echo $title_exp ?></h3></td></tr>
		<tr>
				<th>Sl No.</th>
				<th>Counter</th>
				<th>Date</th>
				<th>Receipt id</th>
				<th>Product Name</th>
				<th>Product Type</th>
				<th>Company Id</th>
				<th>Batch Id</th>
				<th>Exp Date</th>
				<th>C.Rate</th>
				<th>Qty</th>
                <th>Type</th>
				<th>Cost</th>
               	</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry_bad);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
		
			 		$batch_id=$Rows->batch_id;
					$product_index=$Rows->product_index;
					$expiry_date=$Rows->expiry_date;
					$dis_exp=getdisplaydate($expiry_date);
					$rate=$Rows->rate;
					$qty_received=$Rows->qty_received;
					$cost=$rate * $qty_received;
					$totl_amnt=$totl_amnt + $cost;
					$xreceipt_index=$Rows->xreceipt_index;
					$receipt_id=$Rows->xreceipt_id;
					$xreceipt_date=getAfield($conn,"xreceipt_date","godown.exgodown_receipt_m","where xreceipt_index=$xreceipt_index");
					$dis_date=getdisplaydate($xreceipt_date);
					$qry_new = pg_query($conn, "select description,ptype,chemical_name,comp_id from parameter.product_m where product_index=$product_index");
					if($row = pg_fetch_object($qry_new)) 
					 $desc = $row ->description;
					 $ptype = $row ->ptype;
					 $comp_id = $row ->comp_id;
					 $ind=$Rows->xreceipt_index;
		 
		 $type=getAfield($conn,"ptype","godown.exgodown_receipt_m","where  xreceipt_index='$ind'");
		 $type1=getAfield($conn,"categoryname","parameter.category","where  categoryshort='$type'");

		 $counter_index=getAfield($conn,"counter_index","godown.exgodown_receipt_m","where  xreceipt_index='$ind'");
         if($counter_index) $counter_name=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_index");
         else $counter_name="";
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $counter_name ?></td>

			<td align="left"><?php echo $dis_date ?></td>
			<td align="left"><?php echo $receipt_id ?></td>
			<td align="left"><?php echo $desc ?></td>
			<td align="left"><?php echo $ptype ?></td>
			<td align="left"><?php echo $comp_id ?></td>
			<td align="left"><?php echo $batch_id ?></td>
			<td align="left"><?php echo $dis_exp ?></td>
			<td align="left"><?php echo $rate ?></td>
			<td align="left"><?php echo $qty_received ?></td>
            <td align="left"><?php echo $type1;?></td> 
			<td align="right"><?php echo $cost ?></td>
			
           
			</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td align="center" colspan="10"><b>Total Amount</b></td>
			<td align="right"><b><?php echo $totl_amnt ?></b></td>
			
		</tr>
		<?php
		
		}
		?>
	</table>