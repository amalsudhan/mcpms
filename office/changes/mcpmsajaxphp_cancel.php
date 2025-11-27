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
		case 'Edit_counter_bill_cancel':
		 {   
			/*if($fn)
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
						$bill_date=getdisplaydate($bill_date1);
						$patient=$rows->patient;
						$doctor=$rows->doctor;
						$user=getAfield($conn,"userid","counter.counter_sales_cancel_log","where bill_index=$bill_index");
						$cancel_reason=getAfield($conn,"cancel_reason","counter.counter_sales_cancel_log","where bill_index=$bill_index");
						$bill_no_spt=explode('/',$billno);
						$counter_id=getAfield($conn,"counter_index","parameter.counter_m","where counter_id='$bill_no_spt[0]'");
						$user_name=getAfield($conn,"employeename","security.userdetails","where userid=$user");
						$loopm=$bill_index."|~%|~".$bill_no_spt[1]."|~%|~".$bill_date."|~%|~".$patient."|~%|~".$doctor."|~%|~".$amount."|~%|~".$cancel_reason."|~%|~".$user_name."|~%|~".$counter_id;
						$SQR_sub=pg_query($conn,"select * from counter.sales_d where billno='Counter1/1998254' order by bill_dep_index");
						if($SQR_sub)
						{
							while($row_s=pg_fetch_object($SQR_sub))
							{
								$product_index=$row_s->product_index;
								$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
								$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
								$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
								//$case_qty=getAfield($conn,"case_qty","parameter.product_m","where product_index='$product_index'");
								
											
								/*$quantity=$row_s->quantity;
								$batch=trim($row_s->batch_id );
								$rate=$row_s->mrp;
								$stock_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch' and sel_price='$rate'");
								$packet=getAfield($conn,"packet","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch' and sel_price='$rate'");
								$mrp2=getAfield($conn,"mrp","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch' and sel_price='$rate'");					
								//$mrp=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where stock_godown_m_index='$stock_m_index'");
								$mrp1=getAfield($conn,"mrp/packet","godown.stock_godown_m","where stock_godown_m_index = $stock_m_index " );
								$mrp=round($mrp1,2);
								$stock1=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_m_index' and counter_index='$counter_indx'");
								//$cntr_stck=get_Counter_stock_count($conn,'10784','KR0726','1.80');
								$stock=$stock1+$quantity;
								$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index='$stock_m_index'");
								$expiry_date=getdisplayexpiry($expiry_date);
								$amount=$row_s->amount;
								//$rack=0;
								//if($cntr_stck<0)
								//$cntr_stck=0;
								$new_sr=$rate*$packet;
							
								//$loopd.=$description."|~%|~".$product_index."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$batch."|~%|~".$expiry_date."|~%|~".$mrp."|~%|~".$rate."|~%|~".$quantity."|~%|~".$amount."|~%|~".$stock_m_index."|~%|~".$gst_rate."|*%|*";
								$loopd=$product_index."|~%|~".$product_index."|*%|*";
							}
						}
						
					}
					
				}
				
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}*/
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
						$bill_date=getdisplaydate($bill_date1);
						$patient=$rows->patient;
						$doctor=$rows->doctor;
						$user=getAfield($conn,"userid","counter.counter_sales_cancel_log","where bill_index=$bill_index");
						$cancel_reason=getAfield($conn,"cancel_reason","counter.counter_sales_cancel_log","where bill_index=$bill_index");
						$bill_no_spt=explode('/',$billno);
						$counter_id=getAfield($conn,"counter_index","parameter.counter_m","where counter_id='$bill_no_spt[0]'");
						$user_name=getAfield($conn,"employeename","security.userdetails","where userid=$user");
						$loopm=$bill_index."|~%|~".$bill_no_spt[1]."|~%|~".$bill_date."|~%|~".$patient."|~%|~".$doctor."|~%|~".$amount."|~%|~".$cancel_reason."|~%|~".$user_name."|~%|~".$counter_id;
						
						$SQR_sub=pg_query($conn,"select * from counter.sales_d where bill_index='$fn' order by bill_dep_index");
						if($SQR_sub)
						{
							while($row_s=pg_fetch_object($SQR_sub))
							{
								$corder_dep_index=$row_s->corder_dep_index;
								$product_index=$row_s->product_index;
								$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
								$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
								$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
								$quantity=$row_s->quantity;
								$batch=trim($row_s->batch_id );
								$rate=$row_s->mrp;
								$stock_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch' and sel_price='$rate'");
								$packet=getAfield($conn,"packet","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch' and sel_price='$rate'");
								$mrp2=getAfield($conn,"mrp","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch' and sel_price='$rate'");					
								$mrp1=getAfield($conn,"mrp/packet","godown.stock_godown_m","where stock_godown_m_index = $stock_m_index " );
								$mrp=round($mrp1,2);
								$stock1=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_m_index' and counter_index='$counter_indx'");
								$stock=$stock1+$quantity;
								$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index='$stock_m_index'");
								$expiry_date=getdisplayexpiry($expiry_date);
								$amount=$row_s->amount;
								$new_sr=$rate*$packet;
							  	$new_sr;
							 	$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where product_index = $product_index and batch_id = '$batch' and  sr='$new_sr' and mrp='$mrp2'" );	
								$loopd.=$description."|~%|~".$product_index."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$batch."|~%|~".$expiry_date."|~%|~".$mrp."|~%|~".$rate."|~%|~".$quantity."|~%|~".$amount."|~%|~".$stock_m_index."|~%|~".$gst_rate."|*%|*";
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
