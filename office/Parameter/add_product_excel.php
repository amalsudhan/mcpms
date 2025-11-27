<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$categry=$_REQUEST['categ'];
$type=$_REQUEST['type'];
$srvalue=$_REQUEST['svalue'];
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'company'.".xls");    
  
 ?>
<table border=1>
		<tr><td colspan="7"><h2>HDS Paying Counter</h2></td></tr>
		<tr><td colspan="7"><h3>Medical College Hospital, Trivandrum</h3></td></tr>
		<tr><td colspan="7"><h3>Product Details</h3></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Product Id</th>
				<th>Product Name</th>
				<th>HSN Code</th>
				<th>Product Type</th>
				<th>Chemical Name</th>
				<th>Company</th>
		</tr>
		<?php
		$table_quey="select * from parameter.product_m";
		if($categry!=0 &&  $type && $srvalue)
		{
			if($type==1)
			{
				$strup = strtoupper($srvalue);
				$strlw = strtolower($srvalue);
				$strfir = ucfirst($srvalue);
				if($categry==1)
					$table_quey.="  where product_id like '$strup%' or product_id like '$strlw%' or product_id like '$strfir%'";
				else
				if($categry==2)
					$table_quey.="  where description like '$strup%' or description like '$strlw%' or description like '$strfir%'";
			}
			else
			{
				$strup = strtoupper($srvalue);
				$strlw = strtolower($srvalue);
				$strfir = ucfirst($srvalue);
				if($categry==1)
					$table_quey.="  where product_id='$strup' or product_id='$strlw' or product_id='$strfir'";
				else
				if($categry==2)
					$table_quey.="  where description='$strup' or description='$strlw' or description='$strfir'";
				
			
			}
			
		}
		$table_quey.=" order by description";
		$qury_row=pg_query($conn,$table_quey);
		$sl=1;
		
		
		while($row=pg_fetch_object($qury_row))
		{

				$product_id=$row->product_id;
				$description=$row->description;
				$comp_id=$row->comp_id;
				$ptype=$row->ptype;
				$hsn_code=$row->hsn_code;
				$comp_name=getAfield($conn,"company_name","parameter.company_m","where comp_id='$comp_id'");
				$chemical=$row->chemical_name;
				?>
				<tr  align="center">
				<td><?php echo $sl;?></td>
				<td align="left"><?php echo $product_id;?></td>
				<td><?php echo $description;?></td>
				<td><?php echo $hsn_code;?></td>
				<td><?php echo $ptype;?></td>
				<td><?php echo $chemical;?></td>
				<td><?php echo $comp_name;?></td>
				</tr>
				
		<?php
		$sl++;
		}
		?>
		
</table>