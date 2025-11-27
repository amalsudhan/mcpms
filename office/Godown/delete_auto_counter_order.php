<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	//echo $CurUsId;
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

	 $intend_code=getnextdeleteACO($conn);

	/*$flagfunc=1;
	$savefunc=1;
	$updatefunc=1;*/

	$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];

	}
	else
	{
		$counter_indx='8';
	}


	if($counter_indx)
	$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");




	$search_value=isset($_POST['txt_value']) && trim($_POST['txt_value'] )? $_POST['txt_value'] :'';
	$counter_sel=isset($_POST['cmb_counter']) && trim($_POST['cmb_counter'] )? $_POST['cmb_counter'] :'';
	$cmb_ord=isset($_POST['cmb_ord']) && trim($_POST['cmb_ord'] )? $_POST['cmb_ord'] :'';

	$title="Delete Counter Order";
	if($counter_sel)
	{
		$cuntr_id=getAfield($conn,"counter_index","parameter.counter_m","where counter_id='$counter_sel' ");
	}


	//echo $title_cnd_d;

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

		$( ".txtboxlarge1" ).autocomplete({
		source: 'searchmeterial.php',
		minLength: 1
		});

		$( ".txtboxavrg12" ).autocomplete({
		source: 'searchmunit.php',
		minLength: 1
		});

	});
	</script>
	<script>
		function fullvalid()
		{
			if(!document.getElementById('intend_num').value)
			{
				alert("Enter Deletion Number");
				document.getElementById('intend_num').focus();
				return false;
			}
			if(!document.getElementById('dated').value)
			{
				alert("Enter Deletion Date");
				document.getElementById('dated').focus();
				return false;
			}
			if(document.getElementById('cmb_counter').value==0)
			{
				alert("Select Counter");
				document.getElementById('cmb_counter').focus();
				return false;
			}

			if(!document.getElementById('txt_value').value.trim())
			{
				alert("Enter order number");
				document.getElementById('txt_value').focus();
				return false;
			}
		}

		function fullvalid1()
		{
		 	if(!document.getElementById('intend_num').value)
			{
				alert("Enter Deletion Number");
				document.getElementById('intend_num').focus();
				return false;
			}
			if(!document.getElementById('dated').value)
			{
				alert("Enter Deletion Date");
				document.getElementById('dated').focus();
				return false;
			}
			if(document.getElementById('cmb_counter').value==0)
			{
				alert("Select Counter");
				document.getElementById('cmb_counter').focus();
				return false;
			}

			if(!document.getElementById('txt_value').value.trim())
			{
				alert("Enter order number");
				document.getElementById('txt_value').focus();
				return false;
			}
			if(!document.getElementById('remarks').value.trim())
			{
				alert("Enter Remarks");
				document.getElementById('remarks').focus();
				return false;
			}
		}

		function resetall()
		{
			window.parent.location.href='delete_auto_counter_order.php';

		}



		 function type_autocomplete()
	     {

				  $(function()
				   {
					 $( "#txt_value" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (
						"Select_type_current_exp.php",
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
		}
		function go_pdf()
		{


		var search_value= document.getElementById("txt_value").value;
		//alert("haiiiiiii"+search_value);
			window.open ('reorder_set_all_counter_pdf.php?search_value='+search_value);
		}
		function go_excel(search_value)
		{

			window.open ('reorder_set_all_counter_excel.php?search_value='+search_value);
		}
	</script>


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
	?>
	<br><br><br><br>

	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>DELETE COUNTER ORDER</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>

		  		<td colspan="6" ><legend>Delete Counter Order </legend></td>
		 		 <td></td>
		  	</tr>

		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td width="19%" align="left">&nbsp;</td>
			<td width="1%">&nbsp;</td>
			<td width="12%">&nbsp;</td>
			<td width="11%"></td>
			<td width="11%"></td>
			<td width="28%"></td>
		</tr>

		<tr>
		    <td width="18%" align="left">&nbsp;</td>
			<td align="left">Deletion  Number </td>
			<td>:</td>
			<td><input type="text" name="intend_num" id="intend_num" value="<?php echo $intend_code ?>" class="txtboxreadonly" maxlength="20" readonly="readonly"></td>
			<td width="11%" align="left"><label class="fontlabel">Deletion Date<span class="mandatory">*</span></label></td>
			<td width="28%">
              <input type="text" name="dated" id="dated" value="<?php echo $curnt_date; ?>" class="textboxsmall1" onBlur="checkDate(this);"  maxlength="10" readonly="true">
		    </td>
		</tr>


		<tr>
			<td width="18%" align="left">&nbsp;</td>
			<td align="left">Counter Order Number </td>
			<td>:</td>
			<td><select name="cmb_counter" id="cmb_counter" class="combo_small" style="width:150px " >
              <option value="0">--Select Counter--</option>
              <?php  LoadCombo($conn,"parameter.counter_m","counter_id","counter_id",$counter_sel,"where status='C' order by counter_name asc"); ?>
            </select></td>
			<td width="11%"><select name="cmb_ord" id="cmb_ord" class="combo_small"><option value="ORD">ORD</option></select></td>
			<td width="11%"><input type="text" name="txt_value" id="txt_value" value="<?php if($search_value) echo $search_value; ?>" class="txtboxlarge1"></td>
			<td width="28%"></td>

		</tr>
	    </table>
    </fieldset></td>
   </tr>
	<tr>
	<td align="center">
	<input type="submit" name="butn_show" id="butn_show" <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> value="Show" onClick="return fullvalid();">
	<input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
	<td width="1%">&nbsp;</td>
	<td width="1%"></td>

	</tr>
	 <td class="labels"><fieldset class="fieldsetnew">
	<table width="100%" border="0">
		<tr>
		 <td width="10%" colspan="11"></td>
		</tr>

		<?php


		if(isset($_POST['butn_show']))
		{
		  $corder_id=$counter_sel."/".$cmb_ord."/".$search_value;

			$chkordid="select corder_index from counter.counter_order_m where corder_id='$corder_id' ";
			$res=pg_query($conn,$chkordid);
			$numrows=pg_num_rows($res);
			if($numrows>0)
			{
			   /* $chkQRY=pg_query($conn,"select * from counter.counter_order_m where autopostatus=1 and app_status='3' and counter_index='$cuntr_id'
				and delete_flag is null and corder_id='$corder_id' order by corder_id desc");*/
				$chkQRY=pg_query($conn,"select * from counter.counter_order_m where autopostatus=1 and app_status='3' and counter_index='$cuntr_id'
				and  corder_id='$corder_id' and corder_index in
				(select corder_index from counter.counter_order_d where delete_flag is null) order by corder_id desc");
				
				$chkrow=pg_fetch_object($chkQRY);
				$corder_index=$chkrow->corder_index;
				if($corder_index)
				{
					$chkQRY1=pg_query($conn,"select count(product_index)  as product_count from counter.counter_order_d where corder_index='$corder_index' and delete_flag is null
					 and product_index not in (select product_index from godown.counter_issue_d where issue_index in
					(select issue_index from godown.counter_issue_m   where  corder_index='$corder_index' ))");
						while($rows=pg_fetch_object($chkQRY1))
						{
							$product_count=$rows->product_count;
							if($product_count>0)
							{
							 $im=0;
										$prd_qry=pg_query($conn,"select product_index,
										case when product_index is not null then (select description from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as product,
										case when product_index is not null then (select ptype from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as ptype,
										case when product_index is not null then (select comp_id from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as comp_id,
										qty_ordered,corder_index, batch from counter.counter_order_d where  corder_index='$corder_index' and delete_flag is null and product_index not in
										(select product_index from godown.counter_issue_d where issue_index in  (select issue_index from godown.counter_issue_m where corder_index='$corder_index' ) )order by product");

										?>

										<tr>
										<td colspan="11" align="right">
										</td>
										</tr>

										<tr bgcolor="#CC9999">
										<th width="25%" align="center" class="tdtr1s">Product Name</th>
										<th width="7%" align="center" class="tdtr1s">Type</th>
										<th width="11%" align="center" class="tdtr1s">Mfgr</th>
										<th width="11%" align="center" class="tdtr1s">Ord. Qty</th>
										<th width="13%" align="center" class="tdtr1s">Batch No</th>
										</tr>

										<?php
										while($prd_row=pg_fetch_object($prd_qry))
										{
										    $im++;

											$product_index=$prd_row->product_index;
											$product_desc=$prd_row->product;
											$product_type=$prd_row->ptype;
											$product_mfg=$prd_row->comp_id;
											$qty_ordered=$prd_row->qty_ordered;
											$batch=$prd_row->batch;
											$corder_index=$prd_row->corder_index;
											$product_rack='';
											$IsueIndex='';
											?>
											<tr id="" style="">
												<td nowrap="nowrap"><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="<?php echo $product_desc ?>" class="txtboxlarge12" readonly="readonly">
												<input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="<?php echo $product_index ?>" class="txtboxlarge12" readonly="readonly">
												</td>
												<td><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="<?php echo $product_type ?>" class="txtboxavrg"  style=" width:50px;" readonly="readonly"></td>
												<td><input type="text" name="txt_mfg<?php echo $im ?>" id="txt_mfg<?php echo $im ?>" value="<?php echo $product_mfg ?>" class="txtboxavrg" readonly="readonly"></td>
												<td><input type="text" name="txt_ord_qty<?php echo $im ?>" id="txt_ord_qty<?php echo $im ?>" value="<?php echo $qty_ordered ?>" class="txtboxavrg"  readonly></td>
												<td><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="<?php echo $batch ?>" class="txtboxavrg" readonly="readonly"></td>
											</tr>

										<?php

										}
										?>
										<tr>
										<td colspan="11" align="right">
										<input type="hidden" name="txt_corder_index" id="txt_corder_index" value="<?php echo $corder_index ?>" class="txtboxlarge12" readonly="readonly">
										<input type="hidden" name="txt_count" id="txt_count" value="<?php echo $im ?>" class="txtboxlarge12" readonly="readonly">
										</td>
										</tr>

										<tr>
										<th>Remarks</th>
										<td><textarea name="remarks" id="remarks" class="txtboxlarge1"></textarea></td>
										</tr>

										<tr>
											<td width="10%" colspan="11" align="center"><input type="submit" name="butnupdate" id="butnupdate"  <?php if($updatefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?> value="Delete" onClick="return fullvalid1();"/>
											</td>
										</tr>

										<?php
							}
							else
							{
								echo "<script> alert('This Is Not A Valid Order Number For Deletion');</script>";
								print("<script> window.parent.location.href='delete_auto_counter_order.php';</script>");
							}
						}

				}
				else
				{
				  echo "<script> alert('You Can not Delete This Order Number');</script>";
				  print("<script> window.parent.location.href='delete_auto_counter_order.php';</script>");
				}
			}
			else
			{
				echo "<script> alert('Enter A Valid Counter Order Number');</script>";
				print("<script> window.parent.location.href='delete_auto_counter_order.php';</script>");
			}
		}


		if(isset($_POST['butnupdate']))
				{
					$beg_wrk="BEGIN WORK";
					$ret_wrk="ROLLBACK WORK";
					$com_wrk="COMMIT WORK";
					pg_query($conn,$beg_wrk);

					$delete_time=date("Y-m-d H:i:s");
					$delete_id=isset($_POST['intend_num']) && trim($_POST['intend_num'] )? $_POST['intend_num'] :'';
					$date=isset($_POST['dated']) && trim($_POST['dated'] )? $_POST['dated'] :'';
					$delete_date=getdbdate($date);
					$remarks=isset($_POST['remarks']) && trim($_POST['remarks'] )? $_POST['remarks'] :'';
					$corder_index=isset($_POST['txt_corder_index']) && trim($_POST['txt_corder_index'] )? $_POST['txt_corder_index'] :'';
					if($corder_index)
					{
					$corder_id=getAfield($conn,"corder_id","counter.counter_order_m","where corder_index=$corder_index " );
					}
					$txt_count=isset($_POST['txt_count']) && trim($_POST['txt_count'] )? $_POST['txt_count'] :'';

					if($corder_index && $corder_id && $delete_id && $delete_date)
					{
						// echo "working";
						 $fields="delete_id,delete_date,corder_index,corder_id,userid,remarks";
						 $values="'$delete_id','$delete_date','$corder_index','$corder_id','$CurUsId','$remarks'";
						 $main_insr= InsertQry($conn,"godown.delete_aco",$fields,$values);
						 if($main_insr)
						 {
						 	 $delete_index=getAfield($conn,"delete_index","godown.delete_aco","where delete_id='$delete_id'" );
							 if($delete_index)
							 {
								 for($i=1;$i<=$txt_count;$i++)
								 {
								    $product_index=isset($_POST['txt_product_code'.$i]) && trim($_POST['txt_product_code'.$i] )? $_POST['txt_product_code'.$i] :'';
									$update1=UpdateQry($conn,"counter.counter_order_d","autopostatus=0,delete_flag=1, delete_date='$delete_time',
									delete_userid=$CurUsId, delete_remarks='$remarks',delete_index='$delete_index' ","where product_index=$product_index and corder_index=$corder_index");
										if($update1)
										{
										  $update2=UpdateQry($conn,"counter.counter_order_m","delete_flag=1","where corder_index=$corder_index");
										  if($update2)
										  {
										 	 $error = 0;
										  }
										  else
										  {
										  	$error = 1;
										  	break;
										  }
										}
										else
										{
										$error = 1;
										break;
										}
								 }
							 }
							 else
							 {
							  pg_query($conn,$ret_wrk);
							  $error = 1;
							 }
						 }

						 else
						 {
							pg_query($conn,$ret_wrk);
							$error = 1;
						 }

					}

					else
					{
						pg_query($conn,$ret_wrk);
						$dis_msg = "Please correctly input all mandaratory fields";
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
					print("<script> window.parent.location.href='delete_auto_counter_order.php';</script>");
					}


				}
		?>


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
	///////////////Get Next Intend Number/////////////////////////////////////////////////////////////////////////////////////////
	function getnextdeleteACO($conn)
	{

		$delete_id=getAfield($conn,"delete_id","godown.delete_aco","order by to_number(delete_id,'9999999999999999999999999') desc limit 1");
		$id=explode("/", $delete_id);

		$nxtid=$id[1]+1;

		$nxt_del_id='DACO/'.$nxtid;

		return($nxt_del_id);
	}

?>
