<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
$conn=dbconnect();
/********************************************************/
$date1=$_REQUEST['datep1'];
if($date1)
$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
$db_from=getdbdate($date2);
$qry=$_SESSION['qry_unsav_issu'];
$conn=dbconnect();
/********************************************************/
$date1=$_REQUEST['datep1'];
if($date1)
$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
$db_from=getdbdate($date2);
$qry=$_SESSION['qry_unsav_issu'];
$title_cnd=$_SESSION['title_issue_item'];
$countr_indx=$_REQUEST['countr'];
if($countr_indx)
$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");
/********************************************************/
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'unsaved_issue'.".xls");
?>
<table border=1>
	    <tr><td colspan="5"><h3><center><?php echo "HDS Paying Counter"; ?></center></h2></td></tr>
        <tr><td colspan="5"><h3><center><?php echo "Medical College Hospital, Trivandrum"; ?></center></h2></td></tr>
		<tr><td colspan="5"><h3><?php echo $title_cnd ?></h3></td></tr>
		<tr>
				<th align="left">Sl No.</th>
				<th align="left">Issue Id</th>
				<th align="left">Issue Date</th>
				<th align="left">Counter</th>
				<th align="left">Order Id</th>
				
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
				
			$issue_id=$Rows->issue_id;
			$issue_date=$Rows->issue_date;
			$dis_issue=getdisplaydate($issue_date);
			$counter_id=$Rows->counter_id;
			$corder_id=$Rows->corder_id;
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $issue_id ?></td>
			<td align="left"><?php echo $dis_issue ?></td>
			<td align="left"><?php echo $counter_id ?></td>
			<td align="left"><?php echo $corder_id ?></td>
			
		</tr>
		<?php
			$sl++;
		}
		?>
		
		<?php
		
		}
		?>
	</table>