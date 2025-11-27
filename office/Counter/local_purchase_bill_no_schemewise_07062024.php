<?php
	$start = microtime(true);
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	//include("../Counter/counter_sales_ajax.js");
    include("../Counter/counter_sales_ajax_07062024.js");

	include("../Counter/counter_sales_ajax1.js");
	include("../Counter/localpurchasehold_ajax.js");
	include("../Counter/edit_color_change.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$curnt_datedb=date('Y-m-d');
	$CurUsId=getCurUserId();
	$roleid=$_SESSION['user_role']; 
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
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
	if($counter_index=="") $counter_index =0;
	$pdt_value = isset($_POST['txt_product1']) && $_POST['txt_product1'] ?test_input($_POST['txt_product1']) :'null';
	$HidnBill_Index = isset($_POST['bill_index']) && $_POST['bill_index'] ?test_input($_POST['bill_index']) :0;
	//$bill_date = isset($_POST['txt_bill_date']) && $_POST['txt_bill_date'] ?$_POST['txt_bill_date'] :$curnt_date;
	$bill_date = isset($_POST['txt_bill_date']) && $_POST['txt_bill_date'] ?getdbdate(test_input($_POST['txt_bill_date'])) :$curnt_date;
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;

function medisep_balance($scheme_id,$scheme_type)//medisep balance amount
{
    $conn=dbconnect();
    //scheme_inde=47 is MEDISEP
    $Total_Scheme_Receipt_Amount=getAfield($conn,"sum(amount)","counter.scheme_amount_receipt","where scheme_type=1 and cancel_flag is null ");
    $Total_thisyear=getAfield($conn,"sum(total)","counter.sales_m","where scheme_type='$scheme_type' and hold_status!=1 and cancel_flag!=3 and scheme_index=$scheme_id");
    if($Total_Scheme_Receipt_Amount>=$Total_thisyear)
    $current_yr_blnce=$Total_Scheme_Receipt_Amount-$Total_thisyear;
    else  $current_yr_blnce=0;
    if($current_yr_blnce>0) return $current_yr_blnce;
    else return 0;

}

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
	 $current_shiftid = $_SESSION['shift_id_sess'];
	if($counter_index)
	{
			$counter_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index=$counter_index");
			$lbill_index=getlastbillno($conn);
			$lastbill_no=getAfield($conn,"billno","counter.sales_m","where bill_index='$lbill_index' ");
			$lastbillamt=getAfield($conn,"total","counter.sales_m","where billno='$lastbill_no' and scheme_type is not null and (hold_status is null or hold_status=0) ");
			$currentdatebillamt=getAfield($conn,"sum(total)","counter.sales_m","where bill_date='$curnt_datedb' and scheme_type is not null and (hold_status is null or hold_status!=1)");
			
			$split=explode('/',$lastbill_no);
			$splitnew=$split[0];
			/*if($splitnew=='PP')
			{
			$nbillnopp =getnextbillno1($conn);
			}
			$nbillno =getnextbillno($conn,$scheme );
			$billno = 'LP'.'/'.$nbillno;*/
			if($_SERVER['REQUEST_METHOD']=="POST")
			{
					if(isset($_POST['btn_save']) || isset($_POST['btn_hold']))
					{
					$beg_wrk="BEGIN WORK";
					$ret_wrk="ROLLBACK WORK";
					$com_wrk="COMMIT WORK";
					
					$bill_date = isset($_POST['txt_bill_date']) && $_POST['txt_bill_date'] ?getdbdate(test_input($_POST['txt_bill_date'])) :'null';
					$total = isset($_POST['txt_net_amt']) && $_POST['txt_net_amt'] ?test_input($_POST['txt_net_amt']) :0;
					$patient = isset($_POST['txt_patient']) && $_POST['txt_patient'] ?test_input($_POST['txt_patient']) : '';
					$doctor = isset($_POST['txt_doctor']) && $_POST['txt_doctor'] ?test_input($_POST['txt_doctor']) : '';
					$type = isset($_POST['sel_type']) && $_POST['sel_type'] ?test_input($_POST['sel_type']) : '';
					$scheme = isset($_POST['sel_scheme']) && $_POST['sel_scheme'] ?test_input($_POST['sel_scheme']) :0;
					$card_num= isset($_POST['txt_card_num']) && $_POST['txt_card_num'] ?test_input($_POST['txt_card_num']) : '';
					$ip_num= isset($_POST['txt_ip_num']) && $_POST['txt_ip_num'] ?test_input($_POST['txt_ip_num']) : '';
					$pay_type = isset($_POST['pay_type']) && $_POST['pay_type'] ?test_input($_POST['pay_type']) :0;//1-not paid 2-by chq 3-by cash
					$deduct = isset($_POST['deduct']) && $_POST['deduct'] ?test_input($_POST['deduct']) :0;//1-not paid 2-by chq 3-by cash
					$remarks = isset($_POST['remarks']) && $_POST['remarks'] ?test_input($_POST['remarks']) :"";//1-not paid 2-by chq 3-by cash
					$schmreason = isset($_POST['schmreason']) && $_POST['schmreason'] ?test_input($_POST['schmreason']) :"";
					$billno = isset($_POST['txt_bill_no']) && $_POST['txt_bill_no'] ?test_input($_POST['txt_bill_no']) :"";
					$billsplit=explode('/',$billno);
					$billsplitnew=$billsplit[0];
					if($current_shiftid) $shift=$current_shiftid; else $shift ="1";
					$bill_time=date('H:i:s');
					$userid = $CurUsId;
                    
					
					pg_query($conn,$beg_wrk);
					pg_query($conn,"LOCK TABLE counter.salescountup IN  EXCLUSIVE MODE");
					//$nbillno =getnextbillno($conn);
					//$billno = $counter_name.'/'.'LP'.'/'.$nbillno;
					$bill_number=explode('/',$billno);
					if($bill_number[0]=='PP')
					{
					$nbillno =getnextbillno1($conn);
					}
					else
					{
					$nbillno =getnextbillno($conn,$scheme);
					}
					if(!$bill_number[0] || $bill_number[0]=='undefined') $bill_number[0]='LP';
					echo $billno =$bill_number[0].'/'.$nbillno;
					
					if(!$scheme) $scheme=0;
					
					//if(!$scheme) $scheme="NULL"
					if($billno && $bill_date && $total>0 && $userid && $pay_type)
					{
					
					
					      if(isset($_POST['btn_hold'])) $holdstatus=1;
						  else $holdstatus=2;    //////////////////////////////////    for save- hold status=2,hold- hold status=1, save after hold- hold status=0
							if($HidnBill_Index)
							{
							 $Exst_chk_hold_status = getAfield($conn,"billno","counter.sales_m","where bill_index=$HidnBill_Index and hold_status=1");
							 $billno=$Exst_chk_hold_status;
							 
							}
							if($Exst_chk_hold_status)
							{
							   $main=UpdateQry($conn,"counter.sales_m","hold_status=0,total='$total',bill_date='$bill_date',bill_time='$bill_time'","WHERE bill_index=$HidnBill_Index");
							   if($HidnBill_Index)
							   {
							    $ExtRow=ChekRowExist($conn,"bill_index","counter.sales_d","where bill_index=$HidnBill_Index");
							    if($ExtRow) $msg_delete=pg_query($conn,"delete from counter.sales_d where bill_index=$HidnBill_Index");
							   }
							}
							else
							{
                                if($scheme==47)//MEDISEP
                                {
                                   $medisep_regno = isset($_POST['medisep_regno']) && $_POST['medisep_regno'] ?test_input($_POST['medisep_regno']) :"";//medisep_regno if scheme MEDISEP

                                    if($medisep_regno!='')
                                    {
                                            $medisep_bala=medisep_balance($scheme,$type);
                                            if($medisep_bala>0)
                                            {
                                                $fields = "billno, bill_date, total, patient, doctor,shift,bill_time, counter_index, userid,scheme_type,scheme_index,card_num,ip_num,paystatus,deduction,remarks,reasonforothers,hold_status,medisep_regno";
                                                $values = "'$billno', '$curnt_datedb', '$total', '$patient', '$doctor','$shift','$bill_time', '$counter_index', '$userid','$type','$scheme','$card_num','$ip_num',$pay_type,$deduct,'$remarks','$schmreason',$holdstatus,'$medisep_regno'";
                                                pg_query($conn,"LOCK TABLE counter.sales_m IN  EXCLUSIVE MODE");
                                                $main=InsertQry($conn,"counter.sales_m",$fields,$values);
                                            }
                                            else
                                            {
                                                msgalert("Available Balance is Exceed");///MEDISEP Registration Number is Nil
                                                $error = 1;
                                                
                                            }
                                    }
                                    else{
                                        msgalert("MEDISEP Registration Number is Nil");///
                                        $error = 1;

                                    }
                                }
                                else
                                {

                                        $fields = "billno, bill_date, total, patient, doctor,shift,bill_time, counter_index, userid,scheme_type,scheme_index,card_num,ip_num,paystatus,deduction,remarks,reasonforothers,hold_status";
                                        $values = "'$billno', '$curnt_datedb', '$total', '$patient', '$doctor','$shift','$bill_time', '$counter_index', '$userid','$type','$scheme','$card_num','$ip_num',$pay_type,$deduct,'$remarks','$schmreason',$holdstatus";
                                        pg_query($conn,"LOCK TABLE counter.sales_m IN  EXCLUSIVE MODE");
                                        $main=InsertQry($conn,"counter.sales_m",$fields,$values);
                                }
							}
							if($main)
							{
									$billexist=getAfield($conn,"bill_index","counter.sales_d","where billno='$billno'");
									/*if($billexist)
									{
									$bill_number=explode('/',$billno);
									$new_bill_num=$bill_number[1]+1;
									//$billno=$bill_number[0].'/'.$new_bill_num;
									$billno=$bill_number[0].'/'.$new_bill_num;
									}
									else
									{
									$billno=$billno;
									}*/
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
											$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id' and sel_price='$mrp' " );											 
											$Stock_Qty=getAfield($conn,"counter_quantity ","godown.stock_godown_d ","where stock_godown_m_index = $Stock_godown_index and counter_index=$counter_index " );			
											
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
											if( $product_index && $batch_id && ($quantity<=$Stock_Qty ))
											{
													
													$product_id = getAfield($conn,"product_id","parameter.product_m","where product_index = '$product_index' ");
													$counter_id = getAfield($conn,"counter_id","parameter.counter_m","where counter_index = '$counter_index' ");
													
													
																										
													$fields2 = " bill_index, billno, product_index, product_id, 
													batch_id, counter_index, counter_id, quantity, amount, mrp, listorder,cgst,sgst,igst,ugst  ";
													$values2 = " '$bill_index', '$billno', '$product_index', '$product_id', 
													'$batch_id', '$counter_index', '$counter_id', '$quantity', '$amount', '$mrp', '$listorder' , '$cgst' , '$sgst' , '$igst' , '$ugst' ";
													
													$dep=InsertQry($conn,"counter.sales_d",$fields2,$values2);
													if($dep)
													{
															$listorder++;
															if(isset($_POST['btn_save'])=="Save")
															{
																$stock_godown = pg_query($conn,"SELECT stock_godown_m_index FROM godown.stock_godown_m where product_index = $product_index and batch_id = '$batch_id' and sel_price='$mrp'");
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
									$hold_state=getAfield($conn,"hold_status","counter.sales_m","where billno='$billno'");
									echo "hlooo".$scheme_index=getAfield($conn,"scheme_index","counter.sales_m","where billno='$billno'");
									
									if($billsplitnew=='PP' && ($hold_state==1 || $hold_state==2))
									{
									$nbillnopp =getnextbillno1($conn);
									
									$counter_up = UpdateQry($conn,"counter.salescountup","nbillno =$nbillnopp ","where counterid='PP' ");
									
									}
									/*else if($billsplitnew=='PP' && $hold_state==0)
									{
									getnextbillno1($conn);
									}*/
									else if($billsplitnew=='LP' && ($hold_state==1 || $hold_state==2))
									{
									$nbillno_sp=explode('/',$billno);
									$up_billno=$nbillno_sp[2];
									$counter_up = UpdateQry($conn,"counter.lp_sales_countup","last_billno = '$up_billno'","where scheme_index=$scheme_index ");
									}
									pg_query($conn,$com_wrk);
									//$dis_msg = "Saved Successfully!!";
									if(isset($_POST['btn_hold'])=="Hold")
									{
									
									echo "<script> alert('Bill Hold Successfully!!');  </script>";
									}
									else
									{
									/*echo "<script> alert('Saved Successfully!!'); 
									window.open('bill_print.php?billid=$bill_index'); </script>";
									*/
									/*echo "<script> alert('Saved Successfully!!'); 
									window.open('bill_print_local.php?billid=$bill_index'); </script>";*/
									echo "<script> alert('Saved Successfully!!'); 
									window.open('print_bill_local_medisep.php?billid=$bill_index'); </script>"; /////////////////////////////fro windows               //print_bill_local_19-06.php
									
									
									}
									print("<script> window.parent.location.href='local_purchase_bill_no_schemewise_07062024.php';</script>");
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
					$nbillno =getnextbillno($conn,$scheme);
					$billno = 'LP'.'/'.$nbillno;
				}////////////($_SERVER method if////////// 
			}
			
		?>
		<html>
		<head>
		<link rel="stylesheet" href="../css/jquery.css">
		<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
		<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
		<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
		
		
		
			<title>Govt.Medical College Hospital</title>
			<script src="../js/jquery2.js"></script>
			<script src="../js/jquery3.js"></script>
			<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
			<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
				
			<!--<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
			<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
			<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
			<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">-->
		<script>
		
	/*function pdtautocomplete(val,str)
		{ 
		$(function() {
	
			$( "#txt_product"+val).autocomplete({
			source: 'searchpdt_man.php',
			minLength: 1
			});
			
		});
		
		}*/
		
		
/*function pdtautocomplete(val,str)
		{
		$(function() {
		$("#txt_product"+val).autocomplete({
        source: 'searchpdt_man.php',
        minLength: 1,
        select: function(event, ui) {
    	  $("#txt_product"+val).val(ui.item.dataEmp);
		        }
   		 });
		  });
		
		}
*/
function pdtautocomplete(val,str)
{
var value=document.getElementById('counter').value;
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
						/*$(document).keypress(function(k)
						{
							
							//console.log(k.keyCode);			
								if (k.keyCode == 13) 
								{
								addmoreproduct();
								}
						});*/
						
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
					/*function autosearchenter(val,kv)
					{
					
					$(document).keypress(function(k)
						{
							
							//console.log(k.keyCode);			
								if (k.keyCode == 13) 
								{
								var avail_qty=document.getElementById('txt_avail'+val).value;
								var enterd_qty=document.getElementById('txt_qty'+val).value;
								if(parseInt(enterd_qty,10)<=parseInt(avail_qty,10))
								{
								addmoreproduct();
								}
								else return false;
								}
						});
					}*/
					function resetall()
					{
							window.parent.location.href='local_purchase_bill_no_schemewise.php';
					}
					/*function validatefields()
					{
					if(document.getElementById('sel_scheme').value==0)
						{
						alert("Please Select Scheme");
						return false;
						}
						else if(!document.getElementById('txt_ip_num').value)
						{
						alert("Please Enter IP number");
						return false;
						}
						else
						return true;
					}*/
					function fullvalid(id)
					{
						var btnvlue=document.getElementById(id).value; 
							var type=document.getElementById('sel_type').value;
														
							if(!document.getElementById('txt_bill_date').value.trim())
							{
									alert("Bill date must be filled out!!!!!");
									document.getElementById('txt_bill_date').focus();
									return false;
							}
							else if(!document.getElementById('txt_bill_no').value.trim())
							{
									alert("Bill Number Is Invaid");
									document.getElementById('txt_bill_no').focus();
									return false;
							}
							
							else if(type=='L')
							{
								if(document.getElementById('sel_scheme').value==0)
								{
									alert("please select scheme");
									document.getElementById('sel_scheme').focus();
									return false;
								}
								else if(!document.getElementById('txt_ip_num').value)
								{
								alert("Please Enter IP number");
								document.getElementById('txt_ip_num').focus();
								return false;
								}
								else if(!document.getElementById('txt_card_num').value)
								{
								alert("Please Enter Card number");
								document.getElementById('txt_card_num').focus();
								return false;
								}
								else if(document.getElementById('sel_scheme').value==31)
								{
								if(document.getElementById('schmreason').value=="" || !document.getElementById('schmreason').value)
								{
								alert("Please Enter Reason for Others");
								document.getElementById('schmreason').focus();
								return false;
								}
								}
                                else if(document.getElementById('sel_scheme').value==47)//MEDISEP
								{
                                    if(document.getElementById('medisep_regno').value=="" || !document.getElementById('medisep_regno').value)
                                    {
                                        alert("Please Enter MEDISEP Registration Number");
                                        document.getElementById('medisep_regno').focus();
                                        return false;
                                    }
                                    
                                    else if(parseFloat(document.getElementById('hdn_limit').value)< parseFloat(document.getElementById('txt_net_amt').value))
                                    {
                                        alert("Scheme limit Exceeded");
                                        return false;
                                    }
								}
								//else return true;
									
							}
							
							if(!document.getElementById('txt_ip_num').value)
							{
							alert("Please Enter IP number");
							document.getElementById('txt_ip_num').focus();
							return false;
							}
							
							
							else if(document.getElementById('pay_type').value==0)
							{
							alert("Please Select Payment Status");
							document.getElementById('pay_type').focus();
							return false;
							}
							else if(document.getElementById('deduct').value>100)
							{
							alert("Please Enter Deduction less than  100%");
							document.getElementById('deduct').focus();
							return false;
							}
							else 
							{
							
									prod_exst=product_exst_chk();
									amnt_chk=amount_chk();
									if(prod_exst==true && amnt_chk==true)
									{
											//return true;
										var proceed=confirm("Do you want to Proceed");
										if(proceed==true)
										{
										   return true;
										//  var  val = show_confirm(btnvlue);
											/*if(val==true)
											{
												return true;
											}
											else
											return false;*/
										}
											
									else return false;
									
									}
									else
									return false;
							}
							
			
							// goaction_print();
			}
		function show_confirm(button_name)
		{
		//alert(button_name);
			if(button_name == "Save")
				var r=confirm("Do you want to Save ..?");
			else if(button_name == "Update")
				var r=confirm("Do you want to Update ..?");
			else if(button_name == "Approve")
		    var r=confirm("Do you want to Approve ..?");
			else if(button_name == "Hold")
		    var r=confirm("Do you want to Hold this Bill ..?");
			if (r==true)
				return true;
			else
				return false;
		}
					
					function search_action(row_id)
					{
							counter_index=document.getElementById('txt_counter_index').value.trim();
							window.open("counter_sales_search.php?row_id="+row_id+"&counter_index="+ counter_index ,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
							
					}
					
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
							document.getElementById('txt_amount'+id).value=amt;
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
					function total_amtnew(id)
					{
							var qty=parseFloat(document.getElementById('txt_qty'+id).value.trim());
							var rate=parseFloat(document.getElementById('txt_rate'+id).value.trim());
							if(!qty)  
							qty=0;
							if(!rate)
							rate=0;
							amt=qty*rate; 
							document.getElementById('txt_amount'+id).value=amt;
							
							//grand_total();
							
							
					}
					/*function grand_total()
					{
							var times=document.getElementById("product_num").value;
							var ded=document.getElementById("deduct").value;
							if(!ded) ded=0;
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
									tot_gst_each=ind_qty * gst_rate/100;
									tot_gst=tot_gst+tot_gst_each;
									pay_amount=tot+tot_gst;
									
									
							}
							
							document.getElementById('tot_amt').value=tot.toFixed(2);
							document.getElementById('tot_amt_gst').value=pay_amount.toFixed(2);
							if(ded) { var netamntper=pay_amount*(parseFloat(ded)/100); var netamnt=pay_amount-parseFloat(netamntper);}
							else  var netamnt=pay_amount;
							
							
							document.getElementById('txt_net_amt').value=netamnt.toFixed(2);
							
					}*/
					function grand_total()
					{
							var times=document.getElementById("product_num").value;
							var ded=document.getElementById("deduct").value;
							if(!ded) ded=0;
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
							
							document.getElementById('tot_amt').value=tot;
							if(ded) { var netamntper=tot*(parseFloat(ded)/100); var netamnt=tot-parseFloat(netamntper);}
							else  var netamnt=tot;
							
							
							document.getElementById('txt_net_amt').value=netamnt.toFixed(2);
							
					}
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
					
					function delproduct(id)
					{
					//alert(id)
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
					function clear_tbl_row(id)
					{		//alert(id);
							document.getElementById('txt_product'+id).value='';
							document.getElementById('txt_product_code'+id).value='';
							document.getElementById('txt_type'+id).value='';
							document.getElementById('txt_mfg'+id).value='';
							document.getElementById('txt_batch'+id).value='';
							document.getElementById('txt_expiry'+id).value='';
							document.getElementById('txt_mrp'+id).value='';
							document.getElementById('txt_rate'+id).value='';
							document.getElementById('txt_qty'+id).value='';
							document.getElementById('txt_amount'+id).value='';
							document.getElementById('txt_avail'+id).value='';
							document.getElementById('txt_index'+id).value='';
					}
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
					
					///////////////////////////////////////////to compare available stock and entered quantity/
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
					/*$( "#target" ).keypress(function( event ) {
						if ( event.which == 13 ) {
						event.preventDefault();
						}
						xTriggered++;
						var msg = "Handler for .keypress() called " + xTriggered + " time(s).";
						$.print( msg, "html" );
						$.print( event );
						});*/
					function clearproduct1()
					{
							document.getElementById('txt_product1').value='';
							document.getElementById('txt_product_code1').value='';
							document.getElementById('txt_type1').value='';
							document.getElementById('txt_mfg1').value='';
							document.getElementById('txt_batch1').value='';
							document.getElementById('txt_expiry1').value='';
							document.getElementById('txt_mrp1').value='';
							document.getElementById('txt_rate1').value='';
							document.getElementById('txt_qty1').value='';
							document.getElementById('txt_amount1').value='';
							document.getElementById('txt_avail1').value='';
							document.getElementById('txt_net_amt').value='';
							document.getElementById('txt_index1').value='';
							grand_total();
							
					}
					function dispscheme(id)
					{
					
					
					 if(id==31)
					 {
					  document.getElementById('schmid').style.display='block';
					 }
					 else document.getElementById('schmid').style.display='none';
				 
				 	}
					
					function checktype(typeval)
					{
					if(typeval=='P')
					{
					document.getElementById('sel_scheme').disabled=true;
					document.getElementById('sel_scheme').value=0;
					document.getElementById('txt_card_num').disabled=true;
					//document.getElementById('hidden_div').style.display = "block";
					document.getElementById('order_det_box').style.display = "block";
                    document.getElementById('order_det_box1').style.display = "none";

					document.getElementById('txt_ip_num').focus();
					}
					else
					{
					document.getElementById('sel_scheme').disabled=false;
					document.getElementById('txt_card_num').disabled=false;
                    // var id=document.getElementById('sel_scheme').value;
                    // alert(">>>>>>"+id)
					document.getElementById('hidden_div').style.display = "none";
					document.getElementById('order_det_box1').style.display = "none";
                    document.getElementById('order_det_box').style.display = "none";
                    // if(id==47)
                    // document.getElementById('order_det_box1').style.display = "block";
                    // else
                    // document.getElementById('order_det_box1').style.display = "none";

					document.getElementById('sel_scheme').focus();
					}
					}
					function checkscheme(val)
					{
					//alert("in");
					var type=document.getElementById('sel_type').value;
					if(type=='L')
					{
					if(document.getElementById('sel_scheme').value==0)
					{
					alert("please select scheme");
					document.getElementById('sel_scheme').focus();
					return false;
					}
					else
					return true;
					}
					else
					return true;
										
					}
			</script>
		</head>
		<body>
			<form id="frm" name="frm" method="post" action=""  >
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
            <input type="hidden" name="img_id" id="img_id" value="">
			<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
				<tr class="headerrow">
					<td colspan="7" align="center">MEDISEP SALE</td>
				</tr>
				<tr>
				<td colspan="5" class="labels">
				<fieldset class="fieldsetnew">
				
				<table align="left">
				
					<tr>
					  <td colspan="6" >	<legend>Sales Bill</legend>
					  <input type="hidden" name="txt_counter_index" id="txt_counter_index" value="<?php echo $counter_index;?>">
					   <input type="hidden" name="bill_index" id="bill_index" value="">
					</tr>
					<tr>
					<td width="139" align="left">Bill No. </td>
					  <td width="15">:</td>
					<td width="185" ><input type="text" name="txt_bill_no" id="txt_bill_no" class="txtbox" value="<?php echo $billno; ?>"  maxlength="20"   readonly="true"></td>
					<td  align="left">Date <span class="error">*</span></td>
					<td >:</td>
					<td ><input type="text" name="txt_bill_date" id="txt_bill_date" value="<?php  echo $bill_date; ?>" onBlur="checkDate(this);" class="txtbox"  maxlength="10" readonly="readonly">
					  <!--<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal12"/>
					  <script type="text/javascript">
						Calendar.setup({
						inputField : "txt_bill_date",
						ifFormat : "%d/%m/%Y",
						button : "cal12"
						}); 
					  </script>-->
					  </td>
					 
				</tr>
					<tr>
                      <td  align="left">Type</td>
                      <td >:</td>
                      <td><select name="sel_type" id="sel_type" onChange="checktype(this.value),load_expense_dtls(this.value,<?php echo $counter_index;?>);" >
                      <option value="L"  selected>Local Purchase</option>
                        <!--  <option value="P">Poor Patient</option>-->
                      </select></td>
					
					
                      <td align="left">Scheme<span class="error">*</span></td>
                      <td >:</td>
                      <td ><select name="sel_scheme" id="sel_scheme" onChange="load_scheme_billno(this.value),dispscheme(this.value),load_expense_dtls_medisep(this.value);">
					  <option value="0" selected>--Select--</option>
					<?php
					
						LoadCombo($conn,"parameter.lp_customer_m","customer_index","cname","","","where customer_index is not null and customer_index=47 order by order_no"); 
					
					?>
					</select></td>
					  <td>
					<div id="hidden_div" style="display: none;"><input type="button" name="btn_show" id="btn_show" value="Purchase Summary" onClick="return load_expense_dtls()"></div>  
					  </td>
					    <td width="211" rowspan="6" align="center">
					<div id="order_det_box" style="display:none; 
					padding: 8px 20px 5px 
					border: 2px #dadada solid;
					background-color:#FFFFFF;
					overflow: off;
					height:90px;  
					width: 150%;'" >
					
					</div>
                    <div id="order_det_box1" style="display:none; 
					padding: 8px 20px 5px 
					border: 2px #dadada solid;
					background-color:#FFFFFF;
					overflow: off;
					height:90px;  
					width: 150%;'" >
					
					</div>
					</td>
				  </tr>
					<tr>
					<td align="left">IP Number<span class="error">*</span></td>
                      <td >:</td>
                      <td ><input name="txt_ip_num" type="text" id="txt_ip_num" class="txtbox" onKeyPress="return checkscheme(this.value);"></td>
					  <td  align="left">MEDISEP Id<span class="error">*</span></td>
                      <td >:</td>
                      <td><input name="txt_card_num" type="text" id="txt_card_num" class="txtbox"></td>
             	  </tr>
			      <tr>
					<td  align="left">Patient<span class="error">*</span></td>
					<td >:</td>
					<td ><input name="txt_patient" type="text" id="txt_patient" class="txtbox" required></td>
					<td width="136" align="left">Doctor</td>
					<td width="11" >:</td>
					<td width="200" ><input name="txt_doctor" type="text" id="txt_doctor" class="txtbox"></td>
					
				</tr>
				
			      <tr>
			        <td colspan="6"  align="left"><div style="display:none" id="schmid"> <table width="100%" border="0">
                      <tr>
                        <td width="19%">Reason</td>
                        <td width="3%"><span class="tdtr1s">:
                        </span></td>
                        <td width="78%"><span class="tdtr1s">
                          <textarea name="schmreason" id="schmreason" ></textarea>
                        </span></td>
                      </tr>
                    </table>
			        </div></td>
		          </tr>
                  <tr>
			        <td colspan="6"  align="left"><div style="display:none" id="medisep_RegDiv"> <table width="100%" border="0">
                      <tr>
                        <td width="19%">MEDISEP Reg No<span class="error">*</span></td>
                        <td width="3%"><span class="tdtr1s">:
                        </span></td>
                        <td width="78%"><span class="tdtr1s">
                        <input name="medisep_regno" type="text" id="medisep_regno" class="txtbox" required>
                        </span></td>
                      </tr>
                    </table>
			        </div></td>
		          </tr>



				</table>
			</fieldset></td>
		   <td width="1%" colspan="2"></td>
		  </tr>
		  
			  <tr>
				<td colspan="5" class="labels"><fieldset class="fieldsetnew1" >
				%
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
					<td nowrap="nowrap"><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge12" title="For choosing product Click on the search icon" onKeyPress="return pdtautocomplete(1,this.value);" onKeyUp="return autosearch(1,event);" onBlur="load_pdt_details('Pdt_details',1,this.value);" >					  
					<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(1);" title="Search" style=" cursor:pointer; ">
					<input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge12" readonly="readonly">
					<input type="hidden" name="txt_index1" id="txt_index1" value="" class="txtboxlarge12">
				  </td><td><input type="text" name="txt_type1" id="txt_type1" value="" class="textboxsmallpage" style="width:50px; " readonly="readonly"></td>
					<td><input type="text" name="txt_mfg1" id="txt_mfg1" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_batch1" id="txt_batch1" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_rack1" id="txt_rack1" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_expiry1" id="txt_expiry1" value="" class="textboxsmallpage" readonly="readonly" ></td>
					<td><input type="text" name="txt_mrp1" id="txt_mrp1" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_rate1" id="txt_rate1" value="" class="textboxsmallpage" readonly="true"  >
					<input type="hidden" name="txt_cgst1" id="txt_cgst1" value="" class="textboxsmallpage"  style="width:100px; " readonly="readonly"  >
					<input type="hidden" name="txt_sgst1" id="txt_sgst1" value="" class="textboxsmallpage"  style="width:100px; " readonly="readonly"  >
					<input type="hidden" name="txt_igst1" id="txt_igst1" value="" class="textboxsmallpage"  style="width:100px; " readonly="readonly"  >
					<input type="hidden" name="txt_ugst1" id="txt_ugst1" value="" class="textboxsmallpage"  style="width:100px; " readonly="readonly"  >
					<input type="hidden" name="txt_gst1" id="txt_gst1" value="" class="textboxsmallpage" readonly="true"  >
					</td>
					<td><input type="text" name="txt_avail1" id="txt_avail1" value="" class="textboxsmallpage"  style="width:100px; " readonly="readonly"  ></td>
					<td><input type="text" name="txt_qty1" id="txt_qty1" value="" class="textboxsmallpage" autocomplete="off" onKeyPress="return numeric(event);" onKeyDown="return checksameval(1);" onKeyUp="expiry_check(1);total_amt(1);return autosearchenter(1,event);" onCopy="return false" onPaste="return false"  ></td>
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
					<td><input type="text" name="txt_rate<?php echo $im ?>" id="txt_rate<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true">
					<input type="hidden" name="txt_cgst<?php echo $im ?>" id="txt_cgst<?php echo $im ?>" value="" class="textboxsmallpage" style="width:100px;" readonly="readonly">
					<input type="hidden" name="txt_sgst<?php echo $im ?>" id="txt_sgst<?php echo $im ?>" value="" class="textboxsmallpage" style="width:100px;" readonly="readonly">
					<input type="hidden" name="txt_igst<?php echo $im ?>" id="txt_igst<?php echo $im ?>" value="" class="textboxsmallpage" style="width:100px;" readonly="readonly">
					<input type="hidden" name="txt_ugst<?php echo $im ?>" id="txt_ugst<?php echo $im ?>" value="" class="textboxsmallpage" style="width:100px;" readonly="readonly">
					<input type="hidden" name="txt_gst<?php echo $im ?>" id="txt_gst<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_avail<?php echo $im ?>" id="txt_avail<?php echo $im ?>" value="" class="textboxsmallpage" style="width:100px;" readonly="readonly"></td>
					<td><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="textboxsmallpage" onKeyPress="return numeric(event);" autocomplete="off" onKeyDown="return checksameval(<?php echo $im ?>);" onKeyUp="expiry_check(<?php echo $im ?>);total_amt(<?php echo $im ?>);return autosearchenter('<?php echo $im ?>',event);"></td>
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
				  <td colspan="9"><table width="100%" border="0" align="center">
                    <tr>
                      <td width="16%"><span class="tdtr1s">Payment Status</span></td>
                      <td width="16%"><span class="tdtr1s">
                        <select name="pay_type" id="pay_type">
                          <option value="1" selected>Not Paid</option>
                          <option value="2">By Cheque</option>
						    <option value="3">By Cash</option>
						  
                        </select>
                      </span></td>
                      <td width="10%"><span class="tdtr1s">Deduction</span></td>
                      <td width="13%"><span class="tdtr1s">
                        <input type="text" name="deduct" id="deduct" value=""  maxlength="10" class="TextExtrasmall" onKeyPress="return FloatChecknew(event,this.value);"  onChange="grand_total();" >
                      %</span></td>
                      <td width="6%"><span class="tdtr1s">Remarks</span></td>
                      <td width="13%"><span class="tdtr1s"><textarea name="remarks" id="remarks" ></textarea>
                        
                      </span></td>
                      <td width="13%"><span class="tdtr1s">Total Amount</span></td>
                      <td width="13%"><span class="tdtr1s">
                        <input type="text" name="tot_amt" id="tot_amt" value="" class="textboxsmallpage" readonly="true"  >
                      </span></td>
					<!--  <td width="13%"><span class="tdtr1s">GST Amount</span></td>-->
                      <td width="13%"><span class="tdtr1s">
                        <input type="hidden" name="tot_amt_gst" id="tot_amt_gst" value="" class="textboxsmallpage" readonly="true"  >
                      </span>
					  </td>
                    </tr>
                    <tr>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td ><span class="tdtr1s">Net Amount</span> </td>
                      <td><span class="tdtr1s">
                        <input type="text" name="txt_net_amt" id="txt_net_amt" value="" class="textboxsmallpage" readonly="true"  >
                      </span></td>
                    </tr>
                  </table></td>
				  </tr>
				</table>
			</fieldset></td>
			<td colspan="2"></td>
			</tr>
				<tr>
				  <td>&nbsp;</td>
				  <td colspan="2"></td>
				  <td align="right">&nbsp;</td>
				  <td align="left">&nbsp;</td>
				  
			  </tr>
				<tr>
					<!--<td width="17%">&nbsp;</td>-->
					<td width="20%"><i><font color="#FF0000"><font size="2">Last Bill No: <?php print($lastbill_no);?></font></font></i></td><td width="17%"><i><font color="#FF0000"><font size="2">Last Bill Amount: Rs.<?php print($lastbillamt);?></font></font></i></td>
					<td width="14%" nowrap="nowrap"><i><font color="#FF0000"><font size="2">Total  Amount: Rs.<?php print($currentdatebillamt);?></font></font></i></td>
					<!--<td width="1%"></td>-->
					<td width="9%" align="right" nowrap>
					<input type="submit" name="btn_save" id="btn_save" value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>
					<input type="submit" name="btn_hold" id="btn_hold" value="Hold" onClick="return fullvalid(this.id);" <?php if($updatefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> >
					<input type="submit" name="btn_approve" id="btn_approve" class="button1m" value="Approve" onClick="return fullvalid(this.id);" style=" display : none ">
					<input type="Button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style=" display : none "></td>
					<td width="39%" align="left"><input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
				</tr>
				</table>
				<table width="93%"  align="center">
		<tr>
		<td>
		<table id="local_purchase_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	 <tr >
		<th width="29%" align="left">Bill Number</th>
		<th width="27%" align="left">Date</th>
		<th width="24%" align="left">Patient</th>
		<th width="24%" align="left">Total</th>
		<th width="24%" align="left">IP Number</th>
		<?php
		if(isset($_POST['btn_hold'])=="Hold")
		?>
		<th width="24%" align="left">Edit</th>
		
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="29%" align="left">Bill Number</th>
		<th width="27%" align="left">Date</th>
		<th width="24%" align="left">Patient</th>
		<th width="24%" align="left">Total</th>
		<th width="24%" align="left">IP Number</th>
		<?php
		if(isset($_POST['btn_hold'])=="Hold")
		?>
		<th width="24%" align="left">Edit</th>
		
	</tr>
	</tfoot>
	</table>
	
			<script type="text/javascript">
		$(document).ready(
		function(){
				$('#local_purchase_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 3 }],
					"sAjaxSource": "local_purchase_grid_medisep.php"
				});
				
		  		$('#local_purchase_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#local_purchase_grid tbody,tfoot').css(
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
		<?php 
}

function getnextbillno($conn,$scheme)
{
	global $counter_index ;
	global $counter_name;
	
	$cryr=date('y');
	//$counter="Counter1";
	$rslt=pg_query($conn,"select last_billno,scheme_prefix  from counter.lp_sales_countup where  scheme_index=$scheme");
	if($myRow=pg_fetch_object($rslt))
	$nbillno=$myRow->last_billno;
	$prefix=$myRow->scheme_prefix;
	$nbillno=$nbillno+1;
	$nxtid=$prefix.'/'.$nbillno;
	return($nxtid);
}

function getnextbillno1($conn)
{
	global $counter_index ;
	global $counter_name;
	
	$cryr=date('y');
	//$counter="Counter1";
	$rslt=pg_query($conn,"select nbillno  from counter.salescountup where  counterid='PP' ");
	if($myRow=pg_fetch_object($rslt))
	$nbillno=$myRow->nbillno;
	$nxtid=$nbillno+1;
	return($nxtid);
}

?>

<?php
//////////////////////////////////////////////////////////////function for getting last bill index of the current user
function getlastbillno($conn)
{
	global $counter_index ;
	global $counter_name;
	global $CurUsId;
	$cryr=date('y');
	//$counter="Counter1";
	$rslt=pg_query($conn,"select max(bill_index) as maxbillindex from counter.sales_m where  counter_index='$counter_index' and scheme_type is not null and (hold_status is null or hold_status!=1) ");
	if($myRow=pg_fetch_object($rslt))
	$lastbill_index=$myRow->maxbillindex;
	//$nxtid=$nbillno+1;
	return($lastbill_index);
}
?>