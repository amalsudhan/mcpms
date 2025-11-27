<?php
    include("../Functions/commonfns.php");
	$conn = dbconnect();
	$fn =	$_GET['funct'];
	$GloId = $_GET['dat'];
	$invoice_d_id=$_GET['invoice_d_id'];
	$RetStr="$GloId|";
	$extra_data=$_GET['extra_data'];
	//$GloId='Load_Invoice_D';
	switch($GloId)
	{
		case 'Load_Invoice_ALL':
		 {   
		 	$push_array=array();
			$chkQRY=pg_query($conn,"select invoice_index from godown.purchase_invoice_m where invoiceno='$fn'");
			if(!pg_num_rows($chkQRY))
			{
					$array=array('Load_Invoice_ALL','0');
					 array_push($push_array,$array);
			}
			else
			{
					$array=array('Load_Invoice_ALL','1');
					 array_push($push_array,$array);
					 $selQRY1=pg_query($conn,"SELECT invoice_index, invoiceno, invoice_date, 
								   lrno, despatchedby, amount, sup_index, supplier, rec_date, 
								   adj_amount, remarks, taxon,app_status,stock_checked  FROM godown.purchase_invoice_m where invoiceno='$fn'");
					while($row1=pg_fetch_object($selQRY1))
					{
							$invoice_index=$row1->invoice_index;
							$invoiceno=$row1->invoiceno;
							$invoice_date=getdisplaydate($row1->invoice_date);
							$lrno=$row1->lrno;
							$despatchedby=$row1->despatchedby;
							$amount=$row1->amount;
							$sup_index=$row1->sup_index;
							$supplier=$row1->supplier;
							$sup_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$sup_index");
							$gst_num=getAfield($conn,"gst_number","parameter.supplier_m","where sup_index=$sup_index");
							$rec_date=getdisplaydate($row1->rec_date);
							$adj_amount=$row1->adj_amount;
							$remarks=$row1->remarks;
							$taxon=$row1->taxon;
							$app_status=$row1->app_status;
							$stock_checked=$row1->stock_checked;
							$payable=$amount - $adj_amount;
							$data_array=array($invoice_index,$invoiceno,$invoice_date,$lrno,$despatchedby,$amount,$sup_index,$supplier,$rec_date,$adj_amount,$remarks,$taxon,$app_status,$stock_checked,$sup_name,$payable,$gst_num);
							 array_push($push_array,$data_array);
					}
					$selQRY2=pg_query($conn,"SELECT product_index, 
									batch_id, expiry_date, pack , qty, free, replaced, mrp, cr, sr, 
								   amount, er, st, discount, supplier_rate, order_index, orderno,manualentryflag,cgst,sgst,igst,ugst
									FROM godown.purchase_invoice_d where invoiceno='$fn'");
					while($row2=pg_fetch_object($selQRY2))
					{
							$product_index=$row2->product_index;
							$prod_desc1=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
							$prod_type=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
							$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
							$comp_index=getAfield($conn,"comp_index","parameter.product_m","where product_index='$product_index'");
							$mfgr=getAfield($conn,"company_name","parameter.company_m","where comp_index='$comp_index'");
							$hsn=getAfield($conn,"hsn_code","parameter.product_m","where product_index='$product_index'");
							$batch_id=trim($row2->batch_id);
							$expiry_date=getdisplayexpiry1($row2->expiry_date);
							$pack=$row2->pack;
							$qty=$row2->qty;
							$free=$row2->free;
							$replaced=$row2->replaced;
							$tot_qty=$qty+$free+$replaced;
							$mrp=$row2->mrp;
							$cr=$row2->cr;
							$cr=round($cr,2);
							$sr=$row2->sr;
							$amount=$row2->amount;
							$er=$row2->er;
							$st=$row2->st;
							$cgst=$row2->cgst;
							$sgst=$row2->sgst;
							$igst=$row2->igst;
							$ugst=$row2->ugst;
							$tgst=$cgst + $sgst+$igst+$ugst;
							$manualentryflag=$row2->manualentryflag;
							$discount=$row2->discount;
							$supplier_rate=$row2->supplier_rate;
							$tax_amnt=$cr-$supplier_rate;
							$order_index=$row2->order_index;
							$orderno=$row2->orderno;
							$prod_desc=$prod_desc1."**".$product_index."/".$order_index;
							$data_array2=array($product_index,$prod_desc,$batch_id,$expiry_date,$pack,$qty,$free,$replaced,$mrp,$supplier_rate,$sr,$amount,$er,$st,$discount,$cr,$order_index,$orderno,$prod_type,$comp_id,$manualentryflag,$tot_qty,$tax_amnt,$hsn,$cgst,$sgst,$igst,$ugst,$tgst);
							
							//$data_array2=array($product_index,$prod_desc,$batch_id,$expiry_date,$pack,$qty,$free,$replaced,$mrp,$supplier_rate,$sr,$amount,$er,$st,$discount,$cr,$order_index,$orderno,$prod_type,$comp_id,$manualentryflag,$tot_qty,$tax_amnt);
							 array_push($push_array,$data_array2);
					}
			}
			//print_r( $push_array);
			//echo $push_array[1][0];
			echo json_encode($push_array);
			//return ($ret);
			break;
	 	}
		case 'Load_Invoice_D':
		 {   
		 	$push_array=array('Load_Invoice_D',$invoice_d_id);
			//$comp_id_sel="SELECT distinct(comp_index) from parameter.supplier_d where sup_id='$fn'"
		 	//where supplier_index=625 and status='Pending' 
			$qry=pg_query($conn,"select ptype,description,comp_id,case_qty,hsn_code from parameter.product_m where product_index =$fn  ");
			while($row=pg_fetch_object($qry))
			{
					$ptype=$row->ptype; 
					$description=$row->description; 
					$comp_id=$row->comp_id; 
					$case_qty=$row->case_qty; 
					$hsn_code=$row->hsn_code; 
					$dat_array=array($ptype,$comp_id,$case_qty,$description,$hsn_code);
					//echo $dat_array[1];
					 array_push($push_array,$dat_array);
			}
			
			//print_r( $push_array);
			//echo $push_array[1][0];
			echo json_encode($push_array);
			//return ($ret);
			break;
	 	}
		case 'Load_Ord_Prod':
		 {   
		 	$push_array=array('Load_Ord_Prod');
			//$comp_id_sel="SELECT distinct(comp_index) from parameter.supplier_d where sup_id='$fn'"
		 	//where supplier_index=625 and status='Pending' 
			$qry=pg_query($conn,"select product_index,description from parameter.product_m where product_index in
			(SELECT distinct(product_index) from godown.godown_order_d where order_index='$fn')   ");
			while($row=pg_fetch_object($qry))
			{
					$product_index=$row->product_index;
					$product_index.=",".$fn;
					$description=$row->description; 
					$dat_array=array($product_index,$description);
					//echo $dat_array[1];
					 array_push($push_array,$dat_array);
			}
			
			//print_r( $push_array);
			//echo $push_array[1][0];
			echo json_encode($push_array);
			//return ($ret);
			break;
	 	}
		
		
		case 'Load_Supplier':
		 {   
		 	$push_array=array('Load_Supplier');
			//$comp_id_sel="SELECT distinct(comp_index) from parameter.supplier_d where sup_id='$fn'"
		 	//where supplier_index=625 and status='Pending' 
			//array_push($extra_data);
			if($fn)
			$supplier_index=getAfield($conn,"sup_index","parameter.supplier_d","where sup_id='$fn'");
			
			//$qry=pg_query($conn,"select order_index,order_id from godown.godown_order_m where supplier_index='$supplier_index' 
			//and (status='Pending' or  status='Delivered') and app_status=3  ");
			$qry=pg_query($conn,"select order_index,order_id from godown.godown_order_m where supplier_index='$supplier_index' 
			 and status='Pending'  and app_status=3 order by order_id desc ") ;
			while($row=pg_fetch_object($qry))
			{
					$order_index=$row->order_index;
					$order_id=$row->order_id; 
					$dat_array=array($order_index,$order_id);
					//echo $dat_array[1];
					 array_push($push_array,$dat_array);
			}
			$chk_prvice=getAfield($conn,"invoiceno","godown.purchase_invoice_m","where supplier='$fn' and app_status!=3 order by invoice_index desc limit 1");
			if($chk_prvice)
			$chk_rslt=1;
			else
			$chk_rslt=2;
			array_push($push_array,$chk_rslt);
			array_push($push_array,$chk_prvice,$order_id);
			//print_r( $push_array);
			//echo $push_array[1][0];
			echo json_encode($push_array);
			//return ($ret);
			break;
	 	}
		case 'Edit_consignment_receipt':
		 {   
			$qry=pg_query($conn,"select * from godown.consignment_m where consignment_index='$fn' ");
			while($row=pg_fetch_object($qry))
			{
					$consignment_index=$row->consignment_index;
					$consignment_no=$row->consignment_no; 
					$comp_index=$row->comp_index; 
					$comp_id=$row->comp_id;
					$carrier=$row->carrier;
            		$address=$row->address;
					$city=$row->city;
					$state=$row->state;
					$freight=$row->freight;
					$despatch_date=getdisplaydate($row->despatch_date);
					$received_date=getdisplaydate($row->received_date); 
            		$billno=$row->billno; 
					$value=$row->value; 
					$packages=$row->packages; 
					$user_id=$row->user_id; 
					$topay=$row->topay; 
					$userid=$row->userid;
					$state_id=$row->state_id;
			}
			print("$GloId|@|$consignment_index|~%|~$consignment_no|~%|~$comp_index|~%|~$carrier|~%|~$address|~%|~$city|~%|~$state_id|~%|~$freight|~%|~$despatch_date|~%|~$received_date|~%|~$billno|~%|~$value|~%|~$packages|~%|~$topay");
			break;
	 	}
		
		
		default : break ;
	}		
	
	
?>
