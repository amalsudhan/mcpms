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
$qry=$_SESSION['table_qry'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'sales_ledger'.".xls");

?>
<table border=1>
<tr><td colspan="7"><h3><center><?php echo "USER LOG DETAILS"; ?></center></h2></td></tr>
<?php
if($date1 && $date2)
	$title="User Log Details From $date1 To $date2";
else
	$title="User Log Details Of Date $date1";
?>
		<tr><td colspan="5"><h3><?php echo $title ?></h2></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>User Name</th>
				<th>Date</th>
				<th>Time</th>
				<th>Action</th>
				<th>Module</th>
				<th>Menu</th>
				<th>Sub Menu</th>
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
		$employeename=$Rows->employeename;
		$activitydate=$Rows->activitydate;
		$dis_activitydate=getdisplaydate($activitydate);
		$activityflag=$Rows->activityflag;
		$activitytime=$Rows->activitytime;
		if($activityflag==1)
		{
		$activity="VIEW";
		}
		else if($activityflag==2)
		{
		$activity="SAVE";
		}
		else if($activityflag==3)
		{
		$activity="UPDATE";
		}
		else if($activityflag==4)
		{
		$activity="DELETE";
		}
		else if($activityflag==5)
		{
		$activity="APPROVE";
		}
		else
		$activity=" ";
		$modulename=$Rows->modulename;
		$mainmenuname=$Rows->mainmenuname;
		$submenuname=$Rows->submenuname;
		?>
		<tr>
			<td><?php echo $sl ?></td>
			<td><?php echo $employeename ?></td>
			<td><?php echo $dis_activitydate ?></td>
			<td><?php echo $activitytime ?></td>
			<td><?php echo $activity ?></td>
			<td><?php echo $modulename ?></td>
			<td><?php echo $mainmenuname ?></td>
			<td><?php echo $submenuname ?></td>
		</tr>
		<?php
			$sl++;
		}
		?>
		
		<?php
		}
		?>
	</table>