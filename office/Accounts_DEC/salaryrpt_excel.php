<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$reportQry=$_SESSION['sal_sql'];
//$title=$_SESSION['title'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'salaryrpt_excel'.".xls");

?>
<table border=1>


        <tr><td colspan="9" align="center"><h2><?php echo "PHARMACY MANAGEMENT SYSTEM"; ?></h2></td></tr>
        <tr><td colspan="9" align="center"><h3><?php echo "Salary Details"; ?></h3></td></tr>
		<tr >
  <tr  class ="search_result_tbl" >
  	  <th width="6%" height="32" scope="col">SL.No.</th>
    <th width="8%" scope="col">Employee ID</th>
	<th width="8%" scope="col">Employee Name</th>
   <th width="7%" scope="col">Pay Date</th> 
    <th width="6%" scope="col">Basic</th>
	 <th width="6%" scope="col">leave</th>
	 <th width="6%" scope="col">Deduction</th>
	  <th width="6%" scope="col">Allowance</th>
	   <th width="6%" scope="col">Salary</th>
  </tr>
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$reportQry);
		$sl=1;
		while($row=pg_fetch_object($pdf_qry))
		{
				$emp_id=$row->emp_id;
				$emp_index=$row->emp_index;
			    $emp_name=getAfield($conn,"emp_name","parameter.employee_m","where emp_index=$emp_index");
				$paydate=$row->paydate;
				$basic=$row->basic;
				$leave=$row->leave;
				$deduction=$row->deduction;
				$allowances=$row->allowances;
				$salary=$row->salary;
				?>
					<tr>
					<td height="33" scope="col"><?php echo $sl;?></td>
					<td scope="col"><?php echo $emp_id;?></td>
					<td scope="col"><?php echo $emp_name; ?></td>
					<td scope="col"><?php echo $paydate;?></td>	
					<td scope="col"><?php echo $basic;?></td>
					<td scope="col"><?php echo $leave; ?></td>
					<td scope="col"><?php echo $deduction;?></td>
					<td scope="col"><?php echo $allowances; ?></td>
					<td scope="col"><?php echo $salary; ?></td>
						
					</tr>
<?php
			$sl++;
		}
		?>
	</table>