<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");

$conn=dbconnect();


$serch_val=$_REQUEST['serch_val'];
$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$serch_val'");
$curnt_date=date('d/m/Y');
//$title_exp=$_SESSION['title_replace'];

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'Product check'.".xls");
				$serch_val=$_REQUEST['search_value'];
				$supplier_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index='$sup_index'");
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");


?>
<table border=1>
		<tr><td align="center" colspan="11"><h2>HDS Paying Counter</h2></td></tr>
		<tr><td colspan="11"><h3>AUTO PO PRODUCT  CHECK</h3></td></tr>
		<tr><td colspan="11"><h4><?php echo "Printed on ".$curnt_date; ?></h2></td></tr>
		<tr><td colspan="11"><h3><?php echo "Supplier_name : ".$supplier_name; ?> </h3></td></tr>
		<tr >
				<th align="left">Sl No.</th>
				<th align="left">TYPE</th>
				<th align="left" colspan="3">ALL PRODUCT</th>				
				<th align="left" colspan="3">PRODUCT WITH INDENT</th>
				<th align="left" colspan="3">PRODUCT WITHOUT INDENT </th>
				
		</tr>
		<?php
		
		$qry="SELECT description,product_index,ptype from parameter.product_m where comp_index IN(select comp_index from parameter.supplier_d where sup_index='$sup_index') order by description";
		$pdf_qry=pg_query($conn,$qry);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows>0)
		{
		$sl=1;
		while($Rows=pg_fetch_object($pdf_qry))
		{
		$description=$Rows->description;
		$product_index=$Rows->product_index;
		$ptype=$Rows->ptype;
		?>
		<tr>
		<td align="left"><?php echo $sl ?></td>
		<td align="left"><?php echo $ptype ?></td>
		<td align="left" colspan="3"><?php echo $description ?></td>
		
		<?php
		
		
			$sl++;
		
		
		 $sql_product="select distinct(a.product_index) as product_index,a.description from parameter.product_m a,counter.counter_order_d b 
					where a.product_index=b.product_index and a.product_index='$product_index' and b.autopostatus=1 and corder_index in(select corder_index from counter.counter_order_m where app_status=3)
					and a.comp_index in (select comp_index from parameter.supplier_d where sup_index=$sup_index) order by a.description asc";
					$ExcQ=pg_query($conn,$sql_product);
					 $numrows1=pg_num_rows($ExcQ);
					//echo "haii";
					//$sl=1;
					$Row=pg_fetch_object($ExcQ);
					
					//echo "<br>haii";
					 $description1=$Row->description;
					if($description1)
					{?>	
				
					<td align="left" colspan="3"><?php echo $description1 ?></td>
					<td align="left"colspan="3" width="2000px">&nbsp;</td>								
						 
					<?php
					}
					else
					{
					//echo "haii";
					?>	
					<td align="left" colspan="3">&nbsp;</td>								
					<td align="left" colspan="3"><?php echo $description ?></td>
						 
					<?php
					}
					
						
					}
					}
							
					?>
	</table>