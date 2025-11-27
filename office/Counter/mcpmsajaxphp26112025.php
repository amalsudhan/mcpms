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
						$loopm=$corder_index."|~%|~".$corder_id."|~%|~".$cord_dis."|~%|~".$app_status."|~%|~".$curnt_date;
						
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
								$batch=trim($row_s->batch);
								$rate=getAfield($conn,"sel_price","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch'");
								$stock_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch' and sel_price='$rate'");
								$stock=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_m_index' and counter_index=$counter_indx");
								//$cntr_stck=get_Counter_stock_count($conn,'10784','KR0726','1.80');
								//if($cntr_stck<0)
								//$cntr_stck=0;
								$loopd.=$description."|~%|~".$comp_id."|~%|~".$ptype."|~%|~".$batch."|~%|~".$case_qty."|~%|~".$quantity."|~%|~".$corder_dep_index."|~%|~".$product_index."|~%|~".$stock_m_index."|*%|*";
							}
						}
						
					}
					
				}
				
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		case 'Edit_counter_auto_order':
		 {   
			if($fn)
			{ 
				
				$SQR=pg_query($conn,"select * from counter.counter_order_m where corder_index='$fn' and autopostatus=1");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$corder_index=$rows->corder_index;
						$corder_id=$rows->corder_id;
						$corder_date=$rows->corder_date;
						$cord_dis=getdisplaydate($corder_date);
						$app_status=$rows->app_status;
						$loopm=$corder_index."|~%|~".$corder_id."|~%|~".$cord_dis."|~%|~".$app_status."|~%|~".$curdate;
						
						$SQR_sub=pg_query($conn,"select * from counter.counter_order_d where corder_index='$fn' and (autopostatus=1 or autopostatus=0) order by corder_dep_index");
						if($SQR_sub)
						{
							while($row_s=pg_fetch_object($SQR_sub))
							{
								$corder_dep_index=$row_s->corder_dep_index;
								$product_index=$row_s->product_index;
								$CounterStock=get_Counter_stock_new($conn,$product_index,$counter_indx);
								
								$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
								$reorder_counter=getAfield($conn,"reorder_counter","parameter.product_m","where product_index='$product_index'");
								$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
								$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
								$case_qty=getAfield($conn,"case_qty","parameter.product_m","where product_index='$product_index'");
								
								$quantity=$row_s->qty_ordered;
								$batch=$row_s->batch;
								$rate=getAfield($conn,"sel_price","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch'");
							   	$stock_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch' and sel_price='$rate'");
								
								$stock=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_m_index' and counter_index=$counter_indx");
								//$cntr_stck=get_Counter_stock_count($conn,'10784','KR0726','1.80');
								//if($cntr_stck<0)
								//$cntr_stck=0;
								$loopd.=$description."|~%|~".$comp_id."|~%|~".$ptype."|~%|~".$batch."|~%|~".$case_qty."|~%|~".$quantity."|~%|~".$corder_dep_index."|~%|~".$product_index."|~%|~".$CounterStock."|~%|~".$reorder_counter."|*%|*";
							//$loopd.=123;//$cord.$comp_id."|~%|~".$ptype."|~%|~".$batch."|~%|~".$case_qty."|~%|~".$quantity."|~%|~".$corder_dep_index."|~%|~".$product_index."|~%|~".$CounterStock."|~%|~".$reorder_counter."|*%|*";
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
						$prdct_date=$rows->prdct_date;
						if($prdct_date) $prdct_date_dis=getdisplaydate($prdct_date);
					}
					$loop=$new_product_index."|~%|~".$description."|~%|~".$ptype."|~%|~".$prdct_date_dis;
					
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
					
					$SQR=pg_query($conn,"select * from godown.counter_issue_m where counter_index=$counter_indx and status='P' and app_status=3  and issue_date >='2021-10-01' order by issue_index desc");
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
					$SQR=pg_query($conn,"select * from counter.counter_transfer_m where cto_index=$counter_indx and status='P' and app_status=3 and transfer_date>='2021-10-01'");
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
					//$SQR=pg_query($conn,"select * from godown.counter_issue_d where issue_index=$issueindx and qty_issued>0 order by issue_dep_index");
					$SQR=pg_query($conn,"select product_index,
case when product_index is not null then (select description from parameter.product_m as a where a.product_index=godown.counter_issue_d.product_index) end as product,
case when product_index is not null then  (select ptype from parameter.product_m as a where a.product_index=godown.counter_issue_d.product_index) end as ptype,
issue_dep_index,issue_index,issue_id,product_id,batch_id,expiry_date,sr,qty_issued,created
from godown.counter_issue_d where issue_index=$issueindx and qty_issued>0 order by 
product asc");
					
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
							//$rack_id=getAfield($conn,"max(rack_id)","counter.counter_receipt_d","where product_index=$product_index and batch_id='$batch_id' and sr='$sr'");
							$rack_id=getAfield($conn,"rack_id","parameter.rack_details","where comp_id='$comp_id' and counter_index='$counter_indx'");
							$rack_name=getAfield($conn,"rack_name","parameter.rack_details","where comp_id='$comp_id' and counter_index='$counter_indx'");
							//$rack_id=getAfield($conn,"rack_id",")
							if(!$rack_id) $rack_id=0;
							$loop.=$issue_dep_index."|~%|~".$description."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$qty_ordered."|~%|~".$batch_id."|~%|~".$dis_expire."|~%|~".$sr."|~%|~".$qty_issued."|~%|~".$product_id."|~%|~".$rack_id."|~%|~".$rack_name."|*%|*";
							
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
									$dis_expire=getdisplayexpiry($expiry_date);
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
							
							$loopm=$transfer_index."|~%|~".$transfer_id."|~%|~".$dis_tra_dat."|~%|~".$cto_index."|~%|~".$remarks."|~%|~".$app_status."|~%|~".$curnt_date;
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
									$batch_id=trim($row_s->batch_id);
									$expiry_date=$row_s->expiry_date;
									$dis_expire=getdisplayexpiry($expiry_date);
									$srnew=$row_s->sr;
									$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id' and sel_price='$srnew'");
									$stock=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index =$stock_godown_m_index and counter_index=$counter_indx");
									$qty_transferred=$row_s->qty_transferred;
									//$stock=$stock_godown_m_index;
									if($app_status==1 || $app_status==2)
									{
									 $stock=$stock;
									}
									else
									{
									  $stock=$stock+$qty_transferred;
									}
									//if($app_status) $stock=$stock+$qty_transferred;
									//else
									//$stock=$stock;
									$loopd.=$description."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$batch_id."|~%|~".$dis_expire."|~%|~".$srnew."|~%|~".$stock."|~%|~".$qty_transferred."|~%|~".$transfer_dep_index."|~%|~".$product_index."|*%|*";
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
