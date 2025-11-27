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
				$SQR=pg_query($conn,"select * from counter.counter_damaged_stock_m where counter_index=$fn and status='P' and app_status=3 and cdamage_date >'2017-09-24'  order by cdamage_index desc");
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
		case 'Address_dtls':
		{   
			if($fn)
			{
				$SQR=pg_query($conn,"select * from parameter.company_m where comp_id='$fn'");
				if($SQR)
				{
					while($rows=pg_fetch_object($SQR))
					{
						$address=$rows->address;
						$city=$rows->city;
						$state=$rows->state;
						$pincode=$rows->pincode;
						$loop.=$address."|~%|~".$city."|~%|~".$state."|~%|~".$pincode."|*%|*";
							
					}
						
				}
			}
			print("$GloId|@|$loop");
			break;
	 	}
		case 'Load_company':
		{   
			if($fn)
			{
				$SQR=pg_query($conn,"select comp_index,comp_id from parameter.supplier_d where sup_id='$fn' order by comp_id  asc");
				if($SQR)
				{
					while($rows=pg_fetch_object($SQR))
					{
						$comp_index=$rows->comp_index;
						$comp_id=$rows->comp_id;
						$company_name=getAfield($conn,"company_name","parameter.company_m","where comp_index=$comp_index");
						//$cdamage_date=getdisplaydate($rows->cdamage_date);
						//$new_cdamageid=$cdamage_id.' '.$cdamage_date;
						//$loop.=$comp_index."|~%|~".$comp_id."|*%|*";
						$loop.=$comp_index."|~%|~".$company_name."|*%|*";
							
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
							$stock_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id'");
							$qty_issued=$rows->quantity;
							
							$loop.=$cdamage_dep_index."|~%|~".$description."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$batch_id."|~%|~".$dis_expire."|~%|~".$cr."|~%|~".$qty_issued."|~%|~".$product_index."|~%|~".$stock_index."|*%|*";
							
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
									
									$batch_id=trim($row_s->batch_id);
									$stock_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id'");
									$expiry_date=$row_s->expiry_date;
									$dis_expire1=getdisplaydate($expiry_date);
									$newdate=split('/',$dis_expire1);
									$dis_expire=$newdate[1].'/'.$newdate[2];
									$rate=$row_s->rate;
									$qty_issued=getAfield($conn,"quantity","counter.counter_damaged_stock_d","where product_index='$product_index'  and batch_id='$batch_id' and cdamage_index='$cdamage_index'");
									$qty_received=$row_s->qty_received;
									$amount=$qty_received*$rate;
									$total=$total+$amount;
									$loopd.=$description."|~%|~".$ptype."|~%|~".$comp_id."|~%|~".$batch_id."|~%|~".$dis_expire."|~%|~".$rate."|~%|~".$qty_issued."|~%|~".$qty_received."|~%|~".$amount."|~%|~".$product_index."|~%|~".$stock_index."|*%|*";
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
							$address=getAfield($conn,"address","parameter.company_m","where comp_id='$comp_id'");
							$city=getAfield($conn,"city","parameter.company_m","where comp_id='$comp_id'");
							$state=getAfield($conn,"state","parameter.company_m","where comp_id='$comp_id'");
							$pincode=getAfield($conn,"pincode","parameter.company_m","where comp_id='$comp_id'");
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
							$loopm=$despatch_index."|~%|~".$despatch_id."|~%|~".$dis_des_dat."|~%|~".$comp_id."|~%|~".$dtype."|~%|~".$mode."|~%|~".$receiptno."|~%|~".$courier_name."|~%|~".$courier_charge."|~%|~".$remarks."|~%|~".$app_stat."|~%|~".$address."|~%|~".$city."|~%|~".$state."|~%|~".$pincode;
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
										$hsn=getAfield($conn,"hsn_code","parameter.product_m","where product_index='$product_index'");
										$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
									}
									$batch_id=trim($row_s->batch_id);
									//$stock_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id'");
									//$sr=$row_s->sr;
									
									$expiry_date=getAfield($conn,"expiry_date","godown.exgodown_receipt_d","where product_index='$product_index' and batch_id='$batch_id' ");
									$dis_expire1=getdisplaydate($expiry_date);
									$newdate=split('/',$dis_expire1);
									$dis_expire=$newdate[1].'/'.$newdate[2];
									$invoiceno=$row_s->invoiceno;
									$sr=$row_s->sr;
									$cr=getAfield($conn,"cr","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
									$supr1=getAfield($conn,"supplier_rate","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");

									$pack=getAfield($conn,"pack","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
										if($pack >1)
										//$supr=round($supr1/$pack,2);
										$supr=round($supr1/$pack,4);
										else
										$supr=$supr1;
									$disc=getAfield($conn,"discount","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
									$tax=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
									if($tax==0)
									{
									$tax=getAfield($conn,"st","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date' ");
									}
									if($disc > 0)
									{
									$newsupr=$supr-($supr *( $disc/100));
									}
									else
									{
									$newsupr=$supr;
									}
									$tax_amt=$newsupr * ($tax/100);
									$quantity=$row_s->quantity;
									//$amount=$quantity* ($newsupr + $tax_amt);
									$amount=$quantity * $cr;
									$total=$total+$amount;
									$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where despatch_stat=0 and batch_id='$batch_id'
									and product_index='$product_index'  and expiry_date='$expiry_date' and xreceipt_index in (select xreceipt_index from godown.exgodown_receipt_m 
									where ptype='$dtype')");
									$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
									and product_index='$product_index' ");
									//if($app_stat==3)
									//$blnz_qty=($qty_received-$qty_despatch)+$quantity;
									//else
									//$blnz_qty=$qty_received-$qty_despatch;
									$blnz_qty=$qty_received;
									
									
									//$blnz_qty=$qty_received-$qty_despatch+;*/
									/*if($dtype=='B')
									{
									$blnz_qty=getAfield($conn,"banned","godown.stock_godown_m","where  product_index='$product_index' and batch_id='$batch_id' ");
									}
									else if($dtype=='D')
									{
									$blnz_qty=getAfield($conn,"damaged","godown.stock_godown_m","where  product_index='$product_index' and batch_id='$batch_id' ");
									}
									else if($dtype=='E')
									{
									$blnz_qty=getAfield($conn,"expired","godown.stock_godown_m","where  product_index='$product_index' and batch_id='$batch_id' ");
									}
									else if($dtype=='S')
									{
									$blnz_qty=getAfield($conn,"slowmoving","godown.stock_godown_m","where  product_index='$product_index' and batch_id='$batch_id' ");
									}
									else if($dtype=='P')
									{
									$blnz_qty=getAfield($conn,"pricerevision","godown.stock_godown_m","where  product_index='$product_index' and batch_id='$batch_id' ");
									}*/
									$loopd.=$description."|~%|~".$ptype."|~%|~".$dtype."|~%|~".$batch_id."|~%|~".$dis_expire."|~%|~".$invoiceno."|~%|~".$newsupr."|~%|~".$quantity."|~%|~".$amount."|~%|~".$blnz_qty."|~%|~".$despatch_dep_index."|~%|~".$product_index."|~%|~".$hsn."|~%|~".$tax_amt."|~%|~".$cr."|*%|*";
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
	 	case 'suplierAddress_dtls':
		{
		    if ($fn) {
		        $SQR = pg_query($conn, "SELECT * FROM parameter.supplier_m WHERE sup_id='$fn'");
		        if ($SQR) {
		            while ($rows = pg_fetch_object($SQR)) {
		                $address = $rows->address;
		                $city = $rows->city;
		                $state = $rows->state;
		                $pincode = $rows->pincode;
		                $qury="SELECT * FROM parameter.supplier_m WHERE sup_id=$fn";

		                $loop .= $address . "|~%|~" . $city . "|~%|~" . $state . "|~%|~" . $pincode . "|*%|*";
		            }
		        }
		    }
		    print("$GloId|@|$loop");
		    break;
		}

		default : break ;
	}		
	
	
?>
