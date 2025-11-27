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
$serch_val=$_REQUEST['serch_val'];
$qry_newprd=$_SESSION['qry_newprd_rprt'];
$title_exhast=$_SESSION['title_exhast'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'new_prdct'.".xls");

?>
<table border=1>
		<tr><td colspan="4"><h2>HDS Paying Counter</h2></td></tr>
		<tr><td colspan="4"><h3><?php echo $title_exhast ?></h2></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Item Name</th>
				<th>Type</th>
				<th>Chemical Name</th>
				<th>Mfgr</th>
				<th>Batch</th>
				<th>Expiry</th>
				<th>C.Rate</th>
				<th>Quantity</th>
				<th>Price</th>
				<th>Cost</th>
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry_newprd); 
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
		$desc = $Rows ->description;
					$ptype = $Rows ->ptype;
						$chemical_name = $Rows ->chemical_name;
						 $comp_id = $Rows ->comp_id;
						  $exp_date = $Rows ->expiry_date;
						//  $dis_expire1=getdisplaydate($exp_dat);
						$newdate=split('-',$exp_date);
						$expiry_date=$newdate[1].'-'.$newdate[0];
						$batch_id=$Rows ->batch_id;
					 $qty_received=$Rows ->quantity;
					 $rate=$Rows ->cr;
					 $price=$Rows ->sel_price;
					$cost=$Rows ->cost;
		
		$cost=$rate * $qty_received;
		$tot_amnt=$tot_amnt+$cost;
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $desc ?></td>
			<td align="left"><?php echo $ptype ?></td>
			<td align="left"><?php echo $chemical_name ?></td>
			<td align="left"><?php echo $comp_id ?></td>
			<td align="left"><?php echo $batch_id ?></td>
			<td align="left"><?php echo $expiry_date ?></td>
			<td align="left"><?php echo $rate ?></td>
			<td align="left"><?php echo $qty_received ?></td>
			<td align="left"><?php echo $price ?></td>
			<td align="right"><?php echo $cost ?></td>
			</tr>
		<?php
			$sl++;
		
		}
		?>
			<tr>
			<td align="center" colspan=11><b>Total Amount</b></td>
			<td align="right"><b><?php echo $tot_amnt ?></b></td>
		<?php } ?>
			
		</tr>
		
	</table>