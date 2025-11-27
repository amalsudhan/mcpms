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
		case 'Edit_counter_order':
		 {   
			if($fn)
			{ 
				
				$SQR=pg_query($conn,"select * from counter.counter_order_m where corder_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$corder_index=$rows->corder_index;
						$corder_id=$rows->corder_id;
						$corder_date=$rows->corder_date;
						$cord_dis=getdisplaydate($corder_date);
						$app_status=$rows->app_status;
						$loopm=$corder_index."|~%|~".$corder_id."|~%|~".$cord_dis."|~%|~".$app_status;
						
						$SQR_sub=pg_query($conn,"select * from counter.counter_order_d where corder_index='$fn' order by corder_dep_index");
						if($SQR_sub)
						{
							while($row_s=pg_fetch_object($SQR_sub))
							{
								$corder_dep_index=$row_s->corder_dep_index;
								$product_index=$row_s->product_index;
								$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
								$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
								$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
								$case_qty=getAfield($conn,"case_qty","parameter.product_m","where product_index='$product_index'");
								
								$quantity=$row_s->qty_ordered;
								$batch=$row_s->batch;
								$rate=getAfield($conn,"sel_price","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch'");
								$stock_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch' and sel_price='$rate'");
								$stock=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_m_index' and counter_index='$counter_indx'");
								//$cntr_stck=get_Counter_stock_count($conn,'10784','KR0726','1.80');
								//if($cntr_stck<0)
								//$cntr_stck=0;
								$loopd.=$description."|~%|~".$comp_id."|~%|~".$ptype."|~%|~".$batch."|~%|~".$case_qty."|~%|~".$quantity."|~%|~".$corder_dep_index."|*%|*";
							}
						}
						
					}
					
				}
				
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		case 'Edit_counter_sale':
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
						$department=$rows->department;
						$billholdstatus=$rows->counter_sale_holdstatus;
						$taxable_amount=getAfield($conn,"sum(amount)","counter.sales_d","where bill_index in (select bill_index from counter.sales_m where bill_index=$bill_index)");					
						$loopm=$bill_index."|~%|~".$billno."|~%|~".$bill_date."|~%|~".$patient."|~%|~".$doctor."|~%|~".$amount."|~%|~".$billholdstatus."|~%|~".$curnt_date."|~%|~".$department."|~%|~".$taxable_amount."|~%|~".$cess_total;
						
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
								//$case_qty=getAfield($conn,"case_qty","parameter.product_m","where product_index='$product_index'");
								
											
								$quantity=$row_s->quantity;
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
								if($billholdstatus==0 || !$billholdstatus)
								{
								 $stock=$stock1+$quantity;
								}
								else
								{
								 $stock=$stock1;
								}
								//$stock=$stock1+$quantity;
								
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
							 	//$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where product_index = $product_index and batch_id = '$batch' and  sr='$new_sr' and mrp='$mrp2'" );	
															
								$loopd.=$description."|~%|~".$product_index."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$batch."|~%|~".$rack_name."|~%|~".$expiry_date."|~%|~".$mrp."|~%|~".$rate."|~%|~".$stock."|~%|~".$quantity."|~%|~".$amount."|~%|~".$stock_m_index."|~%|~".$gst_rate."|~%|~".$cgst."|~%|~".$sgst."|~%|~".$igst."|~%|~".$ugst."|~%|~".$cess."|*%|*";
								//$loopd.=$description."|~%|~".$ptype."|*%|*";
							}
						}
						
					}
					
				}
				
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		case 'Search_text':
		 {   
			if($fn)
			{
				$serch=explode('~',$fn); 
				$strup = strtoupper($serch[1]);
				$strlw = strtolower($serch[1]);
				$strfir = ucfirst($serch[1]);
				$curnt_date=date('d/m/Y');
				$db_cur=getdbdate($curnt_date);
				if($serch[0]==1 && $serch[1])
				{
					
					$SQR=pg_query($conn,"select description,prd.product_index from parameter.product_m as prd join
					godown.stock_godown_m as godow
					on prd.product_index=godow.product_index where prd.description like '$strup%' or prd.description like '$strlw%' or prd.description like '$strfir%' and godow.expiry_date>'$db_cur' order by description");
				}
				else
				if($serch[0]==2 && $serch[1])
				{
					$SQR=pg_query($conn,"select description,prd.product_index from parameter.product_m as prd join
					godown.stock_godown_m as godow
					on prd.product_index=godow.product_index where prd.ptype like '$strup%' or prd.ptype like '$strlw%' or prd.ptype like '$strfir%' and godow.expiry_date>'$db_cur' order by description");
				}
				else
				if($serch[0]==3 && $serch[1])
				{
					$SQR=pg_query($conn,"select description,prd.product_index from parameter.product_m as prd join
					godown.stock_godown_m as godow
					on prd.product_index=godow.product_index where prd.comp_id like '$strup%' or prd.comp_id like '$strlw%' or prd.comp_id like '$strfir%' and godow.expiry_date>'$db_cur' order by description");
				}
				else
				if($serch[0]==4 && $serch[1])
				{
					$SQR=pg_query($conn,"select description,prd.product_index from parameter.product_m as prd join
					godown.stock_godown_m as godow
					on prd.product_index=godow.product_index where prd.chemical_name like '$strup%' or prd.chemical_name like '$strlw%' or prd.chemical_name like '$strfir%' and godow.expiry_date>'$db_cur' order by description");
				}
				if($SQR)
				{
					while($rows=pg_fetch_object($SQR))
					{
						$description=$rows->description;
						$product_index=$rows->product_index;
						$loop.=$product_index."|~%|~";
					}
					
				}
				
			}
			print("$GloId|@|$loop");
			break;
	 	}
		
		case 'Edit_customer':
		 {   
			if($fn)
			{
				
				
				$SQR=pg_query($conn,"select * from parameter.lp_customer_m where customer_index='$fn'");
				
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$customer_index=$rows->customer_index;
						$customer_id=$rows->customer_id;
						$cname=$rows->cname;
						$address=$rows->address;
						$phone=$rows->phone;
						
					}
					$loop=$customer_index."|~%|~".$customer_id."|~%|~".$cname."|~%|~".$address."|~%|~".$phone;
					
				}
				
			}
			print("$GloId|@|$loop");
			break;
	 	}
		
		
		case 'Edit_new_prdct':
		 {   
			if($fn)
			{
				
				
				$SQR=pg_query($conn,"select * from parameter.newproducts where new_product_index='$fn'");
				
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$new_product_index=$rows->new_product_index;
						$description=$rows->description;
						$ptype=$rows->ptype;
						
						
					}
					$loop=$new_product_index."|~%|~".$description."|~%|~".$ptype;
					
				}
				
			}
			print("$GloId|@|$loop");
			break;
	 	}
		
		
		case 'Load_issue':
		 {   
			if($fn)
			{
				
				if($fn==1)
				{
					
					$SQR=pg_query($conn,"select * from godown.counter_issue_m where counter_index=$counter_indx and status='P' and app_status=3 order by issue_index desc");
					if($SQR)
					{
						while($rows=pg_fetch_object($SQR))
						{
							$issue_index=$rows->issue_index;
							$issue_id=$rows->issue_id;
							$issue_date=getdisplaydate($rows->issue_date);
							$newissueid=$issue_id." ".$issue_date;
							
							$loop.=$issue_index."|~%|~".$newissueid."|*%|*";
							
						}
						
					}
				}
				else
				if($fn==2)
				{
					//echo $sql="select * from counter.counter_transfer_m where cto_index=$counter_indx and status='P' and app_status=3";
					$SQR=pg_query($conn,"select * from counter.counter_transfer_m where cto_index=$counter_indx and status='P' and app_status=3");
					if($SQR)
					{
						while($rows=pg_fetch_object($SQR))
						{
							$transfer_index=$rows->transfer_index;
							$transfer_id=$rows->transfer_id;
							$transfer_date=getdisplaydate($rows->transfer_date);
							$newtransid=$transfer_id." ".$transfer_date;
							
							$loop.=$transfer_index."|~%|~".$newtransid."|*%|*";
							
						}
						
					}
				}
				
			}
			print("$GloId|@|$loop");
			break;
	 	}
		
		
		case 'Load_prdct_detail':
		 {  
		 	
			if($fn)
			{
				$serch=explode('~',$fn);
				$selected=$serch[0];
				$issueindx=$serch[1];
				if($selected==1)
				{
					$SQR=pg_query($conn,"select * from godown.counter_issue_d where issue_index=$issueindx and qty_issued>0 order by issue_dep_index");
					
					if($SQR)
					{
						while($rows=pg_fetch_object($SQR))
						{
							$issue_dep_index=$rows->issue_dep_index;
							$product_index=$rows->product_index;
							$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
							$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
							$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
							$corder_index=getAfield($conn,"corder_index","godown.counter_issue_m","where issue_index='$issueindx'");
							$qty_ordered=getAfield($conn,"qty_ordered","counter.counter_order_d","where corder_index='$corder_index' and product_index=$product_index");
							
							
							$batch_id=$rows->batch_id;
							$expiry_date=$rows->expiry_date;
							$dis_expire=getdisplayexpiry($expiry_date);
							$sr=$rows->sr;
							$qty_issued=$rows->qty_issued;
							$product_id=$rows->product_id;
							$rack_id=getAfield($conn,"max(rack_id)","counter.counter_receipt_d","where product_index=$product_index and batch_id='$batch_id' and sr='$sr'");
							//$rack_id=getAfield($conn,"rack_id",")
							if(!$rack_id) $rack_id=0;
							$loop.=$issue_dep_index."|~%|~".$description."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$qty_ordered."|~%|~".$batch_id."|~%|~".$dis_expire."|~%|~".$sr."|~%|~".$qty_issued."|~%|~".$product_id."|~%|~".$rack_id."|*%|*";
							
						}
						
						
					}
				}
				else
				if($selected==2)
				{
					$SQR=pg_query($conn,"select * from counter.counter_transfer_d where transfer_index=$issueindx order by transfer_dep_index");
					
					if($SQR)
					{
						while($rows=pg_fetch_object($SQR))
						{
							$transfer_dep_index=$rows->transfer_dep_index;
							$product_index=$rows->product_index;
							$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
							$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
							$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
							//$corder_index=getAfield($conn,"corder_index","godown.counter_issue_m","where issue_index='$issueindx'");
							//$qty_ordered=getAfield($conn,"qty_ordered","counter.counter_order_d","where corder_index='$corder_index' and product_index=$product_index");
							$batch_id=$rows->batch_id;
							$expiry_date=$rows->expiry_date;
							$dis_expire=getdisplayexpiry($expiry_date);
							$sr=$rows->sr;
							$qty_transferred=$rows->qty_transferred;
							$product_id=$rows->product_id;
							$rack_id=getAfield($conn,"max(rack_id)","counter.counter_receipt_d","where product_index=$product_index and batch_id='$batch_id' and sr='$sr'");
							//$rack_id=getAfield($conn,"rack_id",")
							if(!$rack_id) $rack_id=0;
							
							$loop.=$issue_dep_index."|~%|~".$description."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$qty_ordered."|~%|~".$batch_id."|~%|~".$dis_expire."|~%|~".$sr."|~%|~".$qty_transferred."|~%|~".$product_id."|~%|~".$rack_id."|*%|*";
							
						}
						
						
					}
				}
				
			}
			print("$GloId|@|$loop");
			break;
	 	}
		
		case 'Edit_recipt_reg':
		 {  
		 	
			if($fn)
			{
				$SQR=pg_query($conn,"select * from counter.counter_receipt_m where creceipt_index=$fn");
					
					if($SQR)
					{
						if($rows=pg_fetch_object($SQR))
						{
							$creceipt_index=$rows->creceipt_index;
							$creceipt_id=$rows->creceipt_id;
							$creceipt_date=$rows->creceipt_date;
							$dis_res_dat=getdisplaydate($creceipt_date);
							$corder_index=$rows->corder_index;
							$corder_id=$rows->corder_id;
							$loopm=$creceipt_index."|~%|~".$creceipt_id."|~%|~".$dis_res_dat."|~%|~".$corder_index."|~%|~".$corder_id;
							$SQR_sub=pg_query($conn,"select * from counter.counter_receipt_d where creceipt_index='$fn' order by creceipt_dep_index");
							if($SQR_sub)
							{
								while($row_s=pg_fetch_object($SQR_sub))
								{
									$creceipt_dep_index=$row_s->creceipt_dep_index;
									$rack_id=$row_s->rack_id;
									//$rack_name=getAfield($conn,"rack_name","parameter.rack_details","where rack_id='$rack_id' and counter_index='$counter_indx'");
									$product_index=$row_s->product_index;
									$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
									$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
									$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
									$order_index=getAfield($conn,"corder_index","godown.counter_issue_m","where issue_id='$corder_id'");
									if($order_index)
									$qty_ordered=getAfield($conn,"qty_ordered","counter.counter_order_d","where corder_index='$order_index' and product_index=$product_index");
							
									$batch_id=$row_s->batch_id;
									$expiry_date=$row_s->expiry_date;
									$dis_expire=getdisplaydate($expiry_date);
									$sr=$row_s->sr;
									$qty_received=$row_s->qty_received;
									$loopd.=$description."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$qty_ordered."|~%|~".$batch_id."|~%|~".$dis_expire."|~%|~".$sr."|~%|~".$qty_received."|~%|~".$rack_id."|*%|*";
								}
							}
							if($qty_ordered)
								$from=1;
							else
								$from=2;
						}
						
						
					}
				
				
			}
			print("$GloId|@|$loopm|@|$loopd|@|$from");
			break;
	 	}
		
		case 'Edit_transfrnote':
		 {  
		 	
			if($fn)
			{
				$SQR=pg_query($conn,"select * from counter.counter_transfer_m where transfer_index=$fn");
					
					if($SQR)
					{
						if($rows=pg_fetch_object($SQR))
						{
							$transfer_index=$rows->transfer_index;
							$transfer_id=$rows->transfer_id;
							$transfer_date=$rows->transfer_date;
							$dis_tra_dat=getdisplaydate($transfer_date);
							$cto_index=$rows->cto_index;
							$remarks=$rows->remarks;
							$app_status=$rows->app_status;
							
							$loopm=$transfer_index."|~%|~".$transfer_id."|~%|~".$dis_tra_dat."|~%|~".$cto_index."|~%|~".$remarks."|~%|~".$app_status;
							$SQR_sub=pg_query($conn,"select * from counter.counter_transfer_d where transfer_index='$fn' order by transfer_dep_index");
							if($SQR_sub)
							{
								while($row_s=pg_fetch_object($SQR_sub))
								{
									$transfer_dep_index=$row_s->transfer_dep_index;
									$product_index=$row_s->product_index;
									$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
									$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
									$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
									$batch_id=$row_s->batch_id;
									$expiry_date=$row_s->expiry_date;
									$dis_expire=getdisplaydate($expiry_date);
									$sr=$row_s->sr;
									$qty_transferred=$row_s->qty_transferred;
									$loopd.=$description."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$batch_id."|~%|~".$dis_expire."|~%|~".$sr."|~%|~".$qty_transferred."|~%|~".$transfer_dep_index."|*%|*";
								}
							}
							
						}
						
						
					}
				
				
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		case 'Search_text_res':
		 {   
			if($fn)
			{
				$serch=explode('~',$fn); 
				$strup = strtoupper($serch[1]);
				$strlw = strtolower($serch[1]);
				$strfir = ucfirst($serch[1]);
				$curnt_date=date('d/m/Y');
				$db_cur=getdbdate($curnt_date);
				if($serch[0]==1 && $serch[1])
				{
					$SQR=pg_query($conn,"select * from counter.counter_receipt_d as res 
					join parameter.product_m as prd
					on res.product_index=prd.product_index
					where res.expiry_date>='$db_cur' and (prd.description like '$strup%' or prd.description like '$strlw%' or prd.description like '$strfir%') and
					res.creceipt_index IN(select creceipt_index from counter.counter_receipt_m where counter_index='$counter_indx' ) order by prd.description");
				}
				else
				if($serch[0]==2 && $serch[1])
				{
					$SQR=pg_query($conn,"select * from counter.counter_receipt_d as res 
					join parameter.product_m as prd
					on res.product_index=prd.product_index
					where res.expiry_date>='$db_cur' and (prd.ptype like '$strup%' or prd.ptype like '$strlw%' or prd.ptype like '$strfir%') and
					res.creceipt_index IN(select creceipt_index from counter.counter_receipt_m where counter_index='$counter_indx' ) order by prd.ptype");
				}
				else
				if($serch[0]==3 && $serch[1])
				{
					$SQR=pg_query($conn,"select * from counter.counter_receipt_d as res 
					join parameter.product_m as prd
					on res.product_index=prd.product_index
					where res.expiry_date>='$db_cur' and (prd.comp_id like '$strup%' or prd.comp_id like '$strlw%' or prd.comp_id like '$strfir%') and
					res.creceipt_index IN(select creceipt_index from counter.counter_receipt_m where counter_index='$counter_indx' ) order by prd.comp_id");
				}
				else
				if($serch[0]==4 && $serch[1])
				{
					$SQR=pg_query($conn,"select * from counter.counter_receipt_d as res 
					join parameter.product_m as prd
					on res.product_index=prd.product_index
					where res.expiry_date>='$db_cur' and (prd.description like '$strup%' or prd.description like '$strlw%' or prd.description like '$strfir%') and
					res.creceipt_index IN(select creceipt_index from counter.counter_receipt_m where counter_index='$counter_indx' ) order by prd.description");
				}
				if($SQR)
				{
					while($rows=pg_fetch_object($SQR))
					{
						$description=$rows->description;
						$product_index=$rows->product_index;
						$loop.=$product_index."|~%|~";
					}
					
				}
				
			}
			print("$GloId|@|$loop");
			break;
	 	}
		
		case 'Search_text_expirc':
		 {   
			if($fn)
			{
				$serch=explode('~',$fn); 
				$strup = strtoupper($serch[1]);
				$strlw = strtolower($serch[1]);
				$strfir = ucfirst($serch[1]);
				$curnt_date=date('d/m/Y');
				$db_cur=getdbdate($curnt_date);
				if($serch[0]==1 && $serch[1])
				{
					$s="select description,product_index from parameter.product_m where product_index IN
					(select product_index from godown.stock_godown_m where stock_godown_m_index IN
								  (select stock_godown_m_index from godown.stock_godown_d where counter_quantity>0 and counter_index='$counter_indx')) and (description like '$strup%' or description like '$strlw%' or description like '$strfir%') order by description";
					 $SQR=pg_query($conn,"select description,product_index from parameter.product_m where product_index IN
					(select product_index from godown.stock_godown_m where stock_godown_m_index IN
								  (select stock_godown_m_index from godown.stock_godown_d where counter_quantity>0 and counter_index='$counter_indx')) and (description like '$strup%' or description like '$strlw%' or description like '$strfir%') order by description");
				}
				else
				if($serch[0]==2 && $serch[1])
				{
					$SQR=pg_query($conn,"select description,prd.product_index from parameter.product_m as prd join
					godown.stock_godown_m as godow
					on prd.product_index=godow.product_index where prd.ptype like '$strup%' or prd.ptype like '$strlw%' or prd.ptype like '$strfir%' and godow.expiry_date>'$db_cur' order by description");
				}
				else
				if($serch[0]==3 && $serch[1])
				{
					$SQR=pg_query($conn,"select description,prd.product_index from parameter.product_m as prd join
					godown.stock_godown_m as godow
					on prd.product_index=godow.product_index where prd.comp_id like '$strup%' or prd.comp_id like '$strlw%' or prd.comp_id like '$strfir%' and godow.expiry_date>'$db_cur' order by description");
				}
				else
				if($serch[0]==4 && $serch[1])
				{
					$SQR=pg_query($conn,"select description,prd.product_index from parameter.product_m as prd join
					godown.stock_godown_m as godow
					on prd.product_index=godow.product_index where prd.chemical_name like '$strup%' or prd.chemical_name like '$strlw%' or prd.chemical_name like '$strfir%' and godow.expiry_date>'$db_cur' order by description");
				}
				if($SQR)
				{
					while($rows=pg_fetch_object($SQR))
					{
						$description=$rows->description;
						$product_index=$rows->product_index;
						$loop.=$product_index."|~%|~";
					}
					
				}
				
			}
			print("$GloId|@|$loop");
			break;
	 	}
		
		default : break ;
	}		
	
	
?>
