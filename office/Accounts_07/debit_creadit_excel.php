<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$reportQry=$_SESSION['che_qry'];
$main_title=$_SESSION['title'];
$fromdate  =$_SESSION['fdate'];
$todate=$_SESSION['tdate'];
$name =$_SESSION['name'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'Account_excel'.".xls");

?>
<table border=1>

		
        <tr><td colspan="5" align="center"><h2><?php echo "HDS Paying Counter"; ?></h2></td></tr>
        <tr><td colspan="5" align="center"><h2><?php echo "Medical College Hospital, Trivandrum"; ?></h2></td></tr>
        <tr><td colspan="5" ><h5><?php echo $main_title; ?></h5></td></tr>

		<tr >
		</tr>
		<?php
		$reportQry.=" group by refno, amount,comp_id,issue_date order by refno asc";
		$che_qry=pg_query($conn,$reportQry);
		$sl=1;
		?>
		 <tr  class ="search_result_tbl" >
                    <th align="left">SL.No.</th>
                    <th align="left">Ref.No</th>
                    <th align="left">Issue Date</th>
                    <th  align="left">Company Name</th> 
                    <th align="right">Amount</th>
                    </tr>
        <?php
		$numrows=pg_num_rows($che_qry);
        if($numrows>0)
        {
		 while($rows=pg_fetch_object($che_qry))
		 {
				
				$c_id=$rows->comp_id;
				$c_name=getAfield($conn,"company_name","parameter.company_m","where comp_id='$c_id'");
		     	$iss_date=$rows->issue_date;
				$iss_date=getdisplaydate($iss_date);
				$chqno=$rows->refno;
				$amount=$rows->amount;
				$total=$total+$amount;
				$status=$rows->status;
		  ?>
        <tr>
        <td align="Left" height="33" scope="col"><?php echo $sl;?></td>
        <td align="Left" scope="col"><?php echo $chqno; ?></td>
        <td align="Left" scope="col"><?php echo $iss_date;?></td>
        <td align="Left" scope="col"><?php echo $c_name;?></td>	
        <td align="right" scope="col"><?php echo $amount;?></td>
        </tr>
        <?php
		$sl++;
	    }?>
		 <tr>
        <td  align="center"colspan="4"> Total Amount</td><td><?php echo $total;?></td></tr>
		<?php
		}
		
		else
		{
		?>
        <tr>
        <td  align="center"colspan="5"><font color="#FF0066"><?php echo "No Data available";?></font></td></tr>
        <?php
		}
		?>
	</table>