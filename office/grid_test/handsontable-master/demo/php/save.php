<?php
/**
 * This is an example code that shows how you can save Handsontable data on server using PHP with PDO (SQLite).
 * This code is not intended to be maximally efficient nor safe. It is for demonstrational purposes only.
 * Changes and more examples in different languages are welcome.
 *
 * Copyright 2012, Marcin Warpechowski
 * Licensed under the MIT license.
 * http://github.com/handsontable/handsontable/
 */
								
//include("../../../../../office/Functions/commonfns.php");
function dbconnect()
{
	$conn=pg_connect("dbname=mcpms user=mcpms password=mcpms@12_3 host=localhost");//localhost210.212.24.5
	//$conn=0;
	//$connection=pg_connect("dbname=agriboard user=agri password=agri host=localhost");//keltron.org
	if(!$conn) 
	{
		print("Connection Failed");
		return 0;
	}
	
	else return($conn);
}

 $conn=dbconnect();
 //$out=$_POST['data'];
 /*$colMap = array(
    0 => 'Product',
    1 => 'Type',
    2 => 'Mfgr',
	3 => 'Batch',
	4 => 'Expiry',
	5 => 'Pack',
	6 => 'Quantity',
	7 => 'Free',
	8 => 'Replace',
	9 => 'Total',
	10 => 'MRP',
	11 => 'Supplier Rate',
	12 => 'Ex',
	13 => 'Service Tax',
	14 => 'Tax Amount',
	15 => 'Discount',
	16 => 'CRate'
	
  );
 */
if (isset($_POST['data']) && $_POST['data'])
  {
		 $rcount=count($_POST['data']);
		 $aRow=$_POST['data'];
		for ($r = 0, $rlen = $rcount; $r < $rlen-1; $r++) {

      // $newVal =$_POST['data'];
		  //$newVal = $_POST['data'][$r][$c];
		//array_push($_POST['data'],1);
		//$out[0]=$r;
		//$out[1]=$c;
		
		$product_index=$aRow[$r][0];
		$product_id=$aRow[$r][1];//mfgr//productid
		$mfr=$aRow[$r][2];//mfgr//productid
		$batch_id=$aRow[$r][3];//Batch
		//$expiry_date=$aRow[$r][4];//Expiry
		$expiry_date='2016-01-01';
		$pack=$aRow[$r][5];//pack
		$qty=$aRow[$r][6];//qty
		$free=$aRow[$r][7];//qty
		$replaced=$aRow[$r][8];//qty
		$mrp=$aRow[$r][9];//mrp
		$cr=$aRow[$r][10];//mrp
		$sr=$aRow[$r][11];//mrp
		$amount=$aRow[$r][12];//mrp
		$er=$aRow[$r][13];//mrp
		$st=$aRow[$r][14];//mrp
		$discount=$aRow[$r][15];//mrp
		$supplier_rate=$aRow[$r][16];//mrp
		$order_index=27046;
		$orderno='12';
		$cost_value='1111';
		$listorder='1';
		$invoice_index=26998;
		$invoiceno='345';
		/*$fields2=" invoice_index, invoiceno, product_index, product_id, 
		batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr, 
		amount, er, st, discount, supplier_rate, order_index, orderno, 
		cost_value, listorder";*/
		
		$q="insert into godown.purchase_invoice_d (invoice_index, invoiceno, product_index, product_id,batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr,amount, er, st, discount, supplier_rate, order_index, orderno,cost_value, listorder) values($invoice_index, '$invoiceno', $product_index, '$product_id','$batch_id', '$expiry_date' , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr','$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno','$cost_value', '$listorder')";
		$Exc=pg_query($conn,$q);
		
		/*//$msg_dep=InsertQry($conn,"godown.purchase_invoice_d",$fields2,$values2);*/
		if($Exc)//$Exc
		{
		$out[0]='ok';
		}
		else $out[0]='not ok';
		/*if($product_index)
		$out[0].=",$product_index";
		else $out[0]=$product_index;
		if($typ_id)
		$out[1].=",$typ_id";
		else $out[1]=$typ_id;
		//start productid*/
 	//}/* 
 }
}
 /*
     * Script:    DataTables server-side script for PHP and PostgreSQL
     * Copyright: 2010 - Allan Jardine
     * License:   GPL v2 or BSD (3-point)
     */
     
    /* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
     * Easy set variables
     */
     
    /* Array of database columns which should be read and sent back to DataTables. Use a space where
     * you want to insert a non-database field (for example a counter or static image)
     */
