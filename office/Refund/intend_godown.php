<?php
$start = microtime(true);
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("../Refund/intend_godown_ajax.js");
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
	$roleid=$_SESSION['user_role']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_intend_godown'];
	$_SESSION['pster_intend_godown']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	$intend_id=getNextIntend($conn);
	$intend_index = 0;
	if($_SERVER['REQUEST_METHOD']=="POST")
	{
			$beg_wrk="BEGIN WORK";
			$ret_wrk="ROLLBACK WORK";
			$com_wrk="COMMIT WORK";
			
			//$issue_index=isset($_POST['txt_issue_index']) && $_POST['txt_issue_index'] ?$_POST['txt_issue_index'] :'null';
			$intend_date=isset($_POST['txt_intend_date']) && $_POST['txt_intend_date'] ?getdbdate(test_input($_POST['txt_intend_date'])) :null;
			$status = 'P';
			
			pg_query($conn,$beg_wrk);
			if(isset($_POST['butn_save']) && $_POST['butn_save'] == "Save" )
			{
					$app_status = 1;
					if($intend_id && $intend_date)
					{
							$fields ="intend_id, intend_date, status, userid,  app_status";
							$values = "'$intend_id', '$intend_date', '$status', '$CurUsId', '$app_status'";
							$main_insr  =  InsertQry($conn,"counter.refund_intend_m",$fields,$values);
							if(	$main_insr )
							{
									$intend_index = getAfield($conn,"intend_index","counter.refund_intend_m","where intend_id ='$intend_id' ");
									$prod_num = isset($_POST['product_num']) && $_POST['product_num'] ?trim($_POST['product_num'] ): '';
									$prod_arr = split('~',$prod_num);
									$prod_arr[0] = 1;
									$listorder = 1;
									for ($i=0; $i<count($prod_arr); $i++)
									{
											$product_index=isset($_POST['txt_product_code'.$prod_arr[$i]]) &&$_POST['txt_product_code'.$prod_arr[$i]] ?test_input($_POST['txt_product_code'.$prod_arr[$i]]) :0;
											$product_id = getAfield($conn,"product_id","parameter.product_m","where product_index = $product_index ");
											$batch_id = isset($_POST['txt_batch'.$prod_arr[$i]]) &&$_POST['txt_batch'.$prod_arr[$i]] ?test_input($_POST['txt_batch'.$prod_arr[$i]]) :'';
											$sr = isset($_POST['txt_rate'.$prod_arr[$i]]) &&$_POST['txt_rate'.$prod_arr[$i]] ?test_input($_POST['txt_rate'.$prod_arr[$i]]) :0;		
											$expiry_date =  isset($_POST['txt_expiry'.$prod_arr[$i]]) &&$_POST['txt_expiry'.$prod_arr[$i]] ?getdbexpiry(test_input($_POST['txt_expiry'.$prod_arr[$i]]) ):null;	
											$quantity = isset($_POST['txt_qty'.$prod_arr[$i]]) &&$_POST['txt_qty'.$prod_arr[$i]] ?test_input($_POST['txt_qty'.$prod_arr[$i]]) :0;	
											
											if($product_index && $batch_id && $sr && $quantity > 0)
											{
													$qty_chk =  getAfield($conn,"qty_in","counter.refund_stock","where product_index =$product_index and  batch_id= '$batch_id' and sr = '$sr' ");
													
													
													if($quantity <=  $qty_chk)
													{
													        $counter_inde=getAfield($conn,"counter_index","counter.refund_m","where refund_index in(select refund_index from counter.refund_d where product_index=$product_index and  batch_id='$batch_id' and sr ='$sr') ");
													        $ind_upd=UpdateQry($conn,"counter.refund_intend_m","counter_index=$counter_inde","WHERE intend_id ='$intend_id'");
															$fields2 = "intend_index, intend_id, product_index, product_id, 
															batch_id, sr, expiry_date, quantity, listorder, userid";
															$values2 = "$intend_index, '$intend_id', '$product_index', '$product_id', 
															'$batch_id', '$sr', '$expiry_date', '$quantity', $listorder, '$CurUsId' ";
															$dep_insr  =  InsertQry($conn,"counter.refund_intend_d",$fields2,$values2);		
															if(	$dep_insr)
															{
																	$error =0;
																	$listorder ++;
															}
															else
															{
																	$error =1;
																	break;
															}										
													}
													else
													{
															$msgalert("Please Check the entered Quantity");
															$error =1;
															break;
													}
											}
									}
							}
							else
							{
									$error = 1;
									
							}			
							$activityflag=2;
							$activity_table_name='counter.refund_intend_m';
							$activity_table_index1=getmaximumvalue('intend_index',$activity_table_name,'');
							$activity_table_index=$activity_table_index1-1;
							$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId);
							if($error == 1)
							{
									pg_query($conn,$ret_wrk);
									$dis_msg = "Operation Failed!!!";
							}
							else if($error == 0 && $activityqry==1)
							{
									pg_query($conn,$com_wrk);
									$dis_msg = "Saved Successfully!!!";
									
							}
					}
					else
					{
							$dis_msg = "Please correctly Input all mandatory fields!!";
					}
			}
			/*if(isset($_POST['btn_approve']) && $_POST['btn_approve'] == "Approve")
						{
							
							print("hi".$quantity);
							$qty_updt=UpdateQry($conn,"counter.refund_stock","qty_out=qty_out+$quantity ","WHERE product_index = $product_index  and batch_id = '$batch_id'  and sr = '$sr'  ");
								if($qty_updt==false)
								{
									pg_query($conn,"ROLLBACK");
									$error=1;
									break;
								}
							
						}*/
			if(isset($_POST['butn_save']) && $_POST['butn_save'] == "Update" ||  isset($_POST['btn_approve']) && $_POST['btn_approve'] == "Approve")
			{
						
					
					$app_status =  $_POST['txt_app_stat'];
					$intend_index = isset($_POST["txt_intend_index"]) &&$_POST["txt_intend_index"] ?test_input($_POST["txt_intend_index"]) :0;
					if($app_status < 3 && $intend_index )
					{
							if(isset($_POST['btn_approve']) && $_POST['btn_approve'] == "Approve")
							{
									$app_status = 3;
									$msgs= "Approved Successfully";
									$approve_date=date("Y-m-d H:i:s");
							}
							else
							{
									$app_status = 2;
									$msgs = "Updated Successfully";
							}
							if($intend_id && $intend_date)
							{
									if(isset($_POST['btn_approve']) && $_POST['btn_approve'] == "Approve")
									{
									$activityflag=5;
									$FieldValList =" intend_date = '$intend_date' ,app_status=$app_status,approve_user='$CurUsId',approve_date='$approve_date'";
									
									}
									else
									{
									$activityflag=3;
									$FieldValList =" intend_date = '$intend_date' ,app_status=$app_status";
									}
									$main_updt = UpdateQry($conn,"counter.refund_intend_m",$FieldValList,"where intend_index = $intend_index ");
									if(	$main_updt )
									{
											pg_query($conn,"DELETE from counter.refund_intend_d where intend_index  = $intend_index ");
											$prod_num = isset($_POST['product_num']) && $_POST['product_num'] ?trim($_POST['product_num'] ): '';
											$prod_arr = split('~',$prod_num);
											$prod_arr[0] = 1;
											$listorder = 1;
											for ($i=0; $i<count($prod_arr); $i++)
											{
													$product_index=isset($_POST['txt_product_code'.$prod_arr[$i]]) &&$_POST['txt_product_code'.$prod_arr[$i]] ?test_input($_POST['txt_product_code'.$prod_arr[$i]]) :0;
													$product_id = getAfield($conn,"product_id","parameter.product_m","where product_index = $product_index ");
													$batch_id = isset($_POST['txt_batch'.$prod_arr[$i]]) &&$_POST['txt_batch'.$prod_arr[$i]] ?test_input($_POST['txt_batch'.$prod_arr[$i]]) :'';
													$sr = isset($_POST['txt_rate'.$prod_arr[$i]]) &&$_POST['txt_rate'.$prod_arr[$i]] ?test_input($_POST['txt_rate'.$prod_arr[$i]]) :0;		
													$expiry_date =  isset($_POST['txt_expiry'.$prod_arr[$i]]) &&$_POST['txt_expiry'.$prod_arr[$i]] ?getdbexpiry(test_input($_POST['txt_expiry'.$prod_arr[$i]]) ):null;	
													$quantity = isset($_POST['txt_qty'.$prod_arr[$i]]) &&$_POST['txt_qty'.$prod_arr[$i]] ?test_input($_POST['txt_qty'.$prod_arr[$i]]) :0;	
													if(isset($_POST['btn_approve']) && $_POST['btn_approve'] == "Approve")
													{
													$qty_updt=UpdateQry($conn,"counter.refund_stock","qty_out=qty_out+$quantity ","WHERE product_index = $product_index  and batch_id = '$batch_id'  and sr = '$sr'  ");
													if($qty_updt==false)
													{
														pg_query($conn,"ROLLBACK");
														$error=1;
														break;
													}
													}
													if($product_index && $batch_id && $sr && $quantity > 0)
													{
															$qty_chk =  getAfield($conn,"qty_in","counter.refund_stock","where product_index =$product_index and  batch_id= '$batch_id' and sr = '$sr' ");
															if($quantity <=  $qty_chk)
															{
															     $counter_inde=getAfield($conn,"counter_index","counter.refund_m","where refund_index in(select refund_index from counter.refund_d where product_index=$product_index and  batch_id= '$batch_id' and sr = '$sr') ");
													             $ind_upd=UpdateQry($conn,"counter.refund_intend_m","counter_index=$counter_inde","WHERE intend_index = $intend_index");
																	$fields2 = "intend_index, intend_id, product_index, product_id, 
																	batch_id, sr, expiry_date, quantity, listorder, userid";
																	$values2 = "$intend_index, '$intend_id', '$product_index', '$product_id', 
																	'$batch_id', '$sr', '$expiry_date', '$quantity', $listorder, '$CurUsId' ";
																	$dep_insr  =  InsertQry($conn,"counter.refund_intend_d",$fields2,$values2);		
																	if(	$dep_insr)
																	{
																			$error =0;
																			$listorder ++;
																	}
																	else
																	{
																			$error =1;
																			break;
																	}										
															}
															else
															{
																	$msgalert("Please Check the entered Quantity");
																	$error =1;
																	break;
															}
													}
											}
									}
									else
									{
											$error = 1;
											
									}			
							$activity_table_name='counter.refund_intend_m';
							$activity_table_index1=getmaximumvalue('intend_index',$activity_table_name,'');
							$activity_table_index=$activity_table_index1-1;
							$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId);
									if($error == 1)
									{
											pg_query($conn,$ret_wrk);
											$dis_msg = "Operation Failed!!!";
									}
									else if($error == 0 && $activityqry==1)
									{
											pg_query($conn,$com_wrk);
											$dis_msg = $msgs;
											
									}
							}
							else
							{
									$dis_msg = "Please correctly Input all mandatory fields!!";
							}
					}
					else
					{
							$dis_msg = "Operation failed !!!! No provision for Updation ";
					}
			}
			if($dis_msg)
			msgalert($dis_msg);
			$intend_id=getNextIntend($conn);
			?>
			<script>window.parent.location.href='intend_godown.php';</script>
