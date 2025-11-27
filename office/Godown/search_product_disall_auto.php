<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	//include("../Counter/mcpmsajaxcountr.js");
	//include("../System/headermaster.php");
	//include("../Counter/mcpmscounter.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$db_cur=getdbdate($curnt_date);
	$row_id=$_REQUEST['row_id'];
	$counter_id=$_REQUEST['counter_id']; 
	$order_no=$_REQUEST['order_no'];
	$counter_index=$_GET['counter_index'];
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
	function setvalues(rwid,pdtindex,pdtname,type,mfgr,qrdqty,batch,expiry,sr,stock,counter_stock)
	{
		//window.opener.document.getElementById('txt_mfg'+rwid).value=mfg;
		/*alert(rwid);
		alert(pdtindex);
		alert(pdtname);
		alert(type);
		alert(mfgr);
		alert(qrdqty);
		alert(batch);
		alert(expiry);
		alert(sr);
		alert(counter_stock);*/
		
		window.opener.document.getElementById('txt_product_code'+rwid).value=pdtindex;
		window.opener.document.getElementById('txt_product'+rwid).value=pdtname;
		window.opener.document.getElementById('txt_type'+rwid).value=type;
		window.opener.document.getElementById('txt_mfg'+rwid).value=mfgr;
		window.opener.document.getElementById('txt_ord_qty'+rwid).value=qrdqty;
		window.opener.document.getElementById('txt_batch'+rwid).value=batch;
		window.opener.document.getElementById('txt_expiry'+rwid).value=expiry;
		window.opener.document.getElementById('txt_sr'+rwid).value=sr;
		window.opener.document.getElementById('pdtindex').value=pdtindex;
		
		window.opener.document.getElementById('txt_avail_stock'+rwid).value=stock;
		window.opener.document.getElementById('txt_cstock'+rwid).value=counter_stock;
		
 		window.close();
	}
	function set_nil_product(id)
	{
			//alert(id);
			window.opener.document.getElementById('txt_product_code'+id).value='0';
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
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="5" align="center"><b>COUNTER ISSUE</b></td>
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
				<th align="center" width="9%" class="tdth1">Batch</th>
				<th align="center" width="9%" class="tdth1">Expiry</th>
				<th align="center" width="9%" class="tdth1">Stock</th>
				<th align="center" width="9%" class="tdth1">Ord. Qty</th>
				<th align="center" width="9%" class="tdth1">Type</th>
				<th align="center" width="9%" class="tdth1">Box Qty</th>
				<th align="center" width="9%" class="tdth1">Mfgr</th>
				<th align="center" width="10%" class="tdth1">SR</th>
				<th align="center" width="10%" class="tdth1">CStock</th>
			</tr>
			</table>
			
			<div id="disp" style="overflow-y:scroll; height:200; width:710; background-color:#ffffff">
			<table width="92%" border="0">
				<?php
					
					//$product_index=getAfield($conn,"product_index","counter.counter_order_d","where corder_index=$order_no"); print($product_index);
					$i=1;
					//$Qry = "select batch_id, expiry_date,quantity, sel_price,packet FROM godown.stock_godown_m  where product_index=$product_index";
					/* $Qry = "select product_index,batch_id,expiry_date,quantity,sel_price,packet from godown.stock_godown_m  where product_index in (select product_index 
					from counter.counter_order_d where corder_index=$order_no) and  quantity  > 0 and expiry_date > '$db_cur' order by  expiry_date asc";*/
					
					 $Qry = "select product_index,batch_id,expiry_date,quantity,sel_price,packet from godown.stock_godown_m where product_index in 
(select product_index from counter.counter_order_d where corder_index=$order_no and  product_index not in
 (select product_index from godown.counter_issue_d where issue_index in(select issue_index from godown.counter_issue_m where corder_index=$order_no))
 ) 
and quantity > 0 and expiry_date > '$db_cur'  order by expiry_date asc ";
					//echo $Qry;
					$qury_row=pg_query($conn,$Qry);
					if(pg_num_rows($qury_row))
					{
					while($rows=pg_fetch_object($qury_row))
					{
						$batch_id=$rows->batch_id;
						$product_index=$rows->product_index;
						$expiry_date=getdisplayexpiry($rows->expiry_date);
						$pack=$rows->packet;
						$stock=$rows->quantity;
						$sr=$rows->sel_price;
						$product_name=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
						$product_type=getAfield($conn,"ptype","parameter.product_m","where product_index=$product_index");
						$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index=$product_index");
						$order_qty=getAfield($conn,"qty_ordered","counter.counter_order_d","where product_index=$product_index and corder_index=$order_no");
						/*$reduceQty = pg_query ($conn, "Select sum(qty_issued) from godown.counter_issue_d  where issue_index in (select  issue_index from godown.counter_issue_m 
																	where  status = 'P' and  app_status = 3  ) and  product_index = $product_index  and  batch_id = '$batch_id' and sr ='$sr'");			
						if(	$reduced_qty_row = pg_fetch_object ($reduceQty) )	
						{
								$qty_reduce = $reduced_qty_row -> sum;
						}
						$stock =  $stock - $qty_reduce;	*/
						$counter_stock=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d","where counter_index= $counter_index and stock_godown_m_index in 
							(select stock_godown_m_index from godown.stock_godown_m where product_index='$product_index'  and batch_id='$batch_id' )");
						if(!$counter_stock)
						$counter_stock=0;
						//$issue_qty=0;
						/*$QRY=pg_query($conn,"SELECT sum(qty_issued) as issue_qty
						  FROM godown.counter_issue_d where product_index='$product_index' and sr='$sr' and batch_id='$batch_id' and issue_index in (select issue_index from godown.counter_issue_m where status='C')");
						 if($row=pg_fetch_object($QRY))
						 $issue_qty=$row->issue_qty;
						 $stock=$stock-$issue_qty;
						 */
						
						if($color=="#C0D5DA")
						{
							$color="#A6B9D0";
						}
						else
						{
							$color="#C0D5DA";
						}
						
				?>
					<tr id="rowid<?php echo $i ?>" bgcolor="<?php echo $color ?>" title="Click For Selecting Product" onClick="return setvalues(<?php echo $row_id ?>,'<?php echo $product_index ?>','<?php echo $product_name; ?>','<?php echo $product_type; ?>','<?php echo $comp_id; ?>',
					'<?php echo $order_qty; ?>','<?php echo $batch_id ?>','<?php echo $expiry_date ?>','<?php echo $sr ?>','<?php echo $stock ?>','<?php echo $counter_stock ?>');">
					<td width="26%"><a href="" id="desc<?php echo $i ?>" name="desc<?php echo $i ?>" style="color:#000000 "><label style="font-size:10px; " ><?php echo $product_name; ?></label></a></td>
					<!--<td width="9%"><label id="pdtindex<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $product_index; ?></label></td>-->
					<td width="9%"><label id="type<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $batch_id; ?></label></td>
					<td width="9%"><label id="cmpid<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $expiry_date; ?></label></td>
					<td width="9%"><label id="bxqt<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $stock; ?></label></td>
					<td width="9%"><label id="bat<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $order_qty; ?></label></td>
					<td width="9%"><label id="exp<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $product_type; ?></label></td>
					<td width="9%"><label id="cst<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $pack; ?></label></td>
					<td width="10%"><label id="exp<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $comp_id; ?></label></td>
					<td width="10%"><label id="cst<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $sr; ?></label></td>
					<td width="10%"><label id="cst<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $counter_stock; ?></label></td>
					</tr>
				<?php
						$i++;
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