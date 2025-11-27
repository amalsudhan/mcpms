<?php
	if(!isset($_SESSION))  session_start();
	
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../System/headermaster.php");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$cur_userid=getCurUserId();
	$CurUsId=getCurUserId();
	$curnt_datedb=date('Y-m-d');
	$activitytime=date('H:i:s');
	$client_ip=$_SERVER['REMOTE_ADDR'];
	$sel_officeid=$_SESSION['office_id'];
	$counter_index = $_SESSION['counter_id'];
	$UsrOffiId=$_SESSION['office_type'];
	if($counter_index=="") $counter_index =0;
	$roleid=$_SESSION['user_role']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_cbulk'];
	$_SESSION['pster_cbulk']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$CurUsId,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$CurUsId,$roleid,2);//save
	//echo "office_type=".$UsrOffiId."office_id=".$sel_officeid."counter_id=".$counter_index."cur_userid=".$CurUsId."roleid=".$roleid."encripted_menuidies=".base64_decode($encripted_menuidies)."flagfunc=".$flagfunc."savefunc=".$savefunc."updatefunc=".$updatefunc."delfunc=".$delfunc."approvfunc=".$approvfunc;
		
			 $counter_from = isset($_POST['sel_from']) && $_POST['sel_from'] ?test_input($_POST['sel_from'] ):'0';
			 $counter_to = isset($_POST['sel_to']) && $_POST['sel_to'] ?test_input($_POST['sel_to'] ):'0';
			//$counter_id =  getAfield($conn,"counter_id","parameter.counter_m","where counter_index = $counter_index");
			//$frmbill = isset($_POST['txt_billno']) && $_POST['txt_billno'] ?test_input($_POST['txt_billno'] ):'';
			//$tobill = isset($_POST['txt_billno1']) && $_POST['txt_billno1'] ?test_input($_POST['txt_billno1'] ):'';
			//$cheque = isset($_POST['txt_num']) && $_POST['txt_num'] ?test_input($_POST['txt_num'] ):'0';
			//$cheque_date1 = isset($_POST['cheque_date']) && $_POST['cheque_date'] ?test_input($_POST['cheque_date'] ):'';
			//$cheque_date=getdbdate($cheque_date1);
			//$amount = isset($_POST['txt_amount']) && $_POST['txt_amount'] ?test_input($_POST['txt_amount'] ):'0';
			//$amount_re = isset($_POST['txt_amount_re']) && $_POST['txt_amount_re'] ?test_input($_POST['txt_amount_re'] ):'0';
			$userid = $cur_userid;
			//$scheme_name=getAfield($conn,"cname","parameter.lp_customer_m","where customer_index=$scheme");
			
			if(isset($_POST['btn_transfer']) || isset($_POST['Transfer']))
			{
			/*  $qry_sel=pg_query($conn,"select * from parameter.counter_m where status='C' and counter_index!=$counter_from order by counter_index");
						while($rows_sel=pg_fetch_object($qry_sel))
						{
							$counter_index=$rows_sel->counter_index;
							echo "<br>". $counters[]=$counter_index;
						}
						 */
			$i=0;
			 $sel_qry="SELECT * FROM godown.stock_godown_d where counter_index=$counter_from";
			 $qury_row=pg_query($conn,$sel_qry);
					while($rows=pg_fetch_object($qury_row))
					{
						$stock_godown_m_index=$rows->stock_godown_m_index;
						$stock_godown_d_index_f=$rows->stock_godown_d_index;
						$counter_quantity_f=$rows->counter_quantity;
						$sales_quantity_f=$rows->sales_quantity;
						$counter_stock_f=($counter_quantity_f-$sales_quantity_f);  // the current stock in counter_from
						//echo "<br>"."====";
						
								 $sel_qry1="SELECT * FROM godown.stock_godown_d where counter_index=$counter_to and stock_godown_m_index=$stock_godown_m_index";  //
								 $qury_row1=pg_query($conn,$sel_qry1);
								 if($row1=pg_fetch_object($qury_row1))
								 {
									$stock_godown_m_index=$row1->stock_godown_m_index;
									$stock_godown_d_index_t=$row1->stock_godown_d_index;
									//echo "<br>"."====d_index".$stock_godown_d_index_f;
									//echo "<br>"."====c_index".$counter_index_t=$row1->counter_index;
									//echo "<br>"."====to_rack".$rack_id_t=$row1->rack_id;
									$counter_stock_f;
									$counter_quantity_t=$row1->counter_quantity;
									$sales_quantity_t=$row1->sales_quantity;
									//$counter_stock_t=($counter_quantity_t-$sales_quantity_t);  // the current stock in counter_to
									//echo "<br>"."====from_qty".$counter_quantity_f;
									$sum_qty=$counter_stock_f+$counter_quantity_t;
									echo "<br>";
									
									$updt_qry_t=UpdateQry($conn,"godown.stock_godown_d","counter_quantity='$sum_qty'","where stock_godown_d_index='$stock_godown_d_index_t'"); // update the row of counter_to  'sum quantity' 
								    $updt_qry_t=UpdateQry($conn,"godown.stock_godown_d","counter_quantity=0","where stock_godown_d_index='$stock_godown_d_index_f'");
								 }
								 
								 else
								 {
								  echo "<br>".$stock_godown_d_index_f;
								  
								  $updt_qry_f=UpdateQry($conn,"godown.stock_godown_d","counter_quantity='0'","where stock_godown_d_index='$stock_godown_d_index_f'");  //update the counter stock  as Zero
								$fields2 =  "stock_godown_m_index, counter_index, counter_quantity";
								$values2 =  "$stock_godown_m_index, $counter_to, $counter_stock_f";
								$dep_insr =  InsertQry($conn,"godown.stock_godown_d",$fields2,$values2);
								
								
								 }
								 
								/* $sel_qry3="SELECT * FROM godown.stock_godown_d where counter_index=$counter_to and stock_godown_m_index!=$stock_godown_m_index";  //
								 $qury_row3=pg_query($conn,$sel_qry3);
								 if($row3=pg_fetch_object($qury_row3))
								 {
									echo "<br>"."====m_index".$stock_godown_m_index=$row3->stock_godown_m_index;
									echo "<br>"."====d_index".$stock_godown_d_index_t=$row3->stock_godown_d_index;
									echo "<br>"."====d_index".$stock_godown_d_index_f;
									echo "<br>"."====c_index".$counter_index_t=$row3->counter_index;
									echo "<br>"."====to_sale".$sales_quantity_t=$row3->sales_quantity;
									echo "<br>"."====to_rack".$rack_id_t=$row3->rack_id;
									echo "<br>"."====to_qty".$counter_quantity_t=$row3->counter_quantity;
									echo "<br>"."====from_qty".$counter_quantity_f;
									echo "<br>"."====sum Qnty=".$sum_qty=$counter_quantity_f+$counter_quantity_t;
									echo "<br>";
									// update the row of counter_to  sum quantity and update the row counter_from to zero quantity
								 }*/
								 
					}
					
					
					/*$sel_qry2="select * from godown.stock_godown_d where counter_index=8 UNION
							(select * from godown.stock_godown_d where  counter_index!=$counters[0] and counter_index!=$counters[1]
							 and counter_index!=$counters[2]
 							 and counter_index!=$counters[3] and counter_index!=$counters[4] and counter_index!=$counters[5])";
   					$qury_row2=pg_query($conn,$sel_qry2);
							 while($row2=pg_fetch_object($qury_row2))
							 {
							    echo "<br>"."====m_index".$stock_godown_m_index=$row2->stock_godown_m_index;
								echo "<br>"."====d_index".$stock_godown_d_index_t=$row2->stock_godown_d_index;
								//echo "<br>"."====d_index".$stock_godown_d_index_f;
								echo "<br>"."====c_index".$counter_index_t=$row2->counter_index;
								echo "<br>"."====to_sale".$sales_quantity_t=$row2->sales_quantity;
								echo "<br>"."====to_rack".$rack_id_t=$row2->rack_id;
								echo "<br>"."====to_qty".$counter_quantity_t=$row2->counter_quantity;
								//echo "<br>"."====from_qty".$counter_quantity_f;
								//echo "<br>"."====sum Qnty=".$sum_qty=$counter_quantity_f+$counter_quantity_t;
								echo "<br>"; 
							 }*/
					
									 
						
			}
		
