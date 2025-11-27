<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../MainCash/daily_expense_ajax.js");
	include("../Counter/edit_color_change.js");
	$conn=dbconnect();
	$today=date("Y-m-d H:i:s");
	$curnt_date=date('d/m/Y');
	$cur_userid=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role'];
	if($_REQUEST['pstr'])
	{
    $encripted_menuidies=$_REQUEST['pstr'];
	$_SESSION['menuidrcpt']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuidrcpt'];
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update 
	$refno = getRefno($conn);
	  $type=isset($_POST["cmb_type"]) && $_POST["cmb_type"] ? test_input($_POST["cmb_type"]) : '';
	  $chk_type=isset($_POST["cmb_chk_type"]) && $_POST["cmb_chk_type"] ? $_POST["cmb_chk_type"] : '';
	  //$chk_type=isset($_POST["chk_status"]) && $_POST["chk_status"] ? test_input($_POST["chk_status"]) : '';
	//$chk_type=isset($_POST["cmb_chk_type"]) && $_POST["cmb_chk_type"] ? test_input($_POST["cmb_chk_type"]) : '';
	$scheme = isset($_POST['sel_scheme']) && $_POST['sel_scheme'] ?test_input($_POST['sel_scheme']) :0;
	$edate=isset($_POST["txt_date"]) && $_POST["txt_date"] ?test_input($_POST["txt_date"]) : $curnt_date;
	if($edate) $edate=getdbdate($edate);
		$prevdate=isset($_POST["prevdate"]) && $_POST["prevdate"] ?test_input($_POST["prevdate"]) : $curnt_date;
	    if($prevdate) $prevdate=getdbdate($prevdate);

	    //$prevdate=isset($_POST["prevdate"]) && $_POST["prevdate"] ?getdbdate( test_input($_POST["prevdate"])) : '0';
        /*$curnt_date1=date('Y-m-d');
		 $date1=date_create($edate);
         $date2=date_create($curnt_date1);
         $diff=date_diff($date1,$date2);
         $diff=$diff->format("%R%a days");
		     //$diff<3 || $diff>(-3)
			 
		 $curnt_date1=date('Y-m-d');
		 $date1=date_create($prevdate);
         $date2=date_create($curnt_date1);
         $diff1=date_diff($date1,$date2);
         $diff1=$diff1->format("%R%a days");*/
           //$diff<3 || $diff>(-3)
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$cur_userid."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	$particulars=isset($_POST["part_txt"]) && $_POST["part_txt"] ? test_input($_POST["part_txt"]) : '';
	$amount=isset($_POST["txt_amount"]) && $_POST["txt_amount"] ? test_input($_POST["txt_amount"]) : '0';
	$remarks=isset($_POST["remark_txt"]) && $_POST["remark_txt"] ? test_input($_POST["remark_txt"]) : '';
	$receipt_index=isset($_POST["txt_receipt_index"]) && $_POST["txt_receipt_index"] ? test_input($_POST["txt_receipt_index"]) : '';
	$ref_no=isset($_POST["ref_no"]) && $_POST["ref_no"] ? test_input($_POST["ref_no"]) : '';
	$beg_wrk="BEGIN WORK";
	$ret_wrk="ROLLBACK WORK";
	$com_wrk="COMMIT WORK";
	if(isset($_POST['butn_save']) && $_POST['butn_save']=="Save"   )
	{ 
	//$chk_type=isset($_POST["cmb_chk_type"]) && $_POST["cmb_chk_type"] ? test_input($_POST["cmb_chk_type"]) : '';
	pg_query($conn,$beg_wrk);
	 //if($diff<3)     //$diff<3 || $diff>(-3)
	// { 
					$activityflag=2;
					$activity_table_name='accounts.daily_receipt_d';
					$activity_table_index1=getmaximumvalue('receipt_index',$activity_table_name,'');
					$activity_table_index=$activity_table_index1-1;
					$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);   
		if($type==Cash)
		{
					$mesgmain=InsertQry($conn,"accounts.daily_receipt_d","rdate,rtype,amount,particulars,remarks,refno,ledger,userid,created,status","'$edate','$type','$amount','$particulars','$remarks','$ref_no','Main','$cur_userid','$today','Cleared'");
                    if($mesgmain==true && $activityqry==1)
					{
					
					   
					  $sel_row="select * from accounts.opening_balance where c_date='$edate' ";
					  $res_row=pg_query($conn,$sel_row);
					  $rowscount = pg_num_rows($res_row);//select the number of rows
						  if($rowscount<1)
						  {
								 $closing_bal=0;$opening_bal=0;$exp_tot_amount=0;$sales_tot_amount=0;
								 $cash_recp_amount=$amount;
								 
								$date = new DateTime($edate);
								$date->modify('-1 day');
								$prevedate=$date->format('Y-m-d');	
								
								 $sel_closing_row="select closing_bal from accounts.opening_balance where c_date='$prevedate' ";
								 $res_closing_row=pg_query($conn,$sel_closing_row);
								 $res_closing_row1=pg_fetch_object($res_closing_row);
								 $prev_closing_bal=$res_closing_row1->closing_bal;
								 if($prev_closing_bal>0)
								 {$opening_bal=$prev_closing_bal;}
								 else
								 {$opening_bal=0;}
								 
								 $closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-($exp_tot_amount);
								 
							$insertopen=InsertQry($conn,"accounts.opening_balance","c_date,sales_tot_amount,exp_tot_amount,cash_recp_amount,closing_bal","'$edate','$sales_tot_amount','$exp_tot_amount','$cash_recp_amount','$closing_bal' ");
						  }
						  else
						  {
							   while($row=pg_fetch_object($res_row))
								{
										$c_date=$row->c_date;
										$opening_index=$row->opening_index;
										
										$sales_tot_amount=$row->sales_tot_amount;
										if($sales_tot_amount>0)
										{
										 $sales_tot_amount=$sales_tot_amount;
										}
										else
										{
										$sales_tot_amount=0;
										}
			
										$exp_tot_amount=$row->exp_tot_amount;
										if($exp_tot_amount>0)
										{
										 $exp_tot_amount=$exp_tot_amount;
										}
										else
										{
										$exp_tot_amount=0;
										}
										
										$new_cash_recp_amount=$row->cash_recp_amount;
										if($new_cash_recp_amount>0)
										{
										 $cash_recp_amount=$new_cash_recp_amount+$amount;
										}
										else
										{
										$cash_recp_amount=$amount;
										}
								}
								
								 $date = new DateTime($edate);
								 $date->modify('-1 day');
								 $prevedate=$date->format('Y-m-d');	
										
								 $sel_closing_row="select closing_bal from accounts.opening_balance where c_date='$prevedate' ";
								 $res_closing_row=pg_query($conn,$sel_closing_row);
								 $res_closing_row1=pg_fetch_object($res_closing_row);
								 $prev_closing_bal=$res_closing_row1->closing_bal;
						 
								 $opening_bal=$prev_closing_bal;
								 $closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-($exp_tot_amount);
								 
							$FieldValList="c_date='$edate', sales_tot_amount='$sales_tot_amount',exp_tot_amount='$exp_tot_amount',cash_recp_amount='$cash_recp_amount',closing_bal='$closing_bal' ";
							$updateopen=UpdateQry($conn,"accounts.opening_balance",$FieldValList,"WHERE opening_index='$opening_index'");
					  }
		  
		
						pg_query($conn,$com_wrk);
						print("<script>alert(' Added Sucessfully');window.parent.location.href='dailyreceipt.php';</script>");
					}
	                else
					{
					 pg_query($conn,$ret_wrk);
					 print("<script>alert('Adding Failed');</script>");
					}
		}
		else if($type==Cheque || $type==Rtgs || $type==Neft)
		{
					//$mesgmain=InsertQry($conn,"accounts.daily_receipt_d","rdate,rtype,amount,particulars,remarks,refno,ledger,userid,created,status,scheme_id","'$edate','$type','$amount','$particulars','$remarks','$ref_no','Main','$cur_userid','$today','$chk_type',$scheme");
					$mesgmain=InsertQry($conn,"accounts.daily_receipt_d","rdate,rtype,amount,particulars,remarks,refno,ledger,userid,created,status,scheme_id","'$edate','$type','$amount','$particulars','$remarks','$ref_no','Main','$cur_userid','$today','$chk_type',$scheme");
                    if($mesgmain==true  && $activityqry==1)
					{
					    
					  $sel_row="select * from accounts.opening_balance where c_date='$edate' ";
					  $res_row=pg_query($conn,$sel_row);
					  $rowscount = pg_num_rows($res_row);//select the number of rows
						  if($rowscount<1)
						  {
								 $closing_bal=0;$opening_bal=0;$exp_tot_amount=0;$sales_tot_amount=0;
								 
								$date = new DateTime($edate);
								$date->modify('-1 day');
								$prevedate=$date->format('Y-m-d');	
								
								 $sel_closing_row="select closing_bal from accounts.opening_balance where c_date='$prevedate' ";
								 $res_closing_row=pg_query($conn,$sel_closing_row);
								 $res_closing_row1=pg_fetch_object($res_closing_row);
								 $prev_closing_bal=$res_closing_row1->closing_bal;
								 if($prev_closing_bal>0)
								 {$opening_bal=$prev_closing_bal;}
								 else
								 {$opening_bal=0;}
								 
								
								
								if($chk_type=='pending' ) 
								{
								 
								     $cash_recp_amount=$amount;
									$closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-($exp_tot_amount);
									// $closing_bal= $closing_bal1-
									//$closing_bal1=$closing_bal1+$closing_bal1;
									$insertopen=InsertQry($conn,"accounts.opening_balance","c_date,sales_tot_amount,cash_recp_amount,closing_bal","'$edate','$sales_tot_amount','$cash_recp_amount','$closing_bal' ");
						  		}
								if($chk_type=='Cleared' )
								{
								      $exp_tot_amount=$amount;
									  $closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-($exp_tot_amount);
									$insertopen=InsertQry($conn,"accounts.opening_balance","c_date,sales_tot_amount,exp_tot_amount,closing_bal","'$edate','$sales_tot_amount','$exp_tot_amount','$closing_bal' ");
								}
						  }
						  
						  else
						  {
							   while($row=pg_fetch_object($res_row))
								{
										$c_date=$row->c_date;
										$opening_index=$row->opening_index;
										
										$sales_tot_amount=$row->sales_tot_amount;
										if($sales_tot_amount>0)
										{
										 $sales_tot_amount=$sales_tot_amount;
										}
										else
										{
										$sales_tot_amount=0;
										}
										
										$new_exp_tot_amount=$row->exp_tot_amount;  
										/*if($exp_tot_amount>0)
										{
										 $exp_tot_amount=$exp_tot_amount+$amount;
										}
										else
										{
										$exp_tot_amount=$amount;
										}*/
										
										$new_cash_recp_amount=$row->cash_recp_amount;
										/*if($new_cash_recp_amount>0)
										{
										 $cash_recp_amount=$new_cash_recp_amount+$amount;
										}
										else
										{
										$cash_recp_amount=$amount;
										}*/
			
										
										
										
								}
								
								 $date = new DateTime($edate);
								 $date->modify('-1 day');
								 $prevedate=$date->format('Y-m-d');	
										
								 $sel_closing_row="select closing_bal from accounts.opening_balance where c_date='$prevedate' ";
								 $res_closing_row=pg_query($conn,$sel_closing_row);
								 $res_closing_row1=pg_fetch_object($res_closing_row);
								 $prev_closing_bal=$res_closing_row1->closing_bal;
						 
								 $opening_bal=$prev_closing_bal;
								 
								  if($chk_type=='pending') 
						  		 {			
								$cash_recp_amount=$new_cash_recp_amount+$amount;
						        $closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-$new_exp_tot_amount;
							//echo"2...................". $clear_rec= getAfield($conn,"sum(amount)","accounts.daily_receipt_d"," where rdate='$edate' and status='pending'  and rtype='Cheque'  ");
						   				//$closing_bal=$closing_bal1+$clear_rec;
										
								   	$FieldValList="c_date='$edate', sales_tot_amount='$sales_tot_amount',cash_recp_amount='$cash_recp_amount',closing_bal='$closing_bal' ";
									$updateopen=UpdateQry($conn,"accounts.opening_balance",$FieldValList,"WHERE opening_index='$opening_index'");
						   		}
								
								
							if($chk_type=='Cleared') 
								{		
								   $exp_tot_amount=$new_exp_tot_amount+$amount;
								   $closing_bal=($opening_bal+$sales_tot_amount+$new_cash_recp_amount)-$exp_tot_amount;
								    //echo "2.............". $clear_exp= getAfield($conn,"sum(amount)","accounts.daily_receipt_d"," where rdate='$edate' and status='Cleared' and rtype='Cheque' ");
									//$closing_bal=$closing_bal1-$clear_exp;
								   	$FieldValList="c_date='$edate', sales_tot_amount='$sales_tot_amount',exp_tot_amount='$exp_tot_amount',closing_bal='$closing_bal' ";
									$updateopen=UpdateQry($conn,"accounts.opening_balance",$FieldValList,"WHERE opening_index='$opening_index'");
								}
						  
					  }
					
						pg_query($conn,$com_wrk);
						print("<script>alert(' Added Sucessfully');window.parent.location.href='dailyreceipt.php';</script>");
					}
	                else
					{
					 pg_query($conn,$ret_wrk);
					 print("<script>alert('Adding Failed');</script>");
					}
		}
	 /*}
	 else
	 {
	   		    print("<script>alert('Cant save check the date');</script>");
	 }*/
	}
	else if($_POST['butn_save']=="Update")
	{
	  // if($diff1<3)     //$diff<3 || $diff>(-3)
		// {
		 $receipt_index=$_POST['txt_receipt_index'];
		 pg_query($conn,$beg_wrk);
		 			$activityflag=3;
					$activity_table_name='accounts.daily_receipt_d';
					$activity_table_index1=getmaximumvalue('receipt_index',$activity_table_name,'');
					$activity_table_index=$activity_table_index1-1;
					$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks); 
		if($type==Cash)
		{
					$mesgmain=UpdateQry($conn,"accounts.daily_receipt_d","rdate='$edate',rtype='$type',amount='$amount',particulars='$particulars',remarks='$remarks',status='Cleared',scheme_id='$scheme'","where receipt_index='$receipt_index'");
                    if($mesgmain==true  && $activityqry==1)
					{
						pg_query($conn,$com_wrk);
						
						 $sel_recp_row="select sum(amount) as tot_amount from accounts.daily_receipt_d where rdate='$edate' and status='Cleared'  and rtype='Cash' ";
						 $res_recp_row=pg_query($conn,$sel_recp_row);
						 $res_recp_row1=pg_fetch_object($res_recp_row);
						 $cash_recp_amount=$res_recp_row1->tot_amount;
						 
						 $cash_recp_amount1=getAfield($conn,"sum(amount)","accounts.daily_receipt_d"," where rdate='$edate' and status='pending'  and rtype='Cheque'  ");
						
						 $cash_recp_amount=$cash_recp_amount1+$cash_recp_amount;
						  
						$sel_row="select * from accounts.opening_balance where c_date='$edate' ";
					 	 $res_row=pg_query($conn,$sel_row);
					     $rowscount = pg_num_rows($res_row);//select the number of rows
						  if($rowscount>=1)
						  {
								while($row=pg_fetch_object($res_row))
								{
										$c_date=$row->c_date;
										$opening_index=$row->opening_index;
										
										$sales_tot_amount=$row->sales_tot_amount;
										if($sales_tot_amount>0)
										{
										 $sales_tot_amount=$sales_tot_amount;
										}
										else
										{
										$sales_tot_amount=0;
										}
			
										$exp_tot_amount=$row->exp_tot_amount;
										if($exp_tot_amount>0)
										{
										 $exp_tot_amount=$exp_tot_amount;
										}
										else
										{
										$exp_tot_amount=0;
										}
										
										if($cash_recp_amount>0)
										{
										 $cash_recp_amount=$cash_recp_amount;
										}
										else
										{
										$cash_recp_amount=0;
										}
										
								}
								
								 $date = new DateTime($edate);
								 $date->modify('-1 day');
								 $prevedate=$date->format('Y-m-d');	
						
								 $sel_closing_row="select closing_bal from accounts.opening_balance where c_date='$prevedate' ";
								 $res_closing_row=pg_query($conn,$sel_closing_row);
								 $res_closing_row1=pg_fetch_object($res_closing_row);
								 $prev_closing_bal=$res_closing_row1->closing_bal;
						 
								 $opening_bal=$prev_closing_bal;
								 $closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-($exp_tot_amount);
							     $FieldValList="c_date='$edate', sales_tot_amount='$sales_tot_amount',exp_tot_amount='$exp_tot_amount',cash_recp_amount='$cash_recp_amount',closing_bal='$closing_bal' ";
							     $updateopen=UpdateQry($conn,"accounts.opening_balance",$FieldValList,"WHERE opening_index='$opening_index'");
							  
						  }
							   

						print("<script>alert('Updated Sucessfully');window.parent.location.href='dailyreceipt.php';</script>");
					}
	                else
					{
					 pg_query($conn,$ret_wrk);
					 print("<script>alert('Updating Failed');</script>");
					}
		 }
		else if($type==Cheque || $type==Rtgs || $type==Neft)
		{
					$mesgmain=UpdateQry($conn,"accounts.daily_receipt_d","rdate='$edate',rtype='$type',amount='$amount',particulars='$particulars',remarks='$remarks',status='$chk_type',scheme_id=$scheme","where receipt_index='$receipt_index'");
					if($mesgmain==true  && $activityqry==1)
					{
					 
					     /*$sel_recp_row="select sum(amount) as tot_amount from accounts.daily_receipt_d where rdate='$edate' and status='Cleared'  and rtype='Cash' ";
						 $res_recp_row=pg_query($conn,$sel_recp_row);
						 $res_recp_row1=pg_fetch_object($res_recp_row);
						 $cash_recp_amount=$res_recp_row1->tot_amount;
						 
						 $cash_recp_amount1=getAfield($conn,"sum(amount)","accounts.daily_receipt_d"," where rdate='$edate' and status='pending'  and rtype='Cheque'  ");
						
						 $cash_recp_amount=$cash_recp_amount1+$cash_recp_amount;*/
						 
						 
						 
						$sel_row="select * from accounts.opening_balance where c_date='$edate' ";
					 	 $res_row=pg_query($conn,$sel_row);
					     $rowscount = pg_num_rows($res_row);//select the number of rows
						  if($rowscount>=1)
						  {
								while($row=pg_fetch_object($res_row))
								{
										$c_date=$row->c_date;
										$opening_index=$row->opening_index;
										
										$sales_tot_amount=$row->sales_tot_amount;
										if($sales_tot_amount>0)
										{
										 $sales_tot_amount=$sales_tot_amount;
										}
										else
										{
										$sales_tot_amount=0;
										}
			
										$exp_tot_amount=$row->exp_tot_amount;
										if($exp_tot_amount>0)
										{
										 $exp_tot_amount=$exp_tot_amount;
										}
										else
										{
										$exp_tot_amount=0;
										}
										
										$cash_recp_amount=$row->cash_recp_amount;
										if($cash_recp_amount>0)
										{
										 $cash_recp_amount=$cash_recp_amount;
										}
										else
										{
										$cash_recp_amount=0;
										}
										
								}
								
								 $date = new DateTime($edate);
								 $date->modify('-1 day');
								 $prevedate=$date->format('Y-m-d');	
						
								 $sel_closing_row="select closing_bal from accounts.opening_balance where c_date='$prevedate' ";
								 $res_closing_row=pg_query($conn,$sel_closing_row);
								 $res_closing_row1=pg_fetch_object($res_closing_row);
								 $prev_closing_bal=$res_closing_row1->closing_bal;
						 
								 $opening_bal=$prev_closing_bal;
								 //$closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-($exp_tot_amount);
								 
								   if($chk_type=='pending') 
						  		   {			
								   
								     $sel_recp_row="select sum(amount) as tot_amount from accounts.daily_receipt_d where rdate='$edate' and status='Cleared'  and rtype='Cash' ";
									 $res_recp_row=pg_query($conn,$sel_recp_row);
									 $res_recp_row1=pg_fetch_object($res_recp_row);
									 $cash_recp_amount=$res_recp_row1->tot_amount;
									 
									 $cash_recp_amount1=getAfield($conn,"sum(amount)","accounts.daily_receipt_d"," where rdate='$edate' and status='pending'  and rtype='Cheque'  ");
									
									 $cash_recp_amount=$cash_recp_amount1+$cash_recp_amount;
						 
								   
									$closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-$exp_tot_amount;
										
								   	$FieldValList="c_date='$edate', sales_tot_amount='$sales_tot_amount',cash_recp_amount='$cash_recp_amount',closing_bal='$closing_bal' ";
									$updateopen=UpdateQry($conn,"accounts.opening_balance",$FieldValList,"WHERE opening_index='$opening_index'");
						   		   }
								   
								   if($chk_type=='Cleared') 
									{		
									    $exp_tot_amount1=getAfield($conn,"sum(amount)","accounts.daily_expense_d"," where edate='$edate' ");
										
									    $exp_tot_amount2=getAfield($conn,"sum(amount)","accounts.daily_receipt_d"," where rdate='$edate' and status='Cleared'  and rtype='Cheque'  ");
										 
										$cash_recp_amount1=getAfield($conn,"sum(amount)","accounts.daily_receipt_d"," where rdate='$edate' and status='Cleared'  and rtype='Cash' ");
										
										$cash_recp_amount2=getAfield($conn,"sum(amount)","accounts.daily_receipt_d"," where rdate='$edate' and status='pending'  and rtype='Cheque'  ");
										
										$exp_tot_amount=$exp_tot_amount1+$exp_tot_amount2;
										
										$cash_recp_amount=$cash_recp_amount1+$cash_recp_amount2;
										
									    $closing_bal=($opening_bal+$sales_tot_amount+$cash_recp_amount)-$exp_tot_amount;

										$FieldValList="c_date='$edate', sales_tot_amount='$sales_tot_amount',exp_tot_amount='$exp_tot_amount',cash_recp_amount='$cash_recp_amount',closing_bal='$closing_bal' ";
										$updateopen=UpdateQry($conn,"accounts.opening_balance",$FieldValList,"WHERE opening_index='$opening_index'");
								  }
								
								 
						  }
					
					
					
						pg_query($conn,$com_wrk);
						print("<script>alert('Updated Sucessfully');window.parent.location.href='dailyreceipt.php';</script>");
					}
					else
					{
					 pg_query($conn,$ret_wrk);
					 print("<script>alert('Updating Failed');</script>");
					}
		}
	/*}
	else
	{
	   		    print("<script>alert('Cant Update check the date');</script>");
	}*/
}
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<script>
		function resetall()
		{
			window.parent.location.href='dailyreceipt.php';
		}

		function fullvalid(btnid)
		{
		  var btnvlue=document.getElementById(btnid).value;
		  if(!document.getElementById("txt_date").value)
			{
				alert("Please select date");
				document.getElementById("txt_date").focus();
				return false;
			}
			
		   else if(document.getElementById("cmb_type").value==0)
			{
				alert("Please Select a Type");
				document.getElementById("cmb_type").focus();
				return false;
			}
			
			else if(document.getElementById("cmb_type").value=='Cheque'  && document.getElementById("cmb_chk_type").value==0 )
			{
			 	alert("Please Select cheque Type");
				document.getElementById("cmb_chk_type").focus();
			}
			
			else if(document.getElementById("cmb_type").value=='Cheque'  && document.getElementById("sel_scheme").value==0 )
			{
			 	alert("Please Select Scheme");
				document.getElementById("sel_scheme").focus();
			}
			/*else if(document.getElementById("cmb_type").value=='Cheque' && document.getElementById("cmb_chk_type").value==0)
			{ alert("1");
				alert("Please Select cheque Type");
				document.getElementById("cmb_chk_type").focus();
				return false;
			}
			else if(document.getElementById("cmb_chk_type").value!=0 && document.getElementById("sel_scheme").value==0)
			{ alert("2");
				alert("Please Select Scheme");
				document.getElementById("sel_scheme").focus();
				return false;
			}*/
			else if(!document.getElementById("txt_amount").value.trim())
			{
				alert("Please Enter a Amount");
				document.getElementById("txt_amount").focus();
				return false;
			}
			
			else if(!document.getElementById("part_txt").value.trim())
			{
				alert("Please Enter Particulars");
				document.getElementById("part_txt").focus();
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
		
		function checktype(typeval)
					{
					if(typeval=='Cash')
					{
					document.getElementById('cmb_chk_type').disabled=true;
					document.getElementById('sel_scheme').value=0;
					document.getElementById('sel_scheme').disabled=true;
					document.getElementById('part_txt').focus();
					}
					
					if(typeval=='Cheque' || typeval=='Rtgs' || typeval=='Neft')
					{ 
					// alert(typeval);
					//alert(document.frm.chk_status.value);
					document.getElementById('cmb_chk_type').disabled=false;
					 document.getElementById('sel_scheme').disabled=false;
					document.getElementById('cmb_chk_type').focus();
					}
					}
					
					
		    /*function schemetype(chktypeval)	
		           {
				   
				     //alert(chktypeval);
					 var status=document.frm.chk_status.value=chktypeval;
					 //alert(status);
					 //alert(document.frm.chk_status.value);
				   
				  if(chktypeval=='pending' || chktypeval=='cancelled' || chktypeval=='Cleared' )
					  {
					   document.getElementById('sel_scheme').disabled=false;
					   document.getElementById('sel_scheme').focus();
					  }
					  else 
					  {
					   document.getElementById('sel_scheme').disabled=true;
					   document.getElementById('part_txt').focus();
					  }
				   }*/
					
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
		/*function go_print()
			{
					var receipt_index=document.getElementById("txt_receipt_index").value;
					if(receipt_index)
					window.open ('daily_receipt_pdf.php?receipt_index='+receipt_index);
			}
		*/
	</script>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	</style>
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
</head>
<body>
<?php
	MasterPageHeader("../");
	?>
	<br><br><br><br>
	<form id="frm" name="frm" method="post" action="<?php //echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" >
	
		<input type="hidden" name="txtcurdate" id="txtcurdate" value="<?php  print($curnt_date);?>">
	<input type="hidden" name="txt_receipt_index" id="txt_receipt_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="prevdate" id="prevdate" value=""><input type="hidden" name="img_id" id="img_id" value="">
	<?php
if($flagfunc)
{
?>

			<table width="89%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
			<tr class="headerrow">
			<td align="center"><b>Cash/Cheque  Details </b></td>
			</tr>
			<tr>
			<td > <fieldset  class="fieldsetnew" >
			<table width="1080" height="224" >
			<tr>
			<td colspan="6" ><legend>Cash/Cheque Details</legend> </td>
			</tr>
			<tr>
			<td width="56" align="left">Ref. No.</td>
			<td width="3">:</td>
			<td width="214" ><input type="text" name="ref_no" id="ref_no" value="<?php echo $refno;?>" class="txtboxreadonly"  readonly="true"></td>
			
			</tr>
			
			<tr>
			<td width="56" align="left"> Type <span class="mandatory">*</span></td>
			<td width="3" >:</td>
			<td width="214" ><select name="cmb_type" id="cmb_type" class="combo_small" onChange="checktype(this.value);">
			<option value="0">--Select Type --</option>
			<option value="Cash">Cash</option>
			<option value="Cheque">Cheque</option>
			<option value="Rtgs">Rtgs</option>
			<option value="Neft">Neft</option>
			</select></td>
			<td width="68" align="left">Cheque Type <span class="mandatory">*</span></td>
			<td width="3" >:</td>
			<td width="664" ><select name="cmb_chk_type" id="cmb_chk_type" class="combo_small"  onChange="schemetype(this.value);">
			
			<option value="0">--Select Type --</option>
			<option value="pending">pending</option>
			<option value="cancelled">cancelled</option>
			<option value="Cleared">Cleared</option>
			</select>		<input type="hidden" id="chk_status" value=""></input>	
              <td width="68" align="left"><span class="error"></span></td>
                      <td >&nbsp;
			</td>
			</tr>
			
			<tr>
			<td width="56" align="left">Scheme <span class="mandatory">*</span></td>
			<td width="3">:</td>
			 <td ><select name="sel_scheme" id="sel_scheme"><option value="0" selected>--Select--</option>
					<?php
						//LoadCombo($conn,"parameter.lp_customer_m","customer_index","cname","","","where cname like '%MCH%' or cname like '%SAT%'"); 
						LoadCombo($conn,"parameter.lp_customer_m","customer_index","cname","","","where customer_index is not null "); 
					?>
					</select></td>
			</tr>
			
			
			
			<tr>
			<td height="40"  align="left">Date <span class="mandatory">*</span></td>
			<td >:</td>
			<td ><input type="text" name="txt_date" id="txt_date"  class="textboxsmall1" onKeyPress="return numeric(event);" onChange="checkDate(this),cmpdates(this, document.frm.txtcurdate.value);"  value="<?php echo $curnt_date; ?>"  autofocus="autofocus" maxlength="10">
			<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="call"/>
			<script type="text/javascript">
			Calendar.setup({
			inputField : "txt_date",
			ifFormat : "%d/%m/%Y",
			button : "call"
			}); 
			</script></td>
			<td  align="left">Particulars <span class="mandatory">*</span></td>
			<td >:</td>
			<td ><textarea name="part_txt" id="part_txt" maxlength="50" cols="30" rows="3"></textarea></td>
			</tr>
			<tr>
			<td  align="left">Amount <span class="mandatory">*</span></td>
			<td >:</td>
			<td ><input type="text" name="txt_amount" id="txt_amount" value=""  class="txtbox" onpaste="return false" onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id);"  maxlength="10"></td>
			<td  align="left"> Remarks </td>
			<td >:</td>
			<td ><textarea name="remark_txt" id="remark_txt" maxlength="50" cols="30" rows="3"></textarea></td>
			</tr>
			<tr>
			<td>&nbsp;</td>
			<td></td>
			<td align="right"><input type="submit" name="butn_save" id="butn_save" value="Save" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> onClick="return fullvalid(this.id);"/>
			<!--	<input type="button" name="btn_print" id="btn_print" value="Print" onClick="go_print();" style="display:none "/></td>-->
			<td align="left"><input type="reset" name="butn_clear" id="butn_clear" class="button1m"value="Clear" onClick="return resetall();"/></td>
			<td>&nbsp;</td>
			<td >&nbsp;</td>
			</tr>
			</table>
			</fieldset>
			</td>
			</tr>
			</table>
			</form>
			<table width="90%" align="center">
			<tr>
			<td ><table id="dailyreceipt_grid" class="display compact"  cellspacing="0" width="100%" >
			<thead>
			<tr >
			<th width="15%" align="left">Ref. Number</th>
			<th width="11%" align="left">Type</th>
			<th width="11%" align="left">Status</th>
			<th width="11%" align="left">Scheme</th>
			<th width="12%" align="left">Amount</th>
			<th width="16%" align="left">Particulars </th>
			<th width="10%" align="left">Date</th>
			<th width="26%" align="left">Remarks</th>
			<th width="10%" align="left">Edit</th>
			</tr>
			</thead>
			<tfoot>
			<tr>
			<th align="left">Ref. Number</th>
			<th align="left">Type</th>
			<th width="11%" align="left">Status</th>
			<th width="11%" align="left">Scheme</th>
			<th align="left">Amount</th>
			<th align="left">Particulars</th>
			<th align="left">Date</th>
			<th align="left">Remarks</th>
			<th align="left">Edit</th>
			</tr>
			</tfoot>
			</table></td>
			</tr>
		
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#dailyreceipt_grid').DataTable({
					 "order": [ 8, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 8 }],
					"sAjaxSource": "dailyreceipt_grid.php"
				});
				
		  		$('#dailyreceipt_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#dailyreceipt_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
		});
		
		</script></table>
		<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
	
</body>
</html>
<?php 
function getRefno($conn)
{
    //echo $type;
		$rslt=pg_query($conn,"select max(receipt_index) as repindx from accounts.daily_receipt_d");
		$myRow=pg_fetch_object($rslt);
		$rep_indx=$myRow->repindx;
		if($rep_indx)
		{
			$nxtid=$rep_indx+1;
			$nxt_rep_id='RCT/'.$nxtid;
		}
		else
		{
			$nxtid=1;
			$nxt_rep_id='RCT/'.$nxtid;
		}
		return($nxt_rep_id);
	}
?>