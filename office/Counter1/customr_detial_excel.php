<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'customerdetail'.".xls");    
  
 ?>
<table border=1>
<tr><td colspan="5"><h3>HDS Paying Counter</h3></td></tr>
		<tr><td colspan="5"><h3>Medical College Hospital, Trivandrum</h3></td></tr>
		<tr><td colspan="5"><h3>Customer Details</h3></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Customer Id</th>
				<th>Customer Name</th>
				<th>Address</th>
				<th>Phone Number</th>
				
		</tr>
		<?php
		$reportQry="select * from parameter.lp_customer_m order by customer_index";
		$sl=1;
		
		$qry_rslt=pg_query($conn,$reportQry);
		while($row=pg_fetch_object($qry_rslt))
		{

				$customer_index=$row->customer_index;
				$customer_id=$row->customer_id;
				$cname=$row->cname;
				$address=$row->address;
				$phone=$row->phone;
				
				
				?>
				<tr  align="left">
						<td><?php echo $sl;?></td>
						<td><?php echo $customer_id;?></td>
						<td><?php echo $cname;?></td>
						<td><?php echo $address;?></td>
						<td><?php echo $phone;?></td>
						
 				</tr>
				
		<?php
		$sl++;
		}
		?>
		
</table>