<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId(); 
	///////////////////////////////////////////////////////for privilage/////////////////////////
	$roleid=$_SESSION['user_role']; 
	$sup_id=isset($_POST['supplier']) && trim($_POST['supplier'] )? $_POST['supplier'] :'0';
	$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
	//$sup_id=getAfield($conn,"sup_id","parameter.supplier_m","where sup_index=$sup_index");
	//echo $sup_index;
	//echo $today = date("Y-m-d H:i:s");
	
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	

	<script>
	function supautocomplete()
	{
	$(function() {
		//alert('IN..........')
		$( "#supplier" ).autocomplete({
		source: '../Godown/searchsupl_man.php',
		minLength: 1
		});
		
	});
	}
function pdtautocomplete()
{ 
	
	var supp_id=document.frm.supplier.value; 
	if(supp_id)
	{
		  $(document).ready(function(){
		  $("#product_sel").autocomplete({
			   source: '../Godown/searchsupl_man1.php?supplier_id='+supp_id, // The source of the AJAX results
				minLength: 1, // The minimum amount of characters that must be typed before the autocomplete is triggered
				focus: function( event, ui ) { // What happens when an autocomplete result is focused on
					$("#product_sel").val( ui.item.value );
					return false;
			  },
			  select: function ( event, ui ) { // What happens when an autocomplete result is selected
				  $("#product_sel").val( ui.item.value );
				  $('#txt_prod_code').val( ui.item.id );
			  }
		  });
		});
	}
	else
	{
	alert("Please Choose Supplier Id!"); 
	return false;
	}
	if(document.getElementById("product_sel"+val).value=="")
	clear_row(val);
}

	</script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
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
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='purchase_order.php';
		}
		function GoPage()
		{
		var index=document.getElementById("txt_prod_code").value;
		var sup_id=document.getElementById("supplier").value;
		var pdt_name=document.getElementById("product_sel").value;
		window.open("issue_reg_report.php?index="+index+"&sup_id="+sup_id+"&pdt_name="+pdt_name);
		}
		
		
	</script>
	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	</style>
</head>
<body>
	<form id="frm" name="frm" method="post" action="">
	<div id="loading" align="center" style=" 
		   width: 100%;
		   height: 100%;
		   top: 0px;
		   left: 0px;
		   position: fixed;
		   display: none;
		   opacity: 0.7;
		   background-color: #fff;
		   z-index: 100;
		   text-align: center;" > 
	  <p align="center" style="font-size: large; top:50px; left:30px;">
	
		<img align="" src="../images/processing.gif" width="5%" height="5%" style="position: absolute;
  top: 350px;
  left: 520px;
  z-index: 100; ">
		
	  </p>
</div>
	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<input type="hidden" name="order_index" id="order_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	
	<table width="50%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>ISSUE REGISTER</b></td>
		</tr>
		<td height="16"><tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="50%">
			
			
		<tr>
			<td width="23%" colspan="3" align="center" ><label class="fontlabel">Supplier Id<span class="mandatory">*</span></label></td>
			<td width="16%" colspan="3" align="center"><input type="text" name="supplier" id="supplier" autofocus="autofocus" class="txtbox" maxlength="20" onKeyPress="supautocomplete();" onBlur="return ajaxpagemcpms('Load_product');">
            </td>
		</tr>
			
		<tr>
			<td width="23%" colspan="3" align="center" ><label class="fontlabel">Product Name<span class="mandatory">*</span></label></td>
			<td width="16%"  colspan="3" align="center"><input type="text" name="product_sel" id="product_sel"  class="txtbox" maxlength="20" onKeyPress="pdtautocomplete();" >
           <td width="16%" align="center"><input type="hidden" name="txt_prod_code" id="txt_prod_code">
		    </td>
		</tr>
		</tr>
	    </table>
		
		<tr>
			<td align="center">
			  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Show"  onClick="return GoPage();">
			   <input type="submit" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="1%">&nbsp;</td>
			<td width="1%"></td>
			
		</tr>
	  </table>
		

	</td>
	</tr>
	</table>
	
	</form>
`	
</body>
</html>
