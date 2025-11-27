<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
$conn=dbconnect();
/***************************************************************/
$date1=$_REQUEST['datep1'];
if($date1)
$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
$db_from=getdbdate($date2);
$qry=$_SESSION['qry_raw_issu'];
/***************************************************************/
$search_by=$_SESSION['search_by'];
$search_type=$_SESSION['search_type'];
$search_value=$_REQUEST['serch_val'];
$title_cnd=$_SESSION['title_issue_rawRM'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'raw_issue'.".xls");

?>
<table border=1>
         <tr><td colspan="9"><h3><center><?php echo "HDS Paying Counter"; ?></center></h2></td></tr>
        <tr><td colspan="9"><h3><center><?php echo "Medical College Hospital, Trivandrum"; ?></center></h2></td></tr>
		<tr><td colspan="9"><h3><?php echo $title_cnd ?></h2></td></tr>
		<tr >
				<th align="left">Sl No.</th>
				<th align="left">Product Name</th>
				<th align="left">Type</th>
				<th align="left">Company Id</th>
				<th align="left">Issue Date</th>
				<th align="left">Issue Id</th>
				<th align="left">Batch</th>
				<th align="left">Expiry</th>
				<th align="right">Qty</th>
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		 $sl=1;
		 while($Rows=pg_fetch_object($pdf_qry))
		 {
				
			$batch_id=$Rows->batch_id;
			$product_index=$Rows->product_index;
			if($product_index)
			{
				$qry_prodct=pg_query($conn,"select description,ptype,comp_id from parameter.product_m
				    where product_index='$product_index'");
				if($produ=pg_fetch_object($qry_prodct))
				{
					$description=$produ->description;
					$ptype=$produ->ptype;
					$comp_id=$produ->comp_id;
				}
			
			}
			$rm_issue_index=$Rows->rm_issue_index;
			if($rm_issue_index)
			{
				$qry_issu=pg_query($conn,"select issue_date,issue_id from godown.rm_issue_m where rm_issue_index='$rm_issue_index'");
				if($issue=pg_fetch_object($qry_issu))
				{
					$issue_date=$issue->issue_date;
					$dis_issue=getdisplaydate($issue_date);
					$issue_id=$issue->issue_id;
					
				}
			}
			$qty_issued=$Rows->qty_issued;
			$expiry_date=$Rows->expiry_date;
			$dis_expire=getdisplayexpiry($expiry_date);
			
			$tot_qty=$tot_qty+$qty_issued;
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $description ?></td>
			<td align="left"><?php echo $ptype ?></td>
			<td align="left"><?php echo $comp_id ?></td>
			<td align="left"><?php echo $dis_issue ?></td>
			<td align="left"><?php echo $issue_id ?></td>
			<td align="left"><?php echo $batch_id ?></td>
			<td align="left"><?php echo $dis_expire ?></td>
			<td align="right"><?php echo $qty_issued ?></td>
		</tr>
		<?php
			$sl++;
		}
		?>
		<tr>
			<td align="right" colspan="8">Total Quantity</td>
			<td align="right"><?php echo $tot_qty ?></td>
			
		</tr>
		<?php
		
		}
		?>
	</table>