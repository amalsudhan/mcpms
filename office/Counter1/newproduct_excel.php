<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
$conn=dbconnect();
$p_date=$_REQUEST['pro_date'];
if($p_date)
		$db_from=getdbdate($p_date);
$description=$_REQUEST['description'];
$type=$_REQUEST['p_type'];
$qry="select * from parameter.newproducts where new_product_index is not null";
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'newproduct_excel'.".xls");
?>
<table border=1>
<tr><td colspan="3" align="center"><h5><b><?php echo "HDS Paying Counter"; ?></b></h5></td></tr>
<tr><td colspan="3" align="center"><h5><b><?php echo "Medical College Hospital, Trivandrum"; ?></b></h5></td></tr>
<tr >
</tr>
<tr><td colspan="3" align="center"><h3><?php echo "New Product Details"; ?></h3></td></tr>
<tr >
<tr  class ="search_result_tbl" >
</tr>
<tr  class ="search_result_tbl" >
   <th width="6%" height="32" scope="col" align="left">SL.No.</th>
   <th width="8%" scope="col" align="left">Product Description</th>
   <th width="6%" scope="col" align="left">Type</th>
</tr>
</tr>
<?php
	$excel_qry=pg_query($conn,$qry);
	$sl=1;
	while($rows=pg_fetch_object($excel_qry))
	{
		$description=$rows->description;
		$ptype=$rows->ptype;
?>
<tr>
	<td align="left" height="33" scope="col" ><?php echo $sl;?></td>
	<td align="left" scope="col"  ><?php echo $description  ;?></td>
	<td align="left" scope="col" ><?php echo $ptype; ?></td>
</tr>
<?php
		$sl++;
	}
?>
