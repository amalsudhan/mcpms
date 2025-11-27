<?php
$start = microtime(true);
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("../Godown/refund_indent_ajax.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	$receipt_id=getNextReceipt($conn);
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	///////////////////////////////////////////////////////for privilage/////////////////////////
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_refund'];
	$_SESSION['pster_refund']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=0;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	if($_SERVER['REQUEST_METHOD']=="POST")
	{
			$beg_wrk="BEGIN WORK";
			$ret_wrk="ROLLBACK WORK";
			$com_wrk="COMMIT WORK";
			
			$receipt_date=isset($_POST['txt_receipt_date']) && $_POST['txt_receipt_date'] ?getdbdate(test_input($_POST['txt_receipt_date'])) :null;
			$intend_index=isset($_POST['cmb_intend_id']) && $_POST['cmb_intend_id'] ?$_POST['cmb_intend_id'] :'0';
			
			pg_query($conn,$beg_wrk);
			if(isset($_POST['butn_save']) && $_POST['butn_save'] == "Save" )
			{
					if($receipt_id && $receipt_date && $intend_index)
					{
							$intend_id =  getAfield($conn,"intend_id","counter.refund_intend_m","where intend_index = $intend_index  ");
							$fields ="receipt_id, receipt_date, intend_id, userid,intend_index";
							$values = "'$receipt_id', '$receipt_date', '$intend_id', $CurUsId,$intend_index";

							$main_insr  =  InsertQry($conn,"godown.godown_receipt_m",$fields,$values);
							if(	$main_insr )
							{
									$receipt_index = getAfield($conn,"receipt_index","godown.godown_receipt_m","where receipt_id ='$receipt_id' ");

									$prod_num = isset($_POST['product_num']) && $_POST['product_num'] ?trim($_POST['product_num'] ): '';
									$prod_arr = split('~',$prod_num);
									$prod_arr[0] = 1;
									$listorder = 1;
									$prod_exst_stat = 0;
									for ($i=0; $i<count($prod_arr); $i++)
									{
											$product_index=isset($_POST['txt_product_code'.$prod_arr[$i]]) &&$_POST['txt_product_code'.$prod_arr[$i]] ?test_input($_POST['txt_product_code'.$prod_arr[$i]]) :0;
											$product_id = getAfield($conn,"product_id","parameter.product_m","where product_index = $product_index ");
											$batch_id = isset($_POST['txt_batch'.$prod_arr[$i]]) &&$_POST['txt_batch'.$prod_arr[$i]] ?test_input($_POST['txt_batch'.$prod_arr[$i]]) :'';
											$sr = isset($_POST['txt_rate'.$prod_arr[$i]]) &&$_POST['txt_rate'.$prod_arr[$i]] ?test_input($_POST['txt_rate'.$prod_arr[$i]]) :0;		
											$expiry_date =  isset($_POST['txt_expiry'.$prod_arr[$i]]) &&$_POST['txt_expiry'.$prod_arr[$i]] ?getdbexpiry(test_input($_POST['txt_expiry'.$prod_arr[$i]]) ):null;	
											$qty = isset($_POST['txt_intend_qty'.$prod_arr[$i]]) &&$_POST['txt_intend_qty'.$prod_arr[$i]] ?test_input($_POST['txt_intend_qty'.$prod_arr[$i]]) :0;	
											
											if($product_index && $batch_id && $sr && $qty > 0)
											{
													$prod_exst_stat = 1;
													$fields2 = "   receipt_index, receipt_id, product_index, product_id, batch_id, sr, expiry_date, qty";
													$values2 = "   $receipt_index, '$receipt_id', '$product_index', '$product_id', '$batch_id', '$sr', '$expiry_date', '$qty' ";
													$dep_insr  =  InsertQry($conn,"godown.godown_receipt_d",$fields2,$values2);		
													if(	$dep_insr)
													{
															$listorder ++;
															//$fields3 = " qty_out=(qty_out + $qty)";
															//$stock_upd=UpdateQry($conn,"counter.refund_stock",$fields3,"WHERE product_index = $product_index  and batch_id = '$batch_id'  and sr = '$sr'  ");
															//if($stock_upd)
															//{
																	//$error = 0;
																	$refund_intend_stat_updt=UpdateQry($conn,"counter.refund_intend_m","status = 'C' ","WHERE intend_index = $intend_index    ");
																	if($refund_intend_stat_updt)
																	{
																			$error = 0;
																			/* $fields4 = " quantity = (quantity + $qty)";
																			$gdwn_updt=UpdateQry($conn,"godown.stock_godown_m",$fields4,"WHERE product_index = $product_index  and batch_id = '$batch_id'  and sel_price = '$sr'  ");
																			if($gdwn_updt)
																			{
																					$error = 0;
																			}
																			else
																			{
																					$error =1;
																					break;
																			} */
																	}
																	else
																	{
																			$error = 1;
																			break;
																	}
																	
																	
															//}
															//else
															//{
																	//$error  =  1;
																	//break;
															//}
													
													}
													else
													{
															$error =1;
															break;
													}										
											
											}
									}
									if($prod_exst_stat == 0)
									{
											$error =1;
											msgalert("There is no products to accept!!");
									}
							}
							else
							{
									$error = 1;
									
							}	
							$activityflag=2;
							$activity_table_name='godown.godown_receipt_m';
							$activity_table_index1=getmaximumvalue('receipt_index',$activity_table_name,'');
							$activity_table_index=$activity_table_index1-1;
							$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId);
							if($error == 1 && $activityqry==1)
							{
									pg_query($conn,$ret_wrk);
									$dis_msg = "Operation Failed!!!";
							}
							else if($error==0 && $activityqry==1)
							{
									pg_query($conn,$com_wrk);
									//$dis_msg = "Products Accepted Successfully!!!";
									print("<script>alert('Products Accepted Successfully');</script>");
									print("<script> window.parent.location.href='refund_indent.php?pastr='$encripted_menuidies;</script>");
									
							}
					}
					else
					{
							$dis_msg = "Please correctly Input all mandatory fields!!";
					}
			}
			
			if($dis_msg)
			msgalert($dis_msg);
			$intend_id=getNextReceipt($conn);
			?>
			<script>window.parent.location.href='refund_indent.php';</script>
<?php
	}////////////($_SERVER method if//////////
