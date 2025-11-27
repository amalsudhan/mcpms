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

?>
<table border=1>

		<tr><td colspan="6" align="center"><h2><?php echo "PHARMACY MANAGEMENT SYSTEM"; ?></h2></td></tr>
        <tr><td colspan="6" align="center"><h3><?php echo "EMPLOYEE DETAILS"; ?></h3></td></tr>

		<!--<tr><td colspan="4" align="center"><h3><?php echo $title; ?></h3></td></tr>-->
		<tr >
  <tr  class ="search_result_tbl" >
  	  <th width="6%" height="32" scope="col">SL.No.</th>
    <th width="8%" scope="col">Employee Name</th>
    <th width="6%" scope="col">Address</th>
    <th width="7%" scope="col">Date of Birth</th> 
    <th width="6%" scope="col">Basic</th>
    <th width="7%" scope="col">Date of Joining</th> 
  </tr>
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$qry);
		$sl=1;
		while($rslt_row=pg_fetch_object($pdf_qry))
		{
					$empname = $rslt_row -> emp_name;
					$address = $rslt_row -> address;
					$dobdate = $rslt_row -> dob;
					$dobdate=getdisplaydate($dobdate);
					$basic = $rslt_row -> basic;
					$dojdate = $rslt_row -> djoin;
					$dojdate=getdisplaydate($dojdate);
					?>
					<tr>
					<td height="33" scope="col"><?php echo $sl;?></td>
					<td scope="col"><?php echo $empname;?></td>
					<td scope="col"><?php echo $address; ?></td>
					<td scope="col"><?php echo $dobdate;?></td>	
                    <td scope="col"><?php echo $basic; ?></td>
					<td scope="col"><?php echo $dojdate;?></td>	
					</tr>
<?php
			$sl++;
		}
		?>
	</table>