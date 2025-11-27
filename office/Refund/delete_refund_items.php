<?php
	if(!isset($_SESSION))  session_start();

	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("../Counter/edit_color_change.js");
	include("../Refund/del_refund_items_ajax.js");
	include("../Counter/edit_color_change.js");

	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$cur_userid=getCurUserId();
	$CurUsId=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if(!$counter_index) $counter_index =8;
	 $current_shiftid = $_SESSION['shift_id_sess'];
	$roleid=$_SESSION['user_role'];
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_refund'];
	$_SESSION['pster_refund']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	//$flagfunc=1;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$refund_del_id=getNextDelRefundId($conn);
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;

	if($_SERVER['REQUEST_METHOD']=="POST")
	{
			$beg_wrk="BEGIN WORK";
			$ret_wrk="ROLLBACK WORK";
			$com_wrk="COMMIT WORK";

			$refund_del_date = isset($_POST['txt_date']) && $_POST['txt_date'] ?getdbdate(test_input($_POST['txt_date'] )):'null';
			$refund_id = isset($_POST['txt_refund_no']) && $_POST['txt_refund_no'] ?test_input($_POST['txt_refund_no'] ):'0';
			$txt_refund_date = isset($_POST['txt_refund_date']) && $_POST['txt_refund_date'] ?getdbdate(test_input($_POST['txt_refund_date'] )):'null';
			$txt_billno = isset($_POST['txt_billno']) && $_POST['txt_billno'] ? test_input($_POST['txt_billno']):'null';
			$billno_index = isset($_POST['billno_index']) && $_POST['billno_index'] ? test_input($_POST['billno_index'] ):'null';
			$txt_counter_id = isset($_POST['txt_counter_id']) && $_POST['txt_counter_id'] ? test_input($_POST['txt_counter_id'] ):'null';
			$txt_bill_date = isset($_POST['txt_bill_date']) && $_POST['txt_bill_date'] ?getdbdate(test_input($_POST['txt_bill_date'] )):'null';
			$counter_index = getAfield($conn,"counter_index","parameter.counter_m","where counter_id ='$txt_counter_id' ");

			$deduct_percent = isset($_POST['txt_deduct']) && $_POST['txt_deduct'] ?test_input($_POST['txt_deduct'] ):'0';
			$refund_amount = isset($_POST['txt_refund_amt']) && $_POST['txt_refund_amt'] ?test_input($_POST['txt_refund_amt'] ):'0';
			$cess_total = isset($_POST['txt_cess_tot']) && $_POST['txt_cess_tot'] ?test_input($_POST['txt_cess_tot'] ):'0';
			$reason = isset($_POST['txt_remarks']) && $_POST['txt_remarks'] ?test_input($_POST['txt_remarks'] ):'';
			$userid = $cur_userid;

			if(isset($_POST['butn_save']))
			{
				$error = 0;
				pg_query($conn,$beg_wrk);

				$refund_del_id=getNextDelRefundId($conn);
				if($refund_del_id  && $refund_del_date && $refund_id && $txt_refund_date && $txt_billno && $billno_index && $txt_counter_id && $txt_bill_date && $counter_index)
				{
					//echo "hiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiii";
					$fields = "refund_del_id, refund_del_date, counter_index, counter_id,
					billno, bill_index, refund_id, deduct_percent, refund_amount, reason, userid,cess_total";
					$values = "'$refund_del_id', '$refund_del_date', '$counter_index', '$txt_counter_id',
					'$txt_billno', '$billno_index', '$refund_id', '$deduct_percent', '$refund_amount', '$reason', '$userid', '$cess_total'";
					$main_insr =  InsertQry($conn,"counter.del_refund_m",$fields,$values);
					if($main_insr)
					{
						echo "<br>refund_index==".$refund_del_index = getAfield($conn,"refund_del_index","counter.del_refund_m","where refund_id = '$refund_id' ");
						$prod_num = isset($_POST['product_num']) && $_POST['product_num'] ?test_input($_POST['product_num'] ):' ';
						$prod_arr = split('~',$prod_num);
						$prod_arr[0] = 1;
						$listorder = 1;
						$refund_stat = 0;

						for($i=0; $i < count($prod_arr); $i++)
						{
							$product_index = isset($_POST['txt_product_code'.$prod_arr[$i]]) && $_POST['txt_product_code'.$prod_arr[$i]] ?test_input($_POST['txt_product_code'.$prod_arr[$i]] ):'0';
							$product_id =  getAfield($conn,"product_id","parameter.product_m","where product_index = '$product_index' ");
							$batch_id = isset($_POST['txt_batch'.$prod_arr[$i]]) && $_POST['txt_batch'.$prod_arr[$i]] ?test_input($_POST['txt_batch'.$prod_arr[$i]] ):'';
							$expiry_date = isset($_POST['txt_expiry'.$prod_arr[$i]]) && $_POST['txt_expiry'.$prod_arr[$i]] ?getdbexpiry(test_input($_POST['txt_expiry'.$prod_arr[$i]] )):'null';
							$sr = isset($_POST['txt_rate'.$prod_arr[$i]]) && $_POST['txt_rate'.$prod_arr[$i]] ?test_input($_POST['txt_rate'.$prod_arr[$i]] ):'0';
							$sold_qty = isset($_POST['txt_qty'.$prod_arr[$i]]) && $_POST['txt_qty'.$prod_arr[$i]] ?test_input($_POST['txt_qty'.$prod_arr[$i]] ):'0';
							$qty_returned = isset($_POST['txt_returned'.$prod_arr[$i]]) && $_POST['txt_returned'.$prod_arr[$i]] ?test_input($_POST['txt_returned'.$prod_arr[$i]] ):'0';
							$cess = isset($_POST['txt_cess'.$prod_arr[$i]]) && $_POST['txt_cess'.$prod_arr[$i]] ?test_input($_POST['txt_cess'.$prod_arr[$i]] ):'0';

							$fields2 =  "refund_del_index, refund_del_id, product_index, product_id,
							batch_id, expiry_date, sr, sold_qty, qty_returned, listorder,cess";
							$values2 =  "$refund_del_index, '$refund_del_id', '$product_index', '$product_id',
							'$batch_id', '$expiry_date', '$sr', '$sold_qty', '$qty_returned', $listorder,'$cess'";
							$dep_insr =  InsertQry($conn,"counter.del_refund_d",$fields2,$values2);
							if($dep_insr)
							{
								$error = 0;
								$listorder ++;

								$stock_godown = pg_query($conn,"SELECT stock_godown_m_index FROM godown.stock_godown_m where product_index = $product_index and batch_id = '$batch_id'");
								if(pg_num_rows($stock_godown))
								{
									if($stock_row = pg_fetch_object($stock_godown))
									{
										$stock_godown_m_index = $stock_row -> stock_godown_m_index;
										$fields4 = " counter_quantity = (counter_quantity - $qty_returned)";
										$sale_cnt_updt = UpdateQry($conn,"godown.stock_godown_d",$fields4,"WHERE stock_godown_m_index = $stock_godown_m_index  and counter_index = $counter_index ");
										if($sale_cnt_updt)
										{
											$error = 0;
										}
										else
										{
											pg_query($conn,$ret_wrk);
											$error = 1;
											break;
										}
									}
									else
									{
										pg_query($conn,$ret_wrk);
										$error = 1;
										break;
									}

								}
								else
								{
									pg_query($conn,$ret_wrk);
									$error=1;
									break;
								}

							}
							else
							{
								pg_query($conn,$ret_wrk);
								$error=1;
								break;
							}

						}

						if($error==0 && $main_insr)
						{
							$del_ref_d =  DeleteQry($conn,"counter.refund_d","where refund_id='$refund_id' ");
							if($del_ref_d==true)
							{
								$del_ref_m =  DeleteQry($conn,"counter.refund_m","where refund_id='$refund_id' ");
								if($del_ref_m==true)
								{
									$error = 0;
								}
								else
								{
									pg_query($conn,$ret_wrk);
									$error=1;
									break;
								}
							}
							else
							{
								pg_query($conn,$ret_wrk);
								$error=1;
								break;
							}
						}

					}
					else
					{
						pg_query($conn,$ret_wrk);
						$error=1;
						break;
					}
				}
				else
				{
					pg_query($conn,$ret_wrk);
					$error=1;
					break;
				}

				if($error == 1)
				{
					pg_query($conn,$ret_wrk);
					$dis_msg = "Operation failed !!!";
				}
				else if($error == 0)
				{
					pg_query($conn,$com_wrk);
					$dis_msg = "Deleted Successfully !!!";
				}

				if($dis_msg)
				{
					msgalert($dis_msg);
					print("<script> window.parent.location.href='delete_refund_items.php';</script>");
				}


			}

			/*if(isset($_POST['butn_save']) && $_POST['butn_save'] == "Save"  )
			{
					$error = 0;
					if($current_shiftid) $shift=$current_shiftid; else $shift ="1";
					pg_query ($conn, $beg_wrk);
					pg_query($conn,"LOCK TABLE counter.refund_m IN EXCLUSIVE MODE");
					$refund_del_id=getNextDelRefundId($conn);
					if($refund_id  && $refund_date && $counter_index && $billno && $bill_index && $userid )
					{
							$fields = "refund_id, refund_date, counter_index, counter_id,
											billno, bill_index, deduct_percent, refund_amount, reason, userid,shift,cess_total";
							$values = "'$refund_id', '$refund_date', '$counter_index', '$counter_id',
											'$billno', '$bill_index', '$deduct_percent', '$refund_amount', '$reason', '$userid','$shift','$cess_total'";

							pg_query($conn,"LOCK TABLE counter.refund_m IN EXCLUSIVE MODE");
							$main_insr =  InsertQry($conn,"counter.refund_m",$fields,$values);

							if($main_insr)
							{
									$refund_index = getAfield($conn,"refund_index","counter.refund_m","where refund_id = '$refund_id' and counter_index = $counter_index ");
									$prod_num = isset($_POST['product_num']) && $_POST['product_num'] ?test_input($_POST['product_num'] ):' ';
									$prod_arr = split('~',$prod_num);
									$prod_arr[0] = 1;
									$listorder = 1;
									$refund_stat = 0;
									for($i=0; $i < count($prod_arr); $i++)
									{
											$product_index = isset($_POST['txt_product_code'.$prod_arr[$i]]) && $_POST['txt_product_code'.$prod_arr[$i]] ?test_input($_POST['txt_product_code'.$prod_arr[$i]] ):'0';
											$product_id =  getAfield($conn,"product_id","parameter.product_m","where product_index = '$product_index' ");
											$batch_id = isset($_POST['txt_batch'.$prod_arr[$i]]) && $_POST['txt_batch'.$prod_arr[$i]] ?test_input($_POST['txt_batch'.$prod_arr[$i]] ):'';
											$expiry_date = isset($_POST['txt_expiry'.$prod_arr[$i]]) && $_POST['txt_expiry'.$prod_arr[$i]] ?getdbexpiry(test_input($_POST['txt_expiry'.$prod_arr[$i]] )):'null';
											$sr = isset($_POST['txt_rate'.$prod_arr[$i]]) && $_POST['txt_rate'.$prod_arr[$i]] ?test_input($_POST['txt_rate'.$prod_arr[$i]] ):'0';
											$sold_qty = isset($_POST['txt_qty'.$prod_arr[$i]]) && $_POST['txt_qty'.$prod_arr[$i]] ?test_input($_POST['txt_qty'.$prod_arr[$i]] ):'0';
											$qty_returned = isset($_POST['txt_returned'.$prod_arr[$i]]) && $_POST['txt_returned'.$prod_arr[$i]] ?test_input($_POST['txt_returned'.$prod_arr[$i]] ):'0';
											$cess = isset($_POST['txt_cess'.$prod_arr[$i]]) && $_POST['txt_cess'.$prod_arr[$i]] ?test_input($_POST['txt_cess'.$prod_arr[$i]] ):'0';

											if($product_index && $batch_id && $sr && $qty_returned >= 0 )
											{
													$refund_stat = 1;
													$fields2 =  "refund_index, refund_id, product_index, product_id,
																		batch_id, expiry_date, sr, sold_qty, qty_returned, listorder,cess";
													$values2 =  "$refund_index, '$refund_id', '$product_index', '$product_id',
																		'$batch_id', '$expiry_date', '$sr', '$sold_qty', '$qty_returned', $listorder,'$cess'";
													$dep_insr =  InsertQry($conn,"counter.refund_d",$fields2,$values2);
													if($dep_insr)
													{
															$error = 0;
															$listorder ++;

															////////godown stock

															$stock_godown = pg_query($conn,"SELECT stock_godown_m_index FROM godown.stock_godown_m where product_index = $product_index and batch_id = '$batch_id'");
															if(pg_num_rows($stock_godown))
															{
																	if($stock_row = pg_fetch_object($stock_godown))
																	{
																			$stock_godown_m_index = $stock_row -> stock_godown_m_index;
																			$fields4 = " counter_quantity = (counter_quantity + $qty_returned)";
																			$sale_cnt_updt = UpdateQry($conn,"godown.stock_godown_d",$fields4,"WHERE stock_godown_m_index = $stock_godown_m_index  and counter_index = $counter_index ");
																			if($sale_cnt_updt)
																					$error = 0;
																			else
																			{
																					$error = 1;
																					break;
																			}
																	}

															}

															///////

															$ret_stk_chk = pg_query($conn, "select * from counter.refund_stock where product_index = $product_index  and batch_id = '$batch_id'
															and sr = '$sr' ");
															if(!pg_num_rows($ret_stk_chk))
															{
																	$fields3 =  " product_index, product_id, batch_id, expiry_date,
																						sr, qty_in, qty_out, userid ";
																	$values3 =  " $product_index, '$product_id', '$batch_id', '$expiry_date',
																						'$sr', '$qty_returned', '0', '$userid' ";
																	$stock_insr =  InsertQry($conn,"counter.refund_stock",$fields3,$values3);
																	if($stock_insr)
																	$error =  0;
																	else
																	{
																			$error = 1;
																			break;
																	}

															}
															else
															{
																	if($stk_row = pg_fetch_object($ret_stk_chk))
																	$refund_stock_index = $stk_row -> refund_stock_index;

																	$fields3 = " expiry_date='$expiry_date', qty_in=(qty_in + $qty_returned), userid='$userid'";
																	$stock_upd=UpdateQry($conn,"counter.refund_stock",$fields3,"WHERE refund_stock_index='$refund_stock_index'");
																	if($stock_upd)
																	{
																			$error = 0;

																	}
																	else
																	{
																			$error  =  1;
																			break;
																	}
															}
													}
													else
													{
															$error =1;
															break;
													}
											}
									}

							}
							else
							$error = 1;
							$activityflag=2;
							$activity_table_name='counter.refund_m';
							$activity_table_index1=getmaximumvalue('refund_index',$activity_table_name,'');
							$activity_table_index=$activity_table_index1-1;
							$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
							if($error == 1)
							{
									pg_query($conn,$ret_wrk);
									$dis_msg = "Operation Failed";
							}
							else if($refund_stat == 0)
							{
									pg_query($conn,$ret_wrk);
									$dis_msg = "There is no product for refund!!!";

							}
							else if($refund_stat == 1 && $error ==0 && $activityqry==1)
							{
									pg_query($conn,$com_wrk);
									//$dis_msg = "The amount refunded successfully!!!";refund_bill_array_s.php
									echo "<script> alert('The amount refunded successfully!!');
									window.open('refund_bill_array_12-08-17.php?billid=$bill_index'); </script>";
									print("<script> window.parent.location.href='refund_items.php';</script>");
							}
					}
					else
					{
							$dis_msg = "Please correectly insert all mandatory input fields";

					}
			}*/

			//if($dis_msg)
			//msgalert($dis_msg);
	}
	////////////($_SERVER method if//////////
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">

	<!-- <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script> -->

	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<script>
		/*$(function() {
		$( "#txt_billno" ).autocomplete({
		source: 'refund_items_bill_search.php',
		data : {"counter_name":$("#cmb_counter option:selected").text()},
		minLength: 1
		});

	});*/
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////                                                     For  Counter Setting And  BillNo Box Enabling                                                    ///////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		function counter_setting(element)
		{
				if(element.value !=  0)
				{
						document.getElementById('txt_billno').value = "";
						document.getElementById('txt_billno').disabled = false;

				}
				else
				{
						document.getElementById('txt_billno').value = "";
						document.getElementById('txt_billno').disabled = true;
				}

		}

		function calculate_deduct()
		{
				var refund_date = document.getElementById('txt_date').value.trim();
				var bill_date = document.getElementById('txt_bill_date').value.trim();
				if(refund_date && bill_date)
				{
						no_of_days=dateDifference(refund_date,bill_date);
						if(no_of_days >21 )
						{
								document.getElementById('txt_deduct').value = 100;
								return;
						}
						else if(no_of_days <= 1)
						{
								document.getElementById('txt_deduct').value = 0;
								return;
						}
						else
						{
								deduct = (no_of_days-1)*5;
								document.getElementById('txt_deduct').value = deduct;
						}
				}
				else
				{
						document.getElementById('txt_deduct').value='';
				}
				return;
		}

		function toAmountCal(rowid)
		{
				var rate = parseFloat(document.getElementById('txt_rate'+rowid).value.trim());
				if(!rate) rate = 0;
				var returned_qty = parseFloat(document.getElementById('txt_returned'+rowid).value.trim());
				if(!returned_qty) returned_qty = 0;
				var actual_qty = parseFloat(document.getElementById('txt_qty'+rowid).value.trim());
				if(!actual_qty) actual_qty = 0;
				document.getElementById('txt_amount'+rowid).value = 0;
				if(returned_qty <= actual_qty)
				{
						tot_gst=document.getElementById('txt_gst'+rowid).value;

						if(tot_gst>0)
						{
						tot_gst_each=rate+(rate * tot_gst/100);
						//alert(tot_gst_each);
						}
						else
						{
						tot_gst_each=rate;
						}

						if(tot_gst==12 || tot_gst==18 || tot_gst==28)
						{
							cess1=((rate*returned_qty)/100);
							cess=cess1.toFixed(2);
							document.getElementById('txt_cess'+rowid).value=cess;
						}
						else
						{
						  cess=0;
						  document.getElementById('txt_cess'+rowid).value=cess.toFixed(2);
						}

						tot1=(tot_gst_each*returned_qty);
						tot1=tot1.toFixed(2);
						tot_withgst_cess=parseFloat(tot1)+parseFloat(cess);
						document.getElementById('txt_with_gst_amount'+rowid).value =tot_withgst_cess.toFixed(2);


						tot_withoutgst_cess=(rate*returned_qty);
						document.getElementById('txt_amount'+rowid).value =tot_withoutgst_cess.toFixed(2);
						toTotalReturned();
						return;
				}
				else
				{
						alert("The returned quantity must be smaller than or equal to Actual billed quantity");
						document.getElementById('txt_returned'+rowid).value = 0;
						document.getElementById('txt_returned'+rowid).focus();
						toTotalReturned();
						return;
				}
		}
		function toTotalReturned()
		{
				var prod_num = document.getElementById('product_num').value.trim();
				prod_arr = prod_num.split('~');
				prod_arr[0] = 1;
				var total = 0;
				var tot_gst=0;
				var pay_amount=0;
				var txt_cess_tot=0;
				for(i=0; i<prod_arr.length;i++)
				{
						amt = parseFloat(document.getElementById('txt_with_gst_amount'+prod_arr[i]).value.trim());
						if(amt>0)
						{
							pay_amount=pay_amount+amt;
						}

						txt_cess = parseFloat(document.getElementById('txt_cess'+prod_arr[i]).value.trim());
						if(txt_cess>0)
						{
							txt_cess_tot=txt_cess_tot+txt_cess;
						}

				}
				document.getElementById('txt_tot_returned').value= pay_amount.toFixed(2);
				document.getElementById('txt_cess_tot').value= txt_cess_tot.toFixed(2);
				toDeductedAmt();
				return;
		}
		function toDeductedAmt()
		{
				var deduct_percent = parseFloat(document.getElementById('txt_deduct').value.trim());
				if(!deduct_percent) deduct_percent = 0;
				var tot_returned_amt = parseFloat(document.getElementById('txt_tot_returned').value.trim());
				if(!tot_returned_amt) tot_returned_amt = 0;
				var billAmt = parseFloat(document.getElementById('txt_bill_amt').value.trim());
				if(!billAmt) billAmt = 0;
				document.getElementById('txt_net_amt').value = (billAmt - tot_returned_amt).toFixed(2);
				deduct_amt = (tot_returned_amt*deduct_percent)/100;
				document.getElementById('txt_ded_amt').value =  deduct_amt.toFixed(2);
				document.getElementById('txt_refund_amt').value = (tot_returned_amt - deduct_amt).toFixed(2);
				return;
		}
		function fullvalid(btnid)
		{
				if(document.getElementById('cmb_counter').value == 0)
				{
						alert("Please choose a counter  !!");
						document.getElementById('cmb_counter').focus();
						return false;
				}
				else if(!document.getElementById('txt_billno').value.trim())
				{
						alert("Please Enter a the number part of Bill Number !!");
						document.getElementById('txt_billno').focus();
						return false;
				}

				else if(!document.getElementById('txt_refund_amt').value || parseFloat(document.getElementById('txt_refund_amt').value)<=0)
				{
						alert("Please Enter The Quantity !!");
						return false;
				}

				else
				{
				//alert("in");
				//alert(btnid);
				if(btnid=='butn_save')
				{
				 //alert("1");
				 document.getElementById('butn_save').style.display='none';
				}

				return true;

				}
		}
		function resetall()
		{
			window.parent.location.href='refund_items.php';
		}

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
	<?php
	if($flagfunc)
	{
	?>
	<form id="frm" name="frm" method="post" action=""  >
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

	<input type="hidden" name="product_num" id="product_num" value="" >
	<input type="hidden" name="img_id" id="img_id" value="">
	<table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>DELETE REFUND DETAILS</b></td>
		</tr>
		<tr>
		<td colspan="4" >
		          <fieldset  class="fieldsetnew1" >
		        <table >
                  <tr>
                    <td colspan="6" ><legend>Refund Details</legend>
                        </td>
                  </tr>
                  <tr>
                    <td width="139" align="left">Refund Delete No <span class="mandatory">*</span></td>
                    <td width="15">:</td>
                    <td width="219" ><input type="text" name="txt_refund_del_no" id="txt_refund_del_no" class="txtbox" value="<?php echo $refund_del_id;?>"  maxlength="20" readonly="true" ></td>
                    <td width="87" align="left"> Date <span class="mandatory">*</span></td>
                    <td width="17" >:</td>
                    <td width="224" ><input type="text" name="txt_date" id="txt_date" value="<?php echo $curnt_date;?>" onBlur="checkDate(this);" class="txtbox"  maxlength="10" readonly="true">
                  <!--        <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                      <script type="text/javascript">
				Calendar.setup({
				inputField : "txt_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				});
			          </script>--></td>
                  </tr>

				  <tr>
                    <td width="139" align="left">Refund No <span class="mandatory">*</span></td>
                    <td width="15">:</td>
                    <td width="219" ><input type="text" name="txt_refund_no" id="txt_refund_no" class="txtbox" value=""  maxlength="20" onChange="return load_details('LoadRefundDate');"></td>
                    <td width="87" align="left"> Refund Date <span class="mandatory">*</span></td>
                    <td width="17" >:</td>
                    <td width="224" ><input type="text" name="txt_refund_date" id="txt_refund_date" value="" onBlur="checkDate(this);" class="txtbox"  maxlength="10" readonly="true">
                  </td>
                  </tr>

                  <tr>
                    <td  align="left">Bill No. <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td nowrap="nowrap" >
					<input name="txt_billno" id="txt_billno" class="txtbox" type="text"  autocomplete="off" size="10" maxlength="20" onKeyPress="return numeric(event) ;" readonly="true">
                    <input type="hidden" name="billno_index" id="billno_index" maxlength="20" class="txtbox" value="">
					<input type="hidden" name="txt_counter_id" id="txt_counter_id" maxlength="20" class="txtbox" value=""></td>
					<td  align="left"> Bill Date </td>
                    <td >&nbsp;</td>
                    <td ><input type="text" name="txt_bill_date"  id="txt_bill_date" class="txtbox"  readonly="true" ></td>
                  </tr>

                  <tr>
                    <td  align="left"> Deduct (%) <span class="mandatory">*</span></td>
                    <td colspan="2" >:
                    <input type="text" name="txt_deduct" id="txt_deduct" class="txtbox"  maxlength="15" onChange="" readonly="true"></td>
                    <td  align="left"> Remarks</td>
                    <td >:</td>
                    <td ><textarea name="txt_remarks" id="txt_remarks" cols="25" rows="3"></textarea></td>
                  </tr>
                  <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td align="right">&nbsp;</td>
                    <td align="left">&nbsp;</td>
                    <td>&nbsp;</td>
                    <td></td>
                  </tr>
                                                                    </table>
          </fieldset>
         </td>
   <td colspan="2"></td>
  </tr>

	  <tr>
		<td colspan="4" >
			<div style="overflow:auto;width=950px; ">
		    <fieldset   class="fieldsetnew1">

		   <table width="782">
					<tr>

						<td colspan="5" ><legend>Refund Bill Details</legend></td>
						 <td colspan="7"></td>
					</tr>
				<tr bgcolor="#CC9999">
					<th width="164" align="center" class="tdtr1s">Product Name</th>
					<th width="50" align="center" class="tdtr1s">Type</th>
					<th width="70" align="center" class="tdtr1s">Mfgr</th>
					<th width="70" align="center" class="tdtr1s">Batch ID</th>
					<th width="70" align="center" class="tdtr1s">Ex. Date</th>
					<th width="70" align="center" class="tdtr1s">MRP</th>
					<th width="70" align="center" class="tdtr1s">Rate</th>
					<th width="50" align="center" class="tdtr1s">Qty</th>
					<th width="50" align="center" class="tdtr1s">Return.</th>
					<th width="70" align="center" class="tdtr1s">Amount</th>
					<th width="0" bgcolor="#FFFFFF"></th>
				</tr>
				<tr id="added1">
					<td><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge12"  readonly="readonly" title="For choosing product Click on the search icon">
					<input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge12" readonly="readonly">
					</td>
					<td><input type="text" name="txt_type1" id="txt_type1" value="" class="textboxsmallpage" style="width:50px; " readonly="readonly"></td>
					<td><input type="text" name="txt_mfg1" id="txt_mfg1" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_batch1" id="txt_batch1" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_expiry1" id="txt_expiry1" value="" class="textboxsmallpage" readonly="readonly" ></td>
					<td><input type="text" name="txt_mrp1" id="txt_mrp1" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_rate1" id="txt_rate1" value="" class="textboxsmallpage" readonly="true"  >
					<input type="hidden" name="txt_gst1" id="txt_gst1" value="" class="textboxsmallpage" readonly="true"  >
					</td>
					<td><input type="text" name="txt_qty1" id="txt_qty1" value="" class="textboxsmallpage"  style="width:50px; " readonly ="true" ></td>
					<td><input type="text" name="txt_returned1" id="txt_returned1" value="" class="textboxsmallpage"  style="width:50px; " onKeyPress="return numeric(event);"  onChange =" toAmountCal(1);" readonly ="true"></td>
					<td><input type="text" name="txt_amount1" id="txt_amount1" value="" class="textboxsmallpage" readonly="true"  >
						<input type="hidden" name="txt_with_gst_amount1" id="txt_with_gst_amount1" value="" class="textboxsmallpage" readonly="true"  >
						<input type="hidden" name="txt_cess1" id="txt_cess1" value="" class="textboxsmallpage" readonly="true"  ></td>
					<!--<td><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="return addmoreproduct();"/></td>-->
				</tr>
				<?php
				for($im=2;$im<=50;$im++)
				{
				?>

				<tr id="<?php echo 'added'.$im;?>" style="display:none ">

					<td><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge12" title="For choosing product Click on the search icon" readonly="readonly">
					<input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly">
					</td>
					<td><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value=""  style="width:50px; " class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_mfg<?php echo $im ?>" id="txt_mfg<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_expiry<?php echo $im ?>" id="txt_expiry<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_mrp<?php echo $im ?>" id="txt_mrp<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_rate<?php echo $im ?>" id="txt_rate<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true">
					<input type="hidden" name="txt_gst<?php echo $im ?>" id="txt_gst<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true">
					</td>
					<td><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="textboxsmallpage"  style="width:50px; " onKeyPress="return numeric(event);" readonly ></td>
					<td><input type="text" name="txt_returned<?php echo $im ?>" id="txt_returned<?php echo $im ?>" value="" class="textboxsmallpage"  style="width:50px; " onKeyPress="return numeric(event);"  onChange =" toAmountCal(<?php echo $im ?>);" readonly ="true"></td>
					<td><input type="text" name="txt_amount<?php echo $im ?>" id="txt_amount<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true">
						<input type="hidden" name="txt_with_gst_amount<?php echo $im ?>" id="txt_with_gst_amount<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"  >
						<input type="hidden" name="txt_cess<?php echo $im ?>" id="txt_cess<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"  ></td>
					<!--<td><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>-->
				</tr>
				<?php
				}
				?>
				<tr >
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				</tr>
				</table>
		    </fieldset></div></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
		  <td height="182" colspan="4" ><fieldset  class="fieldsetnew1" >
            <table width="773" >
              <tr>
                <td colspan="4" ><legend>Refund Summary</legend>
                    </td>
              </tr>
              <tr>
                <td width="449" rowspan="5" align="left"></td>
                <td width="149" align="left">Bill Amount </td>
                <td width="6" >:</td>
                <td width="144"  ><input name="txt_bill_amt" id="txt_bill_amt" type="text" readonly="true"></td>
              </tr>
              <tr>
                <td  align="left">Total Returned </td>
                <td  >:</td>
                <td ><input name="txt_tot_returned" id="txt_tot_returned" type="text" readonly="true"></td>
              </tr>
              <tr>
                <td width="149" align="left">Deducted Amount </td>
                <td width="6" >:</td>
                <td width="144" ><input name="txt_ded_amt" id="txt_ded_amt" type="text" readonly="true"></td>
              </tr>
			     <tr>
                <td width="149"  align="left">Net Amount </td>
                <td width="6"  >:</td>
                <td width="144" ><input name="txt_net_amt" id="txt_net_amt" type="text" readonly="true"></td>
              </tr>
              <tr>
                <td  align="left">Refund Amount </td>
                <td  >:</td>
                <td ><input name="txt_refund_amt" id="txt_refund_amt" type="text" readonly="true"><input name="txt_cess_tot" id="txt_cess_tot" type="hidden" readonly="true"></td>
              </tr>

			    <tr>
                <td colspan="4" align="center">

              </tr>
            </table>
		    </fieldset></td>
		  <td colspan="2">&nbsp;</td>
	  </tr>
		<tr>
			<td width="17%">&nbsp;</td>
			<td width="1%"></td>
			<td width="36%" align="right">
			<input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>/>
			<input type="Button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style=" display : none "></td>
			<td width="40%" align="left"><input type="reset" class="button1m" name="butn_clear" id="butn_clear" value="Clear" onClick="return resetall();"/></td></td>
			<td width="5%">&nbsp;</td>
			<td width="1%"></td>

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
<?php
function getNextDelRefundId($conn)
{
		$cryr=date('y');
		$nxt_rf="SELECT refund_del_id
  			FROM counter.del_refund_m
			order by to_number(refund_del_id,'999999999999999999999999999999') desc limit 1";
		//$rslt=pg_query($conn,"select max(refund_index) as refund_index from counter.refund_m where refund_date=(select max(refund_date) from counter.refund_m) ");
		$rslt=pg_query($conn,$nxt_rf);
		$myRow=pg_fetch_object($rslt);
		$refund_del_id=$myRow->refund_del_id;
		//$refund_id=getAfield($conn,"refund_id","counter.refund_m","where refund_index=$refund_index");
		$id=explode("/", $refund_del_id);

		$nxtid=$id[1]+1;

		$nxt_isu_id='RETD/'.$nxtid;

		return($nxt_isu_id);
}
?>
