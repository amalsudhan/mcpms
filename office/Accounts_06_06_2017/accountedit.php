
<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();

	$conn = dbconnect();
	$fn =$_GET['funct'];
	$GloId = $_GET['dat'];
	$reno= $_GET['refer'];
	$RetStr="$GloId|";
	
	switch($GloId)
	{
		
		case 'Load_Supplier':
		 {   
		 	$push_array=array('Load_Supplier');
			$qry=pg_query($conn,"select invoice_index,invoiceno from godown.purchase_invoice_m where supplier='$fn' 
			 and (chqstatus='p' or  chqstatus!='c' ) and app_status=3");
			while($row=pg_fetch_object($qry))
			{
					$invoice_index=$row->invoice_index;
					$invoiceno=$row->invoiceno; 
					$dat_array=array($invoice_index,$invoiceno,$reno);
					 array_push($push_array,$dat_array);
			}
			echo json_encode($push_array);
			break;
	 	}
		case 'Load_Ord_Det':
		 {   
		    $str="";
			$qry="select invoice_date,invoiceno,amount,remarks,rec_date,lrno from godown.purchase_invoice_m where invoice_index=$fn";
			$qryrslt=pg_query($conn,$qry);
			$s1=1;
			while($row=pg_fetch_object($qryrslt))
			{
					$invno=$row->invoiceno;
					$lrno=$row->lrno;
					$inv_date=$row->invoice_date;
					$inv_date=getdisplaydate($inv_date);
					$remarks=$row->remarks;
					$recp_date=$row->rec_date;
					$recp_date=getdisplaydate($recp_date);
					$amnt=$row->amount;
					$deduction=getAfield($conn,"deduction","accounts.cheque_d","where invoiceno='$invno'");
							  
					$str="<div id='det$fn'> <table width='100%' height='75' border='0'  >";
					$str.=" <tr bgcolor='#66CCFF' >";
					$str.=" <td >$invno</td>";
					$str.=" <td >$lrno</td>";
					$str.=" <td >$recp_date</td>";
					$str.=" <td width='12%'>$inv_date</td>";
					$str.=" <td width='10%'>$amnt</td>";
					$str.=" <td width='20%'>$deduction</td>";
					$str.=" <td width='20%'><input type='text' name='txt_payamount$fn' id='txt_payamount$fn'  onKeyPress='return FloatChecknew(event,this.value)' onchange='checkamount($amnt)'/></td>";
					//$str.=" <td width='28%'>$remarks</td>";
					$str.=" <td width='34%'><textarea name='txt_remarks$fn' id='txt_remarks$fn' cols='10' rows='1'></textarea></td>";
					$str.="  </tr>  ";			
					$s1++;
					
			}
                 
			  $str.="</table></div>";
			  //$totamount=1;
			 $totamount=$totamount+$amnt;
			  print("$GloId|@|$str|@|$totamount|@|$fn");
			break;

		}
		
		

		default : break ;
	}
	
?>
