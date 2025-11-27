<?php
 if(!isset($_SESSION))  session_start();
 include("../Functions/commonfns.php");
 include("../js/snccjsfns.js");
 include("../System/headermaster.php");
 include("../Accounts/mcpmscheque.js");
 //include("../Accounts/cheque_ajax.js");
 include("../Accounts/mcpmsajaxaccounts.js");
//echo"test=".$_SERVER["PHP_SELF"];
  $conn=dbconnect();
  $curnt_date=date('d/m/Y');
  $today = date("Y-m-d H:i:s");
  $cur_userid=getCurUserId();
  //To get next employee id 
 /*************************************************************************/
 function getnextrefid($conn)
	{
	
	$counter_id=getAfield($conn,"refno","accounts.cheque_m","order by to_number(refno,'9999999999999999999999999') desc limit 1");
	$id=explode("/", $counter_id);
	$nxtid=$id[1]+1;
	$nxt_isu_id='PAY/'.$nxtid;
	return($nxt_isu_id);
	}
	
$nextid=getnextrefid($conn);
/********************************************/
   if($_SERVER["REQUEST_METHOD"]=="POST")
   {
	$beg_wrk="BEGIN WORK";
	$ret_wrk="ROLLBACK WORK";
	$com_wrk="COMMIT WORK";
 /*************************************************************************/
	
	$ref_no=isset($_POST["ref_num"]) && $_POST["ref_num"] ? test_input($_POST["ref_num"]) : '0';
	
	$issue_date=isset($_POST['iss_date']) && trim($_POST['iss_date'] )? $_POST['iss_date'] :$curnt_date; 
	
	if($issue_date) $issue_date=getdbdate($issue_date);
	
	$sup_id=isset($_POST["supplier"]) && $_POST["supplier"] ? test_input($_POST["supplier"]) : '0';
	
	$type=isset($_POST["sel_type"]) && $_POST["sel_type"] ? test_input($_POST["sel_type"]) : '0';
	
	$chqnmbr=isset($_POST["chq_nmbr"]) && $_POST["chq_nmbr"] ? test_input($_POST["chq_nmbr"]) : '0';
	
	$chequedate=isset($_POST["cheque_date"]) && $_POST["cheque_date"] ?($_POST["cheque_date"]) : '';
	if($chequedate) $chequedate=getdbdate($chequedate);
	
	$ddcomm=isset($_POST["dd_comm"]) && $_POST["dd_comm"] ? test_input($_POST["dd_comm"]) : '0';
	
	$bankname=isset($_POST["bank"]) && $_POST["bank"] ? test_input($_POST["bank"]) : '';
	
	$dd_num=isset($_POST["ddno"]) && $_POST["ddno"] ? test_input($_POST["ddno"]) : '0';
	
	$amount=isset($_POST["amnt_pay"]) && $_POST["amnt_pay"] ? test_input($_POST["amnt_pay"]) : '0';
	
	$clear=isset($_POST["CLEARANCE"]) && $_POST["CLEARANCE"] ? test_input($_POST["CLEARANCE"]) : '';
	if($clear) $clear=getdbdate($clear);
	$userid=$cur_userid;
	$error=0;
	/*************************************************************************/
	
	pg_query($conn,$beg_wrk);
	if(isset($_POST['butn_save']))
	{
		
	   $sup_index=getAfield($conn,"comp_index","parameter.company_m","where comp_id='$sup_id'");
	   //echo "<BR> ==========================".$sup_index;
		if($clear!="" && $chequedate!="")
		{
		  $chqstatus="Cleared";
	      $sql="INSERT INTO accounts.cheque_m(refno,issue_date,supplier_index,comp_id,bank,chq_no,amount,chq_date,status,dd_no,commission,userid,created,clearance_date)
			    VALUES ('$ref_no','$issue_date','$sup_index','$sup_id','$bankname','$chqnmbr','$amount','$chequedate','$chqstatus','$dd_num','$ddcomm','$userid','$today','$clear')";
       //echo "sql============1". $sql;
		}
		else if($clear!="" && $chequedate =="")
		{
		  $chqstatus="Cleared";
	      $sql="INSERT INTO accounts.cheque_m(refno,issue_date,supplier_index,comp_id,bank,chq_no,amount,status,dd_no,commission,userid,created,clearance_date)
			    VALUES ('$ref_no','$issue_date','$sup_index','$sup_id','$bankname','$chqnmbr','$amount','$chqstatus','$dd_num','$ddcomm','$userid','$today','$clear')";
       // echo "sql============2". $sql;
		}
		if($clear=="" && $chequedate !="")
		{
		  $chqstatus="Issued"; 
		 $sql="INSERT INTO accounts.cheque_m(refno,issue_date,supplier_index,comp_id,bank,chq_no,amount,chq_date,status,dd_no,commission,userid,created)
			 VALUES ('$ref_no','$issue_date','$sup_index','$sup_id','$bankname','$chqnmbr','$amount','$chequedate','$chqstatus','$dd_num','$ddcomm','$userid','$today')";
        
		}
		elseif($clear=="" && $chequedate =="")
		{    $chqstatus="Issued"; 
			 $sql="INSERT INTO accounts.cheque_m(refno,issue_date,supplier_index,comp_id,bank,chq_no,amount,status,dd_no,commission,userid,created)
			 VALUES ('$ref_no','$issue_date','$sup_index','$sup_id','$bankname','$chqnmbr','$amount','$chqstatus','$dd_num','$ddcomm','$userid','$today')";
		}
		//echo "sql============3". $sql;
	   $re=pg_query($conn,$sql);
	   if(!$re)
	   {
	        pg_query($conn,$ret_wrk);
			$error=1;
	   }
	   else
	   {
	        // $obj=pg_fetch_object($re);
        	 // $reindex=$obj->refno_index;
			  $reindex=getAfield($conn,"refno_index","accounts.cheque_m","where refno='$ref_no'");
			  // echo"reno=============".$reindex;
			 
			$update_ids=$_POST['txthiddenempid'];
			$update_idsarry=explode("~",$update_ids);
			$arrycount=count($update_idsarry);
			if($arrycount!='1')
			{
			for($i=0;$i<$arrycount;$i++)
			{
			  $invoicid=$update_idsarry[$i];
			if($invoicid!='')
			{
				$qry="select invoiceno,amount from godown.purchase_invoice_m where invoice_index=$invoicid";
				$qryrslt=pg_query($conn,$qry);
				$row=pg_fetch_object($qryrslt);
				$invno=$row->invoiceno;
				$amnt=$row->amount;
				
				$remarks=isset($_POST["txt_remarks$invoicid"]) && $_POST["txt_remarks$invoicid"] ? test_input($_POST["txt_remarks$invoicid"]) : '0';
				$paidamount=isset($_POST["txt_payamount$invoicid"]) && $_POST["txt_payamount$invoicid"] ? test_input($_POST["txt_payamount$invoicid"]) : '0';
				
				
				//$fields="refno_index, invoiceno,invoiceamount,paidamount,remarks,userid,created";
				//$values="'$refno_index','$invno','$amnt','$paidamount','$remarks','$userid','$today'";
				//$sq=InsertQry($conn,"accounts.cheque_d",$fields,$values);
				$sq="INSERT INTO accounts.cheque_d(refno_index,invoiceno,invoiceamount,paidamount,remarks,userid,created)
                     VALUES ($reindex,'$invno','$amnt','$paidamount','$remarks','$userid','$today')";
				 //echo"sql==================".$sq;
				 $res=pg_query($conn,$sq);
				if($res)
				{ 
				 $error=0;
				}
				else
				{
				  pg_query($conn,$ret_wrk);
				  $error=1;
				} //
			}//if($invoicid!='')
		  }//for($i=0;$i<$arrycount;$i++)
		 }//if($arrycount!='1')
		}
		
			
		if($error==0)
		{
				pg_query($conn,$com_wrk);
				//print("<script>alert('Cheque Details Added Sucessfully');
				/* window.parent.location.href='cheque.php';<!--</script>//");-->*/
				print("<script>alert('Cheque Details Added Sucessfully');</script>");
		}
		else
		{
			print("<script>alert('Operation Failed'); </script>");	
		}
				
				
		}//if(isset($_POST['butn_save']) && $_POST['butn_save']=="Save"   )
		 pg_query($conn,$com_wrk);
		/********************************************************************************/
		pg_query($conn,$beg_wrk);
        if(isset($_POST['butn_update']))
		{
			$sup_index=getAfield($conn,"comp_index","parameter.company_m","where comp_id='$sup_id'");
			$reindex=isset($_POST["txt_refno_index"]) && $_POST["txt_refno_index"] ? test_input($_POST["txt_refno_index"]) : '0';

		     
				    $FieldValList=" refno='$ref_no',issue_date='$issue_date',comp_id='$sup_id',supplier_index='$sup_index',chq_no='$chqnmbr', 
						    chq_date='$chequedate', commission='$ddcomm',
						    bank='$bankname', dd_no='$dd_num', remarks='$remarks',
						    amount='$amount',status='$chqstatus'";
						
						
						$msg_main=UpdateQry($conn,"accounts.cheque_m",$FieldValList,"WHERE refno_index='$reindex' ");
						
						if($msg_main)
						{
                                 
								 $update_ids=$_POST['txthidden'];
			                     $update_idsarry=explode("~",$update_ids);
			                     $arrycount=count($update_idsarry);
			                     if($arrycount!='1')
			                     {
									  for($i=0;$i<$arrycount;$i++)
									  {
										$invoicid=$update_idsarry[$i];
										 //echo"====================".$invoicid;
										 if($invoicid!='')
										 {
											$remarks=$_POST["txt_remarks$invoicid"] ;
											//echo "====================remarks=".$remarks;
											$paidamount=$_POST["txt_payamount$invoicid"] ;
											//echo "====================paidamount=".$paidamount;
						                     $inno= $_POST["txtinno"];
											 $inno=explode(",",$inno);
											 
											 $FieldValList="paidamount='$paidamount', remarks='$remarks', userid='$userid', created='$today' ";
										     $msql_main=UpdateQry($conn,"accounts.cheque_d",$FieldValList,"WHERE refno_index='$reindex' and invoiceno='$inno[$i]'");
											 
						                      if($msql_main)
						                       {
											      print("<script>alert('Cheque Details Updated Sucessfully'); window.parent.location.href='chequedetails.php';</script>");
											   }
											   else
											   {
											      pg_query($conn,$ret_wrk);
												  print("<script>alert('Operation Failed'); </script>");	
											   }
										}//if($invoicid!='')
									 }//for
									}//$arrycount!='1'
								 
						}
						else
						{
								pg_query($conn,$ret_wrk);
								print("<script>alert('Operation Failed'); </script>");	
						}
						
		}
		pg_query($conn,$com_wrk);
		/***************************************************************************/
		}
