<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Expiry/mcpmsajaxexpire.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");
	//include("../Expiry/mcpmsexpire.js");
	//include("../Counter/mcpmsajaxcoun.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if($counter_index=="") $counter_index =0;
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_desptch'];
	$_SESSION['pster_desptch']=$encripted_menuidies;
	
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=1;
 	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//$savefunc=1;$updatefunc=1;$approvfunc=1;
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;

	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	$desp_code=getnextrefrnum($conn);
	
	///////////////Get Next reference number/////////////////////////////////////////////////////////////////////////////////////////
	function getnextrefrnum($conn)
	{
		$cryr=date('y');
		$rslt=pg_query($conn,"select max(despatch_index) as des from godown.despatch_m");
		$myRow=pg_fetch_object($rslt);
		$despch_indx=$myRow->des;
		if($despch_indx)
		{
			$despatch_id=getAfield($conn,"despatch_id","godown.despatch_m","where despatch_index='$despch_indx'");
			$id=explode("/", $despatch_id);
			$nxt_id=$id[1]+1;
		}
		else
			$nxt_id=1;
		
		$nxt_rct_id='DES/'.$nxt_id;
		return($nxt_rct_id);
		
	}
	
	if(isset($_POST['butn_edit']))
	{
	$despatch_id=isset($_POST["refr_num"]) && $_POST["refr_num"] ? test_input($_POST["refr_num"]) : '';
	$receiptno=isset($_POST["txt_recpt_num"]) && $_POST["txt_recpt_num"] ? test_input($_POST["txt_recpt_num"]) : '';
	$courier_name=isset($_POST["txt_courier"]) && $_POST["txt_courier"] ? test_input($_POST["txt_courier"]) : '';
	$courier_charge=isset($_POST["txt_charge"]) && $_POST["txt_charge"] ? test_input($_POST["txt_charge"]) : 0;
	if($despatch_id && $receiptno && $courier_name && $courier_charge)
	{
	$mes_updat=UpdateQry($conn,"godown.despatch_m","courier_name='$courier_name',courier_charge=$courier_charge,receiptno=$receiptno","where despatch_id='$despatch_id'");
		if($mes_updat==false)
		{
			//pg_query($conn,"ROLLBACK");
			$error=1;
		}
		else
		{
			/*print("<script>alert('Details Updated Successfully');</script>");*/
			print("<script>alert('Details Updated Successfully'); window.parent.location.href='despatch.php';</script>");
		}
	}
	else
	print("<script>alert('Please Fill Courier details and receipt number');</script>");
	}
		
	if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
	{	
		$suppliername=isset($_POST["suppliername"]) && $_POST["suppliername"] ? test_input($_POST["suppliername"]) : '';
		$address=isset($_POST["txt_address"]) && $_POST["txt_address"] ? test_input($_POST["txt_address"]) : '';
		$city=isset($_POST["txt_city"]) && $_POST["txt_city"] ? test_input($_POST["txt_city"]) : '';
		$state=isset($_POST["txt_state"]) && $_POST["txt_state"] ? test_input($_POST["txt_state"]) : '';
		$pincode=isset($_POST["txt_pincode"]) && $_POST["txt_pincode"] ? test_input($_POST["txt_pincode"]) : '';
		$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
		$despatch_id=isset($_POST["refr_num"]) && $_POST["refr_num"] ? test_input($_POST["refr_num"]) : '';
		$date=isset($_POST["dated"]) && $_POST["dated"] ? test_input($_POST["dated"]) : '';
		$db_date=getdbdate($date);
		//$dtype=isset($_POST["sel_type"]) && $_POST["sel_type"] ? test_input($_POST["sel_type"]) : '0';
		$dtype_top=isset($_POST["sel_type_top"]) && $_POST["sel_type_top"] ? test_input($_POST["sel_type_top"]) : '0';
		$comp_id=isset($_POST["txt_cmpany"]) && $_POST["txt_cmpany"] ? test_input($_POST["txt_cmpany"]) : '';
		if($comp_id)
			$comp_index=getAfield($conn,"comp_index","parameter.company_m","where comp_id='$comp_id'");
		$amount=isset($_POST["txt_totl"]) && $_POST["txt_totl"] ? test_input($_POST["txt_totl"]) : 0;
		$replaced=0;
		$invoiceno_m="";
		$despatch_mode=isset($_POST["desp_mode"]) && $_POST["desp_mode"] ? test_input($_POST["desp_mode"]) : '0';
		if($despatch_mode==1)
			$mode="Courier";
		else
		if($despatch_mode==2)
			$mode="Lorry";
		$receiptno=isset($_POST["txt_recpt_num"]) && $_POST["txt_recpt_num"] ? test_input($_POST["txt_recpt_num"]) : '';
		$courier_name=isset($_POST["txt_courier"]) && $_POST["txt_courier"] ? test_input($_POST["txt_courier"]) : '';
		$courier_charge=isset($_POST["txt_charge"]) && $_POST["txt_charge"] ? test_input($_POST["txt_charge"]) : 0;
		$remarks=isset($_POST["txt_remark"]) && $_POST["txt_remark"] ? test_input($_POST["txt_remark"]) : '';
		$app_stat=1;
		$val=1;
		
		if($_POST['butn_save']=="Save")
		{
			$begtrans="BEGIN ";
			$error=0;
			$stock_chk=0;
			$exctrans=pg_query($conn,$begtrans);
			$despatch_id=getnextrefrnum($conn);
			$sel_order=isset($_POST["desp_index"]) && $_POST["desp_index"] ? test_input($_POST["desp_index"]) : '';
			if(!$num_product)
			{
				$prdct_name=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
				$prdct_type=isset($_POST["txt_type".$val]) && $_POST["txt_type".$val] ? test_input($_POST["txt_type".$val]) : '';
				$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
				if($prodct_index)
				{
				$prodct_index=$prodct_index;
				}			
				else if($prdct_name && $prdct_type!='')
				$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name' and ptype='$prdct_type' and comp_id='$comp_id'");
				else if($prdct_name)
				$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name' and comp_id='$comp_id'");
				if($prodct_index)
				$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
				
				$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
				$quantity=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :0;
				$stock=isset($_POST['txt_stock'.$val]) && trim($_POST['txt_stock'.$val] )? $_POST['txt_stock'.$val] :0;
				
				$sr=isset($_POST["txt_cr".$val]) && $_POST["txt_cr".$val] ? test_input($_POST["txt_cr".$val]) : 0;
				$invoiceno=isset($_POST["txt_invdat".$val]) && $_POST["txt_invdat".$val] ? test_input($_POST["txt_invdat".$val]) : '';
				$dtype=isset($_POST["sel_type".$val]) && $_POST["sel_type".$val] ? test_input($_POST["sel_type".$val]) : '0';
				
				if($despatch_id && $date && $comp_index && $amount && $prodct_index)
				{
					/* $qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
					and product_index='$prodct_index' ");
					$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
					and product_index='$prodct_index' ");*/
					// echo $q1="select sum(qty_received) from godown.exgodown_receipt_d where batch_id='$batch_id'
					// and product_index='$prodct_index' and xreceipt_index in (select xreceipt_index from godown.exgodown_receipt_m where ptype='$dtype')";
					// echo $q2="select sum(quantity) from godown.exgodown_receipt_d where batch_id='$batch_id'
					// and product_index='$prodct_index' and xreceipt_index in (select xreceipt_index from godown.exgodown_receipt_m where ptype='$dtype')";

					$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
					and product_index='$prodct_index' and xreceipt_index in (select xreceipt_index from godown.exgodown_receipt_m where ptype='$dtype')");
					$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
					and product_index='$prodct_index' and dtype='$dtype' and 
					despatch_index in (select despatch_index from godown.despatch_m where app_stat=1 and despatch_id='$despatch_id')");
					$blnz_qty=$qty_received-$qty_despatch;
					
					if($blnz_qty>0 && $quantity<=$blnz_qty)
					{
						$mesgmain=InsertQry($conn,"godown.despatch_m","despatch_id,despatch_date,dtype,comp_index,comp_id,amount,replaced,invoiceno,despatch_mode,receiptno,courier_name,courier_charge,remarks,userid,app_stat,suplier_id",
						"'$despatch_id','$db_date','$dtype_top','$comp_index','$comp_id','$amount','$replaced','$invoiceno_m','$mode','$receiptno','$courier_name','$courier_charge','$remarks','$CurUsId','$app_stat','$suppliername'");
						$updt_app_stat_comp=UpdateQry($conn,"parameter.company_m","address='$address',city='$city',state='$state',pincode='$pincode'","where comp_id='$comp_id'");
						if($mesgmain==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
						$despatch_index=getAfield($conn,"despatch_index","godown.despatch_m","where despatch_id='$despatch_id'");
						if($despatch_index)
						$mesgsub=InsertQry($conn,"godown.despatch_d","despatch_index,despatch_id,product_index,product_id,batch_id,quantity,sr,invoiceno,dtype",
						"'$despatch_index','$despatch_id','$prodct_index','$product_id','$batch_id','$quantity','$sr','$invoiceno','$dtype'");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					else
					{
						$stock_chk=1;
						pg_query($conn,"ROLLBACK");
						$error=1;
						
					}
				}
				
			}
			else
			{
				$prdct_name=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
				$prdct_type=isset($_POST["txt_type".$val]) && $_POST["txt_type".$val] ? test_input($_POST["txt_type".$val]) : '';
				$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
				if($prodct_index)
				{
				$prodct_index=$prodct_index;
				}			
				else if($prdct_name && $prdct_type!='')
				$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name' and ptype='$prdct_type' and comp_id='$comp_id'");
				else if($prdct_name)
				 $prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name' and comp_id='$comp_id'");

				if($prodct_index)
				$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
				
				$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
				$quantity=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :0;
				$sr=isset($_POST["txt_cr".$val]) && $_POST["txt_cr".$val] ? test_input($_POST["txt_cr".$val]) : 0;
				$invoiceno=isset($_POST["txt_invdat".$val]) && $_POST["txt_invdat".$val] ? test_input($_POST["txt_invdat".$val]) : '';
				$dtype=isset($_POST["sel_type".$val]) && $_POST["sel_type".$val] ? test_input($_POST["sel_type".$val]) : '0';
				if($despatch_id && $date && $comp_index && $amount && $prodct_index)
				{
					/*$Qry="select qty_received from godown.exgodown_receipt_d where despatch_stat=0 and batch_id='$batch_id'
					and product_index='$prodct_index' and rate='$sr'";*/
					/*$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
					and product_index='$prodct_index' ");
					$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
					and product_index='$prodct_index' ");*/
					$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
					and product_index='$prodct_index' and xreceipt_index in (select xreceipt_index from godown.exgodown_receipt_m where ptype='$dtype')");
					$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
					and product_index='$prodct_index' and dtype='$dtype' and 
					despatch_index in (select despatch_index from godown.despatch_m where app_stat=1 and despatch_id='$despatch_id')");
					$blnz_qty=$qty_received-$qty_despatch;
					
					if($blnz_qty>0 && $quantity<=$blnz_qty)
					{
						$mesgmain=InsertQry($conn,"godown.despatch_m","despatch_id,despatch_date,dtype,comp_index,comp_id,amount,replaced,invoiceno,despatch_mode,receiptno,courier_name,courier_charge,remarks,userid,app_stat",
						"'$despatch_id','$db_date','$dtype_top','$comp_index','$comp_id','$amount','$replaced','$invoiceno','$mode','$receiptno','$courier_name','$courier_charge','$remarks','$CurUsId','$app_stat'");
						$updt_app_stat_comp=UpdateQry($conn,"parameter.company_m","address='$address',city='$city',state='$state',pincode='$pincode'","where comp_id='$comp_id'");
						if($mesgmain==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
						$despatch_index=getAfield($conn,"despatch_index","godown.despatch_m","where despatch_id='$despatch_id'");
						if($despatch_index)
						$mesgsub=InsertQry($conn,"godown.despatch_d","despatch_index,despatch_id,product_index,product_id,batch_id,quantity,sr,invoiceno,dtype",
						"'$despatch_index','$despatch_id','$prodct_index','$product_id','$batch_id','$quantity','$sr','$invoiceno','$dtype'");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					else
					{
						$stock_chk=1;
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
			
			
				for($k=1;$k<$rowcnt;$k++)
				{
					$val=$numrow[$k];
					$prdct_name=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
				$prdct_type=isset($_POST["txt_type".$val]) && $_POST["txt_type".$val] ? test_input($_POST["txt_type".$val]) : '';
				$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
				if($prodct_index)
				{
				$prodct_index=$prodct_index;
				}			
				else if($prdct_name && $prdct_type!='')
				$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name' and ptype='$prdct_type' and comp_id='$comp_id'");
				else if($prdct_name)
				 $prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name' and comp_id='$comp_id' ");
					if($prodct_index)
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					
					$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
					$quantity=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :0;
					$sr=isset($_POST["txt_cr".$val]) && $_POST["txt_cr".$val] ? test_input($_POST["txt_cr".$val]) : 0;
					$invoiceno=isset($_POST["txt_invdat".$val]) && $_POST["txt_invdat".$val] ? test_input($_POST["txt_invdat".$val]) : '';
					$dtype=isset($_POST["sel_type".$val]) && $_POST["sel_type".$val] ? test_input($_POST["sel_type".$val]) : '0';
					if($despatch_id && $date && $comp_index && $amount && $prodct_index)
					{
						/*$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
						and product_index='$prodct_index' ");
						$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
						and product_index='$prodct_index' ");*/
						$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
					and product_index='$prodct_index' and xreceipt_index in (select xreceipt_index from godown.exgodown_receipt_m where ptype='$dtype')");
					$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
					and product_index='$prodct_index' and dtype='$dtype' and 
					despatch_index in (select despatch_index from godown.despatch_m where app_stat=1 and despatch_id='$despatch_id')");
						$blnz_qty=$qty_received-$qty_despatch;
						
						if($blnz_qty>0 && $quantity<=$blnz_qty)
						{
							$despatch_index=getAfield($conn,"despatch_index","godown.despatch_m","where despatch_id='$despatch_id'");
							if($despatch_index)
							$mesgsub=InsertQry($conn,"godown.despatch_d","despatch_index,despatch_id,product_index,product_id,batch_id,quantity,sr,invoiceno,dtype",
							"'$despatch_index','$despatch_id','$prodct_index','$product_id','$batch_id','$quantity','$sr','$invoiceno','$dtype'");
							$updt_app_stat_comp=UpdateQry($conn,"parameter.company_m","address='$address',city='$city',state='$state',pincode='$pincode'","where comp_id='$comp_id'");
							if($mesgsub==false)
							{
								pg_query($conn,"ROLLBACK");
								$error=1;
							}
						}
						else
						{
							$stock_chk=1;
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}					
				}
		
			}
			$activityflag=2;
			$activity_table_name='godown.despatch_m';
			$activity_table_index1=getmaximumvalue('despatch_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($stock_chk==1)
			{
				print("<script>alert('Entered Stock Not Availabe');</script>");
			
			}
			else
			if($error==0 && $stock_chk==0 && $activityqry==1)
			{
			  
				pg_query($conn,"COMMIT");
				print("<script>alert('Transfering Success');  window.parent.location.href='despatch.php';</script>");
			}
			else
			{
				print("<script>alert('Transfering Failed');</script>");
			}
			
				
		}
		else
		if($_POST['butn_save']=="Update" || isset($_POST['butn_appruv']))
		{
			
			
			//delete//
			$dlt_dtial=isset($_POST['delt_hid']) && trim($_POST['delt_hid'] )? $_POST['delt_hid'] :'';
			$sel_order=isset($_POST["desp_index"]) && $_POST["desp_index"] ? test_input($_POST["desp_index"]) : '';
			$app_status=2;
			$stock_chk=0;
			$chk_apprv=getAfield($conn,"app_stat","godown.despatch_m","where despatch_index='$sel_order'");
			if($chk_apprv==3)
			{
				print("<script>alert('The Stock Details Approved So Cannot Update');</script>");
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
						$despatch_dep_index=isset($_POST['txt_hid_id'.$sub_fiel]) && trim($_POST['txt_hid_id'.$sub_fiel] )? $_POST['txt_hid_id'.$sub_fiel] :'';
						
						if($despatch_dep_index && $sel_order)
						$msg_dlt=pg_query($conn,"delete from godown.despatch_d where despatch_index=$sel_order and despatch_dep_index=$despatch_dep_index");
						if($msg_dlt==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					
				}
					
				//update and insert
				
				$updt_app_stat=UpdateQry($conn,"godown.despatch_m","app_stat='$app_status',amount='$amount'","where despatch_index='$sel_order'");
				$updt_app_stat_comp=UpdateQry($conn,"parameter.company_m","address='$address',city='$city',state='$state',pincode='$pincode'","where comp_id='$comp_id'");
				if($updt_app_stat==false)
				{
					pg_query($conn,"ROLLBACK");
					$error=1;
				}
				$sel_order_dep=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
				$prdct_name=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
				$prdct_type=isset($_POST["txt_type".$val]) && $_POST["txt_type".$val] ? test_input($_POST["txt_type".$val]) : '';
				$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
				if($prodct_index)
				{
				$prodct_index=$prodct_index;
				}			
				else if($prdct_name && $prdct_type!='')
				$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name' and ptype='$prdct_type' and comp_id='$comp_id'");
				else if($prdct_name)
				 $prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name' and comp_id='$comp_id'");
				if($prodct_index)
				$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
				
				$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
				 $quantity=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :0;
				$stock=isset($_POST['txt_stock'.$val]) && trim($_POST['txt_stock'.$val] )? $_POST['txt_stock'.$val] :0;
				$sr=isset($_POST["txt_cr".$val]) && $_POST["txt_cr".$val] ? test_input($_POST["txt_cr".$val]) : 0;
				$invoiceno=isset($_POST["txt_invdat".$val]) && $_POST["txt_invdat".$val] ? test_input($_POST["txt_invdat".$val]) : '';
				$dtype=isset($_POST["sel_type".$val]) && $_POST["sel_type".$val] ? test_input($_POST["sel_type".$val]) : '0';
				if($despatch_id && $date && $comp_index && $amount && $prodct_index && $sel_order_dep)
				{
					$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
					and product_index='$prodct_index' and xreceipt_index in (select xreceipt_index from godown.exgodown_receipt_m where ptype='$dtype')");
					$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
					and product_index='$prodct_index' and dtype='$dtype' and 
					despatch_index in (select despatch_index from godown.despatch_m where app_stat=1 and despatch_id='$despatch_id')");
					$blnz_qty=$qty_received-$qty_despatch;
					if($blnz_qty>0 && $quantity<=$blnz_qty)
					{
						
						$mes_updat=UpdateQry($conn,"godown.despatch_d","product_index='$prodct_index',product_id='$product_id',batch_id='$batch_id',quantity='$quantity',invoiceno='$invoiceno',dtype='$dtype'","where despatch_dep_index='$sel_order_dep'");
						$updt_app_stat_comp=UpdateQry($conn,"parameter.company_m","address='$address',city='$city',state='$state',pincode='$pincode'","where comp_id='$comp_id'");
						if($mes_updat==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					else
					{
						$stock_chk=1;
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					//echo $stock_chk;
				}
				$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
				for($k=1;$k<$rowcnt;$k++)
				{
					$val=$numrow[$k];
					$sel_order_dep=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
					$prdct_name=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
					$prdct_type=isset($_POST["txt_type".$val]) && $_POST["txt_type".$val] ? test_input($_POST["txt_type".$val]) : '';
					$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
					if($prodct_index)
					{
					$prodct_index=$prodct_index;
					}			
					else if($prdct_name && $prdct_type!='')
					$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name' and ptype='$prdct_type' and comp_id='$comp_id'");
					else if($prdct_name)
					 $prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name' and comp_id='$comp_id'");
					if($prodct_index)
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index' ");
					
					$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
					$batch_id=trim($batch_id);
					$quantity=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :0;
					$stock=isset($_POST['txt_stock'.$val]) && trim($_POST['txt_stock'.$val] )? $_POST['txt_stock'.$val] :0;
					$sr=isset($_POST["txt_cr".$val]) && $_POST["txt_cr".$val] ? test_input($_POST["txt_cr".$val]) : 0;
					$invoiceno=isset($_POST["txt_invdat".$val]) && $_POST["txt_invdat".$val] ? test_input($_POST["txt_invdat".$val]) : '';
					$dtype=isset($_POST["sel_type".$val]) && $_POST["sel_type".$val] ? test_input($_POST["sel_type".$val]) : '0';
				
					if($despatch_id && $date && $comp_index && $amount && $prodct_index && $sel_order_dep)
					{
						/*$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
						and product_index='$prodct_index' ");
						$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
						and product_index='$prodct_index' and 
						despatch_index=(select despatch_index from godown.despatch_m where app_stat=1 and despatch_index='$sel_order')");*/
						$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
					and product_index='$prodct_index' and xreceipt_index in (select xreceipt_index from godown.exgodown_receipt_m where ptype='$dtype')");
					$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
					and product_index='$prodct_index' and dtype='$dtype' and 
					despatch_index in (select despatch_index from godown.despatch_m where app_stat=1 and despatch_id='$despatch_id')");
						$blnz_qty=$qty_received-$qty_despatch;
						
						if($blnz_qty>0 && $quantity<=$blnz_qty)
						{
							
							
							$mes_updat=UpdateQry($conn,"godown.despatch_d","product_index='$prodct_index',product_id='$product_id',batch_id='$batch_id',quantity='$quantity',invoiceno='$invoiceno',dtype='$dtype'","where despatch_dep_index='$sel_order_dep'");
							$updt_app_stat_comp=UpdateQry($conn,"parameter.company_m","address='$address',city='$city',state='$state',pincode='$pincode'","where comp_id='$comp_id'");
							if($mes_updat==false)
							{
								pg_query($conn,"ROLLBACK");
								$error=1;
							}
						}
						else
						{
							$stock_chk=1;
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					else
					if($despatch_id && $date && $comp_index && $amount && $prodct_index)
					{
						/*$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
						and product_index='$prodct_index' ");
						$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
						and product_index='$prodct_index' and 
						despatch_index=(select despatch_index from godown.despatch_m where app_stat=1 and despatch_index='$sel_order')");*/
						$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
					and product_index='$prodct_index' and xreceipt_index in (select xreceipt_index from godown.exgodown_receipt_m where ptype='$dtype')");
					$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
					and product_index='$prodct_index' and dtype='$dtype' and 
					despatch_index in (select despatch_index from godown.despatch_m where app_stat=1 and despatch_id='$despatch_id')");
						$blnz_qty=$qty_received-$qty_despatch;
						
						if($blnz_qty>0 && $quantity<=$blnz_qty)
						{
							$despatch_index=getAfield($conn,"despatch_index","godown.despatch_m","where despatch_id='$despatch_id'");
							$mesgsub=InsertQry($conn,"godown.despatch_d","despatch_index,despatch_id,product_index,product_id,batch_id,quantity,sr,invoiceno,dtype",
							"'$despatch_index','$despatch_id','$prodct_index','$product_id','$batch_id','$quantity','$sr','$invoiceno','$dtype'");
							$updt_app_stat_comp=UpdateQry($conn,"parameter.company_m","address='$address',city='$city',state='$state',pincode='$pincode'","where comp_id='$comp_id'");
							if($mesgsub==false)
							{
								pg_query($conn,"ROLLBACK");
								$error=1;
							}
						}
						else
						{
							$stock_chk=1;
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}	
				}
			$activityflag=3;
			$activity_table_name='godown.despatch_m';
			$activity_table_index1=getmaximumvalue('despatch_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				if($stock_chk==1)
				{
					print("<script>alert('Stock Not Availabe In Godown');</script>");
				}
				else
				if($error==0 && $stock_chk==0 && $_POST['butn_save']=="Update" && $activityqry==1)
				{
					pg_query($conn,"COMMIT");
					print("<script>alert('Despatch Details Updated Successfully'); window.parent.location.href='despatch.php';</script>");
				}
				
			}
		
	if(isset($_POST['butn_appruv']))
	{
		 $sel_order=isset($_POST["desp_index"]) && $_POST["desp_index"] ? test_input($_POST["desp_index"]) : '';
		$app_status=3;
		$stock_not=0;
		$begtrans="BEGIN ";
		$error=0;
		$exctrans=pg_query($conn,$begtrans);
		$sql_qry="select * from godown.despatch_d where despatch_id in (select despatch_id from godown.despatch_m where despatch_index='$sel_order')";
		$reslt_q=pg_query($conn,$sql_qry);
		while($rows=pg_fetch_object($reslt_q))
		{
			$despatch_dep_index=$rows->despatch_dep_index;
			$product_index=$rows->product_index;
			$batch_id=$rows->batch_id;
			$sr=$rows->sr;
			$dtype=$rows->dtype;
			$quantity=$rows->quantity;
			if($dtype=='D')
			{
				//if($pdt_xfrom=='Godown')
				$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","damaged=damaged-$quantity","where product_index='$product_index' and batch_id='$batch_id'");
				//else
				//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","damaged=damaged+$quantity","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$xfrom");
				if($updt_stk_gdnm==false)
				{
					$error=1;
					break;
				}
			}
			else
			if($dtype=='B')
			{
				//if($pdt_xfrom=='Godown')
				$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","banned=banned-$quantity","where product_index='$product_index' and batch_id='$batch_id'");
				//else
				//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","banned=banned+$quantity","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$xfrom");
				if($updt_stk_gdnm==false)
				{
					$error=1;
					break;
				}
			}
			else
			if($dtype=='E')
			{
				//if($pdt_xfrom=='Godown')
				$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","expired=expired-$quantity","where product_index='$product_index' and batch_id='$batch_id'");
				//else
				//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","expired=expired+$quantity","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$xfrom");
				if($updt_stk_gdnm==false)
				{
					$error=1;
					break;
				}
			}
			else
			if($dtype=='P')
			{
				//if($pdt_xfrom=='Godown')
				$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","pricerevision=pricerevision-$quantity","where product_index='$product_index' and batch_id='$batch_id'");
				//else
				//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","pricerevision=pricerevision+$quantity","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$xfrom");
				if($updt_stk_gdnm==false)
				{
					$error=1;
					break;
				}
			}
			else
			if($dtype=='S')
			{
				//if($pdt_xfrom=='Godown')
				$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","slowmoving=slowmoving-$quantity","where product_index='$product_index' and batch_id='$batch_id'");
				//else
				//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","slowmoving=slowmoving+$quantity","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$xfrom");
				if($updt_stk_gdnm==false)
				{
					$error=1;
					break;
				}
			}
			else
			if($dtype=='W')
			{
				//if($pdt_xfrom=='Godown')
				$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","withoutorder=withoutorder-$quantity","where product_index='$product_index' and batch_id='$batch_id'");
				//else
				//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","slowmoving=slowmoving+$quantity","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$xfrom");
				if($updt_stk_gdnm==false)
				{
					$error=1;
					break;
				}
			}
			
		}
		
		if($stock_not==1)
		{
			$error=1;
			pg_query($conn,"ROLLBACK");
		}
		$approve_date=date("Y-m-d H:i:s");
		$updt_stk_gdnm=UpdateQry($conn,"godown.despatch_m","app_stat='$app_status',approve_user='$CurUsId',approve_date='$approve_date'","where despatch_index='$sel_order'");
		$updt_app_stat_comp=UpdateQry($conn,"parameter.company_m","address='$address',city='$city',state='$state',pincode='$pincode'","where comp_id='$comp_id'");
		if($updt_stk_gdnm==false)
		{
			$error=1;
			pg_query($conn,"ROLLBACK");
		}
		$activityflag=5;
		$activity_table_name='godown.despatch_m';
		$activity_table_index1=getmaximumvalue('despatch_index',$activity_table_name,'');
		$activity_table_index=$activity_table_index1-1;
		$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		if($error==0 && $activityqry==1)
		{
			pg_query($conn,"COMMIT");
			/*print("<script>alert('Details Approved Successfully');</script>");*/
			print("<script>alert('Details Approved Successfully'); window.parent.location.href='despatch.php';</script>");
		
		}
		else
		{
			print("<script>alert('Details Approve Failed');</script>");
		}
	}
}
}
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

		$( "#txt_cmpany" ).autocomplete({
		source: 'search_cmpany_exp.php',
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
$(document).keypress(function(k)
	{
		
		//console.log(k.keyCode);		
			if (k.keyCode == 13) 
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
			var val=confirm("Do yo want to add more product");
			
			if(val==true)
			{
			addmoreproduct();
			document.getElementById("txt_product"+timesdis).focus();
			return false;
			}
			else
			{
			
			document.getElementById("btn_save").focus();
			var valsave=confirm("Do yo want to save");
			if(valsave==true)
			{
			return true;
			}
			else
			return false;
			}
			}
		
	});
	function product_exst_chk()
	{
			var times=document.getElementById("product_num").value; 
			split_value=new Array();
			split_value=times.split('~')
			split_value[0]=1;
			data_missing=0;
			for(i=0; i<split_value.length;i++)
			{
			 
					if(!document.getElementById('txt_product'+split_value[i]).value.trim())
					{
							alert('Please choose a product');
							document.getElementById('txt_product'+split_value[i]).focus();
							data_missing=1;
							break;
					}
					else if(!document.getElementById('txt_qty'+split_value[i]).value.trim())
					{
							alert('Please enter a quantity');
							document.getElementById('txt_qty'+split_value[i]).focus();
							data_missing=1;
							break;
					}
					
			}
			if(data_missing==1)
			return false;
			else
			return true;
	}
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='despatch.php';
		}
		function fullvalid(btnid)
		{
			/*var times=document.getElementById("product_num").value;
			//alert(times);
			var flag=0;
			if(times)
			{
				var sp_vlu=times.split('~')
				var len=sp_vlu.length;
				for(var l=1;l<len;l++)
				{
					var valuel=sp_vlu[l];
					chk_vlu=document.getElementById('txt_recived'+valuel).value;
					//alert(chk_vlu);
					if(chk_vlu=="")
					{
						flag=1;
					}
					
				}
			}*/
			
			var btnvlue=document.getElementById(btnid).value;
			if(!document.getElementById("refr_num").value)
			{
				alert("Please Enter Reference Number");
				document.getElementById("refr_num").focus();
				return false;
			}
			else
			if(!document.getElementById("dated").value)
			{
				alert("Please Enter Despatch Date");
				document.getElementById("dated").focus();
				return false;
			}
			else
			if(!document.getElementById("txt_cmpany").value)
			{
				alert("Please Select Company Id");
				document.getElementById("txt_cmpany").focus();
				return false;
			}
			else
			if(document.getElementById("desp_mode").value==0)
			{
				alert("Please Select Despatch Mode");
				document.getElementById("desp_mode").focus();
				return false;
			}
			
			else if(product_exst_chk()==false)
				{
						return false;
				}
			
			 var times=document.getElementById("product_num").value;
							if(times)
							{
							var sp_vlu=times.split('~');
							var len=sp_vlu.length;
							}
							
							var myuid = new Array();
							var mybatchid = new Array();
							var times=document.getElementById("product_num").value;
							var sp_vluArray=times.split('~')
							var lenofArray=sp_vluArray.length;
							
							
							if(!len)len=1;
							//alert("count="+len);
							for(var i=1; i<=len; i++) {
							
							
							
							//alert(sp_vlu[i]);
							var newval=i-1;
							var Orgvaluel=sp_vluArray[newval];
							
							if(i>1) var valuel=Orgvaluel;
							else var valuel=i;
							if(document.getElementById('txt_product'+valuel).value && document.getElementById('txt_batch'+valuel).value) {
							//alert(document.getElementById('txt_prod_code'+valuel).value);
							myuid[i]=document.getElementById('txt_product'+valuel).value;
							mybatchid[i]=document.getElementById('txt_batch'+valuel).value;
							
								for(var k=1;k<i;k++)
								{
								//alert("Inside k="+k);
									if(document.getElementById('txt_product'+valuel).value  && document.getElementById('txt_batch'+valuel).value)
									{
									var uids=document.getElementById('txt_product'+valuel).value;
									var bids=document.getElementById('txt_batch'+valuel).value;
									var productStr=document.getElementById('txt_product'+valuel).value;
									var uidarr=myuid[k];
									var bidarr=mybatchid[k];
									uids=uids.trim();uidarr=uidarr.trim();
									bids=bids.trim();bidarr=bidarr.trim();
									//alert(uids+"    "+ uidarr);
										if(uids==uidarr && (bids==bidarr))
										{
										//alert(uids+" In   "+ uidarr);
										
										alert('Sorry'    +" "+   productStr   +' Product Repeated.');
										return false;
										}
									//return false;
									}
								
								}
							   }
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
		else if(button_name == "Approve")
			var r=confirm("Do you want to Approve ..?");
			if (r==true)
				return true;
			else
				return false;
		}
		
		
		function goaction_office()
		{
			var despatch_index=document.getElementById("desp_index").value;
			var dtype=document.getElementById("sel_type_top").value;
			
			window.open ('despatch_report.php?despatch_index='+despatch_index+'&sval='+dtype);
			
		}
		function goaction_word()
		{
			var despatch_index=document.getElementById("desp_index").value;
			
			window.open ('despatch_word.php?despatch_index='+despatch_index);
			
		}
		
		/*function calculate_amount(qtyty,id)
		{
			var rate=document.getElementById("txt_cr"+id).value;
			var amount=qtyty*rate;
			document.getElementById("txt_amnt"+id).value=amount.toFixed(2);;
			var totl=document.getElementById("txt_totl").value;
			if(!totl)
			totl=0.0;
			totl = parseFloat(totl);
			amount = parseFloat(amount);
			totl=totl+amount;
			document.getElementById("txt_totl").value=totl;
			var times=document.getElementById("product_num").value;
			if(times)
			{
				var sp_vlu=times.split('~')
				var sum=0.0;
				var len=sp_vlu.length;
				var totl1=document.getElementById("txt_amnt1").value;
				for(var l=1;l<=len-1;l++)
				{
					var valuel=sp_vlu[l];
					var totl=document.getElementById("txt_amnt"+valuel).value;
					totl = parseFloat(totl);
					sum= parseFloat(sum);
					sum=sum+totl;
					
				}
				totl1 = parseFloat(totl1);
				sum=sum+totl1;
				document.getElementById("txt_totl").value=sum.toFixed(2);
				
			}
			else
			{
				var totl1=document.getElementById("txt_amnt1").value;
				document.getElementById("txt_totl").value=totl1.toFixed(2);
			}
			
		}*/
		function total_amt(id)
					{
							var qty=parseFloat(document.getElementById('txt_qty'+id).value.trim());
							var rate1=parseFloat(document.getElementById('txt_cr_act'+id).value.trim());
							//var tax=parseFloat(document.getElementById('txt_tax'+id).value.trim());
							//if(tax>0)
							//var rate=parseFloat(rate1) + parseFloat(tax);
							//else
							//var rate=rate1;
							var rate=rate1;
							if(!qty)  
							qty=0;
							if(!rate)
							rate=0;
							amt=qty*rate; 
							//document.getElementById('txt_amnt'+id).value=amt.toFixed(2);
							document.getElementById('txt_amnt'+id).value=amt;
							grand_total();
							
							
					}
					function grand_total()
					{
							var times=document.getElementById("product_num").value;
							split_value=new Array();
							split_value=times.split('~')
							split_value[0]=1;
							var tot=0;
							for(i=0; i<split_value.length;i++)
							{
									ind_qty=parseFloat(document.getElementById('txt_amnt'+split_value[i]).value.trim());
									if(!ind_qty)
									ind_qty=0;
									tot=tot+ind_qty;
									
							}
							//document.getElementById('txt_totl').value=tot.toFixed(2);
							document.getElementById('txt_totl').value=tot;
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
			
			if(!document.getElementById("txt_product"+product_prev).value)
			{
				alert("Please Select A Product");
				document.getElementById("txt_product"+product_prev).focus();
				return false;
				
			}
			else
			if(!document.getElementById("txt_qty"+product_prev).value)
			{
				alert("Please Enter Quantity");
				document.getElementById("txt_qty"+product_prev).focus();
				return false;
			}
			else
			{
			
				document.getElementById('added'+timesdis).style.display="";
				
				vlaid=times+'~'+timesdis;
				
				document.getElementById("product_num").value=vlaid;
				//alert(vlaid);
				var amount=document.getElementById("txt_amnt"+timesdis).value;
				if(!amount)
				amount=0;
				var totl=document.getElementById("txt_totl").value;
				if(!totl)
				totl=0;
				totl = parseFloat(totl);
				amount = parseFloat(amount);
				totl=totl+amount;
				//document.getElementById("txt_totl").value=totl.toFixed(2);
				document.getElementById("txt_totl").value=totl;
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
					clear_tbl_row(im);
					document.getElementById('added'+im).style.display="none";
					sp_vlu[j]=0;
					
					var amount=document.getElementById("txt_amnt"+im).value;
					if(!amount)
					amount=0;
					var totl=document.getElementById("txt_totl").value;
					if(!totl)
					totl=0;
					totl = parseFloat(totl);
					amount = parseFloat(amount);
					totl=totl-amount;
					document.getElementById("txt_totl").value=totl.toFixed(2);
					
				}
				if(sp_vlu[j]!="")
				{
					dispvl=dispvl+'~'+sp_vlu[j];
					
				}
				
			}
			
			document.getElementById("product_num").value=dispvl;
			grand_total();
		}
		
		function clear_tbl_row(id)
					{		//alert(id);
							document.getElementById("txt_product"+id).value="";
							document.getElementById("txt_type"+id).value="";
							document.getElementById("txt_hsn"+id).value="";
							document.getElementById("txt_tax"+id).value="";
							document.getElementById("txt_batch"+id).value="";
							document.getElementById("txt_expiry"+id).value="";
							document.getElementById("txt_invdat"+id).value="";
							document.getElementById("txt_cr"+id).value="";
							document.getElementById("txt_qty"+id).value="";
							document.getElementById("txt_stock"+id).value="";
							document.getElementById("txt_amnt"+id).value="";
							//document.getElementById("txt_hid_id"+id).value="";
					}
		
		
		function search_action(row_id)
		{
			if(!document.getElementById("txt_cmpany").value)
			{
				alert("Please Select Company Id");
				document.getElementById("txt_cmpany").focus();
				return false;
			}
			else
			if(document.getElementById("sel_type"+row_id).value==0)
			{
				alert("Please Select Type");
				document.getElementById("sel_type"+row_id).focus();
				return false;
			}
			else
			{
				var times=document.getElementById("product_num").value;
				
				var dispvl="";
				var batchval="";
				var amntvall="";
				var chk_vlu,chk_btch,chk_amnt;
				if(times!="")
				{
					
					var sp_vlu=times.split('~')
					var len=sp_vlu.length;
					chk_vlu=document.getElementById('txt_product1').value;
					chk_btch=document.getElementById('txt_batch1').value;
					chk_amnt=document.getElementById('txt_amnt1').value;
					chk_btch=trim(chk_btch);
					dispvl=dispvl+'~'+chk_vlu;
					batchval=batchval+'~'+chk_btch;
					amntvall=amntvall+'~'+chk_amnt;
					for(var l=1;l<=len-1;l++)
					{
						
						var valuel=sp_vlu[l];
						valuel=valuel;
						chk_vlu=document.getElementById('txt_product'+valuel).value;
						
						chk_btch=document.getElementById('txt_batch'+valuel).value;
						chk_amnt=document.getElementById('txt_amnt'+valuel).value;
						chk_btch=trim(chk_btch);
						dispvl=dispvl+'~'+chk_vlu;
						batchval=batchval+'~'+chk_btch;
						amntvall=amntvall+'~'+chk_amnt;
						
					}
					
					
				}
				var stype=document.getElementById("sel_type"+row_id).value;
				var cmpny=document.getElementById("txt_cmpany").value;
				if(stype==1)
				window.open("search_product_expi_all.php?row_id="+ row_id+"&dispvl="+dispvl+"&batchd="+batchval+"&cmpny="+cmpny+"&amnt="+amntvall ,"_blank",'scrollbars=yes,resizable=yes,width=800,height=400');
				else
				window.open("search_product_expi.php?row_id="+ row_id+"&dispvl="+dispvl+"&type="+stype+"&batchd="+batchval+"&cmpny="+cmpny+"&amnt="+amntvall ,"_blank",'scrollbars=yes,resizable=yes,width=800,height=400');
			}
		}
		function check_qty(val,id)
		{
		var stock=document.getElementById("txt_stock"+id).value;
		if(parseInt(stock) < parseInt(val))
		{
		alert("Quantity must be less than or equal to available quantity");
		document.getElementById("txt_qty"+id).value="";
		document.getElementById("txt_qty"+id).focus();
		return false;
		}
		else
		return true;
		
		}
		function split_company(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_cmpany").value=split_value[0];
		}
		
		function clearproduct1()
		{ 
		var net_amnt=document.getElementById("txt_totl").value;
		var amount1=document.getElementById("txt_amnt1").value;
		document.getElementById("txt_product1").value="";
		document.getElementById("txt_hsn1").value="";
		document.getElementById("txt_tax1").value="";
		document.getElementById("txt_type1").value="";
		document.getElementById("txt_batch1").value="";
		document.getElementById("txt_expiry1").value="";
		document.getElementById("txt_invdat1").value="";
		document.getElementById("txt_cr1").value="";
		document.getElementById("txt_qty1").value="";
		document.getElementById("txt_stock1").value="";
		document.getElementById("txt_amnt1").value="";
		//document.getElementById("txt_hid_id1").value="";
		if(net_amnt>0 )
		{
		var total=parseFloat(net_amnt)-parseFloat(amount1);
		document.getElementById("txt_totl").value=total.toFixed(2);
		}
		else
		{
		document.getElementById("txt_totl").value=amount1.toFixed(2);
		}
		
		}
		
		
	</script>
	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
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
	<?php
	if($flagfunc)
	{
	?>
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<input type="hidden" name="desp_index" id="desp_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
    <input type="hidden" name="img_id" id="img_id" value="">
	<table width="85%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>DESPATCH DETAILS </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="7" ><legend>despatch  Details</legend></td>
		 		 <td></td>
		  	</tr>
			<tr>
			  <td width="12%" align="left">&nbsp;</td>
			  <td width="21%" align="left" style="font-size:12px; font-weight:bold ">Ref No</td>
			  <td width="3%">:</td>
			  <td width="23%"><input type="text" name="refr_num" id="refr_num" value="<?php echo $desp_code ?>" class="txtboxmedium" maxlength="20" readonly="readonly"></td>
			  <td width="12%" align="left" style="font-size:12px; font-weight:bold ">Type</td>
			  <td width="2%">:</td>
			  <td width="25%"><select name="sel_type_top" id="sel_type_top" class="combo_small" onChange="">
                <option value="1" selected>All</option>
                <?php  LoadCombo($conn,"parameter.category","categoryshort","categoryname","","order by categoryname asc"); ?>
              </select></td>
			  <td width="2%">
			</td>
		</tr>
		<tr>
			<td width="12%" align="left">&nbsp;</td>
			<td align="left" style="font-size:12px; font-weight:bold ">Despatch Date <span class="mandatory">*</span></td>
			<td>:</td>
			<td><input type="text" name="dated" id="dated" value="<?php echo $curnt_date; ?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
                <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                <script type="text/javascript">
				Calendar.setup({
				inputField : "dated",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			  </script>
            </td>
			 <td width="12%" align="left" style="font-size:12px; font-weight:bold ">Company Id <span class="mandatory">*</span></td>
			<td>:</td>
			<td><input type="text" name="txt_cmpany" id="txt_cmpany" value="" class="txtboxlarge1" onBlur="split_company(this.value);" onChange="ajaxpagemcpms('Address_dtls',this.value);"></td>
			<td width="2%"></td>
			
		</tr>
		<tr>
		 <td width="12%" align="left">&nbsp;</td>
		  <td width="21%" align="left" style="font-size:12px; font-weight:bold ">Address</td>
			  <td width="3%">:</td>
		 <td><textarea name="txt_address" id="txt_address" value="<?php echo $address;?>" ></textarea></td>
		  <td width="12%" align="left" style="font-size:12px; font-weight:bold ">City</td>
		  <td width="2%">:</td>
		  <td width="25%"><input type="text" name="txt_city" id="txt_city" value="<?php echo $city;?>" class="txtboxlarge1" ></td>
		 </tr>
		 <tr>
		 <td width="12%" align="left">&nbsp;</td>
		  <td width="21%" align="left" style="font-size:12px; font-weight:bold ">State</td>
			  <td width="3%">:</td>
		 <td><input type="text" name="txt_state" id="txt_state" value="<?php echo $state;?>" class="txtboxlarge1" ></td>
		  <td width="12%" align="left" style="font-size:12px; font-weight:bold ">Pincode</td>
		  <td width="2%">:</td>
		  <td width="25%"><input type="text" name="txt_pincode" id="txt_pincode" value="<?php echo $pincode;?>" class="txtboxlarge1" ></td>
		 </tr>
		<tr>
			<td width="12%" align="left">&nbsp;</td>
			<td align="left" style="font-size:12px; font-weight:bold ">Despatch Mode <span class="mandatory">*</span></td>
			<td>:</td>
			<td><select name="desp_mode" id="desp_mode" class="combo_small" onChange="return ajaxpagemcpms('Load_transfrid');">
                <option value="0" selected>--Select--</option>
				<option value="1">Courier</option>
				<option value="2">Lorry</option>
				</select></td>
			 <td width="12%" align="left" style="font-size:12px; font-weight:bold ">Receipt No</td>
			<td>:</td>
			<td><input type="text" name="txt_recpt_num" id="txt_recpt_num" value="" class="txtbox"></td>
			<td width="2%"></td>
			
		</tr>
		<tr>
			<td width="12%" align="left">&nbsp;</td>
			<td align="left" style="font-size:12px; font-weight:bold ">Courier Name </td>
			<td>:</td>
			<td><input type="text" name="txt_courier" id="txt_courier" value="" class="txtbox"></td>
			 <td width="12%" align="left" style="font-size:12px; font-weight:bold ">Courier Charge</td>
			<td>:</td>
			<td><input type="text" name="txt_charge" id="txt_charge" value="" class="txtbox"></td>
			<td width="2%"></td>
			
		</tr>
		<tr>
			<td width="12%" align="left">&nbsp;</td>
			<td align="left" style="font-size:12px; font-weight:bold ">Remarks </td>
			<td>:</td>
			<td><textarea name="txt_remark" id="txt_remark" rows="2" cols="15" class="txtareabx"></textarea>
            </td>
			 <td width="12%" align="left" style="font-size:12px; font-weight:bold ">Supplier Id</td>
			<td >:</td>
			
			<td width="2%"><input type="hidden" name="supplier" id="supplier"><input type="text" name="suppliername" id="suppliername"
       class="txtboxlarge1" maxlength="100"
       onKeyPress="supautocomplete();"  onBlur="split_supplier(this.value);"
       onChange="return ajaxpagemcpms('suplierAddress_dtls',this.value);">

</td>
			
		</tr>
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
		<td class="labels"><fieldset class="fieldsetnew1">
		<table width="108%" height="197">
			<tr>
				
		  		<td colspan="10" ><legend>Despatched Items</legend></td>
		 		 
		  	</tr>
		<tr bgcolor="#CC9999">
			<th width="10%" align="center" class="tdtr1s">Type</th>
			<th width="18%" align="center" class="tdtr1s">Product Name</th>
			<th width="7%" align="center" class="tdtr1s">HSN.Code</th>
			<th width="5%" align="center" class="tdtr1s">P.Type</th>
			<th width="7%" align="center" class="tdtr1s">Batch Id</th>
			<th width="7%" align="center" class="tdtr1s">Exp Date </th>
			<th width="10%" align="center" class="tdtr1s">Inv No& Date</th>
			<th width="5%" align="center" class="tdtr1s">Sup.Rate </th>
			<th width="5%" align="center" class="tdtr1s">Tax.Amt </th>
			<th width="5%" align="center" class="tdtr1s">C.Rate</th>
			<th width="7%" align="center" class="tdtr1s">Stock </th>
			<th width="7%" align="center" class="tdtr1s">Qty</th>
			<th width="7%" align="center" class="tdtr1s">Amount</th>
			
		</tr>
		<tr>
		<?php
		
		?>
			<input type="hidden" name="txt_hid_id1" id="txt_hid_id1" value="">
			<td align="center" nowrap="nowrap"><select name="sel_type1" id="sel_type1" class="combo_vsmall" onChange="">
             <!-- <option value="1" selected>All</option>-->
              <?php  LoadCombo($conn,"parameter.category","categoryshort","categoryname","","order by categoryname asc"); ?>
            </select><img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(1);" title="Search" style=" cursor:pointer; "></td>
			<td align="center"><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge12" readonly="readonly">
			<input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge12" readonly="readonly">
			<!--<input type="text" name="txt_index1" id="txt_index1" value="" class="txtboxlarge12" readonly="readonly">--> 
			</td>
			<td align="center"><input type="text" name="txt_hsn1" id="txt_hsn1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_type1" id="txt_type1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_expiry1" id="txt_expiry1" value="" class="txtboxavrg"  maxlength="10" readonly="readonly" onBlur="checkDate(this);"></td>
			<td align="center"><input type="text" name="txt_invdat1" id="txt_invdat1" value="" class="txtboxavrg" readonly="readonly" maxlength="20"></td>
			<td align="center"><input type="text" name="txt_cr1" id="txt_cr1" value="" class="txtboxavrg" onKeyPress="return numeric(event);" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_tax1" id="txt_tax1" value="" class="txtboxavrg" onKeyPress="return numeric(event);" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_cr_act1" id="txt_cr_act1" value="" class="txtboxavrg" onKeyPress="return numeric(event);" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_stock1" id="txt_stock1" value="" readonly="readonly" class="txtboxavrg"></td>
			<td align="center"><input type="text" name="txt_qty1" id="txt_qty1" value="" class="txtboxavrg" onKeyPress="return numeric(event);" maxlength="10" onKeyUp="check_qty(this.value,1);total_amt(1);" autocomplete="off"></td>
			<td align="center"><input type="text" name="txt_amnt1" id="txt_amnt1" value="" class="txtboxavrg" onKeyPress="return numeric(event);" maxlength="10" readonly="readonly"></td>
			<td align="center"><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="addmoreproduct();"/></td>
			<td width="78"><img src="../images/del.png" id="habitclear" name="habitclear"  onclick="clearproduct1();"/></td>
		</tr>
		<?php
		for($im=2;$im<=50;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="">
			<td align="center" nowrap="nowrap"><select name="sel_type<?php echo $im ?>" id="sel_type<?php echo $im ?>" class="combo_vsmall" onChange="">
          <!--    <option value="1" selected>All</option>-->
              <?php  LoadCombo($conn,"parameter.category","categoryshort","categoryname","","order by categoryname asc"); ?>
            </select><img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(<?php echo $im ?>);" title="Search" style=" cursor:pointer; "></td>
			<td align="center"><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly">
			<input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly">
			<!--<input type="text" name="txt_index<?php echo $im ?>" id="txt_index<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly">-->
			</td>
			<td align="center"><input type="text" name="txt_hsn<?php echo $im ?>" id="txt_hsn<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_expiry<?php echo $im ?>" id="txt_expiry<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10" onBlur="checkDate(this);" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_invdat<?php echo $im ?>" id="txt_invdat<?php echo $im ?>" value="" class="txtboxavrg" maxlength="20" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_cr<?php echo $im ?>" id="txt_cr<?php echo $im ?>" value="" class="txtboxavrg" onKeyPress="return numeric(event);" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_tax<?php echo $im ?>" id="txt_tax<?php echo $im ?>" value="" class="txtboxavrg" onKeyPress="return numeric(event);" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_cr_act<?php echo $im ?>" id="txt_cr_act<?php echo $im ?>" value="" class="txtboxavrg" onKeyPress="return numeric(event);" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_stock<?php echo $im ?>" id="txt_stock<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="txtboxavrg" onKeyPress="return numeric(event);" onKeyUp="check_qty(this.value,<?php echo $im ?>);total_amt(<?php echo $im ?>);" onBlur="return calculate_amount(this.value,<?php echo $im ?>);"  autocomplete="off"></td>
			<td align="center"><input type="text" name="txt_amnt<?php echo $im ?>" id="txt_amnt<?php echo $im ?>" value="" class="txtboxavrg" onKeyPress="return numeric(event);" maxlength="10" readonly="readonly"></td>
			<td align="center"><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>
		</tr>
		<?php
		}
		?>
		<tr>
			<td width="10%" >&nbsp;</td>
			<td colspan="4" align="right">&nbsp;</td>
			<td width="10%">&nbsp;</td>
			<td colspan="3">&nbsp;</td>
		</tr>
		<tr>
			<td width="10%" >&nbsp;</td>
			<td width="17%" ></td>
			<td width="10%" ></td>
			<td width="10%" ></td>
			<td width="10%" align="right">Total</td>
			<td colspan="2">:
		    <input type="text" name="txt_totl" id="txt_totl" value="" class="txtboxreadonly" maxlength="20" readonly="readonly"></td>
		 <td colspan="2"></td>
		  </tr>
		</table>
     </fieldset></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			
			<td align="center"> 
			<input type="submit" name="butn_appruv" id="butn_appruv" class="button1m" onClick="return fullvalid(this.id);" value="Approve" style="display:none;">
			<input type="submit" name="butn_edit" id="butn_edit" class="button1m" value="Update" style="display:none;">
			<input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>> 
			<input type="button" name="butn_print_off" id="butn_print_off" class="button1m" value="Print" onClick="return goaction_office();" style="display:none;">
			<input type="button" name="butn_word_off" id="butn_word_off" class="button1m" value="Word" onClick="return goaction_word();" style="display:none;">
			<input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="1%" align="left"></td>
			<td width="1%">&nbsp;</td>
			
			
		</tr>
	  </table>
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="despatch_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="33%" >Despatch Id</th>
		<th width="27%" >Date</th>
		<th width="27%" >Type</th>
		<th width="24%" >Company Id</th>
		<th width="24%" >Despatch Mode</th>
		<th width="16%">Status</th>
		<th width="16%">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="33%" >Despatch Id</th>
		<th width="27%" >Date</th>
		<th width="27%" >Type</th>
		<th width="24%" >Company Id</th>
		<th width="24%" >Despatch Mode</th>
		<th width="16%">Status</th>
		<th width="16%">Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#despatch_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 5 }],
					"sAjaxSource": "despatch_grid.php"
				});
				
		  		$('#despatch_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#despatch_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
function supautocomplete() {
    $(document).ready(function () {
        $("#suppliername").autocomplete({
            source: '../Godown/searchsupl_man.php',
            minLength: 1,
            focus: function (event, ui) {
                $("#suppliername").val(ui.item.value);
                return false;
            },
            select: function (event, ui) {
                $("#suppliername").val(ui.item.value);
                $('#supplier').val(ui.item.id);
            }
        });
    });

    if (document.getElementById("suppliername").value == "") {
        // document.getElementById("supplier").value = "";
    }
}
function split_supplier(value)
		{
		var split_value=value.split('***');
		document.getElementById("suppliername").value=split_value[0];
		}

</script>
	</td>
	</tr>
	</table>
	
	</form>
	<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
</body>
</html>