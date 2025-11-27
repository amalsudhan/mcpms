<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Expiry/mcpmsajaxexpire.js");
	include("../System/headermaster.php");
	include("../Expiry/mcpmsexpire.js");
	include("../Counter/edit_color_change.js");
	//include("../Counter/mcpmsajaxcoun.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	//echo $CurUsId;
	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	//echo $CurUsId;
	$roleid=$_SESSION['user_role']; 
	if($counter_index=="") $counter_index =0;
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_badstock'];
	$_SESSION['pster_badstock']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=1;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	//$savefunc=1;
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	$rcpt_code=getnextrecipt($conn);
	
	///////////////Get Next Receipt Code/////////////////////////////////////////////////////////////////////////////////////////
	function getnextrecipt($conn)
	{
		$cryr=date('y');
		$rslt=pg_query($conn,"select max(xreceipt_index) as rid from godown.exgodown_receipt_m");
		$myRow=pg_fetch_object($rslt);
		$recipt_indx=$myRow->rid;
		if($recipt_indx)
		{
			$recipt_id=getAfield($conn,"xreceipt_id","godown.exgodown_receipt_m","where xreceipt_index='$recipt_indx'");
			$id=explode("/", $recipt_id);
			$nxt_id=$id[1]+1;
		}
		else
			$nxt_id=1;
		
		$nxt_rct_id='RCT/'.$nxt_id;
		return($nxt_rct_id);
		
	}
	
	
		
	if(isset($_POST['butn_save']))
		{	
			$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
			$recipt_num=isset($_POST["recipt_num"]) && $_POST["recipt_num"] ? test_input($_POST["recipt_num"]) : '';
			$date=isset($_POST["dated"]) && $_POST["dated"] ? test_input($_POST["dated"]) : '';
			$db_date=getdbdate($date);
			$transfr_indx=isset($_POST["transfrid"]) && $_POST["transfrid"] ? test_input($_POST["transfrid"]) : '0';
				if($transfr_indx)
				{
					$transfer_id=getAfield($conn,"cdamage_id","counter.counter_damaged_stock_m","where cdamage_index='$transfr_indx'");
					$ptype=getAfield($conn,"dtype","counter.counter_damaged_stock_m","where cdamage_index='$transfr_indx'");
				}
				$xfrom=isset($_POST["sel_from"]) && $_POST["sel_from"] ? test_input($_POST["sel_from"]) : '0';
				if($xfrom)
				{
					$xfrom_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index='$xfrom'");
				}
			
			
			$val=1;
			
			
			
			if($_POST['butn_save']=="Save")
			{
					$begtrans="BEGIN ";
					$error=0;
					$chk_stock=0;
					$exctrans=pg_query($conn,$begtrans);
					$recipt_num=getnextrecipt($conn);
					if($num_product && $recipt_num && $date && $transfr_indx && $xfrom)
					{
						
						$mesgmain=InsertQry($conn,"godown.exgodown_receipt_m","xreceipt_id,xreceipt_date,ptype,xfrom,transfer_id,userid,counter_index","'$recipt_num','$db_date','$ptype','$xfrom_id','$transfer_id','$CurUsId','$xfrom'");
						if($mesgmain==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
						
						$numrow=explode('~',$num_product);
						$rowcnt=count($numrow);
						for($k=1;$k<$rowcnt;$k++)
						{
							$val=$numrow[$k];
							$sel_producto=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
							$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
							//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
							if($prodct_index)
							$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
							$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
							$expiry_date=isset($_POST["txt_exp".$val]) && $_POST["txt_exp".$val] ? test_input($_POST["txt_exp".$val]) : '';
							$db_exp=getdbdate($expiry_date);
							$rate=isset($_POST["txt_cr".$val]) && $_POST["txt_cr".$val] ? test_input($_POST["txt_cr".$val]) : '';
							$qty_received=isset($_POST["txt_recived".$val]) && $_POST["txt_recived".$val] ? test_input($_POST["txt_recived".$val]) : '';
							$qty_issued=isset($_POST["txt_issued".$val]) && $_POST["txt_issued".$val] ? test_input($_POST["txt_issued".$val]) : '';
							if($prodct_index && $batch_id && $expiry_date && $qty_received>0)
							{
								//$stock=get_godown_stock($prodct_index);
								if($qty_received<=$qty_issued)
								{
									$xreceipt_index=getAfield($conn,"xreceipt_index","godown.exgodown_receipt_m","where xreceipt_id='$recipt_num'");
									$mesgsub=InsertQry($conn,"godown.exgodown_receipt_d","xreceipt_index,xreceipt_id,product_index,product_id,batch_id,expiry_date,rate,qty_received","'$xreceipt_index','$recipt_num','$prodct_index','$product_id','$batch_id','$db_exp','$rate','$qty_received'");
									if($mesgsub==false)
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
							else
							{
								pg_query($conn,"ROLLBACK");
								$error=1;
								break;
							}
							
						}
					}
					else
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				$activityflag=2;
				$activity_table_name='godown.exgodown_receipt_m';
				$activity_table_index1=getmaximumvalue('xreceipt_index',$activity_table_name,'');
				$activity_table_index=$activity_table_index1-1;
				$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
					if($error==0 && $activityqry==1)
					{
						$status=UpdateQry($conn,"counter.counter_damaged_stock_m","status='C'","where cdamage_index='$transfr_indx'");
						if($status==false)
						{
							pg_query($conn,"ROLLBACK");
						}
						else
						{
							pg_query($conn,"COMMIT");
							$sql_qry="select * from  godown.exgodown_receipt_d where xreceipt_index=$xreceipt_index";
					$reslt_q=pg_query($conn,$sql_qry);
					while($rows=pg_fetch_object($reslt_q))
					{
						$product_index=$rows->product_index;
						$product_id=$rows->product_id;
						$batch_id=trim($rows->batch_id);
						$expiry_date=$rows->expiry_date;
						$quantity=$rows->qty_received;
						$rate=$rows->rate;
						$dtype=getAfield($conn,"ptype","godown.exgodown_receipt_m","where  xreceipt_index=$xreceipt_index" );
						$pdt_xfrom=getAfield($conn,"xfrom","godown.exgodown_receipt_m","where  xreceipt_index=$xreceipt_index" );
						$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id' ");
						if($dtype=='D')
						{
							//if($pdt_xfrom=='Godown')
							$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","damaged=damaged+$quantity","where product_index='$product_index' and batch_id='$batch_id'");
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
							$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","banned=banned+$quantity","where product_index='$product_index' and batch_id='$batch_id'");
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
							$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","expired=expired+'$quantity'","where product_index='$product_index' and batch_id='$batch_id'");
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
							$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","pricerevision=pricerevision+'$quantity'","where product_index='$product_index' and batch_id='$batch_id'");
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
							$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","slowmoving=slowmoving+'$quantity'","where product_index='$product_index' and batch_id='$batch_id'");
							//else
							//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","slowmoving=slowmoving+$quantity","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$xfrom");
							if($updt_stk_gdnm==false)
							{
								$error=1;
								break;
							}
						}
						else
						if($dtype=='W')//withoutorder
						{
							//if($pdt_xfrom=='Godown')
							$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","withoutorder=withoutorder+'$quantity'","where product_index='$product_index' and batch_id='$batch_id'");
							//else
							//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","slowmoving=slowmoving+$quantity","where stock_godown_m_index='$stock_godown_m_index' and counter_index=$xfrom");
							if($updt_stk_gdnm==false)
							{
								$error=1;
								break;
							}
						}
						
						}
						print("<script>alert('Bad Stock Accepted'); window.parent.location.href='bad_stock_receipt.php';</script>");
						}
					}
					else
					{
						print("<script>alert('Bad Stock Accepting Failed');</script>");
					}
				
					
			}
			
		}
	
	
	
	
	//if(isset($_POST['butn_retransfer']))
	if(isset($_POST['butn_retransfer']))
	//if($_POST['butn_retransfer']=="Retrans")
	{	
	    $num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
		$recipt_num=isset($_POST["recipt_num"]) && $_POST["recipt_num"] ? test_input($_POST["recipt_num"]) : '';
		$date=isset($_POST["dated"]) && $_POST["dated"] ? test_input($_POST["dated"]) : '';
		$db_date=getdbdate($date);
		$transfr_indx=isset($_POST["transfrid"]) && $_POST["transfrid"] ? test_input($_POST["transfrid"]) : '0';
		if($transfr_indx)
		{
			 $transfer_id=getAfield($conn,"cdamage_id","counter.counter_damaged_stock_m","where cdamage_index='$transfr_indx'");
			 $ptype=getAfield($conn,"dtype","counter.counter_damaged_stock_m","where cdamage_index='$transfr_indx'");
		}
		$xfrom=isset($_POST["sel_from"]) && $_POST["sel_from"] ? test_input($_POST["sel_from"]) : '0';
		if($xfrom)
		{
			 $xfrom_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index='$xfrom'");
		}
		
		if($xfrom==1)
		{
		if($recipt_num && $date && $transfr_indx && $xfrom)
		{
		$chkrowexist=getAfield($conn,"status","godown.exgodown_receipt_m","where  status='R' and xreceipt_id='$recipt_num'");
		if($chkrowexist)
		{
		print("<script>alert('Already Transfered');</script>");
		$existchk=1;
		}
		else
		{
		$existchk=0;
		$app_status=7; // For Returned
		//$mesgmain=InsertQry($conn,"godown.exgodown_receipt_m","status","'R'");
		$updt_app_stat_bad=UpdateQry($conn,"godown.exgodown_receipt_m","status='R'","where xreceipt_id='$recipt_num'");
		$updt_app_stat_trans=UpdateQry($conn,"counter.counter_damaged_stock_m","status='R',app_status='$app_status'","where cdamage_index='$transfr_indx'");
		
		if($_POST['butn_retransfer']=="Retrans")
		{
		$val=1;
		$numrow=explode('~',$num_product);
		$rowcnt=count($numrow);
		
		for($k=1;$k<=$rowcnt;$k++)
		{
		$val=$k;
		$sel_producto=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
		//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
		$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
		if($prodct_index)
		$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
		$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
		$expiry_date=isset($_POST["txt_exp".$val]) && $_POST["txt_exp".$val] ? test_input($_POST["txt_exp".$val]) : '';
		$db_exp=getdbdate($expiry_date);
		$rate=isset($_POST["txt_cr".$val]) && $_POST["txt_cr".$val] ? test_input($_POST["txt_cr".$val]) : '';
		$qty_received=isset($_POST["txt_recived".$val]) && $_POST["txt_recived".$val] ? test_input($_POST["txt_recived".$val]) : '';
		$qty_issued=isset($_POST["txt_issued".$val]) && $_POST["txt_issued".$val] ? test_input($_POST["txt_issued".$val]) : '';
		
		if($prodct_index && $batch_id && $expiry_date && $qty_received>0)
		{
		/*if($qty_received==$qty_issued)
		{
		$xreceipt_index=getAfield($conn,"xreceipt_index","godown.exgodown_receipt_m","where xreceipt_id='$recipt_num'");
		}*/
		if($qty_received==$qty_issued)
		{
		/*if($ptype=='V')
		{
		$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
		//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
		
		}
		else if($ptype=='W')
		{
		$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
		//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
		}
		else*/
		 if($ptype=='D')
		{
		$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued,damaged=damaged-$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
		//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
		}
		else if($ptype=='B')
		{
		$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued,banned=banned-$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
		//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
		}
		else if($ptype=='E')
		{
		$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued,expired=expired-$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
		//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
		}
		else if($ptype=='P')
		{
		$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued,pricerevision=pricerevision-$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
		//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
		}
		else if ($ptype=='S')
		{
		$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued,slowmoving=slowmoving-$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
		//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
		}
		}
		}
		}
		}
		}
		}
		}
 
	else 
	{
	if($recipt_num && $date && $transfr_indx && $xfrom)
	{
	$chkrowexist=getAfield($conn,"status","godown.exgodown_receipt_m","where  status='R' and xreceipt_id='$recipt_num'");
	if($chkrowexist)
	{
	print("<script>alert('Already Transfered');</script>");
	$existchk=1;
	}
	else
	{
	$existchk=0;
	$app_status=7; // For Returned
	//$mesgmain=InsertQry($conn,"godown.exgodown_receipt_m","status","'R'");
	$updt_app_stat_bad=UpdateQry($conn,"godown.exgodown_receipt_m","status='R'","where xreceipt_id='$recipt_num'");
	$updt_app_stat_trans=UpdateQry($conn,"counter.counter_damaged_stock_m","status='R',app_status='$app_status'","where cdamage_index='$transfr_indx'");
	
	if($_POST['butn_retransfer']=="Retrans")
	{
	$val=1;
	$numrow=explode('~',$num_product);
	$rowcnt=count($numrow);
	
	for($k=1;$k<=$rowcnt;$k++)
	{
	$val=$k;
	$sel_producto=isset($_POST["txt_product".$val]) && $_POST["txt_product".$val] ? test_input($_POST["txt_product".$val]) : '';
	//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
	$prodct_index=isset($_POST["txt_product_code".$val]) && $_POST["txt_product_code".$val] ? test_input($_POST["txt_product_code".$val]) : '';
	if($prodct_index)
	$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
	$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
	$expiry_date=isset($_POST["txt_exp".$val]) && $_POST["txt_exp".$val] ? test_input($_POST["txt_exp".$val]) : '';
	$db_exp=getdbdate($expiry_date);
	$rate=isset($_POST["txt_cr".$val]) && $_POST["txt_cr".$val] ? test_input($_POST["txt_cr".$val]) : '';
	$qty_received=isset($_POST["txt_recived".$val]) && $_POST["txt_recived".$val] ? test_input($_POST["txt_recived".$val]) : '';
	$qty_issued=isset($_POST["txt_issued".$val]) && $_POST["txt_issued".$val] ? test_input($_POST["txt_issued".$val]) : '';
	
	if($prodct_index && $batch_id && $expiry_date && $qty_received>0)
	{
	/*if($qty_received==$qty_issued)
	{
	$xreceipt_index=getAfield($conn,"xreceipt_index","godown.exgodown_receipt_m","where xreceipt_id='$recipt_num'");
	}*/
	if($qty_received==$qty_issued)
	{
	$stock_godown_m_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$prodct_index' and batch_id='$batch_id' ");
	
/*	if($ptype=='V')
	{
	$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity+$qty_issued","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$xfrom'");
	//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
	//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
	}
	else if($ptype=='W')
	{
	$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity+$qty_issued","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$xfrom'");
	//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
	//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
	}
	else*/
	if($ptype=='D')
	{
	$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity+$qty_issued","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$xfrom'");
	$updt_stk_damage=UpdateQry($conn,"godown.stock_godown_m","damaged=damaged-$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
	//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued,damaged='$qty_issued'","where product_index='$prodct_index' and batch_id='$batch_id' ");
	//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
	}
	else if($ptype=='B')
	{
	$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity+$qty_issued","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$xfrom'");
	$updt_stk_damage=UpdateQry($conn,"godown.stock_godown_m","banned=banned-$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
	//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued,banned='$qty_issued'","where product_index='$prodct_index' and batch_id='$batch_id' ");
	//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
	}
	else if($ptype=='E')
	{
	$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity+$qty_issued","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$xfrom'");
	$updt_stk_damage=UpdateQry($conn,"godown.stock_godown_m","expired=expired-$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
	//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued,expired='$qty_issued'","where product_index='$prodct_index' and batch_id='$batch_id' ");
	//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
	}
	else if($ptype=='P')
	{
	$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity+$qty_issued","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$xfrom'");
	$updt_stk_damage=UpdateQry($conn,"godown.stock_godown_m","pricerevision=pricerevision-$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
	//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued,pricerevision='$qty_issued'","where product_index='$prodct_index' and batch_id='$batch_id' ");
	//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
	}
	else if ($ptype=='S')
	{
	$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity+$qty_issued","where stock_godown_m_index='$stock_godown_m_index' and counter_index='$xfrom'");
	$updt_stk_damage=UpdateQry($conn,"godown.stock_godown_m","slowmoving=slowmoving-$qty_issued","where product_index='$prodct_index' and batch_id='$batch_id' ");
	//$updt_stk_gdnm=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$qty_issued,slowmoving='$qty_issued'","where product_index='$prodct_index' and batch_id='$batch_id' ");
	//$qty=getAfield($conn,"quantity","godown.stock_godown_m","where product_index=$prodct_index and batch_id='$batch_id'");
	}
	}
	}
	}
	}
	}
	}
	}			 
			 
	 if($existchk==0)
	 {
		 if($updt_stk_gdnm==true)
			{
				/*print("<script>alert('Retransfered Successfully');</script>");*/
				print("<script>alert('Retransfered Successfully'); window.parent.location.href='bad_stock_receipt.php';</script>");
			}
		else
			{
			  print("<script>alert('Retransfered Successfully');</script>");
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
			window.parent.location.href='bad_stock_receipt.php';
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
					chk_vlu=document.getElementById('txt_recived'+valuel).value;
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
				alert("Please Enter Receipt Date");
				document.getElementById("dated").focus();
				return false;
			}
			else
			if(document.getElementById("sel_from").value==0)
			{
				alert("Please Select From");
				document.getElementById("sel_from").focus();
				return false;
			}
			else
			if(document.getElementById("transfrid").value==0)
			{
				alert("Please Select Transfer Id");
				document.getElementById("transfrid").focus();
				return false;
			}
			else
			if(!document.getElementById("txt_recived1").value)
			{
				alert("Please Input Received Qty");
				document.getElementById("txt_recived1").focus();
				return false;
			
			}
			else
			if(flag==1)
			{
				alert("Please Input All Received Qty");
				
				return false;
			}
			else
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
		function check_qty(val,id)
		{
		if(document.getElementById("txt_issued"+id).value < val)
		{
		alert("Received quantity must be less than or equal to issued quantity");
		document.getElementById("txt_recived"+id).value="";
		document.getElementById("txt_recived"+id).focus();
		return false;
		}
		else
		return true;
		}
		
		function goaction_office()
		{
			var xreceipt_index=document.getElementById("crecipt_index").value;
			
			window.open ('recipt_badstock_report.php?xreceipt_index='+xreceipt_index);
			
		}
		function goaction_word()
		{
			var xreceipt_index=document.getElementById("crecipt_index").value;
			
			window.open ('recipt_badstock_word.php?xreceipt_index='+xreceipt_index);
			
		}
		
		function calculate_amount(qtyty,id)
		{
			var rate=document.getElementById("txt_cr"+id).value;
			var amount=qtyty*rate;
			document.getElementById("txt_amout"+id).value=amount.toFixed(2);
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
				var totl1=document.getElementById("txt_amout1").value;
				
				for(var l=2;l<=len-1;l++)
				{
					var valuel=sp_vlu[l];
					var totl=document.getElementById("txt_amout"+valuel).value;
					if(totl)
					{
						totl = parseFloat(totl);
						sum= parseFloat(sum);
						sum=sum+totl;
					}
					//alert(sum);
				}
				if(totl1)
				{
					totl1 = parseFloat(totl1);
					sum=sum+totl1;
				}
				document.getElementById("txt_totl").value=sum.toFixed(2);
				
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
	<input type="hidden" name="crecipt_index" id="crecipt_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
	<input type="hidden" name="img_id" id="img_id" value="">
    <table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>BAD STOCK RECEIPT </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>BAD Stock receipt  Details</legend></td>
		 		 <td></td>
		  	</tr>
			<tr>
			  <td width="21%" align="left">&nbsp;</td>
			  <td width="18%" align="left" style="font-size:12px; font-weight:bold ">Receipt Id</td>
			  <td width="1%">:</td>
			  <td width="38%"><input type="text" name="recipt_num" id="recipt_num" value="<?php echo $rcpt_code ?>" class="txtboxmedium" maxlength="20" readonly="readonly"></td>
			  <td width="7%"></td>
			<td width="15%">
			</td>
		</tr>
		<tr>
			<td width="21%" align="left">&nbsp;</td>
			<td align="left" style="font-size:12px; font-weight:bold ">Receipt Date<span class="mandatory">*</span></td>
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
			<div id="status_div" style="display:none; ">
			<td width="7%"></td>
			<td width="15%"></td>
			</div>
		</tr>
		<tr>
			<td width="21%" align="left">&nbsp;</td>
			<td align="left" style="font-size:12px; font-weight:bold ">From<span class="mandatory">*</span></td>
			<td>:</td>
			<td><select name="sel_from" id="sel_from" class="combo_small" onChange="return ajaxpagemcpms('Load_transfrid');">
                <option value="0" selected>--Select--</option>
				<?php  LoadCombo($conn,"parameter.counter_m","counter_index","counter_id","","where status='C' or status='0' order by counter_id asc"); ?>
            </select></td>
			<td width="7%"></td>
			<td width="15%"></td>
			
		</tr>
		<tr>
			<td width="21%" align="left">&nbsp;</td>
			<td align="left" style="font-size:12px; font-weight:bold ">Transfer Id <span class="mandatory">*</span></td>
			<td>:</td>
			<td><select name="transfrid" id="transfrid" class="combo_small" onChange="return ajaxpagemcpms('Load_prdct_detail');">
                <option value="0" selected>--Select--</option>
            </select>
            </td>
			<td width="7%"></td>
			<td width="15%"></td>
			
		</tr>
		
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="101%" height="165">
			<tr>
				
		  		<td colspan="6" ><legend>Product Details</legend></td>
		 		 <td colspan="3"></td>
		  	</tr>
		<tr bgcolor="#CC9999">
			<th width="27%" align="center" class="tdtr1s">Product Name</th>
			<th width="11%" align="center" class="tdtr1s">Type</th>
			<th width="11%" align="center" class="tdtr1s">Company Id</th>
			<th width="19%" align="center" class="tdtr1s">Batch Id </th>
			<th width="20%" align="center" class="tdtr1s">Exp Date</th>
			<th width="11%" align="center" class="tdtr1s">CR </th>
			<th width="32%" align="center" class="tdtr1s">Issued</th>
			<th width="11%" align="center" class="tdtr1s">Received</th>
			<th width="11%" align="center" class="tdtr1s">Amount</th>
			
		</tr>
		<tr>
		<?php
		//echo $sup_index;
		?>
			<input type="hidden" name="txt_hid_id1" id="txt_hid_id1" value="">
			<td align="center"><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge1" readonly="readonly">
			<input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge1" readonly="readonly">
			<input type="hidden" name="txt_index1" id="txt_index1" value="" class="txtboxlarge1" readonly="readonly">
			</td>
			<td align="center"><input type="text" name="txt_type1" id="txt_type1" value="" class="txtboxavrg12" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_cmp1" id="txt_cmp1" value="" class="txtboxavrg12" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg12" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_exp1" id="txt_exp1" value="" class="txtboxavrg12" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_cr1" id="txt_cr1" value="" class="txtboxavrg12" maxlength="10" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_issued1" id="txt_issued1" value="" class="txtboxavrg12" maxlength="14" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_recived1" id="txt_recived1" value="" class="txtboxavrg12" maxlength="10" onKeyPress="return numeric(event);" onChange="check_qty(this.value,1)"; onBlur="return calculate_amount(this.value,1);"></td>
			<td align="center"><input type="text" name="txt_amout1" id="txt_amout1" value="" class="txtboxavrg12" maxlength="20" readonly="readonly"></td>
		</tr>
		<?php
		for($im=2;$im<=200;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="">
			<td align="center"><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge1" readonly="readonly">
			<input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge1" readonly="readonly">
			<input type="hidden" name="txt_index<?php echo $im ?>" id="txt_index<?php echo $im ?>" value="" class="txtboxlarge1" readonly="readonly">
			</td>
			<td align="center"><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="txtboxavrg12" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_cmp<?php echo $im ?>" id="txt_cmp<?php echo $im ?>" value="" class="txtboxavrg12" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="txtboxavrg12" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_exp<?php echo $im ?>" id="txt_exp<?php echo $im ?>" value="" class="txtboxavrg12" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_cr<?php echo $im ?>" id="txt_cr<?php echo $im ?>" value="" class="txtboxavrg12" maxlength="10" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_issued<?php echo $im ?>" id="txt_issued<?php echo $im ?>" value="" class="txtboxavrg12" maxlength="14" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_recived<?php echo $im ?>" id="txt_recived<?php echo $im ?>" value="" class="txtboxavrg12" maxlength="10" onKeyPress="return numeric(event);" onChange="check_qty(this.value,<?php echo $im ?>)"; onBlur="return calculate_amount(this.value,<?php echo $im ?>);"></td>
			<td align="center"><input type="text" name="txt_amout<?php echo $im ?>" id="txt_amout<?php echo $im ?>" value="" class="txtboxavrg12" maxlength="20" readonly="readonly"></td>
			
		</tr>
		<?php
		}
		?>
		<tr>
			<td width="27%" >&nbsp;</td>
			<td colspan="4" align="right">&nbsp;</td>
			<td width="11%">&nbsp;</td>
			<td width="32%" colspan="3">&nbsp;</td>
		</tr>
		<tr>
			<td width="27%" >&nbsp;</td>
			<td width="11%" ></td>
			<td width="11%" ></td>
			<td width="19%" ></td>
			<td width="20%" align="right">Total</td>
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
			<input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>> 
			<input type="button" name="butn_print_off" id="butn_print_off" class="button1m" value="Print" onClick="return goaction_office();" style="display:none;">
			<input type="submit" name="butn_retransfer" id="butn_retransfer" class="button1m" value="Retrans"  style="display:none;">
			<input type="button" name="butn_word_off" id="butn_word_off" class="button1m" value="Word" onClick="return goaction_word();" style="display:none;">
			<input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="1%" align="left"></td>
			<td width="1%">&nbsp;</td>
			
			
		</tr>
	  </table>
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="bad_stock_recipt_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="33%" >Receipt Id</th>
		<th width="27%" >Date</th>
		<th width="27%" >Type</th>
		<th width="24%" >Transfer Id</th>
		<th width="24%" >From</th>
		<th width="16%">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="33%" >Receipt Id</th>
		<th width="27%" >Date</th>
		<th width="27%" >Type</th>
		<th width="24%" >Transfer Id</th>
		<th width="24%" >From</th>
		<th width="16%">Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#bad_stock_recipt_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 5 }],
					"sAjaxSource": "bad_stock_recipt_grid.php"
				});
				
		  		$('#bad_stock_recipt_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#bad_stock_recipt_grid tbody,tfoot').css(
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