?>
<html>
<head>
	
	<title>Govt.Medical College Hospital</title>
	<script type="text/javascript">
		///////// to reload  the page //////////
		function resetall()
			{
					//document.getElementById("butn_company").value='Add Company';
					window.parent.location.href='refund_indent.php';
			}
		function fullvalid(id)
		{
		 if(!document.getElementById('txt_receipt_date').value.trim())
				{
						alert("Please Enter a  Date");
						document.getElementById('txt_receipt_date').focus();
						return false;
				}
				
				else if(document.getElementById('cmb_intend_id').value==0)
				{
						alert("Please Choose a Intend No.");
						document.getElementById('cmb_intend_id').focus();
						return false;
				}
				else
				{
					var prod_num=document.getElementById('product_num').value;
					prod_num_arr=prod_num.split('~');
					prod_num_arr[0]=1;
					for(var i=0;i<prod_num_arr.length;i++)
					{
							 if(!document.getElementById("txt_product"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Choose a product");
								document.getElementById("txt_product"+prod_num_arr[i]).focus();
								return false;
							}
							else if(!document.getElementById("txt_batch"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a Batch Id");
								document.getElementById("txt_batch"+prod_num_arr[i]).focus();
								return false;
							}
							else  if(!document.getElementById("txt_expiry"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a Expiry Date");
								document.getElementById("txt_expiry"+prod_num_arr[i]).focus();
								return false;
								
							}
							else  if(!document.getElementById("txt_intend_qty"+prod_num_arr[i]).value.trim())
							{
								
								alert("Please Enter a Quantity");
								document.getElementById("txt_intend_qty"+prod_num_arr[i]).focus();
								return false;
								
							}
							
							
					}
			}
			
			
			var  val = show_confirm(id);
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
		
		
		
		function go_print()
		{
		       //alert("ss");
				id =  document.getElementById('txt_receipt_index').value.trim();
				//alert("ss");
				if(id != 0)
				{
						window.open("refund_indent_pdf.php?id="+ id);
				}
				else
				{
						alert("No data for printing");
						return false;
				}
		}
		
		
		
		

</script>
	
	
	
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
	<input type="hidden" name="product_num" id="product_num" value="">
<table width="91%" height="259" border="0" align="center" cellpadding="3" cellspacing="3" class="tb_main1m">
<tr >

<td colspan="6" align="center" class="headerrow"><strong>Godown Receipt Details From Refund Counter</strong></td>

</tr>
<tr>
  <td class="labels">&nbsp;</td>
  <td colspan="2" class="labels"><fieldset class="fieldsetnew1" >
    <table align="left">
      <tr>
        <td colspan="6" ><legend>Refund Indent Details</legend>
            <input type="hidden" name="txt_receipt_index" id="txt_receipt_index" value="">            
      </tr>
      <tr>
        <td width="139" align="left">Receipt No </td>
        <td width="15">:</td>
        <td width="185" ><input type="text" name="txt_receipt_id" id="txt_receipt_id" class="txtbox" value="<?php echo $receipt_id;?>"  maxlength="20"   readonly="true"></td>
        <td width="125"  align="left"> Receipt Date <span class="error">*</span></td>
        <td width="6" >:</td>
        <td width="201" ><input type="text" name="txt_receipt_date" id="txt_receipt_date" value="<?php echo $curnt_date;?>" onBlur="checkDate(this);" class="txtbox"  maxlength="10">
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
        <td align="left">Indent No <span class="error">*</span></td>
        <td>&nbsp;</td>
        <td ><select name="cmb_intend_id"  id="cmb_intend_id" class="combo_small" onChange="load_details('LoadProducts',this.value)">
				<option value="0">--Select Indent No--</option>
				<?php LoadCombomultiple($conn,"counter.refund_intend_m" ,"intend_index" ,"intend_id","intend_date",$intend_index,"where  app_status = '3' and  status = 'P' ","order by intend_index desc") ;?>
       		 </select></td>
        <td  align="left">&nbsp;</td>
        <td >&nbsp;</td>
        <td >&nbsp;</td>
      </tr>
    </table>
  </fieldset></td>
  <td colspan="3" class="labels">&nbsp;</td>
  </tr>
<tr>
<td class="labels">&nbsp;</td>
<td colspan="2" class="labels"><fieldset class="fieldsetnew1">
  <table width="85%">
    <tr>
      <td colspan="11" ><legend>Item Details</legend></td>
    </tr>
    <tr bgcolor="#CC9999">
      <th width="24%" align="center" class="tdtr1s">Description</th>
      <th width="9%" align="center" class="tdtr1s">Type</th>
      <th width="12%" align="center" class="tdtr1s">Batch</th>
      <th width="13%" align="center" class="tdtr1s">Expiry</th>
      <th width="12%" align="center" class="tdtr1s">Rate</th>
      <th width="13%" align="center" class="tdtr1s">Quantity Indented </th>
    </tr>
    <tr id="added1">
      <td><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge12" readonly="readonly">
          <input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge12" readonly="readonly">
           </td>
      <td><input type="text" name="txt_type1" id="txt_type1" value="" class="txtboxavrg"  style=" width:50px;" readonly="readonly"></td>
      <td><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg" readonly="readonly"></td>
      <td><input type="text" name="txt_expiry1" id="txt_expiry1" value="" class="txtboxavrg" readonly="readonly"></td>
      <td><input type="text" name="txt_rate1" id="txt_rate1" value="" class="txtboxavrg" readonly="readonly"></td>
      <td><input type="text" name="txt_intend_qty1" id="txt_intend_qty1" value="" class="txtboxavrg" onKeyPress="return numeric(event);" onChange="return stringchknum(this);"  readonly="true" >
    </tr>
    <?php
for($im=2;$im<=50;$im++)
{
?>
    <tr id="<?php echo 'added'.$im;?>" style="display:none ">
      <td><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly">
          <input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge12" readonly="readonly">
           </td>
      <td><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="txtboxavrg"  style=" width:50px;" readonly="readonly"></td>
      <td><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
      <td><input type="text" name="txt_expiry<?php echo $im ?>" id="txt_expiry<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
      <td><input type="text" name="txt_rate<?php echo $im ?>" id="txt_rate<?php echo $im ?>" value="" class="txtboxavrg"  readonly="readonly"></td>
      <td><input type="text" name="txt_intend_qty<?php echo $im ?>" id="txt_intend_qty<?php echo $im ?>" value="" class="txtboxavrg" onKeyPress="return numeric(event);"  readonly="true"onChange="return stringchknum(this);" ></td>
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
<td width="49%" align="right"><input type="submit" name="butn_save" id="butn_save" value="Save"  onClick="return fullvalid(this.value);" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>
<input type="Button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style=" display : none "></td>
<td width="49%" align="left"><input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
<td width="1%">&nbsp;</td>
</tr>
</table>
</form>
		<table width="90%" align="center">
		<tr><td>
		<table id="refund_indent_grid" class="display compact"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th >Receipt No </th>
		<th >Receipt Date</th>
		<th >Indent No </th>
		<th>Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >Receipt No </th>
		<th >Receipt Date</th>
		<th >Indent No </th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table>
	</td></tr>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#refund_indent_grid').DataTable({
					 "order": [ 1, 'desc' ],
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 3 }],
					"sAjaxSource": "refund_indent_grid.php"
				});
				
		  		$('#refund_indent_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#refund_indent_grid tbody,tfoot').css(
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
function getNextReceipt($conn)
{
		if($conn)
		{
				$rslt=pg_query($conn,"select receipt_id from 
				godown.godown_receipt_m order by to_number(receipt_id,'999999999999999999999999999999') desc limit 1 ");
				$myRow=pg_fetch_object($rslt);
				$receipt_id=$myRow->receipt_id;
				$id=substr($receipt_id,3);
				$nxtid=$id+1;
				$nxt_isu_id='GDN'.$nxtid;
				return($nxt_isu_id);
		}
}
?>