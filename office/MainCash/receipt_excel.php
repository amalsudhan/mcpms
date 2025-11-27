<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$reportQry=$_SESSION['rcp_qry'];
$main_title=$_SESSION['title'];
$rtype=$_SESSION['rtype'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'receipt_excel'.".xls");

?>
<table border=1>

		
        <tr><td colspan="6" align="center"> <h3><?php echo "HDS Paying Counter"; ?></h3></td></tr>
		<tr><td colspan="6" align="center"> <h3><?php echo "Medical College Hospital, Trivandrum"; ?></h3></td></tr>
        <tr><td colspan="6" align="Left"><b><?php echo $main_title; ?></b></td></tr>

		<tr >
		</tr>
		<?php
		$reportQry.="group by rdate order by rdate asc";
		$pdf_qry=pg_query($conn,$reportQry);
		while($row=pg_fetch_object($pdf_qry))
		{
			    $r_date=$row->rdate;
				$total=0;
				$sl=1;
				if($etype)
				{	
				  $rqry="select * from  accounts.daily_receipt_d where rtype='$rtype' and rdate='$r_date'";
				}
				else
				{
				  $rqry="select * from  accounts.daily_receipt_d where rdate='$r_date'"; 
				}  
				$r_date=getdisplaydate($r_date);
	    ?>
            <tr><td colspan="4" align="Left"><?php echo "Receipt Report on ".$r_date; ?></td></tr>
            <tr  class ="search_result_tbl" >
            <th width="20%" height="32" scope="col">SL.No.</th>
            <th width="22%" scope="col">Type</th>
			 <th width="22%" scope="col">Head</th>
            <th width="22%" height="32" scope="col">Particulars</th> 
			<th width="22%" height="32" scope="col">Remarks</th> 
            <th width="20%" scope="col">Amount</th>
            </tr>
        <?php
    			$pdfqry=pg_query($conn,$rqry);
			    while($rows=pg_fetch_object($pdfqry))
		        {
				$scheme_id=$rows->scheme_id;
				if($scheme_id)
				$cname=getAfield($conn,"cname","parameter.lp_customer_m","where customer_index='$scheme_id'");
				else
				$cname='';
				 $remarks=$rows->remarks;
				 $type=$rows->rtype;
				 $amount=$rows->amount;
				 $partic=$rows->particulars;
				 $total=$total+$amount;
		?>
					<tr>
					<td  align="Left" height="35" scope="col"><?php echo $sl;?></td>
					<td  align="Left" scope="col"><?php echo $type; ?></td>
					<td  align="Left" scope="col"><?php echo $cname; ?></td>
					<td  align="Left" height="35" scope="col"><?php echo $partic;?></td>
					<td  align="Left" height="35" scope="col"><?php echo $remarks;?></td>	
					<td  align="right" scope="col"><?php echo $amount;?></td>
					</tr>
<?php
			$sl++;
		}
		?>
					<tr>
					<td height="32" scope="col"></td>
					<td  align="Left" scope="col"></td>
					<td  align="Left" scope="col"><?php echo "Total"; ?></td>
					<td align="right"  scope="col" colspan="3"><?php echo $total;?></td>	
					</tr>
                    <tr><td colspan="4" align="center"></td></tr>

<?php
   $g_total=$g_total+$total;

  }
	?>   
        <tr><td colspan="2" align="center"><b><?php echo "Grant Total" ?></b></td>
        <td colspan="4" align="right"><b><?php echo $g_total; ?> </b></td>
        </tr>
   
</table>