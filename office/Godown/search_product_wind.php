<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Godown/mcpmsajaxgodown.js");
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
	function setvalues(rwid,prdct,batch,cmp,typ,bx)
	{
		var prev_pro=document.getElementById('prev_pro').value;
		
		var sp_vlu=prev_pro.split('~')
		var len=sp_vlu.length;
		
		for(var l=1;l<=len-1;l++)
		{
			
			/*var valuel=sp_vlu[l];
			if(valuel==prdct)
			{
				alert("The Product is Already Existed");
				return false;
			}*/
			
		}
		window.opener.document.getElementById('txt_product'+rwid).value=prdct;
		window.opener.document.getElementById('txt_type'+rwid).value=typ;
		window.opener.document.getElementById('txt_mfgr'+rwid).value=cmp;
		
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
			<td colspan="2">: <input type="text" name="txtsearch" id="txtsearch"   onKeyUp="ajaxpagemcpms('Search_text',this.value);"   class="txtboxlargem1" >
			</td>
			<td width="1%"></td>
			<td width="1%"></td>
		</tr>
		
		<tr>
			<td width="1%"></td>
			<td colspan="4">
			<div id="disp"  style="overflow-y:scroll; height:400; width:650; background-color:#ffffff">
			<table width="100%" border="0" id="pdctid" style="font-size:13px;">
			<thead>
			<tr bgcolor="#CCCCFF">
				<th width="30%" class="tdth1">Product Name</th>
				<th align="center" width="10%" class="tdth1">Type</th>
				<th align="center" width="10%" class="tdth1">Mfg</th>
				<th align="center" width="10%" class="tdth1">Stock</th>
			</tr>
			</thead>
			
			<tbody>
	</tbody>
	</table>
	</div></td>
	
			
		</tr>
		</table>
		</fieldset>
     </td>
    </tr>
	</table>
	
</form>
</body>
</html>