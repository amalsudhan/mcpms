<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
 $startdate=getdbdate($_REQUEST['sdate']);
 $enddate=getdbdate($_REQUEST['edate']);
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'pettycashbook_excel'.".xls");
?>
<table  width="100%" border="1">
	<tr><td colspan="3" align="center"><h2><?php echo "HDS Paying Counter"; ?></h2></td></tr>
    <tr><td colspan="3" align="center"><h3><?php echo "Medical College Hospital, Trivandrum"; ?></h3></td></tr>
    <tr></tr>
    <?php
	
     $sql="SELECT petty_cash_m_index,edate FROM accounts.petty_cash_m  WHERE edate BETWEEN  '$startdate' AND  '$enddate' and   
	  approveflg=3 order by edate asc";
     $res=pg_query($conn,$sql);
     if($res)
     {   
   	  while($obj=pg_fetch_object($res))
	  {
	    $open_bal=$open_bal;
	 	$index=$obj->petty_cash_m_index;
	    $edate=$obj->edate;
		$maincash=getAfield($conn,"amount ","accounts.cash_to_office_d","where rdate='$edate' order by rdate asc ");
		$d1 = strtotime($edate);
	    $d2 = strtotime($startdate); 
		$d3=strtotime($date1); 
		if($d1==$d2 &&  $d1!=$d3)
		{
			$dateDiff=1;
		}
		else
		{
			$datetimeObj1 = new DateTime($date1);
			$datetimeObj2 = new DateTime($edate);
			$interval = $datetimeObj1->diff($datetimeObj2);
			$dateDiff = $interval->format('%R%a');
		}
        if($dateDiff != 0)
	    {
         ?>
         <tr><td><?php echo $edate;?></td><td>Opening Balance</td><td><?php echo $open_bal;?></td></tr>
        <?php 
	    if($maincash)
	    {
		?>
        <tr><td colspan="2">Received from Main Cash</td><td><?php echo $maincash;?></td></tr>
        <?php	      
	    }
	    $sq="select * from  accounts.petty_cash_d   WHERE petty_cash_m_index IN(SELECT petty_cash_m_index  FROM  	
			 accounts.petty_cash_m WHERE  edate='$edate')" ;
	    $ru=pg_query($conn,$sq);
	    if($ru)
	    {
		  while($row=pg_fetch_object($ru))
		  {
				   $particular=$row->particular;
				   $amount=$row->amount;
				   $total_hand=$total_hand+$amount;
				   $close_bal=($open_bal+$maincash)-$total_hand;
		?>
        
         <tr><td colspan="2"><?php echo $particular;?></td><td><?php echo $amount;?></td></tr>
         
        <?php		   
				   
			}
			}
			$maincash=$maincash+$open_bal;
	    ?>
          <tr><td colspan="2">Cash in Hand</td><td><?php if($maincash)echo $maincash; else echo"0"; ;?></td></tr>
          <tr><td colspan="2">Total Expenses</td><td> <?php echo $total_hand;?></td></tr>
          <tr><td colspan="2">Closing Balance</td><td><?php echo $close_bal;?></td></tr>
         
		<?php
			 $open_bal=$close_bal;
			 $total_hand=0;

        }
		$date1=$edate;
	 }
   }
   ?>
	</table>
