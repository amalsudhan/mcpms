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
				<th>Company Id</th>
				<th>Company Name</th>
				<th>Address</th>
				<th>City</th>
				<th>State</th>
				<th>PIN</th>
				<th>Phone</th>
				<th>Email</th>
				<th>Web</th>
				
				
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry_newprd);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
			$comp_index=$Rows->comp_index;
			$comp_id=$Rows->comp_id;
			$company_name=$Rows->company_name;
			$address=$Rows->address;
			$city=$Rows->city;
			$state=$Rows->state;
			$pincode=$Rows->pincode;
			$phone=$Rows->phone;
			$email=$Rows->email;
			$web=$Rows->web;
				
		?>
		<tr>
			<td align="left"><?php echo $sl ?></td>
			<td align="left"><?php echo $comp_id ?></td>
			<td align="left"><?php echo $company_name ?></td>
			<td align="left"><?php echo $address ?></td>
			<td align="left"><?php echo $city ?></td>
			<td align="left"><?php echo $state ?></td>
			<td align="left"><?php echo $pincode ?></td>
			<td align="left"><?php echo $phone ?></td>
			<td align="left"><?php echo $email ?></td>
			<td align="left"><?php echo $web ?></td>
			
		</tr>
		<?php
			$sl++;
			
		}
		?>
		
		<?php
		
		}
		?>
	</table>