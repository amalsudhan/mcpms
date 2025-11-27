<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/automcpmsajax_counter.js");
	include("../System/headermaster.php");
	include("../Counter/mcpmsajaxcountr.js");
	include("../Counter/mcpmscounter.js");
	include("../Counter/mcpmscounter_qty.js");
	include("../Godown/load_counter_stock.js");


	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId(); 
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if(!$counter_index) $counter_index =8;
	
	if($CurUsId)
	{
	 $curusrpasswrd=getAfield($conn,"pasword","security.userdetails","where userid=$CurUsId");
	}
	
	///////////////////////////////////////////////////////for privilage/////////////////////////
	$roleid=$_SESSION['user_role']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_cntrauto'];
	$_SESSION['pster_cntrauto']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=0;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	//echo $approvfunc;
	
	//$sup_id=isset($_POST['supplier']) && trim($_POST['supplier'] )? $_POST['supplier'] :'0';
	$sup_index=$_SESSION['supid'];//$_REQUEST['supindex'];
	$sup_id=trim(getAfield($conn,"comp_id","parameter.company_m","where comp_index=$sup_index"));
	//$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id='$sup_id'");
	$sup_Name_str=trim(getAfield($conn,"company_name","parameter.company_m","where comp_index=$sup_index"));
	
	$sup_Name=trim("$sup_id***$sup_Name_str");
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
	//echo $sup_index;
	//echo $today = date("Y-m-d H:i:s");
	$sel_order1=isset($_POST['corder_index']) && trim($_POST['corder_index'] )? $_POST['corder_index'] :'';
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
	}
	if($counter_indx)
	$counter_indx=$counter_indx;
	else
	$counter_indx=8;
	
	$intend_code=getnextcounter($conn,$counter_indx);
	///////////////Get Next counter Code/////////////////////////////////////////////////////////////////////////////////////////
	function getnextcounter($conn,$counter)
	{
		$cryr=date('y');
		if($counter)
		{
			$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter");
			$rslt=pg_query($conn,"SELECT corder_id
  			FROM counter.counter_order_m 
			where counter_index='$counter' 
			order by to_number(corder_id,'999999999999999999999999999999') desc limit 1");
			$myRow=pg_fetch_object($rslt);
			$corder_id=$myRow->corder_id;
			if($corder_id)
			{
				$id=explode("/", $corder_id);
				$nxtid=$id[2]+1;
				$nxt_intnt_id=$counter_id.'/ORD/'.$nxtid;
			}
			else
			{
				$nxtid=1;
				$nxt_intnt_id=$counter_id.'/ORD/'.$nxtid;
			}
			return($nxt_intnt_id);
		}
	}
	if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
	{
		$num_product=isset($_POST['product_num_val_ref']) && trim($_POST['product_num_val_ref'] )? pg_escape_string($_POST['product_num_val_ref']) :'';
		$product_num = isset($_POST['product_num_val_ref']) && $_POST['product_num_val_ref'] ? $_POST['product_num_val_ref'] : '';
		$intend_num=isset($_POST['intend_num']) && trim($_POST['intend_num'] )? $_POST['intend_num'] :'';
		$date=isset($_POST['dated']) && trim($_POST['dated'] )? $_POST['dated'] :'';
		$db_date=getdbdate($date);
		$counter_index=$counter_indx;
		$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_indx");
		$val=1;
		$status='P';
		if($_POST['butn_save']=="Save")
		{
			$begtrans="BEGIN ";
			$error=0;
			$exctrans=pg_query($conn,$begtrans);
			$intend_num=getnextcounter($conn,$counter_indx);
			$app_status=1;
			
				$app_status=1;
				if($intend_num && $date && $counter_index)
				{
				
					$mesgmain=InsertQry($conn,"counter.counter_order_m","corder_id,corder_date,counter_index,counter_id,userid,status,app_status,autopostatus","'$intend_num','$db_date','$counter_index','$counter_id','$CurUsId','$status',$app_status,1");
					if($mesgmain==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					$corder_index=getAfield($conn,"corder_index","counter.counter_order_m","where corder_id='$intend_num'");
					
				}
				else
				{
				
				   //  print "<br>$prodct_index && $intend_num && $date && $counter_index";
					print("<script>alert('Please Insert All mandatory fields');</script>");
					pg_query($conn,"ROLLBACK");
					$error=1;
				}
				
				$prod_array = explode('~',$product_num);
				//echo $prod_array[0] = 1;
				for($i = 0; $i <count($prod_array);$i++)
				{
					$sel_producto=isset($_POST['txt_product'.$prod_array[$i]]) && trim($_POST['txt_product'.$prod_array[$i]] )? $_POST['txt_product'.$prod_array[$i]] :'';
					//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
					$prodct_index=isset($_POST['txt_product_code'.$prod_array[$i]]) && trim($_POST['txt_product_code'.$prod_array[$i]] )? $_POST['txt_product_code'.$prod_array[$i]] :'';
					$sel_type=isset($_POST['txt_type'.$prod_array[$i]]) && trim($_POST['txt_type'.$prod_array[$i]] )? $_POST['txt_type'.$prod_array[$i]] :'';
					$sel_bx_qty=isset($_POST['txt_bx_qty'.$prod_array[$i]]) && trim($_POST['txt_bx_qty'.$prod_array[$i]] )? $_POST['txt_bx_qty'.$prod_array[$i]] :'';
					$sel_qty=isset($_POST['txt_qty'.$prod_array[$i]]) && trim($_POST['txt_qty'.$prod_array[$i]] )? $_POST['txt_qty'.$prod_array[$i]] :'';
					$sel_batch=isset($_POST['txt_batch'.$prod_array[$i]]) && trim($_POST['txt_batch'.$prod_array[$i]] )? $_POST['txt_batch'.$prod_array[$i]] :'';
					$app_status=1;
					if($prodct_index && $intend_num && $date && $counter_index)
					{
						$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
						 $corder_index=getAfield($conn,"corder_index","counter.counter_order_m","where corder_id='$intend_num'");
						$mesgsub=InsertQry($conn,"counter.counter_order_d","corder_index,corder_id,product_index,product_id,qty_ordered,batch,autopostatus","'$corder_index','$intend_num','$prodct_index','$product_id','$sel_qty','$sel_batch',1");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
							break;
						}
					}
					else
					{
						print("<script>alert('Please Insert All mandatory fields');</script>");
						pg_query($conn,"ROLLBACK");
						$error=1;
						break;
					}
				}
		//
			//}
			$activityflag=2;
			$activity_table_name='counter.counter_order_m';
			$activity_table_index1=getmaximumvalue('corder_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($error==0 && $activityqry==1)
			{
				pg_query($conn,"COMMIT");
				print("<script>alert('Product Ordering Success'); window.parent.location.href='auto_counter_indent.php';</script>");
			}
			else
			{
				print("<script>alert('Product Ordering Failed');</script>");
			}
		}
		else
		if($_POST['butn_save']=="Update" || isset($_POST['butn_appruv']))
		{
			
			//delete//
			$dlt_dtial=isset($_POST['delt_hid']) && trim($_POST['delt_hid'] )? $_POST['delt_hid'] :'';
			$sel_order=isset($_POST['corder_index']) && trim($_POST['corder_index'] )? $_POST['corder_index'] :'';
			//$status=2;
			$app_status=getAfield($conn,"app_status","counter.counter_order_m","where corder_index='$sel_order'");
			if($app_status==3)
			{
				print("<script>alert('The Order Is Approved So Cannot Update');</script>");
			}
			else
			{
				if($_POST['butn_save']=="Update")
				$app_status=2;
				else
				$app_status=3;
				$begtrans="BEGIN ";
				$error=0;
				$exctrans=pg_query($conn,$begtrans);
				$updt_app_stat=UpdateQry($conn,"counter.counter_order_m","app_status='$app_status',corder_date='$db_date'","where corder_index='$sel_order'");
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
						$msg_dlt=pg_query($conn,"delete from counter.counter_order_d where corder_index=$sel_order and corder_dep_index=$sel_order_dep");
						if($msg_dlt==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
					
					}
					
				}
				$prod_array = explode('~',$product_num);
				//echo $prod_array[0] = 1;
				for($i = 0; $i < count($prod_array);$i++)
				{
					$val=$prod_array[$i];
					$sel_producto=isset($_POST['txt_product'.$val]) && trim($_POST['txt_product'.$val] )? $_POST['txt_product'.$val] :'';
					//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
					$prodct_index=isset($_POST['txt_product_code'.$val]) && trim($_POST['txt_product_code'.$val] )? $_POST['txt_product_code'.$val] :'';
					$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
					$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
					$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
					$sel_batch=isset($_POST['txt_batch'.$val]) && trim($_POST['txt_batch'.$val] )? $_POST['txt_batch'.$val] :'';
					$sel_order_dep=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
					
					
					if($sel_order_dep)
					{
						$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
						$corder_index=getAfield($conn,"corder_index","counter.counter_order_m","where corder_id='$intend_num'");
						$mes_updat=UpdateQry($conn,"counter.counter_order_d","product_index='$prodct_index',product_id='$product_id',qty_ordered='$sel_qty',batch='$sel_batch'","where corder_dep_index='$sel_order_dep'");
						if($mes_updat==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
						}
						
					}
					else
					if($prodct_index && $intend_num && $date && $counter_index)
					{
						
						$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
						$corder_index=getAfield($conn,"corder_index","counter.counter_order_m","where corder_id='$intend_num'");
						$mesgsub=InsertQry($conn,"counter.counter_order_d","corder_index,corder_id,product_index,product_id,qty_ordered,batch,autopostatus","'$corder_index','$intend_num','$prodct_index','$product_id','$sel_qty','$sel_batch',1");
						if($mesgsub==false)
						{
							pg_query($conn,"ROLLBACK");
							$error=1;
							break;
						}
						
					}
					else
					{
						print("<script>alert('Please Insert All mandatory fields');</script>");
						pg_query($conn,"ROLLBACK");
						$error=1;
						break;
					}
					
				}
			}
			$activityflag=3;
			$activity_table_name='counter.counter_order_m';
			$activity_table_index1=getmaximumvalue('corder_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($error==0 && $_POST['butn_save']=="Update" && $activityqry==1)
			{
				pg_query($conn,"COMMIT");
				print("<script>alert('Product Details Updated Successfully'); window.parent.location.href='auto_counter_indent.php';</script>");
			}
			
			
		
	if(isset($_POST['butn_appruv']))
	{ 
	
	  $passwrd=isset($_POST['passwrd']) && trim($_POST['passwrd'] )? $_POST['passwrd'] :'';
		$orgpasswd=md5($passwrd);
		if($orgpasswd==$curusrpasswrd)
		{
		$sel_order=isset($_POST['corder_index']) && trim($_POST['corder_index'] )? $_POST['corder_index'] :'';
		
		$app_status='3';
		$approve_date=date("Y-m-d H:i:s");
		$updt_app_stat=UpdateQry($conn,"counter.counter_order_m","app_status='$app_status',corder_date='$db_date',approve_user='$CurUsId',approve_date='$approve_date'","where corder_index='$sel_order'");
		$activityflag=5;
			$activity_table_name='counter.counter_order_m';
			$activity_table_index1=getmaximumvalue('corder_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
		if($updt_app_stat==true && $activityqry==1)
		{
			pg_query($conn,"COMMIT");
			print("<script>alert('Order Approved Successfully'); window.parent.location.href='auto_counter_indent.php';</script>");
		
		}
		else
		{
			print("<script>alert('Order Approve Failed');</script>");
		}
	}
	else
	{
	 print("<script>alert('Check The Password Again!');</script>");
	}
	
	}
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
<link rel="stylesheet" type="text/css" href="../css/model.css">
<head>
	<title>Govt.Medical College Hospital</title>
	
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script type="text/javascript" charset="utf8" src="../js/model.js"></script>
	

	<script>
	
						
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
		
		
		
		function dashboard(id)	
{  // alert("haii");
	//alert(id)

				var p_index=$('#txt_product_code'+id).val();
				
						$.ajax ({
									type: "POST",
									url: "model_counter_stock.php",
									data: {p_index:p_index},
									success: function(result)
									{
										$("#myModal").modal('show');
										$(".modal-body").html(result);
									}	// end success
						});	// end ajax
}


		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='auto_purchase_order.php';
		}
		
		
	function fullvalid(btnid)
		{
			var times=document.getElementById("product_num_val_ref").value;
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
			/*else
			
			if(!document.getElementById("txt_product1").value)
			{
				alert("Please Select Atleast One Product");
				document.getElementById("txt_product1").focus();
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
			if(flag==1)
			{
				alert("Please Enter All Quantities");
				return false;
			}*/
			else
			if(btnid=="butn_appruv")
			{
			 //alert(btnid);
			    if(!document.getElementById("passwrd").value)
				{
			    alert("Please Enter Password");
				document.getElementById("passwrd").focus();
				return false;
				}
			}
		
			var  val = show_confirm(btnvlue);
			if(val==true)
			{
				if(button_name=='Save')
				{
				document.getElementById('butn_save').style.display='none';
				}
				else
				{
				document.getElementById('butn_save').style.display="";
				}
				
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
		
		
		function clearproduct1(id)
		{
			
		document.getElementById("txt_product1").value="";
		document.getElementById("txt_mfg1").value="";
		document.getElementById("txt_type1").value="";
		document.getElementById("txt_batch1").value="";
		document.getElementById("txt_bx_qty1").value="";
		document.getElementById("txt_qty1").value="";
		document.getElementById("txt_ord_qty1").value="";
		document.getElementById("txt_product_code1").value="";
		document.getElementById("stock1").value="";
		document.getElementById("record1").value="";
			
		}
		function clear_row(id)
		{
			document.getElementById("txt_product"+id).value="";
				document.getElementById("txt_mfg"+id).value="";
				document.getElementById("txt_type"+id).value="";
				document.getElementById("txt_batch"+id).value="";
				document.getElementById("txt_bx_qty"+id).value="";
				document.getElementById("txt_qty"+id).value="";
				document.getElementById("txt_ord_qty"+id).value="";
				document.getElementById("txt_product_code"+id).value="";
			
		}
	
		function delproduct(im)
		{
				if(im==1)
				{
					clear_row(im);
					document.getElementById('added1').style.display="none";
										
				}
				else
				{
				clear_row(im);
					document.getElementById('added'+im).style.display="none";
				}
				
			
			clearcount(im);
		}
function clearcount(im)
{
		var times=document.getElementById("product_num_val_ref").value;
		//alert(times);
		//alert("im="+im);
		var sp_vlu=times.split('~')
		var len=sp_vlu.length;
		var dispvl="";
		
		for(var j=0;j<=len-1;j++)
		{
			if(sp_vlu[j]==im)
			{
				
				//document.getElementById('added'+im).style.display="none";
				//dispvl=dispvl+'~'+sp_vlu[j];
				sp_vlu[j]=0;
			}
			if(sp_vlu[j]!="")
			{
			dispvl=dispvl+'~'+sp_vlu[j];
			}
		}
		//	document.getElementById("delt_hid").value=dispvl;
			document.getElementById("product_num_val_ref").value=dispvl;
			
}
		function goaction_office()
		{
			var corder_index=document.getElementById("corder_index").value;
			alert(corder_index);
			window.open ('office_report.php?ord_index='+corder_index);
			
		}
		function goaction_approv()
		{
			var order_indx=document.getElementById("order_index").value;
			//alert(order_indx);
			//window.open ('approve_report.php?ord_index='+order_indx);
			window.open ('office_report.php?ord_index='+corder_index);
			
		}
		function goaction_word()
		{
			var corder_index=document.getElementById("corder_index").value;
			//alert(order_indx);
			window.open ('report_word_countr.php?ord_index='+corder_index);
			
		}
		function goaction_approv_word()
		{
			var order_indx=document.getElementById("order_index").value;
			//alert(order_indx);
			window.open ('approve_word.php?ord_index='+order_indx);
			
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
	
	 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
	 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">
	 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
</head>
<body onLoad=" return ajaxpagemcpmscounter('Load_product');">
	<form id="frm" name="frm" method="post" action="">
	<div id="loading" align="center" > 
	  
</div>
	<?php
	MasterPageHeader("../");

	?>
	<br><br><br><br>
	<?php
	if($flagfunc)
	{
	if($counter_indx)
	{
	?>
	<input type="hidden" name="corder_index" id="corder_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="product_num_val_ref" id="product_num_val_ref" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<input type="hidden" name="pdtindex" id="pdtindex" value="">
	<input type="hidden" name="sup_index_hid" id="sup_index_hid" value="<?php print($sup_index)?>">
	
	<table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>AUTOMATIC COUNTER INDENT DETAILS</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
	  		  <td height="42" colspan="5" ><legend>Counter Details</legend><a href=<?php print("auto_counter_order.php?pstr=$encripted_menuidies");?>><img src="../images/lback.gif" width="20" border="0" title="back to automatic po"></a></td>
		 		 <td>
				 
				 <table align="center"> <tr><td>
				  <div id="issue_qty_box">
					
					</div></td></tr>
					<tr><td colspan="17" align="right">
					<div id="already_issue_qty_box" style="display:block; 
					padding: 8px 20px 5px 
					border: 2px #dadada solid;
					background-color:#FFFFFF;
					height:40px;  
					width: 100%;'" ></div></td></tr>
					</table>
				 
				 
				 </td>
		  	</tr>
			<tr>
			<td width="23%" align="left"><label class="fontlabel">Indent  Number </label></td>
			  <td width="1%">:</td>
			<td width="16%"><input type="text" name="intend_num" id="intend_num" value="<?php echo $intend_code ?>" class="txtboxmedium" maxlength="20" readonly="readonly"></td>
			<td width="30%" align="left"></td>
			<td width="2%"></td>
			<td width="28%">
			</td>
		</tr>
		<tr>
			<td width="23%" align="left"><label class="fontlabel">Date<span class="mandatory">*</span></label></td>
			<td width="1%">:</td>
			<td width="16%"><input type="text" name="dated" id="dated" value="<?php echo $curnt_date; ?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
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
			<td width="30%" align="left"></td>
			<td width="2%"></td>
			<td width="28%"></td>
			</div>
		</tr>
		
	    </table>
    </fieldset></td>
   <td colspan="2"></td>
  </tr>
  
	  <tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="103%" height="163">
			<tr>
				
		  		<td colspan="8" ><legend>Product Details</legend></td>
		 		 <td colspan="1"></td>
		  	</tr>
		<tr bgcolor="#CC9999">
			<th width="27%" align="center" class="tdtr1s" colspan="1">Product Name</th>
			<th width="26%" align="center" class="tdtr1s">Manufacturer</th>
			<th width="11%" align="center" class="tdtr1s">Re-Order Level </th>
			<th width="11%" align="center" class="tdtr1s">Stock</th>
			<th width="11%" align="center" class="tdtr1s">Type</th>
			<th width="11%" align="center" class="tdtr1s">Batch</th>
			<th width="11%" align="center" class="tdtr1s">Box Quantity</th>
			<th width="11%" align="center" class="tdtr1s">Quantity</th>
			<th width="3%" bgcolor="#FFFFFF"></th>
		</tr>
		<tr id="added1">
		<?php
		echo $sup_index;
		?>
			<!--<td><select name="product_sel1" id="product_sel1" class="combo_order" onChange="return ajaxpagemcpmsval(1,this.value);">
				<option value="0">--Select Product--</option>
				<?php 
				
				if($sup_index)
				{
					$sel_cmp=pg_query($conn,"select * from parameter.supplier_d where sup_index='$sup_index'");
					while($cmpnce=pg_fetch_array($sel_cmp))
					{
						$comp_index=$cmpnce['comp_index'];
						$sql_pro=pg_query($conn,"select * from parameter.product_m where comp_index='$comp_index'");
						while($prodct=pg_fetch_array($sql_pro))
						{
							$product_index=$prodct['product_index'];
							$description=$prodct['description'];
							$ptype=$prodct['ptype'];
							$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
							$product_display=$description."  ".$ptype."(Company :".$company.")";
								echo "<option value=$product_index >$product_display</option>";
							
						}
					}
				}
			 ?>
			</select>
			<input type="hidden" name="txt_hid_id1" id="txt_hid_id1" value="">
			</td>-->
			<td><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge1" readonly="readonly" onKeyPress="return pdtautocomplete(1);" onClick="checksupplier();" onKeyUp="return autosearch(1,event);" onChange="return ajaxpagemcpmsval(1,this.value);">
			<input type="hidden" name="txt_hid_id1" id="txt_hid_id1" value="" readonly="readonly">
			<input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" readonly="readonly">
			<!--<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(1);" title="Search" style=" cursor:pointer; ">-->
			</td>
			
			<td align="center"><input type="text" name="txt_mfg1" id="txt_mfg1" value="" class="txtboxavrg" readonly="readonly"></td>
			<!--<td align="center" class="tdtr1s"  id="record1"><?php if($reorder_counter) print($reorder_counter);?></td>
			<td align="center" class="tdtr1s" id="stock1"><span class="tdtr1s">
			  <?php if($CounterStock) print($CounterStock);?>
			</span></td>-->
			<td align="center"><input type="text" name="record1" id="record1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="stock1" id="stock1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_type1" id="txt_type1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg" onKeyPress="return numeric(event);" onChange="return ajaxpagemcpmscost(1,this.value);" maxlength="10"  readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_bx_qty1" id="txt_bx_qty1" value="" class="txtboxavrg" readonly="readonly" ></td>
			<td align="center"><input type="text" name="txt_qty1" id="txt_qty1" value="" class="txtboxavrg" readonly="readonly" onClick="return dashboard(1);"></td>
			<td align="center"><input type="hidden" name="txt_ord_qty1" id="txt_ord_qty1" value="" class="txtboxavrg" readonly="readonly"></td>
			<!--<td align="center"><img src="../images/del.png" id="habitclear" name="habitclear"  onclick="delproduct(1);"/></td><!--<img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="addmoreproduct();"/></td>-->
		</tr>
		<?php
		for($im=2;$im<=350;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		<!--<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="">-->
			
			<!--<select name="product_sel<?php echo $im ?>" id="product_sel<?php echo $im ?>" class="combo_order" onChange="return ajaxpagemcpmsval(<?php echo $im ?>,this.value);">
				<option value="0">--Select Product--</option>
				<?php 
				
				if($sup_index)
				{
					$sel_cmp=pg_query($conn,"select * from parameter.supplier_d where sup_index='$sup_index'");
					while($cmpnce=pg_fetch_array($sel_cmp))
					{
						$comp_index=$cmpnce['comp_index'];
						$sql_pro=pg_query($conn,"select * from parameter.product_m where comp_index='$comp_index'");
						while($prodct=pg_fetch_array($sql_pro))
						{
							$product_index=$prodct['product_index'];
							$description=$prodct['description'];
							$company=getAfield($conn,"comp_id","parameter.company_m","where comp_index=$comp_index");
							$product_display=$description."(Company :".$company.")";
								echo "<option value=$product_index >$product_display</option>";
							
						}
					}
				}
			 ?>
			</select>-->
			<!--<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="">
			<td nowrap="nowrap">
			<input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge1" readonly="readonly">
			<input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>"  class="txtboxlarge1"  value="" readonly="readonly">
			<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(<?php echo $im ?>);" title="Search" style=" cursor:pointer; "></td>-->
			<td><input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge1" onKeyPress="return pdtautocomplete(1);" onClick="checksupplier();" onKeyUp="return autosearch(1,event);" onChange="return ajaxpagemcpmsval(1,this.value);"  readonly="readonly">
			<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="" readonly="readonly">
			<input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" readonly="readonly">
			<!--<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search<?php echo $im ?>"  onClick="return search_action(<?php echo $im ?>);" title="Search" style=" cursor:pointer; ">-->
			</td>
			<td align="center"><input type="text" name="txt_mfg<?php echo $im ?>" id="txt_mfg<?php echo $im ?>"  value="" class="txtboxavrg" readonly="readonly"></td>
			<!--<td align="center" class="tdtr1s"  id="record<?php echo $im ?>"><?php if($reorder_counter) print($reorder_counter);?></td>
			<td align="center" class="tdtr1s" id="stock<?php echo $im ?>"><span class="tdtr1s">
			  <?php if($CounterStock) print($CounterStock);?>
			</span></td>-->
			<td align="center"><input type="text" name="record<?php echo $im ?>" id="record<?php echo $im ?>"   value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="stock<?php echo $im ?>" id="stock<?php echo $im ?>"   value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>"   value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>"  value="" class="txtboxavrg" readonly="readonly" ></td>
			<td align="center"><input type="text" name="txt_bx_qty<?php echo $im ?>" id="txt_bx_qty<?php echo $im ?>"   value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>"  onClick="return dashboard(<?php echo $im ?>);"  value="" class="txtboxavrg" maxlength="10" readonly="readonly" onChange="ajaxqtycheck(<?php echo $im ?>);"></td>
			<td align="center"><input type="hidden" name="txt_ord_qty<?php echo $im ?>" id="txt_ord_qty<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10" readonly="readonly"></td>
			<!--<td align="center"><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>-->
			
		</tr>
		<?php
		}
		?>
		</table>
		   <p>&nbsp;</p>
		<label class="fontlabel">Enter Password</label>
		<input type="password" name="passwrd" id="passwrd" value="" class="txtboxlarge1" maxlength="20" onKeyPress="return(event.keyCode!=13);">
		    </fieldset></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td align="center">
			  <input type="submit" name="butn_save" id="butn_save"  value="Save"  onClick="return fullvalid(this.id);"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>> 
			  <input type="submit" name="butn_appruv" id="butn_appruv" class="button1m" value="Approve" onClick="return fullvalid(this.id);" style="display:none; "> 
			  <input type="button" name="butn_print_off" id="butn_print_off" class="button1m" value="Indent Print" onClick="return goaction_office();" style="display:none;">
			  <input type="button" name="butn_word_off" id="butn_word_off" class="button1m" value="Indent Word" onClick="return goaction_word();" style="display:none;">
			<!--<input type="button" name="butn_print_apprv" id="butn_print_apprv" class="button1m" value="Order Print" onClick="return goaction_approv();" style="display:none;"> 
			  <input type="button" name="butn_word_apprv" id="butn_word_apprv" class="button1m" value="Order word" onClick="return goaction_approv_word();" style="display:none;">-->
			      <input type="button" name="butn_print_off" id="butn_print_off" class="button1m" value="Indent Print" onClick="return goaction_office();" style="display:none;">
			  <input type="button" name="butn_word_off" id="butn_word_off" class="button1m" value="Indent Word" onClick="return goaction_word();" style="display:none;">
			  <input type="submit" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			   
			<td width="1%">&nbsp;</td>
			<td width="1%"></td>
			
		</tr>
	  </table>
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="counter_order_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th width="15%" align="left">Indent Number</th>
		<th width="10%" align="left">Date</th>
        <th width="13%" align="left">Company</th>
		<th width="10%" align="left">Status</th>
		<th width="12%" align="left">Approve Status</th>
		<th width="10%" align="left">User</th>
		<th width="15%" align="left">Created Time</th>
		<th width="8%" align="left">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th width="15%" align="left">Indent Number</th>
		<th width="10%" align="left">Date</th>
        <th width="13%" align="left">Company</th>
		<th width="10%" align="left">Status</th>
		<th width="12%" align="left">Approve Status</th>
		<th width="10%" align="left">User</th>
		<th width="15%" align="left">Created Time</th>
		<th width="8%" align="left">Edit</th>
	</tr>
	</tfoot>
	</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#counter_order_grid').DataTable({
					 "order": [ 1, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 7 }],
					"sAjaxSource": "auto_counter_order_grid.php"
				});
				
		  		$('#counter_order_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#counter_order_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				
		});
	</script>
	</td>
	</tr>
	</table>
	<!-- 
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!--*---------------------------------------MODEL POP-UP-----------------------------------------------------*-->
<!--*--------------------------------------------------------------------------------------------------------*-->
    <div id="myModal" class="modal fade">
    	<div class="modal-dialog" style="width:70%;">
    		<div class="modal-content">
    			<div class="modal-header"   >
    				
    					<h3 class="modal-title" align="center"><font color="#9966ff"><i><b><center>Counter Stocks</center></b></i></font></h3>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
    			</div><!--div class="modal-header"-->
    			<div class="modal-body" style="width:100%;">
    				<!--MODEL BODY-->
    				<div class="box-body">
    
    				</div><!--<div class="box-body">--->
    			</div><!--<div class="modal-body" style="width:100%;">-->
    		</div><!--<div class="modal-content">-->
    	</div><!--<div class="modal-dialog" style="width:90%;">-->
    </div><!-- <div id="myModal" class="modal fade">-->
<!-- ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
	</form>
	<?php
	}
	?>
	
	<?php 
	//unset($_SESSION['supid']);
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
</body>
</html>
