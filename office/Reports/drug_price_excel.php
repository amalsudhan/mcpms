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
$qry_drug_stc=$_SESSION['qry_drug_stc'];
$qry_sub_drug=$_SESSION['qry_sub_drug'];
$qry_q=$_SESSION['qry_q'];
$title_exp=$_SESSION['title_exp'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'drug_price'.".xls");

?>
<table border=1>

		<tr><td colspan="7"><h3><?php echo $title_exp ?></h2></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Product Name</th>
				<th>Type</th>
				<th>Batch Id</th>
				<th>Company Id</th>
				<th>Cost</th>
				<th>Sales Count</th>
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry_drug_stc);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
			
			$batch_id=$Rows->batch_id;
			$product_index=$Rows->product_index;
			$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
			$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
			$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
			$qry_cnt_q=$qry_sub_drug.$qry_q." and product_index='$product_index' and batch_id='$batch_id' group by mrp";
			$sql_pro_cnt=pg_query($conn,$qry_cnt_q);
			if($cnt_rw=pg_fetch_object($sql_pro_cnt))
			{
				$cnt_pro=$cnt_rw->cnt_pro;
				$mrp=$cnt_rw->mrp;
			}
			$totl_cunt=$totl_cunt+$cnt_pro;
		?>
		<tr>
			<td><?php echo $sl ?></td>
			<td><?php echo $description ?></td>
			<td><?php echo $ptype ?></td>
			<td><?php echo $batch_id ?></td>
			<td><?php echo $mfgr ?></td>
			<td><?php echo $mrp ?></td>
			<td><?php echo $cnt_pro ?></td>
		</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td align="center" colspan="6">Total</td>
			<td align="center"><?php echo $totl_cunt ?></td>
			
		</tr>
		<?php
		
		}
		?>
	</table>