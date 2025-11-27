<?php
if(!isset($_SESSION))  session_start();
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

$beg_wrk="BEGIN WORK";
$ret_wrk="ROLLBACK WORK";
$com_wrk="COMMIT WORK";

 $conn=dbconnect();
 $cur_userid=getCurUserId();
 $invoiceno =$_REQUEST['invoiceno'];
 //$order_index =$_REQUEST['order_index'];
 $cmb_tax =$_REQUEST['cmb_tax'];

// $taxval =$_REQUEST['taxvalSr'];
//$error=0;
 ////////////for ist table/////////////////////
      //  $invoice_index=$_REQUEST["txt_invoice_index"];
		//if(!$invoice_index)$invoice_index=0;
		//$invoiceno=isset($_REQUEST["txt_invoice_no"]) && $_REQUEST["txt_invoice_no"] ? test_input($_REQUEST["txt_invoice_no"]) : '0';
		$invoice_date=$_REQUEST["txt_inv_date"];
		if($invoice_date) $invdatedb=getdbdate($invoice_date);
		$lrno=$_REQUEST["txt_lr"];
		if(!$lrno) $lrno="";
		$gst_no=$_REQUEST["txt_gst_no"];
		if(!$gst_no) $gst_no="";
		$despatchedby=$_REQUEST["txt_despatch"];
		if(!$despatchedby)$despatchedby="";
		$amount=$_REQUEST["txt_grand_tot_amt"];
		if(!$amount)$amount=0;
		$supplier=$_REQUEST["supplier"];
		if(!$supplier) $supplier=0;
		$rec_date=$_REQUEST["txt_rcvd_date"];
		if($rec_date) $rcdatedb=getdbdate($rec_date);
		$adj_amount=$_REQUEST["txt_adj_amt"];
		if(!$adj_amount)$adj_amount=0;
		$remarks=$_REQUEST["txt_remarks"];
		
		if(!$remarks)$remarks="";
		//$chqstatus=""; 
		$taxon=$cmb_tax;
		$userid=$cur_userid;
		$error=0;
		$stock_checked=$_REQUEST["stck_chckr"];
 
		//if($order_index) $orderno=getAfield($conn,"order_id","godown.godown_order_m","where order_index='$order_index'"); 


//$invoice_date='2016-11-24';$amount=100;$supplier='GRACEMED';$rec_date='2016-11-24';$taxon=$cmb_tax;$stock_checked='1';$userid=3;

