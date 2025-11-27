<?php
if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	

	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	$CurDatedb=date('Y-m-d');
	//$counter_index = $_SESSION['counter_id'];
	//if(!$counter_index) $counter_index =8;
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_index=$_SESSION['counter_id'];
	}
	if($counter_index)
	$counter_index=$counter_index;
	else
	$counter_index=8;
	switch($GloId)
	{
		
		case 'Load_product':
		 {   
			if($fn)
			{ 
					/*$qry_pro=" SELECT a.product_index from godown.stock_godown_m as a,godown.stock_godown_d as b,parameter.product_m as 
					c where a.stock_godown_m_index=b.stock_godown_m_index and a.product_index=c.product_index 
					and a.product_index not in(select product_index from counter.counter_order_d where autopostatus=1)  and 
					 b.counter_index=$counter_index and c.comp_index=$fn group by a.product_index order by a.product_index asc";*/
					/* $qry_pro="SELECT a.product_index from godown.stock_godown_m as a,godown.stock_godown_d as b,parameter.product_m as 
					c where a.stock_godown_m_index=b.stock_godown_m_index and a.product_index=c.product_index 
					and a.product_index not in(select product_index from counter.counter_order_d where autopostatus=1 and 
					corder_index in (select corder_index from counter.counter_order_m where counter_index=$counter_index))  
					and c.comp_index=$fn group by a.product_index order by a.product_index";*/
					
					/*$qry_pro="SELECT a.product_index from godown.stock_godown_m as a,godown.stock_godown_d as b,parameter.product_m as 
					c where a.product_index=c.product_index 
					and a.product_index not in(select product_index from counter.counter_order_d where autopostatus=1 and 
					corder_index in (select corder_index from counter.counter_order_m where counter_index=$counter_index))  
					and c.comp_index=$fn group by a.product_index order by a.product_index";*/
					
					$qry_pro=" select product_index,description from parameter.product_m where
								product_index is not null and  
								product_index not in(select product_index from counter.counter_order_d where autopostatus=1 and 
								corder_index in (select corder_index from counter.counter_order_m where counter_index=$counter_index))  
								and comp_index=$fn order by description";
					
					
					 $sql_pro=pg_query($conn,$qry_pro);
					  $numRows=pg_num_rows($sql_pro);
					 if($numRows)
					 {
					while($prodct=pg_fetch_object($sql_pro))
					{
					 $product_index=$prodct->product_index;
					 $description=$prodct->description;
					
					$CounterStock=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d"," where counter_index='$counter_index' and stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index)");
					if($CounterStock<0 || !$CounterStock) $CounterStock=0;
					$reorder_level=getAfield($conn,"reorder_level","parameter.reorder_level"," where counter_index='$counter_index' and product_id in (select product_id from parameter.product_m where product_index=$product_index)");

					if($reorder_level > $CounterStock)
				   {
			
						 $SelQ="select description,ptype,comp_id,case_qty from parameter.product_m where product_index=$product_index group by product_index order by description asc";
						  $ExcQ=pg_query($conn,$SelQ);
						  $Res=pg_fetch_object($ExcQ);
						 $description=trim($Res->description);
						  $company=trim($Res->comp_id);
						  $ptype=$Res->ptype;
						  $case_qty=$Res->case_qty;
						  $MaxExpQ="select max(expiry_date) as expdate from godown.stock_godown_m where product_index=$product_index group by product_index";
						  $ExcQ=pg_query($conn,$MaxExpQ);
						  $ExpRows=pg_fetch_object($ExcQ);
						  $Expdatedb=$ExpRows->expdate;
						  if($Expdatedb)
						  $batch=trim(getAfield($conn,"batch_id","godown.stock_godown_m","where product_index=$product_index and expiry_date='$Expdatedb'"));
						 $Qty=$reorder_level;
						 
						 $corder_index=trim(getAfield($conn,"corder_index","counter.counter_order_m","where  counter_index=$counter_index and autopostatus='1'  and app_status=3 and corder_id in
											(select corder_id from counter.counter_order_d where product_index='$product_index' )order by corder_date desc limit 1"));
			
						 if($corder_index)
							{
							$qry_pro1="select creceipt_index from counter.counter_receipt_d where product_index='$product_index' and creceipt_index in
											(select creceipt_index from counter.counter_receipt_m  where counter_index=$counter_index and corder_index in 
											( select issue_index from godown.counter_issue_m where counter_index=$counter_index and app_status=3 and status='C' and corder_index=$corder_index 
											and issue_index in(select issue_index from godown.counter_issue_d where product_index='$product_index')
											)and  receiptid is not null )";
							$qry_del_count="select count(*) as delete_count from counter.counter_order_d where corder_index=$corder_index and product_index='$product_index' and delete_flag=1 and autopostatus=0";
									
							}
							
							$sql_pro1=pg_query($conn,$qry_pro1);
						 	$numRow1=pg_num_rows($sql_pro1);
							
							$res_del_count=pg_query($conn,$qry_del_count);
						    $Rows=pg_fetch_object($res_del_count);
						    $del_count=$Rows->delete_count;
						 
						  if($numRow1>0)   // || !$corder_index 
						 {
						  $data.='|*%|*'.$product_index."|~%|~".$description."|~%|~".$company."|~%|~".$reorder_level."|~%|~".$CounterStock."|~%|~".$ptype."|~%|~".$batch."|~%|~".$case_qty."|~%|~".$Qty."|~%|~".$Qty;
						 }
						 else if(!$corder_index)
						 {
						  $data.='|*%|*'.$product_index."|~%|~".$description."|~%|~".$company."|~%|~".$reorder_level."|~%|~".$CounterStock."|~%|~".$ptype."|~%|~".$batch."|~%|~".$case_qty."|~%|~".$Qty."|~%|~".$Qty;
						 }
						 else if($del_count>0)
						 {
						  $data.='|*%|*'.$product_index."|~%|~".$description."|~%|~".$company."|~%|~".$reorder_level."|~%|~".$CounterStock."|~%|~".$ptype."|~%|~".$batch."|~%|~".$case_qty."|~%|~".$Qty."|~%|~".$Qty;
						 }
					}
					
					 }////while($prodct=pg_fetch_array($ExcQ))
					}//if($NumRows>
					
			}
			print("$GloId|@|$data"); 
			//print("$GloId|@|$qry_pro");
			break;
	 	}
		
		case 'Edit_order':
		 {   
			if($fn)
			{ 
				
				$SQR=pg_query($conn,"select * from godown.godown_order_m where order_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$order_index_m=$rows->order_index;
						$order_id=$rows->order_id;
						$supplier_index=$rows->supplier_index;
						if($supplier_index)
						{
						$sup_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$supplier_index");
							$order_index=getAfield($conn,"max(order_index)","godown.godown_order_m","where supplier_index=$supplier_index and app_status='3'");
							if($order_index)
							{
								$ord_qry="select * from godown.godown_order_m where order_index='$order_index'";
								$sql_ord=pg_query($conn,$ord_qry);
								if($previc=pg_fetch_object($sql_ord))
								{
									$order_id_up=$previc->order_id;
									$ord_date_up=$previc->ord_date;
									$dis_order_up=getdisplaydate($ord_date_up);
									$status=$previc->status;
									$order_sum=getAfield($conn,"count(order_dep_index)","godown.godown_order_d","where order_index=$order_index");
									$receive_sum=getAfield($conn,"count(invoice_dep_index)","godown.purchase_invoice_d","where order_index=$order_index");
									$invoice_index=getAfield($conn,"invoice_index","godown.purchase_invoice_d","where order_index=$order_index");
									if($invoice_index)
									{
										$invoice_date=getAfield($conn,"invoice_date","godown.purchase_invoice_m","where invoice_index=$invoice_index");
										$reciv_date=getdisplaydate($invoice_date);
										$invoiceno=getAfield($conn,"invoiceno","godown.purchase_invoice_m","where invoice_index=$invoice_index");
									}
									if(!invoice_date)
										$reciv_date="Nill";
									if(!$invoiceno)
										$invoiceno="Nill";
									if($order_sum>$receive_sum && $receive_sum!=0)
										$status="Partialy Delivered";
								}
								$order=$order_id_up."|~%|~".$dis_order_up."|~%|~".$order_sum."|~%|~".$receive_sum."|~%|~".$reciv_date."|~%|~".$status."|~%|~".$invoiceno."|~%|~".$sup_name  ;
							}
						
						}
						$sup_id=getAfield($conn,"sup_id","parameter.supplier_m","where sup_index=$supplier_index");
						$intend_date=$rows->intend_date;
						$intnd_dis=getdisplaydate($intend_date);
						$status=$rows->status;
						$ord_date=$rows->ord_date;
						$ord_dis=getdisplaydate($ord_date);
						$app_status=$rows->app_status;
						$order_ind_inv=getAfield($conn,"count(orderno)","godown.purchase_invoice_d","where order_index=$order_index");
						$loopm=$order_index_m."|~%|~".$order_id."|~%|~".$sup_id."|~%|~".$intnd_dis."|~%|~".$status."|~%|~".$app_status."|~%|~".$ord_dis."|~%|~".$order_ind_inv."|~%|~".$sup_name;
						
						/*if($supplier_index)
						{
							$qry_pro="select product_index,description,suppl.comp_index from parameter.product_m as prod 
							join parameter.supplier_d as suppl on prod.comp_index=suppl.comp_index where sup_index='$supplier_index' order by description";
							$sql_pro=pg_query($conn,$qry_pro);
							while($prodct=pg_fetch_object($sql_pro))
							{
								$product_index=$prodct->product_index;
								$description=$prodct->description;
								$comp_index=$prodct->comp_index;
								$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
								$product_display=$description."(Company :".$company.")";
								
								$data.='|*%|*'.$product_index."|~%|~".$product_display;
								
								
							}
						}*/
						if($order_index_m)
						{
							$product_index=getAfield($conn,"product_index","godown.godown_order_d","where order_index='$order_index_m'");
							$qry_pro="select description,ptype,comp_id from parameter.product_m where product_index='$product_index'";
							$sql_pro=pg_query($conn,$qry_pro);
							while($prodct=pg_fetch_object($sql_pro))
							{
								$product_index=$prodct->product_index;
								$description=$prodct->description;
								$company=$prodct->comp_id;
								//$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
								$product_display=$description."(Company :".$company.")";
								$data.='|*%|*'.$product_index."|~%|~".$product_display;
								
								
							}
							
						}
						$SQR_sub=pg_query($conn,"select * from godown.godown_order_d where order_index='$fn' order by order_dep_index");
						if($SQR_sub)
						{
							while($row_s=pg_fetch_object($SQR_sub))
							{
								$order_dep_index=$row_s->order_dep_index;
								$product_index=$row_s->product_index;
								$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
								$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
								$company=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
								$case_qty=getAfield($conn,"case_qty","parameter.product_m","where product_index='$product_index'");
								//$product_display=$description."(Company :".$company.")";
								$product_display=$description.",".$product_index.",".$ptype."(Company :".$company.")";
								$quantity=$row_s->quantity;
								$boxes=$quantity/$case_qty;
								$required=$row_s->required;
								$avg=$row_s->avg;
								$stock=$row_s->stock;
								$invoiceno=$row_s->invoiceno;
								$invoice_date=$row_s->invoice_date;
								if($invoice_date)
									$dis_invoice=getdisplaydate($invoice_date);
								$lp_qty=$row_s->lp_qty;
								$avgcr=$row_s->avgcr;
								//$cstock=get_Counter_stock($conn,$product_index);
								$cstock=$row_s->counter_stock;
								$air_stock=get_air_stock($product_index);
								if($air_stock<0)
								$air_stock=0;
								$loopd.=$product_index."|~%|~".$quantity."|~%|~".$required."|~%|~".$avg."|~%|~".$stock."|~%|~".$invoiceno."|~%|~".$dis_invoice."|~%|~".$lp_qty."|~%|~".$avgcr."|~%|~".$cstock."|~%|~".$ptype."|~%|~".$case_qty."|~%|~".$boxes."|~%|~".$order_dep_index."|~%|~".$product_display."|*%|*";
							}
						}
						
					}
					
				}
				
			}
			print("$GloId|@|$loopm|@|$loopd|@|$data|@|$order");
			break;
	 	}
		
		
		case 'Edit_receipt_order':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from godown.solution_receipt_m where sreceipt_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$sreceipt_index=$rows->sreceipt_index;
						$sreceipt_id=$rows->sreceipt_id;
						$sreceipt_date=$rows->sreceipt_date;
						$dat_dis=getdisplaydate($sreceipt_date);
						$app_stat=$rows->app_status;
						$loopm=$sreceipt_index."|~%|~".$sreceipt_id."|~%|~".$dat_dis."|~%|~".$app_stat;
						
						$SQR_sub=pg_query($conn,"select * from godown.solution_receipt_d where sreceipt_index='$fn' order by sreceipt_dep_index");
						if($SQR_sub)
						{
							while($row_s=pg_fetch_object($SQR_sub))
							{
								$sreceipt_dep_index=$row_s->sreceipt_dep_index;
								$product_index=$row_s->product_index;
								$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
								$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
								$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
								
								$batch_id=$row_s->batch_id;
								$expiry_date=$row_s->expiry_date;
								$dis_exp=getdisplaydate($expiry_date);
								$sr=$row_s->sr;
								$qty_received=$row_s->qty_received;
								
								
								$loopd.=$description."|~%|~".$ptype."|~%|~".$mfgr."|~%|~".$batch_id."|~%|~".$dis_exp."|~%|~".$sr."|~%|~".$qty_received."|~%|~".$sreceipt_dep_index."|*%|*";
							}
						}
						
					}
					
				}
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		
		case 'Edit_raw_issue':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from godown.rm_issue_m where rm_issue_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$rm_issue_index=$rows->rm_issue_index;
						$counter_index=$rows->counter_index;
						$issue_id=$rows->issue_id;
						$issue_date=$rows->issue_date;
						$dat_dis=getdisplaydate($issue_date);
						$app_status=$rows->app_status;
						$loopm=$rm_issue_index."|~%|~".$issue_id."|~%|~".$dat_dis."|~%|~".$app_status."|~%|~".$counter_index;
						
						$SQR_sub=pg_query($conn,"select * from godown.rm_issue_d where rm_issue_index='$fn' order by rm_issue_index");
						if($SQR_sub)
						{
							while($row_s=pg_fetch_object($SQR_sub))
							{
								$rm_issue_dep_index=$row_s->rm_issue_dep_index;
								$product_index=$row_s->product_index;
								$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
								$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
								$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
								
								$batch_id=$row_s->batch_id;
								$expiry_date=$row_s->expiry_date;
								$dis_exp=getdisplaydate($expiry_date);
								$sr=$row_s->sr;
								$qty_issued=$row_s->qty_issued;
								
								
								$loopd.=$description."|~%|~".$ptype."|~%|~".$mfgr."|~%|~".$batch_id."|~%|~".$dis_exp."|~%|~".$sr."|~%|~".$qty_issued."|~%|~".$rm_issue_dep_index."|*%|*";
							}
						}
						
					}
					
				}
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		
		case 'Edit_purchase_rm':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from godown.rm_purchase_m where purchase_id='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$purchase_id=$rows->purchase_id;
						$purchase_no=$rows->purchase_no;
						$puchase_date=$rows->puchase_date;
						$dat_dis=getdisplaydate($puchase_date);
						$purchase_details=$rows->purchase_details;
						$remarks=$rows->remarks;
						$loopm=$purchase_id."|~%|~".$purchase_no."|~%|~".$dat_dis."|~%|~".$purchase_details."|~%|~".$remarks;
						
						$SQR_sub=pg_query($conn,"select * from godown.rm_purchase_d where purchase_id='$fn' order by purchase_dep_id");
						if($SQR_sub)
						{
							while($row_s=pg_fetch_object($SQR_sub))
							{
								$purchase_dep_id=$row_s->purchase_dep_id;
								$material=$row_s->material;
								$quantity=$row_s->quantity;
								$unit=$row_s->unit;
								$material_cost=$row_s->material_cost;
								
								
								$loopd.=$material."|~%|~".$quantity."|~%|~".$unit."|~%|~".$material_cost."|~%|~".$purchase_dep_id."|*%|*";
							}
						}
						
					}
					
				}
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		
		case 'Edit_damage_stock':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from counter.counter_damaged_stock_m where cdamage_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$cdamage_index=$rows->cdamage_index;
						$cdamage_id=$rows->cdamage_id;
						$cdamage_date=$rows->cdamage_date;
						$dat_dis=getdisplaydate($cdamage_date);
						$dtype=$rows->dtype;
						$remarks=$rows->remarks;
						$total=$rows->total;
						$appstat=$rows->app_status;
						$loopm=$cdamage_index."|~%|~".$cdamage_id."|~%|~".$dat_dis."|~%|~".$dtype."|~%|~".$remarks."|~%|~".$total."|~%|~".$appstat;
						
						$SQR_sub=pg_query($conn,"select * from counter.counter_damaged_stock_d where cdamage_index='$fn' order by cdamage_dep_index");
						if($SQR_sub)
						{
							while($row_s=pg_fetch_object($SQR_sub))
							{
								$cdamage_dep_index=$row_s->cdamage_dep_index;
								$product_index=$row_s->product_index;
								$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
								$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
								$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
								
								$batch_id=$row_s->batch_id;
								$expiry_date=$row_s->expiry_date;
								$dis_exp=getdisplaydate($expiry_date);
								$quantity=$row_s->quantity;
								$rate=$row_s->rate;
								//$stock_god=getAfield($conn,"quantity","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id' and sel_price='$rate'");
								$amount=$quantity*$rate;
								$cntr_stck=get_Counter_stock($conn,$product_index,$batch_id,$rate);
								if($cntr_stck<0)
								$cntr_stck=0;
								
								$loopd.=$description."|~%|~".$ptype."|~%|~".$mfgr."|~%|~".$batch_id."|~%|~".$dis_exp."|~%|~".$rate."|~%|~".$quantity."|~%|~".$amount."|~%|~".$cdamage_dep_index."|~%|~".$cntr_stck."|*%|*";
							}
						}
						
					}
					
				}
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		case 'Edit_damage_stock_godown':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from counter.counter_damaged_stock_m where cdamage_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$cdamage_index=$rows->cdamage_index;
						$cdamage_id=$rows->cdamage_id;
						$cdamage_date=$rows->cdamage_date;
						$dat_dis=getdisplaydate($cdamage_date);
						$dtype=$rows->dtype;
						$remarks=$rows->remarks;
						$total=$rows->total;
						$appstat=$rows->app_status;
						$loopm=$cdamage_index."|~%|~".$cdamage_id."|~%|~".$dat_dis."|~%|~".$dtype."|~%|~".$remarks."|~%|~".$total."|~%|~".$appstat;
						
						$SQR_sub=pg_query($conn,"select * from counter.counter_damaged_stock_d where cdamage_index='$fn' order by cdamage_dep_index");
						if($SQR_sub)
						{
							while($row_s=pg_fetch_object($SQR_sub))
							{
								$cdamage_dep_index=$row_s->cdamage_dep_index;
								$product_index=$row_s->product_index;
								$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
								$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
								$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
								
								$batch_id=$row_s->batch_id;
								$expiry_date=$row_s->expiry_date;
								$dis_exp=getdisplaydate($expiry_date);
								$quantity=$row_s->quantity;
								$rate=$row_s->rate;
								$stock_god=getAfield($conn,"quantity","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id' and sel_price='$rate'");
								$amount=$quantity*$rate;
								/*$cntr_stck=get_Counter_stock($conn,$product_index,$batch_id,$rate);
								if($cntr_stck<0)
								$cntr_stck=0;*/
								
								$loopd.=$description."|~%|~".$ptype."|~%|~".$mfgr."|~%|~".$batch_id."|~%|~".$dis_exp."|~%|~".$rate."|~%|~".$quantity."|~%|~".$amount."|~%|~".$cdamage_dep_index."|~%|~".$stock_god."|*%|*";
							}
						}
						
					}
					
				}
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		case 'Search_text_expire':
		 {   
			if($fn)
			{
				$serch=explode('~',$fn); 
				$strup = strtoupper($serch[1]);
				$strlw = strtolower($serch[1]);
				$strfir = ucfirst($serch[1]);
				$type=$serch[2];
				$end_dt = date('Y-m-d', strtotime('+1 month'));
				if($serch[0]==1)
				{
					if($serch[1])
					{
						$a="SELECT * FROM parameter.product_m where product_index IN(select product_index from godown.stock_godown_m where quantity>0 and expiry_date<='$end_dt')
						 and (description like '$strup%' or description like '$strlw%' or description like '$strfir%') order by description";
						if($type=="E")
						{
							$SQR=pg_query($conn,"SELECT * FROM parameter.product_m where product_index IN(select product_index from godown.stock_godown_m where quantity>0 and expiry_date<='$end_dt')
						 and (description like '$strup%' or description like '$strlw%' or description like '$strfir%') order by description");
						}
						else
						{
						$SQR=pg_query($conn,"SELECT * FROM parameter.product_m where product_index IN(select product_index from godown.stock_godown_m where quantity>0)
						 and (description like '$strup%' or description like '$strlw%' or description like '$strfir%') order by description");
						}
					}
				}
				else
				if($serch[0]==2)
				{
					if($serch[1])
					{
						if($type=="E")
						{
							$SQR=pg_query($conn,"SELECT * FROM parameter.product_m where product_index IN(select product_index from godown.stock_godown_m where quantity>0 and expiry_date<='$end_dt')
						 and (ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%') order by description");
						}
						else
						{
						$SQR=pg_query($conn,"SELECT * FROM parameter.product_m where product_index IN(select product_index from godown.stock_godown_m where quantity>0)
						 and (ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%') order by description");
						}
					}
				}
				else
				if($serch[0]==3)
				{
					if($serch[1])
					{
						if($type=="E")
						{
							$SQR=pg_query($conn,"SELECT * FROM parameter.product_m where product_index IN(select product_index from godown.stock_godown_m where quantity>0 and expiry_date<='$end_dt')
						 and (comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%') order by description");
						}
						else
						{
						$SQR=pg_query($conn,"SELECT * FROM parameter.product_m where product_index IN(select product_index from godown.stock_godown_m where quantity>0)
						 and (comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%') order by description");
						}
					}
				}
				else
				if($serch[0]==4)
				{
					if($serch[1])
					{
						if($type=="E")
						{
							$SQR=pg_query($conn,"SELECT * FROM parameter.product_m where product_index IN(select product_index from godown.stock_godown_m where quantity>0 and expiry_date<='$end_dt')
						 and (chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%') order by description");
						}
						else
						{
						$SQR=pg_query($conn,"SELECT * FROM parameter.product_m where product_index IN(select product_index from godown.stock_godown_m where quantity>0)
						 and (chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%') order by description");
						}
					}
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
		case 'chk_previus':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from counter.counter_damaged_stock_m where cdamage_index='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$cdamage_index=$rows->cdamage_index;
						$cdamage_id=$rows->cdamage_id;
						$cdamage_date=$rows->cdamage_date;
						$dat_dis=getdisplaydate($cdamage_date);
						$dtype=$rows->dtype;
						$remarks=$rows->remarks;
						$total=$rows->total;
						$appstat=$rows->app_status;
						$loopm=$cdamage_index."|~%|~".$cdamage_id."|~%|~".$dat_dis."|~%|~".$dtype."|~%|~".$remarks."|~%|~".$total."|~%|~".$appstat;
						
						$SQR_sub=pg_query($conn,"select * from counter.counter_damaged_stock_d where cdamage_index='$fn' order by cdamage_dep_index");
						if($SQR_sub)
						{
							while($row_s=pg_fetch_object($SQR_sub))
							{
								$cdamage_dep_index=$row_s->cdamage_dep_index;
								$product_index=$row_s->product_index;
								$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
								$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
								$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
								
								$batch_id=$row_s->batch_id;
								$expiry_date=$row_s->expiry_date;
								$dis_exp=getdisplaydate($expiry_date);
								$quantity=$row_s->quantity;
								$rate=$row_s->rate; 
								$amount=$quantity*$rate;
								
								
								$loopd.=$description."|~%|~".$ptype."|~%|~".$mfgr."|~%|~".$batch_id."|~%|~".$dis_exp."|~%|~".$rate."|~%|~".$quantity."|~%|~".$amount."|~%|~".$cdamage_dep_index."|*%|*";
							}
						}
						
					}
					
				}
			}
			print("$GloId|@|$loopm|@|$loopd");
			break;
	 	}
		case 'sales_day':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from parameter.sales_days where id='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$id=$rows->id;
						$days=$rows->days;
						$effectfrom=$rows->effectfrom;
						$dat_effect=getdisplaydate($effectfrom);
						$status=$rows->status;
						
						
					}
					
				}
			}
			print("$GloId|@|$id|~%|~$days|~%|~$dat_effect|~%|~$status");
			break;
	 	}
		case 'counter_shift_assign':
		 {   
			if($fn)
			{ 
				$SQR=pg_query($conn,"select * from parameter.counter_shift where assignid='$fn'");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$id=$rows->assignid;
						$counter_index=$rows->counter_index;
						$shiftid=$rows->shiftid;
						$status=$rows->status;
						
						
					}
					
				}
			}
			print("$GloId|@|$id|~%|~$counter_index|~%|~$shiftid|~%|~$status");
			break;
	 	}
		case 'Load_compprdct':
		 {   
		 	//$push_array=array('Load_compprdct');
			//$comp_id_sel="SELECT distinct(comp_index) from parameter.supplier_d where sup_id='$fn'"
		 	//where supplier_index=625 and status='Pending' 
			$pstr="";
			$qry=pg_query($conn,"select product_index,description from parameter.product_m where comp_index=$fn");
			while($row=pg_fetch_object($qry))
			{
					$product_index=$row->product_index;
					//$product_index.=",".$fn;
					$description=$row->description; 
					//$dat_array=array($product_index,$description);
					//echo $dat_array[1];
					 //array_push($push_array,$dat_array);
					 $pstr.="$description<br/>";
			}
			print("$GloId|@|$pstr");
			//print_r( $push_array);
			//echo $push_array[1][0];
			//echo json_encode($push_array);
			//return ($ret);
			break;
	 	}
		default : break ;
	}
	
?>
