<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/automcpmsajax.js");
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
	if(!$counter_index) $counter_index =8;
	///////////////////////////////////////////////////////for privilage/////////////////////////
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_autopo'];
	$_SESSION['pster_autopo']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=0;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo $approvfunc;
	$intend_code=getnextintend($conn);
	//$sup_id=isset($_POST['supplier']) && trim($_POST['supplier'] )? $_POST['supplier'] :'0';
	 $sup_index=$_SESSION['supid'];//$_REQUEST['supindex'];
	$sup_id=trim(getAfield($conn,"sup_id","parameter.supplier_m","where sup_index=$sup_index"));
	//$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
	$sup_Name_str=trim(getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$sup_index"));
	
	$sup_Name=trim("$sup_id***$sup_Name_str");
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	//echo $sup_index;
	//echo $today = date("Y-m-d H:i:s");
	if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
	{
		$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
		$intend_num=isset($_POST['intend_num']) && trim($_POST['intend_num'] )? $_POST['intend_num'] :'';
		$date=isset($_POST['dated']) && trim($_POST['dated'] )? $_POST['dated'] :'';
		$db_date=getdbdate($date);
		$status=isset($_POST['status']) && trim($_POST['status'] )? $_POST['status'] :'';
		$val=1;
		
		//LOCK TABLE films IN SHARE MODE; for lock
		if($_POST['butn_save']=="Save")
		{
			$begtrans="BEGIN ";
			$error=0;
			$exctrans=pg_query($conn,$begtrans);
			$intend_num=getnextintend($conn);
			if(!$num_product)
			{
				
				$sel_producto1=isset($_POST['product_sel'.$val]) && trim($_POST['product_sel'.$val] )? $_POST['product_sel'.$val] :'0';
				//if($sel_producto1)  $selarray=explode('-',$sel_producto1);
				//$sel_producto=$selarray[1];
				$sel_producto=isset($_POST['txt_prod_code'.$val]) && trim($_POST['txt_prod_code'.$val] )? $_POST['txt_prod_code'.$val] :'0';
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
				$listorder=$val;
				$comp_index="";
				$comp_id="";
				$app_status=1;
				if($selinv_dat)
				$sel_inv_dat=getdbdate($selinv_dat);
				else
				$sel_inv_dat='NULL';
				if($sel_producto && $sel_qty && $intend_num && $date)
				{
					$mesgmain=InsertQry($conn,"godown.godown_order_m","order_id,intend_date,status,userid,supplier_index,app_status,autopo_status","'$intend_num','$db_date','$status',$CurUsId,$sup_index,$app_status,1");
					if($mesgmain==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					$order_index=getAfield($conn,"order_index","godown.godown_order_m","where order_id='$intend_num'");
					//print("orderindex.........".$order_index);
					if(!$order_index)  $order_index=0;
					if($selinv_dat)
					$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,invoice_date,lp_qty,avgcr,listorder,counter_stock,autopo_status","$order_index,'$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_inv_dat','$sel_lp_qty','$sel_cost','$listorder','$sel_cstk',1");
					else
					$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,lp_qty,avgcr,listorder,counter_stock,autopo_status","$order_index,'$intend_num',$sel_producto,'$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_lp_qty','$sel_cost','$listorder','$sel_cstk',1");
					if($mesgsub==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				
			}
			else
			{
				$sel_producto1=isset($_POST['product_sel'.$val]) && trim($_POST['product_sel'.$val] )? $_POST['product_sel'.$val] :'0';
				//if($sel_producto1)  $selarray=explode('-',$sel_producto1);
				//$sel_producto=$selarray[1];
				$sel_producto=isset($_POST['txt_prod_code'.$val]) && trim($_POST['txt_prod_code'.$val] )? $_POST['txt_prod_code'.$val] :'0';
				$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$sel_producto");
				$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
				$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
				$sel_bxes=isset($_POST['txt_bx'.$val]) && trim($_POST['txt_bx'.$val] )? $_POST['txt_bx'.$val] :'';
				$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
				$sel_stock=isset($_POST['txt_stck'.$val]) && trim($_POST['txt_stck'.$val] )? $_POST['txt_stck'.$val] :0;
				$sel_mnt_req=isset($_POST['txt_mnt'.$val]) && trim($_POST['txt_mnt'.$val] )? $_POST['txt_mnt'.$val] :0;
				$sel_avg_sal=isset($_POST['txt_avg_sal'.$val]) && trim($_POST['txt_avg_sal'.$val] )? $_POST['txt_avg_sal'.$val] :0;
				$sel_inv_no=isset($_POST['txt_inv_no'.$val]) && trim($_POST['txt_inv_no'.$val] )? $_POST['txt_inv_no'.$val] :'0';
				$selinv_dat=isset($_POST['txt_dat'.$val]) && trim($_POST['txt_dat'.$val] )? $_POST['txt_dat'.$val] :'';
				$sel_lp_qty=isset($_POST['txt_lp_qty'.$val]) && trim($_POST['txt_lp_qty'.$val] )? $_POST['txt_lp_qty'.$val] :0;
				$sel_cstk=isset($_POST['txt_cstk'.$val]) && trim($_POST['txt_cstk'.$val] )? $_POST['txt_cstk'.$val] :0;
				$sel_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :0;
				$listorder=$val;
				$comp_index="";
				$comp_id="";
				$app_status=1;
				if($selinv_dat)
				$sel_inv_dat=getdbdate($selinv_dat);
				else
				$sel_inv_dat='NULL';
				if($sel_producto && $sel_qty && $intend_num && $date)
				{
					$mesgmain=InsertQry($conn,"godown.godown_order_m","order_id,intend_date,status,userid,supplier_index,app_status,autopo_status","'$intend_num','$db_date','$status',$CurUsId,$sup_index,$app_status,1");
					if($mesgmain==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					$order_index=getAfield($conn,"order_index","godown.godown_order_m","where order_id='$intend_num'");
					//echo $order_index;
					//echo " hello "." value= ".$_POST['product_sel'.$val];
					if($selinv_dat)
					{
					//echo " hello "." value= ".$_POST['product_sel'.$val];
					$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,invoice_date,lp_qty,avgcr,listorder,counter_stock,autopo_status","'$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_inv_dat','$sel_lp_qty','$sel_cost','$listorder','$sel_cstk',1");
					echo "<br>11==".$qry="INSERT INTO godown.godown_order_d(order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,invoice_date,lp_qty,avgcr,listorder,counter_stock,autopo_status) values('$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_inv_dat','$sel_lp_qty','$sel_cost','$listorder','$sel_cstk',1)";
					}
					else
					{
					//echo " hello "." value= ".$_POST['product_sel'.$val];
					$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,lp_qty,avgcr,listorder,counter_stock,autopo_status","'$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_lp_qty','$sel_cost','$listorder','$sel_cstk',1");
					echo "<br>22==".$qry="INSERT INTO godown.godown_order_d(order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,lp_qty,avgcr,listorder,counter_stock,autopo_status) values('$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_lp_qty','$sel_cost','$listorder','$sel_cstk',1)";
					}
					if($mesgsub==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				//echo " numproduct=".$num_product;
				$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
			//echo " numrow=".$numrow." rowcount=".$rowcnt;
			
				for($k=2;$k<$rowcnt;$k++)
				{
				//echo " k= ".$rowcnt." value= ".'product_sel'.$k;
					$val=$numrow[$k];
					//echo " vAL= ".$val;
					//echo " name= ".$_POST['product_sel'.$val];
					$sel_producto2=isset($_POST['product_sel'.$val]) && trim($_POST['product_sel'.$val] )? $_POST['product_sel'.$val] :'0';
					//if($sel_producto2)  $selarray2=explode('-',$sel_producto2);
					//$sel_producto=$selarray2[1]; //echo "...............".$sel_producto;
					$sel_producto=isset($_POST['txt_prod_code'.$val]) && trim($_POST['txt_prod_code'.$val] )? $_POST['txt_prod_code'.$val] :'0';
					$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$sel_producto");
					$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
					$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
					$sel_bxes=isset($_POST['txt_bx'.$val]) && trim($_POST['txt_bx'.$val] )? $_POST['txt_bx'.$val] :'';
					$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
					$sel_stock=isset($_POST['txt_stck'.$val]) && trim($_POST['txt_stck'.$val] )? $_POST['txt_stck'.$val] :0;
					$sel_mnt_req=isset($_POST['txt_mnt'.$val]) && trim($_POST['txt_mnt'.$val] )? $_POST['txt_mnt'.$val] :0;
					$sel_avg_sal=isset($_POST['txt_avg_sal'.$val]) && trim($_POST['txt_avg_sal'.$val] )? $_POST['txt_avg_sal'.$val] :0;
					$sel_inv_no=isset($_POST['txt_inv_no'.$val]) && trim($_POST['txt_inv_no'.$val] )? $_POST['txt_inv_no'.$val] :'0';
					$selinv_dat=isset($_POST['txt_dat'.$val]) && trim($_POST['txt_dat'.$val] )? $_POST['txt_dat'.$val] :'';
					$sel_lp_qty=isset($_POST['txt_lp_qty'.$val]) && trim($_POST['txt_lp_qty'.$val] )? $_POST['txt_lp_qty'.$val] :0;
					$sel_cstk=isset($_POST['txt_cstk'.$val]) && trim($_POST['txt_cstk'.$val] )? $_POST['txt_cstk'.$val] :0;
					$sel_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :0;
					$listorder=$val;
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
						{
						$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,invoice_date,lp_qty,avgcr,listorder,counter_stock,autopo_status","'$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_inv_dat','$sel_lp_qty','$sel_cost','$listorder','$sel_cstk',1");
						echo "<br>1==".$qry="INSERT INTO godown.godown_order_d(order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,invoice_date,lp_qty,avgcr,listorder,counter_stock,autopo_status) values('$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_inv_dat','$sel_lp_qty','$sel_cost','$listorder','$sel_cstk',1)";
						
						}
						else
						{
						$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,lp_qty,avgcr,listorder,counter_stock,autopo_status","'$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_lp_qty','$sel_cost','$listorder','$sel_cstk',1");
						echo "<br>2==".$qry="INSERT INTO godown.godown_order_d(order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,lp_qty,avgcr,listorder,counter_stock,autopo_status) values('$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_lp_qty','$sel_cost','$listorder','$sel_cstk',1)";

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
			$activity_table_name='godown.godown_order_m';
			$activity_table_index1=getmaximumvalue('order_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($error==0 && $activityqry==1)
			{
				pg_query($conn,"COMMIT");
				/*print("<script>alert('Product Ordering Success');  </script>");
				print("<script> window.parent.location.href='auto_purchase_order.php?pastr='$encripted_menuidies;</script>");*/
				//$upqry="update counter.counter_order_d set autopostatus=0 where product_index in (select product_index from godown.godown_order_d where order_id=')"
					echo $updt_counter_ord_stat=UpdateQry($conn,"counter.counter_order_d","autopostatus=0","where product_index in (select product_index from godown.godown_order_d where order_id='$intend_num')");
					if($updt_counter_ord_stat==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}

				print("<script>alert('Product Ordering Success'); window.parent.location.href='auto_purchase_order.php';</script>");
				//$sup_index=0;
				//unset($_SESSION['supid']);
				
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
			$order_ind_inv=getAfield($conn,"count(orderno)","godown.purchase_invoice_d","where order_index=$sel_order"); 
			if($_POST['butn_save']=="Update")
			{
			$app_status=2; 
			
			}
			else
			$app_status=3;
			
			$chk_apprv=getAfield($conn,"app_status","godown.godown_order_m","where order_index='$sel_order'");
			if($chk_apprv==3 && $order_ind_inv>0) 
			{
				print("<script>alert('The Order Is Approved So Cannot Update');</script>");
			}
			
			else
			{
				//if(($_POST['butn_save']=="Update" )&& ($chk_apprv=2))
				//$app_status=2;
				if(($_POST['butn_save']=="Update" )&& ($chk_apprv==3))////////////////////////added for update button in approved with pending status product
				$app_status=3;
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
				
				/*$sel_order_dep=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
				$sel_producto1=isset($_POST['product_sel'.$val]) && trim($_POST['product_sel'.$val] )? $_POST['product_sel'.$val] :'0';
				//if($sel_producto1)  $selarray=explode('-',$sel_producto1);
				//$sel_producto=$selarray[1];
				$sel_producto=isset($_POST['txt_prod_code'.$val]) && trim($_POST['txt_prod_code'.$val] )? $_POST['txt_prod_code'.$val] :'0';
				$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$sel_producto");
				$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
				$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
				$sel_bxes=isset($_POST['txt_bx'.$val]) && trim($_POST['txt_bx'.$val] )? $_POST['txt_bx'.$val] :'';
				$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
				$sel_stock=isset($_POST['txt_stck'.$val]) && trim($_POST['txt_stck'.$val] )? $_POST['txt_stck'.$val] :0;
				$sel_mnt_req=isset($_POST['txt_mnt'.$val]) && trim($_POST['txt_mnt'.$val] )? $_POST['txt_mnt'.$val] :0;
				$sel_avg_sal=isset($_POST['txt_avg_sal'.$val]) && trim($_POST['txt_avg_sal'.$val] )? $_POST['txt_avg_sal'.$val] :0;
				$sel_inv_no=isset($_POST['txt_inv_no'.$val]) && trim($_POST['txt_inv_no'.$val] )? $_POST['txt_inv_no'.$val] :0;
				$selinv_dat=isset($_POST['txt_dat'.$val]) && trim($_POST['txt_dat'.$val] )? $_POST['txt_dat'.$val] :'';
				$sel_lp_qty=isset($_POST['txt_lp_qty'.$val]) && trim($_POST['txt_lp_qty'.$val] )? $_POST['txt_lp_qty'.$val] :0;
				$sel_cstk=isset($_POST['txt_cstk'.$val]) && trim($_POST['txt_cstk'.$val] )? $_POST['txt_cstk'.$val] :0;
				$sel_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :0;
				$listorder=$val;
				$comp_index="";
				$comp_id="";
					if($selinv_dat)
					$sel_inv_dat=getdbdate($selinv_dat);
					else
					$sel_inv_dat=NULL;
					
				if($sel_order_dep)
				{
					//echo $sel_order_dep;
					if($selinv_dat)
					$mes_updat=UpdateQry($conn,"godown.godown_order_d","product_index='$sel_producto',product_id='$prodct_id',quantity='$sel_qty',required='$sel_mnt_req',avg='$sel_avg_sal',stock='$sel_stock',invoiceno='$sel_inv_no',invoice_date='$sel_inv_dat',lp_qty=$sel_lp_qty,avgcr='$sel_cost',listorder='$listorder',counter_stock='$sel_cstk'","where order_dep_index='$sel_order_dep'");
					else
					$mes_updat=UpdateQry($conn,"godown.godown_order_d","product_index='$sel_producto',product_id='$prodct_id',quantity='$sel_qty',required='$sel_mnt_req',avg='$sel_avg_sal',stock='$sel_stock',invoiceno='$sel_inv_no',lp_qty=$sel_lp_qty,avgcr='$sel_cost',listorder='$listorder',counter_stock='$sel_cstk'","where order_dep_index='$sel_order_dep'");
					if($mes_updat==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}*/
				$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
				for($k=1;$k<$rowcnt;$k++)
				{
					$val=$numrow[$k];
					$sel_order_dep=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
					$sel_producto2=isset($_POST['product_sel'.$val]) && trim($_POST['product_sel'.$val] )? $_POST['product_sel'.$val] :'0';
					//if($sel_producto2)  $selarray2=explode('-',$sel_producto2);
					//$sel_producto=$selarray2[1]; 
					$sel_producto=isset($_POST['txt_prod_code'.$val]) && trim($_POST['txt_prod_code'.$val] )? $_POST['txt_prod_code'.$val] :'0';
					$prodct_id=getAfield($conn,"product_id","parameter.product_m","where product_index=$sel_producto");
					$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
					$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
					$sel_bxes=isset($_POST['txt_bx'.$val]) && trim($_POST['txt_bx'.$val] )? $_POST['txt_bx'.$val] :'';
					$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
					$sel_stock=isset($_POST['txt_stck'.$val]) && trim($_POST['txt_stck'.$val] )? $_POST['txt_stck'.$val] :0;
					$sel_mnt_req=isset($_POST['txt_mnt'.$val]) && trim($_POST['txt_mnt'.$val] )? $_POST['txt_mnt'.$val] :0;
					$sel_avg_sal=isset($_POST['txt_avg_sal'.$val]) && trim($_POST['txt_avg_sal'.$val] )? $_POST['txt_avg_sal'.$val] :0;
					$sel_inv_no=isset($_POST['txt_inv_no'.$val]) && trim($_POST['txt_inv_no'.$val] )? $_POST['txt_inv_no'.$val] :'0';
					$selinv_dat=isset($_POST['txt_dat'.$val]) && trim($_POST['txt_dat'.$val] )? $_POST['txt_dat'.$val] :'0';
					$sel_lp_qty=isset($_POST['txt_lp_qty'.$val]) && trim($_POST['txt_lp_qty'.$val] )? $_POST['txt_lp_qty'.$val] :'0';
					$sel_cstk=isset($_POST['txt_cstk'.$val]) && trim($_POST['txt_cstk'.$val] )? $_POST['txt_cstk'.$val] :0;
					$sel_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :0;
					$listorder=$val;
					$comp_index="";
					$comp_id="";
					if($selinv_dat)
					$sel_inv_dat=getdbdate($selinv_dat);
					else
					$sel_inv_dat=NULL;
					
					if($sel_order_dep)
					{
						//echo $sel_order_dep;
						if($selinv_dat)
						$mes_updat=UpdateQry($conn,"godown.godown_order_d","product_index='$sel_producto',product_id='$prodct_id',quantity='$sel_qty',required='$sel_mnt_req',avg='$sel_avg_sal',stock='$sel_stock',invoiceno='$sel_inv_no',invoice_date='$sel_inv_dat',lp_qty='$sel_lp_qty',avgcr='$sel_cost',listorder='$listorder',counter_stock='$sel_cstk'","where order_dep_index='$sel_order_dep'");
						else
						$mes_updat=UpdateQry($conn,"godown.godown_order_d","product_index='$sel_producto',product_id='$prodct_id',quantity='$sel_qty',required='$sel_mnt_req',avg='$sel_avg_sal',stock='$sel_stock',invoiceno='$sel_inv_no',lp_qty=$sel_lp_qty,avgcr='$sel_cost',listorder='$listorder',counter_stock='$sel_cstk'","where order_dep_index='$sel_order_dep'");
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
						if($selinv_dat)
						$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,invoice_date,lp_qty,avgcr,listorder,counter_stock","'$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_inv_dat','$sel_lp_qty','$sel_cost','$listorder','$sel_cstk'");
						else
						$mesgsub=InsertQry($conn,"godown.godown_order_d","order_index,order_id,product_index,product_id,quantity,required,avg,stock,invoiceno,lp_qty,avgcr,listorder,counter_stock","'$order_index','$intend_num','$sel_producto','$prodct_id','$sel_qty','$sel_mnt_req','$sel_avg_sal','$sel_stock','$sel_inv_no','$sel_lp_qty','$sel_cost','$listorder','$sel_cstk'");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
				}
			}
			$activityflag=3;
			$activity_table_name='godown.godown_order_m';
			$activity_table_index1=getmaximumvalue('order_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($error==0 && $_POST['butn_save']=="Update" && $activityqry==1)
			{
				pg_query($conn,"COMMIT");
				/*print("<script>alert('Product Details Updated Successfully'); </script>");
				print("<script> window.parent.location.href='auto_purchase_order.php?pastr='$encripted_menuidies;</script>");*/
				print("<script>alert('Product Details Updated Successfully'); window.parent.location.href='auto_purchase_order.php';</script>");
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
		$activityflag=5;
			$activity_table_name='godown.godown_order_m';
			$activity_table_index1=getmaximumvalue('order_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		if($error==0 && $activityqry==1)
		{
			pg_query($conn,"COMMIT");
			/*print("<script>alert('Order Approved Successfully');</script>");
			print("<script> window.parent.location.href='auto_purchase_order.php?pastr='$encripted_menuidies;</script>");*/
			print("<script>alert('Order Approved Successfully'); window.parent.location.href='auto_purchase_order.php';</script>");
		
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
<link rel="stylesheet" type="text/css" href="../css/model.css">

<head>
	<title>Govt.Medical College Hospital</title>
	
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script type="text/javascript" charset="utf8" src="../js/model.js"></script>

	<script>
	function supautocomplete()
	{
	 $(document).ready(function(){
		//alert('IN..........')
		$( "#suppliername" ).autocomplete({
		source: 'searchsupl_man.php',
		minLength: 1,
		focus: function( event, ui ) { // What happens when an autocomplete result is focused on
					$("#suppliername").val( ui.item.value );
					return false;
			  },
			  select: function ( event, ui ) { // What happens when an autocomplete result is selected
				  $("#suppliername").val( ui.item.value );
				  $('#supplier').val( ui.item.id );
			  }
		});
		
	});
	if(document.getElementById("suppliername").value=="")
	document.getElementById("supplier").value=="";
	}
function pdtautocomplete(val)
{ 
	
	var supp_id=document.frm.supplier.value;
	if(supp_id)
	{
		  $(document).ready(function(){
		  $("#product_sel"+val).autocomplete({
			   source: 'searchsupl_man1_auto.php?supplier_id='+supp_id, // The source of the AJAX results
				minLength: 1, // The minimum amount of characters that must be typed before the autocomplete is triggered
				focus: function( event, ui ) { // What happens when an autocomplete result is focused on
					$("#product_sel"+val).val( ui.item.value );
					return false;
			  },
			  select: function ( event, ui ) { // What happens when an autocomplete result is selected
				  $("#product_sel"+val).val( ui.item.value );
				  $('#txt_prod_code'+val).val( ui.item.id );
			  }
		  });
		});
	}
	else
	{
	alert("Please Choose Supplier Id!"); 
	return false;
	}
	if(document.getElementById("product_sel"+val).value=="")
	clear_row(val);
}
/*function pdtautocompleteloop(row)
	{
	var supp_id=document.frm.supplier.value;
		//alert(supp_id);
		$(function() {
			
			$( "#product_sel"+row).autocomplete({
			source: 'searchsupl_man1.php?supplier_id='+supp_id,
			minLength: 1
			});
			
		});
	}*/
	function autosearch(val,kv)
					{
						//alert(' v = '+val+' kv '+kv.keyCode);
						//counter_index=document.getElementById('txt_counter_index').value.trim();
						var supp_id=document.frm.supplier.value;
						if (kv.keyCode == 113) //alert("F2"); 
						{
						if(supp_id)
						{
							//window.open("product_search.php?row_id="+val+"&supplier_id="+supp_id ,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
							window.open("product_search.php?row_id="+val+"&supplier_id="+supp_id,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
						}
						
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
								document.getElementById("product_sel"+timesdis).focus();
								return false;
								}
								else
								{
								document.getElementById("butn_save").focus();
								return true;
								}
								}
							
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
			window.parent.location.href='auto_purchase_order.php';
		}
		
		function checkpdtnamefirst(im)
		{
		
		
			var newpdtindex;
			
			if(document.getElementById("butn_save").value=="Update")
			{
				var dlt=document.getElementById("delt_hid").value;
				var dlt=dlt+'~'+im;
				
				document.getElementById("delt_hid").value=dlt;
			}
			var product_index=document.getElementById('txt_prod_code'+im).value;  
			//var newval=document.getElementById('pdtindex').value; 
			
			var times=document.getElementById("product_num").value; 
			var sp_vlu=times.split('~')
			var len=sp_vlu.length;
			var dispvl="";
			var product_index=document.getElementById('txt_prod_code'+im).value; 
			//for(var j=0;j<=len-1;j++)
			{
				var newval=document.getElementById('pdtindex').value; 
				var spltvalue=newval.split(','); 
				var newindexval="";
				
				for(var i=1;i<=len;i++)
				{ 
				//alert();
				spltvaluefst=spltvalue[i]; 
				//alert(i+spltvaluefst);
					
					if(product_index!=spltvaluefst)
					{
					
					if(newpdtindex) newpdtindex=newpdtindex+','+spltvaluefst; 
					else newpdtindex=','+spltvaluefst; 
						//alert(i+'='+newpdtindex);				
										///document.getElementById('txt_prod_code'+loop).value=""; 
					//.getElementById('product_sel'+loop).value="";
					
					}
					
					
					newindexval=newpdtindex;
					//alert(product_index+' = '+spltvaluefst);					
					
					clear_row(im);
				}
				document.getElementById('pdtindex').value="";
				document.getElementById('pdtindex').value=newindexval;
				//document.getElementById('pdtindex').value=newindexval+','+product_index;
				//document.getElementById('pdtindex').value=product_index+','+newindexval;
				document.getElementById('added'+im).style.display="none";
			
			}
			document.getElementById("product_num").value=dispvl;
		}
		function checkpdtname(im)
		{
			var newpdtindex;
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
			var product_index=document.getElementById('txt_prod_code'+im).value; 
			for(var j=0;j<=len-1;j++)
			{
				if(sp_vlu[j]==im)
				{	
				var newval=document.getElementById('pdtindex').value; 
				var spltvalue=newval.split(','); 
				
				for(var i=1;i<=len;i++)
				{
					//alert("product_index"+product_index)
					//alert("spltvalue"+spltvalue[i])
					var newindexval="";
					if(product_index!=spltvalue[i]) 
					{
					
					newpdtindex+=','+spltvalue[i]; 
										///document.getElementById('txt_prod_code'+loop).value=""; 
					//.getElementById('product_sel'+loop).value="";
					
					}
					else
					newpdtindex=newpdtindex;
					
					newindexval=newpdtindex;
					//clear_row(im);
				}
				document.getElementById('pdtindex').value="";
				//document.getElementById('pdtindex').value=newindexval;
				document.getElementById('pdtindex').value=newindexval+','+product_index;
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
		function fullcheck()
			{
			
						var mynames = new Array();
						var myuid = new Array();
						var s=0;
						var sct=0;
						
						var times=document.getElementById('product_num').value;
						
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
						
						
						var cont=timesdis;
						//alert(cont);
						for(var i=1; i<=cont; i++) {
						if(document.getElementById('txt_prod_code'+i).value) 
						{
						//alert(document.getElementById('product_sel'+i).value)
						//if (validate_text('txt_uid'+i,"UID must be Enter!",'12')==true) {
						myuid[i]=document.getElementById('txt_prod_code'+i).value;
						
						alert(myuid);
						for(var k=1;k<i;k++)
                       {
						
						   //alert(document.getElementById('txt_prod_code'+i).value);
							if(document.getElementById('txt_prod_code'+i).value)
							{
							 alert(document.getElementById('txt_prod_code'+i).value);
							
										  var uids=document.getElementById('txt_prod_code'+i).value;
											var uidarr=myuid[i];
											uids=uids.trim();uidarr=uidarr.trim();
											
													if(uids==uidarr)
													{
													alert('Sorry UID Repeated.');
													return false;
													}
													//else  return true;
											
							}
					 }
				  }
				}
			
			}
		function pdtcheck(loop)
		{
		
		
		var prodstr=document.getElementById('product_num').value; 
		mystring  = prodstr.split("~");
		var prodcount=mystring.length; 
			product_index=document.getElementById('txt_prod_code'+loop).value
			//alert(product_index);
			
			var newval=document.getElementById('pdtindex').value; 
			var spltvalue=newval.split(',');
			//alert(spltvalue);
			
			for(var i=1;i<prodcount;i++)
			{
			    //alert(product_index+"    "+spltvalue[i]);
				if(product_index==spltvalue[i]) 
				{
				//if(i>1)
				//alert("Already exist");
				//checkpdtname(loop);
				//if(loop>1)
				//addmoreproduct();
				/*document.getElementById('txt_prod_code'+loop).value=""; 
				document.getElementById('product_sel'+loop).value="";
				document.getElementById('txt_type'+loop).value="";
				document.getElementById('txt_bx'+loop).value="";
				document.getElementById('txt_qty'+loop).value="";
				document.getElementById('txt_bx_qty'+loop).value="";
				document.getElementById('txt_inv_no'+loop).value="";
				document.getElementById('txt_dat'+loop).value="";
				document.getElementById('txt_mnt'+loop).value="";
				document.getElementById('txt_avg_sal'+loop).value="";
				document.getElementById('txt_cost'+loop).value="";
				document.getElementById('txt_lp_qty'+loop).value="";
				document.getElementById('txt_stck'+loop).value="";
				document.getElementById('txt_cstk'+loop).value="";*/
				//if(i>1)
				return false;
				}
				
			}
		}
		
		function fullvalid(btnid)
		{
		//alert("1");
		
			var times=document.getElementById("product_num").value;			
			var indexval=document.getElementById("pdtindex").value;
			
			var flag=0;
			//var pflag=0;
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
			
			
			 if(!document.getElementById("dated").value)
			  {
				alert("Please Select A Date");
				document.getElementById("dated").focus();
				return false;
			  }
			else if(document.getElementById("supplier").value==0)
			{
				alert("Please Select A Supplier");
				document.getElementById("supplier").focus();
				return false;
			}
			
			else if(flag==1)
			{
				alert("Please Correctly Input  All Fields");
				return false;
			}
			
			
			var myuid = new Array();
			var s=0;
			var sct=0;
			
			var times=document.getElementById("product_num").value;
			var sp_vluArray=times.split('~')
			var lenofArray=sp_vluArray.length;
	
	       if(!len)
		   {len=1;}
		   
	/*for(var i=1; i<=len; i++)
	 {
	//alert(sp_vlu[i]);
	    var newval=i-1;
	    var Orgvaluel=sp_vluArray[newval];
		
		if(i>0) var valuel=Orgvaluel;
		else var valuel=i;
		if(document.getElementById('txt_prod_code'+valuel).value)
		 {
		//alert(document.getElementById('txt_prod_code'+valuel).value);
		myuid[i]=document.getElementById('txt_prod_code'+valuel).value;
		//alert("i==="+i)
			for(var k=1;k<i;k++)
			{
				//alert("Inside k="+k);
				if(document.getElementById('txt_prod_code'+valuel).value)
				{
					var uids=document.getElementById('txt_prod_code'+valuel).value;
					var productStr=document.getElementById('product_sel'+valuel).value;
					var uidarr=myuid[k];
					uids=uids.trim();uidarr=uidarr.trim();
					
					//alert(uids+"    "+ uidarr);
						if(parseInt(uids)==uidarr)
						{
						//alert(uids+" In   "+ uidarr);
						
						alert('Sorry'    +" "+   productStr   +' Product Repeated.');
						return false;
						}
						//return false;
				}
			
		   }
		}
		}*/
			
			
			var btnvlue=document.getElementById(btnid).value;
			
			var  val = show_confirm(btnvlue);
			if(val==true)
			{
				if(btnvlue=='Save')
				{
				document.getElementById('butn_save').style.display='none';
				}
				else
				{
				document.getElementById('butn_save').style.display="";
				}
				return true;
			}
			else
			{
			return false;
			}
			
			
			
			
			
					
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
			
			document.getElementById("product_sel"+timesdis).focus();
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
		function clearproduct1()
		{
			checkpdtnamefirst(1);
			document.getElementById("product_sel1").value="";
			document.getElementById("txt_prod_code1").value="";
			document.getElementById("txt_type1").value="";
			document.getElementById("txt_bx1").value="";
			document.getElementById("txt_qty1").value="";
			document.getElementById("txt_bx_qty1").value="";
			document.getElementById("txt_inv_no1").value="";
			document.getElementById("txt_dat1").value="";
			document.getElementById("txt_mnt1").value="";
			document.getElementById("txt_avg_sal1").value="";
			document.getElementById("txt_cost1").value="";
			document.getElementById("txt_lp_qty1").value="";
			document.getElementById("txt_stck1").value="";
			document.getElementById("txt_cstk1").value="";
			
		}
		function clear_row(im)
		{
			document.getElementById("product_sel"+im).value="";
			document.getElementById("txt_prod_code"+im).value="";
			document.getElementById("txt_type"+im).value="";
			document.getElementById("txt_bx"+im).value="";
			document.getElementById("txt_qty"+im).value="";
			document.getElementById("txt_bx_qty"+im).value="";
			document.getElementById("txt_inv_no"+im).value="";
			document.getElementById("txt_dat"+im).value="";
			document.getElementById("txt_mnt"+im).value="";
			document.getElementById("txt_avg_sal"+im).value="";
			document.getElementById("txt_cost"+im).value="";
			document.getElementById("txt_lp_qty"+im).value="";
			document.getElementById("txt_stck"+im).value="";
			document.getElementById("txt_cstk"+im).value="";
			
		}
		
	 
		function dashboard(id)	
		{  
				var p_index=$('#txt_prod_code'+id).val();
				
						$.ajax ({
									type: "POST",
									url: "model_counter_stock.php",
									data: {p_index:p_index},
									success: function(result)
									{
										$("#myModal").modal('show');
										$(".modal-body").html(result);
									}	// end success
						});	// end ajax
		}

		function delproduct(im)
		{
		
			var newpdtindex;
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
			
			var product_index=document.getElementById('txt_prod_code'+im).value; 
			for(var j=0;j<=len-1;j++)
			{
				if(sp_vlu[j]==im)
				{	
				var newval=document.getElementById('pdtindex').value; 
				var spltvalue=newval.split(','); 
				
				for(var i=1;i<=len;i++)
				{
					//alert("product_index"+product_index)
					//alert("spltvalue"+spltvalue[i])
					var newindexval="";
					if(product_index!=spltvalue[i]) 
					{
					
					if(newpdtindex) newpdtindex+=','+spltvalue[i]; 
					else newpdtindex=','+spltvalue[i]; 
					
										///document.getElementById('txt_prod_code'+loop).value=""; 
					//.getElementById('product_sel'+loop).value="";
					
					}
					else
					newpdtindex=newpdtindex;
					
					newindexval=newpdtindex;
					clear_row(im);
				}
				document.getElementById('pdtindex').value="";
				
				
				document.getElementById('pdtindex').value=newindexval;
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
		function checkorder(btnid)
		{
		var times=document.getElementById("product_num").value;
			
			var indexval=document.getElementById("pdtindex").value;
			
			var flag=0;
			//var pflag=0;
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
			/*else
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
			}*/
			else if(!document.getElementById("ord_dated").value)
				{
					alert("Please Enter Order Date");
					document.getElementById("ord_dated").focus();
					return false;
				}
			
			/*else if(pflag==0)
			{
			  var pdctStr=document.getElementById("product_sel1").value;
			  
			  alert(pdctStr+" is repeated "+"Please Enter a Different Product");
			  return false;
			}*/
			else
			if(flag==1)
			{
				//alert("Please Enter All No.Of Boxes");
				alert("Please Correctly Input  All Fields");
				return false;
			}
			//var mynames = new Array();
			var myuid = new Array();
			var s=0;
			var sct=0;
			/*var times=document.getElementById('product_num').value;
			
			if(times=="")
			{
			timesdis=1;
			
			}
			
			else
			{
			var sp_vlu=times.split('~')
			var len=sp_vlu.length;
			var vlaid=sp_vlu[len-1];
			timesdis=parseInt(vlaid);
			timesdis=timesdis+1;
			
			}
						*/
						//alert(document.getElementById('txt_hid_id'+i).value
	//var len=timesdis;
	//alert(len);
	var times=document.getElementById("product_num").value;
	var sp_vluArray=times.split('~')
	var lenofArray=sp_vluArray.length;
	
	
	if(!len)len=1;
	//alert("count="+len);
	for(var i=1; i<=len; i++) {
	
	
	
	//alert(sp_vlu[i]);
	    var newval=i-1;
	    var Orgvaluel=sp_vluArray[newval];
		
		if(i>0) var valuel=Orgvaluel;
		else var valuel=i;
		if(document.getElementById('txt_prod_code'+valuel).value) {
		//alert(document.getElementById('txt_prod_code'+valuel).value);
		myuid[i]=document.getElementById('txt_prod_code'+valuel).value;
		//alert("i==="+i)
			for(var k=1;k<i;k++)
			{
				//alert("Inside k="+k);
				if(document.getElementById('txt_prod_code'+valuel).value)
				{
					var uids=document.getElementById('txt_prod_code'+valuel).value;
					var productStr=document.getElementById('product_sel'+valuel).value;
					var uidarr=myuid[k];
					uids=uids.trim();uidarr=uidarr.trim();
					
					//alert(uids+"    "+ uidarr);
						if(parseInt(uids)==uidarr)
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
		
				var val=confirm("Do you want to Approve ..?");
				
		if(val==true)
			{
				return true;
			}
			else
			return false;
			
		}
		function checkord_date(value)
		{
		ind_date=document.getElementById("dated").value; 
		var intend_date = Date.parse(ind_date);
		var ord_date = Date.parse(value);
		if (ord_date < intend_date )
		 {
			alert ("Order date must be greater than or equal to intend date");
			document.getElementById("ord_dated").value="";
			return false;
		}
		else
		return true;
		}
	/*$(document).keypress(function(k)
	{
		
		//console.log(k.keyCode);			
			if (k.keyCode == 13) 
			{
			var value=confirm("Do you wan to add next product"); alert(value);
			if(value==true)
			addmoreproduct();
			else
			alert("noo");
			
			}
			else return false;
			}
	});*/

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
	
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>

</head>
<body onLoad=" return ajaxpagemcpms('Load_product');">
	<form id="frm" name="frm" method="post" action="">
	<div id="loading" align="center" > 
	  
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
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hiddeleteval" id="hiddeleteval" value="<?php print($deletefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<input type="hidden" name="pdtindex" id="pdtindex" value="">
	
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>AUTOMATIC PURCHASE ORDER</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew6">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Purchase Details</legend><a href=<?php print("autopogen.php?pstr=$encripted_menuidies");?>><img src="../images/lback.gif" width="20" border="0" title="back to automatic po"></a></td>
		 		 <td></td>
		  	</tr>
			<tr>
			<td width="23%" align="left"><label class="fontlabel">Indent  Number </label></td>
			  <td width="1%">:</td>
			<td width="16%"><input type="text" name="intend_num" id="intend_num" value="<?php echo $intend_code ?>" class="txtboxreadonly" maxlength="20" readonly="readonly"></td>
			<td width="40%" align="left" rowspan="1"><label class="fontlabel">Indent Date<span class="mandatory">*</span></label>
			</td>
			<td width="2%">:</td>
			<td width="28%"><input type="text" name="dated" id="dated" value="<?php echo $curnt_date; ?>" class="textboxsmall1" onBlur="checkDate(this);"  maxlength="10">
			<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "dated",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script>
			</td>
		</tr>
		<tr>
			<td width="23%" rowspan="2" align="left"><label class="fontlabel">Supplier Id<span class="mandatory">*	</span></label></td>
			<td width="1%">:</td>
			<td width="16%"><input type="text" name="suppliername" id="suppliername" autofocus="autofocus" class="txtboxlarge1" maxlength="100"  value="<?php print($sup_Name);?>" >
           <input type="hidden" name="supplier" id="supplier" value="<?php print($sup_id);?>"> <input type="hidden" name="img_id" id="img_id" value=""></td>
			
			<td width="40%" align="left"><label class="fontlabel">Order Status</label></td>
			<td width="2%" rowspan="2">:</td>
			<td width="28%"><input type="text" name="status" id="status" value="Pending" class="txtboxreadonly" maxlength="50" readonly="readonly" ></td>
			
		</tr>
		<tr>
		  <td colspan="3"><div id="supname"></div> </td>
		  <td width="28%">&nbsp;</td>
		</tr>
	    </table>
		<div id="date_div" style="display:none; ">
		<table width="100%" height="49">
		<tr>
			<td width="23%" align="left"><label class="fontlabel">Order Date</label></td>
			<td>:
			  <input type="text" name="ord_dated" id="ord_dated"  class="textboxsmall1" onBlur="checkDate(this);" onChange="checkord_date(this.value);" autofocus="autofocus" maxlength="10">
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
		<td class="labels"><fieldset class="fieldsetnew6">
		<table width="104%" height="139">
			<tr>
				
		  		<td colspan="14" ><legend>Product Details</legend></td>
		 		 <td colspan="9"></td>
		  	</tr>
		<tr bgcolor="#F6F6F6">
			<th width="16%" align="center" class="tdtr1s">Product Name</th>
			<th width="6%" align="center" class="tdtr1s">Type</th>
			<th width="6%" align="center" class="tdtr1s">Box Quantity</th>
			<th width="6%" align="center" class="tdtr1s">Boxes</th>
			<th width="6%" align="center" class="tdtr1s">Quantity</th>
			<th width="6%" align="center" class="tdtr1s">Cost</th>
			<th width="6%" align="center" class="tdtr1s">GStock</th>
			<th width="6%" align="center" class="tdtr1s">Counter Stock</th>
			<th width="6%" align="center" class="tdtr1s">Other Stock</th>
			<th width="6%" align="center" class="tdtr1s">Lastp.Quantity</th>
			<th width="8%" align="center" class="tdtr1s">Sales</th>
			<th width="8%" align="center" class="tdtr1s">Avg Sales</th>
			<th width="9%" align="center" class="tdtr1s">Monthly Requirement</th>
			<th width="8%" align="center" class="tdtr1s">Recive Date</th>
			<th width="8%" align="center" class="tdtr1s">Invoice Number</th>
			<th width="8%" align="center" class="tdtr1s">Invoice Date</th>

			<th width="3%" bgcolor="#FFFFFF"></th>
		</tr>
		<!-- <tr> -->
		<?php
		//echo $sup_index;
		?>
			<!--<td><select name="product_sel1" id="product_sel1" class="combo_order" onChange="return ajaxpagemcpmsval(1,this.value);">
				<option value="0">--Select Product--</option>
				<?php 
				
				if($sup_index)
				{
					$sel_cmp=pg_query($conn,"select * from parameter.supplier_d where sup_index='$sup_index'");
					while($cmpnce=pg_fetch_array($sel_cmp))
					{
						$comp_index=$cmpnce['comp_index'];
						$sql_pro=pg_query($conn,"select * from parameter.product_m where comp_index='$comp_index'");
						while($prodct=pg_fetch_array($sql_pro))
						{
							$product_index=$prodct['product_index'];
							$description=$prodct['description'];
							$ptype=$prodct['ptype'];
							$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
							$product_display=$description."  ".$ptype."(Company :".$company.")";
								echo "<option value=$product_index >$product_display</option>";
							
						}
					}
				}
			 ?>
			</select>
			<input type="hidden" name="txt_hid_id1" id="txt_hid_id1" value="">
			</td>-->
			<!-- <td><input type="text" name="product_sel1" id="product_sel1" value="" class="txtboxlarge12" onKeyPress="return pdtautocomplete(1);" onClick="checksupplier();" onKeyUp="return autosearch(1,event);" onChange="return ajaxpagemcpmsval(1,this.value);">
			<input type="hidden" name="txt_hid_id1" id="txt_hid_id1" value="">
			<input type="hidden" name="txt_prod_code1" id="txt_prod_code1" value="">
			</td>
			
			<td align="center"><input type="text" name="txt_type1" id="txt_type1" value="" class="verysmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_bx_qty1" id="txt_bx_qty1" value="" class="verysmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_bx1" id="txt_bx1" value="" class="verysmall" onKeyPress="return numeric(event);" onChange="return ajaxpagemcpmscost(1,this.value);" maxlength="10"></td>
			<td align="center"><input type="text" name="txt_qty1" id="txt_qty1" value="" class="normalsmall" readonly="readonly" ></td>
			<td align="center"><input type="text" name="txt_cost1" id="txt_cost1" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_stck1" id="txt_stck1" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_mnt1" id="txt_mnt1" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_avg_sal1" id="txt_avg_sal1" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_inv_no1" id="txt_inv_no1" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_dat1" id="txt_dat1" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_lp_qty1" id="txt_lp_qty1" value="" class="verysmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_cstk1" id="txt_cstk1" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_airstk1" id="txt_airstk1" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><img src="../images/del.png" id="habitclear" name="habitclear"  onclick="clearproduct1(1);"/><!--<img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="addmoreproduct();"/>--></td>
			 <td></td>
		</tr> -->
		<?php
		for($im=1;$im<=350;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="">
			<td>
			<!--<select name="product_sel<?php echo $im ?>" id="product_sel<?php echo $im ?>" class="combo_order" onChange="return ajaxpagemcpmsval(<?php echo $im ?>,this.value);">
				<option value="0">--Select Product--</option>
				<?php 
				
				if($sup_index)
				{
					$sel_cmp=pg_query($conn,"select * from parameter.supplier_d where sup_index='$sup_index'");
					while($cmpnce=pg_fetch_array($sel_cmp))
					{
						$comp_index=$cmpnce['comp_index'];
						$sql_pro=pg_query($conn,"select * from parameter.product_m where comp_index='$comp_index'");
						while($prodct=pg_fetch_array($sql_pro))
						{
							$product_index=$prodct['product_index'];
							$description=$prodct['description'];
							$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
							$product_display=$description."(Company :".$company.")";
								echo "<option value=$product_index >$product_display</option>";
							
						}
					}
				}
			 ?>
			</select>-->
			<input type="text" name="product_sel<?php echo $im ?>" id="product_sel<?php echo $im ?>" value="" class="txtboxlarge12" onKeyPress="return pdtautocomplete(<?php echo $im ?>);" onKeyUp="return autosearch('<?php echo $im ?>',event);" onChange="return ajaxpagemcpmsval(<?php echo $im ?>,this.value);"  onClick="return dashboard(<?php echo $im;?>);">
			<input type="hidden" name="txt_prod_code<?php echo $im ?>" id="txt_prod_code<?php echo $im ?>" value="">
			</td>
			<!--</td>-->
			<td align="center"><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="verysmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_bx_qty<?php echo $im ?>" id="txt_bx_qty<?php echo $im ?>" value="" class="verysmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_bx<?php echo $im ?>" id="txt_bx<?php echo $im ?>" value="" class="verysmall" onKeyPress="return numeric(event);" onChange="return ajaxpagemcpmscost(<?php echo $im ?>,this.value);" maxlength="10"></td>
			<td align="center"><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="normalsmall" readonly="readonly" ></td>
			<td align="center"><input type="text" name="txt_cost<?php echo $im ?>" id="txt_cost<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_stck<?php echo $im ?>" id="txt_stck<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_cstk<?php echo $im ?>" id="txt_cstk<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_airstk<?php echo $im ?>" id="txt_airstk<?php echo $im ?>" value="" class="normalsmall" readonly="readonly" onClick="return dashboard(<?php echo $im;?>);"></td>
			<td align="center"><input type="text" name="txt_lp_qty<?php echo $im ?>" id="txt_lp_qty<?php echo $im ?>" value="" class="verysmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_sales<?php echo $im ?>" id="txt_sales<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_avg_sal<?php echo $im ?>" id="txt_avg_sal<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_mnt<?php echo $im ?>" id="txt_mnt<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="rectxt_dat<?php echo $im ?>" id="rectxt_dat<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_inv_no<?php echo $im ?>" id="txt_inv_no<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_dat<?php echo $im ?>" id="txt_dat<?php echo $im ?>" value="" class="normalsmall" readonly="readonly"></td>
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
			<td align="center">
			  <input type="submit" name="butn_save" id="butn_save"  value="Save"  onClick="return fullvalid(this.id);"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>> 
			  <input type="submit" name="butn_appruv" id="butn_appruv" class="button1m" value="Approve" onClick="return checkorder(this.id);" style="display:none; "> 
			  <input type="button" name="butn_print_off" id="butn_print_off" class="button1m" value="Indent Print" onClick="return goaction_office();" style="display:none;">
			  <input type="button" name="butn_word_off" id="butn_word_off" class="button1m" value="Indent Word" onClick="return goaction_word();" style="display:none;">
			  <input type="button" name="butn_print_apprv" id="butn_print_apprv" class="button1m" value="Order Print" onClick="return goaction_approv();" style="display:none;"> 
			  <input type="button" name="butn_word_apprv" id="butn_word_apprv" class="button1m" value="Order word" onClick="return goaction_approv_word();" style="display:none;">			  
			  <input type="submit" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="1%">&nbsp;</td>
			<td width="1%"></td>
			
		</tr>
	  </table>
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="purchase_order_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="21%" >Indent Number</th>
		<th width="26%" >Supplier</th>
		<th width="20%" >Indent Date</th>
		<th width="20%" >Order Date</th>
		<th width="18%" >Order Status</th>
		<th width="18%" >Approve Status</th>
		<th width="15%">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >Indent Number</th>
		<th >Supplier</th>
		<th >Indent Date</th>
		<th >Order Date</th>
		<th >Order Status</th>
		<th >Approve Status</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#purchase_order_grid').DataTable({
					 "order": [ 6, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 6 }],
					"sAjaxSource": "auto_purchase_order_grid.php"
				});
				
		  		$('#purchase_order_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#purchase_order_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr>
	</table>
	
<!--*---------------------------------------MODEL POP-UP-----------------------------------------------------*-->
<!--*--------------------------------------------------------------------------------------------------------*-->
     
	 
    <div id="myModal" class="modal fade">
    	<div class="modal-dialog" style="width:70%;">
    		<div class="modal-content">
    			<div class="modal-header"   >
    				
    					<h3 class="modal-title" align="center"><font color="#9966ff"><i><b><center>Counter Stocks</center></b></i></font></h3>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
    			</div><!--div class="modal-header"-->
    			<div class="modal-body" style="width:100%;">
    				<!--MODEL BODY-->
    				<div class="box-body">
    
    				</div><!--<div class="box-body">--->
    			</div><!--<div class="modal-body" style="width:100%;">-->
    		</div><!--<div class="modal-content">-->
    	</div><!--<div class="modal-dialog" style="width:90%;">-->
    </div><!-- <div id="myModal" class="modal fade">-->
<!-- ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
	
	</form>
`	<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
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