<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../Refund/intend_godown_ajax.js");
	$conn=dbconnect();
	//$curnt_date=date('d/m/Y');
	//$dbcurdate=getdbdate($curnt_date);
	
	$row_id=$_GET['row_id'];
	$_SESSION['row_id'] = $row_id;
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<style>
	


.fixed_headers {
  width: 635px;
  table-layout: fixed;
  border-collapse: collapse;
  font-size:12px;
}

.fixed_headers th,
.fixed_headers td {
  padding: 1px;
  text-align: left;
}
.fixed_headers td:nth-child(1),
.fixed_headers th:nth-child(1) {
  min-width: 200px;
  max-width:200px;
}
.fixed_headers td:nth-child(2),
.fixed_headers th:nth-child(2) {
  min-width: 50px;
  max-width: 50px;
}
.fixed_headers td:nth-child(3),
.fixed_headers th:nth-child(3) {
  min-width: 50px;
  max-width: 50px;
}
.fixed_headers td:nth-child(4),
.fixed_headers th:nth-child(4) {
   min-width: 100px;
  max-width: 100px;
}
.fixed_headers td:nth-child(5),
.fixed_headers th:nth-child(5) {
  min-width: 100px;
  max-width: 100px;
}
.fixed_headers td:nth-child(6),
.fixed_headers th:nth-child(6) {
  min-width: 100px;
  max-width: 100px;
}

.fixed_headers thead th {
  background-color: #66CC99;
  color: #000000;
}
.fixed_headers thead  {
	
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

	function setvalues(row_id,product_index,product,ptype,batch_id,expirydate,sr,stock)
	{
		window.opener.document.getElementById('txt_product_code'+row_id).value=product_index;
		window.opener.document.getElementById('txt_product'+row_id).value=product;
		window.opener.document.getElementById('txt_type'+row_id).value=ptype;
		window.opener.document.getElementById('txt_batch'+row_id).value=batch_id;
		window.opener.document.getElementById('txt_expiry'+row_id).value=expirydate;
		window.opener.document.getElementById('txt_rate'+row_id).value=sr;
		window.opener.document.getElementById('txt_stock'+row_id).value=stock;
		window.opener.document.getElementById('txt_qty'+row_id).value=Math.round(stock);
		window.close();
	}
	</script>
</head>
<body style="overflow:hidden;float:none;position:fixed" >
<table width=""  border="1"  cellpadding="1">
  <tr>
    <td scope="col"><fieldset
	 class="fieldsetnew1" style="width:635px "><legend>Search By - <select name="cmb_category" id="cmb_category" onChange="load_details('PRODUCT_SEARCH');">
	 <option value="1">Product Name</option>
	 <option value="2">Chemical Name</option>
	  <option value="3">Type</option>
	   <option value="4">Mfgr</option>
	     <option value="5">Costly</option>
	 </select></legend>
      <table width=""  border="0" cellpadding="1">
        <tr>
          <td>Type in the keyword to find : </td>
        </tr>
		 <tr>
          <td><input name="search_string" id="search_string" type="text"  onkeyUP="load_details('PRODUCT_SEARCH');" size="40">
		  </td>
        </tr>
      </table>
    </fieldset>
	<fieldset  class="fieldsetnew1" style="width:635px "><legend>Search Result</legend>
      <table border="1" id ="product_store "  class="fixed_headers" >
	<thead>
		<tr  >
          <th>Product Name </th>
          <th>Type</th>
          <th>Batch</th>
          <th>Expiry </th>
          <th>Rate</th>
          <th>Stock</th>
        </tr>
	</thead>
	<tbody>
		<?php 
		 $QRY="SELECT   product_index, 
								case when product_index is not null then (select description from parameter.product_m where product_index = counter.refund_stock.product_index)end as product,
								case when product_index is not null then (select ptype from parameter.product_m where product_index = counter.refund_stock.product_index)end as ptype,
								 batch_id, expiry_date, sr, (qty_in -  qty_out) as stock
								FROM counter.refund_stock  where  
								(qty_in -  qty_out)  > 0 ";
					?>
		 <?php $sl=1;
		
		$ExecQRY=pg_query($conn,$QRY);
		while($row=pg_fetch_object($ExecQRY))
		{
				$product_index = $row -> product_index;
				$product = $row -> product;
				$ptype = $row -> ptype;
				$batch_id = trim($row -> batch_id);
				$expiry_date = getdisplayexpiry($row -> expiry_date);
				$sr = $row -> sr;
				$stock = $row -> stock;
				/*$qry2= pg_query($conn,"SELECT sum(quantity) as forward_qty from counter.refund_intend_d where product_index = $product_index and 
								batch_id = '$batch_id' and sr = '$sr'  ");
				if($for_row= pg_fetch_object($qry2))
				{
						$forward_qty  = $for_row -> forward_qty;
				}
				$stock = $stock - $forward_qty; */
				if($stock > 0)
			{
		?>
			
	 <tr align="center" <?php print("onClick=\" return setvalues($row_id,$product_index,'$product','$ptype','$batch_id','$expiry_date','$sr','$stock');\"");?> >
          <td align="left"><?php echo $product;?></td>
          <td ><?php echo $ptype;?></td>
          <td><?php echo $batch_id;?></td>
          <td ><?php echo $expiry_date;?></td>
          <td><?php echo $sr;?></td>
          <td><?php echo $stock;?></td>
	    </tr>
		<?php }
		}?>
	</tbody>
      </table>
    </fieldset></td>
  </tr>

</table>
<script>/*window.onload=load_details('PRODUCT_SEARCH');*/
	</script>
</body>
</html>
