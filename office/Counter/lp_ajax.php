
<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();

	$conn = dbconnect();
	$fn =$_GET['funct'];
	$GloId = $_GET['dat'];
	$billfrm=$_GET['billfrm'];
	$billto=$_GET['billto'];
	$RetStr="$GloId|";
	
	switch($GloId)
	{
		
		case 'Load_Supplier':
		 {   
		 	$push_array=array('Load_Supplier');
			$qry=pg_query($conn,"select bill_index,billno,total from counter.sales_m where scheme_type='L' and paystatus='1' and scheme_index=$fn and billno between '$billfrm' and '$billto'");
			while($row=pg_fetch_object($qry))
			{
					$bill_index=$row->bill_index;
					$billno=$row->billno; 
					$total=$row->total; 
					$dat_array=array($bill_index,$billno,$total);
					 array_push($push_array,$dat_array);
			}
			echo json_encode($push_array);
			break;
	 	}
	
		
		case 'Load_Ord_Det':
		 {   
		     
			$str="";
			
			$qry="select invoice_date,invoiceno,amount,remarks,rec_date,lrno,invoice_index from godown.purchase_invoice_m where invoice_index=$fn";
			$qryrslt=pg_query($conn,$qry);
			$s1=1;
			$row=pg_fetch_object($qryrslt);
			       $inamountsum=0;
					$invno=$row->invoiceno;
					 $inid=$row->invoice_index ;
					$sql="select paidamount from accounts.cheque_d where invoiceno='$invno'";
					//echo $sql;
					$result=pg_query($sql);
					while($obj=pg_fetch_object($result))
					{
					  $invoiceamt=$obj->paidamount;
					  $inamountsum=$inamountsum+$invoiceamt;
					}
					$lrno=$row->lrno;
					$inv_date=$row->invoice_date;
					$inv_date=getdisplaydate($inv_date);
					$remarks=$row->remarks;
					$recp_date=$row->rec_date;
					$recp_date=getdisplaydate($recp_date);
					$amnt=$row->amount;
					if($inamountsum!=0)
					{
						$balance=$amnt-$inamountsum;
					}
					else
					{
						$balance=$amnt;
					}
					
					
					$str.="<tr bgcolor='#66CCFF'  id='det$fn'class='cruises scrollable'>";
					$str.=" <td><div class='name'>$invno</div></td>";
					$str.=" <td><div class='began'>$inv_date</div></td>";
					$str.=" <td ><div class='began'>$recp_date</div></td>";
					$str.=" <td ><div class='name'>$amnt</div></td>";
					$str.=" <td ><div class='operator'>$inamountsum</div></td>";
					$str.=" <td><div class='name'>$balance<input type='hidden' name='txt_amt$fn' id='txt_amt$fn' value='$balance'/> </div></td>";
					$str.=" <td ><div class='status'align='center'><input type='text' name='txt_payamount$fn' id='txt_payamount$fn'  onKeyPress='return FloatChecknew(event,this.value)' onchange='checkamount($balance,$inid)'/></div></td>";
					//$str.=" <td width='28%'>$remarks</td>";
					$str.="<td ><div class='began' align='center'><textarea name='txt_remarks$fn' id='txt_remarks$fn' cols='5' rows='1'></textarea></div></td>";
					$str.=" </tr>";			
				
			  //$totamount=1;
			 $totamount=$totamount+$amnt;
			  print("$GloId|@|$str|@|$totamount|@|$fn");
			break;
		}
		default : break ;
	}
	
?>
