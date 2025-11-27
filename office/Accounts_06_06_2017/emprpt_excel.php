<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$qry=$_SESSION['empqry'];
$title=$_SESSION['title'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'emprpt_excel'.".xls");
$empname=$_REQUEST['empname']; 
$desig=$_REQUEST['desig'];
$addr=$_REQUEST['addr'];
$phone=$_REQUEST['phone'];
$blood=$_REQUEST['blood'];
$doj=$_REQUEST['doj'];
$dob=$_REQUEST['dob'];
$basic=$_REQUEST['basic'];
$dor=$_REQUEST['dor'];
$aadhar=$_REQUEST['aadhar'];
$countrow=0;
?>
<table border=1>

		<tr><td colspan="10" align="center"><h2><?php echo "HDS Paying Counter"; ?></h2></td></tr>
		<tr><td colspan="10" align="center"><h3><?php echo "Medical College Hospital, Trivandrum"; ?></h3></td></tr>
        <tr><td colspan="10" align="center"><h3><?php echo "Employee Details"; ?></h3></td></tr>

		<!--<tr><td colspan="4" align="center"><h3><?php echo $title; ?></h3></td></tr>-->
		<tr >
  <tr  class ="search_result_tbl" >
  	<th width="6%" height="32" scope="col">SL.No.</th>
	<?php 
	if($empname==1) {?>
    <th width="8%" scope="col">Employee Name</th>
	<?php $countrow++;} ?>
	<?php 
	if($desig==2) {?>
	<th width="8%" scope="col">Designation</th>
	<?php $countrow++;} ?>
	<?php 
	if($addr==3) {?>
    <th width="6%" scope="col">Address</th>
	<?php $countrow++;} ?>
	<?php 
	if($phone==4) {?>
	<th width="6%" scope="col">Ph.No</th>
	<?php $countrow++;} ?>
	  <?php 
	if($aadhar==10) {?>
    <th width="7%" scope="col">Aadhar No.</th> 
	 <?php $countrow++;} ?> 
	<?php 
	if($blood==5) {?>
	<th width="6%" scope="col">Blood Group</th>
	<?php $countrow++;} ?>
	<?php 
	if($dob==6) {?>
    <th width="7%" scope="col">Date of Birth</th> 
	<?php $countrow++;} ?>
	<?php 
	if($doj==7) {?>
	 <th width="7%" scope="col">Date of Joining</th>
	 <?php $countrow++;} ?> 
	 <?php 
	if($basic==8) {?>
    <th width="6%" scope="col">Basic</th>
	 <?php $countrow++;} ?> 
	  <?php 
	if($dor==9) {?>
    <th width="7%" scope="col">Date of Retirement</th> 
	 <?php $countrow++;} ?> 
	 
  </tr>
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry);
		$sl=1;
		while($rslt_row=pg_fetch_object($pdf_qry))
		{
					$empname1 = $rslt_row -> emp_name;
					$designation = $rslt_row -> designation;
					$phonenum = $rslt_row -> phone;
					$bloodg = $rslt_row -> blood_group;
					$dord = $rslt_row -> date_retirement;
					$dord=getdisplaydate($dord);
					$address = $rslt_row -> address;
					$dobdate = $rslt_row -> dob;
					$dobdate=getdisplaydate($dobdate);
					$basicpay = $rslt_row -> basic;
					$dojdate = $rslt_row -> djoin;
					$aadharno = $rslt_row -> adhar_no;
					$dojdate=getdisplaydate($dojdate);
					?>
					<tr>
					<td height="33" scope="col"><?php echo $sl;?></td>
					<?php 
					if($empname==1) { ?>
					<td scope="col" align="left"><?php echo $empname1;?></td>
					<?php } ?>
					<?php 
					if($desig==2) { ?>
					<td scope="col" align="left"><?php echo $designation;?></td>
					<?php } ?>
					<?php 
					if($addr==3) { ?>
					<td scope="col" align="left"><?php echo $address; ?></td>
					<?php } ?>
					<?php 
					if($phone==4) { ?>
					<td scope="col" align="left"><?php echo $phonenum; ?></td>
					<?php } ?>
					<?php 
					if($aadhar==10) { ?>
					<td scope="col" align="left"><?php echo $aadharno; ?></td>
					<?php } ?>
					<?php 
					if($blood==5) { ?>
					<td scope="col" align="left"><?php echo $bloodg; ?></td>
					<?php } ?>
					<?php 
					if($dob==6) { ?>
					<td scope="col" align="left"><?php echo $dobdate;?></td>	
					<?php } ?>
					<?php 
					if($doj==7) { ?>
					<td scope="col" align="left"><?php echo $dojdate;?></td>	
					<?php } ?>
					<?php 
					if($basic==8) { ?>
                    <td scope="col" align="right"><?php echo $basicpay; ?></td>
					<?php } ?>
					<?php 
					if($dor==9) { ?>
					<td scope="col" align="left"><?php echo $dord;?></td>	
					<?php } ?>
					</tr>
		<?php
			$sl++;
		}
		?>
	</table>