<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/stock_adj_ajax_laod.js");
	include("../System/headermaster.php");
	include("../Counter/mcpmscounter.js");
	//include("../Counter/mcpmsajaxcoun.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
	$result=pg_query($conn,$select_user);
	while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	$roleid=$_SESSION['user_role']; 
	if($counter_index=="") $counter_index =0;
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_stktrnsfer'];
	$_SESSION['pster_stktrnsfer']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
////////////////////////////////////////////////////////////////////////////////
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
	}
	if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;
	
	$tans_id=getnexttransfer($conn,$counter_indx);
	///////////////Get Next Transfer Id/////////////////////////////////////////////////////////////////////////////////////////
	function getnexttransfer($conn,$counter)
	{
		$cryr=date('y');
		
			//$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter");
			$nxt_q="SELECT san_id
  			FROM godown.san_m 
			where counter_index is not null
			order by to_number(san_id,'999999999999999999999999999999') desc limit 1";
			//$rslt=pg_query($conn,"select transfer_index as trindx from counter.counter_transfer_m where transfer_date=(select max(transfer_date) from counter.counter_transfer_m where cfrom_index=$counter) and cfrom_index=$counter order by transfer_date desc limit 1");
			$rslt=pg_query($conn,$nxt_q);
			$myRow=pg_fetch_object($rslt);
			$tra_id=$myRow->san_id; 
			if($tra_id)
			{
				$id=explode("/", $tra_id);
				$nxtid=$id[1]+1;
				$nxt_tran_id='SAN/'.$nxtid;
			}
			else
			{
				$nxtid=1;
				$nxt_tran_id='SAN/'.$nxtid;
			}
			return($nxt_tran_id);
		
	}
	
	
	if($_SERVER['REQUEST_METHOD']=="POST")
	{
			$beg_wrk="BEGIN WORK";
			$ret_wrk="ROLLBACK WORK";
			$com_wrk="COMMIT WORK";
			
			//$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
			$trans_num=isset($_POST["trans_num"]) && $_POST["trans_num"] ? test_input($_POST["trans_num"]) : '';
			$date=isset($_POST['dated']) && trim($_POST['dated'] )? $_POST['dated'] :'';
			$db_date=getdbdate($date);
			$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index='$counter_indx'");
			$cto_index=isset($_POST["sel_from"]) && $_POST["sel_from"] ? test_input($_POST["sel_from"]) :0;
			if($cto_index)
			$cto=getAfield($conn,"counter_id","parameter.counter_m","where counter_index='$cto_index'");
			$remarks=isset($_POST["remark"]) && $_POST["remark"] ? test_input($_POST["remark"]) : '';
			
			$val=1;
			
			if(isset($_POST['butn_save']) && $_POST['butn_save'] == "Save"  )
			{
					$error = 0;
					pg_query ($conn, $beg_wrk);
					$trans_num=getnexttransfer($conn,$counter_indx);
					if($cto_index  && $trans_num && $db_date )
					{
							$fields = "san_id,san_date,counter_index,counter_id,remarks,userid,user_id";
							$values = "'$trans_num','$db_date','$cto_index','$cto','$remarks','$CurUsId','$employ_name'";
							$main_insr =  InsertQry($conn,"godown.san_m",$fields,$values);
							
							if($main_insr)
							{
									$transfer_index=getAfield($conn,"san_index","godown.san_m","where san_id='$trans_num'");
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
											$db_exp = isset($_POST['txt_exp'.$prod_arr[$i]]) && $_POST['txt_exp'.$prod_arr[$i]] ?getdbexpiry(test_input($_POST['txt_exp'.$prod_arr[$i]] )):'null';
											$sr = isset($_POST['txt_sr'.$prod_arr[$i]]) && $_POST['txt_sr'.$prod_arr[$i]] ?test_input($_POST['txt_sr'.$prod_arr[$i]] ):'0';
											$stock = isset($_POST['txt_stock'.$prod_arr[$i]]) && $_POST['txt_stock'.$prod_arr[$i]] ?test_input($_POST['txt_stock'.$prod_arr[$i]] ):'0';
											$qty_transferred = isset($_POST['txt_qty'.$prod_arr[$i]]) && $_POST['txt_qty'.$prod_arr[$i]] ?test_input($_POST['txt_qty'.$prod_arr[$i]] ):'0';
											$chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id' and sel_price='$sr'");		
									
											if($product_index && $batch_id && $sr && $qty_transferred )
											{
													$refund_stat = 1;
													$fields2 =  "san_index,san_id,product_index,product_id,batch_id,expiry_date,sr,qty_recorded,actual_qty,listorder";
													$values2 =  "'$transfer_index','$trans_num','$product_index','$product_id','$batch_id','$db_exp','$sr','$stock','$qty_transferred','$listorder'";
													$dep_insr =  InsertQry($conn,"godown.san_d",$fields2,$values2);
													if($dep_insr)
													{
															$error = 0;
															$listorder ++;
															
															////////godown stock
															
															$stock_godown = pg_query($conn,"SELECT stock_godown_m_index FROM godown.stock_godown_m where product_index = $product_index and batch_id = '$batch_id' and sel_price='$sr'");
															if(pg_num_rows($stock_godown))
															{
																	if($stock_row = pg_fetch_object($stock_godown))
																	{
																			$stock_godown_m_index = $stock_row -> stock_godown_m_index;
																			if($cto_index==1)
																			{
																			$fields4 = " quantity = (quantity + $qty_transferred)";
																			$sale_cnt_updt = UpdateQry($conn,"godown.stock_godown_m",$fields4,"WHERE stock_godown_m_index = $stock_godown_m_index ");
																			}
																			else
																			{
																						$stock_row_exst=pg_query($conn," SELECT stock_godown_d_index FROM godown.stock_godown_d where stock_godown_m_index='$stock_godown_m_index ' and counter_index='$cto_index' ");
																							if(pg_num_rows($stock_row_exst)>0)
																							{
																								if($stock_row=pg_fetch_object($stock_row_exst))
																								{
																								   $fields4 = " counter_quantity = (counter_quantity + $qty_transferred)";
																								   $sale_cnt_updt = UpdateQry($conn,"godown.stock_godown_d",$fields4,"WHERE stock_godown_m_index = $stock_godown_m_index  and counter_index = $cto_index ");
																								}
																							}
																							else
																							{
																							 $sale_cnt_insrt=InsertQry($conn,"godown.stock_godown_d","stock_godown_m_index,counter_index,counter_quantity","'$stock_godown_m_index','$cto_index','$qty_transferred' ");
																							}
							
																			//$fields4 = " counter_quantity = (counter_quantity + $qty_transferred)";
																			//$sale_cnt_updt = UpdateQry($conn,"godown.stock_godown_d",$fields4,"WHERE stock_godown_m_index = $stock_godown_m_index  and counter_index = $cto_index ");
																			}
																			if($sale_cnt_updt || $sale_cnt_insrt)
																					$error = 0;
																			else
																			{
																					$error = 1;
																					break;
																			}
																	}
																	
															}
															
															///////
															
															
															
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
							$activity_table_name='godown.san_m';
							$activity_table_index1=getmaximumvalue('san_index',$activity_table_name,'');
							$activity_table_index=$activity_table_index1-1;
							$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
							if($error == 1)
							{
									pg_query($conn,$ret_wrk);
									$dis_msg = "Operation Failed";
							}
							
							else if( $error ==0 && $activityqry==1 && $refund_stat == 1 )
							//else if( $error ==0 && $refund_stat == 1 )
							{
									pg_query($conn,$com_wrk);
									//$dis_msg = "The amount refunded successfully!!!";
									echo "<script> alert('Stock Adjustment Success!!'); 
									 </script>";
									print("<script> window.parent.location.href='stock_adjustment.php';</script>");
							}
					}
					else
					{
							$dis_msg = "Please correectly insert all mandatory input fields";
							
					}
			}
			
			if($dis_msg)
			msgalert($dis_msg);
	}
	
//}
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

		$( ".txtboxlarge12" ).autocomplete({
		source: 'search_product.php',
		minLength: 1
		});
		
	});
	 function split_supplier(value,id)
	{
	var split_value=value.split('***');
	document.getElementById("txt_product"+id).value=split_value[0];
	//document.getElementById("txt_product_code"+id).value=split_value[1];
	}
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
			window.parent.location.href='stock_adjustment.php';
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
					chk_vlu=document.getElementById('txt_qty'+valuel).value;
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
			else if(document.getElementById("sel_from").value==0)
			{
				alert("Please Select Transfer To");
				document.getElementById("sel_from").focus();
				return false;
			}
			
			else
			
			if(!document.getElementById("txt_product1").value)
			{
				alert("Please Select Atleast One Product");
				document.getElementById("txt_product1").focus();
				return false;
			}
			else
			if(!document.getElementById("txt_qty1").value || document.getElementById("txt_qty1").value==0)
			{
				alert("Please Enter Quantity");
				document.getElementById("txt_qty1").focus();
				return false;
			}
			else
			if(flag==1)
			{
				alert("Please Enter All Quantities");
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
				alert("Please Select Product");
				document.getElementById("txt_product"+product_prev).focus();
				return false;
				
			}
			else
			if(!document.getElementById("txt_qty"+product_prev).value)
			{
				alert("Please Enter Quantity");
				document.getElementById("txt_qty"+product_prev).focus();
				return false;
			}
			else
			{
			
				document.getElementById('added'+timesdis).style.display="";
				
				vlaid=times+'~'+timesdis;
				
				document.getElementById("product_num").value=vlaid;
			}
		}
		
		function clear_tbl_row(id)
		{		//alert(id);
		document.getElementById('txt_product'+id).value="";
		document.getElementById('txt_product_code'+id).value="";
		document.getElementById('txt_stock_code'+id).value="";
		document.getElementById('txt_type'+id).value="";
		document.getElementById('txt_mfg'+id).value="";
		document.getElementById('txt_batch'+id).value="";
		document.getElementById('txt_exp'+id).value="";
		document.getElementById('txt_sr'+id).value="";
		document.getElementById('txt_stock'+id).value="";
		document.getElementById('txt_qty'+id).value="";
		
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
					clear_tbl_row(im);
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
			var corder_index=document.getElementById("trnsfr_index").value;
			
			window.open ('transfrnot_report.php?tra_index='+corder_index);
			
		}
		
		function goaction_word()
		{
			var order_indx=document.getElementById("trnsfr_index").value;
			//alert(order_indx);
			window.open ('transfrnot_word.php?tra_index='+order_indx);
			
		}
		
		function search_action(row_id)
		{
			var times=document.getElementById("product_num").value;
			var counter=document.getElementById("sel_from").value; 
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
			if(document.getElementById('sel_from').value==0)
			{
				alert("Please Select Counter");
				document.getElementById('sel_from').focus();
			}
			else
			window.open("stock_adj_search.php?row_id="+ row_id+"&counter="+counter ,"_blank",'scrollbars=yes,resizable=yes,width=800,height=400');
			//window.open("search_product_table.php?row_id="+ row_id+"&dispvl="+dispvl ,"_blank",'scrollbars=yes,resizable=yes,width=800,height=400');
		}
		function pdtautocomplete(val,str)
		{
		var id=1;
		var counter=document.getElementById("sel_from").value;  
		if(counter<=0)
		alert("Please select counter");
		else
		{
		$(document).ready(function(){
 		 $("#txt_product"+val).autocomplete({
        source: 'searchpdt_man_stock_adj_auto.php?funct='+id+'&counter='+counter, // The source of the AJAX results
        minLength: 1, // The minimum amount of characters that must be typed before the autocomplete is triggered
        focus: function( event, ui ) { // What happens when an autocomplete result is focused on
            $("#txt_product"+val).val( ui.item.value );
            return false;
      },
      select: function ( event, ui ) { // What happens when an autocomplete result is selected
          $("#txt_product"+val).val( ui.item.value );
          $('#txt_product_code'+val).val( ui.item.id );
		  $('#txt_stock_code'+val).val( ui.item.id1);
		      }
  });
});
}
		
		}
