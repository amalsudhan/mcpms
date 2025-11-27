<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	//include("../js/snccjsfns.js");
	//include("../Counter/counter_sales_ajax.js");
	include("../Godown/product_order_ajax.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$dbcurdate=getdbdate($curnt_date);
	$db_cur=getdbdate($curnt_date);
	$counter_index=$_REQUEST['counter_index'];
	$row_id=$_GET['row_id'];
	$_SESSION['row_id'] = $row_id;
	print "s===".$hot=$_GET['hot'];
	$_SESSION['hot'] = $hot;
	//echo 'start= '.time();
	$sup_id=$_REQUEST['supplier_id'];
	$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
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
	<script>
	function set_nil_product(id)
	{
			//alert(id);
			window.opener.document.getElementById('txt_product_code'+id).value='0';
			window.close();
	}
	function setvalues(hot,row_id,product_index,product,ptype,mfgr,batch_id,expiry_date,mrp,sel_price,prod_qty)
	{
		alert("ghghg"+hot);
		//var productDesInd=product_index+"*"+product;
	   //hot.setDataAtCell(row_id, 0, productDesInd);
		/*window.opener.document.getElementById('txt_product_code'+row_id).value=product_index;
		window.opener.document.getElementById('txt_product'+row_id).value=product;
		window.opener.document.getElementById('txt_type'+row_id).value=ptype;
		window.opener.document.getElementById('txt_mfg'+row_id).value=mfgr;
		window.opener.document.getElementById('txt_batch'+row_id).value=batch_id;
		window.opener.document.getElementById('txt_expiry'+row_id).value=expiry_date;
		window.opener.document.getElementById('txt_mrp'+row_id).value=mrp;
		window.opener.document.getElementById('txt_rate'+row_id).value=sel_price;
		window.opener.document.getElementById('txt_avail'+row_id).value=prod_qty;
		window.opener.document.getElementById('txt_qty'+row_id).focus();
		//window.opener.document.getElementById('txt_product'+row_id).disabled=true;
		total_amt(row_id);*/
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
	</script>
</head>
<body style="overflow:hidden;float:none;position:fixed" >
<table width="100%"  border="1"  cellpadding="1">
  <tr>
    <td scope="col"><fieldset
	 class="fieldsetnew1"><legend>Search By - <select name="cmb_category" id="cmb_category" onChange="load_details('PRODUCT_SEARCH');">
	 <option value="1">Product Name</option>
	 <option value="2">Chemical Name</option>
	  <option value="3">Type</option>
	   <option value="4">Mfgr</option>
	     <option value="5">Costly</option>
	 </select></legend>
      <table width="100%"  border="0" cellpadding="1">
        <tr>
          <td>Type in the keyword to find : </td>
        </tr>
		 <tr>
          <td><input name="supp_id" id="supp_id" type="hidden" value="<?php echo $sup_index ?>" >
		  <input name="search_string" id="search_string" type="text" autofocus="autofocus" onkeyUP="load_details('PRODUCT_SEARCH',this.value);" size="40">
		  </td>
        </tr>
      </table>
    </fieldset>
	<fieldset  class="fieldsetnew1" ><legend>Search Result</legend><div id="disp" style="overflow-y:scroll; height:200; width:810; background-color:#ffffff">
      <table border="1" id ="product_store"style="font-size:14px; border-collapse:collapse " >
	<thead>
		<!--<tr  bgcolor="#66CC99" class="fixed_headers">-->
		<tr bgcolor="#99CCFF" class="fixed_headers">
          <th>Product Name </th>
          <th>Type</th>
          <th>Box Qty.</th>
          <th>Stock</th>
          <th>Monthly req</th>
          <th>Avg sale</th>
          <th>Invoice num</th>
          <th>Inv.Date</th>
          <th>Lastp Qty</th>
          <th>Cstock</th>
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
			
	 <tr align="center" <?php print("onClick=\" return setvalues($hot,$row_id,$product_index,'$product','$ptype','$mfgr','$batch_id','$expiry_date','$mrp','$sel_price');\"");?> >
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