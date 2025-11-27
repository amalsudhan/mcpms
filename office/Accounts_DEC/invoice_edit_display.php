<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();
	$conn = dbconnect();
	$fn=$_GET['fn'];
	$str="";
	if($fn)
	{ 
	  $SQl=pg_query($conn,"select * from accounts.cheque_d where refno_index='$fn'");
	  if($SQl)
	  {   
	  //echo "oks";
		 while($res=pg_fetch_object($SQl))
		 {
		   // echo "oks";
			$inno=$res->invoiceno;
			$sq=pg_query($conn,"select invoice_index,invoice_date,amount,rec_date,lrno from godown.purchase_invoice_m where invoiceno ='$inno'");
			if($sq)
			{ 
			  $r=pg_fetch_object($sq);
			  $inid=$r->invoice_index ;
			  $indate=$r->invoice_date;
			  $indate=getdisplaydate($indate);
			  $amount=$r->amount;
			  $recdate=$r->rec_date;
			  $recdate=getdisplaydate($recdate);
			  $lrno=$r->lrno;
			}
			$invoiceamount=$res->invoiceamount;
		    $paid=$res->paidamount;
		    $remarks=$res->remarks;
			
			
			        $str="<div id='det$fn'> <table width='100%' height='75' border='0'>";
					$str.="<tr width='10%' height='5' bgcolor='##66CCFF'>";
					$str.="<td width='13%'>$inno</td>";
					$str.="<td width='10.4%'>$lrno</td>";
					$str.="<td width='11%'>$recdate</td>";
					$str.="<td width='10.9%'>$indate</td>";
					$str.="<td width='10.9%'>$amount</td>";
					$str.="<td width='21.5%'><input type='text' name='txt_payamount$inid' id='txt_payamount$inid'  onKeyPress='return FloatChecknew(event,this.value)' onchange='checkamount_edit($amount)' value='$paid'/></td>";
					//$str.=" <td width='28%'>$remarks</td>";
					$str.="<td width='35%'><textarea name='txt_remarks$inid' id='txt_remarks$inid' cols='10' rows='1'>$remarks</textarea></td>";
					$str.="</tr>";	
			        $str.="</table></div>";
					echo $str;
			
		 }
					     
	 }
	
 }	
?>
