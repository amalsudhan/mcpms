<?php
$start = microtime(true);
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("../Counter/counter_sales_ajax.js");
	include("../Counter/counter_sales_ajax1.js");
	include("../Counter/mcpmsajaxcountrsale.js");
	include("../Counter/edit_color_change.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$CurUsId=getCurUserId();
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_cntrsale'];
	$_SESSION['pster_cntrsale']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update 
	$CurUserName=$_SESSION['kelerpuser'];
	$user_offtype_id=$_SESSION['office_type'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];

 $user_agent     =   $_SERVER['HTTP_USER_AGENT'];

function getOS() 
{ 

    global $user_agent;

    $os_platform    =   "Unknown OS Platform";

    $os_array       =   array(
                            '/windows nt 10/i'     =>  'Windows 10',
                            '/windows nt 6.3/i'     =>  'Windows 8.1',
                            '/windows nt 6.2/i'     =>  'Windows 8',
                            '/windows nt 6.1/i'     =>  'Windows 7',
                            '/windows nt 6.0/i'     =>  'Windows Vista',
                            '/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
                            '/windows nt 5.1/i'     =>  'Windows XP',
                            '/windows xp/i'         =>  'Windows XP',
                            '/windows nt 5.0/i'     =>  'Windows 2000',
                            '/windows me/i'         =>  'Windows ME',
                            '/win98/i'              =>  'Windows 98',
                            '/win95/i'              =>  'Windows 95',
                            '/win16/i'              =>  'Windows 3.11',
                            '/macintosh|mac os x/i' =>  'Mac OS X',
                            '/mac_powerpc/i'        =>  'Mac OS 9',
                            '/linux/i'              =>  'Linux',
                            '/ubuntu/i'             =>  'Ubuntu',
                            '/iphone/i'             =>  'iPhone',
                            '/ipod/i'               =>  'iPod',
                            '/ipad/i'               =>  'iPad',
                            '/android/i'            =>  'Android',
                            '/blackberry/i'         =>  'BlackBerry',
                            '/webos/i'              =>  'Mobile'
                        );

    foreach ($os_array as $regex => $value)
	 { 
        if (preg_match($regex, $user_agent))
		 {
            $os_platform    =   $value;
         }
    }   

    return $os_platform;

}



function getBrowser() 
{
    global $user_agent;
    $browser        =   "Unknown Browser";
	
    $browser_array  =   array(
                            '/msie/i'       =>  'Internet Explorer',
                            '/firefox/i'    =>  'Firefox',
                            '/safari/i'     =>  'Safari',
                            '/chrome/i'     =>  'Chrome',
                            '/edge/i'       =>  'Edge',
                            '/opera/i'      =>  'Opera',
                            '/netscape/i'   =>  'Netscape',
                            '/maxthon/i'    =>  'Maxthon',
                            '/konqueror/i'  =>  'Konqueror',
                            '/mobile/i'     =>  'Handheld Browser'
                        );

    foreach ($browser_array as $regex => $value) 
	{ 
        if (preg_match($regex, $user_agent))
		 {
            $browser    =   $value;
         }
    }

    return $browser;
}


 $user_os        =   getOS();
 $user_browser   =   getBrowser();

//$device_details =   "<strong>Browser: </strong>".$user_browser."<br /><strong>Operating System: </strong>".$user_os."";

//print_r($device_details);

//echo("<br /><br /><br />".$_SERVER['HTTP_USER_AGENT']."");

$current_shiftid = $_SESSION['shift_id_sess'];
 if($current_shiftid)  $shiftsel=$current_shiftid; else  $shiftsel ="1";
 
 $shiftname=getAfield($conn,"shift_value","parameter.shifttime","where shift_id=$shiftsel");
 

	
	if(isset($_POST['btn_show']))
	{
	$frm_date = isset($_POST['frm_date']) && $_POST['frm_date'] ?getdbdate(test_input($_POST['frm_date'])) :'';
	$to_date = isset($_POST['to_date']) && $_POST['to_date'] ?getdbdate(test_input($_POST['to_date'])) :'';
	$_SESSION['from_date'] = $frm_date ;
	$_SESSION['to_date'] = $to_date ;
	}
			
	if($counter_index=="") $counter_index =0;
	$HidnBill_Index = isset($_POST['bill_index']) && $_POST['bill_index'] ?test_input($_POST['bill_index']) :0;
	//echo "office_type=".$user_offtype_id."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc;
	
	////Current Shift
	 $current_shiftid = $_SESSION['shift_id_sess'];
	
	$pdt_value = isset($_POST['txt_product1']) && $_POST['txt_product1'] ?test_input($_POST['txt_product1']) :'null';
		/*if($user_offtype_id==3 && $sel_officeid)
	{
			//$counterid=getAfield($conn,"counter_index","security.officedetails","where officeid=$sel_officeid");
			//$_SESSION['counter_id']=$counterid;
			//$UsrOffi=getAfield($conn,"counter_name","parameter.counter_m","where counter_index=$counterid");
	}*/
	if($UsrOffiId==3)
	{
		$counter_index=$_SESSION['counter_id'];
		
	}
	if($counter_index)
	$counter_index=$counter_index;
	else
	$counter_index=8;
	$_SESSION['counter_index'] = $counter_index;
	$client_ip = $_SERVER['REMOTE_ADDR']; // Client IP
	if($counter_index)
	{
			$counter_name=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_index");
			$lbill_index=getlastbillno($conn);
			$lastbill_no=getAfield($conn,"billno","counter.sales_m","where bill_index='$lbill_index' and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)");
			$lastbillamt=getAfield($conn,"total","counter.sales_m","where billno='$lastbill_no' and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)");
			$nbillno =getnextbillno($conn);
			$billno = $counter_name.'/'.$nbillno;
			
			$shiftvalue=getAfield($conn,"shift_value","parameter.shifttime","where shift_id='$current_shiftid '");
			
			if(!$current_shiftid)
			{
			$currentdatebillamt=getAfield($conn,"sum(total)","counter.sales_m","where bill_date='$curnt_datedb' and counter_index=$counter_index and scheme_type is null and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)");
			$currentdatebillamt_system=getAfield($conn,"sum(total)","counter.sales_m","where client_ip ='$client_ip' and bill_date='$curnt_datedb' and counter_index=$counter_index and scheme_type is null and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)");
			$currentdaterefund=getAfield($conn,"sum(refund_amount)","counter.refund_m","where refund_date='$curnt_datedb' and counter_index=$counter_index ");
			}
			else
			{
			if($current_shiftid==3)
			{
			if($bill_time>='00:00:00')
			{
			$curnt_date=date('d/m/Y');
	
			$splitdate=explode('/',$curnt_date);
 			$newdate=$splitdate[0].'-'.$splitdate[1].'-'.$splitdate[2];
	  		$date = new DateTime($newdate);
			  $date->modify('-1 day');
			  $prev_date=$date->format('Y-m-d');	
			//$prev_date='2017-10-09';
			$currentdatebillamt=getAfield($conn,"sum(total)","counter.sales_m","where created between '$prev_date 18:00:00::timestamp' and '$curnt_datedb 08:00:00::timestamp'and counter_index=$counter_index and scheme_type is null and (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and shift='$current_shiftid'");

			$currentdatebillamt_system=getAfield($conn,"sum(total)","counter.sales_m","where client_ip ='$client_ip' and created between '$prev_date 18:00:00::timestamp' and '$curnt_datedb 08:00:00::timestamp'and counter_index=$counter_index and scheme_type is null and (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and shift='$current_shiftid'");

			$currentdaterefund=getAfield($conn,"sum(refund_amount)","counter.refund_m","where created between '$prev_date 18:00:00::timestamp' and '$curnt_datedb 08:00:00::timestamp'and counter_index=$counter_index and shift='$current_shiftid'");

			}
			else
			{
			$currentdatebillamt=getAfield($conn,"sum(total)","counter.sales_m","where bill_date='$curnt_datedb' and counter_index=$counter_index and scheme_type is null and (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and shift='$current_shiftid'");
			$currentdatebillamt_system=getAfield($conn,"sum(total)","counter.sales_m","where client_ip ='$client_ip' and bill_date='$curnt_datedb' and counter_index=$counter_index and scheme_type is null and (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and shift='$current_shiftid'");
			$currentdaterefund=getAfield($conn,"sum(refund_amount)","counter.refund_m","where refund_date='$curnt_datedb' and counter_index=$counter_index and shift='$current_shiftid'");
			}
			}
			else
			{
			$currentdatebillamt=getAfield($conn,"sum(total)","counter.sales_m","where bill_date='$curnt_datedb' and counter_index=$counter_index and scheme_type is null and (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and shift='$current_shiftid'");
			$currentdatebillamt_system=getAfield($conn,"sum(total)","counter.sales_m","where client_ip ='$client_ip' and bill_date='$curnt_datedb' and counter_index=$counter_index and scheme_type is null and (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and shift='$current_shiftid'");
			$currentdaterefund=getAfield($conn,"sum(refund_amount)","counter.refund_m","where refund_date='$curnt_datedb' and counter_index=$counter_index and shift='$current_shiftid'");
			}
			}
		 	
			//$currentdatebillamt=getAfield($conn,"sum(total)","counter.sales_m","where bill_date='$curnt_datedb' and counter_index=$counter_index  and scheme_type is null and (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and shift='$shiftsel'");
			
			if($_SERVER['REQUEST_METHOD']=="POST")
			{
					if(isset($_POST['btn_save']))
					{
					$beg_wrk="BEGIN WORK";
					$ret_wrk="ROLLBACK WORK";
					$com_wrk="COMMIT WORK";
					$client_ip = $_SERVER['REMOTE_ADDR']; // Client IP

					//$bill_date = isset($_POST['txt_bill_date']) && $_POST['txt_bill_date'] ?getdbdate(test_input($_POST['txt_bill_date'])) :'null';
					  $bill_date = isset($_POST['txt_bill_date']) && $_POST['txt_bill_date'] ?getdbdate(test_input($_POST['txt_bill_date'])) :$curnt_date;
					  $total = isset($_POST['txt_net_amt']) && $_POST['txt_net_amt'] ?test_input($_POST['txt_net_amt']) :0;
					 // $total = isset($_POST['txt_net_amt_gst']) && $_POST['txt_net_amt_gst'] ?test_input($_POST['txt_net_amt_gst']) :0;
					  $patient = isset($_POST['txt_patient']) && $_POST['txt_patient'] ?test_input($_POST['txt_patient']) : '';
					  $doctor = isset($_POST['txt_doctor']) && $_POST['txt_doctor'] ?test_input($_POST['txt_doctor']) : '';
					  $department = isset($_POST['txt_department']) && $_POST['txt_department'] ?test_input($_POST['txt_department']) : '';
					if($current_shiftid) $shift=$current_shiftid; else $shift ="1";
					  $bill_time=date('H:i:s');
					 $userid = $CurUsId;
					pg_query($conn,$beg_wrk);
					pg_query($conn,"LOCK TABLE counter.salescountup IN  EXCLUSIVE MODE");
					$nbillno =getnextbillno($conn);
					 $billno = $counter_name.'/'.$nbillno;
					if($billno && $bill_date && $total>0 && $userid)
					{
 
					
							//For Bill Holding

					        if($HidnBill_Index)
							{
							 $Exst_chk_hold_status = getAfield($conn,"billno","counter.sales_m","where bill_index=$HidnBill_Index and counter_sale_holdstatus=1");
							 $billno=$Exst_chk_hold_status;
							}
							if($Exst_chk_hold_status)
							{
							   $main=UpdateQry($conn,"counter.sales_m","counter_sale_holdstatus=0,total='$total',patient='$patient',doctor='$doctor',bill_date='$bill_date',bill_time='$bill_time',client_ip='$client_ip'","WHERE bill_index=$HidnBill_Index");
							   if($HidnBill_Index)
							   {
							    $ExtRow=ChekRowExist($conn,"bill_index","counter.sales_d","where bill_index=$HidnBill_Index");
							    if($ExtRow) $msg_delete=pg_query($conn,"delete from counter.sales_d where bill_index=$HidnBill_Index");
							   }
							   
							}
							else
							{
							$fields = "billno, bill_date, total, patient, doctor,shift,bill_time, counter_index, userid,department,client_ip";
							$values = "'$billno', '$bill_date', '$total', '$patient', '$doctor','$shift','$bill_time', '$counter_index', '$userid','$department','$client_ip'";
							pg_query($conn,"LOCK TABLE counter.sales_m IN  EXCLUSIVE MODE");
							$main=InsertQry($conn,"counter.sales_m",$fields,$values);
							}
							if($main)
							{
									$bill_index = getAfield($conn,"bill_index","counter.sales_m","where billno = '$billno' and counter_index = '$counter_index'  ");
									$prod_array = array();
									$product_num = isset($_POST['product_num']) && $_POST['product_num'] ? $_POST['product_num'] : '';
									$prod_array = explode('~',$product_num);
									$prod_array[0] = 1;
									$listorder = 1;
									//$StockQty= pg_query($conn,"SELECT counter_quantity from godown.stock_godown_d where stock_godown_m_index = $stock_godown_m_index  and counter_index = $counter_index");
												
									for($i = 0; $i < count($prod_array);$i++)
									{
											$product_index = isset($_POST['txt_product_code'.$prod_array[$i]]) && $_POST['txt_product_code'.$prod_array[$i]] ?test_input($_POST['txt_product_code'.$prod_array[$i]]) :0;
											$batch_id = isset($_POST['txt_batch'.$prod_array[$i]]) && $_POST['txt_batch'.$prod_array[$i]] ?test_input($_POST['txt_batch'.$prod_array[$i]]) :'';
											$quantity = isset($_POST['txt_qty'.$prod_array[$i]]) && $_POST['txt_qty'.$prod_array[$i]] ?test_input($_POST['txt_qty'.$prod_array[$i]]) :0;
											$amount = isset($_POST['txt_amount'.$prod_array[$i]]) && $_POST['txt_amount'.$prod_array[$i]] ?test_input($_POST['txt_amount'.$prod_array[$i]]) :0;
											$mrp = isset($_POST['txt_rate'.$prod_array[$i]]) && $_POST['txt_rate'.$prod_array[$i]] ?test_input($_POST['txt_rate'.$prod_array[$i]]) :0;
											$avail_qty = isset($_POST['txt_avail'.$prod_array[$i]]) && $_POST['txt_avail'.$prod_array[$i]] ?test_input($_POST['txt_avail'.$prod_array[$i]]) :0;
											$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id' and sel_price='$mrp'" );											 
											$Stock_Qty=getAfield($conn,"counter_quantity-sales_quantity ","godown.stock_godown_d ","where stock_godown_m_index = $Stock_godown_index and counter_index = $counter_index ");		
											if( $product_index && $batch_id && ($quantity<=$Stock_Qty ))
											{
													
													$product_id = getAfield($conn,"product_id","parameter.product_m","where product_index = '$product_index' ");
													$counter_id = getAfield($conn,"counter_id","parameter.counter_m","where counter_index = '$counter_index' ");
													
													
													$cgst = isset($_POST['txt_cgst'.$prod_array[$i]]) && $_POST['txt_cgst'.$prod_array[$i]] ?test_input($_POST['txt_cgst'.$prod_array[$i]]) :'';
													$sgst = isset($_POST['txt_cgst'.$prod_array[$i]]) && $_POST['txt_sgst'.$prod_array[$i]] ?test_input($_POST['txt_sgst'.$prod_array[$i]]) :'';
													$igst = isset($_POST['txt_cgst'.$prod_array[$i]]) && $_POST['txt_igst'.$prod_array[$i]] ?test_input($_POST['txt_igst'.$prod_array[$i]]) :'';
													$ugst = isset($_POST['txt_cgst'.$prod_array[$i]]) && $_POST['txt_ugst'.$prod_array[$i]] ?test_input($_POST['txt_ugst'.$prod_array[$i]]) :'';
													
													if(!$cgst)
													$cgst=0;
													if(!$sgst)
													$sgst=0;
													if(!$igst)
													$igst=0;
													if(!$ugst)
													$ugst=0;

													$fields2 = " bill_index, billno, product_index, product_id, 
													batch_id, counter_index, counter_id, quantity, amount, mrp, listorder,cgst,sgst,igst,ugst  ";
													$values2 = " '$bill_index', '$billno', '$product_index', '$product_id', 
													'$batch_id', '$counter_index', '$counter_id', '$quantity', '$amount', '$mrp', '$listorder' , '$cgst' , '$sgst' , '$igst' , '$ugst' ";
													
													$dep=InsertQry($conn,"counter.sales_d",$fields2,$values2);
													if($dep)
													{
															$listorder++;
															$stock_godown = pg_query($conn,"SELECT stock_godown_m_index FROM godown.stock_godown_m where product_index = $product_index and batch_id = '$batch_id' and sel_price='$mrp' ");
															if(pg_num_rows($stock_godown))
															{
																	if($stock_row = pg_fetch_object($stock_godown))
																	{
																			$stock_godown_m_index = $stock_row -> stock_godown_m_index;
																			$fields4 = " sales_quantity = (sales_quantity + $quantity)";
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
															else
															{
																	msgalert("The stocks not exist");
																	$error = 1;
																	break;
															}
													}
													else
													{
															$error = 1;
															pg_query($conn,$ret_wrk);
															break;
													}
													$error = 0;
											}
											else
											{
											$error = 1;
											}
									}
							}
							else
							{
									pg_query($conn,$ret_wrk);
									$error = 1;
							}
							$activityflag=2;
						$activity_table_name='counter.sales_m';
						$activity_table_index1=getmaximumvalue('bill_index',$activity_table_name,'');
						$activity_table_index=$activity_table_index1-1;
						$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$user_offtype_id,$remarks);
							if($error == 1 && $activityqry==0)
							{
									pg_query($conn,$ret_wrk);
									$dis_msg = "Operation failed !!!";
							}
							else if($error == 0 && $activityqry==1)
							{		
									$hold_state=getAfield($conn,"counter_sale_holdstatus","counter.sales_m","where billno='$billno'");
									if($hold_state=='' )
									{
									$counter_up = UpdateQry($conn,"counter.salescountup","nbillno = '$nbillno'","where counter_index = '$counter_index' ");
									}
									pg_query($conn,$com_wrk);
									//$dis_msg = "Saved Successfully!!";
									/*echo "<script> alert('Saved Successfully!!'); 
									window.open('print_bill_24-05.php?billid=$bill_index'); </script>";*//////////////////////////////////////for ubuntu
									/*echo "<script> alert('Saved Successfully!!'); 
									window.open('print_bill_19-06.php?billid=$bill_index'); </script>";
									print("<script> window.parent.location.href='counter_sales.php';</script>");*/
									
									if($user_os=='Ubuntu'|| $user_os=='Linux')
									{
									 echo "<script> alert('Saved Successfully!!'); 
									window.open('print_bill_gst_03-08.php?billid=$bill_index'); </script>";
									print("<script> window.parent.location.href='counter_sales_gst.php';</script>");
									}
									
									else
									{
									 echo "<script> alert('Saved Successfully!!'); 
									window.open('print_bill_07-08_windows.php?billid=$bill_index'); </script>";
									print("<script> window.parent.location.href='counter_sales_gst.php';</script>");
									}
									
									
									
									
							}
					
					}
					else
					{
							pg_query($conn,$ret_wrk);
							$dis_msg = "Please correctly input all mandaratory fields";
							//print("<script> return false;<//script>");
					}
					if($dis_msg)
					msgalert($dis_msg);
					$nbillno =getnextbillno($conn);
					$billno = $counter_name.'/'.$nbillno;
				}////////////($_SERVER method if////////// 
				
				///Bill Hold
				else if(isset($_POST['btn_hold']))
					{
					$beg_wrk="BEGIN WORK";
					$ret_wrk="ROLLBACK WORK";
					$com_wrk="COMMIT WORK";
					
					$bill_date = isset($_POST['txt_bill_date']) && $_POST['txt_bill_date'] ?getdbdate(test_input($_POST['txt_bill_date'])) :'null';
					$total = isset($_POST['txt_net_amt']) && $_POST['txt_net_amt'] ?test_input($_POST['txt_net_amt']) :0;
					$patient = isset($_POST['txt_patient']) && $_POST['txt_patient'] ?test_input($_POST['txt_patient']) : '';
					$doctor = isset($_POST['txt_doctor']) && $_POST['txt_doctor'] ?test_input($_POST['txt_doctor']) : '';
					if($current_shiftid) $shift=$current_shiftid; else $shift ="1";
					$bill_time=date('H:i:s');
					$userid = $CurUsId;
					pg_query($conn,$beg_wrk);
					pg_query($conn,"LOCK TABLE counter.salescountup IN  EXCLUSIVE MODE");
					$nbillno =getnextbillno($conn);
					$billno = $counter_name.'/'.$nbillno;//&& $total>0
					if($billno && $bill_date  && $userid)
					{
							
							$fields = "billno, bill_date, total, patient, doctor,shift,bill_time, counter_index, userid,counter_sale_holdstatus";
							$values = "'$billno', '$bill_date', '$total', '$patient', '$doctor','$shift','$bill_time', '$counter_index', '$userid',1";
							pg_query($conn,"LOCK TABLE counter.sales_m IN  EXCLUSIVE MODE");
							$main=InsertQry($conn,"counter.sales_m",$fields,$values);
							if($main)
							{
									$bill_index = getAfield($conn,"bill_index","counter.sales_m","where billno = '$billno' and counter_index = '$counter_index'  ");
									$prod_array = array();
									$product_num = isset($_POST['product_num']) && $_POST['product_num'] ? $_POST['product_num'] : '';
									$prod_array = explode('~',$product_num);
									$prod_array[0] = 1;
									$listorder = 1;
									//$StockQty= pg_query($conn,"SELECT counter_quantity from godown.stock_godown_d where stock_godown_m_index = $stock_godown_m_index  and counter_index = $counter_index");
												
									for($i = 0; $i < count($prod_array);$i++)
									{
											$product_index = isset($_POST['txt_product_code'.$prod_array[$i]]) && $_POST['txt_product_code'.$prod_array[$i]] ?test_input($_POST['txt_product_code'.$prod_array[$i]]) :0;
											$batch_id = isset($_POST['txt_batch'.$prod_array[$i]]) && $_POST['txt_batch'.$prod_array[$i]] ?test_input($_POST['txt_batch'.$prod_array[$i]]) :'';
											$quantity = isset($_POST['txt_qty'.$prod_array[$i]]) && $_POST['txt_qty'.$prod_array[$i]] ?test_input($_POST['txt_qty'.$prod_array[$i]]) :0;
											$amount = isset($_POST['txt_amount'.$prod_array[$i]]) && $_POST['txt_amount'.$prod_array[$i]] ?test_input($_POST['txt_amount'.$prod_array[$i]]) :0;
											$mrp = isset($_POST['txt_rate'.$prod_array[$i]]) && $_POST['txt_rate'.$prod_array[$i]] ?test_input($_POST['txt_rate'.$prod_array[$i]]) :0;
											$avail_qty = isset($_POST['txt_avail'.$prod_array[$i]]) && $_POST['txt_avail'.$prod_array[$i]] ?test_input($_POST['txt_avail'.$prod_array[$i]]) :0;
											$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id' and sel_price='$mrp'" );											 
											if($Stock_godown_index) $Stock_Qty=getAfield($conn,"counter_quantity-sales_quantity ","godown.stock_godown_d ","where stock_godown_m_index = $Stock_godown_index and counter_index = $counter_index ");		
											if( $product_index && $batch_id && ($quantity<=$Stock_Qty ))
											{
												$cgst = isset($_POST['txt_cgst'.$prod_array[$i]]) && $_POST['txt_cgst'.$prod_array[$i]] ?test_input($_POST['txt_cgst'.$prod_array[$i]]) :'';
												$sgst = isset($_POST['txt_cgst'.$prod_array[$i]]) && $_POST['txt_sgst'.$prod_array[$i]] ?test_input($_POST['txt_sgst'.$prod_array[$i]]) :'';
												$igst = isset($_POST['txt_cgst'.$prod_array[$i]]) && $_POST['txt_igst'.$prod_array[$i]] ?test_input($_POST['txt_igst'.$prod_array[$i]]) :'';
												$ugst = isset($_POST['txt_cgst'.$prod_array[$i]]) && $_POST['txt_ugst'.$prod_array[$i]] ?test_input($_POST['txt_ugst'.$prod_array[$i]]) :'';
												
													if(!$cgst)
													$cgst=0;
													if(!$sgst)
													$sgst=0;
													if(!$igst)
													$igst=0;
													if(!$ugst)
													$ugst=0;
													
													$product_id = getAfield($conn,"product_id","parameter.product_m","where product_index = '$product_index' ");
													$counter_id = getAfield($conn,"counter_id","parameter.counter_m","where counter_index = '$counter_index' ");
													$fields2 = " bill_index, billno, product_index, product_id, 
													batch_id, counter_index, counter_id, quantity, amount, mrp, listorder ,cgst,sgst,igst,ugst";
													$values2 = " '$bill_index', '$billno', '$product_index', '$product_id', 
													'$batch_id', '$counter_index', '$counter_id', '$quantity', '$amount', '$mrp', '$listorder' , '$cgst' , '$sgst' , '$igst' , '$ugst'";
													
													$dep=InsertQry($conn,"counter.sales_d",$fields2,$values2);
													if($dep)
													{
															$listorder++;
															
													}
													else
													{
															$error = 1;
															pg_query($conn,$ret_wrk);
															break;
													}
													$error = 0;
											}
											else
											{
											$error = 1;
											}
									}
							}
							else
							{
									pg_query($conn,$ret_wrk);
									$error = 1;
							}
						$activityflag=2;
						$activity_table_name='counter.sales_m';
						$activity_table_index1=getmaximumvalue('bill_index',$activity_table_name,'');
						$activity_table_index=$activity_table_index1-1;
						$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$user_offtype_id,$remarks);
							if($error == 1 && $activityqry==0)
							{
									pg_query($conn,$ret_wrk);
									$dis_msg = "Operation failed !!!";
							}
							else if($error == 0 && $activityqry==1)
							{
									$counter_up = UpdateQry($conn,"counter.salescountup","nbillno = '$nbillno'","where counter_index = '$counter_index' ");
									pg_query($conn,$com_wrk);
									//$dis_msg = "Saved Successfully!!";
									echo "<script> alert('Bill Hold Successfully!!');  </script>";
									/*window.open('bill_print.php?billid=$bill_index');*/
									print("<script> window.parent.location.href='counter_sales_gst.php';</script>");
							}
					
					}
					else
					{
							pg_query($conn,$ret_wrk);
							$dis_msg = "Please correctly input all mandaratory fields";
							//print("<script> return false;<//script>");
					}
					if($dis_msg)
					msgalert($dis_msg);
					$nbillno =getnextbillno($conn);
					$billno = $counter_name.'/'.$nbillno;
				}////////////($_SERVER method if////////// 
				
				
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
 function pdtautocomplete(val,str)
{

  var value=document.getElementById('counter').value;//alert(value);
   $(document).ready(function(){
  $("#txt_product"+val).autocomplete({
        source: 'searchpdt_man.php?counter_id='+value, // The source of the AJAX results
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

	</script>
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
					function autosearch(val,kv)
					{
						//alert(' v = '+val+' kv '+kv.keyCode);
						counter_index=document.getElementById('txt_counter_index').value.trim(); 
						var i=0;
						if (kv.keyCode == 113) //alert("F2"); 
						{
							window.open("counter_sales_search.php?row_id="+val+"&counter_index="+ counter_index ,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
							 
						}
						
					}
/***********************************************************************************************/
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
								//alert("cxzzzzzzzzzz");
								 //var btnid="btn_save";
								 //fullvalid(btnid)
								  document.getElementById("btn_save").focus();
								 /*var valsave=confirm("Do yo want to save");
								 if(valsave==true)
								 {
								  return true;
								 }
								 else
								 return false;*/
								}
								}
							
						});
						/****************************************************************************************************************************/
					function checksameval(id)
					{ 
						var index=document.getElementById('txt_index'+id).value; 
						var num=document.getElementById('product_num').value;
						split_value=new Array();
							split_value=num.split('~')
							split_value[0]=1; 
							var len=split_value.length;	
							for(var i=1;i<len;i++)
							{
							 if(id==len)
							 {
								if(document.getElementById('txt_index'+id).value==document.getElementById('txt_index'+i).value)
								{ 
									alert("The Product is Already Existed");
									clear_tbl_row(id);
									document.getElementById('txt_product'+id).focus();
									return false;
								}
							}
						 else
						 {
						   if(document.getElementById('txt_index'+id).value==document.getElementById('txt_index'+(i+1)).value)
								{ 
									alert("The Product is Already Existed");
									clear_tbl_row(id);
									document.getElementById('txt_product'+id).focus();
									return false;
								}
						 }
								
							}
					}
										/****************************************************************************************************************************/

					function resetall()
					{
							window.parent.location.href='counter_sales_gst.php';
					}
										/****************************************************************************************************************************/
	function fullvalid(btnid)
	{
														
							var btnvlue=document.getElementById(btnid).value;
							if(!document.getElementById('txt_bill_date').value.trim())
							{
									alert("Bill date must be filled out!!!!!");
									document.getElementById('txt_bill_date').focus();
									return false;
							}
							
							else if(product_exst_chk()==false)
							{
									return false;
							}
							
							else if(amount_chk()==false)
							{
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
	    for(var i=1; i<=len; i++) {
	
	    var newval=i-1;
	    var Orgvaluel=sp_vluArray[newval];
		
		if(i>1) var valuel=Orgvaluel;
		else var valuel=i;
		if(document.getElementById('txt_product_code'+valuel).value && document.getElementById('txt_batch'+valuel).value) {
		//alert(document.getElementById('txt_prod_code'+valuel).value);
		myuid[i]=document.getElementById('txt_product_code'+valuel).value;
		mybatchid[i]=document.getElementById('txt_batch'+valuel).value;
		//alert("i==="+i)
			for(var k=1;k<i;k++)
			{
				//alert("Inside k="+k);
				if(document.getElementById('txt_product_code'+valuel).value  && document.getElementById('txt_batch'+valuel).value)
				{
					var uids=document.getElementById('txt_product_code'+valuel).value;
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
			if(btnvlue=='Save')
			{
			document.getElementById('btn_save').style.display='none';
			}
			else
			{
			document.getElementById('btn_save').style.display="";
			}
				
				return true;
			}
			else
			return false;
							
							// goaction_print();
		}
		
		function fullvalidhold(btnid)
		{
											
			var btnvlue=document.getElementById(btnid).value;
			if(!document.getElementById('txt_bill_date').value.trim())
			{
					alert("Bill date must be filled out!!!!!");
					document.getElementById('txt_bill_date').focus();
					return false;
			}
			var  val = show_confirm(btnvlue);
			if(val==true)
			{
			if(btnvlue=='Hold')
			{
			document.getElementById('btn_hold').style.display='none';
			}
			else
			{
			document.getElementById('btn_hold').style.display="";
			}
				return true;
			}
			else
			return false;
							
		}
							/****************************************************************************************************************************/
				
	function show_confirm(button_name)
	{
		
		//alert (button_name);
			if(button_name == "Save")
			{
			  // alert (button_name);
				var r=confirm("Do you want to Save ..?");
	     	}
			else if(button_name == "Update")
			{
				var r=confirm("Do you want to Update ..?");
			}
			else if(button_name == "Approve")
			{
		      var r=confirm("Do you want to Approve ..?");
			}
			else if(button_name == "Hold")
			{
		      var r=confirm("Do you want to Hold this Bill ..?");
			}
			if (r==true)
				return true;
			else
				return false;
	}
					
						/****************************************************************************************************************************/
					
					
					function search_action(row_id)
					{
							counter_index=document.getElementById('txt_counter_index').value.trim();
							window.open("counter_sales_search.php?row_id="+row_id+"&counter_index="+ counter_index ,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
							
					}
						/****************************************************************************************************************************/
					
					////to find total amount of product
					/*function total_amt(id)
					{

							var qty=parseFloat(document.getElementById('txt_qty'+id).value.trim());
							var rate=parseFloat(document.getElementById('txt_rate'+id).value.trim());
							if(!qty)  
							qty=0;
							if(!rate)
							rate=0;
							amt=qty*rate; 
							document.getElementById('txt_amount'+id).value=amt.toFixed(2);
							grand_total();
							
							
					}*/
					function expiry_check(id)
					{

							var expiry=document.getElementById('txt_expiry'+id).value;
							var today = new Date();
							var dd = today.getDate();
							var mm = today.getMonth()+1; //January is 0!
							
							var yyyy = today.getFullYear();
							if(dd<10){
								dd='0'+dd;
							} 
							if(mm<10){
								mm='0'+mm;
							} 
							var todaydb =yyyy+'/'+mm;
							
  								var expirydb=expiry.split("/").reverse().join("/");
							if(expirydb < todaydb)
							{
							alert("Product Expired!!!!!!!!!!!!!!!!!");
							}
									
					}
					function total_amt(id)
					{

							var qty=parseFloat(document.getElementById('txt_qty'+id).value.trim());
							var rate=parseFloat(document.getElementById('txt_rate'+id).value.trim());
							/*var rate=parseFloat(document.getElementById('txt_rate'+id).value.trim());*/
							if(!qty)  
							qty=0;
							if(!rate)
							rate=0;
									//document.getElementById('txt_amount'+id).value=amt.toFixed(2);*/
									
									var gst_rate=document.getElementById('txt_gst'+id).value; 
									if(gst_rate>0)
									{
									tot_gst_each=rate+(rate * gst_rate/100);
									}
									else
									{
									tot_gst_each=rate;
									}
									amt=qty*tot_gst_each; 
									document.getElementById('txt_amount'+id).value=amt.toFixed(2);
								    grand_total();
							
							
					}
						/****************************************************************************************************************************/
					
					/*function grand_total()
					{
							var times=document.getElementById("product_num").value;
							split_value=new Array();
							split_value=times.split('~')
							split_value[0]=1;
							var tot=0;
							var taxable_amount=0;
							var tot_gst=0;
							for(i=0; i<split_value.length;i++)
							{
									ind_qty=parseFloat(document.getElementById('txt_amount'+split_value[i]).value.trim());
									var gst_rate=document.getElementById('txt_gst'+split_value[i]).value; 
									if(!ind_qty)
									ind_qty=0;
									tot=tot+ind_qty;
									if(gst_rate>0)
									{
									tot_gst_each=ind_qty * gst_rate/100;
									}
									else
									{
									tot_gst_each=0;
									}
									tot_gst=tot_gst+tot_gst_each;
									pay_amount=tot+tot_gst; 
																		
							}
							document.getElementById('txt_net_amt').value=tot.toFixed(2);
							document.getElementById('txt_net_amt_gst').value=pay_amount.toFixed(2);
					}*/
					function grand_total()
					{
							var times=document.getElementById("product_num").value;
							split_value=new Array();
							split_value=times.split('~')
							split_value[0]=1;
							var tot=0;
							for(i=0; i<split_value.length;i++)
							{
									ind_qty=parseFloat(document.getElementById('txt_amount'+split_value[i]).value.trim());
									if(!ind_qty)
									ind_qty=0;
									tot=tot+ind_qty;
									
							}
							document.getElementById('txt_net_amt').value=tot.toFixed(2);
					}
						/****************************************************************************************************************************/

					function addmoreproduct()
					{
							prod_exst= product_exst_chk();
							amnt_chk=amount_chk();
							if(prod_exst==true && amnt_chk==true)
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
									clear_tbl_row(timesdis);
									document.getElementById('added'+timesdis).style.display="";
									vlaid=times+'~'+timesdis;
									document.getElementById("product_num").value=vlaid;
							}
							else
							return false;
							
					}
						/****************************************************************************************************************************/
					
					function delproduct(id)
					{
							var times=document.getElementById("product_num").value;
							var sp_vlu=times.split('~');
							var len=sp_vlu.length;
							var dispvl="";
							for(var j=0;j<=len-1;j++)
							{
									if(sp_vlu[j]==id)
									{
											clear_tbl_row(id);
											document.getElementById('added'+id).style.display="none";
											sp_vlu[j]=0;
									}
									if(sp_vlu[j]!="")
									{
											dispvl=dispvl+'~'+sp_vlu[j];
									}
							}
							document.getElementById("product_num").value=dispvl;
							grand_total();
					}
						/****************************************************************************************************************************/

					function clear_tbl_row(id)
					{		//alert(id);
							document.getElementById('txt_product'+id).value='';
							document.getElementById('txt_product_code'+id).value='';
							document.getElementById('txt_type'+id).value='';
							document.getElementById('txt_mfg'+id).value='';
							document.getElementById('txt_batch'+id).value='';
							document.getElementById('txt_rack'+id).value='';
							document.getElementById('txt_expiry'+id).value='';
							document.getElementById('txt_mrp'+id).value='';
							document.getElementById('txt_rate'+id).value='';
							document.getElementById('txt_qty'+id).value='';
							document.getElementById('txt_amount'+id).value='';
							document.getElementById('txt_avail'+id).value='';
							document.getElementById('txt_gst'+id).value='';
							document.getElementById('txt_index'+id).value='';
					}
						/****************************************************************************************************************************/

					function product_exst_chk()
					{
							var times=document.getElementById("product_num").value; 
							split_value=new Array();
							split_value=times.split('~')
							split_value[0]=1;
							data_missing=0;
							for(i=0; i<split_value.length;i++)
								{
										var avail_qty=document.getElementById('txt_avail'+split_value[i]).value;
										var enterd_qty=document.getElementById('txt_qty'+split_value[i]).value;
										if(!document.getElementById('txt_product_code'+split_value[i]).value.trim())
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
										else if(parseInt(enterd_qty,10)>parseInt(avail_qty,10))
										{
										alert("Quantity entered is greater than available stock");
										document.getElementById('txt_qty'+split_value[i]).value="";
										document.getElementById('txt_qty'+split_value[i]).focus();
										data_missing=1;
										break;
										}
										else if(parseInt(enterd_qty,10)==0)
										{
										alert("Please Enter A Valid Quantity");
										document.getElementById('txt_qty'+split_value[i]).value="";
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
					
					/*****************************************************************************************************************************/
									
					function amount_chk()
					{
					//alert("haii");
					var times=document.getElementById("product_num").value; 
							split_value=new Array();
							split_value=times.split('~')
							split_value[0]=1;
							data_missing=0;
					for(i=0; i<split_value.length;i++)
								{
								        //var avail_qty=document.getElementById('txt_avail'+split_value[i]).value;
										//var enterd_qty=document.getElementById('txt_qty'+split_value[i]).value;
										var qty=parseFloat(document.getElementById('txt_qty'+split_value[i]).value.trim());
										var rate=parseFloat(document.getElementById('txt_rate'+split_value[i]).value.trim());
										var gst_rate=document.getElementById('txt_gst'+split_value[i]).value; 
										
										if(!qty)  
										qty=0;
										if(!rate)
										rate=0;
										
										if(gst_rate>0)
											{
											tot_gst_each=rate+(rate * gst_rate/100);
											}
									else
											{
											tot_gst_each=rate;
											}
									amt1=qty*tot_gst_each; 
									amt=amt1.toFixed(2);
									
									    //alert(qty);
										//alert(rate);
										//alert(gst_rate);
										//alert(amt1);
										//alert(amt);
										
										var txt_amount=parseFloat(document.getElementById('txt_amount'+split_value[i]).value.trim());
										//alert(txt_amount);
										if(txt_amount!=amt)
										{
												alert('Please verify the quanity and Amount');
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
					/*****************************************************************************************************************************/
					
						/****************************************************************************************************************************/
//to compare available stock and entered quantity/
					function cmp_qty(id)
					{
					
							var avail_qty=document.getElementById('txt_avail'+id).value;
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
										/****************************************************************************************************************************/

					function clearproduct1()
					{
							document.getElementById('txt_product1').value='';
							document.getElementById('txt_product_code1').value='';
							document.getElementById('txt_type1').value='';
							document.getElementById('txt_mfg1').value='';
							document.getElementById('txt_rack1').value='';
							document.getElementById('txt_batch1').value='';
							document.getElementById('txt_expiry1').value='';
							document.getElementById('txt_mrp1').value='';
							document.getElementById('txt_rate1').value='';
							document.getElementById('txt_qty1').value='';
							document.getElementById('txt_amount1').value='';
							document.getElementById('txt_avail1').value='';
							document.getElementById('txt_gst1').value='';
							document.getElementById('txt_net_amt').value='';
							document.getElementById('txt_index1').value='';
							grand_total();
							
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
			<?php MasterPageHeader("../");?>
			<?php
			if($flagfunc)
			{
			?>
			<br><br><br><br>
			<?php 
				
				/*if($pdt_value)
				{
					$sel_cmp=pg_query($conn,"select * from parameter.product_m where description='$pdt_value'");
						while($prodct=pg_fetch_array($sql_pro))
						{
							$product_index=$prodct['product_index'];
							$description=$prodct['description'];
							$ptype=$prodct['ptype'];
							$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
							$product_display=$description."  ".$ptype."(Company :".$company.")";
								echo "<option value=$product_index >$product_display</option>";
							
						}
				}*/
			 ?>
			<input type="hidden" name="product_num" id="product_num" value="">
			<input type="hidden" name="counter" id="counter" value="<?php echo $counter_index;?>">
			<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
				<tr class="headerrow">
					<td colspan="" align="center"><font color="#CC0000" ><?php echo "Shift:  ".$shiftname ?></font></td>
					<td colspan="4" align="center">COUNTER SALE</td>
				</tr>
				<tr>
				<td colspan="4" class="labels">
				<fieldset class="fieldsetnew1">
				
				<table align="center">
				
					<tr>
					  <td colspan="6" >	<legend>Sales Bill</legend>
					  <input type="hidden" name="txt_counter_index" id="txt_counter_index" value="<?php echo $counter_index;?>">
					   <input type="hidden" name="bill_index" id="bill_index" value="">
					</tr>
					<tr>
					<td width="73" align="left">Bill No. </td>
					  <td width="4">:</td>
					<td width="172" ><input type="text" name="txt_bill_no" id="txt_bill_no" class="txtbox" value="<?php echo $billno; ?>"  maxlength="20"   readonly="true"></td>
					<td  align="left">Date <span class="error">*</span></td>
					<td >:</td>
					<td ><input type="text" name="txt_bill_date" id="txt_bill_date" value="<?php echo $curnt_date;?>" onBlur="checkDate(this);" class="txtbox"  maxlength="10" readonly="readonly">
					<!--  <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
					  <script type="text/javascript">
						Calendar.setup({
						inputField : "txt_bill_date",
						ifFormat : "%d/%m/%Y",
						button : "cal1"
						}); 
					  </script>-->
					  </td>
					  <div id="status_div" style="display:none">
					<td width="15" align="left"></td>
					<td width="0"></td>
					<td width="79"></td>
					
					</div>
				</tr>
				<tr>
					<td  align="left">Patient</td>
					<td >:</td>
					<td ><input name="txt_patient" type="text" id="txt_patient" class="txtbox"></td>
					<td width="51" align="left">Doctor</td>
					<td width="24" >:</td>
					<td width="190" ><input name="txt_doctor" type="text" id="txt_doctor" class="txtbox"> <input type="hidden" name="img_id" id="img_id" value=""></td>
					
				</tr>
				
				<tr>
					<td  align="left">Department</td>
					<td >:</td>
					<td ><input name="txt_department" type="text" id="txt_department" class="txtbox"></td>
					
				</tr>
				
				
				
				
				</table>
			</fieldset></td>
		   <td colspan="2"></td>
		  </tr>
		  
			  <tr>
				<td colspan="4" class="labels"><fieldset class="fieldsetnew1" >
				<table width="1024">
					<tr>
						<td colspan="5" ><legend>Bill Details</legend></td>
						 <td colspan="7"></td>
					</tr>
				<tr bgcolor="#CC9999">
					<th width="234" align="center" class="tdtr1s">Product Name</th>
					<th width="50" align="center" class="tdtr1s">Type</th>
					<th width="70" align="center" class="tdtr1s">Manufacturer</th>
					<th width="70" align="center" class="tdtr1s">Batch ID</th>
					<th width="70" align="center" class="tdtr1s">Rack</th>
					<th width="70" align="center" class="tdtr1s">Expiry Date</th>
					<th width="70" align="center" class="tdtr1s">MRP</th>
					<th width="70" align="center" class="tdtr1s">Rate</th>
					<th width="100" align="center" class="tdtr1s">Available Stock</th>
					<th width="70" align="center" class="tdtr1s">Quantity</th>
					<th width="70" align="center" class="tdtr1s">Amount</th>
										
					<th width="20" bgcolor="#FFFFFF"></th>
				</tr>
				<tr id="added1">
					<td nowrap="nowrap"><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge12" title="For choosing product Click on the search icon" onKeyPress="return pdtautocomplete(1,this.value);" onKeyUp="return autosearch(1,event);" onChange="load_pdt_details('Pdt_details',1,this.value);" >					  
					<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(1);" title="Search" style=" cursor:pointer; ">
					<input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge12" readonly="readonly">
					<input type="hidden" name="txt_index1" id="txt_index1" value="" class="txtboxlarge12">
				  </td><td><input type="text" name="txt_type1" id="txt_type1" value="" class="textboxsmallpage" style="width:50px; " readonly="readonly"></td>
					<td><input type="text" name="txt_mfg1" id="txt_mfg1" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_batch1" id="txt_batch1" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_rack1" id="txt_rack1" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_expiry1" id="txt_expiry1" value="" class="textboxsmallpage" readonly="readonly" ></td>
					<td><input type="text" name="txt_mrp1" id="txt_mrp1" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_rate1" id="txt_rate1" value="" class="textboxsmallpage" readonly="true"  ></td>
					<td><input type="text" name="txt_avail1" id="txt_avail1" value="" class="textboxsmallpage"  style="width:100px; " readonly="readonly"  >
					<input type="hidden" name="txt_cgst1" id="txt_cgst1" value="" class="textboxsmallpage"  style="width:100px; " readonly="readonly"  >
					<input type="hidden" name="txt_sgst1" id="txt_sgst1" value="" class="textboxsmallpage"  style="width:100px; " readonly="readonly"  >
					<input type="hidden" name="txt_igst1" id="txt_igst1" value="" class="textboxsmallpage"  style="width:100px; " readonly="readonly"  >
					<input type="hidden" name="txt_ugst1" id="txt_ugst1" value="" class="textboxsmallpage"  style="width:100px; " readonly="readonly"  >
					<input type="hidden" name="txt_gst1" id="txt_gst1" value="" class="textboxsmallpage"  style="width:100px; " readonly="readonly"  ></td>
					<td><input type="text" name="txt_qty1" id="txt_qty1" value="" class="textboxsmallpage" onKeyPress="return numeric(event);"  onKeyUp="expiry_check(1);total_amt(1);return autosearchenter(1,event);"  autocomplete="off" onCopy="return false" onPaste="return false"  ></td>
					<td><input type="text" name="txt_amount1" id="txt_amount1" value="" class="textboxsmallpage" readonly="true"  ></td>
						
					<td><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="return addmoreproduct();"/></td> 
					<td width="78"><img src="../images/del.png" id="habitclear" name="habitclear"  onclick="clearproduct1();"/></td>
				</tr>
				<?php
				for($im=2;$im<=50;$im++)
				{
				?>
				
				<tr id="<?php echo 'added'.$im;?>" style="display:none ">
				
					<td nowrap="nowrap"><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge12" title="For choosing product Click on the search icon" onKeyPress="return pdtautocomplete('<?php echo $im ?>',this.value);" onKeyUp="return autosearch('<?php echo $im ?>',event);" onChange="load_pdt_details('Pdt_details','<?php echo $im ?>',this.value)" >
					<input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly" ><input type="hidden" name="txt_index<?php echo $im ?>" id="txt_index<?php echo $im ?>" value="" class="txtboxlarge12">
					<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search<?php echo $im ?>" title="Search" style=" cursor:pointer;" onClick="return search_action(<?php echo $im ?>);">
					</td>
					<td><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value=""  style="width:50px; " class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_mfg<?php echo $im ?>" id="txt_mfg<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_rack<?php echo $im ?>" id="txt_rack<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_expiry<?php echo $im ?>" id="txt_expiry<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_mrp<?php echo $im ?>" id="txt_mrp<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_rate<?php echo $im ?>" id="txt_rate<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_avail<?php echo $im ?>" id="txt_avail<?php echo $im ?>" value="" class="textboxsmallpage" style="width:100px;" readonly="readonly">
					<input type="hidden" name="txt_cgst<?php echo $im ?>" id="txt_cgst<?php echo $im ?>" value="" class="textboxsmallpage" style="width:100px;" readonly="readonly">
					<input type="hidden" name="txt_sgst<?php echo $im ?>" id="txt_sgst<?php echo $im ?>" value="" class="textboxsmallpage" style="width:100px;" readonly="readonly">
					<input type="hidden" name="txt_igst<?php echo $im ?>" id="txt_igst<?php echo $im ?>" value="" class="textboxsmallpage" style="width:100px;" readonly="readonly">
					<input type="hidden" name="txt_ugst<?php echo $im ?>" id="txt_ugst<?php echo $im ?>" value="" class="textboxsmallpage" style="width:100px;" readonly="readonly">
					<input type="hidden" name="txt_gst<?php echo $im ?>" id="txt_gst<?php echo $im ?>" value="" class="textboxsmallpage" style="width:100px;" readonly="readonly"></td>

					<td><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="textboxsmallpage" onKeyPress="return numeric(event);"  autocomplete="off"  onKeyUp="expiry_check(<?php echo $im ?>);total_amt(<?php echo $im ?>);return autosearchenter('<?php echo $im ?>',event);"></td>
					<td><input type="text" name="txt_amount<?php echo $im ?>" id="txt_amount<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"></td>
					
					
					<td><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>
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
				<tr >
				  <td colspan="7"><div align="right">Net Amount : </div></td>
				  <td><input type="text" name="txt_net_amt" id="txt_net_amt" value="" class="textboxsmallpage" readonly="true"  ></td>
				  <td><input type="hidden" name="txt_net_amt_gst" id="txt_net_amt_gst" value="" class="textboxsmallpage" readonly="true"  ></td>
				  <td></td>
				</tr>
				</table>
			</fieldset></td>
			<td colspan="2"></td>
			</tr>
				<tr>
				  <td>&nbsp;</td>
				  <td></td>
				  <td align="right">&nbsp;</td>
				  <td align="left">&nbsp;</td>
				  
			  </tr>
			  <tr>
				  <td colspan="3"></font></i>
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<font color="blue"><center><font size="3"><b>Total Amt(This System): Rs.<?php print($currentdatebillamt_system);?></b></font></center></font></i></td>
				  
			  </tr>
				<tr>
					<!--<td width="17%">&nbsp;</td>-->
					<td width="1%"><i><font color="#FF0000"><font size="2">Last Bill No: <?php print($lastbill_no);?></font></font></i>
					</td><td width="1%"><i><font color="#FF0000"><font size="2">Last Bill Amount: Rs.<?php print($lastbillamt);?></font></font></i></td>
					<td width="1%" nowrap="nowrap"><i><font color="#FF0000"><font size="2">Total  Amount: Rs.<?php print($currentdatebillamt);?></font>
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i><font color="#FF0000"><font size="2">Total  Refund: Rs.<?php print($currentdaterefund);?></font></font></i></td>
					
					<td width="1%" align="left" nowrap="nowrap">
                    <input type="submit" name="btn_save" id="btn_save" value="Save"  onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>
                    <input type="submit" name="btn_hold" id="btn_hold" value="Hold" onClick="return fullvalid(this.id);"  <?php if($updatefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> >
					
					<input type="submit" name="btn_approve" id="btn_approve" class="button1m" value="Approve" onClick="return fullvalid(this.id);" style=" display : none ">
					<input type="Button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style=" display : none ">
					 
				<input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();">				    </td>
				</tr>
				</table>
				<table width="93%" align="center">
		<tr>
		<td>
		<style>
    /* Container Styling */
    .bill-container {
        width: 60%;
        margin: 20px auto;
        padding: 20px;
        background: linear-gradient(135deg, #ffffff, #f2f2f2);
        border-radius: 12px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        text-align: center;
        transition: all 0.3s ease-in-out;
    }

    /* Hover Effect for Smooth Transition */
    .bill-container:hover {
        transform: scale(1.02);
        box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.2);
    }

    /* Title Styling */
    .bill-title {
        font-size: 20px;
        font-weight: bold;
        color: #007bff;
        padding: 10px 0;
        border-bottom: 2px solid #007bff;
        transition: all 0.3s ease-in-out;
    }

    /* Details Section */
    .bill-details {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        padding: 15px;
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0px 3px 6px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease-in-out;
    }

    /* Bill Item Styling */
    .bill-item {
        font-size: 16px;
        font-weight: bold;
        color: #d9534f;
        padding: 8px 15px;
        border-radius: 6px;
        background: #f8d7da;
        flex: 1;
        margin: 5px;
        text-align: center;
        transition: all 0.3s ease-in-out;
    }

    /* Hover Effect for Each Bill Item */
    .bill-item:hover {
        background: #f1b0b7;
        transform: scale(1.05);
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.15);
    }

    /* Responsive Layout */
    @media (max-width: 768px) {
        .bill-container {
            width: 90%;
        }

        .bill-details {
            flex-direction: column;
        }

        .bill-item {
            width: 100%;
        }
    }

</style>

<!-- Bill Amount Section -->
<div class="bill-container">
    <div class="bill-title">
        Total Amt (This System): Rs. <?php print($currentdatebillamt_system); ?>
    </div>

    <div class="bill-details">
        <div class="bill-item">
            Last Bill No: <?php print($lastbill_no); ?>
        </div>
        <div class="bill-item">
            Last Bill Amount: Rs. <?php print($lastbillamt); ?>
        </div>
        <div class="bill-item">
            Total Amount: Rs. <?php print($currentdatebillamt); ?>
        </div>
        <div class="bill-item">
            Total Refund: Rs. <?php print($currentdaterefund); ?>
        </div>
    </div>
</div>

		<table id="counter_sale_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	<th>From Date</th><th><input type="text" name="frm_date" id="frm_date" value="<?php if($frm_date) echo getdisplaydate($frm_date); else echo '';?>" onBlur="checkDate(this);"></th>
	<th>To Date</th><th><input type="text" name="to_date" id="to_date" value="<?php if($to_date) echo getdisplaydate($to_date); else echo '';?>" onBlur="checkDate(this);"></th>
	<th><input type="Submit" name="btn_show" id="btn_show" value="Show"></th>
	<th></th>
	  <tr >
		<th width="30%" align="left">Bill Number</th>
		<th width="15%" align="left">Date</th>
		<th width="15%" align="left">Amount</th>
        <th width="35%"align="left">User</th>
		<th width="35%" align="left">Created Time</th>
		<th width="16%" align="left">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="30%" align="left">Bill Number</th>
		<th width="15%" align="left">Date</th>
		<th width="15%" align="left">Amount</th>
        <th width="15%"align="left">User</th>
		<th width="35%" align="left">Created Time</th>
		<th width="16%" align="left">Edit</th>
	</tr>
	</tfoot>
	</table>
	<?php
	if($frm_date && $to_date)
	{
	?>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#counter_sale_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 5 }],
					"sAjaxSource": "counter_sale_grid_all.php"
				});
				
		  		$('#counter_sale_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#counter_sale_grid tbody,tfoot').css(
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
?>
		<script type="text/javascript">
		$(document).ready(
		function(){
				$('#counter_sale_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 5 }],
					"sAjaxSource": "counter_sale_grid.php"
				});
				
		  		$('#counter_sale_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#counter_sale_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	<?php
	}
	?>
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
		<?php 
}

function getnextbillno($conn)
{
	global $counter_index ;
	global $counter_name;
	
	$cryr=date('y');
	//$counter="Counter1";
	$rslt=pg_query($conn,"select nbillno  from counter.salescountup where  counter_index='$counter_index' ");
	if($myRow=pg_fetch_object($rslt))
	$nbillno=$myRow->nbillno;
	$nxtid=$nbillno+1;
	return($nxtid);
}?>

<?php
//////////////////////////////////////////////////////////////function for getting last bill index of the current user
function getlastbillno($conn)
{
	global $counter_index ;
	global $counter_name;
	global $CurUsId;
	$cryr=date('y');
	//$counter="Counter1";
	$rslt=pg_query($conn,"select max(bill_index) as maxbillindex from counter.sales_m where  counter_index='$counter_index' and (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and scheme_type is null");
	if($myRow=pg_fetch_object($rslt))
	$lastbill_index=$myRow->maxbillindex;
	//$nxtid=$nbillno+1;
	return($lastbill_index);
}
?>