function clearproduct1()
{
		document.getElementById('txt_product1').value="";
		document.getElementById('txt_product_code1').value="";
		document.getElementById('txt_stock_code1').value="";
		document.getElementById('txt_type1').value="";
		document.getElementById('txt_mfg1').value="";
		document.getElementById('txt_batch1').value="";
		document.getElementById('txt_exp1').value="";
		document.getElementById('txt_sr1').value="";
		document.getElementById('txt_stock1').value="";
		document.getElementById('txt_qty1').value="";

		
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
	if($flagfunc)
	{
	if($counter_indx)
	{
	?>
	<br><br><br><br>
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<input type="hidden" name="trnsfr_index" id="trnsfr_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
	<table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>STOCK ADJUSTMENT NOTE </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend> Details </legend></td>
		 		 <td></td>
		  	</tr>
			<tr>
			<td width="23%" align="left"><label class="fontlabel">Ref.No  </label></td>
			  <td width="1%">:</td>
			<td width="16%"><input type="text" name="trans_num" id="trans_num" value="<?php echo $tans_id ?>" class="txtboxmedium" maxlength="20" readonly="readonly"></td>
			<td width="30%" align="left"></td>
			<td width="2%"></td>
			<td width="28%">
			</td>
		</tr>
		<tr>
			<td width="23%" align="left"><label class="fontlabel">Date <span class="mandatory">*</span></label></td>
			<td width="1%">:</td>
			<td width="16%"><input type="text" name="dated" id="dated" value="<?php echo $curnt_date; ?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10" readonly="readonly">
			<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "dated",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script>
            </td>
			
			<td width="30%" align="left"></td>
			<td width="2%"></td>
			<td width="28%"></td>
			
		</tr>
		<tr>
			<td width="23%" align="left"><label class="fontlabel">Location <span class="mandatory">*</span></label></td>
			<td width="1%">:</td>
			<td width="16%"><select name="sel_from" id="sel_from" class="combo_small" >
              <option value="0" selected>--Select--</option>
              <?php
			  	 LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel," order by counter_id asc"); 
			  ?>
            </select>
			</td>
			<td width="30%" align="left"></td>
			<td width="2%"></td>
			<td width="28%"></td>
			
		</tr>
		<tr>
			<td width="23%" align="left"><label class="fontlabel">Remarks</label></td>
			<td width="1%">:</td>
			<td width="16%"><textarea name="remark" id="remark" rows="2" cols="16" class="txtareabx" maxlength="100"></textarea></td>
			<td width="30%" align="left"></td>
			<td width="2%"></td>
			<td width="28%"></td>
			
		</tr>
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="103%" height="163">
			<tr>
				
		  		<td colspan="6" ><legend>Product Details</legend></td>
		 		 <td colspan="1"></td>
		  	</tr>
		<tr bgcolor="#CC9999">
			<th width="27%" align="center" class="tdtr1s">Product Name</th>
			<th width="11%" align="center" class="tdtr1s">Type</th>
			<th width="11%" align="center" class="tdtr1s">Manufacturer</th>
			<th width="11%" align="center" class="tdtr1s">Batch</th>
			<th width="11%" align="center" class="tdtr1s">Expiry</th>
			<th width="11%" align="center" class="tdtr1s">Selling Rate</th>
			<th width="11%" align="center" class="tdtr1s">Qty</th>
			<th width="11%" align="center" class="tdtr1s">Adj.Qty</th>
			<th width="3%" bgcolor="#FFFFFF"></th>
		</tr>
		<tr>
		<?php
		//echo $sup_index;
		?>
			<input type="hidden" name="txt_hid_id1" id="txt_hid_id1" value="">
			<td align="center" nowrap="nowrap"><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge1"  onKeyPress="return pdtautocomplete(1,this.value);" onChange="split_supplier(this.value,1);load_pdt_details('Pdt_details',1,this.value);" >
			<input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge1"><input type="hidden" name="txt_stock_code1" id="txt_stock_code1" value="" class="txtboxlarge1">
			<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(1);" title="Search" style=" cursor:pointer; "></td>
			<td align="center"><input type="text" name="txt_type1" id="txt_type1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_mfg1" id="txt_mfg1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_exp1" id="txt_exp1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_sr1" id="txt_sr1" value="" class="txtboxavrg" maxlength="10" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_stock1" id="txt_stock1" value="" class="txtboxavrg" maxlength="5" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_qty1" id="txt_qty1" value="" class="txtboxavrg" maxlength="10"></td>
			<td align="center"><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="addmoreproduct();"/></td>
			<td width="78"><img src="../images/del.png" id="habitclear" name="habitclear"  onclick="clearproduct1();"/></td>
		</tr>
		<?php
		for($im=2;$im<=50;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="">
			<td align="center" nowrap="nowrap"><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge1" onKeyPress="return pdtautocomplete(<?php echo $im ?>,this.value);" onChange="split_supplier(this.value,<?php echo $im ?>);load_pdt_details('Pdt_details',<?php echo $im ?>,this.value);" >
			<input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge1"  >
			<input type="hidden" name="txt_stock_code<?php echo $im ?>" id="txt_stock_code<?php echo $im ?>" value="" class="txtboxlarge1"  >
			<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(<?php echo $im ?>);" title="Search" style=" cursor:pointer; "></td>
			<td align="center"><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_mfg<?php echo $im ?>" id="txt_mfg<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_exp<?php echo $im ?>" id="txt_exp<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_sr<?php echo $im ?>" id="txt_sr<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_stock<?php echo $im ?>" id="txt_stock<?php echo $im ?>" value="" class="txtboxavrg" maxlength="5" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10"  ></td>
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
			<input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>> 
			<input type="button" name="butn_print_off" id="butn_print_off" class="button1m" value="Print" onClick="return goaction_office();" style="display:none;">
			<input type="button" name="butn_word_off" id="butn_word_off" class="button1m" value="Word" onClick="return goaction_word();" style="display:none;">
			<input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="1%" align="left"></td>
			<td width="1%">&nbsp;</td>
			
			
		</tr>
	  </table>
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="stock_adj_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="33%" align="left">Ref.No</th>
		<th width="27%" align="left">Date</th>
		<th width="24%" align="left">Counter</th>
		<th width="16%" align="left">Remarks</th>
		<th width="16%" align="left">View</th>
		<th width="16%" align="left">User</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="33%" align="left">Ref.No</th>
		<th width="27%" align="left">Date</th>
		<th width="24%" align="left">Counter</th>
		<th width="16%" align="left">Remarks</th>
		<th width="16%" align="left">View</th>
		<th width="16%" align="left">User</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#stock_adj_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 4 }],
					"sAjaxSource": "stock_adj_grid.php"
				});
				
		  		$('#stock_adj_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#stock_adj_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr>
	</table>
	<?php
	}
	?>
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