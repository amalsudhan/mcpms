<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$reportQry=$_SESSION['col_qry'];
$main_title=$_SESSION['title'];
$counter=$_SESSION['counter'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'collection_excel'.".xls");

?>
<table border=1>

		
        <tr><td colspan="7" align="center"><h3><?php echo "HDS Paying Counter"; ?></h3></td></tr>
		<tr><td colspan="7" align="center"><h3><?php echo "Medical College Hospital, Trivandrum"; ?></h3></td></tr>
		
        <tr><td colspan="7" align="left"><h4><?php echo $main_title; ?></h4></td></tr>

		
		<?php
		$reportQry.="group by cdate order by cdate asc";
		$pdf_qry=pg_query($conn,$reportQry);

		while($row=pg_fetch_object($pdf_qry))
		{
				$c_date=$row->cdate;
                $t_shift1=$t_shift2=$t_shift3=$t_total=0;
				$sl=1;
				if($counter)
				{	
				  $cqry="select * from  accounts.daily_collection_d where counter_index=$counter and cdate='$c_date'";
				  $co_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index='$counter'");
		?>		  
			<td colspan="6" align="Left"><?php echo "Counter: ".$co_name; ?></td></tr>
		<?php	
				}
				else
				{
				  $cqry="select * from  accounts.daily_collection_d where cdate='$c_date'"; 
				}
				
				$co_name=$row-> counter_name; 				
				$c_date=getdisplaydate($c_date);
		?>
            <tr>
			<td colspan="6" align="Left"><?php echo "Collection Report on ".$c_date; ?></td></tr>
            <tr class ="search_result_tbl" >
            <th width="10%" height="32" scope="col">SL.No.</th>
            <th width="13%" scope="col">Counter</th>
            <th width="10%" scope="col">Shift1</th>
            <th width="10%" scope="col">Shift2</th> 
            <th width="10%" scope="col">Shift3</th>
			<th width="10%" scope="col">Shift4</th>
            <th width="10%" scope="col">Total</th>
        
            </tr>

        <?php		
    			$pdfqry=pg_query($conn,$cqry);
			    while($rows=pg_fetch_object($pdfqry))
		        {
					$c_id=$rows->counter_id;
					$shft1=$rows->shift1;
					$shft2=$rows->shift2;
					$shft3=$rows->shift3;
					$shft4=$rows->shift4;
					$total=$shft1+$shft2+$shft3+$shft4;
					$t_shift1=$t_shift1+$shft1;
					$t_shift2=$t_shift2+$shft2;
					$t_shift3=$t_shift3+$shft3;
					$t_shift4=$t_shift4+$shft4;
					$t_total=$t_total+$total;
				
				?>
					<tr>
					<td   align="Left" height="33" scope="col"><?php echo $sl;?></td>
					<td  align="Left" scope="col"><?php echo $c_id;?></td>
					<td  align="Left" scope="col"><?php echo $shft1; ?></td>
					<td  align="Left" scope="col"><?php echo $shft2;?></td>	
					<td  align="Left" scope="col"><?php echo $shft3;?></td>
					<td  align="Left" scope="col"><?php echo $shft4;?></td>
					<td  align="Left" scope="col"><?php echo $total; ?></td>
					</tr>
<?php
			$sl++;
		}
		?>
					<tr>
					<td height="33" scope="col"></td>
					<td  align="Left" scope="col"></td>
					<td  align="Left" scope="col"><?php echo $t_shift1; ?></td>
					<td align="Left"  scope="col"><?php echo $t_shift2;?></td>	
					<td  align="Left" scope="col"><?php echo $t_shift3;?></td>
					<td  align="Left" scope="col"><?php echo $t_shift4;?></td>
					<td  align="Left" scope="col"><?php echo $t_total; ?></td>
					</tr>
                    <tr><td colspan="6" align="center"></td></tr>
<?php
   $g_total=$g_total+$t_total;
   $g_shift1=$g_shift1+$t_shift1;
   $g_shift2=$g_shift2+$t_shift2;
   $g_shift3=$g_shift3+$t_shift3;
   $g_shift4=$g_shift4+$t_shift4;

  }
	?>   
    				<tr>
					<td height="33" scope="col"></td>
					<td  align="Left" scope="col">Grant Total</td>
					<td  align="Left" scope="col"><?php echo $g_shift1; ?></td>
					<td  align="Left" scope="col"><?php echo $g_shift2;?></td>	
					<td  align="Left" scope="col"><?php echo $g_shift3;?></td>
					<td  align="Left" scope="col"><?php echo $g_shift4;?></td>
					<td  align="Left" scope="col"><?php echo $g_total; ?></td>
					</tr>
        

	</table>