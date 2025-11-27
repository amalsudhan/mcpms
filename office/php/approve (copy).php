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

		$conn=dbconnect();
		$cur_userid=getCurUserId();
		$invoiceno =$_REQUEST['invoiceno'];
		//$invoice_index=$_REQUEST['txt_invoice_index'];
		// print "test invoice number".;
		$order_index =$_REQUEST['order_index'];
		$cmb_tax =$_REQUEST['cmb_tax'];
		$taxval =$_REQUEST['taxvalSr'];
 		////////////for ist table/////////////////////
        $invoice_index=$_REQUEST["txt_invoice_index"];
		if(!$invoice_index)$invoice_index=0;
		$invoice_date=$_REQUEST["txt_inv_date"];
		if($invoice_date) $invdatedb=getdbdate($invoice_date);
		$lrno=$_REQUEST["txt_lr"];
		if(!$lrno) $lrno="";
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
		
   if($invoiceno && $invoice_date && $amount && $supplier && $rec_date && $taxon)
	{
		$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$supplier'");
		
		$app_status=3;
		$approve_date= date("Y-m-d H:i:s");
		$FieldValList=" invoice_date='$invoice_date',lrno='$lrno', despatchedby='$despatchedby', amount='$amount', sup_index='$sup_index', supplier='$supplier',rec_date='$rec_date', adj_amount='$adj_amount', remarks='$remarks',taxon='$taxon',app_status='$app_status',stock_checked='$stock_checked',approve_user='$userid',approve_date='$approve_date'";
		 $UpQry="update godown.purchase_invoice_m set $FieldValList WHERE invoice_index='$invoice_index'";
		$ExcUp=pg_query($conn,$UpQry);
		//$msg_main=UpdateQry($conn,"godown.purchase_invoice_m",$FieldValList,"WHERE invoice_index='$invoice_index'");
		if($ExcUp)//$Exc
		{
		
		
		     if($invoice_index)
			   {
					$SelQry="select *from godown.purchase_invoice_d where invoice_index='$invoice_index'";
					$ResInv=pg_query($conn,$SelQry);
					$NumRowsInv=pg_num_rows($ResInv);
					if($NumRowsInv>0)
					{
					$DelQry="delete from godown.purchase_invoice_d where invoice_index='$invoice_index'";
					$ExcDelQry=pg_query($conn,$DelQry);
					}
				}
		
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
			//$order_index =
		    $orderno=getAfield($conn,"order_id","godown.godown_order_m","where order_index='$order_index'");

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
			if($product_index && $order_index && $batch_id && $pack && $qty && $mrp && $amount && $sr <= $mrp && $sr >= $cr )
			{
			print $q="insert into godown.purchase_invoice_d (invoice_index, invoiceno, product_index, product_id,batch_id, expiry_date, pack, qty, free, replaced, mrp, cr, sr,amount, er, st, discount, supplier_rate, order_index, orderno,cost_value, listorder) values($invoice_index, '$invoiceno', $product_index, '$product_id','$batch_id', '$expiry_date' , '$pack', '$qty', '$free', '$replaced', '$mrp', '$cr', '$sr','$amount', '$er', '$st', '$discount', '$supplier_rate', '$order_index', '$orderno','$cost_value', '$listorder')";
			$Exc=pg_query($conn,$q);
			
				if($Exc)
				{
					$stock_row_exst=pg_query($conn,"SELECT stock_godown_m_index FROM godown.stock_godown_m WHERE product_index='$product_index' and batch_id='$batch_id' and sel_price='$sr' ");
					if(pg_num_rows($stock_row_exst))
					{
							if($stock_row=pg_fetch_object($stock_row_exst))
							{
							$stock_godown_m_index=$stock_row->stock_godown_m_index;
							
							$stock_field_val=" expiry_date= $expiry_date , tot_quantity=(tot_quantity+'$tot_quantity'), quantity=(quantity+'$tot_quantity'), 
							cr='$cr', mrp='$mrp',  packet='$pack',userid='$userid' ";
							$stock_upd=UpdateQry($conn,"godown.stock_godown_m",$stock_field_val,"WHERE stock_godown_m_index='$stock_godown_m_index'");
								if($stock_upd)
								$error=0;
								else
								{
									$error=1;
									//pg_query($conn,$ret_wrk);
									//break;
								}
							}
					}
					else
					{
						$stock_fields=" product_index, product_id, batch_id, expiry_date, 
						tot_quantity, quantity, sel_price, cr, mrp, packet, userid";
						$stock_values=" '$product_index', '$product_id', '$batch_id', $expiry_date, 
						'$tot_quantity', '$tot_quantity', '$sr', '$cr', '$mrp', '$pack', '$userid'";
						$stock_ins=InsertQry($conn,"godown.stock_godown_m",$stock_fields,$stock_values);
						if($stock_ins)
						$error=0;
						else
						{
							$error=1;
							//pg_query($conn,$ret_wrk);
							//break;
						}
					}
														
				
				
				
			  }//exc
			}//product
			else 
			{
			 $mes="Selling Rate must be less than mrp and greater than Supplier rate";
			}
			
			
			if($ExcUp   && $Exc)
			{
			$out[0]='Purchase Invoice details Approved Successfully';
			}
			else if($mes)
			{
			 $out[0]=$mes;
			}
			else
			 $out[0]='Operation Failed'.$q;
			}//for
			}//post data/**/
			
			///
			
			
			
			
	
	}//excmain
}//invoice
	
	

echo json_encode($out);
?>
