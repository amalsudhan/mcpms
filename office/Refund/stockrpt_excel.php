<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$reportQry=$_SESSION['sal_pdf'];
//$title=$_SESSION['title'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'stockrpt_excel'.".xls");

?>
<table border=1>
        	<tr><td colspan="5" align="center"><h2><?php echo "PHARMACY MANAGEMENT SYSTEM"; ?></h2></td></tr>
            <tr><td colspan="5" align="center"><h3><?php echo "CURRENT STOCK DETAILS"; ?></h3></td></tr>
        <tr >
  <tr  class ="search_result_tbl" >
  	<th width="6%" height="33" scope="col">SL.No.</th>
	<th width="8%" height="33" scope="col">Product Name</th>
    <th width="6%" height="33" scope="col">Manufacturer</th>
    <th width="7%" height="33" scope="col">Bathc ID</th> 
	<th width="7%" height="33" scope="col">Quantity</th> 
  </tr>
		</tr>
		<?php
		$pdf_qry=pg_query($conn,$reportQry);
		$sl=1;
		while($row=pg_fetch_object($pdf_qry))
		{
				$product_id=$row->product_id;
				$product_index=$row->product_index;
				$pdt_name=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
				$comp_index =getAfield($conn,"comp_index","parameter.product_m","where product_index='$product_index'");
				$manufacturer =getAfield($conn,"company_name","parameter.company_m","where comp_index='$comp_index'");
				$batchid=$row->batch_id;
				$qty_in= $row -> qty_in;
				$quantityout= $row -> qty_out;
				if($qty_in>=$quantityout) $quantity=($qty_in-$quantityout);
				?>
					
					<tr>
			  <td align="Left" height="33" scope="col"><?php echo $sl;?></td>
			  <td align="Left" height="33" scope="col"><?php echo $pdt_name;?></td>
			  <td align="Left" height="37" scope="col"><?php echo $manufacturer;?></td>
			  <td align="Left" height="33" scope="col"><?php echo $batchid; ?></td>
			  <td align="Left" height="33" scope="col"><?php echo $quantity; ?></td>
					
					
					
<?php
			$sl++;
		}
		?>
	</table>