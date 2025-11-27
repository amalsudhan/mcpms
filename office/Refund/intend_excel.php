<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();
$qry=$_SESSION['int_qry'];
$title=$_SESSION['title'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'intend_excel'.".xls");

?>
<table border=1>

	
    <tr><td colspan="7" align="center"><h2><?php echo "PHARMACY MANAGEMENT SYSTEM"; ?></h2></td></tr>
    <tr><td colspan="7" align="center"><h3><?php echo $title; ?></h3></td></tr>
		<tr >
  <tr  class ="search_result_tbl" >
  	  <th width="6%" height="32" scope="col">SL.No.</th>
    <th width="8%" scope="col">Intend ID</th>
    <th width="6%" scope="col">Description</th>
    <th width="7%" scope="col">Manufacture</th> 
    <th width="8%" scope="col">Batch</th>
    <th width="6%" scope="col">Expiry Date</th>
    <th width="7%" scope="col">Quanyity</th> 
  </tr>
		</tr>
		<?php
		$excel_qry=pg_query($conn,$qry);
		$sl=1;
		while($rows=pg_fetch_object($excel_qry))
		{   
		          $int_id = $rows -> intend_id;
				  $pro_index=$rows->product_index;
				  $com_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$pro_index'");
				  $com_name=getAfield($conn,"company_name","parameter.company_m","where comp_id='$com_id'");
			      $p_id = $rows -> product_id;
			      $batch_id = $rows -> batch_id;
			      $pro_name=getAfield($conn,"description","parameter.product_m","where product_id='$p_id'");
				  $exp = $rows -> expiry_date;
				  $exp=getdisplaydate($exp);
				  $qty = $rows -> quantity;			   
			      $mfr = $com_name;	
				?>
					<tr>
					<td align="Left" height="33" scope="col"><?php echo $sl;?></td>
					<td align="Left" scope="col"><?php echo $int_id ;?></td>
					<td align="Left" scope="col"><?php echo $pro_name; ?></td>
					<td align="Left" scope="col"><?php echo $mfr;?></td>	
                    <td align="Left" scope="col"><?php echo $batch_id ;?></td>
					<td align="Left" scope="col"><?php echo $exp; ?></td>
					<td align="Left" scope="col"><?php echo $qty;?></td>	
					</tr>
<?php
			$sl++;
		}
		?>
	</table>