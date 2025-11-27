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
								
include("../Functions/commonfns.php");
/*function dbconnect()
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
}*/

 $conn=dbconnect();
 //$cur_userid=getCurUserId();
 $invoiceno =$_REQUEST['invoiceno'];
 $order_index =$_REQUEST['order_index'];
 $cmb_tax =$_REQUEST['cmb_tax'];
 $taxval =$_REQUEST['taxvalSr'];
 ////////////for ist table/////////////////////
       /* $invoice_index=isset($_REQUEST["txt_invoice_index"]) && $_REQUEST["txt_invoice_index"] ? test_input($_REQUEST["txt_invoice_index"]) : '0';
		$invoiceno=isset($_REQUEST["txt_invoice_no"]) && $_REQUEST["txt_invoice_no"] ? test_input($_REQUEST["txt_invoice_no"]) : '0';
		$invoice_date= isset($_REQUEST["txt_inv_date"]) && $_REQUEST["txt_inv_date"] ?getdbdate( test_input($_REQUEST["txt_inv_date"])) : '0';
		$lrno=isset($_REQUEST["txt_lr"]) && $_REQUEST["txt_lr"] ? test_input($_REQUEST["txt_lr"]) : '0';
		$despatchedby=isset($_REQUEST["txt_despatch"]) && $_REQUEST["txt_despatch"] ? test_input($_REQUEST["txt_despatch"]) : '0';
		$amount=isset($_REQUEST["txt_grand_tot_amt"]) && $_REQUEST["txt_grand_tot_amt"] ? test_input($_REQUEST["txt_grand_tot_amt"]) : '0';
		$supplier=isset($_REQUEST["supplier"]) && $_REQUEST["supplier"] ? test_input($_REQUEST["supplier"]) : '0';
		$rec_date=isset($_REQUEST["txt_rcvd_date"]) && $_REQUEST["txt_rcvd_date"] ? getdbdate(test_input($_REQUEST["txt_rcvd_date"])) : '0';
		$adj_amount=isset($_REQUEST["txt_adj_amt"]) && $_REQUEST["txt_adj_amt"] ? test_input($_REQUEST["txt_adj_amt"]) : '0';
		$remarks=isset($_REQUEST["txt_remarks"]) && $_REQUEST["txt_remarks"] ? test_input($_REQUEST["txt_remarks"]) : '0';
		//$chqstatus=""; 
		$taxon=isset($_REQUEST["cmb_tax"]) && $_REQUEST["cmb_tax"] ? test_input($_REQUEST["cmb_tax"]) : '0';
		$userid=$cur_userid;
		$error=0;
		$stock_checked=isset($_REQUEST["stck_chckr"]) && $_REQUEST["stck_chckr"] ? test_input($_REQUEST["stck_chckr"]) : '0';
 
$orderno=getAfield($conn,"order_id","godown.godown_order_m","where order_index='$order_index'"); 

	/*if($invoiceno && $invoice_date && $amount && $supplier && $rec_date && $taxon  && $stock_checked)
	{
		$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$supplier'");
		
		$app_status=1;
		$fields=" invoiceno, invoice_date,
		lrno, despatchedby, amount, sup_index, supplier, rec_date, 
		adj_amount, remarks, taxon, userid,app_status,stock_checked";
		$values="'$invoiceno', '$invoice_date', 
		'$lrno', '$despatchedby', '$amount', $sup_index, '$supplier', '$rec_date', 
		'$adj_amount', '$remarks', '$taxon', '$userid','$app_status','$stock_checked'";
		$msg_main=InsertQry($conn,"godown.purchase_invoice_m",$fields,$values);
	}

if($msg_main)
{*/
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
		
		$product_indexStr=$aRow[$r][0];
		
		if($product_indexStr)
		{
		  $prdctArray=explode('*',$product_indexStr);
		  $product_index=$prdctArray[0];
		 //$product_index=getAfield($conn,"product_index","parameter.product_m"," where description='$product_indexStr'");
		 //$product_id=getAfield($conn,"product_id","parameter.product_m"," where description='$product_indexStr'");
		 $product_id=getAfield($conn,"product_id","parameter.product_m"," where product_index=$product_index");
		}
		else
		{
		$product_index=0;
		$product_id="";
		}
		//$product_index=20325;
		//$product_id=$aRow[$r][1];//mfgr//productid
		$mfr=$aRow[$r][2];//mfgr//productid
		if(!$mfr)$mfr="";
		$batch_id=$aRow[$r][3];//Batch
		if(!$batch_id)$batch_id="";
		$expiry_datefr=$aRow[$r][4];//Expiry
		if($expiry_datefr)  $expiry_date=getdbexpiry($expiry_datefr);
		else $expiry_date='NULL';
		//$expiry_date='2016-11-16';
		$pack=$aRow[$r][5];//pack
		if(!$pack)$pack=0;
		$qty=$aRow[$r][6];//qty
		if(!$qty)$qty=0;
		$free=$aRow[$r][7];//qty
		if(!$free)$free=0;
		////qtywithfree
		$qtywithfree=($free*$pack)+($qty*$pack);
		$qtywithoutfree=$qtywithfree-($free*$pack);
		///////////////////////
		
		$replaced=$aRow[$r][8];//qty
		if(!$replaced)$replaced=0;
		$mrp=$aRow[$r][10];//mrp
		if(!$mrp)$mrp=0;
		//$cr=$aRow[$r][16];//mrp
		//if(!$cr)$cr=0;
		$sr=$aRow[$r][17];//mrp//sellingrate
		if(!$sr)$sr=0;
		//$amount=$aRow[$r][18];//amount
		//if(!$amount)$amount=0;
		$er=$aRow[$r][12];//exise
		if(!$er)$er=0;
		
		
		$st=$aRow[$r][13];//stax
		if(!$st)$st=0;
		$discount=$aRow[$r][15];//mrp
		if(!$discount)$discount=0;
		$supplier_rate=$aRow[$r][11];//srate
		if(!$supplier_rate)$supplier_rate=0;
		//$order_index=27046;
		//$orderno='12';
		$cost_value=$amount;
		if(!$cost_value)$cost_value=0;
		$listorder=0;
		$invoice_index=getAfield($conn,"invoice_index","godown.purchase_invoice_m","where invoiceno='$invoiceno'");
		//if(!$invoiceno) $invoice_index=26998;
		$invoiceno=$invoiceno;
		
		////crate
		if($cmb_tax=="MRP")
			{
			 if($er!=0 && $discount=="")
				{
				$newsupr=floatval($supplier_rate)+floatval($er); 
				}
				else if($er==0 &&  $discount!="")
				{
				$newsupr=floatval($supplier_rate)-floatval($discount); 
				}
				else if($er!=0 &&  $discount!="")
				{
				$newsupr=floatval($supplier_rate)-floatval($er)*floatval($discount)+floatval($er); 
				}
				else 
				{
				$newsupr=floatval($supplier_rate);
				}
				if($free==0)
				{ 
				$tot_qty=$mrp*($st/100);
				$tot_qty=$tot_qty/$taxval;
				}
				else
				{
				//var taxval=document.getElementById("taxvalMrp").value;
				$tot_qty=$mrp*($st/100);
				$tot_qty=$tot_qty/$taxval;
				$tot_qty=($tot_qty*$qtywithfree)+$supplier_rate;
				$tot_qty=$tot_qty/$qtywithoutfree;
				}
			}
			else if($cmb_tax=="SR")
			{
				if($er!=0 && $discount==0)
				{
				$newsupr=floatval($supplier_rate)+floatval($er); 
				}
				else if($er==0 &&  $discount!=0)
				{
				$newsupr=floatval($supplier_rate)-floatval($discount); 
				}
				else if($er!=0 &&  $discount!=0)
				{
				$newsupr=floatval($supplier_rate)-floatval($er)*floatval($discount)+floatval($er); 
				}
				else 
				{
				$newsupr=floatval($supplier_rate);
				}
				if($free==0)
				{
					//var taxval=document.getElementById("taxvalSr").value;
					$tot_qty=$supplier_rate*($st/100);
					$tot_qty=$tot_qty/$taxval;
					
				}
				else
				{
				//$taxval=document.getElementById("taxvalSr").value;
				$tot_qty=$supplier_rate*($st/100);
				$tot_qty=$tot_qty/$taxval;
				$tot_qty=$tot_qty*$qtywithoutfree;
				$tot_qty=$tot_qty/$qtywithfree;
				}
				
			}
			$cr=$newsupr+$tot_qty;
			$cr=round($cr,2);
			if(!$cr)$cr=0;
		/////////////////
		////Amount///////////////
		$totqty4amnt=($qty*$pack);
		if(!$totqty4amnt)$totqty4amnt=0;
		$amount=$totqty4amnt*$cr;
		$amount=round($amount,2);
		if(!$amount) $amount=0;
		//amt=totqty*c_rate;
		///////////////////////
		
		
		//if() $invoiceno='345';
		/*$fields2=" invoice_index, invoiceno, product_index, product_id, 
		batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr, 
		amount, er, st, discount, supplier_rate, order_index, orderno, 
		cost_value, listorder";*/
		
		$q="insert into godown.purchase_invoice_d (invoice_index, invoiceno, product_index, product_id,batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr,amount, er, st, discount, supplier_rate, order_index, orderno,cost_value, listorder) values($invoice_index, '$invoiceno', $product_index, '$product_id','$batch_id', '$expiry_date' , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr','$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno','$cost_value', '$listorder')";
		$Exc=pg_query($conn,$q);
		
		/*msg_dep=InsertQry($conn,"godown.purchase_invoice_d",$fields2,$values2);*/
		if($Exc)//$Exc
		{
		$out[0]='ok';
		}
		else $out[0]='not ok';
		
 }
}
/*}
 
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
//$out[0]=$cur_userid;
//$out=$cur_userid;//echo json_encode($out);
echo json_encode($out);
?>
