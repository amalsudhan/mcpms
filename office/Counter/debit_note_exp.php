<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Counter/mcpmsajaxcountr.js");
	include("../System/headermaster.php");
	include("../Counter/mcpmscounter.js");
	include("../Counter/edit_color_change.js");
	//include("../Counter/mcpmsajaxcoun.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	if($CurUsId)
	{
	 $curusrpasswrd=getAfield($conn,"pasword","security.userdetails","where userid=$CurUsId");
	}
	
	$current_shiftid = $_SESSION['shift_id_sess'];
 	if($current_shiftid) 
	$shift=$current_shiftid; 
	else  
	$shift ="1";
	
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	$roleid=$_SESSION['user_role']; 
	if($counter_index=="") $counter_index =0;
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_stktrnsfer'];
	$_SESSION['pster_stktrnsfer']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
////////////////////////////////////////////////////////////////////////////////
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
	}
	if($counter_indx)
		$counter_indx=$counter_indx;
	else
		$counter_indx=8;
	
	$tans_id=getnexttransfer($conn,$counter_indx);
	///////////////Get Next Transfer Id/////////////////////////////////////////////////////////////////////////////////////////
	function getnexttransfer($conn,$counter)
	{
		$cryr=date('y');
		if($counter)
		{
			$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter");
			$nxt_q="SELECT transfer_id
  			FROM counter.counter_transfer_m 
			where cfrom_index='$counter' 
			order by to_number(transfer_id,'999999999999999999999999999999') desc limit 1";
			//$rslt=pg_query($conn,"select transfer_index as trindx from counter.counter_transfer_m where transfer_date=(select max(transfer_date) from counter.counter_transfer_m where cfrom_index=$counter) and cfrom_index=$counter order by transfer_date desc limit 1");
			$rslt=pg_query($conn,$nxt_q);
			$myRow=pg_fetch_object($rslt);
			$tra_id=$myRow->transfer_id;
			if($tra_id)
			{
				$id=explode("/", $tra_id);
				$nxtid=$id[2]+1;
				$nxt_tran_id=$counter_id.'/TRN/'.$nxtid;
			}
			else
			{
				$nxtid=1;
				$nxt_tran_id=$counter_id.'/TRN/'.$nxtid;
			}
			return($nxt_tran_id);
		}
	}
			
	if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
	{
		
		$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
		$trans_num=isset($_POST["trans_num"]) && $_POST["trans_num"] ? test_input($_POST["trans_num"]) : '';
		$date=isset($_POST['dated']) && trim($_POST['dated'] )? $_POST['dated'] :'';
		$db_date=getdbdate($date);
		$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index='$counter_indx'");
		$cto_index=isset($_POST["sel_from"]) && $_POST["sel_from"] ? test_input($_POST["sel_from"]) :0;
		if($cto_index)
			$cto=getAfield($conn,"counter_id","parameter.counter_m","where counter_index='$cto_index'");
		$remarks=isset($_POST["remark"]) && $_POST["remark"] ? test_input($_POST["remark"]) : '';
		
		$status='P';
		$val=1;
		
		if($_POST['butn_save']=="Save")
		{
			$begtrans="BEGIN ";
			$exctrans=pg_query($conn,$begtrans);
			$error=0;
			$trans_num=getnexttransfer($conn,$counter_indx);
			
			//check previously entered pending or not
			$sql=pg_query($conn,"select * from counter.counter_transfer_m where cfrom_index=$counter_indx and (app_status=1 or app_status=2)");
			$pending_count=pg_num_rows($sql);
			if($pending_count==0 && $counter_indx>0)
			{
				if(!$num_product)
				{
					
					$sel_producto=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
					//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
					$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
					if($prodct_index)
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
					$expiry_date=isset($_POST["txt_exp".$val]) && $_POST["txt_exp".$val] ? test_input($_POST["txt_exp".$val]) : '';
					$db_exp=getdbexpiry($expiry_date);
					$sr=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
					$qty_transferred=isset($_POST["txt_qty".$val]) && $_POST["txt_qty".$val] ? test_input($_POST["txt_qty".$val]) : '';
					$app_status=1;
					 $chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' and sel_price='$sr'");		
					
					if($prodct_index && $batch_id && $expiry_date && $sr && $qty_transferred && $trans_num && $cto_index)
					{
						$mesgmain=InsertQry($conn,"counter.counter_transfer_m","transfer_id,transfer_date,cfrom_index,cfrom,cto_index,cto,remarks,shift,status,userid,app_status","'$trans_num','$db_date','$counter_indx','$counter_id','$cto_index','$cto','$remarks','$shift','$status','$CurUsId','$app_status' ");
						if($mesgmain==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
						$transfer_index=getAfield($conn,"transfer_index","counter.counter_transfer_m","where transfer_id='$trans_num'");
						$mesgsub=InsertQry($conn,"counter.counter_transfer_d","transfer_index,transfer_id,product_index,product_id,batch_id,expiry_date,sr,qty_transferred","'$transfer_index','$trans_num','$prodct_index','$product_id','$batch_id','$db_exp','$sr','$qty_transferred'");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					else
					{
						print("<script>alert('Please fill All Mandatory Fields');</script>");
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					
				}
				else
				{
					$sel_producto=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
					//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
					$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
					if($prodct_index)
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
					$expiry_date=isset($_POST["txt_exp".$val]) && $_POST["txt_exp".$val] ? test_input($_POST["txt_exp".$val]) : '';
					$db_exp=getdbexpiry($expiry_date);
					$sr=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
					$qty_transferred=isset($_POST["txt_qty".$val]) && $_POST["txt_qty".$val] ? test_input($_POST["txt_qty".$val]) : '';
					$app_status=1;
					 $chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' and sel_price='$sr'");	
					if($prodct_index && $batch_id && $expiry_date && $sr && $qty_transferred && $trans_num && $cto_index)
					{
						$mesgmain=InsertQry($conn,"counter.counter_transfer_m","transfer_id,transfer_date,cfrom_index,cfrom,cto_index,cto,remarks,shift,status,userid","'$trans_num','$db_date','$counter_indx','$counter_id','$cto_index','$cto','$remarks','$shift','$status','$CurUsId'");
						if($mesgmain==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;	
						}
						$transfer_index=getAfield($conn,"transfer_index","counter.counter_transfer_m","where transfer_id='$trans_num'");
						$mesgsub=InsertQry($conn,"counter.counter_transfer_d","transfer_index,transfer_id,product_index,product_id,batch_id,expiry_date,sr,qty_transferred","'$transfer_index','$trans_num','$prodct_index','$product_id','$batch_id','$db_exp','$sr','$qty_transferred'");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					else
					{
						print("<script>alert('Please fill All Mandatory Fields');</script>");
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					
					$numrow=explode('~',$num_product);
					$rowcnt=count($numrow);
				
				
					for($k=1;$k<$rowcnt;$k++)
					{
						$val=$numrow[$k];
						$sel_producto=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
						//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
						$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
						if($prodct_index)
						$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
						$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
						$expiry_date=isset($_POST["txt_exp".$val]) && $_POST["txt_exp".$val] ? test_input($_POST["txt_exp".$val]) : '';
						$db_exp=getdbexpiry($expiry_date);
						$sr=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
						$qty_transferred=isset($_POST["txt_qty".$val]) && $_POST["txt_qty".$val] ? test_input($_POST["txt_qty".$val]) : '';
						$app_status=1;
						 $chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' and sel_price='$sr'");	
						if($prodct_index && $batch_id && $expiry_date && $sr && $qty_transferred && $trans_num && $cto_index)
						{
							
							$transfer_index=getAfield($conn,"transfer_index","counter.counter_transfer_m","where transfer_id='$trans_num'");
							$mesgsub=InsertQry($conn,"counter.counter_transfer_d","transfer_index,transfer_id,product_index,product_id,batch_id,expiry_date,sr,qty_transferred","'$transfer_index','$trans_num','$prodct_index','$product_id','$batch_id','$db_exp','$sr','$qty_transferred'");
							if($mesgsub==false)
							{
								pg_query($conn,"ROLLBACK");
								$error=1;
								break;
							}
						}
						else
						{
							print("<script>alert('Please fill All Mandatory Fields');</script>");
							pg_query($conn,"ROLLBACK");
							$error=1;
							break;
						}
					}
			//
				}
				$activityflag=2;
				$activity_table_name='counter.counter_transfer_m';
				$activity_table_index1=getmaximumvalue('transfer_index',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				if($error==0 && $activityqry==1)
				{
					pg_query($conn,"COMMIT");
					print("<script>alert('Stock Transfer Success'); window.parent.location.href='stock_transfernote.php';</script>");
				}
				else
				{
					print("<script>alert('Stock Transfer Failed');</script>");
				}
			}
			else
			{
				print("<script>alert('Previous Stock Transfer pending');</script>");
			}
			
			
		}
		else
		if($_POST['butn_save']=="Update" || isset($_POST['butn_appruv']))
		{
			
			//delete//
			$dlt_dtial=isset($_POST['delt_hid']) && trim($_POST['delt_hid'] )? $_POST['delt_hid'] :'';
			$sel_order=isset($_POST['trnsfr_index']) && trim($_POST['trnsfr_index'] )? $_POST['trnsfr_index'] :'';
			//$status=2;
			$app_status=getAfield($conn,"app_status","counter.counter_transfer_m","where transfer_index='$sel_order'");
			if($app_status==3)
			{
				print("<script>alert('The Stock Transfer Is Approved So Cannot Update');</script>");
			}
			else
			{
				$begtrans="BEGIN ";
				$exctrans=pg_query($conn,$begtrans);
				$error=0;
				if($_POST['butn_save']=="Update")
				$app_status=2;
				else
				$app_status=3;
				$updt_app_stat=UpdateQry($conn,"counter.counter_transfer_m","app_status='$app_status',transfer_date='$db_date'","where transfer_index='$sel_order'");
				if($updt_app_stat==false)
				{
					pg_query($conn,"ROLLBACK");
					$error=1;
				}
				if($dlt_dtial && $sel_order)
				{
					$ord_index = explode("~", $dlt_dtial);
					$n=sizeof($ord_index);
					
					for($i=1;$i<$n;$i++)
					{
						$sub_fiel=$ord_index[$i];
						$transfer_dep_index=isset($_POST['txt_hid_id'.$sub_fiel]) && trim($_POST['txt_hid_id'.$sub_fiel] )? $_POST['txt_hid_id'.$sub_fiel] :'';
						//echo $sel_order_dep;
						if($transfer_dep_index && $sel_order)
						$msg_dlt=pg_query($conn,"delete from counter.counter_transfer_d where transfer_index=$sel_order and transfer_dep_index=$transfer_dep_index");
						if($msg_dlt==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
							break;
						}
					}
					
				}
					
				//update and insert
				
				$sel_producto=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
				//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
				$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
				if($prodct_index)
				$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
				$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
				$expiry_date=isset($_POST["txt_exp".$val]) && $_POST["txt_exp".$val] ? test_input($_POST["txt_exp".$val]) : '';
				$db_exp=getdbexpiry($expiry_date);
				$sr=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
				$txt_stock=isset($_POST["txt_stock".$val]) && $_POST["txt_stock".$val] ? test_input($_POST["txt_stock".$val]) : '';
				$qty_transferred=isset($_POST["txt_qty".$val]) && $_POST["txt_qty".$val] ? test_input($_POST["txt_qty".$val]) : '';
				$transfer_dep_index=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
				$chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' and sel_price='$sr'");	
				if($prodct_index && $batch_id && $expiry_date && $sr && $qty_transferred && $trans_num && $cto_index && $txt_stock>=$qty_transferred)
				{
					$mes_updat=UpdateQry($conn,"counter.counter_transfer_d","product_index='$prodct_index',product_id='$product_id',batch_id='$batch_id',expiry_date='$db_exp',sr='$sr',qty_transferred='$qty_transferred'","where transfer_dep_index='$transfer_dep_index'");
					if($mes_updat==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				else
				{
					print("<script>alert('Please fill All Mandatory Fields');</script>");
					pg_query($conn,"ROLLBACK");
					$error=1;
					
				}
				$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
				for($k=1;$k<$rowcnt;$k++)
				{
					$val=$numrow[$k];
					$sel_producto=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
					//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
					$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
					if($prodct_index)
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
					$expiry_date=isset($_POST["txt_exp".$val]) && $_POST["txt_exp".$val] ? test_input($_POST["txt_exp".$val]) : '';
					$db_exp=getdbexpiry($expiry_date);
					$sr=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
					$txt_stock=isset($_POST["txt_stock".$val]) && $_POST["txt_stock".$val] ? test_input($_POST["txt_stock".$val]) : '';
					$qty_transferred=isset($_POST["txt_qty".$val]) && $_POST["txt_qty".$val] ? test_input($_POST["txt_qty".$val]) : '';
					$transfer_dep_index=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
					 $chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' and sel_price='$sr'");	
					
					if($transfer_dep_index)
					{
						$mes_updat=UpdateQry($conn,"counter.counter_transfer_d","product_index='$prodct_index',product_id='$product_id',batch_id='$batch_id',expiry_date='$db_exp',sr='$sr',qty_transferred='$qty_transferred'","where transfer_dep_index='$transfer_dep_index'");
						if($mes_updat==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					else
					{
						$transfer_index=getAfield($conn,"transfer_index","counter.counter_transfer_m","where transfer_id='$trans_num'");
						$mesgsub=InsertQry($conn,"counter.counter_transfer_d","transfer_index,transfer_id,product_index,product_id,batch_id,expiry_date,sr,qty_transferred","'$transfer_index','$trans_num','$prodct_index','$product_id','$batch_id','$db_exp','$sr','$qty_transferred'");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
							break;
						}
					}
				}
			}
			$activityflag=3;
			$activity_table_name='counter.counter_transfer_m';
			$activity_table_index1=getmaximumvalue('transfer_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($error==0 && $_POST['butn_save']=="Update" && $activityqry==1)
			{
				pg_query($conn,"COMMIT");
				/*print("<script>alert('Stock Transfer Updated Successfully');</script>");*/
				print("<script>alert('Stock Transfer Updated Successfully'); window.parent.location.href='stock_transfernote.php';</script>");
			}
	
/*if(isset($_POST['butn_appruv']))
{
		$val=1;
					
					$sel_producto=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
					//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
					$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
					if($prodct_index)
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
					$expiry_date=isset($_POST["txt_exp".$val]) && $_POST["txt_exp".$val] ? test_input($_POST["txt_exp".$val]) : '';
					$db_exp=getdbexpiry($expiry_date);
					$sr=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
					$txt_stock=isset($_POST["txt_stock".$val]) && $_POST["txt_stock".$val] ? test_input($_POST["txt_stock".$val]) : '';
					$qty_transferred=isset($_POST["txt_qty".$val]) && $_POST["txt_qty".$val] ? test_input($_POST["txt_qty".$val]) : '';
					$transfer_dep_index=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
					$chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' and sel_price='$sr'");	
					
					
					if($chck_stock_m)
					{
						$counter_stock_tot=getAfield($conn,"counter_quantity","godown.stock_godown_d","where 	stock_godown_m_index='$chck_stock_m' and counter_index='$counter_indx'");
						$counter_sale_tot=getAfield($conn,"sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$chck_stock_m' and counter_index='$counter_indx'");
						$counter_stock_avail=$counter_stock_tot-$counter_sale_tot;
						if($counter_stock_avail>0)
						{
							$qty_updt=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity-$qty_transferred","where stock_godown_m_index='$chck_stock_m' and counter_index=$counter_indx");
							if($qty_updt==false)
							{
								pg_query($conn,"ROLLBACK");
								$error=1;
								break;
							}
						}
						else
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
							break;
						}
					}

		$chck_stock_d=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id' and sel_price='$sr'");	
		if($chck_stock_d)
		{
			$qty_updt=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity-$qty_transferred","where stock_godown_m_index='$chck_stock_m' and counter_index=$counter_indx");
			if($qty_updt==false)
			{
				pg_query($conn,"ROLLBACK");
				$error=1;
				break;
			}
		}
		$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
		$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
				for($k=1;$k<$rowcnt;$k++)
				{
					$val=$numrow[$k];
					$sel_producto=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
					//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
					$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
					if($prodct_index)
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
					$expiry_date=isset($_POST["txt_exp".$val]) && $_POST["txt_exp".$val] ? test_input($_POST["txt_exp".$val]) : '';
					$db_exp=getdbexpiry($expiry_date);
					$sr=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
					$qty_transferred=isset($_POST["txt_qty".$val]) && $_POST["txt_qty".$val] ? test_input($_POST["txt_qty".$val]) : '';
					$transfer_dep_index=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
					 $chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' and sel_price='$sr'");	
					
					
					if($chck_stock_m)
						{
							$qty_updt=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity-$qty_transferred","where stock_godown_m_index='$chck_stock_m' and counter_index=$counter_indx");
							if($qty_updt==false)
							{
								pg_query($conn,"ROLLBACK");
								$error=1;
								break;
							}
						}
					/*if($transfer_dep_index)
					{
						$mes_updat=UpdateQry($conn,"counter.counter_transfer_d","product_index='$prodct_index',product_id='$product_id',batch_id='$batch_id',expiry_date='$db_exp',sr='$sr',qty_transferred='$qty_transferred'","where transfer_dep_index='$transfer_dep_index'");
						if($mes_updat==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					else
					{
						$transfer_index=getAfield($conn,"transfer_index","counter.counter_transfer_m","where transfer_id='$trans_num'");
						$mesgsub=InsertQry($conn,"counter.counter_transfer_d","transfer_index,transfer_id,product_index,product_id,batch_id,expiry_date,sr,qty_transferred","'$transfer_index','$trans_num','$prodct_index','$product_id','$batch_id','$db_exp','$sr','$qty_transferred'");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
							break;
						}
					}*/
				/*}
}*/
		
	if(isset($_POST['butn_appruv']))
	{
	$error=0;
				$sel_order=isset($_POST['trnsfr_index']) && trim($_POST['trnsfr_index'] )? $_POST['trnsfr_index'] :'';

				$passwrd=isset($_POST['passwrd']) && trim($_POST['passwrd'] )? $_POST['passwrd'] :'';
				$orgpasswd=md5($passwrd);
				if($orgpasswd==$curusrpasswrd)
				{
/**************************************************/
$val=1;
					
					$sel_producto=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
					//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
					$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
					if($prodct_index)
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
					$expiry_date=isset($_POST["txt_exp".$val]) && $_POST["txt_exp".$val] ? test_input($_POST["txt_exp".$val]) : '';
					$db_exp=getdbexpiry($expiry_date);
					$sr=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
					$txt_stock=isset($_POST["txt_stock".$val]) && $_POST["txt_stock".$val] ? test_input($_POST["txt_stock".$val]) : '';
					$qty_transferred=isset($_POST["txt_qty".$val]) && $_POST["txt_qty".$val] ? test_input($_POST["txt_qty".$val]) : '';
					$transfer_dep_index=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
					$chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' and sel_price='$sr'");	
					
					
					if($chck_stock_m)
					{
						$counter_stock_tot=getAfield($conn,"counter_quantity","godown.stock_godown_d","where 	stock_godown_m_index='$chck_stock_m' and counter_index='$counter_indx'");
						$counter_sale_tot=getAfield($conn,"sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$chck_stock_m' and counter_index='$counter_indx'");
						$counter_stock_avail=$counter_stock_tot-$counter_sale_tot;
						if($counter_stock_avail>0)
						{
							$qty_updt=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity-$qty_transferred","where stock_godown_m_index='$chck_stock_m' and counter_index=$counter_indx");
							if($qty_updt==false)
							{
								pg_query($conn,"ROLLBACK");
								$error=1;
								
							}
						}
						else
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
							
						}
					}

		/*$chck_stock_d=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id' and sel_price='$sr'");	
		if($chck_stock_d)
		{
			$qty_updt=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity-$qty_transferred","where stock_godown_m_index='$chck_stock_m' and counter_index=$counter_indx");
			if($qty_updt==false)
			{
				pg_query($conn,"ROLLBACK");
				$error=1;
				break;
			}
		}*/
		$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
		$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
				for($k=1;$k<$rowcnt;$k++)
				{
					$val=$numrow[$k];
					$sel_producto=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
					//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
					$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
					if($prodct_index)
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
					$expiry_date=isset($_POST["txt_exp".$val]) && $_POST["txt_exp".$val] ? test_input($_POST["txt_exp".$val]) : '';
					$db_exp=getdbexpiry($expiry_date);
					$sr=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
					$qty_transferred=isset($_POST["txt_qty".$val]) && $_POST["txt_qty".$val] ? test_input($_POST["txt_qty".$val]) : '';
					$transfer_dep_index=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
					 $chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' and sel_price='$sr'");	
					$counter_stock_tot=getAfield($conn,"counter_quantity","godown.stock_godown_d","where 	stock_godown_m_index='$chck_stock_m' and counter_index='$counter_indx'");
						$counter_sale_tot=getAfield($conn,"sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$chck_stock_m' and counter_index='$counter_indx'");
						$counter_stock_avail=$counter_stock_tot-$counter_sale_tot;
						
					
					if($chck_stock_m && $counter_stock_avail>0 )
						{
							$qty_updt=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity-$qty_transferred","where stock_godown_m_index='$chck_stock_m' and counter_index=$counter_indx");
							if($qty_updt==false)
							{
								pg_query($conn,"ROLLBACK");
								$error=1;
								break;
							}
						}
					/*if($transfer_dep_index)
					{
						$mes_updat=UpdateQry($conn,"counter.counter_transfer_d","product_index='$prodct_index',product_id='$product_id',batch_id='$batch_id',expiry_date='$db_exp',sr='$sr',qty_transferred='$qty_transferred'","where transfer_dep_index='$transfer_dep_index'");
						if($mes_updat==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					else
					{
						$transfer_index=getAfield($conn,"transfer_index","counter.counter_transfer_m","where transfer_id='$trans_num'");
						$mesgsub=InsertQry($conn,"counter.counter_transfer_d","transfer_index,transfer_id,product_index,product_id,batch_id,expiry_date,sr,qty_transferred","'$transfer_index','$trans_num','$prodct_index','$product_id','$batch_id','$db_exp','$sr','$qty_transferred'");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
							break;
						}
					}*/
				}


/**************************************************/

				$app_status='3';
				$approve_date=date("Y-m-d H:i:s");
				$begtrans="BEGIN ";
				$exctrans=pg_query($conn,$begtrans);
				$updt_app_stat=UpdateQry($conn,"counter.counter_transfer_m","app_status='$app_status',transfer_date='$db_date',approve_user='$CurUsId',approve_date='$approve_date'","where transfer_index='$sel_order'");
				$activityflag=5;
				$activity_table_name='counter.counter_transfer_m';
				$activity_table_index1=getmaximumvalue('transfer_index',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				if($updt_app_stat==true && $activityqry==1 && $error==0)
				{
				pg_query($conn,"COMMIT");
				/*print("<script>alert('Stock Transfer Approved Successfully');</script>");*/
				print("<script>alert('Stock Transfer Approved Successfully'); window.parent.location.href='stock_transfernote.php';</script>");

				}
				else
				{

				print("<script>alert('Stock Transfer Approve Failed');</script>");
				pg_query($conn,"ROLLBACK");
				}
				}
				else
				{
				print("<script>alert('Check The Password Again!');</script>");
				}
	
	}//APROVE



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

		$( ".txtboxlarge12" ).autocomplete({
		source: 'search_product.php',
		minLength: 1
		});
		
	});
	
	</script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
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
			window.parent.location.href='stock_transfernote.php';
		}
		function fullvalid(btnid)
		{
			var times=document.getElementById("product_num").value;
			var flag=0;
			if(times)
			{
				var sp_vlu=times.split('~')
				var len=sp_vlu.length;
				for(var l=1;l<len;l++)
				{
					var valuel=sp_vlu[l];
					chk_vlu=document.getElementById('txt_qty'+valuel).value;
					//alert(chk_vlu);
					if(chk_vlu=="" || chk_vlu<=0)
					{
						flag=1;
					}
					
				}
			}
			if(times)
			{
				var sp_vlu=times.split('~')
				var len=sp_vlu.length;
				for(var l=0;l<len;l++)
				{
					var valuel=sp_vlu[l];
					if(!valuel)
					{
						cmp_qty(1);
					}
					else if(valuel>0)
					{
						cmp_qty(valuel);
					}
				}
			}
			else
			{
				cmp_qty(1);
			}
			
			var btnvlue=document.getElementById(btnid).value;
			if(!document.getElementById("dated").value)
			{
				alert("Please Select A Date");
				document.getElementById("dated").focus();
				return false;
			}
			else if(document.getElementById("sel_from").value==0)
			{
				alert("Please Select Transfer To");
				document.getElementById("sel_from").focus();
				return false;
			}
			
			else
			
			if(!document.getElementById("txt_product1").value)
			{
				alert("Please Select Atleast One Product");
				document.getElementById("txt_product1").focus();
				return false;
			}
			else
			if(!document.getElementById("txt_qty1").value || document.getElementById("txt_qty1").value==0)
			{
				alert("Please Enter Quantity");
				document.getElementById("txt_qty1").focus();
				return false;
			}
			else
			if(flag==1)
			{
				alert("Please Enter All Quantities");
				return false;
			}
			else
			if(btnid=="butn_appruv")
			{
			 //alert(btnid);
			    if(!document.getElementById("passwrd").value)
				{
			    alert("Please Enter Password");
				document.getElementById("passwrd").focus();
				return false;
				}
			}
			
			var times=document.getElementById("product_num").value;
					if(times)
					{
					var sp_vlu=times.split('~')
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
		//alert("i==="+i)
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
				// document.getElementById('butn_save').disabled=true;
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
			
			if(!document.getElementById("txt_product"+product_prev).value)
			{
				alert("Please Select Product");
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
					clear_row(im);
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
		function clear_row(im)
		{
		document.getElementById("txt_product"+im).value="";
		document.getElementById("txt_product_code"+im).value="";
		document.getElementById("txt_index"+im).value="";
		document.getElementById("txt_type"+im).value="";
		document.getElementById("txt_mfg"+im).value="";
		document.getElementById("txt_batch"+im).value="";
		document.getElementById("txt_exp"+im).value="";
		document.getElementById("txt_sr"+im).value="";
		document.getElementById("txt_qty"+im).value="";
		document.getElementById("txt_stock"+im).value="";
		//document.getElementById("txt_hid_id"+im).value="";
		//document.getElementById("txt_tot1").value="";
		}
		function goaction_office()
		{
			var corder_index=document.getElementById("trnsfr_index").value;
			
			window.open ('transfrnot_report.php?tra_index='+corder_index);
			
		}
		
		function goaction_word()
		{
			var order_indx=document.getElementById("trnsfr_index").value;
			//alert(order_indx);
			window.open ('transfrnot_word.php?tra_index='+order_indx);
			
		}
/***********************************************************************/
		function search_action(row_id)
		{
			var times=document.getElementById("product_num").value;
			var dispvl="";
			if(times!="")
			{
			    var sp_vlu=times.split('~')
				var len=sp_vlu.length;
				
				for(var l=1;l<=len-1;l++)
				{
					
					var valuel=sp_vlu[l];
					valuel=valuel-1;
					chk_vlu=document.getElementById('txt_product'+valuel).value;
					dispvl=dispvl+'~'+chk_vlu;
				}
				
			}
			if(document.getElementById('sel_from').value==0)
			{
				alert("Please Select To Counter");
				document.getElementById('sel_from').focus();
			}
			else
			window.open("stock_transfer_search.php?row_id="+ row_id+"&dispvl="+dispvl ,"_blank",'scrollbars=yes,resizable=yes,width=800,height=400');
		}
/**********************************************************************/
		function cmp_qty(id)
					{
					
							var avail_qty=document.getElementById('txt_stock'+id).value;
							var enterd_qty=document.getElementById('txt_qty'+id).value;
							if(parseInt(enterd_qty,10)>parseInt(avail_qty,10))
							//if(x<y)
							{
							alert("Quantity entered is greater than available stock");
							document.getElementById('txt_qty'+id).value="";
							document.getElementById('txt_qty'+id).focus();
							return false;
							}
							else if(parseInt(enterd_qty,10)==0)
							{
							//alert("Please Enter A Valid Quantity");
							document.getElementById('txt_qty'+id).value="";
							document.getElementById('txt_qty'+id).focus();
							return false;
							}
							else 
							return true;
					}
/***********************************************************************************/
function pdtautocomplete(val,str)
{
   $(document).ready(function()
   {
        $("#txt_product"+val).autocomplete({
        source: 'search_product_auto.php', // The source of the AJAX results
        minLength: 1,
			select: function ( event, ui )
			{   // What happens when an autocomplete result is selected
				$("#txt_product"+val).val( ui.item.value );
				$('#txt_product_code'+val).val( ui.item.id );
				$('#txt_index'+val).val( ui.item.id1 );
		    }
      });
  });
}
 function split_product(value,id)
	{
	var split_value=value.split('***');
	document.getElementById("txt_product"+id).value=split_value[0];
	//document.getElementById("txt_product_code"+id).value=split_value[1];
	}
/*********************************************************************************/
	</script>
	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	 <style>
        body {
            font-family: Arial, sans-serif;
        }
        .tb_main1m {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
        }
        .headerrow {
            background-color: #f2f2f2;
        }
        .headerrow td {
            text-align: center;
            font-weight: bold;
            padding: 10px;
        }
        .fieldsetnew {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
        }
        .fieldsetnew legend {
            font-weight: bold;
        }
        .labels {
            text-align: left;
            padding: 10px;
        }
        .txtbox {
            width: 100%;
            padding: 5px;
            box-sizing: border-box;
        }
        .mandatory {
            color: red;
        }
        .txtbox[readonly] {
            background-color: #f9f9f9;
        }
        textarea {
            width: 100%;
            padding: 5px;
            box-sizing: border-box;
        }
    </style>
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
	if($flagfunc)
	{
	if($counter_indx)
	{
	?>
	<br><br><br><br>
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<input type="hidden" name="trnsfr_index" id="trnsfr_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
    <input type="hidden" name="img_id" id="img_id" value="">
	<table class="tb_main1m" cellpadding="3" cellspacing="3" border="0" align="center">
        <tr class="headerrow">
            <td colspan="3"><b>DEBIT NOTE</b></td>
        </tr>
        <tr>
            <td class="labels">
                <fieldset class="fieldsetnew">
                    <legend>DEBIT NOTE</legend>
                    <table width="100%">
                        <tr>
                            <td width="25%" align="left"><label>Debit Note No</label> <span class="mandatory">*</span></td>
                            <td width="5%">:</td>
                            <td width="30%"><input type="text" name="txt_refund_no" id="txt_refund_no" class="txtbox" value="<?php echo $refund_id; ?>" maxlength="20" readonly></td>
                            <td width="15%" align="left"><label>Date</label> <span class="mandatory">*</span></td>
                            <td width="5%">:</td>
                            <td width="20%"><input type="text" name="txt_date" id="txt_date" value="<?php echo $curnt_date; ?>" onBlur="checkDate(this);" class="txtbox" maxlength="10" readonly></td>
                        </tr>
                        <tr>
                            <td align="left"><label>Invoice No.</label> <span class="mandatory">*</span></td>
                            <td>:</td>
                            <td><input name="txt_billno" id="txt_billno" type="text" autocomplete="off" class="txtbox" maxlength="50" onKeyPress="return numeric(event);"></td>
                            <td align="left"><label>Invoice Date</label></td>
                            <td>:</td>
                            <td><input type="text" name="txt_bill_date" id="txt_bill_date" class="txtbox"></td>
                        </tr>
                        <tr>
                             <td><label>RECEIVER Name:</label></td>
							 <td align="left">:</td>
							  <td><input type="text" name="txt_receiver_name" id="txt_receiver_name" class="txtbox"></td>
                             <td><label>RECEIVER Address:</label></td>
                           <td align="left">:</td>
                          
                            <td ><textarea name="txt_address" id="txt_address" cols="25" rows="3"></textarea></td>
                        </tr>
                        <tr>
                            <td align="left"><label>RECEIVER GST NO:</label></td>
                            <td>:</td>
                            <td><input type="text" name="txt_gst_no" id="txt_gst_no" class="txtbox"></td>
                            <td align="left"><label>Bank Name:</label></td>
                            <td>:</td>
                            <td><input type="text" name="txt_bank_name" id="txt_bank_name" class="txtbox"></td>
                        </tr>
                        <tr>
                            <td align="left"><label>Account Number:</label></td>
                            <td>:</td>
                            <td><input type="text" name="txt_account_no" id="txt_account_no" class="txtbox"></td>
                            <td align="left"><label>IFSC Code:</label></td>
                            <td>:</td>
                            <td><input type="text" name="txt_ifsc_code" id="txt_ifsc_code" class="txtbox"></td>
                        </tr>
                    </table>
                </fieldset>
            </td>
        </tr>
    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="103%" height="163">
			<tr>
				
		  		<td colspan="6" ><legend>Product Details</legend></td>
		 		 <td colspan="1"></td>
		  	</tr>
		<tr bgcolor="#CC9999">
			<th width="27%" align="center" class="tdtr1s">Product Name</th>
			<th width="11%" align="center" class="tdtr1s">HSN Code</th>
			<th width="11%" align="center" class="tdtr1s">UOM</th>
			<th width="11%" align="center" class="tdtr1s">Qty</th>
			<th width="11%" align="center" class="tdtr1s">Rate</th>
			<th width="11%" align="center" class="tdtr1s">Amount</th>

			<th width="11%" align="center" class="tdtr1s">Disc</th>
			<th width="11%" align="center" class="tdtr1s">Taxable Value</th>
            <th colspan="2" align="center" class="tdtr1s">CGST</th>
            <th colspan="2" align="center" class="tdtr1s">SGST</th>
            <th colspan="2" align="center" class="tdtr1s">IGST</th>
			<th width="11%" align="center" class="tdtr1s">Total</th>

			<th width="3%" bgcolor="#FFFFFF"></th>
		</tr>
        <tr bgcolor="#CC9999">
        <!-- Sub-Headers for the tax columns -->
        <th width="27%" align="center" class="tdtr1s"></th>
			<th width="11%" align="center" class="tdtr1s"></th>
			<th width="11%" align="center" class="tdtr1s"></th>
			<th width="11%" align="center" class="tdtr1s"></th>
			<th width="11%" align="center" class="tdtr1s"></th>
			<th width="11%" align="center" class="tdtr1s"></th>

			<th width="11%" align="center" class="tdtr1s"></th>
			<th width="11%" align="center" class="tdtr1s"></th>

        <th width="5%" align="center" class="tdtr1s">Rate</th>
        <th width="6%" align="center" class="tdtr1s">Amount</th>
        <th width="5%" align="center" class="tdtr1s">Rate</th>
        <th width="6%" align="center" class="tdtr1s">Amount</th>
        <th width="5%" align="center" class="tdtr1s">Rate</th>
        <th width="6%" align="center" class="tdtr1s">Amount</th>
		<th width="11%" align="center" class="tdtr1s"></th>
    </tr>
		<tr>
		<?php
		//echo $sup_index;
		?>
			<input type="hidden" name="txt_hid_id1" id="txt_hid_id1" value="">
			<td align="center" nowrap="nowrap"><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge1"  
            onKeyPress="return pdtautocomplete(1,this.value);"  onChange="split_product(this.value,1);return load_product_details(this.value,1);" >
			<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(1);" title="Search" style=" cursor:pointer; ">
			<!--<input type="text" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge1" >-->
			</td>
			<td align="center"><input type="text" name="txt_type1" id="txt_type1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_mfg1" id="txt_mfg1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_exp1" id="txt_exp1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_sr1" id="txt_sr1" value="" class="txtboxavrg" maxlength="10" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_stock1" id="txt_stock1" value="" class="txtboxavrg" maxlength="5" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_qty1" id="txt_qty1" value="" class="txtboxavrg" maxlength="10" onKeyUp="cmp_qty(1);">
            <input type="hidden" name="txt_product_code1" id="txt_product_code1" class="txtboxavrg"/>
             <input type="hidden" name="txt_index1" id="txt_index1" class="txtboxavrg"/>
            </td>
            <td align="center"><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_exp1" id="txt_exp1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_sr1" id="txt_sr1" value="" class="txtboxavrg" maxlength="10" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_stock1" id="txt_stock1" value="" class="txtboxavrg" maxlength="5" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_exp1" id="txt_exp1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_exp1" id="txt_exp1" value="" class="txtboxavrg" readonly="readonly"></td>

            <td align="center"><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="addmoreproduct();"/></td>
		</tr>
		<?php
		for($im=2;$im<=200;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="">
			<td align="center" nowrap="nowrap"><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge1" onKeyPress="return pdtautocomplete('<?php echo $im ?>',this.value);" onChange="split_product(this.value,<?php echo $im ?>);return load_product_details(this.value,'<?php echo $im ?>');">
			<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(<?php echo $im ?>);" title="Search" style=" cursor:pointer; ">
			<!--<input type="text" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge1">-->
			</td>
			<td align="center"><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_mfg<?php echo $im ?>" id="txt_mfg<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_exp<?php echo $im ?>" id="txt_exp<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_sr<?php echo $im ?>" id="txt_sr<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_stock<?php echo $im ?>" id="txt_stock<?php echo $im ?>" value="" class="txtboxavrg" maxlength="5" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10" onKeyUp="cmp_qty(<?php echo $im ?>);" >
			<td align="center"><input type="text" name="txt_exp1" id="txt_exp1" value="" class="txtboxavrg" readonly="readonly"></td>

     <input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" class="txtboxavrg"/>
     <input type="hidden" name="txt_index<?php echo $im ?>" id="txt_index<?php echo $im ?>" class="txtboxavrg"/>        
            </td>
			<td align="center"><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>
		</tr>
		<?php
		}
		?>
		</table>
        
		</fieldset></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			
			<td align="center"><input type="submit" name="butn_appruv" id="butn_appruv" class="button1m" value="Approve" onClick="return fullvalid(this.id);" style="display:none; "> 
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
		<table id="stock_transfr_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="20%" align="left">Transfer Id</th>
		<th width="15%" align="left">Date</th>
		<th width="12%" align="left">Transfer To</th>
		<!--<th width="16%" align="left">Remark</th>-->
		<th width="12%" align="left">User</th>
		<th width="16%" align="left">Created Time</th>
		<th width="16%" align="left">Approve Status</th>
		<th width="10%" align="left">Status</th>
		<th width="8%" align="left">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="20%" align="left">Transfer Id</th>
		<th width="15%" align="left">Date</th>
		<th width="12%" align="left">Transfer To</th>
		<!--<th width="16%" align="left">Remark</th>-->
		<th width="12%" align="left">User</th>
		<th width="16%" align="left">Created Time</th>
		<th width="16%" align="left">Approve Status</th>
		<th width="10%" align="left">Status</th>
		<th width="8%" align="left">Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#stock_transfr_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 6 }],
					"sAjaxSource": "stock_transfr_grid.php"
				});
				
		  		$('#stock_transfr_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#stock_transfr_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr>
	</table>
	<?php
	}
	?>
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