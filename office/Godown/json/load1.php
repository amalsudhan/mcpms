<?php
/**
 * This is an example code that shows how you can load Handsontable data from server using PHP with PDO (SQLite).
 * This code is not intended to be maximally efficient nor safe. It is for demonstrational purposes only.
 * Changes and more examples in different languages are welcome.
 *
 * Copyright 2012, Marcin Warpechowski
 * Licensed under the MIT license.
 * http://github.com/handsontable/handsontable/
 */

if(!isset($_SESSION))  session_start();
include("../../Functions/commonfns.php");
$conn=dbconnect();
  $invoice_index=$_REQUEST['invoice_index'];
//$invoice_index=$_POST['data'];
$selQRY2="select * from godown.purchase_invoice_d where invoiceno='$invoice_index' order by listorder asc";//
$ExcQ=pg_query($conn,$selQRY2);
$push_array=array();
$i=1;
while($row2=pg_fetch_object($ExcQ))
{
		$product_index=$row2->product_index;
		$invoice=$row2->invoiceno;
		$cmb_tax=getAfield($conn,"taxon","godown.purchase_invoice_m","where invoiceno='$invoice'");
		//$cmb_tax='MRP';
		$prod_desc1=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
		$prod_type=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
		$hsn=getAfield($conn,"hsn_code","parameter.product_m","where product_index='$product_index'");
		$comp_index=getAfield($conn,"comp_index","parameter.product_m","where product_index='$product_index'");
		$mfgr=getAfield($conn,"company_name","parameter.company_m","where comp_index='$comp_index'");
		$batch_id=$row2->batch_id;
		$expiry_date=getdisplayexpiry1($row2->expiry_date);
		$pack=$row2->pack;
		
		
		$qty=$row2->qty;
		$free=$row2->free;
		$replaced=$row2->replaced;
		$mrp=$row2->mrp;
		$cr=$row2->cr;
		$sr=$row2->sr;
		$amount=$row2->amount;
		$er=$row2->er;
		$st=$row2->st;
		$cgst=$row2->cgst;
		$sgst=$row2->sgst;
		$igst=$row2->igst;
		$ugst=$row2->ugst;
		$discount=$row2->discount;
		$supplier_rate=$row2->supplier_rate;
		$order_index=$row2->order_index;
		$orderno=$row2->orderno;
		$prod_desc=$prod_desc1."|**|".$product_index."/".$order_index;
		////qtywithfree
			$qtywithfree=($free*$pack)+($qty*$pack);
			$qtywithoutfree=$qtywithfree-($free*$pack);
			///////////////////////
			////crate
			/*if($cmb_tax=="MRP")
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
			
			}*/
			//$cr=$newsupr+$tot_qty;
			//$cr=round($cr,2);
			//if(!$cr)$cr=0;
			/////////////////
			////Amount///////////////
			//$totqty4amnt=($qty*$pack);
			//if(!$totqty4amnt)$totqty4amnt=0;
			//$amount=$totqty4amnt*$cr;
			//$amount=round($amount,2);
			//if(!$amount) $amount=0;
		
		// $data_array2=array("1","$product_index,$prod_desc,$batch_id,$expiry_date,$pack,$qty,$free,$replaced,$mrp,$cr,$sr,$amount,$er,$st,$discount,$supplier_rate,$order_index,$orderno,$prod_type,$mfgr");
        
	 $data_array2=array("$product_index","$prod_desc","$prod_type","$mfgr","$batch_id","$expiry_date","$pack","$qty","$free","$replaced","$mrp","$supplier_rate","$er","$st","$discount","$amount","$cr","$sr","$amount","$qtywithoutfree","$cgst","$sgst","$igst","$ugst","$hsn","$orderno");

		  $results[] = $data_array2;
	  $i++;
	   // $push_array=array_push($push_array,$data_array2);

}
/*$result=$push_array;*/

$out = array(
    "cars" => $results
);

  //select all data from the table
 echo json_encode($out);
?>
