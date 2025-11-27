<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$refqry=$_SESSION['ref_qry'];
$title=$_SESSION['title'];
$counter=$_SESSION['counter'];
$shift_sel=$_SESSION['shift']; 
$fdate = $_SESSION['fdate'];
$tdate=$_SESSION['tdate'];
$select=$_SESSION['pselect'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'refund_excel'.".xls");

?>
<table border=1 width="100%">

	
    <tr><td colspan="7" align="center"><h2><?php echo "PHARMACY MANAGEMENT SYSTEM"; ?></h2></td></tr>
        <tr><td colspan="7" align="center"><h3><?php echo $title; ?></h3></td></tr>
		<tr >
  </tr>
		
		<?php
		if($select==1)
		{
			$refqry.="group by counter_index order by counter_index";
		}	
		else
		?>
    
        <tr  class ="search_result_tbl" >
     <!--  <th width="6%" height="32" scope="col">SL.No.</th>-->
		<th width="20%" scope="col">Product</th>
		<th width="15%" scope="col">Batch</th>
        <th width="8%" scope="col">Refund ID</th>
        <th width="6%" scope="col">Date</th>
        <th width="7%" scope="col">Bill No</th> 
        <th width="8%" scope="col">Deduct %</th>
        <th width="6%" scope="col">Amount</th>
         </tr>
<?php
// echo $refqry;
			$excel_qry=pg_query($conn,$refqry);
		while($rows=pg_fetch_object($excel_qry))
		{   
			$coun_index = $rows-> counter_index;
			//$sl=1;
			if($select==1)
			{
			$total=0;
			$co_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index='$coun_index'");
			if($counter && $shift_sel)
				  {
				  	$cqry="select * from  counter.refund_m where counter_index='$coun_index' and shift='$shift_sel' and refund_date between '$fdate' and '$tdate'";
				  }
				  else if($counter && !$shift_sel)
				  {
				   $cqry="select * from  counter.refund_m where counter_index='$coun_index'  and refund_date between '$fdate' and '$tdate'";
				  }
				  else
				  {
				   $cqry="select * from  counter.refund_m where  counter_index='$coun_index' and refund_date between '$fdate' and '$tdate'";
				  }
		    //$cqry="select * from  counter.refund_m where counter_index='$coun_index' and refund_date between '$fdate' and '$tdate'";
		  ?>
        <tr><td colspan="7" align="Left"><?php echo "Counter : ".$co_name ?></td></tr>
        <tr  class ="search_result_tbl" >
      <!--  <th width="6%" height="32" scope="col">SL.No.</th>-->
	  <th width="20%" scope="col">Product</th>
	  <th width="15%" scope="col">Batch</th>
        <th width="8%" scope="col">Refund ID</th>
        <th width="6%" scope="col">Date</th>
        <th width="7%" scope="col">Bill No</th> 
        <th width="8%" scope="col">Deduct %</th>
        <th width="6%" scope="col">Amount</th>
         </tr>
          <?php 
		  $sl=1;
		//  echo $cqry;
		    $pdfqry=pg_query($conn,$cqry);
		    while($row=pg_fetch_object($pdfqry))
            {
			
			      $refd_id = $row-> refund_id;
				  $refund_index = $row-> refund_index;
				  if($refund_index)
				  {
					  $product_index=getAfield($conn,"product_index","counter.refund_d","where  refund_index=$refund_index  and qty_returned>0");
					  if($product_index) { $description=getAfield($conn,"description","parameter.product_m","where  product_index='$product_index'");
					   $batch_id=getAfield($conn,"batch_id","counter.refund_d","where refund_index=$refund_index  and qty_returned>0");
					 
  
					 }
				  }

				  $ref_date=$row->refund_date;
				  $ref_date=getdisplaydate($ref_date);
			      $billno = $row-> billno;
			      $deduct = $row -> deduct_percent;
				  $amount = $row-> refund_amount;
				  $total=$total+$amount;
		?>     
					<tr>
					<!--<td align="Left" height="33" scope="col"><?php echo $sl;?></td>-->

					<td align="Left" scope="col"><?php echo $description ;?></td>
					<td align="Left" scope="col"><?php echo $batch_id; ?></td>
					<td align="Left" scope="col"><?php echo $refd_id ;?></td>
					<td align="Left" scope="col"><?php echo $ref_date; ?></td>
					<td align="Left" scope="col"><?php echo $billno;?></td>	
                    <td align="Left" scope="col"><?php echo $deduct ;?></td>
					<td align="Left" scope="col"><?php echo $amount; ?></td>
					</tr>
<?php
			$sl++;
		}
		
		?>
        			<tr>
					<td height="33" scope="col"></td>
					<td  align="Left" scope="col"></td>
					<td height="33" scope="col"></td>
					<td  align="Left" scope="col"></td>
					<td  align="Left" scope="col"></td>
					<td  align="Left" scope="col"><?php echo "TOTAL"; ?></td>
					<td align="Left"  scope="col"><?php echo $total;?></td>	
					<td  align="Left" scope="col"></td>
					</tr>
                    <tr><td colspan="6" align="center"></td></tr>
<?php
}
if($select==2)
{
			      $refd_id = $rows-> refund_id;
				  $refund_index = $row-> refund_index;
				  if($refund_index)
				  {
					  $product_index=getAfield($conn,"product_index","counter.refund_d","where  refund_index=$refund_index");
					  if($product_index) { $description=getAfield($conn,"description","parameter.product_m","where  product_index='$product_index'");
					   $batch_id=getAfield($conn,"batch_id","counter.refund_d","where refund_index=$refund_index");
					 
  
					 }
				  }
				  $ref_date=$rows->refund_date;
				  $ref_date=getdisplaydate($ref_date);
			      $billno = $rows-> billno;
			      $deduct = $rows -> deduct_percent;
				  $amount = $rows-> refund_amount;
			
		?>     
					<tr>
					<!--<td align="Left" height="33" scope="col"><?php echo $sl;?></td>-->
					<td align="Left" scope="col"><?php echo $description ;?></td>
					<td align="Left" scope="col"><?php echo $batch_id; ?></td>
					<td align="Left" scope="col"><?php echo $refd_id ;?></td>
					<td align="Left" scope="col"><?php echo $ref_date; ?></td>
					<td align="Left" scope="col"><?php echo $billno;?></td>	
                    <td align="Left" scope="col"><?php echo $deduct ;?></td>
					<td align="Left" scope="col"><?php echo $amount; ?></td>
					</tr>
<?php
			$sl++;
		}
	}	
		?>

	</table>