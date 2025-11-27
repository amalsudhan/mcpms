<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$qry=$_SESSION['ref_qry'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'cashbook_excel'.".xls");
 $setdate=$_SESSION['setdate'] ;
$startdate=$_SESSION['startdate'] ;

$enddate=$_SESSION['enddate'] ;
?>
<table border=1>

	<tr><td colspan="6" align="center"><h2><?php echo "HDS PAYING COUNTER"; ?></h2></td></tr>
    <tr><td colspan="6" align="center"><h3><?php echo "CASH BOOK"; ?></h3></td></tr>
	
<?php
$total_hand=0;
$open_bal=0;
$close_bal=0; 
//$days=dayCount($setdate,$startdate); 
$first_date = strtotime($setdate);
$second_date = strtotime($startdate);
$offset = $second_date-$first_date; 
$days= floor($offset/60/60/24); 
for($j=0;$j<$days;$j++)
{
//echo "<br>"."haiiiiiiiiiii".$j;
$open_bal=$open_bal+$close_bal;
//echo "<br>"."<br>"."Opening Balance--------------------------------".$open_bal;
$close_bal=0;


 $sel="select sum(amount) as tot from  accounts.cash_to_refund_d where rdate='$setdate' ";//refno_index is not null
				
		$res=pg_query($conn,$sel);
		$row=pg_fetch_object($res);
		$am=$row->tot;
$sel_main_amt="select sum(refund_amount) as amt from counter.refund_m where refund_date='$setdate' ";
			
		$selmainsult=pg_query($conn,$sel_main_amt);
		$rowresultmain=pg_fetch_object($selmainsult);
		$main_amt=$rowresultmain->amt;
		
	$close_bal=($open_bal+($am-$main_amt));
		 
		 
		  $date = new DateTime($setdate);
		  $date->modify('+1 day');
		  $setdate=$date->format('Y-m-d');	
		  
		 $open_bal=0;
			
} 
$open_bal=$close_bal;
		//  echo "<br>"."-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------"; 
		    
		 //  $days=dayCount($startdate,$enddate); 
		 $first_date = strtotime($startdate);
		$second_date = strtotime($enddate);
		$offset = $second_date-$first_date; 
		$days= floor($offset/60/60/24); 
		$days=$days+1;   

	for($i=0;$i<$days;$i++)
		   { 
		    $newDate = date("d-m-Y", strtotime($startdate));
		    $tot_amount=0;  $tot_refund_amount=0; 
			?>
			<tr><td colspan="4" align="left"><b><?php echo $newDate. 'Opening Balance';?></b></td><td colspan="2" align="right"><b><?php echo $open_bal;?></td></tr>
			<?php
					
			 $sql="select * from  accounts.cash_to_refund_d where rdate='$startdate' ";//refno_index is not null
			 $result=pg_query($conn,$sql);
			
				while($row=pg_fetch_object($result))
				{
				    $amount=$row->amount;
					$tot_amount=$tot_amount+$amount;
				    $refno=$row->refno;
					$person=getAfield($conn,"person","accounts.daily_expense_d","where refno='$refno'");
					?>
					<tr><td colspan="4" align="left"><?php echo 'Received From Main cash';?></td><td colspan="2" align="right"><?php echo $amount;?></td></tr>
					<tr><td colspan="6" align="left"><?php echo $person;?></td></tr>
				<?php
					
				}
				
				$selrefund="select refund_amount,billno from counter.refund_m where refund_date='$startdate' ";//refund_index is not null and refund_date is not null
				$result1=pg_query($conn,$selrefund);
					 while($rows1=pg_fetch_object($result1))
					 {
					   $refund_amount=$rows1->refund_amount;
					   $tot_refund_amount= $tot_refund_amount+$refund_amount;
					   $billno=$rows1->billno;
				?>
				<tr><td colspan="4" align="left"><?php echo 'Refund Bill Counter'.$billno;?></td><td colspan="2" align="right"><?php echo $refund_amount;?></td></tr>
					<?php
					 				   
					}
					?>
					<tr><td colspan="4" align="left"><b><?php echo 'Total Receipt';?></b></td><td colspan="2" align="right"><b><?php echo $tot_amount;?></td></b></tr>
					<tr><td colspan="4" align="left"><b><?php echo 'Total Expenses';?></b></td><td colspan="2" align="right"><b><?php echo $tot_refund_amount;?></td></b></tr>
					
					<?php
					
					$closing_bal=($tot_amount-$tot_refund_amount)+($open_bal);
					?>
					<tr><td colspan="4" align="left"><b><?php echo 'Closing Balance';?></b></td><td colspan="2" align="right"><b><?php echo $closing_bal;?></td></b></tr>
					
					<?php
					
					$open_bal=$closing_bal;
			
			 		  $date = new DateTime($startdate);
					  $date->modify('+1 day');
					  $startdate=$date->format('Y-m-d');	
	        }

		?>
	</table>