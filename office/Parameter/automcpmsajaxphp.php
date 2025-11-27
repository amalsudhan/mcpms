<?php
if(!isset($_SESSION))  session_start();
    include("../Functions/commonfns.php");
	

	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$RetStr="$GloId|";
	$CurDatedb=date('Y-m-d');
	$counter_index = $_SESSION['counter_id'];
	if(!$counter_index) $counter_index =8;
	switch($GloId)
	{
		case 'Edit_product':
		 {   
			if($fn)
			{ 
				
				$SQR=pg_query($conn,"select * from parameter.product_m where product_index=$fn");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$product_index=$rows->product_index;
						$product_id=$rows->product_id;
						$description=$rows->description;
						$comp_index=$rows->comp_index;
						if($comp_index)
						{
						$disply_comp=getAfield($conn,"company_name","parameter.company_m","where  comp_index=$comp_index");
						$disply_compid=getAfield($conn,"comp_id","parameter.company_m","where  comp_index=$comp_index");
						$dispCompName="$disply_compid **  $disply_comp";
						}
						$ptype=$rows->ptype;
						$reorder_godown=$rows->reorder_godown;
						$reorder_counter=$rows->reorder_counter;
						$narcotic=$rows->narcotic;
						$costly=$rows->costly;
						$tax=$rows->tax;
						$case_qty=$rows->case_qty;
						$shelf_life=$rows->shelf_life;
						$ob=$rows->ob;
						$ob_date=$rows->ob_date;
						$diplay_ob=getdisplaydate($ob_date);
						$chemical_name=$rows->chemical_name;
						$month_req=$rows->month_req;
						$beg_sls_date=$rows->beg_sls_date;
						$display_beg=getdisplaydate($beg_sls_date);
						
						
					}
					
				}
				
			}
			print("$GloId|@|$product_index|~%|~$product_id|~%|~$description|~%|~$comp_index|~%|~$ptype|~%|~$reorder_godown|~%|~$reorder_counter|~%|~$tax|~%|~$narcotic|~%|~$costly|~%|~$case_qty|~%|~$shelf_life|~%|~$chemical_name|~%|~$ob|~%|~$diplay_ob|~%|~$month_req|~%|~$display_beg|~%|~$dispCompName");
			break;
	 	}
		
		case 'Edit_company':
		 {   
			if($fn)
			{ 
				
				$SQR=pg_query($conn,"select * from parameter.company_m where comp_index=$fn");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$comp_index=$rows->comp_index;
						$comp_id=$rows->comp_id;
						$company_name=$rows->company_name;
						$address=$rows->address;
						$city=$rows->city;
						$phone=$rows->phone;
						$pincode=$rows->pincode;
						$email=$rows->email;
						$web=$rows->web;
						$license=$rows->license;
						$ast_no=$rows->ast_no;
						$cst_no=$rows->cst_no;
						$dated=$rows->dated;
						$diplay_dt=getdisplaydate($dated);
						$faxno=$rows->faxno;
						$rep_name=$rows->rep_name;
						$rep_address=$rows->rep_address;
						$rep_phone=$rows->rep_phone;
						$rep_mobile=$rows->rep_mobile;
						$area_man_name=$rows->area_man_name;
						$area_address=$rows->area_address;
						$area_phone=$rows->area_phone;
						$area_mobile=$rows->area_mobile;
						$zonal_man_name=$rows->zonal_man_name;
						$zonal_address=$rows->zonal_address;
						$zonal_phone=$rows->zonal_phone;
						$zonal_mobile=$rows->zonal_mobile;
						$depo_address=$rows->depo_address;
						$state_id=$rows->state_id;
					}
					
				}
				
			}
			print("$GloId|@|$comp_index|~%|~$comp_id|~%|~$company_name|~%|~$address|~%|~$city|~%|~$phone|~%|~$pincode|~%|~$email|~%|~$web|~%|~$license|~%|~$ast_no|~%|~$cst_no|~%|~$diplay_dt|~%|~$faxno|~%|~$rep_name|~%|~$rep_address|~%|~$rep_phone|~%|~$rep_mobile|~%|~$area_man_name|~%|~$area_address|~%|~$area_phone|~%|~$area_mobile|~%|~$zonal_man_name|~%|~$zonal_address|~%|~$zonal_phone|~%|~$zonal_mobile|~%|~$depo_address|~%|~$state_id");
			break;
	 	}
		case 'Edit_supplier':
		 {   
			if($fn)
			{ 
				
				$SQR=pg_query($conn,"select * from parameter.supplier_m where sup_index=$fn");
				if($SQR)
				{
					if($rows=pg_fetch_object($SQR))
					{
						$sup_index=$rows->sup_index;
						$sup_id=$rows->sup_id;
						$supplier_name=$rows->supplier_name;
						$address=$rows->address;
						$city=$rows->city;
						$phone=$rows->phone;
						$pincode=$rows->pincode;
						$email=$rows->email;
						$web=$rows->web;
						$license=$rows->license;
						$ast_no=$rows->ast_no;
						$cst_no=$rows->cst_no;
						$dated=$rows->dated;
						$diplay_dt=getdisplaydate($dated);
						$faxno=$rows->faxno;
						$rep_name=$rows->rep_name;
						$rep_address=$rows->rep_address;
						$rep_phone=$rows->rep_phone;
						$rep_mobile=$rows->rep_mobile;
						$area_man_name=$rows->area_man_name;
						$area_address=$rows->area_address;
						$area_phone=$rows->area_phone;
						$area_mobile=$rows->area_mobile;
						$zonal_man_name=$rows->zonal_man_name;
						$zonal_address=$rows->zonal_address;
						$zonal_phone=$rows->zonal_phone;
						$zonal_mobile=$rows->zonal_mobile;
						$depo_address=$rows->depo_address;
						$state_ndex=$rows->state_ndex;
						$tin_no=$rows->tinno;
					}
					
				}
				
			}
			print("$GloId|@|$sup_index|~%|~$sup_id|~%|~$supplier_name|~%|~$address|~%|~$city|~%|~$phone|~%|~$pincode|~%|~$email|~%|~$web|~%|~$license|~%|~$ast_no|~%|~$cst_no|~%|~$diplay_dt|~%|~$faxno|~%|~$rep_name|~%|~$rep_address|~%|~$rep_phone|~%|~$rep_mobile|~%|~$area_man_name|~%|~$area_address|~%|~$area_phone|~%|~$area_mobile|~%|~$zonal_man_name|~%|~$zonal_address|~%|~$zonal_phone|~%|~$zonal_mobile|~%|~$depo_address|~%|~$state_ndex|~%|~$tin_no");
			break;
	 	}
		case 'Edit_assign':
		 {   
			if($fn)
			{ 
				
				$SQR=pg_query($conn,"select * from parameter.supplier_d where sup_index=$fn");
				if($SQR)
				{
					while($rows=pg_fetch_object($SQR))
					{
						$comp_index=$rows->comp_index;
						$loop.=$comp_index."|~%|~";
					}
					
				}
				
			}
			print("$GloId|@|$loop");
			break;
	 	}
		case 'Edit_rack':
		 {   
			if($fn)
			{ 
				
				$SQR=pg_query($conn,"select * from parameter.rack_details where rack_id=$fn");
				if($SQR)
				{
					while($rows=pg_fetch_object($SQR))
					{
						$counter_index=$rows->counter_index;
						$rack_name=$rows->rack_name;
						$rack_id=$rows->rack_id;
						$loop.=$counter_index."|~%|~".$rack_name."|~%|~".$rack_id."|~%|~";
					}
					
				}
				
			}
			print("$GloId|@|$loop");
			break;
	 	}
		case 'Search_text':
		 {   
			if($fn)
			{ 
				$strup = strtoupper($fn);
				$strlw = strtolower($fn);
				$strfir = ucfirst($fn);
				$SQR=pg_query($conn,"select company_name,comp_index from parameter.company_m where company_name like '$strup%' or company_name like '$strlw%' or company_name like '$strfir%' order by company_name");
				if($SQR)
				{
					while($rows=pg_fetch_object($SQR))
					{
						$company_name=$rows->company_name;
						$comp_indexe=$rows->comp_index;
						$loop.=$comp_indexe."|~%|~";
					}
					
				}
				
			}
			print("$GloId|@|$loop");
			break;
	 	}
		
		case 'Load_product':
		 {   
			if($fn)
			{ 
				$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$fn'");
				if($sup_index)
				{
				   $sup_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$fn'");
					/*$qry_pro="select product_index,description,suppl.comp_index from parameter.product_m as prod 
					join parameter.supplier_d as suppl on prod.comp_index=suppl.comp_index where sup_index='$sup_index' order by description";*/
					/*$qry_pro="select a.product_index,a.description,a.comp_index,a.case_qty,a.month_req,a.ptype from parameter.product_m a,godown.stock_godown_m b where 
					comp_index IN(select comp_index from parameter.supplier_d where sup_index='$sup_index') and a.product_index not 
					in(select product_index from godown.godown_order_d where autopo_status=1) and  a.product_index=b.product_index and
					 a.reorder_counter>=(select sum(counter_quantity-sales_quantity) from godown.stock_godown_d where 
					 stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_m where product_index=a.product_index)) and 
					 a.reorder_godown>=(select sum(quantity) from godown.stock_godown_m where product_index=a.product_index and expiry_date>'$CurDatedb')  and 
					  b.expiry_date>'$CurDatedb' group by a.product_index order by a.description";*/
					  $qry_pro="select distinct(a.product_index) as product_index,a.description as description,a.ptype as ptype,a.comp_index as comp_index,a.case_qty as case_qty from parameter.product_m a,counter.counter_order_d b 
									where a.product_index=b.product_index and autopostatus=1 and corder_index in(select corder_index from counter.counter_order_m where app_status=3)
									and a.comp_index in (select comp_index from parameter.supplier_d where sup_index='$sup_index') order by a.description asc";
					  
					$sql_pro=pg_query($conn,$qry_pro);
					while($prodct=pg_fetch_object($sql_pro))
					{
						$product_index=$prodct->product_index;
						$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$product_index ");
						$description=$prodct->description;
						$comp_index=$prodct->comp_index;
						$ptype=$prodct->ptype;
						$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
						$product_display=$description."  ".$ptype."(Company :".$company.")";
						$case_qty=$prodct->case_qty;
						
						//$quantity=$prodct->quantity;
						//$quantity=getAfield($conn,"sum(reorder_level)","parameter.reorder_level","where product_id  in (select product_id from parameter.product_m where  product_index='$product_index' ) ");
						//$quantity=getAfield($conn,"sum(reorder_level)","parameter.reorder_level","where product_id  in(select product_id from counter.counter_order_d where autopostatus=1 and corder_index in (select corder_index from counter.counter_order_m where app_status=3)) and product_id='$product_id'");
						$quantity=getAfield($conn,"sum(reorder_level)","parameter.reorder_level",
						"where product_id='$product_id' and 
						cast(counter_index as integer) in(
						select counter_index from counter.counter_order_m where autopostatus=1 and app_status=3 and corder_index in
						(select corder_index from counter.counter_order_d where product_id='$product_id' 
						and autopostatus=1))");
						
						if($quantity>0)
						{
						$boxes_new=$quantity/$case_qty;
						
						$month_req=get_month_req($product_index);
						$invoice_indx=get_invoice($sup_index,$product_index);
						
						//$invoice_all=get_invoiceall($conn,$suppler_index,$product_indx);
						/*$invoice_arr=explode('`~@~`',$invoice_all);
						$invoice_indx=$invoice_arr[0];
						$invoice_num=$invoice_arr[1];
						$invoice_dat=$invoice_arr[2];
						$dis_inv=getdisplaydate($invoice_dat);*/
						$cstock=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d","where stock_godown_m_index in (select stock_godown_m_index from godown.stock_godown_m where 
						product_index=$product_index)");//get_Counter_stock_new($conn,$product_index,$counter_index);
						if($cstock<0)
						$cstock=0;
						$stock=get_godown_stock($product_index);
						if($stock<0)
						$stock=0;
						$air_stock=get_air_stock($product_index);
						if($air_stock<0)
						$air_stock=0;
						
						$avg_sale=get_avg_Sale($product_index);
						$avg_sale=round($avg_sale);
						$product_sale=get_currentqty($product_index);
						$current_stock=$cstock+$stock+$air_stock;
						if($invoice_indx)
						{
						$invoice_num=getAfield($conn,"invoiceno","godown.purchase_invoice_m","where invoice_index=$invoice_indx");
						$invoice_dat=getAfield($conn,"invoice_date","godown.purchase_invoice_m","where invoice_index=$invoice_indx");
						$qntity1=getAfield($conn,"qty","godown.purchase_invoice_d","where invoice_index=$invoice_indx and product_index=$product_index");
						$pack=getAfield($conn,"pack","godown.purchase_invoice_d","where invoice_index=$invoice_indx and product_index=$product_index");
						//$pack=20;
						$qntity=$qntity1*$pack;
						$cr=getAfield($conn,"supplier_rate","godown.purchase_invoice_d","where invoice_index=$invoice_indx and product_index=$product_index");
						$cost=$cr;
						$dis_inv=getdisplaydate($invoice_dat);
						
						}
						$Cost=$quantity*$cost;
						
						/*$required=$row_s->required;
						$avg=$row_s->avg;
						$stock=$row_s->stock;
						$invoiceno=$row_s->invoiceno;
						$invoice_date=$row_s->invoice_date;
						if($invoice_date)*/
						//print("$lopp|~%|~$ptype|~%|~$case_qty|~%|~$invoice_num|~%|~$dis_inv|~%|~$month_req|~%|~$avg_sale|~%|~$qntity|~%|~$cost|~%|~$stock|~%|~$cstock|~%|~$desc");
					//	$a=111;
						
						//$rec_dat=getAfield($conn,"rec_date","godown.purchase_invoice_m","where invoiceno='$invoice_num'");
						$rec_dat=getAfield($conn,"rec_date","godown.purchase_invoice_m","where sup_index=$sup_index and app_status=3 and invoice_index in
								(select invoice_index from godown.purchase_invoice_d where product_index='$product_index') order by invoice_index desc limit 1");
								
						$rec_dat=getdisplaydate($rec_dat);
								
						$date=date('Y-m-d');
						$date_indent= new DateTime($date);
						$date_indent->modify('-40 days');
						$prevdate=$date_indent->format('Y-m-d');
						
						$saleqry="SELECT  sum(quantity) as sales
								FROM counter.sales_d where product_index=$product_index and created between '$prevdate' and 
								'$date' ";
								$qury_row1=pg_query($conn,$saleqry);
								while($rows=pg_fetch_object($qury_row1))
								{
								$sales=$rows->sales;
								$txt_sales=floor($sales);
								}
				
						$data.='|*%|*'.$product_index."|~%|~".$description."|~%|~".$ptype."|~%|~".$case_qty."|~%|~".$invoice_num."|~%|~".$dis_inv."|~%|~".$month_req."|~%|~".$avg_sale."|~%|~".$qntity."|~%|~".$cost."|~%|~".$stock."|~%|~".$cstock."|~%|~".$current_qty."|~%|~".$Boxes."|~%|~".$Cost."|~%|~".$air_stock."|~%|~".$boxes_new."|~%|~".$quantity."|~%|~".$rec_dat."|~%|~".$txt_sales;
						$invoice_num="";$dis_inv="";$rec_dat="";$qntity="";$cost=0;$invoice_indx="";$invoice_dat="";
						}
					}
					$order_index=getAfield($conn,"max(order_index)","godown.godown_order_m","where supplier_index=$sup_index and app_status='3'");
					if($order_index)
					{
						$ord_qry="select * from godown.godown_order_m where order_index='$order_index'";
						$sql_ord=pg_query($conn,$ord_qry);
						if($previc=pg_fetch_object($sql_ord))
						{
							$order_id=$previc->order_id;
							$ord_date=$previc->ord_date;
							$dis_order=getdisplaydate($ord_date);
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
						$order=$order_id."|~%|~".$dis_order."|~%|~".$order_sum."|~%|~".$receive_sum."|~%|~".$reciv_date."|~%|~".$status."|~%|~".$invoiceno."|~%|~".$sup_name;
					}
					
				}
			}
			print("$GloId|@|$data|@|$order");
			break;
	 	}
		
		case 'Edit_order':
		 {   
			if($fn)
			{ 
				$date=getAfield($conn,"intend_date","godown.godown_order_m","where order_index=$fn");
				$date_indent= new DateTime($date);
				$date_indent->modify('-40 days');
				$prevdate=$date_indent->format('Y-m-d');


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
										//$rec_dat=getAfield($conn,"rec_date","godown.purchase_invoice_m","where invoice_index=$invoice_index");
										//$rec_dat=getdisplaydate($rec_dat);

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
								
								$saleqry="SELECT  sum(quantity) as sales
								FROM counter.sales_d where product_index=$product_index and created between '$prevdate' and 
								'$date' ";
								$qury_row1=pg_query($conn,$saleqry);
								while($rows=pg_fetch_object($qury_row1))
								{
								$sales=$rows->sales;
								$txt_sales=floor($sales);
								}
								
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
								
								$rec_dat=getAfield($conn,"rec_date","godown.purchase_invoice_m","where sup_index=$supplier_index and app_status=3 and invoice_index in
								(select invoice_index from godown.purchase_invoice_d where product_index='$product_index') order by invoice_index desc limit 1");
								$rec_dat=getdisplaydate($rec_dat);
								if($air_stock<0)
								$air_stock=0;
								$loopd.=$product_index."|~%|~".$quantity."|~%|~".$required."|~%|~".$avg."|~%|~".$stock."|~%|~".$invoiceno."|~%|~".$dis_invoice."|~%|~".$lp_qty."|~%|~".$avgcr."|~%|~".$cstock."|~%|~".$ptype."|~%|~".$case_qty."|~%|~".$boxes."|~%|~".$order_dep_index."|~%|~".$product_display."|~%|~".$air_stock."|~%|~".$rec_dat."|~%|~".$txt_sales."|*%|*";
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
