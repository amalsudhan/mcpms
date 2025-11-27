<?php
 if(!isset($_SESSION))  session_start();
 include("../Functions/commonfns.php");
 include("../js/snccjsfns.js");
 include("../System/headermaster.php");
 include("../Counter/lp_ajax.js");
 //include("../Accounts/cheque_ajax.js");
 include("../Accounts/mcpmsajaxaccounts.js");
//echo"test=".$_SERVER["PHP_SELF"];
  $conn=dbconnect();
  $curnt_date=date('d/m/Y');
  $today = date("Y-m-d H:i:s");
  $cur_userid=getCurUserId();
  //To get next employee id 
 /*************************************************************************/

/********************************************/
   if($_SERVER["REQUEST_METHOD"]=="POST")
   {
	$beg_wrk="BEGIN WORK";
	$ret_wrk="ROLLBACK WORK";
	$com_wrk="COMMIT WORK";
 /*************************************************************************/
	
	
	$scheme=isset($_POST["sel_scheme"]) && $_POST["sel_scheme"] ? test_input($_POST["sel_scheme"]) : '0';
	
	$billfrm=isset($_POST["txt_billno1"]) && $_POST["txt_billno1"] ? test_input($_POST["txt_billno1"]) : '0';
	
	$billto=isset($_POST["txt_billno2"]) && $_POST["txt_billno2"] ? test_input($_POST["txt_billno2"]) : '0';
	
	$chqnmbr=isset($_POST["chq_nmbr"]) && $_POST["chq_nmbr"] ? test_input($_POST["chq_nmbr"]) : '0';
	
	$chequedate=isset($_POST["cheque_date"]) && $_POST["cheque_date"] ?($_POST["cheque_date"]) : '';
	if($chequedate) $chequedate=getdbdate($chequedate);
		
	$amount=isset($_POST["txt_amnt"]) && $_POST["txt_amnt"] ? test_input($_POST["txt_amnt"]) : '0';
	
	/*************************************************************************/
	
	pg_query($conn,$beg_wrk);
	if(isset($_POST['butn_save']))
	{
		
	   $sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id ='$sup_id'");
	    //echo "<BR> ==========================".$sup_index;
		if($clear!="" && $chequedate!="")
		{
		  $chqstatus="Cleared";
		  
	      $sql="INSERT INTO accounts.cheque_m(refno,issue_date,supplier_index,comp_id,bank,chq_no,amount,chq_date,
		       status,dd_no,commission,userid,created,clearance_date)
		       VALUES('$ref_no','$issue_date','$sup_index','$sup_id','$bankname','$chqnmbr','$amount',
		      '$chequedate','$chqstatus','$dd_num','$ddcomm','$userid','$today','$clear')";
       //echo "sql============1". $sql;
		}
		else if($clear!="" && $chequedate =="")
		{
		  $chqstatus="Cleared";
	      $sql="INSERT INTO accounts.cheque_m(refno,issue_date,supplier_index,comp_id,bank,chq_no,amount,status,dd_no,
		        commission,userid,created,clearance_date)
		        VALUES('$ref_no','$issue_date','$sup_index','$sup_id','$bankname','$chqnmbr','$amount',
		        '$chqstatus','$dd_num','$ddcomm','$userid','$today','$clear')";
       // echo "sql============2". $sql;
		}
		if($clear=="" && $chequedate !="")
		{
		  $chqstatus="Issued"; 
		  
		 $sql="INSERT INTO accounts.cheque_m(refno,issue_date,supplier_index,comp_id,bank,chq_no,
		      amount,chq_date,status,dd_no,commission,userid,created)
		      VALUES('$ref_no','$issue_date','$sup_index','$sup_id','$bankname','$chqnmbr','$amount',
		     '$chequedate','$chqstatus','$dd_num','$ddcomm','$userid','$today')";
        
		}
		elseif($clear=="" && $chequedate =="")
		{    $chqstatus="Issued"; 
			 $sql="INSERT INTO accounts.cheque_m(refno,issue_date,supplier_index,comp_id,bank,chq_no,
			       amount,status,dd_no,commission,userid,created)
			       VALUES('$ref_no','$issue_date','$sup_index','$sup_id','$bankname','$chqnmbr','$amount',
			      '$chqstatus','$dd_num','$ddcomm','$userid','$today')";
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
				
				$total=isset($_POST["txt_amt$invoicid"]) && $_POST["txt_amt$invoicid"] ? test_input($_POST["txt_amt$invoicid"]) : '0';
				
				if($paidamount==$total)
				{
					$upsql="UPDATE godown.purchase_invoice_m SET chqstatus='c' WHERE invoice_index=$invoicid";
					//echo $upsql;
					$result=pg_query($conn,$upsql);
					if(result)
					{
					  $error=0;
					}
					else
					{
					  pg_query($conn,$ret_wrk);
				      $error=1;
					}
				}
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
			$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id ='$sup_id'");
			$reindex=isset($_POST["txt_refno_index"]) && $_POST["txt_refno_index"] ? test_input($_POST["txt_refno_index"]) : '0';
			if($clear!="" && $chequedate!="")
			{
				 $chqstatus="Cleared";
		         $FieldValList="refno='$ref_no',issue_date='$issue_date',comp_id='$sup_id',supplier_index='$sup_index',chq_no='$chqnmbr',chq_date='$chequedate', commission='$ddcomm',bank='$bankname', dd_no='$dd_num', remarks='$remarks',
						    amount='$amount',status='$chqstatus',clearance_date='$clear'";
						
			}
			else if($clear!="" && $chequedate =="")
			{
				 $chqstatus="Cleared";
			   $FieldValList="refno='$ref_no',issue_date='$issue_date',comp_id='$sup_id',supplier_index='$sup_index',chq_no='$chqnmbr', 
						    commission='$ddcomm',bank='$bankname', dd_no='$dd_num', remarks='$remarks',
						    amount='$amount',status='$chqstatus',clearance_date='$clear'";
						
			}
			if($clear=="" && $chequedate !="")
			{
				$chqstatus="Issued"; 
				$FieldValList="refno='$ref_no',issue_date='$issue_date',comp_id='$sup_id',supplier_index='$sup_index',chq_no='$chqnmbr', 
						    chq_date='$chequedate', commission='$ddcomm',
						    bank='$bankname', dd_no='$dd_num', remarks='$remarks',
						    amount='$amount',status='$chqstatus'";
						
			}
			elseif($clear=="" && $chequedate =="")
			{
				$chqstatus="Issued"; 
				$FieldValList="refno='$ref_no',issue_date='$issue_date',comp_id='$sup_id',supplier_index='$sup_index',chq_no='$chqnmbr', 
						   commission='$ddcomm',bank='$bankname', dd_no='$dd_num', remarks='$remarks',
						    amount='$amount',status='$chqstatus'";
						
			}
			
						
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
											 $inno=explode("~",$inno);
											 // print_r($inno);
											  //echo "===================" .$inno[$i];
										  $FieldValList="paidamount='$paidamount', remarks='$remarks',userid='$userid', created='$today' ";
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

