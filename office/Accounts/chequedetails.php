<?php
 if(!isset($_SESSION))  session_start();
 include("../Functions/commonfns.php");
 include("../js/snccjsfns.js");
 include("../System/headermaster.php");
 include("../Accounts/mcpmscheque.js");
 include("../Accounts/mcpmsajaxaccounts.js");
 include("../Counter/edit_color_change.js");

//echo"test=".$_SERVER["PHP_SELF"];
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$today = date("Y-m-d H:i:s");
	$curnt_datedb=date('Y-m-d');
	$cur_userid=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role']; 
/*	if($_REQUEST['pstr'])
	{
       $encripted_menuidies=$_REQUEST['pstr'];
	   $_SESSION['menuid']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuid'];*/
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_chequeissue'];
	$_SESSION['pster_chequeissue']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
    $approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$cur_userid."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc; 
  //To get next employee id 
 /*************************************************************************/
 function getnextrefid($conn)
	{
	
	$counter_id=getAfield($conn,"refno","accounts.cheque_m","order by to_number(refno,'9999999999999999999999999') desc limit 1");
	$id=explode("/", $counter_id);
	$nxtid=$id[1]+1;
	$nxt_isu_id='PAY/'.$nxtid;
	return($nxt_isu_id);
	}
	
$nextid=getnextrefid($conn);
/********************************************/
   if($_SERVER["REQUEST_METHOD"]=="POST")
   {
	$beg_wrk="BEGIN WORK";
	$ret_wrk="ROLLBACK WORK";
	$com_wrk="COMMIT WORK";
 /*************************************************************************/
	
	$ref_no=isset($_POST["ref_num"]) && $_POST["ref_num"] ? test_input($_POST["ref_num"]) : '0';
	
	$issue_date=isset($_POST['iss_date']) && trim($_POST['iss_date'] )? $_POST['iss_date'] :$curnt_date; 
	
	if($issue_date) $issue_date=getdbdate($issue_date);
	
	$sup_id=isset($_POST["supplier"]) && $_POST["supplier"] ? test_input($_POST["supplier"]) : '0';
	
	$type=isset($_POST["sel_type"]) && $_POST["sel_type"] ? test_input($_POST["sel_type"]) : '0';
	
	$chqnmbr=isset($_POST["chq_nmbr"]) && $_POST["chq_nmbr"] ? test_input($_POST["chq_nmbr"]) : '0';
	
	$chequedate=isset($_POST["cheque_date"]) && $_POST["cheque_date"] ?($_POST["cheque_date"]) : '';
	if($chequedate) $chequedate=getdbdate($chequedate);
	
	$ddcomm=isset($_POST["dd_comm"]) && $_POST["dd_comm"] ? test_input($_POST["dd_comm"]) : '0';
	
	$bankname=isset($_POST["bank"]) && $_POST["bank"] ? test_input($_POST["bank"]) : '';
	
	$dd_num=isset($_POST["ddno"]) && $_POST["ddno"] ? test_input($_POST["ddno"]) : '0';
	
	$amount=isset($_POST["amnt_pay"]) && $_POST["amnt_pay"] ? test_input($_POST["amnt_pay"]) : '0';
	
	$clear=isset($_POST["CLEARANCE"]) && $_POST["CLEARANCE"] ? test_input($_POST["CLEARANCE"]) : '';
	if($clear) $clear=getdbdate($clear);
	$userid=$cur_userid;
	$error=0;
	/*************************************************************************/
	
	pg_query($conn,$beg_wrk);
	//if(isset($_POST['butn_save']))
	if($_POST['butn_save']=="Save")
	{
		
	   $sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id ='$sup_id'");
	    //echo "<BR> ==========================".$sup_index;
		if($clear!="" && $chequedate!="")
		{
		  $chqstatus="Cleared";
		  
	      $sql="INSERT INTO accounts.cheque_m(refno,issue_date,supplier_index,comp_id,bank,chq_no,amount,chq_date,
		       status,dd_no,commission,userid,created,clearance_date)
		       VALUES('$ref_no','$issue_date','$sup_index','$sup_id','$bankname','$chqnmbr','$amount',
		      '$chequedate','$chqstatus','$dd_num','$ddcomm','$userid','$today','$clear')";
       //echo "sql============1". $sql;
		}
		else if($clear!="" && $chequedate =="")
		{
		  $chqstatus="Cleared";
	      $sql="INSERT INTO accounts.cheque_m(refno,issue_date,supplier_index,comp_id,bank,chq_no,amount,status,dd_no,
		        commission,userid,created,clearance_date)
		        VALUES('$ref_no','$issue_date','$sup_index','$sup_id','$bankname','$chqnmbr','$amount',
		        '$chqstatus','$dd_num','$ddcomm','$userid','$today','$clear')";
       // echo "sql============2". $sql;
		}
		if($clear=="" && $chequedate !="")
		{
		  $chqstatus="Issued"; 
		  
		 $sql="INSERT INTO accounts.cheque_m(refno,issue_date,supplier_index,comp_id,bank,chq_no,
		      amount,chq_date,status,dd_no,commission,userid,created)
		      VALUES('$ref_no','$issue_date','$sup_index','$sup_id','$bankname','$chqnmbr','$amount',
		     '$chequedate','$chqstatus','$dd_num','$ddcomm','$userid','$today')";
        
		}
		elseif($clear=="" && $chequedate =="")
		{    $chqstatus="Issued"; 
			 $sql="INSERT INTO accounts.cheque_m(refno,issue_date,supplier_index,comp_id,bank,chq_no,
			       amount,status,dd_no,commission,userid,created)
			       VALUES('$ref_no','$issue_date','$sup_index','$sup_id','$bankname','$chqnmbr','$amount',
			      '$chqstatus','$dd_num','$ddcomm','$userid','$today')";
		}
		//echo "sql============3". $sql;
	   $re=pg_query($conn,$sql);
	   if(!$re)
	   {
	        pg_query($conn,$ret_wrk);
			$error=1;
	   }
	   else
	   {
	         // $obj=pg_fetch_object($re);
        	 // $reindex=$obj->refno_index;
			  $reindex=getAfield($conn,"refno_index","accounts.cheque_m","where refno='$ref_no'");
			  // echo"reno=============".$reindex;
			 
			$update_ids=$_POST['txthiddenempid'];
			$update_idsarry=explode("~",$update_ids);
			$arrycount=count($update_idsarry);
			
			//echo $p_count=$_POST['product_num_val_ref'];
			//$product_num = isset($_POST['product_num_val_ref']) && $_POST['product_num_val_ref'] ? $_POST['product_num_val_ref'] : '';
			//$prod_array = explode('~',$product_num);
			//$prod_array[0] = 1;
			//for($i = 0; $i < count($prod_array);$i++)
			$prod_array = isset($_POST['product_num_val']) && $_POST['product_num_val'] ? $_POST['product_num_val'] : '';
			for($i = 1; $i <=$prod_array;$i++)
			{
			$remarks = isset($_POST['txt_remark'.$i]) && $_POST['txt_remark'.$i] ?test_input($_POST['txt_remark'.$i]) :0;
			$paidamount = isset($_POST['txt_paid_amnt'.$i]) && $_POST['txt_paid_amnt'.$i] ?test_input($_POST['txt_paid_amnt'.$i]) :0;
			$deduction = isset($_POST['txt_deduct'.$i]) && $_POST['txt_deduct'.$i] ?test_input($_POST['txt_deduct'.$i]) :0;
			$total = isset($_POST['txt_pay_amnt'.$i]) && $_POST['txt_pay_amnt'.$i] ?test_input($_POST['txt_pay_amnt'.$i]) :0;
			$invno = isset($_POST['txt_inv'.$i]) && $_POST['txt_inv'.$i] ?test_input($_POST['txt_inv'.$i]) :0;
			$invoiceamount = isset($_POST['txt_inv_amnt'.$i]) && $_POST['txt_inv_amnt'.$i] ?test_input($_POST['txt_inv_amnt'.$i]) :0;
			$balance = isset($_POST['txt_bal_amnt'.$i]) && $_POST['txt_bal_amnt'.$i] ?test_input($_POST['txt_bal_amnt'.$i]) :0;
			$already_paid= isset($_POST['txt_paid_amnt'.$i]) && $_POST['txt_paid_amnt'.$i] ?test_input($_POST['txt_paid_amnt'.$i]) :0;
			$paidamount_tot=getAfield($conn,"sum(paidamount)","accounts.cheque_d","where invoiceno='$invno'");
			$ded_tot=getAfield($conn,"sum(deduction)","accounts.cheque_d","where invoiceno='$invno'");
			$paidamount_ded_tot=$paidamount_tot + $ded_tot;
				if($paidamount_ded_tot==$invoiceamount)
				{
					$upsql="UPDATE godown.purchase_invoice_m SET chqstatus='c' WHERE invoiceno='$invno'";
					//echo $upsql;
					$result=pg_query($conn,$upsql);
					if(result)
					{
					  $error=0;
					}
					else
					{
					  pg_query($conn,$ret_wrk);
				      $error=1;
					}
				}
				
				 $sq="INSERT INTO accounts.cheque_d(refno_index,invoiceno,invoiceamount,paidamount,deduction,remarks,userid,created,balance,already_paid)
                 VALUES ($reindex,'$invno','$invoiceamount','$total','$deduction','$remarks','$userid','$today','$balance','$already_paid')";
				 //echo"sql==================".$sq;
				 $res=pg_query($conn,$sq);
				if($res)
				{ 
				 $error=0;
				}
				else
				{
				  pg_query($conn,$ret_wrk);
				  $error=1;
				} 
		}
		}
	$activityflag=2;
	$activity_table_name='accounts.cheque_m';
	$activity_table_index1=getmaximumvalue('refno_index',$activity_table_name,'');
	$activity_table_index=$activity_table_index1-1;
	$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				
		if($error==0 && $activityqry==1)
		{
				pg_query($conn,$com_wrk);
				print("<script>alert('Cheque Details Added Sucessfully');
				 window.parent.location.href='chequedetails.php';</script>");
		}
		else
		{
			print("<script>alert('Operation Failed'); </script>");	
		}
				
				
		}//if(isset($_POST['butn_save']) && $_POST['butn_save']=="Save"   )
		 pg_query($conn,$com_wrk);
		/********************************************************************************/
		pg_query($conn,$beg_wrk);
		if($_POST['butn_save']=="Update")
        //if(isset($_POST['butn_update']))
		{
		
			$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id ='$sup_id'");
			$reindex=isset($_POST["txt_refno_index"]) && $_POST["txt_refno_index"] ? test_input($_POST["txt_refno_index"]) : '0';
						if($clear!="" && $chequedate!="")
						{
							 $chqstatus="Cleared";
							 $FieldValList="refno='$ref_no',issue_date='$issue_date',comp_id='$sup_id',supplier_index='$sup_index',chq_no='$chqnmbr',chq_date='$chequedate', commission='$ddcomm',bank='$bankname', dd_no='$dd_num', remarks='$remarks',
										amount='$amount',status='$chqstatus',clearance_date='$clear'";
									
						}
						else if($clear!="" && $chequedate =="")
						{
							 $chqstatus="Cleared";
						   $FieldValList="refno='$ref_no',issue_date='$issue_date',comp_id='$sup_id',supplier_index='$sup_index',chq_no='$chqnmbr', 
										commission='$ddcomm',bank='$bankname', dd_no='$dd_num', remarks='$remarks',
										amount='$amount',status='$chqstatus',clearance_date='$clear'";
									
						}
						if($clear=="" && $chequedate !="")
						{
							$chqstatus="Issued"; 
							$FieldValList="refno='$ref_no',issue_date='$issue_date',comp_id='$sup_id',supplier_index='$sup_index',chq_no='$chqnmbr', 
										chq_date='$chequedate', commission='$ddcomm',
										bank='$bankname', dd_no='$dd_num', remarks='$remarks',
										amount='$amount',status='$chqstatus'";
									
						}
						elseif($clear=="" && $chequedate =="")
						{
							$chqstatus="Issued"; 
							$FieldValList="refno='$ref_no',issue_date='$issue_date',comp_id='$sup_id',supplier_index='$sup_index',chq_no='$chqnmbr', 
						   commission='$ddcomm',bank='$bankname', dd_no='$dd_num', remarks='$remarks',
							amount='$amount',status='$chqstatus'";
									
						}
			
						
						$msg_main=UpdateQry($conn,"accounts.cheque_m",$FieldValList,"WHERE refno_index='$reindex' ");
						$activityflag=3;
						$activity_table_name='accounts.cheque_m';
						$activity_table_index1=getmaximumvalue('refno_index',$activity_table_name,'');
						$activity_table_index=$activity_table_index1-1;
						$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
						
						 if($msg_main && $activityqry==1)
						   {
						   pg_query($conn,$com_wrk);
							  print("<script>alert('Cheque Details Updated Sucessfully'); window.parent.location.href='chequedetails.php';</script>");
						   }
						   else
						   {
							  pg_query($conn,$ret_wrk);
							  print("<script>alert('Operation Failed'); </script>");	
						   }
						if($msg_main)
						{
                                 
								$update_ids=$_POST['txthiddenempid'];
								$update_idsarry=explode("~",$update_ids);
								$arrycount=count($update_idsarry);
								
								//echo $p_count=$_POST['product_num_val_ref'];
								$product_num = isset($_POST['product_num_val_ref']) && $_POST['product_num_val_ref'] ? $_POST['product_num_val_ref'] : '';
								$prod_array = explode('~',$product_num);
								$prod_array[0] = 1;
								for($i = 0; $i < count($prod_array);$i++)
								{
								$remarks = isset($_POST['txt_remark'.$prod_array[$i]]) && $_POST['txt_remark'.$prod_array[$i]] ?test_input($_POST['txt_remark'.$prod_array[$i]]) :0;
								$paidamount = isset($_POST['txt_paid_amnt'.$prod_array[$i]]) && $_POST['txt_paid_amnt'.$prod_array[$i]] ?test_input($_POST['txt_paid_amnt'.$prod_array[$i]]) :0;
								$deduction = isset($_POST['txt_deduct'.$prod_array[$i]]) && $_POST['txt_deduct'.$prod_array[$i]] ?test_input($_POST['txt_deduct'.$prod_array[$i]]) :0;
								$total = isset($_POST['txt_pay_amnt'.$prod_array[$i]]) && $_POST['txt_pay_amnt'.$prod_array[$i]] ?test_input($_POST['txt_pay_amnt'.$prod_array[$i]]) :0;
								 $invno = isset($_POST['txt_inv'.$prod_array[$i]]) && $_POST['txt_inv'.$prod_array[$i]] ?test_input($_POST['txt_inv'.$prod_array[$i]]) :0;
								$invoiceamount = isset($_POST['txt_inv_amnt'.$prod_array[$i]]) && $_POST['txt_inv_amnt'.$prod_array[$i]] ?test_input($_POST['txt_inv_amnt'.$prod_array[$i]]) :0;
								$balance = isset($_POST['txt_bal_amnt'.$prod_array[$i]]) && $_POST['txt_bal_amnt'.$prod_array[$i]] ?test_input($_POST['txt_bal_amnt'.$prod_array[$i]]) :0;
								$already_paid= isset($_POST['txt_paid_amnt'.$prod_array[$i]]) && $_POST['txt_paid_amnt'.$prod_array[$i]] ?test_input($_POST['txt_paid_amnt'.$prod_array[$i]]) :0;
								$paidamount_tot=getAfield($conn,"sum(paidamount)","accounts.cheque_d","where invoiceno='$invno'");
								$ded_tot=getAfield($conn,"sum(deduction)","accounts.cheque_d","where invoiceno='$invno'");
								$paidamount_ded_tot=$paidamount_tot + $ded_tot;
												if($paidamount_ded_tot==$invoiceamount)
												{
												$upsql="UPDATE godown.purchase_invoice_m SET chqstatus='c' WHERE invoiceno='$invno'";
												//echo $upsql;
												$result=pg_query($conn,$upsql);
												if(result)
												{
												$error=0;
												}
												else
												{
												pg_query($conn,$ret_wrk);
												$error=1;
												}
												}
										/*  $FieldValList="paidamount='$paidamount',deduction='$deduction', remarks='$remarks',userid='$userid', created='$today' ";
												  $msql_main=UpdateQry($conn,"accounts.cheque_d",$FieldValList,"WHERE refno_index='$reindex' and invoiceno='$invno'");*/
													 
													 if($upsql && $activityqry==1)
													   {
													   pg_query($conn,$com_wrk);
														  print("<script>alert('Cheque Details Updated Sucessfully'); window.parent.location.href='chequedetails.php';</script>");
													   }
													   else
													   {
														  pg_query($conn,$ret_wrk);
														  print("<script>alert('Operation Failed'); </script>");	
													   }
											
										 }//for
									}//$arrycount!='1'
								
						
						else
						{
								pg_query($conn,$ret_wrk);
								print("<script>alert('Operation Failed'); </script>");	
						}
						
		}
		pg_query($conn,$com_wrk);
		/***************************************************************************/
		pg_query($conn,$beg_wrk);
		if($_POST['butn_del']=="Delete")
        //if(isset($_POST['butn_update']))
		{
		$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id ='$sup_id'");
			$reindex=isset($_POST["txt_refno_index"]) && $_POST["txt_refno_index"] ? test_input($_POST["txt_refno_index"]) : '0';
						
						
						$msg_main=DeleteQry($conn,"accounts.cheque_m","WHERE refno_index='$reindex' ");
						$activityflag=4;
						$activity_table_name='accounts.cheque_m';
						$activity_table_index1=getmaximumvalue('refno_index',$activity_table_name,'');
						$activity_table_index=$activity_table_index1-1;
						$activityqry=activity_log_keeping($cur_userid,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
				
						if($msg_main)
						{
                                 
								$update_ids=$_POST['txthiddenempid'];
								$update_idsarry=explode("~",$update_ids);
								$arrycount=count($update_idsarry);
								$product_num = isset($_POST['product_num_val_ref']) && $_POST['product_num_val_ref'] ? $_POST['product_num_val_ref'] : '';
								$prod_array = explode('~',$product_num);
								$prod_array[0] = 1;
								for($i = 0; $i < count($prod_array);$i++)
								{
												$remarks = isset($_POST['txt_remark'.$prod_array[$i]]) && $_POST['txt_remark'.$prod_array[$i]] ?test_input($_POST['txt_remark'.$prod_array[$i]]) :0;
												$paidamount = isset($_POST['txt_paid_amnt'.$prod_array[$i]]) && $_POST['txt_paid_amnt'.$prod_array[$i]] ?test_input($_POST['txt_paid_amnt'.$prod_array[$i]]) :0;
												$deduction = isset($_POST['txt_deduct'.$prod_array[$i]]) && $_POST['txt_deduct'.$prod_array[$i]] ?test_input($_POST['txt_deduct'.$prod_array[$i]]) :0;
												$total = isset($_POST['txt_pay_amnt'.$prod_array[$i]]) && $_POST['txt_pay_amnt'.$prod_array[$i]] ?test_input($_POST['txt_pay_amnt'.$prod_array[$i]]) :0;
												$invno = isset($_POST['txt_inv'.$prod_array[$i]]) && $_POST['txt_inv'.$prod_array[$i]] ?test_input($_POST['txt_inv'.$prod_array[$i]]) :0;
												$invoiceamount = isset($_POST['txt_inv_amnt'.$prod_array[$i]]) && $_POST['txt_inv_amnt'.$prod_array[$i]] ?test_input($_POST['txt_inv_amnt'.$prod_array[$i]]) :0;
												
												 $msql_maindel=DeleteQry($conn,"accounts.cheque_d","WHERE refno_index='$reindex' and invoiceno='$invno'");
												 $upsql="UPDATE godown.purchase_invoice_m SET chqstatus='P' WHERE invoiceno='$invno'";
												$result=pg_query($conn,$upsql);
													// if($msql_main && $activityqry==1)
													  // {
													   //pg_query($conn,$com_wrk);
													//   $upsql="UPDATE godown.purchase_invoice_m SET chqstatus='P' WHERE invoiceno='$invno'";
													//   $result=pg_query($conn,$upsql);
														//if(result)
														//{
														//$error=0;
														///}
														//else
														//{
														//pg_query($conn,$ret_wrk);
														//$error=1;
														//}
														/*print("<script>alert('Cheque Details Deleted Sucessfully'); window.parent.location.href='chequedetails.php';</script>");
													//   }
													//   else
													   {
														  pg_query($conn,$ret_wrk);
														  print("<script>alert('Operation Failed'); </script>");	
													   }*/
											
										 }//for
										  if($msg_main && $activityqry==1)
										   {
										   pg_query($conn,$com_wrk);
											  print("<script>alert('Cheque Details Updated Sucessfully'); window.parent.location.href='chequedetails.php';</script>");
										   }
										   else
										   {
											  pg_query($conn,$ret_wrk);
											  print("<script>alert('Operation Failed'); </script>");	
										   }
									}//$arrycount!='1'
								 
						
						else
						{
								pg_query($conn,$ret_wrk);
								print("<script>alert('Operation Failed'); </script>");	
						}
		}
////////////////////////////////end Post
		}
