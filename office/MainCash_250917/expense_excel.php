<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$reportQry=$_SESSION['exp_qry'];
$main_title=$_SESSION['title'];
$etype=$_SESSION['ctype'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'expense_excel'.".xls");

?>
<table border=1>

		
        <tr><td colspan="5" align="center"><h2><?php echo "HDS Paying Counter"; ?></h2></td></tr>
		<tr><td colspan="5" align="center"><h2><?php echo "Medical College Hospital, Trivandrum"; ?></h2></td></tr>
		
        <tr><td colspan="5" align="Left"><h3><?php echo $main_title; ?></h3></td></tr>
		
		<?php
		$reportQry.="group by edate order by edate asc";
		$pdf_qry=pg_query($conn,$reportQry);
		$sl=1;
		while($row=pg_fetch_object($pdf_qry))
		{
		        $e_date=$row->edate;
				$total=0;
				$sl=1;
				if($etype)
				{	
				  $eqry="select * from  accounts.daily_expense_d where etype='$etype' and edate='$e_date'";
				}
				else
				{
				  $eqry="select * from  accounts.daily_expense_d where edate='$e_date'"; 
				}  
				$e_date=getdisplaydate($e_date);
	    ?>
            <tr><td colspan="5" height="40" align="Left"><?php echo "Expense Report on ".$e_date; ?></td></tr>
            <tr  class ="search_result_tbl" >
            <th width="10%" height="32" scope="col">SL.No.</th>
            <th width="15%" scope="col">Reference No</th>
            <th width="15%" scope="col">Type</th>
            <th width="13%" scope="col">Amount</th> 
            <th width="10%" scope="col">Person</th>
            </tr>
            <?php
    			$pdfqry=pg_query($conn,$eqry);
			    while($rows=pg_fetch_object($pdfqry))
		        {
					$ref_no=$rows->refno;
					$type=$rows->etype;
					$amount=$rows->amount;
					$person=$rows->person;
				    $total=$total+$amount;

			?>
            
                	<tr>
					<td  align="Left" height="33" scope="col"><?php echo $sl;?></td>
					<td  align="Left" scope="col"><?php echo $ref_no;?></td>
					<td  align="Left" scope="col"><?php echo $type; ?></td>
					<td  align="Left" scope="col"><?php echo $amount;?></td>	
					<td  align="Left" scope="col"><?php echo $person;?></td>
					</tr>
<?php
			$sl++;
		}
		?>
					<tr>
					<td height="33" scope="col"></td>
					<td  align="Left" scope="col"></td>
					<td  align="Left" scope="col"><?php echo "Total"; ?></td>
					<td align="Left"  scope="col"><?php echo $total;?></td>	
					<td  align="Left" scope="col"></td>
					</tr>
                    <tr><td colspan="5" align="center"></td></tr>

<?php
   $g_total=$g_total+$total;

  }
	?>   
        <tr>
		<td colspan="3" align="center"><?php echo "Grant Total" ?></td>
		<td align="left"><?php echo $g_total ?></td>
        <td colspan="2" align="center"></td></td>
        </tr>

	</table>