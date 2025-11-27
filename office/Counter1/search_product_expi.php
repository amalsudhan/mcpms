<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Counter/mcpmsajaxcountr.js");
	//include("../System/headermaster.php");
	//include("../Counter/mcpmscounter.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$db_cur=getdbdate($curnt_date);
	$row_id=$_REQUEST['row_id'];
	$order_qty=$_GET['order_qty'];
	$prod_index=$_GET['prod_index'];
	$sel_type=$_GET['type'];
	$prev_prod=$_REQUEST['dispvl'];
	$prev_btch=$_REQUEST['batchd'];
	$UsrOffiId=$_SESSION['office_type'];
	
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;
	
	$searchbys=isset($_POST["search_fiel"]) && $_POST["search_fiel"] ? test_input($_POST["search_fiel"]) : 1;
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
	function setvalues(rwid,prodct_name,typ,cmp,batch,expir,rate,qty,sr)
	{
		var prev_pro=document.getElementById('prev_pro').value;
		var prev_bat=document.getElementById('prev_bat').value;
		var sp_vlu=prev_pro.split('~')
		var ba_vlu=prev_bat.split('~')
		var len=sp_vlu.length;
		
		for(var l=1;l<=len-1;l++)
		{
			
			var valuel=sp_vlu[l];
			var btchl=ba_vlu[l];
			batch=trim(batch);
			if(valuel==prodct_name && btchl==batch)
			{
				alert("The Product is Already Existed");
				return false;
			}
			
		}
		//alert(prodct_name);
		window.opener.document.getElementById('txt_product'+rwid).value=prodct_name;
		window.opener.document.getElementById('txt_type'+rwid).value=typ;
		window.opener.document.getElementById('txt_mfgr'+rwid).value=cmp;
		window.opener.document.getElementById('txt_batch'+rwid).value=batch;
		window.opener.document.getElementById('txt_expiry'+rwid).value=expir;
		window.opener.document.getElementById('txt_sr'+rwid).value=sr;
		window.opener.document.getElementById("order_qty_box").innerHTML="Available quantity:"+qty;
 		window.close();
	}
	function set_nil_product(id)
	{
			//alert(id);
			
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
			<td colspan="2">: <input type="text" name="txtsearch" id="txtsearch" onKeyUp="return ajaxpagemcpms('Search_text_expirc');" class="txtboxlargem1" >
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
				<th width="9%" class="tdth1">Type</th>
				<th align="center" width="9%" class="tdth1">Batch</th>
				<th align="center" width="9%" class="tdth1">Expiry</th>
				<th align="center" width="9%" class="tdth1">Rate</th>
				<th align="center" width="9%" class="tdth1">Quantity</th>
				<th align="center" width="9%" class="tdth1">Price</th>
				<th align="center" width="9%" class="tdth1">Cmp Id</th>
			</tr>
			</table>
			
			<div id="disp" style="overflow-y:scroll; height:400; width:705; background-color:#ffffff">
			<table width="92%" border="0">
				<?php
					$i=1;
					if($sel_type=='E')
					{
						$end_dt = date('Y-m-d', strtotime('+3 month')); //changed 1 month to 3 month
						//echo $date;
						$Qry="SELECT *
								  FROM godown.stock_godown_m where expiry_date<='$end_dt' and stock_godown_m_index IN
								  (select stock_godown_m_index from godown.stock_godown_d where (counter_quantity -sales_quantity>0) and counter_index='$counter_indx') order by expiry_date asc";
					
					}
					else
					{
						$Qry="SELECT *
								  FROM godown.stock_godown_m where stock_godown_m_index IN
								  (select stock_godown_m_index from godown.stock_godown_d where (counter_quantity-sales_quantity >0) and counter_index='$counter_indx') order by product_index asc";
					}//echo $Qry;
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
						$expiry_date=getdisplaydate($rows->expiry_date);
						$sel_price=$rows->sel_price;
						$stock_godown_m_index=$rows->stock_godown_m_index;
						//$quantity=$rows->quantity;
						//$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id' and sel_price='$sel_price'");
						//$coustock=get_Counter_stock_count($conn,$product_index,$counter_indx,$batch_id,$sel_price);
						//$coustock=1;
						$coustock1=getAfield($conn,"counter_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_godown_m_index'");
						$coustock2=getAfield($conn,"sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_godown_m_index'");
						$coustock=$coustock1-$coustock2;
						$cr=$rows->cr;
						
						if($coustock>0)
						{
						if($color=="#C0D5DA")
						{
							$color="#A6B9D0";
						}
						else
						{
							$color="#C0D5DA";
						}
						
				?>
					<tr id="rowid<?php echo $i ?>" bgcolor="<?php echo $color ?>" title="Click For Selecting Product" onClick="return setvalues(<?php echo $row_id ?>,'<?php echo $product_name ?>','<?php echo $product_type ?>','<?php echo $comp_id ?>','<?php echo $batch_id ?>','<?php echo $expiry_date ?>','<?php echo $cr ?>','<?php echo $coustock ?>','<?php echo $sel_price ?>');">
					<td width="27%"><a href="" id="desc<?php echo $i ?>" name="desc<?php echo $i ?>" style="color:#000000 "><label style="font-size:10px; " ><?php echo $product_name; ?></label></a></td>
					<input type="hidden" name="prdct_indx<?php echo $i ?>" id="prdct_indx<?php echo $i ?>" value="<?php echo $product_index ?>">
					<td width="9%"><label id="type<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $product_type; ?></label></td>
					<td width="9%"><label id="bat<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $batch_id; ?></label></td>
					<td width="9%"><label id="exp<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $expiry_date; ?></label></td>
					<td width="9%"><label id="rate<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $cr; ?></label></td>
					<td width="9%"><label id="qty<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $coustock; ?></label></td>
					<td width="9%"><label id="sr<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $sel_price; ?></label></td>
					<td width="9%"><label id="mfg<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $comp_id; ?></label></td>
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