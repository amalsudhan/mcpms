<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
$conn=dbconnect();	
$despatch_index=$_REQUEST['despatch_index'];
$stype=$_GET['sval']; 
$today =  date('d/m/Y');
$despatch_id=getafield($conn,"despatch_id","godown.despatch_m","where despatch_index=$despatch_index"); 

$filename="badstock_receipt";
header("Content-Type: application/vnd.ms-word");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=".$filename.".doc");
//$agent->init();
?>
<form name="form1" id="form1" method="post">
<table  width="100%"  border="0">
<tr align="center"><b>No:<?php echo $despatch_id?></b></tr>
<br><tr align="center"><b>	&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
HDS Paying Counter</b></tr></br>
<tr align="center"><b>   &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;Medical College Hospital, Trivandrum</b></tr>
<br><tr align="center"><b>    &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Trivandrum</b></tr></br>

<p>
</p>
<tr align="center"><b>From</b></tr>
<br><tr align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;The secretary</tr></br>
	   <tr align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;HDS, Paying Counter</tr>
	   
<p>
</p>

<?php
$sql_main=pg_query($conn,"select * from godown.despatch_m where despatch_index=$despatch_index");
if($row_ma=pg_fetch_object($sql_main))
{
	$despatch_id=$row_ma->despatch_id;
	$despatch_date=$row_ma->despatch_date;
	$dis_date=getdisplaydate($despatch_date);
	$dtype=$row_ma->dtype;
	$comp_id=$row_ma->comp_id;
	
	$comp_name=getAfield($conn,"company_name","parameter.company_m","where comp_id='$comp_id'");
	$address=getAfield($conn,"address","parameter.company_m","where comp_id='$comp_id'");
	$city=getAfield($conn,"city","parameter.company_m","where comp_id='$comp_id'");
	$state=getAfield($conn,"state","parameter.company_m","where comp_id='$comp_id'");
	$pincode=getAfield($conn,"pincode","parameter.company_m","where comp_id='$comp_id'");
	
	$despatch_mode=$row_ma->despatch_mode;
	$d_type=getAfield($conn,"categoryname","parameter.category","where categoryshort='$dtype'");
	$receiptno=$row_ma->receiptno;
	$courier_name=$row_ma->courier_name;
	$courier_charge=$row_ma->courier_charge;
}
?>
<tr align="center"><b>To</b></tr>
<br><tr align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $comp_name ?></tr></br>
<tr align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $address ?></tr>
<br><tr align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $city ?></tr></br>
<tr align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $state ?></tr>
<br><tr align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $pincode ?></tr></br>

<p>
</p>
<tr align="center">Sir, </tr>
<br><tr align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sub:- <?php echo $d_type." "; ?>settlement of Medicine - Reg-</tr></br>
<?php
if($stype=='1')
{
?>
<tr align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ref:- Nearing Expiry/Banned/Price Revision/Slow moving/Damaged/Without order/Batch Variation</tr>
<?php
}
else
{
?>
<br><tr align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ref:-<?php echo $d_type ?></tr></br>
<?php
}
?>

<tr>
<p>
</p>
</tr>

<tr align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Please make necessary arrangements to replace / send credit note for the following Date Nearing Expiry/Banned/Price Revision/Slow
moving/Damaged/Without order medicines</tr>
	   
<p>
</p>

<table  width="100%"  border="0">
<tr>
	<th style="font-size:12px ">Sl no</th>
	<th style="font-size:12px ">Product</th>
	<th style="font-size:12px ">D-Type</th>
	<th style="font-size:12px ">HSN.Code</th>
	<th style="font-size:12px ">P.Type</th>
	<th style="font-size:12px ">Batch Id</th>
	<th style="font-size:12px ">Exp Date</th>
	<th style="font-size:12px ">Inv No& Date</th>
	<th style="font-size:12px ">Sup.R</th>
	<th style="font-size:12px ">Tax</th>
	<th style="font-size:12px ">CR</th>
	<th style="font-size:12px ">Qty</th>
	<th style="font-size:12px ">Amount</th>
</tr>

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
		$expiry_date=getAfield($conn,"expiry_date","godown.exgodown_receipt_d","where product_index='$product_index' and batch_id='$batch_id' ");
		$dis_expire1=getdisplaydate($expiry_date);
		$newdate=split('/',$dis_expire1);
		$dis_expire=$newdate[1].'/'.$newdate[2];
		$invoiceno=$row_s->invoiceno;
		$disp_type=$row_s->dtype;
		$cr=getAfield($conn,"cr","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
		$supr1=getAfield($conn,"supplier_rate","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");

		$pack=getAfield($conn,"pack","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
		if($pack>1)
		//$supr=round($supr1/$pack,2);
		$supr=round($supr1/$pack,4);
		else
		$supr=round($supr1,4);
		$disc=getAfield($conn,"discount","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
		$tax=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
		if($tax==0)
		{
		$tax=getAfield($conn,"st","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
		}
		if($disc > 0)
		{
		$newsupr=$supr-($supr *( $disc/100));
		}
		else
		{
		$newsupr=$supr;
		}
		$tax_amt=$newsupr * ($tax/100);
		$quantity=$row_s->quantity;
		//$amount=$quantity*($newsupr + $tax_amt);
		$amount=$quantity * $cr;
		$total=$total+$amount;
?>

<tr>
	<td align="center" style="font-size:12px "><?php echo $sl ?></td>
	<td align="center" style="font-size:12px "><?php echo $description ?></td>
	<td align="center" style="font-size:12px "><?php echo $disp_type ?></td>
	<td align="center" style="font-size:12px "><?php echo $hsn ?></td>
	<td align="center" style="font-size:12px "><?php echo $ptype ?></td>
	<td align="center" style="font-size:12px "><?php echo $batch_id ?></td>
	<td align="center" style="font-size:12px "><?php echo $dis_expire ?></td>
	<td align="center" style="font-size:12px "><?php echo $invoiceno ?></td>
	<td align="center" style="font-size:12px "><?php echo $newsupr ?></td>
	<td align="center" style="font-size:12px "><?php echo $tax_amt ?></td>
	<td align="center" style="font-size:12px "><?php echo $cr ?></td>
	<td align="center" style="font-size:12px "><?php echo $quantity ?></td>
	<td align="center" style="font-size:12px "><?php echo $amount ?></td>
</tr>


		
			
<?php
	$sl++;
				
}
?>
</table>

<p>
</p>

<tr>
	       <td align="right" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>Total</b></td>
	
	      <td align="center" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
		           &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;
				   &nbsp; <b><?php echo $total ?></b></td>
</tr>

<p>
</p>
<tr align="center">If no action is taken on this report within 30 days, the cost of the above items will be deduced from your next due bill.</tr>
<p>
</p>

  <tr align="right">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
Yours Faithfully</tr>

<tr>
<p>
</p>
</tr>
  <tr align="right">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
Office Supdt / Officer in Charge</tr>

  <tr align="right">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;(for Secretary, HDS)</tr>

<p>
</p>
<tr align="left"><?php echo $today ?></tr>
<p>
</p>

</table>
	
</form>