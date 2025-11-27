<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();

$sql=$_SESSION['sql'];
$title=$_SESSION['title'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'current_stock'.".xls");

 
?>
<table border=1><tr><td scope="col"><table border=1><tr><td scope="col"><table border=1>
  <tr>
    <td colspan="21"><h2>HDS Paying Counter</h2></td>
  </tr>
  <tr>
    <td colspan="21"><h3><?php echo $title;?></h3></td>
  </tr>
  
  
  <tr  class ="search_result_tbl" >
  	<th width="6%" scope="col">SL.No.</th>
    <th width="18%" scope="col">Bill No</th>
    <th width="4%" scope="col">Counter</th>
    <th width="20%" scope="col">Date</th>
    <th width="11%" scope="col">Doctor</th>
    <th width="5%" scope="col">Patient</th>
    <th width="6%" scope="col">Pharmacist</th>
	<th width="5%" scope="col">Product</th>
    <th width="6%" scope="col">Batch</th>
	<th width="5%" scope="col">Expiry</th>
    <th width="6%" scope="col">Quantity</th>
  </tr>
    <?php 
		$sl=1;
		$pdf_qry=pg_query($conn,$sql);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		
			while($Rows=pg_fetch_object($pdf_qry))
			{
				$billno=$Rows->billno;
				$product_id=$Rows->product_id;
				
				$product_index=$Rows->product_index;
				$batch_id=$Rows->batch_id;
				$expiry_date=getdisplaydate($Rows->expiry_date);
				$quantity=$Rows->quantity;
				$tot_qnty=$tot_qnty+$quantity;
				$product_name=$Rows->product_name;
				$counter_name=$Rows->counter_name;
				
				$bill_date=getdisplaydate($Rows->bill_date);
				$doctor=$Rows->doctor;
				$patient=$Rows->patient;
				$pharmacistid=$Rows->pharmacistid;

				$pharmacist_name=getAfield($conn,"employeename","security.userdetails","where userid=$pharmacistid " );
			   ?>
				<tr>
				<td scope="col"><?php echo $sl;?></td>
				<td scope="col"><?php echo $billno;?></td>
				<td scope="col"><?php echo $counter_name; ?></td>
				<td scope="col"><?php echo $bill_date;?></td>
				<td scope="col"><?php echo $doctor;?></td>
				<td scope="col"><?php echo $patient;?></td>
				<td scope="col"><?php echo $pharmacist_name;?></td>
				<td scope="col"><?php echo $product_name;?></td>
				<td scope="col"><?php echo $batch_id;?></td>
				<td scope="col"><?php echo $expiry_date;?></td>
				<td scope="col"><?php echo $quantity;?></td>
				</tr>
				<?php 
			    $sl++;
			}
			?>
			<tr>
				<td scope="col" colspan="10" align="right">Total Quantity</td>
				<td scope="col"><?php echo $tot_qnty;?></td>
			</tr>
		<?php
		}

		else
		{
		?>
			<tr>
			<td colspan ="50" align="center">Nothing to Display</td>
			</tr>
		<?php 
		}
		?>
</table></td>
    </tr>
</table></td>
</table>
