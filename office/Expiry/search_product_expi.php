<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Expiry/mcpmsajaxexpire.js");
	//include("../System/headermaster.php");
	//include("../Counter/mcpmscounter.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$db_cur=getdbdate($curnt_date);
	$row_id=$_REQUEST['row_id'];
	$sel_type=$_GET['type'];
	$prev_prod=$_REQUEST['dispvl'];
	$prev_btch=$_REQUEST['batchd'];
	$cmpany_id=$_REQUEST['cmpny'];
	$amntval=$_REQUEST['amnt'];
	
	$searchbys=isset($_POST["search_fiel"]) && $_POST["search_fiel"] ? test_input($_POST["search_fiel"]) : '1';
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extst1.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
	
	function gotoclear()
	{
		window.parent.location.href='assign_comp_supp.php';
		//document.getElementById('supplier').value=0;
	}
	function searchlabel(value1)
	{
		alert(value1);
	}
	function setvalues(rwid,prodct_name,hsn,typ,batch,expir,invce,crate,tax,qty,amnt,product_index,rate)
	{
	//alert(rate);
		var prev_pro=document.getElementById('prev_pro').value;
		var prev_bat=document.getElementById('prev_bat').value;
		var prev_amnt=document.getElementById('prev_amnt').value;
		var sp_vlu=prev_pro.split('~')
		var ba_vlu=prev_bat.split('~')
		var amnt_val=prev_amnt.split('~')
		var len=sp_vlu.length;
		var total=0;
		
		for(var l=1;l<=len-1;l++)
		{
			
			var valuel=sp_vlu[l];
			var btchl=ba_vlu[l];
			var tamnt=amnt_val[l]
			batch=trim(batch);
			if(valuel==prodct_name && btchl==batch)
			{
				alert("The Product is Already Existed");
				return false;
			}
			total=parseFloat(total);
			if(tamnt)
			tamnt=parseFloat(tamnt);
			total=total+tamnt;
		}
		//alert(total);
		total=parseFloat(total);
		amnt=parseFloat(amnt);
		var t_total=total+amnt;
		window.opener.document.getElementById('txt_product'+rwid).value=prodct_name;
		window.opener.document.getElementById('txt_product_code'+rwid).value=product_index;
		//window.opener.document.getElementById('txt_index'+rwid).value=stock_index;
		window.opener.document.getElementById('txt_hsn'+rwid).value=hsn;
		window.opener.document.getElementById('txt_type'+rwid).value=typ;
		window.opener.document.getElementById('txt_batch'+rwid).value=batch;
		window.opener.document.getElementById('txt_expiry'+rwid).value=expir;
		window.opener.document.getElementById('txt_invdat'+rwid).value=invce;
		window.opener.document.getElementById('txt_cr'+rwid).value=crate;
		window.opener.document.getElementById('txt_tax'+rwid).value=tax;
		//window.opener.document.getElementById('txt_qty'+rwid).value=qty;
		window.opener.document.getElementById('txt_stock'+rwid).value=qty;
		window.opener.document.getElementById('txt_cr_act'+rwid).value=rate;
		//window.opener.document.getElementById('txt_totl').value=t_total;
 		window.close();
	}
	function set_nil_product(id)
	{
			window.close();
	}
	
	
	</script>
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
</head>
<body style="overflow:hidden;float:none;position:fixed">
<form id="frm" name="frm" method="post" action="">
	
	<input type="hidden" name="supplier_index" id="supplier_index" value="">
	<input type="hidden" name="cmpany" id="cmpany" value="">
	<input type="hidden" name="prev_pro" id="prev_pro" value="<?php echo $prev_prod ?>">
	<input type="hidden" name="prev_bat" id="prev_bat" value="<?php echo $prev_btch ?>">
	<input type="hidden" name="prev_amnt" id="prev_amnt" value="<?php echo $amntval ?>">
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="5" align="center"><b>PRODUCT DETAILS</b></td>
		</tr>
		<tr>
		<td colspan="5" class="labels"><fieldset class="fieldsetnew">
		<table width="275%">
			<tr>
				
		  		<td colspan="5" ><legend>Product Details </legend></td>
		 		 <td></td>
		  	</tr>
		<tr>
			<td width="1%"></td>
			<td width="10%"  align="left" class="smallabel">Search By</td>
			  <td colspan="2">: <select name="search_fiel" id="search_fiel" class="combo_small" onChange="submit(this.form);">
			  <?php
				if($searchbys==1)
				{
					echo "<option value=1 selected='selected'>Product Name</option>";
					echo "<option value=2>Type</option>";
					echo "<option value=3>Mfg</option>";
					echo "<option value=4>Chemical Name</option>";
				}
				else
				if($searchbys==2)
				{
					echo "<option value=1>Product Name</option>";
					echo "<option value=2 selected='selected'>Type</option>";
					echo "<option value=3>Mfg</option>";
					echo "<option value=4>Chemical Name</option>";
					
				}
				else
				if($searchbys==3)
				{
					echo "<option value=1>Product Name</option>";
					echo "<option value=2>Type</option>";
					echo "<option value=3 selected='selected'>Mfg</option>";
					echo "<option value=4>Chemical Name</option>";
					
				}
				else
				if($searchbys==4)
				{
					echo "<option value=1>Product Name</option>";
					echo "<option value=2>Type</option>";
					echo "<option value=3>Mfg</option>";
					echo "<option value=3 selected='selected'>Chemical Name</option>";
					
				}
			?>
			
			  </select></td>
			<td width="1%"></td>
			<td width="1%"></td>
		</tr>
		
		
		<tr>
			<input type="hidden" name="hid_ser" id="hid_ser" value="<?php echo $searchbys ?>">
			<td width="1%"></td>
			<td  align="left" class="smallabel">Product </td>
			<td colspan="2">: <input type="text" name="txtsearch" id="txtsearch" onKeyUp="return ajaxpagemcpms('Search_text');" class="txtboxlargem1" >
			</td>
			<td width="1%"></td>
			<td width="1%"></td>
		</tr>
		
		<tr>
			<td width="1%"></td>
			<td colspan="4">
			
			<table width="639" border="0">
			<tr bgcolor="#CCCCFF">
				<th width="27%" class="tdth1">Product Name</th>
				<th width="10%" class="tdth1">HSN.Code</th>
				<th width="9%" class="tdth1">Type</th>
				<th align="center" width="9%" class="tdth1">Batch</th>
				<th align="center" width="9%" class="tdth1">Expiry</th>
				<th align="center" width="9%" class="tdth1">Invoice No& Date</th>
				<th align="center" width="9%" class="tdth1">Sup.Rate</th>
				<th align="center" width="9%" class="tdth1">Tax.Amt</th>
				<th align="center" width="9%" class="tdth1">Qty</th>
				<th align="center" width="9%" class="tdth1">Cmp Id</th>
				<th align="center" width="9%" class="tdth1">CRate</th>
				<th align="center" width="9%" class="tdth1">Suplier</th>
			</tr>
			</table>
			<input type="hidden" name="hid_type" id="hid_type" value="<?php echo $sel_type ?>">
			<input type="hidden" name="hid_cmp" id="hid_cmp" value="<?php echo $cmpany_id ?>">
			<div id="disp" style="overflow-y:scroll; height:400; width:705; background-color:#ffffff">
			<table width="92%" border="0">
				<?php
					$i=1;
					/*$Qry="select * from godown.exgodown_receipt_d where despatch_stat=0 and xreceipt_index IN
					(select xreceipt_index from godown.exgodown_receipt_m where ptype='$sel_type') and product_index IN
					(select product_index from parameter.product_m where comp_id='$cmpany_id')";*/
					/*$Qry="select distinct(product_index),batch_id,rate,expiry_date from godown.exgodown_receipt_d where despatch_stat=0 and 
					xreceipt_index IN (select xreceipt_index from godown.exgodown_receipt_m where ptype='$sel_type'and 
					product_index IN (select product_index from parameter.product_m where comp_id='$cmpany_id') )";*/
					  $Qry="select distinct(product_index),batch_id,rate,expiry_date from godown.exgodown_receipt_d where despatch_stat=0 and 
					xreceipt_index IN (select xreceipt_index from godown.exgodown_receipt_m where ptype='$sel_type' and 
					product_index IN (select product_index from parameter.product_m where comp_id='$cmpany_id' and product_index in 
					(select product_index from godown.stock_godown_m where (banned+damaged+expired+pricerevision+slowmoving+withoutorder) > 0)))";

					//echo $Qry;
					$qury_row=pg_query($conn,$Qry);
					if(pg_num_rows($qury_row))
					{
					while($rows=pg_fetch_object($qury_row))
					{
						$batch_id=$rows->batch_id;
						$product_index=$rows->product_index;
						$product_name=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
						$product_type=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
						$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
						$hsn=getAfield($conn,"hsn_code","parameter.product_m","where product_index='$product_index'");
						$exp_dat=$rows->expiry_date;
						$dis_expire1=getdisplaydate($exp_dat);
						$newdate=split('/',$dis_expire1);
						$expiry_date=$newdate[1].'/'.$newdate[2];
						$batch_id=trim($batch_id);
						$rate=$rows->rate;
						//$stock_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id'");
						$invoice=getAfield($conn,"invoiceno","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$exp_dat'");
						$supr1=getAfield($conn,"supplier_rate","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$exp_dat'");
						$pack=getAfield($conn,"pack","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$exp_dat'");
						if($pack >1)
						//$supr=round($supr1/$pack,2);
						$supr=round($supr1/$pack,4);
						else
						$supr=$supr1;
						$disc=getAfield($conn,"discount","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$exp_dat'");
						$tax=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$exp_dat' ");
						if($tax==0)
						{
						$tax=getAfield($conn,"st","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$exp_dat' ");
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
						$invoice_date=getAfield($conn,"invoice_date","godown.purchase_invoice_m","where invoiceno='$invoice'");
						$dis_invoice=getdisplaydate($invoice_date);
						$supplier=getAfield($conn,"supplier","godown.purchase_invoice_m","where invoiceno='$invoice'");
						
						//$qty_received=$rows->qty_received;
						/*$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where despatch_stat=0 and batch_id='$batch_id'
					and product_index='$product_index' and expiry_date='$exp_dat' and  xreceipt_index in (select xreceipt_index from godown.exgodown_receipt_m where ptype='$sel_type')");
						$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
					and product_index='$product_index' and dtype='$sel_type'");
					
						$blnz_qty=$qty_received-$qty_despatch;*/
						
						if($sel_type=='B')
						{
						$blnz_qty=getAfield($conn,"banned","godown.stock_godown_m","where  product_index='$product_index' and batch_id='$batch_id' ");
						}
						else if($sel_type=='D')
						{
						$blnz_qty=getAfield($conn,"damaged","godown.stock_godown_m","where  product_index='$product_index' and batch_id='$batch_id' ");
						}
						else if($sel_type=='E')
						{
						$blnz_qty=getAfield($conn,"expired","godown.stock_godown_m","where  product_index='$product_index' and batch_id='$batch_id' ");
						}
						else if($sel_type=='S')
						{
						$blnz_qty=getAfield($conn,"slowmoving","godown.stock_godown_m","where  product_index='$product_index' and batch_id='$batch_id' ");
						}
						else if($sel_type=='P')
						{
						$blnz_qty=getAfield($conn,"pricerevision","godown.stock_godown_m","where  product_index='$product_index' and batch_id='$batch_id' ");
						}
						else if($sel_type=='W')
						{
						$blnz_qty=getAfield($conn,"withoutorder","godown.stock_godown_m","where  product_index='$product_index' and batch_id='$batch_id' ");
						}
						$amnt=$newsupr*$blnz_qty;
						
						if($color=="#C0D5DA")
						{
							$color="#A6B9D0";
						}
						else
						{
							$color="#C0D5DA";
						}
						$invdat=$invoice." ".$dis_invoice;
						
						if($blnz_qty>0)
						{
				?>
					<input type="hidden" name="prdct_indx<?php echo $i ?>" id="prdct_indx<?php echo $i ?>" value="<?php echo $product_index ?>">
					<!--<input type="hidden" name="stock_indx<?php echo $i ?>" id="stock_indx<?php echo $i ?>" value="<?php echo $stock_index ?>">-->
					<tr id="rowid<?php echo $i ?>" bgcolor="<?php echo $color ?>" title="Click For Selecting Product" onClick="return setvalues(<?php echo $row_id ?>,'<?php echo $product_name ?>','<?php echo $hsn ?>','<?php echo $product_type ?>','<?php echo $batch_id ?>','<?php echo $expiry_date ?>','<?php echo $invdat ?>','<?php echo $supr ?>','<?php echo $tax_amt ?>','<?php echo $blnz_qty ?>','<?php echo $amnt ?>','<?php echo $product_index ?>','<?php echo $rate ?>');">
					<td width="27%"><a href="" id="desc<?php echo $i ?>" name="desc<?php echo $i ?>" style="color:#000000 "><label style="font-size:10px; " ><?php echo $product_name; ?></label></a></td>
					<td width="9%"><label id="hsn<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $hsn; ?></label></td>
					<td width="9%"><label id="type<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $product_type; ?></label></td>
					<td width="9%"><label id="bat<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $batch_id; ?></label></td>
					<td width="9%"><label id="exp<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $expiry_date; ?></label></td>
					<td width="9%" align="center"><label id="invadat<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $invoice; ?><br><?php echo $dis_invoice  ?></label></td>
					<td width="9%"><label id="cr<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $newsupr; ?></label></td>
					<td width="9%"><label id="tax<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $tax_amt; ?></label></td>
					<td width="9%"><label id="qty<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $blnz_qty; ?></label></td>
					<td width="9%"><label id="mfg<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $comp_id; ?></label></td>
					<td width="9%"><label id="cr_act<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $rate; ?></label></td>
					<td width="9%"><label id="supplier<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $supplier; ?></label></td>
					</tr>
				<?php
				$i++;
					}
						
						}
						}
						else
						{?>
							<tr>
					<td colspan="9" align="center">No Products<input name="no_stock" type="button"  title="Click For Return to  Issue" value="Click here"
					onClick="return set_nil_product(<?php echo $row_id ?>);"></td>
					</tr>
						<?php }
				?>
				
			</table>
			<input type="hidden" name="txthidi" id="txthidi" value="<?php echo $i ?>">
			</div>
			</td>
			<td width="1%"></td>
		</tr>
		</table>
     </fieldset></td>
    </tr>
	
		
		
	</table>
	
</form>
</body>
</html>