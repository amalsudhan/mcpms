<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Counter/mcpmsajaxcountr.js");
	include("../System/headermaster.php");
	include("../Counter/mcpmscounter.js");
	include("../Counter/edit_color_change.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	
	//$roleid=$_SESSION['user_role']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['menuidnew'];
	$_SESSION['menuidnew']=$encripted_menuidies;
	 $flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid); 
	 //$flagfunc=1;
	//$flagfunc=0;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,2);//save 
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update 
	//$delfunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,4);//delete
	//$approvfunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,5);//approve
	
	$pdct_date=isset($_POST["pdct_date"]) && $_POST["pdct_date"] ? test_input($_POST["pdct_date"]) : $curnt_date;
    if($pdct_date) $pdct_datedb=getdbdate($pdct_date);
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if(isset($_POST['butn_product']))
{
	///////////////Value Posted//////////////////////////////////////////////////////////////////////////////////////////////////
	
	
	$description=isset($_POST['product_descrpn']) && trim($_POST['product_descrpn'] )?pg_escape_string(trim( $_POST['product_descrpn'])) :'';
	$ptype=isset($_POST['product_type']) && trim($_POST['product_type'] )?pg_escape_string(trim( $_POST['product_type'])) :'';
	//////////////Save Product/////////////////////////////////////////////////////////////////////////////////////////////////	
	
	if($_POST['butn_product']=="Add Product")
	{
		$chkrowexist=getAfield($conn,"description","parameter.newproducts","where  description='$description' and ptype='$ptype'");
		if($chkrowexist)
		{
			print("<script>alert('The Product is Existed');</script>");
		}
		else
		{
			$mesgmain=InsertQry($conn,"parameter.newproducts","description,ptype,userid,prdct_date","'$description','$ptype','$CurUsId','$pdct_datedb'");

			if($mesgmain==true)
			{
				print("<script>alert('The Product Added Sucessfully'); window.parent.location.href='new_product.php';</script>");
			}
			else
			{
				print("<script>alert('The Product Adding Failed');</script>");
			}
			
		}
	}
	if($_POST['butn_product']=="Update")
	{
		$prduct_index=isset($_POST['prduct_index']) && trim($_POST['prduct_index'] )?pg_escape_string(trim( $_POST['prduct_index'])) :'';
		$mes=UpdateQry($conn,"parameter.newproducts","description='$description',ptype='$ptype',prdct_date='$pdct_datedb'","where new_product_index=$prduct_index");
		if($mes==true)
		/*print("<script>alert('Updated Successfully');</script>");*/
		print("<script>alert('Updated Successfully'); window.parent.location.href='new_product.php';</script>");
		else
		print("<script>alert('Updation Failed!!');</script>");
	}
}
////////////////////for pagination////////////////////////////////////////////////////////////////////////////////////////
	$FromSelVal=isset($_REQUEST['hidFromSel']) && $_REQUEST['hidFromSel'] ? $_REQUEST['hidFromSel'] : 0; 
	$GgloSel=isset($_REQUEST['gloSel']) && $_REQUEST['gloSel'] ? $_REQUEST['gloSel'] : ""; 
	$FirstReg=isset($_REQUEST['txtEntVal']) && $_REQUEST['txtEntVal'] ? $_REQUEST['txtEntVal'] : 0;
	
	
	$ActType=isset($_REQUEST['radioacttype']) && $_REQUEST['radioacttype'] ? $_REQUEST['radioacttype'] : "";
	
	if(isset($_REQUEST['cmbmaxrowdisplay']))
	{
		$_SESSION['maxrowdisplay']=$_REQUEST['cmbmaxrowdisplay'];
	}
	else
	{
	  $_SESSION['maxrowdisplay']=10;
	}
	
	$Lmt=$_SESSION['maxrowdisplay'];
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
	<script type="text/javascript">
	
	function stringchknum(vlue,idv)
	{
		if (isNaN(vlue))
		{
			document.getElementById(idv).value="";
			alert("Only Numbers are Possible");
			return false;
		}
		else
		{
			return true;
		}
	}
	function fullvalid(btnid)
	{
		var btnvlue=document.getElementById(btnid).value;
		if(!document.getElementById("product_descrpn").value)
		{
			alert("Please Enter Product Description");
			document.getElementById("product_descrpn").focus();
			return false;
		}
		else
		if(!document.getElementById("product_type").value)
		{
			alert("Please Enter Product Type");
			document.getElementById("product_type").focus();
			return false;
		}
		else
		var  val = show_confirm(btnvlue);
		if(val==true)
		{
			return true;
		}
		else
		return false;
	
	}
	function show_confirm(button_name)
	{
		if(button_name == "Add Product")
			var r=confirm("Do you want to Add Product ..?");
		else if(button_name == "Update")
			var r=confirm("Do you want to Update ..?");
				
		if (r==true)
			return true;
		else
			return false;
	}
	function resetall()
	{
		document.getElementById("butn_product").value='Add Product';
	}
	
	function clearsearch()
	{
		window.parent.location.href='add_product.php';
	}
	function go_pdf(p_date,des,type)
	{
	//alert("hai");
	window.open ('newproduct_pdf.php?pro_date='+p_date+'&description='+des+'&p_type='+type);
	}
	function go_excel(p_date,des,type)
	{
	window.open ('newproduct_excel.php?pro_date='+p_date+'&description='+des+'&p_type='+type);
	}

	
	</script>
	 <script>
	$(function() {

		$( "#chemicl_name" ).autocomplete({
		source: 'search.php',
		minLength: 1
		});
		
		$( "#product_type" ).autocomplete({
		source: 'search1.php'
		});
		
		$( "#product_descrpn" ).autocomplete({
		source: 'search_descr.php'
		});
	});
	
	
	</script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	 
	

	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
