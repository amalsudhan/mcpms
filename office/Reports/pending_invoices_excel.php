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


        <tr><td colspan="5" align="center"><h3><?php echo "HDS PAYING COUNTER"; ?></h3></td></tr>
        <tr><td colspan="5" align="center"><h4><?php echo "RETIREMENT LIST DETAILS"; ?></h4></td></tr>
		
  <tr  class ="search_result_tbl" >
  	  <th width="15" height="32" scope="col">SL.No.</th>
    <th width="50" scope="col">Employee ID</th>
	<th width="35" scope="col">Employee Name</th>
   <th width="35" scope="col">Joining Date</th> 
    <th width="35" scope="col">Retirement Date</th>
	 
  </tr>
		
		<?php
		$pdf_qry=pg_query($conn,$reportQry);
		$sl=1;
		while($row=pg_fetch_object($pdf_qry))
		{
				$emp_id=$row->emp_id;
				$emp_name=$row->emp_name;
				$djoin=$row->djoin;
				$djoin=getdisplaydate($djoin);
				$date_retirement=$row->date_retirement;
				$date_retirement=getdisplaydate($date_retirement);
				?>
					<tr>
					<td height="33" scope="col" align="left"><?php echo $sl;?></td>
					<td scope="col" align="left"><?php echo $emp_id;?></td>
					<td scope="col" align="left"><?php echo $emp_name; ?></td>
					<td scope="col" align="left"><?php echo $djoin;?></td>	
					<td scope="col" align="left"><?php echo $date_retirement;?></td>
					</tr>
<?php
			$sl++;
		}
		?>
	</table>