table.cruises { font-family: verdana, arial, helvetica, sans-serif; font-size: 11px;cellspacing: 0; border-collapse: collapse;width:   
  525px;}
  table.cruises th, table.cruises td { border-right: 1px solid #999;  border-bottom: 1px solid #999;  }
  table.cruises th { background: #aab; }
  table.cruises td { background: #eee; }
  table.cruises tr { background: #aee; }
  
  div.scrollableContainer { position:relative; width:auto; padding-top: 1.7em; margin: 40px;border: 1px solid #999; background: #aab;}
  div.scrollingArea { height:150px;overflow: auto; }

  table.scrollable thead tr { left: 0; top: 0;position: absolute;}
  
  table.cruises .name     { width: 108px; }
  table.cruises .operator { width: 126px; }
  table.cruises .operator1 { width: 123px; }
  table.cruises .began    { width: 76px; text-align:center; }
  table.cruises .began1    { width: 78px;}

  table.cruises .tonnage  { width: 60px; text-align:center; }

  table.cruises .status   { width: 160px; }

  table.cruises th, table.cruises td {  border-left: 1px solid #999; border-bottom: 1px solid #999;  }
  table.scrollable thead tr {left: -1px; top: 0;position: absolute;}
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
/**************************************************************/
function cheque(s)
 { 
       var v=document.getElementById("sel_type").value;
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
			//document.getElementById("cheq").style.display="";
			//document.getElementById("cheqdt").style.display="";	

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
			//document.getElementById("cheq").style.display="";
			//document.getElementById("cheqdt").style.display="";
	 } 
}  
/*********************************************************************************/
function resetall()
{
	//document.getElementById("butn_company").value='Add Company';
	window.parent.location.href='chequedetails.php';
}
/*********************************************************************************/
function fullvalid(btnid)
{
	if(!document.getElementById("supplier").value.trim())
	{
		alert("Please Enter A Supplier");
		document.getElementById("supplier").focus();
		return false;
	}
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
   { 
     var payamount=document.getElementById("amnt_pay").value;
	 if(payamount==0)
	 {
		 alert("Please Enter the Amount,Amount should be grater than zero");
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
/********************************************************************************************/
function checkamount(amount,id)
{
	//alert(amount+"===="+id);
	 var i=0,sum=0;
	 var pay_amt=document.getElementById('txt_payamount'+id).value;if(!pay_amt)pay_amt=0;
	  if(pay_amt >amount)
	  {
		 alert('Payableamount should be Less than or Equal to Balance Amount'); 
		 document.getElementById('txt_payamount'+id).value="";
		 document.getElementById('txt_payamount'+id).focus();
		  return false;
	   
	  }
	  else
	  {     pay_amt=Math.round(pay_amt);
		    var inno=document.getElementById("txthiddenempid").value;
	        var arr=inno.split('~');
		    var len=arr.length;
            for (var i =0; i < len-1; i++)
	        { 
				    tempVar=arr[i];
				    var pay_amt1=document.getElementById('txt_payamount'+tempVar).value;if(!pay_amt1)pay_amt1=0;
				    sum=parseFloat(sum)+parseFloat(pay_amt1);
					//sum=Math.round(sum);
				    document.getElementById("tot_amount").value=sum; 
				    document.getElementById("amount").value=sum;
			}  //end of for loop   
		 
	   }
}
/*******************************************************************************/
function checkamount_edit(amount,id)
{
	 //alert(amount);
	 var i=0,sum=0;
	 var pay_amt=document.getElementById('txt_payamount'+id).value;if(!pay_amt)pay_amt=0;
	  if(pay_amt >amount)
	  {
		 alert('Payableamount should be Less than or Equal to Balance Amount'); 
		 document.getElementById('txt_payamount'+id).value="";
		 document.getElementById('txt_payamount'+id).focus();
		  return false;
	   
	  }
	  else
	  {     pay_amt=Math.round(pay_amt);
		
		    var inno=document.getElementById("txthidden").value;
	        var arr=inno.split('~');
		    var len=arr.length;
            for (var i =0; i < len-1; i++)
	        { 
				    tempVar=arr[i];
				    var pay_amt1=document.getElementById('txt_payamount'+tempVar).value;if(!pay_amt1)pay_amt1=0;
				    sum=parseFloat(sum)+parseFloat(pay_amt1);
					//sum=Math.round(sum);
				    document.getElementById("tot_amount").value=sum; 
				    document.getElementById("amount").value=sum;
			}  //end of for loop   
		 
		   //alert(sum);
	   }
}
/*******************************************************************************/
function addempid(selchkval,id,element)
{
	//alert(selchkval+"==="+id+"============"+element);
	document.getElementById("edit_det").style.display="none";
	//document.getElementById('bank').value="";
	//document.getElementById('iss_date').value="";
	//document.getElementById('amount').value="";
	//document.getElementById('amnt_pay').value="";
	//document.getElementById('CLEARANCE').value="";
	//document.getElementById('chq_nmbr').value="";
	var newhedval = "";
	var EachId
	var DataArr=Array();
	var extflag=false;
	var nwhidval=document.getElementById('txthiddenempid').value;
	
	document.getElementById('invoice').value=selchkval;
	var existflag=true;
	if(nwhidval)
	{
		DataArr=nwhidval.split('~');
		var arrlen=DataArr.length;
		
		for(var j=0;j<=arrlen;j++)
		{
			EachId=DataArr[j];
			if(EachId)
			{
				if(parseInt(selchkval)!=parseInt(EachId))
				{ 
					//alert(j);
					newhedval=newhedval+EachId+"~";
				}
				else extflag = false;
			 }
		 }
		if(!extflag)
		{
			loadOrder_details(selchkval,id,element);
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
			if(!existflag)
			{ 
			  newhedval=newhedval+selchkval+"~";
			}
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
	  loadOrder_details(selchkval,id,element);
	}
}
/*********************************************************************************/
function addempid_edit(selchkval,id,element)
{
	//alert(selchkval+"==="+id+"============"+element);
	document.getElementById("edit_det").style.display="none";
	var newhedval = "";
	var EachId
	var DataArr=Array();
	var extflag=false;
	var nwhidval=document.getElementById('txtedit').value;
	document.getElementById('invoiceedit').value=selchkval;
	var existflag=true;
	if(nwhidval)
	{
		DataArr=nwhidval.split(',');
		var arrlen=DataArr.length;
		
		for(var j=0;j<=arrlen;j++)
		{
			EachId=DataArr[j];
			if(EachId)
			{
				if(parseInt(selchkval)!=parseInt(EachId))
				{ 
					//alert(j);
					newhedval=newhedval+EachId+"~";
				}
				else extflag = false;
			 }
		 }
		if(!extflag)
		{
			loadOrder_details(selchkval,id,element);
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
			if(!existflag)
			{ 
			  newhedval=newhedval+selchkval+"~";
			}
		}
	}
}
/*********************************************************************************/
	</script>
	<style type="text/css">
	.mandatory
	{
		color:red;
	}
	.header_container 
    {
	 position:fixed; 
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
		        <table width="840" height="491" border="0" >
                  <tr>
                    <td colspan="9" ><legend>Cheque Details</legend>                        </td>
                  </tr>
                  <tr>
                    <td height="36" align="left"><label id="id1" align="left">
                      <div align="left"><span class="style25">Bill.No From:</span> </span></div>
                    </label></td>
                    <td width="20"><input type="text" name="txt_billno1" id="txt_billno1" value="" maxlength="20" ></td>
                      <td height="36" align="left"><label id="id1" align="left"><div align="left"><span class="style25">Bill.No To:</span> </span></div>
                    </label></td>
                    <td width="20"><input type="text" name="txt_billno2" id="txt_billno2" value="" maxlength="20" ></td>
                    <td width="95" rowspan="5" >&nbsp;</td>
                    <td width="43" rowspan="5" ><strong>Bill No:</strong></td>
                    <td width="172" rowspan="5" ><input name="hidden" type="hidden" id="order_count"/>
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
                      <div align="left"><span class="style25">Scheme: <span class="style26">*</span></span></div>
                    </label></td>
                   
                    <td colspan="2" >
					<select name="sel_scheme" id="sel_scheme" value="<?php if($scheme) print(trim($scheme));?>" onBlur="loadOrder_product(this,'Load_Supplier');">
					  <option value="0" selected>--Select--</option>
					<?php
					
						LoadCombo($conn,"parameter.lp_customer_m","customer_index","cname","","","where cname like '%MCH%' or cname like '%SAT%' or cname like '%Oth%' "); 
					
					?>
					</select>
					  <input type="text" name="order_index" id="order_index" value=""></td>
					</td>
                  </tr>
                 
                  <tr> 
				    <td height="40" align="left"><label id="cheqnumid" style="color: black"align="left"><div align="left">Cheque No:<span class="style26">*</span></div>
				    </label></td>
                    <td colspan="2" ><div id="text_cheq"><input type="text" name="chq_nmbr" id="chq_nmbr" class="txtbox" 
                    maxlength="20"/></div>
					</td>
                  </tr>
				   <tr> 
				    <td height="40" align="left"><label id="cheqnumid" style="color: black"align="left"><div align="left">Amount:<span class="style26">*</span></div>
				    </label></td>
                    <td colspan="2" ><div id="text_cheq"><input type="text" name="txt_amnt" id="txt_amnt" class="txtbox" 
                    maxlength="20"/></div>
					<div id="ddnoid" style="display:none"><input type="text" name="ddno" id="ddno" class="txtbox"  maxlength="20"/></div></td>
                  </tr>
                  <tr>
                    <td height="49" align="left"><label id="cheqdtid" style="color: black" align="left">
                    <div align="left">Cheque date:<span class="style26">*</span></div>
                    </label></td>
                   
                    <td colspan="2" ><div id="cheqdt_textid">
                      <input type="text" name="cheque_date" id="cheque_date" value="" onKeyPress="return false" onChange="checkDate(this),cmpdates(this,document.frm.txtcurdate.value);" class="txtbox"  maxlength="10" ><img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
                      <script type="text/javascript">
				Calendar.setup({
				inputField : "cheque_date",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			</script></div>
			<div id="div_dd" style="display:none"><input type="text" name="dd_comm" id="dd_comm" class="txtbox"  onpaste="return false" onKeyPress="return FloatChecknew(event,this.value);" onBlur="return stringchknum(this.value,this.id);" maxlength="10"/></div></td>
                  </tr>
				          <input type="hidden" name="tot_amount" id="tot_amount" value="0">	
                   
					
 <!------------------------------------------------------->

 <!-------------------------------------------------------> 
                
                    <tr bordercolor="#F0F0F0">
                      <td width="17"  align="left"><input type="hidden" name="order_no" id="order_no">
					  <input type="hidden" name="txthiddenempid" id="txthiddenempid"/>
                      <input type="hidden" name="invoice" id="invoice"/>
                      <input type="hidden" name="invoiceedit" id="invoiceedit"/>
                      </td>
                      <td width="15"  align="left">&nbsp;</td>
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