?>
<html>
<link rel="stylesheet" href="../css/jquery.css">
<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
<head>
	<title>Govt.Medical College Hospital</title>
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">

	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script> 
	
	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<script>
		$(function() {
		$( "#txt_billno" ).autocomplete({
		source: 'refund_items_bill_search.php',
		data : {"counter_name":$("#cmb_counter option:selected").text()},
		minLength: 1
		});
		
	});
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////                                                     For  Counter Setting And  BillNo Box Enabling                                                    ///////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		function counter_setting(element)
		{
				if(element.value !=  0)
				{
						document.getElementById('txt_billno').value = "";
						document.getElementById('txt_billno').disabled = false;
						
				}
				else
				{
						document.getElementById('txt_billno').value = "";
						document.getElementById('txt_billno').disabled = true;
				}
				
		}
		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';
			window.parent.location.href='lp_payment.php';
		}
		

		function fullvalid(btnid)
		{
				if(document.getElementById('txt_billno').value == 0)
				{
						alert("Please Enter from bill number  !!");
						document.getElementById('txt_billno').focus();
						return false;
				}
				else if(!document.getElementById('txt_billno1').value.trim())
				{
						alert("Please Enter to bill number  !!");
						document.getElementById('txt_billno1').focus();
						return false;
				}
				else if(!document.getElementById('sel_scheme').value.trim())
				{
						alert("Please Choose Scheme !!");
						document.getElementById('sel_scheme').focus();
						return false;
				}
				else if(!document.getElementById('txt_num').value.trim())
				{
						alert("Please Enter Cheque number !!");
						document.getElementById('txt_num').focus();
						return false;
				}
				else if(!document.getElementById('cheque_date').value.trim())
				{
						alert("Please Enter Cheque_date !!");
						document.getElementById('cheque_date').focus();
						return false;
				}
				else if(!document.getElementById('txt_amount').value.trim())
				{
						alert("Please Enter Amount !!");
						document.getElementById('txt_amount').focus();
						return false;
				}
				else if(document.getElementById('txt_amount_re').value=='')
				{
					alert("Please Eneter Amount !!");
					document.getElementById('txt_amount_re').focus();
					return false;
				}
				else 
				return true;
		}
	function fullvalidshow()
	{
	if(document.getElementById('txt_billno').value == 0)
	{
			alert("Please Enter from bill number  !!");
			document.getElementById('txt_billno').focus();
			return false;
	}
	else if(!document.getElementById('txt_billno1').value.trim())
	{
			alert("Please Enter to bill number  !!");
			document.getElementById('txt_billno1').focus();
			return false;
	}
	else if(document.getElementById('sel_scheme').value==0)
	{
			alert("Please Choose Scheme !!");
			document.getElementById('sel_scheme').focus();
			return false;
	}
	
	else 
	return true;
	}
	function checkunchk(chkid,cmpany_id,total)
	{
	 	
		//document.getElementById("txt_amount").value=0; 
		if(document.getElementById(chkid).checked==true)
		{
			//var newamnt=total; 
			var textvalue=document.getElementById("txt_amount").value;
			//alert("text"+textvalue);
			//alert("hayy");
			//alert(total);
			var newamnt=document.getElementById("txt_amount").value=total;
			//alert(newamnt);
			var abcd=parseFloat(total)+parseFloat(textvalue);
			if(abcd>0)
			{
			document.getElementById("txt_amount").value=parseFloat(abcd).toFixed(4);
			}
			//var total_final=parseInt(final)+parseInt(newamnt);
			//var totalamnt=parseInt(final)+parseInt(total);
			//document.getElementById("txt_amount").value=total_final;
					
		}
		else
		{
			//var newamnt=total; 
			var textvalue=document.getElementById("txt_amount").value; 
			//alert("text"+textvalue);
			//alert("hayy");
			//alert(total);
			//var newamnt=document.getElementById("txt_amount").value=total;
			//alert(newamnt);
			var abcd=parseFloat(textvalue)-parseFloat(total); 
			//if(abcd>0)
			//{
			document.getElementById("txt_amount").value=parseFloat(abcd).toFixed(4);
			//}
			//var total_final=parseInt(final)+parseInt(newamnt);
			//var totalamnt=parseInt(final)+parseInt(total);
			//document.getElementById("txt_amount").value=total_final;
			
		}
	}
	function selectall(source)
	{
	
	if(document.getElementById("checkall").checked==true)
	{
	 var k=document.getElementById("txthidi").value; 
	//var total_amnt=0;
	var new_tot=0;
  	 for(var i=1;i<=k;i++)
	   {
	   		document.getElementById("chkbill"+i).checked=true;
			var total_amnt=document.getElementById("total"+i).value; 
			 new_tot=parseFloat(new_tot)+parseFloat(total_amnt); 
			  if(new_tot>0)
				{
				document.getElementById("txt_amount").value=parseFloat(new_tot).toFixed(2);
				}
			 
	   }
	  
	 }
	if(document.getElementById("checkall").checked==false)
	 {
	 var k=document.getElementById("txthidi").value; 
	 for(var i=1;i<=k;i++)
	   { 
			document.getElementById("chkbill"+i).checked=false;
			document.getElementById("txt_amount").value='';
	   }
	 }
	}
	function amount_checking(re_amount)
	{
	var amount=document.getElementById("txt_amount").value;
	if(parseFloat(amount)!=parseFloat(re_amount))
	{
	alert("Please Check The Amount Entered!!!!!!!!!");
	document.getElementById("txt_amount_re").value='';
	return false;
	}
	else
	return true;
	}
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
	</style>
