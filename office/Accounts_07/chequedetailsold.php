<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("../Godown/mcpms_godown_ajax.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$intend_code=getnextintend($conn);
	
	//To get next employee id 
	function getnextrefid($conn)
	{
	
	$counter_id=getAfield($conn,"refno","accounts.cheque_d","order by to_number(refno,'9999999999999999999999999') desc limit 1");
	$id=explode("/", $counter_id);
	$nxtid=$id[1]+1;
	$nxt_isu_id='PAY/'.$nxtid;
	return($nxt_isu_id);
	}
	
	$nextid=getnextrefid($conn);
	
	$sup_id=isset($_POST['supplier']) && trim($_POST['supplier'] )? $_POST['supplier'] :'0';
	$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
	print("hai............supppp........".$sup_index);
	//$invoice_number=getAfield($conn,"invoiceno","godown.purchase_invoice_m","where sup_index='$sup_index'");
	//print("hai....................".$invoice_number);
	
	if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
	{
		//$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
		$intend_num=isset($_POST['intend_num']) && trim($_POST['intend_num'] )? $_POST['intend_num'] :'';
		$date=isset($_POST['iss_date']) && trim($_POST['iss_date'] )? $_POST['iss_date'] :'';
		$db_date=getdbdate($date);
		//$invo_numbr=isset($_POST['inv_no']) && trim($_POST['inv_no'] )? $_POST['inv_no'] :'';
		$bank_name=isset($_POST['bnk_name']) && trim($_POST['bnk_name'] )? $_POST['bnk_name'] :'';
		$ddnum=isset($_POST['ddno']) && trim($_POST['ddno'] )? $_POST['ddno'] :'';
		$amo=isset($_POST['amount']) && trim($_POST['amount'] )? $_POST['amount'] :'';
		$cheq_date=isset($_POST['ch_date']) && trim($_POST['ch_date'] )? $_POST['ch_date'] :'';
				$db_date=getdbdate($ch_date);

		$rems=isset($_POST['remarks']) && trim($_POST['remarks'] )? $_POST['remarks'] :'';
		
		
		/*$sup_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$sup_index'");
		$invoice_number=getAfield($conn,"invoiceno","godown.purchase_invoice_m","where sup_index='$sup_index	'");
		print("hai".$sup_name);
				print("haiiiiiiiiiiiiiiiiii".$invoice_number);*/
				
		$val=1;
		//button save 
	if(isset($_POST['butn_save'] ))
		{
			if($_POST['butn_save']=="Save")
			{
				$mesgmain=InsertQry($conn,"accounts.cheque_d","refno,issue_date,comp_id,bank,chq_date,amount,dd_no,remarks,userid,created","'$intend_num','$date','$sup_id','$bank_name','$cheq_date','$amo','ddnum','rems','$CurUsId','$today'");
				if($mesgmain==true)	print("<script>alert(' Added Sucessfully');window.parent.location.href='contactdetails.php';</script>");
				else	print("<script>alert('Adding Failed');</script>");
		     }
	    } 
		//LOCK TABLE films IN SHARE MODE; for lock
		if($_POST['butn_save']=="Save")
		{
			$begtrans="BEGIN ";
			$error=0;
			$exctrans=pg_query($conn,$begtrans);
			$intend_num=getnextintend($conn);
			if(!$num_product)
			{
				
				$sel_producto=isset($_POST['product_sel'.$val]) && trim($_POST['product_sel'.$val] )? $_POST['product_sel'.$val] :'0';
				$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$sel_producto");
				$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
				$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
				$sel_bxes=isset($_POST['txt_bx'.$val]) && trim($_POST['txt_bx'.$val] )? $_POST['txt_bx'.$val] :'';
				$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
				$sel_stock=isset($_POST['txt_stck'.$val]) && trim($_POST['txt_stck'.$val] )? $_POST['txt_stck'.$val] :0;
				$sel_mnt_req=isset($_POST['txt_mnt'.$val]) && trim($_POST['txt_mnt'.$val] )? $_POST['txt_mnt'.$val] :0;
				$sel_avg_sal=isset($_POST['txt_avg_sal'.$val]) && trim($_POST['txt_avg_sal'.$val] )? $_POST['txt_avg_sal'.$val] :0;
				$sel_inv_no=isset($_POST['txt_inv_no'.$val]) && trim($_POST['txt_inv_no'.$val] )? $_POST['txt_inv_no'.$val] :'';
				$selinv_dat=isset($_POST['txt_dat'.$val]) && trim($_POST['txt_dat'.$val] )? $_POST['txt_dat'.$val] :'';
				$sel_lp_qty=isset($_POST['txt_lp_qty'.$val]) && trim($_POST['txt_lp_qty'.$val] )? $_POST['txt_lp_qty'.$val] :0;
				$sel_cstk=isset($_POST['txt_cstk'.$val]) && trim($_POST['txt_cstk'.$val] )? $_POST['txt_cstk'.$val] :0;
				$sel_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :0;
				$comp_index="";
				$comp_id="";
				$app_status=1;
				if($selinv_dat)
				$sel_inv_dat=getdbdate($selinv_dat);
				else
				$sel_inv_dat='NULL';
				if($sel_producto && $sel_qty && $intend_num && $date)
				{
					$mesgmain=InsertQry($conn,"godown.godown_order_m","order_id,intend_date,status,userid,supplier_index,app_status","'$intend_num','$db_date','$status',$CurUsId,$sup_index,$app_status");
					if($mesgmain==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					$order_index=getAfield($conn,"order_index","godown.godown_order_m","where order_id='$intend_num'");
					if($selinv_dat)
					$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,invoice_date,lp_qty,avgcr,listorder,counter_stock","'$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_inv_dat','$sel_lp_qty','$sel_cost',0,'$sel_cstk'");
					else
					$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,lp_qty,avgcr,listorder,counter_stock","'$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_lp_qty','$sel_cost',0,'$sel_cstk'");
					if($mesgsub==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				
			}
			else
			{
				$sel_producto=isset($_POST['product_sel'.$val]) && trim($_POST['product_sel'.$val] )? $_POST['product_sel'.$val] :'0';
				$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$sel_producto");
				$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
				$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
				$sel_bxes=isset($_POST['txt_bx'.$val]) && trim($_POST['txt_bx'.$val] )? $_POST['txt_bx'.$val] :'';
				$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
				$sel_stock=isset($_POST['txt_stck'.$val]) && trim($_POST['txt_stck'.$val] )? $_POST['txt_stck'.$val] :0;
				$sel_mnt_req=isset($_POST['txt_mnt'.$val]) && trim($_POST['txt_mnt'.$val] )? $_POST['txt_mnt'.$val] :0;
				$sel_avg_sal=isset($_POST['txt_avg_sal'.$val]) && trim($_POST['txt_avg_sal'.$val] )? $_POST['txt_avg_sal'.$val] :0;
				$sel_inv_no=isset($_POST['txt_inv_no'.$val]) && trim($_POST['txt_inv_no'.$val] )? $_POST['txt_inv_no'.$val] :'';
				$selinv_dat=isset($_POST['txt_dat'.$val]) && trim($_POST['txt_dat'.$val] )? $_POST['txt_dat'.$val] :'';
				$sel_lp_qty=isset($_POST['txt_lp_qty'.$val]) && trim($_POST['txt_lp_qty'.$val] )? $_POST['txt_lp_qty'.$val] :0;
				$sel_cstk=isset($_POST['txt_cstk'.$val]) && trim($_POST['txt_cstk'.$val] )? $_POST['txt_cstk'.$val] :0;
				$sel_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :0;
				$comp_index="";
				$comp_id="";
				$app_status=1;
				if($selinv_dat)
				$sel_inv_dat=getdbdate($selinv_dat);
				else
				$sel_inv_dat='NULL';
				if($sel_producto && $sel_qty && $intend_num && $date)
				{
					$mesgmain=InsertQry($conn,"godown.godown_order_m","order_id,intend_date,status,userid,supplier_index,app_status","'$intend_num','$db_date','$status',$CurUsId,$sup_index,$app_status");
					if($mesgmain==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					$order_index=getAfield($conn,"order_index","godown.godown_order_m","where order_id='$intend_num'");
					//echo $order_index;
					if($selinv_dat)
					$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,invoice_date,lp_qty,avgcr,listorder,counter_stock","'$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_inv_dat','$sel_lp_qty','$sel_cost',0,'$sel_cstk'");
					else
					$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,lp_qty,avgcr,listorder,counter_stock","'$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_lp_qty','$sel_cost',0,'$sel_cstk'");
					if($mesgsub==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
			
			
				for($k=1;$k<$rowcnt;$k++)
				{
					$val=$numrow[$k];
					$sel_producto=isset($_POST['product_sel'.$val]) && trim($_POST['product_sel'.$val] )? $_POST['product_sel'.$val] :'0';
					$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$sel_producto");
					$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
					$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
					$sel_bxes=isset($_POST['txt_bx'.$val]) && trim($_POST['txt_bx'.$val] )? $_POST['txt_bx'.$val] :'';
					$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
					$sel_stock=isset($_POST['txt_stck'.$val]) && trim($_POST['txt_stck'.$val] )? $_POST['txt_stck'.$val] :0;
					$sel_mnt_req=isset($_POST['txt_mnt'.$val]) && trim($_POST['txt_mnt'.$val] )? $_POST['txt_mnt'.$val] :0;
					$sel_avg_sal=isset($_POST['txt_avg_sal'.$val]) && trim($_POST['txt_avg_sal'.$val] )? $_POST['txt_avg_sal'.$val] :0;
					$sel_inv_no=isset($_POST['txt_inv_no'.$val]) && trim($_POST['txt_inv_no'.$val] )? $_POST['txt_inv_no'.$val] :'';
					$selinv_dat=isset($_POST['txt_dat'.$val]) && trim($_POST['txt_dat'.$val] )? $_POST['txt_dat'.$val] :'';
					$sel_lp_qty=isset($_POST['txt_lp_qty'.$val]) && trim($_POST['txt_lp_qty'.$val] )? $_POST['txt_lp_qty'.$val] :0;
					$sel_cstk=isset($_POST['txt_cstk'.$val]) && trim($_POST['txt_cstk'.$val] )? $_POST['txt_cstk'.$val] :0;
					$sel_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :0;
					$comp_index="";
					$comp_id="";
					if($selinv_dat)
					$sel_inv_dat=getdbdate($selinv_dat);
					else
					$sel_inv_dat=NULL;
					if($sel_producto)
					{
						//$mesgmain=InsertQry($conn,"godown.godown_order_m","order_id,comp_index,comp_id,ord_date,status,userid,supplier_index","'$intend_num','$comp_index','$comp_id','$db_date','$status',$CurUsId,$sup_index");
						$order_index=getAfield($conn,"order_index","godown.godown_order_m","where order_id='$intend_num'");
						//echo $order_index;
						if($selinv_dat)
						$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,invoice_date,lp_qty,avgcr,listorder,counter_stock","'$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_inv_dat','$sel_lp_qty','$sel_cost',0,'$sel_cstk'");
						else
						$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,lp_qty,avgcr,listorder,counter_stock","'$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_lp_qty','$sel_cost',0,'$sel_cstk'");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}					
				}
		
			}
			if($error==0)
			{
				pg_query($conn,"COMMIT");
				print("<script>alert('Product Ordering Success');  window.parent.location.href='chequedetails.php';</script>");
			}
			else
			{
				print("<script>alert('Product Ordering Failed');</script>");
			}
		}
		else
		if($_POST['butn_save']=="Update" || isset($_POST['butn_appruv']))
		{
			
			$ord_date=isset($_POST['ord_dated']) && trim($_POST['ord_dated'] )? $_POST['ord_dated'] :'';
			//delete//
			$dlt_dtial=isset($_POST['delt_hid']) && trim($_POST['delt_hid'] )? $_POST['delt_hid'] :'';
			$sel_order=isset($_POST['order_index']) && trim($_POST['order_index'] )? $_POST['order_index'] :'';
			if($_POST['butn_save']=="Update")
			$app_status=2;
			else
			$app_status=3;
			$chk_apprv=getAfield($conn,"app_status","godown.godown_order_m","where order_index='$sel_order'");
			if($chk_apprv==3)
			{
				print("<script>alert('The Order Is Approved So Cannot Update');</script>");
			}
			else
			{
				$begtrans="BEGIN ";
				$error=0;
				$exctrans=pg_query($conn,$begtrans);
			
				if($dlt_dtial && $sel_order)
				{
					$ord_index = explode("~", $dlt_dtial);
					$n=sizeof($ord_index);
					
					for($i=1;$i<$n;$i++)
					{
						$sub_fiel=$ord_index[$i];
						$sel_order_dep=isset($_POST['txt_hid_id'.$sub_fiel]) && trim($_POST['txt_hid_id'.$sub_fiel] )? $_POST['txt_hid_id'.$sub_fiel] :'';
						//echo $sel_order_dep;
						if($sel_order_dep && $sel_order)
						$msg_dlt=pg_query($conn,"delete from godown.godown_order_d where order_index=$sel_order and order_dep_index=$sel_order_dep");
						if($msg_dlt==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					
				}
				if($ord_date && $date<=$ord_date)
				{
					$ord_db=getdbdate($ord_date);
					$updt_ord_stat=UpdateQry($conn,"godown.godown_order_m","ord_date='$ord_db'","where order_index='$sel_order' and intend_date<='$ord_db'");
					if($updt_ord_stat==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				$updt_app_stat=UpdateQry($conn,"godown.godown_order_m","app_status='$app_status'","where order_index='$sel_order'");
				//update and insert
				$updt_app_stat=UpdateQry($conn,"godown.godown_order_m","app_status='$app_status'","where order_index='$sel_order'");
				if($updt_app_stat==false)
				{
					pg_query($conn,"ROLLBACK");
					$error=1;
				}
				$sel_order_dep=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
				$sel_producto=isset($_POST['product_sel'.$val]) && trim($_POST['product_sel'.$val] )? $_POST['product_sel'.$val] :'0';
				$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$sel_producto");
				$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
				$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
				$sel_bxes=isset($_POST['txt_bx'.$val]) && trim($_POST['txt_bx'.$val] )? $_POST['txt_bx'.$val] :'';
				$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
				$sel_stock=isset($_POST['txt_stck'.$val]) && trim($_POST['txt_stck'.$val] )? $_POST['txt_stck'.$val] :0;
				$sel_mnt_req=isset($_POST['txt_mnt'.$val]) && trim($_POST['txt_mnt'.$val] )? $_POST['txt_mnt'.$val] :0;
				$sel_avg_sal=isset($_POST['txt_avg_sal'.$val]) && trim($_POST['txt_avg_sal'.$val] )? $_POST['txt_avg_sal'.$val] :0;
				$sel_inv_no=isset($_POST['txt_inv_no'.$val]) && trim($_POST['txt_inv_no'.$val] )? $_POST['txt_inv_no'.$val] :'';
				$selinv_dat=isset($_POST['txt_dat'.$val]) && trim($_POST['txt_dat'.$val] )? $_POST['txt_dat'.$val] :'';
				$sel_lp_qty=isset($_POST['txt_lp_qty'.$val]) && trim($_POST['txt_lp_qty'.$val] )? $_POST['txt_lp_qty'.$val] :0;
				$sel_cstk=isset($_POST['txt_cstk'.$val]) && trim($_POST['txt_cstk'.$val] )? $_POST['txt_cstk'.$val] :0;
				$sel_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :0;
				$comp_index="";
				$comp_id="";
				if($selinv_dat)
				$sel_inv_dat=getdbdate($selinv_dat);
				if($sel_order_dep)
				{
					//echo $sel_order_dep;
					if($selinv_dat)
					$mes_updat=UpdateQry($conn,"godown.godown_order_d","product_index='$sel_producto',product_id='$prodct_id',quantity='$sel_qty',required='$sel_mnt_req',avg='$sel_avg_sal',stock='$sel_stock',invoiceno='$sel_inv_no',invoice_date='$sel_inv_dat',lp_qty='$sel_lp_qty',avgcr='$sel_cost',counter_stock='$sel_cstk'","where order_dep_index='$sel_order_dep'");
					else
					$mes_updat=UpdateQry($conn,"godown.godown_order_d","product_index='$sel_producto',product_id='$prodct_id',quantity='$sel_qty',required='$sel_mnt_req',avg='$sel_avg_sal',stock='$sel_stock',invoiceno='$sel_inv_no',lp_qty='$sel_lp_qty',avgcr='$sel_cost',counter_stock='$sel_cstk'","where order_dep_index='$sel_order_dep'");
					if($mes_updat==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
				for($k=1;$k<$rowcnt;$k++)
				{
					$val=$numrow[$k];
					$sel_order_dep=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
					$sel_producto=isset($_POST['product_sel'.$val]) && trim($_POST['product_sel'.$val] )? $_POST['product_sel'.$val] :'0';
					$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$sel_producto");
					$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
					$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
					$sel_bxes=isset($_POST['txt_bx'.$val]) && trim($_POST['txt_bx'.$val] )? $_POST['txt_bx'.$val] :'';
					$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
					$sel_stock=isset($_POST['txt_stck'.$val]) && trim($_POST['txt_stck'.$val] )? $_POST['txt_stck'.$val] :0;
					$sel_mnt_req=isset($_POST['txt_mnt'.$val]) && trim($_POST['txt_mnt'.$val] )? $_POST['txt_mnt'.$val] :0;
					$sel_avg_sal=isset($_POST['txt_avg_sal'.$val]) && trim($_POST['txt_avg_sal'.$val] )? $_POST['txt_avg_sal'.$val] :0;
					$sel_inv_no=isset($_POST['txt_inv_no'.$val]) && trim($_POST['txt_inv_no'.$val] )? $_POST['txt_inv_no'.$val] :'';
					$selinv_dat=isset($_POST['txt_dat'.$val]) && trim($_POST['txt_dat'.$val] )? $_POST['txt_dat'.$val] :'';
					$sel_lp_qty=isset($_POST['txt_lp_qty'.$val]) && trim($_POST['txt_lp_qty'.$val] )? $_POST['txt_lp_qty'.$val] :'';
					$sel_cstk=isset($_POST['txt_cstk'.$val]) && trim($_POST['txt_cstk'.$val] )? $_POST['txt_cstk'.$val] :0;
					$sel_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :0;
					$comp_index="";
					$comp_id="";
					if($selinv_dat)
					$sel_inv_dat=getdbdate($selinv_dat);
					else
					$sel_inv_dat=NULL;
					
					
					if($sel_order_dep)
					{
						//echo $sel_order_dep;
						$mes_updat=UpdateQry($conn,"godown.godown_order_d","product_index='$sel_producto',product_id='$prodct_id',quantity='$sel_qty',required='$sel_mnt_req',avg='$sel_avg_sal',stock='$sel_stock',invoiceno='$sel_inv_no',invoice_date='$sel_inv_dat',lp_qty='$sel_lp_qty',avgcr='$sel_cost',counter_stock='$sel_cstk'","where order_dep_index='$sel_order_dep'");
						if($mes_updat==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					else
					if($sel_producto)
					{
						
						$order_index=getAfield($conn,"order_index","godown.godown_order_m","where order_id='$intend_num'");
						//echo $order_index;
						$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,invoice_date,lp_qty,avgcr,listorder,counter_stock","'$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_inv_dat','$sel_lp_qty','$sel_cost',0,'$sel_cstk'");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
				}
			}
			if($error==0 && $_POST['butn_save']=="Update")
			{
				pg_query($conn,"COMMIT");
				print("<script>alert('Product Details Updated Successfully'); window.parent.location.href='purchase_order.php';</script>");
			}
			
			
		
		
	
	if(isset($_POST['butn_appruv']))
	{
		$sel_order=isset($_POST['order_index']) && trim($_POST['order_index'] )? $_POST['order_index'] :'';
		$ord_date=isset($_POST['ord_dated']) && trim($_POST['ord_dated'] )? $_POST['ord_dated'] :'';
		$approve_date= date("Y-m-d H:i:s");
		
		pg_query($conn,"BEGIN");
		$error=0;
		if($ord_date)
		{
			$ord_db=getdbdate($ord_date);
			$updt_ord_stat=UpdateQry($conn,"godown.godown_order_m","ord_date='$ord_db'","where order_index='$sel_order' and intend_date<='$ord_db'");
			if($updt_ord_stat==false)
			{
				$error=1;
				pg_query($conn,"ROLLBACK");
				
			}
			//echo $error;
		}
		$app_status=3;
		$updt_app_stat=UpdateQry($conn,"godown.godown_order_m","app_status='$app_status',approve_user='$CurUsId',approve_date='$approve_date'","where order_index='$sel_order'");
		if($updt_app_stat==false)
		{
			$error=1;
			pg_query($conn,"ROLLBACK");
			
		}
		//echo $error;
		if($error==0)
		{
			pg_query($conn,"COMMIT");
			print("<script>alert('Order Approved Successfully');</script>");
		
		}
		else
		{
			print("<script>alert('Order Approve Failed');</script>");
		}
	
	}
}
}
////////////////////for pagination////////////////////////////////////////////////////////////////////////////////////////
	$FromSelVal=isset($_REQUEST['hidFromSel']) && $_REQUEST['hidFromSel'] ? $_REQUEST['hidFromSel'] : 0; 
	$GgloSel=isset($_REQUEST['gloSel']) && $_REQUEST['gloSel'] ? $_REQUEST['gloSel'] : ""; 
	$FirstReg=isset($_REQUEST['txtEntVal']) && $_REQUEST['txtEntVal'] ? $_REQUEST['txtEntVal'] : 0;
	
	
	$ActType=isset($_REQUEST['radioacttype']) && $_REQUEST['radioacttype'] ? $_REQUEST['radioacttype'] : "";
	
	if(isset($_REQUEST['cmbmaxrowdisplay']))
	{
		$_SESSION['maxrowdisplay']=$_REQUEST['cmbmaxrowdisplay'];
	}
	else
	{
	  $_SESSION['maxrowdisplay']=10;
	}
	
	$Lmt=$_SESSION['maxrowdisplay'];
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	

	<script>
	$(function() {

		$("#supplier").autocomplete({
		source: 'searchsupl_man.php',
		minLength: 1
		});
		
	});
	</script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
		function stringchknum(vlue,idv)
		{
			if (isNaN(vlue))
			{
				document.getElementById(idv).value="";
				alert("Only Numbers are Possible");
				return false;
			}
			else
			{
				return true;
			}
		}
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='purchase_order.php';
		}
		function fullvalid(btnid)
		{
			var times=document.getElementById("product_num").value;
			//alert(times);
			var flag=0;
			if(times)
			{
				var sp_vlu=times.split('~')
				var len=sp_vlu.length;
				for(var l=1;l<len;l++)
				{
					var valuel=sp_vlu[l];
					chk_vlu=document.getElementById('txt_bx'+valuel).value;
					//alert(chk_vlu);
					if(chk_vlu=="")
					{
						flag=1;
					}
					
				}
			}
			var btnvlue=document.getElementById(btnid).value;
			if(!document.getElementById("dated").value)
			{
				alert("Please Select A Date");
				document.getElementById("dated").focus();
				return false;
			}
			else
			if(document.getElementById("supplier").value==0)
			{
				alert("Please Select A Supplier");
				document.getElementById("supplier").focus();
				return false;
			}
			else
			if(document.getElementById("product_sel1").value==0)
			{
				alert("Please Select Atleast One Product");
				document.getElementById("product_sel1").focus();
				return false;
			}
			else
			if(!document.getElementById("txt_bx1").value)
			{
				alert("Please Enter No.Of Boxes");
				document.getElementById("txt_bx1").focus();
				return false;
			}
			else
			if(flag==1)
			{
				alert("Please Enter All No.Of Boxes");
				return false;
			}
			var  val = show_confirm(btnvlue);
			if(val==true)
			{
				return true;
			}
			else
			return false;
		
		}
		function show_confirm(button_name)
		{
			if(button_name == "Save")
				var r=confirm("Do you want to Save ..?");
			else if(button_name == "Update")
				var r=confirm("Do you want to Update ..?");
					
			if (r==true)
				return true;
			else
				return false;
		}
		function goaction(categ,type,svalue)
		{
			
			window.open('add_company_pdf.php?categ='+categ+'&type='+type+'&svalue='+svalue);
		}
		function goactionex(categ,type,svalue)
		{
			
			window.open('add_company_excel.php?categ='+categ+'&type='+type+'&svalue='+svalue);
		}
		function addmoreproduct()
		{
			
			var times=document.getElementById("product_num").value;
			
			if(times=="")
			{
				timesdis=2;
				
			}
			else
			{
				var sp_vlu=times.split('~')
				var len=sp_vlu.length;
				var vlaid=sp_vlu[len-1];
				timesdis=parseInt(vlaid);
				timesdis=timesdis+1;
			}
			var product_prev=timesdis-1;
			
			if(document.getElementById("product_sel"+product_prev).value==0)
			{
				alert("Please Select Product");
				document.getElementById("product_sel"+product_prev).focus();
				return false;
				
			}
			else
			if(!document.getElementById("txt_bx"+product_prev).value)
			{
				alert("Please Enter No.Of Boxes");
				document.getElementById("txt_bx"+product_prev).focus();
				return false;
			}
			else
			{
			
				document.getElementById('added'+timesdis).style.display="";
				
				vlaid=times+'~'+timesdis;
				
				document.getElementById("product_num").value=vlaid;
			}
		}
		function delproduct(im)
		{
			if(document.getElementById("butn_save").value=="Update")
			{
				var dlt=document.getElementById("delt_hid").value;
				var dlt=dlt+'~'+im;
				
				document.getElementById("delt_hid").value=dlt;
			}
			var times=document.getElementById("product_num").value;
			var sp_vlu=times.split('~')
			var len=sp_vlu.length;
			var dispvl="";
			
			for(var j=0;j<=len-1;j++)
			{
				if(sp_vlu[j]==im)
				{
					document.getElementById('added'+im).style.display="none";
					sp_vlu[j]=0;
					
				}
				if(sp_vlu[j]!="")
				{
					dispvl=dispvl+'~'+sp_vlu[j];
					
				}
				
			}
			
			document.getElementById("product_num").value=dispvl;
			
		}
		
		function goaction_office()
		{
			var order_indx=document.getElementById("order_index").value;
		 	
			window.open ('office_report.php?ord_index='+order_indx);
			
		}
		function goaction_approv()
		{
			var order_indx=document.getElementById("order_index").value;
			//alert(order_indx);
			window.open ('approve_report.php?ord_index='+order_indx);
			
		}
		function goaction_word()
		{
			var order_indx=document.getElementById("order_index").value;
			//alert(order_indx);
			window.open ('approve_report_word.php?ord_index='+order_indx);
			
		}
		function goaction_approv_word()
		{
			var order_indx=document.getElementById("order_index").value;
			//alert(order_indx);
			window.open ('approve_word.php?ord_index='+order_indx);
			
		}
		function checkorder()
		{
			
			if(!document.getElementById("ord_dated").value)
			{
				alert("Please Enter Order Date");
				document.getElementById("ord_dated").focus();
				return false;
			}
			
		}
		/*function loadorder()
		{
		    var h=2;
		    document.getElementById("order_sel_box").innerHTML="<input type=\"checkbox\" id=\"chk_order_no\"  name=\"chk_order_no\" value="1">";
		}*/
	</script>
	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	</style>
</head>
<body>
	<form id="frm" name="frm" method="post" action="">
	<div id="loading" align="center" style=" 
				width: 100%;
		   height: 100%;
		   top: 0px;
		   left: 0px;
		   position: fixed;
		   display: none;
		   opacity: 0.7;
		   background-color: #fff;
		   z-index: 100;
		   text-align: center;" > 
	  <p align="center" style="font-size: large; top:50px; left:30px;">
	
		<img align="" src="../images/processing.gif" width="5%" height="5%" style="position: absolute;
  top: 350px;
  left: 520px;
  z-index: 100; ">
		
	  </p>
</div>
	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<input type="hidden" name="order_index" id="order_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
	<table width="100%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>Cheque Issue/Clearance</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="103%" height="477">
			<tr>
				
		  		<td height="25" colspan="5" ><legend>Cheque Issue Details</legend></td>
		 		 <td></td>
		  	</tr>
			<tr>
			<td width="18%" align="right"><label class="fontlabel">
			  <div align="left">Ref No </div>
			</label></td>
			  <td width="1%" rowspan="11" align="left">:</td>
			<td width="27%" align="left" ><input type="text" name="intend_num" id="intend_num" value="<?php print($nextid); ?>" class="txtboxreadonly" maxlength="20" >			  </td>
			<td width="23%" rowspan="11" align="left"><label class="fontlabel">
			<div align="left">Invoice No <span class="mandatory">*</span></div>
			  </div>
			</label></td>
			<td width="1%" rowspan="11">:</td>
	   <td width="30%" rowspan="11"><div id="order_sel_box" style='
					height:200px;  
					display: block;
					padding: 8px 20px 5px 10px;
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;
					width: 200px;'>
                     </div>	</td>
		</tr>
			<tr>
			  <td width="18%" align="right">supplier ID </td>
			  <td align="left" ><input type="text" name="supplier" id="supplier"  class="txtbox" onBlur="loadOrder_product(this,'Load_Supplier');"></td>
		  </tr>
			<tr>
			  <td width="18%" align="right">Issue Date <span class="mandatory">*</span></td>
			  <td align="left" ><input type="text" name="iss_date" id="iss_date" value="<?php echo $curnt_date; ?>" class="txtbox" maxlength="50" readonly="readonly" >
		      <img src="../images/cal.gif" width="20" height="19" border="0" align="absmiddle" id="cal12"/></td>
		  </tr>
			<tr>
			  <td width="18%" align="right">Invoice No <span class="mandatory">*</span></td>
			  <td align="left" ><input type="text" name="inv_no" id="inv_no" class="txtbox" onBlur="return ajaxpagemcpms('Load_product');" maxlength="20"></td>
		  </tr>
			<tr>
			  <td width="18%" align="right">Remarks <span class="mandatory">*</span></td>
			  <td align="left" ><textarea name="remarks" cols="10" id="remarks"></textarea></td>
		  </tr>
			<tr>
			  <td width="18%" align="right">&nbsp;</td>
			  <td align="left" ><input type="text" name="bnk_name" id="bnk_name" class="txtbox" onBlur="return ajaxpagemcpms('Load_product');" maxlength="20"></td>
		  </tr>
			<tr>
			  <td width="18%" align="right">&nbsp;</td>
			  <td align="left" >&nbsp;</td>
		  </tr>
			<tr>
			  <td width="18%" align="right">&nbsp;</td>
			  <td align="left" >&nbsp;</td>
		  </tr>
			<tr>
			  <td width="18%" align="right">&nbsp;</td>
			  <td align="left" >&nbsp;</td>
		  </tr>
			<tr>
			  <td width="18%" align="right">&nbsp;</td>
			  <td align="left" >&nbsp;</td>
		  </tr>
			<tr>
			  <td width="18%" align="right">&nbsp;</td>
			  <td align="left" >&nbsp;</td>
		  </tr>
		<tr>
			<td width="18%" align="left"><label class="fontlabel">
			<div align="left"></div>
			</label></td>
			<td width="1%" align="left">:</td>
			<td width="27%" align="left">&nbsp;
             </td>
			<td width="23%" align="left"><label class="fontlabel"> 
			  <div align="left"><span class="mandatory">DD No
			    </span>		        </div>
			</label></td>
			<td width="1%">:</td>
			<td width="30%"><input type="text" name="ddno" id="ddno"  class="textboxsmall1" onBlur="" autofocus="autofocus" maxlength="10">			</td>
		</tr>
<tr>
			<td width="18%" align="left"><label class="fontlabel">
			<div align="left"></div>
			</label></td>
			<td width="1%" align="left">:</td>
			<td width="27%" align="left">		    <script type="text/javascript">
				Calendar.setup({
				inputField : "iss_date",
				ifFormat : "%d/%m/%Y",
				button : "cal12"
				}); 
			</script></td>
			
			<td width="23%" align="left"><label class="fontlabel">
			  <div align="left">Amount</div>
			</label></td>
			<td width="1%">:</td>
			<td width="30%"><input type="text" name="amount" id="amount" class="txtbox" maxlength="50"></td>
		</tr><tr>
			<td width="18%" align="left"><label class="fontlabel">
			<div align="left"></div>
			  </div>
			</label></td>
			<td width="1%" align="left">:</td>
			<td width="27%" align="left">&nbsp;</td>
			
			<td width="23%" align="left"><label class="fontlabel">
			  <div align="left">Cheque Date </div>
			</label></td>
			<td width="1%">:</td>
			<td width="30%"><input type="text" name="ch_date" id="ch_date" value="<?php echo $curnt_date; ?>" class="txtbox" maxlength="50" readonly="readonly" >
			  <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "ch_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script>	</td>
			
		</tr>
		<tr>
		  <td width="18%" align="left"><label class="fontlabel">
			<div align="left"></div>
			  </div>
			</label></td>
		  <td align="left">:</td>
		  <td align="left">&nbsp;</td>
		  <td>&nbsp;</td>
		  <td>&nbsp;</td>
		  </tr>
		<tr>
			<td width="18%" height="55" align="left"><label class="fontlabel">
			<div align="left">Bank Name <span class="mandatory">*</span></div>
			<td width="1%" align="left">:</td>
			<td width="27%" align="left">&nbsp;</td>
			
			<td width="23%" align="left">&nbsp;</td>
			<td width="1%">&nbsp;</td>
			<td width="30%">&nbsp;</td>
		</tr>		
	    </table>
		<div id="date_div" style="display:none; ">
		<table width="100%" height="49">
		<tr>
			<td width="23%" align="left"><label class="fontlabel">Order Date</label></td>
			<td>:
			  <input type="text" name="ord_dated" id="ord_dated"  class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
			  <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
		      <script type="text/javascript">
				Calendar.setup({
				inputField : "ord_dated",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			  </script></td>
			<td width="18%" align="left"></td>
			<td width="1%"></td>
			<td width="18%">			 
		    </td></tr>
		</table>
		</div>
		<div id="manufctr_div" style="display:none; ">
		<table width="70%" height="49" bgcolor="#CCCCCC" align="center">
		<tr><td colspan="5" align="center">Previous Purchase Order Details</td></tr>
		<tr>
		</tr>
		<tr>
			<td width="13%"></td>
			<td width="25%" align="left" class="smallabel12">Last Order Number :</td>
			<td width="22%" id="tdintend" class="smallabel11"></td>
		    <td width="25%" class="smallabel12">Order Date :</td>
			<td width="15%" id="tdorddate" class="smallabel11"></td>
		</tr>
		<tr>
			<td></td>
			<td width="25%" align="left" class="smallabel12">No.Of Product Ordered :</td>
			<td id="tdordqty" class="smallabel11"></td>
			<td class="smallabel12">No.Of Product Received :</td>
			<td id="tdrecvqty" class="smallabel11"></td>
		</tr>
		<tr>
			<td></td>
			<td width="25%" align="left" class="smallabel12">Received Date :</td>
			<td id="tdrecvdat" class="smallabel11"></td>
			<td class="smallabel12">Status :</td>
			<td id="tdstatu" class="smallabel11"></td>
		</tr>
		<tr>
			<td></td>
			<td width="25%" align="left" class="smallabel12">Invoice Number :</td>
			<td id="tdinvoice" class="smallabel11"></td>
			<td class="smallabel12"></td>
			<td  class="smallabel11"></td>
		</tr>
		</table>
		</div>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
		<tr>
			<td align="center"><div align="center">
			  <input type="submit" name="butn_appruv" id="butn_appruv" class="button1m" value="Approve" onClick="return checkorder();" style="display:none; "> 
			  <input type="submit" name="butn_save" id="butn_save" class="button1m" value="Save" onClick="return fullvalid(this.id);"> 
			  <input type="button" name="butn_print_off" id="butn_print_off" class="button1m" value="Indent Print" onClick="return goaction_office();" style="display:none;">
			  <input type="button" name="butn_word_off" id="butn_word_off" class="button1m" value="Indent Word" onClick="return goaction_word();" style="display:none;">
			  <input type="button" name="butn_print_apprv" id="butn_print_apprv" class="button1m" value="Order Print" onClick="return goaction_approv();" style="display:none;"> 
			  <input type="button" name="butn_word_apprv" id="butn_word_apprv" class="button1m" value="Order word" onClick="return goaction_approv_word();" style="display:none;">			  
			  <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();">
			  </div></td>
			<td width="1%">&nbsp;</td>
			<td width="1%"></td>
			
		</tr>
	  </table>
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="cheque_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="21%" >a</th>
		<th width="26%" >b</th>
		<th width="20%" >be</th>
		<th width="20%" >c</th>
		<th width="18%" >d</th>
		<th width="18%" >Approve Status</th>
		<th width="15%">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >a</th>
		<th >b</th>
		<th >c </th>
		<th >d</th>
		<th >d</th>
		<th >Approve Status</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table>-->
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#cheque_grid').DataTable({
					 "order": [ 6, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 6 }],
					"sAjaxSource": "cheque_grid.php"
				});
				
		  		$('#cheque_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#cheque_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr>
	</table>
	</form>
</body>
</html>
<?php
	///////////////Get Next Intend Number/////////////////////////////////////////////////////////////////////////////////////////
	function getnextintend($conn)
	{
		$cryr=date('y');
		$rslt=pg_query($conn,"select max(order_index) as order from godown.godown_order_m where created=(select max(created) from godown.godown_order_m)");
		$myRow=pg_fetch_object($rslt);
		if($myRow)
		{
			$order_indx=$myRow->order;
			if($order_indx)
			{
				$order_id=getAfield($conn,"order_id","godown.godown_order_m","where order_index=$order_indx");
				$id=explode("/", $order_id);
				if($cryr==$id[3])
				{
					$nxtid=$id[0]+1;
					$nxt_intnt_id=$nxtid.'/CP/MCH/'.$cryr;
				}
				else
				{
					$nxtid=1;
					$nxt_intnt_id=$nxtid.'/CP/MCH/'.$cryr;
				}
			}
			else
			{
				$nxtid=1;
				$nxt_intnt_id=$nxtid.'/CP/MCH/'.$cryr;
			}
		}
		
		return($nxt_intnt_id);
	}
	
?>