/*try {
  //open the database
 
 
  $colMap = array(
    0 => 'Product',
    1 => 'Type',
    2 => 'Mfgr',
	3 => 'Batch',
	4 => 'Expiry',
	5 => 'Pack',
	6 => 'Quantity',
	7 => 'Free',
	8 => 'Replace',
	9 => 'Total',
	10 => 'MRP',
	11 => 'Supplier Rate',
	12 => 'Ex',
	13 => 'Service Tax',
	14 => 'Tax Amount',
	15 => 'Discount',
	16 => 'CRate'
	
  );

  if (isset($_POST['changes']) && $_POST['changes']) {
    foreach ($_POST['changes'] as $change) {
      $rowId  = $change[0] + 1;
      $colId  = $change[1];
      $newVal = $change[3];

      if (!isset($colMap[$colId])) {
        echo "\n spadam";
        continue;
      }
		$fields2=" invoice_index, invoiceno, product_index, product_id, 
		batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr, 
		amount, er, st, discount, supplier_rate, order_index, orderno, 
		cost_value, listorder";
		
		$values2=" $invoice_index, '$invoiceno', $product_index, '$product_id', 
		'$batch_id', $expiry_date , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr', 
		'$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno', 
		'$cost_value', '$listorder'";

     
       $msg_dep=InsertQry($conn,"godown.purchase_invoice_d",$fields2,$values2);



     
    }
  } elseif (isset($_POST['data']) && $_POST['data']) {
   // $select = $db->prepare('DELETE FROM cars');
  //  $select->execute();

    for ($r = 0, $rlen = count($_POST['data']); $r < $rlen; $r++) {
      $rowId = $r + 1;
      for ($c = 0, $clen = count($_POST['data'][$r]); $c < $clen; $c++) {
        if (!isset($colMap[$c])) {
         // continue;
		//   $newVal = $_POST['data'][$r][$c];
			 $product_index=$_POST['data'][$r][0];//
			$out=$_POST['data'][$r][0];
			$product_id=$_POST['data'][$r][1];//
			$batch_id=$_POST['data'][$r][2];//
			$expiry_date=$_POST['data'][$r][3];//
			$pack=$_POST['data'][$r][4];//
			$qty=$_POST['data'][$r][5];//
			$free=$_POST['data'][$r][6];//
			$replaced=$_POST['data'][$r][7];//
			$mrp=$_POST['data'][$r][8];//
			$cr=$_POST['data'][$r][9];//
			$sr=$_POST['data'][$r][10];//
			$amount=$_POST['data'][$r][11];//
			$er=$_POST['data'][$r][12];//
			$st=$_POST['data'][$r][13];//
			$discount=$_POST['data'][$r][14];//
			$supplier_rate=$_POST['data'][$r][15];//
			$order_index=$_POST['data'][$r][16];//
			$orderno=$_POST['data'][$r][17];//
			$cost_value=1;//
			$listorder=2;//
			
			$invoice_index=1;
			$invoiceno='dddd';
		 $fields2=" invoice_index, invoiceno, product_index, product_id, 
		batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr, 
		amount, er, st, discount, supplier_rate, order_index, orderno, 
		cost_value, listorder";
		
		$values2=" $invoice_index, '$invoiceno', $product_index, '$product_id', 
		'$batch_id', $expiry_date , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr', 
		'$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno', 
		'$cost_value', '$listorder'";
		
		if($values2)
		{
		 $msg_dep=InsertQry($conn,"godown.purchase_invoice_d",$fields2,$values2);
		}
		// $Qry="";
		 
		// $msg_dep=InsertQry($conn,"godown.purchase_invoice_d",$fields2,$values2);
		  
        }

       
      }
    }
  }

//  $out = array('result' => 'ok' );
//$out= array('$conn',$o);
$out = array('result' => 'ok',$rowId[0] );

  

  pg_close($conn);
}
catch (PDOException $e) {
  print 'Exception : ' . $e->getMessage();
}*/
//if($_POST['data'])
//echo json_encode($_POST['data']);
//$out[0]=$q;
echo json_encode($out);
?>
