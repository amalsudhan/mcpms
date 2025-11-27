<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$condition =	$_GET['condition'];
	$id=$_GET['id'];
	$extra=0;
	$extra=$_GET['extra_data'];
	$pindex=$_GET['pindex'];
	$search_value=$_GET['search_value'];
	$counter_index=$_GET['counter_index'];
	$push_array=array();
	$curdate=date('Y-m-d');
	switch($condition)
	{
		case 'Load_product':
		{   
					$push_array=array("Load_product");
					/*$chkQRY=pg_query($conn,"SELECT distinct(product_index), 
					case when product_index is not null then (select description from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as product,
					case when product_index is not null then (select ptype from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as ptype,
					case when product_index is not null then (select comp_id from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as comp_id,
				   qty_ordered,corder_index, batch
				   FROM counter.counter_order_d where corder_index='$id'");*/
				   
					$chkQRY=pg_query($conn," select product_index,
						case when product_index is not null then (select description from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as product,
						case when product_index is not null then (select ptype from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as ptype,
						case when product_index is not null then (select comp_id from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as comp_id,
						qty_ordered,corder_index, batch from counter.counter_order_d where  corder_index='$id' and delete_flag is null and product_index not in
						 (select product_index from godown.counter_issue_d where issue_index in  (select issue_index from godown.counter_issue_m where corder_index='$id' ) )order by product");
				   
					while($row=pg_fetch_object($chkQRY))
					{
							$product_index=$row->product_index;
							$product_desc=$row->product;
							$product_type=$row->ptype;
							$product_mfg=$row->comp_id;
							//$product_rack=getAfield($conn,"rack_name","parameter.rack_counter","where comp_id='$product_mfg' and counter_index=1");
							$qty_ordered=$row->qty_ordered;
							$batch=$row->batch;
							$corder_index=$row->corder_index;
							$product_rack='';
							$IsueIndex='';
							/*if($corder_index) 
							{
							$IsueIndex=getAfield($conn,"issue_index ","godown.counter_issue_m","where status='P' and app_status<=3 and corder_index=$corder_index");
							if($IsueIndex)
							{
							 $SelQ="select expiry_date, sr, qty_issued from godown.counter_issue_d  where issue_index=$IsueIndex";
							 $ExcQ=pg_query($conn,$SelQ);
							 $Rslt=pg_fetch_object($ExcQ);
							 $expiry_date=getdisplayexpiry($Rslt->expiry_date);
							 $sr=$Rslt->sr;
							 $qty_issued=$Rslt->qty_issued;
							 
							}
							
							
							}*/
							$array=array($product_index,$product_desc,$product_type,$product_mfg,$batch,$qty_ordered,$IsueIndex,$product_rack);
							array_push($push_array,$array);
					}
					break;
		}
		case 'LoadProductsrfnd':
		{   
					$push_array=array("LoadProductsrfnd");
					$chkQRY=pg_query($conn,"SELECT    product_index,  
									case when product_index is not null then ( select description from parameter.product_m where product_index = counter.refund_intend_d.product_index ) end as product,
									case when product_index is not null then ( select ptype from parameter.product_m where product_index = counter.refund_intend_d.product_index ) end as ptype,
									case when product_index is not null then ( select comp_id from parameter.product_m where product_index = counter.refund_intend_d.product_index ) end as comp_id,
									batch_id, sr, expiry_date, quantity
									FROM counter.refund_intend_d where intend_index in(select intend_index from counter.refund_intend_m where app_status = '3' and  status = 'C' ) and  product_index in(select product_index from godown.godown_receipt_d where expiry_date>='$curdate') and product_index not in (select product_index from godown.counter_issue_d where refundflag=1) order by listorder asc limit 50");
					while($row=pg_fetch_object($chkQRY))
					{
							$product_index=$row->product_index;
							$product_desc=$row->product;
							$product_type=$row->ptype;
							$product_mfg=$row->comp_id;
							$qty_ordered=$row->quantity;
							$batch=$row->batch_id;
							$expiry_date=getdisplayexpiry($row->expiry_date);
							$sr=$row->sr;
							$corder_index=$row->corder_index;
							if($corder_index) 
							{
							$IsueIndex=getAfield($conn,"issue_index ","godown.counter_issue_m","where status='P' and app_status<=3 and corder_index=$corder_index");
							/*if($IsueIndex)
							{
							 $SelQ="select expiry_date, sr, qty_issued from godown.counter_issue_d  where issue_index=$IsueIndex";
							 $ExcQ=pg_query($conn,$SelQ);
							 $Rslt=pg_fetch_object($ExcQ);
							 $expiry_date=getdisplayexpiry($Rslt->expiry_date);
							 $sr=$Rslt->sr;
							 $qty_issued=$Rslt->qty_issued;
							 
							}*/
							
							
							}
							$array=array($product_index,$product_desc,$product_type,$product_mfg,$batch,$qty_ordered,$IsueIndex,$expiry_date,$sr);
							array_push($push_array,$array);
					}
					break;
		}
		case 'Load_Counter_Issue':
		{   
					$push_array=array("Load_Counter_Issue");
					$chkQRY=pg_query($conn,"SELECT issue_index, issue_id, issue_date, counter_index, counter_id, 
								   corder_index, corder_id,app_status,status
									FROM godown.counter_issue_m where issue_index='$id'");
					while($row=pg_fetch_object($chkQRY))
					{
							$issue_index=$row->issue_index;
							$issue_id=$row->issue_id;
							$issue_date=getdisplaydate($row->issue_date);
							$counter_index=$row->counter_index;
							$counter_id=$row->counter_id;
							$corder_index=$row->corder_index;
							$autopostatus=getAfield($conn,"autopostatus","counter.counter_order_m","where corder_index =$corder_index");
							if($autopostatus)
							{
								$autopostatus=2;
							}
							else
							{
								$autopostatus=1;
							}
							
							$corder_id=$row->corder_id;
							$app_status=$row->app_status;
							$status=$row->status;
							$array=array($issue_index,$issue_id,$issue_date,$counter_index,$counter_id,$corder_index,$corder_id,$app_status,$status,$autopostatus);
							array_push($push_array,$array);
					}
					$QRY2=pg_query($conn,"SELECT    product_index, 
									case when product_index is not null then (select description from parameter.product_m  where product_index=godown.counter_issue_d.product_index) end as product,
									case when product_index is not null then (select ptype from parameter.product_m  where product_index=godown.counter_issue_d.product_index) end as ptype,
									case when product_index is not null then (select comp_id from parameter.product_m  where product_index=godown.counter_issue_d.product_index) end as comp_id,
								   batch_id, expiry_date, sr, qty_issued
									FROM godown.counter_issue_d where issue_index='$id'");
					while($row=pg_fetch_object($QRY2))
					{
							$product_index=$row->product_index;
							$product_desc=$row->product;
							$batch_id=trim($row->batch_id);
							$expiry_date=getdisplayexpiry($row->expiry_date);
							$sr=$row->sr;
							$qty_issued=$row->qty_issued;
							$ptype=$row->ptype;
							$qty_ordered=getAfield($conn,"sum(qty_ordered) ","counter.counter_order_d","where corder_index =$corder_index and  product_index='$product_index' ");
							$comp_id=$row->comp_id;
							//$rack=getAfield($conn,"rack_name","parameter.rack_counter","where comp_id='$comp_id' and counter_index=1");
							$rack=1;
							$stock=getAfield($conn,"quantity","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id'");
							$counter_stock=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d","where counter_index= $counter_index and stock_godown_m_index in 
							(select stock_godown_m_index from godown.stock_godown_m where product_index='$product_index' )");
							if(!$counter_stock)
							$counter_stock=0;
							$array=array($product_index,$product_desc,$batch_id,$expiry_date,$sr,$qty_issued,$ptype,$comp_id,$qty_ordered,$rack,$stock,$counter_stock);
							array_push($push_array,$array);
					}
					break;
		}
		case 'Load_Counter_Issue_rfnd':
		{   
					$push_array=array("Load_Counter_Issue_rfnd");
					$chkQRY=pg_query($conn,"SELECT issue_index, issue_id, issue_date, counter_index, counter_id, 
								   corder_index, corder_id,app_status,status
									FROM godown.counter_issue_m where issue_index='$id' and refundflag=1");
					while($row=pg_fetch_object($chkQRY))
					{
							$issue_index=$row->issue_index;
							$issue_id=$row->issue_id;
							$issue_date=getdisplaydate($row->issue_date);
							$counter_index=$row->counter_index;
							$counter_id=$row->counter_id;
							$corder_index=$row->corder_index;
							if(!$corder_index) $corder_index=0;
							$corder_id=$row->corder_id;
							if(!$corder_id) $corder_id=0;
							$app_status=$row->app_status;
							$status=$row->status;
							$array=array($issue_index,$issue_id,$issue_date,$counter_index,$counter_id,$corder_index,$corder_id,$app_status,$status);
							array_push($push_array,$array);
					}
					$QRY2=pg_query($conn,"SELECT    product_index, 
									case when product_index is not null then (select description from parameter.product_m  where product_index=godown.counter_issue_d.product_index) end as product,
									case when product_index is not null then (select ptype from parameter.product_m  where product_index=godown.counter_issue_d.product_index) end as ptype,
									case when product_index is not null then (select comp_id from parameter.product_m  where product_index=godown.counter_issue_d.product_index) end as comp_id,
								   batch_id, expiry_date, sr, qty_issued
									FROM godown.counter_issue_d where issue_index='$id'");
					
								
					
					
					while($row=pg_fetch_object($QRY2))
					{
							$product_index=$row->product_index;
							$product_desc=$row->product;
							$batch_id=trim($row->batch_id);
							$expiry_date=getdisplayexpiry($row->expiry_date);
							$sr=$row->sr;
							$qty_issued=$row->qty_issued;
							$ptype=$row->ptype;
							//$qty_ordered=getAfield($conn,"sum(qty_ordered) ","counter.counter_order_d","where corder_index =$corder_index and  product_index='$product_index' ");
							$qty_ordered=getAfield($conn,"sum(quantity) ","counter.refund_intend_d","where batch_id ='$batch_id' and  product_index='$product_index' and sr='$sr'");
							$comp_id=$row->comp_id;
							$array=array($product_index,$product_desc,$batch_id,$expiry_date,$sr,$qty_issued,$ptype,$comp_id,$qty_ordered);
							array_push($push_array,$array);
					}
					break;
		}
		case 'Load_order':
		{   
					$push_array=array("Load_order");
					array_push($push_array,$extra);
					/*if($pindex) 
					{
					$cond=" and corder_index in (select corder_index from counter.counter_order_d where product_index=$pindex)"; 
					$chkQRY=pg_query($conn,"select corder_index,corder_id,corder_date from counter.counter_order_m where counter_index='$id' and app_status='3' $cond and ('$curdate'-corder_date)<=15  and  corder_index not in (select corder_index from godown.counter_issue_m where counter_index='$id') order by corder_id desc");
					}
					else
					{
					$chkQRY=pg_query($conn,"select corder_index,corder_id,corder_date from counter.counter_order_m where counter_index='$id' and app_status='3' and ('$curdate'-corder_date)<=15  and  corder_index not in (select corder_index from godown.counter_issue_m where counter_index='$id') order by corder_id desc");
					}*/
					
					/*if($pindex) 
					{
					$cond=" and corder_index in (select corder_index from counter.counter_order_d where product_index=$pindex)"; 
					 if($selmode=="1")
					   $chkQRY=pg_query($conn,"select corder_index,corder_id,corder_date from counter.counter_order_m where counter_index='$id' and app_status='3' and autopostatus is null $cond and ('$curdate'-corder_date)<=15  and  corder_index not in (select corder_index from godown.counter_issue_m where counter_index='$id') order by corder_id desc");
					 else if($selmode=="2")
					   $chkQRY=pg_query($conn,"select corder_index,corder_id,corder_date from counter.counter_order_m where counter_index='$id' and app_status='3' and autopostatus =1 $cond and  corder_index not in (select corder_index from godown.counter_issue_m where counter_index='$id') order by corder_id desc");
					}
					else
					{
					 if($selmode=="1")
					    $chkQRY=pg_query($conn,"select corder_index,corder_id,corder_date from counter.counter_order_m where counter_index='$id' and app_status='3' and autopostatus is null and ('$curdate'-corder_date)<=15  and  corder_index not in (select corder_index from godown.counter_issue_m where counter_index='$id') order by corder_id desc");
					 else if($selmode=="2")
					    $chkQRY=pg_query($conn,"select corder_index,corder_id,corder_date from counter.counter_order_m where counter_index='$id' and app_status='3' and autopostatus =1 and  corder_index not in (select corder_index from godown.counter_issue_m where counter_index='$id') order by corder_id desc");
					}*/
					
					if($search_value)
					{
						/*$chkQRY=pg_query($conn,"select * from counter.counter_order_m where autopostatus=1 and app_status='3' and counter_index='$id' and ('$curdate'-corder_date)>0 and corder_id in
						(select corder_id from counter.counter_order_d where delete_flag is null and product_index  in
						(select product_index from parameter.product_m where comp_id='$search_value')
						) order by corder_id desc");*/
							$chkQRY=pg_query($conn,"select * from counter.counter_order_m as a where autopostatus=1 and app_status='3' and counter_index='$id'  and ('$curdate'-corder_date)>45 and corder_index in
							(select corder_index from counter.counter_order_d as c where  delete_flag is null and product_index in
							(select product_index from parameter.product_m where comp_id='$search_value')
							and product_index  not in
							(select product_index from godown.counter_issue_d where issue_index in
							(select issue_index from godown.counter_issue_m as b where b.app_status=3 and b.status='C' and a.corder_index=b.corder_index))  ) 
							order by corder_index asc limit 10");

					}
					else
					{
						$chkQRY=pg_query($conn,"select * from counter.counter_order_m as a where autopostatus=1 and app_status='3' and counter_index='$id'  and ('$curdate'-corder_date)>45 and corder_index in
						(select corder_index from counter.counter_order_d where  delete_flag is null and product_index  not in
						(select product_index from godown.counter_issue_d where issue_index in
						(select issue_index from godown.counter_issue_m as b where b.app_status=3 and b.status='C' and a.corder_index=b.corder_index)) ) 
						order by corder_index  asc limit 10 ");
					
					}
					
					while($row=pg_fetch_object($chkQRY))
					{
							$corder_index=$row->corder_index;
							$corder_id=$row->corder_id;
							//$receipt_index=getAfield($conn,"creceipt_index","counter.counter_receipt_m","where corder_id='$corder_id'");
							$corder_date=getdisplaydate($row->corder_date);
							$new_corderid=$corder_id.' '.$corder_date;
										
				
							$chkQRY1=pg_query($conn,"select count(product_index)  as product_count from counter.counter_order_d where corder_index='$corder_index' and product_index not in (select product_index from godown.counter_issue_d where issue_index in 
							(select issue_index from godown.counter_issue_m   where  corder_index='$corder_index' ))");
							
							  while($rows=pg_fetch_object($chkQRY1))
								{
								$product_count=$rows->product_count;
									if($product_count>0)
									{
									$array=array($corder_index,$new_corderid);
									array_push($push_array,$array);			
									}
								}
							  
					//$count_product_order=getAfield($conn,"count(*)","counter.counter_order_d","where corder_index='$corder_index' ");
					//$count_product_issue=getAfield($conn,"count(*)","godown.counter_issue_d","where issue_id in (select   issue_id from godown.counter_issue_m where corder_index='$corder_index')");
					//$diff_product=$count_product_order-$count_product_issue;
					
					
					
					}
					break;
		}
		
		default : break ;
	}		
	echo json_encode($push_array);
	
?>
