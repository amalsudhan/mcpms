<?php
$start = microtime(true);
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("../Counter/counter_sales_ajax.js");
	include("../Counter/counter_sales_ajax1.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$roleid=$_SESSION['user_role']; 
	$encripted_menuidies=$_REQUEST['pstr']; 
	//$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$flagfunc=1;
	//$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$savefunc=1;
	$CurUserName=$_SESSION['kelerpuser'];
	$user_offtype_id=$_SESSION['office_type'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$pdt_value = isset($_POST['txt_product1']) && $_POST['txt_product1'] ?test_input($_POST['txt_product1']) :'null';
		/*if($user_offtype_id==3 && $sel_officeid)
	{
			//$counterid=getAfield($conn,"counter_index","security.officedetails","where officeid=$sel_officeid");
			//$_SESSION['counter_id']=$counterid;
			//$UsrOffi=getAfield($conn,"counter_name","parameter.counter_m","where counter_index=$counterid");
	}*/
	$counter_index=8;
	if($counter_index)
	{
			$counter_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index=$counter_index");
			$lbill_index=getlastbillno($conn);
			$lastbill_no=getAfield($conn,"billno","counter.sales_m","where bill_index='$lbill_index'");
			$lastbillamt=getAfield($conn,"amount","counter.sales_d","where billno='$lastbill_no'");
			$nbillno =getnextbillno($conn);
			$billno = $counter_name.'/'.$nbillno;
			if($_SERVER['REQUEST_METHOD']=="POST")
			{
					if(isset($_POST['btn_save']))
					{
					$beg_wrk="BEGIN WORK";
					$ret_wrk="ROLLBACK WORK";
					$com_wrk="COMMIT WORK";
					
					$bill_date = isset($_POST['txt_bill_date']) && $_POST['txt_bill_date'] ?getdbdate(test_input($_POST['txt_bill_date'])) :'null';
					$total = isset($_POST['txt_net_amt']) && $_POST['txt_net_amt'] ?test_input($_POST['txt_net_amt']) :0;
					$patient = isset($_POST['txt_patient']) && $_POST['txt_patient'] ?test_input($_POST['txt_patient']) : '';
					$doctor = isset($_POST['txt_doctor']) && $_POST['txt_doctor'] ?test_input($_POST['txt_doctor']) : '';
					$shift = "M";
					$bill_time=date('H:i:s');
					$userid = $CurUsId;
					pg_query($conn,$beg_wrk);
					pg_query($conn,"LOCK TABLE counter.salescountup IN ROW EXCLUSIVE MODE");
					$nbillno =getnextbillno($conn);
					$billno = $counter_name.'/'.$nbillno;
					if($billno && $bill_date && $total>0 && $userid)
					{
							
							$fields = "billno, bill_date, total, patient, doctor,shift,bill_time, counter_index, userid";
							$values = "'$billno', '$bill_date', '$total', '$patient', '$doctor','$shift','$bill_time', '$counter_index', '$userid'";
							pg_query($conn,"LOCK TABLE counter.sales_m IN ROW EXCLUSIVE MODE");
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
											$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id' and sel_price = '$mrp' " );											 
											$Stock_Qty=getAfield($conn,"counter_quantity ","godown.stock_godown_d ","where stock_godown_m_index = $Stock_godown_index  " );			
											
											if( $product_index && $batch_id && ($quantity<=$Stock_Qty ))
											{
													
													$product_id = getAfield($conn,"product_id","parameter.product_m","where product_index = '$product_index' ");
													$counter_id = getAfield($conn,"counter_id","parameter.counter_m","where counter_index = '$counter_index' ");
													$fields2 = " bill_index, billno, product_index, product_id, 
													batch_id, counter_index, counter_id, quantity, amount, mrp, listorder ";
													$values2 = " '$bill_index', '$billno', '$product_index', '$product_id', 
													'$batch_id', '$counter_index', '$counter_id', '$quantity', '$amount', '$mrp', '$listorder' ";
													
													$dep=InsertQry($conn,"counter.sales_d",$fields2,$values2);
													if($dep)
													{
															$listorder++;
															$stock_godown = pg_query($conn,"SELECT stock_godown_m_index FROM godown.stock_godown_m where product_index = $product_index and batch_id = '$batch_id' and sel_price = '$mrp' ");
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
							if($error == 1)
							{
									pg_query($conn,$ret_wrk);
									$dis_msg = "Operation failed !!!";
							}
							else if($error == 0)
							{
									$counter_up = UpdateQry($conn,"counter.salescountup","nbillno = '$nbillno'","where counter_index = '$counter_index' ");
									pg_query($conn,$com_wrk);
									//$dis_msg = "Saved Successfully!!";
									echo "<script> alert('Saved Successfully!!'); 
									window.open('bill_print.php?billid=$bill_index'); </script>";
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
			
		?>
		<html>
		<head>
		<link rel="stylesheet" href="../css/jquery.css">
			<title>Govt.Medical College Hospital</title>
			<script src="../js/jquery2.js"></script>
			<script src="../js/jquery3.js"></script>
		
			<link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
			<script src="//code.jquery.com/jquery-1.10.2.js"></script>
				<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script> 
				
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
clear_tbl_row(val);
  $(document).ready(function(){
  $("#txt_product"+val).autocomplete({
        source: 'searchpdt_man.php', // The source of the AJAX results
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
					function autosearchenter(val,kv)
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
					}
					function resetall()
					{
							window.parent.location.href='counter_sales.php';
					}
					function fullvalid()
					{
														
							if(!document.getElementById('txt_bill_date').value.trim())
							{
									alert("Bill date must be filled out!!!!!");
									document.getElementById('txt_bill_date').focus();
									return false;
							}
							
							else 
							{
									//row_exst_chk();
									prod_exst=product_exst_chk();
									if(prod_exst==true)
									{
											return true;
									}
									else
									{
									//return false;
									row_exst=row_exst_chk();
									if(row_exst==true)
									{
										return true;
									}
									else
									{
									  return false;
									}
									}
							}
							
							// goaction_print();
					}
					
					function search_action(row_id)
					{
							counter_index=document.getElementById('txt_counter_index').value.trim();
							window.open("counter_sales_search.php?row_id="+row_id+"&counter_index="+ counter_index ,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
							
					}
					
					////to find total amount of product
					function total_amt(id)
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
							
							
					}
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
							document.getElementById('txt_net_amt').value=tot;
					}
					function addmoreproduct()
					{
							prod_exst= product_exst_chk();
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
							var times=document.getElementById("product_num").value;
							var sp_vlu=times.split('~');
							//alert(sp_vlu);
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
							        if(!document.getElementById('txt_product_code'+split_value[i]).value.trim() && !document.getElementById('txt_qty'+split_value[i]).value.trim())
									{
									return false;
									}
									else if(!document.getElementById('txt_product_code'+split_value[i]).value.trim())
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
							}
							if(data_missing==1)
							return false;
							else
							return true;
					}
					
					function row_exst_chk()
					{
					   var times=document.getElementById("product_num").value; 
							split_value=new Array();
							split_value=times.split('~')
							split_value[0]=1;
							//alert(split_value.length);
							for(i=0; i<split_value.length;i++)
							{
							     if(i==0)
								 {
								  if(!document.getElementById('txt_product_code'+split_value[i]).value.trim() && !document.getElementById('txt_qty'+split_value[i]).value.trim())
								  alert("The First Row Must Fill");
								 }
								 else
								 {
								 if(!document.getElementById('txt_product_code'+split_value[i]).value.trim() && !document.getElementById('txt_qty'+split_value[i]).value.trim())
								 {
								   alert("Delete the Missing row");
								   document.getElementById('txt_product'+split_value[i]).focus();
								}
							}
							}
						
					}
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
							if((document.getElementById('habitclear').value==""));
							{var first_row_val=1;}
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
			<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
				<tr class="headerrow">
					<td colspan="6" align="center">COUNTER SALE</td>
				</tr>
				<tr>
				<td colspan="4" class="labels">
				<fieldset class="fieldsetnew1">
				
				<table align="center">
				
					<tr>
					  <td colspan="6" >	<legend>Sales Bill</legend>
					  <input type="hidden" name="txt_counter_index" id="txt_counter_index" value="<?php echo $counter_index;?>">
					</tr>
					<tr>
					<td width="139" align="left">Bill No. </td>
					  <td width="15">:</td>
					<td width="185" ><input type="text" name="txt_bill_no" id="txt_bill_no" class="txtbox" value="<?php echo $billno; ?>"  maxlength="20"   readonly="true"></td>
					<td  align="left">Date <span class="error">*</span></td>
					<td >:</td>
					<td ><input type="text" name="txt_bill_date" id="txt_bill_date" value="<?php echo $curnt_date;?>" onBlur="checkDate(this);" class="txtbox"  maxlength="10">
					  <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
					  <script type="text/javascript">
						Calendar.setup({
						inputField : "txt_inv_date",
						ifFormat : "%d/%m/%Y",
						button : "cal1"
						}); 
					  </script></td>
				</tr>
				<tr>
					<td  align="left">Patient</td>
					<td >:</td>
					<td ><input name="txt_patient" type="text" id="txt_patient" class="txtbox"></td>
					<td width="136" align="left">Doctor</td>
					<td width="11" >:</td>
					<td width="200" ><input name="txt_doctor" type="text" id="txt_doctor" class="txtbox"></td>
					
				</tr>
				</table>
			</fieldset></td>
		   <td colspan="2"></td>
		  </tr>
		  
			  <tr>
				<td colspan="4" class="labels"><fieldset class="fieldsetnew1" >
				<table width="964">
					<tr>
						
						<td colspan="5" ><legend>Bill Details</legend></td>
						 <td colspan="7"></td>
					</tr>
				<tr bgcolor="#CC9999">
					<th width="213" align="center" class="tdtr1s">Product Name</th>
					<th width="50" align="center" class="tdtr1s">Type</th>
					<th width="70" align="center" class="tdtr1s">Mfgr</th>
					<th width="70" align="center" class="tdtr1s">Batch ID</th>
					<th width="70" align="center" class="tdtr1s">Ex. Date</th>
					<th width="70" align="center" class="tdtr1s">MRP</th>
					<th width="70" align="center" class="tdtr1s">Rate</th>
					<th width="100" align="center" class="tdtr1s">Available Stock</th>
					<th width="70" align="center" class="tdtr1s">Quantity</th>
					<th width="70" align="center" class="tdtr1s">Amount</th>
					<th width="63" bgcolor="#FFFFFF"></th>
				</tr>
				<tr id="added1">
					<td nowrap="nowrap"><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge12" title="For choosing product Click on the search icon" onKeyPress="return pdtautocomplete(1,this.value);" onKeyUp="return autosearch(1,event);" onChange="load_pdt_details('Pdt_details',1,this.value);" >					  
					<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(1);" title="Search" style=" cursor:pointer; ">
					<input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge12" readonly="readonly">
					<input type="hidden" name="txt_index1" id="txt_index1" value="" class="txtboxlarge12">
				  </td><td><input type="text" name="txt_type1" id="txt_type1" value="" class="textboxsmallpage" style="width:50px; " readonly="readonly"></td>
					<td><input type="text" name="txt_mfg1" id="txt_mfg1" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_batch1" id="txt_batch1" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_expiry1" id="txt_expiry1" value="" class="textboxsmallpage" readonly="readonly" ></td>
					<td><input type="text" name="txt_mrp1" id="txt_mrp1" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_rate1" id="txt_rate1" value="" class="textboxsmallpage" readonly="true"  ></td>
					<td><input type="text" name="txt_avail1" id="txt_avail1" value="" class="textboxsmallpage"  style="width:100px; " readonly="readonly"  ></td>
					<td><input type="text" name="txt_qty1" id="txt_qty1" value="" class="textboxsmallpage" onKeyPress="return numeric(event);" onKeyDown="return checksameval(1);" onKeyUp="cmp_qty(1);total_amt(1);return autosearchenter(1,event);" onCopy="return false" onPaste="return false"  ></td>
					<td><input type="text" name="txt_amount1" id="txt_amount1" value="" class="textboxsmallpage" readonly="true"  ></td>
					<td><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="return addmoreproduct();"/></td> 
					<td><img src="../images/del.png" id="habitclear" name="habitclear"  onclick="clearproduct1();"/></td>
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
					<td><input type="text" name="txt_expiry<?php echo $im ?>" id="txt_expiry<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_mrp<?php echo $im ?>" id="txt_mrp<?php echo $im ?>" value="" class="textboxsmallpage" readonly="readonly"></td>
					<td><input type="text" name="txt_rate<?php echo $im ?>" id="txt_rate<?php echo $im ?>" value="" class="textboxsmallpage" readonly="true"></td>
					<td><input type="text" name="txt_avail<?php echo $im ?>" id="txt_avail<?php echo $im ?>" value="" class="textboxsmallpage" style="width:100px;" readonly="readonly"></td>
					<td><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="textboxsmallpage" onKeyPress="return numeric(event);" onKeyDown="return checksameval(<?php echo $im ?>);" onKeyUp="cmp_qty(<?php echo $im ?>);total_amt(<?php echo $im ?>);return autosearchenter('<?php echo $im ?>',event);"></td>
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
					<!--<td width="17%">&nbsp;</td>-->
					<td width="20%"><i><font color="#FF0000"><font size="2">Last Bill No: <?php print($lastbill_no);?></font></font></i></td><td width="20%"><i><font color="#FF0000"><font size="2">Last Bill Amount: Rs.<?php print($lastbillamt);?></font></font></i></td>
					<!--<td width="1%"></td>-->
					<td width="20%" align="right"><input type="submit" name="btn_save" id="btn_save" value="Save" onClick="return fullvalid();" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>
					<input type="submit" name="btn_approve" id="btn_approve" class="button1m" value="Approve" onClick="return fullvalid(this.id);" style=" display : none ">
					<input type="Button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style=" display : none "></td>
					<td width="39%" align="left"><input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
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
	$rslt=pg_query($conn,"select max(bill_index) as maxbillindex from counter.sales_m where  counter_index='$counter_index'");
	if($myRow=pg_fetch_object($rslt))
	$lastbill_index=$myRow->maxbillindex;
	//$nxtid=$nbillno+1;
	return($lastbill_index);
}
?>