<?php
    include("../Functions/commonfns.php");
	

	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	$UsrOffiId=$_SESSION['office_type'];
	$counter_index = $_SESSION['counter_id'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
	}
	if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;
	$curnt_date=date('d/m/Y');
	switch($GloId)
	{
				
		case 'Edit_debit_note':
		 {   
			if($fn)
			{ 
				
				$SQR=pg_query($conn,"select * from manualdebitnote.debit_note where id='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$debit_master_id=$rows->id;
						$debit_noteno=$rows->debit_noteno;
						$debit_notedate=$rows->debit_notedate;
						$disp_debit_notedate=getdisplaydate($debit_notedate);
						$invoiceno=$rows->invoiceno;
						$invoicedate=$rows->invoicedate;
						$disp_invoicedate=getdisplaydate($invoicedate);
						
						$supplier_index=$rows->supplier_index;
						$sup_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$supplier_index");
						$sup_id=getAfield($conn,"sup_id","parameter.supplier_m","where sup_index=$supplier_index");

						$app_status=$rows->status;
						$bankname=$rows->bankname;
						$ifsccode=$rows->ifsccode;
						$remarks=$rows->remarks;
						$accountnumber=$rows->accountnumber;
						$total_gst=$rows->total_gst;
						$net_amount=$rows->net_amount;
						
						
						
						
						$loopm=$debit_noteno."|~%|~".$disp_debit_notedate."|~%|~".$invoiceno."|~%|~".$disp_invoicedate."|~%|~".$sup_name."|~%|~".$bankname."|~%|~".$ifsccode."|~%|~".$accountnumber."|~%|~".$remarks."|~%|~".$debit_master_id."|~%|~".$app_status."|~%|~".$supplier_index."|~%|~".$total_gst."|~%|~".$net_amount."|~%|~".$sup_id;

						
						if($debit_master_id)
						{
							
							
					
						$SQR_sub=pg_query($conn,"select * from manualdebitnote.debit_note_d where debit_note_index='$fn' order by id");
						if($SQR_sub)
						{
							while($row_s=pg_fetch_object($SQR_sub))
							{
								$sub_index=$row_s->id;
								$product_index=$row_s->product_index;
								$product_id=$row_s->product_id;
								
								$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
								$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
								
								//$product_display=$description."(Company :".$company.")";
								$product_display=$description.",".$product_index.",".$ptype."(Company :".$company.")";
								$quantity=$row_s->qty;
								$hsn=$row_s->hsn;
								$sr=$row_s->sr;
								$amount=$row_s->amount;
								$taxable_value=$row_s->taxable_value;
								$cgst_rate=$row_s->cgst_rate;
								$cgst_amount=$row_s->cgst_amount;
								$sgst_amount=$row_s->sgst_amount;
								$igst_rate=$row_s->igst_rate;
								$sgst_rate=$row_s->sgst_rate;
								$igst_amount=$row_s->igst_amount;
								
								$total_amount=$row_s->total_amount;
								
								
								$loopd.=$product_index."|~%|~".$product_id."|~%|~".$quantity."|~%|~".$hsn."|~%|~".$sr."|~%|~".$amount."|~%|~".$taxable_value."|~%|~".$cgst_rate."|~%|~".$cgst_amount."|~%|~".$sgst_rate."|~%|~".$sgst_amount."|~%|~".$igst_rate."|~%|~".$igst_amount."|~%|~".$total_amount."|~%|~".$product_display."|*%|*";
							}
						}
					}
						
					}
					
				}
				
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		
		default : break ;
	}
	
?>
