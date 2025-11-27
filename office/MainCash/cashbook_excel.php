<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$cash_Qry=$_SESSION['collectionsql'];
$sel=$_SESSION['receiptsql'];
$excsql= $_SESSION['expensesql'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'cashbook_excel'.".xls");
?>
<table  width="100%" border="1">

	<tr><td colspan="3" align="center"><h2><?php echo "MAINCASH REPORT"; ?></h2></td></tr>
    <tr><td colspan="3" align="center"><h3><?php echo "PHARMACY MANAGEMENT SYSTEM"; ?></h3></td></tr>
    <tr>
      <th height="32" colspan="1" scope="col"></th>
      <th colspan="1" >Opening Balance </th>
      <th colspan="1" ><?php  echo "0";?></th>
    </tr>
    <tr>
	<td>
	<!-------------------------------------------------------------------------------->
	<table align="left" border="1">
		<tr>
			<th width="6%" height="32" scope="col">SL.No.</th>
			<th width="8%" >Counter</th>
			<th width="6%">Shift1</th>
			<th width="7%" >Shift2</th> 
			<th width="8%" >Shift3</th>
		</tr>
	<?php
		   $i=1; 
		  $excel_qry=pg_query($conn,$cash_Qry);
		   while( $row=pg_fetch_object($excel_qry))
			{
		        $date1=$row->cdate;
				$counter=$row->counter_id;
				$s1=$row->shift1;
				$s2=$row->shift2;
				$s3=$row->shift3;
				$totalshiftamount=$s1+$s2+$s3;
				$totalcollectionamount+=$totalshiftamount;
				$i++;
	?>
	             <th width="6%" height="32" scope="col"><?php echo $i;?></th>
				 <th width="8%"><?php echo $counter ;?></th>
				 <th width="6%"><?php echo $s1;?></th>
				 <th width="7%"><?php echo $s2 ;?></th>
				 <th width="8%"> <?php echo $s3 ;?></th></tr>
	<?php }?>
	<tr>
		  <td height="33" colspan="2" scope="col">Total Daily Collection Amount: </td>
		  <td colspan="3" scope="col"><?php echo $totalcollectionamount;?></td>
		  
     </tr>
	</table></td>
	<!-------------------------------------------------------------------------------->
	<td><table align="center" border="1">
	<tr>
		<th width="6%">Receipt Type </th>
		<th width="6%" >Receipt Amount</th>
	</tr>
	  <?php
				$result1=pg_query($conn,$sel);
				while($rows1=pg_fetch_object($result1))
				{
						$rctype=$rows1->rtype;
						$rcamount=$rows1->amount;
						$dailyrcamount+=$rcamount;
						$totexp=0;
						$totrecptamount=$dailyrcamount+$totalcollectionamount;
		?>      
						<tr><th width="6%"><?php echo $rctype; ?></th>
					    <th width="6%"> <?php echo $rcamount;?></th></tr>
		<?php
		}
	    ?>
		<tr>
			  <td scope="col">Total Daily Receipt Amount :</td>
			  <td ><?php echo $dailyrcamount;?></td>
        </tr>
	</table></td>
	<!-------------------------------------------------------------------------------->
	<td><table align="right" border="1">
	<tr>
		<th width="6%" >Expense Type</th>
		<th width="6%" >Expense Amount</th>
	</tr>
	<?php
			$result=pg_query($conn,$excsql);
			 while($exrows=pg_fetch_object($result))
			 {    
				   $extype=""; 
				   $examount="";
				   $extype=$exrows->etype;
				   $examount=$exrows->amount;
				   $totalexamount+=$examount;
				   
	?>
			<tr><th width="6%"><?php echo $extype; ?></th>
			<th width="6%" ><?php echo $examount; ?></th></tr>
	 <?php
		} //while($exrows=pg_fetch_object($result))
		  $colosing=$totrecptamount-$totalexamount;
	 ?>
	 <tr>
		  <td >Total Daily Expense Amount: </td>
		  <td ><?php echo $totalexamount;?></td>
     </tr>
	</table></td>
    </tr>
  <!-------------------------------------------------------------------------------->
  <tr>
	  <td height="33" colspan="1" scope="col">Total Daily Receipt Amount :</td>
	  <td colspan="1" scope="col"><?php echo  $totrecptamount;?></td>
   </tr>
  <!-------------------------------------------------------------------------------->
	<tr>
		  <td height="33" colspan="1" scope="col">Total Expense Amount: </td>
		  <td colspan="1" scope="col"><?php  echo $totalexamount; ?></td>
	</tr>
	<!-------------------------------------------------------------------------------->
	<tr>
		  <td height="33" colspan="1" scope="col">Closing Balance </td>
		  <td colspan="1" scope="col"><?php echo $colosing; ?></td>
   </tr>
	</table>
