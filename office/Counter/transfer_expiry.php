<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Counter/counter_expiry_ajax1.js");
	include("../Godown/mcpmscost.js");
	include("../Counter/edit_color_change.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	if($CurUsId)
	{
	 $curusrpasswrd=getAfield($conn,"pasword","security.userdetails","where userid=$CurUsId");
	}
	
	//echo $CurUsId;
	$roleid=$_SESSION['user_role']; 
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	if($counter_index=="") $counter_index =0;
	$UsrOffiId=$_SESSION['office_type'];
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_exp'];
	$_SESSION['pster_exp']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve*/
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
	}
	if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;
	
	
	$purchase_num=getnextdid($conn,$counter_indx);
	///////////////Get Next Purchase Number/////////////////////////////////////////////////////////////////////////////////////////
	function getnextdid($conn,$counter)
	{
		if($counter)
		{
			$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter");
			$cryr=date('y');
			$rslt=pg_query($conn,"select max(cdamage_index) as damage from counter.counter_damaged_stock_m where counter_index='$counter'");
			$myRow=pg_fetch_object($rslt);
			$damage=$myRow->damage;
			
			if($damage)
			{
				$cdamage_id=getAfield($conn,"cdamage_id","counter.counter_damaged_stock_m","where cdamage_index=$damage");
			
				$id=explode("/", $cdamage_id);
				$nxtid=$id[2]+1;
				$nxt_dam_id=$counter_id.'/STN/'.$nxtid;
			}
			else
			{
				$nxtid=1;
				$nxt_dam_id=$counter_id.'/STN/'.$nxtid;
			}
			return($nxt_dam_id);
		}
	}
	
	
	if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
	{
		$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
		$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
		$trans_num=isset($_POST["trans_num"]) && $_POST["trans_num"] ? test_input($_POST["trans_num"]) : '';
		$date=isset($_POST['dated']) && trim($_POST['dated'] )? $_POST['dated'] :'';
		$db_date=getdbdate($date);
		$dtype=isset($_POST["sel_type"]) && $_POST["sel_type"] ? test_input($_POST["sel_type"]) : 0;
		$remarks=isset($_POST["remark"]) && $_POST["remark"] ? test_input($_POST["remark"]) : "";
		$total=isset($_POST["txt_totl"]) && $_POST["txt_totl"] ? test_input($_POST["txt_totl"]) : "";
		$status='P';
		$val=1;
		$app_status=1;
		$stock_chk=0;
		if($_POST['butn_save']=="Save")
		{
			$begtrans="BEGIN ";
			$error=0;
			$exctrans=pg_query($conn,$begtrans);
			$trans_num=getnextdid($conn,$counter_indx);
			if(!$num_product)
			{
				$prdct_name=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
				//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name'");
				//if($prodct_index)
				$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
				if($prodct_index)
				$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
				$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
				 $expiry_date=isset($_POST['txt_expiry'.$val]) && trim($_POST['txt_expiry'.$val] )? $_POST['txt_expiry'.$val] :'';
				// $db_expi=getdbdate($expiry_date);
				$db_expi=getdbexpiry($expiry_date);
				
				$quantity=isset($_POST["txt_iqty".$val]) && $_POST["txt_iqty".$val] ? test_input($_POST["txt_iqty".$val]) : ''; 
				$rate=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
				if($trans_num && $date && $total && $prodct_index)
				{
					
					//$stock=get_Counter_stock_count($conn,$prodct_index,$counter_indx,$batch_id,$rate); print("hii".$stock);
					$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' "); //and sel_price='$rate'
					$stock=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$counter_indx"); 
					if($stock>0 && $quantity<=$stock)
					{
						$mesgmain=InsertQry($conn,"counter.counter_damaged_stock_m","cdamage_id,counter_index,counter_id,cdamage_date,dtype,remarks,total,status,userid,app_status","'$trans_num','$counter_indx','$counter_id','$db_date','$dtype','$remarks','$total','$status','$CurUsId','$app_status'");
						if($mesgmain==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
						$cdamage_index=getAfield($conn,"cdamage_index","counter.counter_damaged_stock_m","where cdamage_id='$trans_num'");
						$mesgsub=InsertQry($conn,"counter.counter_damaged_stock_d","cdamage_index,cdamage_id,product_index,product_id,batch_id,expiry_date,quantity,rate","'$cdamage_index','$trans_num','$prodct_index','$product_id','$batch_id','$db_expi','$quantity','$rate'");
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
				//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name'");
				//if($prodct_index)
				$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
				if($prodct_index)
				$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
				$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
				$expiry_date=isset($_POST['txt_expiry'.$val]) && trim($_POST['txt_expiry'.$val] )? $_POST['txt_expiry'.$val] :'';
				//$db_expi=getdbdate($expiry_date);
				$db_expi=getdbexpiry($expiry_date);
				$quantity=isset($_POST["txt_iqty".$val]) && $_POST["txt_iqty".$val] ? test_input($_POST["txt_iqty".$val]) : '';
				$rate=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
				if($trans_num && $date && $total && $prodct_index)
				{
					//$stock=get_Counter_stock_count($conn,$prodct_index,$counter_indx,$batch_id,$rate);
					$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' ");
					$stock=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$counter_indx"); 
					if($stock>0 && $quantity<=$stock)
					{
						$mesgmain=InsertQry($conn,"counter.counter_damaged_stock_m","cdamage_id,counter_index,counter_id,cdamage_date,dtype,remarks,total,status,userid,app_status","'$trans_num','$counter_indx','$counter_id','$db_date','$dtype','$remarks','$total','$status','$CurUsId','$app_status'");
						if($mesgmain==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
						$cdamage_index=getAfield($conn,"cdamage_index","counter.counter_damaged_stock_m","where cdamage_id='$trans_num'");
						$mesgsub=InsertQry($conn,"counter.counter_damaged_stock_d","cdamage_index,cdamage_id,product_index,product_id,batch_id,expiry_date,quantity,rate","'$cdamage_index','$trans_num','$prodct_index','$product_id','$batch_id','$db_expi','$quantity','$rate'");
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
					//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name'");
					$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
					if($prodct_index)
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
					$expiry_date=isset($_POST['txt_expiry'.$val]) && trim($_POST['txt_expiry'.$val] )? $_POST['txt_expiry'.$val] :'';
					//$db_expi=getdbdate($expiry_date);
					$db_expi=getdbexpiry($expiry_date);
					$quantity=isset($_POST["txt_iqty".$val]) && $_POST["txt_iqty".$val] ? test_input($_POST["txt_iqty".$val]) : '';
					$rate=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
					if($trans_num && $date && $total && $prodct_index)
					{
						//$stock=get_Counter_stock_count($conn,$prodct_index,$counter_indx,$batch_id,$rate);
						$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' ");
						$stock=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$counter_indx"); 
						if($stock>0 && $quantity<=$stock)
						{
							$cdamage_index=getAfield($conn,"cdamage_index","counter.counter_damaged_stock_m","where cdamage_id='$trans_num'");
							$mesgsub=InsertQry($conn,"counter.counter_damaged_stock_d","cdamage_index,cdamage_id,product_index,product_id,batch_id,expiry_date,quantity,rate","'$cdamage_index','$trans_num','$prodct_index','$product_id','$batch_id','$db_expi','$quantity','$rate'");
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
			$activity_table_name='counter.counter_damaged_stock_m';
			$activity_table_index1=getmaximumvalue('cdamage_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($stock_chk==1 )
			{
				print("<script>alert('Stock Not Availabe In Counter');</script>");
			
			}
			else
			if($error==0 && $stock_chk==0 && $activityqry==1)
			{
				pg_query($conn,"COMMIT");
				print("<script>alert('Transfering Success');  window.parent.location.href='transfer_expiry.php';</script>");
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
			$sel_order=isset($_POST["exp_trans_index"]) && $_POST["exp_trans_index"] ? test_input($_POST["exp_trans_index"]) : '';
			if($_POST['butn_save']=="Update")
			$app_status=2;
			else
			$app_status=3;
			$stock_chk=0;
			$chk_apprv=getAfield($conn,"app_status","counter.counter_damaged_stock_m","where cdamage_index='$sel_order'");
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
						$sel_order_dep=isset($_POST['txt_hid_id'.$sub_fiel]) && trim($_POST['txt_hid_id'.$sub_fiel] )? $_POST['txt_hid_id'.$sub_fiel] :'';
						
						if($sel_order_dep && $sel_order)
						$msg_dlt=pg_query($conn,"delete from counter.counter_damaged_stock_d where cdamage_index=$sel_order and cdamage_dep_index=$sel_order_dep");
						if($msg_dlt==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					
				}
					
				//update and insert
				
				$updt_app_stat=UpdateQry($conn,"counter.counter_damaged_stock_m","app_status='$app_status',total='$total',cdamage_date='$db_date'","where cdamage_index='$sel_order'");
				if($updt_app_stat==false)
				{
					pg_query($conn,"ROLLBACK");
					$error=1;
				}
				$sel_order_dep=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
				$prdct_name=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
				//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name'");
				$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
				if($prodct_index)
				$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
				$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
				$expiry_date=isset($_POST['txt_expiry'.$val]) && trim($_POST['txt_expiry'.$val] )? $_POST['txt_expiry'.$val] :'';
				//$db_expi=getdbdate($expiry_date);
				$db_expi=getdbexpiry($expiry_date);
				$quantity=isset($_POST["txt_iqty".$val]) && $_POST["txt_iqty".$val] ? test_input($_POST["txt_iqty".$val]) : '';
				$rate=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
				if($sel_order_dep && $prodct_index && $expiry_date && $quantity && $date)
				{
					//echo $sel_order_dep;
					//$stock=get_Counter_stock_count($conn,$prodct_index,$counter_indx,$batch_id,$rate);
					$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' ");
						$stock=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$counter_indx"); 
					if($stock>0 && $quantity<=$stock)
					{
						
						$mes_updat=UpdateQry($conn,"counter.counter_damaged_stock_d","product_index='$prodct_index',product_id='$product_id',batch_id='$batch_id',expiry_date='$db_expi',quantity='$quantity',rate='$rate'","where cdamage_dep_index='$sel_order_dep'");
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
					//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$prdct_name'");
					$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
					if($prodct_index)
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
					$expiry_date=isset($_POST['txt_expiry'.$val]) && trim($_POST['txt_expiry'.$val] )? $_POST['txt_expiry'.$val] :'';
					//$db_expi=getdbdate($expiry_date);
					$db_expi=getdbexpiry($expiry_date);
					$quantity=isset($_POST["txt_iqty".$val]) && $_POST["txt_iqty".$val] ? test_input($_POST["txt_iqty".$val]) : '';
					$rate=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
					
					if($sel_order_dep && $prodct_index && $expiry_date && $quantity && $date)
					{
						//$stock=get_Counter_stock_count($conn,$prodct_index,$counter_indx,$batch_id,$rate);
						$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' ");
						$stock=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$counter_indx"); 
						if($stock>0 && $quantity<=$stock)
						{
							
							$mes_updat=UpdateQry($conn,"counter.counter_damaged_stock_d","product_index='$prodct_index',product_id='$product_id',batch_id='$batch_id',expiry_date='$db_expi',quantity='$quantity',rate='$rate'","where cdamage_dep_index='$sel_order_dep'");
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
					if($trans_num && $date && $total && $prodct_index)
					{
						//$stock=get_Counter_stock_count($conn,$prodct_index,$counter_indx,$batch_id,$rate);
						$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' ");
						$stock=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$counter_indx"); 
						if($stock>0 && $quantity<=$stock)
						{
							$cdamage_index=getAfield($conn,"cdamage_index","counter.counter_damaged_stock_m","where cdamage_id='$trans_num'");
							$mesgsub=InsertQry($conn,"counter.counter_damaged_stock_d","cdamage_index,cdamage_id,product_index,product_id,batch_id,expiry_date,quantity,rate","'$cdamage_index','$trans_num','$prodct_index','$product_id','$batch_id','$db_expi','$quantity','$rate'");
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
			$activity_table_name='counter.counter_damaged_stock_m';
			$activity_table_index1=getmaximumvalue('cdamage_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				if($stock_chk==1)
				{
					print("<script>alert('Stock Not Availabe In Godown');</script>");
					pg_query($conn,"ROLLBACK");
				}
				else
				if($error==0 && $stock_chk==0 && $_POST['butn_save']=="Update" && $activityqry==1)
				{
					pg_query($conn,"COMMIT");
					print("<script>alert('Bad Stock Details Updated Successfully'); window.parent.location.href='transfer_expiry.php';</script>");
				}
				
			}
		}
		
	}
	if(isset($_POST['butn_appruv']))
	{
		$sel_order=isset($_POST["exp_trans_index"]) && $_POST["exp_trans_index"] ? test_input($_POST["exp_trans_index"]) : '';
		
		 $passwrd=isset($_POST['passwrd']) && trim($_POST['passwrd'] )? $_POST['passwrd'] :'';
		 $orgpasswd=md5($passwrd);
		 if($orgpasswd==$curusrpasswrd)
		{
		$dtype=isset($_POST["sel_type"]) && $_POST["sel_type"] ? test_input($_POST["sel_type"]) : 0;
		$app_status=3;
		$begtrans="BEGIN ";
		$error=0;
		$exctrans=pg_query($conn,$begtrans);
		$sql_qry="select * from counter.counter_damaged_stock_d where cdamage_index='$sel_order'";
		$reslt_q=pg_query($conn,$sql_qry);
		while($rows=pg_fetch_object($reslt_q))
		{
			$product_index=$rows->product_index;
			$product_id=$rows->product_id;
			$batch_id=$rows->batch_id;
			$expiry_date1=$rows->expiry_date;
			$db_expi=getdbdate($expiry_date1);
			$quantity=$rows->quantity;
			$rate=$rows->rate;
			$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id' ");
			/*if($dtype=='D')
			{
				$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity-$quantity,damaged='$quantity'","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$counter_indx'");
				if($updt_stk_gdnm==false)
				{
					$error=1;
					break;
				}
			}
			else
			if($dtype=='B')
			{
				$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity-$quantity,banned='$quantity'","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$counter_indx'");
				if($updt_stk_gdnm==false)
				{
					$error=1;
					break;
				}
			}
			else
			if($dtype=='E')
			{
				$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity-$quantity,expired='$quantity'","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$counter_indx'");
				if($updt_stk_gdnm==false)
				{
					$error=1;
					break;
				}
			}
			else
			if($dtype=='P')
			{
				$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity-$quantity,pricerevision='$quantity'","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$counter_indx'");
				if($updt_stk_gdnm==false)
				{
					$error=1;
					break;
				}
			}
			else
			if($dtype=='S')
			{
				$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity-$quantity,slowmoving='$quantity'","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$counter_indx'");
				if($updt_stk_gdnm==false)
				{
					$error=1;
					break;
				}
			}*/
			if($dtype)
			{
				$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity-$quantity","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$counter_indx'");
				if($updt_stk_gdnm==false)
				{
					$error=1;
					break;
				}
			}
		}
		if($error==1)
		{
			pg_query($conn,"ROLLBACK");
		}
		else
		{
			$approve_date=date("Y-m-d H:i:s");
			$updt_app_stat=UpdateQry($conn,"counter.counter_damaged_stock_m","app_status='$app_status',approve_user='$CurUsId',cdamage_date='$db_date',approve_date='$approve_date'","where cdamage_index='$sel_order' and counter_index='$counter_indx'");
			if($updt_app_stat==false)
			{
				pg_query($conn,"ROLLBACK");
				$error=1;
			}
		}
		$activityflag=5;
			$activity_table_name='counter.counter_damaged_stock_m';
			$activity_table_index1=getmaximumvalue('cdamage_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		if($error==0 && $activityqry==1)
		{
			pg_query($conn,"COMMIT");
			print("<script>alert('Details Approved Successfully');</script>");
		
		}
		else
		{
			print("<script>alert('Details Approve Failed');</script>");
		}
	}
	else
	{
	  print("<script>alert('Check The Password Again!');</script>");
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

		$( ".txtboxlarge1" ).autocomplete({
		source: 'searchmeterial.php',
		minLength: 1
		});
		
		$( ".txtboxavrg12" ).autocomplete({
		source: 'searchmunit.php',
		minLength: 1
		});
		
	});
	</script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script>
	function split_product(value,id)
	{
	var split_value=value.split('***');
	document.getElementById("txt_product"+id).value=split_value[0];
	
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
								 var flag=0;
								addmoreproduct();
								document.getElementById("txt_product"+timesdis).focus();
								return false;
								}
								else
								{
								document.getElementById("butn_save").focus();
								return true;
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
			window.parent.location.href='transfer_expiry.php';
		}
		function fullvalid(btnid)
		{
			var times=document.getElementById("product_num").value;
		    var btnvlue=document.getElementById(btnid).value;
			//alert(btnvlue);
			var flag;
			
			if(!document.getElementById("dated").value)
			{
				alert("Please Select A Date");
				document.getElementById("dated").focus();
				return false;
			}
			else
			if(document.getElementById("sel_type").value==0)
			{
				alert("Please Select A Type");
				document.getElementById("sel_type").focus();
				return false;
			}
			else
			if((btnid=="butn_appruv") || (flag==0))
			{
			 //alert(flag);
			 //alert(btnid);
			    if(!document.getElementById("passwrd").value)
				{
			    alert("Please Enter Password");
				document.getElementById("passwrd").focus();
				return false;
				}
			}
			else
			{
			
			       var prod_num=document.getElementById('product_num').value;
					prod_num_arr=prod_num.split('~');
					prod_num_arr[0]=1;
					for(var i=0;i<prod_num_arr.length;i++)
					{
							 if(!document.getElementById("txt_product"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Choose a product");
								document.getElementById("txt_product"+prod_num_arr[i]).focus();
								return false;
							}
							else if(!document.getElementById("txt_batch"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a Batch Id");
								document.getElementById("txt_batch"+prod_num_arr[i]).focus();
								return false;
							}
							else  if(!document.getElementById("txt_expiry"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a Expiry Date");
								document.getElementById("txt_expiry"+prod_num_arr[i]).focus();
								return false;
								
							}
							else  if(!document.getElementById("txt_sr"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a Rate");
								document.getElementById("txt_sr"+prod_num_arr[i]).focus();
								return false;
								
							}
							else  if(!document.getElementById("txt_iqty"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a Quantity");
								document.getElementById("txt_iqty"+prod_num_arr[i]).focus();
								return false;
								
							}
							else  if(!document.getElementById("txt_amnt"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a Amount");
								document.getElementById("txt_amnt"+prod_num_arr[i]).focus();
								return false;
								
							}
							
							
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
				alert("Please Select A Product");
				document.getElementById("txt_product"+product_prev).focus();
				return false;
				
			}
			else
			if(!document.getElementById("txt_iqty"+product_prev).value)
			{
				alert("Please Enter Quantity");
				document.getElementById("txt_iqty"+product_prev).focus();
				return false;
			}
			else
			{
			 //alert("haiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiii");
			 //alert(timesdis);
			
			    document.getElementById('added'+timesdis).style.display="";
				vlaid=times+'~'+timesdis;
				
				document.getElementById("product_num").value=vlaid;
				//alert(vlaid);
				
				
				
				var totl=document.getElementById("txt_totl").value.toFixed(2);
				if(totl=="")
				totl=0;
				totl = parseFloat(totl);
				totl=totl.toFixed(2);
				
				//alert("================"+totl );
				var amount=parseFloat(document.getElementById("txt_amnt"+timesdis).value);
				if(!amount)
				amount=0;
				 
				amount = parseFloat(amount).toFixed(2);
				totl=totl+amount;
				document.getElementById("txt_totl").value=totl.toFixed(2);
				
				
				
			}
			
		}
		function clear_row(im)
		{
		document.getElementById("txt_product"+im).value="";
		document.getElementById("txt_product_code"+im).value="";
		document.getElementById("txt_index"+im).value="";
		document.getElementById("txt_type"+im).value="";
		document.getElementById("txt_mfgr"+im).value="";
		document.getElementById("txt_batch"+im).value="";
		document.getElementById("txt_expiry"+im).value="";
		document.getElementById("txt_sr"+im).value="";
		document.getElementById("txt_stock"+im).value="";
		document.getElementById("txt_iqty"+im).value="";
		document.getElementById("txt_amnt"+im).value="";
		//document.getElementById("txt_hid_id"+im).value="";
		//document.getElementById("txt_tot1").value="";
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
			var amount=document.getElementById("txt_amnt"+im).value;
					if(!amount)
					amount=0;
					var totl=document.getElementById("txt_totl").value;
					if(!totl)
					totl=0;
					totl = parseFloat(totl);
					totl=totl.toFixed(2);
					amount = parseFloat(amount);
					totl= parseFloat(totl)- parseFloat(amount);
					document.getElementById("txt_totl").value=totl.toFixed(2);
			for(var j=0;j<=len-1;j++)
			{
				if(sp_vlu[j]==im)
				{
					clear_row(im);
					document.getElementById('added'+im).style.display="none";
					
					sp_vlu[j]=0;
					
					/*var amount=document.getElementById("txt_amnt"+im).value;
					if(!amount)
					amount=0;
					var totl=document.getElementById("txt_totl").value;
					if(!totl)
					totl=0;
					totl = parseFloat(totl);
					amount = parseFloat(amount);
					totl=totl-amount;
					document.getElementById("txt_totl").value=totl;*/
					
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
			var expir_indx=document.getElementById("exp_trans_index").value;
			
			window.open ('trans_exp_report.php?expir_indx='+expir_indx);
			
		}
		
		function goaction_word()
		{
			var expir_indx=document.getElementById("exp_trans_index").value;
			//alert(order_indx);
			window.open ('trans_exp_word.php?expir_indx='+expir_indx);
			
		}
		function search_action(row_id)
		{
			if(document.getElementById("sel_type").value==0)
			{
				alert("Please Select Type");
				document.getElementById("sel_type").focus();
				return false;
			}
			else
			{
				var times=document.getElementById("product_num").value;
				var counter=document.getElementById('counter').value;
				var dispvl="";
				var batchval="";
				if(times!="")
				{
					
					var sp_vlu=times.split('~')
					var len=sp_vlu.length;
					chk_vlu=document.getElementById('txt_product1').value;
					chk_btch=document.getElementById('txt_batch1').value;
					
					chk_btch=trim(chk_btch);
					dispvl=dispvl+'~'+chk_vlu;
					batchval=batchval+'~'+chk_btch;
					for(var l=1;l<=len-1;l++)
					{
						
						var valuel=sp_vlu[l];
						valuel=valuel;
						chk_vlu=document.getElementById('txt_product'+valuel).value;
						
						chk_btch=document.getElementById('txt_batch'+valuel).value;
						chk_btch=trim(chk_btch);
						dispvl=dispvl+'~'+chk_vlu;
						batchval=batchval+'~'+chk_btch;
						
					}
					
					
				}
				var stype=document.getElementById("sel_type").value;
				window.open("expiry_transfer_search.php?row_id="+ row_id+"&dispvl="+dispvl+"&type="+stype+"&batchd="+batchval+"&counter="+counter ,"_blank",'scrollbars=yes,resizable=yes,width=850,height=400');
				//window.open("search_product_expi.php?row_id="+ row_id+"&dispvl="+dispvl+"&type="+stype+"&batchd="+batchval ,"_blank",'scrollbars=yes,resizable=yes,width=800,height=400');
			}
		}
		function calculate_amount(qtyty,id)
		{
			var rate=document.getElementById("txt_sr"+id).value;
			if(qtyty>0)
			{
			var amount=parseInt(qtyty)*parseFloat(rate);
			}
			else
			{
			var amount=0;
			}
			document.getElementById("txt_amnt"+id).value=amount.toFixed(2);
			/*var totl=document.getElementById("txt_totl").value;
			if(!totl)
			totl=0.0;
			totl = parseFloat(totl);
			amount = parseFloat(amount);
			totl=totl+amount;
			document.getElementById("txt_totl").value=totl;*/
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
					var totl=parseFloat(document.getElementById("txt_amnt"+valuel).value);
					//alert(totl);
					//totl = parseFloat(totl);
					sum= parseFloat(sum);
					if(!totl )
					  totl=0;
					
					sum=parseFloat(sum)+parseFloat(totl);
					
				}
				totl1 = parseFloat(totl1);
				sum=parseFloat(sum)+parseFloat(totl1);
				document.getElementById("txt_totl").value=sum;
				
			}
			else
			{
				var totl1=document.getElementById("txt_amnt1").value;
				document.getElementById("txt_totl").value=parseFloat(totl1);
			}
		}
		function clearprdct()
		{
			document.getElementById("txt_totl").value="";
			var m=2;
			for(var k=1;k<=50;k++)
			{
				document.getElementById("txt_product"+k).value="";
				document.getElementById("txt_product_code"+k).value="";
				document.getElementById("txt_product"+k).value="";
				document.getElementById("txt_type"+k).value="";
				document.getElementById("txt_mfgr"+k).value="";
				document.getElementById("txt_batch"+k).value="";
				document.getElementById("txt_expiry"+k).value="";
				document.getElementById("txt_sr"+k).value="";
				document.getElementById("txt_iqty"+k).value="";
				document.getElementById("txt_stock"+k).value="";
				document.getElementById("txt_amnt"+k).value="";
				//document.getElementById("txt_hid_id"+k).value="";
				
				
			}
		}
		
function pdtautocomplete(val,str)
{
if(document.getElementById("sel_type").value==0)
{
	alert("Please Select Type");
	document.getElementById("sel_type").focus();
	return false;
}
else
{
var stype=document.getElementById("sel_type").value;
var counter=document.getElementById("counter").value;
  $(document).ready(function(){
  $("#txt_product"+val).autocomplete({
        source: 'searchpdt_man_expiry.php?stype='+stype+'&counter='+counter, // The source of the AJAX results
        minLength: 1, // The minimum amount of characters that must be typed before the autocomplete is triggered
        focus: function( event, ui ) { // What happens when an autocomplete result is focused on
            $("#txt_product"+val).val( ui.item.value );
            return false;
      },
      select: function ( event, ui ) { // What happens when an autocomplete result is selected
          $("#txt_product"+val).val( ui.item.value );
          $('#txt_product_code'+val).val( ui.item.id );
		    $('#txt_index'+val).val( ui.item.id1 );
      }
  });
});
}
}
function cmp_qty(id)
{

		var avail_qty=document.getElementById('txt_stock'+id).value;
		var enterd_qty=document.getElementById('txt_iqty'+id).value;
		if(parseInt(enterd_qty,10)>parseInt(avail_qty,10))
		//if(x<y)
		{
		alert("Quantity entered is greater than available stock");
		document.getElementById('txt_iqty'+id).value="";
		document.getElementById('txt_amnt'+id).value="";
		document.getElementById('txt_iqty'+id).focus();
		return false;
		}
		else if(parseInt(enterd_qty,10)==0)
		{
		//alert("Please Enter A Valid Quantity");
		document.getElementById('txt_iqty'+id).value="";
		document.getElementById('txt_amnt'+id).value="";
		document.getElementById('txt_iqty'+id).focus();
		return false;
		}
		else 
		return true;
}
function clearproduct1()
{
		var net_amnt=document.getElementById("txt_totl").value;
		var amount1=document.getElementById("txt_amnt1").value;
		document.getElementById("txt_product_code1").value="";
		document.getElementById("txt_index1").value="";
		document.getElementById("txt_product1").value="";
		document.getElementById("txt_type1").value="";
		document.getElementById("txt_mfgr1").value="";
		document.getElementById("txt_batch1").value="";
		document.getElementById("txt_expiry1").value="";
		document.getElementById("txt_sr1").value="";
		document.getElementById("txt_iqty1").value="";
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
	<input type="hidden" name="exp_trans_index" id="exp_trans_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
	<input type="hidden" name="counter" id="counter" value="<?php echo $counter_indx;?>">
    <input type="hidden" name="img_id" id="img_id" value="">
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>TRANSFER TO EXPIRY GODOWN </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Bad Stock Details</legend></td>
		 		 <td></td>
		  	</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">Transfer Id </td>
			<td width="1%">:</td>
			<td width="27%"><input type="text" name="trans_num" id="trans_num" value="<?php echo $purchase_num ?>" class="txtboxreadonly" maxlength="20" readonly="readonly"></td>
			<td width="10%"></td>
			<td width="25%"></td>
		</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Date <span class="mandatory">*</span></td>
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
			<td width="10%"></td>
			<td width="25%"></td>
			
		</tr>
		<tr>
			<td width="18%" align="left">&nbsp;</td>
			  <td align="left">Type <span class="mandatory">*</span></td>
			  <td>:</td>
			  <td><select name="sel_type" id="sel_type" class="combo_small" onChange="return clearprdct();">
                <option value="0">--Select Type--</option>
                <?php  
				
				
				LoadCombo($conn,"parameter.category","categoryshort","categoryname",""," where categoryshort!='W' and categoryshort!='V'"," order by categoryname asc"); ?>
             </select> </td>
		    <td width="10%"></td>
			<td width="25%">
			</td>
		</tr>
		
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="104%" height="139">
			<tr>
				
		  		<td colspan="4" ><legend>Product Details</legend></td>
		  <tr><td colspan="16" align="center">
				<div id="order_qty_box" style="display:block; 
					padding: 8px 20px 5px 
					border: 2px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;
					height:30px;  
					width: 80%;'" ></div></td></tr>
		 		 <td colspan="1"></td>
		  	<tr bgcolor="#CC9999">
			<th width="25%" align="center" class="tdtr1s">Product Name</th>
			<th width="10%" align="center" class="tdtr1s">Type</th>
			<th width="10%" align="center" class="tdtr1s">Company Id</th>
			<th width="10%" align="center" class="tdtr1s">Batch Id</th>
			<th width="10%" align="center" class="tdtr1s">Expiry</th>
			<th width="10%" align="center" class="tdtr1s">Stock</th>
			<th width="10%" align="center" class="tdtr1s">Rate</th>
			<th width="10%" align="center" class="tdtr1s">Quantity</th>
			<th width="10%" align="center" class="tdtr1s">Amount</th>
			<th width="3%" bgcolor="#FFFFFF"></th>
		</tr>
		<tr>
		<?php
		//echo $sup_index;
		?>
			<input type="hidden" name="txt_hid_id1" id="txt_hid_id1" value="">
			<td align="center" nowrap="nowrap"><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge1" onKeyPress="return pdtautocomplete(1,this.value);" onBlur="split_product(this.value,1);" onChange="load_pdt_details('Pdt_details',1,this.value);">
			<input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge1" readonly="readonly">
			<input type="hidden" name="txt_index1" id="txt_index1" value="" class="txtboxlarge1" readonly="readonly">
			<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(1);" title="Search" style=" cursor:pointer; "></td>
			<td align="center"><input type="text" name="txt_type1" id="txt_type1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_mfgr1" id="txt_mfgr1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg"  maxlength="10" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_expiry1" id="txt_expiry1" value="" class="txtboxavrg" onBlur="checkDate(this);" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_stock1" id="txt_stock1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_sr1" id="txt_sr1" value="" class="txtboxavrg" onKeyPress="return numeric(event);" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_iqty1" id="txt_iqty1" value="" class="txtboxavrg" onKeyPress="return numeric(event);" maxlength="10" onKeyUp="cmp_qty(1);" onBlur="return calculate_amount(this.value,1);"></td>
			<td align="center"><input type="text" name="txt_amnt1" id="txt_amnt1" value="" class="txtboxavrg" onKeyPress="return numeric(event);" maxlength="10" readonly="readonly"></td>
			<td align="center"><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="addmoreproduct();"/></td>
			<td width="78"><img src="../images/del.png" id="habitclear" name="habitclear"  onclick="clearproduct1();"/></td>
			
		</tr>
		<?php
		for($im=2;$im<=200;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="">
			<td align="center" nowrap="nowrap"><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge1" onKeyPress="return pdtautocomplete(<?php echo $im ?>,this.value);"onBlur="split_product(this.value,<?php echo $im ?>);"  onChange="load_pdt_details('Pdt_details',<?php echo $im ?>,this.value);">
			<input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge1" readonly="readonly">
			<input type="hidden" name="txt_index<?php echo $im ?>" id="txt_index<?php echo $im ?>" value="" class="txtboxlarge1" readonly="readonly">
			<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(<?php echo $im ?>);" title="Search" style=" cursor:pointer; "></td>
			<td align="center"><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_mfgr<?php echo $im ?>" id="txt_mfgr<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10"></td>
			<td align="center"><input type="text" name="txt_expiry<?php echo $im ?>" id="txt_expiry<?php echo $im ?>" value="" class="txtboxavrg" onBlur="checkDate(this);" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_stock<?php echo $im ?>" id="txt_stock<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_sr<?php echo $im ?>" id="txt_sr<?php echo $im ?>" value="" class="txtboxavrg" onKeyPress="return numeric(event);"></td>
			<td align="center"><input type="text" name="txt_iqty<?php echo $im ?>" id="txt_iqty<?php echo $im ?>" value="" class="txtboxavrg" onKeyUp="cmp_qty(<?php echo $im ?>);" onKeyPress="return numeric(event);" onBlur="return calculate_amount(this.value,<?php echo $im ?>);"></td>
			<td align="center"><input type="text" name="txt_amnt<?php echo $im ?>" id="txt_amnt<?php echo $im ?>" value="" class="txtboxavrg" onKeyPress="return numeric(event);" maxlength="10" readonly="readonly"></td>
			<td align="center"><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>
		</tr>
		<?php
		}
		?>
		</table>
		<table width="106%">
		<tr>
			<td width="17%" >&nbsp;</td>
			<td colspan="4" align="right">&nbsp;</td>
			<td width="1%">&nbsp;</td>
			<td width="32%">&nbsp;</td>
		</tr>
		<tr>
			<td width="17%" >&nbsp;</td>
			<td width="9%" >Remarks</td>
			<td width="2%" >:</td>
			<td width="19%" ><textarea name="remark" id="remark" rows="2" cols="16" class="txtareabx" maxlength="100"></textarea></td>
			<td width="20%" align="right">Total</td>
			<td width="1%">:</td>
			<td width="32%"><input type="text" name="txt_totl" id="txt_totl" value="" class="txtboxreadonly" maxlength="20" readonly="readonly"></td>
		</tr>
		</table>
        <p>&nbsp;</p>
		<p>&nbsp;</p>
		<label class="fontlabel">Enter Password</label>
		<input type="password" name="passwrd" id="passwrd" value="" class="txtboxlarge1" maxlength="20" >
		</fieldset></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td align="center"><input type="submit" name="butn_appruv" id="butn_appruv" class="button1m" value="Approve" onClick="return fullvalid(this.id);" disabled  style="display:none; "> 
			  <input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>> 
			  <input type="button" name="butn_print_off" id="butn_print_off" class="button1m" value="Print" onClick="return goaction_office();" style="display:none;">
			  <input type="button" name="butn_word_off" id="butn_word_off" class="button1m" value="Word" onClick="return goaction_word();" style="display:none;">
			   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="1%">&nbsp;</td>
			<td width="1%"></td>
			
		</tr>
	  </table>
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="transfr_toexp_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="15%" align="left">Transfer Id</th>
		<th width="10%" align="left">Date</th>
		<th width="5%" align="left">Type</th>
		<th width="10%" align="left">Total Amount</th>
		<!--<th width="20%" align="left">Remarks</th>-->
		<th width="10%" align="left">Accept Status</th>
		<th width="10%" align="left">Approve Status</th>
		<th width="10%" align="left">Saved User</th>
		<th width="10%" align="left">Approved User</th>
		<th width="15%" align="left">Created</th>
		<th width="8%" align="left">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="15%" align="left">Transfer Id</th>
		<th width="10%" align="left">Date</th>
		<th width="5%" align="left">Type</th>
		<th width="10%" align="left">Total Amount</th>
		<!--<th width="20%" align="left">Remarks</th>-->
		<th width="10%" align="left">Accept Status</th>
		<th width="10%" align="left">Approve Status</th>
		<th width="10%" align="left">Saved User</th>
		<th width="10%" align="left">Approved User</th>
		<th width="15%" align="left">Created</th>
		<th width="8%" align="left">Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#transfr_toexp_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 9 }],
					"sAjaxSource": "transfr_toexp_grid.php"
				});
				
		  		$('#transfr_toexp_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#transfr_toexp_grid tbody,tfoot').css(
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
	<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
</body>
</html>