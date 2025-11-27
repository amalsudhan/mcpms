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


        <tr><td colspan="14" align="center"><h2><?php echo "HDS PAYING COUNTER"; ?></h2></td></tr>
		<tr><td colspan="14" align="center"><h3><?php echo "Medical College Hospital, Trivandrum"; ?></h3></td></tr>
        <tr><td colspan="14" align="center"><h3><?php echo "Salary Details"; ?></h3></td></tr>
		
  <tr  class ="search_result_tbl" >
  	  <th width="6%" height="32" scope="col">SL.No.</th>
    <th width="8%" scope="col">Employee ID</th>
	<th width="8%" scope="col">Employee Name</th>
   <th width="7%" scope="col">Pay Date</th> 
    <th width="6%" scope="col">Basic</th>
	<th width="6%" scope="col">PF</th>
	<th width="6%" scope="col">ESI</th>
	<th width="6%" scope="col">Advance</th>
	<th width="6%" scope="col">Deductions</th>
	<th width="6%" scope="col">Other Deductions</th>
	<th width="6%" scope="col">OT</th>
	<th width="6%" scope="col">Allowance</th>
	<th width="6%" scope="col">leave</th>
	<th width="6%" scope="col">Salary</th>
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
				$pf=$row->pf;
				$esi=$row->esi;
				$advance=$row->advance;
				$other_deduction=$row->other_deduction;
				$overtime=$row->overtime;
				$tot_leav=$tot_leav + $leave;
				$tot_salary=$tot_salary + $salary;
				?>
					<tr>
					<td height="33" scope="col" align="left"><?php echo $sl;?></td>
					<td scope="col" align="left"><?php echo $emp_id;?></td>
					<td scope="col" align="left"><?php echo $emp_name; ?></td>
					<td scope="col" align="left"><?php echo $paydate;?></td>	
					<td scope="col" align="left"><?php echo $basic;?></td>
					<td scope="col" align="left"><?php echo $pf;?></td>
					<td scope="col" align="left"><?php echo $esi;?></td>
					<td scope="col" align="left"><?php echo $advance;?></td>
					<td scope="col" align="left"><?php echo $deduction;?></td>
					<td scope="col" align="left"><?php echo $other_deduction;?></td>
					<td scope="col" align="left"><?php echo $overtime; ?></td>
					<td scope="col" align="left"><?php echo $allowances;?></td>
					<td scope="col" align="right"><?php echo $leave; ?></td>
					<td scope="col" align="right"><?php echo $salary; ?></td>
						
					</tr>
<?php
			$sl++;
		}
		?>
		<tr><b><td colspan=" 12" align="center">Total </td><td align="right"><?php echo $tot_leav;?></td><td align="right"><?php echo $tot_salary;?></td></b></tr>
	<!--	<tr><td colspan=" 13" align="center">Total Salary</td><td align="right"><?php echo $tot_salary;?></td></tr>-->
		
	</table>