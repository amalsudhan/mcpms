
<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();

	$conn = dbconnect();
	$fn =$_GET['funct'];
	$GloId = $_GET['dat'];
	
	$RetStr="$GloId|";
	
	switch($GloId)
	{
		
		case 'Load_Supplier':
		 {   
		    	 $sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$fn'");
		 	$push_array=array('Load_Supplier');
			$qry=pg_query($conn,"select invoice_index,invoiceno from godown.purchase_invoice_m where sup_index=$sup_index 
			 and (chqstatus='P' or  chqstatus!='C' ) and app_status=3");
			while($row=pg_fetch_object($qry))
			{
					$invoice_index=$row->invoice_index;
					$invoiceno=$row->invoiceno; 
					$dat_array=array($invoice_index,$invoiceno);
					 array_push($push_array,$dat_array);
			}
			echo json_encode($push_array);
			break;
	 	}
	
		
		case 'Load_Ord_Det':
		 {   
		     
			//$str="";
			$qry="select invoice_date,invoiceno,amount,adj_amount,remarks,rec_date,lrno,invoice_index from godown.purchase_invoice_m where invoice_index=$fn";
			$qryrslt=pg_query($conn,$qry);
			$s1=1;
			$row=pg_fetch_object($qryrslt);
			       $inamountsum=0;
				   $deduct=0;
					$invno=$row->invoiceno;
					 $inid=$row->invoice_index ;
					$sql="select paidamount,deduction from accounts.cheque_d where invoiceno='$invno'";
					//echo $sql;
					$result=pg_query($sql);
					while($obj=pg_fetch_object($result))
					{
					  $invoiceamt=$obj->paidamount;
					  $inamountsum=$inamountsum+$invoiceamt;
					  $deduct1=$obj->deduction;
					   $deduct=$deduct+$deduct1;
					}
					$lrno=$row->lrno;
					$inv_date=$row->invoice_date;
					$inv_date=getdisplaydate($inv_date);
					$remarks=$row->remarks;
					$recp_date=$row->rec_date;
					$recp_date=getdisplaydate($recp_date);
					$amnt_actual=$row->amount;
					$adj_amnt=$row->adj_amount;
					if($adj_amount)
					$amnt=$amnt_actual - $adj_amnt;
					else
					$amnt=$amnt_actual;
					if($inamountsum!=0)
					{
						$balance=$amnt-($inamountsum+ $deduct);
					}
					else
					{
						$balance=$amnt;
					}
					
					//id="myRow"
					/*$str.="<tr bgcolor='#66CCFF'  id='det$fn'class='cruises scrollable' >";
					//$str.="<tr bgcolor='#66CCFF'  id='myRow' class='cruises scrollable' >";
					$str.=" <td width='20'><div class='name'>$invno</div></td>";
					$str.=" <td width='20'><div class='began'>$inv_date</div></td>";
					$str.=" <td width='20'><div class='began'>$recp_date</div></td>";
					$str.=" <td width='20'><div class='name'>$amnt<input type='hidden' name='txt_inv_amount$fn' id='txt_inv_amount$fn' value='$amnt'/></div></td>";
					$str.=" <td width='20'><div class='name'><input type='text' name='txt_ded$fn' id='txt_ded$fn' value='' size='5' onchange='amnt_aftr_deduct(this.value,$inid)'/> </div></td>";
					$str.=" <td width='20'><div class='operator'>$inamountsum<input type='hidden' name='txt_paid_amount$fn' id='txt_paid_amount$fn' value='$inamountsum'/></div></td>";
					$str.=" <td width='20'><div class='name'><input type='text'  size='5' name='txt_amt$fn' id='txt_amt$fn' value='$balance' readonly/> </div></td>";
					$str.=" <td width='20'><div class='status'align='left'><input type='text' size='8' name='txt_payamount$fn' id='txt_payamount$fn'  onKeyPress='return FloatChecknew(event,this.value)' onchange='checkamount($balance,$inid)'/></div></td>";
					//$str.=" <td width='28%'>$remarks</td>";
					$str.="<td width='20'><div class='name' align='left'><textarea name='txt_remarks$fn' id='txt_remarks$fn' cols='13' rows='2'></textarea></div></td>";
					$str.="<td width='20'><div class='began' align='left'><img src='../images/del.png' id='habitclear' name='habitclear'  onclick='myFunction();'/></div></td>";
					$str.=" </tr>";
				*/
			  //$totamount=1;
			 $totamount=$totamount+$amnt;
			//  print("$GloId|@|$invno|@|$inv_date|@|$recp_date|@|$amnt|@|$inamountsum|@|$balance|@|$fn");
			$loop.=$invno."|~%|~".$inv_date."|~%|~".$recp_date."|~%|~".$amnt."|~%|~".$inamountsum."|~%|~".$balance."|~%|~";
			print("$GloId|@|$loop");
			break;
		}
		default : break ;
	}
	
?>
