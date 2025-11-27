<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Godown/product_order_ajax.js");
	//include("../System/headermaster.php");
	//include("../Counter/mcpmscounter.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$searchbys=isset($_POST['search_fiel']) && trim($_POST['search_fiel'] )? $_POST['search_fiel'] :'1';
	$db_cur=getdbdate($curnt_date);
	$row_id=$_REQUEST['row_id'];
	$sup_id=$_REQUEST['supplier_id'];
	$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
	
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
		//alert(value1);
	}
	function setvalues(rwid,prdct,typ,bx,stk,mnthly,avg,invnum,invdt,lastq,cstok)
	{
		//alert("rw..."+rwid+"nm.."+prdct+"type..."+typ+bx+stk+mnthly+avg+invnum+invdt+lastq+cstok);
		var data=prdct;
		var val=data.split('-');
		var pdt_name=val[0];
		var pdt_index=val[1];
		var prev_pro=document.getElementById('prev_pro').value;
		var sp_vlu=prev_pro.split('~')
		var len=sp_vlu.length;
		
		for(var l=1;l<=len-1;l++)
		{
			
			var valuel=sp_vlu[l];
			if(valuel==prdct)
			{
				alert("The Product is Already Existed");
				return false;
			}
			
		}
		window.opener.document.getElementById('product_sel'+rwid).value=pdt_name;
		window.opener.document.getElementById('txt_prod_code'+rwid).value=pdt_index;
		window.opener.document.getElementById('txt_type'+rwid).value=typ;
		window.opener.document.getElementById('txt_bx_qty'+rwid).value=bx;
		window.opener.document.getElementById('txt_stck'+rwid).value=stk;
		window.opener.document.getElementById('txt_mnt'+rwid).value=mnthly;
		window.opener.document.getElementById('txt_avg_sal'+rwid).value=avg;
		window.opener.document.getElementById('txt_inv_no'+rwid).value=invnum;
		window.opener.document.getElementById('txt_dat'+rwid).value=invdt;
		window.opener.document.getElementById('txt_lp_qty'+rwid).value=lastq;
		window.opener.document.getElementById('txt_cstk'+rwid).value=cstok;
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
<form id="frm" name="frm" method="post" action="">
	
	<input type="hidden" name="supplier_index" id="supplier_index" value="">
	<input type="hidden" name="cmpany" id="cmpany" value="">
	<input type="hidden" name="prev_pro" id="prev_pro" value="<?php echo $prev_prod ?>">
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
			<td width="10%"  align="left" class="smallabel">Search By</td><input name="supp_id" id="supp_id" type="hidden" value="<?php echo $sup_index ?>" >
			  <td colspan="2">: <select name="search_fiel" id="search_fiel" class="combo_small" onChange="submit(this.form);">
			  <?php
				if($searchbys==1)
				{
					echo "<option value=1 selected='selected'>Product Name</option>";
					echo "<option value=2>Type</option>";
					//echo "<option value=3>Mfg</option>";
					//echo "<option value=4>Chemical Name</option>";
					
				}
				else
				if($searchbys==2)
				{
					echo "<option value=1>Product Name</option>";
					echo "<option value=2 selected='selected'>Type</option>";
					//echo "<option value=3>Mfg</option>";
					echo "<option value=4>Chemical Name</option>";
					
				}
				else
				if($searchbys==3)
				{
					echo "<option value=1>Product Name</option>";
					echo "<option value=2>Type</option>";
					//echo "<option value=3 selected='selected'>Mfg</option>";
					//echo "<option value=4>Chemical Name</option>";
					
				}
				else
				if($searchbys==4)
				{
					echo "<option value=1>Product Name</option>";
					echo "<option value=2>Type</option>";
					//echo "<option value=3>Mfg</option>";
					//echo "<option value=3 selected='selected'>Chemical Name</option>";
					
				}
				/*else
				if($searchbys==5)
				{
					echo "<option value=1>Product Name</option>";
					echo "<option value=2>Type</option>";
					echo "<option value=3>Mfg</option>";
					
				}
				else
				if($searchbys==6)
				{
					echo "<option value=1>Product Name</option>";
					echo "<option value=2>Type</option>";
					echo "<option value=3>Mfg</option>";
					
				}*/
				
			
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
			
			<table width="900" border="0">
			<tr bgcolor="#CCCCFF">
				<th width="29%" class="tdth1">Product Name</th>
				<th align="center" width="8%" class="tdth1">Type</th>
				<th align="center" width="5%" class="tdth1">Box Q</th>
				<th align="center" width="7%" class="tdth1">Stock</th>
				<th align="center" width="11%" class="tdth1">Monthly Requiement</th>
				<th align="center" width="8%" class="tdth1">Average sale</th>
				<th align="center" width="9%" class="tdth1">Invoice No.</th>
				<th align="center" width="9%" class="tdth1">Invoice Dt.</th>
				<th align="center" width="7%" class="tdth1">Lastp Qty.</th>
				<th align="center" width="7%" class="tdth1">Counter Stock.</th>
			</tr>
			</table>
			
			<div id="disp" style="overflow-y:scroll; height:400; width:950; background-color:#ffffff">
			<table width="95%" border="0">
			
			
			
				<?php
				
					$i=1;
					//$sqlselect="select batch_id,godow.product_index,sel_price from godown.stock_godown_m as godow
					//join
					//parameter.product_m as prd on prd.product_index=godow.product_index where godow.expiry_date>='$db_cur'";
					$sqlselect="select * from parameter.product_m where comp_index in 
					(select comp_index from parameter.supplier_d where sup_index=$sup_index)";
					 if($searchbys==1)
					 {
					 	$sqlselect.=" order by description";
					 }
					 else
					 if($searchbys==2)
					 {
					 	$sqlselect.=" order by ptype";
					 }
					/* if($searchbys==3)
					 {
					 	$sqlselect.=" order bycomp_id";
					 }
					 if($searchbys==4)
					 {
					 	$sqlselect.=" order by chemical_name";
					 }*/
					$qury_row=pg_query($conn,$sqlselect);
					while($rows=pg_fetch_object($qury_row))
					{
						//$month=array();
						$product_indx=$rows->product_index;
						$descrptn=$rows->description;
						$product_name=$descrptn."-".$product_indx."-".$ptype."(Company :".$comp_id.")";
						$ptype=$rows->ptype;
						$comp_id=$rows->comp_id;
						$case_qty=$rows->case_qty;
						$month_req=$rows->month_req;
						$invoice_indx=get_invoice($sup_index,$product_indx);
						$cstock=get_Counter_stock_n($conn,$product_indx);
						//$cstock=getAfield($conn,"counter_stock","godown.godown_order_d","where product_index=$product_indx");
						if($cstock<0)
							$cstock=0;
						$stock=get_godown_stock($product_indx);
						if($stock<0)
							$stock=0;
						$avg_sale=get_avg_Sale($product_indx);
						$avg_sale=round($avg_sale);
						if($invoice_indx)
						{
							$invoice_num=getAfield($conn,"invoiceno","godown.purchase_invoice_m","where invoice_index=$invoice_indx");
							$invoice_dat=getAfield($conn,"invoice_date","godown.purchase_invoice_m","where invoice_index=$invoice_indx");
							
							$qntity=getAfield($conn,"qty","godown.purchase_invoice_d","where invoice_index=$invoice_indx and product_index=$product_indx");
							$cr=getAfield($conn,"supplier_rate","godown.purchase_invoice_d","where invoice_index=$invoice_indx and product_index=$product_indx");
							$cost=$cr;
							$dis_inv=getdisplaydate($invoice_dat);
							
						}
						if($color=="#C0D5DA")
						{
							$color="#A6B9D0";
						}
						else
						{
							$color="#C0D5DA";
						}
				?>
					<!--<tr id="rowid<?php echo $i ?>" bgcolor="<?php echo $color ?>" title="Click For Selecting Product" 
					onClick="return setvalues(<?php echo $row_id ?>,'<?php echo $product_name ?>','<?php echo $ptype ?>','<?php echo $case_qty ?>',
					'<?php echo $stock ?>','<?php echo $month_req ?>','<?php echo $avg_sale ?>','<?php echo $invoice_num ?>','<?php echo $invoice_dat ?>','<?php echo $qntity ?>','<?php echo $cstock ?>');">-->
					<!--<tr id="rowid<?php echo $i ?>" bgcolor="<?php echo $color ?>" title="Click For Selecting Product" onClick="return setvalues();">-->
					<tr id="rowid<?php echo $i ?>" bgcolor="<?php echo $color ?>" title="Click For Selecting Product" 
					onClick="return setvalues(<?php echo $row_id ?>,'<?php echo $product_name ?>','<?php echo $ptype ?>','<?php echo $case_qty ?>','<?php echo $stock ?>','<?php echo $month_req ?>','<?php echo $avg_sale ?>','<?php echo $invoice_num ?>','<?php echo $dis_inv ?>','<?php echo $qntity ?>','<?php echo $cstock ?>');">
					<td width="32%"><a href="" id="rowida<?php echo $i ?>" name="rowida<?php echo $i ?>" style="color:#000000 "><label style="font-size:10px; " ><?php echo $product_name; ?></label></a></td>
					<td width="5%"><label id="type<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $ptype; ?></label></td>
					<td width="7%"><label id="bxqt<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $case_qty; ?></label></td>
					<td width="6%"><label id="stock<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $stock; ?></label></td>
					<td width="11%"><label id="mthly<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $month_req; ?></label></td>
					<td width="8%"><label id="avg<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $avg_sale; ?></label></td>
					<td width="9%"><label id="invcnum<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $invoice_num; ?></label></td>
					<td width="9%"><label id="invoicdt<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $dis_inv; ?></label></td>
					<td width="6%"><label id="qty<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $qntity; ?></label></td>
					<td width="7%"><label id="cst<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $cstock; ?></label></td>
					<input type="hidden" name="prdct_indx<?php echo $i ?>" id="prdct_indx<?php echo $i ?>" value="<?php echo $product_indx ?>">
					
					</tr>
				<?php
						$i++;
					}
					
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