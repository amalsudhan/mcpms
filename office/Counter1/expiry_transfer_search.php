<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	//include("../js/snccjsfns.js");
	include("../Counter/expiry_transfer_ajax.js");
	include("../Counter/mcpmsajaxcountr.js");
	include("../Counter/mcpmscounter.js");
	include("../Counter/expiry_all_ajax.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$dbcurdate=getdbdate($curnt_date);
	//$counter_index=$_REQUEST['counter_index'];
	$db_cur=getdbdate($curnt_date);
	$row_id=$_REQUEST['row_id'];
	$order_qty=$_GET['order_qty'];
	$prod_index=$_GET['prod_index'];
	$counter_index=$_GET['counter'];
	$sel_type=$_GET['type'];
	$prev_prod=$_REQUEST['dispvl'];
	$prev_btch=$_REQUEST['batchd'];
	$_SESSION['row_id'] = $row_id;
	//echo 'start= '.time();
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<style>
	
	 .odd{background-color: white;} 
	  .even{background-color: #66CCFF;} 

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
	function setvalues(row_id,product_index,product,ptype,batch_id,expiry,sr,cstock,mrp,cmp,index)
	{
		window.opener.document.getElementById('txt_product_code'+row_id).value=product_index;
		window.opener.document.getElementById('txt_index'+row_id).value=index;
		window.opener.document.getElementById('txt_product'+row_id).value=product;
		window.opener.document.getElementById('txt_type'+row_id).value=ptype;
		window.opener.document.getElementById('txt_mfgr'+row_id).value=cmp;
		window.opener.document.getElementById('txt_batch'+row_id).value=batch_id;
		window.opener.document.getElementById('txt_expiry'+row_id).value=expiry;
		window.opener.document.getElementById('txt_stock'+row_id).value=cstock;
		window.opener.document.getElementById('txt_sr'+row_id).value=sr;
		//window.opener.document.getElementById("order_qty_box").innerHTML="Available quantity:"+qty;
		window.close();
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
		var seltype=document.getElementById('seltype').value; 
		id=document.getElementById('searchby').value;
		$(function() {
	
			$( "#search_string").autocomplete({
			//source: 'searchpdt_man_f2.php',
			source: 'searchpdt_man_expiry_transfer.php?search_id='+id+'&seltype='+seltype,
			minLength: 1
			});
			
			//alert(document.getElementById('search_string').value);
		});
		
		}
		/*function myFunction()
		 {
		document.getElementById("search_string").select();
		return(true);
		}*/
		
		/*function prdtautocomplete(str)
		{ 
		var id=1;
		id=document.getElementById('searchby').value;
		$(document).ready(function(){
 		 $("#search_string").autocomplete({
        source: 'searchpdt_man_f2.php?search_id='+id, // The source of the AJAX results
        minLength: 1, // The minimum amount of characters that must be typed before the autocomplete is triggered
        focus: function( event, ui ) { // What happens when an autocomplete result is focused on
            $("#search_string").val( ui.item.value );
            return false;
      },
      select: function ( event, ui ) { // What happens when an autocomplete result is selected
          $("#search_string").val( ui.item.value );
          $('#txt_code').val( ui.item.id );
		  
		  }
		  });
		});
		
	 }*/
	 
	</script>
</head>
<body style="overflow:hidden;float:none;position:fixed" >
<table width="100%"  border="1"  cellpadding="1">
  <tr>
    <td scope="col"><fieldset
	 class="fieldsetnew1"><legend>Search By - 
          <select name="cmb_category" id="cmb_category" onChange="load_details('PRODUCT_SEARCH');">
            <option value="1">Product Name</option>
            <option value="2">Chemical Name</option>
            <option value="3">Type</option>
            <option value="4">Mfgr</option>
            <!--  <option value="5">Costly</option>-->
          </select>
    </legend>
      <table width="100%"  border="0" cellpadding="1">
        <tr>
          <td>Type in the keyword to find Prouct name: </td><td><input type="hidden" name="searchby" id="searchby" value="1"></td>
       <td><input type="hidden" name="seltype" id="seltype" value="<?php echo $sel_type ?>">
	   <input type="hidden" name="counter" id="counter" value="<?php echo $counter_index ?>"></td>
	    </tr>
		 <tr>
        <td><input name="search_string" id="search_string" type="text" autofocus="autofocus"  checked="checked"  onkeyup="load_details('PRODUCT_SEARCH',this.value,seltype);"  size="40">
		 <input name="search_all" id="search_all" type="button"  value="search All" onClick="load_all_pdt('LOAD_ALLPRODUCTS');">
		  </td>
		 <!--   <td><input name="search_string" id="search_string" type="text" autofocus="autofocus" onKeyPress="return prdtautocomplete(this.value);" size="40">
		  </td>-->
        </tr>
      </table>
    </fieldset>
	<fieldset  class="fieldsetnew1" ><legend>Search Result</legend><div id="disp" style="overflow-y:scroll; height:200; width:820; background-color:#ffffff">
      <table border="1" id ="product_store"style="font-size:14px; border-collapse:collapse " >
	<thead>
		<!--<tr  bgcolor="#66CC99" class="fixed_headers">-->
		<tr bgcolor="#99CCFF" class="fixed_headers">
          <th>Product Name </th>
          <th>Type</th>
          <th>Batch</th>
          <th>Expiry</th>
          <th>Rate</th>
          <th>Quantity</th>
          <th>Price</th>
		   <th>Mfgr</th>
        </tr>
	</thead>
	<tbody>
		<!--<?php 
		echo $QRY="SELECT stock_godown_m_index , product_index , batch_id ,sel_price , expiry_date ,mrp,
					case when stock_godown_m_index is not null then 
					(SELECT counter_quantity from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = '$counter_index') end as prod_qty,
					case when product_index is not null then 
					(SELECT description from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as product,
					case when product_index is not null then 
					(SELECT ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index ) end as ptype,
					case when product_index is not null then 
					(SELECT chemical_name from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as chemical_name,
					case when product_index is not null then 
					(SELECT costly from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as costly,
					case when product_index is not null then 
					(SELECT comp_id from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as comp_id,
					case when product_index is not null then 
					(SELECT narcotic from parameter.product_m where product_index = godown.stock_godown_m.product_index) end as narcotic
					from godown.stock_godown_m 
					where stock_godown_m_index in 
					(SELECT stock_godown_m_index  from  godown.stock_godown_d where counter_index='$counter_index')";
					?>
		 <?php $sl=1;
		
		$ExecQRY=pg_query($conn,$QRY);
		while($row=pg_fetch_object($ExecQRY))
		{
				if($sl % 2 == 0)
				$color="";
				else
				$color="#";
				$stock_godown_m_index = $row -> stock_godown_m_index;
				$product_index = $row -> product_index;
				$batch_id = $row -> batch_id;
				$sel_price = $row -> sel_price;
				$expiry_date = getdisplaydate($row -> expiry_date);
				$mrp = $row -> mrp;
				$prod_qty = $row -> prod_qty;
				$product = $row -> product;
				$ptype = $row -> ptype;
				$chemical_name = $row -> chemical_name;
				$costly = $row -> costly;
				$narcotic = $row -> narcotic;
				$mfgr = $row -> comp_id;
		?>
			
	 <tr align="center" <?php print("onClick=\" return setvalues($row_id,$product_index,'$product','$ptype','$mfgr','$batch_id','$expiry_date','$mrp','$sel_price');\"");?> >
          <td align="left"><?php echo $product;?></td>
          <td ><?php echo $ptype;?></td>
          <td><?php echo $mfgr;?></td>
          <td ><?php echo $chemical_name;?></td>
          <td><?php echo $costly;?></td>
          <td><?php echo $narcotic;?></td>
          <td><?php echo $batch_id;?></td>
          <td><?php echo $expiry_date;?></td>
          <td><?php echo $sel_price;?></td>
          <td><?php echo $mrp;?></td>
          <td><?php echo $prod_qty;?></td>
	    </tr>
		<?php }?>-->
	</tbody>
      </table></div>
    </fieldset></td>
  </tr>

</table>
<!--<div id="disp" style="overflow-y:scroll; height:400; width:700; background-color:#ffffff">-->
<script>/*window.onload=load_details('PRODUCT_SEARCH');*/
</script>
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