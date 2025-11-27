<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Counter/mcpmsajaxcountr.js");
	include("../System/headermaster.php");
	include("../Counter/mcpmscounter.js");
	include("../Counter/mcpmscounter_qty.js");
	include("../Counter/counter_order_ajax1.js");
	include("../Counter/edit_color_change.js");
	//include("../Counter/mcpmsajaxcoun.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$CurUsId=getCurUserId();
	if($CurUsId)
	{
	 $curusrpasswrd=getAfield($conn,"pasword","security.userdetails","where userid=$CurUsId");
	}
	
	/////newly arrived invoice company details/////
	$date1=date('Y-m-d');
	$date2 = date("Y-m-d", strtotime($date1 ." -15 day") );
	$supplier='';
	$rslt_com=pg_query($conn,"SELECT distinct supplier FROM godown.purchase_invoice_m 
	where rec_date>='$date2' and rec_date<='$date1' order by supplier");
	while($myRow_com=pg_fetch_object($rslt_com))
	{
		$supplier.=$myRow_com->supplier.',';
	}

	//echo $CurUsId;
	$UsrOffiId=$_SESSION['office_type']; 
	///////////////////////////////////////////////////////for privilage/////////////////////////
	$roleid=$_SESSION['user_role']; 
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	if($counter_index=="") $counter_index =0;
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_cntrorder'];
	$_SESSION['pster_cntrorder']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
    $approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;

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
	
	$img_id=isset($_POST['img_id']) && trim($_POST['img_id'] )? $_POST['img_id'] :'';
	$_SESSION['imd_val']=$img_id;
	if(isset($_POST['butn_save']) || isset($_POST['butn_appruv']))
	{
		$num_product=isset($_POST['product_num']) && trim($_POST['product_num'] )? $_POST['product_num'] :'';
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
			if(!$num_product)
			{
				
				$sel_producto=isset($_POST['txt_product'.$val]) && trim($_POST['txt_product'.$val] )? $_POST['txt_product'.$val] :'';
				//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
				$prodct_index=isset($_POST['txt_product_code'.$val]) && trim($_POST['txt_product_code'.$val] )? $_POST['txt_product_code'.$val] :'';
				$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
				$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
				$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
				$sel_batch=isset($_POST['txt_batch'.$val]) && trim($_POST['txt_batch'.$val] )? $_POST['txt_batch'.$val] :'';
				$app_status=1;
				if($prodct_index && $intend_num && $date && $counter_index)
				{
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					$mesgmain=InsertQry($conn,"counter.counter_order_m","corder_id,corder_date,counter_index,counter_id,userid,status,app_status","'$intend_num','$db_date','$counter_index','$counter_id','$CurUsId','$status',$app_status");
					if($mesgmain==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					$corder_index=getAfield($conn,"corder_index","counter.counter_order_m","where corder_id='$intend_num'");
					//echo $order_index;
					$mesgsub=InsertQry($conn,"counter.counter_order_d","corder_index,corder_id,product_index,product_id,qty_ordered,batch","'$corder_index','$intend_num','$prodct_index','$product_id','$sel_qty','$sel_batch'");
					if($mesgsub==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				else
				{
					print("<script>alert('Please Insert All mandatory fields');</script>");
					pg_query($conn,"ROLLBACK");
					$error=1;
				
				}
				
			}
			else
			{
				$sel_producto=isset($_POST['txt_product'.$val]) && trim($_POST['txt_product'.$val] )? $_POST['txt_product'.$val] :'';
				//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
				//echo $prodct_index;
				$prodct_index=isset($_POST['txt_product_code'.$val]) && trim($_POST['txt_product_code'.$val] )? $_POST['txt_product_code'.$val] :'';
				$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
				$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
				$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
				$sel_batch=isset($_POST['txt_batch'.$val]) && trim($_POST['txt_batch'.$val] )? $_POST['txt_batch'.$val] :'';
				$app_status=1;
				if($prodct_index && $intend_num && $date && $counter_index)
				{
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					$mesgmain=InsertQry($conn,"counter.counter_order_m","corder_id,corder_date,counter_index,counter_id,userid,status,app_status","'$intend_num','$db_date','$counter_index','$counter_id','$CurUsId','$status',$app_status");
					if($mesgmain==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
					$corder_index=getAfield($conn,"corder_index","counter.counter_order_m","where corder_id='$intend_num'");
					$mesgsub=InsertQry($conn,"counter.counter_order_d","corder_index,corder_id,product_index,product_id,qty_ordered,batch","'$corder_index','$intend_num','$prodct_index','$product_id','$sel_qty','$sel_batch'");
					if($mesgsub==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				else
				{
					print("<script>alert('Please Insert All mandatory fields');</script>");
					pg_query($conn,"ROLLBACK");
					$error=1;
				}
				$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
			
			
				for($k=1;$k<$rowcnt;$k++)
				{
					$val=$numrow[$k];
					$sel_producto=isset($_POST['txt_product'.$val]) && trim($_POST['txt_product'.$val] )? $_POST['txt_product'.$val] :'';
					//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
					$prodct_index=isset($_POST['txt_product_code'.$val]) && trim($_POST['txt_product_code'.$val] )? $_POST['txt_product_code'.$val] :'';
					$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
					$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
					$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
					$sel_batch=isset($_POST['txt_batch'.$val]) && trim($_POST['txt_batch'.$val] )? $_POST['txt_batch'.$val] :'';
					$app_status=1;
					if($prodct_index && $intend_num && $date && $counter_index)
					{
						$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
						$corder_index=getAfield($conn,"corder_index","counter.counter_order_m","where corder_id='$intend_num'");
						$mesgsub=InsertQry($conn,"counter.counter_order_d","corder_index,corder_id,product_index,product_id,qty_ordered,batch","'$corder_index','$intend_num','$prodct_index','$product_id','$sel_qty','$sel_batch'");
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
			}
			$activityflag=2;
			$activity_table_name='counter.counter_order_m';
			$activity_table_index1=getmaximumvalue('corder_index',$activity_table_name,'');
			$activity_table_index=$activity_table_index1-1;
			$activityqry=activity_log_keeping($CurUsId,$client_ip,$curnt_datedb,$activitytime,$sel_officeid,$encripted_menuidies,$conn,$roleid,$activityflag,$activity_table_index,$activity_table_name,$counter_index,$UsrOffiId,$remarks);
			if($error==0 && $activityqry==1)
			{
				pg_query($conn,"COMMIT");
				print("<script>alert('Product Ordering Success'); window.parent.location.href='counter_order.php';</script>");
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
					
				//update and insert
				
				$sel_producto=isset($_POST['txt_product'.$val]) && trim($_POST['txt_product'.$val] )? $_POST['txt_product'.$val] :'';
				//$prodct_index=getAfield($conn,"product_index","parameter.product_m","where description='$sel_producto'");
				$prodct_index=isset($_POST['txt_product_code'.$val]) && trim($_POST['txt_product_code'.$val] )? $_POST['txt_product_code'.$val] :'';
				$sel_type=isset($_POST['txt_type'.$val]) && trim($_POST['txt_type'.$val] )? $_POST['txt_type'.$val] :'';
				$sel_bx_qty=isset($_POST['txt_bx_qty'.$val]) && trim($_POST['txt_bx_qty'.$val] )? $_POST['txt_bx_qty'.$val] :'';
				$sel_qty=isset($_POST['txt_qty'.$val]) && trim($_POST['txt_qty'.$val] )? $_POST['txt_qty'.$val] :'';
				$sel_batch=isset($_POST['txt_batch'.$val]) && trim($_POST['txt_batch'.$val] )? $_POST['txt_batch'.$val] :'';
				$sel_order_dep=isset($_POST['txt_hid_id'.$val]) && trim($_POST['txt_hid_id'.$val] )? $_POST['txt_hid_id'.$val] :'';
				if($prodct_index && $intend_num && $date && $counter_index)
				{
					$product_id=getAfield($conn,"product_id","parameter.product_m","where product_index='$prodct_index'");
					$mes_updat=UpdateQry($conn,"counter.counter_order_d","product_index='$prodct_index',product_id='$product_id',qty_ordered='$sel_qty',batch='$sel_batch'","where corder_dep_index='$sel_order_dep'");
					if($mes_updat==false)
					{
						pg_query($conn,"ROLLBACK");
						$error=1;
					}
				}
				else
				{
					print("<script>alert('Please Insert All mandatory fields');</script>");
					pg_query($conn,"ROLLBACK");
					$error=1;
				}
				$numrow=explode('~',$num_product);
				$rowcnt=count($numrow);
				for($k=1;$k<$rowcnt;$k++)
				{
					$val=$numrow[$k];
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
						$mesgsub=InsertQry($conn,"counter.counter_order_d","corder_index,corder_id,product_index,product_id,qty_ordered,batch","'$corder_index','$intend_num','$prodct_index','$product_id','$sel_qty','$sel_batch'");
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
				print("<script>alert('Product Details Updated Successfully'); window.parent.location.href='counter_order.php';</script>");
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
			print("<script>alert('Order Approved Successfully'); window.parent.location.href='counter_order.php';</script>");
		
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
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	

	<script>
	function autosearch(val,kv)
					{
						//alert(' v = '+val+' kv '+kv.keyCode);
						//counter_index=document.getElementById('txt_counter_index').value.trim(); 
						var i=0;
						if (kv.keyCode == 113) //alert("F2"); 
						{ 
							var times=document.getElementById("product_num").value;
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
			
						window.open("counter_order_search.php?row_id="+ val+"&dispvl="+dispvl ,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
						}
						
					}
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
function pdtautocomplete(val,str)
{
var mfgr=document.getElementById("txt_mfgr").value;
var counter=document.getElementById("txt_counter").value;
if(mfgr)
var cmp=mfgr;
else
var cmp='';

  $(document).ready(function(){
  $("#txt_product"+val).autocomplete({
        source: 'searchpdt_man_order.php?funct='+cmp+'&counter='+counter, // The source of the AJAX results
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
			window.parent.location.href='counter_order.php';
		}
		function fullvalid(btnid)
		{//alert("haii");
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
			else
			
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
			}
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
			
			/*else if(!document.getElementById("passwrd").value)
			{
			    alert("Please Enter Password");
				document.getElementById("passwrd").focus();
				return false;
			}*/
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
		if(document.getElementById('txt_product_code'+valuel).value && document.getElementById('txt_batch'+valuel).value) {
		//alert(document.getElementById('txt_prod_code'+valuel).value);
		myuid[i]=document.getElementById('txt_product_code'+valuel).value;
		mybatchid[i]=document.getElementById('txt_batch'+valuel).value;
		//alert("i==="+i)
			for(var k=1;k<i;k++)
			{
				//alert("Inside k="+k);
				if(document.getElementById('txt_product_code'+valuel).value  && document.getElementById('txt_batch'+valuel).value)
				{
					var uids=document.getElementById('txt_product_code'+valuel).value;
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
		function clear_tbl_row(id)
		{		//alert(id);
				document.getElementById("txt_product"+id).value="";
				document.getElementById("txt_mfg"+id).value="";
				document.getElementById("txt_type"+id).value="";
				document.getElementById("txt_batch"+id).value="";
				document.getElementById("txt_bx_qty"+id).value="";
				document.getElementById("txt_qty"+id).value="";
				document.getElementById("txt_ord_qty"+id).value="";
				document.getElementById("txt_product_code"+id).value="";
		}
		function goaction_office()
		{
			var corder_index=document.getElementById("corder_index").value;
			
			window.open ('office_report.php?ord_index='+corder_index);
			
		}
		function goaction_approv()
		{
			var order_indx=document.getElementById("order_index").value;
			alert(order_indx);
			window.open ('approve_report.php?ord_index='+order_indx);
			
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
		function search_action(row_id)
		{
			var times=document.getElementById("product_num").value;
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
			
			window.open("counter_order_search.php?row_id="+ row_id+"&dispvl="+dispvl ,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
			
		}
		/*function ord_qty_check(id)
		{ 
		document.getElementById('txt_product1').value;
		var order_qty=document.getElementById('txt_ord_qty'+id).value;
		alert("Previous ordered quantity is "+order_qty);
		}*/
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
								
								document.getElementById("butn_save").focus();
								//show_confirm('butn_save');
								return false;
								/*var valsave=confirm("Do yo want to save");
								if(valsave==true)
								{
								document.getElementById("butn_save").focus();*/
								//return true;
								//}
								//else
								//return false;
								}
								}
							
						});
						
function clearproduct1()
{
		document.getElementById("txt_product1").value="";
		document.getElementById("txt_mfg1").value="";
		document.getElementById("txt_type1").value="";
		document.getElementById("txt_batch1").value="";
		document.getElementById("txt_bx_qty1").value="";
		document.getElementById("txt_qty1").value="";
		document.getElementById("txt_ord_qty1").value="";
		document.getElementById("txt_ord_qty1").value="";
		document.getElementById("txt_product_code1").value="";
		document.getElementById("txt_index1").value="";
		
}
 function pdtauto()
		   {
		    $(function() {
			$( "#txt_mfgr" ).autocomplete({
			  source: '../Reports/searchcompany.php',
			  minLength:0
			  });
	       });
	   		}
 function split_company(value)
		{
		var split_value=value.split('***');
		document.getElementById("txt_mfgr").value=split_value[0];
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
	<input type="hidden" name="corder_index" id="corder_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="cost_hid" id="cost_hid" value="">
	<input type="hidden" name="delt_hid" id="delt_hid" value="">
	<input type="hidden" name="order_dep_index" id="order_dep_index" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
	<input type="hidden" name="txt_counter" id="txt_counter" value="<?php print($counter_indx)?>">
	<input type="hidden" name="img_id" id="img_id" value="<?php print($img_id)?>">
	<!--<input type="text" name="img_id" id="img_id" value="">-->
	<table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="3" align="center"><b>COUNTER INDENT DETAILS</b></td>
		</tr>
		<tr>
		<td class="labels"><fieldset class="fieldsetnew">
		<table width="100%">
			<tr>
				
		  		<td colspan="5" ><legend>Counter Details</legend></td>
		 		 <td></td>
		  	</tr>
		  	<tr>
				
		  		<td colspan="5" ><marquee direction="left" scrollamount="5" width="800" height="20" bgcolor="white"><font color="#f6532f">
				<?php echo $supplier; ?></font></marquee></td>
		 		 <td></td>
		  	</tr>
			<tr>
			<td width="24%" align="left"><label class="fontlabel">Indent  Number </label></td>
			  <td width="6%">:</td>
			<td width="14%"><input type="text" name="intend_num" id="intend_num" value="<?php echo $intend_code ?>" class="txtboxmedium" maxlength="20" readonly="readonly"></td>
			<td width="4%" align="left"></td>
			<td width="15%"></td>
			<td width="37%">
			</td>
		</tr>
		<tr>
			<td width="24%" align="left"><label class="fontlabel">Date<span class="mandatory">*</span></label></td>
			<td width="6%">:</td>
			<td width="14%"><input type="text" name="dated" id="dated" value="<?php echo $curnt_date; ?>" class="textboxsmall1" onBlur="checkDate(this);" autofocus="autofocus" maxlength="10">
			<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
			<script type="text/javascript">
				Calendar.setup({
				inputField : "dated",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			</script>
            </td>
			<!--<div id="status_div" style="display:none; ">
			<td width="30%" align="left"></td>
			<td width="2%"></td>
			<td width="28%"></td>
			</div>-->
			<td width="4%" align="left"><label class="fontlabel">Company</label></td>
			<td width="15%" align="left"><input type="text" name="txt_mfgr" id="txt_mfgr" value='' onKeyPress="pdtauto();" onChange="split_company(this.value);"></td>
			<td width="4%" align="left"><font color="#009900">(For Companywise)</font></td>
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
			<th width="26%" align="center" class="tdtr1s">Manufacturer</th>
			<th width="11%" align="center" class="tdtr1s">Type</th>
			<th width="11%" align="center" class="tdtr1s">Batch</th>
			<th width="11%" align="center" class="tdtr1s">Box Quantity</th>
			<th width="11%" align="center" class="tdtr1s">Quantity</th>
			<th width="3%" bgcolor="#FFFFFF"></th>
		</tr>
		<tr>
		<?php
		//echo $sup_index;
		?>
			<input type="hidden" name="txt_hid_id1" id="txt_hid_id1" value="">
			<td align="center" nowrap="nowrap"><input type="text" name="txt_product1" id="txt_product1" value="" class="txtboxlarge1" onKeyPress="return pdtautocomplete(1,this.value);" onKeyUp="return autosearch(1,event);" onChange="split_supplier(this.value,1);load_pdt_details('Pdt_details',1,this.value);">
			<input type="hidden" name="txt_product_code1" id="txt_product_code1" value="" class="txtboxlarge1" readonly="readonly">
			<input type="hidden" name="txt_index1" id="txt_index1" value="" class="txtboxlarge1" readonly="readonly">
			<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(1);" title="Search" style=" cursor:pointer; "></td>
			<td align="center"><input type="text" name="txt_mfg1" id="txt_mfg1" value="" class="txtboxlarge1" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_type1" id="txt_type1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch1" id="txt_batch1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_bx_qty1" id="txt_bx_qty1" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_qty1" id="txt_qty1" value="" class="txtboxavrg" maxlength="10" onChange="ajaxqtycheck(1);" onKeyPress="return numeric(event);"></td>
			<td align="center"><input type="hidden" name="txt_ord_qty1" id="txt_ord_qty1" value="" class="txtboxavrg" maxlength="10" > </td>
			<td align="center"><img src="../images/add.png" id="habitaddbtn" name="habitaddbtn" onClick="addmoreproduct();"/></td>
			<td width="78"><img src="../images/del.png" id="habitclear" name="habitclear"  onclick="clearproduct1();"/></td>
		</tr>
		<?php
		for($im=2;$im<=200;$im++)
		{
		?>
		<tr id="<?php echo 'added'.$im;?>" style="display:none ">
		<input type="hidden" name="txt_hid_id<?php echo $im ?>" id="txt_hid_id<?php echo $im ?>" value="">
			<td align="center" nowrap="nowrap">
			<input type="text" name="txt_product<?php echo $im ?>" id="txt_product<?php echo $im ?>" value="" class="txtboxlarge1" onKeyPress="return pdtautocomplete('<?php echo $im ?>',this.value);" onKeyUp="return autosearch('<?php echo $im ?>',event);" onChange="split_supplier(this.value,'<?php echo $im ?>');load_pdt_details('Pdt_details','<?php echo $im ?>',this.value);">
			<input type="hidden" name="txt_product_code<?php echo $im ?>" id="txt_product_code<?php echo $im ?>" value="" class="txtboxlarge1" readonly="readonly">
			<input type="hidden" name="txt_index<?php echo $im ?>" id="txt_index<?php echo $im ?>" value="" class="txtboxlarge1" readonly="readonly">
			<img src="../images/search.png" width="20" height="20" name="btn_search" id="btn_search1"  onClick="return search_action(<?php echo $im ?>);" title="Search" style=" cursor:pointer; "></td>
			<td align="center"><input type="text" name="txt_mfg<?php echo $im ?>" id="txt_mfg<?php echo $im ?>" value="" class="txtboxlarge1" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_type<?php echo $im ?>" id="txt_type<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_batch<?php echo $im ?>" id="txt_batch<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly" ></td>
			<td align="center"><input type="text" name="txt_bx_qty<?php echo $im ?>" id="txt_bx_qty<?php echo $im ?>" value="" class="txtboxavrg" readonly="readonly"></td>
			<td align="center"><input type="text" name="txt_qty<?php echo $im ?>" id="txt_qty<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10" onKeyPress="return numeric(event);" onChange="ajaxqtycheck(<?php echo $im ?>);"></td>
			<td align="center"><input type="hidden" name="txt_ord_qty<?php echo $im ?>" id="txt_ord_qty<?php echo $im ?>" value="" class="txtboxavrg" maxlength="10"></td>
			<td align="center"><img src="../images/del.png" id="habitdel" name="habitdel"  onclick="delproduct(<?php echo $im;?>)"/></td>
		</tr>
		<?php
		}
		?>
		</table>
        <p>&nbsp;</p>
		<label class="fontlabel">Enter Password</label>
		<input type="password" name="passwrd" id="passwrd" value="" class="txtboxlarge1" maxlength="20" >
		</fieldset></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			
			<td align="center"><input type="submit" name="butn_appruv" id="butn_appruv" class="button1m" value="Approve" onClick="return fullvalid(this.id);" style="display:none; "> 
              <input type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);"  <?php if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>			
              <input type="button" name="butn_print_off" id="butn_print_off" class="button1m" value="Print" onClick="return goaction_office();" style="display:none;">
			<input type="button" name="butn_word_off" id="butn_word_off" class="button1m" value="Word" onClick="return goaction_word();" style="display:none;">
			<input type="button" name="butn_print_apprv" id="butn_print_apprv" class="button1m" value="Order Print" onClick="return goaction_approv();" style="display:none;"> 
			<input type="button" name="butn_word_apprv" id="butn_word_apprv" class="button1m" value="Order word" onClick="return goaction_approv_word();" style="display:none;">			
			<input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="1%" align="left"></td>
			<td width="1%">&nbsp;</td>
			
			
		</tr>
	  </table>
		<table width="93%" align="center">
		<tr>
		<td>
		<table id="counter_order_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th align="left">Indent Number</th>
		<th align="left">Date</th>
		<th align="left">Status</th>
		<th align="left">Approve Status</th>
		<th align="left">User</th>
		<th align="left">Created Time</th>
		<th align="left">Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th align="left">Indent Number</th>
		<th align="left">Date</th>
		<th align="left">Status</th>
		<th align="left">Approve Status</th>
		<th align="left">User</th>
		<th align="left">Created Time</th>
		<th align="left">Edit</th>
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
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 5 }],
					"sAjaxSource": "counter_order_grid.php"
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