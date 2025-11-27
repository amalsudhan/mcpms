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
		<tr><td colspan="6"><h2>HDS Paying Counter</h2></td></tr>
		<tr><td colspan="6"><h3>Medical College Hospital, Trivandrum</h3></td></tr>
		<tr><td colspan="6"><h3>Company Details</h3></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Company Id</th>
				<th>Company Name</th>
				<th>Address</th>
				<th>Phone</th>
				<th>Licence</th>
		</tr>
		<?php
		$table_quey="select * from parameter.company_m";
		if($categry!=0 &&  $type && $srvalue)
		{
			if($type==1)
			{
				$strup = strtoupper($srvalue);
				$strlw = strtolower($srvalue);
				$strfir = ucfirst($srvalue);
				if($categry==1)
					$table_quey.="  where comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%'";
				else
				if($categry==2)
					$table_quey.="  where company_name like '$strup%' or company_name like '$strlw%' or company_name like '$strfir%'";
			}
			else
			{
				$strup = strtoupper($srvalue);
				$strlw = strtolower($srvalue);
				$strfir = ucfirst($srvalue);
				if($categry==1)
					$table_quey.="  where comp_id='$strup' or comp_id='$strlw' or comp_id='$strfir'";
				else
				if($categry==2)
					$table_quey.="  where company_name='$strup' or company_name='$strlw' or company_name='$strfir'";
				
			
			}
			
		}
		$table_quey.=" order by company_name";
		$qury_row=pg_query($conn,$table_quey);
		$sl=1;
		
		
		while($row=pg_fetch_object($qury_row))
		{

				$comp_index=$row->comp_index;
				$comp_id=$row->comp_id;
				$company_name=$row->company_name;
				$address=$row->address;
				$phone=$row->phone;
				$license=$row->license;
				?>
				<tr  align="center">
						<td><?php echo $sl;?></td>
						<td align="left"><?php echo $comp_id;?></td>
						<td><?php echo $company_name;?></td>
						<td><?php echo $address;?></td>
						<td><?php echo $phone;?></td>
						<td><?php echo $license;?></td>
				</tr>
				
		<?php
		$sl++;
		}
		?>
		
</table>