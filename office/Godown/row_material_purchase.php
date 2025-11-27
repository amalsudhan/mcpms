<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpmsajaxforval.js");
	include("../Godown/mcpmscost.js");
	include("../Counter/edit_color_change.js");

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
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_purchas'];
	$_SESSION['pster_purchas']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	$purchase_num=getnextpurchase($conn);
	///////////////Get Next Purchase Number/////////////////////////////////////////////////////////////////////////////////////////
	function getnextpurchase($conn)
	{
		$cryr=date('y');
		$rslt=pg_query($conn,"select max(purchase_id) as purchase from godown.rm_purchase_m");
		$myRow=pg_fetch_object($rslt);
		$purchase=$myRow->purchase;
		
		if($purchase)
		{
			$purchase_no=getAfield($conn,"purchase_no","godown.rm_purchase_m","where purchase_id=$purchase");
		
			$id=explode("/", $purchase_no);
			$nxtid=$id[1]+1;
			$nxt_pur_id='RMP/'.$nxtid;
		}
		else
		{
			$nxtid=1;
			$nxt_pur_id='RMP/'.$nxtid;
		}
		return($nxt_pur_id);
	}
	
	
	if(isset($_POST['butn_save']))
	{
		$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
		$purchase_no=isset($_POST['purch_num']) && trim($_POST['purch_num'] )? $_POST['purch_num'] :'';
		$date=isset($_POST['dated']) && trim($_POST['dated'] )? $_POST['dated'] :'';
		$db_date=getdbdate($date);
		$purchase_details=isset($_POST['purchase_detail']) && trim($_POST['purchase_detail'] )? $_POST['purchase_detail'] :'';
		$remark=isset($_POST['remark']) && trim($_POST['remark'] )? $_POST['remark'] :'';
		$val=1;
		
		if($_POST['butn_save']=="Save")
		{
			$begtrans="BEGIN ";
			$error=0;
			$exctrans=pg_query($conn,$begtrans);
			$purchase_no=getnextpurchase($conn);
			if(!$num_product)
			{
				
				$material=isset($_POST['txt_material'.$val]) && trim($_POST['txt_material'.$val] )? $_POST['txt_material'.$val] :'';
				$quantity=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
				$unit=isset($_POST['txt_unit'.$val]) && trim($_POST['txt_unit'.$val] )? $_POST['txt_unit'.$val] :'';
				$m_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :'';
				if($material && $quantity && $purchase_no && $date)
				{
					$mesgmain=InsertQry($conn,"godown.rm_purchase_m","purchase_no,puchase_date,purchase_details,remarks,userid","'$purchase_no','$db_date','$purchase_details','$remark',$CurUsId");
					if($mesgmain==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					$purchase_id=getAfield($conn,"purchase_id","godown.rm_purchase_m","where purchase_no='$purchase_no'");
					$mesgsub=InsertQry($conn,"godown.rm_purchase_d","purchase_id,material,quantity,unit,material_cost","'$purchase_id','$material','$quantity','$unit','$m_cost'");
					if($mesgsub==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				
			}
			else
			{
				$material=isset($_POST['txt_material'.$val]) && trim($_POST['txt_material'.$val] )? $_POST['txt_material'.$val] :'';
				$quantity=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
				$unit=isset($_POST['txt_unit'.$val]) && trim($_POST['txt_unit'.$val] )? $_POST['txt_unit'.$val] :'';
				$m_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :'';
				if($material && $quantity && $purchase_no && $date)
				{
					$mesgmain=InsertQry($conn,"godown.rm_purchase_m","purchase_no,puchase_date,purchase_details,remarks,userid","'$purchase_no','$db_date','$purchase_details','$remark',$CurUsId");
					if($mesgmain==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					$purchase_id=getAfield($conn,"purchase_id","godown.rm_purchase_m","where purchase_no='$purchase_no'");
					$mesgsub=InsertQry($conn,"godown.rm_purchase_d","purchase_id,material,quantity,unit,material_cost","'$purchase_id','$material','$quantity','$unit','$m_cost'");
					if($mesgsub==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
			
			
				for($k=1;$k<$rowcnt;$k++)
				{
					$val=$numrow[$k];
					$material=isset($_POST['txt_material'.$val]) && trim($_POST['txt_material'.$val] )? $_POST['txt_material'.$val] :'';
					$quantity=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
					$unit=isset($_POST['txt_unit'.$val]) && trim($_POST['txt_unit'.$val] )? $_POST['txt_unit'.$val] :'';
					$m_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :'';
					if($material && $quantity && $purchase_no && $date)
					{
						$purchase_id=getAfield($conn,"purchase_id","godown.rm_purchase_m","where purchase_no='$purchase_no'");
						$mesgsub=InsertQry($conn,"godown.rm_purchase_d","purchase_id,material,quantity,unit,material_cost","'$purchase_id','$material','$quantity','$unit','$m_cost'");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}					
				}
		
			}
			$activityflag=2;
			$activity_table_name='godown.rm_purchase_m';
			$activity_table_index1=getmaximumvalue('purchase_id',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($error==0 && $activityqry==1)
			{
				pg_query($conn,"COMMIT");
				print("<script>alert('Raw Meterial Purchasing Success');  window.parent.location.href='row_material_purchase.php';</script>");
			}
			else
			{
				print("<script>alert('Purchasing Failed');</script>");
			}
		}
		else
		if($_POST['butn_save']=="Update")
		{
			
			
			//delete//
			$dlt_dtial=isset($_POST['delt_hid']) && trim($_POST['delt_hid'] )? $_POST['delt_hid'] :'';
			$sel_order=isset($_POST['purch_rm_index']) && trim($_POST['purch_rm_index'] )? $_POST['purch_rm_index'] :'';
			$app_status=2;
			/*$chk_apprv=getAfield($conn,"app_status","godown.godown_order_m","where order_index='$sel_order'");
			if($chk_apprv==3)
			{
				print("<script>alert('The Order Is Approved So Cannot Update');</script>");
			}
			else
			{*/
				$begtrans="BEGIN ";
				$error=0;
				$exctrans=pg_query($conn,$begtrans);
			
				if($dlt_dtial && $sel_order)
				{
					$ord_index = explode("~", $dlt_dtial);
					$n=sizeof($ord_index);
					
					for($i=1;$i<$n;$i++)
					{
						$sub_fiel=$ord_index[$i];
						$sel_order_dep=isset($_POST['txt_hid_id'.$sub_fiel]) && trim($_POST['txt_hid_id'.$sub_fiel] )? $_POST['txt_hid_id'.$sub_fiel] :'';
						//echo $sel_order_dep;
						if($sel_order_dep && $sel_order)
						$msg_dlt=pg_query($conn,"delete from godown.rm_purchase_d where purchase_id=$sel_order and purchase_dep_id=$sel_order_dep");
						if($msg_dlt==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					
				}
					
				//update and insert
				/*$updt_app_stat=UpdateQry($conn,"godown.godown_order_m","app_status='$app_status'","where order_index='$sel_order'");
				if($updt_app_stat==false)
				{
					pg_query($conn,"ROLLBACK");
					$error=1;
				}*/
				/////////////////////////////////////////////////////////////////////////////////////////
				$purchase_no=isset($_POST['purch_num']) && trim($_POST['purch_num'] )? $_POST['purch_num'] :'';
				$date=isset($_POST['dated']) && trim($_POST['dated'] )? $_POST['dated'] :'';
				$db_date=getdbdate($date);
				$purchase_details=isset($_POST['purchase_detail']) && trim($_POST['purchase_detail'] )? $_POST['purchase_detail'] :'';
				$remark=isset($_POST['remark']) && trim($_POST['remark'] )? $_POST['remark'] :'';
				if($date)
				{
					//echo $sel_order_dep;
					$mes_updat=UpdateQry($conn,"godown.rm_purchase_m","puchase_date='$db_date',purchase_details='$purchase_details',remarks='$remark'","where purchase_no='$purchase_no'");
					if($mes_updat==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}


				////////////////////////////////////////////////////////////////////////////////////////
				$sel_order_dep=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
				$material=isset($_POST['txt_material'.$val]) && trim($_POST['txt_material'.$val] )? $_POST['txt_material'.$val] :'';
				$quantity=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
				$unit=isset($_POST['txt_unit'.$val]) && trim($_POST['txt_unit'.$val] )? $_POST['txt_unit'.$val] :'';
				$m_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :'';
				if($sel_order_dep && $material && $quantity && $purchase_no && $date)
				{
					//echo $sel_order_dep;
					$mes_updat=UpdateQry($conn,"godown.rm_purchase_d","material='$material',quantity='$quantity',unit='$unit',material_cost='$m_cost'","where purchase_dep_id='$sel_order_dep'");
					if($mes_updat==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
				for($k=1;$k<$rowcnt;$k++)
				{
					$val=$numrow[$k];
					$sel_order_dep=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
					$material=isset($_POST['txt_material'.$val]) && trim($_POST['txt_material'.$val] )? $_POST['txt_material'.$val] :'';
					$quantity=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
					$unit=isset($_POST['txt_unit'.$val]) && trim($_POST['txt_unit'.$val] )? $_POST['txt_unit'.$val] :'';
					$m_cost=isset($_POST['txt_cost'.$val]) && trim($_POST['txt_cost'.$val] )? $_POST['txt_cost'.$val] :'';
				
					
					if($sel_order_dep && $material && $quantity && $purchase_no && $date)
					{
						//echo $sel_order_dep;
						$mes_updat=UpdateQry($conn,"godown.rm_purchase_d","material='$material',quantity='$quantity',unit='$unit',material_cost='$m_cost'","where purchase_dep_id='$sel_order_dep'");
						if($mes_updat==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
					else
					if($material && $quantity && $purchase_no && $date)
					{
						
						$purchase_id=getAfield($conn,"purchase_id","godown.rm_purchase_m","where purchase_no='$purchase_no'");
						$mesgsub=InsertQry($conn,"godown.rm_purchase_d","purchase_id,material,quantity,unit,material_cost","'$purchase_id','$material','$quantity','$unit','$m_cost'");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					}
				}
			$activityflag=3;
			$activity_table_name='godown.rm_purchase_m';
			$activity_table_index1=getmaximumvalue('purchase_id',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($error==0 && $activityqry==1)
			{
				pg_query($conn,"COMMIT");
				print("<script>alert('Product Details Updated Successfully'); window.parent.location.href='row_material_purchase.php';</script>");
			}
			else
			{
				print("<script>alert('Updation Failed');</script>");
			}
			
		}
		
	}
	if(isset($_POST['butn_appruv']))
	{
		$sel_order=isset($_POST['order_index']) && trim($_POST['order_index'] )? $_POST['order_index'] :'';
		$app_status=3;
		$updt_app_stat=UpdateQry($conn,"godown.godown_order_m","app_status='$app_status'","where order_index='$sel_order'");
		$activityflag=5;
			$activity_table_name='godown.rm_purchase_m';
			$activity_table_index1=getmaximumvalue('purchase_id',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		if($updt_app_stat==true && $activityqry==1)
		{
			print("<script>alert('Order Approved Successfully');</script>");
		
		}
		else
		{
			print("<script>alert('Order Approve Failed');</script>");
		}
	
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
			window.parent.location.href='row_material_purchase.php';
		}
		function fullvalid(btnid)
		{
			if(!document.getElementById("txt_material1").value)
			{
				alert("Please Enter Material");
				document.getElementById("txt_material1").focus();
				return false;
				
			}
			else
			if(!document.getElementById("txt_qty1").value)
			{
				alert("Please Enter Quantity");
				document.getElementById("txt_qty1").focus();
				return false;
			}
			else
			if(!document.getElementById("txt_cost1").value)
			{
				alert("Please Enter Amount");
				document.getElementById("txt_cost1").focus();
				return false;
			}
			else
			{
			var btnvlue=document.getElementById(btnid).value;
			//alert(btnvlue);
			var  val = show_confirm(btnvlue);
			if(val==true)
			{
				return true;
			}
			else
			return false;
			}
			
		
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
			
			if(!document.getElementById("txt_material"+product_prev).value)
			{
				alert("Please Enter Material");
				document.getElementById("txt_material1"+product_prev).focus();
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
			if(!document.getElementById("txt_cost"+product_prev).value)
			{
				alert("Please Enter Amount");
				document.getElementById("txt_cost"+product_prev).focus();
				return false;
			}
			else
			{
			
				document.getElementById('added'+timesdis).style.display="";
				
				vlaid=times+'~'+timesdis;
				
				document.getElementById("product_num").value=vlaid;
			}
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
					clear_row(im);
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
			var order_indx=document.getElementById("purch_rm_index").value;
			
			window.open ('opurchase_rm_report.php?purch_rm_index='+order_indx);
			
		}
		
		function goaction_word()
		{
			var order_indx=document.getElementById("purch_rm_index").value;
			//alert(order_indx);
			window.open ('apurchase_rm_word.php?purch_rm_index='+order_indx);
			
		}
		
		function clear_row(im)
		{
		document.getElementById("txt_material"+im).value="";
		document.getElementById("txt_unit"+im).value="";
		document.getElementById("txt_qty"+im).value="";
		document.getElementById("txt_cost"+im).value="";
		//document.getElementById("txt_hid_id"+im).value="";
							
		}
	</script>
	
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	</style>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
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

	?>
	<br><br><br><br>
	<?php
	if($flagfunc)
	{
	?>
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<input type="hidden" name="purch_rm_index" id="purch_rm_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
	<table width="80%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>RAW MATERIALPURCHASE DETAILS </b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Purchase Details</legend></td>
		 		 <td></td>
		  	</tr>
			<tr>
			<td width="23%" align="left"><label class="fontlabel">Purchase  Number </label></td>
			  <td width="1%">:</td>
			<td width="16%"><input type="text" name="purch_num" id="purch_num" value="<?php echo $purchase_num ?>" class="txtboxreadonly" maxlength="20" readonly="readonly"></td>
			<td width="30%" align="left"><label class="fontlabel">Date<span class="mandatory">*</span></label></td>
			<td width="2%">:</td>
			<td width="28%"><input type="text" name="dated" id="dated" value="<?php echo $curnt_date; ?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
			<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "dated",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script>
			</td>
		</tr>
		<tr>
			<td width="23%" align="left"><label class="fontlabel">Purchase Details </label></td>
			<td width="1%">:</td>
			<td width="16%"><input type="text" name="purchase_detail" id="purchase_detail" class="txtbox" onBlur="return ajaxpagemcpms('Load_product');" maxlength="20">
            </td>
			<td width="30%" align="left"><label class="fontlabel">Remarks</label></td>
			<td width="2%">:</td>
			<td width="28%"><textarea name="remark" id="remark" rows="2" cols="16" class="txtareabx" maxlength="50"></textarea></td>
			
		</tr>
		
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="104%" height="139">
			<tr>
				
		  		<td colspan="4" ><legend>Product Details</legend></td>
		 		 <td colspan="1"></td>
		  	</tr>
		<tr bgcolor="#CC9999">
			<th width="2%" align="center" class="tdtr1s">Material</th>
			<th width="1%" align="center" class="tdtr1s">Unit</th>
			<th width="1%" align="center" class="tdtr1s">Qty</th>
			<th width="1%" align="center" class="tdtr1s">Total Amt</th>
			<th width="15%" bgcolor="#FFFFFF"></th>
		</tr>
		<tr>
		<?php
		//echo $sup_index;
		?>
          <input type="hidden" name="img_id" id="img_id" value="">
			<td><input type="text" name="txt_material1" id="txt_material1" class="txtboxlarge1">
			<input type="hidden" name="txt_hid_id1" id="txt_hid_id1" value="">
			</td>
			<td align="center"><input type="text" name="txt_unit1" id="txt_unit1" value="" class="txtboxavrg12" ></td>
			<td align="center"><input type="text" name="txt_qty1" id="txt_qty1" value="" class="txtboxavrg" onKeypress="return numeric(event);"></td>
			<td align="center"><input type="text" name="txt_cost1" id="txt_cost1" value="" class="txtboxavrg" onKeypress="return numeric(event);" onChange="return ajaxpagemcpmscost(1,this.value);" maxlength="10"></td>
			<td align="left"><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="addmoreproduct();"/></td>
		</tr>
		<?php
		for($im=2;$im<=50;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="">
			<td><input type="text" name="txt_material<?php echo $im ?>" id="txt_material<?php echo $im ?>" class="txtboxlarge1">
			</td>
			<td align="center"><input type="text" name="txt_unit<?php echo $im ?>" id="txt_unit<?php echo $im ?>" value="" class="txtboxavrg12"></td>
			<td align="center"><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="txtboxavrg" onKeypress="return numeric(event);"></td>
			<td align="center"><input type="text" name="txt_cost<?php echo $im ?>" id="txt_cost<?php echo $im ?>" value="" class="txtboxavrg" onKeypress="return numeric(event);"></td>
			<td align="left"><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>
		</tr>
		<?php
		}
		?>
		</table>
     </fieldset></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td align="center"><input type="submit" name="butn_appruv" id="butn_appruv" class="button1m" value="Approve"  onClick="return fullvalid(this.id);" style="display:none; "> 
			  <input type="submit" name="butn_save" id="butn_save"  value="Save" onClick="return fullvalid(this.id);"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>> 
			  <input type="button" name="butn_print_off" id="butn_print_off" class="button1m" value="Print" onClick="return goaction_office();" style="display:none;">
			  <input type="button" name="butn_word_off" id="butn_word_off" class="button1m" value="Word" onClick="return goaction_word();" style="display:none;">
			  <input type="button" name="butn_print_apprv" id="butn_print_apprv" class="button1m" value="Order Print" onClick="return goaction_approv();" style="display:none;"> 
			  <input type="button" name="butn_word_apprv" id="butn_word_apprv" class="button1m" value="Order word" onClick="return goaction_approv_word();" style="display:none;">			  
			  <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="1%">&nbsp;</td>
			<td width="1%"></td>
			
		</tr>
	  </table>
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="purchase_rawmeter_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="21%" >Purchase No</th>
		<th width="26%" >Date</th>
		<th width="20%" >Details</th>
		<th width="18%" >Remarks</th>
		<th width="15%">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="21%" >Purchase No</th>
		<th width="26%" >Date</th>
		<th width="20%" >Details</th>
		<th width="18%" >Remarks</th>
		<th width="15%">Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#purchase_rawmeter_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 4 }],
					"sAjaxSource": "purchase_rawmeter_grid.php"
				});
				
		  		$('#purchase_rawmeter_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#purchase_rawmeter_grid tbody,tfoot').css(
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