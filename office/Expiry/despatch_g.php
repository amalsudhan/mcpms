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
		$address=isset($_POST["txt_address"]) && $_POST["txt_address"] ? test_input($_POST["txt_address"]) : '';
		$city=isset($_POST["txt_city"]) && $_POST["txt_city"] ? test_input($_POST["txt_city"]) : '';
		$state=isset($_POST["txt_state"]) && $_POST["txt_state"] ? test_input($_POST["txt_state"]) : '';
		$pincode=isset($_POST["txt_pincode"]) && $_POST["txt_pincode"] ? test_input($_POST["txt_pincode"]) : '';
		$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
		$despatch_id=isset($_POST["refr_num"]) && $_POST["refr_num"] ? test_input($_POST["refr_num"]) : '';
		$date=isset($_POST["dated"]) && $_POST["dated"] ? test_input($_POST["dated"]) : '';
		$db_date=getdbdate($date);
		$dtype=isset($_POST["sel_type"]) && $_POST["sel_type"] ? test_input($_POST["sel_type"]) : '0';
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
			if(!$num_product)
			{
				$prdct_name=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
				if($prdct_name)
				$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name'");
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
					$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
					and product_index='$prodct_index' ");
					$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
					and product_index='$prodct_index' ");
					$blnz_qty=$qty_received-$qty_despatch;
					
					if($blnz_qty>0 && $quantity<=$blnz_qty)
					{
						$mesgmain=InsertQry($conn,"godown.despatch_m","despatch_id,despatch_date,dtype,comp_index,comp_id,amount,replaced,invoiceno,despatch_mode,receiptno,courier_name,courier_charge,remarks,userid,app_stat",
						"'$despatch_id','$db_date','$dtype','$comp_index','$comp_id','$amount','$replaced','$invoiceno_m','$mode','$receiptno','$courier_name','$courier_charge','$remarks','$CurUsId','$app_stat'");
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
				if($prdct_name)
				$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name'");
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
					$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
					and product_index='$prodct_index' ");
					$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
					and product_index='$prodct_index' ");
					$blnz_qty=$qty_received-$qty_despatch;
					
					if($blnz_qty>0 && $quantity<=$blnz_qty)
					{
						$mesgmain=InsertQry($conn,"godown.despatch_m","despatch_id,despatch_date,dtype,comp_index,comp_id,amount,replaced,invoiceno,despatch_mode,receiptno,courier_name,courier_charge,remarks,userid,app_stat",
						"'$despatch_id','$db_date','$dtype','$comp_index','$comp_id','$amount','$replaced','$invoiceno','$mode','$receiptno','$courier_name','$courier_charge','$remarks','$CurUsId','$app_stat'");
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
					if($prdct_name)
					$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name'");
					if($prodct_index)
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					
					$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
					$quantity=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :0;
					$sr=isset($_POST["txt_cr".$val]) && $_POST["txt_cr".$val] ? test_input($_POST["txt_cr".$val]) : 0;
					$invoiceno=isset($_POST["txt_invdat".$val]) && $_POST["txt_invdat".$val] ? test_input($_POST["txt_invdat".$val]) : '';
					$dtype=isset($_POST["sel_type".$val]) && $_POST["sel_type".$val] ? test_input($_POST["sel_type".$val]) : '0';
					if($despatch_id && $date && $comp_index && $amount && $prodct_index)
					{
						$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
						and product_index='$prodct_index' ");
						$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
						and product_index='$prodct_index' ");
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
				if($prdct_name)
				$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name'");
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
					and product_index='$prodct_index'");
					$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
					and product_index='$prodct_index' and 
					despatch_index=(select despatch_index from godown.despatch_m where app_stat=1 and despatch_index='$sel_order')");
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
					if($prdct_name)
					$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name'");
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
						and product_index='$prodct_index' ");
						$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
						and product_index='$prodct_index' and 
						despatch_index=(select despatch_index from godown.despatch_m where app_stat=1 and despatch_index='$sel_order')");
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
						$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where batch_id='$batch_id'
						and product_index='$prodct_index' ");
						$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id'
						and product_index='$prodct_index' and 
						despatch_index=(select despatch_index from godown.despatch_m where app_stat=1 and despatch_index='$sel_order')");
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
		/*$sql_qry="select * from godown.despatch_d where despatch_index='$sel_order'";
		$reslt_q=pg_query($conn,$sql_qry);
		while($rows=pg_fetch_object($reslt_q))
		{
			$despatch_dep_index=$rows->despatch_dep_index;
			$product_index=$rows->product_index;
			$batch_id=$rows->batch_id;
			$sr=$rows->sr;
			$dtype=$rows->dtype;
			$quanitity=$rows->quanitity;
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
		
		}
		*/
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
			var dtype=document.getElementById("sel_type").value;
			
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
							var rate=parseFloat(document.getElementById('txt_cr'+id).value.trim());
							if(!qty)  
							qty=0;
							if(!rate)
							rate=0;
							amt=qty*rate; 
							document.getElementById('txt_amnt'+id).value=amt.toFixed(2);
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
							document.getElementById('txt_totl').value=tot.toFixed(2);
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
				document.getElementById("txt_totl").value=totl.toFixed(2);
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
		document.getEleme