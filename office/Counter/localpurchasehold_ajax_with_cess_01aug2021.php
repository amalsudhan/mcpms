<?php
    include("../Functions/commonfns.php");
	if(!isset($_SESSION))  session_start();

	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	//$counter_indx=8;
	if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;
	$curnt_date=date('d/m/Y');
	switch($GloId)
	{
		case 'Edit_local_purchase_sale':
		 {   
			if($fn)
			{ 
				
				$SQR=pg_query($conn,"select * from counter.sales_m where bill_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$bill_index=$rows->bill_index;
						$billno=$rows->billno;
						$bill_date1=$rows->bill_date;
						$amount=$rows->total;
						$cess_total=$rows->cess_total;
						$bill_date=getdisplaydate($bill_date1);
						$patient=$rows->patient;
						$doctor=$rows->doctor;
						
						$ip_num=$rows->ip_num;
						$type=$rows->scheme_type;
						$scheme=$rows->scheme_index;
						$card_num=$rows->card_num;
						$paystatus=$rows->paystatus;
						$deduction=$rows->deduction;
						if($deduction > 0)
						{
						$actual_amount1=($amount*100)/(100-$deduction);
						$actual_amount=number_format($actual_amount1,2);
						}
						else
						{
						$actual_amount=number_format($amount,2);
						}
						$taxable_amount=getAfield($conn,"sum(amount)","counter.sales_d","where bill_index in (select bill_index from counter.sales_m where bill_index=$bill_index)");				
						$remarks=$rows->remarks;
						$reasonforothers=$rows->reasonforothers;
						$holdstatus=$rows->hold_status;
						
						$loopm=$bill_index."|~%|~".$billno."|~%|~".$bill_date."|~%|~".$patient."|~%|~".$doctor."|~%|~".$amount."|~%|~".$ip_num."|~%|~".$type."|~%|~".$scheme."|~%|~".$card_num."|~%|~".$paystatus."|~%|~".$deduction."|~%|~".$remarks."|~%|~".$reasonforothers."|~%|~".$actual_amount."|~%|~".$taxable_amount."|~%|~".$cess_total;
						
						$SQR_sub=pg_query($conn,"select * from counter.sales_d where bill_index='$fn' order by bill_dep_index");
						$tot_gst=0;
						if($SQR_sub)
						{
							while($row_s=pg_fetch_object($SQR_sub))
							{
								$corder_dep_index=$row_s->corder_dep_index;
								$product_index=$row_s->product_index;
								$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
								$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
								$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
								//$case_qty=getAfield($conn,"case_qty","parameter.product_m","where product_index='$product_index'");
								$quantity=$row_s->quantity;
								$batch1=$row_s->batch_id ;
								$batch=trim($batch1);
								$rate=$row_s->mrp;
								$stock_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index=$product_index and batch_id='$batch' and sel_price='$rate'");
								$mrp1=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index='$stock_m_index'");
								$packet=getAfield($conn,"packet","godown.stock_godown_m","where stock_godown_m_index='$stock_m_index'");
								$mrp=round(($mrp1/$packet),2);
								
								$stock1=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_m_index' and counter_index='$counter_indx'");
								if($holdstatus==0 || !$holdstatus)
								$stock=$stock1+$quantity;
								else
								$stock=$stock1;
								//$stock=$stock1+$quantity;
								//$cntr_stck=get_Counter_stock_count($conn,'10784','KR0726','1.80');
								$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index='$stock_m_index'");
								$expiry_date=getdisplayexpiry($expiry_date);
								$amount=$row_s->amount;
								//$rack=0;
								$rack_id=getAfield($conn,"rack_id","godown.stock_godown_d","where stock_godown_m_index='$stock_m_index'");
								$rack_name=getAfield($conn,"rack_name","parameter.rack_details","where rack_id='$rack_id'");
								//if($cntr_stck<0)
								//$cntr_stck=0;
								$new_sr=$rate*$packet;
								  $new_sr;
							
							// $gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where product_index = $product_index and batch_id = '$batch' and  sr='$new_sr' and mrp='$mrp1'" );	
								$cgst=$row_s->cgst;
								if(!$cgst)
								$cgst=0;
								$sgst=$row_s->sgst;
								if(!$sgst)
								$sgst=0;
								$igst=$row_s->igst;
								if(!$igst)
								$igst=0;
								$ugst=$row_s->ugst;
								if(!$ugst)
								$ugst=0;
								
								$cess=$row_s->cess;
								if(!$cess)
								$cess=0;
								
								$gst_rate=$cgst+$sgst+$igst+$ugst;
								
								
								$taxable_amount=$amount;
								$tot_gst_each=$amount * $gst_rate/100;
								$tot_gst=$tot_gst+$tot_gst_each;
					
								$pay_amount=100;
								
								$loopd.=$description."|~%|~".$product_index."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$batch."|~%|~".$rack_name."|~%|~".$expiry_date."|~%|~".$mrp."|~%|~".$rate."|~%|~".$stock."|~%|~".$quantity."|~%|~".$amount."|~%|~".$stock_m_index."|~%|~".$gst_rate."|~%|~".$taxable_amount."|~%|~".$pay_amount."|~%|~".$cgst."|~%|~".$sgst."|~%|~".$igst."|~%|~".$ugst."|~%|~".$cess."|*%|*";
								//$loopd.=$description."|~%|~".$ptype."|*%|*";
							}
						}
						
					}
					
				}
				
			}
			print("$GloId|@|$loopm|@|$loopd|@|$holdstatus|@|$curnt_date");
			break;
	 	}
		
		
		default : break ;
	}		
	
	
?>
