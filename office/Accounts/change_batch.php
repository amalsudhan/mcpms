<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
    include("../System/headermaster.php");
    include("../Accounts/mcpmscheque.js");
    include("../js/snccjsfns.js");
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
	if($_REQUEST['pstr'])
	{
       $encripted_menuidies=$_REQUEST['pstr'];
	   $_SESSION['menuidbatch']=$encripted_menuidies;
	}
	else $encripted_menuidies=$_SESSION['menuidbatch'];
	
 	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid);
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo $CurUsId;
/*************************************************************************/
	if(isset($_POST['butn_show']))
	{
	    $companyid=isset($_POST['txt_cmpany_id']) && trim($_POST['txt_cmpany_id'] )? $_POST['txt_cmpany_id'] :'';
		$prdct_id=isset($_POST['txt_prdct']) && trim($_POST['txt_prdct'] )? $_POST['txt_prdct'] :'';
		$batchid=isset($_POST['batchid']) && trim($_POST['batchid'] )? $_POST['batchid'] :'';
		$barr=explode("~",$batchid);
		$batchid=$barr[0];
		$sellprice=isset($_POST['sellprice']) && trim($_POST['sellprice'] )? $_POST['sellprice'] :0;
		$sarr=explode("~",$sellprice);
		$sellprice=$sarr[2];
		$edate=isset($_POST['edate']) && trim($_POST['edate'] )? $_POST['edate'] :'';
	 	if($edate)$edate=getdbexpiry($edate);
		$emonth=date('m',strtotime($edate));
		$eyear=date('Y',strtotime($edate));
		$productname=isset($_POST['productname']) && trim($_POST['productname'] )? $_POST['productname'] :'';
		$mrp=isset($_POST['mrp']) && trim($_POST['mrp'] )? $_POST['mrp'] :'';
		$radselect=isset($_POST['rad1']) && trim($_POST['rad1'] )? $_POST['rad1'] :0; 
		
		$new_batchid=isset($_POST['change_batchnew']) && trim($_POST['change_batchnew'] )? $_POST['change_batchnew'] :'';
		$new_expdate=isset($_POST['change_expirynew']) && trim($_POST['change_expirynew'] )? $_POST['change_expirynew'] :'';
		$new_sr=isset($_POST['change_srnew']) && trim($_POST['change_srnew'] )? $_POST['change_srnew'] :0;
		$new_mrp=isset($_POST['change_mrpnew']) && trim($_POST['change_mrpnew'] )? $_POST['change_mrpnew'] :0;
		$pack=getafield($conn,"pack","godown.purchase_invoice_d","where product_id='$prdct_id' and batch_id='$batchid' and sr='$sellprice'");
		
    //   $batchtable=array("godown.counter_issue_d","godown.despatch_d","godown.exgodown_receipt_d","godown.godown_receipt_d","godown.purchase_invoice_d","godown.rm_issue_d","godown.san_d","godown.solution_receipt_d","godown.stock_godown_m","counter.counter_damaged_stock_d","counter.counter_order_d","counter.counter_receipt_d","counter.counter_transfer_d","counter.refund_d","counter.refund_stock","counter.sales_d");
	   
	//   $expirytable=array("godown.counter_issue_d","godown.exgodown_receipt_d","godown.godown_receipt_d","godown.purchase_invoice_d","godown.rm_issue_d","godown.san_d","godown.solution_receipt_d","godown.stock_godown_m","counter.counter_damaged_stock_d","counter.counter_receipt_d","counter.counter_transfer_d","counter.refund_d","counter.refund_stock");
	   
	//   $mrptable=array("godown.purchase_invoice_d","godown.stock_godown_m","counter.sales_d");
	   
	//   $srtable=array("godown.counter_issue_d","godown.despatch_d","godown.godown_receipt_d","godown.purchase_invoice_d","godown.rm_issue_d","godown.san_d","godown.solution_receipt_d","godown.stock_godown_m","counter.counter_receipt_d","counter.counter_transfer_d","counter.refund_d","counter.refund_stock");
	  
	   $batchtable=array("godown.purchase_invoice_d","godown.stock_godown_m");
	   
	  $expirytable=array("godown.purchase_invoice_d","godown.stock_godown_m");
	   
	   $mrptable=array("godown.purchase_invoice_d","godown.stock_godown_m");
	   
	   $srtable=array("godown.purchase_invoice_d","godown.stock_godown_m");
	   
	   
    $beg_wrk="BEGIN WORK";
	$ret_wrk="ROLLBACK WORK";
	$com_wrk="COMMIT WORK";
	   
	   if($radselect==1)
	   {
	   		$count=count($batchtable);
			pg_query($conn,$beg_wrk);
			for($i=0;$i<=$count-1;$i++)
			{
				$tablename=$batchtable[$i];
				$tb.=$tablename.",";
				if($tablename=="godown.stock_godown_m")
				{
				   $field="batch_id='$new_batchid'";
				   $cond=" where  batch_id='$batchid' and product_id='$prdct_id' and sr_temp='$sellprice'";
				}
				else
				{
					 $field="batch_id='$new_batchid'";
					 $cond="  where  batch_id='$batchid' and  product_id='$prdct_id' and sr='$sellprice'";
				}
				$msg=UpdateQry($conn,$tablename,$field,$cond);
				if(!$msg)
				{
				   $error=1;
				   pg_query($conn,$ret_wrk);
				}
				else
				{
				    $error=0;
				}
			}//for
			//$remarks=" Change  old Batch Id : $batchid  To New Batch Id:$new_batchid";
			$remarks=" The Batch No of  $productname with Batch No: $batchid  and Selling Price:$sellprice  is changed.The new Batch No is  $new_batchid ";
			if( $error==0)
			{
			        $activityflag=3;
	                $activity_table_name=$tb;
	                //$activity_table_index1=getmaximumvalue('emp_index',$activity_table_name,'');
	                $activity_table_index=0;
	                $activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,
					$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			
				    pg_query($conn,$com_wrk);
				 print("<script>alert('Batch id changed successfully');
				    window.parent.location.href='change_batch.php'</script>");
			}
			else
			{
			     print("<script>alert('Batch id change fail');
				   window.parent.location.href='change_batch.php'</script>");
			}
			
	   }//if($radselect==1)
	   else if($radselect==2)
	   {
	        $count=count($expirytable);
			$new_expdate=getdbexpiry($new_expdate);
			
			pg_query($conn,$beg_wrk);
			for($i=0;$i<=$count-1;$i++)
			{
				$tablename=$expirytable[$i];
				$te.=$tablename.",";
				if($tablename=="godown.stock_godown_m")
				{
    			$field="expiry_date='$new_expdate'";
			    $cond="  where  date_part('month',expiry_date)='$emonth' and  date_part('year',expiry_date)='$eyear' and  batch_id='$batchid' and  product_id='$prdct_id'  and sr_temp='$sellprice'";
				}
				else
				{
				$field="expiry_date='$new_expdate'";
			    $cond="  where  date_part('month',expiry_date)='$emonth' and  date_part('year',expiry_date)='$eyear' and  batch_id='$batchid' and  product_id='$prdct_id'  and sr='$sellprice'";
				}
				$msg=UpdateQry($conn,$tablename,$field,$cond);
				if(!$msg)
				{
				   $error=1;
				   pg_query($conn,$ret_wrk);
				}
				else
				{
				    $error=0;
				}
			}//for
			//$remarks=" Change  old expiry_date : $edate  To New expiry_date : $new_expdate";
			$edate=getdisplaydate($edate);
			$remarks=" The expiry Date of  $productname with expiry Date: $edate and Selling Price:$sellprice  is changed.The new expiry Date is  $new_expdate ";
			if( $error==0)
			{
				    pg_query($conn,$com_wrk);
				    print("<script>alert('Expiry Date changed successfully');
				    window.parent.location.href='change_batch.php'</script>");
			}
			else
			{
			     print("<script>alert('Expiry Date change fail');
				 window.parent.location.href='change_batch.php'</script>");
			}
			$activityflag=3;
	        $activity_table_name=$te;
	        //$activity_table_index1=getmaximumvalue('emp_index',$activity_table_name,'');
	        $activity_table_index=0;
	        $activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,
			$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	   
	   }
	   else if($radselect==3)
	   {
	   		
	        $count=count($srtable);
			pg_query($conn,$beg_wrk);
			for($i=0;$i<=$count-1;$i++)
			{
				$new_sr1=$new_sr/$pack;
				$tablename=$srtable[$i];
				$ts.=$tablename.",";
				if($tablename=="godown.stock_godown_m")
				{
				//  $field="sel_price='$new_sr'";
			  //    $cond="  where  sel_price='$sellprice'  and  product_id='$prdct_id' and batch_id='$batchid' ";
			  $field="sel_price='$new_sr1',sr_temp='$new_sr'";
			   $cond="  where product_id='$prdct_id' and batch_id='$batchid' and sr_temp='$sellprice'";
				}
				else
				{
				$field="sr='$new_sr'";
			    $cond="  where product_id='$prdct_id' and batch_id='$batchid' and sr='$sellprice'";
				}
				$msg=UpdateQry($conn,$tablename,$field,$cond);
				if(!$msg)
				{
				   $error=1;
				   pg_query($conn,$ret_wrk);
				}
				else
				{
				    $error=0;
				}
			}//for
			//$remarks=" Change  old selling price : $sellprice  To New selling price  : $new_sr";
			$remarks=" The selling price of  $productname with selling price: $sellprice and Batch No:$batchid  is changed.The new selling price is  $new_sr ";
			if( $error==0)
			{
				    pg_query($conn,$com_wrk);
				    print("<script>alert('Selling Price changed successfully');
				    window.parent.location.href='change_batch.php'</script>");
			}
			else
			{
			     print("<script>alert('Selling Price change fail');
				 window.parent.location.href='change_batch.php'</script>");
			}
	        $activityflag=3;
	        $activity_table_name=$ts;
	        //$activity_table_index1=getmaximumvalue('emp_index',$activity_table_name,'');
	        $activity_table_index=0;
	        $activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,
			$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	   
	   }
	   else if($radselect==4)
	   {
	   		$count=count($mrptable);
			pg_query($conn,$beg_wrk);
			for($i=0;$i<=$count-1;$i++)
			{
				$tablename=$mrptable[$i];
				$tm.=$tablename.",";
				if($tablename=="godown.stock_godown_m")
				{
				  $field=" mrp='$new_mrp'";
			      $cond="  where  batch_id='$batchid' and  product_id='$prdct_id' and mrp='$mrp' and sr_temp='$sellprice'";
				}
				else
				{
				 $field=" mrp='$new_mrp'";
			      $cond="  where  batch_id='$batchid' and  product_id='$prdct_id' and mrp='$mrp' and sr='$sellprice'";
				}
				$msg=UpdateQry($conn,$tablename,$field,$cond);
				if(!$msg)
				{
				   $error=1;
				   pg_query($conn,$ret_wrk);
				}
				else
				{
				    $error=0;
				}
			}//for
			//$remarks=" Change  MRP  To New MRP  : $new_mrp";
			$remarks=" The MRP of  $productname with MRP: $mrp and Batch No:$batchid  selling price: $sellprice is changed.The new MRP is $new_mrp ";
			if( $error==0)
			{
				    pg_query($conn,$com_wrk);
				    print("<script>alert('MRP changed successfully');
				    window.parent.location.href='change_batch.php'</script>");
			}
			else
			{
			     print("<script>alert('MRP change fail');
				 window.parent.location.href='change_batch.php'</script>");
			}
			$activityflag=3;
	        $activity_table_name=$tm;
	        //$activity_table_index1=getmaximumvalue('emp_index',$activity_table_name,'');
	        $activity_table_index=0;
	        $activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,
			$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
	   }
	   
	}

/*******************************************************************************************/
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
    <script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script>
	
	   $(function(){
	   
		$( "#txt_cmpany_id" ).autocomplete({
		source: 'Search_companyid.php',
		minLength: 1
		});
	    $( "#txt_prdct" ).autocomplete({
		
		 source: function(request, response)
		 {
		    $.getJSON
			( "Select_product_batch.php",{ term:request.term, company:$('#txt_cmpany_id').val() },response);
		 },
		 minLength: 0
		});
		$( "#productname" ).autocomplete({
		
		 source: function(request, response)
		 {
		    $.getJSON
			( "select_product_batch_name.php",{ term:request.term, company:$('#txt_cmpany_id').val() },response);
		 },
		 minLength: 0
		});
	});
/********************************************************************************************************************/	
		function fullvalid()
		{
		   //alert('haiii');
			 
			var batch=document.getElementById("batchid").value;
			var sellprice=document.getElementById("sellprice").value;
			var edate=document.getElementById("edate").value;
			if(!document.getElementById("txt_cmpany_id").value)
			{
				alert('please select a company Id');
				document.getElementById("txt_cmpany_id").focus();
				return false;
			}
			else if(!document.getElementById("txt_prdct").value )
			{
			  alert('please select a Product Id');
			  document.getElementById("txt_prdct").focus();
				return false;
			}
			else if( batch=="")
			{
				alert('please select a Batch Id');
				document.getElementById("batchid").focus();
				return false;
			}
			else if(sellprice=="")
			{
				alert('please select a Selling Price');
				document.getElementById("sellprice").focus();
				return false;
			}
			else if(!edate)
			{
			  alert('please Enter Expiry Date');
				return false;
			}
			else if (document.getElementById("changebatch").checked== true)  
			{
			  //alert('haiii');
               if(!document.getElementById("change_batchnew").value)
			   {
			   		alert('please enter A new Batch Id to change');
					document.getElementById("change_batchnew").focus();
					return false;
			   }
             }
			else if (document.getElementById("changeexpiry").checked== true) 
			{
               if(!document.getElementById("change_expirynew").value)
			   {
			   		alert('please enter A new Expiry Date to change');
					document.getElementById("change_expirynew").focus();
					return false;
			   }
             }
			else if (document.getElementById("changesr").checked== true) 
			{
               if(!document.getElementById("change_srnew").value)
			   {
			   		alert('please enter A new Expiry Date to change');
					document.getElementById("change_srnew").focus();
					return false;
			   }
             }
			 else if (document.getElementById("changemrp").checked== true) 
			 {
               if(!document.getElementById("change_mrpnew").value)
			   {
			   		alert('please enter A new MRP Date to change');
					document.getElementById("change_mrpnew").focus();
					return false;
			   }
             }
			
		}
/********************************************************************************************************************/	
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='change_batch.php';
		}
/************************************************************************/
		function split_company(value)
	   {
		var split_value=value.split('***');
		document.getElementById("txt_cmpany_id").value=split_value[0];
	}

	</script>
<!------------------------------------------------------------------------>	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
<!------------------------------------------------------------------------>	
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
<!------------------------------------------------------------------------>	
	<?php
	MasterPageHeader("../");
	if($flagfunc)
	{
	?>
	<br><br><br><br>
    <input type="hidden" name="txtcurdate" id="txtcurdate" value="<?php  print($curnt_date);?>">
	<input type="hidden" name="exp_trans_index" id="exp_trans_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
   <!------------------------------------------------------------------------>	
	<table width="100%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><strong>CHANGE BATCH/EXPIRY DATE/SELLING PRICE</strong></td>
		</tr>
        <!------------------------------------------------------------------------>	
		<tr>
        <td class="labels"><fieldset class="fieldsetnew">
		<table width="104%">
        <tr>
	       <td colspan="5"><legend><strong>CHANGE BATCH/EXPIRY DATE/SELLING PRICE</strong></legend></td>
		 		 <td></td>
		 		 <td></td>
		 		 <td></td>
		 		 <td></td>
		 		 <td></td>
		  </tr>
		    <tr>
              <td width="6%" height="18" align="left">&nbsp;</td>
              <td colspan="3">&nbsp;</td>
            <td></td>
			<td width="2%"></td>
			<td width="17%"></td>
			<td width="7%"></td>
			<td width="1%"></td>
			<td width="28%"></td>
		  </tr>
       <!------------------------------------------------------------------------>	
       <tr>
			 <td width="6%" align="left">&nbsp;</td>
		    <td align="left">Company  Id</td>
			 <td>:</td>
			 <td><input type="text" name="txt_cmpany_id" id="txt_cmpany_id" value="<?php  ?>" class="txtboxsmall"
             onChange="loadcompanyname(this.value);"></td>
			  <td width="11%">Company Name</td>
	        <td width="2%">:</td>
            <td width="17%"><input type="text" name="cmpname" id="cmpname" class="txtboxlarge1" readonly="true" onClick="if(!document.getElementById('txt_cmpany_id').value){ alert('Please  Select a company Id');return false;}"></td>
            <td width="7%">&nbsp;</td>
            <td width="1%">&nbsp;</td>
            <td width="28%">&nbsp;</td>
		</tr>
   <!------------------------------------------------------------------------------------------------->
	    <tr>
			<td width="6%" align="left">&nbsp;</td>
			<td align="left">Product Id</td>
			<td>:</td>
			<td><input type="text" name="txt_prdct" id="txt_prdct" value="<?php  ?>" class="txtboxsmall" 
                 onChange="loadproduct_details(this.value); " onClick="if(!document.getElementById('txt_cmpany_id').value){ alert('Please  Select a company Id');return false;}"></td>
			<td width="11%">Product Name</td>
			<td width="2%">:</td>
			<td width="17%"><input type="text" name="productname" id="productname" class="txtboxsmall"    onChange="loadproduct_details_name(this.value)"  onClick="if(!document.getElementById('txt_cmpany_id').value){ alert('Please  Select a company Id');return false;}" ></td>
			<td width="7%">Type</td>
			<td width="1%">:</td>
			<td width="28%"><input type="text" name="ptype" id="ptype" class="txtboxsmall" readonly="true"  onclick="var value  =document.getElementById('txt_prdct').value;if(value==''){ alert('Please  Select a Product Id');return false;}"></td>
		</tr>
   <!------------------------------------------------------------------------------------------------->
		<tr>
			<td width="6%" align="left">&nbsp;</td>
			<td width="9%" align="left">Batch No</td>
			<td width="2%">:</td>
			<td width="17%">
			<select name="batchid" id="batchid" class="txtboxmedium"  onChange="loadsellprice_exdate(this.value);" 
            onFocus=" var value =document.getElementById('txt_prdct').value;if(value==''){ alert('Please  Select a Product Id');return false;}">
		     </select>			</td>
			<td width="11%">Selling Price</td>
			<td width="2%">:</td>

            <td width="17%">
    <select name="sellprice" id="sellprice" class="txtboxmedium" onChange="loadexdate(this.value);" 
            onFocus=" var value =document.getElementById('batchid').value;if(value==''){ alert('Please  Select a Batch Id');return false;}">
                        </select>            </td>
			<td width="7%">Exp. Date</td>
			<td width="1%">:</td>
			<td width="28%"><input type="text" name="edate" id="edate" class="txtboxsmall" readonly="true" onClick="var value =document.getElementById('sellprice').value;if(value==''){ alert('Please  Select a Selling Price');return false;}"></td>
		</tr>
       <!------------------------------------------------------------------------>	
       <tr>
       <td width="6%">&nbsp;</td>
       <td width="9%">MRP</td>
       <td>:</td>
       <td><input type="text" name="mrp" id="mrp" class="txtboxsmall" readonly="true" onClick="var value =document.getElementById('batchid').value;if(value==''){ alert('Please  Select a Batch Id');return false;}"></td> <td></td> <td></td> <td></td> <td></td> <td></td>
       </tr>
      <!------------------------------------------------------------------------>	
		</table>
		</br></br>
        <table width="1052">
       
		<tr>
			<td width="22%" align="left">&nbsp;</td>
            
			<td width="22%" align="left"><input name="rad1" type="radio"  id="changebatch" value="1" checked>Change Batch No To			 </td>
			<td width="1%">:</td>
			<td width="31%"><input type="text" name="change_batchnew" id="change_batchnew" class="txtboxsmall"></td>
			<td width="7%"></td>
			<td width="1%"></td>
			<td width="10%"></td>
			<td width="2%"></td>
			<td width="1%"></td>
			<td width="3%"></td>
		</tr>
       <!------------------------------------------------------------------------>	
		<tr>
			<td width="22%" align="left">&nbsp;</td>
			<td align="left"><input name="rad1" id="changeexpiry" type="radio" value="2">
			Change Exp.Date To</td>
			<td>:</td>
			<td><input type="text" name="change_expirynew" id="change_expirynew" class="txtboxsmall" placeholder="mm/yyyy"></td><!--onBlur="cmpdates(this, document.frm.txtcurdate.value);" -->
			<td width="7%"></td>
			<td width="1%"></td>
			<td width="10%"></td>
			<td width="2%"></td>
			<td width="1%"></td>
			<td width="3%"></td>
		</tr>
		
      <!------------------------------------------------------------------------>	
		<tr>
			<td width="22%" align="left">&nbsp;</td>
			<td align="left"><input name="rad1" id="changesr" type="radio" value="3">
			Change Selling Price To</td>
			<td>:</td>
			<td><input type="text" name="change_srnew" id="change_srnew" value="" class="txtboxsmall"></td>
			<td width="7%"></td>
			<td width="1%"></td>
			<td width="10%"></td>
			<td width="2%"></td>
			<td width="1%"></td>
			<td width="3%"></td>
		</tr>
<!------------------------------------------------------------------------>	

		<tr>
			<td width="22%" align="left">&nbsp;</td>
			<td align="left"><input name="rad1" id="changemrp" type="radio" value="4">Change MRP To</td>
			<td>:</td>
			<td>
            <input type="text" name="change_mrpnew" id="change_mrpnew" value="" class="txtboxsmall"></td>
			<td width="7%"></td>
			<td width="1%"></td>
			<td width="10%"></td>
			<td width="2%"></td>
			<td width="1%"></td>
			<td width="3%"></td>
		</tr>
     <!------------------------------------------------------------------------>	
	    </table>
       </fieldset></td>
      <td colspan="2"></td>
      </tr>
 <!------------------------------------------------------------------------>	
  <tr>
		<td align="center">
		  <input type="submit" name="butn_show" id="butn_show" class="button1m" value="Change"  <?php if($savefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onClick="return fullvalid();"> 
		   <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
		<td width="1%">&nbsp;</td>
		<td width="1%"></td>
	</tr>
<!------------------------------------------------------------------------>	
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