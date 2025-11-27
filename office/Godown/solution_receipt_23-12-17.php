<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	include("../Counter/edit_color_change.js");

	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	//echo $CurUsId;
	///////////////////////////////////////////////////////for privilage/////////////////////////
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_solution'];
	$_SESSION['pster_solution']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	$srecipt_id=getnextsrecipt($conn);
	///////////////Get Next Product Code/////////////////////////////////////////////////////////////////////////////////////////
	function getnextsrecipt($conn)
	{
		$cryr=date('y');
		$rslt=pg_query($conn,"select max(sreceipt_index) as recpt_indx from godown.solution_receipt_m");
		$myRow=pg_fetch_object($rslt);
		$srcpt_indx=$myRow->recpt_indx;
		if($srcpt_indx)
		{
			$rcpt_id=getAfield($conn,"sreceipt_id","godown.solution_receipt_m","where sreceipt_index=$srcpt_indx");
			$id=explode("/", $rcpt_id);
			
			$nxtid=$id[1]+1;
			$nxt_rcpt_id='REC/'.$nxtid;
		}
		else
		{
			$nxtid=1;
			$nxt_rcpt_id='REC/'.$nxtid;
		}
		
		return($nxt_rcpt_id);
	}
	
	
	
	
	if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
	{
		$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
		$recipt_num=isset($_POST['recipt_id']) && trim($_POST['recipt_id'] )? $_POST['recipt_id'] :'';
		$date=isset($_POST['dated']) && trim($_POST['dated'] )? $_POST['dated'] :'';
		$db_date=getdbdate($date);
		$val=1;
		$app_status=1;
		
		if($_POST['butn_save']=="Save")
		{
			$begtrans="BEGIN ";
			$error=0;
			$exctrans=pg_query($conn,$begtrans);
			$recipt_num=getnextsrecipt($conn);
			if(!$num_product)
			{
				
				$sel_producto=isset($_POST['txt_product'.$val]) && trim($_POST['txt_product'.$val] )? $_POST['txt_product'.$val] :'0';
				if($sel_producto)
				$product_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
				$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$product_index");
				$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
				$sel_batch=isset($_POST['txt_batch'.$val]) && trim($_POST['txt_batch'.$val] )? $_POST['txt_batch'.$val] :'';
				/*$sel_exp_dat=isset($_POST['txt_expiry'.$val]) && trim($_POST['txt_expiry'.$val] )? $_POST['txt_expiry'.$val] :'';*/
				$sel_exp_dat=isset($_POST["txt_expiry".$val]) && $_POST["txt_expiry".$val] ? getdbexpiry(test_input($_POST["txt_expiry".$val])) :'NULL';
				if($sel_exp_dat!="NULL")
				//$sel_exp_dat=" ' ".$sel_exp_dat." ' ";
				$sel_inv_dat=$sel_exp_dat;
				//$sel_inv_dat=getdbdate($sel_exp_dat);
				$sr=isset($_POST['txt_sr'.$val]) && trim($_POST['txt_sr'.$val] )? $_POST['txt_sr'.$val] :'';
				$qty_received=isset($_POST['txt_rqty'.$val]) && trim($_POST['txt_rqty'.$val] )? $_POST['txt_rqty'.$val] :'';
				
				if($sel_producto && $sel_batch && $qty_received)
				{
					$mesgmain=InsertQry($conn,"godown.solution_receipt_m","sreceipt_id,sreceipt_date,userid,app_status","'$recipt_num','$db_date',$CurUsId,$app_status");
					//$mesgmain1=InsertQry($conn,"godown.stock_godown_m","product_index, product_id, batch_id, expiry_date, tot_quantity, quantity, sel_price, cr, mrp,packet, sr_temp, cr_temp, userid","'$product_index','$prodct_id','$sel_batch','$sel_inv_dat','$qty_received','$qty_received','$sr','$sr','$sr','1','$sr','$sr','$CurUsId' ");
					if($mesgmain==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					$sorder_index=getAfield($conn,"sreceipt_index","godown.solution_receipt_m","where sreceipt_id='$recipt_num'");
					if($sorder_index)
					$mesgsub=InsertQry($conn,"godown.solution_receipt_d","sreceipt_index,sreceipt_id,product_index,product_id,batch_id,expiry_date,sr,qty_received","'$sorder_index','$recipt_num','$product_index','$prodct_id','$sel_batch','$sel_inv_dat','$sr','$qty_received'");
					if($mesgsub==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				
			}
			else
			{
				$sel_producto=isset($_POST['txt_product'.$val]) && trim($_POST['txt_product'.$val] )? $_POST['txt_product'.$val] :'0';
				if($sel_producto)
				$product_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
				$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$product_index");
				$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
				$sel_batch=isset($_POST['txt_batch'.$val]) && trim($_POST['txt_batch'.$val] )? $_POST['txt_batch'.$val] :'';
				//$sel_exp_dat=isset($_POST['txt_expiry'.$val]) && trim($_POST['txt_expiry'.$val] )? $_POST['txt_expiry'.$val] :'';
				$sel_exp_dat=isset($_POST["txt_expiry".$val]) && $_POST["txt_expiry".$val] ? getdbexpiry(test_input($_POST["txt_expiry".$val])) : 'NULL';
				if($sel_exp_dat!="NULL")
				//$sel_exp_dat=" ' ".$sel_exp_dat." ' ";
				$sel_inv_dat=$sel_exp_dat;
				//$sel_inv_dat=getdbdate($sel_exp_dat);
				$sr=isset($_POST['txt_sr'.$val]) && trim($_POST['txt_sr'.$val] )? $_POST['txt_sr'.$val] :'';
				$qty_received=isset($_POST['txt_rqty'.$val]) && trim($_POST['txt_rqty'.$val] )? $_POST['txt_rqty'.$val] :'';
				
				if($sel_producto && $sel_batch && $qty_received)
				{
					$mesgmain=InsertQry($conn,"godown.solution_receipt_m","sreceipt_id,sreceipt_date,userid,app_status","'$recipt_num','$db_date',$CurUsId,$app_status");
					if($mesgmain==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					$sorder_index=getAfield($conn,"sreceipt_index","godown.solution_receipt_m","where sreceipt_id='$recipt_num'");
					if($sorder_index)
					{
					$mesgsub=InsertQry($conn,"godown.solution_receipt_d","sreceipt_index,sreceipt_id,product_index,product_id,batch_id,expiry_date,sr,qty_received","'$sorder_index','$recipt_num','$product_index','$prodct_id','$sel_batch','$sel_inv_dat','$sr','$qty_received'");
											/////////////echo $medinsertgodown_m=InsertQry($conn,"godown.stock_godown_m","product_index, product_id, batch_id, expiry_date, tot_quantity, quantity, sel_price, cr, mrp,packet, sr_temp, cr_temp, userid","'$product_index','$prodct_id','$sel_batch','$sel_inv_dat','$qty_received','$qty_received','$sr','$sr','$sr','1','$sr','$sr','$CurUsId' ");

					}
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
					$sel_producto=isset($_POST['txt_product'.$val]) && trim($_POST['txt_product'.$val] )? $_POST['txt_product'.$val] :'0';
					if($sel_producto)
					$product_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
					$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$product_index");
					$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
					$sel_batch=isset($_POST['txt_batch'.$val]) && trim($_POST['txt_batch'.$val] )? $_POST['txt_batch'.$val] :'';
					//$sel_exp_dat=isset($_POST['txt_expiry'.$val]) && trim($_POST['txt_expiry'.$val] )? $_POST['txt_expiry'.$val] :'';
					$sel_exp_dat=isset($_POST["txt_expiry".$val]) && $_POST["txt_expiry".$val] ? getdbexpiry(test_input($_POST["txt_expiry".$val])) : 'NULL';
					if($sel_exp_dat!="NULL")
					//$sel_exp_dat=" ' ".$sel_exp_dat." ' ";
					$sel_inv_dat=$sel_exp_dat;
					//$sel_inv_dat=getdbdate($sel_exp_dat);
					$sr=isset($_POST['txt_sr'.$val]) && trim($_POST['txt_sr'.$val] )? $_POST['txt_sr'.$val] :'';
					$qty_received=isset($_POST['txt_rqty'.$val]) && trim($_POST['txt_rqty'.$val] )? $_POST['txt_rqty'.$val] :'';
				
					if($sel_producto && $sel_batch && $qty_received)
					{
						$sorder_index=getAfield($conn,"sreceipt_index","godown.solution_receipt_m","where sreceipt_id='$recipt_num'");
						if($sorder_index)
						{
						$mesgsub=InsertQry($conn,"godown.solution_receipt_d","sreceipt_index,sreceipt_id,product_index,product_id,batch_id,expiry_date,sr,qty_received","'$sorder_index','$recipt_num','$product_index','$prodct_id','$sel_batch','$sel_inv_dat','$sr','$qty_received'");
						////////////////echo $medinsertgodown_m=InsertQry($conn,"godown.stock_godown_m","product_index, product_id, batch_id, expiry_date, tot_quantity, quantity, sel_price, cr, mrp,packet, sr_temp, cr_temp, userid","'$product_index','$prodct_id','$sel_batch','$sel_inv_dat','$qty_received','$qty_received','$sr','$sr','$sr','1','$sr','$sr','$CurUsId' ");

						}
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}					
				}
		
			}
			$activityflag=2;
			$activity_table_name='godown.solution_receipt_m';
			$activity_table_index1=getmaximumvalue('sreceipt_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($error==0 && $activityqry==1)
			{
				pg_query($conn,"COMMIT");
							
				/*print("<script>alert('Solution Receipt Saved Successfully');</script>");
				print("<script> window.parent.location.href='solution_receipt.php?pastr='$encripted_menuidies;</script>");*/
				print("<script>alert('Solution Receipt Saved Successfully'); window.parent.location.href='solution_receipt.php';</script>");
			}
			else
			{
				/*print("<script>alert('Solution Receipt Failed');</script>");
				print("<script> window.parent.location.href='solution_receipt.php?pastr='$encripted_menuidies;</script>");*/
				print("<script>alert('Solution Receipt Failed'); window.parent.location.href='solution_receipt.php';</script>");
			}
		}
		else
		if($_POST['butn_save']=="Update" || isset($_POST['butn_appruv']))
		{
			
			//delete//
			$begtrans="BEGIN ";
			$error=0;
			$exctrans=pg_query($conn,$begtrans);
			if($_POST['butn_save']=="Update")
			$app_status=2;
			else
			$app_status=3;
			$dlt_dtial=isset($_POST['delt_hid']) && trim($_POST['delt_hid'] )? $_POST['delt_hid'] :'';
			$sel_order=isset($_POST['order_index']) && trim($_POST['order_index'] )? $_POST['order_index'] :'';
			$mes_updat=UpdateQry($conn,"godown.solution_receipt_m","app_status='$app_status'","where sreceipt_index='$sel_order'");
			if($mes_updat==false)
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
						$sel_order_dep=isset($_POST['txt_hid_id'.$sub_fiel]) && trim($_POST['txt_hid_id'.$sub_fiel] )? $_POST['txt_hid_id'.$sub_fiel] :'';
						//echo $sel_order_dep;
						if($sel_order_dep && $sel_order)
						$msg_dlt=pg_query($conn,"delete from godown.solution_receipt_d where sreceipt_index=$sel_order and sreceipt_dep_index=$sel_order_dep");
						if($msg_dlt==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					
				}
					
				//update and insert
				$sel_order_dep=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
				$sel_producto=isset($_POST['txt_product'.$val]) && trim($_POST['txt_product'.$val] )? $_POST['txt_product'.$val] :'0';
				if($sel_producto)
				$product_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
				$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$product_index");
				$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
				$sel_batch=isset($_POST['txt_batch'.$val]) && trim($_POST['txt_batch'.$val] )? $_POST['txt_batch'.$val] :'';
				//$sel_exp_dat=isset($_POST['txt_expiry'.$val]) && trim($_POST['txt_expiry'.$val] )? $_POST['txt_expiry'.$val] :'';
				
				$sel_exp_dat=isset($_POST["txt_expiry".$val]) && $_POST["txt_expiry".$val] ? getdbexpiry(test_input($_POST["txt_expiry".$val])) : 'NULL';
				if($sel_exp_dat!="NULL")
				//$sel_exp_dat=" ' ".$sel_exp_dat." ' ";
				$sel_inv_dat=$sel_exp_dat;
				//$sel_inv_dat=getdbdate($sel_exp_dat);
				$sr=isset($_POST['txt_sr'.$val]) && trim($_POST['txt_sr'.$val] )? $_POST['txt_sr'.$val] :'';
				$qty_received=isset($_POST['txt_rqty'.$val]) && trim($_POST['txt_rqty'.$val] )? $_POST['txt_rqty'.$val] :'';
				
				if($sel_order_dep && $sel_producto && $sel_batch && $qty_received)
				{
					//echo $sel_order_dep;
					$mes_updat=UpdateQry($conn,"godown.solution_receipt_d","product_index='$product_index',product_id='$prodct_id',batch_id='$sel_batch',expiry_date='$sel_inv_dat',sr='$sr',qty_received='$qty_received'","where sreceipt_dep_index='$sel_order_dep'");
					//$medinsertgodown_m=InsertQry($conn,"godown.stock_godown_m","product_index, product_id, batch_id, expiry_date, tot_quantity, quantity, sel_price, cr, mrp,packet, sr_temp, cr_temp, userid","'$product_index','$prodct_id','$sel_batch','$sel_inv_dat','$qty_received','$qty_received','$sr','$sr','$sr','1','$sr','$sr','$CurUsId' ");
					if($mes_updat==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
				for($k=1;$k<=$rowcnt;$k++)
				{
					$val=$numrow[$k];
					$sel_order_dep=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
					$sel_producto=isset($_POST['txt_product'.$val]) && trim($_POST['txt_product'.$val] )? $_POST['txt_product'.$val] :'0';
					if($sel_producto)
					$product_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
					$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$product_index");
					$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
					$sel_batch=isset($_POST['txt_batch'.$val]) && trim($_POST['txt_batch'.$val] )? $_POST['txt_batch'.$val] :'';
					//$sel_exp_dat=isset($_POST['txt_expiry'.$val]) && trim($_POST['txt_expiry'.$val] )? $_POST['txt_expiry'.$val] :'';
					
					$sel_exp_dat=isset($_POST["txt_expiry".$val]) && $_POST["txt_expiry".$val] ? getdbexpiry(test_input($_POST["txt_expiry".$val])) : 'NULL';
					if($sel_exp_dat!="NULL")
					//$sel_exp_dat=" ' ".$sel_exp_dat." ' ";
					$sel_inv_dat=$sel_exp_dat;
					//$sel_inv_dat=getdbdate($sel_exp_dat);
					$sr=isset($_POST['txt_sr'.$val]) && trim($_POST['txt_sr'.$val] )? $_POST['txt_sr'.$val] :'';
					$qty_received=isset($_POST['txt_rqty'.$val]) && trim($_POST['txt_rqty'.$val] )? $_POST['txt_rqty'.$val] :'';
					
					
					
					if($sel_order_dep && $sel_producto && $sel_batch && $qty_received)
					{   //echo "k=====".$k;
						  //$sel_order_dep;
						  $mes_updat=UpdateQry($conn,"godown.solution_receipt_d","product_index='$product_index',product_id='$prodct_id',batch_id='$sel_batch',expiry_date='$sel_inv_dat',sr='$sr',qty_received='$qty_received'","where sreceipt_dep_index='$sel_order_dep'");
						  //$medinsertgodown_m=InsertQry($conn,"godown.stock_godown_m","product_index, product_id, batch_id, expiry_date, tot_quantity, quantity, sel_price, cr, mrp,packet, sr_temp, cr_temp, userid","'$product_index','$prodct_id','$sel_batch','$sel_inv_dat','$qty_received','$qty_received','$sr','$sr','$sr','1','$sr','$sr','$CurUsId' ");
						if($mes_updat==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					else
					if($sel_producto && $sel_batch && $qty_received)
					{
						
						$sorder_index=getAfield($conn,"sreceipt_index","godown.solution_receipt_m","where sreceipt_id='$recipt_num'");
						if($sorder_index)
						{
						$mesgsub=InsertQry($conn,"godown.solution_receipt_d","sreceipt_index,sreceipt_id,product_index,product_id,batch_id,expiry_date,sr,qty_received","'$sorder_index','$recipt_num','$product_index','$prodct_id','$sel_batch','$sel_inv_dat','$sr','$qty_received'");
						//$medinsertgodown_m=InsertQry($conn,"godown.stock_godown_m","product_index, product_id, batch_id, expiry_date, tot_quantity, quantity, sel_price, cr, mrp,packet, sr_temp, cr_temp, userid","'$product_index','$prodct_id','$sel_batch','$sel_inv_dat','$qty_received','$qty_received','$sr','$sr','$sr','1','$sr','$sr','$CurUsId' ");
						}
						if($mesgsub==false || $medinsertgodown_m==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
				}
			$activityflag=3;
			$activity_table_name='godown.solution_receipt_m';
			$activity_table_index1=getmaximumvalue('sreceipt_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($error==0 && $_POST['butn_save']=="Update" && $activityqry==1)
			{
				pg_query($conn,"COMMIT");
				/*print("<script>alert('Product Details Updated Successfully');</script>");
				print("<script> window.parent.location.href='solution_receipt.php?pastr='$encripted_menuidies;</script>");*/
				print("<script>alert('Product Details Updated Successfully'); window.parent.location.href='solution_receipt.php';</script>");
			}
			
		
	if(isset($_POST['butn_appruv']))
	{
		$sel_order=isset($_POST['order_index']) && trim($_POST['order_index'] )? $_POST['order_index'] :'';
		$app_status=3;
		$approve_date=date("Y-m-d H:i:s");
		$updt_app_stat=UpdateQry($conn,"godown.solution_receipt_m","app_status='$app_status',approve_user='$CurUsId',approve_date='$approve_date'","where sreceipt_index='$sel_order'");
		$activityflag=5;
			$activity_table_name='godown.solution_receipt_m';
			$activity_table_index1=getmaximumvalue('sreceipt_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		
		
				
				
		
		if($updt_app_stat==true && $activityqry==1)
		{
			pg_query($conn,"COMMIT");
			/*print("<script>alert('Order Approved Successfully');</script>");
			print("<script> window.parent.location.href='solution_receipt.php?pastr='$encripted_menuidies;</script>");*/
			print("<script>alert('Order Approved Successfully'); window.parent.location.href='solution_receipt.php';</script>");
		
		}
		else
		{
			/*print("<script>alert('Order Approve Failed');</script>");
			print("<script> window.parent.location.href='solution_receipt.php?pastr='$encripted_menuidies;</script>");*/
			print("<script>alert('Order Approve Failed'); window.parent.location.href='solution_receipt.php';</script>");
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

		$( "#supplier" ).autocomplete({
		source: 'searchsupl_man.php',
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
			window.parent.location.href='solution_receipt.php';
		}
		function fullvalid(btnid)
		{
			
			var btnvlue=document.getElementById(btnid).value;
			if(!document.getElementById("dated").value)
			{
				alert("Please Select A Date");
				document.getElementById("dated").focus();
				return false;
			}
			
			else if(!document.getElementById("txt_product1").value)
			{
				alert("Please Select Product");
				document.getElementById("txt_product1").focus();
				return false;
				
			}
			else
			if(!document.getElementById("txt_batch1").value)
			{
				alert("Please Enter Batch No.");
				document.getElementById("txt_batch1").focus();
				return false;
			}
			else
			if(!document.getElementById("txt_expiry1").value)
			{
				alert("Please Enter Expiry Date");
				document.getElementById("txt_expiry1").focus();
				return false;
			}
			else
			if(!document.getElementById("txt_sr1").value)
			{
				alert("Please Enter SR");
				document.getElementById("txt_sr1").focus();
				return false;
			}
			else
			if(!document.getElementById("txt_rqty1").value)
			{
				alert("Please Enter Required Quantity");
				document.getElementById("txt_rqty1").focus();
				return false;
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
					
			//var btnvlue=document.getElementById(btnid).value;
			//alert(btnvlue);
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
			//alert(times);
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
			if(!document.getElementById("txt_batch"+product_prev).value)
			{
				alert("Please Enter Batch No.");
				document.getElementById("txt_batch"+product_prev).focus();
				return false;
			}
			else
			if(!document.getElementById("txt_expiry"+product_prev).value)
			{
				alert("Please Enter Expiry Date");
				document.getElementById("txt_expiry"+product_prev).focus();
				return false;
			}
			else
			if(!document.getElementById("txt_sr"+product_prev).value)
			{
				alert("Please Enter SR");
				document.getElementById("txt_sr"+product_prev).focus();
				return false;
			}
			else
			if(!document.getElementById("txt_rqty"+product_prev).value)
			{
				alert("Please Enter Required Quantity");
				document.getElementById("txt_rqty"+product_prev).focus();
				return false;
			}
			else
			{
			
				document.getElementById('added'+timesdis).style.display="";
				
				vlaid=times+'~'+timesdis;
				
				document.getElementById("product_num").value=vlaid;
			}
		}
		function clear_row(im)
		{
		document.getElementById("txt_product"+im).value="";
		document.getElementById("txt_type"+im).value="";
		document.getElementById("txt_mfgr"+im).value="";
		document.getElementById("txt_batch"+im).value="";
		document.getElementById("txt_expiry"+im).value="";
		document.getElementById("txt_sr"+im).value="";
		document.getElementById("txt_rqty"+im).value="";
		document.getElementById("txt_hid_id"+im).value="";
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
		
		function goaction_office()
		{
			var order_indx=document.getElementById("order_index").value;
			
			window.open ('report_recipt.php?recipt_index='+order_indx);
			
		}
		
		function goaction_word()
		{
			var order_indx=document.getElementById("order_index").value;
			//alert(order_indx);
			window.open ('report_recipt_word.php?recipt_index='+order_indx);
			
		}
		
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
			
			window.open("search_product_wind.php?row_id="+ row_id+"&dispvl="+dispvl ,"_blank",'scrollbars=yes,resizable=yes,width=800,height=400');
			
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
	<input type="hidden" name="order_index" id="order_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
     <input type="hidden" name="img_id" id="img_id" value="">
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>SOLUTION RECEIPT </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend><b>SOLUTION</b> <b>RECEIPT</b></legend></td>
		 		 <td></td>
		  	</tr>
			<tr>
			  <td width="21%" align="left">&nbsp;</td>
			  <td width="32%" align="left"><label class="fontlabel">Receipt Id </label></td>
			  <td width="1%">:</td>
			  <td width="34%"><input type="text" name="recipt_id" id="recipt_id" value="<?php echo $srecipt_id ?>" class="txtboxreadonly" maxlength="20" readonly="readonly"></td>
			  <td width="4%">&nbsp;</td>
			<td width="8%">&nbsp;</td>
		</tr>
		 <!--<td width="21%" align="left">&nbsp;</td>
			  <td width="32%" align="left"><label class="fontlabel">Transfer To </label></td>
			  <td width="1%">:</td>
			  <td width="34%"><select name="sel_from" id="sel_from" class="combo_small">
              <option value="0" selected>--Select--</option>
              <?php
			  	$qry_sel=pg_query($conn,"select * from parameter.counter_m where status='C' order by counter_id");
				while($rows_sel=pg_fetch_object($qry_sel))
				{
					$counter_index=$rows_sel->counter_index;
					$counter_id=$rows_sel->counter_id;
				 echo "<option value=$counter_index >$counter_id</option>";
			  	}
			  ?>
            </select></td>
			  <td width="4%">&nbsp;</td>
			<td width="8%">&nbsp;</td>
		<tr>-->
		 
		</tr>
		
		<tr>
		  <td align="left">&nbsp;</td>
		  <td align="left"><label class="fontlabel">Date<span class="mandatory">*</span></label></td>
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
		  <td width="4%">&nbsp;</td>
			  <td width="8%">&nbsp;</td>
			
		</tr>
		
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="104%" height="139">
			<tr>
				
		  		<td colspan="5" ><legend>Product Details</legend></td>
		 		 <td colspan="3"></td>
		  	</tr>
		<tr bgcolor="#CC9999">
			<th width="22%" align="center" class="tdtr1s">Product Name</th>
			<th width="10%" align="center" class="tdtr1s">Type</th>
			<th width="10%" align="center" class="tdtr1s">Mfgr</th>
			<th width="10%" align="center" class="tdtr1s">Batch No</th>
			<th width="10%" align="center" class="tdtr1s">Expiry</th>
			<th width="10%" align="center" class="tdtr1s">Selling Rate</th>
			<th width="10%" align="center" class="tdtr1s">Rec Qty</th>
			<th width="3%" bgcolor="#FFFFFF"></th>
		</tr>
		<tr>
		<?php
		//echo $sup_index;
		?>
			<input type="hidden" name="txt_hid_id1" id="txt_hid_id1" value="">
			<td align="center" nowrap="nowrap"><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge1" readonly="readonly">
			<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(1);" title="Search" style=" cursor:pointer; "></td>
			<td align="center"><input type="text" name="txt_type1" id="txt_type1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_mfgr1" id="txt_mfgr1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg"  maxlength="10"></td>
			<td align="center"><input type="text" name="txt_expiry1" id="txt_expiry1" value="" class="txtboxavrg" onBlur="checkExp(this,this.value);" placeholder = "mm-yyyy"></td>
			<td align="center"><input type="text" name="txt_sr1" id="txt_sr1" value="" class="txtboxavrg"></td>
			<td align="center"><input type="text" name="txt_rqty1" id="txt_rqty1" value="" class="txtboxavrg" onKeyPress="return numeric(event);" ></td>
			<td align="center"><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="addmoreproduct();"/></td>
		</tr>
		<?php
		for($im=2;$im<=50;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="">
			<td align="center" nowrap="nowrap"><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge1" readonly="readonly">
			<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(<?php echo $im ?>);" title="Search" style=" cursor:pointer; "></td>
			<td align="center"><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_mfgr<?php echo $im ?>" id="txt_mfgr<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10"></td>
			<td align="center"><input type="text" name="txt_expiry<?php echo $im ?>" id="txt_expiry<?php echo $im ?>" value="" class="txtboxavrg" onBlur="checkExp(this,this.value);" placeholder = "mm-yyyy"></td>
			<td align="center"><input type="text" name="txt_sr<?php echo $im ?>" id="txt_sr<?php echo $im ?>" value="" class="txtboxavrg"></td>
			<td align="center"><input type="text" name="txt_rqty<?php echo $im ?>" id="txt_rqty<?php echo $im ?>" value="" class="txtboxavrg" onKeyPress="return numeric(event);"></td>
			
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
			  <input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>> 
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
		<table id="recipt_order_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="21%" >Receipt Id</th>
		<th width="20%" >Date</th>
		<th width="20%" >Approve Status</th>
		<th width="15%">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="21%" >Receipt Id</th>
		<th width="20%" >Date</th>
		<th width="20%" >Approve Status</th>
		<th width="15%">Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#recipt_order_grid').DataTable({
					 "order": [ 3, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 2 }],
					"sAjaxSource": "recipt_order_grid.php"
				});
				
		  		$('#recipt_order_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#recipt_order_grid tbody,tfoot').css(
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