<?php
	}////////////($_SERVER method if//////////
?>
<html>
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
	<link rel="stylesheet" href="../css/jquery.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<script>
		///////// to reload  the page //////////
		function resetall()
		{
				window.parent.location.href='intend_godown.php';
		}
		
		function search_product(row_id)
		{
				window.open("intend_godown_prod_list.php?row_id="+ row_id ,"_blank",'scrollbars=yes,resizable=yes,width=700,height=420');
		}
		function addmoreproduct()
		{
				prod_exst = product_exst_chk();
				if(prod_exst==true)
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
						//var product_prev=timesdis-1;
						clear_tbl_row(timesdis);
						document.getElementById('added'+timesdis).style.display="";
						vlaid=times+'~'+timesdis;
						document.getElementById("product_num").value=vlaid;
				}
				else
				return false;
				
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
						if(!document.getElementById('txt_product_code'+split_value[i]).value.trim())
						{
								alert('Please choose a product');
								document.getElementById('txt_product'+split_value[i]).focus();
								data_missing=1;
								break;
						}
						else if(!document.getElementById('txt_qty'+split_value[i]).value.trim() || document.getElementById('txt_qty'+split_value[i]).value.trim()==0 )
						{
								alert('Please enter a quantity');
								document.getElementById('txt_qty'+split_value[i]).focus();
								data_missing=1;
								break;
						}
						
				}
				//alert(data_missing);
				if(data_missing==1)
				return false;
				else
				return true;
		}
		function clear_tbl_row(rowid)
		{
				document.getElementById('txt_product_code'+rowid).value = '';
				document.getElementById('txt_product'+rowid).value = '';
				document.getElementById('txt_type'+rowid).value = '';
				document.getElementById('txt_batch'+rowid).value = '';
				document.getElementById('txt_expiry'+rowid).value = '';
				document.getElementById('txt_rate'+rowid).value = '';
				document.getElementById('txt_qty'+rowid).value = '';
		}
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
		}
		function fullvalid(type)
		{
				if(!document.getElementById('txt_intend_date').value.trim())
				{
						alert("Please Enter a  Date");
						document.getElementById('txt_intend_date').focus();
						return false;
				}
				else if(product_exst_chk()==false)
				{
						return false;
				}
			    var times=document.getElementById("product_num").value;
							if(times)
							{
							var sp_vlu=times.split('~');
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
				
				var proceed=confirm("Do you want to Proceed");
				if(proceed==true)
				{
				   return true;
				}
				else return false;
							
				
			
		}
		function show_confirm(button_name)
		{
		
			if(button_name == "Save")
			{
			    alert(button_name);
				var r=confirm("Do you want to Save ..?");
				}
			else if(button_name == "Update")
				var r=confirm("Do you want to Update ..?");
					
			if (r==true)
				return true;
			else
				return false;
		}
		
		function go_print()
		{
				id =  document.getElementById('txt_intend_index').value.trim();
				if(id != 0)
				{
						window.open("intend_godown_pdf.php?id="+ id);
				}
				else
				{
						alert("No data for printing");
						return false;
				}
		}
		function cmp_qty(id)
					{
					
							var avail_qty=document.getElementById('txt_stock'+id).value;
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
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<input type="hidden" name="product_num" id="product_num" value="">
<table width="91%" height="259" border="0" align="center" cellpadding="3" cellspacing="3" class="tb_main1m">
<tr >
<td align="center">&nbsp;</td>
<td colspan="2" align="center" class="headerrow"><strong>Indent to Godown </strong></td>
<td colspan="3" align="center">&nbsp;</td>
</tr>
<tr>
  <td class="labels">&nbsp;</td>
  <td colspan="2" class="labels"><fieldset class="fieldsetnew1" >
    <table align="left">
      <tr>
        <td colspan="6" ><legend>Indent Details</legend>
            <input type="hidden" name="txt_intend_index" id="txt_intend_index" value="">
            <input type="hidden" name="txt_app_stat" id="txt_app_stat" value=""></td>
      </tr>
      <tr>
        <td width="139" align="left">Indent No </td>
        <td width="15">:</td>
        <td width="185" ><input type="text" name="txt_intend_id" id="txt_intend_id" class="txtbox" value="<?php echo $intend_id;?>"  maxlength="20"   readonly="true"></td>
        <td  align="left"> Date <span class="error">*</span></td>
        <td >:</td>
        <td ><input type="text" name="txt_intend_date" id="txt_intend_date" value="<?php echo $curnt_date;?>" onBlur="checkDate(this);" class="txtbox"  maxlength="10">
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
  </fieldset></td>
  <td colspan="3" class="labels">&nbsp;</td>
  </tr>
<tr>
<td class="labels">&nbsp;</td>
<td colspan="2" class="labels"><fieldset class="fieldsetnew1">
  <table width="86%">
    <tr>
      <td colspan="12" ><legend>Item Details</legend></td>
    </tr>
    <tr bgcolor="#CC9999">
      <th width="31%" align="center" class="tdtr1s">Description</th>
      <th width="9%" align="center" class="tdtr1s">Type</th>
      <th width="14%" align="center" class="tdtr1s">Batch</th>
      <th width="14%" align="center" class="tdtr1s">Expiry</th>
      <th width="14%" align="center" class="tdtr1s">Rate</th>
	  <th width="14%" align="center" class="tdtr1s">Stock</th>
      <th width="14%" align="center" class="tdtr1s">Quantity</th>
      <th width="4%" bgcolor="#FFFFFF"></th>
    </tr>
    <tr id="added1">
      <td nowrap="nowrap"><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge12" readonly="readonly">
          <input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge12" readonly="readonly">
          <img src="../images/search.png" width="20" height="20"  onClick="return search_product(1);" title="Search" style=" cursor:pointer; "> </td>
      <td><input type="text" name="txt_type1" id="txt_type1" value="" class="txtboxavrg"  style=" width:50px;" readonly="readonly"></td>
      <td><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg" readonly="readonly"></td>
      <td><input type="text" name="txt_expiry1" id="txt_expiry1" value="" class="txtboxavrg" readonly="readonly"></td>
      <td><input type="text" name="txt_rate1" id="txt_rate1" value="" class="txtboxavrg" readonly="readonly"></td>
	   <td><input type="text" name="txt_stock1" id="txt_stock1" value="" class="txtboxavrg" readonly="readonly"></td>
      <td><input type="text" name="txt_qty1" id="txt_qty1" value="" class="txtboxavrg" onKeyPress="return numeric(event);" onKeyUp="cmp_qty(1);" onChange="return stringchknum(this);"  >
      <td><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="return addmoreproduct();"/></td>
    </tr>
    <?php
for($im=2;$im<=50;$im++)
{
?>
    <tr id="<?php echo 'added'.$im;?>" style="display:none ">
      <td nowrap="nowrap"><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly">
          <input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly">
          <img src="../images/search.png" width="20" height="20"  title="Search" style=" cursor:pointer;" onClick="return search_product(<?php echo $im ?>);" > </td>
      <td><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="txtboxavrg"  style=" width:50px;" readonly="readonly"></td>
      <td><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
      <td><input type="text" name="txt_expiry<?php echo $im ?>" id="txt_expiry<?php echo $im ?>" value="" class="txtboxavrg"  readonly></td>
      <td><input type="text" name="txt_rate<?php echo $im ?>" id="txt_rate<?php echo $im ?>" value="" class="txtboxavrg" raedonly></td>
	  <td><input type="text" name="txt_stock<?php echo $im ?>" id="txt_stock<?php echo $im ?>" value="" class="txtboxavrg" raedonly></td>
      <td><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="txtboxavrg" onKeyPress="return numeric(event);" onKeyUp="cmp_qty(1);" onChange="return stringchknum(this);" ></td>
      <td><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>
    </tr>
    <?php
}
?>
  </table>
</fieldset></td>
<td colspan="3" class="labels">&nbsp;</td>
</tr>
<tr>
<td width="1%">&nbsp;</td>
<td width="49%" align="right"><input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>
<input type="submit" name="btn_approve" id="btn_approve" class="button1m" value="Approve" onClick="return fullvalid(this.id);" style=" display : none ">
<input type="Button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style=" display : none "></td>
<td width="49%" align="left"><input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
<td width="1%">&nbsp;</td>
</tr>
</table>
</form>
		<table width="90%" align="center">
		<tr><td>
		<table id="indent_godown_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th >Indent No, </th>
		<th >Indent Date</th>
		<th >Status</th>
		<th >Approve Status</th>
		<th>Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >Indent No </th>
		<th >Indent Date </th>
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
				$('#indent_godown_grid').DataTable({
					 "order": [ 1, 'desc' ],
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 4 }],
					"sAjaxSource": "intend_godown_grid.php"
				});
				
		  		$('#indent_godown_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#indent_godown_grid tbody,tfoot').css(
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
function getNextIntend($conn)
{
		if($conn)
		{
				$qry_nxt="SELECT intend_id
  			FROM counter.refund_intend_m 
			order by to_number(intend_id,'999999999999999999999999999999') desc limit 1";
				/*$rslt=pg_query($conn,"select intend_id from 
				counter.refund_intend_m where 
				intend_index = ( select max(intend_index) as intend_index 
				from counter.refund_intend_m 
				where intend_date=(select max(intend_date) from counter.refund_intend_m)) ");*/
				$rslt=pg_query($conn,$qry_nxt);
				$myRow=pg_fetch_object($rslt);
				$intend_id=$myRow->intend_id;
				$id=explode("/", $intend_id);
				$nxtid=$id[1]+1;
				$nxt_isu_id='RCTR/'.$nxtid;
				return($nxt_isu_id);
		}
}
?>