</head>
<body>
	<form id="frm" name="frm" method="post" action="">
	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<?php
	if($flagfunc)
	{
	?>
	<input type="hidden" name="prduct_index" id="prduct_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="img_id" id="img_id" value="">
    <table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>PRODUCT DETAILS</b></td>
		</tr>
		<tr>
		<td colspan="4" class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Product Details</legend></td>
		 		 <td colspan="2"></td>
		  	</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%">&nbsp;</td>
			<td width="3%"></td>
			<td width="34%"></td>
			<td width="18%" align="center">&nbsp;</td>
			<td width="4%">&nbsp;</td>
			<td width="19%">&nbsp;</td>
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="18%" align="left"><label class="fontlabel">Description<span class="mandatory">*</span></label></td>
			<td width="3%">:</td>
			<td width="34%"><input type="text" name="product_descrpn" id="product_descrpn" value="" class="txtboxlarge1" maxlength="50" autofocus="autofocus"></td>
			<td width="18%" align="left">&nbsp;</td>
			<td width="4%">&nbsp;</td>
			<td width="19%">&nbsp;</td>
			
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td align="left"><label class="fontlabel">Product Type<span class="mandatory">*</span></label></td>
			<td>:</td>
			<td><input type="text" name="product_type" id="product_type" value="" class="txtbox" maxlength="20"></td>
			<td width="18%" align="left">&nbsp;</td>
			<td width="4%">&nbsp;</td>
			<td width="19%">&nbsp;</td>
		</tr>
		<tr>
			
			<td width="4%">&nbsp;</td>
			<td width="18%" align="left"><label class="fontlabel">Date</label></td>
			<td width="3%">&nbsp;</td>
			<td width="34%"><input type="text" name="pdct_date" id="pdct_date" value="<?php echo $pdct_date;?>" onBlur="checkDate(this);" class="txtbox"  maxlength="10"><img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
                        <script type="text/javascript">
				Calendar.setup({
				inputField : "pdct_date",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			</script></td>
			<td width="18%" align="left">&nbsp;</td>
			<td width="4%">&nbsp;</td>
			<td width="19%">&nbsp;</td>
			
		</tr>
		
		</table>
    </fieldset></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="17%"></td>
			<td width="31%" align="right"><input type="submit" name="butn_product" id="butn_product" value="Add Product" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> ></td>
			<td width="47%" align="left" ><input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="1%" colspan="2">&nbsp;</td>
		</tr>
		<tr>
			<td width="4%">&nbsp;</td>
			<td width="17%"></td>
			<td width="31%"></td>
			<td width="47%"></td>
			<td width="1%" ></td>
			
		</tr>
</table>
	<div id="printDiv" align="right" > 
	<img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" style="cursor:pointer "
onClick="go_pdf('<?php echo $pdct_date ?>','<?php echo $description ?>','<?php echo $ptype ?>');">&nbsp;
	<img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"  style="cursor:pointer " onClick="go_excel('<?php echo $pdct_date ?>','<?php echo $description ?>','<?php echo $ptype ?>');">&nbsp;&nbsp;

	<?php //print("<img src='../images/pdf.png' height='30' width='30' onClick=goaction('$searchbys','$searchtypes','$searchvalues');>");?>						 
	<?php //print("<img src='../images/excel_icon1.png' height='30' width='30' onClick=goactionex('$searchbys','$searchtypes','$searchvalues');>");?>
	</div>
	<table width="983" align="center">
	<tr>
	<td width="90%" colspan="13">
	<table id="prodct_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th align="left">Product Description</th>
		<th align="left">Type</th>
		<th align="left">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th align="left">Product Description</th>
		<th align="left">Type</th>
		<th align="left">Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#prodct_grid').DataTable({
					 "order": [ 2, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 2 }],
					"sAjaxSource": "prodct_grid.php"
				});
				
		  		$('#prodct_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#prodct_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script> 
</td>
</tr>
</table>
	</form>
	<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
</body>
</html>
