<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Godown/product_order_ajax.js");
	include("../Godown/newpurchase_order_ajax.js");
	include("../Godown/all_order_ajax.js");
	//include("../System/headermaster.php");
	//include("../Counter/mcpmscounter.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$searchbys=isset($_POST['search_fiel']) && trim($_POST['search_fiel'] )? $_POST['search_fiel'] :'1';
	$db_cur=getdbdate($curnt_date);
	//$row_id=$_REQUEST['row_id'];
	$sup_id=$_GET['supplier_id'];
	$row_id=$_GET['row_id'];
	$_SESSION['row_id'] = $row_id;
	//$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
	
?>

<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Govt.Medical College Hospital</title>
		<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<style>
	
	 .odd{background-color: white;} 
	  .even{background-color: #d9f0ff;} 

.fixed_headers {
  width: 600px;
  table-layout: fixed;
  border-collapse: collapse;
  font-size:12px;
}
.fixed_headers th {
  text-decoration: underline;
}
.fixed_headers th,
.fixed_headers td {
  padding: 0px;
  text-align: left;
}
.fixed_headers td:nth-child(1),
.fixed_headers th:nth-child(1) {
  min-width: 150px;
  max-width:150px;
}
.fixed_headers td:nth-child(2),
.fixed_headers th:nth-child(2) {
  min-width: 30px;
  max-width:30px;
}
.fixed_headers td:nth-child(3),
.fixed_headers th:nth-child(3) {
 min-width: 60px;
  max-width:60px;
}
.fixed_headers td:nth-child(4),
.fixed_headers th:nth-child(4) {
  min-width: 100px;
  max-width:100px;
}
.fixed_headers td:nth-child(5),
.fixed_headers th:nth-child(5) {
  min-width: 50px;
  max-width:50px;
}
.fixed_headers td:nth-child(6),
.fixed_headers th:nth-child(6) {
   min-width: 60px;
  max-width:60px;
}
.fixed_headers td:nth-child(7),
.fixed_headers th:nth-child(7) {
  min-width: 80px;
  max-width:80px;
}
.fixed_headers td:nth-child(8),
.fixed_headers th:nth-child(8) {
    min-width: 60px;
  max-width:60px;
}
.fixed_headers td:nth-child(9),
.fixed_headers th:nth-child(9) {
  min-width: 50px;
  max-width:50px;
}
.fixed_headers td:nth-child(10),
.fixed_headers th:nth-child(10) {
  min-width: 50px;
  max-width:50px;
}
.fixed_headers td:nth-child(11),
.fixed_headers th:nth-child(11) {
   min-width: 50px;
  max-width:50px;
}
.fixed_headers thead {
  background-color: #333;
  color: #FDFDFD;
}
.fixed_headers thead tr {
  display: block;
  position: relative;
}
.fixed_headers tbody {
  display: block;
  overflow: auto;
  width: 100%;
  height: 200px;
}
.fixed_headers tbody tr:nth-child(even) {
  background-color: #DDD;
}
.old_ie_wrapper {
  height: 300px;
  width: 750px;
  overflow-x: hidden;
  overflow-y: auto;
}
.old_ie_wrapper tbody {
  height: auto;
}

	.fixed_headers1 {  width: 600px;
  table-layout: fixed;
  border-collapse: collapse;
  font-size:12px;
}
    </style>
	<script src="../js/jquery2.js"></script>
			<script src="../js/jquery3_counter.js"></script>
	<script>
	
	function set_nil_product(id)
	{
			//alert(id);
			window.opener.document.getElementById('txt_product_code'+id).value='0';
			window.close();
	}
	function setvalues(row_id,prod_index,product,type,box,stock,monthly,average,invoicenum,inv_date,lastpQty,cstock,mfgr,other)
	{
		//alert(other);
		window.opener.document.getElementById('txt_prod_code'+row_id).value=prod_index;
		window.opener.document.getElementById('product_sel'+row_id).value=product;
		window.opener.document.getElementById('txt_type'+row_id).value=type;
		window.opener.document.getElementById('txt_bx_qty'+row_id).value=box;
		window.opener.document.getElementById('txt_stck'+row_id).value=stock;
		window.opener.document.getElementById('txt_mnt'+row_id).value=monthly;
		window.opener.document.getElementById('txt_avg_sal'+row_id).value=average;
		window.opener.document.getElementById('txt_inv_no'+row_id).value=invoicenum;
		window.opener.document.getElementById('txt_dat'+row_id).value=inv_date;
		window.opener.document.getElementById('txt_lp_qty'+row_id).value=lastpQty;
		window.opener.document.getElementById('txt_cstk'+row_id).value=cstock;
		window.opener.document.getElementById('txt_air'+row_id).value=other;
		//window.opener.document.getElementById('txt_product'+row_id).disabled=true;
		//total_amt(row_id);
		window.opener.document.getElementById('pdtindex').value+=','+prod_index;
		
		window.opener.document.getElementById('txt_bx'+row_id).focus();
		
		window.close();// document.getElementById('txt_bx'+id).focus();
		//pdtcheck(prod_index);
	}
	
	function total_amt(id)
	{
	var qty=parseFloat(window.opener.document.getElementById('txt_qty'+id).value.trim());
	var rate=parseFloat(window.opener.document.getElementById('txt_rate'+id).value.trim());
	if(!qty)
	qty=0;
	if(!rate)
	rate=0;
	amt=qty*rate;
	window.opener.document.getElementById('txt_amount'+id).value=amt;
	grand_total();
	}
	function grand_total()
	{
			var times=window.opener.document.getElementById("product_num").value;
			split_value=new Array();
			split_value=times.split('~')
			split_value[0]=1;
			var tot=0;
			for(i=0; i<split_value.length;i++)
			{
					ind_qty=parseFloat(window.opener.document.getElementById('txt_amount'+split_value[i]).value.trim());
					tot=tot+ind_qty;
					
			}
			window.opener.document.getElementById('txt_net_amt').value=tot;
	}
	function prdtautocomplete(str)
		{ 
		var id=1;
		id=document.getElementById('searchby').value;
		sup_id=document.getElementById('sup_id').value; 
		$(function() {
	
			$( "#search_string").autocomplete({
			//source: 'searchpdt_man_f2.php',
			source: 'searchpdt_man_f2.php?search_id='+id+'&sup_id='+sup_id,
			//source: 'searchpdt_man_f2.php?sup_id='+sup_id,
			minLength: 1
			});
			//alert(document.getElementById('search_string').value);
		});
		
		}
	 
	</script>
</head>
<!--<body style="overflow:hidden;float:none;position:fixed"  onLoad="load_all_pdt('LOAD_ALLPRODUCTS')" >-->
<body style="overflow:hidden;float:none;position:fixed" >
<!--<div id="disp" style="overflow-y:scroll; height:400; width:700; background-color:#ffffff">-->
<script>/*window.onload=load_details('PRODUCT_SEARCH');*/
</script>
<table width="61%"  border="1"  cellpadding="1">
  <tr>
    <td scope="col"><fieldset
	 class="fieldsetnew1">
      <legend>Search By -
      <select name="cmb_category" id="cmb_category" onChange="load_details('PRODUCT_SEARCH');">
        <option value="1">Product Name</option>
        <option value="2">Chemical Name</option>
        <option value="3">Type</option>
        <!--  <option value="5">Costly</option>-->
      </select>
      </legend>
      <table width="100%"  border="0" cellpadding="1">
        <tr>
          <td>Type in the keyword to find Prouct name: </td> 
	
  
          <td><input type="hidden" name="searchby" id="searchby" value="1"></td>
          <input type="hidden" name="sup_id" id="sup_id" value="<?php echo $sup_id ?>">
		  <input type="hidden" name="prev_pro" id="prev_pro" value="<?php echo $prev_prod ?>">
      </table>
    </fieldset></td>
  </tr>
  <tr>
    <td ><input name="search_string" id="search_string" type="text" onkeyup="load_details('PRODUCT_SEARCH',this.value);" autofocus="autofocus"   onSelect="load_details('PRODUCT_SEARCH',this.value);" size="40">      
      <input name="search_all" id="search_all" type="button"  value="search All" onClick="load_all_pdt('LOAD_ALLPRODUCTS')">
    </td><!--   <td><input name="search_string" id="search_string" type="text" autofocus="autofocus" onKeyPress="return prdtautocomplete(this.value);" size="40">
		  </td>-->
	
  </tr>
</table>
<fieldset  class="fieldsetnew1" >
<legend>Search Result</legend>
<div id="disp" style="overflow-y:scroll; height:200; width:810; background-color:#ffffff">
  <table border="1" id ="product_store"style="font-size:14px; border-collapse:collapse " >
    <thead>
      <!--<tr  bgcolor="#66CC99" class="fixed_headers">-->
      <tr bgcolor="#CDFFFF"class="fixed_headers">
        <th width="29%" class="tdth1">Product Name</th>
        <th align="center" width="8%" class="tdth1">Type</th>
		 <th align="center" width="8%" class="tdth1">Mfgr</th>
        <th align="center" width="5%" class="tdth1">Box Q</th>
        <th align="center" width="7%" class="tdth1">Stock</th>
        <th align="center" width="11%" class="tdth1">Monthly Requiement</th>
        <th align="center" width="8%" class="tdth1">Average sale</th>
        <th align="center" width="9%" class="tdth1">Invoice No.</th>
        <th align="center" width="9%" class="tdth1">Invoice Dt.</th>
        <th align="center" width="7%" class="tdth1">Lastp Qty.</th>
        <th align="center" width="7%" class="tdth1">Counter Stock.</th>
      </tr>
    </thead>
    <tbody >
	
	</tbody>
  </table>
</div>
</fieldset>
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

	<img align="" src="../images/Preloader_8.gif" width="10%" height="10%" style="position: absolute;
	top: 300px;
	left: 340px;
	z-index: 100; ">

</p>
</div>
</body>
</html>
<?php
 	//echo 'end= '.time();
	?>
