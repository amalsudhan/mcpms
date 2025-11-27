<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Godown/purchase_pdt_ajax.js");
	//include("../System/headermaster.php");
	//include("../Counter/mcpmscounter.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$searchbys=isset($_POST['search_fiel']) && trim($_POST['search_fiel'] )? $_POST['search_fiel'] :'1';
	$db_cur=getdbdate($curnt_date);
	$row_id=$_REQUEST['row_id'];
	$fn =	$_REQUEST['order_index'];
	 $hot=$_REQUEST['hot'];
	  $selrowstr=$_REQUEST['sel'];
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
	
	function setvalues(rwid,prdct,hsn,typ,mfgr,pack,hot,selrow)
	{
	//alert(selrow[0]);
		//alert("rw..."+rwid+"nm.."+prdct+"type..."+typ+bx+stk+mnthly+avg+invnum+invdt+lastq+cstok);
		var data=prdct.split('-');
		var pdt_name=data[0];
		var pdt_index=data[1];
		var order_index1=prdct.split('/');
		var order_index=order_index1[1];
		var prod_ord_index=pdt_index+","+order_index; 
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
		var rwid=selrow[0];
		//if(selrow[0])
		//var selrowArray=selrow.split
		//var selection = hot.getSelected();
		//alert(selection);
	    var productDesInd=pdt_index+"*"+pdt_name;
		//alert(productDesInd);
		 //window.opener.hot.spliceCol(selrow[1], selrow[0], 0, ''); // add new cell
		window.opener.hot.setDataAtCell(rwid, 0, productDesInd);
		//window.opener.document.getElementById('txt_prod_code'+rwid).value=prod_ord_index;
		//window.opener.document.getElementById('product_sel'+rwid).value=pdt_name;
		window.opener.hot.setDataAtCell(rwid, 1, hsn);
		window.opener.hot.setDataAtCell(rwid, 2, typ);
		window.opener.hot.setDataAtCell(rwid, 3, mfgr);
		window.opener.hot.setDataAtCell(rwid, 6, pack);
		//window.opener.document.getElementById('txt_pack'+rwid).value=pack;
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
			<td width="10%"  align="left" class="smallabel">Search By</td><input name="order_index" id="order_index" type="hidden" value="<?php echo $fn ?>" >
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
					//echo "<option value=4>Chemical Name</option>";
					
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
			
			<table width="743" border="0">
			<tr bgcolor="#CCCCFF">
				<th width="100" class="tdth1">Product Name</th>
				<th width="25" class="tdth1">HSN.Code</th>
				<th align="center" width="25" class="tdth1">Type</th>
				<th align="center" width="25" class="tdth1">Mfgr</th>
				<th align="center" width="25" class="tdth1">Pack</th>
				<th align="center" width="25" class="tdth1">Quantity</th>
			</tr>
			</table>
			
			<div id="disp" style="overflow-y:scroll; height:400; width:800; background-color:#ffffff">
			<table width="95%" height="26" border="0">
			
			
			
				<?php
				
					$i=1;
					//$sqlselect="select batch_id,godow.product_index,sel_price from godown.stock_godown_m as godow
					//join
					//parameter.product_m as prd on prd.product_index=godow.product_index where godow.expiry_date>='$db_cur'";
					$sqlselect="select * from parameter.product_m where product_index in
								(select distinct(product_index) from godown.godown_order_d where order_index='$fn')";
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
						$ptype=$rows->ptype;
						$hsn=$rows->hsn_code;
						$comp_id=$rows->comp_id;
						$case_qty=$rows->case_qty;
						$quantity=getAfield($conn,"quantity","godown.godown_order_d","where order_index=$fn and product_index = $product_indx ");
						$product_name=$descrptn."-".$product_indx."-".$ptype."(Company :".$comp_id.")"."/".$fn;
						
						if($color=="#C0D5DA")
						{
							$color="#A6B9D0";
						}
						else
						{
							$color="#C0D5DA";
						}
				?>
					<tr id="rowid<?php echo $i ?>" bgcolor="<?php echo $color ?>" title="Click For Selecting Product" 
					onClick="return setvalues(<?php echo $row_id ?>,'<?php echo $product_name ?>','<?php echo $hsn ?>','<?php echo $ptype ?>','<?php echo $comp_id ?>','<?php echo $case_qty ?>','<?php echo $hot ?>','<?php echo $selrowstr ?>');">
					<td width="100"><a href="" id="rowida<?php echo $i ?>" name="rowida<?php echo $i ?>" style="color:#000000 "><label style="font-size:10px; " ><?php echo $product_name; ?></label></a></td>
					<td width="25"><label id="type<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $hsn; ?></label></td>
					<td width="25"><label id="type<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $ptype; ?></label></td>
					<td width="25"><label id="comp<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $comp_id; ?></label></td>
					<td width="25"><label id="bxqt<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $case_qty; ?></label></td>
					<td width="25"><label id="qty<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $quantity; ?></label></td>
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