$sum=$_POST["tot_amount"]; 
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
<link type="text/css" rel="stylesheet" href="../css/default_style.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<style type="text/css">
<!--
.style25 {color: #000000}
.style27 {
	color: #000000;
	font-weight: bold;
}
-->
</style>
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	
	<script>
	$(function() {
		$( "#supplier" ).autocomplete({
		source: 'searchsupl_man.php',
		minLength: 1
		});
		
	});
	function pdtautocomplete(val,element)
		{ 
		var supp_id=document.frm.supplier.value;
		var func=document.getElementById("order_index").value;
		//alert("func..."+func);
		if(supp_id)
		{
		$(function() {
			
			$( "#product_sel1").autocomplete({
			//source: 'searchPdt_manInv.php?supplier_id='+supp_id,
			source: 'searchPdt_manInv.php?order_index='+func,
			minLength: 1
			});
		});
		}
		}
	function pdtautocompleteloop(row)
	{
	var supp_id=document.frm.supplier.value;
	var func=document.getElementById("order_index").value;
		//alert(supp_id);
		$(function() {
			
			$( "#product_sel"+row).autocomplete({
			source: 'searchPdt_manInv.php?order_index='+func,
			minLength: 1
			});
		});
	}
	function autosearch(val,kv)
	{
		//alert(' v = '+val+' kv '+kv.keyCode);
		//counter_index=document.getElementById('txt_counter_index').value.trim();
		var supp_id=document.frm.supplier.value;
		var func=document.getElementById("order_index").value;
		var i=0;
		if (kv.keyCode == 113) //alert("F2"); 
		{
		if(func)
		{
			window.open("purchase_pdt_search.php?row_id="+val+"&order_index="+func ,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
		}
		else
		alert("Please Choose Order Id!"); 
		}
		$(document).keypress(function(k)
		{
			
			//console.log(k.keyCode);			
				if (k.keyCode == 13) 
				addmoreproduct();
			
		});
		
	}
	function find_tot_qty(id)
	{
			pack_qty=qty=free_pack=replace_pack=0;
			 pack_qty=parseFloat(document.getElementById("txt_pack"+id).value.trim());
			 if(!pack_qty)
			 pack_qty=0;
			 qty=parseFloat(document.getElementById("txt_qty"+id).value.trim());
			 if(!qty)
			 qty=0;
			 free_pack=parseFloat(document.getElementById("txt_free_pack"+id).value.trim());
			 if(!free_pack)
			 free_pack=0;
			 replace_pack=parseFloat(document.getElementById("txt_replace"+id).value.trim());
			 if(!replace_pack)
			 replace_pack=0;
			 tot_qty=0;
			tot_qty=pack_qty * qty;
			tot_qty=tot_qty+(pack_qty*free_pack);
			tot_qty=tot_qty+(pack_qty*replace_pack);
			document.getElementById("txt_tot_qty"+id).value="";
			document.getElementById("txt_tot_qty"+id).value=tot_qty;
			find_tot_tax(id);
			tot_amt_cal(id);
	}
	function tax_Change(value)
	{
		for(i=1;i<=100;i++)
		{
			find_tot_tax(i);
		}
	}
	
	function find_tot_tax(id)
	{
			var cmb_tax=document.getElementById("cmb_tax").value.trim();
			mrp=supr=stax=tot_qty=crate=amount=0;
			mrp=parseFloat(document.getElementById("txt_mrp"+id).value.trim());
			if(!mrp)
			mrp=0;
			 supr=parseFloat(document.getElementById("txt_supr"+id).value.trim());
			 if(!supr)
			 supr=0;
			 stax=parseFloat(document.getElementById("txt_stax"+id).value.trim());
			 if(!stax)
			 stax=0;
			if(cmb_tax=="MRP")
			tot_qty=mrp*(stax/100);
			else if(cmb_tax=="SR")
			tot_qty=supr*(stax/100);
			
			//alert(tot_qty);
			document.getElementById("txt_atax_amt"+id).value=tot_qty.toFixed(2);
			ax=parseFloat(document.getElementById("txt_atax_amt"+id).value.trim());
			if(!ax)
			ax=0;
			crate=supr+ax;
			document.getElementById("txt_c_rate"+id).value=crate.toFixed(2);
			tot_amt_cal(id);
			
	}
	function cheque(s)
   { 

       var v=document.getElementById("sel_type").value;
//alert(v);
      /* document.getElementById("dtype_penid").value="";
	   document.getElementById("dtype_name").value="";*/	
   if(v==1)
	  { 
	        document.getElementById("cal2").style.display="";
			document.getElementById("cheqnumid").innerHTML='Cheque No';
			document.getElementById("cheqnumid").style.textAlign = "left";
			document.getElementById("text_cheq").style.display="";
			document.getElementById("ddnoid").style.display="none";
			document.getElementById("cheqdtid").innerHTML='Cheque Date';
			document.getElementById("cheqdtid").style.textAlign = "left";
			document.getElementById("cheqdt_textid").style.display="";
			document.getElementById("cheque_date").style.display="";
			document.getElementById("div_dd").style.display="none";
			document.getElementById("cheq").style.display="";
			document.getElementById("cheqdt").style.display="";	

		} 
 if(v==2)

	 { 
		
			document.getElementById("cal2").style.display="none";
			document.getElementById("cheqnumid").innerHTML='DD No';
			document.getElementById("cheqnumid").style.textAlign ="left";
			document.getElementById("text_cheq").style.display="none";
			document.getElementById("ddnoid").style.display="";
			document.getElementById("cheqdtid").innerHTML='DD Commission';
			document.getElementById("cheqdtid").style.textAlign = "left";
			document.getElementById("cheqdt_textid").style.display="none";
			document.getElementById("cheque_date").style.display="none";
			document.getElementById("div_dd").style.display="";
			document.getElementById("cheq").style.display="";
			document.getElementById("cheqdt").style.display="";
	 } 
}  

	function tot_amt_cal(id)
	{
		c_rate=qty=amt=0;
		qty=parseFloat(document.getElementById("txt_tot_qty"+id).value);
		if(!qty)
		qty=0;
		c_rate=parseFloat(document.getElementById("txt_c_rate"+id).value);
		if(!c_rate)
		c_rate=0;
		amt=qty*c_rate;
		document.getElementById("txt_amt"+id).value="";
		document.getElementById("txt_amt"+id).value=amt.toFixed(2);
		grant_amt_cal();
	}
	function grant_amt_cal()
	{
			grand_amt=0;
			var prod_num=document.getElementById('product_num').value;
			prod_num_arr=prod_num.split('~');
			//alert(prod_num_arr);
			prod_num_arr[0]=1;
			for(var i=0;i<prod_num_arr.length;i++)
			{
					
					ind_amt=parseFloat(document.getElementById("txt_amt"+prod_num_arr[i]).value);
					if(!ind_amt)
					ind_amt=0;
					grand_amt=grand_amt+ind_amt;
			}
			document.getElementById("txt_grand_tot_amt").value="";
			document.getElementById("txt_grand_tot_amt").value=grand_amt.toFixed(2);
			find_pay_amt();
			
	}
	function find_pay_amt()
	{
			adj_amt=grand_amt=grand_amt=pay=0;
			grand_amt=parseFloat(document.getElementById("txt_grand_tot_amt").value);
			if(!grand_amt)
			grand_amt=0;
			adj_amt=parseFloat(document.getElementById("txt_adj_amt").value);
			if(!adj_amt)
			adj_amt=0;
			pay=grand_amt-adj_amt;
			document.getElementById("txt_pay").value=pay.toFixed(2);
	}
	function chk_sr_rate(id)
	{
			var str_check=stringchknum(document.getElementById('txt_sr'+id));
			if(str_check==true)
			{
					sr=parseFloat(document.getElementById('txt_sr'+id).value.trim());
					mrp=parseFloat(document.getElementById("txt_mrp"+id).value.trim());
					supr=parseFloat(document.getElementById("txt_c_rate"+id).value.trim());
					if(mrp >= sr &&  sr >= supr)
					{
						return true;
					}
					else
					{
						document.getElementById('txt_sr'+id).value="";
						alert("Selling Rate must be less than mrp and greater than Supplier rate");
						document.getElementById('txt_sr'+id).focus();
						return false;
					}
			}
			else
			return false;
			
	}
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='chequedetails.php';
		}

		function fullvalid(btnid)
		{
			if(!document.getElementById("supplier").value.trim())
			{
				alert("Please Enter A Supplier");
				document.getElementById("supplier").focus();
				return false;
			}
		   /*else
		    if(document.getElementById("sel_type").value==1)
			{
					  if(!document.getElementById("chq_nmbr").value.trim())
					 {
						alert("Please select A Cheque Number");
						document.getElementById("chq_nmbr").focus();
						return false;
					 }
					 else if(document.getElementById("cheque_date").value==0)
					{
						alert("Please select A Cheque Date");
						document.getElementById("cheque_date").focus();
						return false;
					}
			}
	        else 
			if(document.getElementById("sel_type").value==2)
		    {
					if(document.getElementById("ddno").value==0)
					{
						alert("Please select A DD Number");
						document.getElementById("ddno").focus();
						return false;
					} 
					else if(document.getElementById("dd_comm").value==0)
					{
						alert("Please select A DD Commission");
						document.getElementById("dd_comm").focus();
						return false;
					}
	    	}*/
			 else
			 if(document.getElementById("bank").value==0)
			 {
				alert("Please Enter A Bank Name");
				document.getElementById("bank").focus();
				return false;
			 }
		     else 
			if(!document.getElementById("iss_date").value.trim())
			{
				alert("Please Enter A Issue Date");
				document.getElementById("iss_date").focus();
				return false;
			}
		   else 
		   { var payamount=document.getElementById("amnt_pay").value;
		     if(payamount==0)
			 {
			     alert("Please Enter the Amount");
				 document.getElementById("amnt_pay").focus();
				 return false;
			  }
			 else
			 {
				var  amount=document.getElementById("amount").value;
				
				var payamount=document.getElementById("amnt_pay").value;
				if(payamount!=amount)
				{
				   alert('please enter correct amount for amount payable');
				   document.getElementById("amnt_pay").focus();
				   return false;
				}
			}
		 }
			
			
			var proceed=confirm("Do you want Proceed");
		    if(proceed==true)
					{
							return true;
					}
					else
					return false;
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
			
			if(document.getElementById("product_sel"+product_prev).value==0  && document.getElementById("txt_product_name"+product_prev).value.trim() =="")
			{
				alert("Please Select Product");
				document.getElementById("product_sel"+product_prev).focus();
				return false;
				
			}
			else
			if(!document.getElementById("txt_batch"+product_prev).value.trim())
			{
				alert("Please Enter Batch No of Product");
				document.getElementById("txt_batch"+product_prev).focus();
				return false;
			}
			else
			if(!document.getElementById("txt_exp_date"+product_prev).value.trim())
			{
				alert("Please Enter Expiry date of Product");
				document.getElementById("txt_exp_date"+product_prev).focus();
				return false;
			}
			else
			{
						document.getElementById("product_sel"+product_prev).style.display="";
						//document.getElementById('txt_product_name'+product_prev).style.display=""; ////commented by mm for enabling product_sel
						
						//document.getElementById('txt_prod_code'+id).value=value;
				document.getElementById('added'+timesdis).style.display="";
				
				vlaid=times+'~'+timesdis;
				
				document.getElementById("product_num").value=vlaid;
			}
		}
		function delproduct(im)
		{
			var times=document.getElementById("product_num").value;
			var sp_vlu=times.split('~')
			var len=sp_vlu.length;
			var dispvl="";
			
			for(var j=0;j<=len-1;j++)
			{
				if(sp_vlu[j]==im)
				{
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
		function go_print()
			{
					var txt_invoice_index=document.getElementById("txt_invoice_index").value;
					if(txt_invoice_index)
					window.open ('counter_issue_pdf.php?invoice_index='+txt_invoice_index);
			}
		function chk_batch(cur_btch,id)
		{
			if(cur_btch && id)
			{
				var prdct=document.getElementById("product_sel"+id).value;
				if(prdct)
				{
					var flag=0;
					for(var i=1;i<id;i++)
					{
						var chk_prdct=document.getElementById("product_sel"+i).value;
						var chk_btch=document.getElementById("txt_batch"+i).value;
						if(chk_prdct==prdct && chk_btch==cur_btch)
						{
							flag=1;
							break;
						}
					}
					if(flag==1)
					{
						alert("The Product is alredyexisted with the same batch id");
						document.getElementById("txt_batch"+id).value="";
						document.getElementById("txt_batch"+id).focus();
					}
				}
			}
			
		}
		/***************************************************/
		function checkamount(amount)
		{
		     //alert(str);
			 var inno=document.getElementById("txthiddenempid").value;
			 var arr=inno.split('~');
			 var i=0;
			 var sum=0;
			 var len=arr.length;
			 //alert(len); 
		 	 for (var i =0; i < len-1; i++)
		  	 { 
		      tempVar=arr[i];
			  //alert(tempVar);
		      var pay_amt=document.getElementById('txt_payamount'+tempVar).value; if(!pay_amt)pay_amt=0;
			 // alert(pay_amt);
		      if(pay_amt >amount)
		      {
		         alert('Enter Payableamount less than Amount'); 
				 document.getElementById('txt_payamount'+tempVar).value="";
				 document.getElementById('txt_payamount'+tempVar).focus();
				  return false;
			   
		      }
		        else
				{//alert('hai');
				  
				    sum=parseInt(sum)+parseInt(pay_amt);
				    document.getElementById('txt_payamount'+tempVar).value=pay_amt;
				    document.getElementById("tot_amount").value=sum; 
			        document.getElementById("amount").value=sum;
				   //alert(sum);
			   }
			  
		     }  //end of for loop   
				  //alert (newDataArr[3]);
				 
		  
		}
		/*******************************************************************************/
		   function checkamount_edit(amount)
		{
		     //alert(str);
			 var inno=document.getElementById("txthidden").value;
			 var arr=inno.split('~');
			 var i=0;
			 var sum=0;
			 var len=arr.length;
			 //alert(len); 
		 	 for (var i =0; i < len-1; i++)
		  	 { 
		      tempVar=arr[i];
			  //alert(tempVar);
		      var pay_amt=document.getElementById('txt_payamount'+tempVar).value; if(!pay_amt)pay_amt=0;
			 // alert(pay_amt);
		      if(pay_amt >amount)
		      {
		         alert('Enter Payableamount less than Amount'); 
				 document.getElementById('txt_payamount'+tempVar).value="";
				 document.getElementById('txt_payamount'+tempVar).focus();
				  return false;
			   
		      }
		        else
				{//alert('hai');
				  
				    sum=parseInt(sum)+parseInt(pay_amt);
				    document.getElementById('txt_payamount'+tempVar).value=pay_amt;
				    document.getElementById("tot_amount").value=sum; 
			        document.getElementById("amount").value=sum;
				   //alert(sum);
			   }
			  
		     }  //end of for loop   
				  //alert (newDataArr[3]);
				 
		  
		}
		/*******************************************************************************/
function addempid(selchkval,id,element)
{
	//alert(selchkval+"==="+id+"============"+element);
	   
	var newhedval = "";
	var EachId
	var DataArr=Array();
	var extflag = false;
	var nwhidval = document.getElementById('txthiddenempid').value;
	var existflag = true;
	if(nwhidval)
	{
	   
		DataArr=nwhidval.split('~');
		var arrlen=DataArr.length;
		for(var j=0;j<=arrlen;j++)
		{
			EachId=DataArr[j];
			//alert(EachId);
			 //var txtamt=document.getElementById('txt_payamount'+EachId).value;
		    //alert(txtamt);
			if(EachId)
			{
			   
				if(parseInt(selchkval)!=parseInt(EachId))
				{ 
				    
					newhedval = newhedval+EachId+"~";
					loadOrder_details(selchkval,id,element);
					//document.getElementById('txt_payamount'+EachId).value=txtamt;
			    }
				else extflag = true;
			}
		}
		if(!extflag)
		{
			DataArr=nwhidval.split('~');
			var arrlen=DataArr.length;
			for(var j=0;j<=arrlen;j++)
			{
				EachId=DataArr[j];
				if(EachId)
				{
					if(parseInt(selchkval)==parseInt(EachId)) existflag = true;
					else existflag = false;
				}
			}
			if(!existflag) newhedval = newhedval+selchkval+"~";
		}
	}
	else 
	{
		newhedval = selchkval+"~";
		loadOrder_details(selchkval,id,element);
	}
	document.getElementById('txthiddenempid').value=newhedval;
	if(newhedval == "")
	{
	   document.getElementById("det").style.display="block";
	   document.getElementById('det'+selchkval).innerHTML="";
			
	}
	//alert(document.getElementById('txthiddenbankid').value);
}
		/*********************************************************************************/
	</script>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	</style>
	<style type="text/css"> 
	@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
	</style>
	<style type="text/css"> 
	@import url("../css/mcpmsstyle.css"); 
	.style26 {color: #FF0000}
    </style>
</head>
<body>
<?php
	MasterPageHeader("../");
	?>
	<br><br><br><br>
	<form id="frm" name="frm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" >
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
	
	<input type="hidden" name="txt_refno_index" id="txt_refno_index" value="">
	<input type="hidden" name="txtcurdate" id="txtcurdate" value="<?php  print($curnt_date);?>">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="txt_app_stat" id="txt_app_stat" value="">
	<input type="hidden" name="htttpresponse" id="htttpresponse" value="">
	
	<table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>CHEQUE ISSUE/CLEARANCE</b></td>
		</tr>
		<tr>
		<td colspan="4" >
		          <fieldset  class="fieldsetnew1" >
		        <table width="690" height="556" border="0" >
                  <tr>
                    <td colspan="9" ><legend>Cheque Details</legend>                        </td>
                  </tr>
                  <tr>
                    <td width="63" height="36" align="left"><label id="id1" align="left">
                      <div align="left"><span class="style25">Ref No</span> </span></div>
                    </label></td>
                    <td width="3">:</td>
                    <td><input type="text" name="ref_num" id="ref_num" value="<?php print($nextid); ?>" class="txtboxreadonly" maxlength="20" ></td>
                    
                    <td width="130" rowspan="5" >&nbsp;</td>
                    <td width="74" rowspan="5" ><strong>Invoice No</strong></td>
                    <td width="3" rowspan="5" > :</td>
                    <td width="176" rowspan="5" ><input name="hidden" type="hidden" id="order_count"/>
                    <div id="order_sel_box" style='
					height:200px;  
					width:120px;  
					display: block;
					padding: 8px 20px 5px 10px;
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;'> </div></td>  
                  </tr>
                  <tr>
                    <td height="36" align="left"><label id="id2" align="left">
                      <div align="left"><span class="style25">Supplier Id <span class="style26">*</span></span></div>
                    </label></td>
                    <td >:</td>
                    <td colspan="2" ><input type="text" name="supplier" id="supplier" class="txtbox"  o maxlength="20"  onBlur="loadOrder_product(this,'Load_Supplier');">
                    <input type="hidden" name="order_index" id="order_index" value=""></td>
                  </tr>
                  <tr>
                    <td height="26" align="left"><label id="id3" align="left">
                      <div align="left"><span class="style25">Type </span></div>
                    </label></td>
                    <td >:</td>
                    <td ><select name="sel_type" id="sel_type" onChange="cheque(sel_type)">
                    <!--  <option value="0">select</option>
                     --> <option value="1" <?php if($type==1) print("selected"); ?>>Cheque</option>
                      <option value="2" <?php if($type==2) print("selected"); ?>>DD</option>
                    </select></td>
                  </tr>
                  <tr> 
				    <td height="40" align="left"><label id="cheqnumid" style="color: black"align="left"><div align="left">Cheque No<span class="style26">*</span></div>
				    </label></td>
                    <td ><div id="cheq">:</div></td>
                    <td colspan="2" ><div id="text_cheq"><input type="text" name="chq_nmbr" id="chq_nmbr" class="txtbox"  maxlength="20"/></div>
					<div id="ddnoid" style="display:none"><input type="text" name="ddno" id="ddno" class="txtbox"  maxlength="20"/></div></td>
                  </tr>
                  <tr>
                    <td height="49" align="left"><label id="cheqdtid" style="color: black" align="left">
                    <div align="left">Cheque date<span class="style26">*</span></div>
                    </label></td>
                    <td ><div id="cheqdt">:</div></td>
                    <td colspan="2" ><div id="cheqdt_textid">
                      <input type="text" name="cheque_date" id="cheque_date" value="" onKeyPress="return false" onChange="checkDate(this),cmpdates(this,document.frm.txtcurdate.value);" class="txtbox"  maxlength="10"><img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
                      <script type="text/javascript">
				Calendar.setup({
				inputField : "cheque_date",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			</script></div>
			<div id="div_dd" style="display:none"><input type="text" name="dd_comm" id="dd_comm" class="txtbox"  onpaste="return false" onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id);" maxlength="10"/></div></td>
                  </tr>
				<tr>
                  <tr>
                    <td height="51" align="left">
                    
                      <label id="id4" align="left"><div align="left"><span class="style25">Bank Name</span><span class="mandatory">* </span></div></label>                   </td>
                    <td >:</td>
                    <td colspan="2" ><input type="text" name="bank" id="bank" class="txtbox"  maxlength="20"/></td>
                  </tr>
                  <tr>
                    <td height="35"  align="left"><label id="id5" align="left">
                      <div align="left"><span class="style25">Issue Date</span> <span class="mandatory">* </span></div>
                      </label>                    </td>
                    <td >:</td>
                    <td colspan="2" ><input type="text" name="iss_date" id="iss_date" value="<?php echo $curnt_date;?>" onChange="checkDate(this),cmpdates(this,document.frm.txtcurdate.value);" class="txtbox"  maxlength="10">
                      <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                      <script type="text/javascript">
				Calendar.setup({
				inputField : "iss_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				}); 
			          </script></td>
					 
                  </tr>
				  <tr> <td height="49" align="left"><label style="color: black" align="left">
                    <div align="left">Clearance Date</div>
                    </label></td>
                    <td ><div id="cheqdt">:</div></td>
                    <td colspan="2" >
                      <input type="text" name="CLEARANCE" id="CLEARANCE" value="" onKeyPress="return false" onChange="checkDate(this),cmpdates(this,document.frm.txtcurdate.value);" class="txtbox"  maxlength="10"><img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal3"/>
                      <script type="text/javascript">
				     Calendar.setup({
				     inputField : "CLEARANCE",
				     ifFormat : "%d/%m/%Y",
				     button : "cal3"
				    }); 
			</script>
			</td></tr>
                    <input type="hidden" name="tot_amount" id="tot_amount" value="0">	
                    <tr>
                    <td height="17" colspan="9"  align="left">
					<div id="det"  style=' height:200px;
					width:820px;  
					display: none;
					padding: 8px 20px 5px 10px;
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;'> 
                           <table width='100%' height='75' border='0' >
                              <tr width='10%' height='5' bgcolor='#DDDDDD'>
                              <td width="13%">Invoice No</td>
                              <td width="10.4%">LR No</td>
                              <td width="11%">Receipt Date</td>
                              <td width="10.9%">Invoice Date</td>
                              <td width="10.9%">Amount</td>
							  <td width="21.5%">Payable Amount</td>
                              <td width="35%">Remarks</td>
                            </tr>
                          </table>
					  </div>
					<div id="edit_det"  style=' height:200px;
					width:820px;  
					display: none;
					padding: 8px 20px 5px 10px;
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;'> 
                           <table width='100%' height='75' border='0' >
                              <tr width='10%' height='5' bgcolor='#DDDDDD'>
                              <td width="13%">Invoice No</td>
                              <td width="10.4%">LR No</td>
                              <td width="11%">Receipt Date</td>
                              <td width="10.9%">Invoice Date</td>
                              <td width="10.9%">Amount</td>
							  <td width="21.5%">Payable Amount</td>
                              <td width="35%">Remarks</td>
                            </tr>
                          </table>
					  <div id="edit"></div></div>
					  
					  </td>
                    </tr>
                    <tr bordercolor="#F0F0F0">
                      <td height="62"  align="left">&nbsp;</td>
                      <td  align="left">&nbsp;</td>
                      <td colspan="2"  align="left">&nbsp;</td>
                      <td  align="left"><strong>Amount.</strong></td>
                      <td  align="left">:</td>
                      <td  align="left"><input name="amount" type="text" class="readonly" readonly="yes" id="amount" onKeyPress="return numeric(event);" onpaste="return false"></td>
                      <td width="1"  align="left">&nbsp;</td>
                      <td width="34"  align="left">&nbsp;</td>
                  </tr>
                    <tr>
                      <td height="54"  align="left"></td>
                      <td  align="left">&nbsp;</td>
                      <td width="126"  align="left"><input type="hidden" name="order_no" id="order_no">
					  <input type="hidden" name="txthiddenempid" id="txthiddenempid"/>
					  <input type="hidden" name="txthidden" id="txthidden"/>
					  <input type="hidden" name="txtinno" id="txtinno"/>
					  <input type="hidden" name="txtinamount" id="txtinamount"/>
					  <input type="hidden" name="txtstring" id="txtstring"/>
					  <input type="hidden" name="txtremark" id="txtremark"/>
					  <input type="hidden" name="txtregid" id="txtregid"/>
					  
					  
					  </td>
                      <td width="130"  align="left"></td>
                      <td  align="left"><strong>Amount payable</strong></td>
                      <td  align="left">:</td>
                      <td  align="left"><input type="text" name="amnt_pay" id="amnt_pay" class="txtbox" onpaste="return false" onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id);" maxlength="10"/></td>
                      <td  align="left">&nbsp;</td>
                      <td  align="left">&nbsp;</td>
                    </tr>
                    <tr>
                      <td  align="left"></td>
                      <td  align="left">&nbsp;</td>
                      <td colspan="2"  align="left"></td>
                       <!-----------<td  align="left"><span class="style27">Remarks</span></td>
                      <td  align="left">:</td>
                      <td  align="left">
                        <textarea name="txt_remarks" id="txt_remarks"></textarea> </td>
                      <td  align="left">&nbsp;</td>
                      <td  align="left">&nbsp;</td>-->
                    </tr>
                  </table>
                  </fieldset></td>
   <td colspan="2"></td>
  </tr>
	  <tr>
		<td colspan="4" ></td>
    <td colspan="2"></td>
  	</tr>
		<tr>
			<td width="16%">&nbsp;</td>
		  <td width="1%"></td>
		<td width="33%" align="right">
		  <input type="submit" name="butn_save" id="butn_save" value="Save"  onClick="return fullvalid(this.id);" style="visibility:visible;"/>
		  <input type="submit" name="butn_update" id="butn_update" value="update" style="display:none;" onClick="return fullvalid(this.id);" />
		  <input name="btn_approve" id="btn_approve" type="submit" style="display:none;" value="Approve"></td>
		  <input type="Button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style=" display : none ">
          <td width="30%"><input type="reset" name="butn_clear" id="butn_clear" value="Clear" onClick="return resetall();"/></td>
		  <td width="17%" align="left">&nbsp;</td>
		  <td width="1%"></td>
			<td width="1%">&nbsp;</td>
		  <td width="1%"></td>
		</tr>
	  </table>
</form>
		<table width="90%" align="center">
		<tr>
			<td ><table id="cheque_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
	    <th >Reference No</th>
		<th >Supplier ID</th>
		<th >Bank</th>
		<th>Cheque N0 </th>
		<th >Issue Date</th>
		<th >Amount</th>
		<th >Cheque Status</th>
		<th>Clearance Date</th>
		<th>Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
	    <th >Reference No</th>
		<th >Supplier ID</th>
		<th >Bank</th>
		<th>Cheque N0 </th>
		<th >Issue Date</th>
		<th >Amount</th>
		<th >Cheque Status</th>
		<th>Clearance Date</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table></td>
		</tr>
		</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#cheque_grid').DataTable({
					 "order": [ 0, 'desc' ],
					
					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": true, "searchable": false, "targets": 7 }],
					"sAjaxSource": "cheque_grid.php"
				});
				
		  		$('#cheque_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#cheque_grid tbody,tfoot').css(
				{
				
				'font-size':'small'
				}
				
				);
				 
					document.getElementById('sel_type').value=1;
		});
	</script>
</body>
</html>
