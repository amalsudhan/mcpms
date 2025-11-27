<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".'consignment'.".xls");    
  
 ?>
<table border=1>
		<tr><td colspan="12"><h3>Consignment Details</h3></td></tr>
		<tr >
				<th>Sl No.</th>
				<th>Consignment No</th>
				<th>Company Name</th>
				<th>Carrier</th>
				<th>Bill No</th>
				<th>Packages</th>
				<th>Freight</th>
				<th>Value</th>
				<th>Address</th>
				<th>Despatch Date</th>
				<th>Received Date</th>
				<th>Pay Status</th>
		</tr>
		<?php
		$reportQry="SELECT  consignment_no, comp_index,  carrier, 
       address, city, state, freight, despatch_date, received_date, 
       billno, value, packages, topay, state_id
  		FROM godown.consignment_m order by consignment_no";
		$sl=1;
		
		$qry_rslt=pg_query($conn,$reportQry);
		while($row=pg_fetch_object($qry_rslt))
		{

				$consignment_no=$row->consignment_no;
				$comp_index=$row->comp_index;
				if($comp_index) $company_name=getAfield($conn,"company_name","parameter.company_m","where comp_index=$comp_index");
				$carrier=$row->carrier;
				$address=$row->address;
				$city=$row->city;
				$state_id=$row->state_id;
				if($state_id)
				$stae=getAfield($conn,"statename","parameter.state_details","where state_id=$state_id");
				else
				$state="";
				//$state=$row->state;
				$address=$address.", \n".$city.", \n".$stae;
				$freight=$row->freight;
				$despatch_date=getdisplaydate($row->despatch_date);
				$received_date=getdisplaydate($row->received_date);
				$billno=$row->billno;
				$value=$row->value;
				$packages=$row->packages;
				$topay=$row->topay;
				if($topay==1)
				$topay_stat="Paid";
				else
				$topay_stat="Not Paid";
				
				?>
				<tr  align="left">
						<td><?php echo $sl;?></td>
						<td><?php echo $consignment_no;?></td>
						<td><?php echo $company_name;?></td>
						<td><?php echo $carrier;?></td>
						<td><?php echo $billno;?></td>
						<td><?php echo $packages;?></td>
						<td><?php echo $freight;?></td>
						<td><?php echo $value;?></td>
						<td><?php echo $address;?></td>
						<td><?php echo $despatch_date;?></td>
						<td><?php echo $received_date;?></td>
						<td><?php echo $topay_stat;?></td>
 				</tr>
				
		<?php
		$sl++;
		}
		?>
		
</table>