$sum=$_POST["tot_amount"]; 
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<link type="text/css" rel="stylesheet" href="../css/default_style.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<style type="text/css">
<!--
.style25 {color: #000000}
.style27 {
	color: #000000;
	font-weight: bold;
}

table.cruises { font-family: verdana, arial, helvetica, sans-serif; font-size: 11px;cellspacing: 0; border-collapse: collapse;width:   
  525px;}
  table.cruises th, table.cruises td { border-right: 1px solid #999;  border-bottom: 1px solid #999;  }
  table.cruises th { background: #aab; }
  table.cruises td { background: #eee; }
  table.cruises tr { background: #aee; }
  
  div.scrollableContainer { position:relative; width:auto; padding-top: 1.7em; margin: 40px;border: 1px solid #999; background: #aab;}
  div.scrollingArea { height:150px;overflow: auto; }

  table.scrollable thead tr { left: 0; top: 0;position: absolute;}
  
  table.cruises .name     { width: 108px; }
  table.cruises .operator { width: 126px; }
  table.cruises .operator1 { width: 123px; }
  table.cruises .began    { width: 76px; text-align:center; }
  table.cruises .began1    { width: 78px;}

  table.cruises .tonnage  { width: 60px; text-align:center; }

  table.cruises .status   { width: 160px; }

  table.cruises th, table.cruises td {  border-left: 1px solid #999; border-bottom: 1px solid #999;  }
  table.scrollable thead tr {left: -1px; top: 0;position: absolute;}
-->
</style>
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	
	<script>
	
	$(function() {
		$( "#supplier" ).autocomplete({
		source: 'searchsupl_man.php',
		minLength: 1
		});
		
	});
/**************************************************************/
function split_supplier(val)
{
var split_value=val.split('***');
document.getElementById("supplier").value=split_value[0];
}
/***************************************************************/
function cheque(s)
 { 
       var v=document.getElementById("sel_type").value;
       if(v==1)
	   { 
	        document.getElementById("cal2").style.display="";
			document.getElementById("cheqnumid").innerHTML='Cheque No';
			document.getElementById("cheqnumid").style.textAlign = "left";
			document.getElementById("text_cheq").style.display="";
			document.getElementById("ddnoid").style.display="none";
			document.getElementById("cheqdtid").innerHTML='Cheque Date';
			document.getElementById("cheqdtid").style.textAlign = "left";
			document.getElementById("cheqdt_textid").style.display="";
			document.getElementById("cheque_date").style.display="";
			document.getElementById("div_dd").style.display="none";
			//document.getElementById("cheq").style.display="";
			//document.getElementById("cheqdt").style.display="";	

		} 
      if(v==2)
   	  { 
		
			document.getElementById("cal2").style.display="none";
			document.getElementById("cheqnumid").innerHTML='DD No';
			document.getElementById("cheqnumid").style.textAlign ="left";
			document.getElementById("text_cheq").style.display="none";
			document.getElementById("ddnoid").style.display="";
			document.getElementById("cheqdtid").innerHTML='DD Commission';
			document.getElementById("cheqdtid").style.textAlign = "left";
			document.getElementById("cheqdt_textid").style.display="none";
			document.getElementById("cheque_date").style.display="none";
			document.getElementById("div_dd").style.display="";
			//document.getElementById("cheq").style.display="";
			//document.getElementById("cheqdt").style.display="";
	 } 
}  
/*********************************************************************************/
function resetall()
{
	//document.getElementById("butn_company").value='Add Company';
	window.parent.location.href='chequedetails.php';
}
/*********************************************************************************/
function fullvalid(btnid)
{
	if(!document.getElementById("supplier").value.trim())
	{
		alert("Please Enter A Supplier");
		document.getElementById("supplier").focus();
		return false;
	}
	else
	 if(document.getElementById("bank").value==0)
	 {
		alert("Please Enter A Bank Name");
		document.getElementById("bank").focus();
		return false;
	 }
	 else 
	if(!document.getElementById("iss_date").value.trim())
	{
		alert("Please Enter A Issue Date");
		document.getElementById("iss_date").focus();
		return false;
	}
   else 
   { 
     var payamount=document.getElementById("amnt_pay").value;
	 if(payamount==0)
	 {
		 alert("Please Enter the Amount,Amount should be grater than zero");
		 document.getElementById("amnt_pay").focus();
		 return false;
	  }
	 else
	 {
		var  amount=document.getElementById("amount").value;
		var payamount=document.getElementById("amnt_pay").value;
		if(parseFloat(payamount)!=parseFloat(amount))
		{
		   alert('please enter correct amount for amount payable');
		   document.getElementById("amnt_pay").focus();
		   return false;
		}
	}
 }
 
	
	var proceed=confirm("Do you want Proceed");
	if(proceed==true)
	{
	 return true;
	}
	else
	 return false;
}
/********************************************************************************************/
function fullvaliddel(id)
{
var proceed=confirm("Do you want Delete");
	if(proceed==true)
	{
	 return true;
	}
	else
	 return false;
}
/********************************************************************************************/
function checkamount_old(id)
{
	//alert(amount+"===="+id); 
	
	 var i=0,sum=0;
	 var pay_amt=document.getElementById('txt_pay_amnt'+id).value; 
	 if(!pay_amt)pay_amt=0;
	 var balance=document.getElementById('txt_amt'+id).value;
	
	  if( parseFloat(pay_amt) > Math.round(balance) )
	  {
		 alert('Payableamount should be Less than or Equal to Balance Amount'); 
		 document.getElementById('txt_pay_amnt'+id).value="";
		 document.getElementById('txt_pay_amnt'+id).focus();
		  return false;
	   
	  }
	  else
	  {     pay_amt=Math.round(pay_amt);
		    var inno=document.getElementById("txthiddenempid").value;
	        var arr=inno.split('~');
		    var len=arr.length;
            for (var i =0; i < len-1; i++)
	        { 
				    tempVar=arr[i];
				    var pay_amt1=document.getElementById('txt_pay_amnt'+tempVar).value;if(!pay_amt1)pay_amt1=0;
				    sum=parseFloat(sum)+parseFloat(pay_amt1);
					//sum=Math.round(sum);
				    document.getElementById("tot_amount").value=sum; 
				    document.getElementById("amount").value=sum;
			}  //end of for loop   
		 
	   }
}
/*function checkamount(id)
{
	
	var sum1=document.getElementById("amount").value;
	 var i=0;
	 if(id==1)
	 {
				sum=0;
				var pay_amt=document.getElementById('txt_pay_amnt1').value;  
				if(!pay_amt)pay_amt=0;
				var balance=document.getElementById('txt_bal_amnt1').value;
				
				if( parseFloat(pay_amt) > Math.round(balance) )
				{
				 alert('Payableamount should be Less than or Equal to Balance Amount'); 
				 document.getElementById('txt_pay_amnt1').value="";
				 document.getElementById('txt_pay_amnt1').focus();
				  return false;
				
				}
				else
				{     
				pay_amt=Math.round(pay_amt);
				sum=parseFloat(sum)+parseFloat(pay_amt); 
				document.getElementById("tot_amount").value=sum; 
				document.getElementById("amount").value=sum;
				}
		
		}
		else
		 {
			
				var pay_amt=document.getElementById('txt_pay_amnt'+id).value;  
				if(!pay_amt)pay_amt=0;
				var balance=document.getElementById('txt_bal_amnt'+id).value;
				if( parseFloat(pay_amt) > Math.round(balance) )
				{
				 alert('Payableamount should be Less than or Equal to Balance Amount'); 
				 document.getElementById('txt_pay_amnt'+id).value="";
				 document.getElementById('txt_pay_amnt'+id).focus();
				  return false;
				
				}
				else
				{       
				pay_amt=Math.round(pay_amt);
				sum=parseFloat(sum)+parseFloat(pay_amt); 
				document.getElementById("tot_amount").value=sum; 
				document.getElementById("amount").value=sum;
					 
				}
		
		}
}*/
function checkamount(id)
{
 flag=0;
var pay_amt=document.getElementById('txt_pay_amnt'+id).value;  
var balance=document.getElementById('txt_bal_amnt'+id).value;
if(!pay_amt)pay_amt=0;
if(!balance)balance=0;
	
				
				if( parseFloat(pay_amt) > Math.round(balance) )
				{
				  alert('Payableamount should be Less than or Equal to Balance Amount'); 
				 document.getElementById('txt_pay_amnt'+id).value="";
				 document.getElementById('txt_pay_amnt'+id).focus();
				 flag=1;
				 grand_total();
				  return false;
								
				}
				else
				{     
				  grand_total();
				}
		
}
function grand_total()
	{
	var sum=0;
			 //alert("haiii");
			for(i=1; i<50;i++)
			{
					
					pay_amt=parseFloat(document.getElementById('txt_pay_amnt'+i).value.trim());
				    pay_amt=Math.round(pay_amt);
						
					if(!pay_amt)
					pay_amt=0;
					sum=sum+pay_amt;
					//alert("pay_amt=================="+pay_amt);
					//alert("sum=================="+sum);
					
				//sum=parseFloat(sum)+parseFloat(pay_amt); 
				
					
			}
			    document.getElementById("tot_amount").value=sum; 
				document.getElementById("amount").value=sum;
			//document.getElementById('txt_net_amt').value=tot.toFixed(2);
	}
function amnt_aftr_deduct(ded_amount,id)
{

 	if(id==1)
	{
	
	//var balance=document.getElementById('txt_amt'+id).value;
	var inv_amount=document.getElementById('txt_bal_amnt_new1').value; 
	var paid=document.getElementById('txt_paid_amnt1').value;
	var ded=document.getElementById('txt_deduct1').value;
	if(ded>0)
	{
	//var net_amount=parseFloat(inv_amount) - (parseFloat(ded) + parseFloat(paid) );  
	var net_amount=parseFloat(inv_amount) - (parseFloat(ded) );
	document.getElementById('txt_bal_amnt1').value=net_amount;
	}
	else
	{
	var net_amount=parseFloat(inv_amount)-parseFloat(paid);
	document.getElementById('txt_bal_amnt1').value=net_amount;
	}
	// var net_amount=parseFloat(balance) - parseFloat(amount); 
	}
	else
	{
	var inv_amount=document.getElementById('txt_bal_amnt_new'+id).value; 
	var paid=document.getElementById('txt_paid_amnt'+id).value;
	var ded=document.getElementById('txt_deduct'+id).value;
	if(ded>0)
	{
	var net_amount=parseFloat(inv_amount) - (parseFloat(ded) );//+ parseFloat(paid) );  
	document.getElementById('txt_bal_amnt'+id).value=net_amount;
	}
	else
	{
	var net_amount=parseFloat(inv_amount)-(parseFloat(paid));
	document.getElementById('txt_bal_amnt'+id).value=net_amount;
	}
	}
}
function amnt_aftr_deduct_new(balance,amount,paid,id)
{
	var ded_amnt=document.getElementById('txt_deduct1').value;
	
	if(ded_amnt>0)
	{
	//var net_amount=parseFloat(amount) - (parseFloat(ded_amnt) + parseFloat(paid) ); alert(net_amount);
	//var net_amount=document.getElementById('txt_amt'+id).value-parseFloat(ded_amnt);
	var net_amount = parseFloat(balance) - parseFloat(ded_amnt);
	document.getElementById('txt_bal_amnt'+id).value=net_amount;
	}
	else
	{
	//var net_amount=document.getElementById('txt_amt'+id).value+parseFloat(ded_amnt);
	document.getElementById('txt_bal_amnt'+id).value=balance;
	}
}
/*******************************************************************************/
function checkamount_edit(amount,id)
{
	 //alert(amount);
	 var i=0,sum=0;
	 var pay_amt=document.getElementById('txt_payamount'+id).value;if(!pay_amt)pay_amt=0;
	  if(pay_amt >amount)
	  {
		 alert('Payableamount should be Less than or Equal to Balance Amount'); 
		 document.getElementById('txt_payamount'+id).value="";
		 document.getElementById('txt_payamount'+id).focus();
		  return false;
	   
	  }
	  else
	  {     pay_amt=Math.round(pay_amt);
		
		    var inno=document.getElementById("txthidden").value;
	        var arr=inno.split('~');
		    var len=arr.length;
            for (var i =0; i < len-1; i++)
	        { 
				    tempVar=arr[i];
				    var pay_amt1=document.getElementById('txt_payamount'+tempVar).value;if(!pay_amt1)pay_amt1=0;
				    sum=parseFloat(sum)+parseFloat(pay_amt1);
					//sum=Math.round(sum);
				    document.getElementById("tot_amount").value=sum; 
				    document.getElementById("amount").value=sum;
			}  //end of for loop   
		 
		   //alert(sum);
	   }
}
/*******************************************************************************/
function clearproduct(id)
					{
					var sum= document.getElementById("amount").value; 
					var cnount_num=document.getElementById("product_num_val").value;
					cnount_num=cnount_num-1;
							if(id==1)
							{
							document.getElementById('added1').style.display="none";
							var payamount=document.getElementById("txt_pay_amnt1").value;
							if(sum>0)
							{
							sum= parseFloat(sum)-parseFloat( payamount);
							 document.getElementById("amount").value=sum;
							 }
							 else
							  document.getElementById("amount").value=0;
							}
							else
							{
							document.getElementById('added'+id).style.display="none";
							var payamount=document.getElementById("txt_pay_amnt"+id).value;
							 sum= document.getElementById("amount").value; 
							if(sum>0)
							{
							 sum= parseFloat(sum)-parseFloat( payamount);
							 document.getElementById("amount").value=sum;
							 }
							 else
							  document.getElementById("amount").value=0;
							}
							/*var times=document.getElementById("product_num_val_ref").value;  
							var sp_vlu=times.split('~'); 
							var len=sp_vlu.length;
							var dispvl="";
							for(var j=2;j<=50;j++)
							{
							
								var test=document.getElementById("txt_product_code"+j).value; 
									/*if(sp_vlu[j]==id)
									{
											clear_tbl_row(id);
											
											document.getElementById('added'+id).style.display="none";
											sp_vlu[j]=0;
									}
									if(sp_vlu[j]!="")
									{
											dispvl=dispvl+'~'+sp_vlu[j];
									}*/
							//}
							//document.getElementById("product_num").value=dispvl;
							//grand_total();
							 document.getElementById("product_num_val").value=cnount_num;
							clearcount(id);
							clear_row(id);
					}
/*******************************************************************************/

function clear_row(k)
{
document.getElementById("txt_inv"+k).value='';
document.getElementById("txt_inv_date"+k).value='';
document.getElementById("txt_rec_date"+k).value='';
document.getElementById("txt_inv_amnt"+k).value='';
//document.getElementById("txt_deduct1").value=newDataArr1[3];
document.getElementById("txt_paid_amnt"+k).value='';
document.getElementById("txt_bal_amnt"+k).value='';
document.getElementById("txt_bal_amnt_new"+k).value='';
document.getElementById("txt_product_code"+k).value='';
}
function clearcount(im)
{
		var times=document.getElementById("product_num_val_ref").value;
		//alert(times);
		//alert("im="+im);
		var sp_vlu=times.split('~')
		var len=sp_vlu.length;
		var dispvl="";
		
		for(var j=0;j<=len-1;j++)
		{
			if(sp_vlu[j]==im)
			{
				
				//document.getElementById('added'+im).style.display="none";
				//dispvl=dispvl+'~'+sp_vlu[j];
				sp_vlu[j]=0;
			}
			if(sp_vlu[j]!="")
			{
			dispvl=dispvl+'~'+sp_vlu[j];
			}
		}
		//	document.getElementById("delt_hid").value=dispvl;
			document.getElementById("product_num_val_ref").value=dispvl;
			
}
function addempid(selchkval,id,element)
{
	
	var newhedval = "";
	var EachId
	var DataArr=Array();
	var extflag=false;
	var nwhidval=document.getElementById('txthiddenempid').value;
	
	document.getElementById('invoice').value=selchkval;
	var existflag=true;
	if(nwhidval)
	{
		DataArr=nwhidval.split('~');
		var arrlen=DataArr.length;
		
		for(var j=0;j<=arrlen;j++)
		{
			EachId=DataArr[j];
			if(EachId)
			{
				if(parseInt(selchkval)!=parseInt(EachId))
				{ 
					//alert(j);
					newhedval=newhedval+EachId+"~";
				}
				else extflag = false;
			 }
		 }
		if(!extflag)
		{
			loadOrder_details(selchkval,id,element);
			DataArr=nwhidval.split('~');
			var arrlen=DataArr.length;
			for(var j=0;j<=arrlen;j++)
			{
				EachId=DataArr[j];
				if(EachId)
				{
					if(parseInt(selchkval)==parseInt(EachId)) existflag = true;
					else existflag = false;
				}
			}
			if(!existflag)
			{ 
			  newhedval=newhedval+selchkval+"~";
			}
		}
	}
	else 
	{
		newhedval = selchkval+"~";
		loadOrder_details(selchkval,id,element);
	}
	document.getElementById('txthiddenempid').value=newhedval;
	if(newhedval == "")
	{
	  loadOrder_details(selchkval,id,element);
	}
}
/*********************************************************************************/
function addempid_edit(selchkval,id,element)
{
	//alert(selchkval+"==="+id+"============"+element);
	document.getElementById("edit_det").style.display="none";
	var newhedval = "";
	var EachId
	var DataArr=Array();
	var extflag=false;
	var nwhidval=document.getElementById('txtedit').value;
	document.getElementById('invoiceedit').value=selchkval;
	var existflag=true;
	if(nwhidval)
	{
		DataArr=nwhidval.split(',');
		var arrlen=DataArr.length;
		
		for(var j=0;j<=arrlen;j++)
		{
			EachId=DataArr[j];
			if(EachId)
			{
				if(parseInt(selchkval)!=parseInt(EachId))
				{ 
					//alert(j);
					newhedval=newhedval+EachId+"~";
				}
				else extflag = false;
			 }
		 }
		if(!extflag)
		{
			loadOrder_details(selchkval,id,element);
			DataArr=nwhidval.split('~');
			var arrlen=DataArr.length;
			for(var j=0;j<=arrlen;j++)
			{
				EachId=DataArr[j];
				if(EachId)
				{
					if(parseInt(selchkval)==parseInt(EachId)) existflag = true;
					else existflag = false;
				}
			}
			if(!existflag)
			{ 
			  newhedval=newhedval+selchkval+"~";
			}
		}
	}
}

function myFunction1(id)
{
 document.getElementById("grid").style.display="block";
var data=document.getElementById("invoice").value; 
var edit=document.getElementById("invoiceedit").value;

if(data!="")
{ //alert('hai');
var table=document.getElementById('mytable');
 var xy = document.getElementsByTagName("tr");
//var rowIndex=document.getElementById('det'+data).rowIndex; alert(rowIndex);
t//able.deleteRow(rowIndex);
table.deleteRow(xy);
}
}
/*function myFunction(x) {
  alert(x);
	var table=document.getElementById('mytable');
	  var xy = document.getElementsByTagName("tr");
	table.deleteRow(xy);
	
}*/
function myFunction() {
 var xy = document.getElementsByTagName("myRow");
 table.deleteRow(xy);
}


/*********************************************************************************/
	</script>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	.header_container 
    {
	 position:fixed; 
     }
	</style>
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	.style26 {color: #FF0000}
    </style>
</head>
<body>
<?php
	MasterPageHeader("../");
	if($flagfunc)
	{
	?>
	<br><br><br><br>
	<form id="frm" name="frm" method="post" action="<?php //echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" >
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
	
	<input type="hidden" name="txt_refno_index" id="txt_refno_index" value="">
    <input type="hidden" name="img_id" id="img_id" value="">
	<input type="hidden" name="txtcurdate" id="txtcurdate" value="<?php  print($curnt_date);?>">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="txt_app_stat" id="txt_app_stat" value="">
	<input type="hidden" name="htttpresponse" id="htttpresponse" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hiddel" id="hiddel" value="<?php print($delfunc)?>">
	
	<table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>CHEQUE ISSUE/CLEARANCE</b></td>
		</tr>
		<tr>
		<td colspan="4" >
<fieldset  class="fieldsetnewshort" >
		        <table width="840" height="686" border="0" >
                  <tr>
                    <td colspan="9" ><legend>Cheque Details</legend>                        </td>
                  </tr>
                  <tr>
                    <td width="144" height="43" align="left"><label id="id1" align="left">
                      <div align="left"><span class="style25">Ref No:</span> </span></div>
                    </label></td>
                  <td width="368"><input type="text" name="ref_num" id="ref_num" value="<?php print($nextid); ?>" class="txtboxreadonly" maxlength="20" ></td>
                    
                  <td width="100" rowspan="5"><strong>Invoice No:</strong> </td>
                    <td width="624" rowspan="5" ><div id="order_sel_box" style='
					height:200px;  
					width:120px;  
					display: block;
					padding: 8px 20px 5px 10px;
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;'> </div></td>
                    <td width="17" rowspan="5" ><input name="hidden" type="hidden" id="order_count"/>                      <span class="style25">     </span></td>
                  </tr>
                  <tr>
                    <td height="36" align="left"><label id="id2" align="left">
                      <div align="left"><span class="style25">Supplier Id: <span class="style26">*</span></span></div>
                    </label></td>
                   
                    <td colspan="2" ><input type="text" name="supplier" id="supplier" class="txtbox"  maxlength="20" onChange="split_supplier(this.value);"  onBlur="loadOrder_product(this,'Load_Supplier');">
                    <input type="hidden" name="order_index" id="order_index" value=""></td>
                  </tr>
                  <tr>
                    <td height="26" align="left"><label id="id3" align="left">
                      <div align="left"><span class="style25">Type: </span></div>
                    </label></td>
                    <td ><select name="sel_type" id="sel_type" onChange="cheque(sel_type)">
                    <!--  <option value="0">select</option>  -->
                    <option value="1" <?php if($type==1) print("selected"); ?>>Cheque</option>
                      <option value="2" <?php if($type==2) print("selected"); ?>>DD</option>
                    </select></td>
                  </tr>
                  <tr> 
				    <td height="40" align="left"><label id="cheqnumid" style="color: black"align="left"><div align="left">Cheque No:<span class="style26">*</span></div>
				    </label></td>
                    <td colspan="2" ><div id="text_cheq"><input type="text" name="chq_nmbr" id="chq_nmbr" class="txtbox" 
                    maxlength="20"/></div>
					<div id="ddnoid" style="display:none"><input type="text" name="ddno" id="ddno" class="txtbox"  maxlength="20"/></div></td>
                  </tr>
                  <tr>
                    <td height="49" align="left"><label id="cheqdtid" style="color: black" align="left">
                    <div align="left">Cheque date:<span class="style26">*</span></div>
                    </label></td>
                   
                    <td colspan="2" ><div id="cheqdt_textid">
                      <input type="text" name="cheque_date" id="cheque_date" value="" onKeyPress="return false" onChange="checkDate(this),cmpdates(this,document.frm.txtcurdate.value);" class="txtbox"  maxlength="10" ><img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
                      <script type="text/javascript">
				Calendar.setup({
				inputField : "cheque_date",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			</script></div>
			<div id="div_dd" style="display:none"><input type="text" name="dd_comm" id="dd_comm" class="txtbox"  onpaste="return false" onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id);" maxlength="10"/></div></td>
                  </tr>
				<tr>
                  <tr>
                    <td height="51" align="left">
                    
                      <label id="id4" align="left"><div align="left"><span class="style25">Bank Name :</span><span class="mandatory">* </span></div></label>                   </td>
                    
                    <td colspan="2" ><input type="text" name="bank" id="bank" class="txtbox"  maxlength="100"/></td>
                  </tr>
                  <tr>
                    <td height="35"  align="left"><label id="id5" align="left">
                      <div align="left"><span class="style25">Issue Date:</span> <span class="mandatory">* </span></div>
                      </label>                    </td>
                    
                    <td colspan="2" ><input type="text" name="iss_date" id="iss_date" value="<?php echo $curnt_date;?>" onChange="checkDate(this),cmpdates(this,document.frm.txtcurdate.value);" class="txtbox"  maxlength="10" >
                      <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                      <script type="text/javascript">
				Calendar.setup({
				inputField : "iss_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			          </script></td>
					 
                  </tr>
				  <tr> <td height="49" align="left"><label style="color: black" align="left">
                    <div align="left">Clearance Date</div>
                    </label></td>
                
                    <td colspan="2" >
                      <input type="text" name="CLEARANCE" id="CLEARANCE" value="" onKeyPress="return false" onChange="checkDate(this),cmpdates(this,document.frm.txtcurdate.value);" class="txtbox"  maxlength="10"><img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal3"/>
                      <script type="text/javascript">
				     Calendar.setup({
				     inputField : "CLEARANCE",
				     ifFormat : "%d/%m/%Y",
				     button : "cal3"
				    }); 
			</script>
			</td></tr>
                    <input type="hidden" name="tot_amount" id="tot_amount" value="0">	
					<tr><td><input type="hidden" name="product_num_val" id="product_num_val" value=""></td><td><input type="hidden" name="product_num_val_ref" id="product_num_val_ref" value=""></td></tr>
						
          <!--  <tr>
                   
					<td height="2" colspan="9"  align="left">
            <div class="scrollableContainer" id="grid" style="display:none;">
            <div class="scrollingArea">
            <table class="cruises scrollable" id="mytable">
            <thead>
                 <tr >
                  <td width="20"><div class="name">Invoice No</div></td>
                  <td width="20"><div class="began">Invoice Date</div></td>
                  <td width="20"><div class="began">Receipt Date</div></td>
                  <td width="20"><div class="name">Invoice Amount</div></td>
				   <td width="20"><div class="name">Deduction</div></td>
                  <td width="20"><div class="operator">Already Paid Amount</div></td>
                  <td width="20"><div class="name">Balance Amount</div></td>
                  <td width="20"><div class="status">Payable Amount</div></td>
                  <td width="20"><div class="name">Remarks</div></td>
                 </tr>
           </thead>
		    <tbody>
			  <tr  id="myRow"></tr>
            </tbody>
   </table>
 </div>
</div>
 
 <div class="scrollableContainer" id="edit_det" style="display:none;">
            <div class="scrollingArea">
            <table class="cruises scrollable" id="mytable2">
            <thead>
                 <tr>
                  <td width="20"><div class="name">Invoice No</div></td>
                  <td  width="20"><div class="began">Invoice Date</div></td>
                  <td  width="20"><div class="began">Receipt Date</div></td>
                  <td  width="20"><div class="name">Invoice Amount</div></td>
				   <td  width="20"><div class="name">Deduction</div></td>
                  <td width="20"><div class="operator">Already Paid Amount</div></td>
                  <td width="20"><div class="name">Balance Amount</div></td>
                  <td width="20"><div class="status">Payable Amount</div></td>
                  <td width="20"><div class="name">Remarks</div></td>
                </tr>
    </thead>
    <tbody>
      </tbody>
   </table>
 </div>
</div> 
 </td>
                  </tr>-->
				    <tr>
		<td colspan="4" class="labels">
		<fieldset class="fieldsetnewshort">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Details</legend></td>
		 		 <td colspan="7"></td>
		  	</tr>
		<tr bgcolor="#CC9999">
			<th width="25%" align="center" class="tdtr1s">Invoice No</th>
			<th width="11%" align="center" class="tdtr1s">Invoice Date</th>
			<th width="11%" align="center" class="tdtr1s">Receipt Date</th>
			<th width="11%" align="center" class="tdtr1s">Invoice Amount</th>
			<th width="7%" align="center" class="tdtr1s">Deduction</th>
			<th width="8%" align="center" class="tdtr1s">Already Paid Amount</th>
			<th width="11%" align="center" class="tdtr1s">Balance Amount</th>
			<th width="11%" align="center" class="tdtr1s">Payable Amount</th>
			<th width="11%" align="center" class="tdtr1s">Remarks</th>
			<th width="0%" bgcolor="#FFFFFF"></th>
		</tr>
		<tr id="added1">
			<td nowrap="nowrap"><input type="text" name="txt_inv1" id="txt_inv1" value="" class="txtboxlarge12" readonly="readonly">
			<input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxavrg" readonly="readonly">
			<!--<img src="../images/search.png" width="20" height="20"  onClick="return search_action(1);" title="Search" style=" cursor:pointer; ">-->
			</td>
			<td><input type="text" name="txt_inv_date1" id="txt_inv_date1" value="" class="txtboxavrg" ></td>
			<td><input type="text" name="txt_rec_date1" id="txt_rec_date1" value="" class="txtboxavrg" readonly="readonly"></td>
			<!--<input type="hidden" name="txt_ord_qty1" id="txt_ord_qty1" value="" class="txtboxavrg"  >-->
			<td><input type="text" name="txt_inv_amnt1" id="txt_inv_amnt1" value="" class="txtboxavrg"  readonly></td>
			<td><input type="text" name="txt_deduct1" id="txt_deduct1" value="" class="txtboxavrg"  onchange="amnt_aftr_deduct(this.value,1);"></td>
			<td><input type="text" name="txt_paid_amnt1" id="txt_paid_amnt1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_bal_amnt1" id="txt_bal_amnt1" value="" class="txtboxavrg" readonly="readonly"><input type="hidden" name="txt_bal_amnt_new1" id="txt_bal_amnt_new1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_pay_amnt1" id="txt_pay_amnt1" value="" class="txtboxavrg" onKeyPress="return FloatChecknew(event,this.value);" onchange="checkamount(1);"></td>
			<td><input type="textarea" name="txt_remark1" id="txt_remark1" value=""  cols="10" rows="10"></td>
			<!--<td><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="addmoreproduct();"/></td>-->
			<td><div id="mydel1" style="display:"" "><img src="../images/del.png" id="habitclear" name="habitclear"  onclick="clearproduct(1);"/></div></td>
		</tr>
		<?php
		for($im=2;$im<=50;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		
			<td  nowrap="nowrap"><input type="text" name="txt_inv<?php echo $im ?>" id="txt_inv<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly">
			<input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly">
			<!--<img src="../images/search.png" width="20" height="20"  title="Search" style=" cursor:pointer;" onClick="return search_action(<?php echo $im ?>);" >		-->	</td>
			<td><input type="text" name="txt_inv_date<?php echo $im ?>" id="txt_inv_date<?php echo $im ?>" value="" class="txtboxavrg"  readonly="readonly"></td>
			<td><input type="text" name="txt_rec_date<?php echo $im ?>" id="txt_rec_date<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_inv_amnt<?php echo $im ?>" id="txt_inv_amnt<?php echo $im ?>" value="" class="txtboxavrg"  readonly></td>
			<!--<input type="hidden" name="txt_ord_qty<?php echo $im ?>" id="txt_ord_qty<?php echo $im ?>" value="" class="txtboxavrg" >-->
			<td><input type="text" name="txt_deduct<?php echo $im ?>" id="txt_deduct<?php echo $im ?>" value="" class="txtboxavrg" onchange="amnt_aftr_deduct(this.value,<?php echo $im ?>)"></td>
			<td><input type="text" name="txt_paid_amnt<?php echo $im ?>" id="txt_paid_amnt<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_bal_amnt<?php echo $im ?>" id="txt_bal_amnt<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"><input type="hidden" name="txt_bal_amnt_new<?php echo $im ?>" id="txt_bal_amnt_new<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_pay_amnt<?php echo $im ?>" id="txt_pay_amnt<?php echo $im ?>" value="" class="txtboxavrg" onKeyPress="return FloatChecknew(event,this.value);" onchange="checkamount(<?php echo $im ?>);"></td>
			<td><input type="textarea" name="txt_remark<?php echo $im ?>" id="txt_remark<?php echo $im ?>" value="" cols='10' rows='1'></td>
			<!--<td><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>-->
			<td><div id="mydel<?php echo $im ?>" style="display:"" "><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="clearproduct(<?php echo $im;?>)"/></div></td>
		</tr>
		<?php
		}
		?>
		</table>
                    <tr bordercolor="#F0F0F0">
                      <td height="61"  align="right"><strong>Amount:</strong></td>
                      <td  align="left"><input name="amount" type="text" class="readonly" readonly="yes" id="amount" onKeyPress="return numeric(event);" onpaste="return false" value="0"></td>
                      <td colspan="2"  align="left"><strong>Amount payable</strong>
                        <input type="hidden" name="txtinamount" id="txtinamount"/>
                        <input type="hidden" name="txtstring" id="txtstring"/>
                        <input type="hidden" name="txtremark" id="txtremark"/>
                        <input type="hidden" name="txtregid" id="txtregid"/>
                        <input type="text" name="amnt_pay" id="amnt_pay" class="txtbox" onpaste="return false" onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id);" maxlength="10"/>
                        <input type="hidden" name="txthidden" id="txthidden"/>
                        <input type="hidden" name="txtinno" id="txtinno"/>
                        <input type="hidden" name="txtedit" id="txtedit"/>
                        <input type="hidden" name="order_no" id="order_no">
                        <input type="hidden" name="txthiddenempid" id="txthiddenempid"/>
                        <input type="hidden" name="invoice" id="invoice"/>
                        <input type="hidden" name="invoiceedit" id="invoiceedit"/></td>
                      <td width="17"  align="left">&nbsp;                        </td><td width="-2"  align="left"></td>
                      <td width="-2"  align="left"></td>
                      <td width="-1"  align="left">&nbsp;                      </td>
                      <td width="-1"  align="left">&nbsp;</td>
                  </tr>
        </table>
          </fieldset></td>
   <td colspan="2"></td>
  </tr>
	  <tr>
		<td colspan="4" ></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td width="16%">&nbsp;</td>
		  <td width="1%"></td>
		<td width="33%" align="right">
		<!--  <input type="submit" name="butn_save" id="butn_save" value="Save"  onClick="return fullvalid(this.id);" style="visibility:visible;"/>-->
		  <input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>			
		<!--  <input type="submit" name="butn_update" id="butn_update" value="update" style="display:none;" onClick="return fullvalid(this.id);" />
		<input type="submit" name="butn_update" id="butn_update" value="update"  onClick="return fullvalid(this.id);" />-->
		  <input name="butn_del" id="butn_del" type="submit" onClick="return fullvaliddel(this.id);"  value="Delete" <?php if($delfunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> ></td>
		  <input type="Button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style=" display : none ">
          <td width="30%"><input type="reset" name="butn_clear" id="butn_clear" value="Clear" class="button1m" onClick="return resetall();"/></td>
		  <td width="17%" align="left">&nbsp;</td>
		  <td width="1%"></td>
			<td width="1%">&nbsp;</td>
		  <td width="1%"></td>
		</tr>
	  </table>
</form>

		<table width="90%" align="center">
		<tr>
			<td ><table id="cheque_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
	    <th >Reference No</th>
		<th >Supplier ID</th>
		<th >Bank</th>
		<th>Cheque N0 </th>
		<th >Issue Date</th>
		<th >Amount</th>
		<th >Cheque Status</th>
		<th>Clearance Date</th>
		<th>Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
	    <th >Reference No</th>
		<th >Supplier ID</th>
		<th >Bank</th>
		<th>Cheque N0 </th>
		<th >Issue Date</th>
		<th >Amount</th>
		<th >Cheque Status</th>
		<th>Clearance Date</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table></td>
		</tr>
		</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#cheque_grid').DataTable({
					 "order": [ 0, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 7 }],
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
				 
			document.getElementById('sel_type').value=1;
		});
	</script>
	<?php 
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
</body>
</html>
