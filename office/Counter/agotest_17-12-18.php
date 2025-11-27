<?php
    //$start = microtime(true);
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	include("../Godown/counter_issue_auto_ajax.js");
	include("../Godown/mcpmscounter_qty.js");
	include("../Counter/edit_color_change.js");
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
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_cntrissue'];
	$_SESSION['pster_cntrissue']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	//$flagfunc=0;
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,3);//update 
	$delfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,4);//delete
	$approvfunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,5);//approve
	$issue_id=getnextcounterISSUE($conn);
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;

	
			if(isset($_POST['butn_save']))
			{
				$chkQRY=pg_query($conn,"select * from counter.counter_order_m where autopostatus=1 and app_status='3' and 
				corder_date between '2018-07-01' and '2018-07-31'
				and delete_flag is null order by corder_id desc");
				while($row=pg_fetch_object($chkQRY))
				{
					$corder_index=$row->corder_index;
					$corder_id=$row->corder_id;
					//$receipt_index=getAfield($conn,"creceipt_index","counter.counter_receipt_m","where corder_id='$corder_id'");
					$corder_date=getdisplaydate($row->corder_date);
					$new_corderid=$corder_id.' '.$corder_date;
					
					
					$chkQRY1=pg_query($conn,"select count(product_index)  as product_count from counter.counter_order_d where corder_index='$corder_index' and product_index not in (select product_index from godown.counter_issue_d where issue_index in 
					(select issue_index from godown.counter_issue_m   where  corder_index='$corder_index' ))");
					
					while($rows=pg_fetch_object($chkQRY1))
					{
					 $product_count=$rows->product_count;
						if($product_count>0)
						{
							echo "<br>==".$corder_id."==".$corder_date;
							
							$update3=UpdateQry($conn,"counter.counter_order_m","delete_flag=1","where corder_index=$corder_index");
							
							$chkQRY2=pg_query($conn,"select product_index,
							case when product_index is not null then (select description from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as product,
							case when product_index is not null then (select ptype from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as ptype,
							case when product_index is not null then (select comp_id from parameter.product_m  where product_index=counter.counter_order_d.product_index) end as comp_id,
							qty_ordered,corder_index, batch from counter.counter_order_d where  corder_index='$corder_index' and product_index not in
							(select product_index from godown.counter_issue_d where issue_index in  (select issue_index from godown.counter_issue_m where corder_index='$corder_index' ) )order by product");
							
							while($row2=pg_fetch_object($chkQRY2))
							{
							$product_index=$row2->product_index;
							$product_desc=$row2->product;
							$product_type=$row2->ptype;
							echo "<br>****************************************";
							echo "<br>==".$product_index;
							echo "<br>****************************************";
							$delete_time=date("Y-m-d h:i:s");
							$remarks="Deleted By Admin";
							$update4=UpdateQry($conn,"counter.counter_order_d","autopostatus=0,delete_flag=1, delete_date='$delete_time', 
							delete_userid=$CurUsId, delete_remarks='$remarks'","where product_index=$product_index and corder_index=$corder_index");
							}
						}
					}
				}
				/*$counter_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index='$counter_index'" );
				$corder_id=getAfield($conn,"corder_id","counter.counter_order_m","where corder_index='$corder_index'" );
				$fields=" issue_id, issue_date, counter_index, counter_id, 
				corder_index, corder_id, status, userid,app_status";
				$values="'$issue_id', '$issue_date', '$counter_index', '$counter_id', 
				'$corder_index', '$corder_id', '$status', '$userid','$app_status'";
				pg_query($conn,$beg_wrk);
				$main_insr= InsertQry($conn,"godown.counter_issue_m",$fields,$values);*/
				
			}
			
?>
<html>
<head>
	<title>Govt.Medical College Hospital</title>
	<link rel="stylesheet" href="../css/jquery.css">
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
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
	
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<script>
			function resetall()
			{
					//document.getElementById("cmb_mode").value=1;
					window.parent.location.href='counter_issue_auto.php';
			}
			function fullcheck()
			{
			var prod_num=document.getElementById('product_num').value;
			prod_num_arr=prod_num.split('~');
			prod_num_arr[0]=1;
			len=prod_num_arr.length;
			var issue_tot=0;
			var newval=document.getElementById('pdtindex').value; 
			var spltvalue=newval.split('~');
				for(var i=1;i<=len;i++)
				{
				var product_index=document.getElementById("txt_product_code"+i).value;  
				
					if(spltvalue==product_index) 
					{
					
					var issue_qty=document.getElementById("txt_issu_qty"+i).value; 
					issue_tot=parseInt(issue_tot)+parseInt(issue_qty);  
					var ord_qty=document.getElementById("txt_ord_qty"+i).value; 
						
					}
									
				}
				if(ord_qty < issue_tot)
					{
					alert("Please check!!Issue quantity is greater than ordered quantity");
					return false;
					}
					else
					return true;
			}
			function fullvalid(btnid)
			{
					var prod_num=document.getElementById('product_num').value;
					
					var flag=0;
			//var pflag=0;
			if(prod_num)
			{
				var sp_vlu=prod_num.split('~')
				var len=sp_vlu.length;
				
				for(var l=1;l<len;l++)
				{
				  var valuel=sp_vlu[l];
				  
				//chk_vlu=document.getElementById('txt_issu_qty'+valuel).value;
					//alert(chk_vlu);
					
					/*if(pdct=="" || !pdct)
					{
						flag=1;
					}*/
					
					
					if(document.getElementById("txt_product"+valuel).value==0)
					{
					alert("Please Select Product");
					document.getElementById("txt_product"+valuel).focus();
					return false;
					}
					else
					if(!document.getElementById("txt_issu_qty"+valuel).value)
					{
					alert("Please Enter No.Of Boxes");
					document.getElementById("txt_issu_qty"+valuel).focus();
					return false;
					}
					else
					if(document.getElementById("txt_issu_qty"+valuel).value==0)
					{
					alert("Please Enter No.Of Boxes");
					document.getElementById("txt_issu_qty"+valuel).focus();
					return false;
					}
					else
					if(!document.getElementById("txt_expiry"+valuel).value)
					{
					alert("Please Enter Expiry");
					document.getElementById("txt_expiry"+valuel).focus();
					return false;
					}
					else
					if(!document.getElementById("txt_sr"+valuel).value)
					{
					alert("Please Enter SR");
					document.getElementById("txt_sr"+valuel).focus();
					return false;
					}
					else
					if(flag==1)
					{
					//alert("Please Enter All No.Of Boxes");
					alert("Please Correctly Input  All Fields");
					return false;
					}
					
				}
			}
					
					
					if(document.getElementById('cmb_counter').value==0)
					{
							alert('Please Select a counter');
							document.getElementById('cmb_counter').focus();
							return false;
					}
					else if(document.getElementById('cmb_order').value==0)
					{
							alert('Please Select a Order');
							document.getElementById('cmb_order').focus();
							return false;
					}
					else if(!document.getElementById('txt_issue_date').value.trim())
					{
							alert('Please Enter A Issue Date');
							document.getElementById('txt_issue_date').focus();
							return false;
					}
					/*else
					if(document.getElementById("txt_product1").value==0)
					{
					alert("Please Select Atleast One Product");
					document.getElementById("txt_product1").focus();
					return false;
					}
					else
					if(!document.getElementById("txt_issu_qty1").value)
					{
					alert("Please Enter No.Of Boxes");
					document.getElementById("txt_issu_qty1").focus();
					return false;
					}
					else
					if(document.getElementById("txt_issu_qty1").value==0)
					{
					alert("Please Enter No.Of Boxes");
					document.getElementById("txt_issu_qty1").focus();
					return false;
					}
					else
					if(!document.getElementById("txt_expiry1").value)
					{
					alert("Please Enter Expiry");
					document.getElementById("txt_expiry1").focus();
					return false;
					}
					else
					if(!document.getElementById("txt_sr1").value)
					{
					alert("Please Enter SR");
					document.getElementById("txt_sr1").focus();
					return false;
					}*/
					else
					if(flag==1)
					{
					//alert("Please Enter All No.Of Boxes");
					alert("Please Correctly Input  All Fields");
					return false;
					}
					/*else
					{
							//alert(prod_num);
							
							prod_arr=prod_num.split('~');
							var len=prod_arr.length;
							//if(!len)len=1;
							// prod_arr[0]=1;
							//alert(prod_arr[0]);
							var product_details = false;
							for(i=1;i<len;i++)
							{
									 if(document.getElementById('txt_issu_qty'+prod_arr[i]).value.trim() )
									{
											product_details = true;
											if(!document.getElementById('txt_product'+prod_arr[i]).value.trim())
											{
													alert("Please Choose a product");
													document.getElementById('txt_product'+prod_arr[i]).focus();
													return false	;
											}
											else if(!document.getElementById('txt_sr'+prod_arr[i]).value.trim())
											{
													alert("Please Choose Available Product from the corresponding search Button");
													document.getElementById('txt_product'+prod_arr[i]).focus();
													return false;
											}
									}
									
							}
							if(product_details == false)
							{
									alert("Please enter atleast one product details for Issue the data");
									return false
							}
							
					}*/
			
			
					var times=document.getElementById("product_num").value
					if(times)
					{
					 var sp_vlu=times.split('~')
					 //alert (sp_vlu);
					var len=sp_vlu.length;
					}
					var myuid = new Array();
					var mybatchid = new Array();
					if(!len)len=1;
					
					//alert("len"+len);
						
				for(var i=1; i<=350; i++) 
				{
				//alert("iiiiiiiiiiiiiiiiiiiiiiiiiii"+i);
					if(document.getElementById('txt_product_code'+i).value && document.getElementById('txt_batch'+i).value)
					{
						myuid[i]=document.getElementById('txt_product_code'+i).value;
						mybatchid[i]=document.getElementById('txt_batch'+i).value;
						
						
						for(var k=1;k<i;k++)
						{
							//alert("Inside i="+i);
							//alert("Inside k="+k);
								if(document.getElementById('txt_product_code'+k).value  && document.getElementById('txt_batch'+k).value)
								{
								var uids=document.getElementById('txt_product_code'+k).value;
								var bids=document.getElementById('txt_batch'+k).value;
								var productStr=document.getElementById('txt_product'+valuel).value;
								
								
								if( myuid[i]==uids && mybatchid[i]==bids )
								{
								alert('Sorry'    +" "+   productStr   +' Product Repeated.');
									return false;
								}
								
								
								 }				
				
				}
				}
				}
					
					
					
					
					
					
					
					
						
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
		/*var times=document.getElementById("product_num").value;
					//alert("times="+times);

					if(times)
					{
					 var sp_vlu=times.split('~')
					 alert (sp_vlu);
					var len=sp_vlu.length;
					}
					
			var myuid = new Array();
			var mybatchid = new Array();
			
	var times=document.getElementById("product_num").value;
	var sp_vluArray=times.split('~')
	var lenofArray=sp_vluArray.length;
	
	
	

	if(!len)len=1;
	alert("count="+len);
	for(var i=1; i<=len; i++) 
	{
	//alert(sp_vlu[i]);
	    var newval=i-1;
		alert("newval"+newval);
	    var Orgvaluel=sp_vluArray[newval];
		alert("Orgvaluel"+Orgvaluel);
		
		if(i>0)
		 var valuel=Orgvaluel;
		else var valuel=i;
		
		
		if(document.getElementById('txt_product_code'+valuel).value && document.getElementById('txt_batch'+valuel).value) {
		alert(document.getElementById('txt_prod_code'+valuel).value);
		myuid[i]=document.getElementById('txt_product_code'+valuel).value;
		mybatchid[i]=document.getElementById('txt_batch'+valuel).value;
		alert("i==="+i)
			for(var k=1;k<i;k++)
			{
				alert("Inside k="+k);
				if(document.getElementById('txt_product_code'+valuel).value  && document.getElementById('txt_batch'+valuel).value)
				{
					var uids=document.getElementById('txt_product_code'+valuel).value;
					var bids=document.getElementById('txt_batch'+valuel).value;
					var productStr=document.getElementById('txt_product'+valuel).value;
					var uidarr=myuid[k];
					var bidarr=mybatchid[k];
					uids=uids.trim();uidarr=uidarr.trim();
					bids=bids.trim();bidarr=bidarr.trim();
					alert(uids+"    "+ uidarr);
						if(uids==uidarr && (bids==bidarr))
						{
						alert(uids+" In   "+ uidarr);
						alert(bids+" In   "+ bidarr);
						
						alert('Sorry'    +" "+   productStr   +' Product Repeated.');
						return false;
						}
						//return false;
				}
			
		   }
		}
		}*/
		
		
		
		
		
		
		
		
		
		
		
		
		
					
					var reslt=fullcheck();
					if(reslt==true)
					{
					 var btnvalue=document.getElementById(btnid).value;
					//alert(btnvalue);
					if(btnvalue=='Save')
					var r=confirm("Do you want to Save ..?");
					else if(btnvalue=='Update')
					var r=confirm("Do you want to Update ..?");
					else if(btnvalue=='Approve')
					var r=confirm("Do you want to Approve ..?");
					if (r==true)
					return true;
					else
					return false;
					
					}
					//return true;
					else
					return false;
					
					
					
					
					//return true;
			}
			function addmoreproduct()
			{
			    document.getElementById("issue_qty_box").innerHTML="";
				var times=document.getElementById("product_num").value;
				
				if(times=="")
				{
					timesdis=1;
					
				}
				else
				{
					var sp_vlu=times.split('~')
					var len=sp_vlu.length;
					var vlaid=sp_vlu[len-1];
					timesdis=parseInt(vlaid);
					timesdis=timesdis+1;
					
				}
				document.getElementById("txt_product"+timesdis).value="";
				document.getElementById("txt_product_code"+timesdis).value="";
				document.getElementById("txt_type"+timesdis).value="";
				document.getElementById("txt_mfg"+timesdis).value="";
				document.getElementById("txt_ord_qty"+timesdis).value="";
				document.getElementById("txt_batch"+timesdis).value="";
				document.getElementById("txt_expiry"+timesdis).value="";
				document.getElementById("txt_sr"+timesdis).value="";
				document.getElementById("txt_issu_qty"+timesdis).value="";
				var product_prev=timesdis-1;
				//alert(times);
				if(!document.getElementById("txt_product"+product_prev).value)
				{
					alert("Please Select Product");
					document.getElementById("txt_product"+product_prev).focus();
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
		{//alert(im);
		    document.getElementById("issue_qty_box").innerHTML="";
			var times=document.getElementById("product_num").value;
			var sp_vlu=times.split('~')
			//alert(sp_vlu);
			var len=sp_vlu.length;
			var dispvl="";
			
			for(var j=0;j<=len-1;j++)
			{  //alert(sp_vlu[j]);
				if(sp_vlu[j]==im)
				{ //alert("haiiiiiiiiiiiiiiiiii");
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
			// grant_amt_cal();
		}
			
			
			function clear_row(im)
			{
			document.getElementById('txt_product'+im).value="";
			document.getElementById("txt_product_code"+im).value="";
			document.getElementById("txt_type"+im).value="";
			document.getElementById("txt_mfg"+im).value="";
			document.getElementById("txt_ord_qty"+im).value="";
			document.getElementById("txt_batch"+im).value="";
			document.getElementById("txt_expiry"+im).value="";
			document.getElementById("txt_sr"+im).value="";
			document.getElementById("txt_issu_qty"+im).value="";
			document.getElementById("txt_avail_stock"+im).value="";
			document.getElementById("txt_cstock"+im).value="";
			document.getElementById("already_issue_qty_box").innerHTML="";
			
			}
			function clearproduct()
			{
			document.getElementById('txt_product1').value="";
			document.getElementById("txt_product_code1").value="";
			document.getElementById("txt_type1").value="";
			document.getElementById("txt_mfg1").value="";
			document.getElementById("txt_ord_qty1").value="";
			document.getElementById("txt_batch1").value="";
			document.getElementById("txt_expiry1").value="";
			document.getElementById("txt_sr1").value="";
			document.getElementById("txt_issu_qty1").value="";
			document.getElementById("txt_avail_stock1").value="";
			document.getElementById("txt_cstock1").value="";
			 document.getElementById("already_issue_qty_box").innerHTML="";
			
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
			
			function submitform()
			{
					document.getElementById('loading').style.display="";
					document.getElementById("frm").submit();
			}
			function search_action(row_id)
			{
					
					order_qty=document.getElementById('txt_ord_qty'+row_id).value.trim();
					prod_index=document.getElementById('txt_product_code'+row_id).value.trim();
					counter_id=document.getElementById('cmb_counter').value.trim();
					order_no=document.getElementById('cmb_order').value.trim(); 
					if(counter_id==0)
					{
					alert("Please select Order number");
					return false;
					}
					if(!prod_index)
					{
							//alert("There are no products in this Order ");
							//return false;
					window.open("search_product_disall_auto.php?row_id="+ row_id+"&order_no="+order_no+"&counter_index="+counter_id,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
					}
					
					else
					window.open("search_product_dis.php?row_id="+ row_id+"&order_qty="+order_qty+"&prod_index="+prod_index +"&counter_index="+counter_id,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
			}
			function go_print()
			{
					var issue_index=document.getElementById("txt_issue_index").value;
					if(issue_index)
					window.open ('counter_issue_pdf.php?issue_index='+issue_index);
			}
			function quantity_cmp(id,val)
			{
			var stock=document.getElementById('txt_avail_stock'+id).value; 
			var ord_qty=document.getElementById('txt_ord_qty'+id).value; 
			var issue_qty=document.getElementById('txt_issu_qty'+id).value;
				if(parseInt(issue_qty) > parseInt(ord_qty))
				{
					alert("issue quantity is greater than ordered quantity");
					document.getElementById('txt_issu_qty'+id).value="";
					return false;
					/*if(parseInt(issue_qty) > parseInt(stock))
					{

					alert("Insufficient stock.Available stock is"+stock);
					document.getElementById('txt_issu_qty'+id).value="";
					return false;
					}
					else if(parseInt(issue_qty) < parseInt(stock))
					return true;*/
				}
				
						
				else
				{
					if(parseInt(issue_qty) > parseInt(stock))
					{
					alert("Insufficient stock.Available stock is"+stock);
					document.getElementById('txt_issu_qty'+id).value="";
					return false;
					}
					else if(parseInt(issue_qty) < parseInt(stock))
					return true;
				}
			}
			/*function sameproductsqtycheck()
			{
			var prodstr=document.getElementById('product_num').value; 
			mystring  = prodstr.split("~");
			var prodcount=mystring.length; 
			alert("hi"+prodcount);
			}*/
			/*function check_avail_stock(id,val)
			{
			var stock=document.getElementById('txt_avail_stock'+id).value;
			var ord_qty=document.getElementById('txt_ord_qty'+id).value;
			var issue_qty=document.getElementById('txt_issu_qty'+id).value;
			if(issue_qty>=stock)
			{
			alert("Insufficient stock.Available stock is"+stock);
			document.getElementById('txt_issu_qty'+id).value="";
			return false;
			}
			else
			return true;
			}*/
	
	 function supautocomplete()
	     {//alert("aaa");
				  
				  $(function()
				   {
					 $( "#txt_value" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (
						"searchsupl_man.php",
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
		//document.getElementById("txt_value").value=split_value[1];
		//alert(val0);  alert(val1);
		}		
function pdtautocomplete1(val)
{ 
		  $(document).ready(function(){  
		  $("#p").autocomplete({
		
			   source: 'counterissue_prdctautocomp.php', // The source of the AJAX results
				minLength: 1, // The minimum amount of characters that must be typed before the autocomplete is triggered
				focus: function( event, ui ) { 
				
				// What happens when an autocomplete result is focused on
					$("#p").val( ui.item.value );
					return false;
			  },
			  select: function ( event, ui ) { // What happens when an autocomplete result is selected
				  $("#p").val( ui.item.value );
				  $('#pcode').val( ui.item.id );
			  }
		  });
		});
	if(document.getElementById("p").value=="")
	{
	document.getElementById("p").value="";
	document.getElementById("pcode").value="";
	}
	//clear_row(val);
}


$(document).keypress(function(k)
						{
							document.getElementById("issue_qty_box").innerHTML="";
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
								document.getElementById("product_sel"+timesdis).focus();
								return false;
								}
								else
								{
								document.getElementById("butn_save").focus();
								return true;
								}
								}
							
						});


	</script>
	
	
</head>
<body>
	<?php MasterPageHeader("../");?>
	
	
		
			<form name="form1" method="post" action="">
			<table width="90%" align="center">
			<tr><td>
			<tr>
			<td width="17%">&nbsp;</td>
			<td width="1%"></td>
			<td width="38%" align="right"><input type="submit" name="butn_save" id="butn_save" value="Save" onClick=""  >
			</td>
			<td width="39%" align="left"><input type="submit" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();"></td>
			<td width="4%">&nbsp;</td>
			<td width="1%"></td>
			
			</tr>
			
			</td></tr>
			</table>
			</form>
	
</body>
</html>
<?php 
function getnextcounterISSUE($conn)
	{
		
		$issue_id=getAfield($conn,"issue_id","godown.counter_issue_m","order by to_number(issue_id,'9999999999999999999999999') desc limit 1");
		$id=explode("/", $issue_id);
		
		$nxtid=$id[1]+1;
		
		$nxt_isu_id='ISU/'.$nxtid;
		
		return($nxt_isu_id);
	}
//echo 	$time_elapsed_secs = microtime(true) - $start;?>