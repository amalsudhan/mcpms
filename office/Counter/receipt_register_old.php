<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Counter/mcpmsajaxcountr.js");
	include("../System/headermaster.php");
	include("../Counter/mcpmscounter.js");
	//include("../Counter/mcpmsajaxcoun.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	//echo $CurUsId;
	$UsrOffiId=$_SESSION['office_type'];
	$roleid=$_SESSION['user_role']; 
	$encripted_menuidies=$_REQUEST['pstr']; 
	//$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$flagfunc=1;
	//$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$savefunc=1;
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}
	
	if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;
	
	
	$rcpt_code=getnextrecipt($conn,$counter_indx);
	
	///////////////Get Next counter Code/////////////////////////////////////////////////////////////////////////////////////////
	function getnextrecipt($conn,$counter_indx)
	{
		$cryr=date('y');
		if($counter_indx)
		{
			$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index='$counter_indx'");
			$qry="SELECT creceipt_id
  			FROM counter.counter_receipt_m 
			where counter_index='$counter_indx' 
			order by to_number(creceipt_id,'999999999999999999999999999999') desc limit 1";
			//$rslt=pg_query($conn,"select max(receiptid) as rid from counter.counter_receipt_m where counter_index=$counter_indx");
			$rslt=pg_query($conn,$qry);
			$myRow=pg_fetch_object($rslt);
			$recipt_id=$myRow->creceipt_id;
			if($recipt_id)
			{
				$id=explode("/", $recipt_id);
				$nxt_id=$id[2]+1;
				
			}
			else
				$nxt_id=1;
			
			$nxt_rct_id=$counter_id.'/RCT/'.$nxt_id;
			return($nxt_rct_id);
		}
	}
	
	
		
	if(isset($_POST['butn_save']))
	{	
		$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
		$recipt_num=isset($_POST["recipt_num"]) && $_POST["recipt_num"] ? test_input($_POST["recipt_num"]) : '';
		$date=isset($_POST["dated"]) && $_POST["dated"] ? test_input($_POST["dated"]) : '';
		$db_date=getdbdate($date);
		$corder_indx=isset($_POST["issueid"]) && $_POST["issueid"] ? test_input($_POST["issueid"]) : '0';
		$select=isset($_POST["sel_from"]) && $_POST["sel_from"] ? test_input($_POST["sel_from"]) : '0';
		if($select==1)
		{
			$corder_id=getAfield($conn,"issue_id","godown.counter_issue_m","where issue_index='$corder_indx'");
		}
		else
		if($select==2)
		{
			$corder_id='';
		}
		$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index='$counter_indx'");
		$counter_index=$counter_indx;
		$val=1;
		$recexp=explode("/", $rcpt_code);
		$receiptid=$recexp[2];
		
		
		if($_POST['butn_save']=="Save")
		{
				$begtrans="BEGIN ";
				$error=0;
				$chk_stock=0;
				$exctrans=pg_query($conn,$begtrans);
				$recipt_num=getnextrecipt($conn,$counter_indx);
				$recexp=explode("/", $recipt_num);
				$receiptid=$recexp[2];
				if($num_product && $recipt_num && $date && $corder_indx && $receiptid)
				{
					
					$mesgmain=InsertQry($conn,"counter.counter_receipt_m","creceipt_id,creceipt_date,corder_index,corder_id,userid,counter_index,receiptid","'$recipt_num','$db_date','$corder_indx','$corder_id','$CurUsId','$counter_index',$receiptid");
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
						$product_id=isset($_POST["txt_pr_id".$val]) && $_POST["txt_pr_id".$val] ? test_input($_POST["txt_pr_id".$val]) : '';
						$prodct_index=getAfield($conn,"product_index","parameter.product_m","where product_id='$product_id'");
						$batch_id=isset($_POST["txt_batch".$val]) && $_POST["txt_batch".$val] ? test_input($_POST["txt_batch".$val]) : '';
						$expiry_date=isset($_POST["txt_exp".$val]) && $_POST["txt_exp".$val] ? test_input($_POST["txt_exp".$val]) : '';
						$db_exp=getdbdate($expiry_date);
						$sr=isset($_POST["txt_sr".$val]) && $_POST["txt_sr".$val] ? test_input($_POST["txt_sr".$val]) : '';
						$qty_received=isset($_POST["txt_recived".$val]) && $_POST["txt_recived".$val] ? test_input($_POST["txt_recived".$val]) : 0;
						if($prodct_index && $batch_id && $expiry_date && $sr>0 && $qty_received>0)
						//if(!$expiry_date) $expiry_date='';
						//if($prodct_index && $batch_id && $sr>0 && $qty_received>=0)
						{
							//echo $prodct_index."<br>";
							$stock=get_godown_stock($prodct_index);
							if($stock>0 && $qty_received<=$stock)
							{
								$creceipt_index=getAfield($conn,"creceipt_index","counter.counter_receipt_m","where creceipt_id='$recipt_num'");
								$mesgsub=InsertQry($conn,"counter.counter_receipt_d","creceipt_index,creceipt_id,product_index,product_id,batch_id,expiry_date,sr,qty_received","'$creceipt_index','$recipt_num','$prodct_index','$product_id','$batch_id','$db_exp','$sr','$qty_received'");
								if($mesgsub==false)
								{
									pg_query($conn,"ROLLBACK");
									$error=1;
									break;
								}
								$chck_stock_m=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_id='$product_id' and batch_id='$batch_id' and sel_price='$sr'");
								
								if($chck_stock_m)
								{
									$updt_qty=UpdateQry($conn,"godown.stock_godown_m","quantity=quantity-$qty_received","where stock_godown_m_index='$chck_stock_m'");
									if($updt_qty==false)
									{
										pg_query($conn,"ROLLBACK");
										$error=1;
										break;
									}
									$chck_stock_d=getAfield($conn,"stock_godown_d_index","godown.stock_godown_d","where stock_godown_m_index='$chck_stock_m' and counter_index='$counter_index'");
									
									if($chck_stock_d)
									{
										$qty_updt=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=counter_quantity+$qty_received","where stock_godown_d_index='$chck_stock_d'");
										if($qty_updt==false)
										{
											pg_query($conn,"ROLLBACK");
											$error=1;
											break;
										}
									}
									else
									{
									
										$qty_insrt=InsertQry($conn,"godown.stock_godown_d","stock_godown_m_index,counter_index,counter_quantity","'$chck_stock_m','$counter_index','$qty_received'");
										if($qty_insrt==false)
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
									break;
								}
								
							}
							else
							{
								$chk_stock=1;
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
				
				//echo $chk_stock;
				if($chk_stock==1)
				{
					print("<script>alert('Please Contact Godown For Stock Details');</script>");
				}
				else
				if($error==0 && $chk_stock==0)
				{
					$status=UpdateQry($conn,"godown.counter_issue_m","status='C'","where issue_index='$corder_indx'");
					//$status=UpdateQry($conn,"godown.counter_issue_m","status='C'","where issue_index='$corder_indx'");
					if($status==false)
					{
						pg_query($conn,"ROLLBACK");
					}
					else
					{
						pg_query($conn,"COMMIT");
						$ord_index=getAfield($conn,"corder_index","godown.counter_issue_m","where issue_index='$corder_indx'");
						$status1=UpdateQry($conn,"counter.counter_order_m","status='C'","where corder_index='$ord_index'");
						if($status==false)
						{
							pg_query($conn,"ROLLBACK");
						}
						else
						{
						pg_query($conn,"COMMIT");
						print("<script>alert('Product Accepted'); window.parent.location.href='receipt_register.php';</script>");
						}
						
					}
				}
				else
				{
					print("<script>alert('Product Accepting Failed');</script>");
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
			window.parent.location.href='receipt_register.php';
		}
		function fullvalid(btnid)
		{
			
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
			if(document.getElementById("issueid").value==0)
			{
				alert("Please Select Issue Id");
				document.getElementById("issueid").focus();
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
		
		
		function goaction_office()
		{
			var creceipt_index=document.getElementById("crecipt_index").value;
			
			window.open ('recipt_reg_report.php?creceipt_index='+creceipt_index);
			
		}
		
		function goaction_word()
		{
			var creceipt_index=document.getElementById("crecipt_index").value;
			
			window.open ('recipt_word_report.php?creceipt_index='+creceipt_index);
			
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
	<input type="hidden" name="crecipt_index" id="crecipt_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>COUNTER RECEIPT DETAILS</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Stock receipt  Details</legend></td>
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
			<td><select name="sel_from" id="sel_from" class="combo_small" onChange="return ajaxpagemcpms('Load_issue');">
                <option value="0" selected>--Select--</option>
				<option value="1">Godown</option>
				<option value="2">Counter</option>
            </select></td>
			<td width="7%"></td>
			<td width="15%"></td>
			
		</tr>
		<tr>
			<td width="21%" align="left">&nbsp;</td>
			<td align="left" style="font-size:12px; font-weight:bold ">Issue Id <span class="mandatory">*</span></td>
			<td>:</td>
			<td><select name="issueid" id="issueid" class="combo_small" onChange="return ajaxpagemcpms('Load_prdct_detail');">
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
		<td class="labels"></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			
			<td align="center"> 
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
		<table id="counter_recipt_reg_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="33%" >Receipt Id</th>
		<th width="27%" >Date</th>
		<th width="24%" >Issue Id</th>
		<th width="16%">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >Receipt Id</th>
		<th >Date</th>
		<th >Issue Id</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#counter_recipt_reg_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 3 }],
					"sAjaxSource": "counter_recipt_reg_grid.php"
				});
				
		  		$('#counter_recipt_reg_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#counter_recipt_reg_grid tbody,tfoot').css(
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