<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Godown/row_material_issue.js");
	//include("../System/headermaster.php");
	include("../Counter/mcpmscounter.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$db_cur=getdbdate($curnt_date);
	 $searchbys=isset($_POST['search_fiel']) && trim($_POST['search_fiel'] )? $_POST['search_fiel'] :'1';
	$row_id=$_REQUEST['row_id'];
	$_SESSION['rowid'] = $row_id;
	//echo $row_id;
	$prev_prod=$_REQUEST['dispvl'];

	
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
	//	function setvalues(rwid,prdct,typ,cmp,batch,expi,sr,stock)

	function setvalues(rwid,prdct,typ,cmp,batch,expi,sr,stock)
	{
		var prev_pro=document.getElementById('prev_pro').value;
		//alert(rwid);
		var sp_vlu=prev_pro.split('~')
		var len=sp_vlu.length;
		
		for(var l=1;l<=len-1;l++)
		{
			
			var valuel=sp_vlu[l];
			/*if(valuel==prdct )
			{
				alert("The Product is Already Existed");
				return false;
			}*/
			
		}
		if(stock<=0 || stock=="")
		{
			alert("No Stock Available");
			return false;
		}
		else
		{
			window.opener.document.getElementById('txt_product'+rwid).value=prdct;
			window.opener.document.getElementById('txt_type'+rwid).value=typ;
			window.opener.document.getElementById('txt_mfgr'+rwid).value=cmp;
			window.opener.document.getElementById('txt_batch'+rwid).value=batch;
			window.opener.document.getElementById('txt_expiry'+rwid).value=expi;
			window.opener.document.getElementById('txt_sr'+rwid).value=sr;
			window.opener.document.getElementById('stock'+rwid).value=stock;
			
			window.close();
		}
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
			<td colspan="2">: <input type="text" name="txtsearch" id="txtsearch" onKeyUp="ajaxpagemcpms('Search_text_new',this.value);" class="txtboxlargem1" >
			</td>
			<td width="1%"></td>
			<td width="1%"></td>
		</tr>
		
		<tr>
			<td width="1%"></td>
			<td colspan="4">
			<div id="disp" style="overflow-y:scroll; height:400; width:700; background-color:#ffffff">
			<table width="620" border="1" id="tblpdctid" style="font-size:14px;  " cellpadding="0" cellspacing="0">
			<thead>
			<tr bgcolor="#CCCCFF">
				
				<th width="30%" class="tdth1">Product Name</th>
				<th align="center" width="10%" class="tdth1">Type</th>
				<th align="center" width="10%" class="tdth1">Mfg</th>
				<th align="center" width="10%" class="tdth1">Batch Id</th>
				<th align="center" width="10%" class="tdth1">Expiry Date</th>
				<th align="center" width="10%" class="tdth1">SR</th>
				<th align="center" width="10%" class="tdth1">Stock</th>
			</tr>
			</thead>
	<tbody>
	</tbody>
			</table>
			</div>
			<!--<div id="disp" style="overflow-y:scroll; height:400; width:700; background-color:#ffffff">
			<table width="90%" border="0">
			
			
			
				<?php
					/*$i=1;
					//$sqlselect="select distinct batch_id,product_index from godown.solution_receipt_d where expiry_date>='$db_cur' order by product_index ";
					$sqlselect="select distinct batch_id,product_index from godown.solution_receipt_d  order by product_index ";
					
					
					$qury_row=pg_query($conn,$sqlselect);
					while($rows=pg_fetch_object($qury_row))
					{
						$batch_id=$rows->batch_id;
						$product_index=$rows->product_index;
						
						$product_name=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
						$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
						$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
						$case_qty=getAfield($conn,"case_qty","parameter.product_m","where product_index='$product_index'");
						$expiry_date=getAfield($conn,"expiry_date","godown.solution_receipt_d","where batch_id='$batch_id' and product_index='$product_index'");
						$sr=getAfield($conn,"sr","godown.solution_receipt_d","where batch_id='$batch_id' and product_index='$product_index'");
						$dis_expire=getdisplaydate($expiry_date);
						$stock=getrawstock($conn,$product_index);
						if($color=="#C0D5DA")
						{
							$color="#A6B9D0";
						}
						else
						{
							$color="#C0D5DA";
						}
				?>
					<tr id="rowid<?php echo $i ?>" bgcolor="<?php echo $color ?>" title="Click For Selecting Product" onClick="return setvalues(<?php echo $row_id ?>,'<?php echo $product_name ?>','<?php echo $ptype ?>','<?php echo $comp_id ?>','<?php echo $batch_id ?>','<?php echo $dis_expire ?>',<?php echo $sr ?>,<?php echo $stock ?>);">
					<td width="10%" align="center"><label id="slno<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $i; ?></label></td>
					<td width="30%"><a href="" id="rowida<?php echo $i ?>" name="rowida<?php echo $i ?>" style="color:#000000 "><label style="font-size:10px; " ><?php echo $product_name; ?></label></a></td>
					<td width="10%"><label id="type<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $ptype; ?></label></td>
					<td width="10%"><label id="cmpid<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $comp_id; ?></label></td>
					<td width="10%"><label id="batch<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $batch_id; ?></label></td>
					<td width="10%"><label id="exp<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $dis_expire; ?></label></td>
					<td width="10%"><label id="sr<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $sr; ?></label></td>
					<td width="10%"><label id="stock<?php echo $i ?>" style="font-size:10px; color:#000000"><?php echo $stock; ?></label></td>
					<input type="hidden" name="prdct_indx<?php echo $i ?>" id="prdct_indx<?php echo $i ?>" value="<?php echo $product_index ?>">
					</tr>
				<?php
						$i++;
					}*/
				?>
				
			</table>-->
			
</form>
</body>
</html>