</head>
<body>
<?php
	MasterPageHeader("../");
	?>
	<br><br><br><br>
	<?php
	if($flagfunc)
	{
	?>
	<form id="frm" name="frm" method="post" action=""  >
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
	
	<input type="hidden" name="product_num" id="product_num" value="" >
	<table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>BULK STOCK TRANSFER</b></td>
		</tr>
		<tr>
		<td colspan="4" >
		          <fieldset  class="fieldsetnew1" >
		        <table width="749" height="86" >
                  <tr>
                    <td><legend>Bulk Stock Transfer</legend>
                    </td>
                  </tr>
                    <tr>
                    <td  align="right"> CounterFrom <span class="mandatory">*</span></td>
					
                    <td width="1%" >:</td>
                    <td width="23%" nowrap="nowrap" >
						<select name="sel_from" id="sel_from" class="combo_small" onChange="return ajaxpagemcpms('Load_issue');">
					  <option value="0" selected>--Select--</option>
					  <?php
						$qry_sel=pg_query($conn,"select * from parameter.counter_m where status='C' order by counter_id");
						while($rows_sel=pg_fetch_object($qry_sel))
						{
							$counter_index=$rows_sel->counter_index;
							$counter_id=$rows_sel->counter_id;
						 echo "<option value=$counter_index >$counter_id</option>";
						}
			  ?>
            </select>
					</td>
					
						 <td width="12%" align="left">Counter To <span class="mandatory">*</span></td>
                         <td width="31%" >:
						 <select name="sel_to" id="sel_to" class="combo_small" onChange="return ajaxpagemcpms('Load_issue');">
              <option value="0" selected>--Select--</option>
              <?php
			  	$qry_sel=pg_query($conn,"select * from parameter.counter_m where status='C' order by counter_id");
				while($rows_sel=pg_fetch_object($qry_sel))
				{
					$counter_index=$rows_sel->counter_index;
					$counter_id=$rows_sel->counter_id;
				 echo "<option value=$counter_index >$counter_id</option>";
			  	}
			  ?>
            </select>
                      </td>
                    
                  </tr><tr></tr>
				  <tr></tr>
                <tr>
                    <td  align="left"><td></td>
					
				  <td>
				 
                <input type="submit" id="btn_transfer" name="btn_transfer" value="Transfer" class="button1m"  <?php if($savefunc<>1) echo 'disabled'; else echo "class='btnstyle'"; ?> onClick="return fullvalidshow();">
				  <input type="reset" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return resetall();">  
				   </td>
					
                  </tr>

				  
				  <tr></tr>
				    <tr></tr>
				  </table>
 
		          </fieldset></td>
    <td colspan="2"></td>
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
<?php 

?>