<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();
    
	$conn = dbconnect();
	$fn=$_GET['reno'];
	$push_array=array();
	if($fn)
	{
	  $SQl=pg_query($conn,"select * from accounts.cheque_d where refno_index='$fn'");
	  if($SQl)
	  {  
		 while($res=pg_fetch_object($SQl))
		 {
			$inno=$res->invoiceno;
			$sq=pg_query($conn,"select invoice_index,invoice_date,amount,rec_date,lrno from godown.purchase_invoice_m where invoiceno ='$inno'");
			if($sq)
			{ 
			  $r=pg_fetch_object($sq);
			  $inid=$r->invoice_index ;
			  $indate=$r->invoice_date;
			  $amount=$r->amount;
			  $recdate=$r->rec_date;
			  $lrno=$r->lrno;
			  
			}
			$invoiceamount=$res->invoiceamount;
		    $paid=$res->paidamount;
		    $remarks=$res->remarks;
			$dat_array=array($inid,$inno,$invoiceamount,$paid,$remarks,$indate,$amount,$recdate,$lrno);
		    array_push($push_array,$dat_array);
		 }
					     
	 }
	 echo json_encode($push_array);
 }	
?>