//$lrno='3434';$despatchedby='rrerer';$adj_amount='100';$remarks="fdfdf";$app_status='1';
pg_query($conn,$beg_wrk);
if($invoiceno && $invoice_date && $amount && $supplier && $rec_date && $taxon  && $stock_checked)
	{
		$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$supplier'");
		$gstup=UpdateQry($conn,"parameter.supplier_m","gst_number='$gst_no'"," WHERE sup_index=$sup_index");
		$app_status=1;
		$chqstatus='P';
		
		 $query="insert into godown.purchase_invoice_m( invoiceno, invoice_date, lrno, despatchedby, amount, sup_index, supplier, rec_date, adj_amount,chqstatus,remarks, taxon, userid,app_status,stock_checked,sup_gst_no) values('$invoiceno', '$invdatedb', 
		'$lrno', '$despatchedby', '$amount', $sup_index, '$supplier', '$rcdatedb', 
		'$adj_amount','$chqstatus', '$remarks', '$taxon', '$userid','$app_status','$stock_checked','$gst_no') ";
		
		$Excmain=pg_query($conn,$query);
		if($Excmain)//$Exc
		{
		    $invoice_index=getAfield($conn,"invoice_index","godown.purchase_invoice_m","where invoiceno='$invoiceno'");
			if (isset($_POST['data']) && $_POST['data'])
			{
			$rcount=count($_POST['data']);
			$aRow=$_POST['data'];
			for ($r = 0, $rlen = $rcount; $r < $rlen-1; $r++) {
			$product_indexStr=$aRow[$r][0];
			
			if($product_indexStr)
			{
			$prdctArray=explode('*',$product_indexStr);
			$product_index=$prdctArray[0];
			//$product_index=getAfield($conn,"product_index","parameter.product_m"," where description='$product_indexStr'");
			//$product_id=getAfield($conn,"product_id","parameter.product_m"," where description='$product_indexStr'");
			$product_id=getAfield($conn,"product_id","parameter.product_m"," where product_index=$product_index");
			$order_index=$prdctArray[2];
			if($order_index) $orderno=getAfield($conn,"order_id","godown.godown_order_m","where order_index='$order_index'"); 
			}
			else
			{
			$product_index=0;
			$product_id="";
			}
			
			$mfr=$aRow[$r][3];//mfgr//productid
			if(!$mfr)$mfr="";
			$batch_id=$aRow[$r][4];//Batch
			if(!$batch_id)$batch_id="";
			$expiry_datefr=$aRow[$r][5];//Expiry
			if($expiry_datefr)  $expiry_date=getdbexpiry($expiry_datefr);
			else $expiry_date='NULL';
			//$expiry_date='2016-11-16';
			$pack=$aRow[$r][6];//pack
			if(!$pack)$pack=0;
			$qty=$aRow[$r][7];//qty
			if(!$qty)$qty=0;
			$free=$aRow[$r][8];//qty
			if(!$free)$free=0;
			////qtywithfree
			//$qtywithfree=($free*$pack)+($qty*$pack);
			//$qtywithoutfree=$qtywithfree-($free*$pack);
			///////////////////////
			$cgst=$aRow[$r][14];//CGST
			if(!$cgst)$cgst=0;
			$sgst=$aRow[$r][15];//SGST
			if(!$sgst)$sgst=0;
			$igst=$aRow[$r][16];//IGST
			if(!$igst)$igst=0;
			$ugst=$aRow[$r][17];//UGST
			if(!$ugst)$ugst=0;
			
			
			$replaced=$aRow[$r][9];//qty
			if(!$replaced)$replaced=0;
			$mrp=$aRow[$r][11];//mrp
			if(!$mrp) $mrp=0;
			//$cr=$aRow[$r][16];//mrp
			//if(!$cr)$cr=0;
			$sr=$aRow[$r][21];//mrp//sellingrate
			if(!$sr)$sr=0;
			///editable cr
			$edcr=$aRow[$r][20];//editable crrate
			if(!$edcr)$edcr=0;
			
			
			
			//$amount=$aRow[$r][18];//amount
			//if(!$amount)$amount=0;
			//$er=$aRow[$r][12];//exise
			//if(!$er)$er=0;
			$er=0;
			$st=0;
			//$st=$aRow[$r][13];//stax
			//if(!$st)$st=0;
			$discount=$aRow[$r][13];//mrp
			if(!$discount)$discount=0;
			$supplier_rate=$aRow[$r][12];//srate
			if(!$supplier_rate)$supplier_rate=0;
			//$order_index=27046;
			//$orderno='12';
			$cost_value=$amount;
			if(!$cost_value)$cost_value=0;
			$listorder=$r;
			//$invoice_index=getAfield($conn,"invoice_index","godown.purchase_invoice_m","where invoiceno='$invoiceno'");
			//if(!$invoiceno) $invoice_index=26998;
			//$invoiceno=$invoiceno;
			
			////crate
			 if($cmb_tax=="SR")
				{
				 //$taxval =$_REQUEST['taxvalSr'];
				 	$taxval=getAfield($conn,"taxvalue","parameter.taxconstant","where taxon='SR'");
					$st=floatval($cgst)+floatval($sgst)+floatval($igst)+floatval($ugst);
					/*
					if($discount!=0)
					{
					//$newsupr=floatval($supplier_rate)-floatval($discount); 
					$newsupr=floatval($supplier_rate)-floatval($supplier_rate)*floatval($discount/100); 
					}
					
					else 
					{
					$newsupr=floatval($supplier_rate);
					}*/
					//if($free==0)
					//{
					
						 if($discount!=0)
						{
						$newsr=floatval($supplier_rate)-(floatval($supplier_rate)*floatval($discount/100));
						}
						else
						{
						$newsr=floatval($supplier_rate);
						}
						$tot_qty=floatval($newsr)*floatval($st/100);
					    $tot_qty=floatval($tot_qty)/$taxval;
					
					//}
					
			
			}
			if($edcr)
			{
			$cr=$edcr;
			} 
			else
			{
			if($free>0)
			{
			$crate1=floatval($newsr)+floatval($tot_qty);
			$qtywithfree=floatval($free)+floatval($qty);
			$qtywithoutfree=floatval($qty);
			$crate_new=floatval($crate1) * floatval($qtywithoutfree);
			$crate_new1=floatval($crate_new)/floatval($qtywithfree);
			$cr=floatval($crate_new1);
			
			}
			else
				//if($free==0)
			 $cr=floatval($newsr)+floatval($tot_qty);
			//else $cr=$newsupr;
			}
			//$cr=floatval($tot_qty);
			$cr=round($cr,5);
			if(!$cr) $cr=0;
			/////////////////
			////Amount///////////////
			//$totqty4amnt=($qty*$pack); /////////////////////////////////////commentged aftr GST
			if($free > 0)
			$totqty4amnt=floatval($qty) + floatval($free);
			else
			$totqty4amnt=floatval($qty);
			if(!$totqty4amnt) $totqty4amnt=0;
			$amount=$totqty4amnt*$cr;
			$amount=round($amount,2);
			if(!$amount) $amount=0;
			//amt=totqty*c_rate;
			///////////////////////
			if($mrp==0)
			{
				//if($product_index && $order_index && $batch_id && $pack  && $amount && $supplier_rate && $supplier_rate<=$sr )
				if($product_index && $order_index && $batch_id && $pack  && $amount && $supplier_rate && $supplier_rate && $sr )
				{
					$q="insert into godown.purchase_invoice_d (invoice_index, invoiceno, product_index, product_id,batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr,amount, er, st, discount, supplier_rate, order_index, orderno,cost_value, listorder,cgst,sgst,igst,ugst) values($invoice_index, '$invoiceno', $product_index, '$product_id','$batch_id', '$expiry_date' , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr','$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno','$cost_value', '$listorder','$cgst','$sgst','$igst','$ugst')";
				   $Exc=pg_query($conn,$q);
					if($Exc)
					{
					$error=0;
					}
					else
					{
					$error=1;
					pg_query($conn,$ret_wrk);
					break;
					}
				
				}
			}
			else 
			{
			//  if($product_index && $order_index && $batch_id && $pack  && $mrp && $amount && $supplier_rate && $sr <= $mrp && $supplier_rate<=$sr )
			 if($product_index && $order_index && $batch_id && $pack  && $mrp && $amount && $supplier_rate && $sr )
			  {
			      $q="insert into godown.purchase_invoice_d (invoice_index, invoiceno, product_index, product_id,batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr,amount, er, st, discount, supplier_rate, order_index, orderno,cost_value, listorder,cgst,sgst,igst,ugst) values($invoice_index, '$invoiceno', $product_index, '$product_id','$batch_id', '$expiry_date' , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr','$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno','$cost_value', '$listorder','$cgst','$sgst','$igst','$ugst')";
				   $Exc=pg_query($conn,$q);
					if($Exc)
					{
					$error=0;
					}
					else
					{
					$error=1;
					pg_query($conn,$ret_wrk);
					break;
					}
			  }
				else 
				{
					$mes="Selling Rate must be less than mrp and greater than Supplier rate";
				}
			}
			
			/*$msg_dep=InsertQry($conn,"godown.purchase_invoice_d",$fields2,$values2);*/
			
			}//for
			}//post data
	
	}//excmain
	else
	{
			pg_query($conn,$ret_wrk);
			$error=1;
	}
	
	if($Exc && $Excmain)
	{
		pg_query($conn,$com_wrk);
		$out[0]='Purchase Invoice details saved successfully';
	}
	
	else $out[0]='Operation Failed';
}//invoice
else
{
  pg_query($conn,$ret_wrk);
 $out[0]='Please correctly insert  all mandatory fields';
}	
	

echo json_encode($out);
?>
