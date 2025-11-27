<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
$conn=dbconnect();	
$despatch_index=$_REQUEST['despatch_index'];

$filename="badstock_receipt";
header("Content-Type: application/vnd.ms-word");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".$filename.".doc");
//$agent->init();
?>
<form name="form1" id="form1" method="post">
Community Pharmacy Services
<br>Medical College Hospital, Trivandrum
<br>
<br><div align="left"><b>Bad Stock Receipt Report</b></div>
<?php
$sql_main=pg_query($conn,"select * from godown.despatch_m where despatch_index=$despatch_index");
if($row_ma=pg_fetch_object($sql_main))
{
	$despatch_id=$row_ma->despatch_id;
	$despatch_date=$row_ma->despatch_date;
	$dis_date=getdisplaydate($despatch_date);
	$dtype=$row_ma->dtype;
	$comp_id=$row_ma->comp_id;
	$despatch_mode=$row_ma->despatch_mode;
	$d_type=getAfield($conn,"categoryname","parameter.category","where categoryshort='$dtype'");
	$receiptno=$row_ma->receiptno;
	$courier_name=$row_ma->courier_name;
	$courier_charge=$row_ma->courier_charge;
}
?>
	<table  width="100%"  border="1" align="left">
		<tr>
			<td colspan="8">Despatch Id :<?php echo $despatch_id ?>    Date :<?php echo $dis_date ?>
			<br><br>Type :<?php echo $d_type ?>		Company Id :<?php echo $comp_id ?>
			<br><br>Despatch Mode :<?php echo $despatch_mode ?>		Receipt No :<?php echo $receiptno ?>
			<br><br>Courier Name :<?php echo $courier_name ?>		Courier Charge :<?php echo $courier_charge ?>
			</td>
		<tr>
		<tr>
			<th>Sl No</th>
			<th>Product</th>
			<th>HSN.Code</th>
			<th>P.Type</th>
			<th>Batch Id</th>
			<th>Exp Date</th>
			<th>Inv No& Date</th>
			<th>Sup.Rate</th>
			<th>Tax.Amt</th>
			<th>Qty</th>
			<th>Amount(Rs)</th>
		<tr>
		<?php
			$sql_product="select * from godown.despatch_d where despatch_index='$despatch_index' order by despatch_dep_index";
			$sl=1;
			//$cdamage_index=getAfield($conn,"cdamage_index","counter.counter_damaged_stock_m","where cdamage_id='$transfer_id'");
			$qury_row=pg_query($conn,$sql_product);
			while($row_s=pg_fetch_object($qury_row))
			{
					
					$product_index=$row_s->product_index;
					if($product_index)
					{
						$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
						$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
						$hsn=getAfield($conn,"hsn_code","parameter.product_m","where product_index='$product_index'");
					}
					$batch_id=$row_s->batch_id;
					$sr=$row_s->sr;
					$expiry_date=getAfield($conn,"expiry_date","godown.exgodown_receipt_d","where product_index='$product_index' and batch_id='$batch_id' and rate='$rate'");
					//$dis_expire=getdisplaydate($expiry_date);
					$dis_expire1=getdisplaydate($expiry_date);
					$newdate=split('/',$dis_expire1);
					$dis_expire=$newdate[1].'/'.$newdate[2];
					$invoiceno=$row_s->invoiceno;
					$supr=getAfield($conn,"supplier_rate","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
					$disc=getAfield($conn,"discount","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
					$tax=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date' and sel_price='$sr'");
					if($disc > 0)
					{
					$newsupr=$supr-($supr *( $disc/100));
					}
					else
					{
					$newsupr=$supr;
					}
					$tax_amt=$supr * ($tax/100);
					
					$quantity=$row_s->quantity;
					//$amount=$quantity*$sr;
					$amount=$quantity*$supr;
					$total=$total+$amount;
		
		?>
			<tr>
			<td align="center"><?php echo $sl ?></td>
			<td><?php echo $description ?></td>
			<td align="center"><?php echo $hsn ?></td>
			<td align="center"><?php echo $ptype ?></td>
			<td align="center"><?php echo $batch_id ?></td>
			<td align="center"><?php echo $dis_expire ?></td>
			<td align="center"><?php echo $invoiceno ?></td>
			<td align="center"><?php echo $supr ?></td>
			<td align="center"><?php echo $tax_amt ?></td>
			<td align="center"><?php echo $quantity ?></td>
			<td align="center"><?php echo $amount ?></td>
		<tr>
		<?php
				$sl++;
				
			}
		
		?>
		<tr>
			<td align="center" colspan="6">Total</td>
			<td align="center" colspan="2"><?php echo $total ?></td>
		</tr>
	</table>
	<br>
	Prepared By
	<br>
	<br>
	
	Pharmacy Supervisor &nbsp;&nbsp;&nbsp;Officer-In-Charge&nbsp;&nbsp;&nbsp;Supdt.& Secretary
	<br>
	<br>
	Remarks:-
	
</form>