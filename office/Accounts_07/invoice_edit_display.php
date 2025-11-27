<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();
	$conn = dbconnect();
	$fn=$_GET['fn'];
	$str="";
	$push_array=array();
	if($fn)
	{ 
	  $SQl=pg_query($conn,"select * from accounts.cheque_d where refno_index='$fn'");
	  if($SQl)
	  {   
	  //echo "oks";
	  $balance=0;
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
			//$invoiceamount=$res->invoiceamount;
			
		 	  $paid=$res->paidamount;
			$paidamount = getAfield($conn,"sum(paidamount)","accounts.cheque_d","where invoiceno ='lll'" );
			$deduction=$res->deduction;
			if($deduction)
			$deduction=$deduction;
			else
			$deduction=0;
			$bal=$amount-($paidamount+$deduction);
			
			if($bal==0)
			{
				$balance=$amount;
			}
			else
			{
				$balance=$bal;
			}
		    $remarks=$res->remarks;
			    
			
			
			        //$str="<table class='cruises scrollable' id='det$fn'>";
					$str.="<tr bgcolor='##66CCFF' class='cruises scrollable' id='det$fn'>";
					$str.="<td><div class='name'>$inno</div></td>";
					$str.="<td><div class='began'>$indate</div></td>";
					$str.="<td><div class='began'>$recdate</div></td>";
					$str.="<td><div class='name'>$amount</div></td>";
					$str.="<td><div class='name'><input type='text' name='txt_ded$fn' id='txt_ded$fn' value='$deduction' size='5' onchange='amnt_aftr_deduct_new($balance,$amount,$paid,$fn)'/></div></td>";
					$str.=" <td ><div class='operator'>$paid</div></td>";
					$str.=" <td><div class='name'><input type='text'  size='5' name='txt_amt$fn' id='txt_amt$fn' value='$balance' readonly/> </div></td>";
					
					$str.="<td><div class='status' align='center'><input type='text' name='txt_payamount$inid' id='txt_payamount$inid' size='10' onKeyPress='return FloatChecknew(event,this.value)' onchange='checkamount_edit($balance,$inid)'value='$paid'/></div></td>";
					//$str.=" <td width='28%'>$remarks</td>";
					$str.="<td><div class='name' align='center'><textarea name='txt_remarks$inid' id='txt_remarks$inid' cols='10' rows='2'>$remarks</textarea></div></td>";
					$str.="</tr></br>";	
			        //$str.="</table>";
					$dat_array=array($str, $inid);
					$str="";
					array_push($push_array,$dat_array);
					// 
			
		 }
					     
	 }
	echo json_encode($push_array);
 }	
?>
