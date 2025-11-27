<?php
    //$start = microtime(true);
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("../Godown/counter_issue_auto_ajax.js");
	include("../Godown/mcpmscounter_qty.js");
	include("../Counter/edit_color_change.js");
	include("../Godown/load_counter_stock.js");

	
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
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_cntrissue'];
	$_SESSION['pster_cntrissue']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=0;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	$issue_id=getnextcounterISSUE($conn);
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;

	if($_SERVER['REQUEST_METHOD']=="POST")
	{
			$beg_wrk="BEGIN WORK";
			$ret_wrk="ROLLBACK WORK";
			$com_wrk="COMMIT WORK";
			
			$search_value=isset($_POST['search_value']) && trim($_POST['search_value'] )? $_POST['search_value'] :'';			
			
			$issue_index=isset($_POST['txt_issue_index']) && $_POST['txt_issue_index'] ?$_POST['txt_issue_index'] :'null';
			$issue_date=isset($_POST['txt_issue_date']) && $_POST['txt_issue_date'] ?getdbdate(test_input($_POST['txt_issue_date'])) :'null';
			$counter_index=isset($_POST['cmb_counter']) && $_POST['cmb_counter'] ?test_input($_POST['cmb_counter']) :'';
			$corder_index=isset($_POST['cmb_order']) && $_POST['cmb_order'] ?test_input($_POST['cmb_order']) :'';
			if($counter_index && $corder_index)
			{
			 $cntr_indx=getAfield($conn,"counter_index","counter.counter_order_m","where corder_index='$corder_index'" );
			}
			$app_status=isset($_POST['txt_app_stat']) && $_POST['txt_app_stat'] ?test_input($_POST['txt_app_stat']) :1;
			$status='P';
			$userid=$CurUsId;
			$error=0;
			if(isset($_POST['butn_save']) && $_POST['butn_save']=="Save" )
			{
					if($issue_id && $issue_date &&  $counter_index && $corder_index && $userid && $status)
					{
					if($counter_index==$cntr_indx)
					   {
							$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index='$counter_index'" );
							$corder_id=getAfield($conn,"corder_id","counter.counter_order_m","where corder_index='$corder_index'" );
							$fields=" issue_id, issue_date, counter_index, counter_id, 
							corder_index, corder_id, status, userid,app_status";
							$values="'$issue_id', '$issue_date', '$counter_index', '$counter_id', 
							'$corder_index', '$corder_id', '$status', '$userid','$app_status'";
							pg_query($conn,$beg_wrk);
							$main_insr= InsertQry($conn,"godown.counter_issue_m",$fields,$values);
							if($main_insr)
							{
									$issue_index=getAfield($conn,"issue_index","godown.counter_issue_m","where issue_id='$issue_id'" );
									$product_num=isset($_POST["product_num"]) && $_POST["product_num"] ? $_POST["product_num"]: '';
									$numrow=array();
									$numrow=explode('~',$product_num);
									$numrow[0]=1;
									for($d=1; $d<count($numrow); $d++)
									{
											$rowid=$numrow[$d];
											//echo"product_index". 
											$product_index=isset($_POST['txt_product_code'.$rowid]) && $_POST['txt_product_code'.$rowid] ?test_input($_POST['txt_product_code'.$rowid]) :'';
											// echo 
											 $batch_id=isset($_POST['txt_batch'.$rowid]) && $_POST['txt_batch'.$rowid] ?test_input($_POST['txt_batch'.$rowid]) :'';
											$expiry_date=isset($_POST['txt_expiry'.$rowid]) && $_POST['txt_expiry'.$rowid] ?getdbexpiry(test_input($_POST['txt_expiry'.$rowid])) :"";
											if($expiry_date)
											$exp="'".$expiry_date."'";
											else
											$exp="NULL";
											$sr=isset($_POST['txt_sr'.$rowid]) && $_POST['txt_sr'.$rowid] ?test_input($_POST['txt_sr'.$rowid]) :0;
											$avail_stock=isset($_POST['txt_avail_stock'.$rowid]) && $_POST['txt_avail_stock'.$rowid] ?test_input($_POST['txt_avail_stock'.$rowid]) :'';
											$qty_issued=isset($_POST['txt_issu_qty'.$rowid]) && $_POST['txt_issu_qty'.$rowid] ?test_input($_POST['txt_issu_qty'.$rowid]) :0;
											if($issue_index && $product_index && $batch_id && $exp && $sr && ($avail_stock>0) )
											{
													$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$product_index'" );
													$issue_id=getAfield($conn,"issue_id","godown.counter_issue_m","where issue_index='$issue_index'" );
													$fields2="issue_index, issue_id, product_index, product_id, 
													batch_id, expiry_date, sr, qty_issued";
													$values2="$issue_index, '$issue_id', '$product_index', '$product_id', 
													'$batch_id', $exp, '$sr', '$qty_issued'";
													$dep_insr=InsertQry($conn,"godown.counter_issue_d",$fields2,$values2);
													if($dep_insr )
													{
															$error=0;
													}
													else
													{
															pg_query($conn,$ret_wrk);
															$error=1;
															break;
													}
											}
												/*$chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_id='$product_id' and batch_id='$batch_id' and sel_price='$sr'");
												if($chck_stock_m)
												{
													$updt_qty=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity-$qty_issued","where stock_godown_m_index='$chck_stock_m'");
													if($updt_qty==false)
													{
														pg_query($conn,"ROLLBACK");
														$error=1;
														break;
													}
												}*/
	
										$remarks.="Saved product ".$description." of batch ".$batch_id." with issued qty= ".$qty_issued." with issue id ".$issue_id."<br>";
										}
									
							}
							else
							{
									pg_query($conn,$ret_wrk);
									$error=1;
							}
						 }
						else
						{
						 pg_query($conn,$ret_wrk);
						 $error=1;
						}
							$activityflag=2;
							$activity_table_name='godown.counter_issue_m';
							$activity_table_index1=getmaximumvalue('issue_index',$activity_table_name,'');
							$activity_table_index=$activity_table_index1-1;
							$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
							if($error==0 && $activityqry==1)
							{
									pg_query($conn,$com_wrk);
									//$dis_msg="Counter issue saved successfully";
									print("<script>alert('Counter issue saved successfully'); window.parent.location.href='counter_issue_auto.php';</script>");
							}
							else
							{
									$dis_msg="Operation Failed";
							}
					}
					else
					{
							$dis_msg="Data missing Please Correctly input all Mandaratory fields";
					}
			}
			else if((isset($_POST['butn_save']) && $_POST['butn_save']=="Update") || (isset($_POST['btn_approve']) && $_POST['btn_approve']=="Approve")  )
			{
					if(isset($_POST['btn_approve']))
					$app_status=3;
					else
					$app_status=2;
					$chk_apprv=getAfield($conn,"app_status","godown.counter_issue_m","where issue_index='$issue_index'"); 
					if(($_POST['butn_save']=="Update" )&& ($chk_apprv==3))////////////////////////added for update button in approved with pending status product
					$app_status=3;
					$approve_date=date("Y-m-d H:i:s");
					if($issue_date &&  $counter_index && $corder_index && $userid && $status &&  $issue_index )
					{
					  if($counter_index==$cntr_indx)
					    {
							$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index='$counter_index'" );
							$corder_id=getAfield($conn,"corder_id","counter.counter_order_m","where corder_index='$corder_index'" );
							if(isset($_POST['btn_approve']))
							{
							$activityflag=5;
														$FieldValList="  issue_date='$issue_date', counter_index='$counter_index', 
						   counter_id='$counter_id', corder_index='$corder_index', corder_id='$corder_id', status='$status',app_status='$app_status',
						   approve_user='$userid',approve_date='$approve_date'";
						   }
						   else
						   {
						   $activityflag=3;
						   		$FieldValList="  issue_date='$issue_date', counter_index='$counter_index', 
						   counter_id='$counter_id', corder_index='$corder_index', corder_id='$corder_id', status='$status',app_status='$app_status'";
						   }
						   pg_query($conn,$beg_wrk);
							$main_updt=UpdateQry($conn,"godown.counter_issue_m",$FieldValList,"where issue_index='$issue_index'");
							if($main_updt)
							{
									$dep_del=DeleteQry($conn,"godown.counter_issue_d","where issue_index='$issue_index'");
									$product_num=isset($_POST["product_num"]) && $_POST["product_num"] ? $_POST["product_num"]: '';
									$numrow=array();
									$numrow=explode('~',$product_num);
									$numrow[0]=1;
									for($d=1; $d<count($numrow); $d++)
									{
											$rowid=$numrow[$d];
											$product_index=isset($_POST['txt_product_code'.$rowid]) && $_POST['txt_product_code'.$rowid] ?test_input($_POST['txt_product_code'.$rowid]) :'';
											$batch_id=isset($_POST['txt_batch'.$rowid]) && $_POST['txt_batch'.$rowid] ?test_input($_POST['txt_batch'.$rowid]) :'';
											$expiry_date=isset($_POST['txt_expiry'.$rowid]) && $_POST['txt_expiry'.$rowid] ?getdbexpiry(test_input($_POST['txt_expiry'.$rowid])) :"";
											if($expiry_date)
											$exp="'".$expiry_date."'";
											else
											$exp="NULL";
											$sr=isset($_POST['txt_sr'.$rowid]) && $_POST['txt_sr'.$rowid] ?test_input($_POST['txt_sr'.$rowid]) :'';
											$avail_stock=isset($_POST['txt_avail_stock'.$rowid]) && $_POST['txt_avail_stock'.$rowid] ?test_input($_POST['txt_avail_stock'.$rowid]) :'';
											$qty_issued=isset($_POST['txt_issu_qty'.$rowid]) && $_POST['txt_issu_qty'.$rowid] ?test_input($_POST['txt_issu_qty'.$rowid]) :'0';
											$Exstissue_Qty=isset($_POST['hdn_txt_issu_qty'.$rowid]) && $_POST['hdn_txt_issu_qty'.$rowid] ?test_input($_POST['hdn_txt_issu_qty'.$rowid]) :0;

											
											if($issue_index && $product_index && $batch_id && $exp && $sr && ($avail_stock>0) )
											{
													$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$product_index'" );
													$issue_id=getAfield($conn,"issue_id","godown.counter_issue_m","where issue_index='$issue_index'" );
													$fields2 = "issue_index, issue_id, product_index, product_id, 
													batch_id, expiry_date, sr, qty_issued";
													$values2="$issue_index, '$issue_id', '$product_index', '$product_id', 
													'$batch_id', $exp, '$sr', '$qty_issued'";
													$dep_insr=InsertQry($conn,"godown.counter_issue_d",$fields2,$values2);
													if($dep_insr )
													{
															$error=0;
													}
													else
													{
															pg_query($conn,$ret_wrk);
															$error=1;
															break;
													}
													
											}
											/////New One
											if(isset($_POST['btn_approve']))
							                {
											 $chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_id='$product_id' and batch_id='$batch_id' and sel_price='$sr'");
											 $chck_stock_m_quantity=getAfield($conn,"quantity","godown.stock_godown_m","where stock_godown_m_index='$chck_stock_m'");
												if($chck_stock_m && $chck_stock_m_quantity>0 && ($chck_stock_m_quantity>=$qty_issued))
												{
													$updt_qty=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity-$qty_issued","where stock_godown_m_index='$chck_stock_m'");
													if($updt_qty==false)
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
											
											if(($_POST['butn_save']=="Update" )&& ($chk_apprv==3))
											{
											$chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_id='$product_id' and batch_id='$batch_id' and sel_price='$sr'");
											$chck_stock_m_quantity=getAfield($conn,"quantity","godown.stock_godown_m","where stock_godown_m_index='$chck_stock_m'");
												if($chck_stock_m && $chck_stock_m_quantity>0 && ($chck_stock_m_quantity>=$qty_issued))
												{
												
												// print    $Exstissue_Qty=getAfield($conn,"qty_issued","godown.counter_issue_d","where  product_id='$product_id'  and batch_id='$batch_id' and sr='$sr'" );
													
													$updt_qty1=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity+$Exstissue_Qty","where stock_godown_m_index='$chck_stock_m'");
													if($updt_qty1)
													$updt_qty2=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity-$qty_issued","where stock_godown_m_index='$chck_stock_m'");
													if($updt_qty1==false || $updt_qty2==false)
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
											
											
											///////////////
											if($activityflag==3)
												$remarks.="Updated product ".$description." of batch ".$batch_id." with issued qty= ".$qty_issued." with issue id ".$issue_id."<br>";					
											else
											   $remarks.="Approved product ".$description." of batch ".$batch_id." with issued qty= ".$qty_issued." with issue id ".$issue_id."<br>";					
											
											
											
									}
									
							
							}
							else
							{
									pg_query($conn,$ret_wrk);
									$error=1;
							}
						}
					else
					{
					 pg_query($conn,$ret_wrk);
					 $error=1;
					}
							$activity_table_name='godown.counter_issue_m';
							$activity_table_index1=getmaximumvalue('issue_index',$activity_table_name,'');
							$activity_table_index=$activity_table_index1-1;
							$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
							if($error==0 && $activityqry==1)
							{
									pg_query($conn,$com_wrk);
									if(isset($_POST['btn_approve']))
									{
									echo "<script> alert('Counter Issue Approved Successfully!!'); 
									window.open('counter_issue_pdf.php?issue_index=$issue_index'); </script>";
									print("<script> window.parent.location.href='counter_issue_auto.php'';</script>");
									}
									else
									//$dis_msg="Counter issue Updated successfully";
									print("<script>alert('Counter issue Updated successfully'); window.parent.location.href='counter_issue_auto.php';</script>");
							}
							else
							{
									$dis_msg="Operation Failed";
							}

					}
					else
					{
							$dis_msg="Data missing Please Check  all Mandaratory fields";
					}
			}
			if($dis_msg)
			msgalert($dis_msg);
	}////////////($_SERVER method if//////////
?>
<html>
<head>
	<title>Govt.Medical College Hospital</title>
	<link rel="stylesheet" href="../css/jquery.css">
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">

	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
	<style type="text/css">
	.error
	{
			color:red;
	}
	</style>
	
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<script>
			function resetall()
			{
					//document.getElementById("cmb_mode").value=1;
					window.parent.location.href='counter_issue_auto.php';
			}
			function fullcheck()
			{
			var prod_num=document.getElementById('product_num').value;
			prod_num_arr=prod_num.split('~');
			prod_num_arr[0]=1;
			len=prod_num_arr.length;
			var issue_tot=0;
			var newval=document.getElementById('pdtindex').value; 
			var spltvalue=newval.split('~');
				for(var i=1;i<=len;i++)
				{
				var product_index=document.getElementById("txt_product_code"+i).value;  
				
					if(spltvalue==product_index) 
					{
					
					var issue_qty=document.getElementById("txt_issu_qty"+i).value; 
					issue_tot=parseInt(issue_tot)+parseInt(issue_qty);  
					var ord_qty=document.getElementById("txt_ord_qty"+i).value; 
						
					}
									
				}
				if(ord_qty < issue_tot)
					{
					alert("Please check!!Issue quantity is greater than ordered quantity");
					return false;
					}
					else
					return true;
			}
			function fullvalid(btnid)
			{
					var prod_num=document.getElementById('product_num').value;
					
					var flag=0;
			//var pflag=0;
			if(prod_num)
			{
				var sp_vlu=prod_num.split('~')
				var len=sp_vlu.length;
				
				for(var l=1;l<len;l++)
				{
				  var valuel=sp_vlu[l];
				  
				//chk_vlu=document.getElementById('txt_issu_qty'+valuel).value;
					//alert(chk_vlu);
					
					/*if(pdct=="" || !pdct)
					{
						flag=1;
					}*/
					
					
					if(document.getElementById("txt_product"+valuel).value==0)
					{
					alert("Please Select Product");
					document.getElementById("txt_product"+valuel).focus();
					return false;
					}
					else
					if(!document.getElementById("txt_issu_qty"+valuel).value)
					{
					alert("Please Enter No.Of Boxes");
					document.getElementById("txt_issu_qty"+valuel).focus();
					return false;
					}
					else
					if(document.getElementById("txt_issu_qty"+valuel).value==0)
					{
					alert("Please Enter No.Of Boxes");
					document.getElementById("txt_issu_qty"+valuel).focus();
					return false;
					}
					else
					if(!document.getElementById("txt_expiry"+valuel).value)
					{
					alert("Please Enter Expiry");
					document.getElementById("txt_expiry"+valuel).focus();
					return false;
					}
					else
					if(!document.getElementById("txt_sr"+valuel).value)
					{
					alert("Please Enter SR");
					document.getElementById("txt_sr"+valuel).focus();
					return false;
					}
					else
					if(flag==1)
					{
					//alert("Please Enter All No.Of Boxes");
					alert("Please Correctly Input  All Fields");
					return false;
					}
					
				}
			}
					
					
					if(document.getElementById('cmb_counter').value==0)
					{
							alert('Please Select a counter');
							document.getElementById('cmb_counter').focus();
							return false;
					}
					else if(document.getElementById('cmb_order').value==0)
					{
							alert('Please Select a Order');
							document.getElementById('cmb_order').focus();
							return false;
					}
					else if(!document.getElementById('txt_issue_date').value.trim())
					{
							alert('Please Enter A Issue Date');
							document.getElementById('txt_issue_date').focus();
							return false;
					}
					/*else
					if(document.getElementById("txt_product1").value==0)
					{
					alert("Please Select Atleast One Product");
					document.getElementById("txt_product1").focus();
					return false;
					}
					else
					if(!document.getElementById("txt_issu_qty1").value)
					{
					alert("Please Enter No.Of Boxes");
					document.getElementById("txt_issu_qty1").focus();
					return false;
					}
					else
					if(document.getElementById("txt_issu_qty1").value==0)
					{
					alert("Please Enter No.Of Boxes");
					document.getElementById("txt_issu_qty1").focus();
					return false;
					}
					else
					if(!document.getElementById("txt_expiry1").value)
					{
					alert("Please Enter Expiry");
					document.getElementById("txt_expiry1").focus();
					return false;
					}
					else
					if(!document.getElementById("txt_sr1").value)
					{
					alert("Please Enter SR");
					document.getElementById("txt_sr1").focus();
					return false;
					}*/
					else
					if(flag==1)
					{
					//alert("Please Enter All No.Of Boxes");
					alert("Please Correctly Input  All Fields");
					return false;
					}
					/*else
					{
							//alert(prod_num);
							
							prod_arr=prod_num.split('~');
							var len=prod_arr.length;
							//if(!len)len=1;
							// prod_arr[0]=1;
							//alert(prod_arr[0]);
							var product_details = false;
							for(i=1;i<len;i++)
							{
									 if(document.getElementById('txt_issu_qty'+prod_arr[i]).value.trim() )
									{
											product_details = true;
											if(!document.getElementById('txt_product'+prod_arr[i]).value.trim())
											{
													alert("Please Choose a product");
													document.getElementById('txt_product'+prod_arr[i]).focus();
													return false	;
											}
											else if(!document.getElementById('txt_sr'+prod_arr[i]).value.trim())
											{
													alert("Please Choose Available Product from the corresponding search Button");
													document.getElementById('txt_product'+prod_arr[i]).focus();
													return false;
											}
									}
									
							}
							if(product_details == false)
							{
									alert("Please enter atleast one product details for Issue the data");
									return false
							}
							
					}*/
			
			
					var times=document.getElementById("product_num").value
					if(times)
					{
					 var sp_vlu=times.split('~')
					 //alert (sp_vlu);
					var len=sp_vlu.length;
					}
					var myuid = new Array();
					var mybatchid = new Array();
					if(!len)len=1;
					
					//alert("len"+len);
						
				for(var i=1; i<=350; i++) 
				{
				//alert("iiiiiiiiiiiiiiiiiiiiiiiiiii"+i);
					if(document.getElementById('txt_product_code'+i).value && document.getElementById('txt_batch'+i).value)
					{
						myuid[i]=document.getElementById('txt_product_code'+i).value;
						mybatchid[i]=document.getElementById('txt_batch'+i).value;
						
						
						for(var k=1;k<i;k++)
						{
							//alert("Inside i="+i);
							//alert("Inside k="+k);
								if(document.getElementById('txt_product_code'+k).value  && document.getElementById('txt_batch'+k).value)
								{
								var uids=document.getElementById('txt_product_code'+k).value;
								var bids=document.getElementById('txt_batch'+k).value;
								var productStr=document.getElementById('txt_product'+valuel).value;
								
								
								if( myuid[i]==uids && mybatchid[i]==bids )
								{
								alert('Sorry'    +" "+   productStr   +' Product Repeated.');
									return false;
								}
								
								
								 }				
				
				}
				}
				}
					
					
					
					
					
					
					
					
						
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
		/*var times=document.getElementById("product_num").value;
					//alert("times="+times);

					if(times)
					{
					 var sp_vlu=times.split('~')
					 alert (sp_vlu);
					var len=sp_vlu.length;
					}
					
			var myuid = new Array();
			var mybatchid = new Array();
			
	var times=document.getElementById("product_num").value;
	var sp_vluArray=times.split('~')
	var lenofArray=sp_vluArray.length;
	
	
	

	if(!len)len=1;
	alert("count="+len);
	for(var i=1; i<=len; i++) 
	{
	//alert(sp_vlu[i]);
	    var newval=i-1;
		alert("newval"+newval);
	    var Orgvaluel=sp_vluArray[newval];
		alert("Orgvaluel"+Orgvaluel);
		
		if(i>0)
		 var valuel=Orgvaluel;
		else var valuel=i;
		
		
		if(document.getElementById('txt_product_code'+valuel).value && document.getElementById('txt_batch'+valuel).value) {
		alert(document.getElementById('txt_prod_code'+valuel).value);
		myuid[i]=document.getElementById('txt_product_code'+valuel).value;
		mybatchid[i]=document.getElementById('txt_batch'+valuel).value;
		alert("i==="+i)
			for(var k=1;k<i;k++)
			{
				alert("Inside k="+k);
				if(document.getElementById('txt_product_code'+valuel).value  && document.getElementById('txt_batch'+valuel).value)
				{
					var uids=document.getElementById('txt_product_code'+valuel).value;
					var bids=document.getElementById('txt_batch'+valuel).value;
					var productStr=document.getElementById('txt_product'+valuel).value;
					var uidarr=myuid[k];
					var bidarr=mybatchid[k];
					uids=uids.trim();uidarr=uidarr.trim();
					bids=bids.trim();bidarr=bidarr.trim();
					alert(uids+"    "+ uidarr);
						if(uids==uidarr && (bids==bidarr))
						{
						alert(uids+" In   "+ uidarr);
						alert(bids+" In   "+ bidarr);
						
						alert('Sorry'    +" "+   productStr   +' Product Repeated.');
						return false;
						}
						//return false;
				}
			
		   }
		}
		}*/
		
		
		
		
		
		
		
		
		
		
		
		
		
					
					var reslt=fullcheck();
					if(reslt==true)
					{
					 var btnvalue=document.getElementById(btnid).value;
					//alert(btnvalue);
					if(btnvalue=='Save')
					var r=confirm("Do you want to Save ..?");
					else if(btnvalue=='Update')
					var r=confirm("Do you want to Update ..?");
					else if(btnvalue=='Approve')
					var r=confirm("Do you want to Approve ..?");
					if (r==true)
					return true;
					else
					return false;
					
					}
					//return true;
					else
					return false;
					
					
					
					
					//return true;
			}
			function addmoreproduct()
			{
			    document.getElementById("issue_qty_box").innerHTML="";
				var times=document.getElementById("product_num").value;
				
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
				document.getElementById("txt_product"+timesdis).value="";
				document.getElementById("txt_product_code"+timesdis).value="";
				document.getElementById("txt_type"+timesdis).value="";
				document.getElementById("txt_mfg"+timesdis).value="";
				document.getElementById("txt_ord_qty"+timesdis).value="";
				document.getElementById("txt_batch"+timesdis).value="";
				document.getElementById("txt_expiry"+timesdis).value="";
				document.getElementById("txt_sr"+timesdis).value="";
				document.getElementById("txt_issu_qty"+timesdis).value="";
				var product_prev=timesdis-1;
				//alert(times);
				if(!document.getElementById("txt_product"+product_prev).value)
				{
					alert("Please Select Product");
					document.getElementById("txt_product"+product_prev).focus();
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
		{//alert(im);
		    document.getElementById("issue_qty_box").innerHTML="";
			var times=document.getElementById("product_num").value;
			var sp_vlu=times.split('~')
			//alert(sp_vlu);
			var len=sp_vlu.length;
			var dispvl="";
			
			for(var j=0;j<=len-1;j++)
			{  //alert(sp_vlu[j]);
				if(sp_vlu[j]==im)
				{ //alert("haiiiiiiiiiiiiiiiiii");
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
			// grant_amt_cal();
		}
			
			
			function clear_row(im)
			{
			document.getElementById('txt_product'+im).value="";
			document.getElementById("txt_product_code"+im).value="";
			document.getElementById("txt_type"+im).value="";
			document.getElementById("txt_mfg"+im).value="";
			document.getElementById("txt_ord_qty"+im).value="";
			document.getElementById("txt_batch"+im).value="";
			document.getElementById("txt_expiry"+im).value="";
			document.getElementById("txt_sr"+im).value="";
			document.getElementById("txt_issu_qty"+im).value="";
			document.getElementById("txt_avail_stock"+im).value="";
			document.getElementById("txt_cstock"+im).value="";
			document.getElementById("already_issue_qty_box").innerHTML="";
			
			}
			function clearproduct()
			{
			document.getElementById('txt_product1').value="";
			document.getElementById("txt_product_code1").value="";
			document.getElementById("txt_type1").value="";
			document.getElementById("txt_mfg1").value="";
			document.getElementById("txt_ord_qty1").value="";
			document.getElementById("txt_batch1").value="";
			document.getElementById("txt_expiry1").value="";
			document.getElementById("txt_sr1").value="";
			document.getElementById("txt_issu_qty1").value="";
			document.getElementById("txt_avail_stock1").value="";
			document.getElementById("txt_cstock1").value="";
			 document.getElementById("already_issue_qty_box").innerHTML="";
			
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
			
			function submitform()
			{
					document.getElementById('loading').style.display="";
					document.getElementById("frm").submit();
			}
			function search_action(row_id)
			{
					
					order_qty=document.getElementById('txt_ord_qty'+row_id).value.trim();
					prod_index=document.getElementById('txt_product_code'+row_id).value.trim();
					counter_id=document.getElementById('cmb_counter').value.trim();
					order_no=document.getElementById('cmb_order').value.trim(); 
					if(counter_id==0)
					{
					alert("Please select Order number");
					return false;
					}
					if(!prod_index)
					{
							//alert("There are no products in this Order ");
							//return false;
					window.open("search_product_disall_auto.php?row_id="+ row_id+"&order_no="+order_no+"&counter_index="+counter_id,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
					}
					
					else
					window.open("search_product_dis.php?row_id="+ row_id+"&order_qty="+order_qty+"&prod_index="+prod_index +"&counter_index="+counter_id,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
			}
			function go_print()
			{
					var issue_index=document.getElementById("txt_issue_index").value;
					if(issue_index)
					window.open ('counter_issue_pdf.php?issue_index='+issue_index);
			}
			function quantity_cmp(id,val)
			{
			var stock=document.getElementById('txt_avail_stock'+id).value; 
			var ord_qty=document.getElementById('txt_ord_qty'+id).value; 
			var issue_qty=document.getElementById('txt_issu_qty'+id).value;
				if(parseInt(issue_qty) > parseInt(ord_qty))
				{
					alert("issue quantity is greater than ordered quantity");
					document.getElementById('txt_issu_qty'+id).value="";
					return false;
					/*if(parseInt(issue_qty) > parseInt(stock))
					{
					alert("Insufficient stock.Available stock is"+stock);
					document.getElementById('txt_issu_qty'+id).value="";
					return false;
					}
					else if(parseInt(issue_qty) < parseInt(stock))
					return true;*/
				}
				
						
				else
				{
					if(parseInt(issue_qty) > parseInt(stock))
					{
					alert("Insufficient stock.Available stock is"+stock);
					document.getElementById('txt_issu_qty'+id).value="";
					return false;
					}
					else if(parseInt(issue_qty) < parseInt(stock))
					return true;
				}
			}
			/*function sameproductsqtycheck()
			{
			var prodstr=document.getElementById('product_num').value; 
			mystring  = prodstr.split("~");
			var prodcount=mystring.length; 
			alert("hi"+prodcount);
			}*/
			/*function check_avail_stock(id,val)
			{
			var stock=document.getElementById('txt_avail_stock'+id).value;
			var ord_qty=document.getElementById('txt_ord_qty'+id).value;
			var issue_qty=document.getElementById('txt_issu_qty'+id).value;
			if(issue_qty>=stock)
			{
			alert("Insufficient stock.Available stock is"+stock);
			document.getElementById('txt_issu_qty'+id).value="";
			return false;
			}
			else
			return true;
			}*/
	
	 function supautocomplete()
	     {//alert("aaa");
				  
				  $(function()
				   {
					 $( "#txt_value" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (
						"searchsupl_man.php",
						{ term:request.term, type:$('#sel_by').val() }, 
						 response
						);
					},
					minLength: 0
				});
			});
		  }
		  
		function split_product(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_value").value=split_value[0];
		//document.getElementById("txt_value").value=split_value[1];
		//alert(val0);  alert(val1);
		}		
function pdtautocomplete1(val)
{ 
		  $(document).ready(function(){  
		  $("#p").autocomplete({
		
			   source: 'counterissue_prdctautocomp.php', // The source of the AJAX results
				minLength: 1, // The minimum amount of characters that must be typed before the autocomplete is triggered
				focus: function( event, ui ) { 
				
				// What happens when an autocomplete result is focused on
					$("#p").val( ui.item.value );
					return false;
			  },
			  select: function ( event, ui ) { // What happens when an autocomplete result is selected
				  $("#p").val( ui.item.value );
				  $('#pcode').val( ui.item.id );
			  }
		  });
		});
	if(document.getElementById("p").value=="")
	{
	document.getElementById("p").value="";
	document.getElementById("pcode").value="";
	}
	//clear_row(val);
}


$(document).keypress(function(k)
						{
							document.getElementById("issue_qty_box").innerHTML="";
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
	
	
</head>
<body>
	<?php MasterPageHeader("../");?>
	
	<form id="frm" name="frm" method="post" action=""  >
	<br><br><br><br>
	<?php
	if($flagfunc)
	{
	?>
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hiddeleteval" id="hiddeleteval" value="<?php print($deletefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="pdtindex" id="pdtindex" value="">
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>AUTOMATIC COUNTER ISSUE DETAILS</b></td>
		</tr>
		<tr>
		<td colspan="4" class="labels">
		<fieldset class="fieldsetnew">
		
		<table align="left">
		
			<tr>
	  		  <td colspan="6" >	<legend>ISSUE Details</legend>
  		      <input type="hidden" name="txt_issue_index" id="txt_issue_index" value="">
			  <input type="hidden" name="txt_app_stat" id="txt_app_stat" value=""></td>
	        </tr>
			
			<tr>
			<td width="118" align="left">Company Name<span class="error">*</span></td>
			  <td width="4">:</td>
			<td width="204" >
			  <input type="text" name="txt_value" id="txt_value" value="<?php if($search_value) echo $search_value; ?>" class="txtboxlarge1" onKeyPress="supautocomplete();" onChange="split_product(this.value);">
			</td>
			
			<tr>
			<td width="118" align="left">Counter ID <span class="error">*</span></td>
			  <td width="4">:</td>
			<td width="204" ><select name="cmb_counter" id="cmb_counter" class="combo_small" onChange="load_details('Load_order');"  style="width:150px " >
              <option value="0">--Select Counter--</option>
              <?php  LoadCombo($conn,"parameter.counter_m","counter_index","counter_name",'',"where status='C' order by counter_name asc"); ?>
            </select></td>
			<td width="104" align="left">Issue ID  </td>
			<td width="8" >:</td>
			<td width="182" ><input type="text" name="txt_issue_id" id="txt_issue_id" class="txtbox" value="<?php echo $issue_id;?>"  maxlength="20"   readonly="true"></td>
		</tr>
		    <tr>
		      <!--<td  align="left">Product Name </td>-->
		      <td >&nbsp;</td>
		      <td ><input type="hidden" name="p" id="p" value="" class="txtboxlarge12" onKeyPress="return pdtautocomplete1(1);" onChange="load_details('Load_order');" ></td>
		      <td  align="left"><input type="hidden" name="pcode" id="pcode" value=""><input type="hidden" name="img_id" id="img_id" value=""></td>
		      <td >&nbsp;</td>
		      <td >&nbsp;</td>
	      </tr>
	      <tr>
			<td  align="left">Order No <span class="error">*</span></td>
			<td >:</td>
			<td ><select name="cmb_order" id="cmb_order" class="combo_small"   onChange="load_details('Load_product');"  style="width:150px ">
					<option value="0">-Select Order-- </option>
			</select></td>
			<td  align="left"> Issue Date <span class="error">*</span></td>
			<td >:</td>
			<td ><input type="text" name="txt_issue_date" id="txt_issue_date" value="<?php echo $curnt_date;?>" onBlur="checkDate(this);" class="txtbox"  maxlength="10">
              <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
              <script type="text/javascript">
				Calendar.setup({
				inputField : "txt_inv_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			  </script></td>
		</tr>
		</table>
		
		  <table align="center"> <tr><td>
		  <div id="issue_qty_box">
					
					</div></td></tr>
					<tr><td colspan="17" align="right">
				<div id="already_issue_qty_box" style="display:block; 
					padding: 8px 20px 5px 
					border: 2px #dadada solid;
					background-color:#FFFFFF;
					height:40px;  
					width: 100%;'" ></div></td></tr>
					</table>
		
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
		<td colspan="4" class="labels"><fieldset class="fieldsetnew">
		<div id="disp" style="overflow-y:scroll; height:300; width:100%; background-color:#ffffff">
		<table width="100%">
			
			<tr><td colspan="17" align="right">
				<div id="already_issue_qty_box" style="display:block; 
					padding: 8px 20px 5px 
					border: 2px #dadada solid;
					background-color:#FFFFFF;
					height:40px;  
					width: 100%;'" ></div></td></tr>
		<tr bgcolor="#CC9999">
			<th width="25%" align="center" class="tdtr1s">Product Name</th>
			<th width="7%" align="center" class="tdtr1s">Type</th>
			<th width="11%" align="center" class="tdtr1s">Mfgr</th>
			<th width="11%" align="center" class="tdtr1s">Rack</th>
			<th width="11%" align="center" class="tdtr1s">CStock</th>
			<th width="11%" align="center" class="tdtr1s">GStock</th>
			<th width="11%" align="center" class="tdtr1s">Ord. Qty</th>
			<th width="13%" align="center" class="tdtr1s">Batch No</th>
			<th width="11%" align="center" class="tdtr1s">Expiry</th>
			<th width="11%" align="center" class="tdtr1s">SR</th>
			<th width="11%" align="center" class="tdtr1s">Issued Qty</th>
			<th width="0%" bgcolor="#FFFFFF"></th>
		</tr>
		<!-- <tr id="added1">
			<td nowrap="nowrap"><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge12" readonly="readonly">
			<input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge12" readonly="readonly">
			<img src="../images/search.png" width="20" height="20"  onClick="return search_action(1);" title="Search" style=" cursor:pointer; "></td>
			<td><input type="text" name="txt_type1" id="txt_type1" value="" class="txtboxavrg"  style=" width:50px;"></td>
			<td><input type="text" name="txt_mfg1" id="txt_mfg1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_rack1" id="txt_rack1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_cstock1" id="txt_cstock1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_avail_stock1" id="txt_avail_stock1" value="" class="txtboxavrg" >
			<input type="hidden" name="hdn_txt_issu_qty1" id="hdn_txt_issu_qty1" value="" class="txtboxavrg"  style=" width:20px;"></td>
			<td><input type="text" name="txt_ord_qty1" id="txt_ord_qty1" value="" class="txtboxavrg"  readonly></td>
			<td><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg"  readonly="readonly"></td>
			<td><input type="text" name="txt_expiry1" id="txt_expiry1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_sr1" id="txt_sr1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_issu_qty1" id="txt_issu_qty1" value="" class="txtboxavrg" onKeyPress="return already_issue(1),numeric(event);" onChange="return stringchknum(this),quantity_cmp(1,this.value);" onDblClick="load_issueDetails(1);" ></td>
			
			<td><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="addmoreproduct();"/></td>
			<td><img src="../images/del.png" id="habitclear" name="habitclear"  onclick="clearproduct();"/></td>
		</tr> -->
		<?php
		for($im=1;$im<=350;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		
			<td  nowrap="nowrap"><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly">
			<input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly">
			<img src="../images/search.png" width="20" height="20"  title="Search" style=" cursor:pointer;" onClick="return search_action(<?php echo $im ?>);" >			</td>
			<td><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="txtboxavrg"  style=" width:50px;" readonly="readonly"></td>
			<td><input type="text" name="txt_mfg<?php echo $im ?>" id="txt_mfg<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_rack<?php echo $im ?>" id="txt_rack<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_cstock<?php echo $im ?>" id="txt_cstock<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_avail_stock<?php echo $im ?>" id="txt_avail_stock<?php echo $im ?>" value="" class="txtboxavrg"  readonly="readonly">
			<input type="hidden" name="hdn_txt_issu_qty<?php echo $im ?>" id="hdn_txt_issu_qty<?php echo $im ?>" value="" class="txtboxavrg"  style=" width:20px;"></td>
			<td><input type="text" name="txt_ord_qty<?php echo $im ?>" id="txt_ord_qty<?php echo $im ?>" value="" class="txtboxavrg"  readonly></td>
			<!--<input type="hidden" name="txt_ord_qty<?php echo $im ?>" id="txt_ord_qty<?php echo $im ?>" value="" class="txtboxavrg" >-->
			<td><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_expiry<?php echo $im ?>" id="txt_expiry<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_sr<?php echo $im ?>" id="txt_sr<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td><input type="text" name="txt_issu_qty<?php echo $im ?>" id="txt_issu_qty<?php echo $im ?>" value="" class="txtboxavrg" onClick="return load_counter_stock(<?php echo $im;?>)" onKeyPress="return already_issue(<?php echo $im;?>),numeric(event);" onChange="return stringchknum(this),quantity_cmp(<?php echo $im;?>,this.value);" onDblClick="load_issueDetails(<?php echo $im;?>);" ></td>
			
			<td><img src="../images/del.png" name="habitdel" width="24" id="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>
		</tr>
		<?php
		}
		?>
		</table>
        <table align="right"> <tr><td><div id="issue_qty_box" style="display:block; 
					padding: 8px 20px 5px 10px
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					width: 400px;'" >
					
					</div></td></tr></table>
  
    </fieldset></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td width="17%">&nbsp;</td>
			<td width="1%"></td>
			<td width="38%" align="right"><input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>
			<input type="submit" name="btn_approve" id="btn_approve" class="button1m" value="Approve" onClick="return fullvalid(this.id);" style=" display : none ">
			<input type="Button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style=" display : none "></td>
			<td width="39%" align="left"><input type="submit" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="4%">&nbsp;</td>
			<td width="1%"></td>
			
		</tr>
		</table>
		</div>
		</form>
		<table width="90%" align="center">
		<tr><td>
		<table id="counter_issue_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th >Issue Id </th>
		<th >Counter ID</th>
		<th >Order No</th>
		<th >Issued Date</th>
		<th >Status</th>
		<th >Approve Status</th>
		<th>Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >Issue Id </th>
		<th >Counter ID</th>
		<th >Order No</th>
		<th >Issued Date</th>
		<th >Status</th>
		<th >Approve Status</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table>
	</td></tr>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#counter_issue_grid').DataTable({
					 "order": [ 3, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 6 }],
					"sAjaxSource": "counter_issue_auto_grid.php"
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
function getnextcounterISSUE($conn)
	{
		
		$issue_id=getAfield($conn,"issue_id","godown.counter_issue_m","order by to_number(issue_id,'9999999999999999999999999') desc limit 1");
		$id=explode("/", $issue_id);
		
		$nxtid=$id[1]+1;
		
		$nxt_isu_id='ISU/'.$nxtid;
		
		return($nxt_isu_id);
	}
//echo 	$time_elapsed_secs = microtime(true) - $start;?>