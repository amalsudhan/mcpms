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
	$counter_indx=8;
	switch($GloId)
	{
		
		case 'Load_transfrid':
		{   
			if($fn)
			{
				$SQR=pg_query($conn,"select * from counter.counter_damaged_stock_m where counter_index=$fn and status='P' and app_status=3 order by cdamage_index desc");
				if($SQR)
				{
					while($rows=pg_fetch_object($SQR))
					{
						$cdamage_index=$rows->cdamage_index;
						$cdamage_id=$rows->cdamage_id;
						$cdamage_date=getdisplaydate($rows->cdamage_date);
						$new_cdamageid=$cdamage_id.' '.$cdamage_date;
						$loop.=$cdamage_index."|~%|~".$new_cdamageid."|*%|*";
							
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
				$damageindx=$serch[1];
				if($selected)
				{
					$SQR=pg_query($conn,"select * from counter.counter_damaged_stock_d where cdamage_index=$damageindx order by cdamage_dep_index");
					
					if($SQR)
					{
						while($rows=pg_fetch_object($SQR))
						{
							$cdamage_dep_index=$rows->cdamage_dep_index;
							$product_index=$rows->product_index;
							$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
							$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
							$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
							$batch_id=$rows->batch_id;
							$expiry_date=$rows->expiry_date;
							$dis_expire=getdisplaydate($expiry_date);
							$sr=$rows->rate;
							$cr=getAfield($conn,"cr","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id'");
							$qty_issued=$rows->quantity;
							
							$loop.=$cdamage_dep_index."|~%|~".$description."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$batch_id."|~%|~".$dis_expire."|~%|~".$cr."|~%|~".$qty_issued."|*%|*";
							
						}
						
						
					}
				}
				
				
			}
			print("$GloId|@|$loop");
			break;
	 	}
		case 'Edit_recipt_badstock':
		 {  
		 	
			if($fn)
			{
				$SQR=pg_query($conn,"select * from godown.exgodown_receipt_m where xreceipt_index=$fn");
					
					if($SQR)
					{
						if($rows=pg_fetch_object($SQR))
						{
							$xreceipt_index=$rows->xreceipt_index;
							$xreceipt_id=$rows->xreceipt_id;
							$xreceipt_date=$rows->xreceipt_date;
							$dis_res_dat=getdisplaydate($xreceipt_date);
							$xfrom=$rows->xfrom;
							$xfrom_indx=getAfield($conn,"counter_index","parameter.counter_m","where counter_id='$xfrom'");
							$transfer_id=$rows->transfer_id;
							$cdamage_index=getAfield($conn,"cdamage_index","counter.counter_damaged_stock_m","where cdamage_id='$transfer_id'");
							
							$loopm=$xreceipt_index."|~%|~".$xreceipt_id."|~%|~".$dis_res_dat."|~%|~".$xfrom_indx."|~%|~".$transfer_id."|~%|~".$cdamage_index;
							$SQR_sub=pg_query($conn,"select * from godown.exgodown_receipt_d where xreceipt_index='$fn' order by xreceipt_dep_index");
							if($SQR_sub)
							{
								while($row_s=pg_fetch_object($SQR_sub))
								{
									$xreceipt_dep_index=$row_s->xreceipt_dep_index;
									$product_index=$row_s->product_index;
									$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
									$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
									$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
									
									$batch_id=$row_s->batch_id;
									$expiry_date=$row_s->expiry_date;
									$dis_expire=getdisplaydate($expiry_date);
									$rate=$row_s->rate;
									$qty_issued=getAfield($conn,"quantity","counter.counter_damaged_stock_d","where product_index='$product_index' and cdamage_index='$cdamage_index'");
									$qty_received=$row_s->qty_received;
									$amount=$qty_received*$rate;
									$total=$total+$amount;
									$loopd.=$description."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$batch_id."|~%|~".$dis_expire."|~%|~".$rate."|~%|~".$qty_issued."|~%|~".$qty_received."|~%|~".$amount."|*%|*";
								}
							}
							
						}
						
						
					}
				
				
			}
			print("$GloId|@|$loopm|@|$loopd|@|$total");
			break;
	 	}
		
		case 'Edit_despatch_stock':
		 {  
		 	
			if($fn)
			{
				$SQR=pg_query($conn,"select * from godown.despatch_m where despatch_index=$fn");
					
					if($SQR)
					{
						if($rows=pg_fetch_object($SQR))
						{
							$despatch_index=$rows->despatch_index;
							$despatch_id=$rows->despatch_id;
							$despatch_date=$rows->despatch_date;
							$dis_des_dat=getdisplaydate($despatch_date);
							$comp_id=$rows->comp_id;
							$amount=$rows->amount;
							$despatch_mode=$rows->despatch_mode;
							if($despatch_mode=='Courier')
							$mode=1;
							else
							if($despatch_mode=='Lorry')
							$mode=2;
							$receiptno=$rows->receiptno;
							$courier_name=$rows->courier_name;
							$courier_charge=$rows->courier_charge;
							$remarks=$rows->remarks;
							$dtype=$rows->dtype;
							$app_stat=$rows->app_stat;
							$loopm=$despatch_index."|~%|~".$despatch_id."|~%|~".$dis_des_dat."|~%|~".$comp_id."|~%|~".$dtype."|~%|~".$mode."|~%|~".$receiptno."|~%|~".$courier_name."|~%|~".$courier_charge."|~%|~".$remarks."|~%|~".$app_stat;
							$SQR_sub=pg_query($conn,"select * from godown.despatch_d where despatch_index='$fn' order by despatch_dep_index");
							if($SQR_sub)
							{
								while($row_s=pg_fetch_object($SQR_sub))
								{
									$despatch_dep_index=$row_s->despatch_dep_index;
									$product_index=$row_s->product_index;
									$dtype=$row_s->dtype;
									if($product_index)
									{
										$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
										$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
									}
									$batch_id=$row_s->batch_id;
									$sr=$row_s->sr;
									$expiry_date=getAfield($conn,"expiry_date","godown.exgodown_receipt_d","where product_index='$product_index' and batch_id='$batch_id' and rate='$sr'");
									$dis_expire=getdisplaydate($expiry_date);
									$invoiceno=$row_s->invoiceno;
									$quantity=$row_s->quantity;
									$amount=$quantity*$sr;
									$total=$total+$amount;
									$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where despatch_stat=0 and batch_id='$batch_id'
					and product_index='$product_index' and rate='$sr' and expiry_date='$expiry_date'");
						$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
					and product_index='$product_index' and sr='$sr'");
						$blnz_qty=$qty_received-$qty_despatch;
									$loopd.=$description."|~%|~".$ptype."|~%|~".$dtype."|~%|~".$batch_id."|~%|~".$dis_expire."|~%|~".$invoiceno."|~%|~".$sr."|~%|~".$quantity."|~%|~".$amount."|~%|~".$blnz_qty."|~%|~".$despatch_dep_index."|*%|*";
								}
							}
							
						}
						
						
					}
				
				
			}
			print("$GloId|@|$loopm|@|$loopd|@|$total");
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
				$type=$serch[2];
				$cmpany=$serch[3];
				if($serch[0]==1)
				{
					if($serch[1])
					{
						$a="SELECT *
						FROM parameter.product_m where product_index IN(select product_index from godown.exgodown_receipt_d where 
						despatch_stat=0 and xreceipt_index IN (select xreceipt_index from godown.exgodown_receipt_m where ptype='$type'))
						and comp_id='$cmpany' and description like '$strup%' or description like '$strlw%' or description like '$strfir%' order by description";
						
						$SQR=pg_query($conn,"SELECT *
						FROM parameter.product_m where product_index IN(select product_index from godown.exgodown_receipt_d where 
						despatch_stat=0 and xreceipt_index IN (select xreceipt_index from godown.exgodown_receipt_m where ptype='$type'))
						and comp_id='$cmpany' and (description like '$strup%' or description like '$strlw%' or description like '$strfir%') order by description");
					}
				}
				else
				if($serch[0]==2)
				{
					if($serch[1])
					{
						$SQR=pg_query($conn,"SELECT *
						FROM parameter.product_m where product_index IN(select product_index from godown.exgodown_receipt_d where 
						despatch_stat=0 and xreceipt_index IN (select xreceipt_index from godown.exgodown_receipt_m where ptype='$type'))
						and comp_id='$cmpany' and (ptype like '$strup%' or ptype like '$strlw%' or ptype like '$strfir%') order by description");
					}
				}
				else
				if($serch[0]==3)
				{
					if($serch[1])
					{
						$SQR=pg_query($conn,"SELECT *
						FROM parameter.product_m where product_index IN(select product_index from godown.exgodown_receipt_d where 
						despatch_stat=0 and xreceipt_index IN (select xreceipt_index from godown.exgodown_receipt_m where ptype='$type'))
						and comp_id='$cmpany' and (comp_id like '$strup%' or comp_id like '$strlw%' or comp_id like '$strfir%') order by description");
					}
				}
				else
				if($serch[0]==4)
				{
					if($serch[1])
					{
						$SQR=pg_query($conn,"SELECT *
						FROM parameter.product_m where product_index IN(select product_index from godown.exgodown_receipt_d where 
						despatch_stat=0 and xreceipt_index IN (select xreceipt_index from godown.exgodown_receipt_m where ptype='$type'))
						and comp_id='$cmpany' and (chemical_name like '$strup%' or chemical_name like '$strlw%' or chemical_name like '$strfir%') order by description");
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
		default : break ;
	}		
	
	
?>
